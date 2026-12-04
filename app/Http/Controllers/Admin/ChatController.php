<?php

namespace App\Http\Controllers\Admin;

use App\Events\MessageSent;
use App\Events\MessagesRead;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ChatController extends Controller
{
    /**
     * Show the chat page.
     */
    public function index()
    {
        $user = auth()->user();

        return view('admin.chat.index', [
            'chatConfig' => [
                'authId' => $user->id,
                'canSend' => $user->can('chat.send'),
                'endpoints' => [
                    'conversations' => route('admin.chat.conversations'),
                    'users' => route('admin.chat.users'),
                    'start' => route('admin.chat.start'),
                    'messages' => route('admin.chat.messages', ['conversation' => '__ID__']),
                    'read' => route('admin.chat.read', ['conversation' => '__ID__']),
                ],
            ],
        ]);
    }

    /**
     * Return the current user's conversations.
     */
    public function conversations(Request $request): JsonResponse
    {
        $user = $request->user();
        $search = trim((string) $request->input('search', ''));

        $conversations = Conversation::query()
            ->forUser($user)
            ->with(['userOne', 'userTwo', 'latestMessage'])
            ->withCount([
                'messages as unread_count' => fn ($query) => $query
                    ->where('sender_id', '!=', $user->id)
                    ->whereNull('read_at'),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->whereHas('userOne', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })->orWhereHas('userTwo', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                });
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Conversation $conversation) => $this->conversationPayload(
                $conversation,
                $user,
                $conversation->unread_count,
            ))
            ->values();

        return response()->json(['data' => $conversations]);
    }

    /**
     * Return users that the current user can start a conversation with.
     */
    public function users(Request $request): JsonResponse
    {
        $search = trim((string) $request->input('search', ''));

        $users = User::query()
            ->permission('chat.view')
            ->whereKeyNot($request->user()->id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->limit(50)
            ->get()
            ->map(fn (User $user) => $this->userPayload($user))
            ->values();

        return response()->json(['data' => $users]);
    }

    /**
     * Find or create a one-on-one conversation with another user.
     */
    public function start(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::notIn([$user->id]),
            ],
        ]);

        $other = User::findOrFail($data['user_id']);

        if (! $other->can('chat.view')) {
            throw ValidationException::withMessages([
                'user_id' => 'Pengguna ini tidak memiliki akses chat.',
            ]);
        }

        $conversation = Conversation::between($user, $other);

        return response()->json([
            'conversation' => $this->conversationPayload($conversation, $user),
            'created' => $conversation->wasRecentlyCreated,
        ], $conversation->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Return a page of messages for the given conversation.
     */
    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $this->assertParticipant($conversation, $request->user());

        $limit = 30;
        $beforeId = (int) $request->input('before_id', 0);

        $query = $conversation->messages()
            ->with('sender')
            ->orderByDesc('id');

        if ($beforeId > 0) {
            $query->where('id', '<', $beforeId);
        }

        $batch = $query->limit($limit + 1)->get();
        $hasMore = $batch->count() > $limit;

        $messages = $batch
            ->take($limit)
            ->reverse()
            ->values()
            ->map(fn (Message $message) => $message->toChatArray());

        return response()->json([
            'data' => $messages,
            'has_more' => $hasMore,
        ]);
    }

    /**
     * Store a new message in the given conversation.
     */
    public function storeMessage(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        $this->assertParticipant($conversation, $user);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $body = trim($data['body']);

        if ($body === '') {
            throw ValidationException::withMessages([
                'body' => 'Pesan tidak boleh kosong.',
            ]);
        }

        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'body' => $body,
        ]);

        $conversation->forceFill(['last_message_at' => $message->created_at])->save();
        $message->load(['sender', 'conversation']);

        $this->broadcastSafely(new MessageSent($message));

        return response()->json([
            'message' => $message->toChatArray(),
        ], 201);
    }

    /**
     * Mark every incoming message in the conversation as read.
     */
    public function markRead(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        $this->assertParticipant($conversation, $user);

        $readAt = now();

        $updated = $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => $readAt]);

        if ($updated > 0) {
            $this->broadcastSafely(new MessagesRead(
                conversationId: $conversation->id,
                readerId: $user->id,
                participantIds: $conversation->participantIds(),
                readAt: $readAt->toIso8601String(),
            ));
        }

        return response()->json(['updated' => $updated]);
    }

    /**
     * Ensure the given user belongs to the conversation.
     */
    private function assertParticipant(Conversation $conversation, User $user): void
    {
        abort_unless($conversation->hasParticipant($user), 403);
    }

    /**
     * Broadcast an event without letting a websocket failure break the request.
     */
    private function broadcastSafely(object $event): void
    {
        try {
            event($event);
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function conversationPayload(Conversation $conversation, User $viewer, ?int $unreadCount = null): array
    {
        $conversation->loadMissing(['userOne', 'userTwo', 'latestMessage']);

        $unreadCount ??= $conversation->messages()
            ->where('sender_id', '!=', $viewer->id)
            ->whereNull('read_at')
            ->count();

        $latest = $conversation->latestMessage;

        return [
            'id' => $conversation->id,
            'user' => $this->userPayload($conversation->otherUser($viewer)),
            'last_message' => $latest ? [
                'id' => $latest->id,
                'sender_id' => $latest->sender_id,
                'body' => $latest->body,
                'created_at' => $latest->created_at?->toIso8601String(),
            ] : null,
            'unread_count' => (int) $unreadCount,
            'last_message_at' => $conversation->last_message_at?->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function userPayload(?User $user): ?array
    {
        if ($user === null) {
            return null;
        }

        $initials = collect(preg_split('/\s+/', trim($user->name)))
            ->filter()
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->take(2)
            ->implode('');

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'initials' => $initials,
            'profile_photo_url' => $user->profile_photo_url,
        ];
    }
}
