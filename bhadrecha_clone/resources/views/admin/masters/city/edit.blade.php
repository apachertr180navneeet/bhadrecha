@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-buildings"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit City</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.city.index') }}">Cities</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.city.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit me-2"></i>Update City</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.masters.city.update', $city->id) }}">
                @csrf @method('PUT')

                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-map-pin"></i> City Details
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">City Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" value="{{ old('name', $city->name) }}" placeholder="Enter city name" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">State <span class="text-danger">*</span></label>
                            <input type="text" name="state" class="form-control form-control-sm @error('state') is-invalid @enderror" value="{{ old('state', $city->state) }}" placeholder="Enter state name" required>
                            @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.masters.city.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update City</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
