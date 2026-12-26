{{-- =========================================================================
     FLOATING CATALOG CHAT ASSISTANT WIDGET (PUBLIC WEB CATALOG ONLY)
     Mendukung Light & Dark Mode, Responsive Desktop/Mobile, & 24/7 Ready
========================================================================= --}}
<div id="catalogChatWidget"
    x-data="catalogChatAssistant()"
    x-init="init()"
    @keydown.escape.window="if (open) open = false"
    class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-[70] flex flex-col items-end">

    {{-- CHAT PANEL --}}
    <div x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="mb-3 w-[calc(100vw-2rem)] sm:w-[390px] h-[75vh] max-h-[calc(100vh-6rem)] sm:h-[560px] rounded-2xl border border-zinc-200/90 dark:border-[#2e4c84] bg-white dark:bg-[#11203d] shadow-2xl shadow-zinc-950/20 dark:shadow-black/50 flex flex-col overflow-hidden">

        {{-- HEADER --}}
        <div class="px-4 py-3 bg-[#0b162c] dark:bg-[#0b162c] border-b border-white/10 flex items-center justify-between gap-2.5 shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="relative w-9 h-9 rounded-xl bg-accent/20 border border-accent/40 text-accent flex items-center justify-center shrink-0">
                    <i class="bi bi-stars text-base" aria-hidden="true"></i>
                    <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-400 ring-2 ring-[#0b162c]"></span>
                </div>
                <div class="min-w-0">
                    <p class="text-xs sm:text-sm font-bold text-white truncate">Asisten Cetak Cipta Grafika</p>
                    <p class="text-[11px] text-emerald-300/90 font-medium flex items-center gap-1.5 whitespace-nowrap">
                        <span>Aktif 24 Jam</span>
                        <span class="opacity-50">·</span>
                        <span class="text-slate-300 truncate">Panduan Produk &amp; Bahan</span>
                    </p>
                </div>
            </div>

            <button type="button" @click="open = false" title="Tutup chat" aria-label="Tutup chat"
                class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 flex items-center justify-center transition cursor-pointer shrink-0">
                <i class="bi bi-x-lg text-xs"></i>
            </button>
        </div>

        {{-- SUB-HEADER ACTION BAR --}}
        <div class="px-4 py-2 bg-zinc-100/85 dark:bg-[#0d1930] border-b border-zinc-200/80 dark:border-[#2e4c84]/70 flex items-center justify-between gap-2 shrink-0">
            <div class="flex items-center gap-1.5 min-w-0">
                <span class="w-1.5 h-1.5 rounded-full" :class="messages.length > 0 ? 'bg-accent' : 'bg-emerald-400'"></span>
                <span class="text-[11px] font-semibold text-zinc-600 dark:text-slate-300 truncate"
                    x-text="messages.length > 0 ? 'Percakapan Aktif' : 'Percakapan Baru'"></span>
            </div>

            <button type="button" @click="resetChat()" title="Buat percakapan baru" aria-label="Buat percakapan baru"
                class="group inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-accent/40 bg-accent/10 hover:bg-accent text-zinc-800 dark:text-slate-100 hover:text-white text-[11px] font-bold transition-all cursor-pointer shadow-sm shrink-0">
                <svg class="w-3.5 h-3.5 text-accent group-hover:text-white transition-transform duration-200 group-hover:rotate-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3H5a2 2 0 0 0-2 2v14l4-3h10a2 2 0 0 0 2-2v-3"/>
                    <path d="M18 3v6"/>
                    <path d="M15 6h6"/>
                </svg>
                <span>Chat Baru</span>
            </button>
        </div>

        {{-- MESSAGES AREA --}}
        <div x-ref="chatScroll"
            class="flex-1 overflow-y-auto px-4 py-4 space-y-3 bg-zinc-50/80 dark:bg-[#0f1d38]">

            {{-- EMPTY / WELCOME HERO STATE + QUICK INTENT SHORTCUTS --}}
            <template x-if="messages.length === 0 && !typing">
                <div class="py-3 flex flex-col items-center text-center">
                    <div class="relative mb-3.5 flex items-center justify-center">
                        <span class="cg-hero-pulse absolute -inset-1 rounded-2xl bg-accent/25"></span>
                        <span class="cg-hero-ring absolute -inset-1.5 rounded-2xl border border-accent/35"></span>
                        <div class="cg-hero-float relative w-14 h-14 rounded-2xl bg-gradient-to-br from-accent/25 via-accent/15 to-amber-500/10 dark:from-accent/30 dark:via-accent/20 dark:to-[#1e3562] border border-accent/45 text-accent flex items-center justify-center shadow-lg shadow-accent/15 transition-transform duration-300 hover:scale-105">
                            <i class="bi bi-chat-square-quote-fill text-xl" aria-hidden="true"></i>
                            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-[#0b162c] dark:bg-accent text-accent dark:text-white border border-accent/50 flex items-center justify-center shadow-sm">
                                <i class="bi bi-stars text-[10px] cg-hero-sparkle" aria-hidden="true"></i>
                            </span>
                        </div>
                    </div>
                    <h4 class="text-sm sm:text-[15px] font-extrabold text-zinc-900 dark:text-white tracking-tight">
                        Asisten Cetak Siap Membantu
                    </h4>
                    <p class="mt-1 max-w-[290px] text-[11.5px] leading-relaxed text-zinc-500 dark:text-slate-300">
                        Ketik kebutuhan cetak Anda atau pilih shortcut topik di bawah ini agar lebih cepat &amp; tepat.
                    </p>

                    {{-- QUICK INTENT SHORTCUTS --}}
                    <div class="w-full mt-5 text-left">
                        <div class="flex items-center justify-between mb-2 px-0.5">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-zinc-500 dark:text-slate-400">
                                Quick Intent Shortcuts
                            </span>
                            <span class="text-[10px] text-zinc-400 dark:text-slate-500 inline-flex items-center gap-1">
                                <span>Geser</span>
                                <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>

                        <div class="flex items-center gap-2 overflow-x-auto pb-2 snap-x snap-mandatory cg-chat-scroll-x">
                            <template x-for="(sc, sIdx) in shortcuts" :key="'sc-' + sIdx">
                                <button type="button" @click="sendShortcut(sc)"
                                    class="snap-start shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#16294d] hover:border-accent dark:hover:border-accent hover:bg-accent/5 dark:hover:bg-accent/15 text-zinc-800 dark:text-slate-100 text-[11.5px] font-semibold shadow-sm transition cursor-pointer">
                                    <i class="bi text-accent text-xs" :class="sc.icon" aria-hidden="true"></i>
                                    <span class="whitespace-nowrap" x-text="sc.label"></span>
                                </button>
                            </template>
                        </div>

                        <div class="mt-2.5 rounded-xl border border-zinc-200/80 dark:border-[#2e4c84]/80 bg-white/80 dark:bg-[#16294d]/60 px-3 py-2 flex items-start gap-2">
                            <i class="bi bi-lightbulb-fill text-accent text-xs mt-0.5 shrink-0" aria-hidden="true"></i>
                            <p class="text-[11px] leading-relaxed text-zinc-600 dark:text-slate-300">
                                Contoh ketik: <span class="font-semibold text-zinc-800 dark:text-white">"stiker botol tahan air"</span> atau <span class="font-semibold text-zinc-800 dark:text-white">"spanduk acara 3x1m"</span>.
                            </p>
                        </div>
                    </div>
                </div>
            </template>

            <template x-for="(msg, idx) in messages" :key="msg.id || idx">
                <div class="flex flex-col" :class="msg.role === 'user' ? 'items-end' : 'items-start'">

                    {{-- BUBBLE --}}
                    <div class="max-w-[88%] rounded-2xl px-3.5 py-2.5 text-xs sm:text-[13px] leading-relaxed shadow-sm"
                        :class="msg.role === 'user'
                            ? 'bg-accent text-white rounded-br-md font-medium'
                            : 'bg-white dark:bg-[#16294d] text-zinc-800 dark:text-slate-100 border border-zinc-200/80 dark:border-[#2e4c84]/80 rounded-bl-md'">
                        <div class="whitespace-pre-line" x-html="formatBotHtml(msg.text)"></div>
                    </div>

                    {{-- RECOMMENDED PRODUCTS (BOT ONLY) --}}
                    <template x-if="msg.role === 'bot' && Array.isArray(msg.products) && msg.products.length > 0">
                        <div class="mt-2 space-y-1.5 w-[90%]">
                            <template x-for="(prod, pIdx) in msg.products" :key="'p-' + pIdx">
                                <a :href="prod.url"
                                    class="flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl border border-zinc-200/90 dark:border-[#2e4c84] bg-white dark:bg-[#16294d] hover:border-accent dark:hover:border-accent shadow-sm transition group">
                                    <div class="min-w-0">
                                        <p class="text-[11.5px] font-bold text-zinc-900 dark:text-white truncate group-hover:text-accent transition" x-text="prod.title"></p>
                                        <p class="text-[10px] text-zinc-500 dark:text-slate-400 truncate" x-text="prod.category_name"></p>
                                    </div>
                                    <span class="shrink-0 text-[10.5px] font-bold text-accent inline-flex items-center gap-1">
                                        <span>Buka</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </span>
                                </a>
                            </template>
                        </div>
                    </template>

                    {{-- QUICK REPLIES (BOT ONLY) --}}
                    <template x-if="msg.role === 'bot' && Array.isArray(msg.quickReplies) && msg.quickReplies.length > 0">
                        <div class="mt-2 flex flex-wrap gap-1.5 max-w-[92%]">
                            <template x-for="(qr, qIdx) in msg.quickReplies" :key="qIdx">
                                <button type="button" @click="sendMessage(qr.query || qr.label)"
                                    class="px-2.5 py-1 rounded-full text-[11px] font-semibold border border-accent/40 bg-accent/10 hover:bg-accent hover:text-white text-zinc-800 dark:text-slate-100 transition cursor-pointer">
                                    <span x-text="qr.label"></span>
                                </button>
                            </template>
                        </div>
                    </template>

                    {{-- SOFT HANDOVER WHATSAPP BUTTON (IF SUGGESTED) --}}
                    <template x-if="msg.role === 'bot' && msg.waUrl">
                        <a :href="msg.waUrl" target="_blank" rel="noopener"
                            class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition">
                            <i class="bi bi-whatsapp"></i>
                            <span>Lanjutkan ke WhatsApp Admin</span>
                        </a>
                    </template>
                </div>
            </template>

            {{-- TYPING INDICATOR --}}
            <div x-show="typing" class="flex items-start">
                <div class="rounded-2xl rounded-bl-md px-3.5 py-2.5 bg-white dark:bg-[#16294d] border border-zinc-200/80 dark:border-[#2e4c84]/80 shadow-sm flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent animate-bounce" style="animation-delay: 0ms;"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-accent animate-bounce" style="animation-delay: 150ms;"></span>
                    <span class="w-1.5 h-1.5 rounded-full bg-accent animate-bounce" style="animation-delay: 300ms;"></span>
                </div>
            </div>
        </div>

        {{-- SHORTCUTS POPOVER DRAWER (TOGGLED BY [/] TOPIK) --}}
        <div x-show="shortcutsOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="px-3 py-2.5 bg-zinc-100/95 dark:bg-[#0d1930] border-t border-zinc-200/90 dark:border-[#2e4c84]/90 shrink-0">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-zinc-500 dark:text-slate-400">
                    Pilih Topik Percetakan
                </span>
                <button type="button" @click="shortcutsOpen = false"
                    class="text-[10.5px] font-semibold text-zinc-500 hover:text-zinc-800 dark:text-slate-400 dark:hover:text-white cursor-pointer">
                    Tutup
                </button>
            </div>
            <div class="flex flex-wrap gap-1.5 max-h-28 overflow-y-auto">
                <template x-for="(sc, sIdx) in shortcuts" :key="'pop-' + sIdx">
                    <button type="button" @click="sendShortcut(sc)"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#16294d] hover:border-accent dark:hover:border-accent text-zinc-800 dark:text-slate-100 text-[11px] font-semibold transition cursor-pointer">
                        <i class="bi text-accent text-[11px]" :class="sc.icon" aria-hidden="true"></i>
                        <span x-text="sc.label"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- FOOTER INPUT --}}
        <form @submit.prevent="submitInput()"
            class="p-3 bg-white dark:bg-[#11203d] border-t border-zinc-200/80 dark:border-[#2e4c84]/80 shrink-0">
            <div class="flex items-center gap-2">
                <input type="text"
                    x-model="draft"
                    autocomplete="off"
                    maxlength="400"
                    placeholder="Tanya kebutuhan cetak atau pilih [/] Topik..."
                    class="flex-1 h-10 px-3.5 rounded-xl text-xs sm:text-[13px] bg-zinc-100/90 dark:bg-[#0f1d38] border border-zinc-200 dark:border-[#2e4c84] text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400 focus:outline-none focus:border-accent transition">
                <button type="submit"
                    :disabled="typing || !draft.trim()"
                    aria-label="Kirim pesan"
                    class="w-10 h-10 rounded-xl bg-accent hover:brightness-110 disabled:opacity-45 disabled:cursor-not-allowed text-white flex items-center justify-center shrink-0 transition cursor-pointer shadow-sm">
                    <i class="bi bi-send-fill text-sm"></i>
                </button>
            </div>
            <div class="mt-2 flex items-center justify-between gap-2">
                <button type="button" @click="shortcutsOpen = !shortcutsOpen"
                    :class="shortcutsOpen ? 'border-accent bg-accent/15 text-accent' : 'border-zinc-200 dark:border-[#2e4c84] bg-zinc-100/90 dark:bg-[#0f1d38] text-zinc-700 dark:text-slate-200 hover:border-accent'"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-semibold transition cursor-pointer">
                    <span class="px-1 py-0.2 rounded bg-zinc-200/80 dark:bg-[#1e3562] text-[10px] font-mono font-bold">[/]</span>
                    <span>Topik</span>
                </button>
                <span class="inline-flex items-center gap-1.5 text-[10.5px] font-medium text-zinc-500 dark:text-slate-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>Aktif 24 Jam · Estimator Resmi</span>
                </span>
            </div>
        </form>
    </div>

    {{-- FLOATING TRIGGER BUTTON --}}
    <button type="button"
        @click="toggle()"
        aria-label="Buka Asisten Cetak Cipta Grafika"
        class="group relative inline-flex items-center gap-2.5 px-4 py-3 sm:px-5 sm:py-3.5 rounded-full bg-[#0b162c] dark:bg-accent text-white border border-white/15 dark:border-accent shadow-xl shadow-zinc-950/25 hover:scale-[1.03] active:scale-[0.98] transition-all cursor-pointer">
        <span class="relative flex h-2.5 w-2.5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-400"></span>
        </span>
        <i class="bi text-base" :class="open ? 'bi-x-lg' : 'bi-chat-dots-fill'"></i>
        <span class="text-xs sm:text-sm font-bold tracking-tight" x-text="open ? 'Tutup' : 'Tanya Cetak'"></span>
    </button>
</div>

<style>
    .cg-chat-scroll-x::-webkit-scrollbar {
        height: 5px;
    }
    .cg-chat-scroll-x::-webkit-scrollbar-track {
        background: transparent;
    }
    .cg-chat-scroll-x::-webkit-scrollbar-thumb {
        background: rgba(212, 160, 23, 0.35);
        border-radius: 9999px;
    }
    .cg-chat-scroll-x::-webkit-scrollbar-thumb:hover {
        background: rgba(212, 160, 23, 0.65);
    }
    @keyframes cgHeroFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-4px); }
    }
    @keyframes cgHeroPulse {
        0%, 100% { transform: scale(0.96); opacity: 0.35; }
        50% { transform: scale(1.12); opacity: 0.7; }
    }
    @keyframes cgHeroRing {
        0% { transform: scale(0.96); opacity: 0.75; }
        75% { transform: scale(1.24); opacity: 0; }
        100% { transform: scale(1.24); opacity: 0; }
    }
    @keyframes cgHeroSparkle {
        0%, 100% { transform: scale(1) rotate(0deg); }
        50% { transform: scale(1.22) rotate(15deg); }
    }
    .cg-hero-float {
        animation: cgHeroFloat 1.8s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        will-change: transform;
    }
    .cg-hero-pulse {
        animation: cgHeroPulse 1.6s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        will-change: transform, opacity;
    }
    .cg-hero-ring {
        animation: cgHeroRing 1.5s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        will-change: transform, opacity;
    }
    .cg-hero-sparkle {
        animation: cgHeroSparkle 1.4s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        will-change: transform;
    }
</style>

<script>
    function catalogChatAssistant() {
        const WA_NUMBER = '6285212821022';
        const VISITOR_KEY = 'cg_chat_visitor_uuid_v1';
        const SESSION_KEY = 'cg_chat_session_token_v1';
        const LAST_ACTIVE_KEY = 'cg_chat_last_active_v1';
        const TTL_MS = 7 * 24 * 60 * 60 * 1000;

        const HISTORY_URL = @json(route('catalog_chat_history'));
        const ASK_URL = @json(route('catalog_chat_ask'));
        const RESET_URL = @json(route('catalog_chat_reset'));
        const CSRF_URL = @json(route('user_baskets_csrf_token'));

        async function getCsrfToken(forceRefresh = false) {
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (!forceRefresh && meta && meta.getAttribute('content')) {
                return meta.getAttribute('content');
            }
            try {
                const res = await fetch(CSRF_URL, { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    if (data?.token) {
                        if (meta) meta.setAttribute('content', data.token);
                        return data.token;
                    }
                }
            } catch (e) {}
            return meta?.getAttribute('content') || '';
        }

        const QUICK_SHORTCUTS = [
            { icon: 'bi-cup-hot', label: 'Menu Kafe Tahan Air', query: 'mau bikin buku menu kafe yang tahan air' },
            { icon: 'bi-tags', label: 'Stiker & Label Kemasan', query: 'rekomendasi stiker label kemasan produk' },
            { icon: 'bi-easel', label: 'Banner Berdiri Acara', query: 'banner berdiri buat acara' },
            { icon: 'bi-file-earmark-text', label: 'Cetak Skripsi / Dokumen BW', query: 'cetak skripsi hitam putih' },
            { icon: 'bi-calendar3', label: 'Brosur & Kalender', query: 'cetak brosur dan kalender' },
            { icon: 'bi-person-badge', label: 'Lanyard & ID Card', query: 'cetak id card dan lanyard' },
            { icon: 'bi-award', label: 'Plakat & Souvenir', query: 'bikin plakat akrilik dan souvenir' },
            { icon: 'bi-layers', label: 'Panduan Bahan & Laminasi', query: 'perbedaan bahan art carton dan laminasi doff glossy' },
            { icon: 'bi-cart-check', label: 'Cara Pesan & Pembayaran', query: 'bagaimana cara pesan dan pembayarannya' }
        ];

        function getOrCreateVisitorUuid() {
            try {
                let id = localStorage.getItem(VISITOR_KEY);
                if (!id || id.length < 8) {
                    id = (window.crypto && typeof window.crypto.randomUUID === 'function')
                        ? window.crypto.randomUUID()
                        : 'v-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10);
                    localStorage.setItem(VISITOR_KEY, id);
                }
                return id;
            } catch (e) {
                return 'v-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10);
            }
        }

        function getValidSessionToken() {
            try {
                const token = localStorage.getItem(SESSION_KEY);
                const lastActive = parseInt(localStorage.getItem(LAST_ACTIVE_KEY) || '0', 10);
                if (!token || !lastActive || (Date.now() - lastActive) > TTL_MS) {
                    localStorage.removeItem(SESSION_KEY);
                    localStorage.removeItem(LAST_ACTIVE_KEY);
                    return null;
                }
                return token;
            } catch (e) {
                return null;
            }
        }

        function persistSessionToken(token) {
            if (!token) return;
            try {
                localStorage.setItem(SESSION_KEY, token);
                localStorage.setItem(LAST_ACTIVE_KEY, String(Date.now()));
            } catch (e) {}
        }

        return {
            open: false,
            typing: false,
            shortcutsOpen: false,
            draft: '',
            shortcuts: QUICK_SHORTCUTS,
            visitorUuid: getOrCreateVisitorUuid(),
            sessionToken: getValidSessionToken(),
            messages: [],

            async init() {
                this.messages = [];
                await this.loadHistory();
            },

            async loadHistory() {
                if (!this.sessionToken) return;
                try {
                    const params = new URLSearchParams({
                        visitor_uuid: this.visitorUuid,
                        session_token: this.sessionToken,
                        page_url: window.location.href
                    });
                    const res = await fetch(`${HISTORY_URL}?${params.toString()}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) return;
                    const json = await res.json();
                    if (json.success && json.session_token && Array.isArray(json.messages) && json.messages.length > 0) {
                        this.sessionToken = json.session_token;
                        persistSessionToken(json.session_token);
                        this.messages = json.messages;
                    } else if (json.success && !json.session_token) {
                        this.sessionToken = null;
                        localStorage.removeItem(SESSION_KEY);
                        localStorage.removeItem(LAST_ACTIVE_KEY);
                    }
                } catch (e) {
                    // Keep welcome state silently
                }
            },

            toggle() {
                this.open = !this.open;
                if (this.open) {
                    this.$nextTick(() => this.scrollToBottom());
                }
            },

            sendShortcut(sc) {
                if (!sc || this.typing) return;
                this.shortcutsOpen = false;
                this.sendMessage(sc.query || sc.label);
            },

            async resetChat() {
                this.messages = [];
                this.shortcutsOpen = false;
                this.draft = '';
                this.$nextTick(() => this.scrollToBottom());

                let csrf = await getCsrfToken();
                try {
                    let res = await fetch(RESET_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            visitor_uuid: this.visitorUuid,
                            page_url: window.location.href
                        })
                    });
                    if (res.status === 419) {
                        csrf = await getCsrfToken(true);
                        res = await fetch(RESET_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                visitor_uuid: this.visitorUuid,
                                page_url: window.location.href
                            })
                        });
                    }
                    if (res.ok) {
                        const json = await res.json();
                        if (json.success && json.session_token) {
                            this.sessionToken = json.session_token;
                            persistSessionToken(json.session_token);
                        }
                    }
                } catch (e) {
                    try {
                        localStorage.removeItem(SESSION_KEY);
                        localStorage.removeItem(LAST_ACTIVE_KEY);
                    } catch (err) {}
                    this.sessionToken = null;
                }
            },

            scrollToBottom() {
                const el = this.$refs.chatScroll;
                if (el) {
                    el.scrollTop = el.scrollHeight;
                }
            },

            escapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            },

            formatBotHtml(text) {
                const escaped = this.escapeHtml(text);
                return escaped
                    .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\*(.+?)\*/g, '<em>$1</em>');
            },

            buildWaUrl(question) {
                const msg = `Halo Admin Cipta Grafika,\nSaya ingin konsultasi mengenai:\n"${String(question || '').trim()}"`;
                return `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(msg)}`;
            },

            submitInput() {
                const text = (this.draft || '').trim();
                if (!text || this.typing) return;
                if (text === '/' || text.toLowerCase() === '/topik') {
                    this.draft = '';
                    this.shortcutsOpen = true;
                    return;
                }
                this.shortcutsOpen = false;
                this.draft = '';
                this.sendMessage(text);
            },

            async sendMessage(text) {
                const cleanText = String(text || '').trim();
                if (!cleanText || this.typing) return;

                this.messages.push({
                    id: 'u-' + Date.now(),
                    role: 'user',
                    text: cleanText
                });

                this.typing = true;
                this.$nextTick(() => this.scrollToBottom());

                try {
                    let csrf = await getCsrfToken();
                    let res = await fetch(ASK_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            visitor_uuid: this.visitorUuid,
                            session_token: this.sessionToken,
                            message: cleanText,
                            page_url: window.location.href
                        })
                    });

                    if (res.status === 419) {
                        csrf = await getCsrfToken(true);
                        res = await fetch(ASK_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                visitor_uuid: this.visitorUuid,
                                session_token: this.sessionToken,
                                message: cleanText,
                                page_url: window.location.href
                            })
                        });
                    }

                    const json = await res.json();
                    if (res.ok && json.success && json.reply) {
                        if (json.session_token) {
                            this.sessionToken = json.session_token;
                            persistSessionToken(json.session_token);
                        }
                        this.messages.push({
                            id: 'b-' + Date.now(),
                            role: 'bot',
                            text: json.reply.text || '',
                            products: Array.isArray(json.reply.products) ? json.reply.products : [],
                            quickReplies: Array.isArray(json.reply.quickReplies) ? json.reply.quickReplies : [],
                            waUrl: json.reply.waUrl || null
                        });
                    } else {
                        this.messages.push({
                            id: 'b-' + Date.now(),
                            role: 'bot',
                            text: 'Maaf, koneksi sedang sibuk. Anda dapat langsung melanjutkan pertanyaan ini ke WhatsApp Admin kami.',
                            products: [],
                            quickReplies: [],
                            waUrl: this.buildWaUrl(cleanText)
                        });
                    }
                } catch (e) {
                    this.messages.push({
                        id: 'b-' + Date.now(),
                        role: 'bot',
                        text: 'Maaf, terjadi gangguan jaringan. Silakan lanjutkan pertanyaan ini langsung via WhatsApp Admin kami.',
                        products: [],
                        quickReplies: [],
                        waUrl: this.buildWaUrl(cleanText)
                    });
                } finally {
                    this.typing = false;
                    this.$nextTick(() => this.scrollToBottom());
                }
            }
        };
    }
</script>
