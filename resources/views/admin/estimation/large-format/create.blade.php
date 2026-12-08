@extends('admin_master')

@section('contents')
    <style>
        /* =========================================================
                   RESPONSIVE GRID SYSTEM (KONSISTEN DENGAN DIGITAL PRINT A3+)
                ========================================================= */
        .lf-estimator-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            width: 100%;
        }

        .lf-form-col {
            min-width: 0;
            width: 100%;
        }

        .lf-summary-col {
            min-width: 0;
            width: 100%;
        }

        .lf-size-item-row {
            padding: 14px;
            margin: 0 0 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--bg-muted);
        }

        .lf-size-items-container {
            grid-column: 1 / -1;
            min-width: 0;
        }

        .lf-size-item-row-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .lf-size-item-actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .lf-size-item-row .form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .lf-layout-preview-trigger {
            position: relative;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 14px;
            margin: 0 0 18px;
            text-align: left;
            border: 1px solid rgba(37, 99, 235, 0.28);
            border-radius: 12px;
            color: var(--t-base);
            background: linear-gradient(115deg, rgba(37, 99, 235, 0.1), var(--bg-card) 58%);
            cursor: pointer;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }

        .lf-layout-preview-trigger:disabled {
            opacity: 0.76;
            cursor: not-allowed;
        }

        .lf-layout-preview-trigger:not(:disabled):hover {
            border-color: var(--primary);
            box-shadow: 0 8px 22px rgba(37, 99, 235, 0.13);
            transform: translateY(-1px);
        }

        .lf-layout-preview-trigger:focus-visible {
            outline: 3px solid rgba(37, 99, 235, 0.35);
            outline-offset: 2px;
        }

        .lf-layout-preview-thumb-wrap {
            position: relative;
            flex: 0 0 240px;
            width: 240px;
            padding: 6px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--bg-muted);
        }

        .lf-layout-preview-canvas {
            display: block;
            width: 100%;
            height: 92px;
            border-radius: 6px;
            background: var(--bg-muted);
        }

        .lf-layout-preview-thumb-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 7px;
            border: 1px solid var(--border);
            border-radius: 999px;
            color: var(--t-base);
            background: var(--bg-card);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.45px;
            text-transform: uppercase;
        }

        .lf-layout-preview-trigger-copy {
            flex: 1;
            min-width: 0;
        }

        .lf-layout-preview-eyebrow {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 5px;
            color: var(--primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.75px;
            text-transform: uppercase;
        }

        .lf-layout-preview-trigger-title {
            display: block;
            color: var(--t-base);
            font-size: 15px;
            font-weight: 800;
            line-height: 1.3;
        }

        .lf-layout-preview-trigger-label {
            display: block;
            margin-top: 4px;
            color: var(--t-muted);
            font-size: 12px;
            line-height: 1.4;
        }

        .lf-layout-preview-trigger-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 10px;
        }

        .lf-layout-preview-trigger-stats span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 8px;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: var(--t-base);
            background: var(--bg-muted);
            font-size: 10.5px;
            font-weight: 700;
        }

        .lf-layout-preview-trigger-stats i {
            color: var(--primary);
        }

        .lf-layout-preview-cta {
            display: flex;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--primary);
            background: var(--bg-muted);
            font-size: 15px;
        }

        .lf-layout-preview-overview {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin: 0 0 16px;
        }

        .lf-layout-preview-overview-card {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--bg-muted);
        }

        .lf-layout-preview-overview-icon {
            display: grid;
            flex: 0 0 32px;
            width: 32px;
            height: 32px;
            place-items: center;
            border-radius: 9px;
            color: var(--primary);
            background: rgba(37, 99, 235, 0.12);
        }

        .lf-layout-preview-overview-card div>span {
            display: block;
            color: var(--t-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.35px;
            text-transform: uppercase;
        }

        .lf-layout-preview-overview-card strong {
            display: block;
            margin-top: 2px;
            color: var(--t-base);
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .lf-layout-preview-stage {
            width: 100%;
            min-height: 150px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: linear-gradient(145deg, var(--bg-card), var(--bg-muted));
            overflow: hidden;
        }

        .lf-layout-preview-stage canvas {
            display: block;
            width: 100%;
            height: auto;
            min-height: 150px;
        }

        .lf-layout-preview-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .lf-layout-preview-controls button {
            padding: 7px 12px;
            border: 1px solid var(--border);
            border-radius: 7px;
            color: var(--t-base);
            background: var(--bg-card);
            cursor: pointer;
        }

        .lf-layout-preview-controls button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .lf-layout-preview-row-count {
            padding: 6px 10px;
            border: 1px solid var(--border);
            border-radius: 999px;
            color: var(--t-base);
            background: var(--bg-muted);
            font-size: 11px;
            font-weight: 700;
        }

        .lf-queue-panel {
            padding: 14px;
            margin-bottom: 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--bg-muted);
        }

        .lf-active-item-price {
            padding: 12px 14px;
            margin-bottom: 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--bg-card);
        }

        .lf-active-item-price .selling-price-box-label {
            color: var(--t-muted);
        }

        .lf-active-item-price .selling-price-box-val {
            font-size: 18px;
            font-weight: 600;
        }

        .lf-queue-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
        }

        .lf-queue-item:last-child {
            border-bottom: 0;
        }

        .shell select.select2-hidden-accessible {
            width: 1px !important;
            min-width: 1px !important;
            max-width: 1px !important;
            height: 1px !important;
            min-height: 1px !important;
            overflow: hidden !important;
        }

        .selling-price-box-sub {
            flex-wrap: wrap;
        }

        .selling-price-box-sub>div {
            flex: 1 1 140px;
            min-width: 0;
        }

        .breakdown-row>div,
        .total-hpp-bar>div {
            min-width: 0;
        }

        .tech-table-scroll {
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        @media (max-width: 520px) {
            .lf-layout-preview-trigger {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .lf-layout-preview-thumb-wrap {
                flex: 0 0 auto;
                width: 100%;
            }

            .lf-layout-preview-cta {
                display: none;
            }

            .lf-layout-preview-overview {
                grid-template-columns: minmax(0, 1fr);
            }

            .lf-size-item-row {
                padding: 12px;
            }

            .lf-size-item-row .form-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 768px) {
            .form-module-card-head {
                flex-wrap: wrap;
                align-items: flex-start;
            }

            .form-module-head-left {
                width: 100%;
                min-width: 0;
            }

            .form-module-card-head #addAdditionalComponentButton {
                width: 100%;
                max-width: none !important;
                justify-content: center;
            }
        }

        @media (max-width: 380px) {
            .selling-price-box {
                padding: 14px;
            }

            .selling-price-box-val {
                font-size: 24px;
                overflow-wrap: anywhere;
            }

            .selling-price-box-sub {
                gap: 10px;
            }

            .selling-price-box-sub>div {
                flex-basis: 100%;
            }

            .selling-price-box-sub .sub-divider {
                padding: 8px 0 0;
                border-top: 1px solid var(--border);
                border-left: 0;
            }

            .total-hpp-bar {
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 8px;
            }

            .total-hpp-bar-val {
                margin-left: auto;
            }
        }

        @media (max-width: 640px) {
            .modal-head-custom {
                gap: 8px;
                padding: 14px;
            }

            .modal-head-custom>div {
                min-width: 0;
            }

            .modal-title-custom {
                font-size: 1rem;
                overflow-wrap: anywhere;
            }

            .modal-foot-custom {
                flex-wrap: wrap;
                padding: 12px;
            }

            .modal-foot-custom button {
                flex: 1 1 100%;
                justify-content: center;
                min-width: 0;
            }

            #modalLFQuotation .printable-table {
                width: 100%;
                table-layout: fixed;
                font-size: 11px;
            }

            #modalLFQuotation .printable-table th,
            #modalLFQuotation .printable-table td {
                padding: 7px !important;
                overflow-wrap: anywhere;
                word-break: normal;
            }

            #modalLFQuotation .printable-table th:nth-child(1),
            #modalLFQuotation .printable-table td:nth-child(1) {
                width: 42%;
            }

            #modalLFQuotation .printable-table th:nth-child(2),
            #modalLFQuotation .printable-table td:nth-child(2) {
                width: 18%;
            }

            #modalLFQuotation .printable-table th:nth-child(3),
            #modalLFQuotation .printable-table td:nth-child(3) {
                width: 19%;
            }

            #modalLFQuotation .printable-table th:nth-child(4),
            #modalLFQuotation .printable-table td:nth-child(4) {
                width: 21%;
            }
        }

        @media (max-width: 520px) {
            #modalLFTechnical .tech-kpi-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        /* =========================================================
                   MODULAR FORM CARDS STYLING (UX IMPROVEMENT)
                ========================================================== */
        .form-module-card {
            background: var(--bg-card);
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
            margin-bottom: 18px;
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
            margin: 22px 0;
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

        /* WhatsApp Copy Action Button & Toast */
        .btn-action-wa {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px 16px;
            border-radius: 9px;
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
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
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

        .ppn-toggle-switch input:checked+.ppn-toggle-slider {
            background-color: #2563eb;
            border-color: #3b82f6;
            box-shadow: 0 0 10px rgba(37, 99, 235, 0.45);
        }

        .ppn-toggle-switch input:checked+.ppn-toggle-slider:before {
            transform: translateX(18px);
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

        @media (min-width: 1024px) {
            .lf-estimator-grid {
                grid-template-columns: 1.25fr 1fr;
                gap: 24px;
                align-items: start;
            }

            .lf-sticky-card {
                position: sticky;
                top: 20px;
            }
        }

        /* =========================================================
                   PRICE LIST LARGE FORMAT MATRIX COMPONENT
                ========================================================= */
        .lf-matrix-col {
            grid-column: 1 / -1;
            min-width: 0;
            width: 100%;
            margin-top: 16px;
        }

        /* Matrix Card & Header Styling */
        .matrix-card {
            margin-top: 14px;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border);
            background: var(--bg-card);
            overflow: visible;
        }

        .matrix-card-head {
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
            background: var(--bg-card);
            margin-bottom: 0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .matrix-head-title-wrap {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            width: 100%;
        }

        .matrix-head-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.14) 0%, rgba(37, 99, 235, 0.04) 100%);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }

        .matrix-head-text {
            flex: 1;
            min-width: 0;
        }

        .matrix-head-eyebrow-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .matrix-eyebrow {
            color: var(--primary);
            font-weight: 700;
            letter-spacing: 0.6px;
            font-size: 11px;
        }

        .matrix-cat-badge {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary);
            font-weight: 700;
            border: 1px solid rgba(37, 99, 235, 0.25);
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
        }

        .matrix-title {
            font-size: 1.18rem;
            font-weight: 700;
            color: var(--t-base);
            margin: 3px 0 2px;
            letter-spacing: -0.01em;
            line-height: 1.3;
        }

        .matrix-subtitle {
            margin: 0;
            font-size: 12.5px;
            color: var(--t-muted);
            line-height: 1.4;
        }

        /* Matrix Toolbar: Structured Two-Row Responsive Layout */
        .matrix-toolbar {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }

        .matrix-toolbar-row-main {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            flex-wrap: wrap;
        }

        .matrix-toolbar-row-sub {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            width: 100%;
            padding-top: 4px;
            border-top: 1px dashed var(--border);
        }

        .matrix-filter-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .matrix-filter-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--t-muted);
            white-space: nowrap;
            margin: 0;
        }

        .matrix-cat-select-wrap {
            width: 170px;
        }

        .matrix-pagesize-select-wrap {
            width: 110px;
        }

        .matrix-tab-cluster {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: nowrap;
        }

        .matrix-tab-cluster-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--t-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        /* Matrix Tabs Segmented Control */
        .matrix-tab-container {
            display: inline-flex;
            gap: 4px;
            background: var(--bg-muted);
            padding: 3px;
            border-radius: 8px;
            border: 1px solid var(--border);
            height: 38px;
            align-items: center;
        }

        .matrix-tab-btn {
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background: transparent;
            color: var(--t-muted);
            transition: all 0.15s ease;
            white-space: nowrap;
            height: 30px;
            display: inline-flex;
            align-items: center;
        }

        .matrix-tab-btn:hover:not(.is-active) {
            color: var(--t-base);
            background: var(--bg-hover);
        }

        .matrix-tab-btn.is-active {
            background: var(--bg-card);
            color: var(--primary);
            box-shadow: var(--shadow-sm);
        }

        /* Toolbar Select2 Styling */
        .toolbar-select2-wrap .select2-container--default .select2-selection--single {
            height: 38px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            border-color: var(--border);
            background-color: var(--bg-card);
            display: flex;
            align-items: center;
        }

        .toolbar-select2-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
            padding-left: 10px;
            padding-right: 24px;
            color: var(--t-base);
        }

        .toolbar-select2-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
            right: 6px;
        }

        .toolbar-select2-wrap .select2-container--default.select2-container--focus .select2-selection--single,
        .toolbar-select2-wrap .select2-container--default.select2-container--open .select2-selection--single {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-ring);
        }

        /* Select2 Dropdown Global Dark/Light Theme Compatibility */
        .select2-container--default .select2-dropdown {
            background-color: var(--bg-card) !important;
            border: 1px solid var(--border) !important;
            border-radius: 8px !important;
            box-shadow: var(--shadow-lg) !important;
            z-index: 99999 !important;
            overflow: hidden;
        }

        .select2-container--default .select2-results__option {
            color: var(--t-base) !important;
            font-size: 12.5px !important;
            padding: 8px 12px !important;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: var(--primary) !important;
            color: #ffffff !important;
        }

        .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: var(--bg-muted) !important;
            color: var(--primary) !important;
            font-weight: 600 !important;
        }

        /* Matrix Search Filter with Flex 1 */
        .matrix-search-box {
            position: relative;
            display: inline-flex;
            align-items: center;
            flex: 1 1 200px;
            min-width: 170px;
        }

        .matrix-search-box i.bi-search {
            position: absolute;
            left: 12px;
            color: var(--t-muted);
            font-size: 13px;
            pointer-events: none;
        }

        .matrix-search-input {
            width: 100%;
            height: 38px;
            padding: 6px 30px 6px 34px;
            font-size: 12.5px;
            border: 1px solid var(--border);
            border-radius: 8px;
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

        /* =========================================================
                   SOLID, OPAQUE & PERFECTLY ALIGNED LARGE FORMAT TABLE (NO OVERLAP / TRANSPARENCY)
                ========================================================= */
        #lfPriceListTable {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            width: max-content;
            min-width: 100%;
        }

        /* Base Header Cell Styling */
        #lfPriceListTable thead th {
            box-sizing: border-box !important;
            white-space: nowrap !important;
            border-right: 1px solid var(--border) !important;
            border-bottom: 1px solid var(--border) !important;
            vertical-align: middle !important;
            font-size: 11.5px;
        }

        /* 1. Header Row 1 (Group Row: Biaya Produksi & Rekomendasi Harga Jual) - 42px Solid */
        #lfPriceListTable thead tr:nth-child(1) {
            height: 42px !important;
        }

        #lfPriceListTable thead tr:nth-child(1) th {
            position: sticky !important;
            top: 0 !important;
            height: 42px !important;
            max-height: 42px !important;
            line-height: 42px !important;
            padding: 0 14px !important;
            background-color: #172033 !important;
            color: #f1f5f9 !important;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            z-index: 12 !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead tr:nth-child(1) th {
            background-color: #e2e8f0 !important;
            color: #1e293b !important;
            border-bottom: 1px solid #cbd5e1 !important;
        }

        /* 2. Header Row 2 (Sub-Headers) - Pinned at top: 42px exactly, 38px Solid */
        #lfPriceListTable thead tr:nth-child(2) {
            height: 38px !important;
        }

        #lfPriceListTable thead tr:nth-child(2) th {
            position: sticky !important;
            top: 42px !important;
            height: 38px !important;
            max-height: 38px !important;
            line-height: 38px !important;
            padding: 0 14px !important;
            background-color: #121826 !important;
            color: #94a3b8 !important;
            font-weight: 600;
            z-index: 11 !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead tr:nth-child(2) th {
            background-color: #f1f5f9 !important;
            color: #475569 !important;
            border-bottom: 1px solid #cbd5e1 !important;
        }

        /* 3. Rowspan=2 Cells (No, Item Material, Ukuran Lebar) - 80px Solid spanning row 1 & 2 (42px + 38px) */
        #lfPriceListTable thead th[rowspan="2"] {
            top: 0 !important;
            height: 80px !important;
            max-height: 80px !important;
            line-height: normal !important;
            vertical-align: middle !important;
            z-index: 15 !important;
            background-color: #172033 !important;
            color: #f8fafc !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead th[rowspan="2"] {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }

        /* 4. Left Sticky Columns (No & Item Material) */
        #lfPriceListTable .details-digital-col-no {
            left: 0 !important;
            width: 44px;
            min-width: 44px;
            text-align: center;
        }

        #lfPriceListTable .details-digital-col-material {
            left: 44px !important;
            width: 320px;
            min-width: 300px;
            max-width: 360px;
            text-align: left;
            box-shadow: 3px 0 6px -2px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }

        #lfPriceListTable thead th.details-digital-sticky {
            z-index: 20 !important;
        }

        #lfPriceListTable tbody td.details-digital-sticky {
            position: sticky !important;
            z-index: 5 !important;
            background-color: #141b2d !important;
        }

        :root[data-theme="light"] #lfPriceListTable tbody td.details-digital-sticky {
            background-color: #ffffff !important;
        }

        #lfPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #1c2538 !important;
            background-image: none !important;
        }

        :root[data-theme="light"] #lfPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #f1f5f9 !important;
            background-image: none !important;
        }

        /* 5. 100% Solid Opaque Colors for Selling Price Headers (NO TRANSPARENCY / BLEEDING) */
        /* Harga Umum Header (Amber) */
        #lfPriceListTable thead th.col-price-general {
            background-color: #2b1f08 !important;
            color: #fbbf24 !important;
            font-weight: 700;
            border-bottom: 2px solid #f59e0b !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead th.col-price-general {
            background-color: #fef3c7 !important;
            color: #92400e !important;
            border-bottom: 2px solid #d97706 !important;
        }

        /* Harga Divisi Header (Violet) */
        #lfPriceListTable thead th.col-price-division {
            background-color: #1e172e !important;
            color: #c4b5fd !important;
            font-weight: 700;
            border-bottom: 2px solid #8b5cf6 !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead th.col-price-division {
            background-color: #ede9fe !important;
            color: #5b21b6 !important;
            border-bottom: 2px solid #7c3aed !important;
        }

        /* Harga Polos Header (Sky Cyan) */
        #lfPriceListTable thead th.col-price-plain {
            background-color: #0f2231 !important;
            color: #7dd3fc !important;
            font-weight: 700;
            border-bottom: 2px solid #0ea5e9 !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead th.col-price-plain {
            background-color: #e0f2fe !important;
            color: #0369a1 !important;
            border-bottom: 2px solid #0284c7 !important;
        }

        /* 6. Body Cells Color Coding for Selling Prices */
        #lfPriceListTable td.details-digital-price {
            font-variant-numeric: tabular-nums;
            font-weight: 700;
        }

        #lfPriceListTable td.details-digital-cost {
            font-variant-numeric: tabular-nums;
        }

        #lfPriceListTable tbody td.col-price-general {
            color: #fbbf24 !important;
            font-weight: 700;
        }

        :root[data-theme="light"] #lfPriceListTable tbody td.col-price-general {
            color: #b45309 !important;
        }

        #lfPriceListTable tbody td.col-price-division {
            color: #c4b5fd !important;
            font-weight: 700;
        }

        :root[data-theme="light"] #lfPriceListTable tbody td.col-price-division {
            color: #6d28d9 !important;
        }

        #lfPriceListTable tbody td.col-price-plain {
            color: #7dd3fc !important;
            font-weight: 700;
        }

        :root[data-theme="light"] #lfPriceListTable tbody td.col-price-plain {
            color: #0284c7 !important;
        }

        #lfPriceListTable tbody tr:hover td {
            background-color: #1c2538 !important;
            background-image: none !important;
        }

        :root[data-theme="light"] #lfPriceListTable tbody tr:hover td {
            background-color: #f1f5f9 !important;
            background-image: none !important;
        }

        /* Large Format Width Badges */
        .lf-width-badge {
            display: inline-block;
            padding: 2px 7px;
            background: var(--bg-muted);
            border-radius: 5px;
            font-size: 11.5px;
            color: var(--t-muted);
            border: 1px solid var(--border);
            margin: 1px 2px;
            white-space: nowrap;
        }

        /* Pagination Buttons */
        .price-page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 7px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-base);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .price-page-btn:hover:not(:disabled) {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--bg-hover);
        }

        .price-page-btn.is-active {
            background: var(--primary) !important;
            color: #fff !important;
            border-color: var(--primary) !important;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.35);
        }

        .price-page-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .col-hide {
            display: none !important;
        }

        /* Scope Tab Switcher: Cetak Meteran vs Paket Display */
        .matrix-scope-switcher {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--bg-muted);
            padding: 4px;
            border-radius: 10px;
            border: 1px solid var(--border);
            margin-top: 10px;
            width: fit-content;
        }

        .matrix-scope-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--t-muted);
            background: transparent;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .matrix-scope-tab:hover {
            color: var(--t-base);
        }

        .matrix-scope-tab.is-active {
            background: var(--bg-card);
            color: var(--primary);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            font-weight: 700;
        }

        /* =========================================================
                   CLEAN, SPACIOUS & MODERN DISPLAY PRICE LIST TABLE FOR LARGE FORMAT
                ========================================================= */
        #displayPriceListTable {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            width: 100%;
            min-width: 100%;
        }

        #displayPriceListTable thead th {
            box-sizing: border-box !important;
            white-space: nowrap !important;
            border-right: 1px solid var(--border) !important;
            border-bottom: 1px solid var(--border) !important;
            vertical-align: middle !important;
            font-size: 11.5px;
            position: sticky !important;
            top: 0 !important;
            height: 44px !important;
            max-height: 44px !important;
            line-height: 44px !important;
            padding: 0 16px !important;
            background-color: #172033 !important;
            color: #f1f5f9 !important;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            z-index: 12 !important;
        }

        :root[data-theme="light"] #displayPriceListTable thead th {
            background-color: #e2e8f0 !important;
            color: #1e293b !important;
            border-bottom: 1px solid #cbd5e1 !important;
        }

        /* Header Colors for Harga Umum & Harga Divisi */
        #displayPriceListTable thead th.col-display-group-gen {
            background-color: #2b1f08 !important;
            color: #fbbf24 !important;
            font-weight: 700;
            border-bottom: 2px solid #f59e0b !important;
        }

        :root[data-theme="light"] #displayPriceListTable thead th.col-display-group-gen {
            background-color: #fef3c7 !important;
            color: #92400e !important;
            border-bottom: 2px solid #d97706 !important;
        }

        #displayPriceListTable thead th.col-display-group-div {
            background-color: #1e172e !important;
            color: #c4b5fd !important;
            font-weight: 700;
            border-bottom: 2px solid #8b5cf6 !important;
        }

        :root[data-theme="light"] #displayPriceListTable thead th.col-display-group-div {
            background-color: #ede9fe !important;
            color: #5b21b6 !important;
            border-bottom: 2px solid #7c3aed !important;
        }

        /* Body Cells */
        #displayPriceListTable tbody td.col-display-col-gen {
            color: #fbbf24 !important;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        :root[data-theme="light"] #displayPriceListTable tbody td.col-display-col-gen {
            color: #b45309 !important;
        }

        #displayPriceListTable tbody td.col-display-col-div {
            color: #c4b5fd !important;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        :root[data-theme="light"] #displayPriceListTable tbody td.col-display-col-div {
            color: #6d28d9 !important;
        }

        #displayPriceListTable .details-digital-col-no {
            left: 0 !important;
            width: 48px;
            min-width: 48px;
            text-align: center;
        }

        #displayPriceListTable .details-digital-col-material {
            left: 48px !important;
            min-width: 340px;
            text-align: left;
            box-shadow: 3px 0 6px -2px rgba(0, 0, 0, 0.25);
        }

        #displayPriceListTable thead th.details-digital-sticky {
            z-index: 20 !important;
        }

        #displayPriceListTable tbody td.details-digital-sticky {
            position: sticky !important;
            z-index: 5 !important;
            background-color: #141b2d !important;
        }

        :root[data-theme="light"] #displayPriceListTable tbody td.details-digital-sticky {
            background-color: #ffffff !important;
        }

        #displayPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #1c2538 !important;
            background-image: none !important;
        }

        :root[data-theme="light"] #displayPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #f1f5f9 !important;
            background-image: none !important;
        }

        #displayPriceListTable tbody tr:hover td {
            background-color: #1c2538 !important;
            background-image: none !important;
        }

        :root[data-theme="light"] #displayPriceListTable tbody tr:hover td {
            background-color: #f1f5f9 !important;
            background-image: none !important;
        }

        /* Type Badges: Rangka Saja vs Paket Komplit */
        .display-type-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .display-type-pill--package {
            background: rgba(37, 99, 235, 0.12);
            color: #60a5fa;
            border: 1px solid rgba(37, 99, 235, 0.3);
        }

        :root[data-theme="light"] .display-type-pill--package {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .display-type-pill--frame {
            background: rgba(245, 158, 11, 0.12);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.35);
        }

        :root[data-theme="light"] .display-type-pill--frame {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .display-product-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 7px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
            background: var(--bg-muted);
            color: var(--t-muted);
            border: 1px solid var(--border);
        }

        /* RESPONSIVE MEDIA QUERIES FOR LARGE FORMAT MATRIX */
        @media (max-width: 991px) {
            .matrix-card-head {
                padding: 16px 16px;
                gap: 14px;
            }

            .matrix-toolbar-row-main {
                gap: 10px;
            }

            .matrix-search-box {
                flex: 1 1 100%;
                order: 3;
            }

            .matrix-filter-group.matrix-pagesize-group {
                margin-left: auto;
            }

            .matrix-toolbar-row-sub {
                gap: 12px;
            }

            #lfPriceListTable .details-digital-col-material {
                width: 250px;
                min-width: 230px;
                max-width: 260px;
            }
        }

        @media (max-width: 768px) {
            #lfPriceListTable .details-digital-col-material {
                width: 210px;
                min-width: 190px;
                max-width: 210px;
            }
        }

        @media (max-width: 640px) {
            .matrix-card-head {
                padding: 14px 12px;
            }

            .matrix-head-icon {
                width: 38px;
                height: 38px;
                font-size: 17px;
            }

            .matrix-title {
                font-size: 1.05rem;
            }

            .matrix-subtitle {
                font-size: 11.5px;
            }

            .matrix-toolbar-row-main {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .matrix-filter-group {
                display: flex;
                justify-content: space-between;
                width: 100%;
            }

            .matrix-cat-select-wrap,
            .matrix-pagesize-select-wrap {
                width: 160px;
            }

            .matrix-search-box {
                width: 100%;
                order: unset;
            }

            .matrix-toolbar-row-sub {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .matrix-tab-cluster {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
                width: 100%;
            }

            .matrix-tab-container {
                width: 100%;
                display: flex;
            }

            .matrix-tab-btn {
                flex: 1;
                justify-content: center;
                padding: 5px 6px;
                font-size: 11px;
            }

            .matrix-card-footer {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 10px;
            }

            #priceListInfo {
                text-align: center;
                width: 100%;
            }

            #priceListPagination {
                justify-content: center;
                width: 100%;
            }
        }

        /* Selling Price Box - Konsisten dengan A3+ */
        .selling-price-box {
            background: transparent;
            border: 0;
            border-radius: 0;
            padding: 0;
            margin-bottom: 0;
        }

        .selling-price-box-label {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .selling-price-box-val {
            font-size: 28px;
            font-weight: 800;
            color: var(--t-base);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .selling-price-box-sub {
            display: flex;
            gap: 16px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed var(--border);
            font-size: 13px;
        }

        .selling-price-box-sub .sub-label {
            color: var(--t-muted);
            font-size: 11.5px;
            display: block;
        }

        .selling-price-box-sub .sub-val {
            color: var(--t-base);
            font-weight: 700;
        }

        .sub-divider {
            padding-left: 16px;
            border-left: 1px solid var(--border);
        }

        .rounding-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--bg-muted);
            color: var(--t-muted);
            font-size: 11px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        /* Breakdown Rows */
        .breakdown-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 10px 12px;
            background: var(--bg-muted);
            border-radius: 8px;
            border: 1px solid var(--border);
            gap: 10px;
        }

        .breakdown-row-title {
            font-weight: 700;
            color: var(--t-base);
            font-size: 12.5px;
        }

        .breakdown-row-sub {
            color: var(--t-muted);
            font-size: 11.5px;
            display: block;
            margin-top: 2px;
        }

        .breakdown-row-cost {
            font-weight: 700;
            color: var(--t-base);
            font-size: 13px;
            white-space: nowrap;
        }

        /* Total HPP Bar */
        .total-hpp-bar {
            padding: 12px 14px;
            background: var(--bg-card);
            border-radius: 8px;
            border: 1.5px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 4px;
        }

        .total-hpp-bar-title {
            font-size: 12px;
            font-weight: 800;
            color: var(--t-base);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .total-hpp-bar-sub {
            font-size: 11.5px;
            color: var(--t-muted);
            margin-top: 2px;
        }

        .total-hpp-bar-val {
            font-size: 15px;
            font-weight: 800;
            color: var(--t-base);
        }

        .btn-back-header {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 8px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: var(--t-base);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-back-header:hover {
            background: var(--bg-hover);
            border-color: var(--primary);
            color: var(--primary);
        }

        /* Modal Custom Styles */
        .modal-overlay {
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
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.35);
            overflow: hidden;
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
            font-size: 20px;
            color: var(--t-muted);
            transition: color 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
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

        /* Printable Area */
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

        .printable-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 18px;
        }

        .printable-info-box {
            background: var(--bg-muted);
            padding: 12px 14px;
            border-radius: 6px;
            border: 1px solid var(--border);
            color: var(--t-base);
            font-size: 12.5px;
            line-height: 1.6;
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

        /* Detail Teknis Grid & Badges */
        .tech-spec-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .tech-spec-item {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
        }

        .tech-spec-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--t-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .tech-spec-value {
            font-size: 13px;
            font-weight: 700;
            color: var(--t-base);
            word-break: break-word;
        }

        .tech-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .tech-kpi-card {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .tech-kpi-card.highlight {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.08) 0%, rgba(37, 99, 235, 0.02) 100%);
            border-color: rgba(37, 99, 235, 0.3);
        }

        .tech-kpi-card.profit {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.06) 0%, rgba(37, 99, 235, 0.02) 100%);
            border-color: rgba(37, 99, 235, 0.25);
        }

        .tech-kpi-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--t-muted);
            margin-bottom: 4px;
        }

        .tech-kpi-val {
            font-size: 17px;
            font-weight: 800;
            color: var(--t-base);
        }

        /* Buttons Hover */
        .btn-preview-estimation:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-detail-estimation:hover {
            background: var(--bg-hover) !important;
            border-color: var(--primary) !important;
            color: var(--primary) !important;
            transform: translateY(-1px);
        }

        /* Mobile Responsive */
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

            .printable-info-grid {
                grid-template-columns: 1fr;
            }

            .printable-header {
                flex-direction: column;
                gap: 8px;
            }

            .tech-kpi-grid {
                grid-template-columns: 1fr 1fr;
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
            aside,
            #modalLFTechnical {
                display: none !important;
            }

            #modalLFQuotation.modal-overlay {
                display: block !important;
                position: static !important;
                background: transparent !important;
                padding: 0 !important;
                opacity: 1 !important;
                visibility: visible !important;
                backdrop-filter: none !important;
            }

            #modalLFQuotation .modal-head-custom,
            #modalLFQuotation .modal-foot-custom {
                display: none !important;
            }

            #modalLFQuotation .modal-content-custom {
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

        .spin {
            display: inline-block;
            animation: lfspin 1s linear infinite;
        }

        @keyframes lfspin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Custom Width Inputs (Material & Laminasi) - Theme adaptive (Light & Dark) */
        #material_custom_width,
        #lamination_custom_width {
            width: 100% !important;
            min-height: 42px !important;
            padding: 9px 12px !important;
            background-color: var(--bg-card) !important;
            color: var(--t-base) !important;
            border: 1px solid var(--border) !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-family: inherit !important;
            font-weight: 500 !important;
            outline: none !important;
            box-sizing: border-box !important;
            transition: border-color 0.18s, box-shadow 0.18s, background-color 0.18s !important;
        }

        #material_custom_width::placeholder,
        #lamination_custom_width::placeholder {
            color: var(--t-light) !important;
            font-weight: 400 !important;
            opacity: 0.8 !important;
        }

        #material_custom_width:hover,
        #lamination_custom_width:hover {
            border-color: var(--primary) !important;
        }

        #material_custom_width:focus,
        #lamination_custom_width:focus {
            border-color: var(--primary) !important;
            background-color: var(--bg-card) !important;
            box-shadow: 0 0 0 3px var(--primary-soft) !important;
        }

        #material_custom_width:disabled,
        #lamination_custom_width:disabled {
            background-color: var(--bg-muted) !important;
            color: var(--t-light) !important;
            opacity: 0.65 !important;
            cursor: not-allowed !important;
        }

        .global-pricing-controls {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 12px;
            border-radius: 10px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            margin-bottom: 10px;
        }

        .global-pricing-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
        }

        .global-pricing-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--t-muted);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .global-discount-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .global-discount-pill {
            position: relative;
            flex: 1 1 auto;
            min-width: max-content;
            margin: 0;
            cursor: pointer;
        }

        .global-discount-pill input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .global-discount-pill-body {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg-muted);
            color: var(--t-muted);
            font-size: 11.5px;
            font-weight: 600;
            text-align: center;
            user-select: none;
            transition: all 0.15s ease;
        }

        .global-discount-pill:hover .global-discount-pill-body {
            border-color: rgba(37, 99, 235, 0.45);
            color: var(--t-base);
        }

        .global-discount-pill input[type="radio"]:checked+.global-discount-pill-body {
            background: rgba(37, 99, 235, 0.14);
            border-color: var(--primary);
            color: var(--primary);
            font-weight: 700;
            box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.18);
        }

        .global-discount-value-row {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .global-discount-value-row[hidden] {
            display: none !important;
        }

        .global-discount-input-group {
            display: flex;
            align-items: stretch;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg-muted);
            transition: border-color 0.15s ease;
        }

        .global-discount-input-group:focus-within {
            border-color: var(--primary);
        }

        .global-discount-input-group .input {
            flex: 1;
            min-width: 0;
            padding: 7px 10px;
            border: none !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            font-size: 13px;
            font-weight: 600;
        }

        .global-discount-unit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 11px;
            border-left: 1px solid var(--border);
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .lf-global-quote-totals {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--bg-muted);
        }

        .lf-global-quote-total-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            color: var(--t-muted);
            font-size: 12px;
        }

        .lf-global-quote-total-row strong {
            color: var(--t-base);
            text-align: right;
            white-space: nowrap;
        }

        .lf-global-quote-discount-row,
        .lf-global-quote-tax-row {
            color: #dc2626;
        }

        .lf-global-quote-discount-row strong {
            color: #dc2626;
        }

        .lf-global-quote-tax-row,
        .lf-global-quote-tax-row strong {
            color: #2563eb;
        }

        .lf-global-quote-grand-total {
            align-items: center;
            margin: 4px -4px -4px;
            padding: 12px;
            border: 1px solid rgba(37, 99, 235, 0.32);
            border-radius: 8px;
            background: rgba(37, 99, 235, 0.09);
            color: var(--t-base);
            font-size: 13px;
            font-weight: 800;
        }

        .lf-global-quote-grand-total strong {
            color: var(--primary);
            font-size: 20px;
            font-weight: 800;
        }

        @media (max-width: 420px) {
            .global-discount-pills {
                flex-direction: column;
            }

            .global-discount-pill {
                width: 100%;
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
                            ESTIMASI PRODUKSI LARGE FORMAT
                        </span>
                        <h1 class="hero-title" style="margin: 6px 0 8px;">
                            Buat Estimasi Large Format
                        </h1>
                        <p class="hero-sub" style="margin: 0;">
                            Kalkulasi cepat dan presisi untuk spanduk, banner, sticker outdoor/indoor, display, dan
                            konfigurasi bahan roll dengan simulasi layout baris serta finishing.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin_home') }}" class="btn-back-header">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </section>

                <div class="lf-estimator-grid">

                    {{-- =========================================================
                        KOLOM KIRI: FORM ESTIMASI LARGE FORMAT
                    ========================================================== --}}
                    <div class="lf-form-col">
                        {{-- FORM ESTIMASI LF --}}
                        <form action="{{ route('admin_store_lf') }}" method="POST" id="largeFormatEstimationForm">
                            @csrf

                            {{-- Hidden inputs custom size & display identity --}}
                            <input type="hidden" name="material_price_size_id" id="material_price_size_id">
                            <input type="hidden" name="lamination_price_size_id" id="lamination_price_size_id">
                            <input type="hidden" name="display_configuration_id" id="display_configuration_id">
                            <input type="hidden" name="display_product_id" id="display_product_id">
                            <input type="hidden" name="display_component_id" id="display_component_id">
                            <input type="hidden" name="display_component_type" id="display_component_type">

                            {{-- =========================================================
                                1. INFORMASI PELANGGAN & LOKASI
                            ========================================================== --}}
                            <section class="card form-module-card">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">1</div>
                                        <div>
                                            <h3 class="form-module-title">Informasi Pelanggan &amp; Lokasi</h3>
                                            <p class="form-module-subtitle">Cabang operasional, level harga, sales PIC, dan
                                                data penawaran resmi Cetakia.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">

                                    <div class="form-grid">
                                        {{-- Lokasi --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="location_id">
                                                Lokasi
                                                <span class="req">*</span>
                                            </label>

                                            <select id="location_id" name="location_id" class="select select2" required>
                                                <option value="">Pilih Lokasi</option>
                                                @foreach ($locations as $location)
                                                    <option value="{{ $location->id }}"
                                                        {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                                        {{ $location->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Vendor (Khusus Outsourcing) --}}
                                        <div class="field" id="vendorField" style="margin-bottom: 20px; display: none;">
                                            <label class="field-label" for="vendor_id">
                                                Vendor
                                                <span class="req">*</span>
                                            </label>

                                            <select id="vendor_id" name="vendor_id" class="select select2">
                                                <option value="">Pilih Vendor</option>
                                                @foreach ($vendors as $vendor)
                                                    <option value="{{ $vendor->id }}">
                                                        {{ $vendor->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Pilihan Harga --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="price_type">
                                                Pilihan Harga
                                                <span class="req">*</span>
                                            </label>

                                            <select id="price_type" name="price_type" class="select select2" required>
                                                <option value="general" selected>Harga Umum</option>
                                                <option value="division">Harga Divisi</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Informasi Sales & Syarat Pembayaran (Cetakia Integration) --}}
                                    <div class="form-grid">
                                        {{-- Sales / PIC Penanggung Jawab --}}
                                        <div class="field" style="margin-bottom: 16px;">
                                            <label class="field-label" for="cetakia_user_id">
                                                Sales / PIC Penanggung Jawab <span style="color: #ef4444;">*</span>
                                            </label>
                                            <select id="cetakia_user_id" name="user_id" class="select select2">
                                                <option value="">-- Pilih Sales (Cetakia) --</option>
                                                @foreach ($salesUsers ?? [] as $sales)
                                                    <option value="{{ $sales['id'] }}"
                                                        {{ $loop->first ? 'selected' : '' }}>
                                                        {{ $sales['name'] }}
                                                        ({{ $sales['role_name'] ?? ($sales['role'] ?? 'Sales') }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="field-help">Digunakan untuk penerbitan kode penawaran resmi
                                                Cetakia.</small>
                                        </div>

                                        {{-- Syarat Pembayaran (Terms) --}}
                                        <div class="field" style="margin-bottom: 16px;">
                                            <label class="field-label" for="cetakia_terms">
                                                Syarat Pembayaran (Terms)
                                            </label>
                                            <select id="cetakia_terms" name="terms" class="select select2">
                                                <option value="0" selected>Cash / Tunai (0 Hari)</option>
                                                <option value="7">Kredit 7 Hari</option>
                                                <option value="14">Kredit 14 Hari</option>
                                                <option value="30">Kredit 30 Hari</option>
                                            </select>
                                            <small class="field-help">Durasi tempo pembayaran yang disepakati.</small>
                                        </div>
                                    </div>

                                    {{-- Informasi Pelanggan (Untuk Surat Penawaran & Cetakia) --}}
                                    <div class="form-grid">
                                        {{-- Nama Pelanggan (Select2 Cetakia) --}}
                                        <div class="field" style="margin-bottom: 16px;">
                                            <label class="field-label" for="customer_id">
                                                Nama Pelanggan / Perusahaan (Cetakia) <span
                                                    style="color: #ef4444;">*</span>
                                            </label>
                                            <select id="customer_id" name="customer_id" class="select"
                                                style="width: 100%;">
                                                <option value="">-- Pilih Pelanggan (Cetakia) --</option>
                                            </select>
                                            <input type="hidden" id="customer_name" name="customer_name"
                                                value="">
                                        </div>

                                        {{-- No. WhatsApp / Telepon --}}
                                        <div class="field" style="margin-bottom: 16px;">
                                            <label class="field-label" for="customer_phone">
                                                No. WhatsApp / Telepon (Opsional)
                                            </label>
                                            <input type="text" id="customer_phone" name="customer_phone"
                                                class="input" placeholder="Contoh: 08123456789">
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
                                            <button type="button" id="btn_copy_bill_to_lf" class="btn-copy-address"
                                                title="Salin Alamat Penagihan ke Alamat Pengiriman">
                                                <i class="bi bi-copy"></i> Sama dgn Bill To
                                            </button>
                                        </div>

                                        <div class="form-grid">
                                            {{-- Alamat Penagihan (Bill To) --}}
                                            <div class="field" style="margin-bottom: 0;">
                                                <label class="field-label" for="bill_to"
                                                    style="font-size: 12px; margin-bottom: 4px; color: var(--t-muted);">
                                                    Alamat Penagihan (Bill To) <span class="req"
                                                        style="color: #ef4444;">*</span>
                                                </label>
                                                <textarea id="bill_to" name="bill_to" class="input address-textarea" rows="2"
                                                    style="height: auto; min-height: 58px; resize: vertical;" placeholder="Alamat penagihan pelanggan..."></textarea>
                                            </div>

                                            {{-- Alamat Pengiriman (Ship To) --}}
                                            <div class="field" style="margin-bottom: 0;">
                                                <label class="field-label" for="ship_to"
                                                    style="font-size: 12px; margin-bottom: 4px; color: var(--t-muted);">
                                                    Alamat Pengiriman (Ship To) <span class="req"
                                                        style="color: #ef4444;">*</span>
                                                </label>
                                                <textarea id="ship_to" name="ship_to" class="input address-textarea" rows="2"
                                                    style="height: auto; min-height: 58px; resize: vertical;" placeholder="Alamat tujuan pengiriman..."></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Masa Berlaku & Tanggal Penawaran (Cetakia Quotation) --}}
                                    <div class="form-grid">
                                        {{-- Tanggal Penawaran --}}
                                        <div class="field" style="margin-bottom: 16px;">
                                            <label class="field-label" for="quotation_date">
                                                Tanggal Penawaran
                                            </label>
                                            <input type="date" id="quotation_date" name="quotation_date"
                                                class="input" value="{{ date('Y-m-d') }}">
                                        </div>

                                        {{-- Masa Berlaku Penawaran --}}
                                        <div class="field" style="margin-bottom: 16px;">
                                            <div
                                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                                <label class="field-label" for="quotation_expired"
                                                    style="margin-bottom: 0;">
                                                    Masa Berlaku Penawaran (Expired)
                                                </label>
                                                <div style="display: flex; gap: 5px;">
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-lf"
                                                        data-days="3" title="Berlaku 3 Hari">+3 Hr</button>
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-lf"
                                                        data-days="7" title="Berlaku 7 Hari">+7 Hr</button>
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-lf"
                                                        data-days="14" title="Berlaku 14 Hari">+14 Hr</button>
                                                    <button type="button"
                                                        class="quote-preset-btn btn-expire-preset-lf active"
                                                        data-days="30" title="Berlaku 30 Hari">+30 Hr</button>
                                                </div>
                                            </div>
                                            <input type="date" id="quotation_expired" name="quotation_expired"
                                                class="input" value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                                        </div>
                                    </div>

                                    {{-- Catatan Khusus --}}
                                    <div class="field" style="margin-bottom: 0;">
                                        <label class="field-label" for="customer_notes">
                                            Catatan Khusus Penawaran / Produksi <span
                                                style="font-weight: 400; color: var(--t-muted); font-size: 11.5px;">(Opsional)</span>
                                        </label>
                                        <input type="text" id="customer_notes" name="customer_notes" class="input"
                                            placeholder="Contoh: Mata ayam 4 sudut, lebihan bahan keliling 2 cm...">
                                    </div>
                                </div>
                            </section>

                            {{-- =========================================================
                                2. SPESIFIKASI CETAK LARGE FORMAT
                            ========================================================== --}}
                            <section class="card form-module-card">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">2</div>
                                        <div>
                                            <h3 class="form-module-title">Spesifikasi Cetak Large Format</h3>
                                            <p class="form-module-subtitle">Kategori material outdoor/indoor, ukuran cetak
                                                (panjang &amp; lebar), dan laminasi.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">

                                    <div class="form-grid">
                                        {{-- Kategori --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="category_id">
                                                Kategori
                                                <span class="req">*</span>
                                            </label>

                                            <select id="category_id" name="category_id" class="select select2" required>
                                                <option value="">Pilih Kategori</option>
                                            </select>
                                        </div>

                                        {{-- Material --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="material_id">
                                                Material
                                                <span class="req">*</span>
                                            </label>

                                            <select name="material_id" id="material_id" class="select select2" required>
                                                <option value="">Pilih Material</option>
                                            </select>

                                            <small class="field-help" id="materialHelp">
                                                Pilih lokasi dan kategori terlebih dahulu.
                                            </small>
                                        </div>
                                    </div>

                                    {{-- Dimensi Panjang & Lebar (Hidden jika Display) --}}
                                    <div id="dimensionHeaderWrap"
                                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px; flex-wrap: wrap;">
                                        <span
                                            style="font-size: 11.5px; font-weight: 700; color: var(--t-muted); text-transform: uppercase; letter-spacing: 0.5px;">Dimensi
                                            Produk</span>
                                        <div style="display: flex; align-items: center; gap: 7px; flex-wrap: wrap;">
                                            <button type="button" id="btnAddLfSizeItem" class="btn"
                                                style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid rgba(16, 185, 129, 0.25); font-size: 11.5px; padding: 5px 10px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                                                <i class="bi bi-plus-lg"></i> Tambah Ukuran
                                            </button>
                                            <button type="button" id="btnSwapDimensionsForm" class="btn"
                                                style="background: rgba(59, 130, 246, 0.1); color: var(--primary); border: 1px solid rgba(59, 130, 246, 0.25); font-size: 11.5px; padding: 5px 10px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-weight: 600; transition: all 0.2s ease;">
                                                <i class="bi bi-arrow-left-right"></i> Tukar Ukuran Pertama
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-grid" id="dimensionFieldsGrid">
                                        {{-- Panjang --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="length">
                                                Panjang (cm)
                                                <span class="req">*</span>
                                            </label>

                                            <div class="input-suffix">
                                                <input id="length" name="length" class="input" type="number"
                                                    min="0.01" step="0.01" inputmode="decimal"
                                                    placeholder="Contoh: 300" value="{{ old('length') }}" required>
                                            </div>
                                        </div>

                                        {{-- Lebar --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="width">
                                                Lebar (cm)
                                                <span class="req">*</span>
                                            </label>

                                            <div class="input-suffix">
                                                <input id="width" name="width" class="input" type="number"
                                                    min="0.01" step="0.01" inputmode="decimal"
                                                    placeholder="Contoh: 150" value="{{ old('width') }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-grid">
                                        {{-- Quantity --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="qty">
                                                Jumlah Ukuran Pertama (pcs)
                                                <span class="req">*</span>
                                            </label>

                                            <div class="input-suffix">
                                                <input id="qty" name="qty" class="input" type="number"
                                                    min="1" step="1" inputmode="numeric"
                                                    placeholder="Contoh: 2" value="{{ old('qty', 1) }}" required>
                                            </div>
                                        </div>

                                        <div id="additionalSizeItemsContainer" class="lf-size-items-container"></div>
                                        <small class="field-help" id="sizeItemsHelp"
                                            style="display: block; margin: -4px 0 16px;">
                                            Ukuran dengan material yang sama dapat disusun bersama selama lebar roll
                                            mencukupi.
                                        </small>

                                        {{-- Lebar Bahan Tersedia --}}
                                        <div class="field" id="materialSizeField" style="margin-bottom: 20px;">
                                            <label class="field-label" for="material_size_id">
                                                Lebar Bahan Tersedia
                                                <span class="req">*</span>
                                            </label>

                                            <select id="material_size_id" name="material_size_id" class="select select2"
                                                required>
                                                <option value="">Pilih Lebar Bahan</option>
                                            </select>

                                            {{-- Custom Input Lebar Bahan --}}
                                            <input type="number" id="material_custom_width" name="material_custom_width"
                                                class="input mt-2" placeholder="Masukkan lebar bahan custom (cm)"
                                                min="0.01" step="any" style="display: none;" disabled>

                                            <div class="field mt-2" id="materialPriceReferenceField"
                                                style="display: none;">
                                                <label class="field-label" for="material_price_reference_select">
                                                    Ukuran Referensi Harga Vendor <span class="req">*</span>
                                                </label>
                                                <select id="material_price_reference_select" class="select select2">
                                                    <option value=""></option>
                                                </select>
                                                <small class="field-help">Pilih ukuran vendor sebagai acuan harga untuk
                                                    lebar custom.</small>
                                            </div>

                                            <small class="field-help" id="materialSizeHelp">
                                                Pilih material terlebih dahulu.
                                            </small>
                                        </div>
                                    </div>

                                    <div class="form-grid">
                                        {{-- Laminasi --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="lamination_id">
                                                Laminasi
                                            </label>

                                            <select id="lamination_id" name="lamination_id" class="select select2">
                                                <option value="none">Tanpa Laminasi</option>
                                            </select>

                                            <small class="field-help">
                                                Pilih lokasi dan kategori terlebih dahulu.
                                            </small>
                                        </div>

                                        {{-- Ukuran Laminasi --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="lamination_size_id">
                                                Ukuran Laminasi
                                            </label>

                                            <select id="lamination_size_id" name="lamination_size_id"
                                                class="select select2">
                                                <option value="">Pilih Ukuran Laminasi</option>
                                            </select>

                                            {{-- Custom Input Lebar Laminasi --}}
                                            <input type="number" id="lamination_custom_width"
                                                name="lamination_custom_width" class="input mt-2"
                                                placeholder="Masukkan lebar laminasi custom (cm)" min="0.01"
                                                step="any" style="display: none;" disabled>

                                            <small class="field-help">
                                                Pilih laminasi terlebih dahulu.
                                            </small>
                                        </div>
                                    </div>

                                    <button type="button" id="btnOpenLfLayoutPreview" class="lf-layout-preview-trigger"
                                        disabled aria-haspopup="dialog" aria-controls="modalLFLayoutPreview">
                                        <span class="lf-layout-preview-thumb-wrap">
                                            <canvas id="lfLayoutPreviewThumbnail" class="lf-layout-preview-canvas"
                                                width="440" height="168" aria-hidden="true"></canvas>
                                            <span class="lf-layout-preview-thumb-badge"><i
                                                    class="bi bi-grid-3x3-gap-fill"></i> Layout</span>
                                        </span>
                                        <span class="lf-layout-preview-trigger-copy">
                                            <span class="lf-layout-preview-eyebrow"><i class="bi bi-printer"></i>
                                                Visualisasi Produksi</span>
                                            <strong class="lf-layout-preview-trigger-title">Preview Layout Roll</strong>
                                            <small id="lfLayoutPreviewTriggerLabel"
                                                class="lf-layout-preview-trigger-label">Lengkapi spesifikasi untuk
                                                menghitung susunan roll.</small>
                                            <span class="lf-layout-preview-trigger-stats" aria-label="Ringkasan layout">
                                                <span><i class="bi bi-arrows"></i><b id="lfLayoutPreviewTriggerRoll">- cm
                                                        roll</b></span>
                                                <span><i class="bi bi-grid"></i><b id="lfLayoutPreviewTriggerRows">-
                                                        baris</b></span>
                                                <span><i class="bi bi-rulers"></i><b id="lfLayoutPreviewTriggerLength">- m
                                                        produksi</b></span>
                                            </span>
                                        </span>
                                        <span class="lf-layout-preview-cta" aria-hidden="true"><i
                                                class="bi bi-arrow-up-right"></i></span>
                                    </button>
                                </div>
                            </section>

                            {{-- =========================================================
                                3. KOMPONEN TAMBAHAN
                            ========================================================== --}}
                            <section class="card form-module-card">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">3</div>
                                        <div>
                                            <h3 class="form-module-title">Komponen Tambahan / Finishing</h3>
                                            <p class="form-module-subtitle">Finishing mata ayam, lem, selongsong, atau jasa
                                                pemasangan.</p>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn--primary" id="addAdditionalComponentButton"
                                        style="max-width: 220px;">
                                        <i class="bi bi-plus-lg"></i> Tambah Komponen
                                    </button>
                                </div>

                                <div class="form-module-card-body">
                                    <div id="additionalComponentsContainer">
                                        {{-- Komponen tambahan dinamis di-generate oleh JS --}}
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
                                            <p class="form-module-subtitle">Atur estimasi durasi hari kerja pengerjaan.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">
                                    <div class="field" style="max-width: 420px; margin-bottom: 20px;">
                                        <label class="field-label" for="estimation_time">
                                            Estimasi Waktu Pengerjaan (Hari Kerja)
                                            <span class="req">*</span>
                                        </label>

                                        <div class="input-suffix">
                                            <input id="estimation_time" name="estimation_time" class="input"
                                                type="number" min="1" step="1" inputmode="numeric"
                                                placeholder="Contoh: 1" value="{{ old('estimation_time', 1) }}" required>
                                        </div>
                                        <small class="field-help">Ditampilkan pada ringkasan penawaran pelanggan.</small>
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
                                        <button type="button" class="btn btn--ghost" id="btnResetForm">
                                            <i class="bi bi-arrow-counterclockwise"></i> Reset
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
                        KOLOM KANAN: STICKY LIVE SUMMARY (KONSISTEN DENGAN DIGITAL PRINT A3+)
                    ========================================================== --}}
                    <div class="lf-summary-col">
                        <section class="card lf-sticky-card">

                            {{-- CARD HEAD DENGAN GRADASI BIRU IDENTIK DENGAN DIGITAL PRINT A3+ --}}
                            <div class="card-head"
                                style="padding: 18px 20px; border-radius: 13px 13px 0 0; margin-bottom: 0;">
                                <div
                                    style="display: flex; justify-content: space-between; align-items: flex-start; width: 100%;">
                                    <div>
                                        <span class="eyebrow mp-summary-eyebrow"
                                            style="font-size: 11px; letter-spacing: 0.8px;">
                                            HASIL KALKULASI REAL-TIME
                                        </span>
                                        <h2 class="mp-summary-title" style="font-size: 1.15rem; font-weight: 700; margin: 4px 0 0;">
                                            Ringkasan Estimasi Large Format
                                        </h2>
                                    </div>
                                    <span id="livePriceTypeBadge" class="mp-status-badge">
                                        Harga Umum
                                    </span>
                                </div>
                            </div>

                            <div style="padding: 20px;">
                                {{-- INITIAL PLACEHOLDER --}}
                                <div id="liveEmptyState"
                                    style="text-align: center; padding: 36px 16px; color: var(--t-muted);">
                                    <div
                                        style="width: 54px; height: 54px; margin: 0 auto 14px; border-radius: 14px; background: rgba(59, 130, 246, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                        <i class="bi bi-calculator"></i>
                                    </div>
                                    <h4 style="font-size: 15px; font-weight: 700; color: var(--t-base); margin: 0 0 6px;">
                                        Kalkulasi Otomatis Siap</h4>
                                    <p style="font-size: 12.5px; margin: 0; line-height: 1.5;">
                                        Silakan lengkapi pilihan <strong>Material</strong>, <strong>Ukuran (cm)</strong>,
                                        dan <strong>Jumlah</strong> untuk melihat kalkulasi harga real-time.
                                    </p>
                                    <p id="lfQueueRetainedHint"
                                        style="display: none; margin: 12px 0 0; padding: 9px 10px; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-muted); font-size: 11.5px; line-height: 1.5;">
                                        Produk yang sudah ditambahkan tetap tersimpan. Pilih kategori dan material untuk
                                        menghitung produk berikutnya.
                                    </p>
                                </div>

                                {{-- ERROR / WARNING STATE --}}
                                <div id="liveErrorState"
                                    style="display: none; padding: 24px 16px; border-radius: 12px; background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.3); text-align: center;">
                                    <div
                                        style="width: 50px; height: 50px; margin: 0 auto 12px; border-radius: 14px; background: rgba(239, 68, 68, 0.15); color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                        <i class="bi bi-exclamation-triangle"></i>
                                    </div>
                                    <h4 style="font-size: 14.5px; font-weight: 700; color: #ef4444; margin: 0 0 8px;">
                                        Kalkulasi Belum Dapat Dihitung</h4>
                                    <p id="liveErrorMessage"
                                        style="font-size: 12.5px; color: var(--t-base); margin: 0 0 12px; line-height: 1.5; word-break: break-word;">
                                        -
                                    </p>
                                    <div id="liveErrorActionArea" style="margin-top: 10px;">
                                        <button type="button" id="btnSwapDimensionsError" class="btn"
                                            style="display: none; background: #3b82f6; color: #fff; font-size: 12px; font-weight: 600; padding: 8px 14px; border-radius: 7px; border: none; cursor: pointer; align-items: center; justify-content: center; gap: 6px; width: 100%; box-shadow: 0 2px 6px rgba(59, 130, 246, 0.35); transition: all 0.2s ease;">
                                            <i class="bi bi-arrow-left-right"></i> Tukar Posisi (<span
                                                id="swapLengthPreview"></span> × <span id="swapWidthPreview"></span> cm)
                                        </button>
                                        <p id="swapTipText"
                                            style="display: none; font-size: 11.5px; color: var(--t-muted); margin: 8px 0 0; line-height: 1.4;">
                                        </p>
                                        <button type="button" id="btnDisableLaminationError" class="btn"
                                            style="display: none; background: rgba(255, 255, 255, 0.08); color: var(--t-base); font-size: 12px; font-weight: 600; padding: 8px 14px; border-radius: 7px; border: 1px solid var(--border); cursor: pointer; align-items: center; justify-content: center; gap: 6px; width: 100%; margin-top: 8px; transition: all 0.2s ease;">
                                            <i class="bi bi-x-circle"></i> Ubah ke "Tanpa Laminasi"
                                        </button>
                                    </div>
                                </div>

                                <div id="lfActiveItemPrice" class="lf-active-item-price" style="display: none;">
                                    <div class="selling-price-box">
                                        <div class="selling-price-box-label"
                                            style="display: flex; justify-content: space-between; align-items: center;">
                                            <span>Harga Item Aktif (Sebelum Diskon &amp; PPN Global)</span>
                                            <span id="liveCalcSpinner"
                                                style="display: none; font-size: 11px; color: var(--primary); text-transform: none; font-weight: 600;">
                                                <i class="bi bi-arrow-repeat spin"></i> Menghitung...
                                            </span>
                                        </div>

                                        <div id="liveTotalSellingPrice" class="selling-price-box-val">
                                            Rp 0,00
                                        </div>

                                        <div class="selling-price-box-sub">
                                            <div>
                                                <span class="sub-label">Harga Satuan / Pcs:</span>
                                                <strong id="liveSellingPricePerPcs" class="sub-val">Rp 0,00</strong>
                                            </div>
                                            <div class="sub-divider">
                                                <span class="sub-label">Luas Tagihan Final:</span>
                                                <strong id="liveBillingAreaSub" class="sub-val">0 m²</strong>
                                            </div>
                                        </div>

                                        <div
                                            style="margin-top: 10px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <small class="rounding-pill">
                                                <i class="bi bi-aspect-ratio"></i>
                                                <span id="liveSizeBadge">Ukuran Cetak</span>
                                            </small>
                                            <small class="rounding-pill" id="liveMinChargeBadge"
                                                style="display: none; background: rgba(245, 158, 11, 0.1); color: #d97706; border-color: rgba(245, 158, 11, 0.3);">
                                                <i class="bi bi-exclamation-triangle"></i> Min Charge 1 m²
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div id="lfQueuePanel" class="lf-queue-panel" style="display: none;">
                                    <div
                                        style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;">
                                        <strong
                                            style="font-size: 13px; color: var(--t-base);">
                                            <i class="bi bi-basket3" style="color: var(--primary); padding-right: 10px; !important;"></i>
                                            Daftar Produk Estimasi (<span id="lfQueueCount">0</span>)
                                        </strong>
                                        <button type="button" id="btnClearLfQueue" class="btn btn--ghost"
                                            style="font-size: 11px; padding: 4px 8px;">
                                            Kosongkan
                                        </button>
                                    </div>
                                    <div id="lfQueueItems" style="margin-top: 8px;"></div>
                                    <div
                                        style="display: flex; justify-content: space-between; gap: 8px; padding-top: 10px; border-top: 1px solid var(--border); font-size: 12px;">
                                        <span>Subtotal produk</span>
                                        <strong id="lfQueueSubtotal">Rp 0</strong>
                                    </div>
                                </div>

                                <div id="lfGlobalPricingControls" style="display: none;">
                                    <div class="global-pricing-controls">
                                        <div class="global-pricing-header">
                                            <span class="global-pricing-label">
                                                <i class="bi bi-sliders2"></i>
                                                <span>Diskon &amp; Pajak (Global Penawaran)</span>
                                            </span>
                                        </div>

                                        <div class="global-discount-pills" role="radiogroup"
                                            aria-label="Jenis Diskon Penawaran">
                                            <label class="global-discount-pill">
                                                <input type="radio" name="discount_type" value="none"
                                                    form="largeFormatEstimationForm" checked>
                                                <span class="global-discount-pill-body">
                                                    <i class="bi bi-tag"></i>
                                                    <span>Tanpa Diskon</span>
                                                </span>
                                            </label>
                                            <label class="global-discount-pill">
                                                <input type="radio" name="discount_type" value="percentage"
                                                    form="largeFormatEstimationForm">
                                                <span class="global-discount-pill-body">
                                                    <i class="bi bi-percent"></i>
                                                    <span>Persen (%)</span>
                                                </span>
                                            </label>
                                            <label class="global-discount-pill">
                                                <input type="radio" name="discount_type" value="nominal"
                                                    form="largeFormatEstimationForm">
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
                                                    form="largeFormatEstimationForm" class="input" type="text"
                                                    inputmode="decimal" placeholder="0" disabled>
                                                <span class="global-discount-unit" id="discountSuffix">%</span>
                                            </div>
                                        </div>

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
                                                        value="1" form="largeFormatEstimationForm">
                                                    <span class="ppn-toggle-slider"></span>
                                                </span>
                                            </label>

                                            <div id="liveTaxDetailsRow"
                                                style="display: none; margin-top: 7px; padding-top: 7px; border-top: 1px dashed rgba(59, 130, 246, 0.25); font-size: 11.5px;">
                                                <div
                                                    style="display: flex; justify-content: space-between; align-items: center; color: var(--t-muted);">
                                                    <span>Dasar Pengenaan Pajak (DPP):</span>
                                                    <span id="liveTaxBaseAmount" style="font-weight: 600;">Rp 0,00</span>
                                                </div>
                                                <div id="liveTaxPpnRow"
                                                    style="display: flex; justify-content: space-between; align-items: center; margin-top: 3px;">
                                                    <span style="color: #60a5fa; font-weight: 600;">PPN (11%):</span>
                                                    <strong id="liveTaxAmountVal"
                                                        style="color: #60a5fa; font-weight: 700;">+ Rp 0,00</strong>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="lfGlobalQuoteTotals" class="lf-global-quote-totals"
                                            style="display: none;">
                                            <div class="lf-global-quote-total-row">
                                                <span>Subtotal Penawaran</span>
                                                <strong id="lfGlobalQuoteSubtotal">Rp 0,00</strong>
                                            </div>
                                            <div id="lfGlobalQuoteDiscountRow"
                                                class="lf-global-quote-total-row lf-global-quote-discount-row"
                                                style="display: none;">
                                                <span>Diskon Global</span>
                                                <strong id="lfGlobalQuoteDiscount">- Rp 0,00</strong>
                                            </div>
                                            <div id="lfGlobalQuoteDppRow" class="lf-global-quote-total-row"
                                                style="display: none;">
                                                <span>Dasar Pengenaan Pajak</span>
                                                <strong id="lfGlobalQuoteDpp">Rp 0,00</strong>
                                            </div>
                                            <div id="lfGlobalQuoteTaxRow"
                                                class="lf-global-quote-total-row lf-global-quote-tax-row"
                                                style="display: none;">
                                                <span>PPN (11%)</span>
                                                <strong id="lfGlobalQuoteTax">+ Rp 0,00</strong>
                                            </div>
                                            <div class="lf-global-quote-total-row lf-global-quote-grand-total">
                                                <span>Total Penawaran</span>
                                                <strong id="lfGlobalQuoteGrandTotal">Rp 0,00</strong>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                {{-- ACTIVE RESULT CONTAINER --}}
                                <div id="liveResultContainer" style="display: none;">

                                    {{-- RINCIAN KOMPONEN BIAYA (HPP BREAKDOWN) --}}
                                    <div style="margin-bottom: 18px;">
                                        <div
                                            style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--t-muted); letter-spacing: 0.5px; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                                            <span>Rincian Komponen Biaya</span>
                                            <span id="liveTotalHppBadge" class="badge"
                                                style="background: var(--bg-muted); color: var(--t-base); border: 1px solid var(--border); font-size: 12px;">
                                                HPP: Rp 0
                                            </span>
                                        </div>

                                        <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13px;">

                                            {{-- 1. Biaya Material Cetak LF --}}
                                            <div class="breakdown-row">
                                                <div>
                                                    <div class="breakdown-row-title">1. Biaya Cetak Material LF</div>
                                                    <small id="liveMaterialDetail" class="breakdown-row-sub">-</small>
                                                </div>
                                                <strong id="liveMaterialCost" class="breakdown-row-cost">Rp 0</strong>
                                            </div>

                                            {{-- 2. Laminasi --}}
                                            <div class="breakdown-row" id="liveLaminationRow" style="display: none;">
                                                <div>
                                                    <div class="breakdown-row-title">2. Finishing Laminasi</div>
                                                    <small id="liveLaminationDetail" class="breakdown-row-sub">Tanpa
                                                        Laminasi</small>
                                                </div>
                                                <strong id="liveLaminationCost" class="breakdown-row-cost">Rp 0</strong>
                                            </div>

                                            {{-- 3. Komponen Tambahan (Jika ada) --}}
                                            <div class="breakdown-row" id="liveAdditionalRow" style="display: none;">
                                                <div>
                                                    <div class="breakdown-row-title">3. Komponen Tambahan</div>
                                                    <small id="liveAdditionalDetail" class="breakdown-row-sub">-</small>
                                                </div>
                                                <strong id="liveAdditionalCost" class="breakdown-row-cost">Rp 0</strong>
                                            </div>

                                            {{-- TOTAL HPP BAR --}}
                                            <div class="total-hpp-bar">
                                                <div>
                                                    <strong class="total-hpp-bar-title">TOTAL HPP PRODUKSI</strong>
                                                    <div class="total-hpp-bar-sub">Profit: <span id="liveProfitVal"
                                                            style="color: var(--primary); font-weight: 700;">Rp 0</span>
                                                        (Margin: <span id="liveMarginVal">0%</span>)</div>
                                                </div>
                                                <strong id="liveTotalHppVal" class="total-hpp-bar-val">Rp 0</strong>
                                            </div>

                                        </div>
                                    </div>

                                    {{-- ACTION BUTTONS: CETAK SURAT PENAWARAN, DETAIL ESTIMASI & SALIN WA --}}
                                    <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 12px;">
                                        <button type="button" id="btnAddLfItem" class="btn"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; border-radius: 9px; font-size: 13px; font-weight: 700; background: rgba(16, 185, 129, 0.12); color: #059669; border: 1px solid rgba(16, 185, 129, 0.3); cursor: pointer;">
                                            <i class="bi bi-plus-circle"></i> Tambahkan Produk ke Estimasi
                                        </button>
                                        <button type="button" id="btnOpenQuotationModal" class="btn-preview-estimation"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 16px; border-radius: 9px; font-size: 13.5px; font-weight: 700; background: var(--primary); color: #fff; border: none; cursor: pointer; transition: all 0.2s ease;">
                                            <i class="bi bi-printer"></i> Preview &amp; Cetak Surat Penawaran
                                        </button>
                                        <button type="button" id="btnOpenTechnicalModal" class="btn-detail-estimation"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; border-radius: 9px; font-size: 13px; font-weight: 600; background: var(--bg-muted); color: var(--t-base); border: 1.5px solid var(--border); cursor: pointer; transition: all 0.2s ease;">
                                            <i class="bi bi-file-earmark-spreadsheet"></i> Detail Rincian Estimasi (HPP
                                            &amp; Biaya)
                                        </button>
                                        <button type="button" id="btnCopyWaLF" class="btn-action-wa">
                                            <i class="bi bi-whatsapp"></i>
                                            <span>Salin Penawaran WhatsApp</span>
                                        </button>
                                        <button type="button" id="btnSendToCetakia" class="btn-send-cetakia"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 16px; border-radius: 9px; font-size: 13.5px; font-weight: 700; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25); transition: all 0.2s ease;">
                                            <i class="bi bi-cloud-arrow-up-fill"></i>
                                            <span>Kirim Penawaran ke Cetakia</span>
                                        </button>
                                    </div>

                                    <div style="font-size: 11.5px; color: var(--t-muted); text-align: center;">
                                        <i class="bi bi-lightning-charge"></i> Kalkulasi otomatis diperbarui saat Anda
                                        mengubah formulir di samping.
                                    </div>

                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- =========================================================
                    BAGIAN BAWAH: PRICE LIST LARGE FORMAT (FULL WIDTH)
                ========================================================== --}}
                    <div class="lf-matrix-col">
                        <section class="card matrix-card">

                            {{-- CARD HEAD: JUDUL & TOOLBAR DUA BARIS RESPONSIVE --}}
                            <div class="card-head matrix-card-head">
                                <div class="matrix-head-title-wrap">
                                    <div class="matrix-head-icon">
                                        <i class="bi bi-grid-3x3-gap-fill"></i>
                                    </div>
                                    <div class="matrix-head-text">
                                        <div class="matrix-head-eyebrow-row">
                                            <span class="eyebrow matrix-eyebrow">
                                                TABEL ACUAN BIAYA &amp; HARGA JUAL RESMI
                                            </span>
                                            <span id="currentCatBadge" class="badge matrix-cat-badge">
                                                <i class="bi bi-folder2-open me-1"></i> Kategori: Indoor
                                            </span>
                                        </div>
                                        <h3 class="matrix-title" id="priceListTitle">
                                            Price List Cetak Large Format
                                        </h3>
                                        <p class="matrix-subtitle" id="priceListSubtitle">
                                            Daftar HPP (Bahan &amp; Ongkos Cetak) dan Rekomendasi Harga Jual (Harga Umum,
                                            Divisi, &amp; Polos).
                                        </p>

                                        {{-- TAB SWITCHER: CETAK METERAN VS PAKET DISPLAY --}}
                                        <div class="matrix-scope-switcher" id="priceListScopeSwitcher">
                                            <button type="button" class="matrix-scope-tab is-active" id="btnScopeRoll"
                                                data-scope="roll">
                                                <i class="bi bi-rulers"></i> Cetak Meteran Large Format
                                            </button>
                                            <button type="button" class="matrix-scope-tab" id="btnScopeDisplay"
                                                data-scope="display">
                                                <i class="bi bi-box-seam"></i> Paket Display (Roll Up, X-Banner, dll)
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- TOOLBAR RESPONSIVE --}}
                                <div class="matrix-toolbar">
                                    {{-- BARIS 1: FILTER KATEGORI/PRODUK, SEARCH MATERIAL (FLEX 1), & JUMLAH BARIS --}}
                                    <div class="matrix-toolbar-row-main">
                                        {{-- 1A. Filter Kategori untuk Mode Meteran --}}
                                        <div class="matrix-filter-group" id="wrapFilterCategory">
                                            <label for="priceListCategoryFilter" class="matrix-filter-label">
                                                <i class="bi bi-tag-fill text-primary"></i> Kategori:
                                            </label>
                                            @php
                                                $lfCategoriesList = $lfPriceList['categories'] ?? [];
                                                $defaultLfCat = $lfCategoriesList[0] ?? 'all';
                                            @endphp
                                            <div class="toolbar-select2-wrap matrix-cat-select-wrap">
                                                <select id="priceListCategoryFilter" class="select select2"
                                                    style="width: 100%;">
                                                    @foreach ($lfCategoriesList as $cat)
                                                        <option value="{{ $cat }}"
                                                            {{ $cat === $defaultLfCat ? 'selected' : '' }}>
                                                            {{ $cat }}
                                                        </option>
                                                    @endforeach
                                                    <option value="all">Semua Kategori</option>
                                                </select>
                                            </div>
                                        </div>

                                        {{-- 1B. Filter Produk Display untuk Mode Display --}}
                                        <div class="matrix-filter-group" id="wrapFilterDisplay" style="display: none;">
                                            <label for="priceListDisplayFilter" class="matrix-filter-label">
                                                <i class="bi bi-box-seam text-primary"></i> Produk:
                                            </label>
                                            @php
                                                $displayProductsList = $displayPriceList['products'] ?? [];
                                            @endphp
                                            <div class="toolbar-select2-wrap matrix-cat-select-wrap">
                                                <select id="priceListDisplayFilter" class="select select2"
                                                    style="width: 100%;">
                                                    <option value="all">Semua Produk</option>
                                                    @foreach ($displayProductsList as $dp)
                                                        <option value="{{ $dp }}">{{ $dp }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        {{-- 2. Input Search Filter (Otomatis mengisi ruang tengah / flex-1) --}}
                                        <div class="matrix-search-box">
                                            <i class="bi bi-search"></i>
                                            <input type="text" id="priceListSearch" class="matrix-search-input"
                                                placeholder="Cari nama material / ukuran lebar..." autocomplete="off">
                                            <button type="button" class="matrix-search-clear" id="priceListSearchClear"
                                                title="Hapus pencarian">&times;</button>
                                        </div>

                                        {{-- 3. Selector Jumlah Baris (Select2) --}}
                                        <div class="matrix-filter-group matrix-pagesize-group">
                                            <label for="priceListPageSize" class="matrix-filter-label">
                                                Baris:
                                            </label>
                                            <div class="toolbar-select2-wrap matrix-pagesize-select-wrap">
                                                <select id="priceListPageSize" class="select select2"
                                                    style="width: 100%;">
                                                    <option value="5">5 / hal</option>
                                                    <option value="10" selected>10 / hal</option>
                                                    <option value="25">25 / hal</option>
                                                    <option value="all">Semua</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- BARIS 2: TAB SWITCHER TIPE HARGA & SISI CETAK --}}
                                    <div class="matrix-toolbar-row-sub">
                                        {{-- Tab Filter Tipe Harga (Semua / Umum / Divisi / Polos) --}}
                                        <div class="matrix-tab-cluster">
                                            <span class="matrix-tab-cluster-label">Tipe Harga:</span>
                                            <div class="matrix-tab-container" id="priceTypeTabWrap">
                                                <button type="button" class="matrix-tab-btn is-active" data-group="all"
                                                    title="Tampilkan Semua Harga">
                                                    Semua Harga
                                                </button>
                                                <button type="button" class="matrix-tab-btn" data-group="general"
                                                    title="Harga Umum Saja">
                                                    Harga Umum
                                                </button>
                                                <button type="button" class="matrix-tab-btn" data-group="division"
                                                    title="Harga Divisi Saja">
                                                    Harga Divisi
                                                </button>
                                                <button type="button" class="matrix-tab-btn" id="btnPriceTypePlain"
                                                    data-group="plain" title="Harga Polos Saja">
                                                    Harga Polos
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Tab Filter Sisi Cetak (Mode Display: Semua Sisi / 1 Muka / 2 Muka) --}}
                                        <div class="matrix-tab-cluster" id="printSideTabCluster" style="display: none;">
                                            <span class="matrix-tab-cluster-label">Sisi Cetak:</span>
                                            <div class="matrix-tab-container" id="printSideTabWrap">
                                                <button type="button" class="matrix-tab-btn is-active" data-side="all"
                                                    title="Semua Sisi Cetak">
                                                    Semua Sisi
                                                </button>
                                                <button type="button" class="matrix-tab-btn" data-side="single"
                                                    title="Print 1 Muka">
                                                    1 Muka
                                                </button>
                                                <button type="button" class="matrix-tab-btn" data-side="double"
                                                    title="Print 2 Muka">
                                                    2 Muka
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- CARD BODY: TABEL PRICE LIST LARGE FORMAT / DISPLAY --}}
                            <div style="padding: 16px 20px;">
                                {{-- TABEL A: CETAK METERAN LARGE FORMAT --}}
                                <div class="details-digital-table-wrapper" id="rollTableWrapper"
                                    style="max-height: 60vh; border-radius: 10px; border: 1px solid var(--border);">
                                    <table class="details-digital-table" id="lfPriceListTable">
                                        <thead>
                                            <tr class="details-digital-group-row">
                                                <th rowspan="2" class="details-digital-sticky details-digital-col-no"
                                                    style="font-weight: 700;">No</th>
                                                <th rowspan="2"
                                                    class="details-digital-sticky details-digital-col-material"
                                                    style="font-weight: 700;">Item Material</th>
                                                <th rowspan="2" style="font-weight: 700; text-align: center;">Ukuran
                                                    Lebar</th>

                                                <th colspan="4" class="details-digital-cost"
                                                    style="font-weight: 700; text-align: center;">
                                                    Biaya Produksi (HPP) / m²
                                                </th>

                                                <th colspan="3" class="details-digital-group"
                                                    style="font-weight: 700; text-align: center;">
                                                    Rekomendasi Harga Jual / m²
                                                </th>
                                            </tr>

                                            <tr class="details-digital-tier-row">
                                                {{-- Biaya Sub-Headers --}}
                                                <th class="details-digital-cost"
                                                    style="font-weight: 600; text-align: right;">Bahan</th>
                                                <th class="details-digital-cost"
                                                    style="font-weight: 600; text-align: right;">Produksi</th>
                                                <th class="details-digital-cost"
                                                    style="font-weight: 600; text-align: right;">Finishing</th>
                                                <th class="details-digital-cost"
                                                    style="font-weight: 700; text-align: right;">Total Cost</th>

                                                {{-- Harga Jual Sub-Headers --}}
                                                <th class="col-price-general"
                                                    style="font-weight: 700; text-align: right;">Harga Umum</th>
                                                <th class="col-price-division"
                                                    style="font-weight: 700; text-align: right;">Harga Divisi</th>
                                                <th class="col-price-plain" style="font-weight: 700; text-align: right;">
                                                    Harga Polos</th>
                                            </tr>
                                        </thead>
                                        <tbody id="lfPriceListBody">
                                            {{-- Rows populated via JavaScript --}}
                                        </tbody>
                                    </table>
                                </div>

                                {{-- TABEL B: PAKET PRODUK DISPLAY LARGE FORMAT --}}
                                <div class="details-digital-table-wrapper" id="displayTableWrapper"
                                    style="display: none; max-height: 60vh; border-radius: 10px; border: 1px solid var(--border);">
                                    <table class="details-digital-table" id="displayPriceListTable">
                                        <thead>
                                            <tr class="details-digital-group-row">
                                                <th class="details-digital-sticky details-digital-col-no"
                                                    style="font-weight: 700; width: 48px; text-align: center;">No</th>
                                                <th class="details-digital-sticky details-digital-col-material"
                                                    style="font-weight: 700; min-width: 340px;">Paket &amp; Spesifikasi
                                                    Display</th>
                                                <th style="font-weight: 700; text-align: center; min-width: 140px;">Ukuran
                                                    Display</th>
                                                <th class="col-display-group-gen col-display-col-gen"
                                                    style="font-weight: 700; text-align: right; min-width: 170px;">
                                                    Harga Umum (Jual / Paket)
                                                </th>
                                                <th class="col-display-group-div col-display-col-div"
                                                    style="font-weight: 700; text-align: right; min-width: 170px;">
                                                    Harga Divisi (Jual / Paket)
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="displayPriceListBody">
                                            {{-- Rows populated via JavaScript --}}
                                        </tbody>
                                    </table>
                                </div>

                                {{-- CARD FOOTER: INFO JUMLAH & PAGINATION RESPONSIVE --}}
                                <div class="matrix-card-footer"
                                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border);">
                                    <div id="priceListInfo" style="font-size: 12.5px; color: var(--t-muted);">
                                        Memuat data price list...
                                    </div>
                                    <div id="priceListPagination" style="display: flex; gap: 6px; align-items: center;">
                                        {{-- Pagination buttons --}}
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </main>

            <div data-shell-footer></div>
        </div>
    </div>

    {{-- =========================================================
        MODAL 1: PREVIEW & CETAK SURAT PENAWARAN (LARGE FORMAT)
    ========================================================== --}}
    <div class="modal-overlay" id="modalLFQuotation">
        <div class="modal modal-content-custom" style="max-width: 750px;">

            {{-- MODAL HEAD --}}
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">PREVIEW PENAWARAN HARGA</span>
                    <h3 class="modal-title-custom">Surat Penawaran Cetak Large Format</h3>
                </div>
                <button type="button" id="btnCloseQuotationModal" class="modal-close-btn" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            {{-- MODAL BODY (PRINTABLE) --}}
            <div id="printableEstimationArea" style="padding: 24px; overflow-y: auto; flex: 1;">
                <div class="printable-header">
                    <div>
                        <h2 class="printable-company-name">CIPTA GRAFIKA</h2>
                        <div style="font-size: 12px; color: var(--t-muted);">Printing Management System &middot; Estimator
                            Large Format</div>
                    </div>
                    <div style="text-align: right; font-size: 12px; color: var(--t-muted);">
                        <div>Tanggal: <strong id="modalQuoteDate">{{ date('d/m/Y') }}</strong></div>
                        <div>Berlaku s/d: <strong
                                id="modalQuoteExpired">{{ date('d/m/Y', strtotime('+30 days')) }}</strong></div>
                        <div>Lead Time: <strong id="modalQuoteLeadTime">-</strong></div>
                    </div>
                </div>

                {{-- Customer & Specs Info Grid --}}
                <div class="printable-info-grid">
                    <div class="printable-info-box">
                        <div style="font-weight: 700; color: var(--t-base); margin-bottom: 4px;">INFORMASI PELANGGAN:</div>
                        <div>Nama: <strong id="modalQuoteCustomerName">-</strong></div>
                        <div>Telepon: <strong id="modalQuoteCustomerPhone">-</strong></div>
                        <div>Cabang: <strong id="modalQuoteCustomerLocation">-</strong></div>
                        <div id="modalQuoteNotesWrap"
                            style="display: none; margin-top: 4px; padding-top: 4px; border-top: 1px dashed var(--border);">
                            Catatan: <strong id="modalQuoteCustomerNotes">-</strong>
                        </div>
                    </div>
                    <div class="printable-info-box">
                        <div style="font-weight: 700; color: var(--t-base); margin-bottom: 4px;">SPESIFIKASI CETAK:</div>
                        <div>Mesin: <strong>Large Format</strong></div>
                        <div>Kategori: <strong id="modalQuoteCategoryName">-</strong></div>
                        <div>Material: <strong id="modalQuoteMaterialName">-</strong></div>
                        <div>Ukuran &amp; Qty: <strong id="modalQuoteSizeQty">-</strong></div>
                        <div>Luas Tagihan: <strong id="modalQuoteBillingArea">-</strong></div>
                        <div>Finishing: <strong id="modalQuoteFinishing">-</strong></div>
                    </div>
                </div>

                {{-- Table Summary Penawaran --}}
                <table class="printable-table">
                    <thead>
                        <tr>
                            <th style="padding: 8px 10px; text-align: left;">Item Deskripsi</th>
                            <th style="padding: 8px 10px; text-align: center;">Luas / Qty</th>
                            <th style="padding: 8px 10px; text-align: right;">Harga Satuan</th>
                            <th style="padding: 8px 10px; text-align: right;">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody id="modalQuoteTableBody">
                        <tr>
                            <td style="padding: 10px;">
                                <strong id="modalQuoteItemTitle">Cetak Large Format</strong>
                                <div id="modalQuoteItemDesc" style="font-size: 11.5px; color: var(--t-muted);">-</div>
                            </td>
                            <td id="modalQuoteItemQty" style="padding: 10px; text-align: center;">-</td>
                            <td id="modalQuoteItemUnitPrice" style="padding: 10px; text-align: right;">-</td>
                            <td id="modalQuoteItemSubtotal" style="padding: 10px; text-align: right; font-weight: 700;">-
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr id="modalQuoteSubtotalRow" style="display: none;">
                            <th colspan="3"
                                style="padding: 6px 10px; text-align: right; color: var(--t-muted); font-weight: 500;">
                                Subtotal (Sebelum Diskon):
                            </th>
                            <th id="modalQuoteSubtotalAmount"
                                style="padding: 6px 10px; text-align: right; font-weight: 600; color: var(--t-base);">
                                -
                            </th>
                        </tr>
                        <tr id="modalQuoteDiscountRow" style="display: none;">
                            <th colspan="3"
                                style="padding: 6px 10px; text-align: right; color: #ef4444; font-weight: 600;">
                                Potongan Diskon (<span id="modalQuoteDiscountLabel">-</span>):
                            </th>
                            <th id="modalQuoteDiscountAmount"
                                style="padding: 6px 10px; text-align: right; font-weight: 700; color: #ef4444;">
                                -
                            </th>
                        </tr>
                        <tr id="modalQuoteTaxRow" style="display: none;">
                            <th colspan="3"
                                style="padding: 6px 10px; text-align: right; color: var(--t-muted); font-weight: 600;">
                                PPN 11%:
                            </th>
                            <th id="modalQuoteTaxAmount"
                                style="padding: 6px 10px; text-align: right; font-weight: 600; color: var(--t-base);">-
                            </th>
                        </tr>
                        <tr>
                            <th colspan="3" style="padding: 12px 10px; text-align: right; text-transform: uppercase;">
                                Total Harga Jual:
                            </th>
                            <th id="modalQuoteGrandTotal"
                                style="padding: 12px 10px; text-align: right; font-weight: 800; color: var(--primary); font-size: 1.15rem;">
                                -
                            </th>
                        </tr>
                    </tfoot>
                </table>

                <div
                    style="font-size: 11px; color: var(--t-muted); border-top: 1px dashed var(--border); padding-top: 10px;">
                    * Penawaran ini berlaku hingga tanggal <strong
                        id="modalQuoteExpiredNotice">{{ date('d/m/Y', strtotime('+30 days')) }}</strong>. Harga sudah
                    termasuk cetak mesin Large Format, material bahan pilihan, dan finishing yang dipilih.
                </div>
            </div>

            {{-- MODAL FOOT --}}
            <div class="modal-foot-custom">
                <button type="button" id="btnCancelQuotationModal" class="btn btn-secondary-custom">
                    Tutup
                </button>
                <button type="button" id="btnModalCopyWaLF"
                    style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; border: 1px solid #22c55e; background: rgba(34, 197, 94, 0.12); color: #22c55e; font-size: 13px; font-weight: 600; cursor: pointer;">
                    <i class="bi bi-whatsapp"></i> Salin WhatsApp
                </button>
                <button type="button" id="btnPrintQuotationModal" class="btn btn--primary"
                    style="display: flex; align-items: center; gap: 6px;">
                    <i class="bi bi-printer-fill"></i> Cetak Dokumen
                </button>
            </div>

        </div>
    </div>

    {{-- =========================================================
        MODAL 2: DETAIL RINCIAN ESTIMASI (HPP & BIAYA LARGE FORMAT)
    ========================================================== --}}
    <div class="modal-overlay" id="modalLFTechnical">
        <div class="modal modal-content-custom" style="max-width: 820px;">

            {{-- MODAL HEAD --}}
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">RINCIAN TEKNIS PRODUKSI &amp;
                        BIAYA</span>
                    <h3 class="modal-title-custom">Detail Rincian Estimasi Large Format</h3>
                </div>
                <button type="button" id="btnCloseTechModal" class="modal-close-btn" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            {{-- MODAL BODY --}}
            <div style="padding: 24px; overflow-y: auto; flex: 1;">

                <div class="tech-table-scroll" style="margin-bottom: 20px;">
                    <div
                        style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <i class="bi bi-collection"></i>
                        <span>DAFTAR ITEM PENAWARAN (<span id="techQuoteItemCount">0</span>)</span>
                    </div>
                    <table class="printable-table" style="margin-bottom: 10px;">
                        <thead>
                            <tr>
                                <th style="padding: 10px; text-align: left;">Item</th>
                                <th style="padding: 10px; text-align: left;">Ukuran / Finishing</th>
                                <th style="padding: 10px; text-align: right;">Luas Tagihan</th>
                                <th style="padding: 10px; text-align: right;">Total HPP</th>
                                <th style="padding: 10px; text-align: right;">Subtotal Item</th>
                            </tr>
                        </thead>
                        <tbody id="techQuoteItemsBody"></tbody>
                    </table>
                    <div id="techQuoteGlobalTotals" class="lf-global-quote-totals" style="display: none;">
                        <div class="lf-global-quote-total-row">
                            <span>Subtotal Penawaran</span>
                            <strong id="techQuoteSubtotal">Rp 0,00</strong>
                        </div>
                        <div id="techQuoteDiscountRow"
                            class="lf-global-quote-total-row lf-global-quote-discount-row" style="display: none;">
                            <span>Diskon Global</span>
                            <strong id="techQuoteDiscount">- Rp 0,00</strong>
                        </div>
                        <div id="techQuoteDppRow" class="lf-global-quote-total-row" style="display: none;">
                            <span>Dasar Pengenaan Pajak</span>
                            <strong id="techQuoteDpp">Rp 0,00</strong>
                        </div>
                        <div id="techQuoteTaxRow" class="lf-global-quote-total-row lf-global-quote-tax-row"
                            style="display: none;">
                            <span>PPN (11%)</span>
                            <strong id="techQuoteTax">+ Rp 0,00</strong>
                        </div>
                        <div class="lf-global-quote-total-row lf-global-quote-grand-total">
                            <span>Total Penawaran</span>
                            <strong id="techQuoteGrandTotal">Rp 0,00</strong>
                        </div>
                    </div>
                    <small class="field-help" style="display: block; margin-top: 8px;">
                        Diskon dan PPN diterapkan pada total penawaran, bukan pada harga setiap item.
                    </small>
                </div>

                {{-- SPESIFIKASI PRODUKSI --}}
                <div style="margin-bottom: 20px;">
                    <div
                        style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <i class="bi bi-gear-fill"></i> PARAMETER PRODUKSI &amp; MESIN ITEM AKTIF
                    </div>

                    <div class="tech-spec-grid">
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Mesin Produksi</div>
                            <div class="tech-spec-value">Large Format</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Lokasi Cabang</div>
                            <div class="tech-spec-value" id="techLocationName">-</div>
                        </div>
                        <div class="tech-spec-item" id="techVendorItem" style="display: none;">
                            <div class="tech-spec-label">Vendor Outsourcing</div>
                            <div class="tech-spec-value" id="techVendorName">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Profil Harga</div>
                            <div class="tech-spec-value" id="techPriceType">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Kategori</div>
                            <div class="tech-spec-value" id="techCategoryName">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Material Bahan</div>
                            <div class="tech-spec-value" id="techMaterialName">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Ukuran Produk</div>
                            <div class="tech-spec-value" id="techFinishedSize">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Lebar Bahan Roll</div>
                            <div class="tech-spec-value" id="techMaterialWidth">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Objek / Baris</div>
                            <div class="tech-spec-value" id="techObjectsPerRow">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Jumlah Baris</div>
                            <div class="tech-spec-value" id="techTotalRows">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Panjang Produksi</div>
                            <div class="tech-spec-value" id="techProductionLength">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Luas vs Min Charge</div>
                            <div class="tech-spec-value" id="techAreaCompare">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Luas Tagihan Final</div>
                            <div class="tech-spec-value" id="techBillingArea" style="color: var(--primary);">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Estimasi Waktu</div>
                            <div class="tech-spec-value" id="techLeadTime">-</div>
                        </div>
                    </div>
                </div>

                {{-- RINCIAN KOMPONEN BIAYA & HPP --}}
                <div class="tech-table-scroll" style="margin-bottom: 20px;">
                    <div
                        style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <i class="bi bi-calculator"></i> RINCIAN HPP &amp; HARGA ITEM AKTIF
                    </div>
                    <small class="field-help" style="display: block; margin-bottom: 8px;">
                        Rincian komponen berikut hanya untuk item aktif; daftar dan total semua item ada di atas.
                    </small>

                    <table class="printable-table" style="margin-bottom: 10px;">
                        <thead>
                            <tr>
                                <th style="padding: 10px; text-align: left;">Komponen Biaya</th>
                                <th style="padding: 10px; text-align: left;">Spesifikasi / Luas</th>
                                <th style="padding: 10px; text-align: right;">HPP Produksi</th>
                                <th style="padding: 10px; text-align: right;">Subtotal Harga Jual</th>
                            </tr>
                        </thead>
                        <tbody id="techBreakdownTableBody">
                            <tr>
                                <td style="padding: 10px;">
                                    <strong>1. Cetak Material Large Format</strong>
                                    <div style="font-size: 11px; color: var(--t-muted);">Biaya bahan cetak &amp;
                                        operasional mesin</div>
                                </td>
                                <td id="techRow1Spec" style="padding: 10px; font-size: 12.5px;">-</td>
                                <td id="techRow1Hpp" style="padding: 10px; text-align: right; font-weight: 600;">Rp 0
                                </td>
                                <td id="techRow1Subtotal"
                                    style="padding: 10px; text-align: right; font-weight: 700; color: var(--primary);">Rp
                                    0</td>
                            </tr>
                            <tr id="techRowLamination" style="display: none;">
                                <td style="padding: 10px;">
                                    <strong>2. Finishing Laminasi</strong>
                                    <div style="font-size: 11px; color: var(--t-muted);">Lapisan pelindung cetak
                                        outdoor/indoor</div>
                                </td>
                                <td id="techRow2Spec" style="padding: 10px; font-size: 12.5px;">Tanpa Laminasi</td>
                                <td id="techRow2Hpp" style="padding: 10px; text-align: right; font-weight: 600;">Rp 0
                                </td>
                                <td id="techRow2Subtotal"
                                    style="padding: 10px; text-align: right; font-weight: 700; color: var(--primary);">Rp
                                    0</td>
                            </tr>
                        </tbody>
                        <tbody id="techExtraComponentsRows">
                            {{-- Dynamically inserted additional components --}}
                        </tbody>
                        <tfoot>
                            <tr style="border-top: 2px solid var(--border);">
                                <th colspan="2"
                                    style="padding: 10px; text-align: left; font-size: 12.5px; font-weight: 800; text-transform: uppercase;">
                                    SUBTOTAL ITEM (SEBELUM DISKON &amp; PPN GLOBAL)
                                </th>
                                <th id="techTotalHppCol"
                                    style="padding: 10px; text-align: right; font-weight: 800; color: var(--t-base);">
                                    HPP: Rp 0
                                </th>
                                <th id="techGrandTotalCol"
                                    style="padding: 10px; text-align: right; font-weight: 800; color: var(--primary); font-size: 1.1rem;">
                                    Rp 0
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- 4-METRIC FINANCIAL KPI CARDS --}}
                <div>
                    <div
                        style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <i class="bi bi-graph-up-arrow"></i> RINGKASAN PROFITABILITAS &amp; FINANSIAL
                    </div>

                    <div class="tech-kpi-grid">
                        <div class="tech-kpi-card">
                            <span class="tech-kpi-label">Total HPP Item Aktif</span>
                            <span class="tech-kpi-val" id="techKpiTotalHpp">Rp 0</span>
                        </div>
                        <div class="tech-kpi-card highlight">
                            <span class="tech-kpi-label" style="color: var(--primary);">Subtotal Item Aktif</span>
                            <span class="tech-kpi-val" id="techKpiGrandTotal" style="color: var(--primary);">Rp
                                0</span>
                        </div>
                        <div class="tech-kpi-card profit">
                            <span class="tech-kpi-label" style="color: var(--primary);">Estimasi Profit Item Aktif</span>
                            <span class="tech-kpi-val" id="techKpiProfit" style="color: var(--primary);">Rp 0</span>
                        </div>
                        <div class="tech-kpi-card">
                            <span class="tech-kpi-label">Margin / Markup Item Aktif</span>
                            <span class="tech-kpi-val" style="font-size: 14.5px;">
                                <span id="techKpiMargin">0%</span> <span
                                    style="font-size: 11px; color: var(--t-muted); font-weight: 400;">(Markup <span
                                        id="techKpiMarkup">0%</span>)</span>
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- MODAL FOOT --}}
            <div class="modal-foot-custom">
                <button type="button" id="btnCancelTechModal" class="btn btn-secondary-custom">
                    Tutup
                </button>
            </div>

        </div>
    </div>

    {{-- =========================================================
        MODAL: PREVIEW LAYOUT ROLL LARGE FORMAT
    ========================================================== --}}
    <div class="modal-overlay" id="modalLFLayoutPreview" aria-hidden="true">
        <div class="modal modal-content-custom" style="max-width: 900px;" role="dialog" aria-modal="true"
            aria-labelledby="lfLayoutPreviewTitle">
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">VISUALISASI PRODUKSI</span>
                    <h3 class="modal-title-custom" id="lfLayoutPreviewTitle">Preview Layout Roll</h3>
                </div>
                <button type="button" class="modal-close-btn" data-close-lf-layout-preview
                    aria-label="Tutup preview layout">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div id="lfLayoutPreviewContent" style="padding: 20px; overflow-y: auto; flex: 1;">
                <div class="lf-layout-preview-controls">
                    <div style="display: flex; gap: 7px; flex-wrap: wrap;" role="group"
                        aria-label="Pilih tampilan preview layout">
                        <button type="button" data-lf-preview-mode="slider" aria-pressed="true">Slider</button>
                        <button type="button" data-lf-preview-mode="vertical" aria-pressed="false">Vertikal</button>
                    </div>
                    <span id="lfLayoutPreviewSummary" style="font-size: 12.5px; color: var(--t-muted);"
                        aria-live="polite">-</span>
                </div>
                <div class="lf-layout-preview-overview" aria-label="Ringkasan produksi">
                    <div class="lf-layout-preview-overview-card">
                        <span class="lf-layout-preview-overview-icon"><i class="bi bi-arrows"></i></span>
                        <div><span>Lebar roll</span><strong id="lfLayoutPreviewRollWidth">-</strong></div>
                    </div>
                    <div class="lf-layout-preview-overview-card">
                        <span class="lf-layout-preview-overview-icon"><i class="bi bi-grid"></i></span>
                        <div><span>Jumlah baris</span><strong id="lfLayoutPreviewRowCount">-</strong></div>
                    </div>
                    <div class="lf-layout-preview-overview-card">
                        <span class="lf-layout-preview-overview-icon"><i class="bi bi-rulers"></i></span>
                        <div><span>Panjang produksi</span><strong id="lfLayoutPreviewProductionLength">-</strong></div>
                    </div>
                </div>
                <div id="lfLayoutPreviewSlider">
                    <div class="lf-layout-preview-controls">
                        <button type="button" id="btnLfLayoutPreviewPrev" disabled><i class="bi bi-chevron-left"></i>
                            Baris sebelumnya</button>
                        <strong id="lfLayoutPreviewRowLabel" class="lf-layout-preview-row-count"
                            aria-live="polite">Baris 1 dari 1</strong>
                        <button type="button" id="btnLfLayoutPreviewNext" disabled>Baris berikutnya <i
                                class="bi bi-chevron-right"></i></button>
                    </div>
                    <div class="lf-layout-preview-stage">
                        <canvas id="lfLayoutPreviewLarge" width="1000" height="240"
                            aria-label="Visualisasi satu baris layout roll"></canvas>
                    </div>
                    <div id="lfLayoutPreviewLegend" style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px;">
                    </div>
                </div>
                <div id="lfLayoutPreviewVertical" style="display: none; max-height: 60vh; overflow-y: auto;"
                    aria-label="Semua baris preview layout secara vertikal"></div>
                <small id="lfLayoutPreviewFootnote" class="field-help" style="display: block; margin-top: 12px;">
                    Visualisasi mengikuti susunan lebar roll dan panjang produksi hasil kalkulasi.
                </small>
            </div>
            <div class="modal-foot-custom">
                <button type="button" class="btn btn-secondary-custom" data-close-lf-layout-preview>Tutup</button>
            </div>
        </div>
    </div>

    {{-- =========================================================
        MODAL 3: KONFIRMASI PENGIRIMAN KE CETAKIA (DEV MODE)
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
            <div style="padding: 22px 24px; background: var(--bg-card);">
                <p style="margin: 0 0 16px; font-size: 13px; color: var(--t-muted); line-height: 1.5;">
                    Data penawaran akan dikirim dan dicatat sebagai draf transaksi resmi di sistem Cetakia. Silakan periksa
                    kembali rincian di bawah ini:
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
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px;">
                            <span style="color: var(--t-muted);">Bahan &amp; Kuantiti:</span>
                            <span id="confirmItemDesc"
                                style="color: var(--t-base); font-weight: 600; text-align: right; max-width: 60%;">-</span>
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
                            <span style="color: var(--t-muted);">PPN (11%):</span>
                            <span id="confirmTaxText" style="font-weight: 600; color: var(--t-base);">Non-PPN
                                (0%)</span>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; padding-top: 4px;">
                            <span style="font-weight: 700; font-size: 14px; color: var(--t-base);">Grand Total
                                Penawaran:</span>
                            <strong id="confirmGrandTotal" style="font-size: 18px; color: #10b981; font-weight: 800;">Rp
                                0,00</strong>
                        </div>
                    </div>
                </div>

                {{-- INFO AMAN / BADGE KEAMANAN --}}
                <div
                    style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--t-muted); margin-bottom: 20px; padding: 8px 12px; background: rgba(16, 185, 129, 0.08); border-radius: 8px; border: 1px solid rgba(16, 185, 129, 0.2);">
                    <i class="bi bi-shield-check" style="color: #10b981; font-size: 15px;"></i>
                    <span>Tercatat sebagai Draf (Draft). Aman dan tidak mengubah data master apapun.</span>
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
        MODAL 4: NOTIFIKASI BERHASIL KIRIM KE CETAKIA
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

            <div style="padding: 24px; text-align: left;">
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
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Selesai / Tutup</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @include('admin.estimation.partials.customer-select2')
    <script>
        $(document).ready(function() {

            /* =====================================================
               1. SELECT2 INITIALIZATION
            ===================================================== */
            $('.select2').not('#customer_id').select2({
                width: '100%',
                placeholder: 'Pilih...'
            });

            // Inisialisasi Customer Select2 dengan Infinite Scroll & Animasi Loading
            initCetakiaCustomerSelect2('#customer_id');

            /* =====================================================
               2. ELEMENTS & REFERENCES
            ===================================================== */
            const form = document.getElementById('largeFormatEstimationForm');
            const locationSelect = $('#location_id');
            const vendorSelect = $('#vendor_id');
            const vendorField = $('#vendorField');
            const categorySelect = $('#category_id');
            const materialSelect = $('#material_id');
            const materialSizeSelect = $('#material_size_id');
            const laminationSelect = $('#lamination_id');
            const laminationSizeSelect = $('#lamination_size_id');
            const priceTypeSelect = $('#price_type');

            const lengthInput = document.getElementById('length');
            const widthInput = document.getElementById('width');
            const qtyInput = document.getElementById('qty');
            const estTimeInput = document.getElementById('estimation_time');
            const addLfSizeItemButton = document.getElementById('btnAddLfSizeItem');
            const additionalSizeItemsContainer = document.getElementById('additionalSizeItemsContainer');
            const sizeItemsHelp = document.getElementById('sizeItemsHelp');
            const btnAddLfItem = document.getElementById('btnAddLfItem');
            const lfQueuePanel = document.getElementById('lfQueuePanel');
            const lfQueueItems = document.getElementById('lfQueueItems');
            const lfQueueCount = document.getElementById('lfQueueCount');
            const lfQueueSubtotal = document.getElementById('lfQueueSubtotal');
            const btnClearLfQueue = document.getElementById('btnClearLfQueue');
            const layoutPreviewTrigger = document.getElementById('btnOpenLfLayoutPreview');
            const layoutPreviewThumbnail = document.getElementById('lfLayoutPreviewThumbnail');
            const layoutPreviewModal = document.getElementById('modalLFLayoutPreview');
            const layoutPreviewLarge = document.getElementById('lfLayoutPreviewLarge');
            const layoutPreviewSummary = document.getElementById('lfLayoutPreviewSummary');
            const layoutPreviewRowLabel = document.getElementById('lfLayoutPreviewRowLabel');
            const layoutPreviewPrevious = document.getElementById('btnLfLayoutPreviewPrev');
            const layoutPreviewNext = document.getElementById('btnLfLayoutPreviewNext');
            const layoutPreviewSlider = document.getElementById('lfLayoutPreviewSlider');
            const layoutPreviewVertical = document.getElementById('lfLayoutPreviewVertical');
            const layoutPreviewLegend = document.getElementById('lfLayoutPreviewLegend');
            const layoutPreviewFootnote = document.getElementById('lfLayoutPreviewFootnote');
            const layoutPreviewCloseButtons = document.querySelectorAll('[data-close-lf-layout-preview]');
            const layoutPreviewModeButtons = document.querySelectorAll('[data-lf-preview-mode]');
            let activeLfLayoutData = null;
            let activeLfLayoutRow = 0;
            let lfLayoutPreviewMode = 'slider';
            let quotationQueue = [];
            let quotationQueueSeq = 1;
            let currentQueuedId = null;
            let lfPricingControlsAvailable = false;

            const dimensionFieldsGrid = document.getElementById('dimensionFieldsGrid');
            const materialSizeField = document.getElementById('materialSizeField');

            const materialPriceSizeInput = $('#material_price_size_id');
            const laminationPriceSizeInput = $('#lamination_price_size_id');

            const materialCustomWidthInput = $('#material_custom_width');
            const materialPriceReferenceField = $('#materialPriceReferenceField');
            const materialPriceReferenceSelect = $('#material_price_reference_select');
            const laminationCustomWidthInput = $('#lamination_custom_width');

            const displayConfigurationInput = $('#display_configuration_id');
            const displayProductInput = $('#display_product_id');
            const displayComponentInput = $('#display_component_id');
            const displayComponentTypeInput = $('#display_component_type');

            // Diskon
            const discountRadios = document.querySelectorAll('input[name="discount_type"]');
            const discountValueField = document.getElementById('discountValueField');
            const discountValueInput = document.getElementById('discount_value');
            const discountValueLabel = document.getElementById('discountValueLabel');
            const discountSuffix = document.getElementById('discountSuffix');

            // Modals
            const modalQuotation = document.getElementById('modalLFQuotation');
            const btnOpenQuotationModal = document.getElementById('btnOpenQuotationModal');
            const btnCloseQuotationModal = document.getElementById('btnCloseQuotationModal');
            const btnCancelQuotationModal = document.getElementById('btnCancelQuotationModal');
            const btnPrintQuotationModal = document.getElementById('btnPrintQuotationModal');

            const modalTechnical = document.getElementById('modalLFTechnical');
            const btnOpenTechnicalModal = document.getElementById('btnOpenTechnicalModal');
            const btnCloseTechModal = document.getElementById('btnCloseTechModal');
            const btnCancelTechModal = document.getElementById('btnCancelTechModal');

            // Summary card elements
            const liveEmptyState = document.getElementById('liveEmptyState');
            const liveResultContainer = document.getElementById('liveResultContainer');
            const liveItemPriceSummary = document.getElementById('lfActiveItemPrice');
            const liveErrorState = document.getElementById('liveErrorState');
            const lfGlobalPricingControls = document.getElementById('lfGlobalPricingControls');
            const lfQueueRetainedHint = document.getElementById('lfQueueRetainedHint');
            const liveErrorMessage = document.getElementById('liveErrorMessage');
            const btnSwapDimensionsError = document.getElementById('btnSwapDimensionsError');
            const swapLengthPreview = document.getElementById('swapLengthPreview');
            const swapWidthPreview = document.getElementById('swapWidthPreview');
            const swapTipText = document.getElementById('swapTipText');
            const btnDisableLaminationError = document.getElementById('btnDisableLaminationError');
            const btnSwapDimensionsForm = document.getElementById('btnSwapDimensionsForm');
            const dimensionHeaderWrap = document.getElementById('dimensionHeaderWrap');
            const liveCalcSpinner = document.getElementById('liveCalcSpinner');
            const livePriceTypeBadge = document.getElementById('livePriceTypeBadge');
            const btnResetForm = document.getElementById('btnResetForm');

            /* =====================================================
               3. URLS & CONSTANTS
            ===================================================== */
            const materialsUrl = "{{ route('admin_get_materials') }}";
            const materialSizesUrl = "{{ route('admin_get_material_sizes') }}";
            const laminationsUrl = "{{ route('admin_get_laminations') }}";
            const laminationSizesUrl = "{{ route('admin_get_laminations_sizes') }}";
            const categoriesUrl = "{{ route('admin_get_lf_categories') }}";
            const engineName = 'Large Format';

            /* =====================================================
               4. HELPER FUNCTIONS
            ===================================================== */
            function isDisplayCategory() {
                return (
                    categorySelect.find('option:selected')
                    .text()
                    .trim()
                    .toLowerCase() === 'display'
                );
            }

            function isOutsourcingLocation() {
                return locationSelect
                    .find('option:selected')
                    .text()
                    .trim()
                    .toLowerCase() === 'outsourcing';
            }

            function resetDisplayIdentity() {
                displayConfigurationInput.val('');
                displayProductInput.val('');
                displayComponentInput.val('');
                displayComponentTypeInput.val('');
            }

            function formatRupiah(num) {
                const n = Number(num) || 0;
                return 'Rp ' + n.toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function formatNumber(value, maxDecimals = 2) {
                const n = Number(value) || 0;
                return new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: maxDecimals
                }).format(n);
            }

            function readLfSizeItems() {
                const items = [];
                const firstItem = {
                    length: Number(lengthInput.value),
                    width: Number(widthInput.value),
                    qty: Number(qtyInput.value)
                };
                const firstValid = firstItem.length > 0 && firstItem.width > 0 &&
                    Number.isInteger(firstItem.qty) && firstItem.qty > 0;

                if (firstValid) items.push(firstItem);

                const extraRows = additionalSizeItemsContainer.querySelectorAll('.lf-size-item-row');
                let allExtraRowsValid = true;
                extraRows.forEach(function(row) {
                    const item = {
                        length: Number(row.querySelector('.lf-size-length').value),
                        width: Number(row.querySelector('.lf-size-width').value),
                        qty: Number(row.querySelector('.lf-size-qty').value)
                    };
                    const valid = item.length > 0 && item.width > 0 &&
                        Number.isInteger(item.qty) && item.qty > 0;

                    if (valid) {
                        items.push(item);
                    } else {
                        allExtraRowsValid = false;
                    }
                });

                return {
                    items,
                    valid: firstValid && allExtraRowsValid
                };
            }

            function updateLfSizeItemLabels() {
                additionalSizeItemsContainer.querySelectorAll('.lf-size-item-row').forEach(function(row, index) {
                    const label = row.querySelector('.lf-size-item-label');
                    if (label) label.textContent = `Ukuran ke-${index + 2}`;
                });
            }

            function addLfSizeItemRow() {
                const row = document.createElement('div');
                row.className = 'lf-size-item-row';
                row.innerHTML = `
                    <div class="lf-size-item-row-head">
                        <strong class="lf-size-item-label" style="font-size:12px;color:var(--t-base);">Ukuran tambahan</strong>
                        <div class="lf-size-item-actions">
                            <button type="button" class="btn lf-size-swap" style="font-size:11px;padding:4px 8px;border:1px solid var(--border);background:var(--bg-card);color:var(--t-base);border-radius:6px;">
                                <i class="bi bi-arrow-left-right"></i> Tukar
                            </button>
                            <button type="button" class="btn lf-size-remove" aria-label="Hapus ukuran" style="font-size:11px;padding:4px 8px;border:1px solid rgba(239,68,68,.25);background:rgba(239,68,68,.08);color:#dc2626;border-radius:6px;">
                                <i class="bi bi-trash3"></i> Hapus
                            </button>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="field">
                            <label class="field-label">Panjang (cm) <span class="req">*</span></label>
                            <input class="input lf-size-length" type="number" min="0.01" step="0.01" inputmode="decimal" placeholder="Contoh: 200" required>
                        </div>
                        <div class="field">
                            <label class="field-label">Lebar (cm) <span class="req">*</span></label>
                            <input class="input lf-size-width" type="number" min="0.01" step="0.01" inputmode="decimal" placeholder="Contoh: 100" required>
                        </div>
                        <div class="field">
                            <label class="field-label">Jumlah (pcs) <span class="req">*</span></label>
                            <input class="input lf-size-qty" type="number" min="1" step="1" inputmode="numeric" placeholder="Contoh: 2" required>
                        </div>
                    </div>
                `;

                row.querySelectorAll('input').forEach(function(input) {
                    input.addEventListener('input', triggerRealtimeCalculation);
                });
                row.querySelector('.lf-size-swap').addEventListener('click', function() {
                    const rowLength = row.querySelector('.lf-size-length');
                    const rowWidth = row.querySelector('.lf-size-width');
                    const oldLength = rowLength.value;
                    rowLength.value = rowWidth.value;
                    rowWidth.value = oldLength;
                    triggerRealtimeCalculation();
                });
                row.querySelector('.lf-size-remove').addEventListener('click', function() {
                    row.remove();
                    updateLfSizeItemLabels();
                    triggerRealtimeCalculation();
                });

                additionalSizeItemsContainer.appendChild(row);
                updateLfSizeItemLabels();
                triggerRealtimeCalculation();
            }

            function getLfProductSignature() {
                const componentValues = Array.from(
                    additionalComponentsContainer.querySelectorAll('.additional-component-item')
                ).map(function(component) {
                    return Array.from(component.querySelectorAll('input, select')).map(function(input) {
                        return input.value;
                    });
                });

                return JSON.stringify({
                    location: locationSelect.val(),
                    vendor: vendorSelect.val(),
                    category: categorySelect.val(),
                    material: materialSelect.val(),
                    priceType: priceTypeSelect.val(),
                    sizeItems: readLfSizeItems().items,
                    materialSize: materialSizeSelect.val(),
                    materialCustomWidth: materialCustomWidthInput.val(),
                    materialPriceReference: materialPriceSizeInput.val(),
                    lamination: laminationSelect.val(),
                    laminationSize: laminationSizeSelect.val(),
                    laminationCustomWidth: laminationCustomWidthInput.val(),
                    components: componentValues
                });
            }

            function clearLfSizeItems() {
                additionalSizeItemsContainer.replaceChildren();
                updateLfSizeItemLabels();
            }

            if (addLfSizeItemButton) {
                addLfSizeItemButton.addEventListener('click', addLfSizeItemRow);
            }

            function formatPercentage(num) {
                const n = Number(num) || 0;
                return n.toFixed(1).replace('.', ',') + '%';
            }

            function updatePriceTypeBadge() {
                const pt = priceTypeSelect.val();
                if (livePriceTypeBadge) {
                    livePriceTypeBadge.textContent = pt === 'division' ? 'Harga Divisi' : 'Harga Umum';
                }
            }

            /* =====================================================
               5. TOGGLE FIELDS (DISPLAY & VENDOR & CUSTOM WIDTH)
            ===================================================== */
            function toggleDisplayFields() {
                const isDisplay = isDisplayCategory();

                if (dimensionHeaderWrap) dimensionHeaderWrap.style.display = isDisplay ? 'none' : 'flex';
                if (dimensionFieldsGrid) dimensionFieldsGrid.style.display = isDisplay ? 'none' : '';
                if (materialSizeField) materialSizeField.style.display = isDisplay ? 'none' : '';
                if (additionalSizeItemsContainer) additionalSizeItemsContainer.style.display = isDisplay ? 'none' :
                    '';
                if (addLfSizeItemButton) addLfSizeItemButton.style.display = isDisplay ? 'none' : '';
                if (sizeItemsHelp) sizeItemsHelp.style.display = isDisplay ? 'none' : 'block';

                $(lengthInput).prop('required', !isDisplay);
                $(widthInput).prop('required', !isDisplay);
                materialSizeSelect.prop('required', !isDisplay);

                if (isDisplay) {
                    lengthInput.value = '';
                    widthInput.value = '';
                    clearLfSizeItems();
                    materialSizeSelect.val(null).trigger('change.select2');
                }
            }

            function toggleVendorField() {
                if (isOutsourcingLocation()) {
                    vendorField.show();
                    vendorSelect.prop('required', true);
                } else {
                    vendorSelect.val('').trigger('change.select2');
                    vendorSelect.prop('required', false);
                    vendorField.hide();
                }
            }

            function toggleCustomWidth(type) {
                const isMaterial = type === 'material';
                const select = isMaterial ? materialSizeSelect : laminationSizeSelect;
                const input = isMaterial ? materialCustomWidthInput : laminationCustomWidthInput;
                const isCustom = select.val() === '__custom__';

                if (isCustom) {
                    const priceSizeInput = isMaterial ? materialPriceSizeInput : laminationPriceSizeInput;
                    const referenceOptions = select.find('option').filter(function() {
                        return this.value && this.value !== '__custom__';
                    });
                    const currentReferenceId = priceSizeInput.val();
                    const hasCurrentReference = referenceOptions.toArray().some(function(option) {
                        return option.value === currentReferenceId;
                    });

                    priceSizeInput.val(
                        hasCurrentReference ?
                        currentReferenceId :
                        (referenceOptions.first().val() || '')
                    );

                    input.prop('disabled', false).prop('required', true).show();

                    if (isMaterial && isOutsourcingLocation()) {
                        materialPriceReferenceField.show();
                        materialPriceReferenceSelect.prop('required', true).val(priceSizeInput.val());
                    }
                } else {
                    input.val('').prop('disabled', true).prop('required', false).hide();

                    if (isMaterial) {
                        materialPriceReferenceField.hide();
                        materialPriceReferenceSelect.prop('required', false).val('');
                    }
                }
            }

            /* =====================================================
               6. AJAX CASCADES (CATEGORIES, MATERIALS, SIZES)
            ===================================================== */
            function loadCategories() {
                categorySelect.empty().append('<option value="">Pilih Kategori</option>').trigger('change.select2');

                fetch(categoriesUrl, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.success && Array.isArray(data.data)) {
                            data.data.forEach(category => {
                                categorySelect.append(new Option(category.name, category.id, false,
                                    false));
                            });
                            categorySelect.trigger('change.select2');
                            toggleDisplayFields();
                        }
                    })
                    .catch(error => {
                        console.error('Error loading categories:', error);
                    });
            }

            async function loadMaterials() {
                const locationId = locationSelect.val();
                const categoryId = categorySelect.val();
                const vendorId = vendorSelect.val();
                const isDisplay = isDisplayCategory();
                const isOutsourcing = isOutsourcingLocation();

                resetDisplayIdentity();

                materialSelect.empty().append('<option value="">Pilih Material</option>').val(null).trigger(
                    'change.select2');
                materialSizeSelect.empty().append('<option value="">Pilih Lebar Bahan</option>').val(null)
                    .trigger('change.select2');

                if (!locationId || !categoryId) return;
                if (isOutsourcing && !vendorId) return;

                try {
                    const url = new URL(materialsUrl, window.location.origin);
                    url.searchParams.set('location_id', locationId);
                    url.searchParams.set('category_id', categoryId);
                    url.searchParams.set('engine', engineName);
                    if (isOutsourcing) url.searchParams.set('vendor_id', vendorId);

                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) throw new Error('Gagal mengambil data material.');
                    const result = await response.json();
                    if (!result.success) throw new Error(result.message || 'Data material gagal diambil.');

                    result.data.forEach(function(material) {
                        const option = new Option(material.material_name, material.id, false, false);
                        if (isDisplay) {
                            option.dataset.configurationId = material.configuration_id || '';
                            option.dataset.displayProductId = material.display_product_id || '';
                            option.dataset.componentId = material.component_id || '';
                            option.dataset.componentType = material.component_type || '';
                        }
                        materialSelect.append(option);
                    });

                    materialSelect.trigger('change.select2');
                } catch (error) {
                    console.error('Load Material Error:', error);
                }
            }

            async function loadMaterialSizes() {
                const locationId = locationSelect.val();
                const categoryId = categorySelect.val();
                const materialId = materialSelect.val();
                const vendorId = vendorSelect.val();
                const isOutsourcing = isOutsourcingLocation();

                materialSizeSelect.empty().append('<option value="">Pilih Lebar Bahan</option>').val(null)
                    .trigger('change.select2');
                materialPriceSizeInput.val('');
                materialPriceReferenceSelect.empty().append('<option value=""></option>');
                materialPriceReferenceField.hide();
                materialCustomWidthInput.val('').prop('disabled', true).prop('required', false).hide();

                if (!locationId || !categoryId || !materialId) return;
                if (isOutsourcing && !vendorId) return;

                try {
                    const url = new URL(materialSizesUrl, window.location.origin);
                    url.searchParams.set('location_id', locationId);
                    url.searchParams.set('category_id', categoryId);
                    url.searchParams.set('material_id', materialId);
                    url.searchParams.set('engine', engineName);
                    if (isOutsourcing) url.searchParams.set('vendor_id', vendorId);

                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) throw new Error('Gagal mengambil data lebar bahan.');
                    const result = await response.json();
                    if (!result.success) throw new Error(result.message || 'Data lebar bahan gagal diambil.');

                    result.data.forEach(function(size) {
                        const optText = size.width + ' cm';
                        const opt = new Option(optText, size.id, false, false);
                        $(opt).attr('data-width', size.width);
                        materialSizeSelect.append(opt);
                        materialPriceReferenceSelect.append(new Option(optText, size.id, false, false));
                    });

                    // Opsi Custom
                    const customOption = new Option('+ Custom / Input Manual', '__custom__', false, false);
                    materialSizeSelect.append(customOption);

                    materialSizeSelect.trigger('change.select2');
                } catch (error) {
                    console.error('Load Material Size Error:', error);
                }
            }

            async function loadLaminations() {
                const locationId = locationSelect.val();
                const categoryId = categorySelect.val();

                laminationSelect.find('option').not('[value="none"]').remove();
                if (laminationSelect.find('option[value="none"]').length === 0) {
                    laminationSelect.prepend('<option value="none">Tanpa Laminasi</option>');
                }
                laminationSelect.val('none').trigger('change.select2');

                laminationSizeSelect.empty().append('<option value="">Pilih Ukuran Laminasi</option>').val(null)
                    .trigger('change.select2');
                laminationCustomWidthInput.val('').prop('disabled', true).prop('required', false).hide();

                if (!locationId || !categoryId) return;

                try {
                    const url = new URL(laminationsUrl, window.location.origin);
                    url.searchParams.set('location_id', locationId);
                    url.searchParams.set('category_id', categoryId);

                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) throw new Error('Gagal mengambil data laminasi.');
                    const result = await response.json();
                    if (!result.success) throw new Error(result.message || 'Data laminasi gagal diambil.');

                    result.data.forEach(function(lamination) {
                        laminationSelect.append(new Option(lamination.name, lamination.id, false,
                            false));
                    });

                    laminationSelect.val('none').trigger('change.select2');
                } catch (error) {
                    console.error('Load Lamination Error:', error);
                }
            }

            async function loadLaminationSizes() {
                const locationId = locationSelect.val();
                const categoryId = categorySelect.val();
                const laminationId = laminationSelect.val();

                laminationSizeSelect.empty().append('<option value="">Pilih Ukuran Laminasi</option>').val(null)
                    .trigger('change.select2');
                laminationCustomWidthInput.val('').prop('disabled', true).prop('required', false).hide();

                if (!locationId || !categoryId || !laminationId || laminationId === 'none') return;

                try {
                    const url = new URL(laminationSizesUrl, window.location.origin);
                    url.searchParams.set('location_id', locationId);
                    url.searchParams.set('category_id', categoryId);
                    url.searchParams.set('lamination_id', laminationId);

                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) throw new Error('Gagal mengambil ukuran laminasi.');
                    const result = await response.json();
                    if (!result.success) throw new Error(result.message || 'Ukuran laminasi gagal diambil.');

                    const prodW = parseFloat(widthInput.value) || 0;
                    result.data.forEach(function(size) {
                        const sizeW = parseFloat(size.width) || 0;
                        let label = formatNumber(size.width) + ' cm';
                        if (size.length !== null && size.length !== undefined) {
                            label += ' × ' + formatNumber(size.length) + ' cm';
                        }
                        if (prodW > 0 && sizeW > 0 && sizeW < prodW) {
                            label += ' (Tidak Muat)';
                        }
                        const opt = new Option(label, size.id, false, false);
                        $(opt).attr('data-width', size.width);
                        laminationSizeSelect.append(opt);
                    });

                    laminationSizeSelect.append(new Option('+ Custom / Input Manual', '__custom__', false,
                        false));
                    laminationSizeSelect.trigger('change.select2');
                } catch (error) {
                    console.error('Load Lamination Size Error:', error);
                }
            }

            /* =====================================================
               7. EVENT BINDINGS FOR CASCADES
            ===================================================== */
            locationSelect.on('change', function() {
                toggleVendorField();
                loadMaterials();
                loadLaminations();
                updateQuotationCustomerInfo();
                triggerRealtimeCalculation();
            });

            vendorSelect.on('change', function() {
                loadMaterials();
                triggerRealtimeCalculation();
            });

            categorySelect.on('change', function() {
                resetDisplayIdentity();
                toggleDisplayFields();
                loadMaterials();
                loadLaminations();
                triggerRealtimeCalculation();
            });

            materialSelect.on('change', function() {
                if (isDisplayCategory()) {
                    const selectedOption = this.options[this.selectedIndex];
                    displayConfigurationInput.val(selectedOption?.dataset.configurationId || '');
                    displayProductInput.val(selectedOption?.dataset.displayProductId || '');
                    displayComponentInput.val(selectedOption?.dataset.componentId || '');
                    displayComponentTypeInput.val(selectedOption?.dataset.componentType || '');

                    materialSizeSelect.empty().append('<option value=""></option>').val(null).trigger(
                        'change.select2');
                    triggerRealtimeCalculation();
                    return;
                }

                resetDisplayIdentity();
                loadMaterialSizes();
                triggerRealtimeCalculation();
            });

            materialSizeSelect.on('change', function() {
                const val = this.value;
                if (val && val !== '__custom__') {
                    materialPriceSizeInput.val(val);
                } else if (!val) {
                    materialPriceSizeInput.val('');
                }
                toggleCustomWidth('material');
                triggerRealtimeCalculation();
            });

            materialPriceReferenceSelect.on('change', function() {
                materialPriceSizeInput.val(this.value);
                triggerRealtimeCalculation();
            });

            laminationSelect.on('change', function() {
                loadLaminationSizes();
                triggerRealtimeCalculation();
            });

            laminationSizeSelect.on('change', function() {
                const val = this.value;
                if (val && val !== '__custom__') {
                    laminationPriceSizeInput.val(val);
                } else if (!val) {
                    laminationPriceSizeInput.val('');
                }
                toggleCustomWidth('lamination');
                triggerRealtimeCalculation();
            });

            priceTypeSelect.on('change', function() {
                updatePriceTypeBadge();
                triggerRealtimeCalculation();
            });

            // Initialize cascades on startup
            toggleVendorField();
            loadCategories();

            /* =====================================================
               8. KOMPONEN TAMBAHAN REPEATER
            ===================================================== */
            const addAdditionalComponentButton = document.getElementById('addAdditionalComponentButton');
            const additionalComponentsContainer = document.getElementById('additionalComponentsContainer');
            let additionalComponentIndex = 0;

            function addAdditionalComponent() {
                const index = additionalComponentIndex++;
                const componentHtml = `
                    <div class="additional-component-item" data-component-index="${index}"
                        style="border: 1px solid var(--border); border-radius: 12px; padding: 18px; margin-bottom: 14px; background: var(--bg-card);">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px;">
                            <div style="font-size: 13.5px; font-weight: 700; color: var(--t-base);">
                                Komponen Tambahan #<span class="additional-component-number">${index + 1}</span>
                            </div>
                            <button type="button" class="btn btn-danger btn-remove-additional-component" style="padding: 4px 8px; font-size: 12px;">
                                <i class="bi bi-trash3-fill"></i> Hapus
                            </button>
                        </div>

                        <div class="form-grid">
                            {{-- Tipe Komponen --}}
                            <div class="field">
                                <label class="field-label" for="additional_component_type_${index}">Tipe</label>
                                <select id="additional_component_type_${index}" name="additional_components[${index}][type]"
                                    class="select select2 additional-component-type">
                                    <option value=""></option>
                                    <option value="Material">Material</option>
                                    <option value="Finishing">Finishing</option>
                                    <option value="Jasa Pemasangan">Jasa Pemasangan</option>
                                </select>
                            </div>

                            {{-- Nama Komponen --}}
                            <div class="field">
                                <label class="field-label" for="additional_component_name_${index}">Nama Komponen</label>
                                <input type="text" id="additional_component_name_${index}" name="additional_components[${index}][name]"
                                    class="input additional-component-name" placeholder="Contoh: Mata Ayam / Keling" autocomplete="off">
                            </div>

                            {{-- Qty --}}
                            <div class="field">
                                <label class="field-label" for="additional_component_qty_${index}">Qty</label>
                                <input type="number" id="additional_component_qty_${index}" name="additional_components[${index}][qty]"
                                    class="input additional-component-qty" min="1" step="1" value="1">
                            </div>

                            {{-- Tipe Harga --}}
                            <div class="field">
                                <label class="field-label" for="additional_component_price_type_${index}">Tipe Harga</label>
                                <select id="additional_component_price_type_${index}" name="additional_components[${index}][price_type]"
                                    class="select select2 additional-component-price-type">
                                    <option value="unit_price" selected>Harga Satuan (Rp)</option>
                                    <option value="hpp_margin">HPP + Margin %</option>
                                </select>
                            </div>
                        </div>

                        {{-- Harga Satuan Wrapper --}}
                        <div class="additional-component-unit-price-wrapper" style="margin-top: 14px;">
                            <div class="field">
                                <label class="field-label" for="additional_component_unit_price_${index}">Harga Satuan (Rp)</label>
                                <input type="text" id="additional_component_unit_price_${index}" name="additional_components[${index}][unit_price]"
                                    class="input additional-component-unit-price" inputmode="numeric" placeholder="Contoh: 15.000">
                                <small class="field-help">Harga jual per unit komponen.</small>
                            </div>
                        </div>

                        {{-- HPP + Margin Wrapper --}}
                        <div class="additional-component-hpp-margin-wrapper" style="display: none; margin-top: 14px;">
                            <div class="form-grid">
                                <div class="field">
                                    <label class="field-label" for="additional_component_hpp_${index}">HPP / Unit (Rp)</label>
                                    <input type="text" id="additional_component_hpp_${index}" name="additional_components[${index}][hpp]"
                                        class="input additional-component-hpp" inputmode="numeric" placeholder="Contoh: 10.000">
                                </div>
                                <div class="field">
                                    <label class="field-label" for="additional_component_margin_${index}">Margin</label>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <input type="number" id="additional_component_margin_${index}" name="additional_components[${index}][margin]"
                                            class="input additional-component-margin" min="0" max="99.99" step="0.01" placeholder="Contoh: 40">
                                        <span>%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="field" style="margin-top: 10px;">
                                <label class="field-label">Harga Jual / Unit (Otomatis)</label>
                                <input type="text" class="input additional-component-calculated-price" value="Rp 0" readonly>
                            </div>
                        </div>
                    </div>
                `;

                additionalComponentsContainer.insertAdjacentHTML('beforeend', componentHtml);
                const component = additionalComponentsContainer.lastElementChild;

                // Init Select2
                $(component).find('.select2').select2({
                    width: '100%',
                    placeholder: 'Pilih...'
                });

                initializeAdditionalComponent(component);
                updateAdditionalComponentNumbers();
            }

            function initializeAdditionalComponent(component) {
                const priceTypeSelect = component.querySelector('.additional-component-price-type');
                const unitPriceWrapper = component.querySelector('.additional-component-unit-price-wrapper');
                const hppMarginWrapper = component.querySelector('.additional-component-hpp-margin-wrapper');
                const hppInput = component.querySelector('.additional-component-hpp');
                const unitPriceInput = component.querySelector('.additional-component-unit-price');
                const marginInput = component.querySelector('.additional-component-margin');
                const calculatedPriceInput = component.querySelector('.additional-component-calculated-price');
                const removeButton = component.querySelector('.btn-remove-additional-component');

                function formatCompNumber(val) {
                    const raw = String(val || '').replace(/\D/g, '');
                    return raw ? new Intl.NumberFormat('id-ID', {
                        maximumFractionDigits: 0
                    }).format(Number(raw)) : '';
                }

                function recalcPrice() {
                    if (priceTypeSelect.value !== 'hpp_margin') {
                        calculatedPriceInput.value = 'Rp 0';
                        return;
                    }
                    const hpp = Number(String(hppInput.value || '').replace(/\./g, '')) || 0;
                    const margin = Number(marginInput.value) || 0;
                    if (hpp <= 0 || margin <= 0) {
                        calculatedPriceInput.value = 'Rp 0';
                        return;
                    }
                    const divisor = 1 - (margin / 100);
                    if (divisor <= 0) {
                        calculatedPriceInput.value = 'Rp 0';
                        return;
                    }
                    calculatedPriceInput.value = formatRupiah(hpp / divisor);
                }

                unitPriceInput.addEventListener('input', function() {
                    this.value = formatCompNumber(this.value);
                    triggerRealtimeCalculation();
                });

                hppInput.addEventListener('input', function() {
                    this.value = formatCompNumber(this.value);
                    recalcPrice();
                    triggerRealtimeCalculation();
                });

                marginInput.addEventListener('input', function() {
                    recalcPrice();
                    triggerRealtimeCalculation();
                });

                $(priceTypeSelect).on('change', function() {
                    if (this.value === 'hpp_margin') {
                        unitPriceWrapper.style.display = 'none';
                        hppMarginWrapper.style.display = 'block';
                        recalcPrice();
                    } else {
                        unitPriceWrapper.style.display = 'block';
                        hppMarginWrapper.style.display = 'none';
                        calculatedPriceInput.value = 'Rp 0';
                    }
                    triggerRealtimeCalculation();
                });

                $(component).find('.additional-component-type').on('change', triggerRealtimeCalculation);
                component.querySelector('.additional-component-name').addEventListener('input',
                    triggerRealtimeCalculation);
                component.querySelector('.additional-component-qty').addEventListener('input',
                    triggerRealtimeCalculation);

                removeButton.addEventListener('click', function() {
                    const selects = $(component).find('.select2-hidden-accessible');
                    selects.each(function() {
                        $(this).select2('destroy');
                    });
                    component.remove();
                    updateAdditionalComponentNumbers();
                    triggerRealtimeCalculation();
                });
            }

            function updateAdditionalComponentNumbers() {
                const components = additionalComponentsContainer.querySelectorAll('.additional-component-item');
                components.forEach(function(comp, idx) {
                    const numEl = comp.querySelector('.additional-component-number');
                    if (numEl) numEl.textContent = idx + 1;
                });
            }

            if (addAdditionalComponentButton) {
                addAdditionalComponentButton.addEventListener('click', addAdditionalComponent);
            }

            /* =====================================================
               9. DISKON CONTROLS
            ===================================================== */
            discountRadios.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    const type = this.value;
                    if (type === 'none') {
                        discountValueField.hidden = true;
                        discountValueInput.disabled = true;
                        discountValueInput.value = '';
                    } else if (type === 'percentage') {
                        discountValueField.hidden = false;
                        discountValueInput.disabled = false;
                        discountValueInput.value = '';
                        discountSuffix.textContent = '%';
                        discountValueLabel.textContent = 'Persentase Diskon';
                        discountValueInput.placeholder = 'Contoh: 10';
                    } else if (type === 'nominal') {
                        discountValueField.hidden = false;
                        discountValueInput.disabled = false;
                        discountValueInput.value = '';
                        discountSuffix.textContent = 'Rp';
                        discountValueLabel.textContent = 'Nominal Diskon';
                        discountValueInput.placeholder = 'Contoh: 25.000';
                    }
                    triggerRealtimeCalculation();
                });
            });

            discountValueInput.addEventListener('input', function() {
                const selectedType = document.querySelector('input[name="discount_type"]:checked')?.value;
                if (selectedType === 'percentage') {
                    let val = this.value.replace(/[^0-9.]/g, '');
                    const parts = val.split('.');
                    if (parts.length > 2) val = parts[0] + '.' + parts.slice(1).join('');
                    this.value = val;
                } else if (selectedType === 'nominal') {
                    const raw = this.value.replace(/\D/g, '');
                    this.value = raw ? new Intl.NumberFormat('id-ID', {
                        maximumFractionDigits: 0
                    }).format(Number(raw)) : '';
                }
                triggerRealtimeCalculation();
            });

            /* =====================================================
               10. MODAL CONTROLS (QUOTATION & TECHNICAL)
            ===================================================== */
            let lastCalculatedData = null;
            let lastCalculatedSignature = null;
            let currentQueuedSignature = null;

            const lfPreviewColors = ['#2563eb', '#f97316', '#10b981', '#a855f7', '#e11d48', '#0891b2'];

            function drawLfLayoutRow(canvas, row, resultData) {
                if (!canvas || !row) return;

                const isStagePreview = Boolean(canvas.closest && canvas.closest('.lf-layout-preview-stage'));
                const bounds = canvas.getBoundingClientRect();
                const cssWidth = Math.max(160, bounds.width || canvas.width || 440);
                const padding = 12;
                const plotTop = 22;
                const plotBottom = isStagePreview ? 16 : 8;
                const rollWidth = Number(resultData.material_width) || 1;
                const rowLength = Number(row.length) || 1;

                const availableWidth = cssWidth - (padding * 2);
                let cssHeight = Math.max(70, bounds.height || canvas.height || 120);
                if (isStagePreview) {
                    const idealPlotHeight = availableWidth * (rollWidth / rowLength);
                    const clampedPlotHeight = Math.max(110, Math.min(320, Math.round(idealPlotHeight)));
                    cssHeight = clampedPlotHeight + plotTop + plotBottom;
                    canvas.style.height = `${cssHeight}px`;
                }

                const ratio = window.devicePixelRatio || 1;
                canvas.width = Math.round(cssWidth * ratio);
                canvas.height = Math.round(cssHeight * ratio);

                const context = canvas.getContext('2d');
                context.scale(ratio, ratio);
                context.clearRect(0, 0, cssWidth, cssHeight);

                const availableHeight = cssHeight - plotTop - plotBottom;
                const scale = Math.min(availableWidth / rowLength, availableHeight / rollWidth);
                const plotWidth = rowLength * scale;
                const plotHeight = rollWidth * scale;
                const plotLeft = padding + ((availableWidth - plotWidth) / 2);
                const css = getComputedStyle(document.documentElement);
                const cardColor = css.getPropertyValue('--bg-card').trim() || '#ffffff';
                const mutedColor = css.getPropertyValue('--bg-muted').trim() || '#f1f5f9';
                const borderColor = css.getPropertyValue('--border').trim() || '#cbd5e1';
                const textColor = css.getPropertyValue('--t-base').trim() || '#0f172a';
                const mutedTextColor = css.getPropertyValue('--t-muted').trim() || '#64748b';

                const background = context.createLinearGradient(0, 0, cssWidth, cssHeight);
                background.addColorStop(0, cardColor);
                background.addColorStop(1, mutedColor);
                context.fillStyle = background;
                context.fillRect(0, 0, cssWidth, cssHeight);

                context.fillStyle = mutedTextColor;
                context.font = '700 8px sans-serif';
                context.textBaseline = 'alphabetic';
                context.textAlign = 'left';
                context.fillText(`BARIS · ${formatNumber(rowLength)} cm`, plotLeft, 13);
                context.textAlign = 'right';
                context.fillText(`ROLL · ${formatNumber(rollWidth)} cm`, plotLeft + plotWidth, 13);

                context.fillStyle = mutedColor;
                context.fillRect(plotLeft, plotTop, plotWidth, plotHeight);
                context.save();
                context.beginPath();
                context.rect(plotLeft, plotTop, plotWidth, plotHeight);
                context.clip();
                context.strokeStyle = borderColor;
                context.lineWidth = 0.6;
                context.globalAlpha = 0.38;
                const gridSize = Math.max(12, Math.min(24, Math.round(plotWidth / 10)));
                for (let x = plotLeft + gridSize; x < plotLeft + plotWidth; x += gridSize) {
                    context.beginPath();
                    context.moveTo(x, plotTop);
                    context.lineTo(x, plotTop + plotHeight);
                    context.stroke();
                }
                for (let y = plotTop + gridSize; y < plotTop + plotHeight; y += gridSize) {
                    context.beginPath();
                    context.moveTo(plotLeft, y);
                    context.lineTo(plotLeft + plotWidth, y);
                    context.stroke();
                }
                context.restore();

                function drawRoundedRect(x, y, width, height, radius) {
                    const r = Math.min(radius, width / 2, height / 2);
                    context.beginPath();
                    context.moveTo(x + r, y);
                    context.lineTo(x + width - r, y);
                    context.quadraticCurveTo(x + width, y, x + width, y + r);
                    context.lineTo(x + width, y + height - r);
                    context.quadraticCurveTo(x + width, y + height, x + width - r, y + height);
                    context.lineTo(x + r, y + height);
                    context.quadraticCurveTo(x, y + height, x, y + height - r);
                    context.lineTo(x, y + r);
                    context.quadraticCurveTo(x, y, x + r, y);
                    context.closePath();
                }

                (row.items || []).forEach(function(layoutItem) {
                    const itemInfo = (resultData.size_items || [])[layoutItem.index] || {};
                    const color = lfPreviewColors[layoutItem.index % lfPreviewColors.length];
                    for (let pieceIndex = 0; pieceIndex < Number(layoutItem.qty || 0); pieceIndex++) {
                        // Orientasi horizontal: sumbu X = panjang baris (roll feed), sumbu Y = lebar roll
                        const x = plotLeft;
                        const y = plotTop + (Number(layoutItem.x) + (pieceIndex * Number(layoutItem
                            .width))) * scale;
                        const width = Number(layoutItem.length) * scale;
                        const height = Number(layoutItem.width) * scale;

                        context.save();
                        context.shadowColor = 'rgba(15, 23, 42, 0.22)';
                        context.shadowBlur = 4;
                        context.shadowOffsetY = 2;
                        drawRoundedRect(x + 1, y + 1, Math.max(0, width - 2), Math.max(0, height - 2), 5);
                        context.fillStyle = color;
                        context.fill();
                        context.restore();

                        const boxY = y;
                        drawRoundedRect(x + 1, boxY + 1, Math.max(0, width - 2), Math.max(0, height - 2),
                            5);
                        context.strokeStyle = 'rgba(255, 255, 255, 0.92)';
                        context.lineWidth = 1.5;
                        context.stroke();

                        if (width > 58 && height > 30) {
                            const label =
                                `${formatNumber(itemInfo.length || layoutItem.length)} × ${formatNumber(itemInfo.width || layoutItem.width)} cm`;
                            context.font = '700 10px sans-serif';
                            const labelWidth = Math.min(width - 10, context.measureText(label).width + 14);
                            const labelHeight = 19;
                            const labelX = x + (width - labelWidth) / 2;
                            const labelY = boxY + (height - labelHeight) / 2;
                            drawRoundedRect(labelX, labelY, labelWidth, labelHeight, 6);
                            context.fillStyle = 'rgba(15, 23, 42, 0.7)';
                            context.fill();
                            context.fillStyle = '#ffffff';
                            context.textAlign = 'center';
                            context.textBaseline = 'middle';
                            context.fillText(label, x + width / 2, labelY + labelHeight / 2, Math.max(20,
                                width - 12));
                        }
                    }
                });

                context.strokeStyle = borderColor;
                context.lineWidth = 1.2;
                context.strokeRect(plotLeft, plotTop, plotWidth, plotHeight);
                context.fillStyle = textColor;
                context.font = '700 8px sans-serif';
                context.textAlign = 'left';
                context.textBaseline = 'alphabetic';
                context.fillText('SUSUNAN PRODUK', plotLeft, cssHeight - 2);
            }

            function renderLfLayoutPreviewRow() {
                if (!activeLfLayoutData) return;

                const rows = activeLfLayoutData.layout_preview || [];
                const row = rows[activeLfLayoutRow];
                if (!row) return;

                drawLfLayoutRow(layoutPreviewLarge, row, activeLfLayoutData);
                if (layoutPreviewRowLabel) {
                    layoutPreviewRowLabel.textContent = `Baris ${activeLfLayoutRow + 1} dari ${rows.length}`;
                }
                if (layoutPreviewPrevious) layoutPreviewPrevious.disabled = activeLfLayoutRow <= 0;
                if (layoutPreviewNext) layoutPreviewNext.disabled = activeLfLayoutRow >= rows.length - 1;
            }

            function renderLfLayoutPreviewVertical() {
                if (!activeLfLayoutData || !layoutPreviewVertical) return;

                layoutPreviewVertical.innerHTML = '';
                (activeLfLayoutData.layout_preview || []).forEach(function(row, index) {
                    const section = document.createElement('section');
                    section.className = 'lf-layout-preview-stage';
                    section.style.marginBottom = '12px';
                    const title = document.createElement('strong');
                    title.style.cssText =
                        'display:block;margin-bottom:8px;font-size:12px;color:var(--t-base);';
                    title.textContent = `Baris ${index + 1} · ${formatNumber(row.length)} cm`;
                    const canvas = document.createElement('canvas');
                    canvas.width = 1000;
                    canvas.height = 180;
                    canvas.setAttribute('aria-label', `Layout roll baris ${index + 1}`);
                    section.append(title, canvas);
                    layoutPreviewVertical.appendChild(section);
                    drawLfLayoutRow(canvas, row, activeLfLayoutData);
                });
            }

            function setLfLayoutPreviewMode(mode) {
                lfLayoutPreviewMode = mode === 'vertical' ? 'vertical' : 'slider';
                if (layoutPreviewSlider) layoutPreviewSlider.style.display = lfLayoutPreviewMode === 'slider' ?
                    'block' : 'none';
                if (layoutPreviewVertical) layoutPreviewVertical.style.display = lfLayoutPreviewMode ===
                    'vertical' ? 'block' : 'none';
                layoutPreviewModeButtons.forEach(function(button) {
                    const isActive = button.dataset.lfPreviewMode === lfLayoutPreviewMode;
                    button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                    button.style.borderColor = isActive ? 'var(--primary)' : 'var(--border)';
                    button.style.color = isActive ? 'var(--primary)' : 'var(--t-base)';
                });
                if (lfLayoutPreviewMode === 'vertical') {
                    renderLfLayoutPreviewVertical();
                } else {
                    renderLfLayoutPreviewRow();
                }
            }

            function updateLfLayoutPreview(resultData) {
                activeLfLayoutData = resultData;
                activeLfLayoutRow = 0;
                const rows = Array.isArray(resultData.layout_preview) ? resultData.layout_preview : [];
                const hasPreview = rows.length > 0;

                if (layoutPreviewTrigger) layoutPreviewTrigger.disabled = !hasPreview;
                const triggerLabel = document.getElementById('lfLayoutPreviewTriggerLabel');
                if (triggerLabel) {
                    triggerLabel.textContent = hasPreview ?
                        'Klik untuk melihat posisi produk pada setiap baris roll.' :
                        'Preview layout tidak tersedia untuk konfigurasi ini';
                }

                const triggerRoll = document.getElementById('lfLayoutPreviewTriggerRoll');
                const triggerRows = document.getElementById('lfLayoutPreviewTriggerRows');
                const triggerLength = document.getElementById('lfLayoutPreviewTriggerLength');
                const modalRoll = document.getElementById('lfLayoutPreviewRollWidth');
                const modalRows = document.getElementById('lfLayoutPreviewRowCount');
                const modalLength = document.getElementById('lfLayoutPreviewProductionLength');
                const rollLabel = `${formatNumber(resultData.material_width)} cm`;
                const rowsLabel = `${formatNumber(resultData.total_rows, 0)} baris`;
                const productionLengthLabel = `${formatNumber(Number(resultData.production_length) / 100)} m`;

                if (triggerRoll) triggerRoll.textContent = rollLabel + ' roll';
                if (triggerRows) triggerRows.textContent = rowsLabel;
                if (triggerLength) triggerLength.textContent = productionLengthLabel + ' produksi';
                if (modalRoll) modalRoll.textContent = rollLabel;
                if (modalRows) modalRows.textContent = rowsLabel;
                if (modalLength) modalLength.textContent = productionLengthLabel;

                if (hasPreview && layoutPreviewThumbnail) {
                    drawLfLayoutRow(layoutPreviewThumbnail, rows[0], resultData);
                }

                if (layoutPreviewSummary) {
                    layoutPreviewSummary.textContent =
                        `${(resultData.size_items || []).length} varian ukuran · posisi disusun sesuai lebar bahan`;
                }
                if (layoutPreviewFootnote) {
                    layoutPreviewFootnote.textContent = resultData.layout_preview_truncated ?
                        'Preview dibatasi 100 baris pertama; perhitungan harga tetap menggunakan seluruh jumlah produk.' :
                        'Setiap kotak menunjukkan ukuran dan posisi produk pada lebar roll. Panjang tiap baris mengikuti produk terpanjang pada baris tersebut.';
                }

                if (layoutPreviewLegend) {
                    layoutPreviewLegend.innerHTML = '';
                    (resultData.size_items || []).forEach(function(item, index) {
                        const entry = document.createElement('span');
                        entry.style.cssText =
                            'display:inline-flex;align-items:center;gap:6px;padding:5px 8px;border:1px solid var(--border);border-radius:7px;font-size:11px;color:var(--t-base);';
                        const swatch = document.createElement('span');
                        swatch.style.cssText =
                            `width:10px;height:10px;border-radius:3px;background:${lfPreviewColors[index % lfPreviewColors.length]};`;
                        const label = document.createElement('span');
                        label.textContent =
                            `${formatNumber(item.length)} × ${formatNumber(item.width)} cm · ${formatNumber(item.qty, 0)} pcs`;
                        entry.append(swatch, label);
                        layoutPreviewLegend.appendChild(entry);
                    });
                }

                if (layoutPreviewModal && layoutPreviewModal.classList.contains('is-open')) {
                    setLfLayoutPreviewMode(lfLayoutPreviewMode);
                }
            }

            const layoutPreviewThemeObserver = new MutationObserver(function() {
                if (!activeLfLayoutData) return;

                const rows = activeLfLayoutData.layout_preview || [];
                if (rows[0] && layoutPreviewThumbnail) {
                    drawLfLayoutRow(layoutPreviewThumbnail, rows[0], activeLfLayoutData);
                }
                if (layoutPreviewModal && layoutPreviewModal.classList.contains('is-open')) {
                    setLfLayoutPreviewMode(lfLayoutPreviewMode);
                }
            });
            layoutPreviewThemeObserver.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-theme']
            });

            function openLfLayoutPreview() {
                if (!activeLfLayoutData || !layoutPreviewModal) return;
                activeLfLayoutRow = 0;
                layoutPreviewModal.classList.add('is-open');
                layoutPreviewModal.setAttribute('aria-hidden', 'false');
                setLfLayoutPreviewMode('slider');
            }

            function closeLfLayoutPreview() {
                if (!layoutPreviewModal) return;
                layoutPreviewModal.classList.remove('is-open');
                layoutPreviewModal.setAttribute('aria-hidden', 'true');
            }

            if (layoutPreviewTrigger) layoutPreviewTrigger.addEventListener('click', openLfLayoutPreview);
            if (layoutPreviewPrevious) layoutPreviewPrevious.addEventListener('click', function() {
                activeLfLayoutRow = Math.max(0, activeLfLayoutRow - 1);
                renderLfLayoutPreviewRow();
            });
            if (layoutPreviewNext) layoutPreviewNext.addEventListener('click', function() {
                activeLfLayoutRow = Math.min((activeLfLayoutData?.layout_preview || []).length - 1,
                    activeLfLayoutRow + 1);
                renderLfLayoutPreviewRow();
            });
            layoutPreviewModeButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    setLfLayoutPreviewMode(button.dataset.lfPreviewMode);
                });
            });
            layoutPreviewCloseButtons.forEach(function(button) {
                button.addEventListener('click', closeLfLayoutPreview);
            });
            if (layoutPreviewModal) {
                layoutPreviewModal.addEventListener('click', function(event) {
                    if (event.target === layoutPreviewModal) closeLfLayoutPreview();
                });
            }
            window.addEventListener('resize', function() {
                if (layoutPreviewModal && layoutPreviewModal.classList.contains('is-open')) {
                    setLfLayoutPreviewMode(lfLayoutPreviewMode);
                }
            });

            function buildLfQueueItem(resultData, assignQueueId = true) {
                const sizeItems = Array.isArray(resultData.size_items) ?
                    JSON.parse(JSON.stringify(resultData.size_items)) : [];
                const qty = Number(resultData.qty) || 1;
                const lineAmount = Number(resultData.subtotal) || 0;
                const sizeSummary = sizeItems.length > 0 ?
                    sizeItems.map(function(item) {
                        return `${formatNumber(item.length)} × ${formatNumber(item.width)} cm (${formatNumber(item.qty, 0)} pcs)`;
                    }).join(' + ') :
                    `${qty} pcs`;
                const finishing = resultData.lamination ?
                    `${resultData.lamination.name || 'Laminasi'} (${formatNumber(resultData.lamination.width)} cm)` :
                    'Tanpa Laminasi';
                const componentNames = Array.isArray(resultData.additional_components) ?
                    resultData.additional_components.map(function(component) {
                        return component.name || 'Komponen';
                    }) : [];

                return {
                    queueId: assignQueueId ? quotationQueueSeq++ : null,
                    locationId: String(locationSelect.val() || ''),
                    locationName: resultData.location_name || locationSelect.find('option:selected').text()
                        .trim() || '-',
                    priceType: String(priceTypeSelect.val() || 'general'),
                    categoryName: resultData.category_name || '-',
                    materialName: resultData.material_name || 'Large Format',
                    qty,
                    sizeItems,
                    sizeSummary,
                    billingArea: Number(resultData.billing_area) || 0,
                    materialWidth: Number(resultData.material_width) || 0,
                    lineAmount,
                    totalHpp: Number(resultData.total_hpp) || 0,
                    profit: Number(resultData.profit) || 0,
                    finishing,
                    additionalComponents: Array.isArray(resultData.additional_components) ?
                        JSON.parse(JSON.stringify(resultData.additional_components)) : [],
                    leadTimeDays: Number(resultData.estimation_time) || 1,
                    description: [
                        resultData.material_name || 'Large Format',
                        sizeSummary,
                        `${formatNumber(resultData.billing_area)} m2`,
                        `Lebar ${formatNumber(resultData.material_width)} cm`,
                        finishing,
                        ...componentNames
                    ].join('_'),
                    technicalDetails: {
                        size_items: sizeItems,
                        material_width: Number(resultData.material_width) || 0,
                        total_rows: Number(resultData.total_rows) || 0,
                        production_length: Number(resultData.production_length) || 0,
                        production_area: Number(resultData.production_area) || 0,
                        billing_area: Number(resultData.billing_area) || 0,
                        layout_preview: Array.isArray(resultData.layout_preview) ?
                            JSON.parse(JSON.stringify(resultData.layout_preview)) : [],
                        layout_preview_truncated: Boolean(resultData.layout_preview_truncated),
                        lamination: resultData.lamination || null,
                        additional_components: Array.isArray(resultData.additional_components) ?
                            JSON.parse(JSON.stringify(resultData.additional_components)) : []
                    }
                };
            }

            function renderLfQueue() {
                const hasItems = quotationQueue.length > 0;
                if (lfQueuePanel) lfQueuePanel.style.display = hasItems ? 'block' : 'none';
                if (lfQueueRetainedHint) lfQueueRetainedHint.style.display = hasItems ? 'block' : 'none';
                if (lfQueueCount) lfQueueCount.textContent = String(quotationQueue.length);
                if (lfQueueItems) lfQueueItems.innerHTML = '';
                const subtotal = quotationQueue.reduce(function(total, item) {
                    return total + (Number(item.lineAmount) || 0);
                }, 0);
                if (lfQueueSubtotal) lfQueueSubtotal.textContent = formatRupiah(subtotal);

                quotationQueue.forEach(function(item) {
                    const row = document.createElement('div');
                    row.className = 'lf-queue-item';
                    const details = document.createElement('div');
                    details.style.cssText = 'min-width:0;flex:1;';
                    const title = document.createElement('strong');
                    title.style.cssText = 'display:block;font-size:12px;color:var(--t-base);';
                    title.textContent = item.materialName;
                    const summary = document.createElement('small');
                    summary.style.cssText =
                        'display:block;margin-top:3px;color:var(--t-muted);line-height:1.45;';
                    summary.textContent = `${item.sizeSummary} · ${formatNumber(item.billingArea)} m²`;
                    const amount = document.createElement('strong');
                    amount.style.cssText =
                        'display:block;margin-top:4px;color:var(--primary);font-size:11.5px;';
                    amount.textContent = formatRupiah(item.lineAmount);
                    details.append(title, summary, amount);

                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.className = 'btn btn--ghost';
                    remove.setAttribute('aria-label', `Hapus ${item.materialName} dari estimasi`);
                    remove.style.cssText = 'padding:4px 7px;color:#dc2626;';
                    remove.innerHTML = '<i class="bi bi-trash3"></i>';
                    remove.addEventListener('click', function() {
                        quotationQueue = quotationQueue.filter(function(queuedItem) {
                            return queuedItem.queueId !== item.queueId;
                        });
                        if (currentQueuedId === item.queueId) {
                            currentQueuedId = null;
                            currentQueuedSignature = null;
                        }
                        renderLfQueue();
                    });

                    row.append(details, remove);
                    lfQueueItems.appendChild(row);
                });

                syncLfGlobalPricingControls();
                renderLfGlobalQuoteTotals();
            }

            function syncLfGlobalPricingControls() {
                if (!lfGlobalPricingControls) return;
                lfGlobalPricingControls.style.display = lfPricingControlsAvailable || quotationQueue.length > 0 ?
                    'block' :
                    'none';
            }

            function addCurrentLfItemToQueue() {
                if (isCalculating || !lastCalculatedData) {
                    showNotificationToast('Kalkulasi Belum Siap',
                        'Tunggu sampai hasil kalkulasi item ini tersedia sebelum menambahkannya.', 'warning');
                    return;
                }

                const newItem = buildLfQueueItem(lastCalculatedData);
                if (quotationQueue.length > 0) {
                    const firstItem = quotationQueue[0];
                    if (newItem.locationId !== firstItem.locationId || newItem.priceType !== firstItem.priceType) {
                        showNotificationToast(
                            'Lokasi / Profil Harga Berbeda',
                            `Item dalam satu quotation harus memakai lokasi (${firstItem.locationName}) dan profil harga yang sama.`,
                            'warning'
                        );
                        return;
                    }
                }

                quotationQueue.push(newItem);
                currentQueuedId = newItem.queueId;
                currentQueuedSignature = lastCalculatedSignature || getLfProductSignature();
                if (btnAddLfItem) btnAddLfItem.disabled = true;
                renderLfQueue();
                showNotificationToast(
                    'Produk Ditambahkan',
                    `${newItem.materialName} (${newItem.qty} pcs) masuk ke daftar estimasi.`,
                    'success'
                );
            }

            function getLfQuotationItems() {
                const items = quotationQueue.slice();
                if (lastCalculatedData && currentQueuedId === null) {
                    items.push(buildLfQueueItem(lastCalculatedData, false));
                }
                return items;
            }

            function hasCompatibleLfQuotationItems(items) {
                if (items.length < 2) return true;
                const firstItem = items[0];
                return items.every(function(item) {
                    return item.locationId === firstItem.locationId && item.priceType === firstItem
                        .priceType;
                });
            }

            function getLfQuotationTotals(items) {
                const subtotal = items.reduce(function(total, item) {
                    return total + (Number(item.lineAmount) || 0);
                }, 0);
                const discountType = document.querySelector('input[name="discount_type"]:checked')?.value || 'none';
                const rawDiscount = String(discountValueInput?.value || '');
                const discountValue = discountType === 'nominal' ?
                    (Number(rawDiscount.replace(/\./g, '').replace(/[^\d]/g, '')) || 0) :
                    (Number(rawDiscount) || 0);
                const discountAmount = discountType === 'percentage' ?
                    Math.min(subtotal, subtotal * (Math.min(discountValue, 100) / 100)) :
                    discountType === 'nominal' ?
                    Math.min(subtotal, discountValue) :
                    0;
                const roundedDiscount = Math.round(discountAmount * 100) / 100;
                const dpp = Math.max(0, subtotal - roundedDiscount);
                const taxEnabled = $('#tax_enabled_check').is(':checked');
                const taxAmount = taxEnabled ? Math.round(dpp * 0.11 * 100) / 100 : 0;

                return {
                    subtotal,
                    discountType,
                    discountValue,
                    discountAmount: roundedDiscount,
                    dpp,
                    taxEnabled,
                    taxAmount,
                    grandTotal: dpp + taxAmount
                };
            }

            function renderLfGlobalQuoteTotals() {
                const summary = document.getElementById('lfGlobalQuoteTotals');
                if (!summary) return;

                const items = getLfQuotationItems();
                summary.style.display = items.length > 0 ? 'flex' : 'none';
                if (items.length === 0) return;

                const totals = getLfQuotationTotals(items);
                const setText = function(id, value) {
                    const element = document.getElementById(id);
                    if (element) element.textContent = value;
                };
                const setRowDisplay = function(id, isVisible) {
                    const element = document.getElementById(id);
                    if (element) element.style.display = isVisible ? 'flex' : 'none';
                };

                setText('lfGlobalQuoteSubtotal', formatRupiah(totals.subtotal));
                setText('lfGlobalQuoteDiscount', '- ' + formatRupiah(totals.discountAmount));
                setText('lfGlobalQuoteDpp', formatRupiah(totals.dpp));
                setText('lfGlobalQuoteTax', '+ ' + formatRupiah(totals.taxAmount));
                setText('lfGlobalQuoteGrandTotal', formatRupiah(totals.grandTotal));
                setRowDisplay('lfGlobalQuoteDiscountRow', totals.discountAmount > 0);
                setRowDisplay('lfGlobalQuoteDppRow', totals.taxEnabled);
                setRowDisplay('lfGlobalQuoteTaxRow', totals.taxEnabled);
            }

            function renderLfTechnicalQuotationSummary() {
                const items = getLfQuotationItems();
                const tableBody = document.getElementById('techQuoteItemsBody');
                const summary = document.getElementById('techQuoteGlobalTotals');
                const count = document.getElementById('techQuoteItemCount');
                if (!tableBody || !summary) return;

                tableBody.innerHTML = '';
                if (count) count.textContent = String(items.length);

                items.forEach(function(item, index) {
                    const row = document.createElement('tr');
                    const itemCell = document.createElement('td');
                    itemCell.style.padding = '10px';
                    const title = document.createElement('strong');
                    title.textContent = `${index + 1}. ${item.materialName || 'Large Format'}`;
                    const category = document.createElement('small');
                    category.style.cssText = 'display:block;margin-top:3px;color:var(--t-muted);';
                    category.textContent = item.categoryName || '-';
                    itemCell.append(title, category);

                    const specificationCell = document.createElement('td');
                    specificationCell.style.cssText = 'padding:10px;min-width:180px;';
                    const sizeSummary = document.createElement('div');
                    sizeSummary.textContent = item.sizeSummary || `${formatNumber(item.qty, 0)} pcs`;
                    const finishing = document.createElement('small');
                    finishing.style.cssText = 'display:block;margin-top:3px;color:var(--t-muted);';
                    finishing.textContent = `Finishing: ${item.finishing || 'Tanpa Laminasi'}`;
                    const components = Array.isArray(item.additionalComponents) ?
                        item.additionalComponents.map(function(component) {
                            return component.name || 'Komponen';
                        }) : [];
                    if (components.length > 0) {
                        const componentNames = document.createElement('small');
                        componentNames.style.cssText = 'display:block;margin-top:3px;color:var(--t-muted);';
                        componentNames.textContent = `Tambahan: ${components.join(', ')}`;
                        specificationCell.append(sizeSummary, finishing, componentNames);
                    } else {
                        specificationCell.append(sizeSummary, finishing);
                    }

                    const areaCell = document.createElement('td');
                    areaCell.style.cssText = 'padding:10px;text-align:right;white-space:nowrap;';
                    areaCell.textContent = `${formatNumber(item.billingArea)} m²`;
                    const hppCell = document.createElement('td');
                    hppCell.style.cssText = 'padding:10px;text-align:right;white-space:nowrap;';
                    hppCell.textContent = formatRupiah(item.totalHpp);
                    const subtotalCell = document.createElement('td');
                    subtotalCell.style.cssText =
                        'padding:10px;text-align:right;font-weight:700;white-space:nowrap;';
                    subtotalCell.textContent = formatRupiah(item.lineAmount);
                    row.append(itemCell, specificationCell, areaCell, hppCell, subtotalCell);
                    tableBody.appendChild(row);
                });

                const totals = getLfQuotationTotals(items);
                const setText = function(id, value) {
                    const element = document.getElementById(id);
                    if (element) element.textContent = value;
                };
                const setRowDisplay = function(id, isVisible) {
                    const element = document.getElementById(id);
                    if (element) element.style.display = isVisible ? 'flex' : 'none';
                };

                summary.style.display = items.length > 0 ? 'flex' : 'none';
                setText('techQuoteSubtotal', formatRupiah(totals.subtotal));
                setText('techQuoteDiscount', '- ' + formatRupiah(totals.discountAmount));
                setText('techQuoteDpp', formatRupiah(totals.dpp));
                setText('techQuoteTax', '+ ' + formatRupiah(totals.taxAmount));
                setText('techQuoteGrandTotal', formatRupiah(totals.grandTotal));
                setRowDisplay('techQuoteDiscountRow', totals.discountAmount > 0);
                setRowDisplay('techQuoteDppRow', totals.taxEnabled);
                setRowDisplay('techQuoteTaxRow', totals.taxEnabled);
            }

            function renderLfQuotationPreview() {
                const items = getLfQuotationItems();
                if (items.length === 0) return;

                const totals = getLfQuotationTotals(items);
                const totalQty = items.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
                const totalArea = items.reduce((sum, item) => sum + (Number(item.billingArea) || 0), 0);
                const categoryNames = [...new Set(items.map(item => item.categoryName).filter(Boolean))];
                const materialNames = [...new Set(items.map(item => item.materialName).filter(Boolean))];
                const finishingNames = [...new Set(items.map(item => item.finishing).filter(Boolean))];
                const leadTimeDays = Math.max(...items.map(item => Number(item.leadTimeDays) || 1));

                const setText = function(id, value) {
                    const element = document.getElementById(id);
                    if (element) element.textContent = value;
                };
                setText('modalQuoteLeadTime', `${leadTimeDays} Hari Kerja`);
                setText('modalQuoteCategoryName', categoryNames.length === 1 ? categoryNames[0] :
                    'Beberapa kategori');
                setText('modalQuoteMaterialName', materialNames.length === 1 ? materialNames[0] :
                    `${materialNames.length} material`);
                setText('modalQuoteSizeQty', `${items.length} produk · ${formatNumber(totalQty, 0)} pcs`);
                setText('modalQuoteBillingArea', `${formatNumber(totalArea)} m²`);
                setText('modalQuoteFinishing', finishingNames.length === 1 ? finishingNames[0] : 'Beragam');

                const tableBody = document.getElementById('modalQuoteTableBody');
                if (tableBody) {
                    tableBody.innerHTML = '';
                    items.forEach(function(item) {
                        const row = document.createElement('tr');
                        const descriptionCell = document.createElement('td');
                        descriptionCell.style.padding = '10px';
                        const title = document.createElement('strong');
                        title.style.color = 'var(--t-base)';
                        title.textContent = `Cetak Large Format (${item.materialName})`;
                        const description = document.createElement('div');
                        description.style.cssText =
                            'font-size:11.5px;color:var(--t-muted);margin-top:3px;white-space:normal;';
                        description.textContent = item.description.replace(/_/g, ' · ');
                        descriptionCell.append(title, description);

                        const qtyCell = document.createElement('td');
                        qtyCell.style.cssText = 'padding:10px;text-align:center;';
                        qtyCell.textContent =
                            `${formatNumber(item.qty, 0)} pcs · ${formatNumber(item.billingArea)} m²`;
                        const unitCell = document.createElement('td');
                        unitCell.style.cssText = 'padding:10px;text-align:right;';
                        unitCell.textContent = formatRupiah(item.qty > 0 ? item.lineAmount / item.qty : item
                            .lineAmount);
                        const amountCell = document.createElement('td');
                        amountCell.style.cssText = 'padding:10px;text-align:right;font-weight:700;';
                        amountCell.textContent = formatRupiah(item.lineAmount);
                        row.append(descriptionCell, qtyCell, unitCell, amountCell);
                        tableBody.appendChild(row);
                    });
                }

                const subtotalRow = document.getElementById('modalQuoteSubtotalRow');
                const discountRow = document.getElementById('modalQuoteDiscountRow');
                const taxRow = document.getElementById('modalQuoteTaxRow');
                if (subtotalRow) subtotalRow.style.display = totals.discountAmount > 0 ? 'table-row' : 'none';
                if (discountRow) discountRow.style.display = totals.discountAmount > 0 ? 'table-row' : 'none';
                if (taxRow) taxRow.style.display = totals.taxEnabled ? 'table-row' : 'none';
                setText('modalQuoteSubtotalAmount', formatRupiah(totals.subtotal));
                setText('modalQuoteDiscountLabel', totals.discountType === 'percentage' ?
                    `${formatNumber(totals.discountValue)}%` :
                    'Nominal');
                setText('modalQuoteDiscountAmount', '- ' + formatRupiah(totals.discountAmount));
                setText('modalQuoteTaxAmount', '+ ' + formatRupiah(totals.taxAmount));
                setText('modalQuoteGrandTotal', formatRupiah(totals.grandTotal));
            }

            if (btnAddLfItem) {
                btnAddLfItem.addEventListener('click', addCurrentLfItemToQueue);
            }
            if (btnClearLfQueue) {
                btnClearLfQueue.addEventListener('click', function() {
                    quotationQueue = [];
                    currentQueuedId = null;
                    currentQueuedSignature = null;
                    renderLfQueue();
                });
            }

            function updateQuotationCustomerInfo() {
                const custName = (document.getElementById('customer_name')?.value || '').trim() || 'Pelanggan Umum';
                const custPhone = (document.getElementById('customer_phone')?.value || '').trim() || '-';
                const locOption = locationSelect.find('option:selected');
                const locName = locOption.text().trim() || '-';
                const custNotes = (document.getElementById('customer_notes')?.value || '').trim();

                const elName = document.getElementById('modalQuoteCustomerName');
                const elPhone = document.getElementById('modalQuoteCustomerPhone');
                const elLoc = document.getElementById('modalQuoteCustomerLocation');
                const elNotesWrap = document.getElementById('modalQuoteNotesWrap');
                const elNotes = document.getElementById('modalQuoteCustomerNotes');

                if (elName) elName.textContent = custName;
                if (elPhone) elPhone.textContent = custPhone;
                if (elLoc) elLoc.textContent = locName;

                // Update Tanggal Penawaran & Berlaku s/d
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

                if (elNotesWrap && elNotes) {
                    if (custNotes) {
                        elNotesWrap.style.display = 'block';
                        elNotes.textContent = custNotes;
                    } else {
                        elNotesWrap.style.display = 'none';
                    }
                }
            }

            function openQuotationModal() {
                const items = getLfQuotationItems();
                if (!hasCompatibleLfQuotationItems(items)) {
                    showNotificationToast(
                        'Lokasi / Profil Harga Berbeda',
                        'Semua item dalam satu quotation harus memakai lokasi dan profil harga yang sama.',
                        'warning'
                    );
                    return;
                }
                updateQuotationCustomerInfo();
                renderLfQuotationPreview();
                if (modalQuotation) modalQuotation.classList.add('is-open');
            }

            function closeQuotationModal() {
                if (modalQuotation) modalQuotation.classList.remove('is-open');
            }

            function openTechnicalModal() {
                renderLfTechnicalQuotationSummary();
                if (modalTechnical) modalTechnical.classList.add('is-open');
            }

            function closeTechnicalModal() {
                if (modalTechnical) modalTechnical.classList.remove('is-open');
            }

            if (btnOpenQuotationModal) btnOpenQuotationModal.addEventListener('click', openQuotationModal);
            if (btnCloseQuotationModal) btnCloseQuotationModal.addEventListener('click', closeQuotationModal);
            if (btnCancelQuotationModal) btnCancelQuotationModal.addEventListener('click', closeQuotationModal);

            if (btnOpenTechnicalModal) btnOpenTechnicalModal.addEventListener('click', openTechnicalModal);
            if (btnCloseTechModal) btnCloseTechModal.addEventListener('click', closeTechnicalModal);
            if (btnCancelTechModal) btnCancelTechModal.addEventListener('click', closeTechnicalModal);

            if (btnPrintQuotationModal) {
                btnPrintQuotationModal.addEventListener('click', function() {
                    window.print();
                });
            }

            // Toast Notification & Salin Penawaran WhatsApp (Large Format)
            function showWaToastLF(title, desc) {
                let container = document.getElementById('waToastContainerLF');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'waToastContainerLF';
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

            function fallbackCopyTextLF(text, cb) {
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

            function copyFormattedWhatsAppLF(e) {
                const items = getLfQuotationItems();
                if (items.length === 0) return;
                const btn = e ? e.currentTarget : null;
                const totals = getLfQuotationTotals(items);

                const custName = (document.getElementById('customer_name')?.value || '').trim() ||
                    $('#customer_id option:selected').data('name') || 'Pelanggan';
                const notes = (document.getElementById('customer_notes')?.value || '').trim();
                const totalQty = items.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
                const leadTime = Math.max(...items.map(item => Number(item.leadTimeDays) || 1));
                const itemLines = items.map(function(item, index) {
                    const componentNames = item.additionalComponents.map(function(component) {
                        return `${component.name || 'Komponen'} (${component.qty || 1}x)`;
                    });
                    return [
                        `*${index + 1}. ${item.materialName} (${item.categoryName})*`,
                        `   Ukuran & Qty: ${item.sizeSummary}`,
                        `   Luas tagihan: ${formatNumber(item.billingArea)} m² · Finishing: ${item.finishing}`,
                        componentNames.length > 0 ?
                        `   Komponen tambahan: ${componentNames.join(', ')}` : '',
                        `   Subtotal: ${formatRupiah(item.lineAmount)}`
                    ].filter(Boolean).join('\n');
                }).join('\n\n');
                const discountLine = totals.discountAmount > 0 ?
                    `*Diskon:* -${formatRupiah(totals.discountAmount)} (Subtotal: ${formatRupiah(totals.subtotal)})` :
                    '';
                const taxLine = totals.taxEnabled ? `*PPN 11%:* +${formatRupiah(totals.taxAmount)}` : '';

                const textLines = [
                    `*SURAT PENAWARAN HARGA (SPH) - CIPTA GRAFIKA*`,
                    `Kepada Yth: *${custName}*`,
                    `Tanggal: ${new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}`,
                    `---------------------------------------------`,
                    `*Produk:* Cetak Large Format (${items.length} item · ${formatNumber(totalQty, 0)} pcs)`,
                    itemLines,
                    discountLine,
                    taxLine,
                    `*Total Estimasi:* *${formatRupiah(totals.grandTotal)}*`,
                    `*Estimasi Pengerjaan:* ${leadTime} Hari Kerja`,
                    notes ? `*Catatan Khusus:* ${notes}` : '',
                    `---------------------------------------------`,
                    `_Harga resmi terstandar dan berlaku selama penawaran masih aktif._`,
                    `Terima kasih telah mempercayakan kebutuhan percetakan & merchandise kepada Cipta Grafika!`
                ].filter(Boolean).join('\n');

                const onSuccess = () => {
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
                    showWaToastLF(
                        'Format Penawaran Disalin!',
                        'Format teks penawaran harga Large Format telah disalin ke clipboard dan siap dikirim ke WhatsApp.'
                    );
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(textLines).then(onSuccess).catch(() => {
                        fallbackCopyTextLF(textLines, onSuccess);
                    });
                } else {
                    fallbackCopyTextLF(textLines, onSuccess);
                }
            }

            document.getElementById('btnCopyWaLF')?.addEventListener('click', copyFormattedWhatsAppLF);
            document.getElementById('btnModalCopyWaLF')?.addEventListener('click', copyFormattedWhatsAppLF);

            if (modalQuotation) {
                modalQuotation.addEventListener('click', function(e) {
                    if (e.target === modalQuotation) closeQuotationModal();
                });
            }
            if (modalTechnical) {
                modalTechnical.addEventListener('click', function(e) {
                    if (e.target === modalTechnical) closeTechnicalModal();
                });
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeQuotationModal();
                    closeTechnicalModal();
                    closeLfLayoutPreview();
                }
            });

            /* =====================================================
               11. REAL-TIME AUTO CALCULATION (DEBOUNCED 350ms)
            ===================================================== */
            let calcDebounceTimer = null;
            let isCalculating = false;
            let calculationRevision = 0;

            async function executeRealtimeCalculation() {
                const requestRevision = calculationRevision;
                const locId = locationSelect.val();
                const catId = categorySelect.val();
                const matId = materialSelect.val();
                const isDisplay = isDisplayCategory();
                const isOutsourcing = isOutsourcingLocation();
                const vendorId = vendorSelect.val();

                // Validasi data minimal sebelum kalkulasi
                let isReady = true;
                if (!locId || !catId || !matId) isReady = false;
                if (isOutsourcing && !vendorId) isReady = false;

                const q = parseInt(qtyInput.value) || 0;
                if (q <= 0) isReady = false;

                if (!isDisplay) {
                    const sizePayload = readLfSizeItems();
                    if (!sizePayload.valid || sizePayload.items.length === 0) isReady = false;

                    const matSizeVal = materialSizeSelect.val();
                    if (!matSizeVal) isReady = false;
                    if (matSizeVal === '__custom__') {
                        const customW = parseFloat(materialCustomWidthInput.val()) || 0;
                        if (customW <= 0) isReady = false;
                        if (isOutsourcing && !materialPriceReferenceSelect.val()) isReady = false;
                    }
                }

                // Cek kesiapan laminasi jika dipilih
                const lamVal = laminationSelect.val();
                if (lamVal && lamVal !== 'none') {
                    const lamSizeVal = laminationSizeSelect.val();
                    if (!lamSizeVal) {
                        isReady = false;
                    } else if (lamSizeVal === '__custom__') {
                        const customLamW = parseFloat(laminationCustomWidthInput.val()) || 0;
                        if (customLamW <= 0) isReady = false;
                    }
                }

                if (!isReady) {
                    if (liveEmptyState) liveEmptyState.style.display = 'block';
                    if (liveResultContainer) liveResultContainer.style.display = 'none';
                    if (liveItemPriceSummary) liveItemPriceSummary.style.display = 'none';
                    if (liveErrorState) liveErrorState.style.display = 'none';
                    return;
                }

                if (isCalculating) return;
                isCalculating = true;

                if (liveCalcSpinner) liveCalcSpinner.style.display = 'inline-block';

                try {
                    const formData = new FormData(form);

                    if (!isDisplay) {
                        const sizeItems = readLfSizeItems().items;
                        formData.delete('size_items');
                        sizeItems.forEach(function(item, index) {
                            formData.set(`size_items[${index}][length]`, String(item.length));
                            formData.set(`size_items[${index}][width]`, String(item.width));
                            formData.set(`size_items[${index}][qty]`, String(item.qty));
                        });
                    }

                    // Custom Material Width Handling
                    if (materialSizeSelect.val() === '__custom__') {
                        const customWidth = materialCustomWidthInput.val();
                        const referenceSizeId = isOutsourcing ?
                            materialPriceReferenceSelect.val() :
                            materialPriceSizeInput.val();

                        formData.delete('material_size_id');
                        formData.set('material_price_size_id', referenceSizeId || '');
                        formData.set('material_custom_width', customWidth || '');
                    }

                    // Custom Lamination Width Handling
                    if (laminationSizeSelect.val() === '__custom__') {
                        const customWidth = laminationCustomWidthInput.val();
                        const referenceSizeId = laminationPriceSizeInput.val();

                        formData.delete('lamination_size_id');
                        formData.set('lamination_price_size_id', referenceSizeId || '');
                        formData.set('lamination_custom_width', customWidth || '');
                    }

                    // Lamination "none"
                    if (formData.get('lamination_id') === 'none') {
                        formData.set('lamination_id', '');
                        formData.set('lamination_size_id', '');
                    }

                    // Clean Nominal Discount
                    if (formData.get('discount_type') === 'nominal') {
                        const rawDisc = String(formData.get('discount_value') || '').replace(/\./g, '');
                        formData.set('discount_value', rawDisc);
                    }

                    // Clean and filter additional components
                    const additionalComponents = additionalComponentsContainer.querySelectorAll(
                        '.additional-component-item');
                    additionalComponents.forEach(function(comp) {
                        const typeInput = comp.querySelector('.additional-component-type');
                        const nameInput = comp.querySelector('.additional-component-name');
                        const qtyVal = comp.querySelector('.additional-component-qty');
                        const priceTypeVal = comp.querySelector('.additional-component-price-type');
                        const unitPriceInput = comp.querySelector('.additional-component-unit-price');
                        const hppInput = comp.querySelector('.additional-component-hpp');
                        const marginInput = comp.querySelector('.additional-component-margin');

                        const type = String(typeInput?.value || '').trim();
                        const name = String(nameInput?.value || '').trim();
                        const qty = String(qtyVal?.value || '').trim();
                        const priceType = String(priceTypeVal?.value || '').trim();
                        const unitPrice = String(unitPriceInput?.value || '').trim();
                        const hpp = String(hppInput?.value || '').trim();
                        const margin = String(marginInput?.value || '').trim();

                        const isEmpty = !type && !name && qty === '1' && priceType === 'unit_price' && !
                            unitPrice && !hpp && !margin;
                        if (isEmpty) {
                            const fields = comp.querySelectorAll('[name^="additional_components["]');
                            fields.forEach(f => formData.delete(f.name));
                        }
                    });

                    // Remove dots from additional component numeric inputs
                    const addInputs = additionalComponentsContainer.querySelectorAll(
                        '.additional-component-unit-price, .additional-component-hpp');
                    addInputs.forEach(function(inp) {
                        const raw = String(inp.value || '').replace(/\./g, '');
                        formData.set(inp.name, raw);
                    });

                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    const res = await response.json();
                    if (requestRevision !== calculationRevision) return;

                    if (!response.ok || !res.success) {
                        if (layoutPreviewTrigger) layoutPreviewTrigger.disabled = true;
                        const errorMsg = res.message || (res.errors ? Object.values(res.errors).flat().join(
                            ', ') : 'Terjadi kendala kalkulasi.');
                        console.warn('Realtime calculation warning:', errorMsg);

                        syncLfGlobalPricingControls();
                        if (liveEmptyState) liveEmptyState.style.display = 'none';
                        if (liveResultContainer) liveResultContainer.style.display = 'none';
                        if (liveItemPriceSummary) liveItemPriceSummary.style.display = 'none';
                        if (liveErrorState) {
                            liveErrorState.style.display = 'block';
                            if (liveErrorMessage) liveErrorMessage.textContent = errorMsg;

                            // Cek opsi swap jika masalah lebar material
                            const currentL = parseFloat(lengthInput.value) || 0;
                            const currentW = parseFloat(widthInput.value) || 0;
                            const selectedMatOpt = materialSizeSelect.find(':selected');
                            const matWidth = materialSizeSelect.val() === '__custom__' ?
                                (parseFloat(materialCustomWidthInput.val()) || 0) :
                                (parseFloat(selectedMatOpt.data('width')) || 0);

                            if (matWidth > 0 && currentW > matWidth && currentL <= matWidth && currentL > 0) {
                                if (btnSwapDimensionsError) btnSwapDimensionsError.style.display =
                                    'inline-flex';
                                if (swapLengthPreview) swapLengthPreview.textContent = currentW;
                                if (swapWidthPreview) swapWidthPreview.textContent = currentL;
                                if (swapTipText) {
                                    swapTipText.textContent =
                                        `Produk muat jika orientasi diputar: Panjang ${currentW} cm × Lebar ${currentL} cm (muat pada roll ${matWidth} cm).`;
                                    swapTipText.style.display = 'block';
                                }
                            } else {
                                if (btnSwapDimensionsError) btnSwapDimensionsError.style.display = 'none';
                                if (swapTipText) swapTipText.style.display = 'none';
                            }

                            // Cek bantuan jika error laminasi kategori outdoor
                            const isOutdoor = categorySelect.find(':selected').text().toLowerCase().includes(
                                'outdoor');
                            if (errorMsg.toLowerCase().includes('laminasi') && (errorMsg.includes(
                                    'belum tersedia') || isOutdoor)) {
                                if (btnDisableLaminationError) btnDisableLaminationError.style.display =
                                    'inline-flex';
                            } else {
                                if (btnDisableLaminationError) btnDisableLaminationError.style.display = 'none';
                            }
                        }
                        return;
                    }

                    const resultData = res.data;
                    lastCalculatedData = resultData;
                    lfPricingControlsAvailable = true;
                    syncLfGlobalPricingControls();
                    renderLfGlobalQuoteTotals();
                    lastCalculatedSignature = getLfProductSignature();
                    if (lastCalculatedSignature !== currentQueuedSignature) {
                        currentQueuedId = null;
                        currentQueuedSignature = null;
                    } else if (currentQueuedId !== null) {
                        const queuedItem = quotationQueue.find(function(item) {
                            return item.queueId === currentQueuedId;
                        });
                        if (queuedItem) {
                            queuedItem.leadTimeDays = Number(resultData.estimation_time) || 1;
                        }
                    }
                    if (btnAddLfItem) btnAddLfItem.disabled = currentQueuedId !== null;
                    updateLfLayoutPreview(resultData);

                    // =========================================================
                    // 1. POPULATE LIVE SUMMARY PANEL (STICKY CARD KANAN)
                    // =========================================================
                    if (liveErrorState) liveErrorState.style.display = 'none';
                    if (liveEmptyState) liveEmptyState.style.display = 'none';
                    if (liveResultContainer) liveResultContainer.style.display = 'block';
                    if (liveItemPriceSummary) liveItemPriceSummary.style.display = 'block';

                    // Total Harga Jual
                    const elTotalSelling = document.getElementById('liveTotalSellingPrice');
                    if (elTotalSelling) elTotalSelling.textContent = formatRupiah(resultData.subtotal);

                    // Harga Satuan / Pcs
                    const elPerPcs = document.getElementById('liveSellingPricePerPcs');
                    const pcsPrice = Number(resultData.qty) > 0 ? (Number(resultData.subtotal) / Number(
                        resultData.qty)) : 0;
                    if (elPerPcs) elPerPcs.textContent = formatRupiah(pcsPrice);

                    if (typeof calculateTaxAndTotal === 'function') {
                        calculateTaxAndTotal();
                    }

                    // Luas Tagihan Sub
                    const elBillingSub = document.getElementById('liveBillingAreaSub');
                    if (elBillingSub) elBillingSub.textContent = `${formatNumber(resultData.billing_area)} m²`;

                    // Badges
                    const elSizeBadge = document.getElementById('liveSizeBadge');
                    if (elSizeBadge) {
                        elSizeBadge.textContent = isDisplay ?
                            `Display (${resultData.qty} pcs)` :
                            `${formatNumber(resultData.length)} × ${formatNumber(resultData.width)} cm (${resultData.qty} pcs)`;
                    }

                    const elMinChargeBadge = document.getElementById('liveMinChargeBadge');
                    if (elMinChargeBadge) {
                        elMinChargeBadge.style.display = (Number(resultData.minimum_charge) > Number(resultData
                                .production_area)) ?
                            'inline-flex' : 'none';
                    }

                    // Breakdown Rows
                    // 1. Material LF
                    const elMatDetail = document.getElementById('liveMaterialDetail');
                    if (elMatDetail) {
                        elMatDetail.textContent = isDisplay ?
                            `${resultData.material_name || '-'} (${resultData.qty} pcs)` :
                            `${resultData.material_name || '-'} · ${formatNumber(resultData.billing_area)} m² @ ${formatRupiah(resultData.material_price)}/m²`;
                    }
                    const elMatCost = document.getElementById('liveMaterialCost');
                    if (elMatCost) elMatCost.textContent = formatRupiah(resultData.material_subtotal);

                    // 2. Laminasi
                    const elLamRow = document.getElementById('liveLaminationRow');
                    if (elLamRow) {
                        if (resultData.lamination && Number(resultData.lamination.subtotal) > 0) {
                            elLamRow.style.display = 'flex';
                            document.getElementById('liveLaminationDetail').textContent =
                                `${resultData.lamination.name || 'Laminasi'} (${formatNumber(resultData.lamination.billing_length)} m)`;
                            document.getElementById('liveLaminationCost').textContent = formatRupiah(resultData
                                .lamination.subtotal);
                        } else {
                            elLamRow.style.display = 'none';
                        }
                    }

                    // 3. Komponen Tambahan
                    const elAddRow = document.getElementById('liveAdditionalRow');
                    if (elAddRow) {
                        if (Array.isArray(resultData.additional_components) && resultData.additional_components
                            .length > 0) {
                            elAddRow.style.display = 'flex';
                            const totalCompCost = resultData.additional_components.reduce((sum, c) => sum + (
                                Number(c.subtotal) || 0), 0);
                            document.getElementById('liveAdditionalDetail').textContent =
                                `${resultData.additional_components.length} komponen tambahan`;
                            document.getElementById('liveAdditionalCost').textContent = formatRupiah(
                                totalCompCost);
                        } else {
                            elAddRow.style.display = 'none';
                        }
                    }

                    // Total HPP Bar
                    const elTotalHppBadge = document.getElementById('liveTotalHppBadge');
                    if (elTotalHppBadge) elTotalHppBadge.textContent = 'HPP: ' + formatRupiah(resultData
                        .total_hpp);
                    const elTotalHppVal = document.getElementById('liveTotalHppVal');
                    if (elTotalHppVal) elTotalHppVal.textContent = formatRupiah(resultData.total_hpp);
                    const elProfitVal = document.getElementById('liveProfitVal');
                    if (elProfitVal) elProfitVal.textContent = formatRupiah(resultData.profit);
                    const elMarginVal = document.getElementById('liveMarginVal');
                    if (elMarginVal) elMarginVal.textContent = formatPercentage(resultData.margin);

                    // =========================================================
                    // 2. POPULATE MODALS (SURAT PENAWARAN & DETAIL TEKNIS)
                    // =========================================================
                    const setTxt = (id, val) => {
                        const el = document.getElementById(id);
                        if (el) el.textContent = val;
                    };

                    // A. MODAL 1: SURAT PENAWARAN (QUOTATION)
                    updateQuotationCustomerInfo();
                    const quoteLead = (resultData.estimation_time || document.getElementById('estimation_time')
                        ?.value || 1) + ' Hari Kerja';
                    setTxt('modalQuoteLeadTime', quoteLead);
                    setTxt('modalQuoteCategoryName', resultData.category_name || '-');
                    setTxt('modalQuoteMaterialName', resultData.material_name || '-');
                    setTxt('modalQuoteSizeQty', isDisplay ? `${resultData.qty} pcs` :
                        `${formatNumber(resultData.length)} × ${formatNumber(resultData.width)} cm · ${resultData.qty} pcs`
                    );
                    setTxt('modalQuoteBillingArea', `${formatNumber(resultData.billing_area)} m²`);

                    const finishingText = resultData.lamination ?
                        `${resultData.lamination.name} (${formatNumber(resultData.lamination.width)} cm)` :
                        'Tanpa Laminasi';
                    setTxt('modalQuoteFinishing', finishingText);

                    // Quotation Table Rows
                    let quoteRowsHtml = `
                        <tr>
                            <td style="padding: 10px;">
                                <strong style="color: var(--t-base);">Cetak Large Format (${resultData.material_name || '-'})</strong>
                                <div style="font-size: 11.5px; color: var(--t-muted); margin-top: 2px;">
                                    ${isDisplay ? 'Display Product' : `${formatNumber(resultData.length)} × ${formatNumber(resultData.width)} cm &middot; Lebar Bahan ${formatNumber(resultData.material_width)} cm`}
                                </div>
                            </td>
                            <td style="padding: 10px; text-align: center;">${formatNumber(resultData.billing_area)} m²</td>
                            <td style="padding: 10px; text-align: right;">${formatRupiah(resultData.material_price)}/m²</td>
                            <td style="padding: 10px; text-align: right; font-weight: 700;">${formatRupiah(resultData.material_subtotal)}</td>
                        </tr>
                    `;

                    if (resultData.lamination && Number(resultData.lamination.subtotal) > 0) {
                        quoteRowsHtml += `
                            <tr>
                                <td style="padding: 10px;">
                                    <strong style="color: var(--t-base);">Finishing: ${resultData.lamination.name || 'Laminasi'}</strong>
                                    <div style="font-size: 11.5px; color: var(--t-muted); margin-top: 2px;">Lapisan pelindung cetak roll</div>
                                </td>
                                <td style="padding: 10px; text-align: center;">${formatNumber(resultData.lamination.billing_length)} m</td>
                                <td style="padding: 10px; text-align: right;">${formatRupiah(resultData.lamination.price)}/${resultData.lamination.unit || 'm'}</td>
                                <td style="padding: 10px; text-align: right; font-weight: 700;">${formatRupiah(resultData.lamination.subtotal)}</td>
                            </tr>
                        `;
                    }

                    if (Array.isArray(resultData.additional_components) && resultData.additional_components
                        .length > 0) {
                        resultData.additional_components.forEach(function(comp) {
                            quoteRowsHtml += `
                                <tr>
                                    <td style="padding: 10px;">
                                        <strong style="color: var(--t-base);">${comp.type ? comp.type.toUpperCase() + ': ' : ''}${comp.name || 'Komponen Tambahan'}</strong>
                                        <div style="font-size: 11.5px; color: var(--t-muted); margin-top: 2px;">Komponen pendukung produksi</div>
                                    </td>
                                    <td style="padding: 10px; text-align: center;">${(comp.qty || 1).toLocaleString('id-ID')}</td>
                                    <td style="padding: 10px; text-align: right;">${formatRupiah(comp.sale_price_per_unit || 0)}</td>
                                    <td style="padding: 10px; text-align: right; font-weight: 700;">${formatRupiah(comp.subtotal || 0)}</td>
                                </tr>
                            `;
                        });
                    }

                    const quoteTableBody = document.getElementById('modalQuoteTableBody');
                    if (quoteTableBody) quoteTableBody.innerHTML = quoteRowsHtml;

                    const quoteSubtotalRow = document.getElementById('modalQuoteSubtotalRow');
                    const quoteDiscountRow = document.getElementById('modalQuoteDiscountRow');
                    if (Number(resultData.discount_amount) > 0) {
                        if (quoteSubtotalRow) quoteSubtotalRow.style.display = 'table-row';
                        setTxt('modalQuoteSubtotalAmount', formatRupiah(resultData.subtotal));
                        if (quoteDiscountRow) quoteDiscountRow.style.display = 'table-row';
                        const discLbl = resultData.discount_type === 'percentage' ?
                            `${resultData.discount_value}%` : 'Nominal';
                        setTxt('modalQuoteDiscountLabel', discLbl);
                        setTxt('modalQuoteDiscountAmount', '- ' + formatRupiah(resultData.discount_amount));
                    } else {
                        if (quoteSubtotalRow) quoteSubtotalRow.style.display = 'none';
                        if (quoteDiscountRow) quoteDiscountRow.style.display = 'none';
                    }
                    setTxt('modalQuoteGrandTotal', formatRupiah(resultData.grand_total));

                    // B. MODAL 2: DETAIL TEKNIS PRODUKSI & BIAYA (TECHNICAL)
                    setTxt('techLocationName', resultData.location_name || locationSelect.find(
                        'option:selected').text().trim() || '-');
                    const techVendorItem = document.getElementById('techVendorItem');
                    if (techVendorItem) {
                        if (resultData.vendor_name) {
                            techVendorItem.style.display = 'block';
                            setTxt('techVendorName', resultData.vendor_name);
                        } else {
                            techVendorItem.style.display = 'none';
                        }
                    }

                    setTxt('techPriceType', resultData.price_type === 'division' ? 'Harga Divisi' :
                        'Harga Umum');
                    setTxt('techCategoryName', resultData.category_name || '-');
                    setTxt('techMaterialName', resultData.material_name || '-');
                    setTxt('techFinishedSize', isDisplay ? '—' :
                        `${formatNumber(resultData.length)} × ${formatNumber(resultData.width)} cm`);
                    setTxt('techMaterialWidth', isDisplay ? '—' :
                        `${formatNumber(resultData.material_width)} cm`);
                    setTxt('techObjectsPerRow', isDisplay ? '—' : (resultData.objects_per_row || '-'));
                    setTxt('techTotalRows', isDisplay ? '—' : (resultData.total_rows || '-'));
                    setTxt('techProductionLength', isDisplay ? '—' :
                        `${formatNumber(resultData.production_length / 100)} m`);
                    setTxt('techAreaCompare',
                        `${formatNumber(resultData.production_area)} m² vs Min ${formatNumber(resultData.minimum_charge)} m²`
                    );
                    setTxt('techBillingArea', `${formatNumber(resultData.billing_area)} m²`);
                    setTxt('techLeadTime', quoteLead);

                    // Technical Breakdown Rows
                    setTxt('techRow1Spec', isDisplay ? `${resultData.qty} pcs` :
                        `${formatNumber(resultData.billing_area)} m² @ ${formatRupiah(resultData.material_price)}/m²`
                    );
                    setTxt('techRow1Hpp', formatRupiah(resultData.material_total_hpp || 0));
                    setTxt('techRow1Subtotal', formatRupiah(resultData.material_subtotal || 0));

                    const techRowLam = document.getElementById('techRowLamination');
                    if (techRowLam) {
                        if (resultData.lamination && Number(resultData.lamination.subtotal) > 0) {
                            techRowLam.style.display = 'table-row';
                            setTxt('techRow2Spec',
                                `${resultData.lamination.name} (${formatNumber(resultData.lamination.billing_length)} m @ ${formatRupiah(resultData.lamination.price)}/m)`
                            );
                            setTxt('techRow2Hpp', formatRupiah(resultData.lamination.total_hpp || 0));
                            setTxt('techRow2Subtotal', formatRupiah(resultData.lamination.subtotal || 0));
                        } else {
                            techRowLam.style.display = 'none';
                        }
                    }

                    // Extra components repeater rows
                    const techExtraTbody = document.getElementById('techExtraComponentsRows');
                    if (techExtraTbody) {
                        techExtraTbody.innerHTML = '';
                        if (Array.isArray(resultData.additional_components) && resultData.additional_components
                            .length > 0) {
                            resultData.additional_components.forEach(function(comp, idx) {
                                const tr = document.createElement('tr');
                                tr.innerHTML = `
                                    <td style="padding: 10px;">
                                        <strong>${idx + 3}. ${comp.type ? comp.type.toUpperCase() + ': ' : ''}${comp.name || 'Komponen Tambahan'}</strong>
                                        <div style="font-size: 11px; color: var(--t-muted);">${comp.price_type === 'hpp_margin' ? 'HPP + Margin' : 'Harga Satuan'}</div>
                                    </td>
                                    <td style="padding: 10px; font-size: 12.5px;">${(comp.qty || 1).toLocaleString('id-ID')} unit @ ${formatRupiah(comp.sale_price_per_unit || 0)}</td>
                                    <td style="padding: 10px; text-align: right; font-weight: 600;">${formatRupiah(comp.total_hpp || 0)}</td>
                                    <td style="padding: 10px; text-align: right; font-weight: 700; color: var(--primary);">${formatRupiah(comp.subtotal || 0)}</td>
                                `;
                                techExtraTbody.appendChild(tr);
                            });
                        }
                    }

                    // 4-Card KPI Financial Summary
                    setTxt('techKpiTotalHpp', formatRupiah(resultData.total_hpp));
                    setTxt('techKpiGrandTotal', formatRupiah(resultData.subtotal));
                    setTxt('techKpiProfit', formatRupiah(resultData.profit));
                    setTxt('techKpiMargin', formatPercentage(resultData.margin));
                    setTxt('techKpiMarkup', formatPercentage(resultData.markup));

                    setTxt('techTotalHppCol', 'HPP: ' + formatRupiah(resultData.total_hpp));
                    setTxt('techGrandTotalCol', formatRupiah(resultData.subtotal));

                } catch (err) {
                    console.error('Calculation Error:', err);
                } finally {
                    isCalculating = false;
                    if (liveCalcSpinner) liveCalcSpinner.style.display = 'none';
                    if (requestRevision !== calculationRevision) {
                        clearTimeout(calcDebounceTimer);
                        calcDebounceTimer = setTimeout(executeRealtimeCalculation, 0);
                    }
                }
            }

            function triggerRealtimeCalculation() {
                clearTimeout(calcDebounceTimer);
                calculationRevision++;
                if (currentQueuedSignature && getLfProductSignature() !== currentQueuedSignature) {
                    currentQueuedId = null;
                    currentQueuedSignature = null;
                }
                lastCalculatedData = null;
                lastCalculatedSignature = null;
                syncLfGlobalPricingControls();
                calculateTaxAndTotal();
                if (btnAddLfItem) btnAddLfItem.disabled = true;
                if (layoutPreviewTrigger) layoutPreviewTrigger.disabled = true;
                calcDebounceTimer = setTimeout(function() {
                    executeRealtimeCalculation();
                }, 350);
            }

            /* =====================================================
               12. INPUT LISTENERS UNTUK REAL-TIME CALCULATION
            ===================================================== */
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                executeRealtimeCalculation();
            });

            lengthInput.addEventListener('input', triggerRealtimeCalculation);
            widthInput.addEventListener('input', triggerRealtimeCalculation);
            qtyInput.addEventListener('input', triggerRealtimeCalculation);
            if (estTimeInput) estTimeInput.addEventListener('input', triggerRealtimeCalculation);
            materialCustomWidthInput.on('input', triggerRealtimeCalculation);
            laminationCustomWidthInput.on('input', triggerRealtimeCalculation);

            function swapDimensions() {
                const oldLength = lengthInput.value;
                const oldWidth = widthInput.value;
                if (!oldLength && !oldWidth) return;
                lengthInput.value = oldWidth;
                widthInput.value = oldLength;
                triggerRealtimeCalculation();
            }

            if (btnSwapDimensionsForm) {
                btnSwapDimensionsForm.addEventListener('click', swapDimensions);
            }
            if (btnSwapDimensionsError) {
                btnSwapDimensionsError.addEventListener('click', swapDimensions);
            }
            if (btnDisableLaminationError) {
                btnDisableLaminationError.addEventListener('click', function() {
                    laminationSelect.val('none').trigger('change.select2');
                });
            }

            const custIdSelect = $('#customer_id');
            const custNameInput = document.getElementById('customer_name');
            const custPhoneInput = document.getElementById('customer_phone');
            const custNotesInput = document.getElementById('customer_notes');
            if (custIdSelect.length) {
                custIdSelect.on('change', function() {
                    const custVal = $(this).val();
                    const sel = $(this).find('option:selected');
                    if (!custVal) {
                        if (custNameInput) custNameInput.value = '';
                        $('#bill_to').val('');
                        $('#ship_to').val('');
                    } else {
                        const custName = (sel.data('name') || sel.text() || '').trim();
                        if (custNameInput) {
                            custNameInput.value = custName;
                        }
                        const rawBillTo = (sel.data('bill-to') || '').toString().trim();
                        const rawShipTo = (sel.data('ship-to') || '').toString().trim();
                        const finalBillTo = rawBillTo || custName;
                        const finalShipTo = rawShipTo || finalBillTo;
                        $('#bill_to').val(finalBillTo);
                        $('#ship_to').val(finalShipTo);
                    }
                    updateQuotationCustomerInfo();
                });
            }
            if (custNameInput) custNameInput.addEventListener('input', updateQuotationCustomerInfo);
            if (custPhoneInput) custPhoneInput.addEventListener('input', updateQuotationCustomerInfo);
            if (custNotesInput) custNotesInput.addEventListener('input', updateQuotationCustomerInfo);

            $('#btn_copy_bill_to_lf').on('click', function(e) {
                e.preventDefault();
                $('#ship_to').val($('#bill_to').val());
            });

            // Preset Masa Berlaku Penawaran
            $('.btn-expire-preset-lf').on('click', function(e) {
                e.preventDefault();
                $('.btn-expire-preset-lf').removeClass('active');
                $(this).addClass('active');
                const days = parseInt($(this).data('days')) || 30;
                const baseDateVal = $('#quotation_date').val() || new Date().toISOString().split('T')[0];
                const baseDate = new Date(baseDateVal);
                baseDate.setDate(baseDate.getDate() + days);
                const yyyy = baseDate.getFullYear();
                const mm = String(baseDate.getMonth() + 1).padStart(2, '0');
                const dd = String(baseDate.getDate()).padStart(2, '0');
                $('#quotation_expired').val(`${yyyy}-${mm}-${dd}`);
                updateQuotationCustomerInfo();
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
                    $('.btn-expire-preset-lf').removeClass('active');
                    $('.btn-expire-preset-lf[data-days="30"]').addClass('active');
                }
                updateQuotationCustomerInfo();
            });

            $('#quotation_expired').on('input change', function() {
                updateQuotationCustomerInfo();
            });

            /* =====================================================
               13. RESET FORMULIR ESTIMASI (BERSIH & AMAN)
            ===================================================== */
            function resetFormEstimation() {
                clearTimeout(calcDebounceTimer);
                calculationRevision++;
                lastCalculatedData = null;
                lfPricingControlsAvailable = false;

                form.reset();
                clearLfSizeItems();
                quotationQueue = [];
                currentQueuedId = null;
                currentQueuedSignature = null;
                lastCalculatedSignature = null;
                renderLfQueue();
                activeLfLayoutData = null;
                if (layoutPreviewTrigger) layoutPreviewTrigger.disabled = true;
                if (btnAddLfItem) btnAddLfItem.disabled = true;

                locationSelect.val('').trigger('change.select2');
                vendorSelect.val('').trigger('change.select2');
                categorySelect.val('').trigger('change.select2');
                materialSelect.empty().append('<option value="">Pilih Material</option>').val('').trigger(
                    'change.select2');
                materialSizeSelect.empty().append('<option value="">Pilih Lebar Bahan</option>').val('').trigger(
                    'change.select2');
                laminationSelect.val('none').trigger('change.select2');
                laminationSizeSelect.empty().append('<option value="">Pilih Ukuran Laminasi</option>').val('')
                    .trigger('change.select2');
                priceTypeSelect.val('general').trigger('change.select2');

                materialPriceSizeInput.val('');
                laminationPriceSizeInput.val('');
                resetDisplayIdentity();

                materialCustomWidthInput.val('').prop('disabled', true).prop('required', false).hide();
                materialPriceReferenceField.hide();
                materialPriceReferenceSelect.empty().append('<option value=""></option>').val('');
                laminationCustomWidthInput.val('').prop('disabled', true).prop('required', false).hide();

                toggleVendorField();
                toggleDisplayFields();

                // Hapus semua komponen tambahan dinamis
                const components = additionalComponentsContainer.querySelectorAll('.additional-component-item');
                components.forEach(function(comp) {
                    const selects = $(comp).find('.select2-hidden-accessible');
                    selects.each(function() {
                        $(this).select2('destroy');
                    });
                    comp.remove();
                });
                additionalComponentIndex = 0;

                // Reset Diskon
                const discountNoneRadio = document.querySelector('input[name="discount_type"][value="none"]');
                if (discountNoneRadio) discountNoneRadio.checked = true;
                if (discountValueField) discountValueField.hidden = true;
                if (discountValueInput) {
                    discountValueInput.disabled = true;
                    discountValueInput.value = '';
                }
                if (discountSuffix) discountSuffix.textContent = '%';

                // Reset Pelanggan & Info Penawaran (Cetakia Integration)
                if (typeof $ !== 'undefined' && $('#customer_id').length) {
                    $('#customer_id').val('').trigger('change.select2');
                }
                if (typeof $ !== 'undefined' && $('#cetakia_user_id').length) {
                    const firstUserVal = $('#cetakia_user_id option:eq(1)').val() || $(
                        '#cetakia_user_id option:first').val();
                    $('#cetakia_user_id').val(firstUserVal).trigger('change.select2');
                }
                if (typeof $ !== 'undefined' && $('#cetakia_terms').length) {
                    $('#cetakia_terms').val('0').trigger('change.select2');
                }
                if ($('#tax_enabled_check').length) {
                    $('#tax_enabled_check').prop('checked', false);
                    $('#liveTaxDetailsRow').hide();
                }
                if (custNameInput) custNameInput.value = '';
                if (custPhoneInput) custPhoneInput.value = '';
                if (custNotesInput) custNotesInput.value = '';
                const bToLF = document.getElementById('bill_to');
                const sToLF = document.getElementById('ship_to');
                if (bToLF) bToLF.value = '';
                if (sToLF) sToLF.value = '';
                const today = new Date().toISOString().split('T')[0];
                const next30 = new Date();
                next30.setDate(next30.getDate() + 30);
                const next30Str =
                    `${next30.getFullYear()}-${String(next30.getMonth() + 1).padStart(2, '0')}-${String(next30.getDate()).padStart(2, '0')}`;
                $('#quotation_date').val(today);
                $('#quotation_expired').val(next30Str);
                $('.btn-expire-preset-lf').removeClass('active');
                $('.btn-expire-preset-lf[data-days="30"]').addClass('active');
                updateQuotationCustomerInfo();

                // Reset Summary Card
                updatePriceTypeBadge();
                if (liveErrorState) liveErrorState.style.display = 'none';
                if (liveEmptyState) liveEmptyState.style.display = 'block';
                if (liveResultContainer) liveResultContainer.style.display = 'none';
                if (liveItemPriceSummary) liveItemPriceSummary.style.display = 'none';
                if (liveCalcSpinner) liveCalcSpinner.style.display = 'none';
            }

            if (btnResetForm) {
                btnResetForm.addEventListener('click', resetFormEstimation);
            }

            /* =====================================================
               PRICE LIST LARGE FORMAT & DISPLAY INTERACTIVE MODULE
            ===================================================== */
            let priceListRaw = @json($lfPriceList ?? null);
            let displayPriceListRaw = @json($displayPriceList ?? null);

            let plState = {
                scope: 'roll', // 'roll' | 'display'
                category: '{{ $defaultLfCat ?? 'Indoor' }}',
                displayProduct: 'all',
                group: 'all', // 'all' | 'general' | 'division' | 'plain'
                side: 'all', // 'all' | 'single' | 'double'
                search: '',
                page: 1,
                pageSize: 10
            };

            const btnScopeRoll = document.getElementById('btnScopeRoll');
            const btnScopeDisplay = document.getElementById('btnScopeDisplay');
            const wrapFilterCategory = document.getElementById('wrapFilterCategory');
            const wrapFilterDisplay = document.getElementById('wrapFilterDisplay');
            const rollTableWrapper = document.getElementById('rollTableWrapper');
            const displayTableWrapper = document.getElementById('displayTableWrapper');
            const priceListTitle = document.getElementById('priceListTitle');
            const priceListSubtitle = document.getElementById('priceListSubtitle');
            const btnPriceTypePlain = document.getElementById('btnPriceTypePlain');
            const printSideTabCluster = document.getElementById('printSideTabCluster');

            const plCatSelect = $('#priceListCategoryFilter');
            const plDisplaySelect = $('#priceListDisplayFilter');
            const plPageSizeSelect = $('#priceListPageSize');
            const plSearchInput = document.getElementById('priceListSearch');
            const plSearchClear = document.getElementById('priceListSearchClear');
            const plTableBody = document.getElementById('lfPriceListBody');
            const plDisplayTableBody = document.getElementById('displayPriceListBody');
            const plInfo = document.getElementById('priceListInfo');
            const plPagination = document.getElementById('priceListPagination');
            const currentCatBadge = document.getElementById('currentCatBadge');

            // Format Rupiah
            function formatPlRupiah(val) {
                if (val === null || val === undefined || isNaN(val) || Number(val) <= 0)
                    return '<span style="color:var(--t-muted); opacity:0.4;">-</span>';
                return 'Rp ' + Math.round(Number(val)).toLocaleString('id-ID');
            }

            // Switch Scope (Roll vs Display)
            function switchScope(newScope) {
                if (plState.scope === newScope) return;
                plState.scope = newScope;
                plState.page = 1;
                plState.search = '';
                if (plSearchInput) plSearchInput.value = '';
                if (plSearchClear) plSearchClear.style.display = 'none';

                if (newScope === 'roll') {
                    btnScopeRoll.classList.add('is-active');
                    btnScopeDisplay.classList.remove('is-active');
                    wrapFilterCategory.style.display = 'inline-flex';
                    wrapFilterDisplay.style.display = 'none';
                    rollTableWrapper.style.display = 'block';
                    displayTableWrapper.style.display = 'none';
                    if (btnPriceTypePlain) btnPriceTypePlain.style.display = 'inline-flex';
                    if (printSideTabCluster) printSideTabCluster.style.display = 'none';
                    if (priceListTitle) priceListTitle.textContent = 'Price List Cetak Large Format';
                    if (priceListSubtitle) priceListSubtitle.textContent =
                        'Daftar HPP (Bahan & Ongkos Cetak) dan Rekomendasi Harga Jual (Harga Umum, Divisi, & Polos).';
                    if (plSearchInput) plSearchInput.placeholder = 'Cari nama material / ukuran lebar...';
                } else {
                    btnScopeDisplay.classList.add('is-active');
                    btnScopeRoll.classList.remove('is-active');
                    wrapFilterCategory.style.display = 'none';
                    wrapFilterDisplay.style.display = 'inline-flex';
                    rollTableWrapper.style.display = 'none';
                    displayTableWrapper.style.display = 'block';
                    if (btnPriceTypePlain) {
                        btnPriceTypePlain.style.display = 'none';
                        if (plState.group === 'plain') {
                            plState.group = 'all';
                            document.querySelectorAll('#priceTypeTabWrap .matrix-tab-btn').forEach(b => {
                                b.classList.toggle('is-active', b.getAttribute('data-group') === 'all');
                            });
                        }
                    }
                    if (printSideTabCluster) printSideTabCluster.style.display = 'inline-flex';
                    if (priceListTitle) priceListTitle.textContent = 'Price List Paket Produk Display Large Format';
                    if (priceListSubtitle) priceListSubtitle.textContent =
                        'Daftar Rekomendasi Harga Jual Paket Display (Roll Up Banner, X-Banner, dll) berdasarkan Komponen Bahan & Rangka.';
                    if (plSearchInput) plSearchInput.placeholder = 'Cari produk / bahan / rangka...';
                }

                renderPriceList();
            }

            if (btnScopeRoll) {
                btnScopeRoll.addEventListener('click', function() {
                    switchScope('roll');
                });
            }

            if (btnScopeDisplay) {
                btnScopeDisplay.addEventListener('click', function() {
                    switchScope('display');
                });
            }

            // Update Kolom Tampil / Sembunyi berdasarkan Tipe Harga & Sisi Cetak
            function updateColumnVisibility() {
                if (plState.scope === 'roll') {
                    const table = document.getElementById('lfPriceListTable');
                    if (!table) return;

                    const gGen = table.querySelectorAll('.col-price-general');
                    const gDiv = table.querySelectorAll('.col-price-division');
                    const gPlain = table.querySelectorAll('.col-price-plain');

                    const showGen = (plState.group === 'all' || plState.group === 'general');
                    const showDiv = (plState.group === 'all' || plState.group === 'division');
                    const showPlain = (plState.group === 'all' || plState.group === 'plain');

                    gGen.forEach(el => el.classList.toggle('col-hide', !showGen));
                    gDiv.forEach(el => el.classList.toggle('col-hide', !showDiv));
                    gPlain.forEach(el => el.classList.toggle('col-hide', !showPlain));
                } else {
                    const table = document.getElementById('displayPriceListTable');
                    if (!table) return;

                    const showGen = (plState.group === 'all' || plState.group === 'general');
                    const showDiv = (plState.group === 'all' || plState.group === 'division');

                    table.querySelectorAll('.col-display-col-gen').forEach(el => {
                        el.classList.toggle('col-hide', !showGen);
                    });
                    table.querySelectorAll('.col-display-col-div').forEach(el => {
                        el.classList.toggle('col-hide', !showDiv);
                    });
                }
            }

            // Render Body Tabel dan Pagination
            function renderPriceList() {
                if (plState.scope === 'roll') {
                    renderRollPriceList();
                } else {
                    renderDisplayPriceList();
                }
            }

            // Render Price List Meteran
            function renderRollPriceList() {
                if (!plTableBody || !priceListRaw || !Array.isArray(priceListRaw.details)) {
                    if (plTableBody) {
                        plTableBody.innerHTML =
                            '<tr><td colspan="10" style="text-align:center; padding:28px; color:var(--t-muted);">Data price list belum tersedia.</td></tr>';
                    }
                    return;
                }

                // 1. Filter Kategori & Search
                const filtered = priceListRaw.details.filter(item => {
                    const matchCat = (plState.category === 'all') || (item.category_name === plState
                        .category);
                    const matchSearch = (!plState.search) ||
                        (item.material_name && item.material_name.toLowerCase().includes(plState.search
                            .toLowerCase())) ||
                        (item.widths_label && item.widths_label.toLowerCase().includes(plState.search
                            .toLowerCase()));
                    return matchCat && matchSearch;
                });

                // 2. Pagination Slice
                const totalItems = filtered.length;
                const pageSize = plState.pageSize === 'all' ? (totalItems || 1) : parseInt(plState.pageSize, 10);
                const totalPages = Math.ceil(totalItems / pageSize) || 1;

                if (plState.page > totalPages) plState.page = totalPages;
                if (plState.page < 1) plState.page = 1;

                const startIdx = (plState.page - 1) * pageSize;
                const endIdx = plState.pageSize === 'all' ? totalItems : Math.min(startIdx + pageSize, totalItems);
                const pageItems = filtered.slice(startIdx, endIdx);

                // Update Badge Header Kategori
                if (currentCatBadge) {
                    currentCatBadge.innerHTML =
                        `<i class="bi bi-folder2-open me-1"></i> Kategori: ${plState.category === 'all' ? 'Semua' : plState.category}`;
                }

                // 3. Render Baris Data
                if (pageItems.length === 0) {
                    plTableBody.innerHTML = `
                        <tr>
                            <td colspan="10" style="text-align: center; padding: 42px 16px; color: var(--t-muted);">
                                <div style="font-size: 28px; margin-bottom: 8px; color: var(--t-muted); opacity: 0.6;"><i class="bi bi-inbox-fill"></i></div>
                                <div style="font-size: 14px; font-weight: 700; color: var(--t-base); margin-bottom: 4px;">Material Tidak Ditemukan</div>
                                <div style="font-size: 12.5px;">Tidak ada material yang cocok dengan filter kategori atau kata kunci pencarian.</div>
                            </td>
                        </tr>
                    `;
                } else {
                    let tbodyHtml = '';

                    pageItems.forEach((item, idx) => {
                        const no = startIdx + idx + 1;
                        let tr = `<tr>`;
                        tr +=
                            `<td class="details-digital-sticky details-digital-col-no" style="text-align:center; color:var(--t-muted); font-size:12px;">${no}</td>`;
                        tr += `<td class="details-digital-sticky details-digital-col-material font-semibold" style="font-weight:700; color:var(--t-base);">
                            <div style="display:flex; flex-direction:column; gap:3px; width:100%; min-width:0; max-width:100%;">
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; width:100%; min-width:0;">
                                    <span style="flex:1 1 auto; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="${item.material_name}">${item.material_name}</span>
                                    ${plState.category === 'all' ? `<span class="badge" style="font-size:10px; font-weight:600; padding:2px 7px; background:var(--bg-muted); color:var(--t-muted); border:1px solid var(--border); border-radius:4px; flex-shrink:0; white-space:nowrap;">${item.category_name}</span>` : ''}
                                </div>
                                ${item.vendor_name ? `<span style="font-size:10.5px; color:var(--primary); font-weight:600; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="Vendor: ${item.vendor_name}"><i class="bi bi-building"></i> Vendor: ${item.vendor_name}</span>` : ''}
                            </div>
                        </td>`;

                        // Ukuran Lebar Badges
                        let widthsHtml = '-';
                        if (Array.isArray(item.widths) && item.widths.length > 0) {
                            widthsHtml = item.widths.map(w => `<span class="lf-width-badge">${w}</span>`)
                                .join('');
                        }
                        tr +=
                            `<td style="text-align:center;"><div style="display:flex; flex-wrap:wrap; gap:3px; justify-content:center;">${widthsHtml}</div></td>`;

                        // Biaya & HPP
                        tr +=
                            `<td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.price_per_meter)}</td>`;
                        tr +=
                            `<td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.production_cost)}</td>`;
                        tr +=
                            `<td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.finishing_cost)}</td>`;
                        tr +=
                            `<td class="details-digital-cost details-digital-cost-total" style="text-align:right; font-weight:700;">${formatPlRupiah(item.total_cost || item.vendor_price)}</td>`;

                        // Harga Jual (Warna diatur oleh CSS yang solid dan adaptif terhadap tema)
                        tr +=
                            `<td class="details-digital-price col-price-general" style="text-align:right;">${formatPlRupiah(item.general_price)}</td>`;
                        tr +=
                            `<td class="details-digital-price col-price-division" style="text-align:right;">${formatPlRupiah(item.division_price)}</td>`;
                        tr +=
                            `<td class="details-digital-price col-price-plain" style="text-align:right;">${formatPlRupiah(item.plain_price)}</td>`;

                        tr += `</tr>`;
                        tbodyHtml += tr;
                    });

                    plTableBody.innerHTML = tbodyHtml;
                }

                // 4. Update Kolom Tampil/Sembunyi
                updateColumnVisibility();

                // 5. Update Info Bar
                const catLabel = plState.category === 'all' ? 'Semua Kategori' : `Kategori: ${plState.category}`;
                if (totalItems > 0) {
                    plInfo.innerHTML =
                        `<i class="bi bi-info-circle me-1 text-primary"></i> Menampilkan <strong>${startIdx + 1}</strong> sampai <strong>${endIdx}</strong> dari <strong>${totalItems}</strong> material (${catLabel})`;
                } else {
                    plInfo.innerHTML =
                        `<i class="bi bi-info-circle me-1 text-muted"></i> Tidak ada material (${catLabel})`;
                }

                // 6. Render Pagination Buttons
                renderPaginationButtons(totalPages, totalItems);
            }

            // Render Price List Paket Display
            function renderDisplayPriceList() {
                if (!plDisplayTableBody || !displayPriceListRaw || !Array.isArray(displayPriceListRaw.details)) {
                    if (plDisplayTableBody) {
                        plDisplayTableBody.innerHTML =
                            '<tr><td colspan="5" style="text-align:center; padding:28px; color:var(--t-muted);">Data paket display belum tersedia.</td></tr>';
                    }
                    return;
                }

                // 1. Filter Produk & Search
                const filtered = displayPriceListRaw.details.filter(item => {
                    const matchProd = (plState.displayProduct === 'all') || (item.display_name === plState
                        .displayProduct);
                    const matchSearch = (!plState.search) ||
                        (item.display_name && item.display_name.toLowerCase().includes(plState.search
                            .toLowerCase())) ||
                        (item.component_name && item.component_name.toLowerCase().includes(plState.search
                            .toLowerCase())) ||
                        (item.material_name && item.material_name.toLowerCase().includes(plState.search
                            .toLowerCase())) ||
                        (item.lamination_name && item.lamination_name.toLowerCase().includes(plState.search
                            .toLowerCase()));
                    return matchProd && matchSearch;
                });

                // 2. Pagination Slice
                const totalItems = filtered.length;
                const pageSize = plState.pageSize === 'all' ? (totalItems || 1) : parseInt(plState.pageSize, 10);
                const totalPages = Math.ceil(totalItems / pageSize) || 1;

                if (plState.page > totalPages) plState.page = totalPages;
                if (plState.page < 1) plState.page = 1;

                const startIdx = (plState.page - 1) * pageSize;
                const endIdx = plState.pageSize === 'all' ? totalItems : Math.min(startIdx + pageSize, totalItems);
                const pageItems = filtered.slice(startIdx, endIdx);

                // Update Badge Header
                if (currentCatBadge) {
                    currentCatBadge.innerHTML =
                        `<i class="bi bi-box-seam me-1"></i> Display: ${plState.displayProduct === 'all' ? 'Semua Produk' : plState.displayProduct}`;
                }

                // 3. Render Baris Data Display
                if (pageItems.length === 0) {
                    plDisplayTableBody.innerHTML = `
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 42px 16px; color: var(--t-muted);">
                                <div style="font-size: 28px; margin-bottom: 8px; color: var(--t-muted); opacity: 0.6;"><i class="bi bi-inbox-fill"></i></div>
                                <div style="font-size: 14px; font-weight: 700; color: var(--t-base); margin-bottom: 4px;">Paket Display Tidak Ditemukan</div>
                                <div style="font-size: 12.5px;">Tidak ada paket display yang cocok dengan filter atau kata kunci pencarian.</div>
                            </td>
                        </tr>
                    `;
                } else {
                    let tbodyHtml = '';

                    pageItems.forEach((item, idx) => {
                        const no = startIdx + idx + 1;
                        let tr = `<tr>`;
                        tr +=
                            `<td class="details-digital-sticky details-digital-col-no" style="text-align:center; color:var(--t-muted); font-size:12px;">${no}</td>`;

                        // Kolom Paket & Spesifikasi Display (Clean, Modern, No Redundancy)
                        tr += `<td class="details-digital-sticky details-digital-col-material font-semibold" style="font-weight:700; color:var(--t-base);">
                            <div style="display:flex; flex-direction:column; gap:5px;">
                                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                    ${item.is_frame 
                                        ? `<span class="display-type-pill display-type-pill--frame"><i class="bi bi-aspect-ratio"></i> Rangka Saja</span>` 
                                        : `<span class="display-type-pill display-type-pill--package"><i class="bi bi-box-seam"></i> Paket Komplit</span>`}
                                    <span style="font-size:13px; font-weight:700; color:var(--t-base);">${item.component_name}</span>
                                    ${plState.displayProduct === 'all' ? `<span class="display-product-tag"><i class="bi bi-tag-fill me-1 text-primary"></i>${item.display_name}</span>` : ''}
                                </div>
                                <div style="display:flex; align-items:center; gap:8px; font-size:11.5px; color:var(--t-muted); font-weight:500;">
                                    ${item.is_frame 
                                        ? `<span><i class="bi bi-info-circle text-warning me-1"></i>Hanya unit standing display / frame (tanpa bahan cetakan)</span>` 
                                        : `<span><i class="bi bi-check2-circle text-success me-1"></i>Sudah termasuk Cetak &amp; Rangka Display (Siap Pasang)</span>`}
                                    ${item.cost_rangka > 0 ? `<span style="opacity:0.75;">· Biaya Rangka: ${formatPlRupiah(item.cost_rangka)}</span>` : ''}
                                </div>
                            </div>
                        </td>`;

                        // Ukuran Display
                        tr += `<td style="text-align:center;">
                            <div style="display:flex; flex-direction:column; gap:2px; align-items:center;">
                                <span style="font-weight:700; font-size:13px; color:var(--t-base);">${item.size_label}</span>
                                <span style="font-size:11px; color:var(--t-muted); font-weight:500;">Isi: 1 unit / set</span>
                            </div>
                        </td>`;

                        // Harga Umum (Jual / Paket)
                        tr +=
                            `<td class="details-digital-price col-display-col-gen" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.general_price)}</td>`;

                        // Harga Divisi (Jual / Paket)
                        tr +=
                            `<td class="details-digital-price col-display-col-div" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.division_price)}</td>`;

                        tr += `</tr>`;
                        tbodyHtml += tr;
                    });

                    plDisplayTableBody.innerHTML = tbodyHtml;
                }

                updateColumnVisibility();

                const prodLabel = plState.displayProduct === 'all' ? 'Semua Produk' :
                    `Produk: ${plState.displayProduct}`;
                if (totalItems > 0) {
                    plInfo.innerHTML =
                        `<i class="bi bi-info-circle me-1 text-primary"></i> Menampilkan <strong>${startIdx + 1}</strong> sampai <strong>${endIdx}</strong> dari <strong>${totalItems}</strong> paket display (${prodLabel})`;
                } else {
                    plInfo.innerHTML =
                        `<i class="bi bi-info-circle me-1 text-muted"></i> Tidak ada paket display (${prodLabel})`;
                }

                renderPaginationButtons(totalPages, totalItems);
            }

            function renderPaginationButtons(totalPages, totalItems) {
                if (!plPagination) return;
                if (totalItems <= 0 || totalPages <= 1 || plState.pageSize === 'all') {
                    plPagination.innerHTML = '';
                    return;
                }

                let pagHtml = '';
                // Prev Button
                pagHtml +=
                    `<button type="button" class="price-page-btn" ${plState.page <= 1 ? 'disabled' : ''} data-page="${plState.page - 1}" title="Halaman Sebelumnya"><i class="bi bi-chevron-left"></i></button>`;

                const maxBtns = 5;
                let startPage = Math.max(1, plState.page - 2);
                let endPage = Math.min(totalPages, startPage + maxBtns - 1);
                if (endPage - startPage < maxBtns - 1) {
                    startPage = Math.max(1, endPage - maxBtns + 1);
                }

                if (startPage > 1) {
                    pagHtml += `<button type="button" class="price-page-btn" data-page="1">1</button>`;
                    if (startPage > 2) pagHtml += `<span style="color:var(--t-muted); padding:0 3px;">...</span>`;
                }

                for (let p = startPage; p <= endPage; p++) {
                    pagHtml +=
                        `<button type="button" class="price-page-btn ${p === plState.page ? 'is-active' : ''}" data-page="${p}">${p}</button>`;
                }

                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) pagHtml +=
                        `<span style="color:var(--t-muted); padding:0 3px;">...</span>`;
                    pagHtml +=
                        `<button type="button" class="price-page-btn" data-page="${totalPages}">${totalPages}</button>`;
                }

                // Next Button
                pagHtml +=
                    `<button type="button" class="price-page-btn" ${plState.page >= totalPages ? 'disabled' : ''} data-page="${plState.page + 1}" title="Halaman Selanjutnya"><i class="bi bi-chevron-right"></i></button>`;

                plPagination.innerHTML = pagHtml;

                // Event Listeners for Pagination
                plPagination.querySelectorAll('.price-page-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const targetPage = parseInt(this.getAttribute('data-page'), 10);
                        if (!isNaN(targetPage) && targetPage >= 1 && targetPage <= totalPages &&
                            targetPage !== plState.page) {
                            plState.page = targetPage;
                            renderPriceList();
                        }
                    });
                });
            }

            // Inisialisasi Select2 pada Price List Toolbar
            if (plCatSelect.length) {
                plCatSelect.select2({
                    width: '100%',
                    placeholder: 'Pilih Kategori'
                }).on('change', function() {
                    plState.category = $(this).val();
                    plState.page = 1;
                    renderPriceList();
                });
            }

            if (plDisplaySelect.length) {
                plDisplaySelect.select2({
                    width: '100%',
                    placeholder: 'Pilih Produk'
                }).on('change', function() {
                    plState.displayProduct = $(this).val();
                    plState.page = 1;
                    renderPriceList();
                });
            }

            if (plPageSizeSelect.length) {
                plPageSizeSelect.select2({
                    width: '100%',
                    minimumResultsForSearch: -1
                }).on('change', function() {
                    plState.pageSize = $(this).val();
                    plState.page = 1;
                    renderPriceList();
                });
            }

            // Tipe Harga Tabs (Semua / Umum / Divisi / Polos)
            const priceTypeTabs = document.querySelectorAll('#priceTypeTabWrap .matrix-tab-btn');
            priceTypeTabs.forEach(btn => {
                btn.addEventListener('click', function() {
                    priceTypeTabs.forEach(b => b.classList.remove('is-active'));
                    this.classList.add('is-active');
                    plState.group = this.getAttribute('data-group') || 'all';
                    updateColumnVisibility();
                });
            });

            // Sisi Cetak Tabs (Semua Sisi / 1 Muka / 2 Muka)
            const printSideTabs = document.querySelectorAll('#printSideTabWrap .matrix-tab-btn');
            printSideTabs.forEach(btn => {
                btn.addEventListener('click', function() {
                    printSideTabs.forEach(b => b.classList.remove('is-active'));
                    this.classList.add('is-active');
                    plState.side = this.getAttribute('data-side') || 'all';
                    updateColumnVisibility();
                });
            });

            // Search Filter
            if (plSearchInput) {
                plSearchInput.addEventListener('input', function() {
                    plState.search = this.value.trim();
                    if (plSearchClear) {
                        plSearchClear.style.display = plState.search ? 'block' : 'none';
                    }
                    plState.page = 1;
                    renderPriceList();
                });
            }

            if (plSearchClear) {
                plSearchClear.addEventListener('click', function() {
                    if (plSearchInput) plSearchInput.value = '';
                    plState.search = '';
                    this.style.display = 'none';
                    plState.page = 1;
                    renderPriceList();
                });
            }

            // Re-fetch saat lokasi diubah di form utama Large Format
            locationSelect.on('change', async function() {
                const locId = $(this).val();
                if (!locId) return;
                try {
                    const url = `{{ route('admin_get_pricelist_lf') }}?location_id=${locId}`;
                    const res = await fetch(url, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    const json = await res.json();
                    if (json.success && json.data) {
                        priceListRaw = json.data;
                        if (json.data.display) {
                            displayPriceListRaw = json.data.display;
                        }

                        // Re-populate Category Filter
                        if (plCatSelect.length && Array.isArray(json.data.categories)) {
                            const curVal = plCatSelect.val();
                            plCatSelect.empty();
                            json.data.categories.forEach(cat => {
                                const opt = new Option(cat, cat);
                                plCatSelect.append(opt);
                            });
                            plCatSelect.append(new Option('Semua Kategori', 'all'));

                            if (json.data.categories.includes(curVal)) {
                                plCatSelect.val(curVal);
                            } else if (json.data.categories.length > 0) {
                                plCatSelect.val(json.data.categories[0]);
                            } else {
                                plCatSelect.val('all');
                            }
                            plCatSelect.trigger('change.select2');
                            plState.category = plCatSelect.val();
                        }

                        // Re-populate Display Product Filter
                        if (plDisplaySelect.length && displayPriceListRaw && Array.isArray(
                                displayPriceListRaw.products)) {
                            const curDpVal = plDisplaySelect.val();
                            plDisplaySelect.empty();
                            plDisplaySelect.append(new Option('Semua Produk', 'all'));
                            displayPriceListRaw.products.forEach(dp => {
                                const opt = new Option(dp, dp);
                                plDisplaySelect.append(opt);
                            });
                            if (displayPriceListRaw.products.includes(curDpVal)) {
                                plDisplaySelect.val(curDpVal);
                            } else {
                                plDisplaySelect.val('all');
                            }
                            plDisplaySelect.trigger('change.select2');
                            plState.displayProduct = plDisplaySelect.val();
                        }

                        renderPriceList();
                    }
                } catch (err) {
                    console.error('Gagal mengambil price list Large Format untuk lokasi terpilih:',
                        err);
                }
            });

            // =====================================================
            // CETAKIA INTEGRATION: TAX (PPN 11%) & QUOTATION DISPATCH
            // =====================================================
            function calculateTaxAndTotal() {
                renderLfGlobalQuoteTotals();
                const isTaxEnabled = $('#tax_enabled_check').is(':checked');
                const quotationItems = getLfQuotationItems();
                const quotationTotals = getLfQuotationTotals(quotationItems);

                if (isTaxEnabled && quotationItems.length > 0) {
                    $('#liveTaxDetailsRow').stop(true, true).slideDown(150);
                    $('#liveTaxBaseAmount').text(formatRupiah(quotationTotals.dpp));
                    $('#liveTaxPpnRow').show();
                    $('#liveTaxAmountVal').text('+ ' + formatRupiah(quotationTotals.taxAmount));
                } else {
                    $('#liveTaxDetailsRow').stop(true, true).slideUp(150);
                }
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
                    container.style.cssText =
                        'position: fixed; top: 24px; right: 24px; z-index: 9999999; display: flex; flex-direction: column; gap: 10px; pointer-events: none;';
                    document.body.appendChild(container);
                }

                const toast = document.createElement('div');
                toast.style.cssText =
                    'display: flex; align-items: center; gap: 12px; min-width: 320px; max-width: 440px; padding: 14px 18px; border-radius: 12px; background: var(--bg-card); color: var(--t-base); border: 1px solid var(--border); box-shadow: 0 16px 36px rgba(0,0,0,0.35); pointer-events: auto; transform: translateX(120%); opacity: 0; transition: transform 0.35s cubic-bezier(0.16,1,0.3,1), opacity 0.3s ease;';

                let iconHtml =
                    '<i class="bi bi-exclamation-triangle-fill" style="color: #f59e0b; font-size: 20px;"></i>';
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
                    setTimeout(() => toast.remove(), 400);
                }, 4500);
            }

            // Variable penampung payload saat membuka modal konfirmasi
            let pendingCetakiaPayload = null;

            // Buka Modal Konfirmasi Kirim Penawaran
            $('#btnSendToCetakia').on('click', function(e) {
                e.preventDefault();

                const items = getLfQuotationItems();
                if (items.length === 0) {
                    showNotificationToast('Perhitungan Belum Siap',
                        'Silakan lengkapi formulir estimasi terlebih dahulu hingga hasil hitungan muncul.',
                        'warning');
                    return;
                }
                if (!hasCompatibleLfQuotationItems(items)) {
                    showNotificationToast(
                        'Lokasi / Profil Harga Berbeda',
                        'Semua item dalam satu quotation harus memakai lokasi dan profil harga yang sama.',
                        'warning'
                    );
                    return;
                }

                const customerId = $('#customer_id').val();
                if (!customerId) {
                    showNotificationToast('Pilih Pelanggan',
                        'Silakan pilih Nama Pelanggan (Cetakia) terlebih dahulu.', 'warning');
                    $('#customer_id').select2('open');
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

                const totals = getLfQuotationTotals(items);
                const totalHpp = items.reduce((sum, item) => sum + (Number(item.totalHpp) || 0), 0);

                const custName = $('#customer_id option:selected').data('name') || 'Pelanggan Terpilih';
                const salesName = $('#cetakia_user_id option:selected').text().trim();
                const termsText = $('#cetakia_terms option:selected').text().trim();

                // Simpan payload untuk dieksekusi dari modal konfirmasi
                pendingCetakiaPayload = {
                    customer_id: customerId,
                    user_id: userId,
                    quotation_date: $('#quotation_date').val() || new Date().toISOString().split('T')[
                        0],
                    quotation_expired: $('#quotation_expired').val() || new Date().toISOString().split(
                        'T')[0],
                    bill_to: billTo,
                    ship_to: shipTo,
                    notes: ($('#customer_notes').val() || '').trim(),
                    terms: parseInt($('#cetakia_terms').val()) || 0,
                    sub_total: totals.subtotal,
                    discount_enabled: totals.discountAmount > 0,
                    discount_type: totals.discountType === 'percentage' ? 'percent' : 'nominal',
                    discount: totals.discountValue,
                    discount_amount: totals.discountAmount,
                    tax_enabled: totals.taxEnabled,
                    tax: totals.taxEnabled ? 11 : 0,
                    tax_amount: totals.taxAmount,
                    pph_enabled: false,
                    pph: 0,
                    pph_amount: 0,
                    grand_total: totals.grandTotal,
                    total_hpp: totalHpp,
                    total_profit: totals.grandTotal - totalHpp,
                    items: items.map(function(item) {
                        const qty = Number(item.qty) || 1;
                        const amount = Number(item.lineAmount) || 0;
                        const discountShare = totals.subtotal > 0 ?
                            totals.discountAmount * amount / totals.subtotal :
                            0;
                        const taxShare = totals.subtotal > 0 ?
                            totals.taxAmount * amount / totals.subtotal :
                            0;
                        const totalHpp = Number(item.totalHpp) || 0;
                        return {
                            type: 'product',
                            item: item.materialName || 'Large Format',
                            category: item.categoryName || 'Large Format',
                            material_name: item.materialName || '',
                            description: item.description,
                            qty,
                            price: amount / qty,
                            unit_id: '019b8a5f-0400-77c0-aeac-3f9eeaed8889',
                            unit_name: 'Pcs',
                            unit_code: 'pcs',
                            amount,
                            total_hpp: totalHpp,
                            profit: Math.round((amount - discountShare + taxShare - totalHpp) *
                                100) / 100,
                            technical_details: item.technicalDetails
                        };
                    }),
                    _display: {
                        customerName: custName,
                        salesName: salesName,
                        grandTotal: totals.grandTotal
                    }
                };

                // Isi data ke modal konfirmasi
                $('#confirmCustomerName').text(custName);
                $('#confirmSalesName').text(salesName);
                $('#confirmItemDesc').text(
                    `${items.length} produk · ${formatNumber(items.reduce((sum, item) => sum + (Number(item.qty) || 0), 0), 0)} pcs`
                );
                $('#confirmTermsText').text(termsText);
                $('#confirmTaxText').text(totals.taxEnabled ? ('PPN 11% (+ ' + formatRupiah(totals
                    .taxAmount) + ')') : 'Non-PPN (0%)');
                $('#confirmGrandTotal').text(formatRupiah(totals.grandTotal));

                // Buka modal konfirmasi interaktif
                $('#modalCetakiaConfirm').addClass('is-open');
            });

            // Tombol Tutup / Batal pada Modal Konfirmasi
            $('#btnCloseConfirmModal, #btnCancelConfirmModal').on('click', function() {
                $('#modalCetakiaConfirm').removeClass('is-open');
            });

            // Eksekusi Pengiriman Saat Tombol "Ya, Kirim Sekarang" Diklik
            $('#btnExecuteSendToCetakia').on('click', function(e) {
                e.preventDefault();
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
                            $('#cetakiaSuccessCode').text(qCode);
                            $('#cetakiaSuccessCustomer').text(disp.customerName || '-');
                            $('#cetakiaSuccessSales').text(disp.salesName || '-');
                            $('#cetakiaSuccessGrandTotal').text(formatRupiah(disp.grandTotal ||
                                0));
                            $('#modalCetakiaSuccess').addClass('is-open');
                            showNotificationToast('Quotation Berhasil!', 'Penawaran ' + qCode +
                                ' telah resmi tercatat di Cetakia (Dev Mode).', 'success');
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
                    navigator.clipboard.writeText(code).then(function() {
                        showNotificationToast('Nomor Disalin!', 'Kode penawaran ' + code +
                            ' telah disalin ke clipboard.', 'success');
                    });
                }
            });

            // Inisialisasi awal render tabel
            renderPriceList();

        });

        $(document).on('wheel', 'input[type="number"]', function() {
            this.blur();
        });
    </script>
@endsection
