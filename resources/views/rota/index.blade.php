@extends('layouts.app')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --rt-primary: #0f766e;
            --rt-bg: #f8fafc;
            --rt-border: #e2e8f0;
            --rt-white: #ffffff;
        }

        .rota-wrap {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .rota-hero {
            background: linear-gradient(135deg, #0f766e, #0d9488);
            border-radius: 12px;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            margin-bottom: 20px;
        }

        .staff-palette {
            background: var(--rt-white);
            border: 1px solid var(--rt-border);
            border-radius: 12px;
            padding: 16px;
            height: 100%;
        }

        .staff-item {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 8px;
            cursor: grab;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: transform 0.1s, box-shadow 0.15s;
        }

        .staff-item:hover:not(.staff-inactive) {
            box-shadow: 0 2px 8px rgba(15, 118, 110, 0.15);
            border-color: #0d9488;
        }

        .staff-item:active:not(.staff-inactive) {
            cursor: grabbing;
            transform: scale(0.98);
        }

        /* Inactive staff styling */
        .staff-item.staff-inactive {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            cursor: not-allowed;
            opacity: 0.55;
        }

        .staff-inactive .staff-avatar {
            background: #94a3b8 !important;
        }

        .inactive-badge {
            font-size: 0.6rem;
            background: #fee2e2;
            color: #dc2626;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 700;
            white-space: nowrap;
        }

        .active-badge {
            font-size: 0.6rem;
            background: #dcfce7;
            color: #16a34a;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 700;
            white-space: nowrap;
        }

        .staff-palette-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .staff-count-pill {
            font-size: 0.72rem;
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 700;
        }

        .palette-note {
            font-size: 0.72rem;
            color: #94a3b8;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 10px;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .staff-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--rt-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            flex-shrink: 0;
        }

        .rota-grid-wrap {
            background: var(--rt-white);
            border: 1px solid var(--rt-border);
            border-radius: 12px;
            overflow: hidden;
        }

        .rota-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rota-table th,
        .rota-table td {
            border: 1px solid var(--rt-border);
            padding: 0;
            text-align: left;
            vertical-align: top;
        }

        .rota-table th {
            background: #f8fafc;
            padding: 12px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #475569;
            text-align: center;
        }

        .drop-zone {
            min-height: 100px;
            padding: 10px;
            background: #ffffff;
            transition: background 0.2s;
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .drop-zone.drag-over {
            background: #f0fdfa;
            box-shadow: inset 0 0 0 2px #0d9488;
        }

        .assigned-staff {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: grab;
            transition: all 0.2s;
        }

        .assigned-staff:hover {
            border-color: #3b82f6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .assigned-staff.dragging {
            opacity: 0.5;
            cursor: grabbing;
        }

        .assigned-staff.is-published {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
            opacity: 0.85;
        }

        .assigned-staff.is-published:hover {
            box-shadow: none;
            border-color: #e2e8f0;
        }

        .role-badge {
            font-size: 0.65rem;
            color: #64748b;
            background: #fff;
            padding: 2px 6px;
            border-radius: 4px;
        }

        .btn-publish {
            background: #0ab69b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-publish:hover {
            background: #099f88;
        }

        .btn-remove-assign {
            cursor: pointer;
            color: #ef4444;
            font-size: 1rem;
            line-height: 1;
            margin-left: 5px;
            opacity: 0.6;
            transition: opacity 0.2s;
            display: none;
        }

        .assigned-staff:hover .btn-remove-assign {
            display: inline-block;
        }

        .btn-remove-assign:hover {
            opacity: 1;
        }
    </style>

    <div class="rota-wrap">

        <div class="rota-hero">
            <div>
                <h4 style="margin:0; font-weight:700;" class="text-white">Weekly Staff Rota</h4>
                @if(in_array(auth()->user()->role, ['manager', 'admin']))
                    <p style="margin: 0; font-size: 0.85rem; opacity: 0.8;">Drag and drop staff members to surgeries.</p>
                @else
                    <p style="margin: 0; font-size: 0.85rem; opacity: 0.8;">📋 Read-only view — published assignments for this
                        week.</p>
                @endif
            </div>
            <div style="display:flex; align-items:center; gap: 15px;">
                @php
                    $publishedCount = $assignments->where('is_published', true)->count();
                    $unpublishedCount = $assignments->where('is_published', false)->count();
                @endphp
                <span
                    style="background: rgba(0,0,0,0.15); padding: 8px 15px; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                    @if($publishedCount > 0 && $unpublishedCount > 0)
                        Status: <span style="color:#fcd34d;">⚠ Draft Changes — Republish Required</span>
                    @elseif($publishedCount > 0)
                        Status: <span style="color:#6ee7b7;">✔ Live (Published)</span>
                    @else
                        Status: <span style="color:#fcd34d;">Draft (Unpublished)</span>
                    @endif
                </span>
                @if(in_array(auth()->user()->role, ['manager', 'admin']))
                    <form action="{{ route('rota.publish') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-publish"><i class="ri-send-plane-line"></i> Publish Rota</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="row">
            @if(in_array(auth()->user()->role, ['manager', 'admin']))
                <!-- Staff Palette (Manager/Admin only) -->
                <div class="col-xl-3">
                    <div class="staff-palette">
                        @php
                            $activeStaff = $staff->where('is_active', true);
                            $inactiveStaff = $staff->where('is_active', false);
                        @endphp

                        <div class="staff-palette-header">
                            <h6 style="font-weight:700; color:#334155; margin:0;">Staff Palette</h6>
                            <span class="staff-count-pill">{{ $activeStaff->count() }} Active</span>
                        </div>

                        @if($inactiveStaff->count() > 0)
                            <div class="palette-note">
                                <i class="ri-information-line" style="color:#f59e0b;"></i>
                                <strong style="color:#92400e;">{{ $inactiveStaff->count() }} staff</strong> inactive — activate them
                                from
                                <a href="{{ route('staff.index') }}" style="color:#0d9488; font-weight:700;">Staff Management</a>
                                first.
                            </div>
                        @endif

                        {{-- Active Staff (Draggable) --}}
                        @forelse($activeStaff as $member)
                            <div class="staff-item" draggable="true" data-id="{{ $member->id }}" data-name="{{ $member->name }}"
                                data-role="{{ $member->role }}" title="Drag to assign {{ $member->name }}">
                                <div class="staff-avatar">{{ strtoupper(substr($member->name, 0, 1)) }}</div>
                                <div style="flex:1; min-width:0;">
                                    <span
                                        style="display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $member->name }}</span>
                                    <span style="font-size:0.7rem; color:#64748b;">{{ ucfirst($member->role) }}</span>
                                </div>
                                <i class="ri-drag-move-2-line" style="color:#94a3b8;"></i>
                            </div>
                        @empty
                            <div style="text-align:center; padding: 30px 10px; color:#94a3b8;">
                                <i class="ri-user-unfollow-line" style="font-size:2rem; display:block; margin-bottom:8px;"></i>
                                <p style="font-size:0.8rem; margin:0;">No active staff.<br>Go to <a
                                        href="{{ route('staff.index') }}" style="color:#0d9488;">Staff Management</a> to activate
                                    members.</p>
                            </div>
                        @endforelse

                        {{-- Inactive Staff (Not Draggable, Greyed Out) --}}
                        @if($inactiveStaff->count() > 0)
                            <div style="margin-top:12px; padding-top:12px; border-top:1px dashed #e2e8f0;">
                                <p
                                    style="font-size:0.7rem; color:#94a3b8; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">
                                    Inactive (cannot assign)</p>
                                @foreach($inactiveStaff as $member)
                                    <div class="staff-item staff-inactive" draggable="false"
                                        title="{{ $member->name }} is inactive. Activate from Staff Management.">
                                        <div class="staff-avatar">{{ strtoupper(substr($member->name, 0, 1)) }}</div>
                                        <div style="flex:1; min-width:0;">
                                            <span
                                                style="display:block; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $member->name }}</span>
                                            <span style="font-size:0.7rem; color:#94a3b8;">{{ ucfirst($member->role) }}</span>
                                        </div>
                                        <span class="inactive-badge">OFF</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Read-only info panel for non-managers -->
                <div class="col-xl-3">
                    <div class="staff-palette" style="border-left: 4px solid #0d9488;">
                        <div style="text-align:center; padding: 18px 10px 14px;">
                            <div
                                style="width:48px; height:48px; border-radius:50%; background:linear-gradient(135deg,#0f766e,#0d9488); display:flex; align-items:center; justify-content:center; margin:0 auto 12px; flex-shrink:0;">
                                <i class="ri-calendar-check-line" style="color:#fff; font-size:1.3rem;"></i>
                            </div>
                            <p style="font-size:0.85rem; font-weight:700; color:#0f766e; margin:0 0 6px;">Published Rota</p>
                            <p style="font-size:0.75rem; color:#64748b; margin:0; line-height:1.5;">This is the live view
                                of<br>this week's assignments.</p>
                        </div>
                        <div
                            style="margin-top:10px; padding:10px; background:#f0fdfa; border:1px solid #99f6e4; border-radius:8px;">
                            <p style="font-size:0.72rem; color:#065f46; font-weight:600; margin:0;">
                                <i class="ri-information-line"></i>
                                Only <strong>published</strong> assignments are visible here.
                                Contact your manager to update the rota.
                            </p>
                        </div>
                        <div style="margin-top:12px;">
                            @php $pubCount = $assignments->where('is_published', true)->count(); @endphp
                            <div
                                style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:#f8fafc; border-radius:8px; border:1px solid #e2e8f0;">
                                <span style="font-size:0.78rem; color:#475569; font-weight:600;">Published slots</span>
                                <span style="font-size:1rem; font-weight:800; color:#0f766e;">{{ $pubCount }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Rota Grid -->
            <div class="col-xl-9">
                <div class="rota-grid-wrap">
                    <div class="table-responsive">
                        <table class="rota-table">
                            <thead>
                                <tr>
                                    <th style="width: 12%;">Date</th>
                                    @foreach($surgeries as $surgery)
                                        <th>{{ $surgery->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($weekDays as $day)
                                    <tr>
                                        <td style="text-align:center; padding: 15px 0;">
                                            <div style="font-size:0.8rem; font-weight:700; color:#334155;">
                                                {{ \Carbon\Carbon::parse($day)->format('D') }}</div>
                                            <div style="font-size:0.75rem; color:#64748b;">
                                                {{ \Carbon\Carbon::parse($day)->format('d M') }}</div>
                                        </td>
                                        @foreach($surgeries as $surgery)
                                            @php
                                                // Staff only see published assignments
                                                if (!in_array(auth()->user()->role, ['manager', 'admin'])) {
                                                    $cellAssignments = $assignments->where('shift_date', $day)->where('surgery_id', $surgery->id)->where('is_published', true);
                                                } else {
                                                    $cellAssignments = $assignments->where('shift_date', $day)->where('surgery_id', $surgery->id);
                                                }
                                            @endphp
                                            <td>
                                                <div class="drop-zone" data-date="{{ $day }}" data-surgery="{{ $surgery->id }}">
                                                    @foreach($cellAssignments as $assign)
                                                        <div class="assigned-staff {{ $assign->is_published ? 'is-published' : '' }}"
                                                            @if(in_array(auth()->user()->role, ['manager', 'admin']))
                                                                draggable="{{ $assign->is_published ? 'false' : 'true' }}" 
                                                                data-id="{{ $assign->user_id }}" 
                                                                data-name="{{ $assign->user->name }}" 
                                                                data-role="{{ $assign->user->role ?? 'Staff' }}"
                                                            @endif
                                                        >
                                                            <div class="staff-avatar"
                                                                style="width:22px; height:22px; font-size:0.6rem;">
                                                                {{ strtoupper(substr($assign->user->name, 0, 1)) }}
                                                            </div>
                                                            <div style="flex:1; min-width:0;">
                                                                <div
                                                                    style="font-size:0.75rem; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                                    {{ $assign->user->name }}</div>
                                                                <div class="role-badge" style="display:inline-block; margin-top:2px;">
                                                                    {{ ucfirst($assign->user->role ?? 'Staff') }}</div>
                                                            </div>
                                                            @if(in_array(auth()->user()->role, ['manager', 'admin']))
                                                                <div class="ms-auto d-flex align-items-center">
                                                                    @if($assign->is_published)
                                                                        <i class="ri-lock-2-line" style="font-size: 0.75rem; color: #94a3b8;" title="Published & Locked"></i>
                                                                    @else
                                                                        <span title="Draft/Unpublished" style="color:#f59e0b; font-size:0.7rem;">●</span>
                                                                        <i class="ri-close-circle-fill btn-remove-assign" 
                                                                           title="Remove Assignment"
                                                                           onclick="removeAssignment({{ $assign->user_id }}, '{{ $day }}', this)"></i>
                                                                    @endif
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        @if(in_array(auth()->user()->role, ['manager', 'admin']))
            let draggedElement = null;

            function setupDraggable(draggable) {
                draggable.addEventListener('dragstart', (event) => {
                    draggedElement = draggable;
                    draggable.classList.add('dragging');
                    event.dataTransfer.setData('text/plain', draggable.dataset.id);
                    event.dataTransfer.setData('name', draggable.dataset.name);
                    event.dataTransfer.setData('role', draggable.dataset.role ?? 'Staff');
                });

                draggable.addEventListener('dragend', () => {
                    draggable.classList.remove('dragging');
                    draggedElement = null;
                });
            }

            // Initialize draggables: only items not inactive and not published/locked
            document.querySelectorAll('.staff-item:not(.staff-inactive), .assigned-staff[draggable="true"]').forEach(setupDraggable);
            
            const dropZones = document.querySelectorAll('.drop-zone');

            dropZones.forEach(zone => {
                zone.addEventListener('dragover', e => {
                    e.preventDefault();
                    zone.classList.add('drag-over');
                });

                zone.addEventListener('dragleave', () => {
                    zone.classList.remove('drag-over');
                });

                zone.addEventListener('drop', e => {
                    e.preventDefault();
                    zone.classList.remove('drag-over');

                    const userId = e.dataTransfer.getData('text/plain');
                    const userName = e.dataTransfer.getData('name');
                    const userRole = e.dataTransfer.getData('role') || 'Staff';
                    const date = zone.dataset.date;
                    const surgeryId = zone.dataset.surgery;

                    if (!userId || !userName) return;

                    // If we are moving an existing assignment, capture old context
                    let oldElement = null;
                    let oldDate = null;
                    if (draggedElement && draggedElement.classList.contains('assigned-staff')) {
                        oldElement = draggedElement;
                        oldDate = oldElement.parentElement.dataset.date;
                        oldElement.style.display = 'none'; // Hide it tentatively
                    }

                    const div = document.createElement('div');
                    div.className = 'assigned-staff';
                    div.draggable = true;
                    div.dataset.id = userId;
                    div.dataset.name = userName;
                    div.dataset.role = userRole;
                    setupDraggable(div);

                        div.innerHTML = `
                            <div class="staff-avatar" style="width:22px; height:22px; font-size:0.6rem;">${userName.charAt(0).toUpperCase()}</div>
                            <div style="flex:1; min-width:0;">
                                <div style="font-size:0.75rem; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${userName}</div>
                                <div class="role-badge" style="display:inline-block; margin-top:2px;">${userRole}</div>
                            </div>
                            <div class="ms-auto d-flex align-items-center">
                                <span title="Not yet published" style="color:#f59e0b; font-size:0.7rem;">●</span>
                                <i class="ri-close-circle-fill btn-remove-assign" title="Remove Assignment" onclick="removeAssignment(${userId}, '${date}', this)"></i>
                            </div>
                            <div class="spinner-border spinner-border-sm text-primary ms-2" role="status"></div>
                        `;
                    zone.appendChild(div);

                    // API Call
                    fetch("{{ route('rota.assign.ajax') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ 
                            user_id: userId, 
                            shift_date: date, 
                            surgery_id: surgeryId,
                            old_date: oldDate
                        })
                    }).then(resp => resp.json()).then(data => {
                        if (div.querySelector('.spinner-border')) div.querySelector('.spinner-border').remove();
                        
                        if (data.conflict) {
                            div.remove();
                            if (oldElement) oldElement.style.display = 'flex'; // Restore if failed
                            
                            Swal.fire({
                                title: 'Staff Leave Conflict!',
                                text: data.message,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#0ab39c',
                                cancelButtonColor: '#878a99',
                                confirmButtonText: 'Override & Assign',
                                cancelButtonText: 'Cancel'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    if (oldElement) oldElement.remove(); // Commit removal
                                    zone.appendChild(div);
                                    fetch("{{ route('rota.assign.ajax') }}", {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                        body: JSON.stringify({ 
                                            user_id: userId, 
                                            shift_date: date, 
                                            surgery_id: surgeryId, 
                                            override: true,
                                            old_date: oldDate
                                        })
                                    }).then(() => {
                                        markDraftChanged();
                                        Swal.fire('Assigned', 'Assignment saved via override. Remember to Publish the rota.', 'success');
                                    });
                                }
                            });
                        } else if (data.success) {
                            if (oldElement) oldElement.remove(); // Commit removal
                            markDraftChanged();
                        } else {
                            div.remove();
                            if (oldElement) oldElement.style.display = 'flex'; // Restore if failed
                            Swal.fire('Error', 'Failed to assign.', 'error');
                        }
                    }).catch(e => {
                        div.remove();
                        if (oldElement) oldElement.style.display = 'flex'; // Restore if failed
                        Swal.fire('Error', 'Network or server error.', 'error');
                    });
                });
            });

            function markDraftChanged() {
                const pill = document.querySelector('.rota-hero span[style*="rgba"] span');
                if (pill) {
                    pill.style.color = '#fcd34d';
                    pill.textContent = '⚠ Draft Changes — Republish Required';
                }
            }

            function removeAssignment(userId, shiftDate, btnElement) {
                Swal.fire({
                    title: 'Remove Assignment?',
                    text: "Are you sure you want to clear this staff member from this shift?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f06548',
                    cancelButtonColor: '#878a99',
                    confirmButtonText: 'Yes, remove it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const staffCard = btnElement.closest('.assigned-staff');
                        
                        fetch("{{ route('rota.remove.ajax') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ user_id: userId, shift_date: shiftDate })
                        })
                        .then(resp => resp.json())
                        .then(data => {
                            if (data.success) {
                                staffCard.remove();
                                markDraftChanged();
                                Swal.fire({
                                    title: 'Removed!',
                                    text: 'Assignment cleared successfully.',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            } else {
                                Swal.fire('Error', 'Failed to remove assignment.', 'error');
                            }
                        })
                        .catch(e => {
                            console.error(e);
                            Swal.fire('Error', 'Network error.', 'error');
                        });
                    }
                });
            }
        @endif
    </script>
@endsection