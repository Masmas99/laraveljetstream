document.addEventListener('alpine:init', () => {
    window.Alpine.data('chatApp', (config = {}) => ({
        authId: config.authId,
        canSend: Boolean(config.canSend),
        endpoints: config.endpoints ?? {},
        conversations: [],
        activeId: null,
        activeConversation: null,
        messages: [],
        body: '',
        sending: false,
        loadingConversations: false,
        loadingMessages: false,
        loadingOlder: false,
        hasMore: false,
        beforeId: null,
        conversationSearch: '',
        userSearch: '',
        userResults: [],
        loadingUsers: false,
        showNewChat: false,
        showListOnMobile: true,
        echo: null,
        conversationTimer: null,
        userTimer: null,

        init() {
            this.fetchConversations();
            this.subscribe();

            this.$watch('conversationSearch', () => {
                clearTimeout(this.conversationTimer);
                this.conversationTimer = setTimeout(() => this.fetchConversations(), 200);
            });

            this.$watch('userSearch', () => {
                clearTimeout(this.userTimer);
                this.userTimer = setTimeout(() => this.searchUsers(), 200);
            });

            this.onNavigating = () => this.unsubscribe();
            document.addEventListener('livewire:navigating', this.onNavigating);
        },

        destroy() {
            clearTimeout(this.conversationTimer);
            clearTimeout(this.userTimer);

            if (this.onNavigating) {
                document.removeEventListener('livewire:navigating', this.onNavigating);
            }

            this.unsubscribe();
        },

        endpoint(key, id = null) {
            const url = this.endpoints[key] ?? '';

            return id === null ? url : url.replace('__ID__', id);
        },

        // ----------------------------------------------------------------
        // Realtime
        // ----------------------------------------------------------------
        subscribe() {
            if (!window.Echo) {
                return;
            }

            this.echo = window.Echo.private(`chat.${this.authId}`);
            this.echo.listen('.MessageSent', (message) => this.onMessageReceived(message));
            this.echo.listen('.MessagesRead', (payload) => this.onMessagesRead(payload));
        },

        unsubscribe() {
            if (window.Echo) {
                window.Echo.leave(`chat.${this.authId}`);
            }

            this.echo = null;
        },

        onMessageReceived(message) {
            if (!message || message.conversation_id == null) {
                return;
            }

            const conversationId = Number(message.conversation_id);
            const isMine = Number(message.sender_id) === Number(this.authId);
            const isActive = this.activeId === conversationId;
            const existing = this.conversations.find((item) => item.id === conversationId);

            if (existing) {
                existing.last_message = {
                    id: message.id,
                    sender_id: message.sender_id,
                    body: message.body,
                    created_at: message.created_at,
                };
                existing.last_message_at = message.created_at;

                if (!isMine && !isActive) {
                    existing.unread_count = (existing.unread_count ?? 0) + 1;
                }

                this.conversations = [
                    existing,
                    ...this.conversations.filter((item) => item.id !== conversationId),
                ];

                if (isActive) {
                    this.activeConversation = existing;
                }
            } else {
                this.fetchConversations();
            }

            if (isActive) {
                this.pushMessage(message);
                this.scrollToBottom();

                if (!isMine) {
                    this.markRead(conversationId);
                }
            } else if (!isMine) {
                window.showToast?.(`Pesan baru dari ${message.sender_name ?? 'pengguna'}.`, 'info');
            }
        },

        onMessagesRead(payload) {
            if (!payload || Number(payload.reader_id) === Number(this.authId)) {
                return;
            }

            if (Number(payload.conversation_id) !== this.activeId) {
                return;
            }

            this.messages = this.messages.map((message) => (
                Number(message.sender_id) === Number(this.authId) && !message.read_at
                    ? { ...message, read_at: payload.read_at }
                    : message
            ));
        },

        // ----------------------------------------------------------------
        // Conversations
        // ----------------------------------------------------------------
        async fetchConversations() {
            this.loadingConversations = true;

            try {
                const { data } = await window.axios.get(this.endpoint('conversations'), {
                    params: { search: this.conversationSearch },
                });

                this.conversations = data.data ?? [];

                if (this.activeId) {
                    const active = this.conversations.find((item) => item.id === this.activeId);

                    if (active) {
                        this.activeConversation = active;
                    }
                }
            } catch (error) {
                window.showToast?.('Gagal memuat daftar percakapan.', 'error');
            } finally {
                this.loadingConversations = false;
            }
        },

        async selectConversation(conversationId) {
            this.activeId = conversationId;
            this.showListOnMobile = false;
            this.activeConversation = this.conversations.find((item) => item.id === conversationId) ?? null;
            this.messages = [];
            this.hasMore = false;
            this.beforeId = null;

            await this.loadMessages();

            if (this.activeConversation) {
                this.activeConversation.unread_count = 0;
            }

            this.markRead(conversationId);
            this.focusComposer();
        },

        backToList() {
            this.showListOnMobile = true;
        },

        async loadMessages() {
            if (!this.activeId) {
                return;
            }

            this.loadingMessages = true;

            try {
                const { data } = await window.axios.get(this.endpoint('messages', this.activeId));

                this.messages = data.data ?? [];
                this.hasMore = Boolean(data.has_more);
                this.beforeId = this.messages.length ? this.messages[0].id : null;
                this.scrollToBottom();
            } catch (error) {
                window.showToast?.('Gagal memuat pesan.', 'error');
            } finally {
                this.loadingMessages = false;
            }
        },

        async loadOlder() {
            if (!this.activeId || !this.hasMore || this.loadingOlder || !this.beforeId) {
                return;
            }

            this.loadingOlder = true;

            try {
                const container = this.$refs.messages;
                const previousHeight = container ? container.scrollHeight : 0;

                const { data } = await window.axios.get(this.endpoint('messages', this.activeId), {
                    params: { before_id: this.beforeId },
                });

                this.messages = [...(data.data ?? []), ...this.messages];
                this.hasMore = Boolean(data.has_more);
                this.beforeId = this.messages.length ? this.messages[0].id : null;

                this.$nextTick(() => {
                    if (container) {
                        container.scrollTop = container.scrollHeight - previousHeight;
                    }
                });
            } catch (error) {
                window.showToast?.('Gagal memuat pesan sebelumnya.', 'error');
            } finally {
                this.loadingOlder = false;
            }
        },

        // ----------------------------------------------------------------
        // Composer
        // ----------------------------------------------------------------
        async send() {
            const body = this.body.trim();

            if (!body || !this.activeId || this.sending || !this.canSend) {
                return;
            }

            const original = this.body;
            this.body = '';
            this.sending = true;

            try {
                const { data } = await window.axios.post(
                    this.endpoint('messages', this.activeId),
                    { body },
                );

                this.pushMessage(data.message);
                this.applyLatestMessage(data.message);
                this.scrollToBottom();
            } catch (error) {
                this.body = original;

                const message = error.response?.data?.message
                    ?? error.response?.data?.errors?.body?.[0]
                    ?? 'Pesan gagal dikirim.';

                window.showToast?.(message, 'error');
            } finally {
                this.sending = false;
                this.focusComposer();
            }
        },

        async markRead(conversationId) {
            if (!conversationId) {
                return;
            }

            try {
                await window.axios.post(this.endpoint('read', conversationId));
            } catch (error) {
                // Read receipts are best-effort; ignore transport failures.
            }
        },

        // ----------------------------------------------------------------
        // Helpers
        // ----------------------------------------------------------------
        pushMessage(message) {
            if (!message) {
                return;
            }

            if (this.messages.some((existing) => existing.id === message.id)) {
                return;
            }

            this.messages = [...this.messages, message].sort((first, second) => first.id - second.id);
        },

        applyLatestMessage(message) {
            const conversation = this.conversations.find((item) => item.id === message.conversation_id);

            if (!conversation) {
                return;
            }

            conversation.last_message = {
                id: message.id,
                sender_id: message.sender_id,
                body: message.body,
                created_at: message.created_at,
            };
            conversation.last_message_at = message.created_at;
            conversation.unread_count = 0;

            this.conversations = [
                conversation,
                ...this.conversations.filter((item) => item.id !== conversation.id),
            ];
            this.activeConversation = conversation;
        },

        focusComposer() {
            this.$nextTick(() => {
                this.$refs.composer?.focus();
            });
        },

        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.messages;

                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        },

        // ----------------------------------------------------------------
        // New conversation
        // ----------------------------------------------------------------
        openNewChat() {
            this.showNewChat = true;
            this.userSearch = '';
            this.searchUsers();
        },

        closeNewChat() {
            this.showNewChat = false;
        },

        async searchUsers() {
            this.loadingUsers = true;

            try {
                const { data } = await window.axios.get(this.endpoint('users'), {
                    params: { search: this.userSearch },
                });

                this.userResults = data.data ?? [];
            } catch (error) {
                window.showToast?.('Gagal memuat daftar pengguna.', 'error');
            } finally {
                this.loadingUsers = false;
            }
        },

        async startChat(userId) {
            try {
                const { data } = await window.axios.post(this.endpoint('start'), {
                    user_id: userId,
                });

                const conversation = data.conversation;
                this.upsertConversation(conversation);
                this.showNewChat = false;
                this.userSearch = '';
                this.userResults = [];
                await this.selectConversation(conversation.id);
            } catch (error) {
                const message = error.response?.data?.message ?? 'Gagal memulai percakapan.';
                window.showToast?.(message, 'error');
            }
        },

        upsertConversation(conversation) {
            const index = this.conversations.findIndex((item) => item.id === conversation.id);

            if (index >= 0) {
                this.conversations[index] = conversation;
            } else {
                this.conversations = [conversation, ...this.conversations];
            }
        },

        // ----------------------------------------------------------------
        // Formatting
        // ----------------------------------------------------------------
        formatTime(value) {
            if (!value) {
                return '';
            }

            const date = new Date(value);

            if (Number.isNaN(date.getTime())) {
                return '';
            }

            return new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
            }).format(date);
        },

        formatListTime(value) {
            if (!value) {
                return '';
            }

            const date = new Date(value);

            if (Number.isNaN(date.getTime())) {
                return '';
            }

            const now = new Date();

            if (date.toDateString() === now.toDateString()) {
                return this.formatTime(value);
            }

            return new Intl.DateTimeFormat('id-ID', {
                day: '2-digit',
                month: 'short',
            }).format(date);
        },
    }));
});
