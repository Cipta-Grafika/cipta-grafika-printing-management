@extends('admin_master')

@section('contents')
    <style>
        /* =========================================================
           MULTI-PRODUCT ESTIMATOR LAYOUT SHELL (DARK & LIGHT THEME)
        ========================================================== */
        .main,
        .content,
        .mp-form-col,
        .mp-summary-col {
            min-width: 0;
            max-width: 100%;
        }

        .d-topbar {
            z-index: 40;
        }

        /* Hero */
        .mp-hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .mp-hero-text {
            flex: 1;
            min-width: 260px;
        }

        .mp-eyebrow {
            color: var(--primary);
            font-weight: 700;
            letter-spacing: 0.8px;
        }

        .mp-hero-title {
            margin: 6px 0 8px;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--t-base);
        }

        .mp-hero-sub {
            margin: 0;
            color: var(--t-muted);
            font-size: 13.5px;
            line-height: 1.5;
        }

        .btn-back-header {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-base);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-back-header:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-soft, rgba(59, 130, 246, 0.08));
        }

        /* Outer Category Tabs */
        .mp-tab-container {
            margin-bottom: 20px;
        }

        .mp-tabs-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .mp-tab-btn {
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

        .mp-tab-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-soft, rgba(59, 130, 246, 0.08));
        }

        .mp-tab-btn.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 4px 14px var(--primary-ring, rgba(59, 130, 246, 0.28));
        }

        /* 2-Column Estimator Grid */
        .mp-estimator-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(340px, 0.85fr);
            gap: 24px;
            align-items: start;
        }

        /* Module Cards (Left) */
        .mp-module-card,
        .mp-sticky-card {
            padding: 0;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--bg-card);
            overflow: hidden;
        }

        .mp-module-card {
            margin-bottom: 20px;
        }

        .mp-module-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 16px 20px;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
        }

        .mp-module-head-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .mp-step-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: var(--primary-soft, rgba(37, 99, 235, 0.12));
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--primary-ring, rgba(37, 99, 235, 0.25));
            flex-shrink: 0;
        }

        .mp-module-title {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--t-base);
            margin: 0;
            line-height: 1.3;
        }

        .mp-module-subtitle {
            font-size: 12px;
            color: var(--t-muted);
            margin: 2px 0 0;
            line-height: 1.4;
        }

        .mp-scope-pill,
        .mp-cat-pill {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            background: var(--bg-muted);
            color: var(--t-muted);
            border: 1px solid var(--border);
            white-space: nowrap;
        }

        .mp-cat-pill {
            background: var(--primary-soft, rgba(37, 99, 235, 0.12));
            color: var(--primary);
            border-color: var(--primary-ring, rgba(37, 99, 235, 0.25));
        }

        .mp-module-body {
            padding: 20px;
        }

        /* Tab Panels & Price List Panels Visibility */
        .mp-tab-panels .mp-tab-panel,
        .mp-pricelist-panels .mp-pricelist-panel {
            display: none;
        }

        .mp-tab-panels .mp-tab-panel.active,
        .mp-pricelist-panels .mp-pricelist-panel.active {
            display: block;
        }

        /* Address Panel & Presets */
        .address-sync-panel {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 18px;
        }

        .address-sync-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 700;
            color: var(--t-base);
            flex-wrap: wrap;
        }

        .badge-req-cetakia {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            background: rgba(37, 99, 235, 0.12);
            color: var(--primary);
            border: 1px solid rgba(37, 99, 235, 0.25);
        }

        .btn-copy-address,
        .quote-preset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 9px;
            font-size: 11px;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--t-muted);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-copy-address:hover,
        .quote-preset-btn:hover {
            background: var(--primary-soft, rgba(37, 99, 235, 0.1));
            color: var(--primary);
            border-color: var(--primary);
        }

        .quote-preset-btn.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
        }

        .form-module-divider {
            height: 1px;
            background: var(--border);
            margin: 22px 0;
        }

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

        /* Placeholder Boxes */
        .mp-placeholder-box {
            border: 1.5px dashed var(--border);
            border-radius: 10px;
            background: var(--bg-muted);
            padding: 18px 16px;
        }

        .mp-placeholder-box--tall {
            min-height: 240px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .mp-placeholder-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--t-base);
            margin-bottom: 6px;
        }

        .mp-placeholder-desc {
            font-size: 12.5px;
            color: var(--t-muted);
            margin: 0;
            line-height: 1.5;
            max-width: 460px;
        }

        /* Sticky Summary Card (Right) */
        .mp-sticky-card {
            position: static;
        }

        @media (min-width: 1081px) {
            .mp-sticky-card {
                position: sticky;
                top: 76px;
                z-index: 1;
            }
        }

        .mp-summary-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding: 18px 22px;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
        }

        .mp-summary-head-info {
            min-width: 0;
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

        .mp-summary-body {
            padding: 20px 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .mp-grand-total-box {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--bg-muted);
            padding: 16px;
            text-align: center;
        }

        .mp-grand-total-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: var(--t-muted);
            margin-bottom: 6px;
        }

        .mp-grand-total-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.2;
        }

        .mp-grand-total-note {
            display: block;
            font-size: 11.5px;
            color: var(--t-muted);
            margin-top: 6px;
        }

        /* =========================================================
           A3+ SIZE ROWS & CANVAS LAYOUT PREVIEW STYLING
        ========================================================== */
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

        /* Modal Overlay */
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
        }

        /* =========================================================
           PRICE LIST MATRIX CARD & TABLE STYLING
        ========================================================== */
        .matrix-card {
            border-radius: 14px;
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
            border-top-left-radius: 14px;
            border-top-right-radius: 14px;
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
            line-height: 1.3;
        }

        .matrix-subtitle {
            margin: 0;
            font-size: 12.5px;
            color: var(--t-muted);
            line-height: 1.4;
        }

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
            flex-wrap: wrap;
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
            padding-top: 8px;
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

        /* Sticky & Solid Opaque Price List Table Cells */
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

        #a3plusPriceListTable thead th {
            background-color: #f1f5f9 !important;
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

        .details-digital-table tbody tr:hover td,
        .details-digital-table tbody tr:hover td.details-digital-sticky {
            background-color: #1c2538 !important;
        }

        :root[data-theme="light"] .details-digital-table tbody tr:hover td,
        :root[data-theme="light"] .details-digital-table tbody tr:hover td.details-digital-sticky {
            background-color: #f1f5f9 !important;
        }

        #a3plusPriceListTable thead th.details-digital-group--general_single,
        #a3plusPriceListTable thead th.details-digital-group--general_double {
            background-color: #fef5e7 !important;
            color: #92400e !important;
            font-weight: 700;
            border-bottom: 1px solid var(--border) !important;
        }

        #a3plusPriceListTable thead th.details-digital-group--division_single,
        #a3plusPriceListTable thead th.details-digital-group--division_double {
            background-color: #e7f8f2 !important;
            color: #065f46 !important;
            font-weight: 700;
            border-bottom: 1px solid var(--border) !important;
        }

        :root[data-theme="dark"] #a3plusPriceListTable thead th.details-digital-group--general_single,
        :root[data-theme="dark"] #a3plusPriceListTable thead th.details-digital-group--general_double {
            background-color: #2b282a !important;
            color: #fbbf24 !important;
        }

        :root[data-theme="dark"] #a3plusPriceListTable thead th.details-digital-group--division_single,
        :root[data-theme="dark"] #a3plusPriceListTable thead th.details-digital-group--division_double {
            background-color: #142b35 !important;
            color: #34d399 !important;
        }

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
        }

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
        }

        .price-page-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .col-hide {
            display: none !important;
        }

        /* Display Price List Table */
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
            font-size: 11.5px;
            position: sticky !important;
            top: 0 !important;
            height: 44px !important;
            line-height: 44px !important;
            padding: 0 16px !important;
            background-color: #172033 !important;
            color: #f1f5f9 !important;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 12 !important;
        }

        :root[data-theme="light"] #displayPriceListTable thead th {
            background-color: #e2e8f0 !important;
            color: #1e293b !important;
        }

        #displayPriceListTable thead th.col-display-group-gen {
            background-color: #2b1f08 !important;
            color: #fbbf24 !important;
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
            border-bottom: 2px solid #8b5cf6 !important;
        }

        :root[data-theme="light"] #displayPriceListTable thead th.col-display-group-div {
            background-color: #ede9fe !important;
            color: #5b21b6 !important;
            border-bottom: 2px solid #7c3aed !important;
        }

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

        #displayPriceListTable tbody tr:hover td,
        #displayPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #1c2538 !important;
        }

        :root[data-theme="light"] #displayPriceListTable tbody tr:hover td,
        :root[data-theme="light"] #displayPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #f1f5f9 !important;
        }

        .display-type-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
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

        /* Select2 Compatibility */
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

        .select2-container--default .select2-dropdown {
            background-color: var(--bg-card) !important;
            border: 1px solid var(--border) !important;
            border-radius: 8px !important;
            box-shadow: var(--shadow-lg) !important;
            z-index: 99999 !important;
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

        /* Responsive Breakpoints */
        @media (max-width: 1080px) {
            .mp-estimator-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .mp-hero-title {
                font-size: 1.45rem;
            }

            .mp-tabs-nav {
                gap: 8px;
            }

            .mp-tab-btn {
                padding: 8px 12px;
                font-size: 12.5px;
                flex: 1 1 auto;
                justify-content: center;
            }

            .mp-module-card {
                margin-bottom: 16px;
                border-radius: 12px;
            }

            .mp-module-head,
            .mp-summary-head {
                padding: 14px 16px;
            }

            .mp-module-body,
            .mp-summary-body {
                padding: 14px 16px;
            }

            .mp-placeholder-box--tall {
                min-height: 180px;
            }
        }

        /* =========================================================
           RESPONSIVE MEDIA QUERIES FOR PRICE LIST MATRIX
        ========================================================== */
        .details-digital-table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* 1. Breakpoint Tablet (641px - 991px) */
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

        /* 2. Breakpoint Mobile (<= 640px) */
        @media (max-width: 640px) {
            .a3-size-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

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

            /* Switcher Cetak Lembaran vs Paket Display */
            .matrix-scope-switcher {
                width: 100%;
                display: flex;
            }

            .matrix-scope-tab {
                flex: 1;
                justify-content: center;
                padding: 6px 10px;
                font-size: 11.5px;
            }

            /* Toolbar Baris 1 */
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

            /* FIX UTAMA: Reset flex-basis 200px agar tidak menjadi tinggi 200px di kolom mobile */
            .matrix-search-box {
                flex: none;
                width: 100%;
                min-width: 0;
                order: unset;
            }

            /* Toolbar Baris 2 */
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

            /* Footer & Pagination (Disesuaikan dengan ID prefiks a3_) */
            .matrix-card-footer {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 10px;
            }

            #a3_priceListInfo {
                text-align: center;
                width: 100%;
            }

            #a3_priceListPagination {
                justify-content: center;
                width: 100%;
                flex-wrap: wrap;
            }

            /* Perkecil lebar kolom sticky kiri di layar HP agar kolom harga mudah di-scroll */
            #displayPriceListTable .details-digital-col-material {
                min-width: 200px;
                max-width: 220px;
                white-space: normal;
            }

            #a3plusPriceListTable .details-digital-col-material {
                min-width: 150px;
                max-width: 170px;
                white-space: normal;
            }
        }

        /* =========================================================
           LARGE FORMAT MODULE & MATRIX TABLE STYLING
        ========================================================== */
        .lf-size-item-row {
            padding: 14px;
            margin: 0 0 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            /* background: var(--bg-muted); */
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
            margin: 0 0 8px;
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

        .lf-layout-preview-thumb-wrap {
            position: relative;
            flex: 0 0 220px;
            width: 220px;
            padding: 6px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--bg-muted);
        }

        .lf-layout-preview-canvas {
            display: block;
            width: 100%;
            height: 88px;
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
            padding: 3px 7px;
            border: 1px solid var(--border);
            border-radius: 999px;
            color: var(--t-base);
            background: var(--bg-card);
            font-size: 9px;
            font-weight: 800;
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
            margin-bottom: 4px;
            color: var(--primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.75px;
            text-transform: uppercase;
        }

        .lf-layout-preview-trigger-title {
            display: block;
            color: var(--t-base);
            font-size: 14.5px;
            font-weight: 800;
        }

        .lf-layout-preview-trigger-label {
            display: block;
            margin-top: 3px;
            color: var(--t-muted);
            font-size: 12px;
        }

        .lf-layout-preview-trigger-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 9px;
        }

        .lf-layout-preview-trigger-stats span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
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
            text-transform: uppercase;
        }

        .lf-layout-preview-overview-card strong {
            display: block;
            margin-top: 2px;
            color: var(--t-base);
            font-size: 13px;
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

        /* Tabel Price List Large Format (#lfPriceListTable) */
        #lfPriceListTable {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            width: max-content;
            min-width: 100%;
        }

        #lfPriceListTable thead th {
            box-sizing: border-box !important;
            white-space: nowrap !important;
            border-right: 1px solid var(--border) !important;
            border-bottom: 1px solid var(--border) !important;
            vertical-align: middle !important;
            font-size: 11.5px;
        }

        #lfPriceListTable thead tr:nth-child(1) th {
            position: sticky !important;
            top: 0 !important;
            height: 42px !important;
            line-height: 42px !important;
            padding: 0 14px !important;
            background-color: #172033 !important;
            color: #f1f5f9 !important;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 12 !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead tr:nth-child(1) th {
            background-color: #e2e8f0 !important;
            color: #1e293b !important;
        }

        #lfPriceListTable thead tr:nth-child(2) th {
            position: sticky !important;
            top: 42px !important;
            height: 38px !important;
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
        }

        #lfPriceListTable thead th[rowspan="2"] {
            top: 0 !important;
            height: 80px !important;
            z-index: 15 !important;
            background-color: #172033 !important;
            color: #f8fafc !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead th[rowspan="2"] {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }

        #lfPriceListTable .details-digital-col-no {
            left: 0 !important;
            width: 44px;
            min-width: 44px;
            text-align: center;
        }

        #lfPriceListTable .details-digital-col-material {
            left: 44px !important;
            width: 300px;
            min-width: 280px;
            max-width: 340px;
            text-align: left;
            box-shadow: 3px 0 6px -2px rgba(0, 0, 0, 0.25);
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

        #lfPriceListTable tbody tr:hover td,
        #lfPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #1c2538 !important;
        }

        :root[data-theme="light"] #lfPriceListTable tbody tr:hover td,
        :root[data-theme="light"] #lfPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #f1f5f9 !important;
        }

        #lfPriceListTable thead th.col-price-general {
            background-color: #2b1f08 !important;
            color: #fbbf24 !important;
            border-bottom: 2px solid #f59e0b !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead th.col-price-general {
            background-color: #fef3c7 !important;
            color: #92400e !important;
            border-bottom: 2px solid #d97706 !important;
        }

        #lfPriceListTable thead th.col-price-division {
            background-color: #1e172e !important;
            color: #c4b5fd !important;
            border-bottom: 2px solid #8b5cf6 !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead th.col-price-division {
            background-color: #ede9fe !important;
            color: #5b21b6 !important;
            border-bottom: 2px solid #7c3aed !important;
        }

        #lfPriceListTable thead th.col-price-plain {
            background-color: #0f2231 !important;
            color: #7dd3fc !important;
            border-bottom: 2px solid #0ea5e9 !important;
        }

        :root[data-theme="light"] #lfPriceListTable thead th.col-price-plain {
            background-color: #e0f2fe !important;
            color: #0369a1 !important;
            border-bottom: 2px solid #0284c7 !important;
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

        /* Tabel Paket Display Large Format (#lf_displayPriceListTable) */
        #lf_displayPriceListTable {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            width: max-content;
            min-width: 100%;
        }

        #lf_displayPriceListTable thead th {
            box-sizing: border-box !important;
            white-space: nowrap !important;
            border-right: 1px solid var(--border) !important;
            border-bottom: 1px solid var(--border) !important;
            font-size: 11.5px;
            position: sticky !important;
            top: 0 !important;
            height: 44px !important;
            line-height: 44px !important;
            padding: 0 16px !important;
            background-color: #172033 !important;
            color: #f1f5f9 !important;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 12 !important;
        }

        :root[data-theme="light"] #lf_displayPriceListTable thead th {
            background-color: #e2e8f0 !important;
            color: #1e293b !important;
        }

        #lf_displayPriceListTable thead th.col-display-group-gen {
            background-color: #2b1f08 !important;
            color: #fbbf24 !important;
            border-bottom: 2px solid #f59e0b !important;
        }

        :root[data-theme="light"] #lf_displayPriceListTable thead th.col-display-group-gen {
            background-color: #fef3c7 !important;
            color: #92400e !important;
            border-bottom: 2px solid #d97706 !important;
        }

        #lf_displayPriceListTable thead th.col-display-group-div {
            background-color: #1e172e !important;
            color: #c4b5fd !important;
            border-bottom: 2px solid #8b5cf6 !important;
        }

        :root[data-theme="light"] #lf_displayPriceListTable thead th.col-display-group-div {
            background-color: #ede9fe !important;
            color: #5b21b6 !important;
            border-bottom: 2px solid #7c3aed !important;
        }

        #lf_displayPriceListTable tbody td.col-display-col-gen {
            color: #fbbf24 !important;
            font-weight: 700;
        }

        :root[data-theme="light"] #lf_displayPriceListTable tbody td.col-display-col-gen {
            color: #b45309 !important;
        }

        #lf_displayPriceListTable tbody td.col-display-col-div {
            color: #c4b5fd !important;
            font-weight: 700;
        }

        :root[data-theme="light"] #lf_displayPriceListTable tbody td.col-display-col-div {
            color: #6d28d9 !important;
        }

        #lf_displayPriceListTable .details-digital-col-no {
            left: 0 !important;
            width: 48px;
            min-width: 48px;
            text-align: center;
        }

        #lf_displayPriceListTable .details-digital-col-material {
            left: 48px !important;
            min-width: 320px;
            text-align: left;
            box-shadow: 3px 0 6px -2px rgba(0, 0, 0, 0.25);
        }

        #lf_displayPriceListTable thead th.details-digital-sticky {
            z-index: 20 !important;
        }

        #lf_displayPriceListTable tbody td.details-digital-sticky {
            position: sticky !important;
            z-index: 5 !important;
            background-color: #141b2d !important;
        }

        :root[data-theme="light"] #lf_displayPriceListTable tbody td.details-digital-sticky {
            background-color: #ffffff !important;
        }

        #lf_displayPriceListTable tbody tr:hover td,
        #lf_displayPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #1c2538 !important;
        }

        :root[data-theme="light"] #lf_displayPriceListTable tbody tr:hover td,
        :root[data-theme="light"] #lf_displayPriceListTable tbody tr:hover td.details-digital-sticky {
            background-color: #f1f5f9 !important;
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

        @media (max-width: 640px) {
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

            .lf-size-item-row .form-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            #lf_priceListInfo {
                text-align: center;
                width: 100%;
            }

            #lf_priceListPagination {
                justify-content: center;
                width: 100%;
                flex-wrap: wrap;
            }

            #lfPriceListTable .details-digital-col-material,
            #lf_displayPriceListTable .details-digital-col-material {
                width: 180px;
                min-width: 170px;
                max-width: 190px;
                white-space: normal;
            }
        }

        /* =========================================================
           FIX Z-INDEX & PRESISI LEBAR KOLOM STICKY (NO & ITEM MATERIAL)
        ========================================================== */
        #lfPriceListTable thead tr:nth-child(1) th {
            z-index: 10 !important;
        }

        #lfPriceListTable thead tr:nth-child(2) th {
            z-index: 10 !important;
        }

        #lfPriceListTable thead th[rowspan="2"] {
            z-index: 11 !important;
        }

        /* Kunci lebar tepat 48px pada kolom NO (th & td) */
        #lfPriceListTable .details-digital-col-no,
        #lf_displayPriceListTable .details-digital-col-no {
            left: 0 !important;
            width: 48px !important;
            min-width: 48px !important;
            max-width: 48px !important;
            padding-left: 8px !important;
            padding-right: 8px !important;
            text-align: center;
        }

        /* Kunci posisi tepat di 48px & lebar seragam pada kolom ITEM MATERIAL (th & td) */
        #lfPriceListTable .details-digital-col-material {
            left: 48px !important;
            width: 280px !important;
            min-width: 280px !important;
            max-width: 280px !important;
            text-align: left;
            box-shadow: 4px 0 8px -2px rgba(0, 0, 0, 0.32);
            overflow: hidden;
        }

        #lf_displayPriceListTable .details-digital-col-material {
            left: 48px !important;
            width: 320px !important;
            min-width: 320px !important;
            max-width: 320px !important;
            text-align: left;
            box-shadow: 4px 0 8px -2px rgba(0, 0, 0, 0.32);
        }

        /* Pastikan Header Sticky (NO & ITEM MATERIAL) selalu berada di lapisan paling atas */
        #lfPriceListTable thead th.details-digital-sticky,
        #lf_displayPriceListTable thead th.details-digital-sticky {
            position: sticky !important;
            z-index: 35 !important;
        }

        /* Pastikan Body Sticky (NO & ITEM MATERIAL) selalu di atas kolom isi tabel lainnya */
        #lfPriceListTable tbody td.details-digital-sticky,
        #lf_displayPriceListTable tbody td.details-digital-sticky {
            position: sticky !important;
            z-index: 15 !important;
            background-color: #141b2d !important;
        }

        :root[data-theme="light"] #lfPriceListTable tbody td.details-digital-sticky,
        :root[data-theme="light"] #lf_displayPriceListTable tbody td.details-digital-sticky {
            background-color: #ffffff !important;
        }

        /* Non-sticky cells tetap di layer bawah agar meluncur mulus di bawah kolom sticky */
        #lfPriceListTable tbody td:not(.details-digital-sticky),
        #lf_displayPriceListTable tbody td:not(.details-digital-sticky) {
            position: relative;
            z-index: 1;
        }

        /* Pastikan Header Sticky (NO & ITEM MATERIAL) mengalahkan spesifisitas tr:nth-child & rowspan */
        #lfPriceListTable thead tr th.details-digital-sticky,
        #lfPriceListTable thead tr:nth-child(1) th.details-digital-sticky[rowspan="2"],
        #lf_displayPriceListTable thead tr th.details-digital-sticky,
        #a3plusPriceListTable thead tr th.details-digital-sticky,
        #a3plusPriceListTable thead tr:nth-child(1) th.details-digital-sticky[rowspan="3"],
        #displayPriceListTable thead tr th.details-digital-sticky {
            position: sticky !important;
            z-index: 40 !important;
        }

        .matrix-card {
            padding: 0 !important;
        }

        /* =========================================================
           BROSUR & FLAYER (OFFSET & DIGITAL) MODULE STYLING
        ========================================================== */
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
            background: var(--primary-soft, rgba(37, 99, 235, 0.08)) !important;
            box-shadow: 0 0 0 1px var(--primary);
        }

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
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary);
        }

        .badge-spec-success {
            background: rgba(16, 185, 129, 0.12);
            color: #10b981;
        }

        .badge-spec-warning {
            background: rgba(245, 158, 11, 0.12);
            color: #d97706;
        }

        .badge-spec-purple {
            background: rgba(139, 92, 246, 0.12);
            color: #8b5cf6;
        }

        .radio-cards-wrap {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .radio-card {
            flex: 1;
            min-width: 160px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 11px 12px;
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
            background: var(--primary-soft, rgba(37, 99, 235, 0.08)) !important;
        }

        .radio-card-title {
            font-weight: 600;
            font-size: 13px;
            color: var(--t-base);
        }

        .radio-card-sub {
            color: var(--t-muted);
            font-size: 11px;
        }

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

        .btn-select-qty,
        .btn-select-pkg {
            padding: 5px 11px;
            font-size: 11.5px;
            border: 1px solid var(--primary);
            border-radius: 6px;
            background: var(--primary-soft, rgba(37, 99, 235, 0.1));
            color: var(--primary);
            cursor: pointer;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .btn-select-qty:hover,
        .btn-select-pkg:hover {
            background: var(--primary);
            color: #fff;
        }

        /* Matrix Table Brosur */
        .offset-matrix-table-wrap {
            padding: 16px 20px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .offset-matrix-table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
            font-size: 13px;
        }

        .offset-matrix-table thead tr {
            background: var(--bg-muted);
            border-bottom: 2px solid var(--border);
            text-align: left;
        }

        .offset-matrix-table th {
            padding: 12px 14px;
            font-weight: 700;
            color: var(--t-base);
            white-space: nowrap;
        }

        .offset-matrix-table th.col-highlight {
            color: var(--primary);
            background: rgba(37, 99, 235, 0.08);
        }

        .offset-matrix-table td {
            padding: 10px 14px;
            color: var(--t-base);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .offset-matrix-table td.col-highlight {
            font-weight: 700;
            color: var(--primary);
            background: rgba(37, 99, 235, 0.05);
        }

        .offset-matrix-table tr.is-selected {
            background: rgba(37, 99, 235, 0.1) !important;
        }

        .badge-selected {
            font-size: 10px;
            background: var(--primary);
            color: #fff;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 6px;
        }

        /* Modal Preview Layout SVG Brosur */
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
            .offset-layout-diagrams {
                grid-template-columns: 1fr;
            }

            .offset-layout-modal__body {
                padding: 14px;
            }
        }

        /* =========================================================
           KALENDER (DINDING & MEJA) MODULE & MATRIX STYLING
        ========================================================== */
        .cal-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }

        .cal-card-option {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 16px;
            border-radius: 12px;
            border: 2px solid var(--border);
            background: var(--bg-card);
            color: var(--t-base);
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            user-select: none;
        }

        .cal-card-option:hover {
            border-color: var(--primary);
            background: var(--bg-hover);
            transform: translateY(-1px);
        }

        .cal-card-option.active {
            border-color: var(--primary);
            background: var(--primary-soft, rgba(37, 99, 235, 0.08));
            box-shadow: 0 4px 14px var(--primary-ring, rgba(37, 99, 235, 0.2));
        }

        .cal-card-icon-wrap {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--bg-muted);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--t-muted);
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .cal-card-option.active .cal-card-icon-wrap {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
        }

        .cal-card-text {
            flex: 1;
            min-width: 0;
            padding-right: 22px;
        }

        .cal-card-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--t-base);
            line-height: 1.3;
            margin-bottom: 2px;
        }

        .cal-card-option.active .cal-card-title {
            color: var(--primary);
        }

        .cal-card-desc {
            font-size: 11.5px;
            color: var(--t-muted);
            line-height: 1.35;
        }

        .cal-card-indicator {
            position: absolute;
            top: 13px;
            right: 13px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid var(--border);
            background: var(--bg-card);
            display: flex;
            align-items: center;
            justify-content: center;
            color: transparent;
            transition: all 0.2s ease;
        }

        .cal-card-option.active .cal-card-indicator {
            border-color: var(--primary);
            background: var(--primary);
            color: #ffffff;
        }

        .cal-qty-quick-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .cal-btn-qty {
            padding: 6px 13px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg-muted);
            color: var(--t-base);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .cal-btn-qty:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--bg-hover);
        }

        .cal-btn-qty.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
        }

        .badge-route-digital {
            background: rgba(13, 148, 136, 0.12);
            color: #0d9488;
            border: 1px solid rgba(13, 148, 136, 0.3);
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-route-offset {
            background: var(--primary-soft, rgba(37, 99, 235, 0.1));
            color: var(--primary);
            border: 1px solid var(--primary-ring, rgba(37, 99, 235, 0.25));
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-copy-matrix {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #25D366;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn-copy-matrix:hover {
            background: #1ebd5a;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(37, 211, 102, 0.3);
        }

        /* =========================================================
           MERCHANDISE, IDENTITAS & FORM ADMINISTRASI STYLING
        ========================================================== */
        .merch-subtabs-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
            padding-bottom: 16px;
            border-bottom: 1px dashed var(--border);
        }

        .merch-subtab-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: var(--bg-muted);
            color: var(--t-muted);
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .merch-subtab-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-soft, rgba(59, 130, 246, 0.08));
        }

        .merch-subtab-btn.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 3px 10px var(--primary-ring, rgba(59, 130, 246, 0.25));
        }

        .merch-subtab-btn .tab-badge {
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 10px;
            background: var(--bg-card);
            color: var(--t-muted);
            font-weight: 700;
        }

        .merch-subtab-btn.active .tab-badge {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        .choice-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .choice-card {
            position: relative;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            padding: 14px 40px 14px 16px;
            cursor: pointer;
            background: var(--bg-card);
            transition: all 0.2s ease;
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
        }

        .choice-card.active .choice-title {
            color: var(--primary);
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
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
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
        }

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
            padding: 13px 44px 13px 16px;
            background: var(--bg-card);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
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
        }

        .choice-check-card input[type="checkbox"]:checked + .choice-check-card-body {
            border-color: var(--primary);
            background: var(--primary-soft, rgba(37, 99, 235, 0.08));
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
            width: 74px !important;
            height: 38px !important;
            text-align: center;
            border-radius: 0 !important;
            border-left: none !important;
            border-right: none !important;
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

        /* Tabel Pricelist Merchandise */
        .merch-matrix-table-wrap {
            width: 100%;
            overflow-x: auto;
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
            color: var(--t-muted);
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 12px 14px !important;
            border-bottom: 2px solid var(--border) !important;
            white-space: nowrap !important;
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

        #merchMatrixTableBody tr.row-active {
            background: rgba(37, 99, 235, 0.1) !important;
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
        }

        .btn-page-nav:hover:not(:disabled) {
            border-color: var(--primary);
            color: var(--primary);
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

        /* =========================================================
           RINGKASAN ESTIMASI MULTI-PRODUK & KERANJANG PERSISTEN
        ========================================================== */
        .mp-active-item-box {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.08) 0%, rgba(37, 99, 235, 0.02) 100%);
            border: 1.5px solid rgba(37, 99, 235, 0.28);
            border-radius: 12px;
            padding: 15px 16px;
        }

        .mp-active-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .mp-active-cat-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            background: rgba(37, 99, 235, 0.14);
            color: var(--primary);
        }

        .mp-active-item-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--t-base);
            margin: 4px 0 3px;
            line-height: 1.35;
        }

        .mp-active-item-spec {
            font-size: 11.5px;
            color: var(--t-muted);
            margin: 0 0 10px;
            line-height: 1.4;
        }

        .mp-active-price-val {
            font-size: 24px;
            font-weight: 800;
            color: var(--t-base);
            line-height: 1.2;
        }

        .mp-active-price-sub {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 14px;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px dashed var(--border);
            font-size: 11.5px;
            color: var(--t-muted);
        }

        .mp-active-price-sub strong {
            color: var(--t-base);
        }

        .btn-add-mp-queue {
            width: 100%;
            margin-top: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            background: rgba(37, 99, 235, 0.12);
            color: var(--primary);
            border: 1.5px dashed rgba(37, 99, 235, 0.45);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-add-mp-queue:hover {
            background: var(--primary);
            color: #ffffff;
            border-style: solid;
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .mp-queue-panel {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
        }

        .mp-queue-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed var(--border);
        }

        .mp-queue-title {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--t-base);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .mp-queue-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            background: rgba(37, 99, 235, 0.14);
            color: var(--primary);
        }

        .btn-clear-mp-queue {
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            background: transparent;
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.35);
            cursor: pointer;
        }

        .btn-clear-mp-queue:hover {
            background: rgba(239, 68, 68, 0.12);
        }

        .mp-queue-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 250px;
            overflow-y: auto;
            margin-bottom: 12px;
        }

        .mp-queue-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 9px;
            background: var(--bg-card);
            border: 1px solid var(--border);
        }

        .mp-queue-item-main {
            flex: 1;
            min-width: 0;
        }

        .mp-queue-item-top {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 3px;
        }

        .mp-queue-item-idx {
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            background: rgba(37, 99, 235, 0.14);
            color: var(--primary);
        }

        .mp-queue-item-cat {
            padding: 1px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            background: var(--bg-muted);
            color: var(--t-muted);
            border: 1px solid var(--border);
        }

        .mp-queue-item-name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--t-base);
        }

        .mp-queue-item-spec {
            font-size: 11px;
            color: var(--t-muted);
            line-height: 1.4;
        }

        .mp-queue-item-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
            flex-shrink: 0;
        }

        .mp-queue-item-price {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--primary);
            white-space: nowrap;
        }

        .btn-remove-mp-item {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--bg-muted);
            color: var(--t-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11.5px;
            cursor: pointer;
        }

        .btn-remove-mp-item:hover {
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.45);
            background: rgba(239, 68, 68, 0.12);
        }

        /* Global Discount & PPN Switch */
        .global-pricing-controls {
            display: flex;
            flex-direction: column;
            gap: 9px;
            padding: 12px;
            border-radius: 10px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            margin-bottom: 10px;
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
            gap: 4px;
            padding: 6px;
            border-radius: 7px;
            border: 1px solid var(--border);
            background: var(--bg-muted);
            color: var(--t-muted);
            font-size: 11px;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .global-discount-pill input[type="radio"]:checked + .global-discount-pill-body {
            background: rgba(37, 99, 235, 0.14);
            border-color: var(--primary);
            color: var(--primary);
            font-weight: 700;
        }

        .global-discount-value-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .global-discount-value-row[hidden] {
            display: none !important;
        }

        .global-discount-input-group {
            display: flex;
            align-items: center;
            border: 1px solid var(--border);
            border-radius: 7px;
            overflow: hidden;
            background: var(--bg-muted);
            max-width: 165px;
        }

        .global-discount-input-group .input {
            border: none !important;
            background: transparent !important;
            height: 32px;
            padding: 4px 8px;
            font-size: 12.5px;
            font-weight: 700;
            text-align: right;
        }

        .global-discount-unit {
            padding: 0 9px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--primary);
        }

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
        }

        .ppn-toggle-slider {
            position: absolute;
            inset: 0;
            background-color: #334155;
            border: 1px solid rgba(255, 255, 255, 0.22);
            transition: all 0.25s ease;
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
            transition: all 0.25s ease;
            border-radius: 50%;
        }

        .ppn-toggle-switch input:checked + .ppn-toggle-slider {
            background-color: #2563eb;
            border-color: #3b82f6;
        }

        .ppn-toggle-switch input:checked + .ppn-toggle-slider:before {
            transform: translateX(18px);
        }

        .mp-totals-breakdown {
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .mp-total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--t-muted);
        }

        .mp-total-row strong {
            color: var(--t-base);
        }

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
        }

        .btn-action-wa:hover {
            border-color: #22c55e;
            color: #22c55e;
            background: var(--bg-hover);
        }

        /* Printable & Technical Modals */
        .printable-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid var(--border);
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .printable-company-name {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--primary);
        }

        .printable-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 16px;
        }

        .printable-info-box {
            background: var(--bg-muted);
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid var(--border);
            font-size: 12.5px;
            line-height: 1.6;
        }

        .modal-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .printable-table {
            width: 100%;
            min-width: 520px;
            border-collapse: collapse;
            font-size: 12.5px;
            margin-bottom: 14px;
        }

        .printable-table th {
            background: var(--bg-muted);
            padding: 9px 10px;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            font-weight: 700;
        }

        .printable-table td {
            padding: 9px 10px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }

        .tech-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 14px;
        }

        .tech-kpi-card {
            background: var(--bg-muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 11px 13px;
        }

        .tech-kpi-label {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--t-muted);
            margin-bottom: 3px;
        }

        .tech-kpi-val {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--t-base);
        }

        .confirm-items-scroll {
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: 140px;
            overflow-y: auto;
            margin-top: 6px;
        }

        .confirm-item-chip {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 6px 8px;
            border-radius: 7px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            font-size: 11.5px;
        }

        .spin {
            display: inline-block;
            animation: mpSpin 1s linear infinite;
        }

        @keyframes mpSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @media print {
            .shell, .hero, nav, header, footer, aside, #modalMpTechnical, #modalCetakiaConfirm, #modalCetakiaSuccess {
                display: none !important;
            }
            #modalMpQuotation.modal-overlay {
                display: block !important;
                position: static !important;
                background: transparent !important;
                padding: 0 !important;
                opacity: 1 !important;
                visibility: visible !important;
            }
            #modalMpQuotation .modal-head-custom,
            #modalMpQuotation .modal-foot-custom {
                display: none !important;
            }
            #printableMpArea, #printableMpArea * {
                color: #000 !important;
                background: #fff !important;
            }
        }
    </style>

    <div class="shell">

        <div data-shell-sidebar></div>

        <div class="main">

            <div data-shell-topbar></div>

            <main class="content">

                {{-- HERO --}}
                <section class="hero mp-hero">
                    <div class="hero-text mp-hero-text">
                        <span class="eyebrow mp-eyebrow">
                            ESTIMASI MULTI-PRODUK &amp; PAKET BUNDLING
                        </span>
                        <h1 class="hero-title mp-hero-title">
                            Buat Estimasi Multi-Produk
                        </h1>
                        <p class="hero-sub mp-hero-sub">
                            Kalkulasi terpadu untuk pesanan gabungan lintas kategori (<strong>Digital Print A3+</strong>,
                            <strong>Large Format</strong>, <strong>Offset</strong>, <strong>Kalender</strong>, dan
                            <strong>Merchandise</strong>) dalam satu penawaran.
                        </p>
                    </div>
                    <div class="mp-hero-actions">
                        <a href="{{ route('admin_home') }}" class="btn-back-header">
                            <i class="bi bi-arrow-left"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </section>

                {{-- =========================================================
                    TAB MENU KATEGORI PRODUK (MENU PALING LUAR)
                ========================================================== --}}
                <div class="mp-tab-container" role="tablist" aria-label="Kategori Produk Estimasi">
                    <div class="mp-tabs-nav">
                        <button type="button" class="mp-tab-btn active" data-tab="a3plus" role="tab"
                            aria-selected="true" aria-controls="panelA3Plus">
                            <span class="tab-label">Digital Print A3+</span>
                        </button>
                        <button type="button" class="mp-tab-btn" data-tab="large-format" role="tab"
                            aria-selected="false" aria-controls="panelLargeFormat">
                            <span class="tab-label">Large Format</span>
                        </button>
                        <button type="button" class="mp-tab-btn" data-tab="offset" role="tab" aria-selected="false"
                            aria-controls="panelOffset">
                            <span class="tab-label">Brosur &amp; Flayer</span>
                        </button>
                        <button type="button" class="mp-tab-btn" data-tab="calendar" role="tab" aria-selected="false"
                            aria-controls="panelCalendar">
                            <span class="tab-label">Kalender</span>
                        </button>
                        <button type="button" class="mp-tab-btn" data-tab="merchandise" role="tab"
                            aria-selected="false" aria-controls="panelMerchandise">
                            <span class="tab-label">Merchandise, Identitas &amp; Form Administrasi</span>
                        </button>
                    </div>
                </div>

                {{-- =========================================================
                    GRID ESTIMATOR: FORM KIRI & RINGKASAN KANAN (TETAP)
                ========================================================== --}}
                <div class="mp-estimator-grid">

                    {{-- =========================================================
                        KOLOM KIRI: GLOBAL INFO + KONTEN DINAMIS PER TAB
                    ========================================================== --}}
                    <div class="mp-form-col">

                        {{-- 1. INFORMASI PELANGGAN & LOKASI (GLOBAL - SELALU TAMPIL) --}}
                        <section class="card mp-module-card">
                            <div class="mp-module-head">
                                <div class="mp-module-head-left">
                                    <div class="mp-step-badge">1</div>
                                    <div>
                                        <h3 class="mp-module-title">Informasi Pelanggan &amp; Lokasi</h3>
                                        <p class="mp-module-subtitle">
                                            Data global untuk seluruh kategori produk dalam satu penawaran.
                                        </p>
                                    </div>
                                </div>
                                <span class="mp-scope-pill">Global</span>
                            </div>
                            <div class="mp-module-body">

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
                                                    {{ old('location_id') ? (old('location_id') == $location->id ? 'selected' : '') : ($loop->first ? 'selected' : '') }}>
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
                                            <option value="division">Harga Divisi (Internal)</option>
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
                                                <option value="{{ $sales['id'] }}" {{ $loop->first ? 'selected' : '' }}>
                                                    {{ $sales['name'] }}
                                                    ({{ $sales['role_name'] ?? ($sales['role'] ?? 'Sales') }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="field-help">Digunakan untuk penerbitan kode penawaran resmi Cetakia.</small>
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
                                        <select id="customer_id" name="customer_id" class="select" style="width: 100%;">
                                            <option value="">-- Pilih Pelanggan (Cetakia) --</option>
                                        </select>
                                        <input type="hidden" id="customer_name" name="customer_name" value="">
                                    </div>

                                    {{-- No. WhatsApp / Telepon --}}
                                    <div class="field" style="margin-bottom: 16px;">
                                        <label class="field-label" for="customer_phone">
                                            No. WhatsApp / Telepon (Opsional)
                                        </label>
                                        <input type="text" id="customer_phone" name="customer_phone" class="input"
                                            placeholder="Contoh: 08123456789">
                                    </div>
                                </div>

                                {{-- Panel Alamat Penagihan & Pengiriman (Quotation Cetakia - WAJIB) --}}
                                <div class="address-sync-panel">
                                    <div class="address-sync-header" style="display: flex; gap: 10px; flex-direction: column; margin-bottom: 10px !important;">
                                        <div class="address-sync-title">
                                            <i class="bi bi-geo-alt-fill" style="color: var(--primary);"></i>
                                            <span>Alamat Penagihan &amp; Pengiriman (Quotation Cetakia)</span>
                                            <span class="badge-req-cetakia">Wajib Cetakia</span>
                                        </div>
                                        <button type="button" id="btn_copy_bill_to_mp" class="btn-copy-address" style="width: 170px; display: flex; justify-content: center; gap: 10px; align-items: center;"
                                            title="Salin Alamat Penagihan ke Alamat Pengiriman">
                                            <i class="bi bi-copy"></i> Sama dgn Bill To
                                        </button>
                                    </div>

                                    <div class="form-grid" style="margin-bottom: 10px;">
                                        {{-- Alamat Penagihan (Bill To) --}}
                                        <div class="field" style="margin-bottom: 0;">
                                            <label class="field-label" for="bill_to"
                                                style="font-size: 12px; margin-bottom: 4px; color: var(--t-muted);">
                                                Alamat Penagihan (Bill To) <span class="req" style="color: #ef4444;">*</span>
                                            </label>
                                            <textarea id="bill_to" name="bill_to" class="input address-textarea" rows="2"
                                                style="height: auto; min-height: 58px; resize: vertical;" placeholder="Alamat penagihan pelanggan..."></textarea>
                                        </div>

                                        {{-- Alamat Pengiriman (Ship To) --}}
                                        <div class="field" style="margin-bottom: 0;">
                                            <label class="field-label" for="ship_to"
                                                style="font-size: 12px; margin-bottom: 4px; color: var(--t-muted);">
                                                Alamat Pengiriman (Ship To) <span class="req" style="color: #ef4444;">*</span>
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
                                        <input type="date" id="quotation_date" name="quotation_date" class="input"
                                            value="{{ date('Y-m-d') }}">
                                    </div>

                                    {{-- Masa Berlaku Penawaran --}}
                                    <div class="field" style="margin-bottom: 16px;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                            <label class="field-label" for="quotation_expired" style="margin-bottom: 0;">
                                                Masa Berlaku Penawaran (Expired)
                                            </label>
                                            <div style="display: flex; gap: 5px;">
                                                <button type="button" class="quote-preset-btn btn-expire-preset-mp" data-days="3"
                                                    title="Berlaku 3 Hari">+3 Hr</button>
                                                <button type="button" class="quote-preset-btn btn-expire-preset-mp" data-days="7"
                                                    title="Berlaku 7 Hari">+7 Hr</button>
                                                <button type="button" class="quote-preset-btn btn-expire-preset-mp" data-days="14"
                                                    title="Berlaku 14 Hari">+14 Hr</button>
                                                <button type="button" class="quote-preset-btn btn-expire-preset-mp active" data-days="30"
                                                    title="Berlaku 30 Hari">+30 Hr</button>
                                            </div>
                                        </div>
                                        <input type="date" id="quotation_expired" name="quotation_expired" class="input"
                                            value="{{ date('Y-m-d', strtotime('+30 days')) }}">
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

                        {{-- 2. PANEL DINAMIS SESUAI TAB KATEGORI YANG DIPILIH --}}
                        <div class="mp-tab-panels">

                            {{-- =========================================================
                                TAB 1: DIGITAL PRINT A3+ (IMPLEMENTASI PENUH)
                            ========================================================== --}}
                            <div id="panelA3Plus" class="mp-tab-panel active" role="tabpanel">
                                <form action="{{ route('admin_store_a3plus') }}" method="POST" id="a3PlusEstimationForm">
                                    @csrf

                                    {{-- STEP 2: PILIHAN KERTAS & SPESIFIKASI CETAK --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">2</div>
                                                <div>
                                                    <h3 class="mp-module-title">Pilihan Kertas &amp; Spesifikasi Cetak</h3>
                                                    <p class="mp-module-subtitle">
                                                        Kategori material, jenis kertas / stiker, mode warna, dan ukuran produk.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Digital Print A3+</span>
                                        </div>

                                        <div class="mp-module-body">
                                            <div class="form-grid">
                                                {{-- Kategori --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="a3_category_id">
                                                        Kategori
                                                        <span class="req">*</span>
                                                    </label>
                                                    <select id="a3_category_id" name="category_id" class="select select2" required>
                                                        <option value="">Pilih Kategori</option>
                                                        @foreach ($categories ?? [] as $category)
                                                            <option value="{{ $category->id }}"
                                                                data-name="{{ strtolower(trim($category->name)) }}"
                                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                                {{ $category->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="field-help" id="a3_categoryHelp">
                                                        Pilih kategori untuk memfilter material atau produk.
                                                    </small>
                                                </div>

                                                {{-- Warna Cetak --}}
                                                <div class="field" id="a3_printColorField" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="a3_print_color">
                                                        Warna Cetak
                                                        <span class="req">*</span>
                                                    </label>
                                                    <select id="a3_print_color" name="print_color" class="select select2" required>
                                                        <option value="fc" selected>Full Color (FC)</option>
                                                        <option value="bw">Hitam Putih (B/W)</option>
                                                    </select>
                                                    <small class="field-help">Pilih mode warna cetak.</small>
                                                </div>
                                            </div>

                                            <div class="form-grid">
                                                {{-- Material A3+ / Komponen Display --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="a3_material_id">
                                                        <span id="a3_materialLabelText">Material Kertas / Stiker</span>
                                                        <span class="req">*</span>
                                                    </label>
                                                    <select name="material_id" id="a3_material_id" class="select select2" required>
                                                        <option value="">Pilih Lokasi &amp; Kategori terlebih dahulu</option>
                                                    </select>
                                                    <small class="field-help" id="a3_materialHelp">
                                                        Material akan ditampilkan otomatis berdasarkan Lokasi, Kategori, dan Warna Cetak.
                                                    </small>

                                                    {{-- Info Ringkas HPP Material dari Master --}}
                                                    <div id="a3_materialMasterInfo"
                                                        style="display: none; font-size: 11.5px; color: #3b82f6; margin-top: 6px; padding: 6px 10px; background: rgba(59, 130, 246, 0.14); border-radius: 6px;">
                                                        <span>Paper Cost: <strong id="a3_infoPaperCost">Rp 0</strong></span> &middot;
                                                        <span>Biaya 1 Sisi: <strong id="a3_infoSingleCost">Rp 0</strong></span> &middot;
                                                        <span>Biaya 2 Sisi: <strong id="a3_infoDoubleCost">Rp 0</strong></span>
                                                    </div>
                                                </div>

                                                {{-- Sisi Cetak --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="a3_print_side">
                                                        Sisi Cetak
                                                        <span class="req">*</span>
                                                    </label>
                                                    <select id="a3_print_side" name="print_side" class="select select2" required>
                                                        <option value="1" selected>1 Sisi</option>
                                                        <option value="2">2 Sisi (Bolak-Balik)</option>
                                                    </select>
                                                    <small class="field-help">Pilih cetak 1 sisi atau 2 sisi bolak-balik.</small>
                                                </div>
                                            </div>

                                            {{-- Mode Produksi (Layout vs Direct Sheet - Khusus Non-Display) --}}
                                            <div class="form-grid" id="a3_productionModeWrapper">
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="a3_production_mode">
                                                        Mode Produksi
                                                        <span class="req">*</span>
                                                    </label>
                                                    <select id="a3_production_mode" name="production_mode" class="select select2" required>
                                                        <option value="layout" selected>Hitung Layout (Hitung Muat per Lembar A3+)</option>
                                                        <option value="direct">Cetak Langsung per Lembar (Direct Sheet)</option>
                                                    </select>
                                                    <small class="field-help" id="a3_productionModeHelp">
                                                        Mode layout otomatis menghitung berapa objek produk jadi yang muat di lembar A3+.
                                                    </small>
                                                </div>
                                            </div>

                                            {{-- CONTAINER MODE DISPLAY (KHUSUS DISPLAY) --}}
                                            <div id="a3_displayFieldsContainer" style="display: none;">
                                                <div class="form-grid">
                                                    <div class="field" style="margin-bottom: 20px;">
                                                        <label class="field-label" for="a3_display_qty">
                                                            Jumlah Paket (Box)
                                                            <span class="req">*</span>
                                                        </label>
                                                        <div class="input-suffix">
                                                            <input id="a3_display_qty" class="input" type="number" min="1"
                                                                step="1" placeholder="Contoh: 1" value="1">
                                                        </div>
                                                        <small class="field-help" id="a3_displayQtyHelp">
                                                            1 Paket = 100 pcs (Kebutuhan Cetak: 4 Lembar A3+).
                                                        </small>
                                                    </div>
                                                    <div class="field" style="margin-bottom: 20px;">
                                                        <label class="field-label">Informasi Produk Display</label>
                                                        <div
                                                            style="padding: 10px 14px; border-radius: 8px; background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.2); font-size: 13px; color: var(--primary);">
                                                            <i class="bi bi-box-seam me-1"></i>
                                                            <span id="a3_displayPackageSummary">
                                                                Paket display siap cetak lengkap dengan Box KN dan Finishing Die Cut.
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- CONTAINER MODE HITUNG LAYOUT (DEFAULT) --}}
                                            <div id="a3_layoutFieldsContainer">
                                                <div id="a3_layoutSizeRows">
                                                    <div class="a3-size-row" data-size-row data-primary-size-row>
                                                        <div class="field" style="margin-bottom: 12px;">
                                                            <label class="field-label" for="a3_length">Panjang Jadi (cm) <span class="req">*</span></label>
                                                            <div class="input-suffix">
                                                                <input id="a3_length" name="length" class="input"
                                                                    type="number" min="0.1" step="0.1"
                                                                    inputmode="decimal" placeholder="Contoh: 9"
                                                                    value="{{ old('length') }}" data-size-length>
                                                            </div>
                                                        </div>
                                                        <div class="field" style="margin-bottom: 12px;">
                                                            <label class="field-label" for="a3_width">Lebar Jadi (cm) <span class="req">*</span></label>
                                                            <div class="input-suffix">
                                                                <input id="a3_width" name="width" class="input"
                                                                    type="number" min="0.1" step="0.1"
                                                                    inputmode="decimal" placeholder="Contoh: 5.5"
                                                                    value="{{ old('width') }}" data-size-width>
                                                            </div>
                                                        </div>
                                                        <div class="field" style="margin-bottom: 12px;">
                                                            <label class="field-label" for="a3_qty">Jumlah Produk Jadi (pcs) <span class="req">*</span></label>
                                                            <div class="input-suffix">
                                                                <input id="a3_qty" name="qty" class="input"
                                                                    type="number" min="1" step="1"
                                                                    inputmode="numeric" placeholder="Contoh: 500"
                                                                    value="{{ old('qty') }}" data-size-qty>
                                                            </div>
                                                        </div>
                                                        <div></div>
                                                    </div>
                                                </div>

                                                <button type="button" id="a3_btnAddSizeRow" class="btn"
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
                                                                <span id="a3LayoutPreviewTriggerLabel">Lengkapi ukuran untuk melihat preview</span>
                                                                <i class="bi bi-arrows-angle-expand" aria-hidden="true"></i>
                                                            </span>
                                                        </button>
                                                        <small class="field-help" id="a3LayoutPreviewHint">
                                                            Preview contoh susunan pada lembar pertama akan tampil setelah kalkulasi selesai.
                                                        </small>
                                                    </div>
                                                    <div class="field" style="margin-bottom: 20px;">
                                                        <label class="field-label">Hasil Imposisi Lembar</label>
                                                        <div class="estimation-info"
                                                            style="border: 1px solid var(--border); border-radius: 8px; padding: 10px 14px; background: var(--bg-muted);">
                                                            <div
                                                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                                                <span style="font-size: 12px; color: var(--t-muted);">Muat per Lembar:</span>
                                                                <strong id="a3_layoutUpCount" style="font-size: 14px;">—</strong>
                                                            </div>
                                                            <div
                                                                style="display: flex; justify-content: space-between; align-items: center;">
                                                                <span style="font-size: 12px; color: var(--t-muted);">Kebutuhan Lembar A3+:</span>
                                                                <strong id="a3_layoutTotalSheets"
                                                                    style="font-size: 14px; color: var(--primary);">—</strong>
                                                            </div>
                                                        </div>
                                                        <small class="field-help" id="a3_impositionNotes">
                                                            Dihitung otomatis berdasarkan ukuran lembar A3+ (31.5 × 47.5 cm area cetak).
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- CONTAINER MODE CETAK LANGSUNG (DIRECT SHEET) --}}
                                            <div id="a3_directSheetFieldsContainer" style="display: none;">
                                                <div class="form-grid">
                                                    {{-- Ukuran Lembar --}}
                                                    <div class="field" style="margin-bottom: 20px;">
                                                        <label class="field-label" for="a3_sheet_size_id">
                                                            Ukuran Lembar A3+
                                                            <span class="req">*</span>
                                                        </label>
                                                        <select id="a3_sheet_size_id" name="sheet_size_id" class="select select2">
                                                            <option value="standard" selected>A3+ Standar (32.5 × 48.5 cm)</option>
                                                            <option value="custom">Ukuran Khusus</option>
                                                        </select>
                                                    </div>

                                                    {{-- Jumlah Lembar Cetak --}}
                                                    <div class="field" style="margin-bottom: 20px;">
                                                        <label class="field-label" for="a3_sheet_qty">
                                                            Jumlah Lembar Cetak
                                                            <span class="req">*</span>
                                                        </label>
                                                        <div class="input-suffix">
                                                            <input id="a3_sheet_qty" name="sheet_qty" class="input" type="number"
                                                                min="1" step="1" inputmode="numeric"
                                                                placeholder="Contoh: 100" value="{{ old('sheet_qty') }}">
                                                        </div>
                                                        <small class="field-help">Langsung cetak per lembar tanpa pemotongan n-up.</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>

                                    {{-- STEP 3: FINISHING & KOMPONEN TAMBAHAN --}}
                                    <section class="card mp-module-card" id="a3_finishingSectionCard">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">3</div>
                                                <div>
                                                    <h3 class="mp-module-title">Finishing &amp; Komponen Tambahan</h3>
                                                    <p class="mp-module-subtitle">
                                                        Laminasi pelindung, pemotongan mesin, dan aksesoris / komponen pelengkap.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Digital Print A3+</span>
                                        </div>

                                        <div class="mp-module-body">
                                            <div id="a3_finishingSection">
                                                <div class="form-grid">
                                                    {{-- Laminasi --}}
                                                    <div class="field" style="margin-bottom: 20px;">
                                                        <label class="field-label" for="a3_lamination_type">
                                                            Finishing Laminasi
                                                        </label>
                                                        <select id="a3_lamination_type" name="lamination_type" class="select select2">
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
                                                        <small class="field-help" id="a3_laminationHelp">
                                                            Pilihan laminasi aktif dari Master Biaya Produksi Laminasi Digital Print A3+.
                                                        </small>

                                                        {{-- Info Ringkas HPP Laminasi dari Master --}}
                                                        <div id="a3_laminationMasterInfo"
                                                            style="display: none; font-size: 11.5px; color: rgb(59, 130, 246); margin-top: 6px; padding: 6px 10px; background: rgba(59, 130, 246, 0.14); border-radius: 6px;">
                                                            <span>Biaya Dasar Laminasi: <strong id="a3_infoLaminationCost">Rp 0</strong> /lbr</span>
                                                        </div>
                                                    </div>

                                                    {{-- Cutting / Potong --}}
                                                    <div class="field" style="margin-bottom: 20px;">
                                                        <label class="field-label" for="a3_cutting_type">
                                                            Finishing Cutting / Potong
                                                        </label>
                                                        <select id="a3_cutting_type" name="cutting_type" class="select select2">
                                                            <option value="none" data-gap-cm="0"
                                                                data-cutting-label="Tanpa Cutting" selected>
                                                                Tanpa Cutting / Tanpa Potong
                                                            </option>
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
                                                                        : \App\Support\A3PlusImposition::gapCmFromName($cut->name);
                                                                @endphp
                                                                <option value="{{ $val }}"
                                                                    data-gap-cm="{{ $gapCm }}"
                                                                    data-cutting-label="{{ $cut->name }}"
                                                                    {{ old('cutting_type') == $val ? 'selected' : '' }}>
                                                                    {{ $cut->name }}{{ $desc }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <small class="field-help" id="a3_cuttingHelpText">
                                                            Pilihan jasa potong aktif dari Master Biaya Produksi Finishing Jasa Potong.
                                                        </small>

                                                        {{-- Info Ringkas HPP Cutting dari Master --}}
                                                        <div id="a3_cuttingMasterInfo"
                                                            style="display: none; font-size: 11.5px; color: rgb(16, 185, 129); margin-top: 6px; padding: 6px 10px; background: rgba(16, 185, 129, 0.14); border-radius: 6px;">
                                                            <span>HPP Mesin Cutting: <strong>Rp 1.000</strong> /lbr</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Opsi Potong Override (Hanya muncul jika Potong dipilih) --}}
                                                <div class="form-grid" id="a3_potongOverrideContainer" style="display: none;">
                                                    <div class="field" style="margin-bottom: 20px;">
                                                        <label class="field-label" for="a3_potong_size_override">
                                                            Kategori Ukuran Potong
                                                        </label>
                                                        <select id="a3_potong_size_override" name="potong_size_override" class="select select2">
                                                            <option value="" selected>Otomatis (Berdasarkan Luas Ukuran Jadi)</option>
                                                            <option value="A3">A3 (Besar / 29.7 × 42 cm)</option>
                                                            <option value="A4">A4 (Standar / 21 × 29.7 cm)</option>
                                                            <option value="A5">A5 (Sedang / 14.8 × 21 cm)</option>
                                                            <option value="<=A6">≤ A6 (Kecil / Kartu Nama)</option>
                                                        </select>
                                                        <small class="field-help" id="a3_potongOverrideHelp">
                                                            Biaya potong dihitung per batch produksi berdasarkan tarif ongkos potong minimal dari master data.
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Notice Finishing untuk Display --}}
                                            <div id="a3_displayFinishingNotice" style="display: none; margin-bottom: 20px;">
                                                <div
                                                    style="padding: 14px 18px; border-radius: 8px; background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); font-size: 13.5px; color: #10b981;">
                                                    <i class="bi bi-check-circle-fill me-2"></i>
                                                    <strong>Finishing Otomatis:</strong> Ongkos Die Cut dan Box KN sudah otomatis diperhitungkan ke dalam paket Display.
                                                </div>
                                            </div>

                                            <div class="form-module-divider"></div>

                                            {{-- Komponen Tambahan --}}
                                            <div class="additional-components-section">
                                                <div class="additional-components-head">
                                                    <div>
                                                        <h4 class="additional-components-title">Komponen Tambahan / Jasa</h4>
                                                        <p class="additional-components-subtitle">
                                                            Tambahkan komponen tambahan / jasa khusus yang digunakan dalam estimasi A3+ (opsional).
                                                        </p>
                                                    </div>

                                                    <button type="button" class="btn btn--primary"
                                                        id="a3_addAdditionalComponentButton" style="max-width: 220px;">
                                                        <i class="bi bi-plus-lg"></i> Tambah Komponen
                                                    </button>
                                                </div>

                                                <div id="a3_additionalComponentsContainer">
                                                    {{-- Komponen tambahan akan digenerate via JavaScript --}}
                                                </div>
                                            </div>
                                        </div>
                                    </section>

                                    {{-- STEP 4: ESTIMASI WAKTU & AKSI FORMULIR --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">4</div>
                                                <div>
                                                    <h3 class="mp-module-title">Estimasi Waktu &amp; Aksi Item</h3>
                                                    <p class="mp-module-subtitle">
                                                        Estimasi durasi hari kerja pengerjaan untuk item Digital Print A3+.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Digital Print A3+</span>
                                        </div>

                                        <div class="mp-module-body">
                                            <div class="form-grid">
                                                {{-- Estimasi Waktu (Lead Time) --}}
                                                <div class="field" style="margin-bottom: 4px;">
                                                    <label class="field-label" for="a3_estimation_time">
                                                        Estimasi Waktu Pengerjaan (Hari Kerja)
                                                        <span class="req">*</span>
                                                    </label>
                                                    <div class="input-suffix">
                                                        <input id="a3_estimation_time" name="estimation_time" class="input"
                                                            type="number" min="1" step="1" inputmode="numeric"
                                                            placeholder="Contoh: 1" value="{{ old('estimation_time', 1) }}" required>
                                                    </div>
                                                    <small class="field-help">Ditampilkan pada ringkasan penawaran pelanggan.</small>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Card Actions: Status Kalkulasi & Reset --}}
                                        <div class="form-actions"
                                            style="padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                            <span class="badge dot success" id="a3_realtimeStatusBadge">
                                                <i class="bi bi-lightning-charge-fill" style="margin-right: 4px;"></i>
                                                <span id="a3_realtimeStatusText">Kalkulasi Otomatis Siap</span>
                                            </span>

                                            <div style="display: flex; gap: 8px;">
                                                <button type="button" class="btn btn--ghost" id="a3_btnResetForm">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Form A3+
                                                </button>
                                            </div>
                                        </div>
                                    </section>
                                </form>
                            </div>

                            {{-- TAB 2: LARGE FORMAT (KOSONG / PLACEHOLDER) --}}
                            <div id="panelLargeFormat" class="mp-tab-panel" role="tabpanel" hidden>
                                <form action="{{ route('admin_store_lf') }}" method="POST" id="largeFormatEstimationForm">
                                    @csrf

                                    {{-- Hidden inputs custom size & display identity --}}
                                    <input type="hidden" name="material_price_size_id" id="lf_material_price_size_id">
                                    <input type="hidden" name="lamination_price_size_id" id="lf_lamination_price_size_id">
                                    <input type="hidden" name="display_configuration_id" id="lf_display_configuration_id">
                                    <input type="hidden" name="display_product_id" id="lf_display_product_id">
                                    <input type="hidden" name="display_component_id" id="lf_display_component_id">
                                    <input type="hidden" name="display_component_type" id="lf_display_component_type">

                                    {{-- STEP 2: SPESIFIKASI CETAK LARGE FORMAT --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">2</div>
                                                <div>
                                                    <h3 class="mp-module-title">Spesifikasi Cetak Large Format</h3>
                                                    <p class="mp-module-subtitle">
                                                        Kategori material outdoor/indoor, ukuran cetak (panjang &amp; lebar), dan laminasi.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Large Format</span>
                                        </div>

                                        <div class="mp-module-body">
                                            {{-- Vendor (Otomatis muncul jika Lokasi Global = Outsourcing) --}}
                                            <div class="form-grid" id="lf_vendorField" style="display: none;">
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="lf_vendor_id">
                                                        Vendor Outsourcing
                                                        <span class="req">*</span>
                                                    </label>
                                                    <select id="lf_vendor_id" name="vendor_id" class="select select2">
                                                        <option value="">Pilih Vendor</option>
                                                        @foreach ($vendors ?? [] as $vendor)
                                                            <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <small class="field-help">Wajib dipilih saat lokasi cabang adalah Outsourcing.</small>
                                                </div>
                                            </div>

                                            <div class="form-grid">
                                                {{-- Kategori --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="lf_category_id">
                                                        Kategori
                                                        <span class="req">*</span>
                                                    </label>
                                                    <select id="lf_category_id" name="category_id" class="select select2" required>
                                                        <option value="">Pilih Kategori</option>
                                                    </select>
                                                </div>

                                                {{-- Material --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="lf_material_id">
                                                        Material
                                                        <span class="req">*</span>
                                                    </label>
                                                    <select name="material_id" id="lf_material_id" class="select select2" required>
                                                        <option value="">Pilih Material</option>
                                                    </select>
                                                    <small class="field-help" id="lf_materialHelp">
                                                        Pilih lokasi dan kategori terlebih dahulu.
                                                    </small>
                                                </div>
                                            </div>

                                            {{-- Dimensi Panjang & Lebar (Hidden jika Display) --}}
                                            <div id="lf_dimensionHeaderWrap"
                                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px; flex-wrap: wrap;">
                                                <span style="font-size: 11.5px; font-weight: 700; color: var(--t-muted); text-transform: uppercase; letter-spacing: 0.5px;">
                                                    Dimensi Produk
                                                </span>
                                                <div style="display: flex; align-items: center; gap: 7px; flex-wrap: wrap;">
                                                    <button type="button" id="lf_btnAddSizeItem" class="btn"
                                                        style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid rgba(16, 185, 129, 0.25); font-size: 11.5px; padding: 5px 10px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                                                        <i class="bi bi-plus-lg"></i> Tambah Ukuran
                                                    </button>
                                                    <button type="button" id="lf_btnSwapDimensionsForm" class="btn"
                                                        style="background: rgba(59, 130, 246, 0.1); color: var(--primary); border: 1px solid rgba(59, 130, 246, 0.25); font-size: 11.5px; padding: 5px 10px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-weight: 600;">
                                                        <i class="bi bi-arrow-left-right"></i> Tukar Ukuran Pertama
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="form-grid" id="lf_dimensionFieldsGrid">
                                                {{-- Panjang --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="lf_length">
                                                        Panjang (cm)
                                                        <span class="req">*</span>
                                                    </label>
                                                    <div class="input-suffix">
                                                        <input id="lf_length" name="length" class="input" type="number"
                                                            min="0.01" step="0.01" inputmode="decimal"
                                                            placeholder="Contoh: 300" value="{{ old('length') }}" required>
                                                    </div>
                                                </div>

                                                {{-- Lebar --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="lf_width">
                                                        Lebar (cm)
                                                        <span class="req">*</span>
                                                    </label>
                                                    <div class="input-suffix">
                                                        <input id="lf_width" name="width" class="input" type="number"
                                                            min="0.01" step="0.01" inputmode="decimal"
                                                            placeholder="Contoh: 150" value="{{ old('width') }}" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-grid">
                                                {{-- Quantity --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="lf_qty">
                                                        Jumlah Ukuran Pertama (pcs)
                                                        <span class="req">*</span>
                                                    </label>
                                                    <div class="input-suffix">
                                                        <input id="lf_qty" name="qty" class="input" type="number"
                                                            min="1" step="1" inputmode="numeric"
                                                            placeholder="Contoh: 2" value="{{ old('qty', 1) }}" required>
                                                    </div>
                                                </div>

                                                <div id="lf_additionalSizeItemsContainer" class="lf-size-items-container"></div>
                                                <small class="field-help" id="lf_sizeItemsHelp"
                                                    style="display: block; margin: -4px 0 16px;">
                                                    Ukuran dengan material yang sama dapat disusun bersama selama lebar roll mencukupi.
                                                </small>

                                                {{-- Lebar Bahan Tersedia --}}
                                                <div class="field" id="lf_materialSizeField" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="lf_material_size_id">
                                                        Lebar Bahan Tersedia
                                                        <span class="req">*</span>
                                                    </label>
                                                    <select id="lf_material_size_id" name="material_size_id" class="select select2" required>
                                                        <option value="">Pilih Lebar Bahan</option>
                                                    </select>

                                                    {{-- Custom Input Lebar Bahan --}}
                                                    <input type="number" id="lf_material_custom_width" name="material_custom_width"
                                                        class="input mt-2" placeholder="Masukkan lebar bahan custom (cm)"
                                                        min="0.01" step="any" style="display: none; margin-top: 8px;" disabled>

                                                    <div class="field mt-2" id="lf_materialPriceReferenceField"
                                                        style="display: none; margin-top: 8px;">
                                                        <label class="field-label" for="lf_material_price_reference_select">
                                                            Ukuran Referensi Harga Vendor <span class="req">*</span>
                                                        </label>
                                                        <select id="lf_material_price_reference_select" class="select select2">
                                                            <option value=""></option>
                                                        </select>
                                                        <small class="field-help">Pilih ukuran vendor sebagai acuan harga untuk lebar custom.</small>
                                                    </div>

                                                    <small class="field-help" id="lf_materialSizeHelp">
                                                        Pilih material terlebih dahulu.
                                                    </small>
                                                </div>
                                            </div>

                                            <div class="form-grid">
                                                {{-- Laminasi --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="lf_lamination_id">
                                                        Laminasi
                                                    </label>
                                                    <select id="lf_lamination_id" name="lamination_id" class="select select2">
                                                        <option value="none">Tanpa Laminasi</option>
                                                    </select>
                                                    <small class="field-help">
                                                        Pilih lokasi dan kategori terlebih dahulu.
                                                    </small>
                                                </div>

                                                {{-- Ukuran Laminasi --}}
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label" for="lf_lamination_size_id">
                                                        Ukuran Laminasi
                                                    </label>
                                                    <select id="lf_lamination_size_id" name="lamination_size_id" class="select select2">
                                                        <option value="">Pilih Ukuran Laminasi</option>
                                                    </select>

                                                    {{-- Custom Input Lebar Laminasi --}}
                                                    <input type="number" id="lf_lamination_custom_width"
                                                        name="lamination_custom_width" class="input mt-2"
                                                        placeholder="Masukkan lebar laminasi custom (cm)" min="0.01"
                                                        step="any" style="display: none; margin-top: 8px;" disabled>

                                                    <small class="field-help">
                                                        Pilih laminasi terlebih dahulu.
                                                    </small>
                                                </div>
                                            </div>

                                            {{-- Preview Layout Roll Trigger --}}
                                            <button type="button" id="btnOpenLfLayoutPreview" class="lf-layout-preview-trigger"
                                                disabled aria-haspopup="dialog" aria-controls="modalLFLayoutPreview">
                                                <span class="lf-layout-preview-thumb-wrap">
                                                    <canvas id="lfLayoutPreviewThumbnail" class="lf-layout-preview-canvas"
                                                        width="440" height="168" aria-hidden="true"></canvas>
                                                    <span class="lf-layout-preview-thumb-badge">
                                                        <i class="bi bi-grid-3x3-gap-fill"></i> Layout
                                                    </span>
                                                </span>
                                                <span class="lf-layout-preview-trigger-copy">
                                                    <span class="lf-layout-preview-eyebrow">
                                                        <i class="bi bi-printer"></i> Visualisasi Produksi
                                                    </span>
                                                    <strong class="lf-layout-preview-trigger-title">Preview Layout Roll</strong>
                                                    <small id="lfLayoutPreviewTriggerLabel"
                                                        class="lf-layout-preview-trigger-label">
                                                        Lengkapi spesifikasi untuk menghitung susunan roll.
                                                    </small>
                                                    <span class="lf-layout-preview-trigger-stats" aria-label="Ringkasan layout">
                                                        <span><i class="bi bi-arrows"></i><b id="lfLayoutPreviewTriggerRoll">- cm roll</b></span>
                                                        <span><i class="bi bi-grid"></i><b id="lfLayoutPreviewTriggerRows">- baris</b></span>
                                                        <span><i class="bi bi-rulers"></i><b id="lfLayoutPreviewTriggerLength">- m produksi</b></span>
                                                    </span>
                                                </span>
                                                <span class="lf-layout-preview-cta" aria-hidden="true">
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </span>
                                            </button>
                                        </div>
                                    </section>

                                    {{-- STEP 3: KOMPONEN TAMBAHAN / FINISHING --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">3</div>
                                                <div>
                                                    <h3 class="mp-module-title">Komponen Tambahan / Finishing</h3>
                                                    <p class="mp-module-subtitle">
                                                        Finishing mata ayam, lem, selongsong, atau jasa pemasangan.
                                                    </p>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn--primary" id="lf_addAdditionalComponentButton"
                                                style="max-width: 220px;">
                                                <i class="bi bi-plus-lg"></i> Tambah Komponen
                                            </button>
                                        </div>

                                        <div class="mp-module-body">
                                            <div id="lf_additionalComponentsContainer">
                                                {{-- Komponen tambahan dinamis di-generate oleh JS --}}
                                            </div>
                                        </div>
                                    </section>

                                    {{-- STEP 4: ESTIMASI WAKTU & AKSI --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">4</div>
                                                <div>
                                                    <h3 class="mp-module-title">Estimasi Waktu &amp; Aksi Item</h3>
                                                    <p class="mp-module-subtitle">
                                                        Atur estimasi durasi hari kerja pengerjaan untuk item Large Format.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Large Format</span>
                                        </div>

                                        <div class="mp-module-body">
                                            <div class="field" style="max-width: 420px; margin-bottom: 4px;">
                                                <label class="field-label" for="lf_estimation_time">
                                                    Estimasi Waktu Pengerjaan (Hari Kerja)
                                                    <span class="req">*</span>
                                                </label>
                                                <div class="input-suffix">
                                                    <input id="lf_estimation_time" name="estimation_time" class="input"
                                                        type="number" min="1" step="1" inputmode="numeric"
                                                        placeholder="Contoh: 1" value="{{ old('estimation_time', 1) }}" required>
                                                </div>
                                                <small class="field-help">Ditampilkan pada ringkasan penawaran pelanggan.</small>
                                            </div>
                                        </div>

                                        {{-- Card Actions: Status Kalkulasi & Reset --}}
                                        <div class="form-actions"
                                            style="padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                            <span class="badge dot success" id="lf_realtimeStatusBadge">
                                                <i class="bi bi-lightning-charge-fill" style="margin-right: 4px;"></i>
                                                <span id="lf_realtimeStatusText">Kalkulasi Otomatis Siap</span>
                                            </span>

                                            <div style="display: flex; gap: 8px;">
                                                <button type="button" class="btn btn--ghost" id="lf_btnResetForm">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Form LF
                                                </button>
                                            </div>
                                        </div>
                                    </section>
                                </form>
                            </div>

                            {{-- TAB 3: OFFSET / BROSUR & FLAYER (KOSONG / PLACEHOLDER) --}}
                            <div id="panelOffset" class="mp-tab-panel" role="tabpanel" hidden>
                                <form id="offsetEstimationForm">
                                    @csrf

                                    {{-- STEP 2: PILIHAN METODE CETAK (DIGITAL vs OFFSET) --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">2</div>
                                                <div>
                                                    <h3 class="mp-module-title">Metode Produksi Cetak</h3>
                                                    <p class="mp-module-subtitle">
                                                        Pilihan jalur mesin cetak offset SM 52 atau digital print A3+.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Brosur &amp; Flayer</span>
                                        </div>

                                        <div class="mp-module-body">
                                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px;">
                                                <label class="method-card active" id="off_cardMethodOffset">
                                                    <input type="radio" name="production_method" value="offset" checked style="display: none;">
                                                    <div style="display: flex; align-items: center; gap: 12px;">
                                                        {{-- <div class="method-icon-wrap"
                                                            style="width: 44px; height: 44px; border-radius: 10px; background: rgba(30, 58, 138, 0.15); color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;">
                                                            🏭
                                                        </div> --}}
                                                        <div>
                                                            <div style="font-weight: 700; font-size: 14px; color: var(--t-base);">
                                                                Cetak Mesin Offset
                                                            </div>
                                                            <small style="color: var(--t-muted); font-size: 12px; display: block; margin-top: 2px;">
                                                                Kuantitas Massal (≥ 1 Rim). Plat CTP &amp; Kertas Plano SM 52.
                                                            </small>
                                                        </div>
                                                    </div>
                                                </label>

                                                <label class="method-card" id="off_cardMethodDigital">
                                                    <input type="radio" name="production_method" value="digital" style="display: none;">
                                                    <div style="display: flex; align-items: center; gap: 12px;">
                                                        {{-- <div class="method-icon-wrap"
                                                            style="width: 44px; height: 44px; border-radius: 10px; background: rgba(16, 185, 129, 0.15); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;">
                                                            🖨️
                                                        </div> --}}
                                                        <div>
                                                            <div style="font-weight: 700; font-size: 14px; color: var(--t-base);">
                                                                Digital Print A3+
                                                            </div>
                                                            <small style="color: var(--t-muted); font-size: 12px; display: block; margin-top: 2px;">
                                                                Paket Cepat (100 &amp; 500 Lembar). Cetak Lembaran A3+ &amp; Potong.
                                                            </small>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </section>

                                    {{-- STEP 3: SPESIFIKASI PRODUK & BAHAN --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">3</div>
                                                <div>
                                                    <h3 class="mp-module-title">Spesifikasi Produk &amp; Bahan</h3>
                                                    <p class="mp-module-subtitle">
                                                        Produk brosur/flyer, pilihan kertas plano, sisi cetak, dan kuantitas pesanan.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Brosur &amp; Flayer</span>
                                        </div>

                                        <div class="mp-module-body">
                                            {{-- Produk Brosur --}}
                                            <div class="field" style="margin-bottom: 18px;">
                                                <label class="field-label" for="off_product_id">
                                                    Produk Cetak Brosur / Flyer
                                                    <span class="req">*</span>
                                                </label>
                                                <select id="off_product_id" name="product_id" class="select select2" required>
                                                    <option value="">-- Pilih Produk --</option>
                                                    @foreach ($offsetProducts ?? [] as $prod)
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
                                                            {{ $prod->product_name }} ({{ $prod->final_length }} x {{ $prod->final_width }} cm)
                                                        </option>
                                                    @endforeach
                                                </select>

                                                {{-- Product Info Snippet --}}
                                                <div id="off_productSpecsBadge"
                                                    style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px;">
                                                    <span class="badge-spec badge-spec-primary">
                                                        <i class="bi bi-arrows-fullscreen"></i> Ukuran Jadi: <strong id="off_specFinalSize">-</strong>
                                                    </span>
                                                    <span class="badge-spec badge-spec-success">
                                                        <i class="bi bi-stack"></i> Lembar Mesin / Rim: <strong id="off_specSheetPerRim">-</strong> lbr
                                                    </span>
                                                    <span class="badge-spec badge-spec-warning">
                                                        <i class="bi bi-scissors"></i> Lembar mesin / plano: <strong id="off_specPlanoYield">-</strong>
                                                    </span>
                                                    <span class="badge-spec badge-spec-warning">
                                                        <i class="bi bi-grid"></i> Produk / lembar mesin: <strong id="off_specUpPerSheet">-</strong> up
                                                    </span>
                                                    <span class="badge-spec badge-spec-purple">
                                                        <i class="bi bi-printer"></i> Lembar Mesin: <strong id="off_specPressSize">-</strong>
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
                                            <div class="field" style="margin-bottom: 18px;">
                                                <label class="field-label" for="off_plano_material_id">
                                                    Pilihan Kertas Plano
                                                    <span class="req">*</span>
                                                </label>
                                                <select id="off_plano_material_id" name="plano_material_id" class="select select2" required>
                                                    <option value="">-- Pilih Kertas Plano --</option>
                                                    @foreach ($planoMaterials ?? [] as $plano)
                                                        <option value="{{ $plano->id }}"
                                                            data-gramature="{{ $plano->gramature }}"
                                                            data-price="{{ (float) $plano->price_per_plano }}"
                                                            data-size="{{ $plano->width }} x {{ $plano->length }} cm"
                                                            data-paper-type="{{ $plano->paper_type }}"
                                                            {{ str_contains(strtolower($plano->material_name), '120') ? 'selected' : '' }}>
                                                            {{ $plano->material_name }} · Rp {{ number_format($plano->price_per_plano, 0, ',', '.') }} / plano ({{ $plano->width }} x {{ $plano->length }} cm)
                                                        </option>
                                                    @endforeach
                                                </select>

                                                {{-- Plano Info Snippet --}}
                                                <div id="off_planoSpecsBadge"
                                                    style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px;">
                                                    <span class="badge-spec badge-spec-primary">
                                                        <i class="bi bi-file-earmark"></i> Gramatur: <strong id="off_specGramature">-</strong> gsm
                                                    </span>
                                                    <span class="badge-spec badge-spec-success">
                                                        <i class="bi bi-aspect-ratio"></i> Dimensi Plano: <strong id="off_specPlanoDim">-</strong>
                                                    </span>
                                                    <span class="badge-spec badge-spec-warning">
                                                        <i class="bi bi-tag"></i> Harga / Plano: <strong id="off_specPlanoPrice">-</strong>
                                                    </span>
                                                    <span class="badge-spec badge-spec-purple">
                                                        <i class="bi bi-file-earmark-spreadsheet"></i> Ekuivalen: <strong id="off_specExcelEquiv">-</strong>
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
                                                            <input type="radio" name="print_sides" value="1" checked style="accent-color: var(--primary);">
                                                            <div>
                                                                <div class="radio-card-title">1 Sisi (1 Muka)</div>
                                                                <small class="radio-card-sub">4/0 Full Color</small>
                                                            </div>
                                                        </label>
                                                        <label class="radio-card">
                                                            <input type="radio" name="print_sides" value="2" style="accent-color: var(--primary);">
                                                            <div>
                                                                <div class="radio-card-title">2 Sisi (2 Muka)</div>
                                                                <small class="radio-card-sub">4/4 Bolak-Balik</small>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>

                                                {{-- Kuantitas Offset (Rim) --}}
                                                <div class="field" id="off_offsetQtyWrapper">
                                                    <label class="field-label" for="off_rims">
                                                        Kuantitas (Rim)
                                                        <span class="req">*</span>
                                                    </label>
                                                    <div style="position: relative;">
                                                        <input type="number" id="off_rims" name="rims" class="input"
                                                            value="1" min="0.5" step="0.5" required
                                                            style="padding-right: 60px; font-weight: 600; font-size: 15px;">
                                                        <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 13px; font-weight: 600; color: var(--t-muted);">
                                                            Rim
                                                        </span>
                                                    </div>
                                                    <small id="off_qtyPiecesNotice"
                                                        style="display: block; margin-top: 6px; font-size: 12px; color: var(--primary); font-weight: 500;">
                                                        = 500 lembar brosur jadi
                                                    </small>
                                                </div>

                                                {{-- Kuantitas Digital (Lembar / Paket) --}}
                                                <div class="field" id="off_digitalQtyWrapper" style="display: none;">
                                                    <label class="field-label" for="off_digital_pieces">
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
                                                        <input type="number" id="off_digital_pieces" name="digital_pieces"
                                                            class="input" value="100" min="20" step="10"
                                                            style="padding-right: 80px; font-weight: 600; font-size: 15px;">
                                                        <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 13px; font-weight: 600; color: var(--t-muted);">
                                                            Lembar
                                                        </span>
                                                    </div>
                                                    <small id="off_digitalSheetsNotice"
                                                        style="display: block; margin-top: 6px; font-size: 12px; color: var(--primary); font-weight: 500;">
                                                        Kebutuhan Cetak: 25 Lembar A3+ (4-up) · Ongkos Potong Rp 35.000
                                                    </small>
                                                </div>
                                            </div>

                                            {{-- Catatan Khusus Produksi Item --}}
                                            <div class="field" style="margin-top: 16px; margin-bottom: 0;">
                                                <label class="field-label" for="off_notes">
                                                    Catatan Khusus Produksi Brosur (Opsional)
                                                </label>
                                                <textarea id="off_notes" name="notes" class="input" rows="2"
                                                    placeholder="Contoh: Lipat 3 jendela, packing per 100 pcs plastik..." style="resize: vertical;"></textarea>
                                            </div>
                                        </div>
                                    </section>

                                    {{-- STEP 4: ESTIMASI WAKTU & AKSI --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">4</div>
                                                <div>
                                                    <h3 class="mp-module-title">Estimasi Waktu &amp; Aksi Item</h3>
                                                    <p class="mp-module-subtitle">Lead time pengerjaan dan status kalkulasi brosur.</p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Brosur &amp; Flayer</span>
                                        </div>

                                        <div class="mp-module-body">
                                            <div class="field" style="max-width: 420px; margin-bottom: 4px;">
                                                <label class="field-label" for="off_lead_time">
                                                    Estimasi Waktu Pengerjaan (Hari Kerja)
                                                    <span class="req">*</span>
                                                </label>
                                                <div class="input-suffix">
                                                    <input type="number" id="off_lead_time" name="lead_time" class="input"
                                                        value="3" min="1" max="30" placeholder="Contoh: 3" required>
                                                </div>
                                                <small class="field-help">Ditampilkan pada ringkasan penawaran pelanggan.</small>
                                            </div>
                                        </div>

                                        {{-- Card Actions: Status & Reset --}}
                                        <div class="form-actions"
                                            style="padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                            <span class="badge dot success" id="off_realtimeStatusBadge">
                                                <i class="bi bi-lightning-charge-fill" style="margin-right: 4px;"></i>
                                                <span id="off_realtimeStatusText">Kalkulasi Otomatis Siap</span>
                                            </span>

                                            <div style="display: flex; gap: 8px;">
                                                <button type="button" class="btn btn--ghost" id="off_btnResetForm">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Form Brosur
                                                </button>
                                            </div>
                                        </div>
                                    </section>
                                </form>
                            </div>

                            {{-- TAB 4: KALENDER (KOSONG / PLACEHOLDER) --}}
                            {{-- =========================================================
                                TAB 4: KALENDER (DINDING & MEJA)
                            ========================================================== --}}
                            <div id="panelCalendar" class="mp-tab-panel" role="tabpanel" hidden>
                                <form id="calendarEstimationForm" onsubmit="return false;">
                                    @csrf

                                    {{-- STEP 2: MODEL & SPESIFIKASI KALENDER --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">2</div>
                                                <div>
                                                    <h3 class="mp-module-title">Model &amp; Spesifikasi Kalender</h3>
                                                    <p class="mp-module-subtitle">
                                                        Kategori kalender dinding/meja, ukuran jadi, bahan kertas, dan pilihan finishing.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Kalender</span>
                                        </div>

                                        <div class="mp-module-body">
                                            {{-- Tipe Kalender Switcher --}}
                                            <label class="field-label" style="margin-bottom: 12px; font-weight: 700;">
                                                Kategori Kalender <span class="req">*</span>
                                            </label>
                                            <div class="cal-type-grid" style="margin-bottom: 20px;">
                                                <div class="cal-card-option active" id="cal_btnTypeDinding" data-cal-type="dinding">
                                                    <div class="cal-card-indicator">
                                                        <svg viewBox="0 0 20 20" fill="currentColor" width="13" height="13">
                                                            <path fill-rule="evenodd"
                                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                    </div>
                                                    <div class="cal-card-icon-wrap">
                                                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none"
                                                            stroke="currentColor" stroke-width="2">
                                                            <rect width="18" height="18" x="3" y="3" rx="2" />
                                                            <path d="M3 9h18" />
                                                            <path d="M9 21V9" />
                                                        </svg>
                                                    </div>
                                                    <div class="cal-card-text">
                                                        <div class="cal-card-title">Kalender Dinding (Wall)</div>
                                                        <div class="cal-card-desc">Cetak Lembaran, Jepit Klem Seng / Hanger Spiral</div>
                                                    </div>
                                                </div>

                                                <div class="cal-card-option" id="cal_btnTypeMeja" data-cal-type="meja">
                                                    <div class="cal-card-indicator">
                                                        <svg viewBox="0 0 20 20" fill="currentColor" width="13" height="13">
                                                            <path fill-rule="evenodd"
                                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                    </div>
                                                    <div class="cal-card-icon-wrap">
                                                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none"
                                                            stroke="currentColor" stroke-width="2">
                                                            <rect width="18" height="14" x="3" y="5" rx="2" />
                                                            <path d="M8 21h8" />
                                                            <path d="M12 17v4" />
                                                        </svg>
                                                    </div>
                                                    <div class="cal-card-text">
                                                        <div class="cal-card-title">Kalender Meja (Desk)</div>
                                                        <div class="cal-card-desc">Dudukan Hardcover Karton Boot + Spiral Kawat</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" id="cal_calendar_type" name="calendar_type" value="dinding">

                                            <div class="form-module-divider"></div>

                                            <div class="form-grid"
                                                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                                                {{-- Ukuran Produk --}}
                                                <div class="field">
                                                    <label class="field-label" for="cal_product_id">
                                                        Ukuran Kalender <span class="req">*</span>
                                                    </label>
                                                    <select id="cal_product_id" name="product_id" class="select select2" required>
                                                        {{-- Populated dynamically via JS --}}
                                                    </select>
                                                </div>

                                                {{-- Bahan Kertas --}}
                                                <div class="field">
                                                    <label class="field-label" for="cal_material_id">
                                                        Bahan Kertas <span class="req">*</span>
                                                    </label>
                                                    <select id="cal_material_id" name="material_id" class="select select2" required>
                                                        @foreach ($calendarMaterials ?? [] as $m)
                                                            <option value="{{ $m->id }}"
                                                                data-category="{{ $m->category }}"
                                                                {{ str_contains($m->material_name, '150') ? 'selected' : '' }}>
                                                                {{ $m->material_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- Jumlah Lembar Isi --}}
                                                <div class="field">
                                                    <label class="field-label" for="cal_leaf_count">
                                                        Jumlah Lembar Isi <span class="req">*</span>
                                                    </label>
                                                    <select id="cal_leaf_count" name="leaf_count" class="select select2" required>
                                                        {{-- Populated dynamically via JS --}}
                                                    </select>
                                                </div>

                                                {{-- Laminasi --}}
                                                <div class="field">
                                                    <label class="field-label" for="cal_lamination">
                                                        Laminasi Cover / Lembar
                                                    </label>
                                                    <select id="cal_lamination" name="lamination" class="select select2">
                                                        <option value="none" selected>Tanpa Laminasi</option>
                                                        <option value="glossy">Laminasi Glossy</option>
                                                        <option value="doff">Laminasi Doff</option>
                                                    </select>
                                                </div>

                                                {{-- Pilihan Finishing Kalender (Khusus Kalender Dinding) --}}
                                                <div class="field" id="cal_wallFinishingSection">
                                                    <label class="field-label" for="cal_finishing">
                                                        Pilihan Finishing Kalender <span class="req">*</span>
                                                    </label>
                                                    <select id="cal_finishing" name="finishing" class="select select2">
                                                        <option value="auto" selected>✨ AUTO (Rekomendasi Bahan)</option>
                                                        <option value="jepit_kaleng">📎 Jepit Kaleng / Seng</option>
                                                        <option value="spiral_hanger">🌀 Spiral Wire + Hanger</option>
                                                        <option value="mata_itik">🔘 Mata Itik / Mata Ayam (Eyelet)</option>
                                                    </select>
                                                    <div id="cal_finishingBadge"
                                                        style="margin-top: 8px; font-size: 12px; font-weight: 600; color: var(--primary); display: flex; align-items: center; gap: 6px; padding: 7px 12px; background: var(--primary-soft, rgba(37, 99, 235, 0.1)); border-radius: 6px; border: 1px solid var(--primary-ring, rgba(37, 99, 235, 0.25));">
                                                        <span>💡</span>
                                                        <span id="cal_finishingBadgeText">Finishing Aktif: Jepit Kaleng (Auto)</span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Khusus Kalender Meja: Dudukan / Penopang --}}
                                            <div id="cal_deskOptionsSection"
                                                style="margin-top: 16px; padding: 14px 16px; background: var(--bg-muted); border-radius: 10px; border: 1px solid var(--border); display: none;">
                                                <span class="eyebrow" style="font-weight: 700; color: var(--primary); display: block; margin-bottom: 12px;">
                                                    SPESIFIKASI DUDUKAN MEJA (BOARD)
                                                </span>
                                                <div class="form-grid"
                                                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                                                    {{-- Jenis Dudukan --}}
                                                    <div class="field" style="margin-bottom: 0;">
                                                        <label class="field-label" for="cal_support_type">
                                                            Model Dudukan / Penopang
                                                        </label>
                                                        <select id="cal_support_type" name="support_type" class="select select2">
                                                            <option value="printing_fc" selected>Printing Full Color (Cover Custom)</option>
                                                            <option value="hardcover_polos">Hardcover Polos (Beli Jadi)</option>
                                                        </select>
                                                    </div>

                                                    {{-- Jenis Karton Board --}}
                                                    <div class="field" style="margin-bottom: 0;">
                                                        <label class="field-label" for="cal_board_type">
                                                            Ketebalan Board
                                                        </label>
                                                        <select id="cal_board_type" name="board_type" class="select select2">
                                                            <option value="boot_30" selected>Karton Boot 30 (Tebal / Premium)</option>
                                                            <option value="boot_40">Karton Boot 40 (Standar)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>

                                    {{-- STEP 3: JUMLAH PESANAN (QTY) & AKSI --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">3</div>
                                                <div>
                                                    <h3 class="mp-module-title">Jumlah Pesanan (Kuantitas) &amp; Aksi</h3>
                                                    <p class="mp-module-subtitle">
                                                        Kuantitas cetak pesanan pcs dan simulasi markup harga bertingkat.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Kalender</span>
                                        </div>

                                        <div class="mp-module-body">
                                            <div class="form-grid" style="display: grid; grid-template-columns: 1fr; gap: 16px;">
                                                <div class="field" style="margin-bottom: 0;">
                                                    <label class="field-label" for="cal_qty">
                                                        Kuantitas Cetak (Pcs) <span class="req">*</span>
                                                    </label>
                                                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                                                        <input type="number" id="cal_qty" name="qty" min="1"
                                                            step="1" value="300" class="input"
                                                            style="max-width: 180px; font-weight: 700; font-size: 16px;" required>
                                                        <div class="cal-qty-quick-buttons">
                                                            <button type="button" class="cal-btn-qty" data-qty="50">50</button>
                                                            <button type="button" class="cal-btn-qty" data-qty="100">100</button>
                                                            <button type="button" class="cal-btn-qty" data-qty="200">200</button>
                                                            <button type="button" class="cal-btn-qty active" data-qty="300">300</button>
                                                            <button type="button" class="cal-btn-qty" data-qty="500">500</button>
                                                            <button type="button" class="cal-btn-qty" data-qty="1000">1.000</button>
                                                        </div>
                                                    </div>
                                                    <small class="field-help" id="cal_markupTierNotice"
                                                        style="margin-top: 6px; display: block; color: var(--t-muted);">
                                                        Markup bertingkat: 1-99 pcs (50%), 100-199 pcs (45%), 200-299 pcs (40%),
                                                        300-499 pcs (35%), ≥500 pcs (30%).
                                                    </small>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Card Actions: Status & Reset --}}
                                        <div class="form-actions"
                                            style="padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                            <span class="badge dot success" id="cal_realtimeStatusBadge">
                                                <i class="bi bi-lightning-charge-fill" style="margin-right: 4px;"></i>
                                                <span id="cal_realtimeStatusText">Kalkulasi Otomatis Siap</span>
                                            </span>

                                            <div style="display: flex; gap: 8px;">
                                                <button type="button" class="btn btn--ghost" id="cal_btnResetForm">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Form Kalender
                                                </button>
                                            </div>
                                        </div>
                                    </section>
                                </form>
                            </div>

                            {{-- TAB 5: MERCHANDISE (KOSONG / PLACEHOLDER) --}}
                            <div id="panelMerchandise" class="mp-tab-panel" role="tabpanel" hidden>
                                <form id="merchEstimationForm" onsubmit="event.preventDefault();">
                                    @csrf

                                    {{-- STEP 2: PILIHAN KATEGORI & SPESIFIKASI MERCHANDISE --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">2</div>
                                                <div>
                                                    <h3 class="mp-module-title">Spesifikasi Merchandise, Identitas &amp; Form</h3>
                                                    <p class="mp-module-subtitle">
                                                        Pilih sub-kategori produk lalu sesuaikan varian dan kuantitas pesanan.
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Merchandise</span>
                                        </div>

                                        <div class="mp-module-body">
                                            {{-- SUB-TABS 7 KATEGORI MERCHANDISE --}}
                                            <div class="merch-subtabs-nav" id="merch_subtabsNav">
                                                <button type="button" class="merch-subtab-btn active" data-merch-tab="lanyard">
                                                    <span>Tali Lanyard &amp; ID Card</span>
                                                    <span class="tab-badge">24 Tier</span>
                                                </button>
                                                <button type="button" class="merch-subtab-btn" data-merch-tab="nametag">
                                                    <span>Papan Nama Dada</span>
                                                    <span class="tab-badge">3 Varian</span>
                                                </button>
                                                <button type="button" class="merch-subtab-btn" data-merch-tab="plakat">
                                                    <span>Plakat Akrilik &amp; Kayu</span>
                                                    <span class="tab-badge">13 Tipe</span>
                                                </button>
                                                <button type="button" class="merch-subtab-btn" data-merch-tab="nota">
                                                    <span>Buku Nota (NCR &amp; HVS)</span>
                                                    <span class="tab-badge">11 Varian</span>
                                                </button>
                                                <button type="button" class="merch-subtab-btn" data-merch-tab="mug">
                                                    <span>Mug Sublimasi</span>
                                                    <span class="tab-badge">6 Tier</span>
                                                </button>
                                                <button type="button" class="merch-subtab-btn" data-merch-tab="pvccard">
                                                    <span>Kartu PVC (ID / KTA)</span>
                                                    <span class="tab-badge">7 Tier</span>
                                                </button>
                                                <button type="button" class="merch-subtab-btn" data-merch-tab="akrilikuv">
                                                    <span>Akrilik UV &amp; Gantungan Kunci</span>
                                                    <span class="tab-badge">4 Varian</span>
                                                </button>
                                            </div>

                                            {{-- A. SUB-PANEL TALI LANYARD & ID CARD --}}
                                            <div id="merch_panelLanyard" class="merch-subpanel" style="display: block;">
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label">Pilihan Lebar Tali Lanyard <span class="req">*</span></label>
                                                    <div class="choice-cards-grid">
                                                        <label class="choice-card active" id="merch_cardLanyardWidth2cm">
                                                            <input type="radio" name="merch_lanyard_width" value="2cm" checked style="display:none;">
                                                            <div class="choice-title">Lebar 2.0 cm</div>
                                                            <div class="choice-sub">Standar kantor, instansi, &amp; event populer.</div>
                                                        </label>
                                                        <label class="choice-card" id="merch_cardLanyardWidth25cm">
                                                            <input type="radio" name="merch_lanyard_width" value="2.5cm" style="display:none;">
                                                            <div class="choice-title">Lebar 2.5 cm</div>
                                                            <div class="choice-sub">Ukuran lebar premium, desain teks &amp; logo lebih jelas.</div>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label">Kelengkapan Paket Cetak <span class="req">*</span></label>
                                                    <div class="choice-cards-grid">
                                                        <label class="choice-card active" id="merch_cardLanyardPkgSet">
                                                            <input type="radio" name="merch_lanyard_package" value="set" checked style="display:none;">
                                                            <div class="choice-title">1 Set Lengkap (Rekomendasi)</div>
                                                            <div class="choice-sub">Termasuk Tali Lanyard + Casing Holder + ID Card PVC Tebal.</div>
                                                        </label>
                                                        <label class="choice-card" id="merch_cardLanyardPkgTali">
                                                            <input type="radio" name="merch_lanyard_package" value="tali" style="display:none;">
                                                            <div class="choice-title">Hanya Tali Saja</div>
                                                            <div class="choice-sub">Tali Lanyard Printing 2 Sisi + Kait Besi Kokoh + Stopper Putar.</div>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="field" style="margin-bottom: 0;">
                                                    <label class="field-label">Jumlah Kuantitas Pesanan (Pcs) <span class="req">*</span></label>
                                                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                        <div style="display: inline-flex; align-items: center;">
                                                            <button type="button" class="qty-btn" id="merch_btnLanyardQtyMinus">-</button>
                                                            <input type="number" id="merch_lanyardQtyInput" class="input qty-input" value="25" min="1" step="1">
                                                            <button type="button" class="qty-btn" id="merch_btnLanyardQtyPlus">+</button>
                                                        </div>
                                                        <div class="quick-qty-group">
                                                            <button type="button" class="quick-qty-btn" data-qty="5">5 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="10">10 pcs</button>
                                                            <button type="button" class="quick-qty-btn active" data-qty="25">25 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="50">50 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="100">100 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="200">&gt; 100 pcs</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- B. SUB-PANEL PAPAN NAMA DADA (NAME TAG) --}}
                                            <div id="merch_panelNametag" class="merch-subpanel" style="display: none;">
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label">Varian Lapisan &amp; Finishing Papan Nama <span class="req">*</span></label>
                                                    <div class="choice-cards-grid">
                                                        <label class="choice-card" id="merch_cardNametagBiasa">
                                                            <input type="radio" name="merch_nametag_type" value="biasa" style="display:none;">
                                                            <div class="choice-title">Papan Nama Biasa</div>
                                                            <div class="choice-sub">Akrilik standar tanpa lapisan resin cembung.</div>
                                                            <div class="choice-price">Rp 25.000 / pcs</div>
                                                        </label>
                                                        <label class="choice-card active" id="merch_cardNametagResin">
                                                            <input type="radio" name="merch_nametag_type" value="resin" checked style="display:none;">
                                                            <div class="choice-title">Papan Nama Resin</div>
                                                            <div class="choice-sub">Lapisan resin Lycal cembung jernih &amp; tahan gores.</div>
                                                            <div class="choice-price">Rp 35.000 / pcs</div>
                                                        </label>
                                                        <label class="choice-card" id="merch_cardNametagResinEmas">
                                                            <input type="radio" name="merch_nametag_type" value="resin_emas" style="display:none;">
                                                            <div class="choice-title">Papan Nama Resin Emas</div>
                                                            <div class="choice-sub">Base plat kuningan / logam emas mewah + resin cembung.</div>
                                                            <div class="choice-price">Rp 35.000 / pcs</div>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label">Model Pengait Belakang <span class="req">*</span></label>
                                                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                                                        <label class="choice-pill active" id="merch_pillFastenerMagnet">
                                                            <input type="radio" name="merch_nametag_fastener" value="magnet" checked>
                                                            <i class="bi bi-magnet" style="margin-right: 6px;"></i> Magnet Neodymium
                                                        </label>
                                                        <label class="choice-pill" id="merch_pillFastenerPeniti">
                                                            <input type="radio" name="merch_nametag_fastener" value="peniti">
                                                            <i class="bi bi-pin-angle" style="margin-right: 6px;"></i> Peniti Stainless Standar
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="field" style="margin-bottom: 0;">
                                                    <label class="field-label">Jumlah Pesanan (Pcs) <span class="req">*</span></label>
                                                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                        <div style="display: inline-flex; align-items: center;">
                                                            <button type="button" class="qty-btn" id="merch_btnNametagQtyMinus">-</button>
                                                            <input type="number" id="merch_nametagQtyInput" class="input qty-input" value="10" min="1" step="1">
                                                            <button type="button" class="qty-btn" id="merch_btnNametagQtyPlus">+</button>
                                                        </div>
                                                        <div class="quick-qty-group">
                                                            <button type="button" class="quick-qty-btn" data-qty="1">1 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="5">5 pcs</button>
                                                            <button type="button" class="quick-qty-btn active" data-qty="10">10 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="25">25 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="50">50 pcs</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- C. SUB-PANEL PLAKAT AKRILIK UV & KAYU --}}
                                            <div id="merch_panelPlakat" class="merch-subpanel" style="display: none;">
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label">Pilihan Bahan Dasar Plakat <span class="req">*</span></label>
                                                    <div class="choice-cards-grid">
                                                        <label class="choice-card active" id="merch_cardPlakatMatAkrilik">
                                                            <input type="radio" name="merch_plakat_material" value="akrilik" checked style="display:none;">
                                                            <div class="choice-title">Plakat Akrilik UV (20x15 cm)</div>
                                                            <div class="choice-sub">Cetak flatbed UV Resolusi Tinggi, tajam &amp; tahan luntur.</div>
                                                        </label>
                                                        <label class="choice-card" id="merch_cardPlakatMatKayu">
                                                            <input type="radio" name="merch_plakat_material" value="kayu" style="display:none;">
                                                            <div class="choice-title">Plakat Kayu (+ Box Beludru)</div>
                                                            <div class="choice-sub">Kayu solid ukir mewah, bonus box beludru.</div>
                                                            <div class="choice-price">Rp 200.000 / pcs</div>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div id="merch_plakatAkrilikOptions"
                                                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 20px;">
                                                    <div class="field">
                                                        <label class="field-label">Ketebalan Akrilik <span class="req">*</span></label>
                                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                            <label class="choice-pill" id="merch_pillPlakatThk2mm">
                                                                <input type="radio" name="merch_plakat_thickness" value="2mm"> 2 mm
                                                            </label>
                                                            <label class="choice-pill active" id="merch_pillPlakatThk3mm">
                                                                <input type="radio" name="merch_plakat_thickness" value="3mm" checked> 3 mm
                                                            </label>
                                                            <label class="choice-pill" id="merch_pillPlakatThk5mm">
                                                                <input type="radio" name="merch_plakat_thickness" value="5mm"> 5 mm
                                                            </label>
                                                            <label class="choice-pill" id="merch_pillPlakatThk1cm">
                                                                <input type="radio" name="merch_plakat_thickness" value="1cm"> 1 cm
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="field">
                                                        <label class="field-label">Jenis Kaki / Dudukan <span class="req">*</span></label>
                                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                            <label class="choice-pill active" id="merch_pillPlakatBaseAkrilik">
                                                                <input type="radio" name="merch_plakat_base" value="akrilik" checked> Dudukan Akrilik
                                                            </label>
                                                            <label class="choice-pill" id="merch_pillPlakatBaseHitam">
                                                                <input type="radio" name="merch_plakat_base" value="hitam"> Dudukan Hitam
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="field">
                                                        <label class="field-label">Kemasan Kotak (Box) <span class="req">*</span></label>
                                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                            <label class="choice-pill active" id="merch_pillPlakatWithBox">
                                                                <input type="radio" name="merch_plakat_box" value="box" checked> Termasuk Box Beludru
                                                            </label>
                                                            <label class="choice-pill" id="merch_pillPlakatNoBox">
                                                                <input type="radio" name="merch_plakat_box" value="tanpa_box"> Tanpa Box
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="field" style="margin-bottom: 18px;">
                                                    <label class="field-label">Jumlah Pesanan (Pcs) <span class="req">*</span></label>
                                                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                        <div style="display: inline-flex; align-items: center;">
                                                            <button type="button" class="qty-btn" id="merch_btnPlakatQtyMinus">-</button>
                                                            <input type="number" id="merch_plakatQtyInput" class="input qty-input" value="1" min="1" step="1">
                                                            <button type="button" class="qty-btn" id="merch_btnPlakatQtyPlus">+</button>
                                                        </div>
                                                        <div class="quick-qty-group">
                                                            <button type="button" class="quick-qty-btn active" data-qty="1">1 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="3">3 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="5">5 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="10">10 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="20">20 pcs</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <label class="choice-check-card" for="merch_checkPlakatDesign">
                                                    <input type="checkbox" id="merch_checkPlakatDesign">
                                                    <div class="choice-check-card-body">
                                                        <div>
                                                            <div class="choice-title">Tambah Jasa Desain / Setting Plakat (+ Rp 35.000)</div>
                                                            <div class="choice-sub">Centang jika pemesan membutuhkan pembuatan layout plakat dari tim desainer.</div>
                                                        </div>
                                                        <span class="choice-check-indicator"></span>
                                                    </div>
                                                </label>
                                            </div>

                                            {{-- D. SUB-PANEL BUKU NOTA (NCR & HVS) --}}
                                            <div id="merch_panelNota" class="merch-subpanel" style="display: none;">
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label">Jenis Kertas Nota <span class="req">*</span></label>
                                                    <div class="choice-cards-grid">
                                                        <label class="choice-card active" id="merch_cardNotaPaperNcr">
                                                            <input type="radio" name="merch_nota_paper" value="ncr" checked style="display:none;">
                                                            <div class="choice-title">Kertas NCR Carbonless (50 Set)</div>
                                                            <div class="choice-sub">Tembus otomatis tanpa karbon tambahan. Isi 50 set per buku.</div>
                                                        </label>
                                                        <label class="choice-card" id="merch_cardNotaPaperHvs">
                                                            <input type="radio" name="merch_nota_paper" value="hvs" style="display:none;">
                                                            <div class="choice-title">Kertas HVS Putih (100 Sheet)</div>
                                                            <div class="choice-sub">Kertas HVS putih standar 1 ply. Isi 100 lembar per buku.</div>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="form-grid"
                                                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 20px;">
                                                    <div class="field">
                                                        <label class="field-label">Jumlah Rangkap (Ply) <span class="req">*</span></label>
                                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                            <label class="choice-pill" id="merch_pillNotaPly1" style="display: none;">
                                                                <input type="radio" name="merch_nota_ply" value="1"> 1 Ply (HVS)
                                                            </label>
                                                            <label class="choice-pill active" id="merch_pillNotaPly2">
                                                                <input type="radio" name="merch_nota_ply" value="2" checked> 2 Ply
                                                            </label>
                                                            <label class="choice-pill" id="merch_pillNotaPly3">
                                                                <input type="radio" name="merch_nota_ply" value="3"> 3 Ply
                                                            </label>
                                                            <label class="choice-pill" id="merch_pillNotaPly4">
                                                                <input type="radio" name="merch_nota_ply" value="4"> 4 Ply
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="field">
                                                        <label class="field-label">Jumlah Warna Tinta Cetak <span class="req">*</span></label>
                                                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                            <label class="choice-pill active" id="merch_pillNotaInk1">
                                                                <input type="radio" name="merch_nota_ink" value="1" checked> 1 Warna
                                                            </label>
                                                            <label class="choice-pill" id="merch_pillNotaInk2">
                                                                <input type="radio" name="merch_nota_ink" value="2"> 2 Warna
                                                            </label>
                                                            <label class="choice-pill" id="merch_pillNotaInk3">
                                                                <input type="radio" name="merch_nota_ink" value="3"> 3 Warna
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <div class="field">
                                                        <label class="field-label" for="merch_nota_size_select">Ukuran Buku Jadi (Per Paket Rim) <span class="req">*</span></label>
                                                        <select id="merch_nota_size_select" class="select select2">
                                                            <option value="1/4" data-books="40" selected>1/4 Folio (10.5 x 16.5 cm) - Dapat 40 Buku / rim</option>
                                                            <option value="1/3" data-books="30">1/3 Folio (10.8 x 21.5 cm) - Dapat 30 Buku / rim</option>
                                                            <option value="1/2" data-books="20">1/2 Folio (16.5 x 21.5 cm) - Dapat 20 Buku / rim</option>
                                                            <option value="1" data-books="10">1 Folio Penuh (21.5 x 33 cm) - Dapat 10 Buku / rim</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="field" style="margin-bottom: 18px;">
                                                    <label class="field-label">Jumlah Paket Cetak (Rim Plano Folio) <span class="req">*</span></label>
                                                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                        <div style="display: inline-flex; align-items: center;">
                                                            <button type="button" class="qty-btn" id="merch_btnNotaQtyMinus">-</button>
                                                            <input type="number" id="merch_notaQtyInput" class="input qty-input" value="1" min="1" step="1">
                                                            <button type="button" class="qty-btn" id="merch_btnNotaQtyPlus">+</button>
                                                        </div>
                                                        <div class="quick-qty-group">
                                                            <button type="button" class="quick-qty-btn active" data-qty="1">1 Rim</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="2">2 Rim</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="3">3 Rim</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="5">5 Rim</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="10">10 Rim</button>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div style="display: flex; flex-direction: column; gap: 10px;">
                                                    <label class="choice-check-card" for="merch_checkNotaNumerator">
                                                        <input type="checkbox" id="merch_checkNotaNumerator" checked>
                                                        <div class="choice-check-card-body">
                                                            <div>
                                                                <div class="choice-title">Tambah Nomorator Otomatis 6 Digit (Gratis / Standar)</div>
                                                                <div class="choice-sub">Penomoran berurutan rapi di pojok nota.</div>
                                                            </div>
                                                            <span class="choice-check-indicator"></span>
                                                        </div>
                                                    </label>

                                                    <label class="choice-check-card" for="merch_checkNotaDesign">
                                                        <input type="checkbox" id="merch_checkNotaDesign">
                                                        <div class="choice-check-card-body">
                                                            <div>
                                                                <div class="choice-title">Jasa Setting / Pembuatan Desain Form Nota (+ Rp 30.000)</div>
                                                                <div class="choice-sub">Centang jika pemesan belum memiliki file layout nota.</div>
                                                            </div>
                                                            <span class="choice-check-indicator"></span>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>

                                            {{-- E. SUB-PANEL MUG SUBLIMASI --}}
                                            <div id="merch_panelMug" class="merch-subpanel" style="display: none;">
                                                <div class="field" style="margin-bottom: 0;">
                                                    <label class="field-label">Jumlah Pesanan Mug Sublimasi SNI 11 oz (Pcs) <span class="req">*</span></label>
                                                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                        <div style="display: inline-flex; align-items: center;">
                                                            <button type="button" class="qty-btn" id="merch_btnMugQtyMinus">-</button>
                                                            <input type="number" id="merch_mugQtyInput" class="input qty-input" value="12" min="1" step="1">
                                                            <button type="button" class="qty-btn" id="merch_btnMugQtyPlus">+</button>
                                                        </div>
                                                        <div class="quick-qty-group">
                                                            <button type="button" class="quick-qty-btn" data-qty="1">1 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="6">6 pcs</button>
                                                            <button type="button" class="quick-qty-btn active" data-qty="12">12 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="24">24 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="50">50 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="100">100 pcs</button>
                                                        </div>
                                                    </div>
                                                    <small class="field-help" style="margin-top: 6px; display: block;">
                                                        Harga grosir bertingkat otomatis mengikuti kuantitas (1-5, 6-10, 11-20, 21-30, 31-50, &gt;50 pcs).
                                                    </small>
                                                </div>
                                            </div>

                                            {{-- F. SUB-PANEL KARTU PVC (ID CARD / KTA) --}}
                                            <div id="merch_panelPvcCard" class="merch-subpanel" style="display: none;">
                                                <div class="field" style="margin-bottom: 0;">
                                                    <label class="field-label">Jumlah Pesanan Kartu PVC 0.76 mm Cetak 2 Sisi (Pcs) <span class="req">*</span></label>
                                                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                        <div style="display: inline-flex; align-items: center;">
                                                            <button type="button" class="qty-btn" id="merch_btnPvcCardQtyMinus">-</button>
                                                            <input type="number" id="merch_pvcCardQtyInput" class="input qty-input" value="20" min="1" step="1">
                                                            <button type="button" class="qty-btn" id="merch_btnPvcCardQtyPlus">+</button>
                                                        </div>
                                                        <div class="quick-qty-group">
                                                            <button type="button" class="quick-qty-btn" data-qty="1">1 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="5">5 pcs</button>
                                                            <button type="button" class="quick-qty-btn active" data-qty="20">20 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="50">50 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="100">100 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="300">300 pcs</button>
                                                        </div>
                                                    </div>
                                                    <small class="field-help" style="margin-top: 6px; display: block;">
                                                        Harga grosir bertingkat otomatis mengikuti kuantitas (1, 2-5, 6-10, 11-50, 51-100, 101-300, &gt;300 pcs).
                                                    </small>
                                                </div>
                                            </div>

                                            {{-- G. SUB-PANEL AKRILIK UV & GANTUNGAN KUNCI --}}
                                            <div id="merch_panelAkrilikUv" class="merch-subpanel" style="display: none;">
                                                <div class="field" style="margin-bottom: 20px;">
                                                    <label class="field-label">Pilihan Varian Produk Akrilik UV &amp; Gantungan Kunci <span class="req">*</span></label>
                                                    <div class="choice-cards-grid">
                                                        <label class="choice-card active" id="merch_cardAkrilikGantungan1Muka">
                                                            <input type="radio" name="merch_akrilik_variant" value="gantungan_1muka" checked style="display:none;">
                                                            <div class="choice-title">Gantungan Kunci Acrylic 1 Muka</div>
                                                            <div class="choice-sub">1 Muka 1 Lapis Akrilik Bening 2 mm · Min. Order 12 pcs (1–12 / 13–24 / 25–50+ pcs).</div>
                                                            <div class="choice-price">Rp 8.000 – Rp 8.500 / pcs</div>
                                                        </label>
                                                        <label class="choice-card" id="merch_cardAkrilikGantungan2Muka">
                                                            <input type="radio" name="merch_akrilik_variant" value="gantungan_2muka" style="display:none;">
                                                            <div class="choice-title">Gantungan Kunci Acrylic 2 Muka</div>
                                                            <div class="choice-sub">2 Muka 1 Lapis Akrilik Bening 2 mm · Min. Order 12 pcs (1–12 / 13–24 / 25–50+ pcs).</div>
                                                            <div class="choice-price">Rp 8.500 – Rp 10.000 / pcs</div>
                                                        </label>
                                                        <label class="choice-card" id="merch_cardAkrilikGantunganPlastik">
                                                            <input type="radio" name="merch_akrilik_variant" value="gantungan_plastik" style="display:none;">
                                                            <div class="choice-title">Gantungan Kunci Bahan Plastik</div>
                                                            <div class="choice-sub">Bahan Plastik Custom · Min. Order 12 pcs (1–12 / 13–24 / 25–50+ pcs).</div>
                                                            <div class="choice-price">Rp 6.500 – Rp 7.500 / pcs</div>
                                                        </label>
                                                        <label class="choice-card" id="merch_cardAkrilikStandee">
                                                            <input type="radio" name="merch_akrilik_variant" value="standee" style="display:none;">
                                                            <div class="choice-title">Standee Mini Akrilik UV</div>
                                                            <div class="choice-sub">2 Muka 1 Lapis Akrilik Bening 3 mm + Dudukan Akrilik Mini Meja.</div>
                                                            <div class="choice-price">Rp 20.000 / pcs</div>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="field" style="margin-bottom: 0;">
                                                    <label class="field-label">Jumlah Pesanan (Pcs) <span class="req">*</span></label>
                                                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                                        <div style="display: inline-flex; align-items: center;">
                                                            <button type="button" class="qty-btn" id="merch_btnAkrilikUvQtyMinus">-</button>
                                                            <input type="number" id="merch_akrilikUvQtyInput" class="input qty-input" value="12" min="1" step="1">
                                                            <button type="button" class="qty-btn" id="merch_btnAkrilikUvQtyPlus">+</button>
                                                        </div>
                                                        <div class="quick-qty-group">
                                                            <button type="button" class="quick-qty-btn active" data-qty="12">12 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="13">13 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="24">24 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="25">25 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="50">50 pcs</button>
                                                            <button type="button" class="quick-qty-btn" data-qty="100">100 pcs</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </section>

                                    {{-- STEP 3: CATATAN PRODUKSI & AKSI --}}
                                    <section class="card mp-module-card">
                                        <div class="mp-module-head">
                                            <div class="mp-module-head-left">
                                                <div class="mp-step-badge">3</div>
                                                <div>
                                                    <h3 class="mp-module-title">Catatan Item &amp; Aksi</h3>
                                                    <p class="mp-module-subtitle">Instruksi khusus untuk item Merchandise, Identitas, atau Buku Nota.</p>
                                                </div>
                                            </div>
                                            <span class="mp-cat-pill">Merchandise</span>
                                        </div>

                                        <div class="mp-module-body">
                                            <div class="field" style="margin-bottom: 0;">
                                                <label class="field-label" for="merch_custom_notes">
                                                    Catatan Produksi Item <span style="font-weight: 400; color: var(--t-muted); font-size: 11.5px;">(Opsional)</span>
                                                </label>
                                                <textarea id="merch_custom_notes" class="textarea" rows="2"
                                                    placeholder="Contoh: Warna tali biru BCA, logo di lanyard diulang setiap 5 cm, nomorator mulai dari 001501..."
                                                    style="width: 100%; min-height: 64px; resize: vertical;"></textarea>
                                            </div>
                                        </div>

                                        <div class="form-actions"
                                            style="padding: 16px 20px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                            <span class="badge dot success" id="merch_realtimeStatusBadge">
                                                <i class="bi bi-lightning-charge-fill" style="margin-right: 4px;"></i>
                                                <span id="merch_realtimeStatusText">Kalkulasi Otomatis Siap</span>
                                            </span>

                                            <div style="display: flex; gap: 8px;">
                                                <button type="button" id="merch_btnResetForm" class="btn btn--ghost">
                                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Form Merchandise
                                                </button>
                                            </div>
                                        </div>
                                    </section>
                                </form>
                            </div>

                        </div>
                    </div>

                    {{-- =========================================================
                        KOLOM KANAN: RINGKASAN ESTIMASI (KERANGKA LAYOUT)
                    ========================================================== --}}
                    <div class="mp-summary-col">
                        <section class="card mp-sticky-card">
                            <div class="mp-summary-head">
                                <div class="mp-summary-head-info">
                                    <span class="mp-summary-eyebrow">RINGKASAN PENAWARAN</span>
                                    <h3 class="mp-summary-title">Ringkasan Estimasi</h3>
                                </div>
                                <span id="mp_priceTypeBadge" class="mp-status-badge">
                                    Harga Umum
                                </span>
                            </div>

                            <div class="mp-summary-body">
                                {{-- 1. PRATINJAU ITEM AKTIF PADA TAB SAAT INI --}}
                                <div id="mp_activeEmptyBox" class="mp-placeholder-box" style="text-align: center;">
                                    <div style="font-size: 22px; color: var(--primary); margin-bottom: 6px;">
                                        <i class="bi bi-calculator"></i>
                                    </div>
                                    <div class="mp-placeholder-title" id="mp_activeEmptyTitle">Item Aktif Belum Terhitung</div>
                                    <p class="mp-placeholder-desc" id="mp_activeEmptyDesc">
                                        Lengkapi spesifikasi produk pada tab aktif untuk melihat estimasi dan menambahkannya ke daftar penawaran.
                                    </p>
                                </div>

                                {{-- KOTAK PERINGATAN ERROR VALIDASI ITEM AKTIF (MISAL: LEBAR ROLL LF) --}}
                                <div id="mp_activeErrorBox"
                                    style="display: none; padding: 16px; border-radius: 12px; background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.32); text-align: center;">
                                    <div style="width: 42px; height: 42px; margin: 0 auto 10px; border-radius: 11px; background: rgba(239, 68, 68, 0.15); color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                    </div>
                                    <div style="font-size: 13.5px; font-weight: 700; color: #ef4444; margin-bottom: 6px;">
                                        Kalkulasi Belum Dapat Dihitung
                                    </div>
                                    <p id="mp_activeErrorMessage"
                                        style="font-size: 12px; color: var(--t-base); margin: 0 0 10px; line-height: 1.45; word-break: break-word;">
                                        -
                                    </p>
                                    <button type="button" id="mp_btnSwapLfDimensions" class="btn"
                                        style="display: none; width: 100%; background: var(--primary); color: #fff; font-size: 12px; font-weight: 600; padding: 8px 12px; border-radius: 8px; border: none; cursor: pointer; align-items: center; justify-content: center; gap: 6px;">
                                        <i class="bi bi-arrow-left-right"></i>
                                        <span>Tukar Posisi (<span id="mp_swapLenPreview">0</span> &times; <span id="mp_swapWidPreview">0</span> cm)</span>
                                    </button>
                                    <small id="mp_swapLfTipText"
                                        style="display: none; font-size: 11px; color: var(--t-muted); margin-top: 6px; line-height: 1.4;"></small>
                                    <button type="button" id="mp_btnDisableLfLamination" class="btn"
                                        style="display: none; width: 100%; margin-top: 8px; background: var(--bg-card); color: var(--t-base); font-size: 12px; font-weight: 600; padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border); cursor: pointer; align-items: center; justify-content: center; gap: 6px;">
                                        <i class="bi bi-x-circle"></i>
                                        <span>Ubah ke &ldquo;Tanpa Laminasi&rdquo;</span>
                                    </button>
                                </div>

                                <div id="mp_activeItemBox" class="mp-active-item-box" style="display: none;">
                                    <div class="mp-active-item-header">
                                        <span class="mp-active-cat-tag" id="mp_activeCatBadge">Digital Print A3+</span>
                                        <span style="font-size: 11px; color: var(--t-muted); font-weight: 600;">Item Tab Aktif</span>
                                    </div>
                                    <div class="mp-active-item-title" id="mp_activeItemTitle">-</div>
                                    <p class="mp-active-item-spec" id="mp_activeItemSpec">-</p>

                                    <div style="font-size: 10.5px; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: 0.4px;">
                                        Estimasi Harga Item Aktif
                                    </div>
                                    <div class="mp-active-price-val" id="mp_activeItemSubtotal">Rp 0,00</div>

                                    <div class="mp-active-price-sub">
                                        <div>Satuan: <strong id="mp_activeItemUnitPrice">Rp 0</strong></div>
                                        <div>Qty: <strong id="mp_activeItemQty">0</strong></div>
                                        <div>HPP: <strong id="mp_activeItemHpp">Rp 0</strong></div>
                                    </div>

                                    <button type="button" id="mp_btnAddToQueue" class="btn-add-mp-queue">
                                        <i class="bi bi-plus-circle-fill"></i>
                                        <span>Tambah ke Daftar Penawaran</span>
                                    </button>
                                    <small style="display: block; margin-top: 6px; font-size: 11px; color: var(--t-muted); text-align: center;">
                                        Item yang ditambahkan tetap tersimpan saat Anda berpindah ke tab produk lain.
                                    </small>
                                </div>

                                {{-- 2. DAFTAR ITEM MULTI-PRODUK + KONTROL DISKON & PPN GLOBAL --}}
                                <div id="mp_queueContainer" class="mp-queue-panel" style="display: none;">
                                    {{-- List Keranjang (Tampil saat >= 1 item ditambahkan) --}}
                                    <div id="mp_queueListWrap" style="display: none;">
                                        <div class="mp-queue-head">
                                            <div class="mp-queue-title">
                                                <i class="bi bi-bag-check-fill" style="color: var(--primary);"></i>
                                                <span>Daftar Item Gabungan</span>
                                                <span id="mp_queueCountBadge" class="mp-queue-badge">0 Item</span>
                                            </div>
                                            <button type="button" id="mp_btnClearQueue" class="btn-clear-mp-queue">
                                                <i class="bi bi-trash3"></i> Kosongkan
                                            </button>
                                        </div>
                                        <div id="mp_queueList" class="mp-queue-list"></div>
                                    </div>

                                    {{-- Pengaturan Diskon & PPN 11% Global --}}
                                    <div class="global-pricing-controls">
                                        <div style="font-size: 11px; font-weight: 700; color: var(--t-muted); text-transform: uppercase; letter-spacing: 0.4px;">
                                            <i class="bi bi-sliders2"></i> Diskon &amp; Pajak (Global Penawaran)
                                        </div>

                                        <div class="global-discount-pills" role="radiogroup" aria-label="Jenis Diskon Penawaran">
                                            <label class="global-discount-pill">
                                                <input type="radio" name="mp_discount_type" value="none" checked>
                                                <span class="global-discount-pill-body">
                                                    <i class="bi bi-tag"></i>
                                                    <span>Tanpa Diskon</span>
                                                </span>
                                            </label>
                                            <label class="global-discount-pill">
                                                <input type="radio" name="mp_discount_type" value="percentage">
                                                <span class="global-discount-pill-body">
                                                    <i class="bi bi-percent"></i>
                                                    <span>Persen (%)</span>
                                                </span>
                                            </label>
                                            <label class="global-discount-pill">
                                                <input type="radio" name="mp_discount_type" value="nominal">
                                                <span class="global-discount-pill-body">
                                                    <i class="bi bi-cash-stack"></i>
                                                    <span>Nominal (Rp)</span>
                                                </span>
                                            </label>
                                        </div>

                                        <div id="mp_discountValueRow" class="global-discount-value-row" hidden>
                                            <label class="field-label" for="mp_discount_value" id="mp_discountValueLabel"
                                                style="font-size: 11.5px; margin: 0;">
                                                Nilai Diskon
                                            </label>
                                            <div class="global-discount-input-group">
                                                <input id="mp_discount_value" class="input" type="text"
                                                    inputmode="decimal" placeholder="0" disabled>
                                                <span class="global-discount-unit" id="mp_discountSuffix">%</span>
                                            </div>
                                        </div>

                                        {{-- Toggle PPN 11% --}}
                                        <div style="padding: 8px 11px; background: rgba(59, 130, 246, 0.08); border-radius: 8px; border: 1px solid rgba(59, 130, 246, 0.25);">
                                            <label for="mp_tax_enabled_check"
                                                style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; user-select: none; margin: 0; width: 100%;">
                                                <span style="font-size: 12px; font-weight: 600; color: var(--t-base); display: flex; align-items: center; gap: 6px;">
                                                    <i class="bi bi-receipt-cutoff" style="color: #60a5fa; font-size: 14px;"></i>
                                                    <span>Kenakan PPN 11%</span>
                                                </span>
                                                <span class="ppn-toggle-switch">
                                                    <input type="checkbox" id="mp_tax_enabled_check" value="1">
                                                    <span class="ppn-toggle-slider"></span>
                                                </span>
                                            </label>

                                            <div id="mp_taxDetailsRow"
                                                style="display: none; margin-top: 7px; padding-top: 7px; border-top: 1px dashed rgba(59, 130, 246, 0.25); font-size: 11.5px;">
                                                <div style="display: flex; justify-content: space-between; color: var(--t-muted);">
                                                    <span>Dasar Pengenaan Pajak (DPP):</span>
                                                    <span id="mp_taxBaseAmount" style="font-weight: 600;">Rp 0,00</span>
                                                </div>
                                                <div style="display: flex; justify-content: space-between; margin-top: 3px;">
                                                    <span style="color: #60a5fa; font-weight: 600;">PPN (11%):</span>
                                                    <strong id="mp_taxAmountVal" style="color: #60a5fa;">+ Rp 0,00</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Ringkasan Angka Gabungan / Single --}}
                                    <div class="mp-totals-breakdown">
                                        <div class="mp-total-row">
                                            <span id="mp_summarySubtotalLabel">Subtotal Penawaran:</span>
                                            <strong id="mp_summarySubtotalVal">Rp 0,00</strong>
                                        </div>
                                        <div class="mp-total-row" id="mp_summaryDiscountRow" style="display: none; color: #ef4444;">
                                            <span style="color: #ef4444;">Diskon (<span id="mp_summaryDiscountLabel">-</span>):</span>
                                            <strong id="mp_summaryDiscountVal" style="color: #ef4444;">- Rp 0,00</strong>
                                        </div>
                                        <div class="mp-total-row" id="mp_summaryTaxRow" style="display: none;">
                                            <span style="color: #60a5fa;">PPN 11%:</span>
                                            <strong id="mp_summaryTaxVal" style="color: #60a5fa;">+ Rp 0,00</strong>
                                        </div>
                                        <div class="mp-total-row">
                                            <span>Total HPP &amp; Estimasi Profit:</span>
                                            <span>
                                                <strong id="mp_summaryHppVal">Rp 0</strong> &middot;
                                                <strong id="mp_summaryProfitVal" style="color: #10b981;">Rp 0</strong>
                                            </span>
                                        </div>
                                    </div>

                                    {{-- GRAND TOTAL BOX --}}
                                    <div class="mp-grand-total-box">
                                        <span class="mp-grand-total-label">GRAND TOTAL PENAWARAN</span>
                                        <div class="mp-grand-total-value" id="mp_grandTotalVal">Rp 0,00</div>
                                        <span class="mp-grand-total-note" id="mp_grandTotalNote">
                                            Ringkasan tetap tampil konsisten saat berpindah tab kategori
                                        </span>
                                    </div>

                                    {{-- 4 TOMBOL AKSI UTAMA --}}
                                    <div style="display: flex; flex-direction: column; gap: 8px; margin-top: 12px;">
                                        <button type="button" id="mp_btnOpenQuotationModal"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; border-radius: 9px; font-size: 13px; font-weight: 700; background: var(--primary); color: #fff; border: none; cursor: pointer;">
                                            <i class="bi bi-printer"></i>
                                            <span id="mp_btnQuotationLabel">Preview &amp; Cetak Surat Penawaran</span>
                                        </button>

                                        <button type="button" id="mp_btnOpenTechnicalModal"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 16px; border-radius: 9px; font-size: 12.5px; font-weight: 600; background: var(--bg-card); color: var(--t-base); border: 1.5px solid var(--border); cursor: pointer;">
                                            <i class="bi bi-file-earmark-spreadsheet"></i>
                                            <span id="mp_btnTechnicalLabel">Detail Rincian Estimasi (HPP &amp; Biaya)</span>
                                        </button>

                                        <button type="button" id="mp_btnCopyWa" class="btn-action-wa">
                                            <i class="bi bi-whatsapp"></i>
                                            <span id="mp_btnCopyWaLabel">Salin Penawaran WhatsApp</span>
                                        </button>

                                        <button type="button" id="mp_btnSendToCetakia"
                                            style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 16px; border-radius: 9px; font-size: 13.5px; font-weight: 700; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);">
                                            <i class="bi bi-cloud-arrow-up-fill"></i>
                                            <span id="mp_btnSendCetakiaLabel">Kirim Penawaran ke Cetakia</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                </div>

                {{-- =========================================================
                    BAGIAN BAWAH: PRICE LIST DINAMIS SESUAI TAB KATEGORI (FULL WIDTH)
                ========================================================== --}}
                <div class="mp-pricelist-panels" style="margin-top: 24px;">

                    {{-- PRICE LIST 1: DIGITAL PRINT A3+ --}}
                    <div id="priceListPanelA3Plus" class="mp-pricelist-panel active">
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
                                            <span id="a3_currentCatBadge" class="badge matrix-cat-badge">
                                                <i class="bi bi-folder2-open me-1"></i> Kategori: BC
                                            </span>
                                        </div>
                                        <h3 class="matrix-title" id="a3_priceListTitle">
                                            Price List Bertingkat Cetak Lembaran A3+
                                        </h3>
                                        <p class="matrix-subtitle" id="a3_priceListSubtitle">
                                            Daftar HPP (Kertas &amp; Klik Mesin) dan Rekomendasi Harga Jual Bertingkat
                                            (Harga Umum &amp; Harga Divisi).
                                        </p>

                                        {{-- TAB SWITCHER: CETAK LEMBARAN VS PAKET DISPLAY --}}
                                        <div class="matrix-scope-switcher" id="a3_priceListScopeSwitcher">
                                            <button type="button" class="matrix-scope-tab is-active" id="a3_btnScopeSheet"
                                                data-scope="sheet">
                                                <i class="bi bi-file-earmark-text"></i> Cetak Lembaran A3+
                                            </button>
                                            <button type="button" class="matrix-scope-tab" id="a3_btnScopeDisplay"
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
                                        <div class="matrix-filter-group" id="a3_wrapFilterCategory">
                                            <label for="a3_priceListCategoryFilter" class="matrix-filter-label">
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
                                                <select id="a3_priceListCategoryFilter" class="select select2" style="width: 100%;">
                                                    @foreach ($categoriesList as $cat)
                                                        <option value="{{ $cat }}" {{ $cat === $defaultCat ? 'selected' : '' }}>
                                                            {{ $cat }}
                                                        </option>
                                                    @endforeach
                                                    <option value="all">Semua Kategori</option>
                                                </select>
                                            </div>
                                        </div>

                                        {{-- 1B. Filter Produk Display untuk Mode Display --}}
                                        <div class="matrix-filter-group" id="a3_wrapFilterDisplay" style="display: none;">
                                            <label for="a3_priceListDisplayFilter" class="matrix-filter-label">
                                                <i class="bi bi-box-seam text-primary"></i> Produk:
                                            </label>
                                            @php
                                                $displayProductsList = $displayPriceList['products'] ?? [];
                                            @endphp
                                            <div class="toolbar-select2-wrap matrix-cat-select-wrap">
                                                <select id="a3_priceListDisplayFilter" class="select select2" style="width: 100%;">
                                                    <option value="all">Semua Produk</option>
                                                    @foreach ($displayProductsList as $dp)
                                                        <option value="{{ $dp }}">{{ $dp }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        {{-- 2. Input Search Filter --}}
                                        <div class="matrix-search-box">
                                            <i class="bi bi-search"></i>
                                            <input type="text" id="a3_priceListSearch" class="matrix-search-input"
                                                placeholder="Cari nama material / ukuran..." autocomplete="off">
                                            <button type="button" class="matrix-search-clear" id="a3_priceListSearchClear"
                                                title="Hapus pencarian">&times;</button>
                                        </div>

                                        {{-- 3. Selector Jumlah Baris --}}
                                        <div class="matrix-filter-group matrix-pagesize-group">
                                            <label for="a3_priceListPageSize" class="matrix-filter-label">
                                                Baris:
                                            </label>
                                            <div class="toolbar-select2-wrap matrix-pagesize-select-wrap">
                                                <select id="a3_priceListPageSize" class="select select2" style="width: 100%;">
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
                                            <div class="matrix-tab-container" id="a3_priceTypeTabWrap">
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
                                            <div class="matrix-tab-container" id="a3_printSideTabWrap">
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
                                <div class="details-digital-table-wrapper" id="a3_sheetTableWrapper">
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
                                                <th class="details-digital-group--general_single col-tier-gen-1" style="font-weight: 600;">1 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1" style="font-weight: 600;">2-5 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1" style="font-weight: 600;">6-50 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1" style="font-weight: 600;">100 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1" style="font-weight: 600;">300 lbr</th>
                                                <th class="details-digital-group--general_single col-tier-gen-1" style="font-weight: 600;">500 lbr</th>

                                                {{-- General Double Tiers --}}
                                                <th class="details-digital-group--general_double col-tier-gen-2" style="font-weight: 600;">1 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2" style="font-weight: 600;">2-5 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2" style="font-weight: 600;">6-50 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2" style="font-weight: 600;">100 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2" style="font-weight: 600;">300 lbr</th>
                                                <th class="details-digital-group--general_double col-tier-gen-2" style="font-weight: 600;">500 lbr</th>

                                                {{-- Division Single Tiers --}}
                                                <th class="details-digital-group--division_single col-tier-div-1" style="font-weight: 600;">1 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1" style="font-weight: 600;">2-5 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1" style="font-weight: 600;">6-50 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1" style="font-weight: 600;">100 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1" style="font-weight: 600;">300 lbr</th>
                                                <th class="details-digital-group--division_single col-tier-div-1" style="font-weight: 600;">500 lbr</th>

                                                {{-- Division Double Tiers --}}
                                                <th class="details-digital-group--division_double col-tier-div-2" style="font-weight: 600;">1 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2" style="font-weight: 600;">2-5 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2" style="font-weight: 600;">6-50 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2" style="font-weight: 600;">100 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2" style="font-weight: 600;">300 lbr</th>
                                                <th class="details-digital-group--division_double col-tier-div-2" style="font-weight: 600;">500 lbr</th>
                                            </tr>

                                            {{-- Markup Row --}}
                                            <tr class="details-digital-markup-row" id="a3_markupHeaderRow">
                                                {{-- Populated dynamically by JavaScript based on active category --}}
                                            </tr>
                                        </thead>
                                        <tbody id="a3plusPriceListBody">
                                            {{-- Rows populated via JavaScript --}}
                                        </tbody>
                                    </table>
                                </div>

                                {{-- TABEL B: PAKET PRODUK DISPLAY A3+ --}}
                                <div class="details-digital-table-wrapper" id="a3_displayTableWrapper"
                                    style="display: none; max-height: 60vh; border-radius: 10px; border: 1px solid var(--border);">
                                    <table class="details-digital-table" id="displayPriceListTable">
                                        <thead>
                                            <tr class="details-digital-group-row">
                                                <th class="details-digital-sticky details-digital-col-no"
                                                    style="font-weight: 700; width: 48px; text-align: center;">No</th>
                                                <th class="details-digital-sticky details-digital-col-material"
                                                    style="font-weight: 700; min-width: 320px;">Paket &amp; Spesifikasi Display</th>
                                                <th style="font-weight: 700; text-align: center; min-width: 140px;">Ukuran &amp; Paket</th>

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
                                        <tbody id="a3_displayPriceListBody">
                                            {{-- Rows populated via JavaScript --}}
                                        </tbody>
                                    </table>
                                </div>

                                {{-- CARD FOOTER: INFO JUMLAH & PAGINATION RESPONSIVE --}}
                                <div class="matrix-card-footer"
                                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border);">
                                    <div id="a3_priceListInfo" style="font-size: 12.5px; color: var(--t-muted);">
                                        Memuat data price list...
                                    </div>
                                    <div id="a3_priceListPagination" style="display: flex; gap: 6px; align-items: center;">
                                        {{-- Pagination buttons --}}
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- PRICE LIST 2: LARGE FORMAT (PLACEHOLDER) --}}
                    <div id="priceListPanelLargeFormat" class="mp-pricelist-panel" hidden>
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
                                            <span id="lf_currentCatBadge" class="badge matrix-cat-badge">
                                                <i class="bi bi-folder2-open me-1"></i> Kategori: Indoor
                                            </span>
                                        </div>
                                        <h3 class="matrix-title" id="lf_priceListTitle">
                                            Price List Cetak Large Format
                                        </h3>
                                        <p class="matrix-subtitle" id="lf_priceListSubtitle">
                                            Daftar HPP (Bahan &amp; Ongkos Cetak) dan Rekomendasi Harga Jual (Harga Umum,
                                            Divisi, &amp; Polos).
                                        </p>

                                        {{-- TAB SWITCHER: CETAK METERAN VS PAKET DISPLAY --}}
                                        <div class="matrix-scope-switcher" id="lf_priceListScopeSwitcher">
                                            <button type="button" class="matrix-scope-tab is-active" id="lf_btnScopeRoll"
                                                data-scope="roll">
                                                <i class="bi bi-rulers"></i> Cetak Meteran Large Format
                                            </button>
                                            <button type="button" class="matrix-scope-tab" id="lf_btnScopeDisplay"
                                                data-scope="display">
                                                <i class="bi bi-box-seam"></i> Paket Display (Roll Up, X-Banner, dll)
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- TOOLBAR RESPONSIVE --}}
                                <div class="matrix-toolbar">
                                    {{-- BARIS 1: FILTER KATEGORI/PRODUK, SEARCH MATERIAL, & JUMLAH BARIS --}}
                                    <div class="matrix-toolbar-row-main">
                                        {{-- 1A. Filter Kategori untuk Mode Meteran --}}
                                        <div class="matrix-filter-group" id="lf_wrapFilterCategory">
                                            <label for="lf_priceListCategoryFilter" class="matrix-filter-label">
                                                <i class="bi bi-tag-fill text-primary"></i> Kategori:
                                            </label>
                                            @php
                                                $lfCategoriesList = $lfPriceList['categories'] ?? [];
                                                $defaultLfCat = $lfCategoriesList[0] ?? 'all';
                                            @endphp
                                            <div class="toolbar-select2-wrap matrix-cat-select-wrap">
                                                <select id="lf_priceListCategoryFilter" class="select select2" style="width: 100%;">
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
                                        <div class="matrix-filter-group" id="lf_wrapFilterDisplay" style="display: none;">
                                            <label for="lf_priceListDisplayFilter" class="matrix-filter-label">
                                                <i class="bi bi-box-seam text-primary"></i> Produk:
                                            </label>
                                            @php
                                                $lfDisplayProductsList = $lfDisplayPriceList['products'] ?? [];
                                            @endphp
                                            <div class="toolbar-select2-wrap matrix-cat-select-wrap">
                                                <select id="lf_priceListDisplayFilter" class="select select2" style="width: 100%;">
                                                    <option value="all">Semua Produk</option>
                                                    @foreach ($lfDisplayProductsList as $dp)
                                                        <option value="{{ $dp }}">{{ $dp }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        {{-- 2. Input Search Filter --}}
                                        <div class="matrix-search-box">
                                            <i class="bi bi-search"></i>
                                            <input type="text" id="lf_priceListSearch" class="matrix-search-input"
                                                placeholder="Cari nama material / ukuran lebar..." autocomplete="off">
                                            <button type="button" class="matrix-search-clear" id="lf_priceListSearchClear"
                                                title="Hapus pencarian">&times;</button>
                                        </div>

                                        {{-- 3. Selector Jumlah Baris --}}
                                        <div class="matrix-filter-group matrix-pagesize-group">
                                            <label for="lf_priceListPageSize" class="matrix-filter-label">
                                                Baris:
                                            </label>
                                            <div class="toolbar-select2-wrap matrix-pagesize-select-wrap">
                                                <select id="lf_priceListPageSize" class="select select2" style="width: 100%;">
                                                    <option value="5">5 / hal</option>
                                                    <option value="10" selected>10 / hal</option>
                                                    <option value="25">25 / hal</option>
                                                    <option value="all">Semua</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- BARIS 2: TAB SWITCHER TIPE HARGA --}}
                                    <div class="matrix-toolbar-row-sub">
                                        <div class="matrix-tab-cluster">
                                            <span class="matrix-tab-cluster-label">Tipe Harga:</span>
                                            <div class="matrix-tab-container" id="lf_priceTypeTabWrap">
                                                <button type="button" class="matrix-tab-btn is-active" data-group="all">
                                                    Semua Harga
                                                </button>
                                                <button type="button" class="matrix-tab-btn" data-group="general">
                                                    Harga Umum
                                                </button>
                                                <button type="button" class="matrix-tab-btn" data-group="division">
                                                    Harga Divisi
                                                </button>
                                                <button type="button" class="matrix-tab-btn" id="lf_btnPriceTypePlain"
                                                    data-group="plain">
                                                    Harga Polos
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- CARD BODY: TABEL PRICE LIST LARGE FORMAT / DISPLAY --}}
                            <div style="padding: 16px 20px;">
                                {{-- TABEL A: CETAK METERAN LARGE FORMAT --}}
                                <div class="details-digital-table-wrapper" id="lf_rollTableWrapper"
                                    style="max-height: 60vh; border-radius: 10px; border: 1px solid var(--border);">
                                    <table class="details-digital-table" id="lfPriceListTable">
                                        <thead>
                                            <tr class="details-digital-group-row">
                                                <th rowspan="2" class="details-digital-sticky details-digital-col-no"
                                                    style="font-weight: 700;">No</th>
                                                <th rowspan="2"
                                                    class="details-digital-sticky details-digital-col-material"
                                                    style="font-weight: 700;">Item Material</th>
                                                <th rowspan="2" style="font-weight: 700; text-align: center;">Ukuran Lebar</th>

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
                                                <th class="details-digital-cost" style="font-weight: 600; text-align: right;">Bahan</th>
                                                <th class="details-digital-cost" style="font-weight: 600; text-align: right;">Produksi</th>
                                                <th class="details-digital-cost" style="font-weight: 600; text-align: right;">Finishing</th>
                                                <th class="details-digital-cost" style="font-weight: 700; text-align: right;">Total Cost</th>

                                                <th class="col-price-general" style="font-weight: 700; text-align: right;">Harga Umum</th>
                                                <th class="col-price-division" style="font-weight: 700; text-align: right;">Harga Divisi</th>
                                                <th class="col-price-plain" style="font-weight: 700; text-align: right;">Harga Polos</th>
                                            </tr>
                                        </thead>
                                        <tbody id="lfPriceListBody">
                                            {{-- Rows populated via JavaScript --}}
                                        </tbody>
                                    </table>
                                </div>

                                {{-- TABEL B: PAKET PRODUK DISPLAY LARGE FORMAT --}}
                                <div class="details-digital-table-wrapper" id="lf_displayTableWrapper"
                                    style="display: none; max-height: 60vh; border-radius: 10px; border: 1px solid var(--border);">
                                    <table class="details-digital-table" id="lf_displayPriceListTable">
                                        <thead>
                                            <tr class="details-digital-group-row">
                                                <th class="details-digital-sticky details-digital-col-no"
                                                    style="font-weight: 700; width: 48px; text-align: center;">No</th>
                                                <th class="details-digital-sticky details-digital-col-material"
                                                    style="font-weight: 700; min-width: 320px;">Paket &amp; Spesifikasi Display</th>
                                                <th style="font-weight: 700; text-align: center; min-width: 140px;">Ukuran Display</th>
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
                                        <tbody id="lf_displayPriceListBody">
                                            {{-- Rows populated via JavaScript --}}
                                        </tbody>
                                    </table>
                                </div>

                                {{-- CARD FOOTER: INFO JUMLAH & PAGINATION --}}
                                <div class="matrix-card-footer"
                                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border);">
                                    <div id="lf_priceListInfo" style="font-size: 12.5px; color: var(--t-muted);">
                                        Memuat data price list...
                                    </div>
                                    <div id="lf_priceListPagination" style="display: flex; gap: 6px; align-items: center;">
                                        {{-- Pagination buttons --}}
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    {{-- PRICE LIST 3: OFFSET / BROSUR & FLAYER (PLACEHOLDER) --}}
                    {{-- =========================================================
                        PRICE LIST 3: BROSUR & FLAYER (MATRIKS SIMULASI BERTINGKAT)
                    ========================================================== --}}
                    <div id="priceListPanelOffset" class="mp-pricelist-panel" hidden>
                        <section class="card matrix-card">
                            <div class="card-head matrix-card-head">
                                <div class="matrix-head-title-wrap">
                                    <div class="matrix-head-icon">
                                        <i class="bi bi-grid-3x3-gap-fill"></i>
                                    </div>
                                    <div class="matrix-head-text">
                                        <div class="matrix-head-eyebrow-row">
                                            <span id="off_matrixHeaderTitle" class="eyebrow matrix-eyebrow">
                                                SIMULASI PRICELIST BERTINGKAT MESIN OFFSET (1 S/D 10 RIM)
                                            </span>
                                        </div>
                                        <h3 class="matrix-title" id="off_matrixMainTitle">
                                            Matriks Simulasi Harga Brosur &amp; Flayer
                                        </h3>
                                        <p id="off_matrixHeaderSub" class="matrix-subtitle">
                                            Perbandingan lengkap HPP dan harga jual rekomendasi per rim &amp; per lembar. Klik
                                            tombol <strong>"Pilih"</strong> untuk menerapkan kuantitas tersebut ke form.
                                        </p>
                                    </div>
                                </div>

                                <div class="matrix-toolbar">
                                    <div class="matrix-toolbar-row-main">
                                        <div class="matrix-search-box">
                                            <i class="bi bi-search"></i>
                                            <input type="text" id="off_matrixSearch" class="matrix-search-input"
                                                placeholder="Cari rim, lembar, harga..." autocomplete="off">
                                            <button type="button" class="matrix-search-clear" id="off_matrixSearchClear"
                                                title="Hapus pencarian">&times;</button>
                                        </div>

                                        {{-- Tab Sisi Matrix (Khusus Mode Offset) --}}
                                        <div id="off_matrixTabWrap" class="matrix-tab-container">
                                            <button type="button" class="matrix-tab-btn is-active" data-side="one_side">
                                                1 Sisi (1 Muka)
                                            </button>
                                            <button type="button" class="matrix-tab-btn" data-side="two_sides">
                                                2 Sisi (2 Muka)
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="offset-matrix-table-wrap">
                                <table class="offset-matrix-table">
                                    <thead id="off_matrixTableHead">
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
                                    <tbody id="off_matrixTableBody">
                                        <tr>
                                            <td colspan="8" style="text-align: center; padding: 28px; color: var(--t-muted);">
                                                <i class="bi bi-hourglass-split"></i> Pilih produk &amp; kertas plano untuk memuat simulasi harga...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>

                    {{-- PRICE LIST 4: KALENDER (PLACEHOLDER) --}}
                    {{-- =========================================================
                        PRICE LIST 4: KALENDER (MATRIKS SIMULASI BERTINGKAT)
                    ========================================================== --}}
                    <div id="priceListPanelCalendar" class="mp-pricelist-panel" hidden>
                        <section class="card matrix-card">
                            <div class="card-head matrix-card-head">
                                <div class="matrix-head-title-wrap">
                                    <div class="matrix-head-icon">
                                        <i class="bi bi-grid-3x3-gap-fill"></i>
                                    </div>
                                    <div class="matrix-head-text">
                                        <div class="matrix-head-eyebrow-row">
                                            <span class="eyebrow matrix-eyebrow">
                                                MATRIKS SIMULASI PRICELIST BERTINGKAT (50 S/D 5.000 PCS)
                                            </span>
                                        </div>
                                        <h3 class="matrix-title">
                                            Matriks Simulasi Harga Cetak Kalender
                                        </h3>
                                        <p class="matrix-subtitle">
                                            Perbandingan lengkap HPP dan harga jual rekomendasi per tier kuantitas (Digital A3+ vs Offset). Klik
                                            <strong>"Pilih"</strong> untuk menerapkan kuantitas tersebut ke form.
                                        </p>
                                    </div>
                                </div>

                                <div class="matrix-toolbar">
                                    <div class="matrix-toolbar-row-main">
                                        <div class="matrix-search-box">
                                            <i class="bi bi-search"></i>
                                            <input type="text" id="cal_matrixSearch" class="matrix-search-input"
                                                placeholder="Cari qty, mesin, harga..." autocomplete="off">
                                            <button type="button" class="matrix-search-clear" id="cal_matrixSearchClear"
                                                title="Hapus pencarian">&times;</button>
                                        </div>

                                        <button type="button" class="btn-copy-matrix" id="cal_btnCopyMatrixWa">
                                            <i class="bi bi-whatsapp"></i>
                                            <span id="cal_btnCopyMatrixWaText">Salin Daftar Harga (WA)</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="offset-matrix-table-wrap">
                                <table class="offset-matrix-table">
                                    <thead>
                                        <tr>
                                            <th>Qty (Pcs)</th>
                                            <th>Rute Mesin Rekomendasi</th>
                                            <th>Total HPP</th>
                                            <th>HPP / Pcs</th>
                                            <th class="col-highlight">Harga Jual / Pcs</th>
                                            <th class="col-highlight">Total Penawaran</th>
                                            <th style="text-align: center;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cal_matrixTableBody">
                                        <tr>
                                            <td colspan="7" style="text-align: center; padding: 28px; color: var(--t-muted);">
                                                <i class="bi bi-hourglass-split"></i> Memuat simulasi matriks harga kalender...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>

                    {{-- PRICE LIST 5: MERCHANDISE (PLACEHOLDER) --}}
                    <div id="priceListPanelMerchandise" class="mp-pricelist-panel" hidden>
                        <section class="card matrix-card">
                            <div class="card-head matrix-card-head">
                                <div class="matrix-head-title-wrap">
                                    <div class="matrix-head-icon">
                                        <i class="bi bi-grid-3x3-gap-fill"></i>
                                    </div>
                                    <div class="matrix-head-text">
                                        <div class="matrix-head-eyebrow-row">
                                            <span class="eyebrow matrix-eyebrow">
                                                TABEL DAFTAR HARGA &amp; PRICELIST RESMI
                                            </span>
                                            <span id="merch_matrixCategoryIndicatorBadge" class="badge matrix-cat-badge">
                                                Lanyard (24 Data)
                                            </span>
                                        </div>
                                        <h3 id="merch_matrixHeaderTitle" class="matrix-title">
                                            Daftar Harga Tali Lanyard &amp; ID Card
                                        </h3>
                                        <p id="merch_matrixHeaderSub" class="matrix-subtitle">
                                            Tabel interaktif harga resmi. Klik <strong>"Pilih"</strong> pada baris tabel untuk
                                            langsung menerapkan spesifikasi ke formulir estimasi di atas.
                                        </p>
                                    </div>
                                </div>

                                <div class="matrix-toolbar">
                                    <div class="matrix-toolbar-row-main">
                                        <div class="matrix-search-box">
                                            <i class="bi bi-search"></i>
                                            <input type="text" id="merch_matrixSearch" class="matrix-search-input"
                                                placeholder="Cari varian, ketebalan, harga..." autocomplete="off">
                                            <button type="button" class="matrix-search-clear" id="merch_matrixSearchClear"
                                                title="Hapus pencarian">&times;</button>
                                        </div>

                                        <div class="matrix-filter-group matrix-pagesize-group">
                                            <label for="merch_matrixPageSize" class="matrix-filter-label">
                                                Baris:
                                            </label>
                                            <div class="toolbar-select2-wrap matrix-pagesize-select-wrap">
                                                <select id="merch_matrixPageSize" class="select select2" style="width: 100%;">
                                                    <option value="5">5 / hal</option>
                                                    <option value="10" selected>10 / hal</option>
                                                    <option value="25">25 / hal</option>
                                                    <option value="all">Semua</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div style="padding: 16px 20px;">
                                <div class="merch-matrix-table-wrap"
                                    style="border-radius: 10px; border: 1px solid var(--border);">
                                    <table class="merch-matrix-table" id="merchMatrixTable">
                                        <thead id="merchMatrixTableHead"></thead>
                                        <tbody id="merchMatrixTableBody"></tbody>
                                    </table>
                                </div>

                                <div class="matrix-card-footer"
                                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border);">
                                    <div id="merch_matrixPageInfo" style="font-size: 12.5px; color: var(--t-muted);">
                                        Menampilkan 0 dari 0 data
                                    </div>
                                    <div id="merch_matrixPagination" style="display: flex; gap: 6px; align-items: center;">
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
        MODAL PREVIEW LAYOUT LEMBAR A3+ (CANVAS SLIDER & VERTIKAL)
    ========================================================== --}}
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
                    <div style="padding: 12px; background: #e2e8f0; border: 1px solid var(--border); border-radius: 10px;">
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
        MODAL PREVIEW LAYOUT ROLL LARGE FORMAT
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
                        <button type="button" id="btnLfLayoutPreviewPrev" disabled>
                            <i class="bi bi-chevron-left"></i> Baris sebelumnya
                        </button>
                        <strong id="lfLayoutPreviewRowLabel" class="lf-layout-preview-row-count"
                            aria-live="polite">Baris 1 dari 1</strong>
                        <button type="button" id="btnLfLayoutPreviewNext" disabled>
                            Baris berikutnya <i class="bi bi-chevron-right"></i>
                        </button>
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
        MODAL PREVIEW LAYOUT CETAK BROSUR (OFFSET & DIGITAL SVG)
    ========================================================== --}}
    <div class="modal-overlay" id="modalOffsetLayoutPreview" aria-hidden="true">
        <div class="modal modal-content-custom offset-layout-modal" role="dialog" aria-modal="true">
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">ILUSTRASI TEKNIS</span>
                    <h3 class="modal-title-custom">Preview Layout Cetak Brosur</h3>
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
        MODAL 1: PREVIEW & CETAK SURAT PENAWARAN MULTI-PRODUK
    ========================================================== --}}
    <div class="modal-overlay" id="modalMpQuotation" aria-hidden="true">
        <div class="modal modal-content-custom" style="max-width: 780px;" role="dialog" aria-modal="true">
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">PREVIEW PENAWARAN HARGA</span>
                    <h3 class="modal-title-custom">Surat Penawaran Multi-Produk</h3>
                </div>
                <button type="button" id="btnCloseMpQuotation" class="modal-close-btn" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div id="printableMpArea" style="padding: 24px; overflow-y: auto; flex: 1;">
                <div class="printable-header">
                    <div>
                        <h2 class="printable-company-name">CIPTA GRAFIKA</h2>
                        <div style="font-size: 12px; color: var(--t-muted);">Printing Management System &middot; Penawaran Harga Multi-Produk</div>
                    </div>
                    <div style="text-align: right; font-size: 12px; color: var(--t-muted);">
                        <div>Tanggal: <strong id="mpModalQuoteDate">{{ date('d/m/Y') }}</strong></div>
                        <div>Berlaku s/d: <strong id="mpModalQuoteExpired">{{ date('d/m/Y', strtotime('+30 days')) }}</strong></div>
                        <div>Syarat Bayar: <strong id="mpModalQuoteTerms">Cash / Tunai</strong></div>
                    </div>
                </div>

                <div class="printable-info-grid">
                    <div class="printable-info-box">
                        <div style="font-weight: 700; color: var(--t-base); margin-bottom: 4px;">INFORMASI PELANGGAN:</div>
                        <div>Nama: <strong id="mpModalCustName">-</strong></div>
                        <div>Telepon / WA: <strong id="mpModalCustPhone">-</strong></div>
                        <div>Cabang: <strong id="mpModalLocation">-</strong></div>
                        <div id="mpModalNotesWrap" style="display: none; margin-top: 4px; padding-top: 4px; border-top: 1px dashed var(--border);">
                            Catatan: <strong id="mpModalCustNotes">-</strong>
                        </div>
                    </div>
                    <div class="printable-info-box">
                        <div style="font-weight: 700; color: var(--t-base); margin-bottom: 4px;">RINGKASAN PENAWARAN:</div>
                        <div>Sales PIC: <strong id="mpModalSalesName">-</strong></div>
                        <div>Profil Harga: <strong id="mpModalPriceType">Harga Umum</strong></div>
                        <div>Total Baris Item: <strong id="mpModalItemCount">1 Item</strong></div>
                    </div>
                </div>

                <div class="modal-table-scroll">
                    <table class="printable-table">
                        <thead>
                            <tr>
                                <th style="width: 36px;">No</th>
                                <th style="text-align: left;">Produk &amp; Spesifikasi</th>
                                <th style="text-align: center;">Qty / Satuan</th>
                                <th style="text-align: right;">Harga Satuan</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="mpModalQuoteTableBody"></tbody>
                        <tfoot>
                            <tr id="mpModalSubtotalRow" style="display: none;">
                                <th colspan="4" style="text-align: right; color: var(--t-muted); font-weight: 600;">Subtotal Penawaran:</th>
                                <th id="mpModalSubtotalVal" style="text-align: right; font-weight: 700;">Rp 0,00</th>
                            </tr>
                            <tr id="mpModalDiscountRow" style="display: none;">
                                <th colspan="4" style="text-align: right; color: #ef4444; font-weight: 600;">Potongan Diskon (<span id="mpModalDiscountLabel">-</span>):</th>
                                <th id="mpModalDiscountVal" style="text-align: right; color: #ef4444; font-weight: 700;">- Rp 0,00</th>
                            </tr>
                            <tr id="mpModalTaxRow" style="display: none;">
                                <th colspan="4" style="text-align: right; color: #60a5fa; font-weight: 600;">PPN (11%):</th>
                                <th id="mpModalTaxVal" style="text-align: right; color: #60a5fa; font-weight: 700;">+ Rp 0,00</th>
                            </tr>
                            <tr>
                                <th colspan="4" style="text-align: right; text-transform: uppercase;">TOTAL HARGA PENAWARAN:</th>
                                <th id="mpModalGrandTotal" style="text-align: right; font-weight: 800; color: var(--primary); font-size: 1.15rem;">Rp 0,00</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div style="font-size: 11px; color: var(--t-muted); border-top: 1px dashed var(--border); padding-top: 10px;">
                    * Penawaran ini berlaku hingga tanggal <strong id="mpModalExpiredNotice">{{ date('d/m/Y', strtotime('+30 days')) }}</strong>. Harga sudah termasuk proses produksi dan finishing sesuai rincian di atas.
                </div>
            </div>

            <div class="modal-foot-custom">
                <button type="button" id="btnCancelMpQuotation" class="btn btn-secondary-custom">Tutup</button>
                <button type="button" id="btnModalMpCopyWa"
                    style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; border: 1px solid #22c55e; background: rgba(34, 197, 94, 0.12); color: #22c55e; font-size: 13px; font-weight: 600; cursor: pointer;">
                    <i class="bi bi-whatsapp"></i> Salin WhatsApp
                </button>
                <button type="button" id="btnPrintMpQuotation" class="btn btn--primary" style="display: flex; align-items: center; gap: 6px;">
                    <i class="bi bi-printer-fill"></i> Cetak Dokumen
                </button>
            </div>
        </div>
    </div>

    {{-- =========================================================
        MODAL 2: DETAIL RINCIAN ESTIMASI (HPP & PROFITABILITAS)
    ========================================================== --}}
    <div class="modal-overlay" id="modalMpTechnical" aria-hidden="true">
        <div class="modal modal-content-custom" style="max-width: 840px;" role="dialog" aria-modal="true">
            <div class="modal-head-custom">
                <div>
                    <span class="eyebrow" style="color: var(--primary); font-weight: 700;">ANALISA BIAYA &amp; MARGIN</span>
                    <h3 class="modal-title-custom">Detail Rincian Estimasi Multi-Produk</h3>
                </div>
                <button type="button" id="btnCloseMpTechnical" class="modal-close-btn" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div style="padding: 24px; overflow-y: auto; flex: 1;">
                <div class="modal-table-scroll">
                    <table class="printable-table">
                        <thead>
                            <tr>
                                <th style="width: 36px;">No</th>
                                <th style="text-align: left;">Kategori &amp; Item Produk</th>
                                <th style="text-align: center;">Qty</th>
                                <th style="text-align: right;">Total HPP</th>
                                <th style="text-align: right;">Subtotal Jual</th>
                                <th style="text-align: right;">Profit</th>
                            </tr>
                        </thead>
                        <tbody id="mpTechTableBody"></tbody>
                    </table>
                </div>

                <div class="tech-kpi-grid">
                    <div class="tech-kpi-card">
                        <span class="tech-kpi-label">Total HPP Produksi</span>
                        <span class="tech-kpi-val" id="mpTechKpiHpp">Rp 0</span>
                    </div>
                    <div class="tech-kpi-card" style="border-color: rgba(37, 99, 235, 0.35);">
                        <span class="tech-kpi-label" style="color: var(--primary);">Grand Total Penawaran</span>
                        <span class="tech-kpi-val" id="mpTechKpiGrand" style="color: var(--primary);">Rp 0</span>
                    </div>
                    <div class="tech-kpi-card" style="border-color: rgba(16, 185, 129, 0.35);">
                        <span class="tech-kpi-label" style="color: #10b981;">Estimasi Profit</span>
                        <span class="tech-kpi-val" id="mpTechKpiProfit" style="color: #10b981;">Rp 0</span>
                    </div>
                    <div class="tech-kpi-card">
                        <span class="tech-kpi-label">Margin / Markup</span>
                        <span class="tech-kpi-val" style="font-size: 14px;">
                            <span id="mpTechKpiMargin">0%</span>
                            <small style="color: var(--t-muted); font-weight: 500;">(Markup <span id="mpTechKpiMarkup">0%</span>)</small>
                        </span>
                    </div>
                </div>
            </div>

            <div class="modal-foot-custom">
                <button type="button" id="btnCancelMpTechnical" class="btn btn-secondary-custom">Tutup</button>
            </div>
        </div>
    </div>

    {{-- =========================================================
        MODAL 3: KONFIRMASI PENGIRIMAN KE CETAKIA
    ========================================================== --}}
    <div class="modal-overlay" id="modalCetakiaConfirm" aria-hidden="true">
        <div class="modal modal-content-custom" style="max-width: 540px; border-radius: 16px; overflow: hidden; padding: 0;">
            <div style="background: linear-gradient(135deg, #1e3a8a 0%, #0284c7 100%); color: #fff; padding: 18px 22px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(255, 255, 255, 0.18); display: flex; align-items: center; justify-content: center; font-size: 20px;">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                        </div>
                        <div>
                            <span class="badge" style="background: rgba(255, 255, 255, 0.2); color: #fff; font-size: 10.5px; font-weight: 700;">
                                CETAKIA &middot; MULTI-PRODUK
                            </span>
                            <h3 style="margin: 2px 0 0; font-size: 16.5px; font-weight: 700; color: #fff;">Konfirmasi Kirim Penawaran</h3>
                        </div>
                    </div>
                    <button type="button" id="btnCloseConfirmModal" class="btn-modal-close-confirm" aria-label="Tutup"
                        style="background: transparent; border: none; color: #fff; font-size: 18px; cursor: pointer;">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            <div style="padding: 20px 22px; background: var(--bg-card); overflow-y: auto; flex: 1;">
                <p style="margin: 0 0 12px; font-size: 12.5px; color: var(--t-muted);">
                    Data penawaran gabungan akan dikirim dan dicatat sebagai draf resmi di sistem Cetakia:
                </p>

                <div style="background: var(--bg-muted); border: 1px solid var(--border); border-radius: 12px; padding: 14px; margin-bottom: 14px;">
                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 12.5px;">
                        <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed var(--border); padding-bottom: 8px;">
                            <span style="color: var(--t-muted);">Pelanggan:</span>
                            <strong id="confirmCustomerName">-</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed var(--border); padding-bottom: 8px;">
                            <span style="color: var(--t-muted);">Sales PIC:</span>
                            <strong id="confirmSalesName">-</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px dashed var(--border); padding-bottom: 8px; gap: 10px;">
                            <span style="color: var(--t-muted);">Rincian Item:</span>
                            <div id="confirmItemDesc" style="font-weight: 600; text-align: right; flex: 1;">-</div>
                        </div>
                        <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed var(--border); padding-bottom: 8px;">
                            <span style="color: var(--t-muted);">Syarat Pembayaran:</span>
                            <span id="confirmTermsText" class="badge" style="background: var(--bg-card); border: 1px solid var(--border);">Cash / Tunai</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed var(--border); padding-bottom: 8px;">
                            <span style="color: var(--t-muted);">Subtotal:</span>
                            <strong id="confirmSubtotalVal">Rp 0,00</strong>
                        </div>
                        <div id="confirmDiscountRow" style="display: none; justify-content: space-between; border-bottom: 1px dashed var(--border); padding-bottom: 8px;">
                            <span style="color: #ef4444; font-weight: 600;">Diskon (<span id="confirmDiscountLabel">-</span>):</span>
                            <strong id="confirmDiscountVal" style="color: #ef4444;">- Rp 0,00</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed var(--border); padding-bottom: 8px;">
                            <span style="color: var(--t-muted);">PPN (11%):</span>
                            <span id="confirmTaxText" style="font-weight: 600;">Non-PPN (0%)</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-top: 4px;">
                            <span style="font-weight: 700; font-size: 13.5px;">Grand Total Penawaran:</span>
                            <strong id="confirmGrandTotal" style="font-size: 17px; color: #10b981; font-weight: 800;">Rp 0,00</strong>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="button" id="btnCancelConfirmModal" class="btn"
                        style="flex: 1; padding: 11px 16px; font-size: 13px; font-weight: 600; background: var(--bg-muted); color: var(--t-base); border: 1.5px solid var(--border); border-radius: 10px; cursor: pointer;">
                        <i class="bi bi-arrow-left"></i> Periksa Lagi
                    </button>
                    <button type="button" id="btnExecuteSendToCetakia" class="btn"
                        style="flex: 1.4; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; font-size: 13.5px; font-weight: 700; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; border: none; border-radius: 10px; cursor: pointer;">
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
    <div class="modal-overlay" id="modalCetakiaSuccess" aria-hidden="true">
        <div class="modal modal-content-custom" style="max-width: 500px; text-align: center; padding: 0; overflow: hidden; border-radius: 14px;">
            <div style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; padding: 26px 24px 20px;">
                <div style="width: 54px; height: 54px; background: rgba(255, 255, 255, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-size: 26px;">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h3 style="margin: 0 0 4px; font-size: 18.5px; font-weight: 700; color: #fff;">Quotation Berhasil Terkirim!</h3>
                <p style="margin: 0; font-size: 12.5px; opacity: 0.9;">Penawaran multi-produk telah resmi tercatat di sistem Cetakia.</p>
            </div>

            <div style="padding: 22px; text-align: left;">
                <div style="background: var(--bg-muted); border: 1px solid var(--border); border-radius: 10px; padding: 14px; margin-bottom: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span style="font-size: 12px; color: var(--t-muted);">Nomor Transaksi Resmi:</span>
                        <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #059669; font-weight: 700; font-size: 11px;">201 Created</span>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <strong id="cetakiaSuccessCode" style="font-size: 16.5px; letter-spacing: 0.5px; font-family: monospace;">-</strong>
                        <button type="button" id="btnCopyCetakiaCode" class="btn btn--sm btn--ghost"
                            style="padding: 4px 10px; font-size: 12px; border: 1px solid var(--border); border-radius: 6px; cursor: pointer;">
                            <i class="bi bi-copy"></i> Salin
                        </button>
                    </div>
                    <div id="wrapLocalEstimationCode"
                        style="display: none; justify-content: space-between; align-items: center; margin-top: 8px; padding-top: 8px; border-top: 1px dashed var(--border);">
                        <span style="font-size: 12px; color: var(--t-muted);">Kode Estimasi Lokal:</span>
                        <strong id="cetakiaSuccessLocalCode" style="font-size: 13px; font-family: monospace; color: var(--primary);">-</strong>
                    </div>
                </div>

                <div style="font-size: 13px; display: flex; flex-direction: column; gap: 7px; margin-bottom: 18px;">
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

                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <a href="{{ route('admin_estimations') }}" class="btn"
                        style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 16px; font-size: 13px; font-weight: 600; background: var(--bg-hover); color: var(--t-base); border: 1px solid var(--border); border-radius: 10px; text-decoration: none;">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Buka Riwayat Penawaran</span>
                    </a>
                    <button type="button" id="btnCloseCetakiaModal" class="btn"
                        style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 16px; font-size: 13.5px; font-weight: 700; background: var(--primary); color: #fff; border: none; border-radius: 10px; cursor: pointer;">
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
        // =====================================================================
        // GLOBAL STATE & HELPERS UNTUK MULTI-PRODUK
        // =====================================================================
        window.mpEstimatorState = window.mpEstimatorState || {
            activeTab: 'a3plus',
            a3plus: {
                lastResult: null
            },
            largeFormat: {
                lastResult: null
            },
            offset: {
                lastResult: null
            },
            calendar: {
                lastResult: null
            },
            merchandise: {
                lastResult: null
            }
        };

        function mpFormatRupiah(num) {
            const n = Number(num) || 0;
            return 'Rp ' + n.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function addDaysToYmd(baseYmd, daysToAdd) {
            const parts = (baseYmd || '').split('-');
            let dateObj;
            if (parts.length === 3) {
                dateObj = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
            } else {
                dateObj = new Date();
            }
            dateObj.setDate(dateObj.getDate() + (parseInt(daysToAdd, 10) || 0));
            const yyyy = dateObj.getFullYear();
            const mm = String(dateObj.getMonth() + 1).padStart(2, '0');
            const dd = String(dateObj.getDate()).padStart(2, '0');
            return `${yyyy}-${mm}-${dd}`;
        }

        window.getMultiProductCustomerContext = function() {
            const custId = $('#customer_id').val() || '';
            const selectedOpt = $('#customer_id').find('option:selected');
            const custName = (
                document.getElementById('customer_name')?.value ||
                selectedOpt.data('name') ||
                (custId ? selectedOpt.text() : '') ||
                ''
            ).trim();

            return {
                location_id: $('#location_id').val() || null,
                location_name: $('#location_id option:selected').text().trim() || '-',
                price_type: $('#price_type').val() || 'general',
                user_id: $('#cetakia_user_id').val() || '',
                sales_name: $('#cetakia_user_id option:selected').text().trim() || '-',
                terms: parseInt($('#cetakia_terms').val() || '0', 10),
                terms_label: $('#cetakia_terms option:selected').text().trim() || 'Cash / Tunai (0 Hari)',
                customer_id: custId,
                customer_name: custName,
                customer_phone: ($('#customer_phone').val() || '').trim(),
                bill_to: ($('#bill_to').val() || '').trim(),
                ship_to: ($('#ship_to').val() || '').trim(),
                quotation_date: $('#quotation_date').val() || new Date().toISOString().split('T')[0],
                quotation_expired: $('#quotation_expired').val() || addDaysToYmd(null, 30),
                customer_notes: ($('#customer_notes').val() || '').trim(),
            };
        };

        document.addEventListener('DOMContentLoaded', function() {
            // =================================================================
            // 1. NAVIGASI TAB LINTAS PRODUK (SINKRON FORM + PRICE LIST BAWAH)
            // =================================================================
            const tabButtons = document.querySelectorAll('.mp-tab-btn');
            const tabPanels = {
                'a3plus': document.getElementById('panelA3Plus'),
                'large-format': document.getElementById('panelLargeFormat'),
                'offset': document.getElementById('panelOffset'),
                'calendar': document.getElementById('panelCalendar'),
                'merchandise': document.getElementById('panelMerchandise'),
            };
            const priceListPanels = {
                'a3plus': document.getElementById('priceListPanelA3Plus'),
                'large-format': document.getElementById('priceListPanelLargeFormat'),
                'offset': document.getElementById('priceListPanelOffset'),
                'calendar': document.getElementById('priceListPanelCalendar'),
                'merchandise': document.getElementById('priceListPanelMerchandise'),
            };

            tabButtons.forEach((btn) => {
                btn.addEventListener('click', function() {
                    const targetKey = this.getAttribute('data-tab');
                    window.mpEstimatorState.activeTab = targetKey;

                    tabButtons.forEach((b) => {
                        const isActive = b === this;
                        b.classList.toggle('active', isActive);
                        b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    });

                    Object.entries(tabPanels).forEach(([key, panel]) => {
                        if (!panel) return;
                        const isTarget = key === targetKey;
                        panel.classList.toggle('active', isTarget);
                        panel.hidden = !isTarget;
                    });

                    Object.entries(priceListPanels).forEach(([key, plPanel]) => {
                        if (!plPanel) return;
                        const isTarget = key === targetKey;
                        plPanel.classList.toggle('active', isTarget);
                        plPanel.hidden = !isTarget;
                    });
                });
            });

            // =================================================================
            // 2. INISIALISASI SELECT2 & BAGIAN 1 (PELANGGAN & LOKASI GLOBAL)
            // =================================================================
            if (typeof $ !== 'undefined' && $.fn.select2) {
                $('.select2').not('#customer_id').select2({
                    width: '100%',
                    placeholder: 'Pilih...'
                });

                if (typeof initCetakiaCustomerSelect2 === 'function') {
                    initCetakiaCustomerSelect2('#customer_id');
                }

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
                        if (cNameInput) cNameInput.value = custName;

                        const rawPhone = (sel.data('phone') || '').toString().trim();
                        if (rawPhone && !$('#customer_phone').val().trim()) {
                            $('#customer_phone').val(rawPhone);
                        }

                        const rawBillTo = (sel.data('bill-to') || '').toString().trim();
                        const rawShipTo = (sel.data('ship-to') || '').toString().trim();
                        const finalBillTo = rawBillTo || custName;
                        const finalShipTo = rawShipTo || finalBillTo;

                        $('#bill_to').val(finalBillTo);
                        $('#ship_to').val(finalShipTo);
                    }
                });

                $('#location_id, #price_type').on('change', function() {
                    document.dispatchEvent(new CustomEvent('mp:context-changed', {
                        detail: {
                            location_id: $('#location_id').val(),
                            price_type: $('#price_type').val()
                        }
                    }));
                });

                $('#btn_copy_bill_to_mp').on('click', function(e) {
                    e.preventDefault();
                    $('#ship_to').val($('#bill_to').val());

                    const btn = $(this);
                    const origHtml = btn.html();
                    btn.html('<i class="bi bi-check2"></i> Tersalin');
                    setTimeout(() => btn.html(origHtml), 1400);
                });

                $('.btn-expire-preset-mp').on('click', function(e) {
                    e.preventDefault();
                    $('.btn-expire-preset-mp').removeClass('active');
                    $(this).addClass('active');

                    const days = parseInt($(this).data('days'), 10) || 30;
                    const baseDateVal = $('#quotation_date').val() || addDaysToYmd(null, 0);
                    $('#quotation_expired').val(addDaysToYmd(baseDateVal, days));
                });

                $('#quotation_date').on('change', function() {
                    const qDate = $(this).val();
                    const expDate = $('#quotation_expired').val();
                    if (qDate && (!expDate || expDate < qDate)) {
                        $('#quotation_expired').val(addDaysToYmd(qDate, 30));
                        $('.btn-expire-preset-mp').removeClass('active');
                        $('.btn-expire-preset-mp[data-days="30"]').addClass('active');
                    }
                });

                $('#quotation_expired').on('input change', function() {
                    $('.btn-expire-preset-mp').removeClass('active');
                });
            }

            // =================================================================
            // 3. MODUL DIGITAL PRINT A3+ (FORM, IMPOSISI, PREVIEW & PRICE LIST)
            // =================================================================
            (function initA3PlusModule() {
                const form = document.getElementById('a3PlusEstimationForm');
                if (!form) return;

                const locationSelect = $('#location_id');
                const priceTypeSelect = $('#price_type');
                const categorySelect = $('#a3_category_id');
                const printColorSelect = $('#a3_print_color');
                const materialSelect = $('#a3_material_id');
                const printSideSelect = $('#a3_print_side');
                const modeSelect = $('#a3_production_mode');
                const cuttingSelect = $('#a3_cutting_type');
                const laminationSelect = $('#a3_lamination_type');

                const layoutFields = document.getElementById('a3_layoutFieldsContainer');
                const directFields = document.getElementById('a3_directSheetFieldsContainer');
                const lengthInput = document.getElementById('a3_length');
                const widthInput = document.getElementById('a3_width');
                const qtyInput = document.getElementById('a3_qty');
                const sheetQtyInput = document.getElementById('a3_sheet_qty');
                const displayQtyInput = document.getElementById('a3_display_qty');
                const layoutSizeRows = document.getElementById('a3_layoutSizeRows');
                const addSizeRowButton = document.getElementById('a3_btnAddSizeRow');

                const layoutUpCountEl = document.getElementById('a3_layoutUpCount');
                const layoutTotalSheetsEl = document.getElementById('a3_layoutTotalSheets');
                const impositionNotesEl = document.getElementById('a3_impositionNotes');
                const potongOverrideWrap = document.getElementById('a3_potongOverrideContainer');
                const cuttingMasterInfo = document.getElementById('a3_cuttingMasterInfo');

                const materialMasterInfo = document.getElementById('a3_materialMasterInfo');
                const infoPaperCost = document.getElementById('a3_infoPaperCost');
                const infoSingleCost = document.getElementById('a3_infoSingleCost');
                const infoDoubleCost = document.getElementById('a3_infoDoubleCost');
                const materialHelp = document.getElementById('a3_materialHelp');
                const displayPackageSummary = document.getElementById('a3_displayPackageSummary');
                const displayQtyHelp = document.getElementById('a3_displayQtyHelp');

                const laminationMasterInfo = document.getElementById('a3_laminationMasterInfo');
                const infoLaminationCost = document.getElementById('a3_infoLaminationCost');

                const addCompBtn = document.getElementById('a3_addAdditionalComponentButton');
                const compContainer = document.getElementById('a3_additionalComponentsContainer');
                const btnResetForm = document.getElementById('a3_btnResetForm');
                const statusTextEl = document.getElementById('a3_realtimeStatusText');

                let isDisplayCategory = false;
                let compIdx = 0;
                let calcDebounceTimer = null;
                let isCalculating = false;

                function setTxt(id, val) {
                    const el = document.getElementById(id);
                    if (el) el.textContent = val;
                }

                function updateA3StatusBadge(text) {
                    if (statusTextEl) statusTextEl.textContent = text;
                }

                // -------------------------------------------------------------
                // A. MULTI-SIZE ROWS & IMPOSITION
                // -------------------------------------------------------------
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

                    addSizeRowButton.style.display = isLayoutActive ? 'inline-flex' : 'none';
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
                    if (event.target.matches('[data-size-length], [data-size-width], [data-size-qty], #a3_length, #a3_width, #a3_qty')) {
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

                addSizeRowButton.addEventListener('click', addLayoutSizeRow);

                const SHEET_PRINTABLE_L = 47.5;
                const SHEET_PRINTABLE_W = 31.5;
                const IMPOSITION_EPSILON = 1e-9;

                function getSelectedCuttingGapInfo() {
                    const selectEl = cuttingSelect && cuttingSelect.length ? cuttingSelect[0] : null;
                    if (!selectEl) return { gapCm: 0, gapMm: 0, label: 'Tanpa Cutting' };

                    const val = String(cuttingSelect.val() || 'none').toLowerCase().trim();
                    const selectedOpt = selectEl.options[selectEl.selectedIndex];
                    const rawLabel = selectedOpt
                        ? (selectedOpt.getAttribute('data-cutting-label') || selectedOpt.textContent || '').trim()
                        : '';

                    let gapCm = 0;
                    if (selectedOpt && selectedOpt.hasAttribute('data-gap-cm')) {
                        const parsed = parseFloat(selectedOpt.getAttribute('data-gap-cm'));
                        gapCm = Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
                    } else if (val === 'none' || val === 'potong' || val === '') {
                        gapCm = 0;
                    } else {
                        const lowerText = `${val} ${rawLabel}`.toLowerCase();
                        if (lowerText.includes('die')) gapCm = 0.5;
                        else if (lowerText.includes('kiss')) gapCm = 0.2;
                    }

                    return { gapCm, gapMm: Math.round(gapCm * 10), label: rawLabel || 'Cutting' };
                }

                function fitAxisWithGap(printableAxis, pieceDim, gapCm) {
                    if (pieceDim <= 0 || pieceDim > printableAxis + IMPOSITION_EPSILON) return 0;
                    return Math.max(0, Math.floor(((printableAxis + gapCm) / (pieceDim + gapCm)) + IMPOSITION_EPSILON));
                }

                function updateImpositionCalculation() {
                    const sizeRows = getLayoutSizeRows();
                    const gapInfo = getSelectedCuttingGapInfo();

                    if (impositionNotesEl) {
                        impositionNotesEl.textContent = gapInfo.gapMm > 0
                            ? `Dihitung otomatis berdasarkan area cetak A3+ (31.5 × 47.5 cm) + jarak antar pcs ${gapInfo.gapMm} mm (${gapInfo.label}).`
                            : 'Dihitung otomatis berdasarkan ukuran lembar A3+ (31.5 × 47.5 cm area cetak).';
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
                    const qty = parseInt(qtyInput.value, 10) || 0;

                    if (l > 0 && w > 0) {
                        const upNormal = fitAxisWithGap(SHEET_PRINTABLE_L, l, gapInfo.gapCm) * fitAxisWithGap(SHEET_PRINTABLE_W, w, gapInfo.gapCm);
                        const upRotated = fitAxisWithGap(SHEET_PRINTABLE_L, w, gapInfo.gapCm) * fitAxisWithGap(SHEET_PRINTABLE_W, l, gapInfo.gapCm);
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

                // -------------------------------------------------------------
                // B. CANVAS LAYOUT PREVIEW (THUMBNAIL & MODAL SLIDER/VERTIKAL)
                // -------------------------------------------------------------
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
                const layoutPreviewCloseButtons = document.querySelectorAll('[data-close-a3-layout-preview]');

                let a3LayoutPreviewVersion = 0;
                let activeA3LayoutPreviewData = null;
                let activeA3LayoutPreviewPage = 0;
                let a3LayoutPreviewMode = 'slider';
                let verticalPreviewLoadedCount = 0;
                let verticalPreviewScrollHandler = null;
                let verticalPreviewObserver = null;
                const verticalPreviewBatchSize = 12;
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
                    if (!resultData || !Array.isArray(resultData.layout_preview_sheets) || resultData.layout_preview_sheets.length === 0) {
                        return 1;
                    }
                    return resultData.layout_preview_sheets.reduce(function(total, sheet) {
                        return total + Math.max(1, Number(sheet.repeat_count) || 1);
                    }, 0);
                }

                function getA3LayoutPreviewPage(resultData, pageIndex) {
                    const sheetPatterns = resultData && Array.isArray(resultData.layout_preview_sheets)
                        ? resultData.layout_preview_sheets : [];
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
                            const color = a3LayoutPreviewColors[Number(item.index) % a3LayoutPreviewColors.length];
                            const swatch = document.createElement('span');
                            swatch.setAttribute('aria-hidden', 'true');
                            swatch.style.cssText = `width: 12px; height: 12px; border-radius: 3px; background: ${color};`;
                            const label = document.createElement('span');
                            label.textContent = `Ukuran ${Number(item.index) + 1}: ${Number(item.length).toLocaleString('id-ID')} × ${Number(item.width).toLocaleString('id-ID')} cm · ${Number(item.qty).toLocaleString('id-ID')} pcs`;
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
                    count.textContent = `${getA3LayoutPreviewItemCount(page.items).toLocaleString('id-ID')} pcs pada lembar ini`;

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
                                    const page = getA3LayoutPreviewPage(activeA3LayoutPreviewData, pageIndex);
                                    if (!page) return;
                                    const canvas = document.createElement('canvas');
                                    canvas.width = 900;
                                    canvas.height = 600;
                                    canvas.setAttribute('aria-hidden', 'true');
                                    if (drawA3LayoutCanvas(canvas, page.layout)) image.appendChild(canvas);
                                } else if (existingCanvas) {
                                    existingCanvas.remove();
                                }
                            });
                        }, { root: layoutPreviewContent, rootMargin: '500px 0px' });
                    }

                    loadNextA3VerticalPreviewBatch();
                    verticalPreviewScrollHandler = function() {
                        const nearBottom = layoutPreviewContent.scrollTop + layoutPreviewContent.clientHeight >= layoutPreviewContent.scrollHeight - 500;
                        if (nearBottom && verticalPreviewLoadedCount < getA3LayoutPreviewPageCount(activeA3LayoutPreviewData)) {
                            loadNextA3VerticalPreviewBatch();
                        }
                    };
                    layoutPreviewContent.addEventListener('scroll', verticalPreviewScrollHandler, { passive: true });
                    if (layoutPreviewContent.scrollHeight <= layoutPreviewContent.clientHeight + 20) {
                        verticalPreviewScrollHandler();
                    }
                }

                function setA3LayoutPreviewMode(mode) {
                    a3LayoutPreviewMode = mode === 'vertical' ? 'vertical' : 'slider';
                    layoutPreviewModeButtons.forEach(function(button) {
                        button.setAttribute('aria-pressed', String(button.dataset.a3PreviewMode === a3LayoutPreviewMode));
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
                        const note = firstPage && firstPage.preview_truncated
                            ? `Preview lembar dibatasi maksimal 500 potongan; jumlah produksi tetap menggunakan seluruh kuantitas. Celah cutting: ${gapMm} mm.`
                            : `Area cetak efektif 47,5 × 31,5 cm · Celah cutting: ${gapMm} mm · Semua lembar dapat ditelusuri dengan scroll.`;
                        setTxt('a3LayoutPreviewFootnote', note);
                        setTxt(
                            'a3LayoutPreviewSummary',
                            resultData
                                ? `Menampilkan preview ${pageCount.toLocaleString('id-ID')} lembar secara vertikal · Total kebutuhan ${Number(resultData.total_sheets || 0).toLocaleString('id-ID')} lembar A3+.`
                                : 'Belum ada hasil layout.'
                        );
                        return;
                    }
                    const page = getA3LayoutPreviewPage(resultData, activeA3LayoutPreviewPage);
                    const pageIsValid = Boolean(page && drawA3LayoutCanvas(layoutPreviewLarge, page.layout));
                    if (!pageIsValid) drawA3LayoutCanvas(layoutPreviewLarge, []);

                    layoutPreviewNavigation.style.display = pageCount > 1 && a3LayoutPreviewMode === 'slider' ? 'flex' : 'none';
                    layoutPreviewPageLabel.textContent = `Lembar ${pageNumber} dari ${pageCount}`;
                    layoutPreviewPreviousButton.disabled = activeA3LayoutPreviewPage <= 0;
                    layoutPreviewNextButton.disabled = activeA3LayoutPreviewPage >= pageCount - 1;

                    setTxt(
                        'a3LayoutPreviewSummary',
                        pageIsValid
                            ? `Susunan lembar ${pageNumber}: ${getA3LayoutPreviewItemCount(page.items).toLocaleString('id-ID')} pcs · Total kebutuhan ${Number(resultData.total_sheets || 0).toLocaleString('id-ID')} lembar A3+.`
                            : (resultData ? 'Preview layout pada lembar ini tidak valid.' : 'Belum ada hasil layout.')
                    );

                    const legend = document.getElementById('a3LayoutPreviewLegend');
                    const nextLegend = createA3LayoutPreviewLegend(pageIsValid ? page.items : []);
                    nextLegend.id = 'a3LayoutPreviewLegend';
                    legend.replaceWith(nextLegend);

                    const gapMm = Number(resultData && resultData.cutting_gap_mm || 0);
                    const note = page && page.preview_truncated
                        ? `Preview lembar ini dibatasi maksimal 500 potongan; jumlah produksi tetap menggunakan seluruh kuantitas. Celah cutting: ${gapMm} mm.`
                        : `Area cetak efektif 47,5 × 31,5 cm · Celah cutting: ${gapMm} mm · Gambar menunjukkan susunan pada lembar yang dipilih.`;
                    setTxt('a3LayoutPreviewFootnote', note);
                }

                function renderA3LayoutPreview(resultData) {
                    clearA3VerticalPreview();
                    const previewItems = resultData && Array.isArray(resultData.layout_preview) ? resultData.layout_preview : [];
                    const hasPreview = previewItems.length > 0;
                    activeA3LayoutPreviewData = hasPreview ? resultData : null;
                    activeA3LayoutPreviewPage = 0;

                    const firstPage = getA3LayoutPreviewPage(activeA3LayoutPreviewData, 0);
                    const firstPageIsValid = Boolean(firstPage && drawA3LayoutCanvas(layoutPreviewThumbnail, firstPage.layout));
                    if (!firstPageIsValid) drawA3LayoutCanvas(layoutPreviewThumbnail, []);

                    const firstSheetCount = firstPageIsValid ? getA3LayoutPreviewItemCount(firstPage.items) : 0;
                    layoutPreviewModeSwitch.style.display = firstPageIsValid ? 'flex' : 'none';
                    layoutPreviewTrigger.disabled = !firstPageIsValid;
                    setTxt(
                        'a3LayoutPreviewTriggerLabel',
                        firstPageIsValid
                            ? `${firstSheetCount.toLocaleString('id-ID')} pcs · ${Number(resultData.total_sheets || 0).toLocaleString('id-ID')} lembar`
                            : (hasPreview ? 'Preview layout tidak valid' : 'Lengkapi ukuran untuk melihat preview')
                    );
                    setTxt(
                        'a3LayoutPreviewHint',
                        firstPageIsValid
                            ? 'Klik gambar untuk melihat susunan lembar lebih jelas.'
                            : 'Preview contoh susunan pada lembar pertama akan tampil setelah kalkulasi selesai.'
                    );
                    renderA3LayoutPreviewPage();
                    if (firstPageIsValid && a3LayoutPreviewMode === 'vertical' && layoutPreviewModal.classList.contains('is-open')) {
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
                    if (activeA3LayoutPreviewPage >= getA3LayoutPreviewPageCount(activeA3LayoutPreviewData) - 1) return;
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

                // -------------------------------------------------------------
                // C. MODE PRODUKSI, CUTTING, MATERIAL & LAMINASI
                // -------------------------------------------------------------
                modeSelect.on('change', function() {
                    const val = $(this).val();
                    const potongHelp = document.getElementById('a3_potongOverrideHelp');
                    if (val === 'layout') {
                        layoutFields.style.display = 'block';
                        directFields.style.display = 'none';
                        sheetQtyInput.removeAttribute('required');
                        if (potongHelp) {
                            potongHelp.textContent = 'Biaya potong dihitung per batch produksi berdasarkan tarif ongkos potong minimal dari master data.';
                        }
                    } else {
                        layoutFields.style.display = 'none';
                        directFields.style.display = 'block';
                        sheetQtyInput.setAttribute('required', 'required');
                        if (potongHelp) {
                            potongHelp.textContent = 'Pada mode cetak langsung, silakan tentukan kategori ukuran potong secara spesifik (A3, A4, A5, atau ≤ A6).';
                        }
                    }
                    updateSizeRowControls();
                    updateImpositionCalculation();
                    triggerRealtimeCalculation();
                });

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
                    triggerRealtimeCalculation();
                });

                function toggleDisplayMode(isDisplay) {
                    isDisplayCategory = Boolean(isDisplay);
                    const materialLabel = document.getElementById('a3_materialLabelText');
                    const productionModeWrapper = document.getElementById('a3_productionModeWrapper');
                    const printColorField = document.getElementById('a3_printColorField');
                    const displayFields = document.getElementById('a3_displayFieldsContainer');
                    const finishingSection = document.getElementById('a3_finishingSection');
                    const displayFinishingNotice = document.getElementById('a3_displayFinishingNotice');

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

                const getMaterialsUrl = "{{ route('admin_get_materials_a3plus') }}";

                async function loadMaterials() {
                    const locationId = locationSelect.val();
                    const categoryId = categorySelect.val();
                    const selectedCatOption = categorySelect.find('option:selected');
                    const catName = (selectedCatOption.data('name') || selectedCatOption.text() || '').trim().toLowerCase();
                    const isDisplay = catName.includes('display');
                    const printColor = printColorSelect.val() || 'fc';
                    const currentMaterialId = materialSelect.val();

                    toggleDisplayMode(isDisplay);

                    if (!locationId) {
                        materialSelect.empty().append('<option value="">Pilih Lokasi terlebih dahulu</option>');
                        materialSelect.trigger('change.select2').trigger('change');
                        if (materialHelp) materialHelp.textContent = 'Silakan pilih lokasi terlebih dahulu.';
                        return;
                    }

                    clearTimeout(calcDebounceTimer);
                    materialSelect.prop('disabled', true);
                    if (materialHelp) {
                        materialHelp.textContent = isDisplay
                            ? 'Memuat produk & komponen display untuk lokasi terpilih...'
                            : 'Memuat material untuk lokasi terpilih...';
                    }

                    try {
                        const url = new URL(getMaterialsUrl, window.location.origin);
                        url.searchParams.set('location_id', locationId);
                        if (categoryId) url.searchParams.set('category_id', categoryId);
                        if (!isDisplay) url.searchParams.set('print_color', printColor);

                        const response = await fetch(url.toString(), {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        const res = await response.json();

                        materialSelect.empty();
                        materialSelect.append('<option value="">' + (isDisplay ? 'Pilih Produk & Komponen Display' : 'Pilih Material') + '</option>');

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

                            if (currentMaterialId && materialSelect.find(`option[value="${currentMaterialId}"]`).length > 0) {
                                materialSelect.val(currentMaterialId);
                            } else {
                                materialSelect.val('');
                            }

                            if (materialHelp) {
                                if (isDisplay) {
                                    materialHelp.textContent = 'Pilih kombinasi produk display dan bahan cetak.';
                                } else {
                                    const colorLabel = printColor === 'bw' ? 'Hitam Putih (BW)' : 'Full Color';
                                    materialHelp.textContent = `Menampilkan material ${colorLabel} yang aktif pada kategori dan lokasi terpilih.`;
                                }
                            }
                        } else {
                            materialSelect.append(
                                `<option value="" disabled>${isDisplay ? 'Belum ada produk display di lokasi ini' : 'Belum ada material untuk kategori ini di lokasi ini'}</option>`
                            );
                            if (materialHelp) {
                                materialHelp.textContent = isDisplay
                                    ? 'Belum ada produk display yang dikonfigurasi untuk lokasi ini.'
                                    : 'Belum ada material di master untuk kategori dan lokasi terpilih.';
                            }
                        }
                    } catch (err) {
                        console.error('Gagal mengambil material A3+:', err);
                        materialSelect.empty().append('<option value="" disabled>Gagal memuat material</option>');
                        if (materialHelp) materialHelp.textContent = 'Gagal memuat material dari server.';
                    } finally {
                        materialSelect.prop('disabled', false);
                        materialSelect.trigger('change.select2').trigger('change');
                    }
                }

                locationSelect.on('change', loadMaterials);
                categorySelect.on('change', loadMaterials);
                printColorSelect.on('change', loadMaterials);

                if (locationSelect.val()) {
                    loadMaterials();
                }

                materialSelect.on('change', function() {
                    const opt = $(this).find(':selected');
                    const isDisplay = opt.attr('data-is-display') === 'true';

                    if (isDisplay) {
                        const pkgQty = parseInt(opt.attr('data-package-qty'), 10) || 100;
                        const sheetQty = parseInt(opt.attr('data-sheet-qty'), 10) || 4;
                        const dName = opt.attr('data-display-name') || 'Produk Display';

                        if (displayPackageSummary) {
                            displayPackageSummary.textContent = `1 Box ${dName} berisi ${pkgQty} pcs. Memerlukan ${sheetQty} lembar A3+. Ongkos Die Cut dan Box KN sudah otomatis diperhitungkan.`;
                        }
                        if (displayQtyHelp) {
                            displayQtyHelp.textContent = `1 Paket = ${pkgQty} pcs (Kebutuhan Cetak: ${sheetQty} Lembar A3+).`;
                        }
                        materialMasterInfo.style.display = 'none';
                    } else {
                        const paperCost = parseFloat(opt.data('paper-cost') || opt.attr('data-paper-cost')) || 0;
                        const singleCost = parseFloat(opt.data('single-cost') || opt.attr('data-single-cost')) || 0;
                        const doubleCost = parseFloat(opt.data('double-cost') || opt.attr('data-double-cost')) || 0;

                        if ($(this).val()) {
                            infoPaperCost.textContent = mpFormatRupiah(paperCost);
                            infoSingleCost.textContent = mpFormatRupiah(singleCost);
                            infoDoubleCost.textContent = mpFormatRupiah(doubleCost);
                            materialMasterInfo.style.display = 'block';
                        } else {
                            materialMasterInfo.style.display = 'none';
                        }
                    }
                    triggerRealtimeCalculation();
                });

                laminationSelect.on('change', function() {
                    const opt = $(this).find(':selected');
                    const cost = parseFloat(opt.data('cost')) || 0;
                    if ($(this).val() && $(this).val() !== 'none') {
                        infoLaminationCost.textContent = mpFormatRupiah(cost);
                        laminationMasterInfo.style.display = 'block';
                    } else {
                        laminationMasterInfo.style.display = 'none';
                    }
                    triggerRealtimeCalculation();
                });

                // -------------------------------------------------------------
                // D. KOMPONEN TAMBAHAN DINAMIS
                // -------------------------------------------------------------
                function formatAdditionalComponentNumber(value) {
                    const rawValue = String(value || '').replace(/\D/g, '');
                    if (!rawValue) return '';
                    return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(rawValue));
                }

                function updateAdditionalComponentNumbers() {
                    const components = compContainer.querySelectorAll('.additional-component-item');
                    components.forEach(function(component, index) {
                        const numberElement = component.querySelector('.additional-component-number');
                        if (numberElement) numberElement.textContent = index + 1;
                    });
                }

                function calculateAdditionalComponentPrice(component) {
                    const priceType = component.querySelector('.additional-component-price-type').value;
                    const calculatedPriceInput = component.querySelector('.additional-component-calculated-price');

                    if (priceType !== 'hpp_margin') {
                        calculatedPriceInput.value = 'Rp 0';
                        return;
                    }

                    const hpp = Number(String(component.querySelector('.additional-component-hpp').value || '').replace(/\./g, '')) || 0;
                    const margin = Number(component.querySelector('.additional-component-margin').value) || 0;
                    if (hpp <= 0 || margin <= 0) {
                        calculatedPriceInput.value = 'Rp 0';
                        return;
                    }

                    const divisor = 1 - (margin / 100);
                    if (divisor <= 0) {
                        calculatedPriceInput.value = 'Rp 0';
                        return;
                    }

                    calculatedPriceInput.value = mpFormatRupiah(hpp / divisor);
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
                        triggerRealtimeCalculation();
                    });

                    hppInput.addEventListener('input', function() {
                        this.value = formatAdditionalComponentNumber(this.value);
                        calculateAdditionalComponentPrice(component);
                        triggerRealtimeCalculation();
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
                        triggerRealtimeCalculation();
                    });

                    marginInput.addEventListener('input', function() {
                        calculateAdditionalComponentPrice(component);
                        triggerRealtimeCalculation();
                    });

                    const compQtyInput = component.querySelector('.additional-component-qty');
                    if (compQtyInput) {
                        compQtyInput.addEventListener('input', triggerRealtimeCalculation);
                    }

                    const removeButton = component.querySelector('.btn-remove-additional-component');
                    removeButton.addEventListener('click', function() {
                        const pSelect = $(component).find('.additional-component-price-type');
                        const cSelect = $(component).find('.additional-component-type');
                        if (pSelect.hasClass('select2-hidden-accessible')) pSelect.select2('destroy');
                        if (cSelect.hasClass('select2-hidden-accessible')) cSelect.select2('destroy');
                        component.remove();
                        updateAdditionalComponentNumbers();
                        triggerRealtimeCalculation();
                    });
                }

                function addAdditionalComponent() {
                    const index = compIdx++;
                    const componentHtml = `
                        <div class="additional-component-item" data-component-index="${index}" style="border: 1px solid var(--border); border-radius: 12px; padding: 20px; margin-bottom: 16px; background: var(--bg-muted);">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px;">
                                <div style="font-size: 14px; font-weight: 700;">
                                    Komponen Tambahan #<span class="additional-component-number">${index + 1}</span>
                                </div>
                                <button type="button" class="btn btn-danger btn-remove-additional-component" style="border: none; border-radius: 8px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </div>

                            <div class="form-grid">
                                <div class="field">
                                    <label class="field-label" for="a3_additional_component_type_${index}">Tipe</label>
                                    <select id="a3_additional_component_type_${index}" name="additional_components[${index}][type]" class="select select2 additional-component-type">
                                        <option value=""></option>
                                        <option value="Material">Material</option>
                                        <option value="Finishing">Finishing</option>
                                        <option value="Jasa Pemasangan">Jasa Pemasangan</option>
                                    </select>
                                </div>

                                <div class="field">
                                    <label class="field-label" for="a3_additional_component_name_${index}">Nama Komponen</label>
                                    <input type="text" id="a3_additional_component_name_${index}" name="additional_components[${index}][name]" class="input additional-component-name" placeholder="Contoh: Mata Ayam, Dus Kemasan" autocomplete="off">
                                </div>

                                <div class="field">
                                    <label class="field-label" for="a3_additional_component_qty_${index}">Qty</label>
                                    <input type="number" id="a3_additional_component_qty_${index}" name="additional_components[${index}][qty]" class="input additional-component-qty" min="1" step="1" value="1">
                                </div>

                                <div class="field">
                                    <label class="field-label" for="a3_additional_component_price_type_${index}">Tipe Harga</label>
                                    <select id="a3_additional_component_price_type_${index}" name="additional_components[${index}][price_type]" class="select select2 additional-component-price-type">
                                        <option value="unit_price">Harga Satuan (Rp)</option>
                                        <option value="hpp_margin">HPP + Margin %</option>
                                    </select>
                                </div>
                            </div>

                            <div class="additional-component-unit-price-wrapper" style="margin-top: 16px;">
                                <div class="field" style="margin-bottom: 0;">
                                    <label class="field-label" for="a3_additional_component_unit_price_${index}">Harga Satuan</label>
                                    <input type="text" id="a3_additional_component_unit_price_${index}" name="additional_components[${index}][unit_price]" class="input additional-component-unit-price" inputmode="numeric" placeholder="Contoh: 200.000">
                                    <small class="field-help">Harga jual per unit komponen.</small>
                                </div>
                            </div>

                            <div class="additional-component-hpp-margin-wrapper" style="display: none; margin-top: 16px;">
                                <div class="form-grid">
                                    <div class="field">
                                        <label class="field-label" for="a3_additional_component_hpp_${index}">HPP / Unit</label>
                                        <input type="text" id="a3_additional_component_hpp_${index}" name="additional_components[${index}][hpp]" class="input additional-component-hpp" inputmode="numeric" placeholder="Contoh: 100.000">
                                        <small class="field-help">HPP per unit komponen.</small>
                                    </div>

                                    <div class="field">
                                        <label class="field-label" for="a3_additional_component_margin_${index}">Margin</label>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <input type="number" id="a3_additional_component_margin_${index}" name="additional_components[${index}][margin]" class="input additional-component-margin" min="0" max="99.99" step="0.01" placeholder="Contoh: 50">
                                            <span>%</span>
                                        </div>
                                        <small class="field-help">Margin dihitung berdasarkan harga jual.</small>
                                    </div>
                                </div>

                                <div class="field" style="margin-top: 14px; margin-bottom: 0;">
                                    <label class="field-label">Harga Jual / Unit</label>
                                    <input type="text" class="input additional-component-calculated-price" value="Rp 0" readonly>
                                    <small class="field-help">Otomatis dihitung dari HPP dan margin.</small>
                                </div>
                            </div>
                        </div>
                    `;

                    compContainer.insertAdjacentHTML('beforeend', componentHtml);
                    const component = compContainer.lastElementChild;

                    $(component).find('.additional-component-price-type, .additional-component-type').select2({
                        width: '100%',
                        placeholder: 'Pilih...'
                    });

                    initializeAdditionalComponent(component);
                    updateAdditionalComponentNumbers();
                }

                if (addCompBtn) {
                    addCompBtn.addEventListener('click', addAdditionalComponent);
                }

                // -------------------------------------------------------------
                // E. REAL-TIME CALCULATION ENGINE (AJAX KE ADMIN_STORE_A3PLUS)
                // -------------------------------------------------------------
                async function executeRealtimeCalculation() {
                    const previewVersion = a3LayoutPreviewVersion;
                    const locId = locationSelect.val();
                    const matId = materialSelect.val();
                    const mode = modeSelect.val();
                    const catOption = categorySelect.find('option:selected');
                    const catName = (catOption.data('name') || catOption.text() || '').trim().toLowerCase();
                    const isDisplay = catName.includes('display');

                    let isReady = true;
                    if (!locId || !matId || materialSelect.prop('disabled')) isReady = false;

                    if (isDisplay) {
                        const dQty = parseInt(displayQtyInput ? displayQtyInput.value : 0, 10) || 0;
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
                        const sq = parseInt(sheetQtyInput.value, 10) || 0;
                        if (sq <= 0) isReady = false;
                    }

                    if (!isReady) {
                        window.mpEstimatorState.a3plus.lastResult = null;
                        renderA3LayoutPreview(null);
                        updateA3StatusBadge('Lengkapi Material & Kuantitas');
                        return;
                    }

                    if (isCalculating) return;
                    isCalculating = true;
                    updateA3StatusBadge('Menghitung estimasi A3+...');

                    try {
                        const formData = new FormData(form);
                        // Suntikkan parameter Global dari Bagian 1
                        formData.set('location_id', locId);
                        formData.set('price_type', priceTypeSelect.val() || 'general');
                        formData.set('discount_type', 'none');
                        formData.set('discount_value', '0');

                        if (isDisplay) {
                            const dQty = displayQtyInput ? (parseInt(displayQtyInput.value, 10) || 1) : 1;
                            formData.set('qty', dQty);
                            formData.set('production_mode', 'display');
                        } else if (mode === 'layout') {
                            const sizeRows = getLayoutSizeRows();
                            if (sizeRows.length > 1) {
                                sizeRows.forEach(function(sizeRow, index) {
                                    formData.append(`size_items[${index}][length]`, sizeRow.lengthInput.value);
                                    formData.append(`size_items[${index}][width]`, sizeRow.widthInput.value);
                                    formData.append(`size_items[${index}][qty]`, sizeRow.qtyInput.value);
                                });
                            }
                        }

                        const additionalComponentInputs = compContainer.querySelectorAll(
                            '.additional-component-unit-price, .additional-component-hpp'
                        );
                        additionalComponentInputs.forEach(function(input) {
                            formData.set(input.name, String(input.value || '').replace(/\./g, ''));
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
                            window.mpEstimatorState.a3plus.lastResult = null;
                            renderA3LayoutPreview(null);
                            updateA3StatusBadge(res.message || 'Layout tidak dapat dihitung');
                            if (mode === 'layout' && !isDisplay) {
                                layoutUpCountEl.textContent = res.message || 'Layout tidak dapat dihitung';
                                layoutTotalSheetsEl.textContent = '—';
                            }
                            return;
                        }

                        const resultData = res.data;
                        window.mpEstimatorState.a3plus.lastResult = resultData;
                        renderA3LayoutPreview(resultData);

                        if (!isDisplay && mode === 'layout') {
                            layoutUpCountEl.textContent = resultData.imposition_info || '—';
                            layoutTotalSheetsEl.textContent = `${Number(resultData.total_sheets || 0).toLocaleString('id-ID')} lembar A3+`;
                        }

                        updateA3StatusBadge(`Item A3+ Siap: ${mpFormatRupiah(resultData.subtotal || resultData.grand_total)}`);
                        document.dispatchEvent(new CustomEvent('mp:a3plus-calculated', { detail: resultData }));

                    } catch (err) {
                        console.error('A3+ Calculation Error:', err);
                        if (previewVersion === a3LayoutPreviewVersion) {
                            renderA3LayoutPreview(null);
                            updateA3StatusBadge('Gagal menghitung estimasi');
                        }
                    } finally {
                        isCalculating = false;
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
                    calcDebounceTimer = setTimeout(executeRealtimeCalculation, 350);
                }

                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    executeRealtimeCalculation();
                });

                sheetQtyInput.addEventListener('input', triggerRealtimeCalculation);
                if (displayQtyInput) displayQtyInput.addEventListener('input', triggerRealtimeCalculation);
                const estTimeInput = document.getElementById('a3_estimation_time');
                if (estTimeInput) estTimeInput.addEventListener('input', triggerRealtimeCalculation);

                locationSelect.on('change', triggerRealtimeCalculation);
                priceTypeSelect.on('change', triggerRealtimeCalculation);
                printSideSelect.on('change', triggerRealtimeCalculation);
                $('#a3_sheet_size_id').on('change', triggerRealtimeCalculation);
                $('#a3_potong_size_override').on('change', triggerRealtimeCalculation);

                // -------------------------------------------------------------
                // F. RESET KHUSUS FORM A3+
                // -------------------------------------------------------------
                function resetA3Form() {
                    clearTimeout(calcDebounceTimer);
                    isCalculating = false;
                    window.mpEstimatorState.a3plus.lastResult = null;

                    form.reset();
                    layoutSizeRows.querySelectorAll('[data-size-row]:not([data-primary-size-row])').forEach(function(row) {
                        row.remove();
                    });
                    updateSizeRowControls();

                    categorySelect.val('').trigger('change.select2');
                    printColorSelect.val('fc').trigger('change.select2');
                    printSideSelect.val('1').trigger('change.select2');
                    modeSelect.val('layout').trigger('change.select2');
                    laminationSelect.val('none').trigger('change.select2');
                    cuttingSelect.val('none').trigger('change.select2');
                    $('#a3_potong_size_override').val('').trigger('change.select2');
                    $('#a3_sheet_size_id').val('standard').trigger('change.select2');

                    if (materialMasterInfo) materialMasterInfo.style.display = 'none';
                    if (laminationMasterInfo) laminationMasterInfo.style.display = 'none';
                    if (cuttingMasterInfo) cuttingMasterInfo.style.display = 'none';
                    if (potongOverrideWrap) potongOverrideWrap.style.display = 'none';

                    compContainer.querySelectorAll('.additional-component-item').forEach(function(comp) {
                        const pSelect = $(comp).find('.additional-component-price-type');
                        const cSelect = $(comp).find('.additional-component-type');
                        if (pSelect.hasClass('select2-hidden-accessible')) pSelect.select2('destroy');
                        if (cSelect.hasClass('select2-hidden-accessible')) cSelect.select2('destroy');
                        comp.remove();
                    });
                    compIdx = 0;

                    toggleDisplayMode(false);
                    updateImpositionCalculation();
                    renderA3LayoutPreview(null);
                    updateA3StatusBadge('Kalkulasi Otomatis Siap');

                    if (locationSelect.val()) {
                        loadMaterials();
                    }
                }

                if (btnResetForm) {
                    btnResetForm.addEventListener('click', function(e) {
                        e.preventDefault();
                        resetA3Form();
                    });
                }

                // -------------------------------------------------------------
                // G. PRICE LIST DIGITAL PRINT A3+ & DISPLAY (TABEL BAWAH)
                // -------------------------------------------------------------
                let priceListRaw = @json($digitalPriceList ?? null);
                let displayPriceListRaw = @json($displayPriceList ?? null);

                let plState = {
                    scope: 'sheet',
                    category: '{{ $defaultCat ?? 'BC' }}',
                    displayProduct: 'all',
                    group: 'all',
                    side: 'all',
                    search: '',
                    page: 1,
                    pageSize: 10
                };

                const btnScopeSheet = document.getElementById('a3_btnScopeSheet');
                const btnScopeDisplay = document.getElementById('a3_btnScopeDisplay');
                const wrapFilterCategory = document.getElementById('a3_wrapFilterCategory');
                const wrapFilterDisplay = document.getElementById('a3_wrapFilterDisplay');
                const sheetTableWrapper = document.getElementById('a3_sheetTableWrapper');
                const displayTableWrapper = document.getElementById('a3_displayTableWrapper');
                const priceListTitle = document.getElementById('a3_priceListTitle');
                const priceListSubtitle = document.getElementById('a3_priceListSubtitle');

                const plCatSelect = $('#a3_priceListCategoryFilter');
                const plDisplaySelect = $('#a3_priceListDisplayFilter');
                const plPageSizeSelect = $('#a3_priceListPageSize');
                const plSearchInput = document.getElementById('a3_priceListSearch');
                const plSearchClear = document.getElementById('a3_priceListSearchClear');
                const plTableBody = document.getElementById('a3plusPriceListBody');
                const plDisplayTableBody = document.getElementById('a3_displayPriceListBody');
                const plMarkupRow = document.getElementById('a3_markupHeaderRow');
                const plInfo = document.getElementById('a3_priceListInfo');
                const plPagination = document.getElementById('a3_priceListPagination');
                const currentCatBadge = document.getElementById('a3_currentCatBadge');

                function formatPlRupiah(val) {
                    if (val === null || val === undefined || isNaN(val) || Number(val) <= 0) {
                        return '<span style="color:var(--t-muted); opacity:0.4;">-</span>';
                    }
                    return 'Rp ' + Math.round(Number(val)).toLocaleString('id-ID');
                }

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
                        if (priceListSubtitle) priceListSubtitle.textContent = 'Daftar HPP (Kertas & Klik Mesin) dan Rekomendasi Harga Jual Bertingkat (Harga Umum & Harga Divisi).';
                        if (plSearchInput) plSearchInput.placeholder = 'Cari nama material / ukuran...';
                    } else {
                        btnScopeDisplay.classList.add('is-active');
                        btnScopeSheet.classList.remove('is-active');
                        wrapFilterCategory.style.display = 'none';
                        wrapFilterDisplay.style.display = 'inline-flex';
                        sheetTableWrapper.style.display = 'none';
                        displayTableWrapper.style.display = 'block';
                        if (priceListTitle) priceListTitle.textContent = 'Price List Paket Produk Display A3+';
                        if (priceListSubtitle) priceListSubtitle.textContent = 'Daftar Rekomendasi Harga Jual Paket Display (Kartu Nama, Brosur, dll) berdasarkan Bahan dan Finishing.';
                        if (plSearchInput) plSearchInput.placeholder = 'Cari produk / bahan / laminasi...';
                    }

                    renderPriceList();
                }

                if (btnScopeSheet) btnScopeSheet.addEventListener('click', () => switchScope('sheet'));
                if (btnScopeDisplay) btnScopeDisplay.addEventListener('click', () => switchScope('display'));

                function updateMarkupHeaderRow() {
                    if (!plMarkupRow || !priceListRaw) return;
                    const cat = plState.category;
                    const markups = (priceListRaw.categoryMarkups && priceListRaw.categoryMarkups[cat])
                        ? priceListRaw.categoryMarkups[cat] : null;

                    const tierKeys = ['tier_1', 'tier_2_5', 'tier_6_50', 'tier_100', 'tier_300', 'tier_500'];
                    const groups = [
                        { key: 'general_single', cls: 'details-digital-group--general_single col-tier-gen-1', pillCls: 'markup-pill--general' },
                        { key: 'general_double', cls: 'details-digital-group--general_double col-tier-gen-2', pillCls: 'markup-pill--general' },
                        { key: 'division_single', cls: 'details-digital-group--division_single col-tier-div-1', pillCls: 'markup-pill--division' },
                        { key: 'division_double', cls: 'details-digital-group--division_double col-tier-div-2', pillCls: 'markup-pill--division' }
                    ];

                    let html = '';
                    groups.forEach(g => {
                        tierKeys.forEach(t => {
                            const mVal = (markups && markups[g.key] && markups[g.key][t]) ? markups[g.key][t] : '-';
                            html += `<th class="${g.cls}" title="Markup: ${mVal}"><span class="markup-pill ${g.pillCls}">${mVal}</span></th>`;
                        });
                    });

                    plMarkupRow.innerHTML = html;
                }

                function updateColumnVisibility() {
                    if (plState.scope === 'sheet') {
                        const table = document.getElementById('a3plusPriceListTable');
                        if (!table) return;

                        const showGen = (plState.group === 'all' || plState.group === 'general');
                        const showDiv = (plState.group === 'all' || plState.group === 'division');
                        const showSingle = (plState.side === 'all' || plState.side === 'single');
                        const showDouble = (plState.side === 'all' || plState.side === 'double');

                        table.querySelectorAll('.col-tier-gen-1').forEach(el => el.classList.toggle('col-hide', !(showGen && showSingle)));
                        table.querySelectorAll('.col-tier-gen-2').forEach(el => el.classList.toggle('col-hide', !(showGen && showDouble)));
                        table.querySelectorAll('.col-tier-div-1').forEach(el => el.classList.toggle('col-hide', !(showDiv && showSingle)));
                        table.querySelectorAll('.col-tier-div-2').forEach(el => el.classList.toggle('col-hide', !(showDiv && showDouble)));
                    } else {
                        const table = document.getElementById('displayPriceListTable');
                        if (!table) return;

                        const showGen = (plState.group === 'all' || plState.group === 'general');
                        const showDiv = (plState.group === 'all' || plState.group === 'division');
                        const showSingle = (plState.side === 'all' || plState.side === 'single');
                        const showDouble = (plState.side === 'all' || plState.side === 'double');

                        table.querySelectorAll('.col-display-gen-1').forEach(el => el.classList.toggle('col-hide', !(showGen && showSingle)));
                        table.querySelectorAll('.col-display-gen-2').forEach(el => el.classList.toggle('col-hide', !(showGen && showDouble)));
                        table.querySelectorAll('.col-display-div-1').forEach(el => el.classList.toggle('col-hide', !(showDiv && showSingle)));
                        table.querySelectorAll('.col-display-div-2').forEach(el => el.classList.toggle('col-hide', !(showDiv && showDouble)));
                    }
                }

                function renderPriceList() {
                    if (plState.scope === 'sheet') {
                        renderSheetPriceList();
                    } else {
                        renderDisplayPriceList();
                    }
                }

                function renderSheetPriceList() {
                    if (!plTableBody || !priceListRaw || !Array.isArray(priceListRaw.details)) {
                        if (plTableBody) {
                            plTableBody.innerHTML = '<tr><td colspan="31" style="text-align:center; padding:28px; color:var(--t-muted);">Data price list cetak lembaran belum tersedia.</td></tr>';
                        }
                        return;
                    }

                    const filtered = priceListRaw.details.filter(item => {
                        const matchCat = (plState.category === 'all') || (item.category_name === plState.category);
                        const matchSearch = (!plState.search) ||
                            (item.material_name && item.material_name.toLowerCase().includes(plState.search.toLowerCase())) ||
                            (item.size_label && item.size_label.toLowerCase().includes(plState.search.toLowerCase()));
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
                        currentCatBadge.innerHTML = `<i class="bi bi-folder2-open me-1"></i> Kategori: ${plState.category === 'all' ? 'Semua' : plState.category}`;
                    }

                    if (pageItems.length === 0) {
                        plTableBody.innerHTML = `
                            <tr>
                                <td colspan="31" style="text-align: center; padding: 42px 16px; color: var(--t-muted);">
                                    <div style="font-size: 28px; margin-bottom: 8px; opacity: 0.6;"><i class="bi bi-inbox-fill"></i></div>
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
                            tr += `<td class="details-digital-sticky details-digital-col-no" style="text-align:center; color:var(--t-muted); font-size:12px;">${no}</td>`;
                            tr += `<td class="details-digital-sticky details-digital-col-material font-semibold" style="font-weight:700; color:var(--t-base);">
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:6px;">
                                    <span>${item.material_name}</span>
                                    ${plState.category === 'all' ? `<span class="badge" style="font-size:10px; padding:2px 6px; background:var(--bg-muted); color:var(--t-muted); border:1px solid var(--border);">${item.category_name}</span>` : ''}
                                </div>
                            </td>`;
                            tr += `<td class="details-digital-size" style="text-align:center;"><span style="display:inline-block; padding:2px 7px; background:var(--bg-muted); border-radius:5px; font-size:11.5px; color:var(--t-muted); border:1px solid var(--border);">${item.size_label || '-'}</span></td>`;
                            tr += `<td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.paper_cost)}</td>`;
                            tr += `<td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.click_cost)}</td>`;
                            tr += `<td class="details-digital-cost details-digital-cost-total" style="text-align:right; font-weight:700;">${formatPlRupiah(item.single_print_cost)}</td>`;
                            tr += `<td class="details-digital-cost details-digital-cost-total" style="text-align:right; font-weight:700;">${formatPlRupiah(item.double_print_cost)}</td>`;

                            tierKeys.forEach(t => {
                                const p = (item.prices && item.prices.general_single) ? item.prices.general_single[t] : null;
                                tr += `<td class="details-digital-price details-digital-group--general_single col-tier-gen-1" style="text-align:right;">${formatPlRupiah(p)}</td>`;
                            });

                            tierKeys.forEach(t => {
                                const p = (item.prices && item.prices.general_double) ? item.prices.general_double[t] : null;
                                tr += `<td class="details-digital-price details-digital-group--general_double col-tier-gen-2" style="text-align:right;">${formatPlRupiah(p)}</td>`;
                            });

                            tierKeys.forEach(t => {
                                const p = (item.prices && item.prices.division_single) ? item.prices.division_single[t] : null;
                                tr += `<td class="details-digital-price details-digital-group--division_single col-tier-div-1" style="text-align:right;">${formatPlRupiah(p)}</td>`;
                            });

                            tierKeys.forEach(t => {
                                const p = (item.prices && item.prices.division_double) ? item.prices.division_double[t] : null;
                                tr += `<td class="details-digital-price details-digital-group--division_double col-tier-div-2" style="text-align:right;">${formatPlRupiah(p)}</td>`;
                            });

                            tr += `</tr>`;
                            tbodyHtml += tr;
                        });

                        plTableBody.innerHTML = tbodyHtml;
                    }

                    updateColumnVisibility();

                    const catLabel = plState.category === 'all' ? 'Semua Kategori' : `Kategori: ${plState.category}`;
                    if (totalItems > 0) {
                        plInfo.innerHTML = `<i class="bi bi-info-circle me-1 text-primary"></i> Menampilkan <strong>${startIdx + 1}</strong> sampai <strong>${endIdx}</strong> dari <strong>${totalItems}</strong> material (${catLabel})`;
                    } else {
                        plInfo.innerHTML = `<i class="bi bi-info-circle me-1 text-muted"></i> Tidak ada material (${catLabel})`;
                    }

                    renderPaginationButtons(totalPages, totalItems);
                }

                function renderDisplayPriceList() {
                    if (!plDisplayTableBody || !displayPriceListRaw || !Array.isArray(displayPriceListRaw.details)) {
                        if (plDisplayTableBody) {
                            plDisplayTableBody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:28px; color:var(--t-muted);">Data price list paket display belum tersedia.</td></tr>';
                        }
                        return;
                    }

                    const filtered = displayPriceListRaw.details.filter(item => {
                        const matchProduct = (plState.displayProduct === 'all') || (item.display_name === plState.displayProduct);
                        const matchSearch = (!plState.search) ||
                            (item.display_name && item.display_name.toLowerCase().includes(plState.search.toLowerCase())) ||
                            (item.component_name && item.component_name.toLowerCase().includes(plState.search.toLowerCase())) ||
                            (item.size_label && item.size_label.toLowerCase().includes(plState.search.toLowerCase())) ||
                            (item.package_label && item.package_label.toLowerCase().includes(plState.search.toLowerCase()));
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
                        currentCatBadge.innerHTML = `<i class="bi bi-box-seam me-1"></i> Display: ${plState.displayProduct === 'all' ? 'Semua Produk' : plState.displayProduct}`;
                    }

                    if (pageItems.length === 0) {
                        plDisplayTableBody.innerHTML = `
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 42px 16px; color: var(--t-muted);">
                                    <div style="font-size: 28px; margin-bottom: 8px; opacity: 0.6;"><i class="bi bi-box-seam"></i></div>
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
                            tr += `<td class="details-digital-sticky details-digital-col-no" style="text-align:center; color:var(--t-muted); font-size:12px;">${no}</td>`;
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

                            tr += `<td class="details-digital-price col-display-gen col-display-gen-1" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.general_price)}</td>`;
                            tr += `<td class="details-digital-price col-display-gen col-display-gen-2" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.general_price_2_side)}</td>`;
                            tr += `<td class="details-digital-price col-display-div col-display-div-1" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.division_price)}</td>`;
                            tr += `<td class="details-digital-price col-display-div col-display-div-2" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.division_price_2_side)}</td>`;

                            tr += `</tr>`;
                            tbodyHtml += tr;
                        });

                        plDisplayTableBody.innerHTML = tbodyHtml;
                    }

                    updateColumnVisibility();

                    const prodLabel = plState.displayProduct === 'all' ? 'Semua Produk' : `Produk: ${plState.displayProduct}`;
                    if (totalItems > 0) {
                        plInfo.innerHTML = `<i class="bi bi-info-circle me-1 text-primary"></i> Menampilkan <strong>${startIdx + 1}</strong> sampai <strong>${endIdx}</strong> dari <strong>${totalItems}</strong> paket display (${prodLabel})`;
                    } else {
                        plInfo.innerHTML = `<i class="bi bi-info-circle me-1 text-muted"></i> Tidak ada paket display (${prodLabel})`;
                    }

                    renderPaginationButtons(totalPages, totalItems);
                }

                function renderPaginationButtons(totalPages, totalItems) {
                    if (!plPagination) return;
                    if (totalItems <= 0 || totalPages <= 1 || plState.pageSize === 'all') {
                        plPagination.innerHTML = '';
                        return;
                    }

                    let pagHtml = `<button type="button" class="price-page-btn" ${plState.page <= 1 ? 'disabled' : ''} data-page="${plState.page - 1}"><i class="bi bi-chevron-left"></i></button>`;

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
                        pagHtml += `<button type="button" class="price-page-btn ${p === plState.page ? 'is-active' : ''}" data-page="${p}">${p}</button>`;
                    }

                    if (endPage < totalPages) {
                        if (endPage < totalPages - 1) pagHtml += `<span style="color:var(--t-muted); padding:0 3px;">...</span>`;
                        pagHtml += `<button type="button" class="price-page-btn" data-page="${totalPages}">${totalPages}</button>`;
                    }

                    pagHtml += `<button type="button" class="price-page-btn" ${plState.page >= totalPages ? 'disabled' : ''} data-page="${plState.page + 1}"><i class="bi bi-chevron-right"></i></button>`;
                    plPagination.innerHTML = pagHtml;

                    plPagination.querySelectorAll('.price-page-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const targetPage = parseInt(this.getAttribute('data-page'), 10);
                            if (!isNaN(targetPage) && targetPage >= 1 && targetPage <= totalPages && targetPage !== plState.page) {
                                plState.page = targetPage;
                                renderPriceList();
                            }
                        });
                    });
                }

                if (plCatSelect.length) {
                    plCatSelect.on('change', function() {
                        plState.category = $(this).val();
                        plState.page = 1;
                        renderPriceList();
                    });
                }

                if (plDisplaySelect.length) {
                    plDisplaySelect.on('change', function() {
                        plState.displayProduct = $(this).val();
                        plState.page = 1;
                        renderPriceList();
                    });
                }

                if (plPageSizeSelect.length) {
                    plPageSizeSelect.on('change', function() {
                        plState.pageSize = $(this).val();
                        plState.page = 1;
                        renderPriceList();
                    });
                }

                const priceTypeTabs = document.querySelectorAll('#a3_priceTypeTabWrap .matrix-tab-btn');
                priceTypeTabs.forEach(btn => {
                    btn.addEventListener('click', function() {
                        priceTypeTabs.forEach(b => b.classList.remove('is-active'));
                        this.classList.add('is-active');
                        plState.group = this.getAttribute('data-group') || 'all';
                        updateColumnVisibility();
                    });
                });

                const printSideTabs = document.querySelectorAll('#a3_printSideTabWrap .matrix-tab-btn');
                printSideTabs.forEach(btn => {
                    btn.addEventListener('click', function() {
                        printSideTabs.forEach(b => b.classList.remove('is-active'));
                        this.classList.add('is-active');
                        plState.side = this.getAttribute('data-side') || 'all';
                    });
                });

                if (plSearchInput) {
                    plSearchInput.addEventListener('input', function() {
                        plState.search = this.value.trim();
                        if (plSearchClear) plSearchClear.style.display = plState.search ? 'block' : 'none';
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

                // Re-fetch Price List A3+ saat lokasi di Bagian 1 berubah
                locationSelect.on('change', async function() {
                    const locId = $(this).val();
                    if (!locId) return;
                    try {
                        const url = `{{ route('admin_get_pricelist_a3plus') }}?location_id=${locId}`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        const json = await res.json();
                        if (json.success && json.data) {
                            priceListRaw = json.data;
                            if (json.data.display) displayPriceListRaw = json.data.display;

                            if (plCatSelect.length && Array.isArray(json.data.categories)) {
                                const curVal = plCatSelect.val();
                                plCatSelect.empty();
                                json.data.categories.forEach(cat => plCatSelect.append(new Option(cat, cat)));
                                plCatSelect.append(new Option('Semua Kategori', 'all'));

                                if (json.data.categories.includes(curVal)) plCatSelect.val(curVal);
                                else if (json.data.categories.includes('BC')) plCatSelect.val('BC');
                                else plCatSelect.val(json.data.categories[0] || 'all');

                                plCatSelect.trigger('change.select2');
                                plState.category = plCatSelect.val();
                            }

                            if (plDisplaySelect.length && displayPriceListRaw && Array.isArray(displayPriceListRaw.products)) {
                                const curDpVal = plDisplaySelect.val();
                                plDisplaySelect.empty();
                                plDisplaySelect.append(new Option('Semua Produk', 'all'));
                                displayPriceListRaw.products.forEach(dp => plDisplaySelect.append(new Option(dp, dp)));
                                plDisplaySelect.val(displayPriceListRaw.products.includes(curDpVal) ? curDpVal : 'all');
                                plDisplaySelect.trigger('change.select2');
                                plState.displayProduct = plDisplaySelect.val();
                            }

                            renderPriceList();
                        }
                    } catch (err) {
                        console.error('Gagal mengambil price list A3+ untuk lokasi terpilih:', err);
                    }
                });

                renderPriceList();
            })();

            // =================================================================
            // 4. MODUL LARGE FORMAT (FORM, MULTI-SIZE, ROLL PREVIEW & PRICE LIST)
            // =================================================================
            (function initLargeFormatModule() {
                const form = document.getElementById('largeFormatEstimationForm');
                if (!form) return;

                const locationSelect = $('#location_id');
                const priceTypeSelect = $('#price_type');
                const vendorSelect = $('#lf_vendor_id');
                const vendorField = $('#lf_vendorField');
                const categorySelect = $('#lf_category_id');
                const materialSelect = $('#lf_material_id');
                const materialSizeSelect = $('#lf_material_size_id');
                const laminationSelect = $('#lf_lamination_id');
                const laminationSizeSelect = $('#lf_lamination_size_id');

                const lengthInput = document.getElementById('lf_length');
                const widthInput = document.getElementById('lf_width');
                const qtyInput = document.getElementById('lf_qty');
                const estTimeInput = document.getElementById('lf_estimation_time');
                const addSizeItemButton = document.getElementById('lf_btnAddSizeItem');
                const additionalSizeItemsContainer = document.getElementById('lf_additionalSizeItemsContainer');
                const sizeItemsHelp = document.getElementById('lf_sizeItemsHelp');
                const dimensionFieldsGrid = document.getElementById('lf_dimensionFieldsGrid');
                const dimensionHeaderWrap = document.getElementById('lf_dimensionHeaderWrap');
                const materialSizeField = document.getElementById('lf_materialSizeField');
                const btnSwapDimensionsForm = document.getElementById('lf_btnSwapDimensionsForm');

                const materialPriceSizeInput = $('#lf_material_price_size_id');
                const laminationPriceSizeInput = $('#lf_lamination_price_size_id');
                const materialCustomWidthInput = $('#lf_material_custom_width');
                const materialPriceReferenceField = $('#lf_materialPriceReferenceField');
                const materialPriceReferenceSelect = $('#lf_material_price_reference_select');
                const laminationCustomWidthInput = $('#lf_lamination_custom_width');

                const displayConfigurationInput = $('#lf_display_configuration_id');
                const displayProductInput = $('#lf_display_product_id');
                const displayComponentInput = $('#lf_display_component_id');
                const displayComponentTypeInput = $('#lf_display_component_type');

                const addCompBtn = document.getElementById('lf_addAdditionalComponentButton');
                const compContainer = document.getElementById('lf_additionalComponentsContainer');
                const btnResetForm = document.getElementById('lf_btnResetForm');
                const statusTextEl = document.getElementById('lf_realtimeStatusText');

                const materialsUrl = "{{ route('admin_get_materials') }}";
                const materialSizesUrl = "{{ route('admin_get_material_sizes') }}";
                const laminationsUrl = "{{ route('admin_get_laminations') }}";
                const laminationSizesUrl = "{{ route('admin_get_laminations_sizes') }}";
                const categoriesUrl = "{{ route('admin_get_lf_categories') }}";
                const engineName = 'Large Format';

                let calcDebounceTimer = null;
                let isCalculating = false;
                let calculationRevision = 0;
                let compIdx = 0;

                function formatNumber(value, maxDecimals = 2) {
                    const n = Number(value) || 0;
                    return new Intl.NumberFormat('id-ID', {
                        minimumFractionDigits: 0,
                        maximumFractionDigits: maxDecimals
                    }).format(n);
                }

                function updateLfStatusBadge(text) {
                    if (statusTextEl) statusTextEl.textContent = text;
                }

                function isDisplayCategory() {
                    return categorySelect.find('option:selected').text().trim().toLowerCase() === 'display';
                }

                function isOutsourcingLocation() {
                    return locationSelect.find('option:selected').text().trim().toLowerCase() === 'outsourcing';
                }

                function resetDisplayIdentity() {
                    displayConfigurationInput.val('');
                    displayProductInput.val('');
                    displayComponentInput.val('');
                    displayComponentTypeInput.val('');
                }

                // -------------------------------------------------------------
                // A. MULTI-SIZE ITEMS & DIMENSION HELPERS
                // -------------------------------------------------------------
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
                        if (valid) items.push(item);
                        else allExtraRowsValid = false;
                    });

                    return { items, valid: firstValid && allExtraRowsValid };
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

                    row.querySelectorAll('input').forEach(inp => inp.addEventListener('input', triggerRealtimeCalculation));
                    row.querySelector('.lf-size-swap').addEventListener('click', function() {
                        const rL = row.querySelector('.lf-size-length');
                        const rW = row.querySelector('.lf-size-width');
                        const tmp = rL.value;
                        rL.value = rW.value;
                        rW.value = tmp;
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

                function clearLfSizeItems() {
                    additionalSizeItemsContainer.replaceChildren();
                    updateLfSizeItemLabels();
                }

                if (addSizeItemButton) addSizeItemButton.addEventListener('click', addLfSizeItemRow);
                if (btnSwapDimensionsForm) {
                    btnSwapDimensionsForm.addEventListener('click', function() {
                        const oldL = lengthInput.value;
                        const oldW = widthInput.value;
                        if (!oldL && !oldW) return;
                        lengthInput.value = oldW;
                        widthInput.value = oldL;
                        triggerRealtimeCalculation();
                    });
                }

                // -------------------------------------------------------------
                // B. TOGGLES & CASCADING AJAX DROPDOWNS
                // -------------------------------------------------------------
                function toggleDisplayFields() {
                    const isDisplay = isDisplayCategory();
                    if (dimensionHeaderWrap) dimensionHeaderWrap.style.display = isDisplay ? 'none' : 'flex';
                    if (dimensionFieldsGrid) dimensionFieldsGrid.style.display = isDisplay ? 'none' : '';
                    if (materialSizeField) materialSizeField.style.display = isDisplay ? 'none' : '';
                    if (additionalSizeItemsContainer) additionalSizeItemsContainer.style.display = isDisplay ? 'none' : '';
                    if (addSizeItemButton) addSizeItemButton.style.display = isDisplay ? 'none' : '';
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
                        const currentRefId = priceSizeInput.val();
                        const hasRef = referenceOptions.toArray().some(opt => opt.value === currentRefId);

                        priceSizeInput.val(hasRef ? currentRefId : (referenceOptions.first().val() || ''));
                        input.prop('disabled', false).prop('required', true).show();

                        if (isMaterial && isOutsourcingLocation()) {
                            materialPriceReferenceField.show();
                            materialPriceReferenceSelect.prop('required', true).val(priceSizeInput.val()).trigger('change.select2');
                        }
                    } else {
                        input.val('').prop('disabled', true).prop('required', false).hide();
                        if (isMaterial) {
                            materialPriceReferenceField.hide();
                            materialPriceReferenceSelect.prop('required', false).val('');
                        }
                    }
                }

                function loadCategories() {
                    categorySelect.empty().append('<option value="">Pilih Kategori</option>').trigger('change.select2');
                    fetch(categoriesUrl, { headers: { 'Accept': 'application/json' } })
                        .then(res => res.json())
                        .then(data => {
                            if (data && data.success && Array.isArray(data.data)) {
                                data.data.forEach(cat => {
                                    categorySelect.append(new Option(cat.name, cat.id, false, false));
                                });
                                categorySelect.trigger('change.select2');
                                toggleDisplayFields();
                            }
                        })
                        .catch(err => console.error('Error loading LF categories:', err));
                }

                async function loadMaterials() {
                    const locationId = locationSelect.val();
                    const categoryId = categorySelect.val();
                    const vendorId = vendorSelect.val();
                    const isDisplay = isDisplayCategory();
                    const isOutsourcing = isOutsourcingLocation();

                    resetDisplayIdentity();
                    materialSelect.empty().append('<option value="">Pilih Material</option>').val(null).trigger('change.select2');
                    materialSizeSelect.empty().append('<option value="">Pilih Lebar Bahan</option>').val(null).trigger('change.select2');

                    if (!locationId || !categoryId) return;
                    if (isOutsourcing && !vendorId) return;

                    try {
                        const url = new URL(materialsUrl, window.location.origin);
                        url.searchParams.set('location_id', locationId);
                        url.searchParams.set('category_id', categoryId);
                        url.searchParams.set('engine', engineName);
                        if (isOutsourcing) url.searchParams.set('vendor_id', vendorId);

                        const response = await fetch(url, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const result = await response.json();
                        if (!response.ok || !result.success) return;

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
                        console.error('Load LF Material Error:', error);
                    }
                }

                async function loadMaterialSizes() {
                    const locationId = locationSelect.val();
                    const categoryId = categorySelect.val();
                    const materialId = materialSelect.val();
                    const vendorId = vendorSelect.val();
                    const isOutsourcing = isOutsourcingLocation();

                    materialSizeSelect.empty().append('<option value="">Pilih Lebar Bahan</option>').val(null).trigger('change.select2');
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
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const result = await response.json();
                        if (!response.ok || !result.success) return;

                        result.data.forEach(function(size) {
                            const optText = size.width + ' cm';
                            const opt = new Option(optText, size.id, false, false);
                            $(opt).attr('data-width', size.width);
                            materialSizeSelect.append(opt);
                            materialPriceReferenceSelect.append(new Option(optText, size.id, false, false));
                        });

                        materialSizeSelect.append(new Option('+ Custom / Input Manual', '__custom__', false, false));
                        materialSizeSelect.trigger('change.select2');
                    } catch (error) {
                        console.error('Load LF Material Size Error:', error);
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
                    laminationSizeSelect.empty().append('<option value="">Pilih Ukuran Laminasi</option>').val(null).trigger('change.select2');
                    laminationCustomWidthInput.val('').prop('disabled', true).prop('required', false).hide();

                    if (!locationId || !categoryId) return;

                    try {
                        const url = new URL(laminationsUrl, window.location.origin);
                        url.searchParams.set('location_id', locationId);
                        url.searchParams.set('category_id', categoryId);

                        const response = await fetch(url, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const result = await response.json();
                        if (!response.ok || !result.success) return;

                        result.data.forEach(lam => {
                            laminationSelect.append(new Option(lam.name, lam.id, false, false));
                        });
                        laminationSelect.val('none').trigger('change.select2');
                    } catch (error) {
                        console.error('Load LF Lamination Error:', error);
                    }
                }

                async function loadLaminationSizes() {
                    const locationId = locationSelect.val();
                    const categoryId = categorySelect.val();
                    const laminationId = laminationSelect.val();

                    laminationSizeSelect.empty().append('<option value="">Pilih Ukuran Laminasi</option>').val(null).trigger('change.select2');
                    laminationCustomWidthInput.val('').prop('disabled', true).prop('required', false).hide();

                    if (!locationId || !categoryId || !laminationId || laminationId === 'none') return;

                    try {
                        const url = new URL(laminationSizesUrl, window.location.origin);
                        url.searchParams.set('location_id', locationId);
                        url.searchParams.set('category_id', categoryId);
                        url.searchParams.set('lamination_id', laminationId);

                        const response = await fetch(url, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const result = await response.json();
                        if (!response.ok || !result.success) return;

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

                        laminationSizeSelect.append(new Option('+ Custom / Input Manual', '__custom__', false, false));
                        laminationSizeSelect.trigger('change.select2');
                    } catch (error) {
                        console.error('Load LF Lamination Size Error:', error);
                    }
                }

                // -------------------------------------------------------------
                // C. ROLL LAYOUT PREVIEW (CANVAS SLIDER & VERTIKAL)
                // -------------------------------------------------------------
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
                const lfPreviewColors = ['#2563eb', '#f97316', '#10b981', '#a855f7', '#e11d48', '#0891b2'];

                let activeLfLayoutData = null;
                let activeLfLayoutRow = 0;
                let lfLayoutPreviewMode = 'slider';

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

                    const bg = context.createLinearGradient(0, 0, cssWidth, cssHeight);
                    bg.addColorStop(0, cardColor);
                    bg.addColorStop(1, mutedColor);
                    context.fillStyle = bg;
                    context.fillRect(0, 0, cssWidth, cssHeight);

                    context.fillStyle = mutedTextColor;
                    context.font = '700 8px sans-serif';
                    context.textAlign = 'left';
                    context.fillText(`BARIS · ${formatNumber(rowLength)} cm`, plotLeft, 13);
                    context.textAlign = 'right';
                    context.fillText(`ROLL · ${formatNumber(rollWidth)} cm`, plotLeft + plotWidth, 13);

                    context.fillStyle = mutedColor;
                    context.fillRect(plotLeft, plotTop, plotWidth, plotHeight);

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
                            const y = plotTop + (Number(layoutItem.x) + (pieceIndex * Number(layoutItem.width))) * scale;
                            const w = Number(layoutItem.length) * scale;
                            const h = Number(layoutItem.width) * scale;

                            drawRoundedRect(x + 1, y + 1, Math.max(0, w - 2), Math.max(0, h - 2), 5);
                            context.fillStyle = color;
                            context.fill();
                            context.strokeStyle = 'rgba(255, 255, 255, 0.92)';
                            context.lineWidth = 1.5;
                            context.stroke();

                            if (w > 58 && h > 30) {
                                const label = `${formatNumber(itemInfo.length || layoutItem.length)} × ${formatNumber(itemInfo.width || layoutItem.width)} cm`;
                                context.font = '700 10px sans-serif';
                                const labelW = Math.min(w - 10, context.measureText(label).width + 14);
                                const labelH = 19;
                                const labelX = x + (w - labelW) / 2;
                                const labelY = y + (h - labelH) / 2;
                                drawRoundedRect(labelX, labelY, labelW, labelH, 6);
                                context.fillStyle = 'rgba(15, 23, 42, 0.7)';
                                context.fill();
                                context.fillStyle = '#ffffff';
                                context.textAlign = 'center';
                                context.textBaseline = 'middle';
                                context.fillText(label, x + w / 2, labelY + labelH / 2, Math.max(20, w - 12));
                            }
                        }
                    });

                    context.strokeStyle = borderColor;
                    context.lineWidth = 1.2;
                    context.strokeRect(plotLeft, plotTop, plotWidth, plotHeight);
                    context.fillStyle = textColor;
                    context.font = '700 8px sans-serif';
                    context.textAlign = 'left';
                    context.fillText('SUSUNAN PRODUK', plotLeft, cssHeight - 2);
                }

                function renderLfLayoutPreviewRow() {
                    if (!activeLfLayoutData) return;
                    const rows = activeLfLayoutData.layout_preview || [];
                    const row = rows[activeLfLayoutRow];
                    if (!row) return;

                    drawLfLayoutRow(layoutPreviewLarge, row, activeLfLayoutData);
                    if (layoutPreviewRowLabel) layoutPreviewRowLabel.textContent = `Baris ${activeLfLayoutRow + 1} dari ${rows.length}`;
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
                        title.style.cssText = 'display:block;margin-bottom:8px;font-size:12px;color:var(--t-base);';
                        title.textContent = `Baris ${index + 1} · ${formatNumber(row.length)} cm`;
                        const canvas = document.createElement('canvas');
                        canvas.width = 1000;
                        canvas.height = 180;
                        section.append(title, canvas);
                        layoutPreviewVertical.appendChild(section);
                        drawLfLayoutRow(canvas, row, activeLfLayoutData);
                    });
                }

                function setLfLayoutPreviewMode(mode) {
                    lfLayoutPreviewMode = mode === 'vertical' ? 'vertical' : 'slider';
                    if (layoutPreviewSlider) layoutPreviewSlider.style.display = lfLayoutPreviewMode === 'slider' ? 'block' : 'none';
                    if (layoutPreviewVertical) layoutPreviewVertical.style.display = lfLayoutPreviewMode === 'vertical' ? 'block' : 'none';
                    layoutPreviewModeButtons.forEach(function(btn) {
                        const isActive = btn.dataset.lfPreviewMode === lfLayoutPreviewMode;
                        btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                        btn.style.borderColor = isActive ? 'var(--primary)' : 'var(--border)';
                        btn.style.color = isActive ? 'var(--primary)' : 'var(--t-base)';
                    });
                    if (lfLayoutPreviewMode === 'vertical') renderLfLayoutPreviewVertical();
                    else renderLfLayoutPreviewRow();
                }

                function updateLfLayoutPreview(resultData) {
                    activeLfLayoutData = resultData;
                    activeLfLayoutRow = 0;
                    const rows = resultData && Array.isArray(resultData.layout_preview) ? resultData.layout_preview : [];
                    const hasPreview = rows.length > 0;

                    if (layoutPreviewTrigger) layoutPreviewTrigger.disabled = !hasPreview;
                    const triggerLabel = document.getElementById('lfLayoutPreviewTriggerLabel');
                    if (triggerLabel) {
                        triggerLabel.textContent = hasPreview
                            ? 'Klik untuk melihat posisi produk pada setiap baris roll.'
                            : 'Lengkapi spesifikasi untuk menghitung susunan roll.';
                    }

                    const rollLabel = resultData ? `${formatNumber(resultData.material_width)} cm` : '- cm';
                    const rowsLabel = resultData ? `${formatNumber(resultData.total_rows, 0)} baris` : '- baris';
                    const prodLenLabel = resultData ? `${formatNumber(Number(resultData.production_length) / 100)} m` : '- m';

                    const setTxt = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
                    setTxt('lfLayoutPreviewTriggerRoll', resultData ? rollLabel + ' roll' : '- cm roll');
                    setTxt('lfLayoutPreviewTriggerRows', rowsLabel);
                    setTxt('lfLayoutPreviewTriggerLength', resultData ? prodLenLabel + ' produksi' : '- m produksi');
                    setTxt('lfLayoutPreviewRollWidth', rollLabel);
                    setTxt('lfLayoutPreviewRowCount', rowsLabel);
                    setTxt('lfLayoutPreviewProductionLength', prodLenLabel);

                    if (hasPreview && layoutPreviewThumbnail) {
                        drawLfLayoutRow(layoutPreviewThumbnail, rows[0], resultData);
                    } else if (layoutPreviewThumbnail) {
                        const ctx = layoutPreviewThumbnail.getContext('2d');
                        ctx.clearRect(0, 0, layoutPreviewThumbnail.width, layoutPreviewThumbnail.height);
                    }

                    if (layoutPreviewSummary && resultData) {
                        layoutPreviewSummary.textContent = `${(resultData.size_items || []).length} varian ukuran · posisi disusun sesuai lebar bahan`;
                    }
                    if (layoutPreviewLegend && resultData) {
                        layoutPreviewLegend.innerHTML = '';
                        (resultData.size_items || []).forEach(function(item, index) {
                            const entry = document.createElement('span');
                            entry.style.cssText = 'display:inline-flex;align-items:center;gap:6px;padding:5px 8px;border:1px solid var(--border);border-radius:7px;font-size:11px;color:var(--t-base);';
                            const swatch = document.createElement('span');
                            swatch.style.cssText = `width:10px;height:10px;border-radius:3px;background:${lfPreviewColors[index % lfPreviewColors.length]};`;
                            const label = document.createElement('span');
                            label.textContent = `${formatNumber(item.length)} × ${formatNumber(item.width)} cm · ${formatNumber(item.qty, 0)} pcs`;
                            entry.append(swatch, label);
                            layoutPreviewLegend.appendChild(entry);
                        });
                    }
                }

                if (layoutPreviewTrigger) {
                    layoutPreviewTrigger.addEventListener('click', function() {
                        if (!activeLfLayoutData || !layoutPreviewModal) return;
                        activeLfLayoutRow = 0;
                        layoutPreviewModal.classList.add('is-open');
                        layoutPreviewModal.setAttribute('aria-hidden', 'false');
                        setLfLayoutPreviewMode('slider');
                    });
                }
                if (layoutPreviewPrevious) {
                    layoutPreviewPrevious.addEventListener('click', function() {
                        activeLfLayoutRow = Math.max(0, activeLfLayoutRow - 1);
                        renderLfLayoutPreviewRow();
                    });
                }
                if (layoutPreviewNext) {
                    layoutPreviewNext.addEventListener('click', function() {
                        activeLfLayoutRow = Math.min((activeLfLayoutData?.layout_preview || []).length - 1, activeLfLayoutRow + 1);
                        renderLfLayoutPreviewRow();
                    });
                }
                layoutPreviewModeButtons.forEach(btn => btn.addEventListener('click', () => setLfLayoutPreviewMode(btn.dataset.lfPreviewMode)));
                layoutPreviewCloseButtons.forEach(btn => btn.addEventListener('click', function() {
                    if (!layoutPreviewModal) return;
                    layoutPreviewModal.classList.remove('is-open');
                    layoutPreviewModal.setAttribute('aria-hidden', 'true');
                }));
                if (layoutPreviewModal) {
                    layoutPreviewModal.addEventListener('click', function(e) {
                        if (e.target === layoutPreviewModal) {
                            layoutPreviewModal.classList.remove('is-open');
                            layoutPreviewModal.setAttribute('aria-hidden', 'true');
                        }
                    });
                }

                // -------------------------------------------------------------
                // D. KOMPONEN TAMBAHAN DINAMIS
                // -------------------------------------------------------------
                function addAdditionalComponent() {
                    const index = compIdx++;
                    const componentHtml = `
                        <div class="additional-component-item" data-component-index="${index}"
                            style="border: 1px solid var(--border); border-radius: 12px; padding: 18px; margin-bottom: 14px; background: var(--bg-muted);">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px;">
                                <div style="font-size: 13.5px; font-weight: 700; color: var(--t-base);">
                                    Komponen Tambahan #<span class="additional-component-number">${index + 1}</span>
                                </div>
                                <button type="button" class="btn btn-danger btn-remove-additional-component" style="padding: 4px 8px; font-size: 12px;">
                                    <i class="bi bi-trash3-fill"></i> Hapus
                                </button>
                            </div>

                            <div class="form-grid">
                                <div class="field">
                                    <label class="field-label" for="lf_additional_component_type_${index}">Tipe</label>
                                    <select id="lf_additional_component_type_${index}" name="additional_components[${index}][type]"
                                        class="select select2 additional-component-type">
                                        <option value=""></option>
                                        <option value="Material">Material</option>
                                        <option value="Finishing">Finishing</option>
                                        <option value="Jasa Pemasangan">Jasa Pemasangan</option>
                                    </select>
                                </div>

                                <div class="field">
                                    <label class="field-label" for="lf_additional_component_name_${index}">Nama Komponen</label>
                                    <input type="text" id="lf_additional_component_name_${index}" name="additional_components[${index}][name]"
                                        class="input additional-component-name" placeholder="Contoh: Mata Ayam / Keling" autocomplete="off">
                                </div>

                                <div class="field">
                                    <label class="field-label" for="lf_additional_component_qty_${index}">Qty</label>
                                    <input type="number" id="lf_additional_component_qty_${index}" name="additional_components[${index}][qty]"
                                        class="input additional-component-qty" min="1" step="1" value="1">
                                </div>

                                <div class="field">
                                    <label class="field-label" for="lf_additional_component_price_type_${index}">Tipe Harga</label>
                                    <select id="lf_additional_component_price_type_${index}" name="additional_components[${index}][price_type]"
                                        class="select select2 additional-component-price-type">
                                        <option value="unit_price" selected>Harga Satuan (Rp)</option>
                                        <option value="hpp_margin">HPP + Margin %</option>
                                    </select>
                                </div>
                            </div>

                            <div class="additional-component-unit-price-wrapper" style="margin-top: 14px;">
                                <div class="field" style="margin-bottom: 0;">
                                    <label class="field-label" for="lf_additional_component_unit_price_${index}">Harga Satuan (Rp)</label>
                                    <input type="text" id="lf_additional_component_unit_price_${index}" name="additional_components[${index}][unit_price]"
                                        class="input additional-component-unit-price" inputmode="numeric" placeholder="Contoh: 15.000">
                                    <small class="field-help">Harga jual per unit komponen.</small>
                                </div>
                            </div>

                            <div class="additional-component-hpp-margin-wrapper" style="display: none; margin-top: 14px;">
                                <div class="form-grid">
                                    <div class="field">
                                        <label class="field-label" for="lf_additional_component_hpp_${index}">HPP / Unit (Rp)</label>
                                        <input type="text" id="lf_additional_component_hpp_${index}" name="additional_components[${index}][hpp]"
                                            class="input additional-component-hpp" inputmode="numeric" placeholder="Contoh: 10.000">
                                    </div>
                                    <div class="field">
                                        <label class="field-label" for="lf_additional_component_margin_${index}">Margin</label>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <input type="number" id="lf_additional_component_margin_${index}" name="additional_components[${index}][margin]"
                                                class="input additional-component-margin" min="0" max="99.99" step="0.01" placeholder="Contoh: 40">
                                            <span>%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="field" style="margin-top: 10px; margin-bottom: 0;">
                                    <label class="field-label">Harga Jual / Unit (Otomatis)</label>
                                    <input type="text" class="input additional-component-calculated-price" value="Rp 0" readonly>
                                </div>
                            </div>
                        </div>
                    `;

                    compContainer.insertAdjacentHTML('beforeend', componentHtml);
                    const component = compContainer.lastElementChild;
                    $(component).find('.select2').select2({ width: '100%', placeholder: 'Pilih...' });

                    const priceTypeSel = component.querySelector('.additional-component-price-type');
                    const unitWrap = component.querySelector('.additional-component-unit-price-wrapper');
                    const hppWrap = component.querySelector('.additional-component-hpp-margin-wrapper');
                    const hppInp = component.querySelector('.additional-component-hpp');
                    const unitInp = component.querySelector('.additional-component-unit-price');
                    const marginInp = component.querySelector('.additional-component-margin');
                    const calcInp = component.querySelector('.additional-component-calculated-price');

                    const fmtNum = val => {
                        const raw = String(val || '').replace(/\D/g, '');
                        return raw ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(raw)) : '';
                    };
                    const recalc = () => {
                        if (priceTypeSel.value !== 'hpp_margin') { calcInp.value = 'Rp 0'; return; }
                        const hpp = Number(String(hppInp.value || '').replace(/\./g, '')) || 0;
                        const m = Number(marginInp.value) || 0;
                        if (hpp <= 0 || m <= 0 || m >= 100) { calcInp.value = 'Rp 0'; return; }
                        calcInp.value = mpFormatRupiah(hpp / (1 - (m / 100)));
                    };

                    unitInp.addEventListener('input', function() { this.value = fmtNum(this.value); triggerRealtimeCalculation(); });
                    hppInp.addEventListener('input', function() { this.value = fmtNum(this.value); recalc(); triggerRealtimeCalculation(); });
                    marginInp.addEventListener('input', function() { recalc(); triggerRealtimeCalculation(); });
                    $(priceTypeSel).on('change', function() {
                        if (this.value === 'hpp_margin') {
                            unitWrap.style.display = 'none';
                            hppWrap.style.display = 'block';
                            recalc();
                        } else {
                            unitWrap.style.display = 'block';
                            hppWrap.style.display = 'none';
                            calcInp.value = 'Rp 0';
                        }
                        triggerRealtimeCalculation();
                    });
                    $(component).find('.additional-component-type').on('change', triggerRealtimeCalculation);
                    component.querySelector('.additional-component-name').addEventListener('input', triggerRealtimeCalculation);
                    component.querySelector('.additional-component-qty').addEventListener('input', triggerRealtimeCalculation);

                    component.querySelector('.btn-remove-additional-component').addEventListener('click', function() {
                        $(component).find('.select2-hidden-accessible').each(function() { $(this).select2('destroy'); });
                        component.remove();
                        compContainer.querySelectorAll('.additional-component-item').forEach((c, i) => {
                            const n = c.querySelector('.additional-component-number');
                            if (n) n.textContent = i + 1;
                        });
                        triggerRealtimeCalculation();
                    });
                }

                if (addCompBtn) addCompBtn.addEventListener('click', addAdditionalComponent);

                // -------------------------------------------------------------
                // E. REAL-TIME CALCULATION ENGINE (AJAX KE ADMIN_STORE_LF)
                // -------------------------------------------------------------
                async function executeRealtimeCalculation() {
                    const requestRevision = calculationRevision;
                    const locId = locationSelect.val();
                    const catId = categorySelect.val();
                    const matId = materialSelect.val();
                    const isDisplay = isDisplayCategory();
                    const isOutsourcing = isOutsourcingLocation();
                    const vendorId = vendorSelect.val();

                    let isReady = true;
                    if (!locId || !catId || !matId) isReady = false;
                    if (isOutsourcing && !vendorId) isReady = false;

                    const q = parseInt(qtyInput.value, 10) || 0;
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

                    const lamVal = laminationSelect.val();
                    if (lamVal && lamVal !== 'none') {
                        const lamSizeVal = laminationSizeSelect.val();
                        if (!lamSizeVal) isReady = false;
                        else if (lamSizeVal === '__custom__' && (parseFloat(laminationCustomWidthInput.val()) || 0) <= 0) {
                            isReady = false;
                        }
                    }

                    if (!isReady) {
                        window.mpEstimatorState.largeFormat.lastResult = null;
                        window.mpEstimatorState.largeFormat.lastError = null;
                        updateLfLayoutPreview(null);
                        updateLfStatusBadge('Lengkapi Spesifikasi & Ukuran');
                        document.dispatchEvent(new CustomEvent('mp:large-format-error', { detail: null }));
                        return;
                    }

                    // Pre-flight check: pastikan lebar seluruh ukuran produk tidak melebihi lebar bahan tersedia
                    if (!isDisplay) {
                        const matWidth = materialSizeSelect.val() === '__custom__'
                            ? (parseFloat(materialCustomWidthInput.val()) || 0)
                            : (parseFloat(materialSizeSelect.find(':selected').data('width')) || 0);
                        const sizeItems = readLfSizeItems().items || [];
                        const invalidSizeIdx = matWidth > 0 ? sizeItems.findIndex(item => item.width > matWidth) : -1;

                        if (invalidSizeIdx !== -1) {
                            const badItem = sizeItems[invalidSizeIdx];
                            const errMsg = `Lebar produk ${badItem.width.toFixed(2)} cm melebihi lebar bahan ${matWidth.toFixed(2)} cm.`;
                            const isPrimaryItem = invalidSizeIdx === 0;
                            const errorPayload = {
                                message: errMsg,
                                canSwap: isPrimaryItem && (badItem.length <= matWidth && badItem.length > 0),
                                swapLength: badItem.width,
                                swapWidth: badItem.length,
                                matWidth: matWidth,
                                canDisableLamination: false
                            };
                            window.mpEstimatorState.largeFormat.lastResult = null;
                            window.mpEstimatorState.largeFormat.lastError = errorPayload;
                            updateLfLayoutPreview(null);
                            updateLfStatusBadge(errMsg);
                            document.dispatchEvent(new CustomEvent('mp:large-format-error', { detail: errorPayload }));
                            return;
                        }
                    }

                    if (isCalculating) return;
                    isCalculating = true;
                    updateLfStatusBadge('Menghitung estimasi Large Format...');

                    try {
                        const formData = new FormData(form);
                        formData.set('location_id', locId);
                        formData.set('price_type', priceTypeSelect.val() || 'general');
                        formData.set('discount_type', 'none');
                        formData.set('discount_value', '0');

                        if (!isDisplay) {
                            const sizeItems = readLfSizeItems().items;
                            formData.delete('size_items');
                            sizeItems.forEach(function(item, index) {
                                formData.set(`size_items[${index}][length]`, String(item.length));
                                formData.set(`size_items[${index}][width]`, String(item.width));
                                formData.set(`size_items[${index}][qty]`, String(item.qty));
                            });
                        }

                        if (materialSizeSelect.val() === '__custom__') {
                            const refSizeId = isOutsourcing ? materialPriceReferenceSelect.val() : materialPriceSizeInput.val();
                            formData.delete('material_size_id');
                            formData.set('material_price_size_id', refSizeId || '');
                            formData.set('material_custom_width', materialCustomWidthInput.val() || '');
                        }

                        if (laminationSizeSelect.val() === '__custom__') {
                            formData.delete('lamination_size_id');
                            formData.set('lamination_price_size_id', laminationPriceSizeInput.val() || '');
                            formData.set('lamination_custom_width', laminationCustomWidthInput.val() || '');
                        }

                        if (formData.get('lamination_id') === 'none') {
                            formData.set('lamination_id', '');
                            formData.set('lamination_size_id', '');
                        }

                        compContainer.querySelectorAll('.additional-component-item').forEach(function(comp) {
                            const type = String(comp.querySelector('.additional-component-type')?.value || '').trim();
                            const name = String(comp.querySelector('.additional-component-name')?.value || '').trim();
                            const qty = String(comp.querySelector('.additional-component-qty')?.value || '').trim();
                            const priceType = String(comp.querySelector('.additional-component-price-type')?.value || '').trim();
                            const unitPrice = String(comp.querySelector('.additional-component-unit-price')?.value || '').trim();
                            const hpp = String(comp.querySelector('.additional-component-hpp')?.value || '').trim();
                            const margin = String(comp.querySelector('.additional-component-margin')?.value || '').trim();

                            if (!type && !name && qty === '1' && priceType === 'unit_price' && !unitPrice && !hpp && !margin) {
                                comp.querySelectorAll('[name^="additional_components["]').forEach(f => formData.delete(f.name));
                            }
                        });

                        compContainer.querySelectorAll('.additional-component-unit-price, .additional-component-hpp').forEach(inp => {
                            formData.set(inp.name, String(inp.value || '').replace(/\./g, ''));
                        });

                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            body: formData
                        });

                        const res = await response.json();
                        if (requestRevision !== calculationRevision) return;

                        if (!response.ok || !res.success) {
                            const errMsg = res.message || (res.errors ? Object.values(res.errors).flat().join(', ') : 'Kalkulasi belum dapat dihitung');
                            const currentL = parseFloat(lengthInput.value) || 0;
                            const currentW = parseFloat(widthInput.value) || 0;
                            const selectedMatOpt = materialSizeSelect.find(':selected');
                            const matWidth = materialSizeSelect.val() === '__custom__'
                                ? (parseFloat(materialCustomWidthInput.val()) || 0)
                                : (parseFloat(selectedMatOpt.data('width')) || 0);
                            const isOutdoor = categorySelect.find(':selected').text().toLowerCase().includes('outdoor');

                            const errorPayload = {
                                message: errMsg,
                                canSwap: (matWidth > 0 && currentW > matWidth && currentL <= matWidth && currentL > 0),
                                swapLength: currentW,
                                swapWidth: currentL,
                                matWidth: matWidth,
                                canDisableLamination: (errMsg.toLowerCase().includes('laminasi') && (errMsg.includes('belum tersedia') || isOutdoor))
                            };

                            window.mpEstimatorState.largeFormat.lastResult = null;
                            window.mpEstimatorState.largeFormat.lastError = errorPayload;
                            updateLfLayoutPreview(null);
                            updateLfStatusBadge(errMsg);
                            document.dispatchEvent(new CustomEvent('mp:large-format-error', { detail: errorPayload }));
                            return;
                        }

                        const resultData = res.data;
                        window.mpEstimatorState.largeFormat.lastError = null;
                        window.mpEstimatorState.largeFormat.lastResult = resultData;
                        updateLfLayoutPreview(resultData);
                        updateLfStatusBadge(`Item LF Siap: ${mpFormatRupiah(resultData.subtotal || resultData.grand_total)}`);
                        document.dispatchEvent(new CustomEvent('mp:large-format-calculated', { detail: resultData }));
                    } catch (err) {
                        console.error('Large Format Calculation Error:', err);
                        if (requestRevision === calculationRevision) {
                            const errMsg = 'Gagal menghitung estimasi Large Format. Periksa kembali ukuran atau spesifikasi bahan.';
                            const errorPayload = {
                                message: errMsg,
                                canSwap: false,
                                canDisableLamination: false
                            };
                            window.mpEstimatorState.largeFormat.lastResult = null;
                            window.mpEstimatorState.largeFormat.lastError = errorPayload;
                            updateLfLayoutPreview(null);
                            updateLfStatusBadge('Gagal menghitung estimasi');
                            document.dispatchEvent(new CustomEvent('mp:large-format-error', { detail: errorPayload }));
                        }
                    } finally {
                        isCalculating = false;
                        if (requestRevision !== calculationRevision) {
                            clearTimeout(calcDebounceTimer);
                            calcDebounceTimer = setTimeout(executeRealtimeCalculation, 0);
                        }
                    }
                }

                function triggerRealtimeCalculation() {
                    clearTimeout(calcDebounceTimer);
                    calculationRevision++;
                    window.mpEstimatorState.largeFormat.lastResult = null;
                    calcDebounceTimer = setTimeout(executeRealtimeCalculation, 350);
                }

                // Event Bindings Form LF
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    executeRealtimeCalculation();
                });

                locationSelect.on('change', function() {
                    toggleVendorField();
                    loadMaterials();
                    loadLaminations();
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
                        const selectedOpt = this.options[this.selectedIndex];
                        displayConfigurationInput.val(selectedOpt?.dataset.configurationId || '');
                        displayProductInput.val(selectedOpt?.dataset.displayProductId || '');
                        displayComponentInput.val(selectedOpt?.dataset.componentId || '');
                        displayComponentTypeInput.val(selectedOpt?.dataset.componentType || '');
                        materialSizeSelect.empty().append('<option value=""></option>').val(null).trigger('change.select2');
                        triggerRealtimeCalculation();
                        return;
                    }
                    resetDisplayIdentity();
                    loadMaterialSizes();
                    triggerRealtimeCalculation();
                });

                materialSizeSelect.on('change', function() {
                    const val = this.value;
                    if (val && val !== '__custom__') materialPriceSizeInput.val(val);
                    else if (!val) materialPriceSizeInput.val('');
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
                    if (val && val !== '__custom__') laminationPriceSizeInput.val(val);
                    else if (!val) laminationPriceSizeInput.val('');
                    toggleCustomWidth('lamination');
                    triggerRealtimeCalculation();
                });

                priceTypeSelect.on('change', triggerRealtimeCalculation);
                lengthInput.addEventListener('input', triggerRealtimeCalculation);
                widthInput.addEventListener('input', triggerRealtimeCalculation);
                qtyInput.addEventListener('input', triggerRealtimeCalculation);
                if (estTimeInput) estTimeInput.addEventListener('input', triggerRealtimeCalculation);
                materialCustomWidthInput.on('input', triggerRealtimeCalculation);
                laminationCustomWidthInput.on('input', triggerRealtimeCalculation);

                function resetLfForm() {
                    clearTimeout(calcDebounceTimer);
                    calculationRevision++;
                    window.mpEstimatorState.largeFormat.lastResult = null;

                    form.reset();
                    clearLfSizeItems();
                    vendorSelect.val('').trigger('change.select2');
                    categorySelect.val('').trigger('change.select2');
                    materialSelect.empty().append('<option value="">Pilih Material</option>').val('').trigger('change.select2');
                    materialSizeSelect.empty().append('<option value="">Pilih Lebar Bahan</option>').val('').trigger('change.select2');
                    laminationSelect.val('none').trigger('change.select2');
                    laminationSizeSelect.empty().append('<option value="">Pilih Ukuran Laminasi</option>').val('').trigger('change.select2');

                    materialPriceSizeInput.val('');
                    laminationPriceSizeInput.val('');
                    resetDisplayIdentity();

                    materialCustomWidthInput.val('').prop('disabled', true).prop('required', false).hide();
                    materialPriceReferenceField.hide();
                    materialPriceReferenceSelect.empty().append('<option value=""></option>').val('');
                    laminationCustomWidthInput.val('').prop('disabled', true).prop('required', false).hide();

                    compContainer.querySelectorAll('.additional-component-item').forEach(comp => {
                        $(comp).find('.select2-hidden-accessible').each(function() { $(this).select2('destroy'); });
                        comp.remove();
                    });
                    compIdx = 0;

                    toggleVendorField();
                    toggleDisplayFields();
                    updateLfLayoutPreview(null);
                    updateLfStatusBadge('Kalkulasi Otomatis Siap');
                }

                if (btnResetForm) btnResetForm.addEventListener('click', resetLfForm);

                document.getElementById('mp_btnSwapLfDimensions')?.addEventListener('click', function() {
                    const oldL = lengthInput.value;
                    const oldW = widthInput.value;
                    if (!oldL && !oldW) return;
                    lengthInput.value = oldW;
                    widthInput.value = oldL;
                    triggerRealtimeCalculation();
                });

                document.getElementById('mp_btnDisableLfLamination')?.addEventListener('click', function() {
                    laminationSelect.val('none').trigger('change.select2');
                });

                toggleVendorField();
                loadCategories();

                // -------------------------------------------------------------
                // F. PRICE LIST LARGE FORMAT & DISPLAY (TABEL BAWAH)
                // -------------------------------------------------------------
                let priceListRaw = @json($lfPriceList ?? null);
                let displayPriceListRaw = @json($lfDisplayPriceList ?? null);

                let plState = {
                    scope: 'roll',
                    category: '{{ $defaultLfCat ?? 'Indoor' }}',
                    displayProduct: 'all',
                    group: 'all',
                    search: '',
                    page: 1,
                    pageSize: 10
                };

                const btnScopeRoll = document.getElementById('lf_btnScopeRoll');
                const btnScopeDisplay = document.getElementById('lf_btnScopeDisplay');
                const wrapFilterCategory = document.getElementById('lf_wrapFilterCategory');
                const wrapFilterDisplay = document.getElementById('lf_wrapFilterDisplay');
                const rollTableWrapper = document.getElementById('lf_rollTableWrapper');
                const displayTableWrapper = document.getElementById('lf_displayTableWrapper');
                const priceListTitle = document.getElementById('lf_priceListTitle');
                const priceListSubtitle = document.getElementById('lf_priceListSubtitle');
                const btnPriceTypePlain = document.getElementById('lf_btnPriceTypePlain');

                const plCatSelect = $('#lf_priceListCategoryFilter');
                const plDisplaySelect = $('#lf_priceListDisplayFilter');
                const plPageSizeSelect = $('#lf_priceListPageSize');
                const plSearchInput = document.getElementById('lf_priceListSearch');
                const plSearchClear = document.getElementById('lf_priceListSearchClear');
                const plTableBody = document.getElementById('lfPriceListBody');
                const plDisplayTableBody = document.getElementById('lf_displayPriceListBody');
                const plInfo = document.getElementById('lf_priceListInfo');
                const plPagination = document.getElementById('lf_priceListPagination');
                const currentCatBadge = document.getElementById('lf_currentCatBadge');

                function formatPlRupiah(val) {
                    if (val === null || val === undefined || isNaN(val) || Number(val) <= 0) {
                        return '<span style="color:var(--t-muted); opacity:0.4;">-</span>';
                    }
                    return 'Rp ' + Math.round(Number(val)).toLocaleString('id-ID');
                }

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
                        if (priceListTitle) priceListTitle.textContent = 'Price List Cetak Large Format';
                        if (priceListSubtitle) priceListSubtitle.textContent = 'Daftar HPP (Bahan & Ongkos Cetak) dan Rekomendasi Harga Jual (Harga Umum, Divisi, & Polos).';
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
                                document.querySelectorAll('#lf_priceTypeTabWrap .matrix-tab-btn').forEach(b => {
                                    b.classList.toggle('is-active', b.getAttribute('data-group') === 'all');
                                });
                            }
                        }
                        if (priceListTitle) priceListTitle.textContent = 'Price List Paket Produk Display Large Format';
                        if (priceListSubtitle) priceListSubtitle.textContent = 'Daftar Rekomendasi Harga Jual Paket Display (Roll Up Banner, X-Banner, dll) berdasarkan Komponen Bahan & Rangka.';
                        if (plSearchInput) plSearchInput.placeholder = 'Cari produk / bahan / rangka...';
                    }

                    renderPriceList();
                }

                if (btnScopeRoll) btnScopeRoll.addEventListener('click', () => switchScope('roll'));
                if (btnScopeDisplay) btnScopeDisplay.addEventListener('click', () => switchScope('display'));

                function updateColumnVisibility() {
                    if (plState.scope === 'roll') {
                        const table = document.getElementById('lfPriceListTable');
                        if (!table) return;
                        const showGen = (plState.group === 'all' || plState.group === 'general');
                        const showDiv = (plState.group === 'all' || plState.group === 'division');
                        const showPlain = (plState.group === 'all' || plState.group === 'plain');

                        table.querySelectorAll('.col-price-general').forEach(el => el.classList.toggle('col-hide', !showGen));
                        table.querySelectorAll('.col-price-division').forEach(el => el.classList.toggle('col-hide', !showDiv));
                        table.querySelectorAll('.col-price-plain').forEach(el => el.classList.toggle('col-hide', !showPlain));
                    } else {
                        const table = document.getElementById('lf_displayPriceListTable');
                        if (!table) return;
                        const showGen = (plState.group === 'all' || plState.group === 'general');
                        const showDiv = (plState.group === 'all' || plState.group === 'division');

                        table.querySelectorAll('.col-display-col-gen').forEach(el => el.classList.toggle('col-hide', !showGen));
                        table.querySelectorAll('.col-display-col-div').forEach(el => el.classList.toggle('col-hide', !showDiv));
                    }
                }

                function renderPriceList() {
                    if (plState.scope === 'roll') renderRollPriceList();
                    else renderDisplayPriceList();
                }

                function renderRollPriceList() {
                    if (!plTableBody || !priceListRaw || !Array.isArray(priceListRaw.details)) {
                        if (plTableBody) plTableBody.innerHTML = '<tr><td colspan="10" style="text-align:center; padding:28px; color:var(--t-muted);">Data price list belum tersedia.</td></tr>';
                        return;
                    }

                    const filtered = priceListRaw.details.filter(item => {
                        const matchCat = (plState.category === 'all') || (item.category_name === plState.category);
                        const matchSearch = (!plState.search) ||
                            (item.material_name && item.material_name.toLowerCase().includes(plState.search.toLowerCase())) ||
                            (item.widths_label && item.widths_label.toLowerCase().includes(plState.search.toLowerCase()));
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

                    if (currentCatBadge) {
                        currentCatBadge.innerHTML = `<i class="bi bi-folder2-open me-1"></i> Kategori: ${plState.category === 'all' ? 'Semua' : plState.category}`;
                    }

                    if (pageItems.length === 0) {
                        plTableBody.innerHTML = `
                            <tr>
                                <td colspan="10" style="text-align: center; padding: 42px 16px; color: var(--t-muted);">
                                    <div style="font-size: 28px; margin-bottom: 8px; opacity: 0.6;"><i class="bi bi-inbox-fill"></i></div>
                                    <div style="font-size: 14px; font-weight: 700; color: var(--t-base); margin-bottom: 4px;">Material Tidak Ditemukan</div>
                                    <div style="font-size: 12.5px;">Tidak ada material yang cocok dengan filter kategori atau kata kunci pencarian.</div>
                                </td>
                            </tr>
                        `;
                    } else {
                        let tbodyHtml = '';
                        pageItems.forEach((item, idx) => {
                            const no = startIdx + idx + 1;
                            let widthsHtml = '-';
                            if (Array.isArray(item.widths) && item.widths.length > 0) {
                                widthsHtml = item.widths.map(w => `<span class="lf-width-badge">${w}</span>`).join('');
                            }

                            tbodyHtml += `
                                <tr>
                                    <td class="details-digital-sticky details-digital-col-no" style="text-align:center; color:var(--t-muted); font-size:12px;">${no}</td>
                                    <td class="details-digital-sticky details-digital-col-material font-semibold" style="font-weight:700; color:var(--t-base);">
                                        <div style="display:flex; flex-direction:column; gap:3px;">
                                            <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                                                <span>${item.material_name}</span>
                                                ${plState.category === 'all' ? `<span class="badge" style="font-size:10px; padding:2px 6px; background:var(--bg-muted); color:var(--t-muted); border:1px solid var(--border);">${item.category_name}</span>` : ''}
                                            </div>
                                            ${item.vendor_name ? `<span style="font-size:10.5px; color:var(--primary); font-weight:600;"><i class="bi bi-building"></i> Vendor: ${item.vendor_name}</span>` : ''}
                                        </div>
                                    </td>
                                    <td style="text-align:center;"><div style="display:flex; flex-wrap:wrap; gap:3px; justify-content:center;">${widthsHtml}</div></td>
                                    <td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.price_per_meter)}</td>
                                    <td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.production_cost)}</td>
                                    <td class="details-digital-cost" style="text-align:right;">${formatPlRupiah(item.finishing_cost)}</td>
                                    <td class="details-digital-cost details-digital-cost-total" style="text-align:right; font-weight:700;">${formatPlRupiah(item.total_cost || item.vendor_price)}</td>
                                    <td class="details-digital-price col-price-general" style="text-align:right;">${formatPlRupiah(item.general_price)}</td>
                                    <td class="details-digital-price col-price-division" style="text-align:right;">${formatPlRupiah(item.division_price)}</td>
                                    <td class="details-digital-price col-price-plain" style="text-align:right;">${formatPlRupiah(item.plain_price)}</td>
                                </tr>
                            `;
                        });
                        plTableBody.innerHTML = tbodyHtml;
                    }

                    updateColumnVisibility();
                    const catLabel = plState.category === 'all' ? 'Semua Kategori' : `Kategori: ${plState.category}`;
                    plInfo.innerHTML = totalItems > 0
                        ? `<i class="bi bi-info-circle me-1 text-primary"></i> Menampilkan <strong>${startIdx + 1}</strong> sampai <strong>${endIdx}</strong> dari <strong>${totalItems}</strong> material (${catLabel})`
                        : `<i class="bi bi-info-circle me-1 text-muted"></i> Tidak ada material (${catLabel})`;

                    renderPaginationButtons(totalPages, totalItems);
                }

                function renderDisplayPriceList() {
                    if (!plDisplayTableBody || !displayPriceListRaw || !Array.isArray(displayPriceListRaw.details)) {
                        if (plDisplayTableBody) plDisplayTableBody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:28px; color:var(--t-muted);">Data paket display belum tersedia.</td></tr>';
                        return;
                    }

                    const filtered = displayPriceListRaw.details.filter(item => {
                        const matchProd = (plState.displayProduct === 'all') || (item.display_name === plState.displayProduct);
                        const matchSearch = (!plState.search) ||
                            (item.display_name && item.display_name.toLowerCase().includes(plState.search.toLowerCase())) ||
                            (item.component_name && item.component_name.toLowerCase().includes(plState.search.toLowerCase()));
                        return matchProd && matchSearch;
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
                        currentCatBadge.innerHTML = `<i class="bi bi-box-seam me-1"></i> Display: ${plState.displayProduct === 'all' ? 'Semua Produk' : plState.displayProduct}`;
                    }

                    if (pageItems.length === 0) {
                        plDisplayTableBody.innerHTML = `
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 42px 16px; color: var(--t-muted);">
                                    <div style="font-size: 28px; margin-bottom: 8px; opacity: 0.6;"><i class="bi bi-inbox-fill"></i></div>
                                    <div style="font-size: 14px; font-weight: 700; color: var(--t-base); margin-bottom: 4px;">Paket Display Tidak Ditemukan</div>
                                    <div style="font-size: 12.5px;">Tidak ada paket display yang cocok dengan filter atau kata kunci pencarian.</div>
                                </td>
                            </tr>
                        `;
                    } else {
                        let tbodyHtml = '';
                        pageItems.forEach((item, idx) => {
                            const no = startIdx + idx + 1;
                            tbodyHtml += `
                                <tr>
                                    <td class="details-digital-sticky details-digital-col-no" style="text-align:center; color:var(--t-muted); font-size:12px;">${no}</td>
                                    <td class="details-digital-sticky details-digital-col-material font-semibold" style="font-weight:700; color:var(--t-base);">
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
                                                    ? `<span><i class="bi bi-info-circle text-warning me-1"></i>Hanya unit standing display / frame</span>`
                                                    : `<span><i class="bi bi-check2-circle text-success me-1"></i>Sudah termasuk Cetak &amp; Rangka Display</span>`}
                                                ${item.cost_rangka > 0 ? `<span style="opacity:0.75;">· Biaya Rangka: ${formatPlRupiah(item.cost_rangka)}</span>` : ''}
                                            </div>
                                        </div>
                                    </td>
                                    <td style="text-align:center;">
                                        <div style="display:flex; flex-direction:column; gap:2px; align-items:center;">
                                            <span style="font-weight:700; font-size:13px; color:var(--t-base);">${item.size_label}</span>
                                            <span style="font-size:11px; color:var(--t-muted);">Isi: 1 unit / set</span>
                                        </div>
                                    </td>
                                    <td class="details-digital-price col-display-col-gen" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.general_price)}</td>
                                    <td class="details-digital-price col-display-col-div" style="text-align:right; font-size:13.5px; font-weight:700;">${formatPlRupiah(item.division_price)}</td>
                                </tr>
                            `;
                        });
                        plDisplayTableBody.innerHTML = tbodyHtml;
                    }

                    updateColumnVisibility();
                    const prodLabel = plState.displayProduct === 'all' ? 'Semua Produk' : `Produk: ${plState.displayProduct}`;
                    plInfo.innerHTML = totalItems > 0
                        ? `<i class="bi bi-info-circle me-1 text-primary"></i> Menampilkan <strong>${startIdx + 1}</strong> sampai <strong>${endIdx}</strong> dari <strong>${totalItems}</strong> paket display (${prodLabel})`
                        : `<i class="bi bi-info-circle me-1 text-muted"></i> Tidak ada paket display (${prodLabel})`;

                    renderPaginationButtons(totalPages, totalItems);
                }

                function renderPaginationButtons(totalPages, totalItems) {
                    if (!plPagination) return;
                    if (totalItems <= 0 || totalPages <= 1 || plState.pageSize === 'all') {
                        plPagination.innerHTML = '';
                        return;
                    }

                    let pagHtml = `<button type="button" class="price-page-btn" ${plState.page <= 1 ? 'disabled' : ''} data-page="${plState.page - 1}"><i class="bi bi-chevron-left"></i></button>`;
                    const maxBtns = 5;
                    let startPage = Math.max(1, plState.page - 2);
                    let endPage = Math.min(totalPages, startPage + maxBtns - 1);
                    if (endPage - startPage < maxBtns - 1) startPage = Math.max(1, endPage - maxBtns + 1);

                    if (startPage > 1) {
                        pagHtml += `<button type="button" class="price-page-btn" data-page="1">1</button>`;
                        if (startPage > 2) pagHtml += `<span style="color:var(--t-muted); padding:0 3px;">...</span>`;
                    }
                    for (let p = startPage; p <= endPage; p++) {
                        pagHtml += `<button type="button" class="price-page-btn ${p === plState.page ? 'is-active' : ''}" data-page="${p}">${p}</button>`;
                    }
                    if (endPage < totalPages) {
                        if (endPage < totalPages - 1) pagHtml += `<span style="color:var(--t-muted); padding:0 3px;">...</span>`;
                        pagHtml += `<button type="button" class="price-page-btn" data-page="${totalPages}">${totalPages}</button>`;
                    }
                    pagHtml += `<button type="button" class="price-page-btn" ${plState.page >= totalPages ? 'disabled' : ''} data-page="${plState.page + 1}"><i class="bi bi-chevron-right"></i></button>`;

                    plPagination.innerHTML = pagHtml;
                    plPagination.querySelectorAll('.price-page-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const targetPage = parseInt(this.getAttribute('data-page'), 10);
                            if (!isNaN(targetPage) && targetPage >= 1 && targetPage <= totalPages && targetPage !== plState.page) {
                                plState.page = targetPage;
                                renderPriceList();
                            }
                        });
                    });
                }

                if (plCatSelect.length) {
                    plCatSelect.on('change', function() {
                        plState.category = $(this).val();
                        plState.page = 1;
                        renderPriceList();
                    });
                }
                if (plDisplaySelect.length) {
                    plDisplaySelect.on('change', function() {
                        plState.displayProduct = $(this).val();
                        plState.page = 1;
                        renderPriceList();
                    });
                }
                if (plPageSizeSelect.length) {
                    plPageSizeSelect.on('change', function() {
                        plState.pageSize = $(this).val();
                        plState.page = 1;
                        renderPriceList();
                    });
                }

                const priceTypeTabs = document.querySelectorAll('#lf_priceTypeTabWrap .matrix-tab-btn');
                priceTypeTabs.forEach(btn => {
                    btn.addEventListener('click', function() {
                        priceTypeTabs.forEach(b => b.classList.remove('is-active'));
                        this.classList.add('is-active');
                        plState.group = this.getAttribute('data-group') || 'all';
                        updateColumnVisibility();
                    });
                });

                if (plSearchInput) {
                    plSearchInput.addEventListener('input', function() {
                        plState.search = this.value.trim();
                        if (plSearchClear) plSearchClear.style.display = plState.search ? 'block' : 'none';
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

                // Re-fetch Price List Large Format saat lokasi global berubah
                locationSelect.on('change', async function() {
                    const locId = $(this).val();
                    if (!locId) return;
                    try {
                        const url = `{{ route('admin_get_pricelist_lf') }}?location_id=${locId}`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        const json = await res.json();
                        if (json.success && json.data) {
                            priceListRaw = json.data;
                            if (json.data.display) displayPriceListRaw = json.data.display;

                            if (plCatSelect.length && Array.isArray(json.data.categories)) {
                                const curVal = plCatSelect.val();
                                plCatSelect.empty();
                                json.data.categories.forEach(cat => plCatSelect.append(new Option(cat, cat)));
                                plCatSelect.append(new Option('Semua Kategori', 'all'));
                                plCatSelect.val(json.data.categories.includes(curVal) ? curVal : (json.data.categories[0] || 'all'));
                                plCatSelect.trigger('change.select2');
                                plState.category = plCatSelect.val();
                            }

                            if (plDisplaySelect.length && displayPriceListRaw && Array.isArray(displayPriceListRaw.products)) {
                                const curDpVal = plDisplaySelect.val();
                                plDisplaySelect.empty();
                                plDisplaySelect.append(new Option('Semua Produk', 'all'));
                                displayPriceListRaw.products.forEach(dp => plDisplaySelect.append(new Option(dp, dp)));
                                plDisplaySelect.val(displayPriceListRaw.products.includes(curDpVal) ? curDpVal : 'all');
                                plDisplaySelect.trigger('change.select2');
                                plState.displayProduct = plDisplaySelect.val();
                            }

                            renderPriceList();
                        }
                    } catch (err) {
                        console.error('Gagal mengambil price list Large Format:', err);
                    }
                });

                renderPriceList();
            })();

            // =================================================================
            // 5. MODUL BROSUR & FLAYER (OFFSET SM 52 vs DIGITAL A3+)
            // =================================================================
            (function initOffsetModule() {
                const form = document.getElementById('offsetEstimationForm');
                if (!form) return;

                const locationSelect = $('#location_id');
                const priceTypeSelect = $('#price_type');
                const cardMethodOffset = document.getElementById('off_cardMethodOffset');
                const cardMethodDigital = document.getElementById('off_cardMethodDigital');
                const offsetQtyWrapper = document.getElementById('off_offsetQtyWrapper');
                const digitalQtyWrapper = document.getElementById('off_digitalQtyWrapper');
                const productSelect = document.getElementById('off_product_id');
                const planoSelect = document.getElementById('off_plano_material_id');
                const rimsInput = document.getElementById('off_rims');
                const digitalPiecesInput = document.getElementById('off_digital_pieces');
                const pkgQuickButtons = form.querySelectorAll('.pkg-quick-btn');
                const qtyPiecesNotice = document.getElementById('off_qtyPiecesNotice');
                const digitalSheetsNotice = document.getElementById('off_digitalSheetsNotice');
                const statusTextEl = document.getElementById('off_realtimeStatusText');
                const btnResetForm = document.getElementById('off_btnResetForm');

                // Snippet Badges
                const specFinalSize = document.getElementById('off_specFinalSize');
                const specSheetPerRim = document.getElementById('off_specSheetPerRim');
                const specPlanoYield = document.getElementById('off_specPlanoYield');
                const specUpPerSheet = document.getElementById('off_specUpPerSheet');
                const specPressSize = document.getElementById('off_specPressSize');
                const specGramature = document.getElementById('off_specGramature');
                const specPlanoDim = document.getElementById('off_specPlanoDim');
                const specPlanoPrice = document.getElementById('off_specPlanoPrice');
                const specExcelEquiv = document.getElementById('off_specExcelEquiv');

                // Matrix Elements
                const matrixHeaderTitle = document.getElementById('off_matrixHeaderTitle');
                const matrixHeaderSub = document.getElementById('off_matrixHeaderSub');
                const matrixTabWrap = document.getElementById('off_matrixTabWrap');
                const matrixTableHead = document.getElementById('off_matrixTableHead');
                const matrixTableBody = document.getElementById('off_matrixTableBody');
                const matrixTabButtons = document.querySelectorAll('#off_matrixTabWrap .matrix-tab-btn');
                const offSearchInput = document.getElementById('off_matrixSearch');
                const offSearchClear = document.getElementById('off_matrixSearchClear');

                // Layout Preview Modal Elements
                const layoutPreviewModal = document.getElementById('modalOffsetLayoutPreview');
                const btnOpenOffsetLayoutPreview = document.getElementById('btnOpenOffsetLayoutPreview');
                const btnCloseOffsetLayoutPreview = document.getElementById('btnCloseOffsetLayoutPreview');

                let currentMethod = 'offset';
                let currentMatrixData = null;
                let currentMatrixSide = 'one_side';
                let lastCalculatedData = null;
                let calcAbortController = null;
                let calcDebounceTimer = null;

                function updateOffsetStatusBadge(text) {
                    if (statusTextEl) statusTextEl.textContent = text;
                }

                // -------------------------------------------------------------
                // A. SVG LAYOUT PREVIEW ENGINE
                // -------------------------------------------------------------
                function drawSheetLayout(svg, sheetWidth, sheetHeight, pieceWidth, pieceHeight, count, label) {
                    if (!svg) return;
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
                            if (columns * itemWidth > sheetWidth || rows * itemHeight > sheetHeight) continue;
                            const fill = (columns * itemWidth / sheetWidth) * (rows * itemHeight / sheetHeight);
                            const balance = Math.abs((columns * itemWidth / sheetWidth) - (rows * itemHeight / sheetHeight));
                            const score = fill - balance * 0.02;
                            if (!best || score > best.score) best = { columns, rows, itemWidth, itemHeight, score };
                        }
                    }

                    if (!best) {
                        const cols = Math.ceil(Math.sqrt(safeCount));
                        const rows = Math.ceil(safeCount / cols);
                        best = {
                            columns: cols,
                            rows: rows,
                            itemWidth: sheetWidth / cols,
                            itemHeight: sheetHeight / rows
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

                function openLayoutPreview() {
                    if (!lastCalculatedData || !layoutPreviewModal) return;
                    const data = lastCalculatedData;
                    const isDigital = (data.mode === 'digital' || data.method === 'digital');
                    const title = document.getElementById('offsetLayoutPressTitle');
                    const pressCaption = document.getElementById('offsetLayoutPressCaption');
                    const planoCard = document.getElementById('offsetLayoutPlanoCard');
                    const meta = document.getElementById('offsetLayoutPreviewMeta');
                    const pressSvg = document.getElementById('offsetLayoutPressSvg');

                    const methodLabel = isDigital ? 'Digital Print A3+' : 'Offset SM 52';
                    const sides = isDigital ? data.specs?.print_sides : data.input?.print_sides;
                    const productName = data.product?.name || 'Brosur';
                    const materialName = data.material?.name || '-';

                    if (meta) {
                        meta.textContent = `${productName} · ${materialName} · ${methodLabel} · ${Number(sides) === 2 ? '2 sisi' : '1 sisi'}`;
                    }

                    if (isDigital) {
                        const up = Number(data.product?.up_per_sheet) || 1;
                        const sizeName = String(data.product?.size_name || '').toUpperCase();
                        const pieceWidth = sizeName === 'A4' ? 21 : 10;
                        const pieceHeight = sizeName === 'A4' ? 29.7 : 14.8;
                        if (title) title.textContent = 'Susunan produk pada lembar A3+';
                        if (pressCaption) pressCaption.textContent = `${data.specs?.pieces || 0} pcs · ${data.specs?.a3_sheets_needed || 0} lembar A3+ dibutuhkan`;
                        drawSheetLayout(pressSvg, 32.5, 48.5, pieceWidth, pieceHeight, up, 'up');
                        if (planoCard) planoCard.style.display = 'none';
                    } else {
                        const up = Number(data.product?.up_per_sheet) || 1;
                        const pressWidth = Number(data.product?.print_sheet_width) || 32.5;
                        const pressHeight = Number(data.product?.print_sheet_length) || 45;
                        const productWidth = Number(data.product?.final_width) || 10;
                        const productHeight = Number(data.product?.final_length) || 14.8;
                        const planoYield = Number(data.product?.plano_cut_yield) || 1;
                        const planoWidth = Number(data.material?.width) || pressWidth;
                        const planoHeight = Number(data.material?.length) || pressHeight;
                        if (title) title.textContent = 'Susunan produk pada lembar mesin';
                        if (pressCaption) pressCaption.textContent = `${productWidth} × ${productHeight} cm · ${up} up per lembar mesin`;
                        drawSheetLayout(pressSvg, pressWidth, pressHeight, productWidth, productHeight, up, 'up');
                        const planoCap = document.getElementById('offsetLayoutPlanoCaption');
                        if (planoCap) planoCap.textContent = `${planoWidth} × ${planoHeight} cm · ${planoYield} lembar mesin per plano`;
                        drawSheetLayout(document.getElementById('offsetLayoutPlanoSvg'), planoWidth, planoHeight, pressWidth, pressHeight, planoYield, 'lembar mesin');
                        if (planoCard) planoCard.style.display = '';
                    }

                    layoutPreviewModal.classList.add('is-open');
                    layoutPreviewModal.setAttribute('aria-hidden', 'false');
                }

                if (btnOpenOffsetLayoutPreview) {
                    btnOpenOffsetLayoutPreview.addEventListener('click', openLayoutPreview);
                }
                if (btnCloseOffsetLayoutPreview) {
                    btnCloseOffsetLayoutPreview.addEventListener('click', function() {
                        if (layoutPreviewModal) {
                            layoutPreviewModal.classList.remove('is-open');
                            layoutPreviewModal.setAttribute('aria-hidden', 'true');
                        }
                    });
                }

                // -------------------------------------------------------------
                // B. UPDATE SNIPPETS & SWITCH METHOD (OFFSET vs DIGITAL)
                // -------------------------------------------------------------
                function updateDigitalSheetsNotice() {
                    const opt = productSelect.options[productSelect.selectedIndex];
                    const isA4 = opt && opt.text.toLowerCase().includes('a4') &&
                        !opt.text.toLowerCase().includes('1/3') && !opt.text.toLowerCase().includes('dl');
                    const up = isA4 ? 2 : 4;
                    const pieces = parseInt(digitalPiecesInput.value, 10) || 100;
                    const sheets = Math.ceil(pieces / up);
                    if (digitalSheetsNotice) {
                        digitalSheetsNotice.textContent = `Kebutuhan Cetak: ${sheets} Lembar A3+ (${up}-up) · Ongkos Potong Rp 35.000`;
                    }
                }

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
                    if (matText.includes('150')) matName = 'AP 150gsm';
                    else if (matText.includes('hvs') || matText.includes('100')) matName = 'HVS 100gsm';

                    specExcelEquiv.textContent = `Brosur ${matName} ${size}`;
                }

                function updateProductBadges() {
                    const opt = productSelect.options[productSelect.selectedIndex];
                    if (!opt || !opt.value) {
                        if (specFinalSize) specFinalSize.textContent = '-';
                        if (specSheetPerRim) specSheetPerRim.textContent = '-';
                        if (specPlanoYield) specPlanoYield.textContent = '-';
                        if (specUpPerSheet) specUpPerSheet.textContent = '-';
                        if (specPressSize) specPressSize.textContent = '-';
                        return;
                    }
                    if (specFinalSize) specFinalSize.textContent = opt.getAttribute('data-final-size') || '-';
                    if (specSheetPerRim) specSheetPerRim.textContent = opt.getAttribute('data-sheet-per-rim') || '-';
                    if (specPlanoYield) specPlanoYield.textContent = opt.getAttribute('data-plano-yield') || '-';
                    if (specUpPerSheet) specUpPerSheet.textContent = opt.getAttribute('data-up-per-sheet') || '-';
                    if (specPressSize) specPressSize.textContent = opt.getAttribute('data-press-size') || '-';

                    updateDigitalSheetsNotice();
                    updateExcelEquivBadge();
                }

                function updatePlanoBadges() {
                    const opt = planoSelect.options[planoSelect.selectedIndex];
                    if (!opt || !opt.value) {
                        if (specGramature) specGramature.textContent = '-';
                        if (specPlanoDim) specPlanoDim.textContent = '-';
                        if (specPlanoPrice) specPlanoPrice.textContent = '-';
                        updateExcelEquivBadge();
                        return;
                    }
                    if (specGramature) specGramature.textContent = opt.getAttribute('data-gramature') || '-';
                    if (specPlanoDim) specPlanoDim.textContent = opt.getAttribute('data-size') || '-';
                    if (specPlanoPrice) specPlanoPrice.textContent = mpFormatRupiah(parseFloat(opt.getAttribute('data-price') || 0));
                    updateExcelEquivBadge();
                }

                function updateQtyPieces() {
                    const rims = parseFloat(rimsInput.value) || 0;
                    const pcs = Math.round(rims * 500);
                    if (qtyPiecesNotice) {
                        qtyPiecesNotice.textContent = '= ' + pcs.toLocaleString('id-ID') + ' lembar brosur jadi';
                    }
                }

                function setMethod(method) {
                    currentMethod = method;
                    if (method === 'digital') {
                        cardMethodDigital.classList.add('active');
                        cardMethodOffset.classList.remove('active');
                        form.querySelector('input[name="production_method"][value="digital"]').checked = true;

                        offsetQtyWrapper.style.display = 'none';
                        digitalQtyWrapper.style.display = 'block';

                        if (matrixHeaderTitle) matrixHeaderTitle.textContent = 'TABEL PAKET BROSUR DIGITAL A3+ (100 & 500 LEMBAR)';
                        if (matrixHeaderSub) {
                            matrixHeaderSub.textContent = 'Perbandingan paket cetak cepat digital A3+ (1 Sisi & 2 Sisi) lengkap ongkos print & potong. Klik "Pilih Paket" untuk menerapkan.';
                        }
                        if (matrixTabWrap) matrixTabWrap.style.display = 'none';
                        updateDigitalSheetsNotice();
                    } else {
                        cardMethodOffset.classList.add('active');
                        cardMethodDigital.classList.remove('active');
                        form.querySelector('input[name="production_method"][value="offset"]').checked = true;

                        offsetQtyWrapper.style.display = 'block';
                        digitalQtyWrapper.style.display = 'none';

                        if (matrixHeaderTitle) matrixHeaderTitle.textContent = 'SIMULASI PRICELIST BERTINGKAT MESIN OFFSET (1 S/D 10 RIM)';
                        if (matrixHeaderSub) {
                            matrixHeaderSub.textContent = 'Perbandingan lengkap HPP dan harga jual rekomendasi per rim & per lembar. Klik tombol "Pilih" untuk menerapkan kuantitas tersebut ke form.';
                        }
                        if (matrixTabWrap) matrixTabWrap.style.display = 'flex';
                        updateQtyPieces();
                    }
                    executeCalculation();
                }

                cardMethodOffset.addEventListener('click', () => setMethod('offset'));
                cardMethodDigital.addEventListener('click', () => setMethod('digital'));

                pkgQuickButtons.forEach(btn => {
                    btn.addEventListener('click', function() {
                        pkgQuickButtons.forEach(b => b.classList.remove('active'));
                        this.classList.add('active');
                        digitalPiecesInput.value = parseInt(this.getAttribute('data-pkg-qty'), 10) || 100;
                        updateDigitalSheetsNotice();
                        executeCalculation();
                    });
                });

                // -------------------------------------------------------------
                // C. MATRIKS SIMULASI PRICELIST BERTINGKAT (OFFSET & DIGITAL)
                // -------------------------------------------------------------
                function filterOffsetMatrixRows() {
                    if (!offSearchInput || !matrixTableBody) return;
                    const query = (offSearchInput.value || '').trim().toLowerCase();
                    if (offSearchClear) offSearchClear.style.display = query ? 'block' : 'none';

                    const rows = Array.from(matrixTableBody.querySelectorAll('tr:not(.no-search-result)'));
                    const prevNoResult = matrixTableBody.querySelector('.no-search-result');
                    if (prevNoResult) prevNoResult.remove();

                    if (rows.length === 0 || (rows.length === 1 && rows[0].cells.length === 1 && rows[0].cells[0].colSpan > 1)) {
                        return;
                    }

                    let matchCount = 0;
                    const cleanQuery = query.replace(/\./g, '');
                    rows.forEach(row => {
                        const text = row.innerText.toLowerCase();
                        const cleanText = text.replace(/\./g, '');
                        const isMatch = !query || text.includes(query) || (cleanQuery && cleanText.includes(cleanQuery));
                        row.style.display = isMatch ? '' : 'none';
                        if (isMatch) matchCount++;
                    });

                    if (query && matchCount === 0) {
                        const noRow = document.createElement('tr');
                        noRow.className = 'no-search-result';
                        noRow.innerHTML = `<td colspan="8" style="text-align: center; padding: 24px; color: var(--t-muted);"><i class="bi bi-search"></i> Tidak ada baris yang sesuai dengan pencarian "<strong>${query}</strong>".</td>`;
                        matrixTableBody.appendChild(noRow);
                    }
                }

                if (offSearchInput) {
                    offSearchInput.addEventListener('input', filterOffsetMatrixRows);
                }
                if (offSearchClear) {
                    offSearchClear.addEventListener('click', function() {
                        if (offSearchInput) {
                            offSearchInput.value = '';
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
                        matrixTableBody.innerHTML = `<tr><td colspan="8" style="text-align: center; padding: 24px; color: var(--t-muted);">Memuat data matriks harga...</td></tr>`;
                        return;
                    }

                    const list = currentMatrixData[side];
                    let rowsHtml = '';
                    const currentRims = parseFloat(rimsInput.value) || 1;

                    Object.keys(list).forEach(key => {
                        const row = list[key];
                        const isSelected = (parseFloat(row.rims) === currentRims);
                        rowsHtml += `
                            <tr class="${isSelected ? 'is-selected' : ''}">
                                <td style="font-weight: 700;">
                                    ${row.rims} Rim
                                    ${isSelected ? '<span class="badge-selected">Dipilih</span>' : ''}
                                </td>
                                <td>${Number(row.pcs).toLocaleString('id-ID')} pcs</td>
                                <td>${mpFormatRupiah(row.total_hpp)}</td>
                                <td>${mpFormatRupiah(row.hpp_per_rim)}</td>
                                <td class="col-highlight">${mpFormatRupiah(row.selling_price_per_rim)}</td>
                                <td class="col-highlight">${mpFormatRupiah(row.selling_price_per_pcs)}</td>
                                <td class="col-highlight">${mpFormatRupiah(row.total_selling_price)}</td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-select-qty" data-rims="${row.rims}">Pilih</button>
                                </td>
                            </tr>
                        `;
                    });

                    matrixTableBody.innerHTML = rowsHtml;
                    filterOffsetMatrixRows();

                    matrixTableBody.querySelectorAll('.btn-select-qty').forEach(btn => {
                        btn.addEventListener('click', function() {
                            rimsInput.value = this.getAttribute('data-rims');
                            updateQtyPieces();
                            executeCalculation();
                        });
                    });
                }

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
                        matrixTableBody.innerHTML = `<tr><td colspan="8" style="text-align: center; padding: 24px; color: var(--t-muted);">Data paket belum tersedia.</td></tr>`;
                        return;
                    }

                    const currentPieces = parseInt(digitalPiecesInput.value, 10) || 100;
                    const currentSide = parseInt(form.querySelector('input[name="print_sides"]:checked')?.value || '1', 10);

                    let rowsHtml = '';
                    currentMatrixData.forEach(row => {
                        const isSelected = (row.pieces === currentPieces && row.print_sides === currentSide);
                        rowsHtml += `
                            <tr class="${isSelected ? 'is-selected' : ''}">
                                <td style="font-weight: 700;">
                                    ${row.label}
                                    ${isSelected ? '<span class="badge-selected">Dipilih</span>' : ''}
                                </td>
                                <td>${row.a3_sheets} Lembar A3+</td>
                                <td>${mpFormatRupiah(row.print_cost)}</td>
                                <td>${mpFormatRupiah(row.cutting_cost)}</td>
                                <td>${mpFormatRupiah(row.total_hpp)}</td>
                                <td class="col-highlight">${mpFormatRupiah(row.total_selling_price)}</td>
                                <td class="col-highlight">${mpFormatRupiah(row.selling_price_per_pcs)} / pcs</td>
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

                    matrixTableBody.querySelectorAll('.btn-select-pkg').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const p = parseInt(this.getAttribute('data-pieces'), 10);
                            const s = this.getAttribute('data-sides');
                            digitalPiecesInput.value = p;
                            const sideRadio = form.querySelector(`input[name="print_sides"][value="${s}"]`);
                            if (sideRadio) sideRadio.checked = true;
                            pkgQuickButtons.forEach(b => {
                                b.classList.toggle('active', parseInt(b.getAttribute('data-pkg-qty'), 10) === p);
                            });
                            updateDigitalSheetsNotice();
                            executeCalculation();
                        });
                    });
                }

                matrixTabButtons.forEach(btn => {
                    btn.addEventListener('click', function() {
                        matrixTabButtons.forEach(b => b.classList.remove('is-active'));
                        this.classList.add('is-active');
                        currentMatrixSide = this.getAttribute('data-side') || 'one_side';
                        renderOffsetMatrixTable(currentMatrixSide);
                    });
                });

                // -------------------------------------------------------------
                // D. REAL-TIME CALCULATION ENGINE (AJAX KE ADMIN_CALCULATE_OFFSET)
                // -------------------------------------------------------------
                async function executeCalculation() {
                    const productId = productSelect.value;
                    const planoMaterialId = planoSelect.value;
                    const rims = rimsInput.value;
                    const digitalPieces = digitalPiecesInput.value;
                    const printSides = form.querySelector('input[name="print_sides"]:checked')?.value || 1;
                    const priceType = priceTypeSelect.val() || 'general';
                    const locationId = locationSelect.val() || '';

                    if (!productId || !planoMaterialId) {
                        window.mpEstimatorState.offset.lastResult = null;
                        if (btnOpenOffsetLayoutPreview) btnOpenOffsetLayoutPreview.disabled = true;
                        updateOffsetStatusBadge('Pilih Produk & Kertas Plano');
                        return;
                    }

                    if (currentMethod === 'offset' && (!rims || parseFloat(rims) <= 0)) return;
                    if (currentMethod === 'digital' && (!digitalPieces || parseInt(digitalPieces, 10) <= 0)) return;

                    if (calcAbortController) calcAbortController.abort();
                    calcAbortController = new AbortController();

                    updateOffsetStatusBadge('Menghitung estimasi brosur...');

                    try {
                        const response = await fetch("{{ route('admin_calculate_offset') }}", {
                            method: 'POST',
                            signal: calcAbortController.signal,
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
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
                                lead_time: document.getElementById('off_lead_time')?.value || 3,
                                notes: document.getElementById('off_notes')?.value || '',
                                discount_type: 'none',
                                discount_value: 0
                            })
                        });

                        const res = await response.json();
                        if (!res.success) {
                            window.mpEstimatorState.offset.lastResult = null;
                            if (btnOpenOffsetLayoutPreview) btnOpenOffsetLayoutPreview.disabled = true;
                            updateOffsetStatusBadge(res.message || 'Gagal menghitung');
                            return;
                        }

                        lastCalculatedData = res.data;
                        currentMatrixData = res.matrix;
                        window.mpEstimatorState.offset.lastResult = res.data;
                        if (btnOpenOffsetLayoutPreview) btnOpenOffsetLayoutPreview.disabled = false;

                        if (res.method === 'digital') {
                            renderDigitalMatrixTable();
                        } else {
                            renderOffsetMatrixTable(currentMatrixSide);
                        }

                        const totalSelling = res.data?.totals?.total_selling_price || 0;
                        updateOffsetStatusBadge(`Item Brosur Siap: ${mpFormatRupiah(totalSelling)}`);
                        document.dispatchEvent(new CustomEvent('mp:offset-calculated', { detail: res.data }));
                    } catch (err) {
                        if (err.name === 'AbortError') return;
                        console.error('Offset Calculation Error:', err);
                        updateOffsetStatusBadge('Gagal menghitung estimasi');
                    }
                }

                function debounceCalculation(delay = 250) {
                    clearTimeout(calcDebounceTimer);
                    calcDebounceTimer = setTimeout(executeCalculation, delay);
                }

                // Event Listeners
                $('#off_product_id').on('change', function() {
                    updateProductBadges();
                    debounceCalculation(100);
                });
                $('#off_plano_material_id').on('change', function() {
                    updatePlanoBadges();
                    debounceCalculation(100);
                });
                locationSelect.on('change', () => debounceCalculation(100));
                priceTypeSelect.on('change', () => debounceCalculation(100));

                rimsInput.addEventListener('input', function() {
                    updateQtyPieces();
                    debounceCalculation(250);
                });
                digitalPiecesInput.addEventListener('input', function() {
                    updateDigitalSheetsNotice();
                    debounceCalculation(250);
                });
                form.querySelectorAll('input[name="print_sides"]').forEach(radio => {
                    radio.addEventListener('change', executeCalculation);
                });
                document.getElementById('off_lead_time')?.addEventListener('input', () => debounceCalculation(250));

                if (btnResetForm) {
                    btnResetForm.addEventListener('click', function() {
                        form.reset();
                        setMethod('offset');
                        updateProductBadges();
                        updatePlanoBadges();
                        updateQtyPieces();
                        executeCalculation();
                    });
                }

                // Inisialisasi awal saat halaman dimuat
                updateProductBadges();
                updatePlanoBadges();
                updateQtyPieces();
                executeCalculation();
            })();

            // =================================================================
            // 6. MODUL KALENDER (DINDING & MEJA - DIGITAL vs OFFSET)
            // =================================================================
            (function initCalendarModule() {
                const form = document.getElementById('calendarEstimationForm');
                if (!form) return;

                const allProducts = @json($calendarProducts ?? []);
                const priceTypeSelect = $('#price_type');
                const typeInput = document.getElementById('cal_calendar_type');
                const btnDinding = document.getElementById('cal_btnTypeDinding');
                const btnMeja = document.getElementById('cal_btnTypeMeja');
                const deskSection = document.getElementById('cal_deskOptionsSection');
                const wallFinishingSection = document.getElementById('cal_wallFinishingSection');
                const productSelect = $('#cal_product_id');
                const materialSelect = $('#cal_material_id');
                const leafSelect = $('#cal_leaf_count');
                const laminationSelect = $('#cal_lamination');
                const finishingSelect = $('#cal_finishing');
                const supportTypeSelect = $('#cal_support_type');
                const boardTypeSelect = $('#cal_board_type');
                const qtyInput = document.getElementById('cal_qty');
                const qtyQuickBtns = form.querySelectorAll('.cal-btn-qty');
                const finishingBadgeText = document.getElementById('cal_finishingBadgeText');
                const statusTextEl = document.getElementById('cal_realtimeStatusText');
                const btnResetForm = document.getElementById('cal_btnResetForm');

                // Matrix Elements
                const matrixTableBody = document.getElementById('cal_matrixTableBody');
                const calSearchInput = document.getElementById('cal_matrixSearch');
                const calSearchClear = document.getElementById('cal_matrixSearchClear');
                const btnCopyMatrixWa = document.getElementById('cal_btnCopyMatrixWa');
                const btnCopyMatrixWaText = document.getElementById('cal_btnCopyMatrixWaText');

                let debounceTimer = null;
                let latestMatrixData = null;

                function updateCalStatusBadge(text) {
                    if (statusTextEl) statusTextEl.textContent = text;
                }

                // -------------------------------------------------------------
                // A. PRODUCT, LEAF & TYPE SWITCHERS
                // -------------------------------------------------------------
                function updateProductOptions(type) {
                    productSelect.empty();
                    allProducts.forEach(p => {
                        if (p.calendar_type === type) {
                            const opt = new Option(p.product_name, p.id, false, false);
                            $(opt).data('product', p);
                            productSelect.append(opt);
                        }
                    });
                    productSelect.trigger('change.select2');
                }

                function updateLeafOptions(type) {
                    leafSelect.empty();
                    const leaves = (type === 'meja') ? [3, 4, 6, 7, 12, 13] : [1, 2, 3, 4, 6, 7, 12, 13];
                    leaves.forEach(val => {
                        let label = val + ' Lembar';
                        if (val === 1) label += ' (Poster 1 Lembar)';
                        else if (val === 2) label += ' (6 Bulanan / Semester)';
                        else if (val === 3) label += ' (4 Bulanan / Triwulan)';
                        else if (val === 4) label += ' (3 Bulanan / Caturwulan)';
                        else if (val === 6) label += ' (2 Bulanan / Bimestral)';
                        else if (val === 7) label += ' (2 Bulanan + Cover)';
                        else if (val === 12) label += ' (Bulanan)';
                        else if (val === 13) label += ' (Bulanan + Cover)';

                        const isSelected = (type === 'dinding' && val === 7) || (type === 'meja' && val === 13);
                        leafSelect.append(new Option(label, val, isSelected, isSelected));
                    });
                    leafSelect.trigger('change.select2');
                }

                function selectCalendarType(type) {
                    typeInput.value = type;
                    if (type === 'meja') {
                        btnDinding.classList.remove('active');
                        btnMeja.classList.add('active');
                        if (deskSection) deskSection.style.display = 'block';
                        if (wallFinishingSection) wallFinishingSection.style.display = 'none';
                    } else {
                        btnMeja.classList.remove('active');
                        btnDinding.classList.add('active');
                        if (deskSection) deskSection.style.display = 'none';
                        if (wallFinishingSection) wallFinishingSection.style.display = 'block';
                    }
                    updateProductOptions(type);
                    updateLeafOptions(type);
                    triggerCalculation();
                }

                function setQty(val) {
                    qtyInput.value = val;
                    qtyQuickBtns.forEach(btn => {
                        btn.classList.toggle('active', parseInt(btn.getAttribute('data-qty'), 10) === val);
                    });
                    triggerCalculation();
                }

                // -------------------------------------------------------------
                // B. MATRIKS SIMULASI PRICELIST BERTINGKAT (50 - 5.000 PCS)
                // -------------------------------------------------------------
                function filterCalendarMatrixRows() {
                    if (!calSearchInput || !matrixTableBody) return;
                    const query = (calSearchInput.value || '').trim().toLowerCase();
                    if (calSearchClear) calSearchClear.style.display = query ? 'block' : 'none';

                    const rows = Array.from(matrixTableBody.querySelectorAll('tr:not(.no-search-result)'));
                    const prevNoResult = matrixTableBody.querySelector('.no-search-result');
                    if (prevNoResult) prevNoResult.remove();

                    if (rows.length === 0 || (rows.length === 1 && rows[0].cells.length === 1 && rows[0].cells[0].colSpan > 1)) {
                        return;
                    }

                    let matchCount = 0;
                    const cleanQuery = query.replace(/\./g, '');
                    rows.forEach(row => {
                        const text = row.innerText.toLowerCase();
                        const cleanText = text.replace(/\./g, '');
                        const isMatch = !query || text.includes(query) || (cleanQuery && cleanText.includes(cleanQuery));
                        row.style.display = isMatch ? '' : 'none';
                        if (isMatch) matchCount++;
                    });

                    if (query && matchCount === 0) {
                        const noRow = document.createElement('tr');
                        noRow.className = 'no-search-result';
                        noRow.innerHTML = `<td colspan="7" style="text-align: center; padding: 24px; color: var(--t-muted);"><i class="bi bi-search"></i> Tidak ada baris yang sesuai dengan pencarian "<strong>${query}</strong>".</td>`;
                        matrixTableBody.appendChild(noRow);
                    }
                }

                if (calSearchInput) {
                    calSearchInput.addEventListener('input', filterCalendarMatrixRows);
                }
                if (calSearchClear) {
                    calSearchClear.addEventListener('click', function() {
                        if (calSearchInput) {
                            calSearchInput.value = '';
                            filterCalendarMatrixRows();
                            calSearchInput.focus();
                        }
                    });
                }

                function renderCalendarMatrixTable(matrixData) {
                    if (!matrixData || !matrixData.tiers || !matrixTableBody) return;
                    latestMatrixData = matrixData;

                    const currentQty = parseInt(qtyInput.value, 10) || 0;
                    let rowsHtml = '';

                    matrixData.tiers.forEach(row => {
                        const isSelected = (row.qty === currentQty);
                        const isDigital = (row.recommended_route === 'digital');
                        const routeBadge = isDigital
                            ? `<span class="badge-route-digital"><i class="bi bi-printer"></i> Digital A3+</span>`
                            : `<span class="badge-route-offset"><i class="bi bi-gear-wide-connected"></i> ${row.machine_label}</span>`;

                        rowsHtml += `
                            <tr class="${isSelected ? 'is-selected' : ''}">
                                <td style="font-weight: 700;">
                                    ${Number(row.qty).toLocaleString('id-ID')} pcs
                                    ${isSelected ? '<span class="badge-selected">Dipilih</span>' : ''}
                                </td>
                                <td>${routeBadge}</td>
                                <td style="color: var(--t-muted);">${mpFormatRupiah(row.total_hpp)}</td>
                                <td>${mpFormatRupiah(row.hpp_per_pcs)}</td>
                                <td class="col-highlight">${mpFormatRupiah(row.selling_price_pcs)}</td>
                                <td class="col-highlight">${mpFormatRupiah(row.total_selling_price)}</td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-select-qty" data-apply-qty="${row.qty}">
                                        <i class="bi bi-check2"></i> Pilih
                                    </button>
                                </td>
                            </tr>
                        `;
                    });

                    matrixTableBody.innerHTML = rowsHtml;
                    filterCalendarMatrixRows();

                    matrixTableBody.querySelectorAll('[data-apply-qty]').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const val = parseInt(this.getAttribute('data-apply-qty'), 10);
                            if (!isNaN(val) && val > 0) setQty(val);
                        });
                    });
                }

                if (btnCopyMatrixWa) {
                    btnCopyMatrixWa.addEventListener('click', function() {
                        if (!latestMatrixData || !latestMatrixData.wa_matrix) return;
                        const text = latestMatrixData.wa_matrix;
                        const onDone = () => {
                            if (btnCopyMatrixWaText) {
                                const orig = btnCopyMatrixWaText.textContent;
                                btnCopyMatrixWaText.textContent = '✓ Tersalin!';
                                btnCopyMatrixWa.style.background = '#15803d';
                                setTimeout(() => {
                                    btnCopyMatrixWaText.textContent = orig;
                                    btnCopyMatrixWa.style.background = '#25D366';
                                }, 2200);
                            }
                        };
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(text).then(onDone);
                        } else {
                            const ta = document.createElement('textarea');
                            ta.value = text;
                            ta.style.position = 'fixed';
                            ta.style.left = '-9999px';
                            document.body.appendChild(ta);
                            ta.select();
                            document.execCommand('copy');
                            document.body.removeChild(ta);
                            onDone();
                        }
                    });
                }

                // -------------------------------------------------------------
                // C. REAL-TIME CALCULATION ENGINE
                // -------------------------------------------------------------
                function calculateEstimate() {
                    const payload = {
                        product_id: productSelect.val(),
                        material_id: materialSelect.val(),
                        qty: qtyInput.value,
                        leaf_count: leafSelect.val(),
                        lamination: laminationSelect.val(),
                        finishing: finishingSelect.val() || 'auto',
                        support_type: supportTypeSelect.val(),
                        board_type: boardTypeSelect.val(),
                        price_type: priceTypeSelect.val() || 'general',
                        _token: form.querySelector('input[name="_token"]').value
                    };

                    if (!payload.product_id || !payload.material_id) {
                        window.mpEstimatorState.calendar.lastResult = null;
                        updateCalStatusBadge('Pilih Ukuran & Bahan Kalender');
                        return;
                    }

                    updateCalStatusBadge('Menghitung estimasi kalender...');

                    fetch("{{ route('admin_calculate_calendar_estimate') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": payload._token,
                            "Accept": "application/json"
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success && res.data) {
                            window.mpEstimatorState.calendar.lastResult = res.data;

                            if (res.data.calendar_type !== 'meja' && finishingBadgeText && res.data.finishing_detail) {
                                finishingBadgeText.textContent =
                                    'Finishing Aktif: ' + res.data.finishing_detail.name +
                                    ' (Rp ' + Number(res.data.finishing_detail.cost_per_pcs).toLocaleString('id-ID') + '/pcs)';
                            }

                            if (res.matrix) {
                                renderCalendarMatrixTable(res.matrix);
                            }

                            const totalOffer = res.data.recommended_total_offer || 0;
                            const routeTag = res.data.recommended_route === 'digital' ? 'Digital A3+' : 'Offset';
                            updateCalStatusBadge(`Item Kalender Siap (${routeTag}): ${mpFormatRupiah(totalOffer)}`);
                            document.dispatchEvent(new CustomEvent('mp:calendar-calculated', { detail: res.data }));
                        } else {
                            window.mpEstimatorState.calendar.lastResult = null;
                            updateCalStatusBadge(res.message || 'Gagal menghitung estimasi');
                        }
                    })
                    .catch(err => {
                        console.error('Calendar Calculation Error:', err);
                        updateCalStatusBadge('Gagal menghitung estimasi');
                    });
                }

                function triggerCalculation() {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(calculateEstimate, 250);
                }

                // Event Listeners
                if (btnDinding) btnDinding.addEventListener('click', () => selectCalendarType('dinding'));
                if (btnMeja) btnMeja.addEventListener('click', () => selectCalendarType('meja'));

                qtyQuickBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const val = parseInt(this.getAttribute('data-qty'), 10);
                        if (!isNaN(val)) setQty(val);
                    });
                });

                qtyInput.addEventListener('input', function() {
                    const currentVal = parseInt(this.value, 10) || 0;
                    qtyQuickBtns.forEach(btn => {
                        btn.classList.toggle('active', parseInt(btn.getAttribute('data-qty'), 10) === currentVal);
                    });
                    triggerCalculation();
                });

                productSelect.on('change', triggerCalculation);
                materialSelect.on('change', triggerCalculation);
                leafSelect.on('change', triggerCalculation);
                laminationSelect.on('change', triggerCalculation);
                finishingSelect.on('change', triggerCalculation);
                supportTypeSelect.on('change', triggerCalculation);
                boardTypeSelect.on('change', triggerCalculation);
                priceTypeSelect.on('change', triggerCalculation);

                if (btnResetForm) {
                    btnResetForm.addEventListener('click', function() {
                        selectCalendarType('dinding');
                        laminationSelect.val('none').trigger('change.select2');
                        finishingSelect.val('auto').trigger('change.select2');
                        supportTypeSelect.val('printing_fc').trigger('change.select2');
                        boardTypeSelect.val('boot_30').trigger('change.select2');
                        setQty(300);
                    });
                }

                // Inisialisasi awal saat halaman dimuat
                selectCalendarType('dinding');
            })();

            // =================================================================
            // 7. MODUL MERCHANDISE, IDENTITAS & FORM ADMINISTRASI
            // =================================================================
            (function initMerchandiseModule() {
                const form = document.getElementById('merchEstimationForm');
                if (!form) return;

                const dbLanyardTiers = @json($lanyardTiers ?? []);
                const dbNameTagItems = @json($nameTagItems ?? []);
                const dbPlakatItems = @json($plakatItems ?? []);
                const dbNotaItems = @json($notaItems ?? []);
                const dbMugItems = @json($mugItems ?? []);
                const dbPvcCardItems = @json($pvcCardItems ?? []);
                const dbAkrilikUvItems = @json($akrilikUvItems ?? []);

                const statusTextEl = document.getElementById('merch_realtimeStatusText');
                const subTabButtons = document.querySelectorAll('#merch_subtabsNav .merch-subtab-btn');
                const subPanels = {
                    lanyard: document.getElementById('merch_panelLanyard'),
                    nametag: document.getElementById('merch_panelNametag'),
                    plakat: document.getElementById('merch_panelPlakat'),
                    nota: document.getElementById('merch_panelNota'),
                    mug: document.getElementById('merch_panelMug'),
                    pvccard: document.getElementById('merch_panelPvcCard'),
                    akrilikuv: document.getElementById('merch_panelAkrilikUv')
                };

                let activeSubTab = 'lanyard';
                let lanyardWidth = '2cm';
                let lanyardPackage = 'set';
                let lanyardQty = 25;

                let nametagType = 'resin';
                let nametagFastener = 'magnet';
                let nametagQty = 10;

                let plakatMaterial = 'akrilik';
                let plakatThickness = '3mm';
                let plakatBase = 'akrilik';
                let plakatBox = 'box';
                let plakatQty = 1;
                let plakatDesignFee = false;

                let notaPaper = 'ncr';
                let notaPly = 2;
                let notaInk = 1;
                let notaSize = '1/4';
                let notaBooksPerRim = 40;
                let notaRimQty = 1;
                let notaNumerator = true;
                let notaDesignFee = false;

                let mugQty = 12;
                let pvcCardQty = 20;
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

                let matrixCurrentPage = 1;
                let matrixPageSize = 10;

                function updateMerchStatusBadge(text) {
                    if (statusTextEl) statusTextEl.textContent = text;
                }

                // -------------------------------------------------------------
                // A. SUB-TAB NAVIGATION
                // -------------------------------------------------------------
                subTabButtons.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const tab = this.getAttribute('data-merch-tab');
                        activeSubTab = tab;

                        subTabButtons.forEach(b => b.classList.remove('active'));
                        this.classList.add('active');

                        Object.keys(subPanels).forEach(k => {
                            if (subPanels[k]) {
                                subPanels[k].style.display = (k === tab) ? 'block' : 'none';
                            }
                        });

                        if (tab === 'nota' && typeof $ !== 'undefined' && $.fn.select2) {
                            $('#merch_nota_size_select').trigger('change.select2');
                        }

                        matrixCurrentPage = 1;
                        updateCalculation();
                        renderMatrixTable();
                    });
                });

                // -------------------------------------------------------------
                // B. INPUT EVENT HANDLERS PER SUB-KATEGORI
                // -------------------------------------------------------------
                // 1. Lanyard
                form.querySelectorAll('input[name="merch_lanyard_width"]').forEach(r => {
                    r.addEventListener('change', function() {
                        lanyardWidth = this.value;
                        form.querySelectorAll('#merch_cardLanyardWidth2cm, #merch_cardLanyardWidth25cm').forEach(c => c.classList.remove('active'));
                        this.closest('.choice-card')?.classList.add('active');
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                form.querySelectorAll('input[name="merch_lanyard_package"]').forEach(r => {
                    r.addEventListener('change', function() {
                        lanyardPackage = this.value;
                        form.querySelectorAll('#merch_cardLanyardPkgSet, #merch_cardLanyardPkgTali').forEach(c => c.classList.remove('active'));
                        this.closest('.choice-card')?.classList.add('active');
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                const lanyardQtyInput = document.getElementById('merch_lanyardQtyInput');
                lanyardQtyInput?.addEventListener('input', function() {
                    lanyardQty = Math.max(1, parseInt(this.value, 10) || 1);
                    updateCalculation();
                    renderMatrixTable();
                });
                document.getElementById('merch_btnLanyardQtyMinus')?.addEventListener('click', () => {
                    lanyardQty = Math.max(1, lanyardQty - 1);
                    if (lanyardQtyInput) lanyardQtyInput.value = lanyardQty;
                    updateCalculation();
                    renderMatrixTable();
                });
                document.getElementById('merch_btnLanyardQtyPlus')?.addEventListener('click', () => {
                    lanyardQty += 1;
                    if (lanyardQtyInput) lanyardQtyInput.value = lanyardQty;
                    updateCalculation();
                    renderMatrixTable();
                });
                form.querySelectorAll('#merch_panelLanyard .quick-qty-btn').forEach(b => {
                    b.addEventListener('click', function() {
                        form.querySelectorAll('#merch_panelLanyard .quick-qty-btn').forEach(btn => btn.classList.remove('active'));
                        this.classList.add('active');
                        lanyardQty = parseInt(this.getAttribute('data-qty'), 10);
                        if (lanyardQtyInput) lanyardQtyInput.value = lanyardQty;
                        updateCalculation();
                        renderMatrixTable();
                    });
                });

                // 2. Nametag
                form.querySelectorAll('input[name="merch_nametag_type"]').forEach(r => {
                    r.addEventListener('change', function() {
                        nametagType = this.value;
                        form.querySelectorAll('#merch_cardNametagBiasa, #merch_cardNametagResin, #merch_cardNametagResinEmas').forEach(c => c.classList.remove('active'));
                        this.closest('.choice-card')?.classList.add('active');
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                form.querySelectorAll('input[name="merch_nametag_fastener"]').forEach(r => {
                    r.addEventListener('change', function() {
                        nametagFastener = this.value;
                        form.querySelectorAll('#merch_pillFastenerMagnet, #merch_pillFastenerPeniti').forEach(c => c.classList.remove('active'));
                        this.closest('.choice-pill')?.classList.add('active');
                        updateCalculation();
                    });
                });
                const nametagQtyInput = document.getElementById('merch_nametagQtyInput');
                nametagQtyInput?.addEventListener('input', function() {
                    nametagQty = Math.max(1, parseInt(this.value, 10) || 1);
                    updateCalculation();
                });
                document.getElementById('merch_btnNametagQtyMinus')?.addEventListener('click', () => {
                    nametagQty = Math.max(1, nametagQty - 1);
                    if (nametagQtyInput) nametagQtyInput.value = nametagQty;
                    updateCalculation();
                });
                document.getElementById('merch_btnNametagQtyPlus')?.addEventListener('click', () => {
                    nametagQty += 1;
                    if (nametagQtyInput) nametagQtyInput.value = nametagQty;
                    updateCalculation();
                });
                form.querySelectorAll('#merch_panelNametag .quick-qty-btn').forEach(b => {
                    b.addEventListener('click', function() {
                        form.querySelectorAll('#merch_panelNametag .quick-qty-btn').forEach(btn => btn.classList.remove('active'));
                        this.classList.add('active');
                        nametagQty = parseInt(this.getAttribute('data-qty'), 10);
                        if (nametagQtyInput) nametagQtyInput.value = nametagQty;
                        updateCalculation();
                    });
                });

                // 3. Plakat
                form.querySelectorAll('input[name="merch_plakat_material"]').forEach(r => {
                    r.addEventListener('change', function() {
                        plakatMaterial = this.value;
                        form.querySelectorAll('#merch_cardPlakatMatAkrilik, #merch_cardPlakatMatKayu').forEach(c => c.classList.remove('active'));
                        this.closest('.choice-card')?.classList.add('active');
                        const akrilikOpts = document.getElementById('merch_plakatAkrilikOptions');
                        if (akrilikOpts) akrilikOpts.style.display = (plakatMaterial === 'akrilik') ? 'grid' : 'none';
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                form.querySelectorAll('input[name="merch_plakat_thickness"]').forEach(r => {
                    r.addEventListener('change', function() {
                        plakatThickness = this.value;
                        form.querySelectorAll('#merch_pillPlakatThk2mm, #merch_pillPlakatThk3mm, #merch_pillPlakatThk5mm, #merch_pillPlakatThk1cm').forEach(p => p.classList.remove('active'));
                        this.closest('.choice-pill')?.classList.add('active');
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                form.querySelectorAll('input[name="merch_plakat_base"]').forEach(r => {
                    r.addEventListener('change', function() {
                        plakatBase = this.value;
                        form.querySelectorAll('#merch_pillPlakatBaseAkrilik, #merch_pillPlakatBaseHitam').forEach(p => p.classList.remove('active'));
                        this.closest('.choice-pill')?.classList.add('active');
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                form.querySelectorAll('input[name="merch_plakat_box"]').forEach(r => {
                    r.addEventListener('change', function() {
                        plakatBox = this.value;
                        form.querySelectorAll('#merch_pillPlakatWithBox, #merch_pillPlakatNoBox').forEach(p => p.classList.remove('active'));
                        this.closest('.choice-pill')?.classList.add('active');
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                const plakatQtyInput = document.getElementById('merch_plakatQtyInput');
                plakatQtyInput?.addEventListener('input', function() {
                    plakatQty = Math.max(1, parseInt(this.value, 10) || 1);
                    updateCalculation();
                });
                document.getElementById('merch_btnPlakatQtyMinus')?.addEventListener('click', () => {
                    plakatQty = Math.max(1, plakatQty - 1);
                    if (plakatQtyInput) plakatQtyInput.value = plakatQty;
                    updateCalculation();
                });
                document.getElementById('merch_btnPlakatQtyPlus')?.addEventListener('click', () => {
                    plakatQty += 1;
                    if (plakatQtyInput) plakatQtyInput.value = plakatQty;
                    updateCalculation();
                });
                form.querySelectorAll('#merch_panelPlakat .quick-qty-btn').forEach(b => {
                    b.addEventListener('click', function() {
                        form.querySelectorAll('#merch_panelPlakat .quick-qty-btn').forEach(btn => btn.classList.remove('active'));
                        this.classList.add('active');
                        plakatQty = parseInt(this.getAttribute('data-qty'), 10);
                        if (plakatQtyInput) plakatQtyInput.value = plakatQty;
                        updateCalculation();
                    });
                });
                document.getElementById('merch_checkPlakatDesign')?.addEventListener('change', function() {
                    plakatDesignFee = this.checked;
                    updateCalculation();
                });

                // 4. Nota
                form.querySelectorAll('input[name="merch_nota_paper"]').forEach(r => {
                    r.addEventListener('change', function() {
                        notaPaper = this.value;
                        form.querySelectorAll('#merch_cardNotaPaperNcr, #merch_cardNotaPaperHvs').forEach(c => c.classList.remove('active'));
                        this.closest('.choice-card')?.classList.add('active');

                        const pillPly1 = document.getElementById('merch_pillNotaPly1');
                        const pillPly2 = document.getElementById('merch_pillNotaPly2');
                        const pillPly3 = document.getElementById('merch_pillNotaPly3');
                        const pillPly4 = document.getElementById('merch_pillNotaPly4');
                        const pillInk3 = document.getElementById('merch_pillNotaInk3');

                        if (notaPaper === 'hvs') {
                            if (pillPly1) pillPly1.style.display = 'inline-flex';
                            if (pillPly2) pillPly2.style.display = 'none';
                            if (pillPly3) pillPly3.style.display = 'none';
                            if (pillPly4) pillPly4.style.display = 'none';
                            if (pillInk3) pillInk3.style.display = 'none';
                            notaPly = 1;
                            if (notaInk === 3) notaInk = 1;
                            pillPly1?.classList.add('active');
                            form.querySelectorAll('#merch_pillNotaPly2, #merch_pillNotaPly3, #merch_pillNotaPly4').forEach(p => p.classList.remove('active'));
                        } else {
                            if (pillPly1) pillPly1.style.display = 'none';
                            if (pillPly2) pillPly2.style.display = 'inline-flex';
                            if (pillPly3) pillPly3.style.display = 'inline-flex';
                            if (pillPly4) pillPly4.style.display = 'inline-flex';
                            if (pillInk3) pillInk3.style.display = 'inline-flex';
                            if (notaPly === 1) notaPly = 2;
                            form.querySelectorAll('#merch_pillNotaPly1, #merch_pillNotaPly2, #merch_pillNotaPly3, #merch_pillNotaPly4').forEach(p => p.classList.remove('active'));
                            document.getElementById('merch_pillNotaPly' + notaPly)?.classList.add('active');
                        }
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                form.querySelectorAll('input[name="merch_nota_ply"]').forEach(r => {
                    r.addEventListener('change', function() {
                        notaPly = parseInt(this.value, 10);
                        form.querySelectorAll('#merch_pillNotaPly1, #merch_pillNotaPly2, #merch_pillNotaPly3, #merch_pillNotaPly4').forEach(p => p.classList.remove('active'));
                        this.closest('.choice-pill')?.classList.add('active');
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                form.querySelectorAll('input[name="merch_nota_ink"]').forEach(r => {
                    r.addEventListener('change', function() {
                        notaInk = parseInt(this.value, 10);
                        form.querySelectorAll('#merch_pillNotaInk1, #merch_pillNotaInk2, #merch_pillNotaInk3').forEach(p => p.classList.remove('active'));
                        this.closest('.choice-pill')?.classList.add('active');
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                $('#merch_nota_size_select').on('change', function() {
                    notaSize = $(this).val();
                    const opt = this.options[this.selectedIndex];
                    notaBooksPerRim = parseInt(opt ? opt.getAttribute('data-books') : 40, 10) || 40;
                    updateCalculation();
                });
                const notaQtyInput = document.getElementById('merch_notaQtyInput');
                notaQtyInput?.addEventListener('input', function() {
                    notaRimQty = Math.max(1, parseInt(this.value, 10) || 1);
                    updateCalculation();
                });
                document.getElementById('merch_btnNotaQtyMinus')?.addEventListener('click', () => {
                    notaRimQty = Math.max(1, notaRimQty - 1);
                    if (notaQtyInput) notaQtyInput.value = notaRimQty;
                    updateCalculation();
                });
                document.getElementById('merch_btnNotaQtyPlus')?.addEventListener('click', () => {
                    notaRimQty += 1;
                    if (notaQtyInput) notaQtyInput.value = notaRimQty;
                    updateCalculation();
                });
                form.querySelectorAll('#merch_panelNota .quick-qty-btn').forEach(b => {
                    b.addEventListener('click', function() {
                        form.querySelectorAll('#merch_panelNota .quick-qty-btn').forEach(btn => btn.classList.remove('active'));
                        this.classList.add('active');
                        notaRimQty = parseInt(this.getAttribute('data-qty'), 10);
                        if (notaQtyInput) notaQtyInput.value = notaRimQty;
                        updateCalculation();
                    });
                });
                document.getElementById('merch_checkNotaNumerator')?.addEventListener('change', function() {
                    notaNumerator = this.checked;
                    updateCalculation();
                });
                document.getElementById('merch_checkNotaDesign')?.addEventListener('change', function() {
                    notaDesignFee = this.checked;
                    updateCalculation();
                });

                // 5. Mug
                const mugQtyInput = document.getElementById('merch_mugQtyInput');
                mugQtyInput?.addEventListener('input', function() {
                    mugQty = Math.max(1, parseInt(this.value, 10) || 1);
                    updateCalculation();
                    renderMatrixTable();
                });
                document.getElementById('merch_btnMugQtyMinus')?.addEventListener('click', () => {
                    mugQty = Math.max(1, mugQty - 1);
                    if (mugQtyInput) mugQtyInput.value = mugQty;
                    updateCalculation();
                    renderMatrixTable();
                });
                document.getElementById('merch_btnMugQtyPlus')?.addEventListener('click', () => {
                    mugQty += 1;
                    if (mugQtyInput) mugQtyInput.value = mugQty;
                    updateCalculation();
                    renderMatrixTable();
                });
                form.querySelectorAll('#merch_panelMug .quick-qty-btn').forEach(b => {
                    b.addEventListener('click', function() {
                        form.querySelectorAll('#merch_panelMug .quick-qty-btn').forEach(btn => btn.classList.remove('active'));
                        this.classList.add('active');
                        mugQty = parseInt(this.getAttribute('data-qty'), 10);
                        if (mugQtyInput) mugQtyInput.value = mugQty;
                        updateCalculation();
                        renderMatrixTable();
                    });
                });

                // 6. PVC Card
                const pvcCardQtyInput = document.getElementById('merch_pvcCardQtyInput');
                pvcCardQtyInput?.addEventListener('input', function() {
                    pvcCardQty = Math.max(1, parseInt(this.value, 10) || 1);
                    updateCalculation();
                    renderMatrixTable();
                });
                document.getElementById('merch_btnPvcCardQtyMinus')?.addEventListener('click', () => {
                    pvcCardQty = Math.max(1, pvcCardQty - 1);
                    if (pvcCardQtyInput) pvcCardQtyInput.value = pvcCardQty;
                    updateCalculation();
                    renderMatrixTable();
                });
                document.getElementById('merch_btnPvcCardQtyPlus')?.addEventListener('click', () => {
                    pvcCardQty += 1;
                    if (pvcCardQtyInput) pvcCardQtyInput.value = pvcCardQty;
                    updateCalculation();
                    renderMatrixTable();
                });
                form.querySelectorAll('#merch_panelPvcCard .quick-qty-btn').forEach(b => {
                    b.addEventListener('click', function() {
                        form.querySelectorAll('#merch_panelPvcCard .quick-qty-btn').forEach(btn => btn.classList.remove('active'));
                        this.classList.add('active');
                        pvcCardQty = parseInt(this.getAttribute('data-qty'), 10);
                        if (pvcCardQtyInput) pvcCardQtyInput.value = pvcCardQty;
                        updateCalculation();
                        renderMatrixTable();
                    });
                });

                // 7. Akrilik UV
                form.querySelectorAll('input[name="merch_akrilik_variant"]').forEach(r => {
                    r.addEventListener('change', function() {
                        akrilikVariant = this.value;
                        form.querySelectorAll('#merch_cardAkrilikGantungan2Muka, #merch_cardAkrilikGantungan1Muka, #merch_cardAkrilikGantunganPlastik, #merch_cardAkrilikStandee').forEach(c => c.classList.remove('active'));
                        this.closest('.choice-card')?.classList.add('active');
                        updateCalculation();
                        renderMatrixTable();
                    });
                });
                const akrilikUvQtyInput = document.getElementById('merch_akrilikUvQtyInput');
                akrilikUvQtyInput?.addEventListener('input', function() {
                    akrilikUvQty = Math.max(1, parseInt(this.value, 10) || 1);
                    updateCalculation();
                });
                document.getElementById('merch_btnAkrilikUvQtyMinus')?.addEventListener('click', () => {
                    akrilikUvQty = Math.max(1, akrilikUvQty - 1);
                    if (akrilikUvQtyInput) akrilikUvQtyInput.value = akrilikUvQty;
                    updateCalculation();
                });
                document.getElementById('merch_btnAkrilikUvQtyPlus')?.addEventListener('click', () => {
                    akrilikUvQty += 1;
                    if (akrilikUvQtyInput) akrilikUvQtyInput.value = akrilikUvQty;
                    updateCalculation();
                });
                form.querySelectorAll('#merch_panelAkrilikUv .quick-qty-btn').forEach(b => {
                    b.addEventListener('click', function() {
                        form.querySelectorAll('#merch_panelAkrilikUv .quick-qty-btn').forEach(btn => btn.classList.remove('active'));
                        this.classList.add('active');
                        akrilikUvQty = parseInt(this.getAttribute('data-qty'), 10);
                        if (akrilikUvQtyInput) akrilikUvQtyInput.value = akrilikUvQty;
                        updateCalculation();
                    });
                });

                // -------------------------------------------------------------
                // C. CLIENT-SIDE CALCULATION ENGINE
                // -------------------------------------------------------------
                function updateCalculation() {
                    let categoryLabel = 'MERCHANDISE';
                    let productTitle = '';
                    let specsDesc = '';
                    let unit = 0;
                    let total = 0;
                    let qty = 1;
                    let unitName = 'Pcs';
                    let unitCode = 'pcs';
                    let matName = 'Bahan Merchandise Standar';

                    if (activeSubTab === 'lanyard') {
                        categoryLabel = 'TALI LANYARD';
                        const widthLabel = (lanyardWidth === '2cm') ? '2.0 cm' : '2.5 cm';
                        const pkgLabel = (lanyardPackage === 'set') ? '1 Set (Holder + ID Card PVC)' : 'Hanya Tali Saja';
                        productTitle = `Tali Lanyard ${widthLabel} (${pkgLabel})`;
                        specsDesc = `Lebar ${widthLabel} · Cetak 2 Sisi · Paket: ${pkgLabel}`;

                        const tiers = dbLanyardTiers.filter(t => t.width_type === lanyardWidth && t.package_type === lanyardPackage);
                        let activeTier = tiers[0];
                        tiers.forEach(t => {
                            const min = parseInt(t.min_qty, 10);
                            const max = t.max_qty !== null ? parseInt(t.max_qty, 10) : Infinity;
                            if (lanyardQty >= min && lanyardQty <= max) activeTier = t;
                        });

                        unit = activeTier ? parseFloat(activeTier.price) : 20000;
                        qty = lanyardQty;
                        total = unit * qty;
                        matName = `Tali Tissue Sublimasi ${widthLabel}`;

                    } else if (activeSubTab === 'nametag') {
                        categoryLabel = 'PAPAN NAMA DADA';
                        const names = { biasa: 'Papan Nama Biasa', resin: 'Papan Nama Resin', resin_emas: 'Papan Nama Resin Emas' };
                        const fastenerLabel = (nametagFastener === 'magnet') ? 'Magnet Neodymium' : 'Peniti Stainless';
                        const item = dbNameTagItems.find(i => i.type_code === nametagType);

                        productTitle = item ? item.name : names[nametagType];
                        specsDesc = `Model Pengait: ${fastenerLabel}`;
                        unit = item ? parseFloat(item.price) : 35000;
                        qty = nametagQty;
                        total = unit * qty;
                        matName = `Akrilik / Logam (+ ${fastenerLabel})`;

                    } else if (activeSubTab === 'plakat') {
                        categoryLabel = 'PLAKAT PENGHARGAAN';
                        let item = null;
                        if (plakatMaterial === 'kayu') {
                            item = dbPlakatItems.find(i => i.material_type === 'kayu');
                            productTitle = 'Plakat Kayu Solid (+ Box Beludru)';
                            specsDesc = 'Bahan Kayu Solid Ukir Mewah · Termasuk Box Beludru';
                            matName = 'Kayu Solid Ukir';
                        } else {
                            item = dbPlakatItems.find(i =>
                                i.material_type === 'akrilik' &&
                                i.thickness === plakatThickness &&
                                i.base_type === plakatBase &&
                                i.box_type === plakatBox
                            );
                            const thk = plakatThickness.toUpperCase();
                            const baseLbl = (plakatBase === 'hitam') ? 'Dudukan Hitam' : 'Dudukan Akrilik';
                            const boxLbl = (plakatBox === 'box') ? 'Termasuk Box' : 'Tanpa Box';
                            productTitle = `Plakat Akrilik ${thk} (${baseLbl})`;
                            specsDesc = `Tebal ${thk} · ${baseLbl} · ${boxLbl} · 20x15 cm`;
                            matName = `Akrilik Bening ${thk}`;
                        }

                        unit = item ? parseFloat(item.price) : 210000;
                        const designExtra = plakatDesignFee ? 35000 : 0;
                        qty = plakatQty;
                        total = (unit * qty) + designExtra;

                    } else if (activeSubTab === 'nota') {
                        categoryLabel = 'BUKU NOTA FORM';
                        const paperLabel = (notaPaper === 'ncr') ? 'Kertas NCR Carbonless' : 'Kertas HVS Putih';
                        const item = dbNotaItems.find(i =>
                            i.paper_type === notaPaper &&
                            parseInt(i.ply_count, 10) === notaPly &&
                            parseInt(i.ink_count, 10) === notaInk
                        );

                        const sizeSelect = document.getElementById('merch_nota_size_select');
                        const sizeText = sizeSelect ? sizeSelect.options[sizeSelect.selectedIndex].text.split(' - ')[0] : '1/4 Folio';
                        const totalBooks = notaBooksPerRim * notaRimQty;

                        productTitle = item ? item.name : `Nota ${paperLabel} ${notaPly} Ply`;
                        specsDesc = `Ukuran: ${sizeText} (${totalBooks} Buku)${notaNumerator ? ' · Nomorator' : ''}`;
                        unit = item ? parseFloat(item.price) : 329000;
                        const designExtra = notaDesignFee ? 30000 : 0;
                        qty = notaRimQty;
                        unitName = 'Rim';
                        unitCode = 'rim';
                        total = (unit * qty) + designExtra;
                        matName = `${paperLabel} (${notaPly} Ply, ${notaInk} Tinta)`;

                    } else if (activeSubTab === 'mug') {
                        categoryLabel = 'MUG SUBLIMASI';
                        productTitle = 'Mug Keramik Sublimasi SNI Full Color';
                        let activeTier = dbMugItems[0];
                        dbMugItems.forEach(t => {
                            const min = parseInt(t.min_qty, 10);
                            const max = t.max_qty !== null ? parseInt(t.max_qty, 10) : Infinity;
                            if (mugQty >= min && mugQty <= max) activeTier = t;
                        });
                        unit = activeTier ? parseFloat(activeTier.price) : 25000;
                        qty = mugQty;
                        total = unit * qty;
                        specsDesc = `Keramik Putih SNI 11 oz · Tier: ${activeTier?.tier_label || '-'}`;
                        matName = 'Keramik Putih SNI 11 oz';

                    } else if (activeSubTab === 'pvccard') {
                        categoryLabel = 'KARTU PVC (ID CARD / KTA)';
                        productTitle = 'Kartu PVC Standar ATM (ID Card / KTA)';
                        let activeTier = dbPvcCardItems[0];
                        dbPvcCardItems.forEach(t => {
                            const min = parseInt(t.min_qty, 10);
                            const max = t.max_qty !== null ? parseInt(t.max_qty, 10) : Infinity;
                            if (pvcCardQty >= min && pvcCardQty <= max) activeTier = t;
                        });
                        unit = activeTier ? parseFloat(activeTier.price) : 10000;
                        qty = pvcCardQty;
                        total = unit * qty;
                        specsDesc = `PVC 0.76 mm · Cetak 2 Sisi · Tier: ${activeTier?.tier_label || '-'}`;
                        matName = 'PVC Standard ATM 0.76 mm';

                    } else if (activeSubTab === 'akrilikuv') {
                        categoryLabel = 'AKRILIK UV & GANTUNGAN KUNCI';
                        const item = resolveAkrilikUvTier(akrilikVariant, akrilikUvQty);

                        const itemName = item ? item.name : 'Gantungan Kunci Acrylic 2 Muka';
                        productTitle = itemName;
                        unit = item ? parseFloat(item.price) : 10000;
                        qty = akrilikUvQty;
                        total = unit * qty;
                        matName = akrilikVariant === 'gantungan_plastik' ? 'Bahan Plastik Custom' : 'Akrilik Bening 3 mm';
                        specsDesc = `${matName} · ${item?.spec_label || 'Custom'} · Tier: ${item?.tier_label || 'Standar'}`;
                    }

                    const resultObj = {
                        category: activeSubTab,
                        categoryLabel,
                        productName: productTitle,
                        itemDesc: specsDesc,
                        materialName: matName,
                        unitPrice: unit,
                        qty,
                        unitName,
                        unitCode,
                        subtotal: total,
                        notes: (document.getElementById('merch_custom_notes')?.value || '').trim()
                    };

                    window.mpEstimatorState.merchandise.lastResult = resultObj;
                    updateMerchStatusBadge(`Item Siap: ${mpFormatRupiah(total)}`);
                    document.dispatchEvent(new CustomEvent('mp:merchandise-calculated', { detail: resultObj }));
                }

                // -------------------------------------------------------------
                // D. PRICELIST MATRIX TABLE & PAGINATION
                // -------------------------------------------------------------
                function renderMatrixTable() {
                    const thead = document.getElementById('merchMatrixTableHead');
                    const tbody = document.getElementById('merchMatrixTableBody');
                    const title = document.getElementById('merch_matrixHeaderTitle');
                    const catBadge = document.getElementById('merch_matrixCategoryIndicatorBadge');
                    const searchInput = document.getElementById('merch_matrixSearch');
                    const searchClear = document.getElementById('merch_matrixSearchClear');
                    const query = (searchInput?.value || '').toLowerCase().trim();

                    if (!thead || !tbody) return;
                    if (searchClear) searchClear.style.display = query ? 'block' : 'none';

                    thead.innerHTML = '';
                    tbody.innerHTML = '';
                    let filtered = [];

                    if (activeSubTab === 'lanyard') {
                        title.textContent = 'Daftar Harga Tali Lanyard & ID Card (24 Tier)';
                        if (catBadge) catBadge.textContent = 'Tali Lanyard · 24 Data';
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
                        filtered = dbLanyardTiers.filter(t => !query || t.width_type.toLowerCase().includes(query) || t.package_type.toLowerCase().includes(query) || t.tier_label.toLowerCase().includes(query) || String(t.price).includes(query));
                    } else if (activeSubTab === 'nametag') {
                        title.textContent = 'Daftar Harga Papan Nama Dada / Name Tag (3 Varian)';
                        if (catBadge) catBadge.textContent = 'Name Tag · 3 Data';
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
                        filtered = dbNameTagItems.filter(i => !query || i.name.toLowerCase().includes(query) || (i.description && i.description.toLowerCase().includes(query)) || String(i.price).includes(query));
                    } else if (activeSubTab === 'plakat') {
                        title.textContent = 'Daftar Harga Plakat Akrilik UV & Kayu (13 Tipe)';
                        if (catBadge) catBadge.textContent = 'Plakat · 13 Data';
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
                        filtered = dbPlakatItems.filter(i => !query || i.name.toLowerCase().includes(query) || i.thickness.toLowerCase().includes(query) || i.base_type.toLowerCase().includes(query) || String(i.price).includes(query));
                    } else if (activeSubTab === 'nota') {
                        title.textContent = 'Daftar Harga Cetak Buku Nota NCR & HVS (11 Varian)';
                        if (catBadge) catBadge.textContent = 'Buku Nota · 11 Data';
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
                        filtered = dbNotaItems.filter(i => !query || i.name.toLowerCase().includes(query) || i.paper_type.toLowerCase().includes(query) || i.ply_label.toLowerCase().includes(query) || String(i.price).includes(query));
                    } else if (activeSubTab === 'mug') {
                        title.textContent = 'Daftar Harga Mug Sublimasi (6 Tier Grosir)';
                        if (catBadge) catBadge.textContent = 'Mug Sublimasi · 6 Data';
                        thead.innerHTML = `
                            <tr>
                                <th style="width: 55px; text-align: center;">No</th>
                                <th>Varian Mug</th>
                                <th>Rentang Kuantiti (Tier)</th>
                                <th>Min. Qty</th>
                                <th>Max. Qty</th>
                                <th style="text-align: right;">Harga Satuan</th>
                                <th style="text-align: center; width: 110px;">Aksi</th>
                            </tr>
                        `;
                        filtered = dbMugItems.filter(t => !query || t.name.toLowerCase().includes(query) || t.tier_label.toLowerCase().includes(query) || String(t.price).includes(query));
                    } else if (activeSubTab === 'pvccard') {
                        title.textContent = 'Daftar Harga Kartu PVC (ID Card / KTA — 7 Tier)';
                        if (catBadge) catBadge.textContent = 'Kartu PVC · 7 Data';
                        thead.innerHTML = `
                            <tr>
                                <th style="width: 55px; text-align: center;">No</th>
                                <th>Varian Kartu</th>
                                <th>Rentang Kuantiti (Tier)</th>
                                <th>Min. Qty</th>
                                <th>Max. Qty</th>
                                <th style="text-align: right;">Harga Satuan</th>
                                <th style="text-align: center; width: 110px;">Aksi</th>
                            </tr>
                        `;
                        filtered = dbPvcCardItems.filter(t => !query || t.name.toLowerCase().includes(query) || t.tier_label.toLowerCase().includes(query) || String(t.price).includes(query));
                    } else if (activeSubTab === 'akrilikuv') {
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
                        filtered = dbAkrilikUvItems.filter(i => !query || i.name.toLowerCase().includes(query) || (i.spec_label || '').toLowerCase().includes(query) || (i.tier_label || '').toLowerCase().includes(query) || String(i.price).includes(query));
                    }

                    const totalItems = filtered.length;
                    let pageSize = (matrixPageSize === 'all') ? totalItems : parseInt(matrixPageSize, 10);
                    if (!pageSize || pageSize < 1) pageSize = 10;

                    const totalPages = Math.max(1, Math.ceil(totalItems / pageSize));
                    if (matrixCurrentPage > totalPages) matrixCurrentPage = totalPages;
                    if (matrixCurrentPage < 1) matrixCurrentPage = 1;

                    const startIndex = (matrixCurrentPage - 1) * pageSize;
                    const endIndex = Math.min(startIndex + pageSize, totalItems);
                    const paginatedItems = filtered.slice(startIndex, endIndex);

                    if (totalItems === 0) {
                        tbody.innerHTML = `<tr><td colspan="8" style="text-align: center; padding: 32px; color: var(--t-muted);">Tidak ditemukan data harga yang sesuai dengan kata kunci "${query}".</td></tr>`;
                        renderPaginationControls(0, 0, 0, 1);
                        return;
                    }

                    paginatedItems.forEach((row, idx) => {
                        const rowNumber = startIndex + idx + 1;
                        const tr = document.createElement('tr');

                        if (activeSubTab === 'lanyard') {
                            const min = parseInt(row.min_qty, 10);
                            const max = row.max_qty !== null ? parseInt(row.max_qty, 10) : Infinity;
                            const isActive = (row.width_type === lanyardWidth && row.package_type === lanyardPackage && lanyardQty >= min && lanyardQty <= max);
                            if (isActive) tr.className = 'row-active';

                            const widthLabel = (row.width_type === '2cm') ? '2.0 cm' : '2.5 cm';
                            const pkgLabel = (row.package_type === 'set') ? '1 Set (Holder + ID Card PVC)' : 'Hanya Tali Saja';
                            tr.innerHTML = `
                                <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                                <td><strong>${widthLabel}</strong></td>
                                <td>${pkgLabel}</td>
                                <td>${row.tier_label}</td>
                                <td style="text-align: right; font-weight: 700; color: var(--primary);">${mpFormatRupiah(row.price)} / pcs</td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-table-pick" data-pick-lanyard="1" data-width="${row.width_type}" data-pkg="${row.package_type}" data-min="${row.min_qty}">Pilih</button>
                                </td>
                            `;
                        } else if (activeSubTab === 'nametag') {
                            if (row.type_code === nametagType) tr.className = 'row-active';
                            tr.innerHTML = `
                                <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                                <td><strong>${row.name}</strong></td>
                                <td>${row.fastener_options || 'Peniti, Magnet'}</td>
                                <td style="font-size: 12px; color: var(--t-muted);">${row.description || '-'}</td>
                                <td style="text-align: right; font-weight: 700; color: var(--primary);">${mpFormatRupiah(row.price)} / pcs</td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-table-pick" data-pick-nametag="${row.type_code}">Pilih</button>
                                </td>
                            `;
                        } else if (activeSubTab === 'plakat') {
                            const isActive = (plakatMaterial === 'kayu' && row.material_type === 'kayu') ||
                                (plakatMaterial === 'akrilik' && row.material_type === 'akrilik' && row.thickness === plakatThickness && row.base_type === plakatBase && row.box_type === plakatBox);
                            if (isActive) tr.className = 'row-active';
                            tr.innerHTML = `
                                <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                                <td><strong>${row.name}</strong></td>
                                <td>${row.thickness.toUpperCase()}</td>
                                <td>${row.base_type === 'hitam' ? 'Dudukan Hitam' : (row.base_type === 'kayu' ? 'Dudukan Kayu' : 'Dudukan Akrilik')}</td>
                                <td>${row.box_type === 'box' ? 'Ya (+ Box)' : 'Tanpa Box'}</td>
                                <td style="text-align: right; font-weight: 700; color: var(--primary);">${mpFormatRupiah(row.price)} / pcs</td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-table-pick" data-pick-plakat="1" data-mat="${row.material_type}" data-thk="${row.thickness}" data-base="${row.base_type}" data-box="${row.box_type}">Pilih</button>
                                </td>
                            `;
                        } else if (activeSubTab === 'nota') {
                            if (row.paper_type === notaPaper && parseInt(row.ply_count, 10) === notaPly && parseInt(row.ink_count, 10) === notaInk) tr.className = 'row-active';
                            tr.innerHTML = `
                                <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                                <td><strong>${row.name}</strong></td>
                                <td>${row.paper_type === 'ncr' ? 'Kertas NCR' : 'Kertas HVS'}</td>
                                <td>${row.ply_label}</td>
                                <td>${row.ink_label}</td>
                                <td>${row.sheets_per_book} ${row.paper_type === 'ncr' ? 'Set' : 'Lembar'}</td>
                                <td style="text-align: right; font-weight: 700; color: var(--primary);">${mpFormatRupiah(row.price)} / rim</td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-table-pick" data-pick-nota="1" data-paper="${row.paper_type}" data-ply="${row.ply_count}" data-ink="${row.ink_count}">Pilih</button>
                                </td>
                            `;
                        } else if (activeSubTab === 'mug') {
                            const min = parseInt(row.min_qty, 10);
                            const max = row.max_qty !== null ? parseInt(row.max_qty, 10) : Infinity;
                            if (mugQty >= min && mugQty <= max) tr.className = 'row-active';
                            tr.innerHTML = `
                                <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                                <td><strong>${row.name}</strong></td>
                                <td>${row.tier_label}</td>
                                <td>${row.min_qty} pcs</td>
                                <td>${row.max_qty !== null ? row.max_qty + ' pcs' : 'Unlimited'}</td>
                                <td style="text-align: right; font-weight: 700; color: var(--primary);">${mpFormatRupiah(row.price)} / pcs</td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-table-pick" data-pick-mug="1" data-min="${row.min_qty}">Pilih</button>
                                </td>
                            `;
                        } else if (activeSubTab === 'pvccard') {
                            const min = parseInt(row.min_qty, 10);
                            const max = row.max_qty !== null ? parseInt(row.max_qty, 10) : Infinity;
                            if (pvcCardQty >= min && pvcCardQty <= max) tr.className = 'row-active';
                            tr.innerHTML = `
                                <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                                <td><strong>${row.name}</strong></td>
                                <td>${row.tier_label}</td>
                                <td>${row.min_qty} pcs</td>
                                <td>${row.max_qty !== null ? row.max_qty + ' pcs' : 'Unlimited'}</td>
                                <td style="text-align: right; font-weight: 700; color: var(--primary);">${mpFormatRupiah(row.price)} / pcs</td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-table-pick" data-pick-pvccard="1" data-min="${row.min_qty}">Pilih</button>
                                </td>
                            `;
                        } else if (activeSubTab === 'akrilikuv') {
                            const rowVarKey = getAkrilikVariantKey(row.name);
                            const min = parseInt(row.min_qty ?? 1, 10);
                            const max = (row.max_qty !== null && row.max_qty !== undefined && row.max_qty !== '') ? parseInt(row.max_qty, 10) : Infinity;
                            if (akrilikVariant === rowVarKey && akrilikUvQty >= min && akrilikUvQty <= max) tr.className = 'row-active';
                            tr.innerHTML = `
                                <td style="text-align: center; color: var(--t-muted);">${rowNumber}</td>
                                <td><strong>${row.name}</strong></td>
                                <td>${row.spec_label}</td>
                                <td>${row.tier_label || 'Semua Qty'}</td>
                                <td>${row.min_order_qty || 1} pcs</td>
                                <td style="text-align: right; font-weight: 700; color: var(--primary);">${mpFormatRupiah(row.price)} / pcs</td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn-table-pick" data-pick-akrilikuv="1" data-variant="${rowVarKey}" data-min="${min}">Pilih</button>
                                </td>
                            `;
                        }

                        tbody.appendChild(tr);
                    });

                    // Tombol "Pilih" pada setiap baris matriks
                    tbody.querySelectorAll('.btn-table-pick').forEach(btn => {
                        btn.addEventListener('click', function() {
                            if (this.hasAttribute('data-pick-lanyard')) {
                                form.querySelector(`input[name="merch_lanyard_width"][value="${this.getAttribute('data-width')}"]`)?.click();
                                form.querySelector(`input[name="merch_lanyard_package"][value="${this.getAttribute('data-pkg')}"]`)?.click();
                                lanyardQty = parseInt(this.getAttribute('data-min'), 10) || 1;
                                if (lanyardQtyInput) lanyardQtyInput.value = lanyardQty;
                            } else if (this.hasAttribute('data-pick-nametag')) {
                                form.querySelector(`input[name="merch_nametag_type"][value="${this.getAttribute('data-pick-nametag')}"]`)?.click();
                            } else if (this.hasAttribute('data-pick-plakat')) {
                                const mat = this.getAttribute('data-mat');
                                form.querySelector(`input[name="merch_plakat_material"][value="${mat}"]`)?.click();
                                if (mat === 'akrilik') {
                                    let box = this.getAttribute('data-box');
                                    if (box === 'nobox') box = 'tanpa_box';
                                    form.querySelector(`input[name="merch_plakat_thickness"][value="${this.getAttribute('data-thk')}"]`)?.click();
                                    form.querySelector(`input[name="merch_plakat_base"][value="${this.getAttribute('data-base')}"]`)?.click();
                                    form.querySelector(`input[name="merch_plakat_box"][value="${box}"]`)?.click();
                                }
                            } else if (this.hasAttribute('data-pick-nota')) {
                                form.querySelector(`input[name="merch_nota_paper"][value="${this.getAttribute('data-paper')}"]`)?.click();
                                form.querySelector(`input[name="merch_nota_ply"][value="${this.getAttribute('data-ply')}"]`)?.click();
                                form.querySelector(`input[name="merch_nota_ink"][value="${this.getAttribute('data-ink')}"]`)?.click();
                            } else if (this.hasAttribute('data-pick-mug')) {
                                mugQty = parseInt(this.getAttribute('data-min'), 10) || 1;
                                if (mugQtyInput) mugQtyInput.value = mugQty;
                            } else if (this.hasAttribute('data-pick-pvccard')) {
                                pvcCardQty = parseInt(this.getAttribute('data-min'), 10) || 1;
                                if (pvcCardQtyInput) pvcCardQtyInput.value = pvcCardQty;
                            } else if (this.hasAttribute('data-pick-akrilikuv')) {
                                const minPick = parseInt(this.getAttribute('data-min'), 10) || 1;
                                akrilikUvQty = minPick;
                                if (akrilikUvQtyInput) akrilikUvQtyInput.value = akrilikUvQty;
                                form.querySelector(`input[name="merch_akrilik_variant"][value="${this.getAttribute('data-variant')}"]`)?.click();
                            }
                            updateCalculation();
                            renderMatrixTable();
                        });
                    });

                    renderPaginationControls(startIndex + 1, endIndex, totalItems, totalPages);
                }

                function renderPaginationControls(start, end, total, totalPages) {
                    const info = document.getElementById('merch_matrixPageInfo');
                    const controls = document.getElementById('merch_matrixPagination');
                    if (!info || !controls) return;

                    if (total === 0) {
                        info.textContent = 'Menampilkan 0 data';
                        controls.innerHTML = '';
                        return;
                    }

                    info.textContent = `Menampilkan ${start} - ${end} dari ${total} data`;
                    controls.innerHTML = '';

                    const btnPrev = document.createElement('button');
                    btnPrev.type = 'button';
                    btnPrev.className = 'btn-page-nav';
                    btnPrev.innerHTML = '<i class="bi bi-chevron-left"></i>';
                    btnPrev.disabled = (matrixCurrentPage <= 1);
                    btnPrev.addEventListener('click', () => {
                        if (matrixCurrentPage > 1) { matrixCurrentPage--; renderMatrixTable(); }
                    });
                    controls.appendChild(btnPrev);

                    for (let p = 1; p <= totalPages; p++) {
                        const btnPage = document.createElement('button');
                        btnPage.type = 'button';
                        btnPage.className = 'btn-page-nav' + (p === matrixCurrentPage ? ' active' : '');
                        btnPage.textContent = p;
                        btnPage.addEventListener('click', () => { matrixCurrentPage = p; renderMatrixTable(); });
                        controls.appendChild(btnPage);
                    }

                    const btnNext = document.createElement('button');
                    btnNext.type = 'button';
                    btnNext.className = 'btn-page-nav';
                    btnNext.innerHTML = '<i class="bi bi-chevron-right"></i>';
                    btnNext.disabled = (matrixCurrentPage >= totalPages);
                    btnNext.addEventListener('click', () => {
                        if (matrixCurrentPage < totalPages) { matrixCurrentPage++; renderMatrixTable(); }
                    });
                    controls.appendChild(btnNext);
                }

                document.getElementById('merch_matrixSearch')?.addEventListener('input', () => {
                    matrixCurrentPage = 1;
                    renderMatrixTable();
                });
                document.getElementById('merch_matrixSearchClear')?.addEventListener('click', () => {
                    const sInput = document.getElementById('merch_matrixSearch');
                    if (sInput) sInput.value = '';
                    matrixCurrentPage = 1;
                    renderMatrixTable();
                });
                $('#merch_matrixPageSize').on('change', function() {
                    matrixPageSize = $(this).val();
                    matrixCurrentPage = 1;
                    renderMatrixTable();
                });

                document.getElementById('merch_btnResetForm')?.addEventListener('click', function() {
                    form.querySelector('input[name="merch_lanyard_width"][value="2cm"]')?.click();
                    form.querySelector('input[name="merch_lanyard_package"][value="set"]')?.click();
                    lanyardQty = 25;
                    if (lanyardQtyInput) lanyardQtyInput.value = 25;
                    const notesEl = document.getElementById('merch_custom_notes');
                    if (notesEl) notesEl.value = '';
                    updateCalculation();
                    renderMatrixTable();
                });

                // Inisialisasi awal
                updateCalculation();
                renderMatrixTable();
            })();

            // =================================================================
            // 8. ORKESTRATOR RINGKASAN MULTI-PRODUK (KERANJANG LINTAS KATEGORI)
            // =================================================================
            (function initMultiProductSummaryOrchestrator() {
                const UNIT_MAP = {
                    lbr: '{{ $cetakiaUnitMap['lbr'] ?? ($cetakiaLembarUnitId ?? '019b8a5f-486a-7779-a895-9cbfce459ae8') }}',
                    pcs: '{{ $cetakiaUnitMap['pcs'] ?? '019b8a5f-0400-77c0-aeac-3f9eeaed8889' }}',
                    rim: '{{ $cetakiaUnitMap['rim'] ?? '019b8a5f-2942-7383-be6b-a7984193d8ab' }}',
                    m2:  '{{ $cetakiaUnitMap['m2'] ?? ($cetakiaLembarUnitId ?? '019b8a5f-486a-7779-a895-9cbfce459ae8') }}'
                };

                let mpQueue = [];
                let mpQueueSeq = 1;
                let pendingCetakiaPayload = null;

                function escapeHtml(str) {
                    return String(str ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#39;');
                }

                function setTxt(id, val) {
                    const el = document.getElementById(id);
                    if (el) el.textContent = val;
                }

                function showMpToast(title, desc, type = 'success') {
                    let container = document.getElementById('mpNotifToastContainer');
                    if (!container) {
                        container = document.createElement('div');
                        container.id = 'mpNotifToastContainer';
                        container.style.cssText = 'position: fixed; top: 24px; right: 24px; z-index: 9999999; display: flex; flex-direction: column; gap: 10px; pointer-events: none;';
                        document.body.appendChild(container);
                    }
                    const colors = { success: '#10b981', warning: '#f59e0b', error: '#ef4444', info: '#3b82f6' };
                    const icons  = { success: 'bi-check-circle-fill', warning: 'bi-exclamation-triangle-fill', error: 'bi-x-circle-fill', info: 'bi-info-circle-fill' };
                    const col = colors[type] || colors.success;
                    const ico = icons[type] || icons.success;

                    const toast = document.createElement('div');
                    toast.style.cssText = `display: flex; align-items: center; gap: 12px; min-width: 310px; max-width: 430px; padding: 13px 16px; border-radius: 12px; background: var(--bg-card); color: var(--t-base); border: 1px solid var(--border); border-left: 5px solid ${col}; box-shadow: 0 16px 36px rgba(0,0,0,0.35); pointer-events: auto; transform: translateX(120%); opacity: 0; transition: transform 0.3s ease, opacity 0.3s ease;`;
                    toast.innerHTML = `
                        <i class="bi ${ico}" style="color: ${col}; font-size: 20px;"></i>
                        <div style="flex: 1;">
                            <div style="font-weight: 700; font-size: 13px; margin-bottom: 2px;">${escapeHtml(title)}</div>
                            <div style="font-size: 12px; color: var(--t-muted); line-height: 1.4;">${escapeHtml(desc)}</div>
                        </div>
                        <button type="button" style="background:none; border:none; color:var(--t-muted); cursor:pointer; font-size:15px;">&times;</button>
                    `;
                    container.appendChild(toast);
                    requestAnimationFrame(() => { toast.style.transform = 'translateX(0)'; toast.style.opacity = '1'; });
                    const dismiss = () => {
                        toast.style.transform = 'translateX(120%)';
                        toast.style.opacity = '0';
                        setTimeout(() => toast.remove(), 320);
                    };
                    toast.querySelector('button').addEventListener('click', dismiss);
                    setTimeout(dismiss, 3800);
                }

                // -------------------------------------------------------------
                // A. NORMALIZER LINTAS KATEGORI (5 MODUL -> 1 SKEMA SERAGAM)
                // -------------------------------------------------------------
                function normalizeActiveTabResult(tabKey) {
                    const state = window.mpEstimatorState || {};

                    if (tabKey === 'a3plus' && state.a3plus?.lastResult) {
                        const d = state.a3plus.lastResult;
                        const sheets = Math.max(1, parseInt(d.total_sheets, 10) || 1);
                        const subtotal = Number(d.subtotal ?? d.grand_total) || 0;
                        const totalHpp = Number(d.total_hpp) || 0;
                        const unitPrice = sheets > 0 ? Math.round((subtotal / sheets) * 100) / 100 : subtotal;
                        return {
                            tabKey: 'a3plus',
                            categoryLabel: 'Digital Print A3+',
                            itemName: d.material_name || 'Digital Print A3+',
                            materialName: d.material_name || '-',
                            specsSummary: `${d.color_side || 'Full Color'} · ${d.finished_size || '-'} · ${Number(d.qty || 0).toLocaleString('id-ID')} pcs (${sheets} lbr A3+) · ${d.finishing_summary || 'Tanpa Finishing'}`,
                            itemDesc: `${d.material_name || '-'}_${d.color_side || '-'}_${d.finished_size || '-'}_${d.finishing_summary || 'Tanpa Finishing'}`,
                            qty: sheets,
                            unitName: 'Lembar',
                            unitCode: 'lbr',
                            unitId: UNIT_MAP.lbr,
                            unitPrice,
                            subtotal,
                            totalHpp,
                            technicalDetails: d
                        };
                    }

                    if (tabKey === 'large-format' && state.largeFormat?.lastResult) {
                        const d = state.largeFormat.lastResult;
                        const isDisplay = String(d.category_name || '').toLowerCase() === 'display';
                        const qtyVal = Math.max(1, parseInt(d.qty, 10) || 1);
                        const subtotal = Number(d.subtotal ?? d.grand_total) || 0;
                        const totalHpp = Number(d.total_hpp) || 0;
                        const unitPrice = qtyVal > 0 ? Math.round((subtotal / qtyVal) * 100) / 100 : subtotal;
                        const lamText = d.lamination?.name ? `Laminasi ${d.lamination.name}` : 'Tanpa Laminasi';
                        const compNames = Array.isArray(d.additional_components)
                            ? d.additional_components.map(c => `${c.name || 'Komponen'} (${c.qty || 1}x)`)
                            : [];
                        const minChargeNote = (!isDisplay && Number(d.minimum_charge) > Number(d.production_area))
                            ? ` (Min Charge ${Number(d.minimum_charge)} m²)`
                            : '';

                        return {
                            tabKey: 'large-format',
                            categoryLabel: `Large Format (${d.category_name || 'Umum'})`,
                            itemName: d.material_name || 'Cetak Large Format',
                            materialName: d.material_name || '-',
                            specsSummary: isDisplay
                                ? `Paket Display ${d.size || '-'} · ${qtyVal} pcs${compNames.length ? ' · +' + compNames.join(', ') : ''}`
                                : `Ukuran ${d.size || '-'} (${qtyVal} pcs) · Luas Tagih ${Number(d.billing_area || 0).toLocaleString('id-ID')} m²${minChargeNote} · ${lamText}${compNames.length ? ' · +' + compNames.join(', ') : ''}`,
                            itemDesc: [
                                d.material_name || 'Large Format',
                                d.size || '-',
                                isDisplay ? `${qtyVal} pcs` : `${Number(d.billing_area || 0)} m2`,
                                lamText,
                                ...compNames
                            ].join('_'),
                            qty: qtyVal,
                            unitName: 'Pcs',
                            unitCode: 'pcs',
                            unitId: UNIT_MAP.pcs,
                            unitPrice,
                            subtotal,
                            totalHpp,
                            technicalDetails: d
                        };
                    }

                    if (tabKey === 'offset' && state.offset?.lastResult) {
                        const d = state.offset.lastResult;
                        const isDigital = (d.mode === 'digital' || d.method === 'digital');
                        const prodName = d.product?.name || 'Brosur & Flayer';
                        const matName = d.material?.name || '-';
                        const sides = Number(isDigital ? d.specs?.print_sides : d.input?.print_sides) === 2 ? '2 Sisi' : '1 Sisi';
                        const subtotal = Number(d.totals?.total_selling_price) || 0;
                        const totalHpp = Number(d.totals?.total_hpp) || 0;
                        const rawRims = parseFloat(d.input?.rims) || 0;
                        const useLembarUnit = isDigital || rawRims < 1;
                        const pcsTotal = Number(isDigital ? d.specs?.pieces : d.specs?.total_pieces) || 0;
                        const qtyVal = useLembarUnit
                            ? Math.max(1, pcsTotal || Math.round(rawRims * 500) || parseInt(d.specs?.a3_sheets_needed, 10) || 1)
                            : Math.max(1, rawRims);
                        const unitPrice = qtyVal > 0 ? Math.round((subtotal / qtyVal) * 100) / 100 : subtotal;
                        return {
                            tabKey: 'offset',
                            categoryLabel: 'Brosur & Flayer',
                            itemName: `${prodName} - ${matName}`,
                            materialName: matName,
                            specsSummary: `${isDigital ? 'Digital A3+' : 'Offset SM 52'} · ${sides} · ${pcsTotal.toLocaleString('id-ID')} pcs (${qtyVal} ${useLembarUnit ? 'Lbr' : 'Rim'})`,
                            itemDesc: `${prodName}_${matName}_${sides}_${pcsTotal}pcs`,
                            qty: qtyVal,
                            unitName: useLembarUnit ? 'Lembar' : 'Rim',
                            unitCode: useLembarUnit ? 'lbr' : 'rim',
                            unitId: useLembarUnit ? UNIT_MAP.lbr : UNIT_MAP.rim,
                            unitPrice,
                            subtotal,
                            totalHpp,
                            technicalDetails: d
                        };
                    }

                    if (tabKey === 'calendar' && state.calendar?.lastResult) {
                        const d = state.calendar.lastResult;
                        const isMeja = d.calendar_type === 'meja';
                        const isDigital = d.recommended_route === 'digital';
                        const rec = isDigital ? d.digital : d.offset;
                        const qtyVal = Math.max(1, parseInt(d.qty, 10) || 1);
                        const subtotal = Number(d.recommended_total_offer) || 0;
                        const totalHpp = Number(rec?.hpp_total) || 0;
                        const unitPrice = qtyVal > 0 ? Math.round((subtotal / qtyVal) * 100) / 100 : subtotal;
                        const finName = isMeja
                            ? `${d.support_detail?.name || 'Board Stand'} + Spiral`
                            : (d.finishing_detail?.name || 'Klem Seng');
                        const itemTitle = `${isMeja ? 'Kalender Meja' : 'Kalender Dinding'} ${d.size_label || ''}`.trim();
                        const cetakiaItemTitle = isMeja 
                            ? 'Desk Calendar'
                            : (Number(d.leaf_count) === 1 ? 'Poster Calendar' : 'Wall Calendar');
                        return {
                            tabKey: 'calendar',
                            categoryLabel: 'Kalender',
                            itemName: itemTitle,
                            cetakiaItemName: cetakiaItemTitle,
                            materialName: d.material_name || '-',
                            specsSummary: `${d.material_name || '-'} · ${d.leaf_count || 1} Lembar · ${finName} · ${qtyVal.toLocaleString('id-ID')} pcs (${isDigital ? 'Digital A3+' : 'Offset'})`,
                            itemDesc: `${itemTitle}_${d.material_name || '-'}_${d.leaf_count || 1}Lbr_${finName}_${qtyVal}pcs`,
                            qty: qtyVal,
                            unitName: 'Pcs',
                            unitCode: 'pcs',
                            unitId: UNIT_MAP.pcs,
                            unitPrice,
                            subtotal,
                            totalHpp,
                            technicalDetails: d
                        };
                    }

                    if (tabKey === 'merchandise' && state.merchandise?.lastResult) {
                        const d = state.merchandise.lastResult;
                        const qtyVal = Math.max(1, parseInt(d.qty, 10) || 1);
                        const subtotal = Number(d.subtotal) || 0;
                        const unitPrice = qtyVal > 0 ? Math.round((subtotal / qtyVal) * 100) / 100 : subtotal;
                        const uCode = d.unitCode === 'rim' ? 'rim' : 'pcs';
                        return {
                            tabKey: 'merchandise',
                            categoryLabel: `Merchandise (${d.categoryLabel || 'Umum'})`,
                            itemName: d.productName || 'Produk Merchandise',
                            materialName: d.materialName || '-',
                            specsSummary: `${d.itemDesc || '-'} · ${qtyVal.toLocaleString('id-ID')} ${d.unitName || 'Pcs'}`,
                            itemDesc: `${d.productName || '-'}_${d.itemDesc || '-'}`,
                            qty: qtyVal,
                            unitName: d.unitName || 'Pcs',
                            unitCode: uCode,
                            unitId: UNIT_MAP[uCode] || UNIT_MAP.pcs,
                            unitPrice,
                            subtotal,
                            totalHpp: 0,
                            technicalDetails: d
                        };
                    }

                    return null;
                }

                // -------------------------------------------------------------
                // B. KALKULASI GLOBAL (KERANJANG PERSISTEN + DISKON + PPN 11%)
                // -------------------------------------------------------------
                function readGlobalDiscount(subTotal) {
                    const checked = document.querySelector('input[name="mp_discount_type"]:checked');
                    const rawType = checked ? checked.value : 'none';
                    const rawVal = (document.getElementById('mp_discount_value')?.value || '').trim();

                    if (rawType === 'percentage') {
                        const pct = Math.max(0, Math.min(100, parseFloat(rawVal.replace(',', '.')) || 0));
                        const amount = Math.min(subTotal, Math.round(((subTotal * pct) / 100) * 100) / 100);
                        return { rawType, type: 'percent', value: pct, amount, label: `${pct}%` };
                    }
                    if (rawType === 'nominal') {
                        const nom = Math.max(0, parseFloat(rawVal.replace(/\./g, '').replace(',', '.')) || 0);
                        const amount = Math.min(subTotal, Math.round(nom * 100) / 100);
                        return { rawType, type: 'nominal', value: nom, amount, label: 'Nominal' };
                    }
                    return { rawType: 'none', type: 'percent', value: 0, amount: 0, label: '' };
                }

                function getEffectiveQuotationItems() {
                    if (mpQueue.length > 0) return mpQueue;
                    const activeItem = normalizeActiveTabResult(window.mpEstimatorState.activeTab);
                    return activeItem ? [activeItem] : [];
                }

                function computeGlobalSummary() {
                    const items = getEffectiveQuotationItems();
                    const isFromQueue = mpQueue.length > 0;
                    const subTotal = Math.round(items.reduce((s, it) => s + (Number(it.subtotal) || 0), 0) * 100) / 100;
                    const totalHpp = Math.round(items.reduce((s, it) => s + (Number(it.totalHpp) || 0), 0) * 100) / 100;
                    const disc = readGlobalDiscount(subTotal);
                    const dpp = Math.max(0, Math.round((subTotal - disc.amount) * 100) / 100);
                    const isTax = Boolean(document.getElementById('mp_tax_enabled_check')?.checked);
                    const taxAmount = isTax ? Math.round(((dpp * 11) / 100) * 100) / 100 : 0;
                    const grandTotal = Math.round((dpp + taxAmount) * 100) / 100;
                    const profit = Math.round((grandTotal - totalHpp) * 100) / 100;
                    const margin = grandTotal > 0 ? (profit / grandTotal) * 100 : 0;
                    const markup = totalHpp > 0 ? (profit / totalHpp) * 100 : 0;

                    return {
                        items,
                        count: items.length,
                        isFromQueue,
                        subTotal,
                        totalHpp,
                        discountType: disc.type,
                        rawDiscountType: disc.rawType,
                        discountValue: disc.value,
                        discountAmount: disc.amount,
                        discountLabel: disc.label,
                        dpp,
                        isTax,
                        taxAmount,
                        grandTotal,
                        profit,
                        margin,
                        markup
                    };
                }

                const ptLabel = $('#price_type').val() === 'division' ? 'Harga Divisi' : 'Harga Umum';
                setTxt('mp_priceTypeBadge', ptLabel);

                const activeTab = window.mpEstimatorState.activeTab;
                const activeItem = normalizeActiveTabResult(activeTab);
                const emptyBox = document.getElementById('mp_activeEmptyBox');
                const activeBox = document.getElementById('mp_activeItemBox');
                const errorBox = document.getElementById('mp_activeErrorBox');
                const lfError = (activeTab === 'large-format') ? window.mpEstimatorState.largeFormat?.lastError : null;

                if (lfError) {
                    if (emptyBox) emptyBox.style.display = 'none';
                    if (activeBox) activeBox.style.display = 'none';
                    if (errorBox) {
                        errorBox.style.display = 'block';
                        setTxt('mp_activeErrorMessage', lfError.message);
                        const btnSwap = document.getElementById('mp_btnSwapLfDimensions');
                        const tipSwap = document.getElementById('mp_swapLfTipText');
                        const btnNoLam = document.getElementById('mp_btnDisableLfLamination');

                        if (btnSwap) btnSwap.style.display = lfError.canSwap ? 'inline-flex' : 'none';
                        setTxt('mp_swapLenPreview', lfError.swapLength);
                        setTxt('mp_swapWidPreview', lfError.swapWidth);
                        if (tipSwap) {
                            tipSwap.style.display = lfError.canSwap ? 'block' : 'none';
                            tipSwap.textContent = lfError.canSwap
                                ? `Produk muat jika diputar: Panjang ${lfError.swapLength} cm × Lebar ${lfError.swapWidth} cm (roll ${lfError.matWidth} cm).`
                                : '';
                        }
                        if (btnNoLam) btnNoLam.style.display = lfError.canDisableLamination ? 'inline-flex' : 'none';
                    }
                } else if (activeItem) {
                    if (errorBox) errorBox.style.display = 'none';
                    if (emptyBox) emptyBox.style.display = 'none';
                    if (activeBox) activeBox.style.display = 'block';
                    setTxt('mp_activeCatBadge', activeItem.categoryLabel);
                    setTxt('mp_activeItemTitle', activeItem.itemName);
                    setTxt('mp_activeItemSpec', activeItem.specsSummary);
                    setTxt('mp_activeItemSubtotal', mpFormatRupiah(activeItem.subtotal));
                    setTxt('mp_activeItemUnitPrice', `${mpFormatRupiah(activeItem.unitPrice)} / ${activeItem.unitCode}`);
                    setTxt('mp_activeItemQty', `${Number(activeItem.qty).toLocaleString('id-ID')} ${activeItem.unitName}`);
                    setTxt('mp_activeItemHpp', activeItem.totalHpp > 0 ? mpFormatRupiah(activeItem.totalHpp) : '-');
                } else {
                    if (errorBox) errorBox.style.display = 'none';
                    if (emptyBox) emptyBox.style.display = 'block';
                    if (activeBox) activeBox.style.display = 'none';
                    if (mpQueue.length > 0) {
                        setTxt('mp_activeEmptyTitle', 'Daftar Penawaran Aktif (' + mpQueue.length + ' Item)');
                        setTxt('mp_activeEmptyDesc', 'Item yang sudah ditambahkan tetap tersimpan di bawah. Lengkapi form di samping jika ingin menambah item lain.');
                    } else {
                        setTxt('mp_activeEmptyTitle', 'Item Aktif Belum Terhitung');
                        setTxt('mp_activeEmptyDesc', 'Lengkapi spesifikasi produk pada tab aktif untuk melihat estimasi dan menambahkannya ke daftar penawaran.');
                    }
                }

                // -------------------------------------------------------------
                // C. RENDER UI KOLOM KANAN
                // -------------------------------------------------------------
                function refreshSummaryUI() {
                    const ptLabel = $('#price_type').val() === 'division' ? 'Harga Divisi' : 'Harga Umum';
                    setTxt('mp_priceTypeBadge', ptLabel);

                    const activeItem = normalizeActiveTabResult(window.mpEstimatorState.activeTab);
                    const emptyBox = document.getElementById('mp_activeEmptyBox');
                    const activeBox = document.getElementById('mp_activeItemBox');

                    if (activeItem) {
                        if (emptyBox) emptyBox.style.display = 'none';
                        if (activeBox) activeBox.style.display = 'block';
                        setTxt('mp_activeCatBadge', activeItem.categoryLabel);
                        setTxt('mp_activeItemTitle', activeItem.itemName);
                        setTxt('mp_activeItemSpec', activeItem.specsSummary);
                        setTxt('mp_activeItemSubtotal', mpFormatRupiah(activeItem.subtotal));
                        setTxt('mp_activeItemUnitPrice', `${mpFormatRupiah(activeItem.unitPrice)} / ${activeItem.unitCode}`);
                        setTxt('mp_activeItemQty', `${Number(activeItem.qty).toLocaleString('id-ID')} ${activeItem.unitName}`);
                        setTxt('mp_activeItemHpp', activeItem.totalHpp > 0 ? mpFormatRupiah(activeItem.totalHpp) : '-');
                    } else {
                        if (emptyBox) emptyBox.style.display = 'block';
                        if (activeBox) activeBox.style.display = 'none';
                        if (mpQueue.length > 0) {
                            setTxt('mp_activeEmptyTitle', 'Daftar Penawaran Aktif (' + mpQueue.length + ' Item)');
                            setTxt('mp_activeEmptyDesc', 'Item yang sudah ditambahkan tetap tersimpan di bawah. Lengkapi form di samping jika ingin menambah item lain.');
                        } else {
                            setTxt('mp_activeEmptyTitle', 'Item Aktif Belum Terhitung');
                            setTxt('mp_activeEmptyDesc', 'Lengkapi spesifikasi produk pada tab aktif untuk melihat estimasi dan menambahkannya ke daftar penawaran.');
                        }
                    }

                    const summary = computeGlobalSummary();
                    const queueContainer = document.getElementById('mp_queueContainer');
                    const queueListWrap = document.getElementById('mp_queueListWrap');
                    const queueListEl = document.getElementById('mp_queueList');

                    if (summary.count === 0) {
                        if (queueContainer) queueContainer.style.display = 'none';
                        return;
                    }

                    if (queueContainer) queueContainer.style.display = 'block';

                    if (mpQueue.length > 0) {
                        if (queueListWrap) queueListWrap.style.display = 'block';
                        setTxt('mp_queueCountBadge', `${mpQueue.length} Item`);
                        if (queueListEl) {
                            queueListEl.innerHTML = mpQueue.map((it, idx) => `
                                <div class="mp-queue-item">
                                    <div class="mp-queue-item-main">
                                        <div class="mp-queue-item-top">
                                            <span class="mp-queue-item-idx">#${idx + 1}</span>
                                            <span class="mp-queue-item-cat">${escapeHtml(it.categoryLabel)}</span>
                                            <span class="mp-queue-item-name">${escapeHtml(it.itemName)}</span>
                                        </div>
                                        <div class="mp-queue-item-spec">${escapeHtml(it.specsSummary)}</div>
                                    </div>
                                    <div class="mp-queue-item-right">
                                        <span class="mp-queue-item-price">${mpFormatRupiah(it.subtotal)}</span>
                                        <button type="button" class="btn-remove-mp-item" data-remove-mp-id="${it.queueId}" title="Hapus item">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </div>
                            `).join('');
                        }
                    } else {
                        if (queueListWrap) queueListWrap.style.display = 'none';
                        if (queueListEl) queueListEl.innerHTML = '';
                    }

                    const taxDetailsRow = document.getElementById('mp_taxDetailsRow');
                    if (taxDetailsRow) taxDetailsRow.style.display = summary.isTax ? 'block' : 'none';
                    setTxt('mp_taxBaseAmount', mpFormatRupiah(summary.dpp));
                    setTxt('mp_taxAmountVal', '+ ' + mpFormatRupiah(summary.taxAmount));

                    setTxt('mp_summarySubtotalLabel', mpQueue.length > 0 ? `Subtotal Gabungan (${summary.count} Item):` : 'Subtotal Item Aktif:');
                    setTxt('mp_summarySubtotalVal', mpFormatRupiah(summary.subTotal));

                    const discRow = document.getElementById('mp_summaryDiscountRow');
                    if (discRow) {
                        discRow.style.display = summary.discountAmount > 0 ? 'flex' : 'none';
                        setTxt('mp_summaryDiscountLabel', summary.discountLabel || '-');
                        setTxt('mp_summaryDiscountVal', '- ' + mpFormatRupiah(summary.discountAmount));
                    }

                    const taxRow = document.getElementById('mp_summaryTaxRow');
                    if (taxRow) {
                        taxRow.style.display = summary.isTax ? 'flex' : 'none';
                        setTxt('mp_summaryTaxVal', '+ ' + mpFormatRupiah(summary.taxAmount));
                    }

                    setTxt('mp_summaryHppVal', mpFormatRupiah(summary.totalHpp));
                    setTxt('mp_summaryProfitVal', mpFormatRupiah(summary.profit));
                    setTxt('mp_grandTotalVal', mpFormatRupiah(summary.grandTotal));
                    setTxt('mp_grandTotalNote', mpQueue.length > 0
                        ? `Total gabungan dari ${mpQueue.length} item lintas kategori dalam daftar penawaran`
                        : 'Estimasi langsung item aktif (klik "Tambah ke Daftar Penawaran" untuk menggabungkan multi-item)'
                    );

                    const suffix = mpQueue.length > 0 ? ` (${mpQueue.length} Item)` : '';
                    setTxt('mp_btnQuotationLabel', `Preview & Cetak Surat Penawaran${suffix}`);
                    setTxt('mp_btnTechnicalLabel', `Detail Rincian Estimasi${suffix}`);
                    setTxt('mp_btnCopyWaLabel', `Salin Penawaran WhatsApp${suffix}`);
                    setTxt('mp_btnSendCetakiaLabel', `Kirim Penawaran ke Cetakia${suffix}`);
                }

                // -------------------------------------------------------------
                // D. AKSI KERANJANG (TAMBAH, HAPUS, KOSONGKAN)
                // -------------------------------------------------------------
                document.getElementById('mp_btnAddToQueue')?.addEventListener('click', function() {
                    const activeItem = normalizeActiveTabResult(window.mpEstimatorState.activeTab);
                    if (!activeItem) {
                        showMpToast('Item Belum Siap', 'Lengkapi spesifikasi produk pada tab aktif terlebih dahulu.', 'warning');
                        return;
                    }
                    const queuedItem = Object.assign({}, activeItem, { queueId: mpQueueSeq++ });
                    mpQueue.push(queuedItem);
                    refreshSummaryUI();
                    showMpToast(
                        'Ditambahkan ke Daftar Penawaran',
                        `#${mpQueue.length} [${queuedItem.categoryLabel}] ${queuedItem.itemName} (${mpFormatRupiah(queuedItem.subtotal)})`,
                        'success'
                    );
                });

                document.getElementById('mp_queueList')?.addEventListener('click', function(e) {
                    const btn = e.target.closest('[data-remove-mp-id]');
                    if (!btn) return;
                    const id = parseInt(btn.getAttribute('data-remove-mp-id'), 10);
                    mpQueue = mpQueue.filter(it => it.queueId !== id);
                    refreshSummaryUI();
                });

                document.getElementById('mp_btnClearQueue')?.addEventListener('click', function() {
                    mpQueue = [];
                    refreshSummaryUI();
                    showMpToast('Daftar Dikosongkan', 'Seluruh item dalam daftar penawaran telah dihapus.', 'info');
                });

                // -------------------------------------------------------------
                // E. KONTROL DISKON & PPN 11% GLOBAL
                // -------------------------------------------------------------
                const mpDiscRadios = document.querySelectorAll('input[name="mp_discount_type"]');
                const mpDiscRow = document.getElementById('mp_discountValueRow');
                const mpDiscInput = document.getElementById('mp_discount_value');
                const mpDiscSuffix = document.getElementById('mp_discountSuffix');
                const mpDiscLabel = document.getElementById('mp_discountValueLabel');

                mpDiscRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        const type = this.value;
                        if (type === 'none') {
                            if (mpDiscRow) mpDiscRow.hidden = true;
                            if (mpDiscInput) { mpDiscInput.disabled = true; mpDiscInput.value = ''; }
                        } else if (type === 'percentage') {
                            if (mpDiscRow) mpDiscRow.hidden = false;
                            if (mpDiscInput) { mpDiscInput.disabled = false; mpDiscInput.value = ''; mpDiscInput.placeholder = 'Contoh: 10'; }
                            if (mpDiscSuffix) mpDiscSuffix.textContent = '%';
                            if (mpDiscLabel) mpDiscLabel.textContent = 'Persentase Diskon';
                        } else if (type === 'nominal') {
                            if (mpDiscRow) mpDiscRow.hidden = false;
                            if (mpDiscInput) { mpDiscInput.disabled = false; mpDiscInput.value = ''; mpDiscInput.placeholder = 'Contoh: 50.000'; }
                            if (mpDiscSuffix) mpDiscSuffix.textContent = 'Rp';
                            if (mpDiscLabel) mpDiscLabel.textContent = 'Nominal Diskon';
                        }
                        refreshSummaryUI();
                    });
                });

                mpDiscInput?.addEventListener('input', function() {
                    const type = document.querySelector('input[name="mp_discount_type"]:checked')?.value;
                    if (type === 'percentage') {
                        let v = this.value.replace(/[^0-9.]/g, '');
                        const parts = v.split('.');
                        if (parts.length > 2) v = parts[0] + '.' + parts.slice(1).join('');
                        this.value = v;
                    } else if (type === 'nominal') {
                        const raw = this.value.replace(/\D/g, '');
                        this.value = raw ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(raw)) : '';
                    }
                    refreshSummaryUI();
                });

                document.getElementById('mp_tax_enabled_check')?.addEventListener('change', refreshSummaryUI);

                // -------------------------------------------------------------
                // F. MODAL SURAT PENAWARAN & MODAL DETAIL HPP
                // -------------------------------------------------------------
                function formatDmy(ymd) {
                    if (!ymd) return '-';
                    const p = ymd.split('-');
                    return p.length === 3 ? `${p[2]}/${p[1]}/${p[0]}` : ymd;
                }

                document.getElementById('mp_btnOpenQuotationModal')?.addEventListener('click', function() {
                    const summary = computeGlobalSummary();
                    if (summary.count === 0) return;
                    const ctx = window.getMultiProductCustomerContext();

                    setTxt('mpModalQuoteDate', formatDmy(ctx.quotation_date));
                    setTxt('mpModalQuoteExpired', formatDmy(ctx.quotation_expired));
                    setTxt('mpModalExpiredNotice', formatDmy(ctx.quotation_expired));
                    setTxt('mpModalQuoteTerms', ctx.terms_label);
                    setTxt('mpModalCustName', ctx.customer_name || 'Pelanggan Umum');
                    setTxt('mpModalCustPhone', ctx.customer_phone || '-');
                    setTxt('mpModalLocation', ctx.location_name);
                    setTxt('mpModalSalesName', ctx.sales_name);
                    setTxt('mpModalPriceType', ctx.price_type === 'division' ? 'Harga Divisi' : 'Harga Umum');
                    setTxt('mpModalItemCount', `${summary.count} Item`);

                    const notesWrap = document.getElementById('mpModalNotesWrap');
                    if (notesWrap) {
                        notesWrap.style.display = ctx.customer_notes ? 'block' : 'none';
                        setTxt('mpModalCustNotes', ctx.customer_notes);
                    }

                    const tbody = document.getElementById('mpModalQuoteTableBody');
                    if (tbody) {
                        tbody.innerHTML = summary.items.map((it, idx) => `
                            <tr>
                                <td style="font-weight: 700; color: var(--primary);">${idx + 1}</td>
                                <td>
                                    <div style="font-weight: 700;">${escapeHtml(it.itemName)} <span style="font-size:11px; color:var(--primary);">[${escapeHtml(it.categoryLabel)}]</span></div>
                                    <div style="font-size: 11px; color: var(--t-muted); margin-top: 2px;">${escapeHtml(it.specsSummary)}</div>
                                </td>
                                <td style="text-align: center; white-space: nowrap;">${Number(it.qty).toLocaleString('id-ID')} ${escapeHtml(it.unitName)}</td>
                                <td style="text-align: right; white-space: nowrap;">${mpFormatRupiah(it.unitPrice)}</td>
                                <td style="text-align: right; white-space: nowrap; font-weight: 700;">${mpFormatRupiah(it.subtotal)}</td>
                            </tr>
                        `).join('');
                    }

                    const subRow = document.getElementById('mpModalSubtotalRow');
                    if (subRow) subRow.style.display = (summary.discountAmount > 0 || summary.isTax) ? 'table-row' : 'none';
                    setTxt('mpModalSubtotalVal', mpFormatRupiah(summary.subTotal));

                    const discRow = document.getElementById('mpModalDiscountRow');
                    if (discRow) discRow.style.display = summary.discountAmount > 0 ? 'table-row' : 'none';
                    setTxt('mpModalDiscountLabel', summary.discountLabel || '-');
                    setTxt('mpModalDiscountVal', '- ' + mpFormatRupiah(summary.discountAmount));

                    const taxRow = document.getElementById('mpModalTaxRow');
                    if (taxRow) taxRow.style.display = summary.isTax ? 'table-row' : 'none';
                    setTxt('mpModalTaxVal', '+ ' + mpFormatRupiah(summary.taxAmount));

                    setTxt('mpModalGrandTotal', mpFormatRupiah(summary.grandTotal));

                    const modal = document.getElementById('modalMpQuotation');
                    if (modal) { modal.classList.add('is-open'); modal.setAttribute('aria-hidden', 'false'); }
                });

                document.getElementById('btnCloseMpQuotation')?.addEventListener('click', () => {
                    document.getElementById('modalMpQuotation')?.classList.remove('is-open');
                });
                document.getElementById('btnCancelMpQuotation')?.addEventListener('click', () => {
                    document.getElementById('modalMpQuotation')?.classList.remove('is-open');
                });
                document.getElementById('btnPrintMpQuotation')?.addEventListener('click', () => window.print());

                document.getElementById('mp_btnOpenTechnicalModal')?.addEventListener('click', function() {
                    const summary = computeGlobalSummary();
                    if (summary.count === 0) return;

                    const tbody = document.getElementById('mpTechTableBody');
                    if (tbody) {
                        tbody.innerHTML = summary.items.map((it, idx) => {
                            const itemProfit = (Number(it.subtotal) || 0) - (Number(it.totalHpp) || 0);
                            return `
                                <tr>
                                    <td style="font-weight: 700;">${idx + 1}</td>
                                    <td>
                                        <span class="mp-queue-item-cat">${escapeHtml(it.categoryLabel)}</span>
                                        <strong style="margin-left: 4px;">${escapeHtml(it.itemName)}</strong>
                                        <div style="font-size: 11px; color: var(--t-muted); margin-top: 2px;">${escapeHtml(it.specsSummary)}</div>
                                    </td>
                                    <td style="text-align: center;">${Number(it.qty).toLocaleString('id-ID')} ${escapeHtml(it.unitName)}</td>
                                    <td style="text-align: right;">${mpFormatRupiah(it.totalHpp)}</td>
                                    <td style="text-align: right; font-weight: 700; color: var(--primary);">${mpFormatRupiah(it.subtotal)}</td>
                                    <td style="text-align: right; font-weight: 700; color: #10b981;">${mpFormatRupiah(itemProfit)}</td>
                                </tr>
                            `;
                        }).join('');
                    }

                    setTxt('mpTechKpiHpp', mpFormatRupiah(summary.totalHpp));
                    setTxt('mpTechKpiGrand', mpFormatRupiah(summary.grandTotal));
                    setTxt('mpTechKpiProfit', mpFormatRupiah(summary.profit));
                    setTxt('mpTechKpiMargin', summary.margin.toFixed(1).replace('.', ',') + '%');
                    setTxt('mpTechKpiMarkup', summary.markup.toFixed(1).replace('.', ',') + '%');

                    const modal = document.getElementById('modalMpTechnical');
                    if (modal) { modal.classList.add('is-open'); modal.setAttribute('aria-hidden', 'false'); }
                });

                document.getElementById('btnCloseMpTechnical')?.addEventListener('click', () => {
                    document.getElementById('modalMpTechnical')?.classList.remove('is-open');
                });
                document.getElementById('btnCancelMpTechnical')?.addEventListener('click', () => {
                    document.getElementById('modalMpTechnical')?.classList.remove('is-open');
                });

                // -------------------------------------------------------------
                // G. SALIN FORMAT WHATSAPP
                // -------------------------------------------------------------
                function copyMultiProductWhatsApp() {
                    const summary = computeGlobalSummary();
                    if (summary.count === 0) return;
                    const ctx = window.getMultiProductCustomerContext();

                    const itemBlocks = summary.items.map((it, idx) => [
                        `*${idx + 1}. [${it.categoryLabel}] ${it.itemName}*`,
                        `   Spesifikasi: ${it.specsSummary}`,
                        `   Subtotal: *${mpFormatRupiah(it.subtotal)}*`
                    ].join('\n')).join('\n\n');

                    const lines = [
                        `*SURAT PENAWARAN HARGA (SPH) - CIPTA GRAFIKA*`,
                        `Kepada Yth: *${ctx.customer_name || 'Pelanggan'}*`,
                        `Tanggal: ${formatDmy(ctx.quotation_date)} (Berlaku s/d ${formatDmy(ctx.quotation_expired)})`,
                        `---------------------------------------------`,
                        `*Rincian Pesanan (${summary.count} Item):*`,
                        itemBlocks,
                        `---------------------------------------------`,
                        (summary.discountAmount > 0 || summary.isTax) ? `*Subtotal:* ${mpFormatRupiah(summary.subTotal)}` : '',
                        summary.discountAmount > 0 ? `*Diskon (${summary.discountLabel}):* -${mpFormatRupiah(summary.discountAmount)}` : '',
                        summary.isTax ? `*PPN 11%:* +${mpFormatRupiah(summary.taxAmount)}` : '',
                        `*Grand Total Penawaran:* *${mpFormatRupiah(summary.grandTotal)}*${summary.isTax ? ' _(Termasuk PPN 11%)_' : ''}`,
                        ctx.customer_notes ? `*Catatan:* ${ctx.customer_notes}` : '',
                        `---------------------------------------------`,
                        `Terima kasih telah mempercayakan kebutuhan cetak Anda kepada Cipta Grafika!`
                    ].filter(Boolean).join('\n');

                    const done = () => showMpToast('Tersalin ke Clipboard!', 'Format penawaran WhatsApp siap ditempel dan dikirim.', 'success');
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(lines).then(done);
                    } else {
                        const ta = document.createElement('textarea');
                        ta.value = lines;
                        ta.style.position = 'fixed';
                        ta.style.left = '-9999px';
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                        done();
                    }
                }

                document.getElementById('mp_btnCopyWa')?.addEventListener('click', copyMultiProductWhatsApp);
                document.getElementById('btnModalMpCopyWa')?.addEventListener('click', copyMultiProductWhatsApp);

                // -------------------------------------------------------------
                // H. KIRIM PENAWARAN MULTI-PRODUK KE CETAKIA
                // -------------------------------------------------------------
                document.getElementById('mp_btnSendToCetakia')?.addEventListener('click', function() {
                    const summary = computeGlobalSummary();
                    if (summary.count === 0) {
                        showMpToast('Belum Ada Item', 'Silakan hitung minimal 1 produk sebelum mengirim penawaran.', 'warning');
                        return;
                    }

                    const ctx = window.getMultiProductCustomerContext();
                    if (!ctx.customer_id) {
                        showMpToast('Pilih Pelanggan', 'Silakan pilih Nama Pelanggan (Cetakia) di Bagian 1 terlebih dahulu.', 'warning');
                        $('#customer_id').select2('open');
                        return;
                    }
                    if (!ctx.user_id) {
                        showMpToast('Pilih Sales PIC', 'Silakan pilih Sales / PIC Penanggung Jawab di Bagian 1.', 'warning');
                        $('#cetakia_user_id').select2('open');
                        return;
                    }
                    if (!ctx.bill_to || !ctx.ship_to) {
                        showMpToast('Alamat Belum Lengkap', 'Lengkapi Alamat Penagihan (Bill To) dan Pengiriman (Ship To) di Bagian 1.', 'warning');
                        return;
                    }

                    const cetakiaItems = summary.items.map(it => {
                        const itemProfit = (Number(it.subtotal) || 0) - (Number(it.totalHpp) || 0);
                        return {
                            type: 'product',
                            item: it.cetakiaItemName || it.itemName,
                            category: it.categoryLabel,
                            material_name: it.materialName,
                            description: it.itemDesc,
                            qty: it.qty,
                            price: it.unitPrice,
                            unit_id: it.unitId,
                            unit_name: it.unitName,
                            unit_code: it.unitCode,
                            amount: it.subtotal,
                            hpp_per_unit: it.qty > 0 ? Math.round((it.totalHpp / it.qty) * 100) / 100 : 0,
                            total_hpp: it.totalHpp,
                            profit: itemProfit,
                            margin_percent: it.subtotal > 0 ? Math.round(((itemProfit / it.subtotal) * 100) * 100) / 100 : 0,
                            markup_percent: it.totalHpp > 0 ? Math.round(((itemProfit / it.totalHpp) * 100) * 100) / 100 : 0,
                            technical_details: it.technicalDetails || {}
                        };
                    });

                    pendingCetakiaPayload = {
                        customer_id: ctx.customer_id,
                        customer_name: ctx.customer_name,
                        customer_phone: ctx.customer_phone,
                        sales_name: ctx.sales_name,
                        estimation_type: 'multi_product',
                        location_id: ctx.location_id,
                        price_type: ctx.price_type,
                        total_hpp: summary.totalHpp,
                        total_profit: summary.profit,
                        margin_percent: Math.round((summary.margin || 0) * 100) / 100,
                        markup_percent: Math.round((summary.markup || 0) * 100) / 100,
                        user_id: ctx.user_id,
                        quotation_date: ctx.quotation_date,
                        quotation_expired: ctx.quotation_expired,
                        bill_to: ctx.bill_to,
                        ship_to: ctx.ship_to,
                        notes: ctx.customer_notes,
                        terms: ctx.terms,
                        sub_total: summary.subTotal,
                        discount_enabled: summary.discountAmount > 0,
                        discount_type: summary.discountType,
                        discount: summary.discountValue,
                        discount_amount: summary.discountAmount,
                        tax_enabled: summary.isTax,
                        tax: summary.isTax ? 11 : 0,
                        tax_amount: summary.taxAmount,
                        pph_enabled: false,
                        pph: 0,
                        pph_amount: 0,
                        grand_total: summary.grandTotal,
                        items: cetakiaItems,
                        _display: {
                            customerName: ctx.customer_name,
                            salesName: ctx.sales_name,
                            grandTotal: summary.grandTotal
                        }
                    };

                    setTxt('confirmCustomerName', ctx.customer_name);
                    setTxt('confirmSalesName', ctx.sales_name);
                    setTxt('confirmTermsText', ctx.terms_label);
                    setTxt('confirmSubtotalVal', mpFormatRupiah(summary.subTotal));

                    const cDiscRow = document.getElementById('confirmDiscountRow');
                    if (cDiscRow) cDiscRow.style.display = summary.discountAmount > 0 ? 'flex' : 'none';
                    setTxt('confirmDiscountLabel', summary.discountLabel || '-');
                    setTxt('confirmDiscountVal', '- ' + mpFormatRupiah(summary.discountAmount));
                    setTxt('confirmTaxText', summary.isTax ? ('+ ' + mpFormatRupiah(summary.taxAmount)) : 'Non-PPN (0%)');
                    setTxt('confirmGrandTotal', mpFormatRupiah(summary.grandTotal));

                    const confirmItemDesc = document.getElementById('confirmItemDesc');
                    if (confirmItemDesc) {
                        confirmItemDesc.innerHTML = `
                            <div><strong>${summary.count} Item Produk</strong></div>
                            <div class="confirm-items-scroll">
                                ${summary.items.map((it, i) => `
                                    <div class="confirm-item-chip">
                                        <span>${i + 1}. [${escapeHtml(it.categoryLabel)}] ${escapeHtml(it.itemName)}</span>
                                        <strong style="color: var(--primary); white-space: nowrap;">${mpFormatRupiah(it.subtotal)}</strong>
                                    </div>
                                `).join('')}
                            </div>
                        `;
                    }

                    document.getElementById('modalCetakiaConfirm')?.classList.add('is-open');
                });

                document.getElementById('btnCloseConfirmModal')?.addEventListener('click', () => {
                    document.getElementById('modalCetakiaConfirm')?.classList.remove('is-open');
                });
                document.getElementById('btnCancelConfirmModal')?.addEventListener('click', () => {
                    document.getElementById('modalCetakiaConfirm')?.classList.remove('is-open');
                });

                document.getElementById('btnExecuteSendToCetakia')?.addEventListener('click', function() {
                    if (!pendingCetakiaPayload) return;
                    const btn = $(this);
                    const origHtml = btn.html();
                    btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Mengirim...');

                    const disp = pendingCetakiaPayload._display || {};
                    const payloadData = Object.assign({}, pendingCetakiaPayload);
                    delete payloadData._display;

                    $.ajax({
                        url: '{{ route("admin_cetakia_quotation_store") }}',
                        method: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify(payloadData),
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        success: function(res) {
                            btn.prop('disabled', false).html(origHtml);
                            document.getElementById('modalCetakiaConfirm')?.classList.remove('is-open');

                            if (res.success && res.data) {
                                const qCode = res.data.quotation?.quotation_code || res.data.quotation_code || res.data.code || '-';
                                const localCode = res.data.local_estimation_code || '';
                                setTxt('cetakiaSuccessCode', qCode);
                                setTxt('cetakiaSuccessCustomer', disp.customerName || '-');
                                setTxt('cetakiaSuccessSales', disp.salesName || '-');
                                setTxt('cetakiaSuccessGrandTotal', mpFormatRupiah(disp.grandTotal || 0));

                                const wrapLocal = document.getElementById('wrapLocalEstimationCode');
                                if (localCode && wrapLocal) {
                                    setTxt('cetakiaSuccessLocalCode', localCode);
                                    wrapLocal.style.display = 'flex';
                                } else if (wrapLocal) {
                                    wrapLocal.style.display = 'none';
                                }

                                document.getElementById('modalCetakiaSuccess')?.classList.add('is-open');
                                showMpToast('Quotation Berhasil!', `Penawaran ${qCode} berhasil tercatat di Cetakia.`, 'success');
                            } else {
                                showMpToast('Pemberitahuan Cetakia', res.message || 'Gagal mengirim penawaran.', 'error');
                            }
                        },
                        error: function(xhr) {
                            btn.prop('disabled', false).html(origHtml);
                            document.getElementById('modalCetakiaConfirm')?.classList.remove('is-open');
                            const msg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menghubungi server Cetakia.';
                            showMpToast('Gagal Terkirim', msg, 'error');
                        }
                    });
                });

                document.getElementById('btnCloseCetakiaModal')?.addEventListener('click', () => {
                    document.getElementById('modalCetakiaSuccess')?.classList.remove('is-open');
                });
                document.getElementById('btnCopyCetakiaCode')?.addEventListener('click', function() {
                    const code = (document.getElementById('cetakiaSuccessCode')?.textContent || '').trim();
                    if (code && code !== '-') {
                        navigator.clipboard?.writeText(code);
                        showMpToast('Kode Disalin!', `Nomor transaksi ${code} berhasil disalin.`, 'success');
                    }
                });

                // -------------------------------------------------------------
                // I. EVENT LISTENERS LINTAS TAB (REAL-TIME SYNC)
                // -------------------------------------------------------------
                [
                    'mp:a3plus-calculated',
                    'mp:large-format-calculated',
                    'mp:large-format-error',
                    'mp:offset-calculated',
                    'mp:calendar-calculated',
                    'mp:merchandise-calculated',
                    'mp:context-changed'
                ].forEach(evtName => {
                    document.addEventListener(evtName, refreshSummaryUI);
                });

                document.querySelectorAll('.mp-tab-btn').forEach(btn => {
                    btn.addEventListener('click', () => setTimeout(refreshSummaryUI, 0));
                });

                refreshSummaryUI();
            })();

            // =================================================================
            // GLOBAL MODAL HANDLER: TUTUP DENGAN TOMBOL ESC & KLIK LUAR MODAL
            // (Berlaku otomatis untuk seluruh modal saat ini & modal mendatang)
            // =================================================================
            function closeActiveModalOverlay(modalEl) {
                if (!modalEl) return;

                // Prioritaskan klik tombol tutup bawaan modal agar state/cleanup internal ikut dijalankan
                const closeTrigger = modalEl.querySelector(
                    '[data-close-a3-layout-preview], [data-close-lf-layout-preview], .modal-close-btn, .btn-modal-close-confirm'
                );

                if (closeTrigger) {
                    closeTrigger.click();
                } else {
                    modalEl.classList.remove('is-open');
                    modalEl.setAttribute('aria-hidden', 'true');
                }
            }

            // 1. Tutup modal saat mengklik area gelap (overlay) di luar konten modal
            document.addEventListener('click', function(e) {
                if (e.target && e.target.classList && e.target.classList.contains('modal-overlay') && e.target.classList.contains('is-open')) {
                    closeActiveModalOverlay(e.target);
                }
            });

            // 2. Tutup modal paling atas yang sedang terbuka saat tombol Escape (Esc) ditekan
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' || e.key === 'Esc') {
                    const openModals = Array.from(document.querySelectorAll('.modal-overlay.is-open'));
                    if (openModals.length > 0) {
                        const topModal = openModals[openModals.length - 1];
                        closeActiveModalOverlay(topModal);
                    }
                }
            });
        });

        $(document).on('wheel', 'input[type="number"]', function() {
            this.blur();
        });
    </script>
@endsection