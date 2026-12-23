{{-- =====================================================================
     KALENDER ESTIMATOR (VERSI USER / CUSTOMER - DINDING & MEJA - MULTI-ITEM)
     ===================================================================== --}}
<div class="estimator reveal d2 grid grid-cols-1 gap-4 py-8 border-t border-b border-zinc-100 dark:border-zinc-900"
    style="margin-top: 20px; border-bottom: none !important;">

    <!-- =========================
         HEADER
    ========================== -->
    <div>
        <p class="font-medium text-zinc-900 dark:text-white text-lg flex flex-wrap items-center gap-2">
            <span>Kalkulator &amp; Estimasi Cetak Kalender</span>
            <span class="text-xs px-2.5 py-0.5 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20">
                Digital &amp; Offset Cerdas
            </span>
        </p>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 tracking-wide mt-1">
            Hitung otomatis kebutuhan cetak kalender dinding &amp; meja Anda dengan rute produksi paling efisien (Digital Print A3+ vs Mesin Offset).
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

            {{-- 1. Jenis / Kategori Kalender --}}
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-2">
                    1. Jenis Kalender <span class="text-red-500">*</span>
                </label>
                <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-2 gap-2.5" id="calendarTypeButtons">
                    <button type="button" class="estimator-choice-button cal-choice-type"
                        data-type="dinding" aria-checked="true">
                        <div class="text-left">
                            <div class="font-semibold text-sm">Kalender Dinding (Wall)</div>
                            <div class="text-[11px] text-zinc-400 opacity-90">Cetak lembaran gantung, jepit klem seng / spiral hanger</div>
                        </div>
                    </button>
                    <button type="button" class="estimator-choice-button cal-choice-type"
                        data-type="meja" aria-checked="false">
                        <div class="text-left">
                            <div class="font-semibold text-sm">Kalender Meja (Desk)</div>
                            <div class="text-[11px] text-zinc-400 opacity-90">Dudukan karton boot kokoh, jilid spiral kawat elegan</div>
                        </div>
                    </button>
                </div>
            </div>

            {{-- 2. Pilihan Ukuran Kalender --}}
            <div class="sm:col-span-2 space-y-2.5 estimator-material-wrap">
                <div class="flex items-center justify-between gap-2">
                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        2. Ukuran Kalender <span class="text-red-500">*</span>
                    </label>
                    <span class="text-[11px] font-medium text-zinc-400 dark:text-[#9fb0d0]">
                        {{ ($calendarProducts ?? collect())->count() }} pilihan ukuran
                    </span>
                </div>
                <div class="rounded-2xl border border-zinc-200/90 dark:border-white/10 bg-zinc-50/70 dark:bg-white/[0.03] p-3 sm:p-4 space-y-3">
                    <div class="flex items-center justify-end pb-2.5 border-b border-zinc-200/80 dark:border-white/10">
                        <div class="relative w-full sm:w-56">
                            <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-zinc-400 pointer-events-none"></i>
                            <input type="text" autocomplete="off" placeholder="Cari ukuran kalender..."
                                data-choice-search="#calendarProductButtons"
                                style="padding-left: 2.25rem !important; padding-right: 2rem !important;"
                                class="w-full h-9 py-1.5 rounded-xl text-xs bg-white dark:bg-white/[0.06] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400 focus:outline-none focus:border-accent transition">
                        </div>
                    </div>
                    <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5" id="calendarProductButtons">
                    @foreach ($calendarProducts ?? [] as $prod)
                        <button type="button" class="estimator-choice-button cal-choice-prod"
                            data-product-id="{{ $prod->id }}"
                            data-product-name="{{ $prod->product_name }}"
                            data-calendar-type="{{ $prod->calendar_type }}"
                            data-width="{{ $prod->final_width }}"
                            data-height="{{ $prod->final_height }}"
                            data-size="{{ $prod->size_label }}"
                            data-def-leaf="{{ $prod->default_leaf_count }}"
                            aria-checked="{{ $loop->first ? 'true' : 'false' }}">
                            <div class="font-semibold text-sm">{{ $prod->product_name }}</div>
                            <div class="text-[11px] text-zinc-400 opacity-90">
                                @if($prod->calendar_type === 'meja')
                                    Ukuran Standar Meja &bull; {{ ucfirst($prod->orientation) }}
                                @else
                                    {{ $prod->size_label }} &bull; Gantung Dinding
                                @endif
                            </div>
                        </button>
                    @endforeach
                    </div>
                </div>
            </div>

            {{-- 3. Pilihan Kertas / Bahan --}}
            <div class="sm:col-span-2 space-y-2.5 estimator-material-wrap">
                <div class="flex items-center justify-between gap-2">
                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        3. Pilihan Kertas / Bahan <span class="text-red-500">*</span>
                    </label>
                    <span class="text-[11px] font-medium text-zinc-400 dark:text-[#9fb0d0]">
                        {{ ($calendarMaterials ?? collect())->count() }} pilihan bahan
                    </span>
                </div>
                <div class="rounded-2xl border border-zinc-200/90 dark:border-white/10 bg-zinc-50/70 dark:bg-white/[0.03] p-3 sm:p-4 space-y-3">
                    <div class="flex items-center justify-end pb-2.5 border-b border-zinc-200/80 dark:border-white/10">
                        <div class="relative w-full sm:w-56">
                            <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-xs text-zinc-400 pointer-events-none"></i>
                            <input type="text" autocomplete="off" placeholder="Cari bahan kertas..."
                                data-choice-search="#calendarMaterialButtons"
                                style="padding-left: 2.25rem !important; padding-right: 2rem !important;"
                                class="w-full h-9 py-1.5 rounded-xl text-xs bg-white dark:bg-white/[0.06] border border-zinc-200 dark:border-white/15 text-zinc-900 dark:text-white placeholder-zinc-400 dark:placeholder-slate-400 focus:outline-none focus:border-accent transition">
                        </div>
                    </div>
                    <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5" id="calendarMaterialButtons">
                    @foreach ($calendarMaterials ?? [] as $mat)
                        <button type="button" class="estimator-choice-button cal-choice-mat"
                            data-material-id="{{ $mat->id }}"
                            data-material-name="{{ $mat->material_name }}"
                            data-category="{{ $mat->category }}"
                            aria-checked="{{ $mat->id == 2 ? 'true' : 'false' }}">
                            <div class="font-semibold text-sm">{{ $mat->material_name }}</div>
                            <div class="text-[11px] text-zinc-400 opacity-90">
                                @if(str_contains(strtolower($mat->material_name), '150'))
                                    Standar dinding terfavorit (halus &amp; rapi)
                                @elseif(str_contains(strtolower($mat->material_name), '120'))
                                    Ekonomis &amp; tipis
                                @elseif(str_contains(strtolower($mat->material_name), '210') || str_contains(strtolower($mat->material_name), '230'))
                                    Tebal &amp; kaku (cocok meja &amp; dinding)
                                @elseif(str_contains(strtolower($mat->material_name), '260'))
                                    Super tebal &amp; kokoh (favorit kalender meja)
                                @elseif(str_contains(strtolower($mat->material_name), '310'))
                                    Paling tebal &amp; premium
                                @elseif(str_contains(strtolower($mat->material_name), 'white'))
                                    Doff impor, mudah ditulis pulpen
                                @else
                                    Kertas cetak berkualitas
                                @endif
                            </div>
                        </button>
                    @endforeach
                    </div>
                </div>
            </div>

            {{-- 4. Jumlah Lembar Isi --}}
            <div class="sm:col-span-2 space-y-2.5 estimator-material-wrap">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        4. Jumlah Lembar Isi <span class="text-red-500">*</span>
                    </label>
                    <span class="text-[11px] text-zinc-400">Pilih format bulanan per lembar</span>
                </div>
                <div class="rounded-2xl border border-zinc-200/90 dark:border-white/10 bg-zinc-50/70 dark:bg-white/[0.03] p-3 sm:p-4">
                    <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5" id="calendarLeafButtons">
                    {{-- 7 Lembar (2 Bulanan + Cover) --}}
                    <button type="button" class="estimator-choice-button cal-choice-leaf"
                        data-leaf="7" aria-checked="true">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">7 Lembar</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-accent/20 text-accent font-semibold">Populer</span>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">2 Bulanan + Cover Depan</div>
                    </button>

                    {{-- 6 Lembar (2 Bulanan Tanpa Cover) --}}
                    <button type="button" class="estimator-choice-button cal-choice-leaf"
                        data-leaf="6" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">6 Lembar</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-zinc-200 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">Hemat</span>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">2 Bulanan (Tanpa Cover)</div>
                    </button>

                    {{-- 13 Lembar (1 Bulanan + Cover) --}}
                    <button type="button" class="estimator-choice-button cal-choice-leaf"
                        data-leaf="13" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">13 Lembar</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 font-semibold">Eksklusif</span>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">1 Bulanan + Cover Depan</div>
                    </button>

                    {{-- 12 Lembar (1 Bulanan Tanpa Cover) --}}
                    <button type="button" class="estimator-choice-button cal-choice-leaf"
                        data-leaf="12" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">12 Lembar</div>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">1 Bulanan (Tanpa Cover)</div>
                    </button>

                    {{-- 4 Lembar (3 Bulanan) --}}
                    <button type="button" class="estimator-choice-button cal-choice-leaf"
                        data-leaf="4" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">4 Lembar</div>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">3 Bulanan (Caturwulan)</div>
                    </button>

                    {{-- 3 Lembar (4 Bulanan) --}}
                    <button type="button" class="estimator-choice-button cal-choice-leaf"
                        data-leaf="3" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">3 Lembar</div>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">4 Bulanan (Triwulan)</div>
                    </button>

                    {{-- 2 Lembar (6 Bulanan) --}}
                    <button type="button" class="estimator-choice-button cal-choice-leaf leaf-dinding-only"
                        data-leaf="2" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">2 Lembar</div>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">6 Bulanan (Semester)</div>
                    </button>

                    {{-- 1 Lembar (Poster) --}}
                    <button type="button" class="estimator-choice-button cal-choice-leaf leaf-dinding-only"
                        data-leaf="1" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">1 Lembar</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-zinc-200 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">Poster</span>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">12 Bulan Sekaligus (1 Muka)</div>
                    </button>
                    </div>
                </div>
            </div>

            {{-- 5. Laminasi (Opsional) --}}
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-2">
                    5. Lapisan Laminasi <span class="text-zinc-400 font-normal">(Opsional)</span>
                </label>
                <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-3 gap-2.5" id="calendarLaminationButtons">
                    <button type="button" class="estimator-choice-button cal-choice-lam"
                        data-lam="none" aria-checked="true">
                        <div class="font-semibold text-sm">Tanpa Laminasi</div>
                        <div class="text-[11px] text-zinc-400 opacity-90">Standar cetak kalender bersih</div>
                    </button>
                    <button type="button" class="estimator-choice-button cal-choice-lam"
                        data-lam="doff" aria-checked="false">
                        <div class="font-semibold text-sm">Laminasi Doff</div>
                        <div class="text-[11px] text-zinc-400 opacity-90">Matte elegan, halus &amp; anti silau</div>
                    </button>
                    <button type="button" class="estimator-choice-button cal-choice-lam"
                        data-lam="glossy" aria-checked="false">
                        <div class="font-semibold text-sm">Laminasi Glossy</div>
                        <div class="text-[11px] text-zinc-400 opacity-90">Mengkilap mewah &amp; cerah</div>
                    </button>
                </div>
            </div>

            {{-- 6. Pilihan Finishing Kalender (Khusus Kalender Dinding) --}}
            <div class="sm:col-span-2" id="calendarFinishingSection">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        6. Pilihan Finishing Kalender Dinding <span class="text-red-500">*</span>
                    </label>
                    <span id="calendarFinishingBadge" class="text-[11px] font-semibold text-accent inline-flex items-center gap-1">
                        <span id="calendarFinishingBadgeText">Finishing Aktif: Jepit Kaleng (Auto)</span>
                    </span>
                </div>
                <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-2 gap-2.5" id="calendarFinishingButtons">
                    <button type="button" class="estimator-choice-button cal-choice-finishing"
                        data-finishing="auto" aria-checked="true">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">AUTO (Rekomendasi Bahan)</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-accent/20 text-accent font-semibold">Otomatis</span>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">AP: Jepit Kaleng / AC: Spiral Hanger</div>
                    </button>
                    <button type="button" class="estimator-choice-button cal-choice-finishing"
                        data-finishing="jepit_kaleng" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">Jepit Kaleng / Seng</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-zinc-200 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">Klasik</span>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">Klem seng kaleng rapi &amp; kuat</div>
                    </button>
                    <button type="button" class="estimator-choice-button cal-choice-finishing"
                        data-finishing="spiral_hanger" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">Spiral Wire + Hanger</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 font-semibold">Elegan</span>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">Jilid kawat spiral + gantungan dinding</div>
                    </button>
                    <button type="button" class="estimator-choice-button cal-choice-finishing"
                        data-finishing="mata_itik" aria-checked="false">
                        <div class="flex items-center justify-between gap-2">
                            <div class="font-semibold text-sm">Mata Itik / Mata Ayam (Eyelet)</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-zinc-200 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400">Ring Logam</span>
                        </div>
                        <div class="text-[11px] text-zinc-400 opacity-90 mt-0.5">Ring mata ayam logam (cocok 1 lbr poster)</div>
                    </button>
                </div>
            </div>

            {{-- 7. Khusus Kalender Meja: Model Penopang / Dudukan --}}
            <div class="sm:col-span-2" id="calendarSupportSection" style="display: none;">
                <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-2">
                    7. Dudukan / Penopang Kalender Meja <span class="text-red-500">*</span>
                </label>
                <div class="estimator-choice-buttons grid grid-cols-1 sm:grid-cols-2 gap-2.5" id="calendarSupportButtons">
                    <button type="button" class="estimator-choice-button cal-choice-support"
                        data-support="printing_fc" aria-checked="true">
                        <div class="font-semibold text-sm">Printing Full Color (Custom Design)</div>
                        <div class="text-[11px] text-zinc-400 opacity-90">Dudukan karton boot dilapisi Art Paper cetak custom brand Anda</div>
                    </button>
                    <button type="button" class="estimator-choice-button cal-choice-support"
                        data-support="hardcover_polos" aria-checked="false">
                        <div class="font-semibold text-sm">Hardcover Polos (Linen Hitam Rapi)</div>
                        <div class="text-[11px] text-zinc-400 opacity-90">Dudukan karton boot kokoh dilapisi kain linen hitam elegan</div>
                    </button>
                </div>
            </div>

            {{-- 8. Pilihan Kuantitas Cetak --}}
            <div class="sm:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <label class="block text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        8. Kuantitas Cetak <span class="text-red-500">*</span>
                    </label>
                    <span id="calendarQtyMeta" class="text-xs font-medium text-accent"></span>
                </div>

                {{-- Quick Buttons --}}
                <div class="flex flex-wrap gap-2 mb-3">
                    <button type="button" class="cal-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="50">
                        50 pcs
                    </button>
                    <button type="button" class="cal-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="100">
                        100 pcs
                    </button>
                    <button type="button" class="cal-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="200">
                        200 pcs
                    </button>
                    <button type="button" class="cal-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors is-active cursor-pointer"
                        data-qty="300">
                        300 pcs
                    </button>
                    <button type="button" class="cal-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="500">
                        500 pcs
                    </button>
                    <button type="button" class="cal-pkg-btn px-3 py-1.5 text-xs font-medium rounded-lg border border-zinc-300 dark:border-zinc-700 hover:border-accent text-zinc-700 dark:text-zinc-300 transition-colors cursor-pointer"
                        data-qty="1000">
                        1.000 pcs
                    </button>
                </div>

                {{-- Input Kustom --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="relative">
                        <input type="number" id="calendarQuantityInput" min="1" step="1" value="300"
                            class="w-full bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-3 pr-16 focus:border-accent focus:ring-1 focus:ring-accent">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-zinc-500 font-semibold">pcs</span>
                    </div>
                    <div class="flex items-center text-xs text-zinc-500 dark:text-zinc-400">
                        Semakin banyak kuantitas, harga satuan per pcs semakin hemat.
                    </div>
                </div>
            </div>

            {{-- 9. Smart Production Badge (Info Otomatis Rekomendasi Cerdas) --}}
            <div class="sm:col-span-2">
                <div id="calendarMethodBadge" class="p-4 rounded-xl border border-accent/25 bg-accent/5">
                    <div class="text-xs leading-relaxed">
                        <strong id="calendarMethodTitle" class="text-zinc-900 dark:text-white font-semibold block mb-0.5">
                            Metode Cetak: Mesin Offset SM52 (Hemat Cetak Massal)
                        </strong>
                        <span id="calendarMethodDesc" class="text-zinc-600 dark:text-zinc-400">
                            Pesanan ini otomatis dialokasikan ke mesin offset Heidelberg untuk harga paling hemat dan efisien.
                        </span>
                    </div>
                </div>
            </div>

            <!-- Kode Promo -->
            <div class="sm:col-span-2 mt-2 pt-4 border-t border-zinc-200 dark:border-zinc-800">
                <label for="calendar_promo_code"
                    class="block text-xs font-medium text-zinc-500 dark:text-zinc-400 mb-1.5">
                    Kode Promo <span class="font-normal">(opsional)</span>
                </label>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative flex-1 min-w-[180px]">
                        <input type="text" id="calendar_promo_code" name="promo_code" maxlength="30"
                            autocomplete="off" autocapitalize="characters" spellcheck="false"
                            placeholder="Masukkan kode promo (contoh: DISKON-KALENDER)" aria-describedby="calendarPromoCodeStatus"
                            class="w-full bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-white text-sm rounded-xl px-4 py-2.5 focus:border-accent focus:ring-1 focus:ring-accent">
                    </div>
                    <button type="button" id="calendarApplyPromoCode"
                        class="shrink-0 rounded-xl bg-accent px-5 py-2.5 text-sm font-medium text-white hover:opacity-90 transition-opacity cursor-pointer">
                        Terapkan
                    </button>
                    <button type="button" id="calendarRemovePromoCode"
                        class="shrink-0 rounded-xl border border-zinc-300 dark:border-zinc-700 px-4 py-2.5 text-sm text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors cursor-pointer"
                        hidden>
                        Hapus
                    </button>
                </div>
                <p id="calendarPromoCodeStatus" class="mt-2 text-xs text-zinc-500 dark:text-zinc-400" aria-live="polite">
                    Diskon otomatis dihitung setelah kode promo diterapkan.
                </p>
            </div>

        </div>

        <!-- =========================
             RIGHT SUMMARY (PRICE SUMMARY & MULTI-ITEM QUEUE)
        ========================== -->
        <div class="h-fit rounded-2xl p-5 border border-zinc-200 dark:border-white/10 bg-zinc-50 dark:bg-white/[0.03] lg:sticky lg:top-24 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-zinc-200 dark:border-white/10">
                <div class="min-w-0">
                    <p class="font-semibold text-zinc-900 dark:text-white text-base">Estimasi Harga</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">Kalkulasi jalur hemat cerdas</p>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full bg-accent/15 text-accent font-semibold border border-accent/20 inline-flex items-center gap-1 shrink-0 whitespace-nowrap">
                    <i class="bi bi-shield-check"></i> Harga Pasti
                </span>
            </div>

            <div id="calendarEstimateLoading" class="text-xs text-zinc-400 mt-2 flex items-center gap-2" style="display: none;">
                <span class="inline-block animate-spin">⏳</span>
                <span>Menghitung estimasi harga terbaik...</span>
            </div>

            <!-- BREAKDOWN ITEM AKTIF -->
            <div id="calendarEstimateBreakdown" class="mt-4 space-y-2.5">
                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Jenis Kalender:</span>
                    <strong id="calendarSummaryType" class="text-zinc-800 dark:text-zinc-200 text-right">Kalender Dinding</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Ukuran:</span>
                    <strong id="calendarSummarySize" class="text-zinc-800 dark:text-zinc-200 text-right break-words">-</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Kertas / Bahan:</span>
                    <strong id="calendarSummaryMaterial" class="text-zinc-800 dark:text-zinc-200 text-right break-words">-</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Jumlah Lembar:</span>
                    <strong id="calendarSummaryLeaf" class="text-zinc-800 dark:text-zinc-200 text-right">-</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Finishing:</span>
                    <strong id="calendarSummaryFinishing" class="text-zinc-800 dark:text-zinc-200 text-right break-words">-</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Kuantitas Order:</span>
                    <strong id="calendarSummaryQty" class="text-zinc-800 dark:text-zinc-200 text-right">300 pcs</strong>
                </div>

                <div class="flex justify-between gap-3 text-xs pt-2 border-t border-zinc-200/70 dark:border-white/10">
                    <span class="text-zinc-500 dark:text-zinc-400 shrink-0">Harga Satuan:</span>
                    <strong id="calendarSummaryUnitPrice" class="text-accent font-semibold text-right text-sm whitespace-nowrap">-</strong>
                </div>

                <!-- Subtotal Item Ini & Tombol Tambah ke Daftar Item (Multi-Item Kalender) -->
                <div class="pt-3 border-t border-dashed border-zinc-200 dark:border-white/10 space-y-2.5">
                    <div class="flex flex-wrap justify-between items-center gap-2 text-xs">
                        <span class="text-zinc-500 dark:text-zinc-400">Subtotal Item Ini:</span>
                        <strong id="calendarActiveItemSubtotal" class="text-sm text-zinc-900 dark:text-white font-bold whitespace-nowrap">Rp 0</strong>
                    </div>

                    <button type="button" id="btnAddUserCalendarItemToQueue" disabled
                        class="w-full py-2.5 px-3 rounded-xl text-xs font-semibold text-accent bg-accent/10 hover:bg-accent/20 border border-dashed border-accent/50 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-1.5 transition cursor-pointer">
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>Tambah ke Daftar Item Pesanan</span>
                    </button>
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 text-center leading-relaxed">
                        Ingin memesan kombinasi Kalender Dinding &amp; Kalender Meja atau varian ukuran berbeda sekaligus? Klik tombol di atas.
                    </p>
                </div>
            </div>

            <!-- DAFTAR ITEM PESANAN GABUNGAN (MULTI-ITEM KALENDER) -->
            <div id="calendarUserQueuePanel" class="rounded-xl border border-zinc-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.04] p-3.5 space-y-3" hidden>
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-dashed border-zinc-200 dark:border-white/10">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-zinc-900 dark:text-white">
                            <i class="bi bi-bag-check-fill text-accent"></i>
                            <span>Daftar Item Pesanan</span>
                        </span>
                        <span id="calendarUserQueueCountBadge"
                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-accent/15 text-accent whitespace-nowrap">
                            0 Item
                        </span>
                    </div>
                    <button type="button" id="btnClearUserCalendarQueue"
                        class="text-[11px] font-semibold text-red-500 hover:text-red-400 hover:underline cursor-pointer whitespace-nowrap">
                        Kosongkan
                    </button>
                </div>

                <div id="calendarUserQueueList" class="space-y-2.5 max-h-72 overflow-y-auto pr-0.5"></div>

                <div class="pt-2.5 border-t border-zinc-200 dark:border-white/10 flex flex-wrap justify-between items-center gap-2 text-xs">
                    <span class="text-zinc-500 dark:text-zinc-400">
                        Subtotal Gabungan (<span id="calendarUserQueueTotalPcs">0 Pcs</span>):
                    </span>
                    <strong id="calendarUserQueueSubtotal" class="text-sm text-zinc-900 dark:text-white font-bold whitespace-nowrap">
                        Rp 0
                    </strong>
                </div>
            </div>

            <!-- Rincian Biaya & Diskon Promo (Global) -->
            <div id="calendarDiscountSummarySection" class="mt-3 space-y-1.5 text-xs border-t border-zinc-200/70 dark:border-white/10 pt-3" style="display: none;">
                <div id="calendarEstimateSubtotalRow" class="flex justify-between gap-2 text-zinc-500 dark:text-zinc-400">
                    <span>Subtotal:</span>
                    <strong id="calendarEstimateSubtotal" class="text-zinc-700 dark:text-zinc-300 font-medium whitespace-nowrap">Rp 0</strong>
                </div>
                <div id="calendarEstimateDiscountRow" class="flex justify-between gap-2 text-emerald-600 dark:text-emerald-400 font-medium">
                    <span id="calendarEstimateDiscountLabel">Diskon Promo:</span>
                    <strong id="calendarEstimateDiscountAmount" class="whitespace-nowrap">- Rp 0</strong>
                </div>
                <div id="calendarEstimateRoundingRow" class="flex justify-between gap-2 text-zinc-400 text-[11px]" style="display: none;">
                    <span>Pembulatan ke atas (Rp 1.000):</span>
                    <span id="calendarEstimateRoundingAmount" class="whitespace-nowrap">+ Rp 0</span>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-zinc-200 dark:border-white/10 my-4"></div>

            <!-- Preview Struktur Halaman Kalender Trigger (Item Aktif) -->
            <div id="userCalendarLayoutPreviewBox" class="space-y-2 mb-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-medium text-zinc-600 dark:text-zinc-300">
                        Preview Struktur Item Aktif
                    </span>
                    <span id="userCalendarLayoutPreviewMeta" class="text-[11px] font-semibold text-accent whitespace-nowrap">
                        7 Lembar
                    </span>
                </div>
                <button type="button" id="btnUserCalendarLayoutPreview"
                    class="group w-full rounded-xl border border-zinc-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.04] p-3 text-left transition hover:border-accent dark:hover:border-accent cursor-pointer">
                    <div id="userCalendarPreviewMiniStage"
                        class="w-full rounded-lg border border-dashed border-zinc-300 dark:border-white/15 p-2.5 flex items-center gap-3">
                        <div id="userCalendarMiniThumb" class="w-14 h-16 shrink-0 rounded border border-zinc-300 dark:border-white/20 flex flex-col overflow-hidden"></div>
                        <div class="min-w-0 flex-1">
                            <div id="userCalendarLayoutPreviewTitle" class="text-xs font-semibold text-zinc-900 dark:text-white truncate">
                                1 Cover + 6 Lembar Isi
                            </div>
                            <div id="userCalendarLayoutPreviewTriggerLabel" class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5 line-clamp-2">
                                7 Lembar · 2 Bulan/lembar (Jan–Des)
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center justify-between gap-2 text-xs">
                        <span id="userCalendarFinishingMiniLabel" class="text-zinc-500 dark:text-zinc-400 truncate">
                            Kalender Dinding · Jepit Kaleng
                        </span>
                        <span class="inline-flex items-center gap-1 font-semibold text-accent shrink-0 whitespace-nowrap">
                            <i class="bi bi-arrows-angle-expand"></i>
                            <span>Lihat Mockup</span>
                        </span>
                    </div>
                </button>
            </div>

            <!-- Total Estimasi -->
            <div>
                <p id="calendarGrandTotalTitle" class="text-xs text-zinc-500 dark:text-zinc-400">
                    Total Estimasi Harga
                </p>
                <p id="calendarEstimateGrandTotal" class="mt-1.5 text-2xl font-bold text-zinc-900 dark:text-white whitespace-nowrap">
                    Rp -
                </p>
                <p id="calendarEstimateNote" class="text-xs text-zinc-500 dark:text-zinc-400 mt-1"></p>
            </div>

            <!-- Tombol Lanjutkan Pesanan WhatsApp -->
            <button type="button" id="calendarContinueOrderButton" disabled
                class="w-full mt-5 py-3.5 px-4 rounded-xl bg-accent hover:opacity-90 active:scale-[0.99] text-white text-xs sm:text-sm font-medium tracking-wide shadow-sm hover:shadow disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:shadow-none disabled:active:scale-100 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                <i class="bi bi-whatsapp text-base sm:text-lg shrink-0"></i>
                <span id="calendarContinueBtnText" class="truncate">Lanjutkan Pesanan via WhatsApp</span>
            </button>

            @include('user.partials.catalog_basket_quotation_actions')
        </div>
    </div>

    <!-- Catatan Tambahan -->
    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-2">
- Estimasi harga sudah mencakup bahan kertas kalender, ongkos cetak (plat/klik), jilid finishing (klem seng / spiral), dan quality control rapi.
    </p>

    <!-- MODAL: PREVIEW STRUKTUR ISI HALAMAN KALENDER (USER - ITEM AKTIF & PER ITEM DAFTAR) -->
    <div id="modalUserCalendarLayoutPreview" aria-hidden="true" style="display: none;"
        class="fixed inset-0 z-[999] bg-black/60 dark:bg-[#0b162c]/85 backdrop-blur-sm flex items-center justify-center p-3 sm:p-5">
        <div role="dialog" aria-modal="true" aria-labelledby="userCalendarPreviewModalTitle"
            class="w-full max-w-4xl max-h-[92vh] flex flex-col rounded-2xl border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#16294d] text-zinc-900 dark:text-white shadow-2xl overflow-hidden">

            <!-- Modal Header -->
            <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-zinc-200 dark:border-[#2e4c84]">
                <div class="min-w-0">
                    <span id="userCalendarPreviewModalEyebrow" class="block text-[11px] font-bold tracking-wider uppercase text-accent">
                        Mockup Struktur Halaman Kalender
                    </span>
                    <h3 id="userCalendarPreviewModalTitle" class="text-base sm:text-lg font-bold text-zinc-900 dark:text-white mt-0.5 truncate">
                        Preview Susunan Lembar Kalender
                    </h3>
                    <p id="userCalendarPreviewModalSubtitle" class="text-xs text-zinc-500 dark:text-[#9fb0d0] mt-0.5">
                        -
                    </p>
                </div>
                <button type="button" data-close-user-cal-preview aria-label="Tutup Preview"
                    class="p-2 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-zinc-100 dark:bg-[#1d3563] text-zinc-700 dark:text-white hover:bg-red-500 hover:text-white hover:border-red-500 transition cursor-pointer shrink-0">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-4 sm:p-5 overflow-y-auto space-y-4">
                <!-- Navigasi Lembar -->
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <button type="button" id="btnUserCalPreviewPrev"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white disabled:opacity-40 disabled:cursor-not-allowed hover:border-accent transition cursor-pointer">
                        <i class="bi bi-chevron-left"></i>
                        <span>Lembar Sebelumnya</span>
                    </button>

                    <div class="text-center">
                        <span id="userCalPreviewPageLabel" class="text-xs sm:text-sm font-bold text-zinc-900 dark:text-white">
                            Lembar 1 dari 7
                        </span>
                        <span id="userCalPreviewSheetRole" class="block text-[11px] text-accent font-semibold">
                            Cover Depan
                        </span>
                    </div>

                    <button type="button" id="btnUserCalPreviewNext"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white disabled:opacity-40 disabled:cursor-not-allowed hover:border-accent transition cursor-pointer">
                        <span>Lembar Berikutnya</span>
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>

                <!-- Mockup Stage -->
                <div id="userCalMockupStage"
                    class="rounded-2xl border border-zinc-200 dark:border-[#2e4c84] bg-zinc-50/70 dark:bg-white/[0.03] p-4 sm:p-6 flex flex-col items-center justify-center">
                    <div id="userCalMockupCanvas" class="w-full max-w-md mx-auto"></div>
                </div>

                <!-- Quick Jump Pills per Lembar -->
                <div class="space-y-1.5">
                    <span class="block text-[11px] font-semibold text-zinc-500 dark:text-[#9fb0d0]">
                        Pilih cepat lembar:
                    </span>
                    <div id="userCalSheetQuickNav" class="flex flex-wrap gap-1.5"></div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 border-t border-zinc-200 dark:border-[#2e4c84] bg-zinc-50 dark:bg-[#0f1d38]/70">
                <p class="text-[11px] text-zinc-500 dark:text-[#9fb0d0]">
                    Ilustrasi struktur halaman membantu membayangkan isi tiap lembar &amp; finishing fisik kalender.
                </p>
                <button type="button" data-close-user-cal-preview
                    class="px-4 py-2 rounded-xl border border-zinc-300 dark:border-[#2e4c84] bg-white dark:bg-[#1d3563] text-xs font-semibold text-zinc-700 dark:text-white hover:border-accent transition cursor-pointer shrink-0">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .cal-pkg-btn.is-active {
        background-color: var(--accent, #c2a857);
        color: #fff !important;
        border-color: var(--accent, #c2a857) !important;
    }
</style>