@extends('admin_master')

@section('contents')
    {{-- =========================================================
        CUSTOM STYLES (THEME-AWARE, HARMONIZED WITH CALENDAR ESTIMATOR)
    ========================================================== --}}
    <style>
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
            transition: all 0.15s ease;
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

        /* Modern iOS-Style PPN Toggle Switch */
        .ppn-toggle-switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
        }

        .ppn-toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .ppn-toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--border, #cbd5e1);
            transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 24px;
        }

        .ppn-toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .ppn-toggle-switch input:checked+.ppn-toggle-slider {
            background-color: #2563eb;
        }

        .ppn-toggle-switch input:checked+.ppn-toggle-slider:before {
            transform: translateX(20px);
        }

        /* =========================================================
                           LAYOUT, OVERFLOW & TOPBAR STACKING PROTECTION
                        ========================================================== */
        .main,
        .content,
        .merch-form-col,
        .merch-summary-col,
        .merch-matrix-col {
            min-width: 0;
            max-width: 100%;
        }

        /* Ensure topbar always stays above sticky summary card on scroll */
        .d-topbar {
            z-index: 40;
        }

        .merch-estimator-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(350px, 0.85fr);
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1080px) {
            .merch-estimator-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        /* Prevent double padding on sectioned cards (.card has padding: 22px in style.css) */
        .merch-form-card,
        .merch-sticky-card,
        .merch-matrix-card {
            padding: 0;
        }

        .merch-form-card .card-head,
        .merch-sticky-card .card-head,
        .merch-matrix-card .card-head {
            padding: 18px 22px;
        }

        /* ---------------------------------------------------------
                           FORM FIELDS, LABELS & SECONDARY BUTTONS (MATCHING CALENDAR)
                        --------------------------------------------------------- */
        .merch-form-col .field {
            display: flex;
            flex-direction: column;
            gap: 9px;
            min-width: 0;
        }

        .merch-form-col .field-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--t-base);
            margin: 0;
            line-height: 1.4;
        }

        .merch-form-col .field-label .req {
            color: #ef4444;
            margin-left: 2px;
        }

        .merch-form-col input.input:not(.qty-input) {
            height: 40px;
            padding: 8px 12px;
            font-size: 13.5px;
            border-radius: 8px;
        }

        .merch-form-col textarea.textarea {
            padding: 10px 12px;
            font-size: 13.5px;
            border-radius: 8px;
            line-height: 1.5;
        }

        .btn-back-header:hover {
            color: var(--primary) !important;
            border-color: var(--primary) !important;
            background: var(--primary-soft, rgba(59, 130, 246, 0.08)) !important;
            transform: translateY(-1px);
        }

        .btn-secondary-merch {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-card);
            color: var(--t-base);
            border: 1px solid var(--border);
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .btn-secondary-merch:hover {
            background: var(--bg-hover);
            color: var(--primary);
            border-color: var(--primary);
        }

        /* ---------------------------------------------------------
                           TAB NAVIGATION BUTTONS
                        --------------------------------------------------------- */
        .merch-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-muted);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            user-select: none;
        }

        .merch-tab-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-soft, rgba(59, 130, 246, 0.06));
        }

        .merch-tab-btn.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 4px 14px var(--primary-ring, rgba(59, 130, 246, 0.28));
        }

        .merch-tab-btn .tab-badge {
            font-size: 10px;
            padding: 2px 7px;
            border-radius: 12px;
            background: var(--bg-muted);
            color: var(--t-muted);
            font-weight: 700;
        }

        .merch-tab-btn.active .tab-badge {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        /* ---------------------------------------------------------
                           CHOICE CARDS & PILLS
                        --------------------------------------------------------- */
        .choice-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 12px;
        }

        .choice-card {
            position: relative;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            padding: 14px 40px 14px 16px;
            cursor: pointer;
            background: var(--bg-card);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            user-select: none;
        }

        .choice-card::after {
            content: '';
            position: absolute;
            top: 14px;
            right: 14px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 1.5px solid var(--border);
            background: var(--bg-card);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10.5px;
            font-weight: 800;
            color: transparent;
            transition: all 0.2s ease;
        }

        .choice-card:hover {
            border-color: var(--primary);
            background: var(--bg-hover, rgba(59, 130, 246, 0.04));
            transform: translateY(-1px);
        }

        .choice-card.active {
            border-color: var(--primary);
            background: var(--primary-soft, rgba(59, 130, 246, 0.08));
            box-shadow: 0 4px 12px var(--primary-ring, rgba(59, 130, 246, 0.18));
        }

        .choice-card.active::after {
            content: '✓';
            border-color: var(--primary);
            background: var(--primary);
            color: #ffffff;
        }

        .choice-title {
            font-weight: 700;
            font-size: 13.5px;
            color: var(--t-base);
            line-height: 1.35;
            transition: color 0.15s ease;
        }

        .choice-card.active .choice-title {
            color: var(--primary);
        }

        /* Choice-style Addon Checkbox Cards (Match .choice-card) */
        .choice-check-card {
            display: block;
            margin: 0;
            cursor: pointer;
            user-select: none;
        }
        .choice-check-card input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .choice-check-card-body {
            position: relative;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            padding: 14px 44px 14px 16px;
            background: var(--bg-card);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .choice-check-card-text {
            flex: 1;
            min-width: 0;
        }
        .choice-check-indicator {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 1.5px solid var(--border);
            background: var(--bg-card);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10.5px;
            font-weight: 800;
            color: transparent;
            transition: all 0.2s ease;
        }
        .choice-check-card:hover .choice-check-card-body {
            border-color: var(--primary);
            background: var(--bg-hover, rgba(59, 130, 246, 0.04));
            transform: translateY(-1px);
        }
        .choice-check-card input[type="checkbox"]:checked + .choice-check-card-body {
            border-color: var(--primary);
            background: var(--primary-soft, rgba(59, 130, 246, 0.08));
            box-shadow: 0 4px 12px var(--primary-ring, rgba(59, 130, 246, 0.18));
        }
        .choice-check-card input[type="checkbox"]:checked + .choice-check-card-body .choice-title {
            color: var(--primary);
        }
        .choice-check-card input[type="checkbox"]:checked + .choice-check-card-body .choice-check-indicator {
            border-color: var(--primary);
            background: var(--primary);
            color: #ffffff;
        }
        .choice-check-card input[type="checkbox"]:checked + .choice-check-card-body .choice-check-indicator::after {
            content: '✓';
        }

        .choice-sub {
            font-size: 11.5px;
            color: var(--t-muted);
            margin-top: 4px;
            line-height: 1.4;
        }

        .choice-price {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            margin-top: 8px;
        }

        .choice-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-base);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            user-select: none;
        }

        .choice-pill input {
            display: none;
        }

        .choice-pill:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .choice-pill.active {
            border-color: var(--primary);
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 2px 8px var(--primary-ring, rgba(59, 130, 246, 0.28));
        }

        /* ---------------------------------------------------------
                           STEPPER & QUICK QUANTITY BUTTONS
                        --------------------------------------------------------- */
        .qty-btn {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            background: var(--bg-muted);
            color: var(--t-base);
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s;
        }

        .qty-btn:first-child {
            border-radius: 8px 0 0 8px;
        }

        .qty-btn:last-child {
            border-radius: 0 8px 8px 0;
        }

        .qty-btn:hover {
            background: var(--border);
            color: var(--primary);
        }

        .qty-input {
            width: 70px;
            height: 38px;
            text-align: center;
            border-radius: 0;
            border-left: none;
            border-right: none;
            font-weight: 700;
        }

        .quick-qty-group {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .quick-qty-btn {
            padding: 6px 11px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-muted);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .quick-qty-btn:hover {
            color: var(--primary);
            border-color: var(--primary);
        }

        .quick-qty-btn.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        /* ---------------------------------------------------------
                           STICKY SUMMARY CARD (SAFE STACKING BELOW TOPBAR)
                        --------------------------------------------------------- */
        .merch-sticky-card {
            position: static;
        }

        @media (min-width: 1081px) {
            .merch-sticky-card {
                position: sticky;
                top: 76px;
                z-index: 1;
            }
        }

        .summary-cat-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            background: var(--primary-soft, rgba(59, 130, 246, 0.12));
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 0;
        }

        .summary-row .row-label {
            color: var(--t-muted);
        }

        .summary-row .row-val {
            color: var(--t-base);
            font-weight: 500;
        }

        /* Tombol Detail Estimasi */
        .btn-detail-estimation {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            background: var(--primary);
            color: #ffffff;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px var(--primary-ring, rgba(59, 130, 246, 0.25));
        }

        .btn-detail-estimation:hover {
            opacity: 0.93;
            transform: translateY(-1px);
        }

        /* Tombol Salin WA */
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

        /* ---------------------------------------------------------
                                   MATRIKS DAFTAR HARGA & PAGINATION
                                   --------------------------------------------------------- */
        .badge-cat-indicator {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 6px;
            background: var(--primary-soft, rgba(59, 130, 246, 0.12));
            color: var(--primary);
            border: 1px solid var(--border);
        }

        .table th,
        .table td {
            padding: 11px 14px;
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr:hover {
            background: var(--primary-soft, rgba(59, 130, 246, 0.04));
        }

        .table tbody tr.row-active {
            background: var(--primary-soft, rgba(59, 130, 246, 0.08)) !important;
            border-left: 3.5px solid var(--primary);
        }

        .btn-table-pick {
            padding: 5px 12px;
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 6px;
            border: 1.5px solid var(--primary);
            background: transparent;
            color: var(--primary);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-table-pick:hover {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 2px 6px var(--primary-ring, rgba(59, 130, 246, 0.25));
        }

        .btn-page-nav {
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-base);
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-page-nav:hover:not(:disabled) {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--bg-hover);
        }

        .btn-page-nav.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        .btn-page-nav:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        /* ---------------------------------------------------------
                                   MODAL POPUP STYLES
                                   --------------------------------------------------------- */
        .modal-overlay {
            position: fixed !important;
            inset: 0 !important;
            display: none;
            align-items: center !important;
            justify-content: center !important;
            background: rgba(11, 17, 32, 0.75) !important;
            backdrop-filter: blur(4px) !important;
            z-index: 99999 !important;
            padding: 24px 16px !important;
            overflow-y: auto;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease !important;
        }

        .modal-overlay.is-open {
            display: flex !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        .modal-content-custom {
            background: var(--bg-card);
            color: var(--t-base);
            border: 1px solid var(--border);
            border-radius: 12px;
            width: 100%;
            max-height: calc(100vh - 48px);
            max-height: calc(100dvh - 48px);
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            margin: auto 0;
        }

        .modal-head-custom {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--bg-card);
        }

        .modal-title-custom {
            margin: 2px 0 0;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--t-base);
        }

        .modal-close-btn {
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 18px;
            color: var(--t-muted);
            transition: color 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px;
            border-radius: 6px;
        }

        .modal-close-btn:hover {
            color: var(--t-base);
            background: var(--bg-hover);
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

        .printable-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid var(--border);
            padding-bottom: 16px;
            margin-bottom: 18px;
        }

        .printable-company-name {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: var(--primary);
            margin: 0;
        }

        .printable-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 18px;
        }

        @media (max-width: 640px) {
            .printable-info-grid {
                grid-template-columns: 1fr;
            }
        }

        .printable-info-box {
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg-muted);
            font-size: 12px;
            line-height: 1.6;
            color: var(--t-muted);
        }

        .printable-info-box strong {
            color: var(--t-base);
        }

        .printable-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
            margin-bottom: 18px;
        }

        .printable-table th {
            background: var(--bg-muted);
            color: var(--t-base);
            font-weight: 700;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 10px 12px;
        }

        .printable-table td {
            border-bottom: 1px solid var(--border);
            padding: 10px 12px;
            color: var(--t-base);
        }

        /* ---------------------------------------------------------
                                   PRINT STYLES
                                   --------------------------------------------------------- */
        @media print {
            body * {
                visibility: hidden !important;
            }

            #modalMerchandiseDetail,
            #modalMerchandiseDetail * {
                visibility: visible !important;
            }

            #modalMerchandiseDetail {
                position: absolute !important;
                inset: 0 !important;
                background: #ffffff !important;
                padding: 0 !important;
                display: block !important;
                opacity: 1 !important;
            }

            .modal-content-custom {
                border: none !important;
                box-shadow: none !important;
                max-height: none !important;
                background: #ffffff !important;
                color: #000000 !important;
            }

            .modal-head-custom,
            .modal-foot-custom {
                display: none !important;
            }

            #printableMerchArea {
                padding: 0 !important;
                color: #0f172a !important;
            }

            .printable-company-name {
                color: #1e40af !important;
            }

            .printable-info-box {
                background: #f8fafc !important;
                border-color: #cbd5e1 !important;
                color: #334155 !important;
            }

            .printable-info-box strong {
                color: #0f172a !important;
            }

            .printable-table th {
                background: #f1f5f9 !important;
                color: #0f172a !important;
            }

            .printable-table td {
                color: #0f172a !important;
            }
        }

        /* ---------------------------------------------------------
                           TOAST NOTIFICATION (COPY SUCCESS)
                           --------------------------------------------------------- */
        .merch-toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 1000000;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .merch-toast {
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

        .merch-toast.is-show {
            transform: translateX(0);
            opacity: 1;
        }

        .merch-toast-icon {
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

        .merch-toast-content {
            flex: 1;
        }

        .merch-toast-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--t-base);
            margin: 0 0 3px;
        }

        .merch-toast-desc {
            font-size: 12px;
            color: var(--t-muted);
            margin: 0;
            line-height: 1.45;
        }

        .merch-toast-close {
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

        .merch-toast-close:hover {
            color: var(--t-base);
            background: var(--bg-hover);
        }

        /* =========================================================
                           SELECT2 STYLING HARMONIZATION (IDENTICAL TO CALENDAR ESTIMATOR)
                        ========================================================== */
        /* Scope 100% width ONLY to the field select2 container, NEVER globally */
        .field>.select2-container,
        .field .select2-container--default {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
        }

        /* Scope compact width ONLY to table page-size select2 */
        .select2-sm-wrap>.select2-container,
        .select2-sm-wrap .select2-container--default {
            width: 85px !important;
            min-width: 85px !important;
        }

        /* Prevent Select2 dropdown container from causing horizontal overflow */
        .select2-container {
            max-width: 100vw !important;
            box-sizing: border-box !important;
        }

        .select2-container--default .select2-selection--single {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            height: 40px;
            display: flex;
            align-items: center;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: var(--t-base);
            padding-left: 12px;
            padding-right: 28px;
            font-size: 13.5px;
            line-height: 38px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
            right: 8px;
        }

        .select2-dropdown {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: var(--shadow-lg);
            z-index: 99999;
            box-sizing: border-box !important;
            max-width: 100vw !important;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            background-color: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--t-base);
            padding: 6px 10px;
            font-size: 13px;
            outline: none;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: var(--primary);
        }

        .select2-container--default .select2-results__option {
            color: var(--t-base);
            font-size: 13px;
            padding: 8px 12px;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: var(--primary);
            color: #ffffff;
        }

        .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: var(--bg-muted);
            color: var(--primary);
            font-weight: 600;
        }

        /* Compact Select2 Variant for Table Page-Size ("Baris") */
        .select2-sm-wrap .select2-container--default .select2-selection--single {
            height: 36px;
        }

        .select2-sm-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 34px;
            font-size: 12.5px;
            padding-left: 10px;
            padding-right: 24px;
        }

        .select2-sm-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 34px;
            right: 6px;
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

        /* Divider inside card */
        .form-module-divider {
            height: 1px;
            background: var(--border);
            margin: 20px 0;
        }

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

        /* =========================================================
                       MULTI-ITEM QUOTATION QUEUE & GLOBAL PRICING (DARK/LIGHT)
                    ========================================================= */
        .btn-add-queue {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            background: rgba(59, 130, 246, 0.12);
            color: var(--primary);
            border: 1.5px dashed rgba(59, 130, 246, 0.45);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-add-queue:hover {
            background: rgba(59, 130, 246, 0.2);
            border-color: var(--primary);
            transform: translateY(-1px);
        }

        .quote-queue-card {
            margin: 12px 0;
            padding: 12px;
            border-radius: 10px;
            background: var(--bg-muted);
            border: 1px solid var(--border);
        }

        .quote-queue-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed var(--border);
        }

        .quote-queue-title {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--t-base);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .quote-queue-count-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: rgba(59, 130, 246, 0.14);
            color: var(--primary);
        }

        .btn-clear-queue {
            background: transparent;
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #ef4444;
            border-radius: 6px;
            padding: 3px 8px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-clear-queue:hover {
            background: rgba(239, 68, 68, 0.12);
        }

        .quote-queue-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 240px;
            overflow-y: auto;
            padding-right: 2px;
            margin-bottom: 10px;
        }

        .quote-queue-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            background: var(--bg-card);
            border: 1px solid var(--border);
        }

        .quote-queue-item-info {
            flex: 1;
            min-width: 0;
        }

        .quote-queue-item-name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--t-base);
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .quote-queue-item-idx {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 10.5px;
            font-weight: 700;
            background: rgba(59, 130, 246, 0.14);
            color: var(--primary);
        }

        .quote-queue-item-spec {
            font-size: 11px;
            color: var(--t-muted);
            margin-top: 3px;
            line-height: 1.4;
        }

        .quote-queue-item-right {
            text-align: right;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }

        .quote-queue-item-price {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--primary);
            white-space: nowrap;
        }

        .btn-remove-queue-item {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--t-muted);
            width: 24px;
            height: 24px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-remove-queue-item:hover {
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.45);
            background: rgba(239, 68, 68, 0.1);
        }

        .global-pricing-controls {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .global-discount-pills {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
        }

        .global-discount-pill {
            cursor: pointer;
            margin: 0;
        }

        .global-discount-pill input[type="radio"] {
            display: none;
        }

        .global-discount-pill-body {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 6px 6px;
            border-radius: 7px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-muted);
            font-size: 11px;
            font-weight: 600;
            transition: all 0.15s ease;
            text-align: center;
        }

        .global-discount-pill input[type="radio"]:checked+.global-discount-pill-body {
            background: rgba(239, 68, 68, 0.12);
            border-color: rgba(239, 68, 68, 0.5);
            color: #ef4444;
        }

        .global-discount-value-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 7px 10px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .global-discount-value-row[hidden] {
            display: none !important;
        }

        .global-discount-input-group {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex: 1;
            max-width: 170px;
        }

        .global-discount-input-group .input {
            height: 30px;
            padding: 4px 8px;
            font-size: 12.5px;
            font-weight: 700;
            text-align: right;
        }

        .global-discount-unit {
            font-size: 12px;
            font-weight: 700;
            color: var(--t-muted);
            min-width: 22px;
        }

        .quote-queue-totals {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 12px;
        }

        .quote-queue-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--t-muted);
        }

        .quote-queue-total-row strong {
            color: var(--t-base);
        }

        .modal-table-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .modal-table-scroll .printable-table {
            min-width: 520px;
        }

        .confirm-items-scroll {
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: 130px;
            overflow-y: auto;
            margin-top: 6px;
        }

        .confirm-item-chip {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 6px 9px;
            border-radius: 7px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            font-size: 11.5px;
        }

        .confirm-item-chip-name {
            color: var(--t-base);
            font-weight: 600;
            text-align: left;
        }

        .confirm-item-chip-val {
            color: var(--primary);
            font-weight: 700;
            white-space: nowrap;
        }

        @media (max-width: 576px) {
            .global-discount-pills {
                grid-template-columns: 1fr;
            }
        }

        /* =========================================================
           RESPONSIVE MATRIX TOOLBAR, SEARCH & STICKY THEAD TABLE
        ========================================================= */
        .matrix-toolbar-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            width: auto;
            max-width: 100%;
        }

        .matrix-search-box {
            position: relative;
            display: flex;
            align-items: center;
            flex: 1 1 220px;
            min-width: 180px;
            height: 36px;
        }

        .matrix-search-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--t-muted);
            font-size: 12.5px;
            line-height: 1;
            pointer-events: none;
            z-index: 2;
        }

        .matrix-search-input {
            width: 100% !important;
            height: 36px !important;
            padding: 6px 30px 6px 34px !important;
            font-size: 12.5px !important;
            border-radius: 8px !important;
            margin: 0 !important;
        }

        .matrix-search-clear {
            display: none;
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            font-size: 15px;
            line-height: 1;
            color: var(--t-muted);
            cursor: pointer;
            padding: 2px 5px;
            z-index: 2;
        }

        .merch-matrix-table-wrap {
            width: 100%;
            max-width: 100%;
            overflow: auto;
            max-height: 60vh;
            -webkit-overflow-scrolling: touch;
        }

        .merch-matrix-table {
            width: max-content;
            min-width: 100%;
            border-collapse: separate !important;
            border-spacing: 0 !important;
            text-align: left;
            font-size: 13px;
            margin: 0;
        }

        #merchMatrixTableHead th {
            position: sticky !important;
            top: 0 !important;
            z-index: 15 !important;
            background-color: #1a2237 !important;
            background-image: none !important;
            color: var(--t-muted);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 12px 14px !important;
            border-bottom: 2px solid var(--border) !important;
            white-space: nowrap !important;
            vertical-align: middle;
        }

        :root[data-theme="light"] #merchMatrixTableHead th {
            background-color: #f1f5f9 !important;
            color: #475569;
        }

        #merchMatrixTableBody td {
            padding: 11px 14px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            vertical-align: middle;
        }

        #merchMatrixTableBody tr:last-child td {
            border-bottom: 0;
        }

        @media (max-width: 768px) {
            .matrix-toolbar-wrap {
                width: 100%;
            }
            .matrix-search-box {
                flex: 1 1 100%;
                min-width: 0;
            }
        }

        .card {
            padding: 0 !important;
        }
    </style>

    <div class="shell">

        <div data-shell-sidebar></div>

        <div class="main">

            <div data-shell-topbar></div>

            <main class="content">

                {{-- HERO --}}
                <section class="hero"
                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
                    <div class="hero-text" style="flex: 1; min-width: 280px;">
                        <span class="eyebrow" style="color: var(--primary); font-weight: 700; letter-spacing: 0.8px;">
                            ESTIMASI MERCHANDISE, IDENTITAS KORPORAT &amp; FORM ADMINISTRASI
                        </span>
                        <h1 class="hero-title" style="margin: 6px 0 8px; font-size: 1.75rem; font-weight: 800;">
                            Buat Estimasi Merchandise, Identitas &amp; Form Administrasi
                        </h1>
                        <p class="hero-sub" style="margin: 0; color: var(--t-muted); font-size: 13.5px; line-height: 1.5;">
                            Satu halaman terpadu untuk kalkulasi instan <strong>Merchandise &amp; Souvenir</strong> (Mug
                            Sublimasi, Plakat, Akrilik UV), <strong>Identitas Korporat</strong> (Tali Lanyard, Kartu ID
                            Card/KTA PVC, Name Tag), serta <strong>Form Administrasi</strong> (Buku Nota NCR &amp; HVS).
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin_home') }}" class="btn-back-header"
                            style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-card); color: var(--t-base); text-decoration: none; font-size: 13px; font-weight: 500; transition: all 0.2s;">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </section>

                {{-- =========================================================
                    TABS KATEGORI MERCHANDISE (4 KATEGORI UTAMA)
                ========================================================== --}}
                <div class="merch-tab-container" style="margin-bottom: 20px;">
                    <div class="merch-tabs-nav" style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <button type="button" class="merch-tab-btn active" data-tab="lanyard">
                            <span class="tab-label">Tali Lanyard &amp; ID Card</span>
                            <span class="tab-badge">24 Tier</span>
                        </button>
                        <button type="button" class="merch-tab-btn" data-tab="nametag">
                            <span class="tab-label">Papan Nama Dada (Name Tag)</span>
                            <span class="tab-badge">3 Varian</span>
                        </button>
                        <button type="button" class="merch-tab-btn" data-tab="plakat">
                            <span class="tab-label">Plakat Akrilik UV &amp; Kayu</span>
                            <span class="tab-badge">13 Tipe</span>
                        </button>
                        <button type="button" class="merch-tab-btn" data-tab="nota">
                            <span class="tab-label">Buku Nota (NCR &amp; HVS)</span>
                            <span class="tab-badge">11 Varian</span>
                        </button>
                        <button type="button" class="merch-tab-btn" data-tab="mug">
                            <span class="tab-label">Mug Sublimasi</span>
                            <span class="tab-badge">6 Tier</span>
                        </button>
                        <button type="button" class="merch-tab-btn" data-tab="pvccard">
                            <span class="tab-label">Kartu PVC (ID Card / KTA)</span>
                            <span class="tab-badge">7 Tier</span>
                        </button>
                        <button type="button" class="merch-tab-btn" data-tab="akrilikuv">
                            <span class="tab-label">Akrilik UV &amp; Gantungan Kunci</span>
                            <span class="tab-badge">4 Varian</span>
                        </button>
                    </div>
                </div>

                {{-- =========================================================
                    GRID ESTIMATOR: FORM (KIRI) & SUMMARY (KANAN)
                ========================================================== --}}
                <div class="merch-estimator-grid">

                    {{-- =========================================================
                        KOLOM KIRI: FORM ESTIMASI
                    ========================================================== --}}
                    <div class="merch-form-col">
                        <form id="merchEstimationForm" onsubmit="event.preventDefault();">
                            @csrf

                            {{-- =========================================================
                                1. INFORMASI PELANGGAN & LOKASI
                            ========================================================== --}}
                            <section class="card form-module-card">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">1</div>
                                        <div>
                                            <h3 class="form-module-title">Informasi Pelanggan &amp; Lokasi</h3>
                                            <p class="form-module-subtitle">Cabang operasional, sales PIC, dan data
                                                penawaran resmi Cetakia.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">
                                    <div class="form-grid"
                                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px;">

                                        {{-- Nama Pelanggan (Select2 Cetakia) --}}
                                        <div class="field">
                                            <label for="merch_customer_id" class="field-label">
                                                Nama Pelanggan (Cetakia) <span class="req">*</span>
                                            </label>
                                            <select id="merch_customer_id" name="customer_id" class="select"
                                                style="width: 100%;">
                                                <option value="">-- Pilih Pelanggan (Cetakia) --</option>
                                            </select>
                                            <input type="hidden" id="merch_customer_name" name="customer_name"
                                                value="">
                                        </div>

                                        {{-- Sales PIC (Cetakia) --}}
                                        <div class="field">
                                            <label for="cetakia_user_id" class="field-label">
                                                Sales PIC Penanggung Jawab <span class="req">*</span>
                                            </label>
                                            <select id="cetakia_user_id" name="user_id" class="select select2">
                                                <option value="">-- Pilih Sales PIC --</option>
                                                @foreach ($salesUsers ?? [] as $sales)
                                                    <option value="{{ $sales['id'] }}"
                                                        {{ $loop->first ? 'selected' : '' }}>
                                                        {{ $sales['name'] }} ({{ $sales['email'] ?? 'Sales' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Kontak WhatsApp --}}
                                        <div class="field">
                                            <label for="merch_customer_phone" class="field-label">
                                                No. WhatsApp / Telepon (Opsional)
                                            </label>
                                            <input type="text" id="merch_customer_phone" class="input"
                                                placeholder="Contoh: 081234567890">
                                        </div>

                                        {{-- Cabang Produksi --}}
                                        <div class="field">
                                            <label for="merch_location_id" class="field-label">
                                                Cabang Lokasi Layanan <span class="req">*</span>
                                            </label>
                                            <select id="merch_location_id" class="select select2" required>
                                                @foreach ($locations as $loc)
                                                    <option value="{{ $loc->id }}"
                                                        {{ $loop->first ? 'selected' : '' }}>
                                                        {{ $loc->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Syarat Pembayaran (Terms) --}}
                                        <div class="field">
                                            <label for="cetakia_terms" class="field-label">
                                                Syarat Pembayaran (Terms)
                                            </label>
                                            <select id="cetakia_terms" name="terms" class="select select2">
                                                <option value="0" selected>Cash / Tunai Langsung</option>
                                                <option value="7">Tempo 7 Hari</option>
                                                <option value="14">Tempo 14 Hari</option>
                                                <option value="30">Tempo 30 Hari</option>
                                            </select>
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
                                            <button type="button" id="btn_copy_bill_to_merch" class="btn-copy-address"
                                                title="Salin Alamat Penagihan ke Alamat Pengiriman">
                                                <i class="bi bi-copy"></i> Sama dgn Bill To
                                            </button>
                                        </div>

                                        <div class="form-grid"
                                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                                            <div class="field" style="margin-bottom: 0;">
                                                <label for="bill_to" class="field-label"
                                                    style="font-size: 12px; margin-bottom: 4px; color: var(--t-muted);">
                                                    Alamat Penagihan (Bill To) <span class="req"
                                                        style="color: #ef4444;">*</span>
                                                </label>
                                                <textarea id="bill_to" name="bill_to" rows="2" class="textarea address-textarea"
                                                    style="resize: vertical; min-height: 58px;" placeholder="Alamat penagihan pelanggan..."></textarea>
                                            </div>
                                            <div class="field" style="margin-bottom: 0;">
                                                <label for="ship_to" class="field-label"
                                                    style="font-size: 12px; margin-bottom: 4px; color: var(--t-muted);">
                                                    Alamat Pengiriman (Ship To) <span class="req"
                                                        style="color: #ef4444;">*</span>
                                                </label>
                                                <textarea id="ship_to" name="ship_to" rows="2" class="textarea address-textarea"
                                                    style="resize: vertical; min-height: 58px;" placeholder="Alamat pengiriman pesanan..."></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Masa Berlaku & Tanggal Penawaran (Cetakia Quotation) --}}
                                    <div class="form-grid"
                                        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px;">
                                        {{-- Tanggal Penawaran --}}
                                        <div class="field">
                                            <label for="quotation_date" class="field-label">
                                                Tanggal Penawaran
                                            </label>
                                            <input type="date" id="quotation_date" name="quotation_date"
                                                class="input" value="{{ date('Y-m-d') }}">
                                        </div>

                                        {{-- Masa Berlaku Penawaran (Expired) --}}
                                        <div class="field">
                                            <div
                                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                                <label for="quotation_expired" class="field-label"
                                                    style="margin-bottom: 0;">
                                                    Masa Berlaku Penawaran
                                                </label>
                                                <div style="display: flex; gap: 5px;">
                                                    <button type="button"
                                                        class="quote-preset-btn btn-expire-preset-merch" data-days="3"
                                                        title="Berlaku 3 Hari">+3 Hr</button>
                                                    <button type="button"
                                                        class="quote-preset-btn btn-expire-preset-merch" data-days="7"
                                                        title="Berlaku 7 Hari">+7 Hr</button>
                                                    <button type="button"
                                                        class="quote-preset-btn btn-expire-preset-merch" data-days="14"
                                                        title="Berlaku 14 Hari">+14 Hr</button>
                                                    <button type="button"
                                                        class="quote-preset-btn btn-expire-preset-merch active"
                                                        data-days="30" title="Berlaku 30 Hari">+30 Hr</button>
                                                </div>
                                            </div>
                                            <input type="date" id="quotation_expired" name="quotation_expired"
                                                class="input" value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                                        </div>
                                    </div>
                                </div>
                            </section>

                            {{-- =========================================================
                                2. PANEL SPESIFIKASI DINAMIS (BERDASARKAN TAB AKTIF)
                            ========================================================== --}}
                            <section class="card form-module-card">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">2</div>
                                        <div>
                                            <h3 class="form-module-title">Spesifikasi Produk Merchandise</h3>
                                            <p class="form-module-subtitle">Konfigurasi parameter teknis, material, dan
                                                kuantitas produk berdasarkan kategori aktif.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body" style="padding: 0;">

                                    {{-- A. PANEL TALI LANYARD & ID CARD --}}
                                    <div id="panelLanyard" class="tab-panel"
                                        style="display: block; padding: 20px 22px; border-bottom: 1px solid var(--border);">
                                        <div class="form-section-head" style="margin-bottom: 18px;">
                                            <span class="eyebrow"
                                                style="font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 6px;">
                                                <i class="bi bi-gear"></i> 2. SPESIFIKASI TALI LANYARD &amp; ID CARD
                                            </span>
                                        </div>

                                        {{-- Lebar Tali --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Pilihan Lebar Tali Lanyard <span
                                                    class="req">*</span></label>
                                            <div class="choice-cards-grid">
                                                <label class="choice-card active" id="cardLanyardWidth2cm">
                                                    <input type="radio" name="lanyard_width" value="2cm" checked
                                                        style="display:none;">
                                                    <div class="choice-title">Lebar 2.0 cm</div>
                                                    <div class="choice-sub">Standar kantor, instansi, &amp; event populer.
                                                    </div>
                                                </label>
                                                <label class="choice-card" id="cardLanyardWidth25cm">
                                                    <input type="radio" name="lanyard_width" value="2.5cm"
                                                        style="display:none;">
                                                    <div class="choice-title">Lebar 2.5 cm</div>
                                                    <div class="choice-sub">Ukuran lebar premium, desain teks &amp; logo
                                                        lebih
                                                        jelas.</div>
                                                </label>
                                            </div>
                                        </div>

                                        {{-- Kelengkapan Paket --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Kelengkapan Paket Cetak <span
                                                    class="req">*</span></label>
                                            <div class="choice-cards-grid">
                                                <label class="choice-card active" id="cardLanyardPkgSet">
                                                    <input type="radio" name="lanyard_package" value="set" checked
                                                        style="display:none;">
                                                    <div class="choice-title">1 Set Lengkap (Rekomendasi)</div>
                                                    <div class="choice-sub">Termasuk Tali Lanyard + Casing Holder + ID Card
                                                        PVC
                                                        Tebal. Siap pakai.</div>
                                                </label>
                                                <label class="choice-card" id="cardLanyardPkgTali">
                                                    <input type="radio" name="lanyard_package" value="tali"
                                                        style="display:none;">
                                                    <div class="choice-title">Hanya Tali Saja</div>
                                                    <div class="choice-sub">Tali Lanyard Printing 2 Sisi + Kait Besi Kokoh
                                                        +
                                                        Stopper Putar.</div>
                                                </label>
                                            </div>
                                        </div>

                                        {{-- Kuantitas & Quick Select --}}
                                        <div class="field">
                                            <label class="field-label">Jumlah Kuantitas Pesanan (Pcs) <span
                                                    class="req">*</span></label>
                                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                <div style="display: inline-flex; align-items: center;">
                                                    <button type="button" class="qty-btn"
                                                        id="btnLanyardQtyMinus">-</button>
                                                    <input type="number" id="lanyardQtyInput" class="input qty-input"
                                                        value="25" min="1" step="1">
                                                    <button type="button" class="qty-btn"
                                                        id="btnLanyardQtyPlus">+</button>
                                                </div>
                                                <div class="quick-qty-group">
                                                    <button type="button" class="quick-qty-btn" data-qty="5">5
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="10">10
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn active" data-qty="25">25
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="50">50
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="100">100
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="200">&gt; 100
                                                        pcs</button>
                                                </div>
                                            </div>
                                            <small class="field-help" style="margin-top: 2px;">
                                                Harga otomatis berpindah ke tier kuantitas resmi (1-4 pcs, 5-12 pcs, 13-25
                                                pcs, 26-50 pcs, 51-100 pcs, &gt;100 pcs).
                                            </small>
                                        </div>
                                    </div>

                                    {{-- B. PANEL PAPAN NAMA DADA (NAME TAG) --}}
                                    <div id="panelNametag" class="tab-panel"
                                        style="display: none; padding: 20px 22px; border-bottom: 1px solid var(--border);">
                                        <div class="form-section-head" style="margin-bottom: 18px;">
                                            <span class="eyebrow"
                                                style="font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 6px;">
                                                <i class="bi bi-tag"></i> 2. SPESIFIKASI PAPAN NAMA DADA (NAME TAG)
                                            </span>
                                        </div>

                                        {{-- Tipe Finishing Name Tag --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Varian Lapisan &amp; Finishing Papan Nama <span
                                                    class="req">*</span></label>
                                            <div class="choice-cards-grid">
                                                <label class="choice-card" id="cardNametagBiasa">
                                                    <input type="radio" name="nametag_type" value="biasa"
                                                        style="display:none;">
                                                    <div class="choice-title">Papan Nama Biasa</div>
                                                    <div class="choice-sub">Akrilik standar tanpa lapisan resin cembung.
                                                    </div>
                                                    <div class="choice-price">Rp 25.000 / pcs</div>
                                                </label>
                                                <label class="choice-card active" id="cardNametagResin">
                                                    <input type="radio" name="nametag_type" value="resin" checked
                                                        style="display:none;">
                                                    <div class="choice-title">Papan Nama Resin</div>
                                                    <div class="choice-sub">Lapisan resin Lycal cembung jernih, mengkilap
                                                        &amp;
                                                        tahan gores.</div>
                                                    <div class="choice-price">Rp 35.000 / pcs</div>
                                                </label>
                                                <label class="choice-card" id="cardNametagResinEmas">
                                                    <input type="radio" name="nametag_type" value="resin_emas"
                                                        style="display:none;">
                                                    <div class="choice-title">Papan Nama Resin Emas</div>
                                                    <div class="choice-sub">Base plat kuningan / logam emas mewah + resin
                                                        cembung.</div>
                                                    <div class="choice-price">Rp 35.000 / pcs</div>
                                                </label>
                                            </div>
                                        </div>

                                        {{-- Jenis Pengait --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Model Pengait Belakang <span
                                                    class="req">*</span></label>
                                            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                                                <label class="choice-pill active" id="pillFastenerMagnet">
                                                    <input type="radio" name="nametag_fastener" value="magnet" checked>
                                                    <i class="bi bi-magnet me-1" style="margin-right: 10px;"></i> Magnet
                                                    Neodymium (Kuat &amp; Tidak
                                                    Merusak Baju)
                                                </label>
                                                <label class="choice-pill" id="pillFastenerPeniti">
                                                    <input type="radio" name="nametag_fastener" value="peniti">
                                                    <i class="bi bi-pin-angle me-1" style="margin-right: 10px;"></i>
                                                    Peniti Stainless Standar
                                                </label>
                                            </div>
                                        </div>

                                        {{-- Kuantitas Name Tag --}}
                                        <div class="field">
                                            <label class="field-label">Jumlah Pesanan (Pcs) <span
                                                    class="req">*</span></label>
                                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                <div style="display: inline-flex; align-items: center;">
                                                    <button type="button" class="qty-btn"
                                                        id="btnNametagQtyMinus">-</button>
                                                    <input type="number" id="nametagQtyInput" class="input qty-input"
                                                        value="10" min="1" step="1">
                                                    <button type="button" class="qty-btn"
                                                        id="btnNametagQtyPlus">+</button>
                                                </div>
                                                <div class="quick-qty-group">
                                                    <button type="button" class="quick-qty-btn" data-qty="1">1
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="5">5
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn active" data-qty="10">10
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="25">25
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="50">50
                                                        pcs</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- C. PANEL PLAKAT AKRILIK UV & KAYU --}}
                                    <div id="panelPlakat" class="tab-panel"
                                        style="display: none; padding: 20px 22px; border-bottom: 1px solid var(--border);">
                                        <div class="form-section-head" style="margin-bottom: 18px;">
                                            <span class="eyebrow"
                                                style="font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 6px;">
                                                <i class="bi bi-trophy"></i> 2. SPESIFIKASI PLAKAT AKRILIK UV &amp; KAYU
                                            </span>
                                        </div>

                                        {{-- Bahan Plakat --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Pilihan Bahan Dasar Plakat <span
                                                    class="req">*</span></label>
                                            <div class="choice-cards-grid">
                                                <label class="choice-card active" id="cardPlakatMatAkrilik">
                                                    <input type="radio" name="plakat_material" value="akrilik" checked
                                                        style="display:none;">
                                                    <div class="choice-title">Plakat Akrilik UV (20x15 cm)</div>
                                                    <div class="choice-sub">Cetak flatbed UV Resolusi Tinggi, tajam &amp;
                                                        tahan
                                                        luntur.</div>
                                                </label>
                                                <label class="choice-card" id="cardPlakatMatKayu">
                                                    <input type="radio" name="plakat_material" value="kayu"
                                                        style="display:none;">
                                                    <div class="choice-title">Plakat Kayu (+ Box Beludru)</div>
                                                    <div class="choice-sub">Kayu solid ukir mewah, pelat logam
                                                        kuningan/akrilik, bonus box beludru.</div>
                                                    <div class="choice-price">Rp 200.000 / pcs</div>
                                                </label>
                                            </div>
                                        </div>

                                        {{-- Sub-opsi Khusus Akrilik --}}
                                        <div id="plakatAkrilikOptions"
                                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 20px;">

                                            {{-- Ketebalan Akrilik --}}
                                            <div class="field">
                                                <label class="field-label">Ketebalan Akrilik <span
                                                        class="req">*</span></label>
                                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                    <label class="choice-pill" id="pillPlakatThk2mm">
                                                        <input type="radio" name="plakat_thickness" value="2mm"> 2
                                                        mm
                                                    </label>
                                                    <label class="choice-pill active" id="pillPlakatThk3mm">
                                                        <input type="radio" name="plakat_thickness" value="3mm"
                                                            checked>
                                                        3 mm
                                                    </label>
                                                    <label class="choice-pill" id="pillPlakatThk5mm">
                                                        <input type="radio" name="plakat_thickness" value="5mm"> 5
                                                        mm
                                                    </label>
                                                    <label class="choice-pill" id="pillPlakatThk1cm">
                                                        <input type="radio" name="plakat_thickness" value="1cm"> 1
                                                        cm
                                                        (10mm)
                                                    </label>
                                                </div>
                                            </div>

                                            {{-- Jenis Dudukan (Base) --}}
                                            <div class="field">
                                                <label class="field-label">Jenis Kaki / Dudukan <span
                                                        class="req">*</span></label>
                                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                    <label class="choice-pill active" id="pillPlakatBaseAkrilik">
                                                        <input type="radio" name="plakat_base" value="akrilik" checked>
                                                        Dudukan Akrilik Bening
                                                    </label>
                                                    <label class="choice-pill" id="pillPlakatBaseHitam">
                                                        <input type="radio" name="plakat_base" value="hitam"> Dudukan
                                                        Hitam Elegan
                                                    </label>
                                                </div>
                                            </div>

                                            {{-- Kemasan Box Beludru --}}
                                            <div class="field">
                                                <label class="field-label">Kemasan Kotak (Box Beludru) <span
                                                        class="req">*</span></label>
                                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                    <label class="choice-pill active" id="pillPlakatWithBox">
                                                        <input type="radio" name="plakat_box" value="box" checked>
                                                        <i class="bi bi-box2 me-1" style="margin-right: 10px;"></i>
                                                        Termasuk Box Beludru
                                                    </label>
                                                    <label class="choice-pill" id="pillPlakatNoBox">
                                                        <input type="radio" name="plakat_box" value="tanpa_box">
                                                        Tanpa Box (Plakat Saja)
                                                    </label>
                                                </div>
                                            </div>

                                        </div>

                                        {{-- Kuantitas & Biaya Desain --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Jumlah Pesanan (Pcs) <span
                                                    class="req">*</span></label>
                                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                <div style="display: inline-flex; align-items: center;">
                                                    <button type="button" class="qty-btn"
                                                        id="btnPlakatQtyMinus">-</button>
                                                    <input type="number" id="plakatQtyInput" class="input qty-input"
                                                        value="1" min="1" step="1">
                                                    <button type="button" class="qty-btn"
                                                        id="btnPlakatQtyPlus">+</button>
                                                </div>
                                                <div class="quick-qty-group">
                                                    <button type="button" class="quick-qty-btn active" data-qty="1">1
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="3">3
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="5">5
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="10">10
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="20">20
                                                        pcs</button>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Opsi Desain --}}
                                        <label class="choice-check-card" for="checkPlakatDesign">
                                            <input type="checkbox" id="checkPlakatDesign">
                                            <div class="choice-check-card-body">
                                                <div class="choice-check-card-text">
                                                    <div class="choice-title">Tambah Jasa Desain / Setting Plakat (+ Rp 35.000)</div>
                                                    <div class="choice-sub">
                                                        Centang jika pemesan belum memiliki file vector/siap cetak dan
                                                        membutuhkan tim desainer membuat layout plakat.
                                                    </div>
                                                </div>
                                                <span class="choice-check-indicator" aria-hidden="true"></span>
                                            </div>
                                        </label>

                                    </div>

                                    {{-- D. PANEL BUKU NOTA (NCR & HVS) --}}
                                    <div id="panelNota" class="tab-panel"
                                        style="display: none; padding: 20px 22px; border-bottom: 1px solid var(--border);">
                                        <div class="form-section-head" style="margin-bottom: 18px;">
                                            <span class="eyebrow"
                                                style="font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 6px;">
                                                <i class="bi bi-journal-text"></i> 2. SPESIFIKASI BUKU NOTA (NCR &amp; HVS)
                                            </span>
                                        </div>

                                        {{-- Jenis Kertas --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Jenis Kertas Nota <span
                                                    class="req">*</span></label>
                                            <div class="choice-cards-grid">
                                                <label class="choice-card active" id="cardNotaPaperNcr">
                                                    <input type="radio" name="nota_paper" value="ncr" checked
                                                        style="display:none;">
                                                    <div class="choice-title">Kertas NCR Carbonless (50 Set)</div>
                                                    <div class="choice-sub">Tembus otomatis tanpa kertas karbon tambahan.
                                                        Isi
                                                        50 set per buku.</div>
                                                </label>
                                                <label class="choice-card" id="cardNotaPaperHvs">
                                                    <input type="radio" name="nota_paper" value="hvs"
                                                        style="display:none;">
                                                    <div class="choice-title">Kertas HVS Putih (100 Sheet)</div>
                                                    <div class="choice-sub">Kertas HVS putih standar 1 ply, tebal &amp;
                                                        bersih.
                                                        Isi 100 lembar per buku.</div>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="form-grid"
                                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 20px;">

                                            {{-- Jumlah Rangkap (Ply) --}}
                                            <div class="field">
                                                <label class="field-label">Jumlah Rangkap (Ply) <span
                                                        class="req">*</span></label>
                                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                    <label class="choice-pill" id="pillNotaPly1" style="display: none;">
                                                        <input type="radio" name="nota_ply" value="1"> 1 Ply (HVS)
                                                    </label>
                                                    <label class="choice-pill active" id="pillNotaPly2">
                                                        <input type="radio" name="nota_ply" value="2" checked> 2
                                                        Ply
                                                        (2 Rangkap)
                                                    </label>
                                                    <label class="choice-pill" id="pillNotaPly3">
                                                        <input type="radio" name="nota_ply" value="3"> 3 Ply (3
                                                        Rangkap)
                                                    </label>
                                                    <label class="choice-pill" id="pillNotaPly4">
                                                        <input type="radio" name="nota_ply" value="4"> 4 Ply (4
                                                        Rangkap)
                                                    </label>
                                                </div>
                                            </div>

                                            {{-- Jumlah Warna Tinta Cetak --}}
                                            <div class="field">
                                                <label class="field-label">Jumlah Warna Tinta Cetak <span
                                                        class="req">*</span></label>
                                                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                    <label class="choice-pill active" id="pillNotaInk1">
                                                        <input type="radio" name="nota_ink" value="1" checked> 1
                                                        Warna
                                                        Tinta
                                                    </label>
                                                    <label class="choice-pill" id="pillNotaInk2">
                                                        <input type="radio" name="nota_ink" value="2"> 2 Warna
                                                        Tinta
                                                    </label>
                                                    <label class="choice-pill" id="pillNotaInk3">
                                                        <input type="radio" name="nota_ink" value="3"> 3 Warna
                                                        Tinta
                                                    </label>
                                                </div>
                                            </div>

                                            {{-- Ukuran Buku Jadi --}}
                                            <div class="field">
                                                <label class="field-label" for="nota_size_select">Ukuran Buku Jadi (Per
                                                    Paket Rim) <span class="req">*</span></label>
                                                <select id="nota_size_select" class="select select2">
                                                    <option value="1/4" data-books="40" selected>1/4 Folio (10.5 x 16.5
                                                        cm)
                                                        - Dapat 40 Buku / rim</option>
                                                    <option value="1/3" data-books="30">1/3 Folio (10.8 x 21.5 cm) -
                                                        Dapat
                                                        30 Buku / rim</option>
                                                    <option value="1/2" data-books="20">1/2 Folio (16.5 x 21.5 cm) -
                                                        Dapat
                                                        20 Buku / rim</option>
                                                    <option value="1" data-books="10">1 Folio Penuh (21.5 x 33 cm) -
                                                        Dapat 10 Buku / rim</option>
                                                </select>
                                            </div>

                                        </div>

                                        {{-- Kuantitas Paket Rim --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Jumlah Paket Cetak (Rim Plano Folio) <span
                                                    class="req">*</span></label>
                                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                <div style="display: inline-flex; align-items: center;">
                                                    <button type="button" class="qty-btn"
                                                        id="btnNotaQtyMinus">-</button>
                                                    <input type="number" id="notaQtyInput" class="input qty-input"
                                                        value="1" min="1" step="1">
                                                    <button type="button" class="qty-btn" id="btnNotaQtyPlus">+</button>
                                                </div>
                                                <div class="quick-qty-group">
                                                    <button type="button" class="quick-qty-btn active" data-qty="1">1
                                                        Rim
                                                        (Paket)</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="2">2
                                                        Rim</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="3">3
                                                        Rim</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="5">5
                                                        Rim</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="10">10
                                                        Rim</button>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Opsi Nomorator & Jasa Desain Nota --}}
                                        <div style="display: flex; flex-direction: column; gap: 10px;">
                                            <label class="choice-check-card" for="checkNotaNumerator">
                                                <input type="checkbox" id="checkNotaNumerator" checked>
                                                <div class="choice-check-card-body">
                                                    <div class="choice-check-card-text">
                                                        <div class="choice-title">Tambah Nomorator Otomatis 6 Digit (Gratis / Standar)</div>
                                                        <div class="choice-sub">
                                                            Penomoran berurutan rapi di pojok nota (misal: No. 000001 s.d selesai).
                                                        </div>
                                                    </div>
                                                    <span class="choice-check-indicator" aria-hidden="true"></span>
                                                </div>
                                            </label>

                                            <label class="choice-check-card" for="checkNotaDesign">
                                                <input type="checkbox" id="checkNotaDesign">
                                                <div class="choice-check-card-body">
                                                    <div class="choice-check-card-text">
                                                        <div class="choice-title">Jasa Setting / Pembuatan Desain Form Nota (+ Rp 30.000)</div>
                                                        <div class="choice-sub">
                                                            Centang jika pemesan belum memiliki file layout nota dan butuh didesainkan oleh tim kami.
                                                        </div>
                                                    </div>
                                                    <span class="choice-check-indicator" aria-hidden="true"></span>
                                                </div>
                                            </label>
                                        </div>

                                    </div>

                                    {{-- E. PANEL MUG SUBLIMASI --}}
                                    <div id="panelMug" class="tab-panel"
                                        style="display: none; padding: 20px 22px; border-bottom: 1px solid var(--border);">
                                        <div class="form-section-head" style="margin-bottom: 18px;">
                                            <span class="eyebrow"
                                                style="font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 6px;">
                                                <i class="bi bi-cup-hot"></i> 5. SPESIFIKASI MUG SUBLIMASI
                                            </span>
                                            <p style="margin: 4px 0 0; font-size: 13px; color: var(--t-muted);">
                                                Mug keramik putih standar SNI (11 oz) dicetak sublimasi full color tahan
                                                cuci, mengkilap, dan anti luntur.
                                            </p>
                                        </div>

                                        {{-- Info Daftar Tier Mug --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Tingkatan Harga Grosir (Tier Pricelist)</label>
                                            <div
                                                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px;">
                                                <div class="tier-preview-card" data-tier-min="1" data-tier-max="5"
                                                    style="padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div style="font-size: 11px; font-weight: 700; color: var(--t-muted);">
                                                        1 – 5 pcs</div>
                                                    <div
                                                        style="font-size: 14px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 30.000</div>
                                                    <div style="font-size: 10.5px; color: var(--t-muted);">/ pcs</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="6" data-tier-max="10"
                                                    style="padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div style="font-size: 11px; font-weight: 700; color: var(--t-muted);">
                                                        6 – 10 pcs</div>
                                                    <div
                                                        style="font-size: 14px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 28.000</div>
                                                    <div style="font-size: 10.5px; color: var(--t-muted);">/ pcs</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="11" data-tier-max="20"
                                                    style="padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div style="font-size: 11px; font-weight: 700; color: var(--t-muted);">
                                                        11 – 20 pcs</div>
                                                    <div
                                                        style="font-size: 14px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 26.000</div>
                                                    <div style="font-size: 10.5px; color: var(--t-muted);">/ pcs</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="21" data-tier-max="30"
                                                    style="padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div style="font-size: 11px; font-weight: 700; color: var(--t-muted);">
                                                        21 – 30 pcs</div>
                                                    <div
                                                        style="font-size: 14px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 25.000</div>
                                                    <div style="font-size: 10.5px; color: var(--t-muted);">/ pcs</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="31" data-tier-max="50"
                                                    style="padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div style="font-size: 11px; font-weight: 700; color: var(--t-muted);">
                                                        31 – 50 pcs</div>
                                                    <div
                                                        style="font-size: 14px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 24.000</div>
                                                    <div style="font-size: 10.5px; color: var(--t-muted);">/ pcs</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="51"
                                                    data-tier-max="Infinity"
                                                    style="padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div style="font-size: 11px; font-weight: 700; color: var(--t-muted);">
                                                        > 50 pcs</div>
                                                    <div
                                                        style="font-size: 14px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 23.000</div>
                                                    <div style="font-size: 10.5px; color: var(--t-muted);">/ pcs</div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Kuantitas Pesanan Mug --}}
                                        <div class="field">
                                            <label class="field-label">Jumlah Pesanan Mug (Pcs) <span
                                                    class="req">*</span></label>
                                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                <div style="display: inline-flex; align-items: center;">
                                                    <button type="button" class="qty-btn" id="btnMugQtyMinus">-</button>
                                                    <input type="number" id="mugQtyInput" class="input qty-input"
                                                        value="12" min="1" step="1">
                                                    <button type="button" class="qty-btn" id="btnMugQtyPlus">+</button>
                                                </div>
                                                <div class="quick-qty-group">
                                                    <button type="button" class="quick-qty-btn" data-qty="1">1
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="6">6
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn active" data-qty="12">12
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="24">24
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="50">50
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="100">100
                                                        pcs</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- F. PANEL KARTU PVC (ID CARD / KTA) --}}
                                    <div id="panelPvcCard" class="tab-panel"
                                        style="display: none; padding: 20px 22px; border-bottom: 1px solid var(--border);">
                                        <div class="form-section-head" style="margin-bottom: 18px;">
                                            <span class="eyebrow"
                                                style="font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 6px;">
                                                <i class="bi bi-person-badge"></i> 6. SPESIFIKASI KARTU PVC (ID CARD / KTA)
                                            </span>
                                            <p style="margin: 4px 0 0; font-size: 13px; color: var(--t-muted);">
                                                Material kartu PVC seukuran kartu ATM (85.6 x 54 mm, tebal 0.76 mm). Cetak 2
                                                sisi full color, anti air &amp; tahan pudar.
                                            </p>
                                        </div>

                                        {{-- Info Daftar Tier PVC --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Tingkatan Harga Grosir (Tier Pricelist)</label>
                                            <div
                                                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 8px;">
                                                <div class="tier-preview-card" data-tier-min="1" data-tier-max="1"
                                                    style="padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div
                                                        style="font-size: 10.5px; font-weight: 700; color: var(--t-muted);">
                                                        1 pcs</div>
                                                    <div
                                                        style="font-size: 13px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 30.000</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="2" data-tier-max="5"
                                                    style="padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div
                                                        style="font-size: 10.5px; font-weight: 700; color: var(--t-muted);">
                                                        2 – 5 pcs</div>
                                                    <div
                                                        style="font-size: 13px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 20.000</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="6" data-tier-max="10"
                                                    style="padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div
                                                        style="font-size: 10.5px; font-weight: 700; color: var(--t-muted);">
                                                        6 – 10 pcs</div>
                                                    <div
                                                        style="font-size: 13px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 15.000</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="11" data-tier-max="50"
                                                    style="padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div
                                                        style="font-size: 10.5px; font-weight: 700; color: var(--t-muted);">
                                                        11 – 50 pcs</div>
                                                    <div
                                                        style="font-size: 13px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 10.000</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="51" data-tier-max="100"
                                                    style="padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div
                                                        style="font-size: 10.5px; font-weight: 700; color: var(--t-muted);">
                                                        51 – 100 pcs</div>
                                                    <div
                                                        style="font-size: 13px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 7.000</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="101" data-tier-max="300"
                                                    style="padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div
                                                        style="font-size: 10.5px; font-weight: 700; color: var(--t-muted);">
                                                        101 – 300</div>
                                                    <div
                                                        style="font-size: 13px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 5.000</div>
                                                </div>
                                                <div class="tier-preview-card" data-tier-min="301"
                                                    data-tier-max="Infinity"
                                                    style="padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); text-align: center;">
                                                    <div
                                                        style="font-size: 10.5px; font-weight: 700; color: var(--t-muted);">
                                                        > 300 pcs</div>
                                                    <div
                                                        style="font-size: 13px; font-weight: 700; color: #c2a857; margin-top: 2px;">
                                                        Rp 5.000</div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Kuantitas Pesanan Kartu PVC --}}
                                        <div class="field">
                                            <label class="field-label">Jumlah Pesanan Kartu PVC (Pcs) <span
                                                    class="req">*</span></label>
                                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                <div style="display: inline-flex; align-items: center;">
                                                    <button type="button" class="qty-btn"
                                                        id="btnPvcCardQtyMinus">-</button>
                                                    <input type="number" id="pvcCardQtyInput" class="input qty-input"
                                                        value="20" min="1" step="1">
                                                    <button type="button" class="qty-btn"
                                                        id="btnPvcCardQtyPlus">+</button>
                                                </div>
                                                <div class="quick-qty-group">
                                                    <button type="button" class="quick-qty-btn" data-qty="1">1
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="5">5
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn active" data-qty="20">20
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="50">50
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="100">100
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="300">300
                                                        pcs</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- G. PANEL AKRILIK UV & GANTUNGAN KUNCI --}}
                                    <div id="panelAkrilikUv" class="tab-panel"
                                        style="display: none; padding: 20px 22px; border-bottom: 1px solid var(--border);">
                                        <div class="form-section-head" style="margin-bottom: 18px;">
                                            <span class="eyebrow"
                                                style="font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 6px;">
                                                <i class="bi bi-gem"></i> 7. SPESIFIKASI AKRILIK UV &amp; GANTUNGAN KUNCI
                                            </span>
                                            <p style="margin: 4px 0 0; font-size: 13px; color: var(--t-muted);">
                                                Pilih varian Gantungan Kunci (Acrylic 1 Muka, Acrylic 2 Muka, atau Bahan Plastik) dengan harga bertahap, maupun Standee Mini Akrilik UV.
                                            </p>
                                        </div>

                                        {{-- Varian Produk Akrilik UV & Gantungan Kunci --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label">Pilihan Varian Produk <span
                                                    class="req">*</span></label>
                                            <div class="choice-cards-grid">
                                                <label class="choice-card active" id="cardAkrilikGantungan1Muka">
                                                    <input type="radio" name="akrilik_variant" value="gantungan_1muka"
                                                        checked style="display:none;">
                                                    <div class="choice-title">Gantungan Kunci Acrylic 1 Muka</div>
                                                    <div class="choice-sub">1 Muka 1 Lapis Akrilik Bening 2 mm · Min. Order 12 pcs (Tier 1–12 / 13–24 / 25–50+ pcs).</div>
                                                    <div class="choice-price">Rp 8.000 – Rp 8.500 / pcs</div>
                                                </label>
                                                <label class="choice-card" id="cardAkrilikGantungan2Muka">
                                                    <input type="radio" name="akrilik_variant" value="gantungan_2muka"
                                                        style="display:none;">
                                                    <div class="choice-title">Gantungan Kunci Acrylic 2 Muka</div>
                                                    <div class="choice-sub">2 Muka 1 Lapis Akrilik Bening 2 mm · Min. Order 12 pcs (Tier 1–12 / 13–24 / 25–50+ pcs).</div>
                                                    <div class="choice-price">Rp 8.500 – Rp 10.000 / pcs</div>
                                                </label>
                                                <label class="choice-card" id="cardAkrilikGantunganPlastik">
                                                    <input type="radio" name="akrilik_variant" value="gantungan_plastik"
                                                        style="display:none;">
                                                    <div class="choice-title">Gantungan Kunci Bahan Plastik</div>
                                                    <div class="choice-sub">Bahan Plastik Custom · Min. Order 12 pcs (Tier 1–12 / 13–24 / 25–50+ pcs).</div>
                                                    <div class="choice-price">Rp 6.500 – Rp 7.500 / pcs</div>
                                                </label>
                                                <label class="choice-card" id="cardAkrilikStandee">
                                                    <input type="radio" name="akrilik_variant" value="standee"
                                                        style="display:none;">
                                                    <div class="choice-title">Standee Mini Akrilik UV</div>
                                                    <div class="choice-sub">2 Muka 1 Lapis Akrilik Bening 3 mm + Dudukan Akrilik Mini Meja.</div>
                                                    <div class="choice-price">Rp 20.000 / pcs</div>
                                                </label>
                                            </div>
                                        </div>

                                        {{-- Kuantitas Pesanan Akrilik UV & Gantungan Kunci --}}
                                        <div class="field">
                                            <label class="field-label">Jumlah Pesanan (Pcs) <span
                                                    class="req">*</span></label>
                                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                <div style="display: inline-flex; align-items: center;">
                                                    <button type="button" class="qty-btn"
                                                        id="btnAkrilikUvQtyMinus">-</button>
                                                    <input type="number" id="akrilikUvQtyInput" class="input qty-input"
                                                        value="12" min="1" step="1">
                                                    <button type="button" class="qty-btn"
                                                        id="btnAkrilikUvQtyPlus">+</button>
                                                </div>
                                                <div class="quick-qty-group">
                                                    <button type="button" class="quick-qty-btn active" data-qty="12">12
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="13">13
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="24">24
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="25">25
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="50">50
                                                        pcs</button>
                                                    <button type="button" class="quick-qty-btn" data-qty="100">100
                                                        pcs</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </section>

                            {{-- =========================================================
                                3. CATATAN & AKSI
                            ========================================================== --}}
                            <section class="card form-module-card" style="margin-bottom: 24px;">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">3</div>
                                        <div>
                                            <h3 class="form-module-title">Catatan &amp; Aksi Formulir</h3>
                                            <p class="form-module-subtitle">Catatan produksi/instruksi khusus dan aksi
                                                formulir estimasi (Diskon &amp; PPN global ada di Ringkasan Estimasi).</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">
                                    {{-- Catatan Khusus Produksi / Penawaran --}}
                                    <div class="field" style="margin-bottom: 0;">
                                        <label class="field-label" for="merch_custom_notes">
                                            Catatan Produksi / Penawaran <span
                                                style="font-weight: 400; color: var(--t-muted); font-size: 11.5px;">(Opsional)</span>
                                        </label>
                                        <textarea id="merch_custom_notes" class="textarea" rows="2"
                                            placeholder="Catatan tambahan (contoh: warna tali biru BCA, logo di lanyard diulang setiap 5 cm, nomorator mulai dari 001501)..."
                                            style="width: 100%; min-height: 70px;"></textarea>
                                    </div>
                                </div>

                                {{-- Card Actions: Status, Reset & Batal --}}
                                <div class="form-actions"
                                    style="padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                    <span class="badge dot success" id="realtimeStatusBadge">
                                        <i class="bi bi-lightning-charge-fill" style="margin-right: 4px;"></i> Kalkulasi
                                        Otomatis Aktif
                                    </span>

                                    <div style="display: flex; gap: 8px;">
                                        <button type="button" id="btnResetMerchForm" class="btn btn--ghost">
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
                        KOLOM KANAN: LIVE SUMMARY HARGA (STICKY)
                    ========================================================== --}}
                    <div class="merch-summary-col">
                        <section class="card merch-sticky-card">

                            {{-- CARD HEAD DENGAN STYLE SELARAS --}}
                            <div class="card-head"
                                style="background: var(--bg-card); border-bottom: 1px solid var(--border); padding: 18px 22px; border-radius: 14px 14px 0 0; margin-bottom: 0;">
                                <div
                                    style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; width: 100%;">
                                    <div style="min-width: 0; max-width: 100%;">
                                        <span class="eyebrow"
                                            style="color: var(--primary); font-size: 11px; font-weight: 700; letter-spacing: 0.05em; display: block; white-space: normal; word-break: break-word; overflow-wrap: break-word;">
                                            HASIL KALKULASI ESTIMASI
                                        </span>
                                        <h3
                                            style="font-size: 1.15rem; font-weight: 700; color: var(--t-base); margin: 4px 0 0;">
                                            Ringkasan Estimasi
                                        </h3>
                                    </div>
                                    <span id="badgeMerchStatus"
                                        style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 20px; background: rgba(34, 197, 94, 0.15); color: #22c55e; font-size: 11px; font-weight: 600; flex-shrink: 0;">
                                        <i class="bi bi-check-circle-fill"></i> Terhitung
                                    </span>
                                </div>
                            </div>

                            <div class="card-body" style="padding: 20px 22px;">
                                {{-- Item Spesifikasi Terpilih --}}
                                <div
                                    style="margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px dashed var(--border);">
                                    <span id="summaryMerchCategoryBadge" class="summary-cat-badge">
                                        TALI LANYARD
                                    </span>
                                    <h3 id="summaryMerchProductTitle"
                                        style="font-size: 15px; font-weight: 700; color: var(--t-base); margin: 0 0 6px;">
                                        Lanyard 2.0 cm (1 Set Lengkap)
                                    </h3>
                                    <p id="summaryMerchSpecs"
                                        style="font-size: 12.5px; color: var(--t-muted); margin: 0; line-height: 1.4;">
                                        Paket: Tali Lanyard + Holder + Kartu PVC
                                    </p>
                                </div>

                                {{-- Rincian Biaya & Subtotal --}}
                                <div class="summary-breakdown-rows" style="font-size: 13px;">
                                    <div class="summary-row">
                                        <span class="row-label">Jumlah Pesanan:</span>
                                        <span id="summaryMerchQty" class="row-val font-semibold">25 pcs</span>
                                    </div>
                                    <div class="summary-row">
                                        <span class="row-label">Tier / Varian Aktif:</span>
                                        <span id="summaryMerchTier" class="row-val"
                                            style="color: var(--primary); font-weight: 600;">Tier: 13–25 pcs</span>
                                    </div>
                                    <div class="summary-row">
                                        <span id="summaryMerchUnitLabel" class="row-label">Harga Satuan:</span>
                                        <span id="summaryMerchUnitPrice" class="row-val">Rp 23.000 / pcs</span>
                                    </div>
                                    <div id="rowSummaryExtraFee" class="summary-row" style="display: none;">
                                        <span id="summaryMerchExtraLabel" class="row-label">Jasa Tambahan:</span>
                                        <span id="summaryMerchExtraFee" class="row-val">Rp 0</span>
                                    </div>
                                    <div class="summary-row"
                                        style="margin-top: 6px; padding-top: 8px; border-top: 1px dashed var(--border);">
                                        <span class="row-label" style="font-weight: 700; color: var(--t-base);">Subtotal
                                            Item Aktif:</span>
                                        <span id="summaryMerchActiveSubtotal" class="row-val"
                                            style="font-weight: 800; color: var(--primary);">Rp 575.000,00</span>
                                    </div>
                                </div>

                                {{-- TOMBOL TAMBAH KE DAFTAR ITEM PENAWARAN (MULTI-ITEM) --}}
                                <div style="margin: 12px 0 8px;">
                                    <button type="button" id="btnAddToQuotationQueue" class="btn-add-queue">
                                        <i class="bi bi-plus-circle-fill"></i>
                                        <span>Tambah ke Daftar Item Penawaran</span>
                                    </button>
                                    <div
                                        style="font-size: 11px; color: var(--t-muted); text-align: center; margin-top: 5px;">
                                        Untuk 1 item saja dapat langsung kirim. Gunakan tombol di atas untuk menggabungkan
                                        2+ item Merchandise dalam 1 quotation.
                                    </div>
                                </div>

                                {{-- PANEL DAFTAR ITEM PENAWARAN & KONTROL DISKON + PPN GLOBAL --}}
                                <div id="quotationQueueCard" class="quote-queue-card">
                                    <div id="quotationQueueListWrap" style="display: none;">
                                        <div class="quote-queue-header">
                                            <div class="quote-queue-title">
                                                <i class="bi bi-bag-check-fill" style="color: var(--primary);"></i>
                                                <span>Daftar Item Penawaran</span>
                                                <span id="quotationQueueCountBadge" class="quote-queue-count-badge">0
                                                    Item</span>
                                            </div>
                                            <button type="button" id="btnClearQuotationQueue" class="btn-clear-queue">
                                                <i class="bi bi-trash3"></i> Kosongkan
                                            </button>
                                        </div>

                                        <div id="quotationQueueList" class="quote-queue-list"></div>
                                    </div>

                                    {{-- PENGATURAN GLOBAL PENAWARAN: DISKON & PPN 11% --}}
                                    <div class="global-pricing-controls" id="globalPricingControls">
                                        <div
                                            style="font-size: 11px; font-weight: 700; color: var(--t-muted); text-transform: uppercase; letter-spacing: 0.4px;">
                                            Diskon &amp; Pajak Penawaran (Global)
                                        </div>

                                        {{-- Diskon Global --}}
                                        <div class="global-discount-pills" role="radiogroup"
                                            aria-label="Jenis Diskon Penawaran">
                                            <label class="global-discount-pill">
                                                <input type="radio" name="discount_type" value="none"
                                                    form="merchEstimationForm" checked>
                                                <span class="global-discount-pill-body">
                                                    <i class="bi bi-tag"></i>
                                                    <span>Tanpa Diskon</span>
                                                </span>
                                            </label>
                                            <label class="global-discount-pill">
                                                <input type="radio" name="discount_type" value="percentage"
                                                    form="merchEstimationForm">
                                                <span class="global-discount-pill-body">
                                                    <i class="bi bi-percent"></i>
                                                    <span>Persen (%)</span>
                                                </span>
                                            </label>
                                            <label class="global-discount-pill">
                                                <input type="radio" name="discount_type" value="nominal"
                                                    form="merchEstimationForm">
                                                <span class="global-discount-pill-body">
                                                    <i class="bi bi-cash-stack"></i>
                                                    <span>Nominal (Rp)</span>
                                                </span>
                                            </label>
                                        </div>

                                        <div id="discountValueField" class="global-discount-value-row" hidden>
                                            <label class="field-label" for="discount_value" id="discountValueLabel"
                                                style="font-size: 11.5px; margin: 0;">
                                                Nilai Diskon
                                            </label>
                                            <div class="global-discount-input-group" id="discountInputWrapper">
                                                <input id="discount_value" name="discount_value"
                                                    form="merchEstimationForm" class="input" type="text"
                                                    inputmode="decimal" placeholder="0" disabled>
                                                <span class="global-discount-unit" id="discountSuffix">%</span>
                                            </div>
                                        </div>

                                        {{-- Opsi PPN 11% (Global Quotation) --}}
                                        <div id="liveTaxToggleWrap"
                                            style="padding: 9px 12px; background: rgba(59, 130, 246, 0.08); border-radius: 8px; border: 1px solid rgba(59, 130, 246, 0.25); transition: all 0.2s ease;">
                                            <label for="tax_enabled_check"
                                                style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; user-select: none; margin: 0; width: 100%;">
                                                <span
                                                    style="font-size: 12.5px; font-weight: 600; color: var(--t-base); display: flex; align-items: center; gap: 7px;">
                                                    <i class="bi bi-receipt-cutoff"
                                                        style="color: #60a5fa; font-size: 14px;"></i>
                                                    <span>Kenakan PPN 11%</span>
                                                </span>
                                                <span class="ppn-toggle-switch">
                                                    <input type="checkbox" id="tax_enabled_check" name="tax_enabled"
                                                        value="1" form="merchEstimationForm">
                                                    <span class="ppn-toggle-slider"></span>
                                                </span>
                                            </label>

                                            <div id="liveTaxDetailsRow"
                                                style="display: none; margin-top: 7px; padding-top: 7px; border-top: 1px dashed rgba(59, 130, 246, 0.25); font-size: 11.5px;">
                                                <div
                                                    style="display: flex; justify-content: space-between; align-items: center; color: var(--t-muted);">
                                                    <span>Dasar Pengenaan Pajak (DPP):</span>
                                                    <span id="liveTaxBaseAmount" style="font-weight: 600;">Rp
                                                        0,00</span>
                                                </div>
                                                <div id="liveTaxPpnRow"
                                                    style="display: flex; justify-content: space-between; align-items: center; margin-top: 3px;">
                                                    <span style="color: #60a5fa; font-weight: 600;">PPN (11%):</span>
                                                    <strong id="liveTaxAmount"
                                                        style="color: #60a5fa; font-weight: 700;">+ Rp 0,00</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Ringkasan Total Mode Multi-Item --}}
                                    <div id="quotationQueueTotals" class="quote-queue-totals" style="display: none;">
                                        <div class="quote-queue-total-row">
                                            <span>Subtotal Gabungan (<span id="queueTotalSummaryText">0
                                                    Item</span>):</span>
                                            <strong id="queueSubtotalVal">Rp 0,00</strong>
                                        </div>
                                        <div class="quote-queue-total-row" id="queueDiscountRow"
                                            style="display: none; color: #ef4444;">
                                            <span style="color: #ef4444;">Diskon Global (<span
                                                    id="queueDiscountLabel">-</span>):</span>
                                            <strong id="queueDiscountVal" style="color: #ef4444;">- Rp 0,00</strong>
                                        </div>
                                        <div class="quote-queue-total-row" id="queueTaxRow" style="display: none;">
                                            <span style="color: #60a5fa;">PPN 11%:</span>
                                            <strong id="queueTaxVal" style="color: #60a5fa;">+ Rp 0,00</strong>
                                        </div>
                                    </div>

                                    {{-- Ringkasan Total Mode 1 Item --}}
                                    <div id="singleQuoteTotals" class="quote-queue-totals">
                                        <div class="quote-queue-total-row">
                                            <span>Subtotal Item:</span>
                                            <strong id="singleSubtotalVal">Rp 0,00</strong>
                                        </div>
                                        <div class="quote-queue-total-row" id="singleDiscountRow"
                                            style="display: none; color: #ef4444;">
                                            <span style="color: #ef4444;">Diskon (<span
                                                    id="singleDiscountLabel">-</span>):</span>
                                            <strong id="singleDiscountVal" style="color: #ef4444;">- Rp 0,00</strong>
                                        </div>
                                        <div class="quote-queue-total-row" id="singleTaxRow" style="display: none;">
                                            <span style="color: #60a5fa;">PPN 11%:</span>
                                            <strong id="singleTaxVal" style="color: #60a5fa;">+ Rp 0,00</strong>
                                        </div>
                                    </div>

                                    {{-- GRAND TOTAL PENAWARAN BOX --}}
                                    <div class="grand-total-box"
                                        style="margin-top: 10px; padding: 12px 14px; border-radius: 10px; background: var(--bg-card); border: 1px solid var(--border); text-align: center;">
                                        <span id="summaryGrandTotalLabel"
                                            style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--t-muted); display: block;">
                                            GRAND TOTAL PENAWARAN
                                        </span>
                                        <div id="summaryMerchGrandTotal"
                                            style="font-size: 1.75rem; font-weight: 800; color: var(--primary); margin: 4px 0 2px;">
                                            Rp 575.000,00
                                        </div>
                                        <small id="summaryMerchPerUnit"
                                            style="font-size: 12px; color: #10b981; font-weight: 600;">
                                            (Rp 23.000,00 / pcs)
                                        </small>
                                    </div>
                                </div>

                                {{-- Hidden legacy hook kept for safe compat --}}
                                <div id="liveDiscountWrap" style="display: none;">
                                    <s id="liveSubtotalPrice">Rp 0</s>
                                    <span id="liveDiscountDesc">-</span>
                                    <strong id="liveDiscountAmount">- Rp 0</strong>
                                </div>

                                {{-- TOMBOL AKSI ESTIMASI --}}
                                <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 12px;">
                                    {{-- Tombol Detail Estimasi (Membuka Modal Pop-up Rincian SPH) --}}
                                    <button type="button" id="btnOpenDetailEstimasiModal"
                                        class="btn-detail-estimation">
                                        <i class="bi bi-file-earmark-spreadsheet"></i>
                                        <span id="btnDetailEstimasiLabel">Detail Estimasi</span>
                                    </button>

                                    {{-- Tombol Salin WA --}}
                                    <button type="button" id="btnCopyWaQuotation" class="btn-action-wa">
                                        <i class="bi bi-whatsapp"></i>
                                        <span id="btnCopyWaLabel">Salin Penawaran WhatsApp</span>
                                    </button>

                                    {{-- Tombol Kirim ke Cetakia --}}
                                    <button type="button" id="btnSendToCetakia" class="btn"
                                        style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; font-size: 13.5px; font-weight: 700; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; border: none; border-radius: 9px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.35); transition: all 0.2s ease;">
                                        <i class="bi bi-cloud-arrow-up-fill" style="font-size: 16px;"></i>
                                        <span id="btnSendCetakiaLabel">Kirim Penawaran ke Cetakia</span>
                                    </button>
                                </div>
                            </div>
                        </section>
                    </div>

                </div>

                {{-- =========================================================
                    BAGIAN BAWAH: MATRIKS DAFTAR HARGA / PRICELIST LENGKAP
                ========================================================== --}}
                <div class="merch-matrix-col" style="margin-top: 24px;">
                    <section class="card merch-matrix-card">
                        <div class="card-head"
                            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; padding: 18px 22px; margin-bottom: 0; border-bottom: 1px solid var(--border);">
                            <div style="min-width: 0; max-width: 100%;">
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span class="eyebrow"
                                        style="color: var(--primary); font-weight: 700; white-space: normal; word-break: break-word; overflow-wrap: break-word; letter-spacing: 0.05em;">
                                        TABEL DAFTAR HARGA &amp; PRICELIST RESMI
                                    </span>
                                    <span id="matrixCategoryIndicatorBadge" class="badge-cat-indicator">
                                        Lanyard (24 Data)
                                    </span>
                                </div>
                                <h3 id="matrixHeaderTitle"
                                    style="font-size: 1.15rem; font-weight: 700; margin: 4px 0 0; color: var(--t-base);">
                                    Daftar Harga Tali Lanyard &amp; ID Card
                                </h3>
                                <p id="matrixHeaderSub"
                                    style="margin: 2px 0 0; font-size: 12.5px; color: var(--t-muted);">
                                    Tabel interaktif harga resmi. Klik <strong>"Pilih"</strong> pada baris tabel untuk
                                    langsung menerapkan spesifikasi ke formulir estimasi di atas.
                                </p>
                            </div>

                            {{-- TOOLBAR: CARI & ENTRIES PER PAGE --}}
                            <div class="matrix-toolbar-wrap">
                                <div class="select2-sm-wrap" style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                                    <span style="font-size: 12px; color: var(--t-muted); font-weight: 500;">Baris:</span>
                                    <select id="merchMatrixPageSize" class="select select2 select-sm"
                                        style="width: 85px;">
                                        <option value="5">5</option>
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                        <option value="all">Semua</option>
                                    </select>
                                </div>

                                <div class="matrix-search-box">
                                    <i class="bi bi-search matrix-search-icon" aria-hidden="true"></i>
                                    <input type="text" id="merchMatrixSearch" class="input matrix-search-input"
                                        placeholder="Cari varian, ketebalan, harga...">
                                    <button type="button" id="merchMatrixSearchClear" class="matrix-search-clear" aria-label="Hapus pencarian">&times;</button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body" style="padding: 0;">
                            <div class="merch-matrix-table-wrap">
                                <table class="table merch-matrix-table" id="merchMatrixTable">
                                    <thead id="merchMatrixTableHead">
                                        {{-- Header di-render dinamis via JS --}}
                                    </thead>
                                    <tbody id="merchMatrixTableBody">
                                        {{-- Baris di-render dinamis via JS --}}
                                    </tbody>
                                </table>
                            </div>

                            {{-- PAGINATION CONTROLS --}}
                            <div id="merchMatrixPaginationWrap"
                                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 14px 20px; border-top: 1px solid var(--border); background: var(--bg-card); border-radius: 0 0 12px 12px;">
                                <div id="merchMatrixPageInfo" style="font-size: 12.5px; color: var(--t-muted);">
                                    Menampilkan 0 dari 0 data
                                </div>
                                <div id="merchMatrixPagination" class="pagination-btn-group"
                                    style="display: flex; gap: 6px; align-items: center;">
                                    {{-- Tombol pagination dinamis --}}
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

            </main>

            <div data-shell-footer></div>
        </div>

    </div>

    {{-- =========================================================
        MODAL POPUP: DETAIL RINCIAN ESTIMASI & SURAT PENAWARAN (SPH)
    ========================================================== --}}
    <div class="modal-overlay" id="modalMerchandiseDetail">
        <div class="modal modal-content-custom" style="max-width: 820px;">

            {{-- MODAL HEAD --}}
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">PREVIEW PENAWARAN &amp;
                        DETAIL
                        ESTIMASI</span>
                    <h3 class="modal-title-custom">Detail Estimasi Merchandise, Identitas &amp; Form</h3>
                </div>
                <button type="button" id="btnCloseDetailModal" class="modal-close-btn" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            {{-- MODAL BODY (PRINTABLE AREA) --}}
            <div id="printableMerchArea" style="padding: 24px; overflow-y: auto; flex: 1;">
                <div class="printable-header">
                    <div>
                        <h2 class="printable-company-name">CIPTA GRAFIKA</h2>
                        <div style="font-size: 12px; color: var(--t-muted);">Printing Management System &middot; Estimator
                            Merchandise, Identitas &amp; Form Administrasi</div>
                    </div>
                    <div style="text-align: right; font-size: 12px; color: var(--t-muted);">
                        <div>Tanggal: <strong id="modalQuoteDate">{{ date('d/m/Y') }}</strong></div>
                        <div>Berlaku s/d: <strong
                                id="modalQuoteExpired">{{ date('d/m/Y', strtotime('+30 days')) }}</strong>
                        </div>
                        <div>Status: <strong style="color: #22c55e;">Estimasi Resmi</strong></div>
                    </div>
                </div>

                {{-- Customer & Production Info Grid --}}
                <div class="printable-info-grid">
                    <div class="printable-info-box">
                        <div
                            style="font-weight: 700; color: var(--t-base); margin-bottom: 6px; display: flex; align-items: center; gap: 5px;">
                            <i class="bi bi-person-fill"></i> INFORMASI PELANGGAN:
                        </div>
                        <div>Nama: <strong id="modalCustomerName">-</strong></div>
                        <div>Telepon / WA: <strong id="modalCustomerPhone">-</strong></div>
                        <div>Cabang / Lokasi: <strong id="modalCustomerLocation">-</strong></div>
                        <div id="modalNotesWrap"
                            style="display: none; margin-top: 6px; padding-top: 6px; border-top: 1px dashed var(--border);">
                            Catatan: <strong id="modalCustomerNotes">-</strong>
                        </div>
                    </div>

                    <div class="printable-info-box">
                        <div
                            style="font-weight: 700; color: var(--t-base); margin-bottom: 6px; display: flex; align-items: center; gap: 5px;">
                            <i class="bi bi-gear-fill"></i> SPESIFIKASI PRODUKSI:
                        </div>
                        <div>Kategori: <strong id="modalCategoryName">-</strong></div>
                        <div>Produk: <strong id="modalProductTitle">-</strong></div>
                        <div>Kuantitas: <strong id="modalQtyDisplay">-</strong></div>
                        <div>Spesifikasi: <strong id="modalSpecsDetail">-</strong></div>
                    </div>
                </div>

                {{-- Table Rincian Biaya Penawaran --}}
                <div class="modal-table-scroll">
                    <table class="printable-table">
                        <thead>
                            <tr>
                                <th style="padding: 10px 12px; text-align: left;">Item Deskripsi</th>
                                <th style="padding: 10px 12px; text-align: center;">Jumlah / Satuan</th>
                                <th style="padding: 10px 12px; text-align: right;">Harga Satuan</th>
                                <th style="padding: 10px 12px; text-align: right;">Total Harga</th>
                            </tr>
                        </thead>
                        <tbody id="modalQuoteTableBody">
                            <tr>
                                <td style="padding: 12px;">
                                    <strong id="modalTableItemName">Produk Merchandise</strong>
                                    <div id="modalTableItemSpecs"
                                        style="font-size: 11.5px; color: var(--t-muted); margin-top: 2px;">-</div>
                                </td>
                                <td id="modalTableItemQty" style="padding: 12px; text-align: center;">-</td>
                                <td id="modalTableItemUnitPrice" style="padding: 12px; text-align: right;">-</td>
                                <td id="modalTableItemSubtotal"
                                    style="padding: 12px; text-align: right; font-weight: 700;">
                                    -
                                </td>
                            </tr>
                            <tr id="modalTableExtraRow" style="display: none;">
                                <td style="padding: 10px 12px;">
                                    <strong id="modalTableExtraLabel">Jasa Tambahan</strong>
                                </td>
                                <td style="padding: 10px 12px; text-align: center;">1 Paket</td>
                                <td id="modalTableExtraUnitPrice" style="padding: 10px 12px; text-align: right;">-</td>
                                <td id="modalTableExtraSubtotal"
                                    style="padding: 10px 12px; text-align: right; font-weight: 700;">-</td>
                            </tr>
                            <tr id="modalTableDiscountRow" style="display: none;">
                                <td colspan="3"
                                    style="padding: 10px 12px; text-align: right; color: #ef4444; font-weight: 600;">
                                    Hemat Diskon (<span id="modalTableDiscountDesc">-</span>):
                                </td>
                                <td id="modalTableDiscountAmount"
                                    style="padding: 10px 12px; text-align: right; color: #ef4444; font-weight: 700;">- Rp
                                    0,00
                                </td>
                            </tr>
                            <tr id="modalTableTaxRow" style="display: none;">
                                <td colspan="3"
                                    style="padding: 10px 12px; text-align: right; color: #2563eb; font-weight: 600;">
                                    PPN (11%):
                                </td>
                                <td id="modalTableTaxAmount"
                                    style="padding: 10px 12px; text-align: right; color: #2563eb; font-weight: 700;">+ Rp
                                    0,00
                                </td>
                            </tr>
                        </tbody>
                        <tbody id="modalMultiItemRowsBody" style="display: none;"></tbody>
                        <tfoot>
                            <tr id="modalFootSubtotalRow" style="display: none;">
                                <th colspan="3"
                                    style="padding: 10px 12px; text-align: right; font-weight: 600; color: var(--t-muted);">
                                    Subtotal Penawaran:
                                </th>
                                <th id="modalFootSubtotalVal"
                                    style="padding: 10px 12px; text-align: right; font-weight: 700; color: var(--t-base);">
                                    Rp 0,00
                                </th>
                            </tr>
                            <tr id="modalFootDiscountRow" style="display: none;">
                                <th colspan="3"
                                    style="padding: 10px 12px; text-align: right; color: #ef4444; font-weight: 600;">
                                    Hemat Diskon (<span id="modalFootDiscountDesc">-</span>):
                                </th>
                                <th id="modalFootDiscountAmount"
                                    style="padding: 10px 12px; text-align: right; color: #ef4444; font-weight: 700;">
                                    - Rp 0,00
                                </th>
                            </tr>
                            <tr id="modalFootTaxRow" style="display: none;">
                                <th colspan="3"
                                    style="padding: 10px 12px; text-align: right; color: #2563eb; font-weight: 600;">
                                    PPN (11%):
                                </th>
                                <th id="modalFootTaxAmount"
                                    style="padding: 10px 12px; text-align: right; color: #2563eb; font-weight: 700;">
                                    + Rp 0,00
                                </th>
                            </tr>
                            <tr>
                                <th colspan="3"
                                    style="padding: 14px 12px; text-align: right; text-transform: uppercase;">
                                    TOTAL ESTIMASI HARGA:
                                </th>
                                <th id="modalGrandTotal"
                                    style="padding: 14px 12px; text-align: right; font-weight: 800; color: var(--primary); font-size: 1.25rem;">
                                    Rp 0
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div
                    style="font-size: 11px; color: var(--t-muted); border-top: 1px dashed var(--border); padding-top: 10px; line-height: 1.5;">
                    * Penawaran resmi berlaku selama masa berlaku yang ditentukan dari tanggal diterbitkan. Harga sudah
                    termasuk proses
                    cetak terstandar dan quality control Cipta Grafika.
                </div>
            </div>

            {{-- MODAL FOOT --}}
            <div class="modal-foot-custom">
                <button type="button" id="btnCancelDetailModal" class="btn btn-secondary-custom"
                    style="padding: 9px 16px; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-card); color: var(--t-base); font-size: 13px; font-weight: 600; cursor: pointer;">
                    Tutup
                </button>
                <button type="button" id="btnModalCopyWa"
                    style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; border: 1px solid #22c55e; background: rgba(34, 197, 94, 0.12); color: #22c55e; font-size: 13px; font-weight: 600; cursor: pointer;">
                    <i class="bi bi-whatsapp"></i> Salin WhatsApp
                </button>
                <button type="button" id="btnModalPrint" class="btn btn--primary"
                    style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; background: var(--primary); color: #ffffff; border: none; font-size: 13px; font-weight: 700; cursor: pointer;">
                    <i class="bi bi-printer"></i> Cetak SPH / PDF
                </button>
            </div>

        </div>
    </div>

    {{-- =========================================================
        MODAL: KONFIRMASI PENGIRIMAN KE CETAKIA (DEV MODE)
    ========================================================== --}}
    <div class="modal-overlay" id="modalCetakiaConfirm">
        <div class="modal modal-content-custom"
            style="max-width: 530px; border-radius: 16px; overflow: hidden; padding: 0; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);">
            {{-- HEADER DENGAN GRADASI BIRU-CYAN ELEGAN --}}
            <div
                style="background: linear-gradient(135deg, #1e3a8a 0%, #0284c7 100%); color: #fff; padding: 22px 24px; position: relative;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div
                            style="width: 44px; height: 44px; border-radius: 12px; background: rgba(255, 255, 255, 0.18); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                        </div>
                        <div>
                            <span class="badge"
                                style="background: rgba(255, 255, 255, 0.2); color: #fff; font-size: 11px; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 4px;">
                                CETAKIA &middot; INTEGRASI RESMI
                            </span>
                            <h3 style="margin: 0; font-size: 17.5px; font-weight: 700; color: #fff;">Konfirmasi Kirim
                                Penawaran</h3>
                        </div>
                    </div>
                    <button type="button" id="btnCloseConfirmModal" class="btn-modal-close-confirm"
                        aria-label="Tutup">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            {{-- BODY DENGAN RINGKASAN STRUKTUR RAPI --}}
            <div style="padding: 22px 24px; background: var(--bg-card); overflow-y: auto; flex: 1; min-height: 0;">
                <p style="margin: 0 0 16px; font-size: 13px; color: var(--t-muted); line-height: 1.5;">
                    Data penawaran merchandise akan dikirim dan dicatat sebagai draf transaksi resmi di sistem Cetakia.
                    Silakan periksa kembali rincian di bawah ini:
                </p>

                {{-- CARD DETAIL TRANSAKSI --}}
                <div
                    style="background: var(--bg-muted); border: 1px solid var(--border); border-radius: 12px; padding: 16px; margin-bottom: 16px;">
                    <div style="display: flex; flex-direction: column; gap: 11px; font-size: 13px;">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Pelanggan (Customer):</span>
                            <strong id="confirmCustomerName" style="color: var(--t-base); font-size: 13.5px;">-</strong>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Sales PIC:</span>
                            <strong id="confirmSalesName" style="color: var(--t-base); font-size: 13.5px;">-</strong>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted); white-space: nowrap;">Item &amp; Kuantiti:</span>
                            <div id="confirmItemDesc"
                                style="color: var(--t-base); font-weight: 600; text-align: right; max-width: 68%;">-</div>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Syarat Pembayaran:</span>
                            <span id="confirmTermsText" class="badge"
                                style="background: var(--bg-card); color: var(--t-base); border: 1px solid var(--border); font-size: 11.5px;">Cash
                                / Tunai</span>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Subtotal Item:</span>
                            <strong id="confirmSubtotalVal" style="color: var(--t-base);">Rp 0,00</strong>
                        </div>
                        <div id="confirmDiscountRow"
                            style="display: none; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Diskon (<span
                                    id="confirmDiscountLabel">-</span>):</span>
                            <span id="confirmDiscountText" style="font-weight: 600; color: #ef4444;">- Rp 0,00</span>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Pajak Pertambahan Nilai:</span>
                            <span id="confirmTaxText" style="font-weight: 600; color: #2563eb;">Non-PPN (0%)</span>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; padding-top: 2px;">
                            <span style="font-weight: 700; color: var(--t-base);">Grand Total Penawaran:</span>
                            <strong id="confirmGrandTotal" style="font-size: 16px; color: var(--primary);">Rp
                                0,00</strong>
                        </div>
                    </div>
                </div>

                {{-- INFO KETENTUAN DEV MODE --}}
                <div
                    style="display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; background: rgba(59, 130, 246, 0.08); border-radius: 10px; border: 1px solid rgba(59, 130, 246, 0.2); margin-bottom: 20px; font-size: 12px; color: var(--t-muted); line-height: 1.45;">
                    <i class="bi bi-shield-check"
                        style="color: #2563eb; font-size: 16px; margin-top: 1px; flex-shrink: 0;"></i>
                    <span>Penawaran akan dikirim ke API Cetakia Development dan tercatat sebagai Draf (Draft). Aman dan
                        tidak mengubah data master apapun.</span>
                </div>

                {{-- BUTTONS --}}
                <div style="display: flex; gap: 10px;">
                    <button type="button" id="btnCancelConfirmModal" class="btn"
                        style="flex: 1; padding: 12px 18px; font-size: 13.5px; font-weight: 600; background: var(--bg-muted); color: var(--t-base); border: 1.5px solid var(--border); border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <i class="bi bi-arrow-left"></i> Periksa Lagi
                    </button>
                    <button type="button" id="btnExecuteSendToCetakia" class="btn"
                        style="flex: 1.4; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 18px; font-size: 14px; font-weight: 700; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3); transition: all 0.2s ease;">
                        <i class="bi bi-send-fill"></i>
                        <span>Ya, Kirim Sekarang</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
        MODAL: NOTIFIKASI BERHASIL KIRIM KE CETAKIA
    ========================================================== --}}
    <div class="modal-overlay" id="modalCetakiaSuccess">
        <div class="modal modal-content-custom"
            style="max-width: 520px; text-align: center; padding: 0; overflow: hidden; border-radius: 14px;">
            <div
                style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; padding: 28px 24px 22px;">
                <div
                    style="width: 58px; height: 58px; background: rgba(255, 255, 255, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; font-size: 28px;">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h3 style="margin: 0 0 6px; font-size: 19px; font-weight: 700; color: #fff;">Quotation Berhasil Terkirim!
                </h3>
                <p style="margin: 0; font-size: 13px; opacity: 0.9;">Penawaran harga telah resmi tercatat di sistem
                    Cetakia.</p>
            </div>

            <div style="padding: 24px; text-align: left; overflow-y: auto; flex: 1; min-height: 0;">
                <div
                    style="background: var(--bg-muted); border: 1px solid var(--border); border-radius: 10px; padding: 14px 16px; margin-bottom: 18px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <span style="font-size: 12px; color: var(--t-muted);">Nomor Transaksi Resmi:</span>
                        <span class="badge"
                            style="background: rgba(16, 185, 129, 0.15); color: #059669; font-weight: 700; font-size: 11.5px;">201
                            Created</span>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <strong id="cetakiaSuccessCode"
                            style="font-size: 17px; letter-spacing: 0.5px; color: var(--t-base); font-family: monospace;">-</strong>
                        <button type="button" id="btnCopyCetakiaCode" class="btn btn--sm btn--ghost"
                            style="padding: 4px 10px; font-size: 12px; border: 1px solid var(--border); border-radius: 6px; cursor: pointer;">
                            <i class="bi bi-copy"></i> Salin
                        </button>
                    </div>
                </div>

                <div
                    style="font-size: 13px; display: flex; flex-direction: column; gap: 8px; color: var(--t-base); margin-bottom: 20px;">
                    <div id="wrapLocalEstimationCode" style="display: none; justify-content: space-between;">
                        <span style="color: var(--t-muted);">Kode Estimasi Lokal:</span>
                        <strong id="cetakiaSuccessLocalCode"
                            style="font-family: monospace; color: var(--primary);">-</strong>
                    </div>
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
                        <strong id="cetakiaSuccessGrandTotal" style="color: #059669; font-size: 14.5px;">Rp
                            0,00</strong>
                    </div>
                </div>

                <div style="margin-top: 10px;">
                    <button type="button" id="btnCloseCetakiaModal" class="btn"
                        style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 18px; font-size: 14px; font-weight: 700; background: var(--primary); color: #fff; border: none; border-radius: 10px; cursor: pointer; transition: all 0.2s ease;">
                        <span>Tutup &amp; Selesai</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
        JAVASCRIPT ESTIMATOR MERCHANDISE
    ========================================================== --}}
    @include('admin.estimation.partials.customer-select2')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Master Data dari Database
            const dbLanyardTiers = @json($lanyardTiers ?? []);
            const dbNameTagItems = @json($nameTagItems ?? []);
            const dbPlakatItems = @json($plakatItems ?? []);
            const dbNotaItems = @json($notaItems ?? []);
            const dbMugItems = @json($mugItems ?? []);
            const dbPvcCardItems = @json($pvcCardItems ?? []);
            const dbAkrilikUvItems = @json($akrilikUvItems ?? []);

            let activeTab = 'lanyard';
            let latestMerchCalculation = null;
            let pendingCetakiaPayload = null;
            let quotationQueue = [];
            let queueSeq = 0;

            const MERCH_PCS_UNIT_ID = '019b8a5f-0400-77c0-aeac-3f9eeaed8889';
            const MERCH_RIM_UNIT_ID = '019b8a5f-2942-7383-be6b-a7984193d8ab';

            function escapeHtmlMerch(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function formatRupiah(num) {
                const n = Number(num) || 0;
                return 'Rp ' + n.toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function readActiveGlobalDiscount(subtotal) {
                const discountType = document.querySelector('input[name="discount_type"]:checked')?.value || 'none';
                const discountRaw = ($('#discount_value').val() || '').replace(/\./g, '').replace(',', '.');
                const discountVal = parseFloat(discountRaw) || 0;
                let discAmt = 0;
                if (discountType === 'percentage') {
                    discAmt = Math.min(subtotal, Math.round(subtotal * (discountVal / 100)));
                } else if (discountType === 'nominal') {
                    discAmt = Math.min(subtotal, discountVal);
                }
                return {
                    rawType: discountType,
                    type: discountType === 'percentage' ? 'percent' : 'nominal',
                    value: discountVal,
                    amount: discAmt,
                    label: discountType === 'percentage' ? `${discountVal}%` : 'Nominal'
                };
            }

            function formatQueueUnitQtySummary(items) {
                let totalPcs = 0;
                let totalRim = 0;
                items.forEach(it => {
                    if (it.unitCode === 'rim') totalRim += Number(it.qty) || 0;
                    else totalPcs += Number(it.qty) || 0;
                });
                const parts = [];
                if (totalPcs > 0) parts.push(`${totalPcs.toLocaleString('id-ID')} pcs`);
                if (totalRim > 0) parts.push(`${totalRim.toLocaleString('id-ID')} Rim`);
                return parts.length > 0 ? parts.join(' + ') : '0 Item';
            }

            function buildMerchQueueItemFromCalc(r) {
                if (!r) return null;
                const isNota = (r.category === 'nota');
                const qty = Math.max(1, Number(r.qty) || 1);
                const lineAmount = Math.round((Number(r.subtotal) || 0) * 100) / 100;
                const effectiveUnitPrice = qty > 0 ? Math.round((lineAmount / qty) * 100) / 100 : lineAmount;
                const unitName = isNota ? 'Rim' : 'Pcs';
                const unitCode = isNota ? 'rim' : 'pcs';
                const unitId = isNota ? MERCH_RIM_UNIT_ID : MERCH_PCS_UNIT_ID;
                const unitSuffix = isNota ? ' Rim' : ' pcs';
                const itemName = (r.materialName || r.productName || 'Merchandise').trim();
                const cleanDesc = (r.itemDesc || '')
                    .replace(/[:：]/g, ' ')
                    .replace(/×/g, 'x')
                    .replace(/\s*·\s*/g, '_')
                    .replace(/\s*_\s*/g, '_')
                    .replace(/_+/g, '_')
                    .trim();

                return {
                    queueId: ++queueSeq,
                    category: r.category || 'lanyard',
                    categoryLabel: r.categoryLabel || 'MERCHANDISE',
                    productName: r.productName || itemName,
                    materialName: r.materialName || itemName,
                    itemName,
                    rawSpecs: r.itemDesc || '-',
                    itemDesc: cleanDesc,
                    qty,
                    unitName,
                    unitCode,
                    unitId,
                    unitSuffix,
                    baseUnitPrice: Number(r.unitPrice) || effectiveUnitPrice,
                    effectiveUnitPrice,
                    lineAmount,
                    technicalDetails: {
                        category: r.category || 'lanyard',
                        category_label: r.categoryLabel || 'MERCHANDISE',
                        product_name: r.productName || itemName,
                        material_name: r.materialName || itemName,
                        specs: r.itemDesc || '-',
                        qty,
                        unit: unitName
                    }
                };
            }

            function computeMerchQueueSummary() {
                const count = quotationQueue.length;
                const subTotal = Math.round(quotationQueue.reduce((sum, it) => sum + (Number(it.lineAmount) || 0),
                    0) * 100) / 100;
                const disc = readActiveGlobalDiscount(subTotal);
                const dpp = Math.max(0, Math.round((subTotal - disc.amount) * 100) / 100);
                const isTax = $('#tax_enabled_check').is(':checked');
                const taxAmount = isTax ? Math.round(dpp * 0.11) : 0;
                const grandTotal = dpp + taxAmount;
                const qtySummary = formatQueueUnitQtySummary(quotationQueue);

                return {
                    count,
                    items: quotationQueue,
                    subTotal,
                    discountType: disc.type,
                    rawDiscountType: disc.rawType,
                    discountValue: disc.value,
                    discountAmount: disc.amount,
                    discountLabel: disc.label,
                    dpp,
                    isTax,
                    taxAmount,
                    grandTotal,
                    qtySummary
                };
            }

            function toCetakiaMerchItemObject(qItem) {
                return {
                    type: 'product',
                    item: qItem.itemName,
                    category: qItem.categoryLabel,
                    material_name: qItem.materialName,
                    description: qItem.itemDesc,
                    qty: qItem.qty,
                    price: qItem.effectiveUnitPrice,
                    unit_id: qItem.unitId,
                    unit_name: qItem.unitName,
                    unit_code: qItem.unitCode,
                    amount: qItem.lineAmount,
                    technical_details: qItem.technicalDetails
                };
            }

            function renderMerchQueuePanel() {
                const listWrap = document.getElementById('quotationQueueListWrap');
                const listEl = document.getElementById('quotationQueueList');
                const multiTotals = document.getElementById('quotationQueueTotals');
                const singleTotals = document.getElementById('singleQuoteTotals');
                const isMulti = quotationQueue.length > 0;

                if (!isMulti) {
                    if (listWrap) listWrap.style.display = 'none';
                    if (listEl) listEl.innerHTML = '';
                    if (multiTotals) multiTotals.style.display = 'none';
                    if (singleTotals) singleTotals.style.display = 'flex';
                } else {
                    if (listWrap) listWrap.style.display = 'block';
                    if (multiTotals) multiTotals.style.display = 'flex';
                    if (singleTotals) singleTotals.style.display = 'none';

                    const badge = document.getElementById('quotationQueueCountBadge');
                    if (badge) badge.textContent = `${quotationQueue.length} Item`;

                    if (listEl) {
                        listEl.innerHTML = quotationQueue.map((it, idx) => `
                            <div class="quote-queue-item" data-queue-id="${it.queueId}">
                                <div class="quote-queue-item-info">
                                    <div class="quote-queue-item-name">
                                        <span class="quote-queue-item-idx">#${idx + 1}</span>
                                        <span>${escapeHtmlMerch(it.productName)}</span>
                                    </div>
                                    <div class="quote-queue-item-spec">
                                        ${escapeHtmlMerch(it.categoryLabel)} &middot; ${it.qty.toLocaleString('id-ID')}${it.unitSuffix} &middot; ${escapeHtmlMerch(it.rawSpecs)}
                                    </div>
                                </div>
                                <div class="quote-queue-item-right">
                                    <span class="quote-queue-item-price">${formatRupiah(it.lineAmount)}</span>
                                    <button type="button" class="btn-remove-queue-item" data-queue-id="${it.queueId}" title="Hapus item dari daftar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        `).join('');
                    }

                    const s = computeMerchQueueSummary();
                    const setTxt = (id, txt) => {
                        const el = document.getElementById(id);
                        if (el) el.textContent = txt;
                    };
                    setTxt('queueTotalSummaryText', `${s.count} Item · ${s.qtySummary}`);
                    setTxt('queueSubtotalVal', formatRupiah(s.subTotal));
                    const qDiscRow = document.getElementById('queueDiscountRow');
                    if (qDiscRow) {
                        if (s.discountAmount > 0) {
                            qDiscRow.style.display = 'flex';
                            setTxt('queueDiscountLabel', s.discountLabel || '-');
                            setTxt('queueDiscountVal', `- ${formatRupiah(s.discountAmount)}`);
                        } else {
                            qDiscRow.style.display = 'none';
                        }
                    }
                    const qTaxRow = document.getElementById('queueTaxRow');
                    if (qTaxRow) {
                        if (s.isTax) {
                            qTaxRow.style.display = 'flex';
                            setTxt('queueTaxVal', `+ ${formatRupiah(s.taxAmount)}`);
                        } else {
                            qTaxRow.style.display = 'none';
                        }
                    }
                }

                const countSuffix = isMulti ? ` (${quotationQueue.length} Item)` : '';
                const setBtnTxt = (id, txt) => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = txt;
                };
                setBtnTxt('btnDetailEstimasiLabel', `Detail Estimasi${countSuffix}`);
                setBtnTxt('btnCopyWaLabel', `Salin Penawaran WhatsApp${countSuffix}`);
                setBtnTxt('btnSendCetakiaLabel', `Kirim Penawaran ke Cetakia${countSuffix}`);
            }

            function addCurrentMerchItemToQueue() {
                if (!latestMerchCalculation) {
                    showNotificationToast('Belum Ada Estimasi',
                        'Silakan lengkapi spesifikasi produk terlebih dahulu.', 'warning');
                    return;
                }
                const item = buildMerchQueueItemFromCalc(latestMerchCalculation);
                if (!item) return;

                quotationQueue.push(item);
                calculateTaxAndTotal();
                showNotificationToast(
                    'Item Ditambahkan',
                    `${item.productName} (${item.qty.toLocaleString('id-ID')}${item.unitSuffix}) masuk ke Daftar Item Penawaran.`,
                    'success'
                );
            }

            // State Lanyard
            let lanyardWidth = '2cm';
            let lanyardPackage = 'set';
            let lanyardQty = 25;

            // State Nametag
            let nametagType = 'resin';
            let nametagFastener = 'magnet';
            let nametagQty = 10;

            // State Plakat
            let plakatMaterial = 'akrilik';
            let plakatThickness = '3mm';
            let plakatBase = 'akrilik';
            let plakatBox = 'box';
            let plakatQty = 1;
            let plakatDesignFee = false;

            // State Nota
            let notaPaper = 'ncr';
            let notaPly = 2;
            let notaInk = 1;
            let notaSize = '1/4';
            let notaBooksPerRim = 40;
            let notaRimQty = 1;
            let notaNumerator = true;
            let notaDesignFee = false;

            // State Mug Sublimasi
            let mugQty = 12;

            // State Kartu PVC
            let pvcCardQty = 20;

            // State Akrilik UV & Gantungan Kunci
            let akrilikVariant = 'gantungan_1muka';
            let akrilikUvQty = 12;

            function getAkrilikVariantKey(name) {
                const n = String(name || '').toLowerCase();
                if (n.includes('standee')) return 'standee';
                if (n.includes('plastik')) return 'gantungan_plastik';
                if (n.includes('1 muka')) return 'gantungan_1muka';
                return 'gantungan_2muka';
            }

            function resolveAkrilikUvTier(variantKey, qty) {
                const candidates = dbAkrilikUvItems.filter(i => getAkrilikVariantKey(i.name) === variantKey);
                if (!candidates.length) return dbAkrilikUvItems[0] || null;
                const q = Math.max(1, parseInt(qty, 10) || 1);
                return candidates.find(t => {
                    const min = parseInt(t.min_qty ?? 1, 10);
                    const max = (t.max_qty !== null && t.max_qty !== undefined && t.max_qty !== '') ? parseInt(t.max_qty, 10) : Infinity;
                    return q >= min && q <= max;
                }) || candidates[candidates.length - 1];
            }

            // State Pagination & Filter Matrix
            let matrixCurrentPage = 1;
            let matrixPageSize = 10;

            // Inisialisasi Select2 (Konsisten dengan Estimasi Kalender)
            if (typeof $ !== 'undefined' && $.fn.select2) {
                $('.field .select2').not('#merch_customer_id').select2({
                    width: '100%'
                });

                // Inisialisasi Customer Select2 dengan Infinite Scroll & Animasi Loading
                initCetakiaCustomerSelect2('#merch_customer_id', {
                    nameInputId: 'merch_customer_name'
                });

                $('#merchMatrixPageSize').select2({
                    width: '85px',
                    minimumResultsForSearch: -1
                });

                // Salin Bill To ke Ship To
                $('#btn_copy_bill_to_merch').on('click', function(e) {
                    e.preventDefault();
                    $('#ship_to').val($('#bill_to').val());
                });

                // Preset Masa Berlaku Penawaran
                $('.btn-expire-preset-merch').on('click', function(e) {
                    e.preventDefault();
                    $('.btn-expire-preset-merch').removeClass('active');
                    $(this).addClass('active');
                    const days = parseInt($(this).data('days')) || 30;
                    const baseDateVal = $('#quotation_date').val() || new Date().toISOString().split('T')[
                        0];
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
                        $('.btn-expire-preset-merch').removeClass('active');
                        $('.btn-expire-preset-merch[data-days="30"]').addClass('active');
                    }
                });

                $('#quotation_expired').on('input change', function() {
                    $('.btn-expire-preset-merch').removeClass('active');
                });

                // Toggle PPN 11% Listener
                $('#tax_enabled_check').on('change', function() {
                    calculateTaxAndTotal();
                });

                // Logika Diskon (Sama Persis dengan A3+ & Large Format)
                const discountRadios = document.querySelectorAll('input[name="discount_type"]');
                const discountValueField = document.getElementById('discountValueField');
                const discountValueInput = document.getElementById('discount_value');
                const discountSuffix = document.getElementById('discountSuffix');
                const discountValueLabel = document.getElementById('discountValueLabel');

                if (discountRadios.length) {
                    discountRadios.forEach(radio => {
                        radio.addEventListener('change', function() {
                            const type = this.value;
                            if (type === 'none') {
                                if (discountValueField) discountValueField.hidden = true;
                                if (discountValueInput) {
                                    discountValueInput.disabled = true;
                                    discountValueInput.value = '';
                                }
                            } else if (type === 'percentage') {
                                if (discountValueField) discountValueField.hidden = false;
                                if (discountValueInput) {
                                    discountValueInput.disabled = false;
                                    discountValueInput.value = '';
                                    discountValueInput.placeholder = 'Contoh: 10';
                                }
                                if (discountSuffix) discountSuffix.textContent = '%';
                                if (discountValueLabel) discountValueLabel.textContent =
                                    'Persentase Diskon';
                            } else if (type === 'nominal') {
                                if (discountValueField) discountValueField.hidden = false;
                                if (discountValueInput) {
                                    discountValueInput.disabled = false;
                                    discountValueInput.value = '';
                                    discountValueInput.placeholder = 'Contoh: 25.000';
                                }
                                if (discountSuffix) discountSuffix.textContent = 'Rp';
                                if (discountValueLabel) discountValueLabel.textContent =
                                    'Nominal Diskon';
                            }
                            calculateTaxAndTotal();
                        });
                    });
                }

                if (discountValueInput) {
                    discountValueInput.addEventListener('input', function() {
                        const selectedType = document.querySelector('input[name="discount_type"]:checked')
                            ?.value;

                        if (selectedType === 'percentage') {
                            let value = this.value.replace(/[^0-9.]/g, '');
                            const parts = value.split('.');
                            if (parts.length > 2) {
                                value = parts[0] + '.' + parts.slice(1).join('');
                            }
                            this.value = value;
                        }

                        if (selectedType === 'nominal') {
                            const rawValue = this.value.replace(/\D/g, '');
                            this.value = rawValue ?
                                new Intl.NumberFormat('id-ID', {
                                    maximumFractionDigits: 0
                                }).format(Number(rawValue)) :
                                '';
                        }
                        calculateTaxAndTotal();
                    });
                }
            } else {
                document.getElementById('merch_customer_id')?.addEventListener('change', function() {
                    const opt = this.options[this.selectedIndex];
                    const cNameInput = document.getElementById('merch_customer_name');
                    if (cNameInput) {
                        cNameInput.value = opt ? (opt.getAttribute('data-name') || '') : '';
                    }
                });
            }

            function formatRp(val) {
                return formatRupiah(val);
            }

            // 1. Tab Navigation
            const tabButtons = document.querySelectorAll('.merch-tab-btn');
            const tabPanels = {
                lanyard: document.getElementById('panelLanyard'),
                nametag: document.getElementById('panelNametag'),
                plakat: document.getElementById('panelPlakat'),
                nota: document.getElementById('panelNota'),
                mug: document.getElementById('panelMug'),
                pvccard: document.getElementById('panelPvcCard'),
                akrilikuv: document.getElementById('panelAkrilikUv')
            };

            tabButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const tab = this.getAttribute('data-tab');
                    activeTab = tab;

                    tabButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    Object.keys(tabPanels).forEach(k => {
                        if (tabPanels[k]) {
                            tabPanels[k].style.display = (k === tab) ? 'block' : 'none';
                        }
                    });

                    if (tab === 'nota' && typeof $ !== 'undefined' && $.fn.select2) {
                        $('#nota_size_select').trigger('change.select2');
                    }

                    matrixCurrentPage = 1;
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            // 2. Lanyard Event Handlers
            document.querySelectorAll('input[name="lanyard_width"]').forEach(r => {
                r.addEventListener('change', function() {
                    lanyardWidth = this.value;
                    document.querySelectorAll('#cardLanyardWidth2cm, #cardLanyardWidth25cm')
                        .forEach(c => c.classList.remove('active'));
                    this.closest('.choice-card').classList.add('active');
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            document.querySelectorAll('input[name="lanyard_package"]').forEach(r => {
                r.addEventListener('change', function() {
                    lanyardPackage = this.value;
                    document.querySelectorAll('#cardLanyardPkgSet, #cardLanyardPkgTali').forEach(
                        c => c.classList.remove('active'));
                    this.closest('.choice-card').classList.add('active');
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            const lanyardQtyInput = document.getElementById('lanyardQtyInput');
            if (lanyardQtyInput) {
                lanyardQtyInput.addEventListener('input', function() {
                    lanyardQty = Math.max(1, parseInt(this.value) || 1);
                    updateCalculation();
                    renderMatrixTable();
                });
            }
            document.getElementById('btnLanyardQtyMinus')?.addEventListener('click', function() {
                lanyardQty = Math.max(1, lanyardQty - 1);
                if (lanyardQtyInput) lanyardQtyInput.value = lanyardQty;
                updateCalculation();
                renderMatrixTable();
            });
            document.getElementById('btnLanyardQtyPlus')?.addEventListener('click', function() {
                lanyardQty += 1;
                if (lanyardQtyInput) lanyardQtyInput.value = lanyardQty;
                updateCalculation();
                renderMatrixTable();
            });
            document.querySelectorAll('#panelLanyard .quick-qty-btn').forEach(b => {
                b.addEventListener('click', function() {
                    document.querySelectorAll('#panelLanyard .quick-qty-btn').forEach(btn => btn
                        .classList.remove('active'));
                    this.classList.add('active');
                    lanyardQty = parseInt(this.getAttribute('data-qty'));
                    if (lanyardQtyInput) lanyardQtyInput.value = lanyardQty;
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            // 3. Nametag Event Handlers
            document.querySelectorAll('input[name="nametag_type"]').forEach(r => {
                r.addEventListener('change', function() {
                    nametagType = this.value;
                    document.querySelectorAll(
                        '#cardNametagBiasa, #cardNametagResin, #cardNametagResinEmas').forEach(
                        c => c.classList.remove('active'));
                    this.closest('.choice-card').classList.add('active');
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            document.querySelectorAll('input[name="nametag_fastener"]').forEach(r => {
                r.addEventListener('change', function() {
                    nametagFastener = this.value;
                    document.querySelectorAll('#pillFastenerMagnet, #pillFastenerPeniti').forEach(
                        c => c.classList.remove('active'));
                    this.closest('.choice-pill').classList.add('active');
                    updateCalculation();
                });
            });
            const nametagQtyInput = document.getElementById('nametagQtyInput');
            if (nametagQtyInput) {
                nametagQtyInput.addEventListener('input', function() {
                    nametagQty = Math.max(1, parseInt(this.value) || 1);
                    updateCalculation();
                });
            }
            document.getElementById('btnNametagQtyMinus')?.addEventListener('click', function() {
                nametagQty = Math.max(1, nametagQty - 1);
                if (nametagQtyInput) nametagQtyInput.value = nametagQty;
                updateCalculation();
            });
            document.getElementById('btnNametagQtyPlus')?.addEventListener('click', function() {
                nametagQty += 1;
                if (nametagQtyInput) nametagQtyInput.value = nametagQty;
                updateCalculation();
            });
            document.querySelectorAll('#panelNametag .quick-qty-btn').forEach(b => {
                b.addEventListener('click', function() {
                    document.querySelectorAll('#panelNametag .quick-qty-btn').forEach(btn => btn
                        .classList.remove('active'));
                    this.classList.add('active');
                    nametagQty = parseInt(this.getAttribute('data-qty'));
                    if (nametagQtyInput) nametagQtyInput.value = nametagQty;
                    updateCalculation();
                });
            });

            // 4. Plakat Event Handlers
            document.querySelectorAll('input[name="plakat_material"]').forEach(r => {
                r.addEventListener('change', function() {
                    plakatMaterial = this.value;
                    document.querySelectorAll('#cardPlakatMatAkrilik, #cardPlakatMatKayu').forEach(
                        c => c.classList.remove('active'));
                    this.closest('.choice-card').classList.add('active');
                    const akrilikOpts = document.getElementById('plakatAkrilikOptions');
                    if (akrilikOpts) {
                        akrilikOpts.style.display = (plakatMaterial === 'akrilik') ? 'grid' :
                            'none';
                    }
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            document.querySelectorAll('input[name="plakat_thickness"]').forEach(r => {
                r.addEventListener('change', function() {
                    plakatThickness = this.value;
                    document.querySelectorAll(
                        '#pillPlakatThk2mm, #pillPlakatThk3mm, #pillPlakatThk5mm, #pillPlakatThk1cm'
                    ).forEach(p => p.classList.remove('active'));
                    this.closest('.choice-pill').classList.add('active');
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            document.querySelectorAll('input[name="plakat_base"]').forEach(r => {
                r.addEventListener('change', function() {
                    plakatBase = this.value;
                    document.querySelectorAll('#pillPlakatBaseAkrilik, #pillPlakatBaseHitam')
                        .forEach(p => p.classList.remove('active'));
                    this.closest('.choice-pill').classList.add('active');
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            document.querySelectorAll('input[name="plakat_box"]').forEach(r => {
                r.addEventListener('change', function() {
                    plakatBox = this.value;
                    document.querySelectorAll('#pillPlakatWithBox, #pillPlakatNoBox').forEach(p => p
                        .classList.remove('active'));
                    this.closest('.choice-pill').classList.add('active');
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            const plakatQtyInput = document.getElementById('plakatQtyInput');
            if (plakatQtyInput) {
                plakatQtyInput.addEventListener('input', function() {
                    plakatQty = Math.max(1, parseInt(this.value) || 1);
                    updateCalculation();
                });
            }
            document.getElementById('btnPlakatQtyMinus')?.addEventListener('click', function() {
                plakatQty = Math.max(1, plakatQty - 1);
                if (plakatQtyInput) plakatQtyInput.value = plakatQty;
                updateCalculation();
            });
            document.getElementById('btnPlakatQtyPlus')?.addEventListener('click', function() {
                plakatQty += 1;
                if (plakatQtyInput) plakatQtyInput.value = plakatQty;
                updateCalculation();
            });
            document.querySelectorAll('#panelPlakat .quick-qty-btn').forEach(b => {
                b.addEventListener('click', function() {
                    document.querySelectorAll('#panelPlakat .quick-qty-btn').forEach(btn => btn
                        .classList.remove('active'));
                    this.classList.add('active');
                    plakatQty = parseInt(this.getAttribute('data-qty'));
                    if (plakatQtyInput) plakatQtyInput.value = plakatQty;
                    updateCalculation();
                });
            });

            document.getElementById('checkPlakatDesign')?.addEventListener('change', function() {
                plakatDesignFee = this.checked;
                updateCalculation();
            });

            // 5. Nota Event Handlers
            document.querySelectorAll('input[name="nota_paper"]').forEach(r => {
                r.addEventListener('change', function() {
                    notaPaper = this.value;
                    document.querySelectorAll('#cardNotaPaperNcr, #cardNotaPaperHvs').forEach(c => c
                        .classList.remove('active'));
                    this.closest('.choice-card').classList.add('active');

                    const pillPly1 = document.getElementById('pillNotaPly1');
                    const pillPly2 = document.getElementById('pillNotaPly2');
                    const pillPly3 = document.getElementById('pillNotaPly3');
                    const pillPly4 = document.getElementById('pillNotaPly4');
                    const pillInk3 = document.getElementById('pillNotaInk3');

                    if (notaPaper === 'hvs') {
                        if (pillPly1) pillPly1.style.display = 'inline-flex';
                        if (pillPly2) pillPly2.style.display = 'none';
                        if (pillPly3) pillPly3.style.display = 'none';
                        if (pillPly4) pillPly4.style.display = 'none';
                        if (pillInk3) pillInk3.style.display = 'none';
                        notaPly = 1;
                        if (notaInk === 3) notaInk = 1;
                        pillPly1?.classList.add('active');
                        document.querySelectorAll('#pillNotaPly2, #pillNotaPly3, #pillNotaPly4')
                            .forEach(p => p.classList.remove('active'));
                    } else {
                        if (pillPly1) pillPly1.style.display = 'none';
                        if (pillPly2) pillPly2.style.display = 'inline-flex';
                        if (pillPly3) pillPly3.style.display = 'inline-flex';
                        if (pillPly4) pillPly4.style.display = 'inline-flex';
                        if (pillInk3) pillInk3.style.display = 'inline-flex';
                        if (notaPly === 1) notaPly = 2;
                        document.querySelectorAll(
                                '#pillNotaPly1, #pillNotaPly2, #pillNotaPly3, #pillNotaPly4')
                            .forEach(p => p.classList.remove('active'));
                        document.getElementById('pillNotaPly' + notaPly)?.classList.add('active');
                    }

                    updateCalculation();
                    renderMatrixTable();
                });
            });

            document.querySelectorAll('input[name="nota_ply"]').forEach(r => {
                r.addEventListener('change', function() {
                    notaPly = parseInt(this.value);
                    document.querySelectorAll(
                        '#pillNotaPly1, #pillNotaPly2, #pillNotaPly3, #pillNotaPly4').forEach(
                        p => p.classList.remove('active'));
                    this.closest('.choice-pill').classList.add('active');
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            document.querySelectorAll('input[name="nota_ink"]').forEach(r => {
                r.addEventListener('change', function() {
                    notaInk = parseInt(this.value);
                    document.querySelectorAll('#pillNotaInk1, #pillNotaInk2, #pillNotaInk3')
                        .forEach(p => p.classList.remove('active'));
                    this.closest('.choice-pill').classList.add('active');
                    updateCalculation();
                    renderMatrixTable();
                });
            });

            function handleNotaSizeChange() {
                const sel = document.getElementById('nota_size_select');
                if (!sel) return;
                notaSize = sel.value;
                const opt = sel.options[sel.selectedIndex];
                notaBooksPerRim = parseInt(opt ? opt.getAttribute('data-books') : 40) || 40;
                updateCalculation();
            }

            if (typeof $ !== 'undefined' && $.fn.select2) {
                $('#nota_size_select').on('change.select2 change', handleNotaSizeChange);
            } else {
                document.getElementById('nota_size_select')?.addEventListener('change', handleNotaSizeChange);
            }

            const notaQtyInput = document.getElementById('notaQtyInput');
            if (notaQtyInput) {
                notaQtyInput.addEventListener('input', function() {
                    notaRimQty = Math.max(1, parseInt(this.value) || 1);
                    updateCalculation();
                });
            }
            document.getElementById('btnNotaQtyMinus')?.addEventListener('click', function() {
                notaRimQty = Math.max(1, notaRimQty - 1);
                if (notaQtyInput) notaQtyInput.value = notaRimQty;
                updateCalculation();
            });
            document.getElementById('btnNotaQtyPlus')?.addEventListener('click', function() {
                notaRimQty += 1;
                if (notaQtyInput) notaQtyInput.value = notaRimQty;
                updateCalculation();
            });
            document.querySelectorAll('#panelNota .quick-qty-btn').forEach(b => {
                b.addEventListener('click', function() {
                    document.querySelectorAll('#panelNota .quick-qty-btn').forEach(btn => btn
                        .classList.remove('active'));
                    this.classList.add('active');
                    notaRimQty = parseInt(this.getAttribute('data-qty'));
                    if (notaQtyInput) notaQtyInput.value = notaRimQty;
                    updateCalculation();
                });
            });

            document.getElementById('checkNotaNumerator')?.addEventListener('change', function() {
                notaNumerator = this.checked;
                updateCalculation();
            });
            document.getElementById('checkNotaDesign')?.addEventListener('change', function() {
                notaDesignFee = this.checked;
                updateCalculation();
            });

            // 5a. Mug Event Handlers
            const mugQtyInput = document.getElementById('mugQtyInput');
            if (mugQtyInput) {
                mugQtyInput.addEventListener('input', function() {
                    mugQty = Math.max(1, parseInt(this.value) || 1);
                    updateCalculation();
                });
            }
            document.getElementById('btnMugQtyMinus')?.addEventListener('click', function() {
                mugQty = Math.max(1, mugQty - 1);
                if (mugQtyInput) mugQtyInput.value = mugQty;
                updateCalculation();
            });
            document.getElementById('btnMugQtyPlus')?.addEventListener('click', function() {
                mugQty += 1;
                if (mugQtyInput) mugQtyInput.value = mugQty;
                updateCalculation();
            });
            document.querySelectorAll('#panelMug .quick-qty-btn').forEach(b => {
                b.addEventListener('click', function() {
                    document.querySelectorAll('#panelMug .quick-qty-btn').forEach(btn => btn
                        .classList.remove('active'));
                    this.classList.add('active');
                    mugQty = parseInt(this.getAttribute('data-qty'));
                    if (mugQtyInput) mugQtyInput.value = mugQty;
                    updateCalculation();
                });
            });

            // 5b. PVC Card Event Handlers
            const pvcCardQtyInput = document.getElementById('pvcCardQtyInput');
            if (pvcCardQtyInput) {
                pvcCardQtyInput.addEventListener('input', function() {
                    pvcCardQty = Math.max(1, parseInt(this.value) || 1);
                    updateCalculation();
                });
            }
            document.getElementById('btnPvcCardQtyMinus')?.addEventListener('click', function() {
                pvcCardQty = Math.max(1, pvcCardQty - 1);
                if (pvcCardQtyInput) pvcCardQtyInput.value = pvcCardQty;
                updateCalculation();
            });
            document.getElementById('btnPvcCardQtyPlus')?.addEventListener('click', function() {
                pvcCardQty += 1;
                if (pvcCardQtyInput) pvcCardQtyInput.value = pvcCardQty;
                updateCalculation();
            });
            document.querySelectorAll('#panelPvcCard .quick-qty-btn').forEach(b => {
                b.addEventListener('click', function() {
                    document.querySelectorAll('#panelPvcCard .quick-qty-btn').forEach(btn => btn
                        .classList.remove('active'));
                    this.classList.add('active');
                    pvcCardQty = parseInt(this.getAttribute('data-qty'));
                    if (pvcCardQtyInput) pvcCardQtyInput.value = pvcCardQty;
                    updateCalculation();
                });
            });

            // 5c. Akrilik UV Event Handlers
            document.querySelectorAll('input[name="akrilik_variant"]').forEach(r => {
                r.addEventListener('change', function() {
                    akrilikVariant = this.value;
                    document.querySelectorAll('#cardAkrilikGantungan2Muka, #cardAkrilikGantungan1Muka, #cardAkrilikGantunganPlastik, #cardAkrilikStandee').forEach(
                        c => c.classList.remove('active'));
                    this.closest('.choice-card')?.classList.add('active');
                    updateCalculation();
                    renderMatrixTable();
                });
            });
            const akrilikUvQtyInput = document.getElementById('akrilikUvQtyInput');
            if (akrilikUvQtyInput) {
                akrilikUvQtyInput.addEventListener('input', function() {
                    akrilikUvQty = Math.max(1, parseInt(this.value) || 1);
                    updateCalculation();
                });
            }
            document.getElementById('btnAkrilikUvQtyMinus')?.addEventListener('click', function() {
                akrilikUvQty = Math.max(1, akrilikUvQty - 1);
                if (akrilikUvQtyInput) akrilikUvQtyInput.value = akrilikUvQty;
                updateCalculation();
            });
            document.getElementById('btnAkrilikUvQtyPlus')?.addEventListener('click', function() {
                akrilikUvQty += 1;
                if (akrilikUvQtyInput) akrilikUvQtyInput.value = akrilikUvQty;
                updateCalculation();
            });
            document.querySelectorAll('#panelAkrilikUv .quick-qty-btn').forEach(b => {
                b.addEventListener('click', function() {
                    document.querySelectorAll('#panelAkrilikUv .quick-qty-btn').forEach(btn => btn
                        .classList.remove('active'));
                    this.classList.add('active');
                    akrilikUvQty = parseInt(this.getAttribute('data-qty'));
                    if (akrilikUvQtyInput) akrilikUvQtyInput.value = akrilikUvQty;
                    updateCalculation();
                });
            });

            // 6. Master Calculation Function
            function updateCalculation() {
                const categoryBadge = document.getElementById('summaryMerchCategoryBadge');
                const productTitle = document.getElementById('summaryMerchProductTitle');
                const specsDesc = document.getElementById('summaryMerchSpecs');
                const qtyVal = document.getElementById('summaryMerchQty');
                const tierVal = document.getElementById('summaryMerchTier');
                const unitPriceLabel = document.getElementById('summaryMerchUnitLabel');
                const unitPriceVal = document.getElementById('summaryMerchUnitPrice');
                const rowExtra = document.getElementById('rowSummaryExtraFee');
                const extraLabel = document.getElementById('summaryMerchExtraLabel');
                const extraVal = document.getElementById('summaryMerchExtraFee');
                const grandTotal = document.getElementById('summaryMerchGrandTotal');
                const perUnit = document.getElementById('summaryMerchPerUnit');

                let total = 0;
                let unit = 0;

                if (activeTab === 'lanyard') {
                    categoryBadge.textContent = 'TALI LANYARD';
                    const widthLabel = (lanyardWidth === '2cm') ? '2.0 cm' : '2.5 cm';
                    const pkgLabel = (lanyardPackage === 'set') ? '1 Set (Holder + ID Card PVC)' :
                        'Hanya Tali Saja';
                    productTitle.textContent = `Tali Lanyard ${widthLabel} (${pkgLabel})`;
                    specsDesc.textContent = `Lebar ${widthLabel} · Cetak 2 Sisi · Paket: ${pkgLabel}`;

                    // Cari tier
                    const tiers = dbLanyardTiers.filter(t => t.width_type === lanyardWidth && t.package_type ===
                        lanyardPackage);
                    let activeTier = tiers[0];
                    tiers.forEach(t => {
                        const min = parseInt(t.min_qty);
                        const max = t.max_qty !== null ? parseInt(t.max_qty) : Infinity;
                        if (lanyardQty >= min && lanyardQty <= max) {
                            activeTier = t;
                        }
                    });

                    unit = activeTier ? parseFloat(activeTier.price) : 20000;
                    total = unit * lanyardQty;

                    qtyVal.textContent = `${lanyardQty} pcs`;
                    tierVal.textContent = activeTier ? `Tier: ${activeTier.tier_label}` : '-';
                    unitPriceLabel.textContent = 'Harga Satuan:';
                    unitPriceVal.textContent = `${formatRp(unit)} / pcs`;
                    if (rowExtra) rowExtra.style.display = 'none';

                    grandTotal.textContent = formatRp(total);
                    perUnit.textContent = `(${formatRp(unit)} / pcs)`;

                } else if (activeTab === 'nametag') {
                    categoryBadge.textContent = 'PAPAN NAMA DADA';
                    const names = {
                        biasa: 'Papan Nama Biasa',
                        resin: 'Papan Nama Resin',
                        resin_emas: 'Papan Nama Resin Emas'
                    };
                    const fastenerLabel = (nametagFastener === 'magnet') ? 'Magnet Neodymium' : 'Peniti Stainless';
                    const item = dbNameTagItems.find(i => i.type_code === nametagType);

                    productTitle.textContent = item ? item.name : names[nametagType];
                    specsDesc.textContent = `Model Pengait: ${fastenerLabel} · ${item ? item.description : ''}`;

                    unit = item ? parseFloat(item.price) : 35000;
                    total = unit * nametagQty;

                    qtyVal.textContent = `${nametagQty} pcs`;
                    tierVal.textContent = `Pengait: ${fastenerLabel}`;
                    unitPriceLabel.textContent = 'Harga Satuan:';
                    unitPriceVal.textContent = `${formatRp(unit)} / pcs`;
                    if (rowExtra) rowExtra.style.display = 'none';

                    grandTotal.textContent = formatRp(total);
                    perUnit.textContent = `(${formatRp(unit)} / pcs)`;

                } else if (activeTab === 'plakat') {
                    categoryBadge.textContent = 'PLAKAT PENGHARGAAN';
                    let item = null;
                    if (plakatMaterial === 'kayu') {
                        item = dbPlakatItems.find(i => i.material_type === 'kayu');
                        productTitle.textContent = 'Plakat Kayu Solid (+ Box Beludru)';
                        specsDesc.textContent = 'Bahan Kayu Solid Ukir Mewah · Termasuk Box Beludru';
                    } else {
                        item = dbPlakatItems.find(i =>
                            i.material_type === 'akrilik' &&
                            i.thickness === plakatThickness &&
                            i.base_type === plakatBase &&
                            i.box_type === plakatBox
                        );
                        const thk = plakatThickness.toUpperCase();
                        const baseLbl = (plakatBase === 'hitam') ? 'Dudukan Hitam' : 'Dudukan Akrilik';
                        const boxLbl = (plakatBox === 'box') ? 'Termasuk Box (+ Box)' : 'Tanpa Box';
                        productTitle.textContent = `Plakat Akrilik ${thk} (${baseLbl})`;
                        specsDesc.textContent = `Tebal ${thk} · ${baseLbl} · Kemasan: ${boxLbl} · Ukuran 20x15 cm`;
                    }

                    unit = item ? parseFloat(item.price) : 210000;
                    const designExtra = plakatDesignFee ? 35000 : 0;
                    total = (unit * plakatQty) + designExtra;

                    qtyVal.textContent = `${plakatQty} pcs`;
                    tierVal.textContent = item ? item.dimensions || '20x15 cm' : '20x15 cm';
                    unitPriceLabel.textContent = 'Harga Satuan:';
                    unitPriceVal.textContent = `${formatRp(unit)} / pcs`;

                    if (rowExtra) {
                        if (plakatDesignFee) {
                            rowExtra.style.display = 'flex';
                            extraLabel.textContent = 'Jasa Desain:';
                            extraVal.textContent = formatRp(designExtra);
                        } else {
                            rowExtra.style.display = 'none';
                        }
                    }

                    grandTotal.textContent = formatRp(total);
                    perUnit.textContent = `(${formatRp(unit)} / pcs${plakatDesignFee ? ' + Desain' : ''})`;

                } else if (activeTab === 'nota') {
                    categoryBadge.textContent = 'BUKU NOTA FORM';
                    const paperLabel = (notaPaper === 'ncr') ? 'Kertas NCR Carbonless' : 'Kertas HVS Putih';
                    const item = dbNotaItems.find(i =>
                        i.paper_type === notaPaper &&
                        parseInt(i.ply_count) === notaPly &&
                        parseInt(i.ink_count) === notaInk
                    );

                    const sizeSelect = document.getElementById('nota_size_select');
                    const sizeText = sizeSelect ? sizeSelect.options[sizeSelect.selectedIndex].text.split(' - ')[
                        0] : '1/4 Folio';
                    productTitle.textContent = item ? item.name : `Nota ${paperLabel} ${notaPly} Ply`;
                    specsDesc.textContent =
                        `Ukuran Jadi: ${sizeText} · ${notaNumerator ? 'Nomorator Otomatis' : ''}`;

                    unit = item ? parseFloat(item.price) : 329000; // Harga per rim
                    const designExtra = notaDesignFee ? 30000 : 0;
                    total = (unit * notaRimQty) + designExtra;
                    const totalBooks = notaBooksPerRim * notaRimQty;
                    const perBook = totalBooks > 0 ? Math.round(total / totalBooks) : 0;

                    qtyVal.textContent = `${notaRimQty} Paket (${notaRimQty} Rim Plano) = ${totalBooks} Buku`;
                    tierVal.textContent = `${notaPly} Ply · ${notaInk} Tinta`;
                    unitPriceLabel.textContent = 'Harga Paket Rim:';
                    unitPriceVal.textContent = `${formatRp(unit)} / paket rim`;

                    if (rowExtra) {
                        if (notaDesignFee) {
                            rowExtra.style.display = 'flex';
                            extraLabel.textContent = 'Jasa Desain:';
                            extraVal.textContent = formatRp(designExtra);
                        } else {
                            rowExtra.style.display = 'none';
                        }
                    }

                    grandTotal.textContent = formatRp(total);
                    perUnit.textContent = `(~ ${formatRp(perBook)} / buku)`;

                } else if (activeTab === 'mug') {
                    categoryBadge.textContent = 'MUG SUBLIMASI';
                    productTitle.textContent = 'Mug Keramik Sublimasi SNI Full Color';

                    let activeTier = null;
                    dbMugItems.forEach(t => {
                        const min = parseInt(t.min_qty);
                        const max = t.max_qty !== null ? parseInt(t.max_qty) : Infinity;
                        if (mugQty >= min && mugQty <= max) {
                            activeTier = t;
                        }
                    });

                    unit = activeTier ? parseFloat(activeTier.price) : 25000;
                    total = unit * mugQty;

                    specsDesc.textContent =
                        `Keramik Putih Standar SNI (11 oz) · Sublimasi Full Color Tahan Cuci · Tier: ${activeTier?.tier_label || '-'}`;
                    qtyVal.textContent = `${mugQty} pcs`;
                    tierVal.textContent = activeTier ? `Tier: ${activeTier.tier_label}` : '-';
                    unitPriceLabel.textContent = 'Harga Satuan:';
                    unitPriceVal.textContent = `${formatRp(unit)} / pcs`;
                    if (rowExtra) rowExtra.style.display = 'none';

                    grandTotal.textContent = formatRp(total);
                    perUnit.textContent = `(${formatRp(unit)} / pcs)`;

                    // Highlight card tier preview di form jika ada
                    document.querySelectorAll('#panelMug .tier-preview-card').forEach(c => {
                        const min = parseInt(c.getAttribute('data-tier-min'));
                        const maxStr = c.getAttribute('data-tier-max');
                        const max = maxStr === 'Infinity' ? Infinity : parseInt(maxStr);
                        const isMatch = (mugQty >= min && mugQty <= max);
                        c.style.borderColor = isMatch ? '#c2a857' : 'var(--border)';
                        c.style.background = isMatch ? 'rgba(194, 168, 87, 0.12)' : 'var(--bg-muted)';
                    });

                } else if (activeTab === 'pvccard') {
                    categoryBadge.textContent = 'KARTU PVC (ID CARD / KTA)';
                    productTitle.textContent = 'Kartu PVC Standar ATM (ID Card / KTA)';

                    let activeTier = null;
                    dbPvcCardItems.forEach(t => {
                        const min = parseInt(t.min_qty);
                        const max = t.max_qty !== null ? parseInt(t.max_qty) : Infinity;
                        if (pvcCardQty >= min && pvcCardQty <= max) {
                            activeTier = t;
                        }
                    });

                    unit = activeTier ? parseFloat(activeTier.price) : 10000;
                    total = unit * pvcCardQty;

                    specsDesc.textContent =
                        `Bahan PVC Standard ATM (0.76 mm) · Cetak 2 Sisi Full Color Anti Air · Tier: ${activeTier?.tier_label || '-'}`;
                    qtyVal.textContent = `${pvcCardQty} pcs`;
                    tierVal.textContent = activeTier ? `Tier: ${activeTier.tier_label}` : '-';
                    unitPriceLabel.textContent = 'Harga Satuan:';
                    unitPriceVal.textContent = `${formatRp(unit)} / pcs`;
                    if (rowExtra) rowExtra.style.display = 'none';

                    grandTotal.textContent = formatRp(total);
                    perUnit.textContent = `(${formatRp(unit)} / pcs)`;

                    // Highlight card tier preview di form jika ada
                    document.querySelectorAll('#panelPvcCard .tier-preview-card').forEach(c => {
                        const min = parseInt(c.getAttribute('data-tier-min'));
                        const maxStr = c.getAttribute('data-tier-max');
                        const max = maxStr === 'Infinity' ? Infinity : parseInt(maxStr);
                        const isMatch = (pvcCardQty >= min && pvcCardQty <= max);
                        c.style.borderColor = isMatch ? '#c2a857' : 'var(--border)';
                        c.style.background = isMatch ? 'rgba(194, 168, 87, 0.12)' : 'var(--bg-muted)';
                    });

                } else if (activeTab === 'akrilikuv') {
                    categoryBadge.textContent = 'AKRILIK UV & GANTUNGAN KUNCI';
                    const item = resolveAkrilikUvTier(akrilikVariant, akrilikUvQty);

                    const itemName = item ? item.name : 'Gantungan Kunci Acrylic 2 Muka';
                    productTitle.textContent = itemName;

                    unit = item ? parseFloat(item.price) : 10000;
                    total = unit * akrilikUvQty;

                    const matLabel = akrilikVariant === 'gantungan_plastik' ? 'Bahan Plastik Custom' : 'Akrilik Bening 3 mm';
                    specsDesc.textContent =
                        `${matLabel} · ${item?.spec_label || 'Custom'} · Min. Order ${item?.min_order_qty || 1} pcs`;
                    qtyVal.textContent = `${akrilikUvQty} pcs`;
                    tierVal.textContent = item?.tier_label || item?.spec_label || 'Standar';
                    unitPriceLabel.textContent = 'Harga Satuan:';
                    unitPriceVal.textContent = `${formatRp(unit)} / pcs`;
                    if (rowExtra) rowExtra.style.display = 'none';

                    grandTotal.textContent = formatRp(total);
                    perUnit.textContent = `(${formatRp(unit)} / pcs)`;
                }

                // Simpan state kalkulasi merchandise aktif untuk Cetakia Quotation
                let merchItemQty = 1;
                let merchMatName = 'Bahan Merchandise Standar';

                if (activeTab === 'lanyard') {
                    merchItemQty = lanyardQty;
                    merchMatName = `Tali Tissue Sublimasi ${(lanyardWidth === '2cm') ? '2.0 cm' : '2.5 cm'}`;
                } else if (activeTab === 'nametag') {
                    merchItemQty = nametagQty;
                    merchMatName =
                        `Akrilik / Logam (+ ${(nametagFastener === 'magnet') ? 'Magnet Neodymium' : 'Peniti Stainless'}`;
                } else if (activeTab === 'plakat') {
                    merchItemQty = plakatQty;
                    merchMatName = (plakatMaterial === 'kayu') ? 'Kayu Solid Ukir' :
                        `Akrilik Bening ${plakatThickness.toUpperCase()}`;
                } else if (activeTab === 'nota') {
                    merchItemQty = notaRimQty;
                    merchMatName =
                        `${(notaPaper === 'ncr') ? 'Kertas NCR Carbonless' : 'Kertas HVS Putih'} (${notaPly} Ply, ${notaInk} Tinta)`;
                } else if (activeTab === 'mug') {
                    merchItemQty = mugQty;
                    merchMatName = 'Keramik Putih SNI 11 oz';
                } else if (activeTab === 'pvccard') {
                    merchItemQty = pvcCardQty;
                    merchMatName = 'PVC Standard ATM 0.76 mm';
                } else if (activeTab === 'akrilikuv') {
                    merchItemQty = akrilikUvQty;
                    merchMatName = (akrilikVariant === 'gantungan_plastik') ? 'Bahan Plastik Custom' : 'Akrilik Bening 3 mm';
                }

                latestMerchCalculation = {
                    category: activeTab,
                    categoryLabel: categoryBadge.textContent.trim(),
                    productName: productTitle.textContent.trim(),
                    itemDesc: specsDesc.textContent.trim(),
                    materialName: merchMatName,
                    unitPrice: unit,
                    qty: merchItemQty,
                    subtotal: total
                };

                // Hitung dan perbarui kalkulasi PPN 11% dan Grand Total
                calculateTaxAndTotal();
            }

            function calculateTaxAndTotal() {
                const isTax = $('#tax_enabled_check').is(':checked');

                if (latestMerchCalculation) {
                    const subtotal = Number(latestMerchCalculation.subtotal) || 0;
                    const qty = Number(latestMerchCalculation.qty) || 1;
                    const disc = readActiveGlobalDiscount(subtotal);
                    const dpp = Math.max(0, subtotal - disc.amount);
                    const taxAmt = isTax ? Math.round(dpp * 0.11) : 0;
                    const singleGrand = dpp + taxAmt;
                    const singleUnitEff = qty > 0 ? (singleGrand / qty) : 0;

                    // Item Aktif selalu tampilkan harga dasar sebelum Diskon & PPN Global
                    const activeSubEl = document.getElementById('summaryMerchActiveSubtotal');
                    if (activeSubEl) activeSubEl.textContent = formatRupiah(subtotal);

                    const sSubEl = document.getElementById('singleSubtotalVal');
                    const sDiscRow = document.getElementById('singleDiscountRow');
                    const sDiscLbl = document.getElementById('singleDiscountLabel');
                    const sDiscVal = document.getElementById('singleDiscountVal');
                    const sTaxRow = document.getElementById('singleTaxRow');
                    const sTaxVal = document.getElementById('singleTaxVal');

                    if (sSubEl) sSubEl.textContent = formatRupiah(subtotal);
                    if (sDiscRow) {
                        if (disc.amount > 0) {
                            sDiscRow.style.display = 'flex';
                            if (sDiscLbl) sDiscLbl.textContent = disc.label;
                            if (sDiscVal) sDiscVal.textContent = '- ' + formatRupiah(disc.amount);
                        } else {
                            sDiscRow.style.display = 'none';
                        }
                    }
                    if (sTaxRow) {
                        if (isTax) {
                            sTaxRow.style.display = 'flex';
                            if (sTaxVal) sTaxVal.textContent = '+ ' + formatRupiah(taxAmt);
                        } else {
                            sTaxRow.style.display = 'none';
                        }
                    }

                    if (quotationQueue.length === 0) {
                        const grandTotalEl = document.getElementById('summaryMerchGrandTotal');
                        const perUnitEl = document.getElementById('summaryMerchPerUnit');
                        if (grandTotalEl) grandTotalEl.textContent = formatRupiah(singleGrand);
                        if (perUnitEl) {
                            if (latestMerchCalculation.category === 'nota') {
                                const totalBooks = notaBooksPerRim * notaRimQty;
                                const perBook = totalBooks > 0 ? Math.round(singleGrand / totalBooks) : 0;
                                perUnitEl.textContent = `(~ ${formatRupiah(perBook)} / buku)`;
                            } else {
                                perUnitEl.textContent = `(${formatRupiah(singleUnitEff)} / pcs)`;
                            }
                        }
                    }
                }

                // Multi-Item Grand Total & Global DPP/PPN Box
                let taxBoxDpp = 0;
                let taxBoxAmount = 0;
                if (quotationQueue.length > 0) {
                    const s = computeMerchQueueSummary();
                    taxBoxDpp = s.dpp;
                    taxBoxAmount = s.taxAmount;
                    const grandTotalEl = document.getElementById('summaryMerchGrandTotal');
                    const perUnitEl = document.getElementById('summaryMerchPerUnit');
                    if (grandTotalEl) grandTotalEl.textContent = formatRupiah(s.grandTotal);
                    if (perUnitEl) perUnitEl.textContent = `(${s.count} Item · ${s.qtySummary})`;
                } else if (latestMerchCalculation) {
                    const subtotal = Number(latestMerchCalculation.subtotal) || 0;
                    const disc = readActiveGlobalDiscount(subtotal);
                    taxBoxDpp = Math.max(0, subtotal - disc.amount);
                    taxBoxAmount = isTax ? Math.round(taxBoxDpp * 0.11) : 0;
                }

                const taxWrap = document.getElementById('liveTaxDetailsRow');
                const baseAmtEl = document.getElementById('liveTaxBaseAmount');
                const ppnRow = document.getElementById('liveTaxPpnRow');
                const taxAmtEl = document.getElementById('liveTaxAmount');

                if (taxWrap) taxWrap.style.display = isTax ? 'block' : 'none';
                if (baseAmtEl) baseAmtEl.textContent = formatRupiah(taxBoxDpp);
                if (ppnRow) ppnRow.style.display = isTax ? 'flex' : 'none';
                if (taxAmtEl) taxAmtEl.textContent = '+ ' + formatRupiah(taxBoxAmount);

                renderMerchQueuePanel();
            }

            // 7. Render Matriks Tabel Harga (Di Bawah Estimator) dengan Pagination
            function renderMatrixTable() {
                const thead = document.getElementById('merchMatrixTableHead');
                const tbody = document.getElementById('merchMatrixTableBody');
                const title = document.getElementById('matrixHeaderTitle');
                const catBadge = document.getElementById('matrixCategoryIndicatorBadge');
                const searchInput = document.getElementById('merchMatrixSearch');
                const searchClear = document.getElementById('merchMatrixSearchClear');
                const query = (searchInput?.value || '').toLowerCase().trim();

                if (!thead || !tbody) return;

                if (searchClear) {
                    searchClear.style.display = query ? 'block' : 'none';
                }

                thead.innerHTML = '';
                tbody.innerHTML = '';

                let filtered = [];

                if (activeTab === 'lanyard') {
                    title.textContent = 'Daftar Harga Tali Lanyard & ID Card (24 Tier)';
                    if (catBadge) catBadge.textContent = 'Tali Lanyard & ID Card · 24 Data';
                    thead.innerHTML = `
                        <tr>
                            <th style="width: 55px; text-align: center;">No</th>
                            <th>Lebar Tali</th>
                            <th>Jenis Paket</th>
                            <th>Rentang Kuantiti (Tier)</th>
                            <th style="text-align: right;">Harga Satuan</th>
                            <th style="text-align: center; width: 110px;">Aksi</th>
                        </tr>
                    `;

                    filtered = dbLanyardTiers.filter(t => {
                        if (!query) return true;
                        return t.width_type.toLowerCase().includes(query) ||
                            t.package_type.toLowerCase().includes(query) ||
                            t.tier_label.toLowerCase().includes(query) ||
                            t.price.toString().includes(query);
                    });

                } else if (activeTab === 'nametag') {
                    title.textContent = 'Daftar Harga Papan Nama Dada / Name Tag (3 Varian)';
                    if (catBadge) catBadge.textContent = 'Papan Nama Dada · 3 Data';
                    thead.innerHTML = `
                        <tr>
                            <th style="width: 55px; text-align: center;">No</th>
                            <th>Varian Papan Nama</th>
                            <th>Opsi Pengait</th>
                            <th>Keterangan Finishing</th>
                            <th style="text-align: right;">Harga Satuan</th>
                            <th style="text-align: center; width: 110px;">Aksi</th>
                        </tr>
                    `;

                    filtered = dbNameTagItems.filter(i => {
                        if (!query) return true;
                        return i.name.toLowerCase().includes(query) ||
                            (i.description && i.description.toLowerCase().includes(query)) ||
                            i.price.toString().includes(query);
                    });

                } else if (activeTab === 'plakat') {
                    title.textContent = 'Daftar Harga Plakat Akrilik UV & Kayu (13 Tipe)';
                    if (catBadge) catBadge.textContent = 'Plakat Akrilik & Kayu · 13 Data';
                    thead.innerHTML = `
                        <tr>
                            <th style="width: 55px; text-align: center;">No</th>
                            <th>Tipe Plakat</th>
                            <th>Tebal</th>
                            <th>Dudukan</th>
                            <th>Box Beludru</th>
                            <th style="text-align: right;">Harga Satuan</th>
                            <th style="text-align: center; width: 110px;">Aksi</th>
                        </tr>
                    `;

                    filtered = dbPlakatItems.filter(i => {
                        if (!query) return true;
                        return i.name.toLowerCase().includes(query) ||
                            i.thickness.toLowerCase().includes(query) ||
                            i.base_type.toLowerCase().includes(query) ||
                            i.box_type.toLowerCase().includes(query) ||
                            i.price.toString().includes(query);
                    });

                } else if (activeTab === 'nota') {
                    title.textContent = 'Daftar Harga Cetak Buku Nota NCR & HVS (11 Varian)';
                    if (catBadge) catBadge.textContent = 'Buku Nota NCR & HVS · 11 Data';
                    thead.innerHTML = `
                        <tr>
                            <th style="width: 55px; text-align: center;">No</th>
                            <th>Varian Nota</th>
                            <th>Jenis Kertas</th>
                            <th>Rangkap</th>
                            <th>Tinta</th>
                            <th>Isi Buku</th>
                            <th style="text-align: right;">Harga Paket Rim</th>
                            <th style="text-align: center; width: 110px;">Aksi</th>
                        </tr>
                    `;

                    filtered = dbNotaItems.filter(i => {
                        if (!query) return true;
                        return i.name.toLowerCase().includes(query) ||
                            i.paper_type.toLowerCase().includes(query) ||
                            i.ply_label.toLowerCase().includes(query) ||
                            i.ink_label.toLowerCase().includes(query) ||
                            i.price.toString().includes(query);
                    });

                } else if (activeTab === 'mug') {
                    title.textContent = 'Daftar Harga Mug Sublimasi (6 Tier Grosir)';
                    if (catBadge) catBadge.textContent = 'Mug Sublimasi · 6 Data';
                    thead.innerHTML = `
                        <tr>
                            <th style="width: 55px; text-align: center;">No</th>
                            <th>Varian Mug</th>
                            <th>Rentang Kuantiti (Tier)</th>
                            <th>Batas Min. Qty</th>
                            <th>Batas Max. Qty</th>
                            <th style="text-align: right;">Harga Satuan</th>
                            <th style="text-align: center; width: 110px;">Aksi</th>
                        </tr>
                    `;

                    filtered = dbMugItems.filter(t => {
                        if (!query) return true;
                        return t.name.toLowerCase().includes(query) ||
                            t.tier_label.toLowerCase().includes(query) ||
                            t.price.toString().includes(query);
                    });

                } else if (activeTab === 'pvccard') {
                    title.textContent = 'Daftar Harga Kartu PVC (ID Card / KTA — 7 Tier)';
                    if (catBadge) catBadge.textContent = 'Kartu PVC · 7 Data';
                    thead.innerHTML = `
                        <tr>
                            <th style="width: 55px; text-align: center;">No</th>
                            <th>Varian Kartu</th>
                            <th>Rentang Kuantiti (Tier)</th>
                            <th>Batas Min. Qty</th>
                            <th>Batas Max. Qty</th>
                            <th style="text-align: right;">Harga Satuan</th>
                            <th style="text-align: center; width: 110px;">Aksi</th>
                        </tr>
                    `;

                    filtered = dbPvcCardItems.filter(t => {
                        if (!query) return true;
                        return t.name.toLowerCase().includes(query) ||
                            t.tier_label.toLowerCase().includes(query) ||
                            t.price.toString().includes(query);
                    });

                } else if (activeTab === 'akrilikuv') {
                    title.textContent = 'Daftar Harga Akrilik UV & Gantungan Kunci';
                    if (catBadge) catBadge.textContent = `Akrilik UV & Ganci · ${dbAkrilikUvItems.length} Data`;
                    thead.innerHTML = `
                        <tr>
                            <th style="width: 55px; text-align: center;">No</th>
                            <th>Nama Produk</th>
                            <th>Spesifikasi</th>
                            <th>Tier Qty</th>
                            <th>Min. Order</th>
                            <th style="text-align: right;">Harga Satuan</th>
                            <th style="text-align: center; width: 110px;">Aksi</th>
                        </tr>
                    `;

                    filtered = dbAkrilikUvItems.filter(i => {
                        if (!query) return true;
                        return i.name.toLowerCase().includes(query) ||
                            (i.spec_label || '').toLowerCase().includes(query) ||
                            (i.tier_label || '').toLowerCase().includes(query) ||
                            i.price.toString().includes(query);
                    });
                }

                // Hitung Pagination
                const totalItems = filtered.length;
                let pageSize = (matrixPageSize === 'all') ? totalItems : parseInt(matrixPageSize);
                if (!pageSize || pageSize < 1) pageSize = 10;

                const totalPages = Math.max(1, Math.ceil(totalItems / pageSize));
                if (matrixCurrentPage > totalPages) matrixCurrentPage = totalPages;
                if (matrixCurrentPage < 1) matrixCurrentPage = 1;

                const startIndex = (matrixCurrentPage - 1) * pageSize;
                const endIndex = Math.min(startIndex + pageSize, totalItems);
                const paginatedItems = filtered.slice(startIndex, endIndex);

                // Render Baris Kosong jika 0 hasil
                if (totalItems === 0) {
                    const colSpan = (activeTab === 'nota') ? 8 : ((activeTab === 'plakat' || activeTab === 'mug' ||
                        activeTab === 'pvccard' || activeTab === 'akrilikuv') ? 7 : 6);
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="${colSpan}" style="text-align: center; padding: 32px 20px; color: var(--t-muted);">
                                <i class="bi bi-search" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                Tidak ditemukan data harga yang sesuai dengan kata kunci "${query}".
                            </td>
                        </tr>
                    `;
                    renderPaginationControls(0, 0, 0, 1);
                    return;
                }

                // Render Baris Data
                paginatedItems.forEach((row, idx) => {
                    const rowNumber = startIndex + idx + 1;
                    const tr = document.createElement('tr');

                    if (activeTab === 'lanyard') {
                        const isMatchConfig = (row.width_type === lanyardWidth && row.package_type ===
                            lanyardPackage);
                        const min = parseInt(row.min_qty);
                        const max = row.max_qty !== null ? parseInt(row.max_qty) : Infinity;
                        const isCurrentActive = isMatchConfig && (lanyardQty >= min && lanyardQty <= max);
                        if (isCurrentActive) tr.className = 'row-active';

                        const widthLabel = (row.width_type === '2cm') ? '2.0 cm' : '2.5 cm';
                        const pkgLabel = (row.package_type === 'set') ? '1 Set (Holder + ID Card PVC)' :
                            'Hanya Tali Saja';

                        tr.innerHTML = `
                            <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                            <td><strong style="color: var(--t-base);">${widthLabel}</strong></td>
                            <td>${pkgLabel}</td>
                            <td>
                                <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; background: var(--bg-muted); font-weight: 600; font-size: 12px;">
                                    ${row.tier_label}
                                </span>
                                ${isCurrentActive ? '<span class="badge" style="background: var(--primary); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; margin-left: 6px;"><i class="bi bi-check2"></i> Dipilih</span>' : ''}
                            </td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">${formatRp(parseFloat(row.price))} / pcs</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-table-pick" data-pick-lanyard="${row.id}" data-width="${row.width_type}" data-pkg="${row.package_type}" data-min="${row.min_qty}">
                                    Pilih
                                </button>
                            </td>
                        `;

                    } else if (activeTab === 'nametag') {
                        const isCurrentActive = (row.type_code === nametagType);
                        if (isCurrentActive) tr.className = 'row-active';

                        tr.innerHTML = `
                            <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                            <td>
                                <strong style="color: var(--t-base);">${row.name}</strong>
                                ${isCurrentActive ? '<span class="badge" style="background: var(--primary); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; margin-left: 6px;"><i class="bi bi-check2"></i> Dipilih</span>' : ''}
                            </td>
                            <td>${row.fastener_options || 'Peniti, Magnet'}</td>
                            <td style="font-size: 12px; color: var(--t-muted); max-width: 320px;">${row.description || '-'}</td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">${formatRp(parseFloat(row.price))} / pcs</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-table-pick" data-pick-nametag="${row.type_code}">
                                    Pilih
                                </button>
                            </td>
                        `;

                    } else if (activeTab === 'plakat') {
                        let isCurrentActive = false;
                        if (plakatMaterial === 'kayu' && row.material_type === 'kayu') {
                            isCurrentActive = true;
                        } else if (plakatMaterial === 'akrilik' && row.material_type === 'akrilik' &&
                            row.thickness === plakatThickness && row.base_type === plakatBase && row
                            .box_type === plakatBox) {
                            isCurrentActive = true;
                        }
                        if (isCurrentActive) tr.className = 'row-active';

                        tr.innerHTML = `
                            <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                            <td>
                                <strong style="color: var(--t-base);">${row.name}</strong>
                                ${isCurrentActive ? '<span class="badge" style="background: var(--primary); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; margin-left: 6px;"><i class="bi bi-check2"></i> Dipilih</span>' : ''}
                            </td>
                            <td>${row.thickness.toUpperCase()}</td>
                            <td>${row.base_type === 'hitam' ? 'Dudukan Hitam' : (row.base_type === 'kayu' ? 'Dudukan Kayu' : 'Dudukan Akrilik')}</td>
                            <td>${row.box_type === 'box' ? '<span style="color: #22c55e; font-weight: 600;"><i class="bi bi-check-lg"></i> Ya (+ Box)</span>' : '<span style="color: var(--t-muted);">Tanpa Box</span>'}</td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">${formatRp(parseFloat(row.price))} / pcs</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-table-pick" data-pick-plakat="${row.id}" data-mat="${row.material_type}" data-thk="${row.thickness}" data-base="${row.base_type}" data-box="${row.box_type}">
                                    Pilih
                                </button>
                            </td>
                        `;

                    } else if (activeTab === 'nota') {
                        const isCurrentActive = (row.paper_type === notaPaper && parseInt(row.ply_count) ===
                            notaPly && parseInt(row.ink_count) === notaInk);
                        if (isCurrentActive) tr.className = 'row-active';

                        tr.innerHTML = `
                            <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                            <td>
                                <strong style="color: var(--t-base);">${row.name}</strong>
                                ${isCurrentActive ? '<span class="badge" style="background: var(--primary); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; margin-left: 6px;"><i class="bi bi-check2"></i> Dipilih</span>' : ''}
                            </td>
                            <td>${row.paper_type === 'ncr' ? 'Kertas NCR' : 'Kertas HVS'}</td>
                            <td><span style="font-weight: 600;">${row.ply_label}</span></td>
                            <td>${row.ink_label}</td>
                            <td>${row.sheets_per_book} ${row.paper_type === 'ncr' ? 'Set' : 'Lembar'}</td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">${formatRp(parseFloat(row.price))} / rim</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-table-pick" data-pick-nota="${row.id}" data-paper="${row.paper_type}" data-ply="${row.ply_count}" data-ink="${row.ink_count}">
                                    Pilih
                                </button>
                            </td>
                        `;

                    } else if (activeTab === 'mug') {
                        const min = parseInt(row.min_qty);
                        const max = row.max_qty !== null ? parseInt(row.max_qty) : Infinity;
                        const isCurrentActive = (mugQty >= min && mugQty <= max);
                        if (isCurrentActive) tr.className = 'row-active';

                        const maxLabel = row.max_qty !== null ? `${row.max_qty} pcs` : 'Unlimited';

                        tr.innerHTML = `
                            <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                            <td>
                                <strong style="color: var(--t-base);">${row.name}</strong>
                                ${isCurrentActive ? '<span class="badge" style="background: var(--primary); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; margin-left: 6px;"><i class="bi bi-check2"></i> Aktif</span>' : ''}
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; background: var(--bg-muted); font-weight: 600; font-size: 12px;">
                                    ${row.tier_label}
                                </span>
                            </td>
                            <td>${row.min_qty} pcs</td>
                            <td>${maxLabel}</td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">${formatRp(parseFloat(row.price))} / pcs</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-table-pick" data-pick-mug="${row.id}" data-min="${row.min_qty}">
                                    Pilih
                                </button>
                            </td>
                        `;

                    } else if (activeTab === 'pvccard') {
                        const min = parseInt(row.min_qty);
                        const max = row.max_qty !== null ? parseInt(row.max_qty) : Infinity;
                        const isCurrentActive = (pvcCardQty >= min && pvcCardQty <= max);
                        if (isCurrentActive) tr.className = 'row-active';

                        const maxLabel = row.max_qty !== null ? `${row.max_qty} pcs` : 'Unlimited';

                        tr.innerHTML = `
                            <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                            <td>
                                <strong style="color: var(--t-base);">${row.name}</strong>
                                ${isCurrentActive ? '<span class="badge" style="background: var(--primary); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; margin-left: 6px;"><i class="bi bi-check2"></i> Aktif</span>' : ''}
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; background: var(--bg-muted); font-weight: 600; font-size: 12px;">
                                    ${row.tier_label}
                                </span>
                            </td>
                            <td>${row.min_qty} pcs</td>
                            <td>${maxLabel}</td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">${formatRp(parseFloat(row.price))} / pcs</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-table-pick" data-pick-pvccard="${row.id}" data-min="${row.min_qty}">
                                    Pilih
                                </button>
                            </td>
                        `;

                    } else if (activeTab === 'akrilikuv') {
                        const rowVarKey = getAkrilikVariantKey(row.name);
                        const min = parseInt(row.min_qty ?? 1, 10);
                        const max = (row.max_qty !== null && row.max_qty !== undefined && row.max_qty !== '') ? parseInt(row.max_qty, 10) : Infinity;
                        const isCurrentActive = (akrilikVariant === rowVarKey) && (akrilikUvQty >= min && akrilikUvQty <= max);
                        if (isCurrentActive) tr.className = 'row-active';

                        tr.innerHTML = `
                            <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                            <td>
                                <strong style="color: var(--t-base);">${row.name}</strong>
                                ${isCurrentActive ? '<span class="badge" style="background: var(--primary); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; margin-left: 6px;"><i class="bi bi-check2"></i> Dipilih</span>' : ''}
                            </td>
                            <td><span style="font-weight: 600;">${row.spec_label}</span></td>
                            <td><span style="display: inline-block; padding: 3px 8px; border-radius: 6px; background: var(--bg-muted); font-weight: 600; font-size: 12px;">${row.tier_label || 'Semua Qty'}</span></td>
                            <td>${row.min_order_qty || 1} pcs</td>
                            <td style="text-align: right; font-weight: 700; color: var(--primary);">${formatRp(parseFloat(row.price))} / pcs</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-table-pick" data-pick-akrilikuv="${row.id}" data-variant="${rowVarKey}" data-min="${min}">
                                    Pilih
                                </button>
                            </td>
                        `;
                    }

                    tbody.appendChild(tr);
                });

                // Attach event listener pada tombol "Pilih"
                document.querySelectorAll('.btn-table-pick').forEach(btn => {
                    btn.addEventListener('click', function() {
                        if (this.hasAttribute('data-pick-lanyard')) {
                            lanyardWidth = this.getAttribute('data-width');
                            lanyardPackage = this.getAttribute('data-pkg');
                            lanyardQty = parseInt(this.getAttribute('data-min')) || 1;
                            if (lanyardQtyInput) lanyardQtyInput.value = lanyardQty;

                            const radWidth = document.querySelector(
                                `input[name="lanyard_width"][value="${lanyardWidth}"]`);
                            if (radWidth) {
                                radWidth.checked = true;
                                document.querySelectorAll(
                                        '#cardLanyardWidth2cm, #cardLanyardWidth25cm')
                                    .forEach(c => c.classList.remove('active'));
                                radWidth.closest('.choice-card')?.classList.add('active');
                            }

                            const radPkg = document.querySelector(
                                `input[name="lanyard_package"][value="${lanyardPackage}"]`);
                            if (radPkg) {
                                radPkg.checked = true;
                                document.querySelectorAll('#cardLanyardPkgSet, #cardLanyardPkgTali')
                                    .forEach(c => c.classList.remove('active'));
                                radPkg.closest('.choice-card')?.classList.add('active');
                            }

                            document.querySelectorAll('#panelLanyard .quick-qty-btn').forEach(b => {
                                const q = parseInt(b.getAttribute('data-qty'));
                                b.classList.toggle('active', q === lanyardQty);
                            });

                        } else if (this.hasAttribute('data-pick-nametag')) {
                            nametagType = this.getAttribute('data-pick-nametag');
                            const radType = document.querySelector(
                                `input[name="nametag_type"][value="${nametagType}"]`);
                            if (radType) {
                                radType.checked = true;
                                document.querySelectorAll(
                                        '#cardNametagBiasa, #cardNametagResin, #cardNametagResinEmas'
                                    )
                                    .forEach(c => c.classList.remove('active'));
                                radType.closest('.choice-card')?.classList.add('active');
                            }

                        } else if (this.hasAttribute('data-pick-plakat')) {
                            const mat = this.getAttribute('data-mat');
                            plakatMaterial = mat;

                            const radMat = document.querySelector(
                                `input[name="plakat_material"][value="${mat}"]`);
                            if (radMat) {
                                radMat.checked = true;
                                document.querySelectorAll(
                                        '#cardPlakatMatAkrilik, #cardPlakatMatKayu')
                                    .forEach(c => c.classList.remove('active'));
                                radMat.closest('.choice-card')?.classList.add('active');
                            }

                            const akrilikOpts = document.getElementById('plakatAkrilikOptions');
                            if (akrilikOpts) {
                                akrilikOpts.style.display = (plakatMaterial === 'akrilik') ?
                                    'grid' :
                                    'none';
                            }

                            if (mat === 'akrilik') {
                                const thk = this.getAttribute('data-thk');
                                const base = this.getAttribute('data-base');
                                let box = this.getAttribute('data-box');
                                if (box === 'nobox') box = 'tanpa_box';

                                plakatThickness = thk;
                                plakatBase = base;
                                plakatBox = box;

                                const radThk = document.querySelector(
                                    `input[name="plakat_thickness"][value="${thk}"]`);
                                if (radThk) {
                                    radThk.checked = true;
                                    document.querySelectorAll(
                                        '#pillPlakatThk2mm, #pillPlakatThk3mm, #pillPlakatThk5mm, #pillPlakatThk1cm'
                                    ).forEach(p => p.classList.remove('active'));
                                    radThk.closest('.choice-pill')?.classList.add('active');
                                }

                                const radBase = document.querySelector(
                                    `input[name="plakat_base"][value="${base}"]`);
                                if (radBase) {
                                    radBase.checked = true;
                                    document.querySelectorAll(
                                            '#pillPlakatBaseAkrilik, #pillPlakatBaseHitam')
                                        .forEach(p => p.classList.remove('active'));
                                    radBase.closest('.choice-pill')?.classList.add('active');
                                }

                                const radBox = document.querySelector(
                                    `input[name="plakat_box"][value="${box}"]`);
                                if (radBox) {
                                    radBox.checked = true;
                                    document.querySelectorAll(
                                            '#pillPlakatWithBox, #pillPlakatNoBox')
                                        .forEach(p => p.classList.remove('active'));
                                    radBox.closest('.choice-pill')?.classList.add('active');
                                }
                            }

                        } else if (this.hasAttribute('data-pick-nota')) {
                            const paper = this.getAttribute('data-paper');
                            const ply = parseInt(this.getAttribute('data-ply')) || 1;
                            const ink = parseInt(this.getAttribute('data-ink')) || 1;

                            notaPaper = paper;
                            notaPly = ply;
                            notaInk = ink;

                            const radPaper = document.querySelector(
                                `input[name="nota_paper"][value="${paper}"]`);
                            if (radPaper) {
                                radPaper.checked = true;
                                document.querySelectorAll('#cardNotaPaperNcr, #cardNotaPaperHvs')
                                    .forEach(c => c.classList.remove('active'));
                                radPaper.closest('.choice-card')?.classList.add('active');
                            }

                            const pillPly1 = document.getElementById('pillNotaPly1');
                            const pillPly2 = document.getElementById('pillNotaPly2');
                            const pillPly3 = document.getElementById('pillNotaPly3');
                            const pillPly4 = document.getElementById('pillNotaPly4');
                            const pillInk3 = document.getElementById('pillNotaInk3');

                            if (notaPaper === 'hvs') {
                                if (pillPly1) pillPly1.style.display = 'inline-flex';
                                if (pillPly2) pillPly2.style.display = 'none';
                                if (pillPly3) pillPly3.style.display = 'none';
                                if (pillPly4) pillPly4.style.display = 'none';
                                if (pillInk3) pillInk3.style.display = 'none';
                            } else {
                                if (pillPly1) pillPly1.style.display = 'none';
                                if (pillPly2) pillPly2.style.display = 'inline-flex';
                                if (pillPly3) pillPly3.style.display = 'inline-flex';
                                if (pillPly4) pillPly4.style.display = 'inline-flex';
                                if (pillInk3) pillInk3.style.display = 'inline-flex';
                            }

                            const radPly = document.querySelector(
                                `input[name="nota_ply"][value="${ply}"]`);
                            if (radPly) {
                                radPly.checked = true;
                                document.querySelectorAll(
                                        '#pillNotaPly1, #pillNotaPly2, #pillNotaPly3, #pillNotaPly4'
                                    )
                                    .forEach(p => p.classList.remove('active'));
                                radPly.closest('.choice-pill')?.classList.add('active');
                            }

                            const radInk = document.querySelector(
                                `input[name="nota_ink"][value="${ink}"]`);
                            if (radInk) {
                                radInk.checked = true;
                                document.querySelectorAll(
                                        '#pillNotaInk1, #pillNotaInk2, #pillNotaInk3')
                                    .forEach(p => p.classList.remove('active'));
                                radInk.closest('.choice-pill')?.classList.add('active');
                            }
                        } else if (this.hasAttribute('data-pick-mug')) {
                            const min = parseInt(this.getAttribute('data-min')) || 1;
                            mugQty = min;
                            if (mugQtyInput) mugQtyInput.value = mugQty;
                            document.querySelectorAll('#panelMug .quick-qty-btn').forEach(b => {
                                const q = parseInt(b.getAttribute('data-qty'));
                                b.classList.toggle('active', q === mugQty);
                            });

                        } else if (this.hasAttribute('data-pick-pvccard')) {
                            const min = parseInt(this.getAttribute('data-min')) || 1;
                            pvcCardQty = min;
                            if (pvcCardQtyInput) pvcCardQtyInput.value = pvcCardQty;
                            document.querySelectorAll('#panelPvcCard .quick-qty-btn').forEach(b => {
                                const q = parseInt(b.getAttribute('data-qty'));
                                b.classList.toggle('active', q === pvcCardQty);
                            });

                        } else if (this.hasAttribute('data-pick-akrilikuv')) {
                            const variant = this.getAttribute('data-variant');
                            const minPick = parseInt(this.getAttribute('data-min'), 10) || 1;
                            akrilikVariant = variant;
                            akrilikUvQty = minPick;
                            if (akrilikUvQtyInput) akrilikUvQtyInput.value = akrilikUvQty;
                            const radVariant = document.querySelector(
                                `input[name="akrilik_variant"][value="${variant}"]`);
                            if (radVariant) {
                                radVariant.checked = true;
                                document.querySelectorAll(
                                    '#cardAkrilikGantungan2Muka, #cardAkrilikGantungan1Muka, #cardAkrilikGantunganPlastik, #cardAkrilikStandee').forEach(c => c
                                    .classList.remove('active'));
                                radVariant.closest('.choice-card')?.classList.add('active');
                            }
                            document.querySelectorAll('#panelAkrilikUv .quick-qty-btn').forEach(b => {
                                const q = parseInt(b.getAttribute('data-qty'));
                                b.classList.toggle('active', q === akrilikUvQty);
                            });
                        }

                        // Update kalkulasi & re-render tabel secara langsung
                        updateCalculation();
                        renderMatrixTable();

                        // Tampilkan toast konfirmasi elegan
                        showMerchToast('Pilihan Diterapkan',
                            'Spesifikasi dari tabel harga berhasil diterapkan ke formulir.');

                        // Smooth scroll ke atas form
                        document.querySelector('.merch-form-col')?.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    });
                });

                // Render Kontrol Navigasi Pagination
                renderPaginationControls(startIndex + 1, endIndex, totalItems, totalPages);
            }

            function renderPaginationControls(start, end, total, totalPages) {
                const info = document.getElementById('merchMatrixPageInfo');
                const controls = document.getElementById('merchMatrixPagination');
                if (!info || !controls) return;

                if (total === 0) {
                    info.textContent = 'Menampilkan 0 data';
                    controls.innerHTML = '';
                    return;
                }

                info.textContent = `Menampilkan ${start} - ${end} dari ${total} data`;
                controls.innerHTML = '';

                // Tombol Prev
                const btnPrev = document.createElement('button');
                btnPrev.type = 'button';
                btnPrev.className = 'btn-page-nav';
                btnPrev.innerHTML = '<i class="bi bi-chevron-left"></i>';
                btnPrev.disabled = (matrixCurrentPage <= 1);
                btnPrev.addEventListener('click', () => {
                    if (matrixCurrentPage > 1) {
                        matrixCurrentPage--;
                        renderMatrixTable();
                    }
                });
                controls.appendChild(btnPrev);

                // Tombol Angka Halaman
                for (let p = 1; p <= totalPages; p++) {
                    const btnPage = document.createElement('button');
                    btnPage.type = 'button';
                    btnPage.className = 'btn-page-nav' + (p === matrixCurrentPage ? ' active' : '');
                    btnPage.textContent = p;
                    btnPage.addEventListener('click', () => {
                        matrixCurrentPage = p;
                        renderMatrixTable();
                    });
                    controls.appendChild(btnPage);
                }

                // Tombol Next
                const btnNext = document.createElement('button');
                btnNext.type = 'button';
                btnNext.className = 'btn-page-nav';
                btnNext.innerHTML = '<i class="bi bi-chevron-right"></i>';
                btnNext.disabled = (matrixCurrentPage >= totalPages);
                btnNext.addEventListener('click', () => {
                    if (matrixCurrentPage < totalPages) {
                        matrixCurrentPage++;
                        renderMatrixTable();
                    }
                });
                controls.appendChild(btnNext);
            }

            // Listener Search & Page Size
            document.getElementById('merchMatrixSearch')?.addEventListener('input', function() {
                matrixCurrentPage = 1;
                renderMatrixTable();
            });
            document.getElementById('merchMatrixSearchClear')?.addEventListener('click', function() {
                const sInput = document.getElementById('merchMatrixSearch');
                if (sInput) sInput.value = '';
                matrixCurrentPage = 1;
                renderMatrixTable();
            });

            function handleMatrixPageSizeChange() {
                const sel = document.getElementById('merchMatrixPageSize');
                if (!sel) return;
                matrixPageSize = sel.value;
                matrixCurrentPage = 1;
                renderMatrixTable();
            }

            if (typeof $ !== 'undefined' && $.fn.select2) {
                $('#merchMatrixPageSize').on('change.select2 change', handleMatrixPageSizeChange);
            } else {
                document.getElementById('merchMatrixPageSize')?.addEventListener('change',
                    handleMatrixPageSizeChange);
            }

            // Helper ambil nama pelanggan terpilih dari Select2 Cetakia
            function getSelectedCustomerName(fallback) {
                const hiddenVal = document.getElementById('merch_customer_name')?.value.trim();
                if (hiddenVal) return hiddenVal;
                const custSel = document.getElementById('merch_customer_id');
                if (custSel && custSel.value && custSel.selectedIndex >= 0) {
                    const opt = custSel.options[custSel.selectedIndex];
                    const dName = opt?.getAttribute('data-name') || opt?.textContent || '';
                    if (dName.trim()) return dName.trim();
                }
                return fallback;
            }

            // 8. Logika Modal Pop-up "Detail Estimasi"
            const modalDetail = document.getElementById('modalMerchandiseDetail');

            function openDetailEstimasiModal() {
                if (!latestMerchCalculation && quotationQueue.length === 0) return;
                const custName = getSelectedCustomerName('Umum / Pelanggan Langsung');
                const custPhone = document.getElementById('merch_customer_phone')?.value.trim() || '-';
                const locSelect = document.getElementById('merch_location_id');
                const locName = locSelect ? locSelect.options[locSelect.selectedIndex].text : 'Cipta Grafika';
                const notes = document.getElementById('merch_custom_notes')?.value.trim() || '';

                // Isi info pelanggan
                document.getElementById('modalCustomerName').textContent = custName;
                document.getElementById('modalCustomerPhone').textContent = custPhone;
                document.getElementById('modalCustomerLocation').textContent = locName;

                const notesWrap = document.getElementById('modalNotesWrap');
                if (notes) {
                    notesWrap.style.display = 'block';
                    document.getElementById('modalCustomerNotes').textContent = notes;
                } else {
                    notesWrap.style.display = 'none';
                }

                const singleBody = document.getElementById('modalQuoteTableBody');
                const multiBody = document.getElementById('modalMultiItemRowsBody');
                const footSubRow = document.getElementById('modalFootSubtotalRow');
                const footSubVal = document.getElementById('modalFootSubtotalVal');
                const footDiscRow = document.getElementById('modalFootDiscountRow');
                const footDiscDesc = document.getElementById('modalFootDiscountDesc');
                const footDiscAmt = document.getElementById('modalFootDiscountAmount');
                const footTaxRow = document.getElementById('modalFootTaxRow');
                const footTaxAmt = document.getElementById('modalFootTaxAmount');

                if (quotationQueue.length > 0) {
                    const s = computeMerchQueueSummary();
                    document.getElementById('modalCategoryName').textContent = s.count === 1 ? s.items[0]
                        .categoryLabel : `Gabungan (${s.count} Item)`;
                    document.getElementById('modalProductTitle').textContent = s.count === 1 ? s.items[0]
                        .productName : `Paket Merchandise (${s.count} Item)`;
                    document.getElementById('modalQtyDisplay').textContent = s.qtySummary;
                    document.getElementById('modalSpecsDetail').textContent = s.count === 1 ? s.items[0].rawSpecs :
                        'Sesuai rincian per item pada tabel di bawah';

                    if (singleBody) singleBody.style.display = 'none';
                    if (multiBody) {
                        multiBody.style.display = 'table-row-group';
                        multiBody.innerHTML = s.items.map((it, idx) => `
                            <tr>
                                <td style="padding: 10px 12px;">
                                    <strong>${idx + 1}. ${escapeHtmlMerch(it.productName)}</strong>
                                    <div style="font-size: 11px; color: var(--t-muted); margin-top: 2px;">
                                        ${escapeHtmlMerch(it.categoryLabel)} &middot; ${escapeHtmlMerch(it.rawSpecs)}
                                    </div>
                                </td>
                                <td style="padding: 10px 12px; text-align: center;">${it.qty.toLocaleString('id-ID')}${it.unitSuffix}</td>
                                <td style="padding: 10px 12px; text-align: right;">${formatRupiah(it.effectiveUnitPrice)} / ${escapeHtmlMerch(it.unitCode)}</td>
                                <td style="padding: 10px 12px; text-align: right; font-weight: 700;">${formatRupiah(it.lineAmount)}</td>
                            </tr>
                        `).join('');
                    }

                    if (footSubRow) footSubRow.style.display = (s.discountAmount > 0 || s.isTax) ? 'table-row' :
                        'none';
                    if (footSubVal) footSubVal.textContent = formatRupiah(s.subTotal);
                    if (footDiscRow) footDiscRow.style.display = s.discountAmount > 0 ? 'table-row' : 'none';
                    if (footDiscDesc) footDiscDesc.textContent = s.discountLabel || '-';
                    if (footDiscAmt) footDiscAmt.textContent = '- ' + formatRupiah(s.discountAmount);
                    if (footTaxRow) footTaxRow.style.display = s.isTax ? 'table-row' : 'none';
                    if (footTaxAmt) footTaxAmt.textContent = '+ ' + formatRupiah(s.taxAmount);
                    document.getElementById('modalGrandTotal').textContent = formatRupiah(s.grandTotal);
                } else {
                    if (singleBody) singleBody.style.display = 'table-row-group';
                    if (multiBody) multiBody.style.display = 'none';
                    if (footSubRow) footSubRow.style.display = 'none';
                    if (footDiscRow) footDiscRow.style.display = 'none';
                    if (footTaxRow) footTaxRow.style.display = 'none';

                    const prodTitle = document.getElementById('summaryMerchProductTitle')?.textContent.trim() || '';
                    const specs = document.getElementById('summaryMerchSpecs')?.textContent.trim() || '';
                    const qtyText = document.getElementById('summaryMerchQty')?.textContent.trim() || '';
                    const unitPrice = document.getElementById('summaryMerchUnitPrice')?.textContent.trim() || '';
                    const catBadge = document.getElementById('summaryMerchCategoryBadge')?.textContent.trim() || '';

                    document.getElementById('modalCategoryName').textContent = catBadge;
                    document.getElementById('modalProductTitle').textContent = prodTitle;
                    document.getElementById('modalQtyDisplay').textContent = qtyText;
                    document.getElementById('modalSpecsDetail').textContent = specs;

                    document.getElementById('modalTableItemName').textContent = prodTitle;
                    document.getElementById('modalTableItemSpecs').textContent = specs;
                    document.getElementById('modalTableItemQty').textContent = qtyText;
                    document.getElementById('modalTableItemUnitPrice').textContent = unitPrice;

                    const rowExtra = document.getElementById('rowSummaryExtraFee');
                    const extraRow = document.getElementById('modalTableExtraRow');
                    if (rowExtra && rowExtra.style.display !== 'none') {
                        const extraLbl = document.getElementById('summaryMerchExtraLabel')?.textContent.trim() ||
                            'Jasa Tambahan';
                        const extraVal = document.getElementById('summaryMerchExtraFee')?.textContent.trim() ||
                            'Rp 0';
                        extraRow.style.display = 'table-row';
                        document.getElementById('modalTableExtraLabel').textContent = extraLbl;
                        document.getElementById('modalTableExtraUnitPrice').textContent = extraVal;
                        document.getElementById('modalTableExtraSubtotal').textContent = extraVal;
                    } else {
                        extraRow.style.display = 'none';
                    }

                    const isTax = $('#tax_enabled_check').is(':checked');
                    const subtotalVal = Number(latestMerchCalculation ? latestMerchCalculation.subtotal : 0);
                    const disc = readActiveGlobalDiscount(subtotalVal);
                    const dppVal = Math.max(0, subtotalVal - disc.amount);
                    const taxAmtVal = isTax ? Math.round(dppVal * 0.11) : 0;
                    const grandTotalVal = dppVal + taxAmtVal;

                    const modalDiscRow = document.getElementById('modalTableDiscountRow');
                    const modalDiscAmt = document.getElementById('modalTableDiscountAmount');
                    const modalDiscDesc = document.getElementById('modalTableDiscountDesc');
                    if (modalDiscRow) modalDiscRow.style.display = disc.amount > 0 ? 'table-row' : 'none';
                    if (modalDiscAmt) modalDiscAmt.textContent = '- ' + formatRupiah(disc.amount);
                    if (modalDiscDesc) modalDiscDesc.textContent = disc.label;

                    const modalTaxRow = document.getElementById('modalTableTaxRow');
                    const modalTaxAmount = document.getElementById('modalTableTaxAmount');
                    if (modalTaxRow) modalTaxRow.style.display = isTax ? 'table-row' : 'none';
                    if (modalTaxAmount) modalTaxAmount.textContent = '+ ' + formatRupiah(taxAmtVal);

                    document.getElementById('modalTableItemSubtotal').textContent = formatRupiah(subtotalVal);
                    document.getElementById('modalGrandTotal').textContent = formatRupiah(grandTotalVal);
                }

                // Tampilkan Modal
                modalDetail.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            }

            function closeDetailEstimasiModal() {
                modalDetail.classList.remove('is-open');
                document.body.style.overflow = '';
            }

            // Tombol Trigger Modal
            document.getElementById('btnOpenDetailEstimasiModal')?.addEventListener('click',
                openDetailEstimasiModal);
            document.getElementById('btnCloseDetailModal')?.addEventListener('click', closeDetailEstimasiModal);
            document.getElementById('btnCancelDetailModal')?.addEventListener('click', closeDetailEstimasiModal);

            // Close on overlay click
            modalDetail?.addEventListener('click', function(e) {
                if (e.target === modalDetail) {
                    closeDetailEstimasiModal();
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modalDetail.classList.contains('is-open')) {
                    closeDetailEstimasiModal();
                }
            });

            // Toast Notification Helper (Modern, Elegant, No Browser Alert)
            function showMerchToast(title, desc) {
                let container = document.getElementById('merchToastContainer');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'merchToastContainer';
                    container.className = 'merch-toast-container';
                    document.body.appendChild(container);
                }

                const toast = document.createElement('div');
                toast.className = 'merch-toast';
                toast.innerHTML = `
                    <div class="merch-toast-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div class="merch-toast-content">
                        <div class="merch-toast-title">${title}</div>
                        <div class="merch-toast-desc">${desc}</div>
                    </div>
                    <button type="button" class="merch-toast-close" aria-label="Tutup">&times;</button>
                `;

                container.appendChild(toast);

                // Smooth slide in
                requestAnimationFrame(() => {
                    toast.classList.add('is-show');
                });

                const closeFn = () => {
                    toast.classList.remove('is-show');
                    setTimeout(() => toast.remove(), 350);
                };

                toast.querySelector('.merch-toast-close').addEventListener('click', closeFn);

                // Auto dismiss after 3 seconds
                setTimeout(closeFn, 3000);
            }

            // Fallback clipboard method
            function fallbackCopyText(text, cb) {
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

            // 9. Tombol Salin Format WhatsApp
            function copyFormattedWhatsApp(e) {
                if (!latestMerchCalculation && quotationQueue.length === 0) return;
                const btn = e ? e.currentTarget : null;
                const custName = getSelectedCustomerName('Pelanggan');
                const notes = document.getElementById('merch_custom_notes')?.value.trim() || '';
                let textLines = '';

                if (quotationQueue.length > 0) {
                    const s = computeMerchQueueSummary();
                    const itemBlocks = s.items.map((it, idx) => [
                        `*${idx + 1}. ${it.productName}* (${it.categoryLabel})`,
                        `   Spesifikasi: ${it.rawSpecs}`,
                        `   Qty: ${it.qty.toLocaleString('id-ID')}${it.unitSuffix} · ${formatRupiah(it.effectiveUnitPrice)}/${it.unitCode} = *${formatRupiah(it.lineAmount)}*`
                    ].join('\n')).join('\n\n');

                    textLines = [
                        `*SURAT PENAWARAN HARGA (SPH) - CIPTA GRAFIKA*`,
                        `Kepada Yth: *${custName}*`,
                        `Tanggal: ${new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}`,
                        `---------------------------------------------`,
                        `*Rincian Item (${s.count} Item Merchandise · ${s.qtySummary}):*`,
                        itemBlocks,
                        `---------------------------------------------`,
                        (s.discountAmount > 0 || s.isTax) ? `*Subtotal:* ${formatRupiah(s.subTotal)}` : '',
                        s.discountAmount > 0 ?
                        `*Diskon Global (${s.discountLabel}):* -${formatRupiah(s.discountAmount)}` : '',
                        s.isTax ? `*PPN 11%:* +${formatRupiah(s.taxAmount)}` : '',
                        `*Total Penawaran:* *${formatRupiah(s.grandTotal)}*${s.isTax ? ' _(Termasuk PPN 11%)_' : ''}`,
                        notes ? `*Catatan Khusus:* ${notes}` : '',
                        `---------------------------------------------`,
                        `_Harga resmi terstandar dan berlaku selama penawaran masih aktif._`,
                        `Terima kasih telah mempercayakan kebutuhan percetakan & merchandise kepada Cipta Grafika!`
                    ].filter(Boolean).join('\n');
                } else {
                    const grandTotal = document.getElementById('summaryMerchGrandTotal')?.textContent || '';
                    const perUnit = document.getElementById('summaryMerchPerUnit')?.textContent || '';
                    const prodTitle = document.getElementById('summaryMerchProductTitle')?.textContent || '';
                    const specs = document.getElementById('summaryMerchSpecs')?.textContent || '';
                    const qty = document.getElementById('summaryMerchQty')?.textContent || '';
                    const isTax = $('#tax_enabled_check').is(':checked');
                    const subtotal = Number(latestMerchCalculation?.subtotal || 0);
                    const disc = readActiveGlobalDiscount(subtotal);

                    textLines = [
                        `*SURAT PENAWARAN HARGA (SPH) - CIPTA GRAFIKA*`,
                        `Kepada Yth: *${custName}*`,
                        `Tanggal: ${new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}`,
                        `---------------------------------------------`,
                        `*Produk:* ${prodTitle}`,
                        `*Spesifikasi:* ${specs}`,
                        `*Kuantitas:* ${qty}`,
                        disc.amount > 0 ? `*Diskon (${disc.label}):* -${formatRupiah(disc.amount)}` : '',
                        `*Total Estimasi:* *${grandTotal}* ${perUnit}${isTax ? ' _(Termasuk PPN 11%)_' : ''}`,
                        notes ? `*Catatan Khusus:* ${notes}` : '',
                        `---------------------------------------------`,
                        `_Harga resmi terstandar dan berlaku selama penawaran masih aktif._`,
                        `Terima kasih telah mempercayakan kebutuhan percetakan & merchandise kepada Cipta Grafika!`
                    ].filter(Boolean).join('\n');
                }

                const onSuccess = () => {
                    // Tactile button feedback
                    if (btn) {
                        const originalHtml = btn.innerHTML;
                        btn.innerHTML =
                            `<i class="bi bi-check-circle-fill"></i> <span>Tersalin ke Clipboard!</span>`;
                        btn.style.pointerEvents = 'none';
                        setTimeout(() => {
                            btn.innerHTML = originalHtml;
                            btn.style.pointerEvents = '';
                        }, 2200);
                    }

                    // Tampilkan notifikasi toast elegan
                    showMerchToast(
                        'Format Penawaran Disalin!',
                        'Format teks penawaran harga telah disalin ke clipboard dan siap dikirim ke WhatsApp.'
                    );
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(textLines).then(onSuccess).catch(() => {
                        fallbackCopyText(textLines, onSuccess);
                    });
                } else {
                    fallbackCopyText(textLines, onSuccess);
                }
            }

            document.getElementById('btnCopyWaQuotation')?.addEventListener('click', copyFormattedWhatsApp);
            document.getElementById('btnModalCopyWa')?.addEventListener('click', copyFormattedWhatsApp);

            // Listener Antrean Multi-Item Penawaran
            document.getElementById('btnAddToQuotationQueue')?.addEventListener('click',
                addCurrentMerchItemToQueue);
            document.getElementById('btnClearQuotationQueue')?.addEventListener('click', function() {
                quotationQueue = [];
                calculateTaxAndTotal();
                showNotificationToast('Daftar Dikosongkan',
                    'Semua item merchandise dalam daftar penawaran telah dihapus.', 'info');
            });
            document.getElementById('quotationQueueList')?.addEventListener('click', function(e) {
                const removeBtn = e.target.closest('.btn-remove-queue-item');
                if (!removeBtn) return;
                const qId = parseInt(removeBtn.getAttribute('data-queue-id'), 10);
                quotationQueue = quotationQueue.filter(item => item.queueId !== qId);
                calculateTaxAndTotal();
            });

            // 10. Tombol Cetak SPH
            document.getElementById('btnModalPrint')?.addEventListener('click', function() {
                window.print();
            });

            // 11. Tombol Reset Form (Konsisten dengan Kalender)
            document.getElementById('btnResetMerchForm')?.addEventListener('click', function() {
                // Reset Pelanggan, Kontak, Lokasi & Catatan
                const custSelect = document.getElementById('merch_customer_id');
                if (typeof $ !== 'undefined') {
                    $('#merch_customer_id').val('').trigger('change.select2');
                    $('#cetakia_user_id').val($('#cetakia_user_id option:first').val()).trigger(
                        'change.select2');
                    $('#cetakia_terms').val('0').trigger('change.select2');
                    $('#tax_enabled_check').prop('checked', false);
                    const liveTaxDetails = document.getElementById('liveTaxDetailsRow');
                    if (liveTaxDetails) liveTaxDetails.style.display = 'none';

                    // Reset Diskon
                    const discountNoneRadio = document.querySelector(
                        'input[name="discount_type"][value="none"]');
                    if (discountNoneRadio) discountNoneRadio.checked = true;
                    const discountValueField = document.getElementById('discountValueField');
                    if (discountValueField) discountValueField.hidden = true;
                    const discountValueInput = document.getElementById('discount_value');
                    if (discountValueInput) {
                        discountValueInput.disabled = true;
                        discountValueInput.value = '';
                    }
                    const discountSuffix = document.getElementById('discountSuffix');
                    if (discountSuffix) discountSuffix.textContent = '%';
                    const discWrap = document.getElementById('liveDiscountWrap');
                    if (discWrap) discWrap.style.display = 'none';

                    quotationQueue = [];
                    calculateTaxAndTotal();

                    $('#bill_to').val('');
                    $('#ship_to').val('');
                    const today = new Date().toISOString().split('T')[0];
                    const next30 = new Date();
                    next30.setDate(next30.getDate() + 30);
                    const next30Str =
                        `${next30.getFullYear()}-${String(next30.getMonth() + 1).padStart(2, '0')}-${String(next30.getDate()).padStart(2, '0')}`;
                    $('#quotation_date').val(today);
                    $('#quotation_expired').val(next30Str);
                    $('.btn-expire-preset-merch').removeClass('active');
                    $('.btn-expire-preset-merch[data-days="30"]').addClass('active');
                }
                const custHidden = document.getElementById('merch_customer_name');
                if (custHidden) custHidden.value = '';
                const custPhone = document.getElementById('merch_customer_phone');
                if (custPhone) custPhone.value = '';
                const customNotes = document.getElementById('merch_custom_notes');
                if (customNotes) customNotes.value = '';

                const locSelect = document.getElementById('merch_location_id');
                if (locSelect && locSelect.options.length > 0) {
                    locSelect.selectedIndex = 0;
                }

                // Reset Lanyard
                document.querySelector('input[name="lanyard_width"][value="2cm"]')?.click();
                document.querySelector('input[name="lanyard_package"][value="set"]')?.click();
                lanyardQty = 25;
                if (lanyardQtyInput) lanyardQtyInput.value = 25;
                document.querySelectorAll('#panelLanyard .quick-qty-btn').forEach(b => {
                    b.classList.toggle('active', b.getAttribute('data-qty') === '25');
                });

                // Reset Nametag
                document.querySelector('input[name="nametag_type"][value="resin"]')?.click();
                document.querySelector('input[name="nametag_fastener"][value="magnet"]')?.click();
                nametagQty = 10;
                if (nametagQtyInput) nametagQtyInput.value = 10;
                document.querySelectorAll('#panelNametag .quick-qty-btn').forEach(b => {
                    b.classList.toggle('active', b.getAttribute('data-qty') === '10');
                });

                // Reset Plakat
                document.querySelector('input[name="plakat_material"][value="akrilik"]')?.click();
                document.querySelector('input[name="plakat_thickness"][value="3mm"]')?.click();
                document.querySelector('input[name="plakat_base"][value="akrilik"]')?.click();
                document.querySelector('input[name="plakat_box"][value="box"]')?.click();
                plakatQty = 1;
                if (plakatQtyInput) plakatQtyInput.value = 1;
                document.querySelectorAll('#panelPlakat .quick-qty-btn').forEach(b => {
                    b.classList.toggle('active', b.getAttribute('data-qty') === '1');
                });
                const chkPlakatDes = document.getElementById('checkPlakatDesign');
                if (chkPlakatDes) chkPlakatDes.checked = false;
                plakatDesignFee = false;

                // Reset Nota
                document.querySelector('input[name="nota_paper"][value="ncr"]')?.click();
                document.querySelector('input[name="nota_ply"][value="2"]')?.click();
                document.querySelector('input[name="nota_ink"][value="1"]')?.click();
                const notaSel = document.getElementById('nota_size_select');
                if (notaSel) notaSel.value = '1/4';
                notaSize = '1/4';
                notaBooksPerRim = 40;
                notaRimQty = 1;
                if (notaQtyInput) notaQtyInput.value = 1;
                document.querySelectorAll('#panelNota .quick-qty-btn').forEach(b => {
                    b.classList.toggle('active', b.getAttribute('data-qty') === '1');
                });
                const chkNotaNum = document.getElementById('checkNotaNumerator');
                if (chkNotaNum) chkNotaNum.checked = true;
                notaNumerator = true;
                const chkNotaDes = document.getElementById('checkNotaDesign');
                if (chkNotaDes) chkNotaDes.checked = false;
                notaDesignFee = false;

                // Reset Mug
                mugQty = 12;
                if (mugQtyInput) mugQtyInput.value = 12;
                document.querySelectorAll('#panelMug .quick-qty-btn').forEach(b => {
                    b.classList.toggle('active', b.getAttribute('data-qty') === '12');
                });

                // Reset PVC Card
                pvcCardQty = 20;
                if (pvcCardQtyInput) pvcCardQtyInput.value = 20;
                document.querySelectorAll('#panelPvcCard .quick-qty-btn').forEach(b => {
                    b.classList.toggle('active', b.getAttribute('data-qty') === '20');
                });

                // Reset Akrilik UV
                document.querySelector('input[name="akrilik_variant"][value="gantungan"]')?.click();
                akrilikUvQty = 10;
                if (akrilikUvQtyInput) akrilikUvQtyInput.value = 10;
                document.querySelectorAll('#panelAkrilikUv .quick-qty-btn').forEach(b => {
                    b.classList.toggle('active', b.getAttribute('data-qty') === '10');
                });

                if (typeof $ !== 'undefined' && $.fn.select2) {
                    $('#merch_customer_id').trigger('change.select2');
                    $('#merch_location_id').trigger('change.select2');
                    $('#nota_size_select').trigger('change.select2');
                }

                updateCalculation();
                renderMatrixTable();
                showMerchToast('Formulir Direset',
                    'Spesifikasi dan informasi pelanggan dikembalikan ke pengaturan awal.');
            });

            // Inisialisasi awal kalkulasi & tabel
            updateCalculation();
            renderMatrixTable();

            // =========================================================
            // CETAKIA INTEGRATION LOGIC (DEV MODE)
            // =========================================================

            function showNotificationToast(title, desc, type = 'success') {
                let container = document.getElementById('notifToastContainer');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'notifToastContainer';
                    container.style.cssText =
                        'position: fixed; top: 24px; right: 24px; z-index: 99999; display: flex; flex-direction: column; gap: 10px; pointer-events: none;';
                    document.body.appendChild(container);
                }
                const toast = document.createElement('div');
                toast.style.cssText =
                    'pointer-events: auto; min-width: 300px; max-width: 420px; background: var(--bg-card); border-left: 4px solid ' +
                    (type === 'error' ? '#ef4444' : (type === 'warning' ? '#f59e0b' : '#10b981')) +
                    '; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.25); border-radius: 10px; padding: 14px 16px; display: flex; align-items: flex-start; gap: 12px; transition: all 0.3s ease; transform: translateX(120%); opacity: 0;';
                const iconColor = type === 'error' ? '#ef4444' : (type === 'warning' ? '#f59e0b' : '#10b981');
                const iconClass = type === 'error' ? 'bi-exclamation-circle-fill' : (type === 'warning' ?
                    'bi-exclamation-triangle-fill' : 'bi-check-circle-fill');
                toast.innerHTML = `
                    <i class="bi ${iconClass}" style="color: ${iconColor}; font-size: 20px; margin-top: 2px;"></i>
                    <div style="flex: 1;">
                        <div style="font-weight: 700; font-size: 13.5px; color: var(--t-base); margin-bottom: 3px;">${title}</div>
                        <div style="font-size: 12.5px; color: var(--t-muted); line-height: 1.4;">${desc}</div>
                    </div>
                    <button type="button" style="background: none; border: none; font-size: 16px; color: var(--t-muted); cursor: pointer; padding: 0 4px; line-height: 1;">&times;</button>
                `;
                container.appendChild(toast);
                requestAnimationFrame(() => {
                    toast.style.transform = 'translateX(0)';
                    toast.style.opacity = '1';
                });
                const closeToast = () => {
                    toast.style.transform = 'translateX(120%)';
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 350);
                };
                toast.querySelector('button').addEventListener('click', closeToast);
                setTimeout(closeToast, 3500);
            }

            // Buka Modal Konfirmasi Kirim Penawaran
            $('#btnSendToCetakia').on('click', function(e) {
                e.preventDefault();

                if (!latestMerchCalculation && quotationQueue.length === 0) {
                    showNotificationToast('Perhitungan Belum Siap',
                        'Silakan tentukan spesifikasi merchandise terlebih dahulu hingga hasil hitungan muncul.',
                        'warning');
                    return;
                }

                const customerId = $('#merch_customer_id').val();
                if (!customerId) {
                    showNotificationToast('Pilih Pelanggan',
                        'Silakan pilih Nama Pelanggan (Cetakia) terlebih dahulu.', 'warning');
                    $('#merch_customer_id').select2('open');
                    return;
                }

                const userId = $('#cetakia_user_id').val();
                if (!userId) {
                    showNotificationToast('Pilih Sales PIC',
                        'Silakan pilih Sales / PIC Penanggung Jawab terlebih dahulu.', 'warning');
                    $('#cetakia_user_id').select2('open');
                    return;
                }

                const billTo = ($('#bill_to').val() || '').trim();
                const shipTo = ($('#ship_to').val() || '').trim();
                if (!billTo || !shipTo) {
                    showNotificationToast('Alamat Belum Lengkap',
                        'Silakan lengkapi Alamat Penagihan (Bill To) dan Alamat Pengiriman (Ship To).',
                        'warning');
                    return;
                }

                const custName = $('#merch_customer_id option:selected').data('name') || $(
                    '#merch_customer_id option:selected').text().trim() || 'Pelanggan Terpilih';
                const salesName = $('#cetakia_user_id option:selected').text().trim() || '-';
                const termsVal = parseInt($('#cetakia_terms').val() || '0');
                const termsText = $('#cetakia_terms option:selected').text().trim() || 'Cash / Tunai';

                if (quotationQueue.length > 0) {
                    const s = computeMerchQueueSummary();
                    const itemsPayload = s.items.map(toCetakiaMerchItemObject);

                    $('#confirmCustomerName').text(custName);
                    $('#confirmSalesName').text(salesName);
                    const confirmListHtml = `
                        <div><strong>${s.count} Item Merchandise</strong> (${escapeHtmlMerch(s.qtySummary)})</div>
                        <div class="confirm-items-scroll">
                            ${s.items.map((it, idx) => `
                                            <div class="confirm-item-chip">
                                                <span class="confirm-item-chip-name">${idx + 1}. ${escapeHtmlMerch(it.productName)} (${it.qty.toLocaleString('id-ID')}${it.unitSuffix})</span>
                                                <span class="confirm-item-chip-val">${formatRupiah(it.lineAmount)}</span>
                                            </div>
                                        `).join('')}
                        </div>
                    `;
                    $('#confirmItemDesc').html(confirmListHtml);
                    $('#confirmTermsText').text(termsText);
                    $('#confirmSubtotalVal').text(formatRupiah(s.subTotal));
                    if (s.discountAmount > 0) {
                        $('#confirmDiscountRow').css('display', 'flex');
                        $('#confirmDiscountLabel').text(s.discountLabel || '-');
                        $('#confirmDiscountText').text('- ' + formatRupiah(s.discountAmount));
                    } else {
                        $('#confirmDiscountRow').hide();
                    }
                    $('#confirmTaxText').text(s.isTax ? ('+ ' + formatRupiah(s.taxAmount)) :
                        'Non-PPN (0%)');
                    $('#confirmGrandTotal').text(formatRupiah(s.grandTotal));

                    pendingCetakiaPayload = {
                        customer_id: customerId,
                        customer_name: custName,
                        customer_phone: ($('#merch_customer_phone').val() || '').trim(),
                        sales_name: salesName,
                        estimation_type: 'merchandise',
                        location_id: $('#merch_location_id').val() || null,
                        price_type: 'general',
                        user_id: userId,
                        quotation_date: $('#quotation_date').val() || new Date().toISOString().split(
                            'T')[0],
                        quotation_expired: $('#quotation_expired').val() || new Date(Date.now() + 30 *
                            86400000).toISOString().split('T')[0],
                        bill_to: billTo,
                        ship_to: shipTo,
                        notes: ($('#merch_custom_notes').val() || '').trim(),
                        terms: termsVal,
                        sub_total: s.subTotal,
                        discount_enabled: s.discountAmount > 0,
                        discount_type: s.discountType,
                        discount: s.discountValue,
                        discount_amount: s.discountAmount,
                        tax_enabled: s.isTax,
                        tax: s.isTax ? 11 : 0,
                        tax_amount: s.taxAmount,
                        pph_enabled: false,
                        pph: 0,
                        pph_amount: 0,
                        grand_total: s.grandTotal,
                        items: itemsPayload,
                        _display: {
                            customerName: custName,
                            salesName: salesName,
                            grandTotal: s.grandTotal
                        }
                    };
                } else {
                    const isTax = $('#tax_enabled_check').is(':checked');
                    const subtotal = Number(latestMerchCalculation.subtotal) || 0;
                    const qty = Number(latestMerchCalculation.qty) || 1;
                    const disc = readActiveGlobalDiscount(subtotal);
                    const dpp = Math.max(0, subtotal - disc.amount);
                    const taxAmt = isTax ? Math.round(dpp * 0.11) : 0;
                    const grandTotal = dpp + taxAmt;

                    const singleItem = buildMerchQueueItemFromCalc(latestMerchCalculation);
                    const singleCetakiaItem = toCetakiaMerchItemObject(singleItem);

                    // Update info di Modal Konfirmasi
                    $('#confirmCustomerName').text(custName);
                    $('#confirmSalesName').text(salesName);
                    $('#confirmItemDesc').text(singleItem.productName + ' (' + qty.toLocaleString('id-ID') +
                        singleItem.unitSuffix + ')');
                    $('#confirmTermsText').text(termsText);
                    $('#confirmSubtotalVal').text(formatRupiah(subtotal));
                    if (disc.amount > 0) {
                        $('#confirmDiscountRow').css('display', 'flex');
                        $('#confirmDiscountLabel').text(disc.label || '-');
                        $('#confirmDiscountText').text('- ' + formatRupiah(disc.amount));
                    } else {
                        $('#confirmDiscountRow').hide();
                    }
                    $('#confirmTaxText').text(isTax ? ('+ ' + formatRupiah(taxAmt)) : 'Non-PPN (0%)');
                    $('#confirmGrandTotal').text(formatRupiah(grandTotal));

                    // Simpan payload siap kirim
                    pendingCetakiaPayload = {
                        customer_id: customerId,
                        customer_name: custName,
                        customer_phone: ($('#merch_customer_phone').val() || '').trim(),
                        sales_name: salesName,
                        estimation_type: 'merchandise',
                        location_id: $('#merch_location_id').val() || null,
                        price_type: 'general',
                        user_id: userId,
                        quotation_date: $('#quotation_date').val() || new Date().toISOString().split(
                            'T')[0],
                        quotation_expired: $('#quotation_expired').val() || new Date(Date.now() + 30 *
                            86400000).toISOString().split('T')[0],
                        bill_to: billTo,
                        ship_to: shipTo,
                        notes: ($('#merch_custom_notes').val() || '').trim(),
                        terms: termsVal,
                        sub_total: subtotal,
                        discount_enabled: disc.amount > 0,
                        discount_type: disc.type,
                        discount: disc.value,
                        discount_amount: disc.amount,
                        tax_enabled: isTax,
                        tax: isTax ? 11 : 0,
                        tax_amount: taxAmt,
                        pph_enabled: false,
                        pph: 0,
                        pph_amount: 0,
                        grand_total: grandTotal,
                        items: [singleCetakiaItem],
                        _display: {
                            customerName: custName,
                            salesName: salesName,
                            grandTotal: grandTotal
                        }
                    };
                }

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
                    url: '{{ route('admin_cetakia_quotation_store') }}',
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
                            const qCode = (res.data.quotation && res.data.quotation
                                .quotation_code) ? res.data.quotation.quotation_code : (res
                                .data.quotation_code || res.data.code || '-');
                            const localCode = res.data.local_estimation_code || '';
                            $('#cetakiaSuccessCode').text(qCode);
                            $('#cetakiaSuccessCustomer').text(disp.customerName || '-');
                            $('#cetakiaSuccessSales').text(disp.salesName || '-');
                            $('#cetakiaSuccessGrandTotal').text(formatRupiah(disp.grandTotal ||
                                0));
                            if (localCode) {
                                $('#cetakiaSuccessLocalCode').text(localCode);
                                $('#wrapLocalEstimationCode').css('display', 'flex');
                            } else {
                                $('#wrapLocalEstimationCode').hide();
                            }
                            $('#modalCetakiaSuccess').addClass('is-open');
                            const notifMsg = localCode ?
                                ('Penawaran ' + qCode + ' (' + localCode +
                                    ') telah resmi tercatat di Cetakia & tersimpan di Riwayat Estimasi.'
                                ) :
                                ('Penawaran ' + qCode +
                                    ' telah resmi tercatat di Cetakia (Dev Mode).');
                            showNotificationToast('Quotation Berhasil!', notifMsg, 'success');
                        } else {
                            showNotificationToast('Pemberitahuan Cetakia', res.message ||
                                'Gagal membuat penawaran di Cetakia.', 'error');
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
                    fallbackCopyText(code, function() {
                        showNotificationToast('Nomor Disalin!', 'Kode penawaran ' + code +
                            ' telah disalin ke clipboard.', 'success');
                    });
                }
            });

            // Overlay & Escape Key Handlers
            const confirmOverlay = document.getElementById('modalCetakiaConfirm');
            if (confirmOverlay) {
                confirmOverlay.addEventListener('click', function(e) {
                    if (e.target === this) $('#modalCetakiaConfirm').removeClass('is-open');
                });
            }
            const successOverlay = document.getElementById('modalCetakiaSuccess');
            if (successOverlay) {
                successOverlay.addEventListener('click', function(e) {
                    if (e.target === this) $('#modalCetakiaSuccess').removeClass('is-open');
                });
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' || e.key === 'Esc') {
                    $('#modalCetakiaConfirm').removeClass('is-open');
                    $('#modalCetakiaSuccess').removeClass('is-open');
                }
            });

        });
    </script>
@endsection
