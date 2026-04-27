@extends('layouts.app')

@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500&display=swap');

        :root {
            --teal: #0ab39c;
            --teal-dark: #099885;
            --teal-bg: #d4f0ec;
            --teal-faint: #f3fdfb;
            --navy: #0f1f2e;
            --body: #3d4349;
            --muted: #878a99;
            --border: #e9ebec;
            --white: #ffffff;
            --page-bg: #f3f3f9;
            --shadow-sm: 0 1px 2px rgba(56, 65, 74, .15);
            --shadow-card: 0 1px 2px rgba(56, 65, 74, .15);
            --shadow-teal: 0 4px 14px rgba(10, 179, 156, .35);
            --radius-card: var(--bs-card-border-radius, 0.25rem);
        }

        .hw * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-sizing: border-box;
        }

        /* ─── Page Title ─── */
        .hw-page-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--navy);
            margin: 0 0 2px;
            letter-spacing: -0.2px;
        }

        .hw-page-sub {
            font-size: 12.5px;
            color: var(--muted);
            margin: 0 0 20px;
        }

        /* ══════════════════════════════════════════
           VELZON EXACT WIDGET STYLE
           — white card, soft colored icon square,
             large number, muted label,
             right-side icon watermark, top colored border strip
        ══════════════════════════════════════════ */
        .hw-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }

        .hw-widget {
            position: relative;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 20px 20px 16px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .hw-widget:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.10);
            transform: translateY(-2px);
        }

        /* Top colored border — Velzon signature */
        .hw-widget-total {
            border-top: 3px solid #405189;
        }

        .hw-widget-done {
            border-top: 3px solid #0ab39c;
        }

        .hw-widget-pend {
            border-top: 3px solid #f7b84b;
        }

        /* Inner layout: icon left, text right */
        .hw-widget-inner {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        /* Text block */
        .hw-widget-text {}

        .hw-widget-val {
            font-size: 32px;
            font-weight: 700;
            color: var(--navy);
            line-height: 1;
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }

        .hw-widget-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.7px;
        }

        /* Badge below label */
        .hw-widget-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 8px;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
        }

        .hw-widget-total .hw-widget-badge {
            background: #ebedfa;
            color: #405189;
        }

        .hw-widget-done .hw-widget-badge {
            background: var(--teal-bg);
            color: var(--teal-dark);
        }

        .hw-widget-pend .hw-widget-badge {
            background: #fef3dc;
            color: #c9900c;
        }

        /* Icon square — Velzon soft square */
        .hw-widget-icon {
            width: 52px;
            height: 52px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .hw-widget-total .hw-widget-icon {
            background: #ebedfa;
            color: #405189;
        }

        .hw-widget-done .hw-widget-icon {
            background: var(--teal-bg);
            color: var(--teal);
        }

        .hw-widget-pend .hw-widget-icon {
            background: #fef3dc;
            color: #f7b84b;
        }

        /* Large watermark icon — bottom right */
        .hw-widget-watermark {
            position: absolute;
            right: -8px;
            bottom: -8px;
            font-size: 70px;
            opacity: 0.06;
            line-height: 1;
            pointer-events: none;
        }

        .hw-widget-total .hw-widget-watermark {
            color: #405189;
        }

        .hw-widget-done .hw-widget-watermark {
            color: #0ab39c;
        }

        .hw-widget-pend .hw-widget-watermark {
            color: #f7b84b;
        }

        /* Progress bar */
        .hw-widget-progress {
            margin-top: 16px;
            height: 4px;
            background: var(--border);
            border-radius: 2px;
            overflow: hidden;
        }

        .hw-widget-progress-fill {
            height: 100%;
            border-radius: 2px;
            transition: width 1.2s ease;
        }

        .hw-widget-total .hw-widget-progress-fill {
            background: #405189;
            width: 100%;
        }

        .hw-widget-done .hw-widget-progress-fill {
            background: #0ab39c;
        }

        .hw-widget-pend .hw-widget-progress-fill {
            background: #f7b84b;
        }

        /* Progress label row */
        .hw-widget-progress-row {
            display: flex;
            justify-content: space-between;
            margin-top: 6px;
        }

        .hw-widget-progress-row span {
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
        }

        /* ─── Main Card — Velzon card style ─── */
        .hw-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 4px;
            overflow: hidden;
            box-shadow: var(--shadow-card);
        }

        /* Card Header */
        .hw-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            background: var(--white);
        }

        .hw-card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .hw-card-title i {
            color: var(--teal);
            font-size: 16px;
        }

        /* Filter row inside header */
        .hw-filter-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hw-filter-lbl {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            white-space: nowrap;
        }

        .hw-date-input {
            height: 36px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-size: 12.5px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--navy);
            background: var(--white);
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
            cursor: pointer;
        }

        .hw-date-input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(10, 179, 156, 0.12);
        }

        .hw-btn-filter {
            height: 36px;
            padding: 0 16px;
            background: var(--teal);
            color: var(--white);
            border: none;
            border-radius: 4px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.18s;
            box-shadow: var(--shadow-teal);
        }

        .hw-btn-filter:hover {
            background: var(--teal-dark);
        }

        .hw-selected-date {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            white-space: nowrap;
        }

        .hw-selected-date i {
            color: var(--teal);
        }

        /* ─── Table — Velzon style ─── */
        .hw-table-wrap {
            overflow-x: auto;
        }

        .hw-table {
            width: 100%;
            border-collapse: collapse;
        }

        .hw-table thead th {
            padding: 10px 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--muted);
            background: #f3f3f9;
            text-align: left;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .hw-table tbody td {
            padding: 13px 20px;
            font-size: 13px;
            color: var(--body);
            border-bottom: 1px solid #f0f2f4;
            vertical-align: middle;
        }

        .hw-table tbody tr:last-child td {
            border-bottom: none;
        }

        .hw-table tbody tr {
            transition: background 0.12s;
        }

        .hw-table tbody tr:hover td {
            background: #f8f9fa;
        }

        /* Task name */
        .hw-task-name {
            font-weight: 600;
            color: var(--navy);
        }

        /* Surgery badge */
        .hw-surg-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            background: #ebedfa;
            color: #405189;
            border-radius: 4px;
            font-size: 11.5px;
            font-weight: 600;
        }

        /* Status pills */
        .hw-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .hw-pill-done {
            background: var(--teal-bg);
            color: var(--teal-dark);
        }

        .hw-pill-pend {
            background: #fef3dc;
            color: #c9900c;
        }

        /* User */
        .hw-user {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .hw-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--teal-bg);
            color: var(--teal-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .hw-user-name {
            font-weight: 600;
            font-size: 13px;
            color: var(--navy);
        }

        .hw-time {
            font-weight: 600;
            font-size: 13px;
            color: var(--navy);
        }

        .hw-time-date {
            font-size: 11px;
            color: var(--muted);
            margin-top: 1px;
        }

        .hw-photo-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            background: #ebedfa;
            color: #405189;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.18s, color 0.18s;
        }

        .hw-photo-link:hover {
            background: #405189;
            color: #fff;
        }

        .hw-dash {
            color: #d0d5dd;
        }

        /* ─── Empty State ─── */
        .hw-empty {
            padding: 60px 20px;
            text-align: center;
        }

        .hw-empty-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--teal-bg);
            color: var(--teal);
            font-size: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .hw-empty-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--navy);
            margin: 0 0 6px;
        }

        .hw-empty-desc {
            font-size: 13px;
            color: var(--muted);
            margin: 0 auto;
            max-width: 300px;
            line-height: 1.6;
        }

        /* ─── Animations ─── */
        @keyframes hw-widget-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes hw-row-in {
            from {
                opacity: 0;
                transform: translateX(-6px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hw-widget {
            animation: hw-widget-in 0.32s ease both;
        }

        .hw-widget:nth-child(1) {
            animation-delay: .04s;
        }

        .hw-widget:nth-child(2) {
            animation-delay: .10s;
        }

        .hw-widget:nth-child(3) {
            animation-delay: .16s;
        }

        .hw-table tbody tr {
            animation: hw-row-in 0.24s ease both;
        }

        .hw-table tbody tr:nth-child(1) {
            animation-delay: .05s;
        }

        .hw-table tbody tr:nth-child(2) {
            animation-delay: .10s;
        }

        .hw-table tbody tr:nth-child(3) {
            animation-delay: .15s;
        }

        .hw-table tbody tr:nth-child(4) {
            animation-delay: .20s;
        }

        .hw-table tbody tr:nth-child(5) {
            animation-delay: .25s;
        }

        .hw-table tbody tr:nth-child(6) {
            animation-delay: .30s;
        }

        .hw-table tbody tr:nth-child(7) {
            animation-delay: .35s;
        }

        .hw-table tbody tr:nth-child(8) {
            animation-delay: .40s;
        }

        .hw-table tbody tr:nth-child(9) {
            animation-delay: .45s;
        }

        .hw-table tbody tr:nth-child(10) {
            animation-delay: .50s;
        }
    </style>

    <div class="hw">

        {{-- ── Page Title ── --}}
        <h4 class="hw-page-title">Task Audit History</h4>
        <p class="hw-page-sub">Track and review all task completions across surgeries</p>

        {{-- ── Velzon Widgets ── --}}
        @php
            $total = $tasks->count();
            $completed = $tasks->where('status', 'completed')->count();
            $pending = $tasks->where('status', '!=', 'completed')->count();
            $doneRatio = $total > 0 ? round(($completed / $total) * 100) : 0;
            $pendRatio = $total > 0 ? round(($pending / $total) * 100) : 0;
        @endphp

        <div class="hw-stats">

            {{-- Total Tasks --}}
            <div class="hw-widget hw-widget-total">
                <div class="hw-widget-inner">
                    <div class="hw-widget-text">
                        <div class="hw-widget-val">{{ $total }}</div>
                        <div class="hw-widget-label">Total Tasks</div>
                        <div class="hw-widget-badge"><i class="ri-calendar-check-line"></i> Today</div>
                    </div>
                    <div class="hw-widget-icon"><i class="ri-list-check-2"></i></div>
                </div>
                <div class="hw-widget-progress">
                    <div class="hw-widget-progress-fill"></div>
                </div>
                <div class="hw-widget-progress-row">
                    <span>All tasks for this date</span>
                    <span>100%</span>
                </div>
                <div class="hw-widget-watermark"><i class="ri-list-check-2"></i></div>
            </div>

            {{-- Completed --}}
            <div class="hw-widget hw-widget-done">
                <div class="hw-widget-inner">
                    <div class="hw-widget-text">
                        <div class="hw-widget-val">{{ $completed }}</div>
                        <div class="hw-widget-label">Completed</div>
                        <div class="hw-widget-badge"><i class="ri-checkbox-circle-line"></i> {{ $doneRatio }}% done</div>
                    </div>
                    <div class="hw-widget-icon"><i class="ri-checkbox-circle-line"></i></div>
                </div>
                <div class="hw-widget-progress">
                    <div class="hw-widget-progress-fill" style="width:{{ $doneRatio }}%;"></div>
                </div>
                <div class="hw-widget-progress-row">
                    <span>Completion rate</span>
                    <span>{{ $doneRatio }}%</span>
                </div>
                <div class="hw-widget-watermark"><i class="ri-checkbox-circle-line"></i></div>
            </div>

            {{-- Pending --}}
            <div class="hw-widget hw-widget-pend">
                <div class="hw-widget-inner">
                    <div class="hw-widget-text">
                        <div class="hw-widget-val">{{ $pending }}</div>
                        <div class="hw-widget-label">Pending</div>
                        <div class="hw-widget-badge"><i class="ri-time-line"></i> {{ $pendRatio }}% remaining</div>
                    </div>
                    <div class="hw-widget-icon"><i class="ri-time-line"></i></div>
                </div>
                <div class="hw-widget-progress">
                    <div class="hw-widget-progress-fill" style="width:{{ $pendRatio }}%;"></div>
                </div>
                <div class="hw-widget-progress-row">
                    <span>Pending rate</span>
                    <span>{{ $pendRatio }}%</span>
                </div>
                <div class="hw-widget-watermark"><i class="ri-time-line"></i></div>
            </div>

        </div>

        {{-- ── Table Card ── --}}
        <div class="hw-card">

            {{-- Card Header with filter --}}
            <div class="hw-card-header">
                <h5 class="hw-card-title">
                    <i class="ri-history-line"></i> Audit Records
                </h5>
                <form method="GET" action="{{ route('tasks.history') }}" class="hw-filter-row">
                    <span class="hw-filter-lbl">Date:</span>
                    <input type="date" name="date" id="date" class="hw-date-input" value="{{ $date }}">
                    <button type="submit" class="hw-btn-filter">
                        <i class="ri-filter-3-line"></i> Filter
                    </button>
                    <span class="hw-selected-date">
                        <i class="ri-calendar-check-line"></i>
                        {{ \Carbon\Carbon::parse($date)->format('D, jS M Y') }}
                    </span>
                </form>
            </div>

            @if($tasks->count() > 0)
                <div class="hw-table-wrap">
                    <table class="hw-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Task Title</th>
                                <th>Surgery</th>
                                <th>Status</th>
                                <th>Completed By</th>
                                <th>Time Completed</th>
                                <th>Photo Proof</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tasks as $i => $task)
                                <tr onclick="openViewTaskModal({{ $task->id }})" style="cursor:pointer;" title="Click to view details">
                                    <td style="color:var(--muted); font-size:12px; width:40px;">{{ $i + 1 }}</td>
                                    <td>
                                        <span
                                            class="hw-task-name">{{ $task->template ? $task->template->title : 'Deleted Task' }}</span>
                                    </td>
                                    <td>
                                        <span class="hw-surg-badge">
                                            <i class="ri-hospital-line"></i>
                                            {{ $task->surgery ? $task->surgery->name : 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($task->status == 'completed')
                                            <span class="hw-pill hw-pill-done"><i class="ri-checkbox-circle-fill"></i> Completed</span>
                                        @else
                                            <span class="hw-pill hw-pill-pend"><i class="ri-time-line"></i> Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($task->completedByUser)
                                            <div class="hw-user">
                                                <div class="hw-avatar">{{ substr($task->completedByUser->name, 0, 1) }}</div>
                                                <span class="hw-user-name">{{ $task->completedByUser->name }}</span>
                                            </div>
                                        @else
                                            <span class="hw-dash">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($task->completed_at)
                                            <div class="hw-time">{{ \Carbon\Carbon::parse($task->completed_at)->format('H:i') }}</div>
                                            <div class="hw-time-date">{{ \Carbon\Carbon::parse($task->completed_at)->format('jS M Y') }}
                                            </div>
                                        @else
                                            <span class="hw-dash">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($task->photo_proof_path)
                                                                        <a href="{{ asset("public/".$task->photo_proof_path) 
                                             }}" target="_blank" class="hw-photo-link">
                                                                            <i class="ri-image-line"></i> View
                                                                        </a>
                                        @else
                                            <span class="hw-dash">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else
                <div class="hw-empty">
                    <div class="hw-empty-circle"><i class="ri-file-search-line"></i></div>
                    <h5 class="hw-empty-title">No Records Found</h5>
                    <p class="hw-empty-desc">
                        No task records found for <strong>{{ \Carbon\Carbon::parse($date)->format('D, jS M Y') }}</strong>. Try
                        a different date.
                    </p>
                </div>
            @endif

        </div>

    </div>

    {{-- VIEW TASK MODAL --}}
    <div class="modal fade" id="viewTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom bg-light">
                    <h5 class="modal-title fw-bold" style="font-family:'Plus Jakarta Sans', sans-serif;">
                        <i class="ri-history-line text-primary"></i> Task Completion Audit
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
                                    <div id="vt-surgery" class="fw-bold">--</div>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Audit Status</label>
                                    <div><span class="badge bg-success-subtle text-success px-2 py-1">Verified Completion</span></div>
                                </div>
                            </div>
                            
                            <div class="row g-4 mb-4">
                                <div class="col-6">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Performed By</label>
                                    <div id="vt-completed-by" class="fw-bold">--</div>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small fw-bold text-uppercase d-block mb-1">Completion Date/Time</label>
                                    <div id="vt-completed-at" class="fw-bold">--</div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-1">Timing Record</label>
                                <div id="vt-timing" class="p-2 bg-light rounded-2 fw-semibold">--</div>
                            </div>

                            <div class="mb-4">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-1">Materials Reported</label>
                                <div id="vt-materials" class="p-3 bg-light rounded-3 small">--</div>
                            </div>

                            <div class="mb-0">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-1">Observations / Notes</label>
                                <div id="vt-notes" class="p-3 bg-light rounded-3 small text-italic">--</div>
                            </div>
                        </div>
                        
                        <div class="col-md-5">
                            <div class="mb-4">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-2">Audit Proof (Photos)</label>
                                <div id="vt-photos" class="d-flex flex-wrap gap-2">
                                    <!-- Photos -->
                                </div>
                                <div id="vt-photo-empty" class="text-center p-4 bg-light rounded-3 text-muted small" style="display:none;">
                                    <i class="ri-image-line d-block fs-3 mb-1"></i> No audit evidence photos
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="text-muted small fw-bold text-uppercase d-block mb-2">Checklist Verification</label>
                                <div id="vt-checklist-wrap" class="p-3 bg-light rounded-3">
                                    <ul id="vt-checklist-list" class="list-unstyled mb-0 small">
                                        <!-- Checklist items -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @foreach($tasks as $task)
        <div id="vt-data-{{ $task->id }}" style="display:none;" 
            data-task="{{ json_encode([
                'title' => $task->template ? $task->template->title : 'Deleted Task',
                'desc' => $task->template ? $task->template->description : '',
                'surgery' => $task->surgery ? $task->surgery->name : '',
                'completed_by' => $task->completedByUser ? $task->completedByUser->name : 'Unknown',
                'completed_at' => \Carbon\Carbon::parse($task->completed_at)->format('d M Y - H:i'),
                'start' => $task->start_time,
                'end' => $task->end_time,
                'materials' => $task->materials_used,
                'notes' => $task->notes,
                'photos' => $task->photo_paths,
                'photo_single' => $task->photo_proof_path,
                'all_steps' => array_values($task->template->checklist_steps ?? []),
                'progress' => json_decode($task->checklist_progress ?? '[]', true)
            ]) }}">
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openViewTaskModal(taskId) {
            const dataEl = document.getElementById('vt-data-' + taskId);
            if (!dataEl) return;

            const d = JSON.parse(dataEl.dataset.task);
            
            document.getElementById('vt-task-name').textContent = d.title;
            document.getElementById('vt-task-desc').textContent = d.desc || '';
            document.getElementById('vt-surgery').innerHTML = '<i class="ri-map-pin-2-line text-primary"></i> ' + (d.surgery || 'N/A');
            document.getElementById('vt-completed-by').textContent = d.completed_by || 'Unknown';
            document.getElementById('vt-completed-at').textContent = d.completed_at || '--';
            document.getElementById('vt-timing').textContent = (d.start || '--') + ' to ' + (d.end || '--');
            document.getElementById('vt-materials').textContent = d.materials || 'None recorded';
            document.getElementById('vt-notes').textContent = d.notes || 'No extra notes provided.';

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
                    img.className = 'rounded shadow-sm cursor-pointer border';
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
                        ? `<i class="ri-checkbox-circle-fill text-success" style="font-size:14px;"></i> <span class="text-dark">${step}</span>`
                        : `<i class="ri-checkbox-blank-circle-line text-muted" style="font-size:14px;"></i> <span class="text-muted text-decoration-line-through">${step}</span>`;
                    list.appendChild(li);
                });
            } else {
                list.innerHTML = '<li class="text-muted">No checklist steps defined.</li>';
            }

            const modal = new bootstrap.Modal(document.getElementById('viewTaskModal'));
            modal.show();
        }
    </script>
@endsection