@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bxs-truck"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Vehicle</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.vehicles.index') }}">Vehicles</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.vehicles.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit me-2"></i>Update Vehicle</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.masters.vehicles.update', $vehicle->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Vehicle & Owner Details --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bxs-truck"></i> Vehicle &amp; Owner Details
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Vehicle Number <span class="text-danger">*</span></label>
                            <input type="text" name="vehicle_number" class="form-control form-control-sm @error('vehicle_number') is-invalid @enderror" value="{{ old('vehicle_number', $vehicle->vehicle_number) }}" required>
                            @error('vehicle_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Vehicle Type</label>
                            <input type="text" name="vehicle_type" class="form-control form-control-sm @error('vehicle_type') is-invalid @enderror" value="{{ old('vehicle_type', $vehicle->vehicle_type) }}">
                            @error('vehicle_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Make/Model</label>
                            <input type="text" name="make_model" class="form-control form-control-sm @error('make_model') is-invalid @enderror" value="{{ old('make_model', $vehicle->make_model) }}">
                            @error('make_model') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Capacity (Tons)</label>
                            <input type="number" step="0.01" name="capacity_tons" class="form-control form-control-sm @error('capacity_tons') is-invalid @enderror" value="{{ old('capacity_tons', $vehicle->capacity_tons) }}">
                            @error('capacity_tons') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Owner Name</label>
                            <input type="text" name="owner_name" class="form-control form-control-sm @error('owner_name') is-invalid @enderror" value="{{ old('owner_name', $vehicle->owner_name) }}">
                            @error('owner_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Owner Phone</label>
                            <input type="text" name="owner_phone" class="form-control form-control-sm @error('owner_phone') is-invalid @enderror" value="{{ old('owner_phone', $vehicle->owner_phone) }}">
                            @error('owner_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Compliance & Expiry Dates --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-calendar-check"></i> Compliance &amp; Expiry Dates
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Insurance Expiry</label>
                            <input type="date" max="9999-12-31" name="insurance_expiry" class="form-control form-control-sm @error('insurance_expiry') is-invalid @enderror" value="{{ old('insurance_expiry', $vehicle->insurance_expiry?->format('Y-m-d')) }}">
                            @error('insurance_expiry') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Fitness Expiry</label>
                            <input type="date" max="9999-12-31" name="fitness_expiry" class="form-control form-control-sm @error('fitness_expiry') is-invalid @enderror" value="{{ old('fitness_expiry', $vehicle->fitness_expiry?->format('Y-m-d')) }}">
                            @error('fitness_expiry') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Permit Expiry</label>
                            <input type="date" max="9999-12-31" name="permit_expiry" class="form-control form-control-sm @error('permit_expiry') is-invalid @enderror" value="{{ old('permit_expiry', $vehicle->permit_expiry?->format('Y-m-d')) }}">
                            @error('permit_expiry') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Pollution Expiry</label>
                            <input type="date" max="9999-12-31" name="pollution_expiry" class="form-control form-control-sm @error('pollution_expiry') is-invalid @enderror" value="{{ old('pollution_expiry', $vehicle->pollution_expiry?->format('Y-m-d')) }}">
                            @error('pollution_expiry') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Documents --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-file"></i> Documents
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Registration Certificate</label>
                            <input type="file" name="registration_cert" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($vehicle->registration_cert)<div class="mt-2"><img src="{{ $vehicle->registration_cert }}" class="img-thumbnail" height="80" alt="RC"></div>@endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Insurance Document</label>
                            <input type="file" name="insurance_doc" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($vehicle->insurance_doc)<div class="mt-2"><img src="{{ $vehicle->insurance_doc }}" class="img-thumbnail" height="80" alt="Insurance"></div>@endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Fitness Certificate</label>
                            <input type="file" name="fitness_doc" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($vehicle->fitness_doc)<div class="mt-2"><img src="{{ $vehicle->fitness_doc }}" class="img-thumbnail" height="80" alt="Fitness"></div>@endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Permit Document</label>
                            <input type="file" name="permit_doc" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($vehicle->permit_doc)<div class="mt-2"><img src="{{ $vehicle->permit_doc }}" class="img-thumbnail" height="80" alt="Permit"></div>@endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Pollution Certificate</label>
                            <input type="file" name="pollution_cert" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($vehicle->pollution_cert)<div class="mt-2"><img src="{{ $vehicle->pollution_cert }}" class="img-thumbnail" height="80" alt="Pollution"></div>@endif
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.masters.vehicles.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
