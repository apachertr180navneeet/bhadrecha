@extends('admin.layouts.app')

@section('style')
<style>
    .pw-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .pw-page-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #062E39;
        margin: 0;
        letter-spacing: -0.02em;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .pw-page-title i {
        color: #FD5523;
        font-size: 1.35rem;
    }
    .pw-page-sub {
        font-size: 0.82rem;
        color: #64748B;
        margin: 0.15rem 0 0;
    }
    .btn-profile-back {
        height: 36px;
        padding: 0 0.9rem;
        border-radius: 8px;
        background: rgba(6, 46, 57, 0.07);
        border: 1px solid rgba(6, 46, 57, 0.16);
        color: #062E39 !important;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }
    .btn-profile-back:hover {
        background: #062E39;
        color: #ffffff !important;
        border-color: #062E39;
    }

    .erp-pw-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(6, 46, 57, 0.04);
        position: relative;
        overflow: hidden;
    }
    .erp-pw-card-accent::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #062E39 0%, #0E5A6D 55%, #FD5523 100%);
    }
    .erp-card-head-dark {
        background:
            radial-gradient(circle at 90% 20%, rgba(253, 85, 35, 0.22) 0%, transparent 45%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        padding: 0.85rem 1.2rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .erp-card-head-dark h6 {
        color: #FFFFFF;
        margin: 0;
        font-size: 0.88rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }
    .erp-card-head-dark h6 i {
        color: #FF784E;
        font-size: 1.05rem;
    }

    .erp-field-label {
        font-size: 0.79rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.35rem;
        display: block;
    }
    .erp-pw-group {
        display: flex;
        align-items: center;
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
    .erp-pw-icon {
        padding: 0 0.75rem;
        color: #94A3B8;
        font-size: 1.05rem;
        display: inline-flex;
        align-items: center;
    }
    .erp-pw-group:focus-within .erp-pw-icon {
        color: #062E39;
    }
    .erp-pw-group .form-control {
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
        min-height: 40px;
        padding: 0.48rem 0.5rem 0.48rem 0 !important;
        font-size: 0.86rem;
        color: #0F172A;
    }
    .erp-pw-toggle {
        padding: 0 0.8rem;
        color: #94A3B8;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        font-size: 1.05rem;
        user-select: none;
        transition: color 0.15s ease;
    }
    .erp-pw-toggle:hover {
        color: #062E39;
    }

    /* Strength Bar */
    .pw-strength-track {
        height: 4px;
        background: #E2E8F0;
        border-radius: 4px;
        overflow: hidden;
        margin-top: 0.45rem;
    }
    .pw-strength-fill {
        height: 100%;
        width: 0%;
        border-radius: 4px;
        transition: width 0.25s ease, background-color 0.25s ease;
    }

    /* Rules Checklist */
    .pw-rule-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.65rem;
    }
    .pw-rule-item {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.81rem;
        color: #475569;
        padding: 0.5rem 0.7rem;
        border-radius: 8px;
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        transition: all 0.16s ease;
    }
    .pw-rule-item i {
        font-size: 1rem;
        color: #94A3B8;
        transition: color 0.16s ease;
    }
    .pw-rule-item.is-valid {
        background: rgba(16, 185, 129, 0.08);
        border-color: rgba(16, 185, 129, 0.24);
        color: #065F46;
        font-weight: 600;
    }
    .pw-rule-item.is-valid i {
        color: #10B981;
    }

    .btn-erp-save {
        height: 40px;
        padding: 0 1.4rem;
        border-radius: 8px;
        background: linear-gradient(135deg, #062E39 0%, #0A4150 100%);
        border: none;
        color: #ffffff !important;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        box-shadow: 0 3px 10px rgba(6, 46, 57, 0.2);
        transition: all 0.16s ease;
        cursor: pointer;
    }
    .btn-erp-save:hover {
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
        box-shadow: 0 4px 14px rgba(253, 85, 35, 0.3);
        transform: translateY(-1px);
    }
</style>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="pw-page-header">
        <div>
            <h4 class="pw-page-title">
                <i class="bx bx-key"></i>
                <span>Change Password</span>
            </h4>
            <p class="pw-page-sub">Update your account password regularly to keep your admin workspace secure</p>
        </div>
        <a href="{{ route('admin.profile') }}" class="btn-profile-back">
            <i class="bx bx-user"></i>
            <span>Back to Profile</span>
        </a>
    </div>

    <div class="row g-3">
        <!-- Password Form Card -->
        <div class="col-12 col-lg-7">
            <div class="erp-pw-card erp-pw-card-accent">
                <div class="card-body p-4">
                    <form action="{{ route('admin.update.password') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="oldPassword" class="erp-field-label">Current Password <span class="text-danger">*</span></label>
                            <div class="erp-pw-group">
                                <span class="erp-pw-icon"><i class="bx bx-lock-open-alt"></i></span>
                                <input name="old_password" type="password" class="form-control" id="oldPassword" placeholder="Enter current password" required>
                                <span class="erp-pw-toggle" onclick="togglePwField('oldPassword', 'oldPwIcon')" title="Show/Hide">
                                    <i class="bx bx-hide" id="oldPwIcon"></i>
                                </span>
                            </div>
                            @error('old_password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="newPassword" class="erp-field-label mb-0">New Password <span class="text-danger">*</span></label>
                                <span id="pwStrengthLabel" style="font-size: 0.72rem; font-weight: 600; color: #94A3B8;"></span>
                            </div>
                            <div class="erp-pw-group">
                                <span class="erp-pw-icon"><i class="bx bx-lock-alt"></i></span>
                                <input name="new_password" type="password" class="form-control" id="newPassword" placeholder="Enter new password" required>
                                <span class="erp-pw-toggle" onclick="togglePwField('newPassword', 'newPwIcon')" title="Show/Hide">
                                    <i class="bx bx-hide" id="newPwIcon"></i>
                                </span>
                            </div>
                            <div class="pw-strength-track">
                                <div class="pw-strength-fill" id="pwStrengthFill"></div>
                            </div>
                            @error('new_password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="confirmPassword" class="erp-field-label mb-0">Confirm New Password <span class="text-danger">*</span></label>
                                <span id="pwMatchLabel" style="font-size: 0.72rem; font-weight: 600;"></span>
                            </div>
                            <div class="erp-pw-group">
                                <span class="erp-pw-icon"><i class="bx bx-check-shield"></i></span>
                                <input name="new_password_confirmation" type="password" class="form-control" id="confirmPassword" placeholder="Re-enter new password" required>
                                <span class="erp-pw-toggle" onclick="togglePwField('confirmPassword', 'confirmPwIcon')" title="Show/Hide">
                                    <i class="bx bx-hide" id="confirmPwIcon"></i>
                                </span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top" style="border-color: #F1F5F9 !important;">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light border px-3" style="height: 40px; display: inline-flex; align-items: center; border-radius: 8px; font-weight: 600; color: #475569;">
                                Cancel
                            </a>
                            <button type="submit" class="btn-erp-save">
                                <i class="bx bx-check-circle fs-5"></i>
                                <span>Update Password</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Security Guidelines Card -->
        <div class="col-12 col-lg-5">
            <div class="erp-pw-card">
                <div class="erp-card-head-dark">
                    <h6><i class="bx bx-shield-quarter"></i> Password Requirements</h6>
                </div>
                <div class="card-body p-3">
                    <p class="text-muted mb-3" style="font-size: 0.79rem;">Use a strong, unique password to protect your transport &amp; billing records:</p>
                    <ul class="pw-rule-list">
                        <li class="pw-rule-item" id="rule-length">
                            <i class="bx bx-check-circle"></i>
                            <span>At least 8 characters long</span>
                        </li>
                        <li class="pw-rule-item" id="rule-case">
                            <i class="bx bx-check-circle"></i>
                            <span>Contains uppercase &amp; lowercase letters</span>
                        </li>
                        <li class="pw-rule-item" id="rule-num">
                            <i class="bx bx-check-circle"></i>
                            <span>Includes at least one number (0–9)</span>
                        </li>
                        <li class="pw-rule-item" id="rule-sym">
                            <i class="bx bx-check-circle"></i>
                            <span>Includes a special character (@, #, $, !)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
function togglePwField(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bx-hide', 'bx-show');
    } else {
        input.type = 'password';
        icon.classList.replace('bx-show', 'bx-hide');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const newPw = document.getElementById('newPassword');
    const confirmPw = document.getElementById('confirmPassword');
    const fill = document.getElementById('pwStrengthFill');
    const label = document.getElementById('pwStrengthLabel');
    const matchLabel = document.getElementById('pwMatchLabel');

    const rules = {
        length: document.getElementById('rule-length'),
        case: document.getElementById('rule-case'),
        num: document.getElementById('rule-num'),
        sym: document.getElementById('rule-sym'),
    };

    function checkMatch() {
        if (!confirmPw.value) {
            matchLabel.textContent = '';
            return;
        }
        if (newPw.value === confirmPw.value) {
            matchLabel.textContent = 'Passwords match';
            matchLabel.style.color = '#10B981';
        } else {
            matchLabel.textContent = 'Does not match';
            matchLabel.style.color = '#EF4444';
        }
    }

    newPw.addEventListener('input', function() {
        const val = this.value;
        const hasLen = val.length >= 8;
        const hasCase = /[a-z]/.test(val) && /[A-Z]/.test(val);
        const hasNum = /\d/.test(val);
        const hasSym = /[^A-Za-z0-9]/.test(val);

        rules.length.classList.toggle('is-valid', hasLen);
        rules.case.classList.toggle('is-valid', hasCase);
        rules.num.classList.toggle('is-valid', hasNum);
        rules.sym.classList.toggle('is-valid', hasSym);

        const score = [hasLen, hasCase, hasNum, hasSym].filter(Boolean).length;
        if (!val) {
            fill.style.width = '0%';
            label.textContent = '';
        } else if (score <= 1) {
            fill.style.width = '25%';
            fill.style.backgroundColor = '#EF4444';
            label.textContent = 'Weak';
            label.style.color = '#EF4444';
        } else if (score === 2) {
            fill.style.width = '50%';
            fill.style.backgroundColor = '#F59E0B';
            label.textContent = 'Fair';
            label.style.color = '#D97706';
        } else if (score === 3) {
            fill.style.width = '75%';
            fill.style.backgroundColor = '#0EA5E9';
            label.textContent = 'Good';
            label.style.color = '#0284C7';
        } else {
            fill.style.width = '100%';
            fill.style.backgroundColor = '#10B981';
            label.textContent = 'Strong';
            label.style.color = '#059669';
        }
        checkMatch();
    });

    confirmPw.addEventListener('input', checkMatch);
});
</script>
@endsection
