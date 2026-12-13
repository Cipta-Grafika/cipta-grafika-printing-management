<!-- Sub-total Item Aktif & Tombol Tambah ke Daftar Item Pesanan (Multi-Item) -->
<div class="pt-3 border-t border-dashed border-zinc-200 dark:border-[#2e4c84] space-y-2.5">
    <div class="flex flex-wrap justify-between items-center gap-2 text-xs">
        <span class="text-zinc-500 dark:text-[#9fb0d0]">Subtotal Item Ini:</span>
        <strong id="{{ $prefix }}ActiveItemSubtotal" class="text-sm text-zinc-900 dark:text-white font-bold whitespace-nowrap">Rp 0</strong>
    </div>

    <button type="button" id="{{ $prefix }}BtnAddToQueue"
        class="w-full py-2.5 px-3 rounded-xl text-xs font-semibold text-accent bg-accent/10 hover:bg-accent/20 border border-dashed border-accent/50 flex items-center justify-center gap-1.5 transition cursor-pointer">
        <i class="bi bi-plus-circle-fill"></i>
        <span>Tambah ke Daftar Item Pesanan</span>
    </button>
    <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0] text-center leading-relaxed">
        {{ $itemHint ?? 'Ingin pesan beberapa varian sekaligus? Klik tombol di atas untuk menggabungkan.' }}
    </p>
</div>

<!-- DAFTAR ITEM PESANAN GABUNGAN (MULTI-ITEM) -->
<div id="{{ $prefix }}UserQueuePanel" class="rounded-xl border border-zinc-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.03] p-3.5 space-y-3" hidden>
    <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-dashed border-zinc-200 dark:border-white/10">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-zinc-900 dark:text-white">
                <i class="bi bi-bag-check-fill text-accent"></i>
                <span>Daftar Item Pesanan</span>
            </span>
            <span id="{{ $prefix }}UserQueueCountBadge"
                class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-accent/15 text-accent whitespace-nowrap">
                0 Item
            </span>
        </div>
        <button type="button" id="{{ $prefix }}BtnClearQueue"
            class="text-[11px] font-semibold text-red-500 hover:underline cursor-pointer">
            Kosongkan
        </button>
    </div>

    <div id="{{ $prefix }}UserQueueList" class="space-y-2 max-h-64 overflow-y-auto pr-1"></div>

    <div class="pt-2.5 border-t border-zinc-200 dark:border-white/10 flex justify-between items-center gap-2 text-xs">
        <span class="text-zinc-500 dark:text-[#9fb0d0]">Subtotal Gabungan:</span>
        <strong id="{{ $prefix }}UserQueueSubtotal" class="text-sm text-zinc-900 dark:text-white font-bold whitespace-nowrap">Rp 0</strong>
    </div>
</div>
