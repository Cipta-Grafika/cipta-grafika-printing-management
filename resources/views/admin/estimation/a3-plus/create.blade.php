@extends('admin_master')

@section('contents')
    <style>
        /* Responsive Grid System Konsisten dengan Brosur / Offset */
        .a3plus-estimator-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            width: 100%;
        }

        .a3plus-form-col {
            min-width: 0;
            width: 100%;
        }

        .a3plus-summary-col {
            min-width: 0;
            width: 100%;
        }

        .a3-size-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
            align-items: end;
            gap: 12px;
        }

        .a3-layout-preview-trigger {
            display: block;
            width: 100%;
            padding: 8px;
            color: var(--t-base);
            text-align: left;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 9px;
            cursor: pointer;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .a3-layout-preview-trigger:not(:disabled):hover {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .a3-layout-preview-trigger:disabled {
            cursor: not-allowed;
            opacity: 0.7;
        }

        .a3-layout-preview-canvas {
            display: block;
            width: 100%;
            height: auto;
            border-radius: 5px;
            background: #e2e8f0;
        }

        .a3-layout-preview-trigger-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 7px 2px 1px;
            font-size: 11.5px;
            font-weight: 600;
        }

        .a3-layout-preview-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            margin-top: 12px;
        }

        .a3-layout-preview-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--t-muted);
            font-size: 12px;
        }

        .a3-layout-preview-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .a3-layout-preview-navigation button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .a3-layout-preview-mode-switch {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 14px;
            color: var(--t-muted);
            font-size: 12px;
        }

        .a3-layout-preview-mode-options {
            display: inline-flex;
            gap: 4px;
            padding: 3px;
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .a3-layout-preview-mode-button {
            padding: 6px 10px;
            color: var(--t-muted);
            background: transparent;
            border: 0;
            border-radius: 6px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .a3-layout-preview-mode-button[aria-pressed="true"] {
            color: var(--primary);
            background: var(--bg-card);
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
        }

        .a3-layout-preview-vertical-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .a3-layout-preview-sheet {
            padding: 12px;
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        .a3-layout-preview-sheet-title {
            margin-bottom: 8px;
            color: var(--t-base);
            font-size: 13px;
            font-weight: 700;
        }

        .a3-layout-preview-sheet-image {
            display: grid;
            place-items: center;
            width: 100%;
            aspect-ratio: 3 / 2;
            overflow: hidden;
            background: #e2e8f0;
            border-radius: 7px;
        }

        .a3-layout-preview-sheet-image canvas {
            display: block;
            width: 100%;
            height: 100%;
        }

        .a3-layout-preview-sheet-count {
            margin-top: 8px;
            color: var(--t-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .a3-layout-preview-load-more {
            min-height: 1px;
        }

        @media (max-width: 640px) {
            .a3-size-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .a3-layout-preview-navigation {
                gap: 5px;
            }

            .a3-layout-preview-navigation button {
                padding: 7px 8px;
                font-size: 11px;
            }

            .a3-layout-preview-mode-switch {
                justify-content: space-between;
                gap: 6px;
            }

            .a3-layout-preview-mode-button {
                padding: 6px 8px;
                font-size: 11px;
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

        .card {
            padding: 0 !important;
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

        /* Additional Components Header */
        .additional-components-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }

        .additional-components-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--t-base);
            margin: 0;
        }

        .additional-components-subtitle {
            font-size: 12px;
            color: var(--t-muted);
            margin: 2px 0 0;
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

        .a3plus-matrix-col {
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
                           100% SOLID & OPAQUE ROW HOVER & STICKY CELL BACKGROUNDS
                           (ZERO TRANSPARENCY, ZERO BLEED-THROUGH WHEN SCROLLED)
                        ========================================================= */
        .details-digital-table td.details-digital-col-material,
        .details-digital-table th.details-digital-col-material {
            box-shadow: 3px 0 6px -2px rgba(0, 0, 0, 0.25);
        }

        .details-digital-table td.details-digital-price {
            font-variant-numeric: tabular-nums;
            font-weight: 700;
        }

        .details-digital-table td.details-digital-cost {
            font-variant-numeric: tabular-nums;
        }

        /* 1. Normal State: Sticky Cells & Sticky Headers Must Be 100% Solid Opaque */
        #a3plusPriceListTable thead th {
            background-color: #f1f5f9 !important;
            background-image: none !important;
            color: #1e293b !important;
            z-index: 12 !important;
        }

        :root[data-theme="dark"] #a3plusPriceListTable thead th {
            background-color: #1a2237 !important;
            color: #e2e8f0 !important;
        }

        .details-digital-table thead th.details-digital-sticky,
        #a3plusPriceListTable thead th.details-digital-sticky {
            position: sticky !important;
            z-index: 25 !important;
        }

        .details-digital-table tbody td.details-digital-sticky {
            position: sticky !important;
            z-index: 5 !important;
            background-color: #141b2d !important;
        }

        :root[data-theme="light"] .details-digital-table tbody td.details-digital-sticky {
            background-color: #ffffff !important;
        }

        /* 2. Hover State: 100% Solid Opaque Hover for Entire Row */
        .details-digital-table tbody tr:hover td {
            background-color: #1c2538 !important;
            background-image: none !important;
        }

        :root[data-theme="light"] .details-digital-table tbody tr:hover td {
            background-color: #f1f5f9 !important;
            background-image: none !important;
        }

        /* 3. Hover State for Sticky Cells: 100% Solid Opaque (No Scrolled Text Bleed-Through) */
        .details-digital-table tbody tr:hover td.details-digital-sticky {
            background-color: #1c2538 !important;
            background-image: none !important;
        }

        :root[data-theme="light"] .details-digital-table tbody tr:hover td.details-digital-sticky {
            background-color: #f1f5f9 !important;
            background-image: none !important;
        }

        /* Table Column Group Headers (100% Solid & Selaras dengan Background Tbody Light/Dark) */
        #a3plusPriceListTable thead th.details-digital-group--general_single,
        #a3plusPriceListTable thead th.details-digital-group--general_double {
            background-color: #fef5e7 !important;
            background-image: none !important;
            color: #92400e !important;
            font-weight: 700;
            border-bottom: 1px solid var(--border) !important;
        }

        #a3plusPriceListTable thead th.details-digital-group--division_single,
        #a3plusPriceListTable thead th.details-digital-group--division_double {
            background-color: #e7f8f2 !important;
            background-image: none !important;
            color: #065f46 !important;
            font-weight: 700;
            border-bottom: 1px solid var(--border) !important;
        }

        :root[data-theme="dark"] #a3plusPriceListTable thead th.details-digital-group--general_single,
        :root[data-theme="dark"] #a3plusPriceListTable thead th.details-digital-group--general_double {
            background-color: #2b282a !important;
            background-image: none !important;
            color: #fbbf24 !important;
            border-bottom: 1px solid var(--border) !important;
        }

        :root[data-theme="dark"] #a3plusPriceListTable thead th.details-digital-group--division_single,
        :root[data-theme="dark"] #a3plusPriceListTable thead th.details-digital-group--division_double {
            background-color: #142b35 !important;
            background-image: none !important;
            color: #34d399 !important;
            border-bottom: 1px solid var(--border) !important;
        }

        /* Markup Pill Styling - Amber / Gold for General, Emerald / Mint for Division */
        .markup-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2px 7px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.25;
            font-variant-numeric: tabular-nums;
            letter-spacing: 0.02em;
        }

        /* Light Theme: Amber for General, Emerald for Division */
        .markup-pill--general {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .markup-pill--division {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        /* Dark Theme: Vibrant Amber for General, Emerald for Division */
        :root[data-theme="dark"] .markup-pill--general {
            background: rgba(245, 158, 11, 0.2);
            color: #fde68a;
            border: 1px solid rgba(245, 158, 11, 0.45);
        }

        :root[data-theme="dark"] .markup-pill--division {
            background: rgba(16, 185, 129, 0.2);
            color: #a7f3d0;
            border: 1px solid rgba(16, 185, 129, 0.45);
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

        /* Scope Tab Switcher: Cetak Lembaran vs Paket Display */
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
                           SOLID, OPAQUE & PERFECTLY ALIGNED DISPLAY PRICE LIST TABLE (ZERO OVERLAP)
                        ========================================================= */
        #displayPriceListTable {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            width: max-content;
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

        /* Amber Headers for Harga Umum */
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

        /* Violet Headers for Harga Divisi */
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
        #displayPriceListTable tbody td.col-display-gen {
            color: #fbbf24 !important;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        :root[data-theme="light"] #displayPriceListTable tbody td.col-display-gen {
            color: #b45309 !important;
        }

        #displayPriceListTable tbody td.col-display-div {
            color: #c4b5fd !important;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        :root[data-theme="light"] #displayPriceListTable tbody td.col-display-div {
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
            min-width: 320px;
            text-align: left;
            box-shadow: 3px 0 6px -2px rgba(0, 0, 0, 0.25);
        }

        #displayPriceListTable thead th.details-digital-sticky {
            z-index: 20 !important;
        }

        #displayPriceListTable tbody td.details-digital-sticky {
            position: sticky !important;
            z-index: 5 !important;
            background-color: var(--bg-card) !important;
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

        /* Type Badges & Tags */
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

        /* RESPONSIVE MEDIA QUERIES FOR PRICE LIST MATRIX */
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

        @media (min-width: 1024px) {
            .a3plus-estimator-grid {
                grid-template-columns: 1.25fr 1fr;
                gap: 24px;
                align-items: start;
            }

            .a3plus-sticky-card {
                position: sticky;
                top: 20px;
            }
        }

        /* Selling Price Box */
        .selling-price-box {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.08) 0%, rgba(37, 99, 235, 0.02) 100%);
            border: 1.5px solid rgba(37, 99, 235, 0.28);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 20px;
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

        /* Breakdown Row */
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
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.08) 0%, rgba(16, 185, 129, 0.02) 100%);
            border-color: rgba(16, 185, 129, 0.3);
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

            .additional-components-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .additional-components-head .btn {
                width: 100%;
                max-width: none !important;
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
            #modalA3plusTechnical {
                display: none !important;
            }

            #modalA3plusQuotation.modal-overlay {
                display: block !important;
                position: static !important;
                background: transparent !important;
                padding: 0 !important;
                opacity: 1 !important;
                visibility: visible !important;
                backdrop-filter: none !important;
            }

            #modalA3plusQuotation .modal-head-custom,
            #modalA3plusQuotation .modal-foot-custom {
                display: none !important;
            }

            #modalA3plusQuotation .modal-content-custom {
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
            animation: a3spin 1s linear infinite;
        }

        @keyframes a3spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* =========================================================
                           MULTI-ITEM QUOTATION QUEUE (DARK & LIGHT + RESPONSIVE)
                        ========================================================== */
        .quote-queue-trigger-wrap {
            margin: 14px 0 16px;
        }

        .btn-add-quote-item {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary);
            border: 1.5px dashed rgba(37, 99, 235, 0.45);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-add-quote-item:hover {
            background: var(--primary);
            color: #ffffff;
            border-style: solid;
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.24);
            transform: translateY(-1px);
        }

        .quote-queue-trigger-hint {
            display: block;
            margin-top: 6px;
            font-size: 11px;
            color: var(--t-muted);
            text-align: center;
            line-height: 1.4;
        }

        .quote-queue-card {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 16px;
        }

        .quote-queue-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed var(--border);
        }

        .quote-queue-title-group {
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
            flex: 1 1 auto;
        }

        .quote-queue-title {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--t-base);
            margin: 0;
            white-space: nowrap;
        }

        .quote-queue-count-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            background: rgba(37, 99, 235, 0.14);
            color: var(--primary);
            border: 1px solid rgba(37, 99, 235, 0.28);
            white-space: nowrap;
        }

        .btn-clear-queue {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            background: transparent;
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.35);
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .btn-clear-queue:hover {
            background: rgba(239, 68, 68, 0.12);
            border-color: #ef4444;
        }

        .quote-queue-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 260px;
            overflow-y: auto;
            padding-right: 2px;
        }

        .quote-queue-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 10px 11px;
            transition: border-color 0.15s ease;
        }

        .quote-queue-item:hover {
            border-color: rgba(37, 99, 235, 0.35);
        }

        .quote-queue-item-main {
            flex: 1;
            min-width: 0;
        }

        .quote-queue-item-top {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 3px;
        }

        .quote-queue-item-idx {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 20px;
            padding: 0 5px;
            border-radius: 5px;
            font-size: 10.5px;
            font-weight: 700;
            background: rgba(37, 99, 235, 0.14);
            color: var(--primary);
        }

        .quote-queue-item-name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--t-base);
            overflow-wrap: anywhere;
        }

        .quote-queue-item-meta {
            font-size: 11px;
            color: var(--t-muted);
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .quote-queue-item-side {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
            flex-shrink: 0;
        }

        .quote-queue-item-price {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--primary);
            white-space: nowrap;
        }

        .btn-remove-queue-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--bg-muted);
            color: var(--t-muted);
            cursor: pointer;
            font-size: 12px;
            transition: all 0.15s ease;
        }

        .btn-remove-queue-item:hover {
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.45);
            background: rgba(239, 68, 68, 0.12);
        }

        .quote-queue-totals {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed var(--border);
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 12px;
        }

        .quote-queue-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            color: var(--t-muted);
        }

        .quote-queue-total-row strong {
            color: var(--t-base);
        }

        .quote-queue-grand-row {
            margin-top: 4px;
            padding-top: 8px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 8px;
        }

        .quote-queue-grand-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--t-base);
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .quote-queue-grand-val {
            font-size: 17px;
            font-weight: 800;
            color: #10b981;
        }

        .confirm-items-scroll {
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: 140px;
            overflow-y: auto;
            text-align: left;
            margin-top: 6px;
        }

        .confirm-item-chip {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 7px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            font-size: 12px;
        }

        .confirm-item-chip-name {
            color: var(--t-base);
            font-weight: 600;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .confirm-item-chip-val {
            color: var(--primary);
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
        }

        @media (max-width: 640px) {
            .quote-queue-item {
                flex-direction: column;
                gap: 8px;
            }

            .quote-queue-item-side {
                width: 100%;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding-top: 6px;
                border-top: 1px dashed var(--border);
            }

            .quote-queue-grand-row {
                flex-direction: column;
                gap: 2px;
            }
        }

        /* Global Discount & Tax Controls inside Final Summary */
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
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--t-muted);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .global-discount-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .global-discount-pill {
            position: relative;
            cursor: pointer;
            margin: 0;
            flex: 1 1 auto;
            min-width: max-content;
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
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg-muted);
            color: var(--t-muted);
            font-size: 11.5px;
            font-weight: 600;
            transition: all 0.15s ease;
            text-align: center;
            user-select: none;
            white-space: nowrap;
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

        .global-discount-input-group {
            display: flex;
            align-items: stretch;
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            background: var(--bg-muted);
            transition: border-color 0.15s ease;
        }

        .global-discount-input-group:focus-within {
            border-color: var(--primary);
        }

        .global-discount-input-group .input {
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 7px 10px;
            font-size: 13px;
            font-weight: 600;
            flex: 1;
            min-width: 0;
        }

        .global-discount-unit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 11px;
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            background: rgba(37, 99, 235, 0.1);
            border-left: 1px solid var(--border);
            white-space: nowrap;
        }

        @media (max-width: 420px) {
            .global-discount-pills {
                grid-template-columns: 1fr;
            }

            .confirm-modal-actions {
                flex-direction: column-reverse;
            }

            .confirm-modal-actions .btn {
                width: 100%;
                flex: none !important;
            }
        }

        @media (max-width: 640px) {
            .modal-overlay {
                padding: 12px !important;
            }

            .confirm-modal-body,
            #printableEstimationArea,
            .tech-modal-body {
                padding: 16px !important;
            }
        }

        .modal-table-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .modal-table-scroll .printable-table {
            min-width: 520px;
        }

        #liveEmptyState.is-compact {
            padding: 16px 14px !important;
            margin-bottom: 14px;
            border-radius: 10px;
            border: 1px dashed var(--border);
            background: var(--bg-muted);
        }

        #liveEmptyState.is-compact .live-empty-icon {
            width: 38px !important;
            height: 38px !important;
            margin: 0 auto 8px !important;
            font-size: 18px !important;
            border-radius: 10px !important;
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
                            ESTIMASI PRODUKSI DIGITAL PRINT A3+
                        </span>
                        <h1 class="hero-title" style="margin: 6px 0 8px;">
                            Buat Estimasi Digital Print A3+
                        </h1>
                        <p class="hero-sub" style="margin: 0;">
                            Kalkulasi cepat dan akurat cetak lembaran A3+ (Brosur, Kartu Nama, Flyer, Sertifikat, Display)
                            dengan simulasi biaya bahan, klik mesin, laminasi, dan potong.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('admin_home') }}" class="btn-back-header">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </section>

                <div class="a3plus-estimator-grid">

                    {{-- =========================================================
                        KOLOM KIRI: FORM ESTIMASI DIGITAL PRINT A3+
                    ========================================================== --}}
                    <div class="a3plus-form-col">
                        {{-- FORM ESTIMASI A3+ --}}
                        <form action="{{ route('admin_store_a3plus') }}" method="POST" id="a3PlusEstimationForm">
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
                                            <p class="form-module-subtitle">Cabang operasional, level harga, sales PIC, dan
                                                data pelanggan penawaran.</p>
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
                                                @foreach ($locations ?? [] as $location)
                                                    <option value="{{ $location->id }}"
                                                        {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                                        {{ $location->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        {{-- Pilihan Harga / Pricing Profile --}}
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
                                                Nama Pelanggan / Perusahaan (Cetakia) <span style="color: #ef4444;">*</span>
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
                                            <button type="button" id="btn_copy_bill_to_a3" class="btn-copy-address"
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
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-a3"
                                                        data-days="3" title="Berlaku 3 Hari">+3 Hr</button>
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-a3"
                                                        data-days="7" title="Berlaku 7 Hari">+7 Hr</button>
                                                    <button type="button" class="quote-preset-btn btn-expire-preset-a3"
                                                        data-days="14" title="Berlaku 14 Hari">+14 Hr</button>
                                                    <button type="button"
                                                        class="quote-preset-btn btn-expire-preset-a3 active"
                                                        data-days="30" title="Berlaku 30 Hari">+30 Hr</button>
                                                </div>
                                            </div>
                                            <input type="date" id="quotation_expired" name="quotation_expired"
                                                class="input" value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                                        </div>
                                    </div>

                                    {{-- Catatan Produksi / Penawaran --}}
                                    <div class="field" style="margin-bottom: 0;">
                                        <label class="field-label" for="customer_notes">
                                            Catatan Khusus Penawaran / Produksi <span
                                                style="font-weight: 400; color: var(--t-muted); font-size: 11.5px;">(Opsional)</span>
                                        </label>
                                        <input type="text" id="customer_notes" name="customer_notes" class="input"
                                            placeholder="Contoh: Packing per 100 pcs plastik mika, cetak prioritas...">
                                    </div>
                                </div>
                            </section>

                            {{-- =========================================================
                                2. PILIHAN KERTAS & SPESIFIKASI CETAK
                            ========================================================== --}}
                            <section class="card form-module-card">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">2</div>
                                        <div>
                                            <h3 class="form-module-title">Pilihan Kertas &amp; Spesifikasi Cetak</h3>
                                            <p class="form-module-subtitle">Kategori material, jenis kertas / stiker, mode
                                                warna, dan ukuran produk.</p>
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
                                                @foreach ($categories ?? [] as $category)
                                                    <option value="{{ $category->id }}"
                                                        data-name="{{ strtolower(trim($category->name)) }}"
                                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="field-help" id="categoryHelp">Pilih kategori untuk memfilter
                                                material
                                                atau produk.</small>
                                        </div>

                                        {{-- Warna Cetak --}}
                                        <div class="field" id="printColorField" style="margin-bottom: 20px;">
                                            <label class="field-label" for="print_color">
                                                Warna Cetak
                                                <span class="req">*</span>
                                            </label>

                                            <select id="print_color" name="print_color" class="select select2" required>
                                                <option value="fc" selected>Full Color (FC)</option>
                                                <option value="bw">Hitam Putih (B/W)</option>
                                            </select>
                                            <small class="field-help">Pilih mode warna cetak.</small>
                                        </div>
                                    </div>

                                    <div class="form-grid">
                                        {{-- Material A3+ / Komponen Display --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="material_id">
                                                <span id="materialLabelText">Material Kertas / Stiker</span>
                                                <span class="req">*</span>
                                            </label>

                                            <select name="material_id" id="material_id" class="select select2" required>
                                                <option value="">Pilih Lokasi &amp; Kategori terlebih dahulu</option>
                                            </select>
                                            <small class="field-help" id="materialHelp">
                                                Material akan ditampilkan otomatis berdasarkan Lokasi, Kategori, dan Warna
                                                Cetak.
                                            </small>

                                            {{-- Info Ringkas HPP Material dari Master --}}
                                            <div id="materialMasterInfo"
                                                style="display: none; font-size: 11.5px; color: #3b82f6; margin-top: 6px; padding: 6px 10px;  background: rgba(59, 130, 246, 0.14); border-radius: 6px;">
                                                <span>Paper Cost: <strong id="infoPaperCost">Rp 0</strong></span> &middot;
                                                <span>Biaya 1 Sisi: <strong id="infoSingleCost">Rp 0</strong></span>
                                                &middot;
                                                <span>Biaya 2 Sisi: <strong id="infoDoubleCost">Rp 0</strong></span>
                                            </div>
                                        </div>

                                        {{-- Sisi Cetak --}}
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="print_side">
                                                Sisi Cetak
                                                <span class="req">*</span>
                                            </label>

                                            <select id="print_side" name="print_side" class="select select2" required>
                                                <option value="1" selected>1 Sisi</option>
                                                <option value="2">2 Sisi (Bolak-Balik)</option>
                                            </select>
                                            <small class="field-help">Pilih cetak 1 sisi atau 2 sisi bolak-balik.</small>
                                        </div>
                                    </div>

                                    {{-- Mode Produksi (Layout vs Direct Sheet - Khusus Non-Display) --}}
                                    <div class="form-grid" id="productionModeWrapper">
                                        <div class="field" style="margin-bottom: 20px;">
                                            <label class="field-label" for="production_mode">
                                                Mode Produksi
                                                <span class="req">*</span>
                                            </label>

                                            <select id="production_mode" name="production_mode" class="select select2"
                                                required>
                                                <option value="layout" selected>Hitung Layout (Hitung Muat per Lembar A3+)
                                                </option>
                                                <option value="direct">Cetak Langsung per Lembar (Direct Sheet)</option>
                                            </select>
                                            <small class="field-help" id="productionModeHelp">
                                                Mode layout otomatis menghitung berapa objek produk jadi yang muat di lembar
                                                A3+.
                                            </small>
                                        </div>
                                    </div>

                                    {{-- CONTAINER MODE DISPLAY (KHUSUS DISPLAY) --}}
                                    <div id="displayFieldsContainer" style="display: none;">
                                        <div class="form-grid">
                                            <div class="field" style="margin-bottom: 20px;">
                                                <label class="field-label" for="display_qty">
                                                    Jumlah Paket (Box)
                                                    <span class="req">*</span>
                                                </label>
                                                <div class="input-suffix">
                                                    <input id="display_qty" class="input" type="number" min="1"
                                                        step="1" placeholder="Contoh: 1" value="1">
                                                </div>
                                                <small class="field-help" id="displayQtyHelp">1 Paket = 100 pcs (Kebutuhan
                                                    Cetak: 4 Lembar A3+).</small>
                                            </div>
                                            <div class="field" style="margin-bottom: 20px;">
                                                <label class="field-label">Informasi Produk Display</label>
                                                <div
                                                    style="padding: 10px 14px; border-radius: 8px; background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.2); font-size: 13px; color: #1e40af;">
                                                    <i class="bi bi-box-seam me-1"></i>
                                                    <span id="displayPackageSummary">Paket display siap cetak lengkap
                                                        dengan
                                                        Box KN dan Finishing Die Cut.</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- CONTAINER MODE HITUNG LAYOUT (DEFAULT) --}}
                                    <div id="layoutFieldsContainer">
                                        <div id="layoutSizeRows">
                                            <div class="a3-size-row" data-size-row data-primary-size-row>
                                                <div class="field" style="margin-bottom: 12px;">
                                                    <label class="field-label" for="length">Panjang Jadi (cm) <span
                                                            class="req">*</span></label>
                                                    <div class="input-suffix">
                                                        <input id="length" name="length" class="input"
                                                            type="number" min="0.1" step="0.1"
                                                            inputmode="decimal" placeholder="Contoh: 9"
                                                            value="{{ old('length') }}" data-size-length>
                                                    </div>
                                                </div>
                                                <div class="field" style="margin-bottom: 12px;">
                                                    <label class="field-label" for="width">Lebar Jadi (cm) <span
                                                            class="req">*</span></label>
                                                    <div class="input-suffix">
                                                        <input id="width" name="width" class="input"
                                                            type="number" min="0.1" step="0.1"
                                                            inputmode="decimal" placeholder="Contoh: 5.5"
                                                            value="{{ old('width') }}" data-size-width>
                                                    </div>
                                                </div>
                                                <div class="field" style="margin-bottom: 12px;">
                                                    <label class="field-label" for="qty">Jumlah Produk Jadi (pcs)
                                                        <span class="req">*</span></label>
                                                    <div class="input-suffix">
                                                        <input id="qty" name="qty" class="input"
                                                            type="number" min="1" step="1"
                                                            inputmode="numeric" placeholder="Contoh: 500"
                                                            value="{{ old('qty') }}" data-size-qty>
                                                    </div>
                                                </div>
                                                <div></div>
                                            </div>
                                        </div>

                                        <button type="button" id="btnAddA3SizeRow" class="btn"
                                            style="margin: 0 0 16px; padding: 8px 12px; display: inline-flex; align-items: center; gap: 7px; color: var(--primary); background: rgba(59,130,246,.08); border: 1px dashed rgba(59,130,246,.45);">
                                            <i class="bi bi-plus-circle"></i> Tambah Ukuran
                                        </button>

                                        <div class="form-grid">
                                            <div class="field" style="margin-bottom: 20px;">
                                                <label class="field-label">Preview Layout</label>
                                                <button type="button" id="btnOpenA3LayoutPreview"
                                                    class="a3-layout-preview-trigger" disabled aria-haspopup="dialog"
                                                    aria-controls="modalA3LayoutPreview">
                                                    <canvas id="a3LayoutPreviewThumbnail" class="a3-layout-preview-canvas"
                                                        width="1200" height="800" aria-hidden="true"></canvas>
                                                    <span class="a3-layout-preview-trigger-label">
                                                        <span id="a3LayoutPreviewTriggerLabel">Lengkapi ukuran untuk
                                                            melihat preview</span>
                                                        <i class="bi bi-arrows-angle-expand" aria-hidden="true"></i>
                                                    </span>
                                                </button>
                                                <small class="field-help" id="a3LayoutPreviewHint">Preview contoh susunan
                                                    pada lembar pertama akan tampil setelah kalkulasi selesai.</small>
                                            </div>
                                            <div class="field" style="margin-bottom: 20px;">
                                                <label class="field-label">Hasil Imposisi Lembar</label>
                                                <div class="estimation-info"
                                                    style="border: 1px solid var(--border); border-radius: 8px; padding: 10px 14px; background: rgba(0,0,0,0.02);">
                                                    <div
                                                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                                        <span
                                                            style="font-size: 12px; color: var(--text-muted, #64748b);">Muat
                                                            per Lembar:</span>
                                                        <strong id="layoutUpCount" style="font-size: 14px;">—</strong>
                                                    </div>
                                                    <div
                                                        style="display: flex; justify-content: space-between; align-items: center;">
                                                        <span
                                                            style="font-size: 12px; color: var(--text-muted, #64748b);">Kebutuhan
                                                            Lembar A3+:</span>
                                                        <strong id="layoutTotalSheets"
                                                            style="font-size: 14px; color: var(--primary, #1e3a8a);">—</strong>
                                                    </div>
                                                </div>
                                                <small class="field-help" id="impositionNotes">Dihitung otomatis
                                                    berdasarkan ukuran lembar A3+ (31.5 × 47.5 cm area cetak).</small>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- CONTAINER MODE CETAK LANGSUNG (DIRECT SHEET) --}}
                                    <div id="directSheetFieldsContainer" style="display: none;">
                                        <div class="form-grid">
                                            {{-- Ukuran Lembar --}}
                                            <div class="field" style="margin-bottom: 20px;">
                                                <label class="field-label" for="sheet_size_id">
                                                    Ukuran Lembar A3+
                                                    <span class="req">*</span>
                                                </label>
                                                <select id="sheet_size_id" name="sheet_size_id" class="select select2">
                                                    <option value="standard" selected>A3+ Standar (32.5 × 48.5 cm)</option>
                                                    <option value="custom">Ukuran Khusus</option>
                                                </select>
                                            </div>

                                            {{-- Jumlah Lembar Cetak --}}
                                            <div class="field" style="margin-bottom: 20px;">
                                                <label class="field-label" for="sheet_qty">
                                                    Jumlah Lembar Cetak
                                                    <span class="req">*</span>
                                                </label>
                                                <div class="input-suffix">
                                                    <input id="sheet_qty" name="sheet_qty" class="input" type="number"
                                                        min="1" step="1" inputmode="numeric"
                                                        placeholder="Contoh: 100" value="{{ old('sheet_qty') }}">
                                                </div>
                                                <small class="field-help">Langsung cetak per lembar tanpa pemotongan
                                                    n-up.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            {{-- =========================================================
                            3. FINISHING & KOMPONEN TAMBAHAN
                        ========================================================== --}}
                            <section class="card form-module-card" id="finishingSectionCard">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">3</div>
                                        <div>
                                            <h3 class="form-module-title">Finishing &amp; Komponen Tambahan</h3>
                                            <p class="form-module-subtitle">Laminasi pelindung, pemotongan mesin, dan
                                                aksesoris / komponen pelengkap.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">
                                    <div id="finishingSection">

                                        <div class="form-grid">
                                            {{-- Laminasi --}}
                                            <div class="field" style="margin-bottom: 20px;">
                                                <label class="field-label" for="lamination_type">
                                                    Finishing Laminasi
                                                </label>

                                                <select id="lamination_type" name="lamination_type"
                                                    class="select select2">
                                                    <option value="none" selected>Tanpa Laminasi</option>
                                                    @foreach ($laminations ?? [] as $lam)
                                                        <option value="{{ $lam->id }}_1"
                                                            data-lamination-id="{{ $lam->id }}" data-side="1"
                                                            data-paper-cost="{{ $lam->paper_cost ?? 0 }}"
                                                            data-click-cost="{{ $lam->click_cost ?? 0 }}"
                                                            data-cost="{{ $lam->single_print_cost ?? 0 }}">
                                                            {{ $lam->name }} (1 Sisi)
                                                        </option>
                                                        <option value="{{ $lam->id }}_2"
                                                            data-lamination-id="{{ $lam->id }}" data-side="2"
                                                            data-paper-cost="{{ $lam->paper_cost ?? 0 }}"
                                                            data-click-cost="{{ $lam->click_cost ?? 0 }}"
                                                            data-cost="{{ $lam->double_print_cost ?? 0 }}">
                                                            {{ $lam->name }} (2 Sisi)
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="field-help" id="laminationHelp">
                                                    Pilihan laminasi aktif dari Master Biaya Produksi Laminasi Digital Print
                                                    A3+.
                                                </small>

                                                {{-- Info Ringkas HPP Laminasi dari Master --}}
                                                <div id="laminationMasterInfo"
                                                    style="display: none; font-size: 11.5px; color: rgb(59, 130, 246); margin-top: 6px; padding: 6px 10px; background: rgba(59, 130, 246, 0.14); border-radius: 6px;">
                                                    <span>Biaya Dasar Laminasi: <strong id="infoLaminationCost">Rp
                                                            0</strong>
                                                        /lbr</span>
                                                </div>
                                            </div>

                                            {{-- Cutting / Potong --}}
                                            <div class="field" style="margin-bottom: 20px;">
                                                <label class="field-label" for="cutting_type">
                                                    Finishing Cutting / Potong
                                                </label>

                                                <select id="cutting_type" name="cutting_type" class="select select2">
                                                    <option value="none" data-gap-cm="0"
                                                        data-cutting-label="Tanpa Cutting" selected>Tanpa Cutting / Tanpa
                                                        Potong</option>
                                                    @foreach ($cuttings ?? [] as $cut)
                                                        @php
                                                            $desc = '';
                                                            $lowerName = strtolower(trim($cut->name));
                                                            $isPotong = $lowerName === 'potong';
                                                            if ($isPotong) {
                                                                $desc = ' Lurus (Guillotine)';
                                                            } elseif (str_contains($lowerName, 'kiss')) {
                                                                $desc = ' (Cutting Sticker Setengah Putus)';
                                                            } elseif (str_contains($lowerName, 'die')) {
                                                                $desc = ' (Cutting Sticker Putus)';
                                                            } elseif (str_contains($lowerName, 'perforasi')) {
                                                                $desc = ' (Garis Cacah)';
                                                            }
                                                            $val = $isPotong ? 'potong' : $cut->id;
                                                            $gapCm = $isPotong
                                                                ? 0.0
                                                                : \App\Support\A3PlusImposition::gapCmFromName(
                                                                    $cut->name,
                                                                );
                                                        @endphp
                                                        <option value="{{ $val }}"
                                                            data-gap-cm="{{ $gapCm }}"
                                                            data-cutting-label="{{ $cut->name }}"
                                                            {{ old('cutting_type') == $val ? 'selected' : '' }}>
                                                            {{ $cut->name }}{{ $desc }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="field-help" id="cuttingHelpText">
                                                    Pilihan jasa potong aktif dari Master Biaya Produksi Finishing Jasa
                                                    Potong.
                                                </small>

                                                {{-- Info Ringkas HPP Cutting dari Master --}}
                                                <div id="cuttingMasterInfo"
                                                    style="display: none; font-size: 11.5px; color: rgb(16, 185, 129); margin-top: 6px; padding: 6px 10px; background: rgba(16, 185, 129, 0.14); border-radius: 6px;">
                                                    <span>HPP Mesin Cutting: <strong>Rp 1.000</strong> /lbr</span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Opsi Potong Override (Hanya muncul jika Potong dipilih) --}}
                                        <div class="form-grid" id="potongOverrideContainer" style="display: none;">
                                            <div class="field" style="margin-bottom: 20px;">
                                                <label class="field-label" for="potong_size_override">
                                                    Kategori Ukuran Potong
                                                </label>
                                                <select id="potong_size_override" name="potong_size_override"
                                                    class="select select2">
                                                    <option value="" selected>Otomatis (Berdasarkan Luas Ukuran Jadi)
                                                    </option>
                                                    <option value="A3">A3 (Besar / 29.7 × 42 cm)</option>
                                                    <option value="A4">A4 (Standar / 21 × 29.7 cm)</option>
                                                    <option value="A5">A5 (Sedang / 14.8 × 21 cm)</option>
                                                    <option value="<=A6">≤ A6 (Kecil / Kartu Nama)</option>
                                                </select>
                                                <small class="field-help" id="potongOverrideHelp">
                                                    Biaya potong dihitung per batch produksi berdasarkan tarif ongkos potong
                                                    minimal
                                                    dari master data.
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Notice Finishing untuk Display --}}
                                    <div id="displayFinishingNotice" style="display: none; margin-bottom: 20px;">
                                        <div
                                            style="padding: 14px 18px; border-radius: 8px; background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); font-size: 13.5px; color: #065f46;">
                                            <i class="bi bi-check-circle-fill me-2 text-success"></i>
                                            <strong>Finishing Otomatis:</strong> Ongkos Die Cut dan Box KN sudah otomatis
                                            diperhitungkan ke dalam paket Display.
                                        </div>
                                    </div>

                                    <div class="form-module-divider"></div>

                                    {{-- Komponen Tambahan --}}
                                    <div class="additional-components-section">
                                        <div class="additional-components-head">
                                            <div>
                                                <h4 class="additional-components-title">Komponen Tambahan / Jasa</h4>
                                                <p class="additional-components-subtitle">
                                                    Tambahkan komponen tambahan / jasa khusus yang digunakan dalam estimasi
                                                    (opsional).
                                                </p>
                                            </div>

                                            <button type="button" class="btn btn--primary"
                                                id="addAdditionalComponentButton" style="max-width: 220px;">
                                                <i class="bi bi-plus-lg"></i> Tambah Komponen
                                            </button>
                                        </div>

                                        <div id="additionalComponentsContainer">
                                            {{-- Komponen tambahan akan digenerate via JavaScript --}}
                                        </div>
                                    </div>
                                </div>
                            </section>

                            {{-- =========================================================
                        4. ESTIMASI WAKTU & AKSI FORMULIR
                    ========================================================== --}}
                            <section class="card form-module-card" style="margin-bottom: 24px;">
                                <div class="form-module-card-head">
                                    <div class="form-module-head-left">
                                        <div class="form-module-step-badge">4</div>
                                        <div>
                                            <h3 class="form-module-title">Estimasi Waktu &amp; Aksi</h3>
                                            <p class="form-module-subtitle">Estimasi durasi hari kerja pengerjaan
                                                (pengaturan Diskon &amp; PPN 11% berada di ringkasan penawaran kanan).</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-module-card-body">
                                    <div class="form-grid">
                                        {{-- Estimasi Waktu (Lead Time) --}}
                                        <div class="field" style="margin-bottom: 4px;">
                                            <label class="field-label" for="estimation_time">
                                                Estimasi Waktu Pengerjaan (Hari Kerja)
                                                <span class="req">*</span>
                                            </label>

                                            <div class="input-suffix">
                                                <input id="estimation_time" name="estimation_time" class="input"
                                                    type="number" min="1" step="1" inputmode="numeric"
                                                    placeholder="Contoh: 1" value="{{ old('estimation_time', 1) }}"
                                                    required>
                                            </div>
                                            <small class="field-help">Ditampilkan pada ringkasan penawaran
                                                pelanggan.</small>
                                        </div>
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
                    KOLOM KANAN: STICKY LIVE SUMMARY (KONSISTEN DENGAN BROSUR)
                ========================================================== --}}
                    <div class="a3plus-summary-col">
                        <section class="card a3plus-sticky-card">

                            {{-- CARD HEAD DENGAN GRADASI BIRU KHAS DIGITAL PRINT A3+ --}}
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
                                            Ringkasan Estimasi Digital A3+
                                        </h2>
                                    </div>
                                    <span id="livePriceTypeBadge" class="badge mp-status-badge">
                                        Harga Umum
                                    </span>
                                </div>
                            </div>

                            <div style="padding: 20px;">
                                {{-- INITIAL PLACEHOLDER (KETIKA BELUM ADA DATA LENGKAP) --}}
                                <div id="liveEmptyState"
                                    style="text-align: center; padding: 36px 16px; color: var(--t-muted);">
                                    <div class="live-empty-icon"
                                        style="width: 54px; height: 54px; margin: 0 auto 14px; border-radius: 14px; background: rgba(59, 130, 246, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                        <i class="bi bi-calculator"></i>
                                    </div>
                                    <h4 id="liveEmptyTitle"
                                        style="font-size: 15px; font-weight: 700; color: var(--t-base); margin: 0 0 6px;">
                                        Kalkulasi Otomatis Siap</h4>
                                    <p id="liveEmptyDesc" style="font-size: 12.5px; margin: 0; line-height: 1.5;">
                                        Silakan lengkapi pilihan <strong>Material</strong> dan <strong>Kuantiti</strong>
                                        cetak untuk melihat kalkulasi harga real-time.
                                    </p>
                                </div>

                                {{-- ACTIVE RESULT CONTAINER --}}
                                <div id="liveResultContainer" style="display: none;">

                                    {{-- HIGHLIGHT TOTAL HARGA JUAL --}}
                                    <div class="selling-price-box">
                                        <div class="selling-price-box-label"
                                            style="display: flex; justify-content: space-between; align-items: center;">
                                            <span id="liveSellingPriceLabel">Total Rekomendasi Harga Jual</span>
                                            <span id="liveCalcSpinner"
                                                style="display: none; font-size: 11px; color: var(--primary); text-transform: none; font-weight: 600;">
                                                <i class="bi bi-arrow-repeat spin"></i> Menghitung...
                                            </span>
                                        </div>

                                        {{-- Info Diskon (Khusus Mode 1 Item) --}}
                                        <div id="liveDiscountWrap"
                                            style="display: none; margin: 8px 0 10px; padding: 8px 12px; background: rgba(239, 68, 68, 0.08); border-radius: 8px; border: 1px dashed rgba(239, 68, 68, 0.35);">
                                            <div
                                                style="display: flex; justify-content: space-between; align-items: center; font-size: 12.5px;">
                                                <span style="color: var(--t-muted);">Harga Sebelum Diskon:</span>
                                                <s id="liveSubtotalPrice"
                                                    style="color: var(--t-muted); font-weight: 600;">Rp 0</s>
                                            </div>
                                            <div
                                                style="display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; margin-top: 4px;">
                                                <span style="color: #ef4444; font-weight: 600;">Hemat Diskon (<span
                                                        id="liveDiscountDesc">-</span>):</span>
                                                <strong id="liveDiscountAmount"
                                                    style="color: #ef4444; font-weight: 700;">- Rp 0</strong>
                                            </div>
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
                                                <span class="sub-label">Harga / Lembar:</span>
                                                <strong id="liveSellingPricePerSheet" class="sub-val"
                                                    style="color: var(--primary);">Rp 0,00</strong>
                                            </div>
                                            <div class="sub-divider">
                                                <span class="sub-label">Kebutuhan Bahan:</span>
                                                <strong id="liveTotalSheetsSub" class="sub-val">0 Lembar A3+</strong>
                                            </div>
                                        </div>

                                        <div
                                            style="margin-top: 10px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <small class="rounding-pill">
                                                <i class="bi bi-check2-circle"></i> <span id="liveImpositionBadge">1
                                                    Lembar</span>
                                            </small>
                                            <small class="rounding-pill" id="liveColorSideBadge"
                                                style="background: rgba(59, 130, 246, 0.1); color: var(--primary);">
                                                <i class="bi bi-printer"></i> Full Color · 1 Sisi
                                            </small>
                                        </div>
                                    </div>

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

                                            {{-- 1. Cetak Lembaran A3+ --}}
                                            <div class="breakdown-row">
                                                <div>
                                                    <div class="breakdown-row-title">1. Biaya Cetak A3+ (Bahan &amp; Klik)
                                                    </div>
                                                    <small id="livePrintDetail" class="breakdown-row-sub">-</small>
                                                </div>
                                                <strong id="livePrintCost" class="breakdown-row-cost">Rp 0</strong>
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

                                            {{-- 3. Cutting / Potong --}}
                                            <div class="breakdown-row" id="liveCuttingRow" style="display: none;">
                                                <div>
                                                    <div class="breakdown-row-title">3. Finishing Potong / Cutting</div>
                                                    <small id="liveCuttingDetail" class="breakdown-row-sub">Tanpa
                                                        Cutting</small>
                                                </div>
                                                <strong id="liveCuttingCost" class="breakdown-row-cost">Rp 0</strong>
                                            </div>

                                            {{-- 4. Komponen Tambahan (Jika ada) --}}
                                            <div class="breakdown-row" id="liveExtraRow" style="display: none;">
                                                <div>
                                                    <div class="breakdown-row-title">4. Komponen Tambahan</div>
                                                    <small id="liveExtraDetail" class="breakdown-row-sub">-</small>
                                                </div>
                                                <strong id="liveExtraCost" class="breakdown-row-cost">Rp 0</strong>
                                            </div>

                                            {{-- TOTAL HPP BAR --}}
                                            <div class="total-hpp-bar">
                                                <div>
                                                    <strong class="total-hpp-bar-title">TOTAL HPP PRODUKSI</strong>
                                                    <div class="total-hpp-bar-sub">Profit: <span id="liveProfitVal"
                                                            style="color: #10b981; font-weight: 700;">Rp 0</span> (Margin:
                                                        <span id="liveMarginVal">0%</span>)
                                                    </div>
                                                </div>
                                                <strong id="liveTotalHppVal" class="total-hpp-bar-val">Rp 0</strong>
                                            </div>

                                        </div>
                                    </div>

                                    {{-- MULTI-ITEM QUOTATION QUEUE TRIGGER --}}
                                    <div class="quote-queue-trigger-wrap">
                                        <button type="button" id="btnAddToQuotationQueue" class="btn-add-quote-item">
                                            <i class="bi bi-plus-circle-fill"></i>
                                            <span>Tambah ke Daftar Item Penawaran</span>
                                        </button>
                                        <small class="quote-queue-trigger-hint">
                                            Untuk 1 item saja dapat langsung kirim. Gunakan tombol di atas jika ingin
                                            menggabungkan 2+ item A3+ dalam 1 quotation.
                                        </small>
                                    </div>

                                </div>

                                {{-- PERSISTENT QUOTATION QUEUE, GLOBAL PRICING & ACTION BUTTONS --}}
                                <div id="quotationSummaryFooterWrap" style="display: none;">
                                    <div id="quotationQueueCard" class="quote-queue-card">
                                        {{-- Daftar Item Multi-Item (Tampil saat >= 1 item ditambahkan) --}}
                                        <div id="quotationQueueListWrap" style="display: none; margin-bottom: 12px;">
                                            <div class="quote-queue-head">
                                                <div class="quote-queue-title-group">
                                                    <i class="bi bi-collection-fill" style="color: var(--primary);"></i>
                                                    <h4 class="quote-queue-title">Daftar Item Penawaran</h4>
                                                    <span id="queueCountBadge" class="quote-queue-count-badge">0
                                                        Item</span>
                                                </div>
                                                <button type="button" id="btnClearQuotationQueue"
                                                    class="btn-clear-queue">
                                                    <i class="bi bi-trash3"></i>
                                                    <span>Kosongkan</span>
                                                </button>
                                            </div>

                                            <div id="quotationQueueList" class="quote-queue-list"></div>
                                        </div>

                                        {{-- KONTROL GLOBAL: DISKON & PPN 11% --}}
                                        <div class="global-pricing-controls">
                                            <div class="global-pricing-header">
                                                <span class="global-pricing-label">
                                                    <i class="bi bi-sliders2"></i>
                                                    <span>Diskon &amp; Pajak (Global Penawaran)</span>
                                                </span>
                                            </div>

                                            {{-- Diskon Global --}}
                                            <div class="global-discount-pills" role="radiogroup"
                                                aria-label="Jenis Diskon Penawaran">
                                                <label class="global-discount-pill">
                                                    <input type="radio" name="discount_type" value="none"
                                                        form="a3PlusEstimationForm" checked>
                                                    <span class="global-discount-pill-body">
                                                        <i class="bi bi-tag"></i>
                                                        <span>Tanpa Diskon</span>
                                                    </span>
                                                </label>
                                                <label class="global-discount-pill">
                                                    <input type="radio" name="discount_type" value="percentage"
                                                        form="a3PlusEstimationForm">
                                                    <span class="global-discount-pill-body">
                                                        <i class="bi bi-percent"></i>
                                                        <span>Persen (%)</span>
                                                    </span>
                                                </label>
                                                <label class="global-discount-pill">
                                                    <input type="radio" name="discount_type" value="nominal"
                                                        form="a3PlusEstimationForm">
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
                                                        form="a3PlusEstimationForm" class="input" type="text"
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
                                                            value="1" form="a3PlusEstimationForm">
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
                                                        <strong id="liveTaxAmountVal"
                                                            style="color: #60a5fa; font-weight: 700;">+ Rp 0,00</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Ringkasan Total Mode Multi-Item --}}
                                        <div id="quotationQueueTotals" class="quote-queue-totals" style="display: none;">
                                            <div class="quote-queue-total-row">
                                                <span>Subtotal Gabungan (<span id="queueTotalSheetsText">0
                                                        Lembar</span>):</span>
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
                                            <div class="quote-queue-total-row">
                                                <span>Total HPP &amp; Estimasi Profit:</span>
                                                <span style="font-weight: 600;">
                                                    <span id="queueTotalHppVal">Rp 0</span> &middot;
                                                    <strong id="queueTotalProfitVal" style="color: #10b981;">Rp 0</strong>
                                                </span>
                                            </div>
                                            <div class="quote-queue-grand-row">
                                                <span class="quote-queue-grand-label">Grand Total Penawaran</span>
                                                <strong id="queueGrandTotalVal" class="quote-queue-grand-val">Rp
                                                    0,00</strong>
                                            </div>
                                        </div>

                                        {{-- Ringkasan Total Mode 1 Item --}}
                                        <div id="singleQuoteTotals" class="quote-queue-totals"
                                            style="margin-top: 0; padding-top: 4px; border-top: none;">
                                            <div class="quote-queue-total-row" id="singleSubtotalRow">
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
                                            <div class="quote-queue-grand-row">
                                                <span class="quote-queue-grand-label">Grand Total Penawaran</span>
                                                <strong id="singleGrandTotalVal" class="quote-queue-grand-val">Rp
                                                    0,00</strong>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ACTION BUTTONS: CETAK SURAT PENAWARAN, DETAIL ESTIMASI & SALIN WA --}}
                                    <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 12px;">
                                        <button type="button" id="btnOpenQuotationModal" class="btn-preview-estimation"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 16px; border-radius: 9px; font-size: 13.5px; font-weight: 700; background: var(--primary); color: #fff; border: none; cursor: pointer; transition: all 0.2s ease;">
                                            <i class="bi bi-printer"></i> <span id="btnOpenQuotationLabel">Preview &amp;
                                                Cetak Surat Penawaran</span>
                                        </button>
                                        <button type="button" id="btnOpenTechnicalModal" class="btn-detail-estimation"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; border-radius: 9px; font-size: 13px; font-weight: 600; background: var(--bg-muted); color: var(--t-base); border: 1.5px solid var(--border); cursor: pointer; transition: all 0.2s ease;">
                                            <i class="bi bi-file-earmark-spreadsheet"></i> <span
                                                id="btnOpenTechnicalLabel">Detail Rincian Estimasi (HPP &amp; Biaya)</span>
                                        </button>
                                        <button type="button" id="btnCopyWaA3plus" class="btn-action-wa">
                                            <i class="bi bi-whatsapp"></i>
                                            <span id="btnCopyWaLabel">Salin Penawaran WhatsApp</span>
                                        </button>
                                        <button type="button" id="btnSendToCetakia" class="btn-send-cetakia"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 16px; border-radius: 9px; font-size: 13.5px; font-weight: 700; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25); transition: all 0.2s ease;">
                                            <i class="bi bi-cloud-arrow-up-fill"></i>
                                            <span id="btnSendCetakiaLabel">Kirim Penawaran ke Cetakia</span>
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
                    BAGIAN BAWAH: PRICE LIST DIGITAL PRINT A3+ (FULL WIDTH)
                ========================================================== --}}
                    <div class="a3plus-matrix-col">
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
                                                <i class="bi bi-folder2-open me-1"></i> Kategori: BC
                                            </span>
                                        </div>
                                        <h3 class="matrix-title" id="priceListTitle">
                                            Price List Bertingkat Cetak Lembaran A3+
                                        </h3>
                                        <p class="matrix-subtitle" id="priceListSubtitle">
                                            Daftar HPP (Kertas &amp; Klik Mesin) dan Rekomendasi Harga Jual Bertingkat
                                            (Harga Umum &amp; Harga Divisi).
                                        </p>

                                        {{-- TAB SWITCHER: CETAK LEMBARAN VS PAKET DISPLAY --}}
                                        <div class="matrix-scope-switcher" id="priceListScopeSwitcher">
                                            <button type="button" class="matrix-scope-tab is-active" id="btnScopeSheet"
                                                data-scope="sheet">
                                                <i class="bi bi-file-earmark-text"></i> Cetak Lembaran A3+
                                            </button>
                                            <button type="button" class="matrix-scope-tab" id="btnScopeDisplay"
                                                data-scope="display">
                                                <i class="bi bi-box-seam"></i> Paket Display (Kartu Nama, dll)
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- TOOLBAR RESPONSIVE --}}
                                <div class="matrix-toolbar">
                                    {{-- BARIS 1: FILTER KATEGORI/PRODUK, SEARCH MATERIAL (FLEX 1), & JUMLAH BARIS --}}
                                    <div class="matrix-toolbar-row-main">
                                        {{-- 1A. Filter Kategori untuk Mode Lembaran --}}
                                        <div class="matrix-filter-group" id="wrapFilterCategory">
                                            <label for="priceListCategoryFilter" class="matrix-filter-label">
                                                <i class="bi bi-tag-fill text-primary"></i> Kategori:
                                            </label>
                                            @php
                                                $categoriesList = $digitalPriceList['categories'] ?? [];
                                                $hasBc = in_array('BC', $categoriesList);
                                                $hasBw = in_array('BW', $categoriesList);
                                                $defaultCat = $hasBc
                                                    ? 'BC'
                                                    : ($hasBw
                                                        ? 'BW'
                                                        : $categoriesList[0] ?? 'all');
                                            @endphp
                                            <div class="toolbar-select2-wrap matrix-cat-select-wrap">
                                                <select id="priceListCategoryFilter" class="select select2"
                                                    style="width: 100%;">
                                                    @foreach ($categoriesList as $cat)
                                                        <option value="{{ $cat }}"
                                                            {{ $cat === $defaultCat ? 'selected' : '' }}>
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
                                                placeholder="Cari nama material / ukuran..." autocomplete="off">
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
                                        {{-- Tab Filter Tipe Harga (Semua / Umum / Divisi) --}}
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
                                            </div>
                                        </div>

                                        {{-- Tab Filter Sisi Cetak (Semua / 1 Muka / 2 Muka) --}}
                                        <div class="matrix-tab-cluster">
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

                            {{-- CARD BODY: TABEL PRICE LIST BERTINGKAT / PAKET DISPLAY --}}
                            <div style="padding: 16px 20px;">
                                {{-- TABEL A: CETAK LEMBARAN A3+ --}}
                                <div class="details-digital-table-wrapper" id="sheetTableWrapper">
                                    <table class="details-digital-table" id="a3plusPriceListTable">
                                        <thead>
                                            <tr class="details-digital-group-row">
                                                <th rowspan="3" class="details-digital-sticky details-digital-col-no"
                                                    style="font-weight: 700;">No</th>
                                                <th rowspan="3"
                                                    class="details-digital-sticky details-digital-col-material"
                                                    style="font-weight: 700;">Item Material</th>
                                                <th rowspan="3" style="font-weight: 700;">Ukuran</th>
                                                <th rowspan="3" class="details-digital-cost"
                                                    style="font-weight: 700;">Kertas</th>
                                                <th rowspan="3" class="details-digital-cost"
                                                    style="font-weight: 700;">Klik</th>
                                                <th rowspan="3" class="details-digital-cost"
                                                    style="font-weight: 700;">Cost Print<br>1 Sisi</th>
                                                <th rowspan="3" class="details-digital-cost"
                                                    style="font-weight: 700;">Cost Print<br>2 Sisi</th>

                                                <th colspan="6"
                                                    class="details-digital-group details-digital-group--general_single col-tier-gen-1">
                                                    Harga Umum · Print 1 Muka
                                                </th>
                                                <th colspan="6"
                                                    class="details-digital-group details-digital-group--general_double col-tier-gen-2">
                                                    Harga Umum · Print 2 Muka
                                                </th>
                                                <th colspan="6"
                                                    class="details-digital-group details-digital-group--division_single col-tier-div-1">
                                                    Harga Divisi · Print 1 Muka
                                                </th>
                                                <th colspan="6"
                                                    class="details-digital-group details-digital-group--division_double col-tier-div-2">
                                                    Harga Divisi · Print 2 Muka
                                                </th>
                                            </tr>

                                            <tr class="details-digital-tier-row">
                                                {{-- General Single Tiers --}}
                                                <th class="details-digital-group--general_single col-tier-gen-1"
                                                    style="font-weight: 600;">1 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1"
                                                    style="font-weight: 600;">2-5 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1"
                                                    style="font-weight: 600;">6-50 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1"
                                                    style="font-weight: 600;">100 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1"
                                                    style="font-weight: 600;">300 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1"
                                                    style="font-weight: 600;">500 lbr</th>

                                                {{-- General Double Tiers --}}
                                                <th class="details-digital-group--general_double col-tier-gen-2"
                                                    style="font-weight: 600;">1 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2"
                                                    style="font-weight: 600;">2-5 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2"
                                                    style="font-weight: 600;">6-50 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2"
                                                    style="font-weight: 600;">100 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2"
                                                    style="font-weight: 600;">300 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2"
                                                    style="font-weight: 600;">500 lbr</th>

                                                {{-- Division Single Tiers --}}
                                                <th class="details-digital-group--division_single col-tier-div-1"
                                                    style="font-weight: 600;">1 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1"
                                                    style="font-weight: 600;">2-5 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1"
                                                    style="font-weight: 600;">6-50 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1"
                                                    style="font-weight: 600;">100 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1"
                                                    style="font-weight: 600;">300 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1"
                                                    style="font-weight: 600;">500 lbr</th>

                                                {{-- Division Double Tiers --}}
                                                <th class="details-digital-group--division_double col-tier-div-2"
                                                    style="font-weight: 600;">1 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2"
                                                    style="font-weight: 600;">2-5 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2"
                                                    style="font-weight: 600;">6-50 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2"
                                                    style="font-weight: 600;">100 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2"
                                                    style="font-weight: 600;">300 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2"
                                                    style="font-weight: 600;">500 lbr</th>
                                            </tr>

                                            {{-- Markup Row (Warna Amber & Violet Kontras) --}}
                                            <tr class="details-digital-markup-row" id="markupHeaderRow">
                                                {{-- Populated dynamically by JavaScript based on active category --}}
                                            </tr>
                                        </thead>
                                        <tbody id="a3plusPriceListBody">
                                            {{-- Rows populated via JavaScript --}}
                                        </tbody>
                                    </table>
                                </div>

                                {{-- TABEL B: PAKET PRODUK DISPLAY A3+ --}}
                                <div class="details-digital-table-wrapper" id="displayTableWrapper"
                                    style="display: none; max-height: 60vh; border-radius: 10px; border: 1px solid var(--border);">
                                    <table class="details-digital-table" id="displayPriceListTable">
                                        <thead>
                                            <tr class="details-digital-group-row">
                                                <th class="details-digital-sticky details-digital-col-no"
                                                    style="font-weight: 700; width: 48px; text-align: center;">No</th>
                                                <th class="details-digital-sticky details-digital-col-material"
                                                    style="font-weight: 700; min-width: 320px;">Paket &amp; Spesifikasi
                                                    Display</th>
                                                <th style="font-weight: 700; text-align: center; min-width: 140px;">Ukuran
                                                    &amp; Paket</th>

                                                <th class="col-display-group-gen col-display-gen-1"
                                                    style="font-weight: 700; text-align: right; min-width: 150px;">
                                                    Harga Umum · 1 Muka
                                                </th>
                                                <th class="col-display-group-gen col-display-gen-2"
                                                    style="font-weight: 700; text-align: right; min-width: 150px;">
                                                    Harga Umum · 2 Muka
                                                </th>
                                                <th class="col-display-group-div col-display-div-1"
                                                    style="font-weight: 700; text-align: right; min-width: 150px;">
                                                    Harga Divisi · 1 Muka
                                                </th>
                                                <th class="col-display-group-div col-display-div-2"
                                                    style="font-weight: 700; text-align: right; min-width: 150px;">
                                                    Harga Divisi · 2 Muka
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
        MODAL 1: PREVIEW & CETAK SURAT PENAWARAN (SURAT PENAWARAN CETAK)
    ========================================================== --}}
    <div class="modal-overlay" id="modalA3plusQuotation">
        <div class="modal modal-content-custom" style="max-width: 750px;">

            {{-- MODAL HEAD --}}
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">PREVIEW PENAWARAN
                        HARGA</span>
                    <h3 class="modal-title-custom">Surat Penawaran Cetak Digital A3+</h3>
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
                            Digital Print A3+</div>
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
                        <div style="font-weight: 700; color: var(--t-base); margin-bottom: 4px;">INFORMASI PELANGGAN:
                        </div>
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
                        <div>Produk: <strong id="modalQuoteProductName">Digital Print A3+</strong></div>
                        <div>Kertas: <strong id="modalQuoteMaterialName">-</strong></div>
                        <div>Sisi &amp; Warna: <strong id="modalQuotePrintSide">-</strong></div>
                        <div>Kuantitas Jadi: <strong id="modalQuoteQty">-</strong></div>
                        <div>Finishing: <strong id="modalQuoteFinishing">-</strong></div>
                    </div>
                </div>

                {{-- Table Summary Penawaran --}}
                <div class="modal-table-scroll">
                    <table class="printable-table">
                        <thead>
                            <tr>
                                <th style="padding: 8px 10px; text-align: left;">Item Deskripsi</th>
                                <th style="padding: 8px 10px; text-align: center;">Jumlah</th>
                                <th style="padding: 8px 10px; text-align: right;">Harga Satuan</th>
                                <th style="padding: 8px 10px; text-align: right;">Total Harga</th>
                            </tr>
                        </thead>
                        <tbody id="modalQuoteTableBody">
                            <tr>
                                <td style="padding: 10px;">
                                    <strong id="modalQuoteItemTitle">Cetak Digital Print A3+</strong>
                                    <div id="modalQuoteItemDesc" style="font-size: 11.5px; color: var(--t-muted);">-
                                    </div>
                                </td>
                                <td id="modalQuoteItemQty" style="padding: 10px; text-align: center;">-</td>
                                <td id="modalQuoteItemUnitPrice" style="padding: 10px; text-align: right;">-</td>
                                <td id="modalQuoteItemSubtotal"
                                    style="padding: 10px; text-align: right; font-weight: 700;">-</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr id="modalQuoteSubtotalRow" style="display: none;">
                                <th colspan="3" id="modalQuoteSubtotalLabel"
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
                                    style="padding: 6px 10px; text-align: right; color: #60a5fa; font-weight: 600;">
                                    PPN (11%):
                                </th>
                                <th id="modalQuoteTaxAmount"
                                    style="padding: 6px 10px; text-align: right; font-weight: 700; color: #60a5fa;">
                                    -
                                </th>
                            </tr>
                            <tr>
                                <th colspan="3"
                                    style="padding: 12px 10px; text-align: right; text-transform: uppercase;">
                                    Total Harga Jual:
                                </th>
                                <th id="modalQuoteGrandTotal"
                                    style="padding: 12px 10px; text-align: right; font-weight: 800; color: var(--primary); font-size: 1.15rem;">
                                    -
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div
                    style="font-size: 11px; color: var(--t-muted); border-top: 1px dashed var(--border); padding-top: 10px;">
                    * Penawaran ini berlaku hingga tanggal <strong
                        id="modalQuoteExpiredNotice">{{ date('d/m/Y', strtotime('+30 days')) }}</strong>. Harga sudah
                    termasuk cetak mesin digital A3+, material kertas pilihan, dan finishing yang dipilih.
                </div>
            </div>

            {{-- MODAL FOOT --}}
            <div class="modal-foot-custom">
                <button type="button" id="btnCancelQuotationModal" class="btn btn-secondary-custom">
                    Tutup
                </button>
                <button type="button" id="btnModalCopyWaA3plus"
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
        MODAL 2: DETAIL RINCIAN ESTIMASI (HPP & BIAYA LENGKAP)
    ========================================================== --}}
    <div class="modal-overlay" id="modalA3plusTechnical">
        <div class="modal modal-content-custom" style="max-width: 820px;">

            {{-- MODAL HEAD --}}
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">RINCIAN TEKNIS PRODUKSI &amp;
                        BIAYA</span>
                    <h3 class="modal-title-custom">Detail Rincian Estimasi Digital Print A3+</h3>
                </div>
                <button type="button" id="btnCloseTechModal" class="modal-close-btn" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            {{-- MODAL BODY --}}
            <div class="tech-modal-body" style="padding: 24px; overflow-y: auto; flex: 1;">

                {{-- SPESIFIKASI PRODUKSI --}}
                <div style="margin-bottom: 20px;">
                    <div
                        style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <i class="bi bi-gear-fill"></i> PARAMETER PRODUKSI &amp; IMPOSISI
                    </div>

                    <div class="tech-spec-grid">
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Mesin Produksi</div>
                            <div class="tech-spec-value">Digital Print A3+</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Lokasi Cabang</div>
                            <div class="tech-spec-value" id="techLocationName">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Profil Harga</div>
                            <div class="tech-spec-value" id="techPriceType">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Material Kertas</div>
                            <div class="tech-spec-value" id="techMaterialName">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Warna &amp; Sisi Cetak</div>
                            <div class="tech-spec-value" id="techPrintColorSide">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Mode Produksi</div>
                            <div class="tech-spec-value" id="techProductionMode">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Ukuran Jadi</div>
                            <div class="tech-spec-value" id="techFinishedSize">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Hasil Imposisi</div>
                            <div class="tech-spec-value" id="techImposition">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Kebutuhan Bahan</div>
                            <div class="tech-spec-value" id="techTotalSheets" style="color: var(--primary);">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Harga per Lembar</div>
                            <div class="tech-spec-value" id="techPricePerSheetSpec"
                                style="color: var(--primary); font-weight: 700;">-</div>
                        </div>
                        <div class="tech-spec-item">
                            <div class="tech-spec-label">Estimasi Waktu</div>
                            <div class="tech-spec-value" id="techLeadTime">-</div>
                        </div>
                    </div>
                </div>

                {{-- RINCIAN KOMPONEN BIAYA & HPP --}}
                <div style="margin-bottom: 20px;">
                    <div
                        style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <i class="bi bi-calculator"></i> RINCIAN BIAYA POKOK PRODUKSI (HPP) &amp; HARGA JUAL
                    </div>

                    <div class="modal-table-scroll">
                        <table class="printable-table" style="margin-bottom: 10px;">
                            <thead>
                                <tr>
                                    <th style="padding: 10px; text-align: left;">Komponen Biaya</th>
                                    <th style="padding: 10px; text-align: left;">Spesifikasi / Parameter</th>
                                    <th style="padding: 10px; text-align: right;">HPP Produksi</th>
                                    <th style="padding: 10px; text-align: right;">Subtotal Harga Jual</th>
                                </tr>
                            </thead>
                            <tbody id="techBreakdownTableBody">
                                <tr>
                                    <td style="padding: 10px;">
                                        <strong>1. Kertas &amp; Cetak Lembaran A3+</strong>
                                        <div style="font-size: 11px; color: var(--t-muted);">Biaya kertas + Klik mesin
                                            digital</div>
                                    </td>
                                    <td id="techRow1Spec" style="padding: 10px; font-size: 12.5px;">-</td>
                                    <td id="techRow1Hpp" style="padding: 10px; text-align: right; font-weight: 600;">Rp
                                        0</td>
                                    <td id="techRow1Subtotal"
                                        style="padding: 10px; text-align: right; font-weight: 700; color: var(--primary);">
                                        Rp 0</td>
                                </tr>
                                <tr id="techRowLamination">
                                    <td style="padding: 10px;">
                                        <strong>2. Finishing Laminasi</strong>
                                        <div style="font-size: 11px; color: var(--t-muted);">Lapisan plastik pelindung
                                            cetak</div>
                                    </td>
                                    <td id="techRow2Spec" style="padding: 10px; font-size: 12.5px;">Tanpa Laminasi</td>
                                    <td id="techRow2Hpp" style="padding: 10px; text-align: right; font-weight: 600;">Rp
                                        0</td>
                                    <td id="techRow2Subtotal"
                                        style="padding: 10px; text-align: right; font-weight: 700; color: var(--primary);">
                                        Rp 0</td>
                                </tr>
                                <tr id="techRowCutting">
                                    <td style="padding: 10px;">
                                        <strong>3. Finishing Cutting / Potong</strong>
                                        <div style="font-size: 11px; color: var(--t-muted);">Ongkos potong mesin</div>
                                    </td>
                                    <td id="techRow3Spec" style="padding: 10px; font-size: 12.5px;">Tanpa Potong</td>
                                    <td id="techRow3Hpp" style="padding: 10px; text-align: right; font-weight: 600;">Rp
                                        0</td>
                                    <td id="techRow3Subtotal"
                                        style="padding: 10px; text-align: right; font-weight: 700; color: var(--primary);">
                                        Rp 0</td>
                                </tr>
                            </tbody>
                            <tbody id="techExtraComponentsRows">
                                {{-- Dynamically inserted additional components --}}
                            </tbody>
                            <tbody id="techMultiItemBody" style="display: none;">
                                {{-- Dynamically inserted multi-item rows --}}
                            </tbody>
                            <tfoot>
                                <tr id="techSubtotalRow" style="display: none; border-top: 1.5px solid var(--border);">
                                    <th colspan="3" id="techSubtotalLabel"
                                        style="padding: 8px 10px; text-align: right; color: var(--t-muted); font-weight: 600;">
                                        Subtotal Harga Jual (Sebelum Diskon):
                                    </th>
                                    <th id="techSubtotalAmount"
                                        style="padding: 8px 10px; text-align: right; font-weight: 700; color: var(--t-base);">
                                        Rp 0
                                    </th>
                                </tr>
                                <tr id="techDiscountRow" style="display: none; background: rgba(239, 68, 68, 0.06);">
                                    <th colspan="3"
                                        style="padding: 8px 10px; text-align: right; color: #ef4444; font-weight: 700;">
                                        <i class="bi bi-tag-fill" style="margin-right: 4px;"></i> Potongan Diskon (<span
                                            id="techDiscountLabel">-</span>):
                                    </th>
                                    <th id="techDiscountAmount"
                                        style="padding: 8px 10px; text-align: right; font-weight: 800; color: #ef4444;">
                                        - Rp 0
                                    </th>
                                </tr>
                                <tr id="techTaxRow" style="display: none; background: rgba(59, 130, 246, 0.06);">
                                    <th colspan="3"
                                        style="padding: 8px 10px; text-align: right; color: #60a5fa; font-weight: 700;">
                                        <i class="bi bi-receipt-cutoff" style="margin-right: 4px;"></i> PPN (11%):
                                    </th>
                                    <th id="techTaxAmount"
                                        style="padding: 8px 10px; text-align: right; font-weight: 800; color: #60a5fa;">
                                        + Rp 0
                                    </th>
                                </tr>
                                <tr style="border-top: 2px solid var(--border);">
                                    <th colspan="2"
                                        style="padding: 10px; text-align: left; font-size: 12.5px; font-weight: 800; text-transform: uppercase;">
                                        TOTAL AKHIR HARGA JUAL
                                        <div id="techPricePerSheetRow"
                                            style="font-size: 11.5px; font-weight: 600; color: var(--primary); text-transform: none; margin-top: 3px;">
                                            @ Rp 0 / Lembar
                                        </div>
                                    </th>
                                    <th id="techTotalHppCol"
                                        style="padding: 10px; text-align: right; font-weight: 800; color: var(--t-base);">
                                        <span id="techTotalHppMain">HPP: Rp 0</span>
                                        <div id="techHppPerSheetCol"
                                            style="font-size: 11px; font-weight: 500; color: var(--t-muted); margin-top: 2px;">
                                            (HPP: Rp 0 / lbr)
                                        </div>
                                    </th>
                                    <th id="techGrandTotalCol"
                                        style="padding: 10px; text-align: right; font-weight: 800; color: var(--primary); font-size: 1.1rem;">
                                        <span id="techGrandTotalMain">Rp 0</span>
                                        <div id="techGrandTotalPerSheetCol"
                                            style="font-size: 11px; font-weight: 700; color: var(--primary); margin-top: 2px;">
                                            (Rp 0 / lbr)
                                        </div>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- INFO DISKON BANNER JIKA ADA DISKON AKTIF --}}
                <div id="techDiscountBanner"
                    style="display: none; margin-bottom: 20px; padding: 12px 16px; border-radius: 9px; background: rgba(239, 68, 68, 0.08); border: 1.5px dashed rgba(239, 68, 68, 0.35);">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span
                                style="width: 30px; height: 30px; border-radius: 6px; background: rgba(239, 68, 68, 0.15); color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                <i class="bi bi-tag-fill"></i>
                            </span>
                            <div>
                                <strong style="color: #ef4444; font-size: 13.5px;">Potongan Diskon Diterapkan: <span
                                        id="techBannerDiscountDesc">-</span></strong>
                                <div style="font-size: 12px; color: var(--t-muted); margin-top: 2px;">
                                    Harga sebelum diskon: <s id="techBannerOriginalSubtotal"
                                        style="font-weight: 600;">Rp 0</s>
                                </div>
                            </div>
                        </div>
                        <strong id="techBannerDiscountVal" style="color: #ef4444; font-size: 16px; font-weight: 800;">-
                            Rp 0</strong>
                    </div>
                </div>

                {{-- 4-METRIC FINANCIAL KPI CARDS --}}
                <div>
                    <div
                        style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px; margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                        <i class="bi bi-graph-up-arrow"></i> RINGKASAN PROFITABILITAS &amp; FINANSIAL
                    </div>

                    <div class="tech-kpi-grid">
                        <div class="tech-kpi-card">
                            <span class="tech-kpi-label">Total HPP Produksi</span>
                            <span class="tech-kpi-val" id="techKpiTotalHpp">Rp 0</span>
                            <span class="tech-kpi-sub" id="techKpiHppPerSheet"
                                style="font-size: 11px; color: var(--t-muted); font-weight: 500; margin-top: 4px; display: block;">
                                Rp 0 / Lembar
                            </span>
                        </div>
                        <div class="tech-kpi-card highlight">
                            <span class="tech-kpi-label" style="color: var(--primary);">Total Harga Jual</span>
                            <span class="tech-kpi-val" id="techKpiGrandTotal" style="color: var(--primary);">Rp
                                0</span>
                            <span class="tech-kpi-sub" id="techKpiPricePerSheet"
                                style="font-size: 11.5px; color: var(--primary); font-weight: 700; margin-top: 4px; display: block;">
                                Rp 0 / Lembar
                            </span>
                        </div>
                        <div class="tech-kpi-card profit">
                            <span class="tech-kpi-label" style="color: #10b981;">Estimasi Profit</span>
                            <span class="tech-kpi-val" id="techKpiProfit" style="color: #10b981;">Rp 0</span>
                        </div>
                        <div class="tech-kpi-card">
                            <span class="tech-kpi-label">Margin / Markup</span>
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

    <div class="modal-overlay" id="modalA3LayoutPreview" aria-hidden="true">
        <div class="modal modal-content-custom" style="max-width: 920px;" role="dialog" aria-modal="true"
            aria-labelledby="a3LayoutPreviewTitle">
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">PRATINJAU PRODUKSI</span>
                    <h3 class="modal-title-custom" id="a3LayoutPreviewTitle">Layout Lembar A3+</h3>
                </div>
                <button type="button" class="modal-close-btn" data-close-a3-layout-preview
                    aria-label="Tutup preview layout">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div id="a3LayoutPreviewContent" style="padding: 20px; overflow-y: auto;">
                <div id="a3LayoutPreviewModeSwitch" class="a3-layout-preview-mode-switch">
                    <span>Tampilan preview</span>
                    <div class="a3-layout-preview-mode-options" role="group"
                        aria-label="Pilih tampilan preview layout">
                        <button type="button" class="a3-layout-preview-mode-button" data-a3-preview-mode="slider"
                            aria-pressed="true">Slider</button>
                        <button type="button" class="a3-layout-preview-mode-button" data-a3-preview-mode="vertical"
                            aria-pressed="false">Vertikal</button>
                    </div>
                </div>
                <div id="a3LayoutPreviewSummary" style="font-size: 13px; font-weight: 600; margin-bottom: 12px;"
                    aria-live="polite">
                    Belum ada hasil layout.
                </div>
                <div id="a3LayoutPreviewSlider">
                    <div id="a3LayoutPreviewNavigation" class="a3-layout-preview-navigation" style="display: none;"
                        aria-label="Navigasi lembar layout">
                        <button type="button" class="btn btn-secondary-custom" id="btnA3LayoutPreviewPrev" disabled>
                            <i class="bi bi-chevron-left" aria-hidden="true"></i> Sebelumnya
                        </button>
                        <span id="a3LayoutPreviewPageLabel" aria-live="polite">Lembar 1 dari 1</span>
                        <button type="button" class="btn btn-secondary-custom" id="btnA3LayoutPreviewNext" disabled>
                            Berikutnya <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div
                        style="padding: 12px; background: #e2e8f0; border: 1px solid var(--border); border-radius: 10px;">
                        <canvas id="a3LayoutPreviewLarge" class="a3-layout-preview-canvas" width="1200"
                            height="800" aria-label="Gambar susunan potongan pada lembar A3+"></canvas>
                    </div>
                    <div id="a3LayoutPreviewLegend" class="a3-layout-preview-legend"
                        aria-label="Legenda ukuran produk"></div>
                </div>
                <div id="a3LayoutPreviewVertical" style="display: none;"
                    aria-label="Semua preview layout secara vertikal">
                    <div id="a3LayoutPreviewVerticalList" class="a3-layout-preview-vertical-list"></div>
                    <div id="a3LayoutPreviewLoadMore" class="a3-layout-preview-load-more" aria-hidden="true"></div>
                </div>
                <small class="field-help" id="a3LayoutPreviewFootnote">
                    Area cetak efektif 47,5 × 31,5 cm. Gambar menunjukkan susunan contoh pada lembar pertama.
                </small>
            </div>
            <div class="modal-foot-custom">
                <button type="button" class="btn btn-secondary-custom" data-close-a3-layout-preview>Tutup</button>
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
                style="background: linear-gradient(135deg, #1e3a8a 0%, #0284c7 100%); color: #fff; padding: 16px 20px; position: relative;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div
                            style="width: 40px; height: 40px; border-radius: 10px; background: rgba(255, 255, 255, 0.18); display: flex; align-items: center; justify-content: center; font-size: 20px;">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                        </div>
                        <div>
                            <span class="badge"
                                style="background: rgba(255, 255, 255, 0.2); color: #fff; font-size: 10.5px; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 3px;">
                                CETAKIA &middot; INTEGRASI RESMI
                            </span>
                            <h3 style="margin: 0; font-size: 16.5px; font-weight: 700; color: #fff;">Konfirmasi Kirim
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
            <div class="confirm-modal-body"
                style="padding: 18px 20px; background: var(--bg-card); overflow-y: auto; flex: 1; min-height: 0;">
                <p style="margin: 0 0 12px; font-size: 12.5px; color: var(--t-muted); line-height: 1.45;">
                    Data penawaran akan dikirim dan dicatat sebagai draf transaksi resmi di sistem Cetakia. Silakan periksa
                    kembali rincian di bawah ini:
                </p>

                {{-- CARD DETAIL TRANSAKSI --}}
                <div
                    style="background: var(--bg-muted); border: 1px solid var(--border); border-radius: 12px; padding: 13px 15px; margin-bottom: 12px;">
                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px;">
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px; gap: 8px; flex-wrap: wrap;">
                            <span style="color: var(--t-muted);">Pelanggan (Customer):</span>
                            <strong id="confirmCustomerName" style="color: var(--t-base); font-size: 13.5px;">-</strong>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px; gap: 8px; flex-wrap: wrap;">
                            <span style="color: var(--t-muted);">Sales PIC:</span>
                            <strong id="confirmSalesName" style="color: var(--t-base); font-size: 13.5px;">-</strong>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px dashed var(--border); padding-bottom: 9px; gap: 10px; flex-wrap: wrap;">
                            <span style="color: var(--t-muted);">Item &amp; Kuantiti:</span>
                            <div id="confirmItemDesc"
                                style="color: var(--t-base); font-weight: 600; text-align: right; flex: 1; min-width: 180px;">
                                -</div>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px; gap: 8px; flex-wrap: wrap;">
                            <span style="color: var(--t-muted);">Syarat Pembayaran:</span>
                            <span id="confirmTermsText" class="badge"
                                style="background: var(--bg-card); color: var(--t-base); border: 1px solid var(--border); font-size: 11.5px;">Cash
                                / Tunai</span>
                        </div>
                        <div id="confirmSubtotalRow"
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px; gap: 8px; flex-wrap: wrap;">
                            <span style="color: var(--t-muted);">Subtotal:</span>
                            <strong id="confirmSubtotalVal" style="color: var(--t-base); font-weight: 600;">Rp
                                0,00</strong>
                        </div>
                        <div id="confirmDiscountRow"
                            style="display: none; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px; gap: 8px; flex-wrap: wrap;">
                            <span style="color: #ef4444; font-weight: 600;">Diskon (<span
                                    id="confirmDiscountLabel">-</span>):</span>
                            <strong id="confirmDiscountVal" style="color: #ef4444; font-weight: 700;">- Rp 0,00</strong>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed var(--border); padding-bottom: 9px; gap: 8px; flex-wrap: wrap;">
                            <span style="color: var(--t-muted);">PPN (11%):</span>
                            <span id="confirmTaxText" style="font-weight: 600; color: var(--t-base);">Non-PPN
                                (0%)</span>
                        </div>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; padding-top: 4px; gap: 8px; flex-wrap: wrap;">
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
                <div class="confirm-modal-actions" style="display: flex; gap: 10px;">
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
                    <div id="wrapLocalEstimationCode"
                        style="display: none; justify-content: space-between; align-items: center; margin-top: 8px; padding-top: 8px; border-top: 1px dashed var(--border);">
                        <span style="font-size: 12px; color: var(--t-muted);">Kode Estimasi Lokal:</span>
                        <strong id="cetakiaSuccessLocalCode"
                            style="font-size: 13px; font-family: monospace; color: var(--primary); font-weight: 700;">-</strong>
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

                <div style="margin-top: 10px; display: flex; flex-direction: column; gap: 8px;">
                    <a href="{{ route('admin_estimations') }}" class="btn"
                        style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; font-size: 13.5px; font-weight: 600; background: var(--bg-hover); color: var(--t-base); border: 1px solid var(--border); border-radius: 10px; text-decoration: none; cursor: pointer; transition: all 0.2s ease;">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Buka Riwayat Penawaran</span>
                    </a>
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
               2. ELEMENTS
            ===================================================== */
            const form = document.getElementById('a3PlusEstimationForm');
            const calculateButton = document.getElementById('calculateEstimationButton');

            const modeSelect = $('#production_mode');
            const layoutFields = document.getElementById('layoutFieldsContainer');
            const directFields = document.getElementById('directSheetFieldsContainer');

            const lengthInput = document.getElementById('length');
            const widthInput = document.getElementById('width');
            const qtyInput = document.getElementById('qty');
            const sheetQtyInput = document.getElementById('sheet_qty');
            const layoutSizeRows = document.getElementById('layoutSizeRows');
            const addA3SizeRowButton = document.getElementById('btnAddA3SizeRow');
            let isDisplayCategory = false;

            const layoutUpCountEl = document.getElementById('layoutUpCount');
            const layoutTotalSheetsEl = document.getElementById('layoutTotalSheets');
            const layoutPreviewTrigger = document.getElementById('btnOpenA3LayoutPreview');
            const layoutPreviewThumbnail = document.getElementById('a3LayoutPreviewThumbnail');
            const layoutPreviewModal = document.getElementById('modalA3LayoutPreview');
            const layoutPreviewLarge = document.getElementById('a3LayoutPreviewLarge');
            const layoutPreviewNavigation = document.getElementById('a3LayoutPreviewNavigation');
            const layoutPreviewPageLabel = document.getElementById('a3LayoutPreviewPageLabel');
            const layoutPreviewPreviousButton = document.getElementById('btnA3LayoutPreviewPrev');
            const layoutPreviewNextButton = document.getElementById('btnA3LayoutPreviewNext');
            const layoutPreviewModeSwitch = document.getElementById('a3LayoutPreviewModeSwitch');
            const layoutPreviewModeButtons = document.querySelectorAll('[data-a3-preview-mode]');
            const layoutPreviewSlider = document.getElementById('a3LayoutPreviewSlider');
            const layoutPreviewVertical = document.getElementById('a3LayoutPreviewVertical');
            const layoutPreviewContent = document.getElementById('a3LayoutPreviewContent');
            const layoutPreviewVerticalList = document.getElementById('a3LayoutPreviewVerticalList');
            const layoutPreviewLoadMore = document.getElementById('a3LayoutPreviewLoadMore');
            const layoutPreviewCloseButtons = document.querySelectorAll('[data-close-a3-layout-preview]');
            let a3LayoutPreviewVersion = 0;
            let activeA3LayoutPreviewData = null;
            let activeA3LayoutPreviewPage = 0;
            let a3LayoutPreviewMode = 'slider';
            let verticalPreviewLoadedCount = 0;
            let verticalPreviewScrollHandler = null;
            let verticalPreviewObserver = null;
            const verticalPreviewBatchSize = 12;

            const cuttingSelect = $('#cutting_type');
            const potongOverrideWrap = document.getElementById('potongOverrideContainer');

            function getLayoutSizeRows() {
                return Array.from(layoutSizeRows.querySelectorAll('[data-size-row]')).map(function(row) {
                    return {
                        row,
                        lengthInput: row.querySelector('[data-size-length]'),
                        widthInput: row.querySelector('[data-size-width]'),
                        qtyInput: row.querySelector('[data-size-qty]')
                    };
                });
            }

            function updateSizeRowControls() {
                const isLayoutActive = !isDisplayCategory && modeSelect.val() === 'layout';
                const rows = getLayoutSizeRows();

                rows.forEach(function(sizeRow, index) {
                    sizeRow.lengthInput.required = isLayoutActive;
                    sizeRow.widthInput.required = isLayoutActive;
                    sizeRow.qtyInput.required = isLayoutActive;

                    const removeButton = sizeRow.row.querySelector('.btn-remove-a3-size-row');
                    if (removeButton) {
                        removeButton.hidden = index === 0;
                    }
                });

                addA3SizeRowButton.style.display = isLayoutActive ? 'inline-flex' : 'none';
            }

            function addLayoutSizeRow() {
                const row = document.createElement('div');
                row.className = 'a3-size-row';
                row.setAttribute('data-size-row', '');
                row.innerHTML = `
                    <div class="field" style="margin-bottom: 12px;">
                        <label class="field-label">Panjang Jadi (cm) <span class="req">*</span></label>
                        <div class="input-suffix">
                            <input class="input" type="number" min="0.1" step="0.1" inputmode="decimal"
                                placeholder="Contoh: 9" data-size-length required>
                        </div>
                    </div>
                    <div class="field" style="margin-bottom: 12px;">
                        <label class="field-label">Lebar Jadi (cm) <span class="req">*</span></label>
                        <div class="input-suffix">
                            <input class="input" type="number" min="0.1" step="0.1" inputmode="decimal"
                                placeholder="Contoh: 5.5" data-size-width required>
                        </div>
                    </div>
                    <div class="field" style="margin-bottom: 12px;">
                        <label class="field-label">Jumlah Produk Jadi (pcs) <span class="req">*</span></label>
                        <div class="input-suffix">
                            <input class="input" type="number" min="1" step="1" inputmode="numeric"
                                placeholder="Contoh: 500" data-size-qty required>
                        </div>
                    </div>
                    <button type="button" class="btn btn-remove-a3-size-row"
                        style="margin-bottom: 12px; padding: 8px 10px; color: #dc2626;" aria-label="Hapus ukuran">
                        <i class="bi bi-trash3"></i>
                    </button>
                `;
                layoutSizeRows.appendChild(row);
                updateSizeRowControls();
                updateImpositionCalculation();
                triggerRealtimeCalculation();
            }

            layoutSizeRows.addEventListener('input', function(event) {
                if (event.target.matches(
                        '[data-size-length], [data-size-width], [data-size-qty], #length, #width, #qty')) {
                    updateImpositionCalculation();
                    triggerRealtimeCalculation();
                }
            });
            layoutSizeRows.addEventListener('click', function(event) {
                const removeButton = event.target.closest('.btn-remove-a3-size-row');
                if (!removeButton) return;

                removeButton.closest('[data-size-row]').remove();
                updateSizeRowControls();
                updateImpositionCalculation();
                triggerRealtimeCalculation();
            });
            addA3SizeRowButton.addEventListener('click', addLayoutSizeRow);

            // Diskon
            const discountRadios = document.querySelectorAll('input[name="discount_type"]');
            const discountValueField = document.getElementById('discountValueField');
            const discountValueInput = document.getElementById('discount_value');
            const discountSuffix = document.getElementById('discountSuffix');

            // Modal 1: Quotation (Surat Penawaran)
            const modalQuotation = document.getElementById('modalA3plusQuotation');
            const btnOpenQuotationModal = document.getElementById('btnOpenQuotationModal');
            const btnCloseQuotationModal = document.getElementById('btnCloseQuotationModal');
            const btnCancelQuotationModal = document.getElementById('btnCancelQuotationModal');
            const btnPrintQuotationModal = document.getElementById('btnPrintQuotationModal');

            // Modal 2: Technical Breakdown (Detail Estimasi)
            const modalTechnical = document.getElementById('modalA3plusTechnical');
            const btnOpenTechnicalModal = document.getElementById('btnOpenTechnicalModal');
            const btnCloseTechModal = document.getElementById('btnCloseTechModal');
            const btnCancelTechModal = document.getElementById('btnCancelTechModal');

            /* =====================================================
               3. PRODUCTION MODE TOGGLE (Layout vs Direct Sheet)
            ===================================================== */
            modeSelect.on('change', function() {
                const val = $(this).val();
                const potongHelp = document.getElementById('potongOverrideHelp');
                if (val === 'layout') {
                    layoutFields.style.display = 'block';
                    directFields.style.display = 'none';
                    sheetQtyInput.removeAttribute('required');
                    if (potongHelp) {
                        potongHelp.textContent =
                            'Biaya potong dihitung per batch produksi berdasarkan tarif ongkos potong minimal dari master data.';
                    }
                } else {
                    layoutFields.style.display = 'none';
                    directFields.style.display = 'block';
                    sheetQtyInput.setAttribute('required', 'required');
                    if (potongHelp) {
                        potongHelp.textContent =
                            'Pada mode cetak langsung, silakan tentukan kategori ukuran potong secara spesifik (A3, A4, A5, atau ≤ A6).';
                    }
                }
                updateSizeRowControls();
                updateImpositionCalculation();
            });

            /* =====================================================
               4. REALTIME IMPOSITION PREVIEW (N-UP CALCULATION)
            ===================================================== */
            // Standar area cetak A3+: 31.5 x 47.5 cm (dengan toleransi potong/bleed)
            const SHEET_PRINTABLE_L = 47.5;
            const SHEET_PRINTABLE_W = 31.5;
            const IMPOSITION_EPSILON = 1e-9;
            const impositionNotesEl = document.getElementById('impositionNotes');

            function getSelectedCuttingGapInfo() {
                const selectEl = cuttingSelect && cuttingSelect.length ? cuttingSelect[0] : null;
                if (!selectEl) {
                    return {
                        gapCm: 0,
                        gapMm: 0,
                        label: 'Tanpa Cutting'
                    };
                }

                const val = String(cuttingSelect.val() || 'none').toLowerCase().trim();
                const selectedOpt = selectEl.options[selectEl.selectedIndex];
                const rawLabel = selectedOpt ?
                    (selectedOpt.getAttribute('data-cutting-label') || selectedOpt.textContent || '').trim() :
                    '';

                let gapCm = 0;
                if (selectedOpt && selectedOpt.hasAttribute('data-gap-cm')) {
                    const parsed = parseFloat(selectedOpt.getAttribute('data-gap-cm'));
                    gapCm = Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
                } else if (val === 'none' || val === 'potong' || val === '') {
                    gapCm = 0;
                } else {
                    const lowerText = `${val} ${rawLabel}`.toLowerCase();
                    if (lowerText.includes('die')) {
                        gapCm = 0.5;
                    } else if (lowerText.includes('kiss')) {
                        gapCm = 0.2;
                    }
                }

                return {
                    gapCm,
                    gapMm: Math.round(gapCm * 10),
                    label: rawLabel || 'Cutting'
                };
            }

            function fitAxisWithGap(printableAxis, pieceDim, gapCm) {
                if (pieceDim <= 0 || pieceDim > printableAxis + IMPOSITION_EPSILON) {
                    return 0;
                }
                return Math.max(0, Math.floor(((printableAxis + gapCm) / (pieceDim + gapCm)) + IMPOSITION_EPSILON));
            }

            function updateImpositionCalculation() {
                const sizeRows = getLayoutSizeRows();
                const gapInfo = getSelectedCuttingGapInfo();

                if (impositionNotesEl) {
                    impositionNotesEl.textContent = gapInfo.gapMm > 0 ?
                        `Dihitung otomatis berdasarkan area cetak A3+ (31.5 × 47.5 cm) + jarak antar pcs ${gapInfo.gapMm} mm (${gapInfo.label}).` :
                        'Dihitung otomatis berdasarkan ukuran lembar A3+ (31.5 × 47.5 cm area cetak).';
                }

                if (sizeRows.length > 1) {
                    const allSizesComplete = sizeRows.every(function(sizeRow) {
                        return Number(sizeRow.lengthInput.value) > 0 &&
                            Number(sizeRow.widthInput.value) > 0 &&
                            Number(sizeRow.qtyInput.value) > 0;
                    });
                    layoutUpCountEl.textContent = allSizesComplete ? 'Layout gabungan' : 'Lengkapi semua ukuran';
                    layoutTotalSheetsEl.textContent = '—';
                    return;
                }

                const l = parseFloat(lengthInput.value) || 0;
                const w = parseFloat(widthInput.value) || 0;
                const qty = parseInt(qtyInput.value) || 0;

                if (l > 0 && w > 0) {
                    const upNormal = fitAxisWithGap(SHEET_PRINTABLE_L, l, gapInfo.gapCm) * fitAxisWithGap(
                        SHEET_PRINTABLE_W, w, gapInfo.gapCm);
                    const upRotated = fitAxisWithGap(SHEET_PRINTABLE_L, w, gapInfo.gapCm) * fitAxisWithGap(
                        SHEET_PRINTABLE_W, l, gapInfo.gapCm);
                    const up = Math.max(upNormal, upRotated);
                    const orientation = upRotated > upNormal ? 'Rotated' : 'Normal';

                    if (up > 0) {
                        layoutUpCountEl.textContent = `${up} pcs (${orientation})`;
                        if (qty > 0) {
                            const totalSheets = Math.ceil(qty / up);
                            layoutTotalSheetsEl.textContent = `${totalSheets.toLocaleString('id-ID')} lembar A3+`;
                        } else {
                            layoutTotalSheetsEl.textContent = '—';
                        }
                    } else {
                        layoutUpCountEl.textContent = 'Ukuran melebihi lembar A3+';
                        layoutTotalSheetsEl.textContent = '—';
                    }
                } else {
                    layoutUpCountEl.textContent = '—';
                    layoutTotalSheetsEl.textContent = '—';
                }
            }

            /* =====================================================
               5. CUTTING TYPE TOGGLE
            ===================================================== */
            const cuttingMasterInfo = document.getElementById('cuttingMasterInfo');
            cuttingSelect.on('change', function() {
                const val = $(this).val();
                if (val === 'potong') {
                    potongOverrideWrap.style.display = 'block';
                    if (cuttingMasterInfo) cuttingMasterInfo.style.display = 'none';
                } else if (val && val !== 'none') {
                    potongOverrideWrap.style.display = 'none';
                    if (cuttingMasterInfo) cuttingMasterInfo.style.display = 'block';
                } else {
                    potongOverrideWrap.style.display = 'none';
                    if (cuttingMasterInfo) cuttingMasterInfo.style.display = 'none';
                }
                updateImpositionCalculation();
            });

            /* =====================================================
               5B. MATERIAL FILTER BERDASARKAN LOKASI, KATEGORI & WARNA CETAK
            ===================================================== */
            const locationSelect = $('#location_id');
            const categorySelect = $('#category_id');
            const printColorSelect = $('#print_color');
            const materialSelect = $('#material_id');
            const displayQtyInput = document.getElementById('display_qty');
            const displayPackageSummary = document.getElementById('displayPackageSummary');
            const displayQtyHelp = document.getElementById('displayQtyHelp');

            const materialMasterInfo = document.getElementById('materialMasterInfo');
            const infoPaperCost = document.getElementById('infoPaperCost');
            const infoSingleCost = document.getElementById('infoSingleCost');
            const infoDoubleCost = document.getElementById('infoDoubleCost');
            const materialHelp = document.getElementById('materialHelp');

            const getMaterialsUrl = "{{ route('admin_get_materials_a3plus') }}";

            function toggleDisplayMode(isDisplay) {
                isDisplayCategory = Boolean(isDisplay);
                const materialLabel = document.getElementById('materialLabelText');
                const productionModeWrapper = document.getElementById('productionModeWrapper');
                const printColorField = document.getElementById('printColorField');
                const layoutFields = document.getElementById('layoutFieldsContainer');
                const directFields = document.getElementById('directSheetFieldsContainer');
                const displayFields = document.getElementById('displayFieldsContainer');
                const finishingSection = document.getElementById('finishingSection');
                const displayFinishingNotice = document.getElementById('displayFinishingNotice');

                if (isDisplay) {
                    if (materialLabel) materialLabel.textContent = 'Produk & Komponen Display';
                    if (productionModeWrapper) productionModeWrapper.style.display = 'none';
                    if (printColorField) printColorField.style.display = 'none';
                    if (layoutFields) layoutFields.style.display = 'none';
                    if (directFields) directFields.style.display = 'none';
                    if (displayFields) displayFields.style.display = 'block';
                    if (finishingSection) finishingSection.style.display = 'none';
                    if (displayFinishingNotice) displayFinishingNotice.style.display = 'block';

                    lengthInput.removeAttribute('required');
                    widthInput.removeAttribute('required');
                    qtyInput.removeAttribute('required');
                    sheetQtyInput.removeAttribute('required');
                } else {
                    if (materialLabel) materialLabel.textContent = 'Material Kertas / Stiker';
                    if (productionModeWrapper) productionModeWrapper.style.display = 'grid';
                    if (printColorField) printColorField.style.display = 'block';
                    if (displayFields) displayFields.style.display = 'none';
                    if (finishingSection) finishingSection.style.display = 'block';
                    if (displayFinishingNotice) displayFinishingNotice.style.display = 'none';

                    modeSelect.trigger('change');
                }

                updateSizeRowControls();
            }

            async function loadMaterials() {
                const locationId = locationSelect.val();
                const categoryId = categorySelect.val();
                const selectedCatOption = categorySelect.find('option:selected');
                const catName = (selectedCatOption.data('name') || selectedCatOption.text() || '').trim()
                    .toLowerCase();
                const isDisplay = catName.includes('display');
                const printColor = printColorSelect.val() || 'fc';
                const currentMaterialId = materialSelect.val();

                toggleDisplayMode(isDisplay);

                if (!locationId) {
                    materialSelect.empty();
                    materialSelect.append('<option value="">Pilih Lokasi terlebih dahulu</option>');
                    materialSelect.trigger('change.select2');
                    materialSelect.trigger('change');
                    if (materialHelp) {
                        materialHelp.textContent = 'Silakan pilih lokasi terlebih dahulu.';
                    }
                    return;
                }

                clearTimeout(calcDebounceTimer);
                materialSelect.prop('disabled', true);
                if (materialHelp) {
                    materialHelp.textContent = isDisplay ?
                        'Memuat produk & komponen display untuk lokasi terpilih...' :
                        'Memuat material untuk lokasi terpilih...';
                }

                try {
                    const url = new URL(getMaterialsUrl, window.location.origin);
                    url.searchParams.set('location_id', locationId);
                    if (categoryId) {
                        url.searchParams.set('category_id', categoryId);
                    }
                    if (!isDisplay) {
                        url.searchParams.set('print_color', printColor);
                    }

                    const response = await fetch(url.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const res = await response.json();

                    materialSelect.empty();
                    materialSelect.append('<option value="">' + (isDisplay ? 'Pilih Produk & Komponen Display' :
                        'Pilih Material') + '</option>');

                    if (response.ok && res.success && Array.isArray(res.data) && res.data.length > 0) {
                        if (isDisplay) {
                            res.data.forEach(function(item) {
                                const $option = $('<option>')
                                    .val(item.id)
                                    .text(item.name)
                                    .attr('data-is-display', 'true')
                                    .attr('data-display-name', item.display_name)
                                    .attr('data-package-qty', item.package_qty)
                                    .attr('data-sheet-qty', item.sheet_qty)
                                    .attr('data-gen1', item.general_price)
                                    .attr('data-gen2', item.general_price_2_side)
                                    .attr('data-div1', item.division_price)
                                    .attr('data-div2', item.division_price_2_side);
                                materialSelect.append($option);
                            });
                        } else {
                            // Kelompokkan data berdasarkan category_name
                            const grouped = {};
                            res.data.forEach(function(mat) {
                                const cat = mat.category_name || 'Lainnya';
                                if (!grouped[cat]) grouped[cat] = [];
                                grouped[cat].push(mat);
                            });

                            Object.keys(grouped).forEach(function(cName) {
                                const $optgroup = $('<optgroup>').attr('label', cName);
                                grouped[cName].forEach(function(mat) {
                                    const $option = $('<option>')
                                        .val(mat.id)
                                        .text(mat.name)
                                        .attr('data-category', mat.category_name)
                                        .attr('data-paper-cost', mat.paper_cost || 0)
                                        .attr('data-single-cost', mat.single_print_cost || 0)
                                        .attr('data-double-cost', mat.double_print_cost || 0);
                                    $optgroup.append($option);
                                });
                                materialSelect.append($optgroup);
                            });
                        }

                        // Re-select jika sebelumnya sudah memilih material yang sama
                        if (currentMaterialId && materialSelect.find(`option[value="${currentMaterialId}"]`)
                            .length > 0) {
                            materialSelect.val(currentMaterialId);
                        } else {
                            materialSelect.val('');
                        }

                        if (materialHelp) {
                            if (isDisplay) {
                                materialHelp.textContent = 'Pilih kombinasi produk display dan bahan cetak.';
                            } else {
                                const colorLabel = printColor === 'bw' ? 'Hitam Putih (BW)' : 'Full Color';
                                materialHelp.textContent =
                                    `Menampilkan material ${colorLabel} yang aktif pada kategori dan lokasi terpilih.`;
                            }
                        }
                    } else {
                        materialSelect.append(
                            `<option value="" disabled>${isDisplay ? 'Belum ada produk display di lokasi ini' : 'Belum ada material untuk kategori ini di lokasi ini'}</option>`
                        );
                        if (materialHelp) {
                            materialHelp.textContent = isDisplay ?
                                'Belum ada produk display yang dikonfigurasi untuk lokasi ini.' :
                                'Belum ada material di master untuk kategori dan lokasi terpilih.';
                        }
                    }
                } catch (err) {
                    console.error('Gagal mengambil material:', err);
                    materialSelect.empty();
                    materialSelect.append('<option value="" disabled>Gagal memuat material</option>');
                    if (materialHelp) {
                        materialHelp.textContent = 'Gagal memuat material dari server.';
                    }
                } finally {
                    materialSelect.prop('disabled', false);
                    materialSelect.trigger('change.select2');
                    materialSelect.trigger('change');
                }
            }

            // Event listener saat Lokasi, Kategori, atau Warna Cetak berubah
            locationSelect.on('change', loadMaterials);
            categorySelect.on('change', loadMaterials);
            printColorSelect.on('change', loadMaterials);

            // Panggil saat inisialisasi jika lokasi sudah terpilih
            if (locationSelect.val()) {
                loadMaterials();
            }

            materialSelect.on('change', function() {
                const opt = $(this).find(':selected');
                const isDisplay = opt.attr('data-is-display') === 'true';

                if (isDisplay) {
                    const pkgQty = parseInt(opt.attr('data-package-qty')) || 100;
                    const sheetQty = parseInt(opt.attr('data-sheet-qty')) || 4;
                    const dName = opt.attr('data-display-name') || 'Produk Display';

                    if (displayPackageSummary) {
                        displayPackageSummary.textContent =
                            `1 Box ${dName} berisi ${pkgQty} pcs. Memerlukan ${sheetQty} lembar A3+. Ongkos Die Cut dan Box KN sudah otomatis diperhitungkan.`;
                    }
                    if (displayQtyHelp) {
                        displayQtyHelp.textContent =
                            `1 Paket = ${pkgQty} pcs (Kebutuhan Cetak: ${sheetQty} Lembar A3+).`;
                    }
                    materialMasterInfo.style.display = 'none';
                } else {
                    const paperCost = parseFloat(opt.data('paper-cost') || opt.attr('data-paper-cost')) ||
                        0;
                    const singleCost = parseFloat(opt.data('single-cost') || opt.attr(
                        'data-single-cost')) || 0;
                    const doubleCost = parseFloat(opt.data('double-cost') || opt.attr(
                        'data-double-cost')) || 0;

                    if ($(this).val()) {
                        infoPaperCost.textContent = formatRupiah(paperCost);
                        infoSingleCost.textContent = formatRupiah(singleCost);
                        infoDoubleCost.textContent = formatRupiah(doubleCost);
                        materialMasterInfo.style.display = 'block';
                    } else {
                        materialMasterInfo.style.display = 'none';
                    }
                }
            });

            const laminationSelect = $('#lamination_type');
            const laminationMasterInfo = document.getElementById('laminationMasterInfo');
            const infoLaminationCost = document.getElementById('infoLaminationCost');

            laminationSelect.on('change', function() {
                const opt = $(this).find(':selected');
                const cost = parseFloat(opt.data('cost')) || 0;

                if ($(this).val() && $(this).val() !== 'none') {
                    infoLaminationCost.textContent = formatRupiah(cost);
                    laminationMasterInfo.style.display = 'block';
                } else {
                    laminationMasterInfo.style.display = 'none';
                }
            });

            /* =====================================================
               6. KOMPONEN TAMBAHAN DINAMIS
            ===================================================== */
            const addBtn = document.getElementById('addAdditionalComponentButton');
            const compContainer = document.getElementById('additionalComponentsContainer');
            let compIdx = 0;

            function formatAdditionalComponentNumber(value) {
                const rawValue = String(value || '').replace(/\D/g, '');
                if (!rawValue) {
                    return '';
                }
                return new Intl.NumberFormat('id-ID', {
                    maximumFractionDigits: 0
                }).format(Number(rawValue));
            }

            function updateAdditionalComponentNumbers() {
                const components = compContainer.querySelectorAll('.additional-component-item');
                components.forEach(function(component, index) {
                    const numberElement = component.querySelector('.additional-component-number');
                    if (numberElement) {
                        numberElement.textContent = index + 1;
                    }
                });
            }

            function calculateAdditionalComponentPrice(component) {
                const priceType = component.querySelector('.additional-component-price-type').value;
                const calculatedPriceInput = component.querySelector('.additional-component-calculated-price');

                if (priceType !== 'hpp_margin') {
                    calculatedPriceInput.value = 'Rp 0';
                    return;
                }

                const hpp = Number(
                    String(component.querySelector('.additional-component-hpp').value || '').replace(/\./g, '')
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
                calculatedPriceInput.value = formatRupiah(sellingPrice);
            }

            function initializeAdditionalComponent(component) {
                const priceTypeSelect = component.querySelector('.additional-component-price-type');
                const unitPriceWrapper = component.querySelector('.additional-component-unit-price-wrapper');
                const hppMarginWrapper = component.querySelector('.additional-component-hpp-margin-wrapper');
                const hppInput = component.querySelector('.additional-component-hpp');
                const unitPriceInput = component.querySelector('.additional-component-unit-price');
                const marginInput = component.querySelector('.additional-component-margin');
                const calculatedPriceInput = component.querySelector('.additional-component-calculated-price');

                unitPriceInput.addEventListener('input', function() {
                    this.value = formatAdditionalComponentNumber(this.value);
                    if (typeof triggerRealtimeCalculation === 'function') triggerRealtimeCalculation();
                });

                hppInput.addEventListener('input', function() {
                    this.value = formatAdditionalComponentNumber(this.value);
                    calculateAdditionalComponentPrice(component);
                    if (typeof triggerRealtimeCalculation === 'function') triggerRealtimeCalculation();
                });

                $(priceTypeSelect).on('change', function() {
                    if (this.value === 'hpp_margin') {
                        unitPriceWrapper.style.display = 'none';
                        hppMarginWrapper.style.display = 'block';
                        calculateAdditionalComponentPrice(component);
                    } else {
                        unitPriceWrapper.style.display = 'block';
                        hppMarginWrapper.style.display = 'none';
                        calculatedPriceInput.value = 'Rp 0';
                    }
                    if (typeof triggerRealtimeCalculation === 'function') triggerRealtimeCalculation();
                });

                marginInput.addEventListener('input', function() {
                    calculateAdditionalComponentPrice(component);
                    if (typeof triggerRealtimeCalculation === 'function') triggerRealtimeCalculation();
                });

                const compQtyInput = component.querySelector('.additional-component-qty');
                if (compQtyInput) {
                    compQtyInput.addEventListener('input', function() {
                        if (typeof triggerRealtimeCalculation === 'function') triggerRealtimeCalculation();
                    });
                }

                const removeButton = component.querySelector('.btn-remove-additional-component');
                removeButton.addEventListener('click', function() {
                    const pSelect = $(component).find('.additional-component-price-type');
                    const cSelect = $(component).find('.additional-component-type');

                    if (pSelect.hasClass('select2-hidden-accessible')) {
                        pSelect.select2('destroy');
                    }
                    if (cSelect.hasClass('select2-hidden-accessible')) {
                        cSelect.select2('destroy');
                    }

                    component.remove();
                    updateAdditionalComponentNumbers();
                    if (typeof triggerRealtimeCalculation === 'function') triggerRealtimeCalculation();
                });
            }

            function addAdditionalComponent() {
                const index = compIdx++;
                const componentHtml = `
                    <div class="additional-component-item" data-component-index="${index}" style="border: 1px solid var(--border-color, #e5e7eb); border-radius: 12px; padding: 20px; margin-bottom: 16px; background: rgba(0,0,0,0.01);">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px;">
                            <div style="font-size: 15px; font-weight: 600;">
                                Komponen Tambahan #<span class="additional-component-number">${index + 1}</span>
                            </div>
                            <button type="button" class="btn btn-danger btn-remove-additional-component" style="border: none; outline: none; border-radius: 8px; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; box-shadow: none;">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </div>

                        <div class="form-grid">
                            {{-- Tipe Komponen --}}
                            <div class="field">
                                <label class="field-label" for="additional_component_type_${index}">
                                    Tipe
                                </label>
                                <select id="additional_component_type_${index}" name="additional_components[${index}][type]" class="select select2 additional-component-type">
                                    <option value=""></option>
                                    <option value="Material">Material</option>
                                    <option value="Finishing">Finishing</option>
                                    <option value="Jasa Pemasangan">Jasa Pemasangan</option>
                                </select>
                            </div>

                            {{-- Nama Komponen --}}
                            <div class="field">
                                <label class="field-label" for="additional_component_name_${index}">
                                    Nama Komponen
                                </label>
                                <input type="text" id="additional_component_name_${index}" name="additional_components[${index}][name]" class="input additional-component-name" placeholder="Contoh: Mata Ayam, Dus Kemasan" autocomplete="off">
                            </div>

                            {{-- Qty --}}
                            <div class="field">
                                <label class="field-label" for="additional_component_qty_${index}">
                                    Qty
                                </label>
                                <input type="number" id="additional_component_qty_${index}" name="additional_components[${index}][qty]" class="input additional-component-qty" min="1" step="1" value="1">
                            </div>

                            {{-- Tipe Harga --}}
                            <div class="field">
                                <label class="field-label" for="additional_component_price_type_${index}">
                                    Tipe Harga
                                </label>
                                <select id="additional_component_price_type_${index}" name="additional_components[${index}][price_type]" class="select select2 additional-component-price-type">
                                    <option value="unit_price">Harga Satuan (Rp)</option>
                                    <option value="hpp_margin">HPP + Margin %</option>
                                </select>
                            </div>
                        </div>

                        {{-- HARGA SATUAN --}}
                        <div class="additional-component-unit-price-wrapper" style="margin-top: 18px;">
                            <div class="field">
                                <label class="field-label" for="additional_component_unit_price_${index}">
                                    Harga Satuan
                                </label>
                                <input type="text" id="additional_component_unit_price_${index}" name="additional_components[${index}][unit_price]" class="input additional-component-unit-price" inputmode="numeric" placeholder="Contoh: 200.000">
                                <small class="field-help">Harga jual per unit komponen.</small>
                            </div>
                        </div>

                        {{-- HPP + MARGIN --}}
                        <div class="additional-component-hpp-margin-wrapper" style="display: none; margin-top: 18px;">
                            <div class="form-grid">
                                {{-- HPP / Unit --}}
                                <div class="field">
                                    <label class="field-label" for="additional_component_hpp_${index}">
                                        HPP / Unit
                                    </label>
                                    <input type="text" id="additional_component_hpp_${index}" name="additional_components[${index}][hpp]" class="input additional-component-hpp" inputmode="numeric" placeholder="Contoh: 100.000">
                                    <small class="field-help">HPP per unit komponen.</small>
                                </div>

                                {{-- Margin --}}
                                <div class="field">
                                    <label class="field-label" for="additional_component_margin_${index}">
                                        Margin
                                    </label>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <input type="number" id="additional_component_margin_${index}" name="additional_components[${index}][margin]" class="input additional-component-margin" min="0" max="99.99" step="0.01" placeholder="Contoh: 50">
                                        <span>%</span>
                                    </div>
                                    <small class="field-help">Margin dihitung berdasarkan harga jual.</small>
                                </div>
                            </div>

                            {{-- Harga Jual / Unit --}}
                            <div class="field" style="margin-top: 18px;">
                                <label class="field-label">
                                    Harga Jual / Unit
                                </label>
                                <input type="text" class="input additional-component-calculated-price" value="Rp 0" readonly>
                                <small class="field-help">Otomatis dihitung dari HPP dan margin.</small>
                            </div>
                        </div>
                    </div>
                `;

                compContainer.insertAdjacentHTML('beforeend', componentHtml);
                const component = compContainer.lastElementChild;

                $(component).find('.additional-component-price-type').select2({
                    width: '100%',
                    placeholder: 'Pilih...'
                });

                $(component).find('.additional-component-type').select2({
                    width: '100%',
                    placeholder: 'Pilih...'
                });

                initializeAdditionalComponent(component);
                updateAdditionalComponentNumbers();
            }

            if (addBtn) {
                addBtn.addEventListener('click', addAdditionalComponent);
            }

            /* =====================================================
               7. DISCOUNT RADIO TOGGLE & NOMINAL RUPIAH FORMAT
            ===================================================== */
            discountRadios.forEach(radio => {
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
                });
            });

            discountValueInput.addEventListener('input', function() {
                const selectedType = document.querySelector('input[name="discount_type"]:checked')?.value;

                if (selectedType === 'percentage') {
                    // Hanya izinkan angka dan satu titik desimal
                    let value = this.value.replace(/[^0-9.]/g, '');
                    const parts = value.split('.');
                    if (parts.length > 2) {
                        value = parts[0] + '.' + parts.slice(1).join('');
                    }
                    this.value = value;
                }

                if (selectedType === 'nominal') {
                    // Format ribuan menggunakan titik
                    const rawValue = this.value.replace(/\D/g, '');
                    this.value = rawValue ?
                        new Intl.NumberFormat('id-ID', {
                            maximumFractionDigits: 0
                        }).format(Number(rawValue)) :
                        '';
                }
            });

            /* =====================================================
               8. MODAL CONTROLS (QUOTATION & TECHNICAL)
            ===================================================== */
            let lastCalculatedData = null;
            let quotationQueue = [];
            let quotationQueueSeq = 1;
            const A3_LEMBAR_UNIT_ID = '{{ $cetakiaLembarUnitId ?? '019b8a5f-486a-7779-a895-9cbfce459ae8' }}';

            function setTxt(id, val) {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            }

            function escapeHtmlA3(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            const a3LayoutPreviewColors = ['#2563eb', '#f97316', '#10b981', '#a855f7', '#e11d48', '#0891b2'];

            function drawA3LayoutCanvas(canvas, placements) {
                if (!canvas) return false;

                const context = canvas.getContext('2d');
                const canvasWidth = canvas.width;
                const canvasHeight = canvas.height;
                const sheetLength = 48.5;
                const sheetWidth = 32.5;
                const printableLength = 47.5;
                const printableWidth = 31.5;
                const padding = Math.min(canvasWidth, canvasHeight) * 0.06;
                const scale = Math.min(
                    (canvasWidth - padding * 2) / sheetLength,
                    (canvasHeight - padding * 2) / sheetWidth
                );
                const renderedSheetLength = sheetLength * scale;
                const renderedSheetWidth = sheetWidth * scale;
                const sheetX = (canvasWidth - renderedSheetLength) / 2;
                const sheetY = (canvasHeight - renderedSheetWidth) / 2;
                const printX = sheetX + ((sheetLength - printableLength) / 2) * scale;
                const printY = sheetY + ((sheetWidth - printableWidth) / 2) * scale;

                context.clearRect(0, 0, canvasWidth, canvasHeight);
                context.fillStyle = '#e2e8f0';
                context.fillRect(0, 0, canvasWidth, canvasHeight);
                context.fillStyle = '#ffffff';
                context.fillRect(sheetX, sheetY, renderedSheetLength, renderedSheetWidth);
                context.strokeStyle = '#64748b';
                context.lineWidth = Math.max(1, canvasWidth / 900);
                context.strokeRect(sheetX, sheetY, renderedSheetLength, renderedSheetWidth);
                context.setLineDash([canvasWidth / 150, canvasWidth / 120]);
                context.strokeStyle = '#94a3b8';
                context.strokeRect(printX, printY, printableLength * scale, printableWidth * scale);
                context.setLineDash([]);

                if (!Array.isArray(placements) || placements.length === 0) return false;

                for (const placement of placements) {
                    const x = Number(placement.x);
                    const y = Number(placement.y);
                    const length = Number(placement.length);
                    const width = Number(placement.width);
                    const index = Number(placement.index);
                    if (![x, y, length, width, index].every(Number.isFinite) ||
                        x < 0 || y < 0 || length <= 0 || width <= 0 ||
                        x + length > printableLength + 0.01 ||
                        y + width > printableWidth + 0.01 ||
                        index < 0) {
                        return false;
                    }

                    const boxX = printX + x * scale;
                    const boxY = printY + y * scale;
                    const boxWidth = length * scale;
                    const boxHeight = width * scale;
                    context.fillStyle = a3LayoutPreviewColors[index % a3LayoutPreviewColors.length];
                    context.globalAlpha = 0.78;
                    context.fillRect(boxX, boxY, boxWidth, boxHeight);
                    context.globalAlpha = 1;
                    context.strokeStyle = '#ffffff';
                    context.lineWidth = Math.max(1, canvasWidth / 1000);
                    context.strokeRect(boxX, boxY, boxWidth, boxHeight);

                    if (boxWidth > canvasWidth * 0.045 && boxHeight > canvasHeight * 0.07) {
                        context.fillStyle = '#ffffff';
                        context.font = `600 ${Math.max(11, canvasWidth / 48)}px sans-serif`;
                        context.textAlign = 'center';
                        context.textBaseline = 'middle';
                        context.fillText(String(index + 1), boxX + boxWidth / 2, boxY + boxHeight / 2);
                    }
                }

                return true;
            }

            function getA3LayoutPreviewPageCount(resultData) {
                if (!resultData || !Array.isArray(resultData.layout_preview_sheets) || resultData
                    .layout_preview_sheets.length === 0) {
                    return 1;
                }

                return resultData.layout_preview_sheets.reduce(function(total, sheet) {
                    return total + Math.max(1, Number(sheet.repeat_count) || 1);
                }, 0);
            }

            function getA3LayoutPreviewPage(resultData, pageIndex) {
                const sheetPatterns = resultData && Array.isArray(resultData.layout_preview_sheets) ?
                    resultData.layout_preview_sheets : [];
                if (sheetPatterns.length > 0) {
                    let remainingPageIndex = pageIndex;
                    for (const sheet of sheetPatterns) {
                        const repeatCount = Math.max(1, Number(sheet.repeat_count) || 1);
                        if (remainingPageIndex < repeatCount) return sheet;
                        remainingPageIndex -= repeatCount;
                    }
                    return null;
                }

                return resultData ? {
                    items: resultData.first_sheet_items || [],
                    layout: resultData.layout_preview || [],
                    preview_truncated: Boolean(resultData.layout_preview_truncated)
                } : null;
            }

            function getA3LayoutPreviewItemCount(items) {
                return Array.isArray(items) ? items.reduce(function(total, item) {
                    return total + (Number(item.qty) || 0);
                }, 0) : 0;
            }

            function createA3LayoutPreviewLegend(items) {
                const legend = document.createElement('div');
                legend.className = 'a3-layout-preview-legend';
                legend.setAttribute('aria-label', 'Legenda ukuran produk');

                if (Array.isArray(items)) {
                    items.forEach(function(item) {
                        const legendItem = document.createElement('span');
                        legendItem.className = 'a3-layout-preview-legend-item';
                        const color = a3LayoutPreviewColors[Number(item.index) % a3LayoutPreviewColors
                            .length];
                        const swatch = document.createElement('span');
                        swatch.setAttribute('aria-hidden', 'true');
                        swatch.style.cssText =
                            `width: 12px; height: 12px; border-radius: 3px; background: ${color};`;
                        const label = document.createElement('span');
                        label.textContent =
                            `Ukuran ${Number(item.index) + 1}: ${Number(item.length).toLocaleString('id-ID')} × ${Number(item.width).toLocaleString('id-ID')} cm · ${Number(item.qty).toLocaleString('id-ID')} pcs`;
                        legendItem.append(swatch, label);
                        legend.appendChild(legendItem);
                    });
                }

                return legend;
            }

            function clearA3VerticalPreview() {
                if (verticalPreviewScrollHandler) {
                    layoutPreviewContent.removeEventListener('scroll', verticalPreviewScrollHandler);
                    verticalPreviewScrollHandler = null;
                }
                if (verticalPreviewObserver) {
                    verticalPreviewObserver.disconnect();
                    verticalPreviewObserver = null;
                }
                layoutPreviewVerticalList.innerHTML = '';
                verticalPreviewLoadedCount = 0;
            }

            function createA3VerticalPreviewSheet(pageIndex) {
                const resultData = activeA3LayoutPreviewData;
                const page = getA3LayoutPreviewPage(resultData, pageIndex);
                if (!page) return null;

                const sheet = document.createElement('article');
                sheet.className = 'a3-layout-preview-sheet';
                sheet.dataset.pageIndex = String(pageIndex);

                const title = document.createElement('div');
                title.className = 'a3-layout-preview-sheet-title';
                title.textContent = `Lembar ${pageIndex + 1} dari ${getA3LayoutPreviewPageCount(resultData)}`;

                const image = document.createElement('div');
                image.className = 'a3-layout-preview-sheet-image';
                image.dataset.pageIndex = String(pageIndex);
                image.setAttribute('role', 'img');
                image.setAttribute('aria-label', `Preview susunan lembar ${pageIndex + 1}`);

                const count = document.createElement('div');
                count.className = 'a3-layout-preview-sheet-count';
                count.textContent =
                    `${getA3LayoutPreviewItemCount(page.items).toLocaleString('id-ID')} pcs pada lembar ini`;

                sheet.append(title, image, count, createA3LayoutPreviewLegend(page.items));

                return sheet;
            }

            function loadNextA3VerticalPreviewBatch() {
                const pageCount = getA3LayoutPreviewPageCount(activeA3LayoutPreviewData);
                const batchEnd = Math.min(verticalPreviewLoadedCount + verticalPreviewBatchSize, pageCount);

                while (verticalPreviewLoadedCount < batchEnd) {
                    const sheet = createA3VerticalPreviewSheet(verticalPreviewLoadedCount);
                    if (sheet) {
                        layoutPreviewVerticalList.appendChild(sheet);
                        const image = sheet.querySelector('.a3-layout-preview-sheet-image');
                        if (verticalPreviewObserver) verticalPreviewObserver.observe(image);
                    }
                    verticalPreviewLoadedCount += 1;
                }
            }

            function prepareA3VerticalPreview() {
                clearA3VerticalPreview();
                if (!activeA3LayoutPreviewData) return;

                if ('IntersectionObserver' in window) {
                    verticalPreviewObserver = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            const image = entry.target;
                            const pageIndex = Number(image.dataset.pageIndex);
                            const existingCanvas = image.querySelector('canvas');
                            if (entry.isIntersecting) {
                                if (existingCanvas) return;
                                const page = getA3LayoutPreviewPage(activeA3LayoutPreviewData,
                                    pageIndex);
                                if (!page) return;
                                const canvas = document.createElement('canvas');
                                canvas.width = 900;
                                canvas.height = 600;
                                canvas.setAttribute('aria-hidden', 'true');
                                if (drawA3LayoutCanvas(canvas, page.layout)) image.appendChild(
                                    canvas);
                            } else if (existingCanvas) {
                                existingCanvas.remove();
                            }
                        });
                    }, {
                        root: layoutPreviewContent,
                        rootMargin: '500px 0px'
                    });
                }

                loadNextA3VerticalPreviewBatch();
                verticalPreviewScrollHandler = function() {
                    const nearBottom = layoutPreviewContent.scrollTop + layoutPreviewContent.clientHeight >=
                        layoutPreviewContent.scrollHeight - 500;
                    if (nearBottom && verticalPreviewLoadedCount < getA3LayoutPreviewPageCount(
                            activeA3LayoutPreviewData)) {
                        loadNextA3VerticalPreviewBatch();
                    }
                };
                layoutPreviewContent.addEventListener('scroll', verticalPreviewScrollHandler, {
                    passive: true
                });

                if (layoutPreviewContent.scrollHeight <= layoutPreviewContent.clientHeight + 20) {
                    verticalPreviewScrollHandler();
                }
            }

            function setA3LayoutPreviewMode(mode) {
                a3LayoutPreviewMode = mode === 'vertical' ? 'vertical' : 'slider';
                layoutPreviewModeButtons.forEach(function(button) {
                    button.setAttribute('aria-pressed', String(button.dataset.a3PreviewMode ===
                        a3LayoutPreviewMode));
                });

                const isVertical = a3LayoutPreviewMode === 'vertical';
                layoutPreviewSlider.style.display = isVertical ? 'none' : 'block';
                layoutPreviewVertical.style.display = isVertical ? 'block' : 'none';
                if (isVertical) {
                    layoutPreviewContent.scrollTop = 0;
                    prepareA3VerticalPreview();
                    renderA3LayoutPreviewPage();
                } else {
                    clearA3VerticalPreview();
                    renderA3LayoutPreviewPage();
                }
            }

            function renderA3LayoutPreviewPage() {
                const resultData = activeA3LayoutPreviewData;
                const pageCount = getA3LayoutPreviewPageCount(resultData);
                const pageNumber = activeA3LayoutPreviewPage + 1;
                if (a3LayoutPreviewMode === 'vertical') {
                    layoutPreviewNavigation.style.display = 'none';
                    const firstPage = getA3LayoutPreviewPage(resultData, 0);
                    const gapMm = Number(resultData && resultData.cutting_gap_mm || 0);
                    const note = firstPage && firstPage.preview_truncated ?
                        `Preview lembar dibatasi maksimal 500 potongan; jumlah produksi tetap menggunakan seluruh kuantitas. Celah cutting: ${gapMm} mm.` :
                        `Area cetak efektif 47,5 × 31,5 cm · Celah cutting: ${gapMm} mm · Semua lembar dapat ditelusuri dengan scroll.`;
                    setTxt('a3LayoutPreviewFootnote', note);
                    setTxt(
                        'a3LayoutPreviewSummary',
                        resultData ?
                        `Menampilkan preview ${pageCount.toLocaleString('id-ID')} lembar secara vertikal · Total kebutuhan ${Number(resultData.total_sheets || 0).toLocaleString('id-ID')} lembar A3+.` :
                        'Belum ada hasil layout.'
                    );
                    return;
                }
                const page = getA3LayoutPreviewPage(resultData, activeA3LayoutPreviewPage);
                const pageIsValid = Boolean(page && drawA3LayoutCanvas(layoutPreviewLarge, page.layout));
                if (!pageIsValid) drawA3LayoutCanvas(layoutPreviewLarge, []);

                layoutPreviewNavigation.style.display = pageCount > 1 && a3LayoutPreviewMode === 'slider' ? 'flex' :
                    'none';
                layoutPreviewPageLabel.textContent = `Lembar ${pageNumber} dari ${pageCount}`;
                layoutPreviewPreviousButton.disabled = activeA3LayoutPreviewPage <= 0;
                layoutPreviewNextButton.disabled = activeA3LayoutPreviewPage >= pageCount - 1;

                setTxt(
                    'a3LayoutPreviewSummary',
                    pageIsValid ?
                    `Susunan lembar ${pageNumber}: ${getA3LayoutPreviewItemCount(page.items).toLocaleString('id-ID')} pcs · Total kebutuhan ${Number(resultData.total_sheets || 0).toLocaleString('id-ID')} lembar A3+.` :
                    (resultData ? 'Preview layout pada lembar ini tidak valid.' : 'Belum ada hasil layout.')
                );

                const legend = document.getElementById('a3LayoutPreviewLegend');
                const nextLegend = createA3LayoutPreviewLegend(pageIsValid ? page.items : []);
                nextLegend.id = 'a3LayoutPreviewLegend';
                legend.replaceWith(nextLegend);

                const gapMm = Number(resultData && resultData.cutting_gap_mm || 0);
                const note = page && page.preview_truncated ?
                    `Preview lembar ini dibatasi maksimal 500 potongan; jumlah produksi tetap menggunakan seluruh kuantitas. Celah cutting: ${gapMm} mm.` :
                    `Area cetak efektif 47,5 × 31,5 cm · Celah cutting: ${gapMm} mm · Gambar menunjukkan susunan pada lembar yang dipilih.`;
                setTxt('a3LayoutPreviewFootnote', note);
            }

            function renderA3LayoutPreview(resultData) {
                clearA3VerticalPreview();
                const previewItems = resultData && Array.isArray(resultData.layout_preview) ?
                    resultData.layout_preview : [];
                const hasPreview = previewItems.length > 0;
                activeA3LayoutPreviewData = hasPreview ? resultData : null;
                activeA3LayoutPreviewPage = 0;

                const firstPage = getA3LayoutPreviewPage(activeA3LayoutPreviewData, 0);
                const firstPageIsValid = Boolean(firstPage && drawA3LayoutCanvas(layoutPreviewThumbnail, firstPage
                    .layout));
                if (!firstPageIsValid) drawA3LayoutCanvas(layoutPreviewThumbnail, []);

                const firstSheetCount = firstPageIsValid ?
                    getA3LayoutPreviewItemCount(firstPage.items) :
                    0;
                layoutPreviewModeSwitch.style.display = firstPageIsValid ? 'flex' : 'none';
                layoutPreviewTrigger.disabled = !firstPageIsValid;
                setTxt(
                    'a3LayoutPreviewTriggerLabel',
                    firstPageIsValid ?
                    `${firstSheetCount.toLocaleString('id-ID')} pcs · ${Number(resultData.total_sheets || 0).toLocaleString('id-ID')} lembar` :
                    (hasPreview ? 'Preview layout tidak valid' : 'Lengkapi ukuran untuk melihat preview')
                );
                setTxt(
                    'a3LayoutPreviewHint',
                    firstPageIsValid ?
                    'Klik gambar untuk melihat susunan lembar lebih jelas.' :
                    'Preview contoh susunan pada lembar pertama akan tampil setelah kalkulasi selesai.'
                );
                renderA3LayoutPreviewPage();
                if (firstPageIsValid && a3LayoutPreviewMode === 'vertical' && layoutPreviewModal.classList.contains(
                        'is-open')) {
                    prepareA3VerticalPreview();
                    renderA3LayoutPreviewPage();
                }
            }

            layoutPreviewModeButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    setA3LayoutPreviewMode(button.dataset.a3PreviewMode);
                });
            });
            layoutPreviewPreviousButton.addEventListener('click', function() {
                if (activeA3LayoutPreviewPage <= 0) return;
                activeA3LayoutPreviewPage -= 1;
                renderA3LayoutPreviewPage();
            });
            layoutPreviewNextButton.addEventListener('click', function() {
                if (activeA3LayoutPreviewPage >= getA3LayoutPreviewPageCount(activeA3LayoutPreviewData) - 1)
                    return;
                activeA3LayoutPreviewPage += 1;
                renderA3LayoutPreviewPage();
            });

            function openA3LayoutPreview() {
                if (layoutPreviewTrigger.disabled) return;
                setA3LayoutPreviewMode('slider');
                activeA3LayoutPreviewPage = 0;
                renderA3LayoutPreviewPage();
                layoutPreviewModal.classList.add('is-open');
                layoutPreviewModal.setAttribute('aria-hidden', 'false');
                const closeButton = layoutPreviewModal.querySelector('[data-close-a3-layout-preview]');
                if (closeButton) closeButton.focus();
            }

            function closeA3LayoutPreview() {
                layoutPreviewModal.classList.remove('is-open');
                layoutPreviewModal.setAttribute('aria-hidden', 'true');
                clearA3VerticalPreview();
                layoutPreviewTrigger.focus();
            }

            layoutPreviewTrigger.addEventListener('click', openA3LayoutPreview);
            layoutPreviewCloseButtons.forEach(function(button) {
                button.addEventListener('click', closeA3LayoutPreview);
            });
            layoutPreviewModal.addEventListener('click', function(event) {
                if (event.target === layoutPreviewModal) closeA3LayoutPreview();
            });
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && layoutPreviewModal.classList.contains('is-open')) {
                    closeA3LayoutPreview();
                }
            });
            renderA3LayoutPreview(null);

            function readActiveGlobalDiscount(subTotal) {
                const checkedRadio = document.querySelector('input[name="discount_type"]:checked');
                const activeType = checkedRadio ? checkedRadio.value : 'none';
                const rawInput = (document.getElementById('discount_value')?.value || '').trim();

                if (activeType === 'percentage') {
                    const normalizedPct = parseFloat(rawInput.replace(',', '.')) || 0;
                    const clampedPct = Math.max(0, Math.min(100, normalizedPct));
                    const amount = Math.min(subTotal, Math.round(((subTotal * clampedPct) / 100) * 100) / 100);
                    return {
                        type: 'percent',
                        rawType: 'percentage',
                        value: clampedPct,
                        amount,
                        label: `${clampedPct}%`
                    };
                }

                if (activeType === 'nominal') {
                    const nominal = Math.max(0, parseFloat(rawInput.replace(/\./g, '').replace(',', '.')) || 0);
                    const amount = Math.min(subTotal, Math.round(nominal * 100) / 100);
                    return {
                        type: 'nominal',
                        rawType: 'nominal',
                        value: nominal,
                        amount,
                        label: 'Nominal'
                    };
                }

                return {
                    type: 'percent',
                    rawType: 'none',
                    value: 0,
                    amount: 0,
                    label: ''
                };
            }

            function buildA3QueueItemFromCalc(calcData) {
                const rawColor = String(calcData.print_color || $('#print_color').val() || '').toLowerCase();
                const isBw = (rawColor === 'bw' || rawColor.includes('hitam') || rawColor.includes('b/w'));
                const printColorText = isBw ? 'Hitam Putih' : 'Full Color';
                const printSideVal = calcData.print_side || $('#print_side').val() || '1';
                const printSideText = String(printSideVal).includes('2') ? '2 Sisi' : '1 Sisi';
                const sizeText = calcData.finished_size ? String(calcData.finished_size).replace(/×/g, 'x') : '-';

                const isDisplayCalc = String(calcData.production_mode || '').toLowerCase().includes('display');
                const itemName = (calcData.material_name || 'Digital Print A3+').trim();
                const finishingParts = [];
                if (calcData.lamination && Number(calcData.lamination_subtotal) > 0) {
                    finishingParts.push(calcData.lamination_name || 'Laminasi');
                }
                if (calcData.cutting && Number(calcData.cutting_subtotal) > 0) {
                    finishingParts.push(calcData.cutting_name || 'Cutting');
                }
                const finishingSummary = isDisplayCalc && calcData.finishing_summary ?
                    calcData.finishing_summary :
                    (finishingParts.length > 0 ? finishingParts.join(', ') : 'Tanpa Finishing');

                const itemDesc = isDisplayCalc ? [
                    (calcData.material_name || '-'),
                    printColorText + '_' + printSideText,
                    sizeText,
                    'Imposisi ' + (calcData.imposition_info || '-'),
                    finishingSummary
                ].join('_') : [
                    (calcData.material_name || '-'),
                    printColorText + '_' + printSideText,
                    sizeText,
                    'Imposisi ' + (calcData.imposition_info || '-'),
                    calcData.lamination ? (calcData.lamination_name || 'Laminasi') : 'Tanpa Laminasi',
                    calcData.cutting ? (calcData.cutting_name || 'Cutting') : 'Tanpa Cutting'
                ].join('_');

                const qtySheets = parseInt(calcData.total_sheets, 10) || parseInt($('#sheet_qty').val(), 10) || 1;
                const rawSubtotal = Number(calcData.subtotal) || 0;
                const unitPrice = qtySheets > 0 ?
                    Math.round((rawSubtotal / qtySheets) * 100) / 100 :
                    Math.round(rawSubtotal * 100) / 100;
                const lineAmount = Math.round(qtySheets * unitPrice * 100) / 100;
                const totalHpp = Math.round((Number(calcData.total_hpp) || 0) * 100) / 100;
                const hppPerUnit = qtySheets > 0 ? Math.round((totalHpp / qtySheets) * 100) / 100 : totalHpp;
                const profit = Math.round((lineAmount - totalHpp) * 100) / 100;
                const margin = lineAmount > 0 ? (profit / lineAmount) * 100 : 0;
                const markup = totalHpp > 0 ? (profit / totalHpp) * 100 : 0;

                const isLayoutMode = !isDisplayCalc && ($('#production_mode').val() === 'layout' || calcData
                    .production_mode === 'Hitung Layout');
                const pcsQty = isDisplayCalc ?
                    (parseInt(calcData.qty, 10) || qtySheets) :
                    (isLayoutMode ? (parseInt(calcData.qty, 10) || parseInt($('#qty').val(), 10) || qtySheets) :
                        qtySheets);
                const leadTimeDays = parseInt(calcData.estimation_time || document.getElementById('estimation_time')
                    ?.value || 1, 10) || 1;
                const additionalComponents = Array.isArray(calcData.additional_components) ?
                    JSON.parse(JSON.stringify(calcData.additional_components)) : [];

                const specsSummary = [
                    `${sizeText}`,
                    `${printColorText} ${printSideText}`,
                    `${pcsQty.toLocaleString('id-ID')} pcs (${qtySheets.toLocaleString('id-ID')} lbr A3+)`,
                    finishingSummary
                ].join(' · ');

                return {
                    queueId: quotationQueueSeq++,
                    locationId: String($('#location_id').val() || ''),
                    locationName: calcData.location_name || $('#location_id option:selected').text().trim() || '-',
                    priceType: $('#price_type').val() || 'general',
                    priceTypeLabel: calcData.price_type || ($('#price_type').val() === 'division' ? 'Harga Divisi' :
                        'Harga Umum'),
                    productionMode: $('#production_mode').val() || 'layout',
                    productionModeLabel: calcData.production_mode || (isLayoutMode ? 'Hitung Layout' :
                        'Direct Sheet'),
                    itemName,
                    materialName: calcData.material_name || '',
                    itemDesc,
                    specsSummary,
                    finishingSummary,
                    colorSide: calcData.color_side || `${printColorText} · ${printSideText}`,
                    printSideLabel: printSideText === '2 Sisi' ? '2 Sisi Bolak-Balik' : '1 Sisi',
                    finishedSize: calcData.finished_size || '-',
                    impositionInfo: calcData.imposition_info || `${qtySheets} Lembar A3+`,
                    pcsQty,
                    qtySheets,
                    unitPrice,
                    lineAmount,
                    totalHpp,
                    hppPerUnit,
                    profit,
                    margin,
                    markup,
                    printSubtotal: Number(calcData.print_subtotal) || 0,
                    printHpp: Number(calcData.print_hpp ?? calcData.print_total_hpp) || 0,
                    lamination: Boolean(calcData.lamination),
                    laminationName: calcData.lamination_name || 'Tanpa Laminasi',
                    laminationSubtotal: Number(calcData.lamination_subtotal) || 0,
                    laminationHpp: Number(calcData.lamination_hpp) || 0,
                    cutting: Boolean(calcData.cutting),
                    cuttingName: calcData.cutting_name || 'Tanpa Cutting',
                    cuttingSubtotal: Number(calcData.cutting_subtotal) || 0,
                    cuttingHpp: Number(calcData.cutting_hpp) || 0,
                    isPotong: Boolean(calcData.is_potong),
                    extraSubtotal: Number(calcData.extra_subtotal) || 0,
                    extraTotalHpp: Number(calcData.extra_total_hpp) || 0,
                    additionalComponents,
                    leadTimeDays,
                    technicalDetails: {
                        material_name: calcData.material_name || '',
                        print_color: calcData.print_color || $('#print_color').val(),
                        print_side: calcData.print_side || $('#print_side').val(),
                        finished_size: calcData.finished_size || '',
                        total_sheets: qtySheets,
                        pcs_qty: pcsQty,
                        imposition_info: calcData.imposition_info || '',
                        lamination: Boolean(calcData.lamination),
                        lamination_name: calcData.lamination_name || '',
                        lamination_cost: Number(calcData.lamination_subtotal) || 0,
                        cutting: Boolean(calcData.cutting),
                        cutting_name: calcData.cutting_name || '',
                        cutting_cost: Number(calcData.cutting_subtotal) || 0,
                        size_items: calcData.size_items || [],
                        first_sheet_items: calcData.first_sheet_items || [],
                        additional_components: additionalComponents,
                        production_mode: $('#production_mode').val() || 'layout'
                    }
                };
            }

            function computeQueueQuotationSummary() {
                const count = quotationQueue.length;
                const subTotal = Math.round(quotationQueue.reduce((sum, it) => sum + (Number(it.lineAmount) || 0),
                    0) * 100) / 100;
                const disc = readActiveGlobalDiscount(subTotal);
                const dpp = Math.max(0, Math.round((subTotal - disc.amount) * 100) / 100);
                const isTax = $('#tax_enabled_check').is(':checked');
                const taxAmount = isTax ? Math.round(((dpp * 11) / 100) * 100) / 100 : 0;
                const grandTotal = Math.round((dpp + taxAmount) * 100) / 100;
                const totalHpp = Math.round(quotationQueue.reduce((sum, it) => sum + (Number(it.totalHpp) || 0),
                    0) * 100) / 100;
                const profit = Math.round((grandTotal - totalHpp) * 100) / 100;
                const margin = grandTotal > 0 ? (profit / grandTotal) * 100 : 0;
                const markup = totalHpp > 0 ? (profit / totalHpp) * 100 : 0;
                const totalSheets = quotationQueue.reduce((sum, it) => sum + (it.qtySheets || 0), 0);
                const totalPcs = quotationQueue.reduce((sum, it) => sum + (it.pcsQty || 0), 0);
                const maxLeadTimeDays = count > 0 ? Math.max(...quotationQueue.map(it => it.leadTimeDays || 1)) : 1;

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
                    totalHpp,
                    profit,
                    margin,
                    markup,
                    totalSheets,
                    totalPcs,
                    maxLeadTimeDays
                };
            }

            function toCetakiaItemObject(qItem) {
                return {
                    type: 'product',
                    item: qItem.itemName,
                    category: 'Digital Print A3+',
                    material_name: qItem.materialName,
                    description: qItem.itemDesc,
                    qty: qItem.qtySheets,
                    price: qItem.unitPrice,
                    unit_id: A3_LEMBAR_UNIT_ID,
                    unit_name: 'Lembar',
                    unit_code: 'lbr',
                    amount: qItem.lineAmount,
                    hpp_per_unit: qItem.hppPerUnit,
                    total_hpp: qItem.totalHpp,
                    profit: qItem.profit,
                    margin_percent: Math.round((qItem.margin || 0) * 100) / 100,
                    markup_percent: Math.round((qItem.markup || 0) * 100) / 100,
                    technical_details: qItem.technicalDetails
                };
            }

            function syncStickyVisibility(isActiveReady) {
                const emptyEl = document.getElementById('liveEmptyState');
                const resultEl = document.getElementById('liveResultContainer');
                const footerWrap = document.getElementById('quotationSummaryFooterWrap');
                const hasQueue = quotationQueue.length > 0;

                if (emptyEl) {
                    emptyEl.style.display = isActiveReady ? 'none' : 'block';
                    emptyEl.classList.toggle('is-compact', hasQueue);
                    setTxt('liveEmptyTitle', hasQueue ? 'Pilih Material Item Berikutnya' :
                        'Kalkulasi Otomatis Siap');
                    const emptyDescEl = document.getElementById('liveEmptyDesc');
                    if (emptyDescEl) {
                        emptyDescEl.innerHTML = hasQueue ?
                            `Daftar penawaran berisi <strong>${quotationQueue.length} item</strong> tetap tersimpan di bawah. Pilih <strong>Material</strong> pada kategori aktif jika ingin menambahkan item baru.` :
                            'Silakan lengkapi pilihan <strong>Material</strong> dan <strong>Kuantiti</strong> cetak untuk melihat kalkulasi harga real-time.';
                    }
                }
                if (resultEl) {
                    resultEl.style.display = isActiveReady ? 'block' : 'none';
                }
                if (footerWrap) {
                    footerWrap.style.display = (isActiveReady || hasQueue) ? 'block' : 'none';
                }
            }

            function renderQuotationQueuePanel() {
                const listWrap = document.getElementById('quotationQueueListWrap');
                const listEl = document.getElementById('quotationQueueList');
                const multiTotals = document.getElementById('quotationQueueTotals');
                const singleTotals = document.getElementById('singleQuoteTotals');
                const isMulti = quotationQueue.length > 0;

                syncStickyVisibility(Boolean(lastCalculatedData));

                if (!isMulti) {
                    if (listWrap) listWrap.style.display = 'none';
                    if (listEl) listEl.innerHTML = '';
                    if (multiTotals) multiTotals.style.display = 'none';
                    if (singleTotals) singleTotals.style.display = 'flex';
                    setTxt('btnOpenQuotationLabel', 'Preview & Cetak Surat Penawaran');
                    setTxt('btnOpenTechnicalLabel', 'Detail Rincian Estimasi (HPP & Biaya)');
                    setTxt('btnCopyWaLabel', 'Salin Penawaran WhatsApp');
                    setTxt('btnSendCetakiaLabel', 'Kirim Penawaran ke Cetakia');
                    return;
                }

                const s = computeQueueQuotationSummary();
                if (listWrap) listWrap.style.display = 'block';
                if (multiTotals) multiTotals.style.display = 'flex';
                if (singleTotals) singleTotals.style.display = 'none';
                setTxt('queueCountBadge', `${s.count} Item`);
                setTxt('queueTotalSheetsText', `${s.totalSheets.toLocaleString('id-ID')} Lembar`);
                setTxt('queueSubtotalVal', formatRupiah(s.subTotal));
                setTxt('queueTotalHppVal', formatRupiah(s.totalHpp));
                setTxt('queueTotalProfitVal', formatRupiah(s.profit));
                setTxt('queueGrandTotalVal', formatRupiah(s.grandTotal));

                const qDiscRow = document.getElementById('queueDiscountRow');
                if (qDiscRow) {
                    if (s.discountAmount > 0) {
                        qDiscRow.style.display = 'flex';
                        setTxt('queueDiscountLabel', s.discountLabel || '-');
                        setTxt('queueDiscountVal', '- ' + formatRupiah(s.discountAmount));
                    } else {
                        qDiscRow.style.display = 'none';
                    }
                }

                const qTaxRow = document.getElementById('queueTaxRow');
                if (qTaxRow) {
                    if (s.isTax) {
                        qTaxRow.style.display = 'flex';
                        setTxt('queueTaxVal', '+ ' + formatRupiah(s.taxAmount));
                    } else {
                        qTaxRow.style.display = 'none';
                    }
                }

                if (listEl) {
                    listEl.innerHTML = s.items.map((it, idx) => {
                        const extraBadge = it.additionalComponents.length > 0 ?
                            ` &middot; +${it.additionalComponents.length} komponen` :
                            '';
                        return `
                            <div class="quote-queue-item">
                                <div class="quote-queue-item-main">
                                    <div class="quote-queue-item-top">
                                        <span class="quote-queue-item-idx">#${idx + 1}</span>
                                        <span class="quote-queue-item-name">${escapeHtmlA3(it.itemName)}</span>
                                    </div>
                                    <div class="quote-queue-item-meta">
                                        ${escapeHtmlA3(it.specsSummary)}${extraBadge}
                                    </div>
                                </div>
                                <div class="quote-queue-item-side">
                                    <span class="quote-queue-item-price">${formatRupiah(it.lineAmount)}</span>
                                    <button type="button" class="btn-remove-queue-item" data-queue-id="${it.queueId}" title="Hapus item #${idx + 1}" aria-label="Hapus item #${idx + 1}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </div>
                        `;
                    }).join('');
                }

                setTxt('btnOpenQuotationLabel', `Preview Surat Penawaran (${s.count} Item)`);
                setTxt('btnOpenTechnicalLabel', `Detail Rincian Estimasi (${s.count} Item)`);
                setTxt('btnCopyWaLabel', `Salin Penawaran WhatsApp (${s.count} Item)`);
                setTxt('btnSendCetakiaLabel', `Kirim Penawaran ke Cetakia (${s.count} Item)`);
            }

            function addCurrentItemToQueue() {
                if (isCalculating) {
                    showNotificationToast('Sedang Menghitung',
                        'Mohon tunggu kalkulasi selesai sebelum menambahkan item.', 'warning');
                    return;
                }
                if (!lastCalculatedData) {
                    showNotificationToast('Item Belum Siap',
                        'Silakan lengkapi material dan kuantiti produk terlebih dahulu.', 'warning');
                    return;
                }

                const newItem = buildA3QueueItemFromCalc(lastCalculatedData);
                if (quotationQueue.length > 0) {
                    const first = quotationQueue[0];
                    if (newItem.locationId !== first.locationId || newItem.priceType !== first.priceType) {
                        showNotificationToast(
                            'Lokasi / Profil Harga Berbeda',
                            `Semua item dalam 1 quotation harus menggunakan Lokasi (${first.locationName}) dan Profil Harga (${first.priceTypeLabel}) yang sama.`,
                            'warning'
                        );
                        return;
                    }
                }

                quotationQueue.push(newItem);
                calculateTaxAndTotal();
                showNotificationToast(
                    'Item Ditambahkan ke Daftar',
                    `#${quotationQueue.length}: ${newItem.itemName} (${newItem.qtySheets.toLocaleString('id-ID')} Lembar A3+) siap digabung dalam 1 quotation.`,
                    'success'
                );
            }

            function renderSingleItemModals(resultData) {
                if (!resultData) return;
                const isTaxEnabled = $('#tax_enabled_check').is(':checked');
                const subtotal = Number(resultData.subtotal) || 0;
                const discountAmount = Number(resultData.discount_amount) || 0;
                const dpp = Math.max(0, subtotal - discountAmount);
                const taxAmount = isTaxEnabled ? Math.round(dpp * 0.11) : 0;
                const grandTotalWithTax = dpp + taxAmount;
                const totalSheets = parseInt(resultData.total_sheets, 10) || parseInt($('#sheet_qty').val(), 10) ||
                    1;
                const totalHpp = parseFloat(resultData.total_hpp) || 0;
                const pricePerSheet = totalSheets > 0 ? Math.round((grandTotalWithTax / totalSheets) * 100) / 100 :
                    grandTotalWithTax;
                const hppPerSheet = totalSheets > 0 ? Math.round((totalHpp / totalSheets) * 100) / 100 : totalHpp;

                updateQuotationCustomerInfo();
                const leadDays = parseInt(resultData.estimation_time || document.getElementById('estimation_time')
                    ?.value || 1, 10) || 1;
                const quoteLead = `${leadDays} Hari Kerja`;
                setTxt('modalQuoteLeadTime', quoteLead);
                setTxt('modalQuoteProductName', 'Digital Print A3+');
                const rawColorSideQuote = String(resultData.color_side || 'Full Color').trim();
                const quotePrintSideText = /\bsisi\b/i.test(rawColorSideQuote) ?
                    rawColorSideQuote :
                    `${rawColorSideQuote} · ${resultData.print_side == 2 ? '2 Sisi Bolak-Balik' : '1 Sisi'}`;
                setTxt('modalQuoteMaterialName', resultData.material_name || '-');
                setTxt('modalQuotePrintSide', quotePrintSideText);
                setTxt('modalQuoteQty', `${(resultData.qty || 0).toLocaleString('id-ID')} pcs`);

                const finishingParts = [];
                if (resultData.lamination && resultData.lamination_subtotal > 0) finishingParts.push(resultData
                    .lamination_name || 'Laminasi');
                if (resultData.cutting && resultData.cutting_subtotal > 0) finishingParts.push(resultData
                    .cutting_name || 'Cutting');
                setTxt('modalQuoteFinishing', finishingParts.length > 0 ? finishingParts.join(', ') :
                    'Tanpa Finishing');

                let quoteRowsHtml = `
                    <tr>
                        <td style="padding: 10px;">
                            <strong style="color: var(--t-base);">Cetak Digital Print A3+ (${escapeHtmlA3(resultData.material_name || '-')})</strong>
                            <div style="font-size: 11.5px; color: var(--t-muted); margin-top: 2px;">
                                ${escapeHtmlA3(resultData.color_side || 'Full Color')} &middot; ${escapeHtmlA3(resultData.imposition_info || ((resultData.total_sheets || 0) + ' Lembar A3+'))}
                            </div>
                        </td>
                        <td style="padding: 10px; text-align: center;">${(resultData.total_sheets || 0).toLocaleString('id-ID')} Lembar</td>
                        <td style="padding: 10px; text-align: right;">${formatRupiah(resultData.unit_price_sheet || (resultData.print_subtotal / (resultData.total_sheets || 1)))}</td>
                        <td style="padding: 10px; text-align: right; font-weight: 700;">${formatRupiah(resultData.print_subtotal)}</td>
                    </tr>
                `;

                if (resultData.lamination && resultData.lamination_subtotal > 0) {
                    quoteRowsHtml += `
                        <tr>
                            <td style="padding: 10px;">
                                <strong style="color: var(--t-base);">Finishing: ${escapeHtmlA3(resultData.lamination_name || 'Laminasi')}</strong>
                                <div style="font-size: 11.5px; color: var(--t-muted); margin-top: 2px;">Lapisan pelindung cetak A3+</div>
                            </td>
                            <td style="padding: 10px; text-align: center;">${(resultData.total_sheets || 0).toLocaleString('id-ID')} Lembar</td>
                            <td style="padding: 10px; text-align: right;">${formatRupiah(resultData.lamination_subtotal / (resultData.total_sheets || 1))}</td>
                            <td style="padding: 10px; text-align: right; font-weight: 700;">${formatRupiah(resultData.lamination_subtotal)}</td>
                        </tr>
                    `;
                }

                if (resultData.cutting && resultData.cutting_subtotal > 0) {
                    quoteRowsHtml += `
                        <tr>
                            <td style="padding: 10px;">
                                <strong style="color: var(--t-base);">Finishing: ${escapeHtmlA3(resultData.cutting_name || 'Cutting / Potong')}</strong>
                                <div style="font-size: 11.5px; color: var(--t-muted); margin-top: 2px;">Jasa potong / cutting presisi</div>
                            </td>
                            <td style="padding: 10px; text-align: center;">${resultData.is_potong ? '1 Paket' : ((resultData.total_sheets || 0).toLocaleString('id-ID') + ' Lembar')}</td>
                            <td style="padding: 10px; text-align: right;">${formatRupiah(resultData.cutting_subtotal)}</td>
                            <td style="padding: 10px; text-align: right; font-weight: 700;">${formatRupiah(resultData.cutting_subtotal)}</td>
                        </tr>
                    `;
                }

                if (Array.isArray(resultData.additional_components) && resultData.additional_components.length >
                    0) {
                    resultData.additional_components.forEach(function(comp) {
                        quoteRowsHtml += `
                            <tr>
                                <td style="padding: 10px;">
                                    <strong style="color: var(--t-base);">${comp.type ? escapeHtmlA3(comp.type.toUpperCase()) + ': ' : ''}${escapeHtmlA3(comp.name || 'Komponen Tambahan')}</strong>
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
                const quoteTaxRow = document.getElementById('modalQuoteTaxRow');
                if (discountAmount > 0 || isTaxEnabled) {
                    if (quoteSubtotalRow) quoteSubtotalRow.style.display = 'table-row';
                    setTxt('modalQuoteSubtotalLabel', discountAmount > 0 ? 'Subtotal (Sebelum Diskon):' :
                        'Subtotal (DPP):');
                    setTxt('modalQuoteSubtotalAmount', formatRupiah(subtotal));
                } else {
                    if (quoteSubtotalRow) quoteSubtotalRow.style.display = 'none';
                }
                if (discountAmount > 0) {
                    if (quoteDiscountRow) quoteDiscountRow.style.display = 'table-row';
                    const discLbl = resultData.discount_type === 'percentage' ? `${resultData.discount_value}%` :
                        'Nominal';
                    setTxt('modalQuoteDiscountLabel', discLbl);
                    setTxt('modalQuoteDiscountAmount', '- ' + formatRupiah(discountAmount));
                } else {
                    if (quoteDiscountRow) quoteDiscountRow.style.display = 'none';
                }
                if (quoteTaxRow) {
                    if (isTaxEnabled) {
                        quoteTaxRow.style.display = 'table-row';
                        setTxt('modalQuoteTaxAmount', '+ ' + formatRupiah(taxAmount));
                    } else {
                        quoteTaxRow.style.display = 'none';
                    }
                }
                setTxt('modalQuoteGrandTotal', formatRupiah(grandTotalWithTax));

                // Modal 2: Technical single item
                const singleTbody = document.getElementById('techBreakdownTableBody');
                const extraTbody = document.getElementById('techExtraComponentsRows');
                const multiTbody = document.getElementById('techMultiItemBody');
                if (singleTbody) singleTbody.style.display = 'table-row-group';
                if (extraTbody) extraTbody.style.display = 'table-row-group';
                if (multiTbody) {
                    multiTbody.style.display = 'none';
                    multiTbody.innerHTML = '';
                }

                setTxt('techLocationName', resultData.location_name || locationSelect.find('option:selected').text()
                    .trim() || '-');
                setTxt('techPriceType', resultData.price_type || ($('#price_type').val() === 'division' ?
                    'Harga Divisi' : 'Harga Umum'));
                const rawTechColorSide = String(resultData.color_side || 'Full Color').trim();
                const techPrintSideText = /\bsisi\b/i.test(rawTechColorSide) ?
                    rawTechColorSide :
                    `${rawTechColorSide} (${resultData.print_side == 2 ? '2 Sisi' : '1 Sisi'})`;
                setTxt('techMaterialName', resultData.material_name || '-');
                setTxt('techPrintColorSide', techPrintSideText);
                setTxt('techProductionMode', resultData.production_mode || (modeSelect.val() === 'layout' ?
                    'Hitung Layout' : 'Direct Sheet'));
                setTxt('techFinishedSize', resultData.finished_size || ((lengthInput.value || '-') + ' × ' + (
                    widthInput.value || '-') + ' cm'));
                setTxt('techImposition', resultData.imposition_info || (resultData.up_count ?
                    `${resultData.up_count} objek/lbr` : '-'));
                setTxt('techTotalSheets', `${totalSheets.toLocaleString('id-ID')} Lembar A3+`);
                setTxt('techPricePerSheetSpec', `${formatRupiah(pricePerSheet)} / Lembar`);
                setTxt('techLeadTime', quoteLead);

                setTxt('techRow1Spec',
                    `${(resultData.total_sheets || 0).toLocaleString('id-ID')} lbr A3+ @ ${formatRupiah(resultData.unit_price_sheet || (resultData.print_subtotal / (resultData.total_sheets || 1)))}`
                );
                setTxt('techRow1Hpp', formatRupiah(resultData.print_hpp || resultData.print_total_hpp || 0));
                setTxt('techRow1Subtotal', formatRupiah(resultData.print_subtotal || 0));

                setTxt('techRow2Spec', resultData.lamination && resultData.lamination_subtotal > 0 ?
                    `${resultData.lamination_name} (${formatRupiah(resultData.lamination_subtotal / (resultData.total_sheets || 1))}/lbr)` :
                    'Tanpa Laminasi');
                setTxt('techRow2Hpp', formatRupiah(resultData.lamination_hpp || 0));
                setTxt('techRow2Subtotal', formatRupiah(resultData.lamination_subtotal || 0));

                setTxt('techRow3Spec', resultData.cutting && resultData.cutting_subtotal > 0 ?
                    `${resultData.cutting_name} ${resultData.is_potong ? '(Min Ongkos Potong)' : '(' + formatRupiah(resultData.cutting_subtotal / (resultData.total_sheets || 1)) + '/lbr)'}` :
                    'Tanpa Potong');
                setTxt('techRow3Hpp', formatRupiah(resultData.cutting_hpp || 0));
                setTxt('techRow3Subtotal', formatRupiah(resultData.cutting_subtotal || 0));

                if (extraTbody) {
                    extraTbody.innerHTML = '';
                    if (Array.isArray(resultData.additional_components) && resultData.additional_components.length >
                        0) {
                        resultData.additional_components.forEach(function(comp, idx) {
                            const tr = document.createElement('tr');
                            tr.innerHTML = `
                                <td style="padding: 10px;">
                                    <strong>${idx + 4}. ${comp.type ? escapeHtmlA3(comp.type.toUpperCase()) + ': ' : ''}${escapeHtmlA3(comp.name || 'Komponen Tambahan')}</strong>
                                    <div style="font-size: 11px; color: var(--t-muted);">Komponen tambahan pilihan</div>
                                </td>
                                <td style="padding: 10px; font-size: 12.5px;">${(comp.qty || 1).toLocaleString('id-ID')} unit @ ${formatRupiah(comp.sale_price_per_unit || 0)}</td>
                                <td style="padding: 10px; text-align: right; font-weight: 600;">${formatRupiah(comp.total_hpp || 0)}</td>
                                <td style="padding: 10px; text-align: right; font-weight: 700; color: var(--primary);">${formatRupiah(comp.subtotal || 0)}</td>
                            `;
                            extraTbody.appendChild(tr);
                        });
                    }
                }

                const profit = grandTotalWithTax - totalHpp;
                const margin = grandTotalWithTax > 0 ? (profit / grandTotalWithTax) * 100 : 0;
                const markup = totalHpp > 0 ? (profit / totalHpp) * 100 : 0;

                setTxt('techKpiTotalHpp', formatRupiah(totalHpp));
                setTxt('techKpiHppPerSheet', `${formatRupiah(hppPerSheet)} / Lembar`);
                setTxt('techKpiGrandTotal', formatRupiah(grandTotalWithTax));
                setTxt('techKpiPricePerSheet', `${formatRupiah(pricePerSheet)} / Lembar`);
                setTxt('techKpiProfit', formatRupiah(profit));
                setTxt('techKpiMargin', formatPercentage(margin));
                setTxt('techKpiMarkup', formatPercentage(markup));

                const techSubtotalRow = document.getElementById('techSubtotalRow');
                const techDiscountRow = document.getElementById('techDiscountRow');
                const techTaxRow = document.getElementById('techTaxRow');
                const techDiscountBanner = document.getElementById('techDiscountBanner');

                if (discountAmount > 0 || isTaxEnabled) {
                    if (techSubtotalRow) techSubtotalRow.style.display = 'table-row';
                    setTxt('techSubtotalLabel', discountAmount > 0 ? 'Subtotal Harga Jual (Sebelum Diskon):' :
                        'Subtotal Harga Jual (DPP):');
                    setTxt('techSubtotalAmount', formatRupiah(subtotal));
                } else {
                    if (techSubtotalRow) techSubtotalRow.style.display = 'none';
                }

                if (discountAmount > 0) {
                    const discLbl = resultData.discount_type === 'percentage' ? `${resultData.discount_value}%` :
                        'Nominal';
                    if (techDiscountRow) techDiscountRow.style.display = 'table-row';
                    setTxt('techDiscountLabel', discLbl);
                    setTxt('techDiscountAmount', '- ' + formatRupiah(discountAmount));

                    if (techDiscountBanner) {
                        techDiscountBanner.style.display = 'block';
                        setTxt('techBannerDiscountDesc', discLbl);
                        setTxt('techBannerOriginalSubtotal', formatRupiah(subtotal));
                        setTxt('techBannerDiscountVal', '- ' + formatRupiah(discountAmount));
                    }
                } else {
                    if (techDiscountRow) techDiscountRow.style.display = 'none';
                    if (techDiscountBanner) techDiscountBanner.style.display = 'none';
                }

                if (techTaxRow) {
                    if (isTaxEnabled) {
                        techTaxRow.style.display = 'table-row';
                        setTxt('techTaxAmount', '+ ' + formatRupiah(taxAmount));
                    } else {
                        techTaxRow.style.display = 'none';
                    }
                }

                setTxt('techTotalHppMain', 'HPP: ' + formatRupiah(totalHpp));
                setTxt('techHppPerSheetCol', `(HPP: ${formatRupiah(hppPerSheet)} / lbr)`);
                setTxt('techGrandTotalMain', formatRupiah(grandTotalWithTax));
                setTxt('techGrandTotalPerSheetCol', `(${formatRupiah(pricePerSheet)} / lbr)`);
                setTxt('techPricePerSheetRow', `@ ${formatRupiah(pricePerSheet)} / Lembar`);
            }

            function renderMultiItemModals() {
                const s = computeQueueQuotationSummary();
                if (s.count === 0) return;

                updateQuotationCustomerInfo();
                const uniqueMaterials = [...new Set(s.items.map(i => i.itemName))];
                const avgPricePerSheet = s.totalSheets > 0 ? Math.round((s.grandTotal / s.totalSheets) * 100) /
                    100 : s.grandTotal;
                const avgHppPerSheet = s.totalSheets > 0 ? Math.round((s.totalHpp / s.totalSheets) * 100) / 100 : s
                    .totalHpp;

                // Modal 1: Surat Penawaran Multi-Item
                setTxt('modalQuoteLeadTime', `${s.maxLeadTimeDays} Hari Kerja`);
                setTxt('modalQuoteProductName', `Digital Print A3+ (${s.count} Item)`);
                const firstColorSideMulti = String(s.items[0].colorSide || 'Full Color').trim();
                const firstSideLabelMulti = /\bsisi\b/i.test(firstColorSideMulti) ?
                    firstColorSideMulti :
                    `${firstColorSideMulti} · ${s.items[0].printSideLabel}`;
                setTxt('modalQuoteMaterialName', uniqueMaterials.join(', '));
                setTxt('modalQuotePrintSide', s.count === 1 ? firstSideLabelMulti :
                    `Sesuai rincian per item (${s.count} item)`);
                setTxt('modalQuoteQty',
                    `${s.totalPcs.toLocaleString('id-ID')} pcs (${s.totalSheets.toLocaleString('id-ID')} Lembar A3+)`
                );
                setTxt('modalQuoteFinishing', s.count === 1 ? s.items[0].finishingSummary :
                    'Sesuai rincian per item');

                const quoteRowsHtml = s.items.map((it, idx) => {
                    const extraText = it.additionalComponents.length > 0 ?
                        ` &middot; Tambahan: ${it.additionalComponents.map(c => `${escapeHtmlA3(c.name || 'Komponen')} (${c.qty || 1}x)`).join(', ')}` :
                        '';
                    return `
                        <tr>
                            <td style="padding: 10px;">
                                <strong style="color: var(--t-base);">${idx + 1}. ${escapeHtmlA3(it.itemName)}</strong>
                                <div style="font-size: 11.5px; color: var(--t-muted); margin-top: 2px;">
                                    ${escapeHtmlA3(it.colorSide)} &middot; ${escapeHtmlA3(it.finishedSize)} &middot; ${escapeHtmlA3(it.impositionInfo)} (${it.pcsQty.toLocaleString('id-ID')} pcs) &middot; ${escapeHtmlA3(it.finishingSummary)}${extraText}
                                </div>
                            </td>
                            <td style="padding: 10px; text-align: center;">${it.qtySheets.toLocaleString('id-ID')} Lembar</td>
                            <td style="padding: 10px; text-align: right;">${formatRupiah(it.unitPrice)}</td>
                            <td style="padding: 10px; text-align: right; font-weight: 700;">${formatRupiah(it.lineAmount)}</td>
                        </tr>
                    `;
                }).join('');

                const quoteTableBody = document.getElementById('modalQuoteTableBody');
                if (quoteTableBody) quoteTableBody.innerHTML = quoteRowsHtml;

                const quoteSubtotalRow = document.getElementById('modalQuoteSubtotalRow');
                const quoteDiscountRow = document.getElementById('modalQuoteDiscountRow');
                const quoteTaxRow = document.getElementById('modalQuoteTaxRow');
                if (s.discountAmount > 0 || s.isTax) {
                    if (quoteSubtotalRow) quoteSubtotalRow.style.display = 'table-row';
                    setTxt('modalQuoteSubtotalLabel', s.discountAmount > 0 ? 'Subtotal (Sebelum Diskon):' :
                        'Subtotal (DPP):');
                    setTxt('modalQuoteSubtotalAmount', formatRupiah(s.subTotal));
                } else if (quoteSubtotalRow) {
                    quoteSubtotalRow.style.display = 'none';
                }
                if (quoteDiscountRow) {
                    if (s.discountAmount > 0) {
                        quoteDiscountRow.style.display = 'table-row';
                        setTxt('modalQuoteDiscountLabel', s.discountLabel || '-');
                        setTxt('modalQuoteDiscountAmount', '- ' + formatRupiah(s.discountAmount));
                    } else {
                        quoteDiscountRow.style.display = 'none';
                    }
                }
                if (quoteTaxRow) {
                    if (s.isTax) {
                        quoteTaxRow.style.display = 'table-row';
                        setTxt('modalQuoteTaxAmount', '+ ' + formatRupiah(s.taxAmount));
                    } else {
                        quoteTaxRow.style.display = 'none';
                    }
                }
                setTxt('modalQuoteGrandTotal', formatRupiah(s.grandTotal));

                // Modal 2: Technical Breakdown Multi-Item
                const singleTbody = document.getElementById('techBreakdownTableBody');
                const extraTbody = document.getElementById('techExtraComponentsRows');
                const multiTbody = document.getElementById('techMultiItemBody');
                if (singleTbody) singleTbody.style.display = 'none';
                if (extraTbody) extraTbody.style.display = 'none';
                if (multiTbody) {
                    multiTbody.style.display = 'table-row-group';
                    multiTbody.innerHTML = s.items.map((it, idx) => {
                        const breakdownParts = [
                            `Cetak: ${formatRupiah(it.printSubtotal)}`,
                            it.laminationSubtotal > 0 ?
                            `Laminasi (${it.laminationName}): ${formatRupiah(it.laminationSubtotal)}` :
                            null,
                            it.cuttingSubtotal > 0 ?
                            `Cutting (${it.cuttingName}): ${formatRupiah(it.cuttingSubtotal)}` : null,
                            it.extraSubtotal > 0 ?
                            `Tambahan (${it.additionalComponents.length}): ${formatRupiah(it.extraSubtotal)}` :
                            null
                        ].filter(Boolean).join(' · ');
                        return `
                            <tr>
                                <td style="padding: 10px;">
                                    <strong>${idx + 1}. ${escapeHtmlA3(it.itemName)}</strong>
                                    <div style="font-size: 11px; color: var(--t-muted); margin-top: 2px;">
                                        ${escapeHtmlA3(it.finishedSize)} &middot; ${it.pcsQty.toLocaleString('id-ID')} pcs &middot; Muat ${escapeHtmlA3(it.impositionInfo)} &middot; ${escapeHtmlA3(it.finishingSummary)}
                                    </div>
                                </td>
                                <td style="padding: 10px; font-size: 12px;">
                                    <div>${it.qtySheets.toLocaleString('id-ID')} lbr A3+ @ ${formatRupiah(it.unitPrice)}</div>
                                    <div style="font-size: 11px; color: var(--t-muted); margin-top: 2px;">${escapeHtmlA3(breakdownParts)}</div>
                                </td>
                                <td style="padding: 10px; text-align: right; font-weight: 600;">${formatRupiah(it.totalHpp)}</td>
                                <td style="padding: 10px; text-align: right; font-weight: 700; color: var(--primary);">${formatRupiah(it.lineAmount)}</td>
                            </tr>
                        `;
                    }).join('');
                }

                const first = s.items[0];
                setTxt('techLocationName', first.locationName);
                setTxt('techPriceType', first.priceTypeLabel);
                setTxt('techMaterialName', uniqueMaterials.join(', '));
                setTxt('techPrintColorSide', s.count === 1 ? first.colorSide : `Multi-Item (${s.count} baris)`);
                setTxt('techProductionMode', s.count === 1 ? first.productionModeLabel : 'Multi-Item Quotation');
                setTxt('techFinishedSize', s.count === 1 ? first.finishedSize : 'Variatif per item');
                setTxt('techImposition', `${s.totalPcs.toLocaleString('id-ID')} pcs total`);
                setTxt('techTotalSheets', `${s.totalSheets.toLocaleString('id-ID')} Lembar A3+`);
                const isMultipleItems = s.count > 1;
                setTxt('techPricePerSheetSpec', isMultipleItems ?
                    `Rata-rata ${formatRupiah(avgPricePerSheet)} / lbr` :
                    `${formatRupiah(avgPricePerSheet)} / Lembar`);
                setTxt('techLeadTime', `${s.maxLeadTimeDays} Hari Kerja`);

                setTxt('techKpiTotalHpp', formatRupiah(s.totalHpp));
                setTxt('techKpiHppPerSheet', isMultipleItems ?
                    `Rata-rata ${formatRupiah(avgHppPerSheet)} / Lembar` :
                    `${formatRupiah(avgHppPerSheet)} / Lembar`);
                setTxt('techKpiGrandTotal', formatRupiah(s.grandTotal));
                setTxt('techKpiPricePerSheet', isMultipleItems ?
                    `Rata-rata ${formatRupiah(avgPricePerSheet)} / Lembar` :
                    `${formatRupiah(avgPricePerSheet)} / Lembar`);
                setTxt('techKpiProfit', formatRupiah(s.profit));
                setTxt('techKpiMargin', formatPercentage(s.margin));
                setTxt('techKpiMarkup', formatPercentage(s.markup));

                const techSubtotalRow = document.getElementById('techSubtotalRow');
                const techDiscountRow = document.getElementById('techDiscountRow');
                const techTaxRow = document.getElementById('techTaxRow');
                const techDiscountBanner = document.getElementById('techDiscountBanner');

                if (techSubtotalRow) {
                    techSubtotalRow.style.display = (s.discountAmount > 0 || s.isTax) ? 'table-row' : 'none';
                    setTxt('techSubtotalLabel', s.discountAmount > 0 ? 'Subtotal Harga Jual (Sebelum Diskon):' :
                        'Subtotal Harga Jual (DPP):');
                    setTxt('techSubtotalAmount', formatRupiah(s.subTotal));
                }
                if (techDiscountRow) {
                    if (s.discountAmount > 0) {
                        techDiscountRow.style.display = 'table-row';
                        setTxt('techDiscountLabel', s.discountLabel || '-');
                        setTxt('techDiscountAmount', '- ' + formatRupiah(s.discountAmount));
                    } else {
                        techDiscountRow.style.display = 'none';
                    }
                }
                if (techDiscountBanner) {
                    if (s.discountAmount > 0) {
                        techDiscountBanner.style.display = 'block';
                        setTxt('techBannerDiscountDesc', s.discountLabel || '-');
                        setTxt('techBannerOriginalSubtotal', formatRupiah(s.subTotal));
                        setTxt('techBannerDiscountVal', '- ' + formatRupiah(s.discountAmount));
                    } else {
                        techDiscountBanner.style.display = 'none';
                    }
                }
                if (techTaxRow) {
                    if (s.isTax) {
                        techTaxRow.style.display = 'table-row';
                        setTxt('techTaxAmount', '+ ' + formatRupiah(s.taxAmount));
                    } else {
                        techTaxRow.style.display = 'none';
                    }
                }

                setTxt('techTotalHppMain', 'HPP: ' + formatRupiah(s.totalHpp));
                setTxt('techHppPerSheetCol', isMultipleItems ?
                    `(Rata-rata HPP: ${formatRupiah(avgHppPerSheet)} / lbr)` :
                    `(HPP: ${formatRupiah(avgHppPerSheet)} / lbr)`);
                setTxt('techGrandTotalMain', formatRupiah(s.grandTotal));
                setTxt('techGrandTotalPerSheetCol', isMultipleItems ?
                    `(Rata-rata ${formatRupiah(avgPricePerSheet)} / lbr)` :
                    `(${formatRupiah(avgPricePerSheet)} / lbr)`);
                setTxt('techPricePerSheetRow', isMultipleItems ?
                    `Rata-rata gabungan @ ${formatRupiah(avgPricePerSheet)} / Lembar` :
                    `@ ${formatRupiah(avgPricePerSheet)} / Lembar`);
            }

            function renderQuotationAndTechnicalModals() {
                if (quotationQueue.length > 0) {
                    renderMultiItemModals();
                } else if (lastCalculatedData) {
                    renderSingleItemModals(lastCalculatedData);
                }
            }

            document.getElementById('btnAddToQuotationQueue')?.addEventListener('click', addCurrentItemToQueue);

            document.getElementById('btnClearQuotationQueue')?.addEventListener('click', function() {
                quotationQueue = [];
                calculateTaxAndTotal();
                showNotificationToast('Daftar Dikosongkan',
                    'Semua item dalam daftar penawaran telah dihapus.', 'info');
            });

            document.getElementById('quotationQueueList')?.addEventListener('click', function(e) {
                const removeBtn = e.target.closest('.btn-remove-queue-item');
                if (!removeBtn) return;
                const qId = parseInt(removeBtn.getAttribute('data-queue-id'), 10);
                quotationQueue = quotationQueue.filter(item => item.queueId !== qId);
                calculateTaxAndTotal();
            });

            discountRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    if (quotationQueue.length > 0) {
                        calculateTaxAndTotal();
                    }
                });
            });
            discountValueInput.addEventListener('input', function() {
                if (quotationQueue.length > 0) {
                    calculateTaxAndTotal();
                }
            });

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
                updateQuotationCustomerInfo();
                if (modalQuotation) modalQuotation.classList.add('is-open');
            }

            function closeQuotationModal() {
                if (modalQuotation) modalQuotation.classList.remove('is-open');
            }

            function openTechnicalModal() {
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

            // Toast Notification & Salin Penawaran WhatsApp (A3+)
            function showWaToastA3plus(title, desc) {
                let container = document.getElementById('waToastContainerA3plus');
                if (!container) {
                    container = document.createElement('div');
                    container.id = 'waToastContainerA3plus';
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

            function fallbackCopyTextA3plus(text, cb) {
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

            function copyFormattedWhatsAppA3plus(e) {
                if (!lastCalculatedData && quotationQueue.length === 0) return;
                const btn = e ? e.currentTarget : null;

                const custName = (document.getElementById('customer_name')?.value || '').trim() ||
                    $('#customer_id option:selected').data('name') || 'Pelanggan';
                const notes = (document.getElementById('customer_notes')?.value || '').trim();

                let textLines = '';
                if (quotationQueue.length > 0) {
                    const s = computeQueueQuotationSummary();
                    const itemBlocks = s.items.map((it, idx) => {
                        const extraTxt = it.additionalComponents.length > 0 ?
                            `\n   Tambahan: ${it.additionalComponents.map(c => `${c.name || 'Komponen'} (${c.qty || 1}x)`).join(', ')}` :
                            '';
                        return [
                            `*${idx + 1}. ${it.itemName}*`,
                            `   Sisi & Warna: ${it.colorSide}`,
                            `   Ukuran & Qty: ${it.finishedSize} · ${it.pcsQty.toLocaleString('id-ID')} pcs (${it.qtySheets.toLocaleString('id-ID')} Lembar A3+)`,
                            `   Finishing: ${it.finishingSummary}${extraTxt}`,
                            `   Subtotal: *${formatRupiah(it.lineAmount)}*`
                        ].join('\n');
                    }).join('\n\n');

                    const summaryLines = [
                        s.discountAmount > 0 ? `*Subtotal Gabungan:* ${formatRupiah(s.subTotal)}` : '',
                        s.discountAmount > 0 ?
                        `*Diskon (${s.discountLabel}):* -${formatRupiah(s.discountAmount)}` : '',
                        s.isTax ? `*PPN 11%:* +${formatRupiah(s.taxAmount)}` : ''
                    ].filter(Boolean).join('\n');

                    textLines = [
                        `*SURAT PENAWARAN HARGA (SPH) - CIPTA GRAFIKA*`,
                        `Kepada Yth: *${custName}*`,
                        `Tanggal: ${new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}`,
                        `---------------------------------------------`,
                        `*Produk:* Cetak Digital Print A3+ (${s.count} Item · ${s.totalSheets.toLocaleString('id-ID')} Lembar)`,
                        ``,
                        itemBlocks,
                        `---------------------------------------------`,
                        summaryLines,
                        `*Grand Total Penawaran:* *${formatRupiah(s.grandTotal)}*`,
                        `*Estimasi Pengerjaan:* ${s.maxLeadTimeDays} Hari Kerja`,
                        notes ? `*Catatan Khusus:* ${notes}` : '',
                        `---------------------------------------------`,
                        `_Harga resmi terstandar dan berlaku selama penawaran masih aktif._`,
                        `Terima kasih telah mempercayakan kebutuhan percetakan & merchandise kepada Cipta Grafika!`
                    ].filter(line => line !== '').join('\n');
                } else {
                    const d = lastCalculatedData;
                    const matName = d.material_name || document.getElementById('modalQuoteMaterialName')
                        ?.textContent || '-';
                    const printSide = (d.color_side || 'Full Color') + ' · ' + (d.print_side == 2 ?
                        '2 Sisi Bolak-Balik' : '1 Sisi');
                    const finishingParts = [];
                    if (d.lamination && d.lamination_subtotal > 0) finishingParts.push(d.lamination_name ||
                        'Laminasi');
                    if (d.cutting && d.cutting_subtotal > 0) finishingParts.push(d.cutting_name || 'Cutting');
                    const finishingText = finishingParts.length > 0 ? finishingParts.join(', ') : 'Tanpa Finishing';
                    const qtyText =
                        `${(d.qty || 0).toLocaleString('id-ID')} pcs (${(d.total_sheets || 0).toLocaleString('id-ID')} Lembar A3+)`;
                    const grandTotal = formatRupiah(d.grand_total);
                    const perUnit = formatRupiah(d.price_per_pcs);
                    const leadDays = parseInt(d.estimation_time || document.getElementById('estimation_time')
                        ?.value || 1, 10) || 1;
                    const leadTime = `${leadDays} Hari Kerja`;

                    let extraCompLines = '';
                    if (Array.isArray(d.additional_components) && d.additional_components.length > 0) {
                        const names = d.additional_components.map(c => `${c.name || 'Komponen'} (${c.qty || 1}x)`)
                            .join(', ');
                        extraCompLines = `*Komponen Tambahan:* ${names}`;
                    }

                    let discountLine = '';
                    if (Number(d.discount_amount) > 0) {
                        const discDesc = d.discount_type === 'percentage' ? `${d.discount_value}%` : 'Nominal';
                        discountLine =
                            `*Diskon (${discDesc}):* -${formatRupiah(d.discount_amount)} (Subtotal: ${formatRupiah(d.subtotal)})`;
                    }

                    textLines = [
                        `*SURAT PENAWARAN HARGA (SPH) - CIPTA GRAFIKA*`,
                        `Kepada Yth: *${custName}*`,
                        `Tanggal: ${new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}`,
                        `---------------------------------------------`,
                        `*Produk:* Cetak Digital Print A3+`,
                        `*Material / Bahan:* ${matName}`,
                        `*Sisi & Warna:* ${printSide}`,
                        `*Finishing:* ${finishingText}`,
                        extraCompLines,
                        `*Kuantitas:* ${qtyText}`,
                        discountLine,
                        `*Total Estimasi:* *${grandTotal}* (${perUnit} / pcs)`,
                        `*Estimasi Pengerjaan:* ${leadTime}`,
                        notes ? `*Catatan Khusus:* ${notes}` : '',
                        `---------------------------------------------`,
                        `_Harga resmi terstandar dan berlaku selama penawaran masih aktif._`,
                        `Terima kasih telah mempercayakan kebutuhan percetakan & merchandise kepada Cipta Grafika!`
                    ].filter(Boolean).join('\n');
                }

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
                    showWaToastA3plus(
                        'Format Penawaran Disalin!',
                        'Format teks penawaran harga A3+ telah disalin ke clipboard dan siap dikirim ke WhatsApp.'
                    );
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(textLines).then(onSuccess).catch(() => {
                        fallbackCopyTextA3plus(textLines, onSuccess);
                    });
                } else {
                    fallbackCopyTextA3plus(textLines, onSuccess);
                }
            }

            document.getElementById('btnCopyWaA3plus')?.addEventListener('click', copyFormattedWhatsAppA3plus);
            document.getElementById('btnModalCopyWaA3plus')?.addEventListener('click', copyFormattedWhatsAppA3plus);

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
                }
            });

            /* =====================================================
               9. FORM SUBMIT (UI/UX SIMULATOR / AJAX READY)
            ===================================================== */
            function formatRupiah(num) {
                const n = Number(num) || 0;
                return 'Rp ' + n.toLocaleString('id-ID', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function formatPercentage(num) {
                const n = Number(num) || 0;
                return n.toFixed(1).replace('.', ',') + '%';
            }

            function renderAdditionalComponentsPreview(components) {
                const container = document.getElementById('previewAdditionalComponentsContainer');
                if (!container) return;
                container.innerHTML = '';
                if (!Array.isArray(components) || components.length === 0) return;

                components.forEach(function(component) {
                    const componentElement = document.createElement('div');
                    componentElement.className = 'preview-component';
                    componentElement.style.marginBottom = '12px';

                    const priceTypeLabel = component.price_type === 'hpp_margin' ? 'HPP + Margin' :
                        'Harga Satuan';
                    const salePricePerUnit = Number(component.sale_price_per_unit) || 0;
                    const subtotal = Number(component.subtotal) || 0;
                    const qty = Number(component.qty) || 0;

                    let additionalInfo = '';
                    if (component.price_type === 'hpp_margin') {
                        const hppPerUnit = Number(component.hpp_per_unit) || 0;
                        const margin = Number(component.margin) || 0;
                        const totalHpp = Number(component.total_hpp) || 0;
                        const profit = Number(component.profit) || 0;

                        additionalInfo = `
                            <div class="col-md-6">
                                <small class="text-muted">HPP / Unit</small>
                                <div>${formatRupiah(hppPerUnit)}</div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Margin</small>
                                <div>${formatPercentage(margin)}</div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Total HPP</small>
                                <div>${formatRupiah(totalHpp)}</div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Profit</small>
                                <div>${formatRupiah(profit)}</div>
                            </div>
                        `;
                    }

                    componentElement.innerHTML = `
                        <div class="preview-component-header">
                            <strong>${component.type ? (component.type.toUpperCase() + ': ') : ''}${component.name || 'KOMPONEN TAMBAHAN'}</strong>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <small class="text-muted">Nama Komponen</small>
                                <div>${component.name || '-'}</div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Qty</small>
                                <div>${qty.toLocaleString('id-ID')}</div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Jenis Harga</small>
                                <div>${priceTypeLabel}</div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Harga Jual / Unit</small>
                                <div>${formatRupiah(salePricePerUnit)}</div>
                            </div>
                            ${additionalInfo}
                            <div class="col-md-6">
                                <small class="text-muted">Subtotal</small>
                                <div>${formatRupiah(subtotal)}</div>
                            </div>
                        </div>
                    `;
                    container.appendChild(componentElement);
                });
            }

            function renderAdditionalComponentsHppPreview(components) {
                const container = document.getElementById('previewAdditionalComponentsHppContainer');
                if (!container) return;
                container.innerHTML = '';
                if (!Array.isArray(components) || components.length === 0) return;

                components.forEach(function(component) {
                    if (component.price_type !== 'hpp_margin') return;

                    const hppPerUnit = Number(component.hpp_per_unit) || 0;
                    const totalHpp = Number(component.total_hpp) || 0;
                    const profit = Number(component.profit) || 0;
                    const margin = Number(component.margin_percentage) || 0;

                    const componentElement = document.createElement('div');
                    componentElement.className = 'preview-component';
                    componentElement.style.marginBottom = '12px';

                    componentElement.innerHTML = `
                        <div class="preview-component-header">
                            <strong>${component.type ? (component.type.toUpperCase() + ': ') : ''}${component.name || '-'}</strong>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <small class="text-muted">HPP / Unit</small>
                                <div>${formatRupiah(hppPerUnit)}</div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Total HPP</small>
                                <div>${formatRupiah(totalHpp)}</div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Profit</small>
                                <div>${formatRupiah(profit)}</div>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Margin</small>
                                <div>${formatPercentage(margin)}</div>
                            </div>
                        </div>
                    `;
                    container.appendChild(componentElement);
                });
            }

            /* =====================================================
               9. REAL-TIME AUTO CALCULATION (KONSISTEN DENGAN BROSUR)
            ===================================================== */
            let calcDebounceTimer = null;
            let isCalculating = false;

            const liveEmptyState = document.getElementById('liveEmptyState');
            const liveResultContainer = document.getElementById('liveResultContainer');
            const liveCalcSpinner = document.getElementById('liveCalcSpinner');
            const btnOpenModalPreview = document.getElementById('btnOpenModalPreview');
            const btnResetForm = document.getElementById('btnResetForm');
            const livePriceTypeBadge = document.getElementById('livePriceTypeBadge');

            function updatePriceTypeBadge() {
                const pt = $('#price_type').val();
                if (livePriceTypeBadge) {
                    livePriceTypeBadge.textContent = pt === 'division' ? 'Harga Divisi' : 'Harga Umum';
                }
            }

            async function executeRealtimeCalculation() {
                const previewVersion = a3LayoutPreviewVersion;
                const locId = locationSelect.val();
                const matId = materialSelect.val();
                const mode = modeSelect.val();
                const catOption = categorySelect.find('option:selected');
                const catName = (catOption.data('name') || catOption.text() || '').trim().toLowerCase();
                const isDisplay = catName.includes('display');

                // Validasi data minimal sebelum hitung agar tidak spam server
                let isReady = true;
                if (!locId || !matId || materialSelect.prop('disabled')) isReady = false;

                if (isDisplay) {
                    const dQty = parseInt(displayQtyInput ? displayQtyInput.value : 0) || 0;
                    if (dQty <= 0) isReady = false;
                } else if (mode === 'layout') {
                    const sizeRows = getLayoutSizeRows();
                    if (sizeRows.length === 0 || sizeRows.some(function(sizeRow) {
                            return Number(sizeRow.lengthInput.value) <= 0 ||
                                Number(sizeRow.widthInput.value) <= 0 ||
                                Number(sizeRow.qtyInput.value) <= 0;
                        })) {
                        isReady = false;
                    }
                } else {
                    const sq = parseInt(sheetQtyInput.value) || 0;
                    if (sq <= 0) isReady = false;
                }

                if (!isReady) {
                    lastCalculatedData = null;
                    renderA3LayoutPreview(null);
                    syncStickyVisibility(false);
                    calculateTaxAndTotal();
                    return;
                }

                if (isCalculating) return;
                isCalculating = true;

                if (liveCalcSpinner) liveCalcSpinner.style.display = 'inline-block';

                try {
                    const formData = new FormData(form);

                    // Khusus mode display
                    if (isDisplay) {
                        const dQty = displayQtyInput ? (parseInt(displayQtyInput.value) || 1) : 1;
                        formData.set('qty', dQty);
                        formData.set('production_mode', 'display');
                    } else if (mode === 'layout') {
                        const sizeRows = getLayoutSizeRows();
                        if (sizeRows.length > 1) {
                            sizeRows.forEach(function(sizeRow, index) {
                                formData.append(`size_items[${index}][length]`, sizeRow.lengthInput
                                    .value);
                                formData.append(`size_items[${index}][width]`, sizeRow.widthInput
                                    .value);
                                formData.append(`size_items[${index}][qty]`, sizeRow.qtyInput.value);
                            });
                        }
                    }

                    // Sinkronkan Diskon Global (di panel ringkasan kanan) ke FormData
                    const checkedDiscRadio = document.querySelector('input[name="discount_type"]:checked');
                    const discountType = checkedDiscRadio ? checkedDiscRadio.value : 'none';
                    formData.set('discount_type', discountType);
                    const rawDiscInput = String(document.getElementById('discount_value')?.value || '');
                    formData.set('discount_value', discountType === 'nominal' ? rawDiscInput.replace(/\./g,
                        '') : rawDiscInput);

                    // Bersihkan tanda titik pada input komponen tambahan
                    const additionalComponentInputs = compContainer.querySelectorAll(
                        '.additional-component-unit-price, .additional-component-hpp'
                    );
                    additionalComponentInputs.forEach(function(input) {
                        const fieldName = input.name;
                        const rawVal = String(input.value || '').replace(/\./g, '');
                        formData.set(fieldName, rawVal);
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
                    if (previewVersion !== a3LayoutPreviewVersion) return;

                    if (!response.ok || !res.success) {
                        console.warn('Realtime calculation warning:', res.message || res.errors);
                        lastCalculatedData = null;
                        renderA3LayoutPreview(null);
                        syncStickyVisibility(false);
                        calculateTaxAndTotal();
                        if (mode === 'layout' && !isDisplay) {
                            layoutUpCountEl.textContent = res.message || 'Layout tidak dapat dihitung';
                            layoutTotalSheetsEl.textContent = '—';
                        }
                        return;
                    }

                    const resultData = res.data;

                    // =========================================================
                    // 1. POPULATE LIVE SUMMARY PANEL (STICKY CARD KANAN)
                    // =========================================================
                    lastCalculatedData = resultData;
                    renderA3LayoutPreview(resultData);
                    syncStickyVisibility(true);
                    if (!isDisplay && mode === 'layout') {
                        layoutUpCountEl.textContent = resultData.imposition_info || '—';
                        layoutTotalSheetsEl.textContent =
                            `${Number(resultData.total_sheets || 0).toLocaleString('id-ID')} lembar A3+`;
                    }

                    // Total Harga Jual
                    const elTotalSelling = document.getElementById('liveTotalSellingPrice');
                    if (elTotalSelling) elTotalSelling.textContent = formatRupiah(resultData.grand_total);

                    // Harga Satuan / Pcs
                    const elPerPcs = document.getElementById('liveSellingPricePerPcs');
                    if (elPerPcs) elPerPcs.textContent = formatRupiah(resultData.price_per_pcs);

                    // Perhitungan Harga Satuan per Lembar (Konsisten dengan Quotation Cetakia)
                    const totalSheets = parseInt(resultData.total_sheets) || parseInt($('#sheet_qty').val()) ||
                        1;
                    const grandTotal = parseFloat(resultData.grand_total) || 0;
                    const totalHpp = parseFloat(resultData.total_hpp) || 0;
                    const pricePerSheet = totalSheets > 0 ? Math.round((grandTotal / totalSheets) * 100) / 100 :
                        grandTotal;
                    const hppPerSheet = totalSheets > 0 ? Math.round((totalHpp / totalSheets) * 100) / 100 :
                        totalHpp;

                    // Harga / Lembar di Sticky Summary Card
                    const elPricePerSheet = document.getElementById('liveSellingPricePerSheet');
                    if (elPricePerSheet) elPricePerSheet.textContent = formatRupiah(pricePerSheet);

                    // Kebutuhan Lembar A3+
                    const elSheetsSub = document.getElementById('liveTotalSheetsSub');
                    if (elSheetsSub) elSheetsSub.textContent =
                        `${totalSheets.toLocaleString('id-ID')} Lembar A3+`;

                    // Badges
                    const elImpositionBadge = document.getElementById('liveImpositionBadge');
                    if (elImpositionBadge) {
                        elImpositionBadge.textContent = resultData.imposition_info ||
                            `${resultData.total_sheets} Lembar A3+`;
                    }
                    const elColorSideBadge = document.getElementById('liveColorSideBadge');
                    if (elColorSideBadge) {
                        elColorSideBadge.innerHTML =
                            `<i class="bi bi-printer"></i> ${resultData.color_side || 'Full Color'}`;
                    }

                    // Diskon Wrap (hanya ditampilkan di kotak atas pada mode 1 item)
                    const discountWrap = document.getElementById('liveDiscountWrap');
                    if (discountWrap) {
                        if (quotationQueue.length === 0 && resultData.discount_amount > 0) {
                            discountWrap.style.display = 'block';
                            document.getElementById('liveSubtotalPrice').textContent = formatRupiah(resultData
                                .subtotal);
                            document.getElementById('liveDiscountAmount').textContent = '- ' + formatRupiah(
                                resultData.discount_amount);
                            const discDesc = resultData.discount_type === 'percentage' ?
                                `${resultData.discount_value}%` : 'Nominal';
                            document.getElementById('liveDiscountDesc').textContent = discDesc;
                        } else {
                            discountWrap.style.display = 'none';
                        }
                    }

                    // Rincian Komponen Biaya (HPP Breakdown)
                    // 1. Biaya Cetak A3+
                    const elPrintDetail = document.getElementById('livePrintDetail');
                    if (elPrintDetail) elPrintDetail.textContent =
                        `${resultData.material_name || '-'} (${resultData.color_side || '-'})`;
                    const elPrintCost = document.getElementById('livePrintCost');
                    if (elPrintCost) elPrintCost.textContent = formatRupiah(resultData.print_subtotal);

                    // 2. Laminasi
                    const elLamRow = document.getElementById('liveLaminationRow');
                    if (elLamRow) {
                        if (resultData.lamination && resultData.lamination_subtotal > 0) {
                            elLamRow.style.display = 'flex';
                            document.getElementById('liveLaminationDetail').textContent = resultData
                                .lamination_name || 'Laminasi';
                            document.getElementById('liveLaminationCost').textContent = formatRupiah(resultData
                                .lamination_subtotal);
                        } else {
                            elLamRow.style.display = 'none';
                        }
                    }

                    // 3. Cutting
                    const elCutRow = document.getElementById('liveCuttingRow');
                    if (elCutRow) {
                        if (resultData.cutting && resultData.cutting_subtotal > 0) {
                            elCutRow.style.display = 'flex';
                            document.getElementById('liveCuttingDetail').textContent = resultData
                                .cutting_name || 'Finishing Cutting';
                            document.getElementById('liveCuttingCost').textContent = formatRupiah(resultData
                                .cutting_subtotal);
                        } else {
                            elCutRow.style.display = 'none';
                        }
                    }

                    // 4. Komponen Tambahan
                    const elExtraRow = document.getElementById('liveExtraRow');
                    if (elExtraRow) {
                        if (resultData.extra_subtotal > 0) {
                            elExtraRow.style.display = 'flex';
                            const compCount = Array.isArray(resultData.additional_components) ? resultData
                                .additional_components.length : 1;
                            document.getElementById('liveExtraDetail').textContent =
                                `${compCount} item tambahan`;
                            document.getElementById('liveExtraCost').textContent = formatRupiah(resultData
                                .extra_subtotal);
                        } else {
                            elExtraRow.style.display = 'none';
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
                    // 2. POPULATE MODAL DATA (PENAWARAN & DETAIL TEKNIS)
                    // =========================================================
                    lastCalculatedData = resultData;
                    if (typeof calculateTaxAndTotal === 'function') {
                        calculateTaxAndTotal();
                    } else {
                        renderQuotationAndTechnicalModals();
                    }

                } catch (err) {
                    console.error('Calculation Error:', err);
                    if (previewVersion === a3LayoutPreviewVersion) renderA3LayoutPreview(null);
                } finally {
                    isCalculating = false;
                    if (liveCalcSpinner) liveCalcSpinner.style.display = 'none';
                    if (previewVersion !== a3LayoutPreviewVersion) {
                        clearTimeout(calcDebounceTimer);
                        calcDebounceTimer = setTimeout(executeRealtimeCalculation, 0);
                    }
                }
            }

            function triggerRealtimeCalculation() {
                a3LayoutPreviewVersion += 1;
                renderA3LayoutPreview(null);
                clearTimeout(calcDebounceTimer);
                calcDebounceTimer = setTimeout(function() {
                    executeRealtimeCalculation();
                }, 350);
            }

            // =========================================================
            // EVENT LISTENERS UNTUK REAL-TIME CALCULATION
            // =========================================================
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                executeRealtimeCalculation();
            });

            // Input teks & angka (debounced)
            sheetQtyInput.addEventListener('input', triggerRealtimeCalculation);
            if (displayQtyInput) displayQtyInput.addEventListener('input', triggerRealtimeCalculation);
            discountValueInput.addEventListener('input', triggerRealtimeCalculation);
            const estTimeInput = document.getElementById('estimation_time');
            if (estTimeInput) estTimeInput.addEventListener('input', triggerRealtimeCalculation);

            // Pelanggan & Catatan Input Listeners (Real-time updates)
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

            $('#btn_copy_bill_to_a3').on('click', function(e) {
                e.preventDefault();
                $('#ship_to').val($('#bill_to').val());
            });

            // Preset Masa Berlaku Penawaran
            $('.btn-expire-preset-a3').on('click', function(e) {
                e.preventDefault();
                $('.btn-expire-preset-a3').removeClass('active');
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
                    $('.btn-expire-preset-a3').removeClass('active');
                    $('.btn-expire-preset-a3[data-days="30"]').addClass('active');
                }
                updateQuotationCustomerInfo();
            });

            $('#quotation_expired').on('input change', function() {
                updateQuotationCustomerInfo();
            });

            // Select & Radio (Langsung kalkulasi)
            locationSelect.on('change', function() {
                updateQuotationCustomerInfo();
                triggerRealtimeCalculation();
            });
            $('#price_type').on('change', function() {
                updatePriceTypeBadge();
                triggerRealtimeCalculation();
            });
            materialSelect.on('change', triggerRealtimeCalculation);
            printColorSelect.on('change', triggerRealtimeCalculation);
            $('#print_side').on('change', triggerRealtimeCalculation);
            modeSelect.on('change', triggerRealtimeCalculation);
            $('#sheet_size_id').on('change', triggerRealtimeCalculation);
            laminationSelect.on('change', triggerRealtimeCalculation);
            cuttingSelect.on('change', triggerRealtimeCalculation);
            $('#potong_size_override').on('change', triggerRealtimeCalculation);
            discountRadios.forEach(radio => radio.addEventListener('change', triggerRealtimeCalculation));

            // =========================================================
            // RESET FORMULIR ESTIMASI (LENGKAP & AMAN)
            // =========================================================
            function resetFormEstimation() {
                // 1. Batalkan debounce timer & request aktif
                clearTimeout(calcDebounceTimer);
                isCalculating = false;
                lastCalculatedData = null;
                quotationQueue = [];
                renderQuotationQueuePanel();

                // 2. Native form reset
                form.reset();
                layoutSizeRows.querySelectorAll('[data-size-row]:not([data-primary-size-row])').forEach(function(
                    row) {
                    row.remove();
                });
                updateSizeRowControls();

                // 3. Reset Dropdown Select2
                locationSelect.val('').trigger('change.select2');
                categorySelect.val('').trigger('change.select2');
                printColorSelect.val('fc').trigger('change.select2');
                $('#price_type').val('general').trigger('change.select2');
                modeSelect.val('layout').trigger('change.select2');
                laminationSelect.val('none').trigger('change.select2');
                cuttingSelect.val('none').trigger('change.select2');
                $('#potong_size_override').val('').trigger('change.select2');
                $('#sheet_size_id').val('standard').trigger('change.select2');

                // 4. Reset Material dropdown & info
                materialSelect.empty().append(
                    '<option value="">Pilih Lokasi &amp; Kategori terlebih dahulu</option>');
                materialSelect.val('').trigger('change.select2');
                if (materialMasterInfo) materialMasterInfo.style.display = 'none';
                if (materialHelp) {
                    materialHelp.textContent =
                        'Material akan ditampilkan otomatis berdasarkan Lokasi, Kategori, dan Warna Cetak.';
                }

                // 5. Kembalikan Mode Tampilan (Non-Display Layout)
                toggleDisplayMode(false);
                modeSelect.trigger('change');

                // 6. Sembunyikan info master finishing & override
                if (laminationMasterInfo) laminationMasterInfo.style.display = 'none';
                if (cuttingMasterInfo) cuttingMasterInfo.style.display = 'none';
                if (potongOverrideWrap) potongOverrideWrap.style.display = 'none';

                // 7. Hapus semua Komponen Tambahan dinamis
                const dynamicComponents = compContainer.querySelectorAll('.additional-component-item');
                dynamicComponents.forEach(function(comp) {
                    const pSelect = $(comp).find('.additional-component-price-type');
                    const cSelect = $(comp).find('.additional-component-type');
                    if (pSelect.hasClass('select2-hidden-accessible')) pSelect.select2('destroy');
                    if (cSelect.hasClass('select2-hidden-accessible')) cSelect.select2('destroy');
                    comp.remove();
                });
                compIdx = 0;

                // 8. Reset opsi, input diskon & PPN 11%
                const discountNoneRadio = document.querySelector('input[name="discount_type"][value="none"]');
                if (discountNoneRadio) discountNoneRadio.checked = true;
                if (discountValueField) discountValueField.hidden = true;
                if (discountValueInput) {
                    discountValueInput.disabled = true;
                    discountValueInput.value = '';
                }
                if (discountSuffix) discountSuffix.textContent = '%';
                const discWrap = document.getElementById('liveDiscountWrap');
                if (discWrap) discWrap.style.display = 'none';
                $('#tax_enabled_check').prop('checked', false);
                $('#liveTaxDetailsRow').hide();

                // 9. Reset preview teks imposisi
                updateImpositionCalculation();

                // 10. Reset Input Pelanggan & Info Modal Penawaran
                if (typeof $ !== 'undefined' && $('#customer_id').length) {
                    $('#customer_id').val('').trigger('change.select2');
                }
                const cName = document.getElementById('customer_name');
                const cPhone = document.getElementById('customer_phone');
                const cNotes = document.getElementById('customer_notes');
                const bTo = document.getElementById('bill_to');
                const sTo = document.getElementById('ship_to');
                if (cName) cName.value = '';
                if (cPhone) cPhone.value = '';
                if (cNotes) cNotes.value = '';
                if (bTo) bTo.value = '';
                if (sTo) sTo.value = '';
                const today = new Date().toISOString().split('T')[0];
                const next30 = new Date();
                next30.setDate(next30.getDate() + 30);
                const next30Str =
                    `${next30.getFullYear()}-${String(next30.getMonth() + 1).padStart(2, '0')}-${String(next30.getDate()).padStart(2, '0')}`;
                $('#quotation_date').val(today);
                $('#quotation_expired').val(next30Str);
                $('.btn-expire-preset-a3').removeClass('active');
                $('.btn-expire-preset-a3[data-days="30"]').addClass('active');
                updateQuotationCustomerInfo();

                // 11. Reset Sticky Summary Card ke State Awal (Empty State)
                updatePriceTypeBadge();
                syncStickyVisibility(false);
                if (liveCalcSpinner) liveCalcSpinner.style.display = 'none';

                // 12. Reset elemen-elemen modal agar bersih
                const modalQuoteBody = document.getElementById('modalQuoteTableBody');
                if (modalQuoteBody) {
                    modalQuoteBody.innerHTML = `
                        <tr>
                            <td style="padding: 10px;">
                                <strong id="modalQuoteItemTitle">Cetak Digital Print A3+</strong>
                                <div id="modalQuoteItemDesc" style="font-size: 11.5px; color: var(--t-muted);">-</div>
                            </td>
                            <td id="modalQuoteItemQty" style="padding: 10px; text-align: center;">-</td>
                            <td id="modalQuoteItemUnitPrice" style="padding: 10px; text-align: right;">-</td>
                            <td id="modalQuoteItemSubtotal" style="padding: 10px; text-align: right; font-weight: 700;">-</td>
                        </tr>
                    `;
                }
                const quoteSubRow = document.getElementById('modalQuoteSubtotalRow');
                const quoteDiscRow = document.getElementById('modalQuoteDiscountRow');
                const quoteTaxRow = document.getElementById('modalQuoteTaxRow');
                if (quoteSubRow) quoteSubRow.style.display = 'none';
                if (quoteDiscRow) quoteDiscRow.style.display = 'none';
                if (quoteTaxRow) quoteTaxRow.style.display = 'none';

                const singleBody = document.getElementById('techBreakdownTableBody');
                const techExtraBody = document.getElementById('techExtraComponentsRows');
                const multiBody = document.getElementById('techMultiItemBody');
                if (singleBody) singleBody.style.display = 'table-row-group';
                if (techExtraBody) {
                    techExtraBody.style.display = 'table-row-group';
                    techExtraBody.innerHTML = '';
                }
                if (multiBody) {
                    multiBody.style.display = 'none';
                    multiBody.innerHTML = '';
                }
                const techSubRow = document.getElementById('techSubtotalRow');
                const techDiscRow = document.getElementById('techDiscountRow');
                const techTaxRow = document.getElementById('techTaxRow');
                const techBanner = document.getElementById('techDiscountBanner');
                if (techSubRow) techSubRow.style.display = 'none';
                if (techDiscRow) techDiscRow.style.display = 'none';
                if (techTaxRow) techTaxRow.style.display = 'none';
                if (techBanner) techBanner.style.display = 'none';

                setTxt('techRow1Spec', '-');
                setTxt('techRow1Hpp', 'Rp 0');
                setTxt('techRow1Subtotal', 'Rp 0');
                setTxt('techRow2Spec', 'Tanpa Laminasi');
                setTxt('techRow2Hpp', 'Rp 0');
                setTxt('techRow2Subtotal', 'Rp 0');
                setTxt('techRow3Spec', 'Tanpa Potong');
                setTxt('techRow3Hpp', 'Rp 0');
                setTxt('techRow3Subtotal', 'Rp 0');
                setTxt('techKpiTotalHpp', 'Rp 0');
                setTxt('techKpiHppPerSheet', 'Rp 0 / Lembar');
                setTxt('techKpiGrandTotal', 'Rp 0');
                setTxt('techKpiPricePerSheet', 'Rp 0 / Lembar');
                setTxt('techKpiProfit', 'Rp 0');
                setTxt('techKpiMargin', '0%');
                setTxt('techKpiMarkup', '0%');
                setTxt('liveSellingPricePerSheet', 'Rp 0,00');
                setTxt('techPricePerSheetSpec', '-');
                setTxt('techTotalHppMain', 'HPP: Rp 0');
                setTxt('techHppPerSheetCol', '(HPP: Rp 0 / lbr)');
                setTxt('techGrandTotalMain', 'Rp 0');
                setTxt('techGrandTotalPerSheetCol', '(Rp 0 / lbr)');
                setTxt('techPricePerSheetRow', '@ Rp 0 / Lembar');

                if (typeof showToast === 'function') {
                    showToast('info', 'Formulir estimasi telah direset.');
                }
            }

            if (btnResetForm) {
                btnResetForm.addEventListener('click', function(e) {
                    e.preventDefault();
                    resetFormEstimation();
                });
            }

            form.addEventListener('reset', function(e) {
                e.preventDefault();
                resetFormEstimation();
            });

            /* =====================================================
               PRICE LIST DIGITAL PRINT A3+ & DISPLAY INTERACTIVE MODULE
            ===================================================== */
            let priceListRaw = @json($digitalPriceList ?? null);
            let displayPriceListRaw = @json($displayPriceList ?? null);

            let plState = {
                scope: 'sheet', // 'sheet' | 'display'
                category: '{{ $defaultCat ?? 'BC' }}',
                displayProduct: 'all',
                group: 'all', // 'all' | 'general' | 'division'
                side: 'all', // 'all' | 'single' | 'double'
                search: '',
                page: 1,
                pageSize: 10
            };

            const btnScopeSheet = document.getElementById('btnScopeSheet');
            const btnScopeDisplay = document.getElementById('btnScopeDisplay');
            const wrapFilterCategory = document.getElementById('wrapFilterCategory');
            const wrapFilterDisplay = document.getElementById('wrapFilterDisplay');
            const sheetTableWrapper = document.getElementById('sheetTableWrapper');
            const displayTableWrapper = document.getElementById('displayTableWrapper');
            const priceListTitle = document.getElementById('priceListTitle');
            const priceListSubtitle = document.getElementById('priceListSubtitle');

            const plCatSelect = $('#priceListCategoryFilter');
            const plDisplaySelect = $('#priceListDisplayFilter');
            const plPageSizeSelect = $('#priceListPageSize');
            const plSearchInput = document.getElementById('priceListSearch');
            const plSearchClear = document.getElementById('priceListSearchClear');
            const plTableBody = document.getElementById('a3plusPriceListBody');
            const plDisplayTableBody = document.getElementById('displayPriceListBody');
            const plMarkupRow = document.getElementById('markupHeaderRow');
            const plInfo = document.getElementById('priceListInfo');
            const plPagination = document.getElementById('priceListPagination');
            const currentCatBadge = document.getElementById('currentCatBadge');

            // Format Rupiah
            function formatPlRupiah(val) {
                if (val === null || val === undefined || isNaN(val) || Number(val) <= 0)
                    return '<span style="color:var(--t-muted); opacity:0.4;">-</span>';
                return 'Rp ' + Math.round(Number(val)).toLocaleString('id-ID');
            }

            // Switch Scope (Sheet vs Display)
            function switchScope(newScope) {
                if (plState.scope === newScope) return;
                plState.scope = newScope;
                plState.page = 1;
                plState.search = '';
                if (plSearchInput) plSearchInput.value = '';
                if (plSearchClear) plSearchClear.style.display = 'none';

                if (newScope === 'sheet') {
                    btnScopeSheet.classList.add('is-active');
                    btnScopeDisplay.classList.remove('is-active');
                    wrapFilterCategory.style.display = 'inline-flex';
                    wrapFilterDisplay.style.display = 'none';
                    sheetTableWrapper.style.display = 'block';
                    displayTableWrapper.style.display = 'none';
                    if (priceListTitle) priceListTitle.textContent = 'Price List Bertingkat Cetak Lembaran A3+';
                    if (priceListSubtitle) priceListSubtitle.textContent =
                        'Daftar HPP (Kertas & Klik Mesin) dan Rekomendasi Harga Jual Bertingkat (Harga Umum & Harga Divisi).';
                    if (plSearchInput) plSearchInput.placeholder = 'Cari nama material / ukuran...';
                } else {
                    btnScopeDisplay.classList.add('is-active');
                    btnScopeSheet.classList.remove('is-active');
                    wrapFilterCategory.style.display = 'none';
                    wrapFilterDisplay.style.display = 'inline-flex';
                    sheetTableWrapper.style.display = 'none';
                    displayTableWrapper.style.display = 'block';
                    if (priceListTitle) priceListTitle.textContent = 'Price List Paket Produk Display A3+';
                    if (priceListSubtitle) priceListSubtitle.textContent =
                        'Daftar Rekomendasi Harga Jual Paket Display (Kartu Nama, Brosur, dll) berdasarkan Bahan dan Finishing.';
                    if (plSearchInput) plSearchInput.placeholder = 'Cari produk / bahan / laminasi...';
                }

                renderPriceList();
            }

            if (btnScopeSheet) {
                btnScopeSheet.addEventListener('click', function() {
                    switchScope('sheet');
                });
            }

            if (btnScopeDisplay) {
                btnScopeDisplay.addEventListener('click', function() {
                    switchScope('display');
                });
            }

            // Update Markup Header Row berdasarkan Kategori Terpilih (Mode Lembaran)
            function updateMarkupHeaderRow() {
                if (!plMarkupRow || !priceListRaw) return;
                const cat = plState.category;
                const markups = (priceListRaw.categoryMarkups && priceListRaw.categoryMarkups[cat]) ? priceListRaw
                    .categoryMarkups[cat] : null;

                const tierKeys = ['tier_1', 'tier_2_5', 'tier_6_50', 'tier_100', 'tier_300', 'tier_500'];
                const groups = [{
                        key: 'general_single',
                        cls: 'details-digital-group--general_single col-tier-gen-1',
                        pillCls: 'markup-pill--general'
                    },
                    {
                        key: 'general_double',
                        cls: 'details-digital-group--general_double col-tier-gen-2',
                        pillCls: 'markup-pill--general'
                    },
                    {
                        key: 'division_single',
                        cls: 'details-digital-group--division_single col-tier-div-1',
                        pillCls: 'markup-pill--division'
                    },
                    {
                        key: 'division_double',
                        cls: 'details-digital-group--division_double col-tier-div-2',
                        pillCls: 'markup-pill--division'
                    }
                ];

                let html = '';
                groups.forEach(g => {
                    tierKeys.forEach(t => {
                        const mVal = (markups && markups[g.key] && markups[g.key][t]) ? markups[g
                            .key][t] : '-';
                        html +=
                            `<th class="${g.cls}" title="Markup: ${mVal}"><span class="markup-pill ${g.pillCls}">${mVal}</span></th>`;
                    });
                });

                plMarkupRow.innerHTML = html;
            }

            // Update Visibility Kolom Tipe Harga & Sisi Cetak
            function updateColumnVisibility() {
                if (plState.scope === 'sheet') {
                    const table = document.getElementById('a3plusPriceListTable');
                    if (!table) return;

                    const gGen1 = table.querySelectorAll('.col-tier-gen-1');
                    const gGen2 = table.querySelectorAll('.col-tier-gen-2');
                    const gDiv1 = table.querySelectorAll('.col-tier-div-1');
                    const gDiv2 = table.querySelectorAll('.col-tier-div-2');

                    const showGen1 = (plState.group === 'all' || plState.group === 'general') && (plState.side ===
                        'all' || plState.side === 'single');
                    const showGen2 = (plState.group === 'all' || plState.group === 'general') && (plState.side ===
                        'all' || plState.side === 'double');
                    const showDiv1 = (plState.group === 'all' || plState.group === 'division') && (plState.side ===
                        'all' || plState.side === 'single');
                    const showDiv2 = (plState.group === 'all' || plState.group === 'division') && (plState.side ===
                        'all' || plState.side === 'double');

                    gGen1.forEach(el => el.classList.toggle('col-hide', !showGen1));
                    gGen2.forEach(el => el.classList.toggle('col-hide', !showGen2));
                    gDiv1.forEach(el => el.classList.toggle('col-hide', !showDiv1));
                    gDiv2.forEach(el => el.classList.toggle('col-hide', !showDiv2));
                } else {
                    const table = document.getElementById('displayPriceListTable');
                    if (!table) return;

                    const showGen = (plState.group === 'all' || plState.group === 'general');
                    const showDiv = (plState.group === 'all' || plState.group === 'division');
                    const showSingle = (plState.side === 'all' || plState.side === 'single');
                    const showDouble = (plState.side === 'all' || plState.side === 'double');

                    const colGen1 = table.querySelectorAll('.col-display-gen-1');
                    const colGen2 = table.querySelectorAll('.col-display-gen-2');
                    const colDiv1 = table.querySelectorAll('.col-display-div-1');
                    const colDiv2 = table.querySelectorAll('.col-display-div-2');

                    colGen1.forEach(el => el.classList.toggle('col-hide', !(showGen && showSingle)));
                    colGen2.forEach(el => el.classList.toggle('col-hide', !(showGen && showDouble)));
                    colDiv1.forEach(el => el.classList.toggle('col-hide', !(showDiv && showSingle)));
                    colDiv2.forEach(el => el.classList.toggle('col-hide', !(showDiv && showDouble)));
                }
            }

            // Router Render
            function renderPriceList() {
                if (plState.scope === 'sheet') {
                    renderSheetPriceList();
                } else {
                    renderDisplayPriceList();
                }
            }

            // 1. Render Body Tabel Lembaran (Sheet)
            function renderSheetPriceList() {
                if (!plTableBody || !priceListRaw || !Array.isArray(priceListRaw.details)) {
                    if (plTableBody) {
                        plTableBody.innerHTML =
                            '<tr><td colspan="31" style="text-align:center; padding:28px; color:var(--t-muted);">Data price list cetak lembaran belum tersedia.</td></tr>';
                    }
                    return;
                }

                const filtered = priceListRaw.details.filter(item => {
                    const matchCat = (plState.category === 'all') || (item.category_name === plState
                        .category);
                    const matchSearch = (!plState.search) ||
                        (item.material_name && item.material_name.toLowerCase().includes(plState.search
                            .toLowerCase())) ||
                        (item.size_label && item.size_label.toLowerCase().includes(plState.search
                            .toLowerCase()));
                    return matchCat && matchSearch;
                });

                const totalItems = filtered.length;
                const pageSize = plState.pageSize === 'all' ? (totalItems || 1) : parseInt(plState.pageSize, 10);
                const totalPages = Math.ceil(totalItems / pageSize) || 1;

                if (plState.page > totalPages) plState.page = totalPages;
                if (plState.page < 1) plState.page = 1;

                const startIdx = (plState.page - 1) * pageSize;
                const endIdx = plState.pageSize === 'all' ? totalItems : Math.min(startIdx + pageSize, totalItems);
                const pageItems = filtered.slice(startIdx, endIdx);

                updateMarkupHeaderRow();

                if (currentCatBadge) {
                    currentCatBadge.innerHTML =
                        `<i class="bi bi-folder2-open me-1"></i> Kategori: ${plState.category === 'all' ? 'Semua' : plState.category}`;
                }

                if (pageItems.length === 0) {
                    plTableBody.innerHTML = `
                        <tr>
                            <td colspan="31" style="text-align: center; padding: 42px 16px; color: var(--t-muted);">
                                <div style="font-size: 28px; margin-bottom: 8px; color: var(--t-muted); opacity: 0.6;"><i class="bi bi-inbox-fill"></i></div>
                                <div style="font-size: 14px; font-weight: 700; color: var(--t-base); margin-bottom: 4px;">Material Tidak Ditemukan</div>
                                <div style="font-size: 12.5px;">Tidak ada material yang cocok dengan filter kategori atau kata kunci pencarian.</div>
                            </td>
                        </tr>
                    `;
                } else {
                    let tbodyHtml = '';
                    const tierKeys = ['tier_1', 'tier_2_5', 'tier_6_50', 'tier_100', 'tier_300', 'tier_500'];

                    pageItems.forEach((item, idx) => {
                        const no = startIdx + idx + 1;
                        let tr = `<tr>`;
                        tr +=
                            `<td class="details-digital-sticky details-digital-col-no" style="text-align:center; color:var(--t-muted); font-size:12px;">${no}</td>`;
                        tr += `<td class="details-digital-sticky details-digital-col-material font-semibold" style="font-weight:700; color:var(--t-base);">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:6px;">
                                <span>${item.material_name}</span>
                                ${plState.category === 'all' ? `<span class="badge" style="font-size:10px; padding:2px 6px; background:var(--bg-muted); color:var(--t-muted); border:1px solid var(--border);">${item.category_name}</span>` : ''}
                            </div>
                        </td>`;
                        tr +=
                            `<td class="details-digital-size" style="text-align:center;"><span style="display:inline-block; padding:2px 7px; background:var(--bg-muted); border-radius:5px; font-size:11.5px; color:var(--t-muted); border:1px solid var(--border);">${item.size_label || '-'}</span></td>`;
                        tr +=
                            `<td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.paper_cost)}</td>`;
                        tr +=
                            `<td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.click_cost)}</td>`;
                        tr +=
                            `<td class="details-digital-cost details-digital-cost-total" style="text-align:right; font-weight:700;">${formatPlRupiah(item.single_print_cost)}</td>`;
                        tr +=
                            `<td class="details-digital-cost details-digital-cost-total" style="text-align:right; font-weight:700;">${formatPlRupiah(item.double_print_cost)}</td>`;

                        // General Single
                        tierKeys.forEach(t => {
                            const p = (item.prices && item.prices.general_single) ? item.prices
                                .general_single[t] : null;
                            tr +=
                                `<td class="details-digital-price details-digital-group--general_single col-tier-gen-1" style="text-align:right;">${formatPlRupiah(p)}</td>`;
                        });

                        // General Double
                        tierKeys.forEach(t => {
                            const p = (item.prices && item.prices.general_double) ? item.prices
                                .general_double[t] : null;
                            tr +=
                                `<td class="details-digital-price details-digital-group--general_double col-tier-gen-2" style="text-align:right;">${formatPlRupiah(p)}</td>`;
                        });

                        // Division Single
                        tierKeys.forEach(t => {
                            const p = (item.prices && item.prices.division_single) ? item.prices
                                .division_single[t] : null;
                            tr +=
                                `<td class="details-digital-price details-digital-group--division_single col-tier-div-1" style="text-align:right;">${formatPlRupiah(p)}</td>`;
                        });

                        // Division Double
                        tierKeys.forEach(t => {
                            const p = (item.prices && item.prices.division_double) ? item.prices
                                .division_double[t] : null;
                            tr +=
                                `<td class="details-digital-price details-digital-group--division_double col-tier-div-2" style="text-align:right;">${formatPlRupiah(p)}</td>`;
                        });

                        tr += `</tr>`;
                        tbodyHtml += tr;
                    });

                    plTableBody.innerHTML = tbodyHtml;
                }

                updateColumnVisibility();

                const catLabel = plState.category === 'all' ? 'Semua Kategori' : `Kategori: ${plState.category}`;
                if (totalItems > 0) {
                    plInfo.innerHTML =
                        `<i class="bi bi-info-circle me-1 text-primary"></i> Menampilkan <strong>${startIdx + 1}</strong> sampai <strong>${endIdx}</strong> dari <strong>${totalItems}</strong> material (${catLabel})`;
                } else {
                    plInfo.innerHTML =
                        `<i class="bi bi-info-circle me-1 text-muted"></i> Tidak ada material (${catLabel})`;
                }

                renderPaginationButtons(totalPages, totalItems);
            }

            function renderDisplayPriceList() {
                if (!plDisplayTableBody || !displayPriceListRaw || !Array.isArray(displayPriceListRaw.details)) {
                    if (plDisplayTableBody) {
                        plDisplayTableBody.innerHTML =
                            '<tr><td colspan="7" style="text-align:center; padding:28px; color:var(--t-muted);">Data price list paket display belum tersedia.</td></tr>';
                    }
                    return;
                }

                const filtered = displayPriceListRaw.details.filter(item => {
                    const matchProduct = (plState.displayProduct === 'all') || (item.display_name ===
                        plState.displayProduct);
                    const matchSearch = (!plState.search) ||
                        (item.display_name && item.display_name.toLowerCase().includes(plState.search
                            .toLowerCase())) ||
                        (item.component_name && item.component_name.toLowerCase().includes(plState.search
                            .toLowerCase())) ||
                        (item.size_label && item.size_label.toLowerCase().includes(plState.search
                            .toLowerCase())) ||
                        (item.package_label && item.package_label.toLowerCase().includes(plState.search
                            .toLowerCase()));
                    return matchProduct && matchSearch;
                });

                const totalItems = filtered.length;
                const pageSize = plState.pageSize === 'all' ? (totalItems || 1) : parseInt(plState.pageSize, 10);
                const totalPages = Math.ceil(totalItems / pageSize) || 1;

                if (plState.page > totalPages) plState.page = totalPages;
                if (plState.page < 1) plState.page = 1;

                const startIdx = (plState.page - 1) * pageSize;
                const endIdx = plState.pageSize === 'all' ? totalItems : Math.min(startIdx + pageSize, totalItems);
                const pageItems = filtered.slice(startIdx, endIdx);

                if (currentCatBadge) {
                    currentCatBadge.innerHTML =
                        `<i class="bi bi-box-seam me-1"></i> Display: ${plState.displayProduct === 'all' ? 'Semua Produk' : plState.displayProduct}`;
                }

                if (pageItems.length === 0) {
                    plDisplayTableBody.innerHTML = `
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 42px 16px; color: var(--t-muted);">
                                <div style="font-size: 28px; margin-bottom: 8px; color: var(--t-muted); opacity: 0.6;"><i class="bi bi-box-seam"></i></div>
                                <div style="font-size: 14px; font-weight: 700; color: var(--t-base); margin-bottom: 4px;">Produk Display Tidak Ditemukan</div>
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
                        tr += `<td class="details-digital-sticky details-digital-col-material font-semibold" style="font-weight:700; color:var(--t-base);">
                            <div style="display:flex; flex-direction:column; gap:5px;">
                                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                    <span class="display-type-pill display-type-pill--package"><i class="bi bi-box-seam"></i> Paket Komplit</span>
                                    <span style="font-size:13px; font-weight:700; color:var(--t-base);">${item.component_name}</span>
                                    ${plState.displayProduct === 'all' ? `<span class="display-product-tag"><i class="bi bi-tag-fill me-1 text-primary"></i>${item.display_name}</span>` : ''}
                                </div>
                                <div style="display:flex; align-items:center; gap:8px; font-size:11.5px; color:var(--t-muted); font-weight:500;">
                                    <span><i class="bi bi-check2-circle text-success me-1"></i>Sudah termasuk Cetak &amp; Bahan (Siap Pakai)</span>
                                    ${item.sheet_label ? `<span style="opacity:0.75;">· ${item.sheet_label}</span>` : ''}
                                </div>
                            </div>
                        </td>`;
                        tr += `<td style="text-align:center;">
                            <div style="display:flex; flex-direction:column; gap:2px; align-items:center;">
                                <span style="font-weight:700; font-size:13px; color:var(--t-base);">${item.size_label}</span>
                                <span class="badge" style="font-size:10.5px; padding:2px 7px; background:var(--bg-muted); color:var(--t-muted); border:1px solid var(--border);">${item.package_label}</span>
                            </div>
                        </td>`;

                        // Harga Umum (1 Muka & 2 Muka)
                        tr +=
                            `<td class="details-digital-price col-display-gen col-display-gen-1" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.general_price)}</td>`;
                        tr +=
                            `<td class="details-digital-price col-display-gen col-display-gen-2" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.general_price_2_side)}</td>`;

                        // Harga Divisi (1 Muka & 2 Muka)
                        tr +=
                            `<td class="details-digital-price col-display-div col-display-div-1" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.division_price)}</td>`;
                        tr +=
                            `<td class="details-digital-price col-display-div col-display-div-2" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.division_price_2_side)}</td>`;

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

            // Tipe Harga Tabs (Semua / Umum / Divisi)
            const priceTypeTabs = document.querySelectorAll('#priceTypeTabWrap .matrix-tab-btn');
            priceTypeTabs.forEach(btn => {
                btn.addEventListener('click', function() {
                    priceTypeTabs.forEach(b => b.classList.remove('is-active'));
                    this.classList.add('is-active');
                    plState.group = this.getAttribute('data-group') || 'all';
                    updateColumnVisibility();
                });
            });

            // Sisi Cetak Tabs (Semua / 1 Muka / 2 Muka)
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

            // Re-fetch saat lokasi diubah di form utama
            locationSelect.on('change', async function() {
                const locId = $(this).val();
                if (!locId) return;
                try {
                    const url = `{{ route('admin_get_pricelist_a3plus') }}?location_id=${locId}`;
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
                            } else if (json.data.categories.includes('BC')) {
                                plCatSelect.val('BC');
                            } else {
                                plCatSelect.val(json.data.categories[0] || 'all');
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
                    console.error('Gagal mengambil price list untuk lokasi terpilih:', err);
                }
            });

            // =====================================================
            // CETAKIA INTEGRATION: TAX (PPN 11%) & QUOTATION DISPATCH
            // =====================================================
            function calculateTaxAndTotal() {
                const isTaxEnabled = $('#tax_enabled_check').is(':checked');
                const isMultiQueue = quotationQueue.length > 0;

                if (lastCalculatedData) {
                    const subtotal = Number(lastCalculatedData.subtotal) || 0;
                    const discountAmount = Number(lastCalculatedData.discount_amount) || 0;
                    const dpp = Math.max(0, subtotal - discountAmount);
                    const taxAmount = isTaxEnabled ? Math.round(dpp * 0.11) : 0;
                    const grandTotalWithTax = dpp + taxAmount;

                    // Kotak Atas: pada mode multi-item tampilkan harga item aktif sebelum diskon/PPN global
                    const topDisplayedTotal = isMultiQueue ? subtotal : grandTotalWithTax;
                    setTxt('liveSellingPriceLabel', isMultiQueue ? 'Estimasi Item Aktif (Sebelum Diskon/PPN)' :
                        'Total Rekomendasi Harga Jual');
                    $('#liveTotalSellingPrice').text(formatRupiah(topDisplayedTotal));

                    const discountWrap = document.getElementById('liveDiscountWrap');
                    if (discountWrap) {
                        discountWrap.style.display = (!isMultiQueue && discountAmount > 0) ? 'block' : 'none';
                    }

                    const isLayoutMode = ($('#production_mode').val() === 'layout' || lastCalculatedData
                        .production_mode === 'Hitung Layout');
                    const formQty = parseInt($('#qty').val(), 10) || 0;
                    const finalQty = isLayoutMode ? (formQty > 0 ? formQty : (parseInt(lastCalculatedData.qty,
                        10) || 1)) : (parseInt(lastCalculatedData.total_sheets, 10) || parseInt($('#sheet_qty')
                        .val(), 10) || 1);
                    if (finalQty > 0) {
                        $('#liveSellingPricePerPcs').text(formatRupiah(topDisplayedTotal / finalQty));
                    }

                    const finalSheets = parseInt(lastCalculatedData.total_sheets, 10) || parseInt($('#sheet_qty')
                        .val(), 10) || 1;
                    if (finalSheets > 0) {
                        $('#liveSellingPricePerSheet').text(formatRupiah(topDisplayedTotal / finalSheets));
                    }

                    // Ringkasan Total Mode 1 Item di panel bawah (area Global Diskon & PPN)
                    setTxt('singleSubtotalVal', formatRupiah(subtotal));
                    const sDiscRow = document.getElementById('singleDiscountRow');
                    if (sDiscRow) {
                        if (discountAmount > 0) {
                            sDiscRow.style.display = 'flex';
                            const discLbl = lastCalculatedData.discount_type === 'percentage' ?
                                `${lastCalculatedData.discount_value}%` : 'Nominal';
                            setTxt('singleDiscountLabel', discLbl);
                            setTxt('singleDiscountVal', '- ' + formatRupiah(discountAmount));
                        } else {
                            sDiscRow.style.display = 'none';
                        }
                    }
                    const sTaxRow = document.getElementById('singleTaxRow');
                    if (sTaxRow) {
                        if (isTaxEnabled) {
                            sTaxRow.style.display = 'flex';
                            setTxt('singleTaxVal', '+ ' + formatRupiah(taxAmount));
                        } else {
                            sTaxRow.style.display = 'none';
                        }
                    }
                    setTxt('singleGrandTotalVal', formatRupiah(grandTotalWithTax));

                    if (!isMultiQueue) {
                        if (isTaxEnabled) {
                            $('#liveTaxDetailsRow').slideDown(150);
                            $('#liveTaxBaseAmount').text(formatRupiah(dpp));
                            $('#liveTaxPpnRow').show();
                            $('#liveTaxAmountVal').text('+ ' + formatRupiah(taxAmount));
                        } else {
                            $('#liveTaxDetailsRow').slideUp(150);
                        }
                    }
                }

                if (isMultiQueue) {
                    const s = computeQueueQuotationSummary();
                    if (isTaxEnabled) {
                        $('#liveTaxDetailsRow').slideDown(150);
                        $('#liveTaxBaseAmount').text(formatRupiah(s.dpp));
                        $('#liveTaxPpnRow').show();
                        $('#liveTaxAmountVal').text('+ ' + formatRupiah(s.taxAmount));
                    } else {
                        $('#liveTaxDetailsRow').slideUp(150);
                    }
                }

                renderQuotationQueuePanel();
                renderQuotationAndTechnicalModals();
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
                } else if (type === 'info') {
                    iconHtml = '<i class="bi bi-info-circle-fill" style="color: #3b82f6; font-size: 20px;"></i>';
                    borderLeftColor = '#3b82f6';
                    iconBg = 'rgba(59, 130, 246, 0.15)';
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

                if (!lastCalculatedData && quotationQueue.length === 0) {
                    showNotificationToast('Perhitungan Belum Siap',
                        'Silakan lengkapi formulir estimasi terlebih dahulu hingga hasil hitungan muncul.',
                        'warning');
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

                const custName = $('#customer_id option:selected').data('name') || 'Pelanggan Terpilih';
                const salesName = $('#cetakia_user_id option:selected').text().trim();
                const termsText = $('#cetakia_terms option:selected').text().trim();

                if (quotationQueue.length > 0) {
                    const s = computeQueueQuotationSummary();
                    const first = s.items[0];
                    const itemsPayload = s.items.map(toCetakiaItemObject);

                    pendingCetakiaPayload = {
                        customer_id: customerId,
                        customer_name: custName,
                        customer_phone: ($('#customer_phone').val() || '').trim(),
                        sales_name: salesName,
                        estimation_type: 'a3_plus',
                        location_id: first.locationId || $('#location_id').val() || null,
                        price_type: first.priceType || $('#price_type').val() || 'general',
                        total_hpp: s.totalHpp,
                        total_profit: s.profit,
                        margin_percent: Math.round((s.margin || 0) * 100) / 100,
                        markup_percent: Math.round((s.markup || 0) * 100) / 100,
                        user_id: userId,
                        quotation_date: $('#quotation_date').val() || new Date().toISOString().split(
                            'T')[0],
                        quotation_expired: $('#quotation_expired').val() || new Date().toISOString()
                            .split('T')[0],
                        bill_to: billTo,
                        ship_to: shipTo,
                        notes: ($('#customer_notes').val() || '').trim(),
                        terms: parseInt($('#cetakia_terms').val(), 10) || 0,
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
                            grandTotal: s.grandTotal,
                            itemQty: s.totalSheets,
                            itemCount: s.count
                        }
                    };

                    $('#confirmCustomerName').text(custName);
                    $('#confirmSalesName').text(salesName);
                    const confirmListHtml = `
                        <div><strong>${s.count} Item Digital Print A3+</strong> (${s.totalSheets.toLocaleString('id-ID')} Lembar total)</div>
                        <div class="confirm-items-scroll">
                            ${s.items.map((it, idx) => `
                                                <div class="confirm-item-chip">
                                                    <span class="confirm-item-chip-name">${idx + 1}. ${escapeHtmlA3(it.itemName)} (${it.qtySheets.toLocaleString('id-ID')} lbr · ${escapeHtmlA3(it.finishedSize)})</span>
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
                        $('#confirmDiscountVal').text('- ' + formatRupiah(s.discountAmount));
                    } else {
                        $('#confirmDiscountRow').hide();
                    }
                    $('#confirmTaxText').text(s.isTax ? ('+ ' + formatRupiah(s.taxAmount)) :
                        'Non-PPN (0%)');
                    $('#confirmGrandTotal').text(formatRupiah(s.grandTotal));
                } else {
                    const isTax = $('#tax_enabled_check').is(':checked');
                    const subtotal = lastCalculatedData.subtotal || 0;
                    const discAmt = lastCalculatedData.discount_amount || 0;
                    const dpp = Math.max(0, subtotal - discAmt);
                    const taxAmt = isTax ? Math.round(dpp * 0.11) : 0;
                    const grandTotal = dpp + taxAmt;

                    const rawColor = String(lastCalculatedData.print_color || $('#print_color').val() || '')
                        .toLowerCase();
                    const isBw = (rawColor === 'bw' || rawColor.includes('hitam') || rawColor.includes(
                        'b/w'));
                    const printColorText = isBw ? 'Hitam Putih' : 'Full Color';
                    const printSideVal = lastCalculatedData.print_side || $('#print_side').val();
                    const printSideText = (String(printSideVal).includes('2') ? '2 Sisi' : '1 Sisi');
                    const sizeText = (lastCalculatedData.finished_size ? lastCalculatedData.finished_size
                        .replace(/×/g, 'x') : '-');

                    const itemDesc = [
                        (lastCalculatedData.material_name || '-'),
                        printColorText + '_' + printSideText,
                        sizeText,
                        'Imposisi ' + (lastCalculatedData.imposition_info || '-'),
                        lastCalculatedData.lamination ? (lastCalculatedData.lamination_name ||
                            'Laminasi') : 'Tanpa Laminasi',
                        lastCalculatedData.cutting ? (lastCalculatedData.cutting_name || 'Cutting') :
                        'Tanpa Cutting'
                    ].join('_');

                    const itemName = (lastCalculatedData.material_name || 'Digital Print A3+').trim();

                    // Nilai kuantitas yang dikirim ke Quotation Cetakia adalah Jumlah Lembar (sheets), bukan nilai pcs
                    const finalItemQty = parseInt(lastCalculatedData.total_sheets) || parseInt($(
                        '#sheet_qty').val()) || 1;
                    const finalItemPrice = finalItemQty > 0 ? Math.round((subtotal / finalItemQty) * 100) /
                        100 : subtotal;

                    // Simpan payload untuk dieksekusi dari modal konfirmasi
                    pendingCetakiaPayload = {
                        customer_id: customerId,
                        customer_name: custName,
                        customer_phone: ($('#customer_phone').val() || '').trim(),
                        sales_name: salesName,
                        estimation_type: 'a3_plus',
                        location_id: $('#location_id').val() || null,
                        price_type: $('#price_type').val() || 'general',
                        total_hpp: lastCalculatedData.total_hpp || 0,
                        total_profit: lastCalculatedData.profit || 0,
                        margin_percent: lastCalculatedData.margin || 0,
                        markup_percent: lastCalculatedData.markup || 0,
                        user_id: userId,
                        quotation_date: $('#quotation_date').val() || new Date().toISOString().split(
                            'T')[0],
                        quotation_expired: $('#quotation_expired').val() || new Date().toISOString()
                            .split('T')[0],
                        bill_to: billTo,
                        ship_to: shipTo,
                        notes: ($('#customer_notes').val() || '').trim(),
                        terms: parseInt($('#cetakia_terms').val()) || 0,
                        sub_total: subtotal,
                        discount_enabled: discAmt > 0,
                        discount_type: lastCalculatedData.discount_type === 'percentage' ? 'percent' :
                            'nominal',
                        discount: lastCalculatedData.discount_value || 0,
                        discount_amount: discAmt,
                        tax_enabled: isTax,
                        tax: isTax ? 11 : 0,
                        tax_amount: taxAmt,
                        pph_enabled: false,
                        pph: 0,
                        pph_amount: 0,
                        grand_total: grandTotal,
                        items: [{
                            type: 'product',
                            item: itemName,
                            category: 'Digital Print A3+',
                            material_name: lastCalculatedData.material_name || '',
                            description: itemDesc,
                            qty: finalItemQty,
                            price: finalItemPrice,
                            unit_id: A3_LEMBAR_UNIT_ID,
                            unit_name: 'Lembar',
                            unit_code: 'lbr',
                            amount: subtotal,
                            hpp_per_unit: finalItemQty > 0 ? (lastCalculatedData.total_hpp /
                                finalItemQty) : 0,
                            total_hpp: lastCalculatedData.total_hpp || 0,
                            profit: lastCalculatedData.profit || 0,
                            margin_percent: lastCalculatedData.margin || 0,
                            markup_percent: lastCalculatedData.markup || 0,
                            technical_details: {
                                material_name: lastCalculatedData.material_name || '',
                                print_color: lastCalculatedData.print_color || $('#print_color')
                                    .val(),
                                print_side: lastCalculatedData.print_side || $('#print_side')
                                    .val(),
                                finished_size: lastCalculatedData.finished_size || '',
                                total_sheets: finalItemQty,
                                imposition_info: lastCalculatedData.imposition_info || '',
                                lamination: Boolean(lastCalculatedData.lamination),
                                lamination_name: lastCalculatedData.lamination_name || '',
                                lamination_cost: lastCalculatedData.lamination_subtotal || 0,
                                cutting: Boolean(lastCalculatedData.cutting),
                                cutting_name: lastCalculatedData.cutting_name || '',
                                cutting_cost: lastCalculatedData.cutting_subtotal || 0,
                                size_items: lastCalculatedData.size_items || [],
                                first_sheet_items: lastCalculatedData.first_sheet_items || [],
                                production_mode: $('#production_mode').val() || 'layout'
                            }
                        }],
                        _display: {
                            customerName: custName,
                            salesName: salesName,
                            grandTotal: grandTotal,
                            itemQty: finalItemQty,
                            itemPrice: finalItemPrice
                        }
                    };

                    // Isi data ke modal konfirmasi
                    $('#confirmCustomerName').text(custName);
                    $('#confirmSalesName').text(salesName);
                    $('#confirmItemDesc').text(itemName + ' (' + finalItemQty.toLocaleString('id-ID') +
                        ' Lembar A3+)');
                    $('#confirmTermsText').text(termsText);
                    $('#confirmSubtotalVal').text(formatRupiah(subtotal));
                    if (discAmt > 0) {
                        const singleDiscLbl = lastCalculatedData.discount_type === 'percentage' ?
                            `${lastCalculatedData.discount_value}%` :
                            'Nominal';
                        $('#confirmDiscountRow').css('display', 'flex');
                        $('#confirmDiscountLabel').text(singleDiscLbl);
                        $('#confirmDiscountVal').text('- ' + formatRupiah(discAmt));
                    } else {
                        $('#confirmDiscountRow').hide();
                    }
                    $('#confirmTaxText').text(isTax ? ('+ ' + formatRupiah(taxAmt)) : 'Non-PPN (0%)');
                    $('#confirmGrandTotal').text(formatRupiah(grandTotal));
                }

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
                    navigator.clipboard.writeText(code).then(function() {
                        showNotificationToast('Nomor Disalin!', 'Kode penawaran ' + code +
                            ' telah disalin ke clipboard.', 'success');
                    });
                }
            });

            // Inisialisasi awal render tabel
            renderPriceList();
            // Panggil inisialisasi awal jika form sudah memiliki nilai
            updatePriceTypeBadge();
            setTimeout(function() {
                executeRealtimeCalculation();
            }, 600);

        });

        $(document).on('wheel', 'input[type="number"]', function() {
            this.blur();
        });
    </script>
@endsection
