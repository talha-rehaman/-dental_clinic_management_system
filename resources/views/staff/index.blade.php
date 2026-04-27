@extends('layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --teal:         #0ab39c;
        --teal-dark:    #099885;
        --teal-bg:      #d4f0ec;
        --navy:         #0f1f2e;
        --body:         #3d4349;
        --muted:        #878a99;
        --border:       #e9ebec;
        --white:        #ffffff;
        --shadow-card:  0 1px 2px rgba(56,65,74,.15);
        --shadow-teal:  0 4px 14px rgba(10,179,156,.35);
    }

    .st-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }

    /* Page Header */
    .st-page-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--navy);
        margin: 0 0 2px;
        letter-spacing: -0.2px;
    }
    .st-page-sub { font-size: 13px; color: var(--muted); margin: 0 0 20px; }

    /* Card Styling */
    .st-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 4px;
        overflow: hidden;
        box-shadow: var(--shadow-card);
    }
    .st-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        background: var(--white);
    }
    .st-card-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--navy);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .st-card-title i { color: var(--teal); font-size: 18px; }

    .st-btn-add {
        height: 38px;
        padding: 0 16px;
        background: var(--teal);
        color: var(--white);
        border: none;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.18s;
        box-shadow: var(--shadow-teal);
    }
    .st-btn-add:hover { background: var(--teal-dark); color: #fff; }

    /* Table */
    .st-table-wrap { overflow-x: auto; }
    .st-table { width: 100%; border-collapse: collapse; }
    .st-table thead th {
        padding: 12px 20px;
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
    .st-table tbody td {
        padding: 14px 20px;
        font-size: 13px;
        color: var(--body);
        border-bottom: 1px solid #f0f2f4;
        vertical-align: middle;
    }
    .st-table tbody tr:last-child td { border-bottom: none; }
    .st-table tbody tr { transition: background 0.12s; }
    .st-table tbody tr:hover td { background: #f8f9fa; }
    .st-table tr td:last-child { white-space: nowrap; text-align: right; }

    .st-name { font-weight: 600; color: var(--navy); font-size: 14px; }
    .st-email { font-size: 12px; color: var(--muted); }

    /* Role Pills */
    .st-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11.5px;
        font-weight: 600;
        text-transform: capitalize;
    }
    .st-pill-manager { background: #ebedfa; color: #405189; }
    .st-pill-receptionist { background: #fef3dc; color: #c9900c; }
    .st-pill-nurse   { background: var(--teal-bg); color: var(--teal-dark); }

    /* Custom Toggle Switch */
    .switch {
      position: relative;
      display: inline-block;
      width: 40px;
      height: 22px;
    }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider {
      position: absolute;
      cursor: pointer;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: #ccc;
      transition: .2s;
      border-radius: 34px;
    }
    .slider:before {
      position: absolute;
      content: "";
      height: 16px; width: 16px;
      left: 3px; bottom: 3px;
      background-color: white;
      transition: .2s;
      border-radius: 50%;
    }
    input:checked + .slider { background-color: var(--teal); }
    input:checked + .slider:before { transform: translateX(18px); }

    /* Action Buttons */
    .st-btn-act {
        width: 32px;
        height: 32px;
        border-radius: 4px;
        border: 1px solid var(--border);
        background: #fff;
        color: var(--muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .st-btn-edit:hover { background: #ebedfa; color: #405189; border-color: #ebedfa; }
    .st-btn-del:hover  { background: #fde8e4; color: #f06548; border-color: #fde8e4; }

    /* Modals */
    .modal-content { border-radius: 8px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .modal-header { border-bottom: 1px solid var(--border); padding: 16px 20px; background: #fff; border-radius: 8px 8px 0 0; }
    .modal-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 700; color: var(--navy); }
    .modal-body { padding: 20px; }
    .modal-footer { border-top: 1px solid var(--border); padding: 14px 20px; background: #f8f9fa; border-radius: 0 0 8px 8px; }

    .modal-body label {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
        margin-bottom: 6px;
        display: block;
    }
    .modal-body .form-control, .modal-body .form-select {
        font-family: inherit;
        border-radius: 4px;
        border: 1px solid var(--border);
        padding: 10px 12px;
        font-size: 13.5px;
        color: var(--navy);
        box-shadow: none;
    }
    .modal-body .form-control:focus, .modal-body .form-select:focus {
        border-color: var(--teal);
        box-shadow: 0 0 0 2px rgba(10,179,156,0.15);
    }
    
    .st-alert-success {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--teal-bg);
        border: 1px solid #b6e8d5;
        border-radius: 4px;
        padding: 12px 16px;
        font-size: 13px;
        color: var(--teal-dark);
        font-weight: 500;
        margin-bottom: 16px;
    }
    .st-alert-error {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fde8e4;
        border: 1px solid #fbcac0;
        border-radius: 4px;
        padding: 12px 16px;
        font-size: 13px;
        color: #f06548;
        font-weight: 500;
        margin-bottom: 16px;
    }

    /* DataTable Customization */
    #staffTable_wrapper .dataTables_length, 
    #staffTable_wrapper .dataTables_filter {
        padding: 12px 20px;
        border-bottom: 1px solid var(--border);
    }
    #staffTable_wrapper .dataTables_info, 
    #staffTable_wrapper .dataTables_paginate {
        padding: 12px 20px;
    }
    .dataTables_filter input {
        border: 1px solid var(--border) !important;
        border-radius: 4px !important;
        padding: 5px 10px !important;
        font-size: 13px !important;
        outline: none !important;
    }
    .dataTables_filter input:focus {
        border-color: var(--teal) !important;
        box-shadow: 0 0 0 2px rgba(10,179,156,0.1) !important;
    }
    .page-item.active .page-link {
        background-color: var(--teal) !important;
        border-color: var(--teal) !important;
    }
    
    /* Remove horizontal scroll */
    .st-table-wrap { overflow-x: auto; width: 100%; border: none; }
    #staffTable { width: 100% !important; margin: 0 !important; }
    .dataTables_wrapper .row { margin-left: 0; margin-right: 0; }
    #staffTable_filter, #staffTable_length { margin-bottom: 10px; }
</style>

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endsection

<div class="st-wrap">

    <h4 class="st-page-title">Manage Staff</h4>
    <p class="st-page-sub">Add, edit, or remove staff members and manage roles.</p>

    @if(session('success'))
        <div class="st-alert-success"><i class="ri-checkbox-circle-line" style="font-size:18px;"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="st-alert-error"><i class="ri-error-warning-line" style="font-size:18px;"></i> {{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="st-alert-error">
            <div>
                <div style="font-weight:700; margin-bottom:5px;"><i class="ri-error-warning-line" style="font-size:18px;"></i> Please check the form for errors:</div>
                <ul style="margin:0; padding-left:20px; font-size:12px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="st-card">
        <div class="st-card-header">
            <h5 class="st-card-title"><i class="ri-team-line"></i> Staff Directory</h5>
            <button class="st-btn-add" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                <i class="ri-add-line"></i> Add New Staff
            </button>
        </div>

        <div class="st-table-wrap">
            <table class="st-table" id="staffTable" style="width:100%;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Staff Member</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th>Reg. Number</th>
                        <th>Training Expiry</th>
                        <th>Status</th>
                        <th>Joined Date</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staffList as $info)
                    <tr>
                        <td style="color:var(--muted); font-size:12px;">{{ $loop->iteration }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:32px; height:32px; border-radius:50%; background:var(--teal-bg); color:var(--teal-dark); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:12px;">
                                    {{ substr($info->name, 0, 1) }}
                                </div>
                                <div class="st-name">{{ $info->name }}</div>
                            </div>
                        </td>
                        <td class="st-email">{{ $info->email }}</td>
                        <td>
                            <span class="st-pill st-pill-{{ $info->role }}">
                                @if($info->role == 'manager') <i class="ri-shield-user-line"></i> @else <i class="ri-user-heart-line"></i> @endif
                                {{ $info->role }}
                            </span>
                        </td>
                        <td>
                            @if($info->registration_number)
                                <span style="font-size:12px; font-weight:600; color:#405189;">
                                    {{ $info->registration_body ? $info->registration_body.': ' : '' }}{{ $info->registration_number }}
                                </span>
                                @if($info->registration_expires_at)
                                    <div style="font-size:11px; color:{{ \Carbon\Carbon::today()->diffInDays($info->registration_expires_at->startOfDay()) <= 30 && !$info->registration_expires_at->lt(\Carbon\Carbon::today()) ? '#f06548' : 'var(--muted)' }};">
                                        Exp: {{ $info->registration_expires_at->format('d M Y') }}
                                    </div>
                                @endif
                            @else
                                <span style="color:var(--muted); font-size:12px;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($info->training_expires_at)
                                @php
                                    $tExpiry   = $info->training_expires_at->startOfDay();
                                    $today     = \Carbon\Carbon::today();
                                    $tExpired  = $tExpiry->lt($today);
                                    $tSoon     = !$tExpired && $today->diffInDays($tExpiry) <= 30;
                                @endphp
                                <span style="font-size:12px; font-weight:600; color:{{ $tExpired ? '#f06548' : ($tSoon ? '#f7b84b' : 'var(--teal-dark)') }};">
                                    {{ $tExpired ? '⚠️ Expired' : ($tSoon ? '⏳ ' : '✓ ') }}{{ $info->training_expires_at->format('d M Y') }}
                                </span>
                            @else
                                <span style="color:var(--muted); font-size:12px;">—</span>
                            @endif
                        </td>
                        <td>
                            @if(auth()->id() === $info->id)
                                <span style="font-size:12px; color:var(--teal-dark); font-weight:600;"><i class="ri-check-line"></i> Active</span>
                            @else
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <label class="switch" style="margin: 0;">
                                        <input type="checkbox" onchange="toggleStatus({{ $info->id }}, this)" {{ $info->is_active ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                    <span id="status-text-{{ $info->id }}" style="font-size: 12.5px; font-weight: 600; color: {{ $info->is_active ? 'var(--teal-dark)' : 'var(--muted)' }};">
                                        {{ $info->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td style="font-size:12px; color:var(--muted);">{{ $info->created_at->format('d M Y') }}</td>
                        <td style="text-align: right;">
                            <div style="display:flex; align-items:center; justify-content:flex-end; gap:6px;">
                                <button class="st-btn-act st-btn-edit" data-bs-toggle="modal" data-bs-target="#editModal{{ $info->id }}" title="Edit">
                                    <i class="ri-edit-2-line"></i>
                                </button>
                                @if(auth()->id() !== $info->id)
                                <form action="{{ route('staff.destroy', $info->id) }}" method="POST" style="display:inline-block;" id="delete-form-{{ $info->id }}">
                                    @csrf @method('DELETE')
                                    <button type="button" class="st-btn-act st-btn-del" title="Delete" onclick="confirmStaffDelete({{ $info->id }})">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $info->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('staff.update', $info->id) }}" method="POST">
                                    @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Staff Member</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Full Name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $info->name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Email Address</label>
                                        <input type="email" name="email" class="form-control" value="{{ $info->email }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Role</label>
                                        <select name="role" class="form-select" required>
                                            <option value="nurse" {{ $info->role == 'nurse' ? 'selected' : '' }}>Nurse</option>
                                            <option value="dentist" {{ $info->role == 'dentist' ? 'selected' : '' }}>Dentist</option>
                                            <option value="hygienist" {{ $info->role == 'hygienist' ? 'selected' : '' }}>Hygienist</option>
                                            <option value="therapist" {{ $info->role == 'therapist' ? 'selected' : '' }}>Therapist</option>
                                            <option value="tco" {{ $info->role == 'tco' ? 'selected' : '' }}>TCO</option>
                                            <option value="principal" {{ $info->role == 'principal' ? 'selected' : '' }}>Principal</option>
                                            <option value="gdb" {{ $info->role == 'gdb' ? 'selected' : '' }}>GDB</option>
                                            <option value="lead_nurse" {{ $info->role == 'lead_nurse' ? 'selected' : '' }}>Lead Nurse</option>
                                            <option value="apprentice_nurse" {{ $info->role == 'apprentice_nurse' ? 'selected' : '' }}>Apprentice Nurse</option>
                                            <option value="trainee_nurse" {{ $info->role == 'trainee_nurse' ? 'selected' : '' }}>Trainee Nurse</option>
                                            <option value="manager" {{ $info->role == 'manager' ? 'selected' : '' }}>Manager</option>
                                            <option value="lead_reception" {{ $info->role == 'lead_reception' ? 'selected' : '' }}>Lead Reception</option>
                                            <option value="receptionist" {{ $info->role == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                                            <option value="viewer" {{ $info->role == 'viewer' ? 'selected' : '' }}>Viewer</option>
                                            <option value="admin" {{ $info->role == 'admin' ? 'selected' : '' }}>Admin/Owner</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label>New Password <small>(Leave blank to keep)</small></label>
                                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                                    </div>

                                    {{-- Training Record Section --}}
                                    <div style="border-top:1px solid var(--border); margin:18px 0 14px; padding-top:14px;">
                                        <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; color:var(--teal-dark); margin:0 0 12px; display:flex; align-items:center; gap:6px;">
                                            <i class="ri-award-line"></i> Training Record
                                        </p>
                                        <div class="mb-3">
                                            <label>Training Type</label>
                                            <input type="text" name="training_type" class="form-control" value="{{ $info->training_type }}" placeholder="e.g. BLS, Fire Safety, Manual Handling">
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <label>Date Completed</label>
                                                <input type="date" name="training_completed_at" class="form-control" value="{{ $info->training_completed_at ? $info->training_completed_at->format('Y-m-d') : '' }}">
                                            </div>
                                            <div class="col-6 mb-3">
                                                <label>Expiry Date</label>
                                                <input type="date" name="training_expires_at" class="form-control" value="{{ $info->training_expires_at ? $info->training_expires_at->format('Y-m-d') : '' }}">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Registration Section --}}
                                    <div style="border-top:1px solid var(--border); margin-bottom:4px; padding-top:14px;">
                                        <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; color:#405189; margin:0 0 12px; display:flex; align-items:center; gap:6px;">
                                            <i class="ri-id-card-line"></i> DHA / GDC / NMC Registration
                                        </p>
                                        <div class="row">
                                            <div class="col-5 mb-3">
                                                <label>Registration Body</label>
                                                <input type="text" name="registration_body" class="form-control" value="{{ $info->registration_body }}" placeholder="DHA, GDC, NMC…">
                                            </div>
                                            <div class="col-7 mb-3">
                                                <label>Registration Number</label>
                                                <input type="text" name="registration_number" class="form-control" value="{{ $info->registration_number }}" placeholder="e.g. GDC-123456">
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label>Registration Expiry Date</label>
                                            <input type="date" name="registration_expires_at" class="form-control" value="{{ $info->registration_expires_at ? $info->registration_expires_at->format('Y-m-d') : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary" style="background:var(--teal); border:none;">Save Changes</button>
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

<!-- Add Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('staff.store') }}" method="POST">
                @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Staff</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                </div>
                <div class="mb-3">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                </div>
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-select" required>
                        <option value="nurse" selected>Nurse</option>
                        <option value="dentist">Dentist</option>
                        <option value="hygienist">Hygienist</option>
                        <option value="therapist">Therapist</option>
                        <option value="tco">TCO</option>
                        <option value="principal">Principal</option>
                        <option value="gdb">GDB</option>
                        <option value="lead_nurse">Lead Nurse</option>
                        <option value="apprentice_nurse">Apprentice Nurse</option>
                        <option value="trainee_nurse">Trainee Nurse</option>
                        <option value="manager">Manager</option>
                        <option value="lead_reception">Lead Reception</option>
                        <option value="receptionist">Receptionist</option>
                        <option value="viewer">Viewer</option>
                        <option value="admin">Admin/Owner</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required minlength="8">
                </div>

                {{-- Training Record Section --}}
                <div style="border-top:1px solid var(--border); margin:18px 0 14px; padding-top:14px;">
                    <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; color:var(--teal-dark); margin:0 0 12px; display:flex; align-items:center; gap:6px;">
                        <i class="ri-award-line"></i> Training Record
                    </p>
                    <div class="mb-3">
                        <label>Training Type</label>
                        <input type="text" name="training_type" class="form-control" placeholder="e.g. BLS, Fire Safety, Manual Handling">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label>Date Completed</label>
                            <input type="date" name="training_completed_at" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label>Expiry Date</label>
                            <input type="date" name="training_expires_at" class="form-control">
                        </div>
                    </div>
                </div>

                {{-- Registration Section --}}
                <div style="border-top:1px solid var(--border); margin-bottom:4px; padding-top:14px;">
                    <p style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.6px; color:#405189; margin:0 0 12px; display:flex; align-items:center; gap:6px;">
                        <i class="ri-id-card-line"></i> DHA / GDC / NMC Registration
                    </p>
                    <div class="row">
                        <div class="col-5 mb-3">
                            <label>Registration Body</label>
                            <input type="text" name="registration_body" class="form-control" placeholder="DHA, GDC, NMC…">
                        </div>
                        <div class="col-7 mb-3">
                            <label>Registration Number</label>
                            <input type="text" name="registration_number" class="form-control" placeholder="e.g. GDC-123456">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label>Registration Expiry Date</label>
                        <input type="date" name="registration_expires_at" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background:var(--teal); border:none;">Create Account</button>
            </div>
        </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#staffTable').DataTable({
        "pageLength": 10,
        "ordering": true,
        "info": true,
        "language": {
            "search": "",
            "searchPlaceholder": "Search staff..."
        },
        "drawCallback": function() {
            // Re-initialize any components if needed after table draw
        }
    });
});

function confirmStaffDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This staff member will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        customClass: {
            confirmButton: 'btn btn-danger w-xs me-2',
            cancelButton: 'btn btn-light w-xs'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    })
}

function toggleStatus(userId, checkbox) {
    const isChecked = checkbox.checked;
    fetch(`{{ url('staff') }}/${userId}/toggle-status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            checkbox.checked = !isChecked;
            alert(data.message || 'Error occurred');
        } else {
            console.log('Status updated to: ', data.is_active);
            const statusText = document.getElementById('status-text-' + userId);
            if (statusText) {
                if (data.is_active) {
                    statusText.innerText = 'Active';
                    statusText.style.color = 'var(--teal-dark)';
                } else {
                    statusText.innerText = 'Inactive';
                    statusText.style.color = 'var(--muted)';
                }
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        checkbox.checked = !isChecked;
        alert('Network error. Failed to toggle status.');
    });
}
</script>
@endsection
