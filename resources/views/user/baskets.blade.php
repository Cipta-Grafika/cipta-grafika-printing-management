@extends('user_master')

@section('contents')
    <div x-data="products()" x-init="init()" class="min-h-screen">

        <!-- =========================
                    HERO SECTION
                ========================== -->
        <section class="pt-32 sm:pt-36 pb-10 relative overflow-hidden">
            <div class="absolute -top-10 right-0 w-96 h-96 bg-accent/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute top-24 -left-16 w-72 h-72 bg-sky-500/5 dark:bg-sky-400/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10">
                <!-- Breadcrumb -->
                <nav class="reveal flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400 mb-4" aria-label="Breadcrumb">
                    <a href="{{ route('user_home') }}" class="hover:text-accent transition-colors">Beranda</a>
                    <i class="bi bi-chevron-right text-[10px] opacity-60"></i>
                    <a href="{{ route('user_products') }}" class="hover:text-accent transition-colors">Katalog Produk</a>
                    <i class="bi bi-chevron-right text-[10px] opacity-60"></i>
                    <span class="text-zinc-900 dark:text-white font-semibold">Keranjang Estimasi</span>
                </nav>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div>
                        <span class="reveal inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-accent/15 text-accent border border-accent/25 mb-3">
                            <i class="bi bi-bag-check-fill"></i>
                            Keranjang Multi-Produk
                        </span>
                        <h1 class="reveal font-display font-bold text-4xl sm:text-5xl md:text-6xl text-zinc-900 dark:text-white leading-tight">
                            Siap untuk dicetak.
                        </h1>
                        <p class="reveal text-sm sm:text-base text-zinc-500 dark:text-zinc-400 max-w-xl leading-relaxed mt-3">
                            Gabungkan berbagai jenis produk cetak lintas kategori dalam satu rincian pesanan, ubah spesifikasi kapan saja, tinjau estimasi harga, lalu kirim via WhatsApp Admin atau ajukan penawaran resmi.
                        </p>
                    </div>

                    <!-- Quick Stat Strip -->
                    <div class="reveal grid grid-cols-3 gap-2.5 sm:gap-3 shrink-0" x-show="baskets.length > 0" x-cloak>
                        <div class="rounded-2xl border border-zinc-200/80 dark:border-white/15 bg-white/90 dark:bg-[#16294d]/90 px-3.5 py-3 shadow-sm">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-400 dark:text-[#9fb0d0]">Item</span>
                            <strong class="text-lg sm:text-xl font-extrabold text-zinc-900 dark:text-white" x-text="baskets.length"></strong>
                        </div>
                        <div class="rounded-2xl border border-zinc-200/80 dark:border-white/15 bg-white/90 dark:bg-[#16294d]/90 px-3.5 py-3 shadow-sm">
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-400 dark:text-[#9fb0d0]">Total Qty</span>
                            <strong class="text-lg sm:text-xl font-extrabold text-zinc-900 dark:text-white"
                                x-text="baskets.reduce((s, it) => s + (Number(it.qty) || 1), 0).toLocaleString('id-ID')"></strong>
                        </div>
                        <div class="rounded-2xl border border-accent/35 bg-accent/10 dark:bg-accent/15 px-3.5 py-3 shadow-sm">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-accent">Estimasi</span>
                            <strong class="text-sm sm:text-base font-extrabold text-zinc-900 dark:text-white whitespace-nowrap"
                                x-text="formatBasketRp(basketGrandTotal)"></strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================
                    BASKET LIST
                ========================== -->
        <section class="pb-24">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">

                <!-- =========================
                            EMPTY BASKET
                        ========================== -->
                <div x-show="baskets.length === 0" x-transition
                    class="rounded-3xl border-2 border-dashed border-zinc-300 dark:border-[#355693] bg-white/80 dark:bg-[#16294d]/70 py-16 sm:py-20 px-6 text-center relative overflow-hidden shadow-sm">
                    <div class="w-20 h-20 mx-auto mb-5 rounded-2xl flex items-center justify-center bg-accent/15 text-accent border border-accent/30 shadow-sm">
                        <i class="bi bi-cart3 text-3xl"></i>
                    </div>

                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white mb-2">
                        Keranjang estimasi masih kosong
                    </h2>
                    <p class="text-sm text-zinc-500 dark:text-[#b4c3df] max-w-md mx-auto mb-7 leading-relaxed">
                        Pilih produk cetak dari katalog, atur bahan &amp; ukurannya, lalu tekan <strong>Tambahkan ke Keranjang</strong> untuk menggabungkan beberapa produk sekaligus.
                    </p>

                    <div class="flex flex-wrap items-center justify-center gap-2 mb-7">
                        <a href="{{ route('user_products') }}"
                            class="px-3.5 py-1.5 rounded-full text-xs font-medium border border-zinc-200 dark:border-[#355693] bg-zinc-50 dark:bg-[#0f1d38]/80 text-zinc-700 dark:text-slate-200 hover:border-accent hover:text-accent transition">
                            Cetak Lembaran (A3+)
                        </a>
                        <a href="{{ route('user_products') }}"
                            class="px-3.5 py-1.5 rounded-full text-xs font-medium border border-zinc-200 dark:border-[#355693] bg-zinc-50 dark:bg-[#0f1d38]/80 text-zinc-700 dark:text-slate-200 hover:border-accent hover:text-accent transition">
                            Spanduk &amp; Format Besar
                        </a>
                        <a href="{{ route('user_products') }}"
                            class="px-3.5 py-1.5 rounded-full text-xs font-medium border border-zinc-200 dark:border-[#355693] bg-zinc-50 dark:bg-[#0f1d38]/80 text-zinc-700 dark:text-slate-200 hover:border-accent hover:text-accent transition">
                            Display Promosi
                        </a>
                        <a href="{{ route('user_products') }}"
                            class="px-3.5 py-1.5 rounded-full text-xs font-medium border border-zinc-200 dark:border-[#355693] bg-zinc-50 dark:bg-[#0f1d38]/80 text-zinc-700 dark:text-slate-200 hover:border-accent hover:text-accent transition">
                            Identitas Korporat
                        </a>
                        <a href="{{ route('user_products') }}"
                            class="px-3.5 py-1.5 rounded-full text-xs font-medium border border-zinc-200 dark:border-[#355693] bg-zinc-50 dark:bg-[#0f1d38]/80 text-zinc-700 dark:text-slate-200 hover:border-accent hover:text-accent transition">
                            Formulir Administrasi
                        </a>
                        <a href="{{ route('user_products') }}"
                            class="px-3.5 py-1.5 rounded-full text-xs font-medium border border-zinc-200 dark:border-[#355693] bg-zinc-50 dark:bg-[#0f1d38]/80 text-zinc-700 dark:text-slate-200 hover:border-accent hover:text-accent transition">
                            Souvenir &amp; Merchandise
                        </a>
                    </div>

                    <a href="{{ route('user_products') }}"
                        class="inline-flex items-center gap-2 bg-accent text-white px-6 py-3.5 rounded-xl text-sm font-bold hover:opacity-90 transition-opacity shadow-md shadow-accent/20">
                        <i class="bi bi-grid-fill"></i>
                        <span>Jelajahi Katalog Produk</span>
                    </a>
                </div>

                <!-- =========================
                            BASKET PRODUCTS (MULTI-PRODUK LINTAS KATEGORI)
                        ========================== -->
                <div x-show="baskets.length > 0" x-transition
                    class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

                    <!-- LEFT: DAFTAR ITEM PESANAN -->
                    <div class="lg:col-span-8 space-y-4">
                        <div class="rounded-2xl border border-zinc-200/80 dark:border-white/15 bg-white dark:bg-[#16294d]/90 px-4 sm:px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
                            <div class="flex items-center gap-2.5 w-full sm:w-auto min-w-0">
                                <span class="w-8 h-8 rounded-xl bg-accent/15 text-accent flex items-center justify-center text-sm shrink-0">
                                    <i class="bi bi-layers-fill"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <h2 class="font-display font-bold text-sm sm:text-base text-zinc-900 dark:text-white leading-tight">
                                        Daftar Estimasi Pesanan
                                    </h2>
                                    <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0]">
                                        Tersimpan otomatis di perangkat Anda
                                    </p>
                                </div>
                                <span class="ml-auto sm:ml-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-accent/15 text-accent border border-accent/25 whitespace-nowrap shrink-0"
                                    x-text="baskets.length + ' Item'"></span>
                            </div>

                            <button type="button" @click="clearBaskets()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-red-200 dark:border-red-500/30 bg-red-50/70 dark:bg-red-500/10 text-xs font-semibold text-red-600 dark:text-red-300 hover:bg-red-100 dark:hover:bg-red-500/20 transition cursor-pointer">
                                <i class="bi bi-trash3"></i>
                                <span>Kosongkan Keranjang</span>
                            </button>
                        </div>

                        <div class="space-y-4">
                            <template x-for="(product, idx) in baskets" :key="product.uid || product.id">
                                <div class="group rounded-2xl border border-zinc-200/80 dark:border-white/15 bg-white dark:bg-[#16294d]/90 p-4 sm:p-5 shadow-sm hover:border-accent/70 hover:shadow-md transition-all duration-200 flex flex-col sm:flex-row gap-4 sm:gap-5">
                                    <!-- IMAGE -->
                                    <div x-data="{ imgLoaded: false, imgError: false }"
                                        x-init="$nextTick(() => { if ($refs.basketImg && $refs.basketImg.complete && $refs.basketImg.naturalWidth > 0) imgLoaded = true; })"
                                        class="relative w-full sm:w-32 h-44 sm:h-32 rounded-xl overflow-hidden bg-zinc-100 dark:bg-[#0f1d38] border border-zinc-200/60 dark:border-white/10 shrink-0">
                                        <div x-show="product.img && !imgLoaded && !imgError"
                                            class="absolute inset-0 bg-zinc-200/80 dark:bg-white/10 skeleton-wave pointer-events-none"></div>
                                        <template x-if="product.img && !imgError">
                                            <img x-ref="basketImg" :src="product.img" :alt="product.title" loading="lazy" decoding="async"
                                                x-on:load="if ($el.naturalWidth > 0) imgLoaded = true"
                                                x-on:error="imgError = true; imgLoaded = true"
                                                class="catalog-lazy-img w-full h-full object-cover transition-all duration-500 group-hover:scale-105"
                                                :class="imgLoaded ? 'opacity-100' : 'opacity-0'">
                                        </template>
                                        <template x-if="!product.img || imgError">
                                            <div class="w-full h-full flex flex-col items-center justify-center text-zinc-400 dark:text-[#9fb0d0] gap-1">
                                                <i class="bi bi-box-seam text-2xl text-accent/70"></i>
                                                <span class="text-[10px] font-medium">Produk Cetak</span>
                                            </div>
                                        </template>

                                        <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-lg text-[10px] font-extrabold bg-[#0f1d38]/85 text-white border border-white/15 backdrop-blur-sm"
                                            x-text="'#' + (idx + 1)"></span>
                                    </div>

                                    <!-- DETAILS -->
                                    <div class="flex-1 min-w-0 flex flex-col justify-between gap-3">
                                        <div>
                                            <div class="flex flex-wrap items-start justify-between gap-2 mb-1.5">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-accent/15 text-accent border border-accent/25"
                                                        x-text="product.category || 'Produk'"></span>
                                                    <span x-show="product.printTypeLabel"
                                                        class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-zinc-100 dark:bg-[#0f1d38] text-zinc-600 dark:text-slate-200 border border-zinc-200/60 dark:border-white/15"
                                                        x-text="product.printTypeLabel"></span>
                                                </div>

                                                <div class="text-right shrink-0">
                                                    <span class="block text-[10px] font-medium text-zinc-400 dark:text-[#9fb0d0] uppercase">Subtotal</span>
                                                    <strong class="text-base sm:text-lg font-extrabold text-zinc-900 dark:text-white whitespace-nowrap"
                                                        x-text="(Number(product.subtotal) || 0) > 0 ? formatBasketRp(product.subtotal) : 'Konfirmasi Admin'"></strong>
                                                </div>
                                            </div>

                                            <h3 class="font-display font-bold text-base sm:text-lg text-zinc-900 dark:text-white leading-snug"
                                                x-text="product.title"></h3>

                                            <!-- Spec Pills -->
                                            <div x-show="product.specs" class="flex flex-wrap gap-1.5 mt-2">
                                                <template x-for="(chip, cIdx) in String(product.specs || '').split('·').map(s => s.trim()).filter(Boolean)" :key="cIdx">
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-medium bg-zinc-100/90 dark:bg-[#0f1d38]/85 text-zinc-700 dark:text-slate-200 border border-zinc-200/60 dark:border-white/10"
                                                        x-text="chip"></span>
                                                </template>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-zinc-100 dark:border-white/10">
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-50 dark:bg-[#0f1d38]/85 border border-zinc-200/60 dark:border-white/10 text-xs font-semibold text-zinc-700 dark:text-slate-200">
                                                <i class="bi bi-layers text-accent text-[11px]"></i>
                                                <span x-text="'Jumlah: ' + (product.qty || 1) + ' ' + (product.unit || 'pcs')"></span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <a :href="editBasketItemUrl(product)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-zinc-200 dark:border-white/15 bg-zinc-50 dark:bg-[#0f1d38]/85 hover:border-accent hover:text-accent text-xs font-semibold text-zinc-700 dark:text-slate-200 transition">
                                                    <i class="bi bi-pencil-square"></i>
                                                    <span>Edit Produk</span>
                                                </a>
                                                <button type="button" @click="removeFromBasket(product.uid || product.id)"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-zinc-200 dark:border-white/15 bg-white dark:bg-[#0f1d38]/60 text-zinc-500 dark:text-slate-300 hover:text-red-500 dark:hover:text-red-300 hover:border-red-300 dark:hover:border-red-500/40 hover:bg-red-50/60 dark:hover:bg-red-500/15 text-xs font-semibold transition cursor-pointer"
                                                    title="Hapus dari keranjang">
                                                    <i class="bi bi-trash3-fill"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Add More Products Banner + Category Shortcuts -->
                        <div class="rounded-2xl border-2 border-dashed border-zinc-300 dark:border-[#355693] bg-zinc-50/80 dark:bg-[#16294d]/65 p-4 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-xl bg-accent/15 text-accent flex items-center justify-center shrink-0">
                                        <i class="bi bi-plus-circle-fill text-lg"></i>
                                    </span>
                                    <div>
                                        <p class="text-xs sm:text-sm font-bold text-zinc-900 dark:text-white">Butuh produk cetak lainnya?</p>
                                        <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0]">Pilih kategori di bawah atau buka katalog untuk menambah produk lain.</p>
                                    </div>
                                </div>
                                <a href="{{ route('user_products') }}"
                                    class="shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-accent/40 bg-accent/15 hover:bg-accent hover:text-white text-accent text-xs font-bold transition">
                                    <i class="bi bi-grid"></i>
                                    <span>Pilih Produk Lain</span>
                                </a>
                            </div>
                            <div class="pt-2.5 border-t border-zinc-200/80 dark:border-white/10 flex flex-wrap items-center gap-1.5">
                                @foreach ([
                                    ['slug' => 'spanduk-banner', 'label' => 'Spanduk & Banner'],
                                    ['slug' => 'stiker-label', 'label' => 'Stiker & Label'],
                                    ['slug' => 'brosur-promosi', 'label' => 'Brosur & Promosi'],
                                    ['slug' => 'buku-kalender', 'label' => 'Buku & Kalender'],
                                    ['slug' => 'kebutuhan-kantor', 'label' => 'Kebutuhan Kantor'],
                                    ['slug' => 'souvenir-display', 'label' => 'Souvenir & Display'],
                                ] as $bCat)
                                    <a href="{{ route('user_products', ['collection' => $bCat['slug']]) }}"
                                        class="px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-white dark:bg-[#0f1d38] hover:border-accent dark:hover:border-accent text-[11px] font-semibold text-zinc-700 dark:text-slate-200 hover:text-accent transition">
                                        {{ $bCat['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT: RINGKASAN GABUNGAN & KIRIM WHATSAPP / QUOTATION CETAKIA -->
                    <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-4" x-data="basketCetakiaQuotation()">
                        <div id="cgBasketSummaryCard" class="rounded-2xl border border-zinc-200/80 dark:border-white/15 bg-white dark:bg-[#16294d]/95 overflow-hidden shadow-sm">
                            <!-- Card Header -->
                            <div class="px-5 py-4 bg-gradient-to-r from-accent/15 via-accent/5 to-transparent border-b border-zinc-100 dark:border-white/10 flex items-center justify-between gap-2">
                                <div>
                                    <p class="font-display font-bold text-base text-zinc-900 dark:text-white">Ringkasan Pesanan</p>
                                    <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0]">Gabungan estimasi multi-produk</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-accent text-white shadow-sm"
                                    x-text="baskets.length + ' Item'"></span>
                            </div>

                            <!-- Mode Switcher: WhatsApp vs Quotation Cetakia -->
                            <div class="px-5 pt-4">
                                <div class="grid grid-cols-2 gap-1.5 p-1 rounded-xl bg-zinc-100 dark:bg-[#0f1d38] border border-zinc-200/80 dark:border-white/10">
                                    <button type="button" @click="orderMode = 'whatsapp'"
                                        class="py-2 px-2.5 rounded-lg text-[11px] font-bold flex items-center justify-center gap-1.5 transition cursor-pointer"
                                        :class="orderMode === 'whatsapp'
                                            ? 'bg-emerald-600 text-white shadow-sm'
                                            : 'text-zinc-600 dark:text-slate-300 hover:text-zinc-900 dark:hover:text-white'">
                                        <i class="bi bi-whatsapp"></i>
                                        <span>Pesan WhatsApp</span>
                                    </button>
                                    <button type="button" @click="orderMode = 'cetakia'"
                                        class="py-2 px-2.5 rounded-lg text-[11px] font-bold flex items-center justify-center gap-1.5 transition cursor-pointer"
                                        :class="orderMode === 'cetakia'
                                            ? 'bg-accent text-white shadow-sm'
                                            : 'text-zinc-600 dark:text-slate-300 hover:text-zinc-900 dark:hover:text-white'">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <span>Ajukan Penawaran</span>
                                    </button>
                                </div>
                            </div>

                            <div class="p-5 space-y-4">
                                <!-- Compact Item Breakdown -->
                                <div class="space-y-2 max-h-40 overflow-y-auto pr-1">
                                    <template x-for="(it, i) in baskets" :key="'sum-' + (it.uid || it.id)">
                                        <div class="flex items-start justify-between gap-2 text-xs">
                                            <span class="text-zinc-600 dark:text-slate-200 truncate"
                                                x-text="(i + 1) + '. ' + it.title"></span>
                                            <span class="font-bold text-zinc-900 dark:text-white shrink-0 whitespace-nowrap"
                                                x-text="(Number(it.subtotal) || 0) > 0 ? formatBasketRp(it.subtotal) : 'Konfirmasi'"></span>
                                        </div>
                                    </template>
                                </div>

                                <!-- MODE 1: WHATSAPP INPUTS -->
                                <div x-show="orderMode === 'whatsapp'" class="pt-3 border-t border-zinc-100 dark:border-white/10 space-y-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">
                                            <i class="bi bi-person text-accent mr-1"></i>Nama Pemesan (Opsional)
                                        </label>
                                        <input type="text" x-model="basketGuestName" placeholder="Contoh: Budi / PT Maju Jaya"
                                            class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400/70 focus:outline-none focus:border-accent transition">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">
                                            <i class="bi bi-chat-left-text text-accent mr-1"></i>Catatan Tambahan (Opsional)
                                        </label>
                                        <textarea x-model="basketGuestNotes" rows="2" placeholder="Contoh: File siap cetak / minta estimasi ongkir..."
                                            class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400/70 focus:outline-none focus:border-accent transition resize-y"></textarea>
                                    </div>
                                </div>

                                <!-- MODE 2: PENAWARAN RESMI INPUTS -->
                                <div x-show="orderMode === 'cetakia'" x-cloak class="pt-3 border-t border-zinc-100 dark:border-white/10 space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-bold text-zinc-800 dark:text-white flex items-center gap-1.5">
                                            <i class="bi bi-building-check text-accent"></i>
                                            Data Penawaran Resmi
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border"
                                            :class="cetakiaCustomerId
                                                ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/30'
                                                : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/25'"
                                            x-text="cetakiaCustomerId ? 'Terdaftar' : 'Pilih Pelanggan'"></span>
                                    </div>

                                    <!-- Searchable Pelanggan -->
                                    <div class="relative" @click.outside="custDropdownOpen = false">
                                        <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">
                                            Nama Pelanggan / Perusahaan <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text" x-model="cetakiaCustomerQuery" autocomplete="off"
                                                @focus="openCustomerDropdown()"
                                                @input="onCustomerInput()"
                                                placeholder="Cari nama pelanggan / perusahaan..."
                                                class="w-full pl-3.5 pr-8 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400/70 focus:outline-none focus:border-accent transition">
                                            <button type="button" x-show="cetakiaCustomerQuery.length > 0 || cetakiaCustomerId"
                                                @click="clearCustomerSelection()"
                                                title="Hapus pilihan pelanggan"
                                                class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-zinc-200 dark:bg-white/10 text-zinc-600 dark:text-white text-[10px] flex items-center justify-center cursor-pointer">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>

                                        <!-- Dropdown Pelanggan -->
                                        <div x-show="custDropdownOpen" x-cloak
                                            class="absolute left-0 right-0 mt-1 z-30 max-h-56 overflow-y-auto rounded-xl border border-zinc-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-xl p-1.5 space-y-1">
                                            <div x-show="custLoading && custResults.length === 0" class="px-3 py-2 text-[11px] text-zinc-500 dark:text-[#b4c3df]">
                                                <i class="bi bi-arrow-repeat animate-spin mr-1"></i>Memuat daftar pelanggan...
                                            </div>
                                            <div x-show="!custLoading && custResults.length === 0" class="p-2.5 rounded-lg bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/25 space-y-1.5">
                                                <p class="text-[11px] font-semibold text-amber-800 dark:text-amber-200 leading-snug">
                                                    Nama pelanggan belum terdaftar.
                                                </p>
                                                <p class="text-[10.5px] text-amber-700/90 dark:text-amber-200/80 leading-snug">
                                                    Silakan hubungi WhatsApp Admin Cipta Grafika PWK untuk mendaftarkan nama pelanggan Anda.
                                                </p>
                                                <a :href="registerCustomerWaUrl" target="_blank" rel="noopener noreferrer"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[10.5px] font-bold transition">
                                                    <i class="bi bi-whatsapp"></i>
                                                    <span>Hubungi WA Admin PWK</span>
                                                </a>
                                            </div>
                                            <template x-for="cust in custResults" :key="cust.id">
                                                <button type="button" @click="selectCetakiaCustomer(cust)"
                                                    class="w-full text-left px-2.5 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-white/10 transition cursor-pointer flex items-center justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <p class="text-xs font-bold text-zinc-900 dark:text-white truncate" x-text="cust.name"></p>
                                                        <p x-show="cust.bill_to" class="text-[10px] text-zinc-500 dark:text-[#9fb0d0] truncate" x-text="cust.bill_to"></p>
                                                    </div>
                                                    <span x-show="cust.customer_code" class="shrink-0 text-[10px] font-semibold text-accent" x-text="cust.customer_code"></span>
                                                </button>
                                            </template>
                                            <button type="button" x-show="custHasMore && !custLoading" @click="fetchCetakiaCustomers(custPage + 1, true)"
                                                class="w-full py-1.5 text-[11px] font-bold text-accent hover:bg-accent/10 rounded-lg transition cursor-pointer">
                                                Muat lebih banyak...
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Info Notice jika pelanggan belum terdaftar -->
                                    <div x-show="!cetakiaCustomerId"
                                        class="rounded-xl border border-sky-200 dark:border-[#355693] bg-sky-50/80 dark:bg-[#0f1d38] p-3 flex items-start gap-2.5">
                                        <i class="bi bi-info-circle-fill text-sky-600 dark:text-sky-400 text-sm shrink-0 mt-0.5"></i>
                                        <div class="space-y-1.5 text-[11px] leading-snug">
                                            <p class="text-zinc-700 dark:text-slate-200">
                                                Belum terdaftar sebagai pelanggan? Hubungi <strong class="text-zinc-900 dark:text-white">WhatsApp Admin Cipta Grafika PWK</strong> agar data Anda didaftarkan terlebih dahulu.
                                            </p>
                                            <a :href="registerCustomerWaUrl" target="_blank" rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-400 font-bold hover:underline">
                                                <i class="bi bi-whatsapp"></i>
                                                <span>Chat Admin Cipta Grafika PWK</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- No. WhatsApp / HP -->
                                    <div>
                                        <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">
                                            No. WhatsApp / HP (Opsional)
                                        </label>
                                        <input type="tel" x-model="cetakiaPhone" autocomplete="off" placeholder="Contoh: 0812xxxxxxxx"
                                            class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400/70 focus:outline-none focus:border-accent transition">
                                    </div>

                                    <!-- Sales / PIC Penanggung Jawab -->
                                    <div class="relative" @click.outside="salesDropdownOpen = false">
                                        <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">
                                            Sales / PIC Penanggung Jawab <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text" x-model="salesQuery" autocomplete="off"
                                                @focus="salesDropdownOpen = true"
                                                @input="onSalesInput()"
                                                placeholder="Cari nama sales / PIC..."
                                                class="w-full pl-3.5 pr-8 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400/70 focus:outline-none focus:border-accent transition">
                                            <button type="button" x-show="salesQuery.length > 0 || cetakiaUserId"
                                                @click="clearSalesSelection()"
                                                title="Hapus pilihan sales"
                                                class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-zinc-200 dark:bg-white/10 text-zinc-600 dark:text-white text-[10px] flex items-center justify-center cursor-pointer">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>

                                        <div x-show="salesDropdownOpen" x-cloak
                                            class="absolute left-0 right-0 mt-1 z-30 max-h-44 overflow-y-auto rounded-xl border border-zinc-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-xl p-1 space-y-0.5">
                                            <div x-show="filteredSalesUsers.length === 0" class="px-3 py-2 text-[11px] text-zinc-500 dark:text-[#b4c3df]">
                                                Sales / PIC tidak ditemukan.
                                            </div>
                                            <template x-for="sales in filteredSalesUsers" :key="sales.id">
                                                <button type="button" @click="selectSalesUser(sales)"
                                                    class="w-full text-left px-2.5 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-white/10 transition cursor-pointer flex items-center justify-between gap-2"
                                                    :class="cetakiaUserId === String(sales.id) ? 'bg-accent/10 border border-accent/30' : ''">
                                                    <span class="text-xs font-bold text-zinc-900 dark:text-white truncate" x-text="sales.name"></span>
                                                    <span class="shrink-0 text-[10px] font-semibold text-accent" x-text="sales.role_name || sales.role || 'Sales'"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Syarat Pembayaran -->
                                    <div>
                                        <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">
                                            Syarat Pembayaran
                                        </label>
                                        <select x-model="cetakiaTerms"
                                            class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white focus:outline-none focus:border-accent transition">
                                            <option value="0">Cash / Tunai (0 Hari)</option>
                                            <option value="7">Kredit 7 Hari</option>
                                            <option value="14">Kredit 14 Hari</option>
                                            <option value="30">Kredit 30 Hari</option>
                                        </select>
                                    </div>

                                    <!-- Alamat Penagihan & Pengiriman -->
                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0]">
                                                <i class="bi bi-geo-alt-fill text-accent mr-1"></i>Alamat Penagihan &amp; Pengiriman <span class="text-rose-500">*</span>
                                            </span>
                                            <button type="button" @click="copyBillToShipTo()"
                                                class="inline-flex items-center gap-1 px-2 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-zinc-50 dark:bg-[#0f1d38] hover:border-accent text-[10px] font-bold text-zinc-700 dark:text-slate-200 transition cursor-pointer">
                                                <i class="bi" :class="copiedAddress ? 'bi-check2 text-emerald-500' : 'bi-copy'"></i>
                                                <span x-text="copiedAddress ? 'Tersalin' : 'Sama dgn Penagihan'"></span>
                                            </button>
                                        </div>
                                        <textarea x-model="billTo" rows="2" placeholder="Alamat Penagihan (Invoice)..."
                                            class="w-full px-3.5 py-2 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400/70 focus:outline-none focus:border-accent transition resize-y"></textarea>
                                        <textarea x-model="shipTo" rows="2" placeholder="Alamat Pengiriman..."
                                            class="w-full px-3.5 py-2 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400/70 focus:outline-none focus:border-accent transition resize-y"></textarea>
                                    </div>

                                    <!-- Catatan Tambahan -->
                                    <div>
                                        <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">
                                            <i class="bi bi-chat-left-text text-accent mr-1"></i>Catatan Tambahan (Opsional)
                                        </label>
                                        <textarea x-model="basketGuestNotes" rows="2" placeholder="Catatan khusus untuk quotation..."
                                            class="w-full px-3.5 py-2 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400/70 focus:outline-none focus:border-accent transition resize-y"></textarea>
                                    </div>
                                </div>

                                <!-- Grand Total Box -->
                                <div class="rounded-2xl border border-accent/35 bg-accent/10 dark:bg-accent/15 p-4 space-y-1.5">
                                    <div class="flex justify-between items-center text-xs text-zinc-600 dark:text-slate-200">
                                        <span>Total Item Produk</span>
                                        <span class="font-bold" x-text="baskets.length + ' item'"></span>
                                    </div>
                                    <div class="flex justify-between items-baseline pt-1 border-t border-accent/25">
                                        <span class="text-xs font-bold text-zinc-800 dark:text-white">Total Estimasi</span>
                                        <strong class="text-2xl font-extrabold text-accent" x-text="formatBasketRp(basketGrandTotal)"></strong>
                                    </div>
                                    <p class="text-[10.5px] text-zinc-500 dark:text-[#b4c3df] leading-snug pt-0.5">
                                        *Harga final dikonfirmasi admin setelah pengecekan file &amp; detail produksi.
                                    </p>
                                </div>

                                <!-- Item Validation Warning (if any item has Rp 0 / uncalculated price) -->
                                <div x-show="orderMode === 'cetakia' && hasUncalculatedItems(baskets)" x-cloak
                                    class="rounded-xl border border-amber-200 dark:border-amber-500/30 bg-amber-50 dark:bg-amber-500/10 p-3 text-[11px] text-amber-800 dark:text-amber-200 flex items-start gap-2">
                                    <i class="bi bi-exclamation-triangle-fill shrink-0 mt-0.5"></i>
                                    <span>Ada item yang belum memiliki estimasi harga. Pastikan harga sudah dihitung agar dapat mengajukan penawaran resmi.</span>
                                </div>

                                <!-- Feedback Status Kirim Penawaran -->
                                <div x-show="quotationFeedback.message" x-cloak
                                    class="rounded-xl p-3 text-xs flex items-start gap-2 border"
                                    :class="quotationFeedback.type === 'success'
                                        ? 'bg-emerald-50 dark:bg-emerald-500/15 border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-200'
                                        : 'bg-rose-50 dark:bg-rose-500/15 border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-200'">
                                    <i class="bi mt-0.5 shrink-0 text-sm" :class="quotationFeedback.type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'"></i>
                                    <div class="flex-1 min-w-0 space-y-1.5">
                                        <p class="font-bold" x-text="quotationFeedback.message"></p>
                                        <div x-show="quotationFeedback.code"
                                            class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-lg bg-white/90 dark:bg-[#0f1d38] border border-emerald-300 dark:border-emerald-500/40">
                                            <div class="min-w-0">
                                                <span class="block text-[9.5px] uppercase tracking-wider font-bold text-emerald-600 dark:text-emerald-400">Kode Penawaran</span>
                                                <span class="block font-mono font-extrabold text-sm text-emerald-700 dark:text-emerald-300 truncate"
                                                    x-text="quotationFeedback.code"></span>
                                            </div>
                                            <button type="button" @click="copyQuotationCode()"
                                                class="shrink-0 px-2.5 py-1 rounded-md bg-emerald-600 hover:bg-emerald-500 text-white text-[10.5px] font-bold flex items-center gap-1 transition cursor-pointer">
                                                <i class="bi" :class="copiedQuotationCode ? 'bi-check2' : 'bi-copy'"></i>
                                                <span x-text="copiedQuotationCode ? 'Tersalin' : 'Salin'"></span>
                                            </button>
                                        </div>
                                        <div x-show="quotationFeedback.waUrl" class="rounded-lg bg-emerald-100/80 dark:bg-emerald-500/20 border border-emerald-300/80 dark:border-emerald-400/30 p-2.5 space-y-2">
                                            <p class="text-[11px] leading-snug text-emerald-900 dark:text-emerald-100">
                                                <strong class="font-bold">Langkah Selanjutnya (Disarankan):</strong> Silakan kirim konfirmasi ke WhatsApp Admin Cipta Grafika PWK agar penawaran Anda segera dicek dan diproses.
                                            </p>
                                            <a :href="quotationFeedback.waUrl" target="_blank" rel="noopener noreferrer"
                                                class="w-full py-2.5 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition shadow-md shadow-emerald-600/20">
                                                <i class="bi bi-whatsapp text-sm"></i>
                                                <span>Konfirmasi ke WhatsApp Admin PWK</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="space-y-2.5 pt-1">
                                    <a x-show="orderMode === 'whatsapp'" :href="basketWhatsappUrl" target="_blank" rel="noopener noreferrer"
                                        class="w-full py-3.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition shadow-md shadow-emerald-600/20">
                                        <i class="bi bi-whatsapp text-base"></i>
                                        <span>Pesan Semua via WhatsApp</span>
                                    </a>

                                    <button x-show="orderMode === 'cetakia'" x-cloak type="button"
                                        @click="submitCetakiaQuotation(baskets, basketGrandTotal, basketGuestNotes)"
                                        :disabled="sendingQuotation || baskets.length === 0"
                                        class="w-full py-3.5 px-4 rounded-xl bg-accent hover:bg-accent/90 disabled:opacity-50 text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition shadow-md shadow-accent/20 cursor-pointer">
                                        <i class="bi" :class="sendingQuotation ? 'bi-hourglass-split animate-spin' : 'bi-send-check-fill'"></i>
                                        <span x-text="sendingQuotation ? 'Mengirim Penawaran...' : 'Kirim Penawaran Resmi'"></span>
                                    </button>

                                    <a href="{{ route('user_products') }}"
                                        class="w-full py-2.5 px-4 rounded-xl border border-zinc-200 dark:border-white/15 bg-zinc-50 dark:bg-[#0f1d38] hover:border-accent text-zinc-700 dark:text-slate-200 font-semibold text-xs flex items-center justify-center gap-1.5 transition">
                                        <i class="bi bi-plus-circle"></i>
                                        <span>Tambah Produk Lain</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        @include('user.partials.catalog_payment_methods')

                        <!-- Order Process Note -->
                        <div class="rounded-2xl border border-zinc-200/80 dark:border-white/15 bg-white/85 dark:bg-[#16294d]/80 p-4 space-y-2 text-[11px] text-zinc-500 dark:text-[#b4c3df]">
                            <p class="font-bold text-zinc-800 dark:text-white flex items-center gap-1.5">
                                <i class="bi bi-shield-check text-accent"></i>
                                Alur Pemesanan Mudah
                            </p>
                            <p>1. Kirim rincian pesanan ke WhatsApp admin atau ajukan penawaran resmi.</p>
                            <p>2. Admin mengonfirmasi file desain, jadwal produksi &amp; rekening resmi.</p>
                            <p>3. Pesanan langsung diproses cetak tepat waktu.</p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

    </div>

    @section('scripts')
    <script>
        function basketCetakiaQuotation() {
            const initialSalesUsers = @json($salesUsers ?? []);
            const firstSales = Array.isArray(initialSalesUsers) && initialSalesUsers.length > 0 ? initialSalesUsers[0] : null;

            return {
                orderMode: 'whatsapp',
                salesUsers: initialSalesUsers,
                cetakiaCustomerId: '',
                cetakiaCustomerCode: '',
                cetakiaCustomerQuery: '',
                cetakiaPhone: '',
                cetakiaUserId: firstSales ? String(firstSales.id || '') : '',
                salesQuery: firstSales ? String(firstSales.name || '') : '',
                salesDropdownOpen: false,
                cetakiaTerms: '0',
                billTo: '',
                shipTo: '',
                copiedAddress: false,
                custDropdownOpen: false,
                custLoading: false,
                custResults: [],
                custPage: 1,
                custHasMore: false,
                custTimer: null,
                sendingQuotation: false,
                quotationFeedback: { type: '', message: '', code: '', waUrl: '' },
                copiedQuotationCode: false,

                get filteredSalesUsers() {
                    const list = Array.isArray(this.salesUsers) ? this.salesUsers : [];
                    const q = (this.salesQuery || '').trim().toLowerCase();
                    if (!q) return list;
                    const selected = list.find(s => String(s.id) === String(this.cetakiaUserId));
                    if (selected && String(selected.name || '').trim().toLowerCase() === q) {
                        return list;
                    }
                    return list.filter(s =>
                        String(s.name || '').toLowerCase().includes(q) ||
                        String(s.role_name || s.role || '').toLowerCase().includes(q)
                    );
                },

                get registerCustomerWaUrl() {
                    const typedName = (this.cetakiaCustomerQuery || '').trim();
                    const text = typedName
                        ? `Halo Admin Cipta Grafika PWK, saya ingin mendaftarkan nama pelanggan "${typedName}" agar dapat mengajukan Penawaran Resmi melalui Katalog Web.`
                        : 'Halo Admin Cipta Grafika PWK, saya ingin mendaftarkan nama pelanggan baru agar dapat mengajukan Penawaran Resmi melalui Katalog Web.';
                    return 'https://wa.me/6285212821022?text=' + encodeURIComponent(text);
                },

                editBasketItemUrl(product) {
                    const base = String(product?.url || '{{ route('user_products') }}');
                    const uid = encodeURIComponent(String(product?.uid || product?.id || ''));
                    if (!uid) return base;
                    return base + (base.includes('?') ? '&' : '?') + 'edit_basket=' + uid;
                },

                hasUncalculatedItems(baskets) {
                    return (baskets || []).some(it => (Number(it.subtotal) || 0) <= 0);
                },

                getDefaultQuotationDates() {
                    const fmt = (d) => {
                        const y = d.getFullYear();
                        const m = String(d.getMonth() + 1).padStart(2, '0');
                        const day = String(d.getDate()).padStart(2, '0');
                        return `${y}-${m}-${day}`;
                    };
                    const today = new Date();
                    const exp = new Date(today.getTime() + 30 * 24 * 60 * 60 * 1000);
                    return { quotation_date: fmt(today), quotation_expired: fmt(exp) };
                },

                openCustomerDropdown() {
                    this.custDropdownOpen = true;
                    if (this.custResults.length === 0 && !this.custLoading) {
                        this.fetchCetakiaCustomers(1, false);
                    }
                },

                onCustomerInput() {
                    this.cetakiaCustomerId = '';
                    this.cetakiaCustomerCode = '';
                    this.custDropdownOpen = true;
                    clearTimeout(this.custTimer);
                    this.custTimer = setTimeout(() => {
                        this.fetchCetakiaCustomers(1, false);
                    }, 300);
                },

                async fetchCetakiaCustomers(page = 1, append = false) {
                    this.custLoading = true;
                    try {
                        const params = new URLSearchParams({
                            page: String(page),
                            limit: '25',
                            keyword: (this.cetakiaCustomerQuery || '').trim()
                        });
                        const res = await fetch(`{{ route('user_baskets_cetakia_customers') }}?${params.toString()}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        const json = await res.json();
                        const rows = Array.isArray(json.results)
                            ? json.results
                            : (Array.isArray(json.data) ? json.data : []);
                        this.custResults = append ? [...this.custResults, ...rows] : rows;
                        this.custPage = page;
                        this.custHasMore = Boolean(json.pagination?.more ?? json.has_more);
                    } catch (e) {
                        if (!append) this.custResults = [];
                        this.custHasMore = false;
                    } finally {
                        this.custLoading = false;
                    }
                },

                selectCetakiaCustomer(cust) {
                    this.cetakiaCustomerId = String(cust.id || '');
                    this.cetakiaCustomerCode = String(cust.customer_code || '');
                    this.cetakiaCustomerQuery = String(cust.name || '');
                    if (cust.phone) this.cetakiaPhone = String(cust.phone);
                    const fallbackAddr = String(cust.bill_to || '').trim() || this.cetakiaCustomerQuery;
                    this.billTo = fallbackAddr;
                    this.shipTo = String(cust.ship_to || '').trim() || fallbackAddr;
                    this.custDropdownOpen = false;
                },

                clearCustomerSelection() {
                    this.cetakiaCustomerId = '';
                    this.cetakiaCustomerCode = '';
                    this.cetakiaCustomerQuery = '';
                    this.billTo = '';
                    this.shipTo = '';
                    this.fetchCetakiaCustomers(1, false);
                },

                onSalesInput() {
                    this.cetakiaUserId = '';
                    this.salesDropdownOpen = true;
                },

                selectSalesUser(sales) {
                    this.cetakiaUserId = String(sales.id || '');
                    this.salesQuery = String(sales.name || '');
                    this.salesDropdownOpen = false;
                },

                clearSalesSelection() {
                    this.cetakiaUserId = '';
                    this.salesQuery = '';
                    this.salesDropdownOpen = true;
                },

                copyBillToShipTo() {
                    this.shipTo = this.billTo || '';
                    this.copiedAddress = true;
                    setTimeout(() => { this.copiedAddress = false; }, 1600);
                },

                copyQuotationCode() {
                    if (!this.quotationFeedback?.code) return;
                    navigator.clipboard?.writeText(this.quotationFeedback.code);
                    this.copiedQuotationCode = true;
                    setTimeout(() => { this.copiedQuotationCode = false; }, 1600);
                },

                async postJsonWithCsrf(url, payload) {
                    const getToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());
                    const doFetch = async (token) => {
                        return fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify(payload)
                        });
                    };

                    let res = await doFetch(getToken());
                    if (res.status === 419) {
                        try {
                            const tokRes = await fetch(`{{ route('user_baskets_csrf_token') }}`, { headers: { 'Accept': 'application/json' } });
                            const tokJson = await tokRes.json();
                            if (tokJson?.token) {
                                const meta = document.querySelector('meta[name="csrf-token"]');
                                if (meta) meta.setAttribute('content', tokJson.token);
                                res = await doFetch(tokJson.token);
                            }
                        } catch (e) {}
                    }
                    const data = await res.json().catch(() => ({}));
                    return { res, data };
                },

                buildQuotationWaUrl({ code, customerName, salesName, items, subTotal, discountAmount, taxAmount, grandTotal, notes }) {
                    const fmtRp = (v) => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Math.round(Number(v) || 0));
                    const itemBlocks = (items || []).map((it, idx) => [
                        `*${idx + 1}. ${it.item || 'Produk Cetak'}*`,
                        it.description ? `• Spesifikasi: ${it.description}` : null,
                        `• Qty: ${it.qty || 1} ${it.unit || 'pcs'}`,
                        `• Harga: ${fmtRp(it.amount)}`
                    ].filter(Boolean).join('\n')).join('\n\n');

                    const lines = [
                        'Halo Admin Cipta Grafika PWK,',
                        'Ada pengajuan *Penawaran Resmi* baru dari *Website Katalog Publik*:',
                        '',
                        '*Detail Pengajuan*',
                        `• Kode Penawaran: *${code}*`,
                        customerName ? `• Pelanggan: *${customerName}*` : null,
                        salesName ? `• Sales / PIC: ${salesName}` : null,
                        '',
                        '*Daftar Produk*',
                        itemBlocks,
                        '',
                        '*Ringkasan Biaya*',
                        `• Subtotal: ${fmtRp(subTotal)}`,
                        (Number(discountAmount) || 0) > 0 ? `• Diskon: -${fmtRp(discountAmount)}` : null,
                        (Number(taxAmount) || 0) > 0 ? `• PPN: ${fmtRp(taxAmount)}` : null,
                        `• Total Penawaran: *${fmtRp(grandTotal)}*`,
                        notes ? `• Catatan: ${notes}` : null,
                        '',
                        'Mohon dibantu pengecekan & proses selanjutnya. Terima kasih!'
                    ].filter(v => v !== null);

                    return 'https://wa.me/6285212821022?text=' + encodeURIComponent(lines.join('\n'));
                },

                async submitCetakiaQuotation(baskets, grandTotal, guestNotes) {
                    if (this.sendingQuotation) return;
                    if (!Array.isArray(baskets) || baskets.length === 0) {
                        this.quotationFeedback = { type: 'error', message: 'Keranjang estimasi masih kosong.', code: '' };
                        return;
                    }
                    if (!this.cetakiaCustomerId) {
                        this.quotationFeedback = {
                            type: 'error',
                            message: 'Pilih nama pelanggan yang terdaftar terlebih dahulu. Jika belum terdaftar, silakan hubungi WhatsApp Admin Cipta Grafika PWK.',
                            code: ''
                        };
                        return;
                    }
                    if (!this.cetakiaUserId) {
                        this.quotationFeedback = { type: 'error', message: 'Pilih Sales / PIC Penanggung Jawab terlebih dahulu.', code: '' };
                        return;
                    }
                    const bill = (this.billTo || '').trim();
                    const ship = (this.shipTo || '').trim();
                    if (!bill || !ship) {
                        this.quotationFeedback = { type: 'error', message: 'Alamat Penagihan dan Pengiriman wajib diisi.', code: '' };
                        return;
                    }
                    if (this.hasUncalculatedItems(baskets)) {
                        this.quotationFeedback = {
                            type: 'error',
                            message: 'Terdapat produk yang belum memiliki nominal harga estimasi. Silakan hitung ulang produk atau pesan via WhatsApp Admin.',
                            code: ''
                        };
                        return;
                    }

                    this.sendingQuotation = true;
                    this.quotationFeedback = { type: '', message: '', code: '' };

                    const dates = this.getDefaultQuotationDates();
                    const selectedSales = (this.salesUsers || []).find(s => String(s.id) === String(this.cetakiaUserId));
                    const salesName = selectedSales ? String(selectedSales.name || '') : (this.salesQuery || '').trim();

                    const mappedItems = baskets.map(it => {
                        const rawName = String(it.title || it.name || 'Produk Cetak');
                        const specsStr = String(it.specs || rawName);
                        const lowerCtx = (rawName + ' ' + specsStr + ' ' + (it.category || '')).toLowerCase();
                        let itemName = rawName;
                        if (lowerCtx.includes('kalender') || lowerCtx.includes('calendar')) {
                            itemName = (lowerCtx.includes('kalender meja') || lowerCtx.includes('desk calendar'))
                                ? 'Desk Calendar'
                                : 'Wall Calendar';
                        }
                        const firstSpec = specsStr.split('·')[0]?.trim() || rawName;
                        const qtyVal = Math.max(0.01, Number(it.qty) || 1);
                        const amountVal = Math.round((Number(it.subtotal) || 0) * 100) / 100;
                        const priceVal = Math.round((amountVal / qtyVal) * 100) / 100;

                        return {
                            type: 'product',
                            item: itemName,
                            material_name: firstSpec,
                            category: String(it.category || ''),
                            description: specsStr,
                            unit: String(it.unit || 'pcs'),
                            qty: qtyVal,
                            price: priceVal,
                            amount: amountVal,
                            technical_details: it
                        };
                    });

                    const computedSubTotal = Math.round(mappedItems.reduce((sum, item) => sum + (Number(item.amount) || 0), 0) * 100) / 100;
                    const noteText = (guestNotes || '').trim()
                        ? `Katalog Web Publik — ${(guestNotes || '').trim()}`
                        : 'Katalog Web Publik';

                    try {
                        const { res, data } = await this.postJsonWithCsrf(`{{ route('user_baskets_cetakia_quotation_store') }}`, {
                            customer_id: this.cetakiaCustomerId,
                            customer_name: (this.cetakiaCustomerQuery || '').trim() || 'Pelanggan Cetakia',
                            customer_phone: (this.cetakiaPhone || '').trim() || null,
                            user_id: this.cetakiaUserId,
                            sales_name: salesName,
                            quotation_date: dates.quotation_date,
                            quotation_expired: dates.quotation_expired,
                            bill_to: bill,
                            ship_to: ship,
                            terms: parseInt(this.cetakiaTerms || '0', 10) || 0,
                            notes: noteText,
                            estimation_type: 'multi_product',
                            price_type: 'general',
                            sub_total: computedSubTotal,
                            discount_enabled: false,
                            tax_enabled: false,
                            grand_total: computedSubTotal,
                            items: mappedItems
                        });

                        if (res.ok && data.success) {
                            const qCode = data?.data?.quotation_code || data?.data?.quotation?.quotation_code || data?.estimation_code || 'Berhasil';
                            const qData = data?.data?.quotation || data?.data || {};
                            const waUrl = this.buildQuotationWaUrl({
                                code: qCode,
                                customerName: (this.cetakiaCustomerQuery || '').trim() || 'Pelanggan',
                                salesName,
                                items: mappedItems,
                                subTotal: Number(qData.sub_total ?? computedSubTotal) || computedSubTotal,
                                discountAmount: Number(qData.discount_amount ?? 0) || 0,
                                taxAmount: Number(qData.tax_amount ?? 0) || 0,
                                grandTotal: Number(qData.grand_total ?? computedSubTotal) || computedSubTotal,
                                notes: (guestNotes || '').trim()
                            });
                            this.quotationFeedback = {
                                type: 'success',
                                message: 'Penawaran resmi berhasil dibuat.',
                                code: qCode,
                                waUrl: waUrl
                            };
                        } else {
                            this.quotationFeedback = {
                                type: 'error',
                                message: data?.message || 'Gagal mengirim penawaran resmi. Periksa kembali data Anda.',
                                code: '',
                                waUrl: ''
                            };
                        }
                    } catch (e) {
                        this.quotationFeedback = {
                            type: 'error',
                            message: 'Terjadi gangguan koneksi saat mengirim penawaran resmi.',
                            code: '',
                            waUrl: ''
                        };
                    } finally {
                        this.sendingQuotation = false;
                    }
                }
            };
        }
    </script>

    {{-- MOBILE STICKY BOTTOM SUMMARY DOCK FOR BASKETS --}}
    <style>
        @media (max-width: 1023px) {
            body.cg-mobile-bar-visible #catalogChatWidget {
                bottom: 5.75rem !important;
                transition: bottom 0.22s ease;
            }
        }
    </style>

    <div id="cgMobileBasketBar"
        class="lg:hidden fixed bottom-3 inset-x-3 z-[65] rounded-2xl px-3.5 py-2.5 bg-white/95 dark:bg-[#0b162c]/95 backdrop-blur-lg border border-zinc-200/90 dark:border-[#2e4c84] shadow-[0_12px_32px_rgba(11,22,44,0.18)] dark:shadow-[0_14px_34px_rgba(0,0,0,0.5)] transition-all duration-200 translate-y-full opacity-0 pointer-events-none">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-accent/15 border border-accent/35 text-accent flex items-center justify-center shrink-0">
                    <i class="bi bi-cart-check-fill text-sm" aria-hidden="true"></i>
                </div>
                <div class="min-w-0">
                    <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-zinc-500 dark:text-slate-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                        <span id="cgMobileBasketCount" class="truncate">0 Item · Total</span>
                    </p>
                    <p id="cgMobileBasketTotal" class="text-[15px] sm:text-lg font-extrabold text-zinc-900 dark:text-white truncate leading-tight">
                        Rp 0
                    </p>
                </div>
            </div>
            <button type="button" id="cgMobileBasketCta"
                class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#0b162c] hover:bg-[#16294d] dark:bg-accent dark:hover:brightness-110 text-white text-xs font-bold shadow-md shadow-zinc-900/15 dark:shadow-accent/25 active:scale-[0.97] transition cursor-pointer">
                <i class="bi bi-bag-check-fill text-accent dark:text-white text-xs" aria-hidden="true"></i>
                <span>Checkout</span>
                <i class="bi bi-chevron-down text-[11px]" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <script>
        (function() {
            const bar = document.getElementById('cgMobileBasketBar');
            const countOut = document.getElementById('cgMobileBasketCount');
            const totalOut = document.getElementById('cgMobileBasketTotal');
            const ctaBtn = document.getElementById('cgMobileBasketCta');
            const summaryCard = document.getElementById('cgBasketSummaryCard');
            if (!bar || !countOut || !totalOut || !ctaBtn) return;

            let itemCount = 0;
            let summaryInView = false;

            function formatRp(val) {
                return 'Rp ' + new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 0
                }).format(Math.round(Number(val) || 0));
            }

            function updateBarVisibility() {
                const isMobile = window.innerWidth < 1024;
                const shouldShow = isMobile && itemCount > 0 && !summaryInView;
                if (shouldShow) {
                    bar.classList.remove('translate-y-full', 'opacity-0', 'pointer-events-none');
                    document.body.classList.add('cg-mobile-bar-visible');
                } else {
                    bar.classList.add('translate-y-full', 'opacity-0', 'pointer-events-none');
                    document.body.classList.remove('cg-mobile-bar-visible');
                }
            }

            function syncBasketSummary() {
                try {
                    const list = JSON.parse(localStorage.getItem('baskets') || '[]');
                    if (Array.isArray(list)) {
                        itemCount = list.length;
                        const total = list.reduce((sum, it) => sum + (Number(it.subtotal) || 0), 0);
                        countOut.textContent = `${itemCount} Item · Total`;
                        totalOut.textContent = formatRp(total);
                    } else {
                        itemCount = 0;
                    }
                } catch (e) {
                    itemCount = 0;
                }
                updateBarVisibility();
            }

            if (summaryCard && 'IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    summaryInView = entries.some(e => e.isIntersecting);
                    updateBarVisibility();
                }, { threshold: 0.1 });
                io.observe(summaryCard);
            }

            ctaBtn.addEventListener('click', function() {
                if (summaryCard) {
                    summaryCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });

            window.addEventListener('resize', updateBarVisibility, { passive: true });
            window.addEventListener('storage', syncBasketSummary);
            window.addEventListener('basket-updated', syncBasketSummary);
            document.addEventListener('click', () => setTimeout(syncBasketSummary, 80), { passive: true });

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => setTimeout(syncBasketSummary, 100));
            } else {
                setTimeout(syncBasketSummary, 100);
            }
        })();
    </script>
    @endsection
@endsection
