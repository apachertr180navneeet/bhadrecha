@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-map-pin"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Fuel Pump</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.fuel-pumps.index') }}">Fuel Pumps</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.fuel-pumps.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit me-2"></i>Update Fuel Pump</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.masters.fuel-pumps.update', $fuelPump->id) }}">
                @csrf
                @method('PUT')

                {{-- Pump & Company Details --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-gas-pump"></i> Pump Details
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Fuel Company</label>
                            <select name="fuel_company_id" class="form-select form-select-sm @error('fuel_company_id') is-invalid @enderror">
                                <option value="">Select Fuel Company</option>
                                @foreach($fuelCompanies as $fuelCompany)
                                <option value="{{ $fuelCompany->id }}" {{ old('fuel_company_id', $fuelPump->fuel_company_id) == $fuelCompany->id ? 'selected' : '' }}>{{ $fuelCompany->name }}</option>
                                @endforeach
                            </select>
                            @error('fuel_company_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Fuel Pump Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" value="{{ old('name', $fuelPump->name) }}" placeholder="Enter pump name" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Number</label>
                            <input type="text" name="number" class="form-control form-control-sm @error('number') is-invalid @enderror" value="{{ old('number', $fuelPump->number) }}" placeholder="Pump number / code">
                            @error('number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Owner & Address --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-user"></i> Owner &amp; Address
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Owner Name</label>
                            <input type="text" name="owner_name" class="form-control form-control-sm @error('owner_name') is-invalid @enderror" value="{{ old('owner_name', $fuelPump->owner_name) }}" placeholder="Owner name">
                            @error('owner_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Owner Mobile</label>
                            <input type="text" name="owner_mobile" class="form-control form-control-sm @error('owner_mobile') is-invalid @enderror" value="{{ old('owner_mobile', $fuelPump->owner_mobile) }}" placeholder="Owner mobile number">
                            @error('owner_mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">Address</label>
                            <textarea name="address" class="form-control form-control-sm @error('address') is-invalid @enderror" rows="2" placeholder="Pump address">{{ old('address', $fuelPump->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.masters.fuel-pumps.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Fuel Pump</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
