@extends('layouts.app')

@section('content')

<style>
    /* ===== VELZONE PREMIUM STOCK MANAGEMENT ===== */
    :root {
        --vz-primary: #405189;
        --vz-primary-rgb: 64, 81, 137;
        --vz-success: #0ab39c;
        --vz-danger: #f06548;
        --vz-warning: #f7b84b;
        --vz-info: #299cdb;
        --vz-card-bg: #ffffff;
        --vz-border-color: #e9ebec;
        --vz-secondary-bg: #f3f6f9;
        --vz-text-muted: #878a99;
        --vz-heading-color: #495057;
        --vz-body-color: #212529;
        --vz-shadow: 0 1px 2px rgba(56,65,74,.15);
        --vz-shadow-lg: 0 5px 30px rgba(64,81,137,.12);
    }

    /* Page Header */
    .stock-page-header {
        background: linear-gradient(135deg, #405189 0%, #0ab39c 100%);
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(64,81,137,0.25);
    }
    .stock-page-header::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 200px; height: 200px;
        background: rgba(255,255,255,0.07);
        border-radius: 50%;
    }
    .stock-page-header::after {
        content: '';
        position: absolute;
        bottom: -60px; left: 30%;
        width: 260px; height: 260px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .stock-page-header h4 {
        color: #fff;
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0 0 4px 0;
        letter-spacing: -0.3px;
    }
    .stock-page-header p {
        color: rgba(255,255,255,0.75);
        margin: 0;
        font-size: 0.875rem;
    }
    .stock-header-icon {
        width: 56px; height: 56px;
        background: rgba(255,255,255,0.18);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
    }
    .stock-header-badge {
        background: rgba(255,255,255,0.2);
        color: #fff;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.25);
    }

    /* Stat Cards */
    .stat-card {
        background: var(--vz-card-bg);
        border-radius: 14px;
        padding: 22px 24px;
        border: 1px solid var(--vz-border-color);
        box-shadow: var(--vz-shadow);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        box-shadow: var(--vz-shadow-lg);
        transform: translateY(-2px);
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: 14px 14px 0 0;
    }
    .stat-card.primary::before { background: linear-gradient(90deg, #405189, #0ab39c); }
    .stat-card.success::before { background: linear-gradient(90deg, #0ab39c, #4fc88e); }
    .stat-card.danger::before  { background: linear-gradient(90deg, #f06548, #f7b84b); }
    .stat-card.warning::before { background: linear-gradient(90deg, #f7b84b, #f06548); }

    .stat-icon {
        width: 50px; height: 50px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem;
    }
    .stat-icon.primary { background: rgba(64,81,137,0.1); color: #405189; }
    .stat-icon.success { background: rgba(10,179,156,0.1); color: #0ab39c; }
    .stat-icon.danger  { background: rgba(240,101,72,0.1); color: #f06548; }
    .stat-icon.warning { background: rgba(247,184,75,0.1); color: #f7b84b; }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--vz-heading-color);
        line-height: 1;
        margin: 8px 0 4px;
    }
    .stat-label {
        font-size: 0.8rem;
        color: var(--vz-text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .stat-trend {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 20px;
    }
    .stat-trend.up   { background: rgba(10,179,156,0.1); color: #0ab39c; }
    .stat-trend.down { background: rgba(240,101,72,0.1); color: #f06548; }

    /* Main Card */
    .vz-card {
        background: var(--vz-card-bg);
        border-radius: 16px;
        border: 1px solid var(--vz-border-color);
        box-shadow: var(--vz-shadow);
        overflow: hidden;
        transition: box-shadow 0.3s ease;
    }
    .vz-card:hover { box-shadow: 0 4px 24px rgba(64,81,137,0.1); }

    .vz-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--vz-border-color);
        background: #fafbfc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .vz-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--vz-heading-color);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .vz-card-title .title-icon {
        width: 34px; height: 34px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.95rem;
        background: linear-gradient(135deg, rgba(64,81,137,0.12), rgba(10,179,156,0.12));
        color: #405189;
    }
    .vz-card-body { padding: 24px; }

    /* Alert */
    .vz-alert-success {
        background: rgba(10,179,156,0.08);
        border: 1px solid rgba(10,179,156,0.25);
        border-left: 4px solid #0ab39c;
        border-radius: 10px;
        padding: 14px 18px;
        color: #0ab39c;
        font-weight: 500;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9rem;
    }

    /* Table */
    .vz-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.875rem;
    }
    .vz-table thead th {
        background: #f3f6f9;
        color: var(--vz-text-muted);
        font-weight: 700;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 13px 18px;
        border-bottom: 2px solid var(--vz-border-color);
        white-space: nowrap;
    }
    .vz-table thead th:first-child { border-radius: 10px 0 0 0; }
    .vz-table thead th:last-child  { border-radius: 0 10px 0 0; }
    .vz-table tbody tr {
        transition: background 0.2s ease;
    }
    .vz-table tbody tr:hover { background: rgba(64,81,137,0.03); }
    .vz-table tbody td {
        padding: 14px 18px;
        border-bottom: 1px solid #f0f2f5;
        color: var(--vz-body-color);
        vertical-align: middle;
    }
    .vz-table tbody tr:last-child td { border-bottom: none; }

    /* Item name cell */
    .item-name-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .item-avatar {
        width: 38px; height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(64,81,137,0.12), rgba(10,179,156,0.12));
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .item-name { font-weight: 600; color: var(--vz-heading-color); font-size: 0.875rem; }
    .item-id   { font-size: 0.75rem; color: var(--vz-text-muted); margin-top: 1px; }

    /* Par Level Badge */
    .par-badge {
        background: rgba(64,81,137,0.1);
        color: #405189;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    /* Quantity Input */
    .qty-input-wrap { position: relative; display: inline-flex; align-items: center; }
    .qty-input {
        width: 110px;
        height: 38px;
        border: 1.5px solid #e2e5ed;
        border-radius: 9px;
        padding: 0 12px;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--vz-heading-color);
        background: #fafbfc;
        transition: all 0.2s ease;
        outline: none;
    }
    .qty-input:focus {
        border-color: #405189;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(64,81,137,0.1);
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    .status-badge.low {
        background: rgba(240,101,72,0.1);
        color: #f06548;
        border: 1px solid rgba(240,101,72,0.2);
    }
    .status-badge.ok {
        background: rgba(10,179,156,0.1);
        color: #0ab39c;
        border: 1px solid rgba(10,179,156,0.2);
    }
    .status-badge .dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }
    .status-badge.low .dot { background: #f06548; }
    .status-badge.ok  .dot { background: #0ab39c; }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    /* Submit Button */
    .btn-vz-primary {
        background: linear-gradient(135deg, #405189, #0ab39c);
        color: #fff;
        border: none;
        padding: 10px 28px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.875rem;
        letter-spacing: 0.3px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(64,81,137,0.3);
    }
    .btn-vz-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(64,81,137,0.4);
        color: #fff;
    }
    .btn-vz-primary:active { transform: translateY(0); }

    .btn-vz-outline {
        background: transparent;
        color: #405189;
        border: 1.5px solid #405189;
        padding: 9px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .btn-vz-outline:hover {
        background: #405189;
        color: #fff;
    }

    .btn-vz-add {
        height: 38px;
        padding: 0 16px;
        background: #0ab39c;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.18s;
        box-shadow: 0 4px 14px rgba(10,179,156,.35);
    }
    .btn-vz-add:hover { background: #099885; color: #fff; }

    /* Action Buttons in table */
    .btn-vz-act {
        width: 32px;
        height: 32px;
        border-radius: 4px;
        border: 1px solid var(--vz-border-color);
        background: #fff;
        color: var(--vz-text-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-vz-edit:hover { background: #ebedfa; color: #405189; border-color: #ebedfa; }
    .btn-vz-delete:hover  { background: #fde8e4; color: #f06548; border-color: #fde8e4; }

    /* Expiry Date */
    .expiry-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f3f6f9;
        color: var(--vz-text-muted);
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
    }

    /* Modal Redesign */
    .modal-content {
        border: none;
        border-radius: 18px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        overflow: hidden;
    }
    .modal-header {
        background: linear-gradient(135deg, #405189, #0ab39c);
        padding: 20px 24px;
        border: none;
    }
    .modal-header .modal-title {
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .modal-header .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.8;
    }
    .modal-header .btn-close:hover { opacity: 1; }
    .modal-body { padding: 24px; }
    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--vz-border-color);
        background: #fafbfc;
        gap: 10px;
    }

    /* Form Controls in Modal */
    .vz-form-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--vz-heading-color);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        display: block;
    }
    .vz-form-control {
        width: 100%;
        height: 42px;
        border: 1.5px solid #e2e5ed;
        border-radius: 10px;
        padding: 0 14px;
        font-size: 0.875rem;
        color: var(--vz-body-color);
        background: #fafbfc;
        transition: all 0.2s ease;
        outline: none;
    }
    .vz-form-control:focus {
        border-color: #405189;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(64,81,137,0.1);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: var(--vz-text-muted);
    }
    .empty-state i { font-size: 3rem; opacity: 0.3; margin-bottom: 12px; display: block; }
    .empty-state p { margin: 0; font-size: 0.9rem; }

    /* Section divider */
    .section-divider {
        display: flex;
        align-items: center;
        gap: 16px;
        margin: 32px 0 24px;
    }
    .section-divider-line { flex: 1; height: 1px; background: var(--vz-border-color); }
    .section-divider-text {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--vz-text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    /* Responsive tweaks */
    @media (max-width: 768px) {
        .stock-page-header { padding: 20px; }
        .stat-cards-row .col-6 { margin-bottom: 12px; }
        .vz-card-header { flex-wrap: wrap; gap: 10px; }
        .vz-card-body { padding: 16px; }
    }
</style>

<!-- ===================== PAGE HEADER ===================== -->
<div class="row">
    <div class="col-12">
        <div class="stock-page-header">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="stock-header-icon">
                        <i class="ri-store-2-line" style="color:#fff;"></i>
                    </div>
                    <div>
                        <h4>Stock Management</h4>
                        <p>Monitor inventory levels and manage dental supplies</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="stock-header-badge">
                        <i class="ri-calendar-line me-1"></i>
                        Daily Check
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===================== STAT CARDS ===================== -->
<div class="row g-3 mb-4 stat-cards-row">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card primary">
            <div class="d-flex align-items-start justify-content-between">
                <div class="stat-icon primary"><i class="ri-stack-line"></i></div>
                <span class="stat-trend up"><i class="ri-arrow-up-s-line"></i> Live</span>
            </div>
            <div class="stat-value">{{ $items->count() }}</div>
            <div class="stat-label">Total Items</div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card success">
            <div class="d-flex align-items-start justify-content-between">
                <div class="stat-icon success"><i class="ri-checkbox-circle-line"></i></div>
                <span class="stat-trend up"><i class="ri-arrow-up-s-line"></i> Good</span>
            </div>
            <div class="stat-value">{{ $items->where('current_quantity', '>', 0)->count() }}</div>
            <div class="stat-label">In Stock</div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card danger">
            <div class="d-flex align-items-start justify-content-between">
                <div class="stat-icon danger"><i class="ri-alert-line"></i></div>
                <span class="stat-trend down"><i class="ri-arrow-down-s-line"></i> Alert</span>
            </div>
            <div class="stat-value">{{ $items->whereIn('computed_status', ['low', 'critical'])->count() }}</div>
            <div class="stat-label">Action Required</div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card warning">
            <div class="d-flex align-items-start justify-content-between">
                <div class="stat-icon warning"><i class="ri-time-line"></i></div>
                <span class="stat-trend down"><i class="ri-error-warning-line"></i> Check</span>
            </div>
            <div class="stat-value">{{ $items->filter(fn($i) => $i->expiry_date && \Carbon\Carbon::parse($i->expiry_date)->isPast())->count() }}</div>
            <div class="stat-label">Expired Items</div>
        </div>
    </div>
</div>

<!-- ===================== DAILY STOCK CHECK ===================== -->
<div class="row">
    <div class="col-xl-8">
        <div class="vz-card">
            <div class="vz-card-header">
                <h5 class="vz-card-title">
                    <span class="title-icon"><i class="ri-clipboard-line"></i></span>
                    Daily Stock Check
                </h5>
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size:0.78rem; color:var(--vz-text-muted);">
                        <i class="ri-information-line me-1"></i>Update quantities below
                    </span>
                </div>
            </div>

            <div class="vz-card-body">
                @if(session('success'))
                <div class="vz-alert-success" style="justify-content:space-between; flex-wrap:wrap; gap:8px;">
                    <span style="display:flex; align-items:center; gap:8px;">
                        <i class="ri-checkbox-circle-fill" style="font-size:1.1rem;"></i>
                        {{ session('success') }}
                    </span>
                    <a href="{{ route('stock.history') }}" style="display:inline-flex; align-items:center; gap:5px; background:#0ab39c; color:#fff; padding:5px 14px; border-radius:8px; font-size:0.8rem; font-weight:700; text-decoration:none;">
                        <i class="ri-history-line"></i> View in Audit Log
                    </a>
                </div>
                @endif

                <form action="{{ route('stock.check') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="vz-table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Location</th>
                                    <th>Par Level</th>
                                    <th>Qty Counted</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                <tr>
                                    <td>
                                        <div class="item-name-cell">
                                            <div>
                                                <div class="item-name">{{ $item->name }}</div>
                                                <div class="item-id">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->surgery)
                                            <span style="font-size:0.8rem; font-weight:600; color:var(--vz-primary);">{{ $item->surgery->name }}</span>
                                        @else
                                            <span style="font-size:0.8rem; color:var(--vz-text-muted);">Central Stockroom</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="par-badge">{{ $item->par_level }}</span>
                                    </td>
                                    <td>
                                        <div class="qty-input-wrap">
                                            <input type="number"
                                                   name="counts[{{ $item->id }}]"
                                                   class="qty-input"
                                                   value="{{ $item->current_quantity }}"
                                                   required min="0">
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->computed_status == 'critical')
                                            <span class="status-badge" style="background: rgba(240,101,72,0.1); color: #f06548; border: 1px solid rgba(240,101,72,0.2);">
                                                <span class="dot" style="background: #f06548;"></span> CRITICAL (FULL)
                                            </span>
                                        @elseif($item->computed_status == 'low')
                                            <span class="status-badge" style="background: rgba(247,184,75,0.1); color: #f7b84b; border: 1px solid rgba(247,184,75,0.2);">
                                                <span class="dot" style="background: #f7b84b;"></span> LOW
                                            </span>
                                        @else
                                            <span class="status-badge ok">
                                                <span class="dot"></span> OK
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span style="font-size:0.8rem; color:var(--vz-text-muted); display:flex; align-items:center; gap:6px;">
                            <i class="ri-information-line"></i>
                            {{ $items->count() }} items — data saved to
                            <a href="{{ route('stock.history') }}" style="color:#405189; font-weight:700; text-decoration:none;">
                                <i class="ri-history-line" style="font-size:0.85rem;"></i> Audit Log
                            </a>
                            on submit
                        </span>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('stock.history') }}" class="btn-vz-outline" style="height:40px; padding:0 18px;">
                                <i class="ri-history-line"></i> View Audit Log
                            </a>
                            <button type="submit" class="btn-vz-primary">
                                <i class="ri-save-2-line"></i>
                                Submit Stock Check
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Quick Info Panel -->
    <div class="col-xl-4">
        <div class="vz-card h-100">
            <div class="vz-card-header">
                <h5 class="vz-card-title">
                    <span class="title-icon"><i class="ri-pie-chart-line"></i></span>
                    Stock Overview
                </h5>
            </div>
            <div class="vz-card-body">
                <!-- Low Stock Items List -->
                <div style="font-size:0.75rem; font-weight:700; color:var(--vz-text-muted); text-transform:uppercase; letter-spacing:0.8px; margin-bottom:14px;">
                    ⚠️ Needs Attention
                </div>
                @php $attentionItems = $items->whereIn('computed_status', ['low', 'critical']); @endphp
                @if($attentionItems->count())
                    @foreach($attentionItems->take(5) as $li)
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f0f2f5;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div style="width:8px; height:8px; border-radius:50%; background:{{ $li->computed_status == 'critical' ? '#f06548' : '#f7b84b' }}; flex-shrink:0;"></div>
                            <span style="font-size:0.85rem; font-weight:600; color:var(--vz-heading-color);">{{ $li->name }}</span>
                        </div>
                        <span class="status-badge" style="padding:3px 8px; font-size:0.7rem; color:{{ $li->computed_status == 'critical' ? '#f06548' : '#f7b84b' }}; background:{{ $li->computed_status == 'critical' ? 'rgba(240,101,72,0.1)' : 'rgba(247,184,75,0.1)' }};">
                            {{ $li->current_quantity }}/{{ $li->par_level }}
                        </span>
                    </div>
                    @endforeach
                    @if($attentionItems->count() > 5)
                    <div style="text-align:center; margin-top:12px; font-size:0.78rem; color:var(--vz-text-muted);">
                        +{{ $attentionItems->count() - 5 }} more items need check
                    </div>
                    @endif
                @else
                    <div class="empty-state" style="padding:30px 0;">
                        <i class="ri-checkbox-circle-line" style="font-size:2.5rem; color:#0ab39c; opacity:0.6;"></i>
                        <p style="color:#0ab39c; font-weight:600; margin-top:8px;">All stock levels are healthy!</p>
                    </div>
                @endif

                <div class="section-divider">
                    <div class="section-divider-line"></div>
                    <span class="section-divider-text">Expiry Alert</span>
                    <div class="section-divider-line"></div>
                </div>

                @php
                    $expiringItems = $items->filter(function($i) {
                        if (!$i->expiry_date) return false;
                        $expDate = \Carbon\Carbon::parse($i->expiry_date)->startOfDay();
                        $today   = \Carbon\Carbon::today();
                        if ($expDate->lt($today)) return false;               // already expired
                        $daysLeft = $today->diffInDays($expDate);             // days remaining
                        return $daysLeft <= 30;
                    });
                @endphp
                @if($expiringItems->count())
                    @foreach($expiringItems->take(3) as $ei)
                    <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f0f2f5;">
                        <span style="font-size:0.85rem; font-weight:600; color:var(--vz-heading-color);">{{ $ei->name }}</span>
                        <span class="expiry-pill"><i class="ri-calendar-close-line"></i> {{ \Carbon\Carbon::parse($ei->expiry_date)->diffForHumans() }}</span>
                    </div>
                    @endforeach
                @else
                    <div style="text-align:center; padding:16px 0; font-size:0.83rem; color:var(--vz-text-muted);">
                        <i class="ri-calendar-check-line" style="display:block; font-size:1.6rem; margin-bottom:6px;"></i>
                        No items expiring soon
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ===================== MANAGER INVENTORY CRUD ===================== -->
@if(in_array(auth()->user()->role, ['manager', 'admin']))
<div class="section-divider" style="margin: 36px 0 28px;">
    <div class="section-divider-line"></div>
    <span class="section-divider-text">🔐 Manager Controls — Inventory Items</span>
    <div class="section-divider-line"></div>
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="vz-card">
            <div class="vz-card-header">
                <h5 class="vz-card-title">
                    <span class="title-icon"><i class="ri-settings-3-line"></i></span>
                    Manage Inventory Items
                </h5>
                <button class="btn-vz-add"
                        data-bs-toggle="modal"
                        data-bs-target="#addStockModal">
                    <i class="ri-add-line"></i>
                    Add New Item
                </button>
            </div>

            <div class="vz-card-body" style="padding:0;">
                <div class="table-responsive">
                    <table class="vz-table">
                        <thead>
                            <tr>
                                <th style="padding-left:24px;">Item</th>
                                <th>Location</th>
                                <th>Par Level</th>
                                <th>Current Qty</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th style="text-align:center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td style="padding-left:24px;">
                                    <div class="item-name-cell">
                                        <div class="item-avatar">
                                            <!-- @php
                                                $emojis = ['🦷','💊','🩺','🧪','💉','🩹','🔬','🏥'];
                                                echo $emojis[$item->id % 8];
                                            @endphp -->
                                        </div>
                                        <div>
                                            <div class="item-name">{{ $item->name }}</div>
                                            <div class="item-id">ID #{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($item->surgery)
                                        <span class="status-badge" style="background:rgba(64,81,137,0.1); color:#405189;">
                                            <i class="ri-map-pin-2-line me-1"></i> {{ $item->surgery->name }}
                                        </span>
                                    @else
                                        <span class="status-badge" style="background:rgba(135,138,153,0.1); color:#878a99;">
                                            <i class="ri-home-4-line me-1"></i> Central
                                        </span>
                                    @endif
                                </td>
                                <td><span class="par-badge">{{ $item->par_level }}</span></td>
                                <td>
                                    <span style="font-weight:700; font-size:0.95rem; color:{{ $item->current_quantity <= $item->par_level ? '#f06548' : '#0ab39c' }};">
                                        {{ $item->current_quantity }}
                                    </span>
                                    <span style="font-size:0.75rem; color:var(--vz-text-muted); margin-left:2px;">units</span>
                                </td>
                                <td>
                                    @if($item->expiry_date)
                                        @php
                                            $expDate    = \Carbon\Carbon::parse($item->expiry_date)->startOfDay();
                                            $today      = \Carbon\Carbon::today();
                                            $isExpired  = $expDate->lt($today);                              // past midnight today
                                            $daysLeft   = $today->diffInDays($expDate);                     // days remaining
                                            $soonExpiry = !$isExpired && $daysLeft <= 30;
                                        @endphp
                                        <span class="expiry-pill" style="{{ $isExpired ? 'background:rgba(240,101,72,0.1); color:#f06548;' : ($soonExpiry ? 'background:rgba(247,184,75,0.1); color:#f7b84b;' : '') }}">
                                            <i class="ri-calendar-line"></i>
                                            {{ $expDate->format('d M Y') }}
                                            @if($isExpired) ⚠️ @elseif($soonExpiry) ⏳ @endif
                                        </span>
                                    @else
                                        <span style="color:var(--vz-text-muted); font-size:0.8rem;">— N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->computed_status == 'critical')
                                        <span class="status-badge" style="background: rgba(240,101,72,0.1); color: #f06548; border: 1px solid rgba(240,101,72,0.2);"><span class="dot" style="background: #f06548;"></span> Critical (Full)</span>
                                    @elseif($item->computed_status == 'low')
                                        <span class="status-badge" style="background: rgba(247,184,75,0.1); color: #f7b84b; border: 1px solid rgba(247,184,75,0.2);"><span class="dot" style="background: #f7b84b;"></span> Low Stock</span>
                                    @elseif($item->computed_status == 'expiring')
                                        <span class="status-badge" style="background: rgba(247,184,75,0.1); color: #f7b84b; border: 1px solid rgba(247,184,75,0.2);"><span class="dot" style="background: #f7b84b;"></span> Expiring</span>
                                    @else
                                        <span class="status-badge ok"><span class="dot"></span> OK</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <button class="btn-vz-act btn-vz-edit me-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editStockModal{{ $item->id }}" title="Edit">
                                            <i class="ri-edit-2-line"></i>
                                        </button>
                                        <form action="{{ route('stock.items.destroy', $item->id) }}" method="POST"
                                              class="d-inline" id="delete-form-stock-{{ $item->id }}">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn-vz-act btn-vz-delete" title="Delete"
                                                    onclick="confirmDelete('stock-{{ $item->id }}')">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- ===== EDIT MODAL ===== -->
                            <div class="modal fade" id="editStockModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ route('stock.items.update', $item->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="ri-edit-box-line me-2"></i>
                                                    Edit Stock Item
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="vz-form-label">Item Name</label>
                                                    <input type="text" name="name" class="vz-form-control" value="{{ $item->name }}" required placeholder="Enter item name">
                                                </div>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-6">
                                                        <label class="vz-form-label">Par Level</label>
                                                        <input type="number" name="par_level" class="vz-form-control" value="{{ $item->par_level }}" required min="0">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="vz-form-label">Current Quantity</label>
                                                        <input type="number" name="current_quantity" class="vz-form-control" value="{{ $item->current_quantity }}" required min="0">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="vz-form-label">Location / Surgery</label>
                                                    <select name="surgery_id" class="vz-form-control">
                                                        <option value="">— Central Stockroom —</option>
                                                        @foreach($surgeries as $s)
                                                            <option value="{{ $s->id }}" {{ $item->surgery_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="vz-form-label">Expiry Date <span style="color:var(--vz-text-muted); text-transform:none; font-weight:400;">(optional)</span></label>
                                                    <input type="date" name="expiry_date" class="vz-form-control" value="{{ $item->expiry_date }}">
                                                </div>
                                                <div class="mb-3 form-check">
                                                    <input type="checkbox" class="form-check-input" id="isFillItemEdit{{ $item->id }}" name="is_fill_item" value="1" {{ $item->is_fill_item ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="isFillItemEdit{{ $item->id }}" style="font-weight:600; font-size:14px; color:var(--vz-heading-color);">
                                                        Is this a fillable container? <br><small style="font-weight:400; color:var(--vz-text-muted);">Check this if it's a sharps bin or waste container (Critical Alert at 75% full).</small>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn-vz-outline" data-bs-dismiss="modal">
                                                    <i class="ri-close-line"></i> Cancel
                                                </button>
                                                <button type="submit" class="btn-vz-primary">
                                                    <i class="ri-save-line"></i> Save Changes
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== ADD MODAL ===== -->
<div class="modal fade" id="addStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('stock.items.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ri-add-circle-line me-2"></i>
                        Add New Stock Item
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="vz-form-label">Item Name</label>
                        <input type="text" name="name" class="vz-form-control" required placeholder="e.g. Dental Gloves, Syringes...">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="vz-form-label">Par Level</label>
                            <input type="number" name="par_level" class="vz-form-control" required min="0" value="0" placeholder="Minimum qty">
                        </div>
                        <div class="col-6">
                            <label class="vz-form-label">Current Quantity</label>
                            <input type="number" name="current_quantity" class="vz-form-control" required min="0" value="0" placeholder="Qty in hand">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="vz-form-label">Location / Surgery</label>
                        <select name="surgery_id" class="vz-form-control">
                            <option value="">— Central Stockroom —</option>
                            @foreach($surgeries as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="vz-form-label">Expiry Date <span style="color:var(--vz-text-muted); text-transform:none; font-weight:400;">(optional)</span></label>
                        <input type="date" name="expiry_date" class="vz-form-control">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="isFillItemAdd" name="is_fill_item" value="1">
                        <label class="form-check-label" for="isFillItemAdd" style="font-weight:600; font-size:14px; color:var(--vz-heading-color);">
                            Is this a fillable container? <br><small style="font-weight:400; color:var(--vz-text-muted);">Check this if it's a sharps bin or waste container (Critical Alert at 75% full).</small>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-vz-outline" data-bs-dismiss="modal">
                        <i class="ri-close-line"></i> Cancel
                    </button>
                    <button type="submit" class="btn-vz-primary">
                        <i class="ri-add-line"></i> Add Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
function confirmDelete(id) {
    Swal.fire({
        title: "Delete Item?",
        text: "This action cannot be undone!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#f06548",
        cancelButtonColor: "#878a99",
        confirmButtonText: "Yes, delete it!",
        cancelButtonText: "Cancel",
        borderRadius: "16px",
        customClass: {
            popup: 'rounded-3',
            confirmButton: 'px-4 py-2 rounded-pill',
            cancelButton: 'px-4 py-2 rounded-pill',
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>

@endsection