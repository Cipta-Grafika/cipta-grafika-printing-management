@extends('user_master')

@section('contents')
    <div x-data="products()" @keydown.window.escape="filterOpen = false">

        <!-- =========================
                                                                HERO SECTION
                                                            ========================== -->
        <section class="pt-36 pb-12 relative overflow-hidden">

            <div class="absolute top-0 right-0 w-80 h-80 bg-accent/10 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="max-w-6xl mx-auto px-6 relative z-10">

                <p class="reveal text-xs font-medium text-accent tracking-widest uppercase mb-3">
                    Produk Kami
                </p>

                <h1
                    class="reveal font-display font-bold text-5xl md:text-6xl text-zinc-900 dark:text-white leading-tight mb-4">
                    Semua yang kamu butuhkan,<br>
                    siap dicetak.
                </h1>

                <p class="reveal text-lg text-zinc-500 dark:text-zinc-400 max-w-2xl leading-relaxed">
                    Pilih produk sesuai kebutuhan Anda—mulai dari Cetak Lembaran (A3+), Spanduk &amp; Format Besar,
                    Display Promosi (Brosur &amp; Kalender), Identitas Korporat, Formulir Administrasi, hingga Souvenir &amp; Merchandise.
                </p>

            </div>

        </section>



        <!-- =========================
                                                                PRODUCT & FILTER SECTION
                                                            ========================== -->
        <section class="pb-24">

            <div class="max-w-6xl mx-auto px-6">

                <div class="flex flex-col lg:flex-row gap-8">

                    <!-- =========================
                                                                            FILTER SIDEBAR
                                                                        ========================== -->
                    <aside class="lg:w-64 shrink-0 lg:sticky lg:top-20 lg:self-start">

                        <!-- FILTER CONTENT -->
                        <div x-show="filterOpen || window.innerWidth >= 1024" x-transition class="lg:block">
                            <div
                                class="fixed inset-x-4 top-20 z-50 max-h-[calc(100dvh-6rem)] overflow-y-auto overscroll-contain
                                    rounded-2xl bg-white dark:bg-[#1b3157] border border-zinc-200 dark:border-white/10
                                    p-5 shadow-2xl shadow-zinc-950/20
                                    lg:static lg:max-h-none lg:overflow-visible lg:rounded-2xl lg:p-6 lg:shadow-sm lg:shadow-zinc-900/5">


                                <!-- FILTER HEADER -->
                                <div class="flex items-center justify-between mb-6">

                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-accent mb-1">
                                            Sesuaikan pilihan
                                        </p>
                                        <h2 class="font-display font-bold text-lg text-zinc-900 dark:text-white">
                                            Filter Produk
                                        </h2>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <button @click="resetFilter()"
                                            class="text-xs font-semibold text-accent hover:opacity-70 transition-opacity">
                                            Reset
                                        </button>

                                        <button type="button" @click="filterOpen = false"
                                            class="lg:hidden flex h-9 w-9 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300"
                                            aria-label="Tutup filter">
                                            <i class="bi bi-x-lg text-sm" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- =========================
                                    KATEGORI PRODUK & LAYANAN
                                ========================== -->
                                <div>
                                    <p class="text-[11px] font-semibold tracking-[0.16em] uppercase text-zinc-400 mb-3">
                                        Kategori Produk & Layanan
                                    </p>

                                    <p x-show="filtersLoading" x-cloak class="text-xs text-zinc-400 mt-3">
                                        Memuat filter...
                                    </p>

                                    <div class="space-y-3">
                                        <!-- =========================
                                            SEMUA PRODUK
                                        ========================== -->
                                        <label
                                            class="flex items-center gap-3
                                                cursor-pointer group
                                                px-3 py-2.5
                                                rounded-xl
                                                border border-transparent
                                                transition-all duration-200
                                                hover:bg-zinc-100
                                                dark:hover:bg-white/5"
                                            :class="printType === 'all' && activeCollection === ''
                                                ? 'bg-accent/10 border-accent/25 dark:bg-accent/10 dark:border-accent/25' :
                                                ''"
                                            @click="activeCollection = ''; printType = 'all'; selectedCategories = []; resetPagination();">

                                            <input type="radio" name="printType" value="all" x-model="printType"
                                                class="sr-only">

                                            <!-- CUSTOM RADIO -->
                                            <div class="w-5 h-5 shrink-0 rounded-full border-2 flex items-center justify-center transition-all duration-200"
                                                :class="printType === 'all' && activeCollection === ''
                                                    ? 'border-accent bg-white dark:bg-zinc-950' :
                                                    'border-zinc-300 bg-white dark:border-zinc-600 dark:bg-zinc-900'">
                                                <span x-show="printType === 'all' && activeCollection === ''"
                                                    class="h-2.5 w-2.5 rounded-full bg-accent shadow-sm shadow-accent/40"></span>
                                            </div>

                                            <span
                                                class="text-sm
                                                    text-zinc-600 dark:text-zinc-400
                                                    transition-colors duration-200
                                                    group-hover:text-zinc-900
                                                    dark:group-hover:text-white"
                                                :class="printType === 'all' && activeCollection === ''
                                                    ?
                                                    'font-semibold text-zinc-900 dark:text-white' :
                                                    ''">
                                                Semua Produk
                                            </span>
                                        </label>

                                        <template x-for="engine in engines" :key="engine.id">
                                            <label
                                                class="flex items-center gap-3
                                                    cursor-pointer group
                                                    px-3 py-2.5
                                                    rounded-xl
                                                    border border-transparent
                                                    transition-all duration-200
                                                    hover:bg-zinc-100
                                                    dark:hover:bg-white/5"
                                                :class="printType === engine.id ?
                                                    'bg-accent/10 border-accent/25 dark:bg-accent/10 dark:border-accent/25' :
                                                    ''">

                                                <input type="radio" name="printType" :value="engine.id"
                                                    x-model="printType" @change="activeCollection = ''" class="sr-only">

                                                <!-- CUSTOM RADIO -->
                                                <div class="w-5 h-5 shrink-0 rounded-full border-2 flex items-center justify-center transition-all duration-200"
                                                    :class="printType === engine.id ?
                                                        'border-accent bg-white dark:bg-zinc-950' :
                                                        'border-zinc-300 bg-white dark:border-zinc-600 dark:bg-zinc-900'">
                                                    <span x-show="printType === engine.id"
                                                        class="h-2.5 w-2.5 rounded-full bg-accent shadow-sm shadow-accent/40"></span>
                                                </div>

                                                <span
                                                    class="text-sm
                                                        text-zinc-600 dark:text-zinc-400
                                                        transition-colors duration-200
                                                        group-hover:text-zinc-900
                                                        dark:group-hover:text-white"
                                                    :class="printType === engine.id ?
                                                        'font-semibold text-zinc-900 dark:text-white' :
                                                        ''"
                                                    x-text="engine.name">
                                                </span>
                                            </label>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </aside>

                    <div x-show="filterOpen" x-cloak x-transition.opacity
                        @click="filterOpen = false"
                        class="lg:hidden fixed inset-0 z-40 bg-zinc-950/45 backdrop-blur-[2px]"
                        aria-hidden="true"></div>

                    <!-- =========================
                                                                            PRODUCT AREA
                                                                        ========================== -->
                    <div class="flex-1 min-w-0">
                        <!-- MOBILE STICKY SEARCH & FILTER -->
                        <div
                            class="lg:hidden sticky top-16 z-30 -mx-6 mb-5 px-6 py-3 bg-white/70 dark:bg-[#16294d]/90 backdrop-blur-xl">
                            <div class="flex items-center gap-2">
                                <label class="relative min-w-0 flex-1">
                                    <span class="sr-only">Cari produk</span>
                                    <input type="text" x-model="search" placeholder="Cari produk..."
                                        class="w-full rounded-2xl border border-zinc-200/90 dark:!border-white/15 dark:hover:!border-white/25 bg-zinc-100/80 dark:bg-[#192f56]/90 py-3 pl-11 pr-10 text-sm text-zinc-900 dark:text-white placeholder:text-zinc-400 focus:border-accent/80 dark:focus:!border-accent/80 focus:outline-none focus:ring-4 focus:ring-accent/15 transition-all duration-200 ease-out shadow-sm">
                                    <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-zinc-400"
                                        aria-hidden="true"></i>
                                    <button x-show="search" x-cloak type="button" @click="search = ''"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 flex h-7 w-7 items-center justify-center rounded-full text-zinc-400 hover:bg-zinc-200 dark:hover:bg-zinc-700"
                                        aria-label="Hapus pencarian">
                                        <i class="bi bi-x-lg text-xs" aria-hidden="true"></i>
                                    </button>
                                </label>
                                <button type="button" @click="filterOpen = !filterOpen"
                                    class="relative flex h-12 shrink-0 items-center gap-2 rounded-2xl bg-accent px-4 text-sm font-semibold text-white shadow-md shadow-accent/20 transition hover:brightness-105"
                                    :aria-expanded="filterOpen.toString()">
                                    <i class="bi bi-sliders2-vertical" aria-hidden="true"></i>
                                    <span>Filter</span>
                                    <span x-show="printType !== 'all' || selectedCategories.length > 0 || activeCollection !== ''"
                                        x-cloak
                                        class="flex min-w-5 h-5 items-center justify-center rounded-full bg-white px-1 text-[10px] font-bold text-zinc-900"
                                        x-text="Number(printType !== 'all') + selectedCategories.length + Number(activeCollection !== '')">
                                    </span>
                                </button>
                            </div>
                        </div>

                        <!-- SEARCH PRODUCT (DESKTOP STICKY) -->
                        <div class="hidden lg:block sticky top-16 z-30 mb-6 -mx-4 px-4 pt-3.5 pb-3 bg-white/90 dark:bg-[#16294d]/95 backdrop-blur-xl border-b border-zinc-200/40 dark:border-white/5 transition-all duration-300">
                            <div class="relative">
                                <input type="text" x-model="search" placeholder="Cari produk..."
                                    class="w-full
                                        pl-11 pr-10 py-3.5
                                        rounded-2xl
                                        bg-white/95 dark:bg-[#192f56]/90
                                        border border-zinc-200/90 dark:!border-white/15 dark:hover:!border-white/25
                                        text-sm text-zinc-900 dark:text-white
                                        placeholder:text-zinc-400 dark:placeholder:text-zinc-400
                                        focus:outline-none
                                        focus:border-accent/90 dark:focus:!border-accent/80
                                        focus:ring-4 focus:ring-accent/15
                                        transition-all duration-200 ease-out shadow-sm">
                                <!-- SEARCH ICON -->
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="absolute left-4 top-1/2 -translate-y-1/2
                                        w-5 h-5
                                        text-zinc-400 pointer-events-none transition-colors duration-200"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-4.35-4.35m2.35-5.65a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" />
                                </svg>
                                <!-- CLEAR BUTTON -->
                                <button x-show="search" x-cloak type="button" @click="search = ''"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 flex h-7 w-7 items-center justify-center rounded-full text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-white/10 transition-all duration-200"
                                    aria-label="Hapus pencarian">
                                    <i class="bi bi-x-lg text-xs" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <!-- HORIZONTAL CATEGORY & COLLECTION TABS (MOBILE SWIPE + DESKTOP WRAP) -->
                        <style>
                            .cg-no-scrollbar::-webkit-scrollbar { display: none; }
                            .cg-no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
                        </style>
                        <div class="mb-4 p-3 sm:p-4 rounded-2xl bg-zinc-50/90 dark:bg-zinc-900 border border-zinc-200/80 dark:!border-white/15 shadow-sm space-y-3">
                            <div class="flex items-center gap-2 overflow-x-auto sm:flex-wrap sm:overflow-visible cg-no-scrollbar">
                                <button type="button" @click="activeCollection = ''; printType = 'all'; selectedCategories = []; resetPagination();"
                                    :class="activeCollection === '' && printType === 'all' && selectedCategories.length === 0
                                        ? 'bg-zinc-900 dark:bg-accent text-white border-zinc-900 dark:border-accent shadow-sm'
                                        : 'bg-white dark:bg-zinc-900 text-zinc-700 dark:text-zinc-200 border-zinc-200/90 dark:!border-white/15 hover:border-accent dark:hover:!border-accent'"
                                    class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-xl border text-xs font-semibold transition-colors cursor-pointer">
                                    <span>Semua</span>
                                </button>
                                @foreach ([
                                    ['slug' => 'spanduk-banner', 'label' => 'Spanduk & Banner', 'icon' => 'bi-easel2'],
                                    ['slug' => 'stiker-label', 'label' => 'Stiker & Label', 'icon' => 'bi-tags'],
                                    ['slug' => 'brosur-promosi', 'label' => 'Brosur & Promosi', 'icon' => 'bi-megaphone'],
                                    ['slug' => 'buku-kalender', 'label' => 'Buku & Kalender', 'icon' => 'bi-journal-bookmark'],
                                    ['slug' => 'kebutuhan-kantor', 'label' => 'Kebutuhan Kantor', 'icon' => 'bi-briefcase'],
                                    ['slug' => 'souvenir-display', 'label' => 'Souvenir & Display', 'icon' => 'bi-award'],
                                ] as $catTab)
                                    <button type="button" @click="selectCollection('{{ $catTab['slug'] }}')"
                                        :class="activeCollection === '{{ $catTab['slug'] }}'
                                            ? 'bg-zinc-900 dark:bg-accent text-white border-zinc-900 dark:border-accent shadow-sm'
                                            : 'bg-white dark:bg-zinc-900 text-zinc-700 dark:text-zinc-200 border-zinc-200/90 dark:!border-white/15 hover:border-accent dark:hover:!border-accent'"
                                        class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-xl border text-xs font-semibold transition-colors cursor-pointer">
                                        <i class="bi {{ $catTab['icon'] }}" :class="activeCollection === '{{ $catTab['slug'] }}' ? 'text-white' : 'text-accent'" aria-hidden="true"></i>
                                        <span>{{ $catTab['label'] }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="pt-2.5 border-t border-zinc-200/70 dark:border-white/10 flex items-center gap-1.5 overflow-x-auto sm:flex-wrap sm:overflow-visible cg-no-scrollbar">
                                <span class="shrink-0 text-[10px] font-bold uppercase tracking-wider text-zinc-400 dark:text-zinc-500 mr-1">
                                    Koleksi:
                                </span>
                                @foreach ([
                                    ['slug' => 'terlaris', 'label' => 'Terlaris', 'icon' => 'bi-fire'],
                                    ['slug' => 'cetak-cepat', 'label' => 'Cetak Cepat', 'icon' => 'bi-lightning-charge'],
                                    ['slug' => 'umkm', 'label' => 'UMKM', 'icon' => 'bi-shop'],
                                    ['slug' => 'perusahaan', 'label' => 'Perusahaan', 'icon' => 'bi-building'],
                                    ['slug' => 'event', 'label' => 'Event', 'icon' => 'bi-calendar-event'],
                                ] as $colTab)
                                    <button type="button" @click="selectCollection('{{ $colTab['slug'] }}')"
                                        :class="activeCollection === '{{ $colTab['slug'] }}'
                                            ? 'bg-accent/15 text-accent border-accent dark:!border-accent'
                                            : 'bg-white dark:bg-zinc-900 text-zinc-600 dark:text-zinc-300 border-zinc-200/80 dark:!border-white/15 hover:border-accent'"
                                        class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border text-[11px] font-semibold transition-colors cursor-pointer">
                                        <i class="bi {{ $colTab['icon'] }} text-accent text-[10px]" aria-hidden="true"></i>
                                        <span>{{ $colTab['label'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- RESULT INFO -->
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-6 border-b border-zinc-200/70 dark:border-white/10 px-1 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                                    Menampilkan
                                    <span class="font-semibold text-zinc-900 dark:text-white" x-text="displayedProducts.length"></span>
                                    dari
                                    <span class="font-semibold text-zinc-900 dark:text-white" x-text="visibleProducts.length"></span> produk
                                </p>
                                <button x-show="search.trim()" x-cloak type="button" @click="search = ''; resetPagination();"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-accent/15 border border-accent/40 text-[11px] font-bold text-accent hover:bg-accent hover:text-white transition-colors cursor-pointer">
                                    <span>Pencarian: &ldquo;<span x-text="search.trim()"></span>&rdquo;</span>
                                    <i class="bi bi-x-lg text-[9px]" aria-hidden="true"></i>
                                </button>
                                <button x-show="activeCollectionLabel" x-cloak type="button" @click="activeCollection = ''; resetPagination();"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-accent/15 border border-accent/40 text-[11px] font-bold text-accent hover:bg-accent hover:text-white transition-colors cursor-pointer">
                                    <span x-text="activeCollectionLabel"></span>
                                    <i class="bi bi-x-lg text-[9px]" aria-hidden="true"></i>
                                </button>
                            </div>
                            <button x-show="search || printType !== 'all' || selectedCategories.length > 0 || activeCollection !== ''"
                                x-cloak @click="resetFilter()"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-accent hover:opacity-70 transition-colors cursor-pointer">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                Hapus filter
                            </button>
                        </div>

                        <!-- =========================
                            SKELETON LOADING GRID (INITIAL LOAD)
                        ========================== -->
                        <div x-show="productsLoading" class="grid grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6">
                            <template x-for="i in [1, 2, 3, 4, 5, 6]" :key="i">
                                <div class="flex h-full flex-col rounded-xl sm:rounded-2xl overflow-hidden bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 shadow-sm animate-pulse">
                                    <!-- Skeleton Image Frame -->
                                    <div class="w-full h-32 sm:h-52 bg-zinc-200/80 dark:bg-zinc-800/80 skeleton-wave relative">
                                        <div class="absolute top-2 left-2 sm:top-3 sm:left-3 w-16 sm:w-24 h-4 sm:h-5 rounded-full bg-zinc-300 dark:bg-zinc-700/80"></div>
                                        <div class="absolute top-2 right-2 sm:top-3 sm:right-3 w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-zinc-300 dark:bg-zinc-700/80"></div>
                                        <div class="absolute bottom-2 left-2 sm:bottom-3 sm:left-3 w-20 sm:w-28 h-3 sm:h-3.5 rounded bg-zinc-300 dark:bg-zinc-700/80"></div>
                                    </div>
                                    <!-- Skeleton Content -->
                                    <div class="flex flex-1 flex-col p-3 sm:p-5 space-y-2.5 sm:space-y-4">
                                        <div class="flex items-center gap-1.5 sm:gap-2">
                                            <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-accent/40"></div>
                                            <div class="w-16 sm:w-20 h-2.5 sm:h-3 rounded bg-zinc-200 dark:bg-zinc-800"></div>
                                        </div>
                                        <div class="space-y-1.5 sm:space-y-2">
                                            <div class="w-5/6 h-4 sm:h-5 rounded bg-zinc-200 dark:bg-zinc-800"></div>
                                            <div class="w-3/5 h-4 sm:h-5 rounded bg-zinc-200 dark:bg-zinc-800"></div>
                                        </div>
                                        <div class="space-y-1.5 sm:space-y-2 py-0.5 sm:py-1">
                                            <div class="w-full h-2.5 sm:h-3 rounded bg-zinc-100 dark:bg-zinc-800/50"></div>
                                            <div class="w-4/5 h-2.5 sm:h-3 rounded bg-zinc-100 dark:bg-zinc-800/50"></div>
                                        </div>
                                        <div class="mt-auto border-t border-zinc-100 dark:border-zinc-800 pt-2.5 sm:pt-4 flex items-center justify-between">
                                            <div class="w-20 sm:w-28 h-3.5 sm:h-4 rounded bg-zinc-200 dark:bg-zinc-800"></div>
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-zinc-200 dark:bg-zinc-800"></div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- =========================
                            PRODUCT GRID (PROGRESSIVE BATCH RENDERING)
                        ========================== -->
                        <div x-show="!productsLoading" class="grid grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6">
                            <template x-for="p in displayedProducts" :key="p.key">
                                <article
                                    class="project-card group flex h-full flex-col rounded-xl sm:rounded-2xl overflow-hidden
                                        bg-white dark:bg-zinc-900
                                        border border-zinc-200/80 dark:!border-white/15
                                        shadow-sm hover:-translate-y-1 hover:border-accent dark:hover:!border-accent
                                        hover:shadow-xl hover:shadow-zinc-900/10 dark:hover:shadow-black/30
                                        transition-[transform,box-shadow,border-color] duration-200"
                                    x-data="{ imgLoaded: false, imgError: false }">
                                    <!-- PRODUCT IMAGE WITH SKELETON SHIMMER & SMOOTH LAZY LOAD -->
                                    <a :href="p.url"
                                        class="relative block photo-frame w-full h-32 sm:h-52 overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                                        <!-- Placeholder Shimmer selagi gambar dimuat -->
                                        <div x-show="!imgLoaded && !imgError && p.cover_url"
                                            class="absolute inset-0 bg-zinc-200 dark:bg-zinc-800 skeleton-wave transition-opacity duration-300">
                                        </div>

                                        <!-- Fallback jika gambar gagal dimuat atau belum ada gambar -->
                                        <div x-show="imgError || !p.cover_url"
                                            class="absolute inset-0 flex flex-col items-center justify-center gap-1.5 sm:gap-2 text-zinc-400 bg-zinc-100 dark:bg-zinc-800/90">
                                            <i class="bi bi-image text-2xl sm:text-3xl opacity-50" aria-hidden="true"></i>
                                            <span class="text-[10px] sm:text-[11px] font-medium text-zinc-400 text-center px-2">Gambar segera tersedia</span>
                                        </div>

                                        <!-- Tag Gambar Utama -->
                                        <template x-if="p.cover_url">
                                            <img :src="p.cover_url" :alt="p.title" loading="lazy" decoding="async"
                                                x-on:load="imgLoaded = true"
                                                x-on:error="imgError = true; imgLoaded = true"
                                                class="catalog-lazy-img w-full h-full object-cover transition-[transform,opacity] duration-500 group-hover:scale-105"
                                                :class="imgLoaded ? 'opacity-100' : 'opacity-0'">
                                        </template>

                                        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/65 via-transparent to-zinc-950/10 pointer-events-none"
                                            aria-hidden="true"></div>
                                        <span
                                            class="absolute top-2 left-2 sm:top-3 sm:left-3 max-w-[70%] sm:max-w-[75%] truncate rounded-full border border-white/25 bg-zinc-950/75 px-2 py-1 sm:px-3 sm:py-1.5 text-[10px] sm:text-[11px] font-medium text-white"
                                            x-text="customerCategoryLabel(p)">
                                        </span>
                                        <span
                                            class="absolute top-2 right-2 sm:top-3 sm:right-3 flex h-7 w-7 sm:h-9 sm:w-9 items-center justify-center rounded-full border border-white/25 bg-zinc-950/70 text-white transition-colors duration-200 group-hover:border-accent group-hover:bg-accent"
                                            aria-hidden="true">
                                            <i class="bi bi-arrow-up-right text-xs sm:text-sm"></i>
                                        </span>
                                        <span class="absolute bottom-2 left-2 right-2 sm:bottom-3 sm:left-3 sm:right-3 truncate text-[10.5px] sm:text-xs font-medium text-white/90"
                                            x-text="customerSubLabel(p)">
                                        </span>
                                    </a>

                                    <!-- PRODUCT CONTENT -->
                                    <div class="flex flex-1 flex-col p-3 sm:p-5">
                                        <div class="mb-1.5 sm:mb-3 flex items-center gap-1.5 sm:gap-2">
                                            <span class="h-1.5 w-1.5 rounded-full bg-accent shrink-0" aria-hidden="true"></span>
                                            <span
                                                class="text-[10px] sm:text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400 truncate">
                                                Produk cetak
                                            </span>
                                        </div>

                                        <!-- TITLE -->
                                        <a :href="p.url">
                                            <h3 class="font-display font-bold text-[13px] sm:text-lg leading-snug
                                                    text-zinc-900 dark:text-white
                                                    mb-1.5 sm:mb-2 line-clamp-2
                                                    group-hover:text-accent
                                                    transition-colors"
                                                x-text="p.title">
                                            </h3>
                                        </a>

                                        <!-- DESCRIPTION -->
                                        <p class="flex-1 text-[11px] sm:text-sm
                                                text-zinc-500 dark:text-zinc-400
                                                leading-relaxed mb-2.5 sm:mb-4 line-clamp-2"
                                            x-text="p.desc">
                                        </p>

                                        <!-- STARTING PRICE / ESTIMATOR LABEL -->
                                        <div class="mb-2.5 sm:mb-3 flex items-baseline justify-between gap-2">
                                            <template x-if="Number(p.starting_price || 0) > 0">
                                                <span class="contents">
                                                    <span class="text-[10px] sm:text-[11px] font-medium text-zinc-400 dark:text-zinc-400 shrink-0">Mulai dari</span>
                                                    <span class="text-xs sm:text-sm font-extrabold text-accent truncate"
                                                        x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(Number(p.starting_price))"></span>
                                                </span>
                                            </template>
                                            <template x-if="!(Number(p.starting_price || 0) > 0)">
                                                <span class="contents">
                                                    <span class="text-[10px] sm:text-[11px] font-medium text-zinc-400 dark:text-zinc-400 shrink-0">Estimasi</span>
                                                    <span class="text-[10.5px] sm:text-xs font-semibold text-zinc-600 dark:text-zinc-300 truncate">Sesuai ukuran &amp; bahan</span>
                                                </span>
                                            </template>
                                        </div>

                                        <!-- FOOTER -->
                                        <div class="mt-auto border-t border-zinc-100 dark:border-zinc-800 pt-2.5 sm:pt-4">
                                            <a :href="p.url"
                                                class="inline-flex w-full items-center justify-between text-[11px] sm:text-sm font-semibold text-zinc-800 dark:text-zinc-200 group-hover:text-accent transition-colors">
                                                <span class="sm:hidden">Hitung Harga</span>
                                                <span class="hidden sm:inline">Lihat &amp; Hitung Harga</span>
                                                <span
                                                    class="flex h-6 w-6 sm:h-8 sm:w-8 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 transition-colors group-hover:bg-accent/10 group-hover:text-accent shrink-0"
                                                    aria-hidden="true">
                                                    <i class="bi bi-arrow-right text-xs sm:text-sm"></i>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </template>
                        </div>

                        <!-- =========================
                            INFINITE SCROLL / LOAD MORE SENTINEL & ANIMATIONS
                        ========================== -->
                        <div x-show="!productsLoading && visibleProducts.length > 0" class="mt-8">
                            <!-- Indikator Loading Saat Memuat Batch Berikutnya -->
                            <div x-show="isLoadingMore" x-cloak class="py-6 flex flex-col items-center justify-center">
                                <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 shadow-md text-xs font-medium text-zinc-700 dark:text-zinc-300 animate-pulse">
                                    <svg class="animate-spin h-4 w-4 text-accent" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>Memuat lebih banyak produk...</span>
                                </div>
                            </div>

                            <!-- Sentinel Element: Trigger Infinite Scroll otomatis saat terlihat -->
                            <div id="infiniteSentinel" class="h-8 w-full" x-show="hasMoreProducts"></div>

                            <!-- Indikator Ketika Semua Produk Selesai Ditampilkan -->
                            <div x-show="!hasMoreProducts && visibleProducts.length > 0" x-cloak
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 transform translate-y-2"
                                x-transition:enter-end="opacity-100 transform translate-y-0"
                                class="py-10 flex items-center justify-center gap-3 text-center">
                                <div class="h-px w-10 sm:w-20 bg-gradient-to-r from-transparent to-zinc-300/80 dark:to-white/15"></div>
                                <div class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full bg-zinc-100/90 dark:bg-white/[0.06] border border-zinc-200/80 dark:border-white/10 backdrop-blur-md text-xs font-medium text-zinc-600 dark:text-zinc-300 shadow-sm transition-all duration-300">
                                    <i class="bi bi-check-circle-fill text-accent text-sm"></i>
                                    <span>Semua produk telah ditampilkan (<span x-text="visibleProducts.length" class="font-semibold text-zinc-900 dark:text-white"></span> produk)</span>
                                </div>
                                <div class="h-px w-10 sm:w-20 bg-gradient-to-l from-transparent to-zinc-300/80 dark:to-white/15"></div>
                            </div>
                        </div>

                        <!-- =========================
                            EMPTY STATE
                        ========================== -->
                        <div x-show="!productsLoading && visibleProducts.length === 0" x-cloak class="text-center py-16 px-4">
                            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200/80 dark:!border-white/15 flex items-center justify-center text-accent">
                                <i class="bi bi-search text-2xl"></i>
                            </div>
                            <h3 class="font-display font-semibold text-lg text-zinc-900 dark:text-white mb-1">Produk tidak ditemukan</h3>
                            <p class="text-zinc-500 dark:text-zinc-400 text-sm max-w-md mx-auto">
                                Tidak ada produk yang sesuai dengan kata kunci atau filter Anda. Coba pilih kata kunci populer di bawah atau konsultasikan kebutuhan custom ke admin.
                            </p>

                            <div class="mt-5 flex flex-wrap items-center justify-center gap-2 max-w-md mx-auto">
                                @foreach ([
                                    ['label' => 'Spanduk', 'q' => 'spanduk'],
                                    ['label' => 'Stiker Kemasan', 'q' => 'stiker kemasan'],
                                    ['label' => 'Kartu Nama', 'q' => 'kartu nama'],
                                    ['label' => 'Buku Nota', 'q' => 'nota'],
                                    ['label' => 'Banner', 'q' => 'banner'],
                                ] as $sug)
                                    <button type="button" @click="resetFilter(); search = '{{ $sug['q'] }}';"
                                        class="px-3 py-1.5 rounded-full text-xs font-semibold border border-zinc-200 dark:!border-white/20 bg-white dark:bg-zinc-900 text-zinc-700 dark:text-zinc-200 hover:border-accent hover:text-accent transition-colors cursor-pointer">
                                        {{ $sug['label'] }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                                <button @click="resetFilter()"
                                    class="inline-flex items-center gap-2 text-xs font-semibold px-4 py-2.5 rounded-full bg-accent/15 text-accent hover:bg-accent hover:text-white transition-colors cursor-pointer">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Reset Filter
                                </button>
                                <a href="https://wa.me/6285212821022" target="_blank" rel="noopener"
                                    class="inline-flex items-center gap-2 text-xs font-semibold px-4 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white transition-colors">
                                    <i class="bi bi-whatsapp"></i>
                                    Tanya Admin via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================
                                                                CTA SECTION
                                                            ========================== -->
        <section class="pb-24">
            <div class="max-w-6xl mx-auto px-6">
                <div
                    class="bg-zinc-900 dark:bg-zinc-800
                        rounded-3xl
                        p-10 md:p-14
                        text-center
                        relative overflow-hidden">

                    <div
                        class="absolute top-0 right-0
                            w-64 h-64
                            bg-accent/20
                            rounded-full blur-3xl
                            pointer-events-none">
                    </div>

                    <div
                        class="absolute bottom-0 left-0
                            w-40 h-40
                            bg-accent/10
                            rounded-full blur-2xl
                            pointer-events-none">
                    </div>

                    <div class="relative z-10">
                        <p
                            class="text-xs font-medium
                                text-accent
                                tracking-widest uppercase mb-4">
                            Butuh Solusi Printing?
                        </p>

                        <h2
                            class="font-display font-bold
                                text-3xl md:text-4xl
                                text-white mb-4">
                            Ayo Wujudkan Ide-Ide Kamu
                        </h2>

                        <p class="text-zinc-400
                                max-w-md mx-auto mb-8">
                            Beritahu kami apa yang kamu butuhkan dan temukan
                            solusi percetakan yang tepat untuk proyekmu.
                            Dari cetak digital hingga format besar,
                            Cipta Grafika siap membantu.
                        </p>

                        <a href="https://wa.me/6285212821022" target="_blank"
                            class="inline-flex items-center gap-2
                                btn-primary
                                bg-accent text-white
                                font-medium
                                px-8 py-3.5
                                rounded-full
                                hover:bg-accent-light
                                transition-colors">
                            Butuh Bantuan? Hubungi Kami →
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
