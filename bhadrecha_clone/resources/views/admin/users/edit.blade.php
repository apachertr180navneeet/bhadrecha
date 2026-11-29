@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-user-check"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit User</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit User</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bx bx-error-circle me-1"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf
        @method('PUT')

        <div class="card billing-panel-card border-0 mb-3">
            <div class="card-body p-3 p-md-4">

                {{-- Personal & Account Credentials --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bx bx-id-card text-primary"></i>
                            <h6 class="mb-0 fw-semibold">Personal &amp; Account Credentials</h6>
                        </div>
                        <span class="badge bg-label-primary">{{ $user->first_name }} {{ $user->last_name }}</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-semibold mb-1">First Name</label>
                            <input type="text"
                                   name="first_name"
                                   class="form-control form-control-sm @error('first_name') is-invalid @enderror"
                                   value="{{ old('first_name', $user->first_name) }}"
                                   placeholder="Enter first name">
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-semibold mb-1">Last Name</label>
                            <input type="text"
                                   name="last_name"
                                   class="form-control form-control-sm @error('last_name') is-invalid @enderror"
                                   value="{{ old('last_name', $user->last_name) }}"
                                   placeholder="Enter last name">
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-semibold mb-1">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control form-control-sm @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}"
                                   placeholder="user@company.com">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label small fw-semibold mb-1">Phone</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control form-control-sm @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="Enter phone number">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">
                                Password <span class="text-muted fw-normal">(Leave blank to keep current)</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control form-control-sm @error('password') is-invalid @enderror"
                                       placeholder="Enter new password">
                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        onclick="togglePassword('password')"
                                        title="Toggle password visibility">
                                    <i class="bx bx-hide"></i>
                                </button>
                            </div>
                            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Confirm Password</label>
                            <div class="input-group input-group-sm">
                                <input type="password"
                                       name="password_confirmation"
                                       id="password_confirmation"
                                       class="form-control form-control-sm"
                                       placeholder="Re-enter new password">
                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        onclick="togglePassword('password_confirmation')"
                                        title="Toggle password visibility">
                                    <i class="bx bx-hide"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Company, Branch & Role Access --}}
                <div class="billing-panel-box mb-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bx bx-buildings text-primary"></i>
                        <h6 class="mb-0 fw-semibold">Company, Branch &amp; Role Access</h6>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Company</label>
                            <select name="company_id" id="company_id" class="form-select form-select-sm @error('company_id') is-invalid @enderror">
                                <option value="">Select Company</option>
                                @foreach(\App\Models\Company::where('status','active')->orWhere('id', $user->company_id)->orderBy('name')->get() as $company)
                                    <option value="{{ $company->id }}" {{ old('company_id', $user->company_id) == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                @endforeach
                            </select>
                            @error('company_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Primary Branch</label>
                            <select name="branch_id" id="branch_id" class="form-select form-select-sm @error('branch_id') is-invalid @enderror">
                                <option value="">Select Primary Branch</option>
                            </select>
                            @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold mb-1">Role</label>
                            <select name="role" class="form-select form-select-sm @error('role') is-invalid @enderror">
                                <option value="">Select Role</option>
                                @foreach($roles->pluck('name') as $role)
                                    <option value="{{ $role }}" {{ old('role', $user->roles->pluck('name')->first()) == $role ? 'selected' : '' }}>{{ $role }}</option>
                                @endforeach
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold mb-1">Accessible Branches (Multi-Branch Access)</label>
                            <select name="branch_ids[]" id="branch_ids" class="form-select form-select-sm w-100 select2 @error('branch_ids') is-invalid @enderror" multiple data-placeholder="Select Accessible Branches">
                            </select>
                            <div class="form-text small">Select all branches this user is authorized to operate across.</div>
                            @error('branch_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Address & Location --}}
                <div class="billing-panel-box-white">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bx bx-map-pin text-primary"></i>
                        <h6 class="mb-0 fw-semibold">Address &amp; Location</h6>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">State</label>
                            <select name="state" id="state" class="form-select form-select-sm @error('state') is-invalid @enderror">
                                <option value="">Select State</option>
                                @foreach(array_keys($states) as $stateName)
                                    <option value="{{ $stateName }}" {{ old('state', $user->state) == $stateName ? 'selected' : '' }}>{{ $stateName }}</option>
                                @endforeach
                            </select>
                            @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">City</label>
                            <select name="city" id="city" class="form-select form-select-sm @error('city') is-invalid @enderror">
                                <option value="">Select City</option>
                            </select>
                            @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold mb-1">Address</label>
                            <textarea name="address"
                                      class="form-control form-control-sm @error('address') is-invalid @enderror"
                                      rows="2"
                                      placeholder="Enter street address">{{ old('address', $user->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

            </div>

            <div class="card-footer d-flex justify-content-end gap-2 bg-transparent border-top px-3 px-md-4 py-3">
                <a href="{{ route('admin.users.index') }}" class="btn erp-btn-cancel btn-sm">
                    <i class="bx bx-x me-1"></i>Cancel
                </a>
                <button type="submit" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-save me-1"></i>Update User
                </button>
            </div>
        </div>
    </form>

</div>
@endsection

@section('script')
<script>
window.togglePassword = function(id) {
    const input = document.getElementById(id);
    const parent = input.closest('.input-group');
    const icon = parent ? parent.querySelector('.bx-hide, .bx-show') : null;
    if (input && icon) {
        if (input.type === 'password') { input.type = 'text'; icon.classList.replace('bx-hide', 'bx-show'); }
        else { input.type = 'password'; icon.classList.replace('bx-show', 'bx-hide'); }
    }
}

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

    const currentAssignedBranches = {!! json_encode(old('branch_ids', $assignedBranchIds ?? [])) !!};

    function loadBranches(companyId, selectedBranchId, selectedBranchName, assignedIds) {
        if (companyId) {
            $.ajax({
                url: '{{ route("admin.users.get-branches") }}',
                type: 'GET',
                data: { company_id: companyId },
                success: function(data) {
                    $('#branch_id').empty().append('<option value="">Select Primary Branch</option>');
                    $('#branch_ids').empty();
                    var found = false;
                    $.each(data, function(key, value) {
                        var selectedPrimary = value.id == selectedBranchId ? 'selected' : '';
                        if (selectedPrimary) found = true;
                        $('#branch_id').append('<option value="' + value.id + '" ' + selectedPrimary + '>' + value.name + '</option>');

                        var selectedAccessible = (assignedIds && assignedIds.includes(value.id)) ? 'selected' : '';
                        $('#branch_ids').append('<option value="' + value.id + '" ' + selectedAccessible + '>' + value.name + '</option>');
                    });
                    if (selectedBranchId && !found && selectedBranchName) {
                        $('#branch_id').append('<option value="' + selectedBranchId + '" selected>' + selectedBranchName + '</option>');
                    }
                    $('#branch_id').trigger('change');
                    $('#branch_ids').trigger('change');
                }
            });
        } else {
            $('#branch_id').empty().append('<option value="">Select Primary Branch</option>').trigger('change');
            $('#branch_ids').empty().trigger('change');
        }
    }

    var initialCompanyId = $('#company_id').val();
    if (initialCompanyId) {
        loadBranches(initialCompanyId, "{{ old('branch_id', $user->branch_id) }}", "{{ $user->branch->name ?? '' }}", currentAssignedBranches);
    }

    $('#company_id').change(function() {
        loadBranches($(this).val(), null, null, []);
    });
});
</script>
@endsection
