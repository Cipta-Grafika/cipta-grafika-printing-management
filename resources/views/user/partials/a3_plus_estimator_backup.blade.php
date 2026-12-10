@php
    $isDisplayMode = !empty($estimator['isDisplay']) || (isset($estimator['categoryId']) && (int)$estimator['categoryId'] === 236) || (($product['type'] ?? '') === 'display');
    $categoryName = $estimator['categoryName'] ?? ($product['title'] ?? '');
    $isBwCategory = strtoupper(trim($categoryName)) === 'BW';
    $defaultColor = $isBwCategory ? 'bw' : 'fc';

    $isStickerCategory = !empty($estimator['isSticker'])
        || (isset($estimator['categoryId']) && (int)$estimator['categoryId'] === 221)
        || stripos($categoryName, 'stiker') !== false
        || stripos($categoryName, 'sticker') !== false
        || stripos($product['title'] ?? '', 'stiker') !== false
        || stripos($product['title'] ?? '', 'sticker') !== false;
@endphp

{{-- =====================================================================
     DIGITAL PRINT A3+ ESTIMATOR (VERSI USER)
     ===================================================================== --}}
<div class="estimator reveal d2 grid grid-cols-1 gap-4 py-8 border-t border-b border-zinc-100 dark:border-zinc-900"
    style="margin-top: 20px; border-bottom: none !important;">

    <!-- =========================
         HEADER
    ========================== -->
    <div>
        <p class="font-medium text-zinc-900 dark:text-white text-lg flex items-center gap-2">
            <span>{{ $isDisplayMode ? 'Estimator ' . ($product['title'] ?? 'Paket Display A3+') : 'Digital Print A3+ Estimator' }}</span>
            <span class="text-xs px-2.5 py-0.5 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20">
                {{ $isDisplayMode ? 'Display & Stationery' : 'Digital Sheet A3+' }}
            </span>
        </p>
        <p class="text-xs text-zinc-400 tracking-widest mb-1">
            {{ $isDisplayMode ? 'Kalkulasi paket cetak otomatis termasuk Box dan finishing potong presisi.' : 'Kalkulasi cetak digital A3+ otomatis berdasarkan spesifikasi kertas dan finishing pilihan Anda.' }}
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
            {{-- Parameter Internal Terkunci untuk User --}}
            <input type="hidden" id="a3_location_id" name="location_id" value="{{ $purwakartaLocationId ?? 54 }}">
            <input type="hidden" id="a3_price_type" name="price_type" value="general">
            <input type="hidden" id="a3_category_id" name="category_id" value="{{ $estimator['categoryId'] ?? '' }}">
            <input type="hidden" id="a3_is_display" value="{{ $isDisplayMode ? '1' : '0' }}">
            <input type="hidden" id="a3_display_product_id" name="display_product_id" value="{{ $estimator['displayProductId'] ?? '' }}">

            <!-- Mode Produksi -->
            <div class="sm:col-span-2" @if($isDisplayMode) style="display: none;" @endif>
                <label for="a3_production_mode"
                    class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                    Mode Produksi <span class="text-red-500">*</span>
                </label>
                <select id="a3_production_mode" name="production_mode" required class="estimator-choice-source">
                    @if($isDisplayMode)
                        <option value="display" selected>Paket Display</option>
                    @else
                        <option value="">Pilih Mode Produksi...</option>
                        <option value="layout">Hitung Layout (Otomatis Muat per Lembar A3+)</option>
                        <option value="direct">Cetak Langsung per Lembar (Direct Sheet)</option>
                    @endif
                </select>
            </div>

            <!-- Header Spesifikasi Cetak -->
            <div class="sm:col-span-2 mt-2">
                <h4 class="text-sm font-semibold text-zinc-900 dark:text-white mb-1">
                    {{ $isDisplayMode ? 'Pilihan Bahan & Sisi Cetak' : 'Spesifikasi Cetak' }}
                </h4>
            </div>

            {{-- Warna Cetak Otomatis (Hidden): Kategori == 'BW' -> bw, Kategori != 'BW' -> fc --}}
            <input type="hidden" id="a3_print_color" name="print_color" value="{{ $defaultColor }}">

            <!-- Sisi Cetak -->
            @if ($isStickerCategory)
                {{-- Kategori Sticker Digital A3+: Sisi cetak terkunci otomatis 1 sisi (tidak tersedia 2 sisi) --}}
                <input type="hidden" id="a3_print_side" name="print_side" value="1">
            @else
                <div class="sm:col-span-2">
                    <label for="a3_print_side"
                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                        Sisi Cetak <span class="text-red-500">*</span>
                    </label>
                    <select id="a3_print_side" name="print_side" required class="estimator-choice-source">
                        <option value="">Pilih Sisi Cetak...</option>
                        <option value="1">1 Sisi</option>
                        <option value="2">2 Sisi (Bolak-Balik)</option>
                    </select>
                </div>
            @endif

            <!-- Material Kertas / Stiker / Komponen Display -->
            <div class="sm:col-span-2">
                <label for="a3_material_id"
                    class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                    {{ $isDisplayMode ? 'Pilihan Bahan & Finishing' : 'Material Kertas / Stiker' }} <span class="text-red-500">*</span>
                </label>
                <select id="a3_material_id" name="material_id" required class="estimator-choice-source">
                    <option value="">{{ $isDisplayMode ? 'Pilih varian bahan...' : 'Pilih material...' }}</option>
                    @foreach ($a3Materials ?? [] as $m)
                        <option value="{{ $m->id }}">
                            {{ $m->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($isDisplayMode)
                <!-- Mode Display Fields (Paket / Box) -->
                <div id="a3DisplayContainer" class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="a3_display_qty"
                            class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                            Jumlah Paket ({{ $estimator['packageUnit'] ?? 'Box' }}) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="a3_display_qty" min="1" step="1" value="1" required
                            class="w-full bg-white dark:bg-zinc-850 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3">
                        <small class="text-xs text-zinc-400 mt-1 block">
                            1 {{ $estimator['packageUnit'] ?? 'Box' }} = {{ $estimator['packageQty'] ?? 100 }} pcs (kebutuhan cetak {{ $estimator['sheetQty'] ?? 4 }} lembar A3+).
                        </small>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                            Informasi Cetak Paket
                        </label>
                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-white/5 p-3 text-xs space-y-1.5">
                            <div class="flex justify-between">
                                <span class="text-zinc-500 dark:text-zinc-400">Total pcs:</span>
                                <strong id="a3DisplayPackagePcs" class="text-zinc-900 dark:text-white">{{ $estimator['packageQty'] ?? 100 }} pcs</strong>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-500 dark:text-zinc-400">Kebutuhan lembar:</span>
                                <strong id="a3DisplayTotalSheets" class="text-accent font-semibold">{{ $estimator['sheetQty'] ?? 4 }} Lembar A3+</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Mode Layout Fields -->
                <div id="a3LayoutContainer" class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-5" style="display: none;">
                    <div>
                        <label for="a3_length"
                            class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                            Panjang Jadi (cm) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" id="a3_length" name="length" min="0.1" step="0.1" value="9" required
                                class="w-full bg-white dark:bg-zinc-850 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 pr-12">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-zinc-500">cm</span>
                        </div>
                    </div>

                    <div>
                        <label for="a3_width"
                            class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                            Lebar Jadi (cm) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" id="a3_width" name="width" min="0.1" step="0.1" value="5.5" required
                                class="w-full bg-white dark:bg-zinc-850 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 pr-12">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-zinc-500">cm</span>
                        </div>
                    </div>

                    <div>
                        <label for="a3_qty"
                            class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                            Jumlah Produk Jadi (pcs) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="a3_qty" name="qty" min="1" step="1" value="100" required
                            class="w-full bg-white dark:bg-zinc-850 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                            Hasil Imposisi Lembar
                        </label>
                        <div class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-white/5 p-3 text-xs space-y-1.5">
                            <div class="flex justify-between">
                                <span class="text-zinc-500 dark:text-zinc-400">Muat per lembar:</span>
                                <strong id="a3ImpositionUp" class="text-zinc-900 dark:text-white">—</strong>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-500 dark:text-zinc-400">Kebutuhan lembar A3+:</span>
                                <strong id="a3ImpositionSheets" class="text-accent font-semibold">—</strong>
                            </div>
                            <div id="a3ImpositionGapNote" class="text-[11px] text-accent pt-0.5 hidden"></div>
                        </div>
                    </div>
                </div>

                <!-- Mode Direct Sheet Fields (Hidden by Default) -->
                <div id="a3DirectContainer" class="sm:col-span-2" style="display: none;">
                    <label for="a3_sheet_qty"
                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                        Jumlah Lembar Cetak A3+ <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="a3_sheet_qty" name="sheet_qty" min="1" step="1" value="10"
                        class="w-full bg-white dark:bg-zinc-850 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3">
                    <small class="text-xs text-zinc-400 mt-1 block">Cetak langsung di lembar ukuran standar A3+ (32.5 × 48.5 cm).</small>
                </div>
            @endif

            @if ($isDisplayMode)
                <!-- Finishing Info untuk Display -->
                <div class="sm:col-span-2 p-3.5 rounded-xl border border-emerald-500/20 bg-emerald-500/5 text-xs text-emerald-700 dark:text-emerald-400 flex items-center gap-2.5">
                    <i class="bi bi-check-circle-fill text-base shrink-0"></i>
                    <span>
                        Paket sudah <strong>termasuk Finishing Potong (Die Cut)</strong> dan <strong>Box Kartu Nama</strong>. Pilihan laminasi terintegrasi langsung pada varian bahan.
                    </span>
                </div>
            @else
                <!-- Header Finishing -->
                <div class="sm:col-span-2 mt-2">
                    <h4 class="text-sm font-semibold text-zinc-900 dark:text-white mb-1">
                        Finishing &amp; Pemotongan
                    </h4>
                </div>

                <!-- Finishing Laminasi -->
                <div>
                    <label for="a3_lamination_type"
                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                        Finishing Laminasi
                    </label>
                    <select id="a3_lamination_type" name="lamination_type" class="estimator-choice-source">
                        <option value="">Pilih Laminasi...</option>
                        <option value="none">Tanpa Laminasi</option>
                        @foreach ($a3Laminations ?? [] as $lam)
                            <option value="{{ $lam->id }}_1">{{ $lam->name }} (1 Sisi)</option>
                            <option value="{{ $lam->id }}_2">{{ $lam->name }} (2 Sisi)</option>
                        @endforeach
                    </select>
                </div>

                <!-- Finishing Cutting / Jasa Potong -->
                <div>
                    <label for="a3_cutting_type"
                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                        Finishing Cutting / Jasa Potong
                    </label>
                    <select id="a3_cutting_type" name="cutting_type" class="estimator-choice-source">
                        <option value="" data-gap-cm="0">Pilih Cutting...</option>
                        <option value="none" data-gap-cm="0" data-cutting-label="Tanpa Cutting">Tanpa Cutting</option>
                        @foreach ($a3Cuttings ?? [] as $cut)
                            @php
                                $lowerName = strtolower(trim($cut->name));
                                $isPotong = ($lowerName === 'potong');
                                $desc = '';
                                if ($isPotong) {
                                    $desc = ' Lurus (Guillotine)';
                                } elseif (str_contains($lowerName, 'kiss')) {
                                    $desc = ' (Stiker Setengah Putus)';
                                } elseif (str_contains($lowerName, 'die')) {
                                    $desc = ' (Stiker Putus)';
                                } elseif (str_contains($lowerName, 'perforasi')) {
                                    $desc = ' (Garis Cacah)';
                                }
                                $val = $isPotong ? 'potong' : $cut->id;
                                $gapCm = $isPotong ? 0.0 : \App\Support\A3PlusImposition::gapCmFromName($cut->name);
                            @endphp
                            <option value="{{ $val }}" data-gap-cm="{{ $gapCm }}" data-cutting-label="{{ $cut->name }}">{{ $cut->name }}{{ $desc }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Potong Size Override (Muncul jika potong dipilih) -->
                <div id="a3PotongOverrideField" class="sm:col-span-2" style="display: none;">
                    <label for="a3_potong_size_override"
                        class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                        Kategori Ukuran Potong
                    </label>
                    <select id="a3_potong_size_override" name="potong_size_override" class="estimator-choice-source">
                        <option value="" selected>Otomatis (Berdasarkan Ukuran Produk)</option>
                        <option value="A3">A3 (Besar / 29.7 × 42 cm)</option>
                        <option value="A4">A4 (Standar / 21 × 29.7 cm)</option>
                        <option value="A5">A5 (Sedang / 14.8 × 21 cm)</option>
                        <option value="<=A6">≤ A6 (Kecil / Kartu Nama)</option>
                    </select>
                </div>
            @endif

            <!-- Kode Promo -->
            <div class="sm:col-span-2">
                <label for="a3_promo_code"
                    class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                    Kode Promo <span class="font-normal">(opsional)</span>
                </label>
                <div class="flex flex-wrap gap-2">
                    <input type="text" id="a3_promo_code" name="promo_code" maxlength="30"
                        autocomplete="off" autocapitalize="characters" spellcheck="false"
                        placeholder="Masukkan kode promo" aria-describedby="a3PromoCodeStatus"
                        class="min-w-0 flex-1 bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3">
                    <button type="button" id="a3ApplyPromoCode"
                        class="rounded-xl bg-accent px-4 py-3 text-sm font-medium text-white">Terapkan</button>
                    <button type="button" id="a3RemovePromoCode"
                        class="rounded-xl border border-zinc-300 dark:border-zinc-700 px-4 py-3 text-sm text-zinc-700 dark:text-zinc-300"
                        hidden>Hapus</button>
                </div>
                <p id="a3PromoCodeStatus" class="mt-2 text-xs text-zinc-500 dark:text-zinc-400" aria-live="polite">
                    Diskon dihitung dari master promo setelah kode diterapkan.
                </p>
            </div>
        </div>

        <!-- =========================
             RIGHT SUMMARY (PRICE SUMMARY)
        ========================== -->
        <div class="h-fit rounded-2xl p-5 border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-white/5 space-y-4">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-zinc-200 dark:border-zinc-800">
                <div class="min-w-0">
                    <p class="font-semibold text-zinc-900 dark:text-white text-base">Estimasi Harga</p>
                    <p class="text-xs text-zinc-400 mt-0.5 truncate">Kalkulasi lembar &amp; finishing</p>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20 flex items-center gap-1 shrink-0 whitespace-nowrap">
                    <i class="bi bi-shield-check"></i> Harga Pasti
                </span>
            </div>

            <p id="a3EstimateStatus" class="text-xs text-zinc-400 mt-2" aria-live="polite">
                {{ $isDisplayMode ? 'Pilih varian bahan dan sisi cetak untuk melihat estimasi.' : 'Pilih spesifikasi cetak dan material untuk melihat estimasi.' }}
            </p>

            <div id="a3EstimateBreakdown" class="mt-6 space-y-3" hidden>
                <!-- Cetak A3+ / Paket Display -->
                <div class="flex justify-between gap-4">
                    <div class="min-w-0">
                        <span id="a3EstimatePrintLabel" class="block text-sm text-zinc-500 dark:text-zinc-400">
                            Cetak Digital A3+
                        </span>
                        <span id="a3EstimatePrintMeta" class="block text-xs text-zinc-400 mt-1"></span>
                    </div>
                    <span id="a3EstimatePrintAmount" class="shrink-0 text-sm text-zinc-700 dark:text-zinc-200">
                        Rp 0
                    </span>
                </div>

                <!-- Laminasi -->
                <div id="a3EstimateLaminationRow" class="flex justify-between gap-4" hidden>
                    <div class="min-w-0">
                        <span id="a3EstimateLaminationLabel" class="block text-sm text-zinc-500 dark:text-zinc-400">
                            Laminasi
                        </span>
                        <span id="a3EstimateLaminationMeta" class="block text-xs text-zinc-400 mt-1"></span>
                    </div>
                    <span id="a3EstimateLaminationAmount" class="shrink-0 text-sm text-zinc-700 dark:text-zinc-200">
                        Rp 0
                    </span>
                </div>

                <!-- Cutting -->
                <div id="a3EstimateCuttingRow" class="flex justify-between gap-4" hidden>
                    <div class="min-w-0">
                        <span id="a3EstimateCuttingLabel" class="block text-sm text-zinc-500 dark:text-zinc-400">
                            Cutting / Potong
                        </span>
                        <span id="a3EstimateCuttingMeta" class="block text-xs text-zinc-400 mt-1"></span>
                    </div>
                    <span id="a3EstimateCuttingAmount" class="shrink-0 text-sm text-zinc-700 dark:text-zinc-200">
                        Rp 0
                    </span>
                </div>

                <!-- Finishing Paket Display -->
                <div id="a3EstimateDisplayFinishingRow" class="flex justify-between gap-4" hidden>
                    <div class="min-w-0">
                        <span id="a3EstimateDisplayFinishingLabel" class="block text-sm text-zinc-500 dark:text-zinc-400">
                            Finishing Paket (Termasuk)
                        </span>
                        <span id="a3EstimateDisplayFinishingMeta" class="block text-xs text-zinc-400 mt-1"></span>
                    </div>
                    <span id="a3EstimateDisplayFinishingAmount" class="shrink-0 text-sm text-zinc-700 dark:text-zinc-200">
                        Termasuk
                    </span>
                </div>

                <!-- Diskon Promo -->
                <div id="a3EstimateDiscountRow" class="flex justify-between gap-4" hidden>
                    <span id="a3EstimateDiscountLabel" class="text-sm text-zinc-500 dark:text-zinc-400">
                        Diskon
                    </span>
                    <span id="a3EstimateDiscountAmount" class="text-sm text-zinc-700 dark:text-zinc-200">
                        Rp 0
                    </span>
                </div>

                <!-- Pembulatan -->
                <div id="a3EstimateRoundingRow" class="flex justify-between gap-4" hidden>
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">
                        Pembulatan ke atas (Rp 1.000)
                    </span>
                    <span id="a3EstimateRoundingAmount" class="text-sm text-zinc-700 dark:text-zinc-200">
                        Rp 0
                    </span>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-zinc-200 dark:border-zinc-700 my-5"></div>

            @if (!$isDisplayMode)
                <!-- Preview Layout A3+ Trigger (Hanya tampil pada mode Hitung Layout) -->
                <div id="userA3LayoutPreviewBox" class="space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">
                            Preview Layout A3+
                        </span>
                        <span id="userA3LayoutPreviewMeta" class="text-[11px] font-semibold text-accent">
                            32.5 &times; 48.5 cm
                        </span>
                    </div>
                    <button type="button" id="btnUserA3LayoutPreview"
                        class="group w-full rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-2.5 text-left transition hover:border-accent dark:hover:border-accent disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                        <canvas id="userA3LayoutPreviewThumbnail" width="900" height="600"
                            class="w-full h-auto rounded-lg block" aria-hidden="true"></canvas>
                        <div class="mt-2 flex items-center justify-between gap-2 text-xs">
                            <span id="userA3LayoutPreviewTriggerLabel"
                                class="text-zinc-600 dark:text-[#9fb0d0] truncate">
                                Lengkapi ukuran untuk melihat preview
                            </span>
                            <span class="inline-flex items-center gap-1 font-semibold text-accent shrink-0">
                                <i class="bi bi-arrows-angle-expand"></i>
                                <span>Perbesar</span>
                            </span>
                        </div>
                    </button>
                </div>

                <!-- Divider -->
                <div id="userA3LayoutPreviewDivider" class="border-t border-zinc-200 dark:border-zinc-700 my-4"></div>
            @endif

            <!-- Total Estimasi -->
            <div>
                <p class="text-xs text-zinc-400">
                    Total Estimasi
                </p>
                <p id="a3EstimateGrandTotal" class="mt-2 text-2xl font-bold text-zinc-900 dark:text-white">
                    —
                </p>
                <p id="a3EstimatePerPcs" class="text-xs text-zinc-400 mt-1"></p>
            </div>

            <!-- Tombol Lanjutkan Pesanan WhatsApp -->
            <button type="button" id="a3ContinueOrderButton" disabled
                class="w-full mt-6 py-3 rounded-xl bg-accent text-white text-sm font-medium hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed transition-opacity">
                Lanjutkan Pesanan →
            </button>

            <!-- Tombol Tambahkan ke Keranjang -->
            <button type="button"
                @click="
                    isInBasket(@js($product['basketItem']['id']))
                        ? removeFromBasket(@js($product['basketItem']['id']))
                        : addToBasket(@js($product['basketItem']))
                "
                class="w-full mt-3 py-3 rounded-xl text-white cart-button text-sm font-medium hover:opacity-90 transition-opacity duration-200 flex items-center justify-center gap-2">
                <template x-if="!isInBasket(@js($product['basketItem']['id']))">
                    <span class="flex items-center justify-center gap-2">
                        Tambahkan ke Keranjang
                        <i class="bi bi-cart-plus"></i>
                    </span>
                </template>
                <template x-if="isInBasket(@js($product['basketItem']['id']))">
                    <span class="flex items-center justify-center gap-2">
                        Hapus dari Keranjang
                        <i class="bi bi-cart-x"></i>
                    </span>
                </template>
            </button>
        </div>
    </div>

    <!-- Catatan -->
    <p class="text-xs text-zinc-400 dark:text-zinc-500 mt-2">
        * Harga yang ditampilkan merupakan estimasi sementara dan dapat berubah sesuai konfigurasi produksi.
    </p>

    @if (!$isDisplayMode)
        <!-- MODAL: PREVIEW LAYOUT CETAK A3+ (USER) -->
        <div id="modalUserA3LayoutPreview" aria-hidden="true" style="display: none;"
            class="fixed inset-0 z-[999] bg-black/60 dark:bg-[#0b162c]/85 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5">
            <div role="dialog" aria-modal="true" aria-labelledby="userA3LayoutPreviewTitle"
                class="w-full max-w-4xl max-h-[90vh] flex flex-col rounded-2xl border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#16294d] text-zinc-900 dark:text-white shadow-2xl overflow-hidden">

                <!-- Modal Header -->
                <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-zinc-200 dark:border-[#2e4c84]">
                    <div class="min-w-0">
                        <span class="block text-[11px] font-bold tracking-wider uppercase text-accent">
                            Visualisasi Imposisi A3+
                        </span>
                        <h3 id="userA3LayoutPreviewTitle" class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white mt-0.5">
                            Preview Layout Lembar A3+
                        </h3>
                        <p id="userA3LayoutPreviewSubtitle" class="text-xs text-zinc-500 dark:text-[#9fb0d0] mt-0.5">
                            Ukuran kertas 32.5 &times; 48.5 cm (area cetak efektif 31.5 &times; 47.5 cm).
                        </p>
                    </div>
                    <button type="button" data-close-user-a3-preview aria-label="Tutup Preview"
                        class="p-2 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-zinc-100 dark:bg-[#1d3563] text-zinc-700 dark:text-white hover:bg-red-500 hover:text-white hover:border-red-500 transition cursor-pointer shrink-0">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-4 sm:p-5 overflow-y-auto space-y-4">
                    <!-- Mode & Info Bar -->
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="inline-flex rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-1 gap-1">
                            <button type="button" data-user-a3-preview-mode="slider" aria-pressed="true"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer">
                                Slider Per Lembar
                            </button>
                            <button type="button" data-user-a3-preview-mode="vertical" aria-pressed="false"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer">
                                Semua Lembar
                            </button>
                        </div>

                        <div id="userA3LayoutPreviewLegend" class="flex flex-wrap items-center gap-2 text-xs"></div>
                    </div>

                    <!-- Slider View -->
                    <div id="userA3LayoutPreviewSlider" class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" id="btnUserA3PreviewPrev"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white disabled:opacity-40 disabled:cursor-not-allowed hover:border-accent transition cursor-pointer">
                                <i class="bi bi-chevron-left"></i>
                                <span>Sebelumnya</span>
                            </button>
                            <span id="userA3LayoutPreviewPageLabel" class="text-xs font-semibold text-zinc-600 dark:text-[#9fb0d0]">
                                Lembar 1 dari 1
                            </span>
                            <button type="button" id="btnUserA3PreviewNext"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white disabled:opacity-40 disabled:cursor-not-allowed hover:border-accent transition cursor-pointer">
                                <span>Berikutnya</span>
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>

                        <div class="rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-transparent p-3">
                            <canvas id="userA3LayoutPreviewLarge" width="1200" height="800"
                                class="w-full h-auto rounded-lg block" aria-label="Visualisasi layout lembar A3+"></canvas>
                        </div>
                    </div>

                    <!-- Vertical View -->
                    <div id="userA3LayoutPreviewVertical" style="display: none;" class="space-y-3 max-h-[55vh] overflow-y-auto pr-1"></div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-between gap-3 px-5 py-3 border-t border-zinc-200 dark:border-[#2e4c84] bg-zinc-50 dark:bg-[#0f1d38]/70">
                    <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0]">
                        Setiap kotak menunjukkan posisi potongan produk pada lembar A3+.
                    </p>
                    <button type="button" data-close-user-a3-preview
                        class="px-4 py-2 rounded-xl border border-zinc-300 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white hover:border-accent transition cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

