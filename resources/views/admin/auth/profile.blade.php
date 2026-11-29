@extends('admin.layouts.app')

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

    {{-- Active Device Sessions --}}
    <div class="card fuel-table-card border-0 mt-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-devices text-primary"></i>
                <h6 class="mb-0 fw-semibold">My Active Device Sessions</h6>
                <span class="badge bg-label-primary">{{ isset($activeDevices) ? $activeDevices->count() : 0 }}</span>
            </div>
            <span class="text-muted small">
                Limit: {{ $user->device_limit ? $user->device_limit . ' Device(s)' : 'Unlimited' }}
            </span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Device</th>
                        <th>Type</th>
                        <th>IP Address</th>
                        <th>Location</th>
                        <th>Last Active</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $currentSid = session()->getId(); @endphp
                    @forelse($activeDevices ?? [] as $dev)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ $dev->device_name ?: 'Unknown Device' }}
                                    @if($dev->session_id === $currentSid)
                                        <span class="badge bg-label-success ms-1">Current</span>
                                    @endif
                                </div>
                                <div class="text-muted small">{{ $dev->os }} &middot; {{ $dev->browser }} {{ $dev->browser_version }}</div>
                            </td>
                            <td><span class="badge bg-label-info text-uppercase">{{ $dev->device_type ?? 'desktop' }}</span></td>
                            <td class="text-muted">{{ $dev->ip_address ?: '-' }}</td>
                            <td class="text-muted small">
                                {{ $dev->location_label }}
                                @if($dev->location_source)
                                    <span class="badge bg-label-secondary ms-1 text-uppercase">{{ $dev->location_source }}</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $dev->last_active_at ? $dev->last_active_at->diffForHumans() : '-' }}</td>
                            <td class="text-center">
                                @if($dev->session_id === $currentSid)
                                    <span class="text-muted small">Active</span>
                                @else
                                    <form action="{{ route('admin.profile.revoke-device', $dev->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Logout This Device">
                                            <i class="bx bx-log-out"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No active device sessions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
