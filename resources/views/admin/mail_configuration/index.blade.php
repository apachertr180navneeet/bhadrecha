@extends('admin.layouts.app')

@section('style')
<style>
    .mail-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .mail-page-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #062E39;
        margin: 0;
        letter-spacing: -0.02em;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .mail-page-title i {
        color: #FD5523;
        font-size: 1.35rem;
    }
    .mail-page-sub {
        font-size: 0.82rem;
        color: #64748B;
        margin: 0.2rem 0 0;
    }
    .erp-user-switcher {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 9px;
        padding: 0.35rem 0.65rem;
        box-shadow: 0 1px 3px rgba(6, 46, 57, 0.04);
    }
    .erp-user-switcher label {
        font-size: 0.76rem;
        font-weight: 700;
        color: #64748B;
        margin: 0;
        white-space: nowrap;
    }
    .erp-user-switcher select {
        min-height: 32px;
        height: auto !important;
        padding: 0.25rem 2rem 0.25rem 0.6rem !important;
        line-height: 1.4 !important;
        font-size: 0.8rem;
        font-weight: 600;
        color: #062E39;
        border: 1px solid #E2E8F0;
        border-radius: 7px;
        background-color: #F8FAFC;
    }

    /* Cards */
    .erp-mail-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(6, 46, 57, 0.04);
        position: relative;
        overflow: hidden;
    }
    .erp-mail-card-accent::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #062E39 0%, #0E5A6D 55%, #FD5523 100%);
    }
    .erp-card-head {
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid #F1F5F9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .erp-card-head-dark {
        background:
            radial-gradient(circle at 90% 20%, rgba(253, 85, 35, 0.2) 0%, transparent 45%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        padding: 0.85rem 1.15rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .erp-card-head-dark h6 {
        color: #FFFFFF;
        margin: 0;
        font-size: 0.86rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }
    .erp-card-head-dark h6 i {
        color: #FF784E;
        font-size: 1.05rem;
    }
    .erp-modal-close {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }
    .erp-modal-close:hover {
        background: #FD5523;
        border-color: #FD5523;
        color: #FFFFFF;
    }

    .erp-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.7rem;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 700;
    }
    .erp-status-pill.is-active {
        background: rgba(16, 185, 129, 0.12);
        color: #059669;
    }
    .erp-status-pill.is-default {
        background: rgba(245, 158, 11, 0.14);
        color: #D97706;
    }

    /* Provider Preset Buttons */
    .provider-preset-btn {
        background: #F8FAFC !important;
        border: 1.5px solid #E2E8F0 !important;
        border-radius: 9px !important;
        color: #334155 !important;
        padding: 0.6rem 0.75rem !important;
        font-size: 0.82rem !important;
        font-weight: 600 !important;
        box-shadow: none !important;
        transition: all 0.15s ease !important;
    }
    .provider-preset-btn:hover {
        border-color: #062E39 !important;
        background: rgba(6, 46, 57, 0.04) !important;
        color: #062E39 !important;
        transform: none !important;
    }
    .provider-preset-btn.active {
        background: linear-gradient(135deg, #062E39 0%, #0A4150 100%) !important;
        border-color: #062E39 !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(6, 46, 57, 0.2) !important;
    }
    .provider-preset-btn.active i {
        color: #FF784E !important;
    }

    /* Form Controls */
    .erp-field-label {
        font-size: 0.79rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.35rem;
        display: block;
    }
    .erp-mail-card .form-control,
    .erp-mail-card .form-select {
        min-height: 40px;
        height: auto !important;
        padding: 0.48rem 0.8rem !important;
        line-height: 1.45 !important;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 0.85rem;
        color: #0F172A;
        background-color: #F8FAFC;
        transition: all 0.15s ease;
    }
    .erp-mail-card .form-select {
        padding-right: 2.25rem !important;
    }
    .erp-mail-card .form-control:focus,
    .erp-mail-card .form-select:focus {
        background-color: #ffffff;
        border-color: #062E39;
        box-shadow: 0 0 0 3px rgba(6, 46, 57, 0.09);
    }
    .erp-pw-group {
        display: flex;
        align-items: stretch;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        background: #F8FAFC;
        overflow: hidden;
        transition: all 0.15s ease;
    }
    .erp-pw-group:focus-within {
        background: #ffffff;
        border-color: #062E39;
        box-shadow: 0 0 0 3px rgba(6, 46, 57, 0.09);
    }
    .erp-pw-group .form-control {
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }
    .erp-pw-toggle {
        border: none !important;
        background: transparent !important;
        color: #64748B !important;
        padding: 0 0.85rem !important;
        box-shadow: none !important;
        display: inline-flex;
        align-items: center;
    }
    .erp-pw-toggle:hover {
        color: #062E39 !important;
        transform: none !important;
    }
    .form-check-input:checked {
        background-color: #062E39;
        border-color: #062E39;
    }

    /* Buttons */
    .btn-erp-primary {
        height: 40px;
        padding: 0 1.35rem;
        border-radius: 8px;
        background: linear-gradient(135deg, #062E39 0%, #0A4150 100%);
        border: none;
        color: #ffffff !important;
        font-size: 0.84rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        box-shadow: 0 3px 10px rgba(6, 46, 57, 0.2);
        transition: all 0.16s ease;
        cursor: pointer;
    }
    .btn-erp-primary:hover {
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
        box-shadow: 0 4px 14px rgba(253, 85, 35, 0.3);
        transform: translateY(-1px);
    }
    .btn-erp-test {
        height: 40px;
        padding: 0 1.15rem;
        border-radius: 8px;
        background: rgba(253, 85, 35, 0.09);
        border: 1px solid rgba(253, 85, 35, 0.3);
        color: #FD5523 !important;
        font-size: 0.84rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        transition: all 0.16s ease;
        cursor: pointer;
    }
    .btn-erp-test:hover {
        background: #FD5523;
        border-color: #FD5523;
        color: #ffffff !important;
    }

    /* Instructions List */
    .erp-steps-list {
        list-style: none;
        padding: 0;
        margin: 0 0 0.85rem;
        counter-reset: step-counter;
    }
    .erp-steps-list li {
        counter-increment: step-counter;
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        margin-bottom: 0.55rem;
        font-size: 0.8rem;
        color: #334155;
        line-height: 1.45;
    }
    .erp-steps-list li::before {
        content: counter(step-counter);
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: rgba(253, 85, 35, 0.12);
        color: #FD5523;
        font-size: 0.7rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }
    .erp-smtp-tip {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-left: 3px solid #062E39;
        border-radius: 8px;
        padding: 0.6rem 0.8rem;
        font-size: 0.77rem;
        color: #334155;
    }
</style>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mail-page-header">
        <div>
            <h4 class="mail-page-title">
                <i class="bx bx-envelope"></i>
                <span>Email Configuration</span>
            </h4>
            <p class="mail-page-sub">Configure personal SMTP or Gmail credentials so emails dispatch directly from your account</p>
        </div>

        @if($isSuperAdmin && count($userList) > 0)
        <div class="erp-user-switcher">
            <label for="user_id_select"><i class="bx bx-user-check me-1" style="color: #FD5523;"></i>User:</label>
            <form method="GET" action="{{ route('admin.mail-configuration.index') }}" class="mb-0">
                <select name="user_id" id="user_id_select" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($userList as $u)
                        <option value="{{ $u->id }}" {{ $user->id == $u->id ? 'selected' : '' }}>
                            {{ $u->full_name }} ({{ $u->email }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3">
        <!-- Configuration Form Column -->
        <div class="col-lg-8">
            <div class="erp-mail-card erp-mail-card-accent mb-4">
                <div class="erp-card-head">
                    <h6 class="mb-0 fw-bold" style="color: #062E39; font-size: 0.95rem;">
                        <i class="bx bx-slider-alt me-2" style="color: #FD5523;"></i>SMTP &amp; Mail Server Settings
                    </h6>
                    <span class="erp-status-pill {{ $config->is_configured ? 'is-active' : 'is-default' }}">
                        <i class="bx {{ $config->is_configured ? 'bx-check-circle' : 'bx-info-circle' }}"></i>
                        {{ $config->is_configured ? 'Active & Configured' : 'Using System Default Mailer' }}
                    </span>
                </div>

                <div class="card-body p-4">
                    <!-- Quick Provider Selector -->
                    <div class="mb-4">
                        <label class="erp-field-label mb-2">Email Provider Preset</label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <button type="button" class="btn w-100 d-flex align-items-center justify-content-center gap-2 provider-preset-btn {{ ($config->provider ?? '') === 'gmail' ? 'active' : '' }}" data-provider="gmail">
                                    <i class="bx bxl-google text-danger fs-5"></i>
                                    <span>Google Gmail</span>
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn w-100 d-flex align-items-center justify-content-center gap-2 provider-preset-btn {{ ($config->provider ?? '') === 'outlook' ? 'active' : '' }}" data-provider="outlook">
                                    <i class="bx bxl-microsoft text-info fs-5"></i>
                                    <span>Microsoft Outlook</span>
                                </button>
                            </div>
                            <div class="col-md-4">
                                <button type="button" class="btn w-100 d-flex align-items-center justify-content-center gap-2 provider-preset-btn {{ ($config->provider ?? '') === 'custom' ? 'active' : '' }}" data-provider="custom">
                                    <i class="bx bx-server text-secondary fs-5"></i>
                                    <span>Custom SMTP</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.mail-configuration.update') }}" id="mailConfigForm">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                        <input type="hidden" name="provider" id="providerInput" value="{{ old('provider', $config->provider ?? 'smtp') }}">

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="erp-field-label">SMTP Host <span class="text-danger">*</span></label>
                                <input type="text" name="mail_host" id="mail_host" class="form-control @error('mail_host') is-invalid @enderror" value="{{ old('mail_host', $config->mail_host ?? 'smtp.gmail.com') }}" placeholder="e.g. smtp.gmail.com" required>
                                @error('mail_host')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="erp-field-label">SMTP Port <span class="text-danger">*</span></label>
                                <input type="number" name="mail_port" id="mail_port" class="form-control @error('mail_port') is-invalid @enderror" value="{{ old('mail_port', $config->mail_port ?? 587) }}" placeholder="587" required>
                                @error('mail_port')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label class="erp-field-label">Encryption</label>
                                <select name="mail_encryption" id="mail_encryption" class="form-select @error('mail_encryption') is-invalid @enderror">
                                    <option value="tls" {{ old('mail_encryption', $config->mail_encryption ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (Port 587)</option>
                                    <option value="ssl" {{ old('mail_encryption', $config->mail_encryption) === 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                                    <option value="none" {{ (old('mail_encryption', $config->mail_encryption) === null || old('mail_encryption', $config->mail_encryption) === 'none') ? 'selected' : '' }}>None</option>
                                </select>
                                @error('mail_encryption')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-8">
                                <label class="erp-field-label">Email / Username <span class="text-danger">*</span></label>
                                <input type="email" name="mail_username" id="mail_username" class="form-control @error('mail_username') is-invalid @enderror" value="{{ old('mail_username', $config->mail_username ?? $user->email) }}" placeholder="your-email@example.com" required>
                                @error('mail_username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12">
                                <label class="erp-field-label">
                                    SMTP Password / App Password
                                    @if($config->has_password)
                                        <span class="badge bg-label-success ms-2" style="font-size: 0.7rem;"><i class="bx bx-check-shield me-1"></i>Saved &amp; Encrypted</span>
                                    @else
                                        <span class="text-danger">*</span>
                                    @endif
                                </label>
                                <div class="erp-pw-group">
                                    <input type="password" name="mail_password" id="mail_password" class="form-control @error('mail_password') is-invalid @enderror" placeholder="{{ $config->has_password ? '•••••••••••••••• (Leave blank to keep existing)' : 'Enter SMTP password or App Password' }}" {{ $config->has_password ? '' : 'required' }}>
                                    <button class="erp-pw-toggle" type="button" id="togglePasswordBtn" title="Show/Hide Password">
                                        <i class="bx bx-show" id="passwordIcon"></i>
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">Passwords are encrypted at rest with AES-256 and never logged or exposed.</small>
                                @error('mail_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="erp-field-label">From Email Address</label>
                                <input type="email" name="mail_from_address" id="mail_from_address" class="form-control @error('mail_from_address') is-invalid @enderror" value="{{ old('mail_from_address', $config->mail_from_address ?? $user->email) }}" placeholder="e.g. {{ $user->email }}">
                                <small class="text-muted" style="font-size: 0.73rem;">Must be authorized on your mail server.</small>
                                @error('mail_from_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="erp-field-label">From Sender Name</label>
                                <input type="text" name="mail_from_name" id="mail_from_name" class="form-control @error('mail_from_name') is-invalid @enderror" value="{{ old('mail_from_name', $config->mail_from_name ?? $user->full_name) }}" placeholder="e.g. {{ $user->full_name }}">
                                @error('mail_from_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-12 mt-2">
                                <div class="p-2.5 px-3 rounded-3" style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 0.65rem 0.9rem;">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $config->is_active ?? true) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="is_active" style="font-size: 0.82rem; color: #334155;">
                                            Enable user-wise sending <span class="text-muted fw-normal">(If disabled, the system fallback mailer will be used)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top flex-wrap gap-2" style="border-color: #F1F5F9 !important;">
                            <button type="button" class="btn-erp-test" id="openTestModalBtn">
                                <i class="bx bx-paper-plane fs-6"></i>
                                <span>Test Email Connection</span>
                            </button>
                            <button type="submit" class="btn-erp-primary">
                                <i class="bx bx-save fs-6"></i>
                                <span>Save Configuration</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Information & Status Column -->
        <div class="col-lg-4">
            <!-- Connection Status Card -->
            <div class="erp-mail-card mb-3">
                <div class="erp-card-head-dark">
                    <h6><i class="bx bx-pulse"></i> Connection Status</h6>
                </div>
                <div class="card-body p-3">
                    @if($config->last_tested_at)
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted small">Status</span>
                            @if($config->last_test_status === 'success')
                                <span class="badge bg-success"><i class="bx bx-check me-1"></i>Operational</span>
                            @else
                                <span class="badge bg-danger"><i class="bx bx-x me-1"></i>Verification Failed</span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted small">Last Tested</span>
                            <span class="small fw-semibold" style="color: #062E39;">{{ $config->last_tested_at->format('d M Y, h:i A') }}</span>
                        </div>
                        @if($config->last_test_message)
                            <div class="p-2 rounded bg-light border mt-2 small text-break" style="font-size: 0.77rem;">
                                <strong>Details:</strong><br>{{ $config->last_test_message }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-3 text-muted">
                            <div class="mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle" style="width: 42px; height: 42px; background: rgba(6, 46, 57, 0.06); color: #062E39;">
                                <i class="bx bx-info-circle fs-4"></i>
                            </div>
                            <div class="small fw-semibold mb-1" style="color: #334155;">Not Tested Yet</div>
                            <span style="font-size: 0.77rem;">Click <strong>Test Email Connection</strong> to verify your SMTP setup.</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Gmail Instructions Card -->
            <div class="erp-mail-card">
                <div class="erp-card-head-dark">
                    <h6><i class="bx bxl-google"></i> Gmail Setup Guide</h6>
                </div>
                <div class="card-body p-3">
                    <p class="mb-2 text-muted" style="font-size: 0.79rem;">For <strong>@gmail.com</strong> or Google Workspace accounts, use an <strong>App Password</strong> instead of your regular password:</p>
                    <ol class="erp-steps-list">
                        <li>Open <a href="https://myaccount.google.com/security" target="_blank" rel="noopener" style="color: #FD5523 !important; font-weight: 600;">Google Account Security</a>.</li>
                        <li>Enable <strong>2-Step Verification</strong> if not active.</li>
                        <li>Search for <strong>"App passwords"</strong> in security settings.</li>
                        <li>Create an App Password (e.g. <em>Transport ERP</em>).</li>
                        <li>Paste the <strong>16-character code</strong> into SMTP Password.</li>
                    </ol>
                    <div class="erp-smtp-tip">
                        <i class="bx bx-bulb me-1" style="color: #FD5523;"></i>
                        <strong>Preset:</strong> <code>smtp.gmail.com</code> • Port <code>587</code> • <code>TLS</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Test Connection Modal -->
<div class="modal fade" id="testEmailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="erp-card-head-dark" style="padding: 1rem 1.25rem;">
                <h6 style="font-size: 0.95rem;"><i class="bx bx-paper-plane"></i> Test Email Dispatch</h6>
                <button type="button" class="erp-modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="bx bx-x"></i></button>
            </div>
            <form id="testEmailForm">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">Send a real-time verification email to confirm your SMTP credentials, port, and security handshake.</p>

                    <div class="mb-3">
                        <label class="erp-field-label">Recipient Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="test_email" id="test_email" class="form-control" value="{{ $user->email }}" required>
                        <small class="text-muted" style="font-size: 0.74rem;">A test message will be dispatched to this address.</small>
                    </div>

                    <div id="testResultFeedback" class="mt-3" style="display:none;"></div>
                </div>
                <div class="modal-footer border-top bg-light py-2 px-4">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="height: 38px; border-radius: 8px; font-weight: 600;">Cancel</button>
                    <button type="submit" class="btn-erp-primary" id="sendTestBtn" style="height: 38px;">
                        <i class="bx bx-send"></i> Dispatch Test Email
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    // Password visibility toggle
    $('#togglePasswordBtn').on('click', function() {
        const input = $('#mail_password');
        const icon = $('#passwordIcon');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('bx-show').addClass('bx-hide');
        } else {
            input.attr('type', 'password');
            icon.removeClass('bx-hide').addClass('bx-show');
        }
    });

    // Provider Presets
    $('.provider-preset-btn').on('click', function() {
        const provider = $(this).data('provider');
        $('#providerInput').val(provider);
        $('.provider-preset-btn').removeClass('active');
        $(this).addClass('active');

        if (provider === 'gmail') {
            $('#mail_host').val('smtp.gmail.com');
            $('#mail_port').val('587');
            $('#mail_encryption').val('tls');
        } else if (provider === 'outlook') {
            $('#mail_host').val('smtp.office365.com');
            $('#mail_port').val('587');
            $('#mail_encryption').val('tls');
        }
    });

    // Open Test Modal
    $('#openTestModalBtn').on('click', function() {
        $('#testResultFeedback').hide().empty();
        $('#testEmailModal').modal('show');
    });

    // Send Test Email AJAX
    $('#testEmailForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $('#sendTestBtn');
        const $feedback = $('#testResultFeedback');

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Testing Connection...');
        $feedback.hide().empty();

        const formData = {
            _token: '{{ csrf_token() }}',
            user_id: '{{ $user->id }}',
            test_email: $('#test_email').val(),
            mail_host: $('#mail_host').val(),
            mail_port: $('#mail_port').val(),
            mail_encryption: $('#mail_encryption').val(),
            mail_username: $('#mail_username').val(),
            mail_password: $('#mail_password').val(),
        };

        $.ajax({
            url: '{{ route("admin.mail-configuration.test") }}',
            method: 'POST',
            data: formData,
            success: function(res) {
                $btn.prop('disabled', false).html('<i class="bx bx-send"></i> Dispatch Test Email');
                if (res.success) {
                    $feedback.html('<div class="alert alert-success py-2 px-3 mb-0 small"><i class="bx bx-check-circle me-1"></i> <strong>Success!</strong> ' + res.message + '</div>').show();
                    setTimeout(function() {
                        location.reload();
                    }, 2500);
                } else {
                    $feedback.html('<div class="alert alert-danger py-2 px-3 mb-0 small"><i class="bx bx-error-circle me-1"></i> <strong>Connection Failed:</strong> ' + res.message + '</div>').show();
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="bx bx-send"></i> Dispatch Test Email');
                let err = 'An unexpected error occurred while testing.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    err = xhr.responseJSON.message;
                }
                $feedback.html('<div class="alert alert-danger py-2 px-3 mb-0 small"><i class="bx bx-error-circle me-1"></i> <strong>Error:</strong> ' + err + '</div>').show();
            }
        });
    });
});
</script>
@endsection
