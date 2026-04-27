@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --inc-primary:   #dc2626;
        --inc-amber:     #d97706;
        --inc-green:     #16a34a;
        --inc-blue:      #2563eb;
        --inc-purple:    #7c3aed;
        --inc-border:    #e5e7eb;
        --inc-bg:        #f9fafb;
        --inc-white:     #ffffff;
        --inc-text:      #111827;
        --inc-muted:     #6b7280;
        --inc-shadow:    0 1px 8px rgba(0,0,0,0.07);
        --inc-radius:    14px;
    }

    .inc-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }

    /* ─── PAGE HERO ─── */
    .inc-hero {
        background: #ffffff;
        border-radius: var(--inc-radius);
        padding: 22px 28px;
        color: #fff;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .inc-hero h4 { font-size: 1.3rem; font-weight: 800; margin: 0; letter-spacing: -0.3px; }
    .inc-hero p  { font-size: 0.85rem; margin: 4px 0 0; opacity: 0.85;color: black; }

    /* ─── STAT PILLS ─── */
    .inc-stat-row    { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 24px; }
    .inc-stat-pill {
        background: var(--inc-white);
        border: 1px solid var(--inc-border);
        border-radius: 12px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
        min-width: 130px;
        box-shadow: var(--inc-shadow);
    }
    .inc-stat-icon {
        width: 40px; height: 40px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; flex-shrink: 0;
    }
    .inc-stat-val  { font-size: 1.5rem; font-weight: 800; color: var(--inc-text); line-height: 1; }
    .inc-stat-lbl  { font-size: 0.72rem; font-weight: 600; color: var(--inc-muted); text-transform: uppercase; letter-spacing: 0.4px; margin-top: 2px; }

    /* ─── LOG FORM CARD ─── */
    .inc-form-card {
        background: var(--inc-white);
        border: 1px solid var(--inc-border);
        border-radius: var(--inc-radius);
        box-shadow: var(--inc-shadow);
        margin-bottom: 24px;
        overflow: hidden;
    }
    .inc-form-header {
        padding: 16px 22px;
        background: linear-gradient(135deg, #fff1f2, #fff5f5);
        border-bottom: 1px solid #fecaca;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .inc-form-header h5 { font-size: 1rem; font-weight: 700; color: var(--inc-text); margin: 0; }
    .inc-form-body { padding: 22px; }
    .inc-label {
        font-size: 0.72rem; font-weight: 700; color: var(--inc-muted);
        text-transform: uppercase; letter-spacing: 0.4px; display: block; margin-bottom: 6px;
    }
    .inc-input, .inc-select, .inc-textarea {
        width: 100%;
        border: 1px solid var(--inc-border);
        border-radius: 9px;
        padding: 10px 13px;
        font-size: 0.9rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--inc-text);
        background: #fff;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .inc-input:focus, .inc-select:focus, .inc-textarea:focus {
        outline: none;
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220,38,38,0.1);
    }
    .inc-textarea { min-height: 100px; resize: vertical; }
    .inc-btn-submit {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 11px 24px;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: opacity 0.2s, transform 0.1s;
        box-shadow: 0 4px 14px rgba(220,38,38,0.35);
    }
    .inc-btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }

    /* ─── ALERT ─── */
    .inc-alert-success {
        display: flex; align-items: center; gap: 10px;
        background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px;
        padding: 12px 16px; font-size: 0.88rem; color: #166534; font-weight: 500; margin-bottom: 18px;
    }
    .inc-alert-error {
        display: flex; align-items: center; gap: 10px;
        background: #fff1f2; border: 1px solid #fecaca; border-radius: 10px;
        padding: 12px 16px; font-size: 0.88rem; color: #991b1b; font-weight: 500; margin-bottom: 18px;
    }

    /* ─── INCIDENT CARDS ─── */
    .inc-list-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .inc-list-title {
        font-size: 0.8rem; font-weight: 700; color: var(--inc-text);
        text-transform: uppercase; letter-spacing: 0.6px;
        border-left: 3px solid #dc2626; padding-left: 10px;
    }

    .inc-card {
        background: var(--inc-white);
        border: 1px solid var(--inc-border);
        border-radius: var(--inc-radius);
        padding: 18px 20px;
        margin-bottom: 12px;
        box-shadow: var(--inc-shadow);
        transition: box-shadow 0.2s, transform 0.2s;
        border-left: 4px solid #dc2626;
    }
    .inc-card:hover { box-shadow: 0 4px 18px rgba(0,0,0,0.1); transform: translateY(-1px); }
    .inc-card.severity-critical { border-left-color: #dc2626; }
    .inc-card.severity-high     { border-left-color: #ea580c; }
    .inc-card.severity-medium   { border-left-color: #d97706; }
    .inc-card.severity-low      { border-left-color: #16a34a; }

    .inc-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }
    .inc-card-title { font-size: 0.95rem; font-weight: 700; color: var(--inc-text); margin: 0 0 4px; }
    .inc-card-meta  { font-size: 0.78rem; color: var(--inc-muted); }
    .inc-card-desc  { font-size: 0.85rem; color: #374151; line-height: 1.5; margin: 8px 0; }

    .inc-pill {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 0.7rem; font-weight: 700; padding: 3px 9px; border-radius: 20px;
    }
    .inc-pill-critical { background: #fee2e2; color: #dc2626; }
    .inc-pill-high     { background: #ffedd5; color: #ea580c; }
    .inc-pill-medium   { background: #fef3c7; color: #d97706; }
    .inc-pill-low      { background: #dcfce7; color: #16a34a; }
    .inc-pill-open         { background: #fee2e2; color: #dc2626; }
    .inc-pill-under_review { background: #fef3c7; color: #d97706; }
    .inc-pill-resolved     { background: #dcfce7; color: #16a34a; }
    .inc-pill-incident     { background: #ffe4e6; color: #be123c; }
    .inc-pill-near_miss    { background: #fef3c7; color: #b45309; }
    .inc-pill-issue        { background: #ede9fe; color: #6d28d9; }

    .inc-card-footer {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px dashed var(--inc-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }
    .inc-reporter {
        display: flex; align-items: center; gap: 7px;
        font-size: 0.78rem; font-weight: 600; color: var(--inc-muted);
    }
    .inc-avatar {
        width: 26px; height: 26px; border-radius: 50%;
        background: linear-gradient(135deg, #dc2626, #7c3aed);
        color: #fff; font-size: 0.65rem; font-weight: 700;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }

    /* Status selector (manager) */
    .inc-status-select {
        font-size: 0.75rem;
        border: 1px solid var(--inc-border);
        border-radius: 7px;
        padding: 5px 10px;
        cursor: pointer;
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: #f9fafb;
        color: var(--inc-text);
    }

    /* Manager notes */
    .inc-manager-note {
        margin-top: 10px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 8px;
        padding: 10px 13px;
        font-size: 0.8rem;
        color: #92400e;
    }
    .inc-manager-note strong { color: #78350f; }

    /* Empty state */
    .inc-empty {
        text-align: center;
        padding: 48px 24px;
        color: var(--inc-muted);
    }
    .inc-empty i { font-size: 2.5rem; display: block; margin-bottom: 12px; opacity: 0.4; }
    .inc-empty p { font-size: 0.9rem; margin: 0; }

    @media (max-width: 768px) {
        .inc-stat-row { gap: 8px; }
        .inc-stat-pill { min-width: calc(50% - 4px); flex: none; }
    }
</style>

<div class="inc-wrap">

    {{-- ── HERO ── --}}
    <div class="inc-hero">
        <div>
            <h4><i class="ri-alarm-warning-line" style="margin-right:8px;"></i>Incidents & Issues</h4>
            <p>Report incidents, near misses, or issues during your shift. Manager reviews all reports.</p>
        </div>
        <div style="text-align:right;">
            <div style="font-size:0.8rem; opacity:0.75;color:black">Logged in as</div>
            <div style="font-size:1rem; font-weight:700;color:black">{{ auth()->user()->name }}</div>
            <div style="font-size:0.75rem; opacity:0.75;color:black">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
    </div>

    {{-- ── STATS ── --}}
    @php
        $total        = $incidents->count();
        $openCount    = $incidents->where('status', 'open')->count();
        $reviewCount  = $incidents->where('status', 'under_review')->count();
        $resolvedCount= $incidents->where('status', 'resolved')->count();
    @endphp
    <div class="inc-stat-row">
        <div class="inc-stat-pill">
            <div class="inc-stat-icon" style="background:#fef2f2; color:#dc2626;"><i class="ri-file-warning-line"></i></div>
            <div>
                <div class="inc-stat-val">{{ $total }}</div>
                <div class="inc-stat-lbl">Total Reports</div>
            </div>
        </div>
        <div class="inc-stat-pill">
            <div class="inc-stat-icon" style="background:#fef2f2; color:#dc2626;"><i class="ri-alarm-warning-line"></i></div>
            <div>
                <div class="inc-stat-val">{{ $openCount }}</div>
                <div class="inc-stat-lbl">Open</div>
            </div>
        </div>
        <div class="inc-stat-pill">
            <div class="inc-stat-icon" style="background:#fef3c7; color:#d97706;"><i class="ri-loader-4-line"></i></div>
            <div>
                <div class="inc-stat-val">{{ $reviewCount }}</div>
                <div class="inc-stat-lbl">Under Review</div>
            </div>
        </div>
        <div class="inc-stat-pill">
            <div class="inc-stat-icon" style="background:#f0fdf4; color:#16a34a;"><i class="ri-checkbox-circle-line"></i></div>
            <div>
                <div class="inc-stat-val">{{ $resolvedCount }}</div>
                <div class="inc-stat-lbl">Resolved</div>
            </div>
        </div>
    </div>

    {{-- ── ALERTS ── --}}
    @if(session('success'))
        <div class="inc-alert-success">
            <i class="ri-checkbox-circle-fill" style="font-size:1.2rem;"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="inc-alert-error">
            <i class="ri-error-warning-fill" style="font-size:1.2rem;"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-4">

        {{-- ── LEFT: LOG FORM ── --}}
        <div class="col-xl-5">
            <div class="inc-form-card">
                <div class="inc-form-header">
                    <div style="width:34px; height:34px; border-radius:9px; background:#fef2f2; display:flex; align-items:center; justify-content:center;">
                        <i class="ri-add-circle-line" style="color:#dc2626; font-size:1.1rem;"></i>
                    </div>
                    <h5>Log New Incident / Issue</h5>
                </div>
                <div class="inc-form-body">
                    <form action="{{ route('incidents.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="inc-label">Incident Title *</label>
                            <input type="text" name="title" class="inc-input"
                                   placeholder="e.g. Needle stick injury in Surgery 1"
                                   value="{{ old('title') }}" required>
                            @error('title')
                                <small style="color:#dc2626; font-size:0.78rem;">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="inc-label">Type *</label>
                                <select name="type" class="inc-select" required>
                                    <option value="incident"  {{ old('type')=='incident'  ? 'selected' : '' }}>🔴 Incident</option>
                                    <option value="near_miss" {{ old('type')=='near_miss' ? 'selected' : '' }}>🟡 Near Miss</option>
                                    <option value="issue"     {{ old('type')=='issue'     ? 'selected' : '' }}>🟣 Issue</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="inc-label">Severity *</label>
                                <select name="severity" class="inc-select" required>
                                    <option value="low"      {{ old('severity')=='low'      ? 'selected' : '' }}>🟢 Low</option>
                                    <option value="medium"   {{ old('severity')=='medium'   ? 'selected' : '' }} selected>🟡 Medium</option>
                                    <option value="high"     {{ old('severity')=='high'     ? 'selected' : '' }}>🟠 High</option>
                                    <option value="critical" {{ old('severity')=='critical' ? 'selected' : '' }}>🔴 Critical</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="inc-label">Surgery Location</label>
                            <select name="surgery_id" class="inc-select">
                                <option value="">— Not specific / General —</option>
                                @foreach($surgeries as $s)
                                    <option value="{{ $s->id }}" {{ old('surgery_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="inc-label">Description *</label>
                            <textarea name="description" class="inc-textarea"
                                      placeholder="Describe what happened, when, and any immediate actions taken..."
                                      required>{{ old('description') }}</textarea>
                            @error('description')
                                <small style="color:#dc2626; font-size:0.78rem;">{{ $message }}</small>
                            @enderror
                        </div>

                        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; background:#fff1f2; border:1px solid #fecaca; border-radius:9px; padding:12px 14px; margin-bottom:20px;">
                            <div style="font-size:0.8rem; color:#991b1b;">
                                <i class="ri-shield-check-line" style="margin-right:4px;"></i>
                                <strong>Confidential:</strong> Only managers can view all reports.
                            </div>
                        </div>

                        <button type="submit" class="inc-btn-submit">
                            <i class="ri-send-plane-line"></i> Submit Report
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── RIGHT: INCIDENT LIST ── --}}
        <div class="col-xl-7">
            <div class="inc-list-header">
                <div class="inc-list-title">
                    {{ in_array(auth()->user()->role, ['manager', 'admin']) ? 'All Reports' : 'My Reports' }}
                    <span style="display:inline-flex; align-items:center; justify-content:center; width:20px; height:20px; background:#dc2626; color:#fff; border-radius:50%; font-size:0.7rem; font-weight:700; margin-left:7px;">{{ $total }}</span>
                </div>

                @if(in_array(auth()->user()->role, ['manager', 'admin']) && $openCount > 0)
                <span style="font-size:0.75rem; background:#fee2e2; color:#dc2626; border:1px solid #fecaca; padding:4px 12px; border-radius:20px; font-weight:700; animation: pulse 2s infinite;">
                    ⚠ {{ $openCount }} Unresolved
                </span>
                @endif
            </div>

            @forelse($incidents as $inc)
            <div class="inc-card severity-{{ $inc->severity }}" id="inc-{{ $inc->id }}">
                <div class="inc-card-top">
                    <div style="flex:1; min-width:0;">
                        <p class="inc-card-title">{{ $inc->title }}</p>
                        <div style="display:flex; flex-wrap:wrap; gap:5px; margin-top:4px;">
                            <span class="inc-pill inc-pill-{{ $inc->type }}">
                                <i class="{{ $inc->type_icon }}"></i>
                                {{ $inc->type_label }}
                            </span>
                            <span class="inc-pill inc-pill-{{ $inc->severity }}">
                                {{ ucfirst($inc->severity) }}
                            </span>
                            <span class="inc-pill inc-pill-{{ $inc->status }}" id="status-pill-{{ $inc->id }}">
                                {{ ucfirst(str_replace('_', ' ', $inc->status)) }}
                            </span>
                            @if($inc->surgery)
                            <span class="inc-pill" style="background:#eff6ff; color:#2563eb;">
                                <i class="ri-map-pin-2-line"></i> {{ $inc->surgery->name }}
                            </span>
                            @endif
                        </div>
                    </div>
                    <div style="font-size:0.75rem; color:var(--inc-muted); white-space:nowrap; text-align:right; flex-shrink:0;">
                        {{ $inc->created_at->format('d M Y') }}<br>
                        <span style="font-size:0.7rem;">{{ $inc->created_at->format('H:i') }}</span>
                    </div>
                </div>

                <p class="inc-card-desc">{{ $inc->description }}</p>

                @if($inc->manager_notes)
                <div class="inc-manager-note">
                    <strong><i class="ri-user-settings-line"></i> Manager Note:</strong>
                    {{ $inc->manager_notes }}
                </div>
                @endif

                <div class="inc-card-footer">
                    <div class="inc-reporter">
                        <div class="inc-avatar">{{ strtoupper(substr($inc->reporter->name ?? '?', 0, 1)) }}</div>
                        <div>
                            <div style="color:var(--inc-text); font-weight:600;">{{ $inc->reporter->name ?? 'Unknown' }}</div>
                            <div style="font-size:0.7rem;">{{ ucfirst($inc->reporter->role ?? '') }} · {{ $inc->created_at->diffForHumans() }}</div>
                        </div>
                    </div>

                    @if(in_array(auth()->user()->role, ['manager', 'admin']))
                    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                        <select class="inc-status-select" id="status-select-{{ $inc->id }}"
                                onchange="updateStatus({{ $inc->id }}, this.value)">
                            <option value="open"         {{ $inc->status == 'open'         ? 'selected' : '' }}>Open</option>
                            <option value="under_review" {{ $inc->status == 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="resolved"     {{ $inc->status == 'resolved'     ? 'selected' : '' }}>Resolved</option>
                        </select>
                        <button class="inc-btn-submit" style="padding:6px 14px; font-size:0.75rem; box-shadow:none;"
                                onclick="openNoteModal({{ $inc->id }}, '{{ addslashes($inc->manager_notes ?? '') }}')">
                            <i class="ri-edit-2-line"></i> Note
                        </button>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="inc-empty">
                <i class="ri-shield-check-line" style="color:#16a34a;"></i>
                <p>{{ in_array(auth()->user()->role, ['manager', 'admin']) ? 'No incidents reported yet.' : 'You have not logged any incidents yet.' }}</p>
            </div>
            @endforelse
        </div>

    </div>
</div>

{{-- Manager Note Modal --}}
@if(in_array(auth()->user()->role, ['manager', 'admin']))
<div id="noteModal" style="display:none; position:fixed; z-index:9999; inset:0; background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:16px; padding:28px; width:480px; max-width:92%; box-shadow:0 20px 60px rgba(0,0,0,0.2);">
        <h5 style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; margin:0 0 16px; color:#111827;">
            <i class="ri-edit-2-line" style="color:#dc2626; margin-right:6px;"></i>Add Manager Note
        </h5>
        <textarea id="noteText" style="width:100%; height:120px; border:1px solid #e5e7eb; border-radius:9px; padding:10px 13px; font-family:'Plus Jakarta Sans',sans-serif; font-size:0.9rem; resize:vertical;" placeholder="Enter your notes or actions taken..."></textarea>
        <input type="hidden" id="noteIncidentId">
        <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:16px;">
            <button onclick="document.getElementById('noteModal').style.display='none'"
                    style="padding:9px 18px; border-radius:9px; border:1px solid #e5e7eb; background:#f9fafb; font-family:'Plus Jakarta Sans',sans-serif; font-size:0.85rem; font-weight:600; cursor:pointer;">
                Cancel
            </button>
            <button onclick="saveNote()"
                    style="padding:9px 18px; border-radius:9px; border:none; background:#dc2626; color:#fff; font-family:'Plus Jakarta Sans',sans-serif; font-size:0.85rem; font-weight:700; cursor:pointer;">
                <i class="ri-save-line"></i> Save Note
            </button>
        </div>
    </div>
</div>
@endif

<script>
@if(in_array(auth()->user()->role, ['manager', 'admin']))
function updateStatus(incidentId, newStatus) {
    let url = "{{ route('incidents.update-status', ':id') }}";
    url = url.replace(':id', incidentId);

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: newStatus, _method: 'PATCH' })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Update the status pill colour
            const pill = document.getElementById('status-pill-' + incidentId);
            if (pill) {
                pill.className = 'inc-pill inc-pill-' + data.status;
                pill.textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1).replace('_', ' ');
            }
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Status updated!', showConfirmButton: false, timer: 2000 });
        }
    })
    .catch(() => Swal.fire('Error', 'Could not update status.', 'error'));
}

function openNoteModal(incidentId, currentNote) {
    document.getElementById('noteIncidentId').value = incidentId;
    document.getElementById('noteText').value = currentNote;
    document.getElementById('noteModal').style.display = 'flex';
}

function saveNote() {
    const incidentId = document.getElementById('noteIncidentId').value;
    const notes      = document.getElementById('noteText').value;
    const currentStatus = document.getElementById('status-select-' + incidentId)?.value ?? 'open';

    let url = "{{ route('incidents.update-status', ':id') }}";
    url = url.replace(':id', incidentId);

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: currentStatus, manager_notes: notes, _method: 'PATCH' })
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('noteModal').style.display = 'none';
        if (data.success) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Note saved!', showConfirmButton: false, timer: 2000 });
            setTimeout(() => location.reload(), 1500);
        }
    })
    .catch(() => Swal.fire('Error', 'Could not save note.', 'error'));
}
@endif

// Close note modal on backdrop click
document.getElementById('noteModal')?.addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

@endsection
