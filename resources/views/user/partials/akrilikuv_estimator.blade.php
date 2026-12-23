@php
    $akrilikItemsCollection = collect($akrilikUvItems ?? []);
    $resolveRangeText = function (string $variantKey, string $fallback) use ($akrilikItemsCollection) {
        $rows = $akrilikItemsCollection->filter(function ($r) use ($variantKey) {
            $n = strtolower($r->name ?? '');
            if ($variantKey === 'standee') return str_contains($n, 'standee');
            if ($variantKey === 'gantungan_plastik') return str_contains($n, 'plastik') && !str_contains($n, 'standee');
            if ($variantKey === 'gantungan_1muka') return str_contains($n, '1 muka') && !str_contains($n, 'standee');
            return str_contains($n, '2 muka') && !str_contains($n, 'standee');
        });
        if ($rows->isEmpty()) {
            return $fallback;
        }
        $minP = (float) $rows->min('price');
        $maxP = (float) $rows->max('price');
        if ($minP === $maxP) {
            return 'Rp ' . number_format($minP, 0, ',', '.');
        }
        return 'Rp ' . number_format($minP, 0, ',', '.') . ' – Rp ' . number_format($maxP, 0, ',', '.');
    };
    $range1Muka = $resolveRangeText('gantungan_1muka', 'Rp 8.000 – Rp 8.500');
    $range2Muka = $resolveRangeText('gantungan_2muka', 'Rp 8.500 – Rp 10.000');
    $rangePlastik = $resolveRangeText('gantungan_plastik', 'Rp 6.500 – Rp 7.500');
    $rangeStandee = $resolveRangeText('standee', 'Rp 20.000');
    $akrilikGroup = $estimator['akrilikVariantGroup'] ?? null;
    $showGanci = $akrilikGroup !== 'akrilik';
    $showStandee = $akrilikGroup !== 'ganci';
    $defaultVariant = $akrilikGroup === 'akrilik' ? 'standee' : 'gantungan_1muka';
    $defaultQty = $akrilikGroup === 'akrilik' ? 1 : 12;
@endphp

{{-- =====================================================================
     MERCHANDISE AKRILIK UV & GANTUNGAN KUNCI ESTIMATOR (VERSI USER)
     ===================================================================== --}}
<div class="estimator reveal d2 grid grid-cols-1 gap-4 py-8 border-t border-b border-zinc-100 dark:border-zinc-900"
    style="margin-top: 20px; border-bottom: none !important;">

    <!-- =========================
         HEADER
    ========================== -->
    <div>
        <p class="font-medium text-zinc-900 dark:text-white text-lg flex items-center gap-2">
            <span>{{ $akrilikGroup === 'akrilik' ? 'Estimator Akrilik UV' : ($akrilikGroup === 'ganci' ? 'Estimator Gantungan Kunci Custom' : 'Estimator Akrilik UV & Gantungan Kunci') }}</span>
            <span class="text-xs px-2.5 py-0.5 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20">Merchandise &amp; Souvenir</span>
        </p>
        <p class="text-xs text-zinc-400 tracking-widest mb-1">
            {{ $akrilikGroup === 'akrilik' ? 'Cetak Standee Mini Akrilik UV 2 Muka dengan potongan laser presisi dan tatakan dudukan meja.' : ($akrilikGroup === 'ganci' ? 'Pilih varian Gantungan Kunci Custom (Acrylic 1 Muka, Acrylic 2 Muka, atau Bahan Plastik) dengan harga bertahap sesuai kuantitas.' : 'Pilih varian Gantungan Kunci (Acrylic 1 Muka, Acrylic 2 Muka, atau Bahan Plastik) dengan harga bertahap sesuai kuantitas, maupun Standee Mini Akrilik UV 2 Muka.') }}
        </p>
    </div>

    <!-- =========================
         ESTIMATOR FORM & SUMMARY
    ========================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-4">

        <!-- =========================
             LEFT FORM (2 COLS)
        ========================== -->
        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-5">

            {{-- 1. Pilihan Material & Ketebalan Akrilik --}}
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-2">
                    1. Bahan Material &amp; Ketebalan Akrilik <span class="text-red-500">*</span>
                </label>
                <div class="estimator-choice-buttons grid grid-cols-1 gap-3" id="akrilikMaterialButtons">
                    <button type="button" class="estimator-choice-button akrilik-choice-mat text-left p-3.5 rounded-xl border transition-all"
                        data-mat="akrilik_3mm"
                        data-name="Akrilik Bening Solid Tebal 3 mm Kualitas Super (Clear Cast)"
                        aria-checked="true">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span class="font-semibold text-sm">Akrilik Bening Solid (Tebal 3 mm)</span>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-accent/15 text-accent">Clear Cast 3 mm</span>
                        </div>
                        <div class="text-[11px] text-zinc-400 leading-snug">
                            Akrilik murni transparansi 92% bening jernih kristal, dipotong laser presisi (bisa potong pola kustom / die cut mengikuti lekuk desain). Cetak 2 muka bolak-balik 1 lapis akrilik solid anti gores.
                        </div>
                    </button>
                </div>
            </div>

            {{-- 2. Pilihan Varian Produk Akrilik & Gantungan Kunci --}}
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-2">
                    2. {{ $akrilikGroup === 'akrilik' ? 'Pilihan Varian Akrilik UV' : ($akrilikGroup === 'ganci' ? 'Pilihan Varian Gantungan Kunci Custom' : 'Pilihan Varian Produk & Aksesoris') }} <span class="text-red-500">*</span>
                </label>
                <div class="estimator-choice-buttons grid grid-cols-1 {{ $showGanci ? 'sm:grid-cols-2' : '' }} gap-3" id="akrilikVariantButtons">
                    @if ($showGanci)
                        <button type="button" class="estimator-choice-button akrilik-choice-variant text-left p-3.5 rounded-xl border transition-all is-active border-accent bg-accent/5"
                            data-variant="gantungan_1muka"
                            aria-checked="true">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="font-semibold text-sm">Gantungan Kunci Acrylic 1 Muka</span>
                                <span class="text-xs font-bold text-accent shrink-0">{{ $range1Muka }}</span>
                            </div>
                            <div class="text-[11px] text-zinc-400 leading-snug">
                                1 Muka 1 Lapis Akrilik Bening 2 mm · Min. Order 12 pcs (Tier 1–12 / 13–24 / 25–50+ pcs).
                            </div>
                        </button>
                        <button type="button" class="estimator-choice-button akrilik-choice-variant text-left p-3.5 rounded-xl border transition-all"
                            data-variant="gantungan_2muka"
                            aria-checked="false">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="font-semibold text-sm">Gantungan Kunci Acrylic 2 Muka</span>
                                <span class="text-xs font-bold text-accent shrink-0">{{ $range2Muka }}</span>
                            </div>
                            <div class="text-[11px] text-zinc-400 leading-snug">
                                2 Muka 1 Lapis Akrilik Bening 2 mm · Min. Order 12 pcs (Tier 1–12 / 13–24 / 25–50+ pcs).
                            </div>
                        </button>
                        <button type="button" class="estimator-choice-button akrilik-choice-variant text-left p-3.5 rounded-xl border transition-all"
                            data-variant="gantungan_plastik"
                            aria-checked="false">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="font-semibold text-sm">Gantungan Kunci Bahan Plastik</span>
                                <span class="text-xs font-bold text-accent shrink-0">{{ $rangePlastik }}</span>
                            </div>
                            <div class="text-[11px] text-zinc-400 leading-snug">
                                Bahan Plastik Custom · Min. Order 12 pcs (Tier 1–12 / 13–24 / 25–50+ pcs).
                            </div>
                        </button>
                    @endif
                    @if ($showStandee)
                        <button type="button" class="estimator-choice-button akrilik-choice-variant text-left p-3.5 rounded-xl border transition-all {{ $defaultVariant === 'standee' ? 'is-active border-accent bg-accent/5' : '' }}"
                            data-variant="standee"
                            aria-checked="{{ $defaultVariant === 'standee' ? 'true' : 'false' }}">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="font-semibold text-sm">Standee Mini Akrilik UV</span>
                                <span class="text-xs font-bold text-accent shrink-0">{{ $rangeStandee }}</span>
                            </div>
                            <div class="text-[11px] text-zinc-400 leading-snug">
                                Cetak 2 muka 1 lapis akrilik bening 3 mm + Tatakan/dudukan base meja akrilik mini.
                            </div>
                        </button>
                    @endif
                </div>
            </div>

            {{-- 3. Kuantitas Pesanan Akrilik UV --}}
            <div class="sm:col-span-2">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        3. Jumlah Pesanan (Pcs) <span class="text-red-500">*</span>
                    </label>
                    <span id="akrilikUvMinOrderBadge" class="text-xs font-semibold px-2 py-0.5 rounded-md bg-accent/15 text-accent border border-accent/20">
                        Min. Order: {{ $defaultQty }} pcs
                    </span>
                </div>

                {{-- Quick Buttons --}}
                <div class="flex flex-wrap gap-2 mb-3">
                    @if ($akrilikGroup === 'akrilik')
                        @foreach ([1, 5, 10, 25, 50] as $qPreset)
                            <button type="button" class="akrilik-quick-qty px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-[#16294d] hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors {{ $qPreset === 1 ? 'is-active' : '' }}"
                                data-qty="{{ $qPreset }}">
                                {{ $qPreset }} pcs
                            </button>
                        @endforeach
                    @else
                        <button type="button" class="akrilik-quick-qty px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-[#16294d] hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors is-active"
                            data-qty="12">
                            12 pcs
                        </button>
                        <button type="button" class="akrilik-quick-qty px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-[#16294d] hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors"
                            data-qty="13">
                            13 pcs
                        </button>
                        <button type="button" class="akrilik-quick-qty px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-[#16294d] hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors"
                            data-qty="24">
                            24 pcs
                        </button>
                        <button type="button" class="akrilik-quick-qty px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-[#16294d] hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors"
                            data-qty="25">
                            25 pcs
                        </button>
                        <button type="button" class="akrilik-quick-qty px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-[#16294d] hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors"
                            data-qty="50">
                            50 pcs
                        </button>
                        <button type="button" class="akrilik-quick-qty px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-[#16294d] hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors"
                            data-qty="100">
                            100 pcs
                        </button>
                    @endif
                </div>

                {{-- Input Kustom --}}
                <div class="relative max-w-xs">
                    <input type="number" id="akrilikUvQuantityInput" min="1" step="1" value="{{ $defaultQty }}"
                        class="w-full bg-white dark:bg-[#16294d] border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 pr-16 focus:border-accent focus:ring-1 focus:ring-accent">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-zinc-500 font-semibold">Pcs</span>
                </div>
            </div>

            {{-- 4. Spesifikasi Lengkap Produk --}}
            <div class="sm:col-span-2">
                <div class="p-4 rounded-xl border border-accent/20 bg-accent/5">
                    <div class="text-xs leading-relaxed">
                        <strong class="text-zinc-900 dark:text-white font-semibold block mb-0.5">
                            Spesifikasi Material &amp; Produksi Akrilik UV Cipta Grafika
                        </strong>
                        <ul class="text-zinc-600 dark:text-zinc-400 space-y-1 list-disc list-inside">
                            <li><strong>Material Bahan:</strong> Akrilik Bening (Clear Cast Acrylic) Solid Premium tebal 3 mm.</li>
                            <li><strong>Metode Cetak:</strong> Direct-to-Substrate Flatbed UV High-Resolution 2 Sisi (Bolak-Balik).</li>
                            <li><strong>Spesifikasi:</strong> 2 Muka 1 Lapis Akrilik (Gambar terlindung, cerah &amp; jernih dari kedua sisi).</li>
                            <li><strong>Pemotongan:</strong> Laser Cutting Presisi CNC (bisa pola persegi, lingkaran, atau kustom die cut).</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>

        <!-- =========================
             RIGHT SUMMARY (PRICE SUMMARY)
        ========================== -->
        <div class="h-fit rounded-2xl p-5 border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-white/5 space-y-4">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-zinc-200 dark:border-zinc-800">
                <div class="min-w-0">
                    <p class="font-semibold text-zinc-900 dark:text-white text-base">Estimasi Harga</p>
                    <p class="text-xs text-zinc-400 mt-0.5 truncate">Kalkulasi kustom &amp; ukuran</p>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20 flex items-center gap-1 shrink-0 whitespace-nowrap">
                    <i class="bi bi-shield-check"></i> Harga Pasti
                </span>
            </div>

            <div id="akrilikUvEstimateBreakdown" class="mt-5 space-y-2.5">
                <!-- Material -->
                <div class="flex justify-between gap-4 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400">Material:</span>
                    <strong id="akrilikUvSummaryMaterial" class="text-zinc-800 dark:text-zinc-200 text-right">Akrilik Bening 3 mm</strong>
                </div>

                <!-- Varian -->
                <div class="flex justify-between gap-4 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400">Varian:</span>
                    <strong id="akrilikUvSummaryVariant" class="text-zinc-800 dark:text-zinc-200 text-right">Gantungan Kunci Acrylic 1 Muka</strong>
                </div>

                <!-- Tier / Spesifikasi -->
                <div class="flex justify-between gap-4 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400">Tier / Spesifikasi:</span>
                    <strong id="akrilikUvSummarySpec" class="text-zinc-800 dark:text-zinc-200 text-right">1 - 12 pcs</strong>
                </div>

                <!-- Jumlah Pesanan -->
                <div class="flex justify-between gap-4 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400">Jumlah Pesanan:</span>
                    <strong id="akrilikUvSummaryQty" class="text-zinc-800 dark:text-zinc-200 text-right">12 pcs</strong>
                </div>

                <!-- Harga Satuan -->
                <div class="flex justify-between gap-4 text-xs pt-1 border-t border-zinc-200/60 dark:border-zinc-800">
                    <span class="text-zinc-500 dark:text-zinc-400">Harga Satuan:</span>
                    <strong id="akrilikUvSummaryUnitPrice" class="text-accent font-semibold text-right">Rp 8.000 / pcs</strong>
                </div>
            </div>

            @include('user.partials.merchandise_queue_panel', [
                'prefix' => 'akrilikUv',
                'itemHint' => 'Ingin pesan Gantungan Kunci & Standee Mini Akrilik UV sekaligus? Klik tombol di atas untuk menggabungkan.'
            ])

            <!-- Divider -->
            <div class="border-t border-zinc-200 dark:border-zinc-700 my-4"></div>

            <!-- Total Estimasi -->
            <div>
                <p class="text-xs text-zinc-400">
                    Total Harga Estimasi
                </p>
                <p id="akrilikUvEstimateGrandTotal" class="mt-1.5 text-2xl font-bold text-zinc-900 dark:text-white">
                    Rp 200.000
                </p>
            </div>

            <!-- Tombol Lanjutkan Pesanan WhatsApp -->
            <button type="button" id="akrilikUvContinueOrderButton"
                class="w-full mt-6 py-3.5 px-4 rounded-xl bg-accent hover:opacity-90 active:scale-[0.99] text-white font-semibold text-xs sm:text-sm flex items-center justify-center gap-2.5 transition-all shadow-sm hover:shadow text-center">
                <i class="bi bi-whatsapp text-base sm:text-lg shrink-0"></i>
                <span class="leading-tight">Konsultasi &amp; Pesan via WhatsApp</span>
            </button>

            @include('user.partials.catalog_basket_quotation_actions')
        </div>
    </div>

    <!-- Catatan Tambahan -->
    <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-2">
        * Estimasi waktu pengerjaan berkisar 2–3 hari kerja. File desain bebas bentuk (vektor AI, CDR, PDF, atau PNG transparan) dapat dikirim langsung melalui chat WhatsApp.
    </p>
</div>

<style>
    .akrilik-quick-qty.is-active {
        background-color: var(--accent, #c2a857);
        color: #fff !important;
        border-color: var(--accent, #c2a857) !important;
    }
</style>
