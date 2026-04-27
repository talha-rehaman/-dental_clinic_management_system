@extends('layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

    /* ══════════════════════════════════════════
       VELZONE CSS VARIABLES
    ══════════════════════════════════════════ */
    :root {
        --vz-primary:       #405189;
        --vz-primary-rgb:   64,81,137;
        --vz-teal:          #0ab39c;
        --vz-teal-rgb:      10,179,156;
        --vz-yellow:        #f7b84b;
        --vz-yellow-rgb:    247,184,75;
        --vz-red:           #f06548;
        --vz-red-rgb:       240,101,72;
        --vz-card-bg:       #ffffff;
        --vz-border:        #e9ebec;
        --vz-body-bg:       #f3f3f9;
        --vz-text:          #212529;
        --vz-muted:         #878a99;
        --vz-light:         #f3f6f9;
        --shadow-card:      0 1px 2px rgba(56,65,74,.15);
        --shadow-md:        0 4px 24px rgba(56,65,74,.10);
        --font:             'Plus Jakarta Sans', sans-serif;
    }

    /* ══════════════════════════════════════════
       BASE SCOPE
    ══════════════════════════════════════════ */
    .vz-wrap, .vz-wrap * {
        font-family: var(--font);
        box-sizing: border-box;
    }

    .vz-wrap {
        background: var(--vz-body-bg);
        min-height: 100vh;
    }

    /* ══════════════════════════════════════════
       PAGE HEADER  (Velzone style)
    ══════════════════════════════════════════ */
    .vz-page-title {
        margin-bottom: 24px;
    }
    .vz-page-title h4 {
        font-size: 18px;
        font-weight: 700;
        color: var(--vz-text);
        margin: 0 0 4px;
    }
    .vz-page-title p {
        font-size: 13px;
        color: var(--vz-muted);
        margin: 0;
    }

    /* ══════════════════════════════════════════
       STAT WIDGETS  (exact Velzone card style)
    ══════════════════════════════════════════ */
    .vz-widgets {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .vz-widget {
        background: var(--vz-card-bg);
        border: 1px solid var(--vz-border);
        border-radius: 8px;
        box-shadow: var(--shadow-card);
        padding: 20px 20px 16px;
        position: relative;
        overflow: hidden;
        transition: box-shadow .2s;
    }
    .vz-widget:hover { box-shadow: var(--shadow-md); }

    /* Velzone colored top border */
    .vz-widget::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
    }
    .vz-widget.primary::before { background: var(--vz-primary); }
    .vz-widget.teal::before    { background: var(--vz-teal); }
    .vz-widget.yellow::before  { background: var(--vz-yellow); }

    /* Top row: number + icon */
    .vz-widget-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 4px;
    }

    .vz-widget-num {
        font-size: 32px;
        font-weight: 700;
        color: var(--vz-text);
        line-height: 1;
        letter-spacing: -0.5px;
    }
    .vz-widget-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--vz-muted);
        margin-top: 5px;
    }

    /* Icon box — Velzone soft bg */
    .vz-widget-icon {
        width: 40px; height: 40px;
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .vz-widget.primary .vz-widget-icon { background: rgba(var(--vz-primary-rgb),.10); color: var(--vz-primary); }
    .vz-widget.teal    .vz-widget-icon { background: rgba(var(--vz-teal-rgb),.10);    color: var(--vz-teal); }
    .vz-widget.yellow  .vz-widget-icon { background: rgba(var(--vz-yellow-rgb),.10);  color: var(--vz-yellow); }

    /* Mini badge (Today / 20% done / 80% remaining) */
    .vz-widget-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin: 10px 0 14px;
    }
    .vz-widget.primary .vz-widget-badge { background: rgba(var(--vz-primary-rgb),.08); color: var(--vz-primary); }
    .vz-widget.teal    .vz-widget-badge { background: rgba(var(--vz-teal-rgb),.10);    color: var(--vz-teal); }
    .vz-widget.yellow  .vz-widget-badge { background: rgba(var(--vz-yellow-rgb),.10);  color: var(--vz-yellow); }

    /* Progress area */
    .vz-widget-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11.5px;
        color: var(--vz-muted);
        font-weight: 500;
        margin-bottom: 7px;
    }
    .vz-progress-track {
        height: 4px;
        background: #eaeaea;
        border-radius: 10px;
        overflow: hidden;
    }
    .vz-progress-fill {
        height: 100%;
        border-radius: 10px;
    }
    .vz-widget.primary .vz-progress-fill { background: var(--vz-primary); }
    .vz-widget.teal    .vz-progress-fill { background: var(--vz-teal); }
    .vz-widget.yellow  .vz-progress-fill { background: var(--vz-yellow); }

    /* ══════════════════════════════════════════
       TABLE CARD  (Velzone panel)
    ══════════════════════════════════════════ */
    .vz-card {
        background: var(--vz-card-bg);
        border: 1px solid var(--vz-border);
        border-radius: 8px;
        box-shadow: var(--shadow-card);
        overflow: hidden;
    }

    /* Card toolbar */
    .vz-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-bottom: 1px solid var(--vz-border);
        flex-wrap: wrap;
        gap: 10px;
    }
    .vz-card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: var(--vz-text);
    }
    .vz-card-title i { color: var(--vz-teal); font-size: 16px; }
    .vz-entry-badge {
        background: rgba(var(--vz-primary-rgb),.08);
        color: var(--vz-primary);
        border: 1px solid rgba(var(--vz-primary-rgb),.15);
        border-radius: 20px;
        padding: 2px 10px;
        font-size: 11px;
        font-weight: 700;
    }

    /* ══════════════════════════════════════════
       TABLE
    ══════════════════════════════════════════ */
    .vz-table { width: 100%; border-collapse: collapse; }

    .vz-table thead tr { background: var(--vz-light); }
    .vz-table th {
        padding: 12px 18px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--vz-muted);
        text-align: left;
        border-bottom: 1px solid var(--vz-border);
        white-space: nowrap;
    }
    .vz-table td {
        padding: 14px 18px;
        font-size: 13px;
        color: var(--vz-text);
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    .vz-table tr:last-child td { border-bottom: none; }
    .vz-table tbody tr:hover td { background: #fafbff; }

    /* Row # */
    .vz-num {
        font-size: 12px;
        color: var(--vz-muted);
        font-weight: 600;
        width: 28px;
        text-align: center;
    }

    /* Date cell */
    .vz-date-main {
        font-weight: 600;
        color: var(--vz-text);
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
    }
    .vz-date-main i { color: var(--vz-muted); font-size: 13px; }
    .vz-date-sub {
        font-size: 11px;
        color: var(--vz-muted);
        padding-left: 18px;
        margin-top: 2px;
    }

    /* Item */
    .vz-item { font-weight: 600; color: var(--vz-text); }

    /* Checker */
    .vz-checker { display: flex; align-items: center; gap: 8px; }
    .vz-avatar {
        width: 28px; height: 28px;
        border-radius: 50%;
        background: #e6f1fb;
        color: #185fa5;
        display: flex; align-items: center; justify-content: center;
        font-size: 10px; font-weight: 700;
        flex-shrink: 0;
    }

    /* Quantity */
    .vz-qty { font-size: 15px; font-weight: 700; color: var(--vz-text); }

    /* Status badges — Velzone style */
    .vz-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 11px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .vz-badge i { font-size: 12px; }
    .vz-badge.ok       { background: rgba(var(--vz-teal-rgb),.10);    color: var(--vz-teal); }
    .vz-badge.low      { background: rgba(var(--vz-yellow-rgb),.12);  color: var(--vz-yellow); }
    .vz-badge.critical { background: rgba(var(--vz-red-rgb),.10);     color: var(--vz-red); }

    /* ══════════════════════════════════════════
       EMPTY STATE
    ══════════════════════════════════════════ */
    .vz-empty { padding: 60px 20px; text-align: center; color: var(--vz-muted); }
    .vz-empty i { font-size: 38px; display: block; margin-bottom: 12px; }
    .vz-empty h5 { font-size: 16px; font-weight: 700; color: var(--vz-text); margin: 0 0 6px; }
    .vz-empty p  { font-size: 13px; margin: 0; }

    /* ══════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════ */
    @media (max-width: 768px) {
        .vz-wrap { padding: 16px 12px 40px; }
        .vz-widgets { grid-template-columns: 1fr; }
    }
</style>

<div class="vz-wrap">

    {{-- ── PAGE HEADER ── --}}
    <div class="vz-page-title">
        <h4><i class="ri-history-line" style="color:var(--vz-primary);margin-right:6px;"></i>Stock Check Logs</h4>
        <p>Track and review all stock check completions across the system</p>
    </div>

    {{-- ── STAT WIDGETS ── --}}
    @php
        $total    = $logs->count();
        $okCount  = $logs->where('status', 'ok')->count();
        $flagged  = $logs->whereIn('status', ['low', 'critical'])->count();
        $okPct    = $total > 0 ? round(($okCount  / $total) * 100) : 0;
        $flagPct  = $total > 0 ? round(($flagged  / $total) * 100) : 0;
    @endphp

    {{-- ── FLASH SUCCESS BANNER ── --}}
    @if(session('success'))
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;
                background:rgba(10,179,156,0.08); border:1px solid rgba(10,179,156,0.25);
                border-left:4px solid #0ab39c; border-radius:10px; padding:14px 20px;
                margin-bottom:20px;">
        <span style="display:flex; align-items:center; gap:10px; color:#0ab39c; font-weight:600; font-size:0.9rem;">
            <i class="ri-checkbox-circle-fill" style="font-size:1.15rem;"></i>
            {{ session('success') }}
        </span>
        <a href="{{ route('stock.index') }}" style="display:inline-flex; align-items:center; gap:5px;
           color:#405189; font-size:0.8rem; font-weight:700; text-decoration:none;">
            <i class="ri-arrow-left-line"></i> Back to Stock Check
        </a>
    </div>
    @endif

    {{-- ── TABLE CARD ── --}}
    <div class="vz-card">

        @if($logs->count() > 0)

        <div class="vz-card-header">
            <div class="vz-card-title">
                <i class="ri-history-line"></i>
                Audit Records
            </div>
            <span class="vz-entry-badge">{{ $total }} entries</span>
        </div>

        <div class="table-responsive">
            <table class="vz-table">
                <thead>
                    <tr>
                        <th style="width:36px;">#</th>
                        <th>Date &amp; Time</th>
                        <th>Item</th>
                        <th>Checked By</th>
                        <th>Action</th>
                        <th>Prev Qty → New Qty</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $index => $log)
                    <tr>
                        <td class="vz-num">{{ $index + 1 }}</td>

                        <td>
                            <div class="vz-date-main">
                                <i class="ri-calendar-event-line"></i>
                                {{ \Carbon\Carbon::parse($log->created_at)->format('d M Y') }}
                            </div>
                            <div class="vz-date-sub">{{ \Carbon\Carbon::parse($log->created_at)->format('H:i') }} hrs</div>
                        </td>

                        <td>
                            {{-- Use item_name snapshot first (survives deletion) --}}
                            <span class="vz-item">{{ $log->item_name ?? ($log->item ? $log->item->name : 'Deleted Item') }}</span>
                        </td>

                        <td>
                            @if($log->checker)
                                <div class="vz-checker">
                                    <div class="vz-avatar">{{ substr($log->checker->name, 0, 1) }}</div>
                                    {{ $log->checker->name }}
                                </div>
                            @else
                                <span style="color:var(--vz-muted);">—</span>
                            @endif
                        </td>

                        {{-- Action / Log Type badge --}}
                        <td>
                            @if(($log->log_type ?? '') === 'manager_update')
                                <span class="vz-badge" style="background:rgba(64,81,137,.10); color:#405189;">
                                    <i class="ri-edit-2-line"></i> Manager Update
                                </span>
                            @elseif(($log->log_type ?? '') === 'item_created')
                                <span class="vz-badge" style="background:rgba(10,179,156,.10); color:#0ab39c;">
                                    <i class="ri-add-circle-line"></i> Item Created
                                </span>
                            @else
                                <span class="vz-badge" style="background:rgba(247,184,75,.10); color:#c59000;">
                                    <i class="ri-bar-chart-line"></i> Stock Check
                                </span>
                            @endif
                        </td>

                        {{-- Previous → New quantity --}}
                        <td>
                            @if($log->previous_quantity !== null)
                                <span style="font-size:13px; color:var(--vz-muted); font-weight:600;">{{ $log->previous_quantity }}</span>
                                <span style="color:var(--vz-muted); margin:0 4px;">→</span>
                                <span class="vz-qty" style="color: {{ $log->quantity_counted > $log->previous_quantity ? '#0ab39c' : ($log->quantity_counted < $log->previous_quantity ? '#f06548' : 'var(--vz-text)') }}">
                                    {{ $log->quantity_counted }}
                                </span>
                                @if($log->quantity_counted > $log->previous_quantity)
                                    <i class="ri-arrow-up-s-line" style="color:#0ab39c; font-size:14px;"></i>
                                @elseif($log->quantity_counted < $log->previous_quantity)
                                    <i class="ri-arrow-down-s-line" style="color:#f06548; font-size:14px;"></i>
                                @endif
                            @else
                                <span style="color:var(--vz-muted); font-size:12px;">—</span>
                                <span style="margin:0 4px; color:var(--vz-muted);">→</span>
                                <span class="vz-qty">{{ $log->quantity_counted }}</span>
                            @endif
                        </td>

                        <td>
                            @if($log->status == 'low')
                                <span class="vz-badge low"><i class="ri-time-line"></i> Low</span>
                            @elseif($log->status == 'critical')
                                <span class="vz-badge critical"><i class="ri-alert-line"></i> Critical</span>
                            @elseif($log->status == 'expiring')
                                <span class="vz-badge" style="background:rgba(240,101,72,.10); color:#f06548;">
                                    <i class="ri-calendar-close-line"></i> Expiring
                                </span>
                            @else
                                <span class="vz-badge ok"><i class="ri-checkbox-circle-line"></i> OK</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @else

        <div class="vz-empty">
            <i class="ri-database-2-line"></i>
            <h5>No Logs Found</h5>
            <p>Stock counts have not been submitted yet.</p>
        </div>

        @endif

    </div>{{-- /.vz-card --}}

</div>{{-- /.vz-wrap --}}

@endsection
