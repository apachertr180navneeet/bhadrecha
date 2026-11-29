@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-id-card"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Driver</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.drivers.index') }}">Drivers</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.drivers.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit me-2"></i>Update Driver</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.masters.drivers.update', $driver->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Driver & License Details --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-user"></i> Driver &amp; License Details
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Driver ID</label>
                            <input type="text" name="driver_id" class="form-control form-control-sm @error('driver_id') is-invalid @enderror" value="{{ old('driver_id', $driver->driver_id) }}">
                            @error('driver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" value="{{ old('name', $driver->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control form-control-sm @error('phone') is-invalid @enderror" value="{{ old('phone', $driver->phone) }}" required>
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">License Number <span class="text-danger">*</span></label>
                            <input type="text" name="license_number" class="form-control form-control-sm @error('license_number') is-invalid @enderror" value="{{ old('license_number', $driver->license_number) }}" required>
                            @error('license_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">License Expiry</label>
                            <input type="date" max="9999-12-31" name="license_expiry" class="form-control form-control-sm @error('license_expiry') is-invalid @enderror" value="{{ old('license_expiry', $driver->license_expiry?->format('Y-m-d')) }}">
                            @error('license_expiry') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Emergency Contact</label>
                            <input type="text" name="emergency_contact" class="form-control form-control-sm @error('emergency_contact') is-invalid @enderror" value="{{ old('emergency_contact', $driver->emergency_contact) }}">
                            @error('emergency_contact') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Address & Location --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-map-pin"></i> Address &amp; Location
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">City</label>
                            <input type="text" name="city" class="form-control form-control-sm @error('city') is-invalid @enderror" value="{{ old('city', $driver->city) }}">
                            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">State</label>
                            <input type="text" name="state" class="form-control form-control-sm @error('state') is-invalid @enderror" value="{{ old('state', $driver->state) }}">
                            @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">Address</label>
                            <textarea name="address" class="form-control form-control-sm @error('address') is-invalid @enderror" rows="2">{{ old('address', $driver->address) }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                            <label class="form-label small fw-bold text-dark mb-1">License Front</label>
                            <input type="file" name="license_front" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($driver->license_front)
                            <div class="mt-2"><img src="{{ $driver->license_front }}" class="img-thumbnail" height="80" alt="License Front"></div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">License Back</label>
                            <input type="file" name="license_back" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($driver->license_back)
                            <div class="mt-2"><img src="{{ $driver->license_back }}" class="img-thumbnail" height="80" alt="License Back"></div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Aadhar Front</label>
                            <input type="file" name="aadhar_front" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($driver->aadhar_front)
                            <div class="mt-2"><img src="{{ $driver->aadhar_front }}" class="img-thumbnail" height="80" alt="Aadhar Front"></div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Aadhar Back</label>
                            <input type="file" name="aadhar_back" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($driver->aadhar_back)
                            <div class="mt-2"><img src="{{ $driver->aadhar_back }}" class="img-thumbnail" height="80" alt="Aadhar Back"></div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Pan Front</label>
                            <input type="file" name="pan_front" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($driver->pan_front)
                            <div class="mt-2"><img src="{{ $driver->pan_front }}" class="img-thumbnail" height="80" alt="Pan Front"></div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Pan Back</label>
                            <input type="file" name="pan_back" class="form-control form-control-sm" accept="image/jpeg,image/png">
                            @if($driver->pan_back)
                            <div class="mt-2"><img src="{{ $driver->pan_back }}" class="img-thumbnail" height="80" alt="Pan Back"></div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.masters.drivers.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Driver</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
