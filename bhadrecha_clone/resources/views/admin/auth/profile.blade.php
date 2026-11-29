@extends('admin.layouts.app')

@section('style')
<style>
    .profile-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }
    .profile-page-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #062E39;
        margin: 0;
        letter-spacing: -0.02em;
    }
    .profile-page-sub {
        font-size: 0.82rem;
        color: #64748B;
        margin: 0.15rem 0 0;
    }
    .btn-pw-shortcut {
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
    .btn-pw-shortcut:hover {
        background: #062E39;
        color: #ffffff !important;
        border-color: #062E39;
    }

    /* Left Summary Card */
    .profile-summary-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(6, 46, 57, 0.04);
    }
    .profile-cover-banner {
        height: 92px;
        background:
            radial-gradient(circle at 88% 20%, rgba(253, 85, 35, 0.28) 0%, transparent 45%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        position: relative;
    }
    .profile-avatar-wrap {
        position: relative;
        width: 96px;
        height: 96px;
        margin: -48px auto 0.75rem;
    }
    .profile-avatar-img {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ffffff;
        box-shadow: 0 4px 14px rgba(6, 46, 57, 0.18);
        background: #F8FAFC;
    }
    .profile-avatar-edit {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #FD5523;
        border: 2px solid #ffffff;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.9rem;
        box-shadow: 0 2px 6px rgba(253, 85, 35, 0.35);
        transition: transform 0.15s ease;
    }
    .profile-avatar-edit:hover {
        transform: scale(1.08);
    }
    .profile-role-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
        background: rgba(253, 85, 35, 0.1);
        color: #FD5523;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }
    .profile-meta-list {
        border-top: 1px solid #F1F5F9;
        margin-top: 1.1rem;
        padding-top: 0.9rem;
        text-align: left;
    }
    .profile-meta-item {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.45rem 0;
        font-size: 0.82rem;
        color: #334155;
    }
    .profile-meta-icon {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        background: rgba(6, 46, 57, 0.06);
        color: #062E39;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    /* Right Form Card */
    .profile-form-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(6, 46, 57, 0.04);
        position: relative;
        overflow: hidden;
    }
    .profile-form-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #062E39 0%, #0E5A6D 55%, #FD5523 100%);
    }
    .profile-section-title {
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: #062E39;
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 0.9rem;
        padding-bottom: 0.45rem;
        border-bottom: 1px solid #F1F5F9;
    }
    .profile-section-title i {
        color: #FD5523;
        font-size: 1rem;
    }
    .erp-field-label {
        font-size: 0.79rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.35rem;
        display: block;
    }
    .profile-form-card .form-control,
    .profile-form-card .form-select {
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
    .profile-form-card .form-select {
        padding-right: 2.25rem !important;
    }
    .profile-form-card .form-control:focus,
    .profile-form-card .form-select:focus {
        background-color: #ffffff;
        border-color: #062E39;
        box-shadow: 0 0 0 3px rgba(6, 46, 57, 0.09);
    }
    .btn-erp-save {
        height: 40px;
        padding: 0 1.4rem;
        border-radius: 8px;
        background: linear-gradient(135deg, #062E39 0%, #0A4150 100%);
        border: none;
        color: #ffffff;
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
        color: #ffffff;
    }

    /* Custom Upload Box */
    .erp-upload-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.9rem;
        padding: 0.75rem 1rem;
        border: 1.5px dashed #CBD5E1;
        border-radius: 10px;
        background: #F8FAFC;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .erp-upload-box:hover {
        border-color: #062E39;
        background: rgba(6, 46, 57, 0.03);
    }
    .erp-upload-left {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 0;
    }
    .erp-upload-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        background: rgba(253, 85, 35, 0.1);
        color: #FD5523;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .erp-upload-title {
        font-size: 0.83rem;
        font-weight: 600;
        color: #0F172A;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .erp-upload-sub {
        font-size: 0.73rem;
        color: #64748B;
    }
    .erp-upload-btn {
        padding: 0.38rem 0.85rem;
        border-radius: 7px;
        background: #062E39;
        color: #FFFFFF;
        font-size: 0.76rem;
        font-weight: 600;
        flex-shrink: 0;
        transition: background-color 0.15s ease;
    }
    .erp-upload-box:hover .erp-upload-btn {
        background: #FD5523;
    }
</style>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="profile-page-header">
        <div>
            <h4 class="profile-page-title">My Profile</h4>
            <p class="profile-page-sub">Manage your personal details, contact information, and profile photo</p>
        </div>
        <a href="{{ route('admin.change.password') }}" class="btn-pw-shortcut">
            <i class="bx bx-key"></i>
            <span>Change Password</span>
        </a>
    </div>

    <div class="row g-3">
        <!-- Left Profile Summary Card -->
        <div class="col-12 col-lg-4">
            <div class="profile-summary-card text-center">
                <div class="profile-cover-banner"></div>
                <div class="px-3 pb-4">
                    <div class="profile-avatar-wrap">
                        @if($user->avatar)
                            <img src="{{ asset($user->avatar) }}" alt="Profile Avatar" class="profile-avatar-img" id="user-image">
                        @else
                            <img src="{{ asset('assets/admin/img/avatars/1.png') }}" alt="Profile Avatar" class="profile-avatar-img" id="user-image">
                        @endif
                        <label for="avatar" class="profile-avatar-edit" title="Change Profile Photo">
                            <i class="bx bx-camera"></i>
                        </label>
                    </div>

                    <h5 class="mb-1 fw-bold" style="color: #0F172A; font-size: 1.05rem;">
                        {{ trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: ($user->full_name ?? 'Admin User') }}
                    </h5>
                    @php
                        $profileRole = ucwords(strtolower($user->getRoleNames()->first() ?: ($user->role ?? 'Admin')));
                    @endphp
                    <div class="mb-2">
                        <span class="profile-role-pill">
                            <i class="bx bx-shield-quarter"></i>
                            {{ $profileRole }}
                        </span>
                    </div>

                    <div class="profile-meta-list">
                        <div class="profile-meta-item">
                            <span class="profile-meta-icon"><i class="bx bx-envelope"></i></span>
                            <span class="text-truncate" title="{{ $user->email }}">{{ $user->email }}</span>
                        </div>
                        <div class="profile-meta-item">
                            <span class="profile-meta-icon"><i class="bx bx-phone"></i></span>
                            <span>{{ $user->phone ?: 'Not provided' }}</span>
                        </div>
                        <div class="profile-meta-item">
                            <span class="profile-meta-icon"><i class="bx bx-map-pin"></i></span>
                            <span>
                                @if($user->city || $user->state)
                                    {{ trim(($user->city ?? '') . ($user->city && $user->state ? ', ' : '') . ($user->state ?? '')) }}
                                @else
                                    Location not set
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Edit Form Card -->
        <div class="col-12 col-lg-8">
            <div class="profile-form-card">
                <div class="card-body p-4">
                    <form action="{{ route('admin.update.profile') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="profile-section-title">
                            <i class="bx bx-user-circle"></i>
                            <span>Personal Information</span>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="erp-field-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control" placeholder="Enter First Name" value="{{ old('first_name', $user->first_name) }}" required>
                                @error('first_name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="erp-field-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control" placeholder="Enter Last Name" value="{{ old('last_name', $user->last_name) }}" required>
                                @error('last_name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="erp-field-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" placeholder="Enter Phone Number" value="{{ old('phone', $user->phone) }}" required>
                                @error('phone')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="erp-field-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="Enter Email Address" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="profile-section-title">
                            <i class="bx bx-map"></i>
                            <span>Location &amp; Profile Photo</span>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="erp-field-label">State</label>
                                <select name="state" id="state" class="form-select">
                                    <option value="">Select State</option>
                                    @foreach(array_keys($states) as $stateName)
                                        <option value="{{ $stateName }}" {{ old('state', $user->state) == $stateName ? 'selected' : '' }}>{{ $stateName }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="erp-field-label">City</label>
                                <select name="city" id="city" class="form-select">
                                    <option value="">Select City</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="erp-field-label">Upload Profile Picture</label>
                                <input type="file" name="avatar" accept="image/*" class="d-none" id="avatar" onchange="if(this.files && this.files[0]) { document.getElementById('user-image').src = window.URL.createObjectURL(this.files[0]); document.getElementById('avatar-file-name').textContent = this.files[0].name; }">
                                <label for="avatar" class="erp-upload-box mb-0">
                                    <div class="erp-upload-left">
                                        <span class="erp-upload-icon">
                                            <i class="bx bx-cloud-upload"></i>
                                        </span>
                                        <div style="min-width: 0;">
                                            <div class="erp-upload-title" id="avatar-file-name">Click to upload profile photo</div>
                                            <div class="erp-upload-sub">PNG, JPG or WEBP • Square image recommended</div>
                                        </div>
                                    </div>
                                    <span class="erp-upload-btn">Browse File</span>
                                </label>
                                @error('avatar')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-end gap-2 pt-2 border-top" style="border-color: #F1F5F9 !important;">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light border px-3" style="height: 40px; display: inline-flex; align-items: center; border-radius: 8px; font-weight: 600; color: #475569;">
                                Cancel
                            </a>
                            <button type="submit" class="btn-erp-save">
                                <i class="bx bx-check-circle fs-5"></i>
                                <span>Save Changes</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        const stateSelect = document.getElementById('state');
        const citySelect = document.getElementById('city');
        const currentCity = "{{ $user->city }}";

        function loadCities() {
            const selectedState = stateSelect.value;
            citySelect.innerHTML = '<option value="">Select City</option>';
            if (!selectedState) return;
            $.ajax({
                url: '{{ route("admin.users.get-cities") }}',
                type: 'GET',
                data: { state: selectedState },
                success: function(data) {
                    citySelect.innerHTML = '<option value="">Select City</option>';
                    data.forEach(city => {
                        const option = document.createElement('option');
                        option.value = city;
                        option.textContent = city;
                        if (city === currentCity) option.selected = true;
                        citySelect.appendChild(option);
                    });
                }
            });
        }

        $('#state').on('change', function() { loadCities(); });
        if (stateSelect.value) { loadCities(); }
    });
</script>
@endsection
