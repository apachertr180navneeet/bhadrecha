@extends('admin.layouts.login_layout')

@section('style')
<style>
    .twofa-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(155deg, #041E25 0%, #062E39 55%, #0A4150 100%);
        padding: 1.5rem;
    }
    .twofa-card {
        width: 100%;
        max-width: 440px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
        padding: 2.25rem 2rem;
    }
    .twofa-icon-wrap {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: rgba(253, 85, 35, 0.12);
        color: #FD5523;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 1rem;
    }
    .twofa-otp-input {
        font-size: 1.75rem;
        letter-spacing: 0.45em;
        text-align: center;
        font-weight: 700;
        padding: 0.75rem 1rem;
        border-radius: 10px;
        border: 1.5px solid #CBD5E1;
    }
    .twofa-otp-input:focus {
        border-color: #FD5523;
        box-shadow: 0 0 0 0.2rem rgba(253, 85, 35, 0.18);
    }
    .btn-twofa-submit {
        background: #FD5523;
        border-color: #FD5523;
        color: #ffffff;
        font-weight: 600;
        padding: 0.75rem 1.25rem;
        border-radius: 10px;
    }
    .btn-twofa-submit:hover {
        background: #e24719;
        border-color: #e24719;
        color: #ffffff;
    }
</style>
@endsection

@section('content')
<div class="twofa-page">
    <div class="twofa-card">
        <div class="text-center mb-4">
            <div class="twofa-icon-wrap">
                <i class="bx bx-shield-quarter"></i>
            </div>
            <h4 class="fw-bold mb-1" style="color: #0F172A;">Two-Factor Authentication</h4>
            <p class="text-muted small mb-0">
                Enter the 6-digit verification code from Google Authenticator for
                <strong class="text-dark">{{ $user->email }}</strong>
            </p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
                <i class="bx bx-error-circle me-1"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.2fa.verify.post') }}" method="POST" autocomplete="off">
            @csrf
            <div class="mb-4">
                <label for="one_time_password" class="form-label fw-semibold small text-uppercase text-muted">
                    Authenticator Code
                </label>
                <input
                    type="text"
                    id="one_time_password"
                    name="one_time_password"
                    class="form-control twofa-otp-input"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    maxlength="6"
                    placeholder="000000"
                    autofocus
                    required
                >
                <div class="form-text text-center mt-2">
                    Open the Google Authenticator app on your device to view your 6-digit code.
                </div>
            </div>

            <button type="submit" class="btn btn-twofa-submit w-100 mb-3">
                <i class="bx bx-check-circle me-1"></i> Verify &amp; Sign In
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('admin.2fa.cancel') }}" class="text-muted small text-decoration-none">
                <i class="bx bx-arrow-back me-1"></i> Back to Login
            </a>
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
