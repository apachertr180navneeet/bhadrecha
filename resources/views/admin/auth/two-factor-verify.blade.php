@extends('admin.layouts.login_layout')

@section('style')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/admin/css/auth.css') }}?v={{ filemtime(public_path('assets/admin/css/auth.css')) }}" />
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
                    <span class="preview-status">2FA Protected</span>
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

    <!-- Right 2FA Form Panel -->
    <div class="col-lg-6 auth-form-panel">
        <div class="auth-card">
            <div class="mobile-brand-header">
                <img src="{{ asset('assets/admin/img/bhadrecha-logo.svg') }}" alt="{{ config('app.name') }}">
            </div>

            <div class="auth-card-badge">
                <i class="bx bx-shield-quarter"></i>
                <span>Google Authenticator 2FA</span>
            </div>

            <div class="auth-card-header">
                <h2>Two-Factor Verification</h2>
                <p>Enter the 6-digit code from Google Authenticator for <strong class="text-dark">{{ $user->email }}</strong></p>
            </div>

            <form action="{{ route('admin.2fa.verify.post') }}" method="POST" autocomplete="off">
                @csrf
                <div class="mb-4">
                    <label for="one_time_password" class="form-label-compact">Authenticator Code</label>
                    <div class="erp-input-group">
                        <span class="erp-input-icon"><i class="bx bx-key"></i></span>
                        <input
                            type="text"
                            id="one_time_password"
                            name="one_time_password"
                            class="form-control otp-input"
                            inputmode="numeric"
                            pattern="[0-9]{6}"
                            maxlength="6"
                            placeholder="000000"
                            autofocus
                            required
                        >
                    </div>
                    @error('one_time_password')
                        <div class="text-danger mt-1 auth-error-text">{{ $message }}</div>
                    @enderror
                    <div class="text-muted mt-2 auth-helper-text">
                        Open the Google Authenticator app on your device to get your 6-digit code.
                    </div>
                </div>

                <button class="btn-erp-submit" type="submit">
                    <span>Verify &amp; Sign In</span>
                    <i class="bx bx-right-arrow-alt fs-5"></i>
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('admin.2fa.cancel') }}" class="back-login-link">
                    <i class="bx bx-arrow-back me-1"></i> Back to Login
                </a>
            </div>

            <p class="text-center mt-4 mb-0 d-lg-none auth-mobile-footer">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.getElementById('one_time_password')?.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
    });
</script>
@endsection
