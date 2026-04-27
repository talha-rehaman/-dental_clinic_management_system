@extends('layouts.app')

@section('content')

    {{-- ===== CUSTOM CSS ===== --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=DM+Sans:wght@400;500&display=swap');

        :root {
            --dt-teal: #0aab8a;
            --dt-teal-dark: #087a62;
            --dt-teal-light: #e1f5ee;
            --dt-teal-mid: #1d9e75;
            --dt-navy: #1a2340;
            --dt-slate: #f5f7fa;
            --dt-card: #ffffff;
            --dt-border: #e8ecf0;
            --dt-text: #1a2340;
            --dt-muted: #6c7a92;
            --dt-high: #e24b4a;
            --dt-high-bg: #fff0f0;
            --dt-med: #ef9f27;
            --dt-med-bg: #fffbf0;
            --dt-low: #1d9e75;
            --dt-low-bg: #e1f5ee;
            --shadow-card: 0 2px 12px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 8px 28px rgba(0, 0, 0, 0.10);
        }

        .dpm-wrap * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-sizing: border-box;
        }

        /* ---- PAGE HEADER ---- */
        .dpm-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .dpm-page-header h4 {
            font-size: 22px;
            font-weight: 700;
            color: var(--dt-text);
            margin: 0;
            letter-spacing: -0.3px;
        }

        .dpm-date-pill {
            font-size: 12px;
            color: var(--dt-muted);
            background: var(--dt-slate);
            padding: 5px 14px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* ---- PROGRESS BAR ---- */
        .dpm-progress-section {
            background: var(--dt-card);
            border: 1px solid var(--dt-border);
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-card);
        }

        .dpm-progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .dpm-progress-header span {
            font-size: 13px;
            color: var(--dt-muted);
            font-weight: 500;
        }

        .dpm-progress-header strong {
            font-size: 26px;
            font-weight: 700;
            color: var(--dt-teal);
        }

        .dpm-progress-track {
            width: 100%;
            height: 8px;
            background: #eef1f5;
            border-radius: 99px;
            overflow: hidden;
        }

        .dpm-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--dt-teal-mid), var(--dt-teal));
            border-radius: 99px;
            transition: width 0.6s ease;
        }

        /* ---- MAIN LAYOUT ---- */
        .dpm-main-grid {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 22px;
            align-items: start;
        }

        @media (max-width: 991px) {
            .dpm-main-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ---- SECTION HEADER ---- */
        .dpm-section-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--dt-text);
            border-left: 3px solid var(--dt-teal);
            padding-left: 10px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dpm-section-label .badge-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 22px;
            padding: 0 5px;
            background: var(--dt-teal);
            color: #fff;
            border-radius: 11px;
            font-size: 11px;
            font-weight: 700;
        }

        /* ======================================================
               REFERENCE-STYLE TASK CARD  (matches the screenshot)
               ====================================================== */
        .dpm-task-card {
            background: #fff;
            border: 1.5px solid var(--dt-border);
            border-radius: 14px;
            padding: 0;
            margin-bottom: 14px;
            box-shadow: var(--shadow-card);
            transition: box-shadow 0.2s, transform 0.15s, border-color 0.2s;
            overflow: hidden;
            cursor: pointer;
        }

        .dpm-task-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
            border-color: var(--dt-teal);
        }

        .dpm-task-card.is-completed {
            background: #f6fdf9;
            border-color: #b6e8d5;
            opacity: 0.95;
            cursor: pointer;
        }

        .dpm-task-card.is-completed:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
            border-color: var(--dt-teal);
        }

        .dpm-task-card.is-overdue {
            border-color: #f0c0c0;
        }

        /* card inner padding area */
        .dpm-card-body {
            padding: 16px 18px 14px 18px;
        }

        /* top row: circle checkbox + title */
        .dpm-task-top {
            display: flex;
            align-items: flex-start;
            gap: 13px;
        }

        .dpm-task-checkbox {
            width: 24px;
            height: 24px;
            border: 2px solid #c8d0dc;
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            transition: all 0.2s;
        }

        .dpm-task-checkbox.done {
            background: var(--dt-teal);
            border-color: var(--dt-teal);
        }

        .dpm-task-checkbox.done::after {
            content: '';
            width: 11px;
            height: 6px;
            border-left: 2.5px solid #fff;
            border-bottom: 2.5px solid #fff;
            transform: rotate(-45deg) translateY(-1px);
            display: block;
        }

        .dpm-task-info {
            flex: 1;
            min-width: 0;
        }

        .dpm-task-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--dt-text);
            margin: 0 0 3px;
        }

        .dpm-task-title.striked {
            text-decoration: line-through;
            color: var(--dt-muted);
        }

        .dpm-task-desc {
            font-size: 12.5px;
            color: var(--dt-muted);
            margin: 0 0 10px;
            line-height: 1.45;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ---- PRIORITY + META PILLS ---- */
        .dpm-meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
        }

        .dpm-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.2px;
        }

        .dpm-pill-high {
            background: #ffe4e4;
            color: #c0392b;
            border: 1px solid #f5c6c6;
        }

        .dpm-pill-medium {
            background: #fff8e1;
            color: #b87800;
            border: 1px solid #ffe0a0;
        }

        .dpm-pill-low {
            background: var(--dt-low-bg);
            color: var(--dt-low);
            border: 1px solid #b6e8d5;
        }

        .dpm-pill-loc {
            background: #f0f3ff;
            color: #4a5ebd;
            border: 1px solid #d8deff;
        }

        .dpm-pill-time {
            background: #f5f7fa;
            color: var(--dt-muted);
            border: 1px solid var(--dt-border);
        }

        .dpm-pill-done {
            background: #e1f5ee;
            color: var(--dt-teal);
            border: 1px solid #b6e8d5;
        }

        .dpm-pill-overdue {
            background: var(--dt-high-bg);
            color: var(--dt-high);
            border: 1px solid #f0c0c0;
        }

        .dpm-pill i {
            font-size: 10px;
        }

        /* ---- EVIDENCE FOOTER (dashed line separator) ---- */
        .dpm-evidence-row {
            background: #fff;
            padding: 10px 14px;
            border-top: 1px solid rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            color: var(--dt-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .dpm-proc-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            background: #f0fdfa;
            color: #0d9488;
            border: 1px solid #ccfbf1;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .dpm-proc-link:hover {
            background: #ccfbf1;
            color: #0f766e;
            transform: translateY(-1px);
        }

        .dpm-evidence-row i {
            font-size: 13px;
            color: #8ea3c0;
        }

        /* completed meta */
        .dpm-completed-stamp {
            font-size: 11px;
            font-weight: 700;
            color: var(--dt-teal);
            background: var(--dt-teal-light);
            padding: 3px 10px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
        }

        /* ---- EMPTY STATE ---- */
        .dpm-empty {
            text-align: center;
            padding: 50px 24px;
            color: var(--dt-muted);
            background: #fff;
            border: 1px solid var(--dt-border);
            border-radius: 14px;
        }

        .dpm-empty i {
            font-size: 40px;
            margin-bottom: 12px;
            display: block;
        }

        .dpm-empty p {
            font-size: 14px;
            margin: 0;
        }

        /* ---- RIGHT SIDEBAR STATS ---- */
        .dpm-stat-card {
            background: var(--dt-card);
            border: 1px solid var(--dt-border);
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 14px;
            box-shadow: var(--shadow-card);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .dpm-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .dpm-stat-icon.teal {
            background: var(--dt-teal-light);
            color: var(--dt-teal);
        }

        .dpm-stat-icon.amber {
            background: var(--dt-med-bg);
            color: #b87800;
        }

        .dpm-stat-icon.blue {
            background: #e6f1fb;
            color: #185fa5;
        }

        .dpm-stat-icon.red {
            background: var(--dt-high-bg);
            color: var(--dt-high);
        }

        .dpm-stat-val {
            font-size: 22px;
            font-weight: 700;
            color: var(--dt-text);
            line-height: 1;
            margin-bottom: 3px;
        }

        .dpm-stat-lbl {
            font-size: 12px;
            color: var(--dt-muted);
            font-weight: 500;
        }

        /* ---- DIVIDER ---- */
        .dpm-divider {
            height: 1px;
            background: var(--dt-border);
            margin: 22px 0;
        }

        /* ---- ALERT ---- */
        .dpm-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 16px;
        }

        .dpm-alert.success {
            background: #f0faf6;
            border: 1px solid #b6e8d5;
            color: #0d6e4e;
        }

        .dpm-alert.error {
            background: var(--dt-high-bg);
            border: 1px solid #f0c0c0;
            color: var(--dt-high);
        }

        /* ======================================================
               COMPLETE TASK MODAL  (matches reference screenshot)
               ====================================================== */
        .ct-modal .modal-content {
            border-radius: 16px !important;
            border: none !important;
            overflow: hidden;
            max-height: 92vh;
            display: flex;
            flex-direction: column;
        }

        .ct-modal .modal-dialog {
            max-width: 440px;
        }

        /* dark teal header */
        .ct-header {
            background: linear-gradient(135deg, #087a62, #0aab8a);
            padding: 18px 22px 14px;
            position: relative;
            flex-shrink: 0;
        }

        .ct-header-tag {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .ct-header-title {
            font-size: 17px;
            font-weight: 700;
            color: #fff;
            margin: 0 28px 6px 0;
            line-height: 1.3;
        }

        .ct-header-meta {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .ct-header-meta span {
            font-size: 11.5px;
            color: rgba(255, 255, 255, 0.82);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .ct-close-btn {
            position: absolute;
            top: 14px;
            right: 16px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: #fff;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.15s;
        }

        .ct-close-btn:hover {
            background: rgba(255, 255, 255, 0.35);
        }

        /* checklist progress bar under header */
        .ct-progress-bar-wrap {
            background: rgba(255, 255, 255, 0.18);
            height: 5px;
            border-radius: 0;
        }

        .ct-progress-bar {
            height: 5px;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 0;
            transition: width 0.35s ease;
        }

        .ct-progress-label {
            font-size: 10.5px;
            color: rgba(255, 255, 255, 0.75);
            text-align: right;
            padding: 3px 22px 0;
        }

        /* scrollable body */
        .ct-body {
            overflow-y: auto;
            flex: 1;
            padding: 0;
            background: #fafbfc;
        }

        /* section */
        .ct-section {
            padding: 22px 22px 24px;
            border-bottom: 1px solid #f0f0f0;
        }

        .ct-section:last-child {
            border-bottom: none;
        }

        .ct-section-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--dt-text);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
            padding-bottom: 0;
            border-bottom: none;
        }

        .ct-section-head i {
            color: var(--dt-teal);
            font-size: 14px;
        }

        /* task timing row */
        .ct-timing-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .ct-timing-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--dt-muted);
            margin-bottom: 8px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .ct-input {
            width: 100%;
            border: 1.5px solid var(--dt-border);
            border-radius: 9px;
            padding: 11px 14px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dt-text);
            background: #fff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .ct-input:focus {
            border-color: var(--dt-teal);
            box-shadow: 0 0 0 3px rgba(10, 171, 138, 0.12);
        }

        .ct-textarea {
            resize: vertical;
            min-height: 90px;
        }

        /* checklist items */
        .ct-checklist-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 14px;
            border: 1.5px solid var(--dt-border);
            border-radius: 9px;
            margin-bottom: 10px;
            background: #fff;
            transition: border-color 0.15s, background 0.15s;
            cursor: pointer;
            user-select: none;
        }

        .ct-checklist-item:hover {
            border-color: #b6e8d5;
            background: #f9fffe;
        }

        .ct-checklist-item.checked {
            border-color: #b6e8d5;
            background: #f6fdf9;
        }

        .ct-checklist-item input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: var(--dt-teal);
            cursor: pointer;
            flex-shrink: 0;
        }

        .ct-checklist-item label {
            font-size: 13px;
            color: var(--dt-text);
            font-weight: 500;
            cursor: pointer;
            margin: 0;
            flex: 1;
        }

        .ct-checklist-item.checked label {
            color: #6c7a92;
            text-decoration: line-through;
        }

        /* photo upload zone */
        .ct-photo-zone {
            border: 2px dashed #c8d4e8;
            border-radius: 12px;
            background: #f8fafd;
            padding: 32px 24px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            position: relative;
        }

        .ct-photo-zone:hover {
            border-color: var(--dt-teal);
            background: #f0fdf9;
        }

        .ct-photo-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .ct-photo-zone i {
            font-size: 28px;
            color: #b0bdd0;
            display: block;
            margin-bottom: 8px;
        }

        .ct-photo-zone .ct-photo-primary {
            font-size: 13px;
            font-weight: 600;
            color: var(--dt-muted);
        }

        .ct-photo-zone .ct-photo-sub {
            font-size: 11px;
            color: #aab4c0;
            margin-top: 4px;
        }

        /* footer */
        .ct-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--dt-border);
            background: #fafbfc;
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: flex-end;
            flex-shrink: 0;
        }

        .ct-btn-cancel {
            padding: 9px 20px;
            border: 1.5px solid var(--dt-border);
            border-radius: 9px;
            background: #fff;
            color: var(--dt-muted);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background 0.15s;
        }

        .ct-btn-cancel:hover {
            background: #f0f2f5;
        }

        .ct-btn-complete {
            padding: 9px 22px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg, #087a62, #0aab8a);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 14px rgba(10, 171, 138, 0.32);
            transition: opacity 0.15s, transform 0.1s;
        }

        .ct-btn-complete:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        /* ---- MANAGER SECTION ---- */
        .dpm-mgr-card {
            background: var(--dt-card);
            border: 1px solid var(--dt-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            margin-top: 28px;
        }

        .dpm-mgr-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            border-bottom: 1px solid var(--dt-border);
            background: linear-gradient(135deg, #f8faff, #f0f8f4);
        }

        .dpm-mgr-header h5 {
            font-size: 16px;
            font-weight: 700;
            color: var(--dt-text);
            margin: 0;
        }

        .dpm-btn-add {
            height: 38px;
            padding: 0 16px;
            background: var(--dt-teal);
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background 0.18s;
            box-shadow: 0 4px 14px rgba(10, 171, 138, .3);
        }

        .dpm-btn-add:hover {
            background: var(--dt-teal-dark);
        }

        .dpm-mgr-table {
            width: 100%;
            border-collapse: collapse;
        }

        .dpm-mgr-table thead th {
            background: #f5f7fa;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--dt-muted);
            padding: 12px 18px;
            text-align: left;
            border-bottom: 1px solid var(--dt-border);
        }

        .dpm-mgr-table tbody tr {
            transition: background 0.15s;
        }

        .dpm-mgr-table tbody tr:hover {
            background: #f9fbff;
        }

        .dpm-mgr-table tbody tr+tr {
            border-top: 1px solid var(--dt-border);
        }

        .dpm-mgr-table tbody td {
            padding: 13px 18px;
            font-size: 13px;
            color: var(--dt-text);
            vertical-align: middle;
        }

        .dpm-role-pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            background: #f0f3ff;
            color: #4a5ebd;
        }

        .dpm-time-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            background: var(--dt-slate);
            color: var(--dt-muted);
        }

        .dpm-btn-act {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid var(--dt-border);
            background: #fff;
            color: var(--dt-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.15s;
        }

        .dpm-btn-edit:hover {
            background: #ebedfa;
            color: #405189;
            border-color: #ebedfa;
        }

        .dpm-btn-del:hover {
            background: #fde8e4;
            color: #f06548;
            border-color: #fde8e4;
        }

        /* modal form styles */
        .modal-body label {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: var(--dt-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 5px;
            display: block;
        }

        .modal-body .form-control,
        .modal-body .form-select {
            font-family: 'Plus Jakarta Sans', sans-serif;
            border-radius: 9px !important;
            border: 1px solid var(--dt-border) !important;
            font-size: 14px;
            padding: 9px 12px;
            color: var(--dt-text);
        }

        .modal-body .form-control:focus,
        .modal-body .form-select:focus {
            border-color: var(--dt-teal) !important;
            box-shadow: 0 0 0 3px rgba(10, 171, 138, 0.12) !important;
        }

        .modal-footer .btn-light {
            border-radius: 9px !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 13px;
        }

        .modal-footer .btn-primary {
            background: var(--dt-teal) !important;
            border-color: var(--dt-teal) !important;
            border-radius: 9px !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 13px;
        }

        .modal-footer .btn-primary:hover {
            background: var(--dt-teal-dark) !important;
        }

        .modal-content {
            border-radius: 16px !important;
            border: none !important;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, #f8faff, #f0f8f4);
            border-bottom: 1px solid var(--dt-border) !important;
            padding: 18px 22px !important;
        }

        .modal-title {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            color: var(--dt-text) !important;
        }

        .modal-body {
            padding: 22px !important;
        }

        .modal-footer {
            border-top: 1px solid var(--dt-border) !important;
            padding: 14px 22px !important;
            background: #fafbfc;
        }

        /* incident section */
        .dpm-inc-section {
            margin-top: 32px;
        }
    </style>

    <div class="dpm-wrap">

        {{-- ===== PAGE HEADER ===== --}}
        <div class="row">
            <div class="col-12">
                <div class="dpm-page-header">
                    <h4>Daily Tasks</h4>
                    <span class="dpm-date-pill">
                        <i class="ri-calendar-2-line"></i>
                        {{ \Carbon\Carbon::today()->format('l, d M Y') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- ===== PROGRESS BAR ===== --}}
        @php
            $total = $tasks->count();
            $completed = $tasks->where('status', 'completed')->count();
            $pct = $total > 0 ? round(($completed / $total) * 100) : 0;
        @endphp
        <div class="dpm-progress-section">
            <div class="dpm-progress-header">
                <div>
                    <div style="font-size:13px; color:var(--dt-muted); font-weight:500;">Today's Progress</div>
                    <div style="font-size:13px; color:var(--dt-muted); margin-top:2px;">{{ $completed }} / {{ $total }}
                        tasks complete</div>
                </div>
                <strong>{{ $pct }}%</strong>
            </div>
            <div class="dpm-progress-track">
                <div class="dpm-progress-fill" style="width: {{ $pct }}%"></div>
            </div>
        </div>

        {{-- ===== ALERTS ===== --}}
        @if(session('success'))
            <div class="dpm-alert success">
                <i class="ri-checkbox-circle-line" style="font-size:18px;"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="dpm-alert error">
                <i class="ri-error-warning-line" style="font-size:18px;"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- ===== MAIN GRID ===== --}}
        <div class="dpm-main-grid">

            {{-- LEFT: TASK LIST --}}
            <div>
                {{-- PENDING TASKS --}}
                @php $pending = $tasks->whereNotIn('status', ['completed']); @endphp
                <div class="dpm-section-label">
                    Pending Tasks
                    <span class="badge-count">{{ $pending->count() }}</span>
                </div>

                @forelse($pending as $task)
                    @php
                        $priority = $task->template->priority ?? 'medium';
                        $rawSteps = $task->template->checklist_steps ?? [];
                        // Safely decode — handles both already-decoded array and double-encoded strings
                        if (is_string($rawSteps)) {
                            $rawSteps = json_decode($rawSteps, true) ?? [];
                        }
                        if (!is_array($rawSteps)) {
                            $rawSteps = [];
                        }
                        $steps = $rawSteps;
                        $stepCount = count($steps);
                        $evidence = $task->template->evidence_required;
                        $isOverdue = $task->computed_status == 'overdue';
                        $canComplete = in_array(auth()->user()->role, ['manager', 'admin']) || auth()->user()->role === $task->template->role_responsible;
                    @endphp

                    {{-- Clickable card → opens complete modal --}}
                    <div class="dpm-task-card {{ $isOverdue ? 'is-overdue' : 'is-pending' }}" @if($canComplete)
                        onclick='openCompleteModal({{ $task->id }}, @json($task->template->title), @json($task->template->description), @json($task->surgery ? $task->surgery->name : ""), "{{ \Carbon\Carbon::parse($task->template->time_due)->format('H:i') }}", "{{ $priority }}", @json($task->template->evidence_required), @json($task->template->compliance_file_path))'
                    @endif>

                        <div class="dpm-card-body">
                            <div class="dpm-task-top">
                                <div class="dpm-task-checkbox"></div>
                                <div class="dpm-task-info">
                                    <p class="dpm-task-title">{{ $task->template->title }}</p>
                                    @if($task->template->description)
                                        <p class="dpm-task-desc">{{ $task->template->description }}</p>
                                    @endif
                                    <div class="dpm-meta-row">
                                        {{-- Priority badge --}}
                                        @if($priority == 'high' || $isOverdue)
                                            <span class="dpm-pill dpm-pill-high">HIGH</span>
                                        @elseif($priority == 'low')
                                            <span class="dpm-pill dpm-pill-low">LOW</span>
                                        @else
                                            <span class="dpm-pill dpm-pill-medium">MEDIUM</span>
                                        @endif

                                        {{-- Location --}}
                                        @if($task->surgery)
                                            <span class="dpm-pill dpm-pill-loc">
                                                <i class="ri-map-pin-2-line"></i> {{ $task->surgery->name }}
                                            </span>
                                        @endif

                                        {{-- Due time --}}
                                        <span class="dpm-pill dpm-pill-time">
                                            <i class="ri-time-line"></i>
                                            Due: {{ \Carbon\Carbon::parse($task->template->time_due)->format('H:i') }}
                                        </span>

                                        @if($isOverdue)
                                            <span class="dpm-pill dpm-pill-overdue"><i class="ri-alarm-warning-line"></i>
                                                Overdue</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Evidence required footer --}}
                        @if($evidence || $stepCount > 0 || $task->template->compliance_file_path)
                            <div class="dpm-evidence-row">
                                @if($evidence || $stepCount > 0)
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="ri-camera-line"></i>
                                        <span>
                                            Evidence: 
                                            @php
                                                $parts = [];
                                                if ($evidence) $parts[] = $evidence;
                                                if ($stepCount > 0) $parts[] = 'Checklist';
                                            @endphp
                                            {{ implode(', ', $parts) }}
                                        </span>
                                    </div>
                                @endif

                                @if($task->template->compliance_file_path)
                                    <a href="{{ asset('') }}public/{{ $task->template->compliance_file_path }}" target="_blank" 
                                        class="dpm-proc-link" onclick="event.stopPropagation();">
                                        <i class="ri-booklet-line"></i> View Process
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Hidden forms for each pending task --}}
                    @if($canComplete)
                        <form action="{{ route('tasks.complete', $task->id) }}" method="POST" enctype="multipart/form-data"
                            id="complete-form-{{ $task->id }}" style="display:none;">
                            @csrf
                            <input type="hidden" name="start_time" id="hst-{{ $task->id }}">
                            <input type="hidden" name="end_time" id="het-{{ $task->id }}">
                            <input type="hidden" name="materials_used" id="hmu-{{ $task->id }}">
                            <input type="hidden" name="notes" id="hnt-{{ $task->id }}">
                            {{-- checklist checkboxes pushed by JS --}}
                            <span id="hcl-{{ $task->id }}"></span>
                            {{-- photo file input pushed by JS --}}
                            <input type="file" name="photos[]" id="hph-{{ $task->id }}" multiple accept="image/*"
                                style="display:none;">
                        </form>
                    @endif

                @empty
                    <div class="dpm-empty">
                        <i class="ri-checkbox-circle-fill" style="color:var(--dt-teal);"></i>
                        <p>All tasks for today are completed! 🎉</p>
                    </div>
                @endforelse

                {{-- COMPLETED TASKS --}}
                @php $done = $tasks->where('status', 'completed'); @endphp
                @if($done->count() > 0)
                    <div class="dpm-divider"></div>
                    <div class="dpm-section-label" style="border-color:var(--dt-teal); color:var(--dt-muted);">
                        Completed
                        <span class="badge-count">{{ $done->count() }}</span>
                    </div>

                    @foreach($done as $task)
                        <div class="dpm-task-card is-completed" onclick="openViewTaskModal({{ $task->id }})">
                            <div class="dpm-card-body">
                                <div class="dpm-task-top">
                                    <div class="dpm-task-checkbox done"></div>
                                    <div class="dpm-task-info">
                                        <p class="dpm-task-title striked">{{ $task->template->title }}</p>
                                        @if($task->template->description)
                                            <p class="dpm-task-desc">{{ $task->template->description }}</p>
                                        @endif
                                        <div class="dpm-meta-row">
                                            @if($task->surgery)
                                                <span class="dpm-pill dpm-pill-loc">
                                                    <i class="ri-map-pin-2-line"></i> {{ $task->surgery->name }}
                                                </span>
                                            @endif
                                            <span class="dpm-pill dpm-pill-time">
                                                <i class="ri-alarm-line"></i>
                                                {{ \Carbon\Carbon::parse($task->template->time_due)->format('H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                    <span class="dpm-completed-stamp">
                                        <i class="ri-checkbox-circle-fill"></i>
                                        Completed
                                        @if($task->completed_at)
                                            {{ \Carbon\Carbon::parse($task->completed_at)->format('H:i') }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>

            {{-- RIGHT: STATS SIDEBAR --}}
            <div>
                <div class="dpm-section-label">Summary</div>

                <div class="dpm-stat-card">
                    <div class="dpm-stat-icon teal"><i class="ri-checkbox-circle-line"></i></div>
                    <div>
                        <div class="dpm-stat-val">{{ $completed }}</div>
                        <div class="dpm-stat-lbl">Tasks Completed Today</div>
                    </div>
                </div>

                <div class="dpm-stat-card">
                    <div class="dpm-stat-icon amber"><i class="ri-time-line"></i></div>
                    <div>
                        <div class="dpm-stat-val">{{ $pending->count() }}</div>
                        <div class="dpm-stat-lbl">Pending Tasks</div>
                    </div>
                </div>

                @php $overdue = $tasks->filter(fn($t) => $t->computed_status == 'overdue'); @endphp
                <div class="dpm-stat-card">
                    <div class="dpm-stat-icon red"><i class="ri-alarm-warning-line"></i></div>
                    <div>
                        <div class="dpm-stat-val">{{ $overdue->count() }}</div>
                        <div class="dpm-stat-lbl">Overdue Tasks</div>
                    </div>
                </div>

                <div class="dpm-stat-card">
                    <div class="dpm-stat-icon blue"><i class="ri-bar-chart-line"></i></div>
                    <div>
                        <div class="dpm-stat-val">{{ $pct }}%</div>
                        <div class="dpm-stat-lbl">Completion Rate</div>
                    </div>
                </div>

                <div
                    style="background:linear-gradient(135deg,#087a62,#0aab8a); border-radius:14px; padding:18px; margin-top:4px;">
                    <div
                        style="font-size:11px; color:rgba(255,255,255,0.75); font-weight:600; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:6px;">
                        <i class="ri-list-check-2"></i> Total Tasks
                    </div>
                    <div style="font-size:28px; font-weight:700; color:#fff; line-height:1;">{{ $total }}</div>
                    <div style="font-size:12px; color:rgba(255,255,255,0.75); margin-top:4px;">Assigned for today</div>
                </div>
            </div>

        </div>

        {{-- ===== MANAGER SECTION ===== --}}
        @if(in_array(auth()->user()->role, ['manager', 'admin']))
            <div class="dpm-mgr-card">
                <div class="dpm-mgr-header">
                    <h5><i class="ri-settings-3-line" style="color:var(--dt-teal);margin-right:8px;"></i>Manage Task Definitions
                    </h5>
                    <button class="dpm-btn-add" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                        <i class="ri-add-line"></i> Add New Task
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="dpm-mgr-table">
                        <thead>
                            <tr>
                                <th>Task Title</th>
                                <th>Assigned To</th>
                                <th>Priority</th>
                                <th>Due Time</th>
                                <th>Evidence</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($templates as $tpl)
                                <tr>
                                    <td style="font-weight:600;">{{ $tpl->title }}</td>
                                    <td>
                                        <div style="font-size:12px; font-weight:600; color:var(--dt-text);">
                                            @if($tpl->assigned_user_id)
                                                <i class="ri-user-follow-line text-teal"></i> {{ $tpl->assignedUser->name ?? 'Deleted User' }}
                                            @else
                                                <i class="ri-team-line text-muted"></i> {{ ucfirst($tpl->role_responsible) }}
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @php $p = $tpl->priority ?? 'medium'; @endphp
                                        <span
                                            class="dpm-pill {{ $p == 'high' ? 'dpm-pill-high' : ($p == 'low' ? 'dpm-pill-low' : 'dpm-pill-medium') }}">
                                            {{ strtoupper($p) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="dpm-time-pill">
                                            <i class="ri-alarm-line"></i>
                                            {{ \Carbon\Carbon::parse($tpl->time_due)->format('H:i') }}
                                        </span>
                                    </td>
                                    <td style="color:var(--dt-muted); font-size:11px; max-width:150px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="{{ $tpl->evidence_required }}">
                                        {{ $tpl->evidence_required ?? 'None' }}
                                    </td>
                                    <td>
                                        <button class="dpm-btn-act dpm-btn-edit me-1" data-bs-toggle="modal"
                                            data-bs-target="#editTaskModal{{ $tpl->id }}" title="Edit">
                                            <i class="ri-edit-2-line"></i>
                                        </button>
                                        <form action="{{ route('task-templates.destroy', $tpl->id) }}" method="POST"
                                            class="d-inline" id="delete-form-task-{{ $tpl->id }}">
                                            @csrf @method('DELETE')
                                            <button type="button" class="dpm-btn-act dpm-btn-del" title="Delete"
                                                onclick="confirmDelete('task-{{ $tpl->id }}')">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                {{-- Edit Modal --}}
                                <div class="modal fade" id="editTaskModal{{ $tpl->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content">
                                            <form action="{{ route('task-templates.update', $tpl->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title"><i class="ri-edit-2-line"
                                                            style="color:var(--dt-teal);margin-right:8px;"></i>Edit Task Template
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row g-3">
                                                        <div class="col-12">
                                                            <label>Title</label>
                                                            <input type="text" name="title" class="form-control"
                                                                value="{{ $tpl->title }}" required>
                                                        </div>
                                                        <div class="col-12">
                                                            <label>Description</label>
                                                            <textarea name="description" class="form-control"
                                                                rows="2">{{ $tpl->description }}</textarea>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label>Role Responsible</label>
                                                            <select name="role_responsible" class="form-select">
                                                                <option value="nurse" {{ $tpl->role_responsible == 'nurse' ? 'selected' : '' }}>Nurse</option>
                                                                <option value="receptionist" {{ $tpl->role_responsible == 'receptionist' ? 'selected' : '' }}>
                                                                    Receptionist</option>
                                                                <option value="manager" {{ $tpl->role_responsible == 'manager' ? 'selected' : '' }}>Manager</option>
                                                                            <option value="viewer" {{ $tpl->role_responsible == 'viewer' ? 'selected' : '' }}>Viewer</option>
                                                                            <option value="admin" {{ $tpl->role_responsible == 'admin' ? 'selected' : '' }}>Admin/Owner</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label>Specific User (Optional)</label>
                                                                        <select name="assigned_user_id" class="form-select">
                                                                            <option value="">— Anyone with role —</option>
                                                                            @foreach($allUsers as $u)
                                                                                <option value="{{ $u->id }}" {{ $tpl->assigned_user_id == $u->id ? 'selected' : '' }}>
                                                                                    {{ $u->name }} ({{ ucfirst($u->role) }})
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label>Priority</label>
                                                                        <select name="priority" class="form-select">
                                                                            <option value="low" {{ ($tpl->priority ?? 'medium') == 'low' ? 'selected' : '' }}>Low</option>
                                                                            <option value="medium" {{ ($tpl->priority ?? 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                                                                            <option value="high" {{ ($tpl->priority ?? 'medium') == 'high' ? 'selected' : '' }}>High</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label>Due Time</label>
                                                                        <input type="time" name="time_due" class="form-control"
                                                                            value="{{ $tpl->time_due }}" required>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        @php
                                                                            $evRaw = $tpl->evidence_required;
                                                                            $hasEv = (!empty($evRaw) && strtolower($evRaw) !== 'no') ? 'yes' : 'no';
                                                                            $evType = 'Photo';
                                                                            $evDetail = $evRaw;
                                                                            if ($evRaw && strpos($evRaw, ':') !== false) {
                                                                                $parts = explode(':', $evRaw, 2);
                                                                                $evType = trim($parts[0]);
                                                                                $evDetail = trim($parts[1]);
                                                                            } elseif ($evRaw && strtolower(trim($evRaw)) == 'photo') {
                                                                                $evType = 'Photo';
                                                                                $evDetail = '';
                                                                            } elseif ($evRaw && strtolower(trim($evRaw)) == 'other') {
                                                                                $evType = 'Other';
                                                                                $evDetail = '';
                                                                            }
                                                                        @endphp
                                                                        <label>Evidence Required?</label>
                                                                        <select name="has_evidence" class="form-select" onchange="toggleEvidenceFields('edit_{{ $tpl->id }}', this.value)">
                                                                            <option value="no" {{ $hasEv == 'no' ? 'selected' : '' }}>No</option>
                                                                            <option value="yes" {{ $hasEv == 'yes' ? 'selected' : '' }}>Yes</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4" id="evidence_type_group_edit_{{ $tpl->id }}" style="display: {{ $hasEv == 'yes' ? 'block' : 'none' }};">
                                                                        <label>Type</label>
                                                                        <select name="evidence_type" class="form-select">
                                                                            <option value="Photo" {{ $evType == 'Photo' ? 'selected' : '' }}>Photo</option>
                                                                            <option value="Other" {{ $evType == 'Other' ? 'selected' : '' }}>Other</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4" id="evidence_detail_group_edit_{{ $tpl->id }}" style="display: {{ $hasEv == 'yes' ? 'block' : 'none' }};">
                                                                        <label>Specification</label>
                                                                        <input type="text" name="evidence_detail" class="form-control" value="{{ $evDetail }}" placeholder="e.g. Photo of screen">
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <label>Update Compliance Document (Optional .PDF)</label>
                                                                        <input type="file" name="compliance_file" class="form-control" accept="application/pdf">
                                                                        @if($tpl->compliance_file_path)
                                                                            <div class="mt-1">
                                                                                <a href="{{ asset('') }}public/{{ $tpl->compliance_file_path }}" target="_blank" class="text-teal small fw-bold">
                                                                                    <i class="ri-file-pdf-line"></i> View Current Process
                                                                                </a>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <label>Checklist Steps (one per line)</label>
                                                                        <textarea name="checklist_steps_raw" class="form-control" rows="5"
                                                                            placeholder="Check water level&#10;Load instruments&#10;Set cycle to 134°C">{{ $tpl->checklist_steps ? implode("\n", $tpl->checklist_steps) : '' }}</textarea>
                                                                    </div>
                                                                    <div class="col-12">
                                                                        <div
                                                                            style="display:flex; align-items:center; gap:10px; padding:12px 14px; background:var(--dt-slate); border-radius:9px;">
                                                                            <input type="checkbox" name="is_mandatory" value="1"
                                                                                class="form-check-input" id="mand{{ $tpl->id }}" {{ $tpl->is_mandatory ? 'checked' : '' }}
                                                                                style="width:18px;height:18px;margin:0;">
                                                                            <label class="form-check-label" for="mand{{ $tpl->id }}"
                                                                                style="text-transform:none;font-size:13px;color:var(--dt-text);letter-spacing:0;font-weight:500;margin:0;">Mark
                                                                                as Mandatory Task</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light"
                                                                    data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                            @endforeach

                                    @if($templates->isEmpty())
                                        <tr>
                                            <td colspan="6">
                                                <div class="dpm-empty" style="padding:30px; border:none;">
                                                    <i class="ri-file-list-3-line" style="color:var(--dt-muted);"></i>
                                                    <p>No task templates defined yet.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Add Task Modal --}}
                    <div class="modal fade" id="addTaskModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <form action="{{ route('task-templates.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="ri-add-circle-line"
                                                style="color:var(--dt-teal);margin-right:8px;"></i>Add New Task Definition</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label>Title</label>
                                                <input type="text" name="title" class="form-control"
                                                    placeholder="e.g. Morning Autoclave Cycle" required>
                                            </div>
                                            <div class="col-12">
                                                <label>Description</label>
                                                <textarea name="description" class="form-control" rows="2"
                                                    placeholder="Describe the task..."></textarea>
                                            </div>
                                            <div class="col-md-4">
                                                <label>Role Responsible</label>
                                                <select name="role_responsible" class="form-select">
                                                    <option value="nurse">Nurse</option>
                                                    <option value="receptionist">Receptionist</option>
                                                    <option value="manager">Manager</option>
                                                    <option value="viewer">Viewer</option>
                                                    <option value="admin">Admin/Owner</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label>Specific User (Optional)</label>
                                                <select name="assigned_user_id" class="form-select">
                                                    <option value="">— Anyone with role —</option>
                                                    @foreach($allUsers as $u)
                                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ ucfirst($u->role) }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label>Priority</label>
                                                <select name="priority" class="form-select">
                                                    <option value="low">Low</option>
                                                    <option value="medium" selected>Medium</option>
                                                    <option value="high">High</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label>Due Time</label>
                                                <input type="time" name="time_due" class="form-control" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label>Evidence Required?</label>
                                                <select name="has_evidence" class="form-select" onchange="toggleEvidenceFields('add', this.value)">
                                                    <option value="no">No</option>
                                                    <option value="yes">Yes</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4" id="evidence_type_group_add" style="display:none;">
                                                <label>Type</label>
                                                <select name="evidence_type" class="form-select">
                                                    <option value="Photo">Photo</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4" id="evidence_detail_group_add" style="display:none;">
                                                <label>Specification</label>
                                                <input type="text" name="evidence_detail" class="form-control" placeholder="e.g. Photo of screen">
                                            </div>
                                            <div class="col-12">
                                                <label>Compliance Document / Process (Optional .PDF)</label>
                                                <input type="file" name="compliance_file" class="form-control" accept="application/pdf">
                                                <div class="form-text">Upload a PDF explaining the process or desired outcome.</div>
                                            </div>
                                            <div class="col-12">
                                                <label>Checklist Steps (one per line)</label>
                                                <textarea name="checklist_steps_raw" class="form-control" rows="5"
                                                    placeholder="Check water level&#10;Load instruments&#10;Set cycle to 134°C"></textarea>
                                            </div>
                                            <div class="col-12">
                                                <div
                                                    style="display:flex; align-items:center; gap:10px; padding:12px 14px; background:var(--dt-slate); border-radius:9px;">
                                                    <input type="checkbox" name="is_mandatory" value="1" class="form-check-input"
                                                        id="addMandatory" style="width:18px;height:18px;margin:0;">
                                                    <label class="form-check-label" for="addMandatory"
                                                        style="text-transform:none;font-size:13px;color:var(--dt-text);letter-spacing:0;font-weight:500;margin:0;">Mark
                                                        as Mandatory Task</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary"><i class="ri-add-line"></i> Create Task</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
        @endif

            {{-- ===== INCIDENTS & ISSUES SECTION ===== --}}
            <div class="dpm-inc-section">
                <div
                    style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div
                            style="width:38px; height:38px; border-radius:10px; background:linear-gradient(135deg,#dc2626,#b91c1c); display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 4px 12px rgba(220,38,38,0.3);">
                            <i class="ri-alarm-warning-line" style="color:#fff; font-size:1.05rem;"></i>
                        </div>
                        <div>
                            <div style="font-size:15px; font-weight:700; color:var(--dt-text); letter-spacing:-0.2px;">Incidents
                                &amp; Issues</div>
                            <div style="font-size:12px; color:var(--dt-muted); margin-top:1px;">Log any incident, near miss, or
                                concern during your shift</div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        @php $todayIncCount = $todayIncidents->count(); @endphp
                        @if($todayIncCount > 0)
                            <span
                                style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; font-size:0.72rem; font-weight:700; padding:4px 12px; border-radius:20px;">
                                {{ $todayIncCount }} Today
                            </span>
                        @endif
                        <a href="{{ route('incidents.index') }}"
                            style="display:inline-flex; align-items:center; gap:5px; padding:7px 14px; background:var(--dt-slate); color:var(--dt-muted); border:1px solid var(--dt-border); border-radius:8px; font-size:12px; font-weight:600; text-decoration:none;">
                            <i class="ri-external-link-line"></i> Full Log
                        </a>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; align-items:start;">
                    {{-- QUICK LOG FORM --}}
                    <div
                        style="background:#fff; border:1px solid var(--dt-border); border-radius:14px; box-shadow:var(--shadow-card); overflow:hidden;">
                        <div
                            style="padding:14px 18px; background:linear-gradient(135deg,#fff1f2,#fff5f5); border-bottom:1px solid #fecaca; display:flex; align-items:center; gap:9px;">
                            <i class="ri-add-circle-line" style="color:#dc2626; font-size:1.1rem;"></i>
                            <span style="font-size:13px; font-weight:700; color:var(--dt-text);">Log New Incident / Issue</span>
                        </div>
                        <div style="padding:18px;">
                            <form action="{{ route('incidents.store') }}" method="POST" id="inc-quick-form">
                                @csrf
                                <div style="margin-bottom:12px;">
                                    <label
                                        style="font-size:11px; font-weight:700; color:var(--dt-muted); text-transform:uppercase; letter-spacing:0.4px; display:block; margin-bottom:5px;">Incident
                                        Title *</label>
                                    <input type="text" name="title"
                                        style="width:100%; border:1px solid var(--dt-border); border-radius:8px; padding:9px 12px; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--dt-text);"
                                        placeholder="e.g. Needle stick injury in Surgery 1" value="{{ old('title') }}" required
                                        onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220,38,38,0.1)'"
                                        onblur="this.style.borderColor='var(--dt-border)'; this.style.boxShadow='none'">
                                </div>
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:12px;">
                                    <div>
                                        <label
                                            style="font-size:11px; font-weight:700; color:var(--dt-muted); text-transform:uppercase; letter-spacing:0.4px; display:block; margin-bottom:5px;">Type
                                            *</label>
                                        <select name="type" required
                                            style="width:100%; border:1px solid var(--dt-border); border-radius:8px; padding:9px 12px; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--dt-text); background:#fff;">
                                            <option value="incident" {{ old('type') == 'incident' ? 'selected' : '' }}>🔴 Incident
                                            </option>
                                            <option value="near_miss" {{ old('type') == 'near_miss' ? 'selected' : '' }}>🟡 Near
                                                Miss</option>
                                            <option value="issue" {{ old('type') == 'issue' ? 'selected' : '' }}>🟣 Issue</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            style="font-size:11px; font-weight:700; color:var(--dt-muted); text-transform:uppercase; letter-spacing:0.4px; display:block; margin-bottom:5px;">Severity
                                            *</label>
                                        <select name="severity" required
                                            style="width:100%; border:1px solid var(--dt-border); border-radius:8px; padding:9px 12px; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--dt-text); background:#fff;">
                                            <option value="low" {{ old('severity') == 'low' ? 'selected' : '' }}>🟢 Low</option>
                                            <option value="medium" {{ old('severity') == 'medium' ? 'selected' : '' }} selected>🟡
                                                Medium</option>
                                            <option value="high" {{ old('severity') == 'high' ? 'selected' : '' }}>🟠 High</option>
                                            <option value="critical" {{ old('severity') == 'critical' ? 'selected' : '' }}>🔴
                                                Critical</option>
                                        </select>
                                    </div>
                                </div>
                                <div style="margin-bottom:12px;">
                                    <label
                                        style="font-size:11px; font-weight:700; color:var(--dt-muted); text-transform:uppercase; letter-spacing:0.4px; display:block; margin-bottom:5px;">Location</label>
                                    <select name="surgery_id"
                                        style="width:100%; border:1px solid var(--dt-border); border-radius:8px; padding:9px 12px; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--dt-text); background:#fff;">
                                        <option value="">— General / Not Specific —</option>
                                        @foreach($surgeries as $s)
                                            <option value="{{ $s->id }}" {{ old('surgery_id') == $s->id ? 'selected' : '' }}>
                                                {{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div style="margin-bottom:14px;">
                                    <label
                                        style="font-size:11px; font-weight:700; color:var(--dt-muted); text-transform:uppercase; letter-spacing:0.4px; display:block; margin-bottom:5px;">Description
                                        *</label>
                                    <textarea name="description" rows="3" required
                                        style="width:100%; border:1px solid var(--dt-border); border-radius:8px; padding:9px 12px; font-size:13px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--dt-text); resize:vertical; min-height:80px;"
                                        placeholder="Describe what happened..."
                                        onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 3px rgba(220,38,38,0.1)'"
                                        onblur="this.style.borderColor='var(--dt-border)'; this.style.boxShadow='none'">{{ old('description') }}</textarea>
                                </div>
                                <div
                                    style="display:flex; align-items:center; gap:8px; background:#f8f9ff; border:1px solid #e0e4f0; border-radius:8px; padding:10px 13px; margin-bottom:14px;">
                                    <div
                                        style="width:28px; height:28px; border-radius:50%; background:linear-gradient(135deg,#dc2626,#7c3aed); display:flex; align-items:center; justify-content:center; color:#fff; font-size:0.65rem; font-weight:700; flex-shrink:0;">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div style="font-size:12px; color:var(--dt-muted);">
                                        Logged by <strong style="color:var(--dt-text);">{{ auth()->user()->name }}</strong>
                                        · <i class="ri-time-line"></i> <span
                                            id="inc-live-time">{{ now()->format('H:i') }}</span>
                                        · <strong style="color:#dc2626;">Auto-stamped</strong>
                                    </div>
                                </div>
                                <button type="submit"
                                    style="display:inline-flex; align-items:center; gap:7px; padding:10px 22px; background:linear-gradient(135deg,#dc2626,#b91c1c); color:#fff; border:none; border-radius:8px; font-size:13px; font-weight:700; cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif; box-shadow:0 4px 14px rgba(220,38,38,0.3);">
                                    <i class="ri-send-plane-line"></i> Submit Report
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- TODAY'S INCIDENTS LIST --}}
                    <div>
                        <div
                            style="font-size:12px; font-weight:700; color:var(--dt-text); text-transform:uppercase; letter-spacing:0.6px; border-left:3px solid #dc2626; padding-left:10px; margin-bottom:12px;">
                            {{ in_array(auth()->user()->role, ['manager', 'admin']) ? "All Today's Reports" : "My Reports Today" }}
                            @if($todayIncCount > 0)
                                <span
                                    style="display:inline-flex; align-items:center; justify-content:center; width:18px; height:18px; background:#dc2626; color:#fff; border-radius:50%; font-size:10px; font-weight:700; margin-left:6px;">{{ $todayIncCount }}</span>
                            @endif
                        </div>

                        @forelse($todayIncidents as $inc)
                            <div
                                style="background:#fff; border:1px solid var(--dt-border); border-radius:12px; padding:14px 16px; margin-bottom:10px; box-shadow:var(--shadow-card); border-left:4px solid {{ $inc->severity === 'critical' ? '#dc2626' : ($inc->severity === 'high' ? '#ea580c' : ($inc->severity === 'medium' ? '#d97706' : '#16a34a')) }};">
                                <div
                                    style="display:flex; align-items:flex-start; justify-content:space-between; gap:10px; margin-bottom:8px;">
                                    <div style="flex:1; min-width:0;">
                                        <div style="font-size:14px; font-weight:700; color:var(--dt-text); margin:0 0 5px;">
                                            {{ $inc->title }}</div>
                                        <div style="display:flex; flex-wrap:wrap; gap:4px;">
                                            <span
                                                style="display:inline-flex; align-items:center; gap:3px; font-size:10px; font-weight:700; padding:2px 8px; border-radius:20px; {{ $inc->type === 'incident' ? 'background:#ffe4e6; color:#be123c;' : ($inc->type === 'near_miss' ? 'background:#fef3c7; color:#b45309;' : 'background:#ede9fe; color:#6d28d9;') }}">
                                                <i class="{{ $inc->type_icon }}" style="font-size:9px;"></i> {{ $inc->type_label }}
                                            </span>
                                            <span
                                                style="display:inline-flex; align-items:center; gap:3px; font-size:10px; font-weight:700; padding:2px 8px; border-radius:20px; {{ $inc->severity === 'critical' ? 'background:#fee2e2; color:#dc2626;' : ($inc->severity === 'high' ? 'background:#ffedd5; color:#ea580c;' : ($inc->severity === 'medium' ? 'background:#fef3c7; color:#d97706;' : 'background:#dcfce7; color:#16a34a;')) }}">
                                                {{ ucfirst($inc->severity) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div style="text-align:right; flex-shrink:0;">
                                        <div style="font-size:11px; font-weight:700; color:var(--dt-text);">
                                            {{ $inc->created_at->format('H:i') }}</div>
                                        <div style="font-size:10px; color:var(--dt-muted); margin-top:1px;">
                                            {{ $inc->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                                <div style="font-size:12px; color:#374151; line-height:1.5; margin-bottom:8px;">
                                    {{ Str::limit($inc->description, 100) }}</div>
                                <div
                                    style="display:flex; align-items:center; justify-content:space-between; padding-top:8px; border-top:1px dashed var(--dt-border);">
                                    <div style="font-size:11px; color:var(--dt-muted);">
                                        <strong style="color:var(--dt-text);">{{ $inc->reporter->name ?? 'Unknown' }}</strong>
                                        · {{ $inc->created_at->diffForHumans() }}
                                    </div>
                                    @if($inc->surgery)
                                        <span
                                            style="font-size:10px; background:#eff6ff; color:#2563eb; padding:2px 8px; border-radius:20px; font-weight:600;">
                                            <i class="ri-map-pin-2-line"></i> {{ $inc->surgery->name }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div
                                style="text-align:center; padding:40px 20px; color:var(--dt-muted); background:#fff; border:1px solid var(--dt-border); border-radius:12px;">
                                <i class="ri-shield-check-line"
                                    style="font-size:2rem; color:#16a34a; display:block; margin-bottom:10px; opacity:0.7;"></i>
                                <p style="font-size:13px; margin:0;">
                                    {{ in_array(auth()->user()->role, ['manager', 'admin']) ? 'No incidents reported today.' : 'You have not logged any incidents today.' }}
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>

        {{-- ======================================================
        COMPLETE TASK MODAL (reference design)
        ====================================================== --}}
        <div class="modal fade ct-modal" id="completeTaskModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="ct-header">
                        <div class="ct-header-tag">Task Completion</div>
                        <button type="button" class="ct-close-btn" data-bs-dismiss="modal"><i class="ri-close-line"></i></button>
                        <h5 class="ct-header-title" id="ct-task-title">--</h5>
                        <div class="ct-header-meta">
                            <span id="ct-loc-meta"></span>
                            <span id="ct-time-meta"></span>
                        </div>
                    </div>

                    <div class="ct-progress-bar-wrap" id="ct-progress-wrap">
                        <div class="ct-progress-bar" id="ct-progress-bar" style="width: 0%"></div>
                    </div>
                    <div class="ct-progress-label" id="ct-progress-label-text">Checklist progress 0/0</div>

                    <div id="ct-compliance-banner" style="display:none; padding:10px 16px; background:#fff8ea; border-bottom:1px solid #ffe8bc; font-size:12px; font-weight:600; color:#92400e;">
                        <a href="#" id="ct-compliance-link" target="_blank" style="color:inherit; text-decoration:none; display:flex; align-items:center; gap:8px;">
                            <i class="ri-article-line" style="font-size:1.1rem;"></i>
                            <span>There is a process document for this task. Click to view how to perform this.</span>
                            <i class="ri-arrow-right-up-line ms-auto"></i>
                        </a>
                    </div>

                    <div class="ct-body">
                        {{-- TIMING SECTION --}}
                        <div class="ct-section">
                            <div class="ct-section-head"><i class="ri-time-line"></i> Session Timing</div>
                                <div class="ct-timing-grid">
                                    <div>
                                        <label class="ct-timing-label">Start Time</label>
                                        <input type="time" id="ct-start-time" class="ct-input" oninput="updateDuration()">
                                    </div>
                                    <div>
                                        <label class="ct-timing-label">End Time</label>
                                        <input type="time" id="ct-end-time" class="ct-input" oninput="updateDuration()">
                                    </div>
                                </div>
                                <div id="ct-duration-hint" style="font-size:11px; color:var(--dt-teal); font-weight:700; margin-top:8px; display:none;">
                                    <i class="ri-time-fill"></i> Total Duration: <span id="ct-duration-val">0</span> mins
                                </div>
                        </div>

                        {{-- CHECKLIST SECTION --}}
                        <div class="ct-section" id="ct-steps-section">
                            <div class="ct-section-head"><i class="ri-list-check-2"></i> Checklist Steps</div>
                            <div id="ct-steps-list">
                                {{-- Steps rendered by JS --}}
                            </div>
                        </div>

                        {{-- EVIDENCE SECTION --}}
                        <div class="ct-section">
                            <div class="ct-section-head"><i class="ri-camera-line"></i> Evidence & Photos</div>
                            <div id="ct-evidence-req" style="margin-bottom:12px; font-size:12.5px; font-weight:600; color:var(--dt-teal); background:var(--dt-teal-light); padding:10px 14px; border-radius:10px; display:none; border:1px solid #b6e8d5;">
                                <i class="ri-information-line"></i> Required: <span id="ct-evidence-text"></span>
                            </div>
                            <div class="ct-photo-zone" id="ct-photo-zone">
                                <input type="file" id="ct-photo-input" multiple accept="image/*" onchange="handlePhotoPreview(this)">
                                <i class="ri-upload-cloud-2-line"></i>
                                <div class="ct-photo-primary">Tap to upload proof</div>
                                <div class="ct-photo-sub">Multiple photos allowed</div>
                            </div>
                            <div id="ct-photo-preview" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:12px;"></div>
                        </div>

                        {{-- NOTES SECTION --}}
                        <div class="ct-section">
                            <div class="ct-section-head"><i class="ri-sticky-note-line"></i> Materials & Notes</div>
                            <div style="margin-bottom:12px;">
                                <label class="ct-timing-label">Materials Used</label>
                                <input type="text" id="ct-materials" class="ct-input" placeholder="e.g. 2x Gauze, Saline">
                            </div>
                            <div>
                                <label class="ct-timing-label">Additional Notes</label>
                                <textarea id="ct-notes" class="ct-input ct-textarea" placeholder="Add any details about the task..."></textarea>
                                <div id="ct-notes-count" style="font-size:10px; color:var(--dt-muted); text-align:right; margin-top:4px;">0/500</div>
                            </div>
                        </div>
                    </div>

                    <div class="ct-footer">
                        <button type="button" class="ct-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="ct-btn-complete" onclick="submitCompleteModal()">
                            <i class="ri-checkbox-circle-line"></i> Complete Task
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- VIEW TASK MODAL --}}
        <div class="modal fade" id="viewTaskModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-bottom bg-light">
                        <h5 class="modal-title fw-bold" style="font-family:'Plus Jakarta Sans', sans-serif;">
                            <i class="ri-checkbox-circle-fill text-success"></i> Task Completion Details
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4" style="font-family:'Plus Jakarta Sans', sans-serif;">
                        <div class="row">
                            <div class="col-md-7 border-end">
                                <div class="mb-4">
                                    <label class="text-muted small fw-bold text-uppercase mb-1 d-block" style="letter-spacing:0.5px;">Task Title</label>
                                    <h4 id="vt-task-name" class="fw-bold text-dark">--</h4>
                                    <p id="vt-task-desc" class="text-muted mb-0 small">--</p>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Surgery / Location</label>
                                        <div id="vt-surgery" class="fw-bold"><i class="ri-map-pin-2-line text-teal"></i> --</div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Status</label>
                                        <div><span class="badge bg-success-subtle text-success px-2 py-1">Completed</span></div>
                                    </div>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Completed By</label>
                                        <div id="vt-completed-by" class="fw-bold">--</div>
                                    </div>
                                    <div class="col-6">
                                        <label class="text-muted small fw-bold text-uppercase d-block mb-1">Time Finished</label>
                                        <div id="vt-completed-at" class="fw-bold">--</div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Shift Duration / Timing</label>
                                    <div id="vt-timing" class="p-2 bg-light rounded-2 fw-semibold">--</div>
                                </div>

                                <div class="mb-4">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Materials Used</label>
                                    <div id="vt-materials" class="p-3 bg-light rounded-3 small">--</div>
                                </div>

                                <div class="mb-0">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Completion Notes</label>
                                    <div id="vt-notes" class="p-3 bg-light rounded-3 small text-italic">--</div>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="mb-4">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-2">Evidence Photos</label>
                                    <div id="vt-photos" class="d-flex flex-wrap gap-2">
                                        <!-- Photos -->
                                    </div>
                                    <div id="vt-photo-empty" class="text-center p-4 bg-light rounded-3 text-muted small" style="display:none;">
                                        <i class="ri-image-line d-block fs-3 mb-1"></i> No photos uploaded
                                    </div>
                                </div>

                                <div class="mb-0">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-2">Checklist Records</label>
                                    <div id="vt-checklist-wrap" class="p-3 bg-light rounded-3">
                                        <ul id="vt-checklist-list" class="list-unstyled mb-0 small">
                                            <!-- Checklist items -->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="vt-compliance-wrap" style="margin-top:auto; padding-top:10px; border-top:1px dashed rgba(0,0,0,0.05); display:none;">
                            <a href="#" id="vt-compliance-link" target="_blank" 
                                class="d-flex align-items-center gap-1"
                                style="font-size:11px; font-weight:700; color:var(--dt-teal); text-decoration:none;"
                                onclick="event.stopPropagation();">
                                <i class="ri-booklet-line"></i> View Process Document
                            </a>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // ─── State ──────────────────────────────────────────────────────────────────
            let _ctTaskId = null;
            let _ctSteps = [];
            let _ctChecked = [];
            let _ctPhotoFiles = [];

            // ─── Open the modal ─────────────────────────────────────────────────────────
            function openCompleteModal(taskId, title, desc, location, dueTime, priority, evidence, compliancePath) {
                _ctTaskId = taskId;
                _ctSteps = [];
                _ctChecked = [];
                _ctPhotoFiles = [];

                // -- Compliance / Process
                const compBanner = document.getElementById('ct-compliance-banner');
                const compLink = document.getElementById('ct-compliance-link');
                if (compliancePath) {
                    compLink.href = "{{ asset('') }}public/" + compliancePath;
                    compBanner.style.display = 'block';
                } else {
                    compBanner.style.display = 'none';
                }

                // -- Evidence
                const evReq = document.getElementById('ct-evidence-req');
                const evText = document.getElementById('ct-evidence-text');
                if (evidence) {
                    evText.textContent = evidence;
                    evReq.style.display = 'block';
                } else {
                    evReq.style.display = 'none';
                }

                // -- Header
                document.getElementById('ct-task-title').textContent = title;

                const locMeta = document.getElementById('ct-loc-meta');
                const timeMeta = document.getElementById('ct-time-meta');
                locMeta.innerHTML = location ? '<i class="ri-map-pin-2-line"></i> ' + location : '';
                timeMeta.innerHTML = dueTime ? '<i class="ri-time-line"></i> Due ' + dueTime : '';

                // -- Default start time = now
                const now = new Date();
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                document.getElementById('ct-start-time').value = hh + ':' + mm;
                document.getElementById('ct-end-time').value = '';

                // -- Materials & notes reset
                document.getElementById('ct-materials').value = '';
                document.getElementById('ct-notes').value = '';
                document.getElementById('ct-notes-count').textContent = '0/500';
                document.getElementById('ct-photo-preview').innerHTML = '';
                document.getElementById('ct-photo-input').value = '';
                document.getElementById('ct-duration-hint').style.display = 'none';

                // -- Load steps from server data (passed via data attribute)
                const stepsEl = document.getElementById('steps-data-' + taskId);
                if (stepsEl) {
                    try { _ctSteps = JSON.parse(stepsEl.dataset.steps || '[]'); } catch (e) { _ctSteps = []; }
                }

                _ctChecked = new Array(_ctSteps.length).fill(false);
                renderChecklistSteps();
                updateChecklistProgress();

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('completeTaskModal'));
                modal.show();
            }

            // ─── Render checklist ────────────────────────────────────────────────────────
            function renderChecklistSteps() {
                const section = document.getElementById('ct-steps-section');
                const list = document.getElementById('ct-steps-list');
                list.innerHTML = '';

                if (_ctSteps.length === 0) {
                    section.style.display = 'none';
                    document.getElementById('ct-progress-wrap').style.display = 'none';
                    return;
                }

                section.style.display = 'block';
                document.getElementById('ct-progress-wrap').style.display = 'block';

                _ctSteps.forEach(function (step, idx) {
                    const item = document.createElement('div');
                    item.className = 'ct-checklist-item' + (_ctChecked[idx] ? ' checked' : '');
                    item.id = 'step-item-' + idx;
                    item.innerHTML =
                        '<input type="checkbox" id="step-cb-' + idx + '" ' + (_ctChecked[idx] ? 'checked' : '') + ' onchange="toggleStep(' + idx + ')">' +
                        '<label for="step-cb-' + idx + '">' + escapeHtml(step) + '</label>';
                    list.appendChild(item);
                });
            }

            function toggleStep(idx) {
                _ctChecked[idx] = !_ctChecked[idx];
                const item = document.getElementById('step-item-' + idx);
                if (item) item.classList.toggle('checked', _ctChecked[idx]);
                updateChecklistProgress();
            }

            function updateChecklistProgress() {
                if (_ctSteps.length === 0) return;
                const done = _ctChecked.filter(Boolean).length;
                const total = _ctSteps.length;
                const pct = Math.round((done / total) * 100);
                document.getElementById('ct-progress-bar').style.width = pct + '%';
                document.getElementById('ct-progress-label-text').textContent = 'Checklist progress  ' + done + '/' + total;
            }

            // ─── Photo preview ───────────────────────────────────────────────────────────
            function handlePhotoPreview(input) {
                _ctPhotoFiles = Array.from(input.files);
                const preview = document.getElementById('ct-photo-preview');
                preview.innerHTML = '';
                _ctPhotoFiles.forEach(function (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.cssText = 'width:72px; height:72px; object-fit:cover; border-radius:8px; border:2px solid var(--dt-border);';
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });

                // Update zone text
                const zone = document.getElementById('ct-photo-zone');
                if (_ctPhotoFiles.length > 0) {
                    zone.querySelector('.ct-photo-primary').textContent = _ctPhotoFiles.length + ' photo(s) selected';
                }
            }

            // ─── Submit ──────────────────────────────────────────────────────────────────
            function submitCompleteModal() {
                if (!_ctTaskId) return;

                const form = document.getElementById('complete-form-' + _ctTaskId);
                if (!form) return;

                // Timing
                document.getElementById('hst-' + _ctTaskId).value = document.getElementById('ct-start-time').value;
                document.getElementById('het-' + _ctTaskId).value = document.getElementById('ct-end-time').value;
                document.getElementById('hmu-' + _ctTaskId).value = document.getElementById('ct-materials').value;
                document.getElementById('hnt-' + _ctTaskId).value = document.getElementById('ct-notes').value;

                // Checklist checkboxes
                const clSpan = document.getElementById('hcl-' + _ctTaskId);
                clSpan.innerHTML = '';
                _ctChecked.forEach(function (val, i) {
                    if (val) {
                        const inp = document.createElement('input');
                        inp.type = 'hidden';
                        inp.name = 'checklist[]';
                        inp.value = i;
                        clSpan.appendChild(inp);
                    }
                });

                // Transfer photos to the hidden file input via DataTransfer
                const fileInput = document.getElementById('hph-' + _ctTaskId);
                if (_ctPhotoFiles.length > 0) {
                    try {
                        const dt = new DataTransfer();
                        _ctPhotoFiles.forEach(function (f) { dt.items.add(f); });
                        fileInput.files = dt.files;
                    } catch (e) { /* Safari fallback: skip photo transfer */ }
                }

                form.submit();
            }

            // ─── Notes counter ───────────────────────────────────────────────────────────
            document.getElementById('ct-notes').addEventListener('input', function () {
                const len = this.value.length;
                document.getElementById('ct-notes-count').textContent = len + '/500';
                if (len > 500) this.value = this.value.substring(0, 500);
            });

            function updateDuration() {
                const start = document.getElementById('ct-start-time').value;
                const end = document.getElementById('ct-end-time').value;
                const hint = document.getElementById('ct-duration-hint');
                const val = document.getElementById('ct-duration-val');

                if (start && end) {
                    const s = start.split(':');
                    const e = end.split(':');
                    const startMins = parseInt(s[0]) * 60 + parseInt(s[1]);
                    const endMins = parseInt(e[0]) * 60 + parseInt(e[1]);
                    let diff = endMins - startMins;
                    if (diff < 0) diff += 1440;
                    val.textContent = diff;
                    hint.style.display = 'block';
                } else {
                    hint.style.display = 'none';
                }
            }

            // ─── Helpers ─────────────────────────────────────────────────────────────────
            function escapeHtml(str) {
                return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            // ─── Incidents clock ─────────────────────────────────────────────────────────
            (function () {
                function tick() {
                    const el = document.getElementById('inc-live-time');
                    if (el) el.textContent = new Date().toTimeString().slice(0, 5);
                }
                setInterval(tick, 30000);
            })();

            // ─── Confirm / delete helpers ────────────────────────────────────────────────
            function confirmDelete(id) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#f06548",
                    cancelButtonColor: "#878a99",
                    confirmButtonText: "Yes, delete it!"
                }).then(function (result) {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            }

            function openViewTaskModal(taskId) {
                const dataEl = document.getElementById('vt-data-' + taskId);
                if (!dataEl) return;

                const d = JSON.parse(dataEl.dataset.task);

                document.getElementById('vt-task-name').textContent = d.title;
                document.getElementById('vt-task-desc').textContent = d.desc || '';
                document.getElementById('vt-surgery').innerHTML = '<i class="ri-map-pin-2-line"></i> ' + (d.surgery || 'N/A');
                document.getElementById('vt-completed-by').textContent = d.completed_by || 'Unknown';
                document.getElementById('vt-completed-at').textContent = d.completed_at || '--';
                
                let timingText = (d.start || '--') + ' to ' + (d.end || '--');
                if (d.start && d.end) {
                    const s = d.start.split(':');
                    const e = d.end.split(':');
                    const startMins = parseInt(s[0]) * 60 + parseInt(s[1]);
                    const endMins = parseInt(e[0]) * 60 + parseInt(e[1]);
                    let diff = endMins - startMins;
                    if (diff < 0) diff += 1440;
                    timingText += ' (' + diff + ' mins)';
                }
                document.getElementById('vt-timing').textContent = timingText;
                document.getElementById('vt-materials').textContent = d.materials || 'None recorded';
                document.getElementById('vt-notes').textContent = d.notes || 'No extra notes provided.';

                // Compliance
                const compWrap = document.getElementById('vt-compliance-wrap');
                const compLink = document.getElementById('vt-compliance-link');
                if (d.compliance_file_path) {
                    compLink.href = "{{ asset('') }}public/" + d.compliance_file_path;
                    compWrap.style.display = 'block';
                } else {
                    compWrap.style.display = 'none';
                }

                // Photos
                const photoWrap = document.getElementById('vt-photos');
                const photoEmpty = document.getElementById('vt-photo-empty');
                photoWrap.innerHTML = '';

                let photos = [];
                try { 
                    if (d.photos) photos = JSON.parse(d.photos); 
                    else if (d.photo_single) photos = [d.photo_single];
                } catch(e) { photos = d.photo_single ? [d.photo_single] : []; }

                if (photos.length > 0) {
                    photoEmpty.style.display = 'none';
                    photos.forEach(path => {
                        const img = document.createElement('img');
                        img.src = "{{ asset('') }}public/" + path;
                        img.className = 'rounded shadow-sm cursor-pointer';
                        img.style.width = '100px';
                        img.style.height = '100px';
                        img.style.objectFit = 'cover';
                        img.onclick = () => window.open(img.src, '_blank');
                        photoWrap.appendChild(img);
                    });
                } else {
                    photoEmpty.style.display = 'block';
                }

                // Checklist
                const list = document.getElementById('vt-checklist-list');
                list.innerHTML = '';
                let steps = d.all_steps || [];
                let progress = d.progress || []; // indices of checked steps

                if (steps.length > 0) {
                    steps.forEach((step, i) => {
                        const isDone = progress.includes(i) || progress.includes(String(i));
                        const li = document.createElement('li');
                        li.className = 'mb-2 d-flex align-items-center gap-2';
                        li.innerHTML = isDone 
                            ? `<i class="ri-checkbox-circle-fill text-success"></i> <span class="text-dark">${step}</span>`
                            : `<i class="ri-checkbox-blank-circle-line text-muted"></i> <span class="text-muted text-decoration-line-through">${step}</span>`;
                        list.appendChild(li);
                    });
                } else {
                    list.innerHTML = '<li class="text-muted">No checklist steps defined.</li>';
                }

                const modal = new bootstrap.Modal(document.getElementById('viewTaskModal'));
                modal.show();
            }

            function toggleEvidenceFields(suffix, value) {
                const typeGroup = document.getElementById('evidence_type_group_' + suffix);
                const detailGroup = document.getElementById('evidence_detail_group_' + suffix);
                if (value === 'yes') {
                    typeGroup.style.display = 'block';
                    detailGroup.style.display = 'block';
                } else {
                    typeGroup.style.display = 'none';
                    detailGroup.style.display = 'none';
                }
            }
        </script>

        {{-- ── Hidden JSON data elements for each pending task's checklist ── --}}
        @foreach($pending as $task)
            @php
                $stepsRaw = $task->template->checklist_steps ?? [];
                if (is_string($stepsRaw)) {
                    $stepsRaw = json_decode($stepsRaw, true) ?? [];
                }
                if (!is_array($stepsRaw)) {
                    $stepsRaw = [];
                }
            @endphp
            <div id="steps-data-{{ $task->id }}" data-steps="{{ json_encode(array_values($stepsRaw)) }}" style="display:none;">
            </div>
        @endforeach

        @foreach($done as $task)
                <div id="vt-data-{{ $task->id }}" style="display:none;" 
                    data-task="{{ json_encode([
                'title' => $task->template->title,
                'desc' => $task->template->description,
                'surgery' => $task->surgery ? $task->surgery->name : '',
                'completed_by' => $task->completedByUser ? $task->completedByUser->name : 'Unknown',
                'completed_at' => \Carbon\Carbon::parse($task->completed_at)->format('d M Y - H:i'),
                'start' => $task->start_time,
                'end' => $task->end_time,
                'materials' => $task->materials_used,
                'notes' => $task->notes,
                'photos' => $task->photo_paths,
                'photo_single' => $task->photo_proof_path,
                'compliance_file_path' => $task->template->compliance_file_path,
                'all_steps' => array_values($task->template->checklist_steps ?? []),
                'progress' => json_decode($task->checklist_progress ?? '[]', true)
            ]) }}">
                </div>
        @endforeach

@endsection
