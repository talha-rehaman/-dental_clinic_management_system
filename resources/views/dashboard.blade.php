@extends('layouts.app')

@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --ef-primary: #0ab69b;
            --ef-primary-lt: rgba(10, 182, 155, .10);
            --ef-accent: #4f8ef7;
            --ef-heading: #0d1b2a;
            --ef-body: #4a5568;
            --ef-muted: #8fa3bc;
            --ef-border: #e8edf4;
            --ef-bg: #f0f4f8;
            --ef-white: #ffffff;
            --ef-radius: 16px;
            --ef-radius-sm: 10px;
        }

        body,
        .page-content {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }

        /* ══════════════════════════════════════
                           PAGE HEADER
                        ══════════════════════════════════════ */
        .ef-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
            padding: 22px 28px;
            background: var(--ef-white);
            border-radius: var(--ef-radius);
            border: 1px solid var(--ef-border);
            box-shadow: 0 2px 12px rgba(13, 27, 42, .05);
        }

        .ef-page-header-left {}

        .ef-page-greeting {
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--ef-primary);
            margin-bottom: 4px;
        }

        .ef-page-title {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--ef-heading);
            letter-spacing: -.3px;
            margin: 0;
            line-height: 1.2;
        }

        .ef-page-subtitle {
            font-size: .83rem;
            color: var(--ef-muted);
            margin: 4px 0 0;
        }

        .ef-breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
            font-size: .78rem;
        }

        .ef-breadcrumb li {
            color: var(--ef-muted);
        }

        .ef-breadcrumb li a {
            color: var(--ef-muted);
            text-decoration: none;
        }

        .ef-breadcrumb li a:hover {
            color: var(--ef-primary);
        }

        .ef-breadcrumb li.active {
            color: var(--ef-heading);
            font-weight: 600;
        }

        .ef-breadcrumb-sep {
            color: var(--ef-border);
        }

        /* ══════════════════════════════════════
                           STAT CARDS
                        ══════════════════════════════════════ */
        .ef-stat-card {
            background: var(--ef-white);
            border-radius: var(--ef-radius);
            border: 1px solid var(--ef-border);
            padding: 22px 24px;
            position: relative;
            overflow: hidden;
            transition: transform .2s ease, box-shadow .2s ease;
            box-shadow: 0 2px 12px rgba(13, 27, 42, .04);
            height: 100%;
        }

        .ef-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(13, 27, 42, .09);
        }

        /* accent left bar */
        .ef-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            border-radius: 4px 0 0 4px;
        }

        .ef-stat-card.green::before {
            background: linear-gradient(180deg, #0ab69b, #06d6a0);
        }

        .ef-stat-card.blue::before {
            background: linear-gradient(180deg, #4f8ef7, #818cf8);
        }

        .ef-stat-card.orange::before {
            background: linear-gradient(180deg, #f59e0b, #f97316);
        }

        .ef-stat-card.purple::before {
            background: linear-gradient(180deg, #8b5cf6, #a78bfa);
        }

        /* subtle bg shape */
        .ef-stat-card::after {
            content: '';
            position: absolute;
            right: -20px;
            top: -20px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            opacity: .045;
        }

        .ef-stat-card.green::after {
            background: #0ab69b;
        }

        .ef-stat-card.blue::after {
            background: #4f8ef7;
        }

        .ef-stat-card.orange::after {
            background: #f59e0b;
        }

        .ef-stat-card.purple::after {
            background: #8b5cf6;
        }

        .ef-stat-label {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: var(--ef-muted);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .ef-stat-label i {
            font-size: .95rem;
        }

        .ef-stat-label.green i {
            color: #0ab69b;
        }

        .ef-stat-label.blue i {
            color: #4f8ef7;
        }

        .ef-stat-label.orange i {
            color: #f59e0b;
        }

        .ef-stat-label.purple i {
            color: #8b5cf6;
        }

        .ef-stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--ef-heading);
            letter-spacing: -.5px;
            line-height: 1;
            margin-bottom: 6px;
        }

        .ef-stat-value span.sep {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--ef-muted);
            margin: 0 3px;
        }

        .ef-stat-value sup {
            font-size: .95rem;
            font-weight: 700;
            vertical-align: super;
        }

        .ef-stat-meta {
            font-size: .78rem;
            color: var(--ef-muted);
            margin: 0;
        }

        .ef-stat-meta strong {
            color: var(--ef-heading);
            font-weight: 600;
        }

        /* progress bar inside card */
        .ef-stat-progress {
            margin-top: 14px;
        }

        .ef-stat-progress-track {
            height: 5px;
            background: var(--ef-bg);
            border-radius: 99px;
            overflow: hidden;
        }

        .ef-stat-progress-fill {
            height: 100%;
            border-radius: 99px;
            transition: width .6s ease;
        }

        .ef-stat-progress-fill.green {
            background: linear-gradient(90deg, #0ab69b, #06d6a0);
        }

        .ef-stat-progress-fill.blue {
            background: linear-gradient(90deg, #4f8ef7, #818cf8);
        }

        .ef-stat-progress-fill.orange {
            background: linear-gradient(90deg, #f59e0b, #f97316);
        }

        .ef-stat-progress-fill.purple {
            background: linear-gradient(90deg, #8b5cf6, #a78bfa);
        }

        /* ══════════════════════════════════════
                           ALERT BANNER
                        ══════════════════════════════════════ */
        .ef-alert-danger {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            background: linear-gradient(135deg, #fff1f2, #fff5f5);
            border: 1.5px solid #fecaca;
            border-left: 5px solid #ef4444;
            border-radius: var(--ef-radius-sm);
            padding: 16px 20px;
            margin-bottom: 24px;
        }

        .ef-alert-danger-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            background: #fef2f2;
            border: 1.5px solid #fecaca;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ef-alert-danger-icon i {
            color: #ef4444;
            font-size: 1.2rem;
        }

        .ef-alert-danger-body {}

        .ef-alert-danger-title {
            font-size: .85rem;
            font-weight: 700;
            color: #b91c1c;
            margin: 0 0 3px;
        }

        .ef-alert-danger-text {
            font-size: .82rem;
            color: #dc2626;
            margin: 0;
        }

        /* ══════════════════════════════════════
                           SECTION CARDS (table cards)
                        ══════════════════════════════════════ */
        .ef-card {
            background: var(--ef-white);
            border: 1px solid var(--ef-border);
            border-radius: var(--ef-radius);
            box-shadow: 0 2px 12px rgba(13, 27, 42, .04);
            overflow: hidden;
            height: 100%;
        }

        .ef-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            border-bottom: 1px solid var(--ef-border);
            background: #fafbfd;
        }

        .ef-card-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ef-card-header-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ef-card-header-icon.teal {
            background: var(--ef-primary-lt);
        }

        .ef-card-header-icon.blue {
            background: rgba(79, 142, 247, .1);
        }

        .ef-card-header-icon.teal i {
            color: var(--ef-primary);
            font-size: 1rem;
        }

        .ef-card-header-icon.blue i {
            color: #4f8ef7;
            font-size: 1rem;
        }

        .ef-card-title {
            font-size: .95rem;
            font-weight: 700;
            color: var(--ef-heading);
            margin: 0;
            letter-spacing: -.1px;
        }

        .ef-card-subtitle {
            font-size: .73rem;
            color: var(--ef-muted);
            margin: 0;
        }

        .ef-btn-sm {
            padding: 6px 14px;
            font-size: .75rem;
            font-weight: 600;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: filter .18s, transform .15s;
        }

        .ef-btn-sm.teal {
            background: var(--ef-primary-lt);
            color: var(--ef-primary);
        }

        .ef-btn-sm.teal:hover {
            filter: brightness(.92);
            transform: translateY(-1px);
        }

        /* ── Table ── */
        .ef-table-wrap {
            overflow-x: auto;
        }

        .ef-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .84rem;
        }

        .ef-table thead th {
            padding: 11px 16px;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .55px;
            text-transform: uppercase;
            color: var(--ef-muted);
            background: #fafbfd;
            border-bottom: 1px solid var(--ef-border);
            white-space: nowrap;
        }

        .ef-table tbody td {
            padding: 13px 16px;
            color: var(--ef-body);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            white-space: nowrap;
        }

        .ef-table tbody tr:last-child td {
            border-bottom: none;
        }

        .ef-table tbody tr:hover td {
            background: #f8fafc;
        }

        .ef-table .cell-primary {
            font-weight: 600;
            color: var(--ef-heading);
            font-size: .87rem;
        }

        .ef-table .cell-muted {
            font-size: .78rem;
            color: var(--ef-muted);
            margin-top: 2px;
        }

        /* Badges */
        .ef-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 99px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .2px;
        }

        .ef-badge i {
            font-size: .75rem;
        }

        .ef-badge.success {
            background: rgba(10, 182, 155, .10);
            color: #0ab69b;
        }

        .ef-badge.danger {
            background: rgba(239, 68, 68, .10);
            color: #ef4444;
        }

        .ef-badge.warning {
            background: rgba(245, 158, 11, .10);
            color: #d97706;
        }

        /* Update btn */
        .ef-update-btn {
            padding: 5px 12px;
            font-size: .73rem;
            font-weight: 600;
            border-radius: 7px;
            background: #f1f5f9;
            color: var(--ef-body);
            border: 1px solid var(--ef-border);
            text-decoration: none;
            transition: background .18s, color .18s;
            white-space: nowrap;
        }

        .ef-update-btn:hover {
            background: var(--ef-primary-lt);
            color: var(--ef-primary);
            border-color: rgba(10, 182, 155, .3);
        }

        /* Empty state */
        .ef-empty {
            text-align: center;
            padding: 36px 20px;
            color: var(--ef-muted);
            font-size: .85rem;
        }

        .ef-empty i {
            font-size: 2rem;
            display: block;
            margin-bottom: 10px;
            opacity: .4;
        }

        /* Rota row */
        .ef-rota-avatar {
            width: 34px;
            height: 34px;
            border-radius: 99px;
            background: linear-gradient(135deg, var(--ef-primary), var(--ef-accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .78rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .ef-rota-name {
            font-size: .87rem;
            font-weight: 600;
            color: var(--ef-heading);
            margin: 0;
        }

        .ef-rota-role {
            font-size: .73rem;
            color: var(--ef-muted);
            margin: 0;
        }

        .ef-rota-surgery {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(79, 142, 247, .08);
            color: #4f8ef7;
            padding: 4px 10px;
            border-radius: 7px;
            font-size: .73rem;
            font-weight: 600;
        }

        /* ── Responsive tweaks ── */
        @media (max-width: 576px) {
            .ef-page-header {
                padding: 16px 18px;
            }

            .ef-page-title {
                font-size: 1.2rem;
            }

            .ef-stat-value {
                font-size: 1.6rem;
            }
        }
    </style>

    {{-- ══════════════════════════════════════
    PAGE HEADER
    ══════════════════════════════════════ --}}
    <div class="ef-page-header">
        <div class="ef-page-header-left">
            <p class="ef-page-greeting">Good
                {{ now()->hour < 12 ? 'Morning' : (now()->hour < 17 ? 'Afternoon' : 'Evening') }},
                {{ auth()->user()->name ?? 'Manager' }} 👋
            </p>
            <h1 class="ef-page-title"> {{ ucfirst(auth()->user()->role ?? 'Manager') }} Dashboard</h1>
            <p class="ef-page-subtitle">Here's what's happening across your surgeries today.</p>
        </div>

        <div style="display: flex; gap: 15px; align-items: center;">
            @if(in_array(auth()->user()->role, ['manager', 'admin']))
            <button onclick="document.getElementById('cqcReportModal').style.display='flex'" class="ef-btn-sm teal"
                style="font-size: 0.85rem; padding: 10px 18px;">
                <i class="bx bx-file"></i> Generate Efficiency Report
            </button>
            @endif
            <ol class="ef-breadcrumb" style="margin-top: 0;">
                <li><a href="javascript:void(0);">Dashboards</a></li>
                <li class="ef-breadcrumb-sep">›</li>
                <li class="active">Manager</li>
            </ol>
        </div>
    </div>

    @if(!in_array(auth()->user()->role, ['manager', 'admin']))
        @if($myAssignment)
            {{-- ✅ Staff has a published assignment today --}}
            <div
                style="background: linear-gradient(135deg, #0ab69b, #008770); color: white; padding: 18px 24px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; box-shadow: 0 4px 15px rgba(10, 182, 155, 0.25);">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div
                        style="background: rgba(255,255,255,0.2); width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">
                        <i class="bx bx-map-pin"></i>
                    </div>
                    <div>
                        <h5
                            style="margin: 0; font-size: 1rem; font-weight: 700; letter-spacing: -0.2px; opacity: 0.85; text-transform: uppercase; font-size: 0.72rem;">
                            Today's Surgery Assignment</h5>
                        <p style="margin: 3px 0 0; font-size: 1rem; font-weight: 700;">
                            {{ $myAssignment->surgery->name ?? 'Unknown Surgery' }}
                        </p>
                        @if(count($myCoworkers) > 0)
                            <p style="margin: 2px 0 0; font-size: 0.82rem; opacity: 0.85;">
                                Working with: <strong>{{ implode(', ', $myCoworkers) }}</strong>
                            </p>
                        @endif
                    </div>
                </div>
                <div
                    style="background: rgba(255,255,255,0.18); padding: 8px 18px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.3px; border: 1px solid rgba(255,255,255,0.25);">
                    📅 {{ now()->format('l, d M Y') }}
                </div>
            </div>
        @else
            {{-- ⚠️ Staff logged in but no published assignment for today --}}
            <div
                style="background: linear-gradient(135deg, #fffbeb, #fef3c7); border: 1.5px solid #fcd34d; border-left: 5px solid #f59e0b; border-radius: 12px; padding: 16px 22px; margin-bottom: 24px; display: flex; align-items: center; gap: 14px;">
                <div
                    style="width: 40px; height: 40px; border-radius: 50%; background: rgba(245,158,11,0.15); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="bx bx-calendar-exclamation" style="color: #d97706; font-size: 1.3rem;"></i>
                </div>
                <div>
                    <p style="margin: 0; font-weight: 700; color: #92400e; font-size: 0.9rem;">No Surgery Assignment Yet</p>
                    <p style="margin: 3px 0 0; font-size: 0.8rem; color: #b45309;">Your rota for today hasn't been published yet.
                        Check back later or contact your manager.</p>
                </div>
            </div>
        @endif
    @endif

    {{-- ══════════════════════════════════════
    STAT WIDGETS
    ══════════════════════════════════════ --}}
    <div class="row g-4 mb-4">

        {{-- Tasks Completed --}}
        <div class="{{ auth()->user()->role === 'receptionist' ? 'col-md-12' : 'col-xl-3 col-md-6' }}">
            @php
                $taskPct = $totalTasksCount > 0 ? round(($completedTasksCount / $totalTasksCount) * 100) : 0;
            @endphp

            <div class="ef-stat-card green">
                <div class="ef-stat-label green">
                    <i class="bx bx-check-double"></i> Tasks Completed Today
                </div>
                <div class="ef-stat-value">
                    <span class="counter-value" data-target="{{ $completedTasksCount }}">0</span>
                    <span class="sep">/</span>{{ $totalTasksCount }}
                </div>
                <div class="ef-stat-progress">
                    <div class="ef-stat-progress-track">
                        <div class="ef-stat-progress-fill green" style="width: {{ $taskPct }}%"></div>
                    </div>
                </div>
                <p class="ef-stat-meta mt-2">
                    <strong>{{ $completedTasksCount }}</strong> complete.
                    <strong style="color: #ef4444;">{{ $overdueTasksCount }}</strong> overdue.
                </p>
            </div>
        </div>

        @if(auth()->user()->role !== 'receptionist')
            {{-- Compliance Score --}}
            <div class="col-xl-3 col-md-6">
                <div class="ef-stat-card blue">
                    <div class="ef-stat-label blue">
                        <i class="bx bx-shield-quarter"></i> Compliance Score
                    </div>
                    <div class="ef-stat-value">
                        <span class="counter-value" data-target="{{ $complianceScore }}">0</span><sup>%</sup>
                    </div>
                    <div class="ef-stat-progress">
                        <div class="ef-stat-progress-track">
                            <div class="ef-stat-progress-fill blue" style="width: {{ $complianceScore }}%"></div>
                        </div>
                    </div>
                    <div class="ef-stat-meta mt-2" style="font-size: 0.70rem; line-height: 1.4;">
                        Safe: <strong style="color:#0ab69b">{{ $cqcSafeScore }}%</strong> |
                        Effective: <strong
                            style="color:#{{ $cqcEffectiveScore >= 80 ? '0ab69b' : 'f59e0b' }}">{{ $cqcEffectiveScore }}%</strong>
                        |
                        Well-led: <strong style="color:#0ab69b">{{ $cqcWellLedScore }}%</strong>
                    </div>
                </div>
            </div>
        @endif
        @if(auth()->user()->role !== 'receptionist')

            {{-- Low Stock --}}
            <div class="col-xl-3 col-md-6">
                <div class="ef-stat-card orange">
                    <div class="ef-stat-label orange">
                        <i class="bx bx-box"></i> Low Stock Alerts
                    </div>
                    <div class="ef-stat-value">
                        <span class="counter-value" data-target="{{ $lowStockItems->count() }}">0</span>
                    </div>
                    <div class="ef-stat-progress">
                        <div class="ef-stat-progress-track">
                            <div class="ef-stat-progress-fill orange"
                                style="width: {{ min($lowStockItems->count() * 10, 100) }}%"></div>
                        </div>
                    </div>
                    <p class="ef-stat-meta mt-2">
                        @if($lowStockItems->count() == 0)
                            <strong style="color:#0ab69b">All stock levels OK</strong>
                        @else
                            <strong style="color:#ef4444">{{ $lowStockItems->count() }} item(s) need restocking</strong>
                        @endif
                    </p>
                </div>
            </div>
        @endif
        @if(auth()->user()->role !== 'receptionist')

            {{-- Staff On Duty --}}
            <div class="col-xl-3 col-md-6">
                <div class="ef-stat-card purple">
                    <div class="ef-stat-label purple">
                        <i class="bx bx-user-circle"></i> Staff On Duty
                    </div>
                    <div class="ef-stat-value">
                        <span class="counter-value" data-target="{{ $todayRota->count() }}">0</span>
                    </div>
                    <div class="ef-stat-progress">
                        <div class="ef-stat-progress-track">
                            <div class="ef-stat-progress-fill purple" style="width: {{ min($todayRota->count() * 10, 100) }}%">
                            </div>
                        </div>
                    </div>
                    <p class="ef-stat-meta mt-2">
                        <strong>{{ $todayRota->count() }}</strong>
                        {{ Str::plural('staff member', $todayRota->count()) }} active today
                    </p>
                </div>
            </div>
        @endif

    </div>

    {{-- ══════════════════════════════════════
    LIVE ALERT BANNERS
    ══════════════════════════════════════ --}}
    @foreach($overdueTasks as $overdueTask)
        <div class="ef-alert-danger mb-3"
            style="background: linear-gradient(135deg, #fff1f2, #fff5f5); border-left: 5px solid #ef4444; padding: 12px 20px;">
            <div class="ef-alert-danger-body">
                <p class="ef-alert-danger-title" style="margin: 0; font-size: 1rem; color: #b91c1c;">
                    <strong>URGENT:</strong> Task '{{ $overdueTask->template->title }}' is overdue in
                    {{ $overdueTask->surgery->name }}
                </p>
            </div>
        </div>
    @endforeach

    @if($lowStockItems->count() > 0)
        <div class="ef-alert-danger mb-4">
            <div class="ef-alert-danger-icon">
                <i class="bx bx-error-alt"></i>
            </div>
            <div class="ef-alert-danger-body">
                <p class="ef-alert-danger-title">⚠ Critical Stock Alert</p>
                <p class="ef-alert-danger-text">
                    {{ $lowStockItems->count() }} stock {{ Str::plural('item', $lowStockItems->count()) }}
                    {{ $lowStockItems->count() == 1 ? 'is' : 'are' }} critically low or empty.
                    Please check the Stock Management module immediately.
                </p>
            </div>
        </div>
    @endif

    {{-- ══════════════════════════════════════
    SURGERY GRID
    ══════════════════════════════════════ --}}

    @if(in_array(auth()->user()->role, ['manager', 'admin']))
        <h5 class="mb-3" style="font-weight: 700; color: var(--ef-heading);">Surgery Grid</h5>
        <div class="row g-3 mb-4">
            @foreach($surgeries as $surgery)
                <div class="col-xl mb-2">
                    <div class="ef-card p-3" style="border-top: 4px solid {{ $surgery->is_compliant ? '#0ab69b' : '#f59e0b' }};">
                        <h6 style="margin-bottom: 10px; font-weight: 700;">{{ $surgery->name }}</h6>
                        <div style="font-size: 0.8rem; min-height: 40px;">
                            @forelse($surgery->rotaAssignments as $assignment)
                                <div style="display:flex; align-items:center; gap:6px; margin-bottom:5px;">
                                    <div
                                        style="width:26px; height:26px; border-radius:50%; background:linear-gradient(135deg,#0ab69b,#4f8ef7); display:flex; align-items:center; justify-content:center; color:#fff; font-size:0.6rem; font-weight:700; flex-shrink:0;">
                                        {{ strtoupper(substr($assignment->user->name ?? '?', 0, 2)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:600; color:var(--ef-heading); font-size:0.78rem; line-height:1.2;">
                                            {{ $assignment->user->name ?? 'Unknown' }}
                                        </div>
                                        <div style="font-size:0.65rem; color:var(--ef-muted);">
                                            {{ ucfirst(empty($assignment->user->role) ? 'Staff' : $assignment->user->role) }}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <span style="color:var(--ef-muted); font-style:italic;">No staff assigned</span>
                            @endforelse
                        </div>
                        <div class="mt-2"
                            style="font-size: 0.75rem; font-weight: 700; color: {{ $surgery->is_compliant ? '#0ab69b' : '#f59e0b' }};">
                            {{ $surgery->is_compliant ? 'GREEN (all compliant)' : 'AMBER (tasks pending)' }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ══════════════════════════════════════
    TODAY'S TASKS, STAFF STATUS, AND STOCK LIST
    ══════════════════════════════════════ --}}
    <div class="row g-4">

        {{-- Tasks Table --}}
        <div class="col-xl-5">
            <div class="ef-card">
                <div class="ef-card-header">
                    <div class="ef-card-header-left">
                        <div class="ef-card-header-icon teal">
                            <i class="bx bx-task"></i>
                        </div>
                        <div>
                            <h5 class="ef-card-title">Today's Tasks</h5>
                            <p class="ef-card-subtitle">{{ now()->format('l, d M Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('tasks.index') }}" class="ef-btn-sm teal">
                        <i class="bx bx-right-arrow-alt"></i> View All
                    </a>
                </div>

                <div class="ef-table-wrap">
                    <table class="ef-table">
                        <thead>
                            <tr>
                                <th>Surgery & Task</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(auth()->user()->role === 'nurse' ? $todayTasks : $todayTasks->take(5) as $task)
                                <tr>
                                    <td>
                                        <div class="cell-primary">{{ $task->surgery->name ?? 'Any' }}</div>
                                        <div class="cell-muted">
                                            {{ $task->template->title }}
                                            <span
                                                style="display:inline-block; margin-left:6px; font-size:0.65rem; color:#8fa3bc;">
                                                ({{ \Carbon\Carbon::parse($task->template->time_due)->format('H:i') }})
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($task->status == 'completed')
                                            <span class="ef-badge success">
                                                <i class="bx bx-check-circle"></i> Completed
                                            </span>
                                        @else
                                            <div style="display:flex; align-items:center; gap:8px;">
                                                @if($task->computed_status == 'overdue')
                                                    <span class="ef-badge danger">
                                                        <i class="bx bx-x-circle"></i> Overdue
                                                    </span>
                                                @else
                                                    <span class="ef-badge warning">
                                                        <i class="bx bx-time-five"></i> Pending
                                                    </span>
                                                @endif

                                                @if(auth()->user()->role === 'nurse' || in_array(auth()->user()->role, ['manager', 'admin']))
                                                    <form action="{{ route('tasks.complete', $task->id) }}" method="POST"
                                                        style="margin:0;" id="task-form-{{ $task->id }}">
                                                        @csrf
                                                        <label style="display:flex; align-items:center; gap:5px; margin:0; cursor:pointer; background:rgba(10,182,155,0.1); padding:4px 8px; border-radius:6px; border:1px solid rgba(10,182,155,0.3); color:#0ab69b; font-size:0.75rem; font-weight:600; transition:all 0.2s;">
                                                            <input type="checkbox" style="width:14px; height:14px; margin:0; cursor:pointer;"
                                                                onchange="confirmTaskCompletion(this, 'task-form-{{ $task->id }}')">
                                                            Mark Complete
                                                        </label>
                                                    </form>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2">
                                        <div class="ef-empty">
                                            <i class="bx bx-calendar-check"></i>
                                            No tasks assigned for today.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Staff Status --}}
        @if(auth()->user()->role !== 'receptionist')

            <div class="col-xl-4">
                <div class="ef-card">
                    <div class="ef-card-header">
                        <div class="ef-card-header-left">
                            <div class="ef-card-header-icon blue">
                                <i class="bx bx-group"></i>
                            </div>
                            <div>
                                <h5 class="ef-card-title">Staff Status</h5>
                                <p class="ef-card-subtitle">Active team members</p>
                            </div>
                        </div>
                    </div>

                    <div class="ef-table-wrap">
                        <table class="ef-table">
                            <thead>
                                <tr>
                                    <th>Staff</th>
                                    <th>Current Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todayRota as $rota)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="ef-rota-avatar" style="width: 28px; height: 28px; font-size: 0.65rem;">
                                                    {{ strtoupper(substr($rota->user->name, 0, 2)) }}
                                                </div>
                                                <div>
                                                    <p class="ef-rota-name" style="font-size: 0.8rem;">{{ $rota->user->name }}</p>
                                                    <p class="ef-rota-role" style="font-size: 0.65rem;">
                                                        {{ ucfirst($rota->user->role) }} - Logged in: 08:00 AM
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-size: 0.75rem; color: var(--ef-body);">
                                                <strong>In {{ $rota->surgery->name }}</strong><br>
                                                <span class="cell-muted">
                                                    Last:
                                                    {{ $rota->last_task ? $rota->last_task->template->title : 'No tasks yet' }}
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2">
                                            <div class="ef-empty">
                                                <i class="bx bx-user-x"></i>
                                                No staff assigned today.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Stock Widget --}}
            <div class="col-xl-3">
                <div class="ef-card">
                    <div class="ef-card-header" style="background: rgba(245, 158, 11, .05);">
                        <div class="ef-card-header-left">
                            <div class="ef-card-header-icon orange" style="background: rgba(245, 158, 11, .15);">
                                <i class="bx bx-box" style="color: #f59e0b;"></i>
                            </div>
                            <div>
                                <h5 class="ef-card-title">Stock Issues</h5>
                                <p class="ef-card-subtitle">Items needing attention</p>
                            </div>
                        </div>
                    </div>

                    <div class="ef-table-wrap">
                        <table class="ef-table">
                            <tbody>
                                @forelse($lowStockItems as $item)
                                    <tr>
                                        <td style="padding: 15px 20px;">
                                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                                <strong
                                                    style="color: var(--ef-heading); font-size: 0.8rem;">{{ $item->name }}</strong>
                                                @if($item->current_quantity == 0)
                                                    <span class="ef-badge danger" style="font-size: 0.65rem;">CRITICAL</span>
                                                @else
                                                    <span class="ef-badge warning" style="font-size: 0.65rem;">LOW
                                                        ({{ $item->current_quantity }}/{{ $item->par_level }})</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td>
                                            <div class="ef-empty" style="padding: 20px;">
                                                <i class="bx bx-check-circle" style="color: #0ab69b; font-size: 1.5rem;"></i>
                                                <p style="margin: 5px 0 0; color: #0ab69b;">Stock OK</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

    </div>{{-- end row --}}

    {{-- ══════════════════════════════════════
    OPEN INCIDENTS WIDGET (MANAGER ONLY)
    ══════════════════════════════════════ --}}
    @if(in_array(auth()->user()->role, ['manager', 'admin']))
        <div class="mt-4">
            <div class="ef-card">
                <div class="ef-card-header" style="background: linear-gradient(135deg, #fff1f2, #fff5f5);">
                    <div class="ef-card-header-left">
                        <div class="ef-card-header-icon" style="background:#fee2e2;">
                            <i class="bx bx-error-alt" style="color:#dc2626; font-size:1rem;"></i>
                        </div>
                        <div>
                            <h5 class="ef-card-title">Open Incidents & Issues</h5>
                            <p class="ef-card-subtitle">Requires your attention</p>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px;">
                        @if($totalOpenIncidents > 0)
                            <span
                                style="background:#fee2e2; color:#dc2626; border:1px solid #fecaca; font-size:0.72rem; font-weight:700; padding:4px 12px; border-radius:20px;">
                                {{ $totalOpenIncidents }} Unresolved
                            </span>
                        @endif
                        <a href="{{ route('incidents.index') }}" class="ef-btn-sm teal">
                            <i class="bx bx-right-arrow-alt"></i> View All
                        </a>
                    </div>
                </div>

                @if($openIncidents->count() > 0)
                    <div class="ef-table-wrap">
                        <table class="ef-table">
                            <thead>
                                <tr>
                                    <th>Staff & Incident</th>
                                    <th>Type</th>
                                    <th>Severity</th>
                                    <th>Location</th>
                                    <th>Reported</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($openIncidents as $inc)
                                    <tr>
                                        <td>
                                            <div style="display:flex; align-items:center; gap:9px;">
                                                <div
                                                    style="width:30px; height:30px; border-radius:50%; background:linear-gradient(135deg,#dc2626,#7c3aed); display:flex; align-items:center; justify-content:center; color:#fff; font-size:0.65rem; font-weight:700; flex-shrink:0;">
                                                    {{ strtoupper(substr($inc->reporter->name ?? '?', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="cell-primary">{{ Str::limit($inc->title, 40) }}</div>
                                                    <div class="cell-muted">{{ $inc->reporter->name ?? 'Unknown' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $typeColors = ['incident' => ['bg' => '#ffe4e6', 'color' => '#be123c'], 'near_miss' => ['bg' => '#fef3c7', 'color' => '#b45309'], 'issue' => ['bg' => '#ede9fe', 'color' => '#6d28d9']];
                                                $tc = $typeColors[$inc->type] ?? ['bg' => '#f3f4f6', 'color' => '#6b7280'];
                                            @endphp
                                            <span class="ef-badge" style="background:{{ $tc['bg'] }}; color:{{ $tc['color'] }};">
                                                {{ ucfirst(str_replace('_', ' ', $inc->type)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $sevColors = ['critical' => ['bg' => '#fee2e2', 'color' => '#dc2626'], 'high' => ['bg' => '#ffedd5', 'color' => '#ea580c'], 'medium' => ['bg' => '#fef3c7', 'color' => '#d97706'], 'low' => ['bg' => '#dcfce7', 'color' => '#16a34a']];
                                                $sc = $sevColors[$inc->severity] ?? ['bg' => '#f3f4f6', 'color' => '#6b7280'];
                                            @endphp
                                            <span class="ef-badge" style="background:{{ $sc['bg'] }}; color:{{ $sc['color'] }};">
                                                <i class="bx bx-error-circle"></i>
                                                {{ ucfirst($inc->severity) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($inc->surgery)
                                                <span style="font-size:0.8rem; color:#4f8ef7; font-weight:600;">
                                                    <i class="bx bx-map-pin"></i> {{ $inc->surgery->name }}
                                                </span>
                                            @else
                                                <span class="cell-muted">General</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div style="font-size:0.78rem; color:var(--ef-body);">
                                                {{ $inc->created_at->format('d M, H:i') }}
                                            </div>
                                            <div class="cell-muted">{{ $inc->created_at->diffForHumans() }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="ef-empty">
                        <i class="bx bx-shield-check" style="color:#0ab69b;"></i>
                        No open incidents at this time. All clear!
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Efficiency Report Modal --}}
    @if(in_array(auth()->user()->role, ['manager', 'admin']))
    <div id="cqcReportModal"
        style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
        <div
            style="background:#fff; padding:30px; border-radius:12px; width:400px; max-width:90%; position:relative; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <h4 style="margin-top:0; color:var(--ef-heading);">Generate Efficiency Report</h4>
            <p style="font-size:0.85rem; color:var(--ef-muted); margin-bottom:20px;">Select the date range for your audit
                report.</p>
            <form action="{{ route('dashboard.report') }}" method="GET" target="_blank">
                <div style="margin-bottom: 15px;">
                    <label
                        style="display:block; font-size:0.8rem; font-weight:600; margin-bottom:5px; color:var(--ef-heading);">Start
                        Date</label>
                    <input type="date" name="start_date" required value="{{ now()->subDays(14)->format('Y-m-d') }}"
                        style="width:100%; padding:10px; border:1px solid var(--ef-border); border-radius:8px; font-family:inherit;">
                </div>
                <div style="margin-bottom: 25px;">
                    <label
                        style="display:block; font-size:0.8rem; font-weight:600; margin-bottom:5px; color:var(--ef-heading);">End
                        Date</label>
                    <input type="date" name="end_date" required value="{{ now()->format('Y-m-d') }}"
                        style="width:100%; padding:10px; border:1px solid var(--ef-border); border-radius:8px; font-family:inherit;">
                </div>
                <div style="display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" onclick="document.getElementById('cqcReportModal').style.display='none'"
                        class="ef-update-btn" style="padding:10px 18px; cursor:pointer;">Cancel</button>
                    <button type="submit"
                        onclick="setTimeout(()=>document.getElementById('cqcReportModal').style.display='none',500)"
                        class="ef-btn-sm teal" style="padding:10px 18px; border:none; cursor:pointer;"><i
                            class="bx bx-check"></i> Generate</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmTaskCompletion(checkbox, formId) {
            if (checkbox.checked) {
                Swal.fire({
                    title: 'Complete Task?',
                    text: "Are you sure you want to mark this task as completed?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#0ab69b',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, mark it'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(formId).submit();
                    } else {
                        checkbox.checked = false;
                    }
                });
            }
        }
    </script>
@endsection
