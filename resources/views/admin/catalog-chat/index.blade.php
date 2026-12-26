@extends('admin_master')

@section('contents')
    <style>
        /* KPI & Breakdown Cards */
        .cc-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        @media (max-width: 1024px) {
            .cc-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 560px) {
            .cc-kpi-grid { grid-template-columns: 1fr; }
        }
        .cc-kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            box-shadow: 0 4px 16px -4px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            transition: transform 0.15s ease, border-color 0.15s ease;
        }
        .cc-kpi-card:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
        }
        .cc-kpi-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            background: rgba(37, 99, 235, 0.12);
            color: #2563eb;
        }
        html[data-theme="dark"] .cc-kpi-icon {
            background: rgba(59, 130, 246, 0.18);
            color: #60a5fa;
        }
        .cc-kpi-icon--warn {
            background: rgba(245, 158, 11, 0.14);
            color: #d97706;
        }
        html[data-theme="dark"] .cc-kpi-icon--warn {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }
        .cc-kpi-icon--ok {
            background: rgba(16, 185, 129, 0.14);
            color: #059669;
        }
        html[data-theme="dark"] .cc-kpi-icon--ok {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
        }
        .cc-kpi-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--t-muted);
            margin-bottom: 0.35rem;
        }
        .cc-kpi-value {
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--t-base);
            line-height: 1.2;
        }
        .cc-kpi-sub {
            font-size: 0.75rem;
            color: var(--t-muted);
            margin-top: 0.25rem;
        }

        .cc-split-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        @media (max-width: 768px) {
            .cc-split-grid { grid-template-columns: 1fr; }
        }

        /* Card Container (Referensi admin/categories) */
        .cat-card-container {
            padding: 22px;
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
            width: 100%;
        }
        .cat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border-soft);
            margin-bottom: 18px;
        }
        .cat-card-title-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .cat-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.15), rgba(59, 130, 246, 0.05));
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            border: 1px solid rgba(59, 130, 246, 0.2);
            flex-shrink: 0;
        }
        html[data-theme="dark"] .cat-card-icon {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.25), rgba(37, 99, 235, 0.1));
            color: #60a5fa;
            border-color: rgba(96, 165, 250, 0.3);
        }
        .cat-card-title {
            font-size: 17px;
            font-weight: 700;
            color: var(--t-base);
            margin: 0;
            letter-spacing: -0.01em;
        }
        .cat-card-desc {
            font-size: 13px;
            color: var(--t-muted);
            margin: 2px 0 0 0;
        }
        .cat-badge-total {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: var(--bg-hover);
            color: var(--t-base);
            border: 1px solid var(--border-soft);
        }
        .cat-pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: catPulse 2s infinite;
        }
        @keyframes catPulse {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Tabs */
        .cc-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }
        .cc-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-muted);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .cc-tab-btn:hover {
            border-color: var(--primary);
            color: var(--t-base);
        }
        .cc-tab-btn.is-active {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        /* Filter & Controls Toolbar (Referensi admin/categories) */
        .cat-filter-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 16px;
            margin-bottom: 16px;
            background: rgba(248, 250, 252, 0.85);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 12px;
            box-sizing: border-box;
            width: 100%;
        }
        html[data-theme="dark"] .cat-filter-card {
            background: rgba(11, 17, 32, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .cat-filter-group-left {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            flex: 1;
            min-width: 0;
        }
        .cat-filter-group-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cat-search-box {
            position: relative;
            flex: 1;
            min-width: 210px;
            max-width: 320px;
        }
        .cat-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--t-muted);
            font-size: 13px;
            pointer-events: none;
        }
        .cat-filter-input {
            width: 100% !important;
            box-sizing: border-box !important;
            height: 38px;
            padding: 8px 32px 8px 36px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--t-base);
            font-size: 13px;
            transition: all 0.15s ease;
        }
        html[data-theme="light"] .cat-filter-input {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #0f172a;
        }
        html[data-theme="dark"] .cat-filter-input {
            background: rgba(20, 27, 45, 0.78);
            border-color: rgba(255, 255, 255, 0.1);
            color: var(--t-base);
        }
        .cat-filter-input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .cat-clear-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: 0;
            color: var(--t-muted);
            cursor: pointer;
            font-size: 13px;
            padding: 2px;
            display: none;
        }
        .cc-filter-select {
            height: 38px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-base);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }
        html[data-theme="light"] .cc-filter-select {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #0f172a;
        }
        html[data-theme="dark"] .cc-filter-select {
            background: rgba(20, 27, 45, 0.85);
            border-color: rgba(255, 255, 255, 0.1);
            color: var(--t-base);
        }
        .cat-btn-reset {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-muted);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .cat-btn-reset:hover {
            border-color: var(--primary);
            color: var(--t-base);
        }

        /* Modern Table (Referensi admin/categories) */
        .cat-table-wrap {
            max-height: 540px;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            background: var(--bg-card);
            position: relative;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            scrollbar-width: thin;
            scrollbar-color: var(--border) transparent;
        }
        .cat-table-wrap::-webkit-scrollbar { height: 7px; width: 7px; }
        .cat-table-wrap::-webkit-scrollbar-track { background: transparent; }
        .cat-table-wrap::-webkit-scrollbar-thumb { background: var(--border); border-radius: 999px; }

        .cat-modern-table {
            width: 100% !important;
            min-width: 780px;
            border-collapse: separate;
            border-spacing: 0;
        }
        .cat-modern-table thead th {
            position: sticky !important;
            top: 0 !important;
            z-index: 10 !important;
            border-bottom: 2px solid var(--border) !important;
            font-family: JetBrains Mono, monospace;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 14px 16px;
            white-space: nowrap;
            text-align: left;
        }
        html[data-theme="light"] .cat-modern-table thead th {
            background: #f1f5f9 !important;
            border-bottom-color: #cbd5e1 !important;
            color: #475569;
        }
        html[data-theme="dark"] .cat-modern-table thead th {
            background: #0b1329 !important;
            border-bottom-color: #1e293b !important;
            color: #94a3b8;
        }
        .cat-modern-table tbody td {
            padding: 13px 16px;
            border-bottom: 1px solid var(--border-soft);
            color: var(--t-base);
            font-size: 13px;
            vertical-align: middle;
        }
        .cat-modern-table tbody tr:last-child td { border-bottom: none; }
        .cat-modern-table tbody tr:hover td { background: var(--bg-hover); }

        /* Chips & Badges (High Contrast Light & Dark) */
        .cc-chip-list {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-start;
            gap: 5px;
            max-width: 420px;
        }
        .cc-chip {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1.35;
            white-space: nowrap;
            border: 1px solid var(--border-soft);
            background: var(--bg-hover);
            color: var(--t-base);
        }
        html[data-theme="dark"] .cc-chip {
            background: rgba(59, 130, 246, 0.12);
            border-color: rgba(96, 165, 250, 0.25);
            color: #e2e8f0;
        }
        .cc-chip--more {
            background: transparent;
            border-style: dashed;
            color: var(--t-muted);
            cursor: help;
        }
        .cc-badge-ok {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(16, 185, 129, 0.14);
            color: #059669;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            border: 1px solid rgba(16, 185, 129, 0.28);
        }
        html[data-theme="dark"] .cc-badge-ok { color: #34d399; }

        .cc-badge-warn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(245, 158, 11, 0.14);
            color: #b45309;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            border: 1px solid rgba(245, 158, 11, 0.28);
        }
        html[data-theme="dark"] .cc-badge-warn { color: #fbbf24; }

        .cc-badge-muted {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--bg-hover);
            color: var(--t-muted);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            border: 1px solid var(--border);
        }

        /* Action Buttons in Table */
        .cc-action-group {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            justify-content: flex-end;
        }
        .cc-act-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            padding: 0;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-base);
            font-size: 14px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .cc-act-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--bg-hover);
        }
        .cc-act-btn--active {
            color: #10b981;
            border-color: rgba(16, 185, 129, 0.35);
        }
        .cc-act-btn--danger {
            color: #ef4444;
        }
        .cc-act-btn--danger:hover {
            border-color: #ef4444;
            color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }

        /* Pagination Footer */
        .cc-pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
            font-size: 12.5px;
            color: var(--t-muted);
        }
        .cc-page-btns {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .cc-page-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-base);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .cc-page-btn.is-active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .cc-page-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        /* Form fields inside native Admin Modal */
        .cc-form-group { margin-bottom: 14px; }
        .cc-form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--t-base);
            margin-bottom: 6px;
        }
        .cc-form-hint {
            font-size: 11.5px;
            color: var(--t-muted);
            margin-top: 4px;
        }
        .cc-textarea {
            width: 100%;
            box-sizing: border-box;
            min-height: 76px;
            resize: vertical;
            line-height: 1.5;
            font-family: inherit;
        }
        .cc-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        html[data-theme="dark"] .cc-textarea:focus {
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.18);
        }
        /* Ensure Select2 inside filter toolbars and modal fits cleanly */
        .cat-filter-card .select2-container {
            min-width: 155px;
        }
        #intentPageSize + .select2-container {
            min-width: 78px !important;
        }

        /* Chat Bubbles inside Session Modal */
        .cc-msg-bubble {
            max-width: 84%;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.5;
            white-space: pre-line;
        }
        .cc-msg-user {
            margin-left: auto;
            background: var(--primary, #2563eb);
            color: #ffffff;
            border-bottom-right-radius: 4px;
        }
        .cc-msg-bot {
            margin-right: auto;
            background: var(--bg-hover);
            color: var(--t-base);
            border: 1px solid var(--border-soft);
            border-bottom-left-radius: 4px;
        }
        .cc-msg-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            font-size: 11px;
            opacity: 0.8;
            margin-bottom: 4px;
        }
        .cc-msg-tag {
            display: inline-flex;
            align-items: center;
            padding: 1px 7px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            background: rgba(37, 99, 235, 0.14);
            color: #2563eb;
        }
        html[data-theme="dark"] .cc-msg-tag {
            background: rgba(96, 165, 250, 0.2);
            color: #93c5fd;
        }
        .cc-msg-tag--warn {
            background: rgba(245, 158, 11, 0.18);
            color: #b45309;
        }
        html[data-theme="dark"] .cc-msg-tag--warn {
            background: rgba(245, 158, 11, 0.22);
            color: #fcd34d;
        }
    </style>

    <div class="shell">
        <div data-shell-sidebar></div>
        <div class="main">
            <div data-shell-topbar></div>
            <main class="content">
                <section class="hero" style="margin-bottom: 18px;">
                    <div class="hero-text">
                        <span class="eyebrow">MANAGEMENT · MONITORING CHAT AI KATALOG</span>
                        <p class="hero-sub">Pantau trafik sesi chat pengunjung katalog publik, sebaran daerah &amp; perangkat, pertanyaan belum terjawab, serta kelola dataset intent chatbot.</p>
                    </div>
                    <div class="hero-actions" style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <button type="button" class="btn btn--ghost" onclick="window.location.reload()" title="Muat ulang data monitoring">
                            <i class="bi bi-arrow-clockwise"></i>
                            <span>Muat Ulang</span>
                        </button>
                        <button type="button" class="btn btn--primary" id="btnAddIntent">
                            <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                            Tambah Intent Dataset
                        </button>
                    </div>
                </section>

                {{-- KPI CARDS --}}
                <div class="cc-kpi-grid">
                    <div class="cc-kpi-card">
                        <div>
                            <div class="cc-kpi-label">Total Sesi Chat</div>
                            <div class="cc-kpi-value">{{ number_format($stats['total_sessions']) }}</div>
                            <div class="cc-kpi-sub">Hari ini: {{ number_format($stats['sessions_today']) }} sesi</div>
                        </div>
                        <div class="cc-kpi-icon"><i class="bi bi-chat-dots-fill"></i></div>
                    </div>
                    <div class="cc-kpi-card">
                        <div>
                            <div class="cc-kpi-label">Total Pesan Masuk &amp; Keluar</div>
                            <div class="cc-kpi-value">{{ number_format($stats['total_messages']) }}</div>
                            <div class="cc-kpi-sub">Tersimpan per sesi (Sliding 7 Hari)</div>
                        </div>
                        <div class="cc-kpi-icon"><i class="bi bi-arrow-left-right"></i></div>
                    </div>
                    <div class="cc-kpi-card">
                        <div>
                            <div class="cc-kpi-label">Pertanyaan Belum Terjawab</div>
                            <div class="cc-kpi-value">{{ number_format($stats['unresolved_unmatched']) }}</div>
                            <div class="cc-kpi-sub">Perlu ditinjau / dijadikan intent</div>
                        </div>
                        <div class="cc-kpi-icon cc-kpi-icon--warn"><i class="bi bi-exclamation-triangle-fill"></i></div>
                    </div>
                    <div class="cc-kpi-card">
                        <div>
                            <div class="cc-kpi-label">Dataset Intent Aktif</div>
                            <div class="cc-kpi-value">{{ number_format($stats['active_intents']) }} / {{ number_format($stats['total_intents']) }}</div>
                            <div class="cc-kpi-sub">Siap melayani customer 24 jam</div>
                        </div>
                        <div class="cc-kpi-icon cc-kpi-icon--ok"><i class="bi bi-check-circle-fill"></i></div>
                    </div>
                </div>

                {{-- DEVICE & REGION BREAKDOWN --}}
                <div class="cc-split-grid">
                    <section class="cat-card-container" style="padding: 16px 20px;">
                        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--t-muted); margin-bottom: 10px;">
                            <i class="bi bi-laptop"></i> Sebaran Perangkat Pengunjung
                        </div>
                        <div>
                            @forelse ($deviceBreakdown as $dev)
                                <span class="cc-chip">{{ $dev->label }}: <strong>&nbsp;{{ $dev->total }}</strong></span>
                            @empty
                                <p style="font-size: 13px; color: var(--t-muted); margin: 0;">Belum ada data sesi chat pengunjung.</p>
                            @endforelse
                        </div>
                    </section>
                    <section class="cat-card-container" style="padding: 16px 20px;">
                        <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--t-muted); margin-bottom: 10px;">
                            <i class="bi bi-geo-alt"></i> Sebaran Daerah / Kota (Top 8)
                        </div>
                        <div>
                            @forelse ($regionBreakdown as $reg)
                                <span class="cc-chip">{{ $reg->label }}: <strong>&nbsp;{{ $reg->total }}</strong></span>
                            @empty
                                <p style="font-size: 13px; color: var(--t-muted); margin: 0;">Belum ada data daerah pengunjung.</p>
                            @endforelse
                        </div>
                    </section>
                </div>

                {{-- NAVIGATION TABS --}}
                <div class="cc-tabs">
                    <button type="button" class="cc-tab-btn is-active" data-cc-tab="intents">
                        <i class="bi bi-database"></i>
                        <span>Dataset Intent ({{ $intents->count() }})</span>
                    </button>
                    <button type="button" class="cc-tab-btn" data-cc-tab="sessions">
                        <i class="bi bi-chat-left-text"></i>
                        <span>Riwayat Sesi Pengunjung ({{ $sessions->count() }})</span>
                    </button>
                    <button type="button" class="cc-tab-btn" data-cc-tab="unmatched">
                        <i class="bi bi-question-circle"></i>
                        <span>Pertanyaan Belum Terjawab ({{ $stats['unresolved_unmatched'] }})</span>
                    </button>
                </div>

                {{-- TAB 1: DATASET INTENT --}}
                <section class="cat-card-container cc-tab-panel" id="panel-intents">
                    <div class="cat-card-header">
                        <div class="cat-card-title-wrap">
                            <div class="cat-card-icon"><i class="bi bi-robot"></i></div>
                            <div>
                                <div class="cat-title-row">
                                    <h3 class="cat-card-title">Kelola Dataset Jawaban &amp; Sinonim</h3>
                                    <span class="cat-badge-total">
                                        <span class="cat-pulse-dot"></span>
                                        <span>{{ $intents->count() }} Intent</span>
                                    </span>
                                </div>
                                <p class="cat-card-desc">Atur kata kunci bahasa awam, prioritas pencocokan, dan quick replies untuk chatbot katalog.</p>
                            </div>
                        </div>
                    </div>

                    <div class="cat-filter-card">
                        <div class="cat-filter-group-left">
                            <div class="cat-search-box">
                                <i class="bi bi-search cat-search-icon"></i>
                                <input type="text" id="intentSearchInput" class="cat-filter-input" placeholder="Cari topik, keyword, atau sinonim...">
                                <button type="button" id="intentClearSearch" class="cat-clear-btn" title="Hapus pencarian">
                                    <i class="bi bi-x-circle-fill"></i>
                                </button>
                            </div>
                            <select id="intentCategoryFilter" class="select2" style="width: 185px;">
                                <option value="all">Semua Kategori</option>
                                <option value="product_recommendation">Rekomendasi Produk</option>
                                <option value="material_guide">Panduan Bahan</option>
                                <option value="order_flow">Alur Pesan &amp; Bayar</option>
                                <option value="general">Umum</option>
                            </select>
                            <select id="intentStatusFilter" class="select2" style="width: 150px;">
                                <option value="all">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                            <button type="button" id="intentResetFilter" class="cat-btn-reset">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </button>
                        </div>
                        <div class="cat-filter-group-right">
                            <span style="font-size:12px; color:var(--t-muted); font-weight:600;">Baris:</span>
                            <select id="intentPageSize" class="select2" style="width: 80px;">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="999">Semua</option>
                            </select>
                        </div>
                    </div>

                    <div class="cat-table-wrap">
                        <table class="cat-modern-table">
                            <thead>
                                <tr>
                                    <th style="width:26%;">Topik &amp; Kategori</th>
                                    <th style="width:38%;">Kata Kunci / Sinonim</th>
                                    <th style="width:10%; text-align:center;">Prioritas</th>
                                    <th style="width:10%; text-align:center;">Status</th>
                                    <th style="width:16%; text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="intentTableBody">
                                @forelse ($intents as $it)
                                    <tr class="cc-intent-row"
                                        data-search="{{ strtolower($it->title . ' ' . $it->topic_key . ' ' . implode(' ', $it->keywords_list)) }}"
                                        data-category="{{ $it->category }}"
                                        data-status="{{ $it->is_active ? 'active' : 'inactive' }}">
                                        <td>
                                            <div style="font-weight:700; font-size:13.5px; color:var(--t-base);">{{ $it->title }}</div>
                                            <div style="font-size:11.5px; color:var(--t-muted); margin-top:2px;">
                                                <code>{{ $it->topic_key }}</code> · {{ $it->category }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="cc-chip-list">
                                                @foreach (array_slice($it->keywords_list, 0, 4) as $kw)
                                                    <span class="cc-chip">{{ $kw }}</span>
                                                @endforeach
                                                @if (count($it->keywords_list) > 4)
                                                    @php
                                                        $extraKeywords = implode(', ', array_slice($it->keywords_list, 4));
                                                    @endphp
                                                    <span class="cc-chip cc-chip--more" title="{{ $extraKeywords }}">+{{ count($it->keywords_list) - 4 }} lainnya</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td style="text-align:center;"><strong>{{ $it->priority }}</strong></td>
                                        <td style="text-align:center;">
                                            @if ($it->is_active)
                                                <span class="cc-badge-ok">Aktif</span>
                                            @else
                                                <span class="cc-badge-muted">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td style="text-align:right;">
                                            <div class="cc-action-group">
                                                <button type="button" class="cc-act-btn btn-edit-intent"
                                                    data-intent='@json($it)' title="Edit Intent" aria-label="Edit Intent">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button type="button" class="cc-act-btn {{ $it->is_active ? 'cc-act-btn--active' : '' }} btn-toggle-intent"
                                                    data-id="{{ $it->id }}"
                                                    title="{{ $it->is_active ? 'Nonaktifkan Intent' : 'Aktifkan Intent' }}"
                                                    aria-label="{{ $it->is_active ? 'Nonaktifkan Intent' : 'Aktifkan Intent' }}">
                                                    <i class="bi {{ $it->is_active ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                                </button>
                                                <button type="button" class="cc-act-btn cc-act-btn--danger btn-delete-intent"
                                                    data-id="{{ $it->id }}"
                                                    data-title="{{ $it->title }}"
                                                    title="Hapus Intent" aria-label="Hapus Intent">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center; padding:2rem; color:var(--t-muted);">
                                            Belum ada dataset intent. Jalankan <code>php artisan db:seed --class=CatalogChatSeeder</code> atau klik Tambah Intent.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="cc-pagination-bar" id="intentPaginationBar">
                        <span id="intentPageInfo"></span>
                        <div class="cc-page-btns" id="intentPageBtns"></div>
                    </div>
                </section>

                {{-- TAB 2: RIWAYAT SESI PENGUNJUNG --}}
                <section class="cat-card-container cc-tab-panel" id="panel-sessions" style="display:none;">
                    <div class="cat-card-header">
                        <div class="cat-card-title-wrap">
                            <div class="cat-card-icon"><i class="bi bi-people"></i></div>
                            <div>
                                <div class="cat-title-row">
                                    <h3 class="cat-card-title">Riwayat Sesi Pengunjung</h3>
                                    <span class="cat-badge-total">{{ $sessions->count() }} Sesi Terbaru</span>
                                </div>
                                <p class="cat-card-desc">Setiap pengunjung diisolasi dengan UUID &amp; token sesi unik (Sliding 7 Hari).</p>
                            </div>
                        </div>
                    </div>

                    <div class="cat-filter-card">
                        <div class="cat-filter-group-left">
                            <div class="cat-search-box">
                                <i class="bi bi-search cat-search-icon"></i>
                                <input type="text" id="sessionSearchInput" class="cat-filter-input" placeholder="Cari kota, IP, browser, atau URL...">
                                <button type="button" id="sessionClearSearch" class="cat-clear-btn" title="Hapus pencarian">
                                    <i class="bi bi-x-circle-fill"></i>
                                </button>
                            </div>
                            <select id="sessionDeviceFilter" class="select2" style="width: 165px;">
                                <option value="all">Semua Perangkat</option>
                                <option value="desktop">Desktop</option>
                                <option value="mobile">Mobile</option>
                                <option value="tablet">Tablet</option>
                            </select>
                            <select id="sessionStatusFilter" class="select2" style="width: 165px;">
                                <option value="all">Semua Status</option>
                                <option value="matched">Terjawab</option>
                                <option value="unmatched">Ada Unmatched</option>
                            </select>
                            <button type="button" id="sessionResetFilter" class="cat-btn-reset">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </button>
                        </div>
                    </div>

                    <div class="cat-table-wrap">
                        <table class="cat-modern-table">
                            <thead>
                                <tr>
                                    <th>Aktivitas Terakhir</th>
                                    <th>Daerah &amp; IP</th>
                                    <th>Device / OS / Browser</th>
                                    <th>Halaman Terakhir</th>
                                    <th style="text-align:center;">Pesan</th>
                                    <th style="text-align:center;">Status</th>
                                    <th style="text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sessions as $s)
                                    <tr class="cc-session-row"
                                        data-search="{{ strtolower(($s->region_city ?? '') . ' ' . ($s->ip_address ?? '') . ' ' . ($s->browser_name ?? '') . ' ' . ($s->os_name ?? '') . ' ' . ($s->current_page_url ?? '')) }}"
                                        data-device="{{ strtolower($s->device_type ?? '') }}"
                                        data-status="{{ $s->has_unmatched ? 'unmatched' : 'matched' }}">
                                        <td>
                                            <strong>{{ $s->last_activity_at ? \Carbon\Carbon::parse($s->last_activity_at)->format('d M Y H:i') : '-' }}</strong>
                                            <div style="font-size:11.5px; color:var(--t-muted);">UUID: {{ substr($s->visitor_uuid, 0, 8) }}...</div>
                                        </td>
                                        <td>
                                            <div>{{ $s->region_city ?: 'Tidak Diketahui' }}</div>
                                            <div style="font-size:11.5px; color:var(--t-muted);">{{ $s->ip_address ?: '-' }}</div>
                                        </td>
                                        <td>
                                            <div>{{ $s->device_type ?: '-' }} · {{ $s->os_name ?: '-' }}</div>
                                            <div style="font-size:11.5px; color:var(--t-muted);">{{ $s->browser_name ?: '-' }}</div>
                                        </td>
                                        <td style="max-width:220px; word-break:break-all; font-size:12px;">
                                            {{ $s->current_page_url ?: ($s->entry_page_url ?: '-') }}
                                        </td>
                                        <td style="text-align:center;"><strong>{{ $s->message_count }}</strong></td>
                                        <td style="text-align:center;">
                                            @if ($s->has_unmatched)
                                                <span class="cc-badge-warn">Ada Unmatched</span>
                                            @else
                                                <span class="cc-badge-ok">Terjawab</span>
                                            @endif
                                        </td>
                                        <td style="text-align:right;">
                                            <button type="button" class="cc-act-btn btn-view-session" data-id="{{ $s->id }}"
                                                title="Lihat Riwayat Chat" aria-label="Lihat Riwayat Chat">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" style="text-align:center; padding:2rem; color:var(--t-muted);">
                                            Belum ada sesi chat pengunjung yang tercatat.
                                        </td>
                                    </tr>
                                @endforelse
                                <tr id="sessionEmptyFilterRow" style="display:none;">
                                    <td colspan="7" style="text-align:center; padding:2rem; color:var(--t-muted);">
                                        Tidak ada sesi pengunjung yang sesuai dengan filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- TAB 3: PERTANYAAN BELUM TERJAWAB --}}
                <section class="cat-card-container cc-tab-panel" id="panel-unmatched" style="display:none;">
                    <div class="cat-card-header">
                        <div class="cat-card-title-wrap">
                            <div class="cat-card-icon"><i class="bi bi-journal-text"></i></div>
                            <div>
                                <div class="cat-title-row">
                                    <h3 class="cat-card-title">Log Pertanyaan Belum Terjawab</h3>
                                    <span class="cat-badge-total">{{ $stats['unresolved_unmatched'] }} Perlu Ditinjau</span>
                                </div>
                                <p class="cat-card-desc">Ubah pertanyaan customer yang belum dikenali menjadi intent dataset baru dengan 1 klik.</p>
                            </div>
                        </div>
                    </div>

                    <div class="cat-filter-card">
                        <div class="cat-filter-group-left">
                            <div class="cat-search-box">
                                <i class="bi bi-search cat-search-icon"></i>
                                <input type="text" id="unmatchedSearchInput" class="cat-filter-input" placeholder="Cari teks pertanyaan customer...">
                                <button type="button" id="unmatchedClearSearch" class="cat-clear-btn" title="Hapus pencarian">
                                    <i class="bi bi-x-circle-fill"></i>
                                </button>
                            </div>
                            <select id="unmatchedStatusFilter" class="select2" style="width: 185px;">
                                <option value="all">Semua Status</option>
                                <option value="pending">Perlu Ditindaklanjuti</option>
                                <option value="resolved">Selesai</option>
                            </select>
                            <button type="button" id="unmatchedResetFilter" class="cat-btn-reset">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </button>
                        </div>
                    </div>

                    <div class="cat-table-wrap">
                        <table class="cat-modern-table">
                            <thead>
                                <tr>
                                    <th style="width:42%;">Pertanyaan Customer</th>
                                    <th style="width:12%; text-align:center;">Frekuensi</th>
                                    <th style="width:16%;">Topik Terakhir</th>
                                    <th style="width:14%; text-align:center;">Status</th>
                                    <th style="width:16%; text-align:right;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($unmatchedLogs as $log)
                                    <tr class="cc-unmatched-row"
                                        data-search="{{ strtolower($log->user_message . ' ' . ($log->last_topic_key ?? '')) }}"
                                        data-status="{{ $log->is_resolved ? 'resolved' : 'pending' }}">
                                        <td style="font-weight:600;">{{ $log->user_message }}</td>
                                        <td style="text-align:center;"><strong>{{ $log->hit_count }}×</strong></td>
                                        <td style="color:var(--t-muted);">{{ $log->last_topic_key ?: '-' }}</td>
                                        <td style="text-align:center;">
                                            @if ($log->is_resolved)
                                                <span class="cc-badge-ok">Selesai</span>
                                            @else
                                                <span class="cc-badge-warn">Perlu Ditindaklanjuti</span>
                                            @endif
                                        </td>
                                        <td style="text-align:right;">
                                            <div class="cc-action-group">
                                                <button type="button" class="cc-act-btn btn-create-from-unmatched"
                                                    data-unmatched-id="{{ $log->id }}"
                                                    data-question="{{ $log->user_message }}"
                                                    title="Jadikan Intent Baru" aria-label="Jadikan Intent Baru">
                                                    <i class="bi bi-plus-circle"></i>
                                                </button>
                                                @if (!$log->is_resolved)
                                                    <button type="button" class="cc-act-btn cc-act-btn--active btn-resolve-unmatched"
                                                        data-id="{{ $log->id }}"
                                                        title="Tandai Selesai" aria-label="Tandai Selesai">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center; padding:2rem; color:var(--t-muted);">
                                            Belum ada pertanyaan yang belum terjawab.
                                        </td>
                                    </tr>
                                @endforelse
                                <tr id="unmatchedEmptyFilterRow" style="display:none;">
                                    <td colspan="5" style="text-align:center; padding:2rem; color:var(--t-muted);">
                                        Tidak ada pertanyaan yang sesuai dengan filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>

    {{-- MODAL: TAMBAH / EDIT INTENT (MENGGUNAKAN NATIVE ADMIN MODAL STYLE) --}}
    <div class="modal-overlay" id="intentModal">
        <div class="modal-dialog" style="max-width: 680px;">
            <form id="intentForm">
                <div class="modal-header">
                    <div>
                        <span class="eyebrow">CHAT AI KATALOG · DATASET INTENT</span>
                        <br>
                        <span class="eyebrow" id="intentModalTitle" style="text-transform: uppercase;">Tambah Intent Baru</span>
                    </div>
                    <button type="button" class="modal-close" id="btnCloseIntentModal" aria-label="Tutup">
                        <svg viewBox="0 0 24 24">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>

                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <input type="hidden" id="intentIdField" value="">

                    <div class="cc-form-group">
                        <label class="cc-form-label" for="intentTitleField">Judul Topik <span style="color:#ef4444;">*</span></label>
                        <input type="text" id="intentTitleField" class="input" required placeholder="Contoh: Rekomendasi Menu Kafe Tahan Air">
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 120px; gap:12px;">
                        <div class="cc-form-group">
                            <label class="cc-form-label" for="intentCategoryField">Kategori <span style="color:#ef4444;">*</span></label>
                            <select id="intentCategoryField" class="select2" style="width: 100%;" required>
                                <option value="product_recommendation">Rekomendasi Produk</option>
                                <option value="material_guide">Panduan Bahan &amp; Laminasi</option>
                                <option value="order_flow">Alur Pesan &amp; Pembayaran</option>
                                <option value="general">Umum</option>
                            </select>
                        </div>
                        <div class="cc-form-group">
                            <label class="cc-form-label" for="intentPriorityField">Prioritas</label>
                            <input type="number" id="intentPriorityField" class="input" min="0" max="100" value="15">
                        </div>
                    </div>

                    <div class="cc-form-group">
                        <label class="cc-form-label" for="intentKeywordsField">Kata Kunci &amp; Sinonim Bahasa Awam <span style="color:#ef4444;">*</span></label>
                        <textarea id="intentKeywordsField" class="input cc-textarea" rows="2" required placeholder="menu resto, menu kafe, tahan air, anti basah"></textarea>
                        <div class="cc-form-hint">Pisahkan setiap kata kunci atau frasa dengan tanda koma (,).</div>
                    </div>

                    <div class="cc-form-group">
                        <label class="cc-form-label" for="intentAnswerField">Jawaban Chatbot <span style="color:#ef4444;">*</span></label>
                        <textarea id="intentAnswerField" class="input cc-textarea" rows="4" required placeholder="Tuliskan jawaban yang ramah, jelas, dan solutif..."></textarea>
                        <div class="cc-form-hint">Mendukung format <code>**tebal**</code> dan <code>*miring*</code>.</div>
                    </div>

                    <div class="cc-form-group">
                        <label class="cc-form-label" for="intentProductKeywordsField">Kata Kunci Pencocokan Produk DB (Opsional)</label>
                        <input type="text" id="intentProductKeywordsField" class="input" placeholder="Menu Resto, Art Carton">
                        <div class="cc-form-hint">Jika diisi, chatbot otomatis melampirkan kartu produk terkait beserta link ke halaman estimator.</div>
                    </div>

                    <div class="cc-form-group" style="margin-bottom: 6px;">
                        <label class="cc-form-label" for="intentQuickRepliesField">Quick Replies Lanjutan (Opsional)</label>
                        <textarea id="intentQuickRepliesField" class="input cc-textarea" rows="2" placeholder="Bedanya Doff vs Glossy?|apa bedanya laminasi doff dan glossy"></textarea>
                        <div class="cc-form-hint">1 tombol per baris dengan format: <code>Label Tombol|Kalimat Pertanyaan</code></div>
                    </div>
                </div>

                <div class="modal-footer" style="justify-content: space-between;">
                    <label style="display:inline-flex; align-items:center; gap:8px; font-size:13px; font-weight:600; color:var(--t-base); cursor:pointer;">
                        <input type="checkbox" id="intentActiveField" checked>
                        Aktifkan Intent
                    </label>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <button type="button" class="btn btn--ghost" id="btnCancelIntentModal">Batal</button>
                        <button type="submit" class="btn btn--primary" id="btnSaveIntent">
                            <svg viewBox="0 0 24 24"><path d="M5 12l4 4L19 6"/></svg>
                            Simpan Intent
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL: KONFIRMASI HAPUS INTENT (REFERENSI ADMIN/CATEGORIES) --}}
    <div class="modal-overlay" id="deleteIntentModal">
        <div class="modal-dialog modal-delete">
            <div class="modal-header">
                <div>
                    <span class="eyebrow">CHAT AI KATALOG · DATASET INTENT</span>
                    <br>
                    <span class="eyebrow">Hapus Intent</span>
                </div>
                <button type="button" class="modal-close" id="btnCloseDeleteIntentModal" aria-label="Tutup">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6L6 18" />
                        <path d="M6 6L18 18" />
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="delete-confirmation">
                    <div class="delete-icon">
                        <i class="bi bi-trash3-fill"></i>
                    </div>
                    <div class="delete-content">
                        <h3>Hapus intent?</h3>
                        <p id="deleteIntentDesc">
                            Apakah Anda yakin ingin menghapus intent ini? Data yang sudah dihapus tidak dapat dikembalikan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn--ghost" id="btnCancelDeleteIntentModal">Batal</button>
                <button type="button" class="btn btn--danger" id="btnConfirmDeleteIntent">
                    <i class="bi bi-trash3-fill"></i>
                    Hapus
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL: LIHAT PERCAKAPAN SESI (NATIVE ADMIN MODAL STYLE) --}}
    <div class="modal-overlay" id="sessionModal">
        <div class="modal-dialog" style="max-width: 640px;">
            <div class="modal-header">
                <div>
                    <span class="eyebrow">RIWAYAT PERCAKAPAN PENGUNJUNG</span>
                    <div id="sessionModalMeta" style="font-size:12.5px; color:var(--t-muted); margin-top:4px;"></div>
                </div>
                <button type="button" class="modal-close" id="btnCloseSessionModal" aria-label="Tutup">
                    <svg viewBox="0 0 24 24">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body" id="sessionModalMessages" style="max-height:65vh; overflow-y:auto; display:flex; flex-direction:column; gap:10px;"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn--ghost" id="btnCloseSessionModalFooter">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            // 0. Initialize Select2
            if (window.jQuery && $.fn.select2) {
                $('#intentCategoryFilter, #intentStatusFilter, #intentPageSize, #sessionDeviceFilter, #sessionStatusFilter, #unmatchedStatusFilter').select2({
                    minimumResultsForSearch: Infinity
                });
                $('#intentCategoryField').select2({
                    dropdownParent: $('#intentModal'),
                    minimumResultsForSearch: Infinity,
                    width: '100%'
                });
            }

            // 1. Tab Switching (with sessionStorage persistence)
            const TAB_STORAGE_KEY = 'cc_monitoring_active_tab';
            function activateTab(target) {
                const btn = document.querySelector(`.cc-tab-btn[data-cc-tab="${target}"]`);
                if (!btn) return;
                document.querySelectorAll('.cc-tab-btn').forEach(b => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                document.querySelectorAll('.cc-tab-panel').forEach(p => {
                    p.style.display = p.id === 'panel-' + target ? 'block' : 'none';
                });
                try { sessionStorage.setItem(TAB_STORAGE_KEY, target); } catch (e) {}
            }

            document.querySelectorAll('.cc-tab-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    activateTab(this.getAttribute('data-cc-tab'));
                });
            });

            try {
                const savedTab = sessionStorage.getItem(TAB_STORAGE_KEY);
                if (savedTab) activateTab(savedTab);
            } catch (e) {}

            // 2. Intent Filter + Pagination
            const intentSearch = document.getElementById('intentSearchInput');
            const intentClear = document.getElementById('intentClearSearch');
            const intentCatFilter = document.getElementById('intentCategoryFilter');
            const intentStatusFilter = document.getElementById('intentStatusFilter');
            const intentPageSize = document.getElementById('intentPageSize');
            const intentPageInfo = document.getElementById('intentPageInfo');
            const intentPageBtns = document.getElementById('intentPageBtns');
            let intentCurrentPage = 1;

            function renderIntentTable() {
                const q = (intentSearch?.value || '').trim().toLowerCase();
                const cat = intentCatFilter?.value || 'all';
                const st = intentStatusFilter?.value || 'all';
                const size = parseInt(intentPageSize?.value || '10', 10);
                if (intentClear) intentClear.style.display = q ? 'block' : 'none';

                const allRows = Array.from(document.querySelectorAll('.cc-intent-row'));
                const matched = allRows.filter(row => {
                    const hay = row.getAttribute('data-search') || '';
                    const rCat = row.getAttribute('data-category') || '';
                    const rSt = row.getAttribute('data-status') || '';
                    if (q && !hay.includes(q)) return false;
                    if (cat !== 'all' && rCat !== cat) return false;
                    if (st !== 'all' && rSt !== st) return false;
                    return true;
                });

                const total = matched.length;
                const totalPages = Math.max(1, Math.ceil(total / size));
                if (intentCurrentPage > totalPages) intentCurrentPage = totalPages;
                const startIdx = (intentCurrentPage - 1) * size;
                const endIdx = startIdx + size;

                allRows.forEach(r => r.style.display = 'none');
                matched.slice(startIdx, endIdx).forEach(r => r.style.display = '');

                if (intentPageInfo) {
                    intentPageInfo.textContent = total === 0
                        ? 'Tidak ada data yang cocok'
                        : `Menampilkan ${startIdx + 1}–${Math.min(endIdx, total)} dari ${total} intent`;
                }

                if (intentPageBtns) {
                    intentPageBtns.replaceChildren();
                    if (totalPages > 1) {
                        for (let p = 1; p <= totalPages; p++) {
                            const b = document.createElement('button');
                            b.type = 'button';
                            b.className = 'cc-page-btn' + (p === intentCurrentPage ? ' is-active' : '');
                            b.textContent = String(p);
                            b.addEventListener('click', () => {
                                intentCurrentPage = p;
                                renderIntentTable();
                            });
                            intentPageBtns.appendChild(b);
                        }
                    }
                }
            }

            intentSearch?.addEventListener('input', () => { intentCurrentPage = 1; renderIntentTable(); });
            intentClear?.addEventListener('click', () => { intentSearch.value = ''; intentCurrentPage = 1; renderIntentTable(); });
            if (window.jQuery) {
                $('#intentCategoryFilter, #intentStatusFilter, #intentPageSize').on('change', () => { intentCurrentPage = 1; renderIntentTable(); });
            } else {
                intentCatFilter?.addEventListener('change', () => { intentCurrentPage = 1; renderIntentTable(); });
                intentStatusFilter?.addEventListener('change', () => { intentCurrentPage = 1; renderIntentTable(); });
                intentPageSize?.addEventListener('change', () => { intentCurrentPage = 1; renderIntentTable(); });
            }
            document.getElementById('intentResetFilter')?.addEventListener('click', () => {
                if (intentSearch) intentSearch.value = '';
                if (window.jQuery) {
                    $('#intentCategoryFilter').val('all').trigger('change.select2');
                    $('#intentStatusFilter').val('all').trigger('change.select2');
                    $('#intentPageSize').val('10').trigger('change.select2');
                } else {
                    if (intentCatFilter) intentCatFilter.value = 'all';
                    if (intentStatusFilter) intentStatusFilter.value = 'all';
                    if (intentPageSize) intentPageSize.value = '10';
                }
                intentCurrentPage = 1;
                renderIntentTable();
            });
            renderIntentTable();

            // 3. Session Filter
            const sessSearch = document.getElementById('sessionSearchInput');
            const sessClear = document.getElementById('sessionClearSearch');
            const sessDev = document.getElementById('sessionDeviceFilter');
            const sessSt = document.getElementById('sessionStatusFilter');

            function renderSessionTable() {
                const q = (sessSearch?.value || '').trim().toLowerCase();
                const dev = sessDev?.value || 'all';
                const st = sessSt?.value || 'all';
                if (sessClear) sessClear.style.display = q ? 'block' : 'none';

                let visibleCount = 0;
                const rows = document.querySelectorAll('.cc-session-row');
                rows.forEach(row => {
                    const hay = row.getAttribute('data-search') || '';
                    const rDev = row.getAttribute('data-device') || '';
                    const rSt = row.getAttribute('data-status') || '';
                    const ok = (!q || hay.includes(q)) &&
                        (dev === 'all' || rDev === dev) &&
                        (st === 'all' || rSt === st);
                    row.style.display = ok ? '' : 'none';
                    if (ok) visibleCount++;
                });
                const emptyRow = document.getElementById('sessionEmptyFilterRow');
                if (emptyRow) {
                    emptyRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
                }
            }
            sessSearch?.addEventListener('input', renderSessionTable);
            sessClear?.addEventListener('click', () => { sessSearch.value = ''; renderSessionTable(); });
            if (window.jQuery) {
                $('#sessionDeviceFilter, #sessionStatusFilter').on('change', renderSessionTable);
            } else {
                sessDev?.addEventListener('change', renderSessionTable);
                sessSt?.addEventListener('change', renderSessionTable);
            }
            document.getElementById('sessionResetFilter')?.addEventListener('click', () => {
                if (sessSearch) sessSearch.value = '';
                if (window.jQuery) {
                    $('#sessionDeviceFilter').val('all').trigger('change.select2');
                    $('#sessionStatusFilter').val('all').trigger('change.select2');
                } else {
                    if (sessDev) sessDev.value = 'all';
                    if (sessSt) sessSt.value = 'all';
                }
                renderSessionTable();
            });

            // 4. Unmatched Filter
            const unmSearch = document.getElementById('unmatchedSearchInput');
            const unmClear = document.getElementById('unmatchedClearSearch');
            const unmSt = document.getElementById('unmatchedStatusFilter');

            function renderUnmatchedTable() {
                const q = (unmSearch?.value || '').trim().toLowerCase();
                const st = unmSt?.value || 'all';
                if (unmClear) unmClear.style.display = q ? 'block' : 'none';

                let visibleCount = 0;
                const rows = document.querySelectorAll('.cc-unmatched-row');
                rows.forEach(row => {
                    const hay = row.getAttribute('data-search') || '';
                    const rSt = row.getAttribute('data-status') || '';
                    const ok = (!q || hay.includes(q)) && (st === 'all' || rSt === st);
                    row.style.display = ok ? '' : 'none';
                    if (ok) visibleCount++;
                });
                const emptyRow = document.getElementById('unmatchedEmptyFilterRow');
                if (emptyRow) {
                    emptyRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
                }
            }
            unmSearch?.addEventListener('input', renderUnmatchedTable);
            unmClear?.addEventListener('click', () => { unmSearch.value = ''; renderUnmatchedTable(); });
            if (window.jQuery) {
                $('#unmatchedStatusFilter').on('change', renderUnmatchedTable);
            } else {
                unmSt?.addEventListener('change', renderUnmatchedTable);
            }
            document.getElementById('unmatchedResetFilter')?.addEventListener('click', () => {
                if (unmSearch) unmSearch.value = '';
                if (window.jQuery) {
                    $('#unmatchedStatusFilter').val('all').trigger('change.select2');
                } else if (unmSt) {
                    unmSt.value = 'all';
                }
                renderUnmatchedTable();
            });

            // Unified Modal Backdrop & Escape Helper
            const activeModalClosers = [];
            function bindModalDismiss(modalEl, closeFn) {
                if (!modalEl) return;
                activeModalClosers.push({ modalEl, closeFn });
                modalEl.addEventListener('mousedown', function(e) {
                    if (e.target.closest('.modal-dialog') || e.target.closest('.select2-container')) {
                        return;
                    }
                    closeFn();
                });
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    for (let i = activeModalClosers.length - 1; i >= 0; i--) {
                        const { modalEl, closeFn } = activeModalClosers[i];
                        if (modalEl.classList.contains('is-open')) {
                            closeFn();
                            break;
                        }
                    }
                }
            });

            // 5. Intent Modal
            const intentModal = document.getElementById('intentModal');
            let pendingUnmatchedId = null;
            const openIntentModal = () => intentModal.classList.add('is-open');
            const closeIntentModal = () => {
                intentModal.classList.remove('is-open');
                pendingUnmatchedId = null;
            };

            document.getElementById('btnCloseIntentModal')?.addEventListener('click', closeIntentModal);
            document.getElementById('btnCancelIntentModal')?.addEventListener('click', closeIntentModal);
            bindModalDismiss(intentModal, closeIntentModal);

            function resetIntentForm() {
                pendingUnmatchedId = null;
                document.getElementById('intentIdField').value = '';
                document.getElementById('intentModalTitle').textContent = 'Tambah Intent Baru';
                document.getElementById('intentTitleField').value = '';
                if (window.jQuery) {
                    $('#intentCategoryField').val('product_recommendation').trigger('change.select2');
                } else {
                    document.getElementById('intentCategoryField').value = 'product_recommendation';
                }
                document.getElementById('intentPriorityField').value = '15';
                document.getElementById('intentKeywordsField').value = '';
                document.getElementById('intentAnswerField').value = '';
                document.getElementById('intentProductKeywordsField').value = '';
                document.getElementById('intentQuickRepliesField').value = '';
                document.getElementById('intentActiveField').checked = true;
            }

            document.getElementById('btnAddIntent')?.addEventListener('click', function() {
                resetIntentForm();
                openIntentModal();
            });

            document.querySelectorAll('.btn-create-from-unmatched').forEach(btn => {
                btn.addEventListener('click', function() {
                    resetIntentForm();
                    pendingUnmatchedId = this.getAttribute('data-unmatched-id') || null;
                    const q = this.getAttribute('data-question') || '';
                    document.getElementById('intentTitleField').value = q.slice(0, 80);
                    document.getElementById('intentKeywordsField').value = q;
                    openIntentModal();
                });
            });

            document.querySelectorAll('.btn-edit-intent').forEach(btn => {
                btn.addEventListener('click', function() {
                    const data = JSON.parse(this.getAttribute('data-intent') || '{}');
                    document.getElementById('intentIdField').value = data.id || '';
                    document.getElementById('intentModalTitle').textContent = 'Edit Intent';
                    document.getElementById('intentTitleField').value = data.title || '';
                    if (window.jQuery) {
                        $('#intentCategoryField').val(data.category || 'general').trigger('change.select2');
                    } else {
                        document.getElementById('intentCategoryField').value = data.category || 'general';
                    }
                    document.getElementById('intentPriorityField').value = data.priority ?? 15;
                    document.getElementById('intentKeywordsField').value = (data.keywords_list || []).join(', ');
                    document.getElementById('intentAnswerField').value = data.answer_text || '';
                    document.getElementById('intentProductKeywordsField').value = (data.product_keywords_list || []).join(', ');
                    document.getElementById('intentQuickRepliesField').value = (data.quick_replies_list || [])
                        .map(qr => `${qr.label || ''}|${qr.query || ''}`).join('\n');
                    document.getElementById('intentActiveField').checked = Boolean(data.is_active);
                    openIntentModal();
                });
            });

            document.getElementById('intentForm')?.addEventListener('submit', async function(e) {
                e.preventDefault();
                const id = document.getElementById('intentIdField').value;
                const url = id
                    ? `{{ url('/admin/catalog-chat/intents') }}/${id}`
                    : `{{ route('admin_catalog_chat_intent_store') }}`;
                const method = id ? 'PUT' : 'POST';

                const payload = {
                    title: document.getElementById('intentTitleField').value,
                    category: document.getElementById('intentCategoryField').value,
                    priority: parseInt(document.getElementById('intentPriorityField').value || '15', 10),
                    keywords_raw: document.getElementById('intentKeywordsField').value,
                    answer_text: document.getElementById('intentAnswerField').value,
                    product_keywords_raw: document.getElementById('intentProductKeywordsField').value,
                    quick_replies_raw: document.getElementById('intentQuickRepliesField').value,
                    is_active: document.getElementById('intentActiveField').checked ? 1 : 0,
                };

                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (res.ok && json.success) {
                    if (!id && pendingUnmatchedId) {
                        try {
                            await fetch(`{{ url('/admin/catalog-chat/unmatched') }}/${pendingUnmatchedId}/resolve`, {
                                method: 'PATCH',
                                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                            });
                        } catch (err) {}
                    }
                    if (typeof showToast === 'function') showToast('success', json.message);
                    window.location.reload();
                } else {
                    if (typeof showToast === 'function') showToast('error', json.message || 'Gagal menyimpan intent.');
                }
            });

            document.querySelectorAll('.btn-toggle-intent').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const id = this.getAttribute('data-id');
                    const res = await fetch(`{{ url('/admin/catalog-chat/intents') }}/${id}/toggle`, {
                        method: 'PATCH',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    });
                    const json = await res.json();
                    if (res.ok && json.success) window.location.reload();
                });
            });

            const deleteIntentModal = document.getElementById('deleteIntentModal');
            const deleteIntentDesc = document.getElementById('deleteIntentDesc');
            const btnConfirmDeleteIntent = document.getElementById('btnConfirmDeleteIntent');
            let pendingDeleteIntentId = null;

            const closeDeleteIntentModal = () => {
                deleteIntentModal?.classList.remove('is-open');
                pendingDeleteIntentId = null;
            };
            document.getElementById('btnCloseDeleteIntentModal')?.addEventListener('click', closeDeleteIntentModal);
            document.getElementById('btnCancelDeleteIntentModal')?.addEventListener('click', closeDeleteIntentModal);
            bindModalDismiss(deleteIntentModal, closeDeleteIntentModal);

            document.querySelectorAll('.btn-delete-intent').forEach(btn => {
                btn.addEventListener('click', function() {
                    pendingDeleteIntentId = this.getAttribute('data-id');
                    const title = this.getAttribute('data-title') || 'intent ini';
                    if (deleteIntentDesc) {
                        deleteIntentDesc.textContent = `Apakah Anda yakin ingin menghapus intent "${title}"? Data yang sudah dihapus tidak dapat dikembalikan.`;
                    }
                    deleteIntentModal?.classList.add('is-open');
                });
            });

            btnConfirmDeleteIntent?.addEventListener('click', async function() {
                if (!pendingDeleteIntentId) return;
                btnConfirmDeleteIntent.disabled = true;
                try {
                    const res = await fetch(`{{ url('/admin/catalog-chat/intents') }}/${pendingDeleteIntentId}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    });
                    const json = await res.json();
                    if (res.ok && json.success) {
                        closeDeleteIntentModal();
                        if (typeof showToast === 'function') showToast('success', json.message || 'Intent berhasil dihapus.');
                        window.location.reload();
                    } else {
                        if (typeof showToast === 'function') showToast('error', json.message || 'Gagal menghapus intent.');
                    }
                } finally {
                    btnConfirmDeleteIntent.disabled = false;
                }
            });

            document.querySelectorAll('.btn-resolve-unmatched').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const id = this.getAttribute('data-id');
                    const res = await fetch(`{{ url('/admin/catalog-chat/unmatched') }}/${id}/resolve`, {
                        method: 'PATCH',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    });
                    const json = await res.json();
                    if (res.ok && json.success) window.location.reload();
                });
            });

            // 6. Session Messages Modal
            const sessionModal = document.getElementById('sessionModal');
            const closeSessionModal = () => sessionModal.classList.remove('is-open');
            document.getElementById('btnCloseSessionModal')?.addEventListener('click', closeSessionModal);
            document.getElementById('btnCloseSessionModalFooter')?.addEventListener('click', closeSessionModal);
            bindModalDismiss(sessionModal, closeSessionModal);

            document.querySelectorAll('.btn-view-session').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const id = this.getAttribute('data-id');
                    const box = document.getElementById('sessionModalMessages');
                    box.innerHTML = '<div style="font-size:13px; color:var(--t-muted);">Memuat riwayat percakapan...</div>';
                    sessionModal.classList.add('is-open');

                    const res = await fetch(`{{ url('/admin/catalog-chat/sessions') }}/${id}/messages`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const json = await res.json();
                    if (!res.ok || !json.success) {
                        box.innerHTML = '<div style="color:#ef4444;">Gagal memuat riwayat sesi.</div>';
                        return;
                    }

                    const s = json.session;
                    document.getElementById('sessionModalMeta').textContent =
                        `${s.region_city || 'Tidak Diketahui'} (${s.ip_address || '-'}) · ${s.device_type || '-'} / ${s.os_name || '-'} / ${s.browser_name || '-'}`;

                    box.replaceChildren();
                    (json.messages || []).forEach(m => {
                        const div = document.createElement('div');
                        div.className = 'cc-msg-bubble ' + (m.role === 'user' ? 'cc-msg-user' : 'cc-msg-bot');

                        const meta = document.createElement('div');
                        meta.className = 'cc-msg-meta';
                        const timeStr = m.created_at ? String(m.created_at).slice(11, 16) : '';
                        const roleLabel = document.createElement('strong');
                        roleLabel.textContent = m.role === 'user' ? 'Pengunjung' : 'Asisten AI';
                        meta.appendChild(roleLabel);

                        if (timeStr) {
                            const tSpan = document.createElement('span');
                            tSpan.textContent = '· ' + timeStr;
                            meta.appendChild(tSpan);
                        }

                        if (m.role === 'bot') {
                            if (m.is_unmatched) {
                                const badge = document.createElement('span');
                                badge.className = 'cc-msg-tag cc-msg-tag--warn';
                                badge.textContent = 'Unmatched';
                                meta.appendChild(badge);
                            } else if (m.matched_topic_key) {
                                const badge = document.createElement('span');
                                badge.className = 'cc-msg-tag';
                                const conf = m.confidence_score ? ` (${Math.round(m.confidence_score)}%)` : '';
                                badge.textContent = m.matched_topic_key + conf;
                                meta.appendChild(badge);
                            }
                        }

                        const body = document.createElement('div');
                        body.textContent = m.message_text || '';

                        div.appendChild(meta);
                        div.appendChild(body);

                        if (Array.isArray(m.recommended_products_list) && m.recommended_products_list.length > 0) {
                            const prodWrap = document.createElement('div');
                            prodWrap.style.marginTop = '6px';
                            prodWrap.style.fontSize = '11px';
                            prodWrap.style.opacity = '0.85';
                            prodWrap.textContent = 'Produk disarankan: ' + m.recommended_products_list.map(p => p.title).join(', ');
                            div.appendChild(prodWrap);
                        }

                        box.appendChild(div);
                    });

                    if ((json.messages || []).length === 0) {
                        box.innerHTML = '<div style="font-size:13px; color:var(--t-muted);">Belum ada pesan di sesi ini.</div>';
                    }
                });
            });
        })();
    </script>
@endsection
