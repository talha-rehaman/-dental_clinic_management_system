@extends('layouts.app')

@section('content')
@php
    $activeTab = 'personalDetails';
    if(session('status') === 'password-updated' || $errors->updatePassword->any()) {
        $activeTab = 'changePassword';
    } elseif(session('status') === 'logo-updated' || $errors->has('logo')) {
        $activeTab = 'siteLogo';
    } elseif(session('status') === 'profile-updated' || $errors->any()) {
        $activeTab = 'personalDetails';
    }
@endphp

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent">
            <h4 class="mb-sm-0">Profile Settings</h4>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-xxl-12">
        <div class="card mb-3 border-0 shadow-sm">
            <div class="card-body p-4 bg-primary-subtle text-center rounded">
                <div class="mx-auto mt-2 mb-3">
                    <div class="avatar-lg mx-auto d-flex align-items-center justify-content-center bg-primary text-white rounded-circle" style="font-size: 32px; font-weight: 600;">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                </div>
                <h5 class="card-title mb-1 fs-20 fw-bold">{{ auth()->user()->name }}</h5>
                <p class="text-muted mb-0">{{ ucfirst(auth()->user()->role ?? 'User') }}</p>
                <div class="mt-3">
                    <span class="badge bg-primary text-white fs-13 px-3 py-2 rounded-pill shadow-sm">{{ auth()->user()->email }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xxl-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <ul class="nav nav-pills nav-custom-outline nav-primary mb-4 border-bottom pb-2" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'personalDetails' ? 'active' : '' }} px-4 fw-medium" data-bs-toggle="tab" href="#personalDetails" role="tab">Personal Details</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'changePassword' ? 'active' : '' }} px-4 fw-medium" data-bs-toggle="tab" href="#changePassword" role="tab">Change Password</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'siteLogo' ? 'active' : '' }} px-4 fw-medium" data-bs-toggle="tab" href="#siteLogo" role="tab">Site Logo</a>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane {{ $activeTab === 'personalDetails' ? 'active' : '' }}" id="personalDetails" role="tabpanel">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                    <div class="tab-pane {{ $activeTab === 'changePassword' ? 'active' : '' }}" id="changePassword" role="tabpanel">
                        @include('profile.partials.update-password-form')
                    </div>
                    <div class="tab-pane {{ $activeTab === 'siteLogo' ? 'active' : '' }}" id="siteLogo" role="tabpanel">
                        @include('profile.partials.update-site-logo-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('status') === 'profile-updated')
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Profile details updated successfully!',
                timer: 2000,
                showConfirmButton: false
            });
        @elseif(session('status') === 'password-updated')
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Password updated successfully!',
                timer: 2000,
                showConfirmButton: false
            });
        @elseif(session('status') === 'logo-updated')
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Site logo updated successfully!',
                timer: 2000,
                showConfirmButton: false
            });
        @endif
    });
</script>
@endsection
