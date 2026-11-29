@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-buildings"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Company</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.companies.index') }}">Companies</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.companies.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit me-2"></i>Update Company</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form action="{{ route('admin.companies.update', $company->id) }}" method="POST" enctype="multipart/form-data" id="companyForm">
                @csrf
                @method('PUT')

                {{-- Company & Tax Details --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-id-card"></i> Company &amp; Tax Details
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" value="{{ old('name', $company->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm @error('email') is-invalid @enderror" value="{{ old('email', $company->email) }}">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Phone</label>
                            <input type="text" name="phone" class="form-control form-control-sm @error('phone') is-invalid @enderror" value="{{ old('phone', $company->phone) }}">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">GST Number</label>
                            <input type="text" name="gst_number" class="form-control form-control-sm @error('gst_number') is-invalid @enderror" value="{{ old('gst_number', $company->gst_number) }}">
                            @error('gst_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">PAN Number</label>
                            <input type="text" name="pan_number" class="form-control form-control-sm @error('pan_number') is-invalid @enderror" value="{{ old('pan_number', $company->pan_number) }}">
                            @error('pan_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Authorized Signatory / Owner Name</label>
                            <input type="text" name="owner_name" class="form-control form-control-sm @error('owner_name') is-invalid @enderror" value="{{ old('owner_name', $company->owner_name) }}">
                            @error('owner_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">HSN/SAC Code</label>
                            <input type="text" name="hsn_code" class="form-control form-control-sm @error('hsn_code') is-invalid @enderror" value="{{ old('hsn_code', $company->hsn_code) }}">
                            @error('hsn_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">State</label>
                            <select name="state" class="form-select form-select-sm @error('state') is-invalid @enderror">
                                <option value="">-- Select State --</option>
                                @php
                                $indianStates = [
                                    'Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat',
                                    'Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh',
                                    'Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab',
                                    'Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh',
                                    'Uttarakhand','West Bengal',
                                    'Andaman and Nicobar Islands','Chandigarh','Dadra and Nagar Haveli and Daman and Diu',
                                    'Delhi','Jammu and Kashmir','Ladakh','Lakshadweep','Puducherry'
                                ];
                                @endphp
                                @foreach($indianStates as $state)
                                    <option value="{{ $state }}" {{ old('state', $company->state) == $state ? 'selected' : '' }}>{{ $state }}</option>
                                @endforeach
                            </select>
                            @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">Address</label>
                            <textarea name="address" class="form-control form-control-sm @error('address') is-invalid @enderror" rows="2">{{ old('address', $company->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Declaration (For Bills &amp; Invoices)</label>
                            <textarea name="declaration" class="form-control form-control-sm @error('declaration') is-invalid @enderror" rows="2" placeholder="e.g. GST payable by recipient under Reverse Charge (RCM) on GTA services.">{{ old('declaration', $company->declaration) }}</textarea>
                            @error('declaration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Disclaimer</label>
                            <textarea name="disclaimer" class="form-control form-control-sm @error('disclaimer') is-invalid @enderror" rows="2">{{ old('disclaimer', $company->disclaimer) }}</textarea>
                            @error('disclaimer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Logo</label>
                            @if($company->logo)
                            <div class="mb-2"><img src="{{ Str::startsWith($company->logo, 'http') ? $company->logo : asset('uploads/' . $company->logo) }}" alt="Current Logo" class="img-thumbnail erp-logo-preview"></div>
                            @endif
                            <input type="file" name="logo" class="form-control form-control-sm @error('logo') is-invalid @enderror" accept="image/*">
                            @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Bank Details --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-landmark"></i> Bank Details &amp; Signature
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Account Holder Name</label>
                            <input type="text" name="bank_holder_name" class="form-control form-control-sm @error('bank_holder_name') is-invalid @enderror" value="{{ old('bank_holder_name', $company->bank_holder_name) }}">
                            @error('bank_holder_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control form-control-sm @error('bank_name') is-invalid @enderror" value="{{ old('bank_name', $company->bank_name) }}">
                            @error('bank_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Account Number</label>
                            <input type="text" name="bank_account_no" class="form-control form-control-sm @error('bank_account_no') is-invalid @enderror" value="{{ old('bank_account_no', $company->bank_account_no) }}">
                            @error('bank_account_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">IFSC Code</label>
                            <input type="text" name="bank_ifsc" class="form-control form-control-sm @error('bank_ifsc') is-invalid @enderror" value="{{ old('bank_ifsc', $company->bank_ifsc) }}">
                            @error('bank_ifsc')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Branch</label>
                            <input type="text" name="bank_branch" class="form-control form-control-sm @error('bank_branch') is-invalid @enderror" value="{{ old('bank_branch', $company->bank_branch) }}">
                            @error('bank_branch')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Digital Signature</label>
                            @if($company->digital_signature)
                            <div class="mb-2"><img src="{{ Str::startsWith($company->digital_signature, 'http') ? $company->digital_signature : asset('uploads/' . $company->digital_signature) }}" alt="Current Signature" class="img-thumbnail erp-sign-preview"></div>
                            @endif
                            <input type="file" name="digital_signature" class="form-control form-control-sm @error('digital_signature') is-invalid @enderror" accept="image/*">
                            @error('digital_signature')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script>
$(document).ready(function() {
    $('#companyForm').validate({
        rules: {
            name: { required: true, maxlength: 255 },
            email: { email: true },
            phone: { digits: true, minlength: 10, maxlength: 15 }
        },
        messages: {
            name: { required: "Company name is required", maxlength: "Company name cannot exceed 255 characters" },
            email: { email: "Please enter a valid email address" },
            phone: { digits: "Phone number must contain digits only", minlength: "Phone number must be at least 10 digits", maxlength: "Phone number cannot exceed 15 digits" }
        },
        errorPlacement: function(error, element) { error.addClass('invalid-feedback'); error.insertAfter(element); element.addClass('is-invalid'); },
        highlight: function(element) { $(element).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function(element) { $(element).removeClass('is-invalid').addClass('is-valid'); }
    });
});
</script>
@endsection
