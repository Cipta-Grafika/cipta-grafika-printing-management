{{-- Metode Pembayaran Resmi Cipta Grafika --}}
<div x-data="{
        copiedBank: '',
        copyBank(bank, num) {
            navigator.clipboard?.writeText(num);
            this.copiedBank = bank;
            setTimeout(() => { this.copiedBank = ''; }, 1600);
        }
    }"
    class="rounded-2xl border border-zinc-200/80 dark:border-white/15 bg-white/90 dark:bg-[#16294d]/90 p-4 space-y-2.5">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2 min-w-0">
            <span class="w-7 h-7 rounded-lg bg-accent/15 text-accent flex items-center justify-center text-xs shrink-0">
                <i class="bi bi-bank"></i>
            </span>
            <div class="min-w-0">
                <p class="text-xs font-extrabold text-zinc-900 dark:text-white leading-tight">Metode Pembayaran</p>
                <p class="text-[10.5px] text-zinc-500 dark:text-[#9fb0d0] truncate">Transfer Mobile Banking Resmi Cipta Grafika</p>
            </div>
        </div>
        <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/25">
            Mobile Banking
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
</div>
