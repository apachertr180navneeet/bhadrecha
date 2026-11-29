@extends('admin.layouts.app')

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
