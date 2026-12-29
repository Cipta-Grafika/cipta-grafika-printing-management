{{-- Metode Pembayaran Resmi Cipta Grafika --}}
<div x-data="{
        copiedBank: '',
        qrisModalOpen: false,
        copyBank(bank, num) {
            navigator.clipboard?.writeText(num);
            this.copiedBank = bank;
            setTimeout(() => { this.copiedBank = ''; }, 1600);
        }
    }"
    @keydown.escape.window="if (qrisModalOpen) { qrisModalOpen = false; }"
    class="rounded-2xl border border-zinc-200/80 dark:border-white/15 bg-white/90 dark:bg-[#16294d]/90 p-4 space-y-2.5">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2 min-w-0">
            <span class="w-7 h-7 rounded-lg bg-accent/15 text-accent flex items-center justify-center text-xs shrink-0">
                <i class="bi bi-bank"></i>
            </span>
            <div class="min-w-0">
                <p class="text-xs font-extrabold text-zinc-900 dark:text-white leading-tight">Metode Pembayaran</p>
                <p class="text-[10.5px] text-zinc-500 dark:text-[#9fb0d0] truncate">Transfer Bank &amp; QRIS Resmi Cipta Grafika</p>
            </div>
        </div>
        <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25">
            Bank &amp; QRIS
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
        <div class="flex items-center justify-between gap-2 rounded-xl border border-zinc-200/80 dark:border-white/10 bg-zinc-50 dark:bg-[#0f1d38] px-3 py-2">
            <div class="min-w-0">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-sky-600 dark:text-sky-400">BCA</p>
                <p class="text-xs font-extrabold text-zinc-900 dark:text-white tracking-wide">109 2483929</p>
            </div>
            <button type="button" @click="copyBank('bca', '1092483929')"
                class="shrink-0 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-white dark:bg-white/[0.06] hover:border-accent text-[10px] font-bold text-zinc-700 dark:text-slate-200 transition cursor-pointer">
                <span x-text="copiedBank === 'bca' ? 'Tersalin' : 'Salin'"></span>
            </button>
        </div>

        <div class="flex items-center justify-between gap-2 rounded-xl border border-zinc-200/80 dark:border-white/10 bg-zinc-50 dark:bg-[#0f1d38] px-3 py-2">
            <div class="min-w-0">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 dark:text-amber-400">Mandiri</p>
                <p class="text-xs font-extrabold text-zinc-900 dark:text-white tracking-wide">132 0004681954</p>
            </div>
            <button type="button" @click="copyBank('mandiri', '1320004681954')"
                class="shrink-0 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-white dark:bg-white/[0.06] hover:border-accent text-[10px] font-bold text-zinc-700 dark:text-slate-200 transition cursor-pointer">
                <span x-text="copiedBank === 'mandiri' ? 'Tersalin' : 'Salin'"></span>
            </button>
        </div>
    </div>

    <div class="flex items-center justify-between gap-2 rounded-xl border border-dashed border-zinc-300/80 dark:border-[#355693] bg-zinc-50/70 dark:bg-[#0f1d38]/70 px-3 py-1.5 text-[11px]">
        <span class="text-zinc-500 dark:text-[#9fb0d0] font-medium">Atas Nama Rekening</span>
        <span class="font-extrabold text-zinc-900 dark:text-white">Fathi Bawazier</span>
    </div>

    {{-- QRIS Resmi Cipta Digital Print --}}
    <div class="flex items-center gap-3 rounded-xl border border-zinc-200/80 dark:border-white/10 bg-zinc-50 dark:bg-[#0f1d38] p-2.5">
        <button type="button" @click="qrisModalOpen = true" title="Perbesar QRIS"
            x-data="{ qrisLoaded: false }"
            x-init="$nextTick(() => { if ($refs.qrisThumb && $refs.qrisThumb.complete && $refs.qrisThumb.naturalWidth > 0) qrisLoaded = true; })"
            class="relative shrink-0 w-16 h-20 rounded-lg bg-white p-1 border border-zinc-200 dark:border-white/15 overflow-hidden hover:border-accent transition cursor-pointer">
            <span x-show="!qrisLoaded" class="absolute inset-0 bg-zinc-200/80 skeleton-wave pointer-events-none"></span>
            <img x-ref="qrisThumb" src="{{ asset('images/qris-cipta-digital-print.png') }}" alt="QRIS Cipta Digital Print"
                loading="lazy" decoding="async"
                x-on:load="if ($el.naturalWidth > 0) qrisLoaded = true"
                x-on:error="qrisLoaded = true"
                class="catalog-lazy-img w-full h-full object-contain transition-opacity duration-300"
                :class="qrisLoaded ? 'opacity-100' : 'opacity-0'">
        </button>
        <div class="min-w-0 flex-1 space-y-1">
            <div class="flex items-center gap-1.5 flex-wrap">
                <span class="px-1.5 py-0.5 rounded bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-[9.5px] font-extrabold uppercase tracking-wider">QRIS</span>
                <span class="text-[11px] font-extrabold text-zinc-900 dark:text-white truncate">CIPTA DIGITAL PRINT</span>
            </div>
            <p class="text-[10.5px] text-zinc-500 dark:text-[#9fb0d0] font-mono truncate">NMID: ID1024319687900</p>
            <button type="button" @click="qrisModalOpen = true"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-white dark:bg-white/[0.06] hover:border-accent text-[10.5px] font-bold text-zinc-700 dark:text-slate-200 transition cursor-pointer">
                <i class="bi bi-qr-code-scan text-accent"></i>
                <span>Perbesar QRIS</span>
            </button>
        </div>
    </div>

    {{-- Pengingat Kirim Bukti Pembayaran ke WhatsApp Admin --}}
    <div class="rounded-xl border border-amber-300/80 dark:border-amber-500/35 bg-amber-50/90 dark:bg-amber-500/10 p-3 flex items-start gap-2.5">
        <i class="bi bi-whatsapp text-emerald-600 dark:text-emerald-400 text-sm mt-0.5 shrink-0" aria-hidden="true"></i>
        <div class="min-w-0 flex-1 space-y-1">
            <p class="text-[11px] font-extrabold text-amber-900 dark:text-amber-200 leading-snug">
                Konfirmasi Bukti Pembayaran (Transfer / QRIS)
            </p>
            <p class="text-[10.5px] text-amber-800/95 dark:text-amber-100/90 leading-relaxed">
                Jika Anda langsung melakukan pembayaran melalui <strong>Transfer Bank</strong> atau <strong>QRIS</strong>, disarankan segera <strong>mengirim bukti pembayaran ke WhatsApp Admin</strong> agar transaksi terverifikasi dan pesanan diproses lebih cepat.
            </p>
            <a href="https://wa.me/6285212821022?text={{ rawurlencode('Halo Admin Cipta Grafika PWK, saya ingin mengirimkan bukti pembayaran (Transfer Bank / QRIS) untuk pesanan/penawaran saya.') }}"
                target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[10.5px] font-bold transition shadow-xs">
                <i class="bi bi-whatsapp"></i>
                <span>Kirim Bukti Pembayaran ke WA</span>
            </a>
        </div>
    </div>

    {{-- Modal Zoom QRIS HD --}}
    <div x-show="qrisModalOpen" x-cloak @click.self="qrisModalOpen = false"
        class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-2xl border border-zinc-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-2xl overflow-hidden">
            <div class="px-4 py-3 border-b border-zinc-100 dark:border-white/10 flex items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-extrabold text-zinc-900 dark:text-white">QRIS · CIPTA DIGITAL PRINT</p>
                    <p class="text-[10.5px] text-zinc-500 dark:text-[#9fb0d0]">Scan via semua E-Wallet &amp; Mobile Banking</p>
                </div>
                <button type="button" @click="qrisModalOpen = false" aria-label="Tutup QRIS"
                    class="w-7 h-7 rounded-lg border border-zinc-200 dark:border-white/15 bg-zinc-50 dark:bg-[#0f1d38] text-zinc-600 dark:text-white flex items-center justify-center cursor-pointer">
                    <i class="bi bi-x-lg text-[11px]"></i>
                </button>
            </div>
            <div class="p-4 flex flex-col items-center gap-2.5 bg-zinc-50/70 dark:bg-[#0f1d38]">
                <div x-data="{ qrisHdLoaded: false }"
                    x-init="$nextTick(() => { if ($refs.qrisHd && $refs.qrisHd.complete && $refs.qrisHd.naturalWidth > 0) qrisHdLoaded = true; })"
                    class="relative w-full max-w-[280px] min-h-[260px] rounded-xl bg-white p-2.5 border border-zinc-200 shadow-sm flex items-center justify-center overflow-hidden">
                    <span x-show="!qrisHdLoaded" class="absolute inset-0 bg-zinc-200/80 skeleton-wave pointer-events-none"></span>
                    <img x-ref="qrisHd" src="{{ asset('images/qris-cipta-digital-print.png') }}" alt="QRIS Cipta Digital Print HD"
                        loading="lazy" decoding="async"
                        x-on:load="if ($el.naturalWidth > 0) qrisHdLoaded = true"
                        x-on:error="qrisHdLoaded = true"
                        class="catalog-lazy-img w-full h-auto object-contain rounded-lg transition-opacity duration-300"
                        :class="qrisHdLoaded ? 'opacity-100' : 'opacity-0'">
                </div>
                <p class="text-[11px] font-semibold text-zinc-600 dark:text-[#b4c3df] text-center">
                    NMID: ID1024319687900 · Satu QRIS Untuk Semua
                </p>
            </div>
        </div>
    </div>
</div>
