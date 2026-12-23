{{-- =====================================================================
     BROSUR & FLYER ESTIMATOR (VERSI USER / CUSTOMER - MULTI-ITEM)
     ===================================================================== --}}
<div class="estimator reveal d2 grid grid-cols-1 gap-4 py-8 border-t border-b border-zinc-100 dark:border-zinc-900"
    style="margin-top: 20px; border-bottom: none !important;">

    <!-- =========================
         HEADER
    ========================== -->
    <div>
        <p class="font-medium text-zinc-900 dark:text-white text-lg flex flex-wrap items-center gap-2">
            <span>Estimator Brosur &amp; Flyer</span>
            <span class="text-xs px-2.5 py-0.5 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20">Digital &amp; Offset</span>
        </p>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 tracking-wide mt-1">
            Kalkulasi instan untuk kebutuhan cetak cepat (100–500 lembar) maupun cetak massal (1–10+ rim) dengan jaminan harga terbaik.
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

            {{-- 1. Pilihan Ukuran Brosur --}}
            <div class="sm:col-span-2 space-y-2.5 estimator-material-wrap">
                <div class="flex items-center justify-between gap-2">
                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        1. Ukuran Brosur <span class="text-red-500">*</span>
                    </label>
                    <span class="text-[11px] font-medium text-zinc-400 dark:text-[#9fb0d0]">
                        {{ ($brochureProducts ?? collect())->count() }} pilihan ukuran
                    </span>
                </div>
                <div class="rounded-2xl border border-zinc-200/90 dark:border-white/10 bg-zinc-50/70 dark:bg-white/[0.03] p-3 sm:p-4 space-y-3">
                    <div class="flex items-center justify-end pb-2.5 border-b border-zinc-200/80 dark:border-white/10">
                        <div class="relative w-full sm:w-56">
                            <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-zinc-400 pointer-events-none"></i>
                            <input type="text" autocomplete="off" placeholder="Cari ukuran brosur..."
                                data-choice-search="#brosurProductButtons"
                                style="padding-left: 2.25rem !important; padding-right: 2rem !important;"
                                class="w-full h-9 py-1.5 rounded-xl text-xs bg-white dark:bg-white/[0.06] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400 focus:outline-none focus:border-accent transition">
                        </div>
                    </div>
                    <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5" id="brosurProductButtons">
                    @foreach ($brochureProducts ?? [] as $prod)
                        <button type="button" class="estimator-choice-button brosur-choice-prod"
                            data-product-id="{{ $prod->id }}"
                            data-product-name="{{ $prod->product_name }}"
                            data-size="{{ $prod->final_length }} × {{ $prod->final_width }} cm"
                            aria-checked="{{ $loop->first ? 'true' : 'false' }}">
                            <div class="font-semibold text-sm">{{ $prod->product_name }}</div>
                            <div class="text-[11px] text-zinc-400 opacity-90">{{ $prod->final_length }} × {{ $prod->final_width }} cm</div>
                        </button>
                    @endforeach
                    </div>
                </div>
            </div>

            {{-- 2. Pilihan Kertas / Bahan --}}
            <div class="sm:col-span-2 space-y-2.5 estimator-material-wrap">
                <div class="flex items-center justify-between gap-2">
                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        2. Pilihan Kertas / Bahan <span class="text-red-500">*</span>
                    </label>
                    <span class="text-[11px] font-medium text-zinc-400 dark:text-[#9fb0d0]">
                        {{ ($brochureMaterials ?? collect())->count() }} pilihan bahan
                    </span>
                </div>
                <div class="rounded-2xl border border-zinc-200/90 dark:border-white/10 bg-zinc-50/70 dark:bg-white/[0.03] p-3 sm:p-4 space-y-3">
                    <div class="flex items-center justify-end pb-2.5 border-b border-zinc-200/80 dark:border-white/10">
                        <div class="relative w-full sm:w-56">
                            <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-zinc-400 pointer-events-none"></i>
                            <input type="text" autocomplete="off" placeholder="Cari bahan kertas..."
                                data-choice-search="#brosurMaterialButtons"
                                style="padding-left: 2.25rem !important; padding-right: 2rem !important;"
                                class="w-full h-9 py-1.5 rounded-xl text-xs bg-white dark:bg-white/[0.06] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400 focus:outline-none focus:border-accent transition">
                        </div>
                    </div>
                    <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5" id="brosurMaterialButtons">
                    @foreach ($brochureMaterials ?? [] as $mat)
                        <button type="button" class="estimator-choice-button brosur-choice-mat"
                            data-material-id="{{ $mat->id }}"
                            data-material-name="{{ $mat->material_name }}"
                            aria-checked="{{ $loop->first ? 'true' : 'false' }}">
                            <div class="font-semibold text-sm">{{ $mat->material_name }}</div>
                            <div class="text-[11px] text-zinc-400 opacity-90">
                                @if(str_contains(strtolower($mat->material_name), '120'))
                                    Standar flyer promosi hemat &amp; licin
                                @elseif(str_contains(strtolower($mat->material_name), '150'))
                                    Lebih tebal, premium &amp; mengkilap
                                @else
                                    Kertas HVS doff halus
                                @endif
                            </div>
                        </button>
                    @endforeach
                    </div>
                </div>
            </div>

            {{-- 3. Sisi Cetak --}}
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-2">
                    3. Sisi Cetak <span class="text-red-500">*</span>
                </label>
                <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-2 gap-2.5" id="brosurSidesButtons">
                    <button type="button" class="estimator-choice-button brosur-choice-side"
                        data-side="1" aria-checked="true">
                        <div class="font-semibold text-sm">1 Sisi (1 Muka)</div>
                        <div class="text-[11px] text-zinc-400 opacity-90">Full Color tampak depan</div>
                    </button>
                    <button type="button" class="estimator-choice-button brosur-choice-side"
                        data-side="2" aria-checked="false">
                        <div class="font-semibold text-sm">2 Sisi (Bolak-Balik)</div>
                        <div class="text-[11px] text-zinc-400 opacity-90">Full Color depan &amp; belakang</div>
                    </button>
                </div>
            </div>

            {{-- 4. Pilihan Kuantitas --}}
            <div class="sm:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        4. Kuantitas Cetak <span class="text-red-500">*</span>
                    </label>
                    <span id="brosurQtyMeta" class="text-xs font-medium text-accent"></span>
                </div>

                {{-- Quick Buttons --}}
                <div class="flex flex-wrap gap-2 mb-3">
                    <button type="button" class="brosur-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="100" data-type="pieces">
                        100 Lembar
                    </button>
                    <button type="button" class="brosur-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors is-active cursor-pointer"
                        data-qty="500" data-type="pieces">
                        500 Lembar (1 Rim)
                    </button>
                    <button type="button" class="brosur-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="2" data-type="rims">
                        2 Rim (1.000 lbr)
                    </button>
                    <button type="button" class="brosur-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="3" data-type="rims">
                        3 Rim (1.500 lbr)
                    </button>
                    <button type="button" class="brosur-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="5" data-type="rims">
                        5 Rim (2.500 lbr)
                    </button>
                    <button type="button" class="brosur-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="10" data-type="rims">
                        10 Rim (5.000 lbr)
                    </button>
                </div>

                {{-- Input Kustom --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="relative">
                        <input type="number" id="brosurQuantityInput" min="100" step="50" value="500"
                            class="w-full bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 pr-16 focus:border-accent focus:ring-1 focus:ring-accent">
                        <span id="brosurUnitLabel" class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-zinc-500 font-semibold">Lembar</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" id="brosurToggleUnit" class="text-xs text-zinc-500 dark:text-zinc-400 hover:text-accent underline transition-colors cursor-pointer">
                            Ganti satuan ke Rim / Lembar
                        </button>
                    </div>
                </div>
            </div>

            {{-- 5. Smart Production Badge (Info Otomatis) --}}
            <div class="sm:col-span-2">
                <div id="brosurMethodBadge" class="p-4 rounded-xl border border-accent/25 bg-accent/5">
                    <div class="text-xs leading-relaxed">
                        <strong id="brosurMethodTitle" class="text-zinc-900 dark:text-white font-semibold block mb-0.5">
                            Metode Cetak: Digital Print A3+
                        </strong>
                        <span id="brosurMethodDesc" class="text-zinc-600 dark:text-zinc-400">
                            Dicetak dengan mesin digital print warna tajam beresolusi tinggi, siap cepat dalam 1-2 hari kerja.
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kode Promo -->
            <div class="sm:col-span-2 mt-2 pt-4 border-t border-zinc-200 dark:border-zinc-800">
                <label for="brosur_promo_code"
                    class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                    Kode Promo <span class="font-normal">(opsional)</span>
                </label>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative flex-1 min-w-[180px]">
                        <input type="text" id="brosur_promo_code" name="promo_code" maxlength="30"
                            autocomplete="off" autocapitalize="characters" spellcheck="false"
                            placeholder="Masukkan kode promo (contoh: S4KTI-PANCA5IL4)" aria-describedby="brosurPromoCodeStatus"
                            class="w-full bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-2.5 focus:border-accent focus:ring-1 focus:ring-accent">
                    </div>
                    <button type="button" id="brosurApplyPromoCode"
                        class="shrink-0 rounded-xl bg-accent px-5 py-2.5 text-sm font-medium text-white hover:opacity-90 transition-opacity cursor-pointer">
                        Terapkan
                    </button>
                    <button type="button" id="brosurRemovePromoCode"
                        class="shrink-0 rounded-xl border border-zinc-300 dark:border-zinc-700 px-4 py-2.5 text-sm text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors cursor-pointer"
                        hidden>
                        Hapus
                    </button>
                </div>
                <p id="brosurPromoCodeStatus" class="mt-2 text-xs text-zinc-500 dark:text-zinc-400" aria-live="polite">
                    Diskon dihitung dari master promo setelah kode diterapkan.
                </p>
            </div>

        </div>

        <!-- =========================
             RIGHT SUMMARY (PRICE SUMMARY & MULTI-ITEM QUEUE)
        ========================== -->
        <div class="h-fit rounded-2xl p-5 border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/[0.03] space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-zinc-200 dark:border-white/10">
                <div class="min-w-0">
                    <p class="font-semibold text-zinc-900 dark:text-white text-base">Estimasi Harga</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Kalkulasi kuantitas &amp; spesifikasi</p>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20 inline-flex items-center gap-1 shrink-0 whitespace-nowrap">
                    <i class="bi bi-shield-check"></i> Harga Pasti
                </span>
            </div>

            <div id="brosurEstimateLoading" class="text-xs text-zinc-400 mt-2 flex items-center gap-2" style="display: none;">
                <span class="inline-block animate-spin">⏳</span>
                <span>Menghitung estimasi harga terbaik...</span>
            </div>

            <!-- BREAKDOWN ITEM AKTIF -->
            <div id="brosurEstimateBreakdown" class="mt-4 space-y-2.5">
                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Ukuran Brosur:</span>
                    <strong id="brosurSummarySize" class="text-zinc-800 dark:text-zinc-200 text-right break-words">-</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Kertas / Gramatur:</span>
                    <strong id="brosurSummaryMaterial" class="text-zinc-800 dark:text-zinc-200 text-right break-words">-</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Sisi Cetak:</span>
                    <strong id="brosurSummarySides" class="text-zinc-800 dark:text-zinc-200 text-right">-</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Jumlah Cetak:</span>
                    <strong id="brosurSummaryQty" class="text-zinc-800 dark:text-zinc-200 text-right">-</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs pt-1.5 border-t border-zinc-200/70 dark:border-white/10">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Harga Satuan / Lembar:</span>
                    <strong id="brosurSummaryUnitPrice" class="text-accent font-semibold text-right whitespace-nowrap">-</strong>
                </div>

                <!-- Subtotal Item Ini & Tombol Tambah ke Daftar Item (Multi-Item Brosur) -->
                <div class="pt-3 border-t border-dashed border-zinc-200 dark:border-white/10 space-y-2.5">
                    <div class="flex flex-wrap justify-between items-center gap-2 text-xs">
                        <span class="text-zinc-500 dark:text-zinc-400">Subtotal Item Ini:</span>
                        <strong id="brosurActiveItemSubtotal" class="text-sm text-zinc-900 dark:text-white font-bold whitespace-nowrap">Rp 0</strong>
                    </div>

                    <button type="button" id="btnAddUserBrosurItemToQueue" disabled
                        class="w-full py-2.5 px-3 rounded-xl text-xs font-semibold text-accent bg-accent/10 hover:bg-accent/20 border border-dashed border-accent/50 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-1.5 transition cursor-pointer">
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>Tambah ke Daftar Item Pesanan</span>
                    </button>
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 text-center leading-relaxed">
                        Ingin memesan beberapa variasi ukuran, bahan, atau sisi cetak brosur sekaligus? Klik tombol di atas.
                    </p>
                </div>
            </div>

            <!-- DAFTAR ITEM PESANAN GABUNGAN (MULTI-ITEM BROSUR) -->
            <div id="brosurUserQueuePanel" class="rounded-xl border border-zinc-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.04] p-3.5 space-y-3" hidden>
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-dashed border-zinc-200 dark:border-white/10">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-zinc-900 dark:text-white">
                            <i class="bi bi-bag-check-fill text-accent"></i>
                            <span>Daftar Item Pesanan</span>
                        </span>
                        <span id="brosurUserQueueCountBadge"
                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-accent/15 text-accent whitespace-nowrap">
                            0 Item
                        </span>
                    </div>
                    <button type="button" id="btnClearUserBrosurQueue"
                        class="text-[11px] font-semibold text-red-500 hover:text-red-400 hover:underline cursor-pointer whitespace-nowrap">
                        Kosongkan
                    </button>
                </div>

                <div id="brosurUserQueueList" class="space-y-2.5 max-h-72 overflow-y-auto pr-0.5"></div>

                <div class="pt-2.5 border-t border-zinc-200 dark:border-white/10 flex flex-wrap justify-between items-center gap-2 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400">
                        Subtotal Gabungan (<span id="brosurUserQueueTotalPcs">0 Lbr</span>):
                    </span>
                    <strong id="brosurUserQueueSubtotal" class="text-sm text-zinc-900 dark:text-white font-bold whitespace-nowrap">
                        Rp 0
                    </strong>
                </div>
            </div>

            <!-- Rincian Biaya & Diskon Promo (Global) -->
            <div id="brosurDiscountSummarySection" class="mt-3 space-y-1.5 text-xs border-t border-zinc-200/70 dark:border-white/10 pt-3" style="display: none;">
                <div id="brosurEstimateSubtotalRow" class="flex justify-between gap-2 text-zinc-500 dark:text-zinc-400">
                    <span>Subtotal:</span>
                    <strong id="brosurEstimateSubtotal" class="text-zinc-700 dark:text-zinc-300 font-medium whitespace-nowrap">Rp 0</strong>
                </div>
                <div id="brosurEstimateDiscountRow" class="flex justify-between gap-2 text-emerald-600 dark:text-emerald-400 font-medium">
                    <span id="brosurEstimateDiscountLabel">Diskon Promo:</span>
                    <strong id="brosurEstimateDiscountAmount" class="whitespace-nowrap">- Rp 0</strong>
                </div>
                <div id="brosurEstimateRoundingRow" class="flex justify-between gap-2 text-zinc-400 text-[11px]" style="display: none;">
                    <span>Pembulatan ke atas (Rp 1.000):</span>
                    <span id="brosurEstimateRoundingAmount" class="whitespace-nowrap">+ Rp 0</span>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-zinc-200 dark:border-white/10 my-4"></div>

            <!-- Preview Layout Cetak Trigger (Item Aktif) -->
            <div id="userBrosurLayoutPreviewBox" class="space-y-2 mb-4" hidden>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-medium text-zinc-600 dark:text-zinc-300">
                        Preview Layout Item Aktif
                    </span>
                    <span id="userBrosurLayoutPreviewMeta" class="text-[11px] font-semibold text-accent whitespace-nowrap">
                        -
                    </span>
                </div>
                <button type="button" id="btnUserBrosurLayoutPreview"
                    class="group w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.04] p-2.5 text-left transition hover:border-accent dark:hover:border-accent disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                    <svg id="userBrosurLayoutPreviewThumbnail" viewBox="0 0 360 220"
                        class="w-full h-auto rounded-lg block" aria-hidden="true"></svg>
                    <div class="mt-2 flex items-center justify-between gap-2 text-xs">
                        <span id="userBrosurLayoutPreviewTriggerLabel"
                            class="text-zinc-600 dark:text-zinc-400 truncate">
                            Ilustrasi susunan cetak
                        </span>
                        <span class="inline-flex items-center gap-1 font-semibold text-accent shrink-0 whitespace-nowrap">
                            <i class="bi bi-arrows-angle-expand"></i>
                            <span>Perbesar</span>
                        </span>
                    </div>
                </button>
            </div>

            <!-- Total Estimasi -->
            <div>
                <p id="brosurGrandTotalTitle" class="text-xs text-zinc-500 dark:text-zinc-400">
                    Total Harga Estimasi
                </p>
                <p id="brosurEstimateGrandTotal" class="mt-1.5 text-2xl font-bold text-zinc-900 dark:text-white whitespace-nowrap">
                    Rp -
                </p>
                <p id="brosurEstimatePerRim" class="text-xs text-zinc-500 dark:text-zinc-400 mt-1"></p>
            </div>

            <!-- Tombol Lanjutkan Pesanan WhatsApp -->
            <button type="button" id="brosurContinueOrderButton" disabled
                class="w-full mt-6 py-3 px-4 rounded-xl bg-accent text-white text-sm font-medium hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed transition-opacity cursor-pointer">
                <span id="brosurContinueOrderLabel">Lanjutkan Pesanan →</span>
            </button>

            @include('user.partials.catalog_basket_quotation_actions')
        </div>
    </div>

    <!-- Catatan -->
    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-2">
- Harga estimasi sudah termasuk plat CTP / klik cetak, kertas, dan finishing potong lurus jadi.
    </p>

    <!-- MODAL: PREVIEW LAYOUT CETAK BROSUR & FLYER (USER - ITEM AKTIF & PER ITEM DAFTAR PESANAN) -->
    <div id="modalUserBrosurLayoutPreview" aria-hidden="true" style="display: none;"
        class="fixed inset-0 z-[999] bg-black/60 dark:bg-[#0b162c]/85 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5">
        <div role="dialog" aria-modal="true" aria-labelledby="userBrosurLayoutPreviewTitle"
            class="w-full max-w-4xl max-h-[90vh] flex flex-col rounded-2xl border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#16294d] text-zinc-900 dark:text-white shadow-2xl overflow-hidden">

            <!-- Modal Header -->
            <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-zinc-200 dark:border-[#2e4c84]">
                <div class="min-w-0">
                    <span id="userBrosurLayoutModalEyebrow" class="block text-[11px] font-bold tracking-wider uppercase text-accent">
                        Ilustrasi Teknis
                    </span>
                    <h3 id="userBrosurLayoutPreviewTitle" class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white mt-0.5 truncate">
                        Preview Layout Cetak
                    </h3>
                    <p id="userBrosurLayoutModalMeta" class="text-xs text-zinc-500 dark:text-[#9fb0d0] mt-0.5">
                        Susunan produk pada lembar cetak &amp; pemotongan kertas plano.
                    </p>
                </div>
                <button type="button" data-close-user-brosur-preview aria-label="Tutup Preview"
                    class="p-2 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-zinc-100 dark:bg-[#1d3563] text-zinc-700 dark:text-white hover:bg-red-500 hover:text-white hover:border-red-500 transition cursor-pointer shrink-0">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-4 sm:p-5 overflow-y-auto space-y-4">
                <div id="userBrosurLayoutDiagrams" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Diagram 1: Susunan pada lembar cetak -->
                    <section id="userBrosurPressCard" class="rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-zinc-50/70 dark:bg-white/[0.03] p-3.5 space-y-2.5">
                        <div>
                            <strong id="userBrosurPressTitle" class="block text-sm font-bold text-zinc-900 dark:text-white">
                                Susunan pada lembar cetak
                            </strong>
                            <small id="userBrosurPressCaption" class="block text-xs text-zinc-500 dark:text-[#9fb0d0] mt-0.5">-</small>
                        </div>
                        <svg id="userBrosurPressSvg" viewBox="0 0 360 220" class="w-full h-auto block rounded-lg"
                            role="img" aria-label="Ilustrasi susunan produk di lembar cetak"></svg>
                    </section>

                    <!-- Diagram 2: Plano menjadi lembar mesin (khusus Offset) -->
                    <section id="userBrosurPlanoCard" class="rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-zinc-50/70 dark:bg-white/[0.03] p-3.5 space-y-2.5">
                        <div>
                            <strong class="block text-sm font-bold text-zinc-900 dark:text-white">
                                Plano menjadi lembar mesin
                            </strong>
                            <small id="userBrosurPlanoCaption" class="block text-xs text-zinc-500 dark:text-[#9fb0d0] mt-0.5">-</small>
                        </div>
                        <svg id="userBrosurPlanoSvg" viewBox="0 0 360 220" class="w-full h-auto block rounded-lg"
                            role="img" aria-label="Ilustrasi pemotongan plano menjadi lembar mesin"></svg>
                    </section>
                </div>

                <div class="flex items-start gap-2 rounded-xl border border-zinc-200 dark:border-[#2e4c84] bg-zinc-50/70 dark:bg-white/[0.03] p-3 text-xs text-zinc-500 dark:text-[#9fb0d0]">
                    <i class="bi bi-info-circle text-accent shrink-0 mt-0.5"></i>
                    <span>Ilustrasi mengikuti ukuran dan jumlah up dari data master. Ini bukan panduan potong final; bleed, margin, dan tanda potong belum dimodelkan.</span>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end gap-3 px-5 py-3 border-t border-zinc-200 dark:border-[#2e4c84] bg-zinc-50 dark:bg-[#0f1d38]/70">
                <button type="button" data-close-user-brosur-preview
                    class="px-4 py-2 rounded-xl border border-zinc-300 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white hover:border-accent transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .brosur-pkg-btn.is-active {
        background-color: var(--accent, #c2a857);
        color: #fff !important;
        border-color: var(--accent, #c2a857) !important;
    }
</style>