@extends('user_master')

@section('contents')
    <!-- ═══ HERO ═══ -->
    <section id="hero" class="relative min-h-[88vh] flex items-center pt-20 pb-16 overflow-hidden">
        <div class="absolute -top-20 right-0 w-[34rem] h-[34rem] bg-accent/10 rounded-full blur-3xl pointer-events-none"
            aria-hidden="true"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-zinc-200/50 dark:bg-zinc-800/30 rounded-full blur-3xl pointer-events-none"
            aria-hidden="true"></div>
        <div class="absolute inset-0 pointer-events-none opacity-[0.035] dark:opacity-[0.06]"
            style="background-image: radial-gradient(currentColor 1px, transparent 1px); background-size: 28px 28px;"
            aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-16 w-full">
            <div class="grid lg:grid-cols-[1.05fr_0.95fr] gap-14 lg:gap-20 items-center">

                <div>
                    <p
                        class="reveal inline-flex items-center gap-3 text-xs md:text-sm font-semibold text-accent tracking-[0.2em] uppercase mb-6">
                        <span class="w-8 h-px bg-accent" aria-hidden="true"></span>
                        Solusi Cetak untuk Bisnis & Kebutuhan Anda
                    </p>
                    <h1
                        class="reveal d1 font-display font-bold text-5xl md:text-6xl lg:text-[4.5rem] leading-[1.04] tracking-tight text-zinc-900 dark:text-white mb-7">
                        Cetak ide Anda,<br>
                        <span class="text-accent">wujudkan</span> dengan kami.
                    </h1>
                    <p
                        class="reveal d2 text-base md:text-lg text-zinc-600 dark:text-zinc-300 leading-relaxed max-w-xl mb-9">
                        Mulai dari Cetak Lembaran (A3+), Spanduk &amp; Format Besar, Display Promosi (Brosur &amp; Kalender),
                        Identitas Korporat, Formulir Administrasi, hingga Souvenir &amp; Merchandise—pilih material dan
                        finishing sesuai kebutuhan, cek estimasi harga, lalu tambah ke keranjang atau ajukan penawaran resmi.
                    </p>
                    <div class="reveal d3 flex flex-wrap gap-4">
                        <a href="#products"
                            class="shimmer inline-flex items-center gap-2 bg-zinc-900 dark:bg-accent text-white font-semibold px-7 py-3.5 rounded-full shadow-lg shadow-zinc-900/10 dark:shadow-accent/20 hover:bg-zinc-700 dark:hover:brightness-110 transition text-sm">
                            Jelajahi Produk
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>
                        <a href="{{ route('user_products') }}"
                            class="inline-flex items-center gap-2 border border-zinc-300 dark:border-zinc-700 text-zinc-700 dark:text-zinc-200 font-medium px-7 py-3.5 rounded-full hover:border-accent hover:text-accent transition-colors text-sm">
                            Lihat Semua Katalog
                        </a>
                    </div>
                    <div
                        class="reveal d4 flex flex-wrap gap-x-9 gap-y-5 mt-12 pt-7 border-t border-zinc-200 dark:border-zinc-800">
                        <div>
                            <p class="font-display font-bold text-3xl text-zinc-900 dark:text-white">25+</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Pilihan Produk</p>
                        </div>
                        <div>
                            <p class="font-display font-bold text-3xl text-zinc-900 dark:text-white">6</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Kategori Layanan</p>
                        </div>
                        <div>
                            <p class="font-display font-bold text-3xl text-zinc-900 dark:text-white">4</p>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Lini Produksi</p>
                        </div>
                    </div>
                </div>

                <div class="reveal d2 relative flex justify-center lg:justify-end">
                    <div class="absolute inset-8 rounded-[2.5rem] bg-accent/15 blur-2xl" aria-hidden="true"></div>
                    <div class="relative w-full max-w-[460px]">
                        <div class="absolute -top-5 -right-4 md:-right-6 w-28 h-28 rounded-3xl border border-accent/30 rotate-12"
                            aria-hidden="true"></div>
                        <div class="absolute -bottom-4 -left-4 w-24 h-24 rounded-full border-[10px] border-accent/20"
                            aria-hidden="true"></div>
                        <div
                            class="relative aspect-[4/4.25] overflow-hidden rounded-[2rem] border border-zinc-200/80 dark:!border-white/15 bg-zinc-100 dark:bg-zinc-900 shadow-2xl shadow-zinc-900/15"
                            x-data="{ heroLoaded: false }"
                            x-init="$nextTick(() => { if ($refs.heroImg && $refs.heroImg.complete && $refs.heroImg.naturalWidth > 0) heroLoaded = true; })">
                            <div x-show="!heroLoaded"
                                class="absolute inset-0 bg-zinc-200 dark:bg-white/10 skeleton-wave transition-opacity duration-300"></div>
                            <img x-ref="heroImg" src="{{ asset('images/hero-printing-showcase.jpg') }}"
                                alt="Showcase produk cetak nyata Cipta Grafika: brosur, kalender, lanyard ID card, mug, plakat akrilik, buku nota, dan spanduk"
                                loading="lazy" decoding="async"
                                x-on:load="if ($el.naturalWidth > 0) heroLoaded = true"
                                x-on:error="heroLoaded = true"
                                class="absolute inset-0 w-full h-full object-cover opacity-0 transition-all duration-700"
                                :class="heroLoaded ? '!opacity-100 scale-100' : 'opacity-0 scale-[1.02]'">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0b162c]/90 via-[#0b162c]/20 to-transparent"
                                aria-hidden="true"></div>
                            <div class="absolute inset-x-0 bottom-0 p-6 md:p-8">
                                <span
                                    class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/15 px-3 py-1.5 text-xs font-medium text-white backdrop-blur-md">
                                    <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                                    A3+ · Large Format · Offset · Merchandise
                                </span>
                                <h2 class="mt-4 font-display font-bold text-2xl md:text-3xl text-white">
                                    Beragam Hasil Cetak
                                </h2>
                                <p class="mt-1 text-sm text-white/80">
                                    Brosur · Kalender · Spanduk · ID Card · Souvenir
                                </p>
                            </div>
                        </div>
                        <div
                            class="absolute -top-5 left-5 md:left-8 flex items-center gap-3 rounded-2xl border border-white/20 bg-[#0b162c]/65 backdrop-blur-md px-4 py-3 shadow-xl shadow-black/20">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent/20 text-accent">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 16.5v-9ZM8 9h8M8 12h8m-8 3h4" />
                                </svg>
                            </span>
                            <span>
                                <span class="block text-xs text-white/75">Cetak sesuai kebutuhan</span>
                                <span class="block text-sm font-semibold text-white">Material &amp; finishing
                                    pilihan</span>
                            </span>
                        </div>
                        <div
                            class="absolute -bottom-5 right-4 md:right-8 rounded-full bg-accent px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-accent/25">
                            Partner Cetak Anda
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ═══ PRODUCTS ═══ -->
    <section id="products" class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <div
                class="reveal mb-14 grid gap-5 py-5 sm:grid-cols-3 sm:gap-0">
                <div class="flex items-center gap-3 sm:pr-5">
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-accent/10 text-accent">
                        <i class="bi bi-grid-1x2 text-lg" aria-hidden="true"></i>
                    </span>
                    <span>
                        <span
                            class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-zinc-400 dark:text-zinc-500">
                            Pilihan produk
                        </span>
                        <span class="mt-1 block text-sm font-semibold text-zinc-800 dark:text-zinc-100 leading-snug">
                            Cetak Lembaran (A3+), Spanduk &amp; Format Besar, Display Promosi, Identitas Korporat, Formulir Administrasi &amp; Souvenir
                        </span>
                    </span>
                </div>
                <div class="flex items-center gap-3 sm:px-5">
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-accent/10 text-accent">
                        <i class="bi bi-sliders text-lg" aria-hidden="true"></i>
                    </span>
                    <span>
                        <span
                            class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-zinc-400 dark:text-zinc-500">
                            Sesuai kebutuhan
                        </span>
                        <span class="mt-1 block text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                            Material &amp; finishing pilihan
                        </span>
                    </span>
                </div>
                <div class="flex items-center gap-3 sm:pl-5">
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-accent/10 text-accent">
                        <i class="bi bi-calculator text-lg" aria-hidden="true"></i>
                    </span>
                    <span>
                        <span
                            class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-zinc-400 dark:text-zinc-500">
                            Lebih terencana
                        </span>
                        <span class="mt-1 block text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                            Cek estimasi sebelum pesan
                        </span>
                    </span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-14">
                <div>
                    <p class="reveal text-xs font-medium text-accent tracking-widest uppercase mb-3">PALING SERING DICETAK
                    </p>
                    <h2 class="reveal d1 font-display font-bold text-4xl md:text-5xl text-zinc-900 dark:text-white">Mulai
                        dari yang bisnis kamu butuhkan.</h2>
                </div>
                <a href="{{ route('user_products') }}"
                    class="reveal d1 text-sm font-medium text-zinc-500 dark:text-zinc-400 hover:text-accent transition-colors self-start sm:self-auto nl">Lihat
                    semua produk →</a>
            </div>



            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-6">

                @forelse ($products as $product)
                    <article
                        class="project-card group flex h-full flex-col rounded-xl sm:rounded-2xl overflow-hidden bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:!border-white/15 shadow-sm hover:-translate-y-1 hover:border-accent dark:hover:!border-accent hover:shadow-xl hover:shadow-zinc-900/10 dark:hover:shadow-black/30 transition-[transform,box-shadow,border-color] duration-200">
                        <a href="{{ $product['url'] }}"
                            class="relative block photo-frame w-full h-32 sm:h-52 overflow-hidden bg-zinc-100 dark:bg-zinc-800"
                            x-data="{ imgLoaded: false, imgError: false }"
                            x-init="$nextTick(() => { if ($refs.cardImg && $refs.cardImg.complete && $refs.cardImg.naturalWidth > 0) imgLoaded = true; })">
                            @if ($product['cover_url'])
                                <div x-show="!imgLoaded && !imgError"
                                    class="absolute inset-0 bg-zinc-200 dark:bg-white/10 skeleton-wave transition-opacity duration-300"></div>
                                <div x-show="imgError"
                                    class="absolute inset-0 flex flex-col items-center justify-center gap-1.5 sm:gap-2 text-zinc-400 bg-zinc-100 dark:bg-zinc-800/90">
                                    <i class="bi bi-image text-2xl sm:text-3xl opacity-50" aria-hidden="true"></i>
                                    <span class="text-[10px] sm:text-xs text-center px-2">Gambar segera tersedia</span>
                                </div>
                                <img x-ref="cardImg" x-show="!imgError" src="{{ $product['cover_url'] }}" alt="{{ $product['title'] }}" loading="lazy" decoding="async"
                                    x-on:load="if ($el.naturalWidth > 0) imgLoaded = true"
                                    x-on:error="imgError = true; imgLoaded = true"
                                    class="catalog-lazy-img w-full h-full object-cover opacity-0 transition-[transform,opacity] duration-500 group-hover:scale-105"
                                    :class="imgLoaded ? '!opacity-100' : 'opacity-0'">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center gap-1.5 sm:gap-2 text-zinc-400">
                                    <i class="bi bi-image text-2xl sm:text-3xl" aria-hidden="true"></i>
                                    <span class="text-[10px] sm:text-xs text-center px-2">Gambar segera tersedia</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/65 via-transparent to-zinc-950/10"
                                aria-hidden="true"></div>
                            <span
                                class="absolute top-2 left-2 sm:top-3 sm:left-3 max-w-[70%] sm:max-w-[75%] truncate rounded-full border border-white/25 bg-zinc-950/75 px-2 py-1 sm:px-3 sm:py-1.5 text-[10px] sm:text-[11px] font-medium text-white">
                                {{ $product['engine_name'] ?? 'Large Format' }}
                            </span>
                            <span
                                class="absolute top-2 right-2 sm:top-3 sm:right-3 flex h-7 w-7 sm:h-9 sm:w-9 items-center justify-center rounded-full border border-white/25 bg-zinc-950/70 text-white transition-colors duration-200 group-hover:border-accent group-hover:bg-accent"
                                aria-hidden="true">
                                <i class="bi bi-arrow-up-right text-xs sm:text-sm"></i>
                            </span>
                            <span class="absolute bottom-2 left-2 right-2 sm:bottom-3 sm:left-3 sm:right-3 truncate text-[10.5px] sm:text-xs font-medium text-white/90">
                                {{ $product['category_name'] }}
                            </span>
                        </a>

                        <div class="flex flex-1 flex-col p-3 sm:p-5">
                            <div class="mb-1.5 sm:mb-3 flex items-center gap-1.5 sm:gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-accent shrink-0" aria-hidden="true"></span>
                                <span
                                    class="text-[10px] sm:text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400 truncate">
                                    Produk cetak
                                </span>
                            </div>

                            <a href="{{ $product['url'] }}">
                                <h3
                                    class="font-display font-bold text-[13px] sm:text-lg leading-snug text-zinc-900 dark:text-white mb-1.5 sm:mb-2 line-clamp-2 group-hover:text-accent transition-colors">
                                    {{ $product['title'] }}
                                </h3>
                            </a>

                            <p class="flex-1 text-[11px] sm:text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed mb-3 sm:mb-5 line-clamp-2">
                                {{ $product['desc'] }}
                            </p>

                            <div class="mt-auto border-t border-zinc-100 dark:border-zinc-800 pt-2.5 sm:pt-4">
                                <a href="{{ $product['url'] }}"
                                    class="inline-flex w-full items-center justify-between text-[11px] sm:text-sm font-semibold text-zinc-800 dark:text-zinc-200 group-hover:text-accent transition-colors">
                                    <span class="sm:hidden">Lihat detail</span>
                                    <span class="hidden sm:inline">Lihat detail produk</span>
                                    <span
                                        class="flex h-6 w-6 sm:h-8 sm:w-8 items-center justify-center rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 transition-colors group-hover:bg-accent/10 group-hover:text-accent shrink-0"
                                        aria-hidden="true">
                                        <i class="bi bi-arrow-right text-xs sm:text-sm"></i>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="col-span-2 md:col-span-4 text-sm text-zinc-500 dark:text-zinc-400">
                        Produk belum tersedia.
                    </p>
                @endforelse

            </div>
        </div>
    </section>

    <style>
        #blog .faq-card {
            transition:
                opacity .6s cubic-bezier(.4, 0, .2, 1),
                transform .6s cubic-bezier(.4, 0, .2, 1),
                background-color .15s ease,
                border-color .15s ease;
            transition-delay:
                var(--faq-reveal-delay, 0s),
                var(--faq-reveal-delay, 0s),
                0s,
                0s;
        }

        #blog .faq-card.d1 {
            --faq-reveal-delay: .08s;
        }

        #blog .faq-card.d2 {
            --faq-reveal-delay: .16s;
        }

        #blog .faq-card.d3 {
            --faq-reveal-delay: .24s;
        }

        #blog .faq-card.d4 {
            --faq-reveal-delay: .32s;
        }
    </style>

    <!-- ═══ BLOG ═══ -->
    <section id="blog" class="py-24">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-14">
                <div>
                    <p class="reveal text-xs font-medium text-accent tracking-widest uppercase mb-3">Pertanyaan Umum</p>
                    <h2 class="reveal d1 font-display font-bold text-4xl md:text-5xl text-zinc-900 dark:text-white">
                        Informasi
                        penting sebelum memilih produk dan membuat pesanan.</h2>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-6"
                    style="height: auto; display: flex; justify-content: center; align-items: center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="90%" height="400" viewBox="0 0 32 32"
                        fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round"
                        stroke-linejoin="round" class="text-[#16294d] dark:text-[#c2a857]">

                        <!-- Oval Speech Bubble -->
                        <path d="M10 6h12a7 7 0 0 1 0 14H14l-5 4 1.5-4H10a7 7 0 0 1 0-14Z" />

                        <!-- Q&A -->
                        <text x="9" y="15.5" font-family="DynaPuff, sans-serif" font-size="7" font-weight="300"
                            fill="currentColor" stroke="none">
                            Q<tspan font-size="5">&amp;</tspan>A
                        </text>
                    </svg>
                </div>
                <div class="flex flex-col gap-4">

                    <!-- FAQ 1 -->
                    <article
                        class="faq-card reveal d1 bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200/90 dark:!border-white/15 overflow-hidden hover:border-accent dark:hover:!border-accent">
                        <button type="button"
                            class="faq-toggle w-full flex items-center justify-between gap-6 p-6 text-left">
                            <span class="font-display font-bold text-lg text-zinc-900 dark:text-white">
                                Produk apa saja yang tersedia di katalog Cipta Grafika?
                            </span>

                            <span
                                class="faq-icon shrink-0 text-2xl font-light text-accent transition-transform duration-300">
                                +
                            </span>

                        </button>

                        <div class="faq-content grid grid-rows-[0fr] transition-[grid-template-rows] duration-300">
                            <div class="overflow-hidden">
                                <p class="px-6 pb-6 text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                                    Katalog mencakup Cetak Lembaran (A3+), Spanduk &amp; Format Besar (Banner, Sticker, dan Display
                                    Promosi), Cetak Brosur &amp; Flyer (Offset &amp; A3+), Kalender Dinding &amp; Meja, Identitas Korporat
                                    (Kartu PVC / ID Card, Papan Nama Dada, Tali Lanyard), Formulir Administrasi (Buku Nota NCR
                                    &amp; HVS), hingga Souvenir &amp; Merchandise (Plakat Akrilik &amp; Kayu, Mug Sublimasi,
                                    Akrilik UV, dan Gantungan Kunci Custom).
                                </p>
                            </div>
                        </div>
                    </article>


                    <!-- FAQ 2 -->
                    <article
                        class="faq-card reveal d2 bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200/90 dark:!border-white/15 overflow-hidden hover:border-accent dark:hover:!border-accent">
                        <button type="button"
                            class="faq-toggle w-full flex items-center justify-between gap-6 p-6 text-left">

                            <span class="font-display font-bold text-lg text-zinc-900 dark:text-white">
                                Bagaimana cara menghitung estimasi harga untuk 1 item atau beberapa item sekaligus?
                            </span>

                            <span
                                class="faq-icon shrink-0 text-2xl font-light text-accent transition-transform duration-300">
                                +
                            </span>

                        </button>

                        <div class="faq-content grid grid-rows-[0fr] transition-[grid-template-rows] duration-300">
                            <div class="overflow-hidden">
                                <p class="px-6 pb-6 text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                                    Buka halaman detail produk, lalu lengkapi material/varian, ukuran, jumlah, dan finishing.
                                    Estimasi biaya akan dihitung otomatis secara real-time. Untuk memesan beberapa jenis produk
                                    sekaligus, klik <strong>Tambahkan ke Keranjang</strong> (atau <strong>Tambah ke Daftar Item
                                    Pesanan</strong> untuk multi-varian di produk yang sama), lalu lanjutkan via WhatsApp Admin
                                    atau <strong>Ajukan Penawaran Resmi</strong>.
                                </p>
                            </div>
                        </div>
                    </article>


                    <!-- FAQ 3 -->
                    <article
                        class="faq-card reveal d3 bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200/90 dark:!border-white/15 overflow-hidden hover:border-accent dark:hover:!border-accent">
                        <button type="button"
                            class="faq-toggle w-full flex items-center justify-between gap-6 p-6 text-left">

                            <span class="font-display font-bold text-lg text-zinc-900 dark:text-white">
                                Apakah tersedia preview layout atau mockup sebelum memesan?
                            </span>

                            <span
                                class="faq-icon shrink-0 text-2xl font-light text-accent transition-transform duration-300">
                                +
                            </span>

                        </button>

                        <div class="faq-content grid grid-rows-[0fr] transition-[grid-template-rows] duration-300">
                            <div class="overflow-hidden">
                                <p class="px-6 pb-6 text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                                    Ya. Produk Digital Print A3+ dan Large Format dilengkapi <strong>Preview Layout</strong>
                                    (termasuk susunan multi-ukuran pada lembar A3+ maupun lebar roll), Cetak Brosur menampilkan
                                    ilustrasi pembagian kertas plano/mesin, dan produk Kalender menyediakan <strong>Preview
                                    Mockup Halaman</strong> (1 s/d 13 lembar) sesuai tipe dinding atau meja.
                                </p>
                            </div>
                        </div>
                    </article>

                    <!-- FAQ 4 -->
                    <article
                        class="faq-card reveal d4 bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200/90 dark:!border-white/15 overflow-hidden hover:border-accent dark:hover:!border-accent">
                        <button type="button"
                            class="faq-toggle w-full flex items-center justify-between gap-6 p-6 text-left">
                            <span class="font-display font-bold text-lg text-zinc-900 dark:text-white">
                                Apakah semua produk tersedia di setiap lokasi atau cabang?
                            </span>
                            <span
                                class="faq-icon shrink-0 text-2xl font-light text-accent transition-transform duration-300">
                                +
                            </span>
                        </button>
                        <div class="faq-content grid grid-rows-[0fr] transition-[grid-template-rows] duration-300">
                            <div class="overflow-hidden">
                                <p class="px-6 pb-6 text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                                    Saat ini pemesanan melalui katalog online diproses melalui lokasi/cabang Purwakarta.
                                    Untuk kebutuhan cabang lain atau pengiriman ke luar kota, Anda dapat langsung berkonsultasi
                                    dengan tim kami melalui tombol WhatsApp Admin.
                                </p>
                            </div>
                        </div>
                    </article>

                    <!-- FAQ 5 -->
                    <article
                        class="faq-card reveal d5 bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200/90 dark:!border-white/15 overflow-hidden hover:border-accent dark:hover:!border-accent">
                        <button type="button"
                            class="faq-toggle w-full flex items-center justify-between gap-6 p-6 text-left">
                            <span class="font-display font-bold text-lg text-zinc-900 dark:text-white">
                                Bagaimana jika ukuran material Large Format atau pilihan laminasi saya berbeda?
                            </span>
                            <span
                                class="faq-icon shrink-0 text-2xl font-light text-accent transition-transform duration-300">
                                +
                            </span>
                        </button>
                        <div class="faq-content grid grid-rows-[0fr] transition-[grid-template-rows] duration-300">
                            <div class="overflow-hidden">
                                <p class="px-6 pb-6 text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                                    Masukkan panjang dan lebar produk pada form (Anda juga dapat menambahkan beberapa ukuran
                                    sekaligus pada bahan yang sama). Jika opsi ukuran material custom tersedia, pilih ukuran
                                    referensi terlebih dahulu lalu pilih “Custom / Input Manual”. Untuk laminasi, pilih opsi
                                    yang sesuai atau pilih “Tanpa Laminasi”.
                                </p>
                            </div>
                        </div>
                    </article>

                    <!-- FAQ 6 -->
                    <article
                        class="faq-card reveal d6 bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200/90 dark:!border-white/15 overflow-hidden hover:border-accent dark:hover:!border-accent">
                        <button type="button"
                            class="faq-toggle w-full flex items-center justify-between gap-6 p-6 text-left">
                            <span class="font-display font-bold text-lg text-zinc-900 dark:text-white">
                                Format file desain apa yang sebaiknya disiapkan sebelum memesan?
                            </span>
                            <span
                                class="faq-icon shrink-0 text-2xl font-light text-accent transition-transform duration-300">
                                +
                            </span>
                        </button>
                        <div class="faq-content grid grid-rows-[0fr] transition-[grid-template-rows] duration-300">
                            <div class="overflow-hidden">
                                <p class="px-6 pb-6 text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                                    Siapkan file siap cetak dengan resolusi tinggi (minimal 300 dpi untuk cetak kecil/A3+ atau
                                    warna CMYK) dalam format PDF, CDR, AI, atau PNG/JPG tanpa kompresi pecah. Jika belum memiliki
                                    desain, pada beberapa produk seperti Plakat atau Nota tersedia opsi jasa setting desain.
                                </p>
                            </div>
                        </div>
                    </article>

                    <!-- FAQ 7 -->
                    <article
                        class="faq-card reveal d7 bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200/90 dark:!border-white/15 overflow-hidden hover:border-accent dark:hover:!border-accent">
                        <button type="button"
                            class="faq-toggle w-full flex items-center justify-between gap-6 p-6 text-left">
                            <span class="font-display font-bold text-lg text-zinc-900 dark:text-white">
                                Apakah harga estimasi sudah final dan bagaimana cara melanjutkan pesanan?
                            </span>
                            <span
                                class="faq-icon shrink-0 text-2xl font-light text-accent transition-transform duration-300">
                                +
                            </span>
                        </button>
                        <div class="faq-content grid grid-rows-[0fr] transition-[grid-template-rows] duration-300">
                            <div class="overflow-hidden">
                                <p class="px-6 pb-6 text-sm text-zinc-500 dark:text-zinc-400 leading-relaxed">
                                    Harga pada estimator merupakan acuan estimasi transparan sesuai konfigurasi yang dipilih
                                    (termasuk kode promo &amp; pembulatan bila berlaku) dan akan dikonfirmasi kembali sesuai
                                    detail file produksi. Anda dapat menekan <strong>Lanjutkan Pesanan</strong> untuk
                                    konsultasi via WhatsApp Admin, <strong>Tambahkan ke Keranjang</strong> untuk menggabungkan
                                    berbagai produk lintas kategori, atau <strong>Ajukan Penawaran Resmi</strong> langsung ke
                                    sistem penawaran (dilengkapi info transfer Bank BCA/Mandiri &amp; QRIS).
                                </p>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
