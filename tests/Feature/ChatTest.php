<?php

namespace Tests\Feature;

use App\Events\MessageSent;
use App\Events\MessagesRead;
use App\Models\Conversation;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_guest_is_redirected_from_chat_page(): void
    {
        $this->get('/admin/chat')->assertRedirect('/login');
    }

    public function test_user_without_chat_permission_cannot_open_chat_page(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $this->actingAs($user)
            ->get('/admin/chat')
            ->assertForbidden();
    }

    public function test_super_admin_can_open_chat_page(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/chat')
            ->assertOk()
            ->assertSee('Chat')
            ->assertSee('chatApp', false)
            ->assertSee('Percakapan baru');
    }

    public function test_user_can_start_a_one_on_one_conversation(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $other = User::factory()->create();
        $other->assignRole('admin');

        $this->actingAs($admin)
            ->postJson('/admin/chat/conversations', ['user_id' => $other->id])
            ->assertCreated()
            ->assertJsonPath('conversation.user.id', $other->id)
            ->assertJsonPath('conversation.unread_count', 0);

        $this->assertDatabaseHas('conversations', [
            'user_one_id' => min($admin->id, $other->id),
            'user_two_id' => max($admin->id, $other->id),
        ]);

        // Starting the same conversation again must reuse the existing row.
        $this->actingAs($admin)
            ->postJson('/admin/chat/conversations', ['user_id' => $other->id])
            ->assertOk();

        $this->assertSame(1, Conversation::count());
    }

    public function test_user_cannot_start_a_conversation_with_themselves(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->postJson('/admin/chat/conversations', ['user_id' => $admin->id])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('user_id');
    }

    public function test_user_cannot_start_a_conversation_with_a_user_without_chat_access(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $withoutAccess = User::factory()->create();
        $withoutAccess->assignRole('user');

        $this->actingAs($admin)
            ->postJson('/admin/chat/conversations', ['user_id' => $withoutAccess->id])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('user_id');

        $this->assertSame(0, Conversation::count());
    }

    public function test_conversation_list_only_contains_the_authenticated_users_conversations(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $friend = User::factory()->create();
        $strangerOne = User::factory()->create();
        $strangerTwo = User::factory()->create();

        $mine = Conversation::between($admin, $friend);
        Conversation::between($strangerOne, $strangerTwo);

        $this->actingAs($admin)
            ->getJson('/admin/chat/conversations')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $mine->id)
            ->assertJsonPath('data.0.user.id', $friend->id);
    }

    public function test_member_can_send_a_message_and_broadcast_is_dispatched(): void
    {
        Event::fake();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $other = User::factory()->create();
        $other->assignRole('admin');

        $conversation = Conversation::between($admin, $other);

        $this->actingAs($admin)
            ->postJson("/admin/chat/{$conversation->id}/messages", ['body' => 'Halo, ada waktu?'])
            ->assertCreated()
            ->assertJsonPath('message.body', 'Halo, ada waktu?')
            ->assertJsonPath('message.sender_id', $admin->id);

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $admin->id,
            'body' => 'Halo, ada waktu?',
        ]);

        $this->assertNotNull($conversation->fresh()->last_message_at);

        Event::assertDispatched(MessageSent::class, function (MessageSent $event) use ($conversation) {
            return $event->message->conversation_id === $conversation->id
                && $event->broadcastAs() === 'MessageSent'
                && count($event->broadcastOn()) === 2;
        });
    }

    public function test_blank_message_is_rejected(): void
    {
        Event::fake();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $other = User::factory()->create();
        $other->assignRole('admin');

        $conversation = Conversation::between($admin, $other);

        $this->actingAs($admin)
            ->postJson("/admin/chat/{$conversation->id}/messages", ['body' => '   '])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('body');

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_non_participant_cannot_read_or_send_messages(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $strangerOne = User::factory()->create();
        $strangerTwo = User::factory()->create();

        $conversation = Conversation::between($strangerOne, $strangerTwo);

        $this->actingAs($admin)
            ->getJson("/admin/chat/{$conversation->id}/messages")
            ->assertForbidden();

        $this->actingAs($admin)
            ->postJson("/admin/chat/{$conversation->id}/messages", ['body' => 'Tes'])
            ->assertForbidden();
    }

    public function test_messages_are_paginated_newest_first_window(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $other = User::factory()->create();
        $other->assignRole('admin');

        $conversation = Conversation::between($admin, $other);

        for ($index = 1; $index <= 35; $index++) {
            $conversation->messages()->create([
                'sender_id' => $index % 2 === 0 ? $admin->id : $other->id,
                'body' => "Pesan {$index}",
            ]);
        }

        $first = $this->actingAs($admin)
            ->getJson("/admin/chat/{$conversation->id}/messages")
            ->assertOk()
            ->assertJsonCount(30, 'data')
            ->assertJsonPath('has_more', true)
            ->json();

        $this->assertSame(6, $first['data'][0]['id']);
        $this->assertSame(35, $first['data'][29]['id']);

        $older = $this->actingAs($admin)
            ->getJson("/admin/chat/{$conversation->id}/messages?before_id={$first['data'][0]['id']}")
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('has_more', false)
            ->json();

        $this->assertSame(1, $older['data'][0]['id']);
        $this->assertSame(5, $older['data'][4]['id']);
    }

    public function test_marking_messages_as_read_updates_records_and_broadcasts(): void
    {
        Event::fake();

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $other = User::factory()->create();
        $other->assignRole('admin');

        $conversation = Conversation::between($admin, $other);

        $conversation->messages()->create([
            'sender_id' => $other->id,
            'body' => 'Pesan pertama',
        ]);
        $conversation->messages()->create([
            'sender_id' => $other->id,
            'body' => 'Pesan kedua',
        ]);
        $conversation->messages()->create([
            'sender_id' => $admin->id,
            'body' => 'Pesan saya',
        ]);

        $this->actingAs($admin)
            ->postJson("/admin/chat/{$conversation->id}/read")
            ->assertOk()
            ->assertJsonPath('updated', 2);

        $this->assertSame(2, $conversation->messages()
            ->whereNotNull('read_at')
            ->where('sender_id', $other->id)
            ->count());

        $this->assertSame(1, $conversation->messages()
            ->whereNull('read_at')
            ->where('sender_id', $admin->id)
            ->count());

        Event::assertDispatched(MessagesRead::class, function (MessagesRead $event) use ($conversation, $admin) {
            return $event->conversationId === $conversation->id
                && $event->readerId === $admin->id
                && $event->broadcastAs() === 'MessagesRead';
        });
    }

    public function test_user_without_send_permission_cannot_send_messages(): void
    {
        Event::fake();

        $viewer = User::factory()->create();
        $viewer->givePermissionTo('chat.view');

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $conversation = Conversation::between($admin, $viewer);

        $this->actingAs($viewer)
            ->getJson('/admin/chat/conversations')
            ->assertOk();

        $this->actingAs($viewer)
            ->postJson("/admin/chat/{$conversation->id}/messages", ['body' => 'Tidak boleh'])
            ->assertForbidden();
    }

    public function test_user_directory_excludes_the_authenticated_user(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $other = User::factory()->create(['name' => 'Budi Santoso']);
        $other->assignRole('admin');

        $response = $this->actingAs($admin)
            ->getJson('/admin/chat/users')
            ->assertOk()
            ->json();

        $ids = collect($response['data'])->pluck('id');

        $this->assertTrue($ids->contains($other->id));
        $this->assertFalse($ids->contains($admin->id));
    }

    public function test_user_directory_only_lists_users_with_chat_access(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $chatPartner = User::factory()->create(['name' => 'Rekan Chat']);
        $chatPartner->assignRole('admin');

        $withoutAccess = User::factory()->create(['name' => 'Tanpa Akses']);
        $withoutAccess->assignRole('user');

        $response = $this->actingAs($admin)
            ->getJson('/admin/chat/users')
            ->assertOk()
            ->json();

        $ids = collect($response['data'])->pluck('id');

        $this->assertTrue($ids->contains($chatPartner->id));
        $this->assertFalse($ids->contains($withoutAccess->id));
    }
}
