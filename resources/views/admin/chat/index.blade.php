<x-admin-layout title="Chat">
    <div class="mx-auto max-w-6xl"
         x-data="chatApp(@js($chatConfig))"
         @keydown.escape.window="closeNewChat()">
        {{-- Page heading --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Chat</h1>
                <p class="mt-1 text-sm text-gray-500">Percakapan langsung antar pengguna panel admin.</p>
            </div>

            <button type="button"
                    @click="openNewChat()"
                    class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 sm:self-auto">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Percakapan baru
            </button>
        </div>

        {{-- Chat card --}}
        <div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div class="grid h-[calc(100vh-15rem)] min-h-[30rem] grid-cols-1 lg:grid-cols-[20rem_1fr]">
                {{-- Conversation list --}}
                <aside class="min-h-0 flex-col border-b border-gray-200 lg:border-b-0 lg:border-r"
                       :class="showListOnMobile ? 'flex' : 'hidden lg:flex'">
                    <div class="shrink-0 border-b border-gray-100 p-3">
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z" />
                            </svg>
                            <input type="search"
                                   x-model="conversationSearch"
                                   autocomplete="off"
                                   placeholder="Cari percakapan"
                                   aria-label="Cari percakapan"
                                   class="block w-full rounded-xl border-gray-300 py-2 pl-10 text-sm focus:border-gray-900 focus:ring-gray-900">
                        </div>
                    </div>

                    <div class="chat-scroll min-h-0 flex-1 overflow-y-auto">
                        <template x-if="loadingConversations && conversations.length === 0">
                            <p class="px-4 py-8 text-center text-sm text-gray-500">Memuat percakapan...</p>
                        </template>

                        <template x-if="!loadingConversations && conversations.length === 0">
                            <div class="px-6 py-12 text-center">
                                <p class="text-sm font-medium text-gray-900">Belum ada percakapan</p>
                                <p class="mt-1 text-sm text-gray-500">Mulai percakapan baru dengan rekan admin.</p>
                            </div>
                        </template>

                        <template x-for="conversation in conversations" :key="conversation.id">
                            <button type="button"
                                    @click="selectConversation(conversation.id)"
                                    class="flex w-full items-center gap-3 px-4 py-3 text-left transition focus:outline-none focus:ring-2 focus:ring-inset focus:ring-gray-900"
                                    :class="activeId === conversation.id ? 'bg-gray-100' : 'hover:bg-gray-50/60'">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600"
                                      x-text="conversation.user?.initials ?? '?'"></span>

                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="truncate text-sm font-medium text-gray-900" x-text="conversation.user?.name ?? 'Pengguna'"></span>
                                        <span class="shrink-0 text-[11px] text-gray-400" x-text="formatListTime(conversation.last_message_at)"></span>
                                    </span>

                                    <span class="mt-0.5 flex items-center justify-between gap-2">
                                        <span class="truncate text-xs text-gray-500"
                                              x-text="conversation.last_message ? ((conversation.last_message.sender_id === authId ? 'Anda: ' : '') + conversation.last_message.body) : 'Mulai percakapan'"></span>

                                        <span x-show="conversation.unread_count > 0"
                                              x-cloak
                                              class="flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-gray-900 px-1.5 text-[11px] font-semibold text-white"
                                              x-text="conversation.unread_count"></span>
                                    </span>
                                </span>
                            </button>
                        </template>
                    </div>
                </aside>

                {{-- Conversation panel --}}
                <section class="min-h-0 flex-col" :class="showListOnMobile ? 'hidden lg:flex' : 'flex'">
                    <template x-if="activeConversation">
                        <div class="flex h-full min-h-0 flex-col">
                            <header class="flex shrink-0 items-center gap-3 border-b border-gray-200 px-4 py-3">
                                <button type="button"
                                        @click="backToList()"
                                        class="rounded-lg p-1.5 text-gray-500 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 lg:hidden">
                                    <span class="sr-only">Kembali ke daftar</span>
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </button>

                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-900 text-xs font-semibold text-white"
                                      x-text="activeConversation.user?.initials ?? '?'"></span>

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-gray-900" x-text="activeConversation.user?.name ?? 'Pengguna'"></p>
                                    <p class="truncate text-xs text-gray-500" x-text="activeConversation.user?.email ?? ''"></p>
                                </div>
                            </header>

                            <div x-ref="messages" class="chat-scroll min-h-0 flex-1 space-y-3 overflow-y-auto bg-gray-50/40 px-4 py-5">
                                <template x-if="hasMore">
                                    <div class="pb-1 text-center">
                                        <button type="button"
                                                @click="loadOlder()"
                                                :disabled="loadingOlder"
                                                class="rounded-lg px-3 py-1.5 text-xs font-medium text-gray-500 transition hover:bg-white hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 disabled:opacity-60">
                                            <span x-show="! loadingOlder">Muat pesan sebelumnya</span>
                                            <span x-show="loadingOlder" x-cloak>Memuat...</span>
                                        </button>
                                    </div>
                                </template>

                                <template x-if="loadingMessages">
                                    <p class="py-12 text-center text-sm text-gray-500">Memuat pesan...</p>
                                </template>

                                <template x-if="!loadingMessages && messages.length === 0">
                                    <div class="py-12 text-center">
                                        <p class="text-sm font-medium text-gray-900">Belum ada pesan</p>
                                        <p class="mt-1 text-sm text-gray-500">Kirim pesan pertama untuk memulai percakapan.</p>
                                    </div>
                                </template>

                                <template x-for="message in messages" :key="message.id">
                                    <div class="flex" :class="message.sender_id === authId ? 'justify-end' : 'justify-start'">
                                        <div class="max-w-[85%] sm:max-w-[70%]">
                                            <div class="whitespace-pre-wrap break-words rounded-2xl px-4 py-2.5 text-sm leading-relaxed"
                                                 :class="message.sender_id === authId ? 'bg-gray-900 text-white' : 'bg-white text-gray-900 ring-1 ring-gray-200'"
                                                 x-text="message.body"></div>

                                            <div class="mt-1 flex items-center gap-2 text-[11px] text-gray-400"
                                                 :class="message.sender_id === authId ? 'justify-end' : 'justify-start'">
                                                <span x-text="formatTime(message.created_at)"></span>

                                                <template x-if="message.sender_id === authId">
                                                    <span x-text="message.read_at ? 'Dibaca' : 'Terkirim'"></span>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="shrink-0 border-t border-gray-200 p-3 sm:p-4">
                                <template x-if="canSend">
                                    <form @submit.prevent="send()" class="flex items-end gap-2">
                                        <textarea x-ref="composer"
                                                  x-model="body"
                                                  rows="1"
                                                  @keydown.enter="if (! $event.shiftKey) { $event.preventDefault(); send(); }"
                                                  placeholder="Tulis pesan..."
                                                  aria-label="Tulis pesan"
                                                  class="h-11 max-h-40 flex-1 resize-none rounded-xl border-gray-300 py-2.5 text-sm focus:border-gray-900 focus:ring-gray-900"></textarea>

                                        <button type="submit"
                                                :disabled="! body.trim() || sending"
                                                class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 text-sm font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                                            <span x-show="! sending">Kirim</span>
                                            <span x-show="sending" x-cloak class="inline-flex items-center gap-2">
                                                <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" />
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z" />
                                                </svg>
                                                Mengirim
                                            </span>
                                        </button>
                                    </form>
                                </template>

                                <p x-show="! canSend" x-cloak class="text-sm text-gray-500">
                                    Anda tidak memiliki izin untuk mengirim pesan.
                                </p>
                            </div>
                        </div>
                    </template>

                    <template x-if="! activeConversation">
                        <div class="flex h-full items-center justify-center px-6 py-12 text-center">
                            <div>
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                                    </svg>
                                </span>
                                <p class="mt-4 text-sm font-medium text-gray-900">Pilih percakapan</p>
                                <p class="mt-1 text-sm text-gray-500">Pilih percakapan dari daftar atau mulai percakapan baru.</p>
                            </div>
                        </div>
                    </template>
                </section>
            </div>
        </div>

        {{-- New conversation modal --}}
        <div x-show="showNewChat"
             x-cloak
             x-transition.opacity
             class="fixed inset-0 z-50 flex items-end justify-center bg-gray-900/40 p-4 sm:items-center">
            <div x-show="showNewChat"
                 x-transition
                 @click.outside="closeNewChat()"
                 class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">Percakapan baru</h2>
                        <p class="mt-0.5 text-xs text-gray-500">Pilih pengguna untuk memulai chat.</p>
                    </div>

                    <button type="button"
                            @click="closeNewChat()"
                            class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-900">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="border-b border-gray-100 p-3">
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 10.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0Z" />
                        </svg>
                        <input type="search"
                               x-model="userSearch"
                               autocomplete="off"
                               placeholder="Cari nama atau email"
                               aria-label="Cari pengguna"
                               class="block w-full rounded-xl border-gray-300 py-2 pl-10 text-sm focus:border-gray-900 focus:ring-gray-900">
                    </div>
                </div>

                <div class="chat-scroll max-h-80 overflow-y-auto">
                    <template x-if="loadingUsers && userResults.length === 0">
                        <p class="px-5 py-8 text-center text-sm text-gray-500">Memuat pengguna...</p>
                    </template>

                    <template x-if="! loadingUsers && userResults.length === 0">
                        <p class="px-5 py-8 text-center text-sm text-gray-500">Pengguna tidak ditemukan.</p>
                    </template>

                    <template x-for="user in userResults" :key="user.id">
                        <button type="button"
                                @click="startChat(user.id)"
                                class="flex w-full items-center gap-3 px-5 py-3 text-left transition hover:bg-gray-50/60 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-gray-900">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600"
                                  x-text="user.initials"></span>

                            <span class="min-w-0">
                                <span class="block truncate text-sm font-medium text-gray-900" x-text="user.name"></span>
                                <span class="block truncate text-xs text-gray-500" x-text="user.email"></span>
                            </span>
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
