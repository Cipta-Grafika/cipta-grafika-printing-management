@extends('user_master')

@php
    $productDescription =
        'Pilih ukuran, bahan, sisi cetak, dan finishing sesuai kebutuhan Anda, lalu lihat estimasi harganya langsung di halaman ini.';
    $shareTitle = $product['title'] . ' | Cipta Grafika';
    $shareDescription =
        $product['type'] === 'gallery'
            ? 'Lihat contoh hasil cetak ' . $product['title'] . ' dengan ' . $product['label'] . ' dari Cipta Grafika.'
            : 'Lihat produk ' .
                $product['title'] .
                ' (' .
                $product['label'] .
                ') dan hitung estimasi harga cetaknya di Cipta Grafika.';
@endphp

@section('meta_title', $shareTitle)
@section('meta_description', $shareDescription)
@section('meta_url', request()->fullUrl())
@section('meta_image', $product['images'][0] ?? null)

@section('contents')
    <style>
        .select2-container--default .select2-results__option[aria-selected=true],
        .select2-container--default .select2-results__option--selected,
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-weight: 400 !important;
        }

        .estimator [hidden] {
            display: none !important;
        }

        .estimator-choice-source {
            display: none !important;
        }

        .estimator-choice-buttons:not(.grid) {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .estimator-choice-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(165px, 1fr));
            gap: 0.5rem;
        }

        @media (max-width: 420px) {
            .estimator-choice-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            }
        }

        .choice-search-hidden {
            display: none !important;
        }

        .estimator-material-wrap .estimator-choice-grid,
        .estimator-material-wrap .estimator-choice-buttons {
            max-height: 15.5rem;
            overflow-y: auto;
            padding-right: 0.25rem;
            scrollbar-width: thin;
            scrollbar-color: #c2a857 transparent;
        }

        .estimator-material-wrap .estimator-choice-grid::-webkit-scrollbar,
        .estimator-material-wrap .estimator-choice-buttons::-webkit-scrollbar {
            width: 5px;
        }

        .estimator-material-wrap .estimator-choice-grid::-webkit-scrollbar-track,
        .estimator-material-wrap .estimator-choice-buttons::-webkit-scrollbar-track {
            background: transparent;
        }

        .estimator-material-wrap .estimator-choice-grid::-webkit-scrollbar-thumb,
        .estimator-material-wrap .estimator-choice-buttons::-webkit-scrollbar-thumb {
            background: #c2a857;
            border-radius: 99px;
        }

        .estimator-material-wrap .estimator-choice-grid::-webkit-scrollbar-thumb:hover,
        .estimator-material-wrap .estimator-choice-buttons::-webkit-scrollbar-thumb:hover {
            background: #b09545;
        }

        .estimator-choice-buttons[hidden] {
            display: none;
        }

        .estimator-choice-button {
            border: 1px solid #e4e4e7;
            border-radius: 0.75rem;
            background: #ffffff;
            padding: 0.625rem 0.875rem;
            color: #3f3f46;
            font-size: 0.8125rem;
            font-weight: 500;
            line-height: 1.25rem;
            text-align: left;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: color 150ms, background-color 150ms, border-color 150ms, box-shadow 150ms;
        }

        .dark .estimator-choice-button {
            border-color: rgba(148, 163, 184, 0.24);
            background: rgba(255, 255, 255, 0.05);
            color: #e2e8f0;
            box-shadow: none;
        }

        .estimator-choice-button:hover:not(:disabled) {
            border-color: var(--est-gold, #c2a857);
            color: var(--est-gold-dark, #9f873f);
            background: rgba(194, 168, 87, 0.05);
        }

        .dark .estimator-choice-button:hover:not(:disabled) {
            border-color: var(--est-gold, #c2a857);
            color: #f3d982;
            background: rgba(194, 168, 87, 0.12);
        }

        .estimator-choice-button[aria-checked="true"] {
            border-color: var(--est-gold, #c2a857);
            background: rgb(194 168 87 / 14%);
            color: var(--est-gold-dark, #8c742f);
            font-weight: 600;
            box-shadow: 0 0 0 1px rgba(194, 168, 87, 0.25);
        }

        .dark .estimator-choice-button[aria-checked="true"] {
            background: rgb(194 168 87 / 22%);
            color: #f3d982;
            box-shadow: 0 0 0 1px rgba(194, 168, 87, 0.3);
        }

        .estimator-choice-button:disabled {
            cursor: not-allowed;
            opacity: 0.5;
        }

        /* Custom Modern Estimator Checkbox (Smooth & Elegant) */
        .custom-checkbox-card {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .custom-checkbox-box {
            box-sizing: border-box;
            transition: all 0.2s ease-in-out;
        }
        .custom-checkbox-card:hover .custom-checkbox-box {
            border-color: #c2a857 !important;
            background-color: rgba(194, 168, 87, 0.15) !important;
        }
        .custom-checkbox-input:checked + .custom-checkbox-box {
            background-color: #c2a857 !important;
            border-color: #c2a857 !important;
            box-shadow: 0 0 12px rgba(194, 168, 87, 0.45) !important;
        }
        .custom-checkbox-input:checked + .custom-checkbox-box i {
            opacity: 1 !important;
            transform: scale(1) !important;
            color: #ffffff !important;
        }
        .custom-checkbox-card:has(.custom-checkbox-input:checked) {
            border-color: #c2a857 !important;
            background-color: rgba(194, 168, 87, 0.08) !important;
        }
        .dark .custom-checkbox-card:has(.custom-checkbox-input:checked) {
            border-color: #c2a857 !important;
            background-color: rgba(194, 168, 87, 0.14) !important;
        }
        .custom-checkbox-input:focus-visible + .custom-checkbox-box {
            outline: 2px solid #c2a857;
            outline-offset: 2px;
        }

        /* Preset Quick Qty Buttons (Gold Active & Smooth Hover) */
        .nota-quick-qty,
        .nametag-quick-qty,
        .plakat-quick-qty,
        .lanyard-quick-qty {
            transition: all 0.15s ease-in-out;
        }
        .nota-quick-qty:not(.is-active):hover,
        .nametag-quick-qty:not(.is-active):hover,
        .plakat-quick-qty:not(.is-active):hover,
        .lanyard-quick-qty:not(.is-active):hover,
        .dark .nota-quick-qty:not(.is-active):hover,
        .dark .nametag-quick-qty:not(.is-active):hover,
        .dark .plakat-quick-qty:not(.is-active):hover,
        .dark .lanyard-quick-qty:not(.is-active):hover {
            border-color: #c2a857 !important;
            color: #c2a857 !important;
            background-color: rgba(194, 168, 87, 0.12) !important;
        }
        .nota-quick-qty.is-active,
        .nota-quick-qty.is-active:hover,
        .dark .nota-quick-qty.is-active,
        .dark .nota-quick-qty.is-active:hover,
        .nametag-quick-qty.is-active,
        .nametag-quick-qty.is-active:hover,
        .dark .nametag-quick-qty.is-active,
        .dark .nametag-quick-qty.is-active:hover,
        .plakat-quick-qty.is-active,
        .plakat-quick-qty.is-active:hover,
        .dark .plakat-quick-qty.is-active,
        .dark .plakat-quick-qty.is-active:hover,
        .lanyard-quick-qty.is-active,
        .lanyard-quick-qty.is-active:hover,
        .dark .lanyard-quick-qty.is-active,
        .dark .lanyard-quick-qty.is-active:hover {
            background-color: #c2a857 !important;
            color: #ffffff !important;
            border-color: #c2a857 !important;
            box-shadow: 0 0 10px rgba(194, 168, 87, 0.35) !important;
        }
    </style>

    <script>
        /* =========================
           SHARE PRODUCT
        ========================== */
        function shareProduct(title = '', description = '') {
            return {
                open: false,
                copied: false,
                title: title,
                description: description,
                url: window.location.href,

                share(platform) {
                    const currentUrl = window.location.href;
                    const url = encodeURIComponent(currentUrl);
                    const text = encodeURIComponent(this.title + ' - ' + this.description);
                    let shareUrl = '';

                    switch (platform) {
                        case 'whatsapp':
                            shareUrl = 'https://wa.me/?text=' + encodeURIComponent(this.title + '\n\n' + this.description + '\n\n' + currentUrl);
                            break;
                        case 'facebook':
                            shareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' + url;
                            break;
                        case 'x':
                            shareUrl = 'https://twitter.com/intent/tweet?text=' + text + '&url=' + url;
                            break;
                        case 'telegram':
                            shareUrl = 'https://t.me/share/url?url=' + url + '&text=' + text;
                            break;
                        case 'line':
                            shareUrl = 'https://social-plugins.line.me/lineit/share?url=' + url;
                            break;
                        case 'pinterest':
                            shareUrl = 'https://www.pinterest.com/pin/create/button/?url=' + url + '&description=' + text;
                            break;
                        case 'email':
                            window.location.href = 'mailto:?subject=' + encodeURIComponent(this.title) + '&body=' + encodeURIComponent(this.description + '\n\n' + currentUrl);
                            return;
                    }

                    if (shareUrl) {
                        window.open(shareUrl, '_blank', 'width=650,height=600');
                    }
                },

                async copyLink() {
                    const currentUrl = window.location.href;
                    try {
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            await navigator.clipboard.writeText(currentUrl);
                        } else {
                            throw new Error('Clipboard API unavailable');
                        }
                    } catch (error) {
                        const textarea = document.createElement('textarea');
                        textarea.value = currentUrl;
                        textarea.style.position = 'fixed';
                        textarea.style.opacity = '0';
                        document.body.appendChild(textarea);
                        textarea.select();
                        document.execCommand('copy');
                        textarea.remove();
                    }

                    this.copied = true;
                    setTimeout(() => {
                        this.copied = false;
                    }, 2500);
                },

                async shareNative() {
                    const currentUrl = window.location.href;
                    if (navigator.share) {
                        try {
                            await navigator.share({
                                title: this.title,
                                text: this.description,
                                url: currentUrl
                            });
                        } catch (error) {
                            // Canceled by user
                        }
                    } else {
                        this.copyLink();
                    }
                }
            };
        }
    </script>

    <div x-data="products()">
        <!-- ═══ CASE STUDY HEADER ═══ -->
        <article>

            <header class="pt-32 pb-10 max-w-4xl mx-auto px-6">

                <!-- =========================
                                                                                                                                                                            BACK LINK
                                                                                                                                                                        ========================== -->
                <a href="{{ route('user_products') }}"
                    class="inline-flex items-center gap-2
                       text-sm
                       text-zinc-500 dark:text-zinc-400
                       hover:text-accent
                       transition-colors
                       mb-8">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" aria-hidden="true">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16l-4-4m0 0l4-4m-4 4h18" />

                    </svg>

                    Kembali

                </a>


                <!-- =========================
                                                                                                                                                                            PRODUCT HEADER
                                                                                                                                                                        ========================== -->
                <div class="grid md:grid-cols-2 gap-6">


                    <!-- =========================
                                                                                                                                                                                PRODUCT IMAGE GALLERY
                                                                                                                                                                            ========================== -->
                    <div x-data='{
                        title: @json($product['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS),
                        images: @json($product['images'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS),
                        activeImage: null,
                        mainImgLoaded: false,
                        mainImgError: false,
                        zoomImgLoaded: false,
                        zoomOpen: false,
                        zoomScale: 1,
                        get activeIndex() {
                            const idx = this.images.indexOf(this.activeImage);
                            return idx >= 0 ? idx : 0;
                        },
                        openZoom() {
                            if (!this.activeImage) return;
                            this.zoomScale = 1;
                            this.zoomOpen = true;
                            document.body.style.overflow = "hidden";
                        },
                        closeZoom() {
                            this.zoomOpen = false;
                            this.zoomScale = 1;
                            document.body.style.overflow = "";
                        },
                        zoomIn() {
                            this.zoomScale = Math.min(3, +(this.zoomScale + 0.5).toFixed(1));
                        },
                        zoomOut() {
                            this.zoomScale = Math.max(1, +(this.zoomScale - 0.5).toFixed(1));
                        },
                        toggleZoom() {
                            this.zoomScale = this.zoomScale > 1 ? 1 : 2;
                        },
                        prevImage() {
                            if (this.images.length <= 1) return;
                            const nextIdx = (this.activeIndex - 1 + this.images.length) % this.images.length;
                            this.activeImage = this.images[nextIdx];
                            this.zoomScale = 1;
                        },
                        nextImage() {
                            if (this.images.length <= 1) return;
                            const nextIdx = (this.activeIndex + 1) % this.images.length;
                            this.activeImage = this.images[nextIdx];
                            this.zoomScale = 1;
                        },
                        getDownloadFilename() {
                            if (!this.activeImage) return "sample-produk.jpg";
                            const cleanTitle = String(this.title || "produk")
                                .toLowerCase()
                                .replace(/[^a-z0-9]+/g, "-")
                                .replace(/(^-|-$)/g, "");
                            const cleanUrl = this.activeImage.split("?")[0].split("#")[0];
                            const extMatch = cleanUrl.match(/\.([a-z0-9]{2,5})$/i);
                            const ext = extMatch ? extMatch[1].toLowerCase() : "jpg";
                            return `${cleanTitle}-sample-${this.activeIndex + 1}.${ext}`;
                        },
                        async downloadActiveImage() {
                            if (!this.activeImage) return;
                            const filename = this.getDownloadFilename();
                            try {
                                const res = await fetch(this.activeImage);
                                if (!res.ok) throw new Error("Fetch failed");
                                const blob = await res.blob();
                                const blobUrl = URL.createObjectURL(blob);
                                const a = document.createElement("a");
                                a.href = blobUrl;
                                a.download = filename;
                                document.body.appendChild(a);
                                a.click();
                                a.remove();
                                setTimeout(() => URL.revokeObjectURL(blobUrl), 1000);
                            } catch (e) {
                                const a = document.createElement("a");
                                a.href = this.activeImage;
                                a.download = filename;
                                a.target = "_blank";
                                document.body.appendChild(a);
                                a.click();
                                a.remove();
                            }
                        }
                    }'
                        x-init="
                            activeImage = images[0] ?? null;
                            $watch('activeImage', () => {
                                mainImgError = false;
                                zoomImgLoaded = false;
                                $nextTick(() => {
                                    const el = $refs.mainImg;
                                    mainImgLoaded = !!(el && el.complete && el.naturalWidth > 0);
                                });
                            });
                            $nextTick(() => {
                                const el = $refs.mainImg;
                                if (el && el.complete && el.naturalWidth > 0) mainImgLoaded = true;
                            });
                        "
                        @keydown.escape.window="if (zoomOpen) closeZoom()"
                        @keydown.arrow-left.window="if (zoomOpen) prevImage()"
                        @keydown.arrow-right.window="if (zoomOpen) nextImage()"
                        class="flex flex-col gap-4
                           w-full
                           min-w-0"
                        style="margin-bottom: 20px;">


                        <!-- =========================
                                                                                                                                                                                    MAIN IMAGE
                                                                                                                                                                                ========================== -->
                        <div
                            class="pf relative group
                               w-full
                               h-64
                               sm:h-72
                               md:h-80
                               lg:h-[420px]
 
                               rounded-xl
                               overflow-hidden
 
                               bg-zinc-100
                               dark:bg-zinc-900
 
                               border
                               border-zinc-200
                               dark:border-zinc-800">

                            <!-- Shimmer Skeleton saat gambar utama dimuat -->
                            <div x-show="activeImage && !mainImgLoaded && !mainImgError"
                                class="absolute inset-0 bg-zinc-200/80 dark:bg-white/10 skeleton-wave pointer-events-none transition-opacity duration-300"></div>

                            <!-- Fallback jika gambar gagal dimuat atau belum tersedia -->
                            <div x-show="!activeImage || mainImgError"
                                class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-zinc-400 bg-zinc-100 dark:bg-zinc-900">
                                <i class="bi bi-image text-4xl opacity-45" aria-hidden="true"></i>
                                <span class="text-xs font-medium text-zinc-400">Gambar segera tersedia</span>
                            </div>

                            <img x-ref="mainImg" x-show="activeImage && !mainImgError" :src="activeImage" :alt="title" loading="lazy" decoding="async"
                                x-on:load="if ($el.naturalWidth > 0) { mainImgLoaded = true; mainImgError = false; }"
                                x-on:error="mainImgError = true; mainImgLoaded = true;"
                                @click="openZoom()"
                                title="Klik untuk perbesar gambar"
                                class="catalog-lazy-img w-full
                                   h-full
                                   object-cover
                                   cursor-zoom-in
                                   transition-all
                                   duration-500
                                   group-hover:scale-[1.02]"
                                :class="mainImgLoaded ? 'opacity-100' : 'opacity-0'">

                            <!-- FLOATING ACTION BUTTONS: ZOOM & DOWNLOAD -->
                            <div x-show="activeImage"
                                class="absolute bottom-3 right-3 z-10 flex items-center gap-2">
                                <button type="button" @click.stop="openZoom()"
                                    title="Perbesar Gambar"
                                    aria-label="Perbesar Gambar"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold
                                           bg-white/65 hover:bg-white/90 text-zinc-900
                                           dark:bg-[#16294d]/75 dark:hover:bg-[#16294d]/95 dark:text-white
                                           border border-white/60 dark:border-[#2e4c84]/80
                                           shadow-sm backdrop-blur-md
                                           hover:border-accent hover:text-accent
                                           dark:hover:border-accent dark:hover:text-accent
                                           transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="11" cy="11" r="7"></circle>
                                        <path d="M21 21l-4.35-4.35"></path>
                                        <path d="M11 8v6M8 11h6"></path>
                                    </svg>
                                    <span>Zoom</span>
                                </button>

                                <button type="button" @click.stop="downloadActiveImage()"
                                    title="Unduh Gambar"
                                    aria-label="Unduh Gambar"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold
                                           bg-white/65 hover:bg-white/90 text-zinc-900
                                           dark:bg-[#16294d]/75 dark:hover:bg-[#16294d]/95 dark:text-white
                                           border border-white/60 dark:border-[#2e4c84]/80
                                           shadow-sm backdrop-blur-md
                                           hover:border-accent hover:text-accent
                                           dark:hover:border-accent dark:hover:text-accent
                                           transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" y1="15" x2="12" y2="3"></line>
                                    </svg>
                                    <span>Unduh</span>
                                </button>
                            </div>

                            <div x-show="!activeImage"
                                class="w-full
                                   h-full
                                   flex
                                   items-center
                                   justify-center
                                   text-sm
                                   text-zinc-400">

                                Gambar belum tersedia

                            </div>

                        </div>


                        <!-- =========================
                                                                                                                                                                                    THUMBNAIL GALLERY
                                                                                                                                                                                ========================== -->
                        <div x-show="images.length > 1"
                            class="thumbnail-scroll
                               flex
                               gap-2
                               sm:gap-3
 
                               w-full
                               min-w-0
 
                               overflow-x-auto
                               overflow-y-hidden
 
                               pb-2">


                            <template x-for="(image, index) in images" :key="index">


                                <button type="button" @click="activeImage = image"
                                    x-data="{ thumbLoaded: false, thumbError: false }"
                                    x-init="$nextTick(() => { if ($refs.thumbImg && $refs.thumbImg.complete && $refs.thumbImg.naturalWidth > 0) thumbLoaded = true; })"
                                    class="relative
                                       shrink-0
 
                                       w-20
                                       h-14
 
                                       sm:w-24
                                       sm:h-16
 
                                       md:w-28
                                       md:h-[72px]
 
                                       rounded-lg
                                       overflow-hidden
 
                                       border-2
 
                                       transition-all
                                       duration-200
 
                                       focus:outline-none"
                                    :class="activeImage === image ?
                                        'border-accent dark:border-white scale-[1.02]' :
                                        'border-transparent hover:border-zinc-300 dark:hover:border-zinc-600 opacity-70 hover:opacity-100'">


                                    <span x-show="!thumbLoaded && !thumbError"
                                        class="absolute inset-0 bg-zinc-200/80 dark:bg-white/10 skeleton-wave pointer-events-none"></span>

                                    <span x-show="thumbError"
                                        class="absolute inset-0 flex items-center justify-center text-zinc-400 bg-zinc-100 dark:bg-zinc-900">
                                        <i class="bi bi-image text-base opacity-50" aria-hidden="true"></i>
                                    </span>

                                    <!-- THUMBNAIL IMAGE -->
                                    <img x-ref="thumbImg" x-show="!thumbError" :src="image" :alt="title + ' ' + (index + 1)" loading="lazy" decoding="async"
                                        x-on:load="if ($el.naturalWidth > 0) thumbLoaded = true"
                                        x-on:error="thumbError = true; thumbLoaded = true"
                                        class="catalog-lazy-img w-full
                                           h-full
                                           object-cover
                                           transition-opacity duration-300"
                                        :class="thumbLoaded ? 'opacity-100' : 'opacity-0'">


                                    <!-- ACTIVE OVERLAY -->
                                    <div x-show="activeImage === image" x-transition.opacity
                                        class="absolute
                                           inset-0
 
                                           bg-accent/10
                                           dark:bg-white/10
 
                                           pointer-events-none">

                                    </div>


                                </button>


                            </template>


                        </div>


                        <!-- INFO -->
                        <p x-show="activeImage"
                            class="text-xs
                               sm:text-sm
 
                               text-zinc-400
                               dark:text-zinc-500">

                            <span x-show="images.length > 1">Klik thumbnail untuk ganti contoh &middot; </span>Klik gambar untuk memperbesar atau unduh

                        </p>


                        <!-- =========================
                             LIGHTBOX / ZOOM MODAL
                        ========================== -->
                        <div x-show="zoomOpen"
                            x-transition.opacity
                            style="display: none;"
                            class="fixed inset-0 z-[999] bg-zinc-100/90 dark:bg-[#0b162c]/90 backdrop-blur-md flex flex-col select-none"
                            @click.self="closeZoom()">

                            <!-- TOP TOOLBAR -->
                            <div class="flex items-center justify-between gap-3 px-4 py-3 border-b border-zinc-200/80 dark:border-[#2e4c84]/70 bg-white/85 dark:bg-[#16294d]/85 backdrop-blur-md text-zinc-900 dark:text-white shrink-0">
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold truncate" x-text="title"></div>
                                    <div class="text-xs text-zinc-500 dark:text-[#9fb0d0]" x-show="images.length > 0"
                                        x-text="'Sample ' + (activeIndex + 1) + ' dari ' + images.length + ' · Zoom ' + Math.round(zoomScale * 100) + '%'">
                                    </div>
                                </div>

                                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                                    <button type="button" @click="zoomOut()" :disabled="zoomScale <= 1"
                                        title="Perkecil"
                                        class="px-2.5 py-1.5 rounded-lg bg-zinc-100/90 hover:bg-zinc-200 dark:bg-[#1d3563] dark:hover:bg-[#27487f] text-zinc-800 dark:text-white border border-zinc-200 dark:border-[#2e4c84] disabled:opacity-40 text-xs font-semibold transition cursor-pointer">
                                        &minus;
                                    </button>
                                    <button type="button" @click="zoomScale = 1"
                                        title="Reset Zoom 100%"
                                        class="px-2.5 py-1.5 rounded-lg bg-zinc-100/90 hover:bg-zinc-200 dark:bg-[#1d3563] dark:hover:bg-[#27487f] text-zinc-800 dark:text-white border border-zinc-200 dark:border-[#2e4c84] text-xs font-semibold transition cursor-pointer"
                                        x-text="Math.round(zoomScale * 100) + '%'">
                                    </button>
                                    <button type="button" @click="zoomIn()" :disabled="zoomScale >= 3"
                                        title="Perbesar"
                                        class="px-2.5 py-1.5 rounded-lg bg-zinc-100/90 hover:bg-zinc-200 dark:bg-[#1d3563] dark:hover:bg-[#27487f] text-zinc-800 dark:text-white border border-zinc-200 dark:border-[#2e4c84] disabled:opacity-40 text-xs font-semibold transition cursor-pointer">
                                        +
                                    </button>

                                    <button type="button" @click="downloadActiveImage()"
                                        title="Unduh Gambar"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-accent hover:opacity-90 text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                            <polyline points="7 10 12 15 17 10"></polyline>
                                            <line x1="12" y1="15" x2="12" y2="3"></line>
                                        </svg>
                                        <span class="hidden sm:inline">Unduh</span>
                                    </button>

                                    <button type="button" @click="closeZoom()"
                                        title="Tutup (Esc)"
                                        aria-label="Tutup"
                                        class="p-1.5 rounded-lg bg-zinc-100/90 hover:bg-red-500 hover:text-white dark:bg-[#1d3563] dark:hover:bg-red-500/80 text-zinc-700 dark:text-white border border-zinc-200 dark:border-[#2e4c84] transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- VIEWPORT -->
                            <div class="relative flex-1 overflow-auto flex items-center justify-center p-4"
                                @click.self="closeZoom()">

                                <button type="button" x-show="images.length > 1" @click.stop="prevImage()"
                                    title="Sebelumnya"
                                    class="fixed left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 p-2.5 rounded-full bg-white/80 hover:bg-white dark:bg-[#16294d]/85 dark:hover:bg-[#1d3563] text-zinc-800 dark:text-white border border-white/60 dark:border-[#2e4c84] backdrop-blur-md shadow-md transition cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <polyline points="15 18 9 12 15 6"></polyline>
                                    </svg>
                                </button>

                                <div class="relative flex items-center justify-center">
                                    <div x-show="!zoomImgLoaded"
                                        class="w-64 h-64 sm:w-80 sm:h-80 rounded-lg bg-zinc-200/80 dark:bg-white/10 skeleton-wave pointer-events-none"></div>

                                    <img :src="activeImage" :alt="title" loading="lazy" decoding="async"
                                        x-on:load="if ($el.naturalWidth > 0) zoomImgLoaded = true"
                                        x-on:error="zoomImgLoaded = true"
                                        @click.stop="toggleZoom()"
                                        :style="`transform: scale(${zoomScale}); transform-origin: center center;`"
                                        :class="[zoomScale > 1 ? 'cursor-zoom-out' : 'cursor-zoom-in', zoomImgLoaded ? 'opacity-100' : 'opacity-0 absolute']"
                                        class="catalog-lazy-img max-h-[78vh] max-w-[92vw] object-contain rounded-lg shadow-2xl transition-all duration-300">
                                </div>

                                <button type="button" x-show="images.length > 1" @click.stop="nextImage()"
                                    title="Berikutnya"
                                    class="fixed right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 p-2.5 rounded-full bg-white/80 hover:bg-white dark:bg-[#16294d]/85 dark:hover:bg-[#1d3563] text-zinc-800 dark:text-white border border-white/60 dark:border-[#2e4c84] backdrop-blur-md shadow-md transition cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </button>
                            </div>

                            <!-- BOTTOM THUMBNAILS -->
                            <div x-show="images.length > 1"
                                class="flex items-center justify-center gap-2 px-4 py-3 border-t border-zinc-200/80 dark:border-[#2e4c84]/70 bg-white/85 dark:bg-[#16294d]/85 backdrop-blur-md overflow-x-auto shrink-0">
                                <template x-for="(image, index) in images" :key="'zoom-' + index">
                                    <button type="button" @click="activeImage = image; zoomScale = 1;"
                                        class="w-14 h-10 rounded-md overflow-hidden border-2 shrink-0 transition cursor-pointer"
                                        :class="activeImage === image ? 'border-accent dark:border-white opacity-100' : 'border-transparent opacity-60 hover:opacity-100'">
                                        <img :src="image" :alt="title + ' ' + (index + 1)" loading="lazy" decoding="async" class="catalog-lazy-img w-full h-full object-cover">
                                    </button>
                                </template>
                            </div>
                        </div>


                    </div>



                    <!-- =========================
                                                                                                                                                                                PRODUCT INFORMATION
                                                                                                                                                                            ========================== -->
                    <div class="flex flex-col gap-3">


                        <!-- CATEGORY -->
                        <p
                            class="reveal
                               text-xs
                               font-medium
                               text-accent
                               tracking-widest
                               uppercase
                               mb-3">

                            {{ $product['label'] }}

                        </p>


                        <!-- PRODUCT TITLE -->
                        <h1
                            class="reveal
                               font-display
                               font-bold
 
                               text-4xl
                               md:text-5xl
                               lg:text-6xl
 
                               text-zinc-900
                               dark:text-white
 
                               leading-tight
                               mb-6">

                            {{ $product['title'] }}

                        </h1>


                        <!-- DESCRIPTION -->
                        <p class="reveal d1
                               text-xl
 
                               text-zinc-500
                               dark:text-zinc-400
 
                               leading-relaxed
                               max-w-2xl"
                            style="font-size: 16px;">

                            {{ $productDescription }}

                        </p>

                        @if ($activeDiscounts->isNotEmpty())
                            <section class="reveal d1 mt-6 space-y-3" aria-label="Promo aktif produk">
                                @foreach ($activeDiscounts as $promo)
                                    <div class="rounded-xl border border-accent/40 bg-accent/10 p-4 dark:border-accent/50">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="text-sm font-bold text-zinc-900 dark:text-white">
                                                {{ $promo->name }}
                                            </span>
                                            <span class="rounded-lg bg-accent px-3 py-1 text-sm text-white">
                                                Diskon
                                                {{ rtrim(rtrim(number_format((float) $promo->discount_percentage, 2, ',', '.'), '0'), ',') }}%
                                            </span>
                                        </div>
                                        <p class="mt-2 text-sm text-zinc-700 dark:text-zinc-300">
                                            Kode Promo: <strong class="font-mono">{{ $promo->code }}</strong>
                                        </p>
                                        <p class="mt-1 text-xs text-zinc-600 dark:text-zinc-400">
                                            Berlaku
                                            {{ \Carbon\Carbon::parse($promo->starts_at)->locale('id')->translatedFormat('d M Y, H:i') }}
                                            &ndash;
                                            {{ \Carbon\Carbon::parse($promo->ends_at)->locale('id')->translatedFormat('d M Y, H:i') }}
                                            WIB
                                        </p>
                                    </div>
                                @endforeach
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                    Masukkan kode promo pada estimator untuk menerapkan diskon sesuai ketentuan.
                                </p>
                            </section>
                        @endif


                        <!-- =========================
                                                                                                                                                                                    SHARE PRODUCT
                                                                                                                                                                                ========================== -->
                        <div x-data='shareProduct(
                            @json($shareTitle, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS),
                            @json($shareDescription, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS)
                        )'
                            class="reveal d2 mt-6" style="margin-bottom: 15px;">


                            <!-- SHARE BUTTON -->
                            <button type="button" @click="open = true"
                                class="inline-flex
                                   items-center
                                   justify-center
                                   gap-3
 
                                   px-5
                                   py-3
 
                                   rounded-xl
 
                                   border
                                   border-zinc-300
                                   dark:border-white/15
 
                                   bg-white
                                   dark:bg-white/5
 
                                   text-zinc-800
                                   dark:text-white
 
                                   font-medium
 
                                   transition-all
                                   duration-200
 
                                   hover:border-accent
                                   hover:text-accent
 
                                   dark:hover:border-white/40
                                   dark:hover:bg-white/10
                                   dark:hover:text-white">


                                <!-- SHARE ICON -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">

                                    <circle cx="18" cy="5" r="3"></circle>

                                    <circle cx="6" cy="12" r="3"></circle>

                                    <circle cx="18" cy="19" r="3"></circle>

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.59 13.51l6.83 3.98M15.41 6.51L8.59 10.49"></path>

                                </svg>


                                <span>Bagikan Produk</span>


                            </button>


                            <!-- =========================
                                                                                                                                                                                        SHARE MODAL
                                                                                                                                                                                    ========================== -->
                            <div x-show="open" x-transition.opacity @keydown.escape.window="open = false"
                                class="fixed
                                   inset-0
                                   z-[9999]
 
                                   flex
                                   items-center
                                   justify-center
 
                                   p-4
 
                                   bg-black/50
                                   backdrop-blur-sm"
                                style="display: none;">


                                <!-- MODAL -->
                                <div @click.outside="open = false" x-show="open" x-transition:
                                    enter="transition ease-out duration-200" enter-start="opacity-0 scale-95"
                                    enter-end="opacity-100 scale-100" leave="transition ease-in duration-150"
                                    leave-start="opacity-100 scale-100" leave-end="opacity-0 scale-95"
                                    class="relative
 
                                       w-full
                                       max-w-xl
 
                                       max-h-[90vh]
                                       overflow-y-auto
 
                                       rounded-2xl
 
                                       bg-white
                                       dark:bg-zinc-900
 
                                       border
                                       border-zinc-200
                                       dark:border-white/10
 
                                       p-5
                                       sm:p-6">


                                    <!-- HEADER -->
                                    <div
                                        class="flex
                                           items-center
                                           justify-between
 
                                           gap-4
                                           mb-6">


                                        <div>

                                            <h2
                                                class="text-lg
                                                   sm:text-xl
 
                                                   font-semibold
 
                                                   text-zinc-900
                                                   dark:text-white">

                                                Bagikan melalui

                                            </h2>


                                            <p
                                                class="mt-1
 
                                                   text-sm
 
                                                   text-zinc-500
                                                   dark:text-zinc-400">

                                                Bagikan halaman produk ini kepada orang lain

                                            </p>

                                        </div>


                                        <!-- CLOSE -->
                                        <button type="button" @click="open = false"
                                            class="w-9
                                               h-9
 
                                               shrink-0
 
                                               rounded-full
 
                                               flex
                                               items-center
                                               justify-center
 
                                               text-zinc-500
                                               dark:text-zinc-400
 
                                               hover:bg-zinc-100
                                               dark:hover:bg-white/10
 
                                               hover:text-zinc-900
                                               dark:hover:text-white
 
                                               transition-colors"
                                            aria-label="Tutup">


                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 18L18 6M6 6l12 12"></path>

                                            </svg>


                                        </button>


                                    </div>



                                    <!-- =========================
                                                                                                                                                                                                SHARE OPTIONS
                                                                                                                                                                                            ========================== -->
                                    <div
                                        class="grid
                                           grid-cols-1
                                           sm:grid-cols-2
                                           gap-3">


                                        <!-- WHATSAPP -->
                                        <button type="button" @click="share('whatsapp')" class="share-option">

                                            <span
                                                class="w-11 h-11 rounded-full flex items-center justify-center bg-green-500 text-white font-bold">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M20.52 3.48A11.9 11.9 0 0012.05 0C5.5 0 .17 5.33.17 11.88c0 2.09.55 4.13 1.59 5.93L.07 24l6.34-1.66a11.9 11.9 0 005.64 1.43h.01c6.55 0 11.88-5.33 11.88-11.88 0-3.17-1.24-6.15-3.42-8.41zM12.06 21.76a9.86 9.86 0 01-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.85 9.85 0 01-1.51-5.24c0-5.44 4.43-9.87 9.9-9.87a9.8 9.8 0 016.98 2.9 9.8 9.8 0 012.9 6.98c0 5.45-4.43 9.87-9.88 9.87zm5.42-7.39c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.91-2.2-.24-.58-.48-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.06 2.88 1.21 3.08c.15.2 2.09 3.19 5.06 4.47.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.11.57-.08 1.76-.72 2.01-1.42.25-.69.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z" />
                                                </svg>
                                            </span>

                                            <span>WhatsApp</span>

                                        </button>


                                        <!-- FACEBOOK -->
                                        <button type="button" @click="share('facebook')" class="share-option">

                                            <span
                                                class="w-11 h-11 rounded-full flex items-center justify-center bg-blue-600 text-white text-xl font-bold">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M13.5 22v-9h3l.5-4h-3.5V6.5c0-1.16.32-1.95 2-1.95h1.75V1.2A23.3 23.3 0 0014.7 1C11.9 1 10 2.7 10 5.8V9H7v4h3v9h3.5z" />
                                                </svg>
                                            </span>

                                            <span>Facebook</span>

                                        </button>


                                        <!-- X -->
                                        <button type="button" @click="share('x')" class="share-option">

                                            <span
                                                class="w-11 h-11 rounded-full flex items-center justify-center bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 font-bold text-lg">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.64 7.584H.47l8.6-9.835L0 1.154h7.594l5.243 6.932 6.064-6.933zm-1.29 19.49h2.039L6.487 3.24H4.3l13.31 17.403z" />
                                                </svg>
                                            </span>

                                            <span>X</span>

                                        </button>


                                        <!-- TELEGRAM -->
                                        <button type="button" @click="share('telegram')" class="share-option">

                                            <span
                                                class="w-11 h-11 rounded-full flex items-center justify-center bg-sky-500 text-white text-xl">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M21.8 2.6L2.4 10.1c-1.3.5-1.3 1.2-.2 1.6l5 1.6 1.9 5.8c.2.6.1.8.7.8.5 0 .7-.2 1-.5l2.4-2.3 5 3.7c.9.5 1.5.3 1.7-.8l3.2-15.2c.3-1.4-.5-2-1.3-1.7zM8 12.9l11.6-7.3c.6-.4 1.1-.2.7.2L10.7 14l-.4 4.2L8 12.9z" />
                                                </svg>
                                            </span>

                                            <span>Telegram</span>

                                        </button>


                                        <!-- LINE -->
                                        <button type="button" @click="share('line')" class="share-option">

                                            <span
                                                class="w-11 h-11 rounded-full flex items-center justify-center bg-green-600 text-white font-bold text-xl">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7"
                                                    viewBox="0 0 24 24" aria-hidden="true">
                                                    <path fill="currentColor"
                                                        d="M12 2C5.9 2 1 5.8 1 10.5c0 4.2 3.9 7.7 9.1 8.4.4.1.9.3 1 .6.1.3.1.7 0 1l-.2 1.2c-.1.4-.3 1.5 1.1.9 1.5-.6 8-4.7 10-8.1 1.3-2 1-3.3 1-4C23 5.8 18.1 2 12 2z" />
                                                    <path fill="none" stroke="#16a34a" stroke-width="1.2"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        d="M5.5 7.8v4.4h2.3m1.8-4.4v4.4m2.1 0V7.8l3 4.4V7.8m4.1 0h-2v4.4h2m-2-2.2h1.7" />
                                                </svg>
                                            </span>

                                            <span>LINE</span>

                                        </button>


                                        <!-- PINTEREST -->
                                        <button type="button" @click="share('pinterest')" class="share-option">

                                            <span
                                                class="w-11 h-11 rounded-full flex items-center justify-center bg-red-600 text-white font-bold text-lg">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M12 0a12 12 0 00-4.37 23.18c-.06-1.02-.01-2.24.25-3.4l1.54-6.52s-.38-.77-.38-1.9c0-1.78 1.03-3.11 2.31-3.11 1.09 0 1.61.82 1.61 1.8 0 1.1-.7 2.74-1.06 4.26-.3 1.27.64 2.31 1.89 2.31 2.27 0 4.02-2.4 4.02-5.86 0-3.06-2.2-5.2-5.34-5.2-3.64 0-5.78 2.73-5.78 5.55 0 1.1.42 2.28.95 2.92.1.13.12.24.09.37l-.35 1.37c-.06.22-.18.27-.42.16-1.57-.73-2.55-3.01-2.55-4.84 0-3.94 2.86-7.56 8.26-7.56 4.33 0 7.7 3.09 7.7 7.22 0 4.3-2.71 7.76-6.48 7.76-1.26 0-2.45-.66-2.86-1.43l-.78 2.98c-.28 1.09-1.05 2.45-1.56 3.28A12 12 0 1012 0z" />
                                                </svg>
                                            </span>

                                            <span>Pinterest</span>

                                        </button>


                                        <!-- EMAIL -->
                                        <button type="button" @click="share('email')" class="share-option">

                                            <span
                                                class="w-11 h-11 rounded-full flex items-center justify-center bg-red-500 text-white font-bold">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.8" aria-hidden="true">
                                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m3 7 9 6 9-6" />
                                                </svg>
                                            </span>

                                            <span>Email</span>

                                        </button>


                                        <!-- COPY LINK -->
                                        <button type="button" @click="copyLink()" class="share-option">

                                            <span
                                                class="w-11 h-11 rounded-full flex items-center justify-center bg-zinc-600 dark:bg-zinc-700 text-white">

                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M13.828 10.172a4 4 0 015.656 5.656l-3 3a4 4 0 01-5.656 0m-1.656-5.172a4 4 0 00-5.656-5.656l-3 3a4 4 0 000 5.656">
                                                    </path>

                                                </svg>

                                            </span>

                                            <span x-text="copied ? 'Link tersalin!' : 'Salin link'"></span>

                                        </button>


                                    </div>



                                    <!-- =========================
                                                                                                                                                                                                OTHER APPS
                                                                                                                                                                                            ========================== -->
                                    <button type="button" @click="shareNative()"
                                        class="share-option
                                           w-full
                                           mt-3">


                                        <span
                                            class="w-11 h-11 rounded-full flex items-center justify-center bg-zinc-200 dark:bg-white/10 text-zinc-700 dark:text-white">

                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                                                <circle cx="5" cy="12" r="1.5"></circle>

                                                <circle cx="12" cy="12" r="1.5"></circle>

                                                <circle cx="19" cy="12" r="1.5"></circle>

                                            </svg>

                                        </span>

                                        <span>Aplikasi lainnya</span>

                                    </button>


                                    <!-- COPY MESSAGE -->
                                    <p x-show="copied" x-transition
                                        class="mt-4
 
                                           text-sm
                                           text-center
 
                                           text-green-600
                                           dark:text-green-400"
                                        style="display: none;">

                                        Link berhasil disalin ke clipboard

                                    </p>


                                </div>


                            </div>


                        </div>


                    </div>
                </div>

                @if (!empty($estimator['isCalendar']))
                    @include('user.partials.calendar_estimator')
                @elseif (!empty($estimator['isBrochure']))
                    @include('user.partials.brosur_estimator')
                @elseif (!empty($estimator['isLanyard']))
                    @include('user.partials.lanyard_estimator')
                @elseif (!empty($estimator['isNameTag']))
                    @include('user.partials.nametag_estimator')
                @elseif (!empty($estimator['isPlakat']))
                    @include('user.partials.plakat_estimator')
                @elseif (!empty($estimator['isNota']))
                    @include('user.partials.nota_estimator')
                @elseif (!empty($estimator['isMug']))
                    @include('user.partials.mug_estimator')
                @elseif (!empty($estimator['isPvcCard']))
                    @include('user.partials.pvccard_estimator')
                @elseif (!empty($estimator['isAkrilikUv']))
                    @include('user.partials.akrilikuv_estimator')
                @elseif (!empty($estimator['isA3Plus']))
                    @include('user.partials.a3_plus_estimator')
                @elseif ($product['label'] === 'Display' || $product['label'] === 'Large Format' || !empty($estimator['isLargeFormat']))
                    <div x-data="{
                        /* =========================================
                         * MASTER DATA
                         * ========================================= */
                        sizes: [{
                                id: 'a5',
                                name: 'A5',
                                multiplier: 0.5
                            },
                            {
                                id: 'a4',
                                name: 'A4',
                                multiplier: 1
                            },
                            {
                                id: 'a3',
                                name: 'A3',
                                multiplier: 2
                            },
                            {
                                id: 'a3plus',
                                name: 'A3+',
                                multiplier: 2.2
                            }
                        ],
                    
                        materials: [{
                                id: 'art-paper-100',
                                name: 'Art Paper 100 gsm',
                                price: 900
                            },
                            {
                                id: 'art-paper-120',
                                name: 'Art Paper 120 gsm',
                                price: 1100
                            },
                            {
                                id: 'art-paper-150',
                                name: 'Art Paper 150 gsm',
                                price: 1400
                            },
                            {
                                id: 'art-paper-210',
                                name: 'Art Paper 210 gsm',
                                price: 1800
                            },
                            {
                                id: 'ivory-230',
                                name: 'Ivory 230 gsm',
                                price: 2200
                            }
                        ],
                    
                        finishings: [{
                                id: 'laminasi-glossy',
                                name: 'Laminasi Glossy',
                                price: 500
                            },
                            {
                                id: 'laminasi-doff',
                                name: 'Laminasi Doff',
                                price: 700
                            },
                            {
                                id: 'potong',
                                name: 'Potong',
                                price: 200
                            },
                            {
                                id: 'lipat',
                                name: 'Lipat',
                                price: 300
                            }
                        ],
                    
                        /* =========================================
                         * FORM VALUE
                         * ========================================= */
                        size: 'a4',
                        material: 'art-paper-120',
                        printSide: '1',
                        colorMode: 'full-color',
                        selectedFinishings: [],
                        quantity: 100,
                    
                        /* =========================================
                         * GET SELECTED SIZE
                         * ========================================= */
                        get selectedSize() {
                            return this.sizes.find(item => item.id === this.size) || this.sizes[0];
                        },
                    
                        /* =========================================
                         * GET SELECTED MATERIAL
                         * ========================================= */
                        get selectedMaterial() {
                            return this.materials.find(item => item.id === this.material) || this.materials[0];
                        },
                    
                        /* =========================================
                         * MATERIAL COST
                         * ========================================= */
                        get materialCost() {
                            return this.selectedMaterial.price * this.selectedSize.multiplier;
                        },
                    
                        /* =========================================
                         * PRINT COST
                         * ========================================= */
                        get printCost() {
                            let price = this.colorMode === 'full-color' ?
                                1500 :
                                500;
                    
                            if (this.printSide === '2') {
                                price *= 2;
                            }
                    
                            return price * this.selectedSize.multiplier;
                        },
                    
                        /* =========================================
                         * FINISHING COST
                         * ========================================= */
                        get finishingCost() {
                            return this.selectedFinishings.reduce((total, finishingId) => {
                                const finishing = this.finishings.find(
                                    item => item.id === finishingId
                                );
                    
                                return total + (finishing ? finishing.price : 0);
                            }, 0);
                        },
                    
                        /* =========================================
                         * COST PER PCS
                         * ========================================= */
                        get costPerPcs() {
                            return this.materialCost +
                                this.printCost +
                                this.finishingCost;
                        },
                    
                        /* =========================================
                         * TOTAL COST
                         * ========================================= */
                        get totalPrice() {
                            return this.costPerPcs * Math.max(this.quantity, 1);
                        },
                    
                        /* =========================================
                         * FORMAT RUPIAH
                         * ========================================= */
                        formatCurrency(value) {
                            return new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0
                            }).format(value);
                        },
                    
                        /* =========================================
                         * FINISHING
                         * ========================================= */
                        toggleFinishing(id) {
                            if (this.selectedFinishings.includes(id)) {
                                this.selectedFinishings =
                                    this.selectedFinishings.filter(item => item !== id);
                    
                                return;
                            }
                    
                            this.selectedFinishings.push(id);
                        },
                    
                        isFinishingSelected(id) {
                            return this.selectedFinishings.includes(id);
                        },
                    
                        /* =========================================
                         * QUANTITY
                         * ========================================= */
                        increaseQuantity() {
                            this.quantity = Math.max(
                                50,
                                Number(this.quantity || 0) + 50
                            );
                        },
                    
                        decreaseQuantity() {
                            this.quantity = Math.max(
                                50,
                                Number(this.quantity || 0) - 50
                            );
                        },
                    
                        normalizeQuantity() {
                            let value = Number(this.quantity);
                    
                            if (!Number.isFinite(value) || value < 50) {
                                this.quantity = 50;
                                return;
                            }
                    
                            value = Math.round(value / 50) * 50;
                    
                            this.quantity = Math.max(50, value);
                        }
                    }"
                        class="estimator reveal d2 grid grid-cols-1 gap-4 py-8 border-t border-b border-zinc-100 dark:border-zinc-900"
                        style="margin-top: 20px; border-bottom: none !important;">


                        <!-- =========================
                                                                                                                                        HEADER
                                                                                                                                    ========================== -->

                        <div>

                            <p
                                class="font-medium
                                    text-zinc-900
                                    dark:text-white
                                    text-lg
                                    flex
                                    items-center
                                    gap-2">

                                <span>{{ !empty($estimator['isDisplay']) ? 'Estimator ' . $product['title'] : 'Estimator Format Besar & Spanduk' }}</span>

                                <span class="text-xs px-2.5 py-0.5 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20">
                                    {{ !empty($estimator['isDisplay']) ? 'Display Banner' : 'Large Format Outdoor & Indoor' }}
                                </span>

                            </p>


                            <p
                                class="text-xs
                                    text-zinc-400
                                    tracking-widest
                                    mb-1">

                                {{ !empty($estimator['isDisplay']) ? 'Kalkulasi rangka display, bahan cetak, laminasi, dan finishing otomatis dengan jaminan mutu terbaik.' : 'Kalkulasi spanduk, banner, dan cetak format besar sesuai ukuran presisi dan finishing pilihan Anda.' }}

                            </p>

                        </div>



                        <!-- =========================
                                                                                                                                        ESTIMATOR FORM
                                                                                                                                    ========================== -->

                        <div
                            class="grid
                                grid-cols-1
                                lg:grid-cols-3
                                gap-6
                                mt-4">


                            <!-- =========================
                                                                                                            LEFT FORM
                                                                                                        ========================== -->

                            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-5">

                                {{-- Pilihan lokasi disembunyikan sementara, estimator dikunci ke lokasi Purwakarta.
                                <div>
                                    <label for="location_id"
                                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                        Lokasi
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <select id="location_id" name="location_id" required
                                        class="estimator-choice-source">
                                        <option value="">Pilih lokasi...</option>

                                        @foreach ($locations ?? [] as $location)
                                            <option value="{{ $location->id }}">
                                                {{ $location->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                --}}

                                @php
                                    $estimatorLocation = collect($locations ?? [])->first(
                                        fn($location) => strtolower(trim($location->name)) === 'purwakarta',
                                    );
                                @endphp

                                <div hidden>
                                    <select id="location_id" name="location_id" required class="estimator-choice-source">
                                        @if ($estimatorLocation)
                                            <option value="{{ $estimatorLocation->id }}" selected>
                                                {{ $estimatorLocation->name }}
                                            </option>
                                        @else
                                            <option value="">Pilih lokasi...</option>
                                        @endif
                                    </select>
                                </div>

                                <div id="vendorField" style="display: none;">
                                    <label for="vendor_id"
                                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                        Vendor
                                    </label>

                                    <select id="vendor_id" name="vendor_id" class="estimator-choice-source">
                                        <option value="">Pilih vendor...</option>

                                        @foreach ($vendors ?? [] as $vendor)
                                            <option value="{{ $vendor->id }}">
                                                {{ $vendor->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div hidden>
                                    <select id="price_type" name="price_type" required class="estimator-choice-source">
                                        <option value="general" selected>Harga Umum</option>
                                    </select>
                                </div>


                                <!-- =========================
                                                                                                                SPESIFIKASI CETAK
                                                                                                            ========================= -->

                                <div class="sm:col-span-2 mt-2">
                                    <h4 class="text-sm font-semibold text-zinc-900 dark:text-white mb-1">
                                        Spesifikasi &amp; Dimensi Cetak
                                    </h4>
                                    <p class="text-xs text-zinc-400">Tentukan material bahan, ukuran panjang × lebar, dan opsi laminasi pelindung.</p>
                                </div>

                                <div class="sm:col-span-2 space-y-2.5 estimator-material-wrap">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="material_id"
                                            class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                                            Material
                                            <span class="text-red-500">*</span>
                                        </label>
                                    </div>

                                    <div class="rounded-2xl border border-zinc-200/90 dark:border-white/10 bg-zinc-50/70 dark:bg-white/[0.03] p-3 sm:p-4 space-y-3">
                                        <div class="flex items-center justify-end pb-2.5 border-b border-zinc-200/80 dark:border-white/10">
                                            <div class="relative w-full sm:w-56">
                                                <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-zinc-400 pointer-events-none"></i>
                                                <input type="text" autocomplete="off" placeholder="Cari material..."
                                                    data-choice-search="#lfMaterialChoiceWrap"
                                                    style="padding-left: 2.25rem !important; padding-right: 2rem !important;"
                                                    class="w-full h-9 py-1.5 rounded-xl text-xs bg-white dark:bg-white/[0.06] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400 focus:outline-none focus:border-accent transition">
                                            </div>
                                        </div>
                                        <div id="lfMaterialChoiceWrap">
                                            <select id="material_id" name="material_id" required class="estimator-choice-source">
                                                <option value="">Pilih material...</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div id="lfUserSizeRowsContainer" class="sm:col-span-2 space-y-3">
                                    <div class="lf-user-size-row rounded-xl border border-zinc-200 dark:border-[#2e4c84]/80 bg-zinc-50/70 dark:bg-white/[0.04] p-3.5 space-y-3">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="lf-user-size-badge text-[11px] font-bold uppercase tracking-wider text-accent">Ukuran #1</span>
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                            <div id="lengthField">
                                                <label for="length"
                                                    class="block text-xs font-medium text-zinc-500 dark:text-[#9fb0d0] mb-1.5">
                                                    Panjang
                                                    <span class="text-red-500">*</span>
                                                </label>

                                                <div class="relative">
                                                    <input type="number" id="length" name="length" min="0.01"
                                                        step="any" required placeholder="Contoh: 100"
                                                        class="lf-user-size-length w-full bg-white dark:bg-[#0f1d38] border border-zinc-300 dark:border-[#2e4c84] text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 pr-12 focus:border-accent focus:ring-1 focus:ring-accent transition-colors">
                                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-zinc-500 dark:text-[#9fb0d0]">
                                                        cm
                                                    </span>
                                                </div>
                                            </div>

                                            <div id="widthField">
                                                <label for="width"
                                                    class="block text-xs font-medium text-zinc-500 dark:text-[#9fb0d0] mb-1.5">
                                                    Lebar
                                                    <span class="text-red-500">*</span>
                                                </label>

                                                <div class="relative">
                                                    <input type="number" id="width" name="width" min="0.01"
                                                        step="any" required placeholder="Contoh: 50"
                                                        class="lf-user-size-width w-full bg-white dark:bg-[#0f1d38] border border-zinc-300 dark:border-[#2e4c84] text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 pr-12 focus:border-accent focus:ring-1 focus:ring-accent transition-colors">
                                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-zinc-500 dark:text-[#9fb0d0]">
                                                        cm
                                                    </span>
                                                </div>
                                            </div>

                                            <div id="qtyField">
                                                <label for="qty"
                                                    class="block text-xs font-medium text-zinc-500 dark:text-[#9fb0d0] mb-1.5">
                                                    Quantity
                                                    <span class="text-red-500">*</span>
                                                </label>

                                                <input type="number" id="qty" name="qty" min="1" step="1"
                                                    value="1" required
                                                    class="lf-user-size-qty w-full bg-white dark:bg-[#0f1d38] border border-zinc-300 dark:border-[#2e4c84] text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 focus:border-accent focus:ring-1 focus:ring-accent transition-colors">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="lfUserAddSizeRowWrap" class="sm:col-span-2 flex flex-wrap items-center justify-between gap-2">
                                    <button type="button" id="btnAddLfUserSizeRow"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-accent bg-accent/10 hover:bg-accent/20 border border-dashed border-accent/45 transition cursor-pointer">
                                        <i class="bi bi-plus-circle"></i>
                                        <span>Tambah Ukuran Lain (Bahan Sama)</span>
                                    </button>
                                    <span class="text-[11px] text-zinc-500 dark:text-zinc-400">
                                        Gabungkan beberapa ukuran dalam 1 roll material agar lebih efisien.
                                    </span>
                                </div>

                                <div id="materialSizeField">
                                    <label for="material_size_id"
                                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                        Ukuran Material
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <select id="material_size_id" name="material_size_id" required
                                        class="estimator-choice-source">
                                        <option value="">Pilih ukuran material...</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="lamination_id"
                                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                        Laminasi
                                    </label>

                                    <select id="lamination_id" name="lamination_id" class="estimator-choice-source">
                                        <option value="none">Tanpa Laminasi</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="lamination_size_id"
                                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                        Ukuran Laminasi
                                    </label>

                                    <select id="lamination_size_id" name="lamination_size_id"
                                        class="estimator-choice-source">
                                        <option value="">Pilih ukuran laminasi...</option>
                                    </select>
                                </div>


                                <!-- =========================
                                                                                                                HIDDEN DISPLAY IDENTITY
                                                                                                            ========================= -->

                                <input type="hidden" id="category_id" name="category_id"
                                    value="{{ $estimator['categoryId'] ?? '' }}"
                                    data-category-name="{{ ($product['type'] ?? null) === 'display' ? $product['label'] ?? '' : $product['title'] ?? '' }}"
                                    data-display-product-id="{{ $estimator['displayProductId'] ?? '' }}">

                                <input type="hidden" name="display_configuration_id" id="display_configuration_id">

                                <input type="hidden" name="display_product_id" id="display_product_id">

                                <input type="hidden" name="display_component_id" id="display_component_id">

                                <input type="hidden" name="display_component_type" id="display_component_type">


                                <!-- =========================
                                                                                                                KOMPONEN TAMBAHAN
                                                                                                            ========================= -->

                                <div class="sm:col-span-2 mt-2" hidden>

                                    <div class="flex items-center justify-between mb-3">

                                        <h4 class="text-sm font-semibold text-zinc-900 dark:text-white">
                                            Komponen Tambahan
                                        </h4>

                                        <button type="button" id="addAdditionalComponentButton"
                                            class="text-xs font-medium text-accent hover:underline">
                                            + Tambah Komponen
                                        </button>

                                    </div>

                                    <div id="additionalComponentsContainer" class="space-y-4">
                                    </div>

                                </div>


                                <!-- =========================
                                                        HARGA MATERIAL
                                                    ========================= -->

                                {{-- <div class="sm:col-span-2">

                                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                        Harga Material
                                    </label>

                                    <div id="materialPrice" class="text-sm font-semibold text-zinc-900 dark:text-white">
                                        Rp 0
                                    </div>

                                </div> --}}


                                <!-- =========================
                                                                                                                DISKON
                                                                                                            ========================= -->

                                <div class="sm:col-span-2">
                                    <label for="promo_code"
                                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                        Kode Promo <span class="font-normal">(opsional)</span>
                                    </label>
                                    <div class="flex flex-wrap gap-2">
                                        <input type="text" id="promo_code" name="promo_code" maxlength="30"
                                            autocomplete="off" autocapitalize="characters" spellcheck="false"
                                            placeholder="Masukkan kode promo" aria-describedby="promoCodeStatus"
                                            class="min-w-0 flex-1 bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3">
                                        <button type="button" id="applyPromoCode"
                                            class="rounded-xl bg-accent px-4 py-3 text-sm font-medium text-white">Terapkan</button>
                                        <button type="button" id="removePromoCode"
                                            class="rounded-xl border border-zinc-300 dark:border-zinc-700 px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300"
                                            hidden>Hapus</button>
                                    </div>
                                    <p id="promoCodeStatus" class="mt-2 text-xs text-zinc-500 dark:text-zinc-400"
                                        aria-live="polite">Diskon dihitung dari master promo setelah kode diterapkan.</p>
                                </div>


                            </div>



                            <!-- =========================
                                                                                                                PRICE SUMMARY
                                                                                                            ========================== -->

                            <div
                                class="h-fit
        
                                    rounded-2xl
        
                                    p-5
        
                                    border
                                    border-zinc-200
                                    dark:border-zinc-800
        
                                    bg-zinc-50
                                    dark:bg-white/5">


                                <!-- TITLE WITH BADGE -->
                                <div class="flex items-center justify-between gap-2 pb-3 border-b border-zinc-200 dark:border-zinc-800">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-zinc-900 dark:text-white text-base">Estimasi Harga</p>
                                        <p class="text-xs text-zinc-400 mt-0.5 truncate">Kalkulasi ukuran &amp; material</p>
                                    </div>
                                    <span class="text-xs px-2.5 py-1 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20 flex items-center gap-1 shrink-0 whitespace-nowrap">
                                        <i class="bi bi-shield-check"></i> Harga Pasti
                                    </span>
                                </div>



                                <!-- DETAIL -->

                                <p id="estimateStatus" class="text-xs text-zinc-400 mt-4" aria-live="polite">
                                    Pilih lokasi, jenis harga, dan material untuk melihat estimasi.
                                </p>

                                <div id="estimateBreakdown" class="mt-6 space-y-3" hidden>
                                    <div class="flex justify-between gap-4">
                                        <div class="min-w-0">
                                            <span id="estimateMaterialLabel"
                                                class="block text-sm text-zinc-500 dark:text-zinc-400">
                                                Material
                                            </span>
                                            <span id="estimateMaterialMeta"
                                                class="block text-xs text-zinc-400 mt-1"></span>
                                        </div>
                                        <span id="estimateMaterialAmount"
                                            class="shrink-0 text-sm text-zinc-700 dark:text-zinc-200">
                                            Rp 0
                                        </span>
                                    </div>

                                    <div id="estimateLaminationRow" class="flex justify-between gap-4" hidden>
                                        <div class="min-w-0">
                                            <span id="estimateLaminationLabel"
                                                class="block text-sm text-zinc-500 dark:text-zinc-400">
                                                Laminasi
                                            </span>
                                            <span id="estimateLaminationMeta"
                                                class="block text-xs text-zinc-400 mt-1"></span>
                                        </div>
                                        <span id="estimateLaminationAmount"
                                            class="shrink-0 text-sm text-zinc-700 dark:text-zinc-200">
                                            Rp 0
                                        </span>
                                    </div>

                                    <div id="estimateComponentsRow" class="space-y-3" hidden>
                                        <div id="estimateComponentItems" class="space-y-3"></div>
                                        <div
                                            class="flex justify-between gap-4 border-t border-zinc-200 dark:border-zinc-700 pt-3">
                                            <span class="text-sm text-zinc-500 dark:text-zinc-400">
                                                Total komponen tambahan
                                            </span>
                                            <span id="estimateComponentsAmount"
                                                class="shrink-0 text-sm text-zinc-700 dark:text-zinc-200">
                                                Rp 0
                                            </span>
                                        </div>
                                    </div>

                                    <div id="estimateDiscountRow" class="flex justify-between gap-4" hidden>
                                        <span id="estimateDiscountLabel" class="text-sm text-zinc-500 dark:text-zinc-400">
                                            Diskon
                                        </span>
                                        <span id="estimateDiscountAmount"
                                            class="text-sm text-zinc-700 dark:text-zinc-200">
                                            Rp 0
                                        </span>
                                    </div>
                                    <div id="estimateRoundingRow" class="flex justify-between gap-4" hidden>
                                        <span class="text-sm text-zinc-500 dark:text-zinc-400">
                                            Pembulatan ke atas (Rp 1.000)
                                        </span>
                                        <span id="estimateRoundingAmount" class="text-sm text-zinc-700 dark:text-zinc-200">
                                            Rp 0
                                        </span>
                                    </div>

                                    <!-- Sub-total Item Aktif & Tombol Tambah ke Daftar Item Pesanan (Multi-Item) -->
                                    <div class="pt-3 border-t border-dashed border-zinc-200 dark:border-zinc-700 space-y-2.5">
                                        <div class="flex flex-wrap justify-between items-center gap-2 text-xs">
                                            <span class="text-zinc-500 dark:text-zinc-400">Subtotal Item Ini:</span>
                                            <strong id="lfActiveItemSubtotal" class="text-sm text-zinc-900 dark:text-white font-bold whitespace-nowrap">Rp 0</strong>
                                        </div>

                                        <button type="button" id="btnAddUserLfItemToQueue"
                                            class="w-full py-2.5 px-3 rounded-xl text-xs font-semibold text-accent bg-accent/10 hover:bg-accent/20 border border-dashed border-accent/50 flex items-center justify-center gap-1.5 transition cursor-pointer">
                                            <i class="bi bi-plus-circle-fill"></i>
                                            <span>Tambah ke Daftar Item Pesanan</span>
                                        </button>
                                        <p class="text-[11px] text-zinc-500 dark:text-zinc-400 text-center leading-relaxed">
                                            Ingin pesan beberapa material atau spesifikasi berbeda dalam kategori ini? Klik tombol di atas untuk menggabungkan.
                                        </p>
                                    </div>
                                </div>

                                <!-- DAFTAR ITEM PESANAN GABUNGAN (MULTI-ITEM LARGE FORMAT) -->
                                <div id="lfUserQueuePanel" class="mt-4 rounded-xl border border-zinc-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.03] p-3.5 space-y-3" hidden>
                                    <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-dashed border-zinc-200 dark:border-white/10">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-zinc-900 dark:text-white">
                                                <i class="bi bi-bag-check-fill text-accent"></i>
                                                <span>Daftar Item Pesanan</span>
                                            </span>
                                            <span id="lfUserQueueCountBadge"
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-accent/15 text-accent whitespace-nowrap">
                                                0 Item
                                            </span>
                                        </div>
                                        <button type="button" id="btnClearUserLfQueue"
                                            class="text-[11px] font-semibold text-red-500 hover:underline cursor-pointer">
                                            Kosongkan
                                        </button>
                                    </div>

                                    <div id="lfUserQueueList" class="space-y-2 max-h-64 overflow-y-auto pr-1"></div>

                                    <div id="lfUserQueueSummaryRows" class="pt-2.5 border-t border-zinc-200 dark:border-zinc-700 space-y-1.5 text-xs">
                                        <div class="flex justify-between gap-2">
                                            <span class="text-zinc-500 dark:text-zinc-400">Subtotal Gabungan</span>
                                            <strong id="lfUserQueueSubtotal" class="text-zinc-900 dark:text-white">Rp 0</strong>
                                        </div>
                                        <div id="lfUserQueueDiscountRow" class="flex justify-between gap-2 text-emerald-600 dark:text-emerald-400" hidden>
                                            <span id="lfUserQueueDiscountLabel">Diskon Promo</span>
                                            <strong id="lfUserQueueDiscountAmount">-Rp 0</strong>
                                        </div>
                                        <div id="lfUserQueueRoundingRow" class="flex justify-between gap-2 text-zinc-500 dark:text-zinc-400" hidden>
                                            <span>Pembulatan ke atas (Rp 1.000)</span>
                                            <strong id="lfUserQueueRoundingAmount">+Rp 0</strong>
                                        </div>
                                    </div>
                                </div>



                                <!-- DIVIDER -->

                                <div
                                    class="border-t
                                        border-zinc-200
                                        dark:border-zinc-700
                                        my-5">

                                </div>



                                <!-- TOTAL -->

                                <div id="userLfLayoutPreviewBox" class="space-y-2 mb-4" hidden>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">
                                            Preview Layout Roll
                                        </span>
                                        <span id="userLfLayoutPreviewMeta" class="text-[11px] font-semibold text-accent">
                                            - cm roll
                                        </span>
                                    </div>
                                    <button type="button" id="btnUserLfLayoutPreview"
                                        class="group w-full rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-2.5 text-left transition hover:border-accent dark:hover:border-accent disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                                        <canvas id="userLfLayoutPreviewThumbnail" width="900" height="240"
                                            class="w-full h-auto rounded-lg block" aria-hidden="true"></canvas>
                                        <div class="mt-2 flex items-center justify-between gap-2 text-xs">
                                            <span id="userLfLayoutPreviewTriggerLabel"
                                                class="text-zinc-600 dark:text-[#9fb0d0] truncate">
                                                Lengkapi ukuran untuk melihat susunan roll
                                            </span>
                                            <span class="inline-flex items-center gap-1 font-semibold text-accent shrink-0">
                                                <i class="bi bi-arrows-angle-expand"></i>
                                                <span>Perbesar</span>
                                            </span>
                                        </div>
                                    </button>
                                </div>

                                <div>

                                    <p class="text-xs
                                            text-zinc-400">

                                        Total Estimasi

                                    </p>


                                    <p id="estimateGrandTotal"
                                        class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">
                                        —
                                    </p>

                                </div>



                                <!-- BUTTON -->

                                <button type="button" id="continueOrderButton" disabled
                                    class="w-full
        
                                        mt-6
        
                                        py-3
        
                                        rounded-xl
        
                                        bg-accent
        
                                        text-white
        
                                        text-sm
                                        font-medium
        
                                        hover:opacity-90
                                        disabled:opacity-50
                                        disabled:cursor-not-allowed
        
                                        transition-opacity">

                                    Lanjutkan Pesanan →

                                </button>

                                <!-- Mode Edit Item Keranjang Banner -->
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

                                <!-- =========================
                                                                                                                ADD TO BASKET BUTTON
                                                                                                            ========================= -->

                                <button type="button"
                                    @click="
                                        editingBasketUid
                                            ? addToBasket(@js($product['basketItem']))
                                            : (isInBasket(@js($product['basketItem']['id']))
                                                ? removeFromBasket(@js($product['basketItem']['id']))
                                                : addToBasket(@js($product['basketItem'])))
                                    "
                                    class="w-full
                                        mt-3
                                        py-3
                                        rounded-xl
                                        text-white
                                        cart-button
                                        text-sm
                                        font-medium
                                        hover:opacity-90
                                        transition-opacity
                                        duration-200"
                                    style="
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 10px;
                                    ">

                                    <!-- MODE EDIT KERANJANG -->
                                    <template x-if="editingBasketUid">
                                        <span class="flex items-center justify-center gap-2">
                                            Simpan Perubahan ke Keranjang
                                            <i class="bi bi-check2-circle"></i>
                                        </span>
                                    </template>

                                    <!-- TAMBAH KE KERANJANG -->

                                    <template x-if="!editingBasketUid && !isInBasket(@js($product['basketItem']['id']))">

                                        <span
                                            class="flex
                                                items-center
                                                justify-center
                                                gap-2">

                                            Tambahkan ke Keranjang

                                            <i class="bi bi-cart-plus"></i>

                                        </span>

                                    </template>


                                    <!-- HAPUS DARI KERANJANG -->

                                    <template x-if="!editingBasketUid && isInBasket(@js($product['basketItem']['id']))">

                                        <span
                                            class="flex
                                                items-center
                                                justify-center
                                                gap-2">

                                            Hapus dari Keranjang

                                            <i class="bi bi-cart-x"></i>

                                        </span>

                                    </template>


                                </button>

                                <!-- AJUKAN PENAWARAN RESMI LANGSUNG -->
                                <button type="button"
                                    @click="$dispatch('open-detail-quotation-modal', @js($product['basketItem']))"
                                    class="w-full mt-2.5 py-3 px-4 rounded-xl border border-accent/60 bg-accent/10 hover:bg-accent hover:text-white text-accent dark:text-[#e6c970] dark:hover:text-white text-sm font-semibold flex items-center justify-center gap-2 transition cursor-pointer">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <span>Ajukan Penawaran Resmi</span>
                                </button>
                            </div>


                        </div>


                        <!-- =========================
                                                                                                                                        INFORMATION
                                                                                                                                    ========================== -->

                        <p
                            class="text-xs
                                text-zinc-400
                                dark:text-zinc-500
                                mt-2">

                            * Harga yang ditampilkan merupakan estimasi sementara dan dapat berubah sesuai konfigurasi
                            produksi.

                        </p>

                        <!-- MODAL: PREVIEW LAYOUT ROLL LARGE FORMAT (USER) -->
                        <div id="modalUserLfLayoutPreview" aria-hidden="true" style="display: none;"
                            class="fixed inset-0 z-[999] bg-black/60 dark:bg-[#0b162c]/85 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5">
                            <div role="dialog" aria-modal="true" aria-labelledby="userLfLayoutPreviewTitle"
                                class="w-full max-w-4xl max-h-[90vh] flex flex-col rounded-2xl border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#16294d] text-zinc-900 dark:text-white shadow-2xl overflow-hidden">

                                <!-- Modal Header -->
                                <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-zinc-200 dark:border-[#2e4c84]">
                                    <div class="min-w-0">
                                        <span class="block text-[11px] font-bold tracking-wider uppercase text-accent">
                                            Visualisasi Produksi
                                        </span>
                                        <h3 id="userLfLayoutPreviewTitle" class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white mt-0.5">
                                            Preview Layout Roll
                                        </h3>
                                        <p id="userLfLayoutPreviewSummary" class="text-xs text-zinc-500 dark:text-[#9fb0d0] mt-0.5">
                                            Susunan cetak mengikuti lebar bahan roll dan panjang produksi.
                                        </p>
                                    </div>
                                    <button type="button" data-close-user-lf-preview aria-label="Tutup Preview"
                                        class="p-2 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-zinc-100 dark:bg-[#1d3563] text-zinc-700 dark:text-white hover:bg-red-500 hover:text-white hover:border-red-500 transition cursor-pointer shrink-0">
                                        <i class="bi bi-x-lg text-sm"></i>
                                    </button>
                                </div>

                                <!-- Modal Body -->
                                <div class="p-4 sm:p-5 overflow-y-auto space-y-4">
                                    <!-- Mode Switch & Stats -->
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div class="inline-flex rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-1 gap-1">
                                            <button type="button" data-user-lf-preview-mode="slider" aria-pressed="true"
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer">
                                                Slider Per Baris
                                            </button>
                                            <button type="button" data-user-lf-preview-mode="vertical" aria-pressed="false"
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer">
                                                Semua Baris
                                            </button>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            <span class="px-2.5 py-1 rounded-full bg-zinc-100 dark:bg-[#0f1d38] border border-zinc-200 dark:border-[#2e4c84] text-zinc-700 dark:text-[#9fb0d0] font-semibold">
                                                Roll: <strong id="userLfPreviewRollWidth" class="text-zinc-900 dark:text-white">-</strong>
                                            </span>
                                            <span class="px-2.5 py-1 rounded-full bg-zinc-100 dark:bg-[#0f1d38] border border-zinc-200 dark:border-[#2e4c84] text-zinc-700 dark:text-[#9fb0d0] font-semibold">
                                                Baris: <strong id="userLfPreviewRowCount" class="text-zinc-900 dark:text-white">-</strong>
                                            </span>
                                            <span class="px-2.5 py-1 rounded-full bg-accent/15 text-accent font-semibold">
                                                Panjang: <strong id="userLfPreviewProdLength">-</strong>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Slider View -->
                                    <div id="userLfLayoutPreviewSlider" class="space-y-3">
                                        <div class="flex items-center justify-between gap-2">
                                            <button type="button" id="btnUserLfPreviewPrev"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white disabled:opacity-40 disabled:cursor-not-allowed hover:border-accent transition cursor-pointer">
                                                <i class="bi bi-chevron-left"></i>
                                                <span>Baris sebelumnya</span>
                                            </button>
                                            <span id="userLfLayoutPreviewRowLabel" class="text-xs font-semibold text-zinc-600 dark:text-[#9fb0d0]">
                                                Baris 1 dari 1
                                            </span>
                                            <button type="button" id="btnUserLfPreviewNext"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white disabled:opacity-40 disabled:cursor-not-allowed hover:border-accent transition cursor-pointer">
                                                <span>Baris berikutnya</span>
                                                <i class="bi bi-chevron-right"></i>
                                            </button>
                                        </div>

                                        <div class="user-lf-preview-stage rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-3">
                                            <canvas id="userLfLayoutPreviewLarge" width="1000" height="280"
                                                class="w-full h-auto rounded-lg block" aria-label="Visualisasi satu baris layout roll"></canvas>
                                        </div>
                                    </div>

                                    <!-- Vertical View -->
                                    <div id="userLfLayoutPreviewVertical" style="display: none;" class="space-y-3 max-h-[55vh] overflow-y-auto pr-1"></div>

                                    <!-- Legend -->
                                    <div id="userLfLayoutPreviewLegend" class="flex flex-wrap items-center gap-2 text-xs"></div>
                                </div>

                                <!-- Modal Footer -->
                                <div class="flex items-center justify-between gap-3 px-5 py-3 border-t border-zinc-200 dark:border-[#2e4c84] bg-zinc-50 dark:bg-[#0f1d38]/70">
                                    <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0]">
                                        Setiap kotak menunjukkan ukuran dan posisi produk pada lebar roll.
                                    </p>
                                    <button type="button" data-close-user-lf-preview
                                        class="px-4 py-2 rounded-xl border border-zinc-300 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white hover:border-accent transition cursor-pointer">
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>


                    </div>
                @endif
            </header>


        </article>

        <!-- MODAL AJUKAN PENAWARAN RESMI (DIRECT FROM DETAIL PRODUK) -->
        <div x-data="detailQuotationModal()" data-quotation-modal="1"
            @open-detail-quotation-modal.window="openModal($event.detail)"
            @keydown.escape.window="if (open) closeModal()"
            x-show="open" x-cloak
            class="fixed inset-0 z-[90] flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm"
            @click.self="closeModal()">
            <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl border border-zinc-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-2xl">
                <!-- Header -->
                <div class="sticky top-0 z-10 px-5 py-4 bg-white/95 dark:bg-[#16294d]/95 backdrop-blur border-b border-zinc-100 dark:border-white/10 flex items-center justify-between gap-3">
                    <div>
                        <h3 class="font-display font-bold text-base text-zinc-900 dark:text-white flex items-center gap-2">
                            <i class="bi bi-file-earmark-text text-accent"></i>
                            <span>Ajukan Penawaran Resmi</span>
                        </h3>
                        <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0]">Kirim estimasi produk ini langsung ke sistem penawaran resmi.</p>
                    </div>
                    <button type="button" @click="closeModal()" aria-label="Tutup modal"
                        class="w-8 h-8 rounded-xl border border-zinc-200 dark:border-white/15 bg-zinc-50 dark:bg-[#0f1d38] text-zinc-600 dark:text-white hover:border-accent flex items-center justify-center cursor-pointer transition">
                        <i class="bi bi-x-lg text-xs"></i>
                    </button>
                </div>

                <!-- Body -->
                <div class="p-5 space-y-4">
                    <!-- Ringkasan Item Aktif -->
                    <div class="rounded-xl border border-zinc-200/80 dark:border-white/15 bg-zinc-50/80 dark:bg-[#0f1d38] p-3.5 space-y-2">
                        <div class="flex items-center justify-between text-xs font-bold text-zinc-800 dark:text-white">
                            <span>Item Penawaran (<span x-text="items.length"></span>)</span>
                            <span class="text-accent" x-text="formatRp(totalAmount)"></span>
                        </div>
                        <div class="space-y-1.5 max-h-28 overflow-y-auto pr-1">
                            <template x-for="(it, idx) in items" :key="idx">
                                <div class="flex items-start justify-between gap-2 text-[11px]">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-zinc-800 dark:text-slate-200 truncate" x-text="(idx + 1) + '. ' + it.title"></p>
                                        <p class="text-[10px] text-zinc-500 dark:text-[#9fb0d0] truncate" x-text="it.specs + ' · ' + it.qty + ' ' + it.unit"></p>
                                    </div>
                                    <span class="font-bold text-zinc-900 dark:text-white shrink-0" x-text="it.subtotal > 0 ? formatRp(it.subtotal) : 'Konfirmasi'"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Pelanggan Terdaftar -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <label class="text-xs font-semibold text-zinc-700 dark:text-slate-200">
                                Nama Pelanggan / Perusahaan <span class="text-rose-500">*</span>
                            </label>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border"
                                :class="customerId
                                    ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border-emerald-500/30'
                                    : 'bg-amber-500/10 text-amber-700 dark:text-amber-300 border-amber-500/25'"
                                x-text="customerId ? 'Terdaftar' : 'Pilih Pelanggan'"></span>
                        </div>

                        <div class="relative" @click.outside="custDropdownOpen = false">
                            <div class="relative">
                                <input type="text" x-model="customerQuery" autocomplete="off"
                                    @focus="openCustomerDropdown()"
                                    @input="onCustomerInput()"
                                    placeholder="Cari nama pelanggan / perusahaan..."
                                    class="w-full pl-3.5 pr-8 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400/70 focus:outline-none focus:border-accent transition">
                                <button type="button" x-show="customerQuery.length > 0 || customerId"
                                    @click="clearCustomerSelection()"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-zinc-200 dark:bg-white/10 text-zinc-600 dark:text-white text-[10px] flex items-center justify-center cursor-pointer">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>

                            <div x-show="custDropdownOpen" x-cloak
                                class="absolute left-0 right-0 mt-1 z-30 max-h-48 overflow-y-auto rounded-xl border border-zinc-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-xl p-1.5 space-y-1">
                                <div x-show="custLoading && custResults.length === 0" class="px-3 py-2 text-[11px] text-zinc-500 dark:text-[#b4c3df]">
                                    <i class="bi bi-arrow-repeat animate-spin mr-1"></i>Memuat daftar pelanggan...
                                </div>
                                <div x-show="!custLoading && custResults.length === 0" class="p-2.5 rounded-lg bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/25 space-y-1.5">
                                    <p class="text-[11px] font-semibold text-amber-800 dark:text-amber-200">Nama pelanggan belum terdaftar.</p>
                                    <p class="text-[10.5px] text-amber-700/90 dark:text-amber-200/80">Silakan hubungi WhatsApp Admin Cipta Grafika PWK untuk pendaftaran pelanggan.</p>
                                    <a :href="registerWaUrl" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[10.5px] font-bold transition">
                                        <i class="bi bi-whatsapp"></i>
                                        <span>Hubungi WA Admin PWK</span>
                                    </a>
                                </div>
                                <template x-for="cust in custResults" :key="cust.id">
                                    <button type="button" @click="selectCustomer(cust)"
                                        class="w-full text-left px-2.5 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-white/10 transition cursor-pointer flex items-center justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-zinc-900 dark:text-white truncate" x-text="cust.name"></p>
                                            <p x-show="cust.bill_to" class="text-[10px] text-zinc-500 dark:text-[#9fb0d0] truncate" x-text="cust.bill_to"></p>
                                        </div>
                                        <span x-show="cust.customer_code" class="shrink-0 text-[10px] font-semibold text-accent" x-text="cust.customer_code"></span>
                                    </button>
                                </template>
                                <button type="button" x-show="custHasMore && !custLoading" @click="fetchCustomers(custPage + 1, true)"
                                    class="w-full py-1.5 text-[11px] font-bold text-accent hover:bg-accent/10 rounded-lg transition cursor-pointer">
                                    Muat lebih banyak...
                                </button>
                            </div>
                        </div>

                        <div x-show="!customerId"
                            class="rounded-xl border border-sky-200 dark:border-[#355693] bg-sky-50/80 dark:bg-[#0f1d38] p-3 flex items-start gap-2.5">
                            <i class="bi bi-info-circle-fill text-sky-600 dark:text-sky-400 text-sm shrink-0 mt-0.5"></i>
                            <div class="space-y-1 text-[11px] leading-snug">
                                <p class="text-zinc-700 dark:text-slate-200">
                                    Belum terdaftar sebagai pelanggan? Hubungi <strong class="text-zinc-900 dark:text-white">WhatsApp Admin Cipta Grafika PWK</strong> agar data Anda didaftarkan terlebih dahulu.
                                </p>
                                <a :href="registerWaUrl" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-400 font-bold hover:underline">
                                    <i class="bi bi-whatsapp"></i>
                                    <span>Chat Admin Cipta Grafika PWK</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">No. WhatsApp / HP (Opsional)</label>
                            <input type="tel" x-model="phone" placeholder="Contoh: 0812xxxxxxxx"
                                class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white focus:outline-none focus:border-accent transition">
                        </div>

                        <div class="relative" @click.outside="salesDropdownOpen = false">
                            <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">
                                Sales / PIC Penanggung Jawab <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" x-model="salesQuery" autocomplete="off"
                                    @focus="salesDropdownOpen = true"
                                    @input="onSalesInput()"
                                    placeholder="Cari sales / PIC..."
                                    class="w-full pl-3.5 pr-8 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white focus:outline-none focus:border-accent transition">
                                <button type="button" x-show="salesQuery.length > 0 || userId"
                                    @click="clearSalesSelection()"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-zinc-200 dark:bg-white/10 text-zinc-600 dark:text-white text-[10px] flex items-center justify-center cursor-pointer">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                            <div x-show="salesDropdownOpen" x-cloak
                                class="absolute left-0 right-0 mt-1 z-30 max-h-40 overflow-y-auto rounded-xl border border-zinc-200 dark:border-white/15 bg-white dark:bg-[#16294d] shadow-xl p-1 space-y-0.5">
                                <template x-for="sales in filteredSales" :key="sales.id">
                                    <button type="button" @click="selectSales(sales)"
                                        class="w-full text-left px-2.5 py-2 rounded-lg hover:bg-zinc-100 dark:hover:bg-white/10 transition cursor-pointer flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-zinc-900 dark:text-white truncate" x-text="sales.name"></span>
                                        <span class="shrink-0 text-[10px] font-semibold text-accent" x-text="sales.role_name || sales.role || 'Sales'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">Syarat Pembayaran</label>
                        <select x-model="terms"
                            class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white focus:outline-none focus:border-accent transition">
                            <option value="0">Cash / Tunai (0 Hari)</option>
                            <option value="7">Kredit 7 Hari</option>
                            <option value="14">Kredit 14 Hari</option>
                            <option value="30">Kredit 30 Hari</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0]">
                                <i class="bi bi-geo-alt-fill text-accent mr-1"></i>Alamat Penagihan &amp; Pengiriman <span class="text-rose-500">*</span>
                            </span>
                            <button type="button" @click="copyBillToShip()"
                                class="inline-flex items-center gap-1 px-2 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-zinc-50 dark:bg-[#0f1d38] hover:border-accent text-[10px] font-bold text-zinc-700 dark:text-slate-200 transition cursor-pointer">
                                <i class="bi" :class="copiedAddr ? 'bi-check2 text-emerald-500' : 'bi-copy'"></i>
                                <span x-text="copiedAddr ? 'Tersalin' : 'Sama dgn Penagihan'"></span>
                            </button>
                        </div>
                        <textarea x-model="billTo" rows="2" placeholder="Alamat Penagihan (Invoice)..."
                            class="w-full px-3.5 py-2 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white focus:outline-none focus:border-accent transition"></textarea>
                        <textarea x-model="shipTo" rows="2" placeholder="Alamat Pengiriman..."
                            class="w-full px-3.5 py-2 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white focus:outline-none focus:border-accent transition"></textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 dark:text-[#9fb0d0] mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea x-model="notes" rows="2" placeholder="Catatan khusus untuk penawaran..."
                            class="w-full px-3.5 py-2 rounded-xl text-xs bg-zinc-50 dark:bg-[#0f1d38] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white focus:outline-none focus:border-accent transition"></textarea>
                    </div>

                    @include('user.partials.catalog_payment_methods')

                    <!-- Feedback -->
                    <div x-show="feedback.message" x-cloak
                        class="rounded-xl p-3 text-xs flex items-start gap-2 border"
                        :class="feedback.type === 'success'
                            ? 'bg-emerald-50 dark:bg-emerald-500/15 border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-200'
                            : 'bg-rose-50 dark:bg-rose-500/15 border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-200'">
                        <i class="bi mt-0.5 shrink-0 text-sm" :class="feedback.type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'"></i>
                        <div class="flex-1 min-w-0 space-y-1.5">
                            <p class="font-bold" x-text="feedback.message"></p>
                            <div x-show="feedback.code"
                                class="flex items-center justify-between gap-2 px-2.5 py-2 rounded-lg bg-white/90 dark:bg-[#0f1d38] border border-emerald-300 dark:border-emerald-500/40">
                                <div class="min-w-0">
                                    <span class="block text-[9.5px] uppercase tracking-wider font-bold text-emerald-600 dark:text-emerald-400">Kode Penawaran</span>
                                    <span class="block font-mono font-extrabold text-sm text-emerald-700 dark:text-emerald-300 truncate" x-text="feedback.code"></span>
                                </div>
                                <button type="button" @click="copyCode()"
                                    class="shrink-0 px-2.5 py-1 rounded-md bg-emerald-600 hover:bg-emerald-500 text-white text-[10.5px] font-bold flex items-center gap-1 transition cursor-pointer">
                                    <i class="bi" :class="copiedCode ? 'bi-check2' : 'bi-copy'"></i>
                                    <span x-text="copiedCode ? 'Tersalin' : 'Salin'"></span>
                                </button>
                            </div>
                            <div x-show="feedback.waUrl" class="rounded-lg bg-emerald-100/80 dark:bg-emerald-500/20 border border-emerald-300/80 dark:border-emerald-400/30 p-2.5 space-y-2">
                                <p class="text-[11px] leading-snug text-emerald-900 dark:text-emerald-100">
                                    <strong class="font-bold">Langkah Selanjutnya (Disarankan):</strong> Silakan kirim konfirmasi ke WhatsApp Admin Cipta Grafika PWK agar penawaran Anda segera dicek dan diproses. Jika Anda langsung membayar via <strong>Transfer Bank / QRIS</strong>, mohon sertakan juga <strong>bukti pembayarannya</strong>.
                                </p>
                                <a :href="feedback.waUrl" target="_blank" rel="noopener noreferrer"
                                    class="w-full py-2.5 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold flex items-center justify-center gap-1.5 transition shadow-md shadow-emerald-600/20">
                                    <i class="bi bi-whatsapp text-sm"></i>
                                    <span>Konfirmasi ke WhatsApp Admin PWK</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <button type="button" @click="submitQuotation()" :disabled="sending || items.length === 0"
                        class="w-full py-3.5 px-4 rounded-xl bg-accent hover:bg-accent/90 disabled:opacity-50 text-white font-bold text-sm flex items-center justify-center gap-2 transition shadow-md shadow-accent/20 cursor-pointer">
                        <i class="bi" :class="sending ? 'bi-hourglass-split animate-spin' : 'bi-send-check-fill'"></i>
                        <span x-text="sending ? 'Mengirim Penawaran...' : 'Kirim Penawaran Resmi'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection



@section('scripts')
    <script>
        /* =========================
           EXISTING COMPONENT SCRIPT
        ========================== */

        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const addComponentButton =
                    document.getElementById('add-component');


                const componentContainer =
                    document.getElementById('component-container');


                if (
                    !addComponentButton ||
                    !componentContainer
                ) {

                    return;

                }


                addComponentButton.addEventListener(
                    'click',
                    function() {

                        const componentRow =
                            document.createElement('div');


                        componentRow.className =
                            'component-row grid sm:grid-cols-2 gap-4';


                        componentRow.innerHTML = `
                        <div>
 
                            <label
                                for="component_type"
                                class="block text-xs font-medium text-zinc-400 mb-1.5">
 
                                Tipe
                                <span aria-hidden="true">*</span>
 
                            </label>
 
 
                            <select
                                id="component_type"
                                name="component_type"
                                required
 
                                class="select2 w-full
                                       bg-zinc-850
                                       border
                                       border-zinc-700
                                       text-white
                                       text-sm
                                       rounded-xl
                                       px-4
                                       py-3
                                       placeholder-zinc-600
                                       focus:outline-none
                                       focus:border-accent
                                       transition-colors">
 
                                <option value="material">
 
                                    Material
 
                                </option>
 
                                <option value="finishing">
 
                                    Finishing
 
                                </option>
 
                                <option value="jasa pemasangan">
 
                                    Jasa Pemasangan
 
                                </option>
 
                            </select>
 
                        </div>
                    `;


                        componentContainer.appendChild(componentRow);

                        $(componentRow).find('.select2').select2({
                            width: '100%',
                            placeholder: 'Pilih...'
                        });

                    }
                );


                componentContainer.addEventListener(
                    'click',
                    function(event) {

                        const removeButton =
                            event.target.closest('.remove-component');


                        if (!removeButton) {

                            return;

                        }


                        const componentRow =
                            removeButton.closest('.component-row');


                        if (componentRow) {

                            componentRow.remove();

                        }

                    }
                );


            }
        );

        window.__applyChoiceSearch = function(input) {
            if (!input) return;
            const selector = input.getAttribute('data-choice-search');
            const target = selector ? document.querySelector(selector) : null;
            if (!target) return;
            const term = (input.value || '').trim().toLowerCase();
            target.querySelectorAll('.estimator-choice-button').forEach(btn => {
                const text = (btn.textContent || '').toLowerCase();
                btn.classList.toggle('choice-search-hidden', Boolean(term) && !text.includes(term));
            });
        };

        document.addEventListener('input', function(e) {
            const input = e.target && e.target.closest ? e.target.closest('[data-choice-search]') : null;
            if (input) {
                window.__applyChoiceSearch(input);
            }
        });

        @include('user.partials.merchandise_queue_helper')
        @if (!empty($estimator['isCalendar']))
            @include('user.partials.calendar_estimator_scripts')
        @elseif (!empty($estimator['isBrochure']))
            @include('user.partials.brosur_estimator_scripts')
        @elseif (!empty($estimator['isLanyard']))
            @include('user.partials.lanyard_estimator_scripts')
        @elseif (!empty($estimator['isNameTag']))
            @include('user.partials.nametag_estimator_scripts')
        @elseif (!empty($estimator['isPlakat']))
            @include('user.partials.plakat_estimator_scripts')
        @elseif (!empty($estimator['isNota']))
            @include('user.partials.nota_estimator_scripts')
        @elseif (!empty($estimator['isMug']))
            @include('user.partials.mug_estimator_scripts')
        @elseif (!empty($estimator['isPvcCard']))
            @include('user.partials.pvccard_estimator_scripts')
        @elseif (!empty($estimator['isAkrilikUv']))
            @include('user.partials.akrilikuv_estimator_scripts')
        @elseif (!empty($estimator['isA3Plus']))
            @include('user.partials.a3_plus_estimator_scripts')
        @else
        document.addEventListener('DOMContentLoaded', function() {

            /* =========================
               LARGE FORMAT ESTIMATOR
            ========================== */

            const locationSelect = $('#location_id');
            const vendorSelect = $('#vendor_id');
            const vendorField = $('#vendorField');

            const categorySelect = $('#category_id');
            const materialSelect = $('#material_id');

            const materialSizeSelect = $('#material_size_id');

            const laminationSelect = $('#lamination_id');
            const laminationSizeSelect = $('#lamination_size_id');

            const displayConfigurationInput =
                $('#display_configuration_id');

            const displayProductInput =
                $('#display_product_id');

            const displayComponentInput =
                $('#display_component_id');

            const displayComponentTypeInput =
                $('#display_component_type');


            function setupEstimatorChoiceButtons(select) {
                const element = select[0];
                const label = element.parentElement.querySelector('label');
                const labelId = `estimator-choice-label-${element.id}`;

                if (label) {
                    label.id = labelId;
                }

                const buttonGroup = document.createElement('div');
                buttonGroup.className = 'estimator-choice-grid';
                buttonGroup.setAttribute('role', 'radiogroup');

                if (label) {
                    buttonGroup.setAttribute('aria-labelledby', labelId);
                }

                element.insertAdjacentElement('afterend', buttonGroup);

                function renderButtons() {
                    const selectedValue = select.val();
                    buttonGroup.replaceChildren();

                    Array.from(element.options)
                        .filter(option =>
                            option.value !== '' &&
                            !(['material_size_id', 'lamination_size_id'].includes(element.id) &&
                                option.value === '__custom__')
                        )
                        .forEach(option => {
                            const button = document.createElement('button');
                            const isSelected = option.value === selectedValue;

                            button.type = 'button';
                            button.className = 'estimator-choice-button';
                            button.textContent = option.text.trim();
                            button.dataset.value = option.value;
                            button.setAttribute('role', 'radio');
                            button.setAttribute('aria-checked', String(isSelected));
                            button.disabled = option.disabled;

                            button.addEventListener('click', function() {
                                select.val(option.value).trigger('change');
                            });

                            buttonGroup.appendChild(button);
                        });

                    buttonGroup.hidden = buttonGroup.childElementCount === 0;
                    const searchInput = element.closest('.estimator-material-wrap')?.querySelector('[data-choice-search]');
                    if (searchInput && typeof window.__applyChoiceSearch === 'function') {
                        window.__applyChoiceSearch(searchInput);
                    }
                }

                select.on('change', renderButtons);
                new MutationObserver(renderButtons).observe(element, {
                    childList: true
                });

                element.classList.add('estimator-choice-source');
                element.setAttribute('aria-hidden', 'true');
                element.tabIndex = -1;
                renderButtons();
            }

            [
                locationSelect,
                vendorSelect,
                materialSelect,
                materialSizeSelect,
                laminationSelect,
                laminationSizeSelect
            ].forEach(setupEstimatorChoiceButtons);


            /* =========================
               SELECT2
            ========================== */

            $('.select2').select2({
                width: '100%',
                placeholder: 'Pilih...'
            });


            /* =========================
               HIDDEN PRICE SIZE
            ========================== */

            const materialPriceSizeInput = $('<input>', {
                type: 'hidden',
                name: 'material_price_size_id',
                id: 'material_price_size_id'
            });

            const laminationPriceSizeInput = $('<input>', {
                type: 'hidden',
                name: 'lamination_price_size_id',
                id: 'lamination_price_size_id'
            });


            const estimatorContainer =
                $('#largeFormatEstimationForm');

            if (estimatorContainer.length) {

                estimatorContainer.append(
                    materialPriceSizeInput,
                    laminationPriceSizeInput
                );

            } else {

                $('body').append(
                    materialPriceSizeInput,
                    laminationPriceSizeInput
                );

            }


            /* =========================
               CUSTOM WIDTH
            ========================== */

            const materialCustomWidthInput = $(`
                <input
                    type="number"
                    id="material_custom_width"
                    name="material_custom_width"
                    class="form-control mt-2"
                    placeholder="Masukkan lebar bahan (cm)"
                    min="0.01"
                    step="any"
                    style="display:none;"
                    disabled>
            `);

            const laminationCustomWidthInput = $(`
                <input
                    type="number"
                    id="lamination_custom_width"
                    name="lamination_custom_width"
                    class="form-control mt-2"
                    placeholder="Masukkan lebar laminasi (cm)"
                    min="0.01"
                    step="any"
                    style="display:none;"
                    disabled>
            `);


            $('#material_size_id')
                .closest('div')
                .append(materialCustomWidthInput);

            $('#lamination_size_id')
                .closest('div')
                .append(laminationCustomWidthInput);


            /* =========================
               URL ENDPOINT
            ========================== */

            const materialsUrl =
                "{{ route('user_get_materials') }}";

            const materialSizesUrl =
                "{{ route('user_get_material_sizes') }}";

            const laminationsUrl =
                "{{ route('user_get_laminations') }}";

            const laminationSizesUrl =
                "{{ route('user_get_laminations_sizes') }}";

            const estimationPreviewUrl =
                "{{ route('user_preview_lf_estimation') }}";

            const csrfToken = @json(csrf_token());
            let appliedPromoCode = '';
            const promoCodeInput = $('#promo_code');

            function setPromoStatus(message, isError = false) {
                $('#promoCodeStatus').text(message)
                    .toggleClass('text-red-600 dark:text-red-400', isError);
                promoCodeInput.attr('aria-invalid', isError ? 'true' : 'false');
            }


            const engineName = 'Large Format';


            /* =========================
               DISPLAY CATEGORY
            ========================== */

            function isDisplayCategory() {

                return String(
                    categorySelect.attr('data-category-name') || ''
                ).trim().toLowerCase() === 'display';
            }


            function resetDisplayIdentity() {

                displayConfigurationInput.val('');
                displayProductInput.val('');
                displayComponentInput.val('');
                displayComponentTypeInput.val('');

            }


            /* =========================
               CUSTOM WIDTH TOGGLE
            ========================== */

            function toggleCustomWidth(type) {

                const isMaterial =
                    type === 'material';

                const select =
                    isMaterial ?
                    materialSizeSelect :
                    laminationSizeSelect;

                const input =
                    isMaterial ?
                    materialCustomWidthInput :
                    laminationCustomWidthInput;

                if (select.val() === '__custom__') {

                    input
                        .show()
                        .prop('disabled', false)
                        .prop('required', true);

                } else {

                    input
                        .val('')
                        .hide()
                        .prop('disabled', true)
                        .prop('required', false);

                }

            }


            /* =========================
               ERROR MESSAGE
            ========================== */

            function getErrorMessage(result, fallback) {

                if (result && result.message) {
                    return result.message;
                }

                if (
                    result &&
                    result.errors &&
                    typeof result.errors === 'object'
                ) {

                    const firstError =
                        Object.values(result.errors)[0];

                    if (Array.isArray(firstError) && firstError.length) {
                        return firstError[0];
                    }

                    if (typeof firstError === 'string') {
                        return firstError;
                    }

                }

                return fallback;

            }

            let estimationPreviewRequest = null;
            let estimationPreviewTimer = null;
            let estimationPreviewSequence = 0;
            let latestEstimationMessage = '';

            const continueOrderButton =
                document.getElementById('continueOrderButton');
            const whatsappPhoneNumber = '6285212821022';

            function setContinueOrderAvailable(isAvailable) {
                continueOrderButton.disabled = !isAvailable;

                if (!isAvailable) {
                    latestEstimationMessage = '';
                }
            }

            function formatCurrencyResult(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 0
                }).format(Number(value) || 0);
            }

            function setEstimationStatus(message, isError) {
                $('#estimateStatus')
                    .text(message)
                    .toggleClass('text-red-500', Boolean(isError))
                    .toggleClass('text-zinc-400', !isError);
            }

            /* =========================================================
               PREVIEW LAYOUT ROLL LARGE FORMAT (USER - DARK & LIGHT)
               ========================================================= */
            let activeUserLfLayoutData = null;
            let modalUserLfLayoutData = null;
            let activeUserLfLayoutRow = 0;
            let userLfPreviewMode = 'slider';
            const userLfPreviewColors = ['#2563eb', '#f97316', '#10b981', '#a855f7', '#e11d48', '#0891b2'];
            const userLfPreviewColorsDark = ['#c2a857', '#60a5fa', '#34d399', '#f472b6', '#a78bfa', '#22d3ee'];
            const userLfPreviewFillsDark = [
                'rgba(194, 168, 87, 0.22)',
                'rgba(96, 165, 250, 0.22)',
                'rgba(52, 211, 153, 0.22)',
                'rgba(244, 114, 182, 0.22)',
                'rgba(167, 139, 250, 0.22)',
                'rgba(34, 211, 238, 0.22)'
            ];
            const userLfPreviewFillsLight = [
                'rgba(37, 99, 235, 0.14)',
                'rgba(249, 115, 22, 0.14)',
                'rgba(16, 185, 129, 0.14)',
                'rgba(168, 85, 247, 0.14)',
                'rgba(225, 29, 72, 0.14)',
                'rgba(8, 145, 178, 0.14)'
            ];

            function formatLfDim(val) {
                const n = Number(val) || 0;
                return Number.isInteger(n) ? String(n) : n.toFixed(2).replace(/\.?0+$/, '');
            }

            function drawUserLfLayoutRow(canvas, row, resultData) {
                if (!canvas || !row || !resultData) return;

                const isStagePreview = Boolean(canvas.closest && canvas.closest('.user-lf-preview-stage'));
                const bounds = canvas.getBoundingClientRect();
                const cssWidth = Math.max(200, bounds.width || canvas.width || 440);
                const padding = 12;
                const plotTop = 22;
                const plotBottom = isStagePreview ? 16 : 8;
                const rollWidth = Number(resultData.material_width) || 1;
                const rowLength = Number(row.length) || 1;

                const availableWidth = cssWidth - (padding * 2);
                let cssHeight = Math.max(84, bounds.height || canvas.height || 130);
                if (isStagePreview) {
                    const idealPlotHeight = availableWidth * (rollWidth / rowLength);
                    const clampedPlotHeight = Math.max(110, Math.min(300, Math.round(idealPlotHeight)));
                    cssHeight = clampedPlotHeight + plotTop + plotBottom;
                    canvas.style.height = `${cssHeight}px`;
                }

                const ratio = window.devicePixelRatio || 1;
                canvas.width = Math.round(cssWidth * ratio);
                canvas.height = Math.round(cssHeight * ratio);

                const ctx = canvas.getContext('2d');
                ctx.scale(ratio, ratio);
                ctx.clearRect(0, 0, cssWidth, cssHeight);

                const availableHeight = cssHeight - plotTop - plotBottom;
                const scale = Math.min(availableWidth / rowLength, availableHeight / rollWidth);
                const plotWidth = rowLength * scale;
                const plotHeight = rollWidth * scale;
                const plotLeft = padding + ((availableWidth - plotWidth) / 2);

                const isDark = document.documentElement.classList.contains('dark');
                const sheetFill = isDark ? 'rgba(255, 255, 255, 0.03)' : 'rgba(15, 23, 42, 0.02)';
                const borderColor = isDark ? '#4b6ba8' : '#94a3b8';
                const mutedTextColor = isDark ? '#9fb0d0' : '#64748b';
                const textColor = isDark ? '#e2e8f0' : '#0f172a';

                ctx.fillStyle = mutedTextColor;
                ctx.font = '700 9px sans-serif';
                ctx.textBaseline = 'alphabetic';
                ctx.textAlign = 'left';
                ctx.fillText(`BARIS · ${formatLfDim(rowLength)} cm`, plotLeft, 14);
                ctx.textAlign = 'right';
                ctx.fillText(`ROLL · ${formatLfDim(rollWidth)} cm`, plotLeft + plotWidth, 14);

                ctx.fillStyle = sheetFill;
                ctx.fillRect(plotLeft, plotTop, plotWidth, plotHeight);

                function drawRoundedRect(x, y, width, height, radius) {
                    const r = Math.min(radius, width / 2, height / 2);
                    ctx.beginPath();
                    ctx.moveTo(x + r, y);
                    ctx.lineTo(x + width - r, y);
                    ctx.quadraticCurveTo(x + width, y, x + width, y + r);
                    ctx.lineTo(x + width, y + height - r);
                    ctx.quadraticCurveTo(x + width, y + height, x + width - r, y + height);
                    ctx.lineTo(x + r, y + height);
                    ctx.quadraticCurveTo(x, y + height, x, y + height - r);
                    ctx.lineTo(x, y + r);
                    ctx.quadraticCurveTo(x, y, x + r, y);
                    ctx.closePath();
                }

                (row.items || []).forEach(function(layoutItem) {
                    const itemInfo = (resultData.size_items || [])[layoutItem.index] || {};
                    const colorIdx = Number(layoutItem.index || 0);
                    const strokeColor = isDark
                        ? userLfPreviewColorsDark[colorIdx % userLfPreviewColorsDark.length]
                        : userLfPreviewColors[colorIdx % userLfPreviewColors.length];
                    const fillColor = isDark
                        ? userLfPreviewFillsDark[colorIdx % userLfPreviewFillsDark.length]
                        : userLfPreviewFillsLight[colorIdx % userLfPreviewFillsLight.length];
                    const pillBg = isDark ? 'rgba(11, 22, 44, 0.78)' : 'rgba(15, 23, 42, 0.78)';

                    for (let pieceIndex = 0; pieceIndex < Number(layoutItem.qty || 0); pieceIndex++) {
                        // Orientasi horizontal: sumbu X = panjang baris (roll feed), sumbu Y = lebar roll
                        const x = plotLeft;
                        const y = plotTop + (Number(layoutItem.x) + (pieceIndex * Number(layoutItem.width))) * scale;
                        const w = Number(layoutItem.length) * scale;
                        const h = Number(layoutItem.width) * scale;

                        drawRoundedRect(x + 1, y + 1, Math.max(0, w - 2), Math.max(0, h - 2), 5);
                        ctx.fillStyle = fillColor;
                        ctx.fill();
                        ctx.strokeStyle = strokeColor;
                        ctx.lineWidth = 1.5;
                        ctx.stroke();

                        if (w > 54 && h > 26) {
                            const label = `${formatLfDim(itemInfo.length || layoutItem.length)} × ${formatLfDim(itemInfo.width || layoutItem.width)} cm`;
                            ctx.font = '700 10px sans-serif';
                            const labelW = Math.min(w - 10, ctx.measureText(label).width + 14);
                            const labelH = 19;
                            const labelX = x + (w - labelW) / 2;
                            const labelY = y + (h - labelH) / 2;
                            drawRoundedRect(labelX, labelY, labelW, labelH, 6);
                            ctx.fillStyle = pillBg;
                            ctx.fill();
                            ctx.fillStyle = '#ffffff';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.fillText(label, x + w / 2, labelY + labelH / 2, Math.max(20, w - 12));
                        }
                    }
                });

                ctx.strokeStyle = borderColor;
                ctx.lineWidth = 1.3;
                ctx.strokeRect(plotLeft, plotTop, plotWidth, plotHeight);

                if (isStagePreview) {
                    ctx.fillStyle = textColor;
                    ctx.font = '700 8px sans-serif';
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'alphabetic';
                    ctx.fillText('SUSUNAN PRODUK', plotLeft, cssHeight - 3);
                }
            }

            function renderUserLfLayoutPreviewRow() {
                const targetData = modalUserLfLayoutData || activeUserLfLayoutData;
                if (!targetData) return;
                const rows = targetData.layout_preview || [];
                const row = rows[activeUserLfLayoutRow];
                if (!row) return;

                const largeCanvas = document.getElementById('userLfLayoutPreviewLarge');
                drawUserLfLayoutRow(largeCanvas, row, targetData);

                const rowLabel = document.getElementById('userLfLayoutPreviewRowLabel');
                const prevBtn = document.getElementById('btnUserLfPreviewPrev');
                const nextBtn = document.getElementById('btnUserLfPreviewNext');
                if (rowLabel) rowLabel.textContent = `Baris ${activeUserLfLayoutRow + 1} dari ${rows.length}`;
                if (prevBtn) prevBtn.disabled = activeUserLfLayoutRow <= 0;
                if (nextBtn) nextBtn.disabled = activeUserLfLayoutRow >= rows.length - 1;
            }

            function renderUserLfLayoutPreviewVertical() {
                const container = document.getElementById('userLfLayoutPreviewVertical');
                const targetData = modalUserLfLayoutData || activeUserLfLayoutData;
                if (!targetData || !container) return;

                container.innerHTML = '';
                const rows = targetData.layout_preview || [];
                const maxRows = Math.min(rows.length, 20);
                for (let i = 0; i < maxRows; i++) {
                    const row = rows[i];
                    const section = document.createElement('div');
                    section.className = 'user-lf-preview-stage rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-3 space-y-2';
                    const title = document.createElement('div');
                    title.className = 'flex items-center justify-between text-xs font-semibold text-zinc-700 dark:text-[#9fb0d0]';
                    title.innerHTML = `<span>Baris ${i + 1}</span><span>${formatLfDim(row.length)} cm</span>`;
                    const canvas = document.createElement('canvas');
                    canvas.width = 1000;
                    canvas.height = 240;
                    canvas.className = 'w-full h-auto rounded-lg block';
                    section.appendChild(title);
                    section.appendChild(canvas);
                    container.appendChild(section);
                    drawUserLfLayoutRow(canvas, row, targetData);
                }
                if (rows.length > maxRows) {
                    const note = document.createElement('p');
                    note.className = 'text-xs text-center text-zinc-500 dark:text-[#9fb0d0] py-2';
                    note.textContent = `Menampilkan ${maxRows} baris pertama dari total ${rows.length} baris.`;
                    container.appendChild(note);
                }
            }

            function setUserLfPreviewMode(mode) {
                userLfPreviewMode = mode === 'vertical' ? 'vertical' : 'slider';
                const sliderEl = document.getElementById('userLfLayoutPreviewSlider');
                const verticalEl = document.getElementById('userLfLayoutPreviewVertical');
                if (sliderEl) sliderEl.style.display = userLfPreviewMode === 'slider' ? 'block' : 'none';
                if (verticalEl) verticalEl.style.display = userLfPreviewMode === 'vertical' ? 'block' : 'none';

                document.querySelectorAll('[data-user-lf-preview-mode]').forEach(function(btn) {
                    const active = btn.getAttribute('data-user-lf-preview-mode') === userLfPreviewMode;
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                    if (active) {
                        btn.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-accent/15 text-accent border border-accent/40';
                    } else {
                        btn.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer text-zinc-600 dark:text-[#9fb0d0] border border-transparent hover:text-zinc-900 dark:hover:text-white';
                    }
                });

                if (userLfPreviewMode === 'vertical') {
                    renderUserLfLayoutPreviewVertical();
                } else {
                    renderUserLfLayoutPreviewRow();
                }
            }

            function updateUserLfLayoutPreview(resultData) {
                const box = document.getElementById('userLfLayoutPreviewBox');
                const thumb = document.getElementById('userLfLayoutPreviewThumbnail');
                const meta = document.getElementById('userLfLayoutPreviewMeta');
                const label = document.getElementById('userLfLayoutPreviewTriggerLabel');
                if (!box || !thumb) return;

                const rows = resultData && Array.isArray(resultData.layout_preview) ? resultData.layout_preview : [];
                if (!resultData || resultData.is_display || rows.length === 0) {
                    activeUserLfLayoutData = null;
                    box.hidden = true;
                    return;
                }

                activeUserLfLayoutData = resultData;
                activeUserLfLayoutRow = 0;
                box.hidden = false;

                const rollWidth = Number(resultData.material_width) || 0;
                const totalRows = Number(resultData.total_rows || rows.length) || rows.length;
                const prodLenMeters = ((Number(resultData.production_length) || 0) / 100);
                if (meta) meta.textContent = `${formatLfDim(rollWidth)} cm roll`;
                if (label) label.textContent = `${totalRows} baris · ${formatLfDim(prodLenMeters)} m panjang`;

                drawUserLfLayoutRow(thumb, rows[0], resultData);

                const modalRoll = document.getElementById('userLfPreviewRollWidth');
                const modalRows = document.getElementById('userLfPreviewRowCount');
                const modalLen = document.getElementById('userLfPreviewProdLength');
                if (modalRoll) modalRoll.textContent = `${formatLfDim(rollWidth)} cm`;
                if (modalRows) modalRows.textContent = `${totalRows} baris`;
                if (modalLen) modalLen.textContent = `${formatLfDim(prodLenMeters)} m`;

                const legendEl = document.getElementById('userLfLayoutPreviewLegend');
                if (legendEl) {
                    const isDark = document.documentElement.classList.contains('dark');
                    legendEl.innerHTML = (resultData.size_items || []).map(function(item, idx) {
                        const dotColor = isDark ? '#c2a857' : userLfPreviewColors[idx % userLfPreviewColors.length];
                        return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border border-zinc-200 dark:border-[#2e4c84] text-zinc-700 dark:text-[#9fb0d0] font-medium">
                            <span style="width:8px;height:8px;border-radius:9999px;background:${dotColor};display:inline-block;"></span>
                            ${formatLfDim(item.length)} × ${formatLfDim(item.width)} cm · ${item.qty} pcs
                        </span>`;
                    }).join('');
                }

                const modal = document.getElementById('modalUserLfLayoutPreview');
                if (modal && modal.style.display === 'flex') {
                    syncUserLfModalMeta(modalUserLfLayoutData || activeUserLfLayoutData);
                    setUserLfPreviewMode(userLfPreviewMode);
                }
            }

            function syncUserLfModalMeta(layoutData, customTitle) {
                if (!layoutData) return;
                const rows = Array.isArray(layoutData.layout_preview) ? layoutData.layout_preview : [];
                const rollWidth = Number(layoutData.material_width) || 0;
                const totalRows = Number(layoutData.total_rows || rows.length) || rows.length;
                const prodLenMeters = ((Number(layoutData.production_length) || 0) / 100);

                const titleEl = document.getElementById('userLfLayoutPreviewTitle');
                if (titleEl) {
                    titleEl.textContent = customTitle || ('Preview Layout Roll' + (layoutData.material_name ? ' · ' + layoutData.material_name : ''));
                }

                const modalRoll = document.getElementById('userLfPreviewRollWidth');
                const modalRows = document.getElementById('userLfPreviewRowCount');
                const modalLen = document.getElementById('userLfPreviewProdLength');
                if (modalRoll) modalRoll.textContent = `${formatLfDim(rollWidth)} cm`;
                if (modalRows) modalRows.textContent = `${totalRows} baris`;
                if (modalLen) modalLen.textContent = `${formatLfDim(prodLenMeters)} m`;

                const legendEl = document.getElementById('userLfLayoutPreviewLegend');
                if (legendEl) {
                    const isDark = document.documentElement.classList.contains('dark');
                    legendEl.innerHTML = (layoutData.size_items || []).map(function(item, idx) {
                        const dotColor = isDark
                            ? userLfPreviewColorsDark[idx % userLfPreviewColorsDark.length]
                            : userLfPreviewColors[idx % userLfPreviewColors.length];
                        return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border border-zinc-200 dark:border-[#2e4c84] text-zinc-700 dark:text-[#9fb0d0] font-medium">
                            <span style="width:8px;height:8px;border-radius:9999px;background:${dotColor};display:inline-block;"></span>
                            U${idx + 1}: ${formatLfDim(item.length)} × ${formatLfDim(item.width)} cm · ${item.qty} pcs
                        </span>`;
                    }).join('');
                }
            }

            function openUserLfLayoutModal(layoutData, customTitle) {
                const modal = document.getElementById('modalUserLfLayoutPreview');
                if (!modal || !layoutData || !Array.isArray(layoutData.layout_preview) || layoutData.layout_preview.length === 0) {
                    return;
                }
                modalUserLfLayoutData = layoutData;
                activeUserLfLayoutRow = 0;
                syncUserLfModalMeta(layoutData, customTitle);
                modal.style.display = 'flex';
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                setUserLfPreviewMode(userLfPreviewMode);
            }

            (function initUserLfLayoutModal() {
                const modal = document.getElementById('modalUserLfLayoutPreview');
                const openBtn = document.getElementById('btnUserLfLayoutPreview');
                if (!modal || !openBtn) return;

                function closeModal() {
                    modal.style.display = 'none';
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }

                openBtn.addEventListener('click', function() {
                    if (!activeUserLfLayoutData) return;
                    openUserLfLayoutModal(activeUserLfLayoutData, 'Preview Layout Roll (Item Aktif)' + (activeUserLfLayoutData.material_name ? ' · ' + activeUserLfLayoutData.material_name : ''));
                });

                modal.addEventListener('click', function(e) {
                    if (e.target === modal) closeModal();
                });
                document.querySelectorAll('[data-close-user-lf-preview]').forEach(function(btn) {
                    btn.addEventListener('click', closeModal);
                });
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && modal.style.display === 'flex') closeModal();
                });

                document.getElementById('btnUserLfPreviewPrev')?.addEventListener('click', function() {
                    if (activeUserLfLayoutRow > 0) {
                        activeUserLfLayoutRow--;
                        renderUserLfLayoutPreviewRow();
                    }
                });
                document.getElementById('btnUserLfPreviewNext')?.addEventListener('click', function() {
                    const targetData = modalUserLfLayoutData || activeUserLfLayoutData;
                    const total = (targetData?.layout_preview || []).length;
                    if (activeUserLfLayoutRow < total - 1) {
                        activeUserLfLayoutRow++;
                        renderUserLfLayoutPreviewRow();
                    }
                });
                document.querySelectorAll('[data-user-lf-preview-mode]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        setUserLfPreviewMode(this.getAttribute('data-user-lf-preview-mode'));
                    });
                });

                const themeObserver = new MutationObserver(function() {
                    if (activeUserLfLayoutData) {
                        updateUserLfLayoutPreview(activeUserLfLayoutData);
                    }
                    if (modal.style.display === 'flex' && modalUserLfLayoutData) {
                        syncUserLfModalMeta(modalUserLfLayoutData);
                        setUserLfPreviewMode(userLfPreviewMode);
                    }
                });
                themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
            })();

            let lfUserQueue = [];
            let lfUserQueueNextId = 1;
            let editingLfQueueId = null;
            let latestActiveLfResult = null;

            function renumberLfUserSizeRows() {
                $('#lfUserSizeRowsContainer .lf-user-size-row').each(function(index) {
                    $(this).find('.lf-user-size-badge').text(`Ukuran #${index + 1}`);
                });
            }

            function getLfUserSizeItems() {
                const rows = [];
                $('#lfUserSizeRowsContainer .lf-user-size-row').each(function() {
                    const lengthVal = parseFloat($(this).find('.lf-user-size-length').val());
                    const widthVal = parseFloat($(this).find('.lf-user-size-width').val());
                    const qtyVal = parseInt($(this).find('.lf-user-size-qty').val(), 10);
                    rows.push({
                        length: lengthVal,
                        width: widthVal,
                        qty: qtyVal
                    });
                });
                return rows;
            }

            $('#btnAddLfUserSizeRow').on('click', function() {
                const count = $('#lfUserSizeRowsContainer .lf-user-size-row').length + 1;
                const rowHtml = `
                    <div class="lf-user-size-row rounded-xl border border-zinc-200 dark:border-[#2e4c84]/80 bg-zinc-50/70 dark:bg-white/[0.04] p-3.5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="lf-user-size-badge text-[11px] font-bold uppercase tracking-wider text-accent">Ukuran #${count}</span>
                            <button type="button" class="lf-user-remove-size-row text-[11px] font-semibold text-red-500 hover:underline cursor-pointer">
                                Hapus
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-zinc-500 dark:text-[#9fb0d0] mb-1.5">
                                    Panjang <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" min="0.01" step="any" required placeholder="Contoh: 100"
                                        class="lf-user-size-length w-full bg-white dark:bg-[#0f1d38] border border-zinc-300 dark:border-[#2e4c84] text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 pr-12 focus:border-accent focus:ring-1 focus:ring-accent transition-colors">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-zinc-500 dark:text-[#9fb0d0]">cm</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-500 dark:text-[#9fb0d0] mb-1.5">
                                    Lebar <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" min="0.01" step="any" required placeholder="Contoh: 50"
                                        class="lf-user-size-width w-full bg-white dark:bg-[#0f1d38] border border-zinc-300 dark:border-[#2e4c84] text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 pr-12 focus:border-accent focus:ring-1 focus:ring-accent transition-colors">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-zinc-500 dark:text-[#9fb0d0]">cm</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-zinc-500 dark:text-[#9fb0d0] mb-1.5">
                                    Quantity <span class="text-red-500">*</span>
                                </label>
                                <input type="number" min="1" step="1" value="1" required
                                    class="lf-user-size-qty w-full bg-white dark:bg-[#0f1d38] border border-zinc-300 dark:border-[#2e4c84] text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 focus:border-accent focus:ring-1 focus:ring-accent transition-colors">
                            </div>
                        </div>
                    </div>
                `;
                $('#lfUserSizeRowsContainer').append(rowHtml);
                renumberLfUserSizeRows();
                scheduleEstimationPreview();
            });

            $('#lfUserSizeRowsContainer').on('click', '.lf-user-remove-size-row', function() {
                $(this).closest('.lf-user-size-row').remove();
                renumberLfUserSizeRows();
                scheduleEstimationPreview();
            });

            function refreshUserLfSummaryTotals() {
                const queuePanel = document.getElementById('lfUserQueuePanel');
                const queueList = document.getElementById('lfUserQueueList');
                const queueBadge = document.getElementById('lfUserQueueCountBadge');
                const hasQueue = lfUserQueue.length > 0;

                if (!hasQueue) {
                    if (queuePanel) queuePanel.hidden = true;
                    if (queueList) queueList.innerHTML = '';
                    if (latestActiveLfResult) {
                        const d = latestActiveLfResult;
                        $('#estimateDiscountRow').prop('hidden', !d.promo);
                        const rAmt = Number(d.rounding_amount) || 0;
                        $('#estimateRoundingRow').prop('hidden', rAmt <= 0);
                        $('#estimateGrandTotal').text(formatCurrencyResult(d.grand_total));
                    }
                    return;
                }

                if (queuePanel) queuePanel.hidden = false;
                if (queueBadge) queueBadge.textContent = `${lfUserQueue.length} Item`;

                if (queueList) {
                    queueList.innerHTML = lfUserQueue.map(function(it, idx) {
                        const hasLayout = Array.isArray(it.layoutData?.layout_preview) && it.layoutData.layout_preview.length > 0;
                        return `
                            <div class="rounded-xl border border-zinc-200 dark:border-white/10 bg-zinc-50/90 dark:bg-white/[0.04] p-3 space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-zinc-900 dark:text-white truncate">
                                            #${idx + 1} &middot; ${it.materialName}
                                        </p>
                                        <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0] mt-0.5 leading-relaxed">
                                            ${it.specsSummary}
                                        </p>
                                    </div>
                                    <strong class="text-xs font-bold text-zinc-900 dark:text-white shrink-0 whitespace-nowrap">
                                        ${formatCurrencyResult(it.subtotal)}
                                    </strong>
                                </div>
                                <div class="flex flex-wrap items-center justify-end gap-2 pt-1.5 border-t border-dashed border-zinc-200 dark:border-white/10">
                                    ${hasLayout ? `
                                        <button type="button" data-preview-lf-queue-id="${it.queueId}"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-white dark:bg-white/[0.06] hover:border-accent dark:hover:border-accent text-zinc-700 dark:text-white text-[11px] font-semibold transition cursor-pointer">
                                            <i class="bi bi-grid-1x2 text-accent"></i>
                                            <span>Preview Layout</span>
                                        </button>
                                    ` : ''}
                                    <button type="button" data-edit-lf-queue-id="${it.queueId}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-zinc-200 dark:border-white/15 bg-white dark:bg-white/[0.06] hover:border-accent hover:text-accent text-zinc-700 dark:text-white text-[11px] font-semibold transition cursor-pointer">
                                        <i class="bi bi-pencil-square text-accent"></i>
                                        <span>Edit</span>
                                    </button>
                                    <button type="button" data-remove-lf-queue-id="${it.queueId}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold text-red-500 hover:bg-red-500/10 transition cursor-pointer">
                                        <i class="bi bi-trash"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </div>
                        `;
                    }).join('');
                }

                // Saat multi-item aktif, diskon & pembulatan dihitung global pada total seluruh item
                $('#estimateDiscountRow').prop('hidden', true);
                $('#estimateRoundingRow').prop('hidden', true);

                const baseSubtotal = lfUserQueue.reduce((sum, it) => sum + (Number(it.subtotal) || 0), 0);
                const promoMeta = latestActiveLfResult?.promo || null;
                let discountAmount = 0;
                if (promoMeta && Number(promoMeta.percentage) > 0) {
                    discountAmount = Math.round(baseSubtotal * Number(promoMeta.percentage) / 100);
                }
                const totalAfterDiscount = Math.max(0, baseSubtotal - discountAmount);
                const grandTotal = Math.ceil(totalAfterDiscount / 1000) * 1000;
                const roundingAmount = Math.max(0, grandTotal - totalAfterDiscount);

                $('#lfUserQueueSubtotal').text(formatCurrencyResult(baseSubtotal));
                if (discountAmount > 0 && promoMeta) {
                    $('#lfUserQueueDiscountLabel').text(`Diskon (${promoMeta.code} ${formatNumberResult(promoMeta.percentage)}%)`);
                    $('#lfUserQueueDiscountAmount').text('-' + formatCurrencyResult(discountAmount));
                    $('#lfUserQueueDiscountRow').prop('hidden', false);
                } else {
                    $('#lfUserQueueDiscountRow').prop('hidden', true);
                }

                if (roundingAmount > 0) {
                    $('#lfUserQueueRoundingAmount').text('+' + formatCurrencyResult(roundingAmount));
                    $('#lfUserQueueRoundingRow').prop('hidden', false);
                } else {
                    $('#lfUserQueueRoundingRow').prop('hidden', true);
                }

                $('#estimateGrandTotal').text(formatCurrencyResult(grandTotal));

                const productTitle = @json($product['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS);
                const categoryName = categorySelect.attr('data-category-name') || '';
                const locationName = locationSelect.find('option:selected').text().trim();
                const itemBlocks = lfUserQueue.map((it, idx) => [
                    `*${idx + 1}. ${it.materialName}*`,
                    `   Spesifikasi: ${it.specsSummary}`,
                    `   Subtotal: ${formatCurrencyResult(it.subtotal)}`
                ].join('\n')).join('\n\n');

                const orderLines = [
                    'Halo, saya ingin melanjutkan pesanan dengan detail berikut:',
                    '',
                    'Produk: ' + productTitle,
                    'Kategori: ' + categoryName,
                    'Lokasi: ' + locationName,
                    `Jumlah Item: ${lfUserQueue.length} item`,
                    '',
                    'Rincian Pesanan:',
                    itemBlocks,
                    '',
                    discountAmount > 0 ? `Subtotal: ${formatCurrencyResult(baseSubtotal)}` : null,
                    (discountAmount > 0 && promoMeta) ? `Promo: ${promoMeta.code} (${formatNumberResult(promoMeta.percentage)}%)` : null,
                    discountAmount > 0 ? `Diskon: -${formatCurrencyResult(discountAmount)}` : null,
                    roundingAmount > 0 ? `Pembulatan ke atas (Rp 1.000): +${formatCurrencyResult(roundingAmount)}` : null,
                    `Total Estimasi: *${formatCurrencyResult(grandTotal)}*`,
                    '',
                    'Mohon info proses selanjutnya. Terima kasih.'
                ].filter(line => line !== null);

                window.__getCatalogBasketSnapshot = function() {
                    if (lfUserQueue.length > 0) {
                        return lfUserQueue.map(it => ({
                            title: it.materialName || @json($product['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS),
                            specs: it.specsSummary || '',
                            qty: Math.max(1, Number(it.totalQty) || 1),
                            unit: 'pcs',
                            subtotal: Number(it.subtotal) || 0
                        }));
                    }
                    if (latestActiveLfResult && Number(latestActiveLfResult.grand_total) > 0) {
                        const d = latestActiveLfResult;
                        const matName = d.material_name || materialSelect.find('option:selected').text().trim() || 'Large Format';
                        const sizeText = (Array.isArray(d.size_items) && d.size_items.length > 1)
                            ? d.size_items.map(s => `${formatLfDim(s.length)} × ${formatLfDim(s.width)} cm (${s.qty} pcs)`).join(', ')
                            : ($('#length').val() + ' × ' + $('#width').val() + ' cm');
                        const totalQty = (Array.isArray(d.size_items) && d.size_items.length > 0)
                            ? d.size_items.reduce((s, r) => s + (Number(r.qty) || 0), 0)
                            : (parseInt($('#qty').val(), 10) || 1);
                        return [{
                            title: @json($product['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) + ' (' + matName + ')',
                            specs: [matName, sizeText, d.lamination_name || ''].filter(Boolean).join(' · '),
                            qty: Math.max(1, totalQty),
                            unit: 'pcs',
                            subtotal: Number(d.grand_total) || 0
                        }];
                    }
                    return [];
                };

                latestEstimationMessage = orderLines.join('\n');
                setContinueOrderAvailable(true);
            }

            $('#btnAddUserLfItemToQueue').on('click', function() {
                if (!latestActiveLfResult) return;
                const d = latestActiveLfResult;
                const matUnit = d.material_quantity_unit || 'm²';
                const sizesSummary = (Array.isArray(d.size_items) && d.size_items.length > 0)
                    ? d.size_items.map(s => `${formatLfDim(s.length)}×${formatLfDim(s.width)} cm (${s.qty} pcs)`).join(', ')
                    : `${formatNumberResult(d.qty)} pcs`;
                const lamText = d.lamination_name ? ` · Laminasi: ${d.lamination_name}` : '';
                const rollText = (!d.is_display && Number(d.material_width) > 0)
                    ? ` · Roll ${formatLfDim(d.material_width)} cm (${d.total_rows || 0} baris, ${formatLfDim((Number(d.production_length) || 0) / 100)} m)`
                    : '';
                const specsSummary = matUnit === 'm²'
                    ? `${sizesSummary}${rollText}${lamText}`
                    : `${formatNumberResult(d.qty)} pcs${lamText}`;

                const formSnapshot = {
                    material_id: $('#material_id').val() || '',
                    material_size_id: $('#material_size_id').val() || '',
                    length: $('#length').val() || '',
                    width: $('#width').val() || '',
                    qty: $('#qty').val() || '1',
                    lamination_id: $('#lamination_id').val() || '',
                    cutting_id: $('#cutting_id').val() || '',
                    material_custom_width: $('#material_custom_width').val() || ''
                };

                const itemPayload = {
                    queueId: editingLfQueueId !== null ? editingLfQueueId : lfUserQueueNextId++,
                    materialName: d.material_name || 'Material',
                    specsSummary: specsSummary,
                    totalQty: (Array.isArray(d.size_items) && d.size_items.length > 0)
                        ? d.size_items.reduce((s, r) => s + (Number(r.qty) || 0), 0)
                        : (Number(d.qty) || 1),
                    subtotal: Number(d.subtotal) || 0,
                    layoutData: JSON.parse(JSON.stringify(d)),
                    formSnapshot: formSnapshot
                };

                const existingIdx = editingLfQueueId !== null
                    ? lfUserQueue.findIndex(it => it.queueId === editingLfQueueId)
                    : -1;
                if (existingIdx !== -1) {
                    lfUserQueue[existingIdx] = itemPayload;
                    editingLfQueueId = null;
                } else {
                    lfUserQueue.push(itemPayload);
                }

                refreshUserLfSummaryTotals();
                const btn = $(this);
                btn.html(existingIdx !== -1
                    ? '<i class="bi bi-check-circle-fill"></i> <span>Perubahan Disimpan!</span>'
                    : '<i class="bi bi-check-circle-fill"></i> <span>Ditambahkan ke Daftar!</span>');
                setTimeout(() => btn.html('<i class="bi bi-plus-circle"></i> <span>Tambah ke Daftar Item Pesanan</span>'), 1400);
            });

            $('#btnClearUserLfQueue').on('click', function() {
                lfUserQueue = [];
                editingLfQueueId = null;
                $('#btnAddUserLfItemToQueue').html('<i class="bi bi-plus-circle"></i> <span>Tambah ke Daftar Item Pesanan</span>');
                refreshUserLfSummaryTotals();
                if (!latestActiveLfResult) {
                    resetEstimationPreview('Pilih lokasi, jenis harga, dan material untuk melihat estimasi.');
                }
            });

            $('#lfUserQueueList').on('click', '[data-edit-lf-queue-id]', function() {
                const qId = parseInt($(this).attr('data-edit-lf-queue-id'), 10);
                const idx = lfUserQueue.findIndex(it => it.queueId === qId);
                if (idx === -1) return;
                const item = lfUserQueue[idx];
                const snap = item.formSnapshot || {};
                editingLfQueueId = qId;
                if (snap.material_id) $('#material_id').val(snap.material_id).trigger('change');
                if (snap.length !== undefined) $('#length').val(snap.length);
                if (snap.width !== undefined) $('#width').val(snap.width);
                if (snap.qty !== undefined) $('#qty').val(snap.qty);
                if (snap.lamination_id !== undefined) $('#lamination_id').val(snap.lamination_id).trigger('change');
                if (snap.cutting_id !== undefined) $('#cutting_id').val(snap.cutting_id).trigger('change');
                if (snap.material_custom_width !== undefined) $('#material_custom_width').val(snap.material_custom_width);
                if (snap.material_size_id) {
                    let sizeTries = 0;
                    const sizeTimer = setInterval(() => {
                        sizeTries++;
                        const optExists = $('#material_size_id option[value="' + snap.material_size_id + '"]').length > 0;
                        if (optExists) {
                            $('#material_size_id').val(snap.material_size_id).trigger('change');
                            clearInterval(sizeTimer);
                        } else if (sizeTries >= 12) {
                            clearInterval(sizeTimer);
                        }
                    }, 200);
                }
                $('#btnAddUserLfItemToQueue').html('<i class="bi bi-check2-circle"></i> <span>Simpan Perubahan Item #' + (idx + 1) + '</span>');
                if (typeof scheduleEstimationPreview === 'function') scheduleEstimationPreview();
                document.getElementById('material_id')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });

            $('#lfUserQueueList').on('click', '[data-preview-lf-queue-id]', function() {
                const qId = parseInt($(this).attr('data-preview-lf-queue-id'), 10);
                const idx = lfUserQueue.findIndex(it => it.queueId === qId);
                if (idx !== -1 && lfUserQueue[idx].layoutData) {
                    openUserLfLayoutModal(
                        lfUserQueue[idx].layoutData,
                        `Preview Layout Item #${idx + 1} · ${lfUserQueue[idx].materialName}`
                    );
                }
            });

            $('#lfUserQueueList').on('click', '[data-remove-lf-queue-id]', function() {
                const qId = parseInt($(this).attr('data-remove-lf-queue-id'), 10);
                lfUserQueue = lfUserQueue.filter(it => it.queueId !== qId);
                if (editingLfQueueId === qId) {
                    editingLfQueueId = null;
                    $('#btnAddUserLfItemToQueue').html('<i class="bi bi-plus-circle"></i> <span>Tambah ke Daftar Item Pesanan</span>');
                }
                refreshUserLfSummaryTotals();
                if (lfUserQueue.length === 0 && !latestActiveLfResult) {
                    resetEstimationPreview('Pilih lokasi, jenis harga, dan material untuk melihat estimasi.');
                }
            });

            function resetEstimationPreview(message, isError) {
                if (estimationPreviewRequest) {
                    estimationPreviewRequest.abort();
                    estimationPreviewRequest = null;
                }

                latestActiveLfResult = null;
                $('#estimateBreakdown').prop('hidden', true);
                $('#lfActiveItemSubtotal').text('Rp 0');
                $('#estimateComponentItems').empty();
                updateUserLfLayoutPreview(null);
                setEstimationStatus(message, isError);

                if (lfUserQueue.length > 0) {
                    refreshUserLfSummaryTotals();
                } else {
                    $('#estimateGrandTotal').text('—');
                    setContinueOrderAvailable(false);
                }
            }

            function getEstimationPreviewPayload() {
                const locationId = locationSelect.val();
                const categoryId = categorySelect.val();
                const priceType = $('#price_type').val();
                const materialId = materialSelect.val();
                const display = isDisplayCategory();
                const locationName = locationSelect
                    .find('option:selected')
                    .text()
                    .trim()
                    .toLowerCase();

                if (!locationId || !priceType || !materialId) {
                    return {
                        message: 'Pilih lokasi, jenis harga, dan material untuk melihat estimasi.'
                    };
                }

                const sizeItems = display ? [] : getLfUserSizeItems();
                const quantity = display
                    ? Number($('#qty').val())
                    : sizeItems.reduce((sum, item) => sum + (Number.isInteger(item.qty) && item.qty > 0 ? item.qty : 0), 0);

                if (display && locationName !== 'purwakarta') {
                    return {
                        message: 'Perhitungan produk Display saat ini tersedia untuk lokasi Purwakarta.'
                    };
                }

                if (display) {
                    if (!Number.isInteger(quantity) || quantity < 1) {
                        return {
                            message: 'Masukkan jumlah produk yang valid untuk melihat estimasi.'
                        };
                    }
                } else {
                    if (sizeItems.length === 0) {
                        return {
                            message: 'Tambahkan minimal 1 ukuran produk yang valid.'
                        };
                    }
                    for (let i = 0; i < sizeItems.length; i++) {
                        const row = sizeItems[i];
                        if (!(row.length > 0) || !(row.width > 0)) {
                            return {
                                message: `Masukkan panjang dan lebar Ukuran #${i + 1} untuk melihat estimasi.`
                            };
                        }
                        if (!Number.isInteger(row.qty) || row.qty < 1) {
                            return {
                                message: `Masukkan quantity yang valid pada Ukuran #${i + 1}.`
                            };
                        }
                    }
                }

                const materialSizeValue = materialSizeSelect.val();
                const isCustomMaterialSize = materialSizeValue === '__custom__';
                const materialCustomWidth = materialCustomWidthInput.val();

                if (!display) {
                    if (
                        isCustomMaterialSize &&
                        (!materialCustomWidth || !materialPriceSizeInput.val())
                    ) {
                        return {
                            message: 'Pilih ukuran referensi dan isi lebar material custom.'
                        };
                    }

                    if (!isCustomMaterialSize && !materialSizeValue) {
                        return {
                            message: 'Pilih ukuran material untuk melihat estimasi.'
                        };
                    }
                } else if (
                    !displayConfigurationInput.val() ||
                    !displayProductInput.val()
                ) {
                    return {
                        message: 'Pilih konfigurasi produk Display untuk melihat estimasi.'
                    };
                }

                const laminationId = laminationSelect.val();
                const laminationSizeValue = laminationSizeSelect.val();
                const isCustomLaminationSize =
                    laminationSizeValue === '__custom__';

                if (laminationId && laminationId !== 'none') {
                    if (
                        isCustomLaminationSize &&
                        (
                            !laminationCustomWidthInput.val() ||
                            !laminationPriceSizeInput.val()
                        )
                    ) {
                        return {
                            message: 'Pilih ukuran referensi dan isi lebar laminasi custom.'
                        };
                    }

                    if (!isCustomLaminationSize && !laminationSizeValue) {
                        return {
                            message: 'Pilih ukuran laminasi untuk melihat estimasi.'
                        };
                    }
                }

                const additionalComponents = [];

                additionalComponentsContainer
                    .querySelectorAll('.additional-component-item')
                    .forEach(function(component) {
                        const priceType = component.querySelector(
                            '.additional-component-price-type'
                        ).value;
                        const unitPrice = component.querySelector(
                            '.additional-component-unit-price'
                        ).value;
                        const hpp = component.querySelector(
                            '.additional-component-hpp'
                        ).value;
                        const margin = component.querySelector(
                            '.additional-component-margin'
                        ).value;
                        const item = {
                            type: component.querySelector(
                                '.additional-component-type'
                            ).value,
                            name: component.querySelector(
                                '.additional-component-name'
                            ).value.trim(),
                            qty: component.querySelector(
                                '.additional-component-qty'
                            ).value,
                            price_type: priceType,
                            unit_price: unitPrice.replace(/\D/g, ''),
                            hpp: hpp.replace(/\D/g, ''),
                            margin: margin
                        };

                        const hasPrice = priceType === 'hpp_margin' ?
                            hpp !== '' && margin !== '' :
                            unitPrice !== '';

                        if (item.type && item.name && item.qty && hasPrice) {
                            additionalComponents.push(item);
                        }
                    });

                return {
                    payload: {
                        location_id: locationId,
                        vendor_id: vendorSelect.val() || '',
                        price_type: priceType,
                        category_id: categoryId,
                        material_id: materialId,
                        length: display ? '' : String(sizeItems[0]?.length || ''),
                        width: display ? '' : String(sizeItems[0]?.width || ''),
                        qty: quantity,
                        size_items: display ? [] : sizeItems,
                        material_size_id: isCustomMaterialSize ?
                            '' : (materialSizeValue || ''),
                        material_price_size_id: materialPriceSizeInput.val() || '',
                        material_custom_width: isCustomMaterialSize ?
                            materialCustomWidth : '',
                        lamination_id: laminationId === 'none' ?
                            '' : (laminationId || ''),
                        lamination_size_id: isCustomLaminationSize ?
                            '' : (laminationSizeValue || ''),
                        lamination_price_size_id: laminationPriceSizeInput.val() || '',
                        lamination_custom_width: isCustomLaminationSize ?
                            laminationCustomWidthInput.val() : '',
                        display_configuration_id: displayConfigurationInput.val() || '',
                        display_product_id: displayProductInput.val() || '',
                        display_component_id: displayComponentInput.val() || '',
                        display_component_type: displayComponentTypeInput.val() || '',
                        promo_code: appliedPromoCode,
                        additional_components: additionalComponents,
                        _token: csrfToken
                    }
                };
            }

            function renderEstimationPreview(data) {
                const componentsSubtotal =
                    Number(data.additional_components_subtotal) || 0;
                const laminationSubtotal =
                    Number(data.lamination_subtotal) || 0;
                const discountAmount =
                    Number(data.discount_amount) || 0;
                const materialQuantity =
                    Number(data.material_quantity) || 0;
                const materialUnit = data.material_quantity_unit || 'm²';

                $('#estimateMaterialLabel').text(data.material_name || 'Material');
                $('#estimateMaterialMeta').text(
                    (materialUnit === 'm²' ?
                        formatNumberResult(data.material_product_quantity) + ' pcs · ' :
                        '') +
                    formatNumberResult(materialQuantity) + ' ' + materialUnit +
                    ' × ' + formatCurrencyResult(data.material_unit_price) +
                    ' / ' + materialUnit
                );
                $('#estimateMaterialAmount').text(
                    formatCurrencyResult(data.material_subtotal)
                );

                $('#estimateLaminationLabel').text(
                    data.lamination_name || 'Laminasi'
                );
                $('#estimateLaminationMeta').text(
                    formatNumberResult(data.lamination_quantity) + ' m × ' +
                    formatCurrencyResult(data.lamination_unit_price) + ' / m'
                );
                $('#estimateLaminationAmount').text(
                    formatCurrencyResult(laminationSubtotal)
                );
                $('#estimateLaminationRow').prop(
                    'hidden',
                    !data.lamination_name
                );

                const componentItems = $('#estimateComponentItems').empty();
                (data.additional_components || []).forEach(function(component) {
                    const componentRow = $('<div>', {
                        class: 'flex justify-between gap-4'
                    });
                    const componentDetails = $('<div>', {
                        class: 'min-w-0'
                    });
                    const componentLabel = $('<span>', {
                        class: 'block text-sm text-zinc-500 dark:text-zinc-400'
                    }).text(component.name);
                    const componentMeta = $('<span>', {
                        class: 'block text-xs text-zinc-400 mt-1'
                    }).text(
                        component.type + ' · ' +
                        formatNumberResult(component.qty) + ' pcs × ' +
                        formatCurrencyResult(component.unit_price) + ' / pcs'
                    );
                    const componentSubtotal = $('<span>', {
                        class: 'shrink-0 text-sm text-zinc-700 dark:text-zinc-200'
                    }).text(formatCurrencyResult(component.subtotal));

                    componentDetails.append(componentLabel, componentMeta);
                    componentRow.append(componentDetails, componentSubtotal);
                    componentItems.append(componentRow);
                });

                $('#estimateComponentsAmount').text(
                    formatCurrencyResult(componentsSubtotal)
                );
                $('#estimateComponentsRow').prop(
                    'hidden',
                    componentsSubtotal <= 0
                );

                $('#estimateDiscountAmount').text(
                    '-' + formatCurrencyResult(discountAmount)
                );
                $('#estimateDiscountLabel').text(data.promo ?
                    'Diskon ' + formatNumberResult(data.promo.percentage) + '% (' + data.promo.code + ')' :
                    'Diskon');
                setPromoStatus(data.promo ?
                    'Promo ' + data.promo.code + ' diterapkan: diskon ' +
                    formatNumberResult(data.promo.percentage) + '%.' :
                    (promoCodeInput.val() ? 'Klik Terapkan untuk memeriksa kode promo.' :
                        'Diskon dihitung dari master promo setelah kode diterapkan.'));
                $('#estimateDiscountRow').prop(
                    'hidden',
                    !data.promo
                );
                const roundingAmount = Number(data.rounding_amount) || 0;
                $('#estimateRoundingAmount').text('+' + formatCurrencyResult(roundingAmount));
                $('#estimateRoundingRow').prop('hidden', roundingAmount <= 0);

                latestActiveLfResult = data;
                $('#lfActiveItemSubtotal').text(formatCurrencyResult(data.subtotal));
                $('#estimateBreakdown').prop('hidden', false);
                $('#estimateGrandTotal').text(
                    formatCurrencyResult(data.grand_total)
                );
                updateUserLfLayoutPreview(data);

                if (lfUserQueue.length > 0) {
                    refreshUserLfSummaryTotals();
                    setEstimationStatus(
                        'Estimasi diperbarui otomatis. Klik "Tambah ke Daftar Item Pesanan" jika ingin menggabungkan item ini.',
                        false
                    );
                    return;
                }

                const productTitle = @json($product['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS);
                const categoryName = categorySelect.attr('data-category-name') || '';
                const priceTypeLabel = $('#price_type option:selected').text().trim();
                const locationName = locationSelect.find('option:selected').text().trim();
                const vendorName = vendorSelect.find('option:selected').text().trim();
                const sizeText = (Array.isArray(data.size_items) && data.size_items.length > 1)
                    ? data.size_items.map(s => `${formatLfDim(s.length)} × ${formatLfDim(s.width)} cm (${s.qty} pcs)`).join(', ')
                    : ($('#length').val() + ' × ' + $('#width').val() + ' cm');
                const orderLines = [
                    'Halo, saya ingin melanjutkan pesanan dengan detail berikut:',
                    '',
                    'Produk: ' + productTitle,
                    'Kategori: ' + categoryName,
                    'Lokasi: ' + locationName,
                    ...(locationName.toLowerCase() === 'outsourcing' && vendorSelect.val() ? ['Vendor: ' +
                        vendorName
                    ] : []),
                    'Jenis harga: ' + priceTypeLabel,
                    ...(!isDisplayCategory() ? ['Ukuran: ' + sizeText] : []),
                    '',
                    'Rincian estimasi:',
                    '• ' + (data.material_name || 'Material') + ': ' +
                    (materialUnit === 'm²' ?
                        formatNumberResult(data.material_product_quantity) + ' pcs · ' :
                        '') +
                    formatNumberResult(materialQuantity) + ' ' + materialUnit +
                    ' × ' + formatCurrencyResult(data.material_unit_price) +
                    ' / ' + materialUnit + ' = ' +
                    formatCurrencyResult(data.material_subtotal)
                ];

                if (data.lamination_name) {
                    orderLines.push(
                        '• Laminasi ' + data.lamination_name + ': ' +
                        formatNumberResult(data.lamination_quantity) + ' m × ' +
                        formatCurrencyResult(data.lamination_unit_price) +
                        ' / m = ' + formatCurrencyResult(laminationSubtotal)
                    );
                }

                (data.additional_components || []).forEach(function(component) {
                    orderLines.push(
                        '• ' + component.name + ' (' + component.type + '): ' +
                        component.qty + ' pcs × ' +
                        formatCurrencyResult(component.unit_price) +
                        ' / pcs = ' + formatCurrencyResult(component.subtotal)
                    );
                });

                if (discountAmount > 0) {
                    orderLines.push('Promo: ' + data.promo.code + ' (' + formatNumberResult(data.promo.percentage) +
                        '%)');
                    orderLines.push('Diskon: -' + formatCurrencyResult(discountAmount));
                }
                if (roundingAmount > 0) {
                    orderLines.push('Pembulatan ke atas (Rp 1.000): +' + formatCurrencyResult(roundingAmount));
                }

                orderLines.push(
                    '',
                    'Total estimasi: ' + formatCurrencyResult(data.grand_total),
                    '',
                    'Mohon info proses selanjutnya. Terima kasih.'
                );

                window.__getCatalogBasketSnapshot = function() {
                    if (lfUserQueue.length > 0) {
                        return lfUserQueue.map(it => ({
                            title: it.materialName || @json($product['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS),
                            specs: it.specsSummary || '',
                            qty: Math.max(1, Number(it.totalQty) || 1),
                            unit: 'pcs',
                            subtotal: Number(it.subtotal) || 0
                        }));
                    }
                    if (latestActiveLfResult && Number(latestActiveLfResult.grand_total) > 0) {
                        const d = latestActiveLfResult;
                        const matName = d.material_name || materialSelect.find('option:selected').text().trim() || 'Large Format';
                        const sizeText = (Array.isArray(d.size_items) && d.size_items.length > 1)
                            ? d.size_items.map(s => `${formatLfDim(s.length)} × ${formatLfDim(s.width)} cm (${s.qty} pcs)`).join(', ')
                            : ($('#length').val() + ' × ' + $('#width').val() + ' cm');
                        const totalQty = (Array.isArray(d.size_items) && d.size_items.length > 0)
                            ? d.size_items.reduce((s, r) => s + (Number(r.qty) || 0), 0)
                            : (parseInt($('#qty').val(), 10) || 1);
                        return [{
                            title: @json($product['title'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) + ' (' + matName + ')',
                            specs: [matName, sizeText, d.lamination_name || ''].filter(Boolean).join(' · '),
                            qty: Math.max(1, totalQty),
                            unit: 'pcs',
                            subtotal: Number(d.grand_total) || 0
                        }];
                    }
                    return [];
                };

                latestEstimationMessage = orderLines.join('\n');
                setContinueOrderAvailable(true);
                setEstimationStatus(
                    'Estimasi diperbarui otomatis berdasarkan konfigurasi saat ini.',
                    false
                );
            }

            function updateEstimationPreview() {
                const sequence = ++estimationPreviewSequence;
                const result = getEstimationPreviewPayload();

                if (!result.payload) {
                    resetEstimationPreview(result.message);
                    if (appliedPromoCode) {
                        setPromoStatus(result.message + ' Kode promo akan dicek setelah spesifikasi lengkap.',
                            true);
                    }
                    return;
                }

                setEstimationStatus('Memperbarui estimasi...', false);

                estimationPreviewRequest = $.ajax({
                        url: estimationPreviewUrl,
                        method: 'POST',
                        data: result.payload,
                        dataType: 'json',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    })
                    .done(function(response) {
                        if (sequence !== estimationPreviewSequence) {
                            return;
                        }

                        if (!response.success || !response.data) {
                            if (appliedPromoCode) {
                                setPromoStatus(getErrorMessage(response, 'Gagal memeriksa kode promo.'), true);
                            }
                            resetEstimationPreview(
                                getErrorMessage(
                                    response,
                                    'Gagal menghitung estimasi.'
                                ),
                                true
                            );
                            return;
                        }

                        renderEstimationPreview(response.data);
                    })
                    .fail(function(xhr, status) {
                        if (
                            status === 'abort' ||
                            sequence !== estimationPreviewSequence
                        ) {
                            return;
                        }

                        if (xhr.responseJSON?.errors?.promo_code) {
                            setPromoStatus(xhr.responseJSON.errors.promo_code[0], true);
                        } else if (appliedPromoCode) {
                            setPromoStatus(getErrorMessage(xhr.responseJSON, 'Gagal memeriksa kode promo.'),
                                true);
                        }

                        resetEstimationPreview(
                            getErrorMessage(
                                xhr.responseJSON,
                                'Gagal menghitung estimasi.'
                            ),
                            true
                        );
                    });
            }

            function scheduleEstimationPreview() {
                estimationPreviewSequence++;
                window.clearTimeout(estimationPreviewTimer);
                resetEstimationPreview('Memperbarui estimasi...', false);
                estimationPreviewTimer = window.setTimeout(
                    updateEstimationPreview,
                    300
                );
            }


            /* =========================
               TOGGLE VENDOR
            ========================== */

            function toggleVendorField() {

                const locationName =
                    locationSelect
                    .find('option:selected')
                    .text()
                    .trim()
                    .toLowerCase();

                if (locationName === 'outsourcing') {

                    vendorField.show();

                } else {

                    vendorSelect
                        .val(null)
                        .trigger('change');

                    vendorField.hide();

                }

            }


            /* =========================
               DISPLAY FIELDS
            ========================== */

            function toggleDisplayFields() {

                const display =
                    isDisplayCategory();

                const fields = [
                    '#lengthField',
                    '#widthField',
                    '#materialSizeField',
                    '#lfUserAddSizeRowWrap'
                ];

                if (display) {
                    $('#lfUserSizeRowsContainer .lf-user-size-row:not(:first-child)').remove();
                    renumberLfUserSizeRows();
                }

                fields.forEach(function(selector) {

                    const field = $(selector);

                    if (!field.length) {
                        return;
                    }

                    if (display) {

                        field.hide();

                        field
                            .find('input, select')
                            .prop('required', false);

                        field
                            .find('input, select')
                            .val('');

                    } else {

                        field.show();

                        if (selector === '#lengthField' ||
                            selector === '#widthField' ||
                            selector === '#materialSizeField') {

                            field
                                .find('input, select')
                                .prop('required', true);

                        }

                    }

                });

            }


            /* =========================
               LOAD MATERIALS
            ========================== */

            function loadMaterials() {

                const locationId =
                    locationSelect.val();

                const categoryId =
                    categorySelect.val();

                const vendorId =
                    vendorSelect.val();

                if (!locationId || !categoryId) {

                    materialSelect
                        .empty()
                        .append('<option value="">Pilih material...</option>')
                        .trigger('change');

                    return;

                }


                const locationName =
                    locationSelect
                    .find('option:selected')
                    .text()
                    .trim()
                    .toLowerCase();

                const isOutsourcing =
                    locationName === 'outsourcing';


                if (isOutsourcing && !vendorId) {

                    materialSelect
                        .empty()
                        .append('<option value="">Pilih material...</option>')
                        .trigger('change');

                    return;

                }


                resetDisplayIdentity();


                materialSelect
                    .empty()
                    .append('<option value="">Memuat material...</option>')
                    .trigger('change');


                const params = {
                    location_id: locationId,
                    category_id: categoryId,
                    engine: engineName
                };

                if (isDisplayCategory()) {
                    params.display_product_id =
                        categorySelect.attr('data-display-product-id');
                }


                if (isOutsourcing) {
                    params.vendor_id = vendorId;
                }


                $.getJSON(materialsUrl, params)
                    .done(function(result) {

                        materialSelect
                            .empty()
                            .append('<option value="">Pilih material...</option>');


                        if (!result.success) {

                            showToast(
                                getErrorMessage(
                                    result,
                                    'Gagal memuat material.'
                                ),
                                'error'
                            );

                            materialSelect.trigger('change');

                            return;
                        }


                        result.data.forEach(function(material) {

                            const option =
                                $('<option>', {
                                    value: material.id,
                                    text: material.material_name
                                });


                            if (isDisplayCategory()) {

                                option.attr(
                                    'data-configuration-id',
                                    material.configuration_id || ''
                                );

                                option.attr(
                                    'data-display-product-id',
                                    material.display_product_id || ''
                                );

                                option.attr(
                                    'data-component-id',
                                    material.component_id || ''
                                );

                                option.attr(
                                    'data-component-type',
                                    material.component_type || ''
                                );

                            }


                            materialSelect.append(option);

                        });


                        materialSelect.trigger('change');

                    })
                    .fail(function() {

                        materialSelect
                            .empty()
                            .append('<option value="">Pilih material...</option>')
                            .trigger('change');

                        showToast(
                            'Gagal memuat material.',
                            'error'
                        );

                    });

            }


            /* =========================
               LOAD MATERIAL SIZES
            ========================== */

            function loadMaterialSizes() {

                const locationId =
                    locationSelect.val();

                const categoryId =
                    categorySelect.val();

                const materialId =
                    materialSelect.val();

                const vendorId =
                    vendorSelect.val();


                materialSizeSelect
                    .empty()
                    .append('<option value="">Pilih ukuran material...</option>')
                    .trigger('change');


                materialCustomWidthInput
                    .val('')
                    .hide()
                    .prop('disabled', true)
                    .prop('required', false);


                if (
                    !locationId ||
                    !categoryId ||
                    !materialId
                ) {
                    return;
                }


                const locationName =
                    locationSelect
                    .find('option:selected')
                    .text()
                    .trim()
                    .toLowerCase();

                const isOutsourcing =
                    locationName === 'outsourcing';


                if (isOutsourcing && !vendorId) {
                    return;
                }


                const params = {
                    location_id: locationId,
                    category_id: categoryId,
                    material_id: materialId,
                    engine: engineName
                };


                if (isOutsourcing) {
                    params.vendor_id = vendorId;
                }


                $.getJSON(materialSizesUrl, params)
                    .done(function(result) {

                        if (!result.success) {

                            showToast(
                                getErrorMessage(
                                    result,
                                    'Gagal memuat ukuran material.'
                                ),
                                'error'
                            );

                            return;
                        }


                        result.data.forEach(function(size) {

                            materialSizeSelect.append(`
                        <option value="${size.id}">
                            ${formatNumberResult(size.width)} cm
                        </option>
                    `);

                        });


                        materialSizeSelect.append(`
                    <option value="__custom__">
                        + Custom / Input Manual
                    </option>
                `);


                        materialSizeSelect.trigger('change');

                    })
                    .fail(function() {

                        showToast(
                            'Gagal memuat ukuran material.',
                            'error'
                        );

                    });

            }


            /* =========================
               LOAD LAMINATIONS
            ========================== */

            function loadLaminations() {

                const locationId =
                    locationSelect.val();

                const categoryId =
                    categorySelect.val();


                laminationSelect
                    .empty()
                    .append(`
                <option value="none">
                    Tanpa Laminasi
                </option>
            `);

                laminationSizeSelect
                    .empty()
                    .append(`
                <option value="">
                    Pilih ukuran laminasi...
                </option>
            `)
                    .trigger('change');


                laminationCustomWidthInput
                    .val('')
                    .hide()
                    .prop('disabled', true)
                    .prop('required', false);


                if (!locationId || !categoryId) {
                    return;
                }


                const params = {
                    location_id: locationId,
                    category_id: categoryId,
                    engine: engineName
                };


                $.getJSON(laminationsUrl, params)
                    .done(function(result) {

                        if (!result.success) {

                            showToast(
                                getErrorMessage(
                                    result,
                                    'Gagal memuat laminasi.'
                                ),
                                'error'
                            );

                            return;
                        }


                        result.data.forEach(function(lamination) {

                            laminationSelect.append(`
                        <option value="${lamination.id}">
                            ${lamination.name}
                        </option>
                    `);

                        });


                        laminationSelect
                            .val('none')
                            .trigger('change');

                    })
                    .fail(function() {

                        showToast(
                            'Gagal memuat laminasi.',
                            'error'
                        );

                    });

            }


            /* =========================
               LOAD LAMINATION SIZES
            ========================== */

            function loadLaminationSizes() {

                const locationId =
                    locationSelect.val();

                const categoryId =
                    categorySelect.val();

                const laminationId =
                    laminationSelect.val();


                laminationSizeSelect
                    .empty()
                    .append(`
                <option value="">
                    Pilih ukuran laminasi...
                </option>
            `)
                    .trigger('change');


                laminationCustomWidthInput
                    .val('')
                    .hide()
                    .prop('disabled', true)
                    .prop('required', false);


                if (
                    !locationId ||
                    !categoryId ||
                    !laminationId ||
                    laminationId === 'none'
                ) {
                    return;
                }


                const params = {
                    location_id: locationId,
                    category_id: categoryId,
                    lamination_id: laminationId,
                    engine: engineName
                };


                $.getJSON(laminationSizesUrl, params)
                    .done(function(result) {

                        if (!result.success) {

                            showToast(
                                getErrorMessage(
                                    result,
                                    'Gagal memuat ukuran laminasi.'
                                ),
                                'error'
                            );

                            return;
                        }


                        result.data.forEach(function(size) {

                            let label =
                                formatNumberResult(size.width) +
                                ' cm';


                            if (size.length !== null &&
                                size.length !== undefined &&
                                size.length !== '') {

                                label +=
                                    ' × ' +
                                    formatNumberResult(size.length) +
                                    ' cm';

                            }


                            laminationSizeSelect.append(`
                        <option value="${size.id}">
                            ${label}
                        </option>
                    `);

                        });


                        laminationSizeSelect.append(`
                    <option value="__custom__">
                        + Custom / Input Manual
                    </option>
                `);


                        laminationSizeSelect.trigger('change');

                    })
                    .fail(function() {

                        showToast(
                            'Gagal memuat ukuran laminasi.',
                            'error'
                        );

                    });

            }


            /* =========================
               NUMBER FORMAT
            ========================== */

            function formatNumberResult(value) {

                return new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 4
                }).format(value);

            }

            /* =========================================================
             * KOMPONEN TAMBAHAN
             * ========================================================= */

            const addAdditionalComponentButton =
                document.getElementById('addAdditionalComponentButton');

            const additionalComponentsContainer =
                document.getElementById('additionalComponentsContainer');

            let additionalComponentIndex = 0;

            function formatRupiahResult(value) {
                const number = Number(value) || 0;

                return 'Rp ' + new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 0
                }).format(number);
            }

            function calculateAdditionalComponentPrice(component) {
                const priceType = component.querySelector(
                    '.additional-component-price-type'
                ).value;

                const calculatedPriceInput = component.querySelector(
                    '.additional-component-calculated-price'
                );

                if (priceType !== 'hpp_margin') {
                    calculatedPriceInput.value = 'Rp 0';
                    return;
                }

                const hpp = Number(
                    String(
                        component.querySelector('.additional-component-hpp').value || ''
                    ).replace(/\./g, '')
                ) || 0;

                const margin = Number(
                    component.querySelector('.additional-component-margin').value
                ) || 0;

                if (hpp <= 0 || margin <= 0) {
                    calculatedPriceInput.value = 'Rp 0';
                    return;
                }

                const marginDecimal = margin / 100;
                const divisor = 1 - marginDecimal;

                if (divisor <= 0) {
                    calculatedPriceInput.value = 'Rp 0';
                    return;
                }

                const sellingPrice = hpp / divisor;

                calculatedPriceInput.value = formatRupiahResult(sellingPrice);
            }

            function updateAdditionalComponentNumbers() {
                const components = additionalComponentsContainer.querySelectorAll(
                    '.additional-component-item'
                );

                components.forEach((component, index) => {
                    const number = component.querySelector(
                        '.additional-component-number'
                    );

                    if (number) {
                        number.textContent = index + 1;
                    }
                });
            }

            function initializeAdditionalComponent(component) {
                const priceTypeSelect = component.querySelector(
                    '.additional-component-price-type'
                );

                const unitPriceWrapper = component.querySelector(
                    '.additional-component-unit-price-wrapper'
                );

                const hppMarginWrapper = component.querySelector(
                    '.additional-component-hpp-margin-wrapper'
                );

                const unitPriceInput = component.querySelector(
                    '.additional-component-unit-price'
                );

                const hppInput = component.querySelector(
                    '.additional-component-hpp'
                );

                const marginInput = component.querySelector(
                    '.additional-component-margin'
                );

                function formatCurrencyInput(input) {
                    const rawValue = input.value.replace(/\D/g, '');

                    input.value = rawValue ?
                        new Intl.NumberFormat('id-ID', {
                            maximumFractionDigits: 0
                        }).format(Number(rawValue)) :
                        '';
                }

                unitPriceInput.addEventListener('input', function() {
                    formatCurrencyInput(this);
                });

                hppInput.addEventListener('input', function() {
                    formatCurrencyInput(this);
                    calculateAdditionalComponentPrice(component);
                });

                marginInput.addEventListener('input', function() {
                    calculateAdditionalComponentPrice(component);
                });

                $(priceTypeSelect).on('change', function() {
                    if (this.value === 'hpp_margin') {
                        unitPriceWrapper.style.display = 'none';
                        hppMarginWrapper.style.display = 'block';

                        calculateAdditionalComponentPrice(component);
                    } else {
                        unitPriceWrapper.style.display = 'block';
                        hppMarginWrapper.style.display = 'none';

                        component.querySelector(
                            '.additional-component-calculated-price'
                        ).value = 'Rp 0';
                    }
                });

                setupEstimatorChoiceButtons(
                    $(component).find('.additional-component-price-type')
                );
                setupEstimatorChoiceButtons(
                    $(component).find('.additional-component-type')
                );

                component.querySelector(
                    '.btn-remove-additional-component'
                ).addEventListener('click', function() {
                    component.remove();

                    updateAdditionalComponentNumbers();
                });
            }

            function addAdditionalComponent() {
                const index = additionalComponentIndex++;

                const componentHtml = `
                    <div class="additional-component-item border border-zinc-200 dark:border-zinc-700 rounded-xl p-4 mb-4"
                        data-component-index="${index}">

                        <div class="flex items-center justify-between gap-3 mb-4">
                            <div class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">
                                Komponen Tambahan #
                                <span class="additional-component-number">${index + 1}</span>
                            </div>

                            <button type="button"
                                    class="btn-remove-additional-component"
                                    title="Hapus komponen">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Tipe
                                </label>

                                <select id="additional_component_type_${index}"
                                        name="additional_components[${index}][type]"
                                        class="additional-component-type w-full">
                                    <option value=""></option>
                                    <option value="Material">Material</option>
                                    <option value="Finishing">Finishing</option>
                                    <option value="Jasa Pemasangan">
                                        Jasa Pemasangan
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Komponen
                                </label>

                                <input type="text"
                                    id="additional_component_name_${index}"
                                    name="additional_components[${index}][name]"
                                    class="additional-component-name w-full bg-zinc-850 border border-zinc-700 text-white text-sm rounded-xl px-4 py-3 pr-12"
                                    placeholder="Contoh: Mata Ayam"
                                    autocomplete="off">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Qty
                                </label>

                                <input type="number"
                                    id="additional_component_qty_${index}"
                                    name="additional_components[${index}][qty]"
                                    class="additional-component-qty w-full bg-zinc-850 border border-zinc-700 text-white text-sm rounded-xl px-4 py-3 pr-12"
                                    min="1"
                                    step="1"
                                    value="1">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Tipe Harga
                                </label>

                                <select id="additional_component_price_type_${index}"
                                        name="additional_components[${index}][price_type]"
                                        class="additional-component-price-type w-full">
                                    <option value="unit_price">
                                        Harga Satuan (Rp)
                                    </option>
                                    <option value="hpp_margin">
                                        HPP + Margin %
                                    </option>
                                </select>
                            </div>

                        </div>

                        <div class="additional-component-unit-price-wrapper mt-4">
                            <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                Harga Satuan
                            </label>

                            <input type="text"
                                id="additional_component_unit_price_${index}"
                                name="additional_components[${index}][unit_price]"
                                class="additional-component-unit-price w-full bg-zinc-850 border border-zinc-700 text-white text-sm rounded-xl px-4 py-3"
                                inputmode="numeric"
                                placeholder="Contoh: 200000">

                            <small class="block text-xs text-zinc-400 mt-1.5">
                                Harga jual per unit komponen.
                            </small>
                        </div>

                        <div class="additional-component-hpp-margin-wrapper mt-4"
                            style="display:none;">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                <div>
                                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                        HPP / Unit
                                    </label>

                                    <input type="text"
                                        id="additional_component_hpp_${index}"
                                        name="additional_components[${index}][hpp]"
                                        class="additional-component-hpp w-full bg-zinc-850 border border-zinc-700 text-white text-sm rounded-xl px-4 py-3"
                                        inputmode="numeric"
                                        placeholder="Contoh: 100000">

                                    <small class="block text-xs text-zinc-400 mt-1.5">
                                        HPP per unit komponen.
                                    </small>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                        Margin
                                    </label>

                                    <div class="flex items-center gap-2">
                                        <input type="number"
                                            id="additional_component_margin_${index}"
                                            name="additional_components[${index}][margin]"
                                            class="additional-component-margin w-full bg-zinc-850 border border-zinc-700 text-white text-sm rounded-xl px-4 py-3"
                                            min="0"
                                            max="99.99"
                                            step="0.01"
                                            placeholder="Contoh: 50">

                                        <span class="text-sm text-zinc-500 dark:text-zinc-400">%</span>
                                    </div>

                                    <small class="block text-xs text-zinc-400 mt-1.5">
                                        Margin dihitung berdasarkan harga jual.
                                    </small>
                                </div>

                            </div>

                            <div class="mt-4">
                                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                                    Harga Jual / Unit
                                </label>

                                <input type="text"
                                    class="additional-component-calculated-price w-full bg-zinc-900 border border-zinc-700 text-zinc-300 text-sm rounded-xl px-4 py-3"
                                    value="Rp 0"
                                    readonly>

                                <small class="block text-xs text-zinc-400 mt-1.5">
                                    Otomatis dihitung dari HPP dan margin.
                                </small>
                            </div>

                        </div>
                    </div>
                `;

                additionalComponentsContainer.insertAdjacentHTML(
                    'beforeend',
                    componentHtml
                );

                const component =
                    additionalComponentsContainer.lastElementChild;

                initializeAdditionalComponent(component);

                updateAdditionalComponentNumbers();
            }

            if (
                addAdditionalComponentButton &&
                additionalComponentsContainer
            ) {
                addAdditionalComponentButton.addEventListener(
                    'click',
                    function() {
                        addAdditionalComponent();
                    }
                );

                // Komponen pertama langsung dibuat seperti Admin
                addAdditionalComponent();
            }

            /* =========================================================
             * DISKON
             * ========================================================= */

            promoCodeInput.on('input', function() {
                const start = this.selectionStart;
                const end = this.selectionEnd;
                this.value = this.value.toUpperCase();
                this.setSelectionRange(start, end);
                appliedPromoCode = '';
                $('#removePromoCode').prop('hidden', !this.value);
                setPromoStatus('Klik Terapkan untuk memeriksa kode promo.');
                scheduleEstimationPreview();
            });

            $('#applyPromoCode').on('click', function() {
                const code = promoCodeInput.val().trim().toUpperCase();
                if (!/^[A-Z0-9_-]{3,30}$/.test(code)) {
                    setPromoStatus(
                        'Masukkan kode promo 3–30 karakter: huruf, angka, - atau _, tanpa spasi.', true);
                    promoCodeInput.trigger('focus');
                    return;
                }

                promoCodeInput.val(code);
                appliedPromoCode = code;
                $('#removePromoCode').prop('hidden', false);
                setPromoStatus('Memeriksa kode promo...');
                scheduleEstimationPreview();
            });

            promoCodeInput.on('keydown', function(event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    $('#applyPromoCode').trigger('click');
                }
            });

            $('#removePromoCode').on('click', function() {
                promoCodeInput.val('');
                appliedPromoCode = '';
                $(this).prop('hidden', true);
                setPromoStatus('Kode promo dihapus.');
                scheduleEstimationPreview();
            });

            /* =========================
               EVENT
            ========================== */

            locationSelect.on('change', function() {

                toggleVendorField();

                loadMaterials();

                loadLaminations();

            });


            categorySelect.on('change', function() {

                resetDisplayIdentity();

                toggleDisplayFields();

                loadMaterials();

                loadLaminations();

            });


            vendorSelect.on('change', function() {

                loadMaterials();

            });

            continueOrderButton.addEventListener('click', function() {
                if (this.disabled || !latestEstimationMessage) {
                    return;
                }

                const formattedWaMsg = window.formatCatalogWaOrderText
                    ? window.formatCatalogWaOrderText(latestEstimationMessage)
                    : latestEstimationMessage;
                const whatsappUrl =
                    'https://wa.me/' + whatsappPhoneNumber +
                    '?text=' + encodeURIComponent(formattedWaMsg);

                window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
            });


            materialSelect.on('change', function() {

                if (isDisplayCategory()) {

                    const selectedOption =
                        this.options[this.selectedIndex];


                    displayConfigurationInput.val(
                        selectedOption?.dataset.configurationId || ''
                    );

                    displayProductInput.val(
                        selectedOption?.dataset.displayProductId || ''
                    );

                    displayComponentInput.val(
                        selectedOption?.dataset.componentId || ''
                    );

                    displayComponentTypeInput.val(
                        selectedOption?.dataset.componentType || ''
                    );


                    materialSizeSelect
                        .empty()
                        .append('<option value=""></option>')
                        .val(null)
                        .trigger('change');


                    return;

                }


                resetDisplayIdentity();

                loadMaterialSizes();

            });


            laminationSelect.on('change', function() {

                loadLaminationSizes();

            });


            materialSizeSelect.on('change', function() {

                const selectedValue =
                    this.value;


                if (
                    selectedValue &&
                    selectedValue !== '__custom__'
                ) {

                    materialPriceSizeInput.val(
                        selectedValue
                    );

                }


                toggleCustomWidth('material');

            });


            laminationSizeSelect.on('change', function() {

                const selectedValue =
                    this.value;


                if (
                    selectedValue &&
                    selectedValue !== '__custom__'
                ) {

                    laminationPriceSizeInput.val(
                        selectedValue
                    );

                }


                toggleCustomWidth('lamination');

            });

            $(document).on(
                'input change',
                '#location_id, #vendor_id, #price_type, #material_id, #length, #width, #qty, .lf-user-size-length, .lf-user-size-width, .lf-user-size-qty, #material_size_id, #lamination_id, #lamination_size_id, #material_custom_width, #lamination_custom_width, .additional-component-type, .additional-component-name, .additional-component-qty, .additional-component-price-type, .additional-component-unit-price, .additional-component-hpp, .additional-component-margin',
                scheduleEstimationPreview
            );


            /* =========================
               INITIALIZE
            ========================== */

            toggleVendorField();

            toggleDisplayFields();

            // Lokasi sudah terpilih otomatis (Purwakarta), jadi material & laminasi langsung dimuat
            if (locationSelect.val()) {
                loadMaterials();

                loadLaminations();
            }

        });
        @endif

        $(document).on('wheel', 'input[type="number"]', function() {
            this.blur();
        });

        function detailQuotationModal() {
            const initialSales = @json($salesUsers ?? []);
            const firstSales = Array.isArray(initialSales) && initialSales.length > 0 ? initialSales[0] : null;
            return {
                open: false,
                baseProduct: null,
                items: [],
                salesUsers: initialSales,
                customerId: '',
                customerCode: '',
                customerQuery: '',
                phone: '',
                userId: firstSales ? String(firstSales.id || '') : '',
                salesQuery: firstSales ? String(firstSales.name || '') : '',
                salesDropdownOpen: false,
                terms: '0',
                billTo: '',
                shipTo: '',
                notes: '',
                copiedAddr: false,
                custDropdownOpen: false,
                custLoading: false,
                custResults: [],
                custPage: 1,
                custHasMore: false,
                custTimer: null,
                sending: false,
                feedback: { type: '', message: '', code: '', waUrl: '' },
                copiedCode: false,

                get totalAmount() {
                    return (this.items || []).reduce((sum, it) => sum + (Number(it.subtotal) || 0), 0);
                },

                get filteredSales() {
                    const list = Array.isArray(this.salesUsers) ? this.salesUsers : [];
                    const q = (this.salesQuery || '').trim().toLowerCase();
                    if (!q) return list;
                    const sel = list.find(s => String(s.id) === String(this.userId));
                    if (sel && String(sel.name || '').trim().toLowerCase() === q) return list;
                    return list.filter(s => String(s.name || '').toLowerCase().includes(q));
                },

                get registerWaUrl() {
                    const typed = (this.customerQuery || '').trim();
                    const msg = typed
                        ? `Halo Admin Cipta Grafika PWK, saya ingin mendaftarkan nama pelanggan "${typed}" agar dapat mengajukan Penawaran Resmi melalui Katalog Web.`
                        : 'Halo Admin Cipta Grafika PWK, saya ingin mendaftarkan nama pelanggan baru agar dapat mengajukan Penawaran Resmi melalui Katalog Web.';
                    return 'https://wa.me/6285212821022?text=' + encodeURIComponent(msg);
                },

                formatRp(val) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Math.round(Number(val) || 0));
                },

                openModal(product) {
                    this.baseProduct = product || {};
                    let snaps = [];
                    if (typeof window.__getCatalogBasketSnapshot === 'function') {
                        try { snaps = window.__getCatalogBasketSnapshot() || []; } catch (e) { snaps = []; }
                    }
                    if (!Array.isArray(snaps) || snaps.length === 0) {
                        const grandEl = document.getElementById('estimateGrandTotal');
                        const parsedTotal = grandEl ? (parseInt((grandEl.textContent || '').replace(/[^\d]/g, ''), 10) || 0) : 0;
                        const qtyEl = document.getElementById('qty');
                        const qtyVal = qtyEl ? (parseInt(qtyEl.value, 10) || 1) : 1;
                        snaps = [{
                            title: this.baseProduct.title || 'Produk Cetak',
                            specs: this.baseProduct.category || 'Konfigurasi produk cetak',
                            qty: Math.max(1, qtyVal),
                            unit: 'pcs',
                            subtotal: parsedTotal
                        }];
                    }
                    this.items = snaps.map(s => ({
                        title: s.title || this.baseProduct.title || 'Produk Cetak',
                        specs: s.specs || '',
                        category: this.baseProduct.category || '',
                        qty: Math.max(1, Number(s.qty) || 1),
                        unit: s.unit || 'pcs',
                        subtotal: Number(s.subtotal) || 0
                    }));
                    this.feedback = { type: '', message: '', code: '' };
                    this.open = true;
                },

                closeModal() {
                    this.open = false;
                    this.custDropdownOpen = false;
                    this.salesDropdownOpen = false;
                },

                openCustomerDropdown() {
                    this.custDropdownOpen = true;
                    if (this.custResults.length === 0 && !this.custLoading) {
                        this.fetchCustomers(1, false);
                    }
                },

                onCustomerInput() {
                    this.customerId = '';
                    this.customerCode = '';
                    this.custDropdownOpen = true;
                    clearTimeout(this.custTimer);
                    this.custTimer = setTimeout(() => this.fetchCustomers(1, false), 300);
                },

                async fetchCustomers(page = 1, append = false) {
                    this.custLoading = true;
                    try {
                        const params = new URLSearchParams({
                            page: String(page),
                            limit: '25',
                            keyword: (this.customerQuery || '').trim()
                        });
                        const res = await fetch(`{{ route('user_baskets_cetakia_customers') }}?${params.toString()}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        const json = await res.json();
                        const rows = Array.isArray(json.results) ? json.results : (Array.isArray(json.data) ? json.data : []);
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

                selectCustomer(cust) {
                    this.customerId = String(cust.id || '');
                    this.customerCode = String(cust.customer_code || '');
                    this.customerQuery = String(cust.name || '');
                    if (cust.phone) this.phone = String(cust.phone);
                    const fallbackAddr = String(cust.bill_to || '').trim() || this.customerQuery;
                    this.billTo = fallbackAddr;
                    this.shipTo = String(cust.ship_to || '').trim() || fallbackAddr;
                    this.custDropdownOpen = false;
                },

                clearCustomerSelection() {
                    this.customerId = '';
                    this.customerCode = '';
                    this.customerQuery = '';
                    this.billTo = '';
                    this.shipTo = '';
                    this.fetchCustomers(1, false);
                },

                onSalesInput() {
                    this.userId = '';
                    this.salesDropdownOpen = true;
                },

                selectSales(sales) {
                    this.userId = String(sales.id || '');
                    this.salesQuery = String(sales.name || '');
                    this.salesDropdownOpen = false;
                },

                clearSalesSelection() {
                    this.userId = '';
                    this.salesQuery = '';
                    this.salesDropdownOpen = true;
                },

                copyBillToShip() {
                    this.shipTo = this.billTo || '';
                    this.copiedAddr = true;
                    setTimeout(() => { this.copiedAddr = false; }, 1600);
                },

                copyCode() {
                    if (!this.feedback?.code) return;
                    navigator.clipboard?.writeText(this.feedback.code);
                    this.copiedCode = true;
                    setTimeout(() => { this.copiedCode = false; }, 1600);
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

                async submitQuotation() {
                    if (this.sending) return;
                    if (!this.items || this.items.length === 0) {
                        this.feedback = { type: 'error', message: 'Belum ada item produk yang dihitung.', code: '' };
                        return;
                    }
                    if (!this.customerId) {
                        this.feedback = { type: 'error', message: 'Pilih nama pelanggan yang terdaftar terlebih dahulu. Jika belum terdaftar, silakan hubungi WhatsApp Admin Cipta Grafika PWK.', code: '' };
                        return;
                    }
                    if (!this.userId) {
                        this.feedback = { type: 'error', message: 'Pilih Sales / PIC Penanggung Jawab terlebih dahulu.', code: '' };
                        return;
                    }
                    const bill = (this.billTo || '').trim();
                    const ship = (this.shipTo || '').trim();
                    if (!bill || !ship) {
                        this.feedback = { type: 'error', message: 'Alamat Penagihan dan Pengiriman wajib diisi.', code: '' };
                        return;
                    }
                    if (this.items.some(it => (Number(it.subtotal) || 0) <= 0)) {
                        this.feedback = { type: 'error', message: 'Pastikan estimasi harga produk sudah terhitung sebelum mengajukan penawaran resmi.', code: '' };
                        return;
                    }

                    this.sending = true;
                    this.feedback = { type: '', message: '', code: '' };

                    const fmt = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
                    const today = new Date();
                    const exp = new Date(today.getTime() + 30 * 24 * 60 * 60 * 1000);
                    const selSales = (this.salesUsers || []).find(s => String(s.id) === String(this.userId));
                    const salesName = selSales ? String(selSales.name || '') : (this.salesQuery || '').trim();

                    const mappedItems = this.items.map(it => {
                        const rawName = String(it.title || 'Produk Cetak');
                        const specsStr = String(it.specs || rawName);
                        const lowerCtx = (rawName + ' ' + specsStr + ' ' + (it.category || '')).toLowerCase();
                        let itemName = rawName;
                        if (lowerCtx.includes('kalender') || lowerCtx.includes('calendar')) {
                            itemName = (lowerCtx.includes('kalender meja') || lowerCtx.includes('desk calendar'))
                                ? 'Desk Calendar'
                                : 'Wall Calendar';
                        }
                        const qtyVal = Math.max(0.01, Number(it.qty) || 1);
                        const amountVal = Math.round((Number(it.subtotal) || 0) * 100) / 100;
                        const priceVal = Math.round((amountVal / qtyVal) * 100) / 100;
                        return {
                            type: 'product',
                            item: itemName,
                            material_name: specsStr.split('·')[0]?.trim() || rawName,
                            category: String(it.category || ''),
                            description: specsStr,
                            unit: String(it.unit || 'pcs'),
                            qty: qtyVal,
                            price: priceVal,
                            amount: amountVal,
                            technical_details: it
                        };
                    });

                    const subTotal = Math.round(mappedItems.reduce((sum, x) => sum + (Number(x.amount) || 0), 0) * 100) / 100;
                    const noteText = (this.notes || '').trim() ? `Katalog Web Publik — ${this.notes.trim()}` : 'Katalog Web Publik';
                    const payload = {
                        customer_id: this.customerId,
                        customer_name: (this.customerQuery || '').trim() || 'Pelanggan',
                        customer_phone: (this.phone || '').trim() || null,
                        user_id: this.userId,
                        sales_name: salesName,
                        quotation_date: fmt(today),
                        quotation_expired: fmt(exp),
                        bill_to: bill,
                        ship_to: ship,
                        terms: parseInt(this.terms || '0', 10) || 0,
                        notes: noteText,
                        estimation_type: 'multi_product',
                        price_type: 'general',
                        sub_total: subTotal,
                        discount_enabled: false,
                        tax_enabled: false,
                        grand_total: subTotal,
                        items: mappedItems
                    };

                    try {
                        let token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());
                        const sendReq = (tok) => fetch(`{{ route('user_baskets_cetakia_quotation_store') }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': tok
                            },
                            body: JSON.stringify(payload)
                        });
                        let res = await sendReq(token);
                        if (res.status === 419) {
                            const tokRes = await fetch(`{{ route('user_baskets_csrf_token') }}`, { headers: { 'Accept': 'application/json' } });
                            const tokJson = await tokRes.json().catch(() => ({}));
                            if (tokJson?.token) res = await sendReq(tokJson.token);
                        }
                        const data = await res.json().catch(() => ({}));
                        if (res.ok && data.success) {
                            const qCode = data?.data?.quotation_code || data?.data?.quotation?.quotation_code || data?.estimation_code || 'Berhasil';
                            const qData = data?.data?.quotation || data?.data || {};
                            const waUrl = this.buildQuotationWaUrl({
                                code: qCode,
                                customerName: (this.customerQuery || '').trim() || 'Pelanggan',
                                salesName,
                                items: mappedItems,
                                subTotal: Number(qData.sub_total ?? subTotal) || subTotal,
                                discountAmount: Number(qData.discount_amount ?? 0) || 0,
                                taxAmount: Number(qData.tax_amount ?? 0) || 0,
                                grandTotal: Number(qData.grand_total ?? subTotal) || subTotal,
                                notes: (this.notes || '').trim()
                            });
                            this.feedback = { type: 'success', message: 'Penawaran resmi berhasil dibuat.', code: qCode, waUrl };
                        } else {
                            this.feedback = { type: 'error', message: data?.message || 'Gagal mengirim penawaran resmi. Periksa kembali data Anda.', code: '', waUrl: '' };
                        }
                    } catch (e) {
                        this.feedback = { type: 'error', message: 'Terjadi gangguan koneksi saat mengirim penawaran resmi.', code: '', waUrl: '' };
                    } finally {
                        this.sending = false;
                    }
                }
            };
        }
    </script>

    {{-- MOBILE STICKY BOTTOM SUMMARY BAR (P2 · POIN 06) --}}
    <style>
        @media (max-width: 1023px) {
            body.cg-mobile-bar-visible #catalogChatWidget {
                bottom: 5.75rem !important;
                transition: bottom 0.22s ease;
            }
        }
    </style>

    <div id="cgMobileEstimatorBar"
        class="lg:hidden fixed bottom-3 inset-x-3 z-[65] rounded-2xl px-3.5 py-2.5 bg-white/95 dark:bg-[#0b162c]/95 backdrop-blur-lg border border-zinc-200/90 dark:border-[#2e4c84] shadow-[0_12px_32px_rgba(11,22,44,0.18)] dark:shadow-[0_14px_34px_rgba(0,0,0,0.5)] transition-all duration-200 translate-y-full opacity-0 pointer-events-none">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-accent/15 border border-accent/35 text-accent flex items-center justify-center shrink-0">
                    <i class="bi bi-calculator-fill text-sm" aria-hidden="true"></i>
                </div>
                <div class="min-w-0">
                    <p class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-zinc-500 dark:text-slate-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                        <span class="truncate">Estimasi Harga</span>
                    </p>
                    <p id="cgMobileStickyPrice" class="text-[15px] sm:text-lg font-extrabold text-zinc-900 dark:text-white truncate leading-tight">
                        Rp 0
                    </p>
                </div>
            </div>
            <button type="button" id="cgMobileStickyCta"
                class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#0b162c] hover:bg-[#16294d] dark:bg-accent dark:hover:brightness-110 text-white text-xs font-bold shadow-md shadow-zinc-900/15 dark:shadow-accent/25 active:scale-[0.97] transition cursor-pointer">
                <i class="bi bi-bag-check-fill text-accent dark:text-white text-xs" aria-hidden="true"></i>
                <span>Lanjut Pesan</span>
                <i class="bi bi-chevron-down text-[11px]" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <script>
        (function() {
            const bar = document.getElementById('cgMobileEstimatorBar');
            const priceOut = document.getElementById('cgMobileStickyPrice');
            const ctaBtn = document.getElementById('cgMobileStickyCta');
            if (!bar || !priceOut || !ctaBtn) return;

            const PRICE_SELECTOR = '#estimateGrandTotal, [id$="EstimateGrandTotal"], [id$="TotalPrice"]';
            let activePriceEl = null;
            let observer = null;
            let intersectionObserver = null;
            let summaryVisibleInViewport = false;

            function findVisiblePriceEl() {
                const candidates = document.querySelectorAll(PRICE_SELECTOR);
                for (const el of candidates) {
                    if (el.offsetParent !== null) {
                        return el;
                    }
                }
                return null;
            }

            function updateBarVisibility() {
                const isMobile = window.innerWidth < 1024;
                const shouldShow = isMobile && !!activePriceEl && !summaryVisibleInViewport;
                if (shouldShow) {
                    bar.classList.remove('translate-y-full', 'opacity-0', 'pointer-events-none');
                    document.body.classList.add('cg-mobile-bar-visible');
                } else {
                    bar.classList.add('translate-y-full', 'opacity-0', 'pointer-events-none');
                    document.body.classList.remove('cg-mobile-bar-visible');
                }
            }

            function syncPriceText() {
                if (!activePriceEl) {
                    activePriceEl = findVisiblePriceEl();
                    if (activePriceEl) bindObservers(activePriceEl);
                }
                if (activePriceEl) {
                    const txt = (activePriceEl.textContent || '').trim();
                    priceOut.textContent = txt || 'Rp 0';
                }
                updateBarVisibility();
            }

            function bindObservers(el) {
                if (observer) observer.disconnect();
                if (intersectionObserver) intersectionObserver.disconnect();

                observer = new MutationObserver(() => {
                    const txt = (el.textContent || '').trim();
                    priceOut.textContent = txt || 'Rp 0';
                });
                observer.observe(el, { childList: true, characterData: true, subtree: true });

                if ('IntersectionObserver' in window) {
                    intersectionObserver = new IntersectionObserver((entries) => {
                        summaryVisibleInViewport = entries.some(e => e.isIntersecting);
                        updateBarVisibility();
                    }, { threshold: 0.15 });
                    intersectionObserver.observe(el);
                }
            }

            ctaBtn.addEventListener('click', function() {
                const target = activePriceEl || findVisiblePriceEl();
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });

            window.addEventListener('resize', updateBarVisibility, { passive: true });
            document.addEventListener('click', () => setTimeout(syncPriceText, 60), { passive: true });
            document.addEventListener('input', () => setTimeout(syncPriceText, 60), { passive: true });
            document.addEventListener('change', () => setTimeout(syncPriceText, 60), { passive: true });

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => setTimeout(syncPriceText, 120));
            } else {
                setTimeout(syncPriceText, 120);
            }
        })();
    </script>
@endsection
