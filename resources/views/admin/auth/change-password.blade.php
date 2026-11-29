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
        padding: 0 0.95rem;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #CBD5E1;
        color: #062E39 !important;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none !important;
        box-shadow: 0 1px 3px rgba(6, 46, 57, 0.05);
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
        box-shadow: 0 2px 10px rgba(6, 46, 57, 0.05);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .erp-card-head-dark {
        background:
            radial-gradient(circle at 90% 20%, rgba(253, 85, 35, 0.22) 0%, transparent 45%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        padding: 0.9rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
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
    .erp-head-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #E2E8F0;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .erp-head-badge i {
        color: #34D399;
    }

    .erp-field-label {
        font-size: 0.79rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.38rem;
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
    .erp-pw-group:hover {
        border-color: #CBD5E1;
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
        min-height: 41px;
        padding: 0.48rem 0.5rem 0.48rem 0 !important;
        font-size: 0.85rem;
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
        color: #FD5523;
    }

    /* Segmented Strength Meter */
    .pw-strength-segments {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 5px;
        margin-top: 0.5rem;
    }
    .pw-seg {
        height: 4px;
        border-radius: 4px;
        background: #E2E8F0;
        transition: background-color 0.2s ease;
    }

    .erp-pw-footer {
        background: #F8FAFC;
        border-top: 1px solid #E2E8F0;
        padding: 0.85rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: auto;
    }
    .erp-forgot-inline {
        font-size: 0.78rem;
        font-weight: 600;
        color: #062E39 !important;
        text-decoration: none !important;
    }
    .erp-forgot-inline:hover {
        color: #FD5523 !important;
        text-decoration: underline !important;
    }

    /* Rules Checklist */
    .pw-rule-list {
        list-style: none;
        padding: 0;
        margin: 0 0 1rem;
        display: grid;
        gap: 0.55rem;
    }
    .pw-rule-item {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.8rem;
        color: #475569;
        padding: 0.52rem 0.75rem;
        border-radius: 8px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        transition: all 0.16s ease;
    }
    .pw-rule-item i {
        font-size: 1rem;
        color: #94A3B8;
        transition: color 0.16s ease;
    }
    .pw-rule-item.is-valid {
        background: rgba(16, 185, 129, 0.08);
        border-color: rgba(16, 185, 129, 0.3);
        color: #065F46;
        font-weight: 600;
    }
    .pw-rule-item.is-valid i {
        color: #10B981;
    }
    .erp-security-note {
        margin-top: auto;
        background: rgba(6, 46, 57, 0.04);
        border: 1px solid rgba(6, 46, 57, 0.12);
        border-left: 3px solid #FD5523;
        border-radius: 8px;
        padding: 0.65rem 0.85rem;
        font-size: 0.77rem;
        color: #334155;
        line-height: 1.45;
    }

    .btn-erp-save {
        height: 39px;
        padding: 0 1.3rem;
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

    <div class="row g-3 align-items-stretch">
        <!-- Password Form Card -->
        <div class="col-12 col-lg-7">
            <form action="{{ route('admin.update.password') }}" method="POST" class="erp-pw-card">
                @csrf
                <div class="erp-card-head-dark">
                    <h6><i class="bx bx-lock-alt"></i> Update Account Credentials</h6>
                    <span class="erp-head-badge"><i class="bx bx-check-shield"></i> Encrypted</span>
                </div>

                <div class="card-body p-4 flex-grow-1">
                    <div class="mb-3">
                        <label for="oldPassword" class="erp-field-label">Current Password <span class="text-danger">*</span></label>
                        <div class="erp-pw-group">
                            <span class="erp-pw-icon"><i class="bx bx-lock-open-alt"></i></span>
                            <input name="old_password" type="password" class="form-control" id="oldPassword" placeholder="Enter your current password" required>
                            <span class="erp-pw-toggle" onclick="togglePwField('oldPassword', 'oldPwIcon')" title="Show/Hide">
                                <i class="bx bx-hide" id="oldPwIcon"></i>
                            </span>
                        </div>
                        @error('old_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="newPassword" class="erp-field-label mb-0">New Password <span class="text-danger">*</span></label>
                                <span id="pwStrengthLabel" style="font-size: 0.72rem; font-weight: 700;"></span>
                            </div>
                            <div class="erp-pw-group">
                                <span class="erp-pw-icon"><i class="bx bx-lock-alt"></i></span>
                                <input name="new_password" type="password" class="form-control" id="newPassword" placeholder="New password" required>
                                <span class="erp-pw-toggle" onclick="togglePwField('newPassword', 'newPwIcon')" title="Show/Hide">
                                    <i class="bx bx-hide" id="newPwIcon"></i>
                                </span>
                            </div>
                            <div class="pw-strength-segments" id="pwStrengthSegments">
                                <div class="pw-seg"></div>
                                <div class="pw-seg"></div>
                                <div class="pw-seg"></div>
                                <div class="pw-seg"></div>
                            </div>
                            @error('new_password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="confirmPassword" class="erp-field-label mb-0">Confirm Password <span class="text-danger">*</span></label>
                                <span id="pwMatchLabel" style="font-size: 0.72rem; font-weight: 700;"></span>
                            </div>
                            <div class="erp-pw-group">
                                <span class="erp-pw-icon"><i class="bx bx-check-shield"></i></span>
                                <input name="new_password_confirmation" type="password" class="form-control" id="confirmPassword" placeholder="Re-enter password" required>
                                <span class="erp-pw-toggle" onclick="togglePwField('confirmPassword', 'confirmPwIcon')" title="Show/Hide">
                                    <i class="bx bx-hide" id="confirmPwIcon"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="erp-pw-footer">
                    <a href="{{ route('admin.forget.password.get') }}" class="erp-forgot-inline">
                        <i class="bx bx-help-circle me-1"></i>Forgot current password?
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light border px-3" style="height: 39px; display: inline-flex; align-items: center; border-radius: 8px; font-weight: 600; color: #475569;">
                            Cancel
                        </a>
                        <button type="submit" class="btn-erp-save">
                            <i class="bx bx-check-circle fs-6"></i>
                            <span>Update Password</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Security Guidelines Card -->
        <div class="col-12 col-lg-5">
            <div class="erp-pw-card">
                <div class="erp-card-head-dark">
                    <h6><i class="bx bx-shield-quarter"></i> Password Requirements</h6>
                    <span class="erp-head-badge" id="pwRulesCounter">0 / 4 Met</span>
                </div>
                <div class="card-body p-3 d-flex flex-column flex-grow-1">
                    <p class="text-muted mb-2" style="font-size: 0.79rem;">Follow these rules for a strong, secure password:</p>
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

                    <div class="erp-security-note">
                        <i class="bx bx-info-circle me-1" style="color: #FD5523;"></i>
                        <strong>Security Tip:</strong> Avoid reusing your email or previous passwords across ERP accounts.
                    </div>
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
    const segments = document.querySelectorAll('#pwStrengthSegments .pw-seg');
    const label = document.getElementById('pwStrengthLabel');
    const matchLabel = document.getElementById('pwMatchLabel');
    const rulesCounter = document.getElementById('pwRulesCounter');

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
            matchLabel.textContent = 'Match';
            matchLabel.style.color = '#10B981';
        } else {
            matchLabel.textContent = 'Mismatch';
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
        rulesCounter.textContent = score + ' / 4 Met';

        const colors = ['#E2E8F0', '#EF4444', '#F59E0B', '#0EA5E9', '#10B981'];
        const texts = ['', 'Weak', 'Fair', 'Good', 'Strong'];
        const activeColor = val ? colors[score] : '#E2E8F0';

        segments.forEach((seg, idx) => {
            seg.style.backgroundColor = (val && idx < score) ? activeColor : '#E2E8F0';
        });

        label.textContent = val ? texts[score] : '';
        label.style.color = activeColor;
        checkMatch();
    });

    confirmPw.addEventListener('input', checkMatch);
});
</script>
@endsection
