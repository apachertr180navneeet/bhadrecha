@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-user-plus"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Consignor</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.consignors.index') }}">Consignors</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.consignors.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit me-2"></i>Update Consignor</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.masters.consignors.update', $consignor->id) }}">
                @csrf
                @method('PUT')

                @if(auth()->user()->isSuperAdmin())
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-buildings"></i> Company &amp; Branch
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Company <span class="text-danger">*</span></label>
                            <select name="company_id" id="company_id" class="form-select form-select-sm @error('company_id') is-invalid @enderror" required>
                                <option value="">Select Company</option>
                                @foreach(\App\Models\Company::where('status','active')->orWhere('id', $consignor->company_id)->get() as $c)
                                    <option value="{{ $c->id }}" {{ old('company_id', $consignor->company_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                            @error('company_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Branch</label>
                            <select name="branch_id" id="branch_id" class="form-select form-select-sm @error('branch_id') is-invalid @enderror">
                                <option value="">Select Branch</option>
                            </select>
                            @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                @endif

                {{-- Basic & Contact Details --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-id-card"></i> Basic &amp; Contact Details
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Vendor Code</label>
                            <input type="text" name="vendor_code" class="form-control form-control-sm @error('vendor_code') is-invalid @enderror" value="{{ old('vendor_code', $consignor->vendor_code) }}">
                            @error('vendor_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" value="{{ old('name', $consignor->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-sm @error('phone') is-invalid @enderror" value="{{ old('phone', $consignor->phone) }}">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm @error('email') is-invalid @enderror" value="{{ old('email', $consignor->email) }}">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">GSTIN</label>
                            <input type="text" name="gstin" class="form-control form-control-sm @error('gstin') is-invalid @enderror" value="{{ old('gstin', $consignor->gstin) }}">
                            @error('gstin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Address & Location --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-map-pin"></i> Address &amp; Location
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">City</label>
                            <input type="text" name="city" class="form-control form-control-sm @error('city') is-invalid @enderror" value="{{ old('city', $consignor->city) }}">
                            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">State</label>
                            <input type="text" name="state" class="form-control form-control-sm @error('state') is-invalid @enderror" value="{{ old('state', $consignor->state) }}">
                            @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Pincode</label>
                            <input type="text" name="pincode" class="form-control form-control-sm @error('pincode') is-invalid @enderror" value="{{ old('pincode', $consignor->pincode) }}">
                            @error('pincode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">Address</label>
                            <textarea name="address" class="form-control form-control-sm @error('address') is-invalid @enderror" rows="2">{{ old('address', $consignor->address) }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.masters.consignors.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Consignor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
@if(auth()->user()->isSuperAdmin())
<script>
    $(document).ready(function() {
        function loadBranches(companyId, selectedBranchId, selectedBranchName) {
            if (companyId) {
                $.ajax({
                    url: '{{ url("admin/users/get-branches") }}/' + companyId,
                    type: 'GET',
                    success: function(data) {
                        $('#branch_id').empty();
                        $('#branch_id').append('<option value="">Select Branch</option>');
                        var found = false;
                        $.each(data, function(key, branch) {
                            var selected = branch.id == selectedBranchId ? 'selected' : '';
                            if (selected) found = true;
                            $('#branch_id').append('<option value="' + branch.id + '" ' + selected + '>' + branch.name + '</option>');
                        });
                        if (selectedBranchId && !found && selectedBranchName) {
                            $('#branch_id').append('<option value="' + selectedBranchId + '" selected>' + selectedBranchName + '</option>');
                        }
                        $('#branch_id').trigger('change');
                    }
                });
            } else {
                $('#branch_id').empty();
                $('#branch_id').append('<option value="">Select Branch</option>').trigger('change');
            }
        }

        var initialCompanyId = $('#company_id').val();
        if (initialCompanyId) {
            loadBranches(initialCompanyId, "{{ old('branch_id', $consignor->branch_id) }}", "{{ $consignor->branch->name ?? '' }}");
        }

        $('#company_id').change(function() {
            loadBranches($(this).val(), null);
        });
    });
</script>
@endif
@endsection
