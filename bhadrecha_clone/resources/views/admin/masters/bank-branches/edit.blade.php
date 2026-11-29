@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-git-branch"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Bank Branch</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.bank-branches.index') }}">Bank Branch Master</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.bank-branches.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit me-2"></i>Update Bank Branch</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.masters.bank-branches.update', $bankBranch->id) }}">
                @csrf
                @method('PUT')

                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-git-branch"></i> Branch Details
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Bank <span class="text-danger">*</span></label>
                            <select name="bank_id" class="form-select form-select-sm @error('bank_id') is-invalid @enderror" required>
                                <option value="">Select Bank</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}" {{ old('bank_id', $bankBranch->bank_id) == $bank->id ? 'selected' : '' }}>{{ $bank->name }}</option>
                                @endforeach
                            </select>
                            @error('bank_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Branch Name <span class="text-danger">*</span></label>
                            <input type="text" name="branch_name" class="form-control form-control-sm @error('branch_name') is-invalid @enderror"
                                   placeholder="e.g., Main Branch" value="{{ old('branch_name', $bankBranch->branch_name) }}" required>
                            @error('branch_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">IFSC Code <span class="text-danger">*</span></label>
                            <input type="text" name="ifsc" class="form-control form-control-sm @error('ifsc') is-invalid @enderror"
                                   placeholder="e.g., SBIN0001234" value="{{ old('ifsc', $bankBranch->ifsc) }}" required>
                            @error('ifsc')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">Address</label>
                            <textarea name="address" class="form-control form-control-sm @error('address') is-invalid @enderror"
                                      rows="2" placeholder="Branch address...">{{ old('address', $bankBranch->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.masters.bank-branches.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Branch</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
