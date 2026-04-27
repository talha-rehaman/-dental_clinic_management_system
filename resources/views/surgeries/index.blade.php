@extends('layouts.app')

@section('content')

{{-- ===== CUSTOM CSS ===== --}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=DM+Sans:wght@400;500&display=swap');

    :root {
        --sg-teal:       #0f9d77;
        --sg-teal-light: #e1f5ee;
        --sg-teal-mid:   #1d9e75;
        --sg-card:       #ffffff;
        --sg-border:     #e8ecf0;
        --sg-text:       #1a2340;
        --sg-muted:      #6c7a92;
        --sg-high:       #e24b4a;
        --sg-high-bg:    #fff0f0;
        --shadow-card:   0 2px 12px rgba(0,0,0,0.06);
    }

    .sg-wrap * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }

    /* ---- PAGE HEADER ---- */
    .sg-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .sg-page-header h4 {
        font-size: 22px;
        font-weight: 700;
        color: var(--sg-text);
        margin: 0;
        letter-spacing: -0.3px;
    }

    /* ---- MANAGER TABLE CARD ---- */
    .sg-card {
        background: var(--sg-card);
        border: 1px solid var(--sg-border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--shadow-card);
    }
    .sg-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        border-bottom: 1px solid var(--sg-border);
        background: linear-gradient(135deg, #f8faff 0%, #f0f8f4 100%);
    }
    .sg-header h5 {
        font-size: 16px;
        font-weight: 700;
        color: var(--sg-text);
        margin: 0;
    }
    .btn-add {
        height: 38px;
        padding: 0 16px;
        background: var(--sg-teal);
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
        box-shadow: 0 4px 14px rgba(15,157,119,.35);
    }
    .btn-add:hover { background: var(--sg-teal-mid); color: #fff; }

    .btn-act {
        width: 32px;
        height: 32px;
        border-radius: 4px;
        border: 1px solid var(--sg-border);
        background: #fff;
        color: var(--sg-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-edit:hover { background: #ebedfa; color: #405189; border-color: #ebedfa; }
    .btn-del:hover  { background: #fde8e4; color: #f06548; border-color: #fde8e4; }

    .sg-table { width: 100%; border-collapse: collapse; }
    .sg-table thead th {
        background: #f5f7fa;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--sg-muted);
        padding: 12px 18px;
        text-align: left;
        border-bottom: 1px solid var(--sg-border);
    }
    .sg-table tbody tr { transition: background 0.15s; }
    .sg-table tbody tr:hover { background: #f9fbff; }
    .sg-table tbody tr + tr { border-top: 1px solid var(--sg-border); }
    .sg-table tbody td {
        padding: 14px 18px;
        font-size: 13px;
        color: var(--sg-text);
        vertical-align: middle;
    }

    /* ---- ALERT ---- */
    .sg-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 16px;
    }
    .sg-alert-success { background: #f0faf6; border: 1px solid #b6e8d5; color: #0d6e4e; }
    .sg-alert-error { background: var(--sg-high-bg); border: 1px solid #f0c0c0; color: var(--sg-high); }

    /* ---- MODALS ---- */
    .modal-content { border-radius: 16px !important; border: none !important; }
    .modal-header { background: linear-gradient(135deg, #f8faff, #f0f8f4); border-bottom: 1px solid var(--sg-border) !important; padding: 18px 22px !important; }
    .modal-title { font-size: 16px !important; font-weight: 700 !important; color: var(--sg-text) !important; }
    .modal-body { padding: 22px !important; }
    .modal-footer { border-top: 1px solid var(--sg-border) !important; padding: 14px 22px !important; background: #fafbfc; }
    .modal-body label { font-size: 12px; font-weight: 600; color: var(--sg-muted); text-transform: uppercase; margin-bottom: 6px; display: block; }
    .modal-body .form-control { border-radius: 9px !important; border: 1px solid var(--sg-border) !important; font-size: 14px; padding: 9px 12px; }
    .modal-body .form-control:focus { border-color: var(--sg-teal) !important; box-shadow: 0 0 0 3px rgba(29,158,117,0.12) !important; }
    .modal-footer .btn-primary { background: var(--sg-teal) !important; border-color: var(--sg-teal) !important; border-radius: 9px !important; font-weight: 600; }
</style>

<div class="sg-wrap">

    <div class="row">
        <div class="col-12">
            <div class="sg-page-header">
                <h4>Surgeries Management</h4>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="sg-alert sg-alert-success">
            <i class="ri-checkbox-circle-line" style="font-size:18px;"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="sg-alert sg-alert-error">
            <i class="ri-error-warning-line" style="font-size:18px;"></i>
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="sg-alert sg-alert-error">
            <i class="ri-error-warning-line" style="font-size:18px;"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="sg-card">
        <div class="sg-header">
            <h5><i class="ri-hospital-line" style="color:var(--sg-teal); margin-right:8px;"></i>Practice Surgeries</h5>
            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addSurgeryModal">
                <i class="ri-add-line"></i> Add Surgery
            </button>
        </div>

        <div class="table-responsive">
            <table class="sg-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Surgery Name</th>
                        <th>Total Assigned Staff</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($surgeries as $surgery)
                    <tr>
                        <td>{{ $surgery->id }}</td>
                        <td style="font-weight:600;">{{ $surgery->name }}</td>
                        <td>
                            <span style="background:#f0f3ff; color:#4a5ebd; padding:3px 10px; border-radius:20px; font-weight:600; font-size:11px;">
                                {{ $surgery->rota_assignments_count ?? 0 }} Staff assigned
                            </span>
                        </td>
                        <td style="color:var(--sg-muted);">{{ $surgery->created_at->format('d M Y') }}</td>
                        <td>
                            <button class="btn-act btn-edit me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $surgery->id }}" title="Edit">
                                <i class="ri-edit-2-line"></i>
                            </button>
                            <form action="{{ route('surgeries.destroy', $surgery->id) }}" method="POST" class="d-inline" id="del-{{ $surgery->id }}">
                                @csrf @method('DELETE')
                                <button type="button" class="btn-act btn-del" title="Delete" onclick="confirmSurgeryDelete('{{ $surgery->id }}')">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Edit Modal --}}
                    <div class="modal fade" id="editModal{{ $surgery->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('surgeries.update', $surgery->id) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="ri-edit-2-line" style="color:var(--sg-teal);margin-right:8px;"></i>Edit Surgery</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-0">
                                            <label>Surgery Name</label>
                                            <input type="text" name="name" class="form-control" value="{{ $surgery->name }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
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

    {{-- Add Modal --}}
    <div class="modal fade" id="addSurgeryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('surgeries.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="ri-add-circle-line" style="color:var(--sg-teal);margin-right:8px;"></i>Add New Surgery</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-0">
                            <label>Surgery Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Surgery 6" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmSurgeryDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f06548',
        cancelButtonColor: '#878a99',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('del-' + id).submit();
        }
    })
}
</script>
