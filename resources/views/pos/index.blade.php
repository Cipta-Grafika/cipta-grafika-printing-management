<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta id="posThemeColorMeta" name="theme-color" content="#16294d">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="POS Cipta">
    <link rel="manifest" href="/manifest-pos.json">
    <link id="posFavicon" rel="icon" type="image/png" sizes="64x64" href="/images/icons/pos-favicon-dark.png">
    <link rel="apple-touch-icon" href="/images/icons/pos-icon-192.png">
    <title>POS Self-Order · Cipta Grafika</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        accent: '#c2a857',
                        navy: {
                            950: '#0b162c',
                            900: '#16294d',
                            800: '#1b3157',
                            700: '#243f6e',
                        }
                    }
                }
            }
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; -webkit-tap-highlight-color: transparent; }
        /* Custom sleek scrollbars without default arrows for Light & Dark themes */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-button,
        ::-webkit-scrollbar-button:single-button,
        ::-webkit-scrollbar-button:vertical:decrement,
        ::-webkit-scrollbar-button:vertical:increment {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb {
            background: #c2a857;
            border-radius: 9999px;
            transition: background-color 0.2s ease;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #b09545;
        }
        * {
            scrollbar-width: thin;
            scrollbar-color: #c2a857 transparent;
        }
        @keyframes posSkeletonWave {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        .pos-skeleton-wave { position: relative; overflow: hidden; }
        .pos-skeleton-wave::after {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            animation: posSkeletonWave 1.5s infinite;
        }
        html.dark .pos-skeleton-wave::after {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.08), transparent);
        }
        /* Eliminate browser-default form spinners & native focus outlines */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
            appearance: textfield;
        }
        html:not(.dark) input,
        html:not(.dark) select,
        html:not(.dark) textarea {
            color-scheme: light;
        }
        html.dark input,
        html.dark select,
        html.dark textarea {
            color-scheme: dark;
        }
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #c2a857 !important;
            box-shadow: 0 0 0 2px rgba(194, 168, 87, 0.22);
        }
        .pos-card {
            contain: layout style;
        }
        .pos-scroll {
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }
        .pos-card-shadow {
            box-shadow: none;
        }
        .pos-card-shadow:hover {
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }
        html.dark .pos-card-shadow:hover {
            box-shadow: 0 4px 12px rgba(4, 10, 24, 0.16);
        }
        @media print {
            @page { margin: 8mm; }
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                min-height: auto !important;
            }
            .no-print { display: none !important; }
            #posReceiptModalWrap {
                position: static !important;
                inset: auto !important;
                background: transparent !important;
                backdrop-filter: none !important;
                padding: 0 !important;
                display: block !important;
            }
            #posReceiptCard {
                max-width: 100% !important;
                width: 100% !important;
                max-height: none !important;
                overflow: visible !important;
                border: none !important;
                box-shadow: none !important;
                background: #ffffff !important;
                color: #0f172a !important;
            }
            #posReceiptBody {
                padding: 0 !important;
                overflow: visible !important;
            }
            #posPrintableReceipt {
                background: #ffffff !important;
                color: #0f172a !important;
                border: 1px dashed #94a3b8 !important;
                max-width: 96mm;
                margin: 0 auto;
                padding: 14px !important;
            }
            #posPrintableReceipt * {
                color: #0f172a !important;
            }
            .pos-receipt-item {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
        .no-scrollbar {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .pos-wco-drag-strip {
            display: none;
        }
        @media (display-mode: window-controls-overlay) {
            body {
                padding-top: env(titlebar-area-height, 34px);
            }
            .pos-wco-drag-strip {
                display: block;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 9999;
                height: env(titlebar-area-height, 34px);
                width: 100%;
                background-color: #ffffff;
                -webkit-app-region: drag;
                app-region: drag;
                transition: background-color 0.2s ease;
            }
            html.dark .pos-wco-drag-strip {
                background-color: #16294d;
            }
            .pos-kiosk-header {
                top: env(titlebar-area-height, 34px) !important;
            }
            @media (min-width: 1024px) {
                .pos-kiosk-main {
                    height: calc(100dvh - 4.125rem - env(titlebar-area-height, 34px));
                }
            }
            .pos-kiosk-header button,
            .pos-kiosk-header a,
            .pos-kiosk-header input {
                -webkit-app-region: no-drag;
                app-region: no-drag;
            }
        }
    </style>
</head>
<body class="relative min-h-screen bg-gradient-to-br from-slate-50 via-[#f8fafc] to-amber-50/35 text-slate-900 dark:from-[#0b162c] dark:via-[#112242] dark:to-[#16294d] dark:text-white antialiased selection:bg-accent/30 transition-colors duration-200"
    x-data="posKioskApp()"
    x-init="initApp()"
    @keydown.escape.window="handleEscapeKey()">

    <!-- LIGHTWEIGHT RADIAL GRADIENT ACCENT (NO HEAVY BLUR) -->
    <div class="no-print pointer-events-none fixed inset-0 -z-10" aria-hidden="true"
        style="background: radial-gradient(600px circle at 92% 6%, rgba(194, 168, 87, 0.09), transparent 65%), radial-gradient(500px circle at 8% 94%, rgba(56, 189, 248, 0.06), transparent 65%);"></div>

    <!-- Empty full-width draggable titlebar strip for Desktop PWA window-controls-overlay -->
    <div class="pos-wco-drag-strip no-print" aria-hidden="true"></div>

    <!-- TOP KIOSK BAR -->
    <header class="pos-kiosk-header no-print sticky top-0 z-30 border-b border-slate-200/80 dark:border-white/[0.08] bg-white/95 dark:bg-[#16294d]/95 backdrop-blur-sm transition-colors duration-200">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <!-- Left: Clean Wordmark Logo + Minimal Kiosk Status -->
            <div class="flex items-center gap-3.5 min-w-0">
                <img :src="dark ? '{{ asset('images/logo-cipta-dark.png') }}' : '{{ asset('images/logo-cipta-light.png') }}'"
                    alt="Cipta Grafika" decoding="async"
                    class="h-7 sm:h-8 w-auto object-contain select-none shrink-0">

                <div class="hidden sm:block h-5 w-px bg-slate-200 dark:bg-white/10 shrink-0"></div>

                <div class="hidden sm:flex items-center gap-2.5 min-w-0">
                    <span class="text-xs sm:text-sm font-extrabold tracking-tight text-slate-800 dark:text-white truncate">
                        Self-Order Kiosk
                    </span>
                    <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-300 border border-emerald-500/20 shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Siap Melayani
                    </span>
                </div>
            </div>

            <!-- Right: Uniform Height Controls (h-9) matching panel surfaces -->
            <div class="flex items-center gap-2 shrink-0">
                <div class="hidden md:inline-flex items-center gap-1.5 h-9 px-3 rounded-xl text-xs font-semibold bg-slate-50 dark:bg-white/[0.05] border border-slate-200/80 dark:border-white/[0.08] text-slate-700 dark:text-slate-200">
                    <i class="bi bi-clock text-accent text-[11px]"></i>
                    <span x-text="clockText"></span>
                </div>

                <div class="hidden md:block h-5 w-px bg-slate-200 dark:bg-white/10 mx-0.5"></div>

                <button type="button" @click="toggleTheme()"
                    :title="dark ? 'Aktifkan tema terang' : 'Aktifkan tema gelap'"
                    :aria-label="dark ? 'Light mode' : 'Dark mode'"
                    class="w-9 h-9 rounded-xl border border-slate-200/80 dark:border-white/[0.08] bg-slate-50 dark:bg-white/[0.05] hover:border-accent dark:hover:border-accent flex items-center justify-center text-slate-700 dark:text-white transition cursor-pointer">
                    <svg x-show="!dark" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                    </svg>
                    <svg x-show="dark" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                    </svg>
                </button>

                <button type="button" @click="reloadPage()" :disabled="refreshingData"
                    title="Segarkan Data Produk, Harga &amp; Sales (Tetap Mode Layar Penuh)"
                    aria-label="Segarkan Data POS"
                    class="relative w-9 h-9 rounded-xl border border-slate-200/80 dark:border-white/[0.08] bg-slate-50 dark:bg-white/[0.05] hover:border-accent dark:hover:border-accent flex items-center justify-center text-slate-700 dark:text-white transition cursor-pointer disabled:opacity-60">
                    <i class="bi text-sm"
                        :class="refreshSuccessFlash ? 'bi-check-lg text-emerald-500' : (refreshingData ? 'bi-arrow-clockwise animate-spin text-accent' : 'bi-arrow-clockwise')"></i>
                </button>

                <button type="button" x-show="canInstallPwa && !isStandalonePwa" x-cloak @click="installPwa()"
                    title="Install Aplikasi POS"
                    class="inline-flex items-center gap-1.5 px-3 h-9 rounded-xl border border-accent/35 bg-accent/15 hover:bg-accent/25 text-accent dark:text-[#e6c970] text-xs font-bold transition cursor-pointer">
                    <i class="bi bi-download text-xs"></i>
                    <span class="hidden sm:inline">Install App</span>
                </button>

                <button type="button" @click="toggleFullscreen()"
                    title="Layar Penuh (Kiosk)"
                    class="hidden sm:flex w-9 h-9 rounded-xl border border-slate-200/80 dark:border-white/[0.08] bg-slate-50 dark:bg-white/[0.05] hover:border-accent dark:hover:border-accent items-center justify-center text-slate-700 dark:text-white transition cursor-pointer">
                    <i class="bi bi-arrows-fullscreen text-xs"></i>
                </button>

                <button type="button" @click="resetOrder()"
                    class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-xl border border-red-500/25 bg-red-500/10 hover:bg-red-500/20 text-red-600 dark:text-red-300 text-xs font-bold transition cursor-pointer">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    <span class="hidden sm:inline">Pesanan Baru</span>
                </button>
            </div>
        </div>
    </header>

    <!-- MAIN 2-PANEL KIOSK WORKSPACE (POSPAY-INSPIRED LAYOUT) -->
    <main class="pos-kiosk-main no-print max-w-[1600px] mx-auto px-4 sm:px-6 py-4 sm:py-5 pb-24 lg:pb-5 lg:h-[calc(100dvh-4.125rem)] lg:overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5 lg:h-full">

            <!-- LEFT / CENTER PANEL: KATEGORI TOOLBAR + 4-COLUMN PRODUCT GRID -->
            <section class="lg:col-span-8 xl:col-span-9 flex flex-col bg-white/95 dark:bg-[#16294d]/85 rounded-2xl border border-slate-200/80 dark:border-white/[0.08] p-4 sm:p-5 lg:h-full lg:overflow-hidden transition-colors duration-200">
                <!-- Header + Search + Single-Row Category Pills Toolbar -->
                <div class="flex flex-col gap-3 pb-3.5 border-b border-slate-200/70 dark:border-white/[0.08]">
                    <!-- Row 1: Active Category Summary + Search & Reset -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-4">
                        <div class="flex items-center justify-between sm:justify-start gap-2.5 min-w-0">
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white tracking-tight truncate"
                                x-text="categories.find(c => c.id === activeCategory)?.name || 'Semua Produk'"></h2>
                            <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 dark:bg-white/[0.07] text-slate-600 dark:text-slate-300 border border-slate-200/70 dark:border-white/[0.08]"
                                x-text="filteredProducts.length + ' produk'"></span>
                        </div>

                        <div class="flex items-center gap-2 w-full sm:w-auto shrink-0">
                            <button type="button" x-show="activeCategory !== 'all' || searchQuery.length > 0"
                                @click="activeCategory = 'all'; searchQuery = ''"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] hover:border-accent text-xs font-bold text-slate-600 dark:text-slate-200 transition cursor-pointer shrink-0">
                                <i class="bi bi-arrow-clockwise"></i>
                                <span>Reset</span>
                            </button>

                            <div class="relative flex-1 sm:w-64 md:w-72">
                                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                <input type="text" x-model="searchQuery" autocomplete="off"
                                    placeholder="Cari produk cetak..."
                                    class="w-full pl-9 pr-8 py-2 rounded-xl text-xs sm:text-sm bg-slate-50/90 focus:bg-white dark:bg-white/[0.04] dark:focus:bg-white/[0.07] border border-slate-200/80 dark:border-white/[0.08] text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-400/80 focus:outline-none focus:border-accent transition-colors duration-200">
                                <button type="button" x-show="searchQuery.length > 0" @click="searchQuery = ''"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-slate-200 dark:bg-white/10 text-slate-600 dark:text-white text-[10px] flex items-center justify-center cursor-pointer">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Clean Single-Row Category Pills (Swipeable on small screens, hidden scrollbar) -->
                    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
                        <template x-for="cat in categories" :key="cat.id">
                            <button type="button" @click="activeCategory = cat.id"
                                class="shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border text-[11.5px] transition-all duration-150 cursor-pointer whitespace-nowrap"
                                :class="activeCategory === cat.id
                                    ? 'bg-slate-900 dark:bg-accent text-white border-slate-900 dark:border-accent font-bold shadow-sm'
                                    : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200/80 dark:border-white/[0.08] text-slate-700 dark:text-slate-200 hover:border-accent/60 font-semibold'">
                                <i class="bi text-[11px]" :class="cat.icon"></i>
                                <span x-text="cat.name"></span>
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold"
                                    :class="activeCategory === cat.id ? 'bg-white/20 text-white' : 'bg-slate-200/80 dark:bg-white/10 text-slate-600 dark:text-slate-300'"
                                    x-text="getCategoryCount(cat.id)"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="mt-3.5 pt-0.5 flex-1 overflow-y-auto pos-scroll pr-2 sm:pr-2.5">
                    <div x-show="filteredProducts.length === 0" class="h-full min-h-[260px] flex flex-col items-center justify-center text-center p-6">
                        <span class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-white/5 text-slate-400 flex items-center justify-center text-2xl mb-3">
                            <i class="bi bi-inbox"></i>
                        </span>
                        <p class="text-sm font-bold text-slate-700 dark:text-white">Produk tidak ditemukan</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Coba kata kunci lain atau pilih kategori Semua Produk.</p>
                    </div>

                    <div x-show="filteredProducts.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3.5 sm:gap-4 pb-2">
                        <template x-for="prod in filteredProducts" :key="prod.id">
                            <div role="button" tabindex="0"
                                @click="openProductModal(prod)"
                                @keydown.enter.prevent="openProductModal(prod)"
                                @mouseenter="hoveredId = prod.id"
                                @mouseleave="if (hoveredId === prod.id) hoveredId = null"
                                x-data="{ loaded: false }"
                                class="pos-card group flex flex-col h-full text-left rounded-2xl overflow-hidden border border-slate-200/80 dark:border-white/[0.08] bg-white dark:bg-[#0f1d38]/85 hover:border-accent/70 dark:hover:border-accent/70 hover:-translate-y-0.5 pos-card-shadow transition-[border-color,box-shadow,transform] duration-200 ease-out cursor-pointer">

                                <!-- IMAGE AREA (GPU-composited smooth slide track) -->
                                <div class="relative w-full h-40 overflow-hidden bg-slate-100 dark:bg-[#0b162c]/90 shrink-0">
                                    <template x-if="prod.images && prod.images.length > 0">
                                        <div class="relative w-full h-full overflow-hidden">
                                            <div x-show="!loaded" class="absolute inset-0 bg-slate-200/80 dark:bg-white/5 pos-skeleton-wave z-[1]"></div>
                                            <div class="flex w-full h-full transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                                :style="'transform: translate3d(-' + (getSlideIndex(prod) * 100) + '%, 0, 0)'">
                                                <template x-for="(imgUrl, imgIdx) in prod.images" :key="'slide-' + prod.id + '-' + imgIdx">
                                                    <img :src="imgUrl" :alt="prod.name" loading="lazy" decoding="async"
                                                        x-on:load="if (imgIdx === 0 && $el.naturalWidth > 0) loaded = true"
                                                        x-on:error="if (imgIdx === 0) loaded = true"
                                                        class="w-full h-full shrink-0 object-cover transition-opacity duration-500 group-hover:scale-[1.03]"
                                                        :class="loaded ? 'opacity-100' : 'opacity-0'">
                                                </template>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="!prod.images || prod.images.length === 0">
                                        <div class="w-full h-full flex flex-col items-center justify-center gap-2 text-slate-400">
                                            <i class="bi text-3xl text-accent/70" :class="prod.icon"></i>
                                            <span class="text-[11px] font-medium">Sample segera tersedia</span>
                                        </div>
                                    </template>

                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0b162c]/55 via-transparent to-transparent pointer-events-none z-[2]"></div>

                                    <!-- Status Pill (Top-Right, Pospay-style) -->
                                    <span class="absolute top-2.5 right-2.5 z-[3] inline-flex items-center gap-1.5 rounded-full bg-white/95 dark:bg-[#0b162c]/85 border border-slate-200/70 dark:border-white/15 px-2.5 py-0.5 text-[10px] font-bold text-slate-800 dark:text-white shadow-sm">
                                        <span class="w-1.5 h-1.5 rounded-full"
                                            :class="(prod.merch_type || prod.display_engine_type) ? 'bg-emerald-500' : 'bg-amber-400'"></span>
                                        <span x-text="(prod.merch_type || prod.display_engine_type) ? 'Hitung Instan' : 'Sample'"></span>
                                    </span>

                                    <!-- Auto-Slide Dot Indicators -->
                                    <div x-show="prod.images && prod.images.length > 1"
                                        class="absolute bottom-2 inset-x-0 z-[3] flex items-center justify-center gap-1.5 px-3">
                                        <template x-for="(imgUrl, dotIdx) in prod.images" :key="'dot-' + dotIdx">
                                            <button type="button" @click.stop="setSlideIndex(prod.id, dotIdx)"
                                                :aria-label="'Slide ' + (dotIdx + 1)"
                                                class="h-1.5 rounded-full transition-all duration-300 cursor-pointer"
                                                :class="getSlideIndex(prod) === dotIdx ? 'w-4 bg-accent' : 'w-1.5 bg-white/60 hover:bg-white'"></button>
                                        </template>
                                    </div>
                                </div>

                                <!-- CARD BODY -->
                                <div class="flex flex-1 flex-col p-3.5">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-accent truncate"
                                            x-text="prod.tag"></span>
                                        <span x-show="prod.images && prod.images.length > 1"
                                            class="text-[10px] font-semibold text-slate-400 shrink-0"
                                            x-text="(getSlideIndex(prod) + 1) + '/' + prod.images.length"></span>
                                    </div>

                                    <h3 class="text-[13px] sm:text-sm font-extrabold text-slate-900 dark:text-white group-hover:text-accent transition-colors leading-snug line-clamp-2 min-h-[2.4rem]"
                                        x-text="prod.name"></h3>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-300/75 mt-1 line-clamp-2 min-h-[2rem] flex-1"
                                        x-text="prod.desc"></p>

                                    <button type="button" tabindex="-1"
                                        class="mt-3 w-full py-2 px-3 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 transition"
                                        :class="getProductCartCount(prod.id) > 0
                                            ? 'border border-accent/50 bg-accent/10 text-accent hover:bg-accent hover:text-white'
                                            : 'bg-slate-900 dark:bg-accent text-white group-hover:opacity-90'">
                                        <i class="bi" :class="getProductCartCount(prod.id) > 0 ? 'bi-plus-circle-fill' : ((prod.merch_type || prod.display_engine_type) ? 'bi-plus-lg' : 'bi-eye')"></i>
                                        <span x-text="getProductCartCount(prod.id) > 0 ? ('Tambah Lagi (' + getProductCartCount(prod.id) + ')') : ((prod.merch_type || prod.display_engine_type) ? 'Pilih & Hitung' : 'Lihat Sample')"></span>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            <!-- RIGHT PANEL: ORDER SUMMARY / PESANAN ANDA -->
            <aside class="lg:col-span-4 xl:col-span-3 flex flex-col bg-white/95 dark:bg-[#16294d]/85 rounded-2xl border border-slate-200/80 dark:border-white/[0.08] p-4 sm:p-5 lg:h-full lg:overflow-hidden transition-colors duration-200">
                <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-slate-200/70 dark:border-white/[0.08]">
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Pesanan Anda</h2>
                        <p class="text-[11px] text-slate-500 dark:text-slate-300/75" x-text="cart.length + ' item dipilih'"></p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2 py-1 rounded-lg bg-slate-100 dark:bg-white/[0.06] border border-slate-200/70 dark:border-white/10 text-[11px] font-bold text-slate-700 dark:text-accent"
                            x-text="receiptCode"></span>
                        <button type="button" x-show="cart.length > 0" @click="resetOrder()" title="Kosongkan Pesanan"
                            class="text-[11px] font-bold text-red-500 hover:underline cursor-pointer">
                            Reset
                        </button>
                    </div>
                </div>

                <!-- Cart Items -->
                <div class="flex-1 overflow-y-auto pos-scroll py-3 space-y-2.5 min-h-[180px] pr-1">
                    <div x-show="cart.length === 0" class="h-full flex flex-col items-center justify-center text-center py-8 px-4">
                        <span class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-white/5 text-slate-400 flex items-center justify-center text-2xl mb-3">
                            <i class="bi bi-cart3"></i>
                        </span>
                        <p class="text-xs sm:text-sm font-bold text-slate-700 dark:text-white">Belum ada item pesanan</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                            Sentuh produk di panel kiri untuk memilih spesifikasi &amp; melihat estimasi harga.
                        </p>
                    </div>

                    <template x-for="(item, idx) in cart" :key="item.uid">
                        <div class="rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-white/[0.04] p-2.5 flex items-start gap-2.5">
                            <div class="w-12 h-12 rounded-lg overflow-hidden bg-slate-200/70 dark:bg-[#0b162c] border border-slate-200/60 dark:border-white/10 shrink-0 flex items-center justify-center">
                                <template x-if="item.image">
                                    <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!item.image">
                                    <i class="bi bi-box-seam text-accent text-base"></i>
                                </template>
                            </div>

                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex items-start justify-between gap-1.5">
                                    <h4 class="text-xs font-extrabold text-slate-900 dark:text-white leading-snug line-clamp-1"
                                        x-text="(idx + 1) + '. ' + item.name"></h4>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button" @click="editCartItem(item)" title="Edit spesifikasi &amp; jumlah"
                                            aria-label="Edit item"
                                            class="w-7 h-7 rounded-lg border border-slate-200/80 dark:border-white/10 bg-white/90 dark:bg-white/[0.04] text-slate-500 dark:text-slate-300 hover:border-accent/60 hover:bg-accent/15 hover:text-accent dark:hover:border-accent/60 dark:hover:bg-accent/20 dark:hover:text-accent hover:shadow-sm active:scale-95 flex items-center justify-center transition-all duration-150 cursor-pointer">
                                            <i class="bi bi-pencil-square text-xs"></i>
                                        </button>
                                        <button type="button" @click="removeCartItem(item.uid)" title="Hapus item"
                                            aria-label="Hapus item"
                                            class="w-7 h-7 rounded-lg border border-slate-200/80 dark:border-white/10 bg-white/90 dark:bg-white/[0.04] text-slate-500 dark:text-slate-300 hover:border-red-500/50 hover:bg-red-500/15 hover:text-red-600 dark:hover:border-red-400/50 dark:hover:bg-red-500/20 dark:hover:text-red-400 hover:shadow-sm active:scale-95 flex items-center justify-center transition-all duration-150 cursor-pointer">
                                            <i class="bi bi-trash3 text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                                <p class="text-[10.5px] text-slate-500 dark:text-slate-300/80 line-clamp-2 leading-snug" x-text="item.specs"></p>
                                <div class="flex items-center justify-between gap-2 pt-1">
                                    <span class="text-[11px] font-semibold text-slate-600 dark:text-slate-300" x-text="item.qty + ' ' + item.unit"></span>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" x-show="item.previewPayload"
                                            @click="openPosLayoutPreview(item.previewPayload, item.name + ' (#' + (idx + 1) + ')')"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-slate-200 dark:border-white/15 bg-white dark:bg-white/[0.06] hover:border-accent text-[10px] font-bold text-slate-700 dark:text-white transition cursor-pointer">
                                            <i class="bi" :class="item.previewPayload?.kind === 'calendar' ? 'bi-calendar3' : 'bi-grid-1x2'"></i>
                                            <span x-text="item.previewPayload?.kind === 'calendar' ? 'Mockup' : 'Layout'"></span>
                                        </button>
                                        <strong class="text-xs font-extrabold text-slate-900 dark:text-white whitespace-nowrap" x-text="formatRp(item.subtotal)"></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Cart Footer -->
                <div class="pt-3 border-t border-slate-200 dark:border-white/10 space-y-2.5">
                    <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-300">
                        <span>Total Item</span>
                        <span class="font-bold text-slate-700 dark:text-slate-200" x-text="cart.length + ' item (' + cartTotalQty + ' qty)'"></span>
                    </div>
                    <div class="flex items-baseline justify-between gap-2 pb-1 border-b border-dashed border-slate-200 dark:border-white/10">
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Total Estimasi</span>
                        <span class="text-xl font-extrabold text-accent" x-text="formatRp(cartTotal)"></span>
                    </div>

                    <button type="button" :disabled="cart.length === 0" @click="showReceiptModal = true"
                        class="w-full py-3.5 px-4 rounded-xl bg-slate-900 dark:bg-accent hover:opacity-95 disabled:opacity-45 disabled:cursor-not-allowed text-white text-sm font-extrabold flex items-center justify-center gap-2 shadow-lg shadow-slate-900/10 dark:shadow-accent/20 transition cursor-pointer">
                        <i class="bi bi-receipt-cutoff"></i>
                        <span>Selesai &amp; Lihat Struk</span>
                    </button>
                </div>
            </aside>

        </div>
    </main>

    <!-- MOBILE STICKY CART BAR (< lg) -->
    <div x-show="cart.length > 0" x-cloak
        class="no-print lg:hidden fixed bottom-0 inset-x-0 z-30 border-t border-slate-200 dark:border-white/10 bg-white/95 dark:bg-[#0f1d38]/95 backdrop-blur-md px-4 py-3 flex items-center justify-between gap-3 shadow-2xl">
        <div class="min-w-0">
            <span class="block text-[11px] font-semibold text-slate-500 dark:text-slate-300" x-text="cart.length + ' item dipilih'"></span>
            <strong class="block text-base font-extrabold text-accent truncate" x-text="formatRp(cartTotal)"></strong>
        </div>
        <button type="button" @click="showReceiptModal = true"
            class="px-4 py-2.5 rounded-xl bg-slate-900 dark:bg-accent text-white text-xs font-extrabold flex items-center gap-1.5 shrink-0 cursor-pointer">
            <i class="bi bi-receipt-cutoff"></i>
            <span>Lihat Struk</span>
        </button>
    </div>

    <!-- MODAL: KONFIGURATOR MERCHANDISE REAL-TIME & MULTI-ITEM -->
    <div x-show="selectedProduct !== null" x-cloak
        class="no-print fixed inset-0 z-50 bg-black/65 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
        @click.self="closeProductModal()">
        <div class="w-full max-w-2xl max-h-[92vh] flex flex-col rounded-2xl border border-slate-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-2xl overflow-hidden">
            <!-- Modal Header -->
            <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-slate-200 dark:border-white/10 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div x-show="selectedProduct?.images && selectedProduct.images.length > 0"
                        class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 dark:border-white/10 shrink-0 bg-slate-100 dark:bg-[#0b162c]">
                        <img :src="selectedProduct?.images?.[0]" :alt="selectedProduct?.name" class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-accent" x-text="selectedProduct?.tag"></span>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white truncate" x-text="selectedProduct?.name"></h3>
                    </div>
                </div>
                <button type="button" @click="closeProductModal()"
                    class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-white flex items-center justify-center hover:bg-red-500 hover:text-white transition cursor-pointer shrink-0">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-5 overflow-y-auto pos-scroll space-y-5 flex-1">
                <!-- SAMPLE GALERI SLIDER + TOMBOL ZOOM (TANPA TOMBOL UNDUH) -->
                <template x-if="selectedProduct?.images && selectedProduct.images.length > 0">
                    <div class="space-y-2.5">
                        <div class="relative w-full h-52 sm:h-56 rounded-2xl overflow-hidden border border-slate-200/80 dark:border-white/10 bg-slate-100 dark:bg-[#0b162c]">
                            <img :src="selectedProduct.images[modalSlide] || selectedProduct.images[0]"
                                :alt="selectedProduct.name"
                                class="w-full h-full object-cover transition-all duration-300">

                            <div class="absolute inset-0 bg-gradient-to-t from-[#0b162c]/55 via-transparent to-[#0b162c]/15 pointer-events-none"></div>

                            <!-- Zoom Button Only (No Download) -->
                            <button type="button" @click="openZoomModal(modalSlide)"
                                title="Perbesar Gambar Sample"
                                class="absolute top-3 right-3 z-10 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-white/25 bg-[#0b162c]/65 hover:bg-accent text-white text-xs font-bold backdrop-blur-sm transition cursor-pointer">
                                <i class="bi bi-zoom-in"></i>
                                <span>Zoom</span>
                            </button>

                            <!-- Prev / Next Slider Controls -->
                            <template x-if="selectedProduct.images.length > 1">
                                <div>
                                    <button type="button"
                                        @click="modalSlide = (modalSlide - 1 + selectedProduct.images.length) % selectedProduct.images.length"
                                        aria-label="Sample sebelumnya"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full border border-white/25 bg-[#0b162c]/60 hover:bg-accent text-white flex items-center justify-center transition cursor-pointer">
                                        <i class="bi bi-chevron-left text-sm"></i>
                                    </button>
                                    <button type="button"
                                        @click="modalSlide = (modalSlide + 1) % selectedProduct.images.length"
                                        aria-label="Sample berikutnya"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full border border-white/25 bg-[#0b162c]/60 hover:bg-accent text-white flex items-center justify-center transition cursor-pointer">
                                        <i class="bi bi-chevron-right text-sm"></i>
                                    </button>
                                </div>
                            </template>

                            <!-- Slide Counter + Dots -->
                            <div class="absolute bottom-3 inset-x-3 z-10 flex items-center justify-between gap-2 pointer-events-none">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#0b162c]/65 border border-white/15 text-[10px] font-bold text-white"
                                    x-text="'Sample ' + (modalSlide + 1) + ' / ' + selectedProduct.images.length"></span>
                                <div x-show="selectedProduct.images.length > 1" class="flex items-center gap-1.5 pointer-events-auto">
                                    <template x-for="(imgUrl, dIdx) in selectedProduct.images" :key="'mdot-' + dIdx">
                                        <button type="button" @click="modalSlide = dIdx"
                                            class="h-1.5 rounded-full transition-all duration-200 cursor-pointer"
                                            :class="modalSlide === dIdx ? 'w-5 bg-accent' : 'w-1.5 bg-white/55 hover:bg-white'"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Thumbnail Strip (when >1 image) -->
                        <div x-show="selectedProduct.images.length > 1" class="flex items-center gap-2 overflow-x-auto pos-scroll pb-0.5">
                            <template x-for="(imgUrl, tIdx) in selectedProduct.images" :key="'thumb-' + tIdx">
                                <button type="button" @click="modalSlide = tIdx"
                                    class="w-14 h-11 rounded-xl overflow-hidden border-2 shrink-0 transition cursor-pointer"
                                    :class="modalSlide === tIdx ? 'border-accent ring-2 ring-accent/25' : 'border-slate-200/70 dark:border-white/10 opacity-70 hover:opacity-100'">
                                    <img :src="imgUrl" :alt="selectedProduct.name" class="w-full h-full object-cover">
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- NON-SUPPORTED NOTICE (CUSTOM A3+ / LARGE FORMAT) -->
                <template x-if="selectedProduct && !selectedProduct.merch_type && !selectedProduct.display_engine_type">
                    <div class="space-y-4">
                        <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-4 text-xs text-amber-800 dark:text-amber-200 flex items-start gap-2.5 leading-relaxed">
                            <i class="bi bi-info-circle-fill text-amber-500 shrink-0 mt-0.5 text-sm"></i>
                            <span>Kalkulator POS sentuh untuk produk ukuran custom ini sedang disiapkan pada tahap berikutnya. Saat ini estimasi POS aktif penuh untuk seluruh <strong>Merchandise, Identitas Korporat, Buku Nota, &amp; Display Promosi</strong>.</span>
                        </div>
                        <div class="flex justify-end gap-2">
                            <a :href="selectedProduct?.detail_url" target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-accent text-white text-xs font-bold hover:brightness-110 transition">
                                <span>Buka Estimator Katalog Web</span>
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </template>

                <!-- DISPLAY A: BROSUR & FLYER -->
                <template x-if="selectedProduct?.display_engine_type === 'brochure'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">1. Pilih Ukuran Brosur</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <template x-for="bp in displayMaster.brochureProducts" :key="bp.id">
                                    <button type="button" @click="displayForm.brochureProductId = bp.id; scheduleDisplayCalc()"
                                        class="p-3 rounded-xl border text-left transition cursor-pointer"
                                        :class="Number(displayForm.brochureProductId) === Number(bp.id) ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                        <span class="block text-sm font-bold" x-text="bp.product_name"></span>
                                        <span class="block text-[11px] opacity-75" x-text="(bp.width_cm || '') + ' × ' + (bp.length_cm || '') + ' cm'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">2. Pilih Bahan Kertas</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <template x-for="bm in displayMaster.brochureMaterials" :key="bm.id">
                                    <button type="button" @click="displayForm.brochureMaterialId = bm.id; scheduleDisplayCalc()"
                                        class="p-2.5 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                        :class="Number(displayForm.brochureMaterialId) === Number(bm.id) ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'"
                                        x-text="bm.material_name"></button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">3. Sisi Cetak &amp; Jumlah</label>
                            <div class="grid grid-cols-2 gap-2.5 mb-3">
                                <button type="button" @click="displayForm.brochureSides = 1; scheduleDisplayCalc()"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                    :class="displayForm.brochureSides === 1 ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    1 Sisi (1 Muka)
                                </button>
                                <button type="button" @click="displayForm.brochureSides = 2; scheduleDisplayCalc()"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                    :class="displayForm.brochureSides === 2 ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    2 Sisi (Bolak-Balik)
                                </button>
                            </div>

                            <div class="flex flex-wrap gap-2 mb-3">
                                <template x-for="preset in brochurePresets" :key="preset.label">
                                    <button type="button" @click="setBrochurePreset(preset)"
                                        class="px-3 py-2 rounded-xl border text-xs font-bold transition cursor-pointer"
                                        :class="displayForm.brochureQtyType === preset.type && Number(displayForm.brochureQty) === preset.qty ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200'"
                                        x-text="preset.label"></button>
                                </template>
                            </div>

                            <div class="flex items-center gap-3">
                                <button type="button" @click="displayForm.brochureQty = Math.max(1, (parseInt(displayForm.brochureQty) || 1) - 1); scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">
                                    −
                                </button>
                                <input type="number" min="1" step="1" x-model.number="displayForm.brochureQty" autocomplete="off"
                                    @input="if (!displayForm.brochureQty || displayForm.brochureQty < 1) displayForm.brochureQty = 1; scheduleDisplayCalc()"
                                    class="w-24 h-11 text-center text-base font-extrabold rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white focus:outline-none focus:border-accent">
                                <button type="button" @click="displayForm.brochureQty = (parseInt(displayForm.brochureQty) || 1) + 1; scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">
                                    +
                                </button>
                                <span class="text-xs font-semibold text-slate-600 dark:text-slate-300"
                                    x-text="displayForm.brochureQtyType === 'rims' ? 'Rim (' + (displayForm.brochureQty * 500).toLocaleString('id-ID') + ' lbr)' : 'Lembar'"></span>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- DISPLAY B: KALENDER DINDING & MEJA -->
                <template x-if="selectedProduct?.display_engine_type === 'calendar'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">1. Tipe Kalender <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="setCalendarType('dinding')"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="displayForm.calendarType === 'dinding' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    <span class="block text-sm font-bold">Kalender Dinding</span>
                                    <span class="block text-[11px] opacity-75">Cetak lembaran gantung, jepit klem seng / spiral hanger</span>
                                </button>
                                <button type="button" @click="setCalendarType('meja')"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="displayForm.calendarType === 'meja' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    <span class="block text-sm font-bold">Kalender Meja</span>
                                    <span class="block text-[11px] opacity-75">Dudukan karton boot kokoh, jilid spiral kawat elegan</span>
                                </button>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">2. Pilih Ukuran &amp; Model <span class="text-red-500">*</span></label>
                                <span class="text-[11px] font-medium text-slate-400" x-text="filteredCalendarProducts.length + ' pilihan ukuran'"></span>
                            </div>
                            <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.03] p-3 space-y-2.5">
                                <div class="flex items-center justify-end pb-2 border-b border-slate-200/80 dark:border-white/10">
                                    <div class="relative w-full sm:w-56">
                                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 pointer-events-none"></i>
                                        <input type="text" x-model="displayForm.calendarSizeSearch" autocomplete="off" placeholder="Cari ukuran kalender..."
                                            class="w-full h-8 pl-8 pr-3 rounded-xl text-xs bg-white dark:bg-[#0f1d38] border border-slate-200 dark:border-white/15 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-accent transition">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-52 overflow-y-auto pr-1">
                                    <template x-for="cp in filteredCalendarProductsSearched" :key="cp.id">
                                        <button type="button" @click="displayForm.calendarProductId = cp.id; scheduleDisplayCalc()"
                                            class="p-2.5 rounded-xl border text-left transition cursor-pointer"
                                            :class="Number(displayForm.calendarProductId) === Number(cp.id) ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-white dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                            <span class="block text-xs font-bold" x-text="cp.product_name || cp.name"></span>
                                            <span class="block text-[11px] opacity-75" x-show="cp.size_label"
                                                x-text="cp.size_label + ' · ' + (displayForm.calendarType === 'meja' ? 'Duduk di Meja' : 'Gantung Dinding')"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">3. Bahan Kertas <span class="text-red-500">*</span></label>
                                    <span class="text-[11px] font-medium text-slate-400" x-text="(displayMaster.calendarMaterials || []).length + ' bahan'"></span>
                                </div>
                                <div class="rounded-2xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.03] p-2.5 space-y-1.5 max-h-56 overflow-y-auto pr-1">
                                    <template x-for="cm in displayMaster.calendarMaterials" :key="cm.id">
                                        <button type="button" @click="displayForm.calendarMaterialId = cm.id; scheduleDisplayCalc()"
                                            class="w-full p-2.5 rounded-xl border text-left transition cursor-pointer"
                                            :class="Number(displayForm.calendarMaterialId) === Number(cm.id) ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                            <span class="block text-xs font-bold" x-text="cm.material_name || cm.name"></span>
                                            <span class="block text-[10px] opacity-70" x-text="getCalMaterialHint(cm.material_name || cm.name)"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                            <div class="space-y-3.5">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">4. Jumlah Lembar Isi <span class="text-red-500">*</span></label>
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <template x-for="lc in visibleCalendarLeafOptions" :key="lc.val">
                                            <button type="button" @click="displayForm.calendarLeaf = lc.val; scheduleDisplayCalc()"
                                                class="px-2.5 py-2 rounded-xl border text-left transition cursor-pointer"
                                                :class="Number(displayForm.calendarLeaf) === lc.val ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200 hover:border-accent/50'">
                                                <span class="block text-xs font-bold" x-text="lc.val + ' Lembar'"></span>
                                                <span class="block text-[10px] opacity-75" x-text="lc.desc"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">5. Lapisan Laminasi <span class="font-normal opacity-75">(Opsional)</span></label>
                                    <div class="grid grid-cols-3 gap-1.5">
                                        <template x-for="lam in [{id:'none', label:'Tanpa'}, {id:'doff', label:'Doff'}, {id:'glossy', label:'Glossy'}]" :key="lam.id">
                                            <button type="button" @click="displayForm.calendarLam = lam.id; scheduleDisplayCalc()"
                                                class="py-2 rounded-xl border text-xs font-bold transition cursor-pointer"
                                                :class="displayForm.calendarLam === lam.id ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200 hover:border-accent/50'"
                                                x-text="lam.label"></button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Pilihan Finishing Kalender Dinding -->
                        <div x-show="displayForm.calendarType === 'dinding'">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">6. Pilihan Finishing Kalender Dinding <span class="text-red-500">*</span></label>
                                <span class="text-[11px] font-semibold text-accent" x-text="'Aktif: ' + resolvedCalendarFinishingLabel"></span>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <template x-for="fin in [
                                    {id: 'auto', title: 'Otomatis', desc: '1 lbr: Mata Itik · 2–7 lbr: Klem Seng · 12–13 lbr: Spiral'},
                                    {id: 'jepit_kaleng', title: 'Jepit Kaleng (Klem)', desc: 'Klem seng kaleng rapi & kuat'},
                                    {id: 'spiral_hanger', title: 'Spiral Hanger', desc: 'Jilid spiral kawat + gantungan'},
                                    {id: 'mata_itik', title: 'Mata Itik', desc: 'Ring mata ayam logam (cocok 1 lbr)'}
                                ]" :key="fin.id">
                                    <button type="button" @click="displayForm.calendarFinishing = fin.id; scheduleDisplayCalc()"
                                        class="p-2.5 rounded-xl border text-left transition cursor-pointer"
                                        :class="displayForm.calendarFinishing === fin.id ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                        <span class="block text-xs font-bold" x-text="fin.title"></span>
                                        <span class="block text-[10px] opacity-75 leading-snug mt-0.5" x-text="fin.desc"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- 6/7. Dudukan Kalender Meja -->
                        <div x-show="displayForm.calendarType === 'meja'">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">6. Dudukan / Penopang Kalender Meja <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <button type="button" @click="displayForm.calendarSupportType = 'printing_fc'; scheduleDisplayCalc()"
                                    class="p-2.5 rounded-xl border text-left transition cursor-pointer"
                                    :class="displayForm.calendarSupportType === 'printing_fc' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    <span class="block text-xs font-bold">Art Paper Printing Full Color</span>
                                    <span class="block text-[10px] opacity-75 mt-0.5">Karton boot dilapisi Art Paper cetak custom brand</span>
                                </button>
                                <button type="button" @click="displayForm.calendarSupportType = 'hardcover_polos'; scheduleDisplayCalc()"
                                    class="p-2.5 rounded-xl border text-left transition cursor-pointer"
                                    :class="displayForm.calendarSupportType === 'hardcover_polos' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    <span class="block text-xs font-bold">Hardcover Linen Hitam Polos</span>
                                    <span class="block text-[10px] opacity-75 mt-0.5">Karton boot kokoh dilapisi kain linen hitam elegan</span>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">7. Jumlah Pesanan (pcs)</label>
                            <div class="flex flex-wrap gap-2 mb-2.5">
                                <template x-for="cq in [10, 50, 100, 250, 500]" :key="cq">
                                    <button type="button" @click="displayForm.qty = cq; scheduleDisplayCalc()"
                                        class="px-3 py-1.5 rounded-xl border text-xs font-bold transition cursor-pointer"
                                        :class="Number(displayForm.qty) === cq ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200'"
                                        x-text="cq + ' pcs'"></button>
                                </template>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="displayForm.qty = Math.max(1, (parseInt(displayForm.qty) || 1) - 1); scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">−</button>
                                <input type="number" min="1" step="1" x-model.number="displayForm.qty" autocomplete="off"
                                    @input="if (!displayForm.qty || displayForm.qty < 1) displayForm.qty = 1; scheduleDisplayCalc()"
                                    class="w-24 h-11 text-center text-base font-extrabold rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white focus:outline-none focus:border-accent">
                                <button type="button" @click="displayForm.qty = (parseInt(displayForm.qty) || 1) + 1; scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">+</button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- DISPLAY C: LARGE FORMAT DISPLAY (X-BANNER, ROLL UP, DLL) -->
                <template x-if="selectedProduct?.display_engine_type === 'display_lf'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">1. Pilih Paket / Material Display</label>
                            <div x-show="displayForm.lfMaterialsLoading" class="text-xs text-slate-500 dark:text-slate-300 py-2">Memuat opsi material...</div>
                            <div x-show="!displayForm.lfMaterialsLoading && displayForm.lfMaterials.length === 0" class="text-xs text-red-500 py-2">Material belum tersedia untuk produk ini.</div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <template x-for="mat in displayForm.lfMaterials" :key="mat.id + '-' + (mat.configuration_id || '')">
                                    <button type="button" @click="selectDisplayLfMaterial(mat)"
                                        class="p-3 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                        :class="Number(displayForm.lfMaterialId) === Number(mat.id) && String(displayForm.lfConfigId || '') === String(mat.configuration_id || '') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'"
                                        x-text="mat.material_name || mat.name"></button>
                                </template>
                            </div>
                        </div>

                        <div x-show="displayForm.lfLaminations.length > 0">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">2. Pilih Laminasi (Opsional)</label>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" @click="selectDisplayLfLamination('none')"
                                    class="px-3 py-2 rounded-xl border text-xs font-bold transition cursor-pointer"
                                    :class="displayForm.lfLaminationId === 'none' ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    Tanpa Laminasi
                                </button>
                                <template x-for="lam in displayForm.lfLaminations" :key="lam.id">
                                    <button type="button" @click="selectDisplayLfLamination(lam.id)"
                                        class="px-3 py-2 rounded-xl border text-xs font-bold transition cursor-pointer"
                                        :class="String(displayForm.lfLaminationId) === String(lam.id) ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'"
                                        x-text="lam.lamination_name || lam.name"></button>
                                </template>
                            </div>
                            <div x-show="displayForm.lfLaminationId !== 'none' && displayForm.lfLamSizes.length > 0" class="mt-2.5 flex flex-wrap gap-2">
                                <template x-for="ls in displayForm.lfLamSizes" :key="ls.id">
                                    <button type="button" @click="displayForm.lfLamSizeId = ls.id; scheduleDisplayCalc()"
                                        class="px-2.5 py-1.5 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                                        :class="String(displayForm.lfLamSizeId) === String(ls.id) ? 'bg-accent/20 border-accent text-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'"
                                        x-text="ls.name || (ls.width + ' cm')"></button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">3. Jumlah Pesanan</label>
                            <div class="flex flex-wrap gap-2 mb-2.5">
                                <template x-for="dq in [1, 2, 5, 10]" :key="dq">
                                    <button type="button" @click="displayForm.qty = dq; scheduleDisplayCalc()"
                                        class="px-3 py-1.5 rounded-xl border text-xs font-bold transition cursor-pointer"
                                        :class="Number(displayForm.qty) === dq ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200'"
                                        x-text="dq + ' pcs'"></button>
                                </template>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="displayForm.qty = Math.max(1, (parseInt(displayForm.qty) || 1) - 1); scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">−</button>
                                <input type="number" min="1" step="1" x-model.number="displayForm.qty" autocomplete="off"
                                    @input="if (!displayForm.qty || displayForm.qty < 1) displayForm.qty = 1; scheduleDisplayCalc()"
                                    class="w-24 h-11 text-center text-base font-extrabold rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white focus:outline-none focus:border-accent">
                                <button type="button" @click="displayForm.qty = (parseInt(displayForm.qty) || 1) + 1; scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">+</button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- DISPLAY D: A3+ DISPLAY (KARTU NAMA / BOX) -->
                <template x-if="selectedProduct?.display_engine_type === 'display_a3'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">1. Pilih Material / Varian</label>
                            <div x-show="displayForm.a3MaterialsLoading" class="text-xs text-slate-500 dark:text-slate-300 py-2">Memuat opsi material...</div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <template x-for="mat in displayForm.a3Materials" :key="mat.id">
                                    <button type="button" @click="displayForm.a3MaterialId = mat.id; scheduleDisplayCalc()"
                                        class="p-3 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                        :class="Number(displayForm.a3MaterialId) === Number(mat.id) ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'"
                                        x-text="mat.material_name || mat.name"></button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">2. Sisi Cetak</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="displayForm.a3PrintSide = '1'; scheduleDisplayCalc()"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                    :class="displayForm.a3PrintSide === '1' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    1 Sisi (Muka Saja)
                                </button>
                                <button type="button" @click="displayForm.a3PrintSide = '2'; scheduleDisplayCalc()"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                    :class="displayForm.a3PrintSide === '2' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    2 Sisi (Bolak-Balik)
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">
                                3. Jumlah Paket (<span x-text="selectedProduct?.package_unit || 'Box'"></span>)
                            </label>
                            <div class="flex flex-wrap gap-2 mb-2.5">
                                <template x-for="aq in [1, 2, 5, 10]" :key="aq">
                                    <button type="button" @click="displayForm.qty = aq; scheduleDisplayCalc()"
                                        class="px-3 py-1.5 rounded-xl border text-xs font-bold transition cursor-pointer"
                                        :class="Number(displayForm.qty) === aq ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200'"
                                        x-text="aq + ' ' + (selectedProduct?.package_unit || 'Box')"></button>
                                </template>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="displayForm.qty = Math.max(1, (parseInt(displayForm.qty) || 1) - 1); scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">−</button>
                                <input type="number" min="1" step="1" x-model.number="displayForm.qty" autocomplete="off"
                                    @input="if (!displayForm.qty || displayForm.qty < 1) displayForm.qty = 1; scheduleDisplayCalc()"
                                    class="w-24 h-11 text-center text-base font-extrabold rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white focus:outline-none focus:border-accent">
                                <button type="button" @click="displayForm.qty = (parseInt(displayForm.qty) || 1) + 1; scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">+</button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- DISPLAY E: DIGITAL PRINT A3+ (CETAK LEMBARAN / MULTI-UKURAN) -->
                <template x-if="selectedProduct?.display_engine_type === 'a3plus_sheet'">
                    <div class="space-y-4">
                        <!-- 1. Mode Produksi -->
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">1. Mode Produksi <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="displayForm.a3SheetMode = 'layout'; scheduleDisplayCalc()"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="displayForm.a3SheetMode === 'layout' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    <span class="block text-xs sm:text-sm font-bold">Hitung Layout</span>
                                    <span class="block text-[10px] opacity-75">Otomatis muat per lembar A3+</span>
                                </button>
                                <button type="button" @click="displayForm.a3SheetMode = 'direct'; scheduleDisplayCalc()"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="displayForm.a3SheetMode === 'direct' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    <span class="block text-xs sm:text-sm font-bold">Cetak Langsung</span>
                                    <span class="block text-[10px] opacity-75">Direct Sheet (32.5 × 48.5 cm)</span>
                                </button>
                            </div>
                        </div>

                        <!-- 2. Sisi Cetak (hidden untuk kategori Stiker) -->
                        <div x-show="!selectedProduct?.is_sticker">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">2. Sisi Cetak <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="displayForm.a3SheetPrintSide = '1'; scheduleDisplayCalc()"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                    :class="displayForm.a3SheetPrintSide === '1' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    1 Sisi
                                </button>
                                <button type="button" @click="displayForm.a3SheetPrintSide = '2'; scheduleDisplayCalc()"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                    :class="displayForm.a3SheetPrintSide === '2' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    2 Sisi (Bolak-Balik)
                                </button>
                            </div>
                        </div>

                        <!-- 3. Material Kertas / Stiker -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">
                                    <span x-text="selectedProduct?.is_sticker ? '2. Material Stiker' : '3. Material Kertas'"></span> <span class="text-red-500">*</span>
                                </label>
                                <span x-show="!displayForm.a3SheetLoading && displayForm.a3SheetMaterials.length > 0"
                                    class="text-[11px] font-medium text-slate-400"
                                    x-text="displayForm.a3SheetMaterials.length + ' pilihan bahan'"></span>
                            </div>
                            <div x-show="displayForm.a3SheetLoading" class="text-xs text-slate-500 dark:text-slate-300 py-2">Memuat opsi material A3+...</div>
                            <div x-show="!displayForm.a3SheetLoading && displayForm.a3SheetMaterials.length === 0" class="text-xs text-red-500 py-2">Material belum tersedia untuk kategori ini.</div>
                            <div x-show="!displayForm.a3SheetLoading && displayForm.a3SheetMaterials.length > 0"
                                class="rounded-2xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.03] p-3 space-y-2.5">
                                <div x-show="displayForm.a3SheetCategories.length > 1 || displayForm.a3SheetMaterials.length > 5"
                                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-2 border-b border-slate-200/80 dark:border-white/10">
                                    <div x-show="displayForm.a3SheetCategories.length > 1" class="flex flex-wrap items-center gap-1.5">
                                        <template x-for="cat in displayForm.a3SheetCategories" :key="'pos-a3cat-' + cat.id">
                                            <button type="button"
                                                @click="displayForm.a3SheetCategoryFilter = String(cat.id)"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-[11px] font-bold border transition cursor-pointer"
                                                :class="String(displayForm.a3SheetCategoryFilter) === String(cat.id) ? 'bg-slate-900 dark:bg-accent text-white border-slate-900 dark:border-accent shadow-sm' : 'bg-white dark:bg-white/[0.06] text-slate-700 dark:text-slate-200 border-slate-200 dark:border-white/15 hover:border-accent'">
                                                <span x-text="cat.name"></span>
                                                <span class="px-1.5 py-0.5 rounded-md text-[10px]"
                                                    :class="String(displayForm.a3SheetCategoryFilter) === String(cat.id) ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-white/10 text-slate-500 dark:text-slate-300'"
                                                    x-text="cat.count"></span>
                                            </button>
                                        </template>
                                        <button type="button"
                                            @click="displayForm.a3SheetCategoryFilter = 'all'"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl text-[11px] font-bold border transition cursor-pointer"
                                            :class="displayForm.a3SheetCategoryFilter === 'all' ? 'bg-slate-900 dark:bg-accent text-white border-slate-900 dark:border-accent shadow-sm' : 'bg-white dark:bg-white/[0.06] text-slate-700 dark:text-slate-200 border-slate-200 dark:border-white/15 hover:border-accent'">
                                            <span>Semua</span>
                                            <span class="px-1.5 py-0.5 rounded-md text-[10px]"
                                                :class="displayForm.a3SheetCategoryFilter === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-white/10 text-slate-500 dark:text-slate-300'"
                                                x-text="displayForm.a3SheetMaterials.length"></span>
                                        </button>
                                    </div>
                                    <div class="relative w-full sm:w-48 shrink-0 sm:ml-auto">
                                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 pointer-events-none"></i>
                                        <input type="text" x-model="displayForm.a3SheetMaterialSearch" autocomplete="off" placeholder="Cari bahan..."
                                            class="w-full h-8 pl-8 pr-3 rounded-xl text-xs bg-white dark:bg-[#0f1d38] border border-slate-200 dark:border-white/15 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-accent transition">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto pr-1">
                                    <template x-for="mat in filteredA3SheetMaterials" :key="mat.id">
                                        <button type="button" @click="displayForm.a3SheetMaterialId = mat.id; scheduleDisplayCalc()"
                                            class="p-2.5 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                            :class="Number(displayForm.a3SheetMaterialId) === Number(mat.id) ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-white dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'"
                                            x-text="mat.name"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- 4A. Mode Layout: Multi-Ukuran -->
                        <div x-show="displayForm.a3SheetMode === 'layout'" class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">
                                    <span x-text="(selectedProduct?.is_sticker ? '3.' : '4.') + ' Ukuran & Jumlah Jadi (Multi-Ukuran)'"></span>
                                </label>
                                <button type="button" @click="addPosA3SizeRow()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-dashed border-accent/50 bg-accent/10 hover:bg-accent/20 text-accent text-[11px] font-bold transition cursor-pointer">
                                    <i class="bi bi-plus-circle"></i>
                                    <span>Tambah Ukuran</span>
                                </button>
                            </div>

                            <div class="space-y-2">
                                <template x-for="(row, rIdx) in displayForm.a3SheetSizes" :key="'a3sz-' + rIdx">
                                    <div class="p-3 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.03] space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-accent" x-text="'Ukuran #' + (rIdx + 1)"></span>
                                            <button type="button" x-show="displayForm.a3SheetSizes.length > 1" @click="removePosA3SizeRow(rIdx)"
                                                class="text-[11px] text-red-500 hover:text-red-400 font-bold cursor-pointer">
                                                Hapus
                                            </button>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2">
                                            <div>
                                                <label class="block text-[10px] text-slate-500 dark:text-slate-300 mb-1">Panjang (cm)</label>
                                                <input type="number" min="0.5" step="0.1" x-model.number="row.length"
                                                    @input="scheduleDisplayCalc()"
                                                    class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0f1d38] text-xs font-bold text-slate-900 dark:text-white">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] text-slate-500 dark:text-slate-300 mb-1">Lebar (cm)</label>
                                                <input type="number" min="0.5" step="0.1" x-model.number="row.width"
                                                    @input="scheduleDisplayCalc()"
                                                    class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0f1d38] text-xs font-bold text-slate-900 dark:text-white">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] text-slate-500 dark:text-slate-300 mb-1">Jumlah (pcs)</label>
                                                <input type="number" min="1" step="1" x-model.number="row.qty"
                                                    @input="scheduleDisplayCalc()"
                                                    class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0f1d38] text-xs font-bold text-slate-900 dark:text-white">
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- 4B. Mode Direct Sheet -->
                        <div x-show="displayForm.a3SheetMode === 'direct'" class="space-y-2.5">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">
                                <span x-text="(selectedProduct?.is_sticker ? '3.' : '4.') + ' Jumlah Lembar Cetak A3+'"></span>
                            </label>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="sq in [1, 5, 10, 25, 50, 100]" :key="'a3dq-' + sq">
                                    <button type="button" @click="displayForm.a3SheetQty = sq; scheduleDisplayCalc()"
                                        class="px-3 py-1.5 rounded-xl border text-xs font-bold transition cursor-pointer"
                                        :class="Number(displayForm.a3SheetQty) === sq ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200'"
                                        x-text="sq + ' lbr'"></button>
                                </template>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="displayForm.a3SheetQty = Math.max(1, (parseInt(displayForm.a3SheetQty) || 1) - 1); scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">−</button>
                                <input type="number" min="1" step="1" x-model.number="displayForm.a3SheetQty" autocomplete="off"
                                    @input="if (!displayForm.a3SheetQty || displayForm.a3SheetQty < 1) displayForm.a3SheetQty = 1; scheduleDisplayCalc()"
                                    class="w-24 h-11 text-center text-base font-extrabold rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white">
                                <button type="button" @click="displayForm.a3SheetQty = (parseInt(displayForm.a3SheetQty) || 1) + 1; scheduleDisplayCalc()"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">+</button>
                            </div>
                        </div>

                        <!-- 5. Finishing Laminasi & Cutting -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">5. Finishing Laminasi</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <button type="button" @click="displayForm.a3SheetLamination = 'none'; scheduleDisplayCalc()"
                                        class="p-2.5 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                        :class="displayForm.a3SheetLamination === 'none' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                        Tanpa Laminasi
                                    </button>
                                    <template x-for="lam in displayForm.a3SheetLaminations" :key="lam.value">
                                        <button type="button" @click="displayForm.a3SheetLamination = lam.value; scheduleDisplayCalc()"
                                            class="p-2.5 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                            :class="displayForm.a3SheetLamination === lam.value ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'"
                                            x-text="lam.label"></button>
                                    </template>
                                </div>
                            </div>

                            <div x-show="!selectedProduct?.disable_cutting">
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">6. Finishing Cutting / Potong</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <button type="button" @click="displayForm.a3SheetCutting = 'none'; scheduleDisplayCalc()"
                                        class="p-2.5 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                        :class="displayForm.a3SheetCutting === 'none' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                        Tanpa Cutting
                                    </button>
                                    <template x-for="cut in displayForm.a3SheetCuttings" :key="cut.value">
                                        <button type="button" @click="displayForm.a3SheetCutting = cut.value; scheduleDisplayCalc()"
                                            class="p-2.5 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                            :class="String(displayForm.a3SheetCutting) === String(cut.value) ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'"
                                            x-text="cut.label"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div x-show="!selectedProduct?.disable_cutting && displayForm.a3SheetCutting === 'potong'">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">Kategori Ukuran Potong</label>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="ov in [
                                    {v: '', l: 'Otomatis'},
                                    {v: 'A3', l: 'A3 (29.7×42)'},
                                    {v: 'A4', l: 'A4 (21×29.7)'},
                                    {v: 'A5', l: 'A5 (14.8×21)'},
                                    {v: '<=A6', l: '≤ A6 (Kecil)'}
                                ]" :key="'ov-' + ov.v">
                                    <button type="button" @click="displayForm.a3SheetPotongOverride = ov.v; scheduleDisplayCalc()"
                                        class="px-2.5 py-1.5 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                                        :class="displayForm.a3SheetPotongOverride === ov.v ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200'"
                                        x-text="ov.l"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- DISPLAY F: LARGE FORMAT ROLL (SPANDUK, BALIHO, STICKER ROLL, DLL) -->
                <template x-if="selectedProduct?.display_engine_type === 'lf_roll'">
                    <div class="space-y-4">
                        <!-- 1. Pilih Material Roll -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">1. Pilih Material Roll <span class="text-red-500">*</span></label>
                                <span x-show="!displayForm.lfMaterialsLoading && displayForm.lfMaterials.length > 0"
                                    class="text-[11px] font-medium text-slate-400"
                                    x-text="displayForm.lfMaterials.length + ' pilihan material'"></span>
                            </div>
                            <div x-show="displayForm.lfMaterialsLoading" class="text-xs text-slate-500 dark:text-slate-300 py-2">Memuat opsi material...</div>
                            <div x-show="!displayForm.lfMaterialsLoading && displayForm.lfMaterials.length === 0" class="text-xs text-red-500 py-2">Material belum tersedia untuk kategori ini.</div>
                            <div x-show="!displayForm.lfMaterialsLoading && displayForm.lfMaterials.length > 0"
                                class="rounded-2xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.03] p-3 space-y-2.5">
                                <div x-show="displayForm.lfMaterials.length > 5"
                                    class="flex items-center justify-end pb-2 border-b border-slate-200/80 dark:border-white/10">
                                    <div class="relative w-full sm:w-56">
                                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 pointer-events-none"></i>
                                        <input type="text" x-model="displayForm.lfMaterialSearch" autocomplete="off" placeholder="Cari material..."
                                            class="w-full h-8 pl-8 pr-3 rounded-xl text-xs bg-white dark:bg-[#0f1d38] border border-slate-200 dark:border-white/15 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-accent transition">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-56 overflow-y-auto pr-1">
                                    <template x-for="mat in filteredLfMaterials" :key="mat.id">
                                        <button type="button" @click="selectLfRollMaterial(mat)"
                                            class="p-2.5 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                            :class="Number(displayForm.lfMaterialId) === Number(mat.id) ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-white dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'"
                                            x-text="mat.material_name || mat.name"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Lebar Roll Tersedia -->
                        <div x-show="displayForm.lfRollMaterialSizes.length > 0 || displayForm.lfRollMaterialSizesLoading">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">2. Lebar Roll Bahan <span class="text-red-500">*</span></label>
                            <div x-show="displayForm.lfRollMaterialSizesLoading" class="text-xs text-slate-500 dark:text-slate-300 py-1">Memuat lebar roll...</div>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="sz in displayForm.lfRollMaterialSizes" :key="'lfsz-' + sz.id">
                                    <button type="button" @click="displayForm.lfRollMaterialSizeId = sz.id; scheduleDisplayCalc()"
                                        class="px-3 py-2 rounded-xl border text-xs font-bold transition cursor-pointer"
                                        :class="Number(displayForm.lfRollMaterialSizeId) === Number(sz.id) ? 'bg-accent text-white border-accent shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200 hover:border-accent/50'"
                                        x-text="sz.width + ' ' + (sz.unit || 'cm')"></button>
                                </template>
                            </div>
                        </div>

                        <!-- 3. Ukuran & Jumlah Cetak (Multi-Ukuran) -->
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300">3. Ukuran &amp; Jumlah Cetak (Multi-Ukuran)</label>
                                <button type="button" @click="addPosLfSizeRow()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-dashed border-accent/50 bg-accent/10 hover:bg-accent/20 text-accent text-[11px] font-bold transition cursor-pointer">
                                    <i class="bi bi-plus-circle"></i>
                                    <span>Tambah Ukuran</span>
                                </button>
                            </div>

                            <div class="space-y-2">
                                <template x-for="(row, rIdx) in displayForm.lfRollSizes" :key="'lfr-' + rIdx">
                                    <div class="p-3 rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.03] space-y-2">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-accent" x-text="'Ukuran #' + (rIdx + 1)"></span>
                                            <button type="button" x-show="displayForm.lfRollSizes.length > 1" @click="removePosLfSizeRow(rIdx)"
                                                class="text-[11px] text-red-500 hover:text-red-400 font-bold cursor-pointer">
                                                Hapus
                                            </button>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2">
                                            <div>
                                                <label class="block text-[10px] text-slate-500 dark:text-slate-300 mb-1">Panjang (cm)</label>
                                                <input type="number" min="1" step="1" x-model.number="row.length"
                                                    @input="scheduleDisplayCalc()"
                                                    class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0f1d38] text-xs font-bold text-slate-900 dark:text-white">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] text-slate-500 dark:text-slate-300 mb-1">Lebar (cm)</label>
                                                <input type="number" min="1" step="1" x-model.number="row.width"
                                                    @input="scheduleDisplayCalc()"
                                                    class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0f1d38] text-xs font-bold text-slate-900 dark:text-white">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] text-slate-500 dark:text-slate-300 mb-1">Jumlah (pcs)</label>
                                                <input type="number" min="1" step="1" x-model.number="row.qty"
                                                    @input="scheduleDisplayCalc()"
                                                    class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-[#0f1d38] text-xs font-bold text-slate-900 dark:text-white">
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- 4. Laminasi (Opsional) -->
                        <div x-show="displayForm.lfLaminations.length > 0">
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">4. Pilih Laminasi (Opsional)</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <button type="button" @click="selectDisplayLfLamination('none')"
                                    class="p-2.5 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                    :class="displayForm.lfLaminationId === 'none' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    Tanpa Laminasi
                                </button>
                                <template x-for="lam in displayForm.lfLaminations" :key="'lflam-' + lam.id">
                                    <button type="button" @click="selectDisplayLfLamination(lam.id)"
                                        class="p-2.5 rounded-xl border text-left text-xs font-bold transition cursor-pointer"
                                        :class="String(displayForm.lfLaminationId) === String(lam.id) ? 'bg-accent/15 border-accent text-slate-900 dark:text-white shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'"
                                        x-text="lam.lamination_name || lam.name"></button>
                                </template>
                            </div>
                            <div x-show="displayForm.lfLaminationId !== 'none' && displayForm.lfLamSizes.length > 0" class="mt-2.5 flex flex-wrap gap-2">
                                <template x-for="ls in displayForm.lfLamSizes" :key="'lflamsz-' + ls.id">
                                    <button type="button" @click="displayForm.lfLamSizeId = ls.id; scheduleDisplayCalc()"
                                        class="px-2.5 py-1.5 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                                        :class="String(displayForm.lfLamSizeId) === String(ls.id) ? 'bg-accent/20 border-accent text-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'"
                                        x-text="ls.name || (ls.width + ' cm')"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- DISPLAY NOTES & PREVIEW LAYOUT TRIGGER (BROSUR, KALENDER, A3+, & LARGE FORMAT) -->
                <template x-if="selectedProduct?.display_engine_type">
                    <div class="space-y-3 pt-2 border-t border-slate-200 dark:border-white/10">
                        <div x-show="(selectedProduct?.display_engine_type === 'brochure' || selectedProduct?.display_engine_type === 'calendar' || selectedProduct?.display_engine_type === 'a3plus_sheet' || selectedProduct?.display_engine_type === 'lf_roll') && displayCalc.previewPayload && !displayCalc.loading"
                            class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-white/[0.04] p-3">
                            <div class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-accent"
                                    x-text="selectedProduct?.display_engine_type === 'calendar' ? 'Visualisasi Halaman' : 'Visualisasi Imposisi'"></span>
                                <span class="block text-xs font-semibold text-slate-700 dark:text-slate-200 truncate"
                                    x-text="displayCalc.previewSummary || 'Lihat susunan cetak'"></span>
                            </div>
                            <button type="button"
                                @click="openPosLayoutPreview(displayCalc.previewPayload, selectedProduct?.name)"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-accent/40 bg-accent/15 hover:bg-accent text-accent hover:text-white text-xs font-bold transition cursor-pointer shrink-0">
                                <i class="bi" :class="selectedProduct?.display_engine_type === 'calendar' ? 'bi-calendar3-week' : 'bi-grid-1x2-fill'"></i>
                                <span x-text="selectedProduct?.display_engine_type === 'calendar' ? 'Preview Mockup' : 'Preview Layout'"></span>
                            </button>
                        </div>

                        <div x-show="displayCalc.error" class="rounded-xl border border-red-500/30 bg-red-500/10 px-3 py-2 text-xs text-red-600 dark:text-red-300" x-text="displayCalc.error"></div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1.5">Catatan Tambahan (Opsional)</label>
                            <input type="text" x-model="displayForm.notes" autocomplete="off"
                                placeholder="Contoh: file desain sudah siap, finishing khusus..."
                                class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-white/[0.05] border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-accent">
                        </div>
                    </div>
                </template>

                <!-- 1. TALI LANYARD -->
                <template x-if="selectedProduct?.merch_type === 'lanyard'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">1. Pilih Lebar Tali</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="merchForm.lanyardWidth = '2cm'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.lanyardWidth === '2cm' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Lebar 2.0 cm</span>
                                    <span class="block text-[11px] opacity-75">Standar &amp; paling populer</span>
                                </button>
                                <button type="button" @click="merchForm.lanyardWidth = '2.5cm'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.lanyardWidth === '2.5cm' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Lebar 2.5 cm</span>
                                    <span class="block text-[11px] opacity-75">Area logo lebih besar</span>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">2. Pilih Kelengkapan Paket</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="merchForm.lanyardPkg = 'set'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.lanyardPkg === 'set' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">1 Set Lengkap</span>
                                    <span class="block text-[11px] opacity-75">Tali + Holder + Kartu PVC</span>
                                </button>
                                <button type="button" @click="merchForm.lanyardPkg = 'tali'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.lanyardPkg === 'tali' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Hanya Tali Saja</span>
                                    <span class="block text-[11px] opacity-75">Printing 2 sisi + kait</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- 2. PAPAN NAMA DADA (NAMETAG) -->
                <template x-if="selectedProduct?.merch_type === 'nametag'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">1. Pilih Varian Bahan</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                <template x-for="nt in merchPricing.nametag" :key="nt.type_code">
                                    <button type="button" @click="merchForm.nametagCode = nt.type_code"
                                        class="p-3 rounded-xl border text-left transition cursor-pointer"
                                        :class="merchForm.nametagCode === nt.type_code ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                        <span class="block text-xs sm:text-sm font-bold" x-text="nt.name"></span>
                                        <span class="block text-[11px] text-accent font-bold mt-0.5" x-text="formatRp(nt.price) + ' / pcs'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">2. Pilih Model Pengait</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="merchForm.nametagFastener = 'magnet'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.nametagFastener === 'magnet' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Magnet Neodymium</span>
                                    <span class="block text-[11px] opacity-75">Tidak merusak baju</span>
                                </button>
                                <button type="button" @click="merchForm.nametagFastener = 'peniti'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.nametagFastener === 'peniti' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Peniti Stainless</span>
                                    <span class="block text-[11px] opacity-75">Kuat &amp; ekonomis</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- 3. PLAKAT AKRILIK & KAYU -->
                <template x-if="selectedProduct?.merch_type === 'plakat'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">1. Pilih Bahan Plakat</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="merchForm.plakatMaterial = 'akrilik'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.plakatMaterial === 'akrilik' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Akrilik Cetak UV</span>
                                    <span class="block text-[11px] opacity-75">20 × 15 cm · Full Color</span>
                                </button>
                                <button type="button" @click="merchForm.plakatMaterial = 'kayu'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.plakatMaterial === 'kayu' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Plakat Kayu Solid</span>
                                    <span class="block text-[11px] opacity-75">Termasuk Box Beludru</span>
                                </button>
                            </div>
                        </div>

                        <div x-show="merchForm.plakatMaterial === 'akrilik'" class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">2. Ketebalan Akrilik</label>
                                <div class="grid grid-cols-4 gap-2">
                                    <template x-for="thk in ['2mm', '3mm', '5mm', '1cm']" :key="thk">
                                        <button type="button" @click="setPlakatThickness(thk)"
                                            class="py-2.5 rounded-xl border text-xs font-bold uppercase transition cursor-pointer"
                                            :class="merchForm.plakatThickness === thk ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'"
                                            x-text="thk"></button>
                                    </template>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">3. Dudukan Bawah</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="merchForm.plakatBase = 'akrilik'"
                                            class="py-2.5 px-2 rounded-xl border text-xs font-bold transition cursor-pointer"
                                            :class="merchForm.plakatBase === 'akrilik' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'">
                                            Akrilik Bening
                                        </button>
                                        <button type="button"
                                            :disabled="merchForm.plakatThickness === '2mm' || merchForm.plakatThickness === '1cm'"
                                            @click="merchForm.plakatBase = 'hitam'"
                                            class="py-2.5 px-2 rounded-xl border text-xs font-bold transition cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                                            :class="merchForm.plakatBase === 'hitam' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'">
                                            Dudukan Hitam
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">4. Kemasan Box</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <button type="button" @click="merchForm.plakatBox = 'box'"
                                            class="py-2.5 px-2 rounded-xl border text-xs font-bold transition cursor-pointer"
                                            :class="merchForm.plakatBox === 'box' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'">
                                            + Box Beludru
                                        </button>
                                        <button type="button" @click="merchForm.plakatBox = 'tanpa_box'"
                                            class="py-2.5 px-2 rounded-xl border text-xs font-bold transition cursor-pointer"
                                            :class="merchForm.plakatBox === 'tanpa_box' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'">
                                            Tanpa Box
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <label class="flex items-center justify-between gap-3 p-3.5 rounded-xl border transition cursor-pointer select-none"
                            :class="merchForm.plakatDesign ? 'border-accent bg-accent/10' : 'border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] hover:border-accent/50'">
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">
                                Tambah Jasa Setting / Desain Plakat (+ Rp 35.000)
                            </span>
                            <input type="checkbox" x-model="merchForm.plakatDesign" class="sr-only">
                            <span class="w-5 h-5 rounded-lg border flex items-center justify-center transition shrink-0"
                                :class="merchForm.plakatDesign ? 'bg-accent border-accent text-white' : 'bg-white dark:bg-white/10 border-slate-300 dark:border-white/20 text-transparent'">
                                <i class="bi bi-check-lg text-xs font-bold"></i>
                            </span>
                        </label>
                    </div>
                </template>

                <!-- 4. BUKU NOTA NCR & HVS -->
                <template x-if="selectedProduct?.merch_type === 'nota'">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button" @click="setNotaPaper('ncr')"
                                class="p-3 rounded-xl border text-left transition cursor-pointer"
                                :class="merchForm.notaPaper === 'ncr' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                <span class="block text-sm font-bold">Kertas NCR</span>
                                <span class="block text-[11px] opacity-75">50 Set/Buku · Tembus</span>
                            </button>
                            <button type="button" @click="setNotaPaper('hvs')"
                                class="p-3 rounded-xl border text-left transition cursor-pointer"
                                :class="merchForm.notaPaper === 'hvs' ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                <span class="block text-sm font-bold">Kertas HVS Putih</span>
                                <span class="block text-[11px] opacity-75">100 Lbr/Buku · 1 Ply</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">Rangkap (Ply)</label>
                                <div class="flex gap-2">
                                    <template x-for="p in (merchForm.notaPaper === 'hvs' ? [1] : [2, 3, 4])" :key="p">
                                        <button type="button" @click="merchForm.notaPly = p"
                                            class="flex-1 py-2.5 rounded-xl border text-xs font-bold transition cursor-pointer"
                                            :class="merchForm.notaPly === p ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'"
                                            x-text="p + ' Ply'"></button>
                                    </template>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">Warna Tinta</label>
                                <div class="flex gap-2">
                                    <template x-for="ink in (merchForm.notaPaper === 'hvs' ? [1, 2] : [1, 2, 3])" :key="ink">
                                        <button type="button" @click="merchForm.notaInk = ink"
                                            class="flex-1 py-2.5 rounded-xl border text-xs font-bold transition cursor-pointer"
                                            :class="merchForm.notaInk === ink ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'"
                                            x-text="ink + ' Warna'"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">Ukuran Buku (Per 1 Paket Rim)</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <template x-for="sz in notaSizes" :key="sz.code">
                                    <button type="button" @click="merchForm.notaSize = sz.code"
                                        class="p-2.5 rounded-xl border text-center transition cursor-pointer"
                                        :class="merchForm.notaSize === sz.code ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                        <span class="block text-xs font-extrabold text-accent" x-text="sz.label"></span>
                                        <span class="block text-[10px] opacity-75" x-text="sz.books + ' buku/rim'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <label class="flex items-center justify-between gap-2 p-3.5 rounded-xl border transition cursor-pointer select-none"
                                :class="merchForm.notaNumerator ? 'border-accent bg-accent/10' : 'border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] hover:border-accent/50'">
                                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Nomorator 6 Digit (Gratis)</span>
                                <input type="checkbox" x-model="merchForm.notaNumerator" class="sr-only">
                                <span class="w-5 h-5 rounded-lg border flex items-center justify-center transition shrink-0"
                                    :class="merchForm.notaNumerator ? 'bg-accent border-accent text-white' : 'bg-white dark:bg-white/10 border-slate-300 dark:border-white/20 text-transparent'">
                                    <i class="bi bi-check-lg text-xs font-bold"></i>
                                </span>
                            </label>
                            <label class="flex items-center justify-between gap-2 p-3.5 rounded-xl border transition cursor-pointer select-none"
                                :class="merchForm.notaDesign ? 'border-accent bg-accent/10' : 'border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] hover:border-accent/50'">
                                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Jasa Desain (+ Rp 30.000)</span>
                                <input type="checkbox" x-model="merchForm.notaDesign" class="sr-only">
                                <span class="w-5 h-5 rounded-lg border flex items-center justify-center transition shrink-0"
                                    :class="merchForm.notaDesign ? 'bg-accent border-accent text-white' : 'bg-white dark:bg-white/10 border-slate-300 dark:border-white/20 text-transparent'">
                                    <i class="bi bi-check-lg text-xs font-bold"></i>
                                </span>
                            </label>
                        </div>
                    </div>
                </template>

                <!-- 5. MUG SUBLIMASI -->
                <template x-if="selectedProduct?.merch_type === 'mug'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">1. Area Cetak</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="merchForm.mugPrint = 'Full Wrap (20×8.5 cm)'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.mugPrint.includes('Full Wrap') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Full Wrap</span>
                                    <span class="block text-[11px] opacity-75">Cetak melingkar 20×8.5 cm</span>
                                </button>
                                <button type="button" @click="merchForm.mugPrint = '2 Sisi (Depan & Belakang)'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.mugPrint.includes('2 Sisi') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">2 Sisi</span>
                                    <span class="block text-[11px] opacity-75">Depan &amp; belakang</span>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-2">2. Pilihan Kemasan</label>
                            <div class="grid grid-cols-2 gap-2.5">
                                <button type="button" @click="merchForm.mugPkg = 'Box Putih Individual'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.mugPkg.includes('Box Putih') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Box Putih Satuan</span>
                                    <span class="block text-[11px] opacity-75">Rapi siap bagikan</span>
                                </button>
                                <button type="button" @click="merchForm.mugPkg = 'Tanpa Box (Standar)'"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.mugPkg.includes('Tanpa Box') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                    <span class="block text-sm font-bold">Tanpa Box</span>
                                    <span class="block text-[11px] opacity-75">Packing bubble wrap</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- 6. KARTU PVC (ID CARD / KTA) -->
                <template x-if="selectedProduct?.merch_type === 'pvccard'">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button" @click="merchForm.pvcType = 'ID Card Karyawan'"
                                class="p-3 rounded-xl border text-left transition cursor-pointer"
                                :class="merchForm.pvcType.includes('ID Card') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                <span class="block text-sm font-bold">ID Card Karyawan</span>
                                <span class="block text-[11px] opacity-75">Tebal 0.76 mm Standar ATM</span>
                            </button>
                            <button type="button" @click="merchForm.pvcType = 'Kartu Anggota (KTA)'"
                                class="p-3 rounded-xl border text-left transition cursor-pointer"
                                :class="merchForm.pvcType.includes('KTA') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300'">
                                <span class="block text-sm font-bold">Kartu Anggota (KTA)</span>
                                <span class="block text-[11px] opacity-75">Member / Komunitas</span>
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button" @click="merchForm.pvcSide = '2 Sisi Bolak-Balik'"
                                class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                :class="merchForm.pvcSide.includes('2 Sisi') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'">
                                Cetak 2 Sisi
                            </button>
                            <button type="button" @click="merchForm.pvcSide = '1 Sisi (Muka Saja)'"
                                class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                :class="merchForm.pvcSide.includes('1 Sisi') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'">
                                Cetak 1 Sisi
                            </button>
                            <button type="button" @click="merchForm.pvcHole = 'Tanpa Lubang'"
                                class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                :class="merchForm.pvcHole.includes('Tanpa') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'">
                                Tanpa Lubang (ATM)
                            </button>
                            <button type="button" @click="merchForm.pvcHole = 'Lubang Oval (Tali)'"
                                class="py-2.5 px-3 rounded-xl border text-xs font-bold transition cursor-pointer"
                                :class="merchForm.pvcHole.includes('Lubang Oval') ? 'bg-accent/15 border-accent text-slate-900 dark:text-white' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300'">
                                Lubang Oval (Tali)
                            </button>
                        </div>
                    </div>
                </template>

                <!-- 7. AKRILIK UV & GANTUNGAN KUNCI -->
                <template x-if="selectedProduct?.merch_type === 'akrilikuv'">
                    <div class="space-y-3">
                        <label class="block text-xs font-bold text-slate-600 dark:text-slate-300"
                            x-text="selectedProduct?.akrilik_group === 'akrilik' ? 'Pilih Varian Akrilik UV' : (selectedProduct?.akrilik_group === 'ganci' ? 'Pilih Varian Gantungan Kunci Custom' : 'Pilih Varian Akrilik UV & Gantungan Kunci')"></label>
                        <div class="grid grid-cols-1 gap-2.5" :class="akrilikVariantOptions.length > 1 ? 'sm:grid-cols-2' : ''">
                            <template x-for="av in akrilikVariantOptions" :key="av.key">
                                <button type="button" @click="merchForm.akrilikVariant = av.key"
                                    class="p-3 rounded-xl border text-left transition cursor-pointer"
                                    :class="merchForm.akrilikVariant === av.key ? 'bg-accent/15 border-accent text-slate-900 dark:text-white font-bold shadow-sm' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 hover:border-accent/50'">
                                    <span class="block text-xs sm:text-sm font-bold" x-text="av.title"></span>
                                    <span class="block text-[10.5px] opacity-75 mt-0.5 leading-snug" x-text="av.sub"></span>
                                    <span class="block text-[11px] text-accent font-bold mt-1" x-text="av.priceRange"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- SHARED QUANTITY STEPPER & NOTES (UNTUK SEMUA MERCHANDISE) -->
                <template x-if="selectedProduct?.merch_type">
                    <div class="space-y-4 pt-3 border-t border-slate-200 dark:border-white/10">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-xs font-bold text-slate-600 dark:text-slate-300">
                                    Jumlah Pesanan (<span x-text="activeMerchCalc.unit"></span>)
                                </label>
                                <span x-show="activeMerchCalc.tierLabel"
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-accent/15 text-accent"
                                    x-text="'Tier: ' + activeMerchCalc.tierLabel"></span>
                            </div>

                            <div class="flex flex-wrap gap-2 mb-3">
                                <template x-for="q in activeMerchPresets" :key="q">
                                    <button type="button" @click="merchForm.qty = q"
                                        class="px-3.5 py-2 rounded-xl border text-xs font-bold transition cursor-pointer"
                                        :class="Number(merchForm.qty) === q ? 'bg-accent text-white border-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-200'"
                                        x-text="q + ' ' + activeMerchCalc.unit"></button>
                                </template>
                            </div>

                            <div class="flex items-center gap-3">
                                <button type="button" @click="merchForm.qty = Math.max(1, (parseInt(merchForm.qty) || 1) - 1)"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">
                                    −
                                </button>
                                <input type="number" min="1" step="1" x-model.number="merchForm.qty" autocomplete="off"
                                    @input="if (!merchForm.qty || merchForm.qty < 1) merchForm.qty = 1"
                                    class="w-28 h-11 text-center text-base font-extrabold rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.05] text-slate-900 dark:text-white focus:outline-none focus:border-accent">
                                <button type="button" @click="merchForm.qty = (parseInt(merchForm.qty) || 1) + 1"
                                    class="w-11 h-11 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-lg font-extrabold flex items-center justify-center hover:border-accent cursor-pointer">
                                    +
                                </button>
                                <span class="text-xs text-slate-500 dark:text-slate-300" x-text="activeMerchCalc.extraInfo"></span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1.5">Catatan Tambahan (Opsional)</label>
                            <input type="text" x-model="merchForm.notes" autocomplete="off"
                                placeholder="Contoh: warna tali biru, daftar nama dikirim ke kasir/WA..."
                                class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-white/[0.05] border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-accent">
                        </div>
                    </div>
                </template>
            </div>

            <!-- Modal Footer (Live Price + Add to POS Cart) -->
            <div x-show="selectedProduct?.merch_type || selectedProduct?.display_engine_type"
                class="px-5 py-4 border-t border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-[#0f1d38]/80 flex flex-wrap items-center justify-between gap-3 shrink-0">
                <div>
                    <span class="block text-[11px] text-slate-500 dark:text-slate-300/80"
                        x-text="selectedProduct?.merch_type
                            ? ('Satuan: ' + formatRp(activeMerchCalc.unitPrice) + ' / ' + activeMerchCalc.unit)
                            : (displayCalc.loading ? 'Menghitung estimasi...' : (displayCalc.meta || 'Estimasi Real-Time'))"></span>
                    <strong class="text-xl font-extrabold text-accent"
                        x-text="selectedProduct?.merch_type
                            ? formatRp(activeMerchCalc.subtotal)
                            : (displayCalc.loading ? '...' : formatRp(displayCalc.subtotal))"></strong>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="closeProductModal()"
                        class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-white/15 text-xs font-bold text-slate-700 dark:text-white cursor-pointer">
                        Batal
                    </button>
                    <button type="button"
                        :disabled="selectedProduct?.display_engine_type && (displayCalc.loading || !(displayCalc.subtotal > 0))"
                        @click="selectedProduct?.merch_type ? addConfiguredMerchToCart() : addConfiguredDisplayToCart()"
                        class="px-5 py-3 rounded-xl bg-accent text-white text-xs sm:text-sm font-extrabold hover:brightness-110 disabled:opacity-45 disabled:cursor-not-allowed transition cursor-pointer flex items-center gap-1.5 shadow-md shadow-accent/20">
                        <i class="bi" :class="editingCartUid ? 'bi-check-circle-fill' : 'bi-plus-circle-fill'"></i>
                        <span x-text="editingCartUid ? 'Simpan Perubahan' : 'Tambah ke Pesanan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: STRUK POS & DIRECT WHATSAPP CHECKOUT -->
    <div id="posReceiptModalWrap" x-show="showReceiptModal" x-cloak
        class="fixed inset-0 z-50 bg-black/65 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4"
        @click.self="showReceiptModal = false">
        <div id="posReceiptCard" class="w-full max-w-xl max-h-[92vh] flex flex-col rounded-2xl border border-slate-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-2xl overflow-hidden">
            <div class="no-print px-5 py-4 border-b border-slate-200 dark:border-white/10 flex items-center justify-between shrink-0">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-accent">Struk Pesanan POS</span>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Ringkasan &amp; Cetak Struk Pesanan</h3>
                </div>
                <button type="button" @click="showReceiptModal = false"
                    class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-white flex items-center justify-center hover:bg-red-500 hover:text-white transition cursor-pointer">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <div id="posReceiptBody" class="p-5 space-y-4 text-xs overflow-y-auto pos-scroll">
                <!-- Data Pemesan, Sales & Alamat (User-Friendly, Tidak Ikut Tercetak di Struk) -->
                <div class="no-print rounded-2xl border border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-[#0f1d38]/75 p-3.5 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-accent/15 text-accent flex items-center justify-center text-xs shrink-0">
                                <i class="bi bi-person-lines-fill"></i>
                            </span>
                            <p class="text-xs font-extrabold text-slate-900 dark:text-white">Data Pemesan &amp; Pengiriman</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border"
                            :class="cetakiaCustomerId
                                ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/20'
                                : 'bg-slate-200/70 dark:bg-white/10 text-slate-600 dark:text-slate-300 border-slate-300/60 dark:border-white/10'"
                            x-text="cetakiaCustomerId ? 'Pelanggan Cetakia' : 'Walk-In / Umum'"></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <!-- Nama Pemesan / Cari Pelanggan Cetakia -->
                        <div class="relative" @click.outside="custDropdownOpen = false">
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">
                                Nama Pemesan / Pelanggan
                            </label>
                            <div class="relative">
                                <input type="text" x-model="guestName" autocomplete="off"
                                    @focus="openCustomerDropdown()"
                                    @input="onCustomerInput()"
                                    placeholder="Ketik nama atau cari pelanggan..."
                                    class="w-full pl-3 pr-8 py-2 rounded-xl text-xs bg-white dark:bg-[#16294d] border border-slate-200 dark:border-white/15 text-slate-900 dark:text-white">
                                <button type="button" x-show="guestName.length > 0 || cetakiaCustomerId"
                                    @click="clearCustomerSelection()"
                                    title="Hapus pilihan pelanggan"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-slate-200 dark:bg-white/10 text-slate-600 dark:text-white text-[10px] flex items-center justify-center cursor-pointer">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>

                            <!-- Searchable Dropdown Pelanggan Cetakia -->
                            <div x-show="custDropdownOpen" x-cloak
                                class="absolute left-0 right-0 mt-1 z-30 max-h-52 overflow-y-auto pos-scroll rounded-xl border border-slate-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-xl p-1 space-y-0.5">
                                <div x-show="custLoading && custResults.length === 0" class="px-3 py-2 text-[11px] text-slate-500 dark:text-slate-300">
                                    Memuat daftar pelanggan...
                                </div>
                                <div x-show="!custLoading && custResults.length === 0" class="px-3 py-2 text-[11px] text-slate-500 dark:text-slate-300">
                                    Tidak ditemukan di Cetakia — tetap bisa lanjut sebagai Walk-In.
                                </div>
                                <template x-for="cust in custResults" :key="cust.id">
                                    <button type="button" @click="selectCetakiaCustomer(cust)"
                                        class="w-full text-left px-2.5 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-white/10 transition cursor-pointer flex items-center justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-900 dark:text-white truncate" x-text="cust.name"></p>
                                            <p x-show="cust.bill_to" class="text-[10px] text-slate-500 dark:text-slate-400 truncate" x-text="cust.bill_to"></p>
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

                        <!-- No. WhatsApp / HP -->
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">No. WhatsApp / HP (Opsional)</label>
                            <input type="tel" x-model="guestPhone" autocomplete="off" placeholder="Contoh: 0812xxxxxxxx"
                                class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-[#16294d] border border-slate-200 dark:border-white/15 text-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <!-- Sales / PIC Penanggung Jawab (Searchable) -->
                        <div class="relative" @click.outside="salesDropdownOpen = false">
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Sales / PIC Penanggung Jawab</label>
                            <div class="relative">
                                <input type="text" x-model="salesQuery" autocomplete="off"
                                    @focus="salesDropdownOpen = true"
                                    @input="onSalesInput()"
                                    placeholder="Cari nama sales / PIC..."
                                    class="w-full pl-3 pr-8 py-2 rounded-xl text-xs bg-white dark:bg-[#16294d] border border-slate-200 dark:border-white/15 text-slate-900 dark:text-white">
                                <button type="button" x-show="salesQuery.length > 0 || cetakiaUserId"
                                    @click="clearSalesSelection()"
                                    title="Hapus pilihan sales"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-slate-200 dark:bg-white/10 text-slate-600 dark:text-white text-[10px] flex items-center justify-center cursor-pointer">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>

                            <div x-show="salesDropdownOpen" x-cloak
                                class="absolute left-0 right-0 mt-1 z-30 max-h-48 overflow-y-auto pos-scroll rounded-xl border border-slate-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-xl p-1 space-y-0.5">
                                <div x-show="filteredSalesUsers.length === 0" class="px-3 py-2 text-[11px] text-slate-500 dark:text-slate-300">
                                    Sales / PIC tidak ditemukan.
                                </div>
                                <template x-for="sales in filteredSalesUsers" :key="sales.id">
                                    <button type="button" @click="selectSalesUser(sales)"
                                        class="w-full text-left px-2.5 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-white/10 transition cursor-pointer flex items-center justify-between gap-2"
                                        :class="cetakiaUserId === String(sales.id) ? 'bg-accent/10 border border-accent/30' : ''">
                                        <span class="text-xs font-bold text-slate-900 dark:text-white truncate" x-text="sales.name"></span>
                                        <span class="shrink-0 text-[10px] font-semibold text-accent" x-text="sales.role_name || sales.role || 'Sales'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Syarat Pembayaran (Terms) -->
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Syarat Pembayaran</label>
                            <select x-model="cetakiaTerms"
                                class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-[#16294d] border border-slate-200 dark:border-white/15 text-slate-900 dark:text-white">
                                <option value="0">Cash / Tunai (0 Hari)</option>
                                <option value="7">Kredit 7 Hari</option>
                                <option value="14">Kredit 14 Hari</option>
                                <option value="30">Kredit 30 Hari</option>
                            </select>
                        </div>
                    </div>

                    <!-- Alamat Penagihan & Pengiriman -->
                    <div class="space-y-2 pt-0.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300">
                                <i class="bi bi-geo-alt-fill text-accent mr-1"></i>Alamat Penagihan &amp; Pengiriman
                            </span>
                            <button type="button" @click="copyBillToShipTo()"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-white/15 bg-white dark:bg-[#16294d] hover:border-accent text-[10px] font-bold text-slate-700 dark:text-slate-200 transition cursor-pointer">
                                <i class="bi" :class="copiedAddress ? 'bi-check2 text-emerald-500' : 'bi-copy'"></i>
                                <span x-text="copiedAddress ? 'Tersalin' : 'Sama dgn Bill To'"></span>
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 mb-1">Alamat Penagihan (Bill To)</label>
                                <textarea x-model="billTo" rows="2" placeholder="Alamat penagihan pelanggan..."
                                    class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-[#16294d] border border-slate-200 dark:border-white/15 text-slate-900 dark:text-white resize-y"></textarea>
                            </div>
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 mb-1">Alamat Pengiriman (Ship To)</label>
                                <textarea x-model="shipTo" rows="2" placeholder="Alamat tujuan pengiriman..."
                                    class="w-full px-3 py-2 rounded-xl text-xs bg-white dark:bg-[#16294d] border border-slate-200 dark:border-white/15 text-slate-900 dark:text-white resize-y"></textarea>
                            </div>
                        </div>
                    </div>

                    <p class="text-[10px] text-slate-400 dark:text-slate-400">
                        * Tanggal penawaran &amp; masa berlaku otomatis diset default <strong>30 hari</strong> dari hari ini.
                    </p>
                </div>

                <div id="posPrintableReceipt" class="rounded-2xl border border-dashed border-slate-300 dark:border-white/20 p-4 space-y-3 bg-slate-50/80 dark:bg-[#0f1d38]/65">
                    <!-- Store Header -->
                    <div class="text-center border-b border-dashed border-slate-300 dark:border-white/15 pb-2.5 space-y-0.5">
                        <p class="text-sm font-extrabold tracking-wide text-slate-900 dark:text-white uppercase">Cipta Grafika</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-300">Digital Print · Large Format · Offset · Merchandise</p>
                        <p class="text-[10px] text-slate-400 dark:text-slate-400">Cabang Purwakarta · POS Self-Order Kiosk</p>
                    </div>

                    <!-- Order Metadata -->
                    <div class="space-y-1 text-[11px] border-b border-dashed border-slate-300 dark:border-white/15 pb-2.5">
                        <div class="flex justify-between gap-2 font-bold text-slate-900 dark:text-white">
                            <span>No. Pesanan</span>
                            <span class="text-accent" x-text="receiptCode"></span>
                        </div>
                        <div class="flex justify-between gap-2 text-slate-600 dark:text-slate-300">
                            <span>Tanggal &amp; Waktu</span>
                            <span x-text="receiptTimestamp"></span>
                        </div>
                        <div class="flex justify-between gap-2 text-slate-600 dark:text-slate-300">
                            <span>Pemesan</span>
                            <span class="font-semibold text-slate-800 dark:text-white" x-text="guestName.trim() || 'Pelanggan Walk-In'"></span>
                        </div>
                        <div x-show="guestPhone.trim()" class="flex justify-between gap-2 text-slate-600 dark:text-slate-300">
                            <span>No. WhatsApp</span>
                            <span x-text="guestPhone.trim()"></span>
                        </div>
                    </div>

                    <!-- Item List -->
                    <div class="space-y-2.5 border-b border-dashed border-slate-300 dark:border-white/15 pb-2.5">
                        <template x-for="(it, i) in cart" :key="it.uid">
                            <div class="pos-receipt-item space-y-0.5">
                                <div class="flex justify-between items-start gap-2 font-bold text-slate-900 dark:text-white">
                                    <span x-text="(i + 1) + '. ' + it.name"></span>
                                    <span class="shrink-0 whitespace-nowrap" x-text="formatRp(it.subtotal)"></span>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-300/85 leading-snug" x-text="it.specs"></p>
                                <p class="text-[10px] font-semibold text-slate-600 dark:text-slate-300" x-text="'Jumlah: ' + it.qty + ' ' + it.unit"></p>
                            </div>
                        </template>
                    </div>

                    <!-- Summary Totals -->
                    <div class="space-y-1 border-b border-dashed border-slate-300 dark:border-white/15 pb-2.5">
                        <div class="flex justify-between text-[11px] text-slate-600 dark:text-slate-300">
                            <span>Total Item</span>
                            <span class="font-semibold" x-text="cart.length + ' item (' + cartTotalQty + ' total qty)'"></span>
                        </div>
                        <div class="flex justify-between items-center font-extrabold text-sm text-slate-900 dark:text-white pt-0.5">
                            <span>Total Estimasi</span>
                            <span class="text-accent text-base" x-text="formatRp(cartTotal)"></span>
                        </div>
                        <p class="text-[10px] text-slate-400 dark:text-slate-400 italic pt-0.5">
                            *Estimasi awal. Harga final dikonfirmasi kasir/desainer setelah pengecekan file &amp; finishing.
                        </p>
                    </div>

                    <!-- Payment & Cashier Info (Included in Print) -->
                    <div class="text-[10.5px] text-slate-600 dark:text-slate-300 space-y-1">
                        <p class="font-bold text-slate-800 dark:text-white">Informasi Pembayaran &amp; Konfirmasi:</p>
                        <p>• Pembayaran dapat dilakukan di Kasir (Tunai / QRIS / EDC) atau Transfer Bank (konfirmasi rekening resmi via Kasir / WhatsApp).</p>
                        <p>• WhatsApp Admin Cipta Grafika: <strong class="text-slate-800 dark:text-white">+62 852-1282-1022</strong></p>
                        <p class="text-center text-[10px] text-slate-400 dark:text-slate-400 pt-1.5">Terima kasih telah memesan di Cipta Grafika!</p>
                    </div>
                </div>

                <!-- Metode Pembayaran (Hanya Tampil di Detail Popup, Tidak Ikut Tercetak di Struk) -->
                <div class="no-print rounded-2xl border border-slate-200/80 dark:border-white/10 bg-slate-50/90 dark:bg-[#0f1d38]/80 p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-accent/15 text-accent flex items-center justify-center text-xs shrink-0">
                                <i class="bi bi-bank"></i>
                            </span>
                            <div>
                                <p class="text-xs font-extrabold text-slate-900 dark:text-white leading-tight">Metode Pembayaran</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400">Transfer Bank &amp; QRIS Resmi Cipta Grafika</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                            Bank &amp; QRIS
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#16294d]/90 px-3 py-2">
                            <div class="min-w-0">
                                <p class="text-[10px] font-extrabold uppercase tracking-wider text-sky-600 dark:text-sky-400">BCA</p>
                                <p class="text-xs font-extrabold text-slate-900 dark:text-white tracking-wide">109 2483929</p>
                            </div>
                            <button type="button" @click="copyBankNumber('bca', '1092483929')"
                                class="shrink-0 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] hover:border-accent text-[10px] font-bold text-slate-700 dark:text-slate-200 transition cursor-pointer">
                                <span x-text="copiedBank === 'bca' ? 'Tersalin' : 'Salin'"></span>
                            </button>
                        </div>

                        <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#16294d]/90 px-3 py-2">
                            <div class="min-w-0">
                                <p class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 dark:text-amber-400">Mandiri</p>
                                <p class="text-xs font-extrabold text-slate-900 dark:text-white tracking-wide">132 0004681954</p>
                            </div>
                            <button type="button" @click="copyBankNumber('mandiri', '1320004681954')"
                                class="shrink-0 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] hover:border-accent text-[10px] font-bold text-slate-700 dark:text-slate-200 transition cursor-pointer">
                                <span x-text="copiedBank === 'mandiri' ? 'Tersalin' : 'Salin'"></span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 rounded-xl border border-dashed border-slate-300/80 dark:border-white/15 bg-white/70 dark:bg-[#16294d]/50 px-3 py-1.5 text-[11px]">
                        <span class="text-slate-500 dark:text-slate-400 font-medium">Atas Nama Rekening</span>
                        <span class="font-extrabold text-slate-900 dark:text-white">Fathi Bawazier</span>
                    </div>

                    <!-- QRIS Resmi Cipta Digital Print -->
                    <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 dark:border-white/10 bg-white dark:bg-[#16294d]/90 p-2.5">
                        <button type="button" @click="qrisModalOpen = true" title="Perbesar QRIS"
                            class="shrink-0 w-16 h-20 rounded-lg bg-white p-1 border border-slate-200 dark:border-white/15 overflow-hidden hover:border-accent transition cursor-pointer">
                            <img src="{{ asset('images/qris-cipta-digital-print.png') }}" alt="QRIS Cipta Digital Print"
                                loading="lazy" decoding="async"
                                class="w-full h-full object-contain">
                        </button>
                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="px-1.5 py-0.5 rounded bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-[9.5px] font-extrabold uppercase tracking-wider">QRIS</span>
                                <span class="text-[11px] font-extrabold text-slate-900 dark:text-white truncate">CIPTA DIGITAL PRINT</span>
                            </div>
                            <p class="text-[10.5px] text-slate-500 dark:text-slate-400 font-mono truncate">NMID: ID1024319687900</p>
                            <button type="button" @click="qrisModalOpen = true"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] hover:border-accent text-[10.5px] font-bold text-slate-700 dark:text-slate-200 transition cursor-pointer">
                                <i class="bi bi-qr-code-scan text-accent"></i>
                                <span>Perbesar QRIS</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Zoom QRIS HD (POS) -->
            <div x-show="qrisModalOpen" x-cloak @click.self="qrisModalOpen = false"
                class="no-print fixed inset-0 z-[80] flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-sm">
                <div class="w-full max-w-sm rounded-2xl border border-slate-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-2xl overflow-hidden">
                    <div class="px-4 py-3 border-b border-slate-100 dark:border-white/10 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-extrabold text-slate-900 dark:text-white">QRIS · CIPTA DIGITAL PRINT</p>
                            <p class="text-[10.5px] text-slate-500 dark:text-slate-400">Scan via semua E-Wallet &amp; Mobile Banking</p>
                        </div>
                        <button type="button" @click="qrisModalOpen = false" aria-label="Tutup QRIS"
                            class="w-7 h-7 rounded-lg border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-[#0f1d38] text-slate-600 dark:text-white flex items-center justify-center cursor-pointer">
                            <i class="bi bi-x-lg text-[11px]"></i>
                        </button>
                    </div>
                    <div class="p-4 flex flex-col items-center gap-2.5 bg-slate-50/70 dark:bg-[#0f1d38]">
                        <div class="w-full max-w-[280px] rounded-xl bg-white p-2.5 border border-slate-200 shadow-sm">
                            <img src="{{ asset('images/qris-cipta-digital-print.png') }}" alt="QRIS Cipta Digital Print HD"
                                class="w-full h-auto object-contain rounded-lg">
                        </div>
                        <p class="text-[11px] font-semibold text-slate-600 dark:text-slate-300 text-center">
                            NMID: ID1024319687900 · Satu QRIS Untuk Semua
                        </p>
                    </div>
                </div>
            </div>

            <div class="no-print px-5 py-3.5 border-t border-slate-200 dark:border-white/10 space-y-2.5 shrink-0">
                <!-- Feedback Status Kirim Quotation Cetakia -->
                <div x-show="quotationFeedback.message" x-cloak
                    class="rounded-2xl px-3.5 py-2.5 text-xs font-semibold flex items-start gap-2.5 border"
                    :class="quotationFeedback.type === 'success'
                        ? 'bg-emerald-500/12 border-emerald-500/35 text-emerald-800 dark:text-emerald-200'
                        : 'bg-rose-500/15 border-rose-500/30 text-rose-700 dark:text-rose-300'">
                    <i class="bi mt-0.5 shrink-0 text-sm" :class="quotationFeedback.type === 'success' ? 'bi-check-circle-fill text-emerald-500' : 'bi-exclamation-triangle-fill'"></i>
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <p class="font-bold" x-text="quotationFeedback.message"></p>
                        <div x-show="quotationFeedback.code"
                            class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-emerald-500/15 dark:bg-emerald-400/15 border border-emerald-500/40 px-3 py-1.5">
                            <div class="min-w-0">
                                <span class="block text-[10px] uppercase tracking-wider font-bold text-emerald-700 dark:text-emerald-300">Kode Quotation Cetakia</span>
                                <span class="font-mono text-sm sm:text-base font-extrabold tracking-wider text-emerald-900 dark:text-white select-all"
                                    x-text="quotationFeedback.code"></span>
                            </div>
                            <button type="button" @click="copyQuotationCode()"
                                class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white/90 dark:bg-[#0f1d38] border border-emerald-500/35 hover:border-accent text-[11px] font-bold text-emerald-700 dark:text-emerald-300 transition cursor-pointer">
                                <i class="bi" :class="copiedQuotationCode ? 'bi-check2 text-emerald-500' : 'bi-copy'"></i>
                                <span x-text="copiedQuotationCode ? 'Tersalin' : 'Salin'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <button type="button" @click="window.print()"
                        class="py-2.5 px-3 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-slate-700 dark:text-white text-xs font-bold flex items-center justify-center gap-1.5 hover:border-accent cursor-pointer">
                        <i class="bi bi-printer-fill"></i>
                        <span>Cetak Struk</span>
                    </button>
                    <a :href="whatsappCheckoutUrl" target="_blank" rel="noopener noreferrer"
                        class="py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition">
                        <i class="bi bi-whatsapp"></i>
                        <span>Kirim ke WA</span>
                    </a>
                    <button type="button" @click="submitCetakiaQuotation()" :disabled="sendingQuotation || cart.length === 0"
                        class="col-span-2 sm:col-span-1 py-2.5 px-3 rounded-xl bg-sky-600 hover:bg-sky-500 disabled:opacity-50 disabled:cursor-not-allowed text-white text-xs font-bold flex items-center justify-center gap-1.5 transition cursor-pointer">
                        <i class="bi" :class="sendingQuotation ? 'bi-hourglass-split animate-spin' : 'bi-cloud-arrow-up-fill'"></i>
                        <span x-text="sendingQuotation ? 'Mengirim...' : 'Kirim ke Cetakia'"></span>
                    </button>
                </div>
                <button type="button" @click="resetOrder()"
                    class="w-full py-2.5 rounded-xl bg-accent text-white text-xs font-extrabold hover:brightness-110 transition cursor-pointer">
                    Selesai &amp; Mulai Pesanan Baru
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL: ZOOM LIGHTBOX GAMBAR SAMPLE (SUPPORT ESC & KLIK LUAR, TANPA UNDUH) -->
    <div x-show="zoomOpen" x-cloak
        class="no-print fixed inset-0 z-[60] bg-black/80 backdrop-blur-md flex items-center justify-center p-4"
        @click.self="zoomOpen = false">
        <div class="relative max-w-4xl w-full flex flex-col items-center gap-3" @click.self="zoomOpen = false">
            <div class="w-full flex items-center justify-between gap-3 px-1">
                <span class="text-xs font-bold text-white/90 truncate"
                    x-text="(selectedProduct?.name || 'Sample Produk') + (selectedProduct?.images?.length > 1 ? ' (' + (zoomSlide + 1) + ' / ' + selectedProduct.images.length + ')' : '')"></span>
                <button type="button" @click="zoomOpen = false" aria-label="Tutup Zoom"
                    class="w-9 h-9 rounded-xl border border-white/20 bg-white/10 hover:bg-red-500 text-white flex items-center justify-center transition cursor-pointer shrink-0">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <div class="relative w-full flex items-center justify-center">
                <img :src="selectedProduct?.images?.[zoomSlide] || ''" :alt="selectedProduct?.name || 'Sample'"
                    class="max-h-[78vh] max-w-full rounded-2xl border border-white/15 shadow-2xl object-contain bg-[#0b162c]/60">

                <template x-if="selectedProduct?.images && selectedProduct.images.length > 1">
                    <div>
                        <button type="button"
                            @click.stop="zoomSlide = (zoomSlide - 1 + selectedProduct.images.length) % selectedProduct.images.length"
                            class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full border border-white/20 bg-[#0b162c]/70 hover:bg-accent text-white flex items-center justify-center transition cursor-pointer">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button"
                            @click.stop="zoomSlide = (zoomSlide + 1) % selectedProduct.images.length"
                            class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full border border-white/20 bg-[#0b162c]/70 hover:bg-accent text-white flex items-center justify-center transition cursor-pointer">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- MODAL: PREVIEW LAYOUT BROSUR & MOCKUP KALENDER (SUPPORT ESC, KLIK LUAR, DARK & LIGHT) -->
    <div x-show="posPreviewOpen" x-cloak
        class="no-print fixed inset-0 z-[60] bg-black/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5"
        @click.self="posPreviewOpen = false">
        <div class="w-full max-w-3xl max-h-[90vh] flex flex-col rounded-2xl border border-slate-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-white/10 flex items-start justify-between gap-3 shrink-0">
                <div class="min-w-0">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-accent"
                        x-text="posPreviewPayload?.kind === 'calendar' ? 'Visualisasi Halaman Kalender' : (posPreviewPayload?.kind === 'a3plus' ? 'Visualisasi Layout Lembar A3+' : (posPreviewPayload?.kind === 'lf_roll' ? 'Visualisasi Layout Roll Large Format' : 'Visualisasi Imposisi Brosur'))"></span>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white truncate"
                        x-text="posPreviewTitle"></h3>
                    <p class="text-xs text-slate-500 dark:text-slate-300/80 mt-0.5 truncate"
                        x-text="posPreviewSubtitle"></p>
                </div>
                <button type="button" @click="posPreviewOpen = false" aria-label="Tutup Preview"
                    class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-600 dark:text-white flex items-center justify-center hover:bg-red-500 hover:text-white transition cursor-pointer shrink-0">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <div class="p-5 overflow-y-auto pos-scroll space-y-4 flex-1">
                <!-- BROSUR SVG PREVIEW -->
                <template x-if="posPreviewPayload?.kind === 'brochure'">
                    <div class="grid gap-4" :class="posPreviewPayload.method === 'digital' ? 'grid-cols-1' : 'grid-cols-1 md:grid-cols-2'">
                        <div class="rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.03] p-4 space-y-2">
                            <p class="text-xs font-extrabold text-slate-800 dark:text-white"
                                x-text="posPreviewPayload.method === 'digital' ? 'Susunan Produk pada Lembar A3+' : 'Susunan Produk pada Lembar Mesin'"></p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-300/80"
                                x-text="posPreviewPayload.pressCaption"></p>
                            <svg id="posBrosurPressSvg" class="w-full h-auto block rounded-lg"></svg>
                        </div>

                        <div x-show="posPreviewPayload.method !== 'digital'"
                            class="rounded-xl border border-slate-200 dark:border-white/10 bg-slate-50/70 dark:bg-white/[0.03] p-4 space-y-2">
                            <p class="text-xs font-extrabold text-slate-800 dark:text-white">Pemotongan Kertas Plano</p>
                            <p class="text-[11px] text-slate-500 dark:text-slate-300/80"
                                x-text="posPreviewPayload.planoCaption"></p>
                            <svg id="posBrosurPlanoSvg" class="w-full h-auto block rounded-lg"></svg>
                        </div>
                    </div>
                </template>

                <!-- LARGE FORMAT ROLL LAYOUT PREVIEW -->
                <template x-if="posPreviewPayload?.kind === 'lf_roll'">
                    <div class="space-y-4">
                        <div class="rounded-2xl border border-slate-200 dark:border-[#2e4c84] bg-slate-50/70 dark:bg-[#0b162c]/55 p-4">
                            <p class="text-[11px] text-slate-500 dark:text-slate-300 mb-2"
                                x-text="posPreviewPayload.caption"></p>
                            <svg id="posLfRollSvg" class="w-full h-auto block rounded-lg"></svg>
                        </div>
                        <div x-show="(posPreviewPayload.sizeItems || []).length > 0" class="flex flex-wrap gap-2">
                            <template x-for="(sz, idx) in (posPreviewPayload.sizeItems || [])" :key="'lfleg-' + idx">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] text-[11px] font-semibold text-slate-700 dark:text-slate-200">
                                    <span class="w-2.5 h-2.5 rounded-full inline-block" :style="`background: ${getPosA3PaletteColor(idx)}`"></span>
                                    <span x-text="(posPreviewPayload.isMixed ? 'U' + (idx + 1) + ': ' : '') + sz.length + '×' + sz.width + ' cm (' + sz.qty + ' pcs)'"></span>
                                </span>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- A3+ LAYOUT PREVIEW -->
                <template x-if="posPreviewPayload?.kind === 'a3plus'">
                    <div class="space-y-4">
                        <div x-show="posA3SheetCount > 1" class="flex flex-wrap items-center justify-between gap-2">
                            <button type="button" :disabled="posA3Page <= 0" @click="posA3Page--; renderPosA3Svg()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-xs font-bold text-slate-700 dark:text-white disabled:opacity-40 cursor-pointer">
                                <i class="bi bi-chevron-left"></i>
                                <span>Sebelumnya</span>
                            </button>
                            <div class="text-center">
                                <span class="block text-xs font-extrabold text-slate-800 dark:text-white"
                                    x-text="'Pola Lembar ' + (posA3Page + 1) + ' dari ' + posA3SheetCount"></span>
                                <span class="block text-[11px] font-semibold text-accent"
                                    x-text="posA3ActiveSheetLabel"></span>
                            </div>
                            <button type="button" :disabled="posA3Page >= posA3SheetCount - 1" @click="posA3Page++; renderPosA3Svg()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-xs font-bold text-slate-700 dark:text-white disabled:opacity-40 cursor-pointer">
                                <span>Berikutnya</span>
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>

                        <div class="rounded-2xl border border-slate-200 dark:border-[#2e4c84] bg-slate-50/70 dark:bg-[#0b162c]/55 p-4">
                            <p class="text-[11px] text-slate-500 dark:text-slate-300 mb-2"
                                x-text="posPreviewPayload.caption"></p>
                            <svg id="posA3SheetSvg" class="w-full h-auto block rounded-lg"></svg>
                        </div>

                        <div x-show="(posPreviewPayload.sizeItems || []).length > 0" class="flex flex-wrap gap-2">
                            <template x-for="(sz, idx) in (posPreviewPayload.sizeItems || [])" :key="'leg-' + idx">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-white/[0.04] text-[11px] font-semibold text-slate-700 dark:text-slate-200">
                                    <span class="w-2.5 h-2.5 rounded-full inline-block" :style="`background: ${getPosA3PaletteColor(idx)}`"></span>
                                    <span x-text="(posPreviewPayload.isMixed ? 'U' + (idx + 1) + ': ' : '') + sz.length + '×' + sz.width + ' cm (' + sz.qty + ' pcs)'"></span>
                                </span>
                            </template>
                        </div>
                    </div>
                </template>

                <!-- KALENDER MOCKUP PREVIEW -->
                <template x-if="posPreviewPayload?.kind === 'calendar'">
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <button type="button" :disabled="posCalPage <= 0" @click="posCalPage--"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-xs font-bold text-slate-700 dark:text-white disabled:opacity-40 cursor-pointer">
                                <i class="bi bi-chevron-left"></i>
                                <span>Sebelumnya</span>
                            </button>
                            <div class="text-center">
                                <span class="block text-xs font-extrabold text-slate-800 dark:text-white"
                                    x-text="'Lembar ' + (posCalPage + 1) + ' dari ' + posCalSheets.length"></span>
                                <span class="block text-[11px] font-semibold text-accent"
                                    x-text="posCalSheets[posCalPage]?.title || ''"></span>
                            </div>
                            <button type="button" :disabled="posCalPage >= posCalSheets.length - 1" @click="posCalPage++"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/[0.05] text-xs font-bold text-slate-700 dark:text-white disabled:opacity-40 cursor-pointer">
                                <span>Berikutnya</span>
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>

                        <div class="rounded-2xl border border-slate-200 dark:border-[#243f6e] bg-slate-50/70 dark:bg-[#0b162c]/55 p-4 sm:p-6 flex justify-center">
                            <div class="mx-auto flex flex-col items-center"
                                :style="`width: min(100%, ${posCalMockupWidth}px);`">
                                <!-- Top Binding -->
                                <template x-if="posPreviewPayload.calendarType === 'meja'">
                                    <div class="flex items-center justify-center gap-2 -mb-1.5 relative z-10">
                                        <template x-for="c in 10" :key="'coil-' + c">
                                            <span class="w-2 h-3.5 rounded-full border-2 border-slate-400 dark:border-[#9fb0d0] inline-block"></span>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="posPreviewPayload.calendarType !== 'meja'">
                                    <div class="relative z-10 mx-2 -mb-1 flex flex-col items-center w-full px-3">
                                        <template x-if="posPreviewPayload.resolvedFinishing === 'mata_itik'">
                                            <div class="w-4 h-4 rounded-full border-2 border-slate-400 dark:border-[#9fb0d0] bg-slate-200/80 dark:bg-[#2e4c84]/80 mb-0.5 flex items-center justify-center">
                                                <span class="w-1.5 h-1.5 rounded-full bg-white dark:bg-[#0f1d38]"></span>
                                            </div>
                                        </template>
                                        <template x-if="posPreviewPayload.resolvedFinishing === 'spiral_hanger'">
                                            <div class="flex items-center justify-center gap-2 -mb-0.5">
                                                <template x-for="c in 8" :key="'wcoil-' + c">
                                                    <span class="w-2 h-3 rounded-full border-2 border-slate-400 dark:border-[#9fb0d0] inline-block"></span>
                                                </template>
                                            </div>
                                        </template>
                                        <template x-if="posPreviewPayload.resolvedFinishing !== 'mata_itik' && posPreviewPayload.resolvedFinishing !== 'spiral_hanger'">
                                            <div class="w-full flex flex-col items-center">
                                                <div class="w-4 h-2.5 border-2 border-b-0 border-slate-400 dark:border-[#9fb0d0] rounded-t-full"></div>
                                                <div class="w-full h-3 rounded-t-md border border-slate-400 dark:border-[#9fb0d0] bg-slate-200/80 dark:bg-[#2e4c84]/80 flex items-center justify-center">
                                                    <span class="text-[8px] font-bold tracking-widest uppercase text-slate-600 dark:text-slate-200">KLEM SENG</span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>

                                <!-- Sheet Body -->
                                <div class="w-full rounded-xl border-2 border-slate-300 dark:border-[#4b6ba8] bg-white dark:bg-[#0f1d38] shadow-md overflow-hidden flex flex-col"
                                    :style="`aspect-ratio: ${posPreviewPayload.calWidth || 30} / ${posPreviewPayload.calHeight || 42}; min-height: 260px;`">
                                    <template x-if="posCalSheets[posCalPage]?.isCover">
                                        <div class="p-4 sm:p-6 flex-1 flex flex-col items-center justify-center text-center space-y-4">
                                            <span class="px-3 py-1 rounded-full border border-accent/40 bg-accent/15 text-accent text-[10px] font-bold tracking-wider uppercase">
                                                Lembar 1 · Cover Depan
                                            </span>
                                            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl border-2 border-dashed border-slate-300 dark:border-[#4b6ba8] flex flex-col items-center justify-center text-slate-400 dark:text-[#9fb0d0]">
                                                <i class="bi bi-image text-2xl mb-1"></i>
                                                <span class="text-[10px] font-semibold">Logo / Visual</span>
                                            </div>
                                            <div>
                                                <div class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white tracking-wide">
                                                    KALENDER {{ date('Y') + 1 }}
                                                </div>
                                                <p class="text-xs text-slate-500 dark:text-[#9fb0d0] mt-1 max-w-xs">
                                                    Halaman sampul custom branding perusahaan, foto produk, atau pesan korporat.
                                                </p>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="!posCalSheets[posCalPage]?.isCover">
                                        <div class="p-2.5 sm:p-3.5 flex-1 flex flex-col justify-between gap-2.5">
                                            <div class="relative flex-1 min-h-[110px] rounded-xl border border-dashed border-slate-300 dark:border-[#4b6ba8] bg-slate-50/60 dark:bg-white/[0.02] px-3 py-3 flex flex-col items-center justify-center text-center">
                                                <span class="absolute top-2 right-2.5 text-[9px] font-semibold text-slate-400 dark:text-[#9fb0d0]"
                                                    x-text="posPreviewPayload.calWidth + ' × ' + posPreviewPayload.calHeight + ' cm'"></span>
                                                <div class="text-[11px] font-bold text-slate-700 dark:text-white flex items-center justify-center gap-1.5">
                                                    <i class="bi bi-card-image text-accent"></i>
                                                    <span>Area Gambar / Branding Perusahaan</span>
                                                </div>
                                                <p class="text-[10px] text-slate-400 dark:text-[#9fb0d0] mt-0.5">
                                                    Desain foto custom, logo &amp; kontak perusahaan Anda
                                                </p>
                                            </div>
                                            <div class="grid gap-1.5 sm:gap-2 shrink-0"
                                                :class="(posCalSheets[posCalPage]?.months?.length || 1) === 1 ? 'grid-cols-1' : ((posCalSheets[posCalPage]?.months?.length || 1) === 2 ? 'grid-cols-2' : ((posCalSheets[posCalPage]?.months?.length || 1) === 3 ? 'grid-cols-3' : ((posCalSheets[posCalPage]?.months?.length || 1) === 4 ? 'grid-cols-2' : ((posCalSheets[posCalPage]?.months?.length || 1) === 6 ? 'grid-cols-2 sm:grid-cols-3' : 'grid-cols-3 sm:grid-cols-4'))))">
                                                <template x-for="mName in (posCalSheets[posCalPage]?.months || [])" :key="mName">
                                                    <div class="rounded-lg border border-slate-200 dark:border-[#2e4c84] bg-white/80 dark:bg-white/[0.02] p-2 flex flex-col justify-between">
                                                        <div class="text-[10px] font-extrabold text-accent uppercase text-center border-b border-slate-200 dark:border-[#2e4c84] pb-1 mb-1" x-text="mName"></div>
                                                        <div class="grid grid-cols-7 gap-0.5 text-center text-[7.5px] font-semibold mb-0.5">
                                                            <span class="text-red-500">Min</span>
                                                            <span class="text-slate-400 dark:text-[#9fb0d0]">Sen</span>
                                                            <span class="text-slate-400 dark:text-[#9fb0d0]">Sel</span>
                                                            <span class="text-slate-400 dark:text-[#9fb0d0]">Rab</span>
                                                            <span class="text-slate-400 dark:text-[#9fb0d0]">Kam</span>
                                                            <span class="text-slate-400 dark:text-[#9fb0d0]">Jum</span>
                                                            <span class="text-slate-400 dark:text-[#9fb0d0]">Sab</span>
                                                        </div>
                                                        <div class="grid grid-cols-7 gap-0.5 text-center text-[8px] text-slate-600 dark:text-slate-300/90">
                                                            <template x-for="d in 28" :key="d">
                                                                <span :class="(d % 7 === 1) ? 'text-red-500 font-bold' : ''" x-text="d"></span>
                                                            </template>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <!-- Desk Stand for Kalender Meja -->
                                <div x-show="posPreviewPayload.calendarType === 'meja'"
                                    class="w-[92%] py-1 px-2 rounded-b-xl border-2 border-t-0 border-slate-300 dark:border-[#4b6ba8] text-center"
                                    :class="posPreviewPayload.supportType === 'hardcover_polos' ? 'bg-slate-800 text-slate-200 dark:bg-[#081020]' : 'bg-slate-200/80 dark:bg-[#1d3563] text-slate-600 dark:text-slate-200'">
                                    <span class="text-[9px] font-bold tracking-wide"
                                        x-text="posPreviewPayload.supportType === 'hardcover_polos' ? 'Dudukan Hardcover · Linen Hitam Polos' : 'Dudukan Karton Boot · Printing Full Color'"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Sheet Jump Pills -->
                        <div>
                            <p class="text-[11px] font-bold text-slate-500 dark:text-slate-300 mb-2">Pilih cepat lembar:</p>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="(sh, sIdx) in posCalSheets" :key="'pill-' + sIdx">
                                    <button type="button" @click="posCalPage = sIdx"
                                        class="px-2.5 py-1 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                                        :class="posCalPage === sIdx ? 'bg-accent/15 border-accent text-accent' : 'bg-slate-50 dark:bg-white/[0.04] border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-300 hover:border-accent/50'"
                                        x-text="(sIdx + 1) + '. ' + sh.shortLabel"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="px-5 py-3 border-t border-slate-200 dark:border-white/10 flex flex-wrap items-center justify-between gap-2 shrink-0">
                <p class="text-[11px] text-slate-500 dark:text-slate-300/80"
                    x-text="posPreviewPayload?.kind === 'calendar' ? 'Ilustrasi struktur halaman membantu membayangkan isi tiap lembar & finishing fisik kalender.' : 'Ilustrasi imposisi mengikuti ukuran cetak dan jumlah up dari data master.'"></p>
                <button type="button" @click="posPreviewOpen = false"
                    class="px-4 py-2 rounded-xl bg-accent text-white text-xs font-bold cursor-pointer ml-auto">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function posKioskApp() {
            return {
                dark: true,
                clockText: '',
                activeCategory: 'all',
                searchQuery: '',
                selectedProduct: null,
                editingCartUid: null,
                sampleQty: 1,
                showReceiptModal: false,
                cart: [],
                cartSeq: 1,
                slideIndices: {},
                hoveredId: null,
                modalSlide: 0,
                zoomOpen: false,
                zoomSlide: 0,
                posPreviewOpen: false,
                posPreviewPayload: null,
                posPreviewTitle: '',
                posCalPage: 0,
                posA3Page: 0,
                guestName: '',
                guestPhone: '',
                cetakiaCustomerId: '',
                cetakiaCustomerCode: '',
                salesUsers: @json($salesUsers ?? []),
                cetakiaUserId: @json($salesUsers[0]['id'] ?? ''),
                salesQuery: @json(isset($salesUsers[0]) ? ($salesUsers[0]['name'] . ' (' . ($salesUsers[0]['role_name'] ?? $salesUsers[0]['role'] ?? 'Sales') . ')') : ''),
                salesDropdownOpen: false,
                sendingQuotation: false,
                quotationFeedback: { type: '', message: '', code: '' },
                copiedQuotationCode: false,
                refreshingData: false,
                refreshSuccessFlash: false,
                canInstallPwa: false,
                isStandalonePwa: window.matchMedia?.('(display-mode: standalone)').matches || window.navigator.standalone === true,
                deferredPwaPrompt: null,
                cetakiaTerms: '0',
                billTo: '',
                shipTo: '',
                copiedAddress: false,
                custDropdownOpen: false,
                custResults: [],
                custLoading: false,
                custPage: 1,
                custHasMore: false,
                custSearchTimer: null,
                copiedBank: '',
                qrisModalOpen: false,
                receiptCode: '#POS-' + String(Math.floor(100 + Math.random() * 900)),
                merchPricing: @json($merchPricing ?? []),
                displayMaster: @json($displayMasterData ?? []),
                csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                brochurePresets: [
                    { label: '100 lbr', type: 'pieces', qty: 100 },
                    { label: '250 lbr', type: 'pieces', qty: 250 },
                    { label: '1 Rim (500 lbr)', type: 'rims', qty: 1 },
                    { label: '2 Rim (1.000 lbr)', type: 'rims', qty: 2 },
                    { label: '3 Rim', type: 'rims', qty: 3 },
                    { label: '5 Rim', type: 'rims', qty: 5 }
                ],
                displayForm: {
                    qty: 1,
                    notes: '',
                    brochureProductId: null,
                    brochureMaterialId: null,
                    brochureSides: 1,
                    brochureQty: 100,
                    brochureQtyType: 'pieces',
                    calendarType: 'dinding',
                    calendarProductId: null,
                    calendarMaterialId: null,
                    calendarSizeSearch: '',
                    calendarLeaf: 7,
                    calendarLam: 'none',
                    calendarFinishing: 'auto',
                    calendarSupportType: 'printing_fc',
                    calendarBoardType: 'boot_30',
                    lfMaterials: [],
                    lfMaterialsLoading: false,
                    lfMaterialSearch: '',
                    lfMaterialId: null,
                    lfConfigId: '',
                    lfComponentId: '',
                    lfComponentType: '',
                    lfLaminations: [],
                    lfLaminationId: 'none',
                    lfLamSizes: [],
                    lfLamSizeId: '',
                    a3Materials: [],
                    a3MaterialsLoading: false,
                    a3MaterialId: null,
                    a3PrintSide: '1',
                    a3SheetLoading: false,
                    a3SheetMaterials: [],
                    a3SheetCategories: [],
                    a3SheetCategoryFilter: 'all',
                    a3SheetMaterialSearch: '',
                    a3SheetLaminations: [],
                    a3SheetCuttings: [],
                    a3SheetMode: 'layout',
                    a3SheetPrintSide: '1',
                    a3SheetMaterialId: null,
                    a3SheetQty: 10,
                    a3SheetLamination: 'none',
                    a3SheetCutting: 'none',
                    a3SheetPotongOverride: '',
                    a3SheetSizes: [{ length: 9, width: 5.5, qty: 100 }],
                    lfRollMaterialSizes: [],
                    lfRollMaterialSizesLoading: false,
                    lfRollMaterialSizeId: null,
                    lfRollSizes: [{ length: 200, width: 100, qty: 1 }]
                },
                displayCalc: { loading: false, subtotal: 0, meta: '', specs: '', unit: 'pcs', qty: 1, error: '', previewPayload: null, previewSummary: '' },
                displayCalcTimer: null,
                displayCalcSeq: 0,
                displayCalcAbort: null,
                posOptionsCache: {},
                posCalcCache: {},
                notaSizes: [
                    { code: '1/4', label: '1/4 Folio', books: 40 },
                    { code: '1/3', label: '1/3 Folio', books: 30 },
                    { code: '1/2', label: '1/2 Folio', books: 20 },
                    { code: '1', label: '1 Folio', books: 10 },
                ],
                merchForm: {
                    qty: 10,
                    notes: '',
                    lanyardWidth: '2cm',
                    lanyardPkg: 'set',
                    nametagCode: 'resin',
                    nametagFastener: 'magnet',
                    plakatMaterial: 'akrilik',
                    plakatThickness: '3mm',
                    plakatBase: 'akrilik',
                    plakatBox: 'box',
                    plakatDesign: false,
                    notaPaper: 'ncr',
                    notaPly: 2,
                    notaInk: 1,
                    notaSize: '1/4',
                    notaNumerator: false,
                    notaDesign: false,
                    mugPrint: 'Full Wrap (20×8.5 cm)',
                    mugPkg: 'Box Putih Individual',
                    pvcType: 'ID Card Karyawan',
                    pvcHole: 'Tanpa Lubang',
                    pvcSide: '2 Sisi Bolak-Balik',
                    akrilikVariant: 'gantungan_1muka'
                },

                categories: @json($posCategories ?? []),

                products: @json($posProducts ?? []),

                initApp() {
                    this.initPwa();
                    this.restoreOrderState();
                    this.syncTheme();
                    this.updateClock();
                    this.$watch('cart', () => this.saveOrderState());
                    this.$watch('receiptCode', () => this.saveOrderState());
                    this.$watch('guestName', () => this.saveOrderState());
                    this.$watch('guestPhone', () => this.saveOrderState());
                    this.$watch('cetakiaCustomerId', () => this.saveOrderState());
                    this.$watch('cetakiaUserId', () => this.saveOrderState());
                    this.$watch('salesQuery', () => this.saveOrderState());
                    this.$watch('cetakiaTerms', () => this.saveOrderState());
                    this.$watch('billTo', () => this.saveOrderState());
                    this.$watch('shipTo', () => this.saveOrderState());
                    window.addEventListener('pagehide', () => this.saveOrderState());
                    window.addEventListener('beforeunload', () => this.saveOrderState());
                    window.addEventListener('storage', (e) => {
                        if (e.key === 'pos_kiosk_order_state_v1') {
                            if (!e.newValue) {
                                this.cart = [];
                                this.cartSeq = 1;
                                this.guestName = '';
                                this.guestPhone = '';
                            } else {
                                this.restoreOrderState();
                            }
                        }
                    });
                    setInterval(() => this.updateClock(), 30000);
                    setInterval(() => this.refreshCsrfToken(), 30 * 60 * 1000);
                    document.addEventListener('visibilitychange', () => {
                        if (document.visibilityState === 'visible') {
                            this.refreshCsrfToken();
                        }
                    });
                    setInterval(() => {
                        if (document.visibilityState !== 'visible' || this.selectedProduct !== null || this.showReceiptModal) return;
                        this.filteredProducts.forEach(p => {
                            if (p.images && p.images.length > 1 && this.hoveredId !== p.id) {
                                const cur = this.slideIndices[p.id] || 0;
                                this.slideIndices[p.id] = (cur + 1) % p.images.length;
                            }
                        });
                    }, 6000);
                },

                async refreshCsrfToken() {
                    try {
                        const res = await fetch(`{{ route('pos_csrf_token') }}`, {
                            method: 'GET',
                            credentials: 'same-origin',
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (!res.ok) return null;
                        const data = await res.json();
                        if (data && data.token) {
                            this.csrfToken = data.token;
                            const meta = document.querySelector('meta[name="csrf-token"]');
                            if (meta) meta.setAttribute('content', data.token);
                            return data.token;
                        }
                    } catch (e) {}
                    return null;
                },

                async posFetchJson(url) {
                    if (Object.prototype.hasOwnProperty.call(this.posOptionsCache, url)) {
                        return this.posOptionsCache[url];
                    }
                    const res = await fetch(url, {
                        method: 'GET',
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const raw = await res.text();
                    let json = {};
                    try { json = raw ? JSON.parse(raw) : {}; } catch (e) { json = {}; }
                    if (res.ok && json && typeof json === 'object') {
                        this.posOptionsCache[url] = json;
                    }
                    return json;
                },

                async posPostJson(url, payload, signal = null, _retried = false) {
                    const res = await fetch(url, {
                        method: 'POST',
                        credentials: 'same-origin',
                        signal: signal || undefined,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': this.csrfToken
                        },
                        body: JSON.stringify(payload)
                    });

                    if (res.status === 419 && !_retried) {
                        await this.refreshCsrfToken();
                        return this.posPostJson(url, payload, signal, true);
                    }

                    const raw = await res.text();
                    let data = {};
                    try { data = raw ? JSON.parse(raw) : {}; } catch (e) { data = {}; }
                    return { res, data };
                },

                copyBankNumber(bank, number) {
                    const markCopied = () => {
                        this.copiedBank = bank;
                        setTimeout(() => {
                            if (this.copiedBank === bank) this.copiedBank = '';
                        }, 1800);
                    };
                    if (navigator.clipboard?.writeText) {
                        navigator.clipboard.writeText(number).then(markCopied).catch(markCopied);
                    } else {
                        markCopied();
                    }
                },

                saveOrderState() {
                    try {
                        localStorage.setItem('pos_kiosk_order_state_v1', JSON.stringify({
                            cart: this.cart,
                            cartSeq: this.cartSeq,
                            receiptCode: this.receiptCode,
                            guestName: this.guestName,
                            guestPhone: this.guestPhone,
                            cetakiaCustomerId: this.cetakiaCustomerId,
                            cetakiaCustomerCode: this.cetakiaCustomerCode,
                            cetakiaUserId: this.cetakiaUserId,
                            salesQuery: this.salesQuery,
                            cetakiaTerms: this.cetakiaTerms,
                            billTo: this.billTo,
                            shipTo: this.shipTo
                        }));
                    } catch (e) {}
                },

                restoreOrderState() {
                    try {
                        const raw = localStorage.getItem('pos_kiosk_order_state_v1');
                        if (!raw) return;
                        const data = JSON.parse(raw);
                        if (!data || typeof data !== 'object') return;
                        if (Array.isArray(data.cart)) {
                            this.cart = data.cart;
                            const maxUid = data.cart.reduce((m, it) => Math.max(m, Number(it?.uid) || 0), 0);
                            this.cartSeq = Math.max(Number(data.cartSeq) || 1, maxUid + 1);
                        }
                        if (typeof data.receiptCode === 'string' && data.receiptCode.trim()) {
                            this.receiptCode = data.receiptCode;
                        }
                        if (typeof data.guestName === 'string') {
                            this.guestName = data.guestName;
                        }
                        if (typeof data.guestPhone === 'string') {
                            this.guestPhone = data.guestPhone;
                        }
                        if (typeof data.cetakiaCustomerId === 'string') {
                            this.cetakiaCustomerId = data.cetakiaCustomerId;
                        }
                        if (typeof data.cetakiaCustomerCode === 'string') {
                            this.cetakiaCustomerCode = data.cetakiaCustomerCode;
                        }
                        if (typeof data.cetakiaUserId === 'string' && data.cetakiaUserId) {
                            this.cetakiaUserId = data.cetakiaUserId;
                        }
                        if (typeof data.salesQuery === 'string' && data.salesQuery) {
                            this.salesQuery = data.salesQuery;
                        }
                        if (typeof data.cetakiaTerms === 'string') {
                            this.cetakiaTerms = data.cetakiaTerms;
                        }
                        if (typeof data.billTo === 'string') {
                            this.billTo = data.billTo;
                        }
                        if (typeof data.shipTo === 'string') {
                            this.shipTo = data.shipTo;
                        }
                    } catch (e) {}
                },

                get filteredSalesUsers() {
                    const list = Array.isArray(this.salesUsers) ? this.salesUsers : [];
                    const q = (this.salesQuery || '').trim().toLowerCase();
                    if (!q) return list;
                    const selected = list.find(s => String(s.id) === String(this.cetakiaUserId));
                    const selectedLabel = selected ? `${selected.name} (${selected.role_name || selected.role || 'Sales'})`.toLowerCase() : '';
                    if (selectedLabel && q === selectedLabel) return list;
                    return list.filter(s => {
                        const name = String(s.name || '').toLowerCase();
                        const role = String(s.role_name || s.role || '').toLowerCase();
                        return name.includes(q) || role.includes(q);
                    });
                },

                onSalesInput() {
                    this.cetakiaUserId = '';
                    this.salesDropdownOpen = true;
                },

                selectSalesUser(sales) {
                    this.cetakiaUserId = String(sales.id || '');
                    this.salesQuery = `${sales.name} (${sales.role_name || sales.role || 'Sales'})`;
                    this.salesDropdownOpen = false;
                },

                clearSalesSelection() {
                    this.cetakiaUserId = '';
                    this.salesQuery = '';
                    this.salesDropdownOpen = true;
                },

                async submitCetakiaQuotation() {
                    if (this.sendingQuotation) return;
                    if (!this.cart || this.cart.length === 0) {
                        this.quotationFeedback = { type: 'error', message: 'Keranjang pesanan masih kosong.', code: '' };
                        return;
                    }
                    if (!this.cetakiaCustomerId) {
                        this.quotationFeedback = { type: 'error', message: 'Pilih Pelanggan Cetakia terlebih dahulu dari dropdown pencarian.', code: '' };
                        return;
                    }
                    if (!this.cetakiaUserId) {
                        this.quotationFeedback = { type: 'error', message: 'Pilih Sales / PIC Penanggung Jawab terlebih dahulu.', code: '' };
                        return;
                    }
                    const bill = (this.billTo || '').trim();
                    const ship = (this.shipTo || '').trim();
                    if (!bill || !ship) {
                        this.quotationFeedback = { type: 'error', message: 'Alamat Penagihan (Bill To) dan Pengiriman (Ship To) wajib diisi.', code: '' };
                        return;
                    }

                    this.sendingQuotation = true;
                    this.quotationFeedback = { type: '', message: '', code: '' };

                    const dates = this.getDefaultQuotationDates();
                    const selectedSales = (this.salesUsers || []).find(s => String(s.id) === String(this.cetakiaUserId));
                    const salesName = selectedSales ? String(selectedSales.name || '') : (this.salesQuery || '').trim();

                    const mappedItems = this.cart.map(it => {
                        const rawName = String(it.name || 'Produk Cetak');
                        const specsStr = String(it.specs || rawName);
                        const specsLower = specsStr.toLowerCase();
                        const lowerCtx = (rawName + ' ' + specsStr + ' ' + (it.tag || '')).toLowerCase();
                        let itemName = rawName;
                        if (it.previewPayload?.kind === 'calendar' || lowerCtx.includes('kalender') || lowerCtx.includes('calendar')) {
                            const calType = it.previewPayload?.calendarType;
                            if (calType === 'meja') {
                                itemName = 'Desk Calendar';
                            } else if (calType === 'dinding') {
                                itemName = 'Wall Calendar';
                            } else {
                                itemName = (specsLower.includes('kalender meja') || specsLower.includes('desk calendar'))
                                    ? 'Desk Calendar'
                                    : 'Wall Calendar';
                            }
                        }
                        const firstSpec = specsStr.split('·')[0]?.trim() || rawName;
                        const qtyVal = Math.max(0.01, Number(it.qty) || 1);
                        const amountVal = Math.round((Number(it.subtotal) || 0) * 100) / 100;
                        const priceVal = Math.round((amountVal / qtyVal) * 100) / 100;

                        return {
                            type: 'product',
                            item: itemName,
                            material_name: firstSpec,
                            category: String(it.tag || ''),
                            description: specsStr,
                            unit: String(it.unit || 'pcs'),
                            qty: qtyVal,
                            price: priceVal,
                            amount: amountVal,
                            technical_details: it
                        };
                    });

                    try {
                        const { res, data } = await this.posPostJson(`{{ route('pos_cetakia_quotation_store') }}`, {
                            customer_id: this.cetakiaCustomerId,
                            customer_name: (this.guestName || '').trim() || 'Pelanggan Cetakia',
                            customer_phone: (this.guestPhone || '').trim() || null,
                            user_id: this.cetakiaUserId,
                            sales_name: salesName,
                            quotation_date: dates.quotation_date,
                            quotation_expired: dates.quotation_expired,
                            bill_to: bill,
                            ship_to: ship,
                            terms: parseInt(this.cetakiaTerms || '0', 10) || 0,
                            notes: `POS Self-Order (${this.receiptCode})`,
                            estimation_type: 'multi_product',
                            price_type: 'general',
                            sub_total: this.cartTotal,
                            discount_enabled: false,
                            tax_enabled: false,
                            grand_total: this.cartTotal,
                            items: mappedItems
                        });

                        if (res.ok && data.success) {
                            const qCode = data?.data?.quotation_code || data?.data?.quotation?.quotation_code || data?.estimation_code || 'Berhasil';
                            this.quotationFeedback = {
                                type: 'success',
                                message: 'Pesanan POS berhasil dikirim ke Quotation Cetakia.',
                                code: qCode
                            };
                        } else {
                            this.quotationFeedback = {
                                type: 'error',
                                message: data?.message || 'Gagal mengirim quotation ke Cetakia. Periksa kembali data Anda.',
                                code: ''
                            };
                        }
                    } catch (e) {
                        this.quotationFeedback = {
                            type: 'error',
                            message: 'Terjadi gangguan koneksi saat mengirim ke Cetakia.',
                            code: ''
                        };
                    } finally {
                        this.sendingQuotation = false;
                    }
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
                    clearTimeout(this.custSearchTimer);
                    this.custSearchTimer = setTimeout(() => {
                        this.fetchCetakiaCustomers(1, false);
                    }, 260);
                },

                async fetchCetakiaCustomers(page = 1, append = false) {
                    this.custLoading = true;
                    this.custPage = page;
                    try {
                        const q = encodeURIComponent((this.guestName || '').trim());
                        const res = await fetch(`{{ route('pos_cetakia_customers') }}?page=${page}&limit=25&keyword=${q}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        const rows = Array.isArray(data.results) ? data.results : [];
                        this.custResults = append ? [...this.custResults, ...rows] : rows;
                        this.custHasMore = Boolean(data.pagination?.more);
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
                    this.guestName = String(cust.name || '');
                    const fallbackAddr = String(cust.bill_to || '').trim() || this.guestName;
                    this.billTo = fallbackAddr;
                    this.shipTo = String(cust.ship_to || '').trim() || fallbackAddr;
                    this.custDropdownOpen = false;
                },

                clearCustomerSelection() {
                    this.cetakiaCustomerId = '';
                    this.cetakiaCustomerCode = '';
                    this.guestName = '';
                    this.billTo = '';
                    this.shipTo = '';
                    this.fetchCetakiaCustomers(1, false);
                },

                copyBillToShipTo() {
                    this.shipTo = this.billTo;
                    this.copiedAddress = true;
                    setTimeout(() => {
                        this.copiedAddress = false;
                    }, 1400);
                },

                getDefaultQuotationDates() {
                    const today = new Date();
                    const exp = new Date(today.getTime() + 30 * 24 * 60 * 60 * 1000);
                    const fmt = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
                    return {
                        quotation_date: fmt(today),
                        quotation_expired: fmt(exp),
                    };
                },

                getSlideIndex(prod) {
                    return this.slideIndices[prod.id] || 0;
                },

                setSlideIndex(prodId, idx) {
                    this.slideIndices[prodId] = idx;
                },

                syncTheme() {
                    document.documentElement.classList.toggle('dark', this.dark);
                    const themeMeta = document.getElementById('posThemeColorMeta');
                    if (themeMeta) {
                        themeMeta.setAttribute('content', this.dark ? '#16294d' : '#ffffff');
                    }
                    const faviconEl = document.getElementById('posFavicon');
                    if (faviconEl) {
                        faviconEl.setAttribute('href', this.dark ? '/images/icons/pos-favicon-dark.png' : '/images/icons/pos-favicon-light.png');
                    }
                },

                toggleTheme() {
                    this.dark = !this.dark;
                    this.syncTheme();
                },

                toggleFullscreen() {
                    if (!document.fullscreenElement) {
                        document.documentElement.requestFullscreen?.().catch(() => {});
                    } else {
                        document.exitFullscreen?.().catch(() => {});
                    }
                },

                initPwa() {
                    window.addEventListener('beforeinstallprompt', (e) => {
                        e.preventDefault();
                        this.deferredPwaPrompt = e;
                        this.canInstallPwa = true;
                    });
                    window.addEventListener('appinstalled', () => {
                        this.deferredPwaPrompt = null;
                        this.canInstallPwa = false;
                        this.isStandalonePwa = true;
                    });
                    if ('serviceWorker' in navigator) {
                        navigator.serviceWorker.register('/sw-pos.js', { scope: '/pos' }).catch(() => {});
                    }
                },

                async installPwa() {
                    if (!this.deferredPwaPrompt) return;
                    this.deferredPwaPrompt.prompt();
                    try {
                        const choice = await this.deferredPwaPrompt.userChoice;
                        if (choice?.outcome === 'accepted') {
                            this.canInstallPwa = false;
                        }
                    } catch (e) {}
                    this.deferredPwaPrompt = null;
                },

                async reloadPage() {
                    if (this.refreshingData) return;
                    this.refreshingData = true;
                    this.saveOrderState();
                    try {
                        this.posOptionsCache = {};
                        this.posCalcCache = {};
                        this.custResults = [];

                        const res = await fetch(`{{ route('pos_refresh_data') }}`, {
                            method: 'GET',
                            credentials: 'same-origin',
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (Array.isArray(data.posProducts)) this.products = data.posProducts;
                            if (Array.isArray(data.posCategories)) this.categories = data.posCategories;
                            if (data.merchPricing && typeof data.merchPricing === 'object') this.merchPricing = data.merchPricing;
                            if (data.displayMasterData && typeof data.displayMasterData === 'object') this.displayMaster = data.displayMasterData;
                            if (Array.isArray(data.salesUsers)) this.salesUsers = data.salesUsers;
                            if (data.csrf_token) {
                                this.csrfToken = data.csrf_token;
                                const meta = document.querySelector('meta[name="csrf-token"]');
                                if (meta) meta.setAttribute('content', data.csrf_token);
                            }
                            this.updateClock();
                            this.refreshSuccessFlash = true;
                            setTimeout(() => { this.refreshSuccessFlash = false; }, 1600);
                        }
                    } catch (e) {
                        await this.refreshCsrfToken();
                    } finally {
                        this.refreshingData = false;
                    }
                },

                copyQuotationCode() {
                    const code = this.quotationFeedback?.code || '';
                    if (!code) return;
                    const mark = () => {
                        this.copiedQuotationCode = true;
                        setTimeout(() => { this.copiedQuotationCode = false; }, 1600);
                    };
                    if (navigator.clipboard?.writeText) {
                        navigator.clipboard.writeText(code).then(mark).catch(mark);
                    } else {
                        mark();
                    }
                },

                updateClock() {
                    const now = new Date();
                    this.clockText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
                },

                get activeCategoryName() {
                    return this.categories.find(c => c.id === this.activeCategory)?.name || 'Semua Produk';
                },

                getCategoryCount(catId) {
                    if (catId === 'all') return this.products.length;
                    return this.products.filter(p => p.category === catId).length;
                },

                get filteredProducts() {
                    const q = this.searchQuery.trim().toLowerCase();
                    return this.products.filter(p => {
                        const matchCat = this.activeCategory === 'all' || p.category === this.activeCategory;
                        const matchQuery = !q || p.name.toLowerCase().includes(q) || p.desc.toLowerCase().includes(q) || p.tag.toLowerCase().includes(q);
                        return matchCat && matchQuery;
                    });
                },

                get cartTotal() {
                    return this.cart.reduce((sum, it) => sum + (Number(it.subtotal) || 0), 0);
                },

                getAkrilikVariantKey(name) {
                    const n = String(name || '').toLowerCase();
                    if (n.includes('standee')) return 'standee';
                    if (n.includes('plastik')) return 'gantungan_plastik';
                    if (n.includes('1 muka')) return 'gantungan_1muka';
                    return 'gantungan_2muka';
                },

                get akrilikVariantOptions() {
                    const list = this.merchPricing.akrilikuv || [];
                    const grp = this.selectedProduct?.akrilik_group || null;
                    let defs = [
                        { key: 'gantungan_1muka', title: 'Gantungan Kunci Acrylic 1 Muka', sub: '1 Muka Akrilik 2 mm · Min. Order 12 pcs', fallback: 'Rp 8.000 – Rp 8.500 / pcs' },
                        { key: 'gantungan_2muka', title: 'Gantungan Kunci Acrylic 2 Muka', sub: '2 Muka Akrilik 2 mm · Min. Order 12 pcs', fallback: 'Rp 8.500 – Rp 10.000 / pcs' },
                        { key: 'gantungan_plastik', title: 'Gantungan Kunci Bahan Plastik', sub: 'Bahan Plastik Custom · Min. Order 12 pcs', fallback: 'Rp 6.500 – Rp 7.500 / pcs' },
                        { key: 'standee', title: 'Standee Mini Akrilik UV', sub: '2 Muka Akrilik 3 mm + Dudukan Meja', fallback: 'Rp 20.000 / pcs' }
                    ];
                    if (grp === 'akrilik') {
                        defs = defs.filter(d => d.key === 'standee');
                    } else if (grp === 'ganci') {
                        defs = defs.filter(d => d.key !== 'standee');
                    }
                    return defs.map(d => {
                        const rows = list.filter(r => this.getAkrilikVariantKey(r.name) === d.key);
                        let priceRange = d.fallback;
                        if (rows.length > 0) {
                            const prices = rows.map(r => Number(r.price) || 0);
                            const minP = Math.min(...prices);
                            const maxP = Math.max(...prices);
                            priceRange = minP === maxP ? `${this.formatRp(minP)} / pcs` : `${this.formatRp(minP)} – ${this.formatRp(maxP)} / pcs`;
                        }
                        return { ...d, priceRange };
                    });
                },

                get activeMerchPresets() {
                    const t = this.selectedProduct?.merch_type;
                    if (t === 'lanyard') return [5, 10, 25, 50, 100];
                    if (t === 'nametag') return [1, 5, 10, 25, 50];
                    if (t === 'plakat') return [1, 2, 5, 10, 25];
                    if (t === 'nota') return [1, 2, 3, 5, 10];
                    if (t === 'mug') return [1, 6, 12, 24, 50];
                    if (t === 'pvccard') return [1, 5, 15, 50, 100];
                    if (t === 'akrilikuv') return this.merchForm.akrilikVariant === 'standee' ? [1, 5, 10, 25, 50] : [12, 13, 24, 25, 50, 100];
                    return [1, 5, 10, 25];
                },

                get activeMerchCalc() {
                    const t = this.selectedProduct?.merch_type;
                    const qty = Math.max(1, parseInt(this.merchForm.qty, 10) || 1);
                    if (!t) return { unitPrice: 0, subtotal: 0, unit: 'pcs', tierLabel: '', specs: '', extraInfo: '' };

                    if (t === 'lanyard') {
                        const rows = (this.merchPricing.lanyard || []).filter(r =>
                            r.width_type === this.merchForm.lanyardWidth && r.package_type === this.merchForm.lanyardPkg
                        );
                        let matched = rows.find(r => qty >= Number(r.min_qty) && (r.max_qty === null || qty <= Number(r.max_qty))) || rows[rows.length - 1];
                        const price = matched ? Number(matched.price) : (this.merchForm.lanyardPkg === 'set' ? 24000 : 15000);
                        const wLabel = this.merchForm.lanyardWidth === '2cm' ? 'Lebar 2.0 cm' : 'Lebar 2.5 cm';
                        const pLabel = this.merchForm.lanyardPkg === 'set' ? '1 Set Lengkap' : 'Tali Saja';
                        return {
                            unitPrice: price,
                            subtotal: price * qty,
                            unit: 'pcs',
                            tierLabel: matched?.tier_label || '',
                            specs: `${wLabel} · ${pLabel}`,
                            extraInfo: ''
                        };
                    }

                    if (t === 'nametag') {
                        const list = this.merchPricing.nametag || [];
                        const item = list.find(r => r.type_code === this.merchForm.nametagCode) || list[0];
                        const price = item ? Number(item.price) : 35000;
                        const fLabel = this.merchForm.nametagFastener === 'magnet' ? 'Magnet Neodymium' : 'Peniti Stainless';
                        return {
                            unitPrice: price,
                            subtotal: price * qty,
                            unit: 'pcs',
                            tierLabel: '',
                            specs: `${item?.name || 'Name Tag'} · ${fLabel}`,
                            extraInfo: ''
                        };
                    }

                    if (t === 'plakat') {
                        const list = this.merchPricing.plakat || [];
                        let item = null;
                        if (this.merchForm.plakatMaterial === 'kayu') {
                            item = list.find(r => r.material_type === 'kayu');
                        } else {
                            item = list.find(r =>
                                r.material_type === 'akrilik' &&
                                r.thickness === this.merchForm.plakatThickness &&
                                r.base_type === this.merchForm.plakatBase &&
                                r.box_type === this.merchForm.plakatBox
                            );
                        }
                        const price = item ? Number(item.price) : 210000;
                        const designFee = this.merchForm.plakatDesign ? 35000 : 0;
                        const spec = this.merchForm.plakatMaterial === 'kayu'
                            ? 'Kayu Solid + Box'
                            : `Akrilik ${this.merchForm.plakatThickness.toUpperCase()} · Dudukan ${this.merchForm.plakatBase === 'hitam' ? 'Hitam' : 'Akrilik'} · ${this.merchForm.plakatBox === 'box' ? 'Dengan Box' : 'Tanpa Box'}`;
                        return {
                            unitPrice: price,
                            subtotal: (price * qty) + designFee,
                            unit: 'pcs',
                            tierLabel: '',
                            specs: spec + (designFee > 0 ? ' + Jasa Desain' : ''),
                            extraInfo: designFee > 0 ? '+ Desain Rp 35.000' : ''
                        };
                    }

                    if (t === 'nota') {
                        const list = this.merchPricing.nota || [];
                        const item = list.find(r =>
                            r.paper_type === this.merchForm.notaPaper &&
                            Number(r.ply_count) === Number(this.merchForm.notaPly) &&
                            Number(r.ink_count) === Number(this.merchForm.notaInk)
                        );
                        const pkgPrice = item ? Number(item.price) : 329000;
                        const designFee = this.merchForm.notaDesign ? 30000 : 0;
                        const szObj = this.notaSizes.find(s => s.code === this.merchForm.notaSize) || this.notaSizes[0];
                        const totalBooks = szObj.books * qty;
                        return {
                            unitPrice: pkgPrice,
                            subtotal: (pkgPrice * qty) + designFee,
                            unit: 'paket',
                            tierLabel: '',
                            specs: `${this.merchForm.notaPaper.toUpperCase()} ${this.merchForm.notaPly} Ply · ${this.merchForm.notaInk} Tinta · ${szObj.label} (${totalBooks} Buku)${this.merchForm.notaNumerator ? ' · Nomorator' : ''}${designFee > 0 ? ' · +Desain' : ''}`,
                            extraInfo: `Total ${totalBooks} Buku`
                        };
                    }

                    if (t === 'mug') {
                        const list = this.merchPricing.mug || [];
                        let matched = list.find(r => qty >= Number(r.min_qty) && (r.max_qty === null || qty <= Number(r.max_qty))) || list[list.length - 1];
                        const price = matched ? Number(matched.price) : 26000;
                        return {
                            unitPrice: price,
                            subtotal: price * qty,
                            unit: 'pcs',
                            tierLabel: matched?.tier_label || '',
                            specs: `${this.merchForm.mugPrint} · ${this.merchForm.mugPkg}`,
                            extraInfo: ''
                        };
                    }

                    if (t === 'pvccard') {
                        const list = this.merchPricing.pvccard || [];
                        let matched = list.find(r => qty >= Number(r.min_qty) && (r.max_qty === null || qty <= Number(r.max_qty))) || list[list.length - 1];
                        const price = matched ? Number(matched.price) : 10000;
                        return {
                            unitPrice: price,
                            subtotal: price * qty,
                            unit: 'pcs',
                            tierLabel: matched?.tier_label || '',
                            specs: `${this.merchForm.pvcType} · ${this.merchForm.pvcSide} · ${this.merchForm.pvcHole}`,
                            extraInfo: ''
                        };
                    }

                    if (t === 'akrilikuv') {
                        const list = this.merchPricing.akrilikuv || [];
                        const candidates = list.filter(r => this.getAkrilikVariantKey(r.name) === this.merchForm.akrilikVariant);
                        const item = candidates.find(r => {
                            const min = parseInt(r.min_qty ?? 1, 10);
                            const max = (r.max_qty !== null && r.max_qty !== undefined && r.max_qty !== '') ? parseInt(r.max_qty, 10) : Infinity;
                            return qty >= min && qty <= max;
                        }) || candidates[candidates.length - 1] || list[0];
                        const price = item ? Number(item.price) : 8000;
                        const minOrder = item ? (parseInt(item.min_order_qty ?? 1, 10) || 1) : 12;
                        const tierStr = item?.tier_label || item?.spec_label || '';
                        return {
                            unitPrice: price,
                            subtotal: price * qty,
                            unit: 'pcs',
                            tierLabel: tierStr,
                            specs: `${item?.name || 'Akrilik UV & Gantungan Kunci'}${tierStr ? ' · ' + tierStr : ''}`,
                            extraInfo: minOrder > 1 ? `Min. Order ${minOrder} pcs` : ''
                        };
                    }

                    return { unitPrice: 0, subtotal: 0, unit: 'pcs', tierLabel: '', specs: '', extraInfo: '' };
                },

                getProductCartCount(prodId) {
                    return this.cart.filter(it => it.productId === prodId).length;
                },

                get cartTotalQty() {
                    return this.cart.reduce((sum, it) => sum + (Number(it.qty) || 0), 0);
                },

                get receiptTimestamp() {
                    const now = new Date();
                    return now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) + ' · ' +
                        now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
                },

                get whatsappCheckoutUrl() {
                    const lines = [
                        `Halo Cipta Grafika, saya ingin memesan melalui POS Kiosk (${this.receiptCode}):`,
                        `Tanggal: ${this.receiptTimestamp}`,
                        this.guestName.trim() ? `Pemesan: ${this.guestName.trim()}` : 'Pemesan: Pelanggan Walk-In',
                        this.guestPhone.trim() ? `No. WA: ${this.guestPhone.trim()}` : null,
                        '',
                        ...this.cart.map((it, i) => `${i + 1}. *${it.name}*\n   ${it.specs}\n   ${it.qty} ${it.unit} = ${this.formatRp(it.subtotal)}`),
                        '',
                        `Total Item: ${this.cart.length} item (${this.cartTotalQty} qty)`,
                        `*Total Estimasi: ${this.formatRp(this.cartTotal)}*`,
                        '',
                        'Mohon info proses selanjutnya. Terima kasih!'
                    ].filter(l => l !== null);
                    return 'https://wa.me/6285212821022?text=' + encodeURIComponent(lines.join('\n'));
                },

                setPlakatThickness(thk) {
                    this.merchForm.plakatThickness = thk;
                    if ((thk === '2mm' || thk === '1cm') && this.merchForm.plakatBase === 'hitam') {
                        this.merchForm.plakatBase = 'akrilik';
                    }
                },

                setNotaPaper(paper) {
                    this.merchForm.notaPaper = paper;
                    if (paper === 'hvs') {
                        this.merchForm.notaPly = 1;
                        if (this.merchForm.notaInk === 3) this.merchForm.notaInk = 1;
                    } else if (this.merchForm.notaPly === 1) {
                        this.merchForm.notaPly = 2;
                    }
                },

                get filteredCalendarProducts() {
                    return (this.displayMaster.calendarProducts || []).filter(p => p.calendar_type === this.displayForm.calendarType);
                },

                get filteredCalendarProductsSearched() {
                    const list = this.filteredCalendarProducts;
                    const q = (this.displayForm.calendarSizeSearch || '').trim().toLowerCase();
                    if (!q) return list;
                    return list.filter(p => ((p.product_name || p.name || '') + ' ' + (p.size_label || '')).toLowerCase().includes(q));
                },

                get filteredA3SheetMaterials() {
                    const list = this.displayForm.a3SheetMaterials || [];
                    const catFilter = String(this.displayForm.a3SheetCategoryFilter || 'all');
                    const q = (this.displayForm.a3SheetMaterialSearch || '').trim().toLowerCase();
                    return list.filter(m => {
                        if (catFilter !== 'all' && String(m.category_id || '') !== catFilter) return false;
                        if (q && !(m.name || '').toLowerCase().includes(q)) return false;
                        return true;
                    });
                },

                get filteredLfMaterials() {
                    const list = this.displayForm.lfMaterials || [];
                    const q = (this.displayForm.lfMaterialSearch || '').trim().toLowerCase();
                    if (!q) return list;
                    return list.filter(m => (m.material_name || m.name || '').toLowerCase().includes(q));
                },

                get visibleCalendarLeafOptions() {
                    const all = [
                        { val: 13, desc: '1 Cover + 12 bln', dindingOnly: false },
                        { val: 12, desc: '1 bln / lbr', dindingOnly: false },
                        { val: 7, desc: '1 Cover + 6 isi', dindingOnly: false },
                        { val: 6, desc: '2 bln / lbr', dindingOnly: false },
                        { val: 4, desc: '3 bln / lbr', dindingOnly: false },
                        { val: 3, desc: '4 bln / lbr', dindingOnly: false },
                        { val: 2, desc: '6 bln / lbr', dindingOnly: true },
                        { val: 1, desc: 'Poster 12 bln', dindingOnly: true }
                    ];
                    return this.displayForm.calendarType === 'meja' ? all.filter(x => !x.dindingOnly) : all;
                },

                get resolvedCalendarFinishingKey() {
                    if (this.displayForm.calendarType === 'meja') return 'spiral_meja';
                    if (this.displayForm.calendarFinishing !== 'auto') return this.displayForm.calendarFinishing;
                    const l = Number(this.displayForm.calendarLeaf) || 7;
                    if (l === 1) return 'mata_itik';
                    if (l >= 12) return 'spiral_hanger';
                    return 'jepit_kaleng';
                },

                get resolvedCalendarFinishingLabel() {
                    const k = this.resolvedCalendarFinishingKey;
                    const suffix = this.displayForm.calendarFinishing === 'auto' ? ' (Auto)' : '';
                    if (k === 'mata_itik') return 'Mata Itik' + suffix;
                    if (k === 'spiral_hanger') return 'Spiral Hanger' + suffix;
                    if (k === 'spiral_meja') return 'Spiral Kawat';
                    return 'Jepit Kaleng' + suffix;
                },

                getCalMaterialHint(name) {
                    const s = String(name || '').toLowerCase();
                    if (s.includes('120')) return 'Tipis & ekonomis · cocok isi bulanan';
                    if (s.includes('150')) return 'Standar kalender dinding populer';
                    if (s.includes('210') || s.includes('230')) return 'Tebal & kokoh · cocok meja/cover';
                    if (s.includes('260')) return 'Tebal premium · standar kalender meja';
                    if (s.includes('310')) return 'Super tebal · eksklusif & kaku';
                    if (s.includes('white') || s.includes('bw')) return 'Tekstur doff elegan · mudah ditulis';
                    return 'Kertas cetak full color';
                },

                setBrochurePreset(preset) {
                    this.displayForm.brochureQtyType = preset.type;
                    this.displayForm.brochureQty = preset.qty;
                    this.scheduleDisplayCalc();
                },

                setCalendarType(t) {
                    this.displayForm.calendarType = t;
                    const list = this.filteredCalendarProducts;
                    this.displayForm.calendarProductId = list[0]?.id || null;
                    if (t === 'meja' && (Number(this.displayForm.calendarLeaf) === 1 || Number(this.displayForm.calendarLeaf) === 2)) {
                        this.displayForm.calendarLeaf = 13;
                    }
                    this.scheduleDisplayCalc();
                },

                async loadDisplayLfOptions(prod, savedDf = null) {
                    this.displayForm.lfMaterialsLoading = true;
                    this.displayForm.lfMaterials = [];
                    this.displayForm.lfMaterialId = null;
                    this.displayForm.lfLaminations = [];
                    this.displayForm.lfLaminationId = 'none';
                    this.displayForm.lfLamSizes = [];
                    this.displayForm.lfLamSizeId = '';
                    const locId = this.displayMaster.location_id || 54;
                    const matParams = new URLSearchParams({
                        location_id: locId,
                        price_type: 'general',
                        category_id: prod.category_id,
                        category_name: 'Display',
                        display_product_id: prod.display_id
                    });
                    const lamParams = new URLSearchParams({
                        location_id: locId,
                        price_type: 'general',
                        category_id: prod.category_id
                    });

                    const [matSettled, lamSettled] = await Promise.allSettled([
                        this.posFetchJson(`{{ route('user_get_materials') }}?${matParams}`),
                        this.posFetchJson(`{{ route('user_get_laminations') }}?${lamParams}`)
                    ]);

                    if (lamSettled.status === 'fulfilled') {
                        const lamJson = lamSettled.value;
                        this.displayForm.lfLaminations = Array.isArray(lamJson.data) ? lamJson.data : (Array.isArray(lamJson) ? lamJson : []);
                    } else {
                        this.displayForm.lfLaminations = [];
                    }

                    if (matSettled.status === 'fulfilled') {
                        const matJson = matSettled.value;
                        this.displayForm.lfMaterials = Array.isArray(matJson.data) ? matJson.data : (Array.isArray(matJson) ? matJson : []);
                        if (this.displayForm.lfMaterials.length > 0) {
                            const matchedMat = (savedDf?.lfMaterialId != null)
                                ? this.displayForm.lfMaterials.find(m => String(m.id) === String(savedDf.lfMaterialId))
                                : null;
                            this.selectDisplayLfMaterial(matchedMat || this.displayForm.lfMaterials[0]);
                        }
                    } else {
                        this.displayCalc.error = 'Gagal memuat material display.';
                    }
                    this.displayForm.lfMaterialsLoading = false;

                    if (savedDf) {
                        this.displayForm.qty = Math.max(1, parseInt(savedDf.qty, 10) || 1);
                        this.displayForm.notes = String(savedDf.notes || '');
                        if (savedDf.lfLaminationId && savedDf.lfLaminationId !== 'none') {
                            await this.selectDisplayLfLamination(savedDf.lfLaminationId, savedDf.lfLamSizeId);
                        } else {
                            this.scheduleDisplayCalc();
                        }
                    }
                },

                selectDisplayLfMaterial(mat) {
                    this.displayForm.lfMaterialId = mat.id;
                    this.displayForm.lfConfigId = mat.configuration_id || '';
                    this.displayForm.lfComponentId = mat.component_id || '';
                    this.displayForm.lfComponentType = mat.component_type || '';
                    this.scheduleDisplayCalc();
                },

                async selectDisplayLfLamination(lamId, preferredLamSizeId = null) {
                    this.displayForm.lfLaminationId = lamId;
                    this.displayForm.lfLamSizes = [];
                    this.displayForm.lfLamSizeId = '';
                    if (lamId !== 'none') {
                        try {
                            const params = new URLSearchParams({
                                location_id: this.displayMaster.location_id || 54,
                                category_id: this.selectedProduct?.category_id || '',
                                price_type: 'general',
                                lamination_id: lamId
                            });
                            const json = await this.posFetchJson(`{{ route('user_get_laminations_sizes') }}?${params}`);
                            this.displayForm.lfLamSizes = Array.isArray(json.data) ? json.data : (Array.isArray(json) ? json : []);
                            if (this.displayForm.lfLamSizes.length > 0) {
                                const matchedSize = (preferredLamSizeId != null && preferredLamSizeId !== '')
                                    ? this.displayForm.lfLamSizes.find(s => String(s.id) === String(preferredLamSizeId))
                                    : null;
                                this.displayForm.lfLamSizeId = matchedSize ? matchedSize.id : this.displayForm.lfLamSizes[0].id;
                            }
                        } catch (e) {}
                    }
                    this.scheduleDisplayCalc();
                },

                addPosLfSizeRow() {
                    this.displayForm.lfRollSizes.push({ length: 100, width: 100, qty: 1 });
                    this.scheduleDisplayCalc();
                },

                removePosLfSizeRow(idx) {
                    if (this.displayForm.lfRollSizes.length <= 1) return;
                    this.displayForm.lfRollSizes.splice(idx, 1);
                    this.scheduleDisplayCalc();
                },

                async loadLfRollOptions(prod, savedDf = null) {
                    this.displayForm.lfMaterialsLoading = true;
                    this.displayForm.lfMaterials = [];
                    this.displayForm.lfMaterialId = null;
                    this.displayForm.lfRollMaterialSizes = [];
                    this.displayForm.lfRollMaterialSizeId = null;
                    this.displayForm.lfLaminations = [];
                    this.displayForm.lfLaminationId = 'none';
                    this.displayForm.lfLamSizes = [];
                    this.displayForm.lfLamSizeId = '';
                    const locId = this.displayMaster.location_id || 54;
                    const matParams = new URLSearchParams({
                        location_id: locId,
                        price_type: 'general',
                        category_id: prod.category_id
                    });
                    const lamParams = new URLSearchParams({
                        location_id: locId,
                        price_type: 'general',
                        category_id: prod.category_id
                    });

                    const [matSettled, lamSettled] = await Promise.allSettled([
                        this.posFetchJson(`{{ route('user_get_materials') }}?${matParams}`),
                        this.posFetchJson(`{{ route('user_get_laminations') }}?${lamParams}`)
                    ]);

                    if (lamSettled.status === 'fulfilled') {
                        const lamJson = lamSettled.value;
                        this.displayForm.lfLaminations = Array.isArray(lamJson.data) ? lamJson.data : (Array.isArray(lamJson) ? lamJson : []);
                    }

                    if (matSettled.status === 'fulfilled') {
                        const matJson = matSettled.value;
                        this.displayForm.lfMaterials = Array.isArray(matJson.data) ? matJson.data : (Array.isArray(matJson) ? matJson : []);
                        this.displayForm.lfMaterialsLoading = false;
                        if (this.displayForm.lfMaterials.length > 0) {
                            const matchedMat = (savedDf?.lfMaterialId != null)
                                ? this.displayForm.lfMaterials.find(m => String(m.id) === String(savedDf.lfMaterialId))
                                : null;
                            await this.selectLfRollMaterial(matchedMat || this.displayForm.lfMaterials[0], savedDf?.lfRollMaterialSizeId || null);
                        }
                    } else {
                        this.displayForm.lfMaterialsLoading = false;
                        this.displayCalc.error = 'Gagal memuat material Large Format.';
                    }

                    if (savedDf) {
                        this.displayForm.notes = String(savedDf.notes || '');
                        if (Array.isArray(savedDf.lfRollSizes) && savedDf.lfRollSizes.length > 0) {
                            this.displayForm.lfRollSizes = JSON.parse(JSON.stringify(savedDf.lfRollSizes));
                        }
                        if (savedDf.lfLaminationId && savedDf.lfLaminationId !== 'none') {
                            await this.selectDisplayLfLamination(savedDf.lfLaminationId, savedDf.lfLamSizeId);
                        } else {
                            this.scheduleDisplayCalc();
                        }
                    }
                },

                async selectLfRollMaterial(mat, preferredSizeId = null) {
                    this.displayForm.lfMaterialId = mat.id;
                    this.displayForm.lfRollMaterialSizes = [];
                    this.displayForm.lfRollMaterialSizeId = null;
                    this.displayForm.lfRollMaterialSizesLoading = true;
                    try {
                        const params = new URLSearchParams({
                            location_id: this.displayMaster.location_id || 54,
                            category_id: this.selectedProduct?.category_id || '',
                            material_id: mat.id
                        });
                        const json = await this.posFetchJson(`{{ route('user_get_material_sizes') }}?${params}`);
                        this.displayForm.lfRollMaterialSizes = Array.isArray(json.data) ? json.data : (Array.isArray(json) ? json : []);
                        if (this.displayForm.lfRollMaterialSizes.length > 0) {
                            const matchedSize = (preferredSizeId != null)
                                ? this.displayForm.lfRollMaterialSizes.find(s => String(s.id) === String(preferredSizeId))
                                : null;
                            this.displayForm.lfRollMaterialSizeId = matchedSize ? matchedSize.id : this.displayForm.lfRollMaterialSizes[0].id;
                            this.scheduleDisplayCalc();
                        }
                    } catch (e) {
                        this.displayCalc.error = 'Gagal memuat ukuran lebar roll.';
                    } finally {
                        this.displayForm.lfRollMaterialSizesLoading = false;
                    }
                },

                addPosA3SizeRow() {
                    this.displayForm.a3SheetSizes.push({ length: 10, width: 7, qty: 50 });
                    this.scheduleDisplayCalc();
                },

                removePosA3SizeRow(idx) {
                    if (this.displayForm.a3SheetSizes.length <= 1) return;
                    this.displayForm.a3SheetSizes.splice(idx, 1);
                    this.scheduleDisplayCalc();
                },

                async loadA3PlusSheetOptions(prod, savedDf = null) {
                    this.displayForm.a3SheetLoading = true;
                    this.displayForm.a3SheetMaterials = [];
                    this.displayForm.a3SheetCategories = [];
                    this.displayForm.a3SheetCategoryFilter = 'all';
                    this.displayForm.a3SheetMaterialSearch = '';
                    this.displayForm.a3SheetLaminations = [];
                    this.displayForm.a3SheetCuttings = [];
                    this.displayForm.a3SheetMaterialId = null;
                    try {
                        const catIdsParam = Array.isArray(prod.category_ids) && prod.category_ids.length
                            ? prod.category_ids.join(',')
                            : (prod.category_id || '');
                        const params = new URLSearchParams({
                            sample_product_id: prod.sample_product_id || '',
                            category_id: prod.category_id || '',
                            category_ids: catIdsParam,
                            engine_id: prod.engine_id || ''
                        });
                        const json = await this.posFetchJson(`{{ route('pos_a3plus_options') }}?${params}`);
                        this.displayForm.a3SheetMaterials = Array.isArray(json.materials) ? json.materials : [];
                        this.displayForm.a3SheetCategories = Array.isArray(json.categories) ? json.categories : [];
                        this.displayForm.a3SheetCategoryFilter = this.displayForm.a3SheetCategories.length > 1
                            ? String(this.displayForm.a3SheetCategories[0].id)
                            : 'all';
                        this.displayForm.a3SheetLaminations = Array.isArray(json.laminations) ? json.laminations : [];
                        this.displayForm.a3SheetCuttings = Array.isArray(json.cuttings) ? json.cuttings : [];
                        if (this.displayForm.a3SheetMaterials.length > 0) {
                            const matchedMat = (savedDf?.a3SheetMaterialId != null)
                                ? this.displayForm.a3SheetMaterials.find(m => String(m.id) === String(savedDf.a3SheetMaterialId))
                                : null;
                            this.displayForm.a3SheetMaterialId = matchedMat ? matchedMat.id : this.displayForm.a3SheetMaterials[0].id;
                            if (matchedMat && this.displayForm.a3SheetCategories.length > 1 && matchedMat.category_id) {
                                this.displayForm.a3SheetCategoryFilter = String(matchedMat.category_id);
                            }
                        }
                        if (savedDf) {
                            this.displayForm.a3SheetMode = savedDf.a3SheetMode || 'layout';
                            this.displayForm.a3SheetPrintSide = String(savedDf.a3SheetPrintSide || '1');
                            this.displayForm.a3SheetQty = Math.max(1, parseInt(savedDf.a3SheetQty, 10) || 10);
                            this.displayForm.a3SheetLamination = savedDf.a3SheetLamination || 'none';
                            this.displayForm.a3SheetCutting = prod.disable_cutting ? 'none' : (savedDf.a3SheetCutting || 'none');
                            this.displayForm.a3SheetPotongOverride = savedDf.a3SheetPotongOverride || '';
                            this.displayForm.notes = String(savedDf.notes || '');
                            if (Array.isArray(savedDf.a3SheetSizes) && savedDf.a3SheetSizes.length > 0) {
                                this.displayForm.a3SheetSizes = JSON.parse(JSON.stringify(savedDf.a3SheetSizes));
                            }
                        } else if (prod.disable_cutting) {
                            this.displayForm.a3SheetCutting = 'none';
                        }
                        if (this.displayForm.a3SheetMaterialId) {
                            this.scheduleDisplayCalc();
                        }
                    } catch (err) {
                        this.displayCalc.error = 'Gagal memuat opsi Digital Print A3+.';
                    } finally {
                        this.displayForm.a3SheetLoading = false;
                    }
                },

                async loadDisplayA3Options(prod, savedDf = null) {
                    this.displayForm.a3MaterialsLoading = true;
                    this.displayForm.a3Materials = [];
                    this.displayForm.a3MaterialId = null;
                    try {
                        const params = new URLSearchParams({
                            location_id: this.displayMaster.location_id || 54,
                            price_type: 'general',
                            category_id: prod.category_id,
                            display_product_id: prod.display_id,
                            print_color: 'fc'
                        });
                        const json = await this.posFetchJson(`{{ route('user_get_materials_a3plus') }}?${params}`);
                        this.displayForm.a3Materials = Array.isArray(json.data) ? json.data : (Array.isArray(json) ? json : []);
                        if (this.displayForm.a3Materials.length > 0) {
                            const matchedMat = (savedDf?.a3MaterialId != null)
                                ? this.displayForm.a3Materials.find(m => String(m.id) === String(savedDf.a3MaterialId))
                                : null;
                            this.displayForm.a3MaterialId = matchedMat ? matchedMat.id : this.displayForm.a3Materials[0].id;
                        }
                        if (savedDf) {
                            this.displayForm.a3PrintSide = String(savedDf.a3PrintSide || '1');
                            this.displayForm.qty = Math.max(1, parseInt(savedDf.qty, 10) || 1);
                            this.displayForm.notes = String(savedDf.notes || '');
                        }
                        if (this.displayForm.a3MaterialId) {
                            this.scheduleDisplayCalc();
                        }
                    } catch (e) {
                        this.displayCalc.error = 'Gagal memuat material A3+ display.';
                    } finally {
                        this.displayForm.a3MaterialsLoading = false;
                    }
                },

                scheduleDisplayCalc() {
                    clearTimeout(this.displayCalcTimer);
                    this.displayCalcTimer = setTimeout(() => this.calculateDisplayRemote(), 120);
                },

                async calculateDisplayRemote() {
                    const p = this.selectedProduct;
                    if (!p || !p.display_engine_type) return;
                    const seq = ++this.displayCalcSeq;
                    this.displayCalc.loading = true;
                    this.displayCalc.error = '';

                    try {
                        let url = '';
                        let payload = {};
                        const t = p.display_engine_type;

                        if (t === 'brochure') {
                            if (!this.displayForm.brochureProductId || !this.displayForm.brochureMaterialId) {
                                this.displayCalc.loading = false;
                                return;
                            }
                            url = `{{ route('user_preview_brosur_estimation') }}`;
                            payload = {
                                product_id: this.displayForm.brochureProductId,
                                plano_material_id: this.displayForm.brochureMaterialId,
                                print_sides: this.displayForm.brochureSides,
                                quantity: Math.max(1, parseInt(this.displayForm.brochureQty, 10) || 1),
                                quantity_type: this.displayForm.brochureQtyType
                            };
                        } else if (t === 'calendar') {
                            if (!this.displayForm.calendarProductId || !this.displayForm.calendarMaterialId) {
                                this.displayCalc.loading = false;
                                return;
                            }
                            url = `{{ route('user_preview_calendar_estimation') }}`;
                            payload = {
                                calendar_type: this.displayForm.calendarType,
                                product_id: this.displayForm.calendarProductId,
                                material_id: this.displayForm.calendarMaterialId,
                                leaf_count: this.displayForm.calendarLeaf,
                                lamination: this.displayForm.calendarLam,
                                finishing: this.displayForm.calendarFinishing,
                                support_type: this.displayForm.calendarSupportType,
                                board_type: this.displayForm.calendarBoardType,
                                qty: Math.max(1, parseInt(this.displayForm.qty, 10) || 1)
                            };
                        } else if (t === 'display_lf') {
                            if (!this.displayForm.lfMaterialId) {
                                this.displayCalc.loading = false;
                                return;
                            }
                            url = `{{ route('user_preview_lf_estimation') }}`;
                            payload = {
                                location_id: this.displayMaster.location_id || 54,
                                price_type: 'general',
                                category_id: p.category_id,
                                material_id: this.displayForm.lfMaterialId,
                                qty: Math.max(1, parseInt(this.displayForm.qty, 10) || 1),
                                lamination_id: this.displayForm.lfLaminationId === 'none' ? '' : this.displayForm.lfLaminationId,
                                lamination_size_id: this.displayForm.lfLaminationId === 'none' ? '' : this.displayForm.lfLamSizeId,
                                lamination_price_size_id: this.displayForm.lfLaminationId === 'none' ? '' : this.displayForm.lfLamSizeId,
                                display_configuration_id: this.displayForm.lfConfigId,
                                display_product_id: p.display_id,
                                display_component_id: this.displayForm.lfComponentId,
                                display_component_type: this.displayForm.lfComponentType
                            };
                        } else if (t === 'display_a3') {
                            if (!this.displayForm.a3MaterialId) {
                                this.displayCalc.loading = false;
                                return;
                            }
                            url = `{{ route('user_preview_a3plus_estimation') }}`;
                            payload = {
                                production_mode: 'display',
                                print_color: 'fc',
                                print_side: this.displayForm.a3PrintSide,
                                material_id: this.displayForm.a3MaterialId,
                                qty: Math.max(1, parseInt(this.displayForm.qty, 10) || 1),
                                category_id: p.category_id,
                                display_product_id: p.display_id
                            };
                        } else if (t === 'a3plus_sheet') {
                            if (!this.displayForm.a3SheetMaterialId) {
                                this.displayCalc.loading = false;
                                return;
                            }
                            const mode = this.displayForm.a3SheetMode || 'layout';
                            const side = p.is_sticker ? '1' : (this.displayForm.a3SheetPrintSide || '1');
                            const sizes = (this.displayForm.a3SheetSizes || []).map(r => ({
                                length: parseFloat(r.length) || 0,
                                width: parseFloat(r.width) || 0,
                                qty: parseInt(r.qty, 10) || 0
                            })).filter(r => r.length > 0 && r.width > 0 && r.qty > 0);

                            if (mode === 'layout' && sizes.length === 0) {
                                this.displayCalc.loading = false;
                                this.displayCalc.error = 'Lengkapi panjang, lebar, dan jumlah ukuran.';
                                return;
                            }

                            url = `{{ route('user_preview_a3plus_estimation') }}`;
                            const selectedMat = (this.displayForm.a3SheetMaterials || []).find(m => Number(m.id) === Number(this.displayForm.a3SheetMaterialId));
                            const isBwMat = selectedMat ? String(selectedMat.category_name || '').trim().toUpperCase() === 'BW' : Boolean(p.is_bw);
                            const effectiveCutting = p.disable_cutting ? 'none' : (this.displayForm.a3SheetCutting || 'none');
                            payload = {
                                production_mode: mode,
                                print_color: isBwMat ? 'bw' : 'fc',
                                print_side: side,
                                material_id: this.displayForm.a3SheetMaterialId,
                                length: mode === 'layout' ? sizes[0].length : null,
                                width: mode === 'layout' ? sizes[0].width : null,
                                qty: mode === 'layout' ? sizes[0].qty : 1,
                                sheet_qty: mode === 'direct' ? Math.max(1, parseInt(this.displayForm.a3SheetQty, 10) || 1) : null,
                                lamination_type: this.displayForm.a3SheetLamination || 'none',
                                cutting_type: effectiveCutting,
                                potong_size_override: effectiveCutting === 'potong' ? (this.displayForm.a3SheetPotongOverride || null) : null,
                                category_id: (selectedMat && selectedMat.category_id) ? selectedMat.category_id : p.category_id
                            };
                            if (mode === 'layout' && sizes.length > 1) {
                                payload.size_items = sizes;
                            }
                        } else if (t === 'lf_roll') {
                            if (!this.displayForm.lfMaterialId || !this.displayForm.lfRollMaterialSizeId) {
                                this.displayCalc.loading = false;
                                return;
                            }
                            const sizes = (this.displayForm.lfRollSizes || []).map(r => ({
                                length: parseFloat(r.length) || 0,
                                width: parseFloat(r.width) || 0,
                                qty: parseInt(r.qty, 10) || 0
                            })).filter(r => r.length > 0 && r.width > 0 && r.qty > 0);
                            if (sizes.length === 0) {
                                this.displayCalc.loading = false;
                                this.displayCalc.error = 'Lengkapi panjang, lebar, dan jumlah cetak.';
                                return;
                            }
                            const totalQty = sizes.reduce((s, r) => s + r.qty, 0);
                            url = `{{ route('user_preview_lf_estimation') }}`;
                            payload = {
                                location_id: this.displayMaster.location_id || 54,
                                price_type: 'general',
                                category_id: p.category_id,
                                material_id: this.displayForm.lfMaterialId,
                                material_size_id: this.displayForm.lfRollMaterialSizeId,
                                length: String(sizes[0].length),
                                width: String(sizes[0].width),
                                qty: totalQty,
                                size_items: sizes,
                                lamination_id: this.displayForm.lfLaminationId === 'none' ? '' : this.displayForm.lfLaminationId,
                                lamination_size_id: this.displayForm.lfLaminationId === 'none' ? '' : this.displayForm.lfLamSizeId,
                                lamination_price_size_id: this.displayForm.lfLaminationId === 'none' ? '' : this.displayForm.lfLamSizeId
                            };
                        }

                        if (this.displayCalcAbort) {
                            try { this.displayCalcAbort.abort(); } catch (e) {}
                        }
                        const cacheKey = url + '|' + JSON.stringify(payload);
                        let res = { ok: true };
                        let json = this.posCalcCache[cacheKey];

                        if (!json) {
                            this.displayCalcAbort = new AbortController();
                            const postOut = await this.posPostJson(url, payload, this.displayCalcAbort.signal);
                            res = postOut.res;
                            json = postOut.data;
                        }
                        if (seq !== this.displayCalcSeq) return;

                        if (!res.ok || !json.success || !json.data) {
                            this.displayCalc.subtotal = 0;
                            this.displayCalc.error = json.message || 'Gagal menghitung estimasi.';
                            return;
                        }
                        if (!this.posCalcCache[cacheKey]) {
                            const keys = Object.keys(this.posCalcCache);
                            if (keys.length >= 60) delete this.posCalcCache[keys[0]];
                            this.posCalcCache[cacheKey] = json;
                        }

                        const d = json.data;
                        if (t === 'brochure') {
                            const bp = (this.displayMaster.brochureProducts || []).find(x => Number(x.id) === Number(this.displayForm.brochureProductId));
                            const bm = (this.displayMaster.brochureMaterials || []).find(x => Number(x.id) === Number(this.displayForm.brochureMaterialId));
                            const unitStr = this.displayForm.brochureQtyType === 'rims' ? 'rim' : 'lbr';
                            const totalOffer = Number(d.totals?.grand_total ?? d.totals?.total_selling_price ?? d.grand_total ?? 0);
                            const perPcs = Number(d.totals?.selling_price_per_pcs ?? d.price_per_pcs ?? 0);
                            const method = d.method === 'digital' ? 'digital' : 'offset';
                            const prodW = Number(d.product?.final_width) || (bp?.width_cm ? Number(bp.width_cm) : 14.8);
                            const prodH = Number(d.product?.final_length) || (bp?.length_cm ? Number(bp.length_cm) : 21);
                            const up = method === 'digital' ? (Number(d.specs?.a3_up_per_sheet) || 4) : (Number(d.specs?.up_per_sheet) || 4);
                            const pressW = method === 'digital' ? 32.5 : (Number(d.product?.print_sheet_width) || 32.5);
                            const pressH = method === 'digital' ? 48.5 : (Number(d.product?.print_sheet_length) || 45);
                            const planoW = Number(d.material?.plano_width) || 65;
                            const planoH = Number(d.material?.plano_length) || 90;
                            const planoYield = Number(d.specs?.plano_yield) || 4;

                            this.displayCalc.subtotal = totalOffer;
                            this.displayCalc.qty = payload.quantity;
                            this.displayCalc.unit = unitStr;
                            this.displayCalc.meta = `${d.method_label || 'Brosur'} · ${this.formatRp(perPcs)}/pcs`;
                            this.displayCalc.specs = `${bp?.product_name || 'Brosur'} · ${bm?.material_name || ''} · ${this.displayForm.brochureSides} Sisi`;
                            this.displayCalc.previewSummary = method === 'digital'
                                ? `${up} up / lembar A3+ · ${d.specs?.a3_sheets_needed || 0} lbr`
                                : `${up} up/lembar mesin · ${planoYield} lbr/plano`;
                            this.displayCalc.previewPayload = {
                                kind: 'brochure',
                                method: method,
                                subtitle: `${bp?.product_name || 'Brosur'} · ${bm?.material_name || ''} · ${d.method_label || ''}`,
                                pressW: pressW,
                                pressH: pressH,
                                prodW: prodW,
                                prodH: prodH,
                                up: up,
                                pressCaption: method === 'digital'
                                    ? `${d.specs?.pieces || 0} pcs · ${d.specs?.a3_sheets_needed || 0} lembar A3+`
                                    : `${prodW} × ${prodH} cm · ${up} up per lembar mesin`,
                                planoW: planoW,
                                planoH: planoH,
                                planoYield: planoYield,
                                planoCaption: `${planoW} × ${planoH} cm · ${planoYield} lembar mesin per plano`
                            };
                        } else if (t === 'calendar') {
                            const cp = (this.displayMaster.calendarProducts || []).find(x => Number(x.id) === Number(this.displayForm.calendarProductId));
                            const cm = (this.displayMaster.calendarMaterials || []).find(x => Number(x.id) === Number(this.displayForm.calendarMaterialId));
                            const totalOffer = Number(d.recommended_total_offer ?? d.totals?.total_selling_price ?? d.grand_total ?? 0);
                            const perPcs = Number(d.recommended_price_pcs ?? d.totals?.selling_price_per_pcs ?? d.price_per_pcs ?? 0);
                            const leafCount = Number(this.displayForm.calendarLeaf) || 7;
                            this.displayCalc.subtotal = totalOffer;
                            this.displayCalc.qty = payload.qty;
                            this.displayCalc.unit = 'pcs';
                            this.displayCalc.meta = `Satuan: ${this.formatRp(perPcs)} / pcs`;
                            const cpLabel = cp?.product_name || cp?.name || 'Kalender';
                            const cmLabel = cm?.material_name || cm?.name || '';
                            const finSummary = this.displayForm.calendarType === 'meja'
                                ? (this.displayForm.calendarSupportType === 'hardcover_polos' ? 'Dudukan Linen Hitam' : 'Dudukan Full Color')
                                : this.resolvedCalendarFinishingLabel;
                            this.displayCalc.specs = `${cpLabel}${cmLabel ? ' · ' + cmLabel : ''} · ${leafCount} Lbr · ${finSummary} · Lam: ${this.displayForm.calendarLam}`;
                            this.displayCalc.previewSummary = `${leafCount} Lembar · ${this.displayForm.calendarType === 'meja' ? 'Kalender Meja' : 'Kalender Dinding'} · ${finSummary}`;
                            this.displayCalc.previewPayload = {
                                kind: 'calendar',
                                calendarType: this.displayForm.calendarType,
                                leafCount: leafCount,
                                resolvedFinishing: this.resolvedCalendarFinishingKey,
                                supportType: this.displayForm.calendarSupportType,
                                subtitle: `${this.displayForm.calendarType === 'meja' ? 'Kalender Meja' : 'Kalender Dinding'} · ${cpLabel}${cmLabel ? ' · ' + cmLabel : ''} · ${finSummary}`,
                                calWidth: Number(cp?.final_width ?? cp?.width_cm) || (this.displayForm.calendarType === 'meja' ? 21 : 32),
                                calHeight: Number(cp?.final_height ?? cp?.height_cm) || (this.displayForm.calendarType === 'meja' ? 15 : 48)
                            };
                        } else if (t === 'display_lf') {
                            this.displayCalc.subtotal = Number(d.grand_total) || 0;
                            this.displayCalc.qty = payload.qty;
                            this.displayCalc.unit = 'pcs';
                            this.displayCalc.meta = `Satuan: ${this.formatRp(d.material_unit_price || 0)} / pcs`;
                            this.displayCalc.specs = `${d.material_name || 'Display'}${d.lamination_name ? ' · Lam: ' + d.lamination_name : ''}`;
                            this.displayCalc.previewPayload = null;
                            this.displayCalc.previewSummary = '';
                        } else if (t === 'display_a3') {
                            const mat = (this.displayForm.a3Materials || []).find(x => Number(x.id) === Number(this.displayForm.a3MaterialId));
                            const pkgUnit = p.package_unit || 'Box';
                            this.displayCalc.subtotal = Number(d.grand_total) || 0;
                            this.displayCalc.qty = payload.qty;
                            this.displayCalc.unit = pkgUnit;
                            this.displayCalc.meta = `${d.total_sheets || 0} lbr A3+ · ${this.formatRp(Math.round((Number(d.grand_total) || 0) / payload.qty))}/${pkgUnit}`;
                            this.displayCalc.specs = `${mat?.name || d.material_name || 'A3+'} · ${this.displayForm.a3PrintSide} Sisi`;
                            this.displayCalc.previewPayload = null;
                            this.displayCalc.previewSummary = '';
                        } else if (t === 'a3plus_sheet') {
                            const mode = this.displayForm.a3SheetMode || 'layout';
                            const mat = (this.displayForm.a3SheetMaterials || []).find(x => Number(x.id) === Number(this.displayForm.a3SheetMaterialId));
                            const matName = d.material_name || mat?.name || 'Kertas A3+';
                            const totalSheets = Number(d.total_sheets) || 1;
                            const subtotal = Number(d.subtotal ?? d.grand_total ?? 0);
                            const sizeItems = (Array.isArray(d.size_items) && d.size_items.length > 0)
                                ? d.size_items
                                : (payload.size_items || [{ length: payload.length, width: payload.width, qty: payload.qty }]);
                            const totalPcs = sizeItems.reduce((s, r) => s + (parseInt(r.qty, 10) || 0), 0);
                            const lamStr = (this.displayForm.a3SheetLamination !== 'none' && d.lamination_name) ? ` · Lam: ${d.lamination_name}` : '';
                            const cutStr = (this.displayForm.a3SheetCutting !== 'none' && d.cutting_name) ? ` · Cut: ${d.cutting_name}` : '';

                            this.displayCalc.subtotal = subtotal;
                            this.displayCalc.qty = mode === 'direct' ? totalSheets : totalPcs;
                            this.displayCalc.unit = mode === 'direct' ? 'lbr A3+' : 'pcs';
                            this.displayCalc.meta = mode === 'direct'
                                ? `${totalSheets} lbr A3+ · ${this.formatRp(Math.round(subtotal / Math.max(1, totalSheets)))}/lbr`
                                : `${totalSheets} lbr A3+ · ${d.up_count || 1} up/lbr · ${this.formatRp(Math.round(subtotal / Math.max(1, totalPcs)))}/pcs`;
                            const sizeDesc = mode === 'direct'
                                ? `${totalSheets} Lembar A3+ (32.5×48.5 cm)`
                                : sizeItems.map(r => `${r.length}×${r.width}cm (${r.qty}pcs)`).join(' + ');
                            this.displayCalc.specs = `${matName} · ${payload.print_side} Sisi · ${sizeDesc}${lamStr}${cutStr}`;

                            if (mode === 'layout') {
                                const cutObj = (this.displayForm.a3SheetCuttings || []).find(c => String(c.value) === String(this.displayForm.a3SheetCutting));
                                const gapCm = Number(cutObj?.gap_cm ?? (Number(d.cutting_gap_mm) ? Number(d.cutting_gap_mm) / 10 : 0)) || 0;
                                const packed = this.buildPosA3LayoutData(sizeItems, gapCm, d.up_count, d.orientation);
                                if (packed.layoutPreview.length > 0) {
                                    this.displayCalc.previewSummary = `${d.up_count || packed.layoutPreview.length} up / lembar · ${totalSheets} lbr A3+`;
                                    this.displayCalc.previewPayload = {
                                        kind: 'a3plus',
                                        subtitle: `${matName} · ${payload.print_side} Sisi · ${totalSheets} Lembar A3+`,
                                        caption: `Area Cetak Efektif 47.5 × 31.5 cm pada Lembar A3+ (48.5 × 32.5 cm) · Kebutuhan ${totalSheets} lembar`,
                                        isMixed: sizeItems.length > 1,
                                        sizeItems: sizeItems,
                                        layoutPreview: packed.layoutPreview,
                                        layoutPreviewSheets: packed.layoutPreviewSheets
                                    };
                                } else {
                                    this.displayCalc.previewPayload = null;
                                    this.displayCalc.previewSummary = '';
                                }
                            } else {
                                this.displayCalc.previewPayload = null;
                                this.displayCalc.previewSummary = '';
                            }
                        } else if (t === 'lf_roll') {
                            const subtotal = Number(d.grand_total) || 0;
                            const sizeItems = (Array.isArray(d.size_items) && d.size_items.length > 0)
                                ? d.size_items
                                : (payload.size_items || [{ length: payload.length, width: payload.width, qty: payload.qty }]);
                            const totalPcs = sizeItems.reduce((s, r) => s + (parseInt(r.qty, 10) || 0), 0);
                            const matName = d.material_name || 'Material Roll';
                            const rollW = Number(d.material_width) || 100;
                            const prodL = Number(d.production_length) || Number(sizeItems[0]?.length) || 100;
                            const lamStr = d.lamination_name ? ` · Lam: ${d.lamination_name}` : '';
                            const sizeDesc = sizeItems.map(r => `${r.length}×${r.width}cm (${r.qty}pcs)`).join(' + ');

                            this.displayCalc.subtotal = subtotal;
                            this.displayCalc.qty = totalPcs;
                            this.displayCalc.unit = 'pcs';
                            this.displayCalc.meta = `Roll ${rollW} cm · Panjang ${prodL} cm · ${this.formatRp(Math.round(subtotal / Math.max(1, totalPcs)))}/pcs`;
                            this.displayCalc.specs = `${matName} (${rollW}cm) · ${sizeDesc}${lamStr}`;

                            if (Array.isArray(d.layout_preview) && d.layout_preview.length > 0) {
                                this.displayCalc.previewSummary = `Roll ${rollW} × ${prodL} cm · ${totalPcs} pcs (${d.layout_preview.length} baris)`;
                                this.displayCalc.previewPayload = {
                                    kind: 'lf_roll',
                                    subtitle: `${matName} · Lebar Roll ${rollW} cm · Panjang Produksi ${prodL} cm`,
                                    caption: `Susunan pada Roll ${rollW} cm × Panjang ${prodL} cm (${totalPcs} pcs dalam ${d.layout_preview.length} baris)`,
                                    isMixed: sizeItems.length > 1,
                                    rollWidth: rollW,
                                    prodLength: prodL,
                                    sizeItems: sizeItems,
                                    layoutPreview: d.layout_preview
                                };
                            } else {
                                this.displayCalc.previewPayload = null;
                                this.displayCalc.previewSummary = '';
                            }
                        }
                    } catch (err) {
                        if (err && err.name === 'AbortError') return;
                        if (seq === this.displayCalcSeq) {
                            this.displayCalc.subtotal = 0;
                            this.displayCalc.error = 'Terjadi kesalahan saat menghitung estimasi.';
                        }
                    } finally {
                        if (seq === this.displayCalcSeq) {
                            this.displayCalc.loading = false;
                        }
                    }
                },

                addConfiguredDisplayToCart() {
                    if (!this.selectedProduct || !this.selectedProduct.display_engine_type || !(this.displayCalc.subtotal > 0)) return;
                    const p = this.selectedProduct;
                    const noteStr = this.displayForm.notes.trim();
                    const itemObj = {
                        uid: this.editingCartUid !== null ? this.editingCartUid : this.cartSeq++,
                        productId: p.id,
                        image: (p.images && p.images.length > 0) ? p.images[0] : null,
                        name: p.name,
                        tag: p.tag,
                        specs: (this.displayCalc.specs || p.desc) + (noteStr ? ` · Catatan: ${noteStr}` : ''),
                        qty: this.displayCalc.qty,
                        unit: this.displayCalc.unit,
                        subtotal: this.displayCalc.subtotal,
                        previewPayload: this.displayCalc.previewPayload ? JSON.parse(JSON.stringify(this.displayCalc.previewPayload)) : null,
                        editState: {
                            kind: 'display',
                            display_engine_type: p.display_engine_type,
                            displayForm: {
                                qty: this.displayForm.qty,
                                notes: this.displayForm.notes,
                                brochureProductId: this.displayForm.brochureProductId,
                                brochureMaterialId: this.displayForm.brochureMaterialId,
                                brochureSides: this.displayForm.brochureSides,
                                brochureQty: this.displayForm.brochureQty,
                                brochureQtyType: this.displayForm.brochureQtyType,
                                calendarType: this.displayForm.calendarType,
                                calendarProductId: this.displayForm.calendarProductId,
                                calendarMaterialId: this.displayForm.calendarMaterialId,
                                calendarLeaf: this.displayForm.calendarLeaf,
                                calendarLam: this.displayForm.calendarLam,
                                calendarFinishing: this.displayForm.calendarFinishing,
                                calendarSupportType: this.displayForm.calendarSupportType,
                                calendarBoardType: this.displayForm.calendarBoardType,
                                lfMaterialId: this.displayForm.lfMaterialId,
                                lfConfigId: this.displayForm.lfConfigId,
                                lfComponentId: this.displayForm.lfComponentId,
                                lfComponentType: this.displayForm.lfComponentType,
                                lfLaminationId: this.displayForm.lfLaminationId,
                                lfLamSizeId: this.displayForm.lfLamSizeId,
                                a3MaterialId: this.displayForm.a3MaterialId,
                                a3PrintSide: this.displayForm.a3PrintSide,
                                a3SheetMode: this.displayForm.a3SheetMode,
                                a3SheetPrintSide: this.displayForm.a3SheetPrintSide,
                                a3SheetMaterialId: this.displayForm.a3SheetMaterialId,
                                a3SheetQty: this.displayForm.a3SheetQty,
                                a3SheetLamination: this.displayForm.a3SheetLamination,
                                a3SheetCutting: this.displayForm.a3SheetCutting,
                                a3SheetPotongOverride: this.displayForm.a3SheetPotongOverride,
                                a3SheetSizes: JSON.parse(JSON.stringify(this.displayForm.a3SheetSizes || [])),
                                lfRollMaterialSizeId: this.displayForm.lfRollMaterialSizeId,
                                lfRollSizes: JSON.parse(JSON.stringify(this.displayForm.lfRollSizes || []))
                            }
                        }
                    };
                    if (this.editingCartUid !== null) {
                        const idx = this.cart.findIndex(it => it.uid === this.editingCartUid);
                        if (idx !== -1) {
                            this.cart.splice(idx, 1, itemObj);
                        } else {
                            this.cart.push(itemObj);
                        }
                    } else {
                        this.cart.push(itemObj);
                    }
                    this.saveOrderState();
                    this.closeProductModal();
                },

                get posPreviewSubtitle() {
                    return this.posPreviewPayload?.subtitle || '';
                },

                get posCalMockupWidth() {
                    const p = this.posPreviewPayload;
                    if (!p || p.kind !== 'calendar') return 320;
                    const w = Math.max(10, Number(p.calWidth) || 30);
                    const h = Math.max(10, Number(p.calHeight) || 42);
                    return Math.round(w * Math.min(400 / w, 420 / h));
                },

                get posCalSheets() {
                    const n = Number(this.posPreviewPayload?.leafCount) || 7;
                    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    const shortMonths = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                    const hasCover = (n === 13 || n === 7);
                    const contentCount = hasCover ? (n - 1) : n;
                    const perSheet = Math.max(1, Math.round(12 / Math.max(1, contentCount)));
                    const sheets = [];
                    if (hasCover) {
                        sheets.push({ isCover: true, shortLabel: 'Cover', title: 'Cover Depan (Branding / Foto)', months: [] });
                    }
                    for (let m = 0; m < 12; m += perSheet) {
                        const slice = months.slice(m, m + perSheet);
                        const sSlice = shortMonths.slice(m, m + perSheet);
                        sheets.push({
                            isCover: false,
                            shortLabel: n === 1 ? '12 Bulan' : (sSlice.length === 1 ? sSlice[0] : `${sSlice[0]}–${sSlice[sSlice.length - 1]}`),
                            title: n === 1 ? 'Poster 12 Bulan (Januari – Desember)' : (slice.length === 1 ? slice[0] : `${slice[0]} – ${slice[slice.length - 1]}`),
                            months: slice
                        });
                    }
                    return sheets;
                },

                get posA3SheetCount() {
                    const p = this.posPreviewPayload;
                    if (!p || p.kind !== 'a3plus') return 1;
                    return (Array.isArray(p.layoutPreviewSheets) && p.layoutPreviewSheets.length > 0) ? p.layoutPreviewSheets.length : 1;
                },

                get posA3ActiveSheetLabel() {
                    const p = this.posPreviewPayload;
                    if (!p || p.kind !== 'a3plus') return '';
                    const sheets = p.layoutPreviewSheets;
                    if (Array.isArray(sheets) && sheets[this.posA3Page]) {
                        const sh = sheets[this.posA3Page];
                        const rep = Number(sh.repeat_count) || 1;
                        return (sh.label || `Pola ${this.posA3Page + 1}`) + (rep > 1 ? ` (× ${rep} lembar)` : '');
                    }
                    return `${(p.layoutPreview || []).length} item per lembar`;
                },

                getPosA3PaletteColor(idx) {
                    const isDark = document.documentElement.classList.contains('dark');
                    const darkColors = ['#c2a857', '#fb923c', '#34d399', '#c084fc', '#fb7185', '#38bdf8'];
                    const lightColors = ['#2563eb', '#ea580c', '#059669', '#9333ea', '#e11d48', '#0891b2'];
                    const arr = isDark ? darkColors : lightColors;
                    return arr[idx % arr.length];
                },

                renderPosA3Svg() {
                    const svg = document.getElementById('posA3SheetSvg');
                    const p = this.posPreviewPayload;
                    if (!svg || !p || p.kind !== 'a3plus') return;
                    const ns = 'http://www.w3.org/2000/svg';
                    const isDark = document.documentElement.classList.contains('dark');
                    const darkPal = [
                        { stroke: '#c2a857', fill: 'rgba(194,168,87,0.24)', text: '#f8fafc' },
                        { stroke: '#fb923c', fill: 'rgba(251,146,60,0.22)', text: '#ffedd5' },
                        { stroke: '#34d399', fill: 'rgba(52,211,153,0.22)', text: '#d1fae5' },
                        { stroke: '#c084fc', fill: 'rgba(192,132,252,0.22)', text: '#f3e8ff' },
                        { stroke: '#fb7185', fill: 'rgba(251,113,133,0.22)', text: '#ffe4e6' },
                        { stroke: '#38bdf8', fill: 'rgba(56,189,248,0.22)', text: '#e0f2fe' }
                    ];
                    const lightPal = [
                        { stroke: '#2563eb', fill: 'rgba(37,99,235,0.14)', text: '#1e3a8a' },
                        { stroke: '#ea580c', fill: 'rgba(234,88,12,0.14)', text: '#9a3412' },
                        { stroke: '#059669', fill: 'rgba(5,150,105,0.14)', text: '#065f46' },
                        { stroke: '#9333ea', fill: 'rgba(147,51,234,0.14)', text: '#581c87' },
                        { stroke: '#e11d48', fill: 'rgba(225,29,72,0.14)', text: '#881337' },
                        { stroke: '#0891b2', fill: 'rgba(8,145,178,0.14)', text: '#164e63' }
                    ];
                    const pal = isDark ? darkPal : lightPal;
                    const vw = 520, vh = 340, pad = 18;
                    const sL = 48.5, sW = 32.5, pL = 47.5, pW = 31.5;
                    const scale = Math.min((vw - pad * 2) / sL, (vh - pad * 2) / sW);
                    const rL = sL * scale, rW = sW * scale;
                    const sx = (vw - rL) / 2, sy = (vh - rW) / 2;
                    const px = sx + ((sL - pL) / 2) * scale, py = sy + ((sW - pW) / 2) * scale;

                    const sheet = document.createElementNS(ns, 'rect');
                    sheet.setAttribute('x', sx); sheet.setAttribute('y', sy);
                    sheet.setAttribute('width', rL); sheet.setAttribute('height', rW);
                    sheet.setAttribute('rx', '6');
                    sheet.setAttribute('fill', isDark ? 'rgba(255,255,255,0.03)' : 'rgba(15,23,42,0.02)');
                    sheet.setAttribute('stroke', isDark ? '#4b6ba8' : '#94a3b8');
                    sheet.setAttribute('stroke-width', '1.4');

                    const printBox = document.createElementNS(ns, 'rect');
                    printBox.setAttribute('x', px); printBox.setAttribute('y', py);
                    printBox.setAttribute('width', pL * scale); printBox.setAttribute('height', pW * scale);
                    printBox.setAttribute('fill', 'none');
                    printBox.setAttribute('stroke', isDark ? 'rgba(159,176,208,0.45)' : 'rgba(100,116,139,0.45)');
                    printBox.setAttribute('stroke-dasharray', '4 3');
                    printBox.setAttribute('stroke-width', '1');

                    svg.replaceChildren(sheet, printBox);

                    const sheets = p.layoutPreviewSheets;
                    const placements = (Array.isArray(sheets) && sheets[this.posA3Page]?.layout)
                        ? sheets[this.posA3Page].layout
                        : (p.layoutPreview || []);

                    placements.forEach((item, idx) => {
                        const cIdx = Number.isFinite(Number(item.index)) ? Number(item.index) : 0;
                        const st = pal[cIdx % pal.length];
                        const bx = px + Number(item.x) * scale;
                        const by = py + Number(item.y) * scale;
                        const bw = Number(item.length) * scale;
                        const bh = Number(item.width) * scale;

                        const rect = document.createElementNS(ns, 'rect');
                        rect.setAttribute('x', bx); rect.setAttribute('y', by);
                        rect.setAttribute('width', Math.max(1, bw)); rect.setAttribute('height', Math.max(1, bh));
                        rect.setAttribute('rx', '2');
                        rect.setAttribute('fill', st.fill);
                        rect.setAttribute('stroke', st.stroke);
                        rect.setAttribute('stroke-width', '1.1');
                        svg.appendChild(rect);

                        if (bw >= 14 && bh >= 12) {
                            const txt = document.createElementNS(ns, 'text');
                            txt.setAttribute('x', bx + bw / 2);
                            txt.setAttribute('y', by + bh / 2);
                            txt.setAttribute('text-anchor', 'middle');
                            txt.setAttribute('dominant-baseline', 'central');
                            txt.setAttribute('fill', st.text);
                            txt.setAttribute('font-size', Math.max(7, Math.min(13, bw * 0.34, bh * 0.42)));
                            txt.setAttribute('font-weight', '700');
                            txt.textContent = p.isMixed ? `U${cIdx + 1}` : String(idx + 1);
                            svg.appendChild(txt);
                        }
                    });
                    svg.setAttribute('viewBox', `0 0 ${vw} ${vh}`);
                },

                buildPosA3LayoutData(sizeItems, gapCm, upCount, orientation) {
                    const pL = 47.5, pW = 31.5, eps = 1e-6;
                    const safeGap = Math.max(0, Number(gapCm) || 0);
                    const items = (sizeItems || []).map((it, idx) => ({
                        index: idx,
                        length: Math.max(0.1, Number(it.length) || 0),
                        width: Math.max(0.1, Number(it.width) || 0),
                        qty: Math.max(1, parseInt(it.qty, 10) || 1)
                    })).filter(it => it.length > 0 && it.width > 0);
                    if (items.length === 0) return { layoutPreview: [], layoutPreviewSheets: [] };

                    if (items.length === 1) {
                        const it = items[0];
                        const normalCols = Math.floor((pL + safeGap + eps) / (it.length + safeGap));
                        const normalRows = Math.floor((pW + safeGap + eps) / (it.width + safeGap));
                        const rotCols = Math.floor((pL + safeGap + eps) / (it.width + safeGap));
                        const rotRows = Math.floor((pW + safeGap + eps) / (it.length + safeGap));
                        const useRot = (String(orientation || '').toLowerCase().includes('rot') || String(orientation || '').toLowerCase().includes('putar'))
                            ? (rotCols * rotRows > 0)
                            : ((rotCols * rotRows) > (normalCols * normalRows));
                        const cols = Math.max(1, useRot ? rotCols : normalCols);
                        const rows = Math.max(1, useRot ? rotRows : normalRows);
                        const pw = useRot ? it.width : it.length;
                        const ph = useRot ? it.length : it.width;
                        const placements = [];
                        const maxBoxes = Math.min(Math.max(1, Number(upCount) || (cols * rows)), cols * rows);
                        for (let r = 0; r < rows && placements.length < maxBoxes; r++) {
                            for (let c = 0; c < cols && placements.length < maxBoxes; c++) {
                                placements.push({
                                    index: 0,
                                    x: c * (pw + safeGap),
                                    y: r * (ph + safeGap),
                                    length: pw,
                                    width: ph
                                });
                            }
                        }
                        return {
                            layoutPreview: placements,
                            layoutPreviewSheets: [{ label: `${placements.length} up / lembar`, repeat_count: 1, layout: placements }]
                        };
                    }

                    // Multi-size guillotine packing into A3+ sheets
                    const remaining = items.map(it => it.qty);
                    const rawSheets = [];
                    let safety = 0;
                    while (remaining.some(q => q > 0) && safety < 40) {
                        safety++;
                        let freeRects = [{ x: 0, y: 0, width: pL + safeGap, height: pW + safeGap }];
                        const sheetLayout = [];
                        for (const prod of items) {
                            const idx = prod.index;
                            while (remaining[idx] > 0) {
                                let best = null;
                                for (const free of freeRects) {
                                    for (const [len, wid] of [[prod.length, prod.width], [prod.width, prod.length]]) {
                                        const fc = Math.floor((free.width + eps) / (len + safeGap));
                                        const fr = Math.floor((free.height + eps) / (wid + safeGap));
                                        if (fc < 1 || fr < 1) continue;
                                        const cnt = Math.min(remaining[idx], fc * fr);
                                        const cols = Math.min(fc, cnt);
                                        const rows = Math.ceil(cnt / cols);
                                        const pw = cols * (len + safeGap);
                                        const ph = rows * (wid + safeGap);
                                        if (!best || cnt > best.qty || (cnt === best.qty && (pw * ph) < (best.pw * best.ph))) {
                                            best = { free, cnt, cols, len, wid, pw, ph };
                                        }
                                    }
                                }
                                if (!best) break;
                                const u = best.free;
                                const uRight = u.x + best.pw, uBottom = u.y + best.ph;
                                const nextFree = [];
                                for (const f of freeRects) {
                                    const fR = f.x + f.width, fB = f.y + f.height;
                                    if (!(u.x < fR - eps && uRight > f.x + eps && u.y < fB - eps && uBottom > f.y + eps)) {
                                        nextFree.push(f);
                                        continue;
                                    }
                                    const splits = [
                                        { x: f.x, y: f.y, width: f.width, height: u.y - f.y },
                                        { x: f.x, y: uBottom, width: f.width, height: fB - uBottom },
                                        { x: f.x, y: f.y, width: u.x - f.x, height: f.height },
                                        { x: uRight, y: f.y, width: fR - uRight, height: f.height }
                                    ];
                                    splits.forEach(s => { if (s.width > eps && s.height > eps) nextFree.push(s); });
                                }
                                freeRects = nextFree;
                                for (let i = 0; i < best.cnt; i++) {
                                    sheetLayout.push({
                                        index: idx,
                                        x: u.x + (i % best.cols) * (best.len + safeGap),
                                        y: u.y + Math.floor(i / best.cols) * (best.wid + safeGap),
                                        length: best.len,
                                        width: best.wid
                                    });
                                }
                                remaining[idx] -= best.cnt;
                            }
                        }
                        if (sheetLayout.length === 0) break;
                        const sig = JSON.stringify(sheetLayout.map(b => [b.index, Math.round(b.x * 10), Math.round(b.y * 10)]));
                        const prev = rawSheets[rawSheets.length - 1];
                        if (prev && prev.sig === sig) {
                            prev.repeat_count++;
                        } else {
                            rawSheets.push({ sig, repeat_count: 1, layout: sheetLayout, label: `${sheetLayout.length} pcs campuran` });
                        }
                    }
                    return {
                        layoutPreview: rawSheets[0]?.layout || [],
                        layoutPreviewSheets: rawSheets.map(({ label, repeat_count, layout }) => ({ label, repeat_count, layout }))
                    };
                },

                renderPosLfSvg() {
                    const svg = document.getElementById('posLfRollSvg');
                    const p = this.posPreviewPayload;
                    if (!svg || !p || p.kind !== 'lf_roll') return;
                    const ns = 'http://www.w3.org/2000/svg';
                    const isDark = document.documentElement.classList.contains('dark');
                    const darkPal = [
                        { stroke: '#c2a857', fill: 'rgba(194,168,87,0.24)', text: '#f8fafc' },
                        { stroke: '#fb923c', fill: 'rgba(251,146,60,0.22)', text: '#ffedd5' },
                        { stroke: '#34d399', fill: 'rgba(52,211,153,0.22)', text: '#d1fae5' },
                        { stroke: '#c084fc', fill: 'rgba(192,132,252,0.22)', text: '#f3e8ff' },
                        { stroke: '#fb7185', fill: 'rgba(251,113,133,0.22)', text: '#ffe4e6' },
                        { stroke: '#38bdf8', fill: 'rgba(56,189,248,0.22)', text: '#e0f2fe' }
                    ];
                    const lightPal = [
                        { stroke: '#2563eb', fill: 'rgba(37,99,235,0.14)', text: '#1e3a8a' },
                        { stroke: '#ea580c', fill: 'rgba(234,88,12,0.14)', text: '#9a3412' },
                        { stroke: '#059669', fill: 'rgba(5,150,105,0.14)', text: '#065f46' },
                        { stroke: '#9333ea', fill: 'rgba(147,51,234,0.14)', text: '#581c87' },
                        { stroke: '#e11d48', fill: 'rgba(225,29,72,0.14)', text: '#881337' },
                        { stroke: '#0891b2', fill: 'rgba(8,145,178,0.14)', text: '#164e63' }
                    ];
                    const pal = isDark ? darkPal : lightPal;
                    const vw = 520, vh = 300, pad = 20;
                    const rollL = Math.max(10, Number(p.prodLength) || 200);
                    const rollW = Math.max(10, Number(p.rollWidth) || 100);
                    const scale = Math.min((vw - pad * 2) / rollL, (vh - pad * 2) / rollW);
                    const rL = rollL * scale, rW = rollW * scale;
                    const sx = (vw - rL) / 2, sy = (vh - rW) / 2;

                    const rollRect = document.createElementNS(ns, 'rect');
                    rollRect.setAttribute('x', sx); rollRect.setAttribute('y', sy);
                    rollRect.setAttribute('width', rL); rollRect.setAttribute('height', rW);
                    rollRect.setAttribute('rx', '6');
                    rollRect.setAttribute('fill', isDark ? 'rgba(255,255,255,0.03)' : 'rgba(15,23,42,0.02)');
                    rollRect.setAttribute('stroke', isDark ? '#4b6ba8' : '#94a3b8');
                    rollRect.setAttribute('stroke-width', '1.4');
                    svg.replaceChildren(rollRect);

                    let rowStartX = 0;
                    (p.layoutPreview || []).forEach((row) => {
                        const rowLen = Number(row.length || 0);
                        (row.items || []).forEach((item) => {
                            const cIdx = Number.isFinite(Number(item.index)) ? Number(item.index) : 0;
                            const st = pal[cIdx % pal.length];
                            const itemQty = Math.max(1, Number(item.qty || 1));
                            const itemLen = Number(item.length || 0);
                            const itemWid = Number(item.width || 0);
                            const baseOffset = Number(item.x || 0);
                            const info = (p.sizeItems || [])[cIdx] || {};

                            for (let pieceIdx = 0; pieceIdx < itemQty; pieceIdx++) {
                                const bx = sx + rowStartX * scale;
                                const by = sy + (baseOffset + pieceIdx * itemWid) * scale;
                                const bw = itemLen * scale;
                                const bh = itemWid * scale;

                                const rect = document.createElementNS(ns, 'rect');
                                rect.setAttribute('x', bx + 1);
                                rect.setAttribute('y', by + 1);
                                rect.setAttribute('width', Math.max(2, bw - 2));
                                rect.setAttribute('height', Math.max(2, bh - 2));
                                rect.setAttribute('rx', '4');
                                rect.setAttribute('fill', st.fill);
                                rect.setAttribute('stroke', st.stroke);
                                rect.setAttribute('stroke-width', '1.4');
                                svg.appendChild(rect);

                                if (bw >= 30 && bh >= 18) {
                                    const txt = document.createElementNS(ns, 'text');
                                    txt.setAttribute('x', bx + bw / 2);
                                    txt.setAttribute('y', by + bh / 2);
                                    txt.setAttribute('text-anchor', 'middle');
                                    txt.setAttribute('dominant-baseline', 'central');
                                    txt.setAttribute('fill', st.text);
                                    txt.setAttribute('font-size', Math.max(8, Math.min(13, bw * 0.16, bh * 0.28)));
                                    txt.setAttribute('font-weight', '700');
                                    const dimLabel = `${info.length || itemLen}×${info.width || itemWid}`;
                                    txt.textContent = p.isMixed ? `U${cIdx + 1} · ${dimLabel}` : `${dimLabel} cm`;
                                    svg.appendChild(txt);
                                }
                            }
                        });
                        rowStartX += rowLen;
                    });
                    svg.setAttribute('viewBox', `0 0 ${vw} ${vh}`);
                },

                openPosLayoutPreview(payload, customTitle) {
                    if (!payload) return;
                    this.posPreviewPayload = payload;
                    this.posPreviewTitle = customTitle || (payload.kind === 'calendar' ? 'Preview Halaman Kalender' : (payload.kind === 'a3plus' ? 'Preview Layout A3+' : (payload.kind === 'lf_roll' ? 'Preview Layout Large Format' : 'Preview Layout Brosur')));
                    this.posCalPage = 0;
                    this.posA3Page = 0;
                    this.posPreviewOpen = true;
                    if (payload.kind === 'brochure') {
                        this.$nextTick(() => {
                            const pressSvg = document.getElementById('posBrosurPressSvg');
                            const planoSvg = document.getElementById('posBrosurPlanoSvg');
                            this.drawPosBrosurSvg(pressSvg, payload.pressW, payload.pressH, payload.prodW, payload.prodH, payload.up, 'up');
                            if (payload.method !== 'digital') {
                                this.drawPosBrosurSvg(planoSvg, payload.planoW, payload.planoH, payload.pressW, payload.pressH, payload.planoYield, 'lembar mesin');
                            }
                        });
                    } else if (payload.kind === 'a3plus') {
                        this.$nextTick(() => this.renderPosA3Svg());
                    } else if (payload.kind === 'lf_roll') {
                        this.$nextTick(() => this.renderPosLfSvg());
                    }
                },

                drawPosBrosurSvg(svg, sheetW, sheetH, pieceW, pieceH, count, label) {
                    if (!svg) return;
                    const ns = 'http://www.w3.org/2000/svg';
                    const isDark = document.documentElement.classList.contains('dark');
                    const vw = 360, vh = 220, padX = 24, padTop = 14, padBottom = 32;
                    const safeCount = Math.max(1, Number(count) || 1);
                    const sW = Math.max(1, Number(sheetW) || 32.5);
                    const sH = Math.max(1, Number(sheetH) || 48.5);
                    const pW = Math.max(1, Number(pieceW) || 10);
                    const pH = Math.max(1, Number(pieceH) || 14.8);
                    const scale = Math.min((vw - padX * 2) / sW, (vh - padTop - padBottom) / sH);
                    const rectW = sW * scale, rectH = sH * scale;
                    const sx = (vw - rectW) / 2, sy = padTop + ((vh - padTop - padBottom - rectH) / 2);

                    const sheet = document.createElementNS(ns, 'rect');
                    sheet.setAttribute('x', sx); sheet.setAttribute('y', sy);
                    sheet.setAttribute('width', rectW); sheet.setAttribute('height', rectH);
                    sheet.setAttribute('rx', '6');
                    sheet.setAttribute('fill', isDark ? 'rgba(255,255,255,0.03)' : 'rgba(15,23,42,0.02)');
                    sheet.setAttribute('stroke', isDark ? '#4b6ba8' : '#94a3b8');
                    sheet.setAttribute('stroke-width', '1.4');
                    svg.replaceChildren(sheet);

                    let best = null;
                    for (const rot of [false, true]) {
                        const iw = rot ? pH : pW, ih = rot ? pW : pH;
                        for (let cols = 1; cols <= safeCount; cols++) {
                            const rows = Math.ceil(safeCount / cols);
                            if (cols * iw > sW + 0.01 || rows * ih > sH + 0.01) continue;
                            const fill = (cols * iw / sW) * (rows * ih / sH);
                            const score = fill - Math.abs((cols * iw / sW) - (rows * ih / sH)) * 0.02;
                            if (!best || score > best.score) best = { cols, rows, iw, ih, score };
                        }
                    }
                    if (!best) {
                        const cols = Math.ceil(Math.sqrt(safeCount));
                        best = { cols, rows: Math.ceil(safeCount / cols), iw: sW / cols, ih: sH / Math.ceil(safeCount / cols) };
                    }
                    const cellW = best.iw * scale, cellH = best.ih * scale;
                    const gx = Math.max(0, (rectW - best.cols * cellW) / (best.cols + 1));
                    const gy = Math.max(0, (rectH - best.rows * cellH) / (best.rows + 1));

                    for (let i = 0; i < safeCount; i++) {
                        const c = i % best.cols, r = Math.floor(i / best.cols);
                        const rect = document.createElementNS(ns, 'rect');
                        rect.setAttribute('x', sx + gx + c * (cellW + gx));
                        rect.setAttribute('y', sy + gy + r * (cellH + gy));
                        rect.setAttribute('width', Math.max(1, cellW));
                        rect.setAttribute('height', Math.max(1, cellH));
                        rect.setAttribute('rx', '3');
                        rect.setAttribute('fill', isDark ? 'rgba(194,168,87,0.22)' : 'rgba(37,99,235,0.14)');
                        rect.setAttribute('stroke', isDark ? '#c2a857' : '#2563eb');
                        rect.setAttribute('stroke-width', '1.2');
                        svg.appendChild(rect);
                    }
                    const txt = document.createElementNS(ns, 'text');
                    txt.setAttribute('x', vw / 2); txt.setAttribute('y', vh - 10);
                    txt.setAttribute('text-anchor', 'middle');
                    txt.setAttribute('fill', isDark ? '#9fb0d0' : '#475569');
                    txt.setAttribute('font-size', '11'); txt.setAttribute('font-weight', '600');
                    txt.textContent = `${sW} × ${sH} cm · ${safeCount} ${label}`;
                    svg.appendChild(txt);
                    svg.setAttribute('viewBox', `0 0 ${vw} ${vh}`);
                },

                closeProductModal() {
                    this.selectedProduct = null;
                    this.editingCartUid = null;
                },

                openProductModal(prod) {
                    this.editingCartUid = null;
                    this.selectedProduct = prod;
                    this.modalSlide = 0;
                    this.zoomOpen = false;
                    this.merchForm.notes = '';
                    this.displayForm.notes = '';
                    this.displayCalc = { loading: false, subtotal: 0, meta: '', specs: '', unit: 'pcs', qty: 1, error: '' };
                    const t = prod.merch_type;
                    if (t === 'lanyard') this.merchForm.qty = 10;
                    else if (t === 'nametag') {
                        this.merchForm.qty = 5;
                        if (this.merchPricing.nametag?.length) {
                            this.merchForm.nametagCode = this.merchPricing.nametag[0].type_code;
                        }
                    }
                    else if (t === 'plakat') this.merchForm.qty = 1;
                    else if (t === 'nota') this.merchForm.qty = 1;
                    else if (t === 'mug') this.merchForm.qty = 12;
                    else if (t === 'pvccard') this.merchForm.qty = 20;
                    else if (t === 'akrilikuv') {
                        if (prod.akrilik_group === 'akrilik') {
                            this.merchForm.akrilikVariant = 'standee';
                            this.merchForm.qty = 1;
                        } else {
                            this.merchForm.akrilikVariant = 'gantungan_1muka';
                            this.merchForm.qty = 12;
                        }
                    }

                    const dt = prod.display_engine_type;
                    if (dt === 'brochure') {
                        this.displayForm.brochureProductId = this.displayMaster.brochureProducts?.[0]?.id || null;
                        this.displayForm.brochureMaterialId = this.displayMaster.brochureMaterials?.[0]?.id || null;
                        this.displayForm.brochureSides = 1;
                        this.displayForm.brochureQtyType = 'pieces';
                        this.displayForm.brochureQty = 100;
                        this.scheduleDisplayCalc();
                    } else if (dt === 'calendar') {
                        this.displayForm.calendarType = 'dinding';
                        const list = this.filteredCalendarProducts;
                        this.displayForm.calendarProductId = list[0]?.id || null;
                        this.displayForm.calendarMaterialId = this.displayMaster.calendarMaterials?.[0]?.id || null;
                        this.displayForm.calendarLeaf = 7;
                        this.displayForm.calendarLam = 'none';
                        this.displayForm.calendarFinishing = 'auto';
                        this.displayForm.calendarSupportType = 'printing_fc';
                        this.displayForm.calendarBoardType = 'boot_30';
                        this.displayForm.qty = 50;
                        this.scheduleDisplayCalc();
                    } else if (dt === 'display_lf') {
                        this.displayForm.qty = 1;
                        this.loadDisplayLfOptions(prod);
                    } else if (dt === 'display_a3') {
                        this.displayForm.qty = 1;
                        this.displayForm.a3PrintSide = '1';
                        this.loadDisplayA3Options(prod);
                    } else if (dt === 'a3plus_sheet') {
                        this.displayForm.a3SheetMode = 'layout';
                        this.displayForm.a3SheetPrintSide = '1';
                        this.displayForm.a3SheetQty = 10;
                        this.displayForm.a3SheetLamination = 'none';
                        this.displayForm.a3SheetCutting = 'none';
                        this.displayForm.a3SheetPotongOverride = '';
                        this.displayForm.a3SheetSizes = [{ length: 9, width: 5.5, qty: 100 }];
                        this.loadA3PlusSheetOptions(prod);
                    } else if (dt === 'lf_roll') {
                        this.displayForm.lfRollSizes = [{ length: 200, width: 100, qty: 1 }];
                        this.loadLfRollOptions(prod);
                    }
                },

                editCartItem(item) {
                    if (!item) return;
                    const prod = (this.products || []).find(p => String(p.id) === String(item.productId))
                        || (this.products || []).find(p => p.name === item.name);
                    if (!prod) return;

                    this.editingCartUid = item.uid;
                    this.selectedProduct = prod;
                    this.modalSlide = 0;
                    this.zoomOpen = false;
                    this.displayCalc = { loading: false, subtotal: 0, meta: '', specs: '', unit: 'pcs', qty: 1, error: '', previewPayload: null, previewSummary: '' };

                    const st = item.editState;
                    if (prod.merch_type) {
                        if (st?.kind === 'merch' && st.merchForm) {
                            this.merchForm = { ...this.merchForm, ...JSON.parse(JSON.stringify(st.merchForm)) };
                        } else {
                            this.merchForm.qty = Math.max(1, parseInt(item.qty, 10) || 1);
                        }
                        return;
                    }

                    const dt = prod.display_engine_type;
                    const df = (st?.kind === 'display' && st.displayForm) ? st.displayForm : null;
                    if (dt === 'brochure') {
                        this.displayForm.brochureProductId = df?.brochureProductId ?? (this.displayMaster.brochureProducts?.[0]?.id || null);
                        this.displayForm.brochureMaterialId = df?.brochureMaterialId ?? (this.displayMaster.brochureMaterials?.[0]?.id || null);
                        this.displayForm.brochureSides = df?.brochureSides ?? 1;
                        this.displayForm.brochureQtyType = df?.brochureQtyType ?? (item.unit === 'rim' ? 'rims' : 'pieces');
                        this.displayForm.brochureQty = df?.brochureQty ?? (Math.max(1, parseInt(item.qty, 10) || 100));
                        this.displayForm.notes = df?.notes ?? '';
                        this.scheduleDisplayCalc();
                    } else if (dt === 'calendar') {
                        this.displayForm.calendarType = df?.calendarType ?? 'dinding';
                        const list = this.filteredCalendarProducts;
                        this.displayForm.calendarProductId = df?.calendarProductId ?? (list[0]?.id || null);
                        this.displayForm.calendarMaterialId = df?.calendarMaterialId ?? (this.displayMaster.calendarMaterials?.[0]?.id || null);
                        this.displayForm.calendarLeaf = df?.calendarLeaf ?? 7;
                        this.displayForm.calendarLam = df?.calendarLam ?? 'none';
                        this.displayForm.calendarFinishing = df?.calendarFinishing ?? 'auto';
                        this.displayForm.calendarSupportType = df?.calendarSupportType ?? 'printing_fc';
                        this.displayForm.calendarBoardType = df?.calendarBoardType ?? 'boot_30';
                        this.displayForm.qty = df?.qty ?? (Math.max(1, parseInt(item.qty, 10) || 50));
                        this.displayForm.notes = df?.notes ?? '';
                        this.scheduleDisplayCalc();
                    } else if (dt === 'display_lf') {
                        this.displayForm.qty = df?.qty ?? (Math.max(1, parseInt(item.qty, 10) || 1));
                        this.loadDisplayLfOptions(prod, df);
                    } else if (dt === 'display_a3') {
                        this.displayForm.qty = df?.qty ?? (Math.max(1, parseInt(item.qty, 10) || 1));
                        this.displayForm.a3PrintSide = df?.a3PrintSide ?? '1';
                        this.loadDisplayA3Options(prod, df);
                    } else if (dt === 'a3plus_sheet') {
                        this.loadA3PlusSheetOptions(prod, df);
                    } else if (dt === 'lf_roll') {
                        this.loadLfRollOptions(prod, df);
                    }
                },

                addConfiguredMerchToCart() {
                    if (!this.selectedProduct || !this.selectedProduct.merch_type) return;
                    const p = this.selectedProduct;
                    const calc = this.activeMerchCalc;
                    const qty = Math.max(1, parseInt(this.merchForm.qty, 10) || 1);
                    const noteStr = this.merchForm.notes.trim();
                    const itemObj = {
                        uid: this.editingCartUid !== null ? this.editingCartUid : this.cartSeq++,
                        productId: p.id,
                        image: (p.images && p.images.length > 0) ? p.images[0] : null,
                        name: p.name,
                        tag: p.tag,
                        specs: calc.specs + (noteStr ? ` · Catatan: ${noteStr}` : ''),
                        qty: qty,
                        unit: calc.unit,
                        subtotal: calc.subtotal,
                        editState: {
                            kind: 'merch',
                            merch_type: p.merch_type,
                            merchForm: JSON.parse(JSON.stringify(this.merchForm))
                        }
                    };
                    if (this.editingCartUid !== null) {
                        const idx = this.cart.findIndex(it => it.uid === this.editingCartUid);
                        if (idx !== -1) {
                            this.cart.splice(idx, 1, itemObj);
                        } else {
                            this.cart.push(itemObj);
                        }
                    } else {
                        this.cart.push(itemObj);
                    }
                    this.saveOrderState();
                    this.closeProductModal();
                },

                removeCartItem(uid) {
                    this.cart = this.cart.filter(it => it.uid !== uid);
                    this.saveOrderState();
                },

                openZoomModal(idx) {
                    this.zoomSlide = idx || 0;
                    this.zoomOpen = true;
                },

                handleEscapeKey() {
                    if (this.qrisModalOpen) {
                        this.qrisModalOpen = false;
                        return;
                    }
                    if (this.posPreviewOpen) {
                        this.posPreviewOpen = false;
                        return;
                    }
                    if (this.zoomOpen) {
                        this.zoomOpen = false;
                        return;
                    }
                    if (this.selectedProduct !== null) {
                        this.closeProductModal();
                        return;
                    }
                    if (this.showReceiptModal) {
                        this.showReceiptModal = false;
                    }
                },

                resetOrder() {
                    this.cart = [];
                    this.cartSeq = 1;
                    this.guestName = '';
                    this.guestPhone = '';
                    this.cetakiaCustomerId = '';
                    this.cetakiaCustomerCode = '';
                    const defSales = this.salesUsers?.[0];
                    this.cetakiaUserId = defSales?.id || '';
                    this.salesQuery = defSales ? `${defSales.name} (${defSales.role_name || defSales.role || 'Sales'})` : '';
                    this.salesDropdownOpen = false;
                    this.quotationFeedback = { type: '', message: '', code: '' };
                    this.cetakiaTerms = '0';
                    this.billTo = '';
                    this.shipTo = '';
                    this.custDropdownOpen = false;
                    this.receiptCode = '#POS-' + String(Math.floor(100 + Math.random() * 900));
                    this.searchQuery = '';
                    this.activeCategory = 'all';
                    this.selectedProduct = null;
                    this.editingCartUid = null;
                    this.zoomOpen = false;
                    this.showReceiptModal = false;
                    try {
                        localStorage.removeItem('pos_kiosk_order_state_v1');
                    } catch (e) {}
                },

                formatRp(val) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(val) || 0);
                }
            };
        }
    </script>
</body>
</html>
