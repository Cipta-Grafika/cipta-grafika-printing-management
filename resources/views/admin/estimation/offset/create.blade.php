@extends('admin_master')

@section('contents')
    <div class="shell">

        <div data-shell-sidebar></div>

        <div class="main">

            <div data-shell-topbar></div>

            <main class="content">

                {{-- HERO --}}
                <section class="hero"
                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div class="hero-text" style="flex: 1; min-width: 280px;">
                        <span class="eyebrow">
                            ESTIMASI PRODUKSI BROSUR &amp; FLYER
                        </span>
                        <h1 class="hero-title" style="margin: 6px 0 8px;">
                            Buat Estimasi Cetak Brosur (Digital &amp; Offset)
                        </h1>
                        <p class="hero-sub" style="margin: 0;">
                            Satu halaman terpadu untuk kalkulasi paket cepat <strong>Digital Print A3+</strong> (100 &amp;
                            500 lembar) maupun cetak massal <strong>Mesin Offset SM 52</strong> (1 - 10+ rim) sesuai standar
                            produksi.
                        </p>
                    </div>
                    {{-- <div>
                        <a href="{{ route('admin_home') }}" class="btn-back-header">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali</span>
                        </a>
                    </div> --}}
                </section>

                <div class="offset-estimator-grid">

                    {{-- =========================================================
                        KOLOM KIRI: FORM ESTIMASI (7 COLS / FLEX 1.25)
                    ========================================================== --}}
                    <div class="offset-form-col">
                        <form id="offsetEstimationForm">
                            @csrf

                            {{-- =========================================================
                                1. INFORMASI ESTIMASI & PELANGGAN
                            ========================================================== --}}
                            <section class="card form-module-card">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">1</div>
                                        <div>
                                            <h3 class="form-module-title">Informasi Pelanggan &amp; Lokasi</h3>
                                            <p class="form-module-subtitle">Cabang operasional, profil harga, sales PIC, dan data penawaran resmi Cetakia.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">
                                    <div class="form-grid"
                                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                                        {{-- Lokasi Cabang --}}
                                        <div class="field">
                                            <label class="field-label" for="location_id">
                                                Lokasi Cabang
                                                <span class="req">*</span>
                                            </label>
                                            <select id="location_id" name="location_id" class="select select2" required>
                                                <option value="">Pilih Cabang</option>
                                                @foreach ($locations ?? [] as $loc)
                                                    <option value="{{ $loc->id }}"
                                                        {{ $loop->first ? 'selected' : '' }}>
                                                        {{ $loc->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Tipe Harga --}}
                                        <div class="field">
                                            <label class="field-label" for="price_type">
                                                Profil Harga
                                                <span class="req">*</span>
                                            </label>
                                            <select id="price_type" name="price_type" class="select select2" required>
                                                <option value="general" selected>Harga Umum (Markup
                                                    {{ (float) ($pricingRule->markup_general ?? 100) }}%)</option>
                                                <option value="division">Harga Divisi (Markup
                                                    {{ (float) ($pricingRule->markup_division ?? 80) }}%)</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Informasi Sales & Syarat Pembayaran (Cetakia Integration) --}}
                                    <div class="form-grid"
                                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 14px;">
                                        {{-- Sales / PIC Penanggung Jawab --}}
                                        <div class="field">
                                            <label class="field-label" for="cetakia_user_id">
                                                Sales / PIC Penanggung Jawab <span style="color: #ef4444;">*</span>
                                            </label>
                                            <select id="cetakia_user_id" name="user_id" class="select select2">
                                                <option value="">-- Pilih Sales (Cetakia) --</option>
                                                @foreach ($salesUsers ?? [] as $sales)
                                                    <option value="{{ $sales['id'] }}" {{ $loop->first ? 'selected' : '' }}>
                                                        {{ $sales['name'] }} ({{ $sales['role_name'] ?? $sales['role'] ?? 'Sales' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="field-help" style="font-size: 11px; color: var(--t-muted); display: block; margin-top: 3px;">Digunakan untuk penerbitan kode penawaran resmi Cetakia.</small>
                                        </div>

                                        {{-- Syarat Pembayaran (Terms) --}}
                                        <div class="field">
                                            <label class="field-label" for="cetakia_terms">
                                                Syarat Pembayaran (Terms)
                                            </label>
                                            <select id="cetakia_terms" name="terms" class="select select2">
                                                <option value="0" selected>Cash / Tunai (0 Hari)</option>
                                                <option value="7">Kredit 7 Hari</option>
                                                <option value="14">Kredit 14 Hari</option>
                                                <option value="30">Kredit 30 Hari</option>
                                            </select>
                                            <small class="field-help" style="font-size: 11px; color: var(--t-muted); display: block; margin-top: 3px;">Durasi tempo pembayaran yang disepakati.</small>
                                        </div>
                                    </div>

                                    <div class="form-grid"
                                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 14px;">
                                        {{-- Nama Pelanggan (Select2 Cetakia) --}}
                                        <div class="field">
                                            <label class="field-label" for="customer_id">
                                                Nama Pelanggan / Perusahaan (Cetakia) <span style="color: #ef4444;">*</span>
                                            </label>
                                            <select id="customer_id" name="customer_id" class="select" style="width: 100%;">
                                                <option value="">-- Pilih Pelanggan (Cetakia) --</option>
                                            </select>
                                            <input type="hidden" id="customer_name" name="customer_name" value="">
                                        </div>

                                        {{-- No. WhatsApp / Telepon --}}
                                        <div class="field">
                                            <label class="field-label" for="customer_phone">
                                                No. WhatsApp / Telepon
                                            </label>
                                            <input type="text" id="customer_phone" name="customer_phone" class="input"
                                                placeholder="Contoh: 08123456789">
                                        </div>
                                    </div>

                                    {{-- Panel Alamat Penagihan & Pengiriman (Quotation Cetakia - WAJIB) --}}
                                    <div class="address-sync-panel">
                                        <div class="address-sync-header">
                                            <div class="address-sync-title">
                                                <i class="bi bi-geo-alt-fill" style="color: var(--primary);"></i>
                                                <span>Alamat Penagihan &amp; Pengiriman (Quotation Cetakia)</span>
                                                <span class="badge-req-cetakia">Wajib Cetakia</span>
                                            </div>
                                            <button type="button" id="btn_copy_bill_to_offset" class="btn-copy-address" title="Salin Alamat Penagihan ke Alamat Pengiriman">
                                                <i class="bi bi-copy"></i> Sama dgn Bill To
                                            </button>
                                        </div>

                                        <div class="form-grid"
                                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                                            {{-- Alamat Penagihan (Bill To) --}}
                                            <div class="field" style="margin-bottom: 0;">
                                                <label class="field-label" for="bill_to" style="font-size: 12px; margin-bottom: 4px; color: var(--t-muted);">
                                                    Alamat Penagihan (Bill To) <span class="req" style="color: #ef4444;">*</span>
                                                </label>
                                                <textarea id="bill_to" name="bill_to" class="input address-textarea" rows="2" style="height: auto; min-height: 58px; resize: vertical;"
                                                    placeholder="Alamat penagihan pelanggan..."></textarea>
                                            </div>

                                            {{-- Alamat Pengiriman (Ship To) --}}
                                            <div class="field" style="margin-bottom: 0;">
                                                <label class="field-label" for="ship_to" style="font-size: 12px; margin-bottom: 4px; color: var(--t-muted);">
                                                    Alamat Pengiriman (Ship To) <span class="req" style="color: #ef4444;">*</span>
                                                </label>
                                                <textarea id="ship_to" name="ship_to" class="input address-textarea" rows="2" style="height: auto; min-height: 58px; resize: vertical;"
                                                    placeholder="Alamat tujuan pengiriman..."></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Masa Berlaku & Tanggal Penawaran (Cetakia Quotation) --}}
                                    <div class="form-grid"
                                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 14px;">
                                        {{-- Tanggal Penawaran --}}
                                        <div class="field">
                                            <label class="field-label" for="quotation_date">
                                                Tanggal Penawaran
                                            </label>
                                            <input type="date" id="quotation_date" name="quotation_date" class="input"
                                                value="{{ date('Y-m-d') }}">
                                        </div>

                                        {{-- Masa Berlaku Penawaran --}}
                                        <div class="field">
                                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                                <label class="field-label" for="quotation_expired" style="margin-bottom: 0;">
                                                    Masa Berlaku Penawaran (Expired)
                                                </label>
                                                <div style="display: flex; gap: 5px;">
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-offset" data-days="3" title="Berlaku 3 Hari">+3 Hr</button>
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-offset" data-days="7" title="Berlaku 7 Hari">+7 Hr</button>
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-offset" data-days="14" title="Berlaku 14 Hari">+14 Hr</button>
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-offset active" data-days="30" title="Berlaku 30 Hari">+30 Hr</button>
                                                </div>
                                            </div>
                                            <input type="date" id="quotation_expired" name="quotation_expired" class="input"
                                                value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                                        </div>
                                    </div>

                                    {{-- Catatan Khusus Penawaran / Produksi --}}
                                    <div class="field" style="margin-top: 14px; margin-bottom: 0;">
                                        <label class="field-label" for="customer_notes">
                                            Catatan Khusus Penawaran / Produksi <span style="font-weight: 400; color: var(--t-muted); font-size: 11.5px;">(Opsional)</span>
                                        </label>
                                        <input type="text" id="customer_notes" name="customer_notes" class="input"
                                            placeholder="Contoh: Lipat 3 jendela, packing per 50 pcs...">
                                    </div>
                                </div>
                            </section>

                            {{-- =========================================================
                                2. PILIHAN METODE CETAK (DIGITAL vs OFFSET)
                            ========================================================== --}}
                            <section class="card form-module-card">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">2</div>
                                        <div>
                                            <h3 class="form-module-title">Metode Produksi Cetak</h3>
                                            <p class="form-module-subtitle">Pilihan jalur mesin cetak offset SM 52 atau digital print A3+.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">
                                    <div
                                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                                        <label class="method-card active" id="cardMethodOffset">
                                            <input type="radio" name="production_method" value="offset" checked
                                                style="display: none;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                {{-- <div class="method-icon-wrap"
                                                    style="width: 44px; height: 44px; border-radius: 10px; background: rgba(30, 58, 138, 0.15); color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;">
                                                    🏭
                                                </div> --}}
                                                <div>
                                                    <div style="font-weight: 700; font-size: 14px; color: var(--t-base);">
                                                        Cetak Mesin Offset</div>
                                                    <small
                                                        style="color: var(--t-muted); font-size: 12px; display: block; margin-top: 2px;">
                                                        Kuantitas Massal (≥ 1 Rim). Plat CTP &amp; Kertas Plano SM 52.
                                                    </small>
                                                </div>
                                            </div>
                                        </label>

                                        <label class="method-card" id="cardMethodDigital">
                                            <input type="radio" name="production_method" value="digital"
                                                style="display: none;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                {{-- <div class="method-icon-wrap"
                                                    style="width: 44px; height: 44px; border-radius: 10px; background: rgba(16, 185, 129, 0.15); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;">
                                                    🖨️
                                                </div> --}}
                                                <div>
                                                    <div style="font-weight: 700; font-size: 14px; color: var(--t-base);">
                                                        Digital Print A3+</div>
                                                    <small
                                                        style="color: var(--t-muted); font-size: 12px; display: block; margin-top: 2px;">
                                                        Paket Cepat (100 &amp; 500 Lembar). Cetak Lembaran A3+ &amp; Potong.
                                                    </small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </section>

                            {{-- =========================================================
                                3. SPESIFIKASI PRODUK & BAHAN
                            ========================================================== --}}
                            <section class="card form-module-card">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">3</div>
                                        <div>
                                            <h3 class="form-module-title">Spesifikasi Produk &amp; Bahan</h3>
                                            <p class="form-module-subtitle">Produk brosur/flyer, pilihan kertas plano, sisi cetak, dan kuantitas pesanan.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">
                                    {{-- Produk Brosur --}}
                                    <div class="field" style="margin-bottom: 16px;">
                                        <label class="field-label" for="product_id">
                                            Produk Cetak Brosur / Flyer
                                            <span class="req">*</span>
                                        </label>
                                        <select id="product_id" name="product_id" class="select select2" required>
                                            <option value="">-- Pilih Produk --</option>
                                            @foreach ($products ?? [] as $prod)
                                                <option value="{{ $prod->id }}"
                                                    data-sheet-per-rim="{{ $prod->sheet_per_rim }}"
                                                    data-up-per-sheet="{{ $prod->up_per_sheet }}"
                                                    data-plano-yield="{{ $prod->plano_cut_yield }}"
                                                    data-final-size="{{ $prod->final_length }} x {{ $prod->final_width }} cm"
                                                    data-press-size="{{ $prod->print_sheet_length }} x {{ $prod->print_sheet_width }} cm"
                                                    data-final-length="{{ $prod->final_length }}"
                                                    data-final-width="{{ $prod->final_width }}"
                                                    data-press-length="{{ $prod->print_sheet_length }}"
                                                    data-press-width="{{ $prod->print_sheet_width }}"
                                                    {{ str_contains(strtolower($prod->product_name), 'a5') ? 'selected' : '' }}>
                                                    {{ $prod->product_name }} ({{ $prod->final_length }} x
                                                    {{ $prod->final_width }} cm)
                                                </option>
                                            @endforeach
                                        </select>

                                        {{-- Product Info Snippet --}}
                                        <div id="productSpecsBadge"
                                            style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px;">
                                            <span class="badge-spec badge-spec-primary">
                                                <i class="bi bi-arrows-fullscreen"></i> Ukuran Jadi: <strong
                                                    id="specFinalSize">-</strong>
                                            </span>
                                            <span class="badge-spec badge-spec-success">
                                                <i class="bi bi-stack"></i> Lembar Mesin / Rim: <strong
                                                    id="specSheetPerRim">-</strong> lbr
                                            </span>
                                            <span class="badge-spec badge-spec-warning">
                                                <i class="bi bi-scissors"></i> Lembar mesin / plano: <strong
                                                    id="specPlanoYield">-</strong>
                                            </span>
                                            <span class="badge-spec badge-spec-warning">
                                                <i class="bi bi-grid"></i> Produk / lembar mesin: <strong
                                                    id="specUpPerSheet">-</strong> up
                                            </span>
                                            <span class="badge-spec badge-spec-purple">
                                                <i class="bi bi-printer"></i> Lembar Mesin: <strong
                                                    id="specPressSize">-</strong>
                                            </span>
                                        </div>
                                        <button type="button" id="btnOpenOffsetLayoutPreview"
                                            class="btn btn--ghost" style="margin-top: 10px;" disabled>
                                            <i class="bi bi-grid-3x3-gap"></i> Preview Layout Cetak
                                        </button>
                                        <small class="field-help" style="display: block; margin-top: 5px;">
                                            Ilustrasi susunan berdasarkan data master produk dan bahan.
                                        </small>
                                    </div>

                                    {{-- Kertas Plano --}}
                                    <div class="field" style="margin-bottom: 16px;">
                                        <label class="field-label" for="plano_material_id">
                                            Pilihan Kertas Plano
                                            <span class="req">*</span>
                                        </label>
                                        <select id="plano_material_id" name="plano_material_id" class="select select2"
                                            required>
                                            <option value="">-- Pilih Kertas Plano --</option>
                                            @foreach ($planoMaterials ?? [] as $plano)
                                                <option value="{{ $plano->id }}"
                                                    data-gramature="{{ $plano->gramature }}"
                                                    data-price="{{ (float) $plano->price_per_plano }}"
                                                    data-size="{{ $plano->width }} x {{ $plano->length }} cm"
                                                    data-paper-type="{{ $plano->paper_type }}"
                                                    {{ str_contains(strtolower($plano->material_name), '120') ? 'selected' : '' }}>
                                                    {{ $plano->material_name }} · Rp
                                                    {{ number_format($plano->price_per_plano, 0, ',', '.') }} / plano
                                                    ({{ $plano->width }} x {{ $plano->length }} cm)
                                                </option>
                                            @endforeach
                                        </select>

                                        {{-- Plano Info Snippet --}}
                                        <div id="planoSpecsBadge"
                                            style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px;">
                                            <span class="badge-spec badge-spec-primary">
                                                <i class="bi bi-file-earmark"></i> Gramatur: <strong
                                                    id="specGramature">-</strong> gsm
                                            </span>
                                            <span class="badge-spec badge-spec-success">
                                                <i class="bi bi-aspect-ratio"></i> Dimensi Plano: <strong
                                                    id="specPlanoDim">-</strong>
                                            </span>
                                            <span class="badge-spec badge-spec-warning">
                                                <i class="bi bi-tag"></i> Harga / Plano: <strong
                                                    id="specPlanoPrice">-</strong>
                                            </span>
                                            <span class="badge-spec badge-spec-purple" id="excelEquivBadge">
                                                <i class="bi bi-file-earmark-spreadsheet"></i> Ekuivalen Excel: <strong
                                                    id="specExcelEquiv">-</strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="form-grid"
                                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 18px;">
                                        {{-- Sisi Cetak --}}
                                        <div class="field">
                                            <label class="field-label" style="margin-bottom: 8px;">
                                                Sisi Cetak
                                                <span class="req">*</span>
                                            </label>
                                            <div class="radio-cards-wrap">
                                                <label class="radio-card">
                                                    <input type="radio" name="print_sides" value="1" checked
                                                        style="accent-color: var(--primary);">
                                                    <div>
                                                        <div class="radio-card-title">1 Sisi (1 Muka)</div>
                                                        <small class="radio-card-sub" id="labelSide1Sub">4/0 Full
                                                            Color</small>
                                                    </div>
                                                </label>
                                                <label class="radio-card">
                                                    <input type="radio" name="print_sides" value="2"
                                                        style="accent-color: var(--primary);">
                                                    <div>
                                                        <div class="radio-card-title">2 Sisi (2 Muka)</div>
                                                        <small class="radio-card-sub" id="labelSide2Sub">4/4
                                                            Bolak-Balik</small>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>

                                        {{-- Kuantitas Offset (Rim) --}}
                                        <div class="field" id="offsetQtyWrapper">
                                            <label class="field-label" for="rims">
                                                Kuantitas (Rim)
                                                <span class="req">*</span>
                                            </label>
                                            <div style="position: relative;">
                                                <input type="number" id="rims" name="rims" class="input"
                                                    value="1" min="0.5" step="0.5" required
                                                    style="padding-right: 60px; font-weight: 600; font-size: 15px;">
                                                <span
                                                    style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 13px; font-weight: 600; color: var(--t-muted);">Rim</span>
                                            </div>
                                            <small id="qtyPiecesNotice"
                                                style="display: block; margin-top: 6px; font-size: 12px; color: var(--primary); font-weight: 500;">
                                                = 500 lembar brosur jadi
                                            </small>
                                        </div>

                                        {{-- Kuantitas Digital (Lembar / Paket) --}}
                                        <div class="field" id="digitalQtyWrapper" style="display: none;">
                                            <label class="field-label" for="digital_pieces">
                                                Pilihan Paket Kuantitas
                                                <span class="req">*</span>
                                            </label>
                                            <div style="display: flex; gap: 8px; margin-bottom: 8px;">
                                                <button type="button" class="pkg-quick-btn active" data-pkg-qty="100">
                                                    100 Lembar
                                                </button>
                                                <button type="button" class="pkg-quick-btn" data-pkg-qty="500">
                                                    500 Lembar (1 Rim)
                                                </button>
                                            </div>
                                            <div style="position: relative;">
                                                <input type="number" id="digital_pieces" name="digital_pieces"
                                                    class="input" value="100" min="20" step="10"
                                                    style="padding-right: 80px; font-weight: 600; font-size: 15px;">
                                                <span
                                                    style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 13px; font-weight: 600; color: var(--t-muted);">Lembar</span>
                                            </div>
                                            <small id="digitalSheetsNotice"
                                                style="display: block; margin-top: 6px; font-size: 12px; color: var(--primary); font-weight: 500;">
                                                Kebutuhan Cetak: 25 Lembar A3+ (4-up) · Ongkos Potong Rp 35.000
                                            </small>
                                        </div>
                                    </div>

                                    {{-- Catatan / Keterangan Produksi --}}
                                    <div class="field" style="margin-top: 16px; margin-bottom: 0;">
                                        <label class="field-label" for="notes">
                                            Catatan Khusus Produksi (Opsional)
                                        </label>
                                        <textarea id="notes" name="notes" class="input" rows="2"
                                            placeholder="Contoh: Packing per 100 pcs plastik, kirim ke cabang Purwakarta..." style="resize: vertical;"></textarea>
                                    </div>
                                </div>
                            </section>

                            {{-- =========================================================
                                4. ESTIMASI WAKTU & AKSI
                            ========================================================== --}}
                            <section class="card form-module-card" style="margin-bottom: 24px;">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">4</div>
                                        <div>
                                            <h3 class="form-module-title">Estimasi Waktu &amp; Aksi</h3>
                                            <p class="form-module-subtitle">Lead time pengerjaan dan aksi formulir.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">
                                    {{-- Estimasi Lead Time --}}
                                    <div class="field" style="margin-bottom: 0;">
                                        <label class="field-label" for="lead_time">
                                            Estimasi Waktu Pengerjaan (Hari Kerja)
                                            <span class="req">*</span>
                                        </label>
                                        <div class="input-suffix">
                                            <input type="number" id="lead_time" name="lead_time" class="input"
                                                value="3" min="1" max="30" placeholder="Contoh: 3" required>
                                        </div>
                                        <small class="field-help">Ditampilkan pada ringkasan penawaran pelanggan.</small>
                                    </div>
                                </div>

                                {{-- Card Actions: Status, Reset & Batal --}}
                                <div class="form-actions" style="padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                    <span class="badge dot success" id="realtimeStatusBadge">
                                        <i class="bi bi-lightning-charge-fill" style="margin-right: 4px;"></i> Kalkulasi Otomatis Aktif
                                    </span>

                                    <div style="display: flex; gap: 8px;">
                                        <button type="reset" class="btn btn--ghost" id="btnResetForm">
                                            <i class="bi bi-arrow-counterclockwise"></i> Reset Form
                                        </button>
                                        <a href="{{ route('admin_home') }}" class="btn btn--ghost">
                                            Batal
                                        </a>
                                    </div>
                                </div>
                            </section>

                        </form>
                    </div>

                    {{-- =========================================================
                        KOLOM KANAN: LIVE BREAKDOWN & HASIL HARGA
                    ========================================================== --}}
                    <div class="offset-summary-col">
                        <section class="card offset-sticky-card">

                            {{-- CARD HEAD --}}
                            <div class="card-head"
                                style="padding: 18px 20px; border-radius: 13px 13px 0 0; margin-bottom: 0;">
                                <div
                                    style="display: flex; justify-content: space-between; align-items: flex-start; width: 100%;">
                                    <div>
                                        <span class="eyebrow mp-summary-eyebrow"
                                            style="font-size: 11px; letter-spacing: 0.8px;">
                                            HASIL KALKULASI ESTIMASI
                                        </span>
                                        <h2 class="mp-summary-title" style="font-size: 1.15rem; font-weight: 700; color: #ffffff; margin: 4px 0 0;">
                                            Ringkasan Harga &amp; HPP
                                        </h2>
                                    </div>
                                    <span id="priceTypeBadge" class="badge mp-status-badge">
                                        Harga Umum
                                    </span>
                                </div>
                            </div>

                            <div style="padding: 20px;">

                                <div class="offset-active-item" id="offsetActiveItemPanel">
                                    <div class="offset-active-item__head">
                                        <div>
                                            <span class="eyebrow">ITEM AKTIF</span>
                                            <strong id="activeItemTitle">Lengkapi spesifikasi item</strong>
                                            <small id="activeItemDescription">Hasil item aktif sebelum diskon quotation.</small>
                                        </div>
                                        <span id="liveCalcSpinner" style="display: none; font-size: 11px; color: #60a5fa; font-weight: 600;">
                                            <i class="bi bi-arrow-repeat spin"></i> Menghitung...
                                        </span>
                                    </div>
                                    <div class="offset-active-item__prices">
                                        <div>
                                            <span id="lblUnitSelling1" class="sub-label">Per Rim:</span>
                                            <strong id="liveSellingPricePerRim" class="sub-val">Rp 0,00</strong>
                                        </div>
                                        <div>
                                            <span class="sub-label">Per Lembar/Pcs:</span>
                                            <strong id="liveSellingPricePerPcs" class="sub-val">Rp 0,00</strong>
                                        </div>
                                        <strong id="liveActiveItemSubtotal">Rp 0,00</strong>
                                    </div>
                                    <button type="button" class="btn btn--primary" id="btnAddOffsetItem" disabled>
                                        <i class="bi bi-plus-circle"></i> Tambahkan Item ke Penawaran
                                    </button>
                                    <small id="activeItemQueueStatus" class="field-help"></small>
                                </div>

                                <div class="offset-quote-items">
                                    <div class="offset-quote-items__head">
                                        <div>
                                            <strong>Daftar Item Penawaran</strong>
                                            <small id="offsetQuoteItemsCount">Belum ada item yang dihitung.</small>
                                        </div>
                                        <span class="badge" id="offsetQuoteMethodsBadge">-</span>
                                    </div>
                                    <div id="offsetQuoteItemsList" class="offset-quote-items__list">
                                        <div class="offset-quote-empty">Item aktif yang sudah dihitung akan tampil di sini.</div>
                                    </div>
                                </div>

                                <div class="offset-global-controls">
                                    <div class="field">
                                        <label class="field-label">Diskon untuk Total Penawaran</label>
                                        <div class="discount-options">
                                            <label class="discount-option">
                                                <input type="radio" name="discount_type" value="none" form="offsetEstimationForm" checked>
                                                <span class="discount-option__content">
                                                    <span class="discount-option__icon"><i class="bi bi-tag"></i></span>
                                                    <span class="discount-option__text"><strong>Tanpa Diskon</strong><small>Harga normal</small></span>
                                                </span>
                                            </label>
                                            <label class="discount-option">
                                                <input type="radio" name="discount_type" value="percentage" form="offsetEstimationForm">
                                                <span class="discount-option__content">
                                                    <span class="discount-option__icon"><i class="bi bi-percent"></i></span>
                                                    <span class="discount-option__text"><strong>Diskon Persen</strong><small>Dari subtotal gabungan</small></span>
                                                </span>
                                            </label>
                                            <label class="discount-option">
                                                <input type="radio" name="discount_type" value="nominal" form="offsetEstimationForm">
                                                <span class="discount-option__content">
                                                    <span class="discount-option__icon"><i class="bi bi-cash-stack"></i></span>
                                                    <span class="discount-option__text"><strong>Diskon Nominal</strong><small>Potongan gabungan</small></span>
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="field" id="discountValueField" style="display: none;">
                                        <label class="field-label" for="discount_value" id="discountValueLabel">Nilai Diskon</label>
                                        <div style="position: relative;">
                                            <input type="text" id="discount_value" name="discount_value" class="input" form="offsetEstimationForm"
                                                inputmode="decimal" placeholder="Contoh: 10" disabled
                                                style="padding-right: 50px; font-weight: 600;">
                                            <span id="discountSuffix" class="offset-discount-suffix">%</span>
                                        </div>
                                        <small id="discountHelpText" class="field-help">Masukkan diskon quotation.</small>
                                    </div>

                                    <div id="liveDiscountWrap" class="offset-discount-summary" style="display: none;">
                                        <div><span>Subtotal gabungan:</span><strong id="liveSubtotalPrice">Rp 0,00</strong></div>
                                        <div class="offset-discount-summary__amount">
                                            <span>Diskon (<span id="liveDiscountDesc">-</span>):</span>
                                            <strong id="liveDiscountAmount">- Rp 0,00</strong>
                                        </div>
                                    </div>

                                    <div id="liveTaxToggleWrap" class="offset-tax-toggle">
                                        <label for="tax_enabled_check" class="offset-tax-toggle__label">
                                            <span><i class="bi bi-receipt-cutoff"></i> Kenakan PPN 11% pada total penawaran</span>
                                            <span class="ppn-toggle-switch">
                                                <input type="checkbox" id="tax_enabled_check" name="tax_enabled" value="1" form="offsetEstimationForm">
                                                <span class="ppn-toggle-slider"></span>
                                            </span>
                                        </label>
                                        <div id="liveTaxDetailsRow" class="offset-tax-details" style="display: none;">
                                            <div><span>Dasar Pengenaan Pajak (DPP):</span><strong id="liveTaxBaseAmount">Rp 0,00</strong></div>
                                            <div id="liveTaxPpnRow"><span>PPN (11%):</span><strong id="liveTaxAmount">+ Rp 0,00</strong></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="selling-price-box offset-grand-total-box">
                                    <div class="selling-price-box-label">TOTAL KESELURUHAN PENAWARAN</div>
                                    <div id="liveTotalSellingPrice" class="selling-price-box-val">Rp 0,00</div>
                                    <div class="offset-grand-total-sub">
                                        <span id="offsetGrandTotalItemCount">0 item</span>
                                        <span class="rounding-pill"><i class="bi bi-check2-circle"></i> Harga sebelum diskon dihitung per item</span>
                                    </div>
                                </div>

                                {{-- SMART COMPARISON BOX --}}
                                <div id="smartComparisonBox"
                                    style="display: none; margin-bottom: 18px; padding: 12px 14px; border-radius: 8px; background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.25); font-size: 12.5px; color: var(--t-base); line-height: 1.5;">
                                    <div style="display: flex; align-items: flex-start; gap: 8px;">
                                        <i class="bi bi-lightbulb-fill"
                                            style="color: #f59e0b; font-size: 16px; margin-top: 1px; flex-shrink: 0;"></i>
                                        <div id="smartComparisonText">
                                            <!-- Tips perbandingan cerdas -->
                                        </div>
                                    </div>
                                </div>

                                {{-- RINCIAN KOMPONEN BIAYA (HPP BREAKDOWN) --}}
                                <div style="margin-bottom: 18px;">
                                    <div
                                        style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--t-muted); letter-spacing: 0.5px; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                                        <span>Rincian Biaya Pokok (HPP)</span>
                                        <span id="liveTotalHppBadge" class="badge"
                                            style="background: var(--bg-muted); color: var(--t-base); border: 1px solid var(--border); font-size: 12px;">HPP:
                                            Rp -</span>
                                    </div>

                                    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13px;">

                                        {{-- 1. Kertas Plano / Cetak A3+ --}}
                                        <div class="breakdown-row" id="liveRow1Wrap">
                                            <div>
                                                <div id="liveRow1Title" class="breakdown-row-title">1. Kertas Plano</div>
                                                <small id="livePaperDetail" class="breakdown-row-sub">-</small>
                                            </div>
                                            <strong id="livePaperCost" class="breakdown-row-cost">Rp -</strong>
                                        </div>

                                        {{-- 2. Plat CTP Mesin / Potong Digital --}}
                                        <div class="breakdown-row" id="liveRow2Wrap">
                                            <div>
                                                <div id="liveRow2Title" class="breakdown-row-title">2. Plat CTP Mesin
                                                </div>
                                                <small id="livePlateDetail" class="breakdown-row-sub">4 Plat CMYK @ Rp
                                                    16.000</small>
                                            </div>
                                            <strong id="livePlateCost" class="breakdown-row-cost">Rp -</strong>
                                        </div>

                                        {{-- 3. Cetak Mesin Offset --}}
                                        <div class="breakdown-row" id="liveRow3Wrap">
                                            <div>
                                                <div class="breakdown-row-title">3. Ongkos Cetak Mesin</div>
                                                <small id="livePrintDetail" class="breakdown-row-sub">-</small>
                                            </div>
                                            <strong id="livePrintCost" class="breakdown-row-cost">Rp -</strong>
                                        </div>

                                        {{-- 4. Potong Jadi --}}
                                        <div class="breakdown-row" id="liveRow4Wrap">
                                            <div>
                                                <div class="breakdown-row-title">4. Ongkos Potong</div>
                                                <small id="liveCuttingDetail" class="breakdown-row-sub">Rp 20.000 /
                                                    rim</small>
                                            </div>
                                            <strong id="liveCuttingCost" class="breakdown-row-cost">Rp -</strong>
                                        </div>

                                        {{-- Total HPP Bar --}}
                                        <div class="total-hpp-bar">
                                            <div>
                                                <strong class="total-hpp-bar-title">TOTAL HPP PRODUKSI</strong>
                                                <div class="total-hpp-bar-sub">(HPP / unit: <span id="liveHppPerRim">Rp
                                                        -</span> · /pcs: <span id="liveHppPerPcs">Rp -</span>)</div>
                                            </div>
                                            <strong id="liveTotalHpp" class="total-hpp-bar-val">Rp -</strong>
                                        </div>

                                    </div>
                                </div>

                                {{-- ACTION BUTTONS: LIHAT DETAIL, PRINT & SALIN WA --}}
                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <button type="button" id="btnOpenModal" class="btn-preview-estimation">
                                        <i class="bi bi-printer"></i> Preview &amp; Cetak Surat Estimasi
                                    </button>
                                    <button type="button" id="btnCopyWaOffset" class="btn-action-wa">
                                        <i class="bi bi-whatsapp"></i>
                                        <span>Salin Penawaran WhatsApp</span>
                                    </button>
                                    <button type="button" id="btnSendToCetakia" class="btn-send-cetakia" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 16px; border-radius: 9px; font-size: 13.5px; font-weight: 700; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25); transition: all 0.2s ease;">
                                        <i class="bi bi-cloud-arrow-up-fill"></i>
                                        <span>Kirim Penawaran ke Cetakia</span>
                                    </button>
                                </div>

                            </div>

                        </section>
                    </div>

                    {{-- =========================================================
                        BAGIAN BAWAH: MATRIKS SIMULASI PRICELIST (FULL WIDTH)
                    ========================================================== --}}
                    <div class="offset-matrix-col">
                        <section class="card" style="margin-top: 10px;">

                            <div class="card-head"
                                style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px; border-bottom: 1px solid var(--border); padding: 16px 20px; margin-bottom: 0;">
                                <div>
                                    <span id="matrixHeaderTitle" class="eyebrow"
                                        style="color: var(--primary); font-weight: 700;">
                                        SIMULASI PRICELIST BERTINGKAT (1 S/D 10 RIM)
                                    </span>
                                    <p id="matrixHeaderSub"
                                        style="margin: 2px 0 0; font-size: 13px; color: var(--t-muted);">
                                        Perbandingan lengkap HPP dan harga jual rekomendasi per rim &amp; per lembar. Klik
                                        tombol <strong>"Pilih"</strong> untuk menerapkan kuantitas tersebut ke form.
                                    </p>
                                </div>

                                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                    <div class="matrix-search-box">
                                        <i class="bi bi-search"></i>
                                        <input type="text" id="offsetMatrixSearch" class="matrix-search-input" placeholder="Cari rim, lembar, harga..." autocomplete="off">
                                        <button type="button" class="matrix-search-clear" id="offsetMatrixSearchClear" title="Hapus pencarian">&times;</button>
                                    </div>

                                    {{-- Tab Sisi Matrix (Offset) --}}
                                    <div id="matrixTabWrap" class="matrix-tab-container">
                                        <button type="button" class="matrix-tab-btn is-active" data-side="one_side">
                                            1 Sisi (1 Muka)
                                        </button>
                                        <button type="button" class="matrix-tab-btn" data-side="two_sides">
                                            2 Sisi (2 Muka)
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="matrix-table-wrap">
                                <table class="matrix-table">
                                    <thead id="matrixTableHead">
                                        <tr>
                                            <th>Qty (Rim)</th>
                                            <th>Total Lembar Jadi</th>
                                            <th>Total HPP</th>
                                            <th>HPP / Rim</th>
                                            <th class="col-highlight">Harga Jual / Rim</th>
                                            <th class="col-highlight">Harga Jual / Pcs</th>
                                            <th class="col-highlight">Total Harga Jual</th>
                                            <th style="text-align: center;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="matrixTableBody">
                                        {{-- Rows populated via JavaScript --}}
                                        <tr>
                                            <td colspan="8"
                                                style="text-align: center; padding: 24px; color: var(--t-muted);">
                                                <i class="bi bi-hourglass-split"></i> Memuat simulasi harga...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </section>
                    </div>

                </div>

            </main>

        </div>

    </div>

    <div class="modal-overlay" id="modalOffsetLayoutPreview">
        <div class="modal modal-content-custom offset-layout-modal">
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">ILUSTRASI TEKNIS</span>
                    <h3 class="modal-title-custom">Preview Layout Cetak</h3>
                </div>
                <button type="button" id="btnCloseOffsetLayoutPreview" class="modal-close-btn" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="offset-layout-modal__body">
                <div id="offsetLayoutPreviewMeta" class="offset-layout-meta"></div>
                <div class="offset-layout-diagrams">
                    <section class="offset-layout-diagram-card">
                        <div>
                            <strong id="offsetLayoutPressTitle">Susunan pada lembar cetak</strong>
                            <small id="offsetLayoutPressCaption"></small>
                        </div>
                        <svg id="offsetLayoutPressSvg" role="img" aria-label="Ilustrasi susunan produk di lembar cetak"></svg>
                    </section>
                    <section class="offset-layout-diagram-card" id="offsetLayoutPlanoCard">
                        <div>
                            <strong>Plano menjadi lembar mesin</strong>
                            <small id="offsetLayoutPlanoCaption"></small>
                        </div>
                        <svg id="offsetLayoutPlanoSvg" role="img" aria-label="Ilustrasi pemotongan plano menjadi lembar mesin"></svg>
                    </section>
                </div>
                <div class="offset-layout-disclaimer">
                    <i class="bi bi-info-circle"></i>
                    <span>Ilustrasi mengikuti ukuran dan jumlah up dari data master. Ini bukan panduan potong final; bleed, margin, tanda potong, dan area gripper belum dimodelkan.</span>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
        MODAL PREVIEW & CETAK ESTIMASI OFFSET & DIGITAL
    ========================================================== --}}
    <div class="modal-overlay" id="modalOffsetPreview">
        <div class="modal modal-content-custom">

            {{-- MODAL HEAD --}}
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">PREVIEW ESTIMASI</span>
                    <h3 class="modal-title-custom" id="modalMainTitle">Surat Penawaran Cetak Offset</h3>
                </div>
                <button type="button" id="btnCloseModal" class="modal-close-btn" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            {{-- MODAL BODY (PRINTABLE) --}}
            <div id="printableEstimationArea" style="padding: 24px; overflow-y: auto; flex: 1;">
                <div class="printable-header">
                    <div>
                        <h2 class="printable-company-name">CIPTA GRAFIKA</h2>
                        <div id="modalSystemSub" style="font-size: 12px; color: var(--t-muted);">Printing Management
                            System · Estimator Cetak Brosur</div>
                    </div>
                    <div style="text-align: right; font-size: 12px; color: var(--t-muted);">
                        <div>Tanggal: <strong id="modalQuoteDate">{{ date('d/m/Y') }}</strong></div>
                        <div>Berlaku s/d: <strong id="modalQuoteExpired">{{ date('d/m/Y', strtotime('+30 days')) }}</strong></div>
                        <div>Lead Time: <strong id="modalLeadTime">-</strong></div>
                    </div>
                </div>

                {{-- Customer & Order Info --}}
                <div class="printable-info-grid">
                    <div class="printable-info-box">
                        <div style="font-weight: 700; color: var(--t-base); margin-bottom: 4px;">INFORMASI PELANGGAN:</div>
                        <div>Nama: <strong id="modalCustomerName">-</strong></div>
                        <div>Telepon: <strong id="modalCustomerPhone">-</strong></div>
                        <div>Cabang: <strong id="modalCustomerLocation">-</strong></div>
                        <div id="modalNotesWrap"
                            style="display: none; margin-top: 4px; padding-top: 4px; border-top: 1px dashed var(--border);">
                            Catatan: <strong id="modalCustomerNotes">-</strong></div>
                    </div>
                    <div class="printable-info-box">
                        <div style="font-weight: 700; color: var(--t-base); margin-bottom: 4px;">SPESIFIKASI CETAK:</div>
                        <div>Produk: <strong id="modalProductName">-</strong></div>
                        <div>Kertas: <strong id="modalMaterialName">-</strong></div>
                        <div>Sisi Cetak: <strong id="modalPrintSide">-</strong></div>
                        <div>Kuantitas: <strong id="modalQty">-</strong></div>
                    </div>
                </div>

                {{-- Table Summary --}}
                <table class="printable-table">
                    <thead>
                        <tr>
                            <th style="padding: 8px 10px; text-align: left;">Item Deskripsi</th>
                            <th style="padding: 8px 10px; text-align: center;">Jumlah</th>
                            <th style="padding: 8px 10px; text-align: right;">Harga Satuan</th>
                            <th style="padding: 8px 10px; text-align: right;">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody id="modalItemsBody"></tbody>
                    <tfoot>
                        <tr id="modalSubtotalRow" style="display: none;">
                            <th colspan="3"
                                style="padding: 6px 10px; text-align: right; color: var(--t-muted); font-weight: 500;">
                                Subtotal (Sebelum Diskon):
                            </th>
                            <th id="modalSubtotalAmount"
                                style="padding: 6px 10px; text-align: right; font-weight: 600; color: var(--t-base);">
                                -
                            </th>
                        </tr>
                        <tr id="modalDiscountRow" style="display: none;">
                            <th colspan="3"
                                style="padding: 6px 10px; text-align: right; color: #ef4444; font-weight: 600;">
                                Potongan Diskon (<span id="modalDiscountLabel">-</span>):
                            </th>
                            <th id="modalDiscountAmount"
                                style="padding: 6px 10px; text-align: right; font-weight: 700; color: #ef4444;">
                                -
                            </th>
                        </tr>
                        <tr id="modalTaxRow" style="display: none;">
                            <th colspan="3"
                                style="padding: 6px 10px; text-align: right; color: #2563eb; font-weight: 600;">
                                PPN (11%):
                            </th>
                            <th id="modalTaxAmount"
                                style="padding: 6px 10px; text-align: right; font-weight: 700; color: #2563eb;">
                                -
                            </th>
                        </tr>
                        <tr>
                            <th colspan="3" style="padding: 12px 10px; text-align: right; text-transform: uppercase;">
                                Total Harga Jual:</th>
                            <th id="modalGrandTotal"
                                style="padding: 12px 10px; text-align: right; font-weight: 800; color: var(--primary); font-size: 1.15rem;">
                                -</th>
                        </tr>
                    </tfoot>
                </table>

                <div id="modalFootTerms"
                    style="font-size: 11px; color: var(--t-muted); border-top: 1px dashed var(--border); padding-top: 10px;">
                    * Penawaran ini berlaku hingga tanggal <strong id="modalQuoteExpiredNotice">{{ date('d/m/Y', strtotime('+30 days')) }}</strong>. Harga sudah termasuk plat CTP, ongkos
                    cetak mesin offset, dan ongkos potong standar.
                </div>
            </div>

            {{-- MODAL FOOT --}}
            <div class="modal-foot-custom">
                <button type="button" id="btnCancelModal" class="btn btn-secondary-custom">
                    Tutup
                </button>
                <button type="button" id="btnModalCopyWaOffset"
                    style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; border: 1px solid #22c55e; background: rgba(34, 197, 94, 0.12); color: #22c55e; font-size: 13px; font-weight: 600; cursor: pointer;">
                    <i class="bi bi-whatsapp"></i> Salin WhatsApp
                </button>
                <button type="button" id="btnPrintEstimation" class="btn btn--primary"
                    style="display: flex; align-items: center; gap: 6px;">
                    <i class="bi bi-printer-fill"></i> Cetak Dokumen
                </button>
            </div>

        </div>
    </div>

    {{-- =========================================================
        MODAL 3: KONFIRMASI PENGIRIMAN KE CETAKIA (DEV MODE)
    ========================================================== --}}
    <div class="modal-overlay" id="modalCetakiaConfirm">
        <div class="modal modal-content-custom" style="max-width: 530px; border-radius: 16px; overflow: hidden; padding: 0; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);">
            {{-- HEADER DENGAN GRADASI BIRU-CYAN ELEGAN --}}
            <div style="background: linear-gradient(135deg, #1e3a8a 0%, #0284c7 100%); color: #fff; padding: 22px 24px; position: relative;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(255, 255, 255, 0.18); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                        </div>
                        <div>
                            <span class="badge" style="background: rgba(255, 255, 255, 0.2); color: #fff; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 4px;">
                                CETAKIA &middot; INTEGRASI RESMI
                            </span>
                            <h3 style="margin: 0; font-size: 17.5px; font-weight: 700; color: #fff;">Konfirmasi Kirim Penawaran</h3>
                        </div>
                    </div>
                    <button type="button" id="btnCloseConfirmModal" class="btn-modal-close-confirm" aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            {{-- BODY DENGAN RINGKASAN STRUKTUR RAPI --}}
            <div style="padding: 22px 24px; background: var(--bg-card);">
                <p style="margin: 0 0 16px; font-size: 13px; color: var(--t-muted); line-height: 1.5;">
                    Data penawaran akan dikirim dan dicatat sebagai draf transaksi resmi di sistem Cetakia. Silakan periksa kembali rincian di bawah ini:
                </p>

                {{-- CARD DETAIL TRANSAKSI --}}
                <div style="background: var(--bg-muted); border: 1px solid var(--border); border-radius: 12px; padding: 16px; margin-bottom: 16px;">
                    <div style="display: flex; flex-direction: column; gap: 11px; font-size: 13px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Pelanggan (Customer):</span>
                            <strong id="confirmCustomerName" style="color: var(--t-base); font-size: 13.5px;">-</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Sales PIC:</span>
                            <strong id="confirmSalesName" style="color: var(--t-base); font-size: 13.5px;">-</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Bahan &amp; Kuantiti:</span>
                            <span id="confirmItemDesc" style="color: var(--t-base); font-weight: 600; text-align: right; max-width: 60%;">-</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Syarat Pembayaran:</span>
                            <span id="confirmTermsText" class="badge" style="background: var(--bg-card); color: var(--t-base); border: 1px solid var(--border); font-size: 11.5px;">Cash / Tunai</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">PPN (11%):</span>
                            <span id="confirmTaxText" style="font-weight: 600; color: var(--t-base);">Non-PPN (0%)</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 4px;">
                            <span style="font-weight: 700; font-size: 14px; color: var(--t-base);">Grand Total Penawaran:</span>
                            <strong id="confirmGrandTotal" style="font-size: 18px; color: #10b981; font-weight: 800;">Rp 0,00</strong>
                        </div>
                    </div>
                </div>

                {{-- INFO AMAN / BADGE KEAMANAN --}}
                <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--t-muted); margin-bottom: 20px; padding: 8px 12px; background: rgba(16, 185, 129, 0.08); border-radius: 8px; border: 1px solid rgba(16, 185, 129, 0.2);">
                    <i class="bi bi-shield-check" style="color: #10b981; font-size: 15px;"></i>
                    <span>Tercatat sebagai Draf (Draft). Aman dan tidak mengubah data master apapun.</span>
                </div>

                {{-- BUTTONS --}}
                <div style="display: flex; gap: 10px;">
                    <button type="button" id="btnCancelConfirmModal" class="btn" style="flex: 1; padding: 12px 18px; font-size: 13.5px; font-weight: 600; background: var(--bg-muted); color: var(--t-base); border: 1.5px solid var(--border); border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <i class="bi bi-arrow-left"></i> Periksa Lagi
                    </button>
                    <button type="button" id="btnExecuteSendToCetakia" class="btn" style="flex: 1.4; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 18px; font-size: 14px; font-weight: 700; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3); transition: all 0.2s ease;">
                        <i class="bi bi-send-fill"></i>
                        <span>Ya, Kirim Sekarang</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
        MODAL 4: NOTIFIKASI BERHASIL KIRIM KE CETAKIA
    ========================================================== --}}
    <div class="modal-overlay" id="modalCetakiaSuccess">
        <div class="modal modal-content-custom" style="max-width: 520px; text-align: center; padding: 0; overflow: hidden; border-radius: 14px;">
            <div style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; padding: 28px 24px 22px;">
                <div style="width: 58px; height: 58px; background: rgba(255, 255, 255, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 28px;">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h3 style="margin: 0 0 6px; font-size: 19px; font-weight: 700; color: #fff;">Quotation Berhasil Terkirim!</h3>
                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Penawaran harga telah resmi tercatat di sistem Cetakia.</p>
            </div>

            <div style="padding: 24px; text-align: left;">
                <div style="background: var(--bg-muted); border: 1px solid var(--border); border-radius: 10px; padding: 14px 16px; margin-bottom: 18px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span style="font-size: 12px; color: var(--t-muted);">Nomor Transaksi Resmi:</span>
                        <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #059669; font-weight: 700; font-size: 11.5px;">201 Created</span>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <strong id="cetakiaSuccessCode" style="font-size: 17px; letter-spacing: 0.5px; color: var(--t-base); font-family: monospace;">-</strong>
                        <button type="button" id="btnCopyCetakiaCode" class="btn btn--sm btn--ghost" style="padding: 4px 10px; font-size: 12px; border: 1px solid var(--border); border-radius: 6px; cursor: pointer;">
                            <i class="bi bi-copy"></i> Salin
                        </button>
                    </div>
                </div>

                <div style="font-size: 13px; display: flex; flex-direction: column; gap: 8px; color: var(--t-base); margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--t-muted);">Pelanggan:</span>
                        <strong id="cetakiaSuccessCustomer">-</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--t-muted);">Sales PIC:</span>
                        <strong id="cetakiaSuccessSales">-</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--t-muted);">Total Penawaran:</span>
                        <strong id="cetakiaSuccessGrandTotal" style="color: #059669; font-size: 14.5px;">Rp 0,00</strong>
                    </div>
                </div>

                <div style="margin-top: 10px;">
                    <button type="button" id="btnCloseCetakiaModal" class="btn" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 18px; font-size: 14px; font-weight: 700; background: var(--primary); color: #fff; border: none; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Selesai / Tutup</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
        JAVASCRIPT INTERACTIVITY & LIVE CALCULATION
    ========================================================== --}}
    @include('admin.estimation.partials.customer-select2')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Inisialisasi Select2 jika tersedia
            if (typeof $ !== 'undefined' && $.fn.select2) {
                $('.select2').not('#customer_id').select2({
                    width: '100%'
                });

                // Inisialisasi Customer Select2 dengan Infinite Scroll & Animasi Loading
                initCetakiaCustomerSelect2('#customer_id');

                $('#customer_id').on('change', function() {
                    const custVal = $(this).val();
                    const sel = $(this).find('option:selected');
                    const cNameInput = document.getElementById('customer_name');
                    if (!custVal) {
                        if (cNameInput) cNameInput.value = '';
                        $('#bill_to').val('');
                        $('#ship_to').val('');
                    } else {
                        const custName = (sel.data('name') || sel.text() || '').trim();
                        if (cNameInput) {
                            cNameInput.value = custName;
                        }
                        const rawBillTo = (sel.data('bill-to') || '').toString().trim();
                        const rawShipTo = (sel.data('ship-to') || '').toString().trim();
                        const finalBillTo = rawBillTo || custName;
                        const finalShipTo = rawShipTo || finalBillTo;
                        $('#bill_to').val(finalBillTo);
                        $('#ship_to').val(finalShipTo);
                    }
                });

                $('#btn_copy_bill_to_offset').on('click', function(e) {
                    e.preventDefault();
                    $('#ship_to').val($('#bill_to').val());
                });

                // Preset Masa Berlaku Penawaran
                $('.btn-expire-preset-offset').on('click', function(e) {
                    e.preventDefault();
                    $('.btn-expire-preset-offset').removeClass('active');
                    $(this).addClass('active');
                    const days = parseInt($(this).data('days')) || 30;
                    const baseDateVal = $('#quotation_date').val() || new Date().toISOString().split('T')[0];
                    const baseDate = new Date(baseDateVal);
                    baseDate.setDate(baseDate.getDate() + days);
                    const yyyy = baseDate.getFullYear();
                    const mm = String(baseDate.getMonth() + 1).padStart(2, '0');
                    const dd = String(baseDate.getDate()).padStart(2, '0');
                    $('#quotation_expired').val(`${yyyy}-${mm}-${dd}`);
                });

                $('#quotation_date').on('change', function() {
                    const qDate = $(this).val();
                    const expDate = $('#quotation_expired').val();
                    if (qDate && (!expDate || expDate < qDate)) {
                        const d = new Date(qDate);
                        d.setDate(d.getDate() + 30);
                        const yyyy = d.getFullYear();
                        const mm = String(d.getMonth() + 1).padStart(2, '0');
                        const dd = String(d.getDate()).padStart(2, '0');
                        $('#quotation_expired').val(`${yyyy}-${mm}-${dd}`);
                        $('.btn-expire-preset-offset').removeClass('active');
                        $('.btn-expire-preset-offset[data-days="30"]').addClass('active');
                    }
                });

                $('#quotation_expired').on('input change', function() {
                    $('.btn-expire-preset-offset').removeClass('active');
                });
            }

            // Elemen Form & Mode
            const form = document.getElementById('offsetEstimationForm');
            const cardMethodOffset = document.getElementById('cardMethodOffset');
            const cardMethodDigital = document.getElementById('cardMethodDigital');
            const offsetQtyWrapper = document.getElementById('offsetQtyWrapper');
            const digitalQtyWrapper = document.getElementById('digitalQtyWrapper');
            const productSelect = document.getElementById('product_id');
            const planoSelect = document.getElementById('plano_material_id');
            const rimsInput = document.getElementById('rims');
            const digitalPiecesInput = document.getElementById('digital_pieces');
            const pkgQuickButtons = document.querySelectorAll('.pkg-quick-btn');
            const priceTypeSelect = document.getElementById('price_type');
            const btnCalculate = document.getElementById('btnCalculate');
            let calcAbortController = null;
            const qtyPiecesNotice = document.getElementById('qtyPiecesNotice');
            const digitalSheetsNotice = document.getElementById('digitalSheetsNotice');

            // Snippet Badges
            const specFinalSize = document.getElementById('specFinalSize');
            const specSheetPerRim = document.getElementById('specSheetPerRim');
            const specPlanoYield = document.getElementById('specPlanoYield');
            const specUpPerSheet = document.getElementById('specUpPerSheet');
            const specPressSize = document.getElementById('specPressSize');
            const specGramature = document.getElementById('specGramature');
            const specPlanoDim = document.getElementById('specPlanoDim');
            const specPlanoPrice = document.getElementById('specPlanoPrice');
            const specExcelEquiv = document.getElementById('specExcelEquiv');

            // Live Output Card
            const liveTotalSellingPrice = document.getElementById('liveTotalSellingPrice');
            const lblUnitSelling1 = document.getElementById('lblUnitSelling1');
            const liveSellingPricePerRim = document.getElementById('liveSellingPricePerRim');
            const liveSellingPricePerPcs = document.getElementById('liveSellingPricePerPcs');
            const liveDiscountWrap = document.getElementById('liveDiscountWrap');
            const liveSubtotalPrice = document.getElementById('liveSubtotalPrice');
            const liveDiscountDesc = document.getElementById('liveDiscountDesc');
            const liveDiscountAmount = document.getElementById('liveDiscountAmount');
            const liveActiveItemSubtotal = document.getElementById('liveActiveItemSubtotal');
            const activeItemTitle = document.getElementById('activeItemTitle');
            const activeItemDescription = document.getElementById('activeItemDescription');
            const activeItemQueueStatus = document.getElementById('activeItemQueueStatus');
            const btnAddOffsetItem = document.getElementById('btnAddOffsetItem');
            const offsetQuoteItemsList = document.getElementById('offsetQuoteItemsList');
            const offsetQuoteItemsCount = document.getElementById('offsetQuoteItemsCount');
            const offsetQuoteMethodsBadge = document.getElementById('offsetQuoteMethodsBadge');
            const offsetGrandTotalItemCount = document.getElementById('offsetGrandTotalItemCount');
            const locationSelect = document.getElementById('location_id');
            let offsetQuoteItems = [];
            let lastCalculatedSignature = null;

            // Discount Form Elements
            const discountTypeInputs = document.querySelectorAll('input[name="discount_type"]');
            const discountValueField = document.getElementById('discountValueField');
            const discountValueInput = document.getElementById('discount_value');
            const discountValueLabel = document.getElementById('discountValueLabel');
            const discountSuffix = document.getElementById('discountSuffix');
            const discountHelpText = document.getElementById('discountHelpText');
            const smartComparisonBox = document.getElementById('smartComparisonBox');
            const smartComparisonText = document.getElementById('smartComparisonText');
            const liveTotalHppBadge = document.getElementById('liveTotalHppBadge');
            const liveTotalHpp = document.getElementById('liveTotalHpp');
            const liveHppPerRim = document.getElementById('liveHppPerRim');
            const liveHppPerPcs = document.getElementById('liveHppPerPcs');

            // Breakdown Rows
            const liveRow1Wrap = document.getElementById('liveRow1Wrap');
            const liveRow1Title = document.getElementById('liveRow1Title');
            const livePaperCost = document.getElementById('livePaperCost');
            const livePaperDetail = document.getElementById('livePaperDetail');

            const liveRow2Wrap = document.getElementById('liveRow2Wrap');
            const liveRow2Title = document.getElementById('liveRow2Title');
            const livePlateCost = document.getElementById('livePlateCost');
            const livePlateDetail = document.getElementById('livePlateDetail');

            const liveRow3Wrap = document.getElementById('liveRow3Wrap');
            const livePrintCost = document.getElementById('livePrintCost');
            const livePrintDetail = document.getElementById('livePrintDetail');

            const liveRow4Wrap = document.getElementById('liveRow4Wrap');
            const liveCuttingCost = document.getElementById('liveCuttingCost');
            const liveCuttingDetail = document.getElementById('liveCuttingDetail');
            const priceTypeBadge = document.getElementById('priceTypeBadge');

            // Matrix Table & Headers
            const matrixHeaderTitle = document.getElementById('matrixHeaderTitle');
            const matrixHeaderSub = document.getElementById('matrixHeaderSub');
            const matrixTabWrap = document.getElementById('matrixTabWrap');
            const matrixTableHead = document.getElementById('matrixTableHead');
            const matrixTableBody = document.getElementById('matrixTableBody');
            const matrixTabButtons = document.querySelectorAll('.matrix-tab-btn');
            let currentMethod = 'offset';
            let currentMatrixData = null;
            let currentMatrixSide = 'one_side';

            // Modal Preview
            const modal = document.getElementById('modalOffsetPreview');
            const btnOpenModal = document.getElementById('btnOpenModal');
            const btnCloseModal = document.getElementById('btnCloseModal');
            const btnCancelModal = document.getElementById('btnCancelModal');
            const btnPrintEstimation = document.getElementById('btnPrintEstimation');
            let lastCalculatedData = null;
            const layoutPreviewModal = document.getElementById('modalOffsetLayoutPreview');
            const btnOpenOffsetLayoutPreview = document.getElementById('btnOpenOffsetLayoutPreview');
            const btnCloseOffsetLayoutPreview = document.getElementById('btnCloseOffsetLayoutPreview');
            const dismissibleModals = Array.from(document.querySelectorAll('.modal-overlay'));

            function closePopup(modalElement) {
                modalElement.classList.remove('is-open');
            }

            dismissibleModals.forEach(modalElement => {
                modalElement.addEventListener('click', function(event) {
                    if (event.target === modalElement) closePopup(modalElement);
                });
            });

            document.addEventListener('keydown', function(event) {
                if (event.key !== 'Escape') return;
                const activeModal = dismissibleModals.slice().reverse().find(modalElement =>
                    modalElement.classList.contains('is-open')
                );
                if (!activeModal) return;
                event.preventDefault();
                closePopup(activeModal);
            });

            // Helper Format Rupiah (Format Akuntansi Cetakia: Rp ...,00)
            function formatRupiah(number) {
                const n = Number(number) || 0;
                return 'Rp ' + n.toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function getCurrentCalculationSignature() {
                return [
                    currentMethod,
                    productSelect.value,
                    planoSelect.value,
                    currentMethod === 'digital' ? digitalPiecesInput.value : rimsInput.value,
                    document.querySelector('input[name="print_sides"]:checked')?.value || '1',
                    priceTypeSelect.value,
                    locationSelect?.value || ''
                ].join('|');
            }

            function getDataMethod(data) {
                return data?.mode === 'digital' || data?.method === 'digital' ? 'digital' : 'offset';
            }

            function getItemSubtotal(data) {
                return Number(data?.totals?.subtotal ?? data?.totals?.total_selling_price) || 0;
            }

            function getQuoteLine(data, signature, id, queued) {
                const method = getDataMethod(data);
                const isDigital = method === 'digital';
                const pieces = isDigital
                    ? (Number(data.specs?.pieces) || 0)
                    : (Number(data.input?.total_pcs) || 0);
                const digitalRimEquivalent = Math.round((pieces / 500) * 100) / 100;
                const rims = isDigital
                    ? digitalRimEquivalent
                    : (Number(data.input?.rims) || 0);
                const useLembarUnit = isDigital || rims < 1;
                const quantity = useLembarUnit
                    ? Math.max(1, pieces || Math.round(rims * 500) || Number(data.specs?.a3_sheets_needed) || 1)
                    : rims;
                const unitName = useLembarUnit ? 'Lembar' : 'Rim';
                const unitCode = useLembarUnit ? 'lbr' : 'rim';
                const amount = getItemSubtotal(data);
                const productName = data.product?.name || 'Brosur';
                const productSize = isDigital
                    ? (data.product?.size_name || '')
                    : `${data.product?.final_length || '-'} × ${data.product?.final_width || '-'} cm`;
                const materialName = data.material?.name || 'Material';
                const sides = isDigital ? Number(data.specs?.print_sides) : Number(data.input?.print_sides);
                const itemName = /^brosur\b/i.test(productName) ? productName : `Brosur ${productName}`;
                const qtyText = isDigital
                    ? `${pieces.toLocaleString('id-ID')} pcs · ${Number(data.specs?.a3_sheets_needed || 0).toLocaleString('id-ID')} lembar A3+`
                    : `${Number(data.input?.rims || 0).toLocaleString('id-ID')} rim · ${pieces.toLocaleString('id-ID')} pcs`;
                const methodText = isDigital ? 'Digital Print A3+' : 'Offset SM 52';

                return {
                    id: id || signature,
                    signature: signature || '',
                    queued: Boolean(queued),
                    method,
                    data,
                    itemName,
                    description: `${methodText} · ${materialName} · ${productSize} · ${sides === 2 ? '2 sisi' : '1 sisi'} · ${qtyText}`,
                    qtyText,
                    quantity,
                    amount,
                    unitPrice: quantity > 0 ? Math.round((amount / quantity) * 100) / 100 : amount,
                    unitName,
                    unitCode,
                    productName,
                    productSize,
                    materialName,
                    pieces,
                    rims,
                    totalHpp: Number(data.totals?.total_hpp) || 0
                };
            }

            function getCurrentQuoteLine() {
                if (!lastCalculatedData || lastCalculatedSignature !== getCurrentCalculationSignature()) return null;
                return getQuoteLine(lastCalculatedData, lastCalculatedSignature, 'active-item', false);
            }

            function getQuoteLines() {
                if (offsetQuoteItems.length) {
                    return offsetQuoteItems.map(item => getQuoteLine(item.data, item.signature, item.id, true));
                }
                const activeLine = getCurrentQuoteLine();
                return activeLine ? [activeLine] : [];
            }

            function getGlobalQuoteTotals(lines) {
                const subtotal = lines.reduce((sum, item) => sum + item.amount, 0);
                const discountType = document.querySelector('input[name="discount_type"]:checked')?.value || 'none';
                let rawDiscountValue = discountValueInput?.value.trim() || '';
                if (discountType === 'nominal') rawDiscountValue = rawDiscountValue.replace(/\D/g, '');
                const discountValue = Number(rawDiscountValue) || 0;
                let discountAmount = 0;

                if (discountType === 'percentage') {
                    discountAmount = Math.round(subtotal * Math.min(discountValue, 100) / 100 * 100) / 100;
                } else if (discountType === 'nominal') {
                    discountAmount = Math.min(subtotal, discountValue);
                }

                const dpp = Math.max(0, subtotal - discountAmount);
                const isTaxEnabled = Boolean(document.getElementById('tax_enabled_check')?.checked);
                const taxAmount = isTaxEnabled ? Math.round(dpp * 0.11 * 100) / 100 : 0;

                return {
                    subtotal,
                    discountType,
                    discountValue,
                    discountAmount,
                    dpp,
                    isTaxEnabled,
                    taxAmount,
                    grandTotal: dpp + taxAmount
                };
            }

            function renderQuoteItems(lines) {
                offsetQuoteItemsList.replaceChildren();
                if (!lines.length) {
                    const empty = document.createElement('div');
                    empty.className = 'offset-quote-empty';
                    empty.textContent = 'Hitung spesifikasi item untuk melihat estimasi di sini.';
                    offsetQuoteItemsList.appendChild(empty);
                    return;
                }

                lines.forEach(line => {
                    const row = document.createElement('div');
                    row.className = 'offset-quote-item';

                    const details = document.createElement('div');
                    details.className = 'offset-quote-item__details';
                    const title = document.createElement('strong');
                    title.textContent = line.itemName;
                    const description = document.createElement('small');
                    description.textContent = line.description;
                    details.append(title, description);

                    const amount = document.createElement('strong');
                    amount.className = 'offset-quote-item__amount';
                    amount.textContent = formatRupiah(line.amount);

                    const actions = document.createElement('div');
                    actions.className = 'offset-quote-item__actions';
                    const layoutButton = document.createElement('button');
                    layoutButton.type = 'button';
                    layoutButton.className = 'btn btn--ghost btn--sm';
                    layoutButton.dataset.layoutItemId = line.id;
                    layoutButton.innerHTML = '<i class="bi bi-grid-3x3-gap"></i> Layout';
                    actions.appendChild(layoutButton);

                    if (line.queued) {
                        const removeButton = document.createElement('button');
                        removeButton.type = 'button';
                        removeButton.className = 'btn btn--ghost btn--sm offset-remove-item';
                        removeButton.dataset.removeItemId = line.id;
                        removeButton.setAttribute('aria-label', 'Hapus ' + line.itemName);
                        removeButton.innerHTML = '<i class="bi bi-trash3"></i>';
                        actions.appendChild(removeButton);
                    }

                    row.append(details, amount, actions);
                    offsetQuoteItemsList.appendChild(row);
                });
            }

            function renderGlobalQuote() {
                const lines = getQuoteLines();
                const totals = getGlobalQuoteTotals(lines);
                renderQuoteItems(lines);

                offsetQuoteItemsCount.textContent = `${lines.length} item${lines.length === 1 ? '' : ''}`;
                offsetGrandTotalItemCount.textContent = `${lines.length} item`;
                const methods = [...new Set(lines.map(item => item.method))];
                offsetQuoteMethodsBadge.textContent = methods.length
                    ? (methods.length === 2 ? 'Offset + Digital' : methods[0] === 'digital' ? 'Digital A3+' : 'Offset')
                    : 'Belum ada item';

                liveSubtotalPrice.textContent = formatRupiah(totals.subtotal);
                if (totals.discountAmount > 0) {
                    liveDiscountWrap.style.display = 'block';
                    liveDiscountDesc.textContent = totals.discountType === 'percentage'
                        ? `${totals.discountValue}%`
                        : 'Nominal';
                    liveDiscountAmount.textContent = '- ' + formatRupiah(totals.discountAmount);
                } else {
                    liveDiscountWrap.style.display = 'none';
                }

                const taxDetails = document.getElementById('liveTaxDetailsRow');
                if (totals.isTaxEnabled) {
                    taxDetails.style.display = 'block';
                    document.getElementById('liveTaxBaseAmount').textContent = formatRupiah(totals.dpp);
                    document.getElementById('liveTaxAmount').textContent = '+ ' + formatRupiah(totals.taxAmount);
                } else {
                    taxDetails.style.display = 'none';
                }

                liveTotalSellingPrice.textContent = formatRupiah(totals.grandTotal);
                locationSelect.disabled = offsetQuoteItems.length > 0;
                priceTypeSelect.disabled = offsetQuoteItems.length > 0;
                $('#location_id, #price_type').trigger('change.select2');
                updateActiveItemPanel();
            }

            function drawSheetLayout(svg, sheetWidth, sheetHeight, pieceWidth, pieceHeight, count, label) {
                const ns = 'http://www.w3.org/2000/svg';
                const safeCount = Math.max(1, Math.min(24, Math.floor(Number(count) || 1)));
                const viewWidth = 360;
                const viewHeight = 250;
                const bounds = { x: 22, y: 30, width: 316, height: 184 };
                const scale = Math.min(bounds.width / sheetWidth, bounds.height / sheetHeight);
                const sheetW = sheetWidth * scale;
                const sheetH = sheetHeight * scale;
                const sheetX = bounds.x + (bounds.width - sheetW) / 2;
                const sheetY = bounds.y + (bounds.height - sheetH) / 2;
                const sheet = document.createElementNS(ns, 'rect');
                sheet.setAttribute('x', sheetX);
                sheet.setAttribute('y', sheetY);
                sheet.setAttribute('width', sheetW);
                sheet.setAttribute('height', sheetH);
                sheet.setAttribute('rx', '7');
                sheet.setAttribute('class', 'layout-sheet');
                svg.replaceChildren(sheet);

                let best = null;
                for (const rotated of [false, true]) {
                    const itemWidth = rotated ? pieceHeight : pieceWidth;
                    const itemHeight = rotated ? pieceWidth : pieceHeight;
                    for (let columns = 1; columns <= safeCount; columns++) {
                        const rows = Math.ceil(safeCount / columns);
                        const fits = columns * itemWidth <= sheetWidth && rows * itemHeight <= sheetHeight;
                        if (!fits) continue;
                        const fill = (columns * itemWidth / sheetWidth) * (rows * itemHeight / sheetHeight);
                        const balance = Math.abs((columns * itemWidth / sheetWidth) - (rows * itemHeight / sheetHeight));
                        const score = fill - balance * 0.02;
                        if (!best || score > best.score) best = { columns, rows, itemWidth, itemHeight, rotated, score };
                    }
                }

                if (!best) {
                    best = {
                        columns: Math.ceil(Math.sqrt(safeCount)),
                        rows: Math.ceil(safeCount / Math.ceil(Math.sqrt(safeCount))),
                        itemWidth: sheetWidth / Math.ceil(Math.sqrt(safeCount)),
                        itemHeight: sheetHeight / Math.ceil(safeCount / Math.ceil(Math.sqrt(safeCount))),
                        rotated: false
                    };
                }

                const cellW = best.itemWidth * scale;
                const cellH = best.itemHeight * scale;
                const gapX = Math.max(0, (sheetW - best.columns * cellW) / (best.columns + 1));
                const gapY = Math.max(0, (sheetH - best.rows * cellH) / (best.rows + 1));
                for (let index = 0; index < safeCount; index++) {
                    const column = index % best.columns;
                    const row = Math.floor(index / best.columns);
                    const rect = document.createElementNS(ns, 'rect');
                    rect.setAttribute('x', sheetX + gapX + column * (cellW + gapX));
                    rect.setAttribute('y', sheetY + gapY + row * (cellH + gapY));
                    rect.setAttribute('width', cellW);
                    rect.setAttribute('height', cellH);
                    rect.setAttribute('rx', '3');
                    rect.setAttribute('class', 'layout-piece');
                    svg.appendChild(rect);
                }

                const sheetLabel = document.createElementNS(ns, 'text');
                sheetLabel.setAttribute('x', viewWidth / 2);
                sheetLabel.setAttribute('y', viewHeight - 12);
                sheetLabel.setAttribute('text-anchor', 'middle');
                sheetLabel.setAttribute('class', 'layout-sheet-label');
                sheetLabel.textContent = `${sheetWidth} × ${sheetHeight} cm · ${safeCount} ${label}`;
                svg.appendChild(sheetLabel);
                svg.setAttribute('viewBox', `0 0 ${viewWidth} ${viewHeight}`);
            }

            function openLayoutPreview(data) {
                if (!data) return;
                const digital = getDataMethod(data) === 'digital';
                const title = document.getElementById('offsetLayoutPressTitle');
                const pressCaption = document.getElementById('offsetLayoutPressCaption');
                const planoCard = document.getElementById('offsetLayoutPlanoCard');
                const meta = document.getElementById('offsetLayoutPreviewMeta');
                const pressSvg = document.getElementById('offsetLayoutPressSvg');
                const method = digital ? 'Digital Print A3+' : 'Offset SM 52';
                const sides = digital ? data.specs?.print_sides : data.input?.print_sides;
                const productName = data.product?.name || 'Brosur';
                const materialName = data.material?.name || '-';

                meta.textContent = `${productName} · ${materialName} · ${method} · ${Number(sides) === 2 ? '2 sisi' : '1 sisi'}`;

                if (digital) {
                    const up = Number(data.product?.up_per_sheet) || 1;
                    const sizeName = String(data.product?.size_name || '').toUpperCase();
                    const pieceWidth = sizeName === 'A4' ? 21 : 10;
                    const pieceHeight = sizeName === 'A4' ? 29.7 : 14.8;
                    title.textContent = 'Susunan produk pada lembar A3+';
                    pressCaption.textContent = `${data.specs?.pieces || 0} pcs · ${data.specs?.a3_sheets_needed || 0} lembar A3+ dibutuhkan`;
                    drawSheetLayout(pressSvg, 32.5, 48.5, pieceWidth, pieceHeight, up, 'up');
                    planoCard.style.display = 'none';
                } else {
                    const up = Number(data.product?.up_per_sheet) || 1;
                    const pressWidth = Number(data.product?.print_sheet_width) || 32.5;
                    const pressHeight = Number(data.product?.print_sheet_length) || 45;
                    const productWidth = Number(data.product?.final_width) || 10;
                    const productHeight = Number(data.product?.final_length) || 14.8;
                    const planoYield = Number(data.product?.plano_cut_yield) || 1;
                    const planoWidth = Number(data.material?.width) || pressWidth;
                    const planoHeight = Number(data.material?.length) || pressHeight;
                    title.textContent = 'Susunan produk pada lembar mesin';
                    pressCaption.textContent = `${productWidth} × ${productHeight} cm · ${up} up per lembar mesin`;
                    drawSheetLayout(pressSvg, pressWidth, pressHeight, productWidth, productHeight, up, 'up');
                    document.getElementById('offsetLayoutPlanoCaption').textContent =
                        `${planoWidth} × ${planoHeight} cm · ${planoYield} lembar mesin per plano`;
                    drawSheetLayout(document.getElementById('offsetLayoutPlanoSvg'), planoWidth, planoHeight, pressWidth, pressHeight, planoYield, 'lembar mesin');
                    planoCard.style.display = '';
                }

                layoutPreviewModal.classList.add('is-open');
                layoutPreviewModal.style.display = 'flex';
            }

            btnOpenOffsetLayoutPreview.addEventListener('click', function() {
                const line = getCurrentQuoteLine();
                if (line) openLayoutPreview(line.data);
            });
            btnCloseOffsetLayoutPreview.addEventListener('click', function() {
                layoutPreviewModal.classList.remove('is-open');
                layoutPreviewModal.style.display = 'none';
            });

            function updateActiveItemPanel() {
                const line = getCurrentQuoteLine();
                if (!line) {
                    activeItemTitle.textContent = 'Lengkapi spesifikasi item';
                    activeItemDescription.textContent = 'Hasil item aktif sebelum diskon quotation.';
                    liveActiveItemSubtotal.textContent = formatRupiah(0);
                    btnAddOffsetItem.disabled = true;
                    btnOpenOffsetLayoutPreview.disabled = true;
                    activeItemQueueStatus.textContent = '';
                    return;
                }

                activeItemTitle.textContent = line.itemName;
                activeItemDescription.textContent = line.description;
                liveActiveItemSubtotal.textContent = formatRupiah(line.amount);
                btnOpenOffsetLayoutPreview.disabled = false;
                const alreadyQueued = offsetQuoteItems.some(item => item.signature === line.signature);
                const contextMatches = !offsetQuoteItems.length || offsetQuoteItems.every(item =>
                    item.context.locationId === (locationSelect?.value || '') &&
                    item.context.priceType === priceTypeSelect.value
                );
                btnAddOffsetItem.disabled = alreadyQueued || !contextMatches;
                activeItemQueueStatus.textContent = alreadyQueued
                    ? 'Item dengan spesifikasi ini sudah ada di daftar penawaran.'
                    : !contextMatches
                        ? 'Lokasi dan profil harga harus sama dengan item yang sudah ditambahkan.'
                        : offsetQuoteItems.length
                            ? 'Item ini belum masuk ke daftar penawaran.'
                            : 'Item aktif menjadi penawaran tunggal sampai item lain ditambahkan.';
            }

            btnAddOffsetItem.addEventListener('click', function() {
                const line = getCurrentQuoteLine();
                if (!line) {
                    showNotificationToast('Kalkulasi Belum Siap', 'Tunggu sampai hasil kalkulasi item tampil.', 'warning');
                    return;
                }
                if (offsetQuoteItems.some(item => item.signature === line.signature)) return;

                const context = {
                    locationId: locationSelect?.value || '',
                    priceType: priceTypeSelect.value
                };
                if (offsetQuoteItems.length && offsetQuoteItems.some(item =>
                    item.context.locationId !== context.locationId || item.context.priceType !== context.priceType
                )) {
                    showNotificationToast('Profil Penawaran Berbeda', 'Semua item dalam satu quotation harus memakai lokasi dan profil harga yang sama.', 'warning');
                    return;
                }

                offsetQuoteItems.push({
                    id: `offset-item-${Date.now()}-${offsetQuoteItems.length}`,
                    signature: line.signature,
                    data: JSON.parse(JSON.stringify(lastCalculatedData)),
                    context
                });
                renderGlobalQuote();
            });

            offsetQuoteItemsList.addEventListener('click', function(event) {
                const layoutButton = event.target.closest('[data-layout-item-id]');
                if (layoutButton) {
                    const line = getQuoteLines().find(item => item.id === layoutButton.dataset.layoutItemId);
                    if (line) openLayoutPreview(line.data);
                    return;
                }
                const removeButton = event.target.closest('[data-remove-item-id]');
                if (removeButton) {
                    offsetQuoteItems = offsetQuoteItems.filter(item => item.id !== removeButton.dataset.removeItemId);
                    renderGlobalQuote();
                }
            });

            // Switch Method (Offset vs Digital)
            function setMethod(method) {
                currentMethod = method;
                if (method === 'digital') {
                    cardMethodDigital.classList.add('active');
                    cardMethodOffset.classList.remove('active');
                    document.querySelector('input[name="production_method"][value="digital"]').checked = true;

                    offsetQtyWrapper.style.display = 'none';
                    digitalQtyWrapper.style.display = 'block';

                    liveRow3Wrap.style.display = 'none';
                    liveRow4Wrap.style.display = 'none';
                    liveRow1Title.textContent = '1. Ongkos Cetak Lembar A3+';
                    liveRow2Title.textContent = '2. Ongkos Potong Digital';
                    lblUnitSelling1.textContent = 'Paket:';

                    matrixHeaderTitle.textContent = 'TABEL PAKET BROSUR DIGITAL A3+ (100 & 500 LEMBAR)';
                    matrixHeaderSub.textContent =
                        'Perbandingan paket cetak cepat digital A3+ (1 Sisi & 2 Sisi) lengkap ongkos print & potong. Klik "Pilih Paket" untuk menerapkan.';
                    matrixTabWrap.style.display = 'none';

                    updateDigitalSheetsNotice();
                } else {
                    cardMethodOffset.classList.add('active');
                    cardMethodDigital.classList.remove('active');
                    document.querySelector('input[name="production_method"][value="offset"]').checked = true;

                    offsetQtyWrapper.style.display = 'block';
                    digitalQtyWrapper.style.display = 'none';

                    liveRow3Wrap.style.display = 'flex';
                    liveRow4Wrap.style.display = 'flex';
                    liveRow1Title.textContent = '1. Kertas Plano';
                    liveRow2Title.textContent = '2. Plat CTP Mesin';
                    lblUnitSelling1.textContent = 'Per Rim:';

                    matrixHeaderTitle.textContent = 'SIMULASI PRICELIST BERTINGKAT MESIN OFFSET (1 S/D 10 RIM)';
                    matrixHeaderSub.textContent =
                        'Perbandingan lengkap HPP dan harga jual rekomendasi per rim & per lembar. Klik tombol "Pilih" untuk menerapkan kuantitas tersebut ke form.';
                    matrixTabWrap.style.display = 'flex';

                    updateQtyPieces();
                }
                executeCalculation();
            }

            cardMethodOffset.addEventListener('click', function() {
                setMethod('offset');
            });

            cardMethodDigital.addEventListener('click', function() {
                setMethod('digital');
            });

            // Quick package buttons for Digital
            pkgQuickButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    pkgQuickButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    const qty = parseInt(this.getAttribute('data-pkg-qty')) || 100;
                    digitalPiecesInput.value = qty;
                    updateDigitalSheetsNotice();
                    executeCalculation();
                });
            });

            // Update notice digital
            function updateDigitalSheetsNotice() {
                const opt = productSelect.options[productSelect.selectedIndex];
                const isA4 = opt && opt.text.toLowerCase().includes('a4') && !opt.text.toLowerCase().includes(
                    '1/3') && !opt.text.toLowerCase().includes('dl');
                const up = isA4 ? 2 : 4;
                const pieces = parseInt(digitalPiecesInput.value) || 100;
                const sheets = Math.ceil(pieces / up);
                digitalSheetsNotice.textContent =
                    `Kebutuhan Cetak: ${sheets} Lembar A3+ (${up}-up) · Ongkos Potong Rp 35.000`;
            }

            // Update badge info produk saat opsi berubah
            function updateProductBadges() {
                const opt = productSelect.options[productSelect.selectedIndex];
                if (!opt || !opt.value) {
                    specFinalSize.textContent = '-';
                    specSheetPerRim.textContent = '-';
                    specPlanoYield.textContent = '-';
                    specUpPerSheet.textContent = '-';
                    specPressSize.textContent = '-';
                    return;
                }
                specFinalSize.textContent = opt.getAttribute('data-final-size') || '-';
                specSheetPerRim.textContent = opt.getAttribute('data-sheet-per-rim') || '-';
                specPlanoYield.textContent = opt.getAttribute('data-plano-yield') || '-';
                specUpPerSheet.textContent = opt.getAttribute('data-up-per-sheet') || '-';
                specPressSize.textContent = opt.getAttribute('data-press-size') || '-';

                updateDigitalSheetsNotice();
                updateExcelEquivBadge();
            }

            // Update badge info kertas plano saat opsi berubah
            function updatePlanoBadges() {
                const opt = planoSelect.options[planoSelect.selectedIndex];
                if (!opt || !opt.value) {
                    specGramature.textContent = '-';
                    specPlanoDim.textContent = '-';
                    specPlanoPrice.textContent = '-';
                    updateExcelEquivBadge();
                    return;
                }
                specGramature.textContent = opt.getAttribute('data-gramature') || '-';
                specPlanoDim.textContent = opt.getAttribute('data-size') || '-';
                specPlanoPrice.textContent = formatRupiah(parseFloat(opt.getAttribute('data-price') || 0));

                updateExcelEquivBadge();
            }

            // Update badge ekuivalen item Excel
            function updateExcelEquivBadge() {
                if (!specExcelEquiv) return;
                const prodOpt = productSelect.options[productSelect.selectedIndex];
                const matOpt = planoSelect.options[planoSelect.selectedIndex];
                if (!prodOpt || !matOpt || !prodOpt.value || !matOpt.value) {
                    specExcelEquiv.textContent = '-';
                    return;
                }
                const prodText = prodOpt.text.toLowerCase();
                const matText = matOpt.text.toLowerCase();

                let size = 'A5';
                if (prodText.includes('a4') && !prodText.includes('1/3') && !prodText.includes('dl')) {
                    size = 'A4';
                }

                let matName = 'AP 120gsm';
                if (matText.includes('150')) {
                    matName = 'AP 150gsm';
                } else if (matText.includes('hvs') || matText.includes('100')) {
                    matName = 'HVS 100gsm';
                } else if (matText.includes('120')) {
                    matName = 'AP 120gsm';
                }

                specExcelEquiv.textContent = `Brosur ${matName} ${size}`;
            }

            // Update notifikasi jumlah pcs offset
            function updateQtyPieces() {
                const rims = parseFloat(rimsInput.value) || 0;
                const pcs = Math.round(rims * 500);
                qtyPiecesNotice.textContent = '= ' + pcs.toLocaleString('id-ID') + ' lembar brosur jadi';
            }

            // Render Matriks Tabel Offset
            
        function filterOffsetMatrixRows() {
            const input = document.getElementById("offsetMatrixSearch");
            const clearBtn = document.getElementById("offsetMatrixSearchClear");
            const tbody = document.getElementById("matrixTableBody");
            if (!input || !tbody) return;

            const query = (input.value || "").trim().toLowerCase();
            if (clearBtn) {
                clearBtn.style.display = query ? "block" : "none";
            }

            const rows = Array.from(tbody.querySelectorAll("tr:not(.no-search-result)"));
            const prevNoResult = tbody.querySelector(".no-search-result");
            if (prevNoResult) prevNoResult.remove();

            if (rows.length === 0) return;
            if (rows.length === 1 && rows[0].cells.length === 1 && rows[0].cells[0].colSpan > 1) {
                return;
            }

            let matchCount = 0;
            const cleanQuery = query.replace(/\./g, "");

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                const cleanText = text.replace(/\./g, "");
                const isMatch = !query || text.includes(query) || (cleanQuery && cleanText.includes(cleanQuery));

                row.style.display = isMatch ? "" : "none";
                if (isMatch) matchCount++;
            });

            if (query && matchCount === 0) {
                const noRow = document.createElement("tr");
                noRow.className = "no-search-result";
                noRow.innerHTML = `<td colspan="8" style="text-align: center; padding: 24px; color: var(--t-muted);"><i class="bi bi-search"></i> Tidak ada baris yang sesuai dengan pencarian "<strong>${query}</strong>".</td>`;
                tbody.appendChild(noRow);
            }
        }

        // Search input event listeners (tanpa DOMContentLoaded tambahan karena sudah di dalam block DOMContentLoaded)
        const offSearchInput = document.getElementById("offsetMatrixSearch");
        if (offSearchInput) {
            offSearchInput.addEventListener("input", filterOffsetMatrixRows);
            offSearchInput.addEventListener("keyup", filterOffsetMatrixRows);
        }
        const offSearchClear = document.getElementById("offsetMatrixSearchClear");
        if (offSearchClear) {
            offSearchClear.addEventListener("click", function() {
                if (offSearchInput) {
                    offSearchInput.value = "";
                    filterOffsetMatrixRows();
                    offSearchInput.focus();
                }
            });
        }

            function renderOffsetMatrixTable(side) {
                matrixTableHead.innerHTML = `
                    <tr>
                        <th>Qty (Rim)</th>
                        <th>Total Lembar Jadi</th>
                        <th>Total HPP</th>
                        <th>HPP / Rim</th>
                        <th class="col-highlight">Harga Jual / Rim</th>
                        <th class="col-highlight">Harga Jual / Pcs</th>
                        <th class="col-highlight">Total Harga Jual</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                `;

                if (!currentMatrixData || !currentMatrixData[side]) {
                    matrixTableBody.innerHTML =
                        `<tr><td colspan="8" style="text-align: center; padding: 24px; color: var(--t-muted);"><i class="bi bi-arrow-repeat spin" style="margin-right: 6px;"></i> Memuat data matriks harga...</td></tr>`;
                    return;
                }

                const list = currentMatrixData[side];
                let rowsHtml = '';
                const currentRims = parseFloat(rimsInput.value) || 1;

                Object.keys(list).forEach(key => {
                    const row = list[key];
                    const isSelected = (parseFloat(row.rims) === currentRims);
                    const selectedClass = isSelected ? 'is-selected' : '';

                    rowsHtml += `
                        <tr class="${selectedClass}">
                            <td style="font-weight: 700;">
                                ${row.rims} Rim
                                ${isSelected ? '<span class="badge-selected">Dipilih</span>' : ''}
                            </td>
                            <td>${row.pcs.toLocaleString('id-ID')} pcs</td>
                            <td>${formatRupiah(row.total_hpp)}</td>
                            <td>${formatRupiah(row.hpp_per_rim)}</td>
                            <td class="col-highlight">${formatRupiah(row.selling_price_per_rim)}</td>
                            <td class="col-highlight">${formatRupiah(row.selling_price_per_pcs)}</td>
                            <td class="col-highlight">${formatRupiah(row.total_selling_price)}</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-select-qty" data-rims="${row.rims}">
                                    Pilih
                                </button>
                            </td>
                        </tr>
                    `;
                });

                matrixTableBody.innerHTML = rowsHtml;
                filterOffsetMatrixRows();

                // Event listener untuk tombol 'Pilih'
                document.querySelectorAll('.btn-select-qty').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const rims = this.getAttribute('data-rims');
                        rimsInput.value = rims;
                        updateQtyPieces();
                        executeCalculation();
                    });
                });
            }

            // Render Matriks Tabel Digital
            function renderDigitalMatrixTable() {
                matrixTableHead.innerHTML = `
                    <tr>
                        <th>Paket Brosur</th>
                        <th>Kebutuhan Cetak</th>
                        <th>Ongkos Print</th>
                        <th>Ongkos Potong</th>
                        <th>Total Biaya (HPP)</th>
                        <th class="col-highlight">Harga Jual Paket</th>
                        <th class="col-highlight">Harga / Lembar</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                `;

                if (!currentMatrixData || !Array.isArray(currentMatrixData)) {
                    matrixTableBody.innerHTML =
                        `<tr><td colspan="8" style="text-align: center; padding: 24px; color: var(--t-muted);">Data paket belum tersedia.</td></tr>`;
                    return;
                }

                const currentPieces = parseInt(digitalPiecesInput.value) || 100;
                const currentSide = parseInt(document.querySelector('input[name="print_sides"]:checked')?.value ||
                    1);

                let rowsHtml = '';
                currentMatrixData.forEach(row => {
                    const isSelected = (row.pieces === currentPieces && row.print_sides === currentSide);
                    const selectedClass = isSelected ? 'is-selected' : '';

                    rowsHtml += `
                        <tr class="${selectedClass}">
                            <td style="font-weight: 700;">
                                ${row.label}
                                ${isSelected ? '<span class="badge-selected">Dipilih</span>' : ''}
                            </td>
                            <td>${row.a3_sheets} Lembar A3+</td>
                            <td>${formatRupiah(row.print_cost)}</td>
                            <td>${formatRupiah(row.cutting_cost)}</td>
                            <td>${formatRupiah(row.total_hpp)}</td>
                            <td class="col-highlight">${formatRupiah(row.total_selling_price)}</td>
                            <td class="col-highlight">${formatRupiah(row.selling_price_per_pcs)} / pcs</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-select-pkg" data-pieces="${row.pieces}" data-sides="${row.print_sides}">
                                    Pilih Paket
                                </button>
                            </td>
                        </tr>
                    `;
                });

                matrixTableBody.innerHTML = rowsHtml;
                filterOffsetMatrixRows();

                // Event listener tombol 'Pilih Paket'
                document.querySelectorAll('.btn-select-pkg').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const p = parseInt(this.getAttribute('data-pieces'));
                        const s = this.getAttribute('data-sides');
                        digitalPiecesInput.value = p;
                        document.querySelector(`input[name="print_sides"][value="${s}"]`).checked =
                            true;
                        pkgQuickButtons.forEach(b => {
                            b.classList.toggle('active', parseInt(b.getAttribute(
                                'data-pkg-qty')) === p);
                        });
                        updateDigitalSheetsNotice();
                        executeCalculation();
                    });
                });
            }

            // Fungsi Eksekusi Perhitungan via AJAX
            async function executeCalculation() {
                const productId = productSelect.value;
                const planoMaterialId = planoSelect.value;
                const rims = rimsInput.value;
                const digitalPieces = digitalPiecesInput.value;
                const printSides = document.querySelector('input[name="print_sides"]:checked')?.value || 1;
                const priceType = priceTypeSelect.value;
                const locationId = document.getElementById('location_id')?.value || '';
                const customerName = document.getElementById('customer_name')?.value || '';
                const customerPhone = document.getElementById('customer_phone')?.value || '';
                const leadTime = document.getElementById('lead_time')?.value || 3;
                const notes = document.getElementById('notes')?.value || '';

                if (!productId || !planoMaterialId) {
                    return;
                }

                // Validasi kuantitas aktif agar tidak mengirim request saat input sedang kosong/dihapus sementara
                if (currentMethod === 'offset') {
                    if (!rims || parseFloat(rims) <= 0) return;
                } else {
                    if (!digitalPieces || parseInt(digitalPieces) <= 0) return;
                }
                const requestSignature = getCurrentCalculationSignature();
                renderGlobalQuote();

                if (calcAbortController) {
                    calcAbortController.abort();
                }
                calcAbortController = new AbortController();

                const realtimeStatusBadge = document.getElementById('realtimeStatusBadge');
                const liveCalcSpinner = document.getElementById('liveCalcSpinner');
                if (realtimeStatusBadge) {
                    realtimeStatusBadge.innerHTML = '<span class="spinner-border spinner-border-sm" style="width: 12px; height: 12px; border-width: 2px;" role="status"></span> Menghitung...';
                }
                if (liveCalcSpinner) {
                    liveCalcSpinner.style.display = 'inline-block';
                }
                if (btnCalculate) {
                    btnCalculate.disabled = true;
                    btnCalculate.innerHTML =
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menghitung...';
                }

                try {
                    const response = await fetch("{{ route('admin_calculate_offset') }}", {
                        method: 'POST',
                        signal: calcAbortController.signal,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            production_method: currentMethod,
                            product_id: productId,
                            plano_material_id: planoMaterialId,
                            rims: rims,
                            digital_pieces: digitalPieces,
                            print_sides: printSides,
                            price_type: priceType,
                            location_id: locationId,
                            customer_name: customerName,
                            customer_phone: customerPhone,
                            lead_time: leadTime,
                            notes: notes,
                            discount_type: 'none',
                            discount_value: 0
                        })
                    });

                    const res = await response.json();

                    if (!res.success) {
                        showNotificationToast('Gagal Menghitung', res.message || 'Terjadi kesalahan sistem.', 'error');
                        return;
                    }
                    if (requestSignature !== getCurrentCalculationSignature()) return;

                    const data = res.data;
                    lastCalculatedData = data;
                    lastCalculatedSignature = requestSignature;
                    currentMatrixData = res.matrix;

                    // Mode Digital Print A3+
                    if (res.method === 'digital') {
                        liveSellingPricePerRim.textContent = data.specs.pieces.toLocaleString('id-ID') +
                            ' Lembar';
                        liveSellingPricePerPcs.textContent = formatRupiah(data.totals.selling_price_per_pcs);
                        priceTypeBadge.textContent = priceType === 'division' ? 'Harga Divisi' : 'Harga Umum';

                        liveTotalHppBadge.textContent = 'HPP: ' + formatRupiah(data.totals.total_hpp);
                        liveTotalHpp.textContent = formatRupiah(data.totals.total_hpp);
                        liveHppPerRim.textContent = formatRupiah(data.totals.total_hpp);
                        liveHppPerPcs.textContent = formatRupiah(data.totals.hpp_per_pcs);

                        livePaperCost.textContent = formatRupiah(data.breakdown.print_cost);
                        livePaperDetail.textContent = data.specs.a3_sheets_needed + ' lbr A3+ @ ' +
                            formatRupiah(data.specs.rate_per_a3);

                        livePlateCost.textContent = formatRupiah(data.breakdown.cutting_cost);
                        livePlateDetail.textContent = 'Ongkos Potong Digital Standar (Flat)';

                        // Smart Comparison dengan Offset
                        if (data.offset_compare) {
                            smartComparisonBox.style.display = 'block';
                            smartComparisonText.innerHTML = `
                                <strong>Tips Rekomendasi CS:</strong> Di kuantitas 500 Lembar (1 Rim), harga Cetak Offset adalah <strong>${formatRupiah(data.offset_compare.total_selling_price)}</strong> (${formatRupiah(data.offset_compare.selling_price_per_pcs)}/pcs). Jika pelanggan mencetak di atas 1 rim, alihkan ke <strong>Cetak Offset</strong> untuk margin dan harga yang jauh lebih kompetitif!
                            `;
                        } else {
                            smartComparisonBox.style.display = 'none';
                        }

                        renderDigitalMatrixTable();
                    } else {
                        // Mode Cetak Mesin Offset
                        liveSellingPricePerRim.textContent = formatRupiah(data.totals.selling_price_per_rim);
                        liveSellingPricePerPcs.textContent = formatRupiah(data.totals.selling_price_per_pcs);
                        priceTypeBadge.textContent = priceType === 'division' ? 'Harga Divisi' : 'Harga Umum';

                        liveTotalHppBadge.textContent = 'HPP: ' + formatRupiah(data.totals.total_hpp);
                        liveTotalHpp.textContent = formatRupiah(data.totals.total_hpp);
                        liveHppPerRim.textContent = formatRupiah(data.totals.hpp_per_rim);
                        liveHppPerPcs.textContent = formatRupiah(data.totals.hpp_per_pcs);

                        livePaperCost.textContent = formatRupiah(data.breakdown.paper_cost);
                        livePaperDetail.textContent = data.breakdown.total_plano_needed + ' plano (' + data
                            .breakdown.plano_per_rim + ' pokok/rim + ' + data.breakdown.plano_inschiet +
                            ' inschiet)';

                        livePlateCost.textContent = formatRupiah(data.breakdown.plate_cost);
                        livePlateDetail.textContent = data.breakdown.plate_count + ' Plat CMYK @ ' +
                            formatRupiah(
                                data.breakdown.plate_price_unit);

                        livePrintCost.textContent = formatRupiah(data.breakdown.print_cost);
                        livePrintDetail.textContent = data.breakdown.machine_sheets_run.toLocaleString(
                            'id-ID') +
                            ' lbr mesin (min ' + formatRupiah(data.breakdown.min_print_cost) + ')';

                        liveCuttingCost.textContent = formatRupiah(data.breakdown.cutting_cost);
                        liveCuttingDetail.textContent = formatRupiah(data.breakdown.cut_cost_per_rim) +
                        ' / rim';

                        // Smart Comparison dengan Digital
                        if (data.digital_compare) {
                            smartComparisonBox.style.display = 'block';
                            const diff = data.digital_compare.total_selling_price - data.totals
                                .total_selling_price;
                            smartComparisonText.innerHTML = `
                                <strong>Tips Rekomendasi CS:</strong> Untuk 1 Rim (500 Lembar), Digital Print adalah <strong>${formatRupiah(data.digital_compare.total_selling_price)}</strong>. Dengan Mesin Offset <strong>${diff > 0 ? 'lebih hemat ' + formatRupiah(diff) : 'sangat optimal'}</strong>, dan semakin banyak rim dicetak harga per rim-nya semakin murah!
                            `;
                        } else {
                            smartComparisonBox.style.display = 'none';
                        }

                        renderOffsetMatrixTable(currentMatrixSide);
                    }

                    renderGlobalQuote();

                } catch (err) {
                    if (err.name === 'AbortError') {
                        return;
                    }
                    console.error('Calculation Error:', err);
                } finally {
                    const realtimeStatusBadge = document.getElementById('realtimeStatusBadge');
                    const liveCalcSpinner = document.getElementById('liveCalcSpinner');
                    if (realtimeStatusBadge) {
                        realtimeStatusBadge.innerHTML = '<i class="bi bi-lightning-charge-fill" style="color: #3b82f6;"></i> Kalkulasi Otomatis Aktif';
                    }
                    if (liveCalcSpinner) {
                        liveCalcSpinner.style.display = 'none';
                    }
                    if (btnCalculate) {
                        btnCalculate.disabled = false;
                        btnCalculate.innerHTML = '<i class="bi bi-calculator"></i> <span>Hitung Estimasi</span>';
                    }
                }
            }

            // Tab Switcher untuk Matriks Harga Offset
            matrixTabButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    matrixTabButtons.forEach(b => b.classList.remove('is-active'));
                    this.classList.add('is-active');

                    currentMatrixSide = this.getAttribute('data-side');
                    renderOffsetMatrixTable(currentMatrixSide);
                });
            });

            // Modal Preview Event Listeners
            function populateModal() {
                const lines = getQuoteLines();
                if (!lines.length) return;
                const firstData = lines[0].data;
                const totals = getGlobalQuoteTotals(lines);
                const methods = [...new Set(lines.map(item => item.method))];
                const custName = (document.getElementById('customer_name')?.value || '').trim() ||
                    (firstData.customer?.name && firstData.customer.name !== '-' ? firstData.customer.name : '') ||
                    'Pelanggan Umum';
                const custPhone = (document.getElementById('customer_phone')?.value || '').trim() ||
                    (firstData.customer?.phone && firstData.customer.phone !== '-' ? firstData.customer.phone : '') || '-';
                const leadTimeVal = (document.getElementById('lead_time')?.value || '').trim();
                const leadTimeStr = leadTimeVal ? (leadTimeVal + ' hari kerja') : (firstData.customer?.lead_time || '3 hari kerja');
                const locSelect = document.getElementById('location_id');
                const custLocation = locSelect && locSelect.selectedIndex >= 0 && locSelect.options[locSelect.selectedIndex].text
                    ? locSelect.options[locSelect.selectedIndex].text
                    : (firstData.customer?.location || '-');
                const notesVal = (document.getElementById('customer_notes')?.value ||
                    document.getElementById('notes')?.value || '').trim() || (firstData.customer?.notes || '');

                document.getElementById('modalLeadTime').textContent = leadTimeStr;
                document.getElementById('modalCustomerName').textContent = custName;
                document.getElementById('modalCustomerPhone').textContent = custPhone;
                document.getElementById('modalCustomerLocation').textContent = custLocation;

                // Update Tanggal Penawaran & Masa Berlaku
                const qDateVal = document.getElementById('quotation_date')?.value;
                const qExpVal = document.getElementById('quotation_expired')?.value;
                const elQDate = document.getElementById('modalQuoteDate');
                const elQExp = document.getElementById('modalQuoteExpired');
                const elQExpNotice = document.getElementById('modalQuoteExpiredNotice');
                const formatDmy = (dStr) => {
                    if (!dStr) return '-';
                    const parts = dStr.split('-');
                    return parts.length === 3 ? `${parts[2]}/${parts[1]}/${parts[0]}` : dStr;
                };
                if (elQDate && qDateVal) elQDate.textContent = formatDmy(qDateVal);
                if (elQExp && qExpVal) elQExp.textContent = formatDmy(qExpVal);
                if (elQExpNotice && qExpVal) elQExpNotice.textContent = formatDmy(qExpVal);

                const notesWrap = document.getElementById('modalNotesWrap');
                const notesText = document.getElementById('modalCustomerNotes');
                if (notesWrap && notesText) {
                    if (notesVal) {
                        notesWrap.style.display = 'block';
                        notesText.textContent = notesVal;
                    } else {
                        notesWrap.style.display = 'none';
                    }
                }

                document.getElementById('modalMainTitle').textContent = 'Surat Penawaran Cetak Brosur';
                document.getElementById('modalSystemSub').textContent =
                    `Printing Management System · ${lines.length} item · ${methods.length === 2 ? 'Offset + Digital A3+' : methods[0] === 'digital' ? 'Digital Print A3+' : 'Cetak Offset'}`;
                document.getElementById('modalProductName').textContent = `${lines.length} item brosur`;
                document.getElementById('modalMaterialName').textContent = [...new Set(lines.map(item => item.materialName))].join(', ');
                document.getElementById('modalPrintSide').textContent = 'Sesuai spesifikasi tiap item';
                document.getElementById('modalQty').textContent = 'Rincian kuantitas tercantum per item';
                document.getElementById('modalFootTerms').textContent =
                    '* Harga tiap item ditampilkan sebelum diskon. Diskon dan PPN dihitung satu kali pada total quotation.';

                const itemsBody = document.getElementById('modalItemsBody');
                itemsBody.replaceChildren();
                lines.forEach(line => {
                    const row = document.createElement('tr');
                    const descriptionCell = document.createElement('td');
                    descriptionCell.style.padding = '10px';
                    const title = document.createElement('strong');
                    title.textContent = line.itemName;
                    const description = document.createElement('div');
                    description.style.cssText = 'font-size: 11.5px; color: var(--t-muted);';
                    description.textContent = line.description;
                    descriptionCell.append(title, description);
                    const qtyCell = document.createElement('td');
                    qtyCell.style.cssText = 'padding: 10px; text-align: center;';
                    qtyCell.textContent = line.qtyText;
                    const priceCell = document.createElement('td');
                    priceCell.style.cssText = 'padding: 10px; text-align: right;';
                    priceCell.textContent = `${formatRupiah(line.unitPrice)} / rim`;
                    const amountCell = document.createElement('td');
                    amountCell.style.cssText = 'padding: 10px; text-align: right; font-weight: 700;';
                    amountCell.textContent = formatRupiah(line.amount);
                    row.append(descriptionCell, qtyCell, priceCell, amountCell);
                    itemsBody.appendChild(row);
                });

                const subtotalRow = document.getElementById('modalSubtotalRow');
                const subtotalAmount = document.getElementById('modalSubtotalAmount');
                const discountRow = document.getElementById('modalDiscountRow');
                const discountLabel = document.getElementById('modalDiscountLabel');
                const discountAmount = document.getElementById('modalDiscountAmount');

                subtotalRow.style.display = 'table-row';
                subtotalAmount.textContent = formatRupiah(totals.subtotal);
                discountRow.style.display = totals.discountAmount > 0 ? 'table-row' : 'none';
                discountLabel.textContent = totals.discountType === 'percentage'
                    ? `${totals.discountValue}%`
                    : 'Nominal';
                discountAmount.textContent = '- ' + formatRupiah(totals.discountAmount);

                const taxRow = document.getElementById('modalTaxRow');
                const taxAmountEl = document.getElementById('modalTaxAmount');
                taxRow.style.display = totals.isTaxEnabled ? 'table-row' : 'none';
                taxAmountEl.textContent = '+ ' + formatRupiah(totals.taxAmount);
                document.getElementById('modalGrandTotal').textContent = formatRupiah(totals.grandTotal);
            }

            function openModal() {
                populateModal();
                modal.classList.add('is-open');
                modal.style.display = 'flex';
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.style.display = 'none';
            }

            btnOpenModal.addEventListener('click', async function() {
                if (!getQuoteLines().length) {
                    await executeCalculation();
                }
                if (!getQuoteLines().length) {
                    showNotificationToast('Kalkulasi Belum Siap', 'Silakan tunggu hasil kalkulasi item sebelum membuka preview.', 'warning');
                    return;
                }
                openModal();
            });

            btnCloseModal.addEventListener('click', closeModal);
            btnCancelModal.addEventListener('click', closeModal);

            btnPrintEstimation.addEventListener('click', function() {
                window.print();
            });

            // Toast Notification & Salin Penawaran WhatsApp (Offset / Brosur)
            function showWaToastOffset(title, desc) {
                let container = document.getElementById('waToastContainerOffset');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'waToastContainerOffset';
                    container.className = 'wa-toast-container';
                    document.body.appendChild(container);
                }
                const toast = document.createElement('div');
                toast.className = 'wa-toast';
                toast.innerHTML = `
                    <div class="wa-toast-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div class="wa-toast-content">
                        <div class="wa-toast-title">${title}</div>
                        <div class="wa-toast-desc">${desc}</div>
                    </div>
                    <button type="button" class="wa-toast-close" aria-label="Tutup">&times;</button>
                `;
                container.appendChild(toast);
                requestAnimationFrame(() => toast.classList.add('is-show'));
                const closeFn = () => {
                    toast.classList.remove('is-show');
                    setTimeout(() => toast.remove(), 350);
                };
                toast.querySelector('.wa-toast-close').addEventListener('click', closeFn);
                setTimeout(closeFn, 3000);
            }

            function fallbackCopyTextOffset(text, cb) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.focus();
                ta.select();
                try {
                    document.execCommand('copy');
                    if (cb) cb();
                } catch (err) {
                    console.error('Fallback copy error:', err);
                }
                document.body.removeChild(ta);
            }

            async function copyFormattedWhatsAppOffset(e) {
                const btn = e ? e.currentTarget : null;
                if (!getQuoteLines().length) {
                    await executeCalculation();
                }
                const lines = getQuoteLines();
                if (!lines.length) {
                    showNotificationToast('Kalkulasi Belum Siap', 'Silakan tunggu hasil kalkulasi item sebelum menyalin penawaran.', 'warning');
                    return;
                }
                const totals = getGlobalQuoteTotals(lines);
                const firstData = lines[0].data;

                const custName = (document.getElementById('customer_name')?.value || '').trim() ||
                    $('#customer_id option:selected').data('name') ||
                    (firstData.customer && firstData.customer.name !== '-' ? firstData.customer.name : '') || 'Pelanggan';
                const notes = (document.getElementById('customer_notes')?.value || document.getElementById('notes')?.value || '').trim() ||
                    (firstData.customer?.notes || '');
                const leadTimeVal = (document.getElementById('lead_time')?.value || '').trim();
                const leadTimeStr = leadTimeVal ? (leadTimeVal + ' Hari Kerja') : (firstData.customer?.lead_time || '3 Hari Kerja');
                const discountLine = totals.discountAmount > 0
                    ? `*Diskon (${totals.discountType === 'percentage' ? totals.discountValue + '%' : 'Nominal'}):* -${formatRupiah(totals.discountAmount)}`
                    : '';
                const taxLine = totals.isTaxEnabled ? `*PPN 11%:* +${formatRupiah(totals.taxAmount)}` : '';
                const itemLines = lines.map((line, index) =>
                    `${index + 1}. *${line.itemName}* — ${line.description}\n   ${formatRupiah(line.amount)}`
                );

                const textLines = [
                    `*SURAT PENAWARAN HARGA (SPH) - CIPTA GRAFIKA*`,
                    `Kepada Yth: *${custName}*`,
                    `Tanggal: ${new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}`,
                    `---------------------------------------------`,
                    `*Rincian ${lines.length} Item:*`,
                    ...itemLines,
                    `*Subtotal:* ${formatRupiah(totals.subtotal)}`,
                    discountLine,
                    taxLine,
                    `*Total Keseluruhan:* *${formatRupiah(totals.grandTotal)}*`,
                    `*Estimasi Pengerjaan:* ${leadTimeStr}`,
                    notes ? `*Catatan Khusus:* ${notes}` : '',
                    `---------------------------------------------`,
                    `_Harga resmi terstandar dan berlaku selama penawaran masih aktif._`,
                    `Terima kasih telah mempercayakan kebutuhan percetakan & merchandise kepada Cipta Grafika!`
                ].filter(Boolean).join('\n');

                const onSuccess = () => {
                    if (btn) {
                        const originalHtml = btn.innerHTML;
                        btn.innerHTML = `<i class="bi bi-check-circle-fill"></i> <span>Tersalin ke Clipboard!</span>`;
                        btn.style.pointerEvents = 'none';
                        setTimeout(() => {
                            btn.innerHTML = originalHtml;
                            btn.style.pointerEvents = '';
                        }, 2200);
                    }
                    showWaToastOffset(
                        'Format Penawaran Disalin!',
                        'Format teks penawaran harga Cetak Brosur & Offset telah disalin ke clipboard dan siap dikirim ke WhatsApp.'
                    );
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(textLines).then(onSuccess).catch(() => {
                        fallbackCopyTextOffset(textLines, onSuccess);
                    });
                } else {
                    fallbackCopyTextOffset(textLines, onSuccess);
                }
            }

            document.getElementById('btnCopyWaOffset')?.addEventListener('click', copyFormattedWhatsAppOffset);
            document.getElementById('btnModalCopyWaOffset')?.addEventListener('click', copyFormattedWhatsAppOffset);

            // Debounce Timer untuk Real-time Calculation
            let calcDebounceTimer = null;

            function debounceCalculation(delay = 250) {
                clearTimeout(calcDebounceTimer);
                renderGlobalQuote();
                calcDebounceTimer = setTimeout(() => {
                    executeCalculation();
                }, delay);
            }

            // Event Listeners Input Real-time (Konsisten dengan Large Format & A3+)
            if (typeof $ !== 'undefined') {
                $('#product_id').on('change', function() {
                    updateProductBadges();
                    debounceCalculation(100);
                });

                $('#plano_material_id').on('change', function() {
                    updatePlanoBadges();
                    debounceCalculation(100);
                });

                $('#location_id').on('change', function() {
                    debounceCalculation(100);
                });

                $('#price_type').on('change', function() {
                    debounceCalculation(100);
                });

                $('#rims').on('input', function() {
                    updateQtyPieces();
                    debounceCalculation(250);
                }).on('change', function() {
                    updateQtyPieces();
                    debounceCalculation(0);
                });

                $('#digital_pieces').on('input', function() {
                    updateDigitalSheetsNotice();
                    debounceCalculation(250);
                }).on('change', function() {
                    updateDigitalSheetsNotice();
                    debounceCalculation(0);
                });

                $('input[name="print_sides"]').on('change', function() {
                    executeCalculation();
                });
            } else {
                productSelect?.addEventListener('change', function() {
                    updateProductBadges();
                    debounceCalculation(100);
                });
                planoSelect?.addEventListener('change', function() {
                    updatePlanoBadges();
                    debounceCalculation(100);
                });
                rimsInput?.addEventListener('input', function() {
                    updateQtyPieces();
                    debounceCalculation(250);
                });
                digitalPiecesInput?.addEventListener('input', function() {
                    updateDigitalSheetsNotice();
                    debounceCalculation(250);
                });
                priceTypeSelect?.addEventListener('change', function() {
                    debounceCalculation(100);
                });
                document.querySelectorAll('input[name="print_sides"]').forEach(radio => {
                    radio.addEventListener('change', function() {
                        executeCalculation();
                    });
                });
            }

            discountTypeInputs.forEach(radio => {
                radio.addEventListener('change', function() {
                    const type = this.value;

                    if (type === 'none') {
                        discountValueField.style.display = 'none';
                        discountValueInput.disabled = true;
                        discountValueInput.value = '';
                        renderGlobalQuote();
                        return;
                    }

                    discountValueField.style.display = 'block';
                    discountValueInput.disabled = false;

                    if (type === 'percentage') {
                        discountValueLabel.textContent = 'Persentase Diskon';
                        discountValueInput.placeholder = 'Contoh: 10';
                        discountSuffix.textContent = '%';
                        discountHelpText.textContent = 'Masukkan persentase diskon (1 - 100%).';
                    } else if (type === 'nominal') {
                        discountValueLabel.textContent = 'Nominal Diskon';
                        discountValueInput.placeholder = 'Contoh: 50.000';
                        discountSuffix.textContent = 'Rp';
                        discountHelpText.textContent = 'Masukkan nominal potongan diskon (Rp).';
                    }

                    discountValueInput.focus();
                    renderGlobalQuote();
                });
            });

            discountValueInput.addEventListener('input', function() {
                const selectedType = document.querySelector('input[name="discount_type"]:checked')?.value;

                if (selectedType === 'percentage') {
                    let val = this.value.replace(/[^0-9.]/g, '');
                    const parts = val.split('.');
                    if (parts.length > 2) {
                        val = parts[0] + '.' + parts.slice(1).join('');
                    }
                    if (parseFloat(val) > 100) {
                        val = '100';
                    }
                    this.value = val;
                } else if (selectedType === 'nominal') {
                    const raw = this.value.replace(/\D/g, '');
                    this.value = raw ? new Intl.NumberFormat('id-ID', {
                        maximumFractionDigits: 0
                    }).format(Number(raw)) : '';
                }

                renderGlobalQuote();
            });

            // -------------------------------------------------------------
            // CETAKIA INTEGRATION & TAX (PPN 11%) CALCULATION (DEV MODE)
            // -------------------------------------------------------------
            function calculateTaxAndTotal() {
                renderGlobalQuote();
            }

            $('#tax_enabled_check').on('change', function() {
                calculateTaxAndTotal();
            });

            // Modern Toast Notification System (Menggantikan Alert Browser)
            function showNotificationToast(title, desc, type = 'warning') {
                let container = document.getElementById('notificationToastContainer');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'notificationToastContainer';
                    container.style.cssText = 'position: fixed; top: 24px; right: 24px; z-index: 9999999; display: flex; flex-direction: column; gap: 10px; pointer-events: none;';
                    document.body.appendChild(container);
                }

                const toast = document.createElement('div');
                toast.style.cssText = 'display: flex; align-items: center; gap: 12px; min-width: 320px; max-width: 440px; padding: 14px 18px; border-radius: 12px; background: var(--bg-card); color: var(--t-base); border: 1px solid var(--border); box-shadow: 0 16px 36px rgba(0,0,0,0.35); pointer-events: auto; transform: translateX(120%); opacity: 0; transition: transform 0.35s cubic-bezier(0.16,1,0.3,1), opacity 0.3s ease;';

                let iconHtml = '<i class="bi bi-exclamation-triangle-fill" style="color: #f59e0b; font-size: 20px;"></i>';
                let borderLeftColor = '#f59e0b';
                let iconBg = 'rgba(245, 158, 11, 0.15)';

                if (type === 'error') {
                    iconHtml = '<i class="bi bi-x-circle-fill" style="color: #ef4444; font-size: 20px;"></i>';
                    borderLeftColor = '#ef4444';
                    iconBg = 'rgba(239, 68, 68, 0.15)';
                } else if (type === 'success') {
                    iconHtml = '<i class="bi bi-check-circle-fill" style="color: #10b981; font-size: 20px;"></i>';
                    borderLeftColor = '#10b981';
                    iconBg = 'rgba(16, 185, 129, 0.15)';
                }

                toast.style.borderLeft = `5px solid ${borderLeftColor}`;

                toast.innerHTML = `
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: ${iconBg}; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        ${iconHtml}
                    </div>
                    <div style="flex: 1;">
                        <div style="font-weight: 700; font-size: 13.5px; color: var(--t-base); margin-bottom: 2px;">${title}</div>
                        <div style="font-size: 12px; color: var(--t-muted); line-height: 1.4;">${desc}</div>
                    </div>
                    <button type="button" style="background: none; border: none; color: var(--t-muted); cursor: pointer; padding: 4px; font-size: 14px;" onclick="this.parentElement.remove()">
                        <i class="bi bi-x-lg"></i>
                    </button>
                `;

                container.appendChild(toast);
                requestAnimationFrame(() => {
                    toast.style.transform = 'translateX(0)';
                    toast.style.opacity = '1';
                });

                setTimeout(() => {
                    toast.style.transform = 'translateX(120%)';
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 350);
                }, 3500);
            }

            // Variable penampung payload saat membuka modal konfirmasi
            let pendingCetakiaPayload = null;

            // Buka Modal Konfirmasi Kirim Penawaran
            $('#btnSendToCetakia').on('click', async function(e) {
                e.preventDefault();

                if (!getQuoteLines().length) {
                    await executeCalculation();
                }

                const lines = getQuoteLines();
                if (!lines.length) {
                    showNotificationToast('Perhitungan Belum Siap', 'Silakan lengkapi formulir estimasi terlebih dahulu hingga hasil hitungan muncul.', 'warning');
                    return;
                }

                const customerId = $('#customer_id').val();
                if (!customerId) {
                    showNotificationToast('Pilih Pelanggan', 'Silakan pilih Nama Pelanggan (Cetakia) terlebih dahulu.', 'warning');
                    $('#customer_id').select2('open');
                    return;
                }

                const userId = $('#cetakia_user_id').val();
                if (!userId) {
                    showNotificationToast('Pilih Sales PIC', 'Silakan pilih Sales / PIC Penanggung Jawab terlebih dahulu.', 'warning');
                    $('#cetakia_user_id').select2('open');
                    return;
                }

                const billTo = ($('#bill_to').val() || '').trim();
                const shipTo = ($('#ship_to').val() || '').trim();
                if (!billTo || !shipTo) {
                    showNotificationToast('Alamat Belum Lengkap', 'Silakan lengkapi Alamat Penagihan (Bill To) dan Alamat Pengiriman (Ship To).', 'warning');
                    return;
                }

                const totals = getGlobalQuoteTotals(lines);
                const subtotal = lines.reduce((sum, line) => sum + line.amount, 0);

                const custName = $('#customer_id option:selected').data('name') || $('#customer_id option:selected').text().trim() || 'Pelanggan Terpilih';
                const salesName = $('#cetakia_user_id option:selected').text().trim() || '-';
                const termsText = $('#cetakia_terms option:selected').text().trim() || 'Cash / Tunai';
                const totalHpp = lines.reduce((sum, line) => sum + line.totalHpp, 0);
                const methods = [...new Set(lines.map(line => line.method))];
                const payloadItems = lines.map(line => ({
                    type: 'product',
                    item: line.materialName || line.itemName,
                    material_name: line.materialName,
                    description: line.description.replace(/[·,]/g, '_'),
                    qty: line.quantity,
                    price: line.quantity > 0 ? Math.round((line.amount / line.quantity) * 100) / 100 : line.amount,
                    unit_id: line.unitCode === 'rim' ? '019b8a5f-2942-7383-be6b-a7984193d8ab' : null,
                    unit_name: line.unitName || 'Rim',
                    unit_code: line.unitCode || 'rim',
                    amount: line.amount,
                    hpp_per_unit: line.quantity > 0 ? line.totalHpp / line.quantity : line.totalHpp,
                    total_hpp: line.totalHpp,
                    profit: line.amount - line.totalHpp,
                    technical_details: {
                        production_method: line.method,
                        product_name: line.productName,
                        product_size: line.productSize,
                        quantity_details: line.qtyText
                    }
                }));
                const totalProfit = subtotal - totalHpp;

                // Isi data ringkasan ke modal konfirmasi
                $('#confirmCustomerName').text(custName);
                $('#confirmSalesName').text(salesName);
                $('#confirmItemDesc').text(`${lines.length} item · ${methods.length === 2 ? 'Offset + Digital A3+' : methods[0] === 'digital' ? 'Digital A3+' : 'Offset'}`);
                $('#confirmTermsText').text(termsText);
                $('#confirmTaxText').text(totals.isTaxEnabled ? 'PPN 11% (+ ' + formatRupiah(totals.taxAmount) + ')' : 'Non-PPN (0%)');
                $('#confirmGrandTotal').text(formatRupiah(totals.grandTotal));

                // Simpan payload untuk dieksekusi dari modal konfirmasi
                pendingCetakiaPayload = {
                    customer_id: customerId,
                    user_id: userId,
                    quotation_date: $('#quotation_date').val() || new Date().toISOString().split('T')[0],
                    quotation_expired: $('#quotation_expired').val() || new Date().toISOString().split('T')[0],
                    bill_to: billTo,
                    ship_to: shipTo,
                    notes: ($('#customer_notes').val() || '').trim(),
                    terms: parseInt($('#cetakia_terms').val()) || 0,
                    sub_total: subtotal,
                    discount_enabled: totals.discountAmount > 0,
                    discount_type: totals.discountType === 'percentage' ? 'percent' : 'nominal',
                    discount: totals.discountValue,
                    discount_amount: totals.discountAmount,
                    tax_enabled: totals.isTaxEnabled,
                    tax: totals.isTaxEnabled ? 11 : 0,
                    tax_amount: totals.taxAmount,
                    pph_enabled: false,
                    pph: 0,
                    pph_amount: 0,
                    grand_total: totals.grandTotal,
                    location_id: locationSelect.value || null,
                    price_type: priceTypeSelect.value,
                    estimation_type: 'brochure',
                    total_hpp: totalHpp,
                    total_profit: totalProfit,
                    margin_percent: subtotal > 0 ? (totalProfit / subtotal) * 100 : 0,
                    markup_percent: totalHpp > 0 ? (totalProfit / totalHpp) * 100 : 0,
                    items: payloadItems,
                    _display: {
                        customerName: custName,
                        salesName: salesName,
                        grandTotal: totals.grandTotal
                    }
                };

                $('#modalCetakiaConfirm').addClass('is-open');
            });

            // Tombol Tutup / Batal di Modal Konfirmasi
            $('#btnCloseConfirmModal, #btnCancelConfirmModal').on('click', function() {
                $('#modalCetakiaConfirm').removeClass('is-open');
            });

            // Eksekusi Kirim dari Modal Konfirmasi
            $('#btnExecuteSendToCetakia').on('click', function() {
                if (!pendingCetakiaPayload) return;

                const btn = $(this);
                const originalHtml = btn.html();
                btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Mengirim...');

                const disp = pendingCetakiaPayload._display || {};
                const payloadData = Object.assign({}, pendingCetakiaPayload);
                delete payloadData._display;

                $.ajax({
                    url: '{{ route("admin_cetakia_quotation_store") }}',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(payloadData),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        btn.prop('disabled', false).html(originalHtml);
                        $('#modalCetakiaConfirm').removeClass('is-open');

                        if (res.success && res.data) {
                            const qCode = (res.data.quotation && res.data.quotation.quotation_code) ? res.data.quotation.quotation_code : (res.data.quotation_code || res.data.code || '-');
                            $('#cetakiaSuccessCode').text(qCode);
                            $('#cetakiaSuccessCustomer').text(disp.customerName || '-');
                            $('#cetakiaSuccessSales').text(disp.salesName || '-');
                            $('#cetakiaSuccessGrandTotal').text(formatRupiah(disp.grandTotal || 0));
                            $('#modalCetakiaSuccess').addClass('is-open');
                            showNotificationToast('Quotation Berhasil!', 'Penawaran ' + qCode + ' telah resmi tercatat di Cetakia (Dev Mode).', 'success');
                        } else {
                            showNotificationToast('Pemberitahuan Cetakia', res.message || 'Gagal membuat penawaran di Cetakia.', 'error');
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html(originalHtml);
                        $('#modalCetakiaConfirm').removeClass('is-open');
                        let errMsg = 'Terjadi kesalahan sistem saat menghubungi server.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errMsg = xhr.responseJSON.message;
                        }
                        showNotificationToast('Gagal Terkirim', errMsg, 'error');
                    }
                });
            });

            // Modal Cetakia Success Handlers
            $('#btnCloseCetakiaModal').on('click', function() {
                $('#modalCetakiaSuccess').removeClass('is-open');
            });
            $('#btnCopyCetakiaCode').on('click', function() {
                const code = $('#cetakiaSuccessCode').text().trim();
                if (code && code !== '-') {
                    navigator.clipboard.writeText(code).then(function() {
                        showNotificationToast('Nomor Disalin!', 'Kode penawaran ' + code + ' telah disalin ke clipboard.', 'success');
                    });
                }
            });

            form.addEventListener('reset', function() {
                setTimeout(() => {
                    offsetQuoteItems = [];
                    lastCalculatedData = null;
                    lastCalculatedSignature = null;
                    if (typeof $ !== 'undefined') {
                        if ($('#customer_id').length) $('#customer_id').val('').trigger('change.select2');
                        if ($('#cetakia_user_id').length) $('#cetakia_user_id').val($('#cetakia_user_id option:first').val()).trigger('change.select2');
                        if ($('#cetakia_terms').length) $('#cetakia_terms').val('0').trigger('change.select2');
                    }
                    $('#tax_enabled_check').prop('checked', false);
                    $('#liveTaxDetailsRow').hide();
                    const cNameInput = document.getElementById('customer_name');
                    if (cNameInput) cNameInput.value = '';
                    const bTo = document.getElementById('bill_to');
                    const sTo = document.getElementById('ship_to');
                    if (bTo) bTo.value = '';
                    if (sTo) sTo.value = '';
                    const cNotes = document.getElementById('customer_notes');
                    if (cNotes) cNotes.value = '';
                    const today = new Date().toISOString().split('T')[0];
                    const next30 = new Date();
                    next30.setDate(next30.getDate() + 30);
                    const next30Str = `${next30.getFullYear()}-${String(next30.getMonth() + 1).padStart(2, '0')}-${String(next30.getDate()).padStart(2, '0')}`;
                    $('#quotation_date').val(today);
                    $('#quotation_expired').val(next30Str);
                    $('.btn-expire-preset-offset').removeClass('active');
                    $('.btn-expire-preset-offset[data-days="30"]').addClass('active');
                    if (discountValueField) discountValueField.style.display = 'none';
                    if (discountValueInput) {
                        discountValueInput.disabled = true;
                        discountValueInput.value = '';
                    }
                    if (liveDiscountWrap) liveDiscountWrap.style.display = 'none';
                    updateProductBadges();
                    updatePlanoBadges();
                    updateExcelEquivBadge();
                    updateQtyPieces();
                    renderGlobalQuote();
                    executeCalculation();
                }, 50);
            });

            if (btnCalculate) {
                btnCalculate.addEventListener('click', function(e) {
                    e.preventDefault();
                    executeCalculation();
                });
            }

            // Inisialisasi awal saat halaman dimuat
            updateProductBadges();
            updatePlanoBadges();
            updateExcelEquivBadge();
            updateQtyPieces();
            executeCalculation();

        });

        $(document).on('wheel', 'input[type="number"]', function() {
            this.blur();
        });
    </script>

    {{-- Styling Khusus Cetak Brosur (Dukungan Light & Dark Mode Penuh & Responsive) --}}
    <style>
        /* Responsive Grid System */
        .offset-estimator-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            width: 100%;
        }

        .offset-form-col {
            min-width: 0;
            width: 100%;
        }

        .offset-summary-col {
            min-width: 0;
            width: 100%;
        }

        /* Modular Form Cards - Modern Clean UX */
        .form-module-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .form-module-card:hover {
            border-color: rgba(37, 99, 235, 0.3);
        }

        .form-module-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
        }

        .form-module-head-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-module-step-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(37, 99, 235, 0.08) 100%);
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(37, 99, 235, 0.25);
            flex-shrink: 0;
        }

        .form-module-title {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--t-base);
            margin: 0;
            line-height: 1.3;
        }

        .form-module-subtitle {
            font-size: 12px;
            color: var(--t-muted);
            margin: 2px 0 0;
            line-height: 1.4;
        }

        .form-module-card-body {
            padding: 20px;
        }

        /* Dedicated Address Sync Panel for Cetakia Quotation */
        .address-sync-panel {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            margin-top: 14px;
            margin-bottom: 16px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .address-sync-panel:focus-within {
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.06);
        }

        .address-sync-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .address-sync-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--t-base);
        }

        .badge-req-cetakia {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            background: rgba(37, 99, 235, 0.12);
            color: var(--primary);
            border: 1px solid rgba(37, 99, 235, 0.25);
            letter-spacing: 0.2px;
        }

        .address-textarea {
            min-height: 56px;
            line-height: 1.4;
            font-size: 13px;
        }

        /* Divider inside card */
        .form-module-divider {
            height: 1px;
            background: var(--border);
            margin: 20px 0;
        }

        /* Quotation & Date Picker Theming (Dark & Light) */
        :root[data-theme="dark"] input[type="date"],
        [data-theme="dark"] input[type="date"] {
            color-scheme: dark !important;
        }
        :root[data-theme="light"] input[type="date"],
        [data-theme="light"] input[type="date"] {
            color-scheme: light !important;
        }
        input[type="date"].input {
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
        }
        :root[data-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator,
        [data-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            opacity: 0.85;
            cursor: pointer;
            border-radius: 4px;
            padding: 4px;
            transition: all 0.15s ease;
        }
        :root[data-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator:hover,
        [data-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator:hover {
            filter: invert(1);
            opacity: 1;
            background: rgba(255, 255, 255, 0.15);
        }
        :root[data-theme="light"] input[type="date"]::-webkit-calendar-picker-indicator,
        [data-theme="light"] input[type="date"]::-webkit-calendar-picker-indicator {
            filter: none;
            opacity: 0.7;
            cursor: pointer;
            border-radius: 4px;
            padding: 4px;
            transition: all 0.15s ease;
        }
        :root[data-theme="light"] input[type="date"]::-webkit-calendar-picker-indicator:hover,
        [data-theme="light"] input[type="date"]::-webkit-calendar-picker-indicator:hover {
            filter: none;
            opacity: 1;
            background: rgba(0, 0, 0, 0.08);
        }
        .quote-preset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-muted);
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            line-height: 1.4;
            user-select: none;
        }
        .quote-preset-btn:hover {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: var(--primary);
        }
        .quote-preset-btn.active,
        .quote-preset-btn.is-active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 1px 3px var(--primary-ring);
        }
        .btn-copy-address {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 500;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-muted);
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            line-height: 1.4;
            user-select: none;
        }
        .btn-copy-address:hover {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: var(--primary);
        }

        /* Real-time Spinner Animation */
        .spin {
            display: inline-block;
            animation: offsetSpin 1s linear infinite;
        }
        @keyframes offsetSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Modern PPN 11% Toggle Switch Styling */
        .ppn-toggle-switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 22px;
            margin: 0;
            cursor: pointer;
            flex-shrink: 0;
        }
        .ppn-toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
            position: absolute;
            pointer-events: none;
        }
        .ppn-toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #334155;
            border: 1px solid rgba(255, 255, 255, 0.22);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 999px;
        }
        .ppn-toggle-slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 2px;
            bottom: 2px;
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 50%;
        }
        .ppn-toggle-switch input:checked + .ppn-toggle-slider {
            background-color: #2563eb;
            border-color: #2563eb;
        }
        .ppn-toggle-switch input:checked + .ppn-toggle-slider:before {
            transform: translateX(18px);
        }
        .ppn-toggle-switch input:focus-visible + .ppn-toggle-slider {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.35);
        }

        .offset-matrix-col {
            grid-column: 1 / -1;
            min-width: 0;
            width: 100%;
        }

        @media (min-width: 1024px) {
            .offset-estimator-grid {
                grid-template-columns: 1.25fr 1fr;
                gap: 24px;
                align-items: start;
            }

            .offset-sticky-card {
                position: sticky;
                top: 20px;
            }
        }

        .offset-active-item,
        .offset-quote-items,
        .offset-global-controls {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--bg-card);
            padding: 14px;
            margin-bottom: 14px;
        }

        .offset-active-item__head,
        .offset-quote-items__head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .offset-active-item__head > div,
        .offset-quote-items__head > div {
            display: flex;
            flex-direction: column;
            min-width: 0;
            gap: 3px;
        }

        .offset-active-item__head strong,
        .offset-quote-items__head strong {
            color: var(--t-base);
            font-size: 13px;
        }

        .offset-active-item__head small,
        .offset-quote-items__head small,
        .offset-active-item .field-help {
            color: var(--t-muted);
            font-size: 11.5px;
            line-height: 1.45;
        }

        .offset-active-item__prices {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px 20px;
            margin: 12px 0;
            padding: 10px 0;
            border-top: 1px dashed var(--border);
            border-bottom: 1px dashed var(--border);
        }

        .offset-active-item__prices > div {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .offset-active-item__prices > strong {
            margin-left: auto;
            color: var(--t-base);
            font-size: 15px;
        }

        .offset-quote-items__head {
            align-items: center;
            margin-bottom: 10px;
        }

        .offset-quote-items__list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .offset-quote-item {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto auto;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--bg-muted);
        }

        .offset-quote-item__details {
            display: flex;
            flex-direction: column;
            min-width: 0;
            gap: 3px;
        }

        .offset-quote-item__details strong,
        .offset-quote-item__amount {
            color: var(--t-base);
            font-size: 12.5px;
        }

        .offset-quote-item__details small {
            color: var(--t-muted);
            font-size: 11px;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .offset-quote-item__actions {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .offset-quote-empty {
            padding: 12px;
            color: var(--t-muted);
            font-size: 12px;
            text-align: center;
            border: 1px dashed var(--border);
            border-radius: 8px;
        }

        .offset-summary-col .discount-options {
            grid-template-columns: 1fr;
            gap: 7px;
        }

        .offset-summary-col .discount-option__content {
            min-height: 48px;
            padding: 8px 10px;
        }

        .offset-summary-col .discount-option__icon {
            width: 30px;
            height: 30px;
        }

        .offset-global-controls .field-label {
            margin-bottom: 8px;
        }

        .offset-discount-suffix {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
        }

        .offset-discount-summary {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin: 12px 0;
            padding: 10px 12px;
            border: 1px dashed rgba(239, 68, 68, 0.35);
            border-radius: 8px;
            background: rgba(239, 68, 68, 0.08);
            font-size: 12px;
        }

        .offset-discount-summary > div,
        .offset-tax-details > div {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .offset-discount-summary span {
            color: var(--t-muted);
        }

        .offset-discount-summary strong {
            color: var(--t-base);
            text-align: right;
        }

        .offset-discount-summary__amount strong,
        .offset-discount-summary__amount span {
            color: #ef4444;
            font-weight: 700;
        }

        .offset-tax-toggle {
            margin-top: 12px;
            padding: 10px 12px;
            border: 1px solid rgba(59, 130, 246, 0.25);
            border-radius: 9px;
            background: rgba(59, 130, 246, 0.08);
        }

        .offset-tax-toggle__label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            width: 100%;
            margin: 0;
            color: var(--t-base);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .offset-tax-toggle__label > span:first-child {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .offset-tax-toggle__label i {
            color: #60a5fa;
        }

        .offset-tax-details {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-top: 9px;
            padding-top: 8px;
            border-top: 1px dashed rgba(59, 130, 246, 0.25);
            color: var(--t-muted);
            font-size: 11.5px;
        }

        #liveTaxPpnRow strong,
        #liveTaxPpnRow span {
            color: #60a5fa;
            font-weight: 700;
        }

        .offset-grand-total-box {
            border-color: rgba(37, 99, 235, 0.3);
            background: var(--primary-soft);
            margin-top: 14px;
            padding: 16px;
        }

        .offset-grand-total-box .selling-price-box-val {
            margin: 6px 0;
            color: var(--primary);
            overflow-wrap: anywhere;
        }

        .offset-grand-total-sub {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 7px;
            color: var(--t-muted);
            font-size: 11px;
        }

        .offset-grand-total-sub .rounding-pill {
            color: var(--t-muted);
        }

        .offset-layout-modal {
            width: min(920px, calc(100vw - 28px));
            max-height: 92vh;
        }

        .offset-layout-modal__body {
            padding: 18px 22px 22px;
            overflow-y: auto;
        }

        .offset-layout-meta {
            margin-bottom: 14px;
            color: var(--t-base);
            font-size: 13px;
            font-weight: 600;
        }

        .offset-layout-diagrams {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .offset-layout-diagram-card {
            min-width: 0;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--bg-muted);
        }

        .offset-layout-diagram-card > div {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .offset-layout-diagram-card strong {
            color: var(--t-base);
            font-size: 13px;
        }

        .offset-layout-diagram-card small {
            color: var(--t-muted);
            font-size: 11px;
        }

        .offset-layout-diagram-card svg {
            display: block;
            width: 100%;
            max-height: 290px;
            margin-top: 8px;
        }

        .layout-sheet {
            fill: var(--bg-card);
            stroke: var(--border);
            stroke-width: 2;
        }

        .layout-piece {
            fill: rgba(37, 99, 235, 0.22);
            stroke: var(--primary);
            stroke-width: 1.5;
        }

        .layout-sheet-label {
            fill: var(--t-muted);
            font-size: 11px;
            font-family: inherit;
        }

        .offset-layout-disclaimer {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 14px;
            padding: 10px 12px;
            border-radius: 9px;
            background: rgba(245, 158, 11, 0.1);
            color: var(--t-muted);
            font-size: 11.5px;
            line-height: 1.5;
        }

        .offset-layout-disclaimer i {
            color: #f59e0b;
        }

        @media (max-width: 640px) {
            .offset-quote-item {
                grid-template-columns: minmax(0, 1fr) auto;
            }

            .offset-quote-item__amount {
                grid-column: 1;
            }

            .offset-quote-item__actions {
                grid-column: 2;
                grid-row: 1 / span 2;
            }

            .offset-active-item__prices > strong {
                width: 100%;
                margin-left: 0;
            }

            .offset-layout-diagrams {
                grid-template-columns: 1fr;
            }

            .offset-layout-modal__body {
                padding: 14px;
            }
        }

        /* Discount Options Styling & Theme Alignment */
        .discount-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        @media (max-width: 991px) {
            .discount-options {
                grid-template-columns: 1fr;
            }
        }

        .discount-option {
            position: relative;
            display: block;
            margin: 0;
            cursor: pointer;
        }

        .discount-option>input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .discount-option__content {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 64px;
            padding: 12px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            background: var(--bg-card);
            color: var(--t-base);
            transition: all 0.2s ease;
        }

        .discount-option:hover .discount-option__content {
            border-color: var(--primary) !important;
            background: var(--bg-hover) !important;
        }

        .discount-option>input:checked+.discount-option__content {
            border-color: var(--primary) !important;
            background: var(--primary-soft) !important;
            color: var(--primary) !important;
            box-shadow: 0 0 0 1px var(--primary);
        }

        .discount-option__icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: var(--bg-muted);
            color: var(--t-base);
            font-size: 16px;
            transition: all 0.2s ease;
        }

        .discount-option>input:checked+.discount-option__content .discount-option__icon {
            background: var(--primary) !important;
            color: #fff !important;
        }

        .discount-option__text {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .discount-option__text strong {
            font-size: 13px;
            font-weight: 700;
            color: inherit;
        }

        .discount-option__text small {
            font-size: 11px;
            line-height: 1.3;
            color: var(--t-muted);
        }

        .discount-option>input:checked+.discount-option__content .discount-option__text small {
            color: var(--primary);
            opacity: 0.85;
        }

        /* Radio Cards Responsive Wrap */
        .radio-cards-wrap {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 480px) {
            .radio-cards-wrap {
                flex-direction: column;
            }

            .radio-card {
                width: 100%;
            }
        }

        /* Matrix Table Wrapper */
        .matrix-table-wrap {
            padding: 16px 20px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Modal Printable Info Grid */
        .printable-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 18px;
            font-size: 12.5px;
        }

        @media (max-width: 640px) {
            .printable-info-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }

        /* Method Selector Cards */
        .method-card {
            border: 2px solid var(--border);
            border-radius: 10px;
            padding: 12px 16px;
            cursor: pointer;
            background: var(--bg-card);
            transition: all 0.2s ease;
            display: block;
        }

        .method-card:hover {
            border-color: var(--primary) !important;
            background: var(--bg-hover) !important;
        }

        .method-card.active {
            border-color: var(--primary) !important;
            background: var(--primary-soft) !important;
            box-shadow: 0 0 0 1px var(--primary);
        }

        /* Quick Package Buttons */
        .pkg-quick-btn {
            padding: 6px 14px;
            font-size: 12.5px;
            font-weight: 600;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--bg-muted);
            color: var(--t-base);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pkg-quick-btn:hover,
        .pkg-quick-btn.active {
            background: var(--primary) !important;
            color: #fff !important;
            border-color: var(--primary) !important;
        }

        .btn-select-pkg {
            padding: 5px 12px;
            font-size: 11.5px;
            border: 1px solid var(--primary);
            border-radius: 5px;
            background: var(--primary-soft);
            color: var(--primary);
            cursor: pointer;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .btn-select-pkg:hover {
            background: var(--primary);
            color: #fff;
        }

        /* Back Header Button */
        .btn-back-header {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--t-base);
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.15s ease;
            box-shadow: var(--shadow-sm);
        }

        .btn-back-header:hover {
            color: var(--primary);
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        /* Snippet Badges */
        .badge-spec {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            border: 1px solid var(--border);
        }

        .badge-spec-primary {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .badge-spec-success {
            background: var(--success-soft);
            color: var(--success);
        }

        .badge-spec-warning {
            background: var(--warning-soft);
            color: var(--warning);
        }

        .badge-spec-purple {
            background: var(--purple-soft);
            color: var(--purple);
        }

        /* Radio Card */
        .radio-card {
            flex: 1;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--bg-card);
            transition: all 0.2s ease;
        }

        .radio-card:hover {
            border-color: var(--primary) !important;
            background: var(--bg-hover) !important;
        }

        .radio-card:has(input:checked) {
            border-color: var(--primary) !important;
            background: var(--primary-soft) !important;
        }

        .radio-card-title {
            font-weight: 600;
            font-size: 13.5px;
            color: var(--t-base);
        }

        .radio-card-sub {
            color: var(--t-muted);
            font-size: 11.5px;
        }

        /* Form Action Bar */
        .form-action-bar {
            padding: 16px 20px;
            background: var(--bg-muted);
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 0 0 13px 13px;
        }

        .btn-secondary-custom {
            background: var(--bg-card);
            color: var(--t-base);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-secondary-custom:hover {
            background: var(--bg-hover);
            color: var(--t-base);
            border-color: var(--primary);
        }

        /* Selling Price Box */
        .selling-price-box {
            background: var(--bg-muted);
            border: 1.5px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            text-align: center;
            margin-bottom: 20px;
        }

        .selling-price-box-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            color: var(--t-muted);
            letter-spacing: 0.5px;
        }

        .selling-price-box-val {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            margin: 6px 0;
        }

        .selling-price-box-sub {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed var(--border);
        }

        .sub-label {
            font-size: 11.5px;
            color: var(--t-muted);
        }

        .sub-val {
            font-size: 13.5px;
            color: var(--t-base);
            display: block;
        }

        .sub-divider {
            border-left: 1px solid var(--border);
            padding-left: 16px;
        }

        .rounding-pill {
            font-size: 11px;
            color: var(--success);
            background: var(--success-soft);
            padding: 3px 10px;
            border-radius: 4px;
            border: 1px solid var(--border);
            display: inline-block;
        }

        /* Breakdown Rows */
        .breakdown-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 12px;
            background: var(--bg-muted);
            border-radius: 6px;
            border: 1px solid var(--border);
            transition: background 0.15s ease;
        }

        .breakdown-row:hover {
            background: var(--bg-hover);
        }

        .breakdown-row-title {
            font-weight: 600;
            color: var(--t-base);
        }

        .breakdown-row-sub {
            color: var(--t-muted);
            font-size: 11.5px;
        }

        .breakdown-row-cost {
            color: var(--t-base);
            font-weight: 700;
        }

        /* Total HPP Bar */
        .total-hpp-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
            background: var(--primary-soft);
            border-radius: 6px;
            border: 1.5px solid var(--primary-ring);
            margin-top: 4px;
        }

        .total-hpp-bar-title {
            color: var(--primary);
            font-weight: 700;
        }

        .total-hpp-bar-sub {
            font-size: 11px;
            color: var(--t-muted);
        }

        .total-hpp-bar-val {
            font-size: 14.5px;
            color: var(--primary);
            font-weight: 800;
        }

        /* Preview Estimation Button */
        .btn-preview-estimation {
            width: 100%;
            border: 1.5px solid var(--border);
            background: var(--bg-card);
            color: var(--t-base);
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-preview-estimation:hover {
            background: var(--bg-hover);
            border-color: var(--primary);
            color: var(--primary);
        }

        /* WhatsApp Copy Action Button & Toast */
        .btn-action-wa {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 16px;
            border-radius: 8px;
            background: var(--bg-card);
            color: var(--t-base);
            font-weight: 600;
            font-size: 13px;
            border: 1.5px solid var(--border);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-action-wa i {
            color: #22c55e;
            font-size: 15px;
            transition: transform 0.2s ease;
        }

        .btn-action-wa:hover {
            background: var(--bg-hover);
            border-color: #22c55e;
            color: #22c55e;
        }

        .btn-action-wa:hover i {
            transform: scale(1.15);
        }

        .wa-toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 1000000;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .wa-toast {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 320px;
            max-width: 440px;
            padding: 14px 18px;
            border-radius: 12px;
            background: var(--bg-card);
            color: var(--t-base);
            border: 1px solid var(--border);
            border-left: 4.5px solid #22c55e;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.3);
            pointer-events: auto;
            transform: translateX(120%);
            opacity: 0;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
        }

        .wa-toast.is-show {
            transform: translateX(0);
            opacity: 1;
        }

        .wa-toast-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .wa-toast-content {
            flex: 1;
        }

        .wa-toast-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--t-base);
            margin: 0 0 3px;
        }

        .wa-toast-desc {
            font-size: 12px;
            color: var(--t-muted);
            margin: 0;
            line-height: 1.45;
        }

        .wa-toast-close {
            background: transparent;
            border: none;
            color: var(--t-muted);
            font-size: 18px;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: all 0.15s;
        }

        .wa-toast-close:hover {
            color: var(--t-base);
            background: var(--bg-hover);
        }

        /* Matrix Tab Container */
        .matrix-tab-container {
            display: flex;
            gap: 6px;
            background: var(--bg-muted);
            padding: 4px;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .matrix-tab-btn {
            padding: 6px 14px;
            font-size: 12.5px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background: transparent;
            color: var(--t-muted);
            transition: all 0.15s ease;
        }

        .matrix-tab-btn.is-active {
            background: var(--bg-card);
            color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        
        /* Matrix Search Filter */
        .matrix-search-box {
            position: relative;
            display: inline-flex;
            align-items: center;
            min-width: 200px;
            max-width: 280px;
        }

        .matrix-search-box i.bi-search {
            position: absolute;
            left: 11px;
            color: var(--t-muted);
            font-size: 13px;
            pointer-events: none;
        }

        .matrix-search-input {
            width: 100%;
            height: 36px;
            padding: 6px 30px 6px 32px;
            font-size: 12.5px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--bg-card);
            color: var(--t-base);
            outline: none;
            transition: all 0.15s ease;
        }

        .matrix-search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }

        .matrix-search-clear {
            position: absolute;
            right: 8px;
            background: none;
            border: none;
            color: var(--t-muted);
            font-size: 16px;
            cursor: pointer;
            padding: 2px 6px;
            line-height: 1;
            display: none;
        }

        .matrix-search-clear:hover {
            color: var(--t-base);
        }

        /* Matrix Table */
        .matrix-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .matrix-table thead tr {
            background: var(--bg-muted);
            border-bottom: 2px solid var(--border);
            text-align: left;
        }

        .matrix-table th {
            padding: 12px 14px;
            font-weight: 700;
            color: var(--t-base);
        }

        .matrix-table th.col-highlight {
            color: var(--primary);
            background: var(--primary-soft);
        }

        .matrix-table td {
            padding: 10px 14px;
            color: var(--t-base);
            border-bottom: 1px solid var(--border);
        }

        .matrix-table td.col-highlight {
            font-weight: 700;
            color: var(--primary);
            background: var(--primary-soft);
        }

        .matrix-table tr.is-selected {
            background: var(--primary-soft) !important;
        }

        .badge-selected {
            font-size: 10px;
            background: var(--primary);
            color: #fff;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 6px;
        }

        .btn-select-qty {
            padding: 4px 10px;
            font-size: 11.5px;
            border: 1px solid var(--border);
            border-radius: 5px;
            background: var(--bg-card);
            color: var(--t-base);
            cursor: pointer;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .btn-select-qty:hover {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        /* Modal Custom Styles */
        #modalOffsetPreview.modal-overlay {
            position: fixed !important;
            inset: 0 !important;
            display: none;
            align-items: center !important;
            justify-content: center !important;
            background: rgba(11, 17, 32, 0.75) !important;
            backdrop-filter: blur(4px) !important;
            z-index: 99999 !important;
            padding: 20px !important;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease !important;
        }

        #modalOffsetPreview.modal-overlay.is-open {
            display: flex !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        .modal-content-custom {
            background: var(--bg-card);
            color: var(--t-base);
            border: 1px solid var(--border);
            border-radius: 12px;
            max-width: 750px;
            width: 100%;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
        }

        .modal-head-custom {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title-custom {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--t-base);
        }

        .modal-close-btn {
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 20px;
            color: var(--t-muted);
            transition: color 0.15s ease;
        }

        .modal-close-btn:hover {
            color: var(--t-base);
        }

        .printable-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid var(--border);
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .printable-company-name {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--t-base);
        }

        .printable-info-box {
            background: var(--bg-muted);
            padding: 12px;
            border-radius: 6px;
            border: 1px solid var(--border);
            color: var(--t-base);
        }

        .printable-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .printable-table thead tr {
            background: var(--bg-muted);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            color: var(--t-base);
        }

        .printable-table tbody tr {
            border-bottom: 1px solid var(--border);
            color: var(--t-base);
        }

        .printable-table tfoot tr {
            border-top: 2px solid var(--border);
            font-size: 14px;
            color: var(--t-base);
        }

        .modal-foot-custom {
            padding: 14px 20px;
            background: var(--bg-muted);
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-radius: 0 0 12px 12px;
        }

        /* Mobile & Tablet Responsive Enhancements */
        @media (max-width: 768px) {
            .form-module-card {
                margin-bottom: 16px;
                border-radius: 10px;
            }
            .form-module-card-head {
                padding: 12px 14px;
            }
            .form-module-card-body {
                padding: 14px;
            }
            .form-module-title {
                font-size: 13.5px;
            }
            .form-module-subtitle {
                font-size: 11.5px;
            }
            .address-sync-panel {
                padding: 12px;
                margin-bottom: 16px;
            }
            .address-sync-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
            .address-sync-header .btn-copy-address {
                align-self: flex-start;
            }
        }

        @media (max-width: 576px) {
            .form-action-bar {
                flex-direction: column-reverse;
                align-items: stretch;
                gap: 12px;
            }

            .form-action-bar>* {
                width: 100%;
                justify-content: center;
            }

            .form-action-bar div {
                flex-direction: column;
                width: 100%;
            }

            .form-action-bar button,
            .form-action-bar a {
                width: 100%;
                justify-content: center;
            }

            .selling-price-box-sub {
                flex-direction: column;
                gap: 8px;
            }

            .sub-divider {
                border-left: none !important;
                border-top: 1px dashed var(--border);
                padding-left: 0 !important;
                padding-top: 8px;
                width: 100%;
            }

            .selling-price-box-val {
                font-size: 1.65rem;
            }

            .modal-content-custom {
                max-height: 96vh;
                border-radius: 8px;
            }

            #printableEstimationArea {
                padding: 14px !important;
            }

            .printable-header {
                flex-direction: column;
                gap: 8px;
            }

            .printable-table th,
            .printable-table td {
                padding: 6px 8px !important;
                font-size: 12px;
            }

            .modal-foot-custom {
                flex-direction: column;
            }

            .modal-foot-custom button {
                width: 100%;
                justify-content: center;
            }
        }

        /* Media Print Rules */
        @media print {
            body {
                background: #fff !important;
                color: #000 !important;
            }

            .shell,
            .hero,
            nav,
            header,
            footer,
            aside {
                display: none !important;
            }

            #modalOffsetPreview.modal-overlay {
                display: block !important;
                position: static !important;
                background: transparent !important;
                padding: 0 !important;
                opacity: 1 !important;
                visibility: visible !important;
                backdrop-filter: none !important;
            }

            #modalOffsetPreview .modal-head-custom,
            #modalOffsetPreview .modal-foot-custom {
                display: none !important;
            }

            #modalOffsetPreview .modal-content-custom {
                box-shadow: none !important;
                border: none !important;
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                color: #000 !important;
            }

            #printableEstimationArea {
                display: block !important;
                padding: 0 !important;
                margin: 0 !important;
                color: #000 !important;
                background: #fff !important;
            }

            #printableEstimationArea * {
                color: #000 !important;
                background: transparent !important;
            }

            .printable-info-box {
                border: 1px solid #d1d5db !important;
                background: #f9fafb !important;
            }

            .printable-table,
            .printable-table th,
            .printable-table td {
                border: 1px solid #d1d5db !important;
            }

            .printable-table thead tr {
                background: #f3f4f6 !important;
            }
        }

        .card {
            padding: 0 !important;
        }

        .mp-summary-eyebrow {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: var(--primary);
        }

        .mp-summary-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--t-base);
            margin: 4px 0 0;
        }

        .mp-status-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 20px;
            background: var(--bg-muted);
            border: 1px solid var(--border);
            color: var(--t-muted);
            font-size: 11px;
            font-weight: 600;
            flex-shrink: 0;
        }
    </style>
@endsection
