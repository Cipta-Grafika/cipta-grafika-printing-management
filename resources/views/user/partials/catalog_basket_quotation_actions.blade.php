{{-- Mode Edit Item Keranjang Banner --}}
<div x-show="editingBasketUid" x-cloak
    class="mt-3 rounded-xl border border-amber-300 dark:border-amber-500/40 bg-amber-50 dark:bg-amber-500/10 px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs">
    <div class="flex items-center gap-2 text-amber-800 dark:text-amber-200 font-semibold">
        <i class="bi bi-pencil-square text-amber-600 dark:text-amber-400"></i>
        <span>Mode Edit Produk Keranjang</span>
    </div>
    <a href="{{ route('user_baskets') }}"
        class="text-[11px] font-bold text-amber-700 dark:text-amber-300 hover:underline shrink-0">
        Batal
    </a>
</div>

{{-- Tombol Keranjang (Tambah / Hapus / Simpan Perubahan) --}}
<button type="button"
    @click="
        editingBasketUid
            ? addToBasket(@js($product['basketItem']))
            : (isInBasket(@js($product['basketItem']['id']))
                ? removeFromBasket(@js($product['basketItem']['id']))
                : addToBasket(@js($product['basketItem'])))
    "
    class="w-full mt-3 py-3 px-4 rounded-xl text-white cart-button text-xs sm:text-sm font-medium hover:opacity-90 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
    <template x-if="editingBasketUid">
        <span class="flex items-center justify-center gap-2">
            <span>Simpan Perubahan ke Keranjang</span>
            <i class="bi bi-check2-circle"></i>
        </span>
    </template>
    <template x-if="!editingBasketUid && !isInBasket(@js($product['basketItem']['id']))">
        <span class="flex items-center justify-center gap-2">
            <span>Tambahkan ke Keranjang</span>
            <i class="bi bi-cart-plus"></i>
        </span>
    </template>
    <template x-if="!editingBasketUid && isInBasket(@js($product['basketItem']['id']))">
        <span class="flex items-center justify-center gap-2">
            <span>Hapus dari Keranjang</span>
            <i class="bi bi-cart-x"></i>
        </span>
    </template>
</button>

{{-- Tombol Ajukan Penawaran Resmi Langsung --}}
<button type="button"
    @click="$dispatch('open-detail-quotation-modal', @js($product['basketItem']))"
    class="w-full mt-2.5 py-3 px-4 rounded-xl border border-accent/60 bg-accent/10 hover:bg-accent hover:text-white text-accent dark:text-[#e6c970] dark:hover:text-white text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 transition cursor-pointer">
    <i class="bi bi-file-earmark-text"></i>
    <span>Ajukan Penawaran Resmi</span>
</button>
