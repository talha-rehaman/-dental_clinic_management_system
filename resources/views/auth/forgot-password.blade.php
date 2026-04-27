@extends('layouts.auth')
@section('title', 'Forgot Password | Effinic')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

/* ── Reuse same tokens as login ── */
:root {
    --ef-primary:     #0ab69b;
    --ef-primary-dk:  #089b83;
    --ef-primary-lt:  rgba(10,182,155,.14);
    --ef-primary-sh:  rgba(10,182,155,.35);
    --ef-accent:      #4f8ef7;
    --ef-heading:     #0d1b2a;
    --ef-muted:       #8fa3bc;
    --ef-input-bg:    #f5f8fb;
    --ef-input-bd:    #dce4ef;
    --ef-label:       #5b6d85;
    --ef-white:       #ffffff;
    --ef-card-radius: 20px;
    --ef-input-radius:11px;
}

body,
.auth-page-wrapper,
.card,
input,
button,
label { font-family: 'Plus Jakarta Sans', sans-serif !important; }

/* ── Hero bg ── */
.auth-one-bg {
    background: linear-gradient(145deg, #071e30 0%, #0b2e2a 45%, #071525 100%) !important;
}
.auth-one-bg .bg-overlay {
    background: linear-gradient(
        145deg,
        rgba(10,182,155,.20) 0%,
        rgba(7,21,37,.55)    50%,
        rgba(79,142,247,.16) 100%
    ) !important;
    opacity: 1 !important;
}
.auth-one-bg::after {
    content: '';
    position: absolute; inset: 0; z-index: 0;
    background:
        radial-gradient(ellipse 55% 70% at 8%  60%, rgba(10,182,155,.17) 0%, transparent 65%),
        radial-gradient(ellipse 45% 55% at 92% 15%, rgba(79,142,247,.13) 0%, transparent 65%);
    pointer-events: none;
}
.auth-one-bg .shape svg path { fill: #eef2f7 !important; }

/* ── Logo ── */
.ef-logo-row {
    display: flex; flex-direction: column;
    align-items: center; gap: 10px;
    padding-top: 10px; margin-bottom: 6px;
    position: relative; z-index: 2;
}
.ef-logo-link {
    display: inline-flex; align-items: center;
    gap: 11px; text-decoration: none !important;
}
.ef-logo-icon {
    width: 50px; height: 50px;
    background: linear-gradient(140deg, var(--ef-primary), var(--ef-accent));
    border-radius: 15px;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 6px 22px var(--ef-primary-sh);
}
.ef-logo-icon svg { width: 24px; height: 24px; fill: #fff; }
.ef-logo-text {
    font-size: 1.6rem; font-weight: 800;
    color: #fff; letter-spacing: -.4px; line-height: 1;
}
.ef-logo-tagline {
    font-size: .8rem; color: rgba(255,255,255,.45);
    font-weight: 500; letter-spacing: .35px; margin: 0;
}

/* ── Card ── */
.ef-card {
    background: var(--ef-white) !important;
    border: none !important;
    border-radius: var(--ef-card-radius) !important;
    overflow: hidden;
    box-shadow:
        0 0 0 1px rgba(79,142,247,.07),
        0 8px 32px rgba(7,21,37,.10),
        0 24px 72px rgba(7,21,37,.09) !important;
    animation: efCardSlide .55s cubic-bezier(.22,.68,0,1.1) both;
}
@keyframes efCardSlide {
    from { opacity:0; transform: translateY(24px) scale(.975); }
    to   { opacity:1; transform: translateY(0)    scale(1);    }
}
.ef-card::before {
    content: '';
    display: block; height: 4px;
    background: linear-gradient(90deg, var(--ef-primary) 0%, var(--ef-accent) 100%);
}
.ef-card > .card-body { padding: 34px 38px 38px !important; }

/* ── Card header ── */
.ef-card-header { margin-bottom: 24px; text-align: center; }
.ef-card-badge {
    width: 56px; height: 56px;
    background: linear-gradient(140deg, var(--ef-primary-lt), rgba(79,142,247,.12));
    border: 1.5px solid rgba(10,182,155,.22);
    border-radius: 16px;
    display: inline-flex; align-items: center; justify-content: center;
    margin-bottom: 18px;
}
.ef-card-badge i {
    font-size: 1.6rem;
    background: linear-gradient(135deg, var(--ef-primary), var(--ef-accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.ef-card-header h4 {
    font-size: 1.3rem; font-weight: 800;
    color: var(--ef-heading); letter-spacing: -.35px;
    margin: 0 0 8px;
}
.ef-card-header p {
    font-size: .865rem; color: var(--ef-muted);
    margin: 0; line-height: 1.6;
}

/* ── Alert (session status) ── */
.ef-alert-success {
    background: rgba(10,182,155,.08);
    border: 1.5px solid rgba(10,182,155,.25);
    border-radius: 10px;
    padding: 12px 15px;
    font-size: .85rem;
    color: var(--ef-primary-dk);
    display: flex; align-items: flex-start; gap: 9px;
    margin-bottom: 20px;
}
.ef-alert-success i { font-size: 1.05rem; flex-shrink: 0; margin-top: 1px; }

/* ── Label ── */
.ef-label {
    display: block;
    font-size: .7rem; font-weight: 700;
    letter-spacing: .65px; text-transform: uppercase;
    color: var(--ef-label); margin-bottom: 8px;
}

/* ── Input ── */
.ef-input {
    display: block; width: 100%;
    background: var(--ef-input-bg) !important;
    border: 1.5px solid var(--ef-input-bd) !important;
    border-radius: var(--ef-input-radius) !important;
    padding: 11.5px 15px !important;
    font-size: .9rem !important; font-family: inherit !important;
    color: var(--ef-heading) !important;
    line-height: 1.5 !important; height: auto !important;
    transition: border-color .2s, box-shadow .2s, background .2s !important;
    -webkit-appearance: none;
}
.ef-input::placeholder { color: #b5c5d5 !important; }
.ef-input:focus {
    outline: none !important; background: #fff !important;
    border-color: var(--ef-primary) !important;
    box-shadow: 0 0 0 4px var(--ef-primary-lt) !important;
}
.ef-input.is-invalid {
    border-color: #f87171 !important;
    box-shadow: 0 0 0 4px rgba(248,113,113,.12) !important;
}
.ef-input::placeholder { color: #b5c5d5 !important; }

/* ── Error ── */
.ef-field-error {
    display: flex; align-items: center; gap: 5px;
    font-size: .75rem; color: #ef4444; margin-top: 6px;
}

/* ── Divider ── */
.ef-hr {
    border: none; height: 1px;
    background: linear-gradient(90deg, transparent 0%, var(--ef-input-bd) 25%, var(--ef-input-bd) 75%, transparent 100%);
    margin: 22px 0;
}

/* ── Submit button ── */
.ef-btn {
    display: flex; align-items: center; justify-content: center;
    gap: 8px; width: 100%;
    padding: 13.5px 20px;
    background: linear-gradient(135deg, var(--ef-primary) 0%, #09a88e 100%);
    border: none; border-radius: var(--ef-input-radius);
    color: #fff !important; font-family: inherit;
    font-size: .95rem; font-weight: 700; letter-spacing: .05px;
    cursor: pointer;
    box-shadow: 0 4px 16px var(--ef-primary-sh);
    transition: filter .18s, transform .15s, box-shadow .18s;
    text-decoration: none;
}
.ef-btn:hover {
    filter: brightness(1.06); transform: translateY(-1.5px);
    box-shadow: 0 8px 28px rgba(10,182,155,.50);
}
.ef-btn:active { transform: translateY(0); filter: brightness(.97); }
.ef-btn-arrow { transition: transform .22s; display: inline-flex; }
.ef-btn:hover .ef-btn-arrow { transform: translateX(4px); }

/* ── Back to login link ── */
.ef-back-link {
    display: flex; align-items: center; justify-content: center;
    gap: 6px; margin-top: 20px;
    font-size: .85rem; font-weight: 600;
    color: var(--ef-muted); text-decoration: none;
    transition: color .18s;
}
.ef-back-link:hover { color: var(--ef-primary); }
.ef-back-link i { font-size: .95rem; }

/* ── Footer ── */
.footer { background: transparent !important; border-top: 1px solid rgba(255,255,255,.07) !important; }
.footer p { color: rgba(255,255,255,.32) !important; font-size: .78rem !important; }

@media (max-width: 520px) {
    .ef-card > .card-body { padding: 26px 22px 30px !important; }
}
</style>

{{-- ── Hero / Particles ── --}}
<div class="auth-one-bg-position auth-one-bg" id="auth-particles">
    <div class="bg-overlay"></div>
    <div class="shape">
        <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
            <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
        </svg>
    </div>
</div>

{{-- ── Logo row ── --}}
<div class="row">
    <div class="col-lg-12">
        <div class="ef-logo-row text-center mt-sm-5 mb-4">
            <a href="{{ url('/') }}" class="ef-logo-link">
                <div class="ef-logo-icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                    </svg>
                </div>
                <span class="ef-logo-text">Effinic</span>
            </a>
            <p class="ef-logo-tagline mt-2">Smart Admin &amp; Management Platform</p>
        </div>
    </div>
</div>

{{-- ── Card row ── --}}
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">

        <div class="card ef-card mt-4">
            <div class="card-body">

                {{-- Header --}}
                <div class="ef-card-header">
                    <div class="ef-card-badge">
                        <i class="ri-lock-password-line"></i>
                    </div>
                    <h4>Forgot Password?</h4>
                    <p>No worries! Enter your email and we'll send you a reset link.</p>
                </div>

                {{-- Session status (success message) --}}
                @if (session('status'))
                    <div class="ef-alert-success">
                        <i class="ri-checkbox-circle-line"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                {{-- Form --}}
                <form method="POST" action="{{ route('password.email') }}" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="ef-label">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="ef-input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            required
                            autofocus
                            autocomplete="email"
                        >
                        @error('email')
                            <div class="ef-field-error">
                                <i class="ri-error-warning-line"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <hr class="ef-hr">

                    {{-- Submit --}}
                    <button type="submit" class="ef-btn">
                        Send Reset Link
                        <span class="ef-btn-arrow">
                            <i class="ri-send-plane-line fs-16"></i>
                        </span>
                    </button>

                </form>

                {{-- Back to login --}}
                <a href="{{ route('login') }}" class="ef-back-link">
                    <i class="ri-arrow-left-line"></i>
                    Back to Sign In
                </a>

            </div>
        </div>

    </div>
</div>

{{-- Footer --}}
<footer class="footer mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="text-center">
                    <p class="mb-0">
                        &copy; {{ date('Y') }} Effinic.
                        Crafted with <i class="mdi mdi-heart text-danger"></i> by your team.
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

{{-- Particles --}}
<script src="{{ asset('assets/libs/particles.js/particles.js') }}"></script>
<script src="{{ asset('assets/js/pages/particles.app.js') }}"></script>

@endsection