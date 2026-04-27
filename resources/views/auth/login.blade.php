@extends('layouts.auth')
@section('title', 'Sign In | Effinic')

@section('content')

{{-- ─── PUSH: inject particles hero BEFORE the wrapper ─── --}}
@push('auth-before-content')
{{-- auth page bg (particles) --}}
<div class="auth-one-bg-position auth-one-bg" id="auth-particles">
    <div class="bg-overlay"></div>
    <div class="shape">
        <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
            <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
        </svg>
    </div>
</div>
@endpush

{{-- ════════════════════════════════════════════
     PREMIUM STYLES
════════════════════════════════════════════ --}}
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap');

/* ── Design tokens ──────────────────────────── */
:root {
    --ef-primary:     #0ab69b;
    --ef-primary-dk:  #089b83;
    --ef-primary-lt:  rgba(10,182,155,.14);
    --ef-primary-sh:  rgba(10,182,155,.35);
    --ef-accent:      #4f8ef7;
    --ef-heading:     #0d1b2a;
    --ef-body:        #4a5568;
    --ef-muted:       #8fa3bc;
    --ef-input-bg:    #f5f8fb;
    --ef-input-bd:    #dce4ef;
    --ef-label:       #5b6d85;
    --ef-white:       #ffffff;
    --ef-card-radius: 20px;
    --ef-input-radius:11px;
}

/* ── Global font override ───────────────────── */
body,
.auth-page-wrapper,
.card,
input,
button,
label { font-family: 'Plus Jakarta Sans', sans-serif !important; }

/* ══════════════════════════════════════════════
   HERO / PARTICLES BACKGROUND
══════════════════════════════════════════════ */
.auth-one-bg {
    background: linear-gradient(
        145deg,
        #071e30 0%,
        #0b2e2a 45%,
        #071525 100%
    ) !important;
}

/* stronger overlay tint */
.auth-one-bg .bg-overlay {
    background: linear-gradient(
        145deg,
        rgba(10,182,155,.20) 0%,
        rgba(7,21,37,.55)    50%,
        rgba(79,142,247,.16) 100%
    ) !important;
    opacity: 1 !important;
}

/* glow orbs layered behind particles */
.auth-one-bg::after {
    content: '';
    position: absolute; inset: 0; z-index: 0;
    background:
        radial-gradient(ellipse 55% 70% at 8%  60%, rgba(10,182,155,.17) 0%, transparent 65%),
        radial-gradient(ellipse 45% 55% at 92% 15%, rgba(79,142,247,.13) 0%, transparent 65%);
    pointer-events: none;
}

/* wave fill — matches card background */
.auth-one-bg .shape svg path { fill: #eef2f7 !important; }

/* ══════════════════════════════════════════════
   LOGO BLOCK  (above card)
══════════════════════════════════════════════ */
.ef-logo-row {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding-top: 10px;
    margin-bottom: 6px;
    position: relative;
    z-index: 2;
}

.ef-logo-link {
    display: inline-flex;
    align-items: center;
    gap: 11px;
    text-decoration: none !important;
}

.ef-logo-icon {
    width: 50px; height: 50px;
    background: linear-gradient(140deg, var(--ef-primary), var(--ef-accent));
    border-radius: 15px;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 6px 22px var(--ef-primary-sh);
    flex-shrink: 0;
}
.ef-logo-icon svg { width: 24px; height: 24px; fill: #fff; }

.ef-logo-text {
    font-size: 1.6rem;
    font-weight: 800;
    color: #fff;
    letter-spacing: -.4px;
    line-height: 1;
}

.ef-logo-tagline {
    font-size: .8rem;
    color: rgba(255,255,255,.45);
    font-weight: 500;
    letter-spacing: .35px;
    margin: 0;
}

/* ══════════════════════════════════════════════
   CARD
══════════════════════════════════════════════ */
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

/* gradient top accent bar */
.ef-card::before {
    content: '';
    display: block;
    height: 4px;
    background: linear-gradient(90deg, var(--ef-primary) 0%, var(--ef-accent) 100%);
}

.ef-card > .card-body {
    padding: 34px 38px 38px !important;
}

/* ── Card header ────────────────────────────── */
.ef-card-header { margin-bottom: 30px; text-align: center; }

.ef-card-badge {
    width: 52px; height: 52px;
    background: linear-gradient(140deg, var(--ef-primary-lt), rgba(79,142,247,.12));
    border: 1.5px solid rgba(10,182,155,.22);
    border-radius: 15px;
    display: inline-flex; align-items: center; justify-content: center;
    margin-bottom: 18px;
}
.ef-card-badge i {
    font-size: 1.45rem;
    background: linear-gradient(135deg, var(--ef-primary), var(--ef-accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.ef-card-header h4 {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--ef-heading);
    letter-spacing: -.35px;
    margin: 0 0 7px;
}
.ef-card-header p {
    font-size: .875rem;
    color: var(--ef-muted);
    margin: 0;
}

/* ══════════════════════════════════════════════
   FORM ELEMENTS
══════════════════════════════════════════════ */

/* Section label */
.ef-label {
    display: block;
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .65px;
    text-transform: uppercase;
    color: var(--ef-label);
    margin-bottom: 8px;
}

/* Input */
.ef-input {
    display: block;
    width: 100%;
    background: var(--ef-input-bg) !important;
    border: 1.5px solid var(--ef-input-bd) !important;
    border-radius: var(--ef-input-radius) !important;
    padding: 11.5px 15px !important;
    font-size: .9rem !important;
    font-family: inherit !important;
    color: var(--ef-heading) !important;
    line-height: 1.5 !important;
    height: auto !important;
    transition: border-color .2s ease, box-shadow .2s ease, background .2s ease !important;
    -webkit-appearance: none;
}
.ef-input::placeholder { color: #b5c5d5 !important; }
.ef-input:focus {
    outline: none !important;
    background: #fff !important;
    border-color: var(--ef-primary) !important;
    box-shadow: 0 0 0 4px var(--ef-primary-lt) !important;
}
.ef-input.is-invalid {
    border-color: #f87171 !important;
    box-shadow: 0 0 0 4px rgba(248,113,113,.12) !important;
}

/* Password wrapper */
.ef-pass-wrap { position: relative; }
.ef-pass-wrap .ef-input  { padding-right: 50px !important; }
.ef-eye-btn {
    position: absolute; top: 50%; right: 14px;
    transform: translateY(-50%);
    background: none; border: none; padding: 3px;
    color: var(--ef-muted); cursor: pointer;
    font-size: 1rem; line-height: 1;
    transition: color .18s;
    z-index: 4;
}
.ef-eye-btn:hover { color: var(--ef-primary); }

/* Validation error */
.ef-field-error {
    display: flex; align-items: center; gap: 5px;
    font-size: .75rem; color: #ef4444;
    margin-top: 6px;
}
.ef-field-error i { font-size: .85rem; }

/* Forgot password */
.ef-forgot {
    font-size: .78rem; font-weight: 600;
    color: var(--ef-primary);
    text-decoration: none;
    transition: color .18s;
}
.ef-forgot:hover { color: var(--ef-primary-dk); text-decoration: underline; }

/* ── Remember me ────────────────────────────── */
.ef-remember {
    display: flex; align-items: center; gap: 9px;
    margin-top: 4px;
}
.ef-remember .form-check-input {
    width: 17px !important; height: 17px !important;
    border: 1.5px solid var(--ef-input-bd) !important;
    border-radius: 5px !important;
    margin: 0 !important;
    cursor: pointer;
    accent-color: var(--ef-primary);
    flex-shrink: 0;
}
.ef-remember .form-check-input:checked {
    background-color: var(--ef-primary) !important;
    border-color: var(--ef-primary) !important;
}
.ef-remember-label {
    font-size: .875rem;
    color: var(--ef-body);
    cursor: pointer;
    user-select: none;
    margin: 0;
}

/* ── Hairline divider ───────────────────────── */
.ef-hr {
    border: none;
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, var(--ef-input-bd) 25%, var(--ef-input-bd) 75%, transparent 100%);
    margin: 22px 0;
}

/* ── Sign In button ─────────────────────────── */
.ef-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 13.5px 20px;
    background: linear-gradient(135deg, var(--ef-primary) 0%, #09a88e 100%);
    border: none;
    border-radius: var(--ef-input-radius);
    color: #fff !important;
    font-family: inherit;
    font-size: .95rem;
    font-weight: 700;
    letter-spacing: .05px;
    cursor: pointer;
    box-shadow: 0 4px 16px var(--ef-primary-sh);
    transition: filter .18s, transform .15s, box-shadow .18s;
    text-decoration: none;
}
.ef-btn:hover {
    filter: brightness(1.06);
    transform: translateY(-1.5px);
    box-shadow: 0 8px 28px rgba(10,182,155,.50);
}
.ef-btn:active { transform: translateY(0); filter: brightness(.97); }
.ef-btn-arrow { transition: transform .22s; display: inline-flex; }
.ef-btn:hover .ef-btn-arrow { transform: translateX(4px); }

/* ══════════════════════════════════════════════
   FOOTER
══════════════════════════════════════════════ */
.footer {
    background: transparent !important;
    border-top: 1px solid rgba(255,255,255,.07) !important;
}
.footer p {
    color: rgba(255,255,255,.32) !important;
    font-size: .78rem !important;
}

/* ══════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════ */
@media (max-width: 520px) {
    .ef-card > .card-body { padding: 26px 22px 30px !important; }
    .ef-card-header h4   { font-size: 1.2rem; }
    .ef-logo-text        { font-size: 1.35rem; }
}
</style>




{{-- ── Particles / Hero section ──────────────── --}}
<div class="auth-one-bg-position auth-one-bg" id="auth-particles">
    <div class="bg-overlay"></div>
    <div class="shape">
        <svg xmlns="http://www.w3.org/2000/svg" version="1.1"
             xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
            <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
        </svg>
    </div>
</div>

{{-- ── Logo row ────────────────────────────────── --}}
<div class="row">
    <div class="col-lg-12">
        <div class="ef-logo-row text-center mt-sm-5 mb-4">
            <a href="{{ url('/') }}" class="ef-logo-link">
                <div class="ef-logo-icon">
                    {{-- Lightning bolt SVG (inline — no image dependency) --}}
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

{{-- ── Card row ────────────────────────────────── --}}
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 col-xl-5">

        {{-- ╔══ CARD ══════════════════════════════╗ --}}
        <div class="card ef-card mt-4">
            <div class="card-body">

                {{-- Card header --}}
                <div class="ef-card-header">
                    <div class="ef-card-badge">
                        <i class="ri-shield-keyhole-line"></i>
                    </div>
                    <h4>Welcome back!</h4>
                    <p>Enter your credentials to access Effinic.</p>
                </div>

                {{-- ┌── FORM ─────────────────────────── --}}
                <form method="POST" action="{{ route('login') }}" novalidate autocomplete="on">
                    @csrf

                    {{-- Email ── --}}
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

                    {{-- Password ── --}}
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="password-input" class="ef-label mb-0">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="ef-forgot">
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <div class="ef-pass-wrap">
                            <input
                                type="password"
                                id="password-input"
                                name="password"
                                class="ef-input @error('password') is-invalid @enderror"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >
                            <button
                                type="button"
                                class="ef-eye-btn"
                                onclick="efTogglePass()"
                                aria-label="Show or hide password"
                            >
                                <i class="ri-eye-off-line" id="ef-eye-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="ef-field-error">
                                <i class="ri-error-warning-line"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    {{-- Remember me ── --}}
                    <div class="ef-remember">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="auth-remember-check"
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label for="auth-remember-check" class="ef-remember-label">
                            Keep me signed in
                        </label>
                    </div>

                    {{-- Divider ── --}}
                    <hr class="ef-hr">

                    {{-- Submit ── --}}
                    <button type="submit" class="ef-btn">
                        Sign In
                        <span class="ef-btn-arrow">
                            <i class="ri-arrow-right-line fs-16"></i>
                        </span>
                    </button>

                </form>
                {{-- └── END FORM ──────────────────────── --}}

            </div>{{-- end .card-body --}}
        </div>
        {{-- ╚══ END CARD ══════════════════════════╝ --}}

    </div>
</div>{{-- end card row --}}

{{-- ── Footer ──────────────────────────────────── --}}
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

{{-- ── Velzon Particles JS ──────────────────────── --}}
<script src="{{ asset('assets/libs/particles.js/particles.js') }}"></script>
<script src="{{ asset('assets/js/pages/particles.app.js') }}"></script>

{{-- ── Password toggle ─────────────────────────── --}}
<script>
function efTogglePass() {
    const inp  = document.getElementById('password-input');
    const icon = document.getElementById('ef-eye-icon');
    const show = inp.type === 'password';
    inp.type       = show ? 'text'        : 'password';
    icon.className = show ? 'ri-eye-line' : 'ri-eye-off-line';
}
</script>

@endsection