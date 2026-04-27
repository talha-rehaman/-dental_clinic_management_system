<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CQC Compliance Report</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #f0faf9;
            color: #1e293b;
            min-height: 100vh;
        }

        /* ── Page Wrapper ── */
        .report-wrapper {
            max-width: 960px;
            margin: 0 auto;
            padding: 40px 32px 60px;
        }

        /* ── Hero Header ── */
        .report-hero {
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 50%, #14b8a6 100%);
            border-radius: 20px;
            padding: 36px 40px;
            margin-bottom: 32px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .report-hero::before {
            content: '';
            position: absolute; top: -50px; right: -50px;
            width: 240px; height: 240px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
        }
        .report-hero::after {
            content: '';
            position: absolute; bottom: -70px; right: 100px;
            width: 180px; height: 180px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
        }
        .hero-left { z-index: 1; }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 0.72rem;
            font-weight: 600;
            color: rgba(255,255,255,0.92);
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .hero-badge svg { width: 13px; height: 13px; }
        .hero-title {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            line-height: 1.1;
            margin-bottom: 8px;
        }
        .hero-subtitle {
            font-size: 0.88rem;
            color: rgba(255,255,255,0.72);
        }
        .hero-meta-box {
            z-index: 1;
            background: rgba(255,255,255,0.14);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 14px;
            padding: 18px 22px;
            min-width: 220px;
            flex-shrink: 0;
        }
        .meta-row {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .meta-item { display: flex; flex-direction: column; gap: 2px; }
        .meta-lbl { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.5px; color: rgba(255,255,255,0.6); font-weight: 600; }
        .meta-val { font-size: 0.83rem; color: #fff; font-weight: 600; }
        .meta-divider { border: none; border-top: 1px solid rgba(255,255,255,0.15); }

        /* ── Overall Score Row ── */
        .score-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }
        .score-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e2f0ef;
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 12px rgba(13,148,136,0.06);
            position: relative;
            overflow: hidden;
        }
        .score-card::before {
            content: '';
            position: absolute; top: 0; left: 0;
            width: 4px; height: 100%;
            border-radius: 4px 0 0 4px;
        }
        .score-card.green::before { background: #0d9488; }
        .score-card.amber::before { background: #f59e0b; }
        .score-card.red::before   { background: #ef4444; }
        .score-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .score-icon.green { background: #f0fdfa; color: #0d9488; }
        .score-icon.amber { background: #fffbeb; color: #f59e0b; }
        .score-icon.red   { background: #fef2f2; color: #ef4444; }
        .score-icon svg { width: 22px; height: 22px; }

        .score-num {
            font-size: 1.7rem;
            font-weight: 800;
            line-height: 1;
        }
        .score-num.green { color: #0d9488; }
        .score-num.amber { color: #f59e0b; }
        .score-num.red   { color: #ef4444; }
        .score-lbl { font-size: 0.78rem; color: #64748b; margin-top: 3px; }
        .score-name { font-size: 0.88rem; font-weight: 700; color: #0f172a; }

        /* ── CQC Section Card ── */
        .cqc-card {
            background: #fff;
            border-radius: 18px;
            border: 1px solid #e2f0ef;
            overflow: hidden;
            margin-bottom: 22px;
            box-shadow: 0 2px 16px rgba(13,148,136,0.06);
        }
        .cqc-card-header {
            padding: 22px 28px 18px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            border-bottom: 1px solid #f1f5f4;
            gap: 16px;
        }
        .cqc-header-left { display: flex; align-items: center; gap: 14px; }
        .cqc-header-icon {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .cqc-header-icon.green { background: #f0fdfa; color: #0d9488; }
        .cqc-header-icon.amber { background: #fffbeb; color: #d97706; }
        .cqc-header-icon.red   { background: #fef2f2; color: #dc2626; }
        .cqc-header-icon svg { width: 22px; height: 22px; }
        .cqc-section-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.2px;
        }
        .cqc-section-desc {
            font-size: 0.80rem;
            color: #64748b;
            margin-top: 3px;
        }

        /* RAG Pill */
        .rag-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .rag-pill.green { background: #f0fdfa; color: #0f766e; border: 1.5px solid #99f6e4; }
        .rag-pill.amber { background: #fffbeb; color: #92400e; border: 1.5px solid #fde68a; }
        .rag-pill.red   { background: #fef2f2; color: #991b1b; border: 1.5px solid #fecaca; }
        .rag-pill svg   { width: 13px; height: 13px; }

        /* ── Table ── */
        .cqc-card-body { padding: 0 28px 24px; }
        .cqc-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 18px;
        }
        .cqc-table thead tr th {
            padding: 10px 16px;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            background: #f8fffe;
            border-bottom: 1px solid #e9f5f4;
            border-top: 1px solid #e9f5f4;
        }
        .cqc-table thead tr th:first-child { border-radius: 10px 0 0 0; }
        .cqc-table thead tr th:last-child  { border-radius: 0 10px 0 0; text-align: right; }
        .cqc-table tbody tr td {
            padding: 13px 16px;
            font-size: 0.875rem;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .cqc-table tbody tr:last-child td { border-bottom: none; }
        .cqc-table tbody tr td:last-child { text-align: right; font-weight: 600; color: #0f172a; }
        .cqc-table tbody tr:hover td { background: #f8fffe; }

        /* highlight last row */
        .cqc-table tbody tr.highlight-row td {
            background: #f0fdfa;
            font-weight: 700;
            color: #0f766e;
        }

        /* status chips inside table */
        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 11px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .status-chip.pass { background: #f0fdfa; color: #0f766e; }
        .status-chip.fail { background: #fef2f2; color: #991b1b; }
        .status-chip svg { width: 11px; height: 11px; }

        /* ── Footer Actions ── */
        .report-footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 28px;
            border-top: 1px solid #e2f0ef;
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: linear-gradient(135deg, #0f766e, #0d9488);
            color: #fff;
            border: none;
            border-radius: 11px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(13,148,136,0.3);
            transition: opacity 0.2s, transform 0.15s;
            letter-spacing: 0.2px;
        }
        .btn-print:hover { opacity: 0.91; transform: translateY(-1px); }
        .btn-print svg { width: 16px; height: 16px; }

        .btn-close {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: #fff;
            color: #475569;
            border: 1.5px solid #e2e8f0;
            border-radius: 11px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s, transform 0.15s;
        }
        .btn-close:hover { border-color: #0d9488; color: #0d9488; transform: translateY(-1px); }
        .btn-close svg { width: 16px; height: 16px; }

        .footer-note {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 18px;
            width: 100%;
        }

        /* Print optimisations */
        @media print {
            body { background: #fff; }
            .report-wrapper { padding: 20px; }
            .report-hero { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .btn-print, .btn-close, .report-footer { display: none; }
        }
    </style>
</head>
<body>
<div class="report-wrapper">

    <!-- ── Hero Header ── -->
    <div class="report-hero">
        <div class="hero-left">
            <div class="hero-badge">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Official CQC Compliance Document
            </div>
            <div class="hero-title">CQC Compliance Report</div>
            <div class="hero-subtitle">Care Quality Commission — Dental Practice Audit</div>
        </div>
        <div class="hero-meta-box">
            <div class="meta-row">
                <div class="meta-item">
                    <span class="meta-lbl">Practice</span>
                    <span class="meta-val">Effinic Dental Practice</span>
                </div>
                <hr class="meta-divider">
                <div class="meta-item">
                    <span class="meta-lbl">Reporting Period</span>
                    <span class="meta-val">{{ $startDate->format('d M Y') }} – {{ $endDate->format('d M Y') }}</span>
                </div>
                <hr class="meta-divider">
                <div class="meta-item">
                    <span class="meta-lbl">Generated</span>
                    <span class="meta-val">{{ now()->format('d M Y, H:i') }}</span>
                </div>
                <div class="meta-item">
                    <span class="meta-lbl">By</span>
                    <span class="meta-val">{{ auth()->user()->name ?? 'System' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Score Summary Row ── -->
    <div class="score-row">
        <!-- Safe -->
        <div class="score-card {{ $cqcSafe['rag'] }}">
            <div class="score-icon {{ $cqcSafe['rag'] }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <div class="score-name">Safe</div>
                <div class="score-num {{ $cqcSafe['rag'] }}">{{ $cqcSafe['score'] }}%</div>
                <div class="score-lbl">{{ strtoupper($cqcSafe['rag']) }} Status</div>
            </div>
        </div>
        <!-- Effective -->
        <div class="score-card {{ $cqcEffective['rag'] }}">
            <div class="score-icon {{ $cqcEffective['rag'] }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <div>
                <div class="score-name">Effective</div>
                <div class="score-num {{ $cqcEffective['rag'] }}">{{ $cqcEffective['score'] }}%</div>
                <div class="score-lbl">{{ strtoupper($cqcEffective['rag']) }} Status</div>
            </div>
        </div>
        <!-- Well-led -->
        <div class="score-card {{ $cqcWellLed['rag'] }}">
            <div class="score-icon {{ $cqcWellLed['rag'] }}">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <div class="score-name">Well-led</div>
                <div class="score-num {{ $cqcWellLed['rag'] }}">{{ $cqcWellLed['score'] }}%</div>
                <div class="score-lbl">{{ strtoupper($cqcWellLed['rag']) }} Status</div>
            </div>
        </div>
    </div>

    <!-- ── SAFE ── -->
    <div class="cqc-card">
        <div class="cqc-card-header">
            <div class="cqc-header-left">
                <div class="cqc-header-icon {{ $cqcSafe['rag'] }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <div class="cqc-section-title">Safe</div>
                    <div class="cqc-section-desc">Emergency drugs mapping and Decontamination cycles across the period are aggregated.</div>
                </div>
            </div>
            <span class="rag-pill {{ $cqcSafe['rag'] }}">
                @if($cqcSafe['rag'] == 'green')
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                @elseif($cqcSafe['rag'] == 'amber')
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                @else
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                @endif
                {{ strtoupper($cqcSafe['rag']) }} &nbsp;·&nbsp; {{ $cqcSafe['score'] }}%
            </span>
        </div>
        <div class="cqc-card-body">
            <table class="cqc-table">
                <thead>
                    <tr>
                        <th>Metric ({{ $startDate->format('M d') }} – {{ $endDate->format('M d') }})</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Emergency Kit Checks Completed</td>
                        <td>
                            @php $s = strtolower($cqcSafe['status']); @endphp
                            <span class="status-chip {{ $s == 'pass' ? 'pass' : 'fail' }}">
                                @if($s == 'pass')
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                @endif
                                {{ $cqcSafe['status'] }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Stock Check Logs Submitted</td>
                        <td>{{ $totalStockChecks }} Logs recorded</td>
                    </tr>
                    <tr>
                        <td>Reported Incidents</td>
                        <td>{{ $totalIncidents }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ── EFFECTIVE ── -->
    <div class="cqc-card">
        <div class="cqc-card-header">
            <div class="cqc-header-left">
                <div class="cqc-header-icon {{ $cqcEffective['rag'] }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <div class="cqc-section-title">Effective</div>
                    <div class="cqc-section-desc">Routine tasks, appointments checking, and operational completion metrics.</div>
                </div>
            </div>
            <span class="rag-pill {{ $cqcEffective['rag'] }}">
                @if($cqcEffective['rag'] == 'green')
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                @elseif($cqcEffective['rag'] == 'amber')
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                @else
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                @endif
                {{ strtoupper($cqcEffective['rag']) }} &nbsp;·&nbsp; {{ $cqcEffective['score'] }}%
            </span>
        </div>
        <div class="cqc-card-body">
            <table class="cqc-table">
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Total Tasks Scheduled</td>
                        <td>{{ $totalTasks }}</td>
                    </tr>
                    <tr>
                        <td>Tasks Completed Successfully</td>
                        <td>{{ $completedTasks }}</td>
                    </tr>
                    <tr>
                        <td>Tasks Overdue / Missed</td>
                        <td>{{ $overdueTasks + $missingTasks }}</td>
                    </tr>
                    <tr class="highlight-row">
                        <td>Overall Completion Rate</td>
                        <td>{{ $taskCompletionRate }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ── WELL-LED ── -->
    <div class="cqc-card">
        <div class="cqc-card-header">
            <div class="cqc-header-left">
                <div class="cqc-header-icon {{ $cqcWellLed['rag'] }}">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="cqc-section-title">Well-led</div>
                    <div class="cqc-section-desc">Management overview, Rota assignment consistency, and general leadership oversight.</div>
                </div>
            </div>
            <span class="rag-pill {{ $cqcWellLed['rag'] }}">
                @if($cqcWellLed['rag'] == 'green')
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                @elseif($cqcWellLed['rag'] == 'amber')
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                @else
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                @endif
                {{ strtoupper($cqcWellLed['rag']) }} &nbsp;·&nbsp; {{ $cqcWellLed['score'] }}%
            </span>
        </div>
        <div class="cqc-card-body">
            <table class="cqc-table">
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Status / Count</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Total Staff Shifts Assigned</td>
                        <td>{{ $totalShifts }} Shifts</td>
                    </tr>
                    <tr>
                        <td>Approximate Staff Hours Managed</td>
                        <td>{{ $totalStaffHours }} Hours</td>
                    </tr>
                    <tr>
                        <td>Management Overview Metric</td>
                        <td>
                            @php $ms = strtolower($cqcWellLed['status']); @endphp
                            <span class="status-chip {{ $ms == 'pass' ? 'pass' : 'fail' }}">
                                @if($ms == 'pass')
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                @endif
                                {{ $cqcWellLed['status'] }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ── Footer ── -->
    <div class="report-footer">
        <button class="btn-print" onclick="window.print()">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print / Save as PDF
        </button>
        <button class="btn-close" onclick="window.close()">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Close Tab
        </button>
        <div class="footer-note">
            This report is auto-generated by Effinic Practice Management System · Confidential
        </div>
    </div>

</div>
</body>
</html>