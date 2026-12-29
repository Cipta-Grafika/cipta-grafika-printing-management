<!DOCTYPE html>
<html lang="en" x-data="app()" :class="{ 'dark': dark }" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Layanan percetakan dan estimasi harga dari Cipta Grafika.')">
    <meta name="author" content="Cipta Grafika">
    <meta property="og:title" content="@yield('meta_title', 'Cipta Grafika')">
    <meta property="og:description" content="@yield('meta_description', 'Layanan percetakan dan estimasi harga dari Cipta Grafika.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('meta_url', url()->current())">
    @hasSection('meta_image')
        <meta property="og:image" content="@yield('meta_image')">
    @endif
    <meta name="twitter:card" content="@hasSection('meta_image')
summary_large_image
@else
summary
@endif">
    <meta name="twitter:title" content="@yield('meta_title', 'Cipta Grafika')">
    <meta name="twitter:description" content="@yield('meta_description', 'Layanan percetakan dan estimasi harga dari Cipta Grafika.')">
    @hasSection('meta_image')
        <meta name="twitter:image" content="@yield('meta_image')">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&display=swap" rel="stylesheet">
    <title>@yield('meta_title', 'Cipta Grafika')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=PT+Sans:ital,wght@0,400;0,700;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('vendor/select2/select2.min.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        display: ['PT Sans', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif']
                    },
                    colors: {
                        accent: '#c2a857',
                        'accent-light': '#FF8F5C'
                    }
                }
            }
        }
    </script>

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box
        }

        html,
        body {
            font-family: 'DM Sans', sans-serif
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'PT Sans', sans-serif
        }

        body {
            transition: background-color .3s, color .3s
        }

        /* noise overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            opacity: .35;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 200'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.05'/%3E%3C/svg%3E")
        }

        /* scrollbar */
        * {
            scrollbar-width: thin;
            scrollbar-color: #c2a857 transparent;
        }

        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #c2a857;
            border-radius: 99px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #b09545;
        }

        /* reveal on scroll */
        .reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity .6s cubic-bezier(.4, 0, .2, 1), transform .6s cubic-bezier(.4, 0, .2, 1)
        }

        .reveal.in {
            opacity: 1;
            transform: none
        }

        .d1 {
            transition-delay: .08s
        }

        .d2 {
            transition-delay: .16s
        }

        .d3 {
            transition-delay: .24s
        }

        .d4 {
            transition-delay: .32s
        }

        /* nav underline animation */
        .nl {
            position: relative
        }

        .nl::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1.5px;
            background: currentColor;
            transition: width .22s cubic-bezier(.4, 0, .2, 1)
        }

        .nl:hover::after,
        .nl.on::after {
            width: 100%
        }

        .nl.on {
            font-weight: 500
        }

        /* shimmer button */
        .shimmer {
            position: relative;
            overflow: hidden
        }

        .shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: rgba(255, 255, 255, .18);
            transform: skewX(-20deg);
            transition: left .4s cubic-bezier(.4, 0, .2, 1)
        }

        .shimmer:hover::after {
            left: 160%
        }

        /* skeleton shimmer */
        @@keyframes skeletonWave {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .skeleton-wave {
            position: relative;
            overflow: hidden;
        }

        .skeleton-wave::after {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            transform: translateX(-100%);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            animation: skeletonWave 1.6s infinite;
            content: '';
        }

        .dark .skeleton-wave::after {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.09), transparent);
        }

        /* Prevent default HTML img alt-text / broken-icon flash while lazy-loading */
        img.catalog-lazy-img {
            color: transparent;
        }

        /* Isolate card layout/style work so scrolling large product grids stays smooth */
        .project-card {
            contain: layout style;
        }

        /* photo frames */
        .pf {
            overflow: hidden;
            background: #d4d4d8
        }

        .pf img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block
        }

        /* card hover */
        .card-h {
            transition: transform .28s cubic-bezier(.4, 0, .2, 1), border-color .18s
        }

        .card-h:hover {
            transform: translateY(-4px)
        }

        /* skill tag */
        .stag {
            transition: border-color .18s
        }

        [x-cloak] {
            display: none !important
        }

        /* .text-zinc-900 {
            color: #16294d !important;
        } */

        html:not(.dark) .text-zinc-900 {
            color: #16294d !important;
        }

        html:not(.dark) .bg-zinc-900 {
            background: #16294d !important;
        }

        html:not(.dark) .bg-zinc-800 {
            background: #182d53 !important;
        }

        .bg-zinc-800 {
            background: #274780 !important
        }

        html:not(.dark) input,
        html:not(.dark) textarea {
            border-color: #253f70 !important;
        }

        .border-zinc-700 {
            border-color: #2e4c84 !important;
        }

        .dark input::placeholder,
        .dark textarea::placeholder {
            color: #a1a1aa !important
        }

        .dark\:bg-zinc-900\/40:is(.dark *) {
            background: rgb(24 24 27 / 0.2) !important;
        }

        .dark\:border-zinc-700:is(.dark *) {
            border-color: #284376 !important;
        }

        html:not(.dark) input:focus,
        html:not(.dark) textarea:focus {
            border-color: #426098 !important;
        }

        .border-zinc-700:focus {
            border-color: #c2a857 !important;
        }

        .dark\:bg-zinc-700:is(.dark *) {
            background: #192f56 !important;
        }

        .dark\:bg-zinc-900:is(.dark *) {
            background: #192f56 !important;
            border-color: #1f3763 !important;
        }

        .dark\:border-zinc-800:is(.dark *):hover,
        .dark\:border-zinc-700:is(.dark *):hover {
            background: rgb(25, 47, 86) !important;
        }

        .dark\:bg-zinc-800:is(.dark *) {
            background: #234174 !important;
            border-color: #324e85 !important;
        }

        .dark\:bg-zinc-700:is(.dark *) {
            background: #27487f !important;
        }

        .dark\:border-zinc-800:is(.dark *) {
            border: .1px solid rgba(35, 60, 107, .2) !important;
        }

        .bg-accent {
            background-color: #c2a857 !important;
            transition: background-color 0.3s ease;
        }

        .bg-accent:hover {
            background-color: #9f873f !important;
        }

        .dark .bg-accent-2:hover {
            background: #1a3058 !important;
        }

        .bg-accent-2:hover {
            background: rgba(243, 243, 243, 0.3) !important
        }

        .bg-accent-2 {
            border: 1px solid #38558a !important;
            color: #16294d !important;
        }

        .dark .bg-accent-2 {
            color: #fff !important;
        }

        .dark\:bg-zinc-950:is(.dark *),
        .dark\:bg-zinc-950:is(.dark *) {
            background: #16294d !important;
        }

        .dark .bg-zinc-850,
        .dark .dark\:bg-zinc-850,
        .dark\:bg-zinc-850:is(.dark *) {
            background: #16294d !important;
            color-scheme: dark !important;
        }

        .dark\:border-zinc-900:is(.dark *) {
            border-top: 1px solid rgba(119, 143, 189, .2) !important;
        }

        .dark\:border-zinc-900:is(.dark *) {
            border-color: rgba(119, 143, 189, .2) !important;
        }

        .dark header.dark\:bg-zinc-950\/90 {
            background-color: rgba(15, 23, 42, 0.3) !important;
        }

        .bg-zinc-850 {
            background: transparent !important;
        }

        html:not(.dark) .bg-zinc-850 {
            color: #16294d !important;
        }

        /* Dark mode */

        /* SweetAlert Dark Mode & Theme */
        .dark .swal2-popup {
            background-color: #16294d !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
        }

        .dark .swal2-title {
            color: #ffffff !important;
        }

        .dark .swal2-html-container {
            color: #cbd5e1 !important;
        }

        .swal2-confirm {
            background-color: #c2a857 !important;
            color: #ffffff !important;
        }

        .swal2-confirm:hover {
            background-color: #9f873f !important;
        }

        html.dark select option {
            background-color: #27487f !important;
            color: #fff !important;
        }

        /* Light mode */
        html:not(.dark) select option {
            background-color: #fff !important;
            color: #16294d !important;
        }

        /* =========================
            THUMBNAIL HORIZONTAL SCROLL
        ========================== */

        .thumbnail-scroll {
            scrollbar-width: thin;

            /* Firefox */
            scrollbar-color: #d4a72c transparent;
        }


        /* =========================
            CHROME / EDGE / SAFARI
        ========================== */

        .thumbnail-scroll::-webkit-scrollbar {
            height: 5px;
        }


        /* TRACK */
        .thumbnail-scroll::-webkit-scrollbar-track {
            background: transparent;
            border-radius: 999px;
        }


        /* THUMB */
        .thumbnail-scroll::-webkit-scrollbar-thumb {
            background: #d4a72c;
            border-radius: 999px;
        }


        /* HOVER */
        .thumbnail-scroll::-webkit-scrollbar-thumb:hover {
            background: #c29720;
        }


        /* =========================
            HILANGKAN BUTTON PANAH
        ========================== */

        .thumbnail-scroll::-webkit-scrollbar-button {
            display: none;
            width: 0;
            height: 0;
        }


        .thumbnail-scroll::-webkit-scrollbar-button:start:decrement,
        .thumbnail-scroll::-webkit-scrollbar-button:end:increment {
            display: none;
        }


        /* Pastikan dark mode tetap orange */

        .dark .thumbnail-scroll {
            scrollbar-color: #d4a72c transparent;
        }


        .dark .thumbnail-scroll::-webkit-scrollbar-thumb {
            background: #d4a72c;
        }


        .dark .thumbnail-scroll::-webkit-scrollbar-thumb:hover {
            background: #c29720;
        }


        /* =========================
            MOBILE
        ========================== */

        @media (max-width: 640px) {

            .thumbnail-scroll::-webkit-scrollbar {
                height: 4px;
            }

        }

        .share-option {
            display: flex;
            align-items: center;
            gap: 0.875rem;

            width: 100%;

            padding: 0.75rem 1rem;

            border: 1px solid #e4e4e7;
            border-radius: 0.875rem;

            background: #ffffff;

            color: #27272a;

            font-size: 0.875rem;
            font-weight: 600;

            text-align: left;

            cursor: pointer;

            transition:
                background-color 0.2s ease,
                border-color 0.2s ease,
                transform 0.2s ease;
        }


        .share-option:hover {
            background: #fafafa;
            border-color: #d4d4d8;
            transform: translateY(-1px);
        }


        .dark .share-option {
            background: rgba(255, 255, 255, 0.03);

            border-color: rgba(255, 255, 255, 0.10);

            color: #ffffff;
        }


        .dark .share-option:hover {
            background: rgba(255, 255, 255, 0.07);

            border-color: rgba(255, 255, 255, 0.20);
        }


        /* =========================
            THUMBNAIL SCROLLBAR
        ========================== */

        .thumbnail-scroll {
            scrollbar-width: thin;
        }


        .thumbnail-scroll::-webkit-scrollbar {
            height: 3px;
        }


        .thumbnail-scroll::-webkit-scrollbar-track {
            background: transparent;
        }


        .thumbnail-scroll::-webkit-scrollbar-thumb {
            background: rgba(161, 161, 170, 0.45);
            border-radius: 999px;
        }


        .dark .thumbnail-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.20);
        }

        .bi-cart {
            color: #16294d;
        }

        .dark .bi-cart {
            color: #e5e7eb;
        }

        .bi-cart-plus {
            color: #c2a857 !important;
        }

        .pb-2 {
            padding-bottom: 1rem !important;
        }

        .thumbnail-scroll {
            scrollbar-color: #d4a72c !important;
        }

        .cart-button {
            border: 1px solid #c2a857 !important;
            color: #c2a857 !important;
        }

        .cart-button:hover {
            background: #fcfaf5;
        }

        :root {
            --est-gold: #c2a857;
            --est-gold-dark: #9f873f;
            --est-border: #253f70;
            --est-border-soft: rgba(37, 63, 112, .18);
            --est-field-bg: #ffffff;
            --est-field-text: #16294d;
            --est-muted: #6b7a99;
            --est-label: #44557a;
            --est-chevron: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2316294d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        }

        html.dark {
            --est-border: #2e4c84;
            --est-border-soft: rgba(119, 143, 189, .22);
            --est-field-bg: #16294d;
            --est-field-text: #ffffff;
            --est-muted: #9fb0d0;
            --est-label: #b6c3de;
            --est-chevron: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23b6c3de' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        }


        /* ---------------------------------------------------------
        JUDUL ESTIMATOR
        --------------------------------------------------------- */

        .estimator>div:first-child>p:first-child {
            font-family: 'PT Sans', sans-serif;
            font-size: 1.375rem;
            font-weight: 700;
        }

        .estimator>div:first-child>p+p {
            margin-top: .25rem;
            font-size: .8125rem;
            letter-spacing: normal;
        }


        /* ---------------------------------------------------------
        JUDUL BAGIAN
        --------------------------------------------------------- */

        .estimator h4 {
            display: flex;
            align-items: center;
            gap: .625rem;
            font-size: .6875rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .estimator h4::before {
            content: '';
            width: .1875rem;
            height: 1rem;
            border-radius: 9999px;
            background: var(--est-gold);
        }


        /* ---------------------------------------------------------
        LABEL (termasuk label di komponen tambahan yang dibuat JS)
        --------------------------------------------------------- */

        .estimator label.block {
            margin-bottom: .5rem;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .01em;
            color: var(--est-label);
        }

        .estimator label .text-red-500 {
            color: var(--est-gold-dark);
        }

        html.dark .estimator label .text-red-500 {
            color: var(--est-gold);
        }


        /* ---------------------------------------------------------
        FIELD: SELECT + INPUT (SATU TINGGI: 46px)
        --------------------------------------------------------- */

        .estimator select,
        .estimator input[type="number"],
        .estimator input[type="text"] {
            width: 100%;
            height: 2.875rem;
            padding: 0 1rem !important;
            border: 1px solid var(--est-border) !important;
            border-radius: .75rem !important;
            background-color: var(--est-field-bg) !important;
            color: var(--est-field-text) !important;
            font-size: .875rem;
            line-height: 1.25rem;
            transition: border-color .18s ease, box-shadow .18s ease, opacity .18s ease;
        }

        .estimator input[type="number"] {
            appearance: textfield;
            -moz-appearance: textfield;
        }

        .estimator input[type="number"]::-webkit-inner-spin-button,
        .estimator input[type="number"]::-webkit-outer-spin-button {
            margin: 0;
            -webkit-appearance: none;
        }

        html.dark .estimator select,
        html.dark .estimator input[type="number"],
        html.dark .estimator input[type="text"] {
            color-scheme: dark;
        }

        .estimator select:focus,
        .estimator input[type="number"]:focus,
        .estimator input[type="text"]:focus {
            outline: none;
            border-color: var(--est-gold) !important;
            box-shadow: 0 0 0 3px rgba(194, 168, 87, .22);
        }

        .estimator select:disabled,
        .estimator input[type="number"]:disabled,
        .estimator input[type="text"]:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .estimator input[readonly] {
            background-color: rgba(194, 168, 87, .10) !important;
            border-color: rgba(194, 168, 87, .35) !important;
            font-weight: 700;
            cursor: default;
        }

        .estimator input::placeholder {
            color: var(--est-muted) !important;
            opacity: .85;
        }

        /* hilangkan latar kuning/putih bawaan autofill browser */
        .estimator input:-webkit-autofill,
        .estimator input:-webkit-autofill:hover,
        .estimator input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--est-field-text);
            caret-color: var(--est-field-text);
            box-shadow: 0 0 0 1000px var(--est-field-bg) inset !important;
        }

        /* ruang untuk satuan di kanan (cm, %, Rp) */
        .estimator input.pr-12 {
            padding-right: 3rem !important;
        }

        .estimator #discount_value {
            padding-right: 3.5rem !important;
        }

        .estimator .relative>span.absolute,
        .estimator #discountSuffix {
            font-size: .75rem;
            font-weight: 600;
            color: var(--est-muted);
            pointer-events: none;
        }

        /* input custom lebar bahan / laminasi yang dibuat JS */
        .estimator input.form-control {
            margin-top: .5rem;
        }


        /* ---------------------------------------------------------
        SELECT NATIVE: PANAH KUSTOM
        --------------------------------------------------------- */

        .estimator select {
            appearance: none;
            -webkit-appearance: none;
            padding-right: 2.5rem !important;
            background-image: var(--est-chevron) !important;
            background-repeat: no-repeat !important;
            background-position: right 1rem center !important;
            background-size: 1rem !important;
        }


        /* ---------------------------------------------------------
        SELECT2: KOTAK PILIHAN (tinggi sama dengan field lain)
        --------------------------------------------------------- */

        .estimator .select2-container {
            width: 100% !important;
        }

        .estimator .select2-container--default .select2-selection--single {
            display: flex !important;
            align-items: center !important;
            height: 2.875rem !important;
            border: 1px solid var(--est-border) !important;
            border-radius: .75rem !important;
            background-color: var(--est-field-bg) !important;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .estimator .select2-container--default .select2-selection--single .select2-selection__rendered {
            flex: 1;
            padding: 0 2.5rem 0 1rem !important;
            font-size: .875rem;
            line-height: 1.25rem !important;
            color: var(--est-field-text) !important;
        }

        .estimator .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: var(--est-muted) !important;
        }

        /* panah: gambar chevron yang sama dengan select native */
        .estimator .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 0 !important;
            right: 0 !important;
            width: 2.5rem !important;
            height: 100% !important;
            background-image: var(--est-chevron);
            background-repeat: no-repeat;
            background-position: center;
            background-size: 1rem;
        }

        .estimator .select2-container--default .select2-selection--single .select2-selection__arrow b {
            display: none !important;
        }

        .estimator .select2-container--default.select2-container--focus .select2-selection--single,
        .estimator .select2-container--default.select2-container--open .select2-selection--single {
            border-color: var(--est-gold) !important;
            box-shadow: 0 0 0 3px rgba(194, 168, 87, .22);
        }


        /* ---------------------------------------------------------
            SELECT2: DROPDOWN
            Ditempel ke <body>, jadi tidak diberi awalan .estimator.
            --------------------------------------------------------- */

        .select2-dropdown {
            overflow: hidden;
            border: 1px solid var(--est-border) !important;
            border-radius: .75rem !important;
            background-color: var(--est-field-bg) !important;
            color: var(--est-field-text);
            box-shadow: 0 18px 40px -20px rgba(22, 41, 77, .55);
        }

        .select2-container--default .select2-search--dropdown {
            padding: .5rem;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            height: 2.25rem;
            padding: 0 .75rem;
            border: 1px solid var(--est-border) !important;
            border-radius: .5rem;
            background-color: var(--est-field-bg) !important;
            color: var(--est-field-text) !important;
            outline: none;
        }

        .select2-container--default .select2-results__option {
            padding: .625rem 1rem;
            font-size: .875rem;
            background-color: transparent !important;
            color: var(--est-field-text) !important;
        }

        .select2-container--default .select2-results__option[aria-selected=true],
        .select2-container--default .select2-results__option--selected {
            background-color: rgba(194, 168, 87, .12) !important;
            font-weight: 600;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected],
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: rgba(194, 168, 87, .26) !important;
            color: var(--est-field-text) !important;
        }


        /* ---------------------------------------------------------
            RADIO DISKON
        --------------------------------------------------------- */

        .estimator .discount-option-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: .875rem;
            min-height: 3.75rem;
            padding: .5rem .875rem;
            border: 1px solid var(--est-border-soft);
            border-radius: .875rem;
            background: var(--est-field-bg);
            color: var(--est-muted);
            cursor: pointer;
            transition: border-color .18s ease, background-color .18s ease, color .18s ease;
        }

        .estimator .discount-option-card:hover {
            border-color: rgba(194, 168, 87, .65);
        }

        .estimator .discount-option-card:has(input[type="radio"]:checked) {
            border-color: var(--est-gold);
            background-color: rgba(194, 168, 87, .10);
            color: var(--est-gold-dark);
        }

        html.dark .estimator .discount-option-card:has(input[type="radio"]:checked) {
            color: var(--est-gold);
        }

        .estimator .discount-option-card:focus-within {
            border-color: var(--est-gold);
        }

        .estimator .discount-option-card input[type="radio"] {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .estimator .discount-option-icon {
            display: inline-flex;
            flex: 0 0 2.5rem;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: .625rem;
            background: var(--est-border-soft);
            color: var(--est-muted);
            font-size: 1.125rem;
            transition: background-color .18s ease, color .18s ease;
        }

        .estimator .discount-option-card:has(input[type="radio"]:checked) .discount-option-icon {
            background: var(--est-gold);
            color: #fff;
        }

        .estimator .discount-option-title {
            color: var(--est-field-text);
            font-size: .875rem;
        }

        .estimator .discount-option-card:has(input[type="radio"]:checked) .discount-option-title {
            color: inherit;
        }

        .estimator #discountValueField {
            animation: estimatorDiscountIn .18s ease;
        }

        @keyframes estimatorDiscountIn {
            from {
                opacity: 0;
                transform: translateY(-4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /* ---------------------------------------------------------
        KOMPONEN TAMBAHAN
        (markup dari JS memakai class gray-*, ditimpa di sini)
        --------------------------------------------------------- */

        .estimator #addAdditionalComponentButton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 2rem;
            padding: .375rem .875rem;
            border: 1px dashed var(--est-gold);
            border-radius: 9999px;
            font-size: .75rem;
            font-weight: 600;
            color: var(--est-gold-dark);
            transition: background-color .18s ease;
        }

        html.dark .estimator #addAdditionalComponentButton {
            color: var(--est-gold);
        }

        .estimator #addAdditionalComponentButton:hover {
            background-color: rgba(194, 168, 87, .12);
            text-decoration: none;
        }

        .estimator .additional-component-item {
            position: relative;
            padding: 1.25rem !important;
            border: 1px solid var(--est-border-soft) !important;
            border-radius: 1rem !important;
            background: var(--est-field-bg) !important;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .estimator .additional-component-item:hover {
            border-color: rgba(194, 168, 87, .35) !important;
            box-shadow: 0 10px 30px -24px rgba(22, 41, 77, .6);
        }

        .estimator .additional-component-item .text-gray-800 {
            color: var(--est-field-text);
        }

        .estimator .additional-component-item small {
            display: block;
            margin-top: .375rem;
            font-size: .6875rem;
            line-height: 1.1rem;
            color: var(--est-muted);
        }

        .estimator .btn-remove-additional-component {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border-radius: .625rem;
            color: var(--est-muted);
            transition: background-color .18s ease;
        }

        .estimator .btn-remove-additional-component:hover {
            background-color: var(--est-border-soft);
            color: var(--est-field-text);
        }


        /* ---------------------------------------------------------
        HARGA MATERIAL
        --------------------------------------------------------- */

        .estimator #materialPrice {
            display: inline-flex;
            align-items: center;
            min-height: 2.5rem;
            padding: .5rem .875rem;
            border: 1px solid rgba(194, 168, 87, .25);
            border-radius: .75rem;
            background-color: rgba(194, 168, 87, .08);
            color: var(--est-field-text);
        }


        /* ---------------------------------------------------------
        PANEL ESTIMASI HARGA
        --------------------------------------------------------- */

        .estimator .estimator-summary {
            border: 1px solid var(--est-border-soft) !important;
            border-radius: 1.25rem !important;
            background:
                linear-gradient(180deg, rgba(194, 168, 87, .10), rgba(194, 168, 87, 0) 42%),
                var(--est-field-bg) !important;
            box-shadow: 0 18px 40px -26px rgba(22, 41, 77, .45);
        }

        .estimator .estimator-summary .text-2xl {
            color: var(--est-gold-dark) !important;
            letter-spacing: -.01em;
        }

        html.dark .estimator .estimator-summary .text-2xl {
            color: var(--est-gold) !important;
        }

        /* tombol keranjang: hilangkan kilat putih saat hover di mode gelap */
        html.dark .estimator .cart-button:hover {
            background: rgba(194, 168, 87, .12) !important;
        }

        @media (min-width: 1024px) {

            .estimator .estimator-summary {
                position: sticky;
                top: 6.5rem;
            }
        }


        /* ---------------------------------------------------------
        MOBILE
        --------------------------------------------------------- */

        @media (max-width: 640px) {

            .estimator .additional-component-item {
                padding: 1rem !important;
            }

            .estimator #addAdditionalComponentButton {
                padding: .375rem .625rem;
                font-size: .6875rem;
            }

            .estimator .discount-option-card {
                width: 100%;
            }
        }

        .nav-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border: 1px solid rgba(161, 161, 170, .25);
            border-radius: 14px;
            background: rgba(255, 255, 255, .8);
            color: #52525b;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
            transition: background-color .2s, border-color .2s, color .2s, box-shadow .2s, transform .2s;
        }

        .dark .nav-action {
            background: rgba(255, 255, 255, .06);
            border-color: rgba(255, 255, 255, .16);
            color: #e2e8f0;
        }

        .nav-action:hover,
        .nav-action:focus-visible {
            background: rgba(194, 168, 87, .12);
            border-color: #c2a857;
            color: #9f873f;
            box-shadow: 0 4px 12px rgba(194, 168, 87, .15);
        }

        .dark .nav-action:hover,
        .dark .nav-action:focus-visible {
            color: #e3cc85;
        }

        .nav-action:focus-visible {
            outline: 2px solid #c2a857;
            outline-offset: 3px;
        }

        .nav-action:active {
            transform: scale(.95);
        }

        @media (prefers-reduced-motion: reduce) {
            .nav-action {
                transition: none;
            }

            .nav-action:active {
                transform: none;
            }
        }
    </style>
</head>

<body class="bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased">

    <!-- ═══ NAV ═══ -->
    <header class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
        :class="sc ? 'bg-white/90 dark:bg-zinc-950/90 backdrop-blur-md shadow-sm shadow-black/5' : ''">
        <nav class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between" aria-label="Main navigation">
            @if (request()->routeIs('user_home'))
                <a href="#hero"
                    class="relative z-10 inline-flex shrink-0 items-center justify-center h-8 sm:h-10 w-auto"
                    aria-label="Cipta Grafika"
                    x-data="{ logoLoaded: false }"
                    x-init="
                        const checkLogo = () => {
                            if ($refs.logoImg && $refs.logoImg.complete && $refs.logoImg.naturalWidth > 0) {
                                logoLoaded = true;
                            }
                        };
                        $nextTick(checkLogo);
                        setTimeout(checkLogo, 120);
                        $watch('dark', () => {
                            logoLoaded = false;
                            setTimeout(checkLogo, 60);
                        });
                    ">
                    <span x-show="!logoLoaded"
                        class="absolute inset-0 rounded-lg bg-zinc-200/80 dark:bg-white/10 skeleton-wave pointer-events-none"></span>
                    <img x-ref="logoImg"
                        :src="dark
                            ? '{{ asset('images/logo-cipta-dark.png') }}'
                            : '{{ asset('images/logo-cipta-light.png') }}'"
                        style="height: 30px; width: 115px;"
                        decoding="async"
                        x-on:load="if ($el.naturalWidth > 0) logoLoaded = true"
                        x-on:error="logoLoaded = true"
                        alt="Cipta Grafika"
                        class="h-auto w-[40px] sm:w-[55px] opacity-0 transition-all duration-500 ease-out"
                        :class="logoLoaded ? '!opacity-100 scale-100' : 'opacity-0 scale-95 pointer-events-none'">
                </a>

                <ul class="hidden md:flex items-center gap-8 text-sm" role="list">
                    <li><a href="#products"
                            class="nl text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors"
                            :class="s === 'products' ? 'on !text-zinc-900 dark:!text-white' : ''">Produk</a></li>
                    <li><a href="#blog"
                            class="nl text-zinc-500 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors"
                            :class="s === 'blog' ? 'on !text-zinc-900 dark:!text-white' : ''">Pertanyaan Umum</a>
                    </li>
                </ul>

                <div class="flex items-center gap-3">
                    <!-- CART -->
                    <a href="{{ route('user_baskets') }}" class="nav-action relative" aria-label="Keranjang"
                        title="Keranjang">
                        <span x-show="baskets.length > 0" x-text="baskets.length"
                            class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-accent text-white text-[10px] font-bold flex items-center justify-center leading-none shadow-sm"
                            style="display: none;"></span>

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l2.4 12h11.2l2-8H6M9 19h.01M17 19h.01" />
                            <circle cx="9" cy="19" r="1.5" />
                            <circle cx="17" cy="19" r="1.5" />
                        </svg>

                    </a>

                    <!-- dark toggle -->
                    <button type="button" @click="dark=!dark" class="nav-action"
                        :title="dark ? 'Aktifkan tema terang' : 'Aktifkan tema gelap'"
                        :aria-label="dark ? 'Light mode' : 'Dark mode'">
                        <svg x-show="!dark" class="w-4 h-4 dark:hidden" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                        </svg>
                        <svg x-show="dark" x-cloak style="display: none;" class="w-4 h-4 hidden dark:block" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                        </svg>
                    </button>
                    <!-- hire me -->
                    <a href="https://wa.me/6285212821022" target="_blank"
                        class="hidden md:inline-flex items-center gap-2 shimmer bg-accent text-white text-sm font-medium px-5 py-2 rounded-full hover:bg-accent-light transition-colors">
                        <i class="bi bi-whatsapp"></i> Chat Admin
                    </a>
                    <!-- hamburger -->
                    <button @click="mm=!mm"
                        class="nav-action md:hidden"
                        :aria-expanded="mm" aria-label="Toggle menu">
                        <svg x-show="!mm" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mm" x-cloak style="display: none;" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @else
                <a href="{{ route('user_home') }}"
                    class="relative z-10 inline-flex shrink-0 items-center justify-center h-8 sm:h-10 w-auto"
                    aria-label="Cipta Grafika"
                    x-data="{ logoLoaded: false }"
                    x-init="
                        const checkLogo = () => {
                            if ($refs.logoImg && $refs.logoImg.complete && $refs.logoImg.naturalWidth > 0) {
                                logoLoaded = true;
                            }
                        };
                        $nextTick(checkLogo);
                        setTimeout(checkLogo, 120);
                        $watch('dark', () => {
                            logoLoaded = false;
                            setTimeout(checkLogo, 60);
                        });
                    ">
                    <span x-show="!logoLoaded"
                        class="absolute inset-0 rounded-lg bg-zinc-200/80 dark:bg-white/10 skeleton-wave pointer-events-none"></span>
                    <img x-ref="logoImg"
                        :src="dark
                            ? '{{ asset('images/logo-cipta-dark.png') }}'
                            : '{{ asset('images/logo-cipta-light.png') }}'"
                        style="height: 30px; width: 115px;"
                        decoding="async"
                        x-on:load="if ($el.naturalWidth > 0) logoLoaded = true"
                        x-on:error="logoLoaded = true"
                        alt="Cipta Grafika"
                        class="h-auto w-[40px] sm:w-[55px] opacity-0 transition-all duration-500 ease-out"
                        :class="logoLoaded ? '!opacity-100 scale-100' : 'opacity-0 scale-95 pointer-events-none'">
                </a>

                <ul class="hidden md:flex items-center gap-8 text-sm font-medium" role="list">
                    <li><a href="{{ route('user_products') }}" class="nav-link text-accent font-medium">Produk</a>
                    </li>
                    <li><a href="{{ route('user_home') }}#blog"
                            class="nav-link text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors">Pertanyaan
                            Umum</a></li>
                </ul>
                <div class="flex items-center gap-3">
                    <!-- CART -->
                    <a href="{{ route('user_baskets') }}" class="nav-action relative" aria-label="Keranjang"
                        title="Keranjang">
                        <span x-show="baskets.length > 0" x-text="baskets.length"
                            class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-accent text-white text-[10px] font-bold flex items-center justify-center leading-none shadow-sm"
                            style="display: none;"></span>

                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l2.4 12h11.2l2-8H6M9 19h.01M17 19h.01" />
                            <circle cx="9" cy="19" r="1.5" />
                            <circle cx="17" cy="19" r="1.5" />
                        </svg>

                    </a>

                    <button type="button" @click="dark=!dark" class="nav-action"
                        :title="dark ? 'Aktifkan tema terang' : 'Aktifkan tema gelap'"
                        :aria-label="dark ? 'Light mode' : 'Dark mode'">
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
                    <a href="https://wa.me/6285212821022" target="_blank"
                        class="hidden md:inline-flex items-center gap-2 btn-primary bg-accent text-white text-sm font-medium px-5 py-2 rounded-full hover:bg-accent-light transition-colors"><i
                            class="bi bi-whatsapp"></i> Chat Admin</a>
                    <button @click="mm=!mm"
                        class="nav-action md:hidden"
                        aria-label="Toggle menu">

                        <svg x-show="!mm" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                        <svg x-show="mm" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
        </nav>

        @if (request()->routeIs('user_home'))
            <!-- mobile menu -->
            <div x-show="mm" x-cloak x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                class="md:hidden bg-white dark:bg-zinc-950 border-t border-zinc-100 dark:border-zinc-900">
                <ul class="flex flex-col px-6 py-5 gap-4 text-sm font-medium" role="list">
                    <li><a href="#products" @click="mm=false"
                            class="block text-zinc-700 dark:text-zinc-300 hover:text-accent transition-colors">Produk</a>
                    </li>
                    <li><a href="#blog" @click="mm=false"
                            class="block text-zinc-700 dark:text-zinc-300 hover:text-accent transition-colors">Pertanyaan
                            Umum</a></li>
                    <li class="pt-2 border-t border-zinc-100 dark:border-zinc-900">
                        <a href="https://wa.me/6285212821022" target="_blank" @click="mm=false"
                            class="inline-flex shimmer bg-accent text-white font-medium text-sm px-5 py-2.5 rounded-full"><i
                                class="bi bi-whatsapp" style="margin-right: 10px;"></i> Chat Admin</a>
                    </li>
                </ul>
            </div>
        @else
            <!-- mobile menu -->
            <div x-show="mm" x-cloak x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                class="md:hidden bg-white dark:bg-zinc-950 border-t border-zinc-100 dark:border-zinc-900">
                <ul class="flex flex-col px-6 py-5 gap-4 text-sm font-medium" role="list">
                    <li><a href="{{ route('user_home') }}#products" @click="mm=false"
                            class="block text-zinc-700 dark:text-zinc-300 hover:text-accent transition-colors">Produk</a>
                    </li>
                    <li><a href="{{ route('user_home') }}#blog" @click="mm=false"
                            class="block text-zinc-700 dark:text-zinc-300 hover:text-accent transition-colors">Pertanyaan
                            Umum</a></li>
                    <li class="pt-2 border-t border-zinc-100 dark:border-zinc-900">
                        <a href="https://wa.me/6285212821022" target="_blank" @click="mm=false"
                            class="inline-flex shimmer bg-accent text-white font-medium text-sm px-5 py-2.5 rounded-full"><i
                                class="bi bi-whatsapp" style="margin-right: 10px;"></i> Chat Admin</a>
                    </li>
                </ul>
            </div>
        @endif
    </header>

    <main>

        @yield('contents')

    </main>

    <footer class="border-t border-zinc-100 dark:border-zinc-900">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            {{-- <p class="text-sm text-zinc-400">© <span id="yr"></span> Cipta Grafika. All rights reserved. <br>
                Developed by <span class="font-bold">Agus
                    Faisal</span></p> --}}

            <p class="text-sm text-zinc-400">
                © <span id="yr"></span> Cipta Grafika. All rights reserved.
            </p>
        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('vendor/select2/select2.min.js') }}"></script>
    <script>
        window.formatCatalogWaOrderText = function(rawText) {
            const text = String(rawText || '').replace(/\r\n/g, '\n').trim();
            if (!text) return '';

            const lines = text.split('\n');
            const out = [];
            let prevBlank = false;

            for (let i = 0; i < lines.length; i++) {
                let line = lines[i].replace(/\s+$/g, '');
                const trimmed = line.trim();

                if (!trimmed) {
                    if (!prevBlank && out.length > 0) {
                        out.push('');
                        prevBlank = true;
                    }
                    continue;
                }
                prevBlank = false;

                // Clean greeting line
                if (/^halo\s+(admin\s+)?cipta\s+grafika/i.test(trimmed)) {
                    const splitGreeting = trimmed.match(/^(Halo(?:\s+Admin)?\s+Cipta\s+Grafika)[,:\s]+(.+)$/i);
                    if (splitGreeting) {
                        out.push('Halo Admin Cipta Grafika,');
                        out.push(splitGreeting[2].trim().replace(/^saya\s+/i, 'Saya '));
                    } else {
                        out.push(trimmed);
                    }
                    continue;
                }

                // Section header like "Rincian Pesanan:" or "Detail Pesanan:"
                if (/^(Rincian Pesanan|Detail Pesanan|Daftar Item Pesanan|Ringkasan Biaya)\s*:?$/i.test(trimmed)) {
                    const cleanHeader = trimmed.replace(/:$/, '').trim();
                    out.push(`*${cleanHeader}*`);
                    continue;
                }

                // Numbered item header like "1. ..." or "*1. ...*" or "#1 · ..."
                if (/^(\*?\d+\.\s+|\*?#\d+\s+)/.test(trimmed)) {
                    const cleanNum = trimmed.replace(/^\*|\*$/g, '').trim();
                    out.push(`*${cleanNum}*`);
                    continue;
                }

                // Normalize bullet prefixes (- , * , • )
                let body = trimmed.replace(/^(?:[•\-*]\s+)/, '').trim();

                // Highlight Total Estimasi / Total Harga
                if (/^total\s*(estimasi|harga|penawaran)?\s*:/i.test(body)) {
                    const cleanTotal = body.replace(/\*/g, '').trim();
                    out.push(`• *${cleanTotal}*`);
                    continue;
                }

                // Standard "Label: Value" detail lines
                if (/^[A-Za-z0-9\/\s().&+-]{2,36}:\s+.+/.test(body) && !/^https?:/i.test(body)) {
                    out.push(`• ${body}`);
                    continue;
                }

                // If originally bulleted, keep uniform bullet
                if (/^[•\-*]\s+/.test(trimmed)) {
                    out.push(`• ${body}`);
                    continue;
                }

                out.push(trimmed);
            }

            return out.join('\n').replace(/\n{3,}/g, '\n\n').trim();
        };

        function app() {
            return {
                dark: false,
                mm: false,
                sc: false,
                s: 'hero',
                baskets: [],
                basketGuestName: '',
                basketGuestNotes: '',
                editingBasketUid: new URLSearchParams(window.location.search).get('edit_basket') || '',

                editBasketItemUrl(product) {
                    const base = String(product?.url || '{{ route('user_products') }}');
                    const uid = encodeURIComponent(String(product?.uid || product?.id || ''));
                    if (!uid) return base;
                    return base + (base.includes('?') ? '&' : '?') + 'edit_basket=' + uid;
                },

                captureCatalogFormSnapshot() {
                    const snapshot = {};
                    const root = document.getElementById('estimatorSection') || document.querySelector('main') || document.body;
                    if (!root) return snapshot;
                    const fields = root.querySelectorAll('input[id], select[id], textarea[id]');
                    fields.forEach(el => {
                        const id = el.id;
                        if (!id || id.startsWith('swal') || el.closest('[data-quotation-modal]')) return;
                        if (el.type === 'checkbox' || el.type === 'radio') {
                            snapshot[id] = { type: el.type, checked: !!el.checked, value: el.value };
                        } else {
                            snapshot[id] = { type: el.tagName.toLowerCase(), value: el.value };
                        }
                    });
                    return snapshot;
                },

                restoreEditingBasketItem() {
                    if (!this.editingBasketUid) return;
                    const target = (this.baskets || []).find(it => String(it.uid || it.id) === String(this.editingBasketUid));
                    if (!target || !target.formState || typeof target.formState !== 'object') return;
                    const state = target.formState;
                    const syncEl = (id, triggerChange = true) => {
                        const el = document.getElementById(id);
                        const entry = state[id];
                        if (!el || !entry) return true;
                        if (entry.type === 'checkbox' || entry.type === 'radio') {
                            if (el.checked !== !!entry.checked) {
                                el.checked = !!entry.checked;
                                if (triggerChange) el.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                            return true;
                        }
                        const val = entry.value ?? '';
                        if (el.tagName === 'SELECT') {
                            if (!val) return true;
                            const hasOpt = Array.from(el.options).some(o => String(o.value) === String(val));
                            if (!hasOpt) return false;
                            if (String(el.value) !== String(val)) {
                                el.value = val;
                                if (triggerChange) {
                                    if (window.jQuery) {
                                        window.jQuery(el).val(val).trigger('change');
                                    } else {
                                        el.dispatchEvent(new Event('change', { bubbles: true }));
                                    }
                                }
                            }
                            return true;
                        }
                        if (String(el.value) !== String(val)) {
                            el.value = val;
                            if (triggerChange) {
                                if (window.jQuery) {
                                    window.jQuery(el).val(val).trigger('input').trigger('change');
                                } else {
                                    el.dispatchEvent(new Event('input', { bubbles: true }));
                                    el.dispatchEvent(new Event('change', { bubbles: true }));
                                }
                            }
                        }
                        return true;
                    };

                    const applyNonAsync = () => {
                        Object.keys(state).forEach(id => {
                            if (id === 'material_id' || id === 'material_size_id' || id === 'lamination_id' || id === 'lamination_size_id') return;
                            syncEl(id, true);
                        });
                    };

                    let attempts = 0;
                    const timer = setInterval(() => {
                        attempts++;
                        if (!window.jQuery) {
                            if (attempts >= 25) clearInterval(timer);
                            return;
                        }
                        applyNonAsync();
                        const mOk = syncEl('material_id', true);
                        const msOk = mOk ? syncEl('material_size_id', true) : false;
                        const lOk = syncEl('lamination_id', true);
                        const lsOk = lOk ? syncEl('lamination_size_id', true) : false;
                        if ((mOk && msOk && lOk && lsOk) || attempts >= 25) {
                            clearInterval(timer);
                        }
                    }, 250);
                },

                formatBasketRp(val) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', {
                        maximumFractionDigits: 0
                    }).format(Math.round(Number(val) || 0));
                },

                get basketGrandTotal() {
                    return (this.baskets || []).reduce((sum, item) => sum + (Number(item.subtotal) || 0), 0);
                },

                get basketWhatsappUrl() {
                    const list = this.baskets || [];
                    if (list.length === 0) return 'https://wa.me/6285212821022';
                    const blocks = list.map((it, idx) => {
                        const qtyStr = `${it.qty || 1} ${it.unit || 'pcs'}`;
                        const subStr = (Number(it.subtotal) || 0) > 0 ? this.formatBasketRp(it.subtotal) : 'Konfirmasi Admin';
                        return [
                            `*${idx + 1}. ${it.title || 'Produk Cetak'}*`,
                            it.specs ? `   Spesifikasi: ${it.specs}` : null,
                            `   Jumlah: ${qtyStr}`,
                            `   Subtotal: ${subStr}`
                        ].filter(Boolean).join('\n');
                    }).join('\n\n');

                    const lines = [
                        'Halo Cipta Grafika, saya ingin memesan beberapa produk berikut dari Katalog Web:',
                        this.basketGuestName.trim() ? `Pemesan: *${this.basketGuestName.trim()}*` : null,
                        '',
                        `Total Item: ${list.length} item`,
                        '',
                        'Rincian Pesanan:',
                        blocks,
                        '',
                        this.basketGrandTotal > 0 ? `Total Estimasi Keseluruhan: *${this.formatBasketRp(this.basketGrandTotal)}*` : null,
                        this.basketGuestNotes.trim() ? `Catatan: ${this.basketGuestNotes.trim()}` : null,
                        '',
                        'Mohon info proses selanjutnya. Terima kasih!'
                    ].filter(v => v !== null);

                    return 'https://wa.me/6285212821022?text=' + encodeURIComponent(lines.join('\n'));
                },

                loadBaskets() {
                    const savedBaskets = localStorage.getItem('baskets');
                    if (savedBaskets) {
                        try {
                            this.baskets = JSON.parse(savedBaskets);
                            const savedItemCount = this.baskets.length;
                            this.baskets = this.baskets.filter(item => !(
                                item.id === 4 &&
                                item.title === 'Kartu Nama' &&
                                item.category === 'Kartu Nama' &&
                                item.printType === 'a3' &&
                                item.printTypeLabel === 'Digital Print A3+'
                            ));

                            if (this.baskets.length !== savedItemCount) {
                                this.saveBaskets();
                            }
                        } catch (error) {
                            console.error('Gagal membaca basket:', error);
                            this.baskets = [];
                        }
                    } else {
                        this.baskets = [];
                    }
                },

                saveBaskets() {
                    localStorage.setItem('baskets', JSON.stringify(this.baskets));
                    window.dispatchEvent(new CustomEvent('basket-updated'));
                },

                isInBasket(productId) {
                    return false;
                },

                addToBasket(product) {
                    let snapshots = [];
                    if (typeof window.__getCatalogBasketSnapshot === 'function') {
                        try {
                            snapshots = window.__getCatalogBasketSnapshot() || [];
                        } catch (e) {
                            snapshots = [];
                        }
                    }

                    if (!Array.isArray(snapshots) || snapshots.length === 0) {
                        const grandEl = document.getElementById('estimateGrandTotal');
                        const parsedTotal = grandEl ? (parseInt((grandEl.textContent || '').replace(/[^\d]/g, ''), 10) || 0) : 0;
                        const qtyEl = document.getElementById('qty');
                        const qtyVal = qtyEl ? (parseInt(qtyEl.value, 10) || 1) : 1;
                        snapshots = [{
                            title: product.title || 'Produk Cetak',
                            specs: product.category || 'Konfigurasi produk cetak',
                            qty: Math.max(1, qtyVal),
                            unit: 'pcs',
                            subtotal: parsedTotal
                        }];
                    }

                    const formState = this.captureCatalogFormSnapshot();
                    const editIndex = this.editingBasketUid
                        ? this.baskets.findIndex(item => String(item.uid || item.id) === String(this.editingBasketUid))
                        : -1;

                    if (editIndex !== -1 && snapshots.length > 0) {
                        const firstSnap = snapshots[0];
                        this.baskets[editIndex] = {
                            ...this.baskets[editIndex],
                            ...product,
                            uid: this.baskets[editIndex].uid || this.editingBasketUid,
                            title: firstSnap.title || product.title || 'Produk Cetak',
                            specs: firstSnap.specs || '',
                            qty: Math.max(1, Number(firstSnap.qty) || 1),
                            unit: firstSnap.unit || 'pcs',
                            subtotal: Number(firstSnap.subtotal) || 0,
                            formState: formState,
                            quantity: 1
                        };
                        if (snapshots.length > 1) {
                            snapshots.slice(1).forEach((snap, idx) => {
                                this.baskets.splice(editIndex + 1 + idx, 0, {
                                    ...product,
                                    uid: 'bk-' + Date.now() + '-' + idx + '-' + Math.random().toString(36).slice(2, 6),
                                    title: snap.title || product.title || 'Produk Cetak',
                                    specs: snap.specs || '',
                                    qty: Math.max(1, Number(snap.qty) || 1),
                                    unit: snap.unit || 'pcs',
                                    subtotal: Number(snap.subtotal) || 0,
                                    formState: formState,
                                    quantity: 1
                                });
                            });
                        }
                        this.saveBaskets();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Perubahan Disimpan!',
                                text: `Konfigurasi "${product.title || 'Produk'}" di keranjang berhasil diperbarui.`,
                                showCancelButton: true,
                                confirmButtonText: '<i class="bi bi-cart-check mr-1.5"></i> Kembali ke Keranjang',
                                cancelButtonText: 'Tetap di Halaman Ini',
                                confirmButtonColor: '#c2a857',
                                cancelButtonColor: '#64748b',
                                reverseButtons: true,
                                customClass: {
                                    popup: 'rounded-2xl',
                                    confirmButton: 'rounded-xl font-medium px-4 py-2.5',
                                    cancelButton: 'rounded-xl font-medium px-4 py-2.5'
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('user_baskets') }}";
                                }
                            });
                        }
                        return;
                    }

                    snapshots.forEach((snap, idx) => {
                        this.baskets.push({
                            ...product,
                            uid: 'bk-' + Date.now() + '-' + idx + '-' + Math.random().toString(36).slice(2, 6),
                            title: snap.title || product.title || 'Produk Cetak',
                            specs: snap.specs || '',
                            qty: Math.max(1, Number(snap.qty) || 1),
                            unit: snap.unit || 'pcs',
                            subtotal: Number(snap.subtotal) || 0,
                            formState: formState,
                            quantity: 1
                        });
                    });

                    this.saveBaskets();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil Masuk Keranjang!',
                            text: `${snapshots.length} konfigurasi "${product.title || 'Produk'}" ditambahkan (Total ${this.baskets.length} item di keranjang).`,
                            showCancelButton: true,
                            confirmButtonText: '<i class="bi bi-cart-check mr-1.5"></i> Lihat Keranjang',
                            cancelButtonText: 'Tambah Varian / Lanjut',
                            confirmButtonColor: '#c2a857',
                            cancelButtonColor: '#64748b',
                            reverseButtons: true,
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton: 'rounded-xl font-medium px-4 py-2.5',
                                cancelButton: 'rounded-xl font-medium px-4 py-2.5'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('user_baskets') }}";
                            }
                        });
                    }
                },

                removeFromBasket(targetId) {
                    const removedItem = this.baskets.find(item => (item.uid || item.id) === targetId);
                    this.baskets = this.baskets.filter(item => (item.uid || item.id) !== targetId);
                    this.saveBaskets();

                    if (typeof Swal !== 'undefined') {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2500,
                            timerProgressBar: true
                        });
                        Toast.fire({
                            icon: 'info',
                            title: `"${removedItem ? removedItem.title : 'Produk'}" telah dihapus dari keranjang.`
                        });
                    }
                },

                clearBaskets() {
                    this.baskets = [];
                    this.saveBaskets();
                },

                init() {
                    // load baskets
                    this.loadBaskets();
                    this.restoreEditingBasketItem();
                    window.addEventListener('storage', () => this.loadBaskets());
                    window.addEventListener('basket-updated', () => this.loadBaskets());

                    // Keep CSRF token fresh on long-running public catalog tabs
                    const syncCatalogCsrf = async () => {
                        try {
                            const r = await fetch("{{ route('pos_csrf_token') }}", {
                                credentials: 'same-origin',
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            if (!r.ok) return;
                            const j = await r.json();
                            if (j && j.token) {
                                const meta = document.querySelector('meta[name="csrf-token"]');
                                if (meta) meta.setAttribute('content', j.token);
                                if (typeof window.$ !== 'undefined' && window.$.ajaxSetup) {
                                    window.$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': j.token } });
                                }
                            }
                        } catch (e) {}
                    };
                    setInterval(syncCatalogCsrf, 30 * 60 * 1000);
                    document.addEventListener('visibilitychange', () => {
                        if (document.visibilityState === 'visible') syncCatalogCsrf();
                    });

                    // dark mode
                    this.dark = localStorage.getItem('theme') === 'dark' ||
                        (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches);
                    this.$watch('dark', v => localStorage.setItem('theme', v ? 'dark' : 'light'));

                    // scroll
                    window.addEventListener('scroll', () => {
                        this.sc = window.scrollY > 20;
                        this.updateSection();
                    }, {
                        passive: true
                    });

                    // reveal
                    const io = new IntersectionObserver(entries => {
                        entries.forEach(e => {
                            if (e.isIntersecting) {
                                e.target.classList.add('in');
                                io.unobserve(e.target);
                            }
                        });
                    }, {
                        threshold: 0.1,
                        rootMargin: '0px 0px -40px 0px'
                    });
                    document.querySelectorAll('.reveal').forEach(el => io.observe(el));

                    // year
                    document.getElementById('yr').textContent = new Date().getFullYear();
                },

                updateSection() {
                    const atBottom = (window.innerHeight + window.scrollY) >= document.body.scrollHeight - 60;
                    if (atBottom) {
                        this.s = 'contact';
                        return;
                    }
                    const ids = ['contact', 'blog', 'reviews', 'about', 'products', 'services', 'hero'];
                    for (const id of ids) {
                        const el = document.getElementById(id);
                        if (el && window.scrollY >= el.offsetTop - 130) {
                            this.s = id;
                            return;
                        }
                    }
                }
            }
        }

        document.querySelectorAll('.faq-toggle').forEach(button => {

            button.addEventListener('click', function() {

                const currentArticle = this.closest('article');
                const currentContent = currentArticle.querySelector('.faq-content');
                const currentIcon = currentArticle.querySelector('.faq-icon');

                // Tutup FAQ lain
                document.querySelectorAll('.faq-content').forEach(content => {
                    if (content !== currentContent) {
                        content.classList.remove('grid-rows-[1fr]');
                        content.classList.add('grid-rows-[0fr]');
                    }
                });

                document.querySelectorAll('.faq-icon').forEach(icon => {
                    if (icon !== currentIcon) {
                        icon.textContent = '+';
                        icon.classList.remove('rotate-180');
                    }
                });

                // Toggle FAQ yang diklik
                const isOpen = currentContent.classList.contains('grid-rows-[1fr]');

                if (isOpen) {
                    currentContent.classList.remove('grid-rows-[1fr]');
                    currentContent.classList.add('grid-rows-[0fr]');

                    currentIcon.textContent = '+';
                    currentIcon.classList.remove('rotate-180');

                } else {
                    currentContent.classList.remove('grid-rows-[0fr]');
                    currentContent.classList.add('grid-rows-[1fr]');

                    currentIcon.textContent = '−';
                    currentIcon.classList.add('rotate-180');
                }

            });

        });

        // function products() {

        //     return {

        //         /* =========================
        //           GLOBAL
        //         ========================== */

        //         dark: false,

        //         scrolled: false,

        //         mobileMenu: false,

        //         /* =========================
        //           BASKET / CART
        //         ========================= */

        //         baskets: [],

        //         /* =========================
        //           LOAD BASKETS
        //         ========================= */

        //         loadBaskets() {

        //             const savedBaskets = localStorage.getItem('baskets');

        //             if (savedBaskets) {

        //                 try {

        //                     this.baskets = JSON.parse(savedBaskets);

        //                 } catch (error) {

        //                     console.error(
        //                         'Gagal membaca basket:',
        //                         error
        //                     );

        //                     this.baskets = [];

        //                 }

        //             }

        //         },


        //         /* =========================
        //           SAVE BASKET
        //         ========================= */

        //         saveBaskets() {

        //             localStorage.setItem(
        //                 'baskets',
        //                 JSON.stringify(this.baskets)
        //             );

        //         },

        //         /* =========================
        //           TAMBAH KE KERANJANG
        //         ========================= */

        //         addToBasket(product) {

        //             const existingItem = this.baskets.find(
        //                 item => item.id === product.id
        //             );


        //             /* JIKA SUDAH ADA */

        //             if (existingItem) {

        //                 console.log(
        //                     'Produk sudah ada di keranjang'
        //                 );

        //                 return;

        //             }


        //             /* TAMBAHKAN PRODUK */

        //             this.baskets.push({

        //                 ...product,

        //                 quantity: 1

        //             });


        //             /* SIMPAN KE LOCAL STORAGE */

        //             this.saveBaskets();


        //             console.log(
        //                 'Basket berhasil disimpan:',
        //                 this.baskets
        //             );

        //         },


        //         /* =========================
        //           HAPUS DARI KERANJANG
        //         ========================= */

        //         removeFromBasket(productId) {

        //             this.baskets = this.baskets.filter(
        //                 item => item.id !== productId
        //             );


        //             this.saveBaskets();

        //         },


        //         /* =========================
        //           CEK PRODUK ADA DI KERANJANG
        //         ========================= */

        //         isInBasket(productId) {

        //             return this.baskets.some(
        //                 item => item.id === productId
        //             );

        //         },

        //         /* =========================
        //           FILTER
        //         ========================== */

        //         filterOpen: false,

        //         printType: 'all',

        //         selectedCategories: [],

        //         search: '',

        //         engines: [],

        //         /* =========================
        //           CATEGORY OPTIONS
        //         ========================== */

        //         categories: [],

        //         /* DITAMBAHKAN: penanda loading untuk teks "Memuat filter..." */
        //         filtersLoading: true,

        //         loadFilters() {
        //             fetch("{{ route('user_products_filters') }}", {
        //                     headers: {
        //                         'Accept': 'application/json'
        //                     }
        //                 })
        //                 .then(response => response.json())
        //                 .then(result => {
        //                     if (!result.success) {
        //                         return;
        //                     }

        //                     /*
        //                     | ID dijadikan string supaya seragam dengan nilai
        //                     | input radio dan checkbox.
        //                     */

        //                     this.engines = result.data.engines.map(engine => ({
        //                         id: String(engine.id),
        //                         name: engine.name
        //                     }));

        //                     this.categories = result.data.categories.map(category => ({
        //                         id: String(category.id),
        //                         name: category.name
        //                     }));
        //                 })
        //                 .catch(error => {
        //                     console.error('Gagal mengambil data filter:', error);
        //                 })
        //                 .finally(() => {
        //                     this.filtersLoading = false;
        //                 });
        //         },

        //         /* =========================
        //           PRODUCT DATA
        //         ========================== */

        //         allProducts: [{
        //                 id: 1,

        //                 title: 'Brosur',

        //                 category: 'Brosur',

        //                 printType: 'a3',

        //                 printTypeLabel: 'Digital Print A3+',

        //                 desc: 'Cetak brosur berkualitas untuk kebutuhan promosi, informasi, dan komunikasi bisnis.',

        //                 img: '{{ asset('images/example-15.jpg') }}',

        //                 url: '{{ route('user_product_details') }}'
        //             },
        //             {
        //                 id: 2,

        //                 title: 'Flyer',

        //                 category: 'Flyer',

        //                 printType: 'a3',

        //                 printTypeLabel: 'Digital Print A3+',

        //                 desc: 'Media promosi praktis dengan hasil cetak berkualitas untuk berbagai kebutuhan bisnis.',

        //                 img: '{{ asset('images/example-15.jpg') }}',

        //                 url: '{{ route('user_product_details') }}'
        //             },
        //             {
        //                 id: 3,

        //                 title: 'Poster',

        //                 category: 'Poster',

        //                 printType: 'a3',

        //                 printTypeLabel: 'Digital Print A3+',

        //                 desc: 'Cetak poster berkualitas untuk promosi, informasi, event, dan kebutuhan komunikasi visual.',

        //                 img: '{{ asset('images/example-9.jpg') }}',

        //                 url: '{{ route('user_product_details') }}'
        //             },
        //             {
        //                 id: 4,

        //                 title: 'Kartu Nama',

        //                 category: 'Kartu Nama',

        //                 printType: 'a3',

        //                 printTypeLabel: 'Digital Print A3+',

        //                 desc: 'Kartu nama profesional untuk memperkuat identitas personal maupun bisnis Anda.',

        //                 img: '{{ asset('images/example-9.jpg') }}',

        //                 url: '{{ route('user_product_details') }}'
        //             },
        //             {
        //                 id: 5,

        //                 title: 'Sticker',

        //                 category: 'Sticker',

        //                 printType: 'a3',

        //                 printTypeLabel: 'Digital Print A3+',

        //                 desc: 'Berbagai pilihan cetak sticker untuk kebutuhan promosi, branding, dan identitas produk.',

        //                 img: '{{ asset('images/example-9.jpg') }}',

        //                 url: '{{ route('user_product_details') }}'
        //             },
        //             {
        //                 id: 6,

        //                 title: 'Banner',

        //                 category: 'Banner',

        //                 printType: 'large-format',

        //                 printTypeLabel: 'Large Format',

        //                 desc: 'Solusi cetak banner berukuran besar untuk kebutuhan promosi indoor maupun outdoor.',

        //                 img: '{{ asset('images/example-8.jpg') }}',

        //                 url: '{{ route('user_product_details') }}'
        //             },
        //             {
        //                 id: 7,

        //                 title: 'Backdrop',

        //                 category: 'Backdrop',

        //                 printType: 'large-format',

        //                 printTypeLabel: 'Large Format',

        //                 desc: 'Cetak backdrop berkualitas untuk event, pameran, promosi, dan berbagai kegiatan.',

        //                 img: '{{ asset('images/example-8.jpg') }}',

        //                 url: '{{ route('user_product_details') }}'
        //             },
        //             {
        //                 id: 8,

        //                 title: 'X-Banner',

        //                 category: 'X-Banner',

        //                 printType: 'large-format',

        //                 printTypeLabel: 'Large Format',

        //                 desc: 'Media promosi praktis yang mudah dipasang dan cocok untuk berbagai kebutuhan promosi.',

        //                 img: '{{ asset('images/example-8.jpg') }}',

        //                 url: '{{ route('user_product_details') }}'
        //             }
        //         ],

        //         get visibleProducts() {

        //             return this.allProducts.filter(project => {

        //                 /* =========================
        //                   FILTER JENIS PENCETAKAN
        //                 ========================== */

        //                 const matchPrintType =
        //                     this.printType === 'all' ||
        //                     String(project.engine_id) === this.printType;

        //                 /* =========================
        //                   FILTER KATEGORI
        //                 ========================== */

        //                 const matchCategory =
        //                     this.selectedCategories.length === 0 ||
        //                     this.selectedCategories.includes(String(project.category_id));


        //                 /* =========================
        //                   FILTER SEARCH
        //                 ========================== */

        //                 const search = this.search.toLowerCase().trim();

        //                 const matchSearch =
        //                     search === '' ||
        //                     project.title.toLowerCase().includes(search) ||
        //                     project.category.toLowerCase().includes(search) ||
        //                     project.desc.toLowerCase().includes(search);


        //                 /* =========================
        //                   HASIL FILTER
        //                 ========================== */
        //                 return (
        //                     matchPrintType &&
        //                     matchCategory &&
        //                     matchSearch
        //                 );
        //             });
        //         },

        //         resetFilter() {
        //             this.printType = 'all';
        //             this.selectedCategories = [];
        //             this.search = '';
        //         },


        //         /* =========================
        //           INITIALIZATION
        //         ========================== */

        //         init() {

        //             /* =========================
        //               LOAD BASKET
        //             ========================= */

        //             this.loadBaskets();

        //             /* =========================
        //               LOAD FILTERS
        //             ========================= */

        //             this.loadFilters();

        //             /* DARK MODE */

        //             this.dark =

        //                 localStorage.getItem('theme') === 'dark'

        //                 ||

        //                 (

        //                     !localStorage.getItem('theme')

        //                     &&

        //                     window.matchMedia(
        //                         '(prefers-color-scheme: dark)'
        //                     ).matches

        //                 );


        //             /* SCROLL */

        //             window.addEventListener(
        //                 'scroll',
        //                 () => {

        //                     this.scrolled = window.scrollY > 20;

        //                 }, {
        //                     passive: true
        //                 }
        //             );


        //             /* REVEAL ANIMATION */

        //             this.$nextTick(() => {

        //                 const obs = new IntersectionObserver(

        //                     entries => {
        //                         entries.forEach(e => {
        //                             if (e.isIntersecting) {

        //                                 e.target.classList.add('visible');
        //                                 obs.unobserve(e.target);

        //                             }
        //                         });
        //                     }, {
        //                         threshold: 0.08,
        //                         rootMargin: '0px 0px -30px 0px'
        //                     }
        //                 );

        //                 document
        //                     .querySelectorAll('.reveal')
        //                     .forEach(el => obs.observe(el));
        //             });
        //         }
        //     }
        // }

        function products() {

            return {

                /* =========================
                  GLOBAL
                ========================== */

                dark: false,

                scrolled: false,

                mobileMenu: false,

                baskets: [],
                basketGuestName: '',
                basketGuestNotes: '',

                formatBasketRp(val) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', {
                        maximumFractionDigits: 0
                    }).format(Math.round(Number(val) || 0));
                },

                get basketGrandTotal() {
                    return (this.baskets || []).reduce((sum, item) => sum + (Number(item.subtotal) || 0), 0);
                },

                get basketWhatsappUrl() {
                    const list = this.baskets || [];
                    if (list.length === 0) return 'https://wa.me/6285212821022';
                    const blocks = list.map((it, idx) => {
                        const qtyStr = `${it.qty || 1} ${it.unit || 'pcs'}`;
                        const subStr = (Number(it.subtotal) || 0) > 0 ? this.formatBasketRp(it.subtotal) : 'Konfirmasi Admin';
                        return [
                            `*${idx + 1}. ${it.title || 'Produk Cetak'}*`,
                            it.specs ? `   Spesifikasi: ${it.specs}` : null,
                            `   Jumlah: ${qtyStr}`,
                            `   Subtotal: ${subStr}`
                        ].filter(Boolean).join('\n');
                    }).join('\n\n');

                    const lines = [
                        'Halo Cipta Grafika, saya ingin memesan beberapa produk berikut dari Katalog Web:',
                        this.basketGuestName.trim() ? `Pemesan: *${this.basketGuestName.trim()}*` : null,
                        '',
                        `Total Item: ${list.length} item`,
                        '',
                        'Rincian Pesanan:',
                        blocks,
                        '',
                        this.basketGrandTotal > 0 ? `Total Estimasi Keseluruhan: *${this.formatBasketRp(this.basketGrandTotal)}*` : null,
                        this.basketGuestNotes.trim() ? `Catatan: ${this.basketGuestNotes.trim()}` : null,
                        '',
                        'Mohon info proses selanjutnya. Terima kasih!'
                    ].filter(v => v !== null);

                    return 'https://wa.me/6285212821022?text=' + encodeURIComponent(lines.join('\n'));
                },

                /* =========================
                  LOAD BASKETS
                ========================= */

                loadBaskets() {
                    const updatedAt = parseInt(localStorage.getItem('baskets_updated_at') || '0', 10);
                    if (updatedAt > 0 && (Date.now() - updatedAt) > 24 * 60 * 60 * 1000) {
                        localStorage.removeItem('baskets');
                        localStorage.removeItem('baskets_updated_at');
                        this.baskets = [];
                        return;
                    }

                    const savedBaskets = localStorage.getItem('baskets');

                    if (savedBaskets) {

                        try {

                            this.baskets = JSON.parse(savedBaskets);
                            const savedItemCount = this.baskets.length;
                            this.baskets = this.baskets.filter(item => !(
                                item.id === 4 &&
                                item.title === 'Kartu Nama' &&
                                item.category === 'Kartu Nama' &&
                                item.printType === 'a3' &&
                                item.printTypeLabel === 'Digital Print A3+'
                            ));

                            if (this.baskets.length !== savedItemCount) {
                                this.saveBaskets();
                            }

                        } catch (error) {

                            console.error(
                                'Gagal membaca basket:',
                                error
                            );

                            this.baskets = [];

                        }

                    }

                },


                /* =========================
                  SAVE BASKET
                ========================= */

                saveBaskets() {
                    localStorage.setItem('baskets_updated_at', String(Date.now()));
                    localStorage.setItem(
                        'baskets',
                        JSON.stringify(this.baskets)
                    );
                    window.dispatchEvent(new CustomEvent('basket-updated'));

                },

                /* =========================
                  TAMBAH KE KERANJANG
                ========================= */

                addToBasket(product) {
                    let snapshots = [];
                    if (typeof window.__getCatalogBasketSnapshot === 'function') {
                        try {
                            snapshots = window.__getCatalogBasketSnapshot() || [];
                        } catch (e) {
                            snapshots = [];
                        }
                    }

                    if (!Array.isArray(snapshots) || snapshots.length === 0) {
                        const grandEl = document.getElementById('estimateGrandTotal');
                        const parsedTotal = grandEl ? (parseInt((grandEl.textContent || '').replace(/[^\d]/g, ''), 10) || 0) : 0;
                        const qtyEl = document.getElementById('qty');
                        const qtyVal = qtyEl ? (parseInt(qtyEl.value, 10) || 1) : 1;
                        snapshots = [{
                            title: product.title || 'Produk Cetak',
                            specs: product.category || 'Konfigurasi produk cetak',
                            qty: Math.max(1, qtyVal),
                            unit: 'pcs',
                            subtotal: parsedTotal
                        }];
                    }

                    const formState = this.captureCatalogFormSnapshot();
                    const editIndex = this.editingBasketUid
                        ? this.baskets.findIndex(item => String(item.uid || item.id) === String(this.editingBasketUid))
                        : -1;

                    if (editIndex !== -1 && snapshots.length > 0) {
                        const firstSnap = snapshots[0];
                        this.baskets[editIndex] = {
                            ...this.baskets[editIndex],
                            ...product,
                            uid: this.baskets[editIndex].uid || this.editingBasketUid,
                            title: firstSnap.title || product.title || 'Produk Cetak',
                            specs: firstSnap.specs || '',
                            qty: Math.max(1, Number(firstSnap.qty) || 1),
                            unit: firstSnap.unit || 'pcs',
                            subtotal: Number(firstSnap.subtotal) || 0,
                            formState: formState,
                            quantity: 1
                        };
                        if (snapshots.length > 1) {
                            snapshots.slice(1).forEach((snap, idx) => {
                                this.baskets.splice(editIndex + 1 + idx, 0, {
                                    ...product,
                                    uid: 'bk-' + Date.now() + '-' + idx + '-' + Math.random().toString(36).slice(2, 6),
                                    title: snap.title || product.title || 'Produk Cetak',
                                    specs: snap.specs || '',
                                    qty: Math.max(1, Number(snap.qty) || 1),
                                    unit: snap.unit || 'pcs',
                                    subtotal: Number(snap.subtotal) || 0,
                                    formState: formState,
                                    quantity: 1
                                });
                            });
                        }
                        this.saveBaskets();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Perubahan Disimpan!',
                                text: `Konfigurasi "${product.title || 'Produk'}" di keranjang berhasil diperbarui.`,
                                showCancelButton: true,
                                confirmButtonText: '<i class="bi bi-cart-check mr-1.5"></i> Kembali ke Keranjang',
                                cancelButtonText: 'Tetap di Halaman Ini',
                                confirmButtonColor: '#c2a857',
                                cancelButtonColor: '#64748b',
                                reverseButtons: true,
                                customClass: {
                                    popup: 'rounded-2xl',
                                    confirmButton: 'rounded-xl font-medium px-4 py-2.5',
                                    cancelButton: 'rounded-xl font-medium px-4 py-2.5'
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('user_baskets') }}";
                                }
                            });
                        }
                        return;
                    }

                    snapshots.forEach((snap, idx) => {
                        this.baskets.push({
                            ...product,
                            uid: 'bk-' + Date.now() + '-' + idx + '-' + Math.random().toString(36).slice(2, 6),
                            title: snap.title || product.title || 'Produk Cetak',
                            specs: snap.specs || '',
                            qty: Math.max(1, Number(snap.qty) || 1),
                            unit: snap.unit || 'pcs',
                            subtotal: Number(snap.subtotal) || 0,
                            formState: formState,
                            quantity: 1
                        });
                    });

                    this.saveBaskets();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil Masuk Keranjang!',
                            text: `${snapshots.length} konfigurasi "${product.title || 'Produk'}" ditambahkan (Total ${this.baskets.length} item di keranjang).`,
                            showCancelButton: true,
                            confirmButtonText: '<i class="bi bi-cart-check mr-1.5"></i> Lihat Keranjang',
                            cancelButtonText: 'Tambah Varian / Lanjut',
                            confirmButtonColor: '#c2a857',
                            cancelButtonColor: '#64748b',
                            reverseButtons: true,
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton: 'rounded-xl font-medium px-4 py-2.5',
                                cancelButton: 'rounded-xl font-medium px-4 py-2.5'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('user_baskets') }}";
                            }
                        });
                    }
                },

                removeFromBasket(targetId) {
                    const removedItem = this.baskets.find(item => (item.uid || item.id) === targetId);
                    this.baskets = this.baskets.filter(item => (item.uid || item.id) !== targetId);
                    this.saveBaskets();

                    if (typeof Swal !== 'undefined') {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2500,
                            timerProgressBar: true
                        });
                        Toast.fire({
                            icon: 'info',
                            title: `"${removedItem ? removedItem.title : 'Produk'}" telah dihapus dari keranjang.`
                        });
                    }
                },

                clearBaskets() {
                    this.baskets = [];
                    this.saveBaskets();
                },

                isInBasket(productId) {
                    return false;
                },

                /* =========================
                  FILTER
                ========================== */

                filterOpen: false,

                printType: 'all',

                selectedCategories: [],

                search: '',

                activeCollection: '',

                collectionLabels: {
                    'spanduk-banner': 'Spanduk & Banner',
                    'stiker-label': 'Stiker & Label',
                    'brosur-promosi': 'Brosur & Promosi',
                    'buku-kalender': 'Buku & Kalender',
                    'kebutuhan-kantor': 'Kebutuhan Kantor',
                    'souvenir-display': 'Souvenir & Display',
                    'terlaris': 'Terlaris',
                    'cetak-cepat': 'Cetak Cepat',
                    'umkm': 'Kebutuhan UMKM',
                    'perusahaan': 'Kebutuhan Perusahaan',
                    'event': 'Kebutuhan Event'
                },

                get activeCollectionLabel() {
                    return this.collectionLabels[this.activeCollection] || '';
                },

                selectCollection(slug) {
                    this.printType = 'all';
                    this.selectedCategories = [];
                    this.activeCollection = (this.activeCollection === slug) ? '' : slug;
                    this.resetPagination();
                },

                customerCategoryLabel(p) {
                    const meta = `${p?.title || ''} ${p?.category_name || ''} ${p?.engine_name || ''}`.toLowerCase();
                    if (meta.includes('stiker') || meta.includes('sticker') || meta.includes('label')) return 'Stiker & Label';
                    if (meta.includes('kalender') || meta.includes('skripsi') || meta.includes('makalah') || meta.includes('print dokumen')) return 'Buku & Kalender';
                    if (meta.includes('kartu nama') || meta.includes('map folder') || meta.includes('nota') || meta.includes('id card') || meta.includes('kartu pvc') || meta.includes('lanyard') || meta.includes('papan nama')) return 'Kebutuhan Kantor';
                    if (meta.includes('brosur') || meta.includes('flyer') || meta.includes('poster') || meta.includes('menu resto')) return 'Brosur & Promosi';
                    if (meta.includes('outdoor') || meta.includes('indoor') || meta.includes('banner') || meta.includes('door frame') || meta.includes('roll up') || meta.includes('large format')) return 'Spanduk & Banner';
                    return 'Souvenir & Display';
                },

                customerSubLabel(p) {
                    const raw = String(p?.category_name || '').trim();
                    const low = raw.toLowerCase();
                    if (!raw || low === 'display' || low === 'souvenir' || low.includes('pvc') || low.includes('art carton')) {
                        return this.customerCategoryLabel(p);
                    }
                    return raw;
                },

                engines: [],

                categories: [],

                filtersLoading: true,

                loadFilters() {
                    fetch("{{ route('user_products_filters') }}", {
                            headers: {
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(result => {
                            if (!result.success) {
                                return;
                            }

                            /*
                            | ID dijadikan string supaya seragam dengan nilai
                            | input radio dan checkbox.
                            */

                            this.engines = result.data.engines.map(engine => ({
                                id: String(engine.id),
                                name: engine.name
                            }));

                            this.categories = result.data.categories.map(category => ({
                                id: String(category.id),
                                name: category.name
                            }));
                        })
                        .catch(error => {
                            console.error('Gagal mengambil data filter:', error);
                        })
                        .finally(() => {
                            this.filtersLoading = false;
                        });
                },

                /* =========================
                  PRODUCT DATA (BARU: DARI DATABASE)
                ========================== */

                allProducts: [],

                productsLoading: true,

                productsError: false,

                loadProducts() {
                    fetch("{{ route('user_products_list') }}", {
                            headers: {
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(result => {
                            if (!result.success) {
                                this.productsError = true;

                                return;
                            }

                            this.allProducts = result.data;
                        })
                        .catch(error => {
                            console.error('Gagal mengambil data produk:', error);

                            this.productsError = true;
                        })
                        .finally(() => {
                            this.productsLoading = false;
                        });
                },

                get visibleProducts() {

                    return this.allProducts.filter(project => {

                        /* =========================
                          FILTER JENIS PENCETAKAN
                          Display tidak punya mesin, jadi hanya
                          tampil saat "Semua" dipilih.
                        ========================== */

                        const matchPrintType =
                            this.printType === 'all' ||
                            (
                                this.printType === 'corporate_id' &&
                                project.type === 'corporate_id'
                            ) ||
                            (
                                this.printType === 'form_administrasi' &&
                                project.type === 'form_administrasi'
                            ) ||
                            (
                                (this.printType === 'souvenir' || this.printType === 'merchandise') &&
                                (
                                    project.type === 'souvenir' ||
                                    project.type === 'merchandise' ||
                                    (project.is_merchandise === true &&
                                        project.type !== 'corporate_id' &&
                                        project.type !== 'form_administrasi')
                                )
                            ) ||
                            (
                                this.printType === 'display' &&
                                (
                                    (project.type === 'display' && !project.is_merchandise) ||
                                    (
                                        project.engine_id === null &&
                                        !project.is_merchandise &&
                                        project.type !== 'souvenir' &&
                                        project.type !== 'merchandise' &&
                                        project.type !== 'corporate_id' &&
                                        project.type !== 'form_administrasi'
                                    ) ||
                                    project.type === 'calendar' ||
                                    project.type === 'offset'
                                )
                            ) ||
                            (
                                project.type === 'gallery' &&
                                project.engine_id !== null &&
                                String(project.engine_id) === this.printType
                            );

                        /* =========================
                          FILTER KATEGORI
                        ========================== */

                        const matchCategory =
                            this.selectedCategories.length === 0 ||
                            this.selectedCategories.includes(String(project.category_id));


                        /* =========================
                          FILTER KOLEKSI / KATEGORI HALAMAN UTAMA
                        ========================== */

                        const titleLower = (project.title || '').toLowerCase();
                        const catLower = (project.category_name || '').toLowerCase();
                        const engineLower = (project.engine_name || '').toLowerCase();
                        const combinedMeta = `${titleLower} ${catLower} ${engineLower}`;

                        let matchCollection = true;
                        if (this.activeCollection) {
                            const colMap = {
                                'spanduk-banner': ['outdoor', 'indoor', 'banner', 'door frame', 'roll up', 'large format'],
                                'stiker-label': ['stiker', 'sticker', 'label'],
                                'brosur-promosi': ['brosur', 'flyer', 'poster', 'menu resto'],
                                'buku-kalender': ['kalender', 'skripsi', 'makalah', 'print dokumen'],
                                'kebutuhan-kantor': ['kartu nama', 'map folder', 'nota', 'id card', 'kartu pvc', 'lanyard', 'papan nama'],
                                'souvenir-display': ['akrilik', 'gantungan kunci', 'plakat', 'mug'],
                                'terlaris': ['kartu nama', 'stiker', 'brosur', 'x-banner', 'roll up', 'nota', 'lanyard', 'outdoor'],
                                'cetak-cepat': ['kartu nama', 'poster', 'menu resto', 'stiker', 'print dokumen', 'foto studio', 'x-banner'],
                                'umkm': ['stiker', 'menu resto', 'brosur', 'kartu nama', 'nota', 'mug', 'x-banner'],
                                'perusahaan': ['kartu nama', 'map folder', 'nota', 'id card', 'lanyard', 'papan nama', 'kalender', 'plakat'],
                                'event': ['outdoor', 'indoor', 'x-banner', 'y-banner', 'roll up', 'door frame', 'lanyard', 'id card', 'brosur', 'plakat', 'gantungan kunci']
                            };
                            const terms = colMap[this.activeCollection] || [];
                            matchCollection = terms.length === 0 || terms.some(t => combinedMeta.includes(t));
                        }

                        /* =========================
                          FILTER SEARCH
                          (mendukung multi-kata & sinonim bahasa customer)
                        ========================== */

                        const search = this.search.toLowerCase().trim();
                        let matchSearch = true;

                        if (search !== '') {
                            const synonymMap = {
                                'spanduk': ['spanduk', 'outdoor', 'indoor', 'large format', 'baliho'],
                                'baliho': ['outdoor', 'indoor', 'large format'],
                                'banner': ['banner', 'roll up', 'door frame', 'outdoor', 'indoor'],
                                'xbanner': ['x-banner'],
                                'rollup': ['roll up'],
                                'stiker': ['stiker', 'sticker'],
                                'bon': ['nota'],
                                'kwitansi': ['nota'],
                                'faktur': ['nota'],
                                'ganci': ['gantungan kunci'],
                                'skripsi': ['skripsi', 'print dokumen'],
                                'compro': ['brosur', 'map folder', 'print dokumen'],
                                'company profile': ['brosur', 'map folder', 'print dokumen']
                            };

                            if (combinedMeta.includes(search)) {
                                matchSearch = true;
                            } else if (synonymMap[search]) {
                                matchSearch = synonymMap[search].some(s => combinedMeta.includes(s));
                            } else {
                                const words = search.split(/\s+/).filter(w => w.length > 0);
                                matchSearch = words.every(w => {
                                    if (combinedMeta.includes(w)) return true;
                                    if (synonymMap[w]) return synonymMap[w].some(s => combinedMeta.includes(s));
                                    return false;
                                });
                            }
                        }


                        /* =========================
                          HASIL FILTER
                        ========================== */
                        return (
                            matchPrintType &&
                            matchCategory &&
                            matchCollection &&
                            matchSearch
                        );
                    });
                },

                /* =========================
                  PAGINATION & PROGRESSIVE BATCH RENDERING
                ========================== */
                perPage: 12,
                displayedCount: 12,
                isLoadingMore: false,

                get displayedProducts() {
                    return this.visibleProducts.slice(0, this.displayedCount);
                },

                get hasMoreProducts() {
                    return this.displayedCount < this.visibleProducts.length;
                },

                loadMore() {
                    if (this.isLoadingMore || !this.hasMoreProducts) {
                        return;
                    }
                    this.isLoadingMore = true;
                    setTimeout(() => {
                        this.displayedCount += this.perPage;
                        this.isLoadingMore = false;
                    }, 280);
                },

                resetPagination() {
                    this.displayedCount = this.perPage;
                    this.isLoadingMore = false;
                },

                resetFilter() {
                    this.printType = 'all';
                    this.selectedCategories = [];
                    this.search = '';
                    this.activeCollection = '';
                    this.resetPagination();
                },


                /* =========================
                  INITIALIZATION
                ========================== */

                init() {

                    /* READ URL QUERY PARAMS FROM HOMEPAGE / EXTERNAL LINKS */
                    try {
                        const urlParams = new URLSearchParams(window.location.search);
                        const qParam = urlParams.get('q');
                        const colParam = urlParams.get('collection');
                        const ptParam = urlParams.get('printType');
                        if (qParam) this.search = qParam;
                        if (colParam) this.activeCollection = colParam;
                        if (ptParam) this.printType = ptParam;
                    } catch (e) {}

                    /* WATCHERS UNTUK RESET PAGINATION SAAT FILTER BERUBAH */
                    if (typeof this.$watch === 'function') {
                        this.$watch('search', () => this.resetPagination());
                        this.$watch('printType', () => this.resetPagination());
                        this.$watch('selectedCategories', () => this.resetPagination());
                        this.$watch('activeCollection', () => this.resetPagination());
                    }

                    /* =========================
                      LOAD BASKET
                    ========================= */

                    this.loadBaskets();
                    window.addEventListener('storage', () => this.loadBaskets());
                    window.addEventListener('basket-updated', () => this.loadBaskets());

                    /* =========================
                      LOAD FILTERS
                    ========================= */

                    this.loadFilters();

                    /* =========================
                      LOAD PRODUCTS (BARU)
                    ========================= */

                    this.loadProducts();

                    /* DARK MODE */

                    this.dark =

                        localStorage.getItem('theme') === 'dark'

                        ||

                        (

                            !localStorage.getItem('theme')

                            &&

                            window.matchMedia(
                                '(prefers-color-scheme: dark)'
                            ).matches

                        );


                    /* SCROLL */

                    window.addEventListener(
                        'scroll',
                        () => {

                            this.scrolled = window.scrollY > 20;

                        }, {
                            passive: true
                        }
                    );


                    /* REVEAL ANIMATION */

                    this.$nextTick(() => {

                        const obs = new IntersectionObserver(

                            entries => {
                                entries.forEach(e => {
                                    if (e.isIntersecting) {

                                        e.target.classList.add('visible');
                                        obs.unobserve(e.target);

                                    }
                                });
                            }, {
                                threshold: 0.08,
                                rootMargin: '0px 0px -30px 0px'
                            }
                        );

                        document
                            .querySelectorAll('.reveal')
                            .forEach(el => obs.observe(el));

                        /* INFINITE SCROLL SENTINEL OBSERVER */
                        const sentinel = document.getElementById('infiniteSentinel');
                        if (sentinel) {
                            const sentinelObs = new IntersectionObserver((entries) => {
                                entries.forEach(entry => {
                                    if (entry.isIntersecting && this.hasMoreProducts && !this
                                        .isLoadingMore && !this.productsLoading) {
                                        this.loadMore();
                                    }
                                });
                            }, {
                                root: null,
                                rootMargin: '300px',
                                threshold: 0.05
                            });
                            sentinelObs.observe(sentinel);
                        }
                    });
                }
            }
        }
    </script>

    @yield('scripts')
    @include('user.partials.catalog_chat_widget')
</body>

</html>
