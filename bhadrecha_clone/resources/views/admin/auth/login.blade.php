@extends('admin.layouts.login_layout')

@section('style')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --erp-primary: #062E39;
        --erp-primary-mid: #0A4150;
        --erp-primary-dark: #041E25;
        --erp-accent: #FD5523;
        --erp-accent-soft: rgba(253, 85, 35, 0.14);
        --erp-bg: #F1F5F9;
        --erp-border: #E2E8F0;
        --erp-text: #0F172A;
        --erp-muted: #64748B;
    }

    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        background-color: var(--erp-bg);
        font-family: 'Plus Jakarta Sans', 'Public Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--erp-text);
        -webkit-font-smoothing: antialiased;
    }

    .auth-wrapper {
        min-height: 100vh;
        width: 100%;
        margin: 0;
    }

    /* Left Brand Panel - Rich Deep Teal with Mesh Glow & Dispatch Preview */
    .auth-brand-panel {
        background: linear-gradient(155deg, var(--erp-primary-dark) 0%, var(--erp-primary) 52%, var(--erp-primary-mid) 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 2.75rem 3.5rem;
        position: relative;
        min-height: 100vh;
        overflow: hidden;
    }

    .auth-brand-panel::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(circle at 88% 12%, rgba(253, 85, 35, 0.22) 0%, transparent 40%),
            radial-gradient(circle at 12% 88%, rgba(20, 184, 166, 0.16) 0%, transparent 42%),
            linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 100% 100%, 100% 100%, 36px 36px, 36px 36px;
        pointer-events: none;
    }

    .brand-top, .brand-center, .brand-footer {
        position: relative;
        z-index: 2;
    }

    .brand-logo-wrap {
        display: inline-flex;
        align-items: center;
    }

    .brand-logo-wrap img {
        height: 64px;
        width: auto;
        display: block;
    }

    .brand-center {
        max-width: 540px;
        width: 100%;
    }

    .brand-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.73rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #E2E8F0;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(8px);
        padding: 0.35rem 0.8rem;
        border-radius: 999px;
        margin-bottom: 1.25rem;
    }

    .brand-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--erp-accent);
        box-shadow: 0 0 0 3px rgba(253, 85, 35, 0.28);
    }

    .brand-center h1 {
        color: #ffffff;
        font-size: 2.15rem;
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.03em;
        margin-bottom: 0.85rem;
    }

    .brand-center h1 span {
        color: #FF784E;
    }

    .brand-center > p {
        color: #94A3B8;
        font-size: 0.94rem;
        line-height: 1.6;
        margin-bottom: 1.75rem;
    }

    /* Mini Glass ERP Preview Card */
    .erp-preview-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(12px);
        border-radius: 12px;
        padding: 1.1rem 1.2rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.22);
    }

    .preview-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 0.75rem;
        margin-bottom: 0.85rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.76rem;
        font-weight: 600;
        color: #CBD5E1;
    }

    .preview-status {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        color: #34D399;
        font-size: 0.72rem;
    }

    .preview-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #34D399;
    }

    .preview-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.65rem;
    }

    .preview-stat {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 8px;
        padding: 0.65rem 0.75rem;
    }

    .preview-stat-label {
        font-size: 0.7rem;
        color: #94A3B8;
        margin-bottom: 0.2rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .preview-stat-label i {
        color: #FF784E;
        font-size: 0.85rem;
    }

    .preview-stat-val {
        font-size: 0.88rem;
        font-weight: 700;
        color: #F8FAFC;
    }

    .brand-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.78rem;
        color: #64748B;
    }

    /* Right Form Panel */
    .auth-form-panel {
        background-color: #EEF2F6;
        background-image:
            radial-gradient(circle at 85% 15%, rgba(253, 85, 35, 0.10) 0%, transparent 42%),
            radial-gradient(circle at 15% 85%, rgba(6, 46, 57, 0.11) 0%, transparent 45%),
            radial-gradient(#CBD5E1 1.1px, transparent 1.1px);
        background-size: 100% 100%, 100% 100%, 22px 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1.25rem;
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }

    .auth-form-panel::before {
        content: "";
        position: absolute;
        width: 360px;
        height: 360px;
        border-radius: 50%;
        border: 1px solid rgba(6, 46, 57, 0.07);
        top: -120px;
        right: -120px;
        pointer-events: none;
    }

    .auth-form-panel::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        border: 1px solid rgba(253, 85, 35, 0.09);
        bottom: -90px;
        left: -90px;
        pointer-events: none;
    }

    .auth-card {
        background: rgba(255, 255, 255, 0.97);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(203, 213, 225, 0.85);
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.05), 0 20px 45px -10px rgba(6, 46, 57, 0.12);
        padding: 2.75rem 2.6rem;
        width: 62%;
        min-width: 360px;
        max-width: 560px;
        position: relative;
        z-index: 2;
        overflow: hidden;
    }

    .auth-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--erp-primary) 0%, var(--erp-accent) 100%);
    }

    .auth-card-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--erp-primary);
        background: rgba(6, 46, 57, 0.07);
        padding: 0.25rem 0.65rem;
        border-radius: 6px;
        margin-bottom: 0.85rem;
    }

    .auth-card-header {
        margin-bottom: 1.75rem;
    }

    .auth-card-header h2 {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--erp-text);
        letter-spacing: -0.02em;
        margin-bottom: 0.35rem;
    }

    .auth-card-header p {
        font-size: 0.92rem;
        color: var(--erp-muted);
        margin: 0;
    }

    .form-label-compact {
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.45rem;
        display: block;
    }

    /* Clean Unified Input Group */
    .erp-input-group {
        display: flex;
        align-items: center;
        border: 1px solid var(--erp-border);
        border-radius: 8px;
        background-color: #F8FAFC;
        transition: all 0.18s ease;
        overflow: hidden;
    }

    .erp-input-group:hover {
        border-color: #CBD5E1;
    }

    .erp-input-group:focus-within {
        background-color: #ffffff;
        border-color: var(--erp-primary);
        box-shadow: 0 0 0 3px rgba(6, 46, 57, 0.1);
    }

    .erp-input-icon {
        padding: 0 0.75rem;
        color: #94A3B8;
        display: flex;
        align-items: center;
        font-size: 1.05rem;
        transition: color 0.18s ease;
    }

    .erp-input-group:focus-within .erp-input-icon {
        color: var(--erp-primary);
    }

    .erp-input-group .form-control {
        border: none !important;
        box-shadow: none !important;
        padding: 0.65rem 0.85rem 0.65rem 0;
        font-size: 0.94rem;
        color: var(--erp-text);
        background: transparent !important;
        height: 46px;
    }

    .erp-input-group .form-control::placeholder {
        color: #94A3B8;
        font-size: 0.83rem;
    }

    .erp-toggle-pw {
        padding: 0 0.8rem;
        color: #94A3B8;
        cursor: pointer;
        display: flex;
        align-items: center;
        font-size: 1.05rem;
        user-select: none;
        transition: color 0.15s ease;
    }

    .erp-toggle-pw:hover {
        color: var(--erp-primary);
    }

    .forgot-link {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--erp-primary);
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .forgot-link:hover {
        color: var(--erp-accent);
        text-decoration: underline;
    }

    .form-check-input {
        border-color: #CBD5E1;
        cursor: pointer;
    }

    .form-check-input:checked {
        background-color: var(--erp-primary);
        border-color: var(--erp-primary);
    }

    .btn-erp-submit {
        width: 100%;
        height: 48px;
        background: linear-gradient(135deg, var(--erp-primary) 0%, var(--erp-primary-mid) 100%);
        border: none;
        border-radius: 9px;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        box-shadow: 0 4px 12px rgba(6, 46, 57, 0.22);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .btn-erp-submit:hover,
    .btn-erp-submit:focus {
        background: linear-gradient(135deg, #073845 0%, #0d5062 100%);
        box-shadow: 0 6px 18px rgba(6, 46, 57, 0.28);
        transform: translateY(-1px);
        color: #ffffff;
    }

    .btn-erp-submit i {
        transition: transform 0.2s ease;
    }

    .btn-erp-submit:hover i {
        transform: translateX(3px);
    }

    .btn-erp-submit:active {
        transform: translateY(0);
    }

    .auth-alert {
        font-size: 0.82rem;
        padding: 0.65rem 0.9rem;
        border-radius: 8px;
        margin-bottom: 1.15rem;
    }

    .mobile-brand-header {
        display: none;
        text-align: center;
        margin-bottom: 1.25rem;
    }

    .mobile-brand-header img {
        height: 46px;
        width: auto;
    }

    @media (max-width: 991.98px) {
        .mobile-brand-header {
            display: block;
        }
        .auth-card {
            width: 92%;
            min-width: 0;
            padding: 2rem 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="row g-0 auth-wrapper">
    <!-- Left Brand Panel -->
    <div class="col-lg-6 d-none d-lg-flex auth-brand-panel">
        <div class="brand-top">
            <div class="brand-logo-wrap">
                <img src="{{ asset('assets/admin/img/bhadrecha-logo-dark.svg') }}" alt="{{ config('app.name') }}">
            </div>
        </div>

        <div class="brand-center">
            <div class="brand-pill">
                <span class="brand-pill-dot"></span>
                <span>Logistics &amp; Transport ERP</span>
            </div>
            <h1>Smart fleet, billing &amp; <span>dispatch control.</span></h1>
            <p>Manage bulties, trips, FASTag ledgers, and GST invoicing from one unified, fast-action workspace.</p>

            <div class="erp-preview-card">
                <div class="preview-header">
                    <span><i class="bx bx-grid-alt me-1"></i> Operations Suite</span>
                    <span class="preview-status">System Online</span>
                </div>
                <div class="preview-grid">
                    <div class="preview-stat">
                        <div class="preview-stat-label"><i class="bx bx-receipt"></i> Dispatch</div>
                        <div class="preview-stat-val">Bilty &amp; Trips</div>
                    </div>
                    <div class="preview-stat">
                        <div class="preview-stat-label"><i class="bx bx-car"></i> Fleet</div>
                        <div class="preview-stat-val">FASTag &amp; Fuel</div>
                    </div>
                    <div class="preview-stat">
                        <div class="preview-stat-label"><i class="bx bx-line-chart"></i> Finance</div>
                        <div class="preview-stat-val">GST &amp; Ledgers</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="brand-footer">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}</span>
            <span>Secure Admin Access</span>
        </div>
    </div>

    <!-- Right Login Form Panel -->
    <div class="col-lg-6 auth-form-panel">
        <div class="auth-card">
            <div class="mobile-brand-header">
                <img src="{{ asset('assets/admin/img/bhadrecha-logo.svg') }}" alt="{{ config('app.name') }}">
            </div>

            <div class="auth-card-badge">
                <i class="bx bx-shield-quarter"></i>
                <span>Admin Portal</span>
            </div>

            <div class="auth-card-header">
                <h2>Welcome back</h2>
                <p>Sign in to continue to your dashboard</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show auth-alert" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.75rem;"></button>
                </div>
            @endif

            <form id="formAuthentication" action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                <input type="hidden" name="device_id" id="device_id" value="">
                <input type="hidden" name="geo_latitude" id="geo_latitude" value="">
                <input type="hidden" name="geo_longitude" id="geo_longitude" value="">
                <input type="hidden" name="geo_permission_status" id="geo_permission_status" value="unavailable">
                <div class="mb-3">
                    <label for="email" class="form-label-compact">Email Address</label>
                    <div class="erp-input-group">
                        <span class="erp-input-icon"><i class="bx bx-envelope"></i></span>
                        <input type="text" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger mt-1" style="font-size: 0.78rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label-compact mb-0">Password</label>
                        <a href="{{ route('admin.forget.password.get') }}" class="forgot-link">Forgot password?</a>
                    </div>
                    <div class="erp-input-group">
                        <span class="erp-input-icon"><i class="bx bx-lock-alt"></i></span>
                        <input type="password" id="password" class="form-control" name="password" placeholder="Enter your password" />
                        <span class="erp-toggle-pw" onclick="togglePassword()" title="Show/Hide password">
                            <i class="bx bx-hide" id="toggleIcon"></i>
                        </span>
                    </div>
                    @error('password')
                        <div class="text-danger mt-1" style="font-size: 0.78rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" />
                        <label class="form-check-label" for="remember" style="font-size: 0.82rem; color: #475569; cursor: pointer;">Remember me</label>
                    </div>
                </div>

                <button class="btn-erp-submit" type="submit">
                    <span>Sign in to Workspace</span>
                    <i class="bx bx-right-arrow-alt fs-5"></i>
                </button>
            </form>

            <p class="text-center mt-4 mb-0 d-lg-none" style="font-size: 0.78rem; color: #94A3B8;">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.replace('bx-hide', 'bx-show');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.replace('bx-show', 'bx-hide');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const deviceKey = 'bhadrecha_device_id';
    let deviceId = localStorage.getItem(deviceKey);
    if (!deviceId) {
        deviceId = (window.crypto && typeof window.crypto.randomUUID === 'function')
            ? window.crypto.randomUUID()
            : 'dev-' + Date.now() + '-' + Math.random().toString(36).slice(2, 12);
        localStorage.setItem(deviceKey, deviceId);
    }
    const deviceInput = document.getElementById('device_id');
    if (deviceInput) deviceInput.value = deviceId;

    const statusInput = document.getElementById('geo_permission_status');
    const latInput = document.getElementById('geo_latitude');
    const lngInput = document.getElementById('geo_longitude');

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function (pos) {
                if (latInput) latInput.value = pos.coords.latitude;
                if (lngInput) lngInput.value = pos.coords.longitude;
                if (statusInput) statusInput.value = 'granted';
            },
            function () {
                if (statusInput) statusInput.value = 'denied';
            },
            { enableHighAccuracy: false, timeout: 4500, maximumAge: 60000 }
        );
    }
});
</script>
@endsection
