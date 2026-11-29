@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-edit-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Service Schedule</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.service-schedule.index') }}">Service Schedule</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.service-schedule.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit-alt me-2"></i>Edit Service Schedule</h5>
            <span class="billing-panel-count">{{ $serviceSchedule->vehicle?->vehicle_number ?? 'Schedule' }}</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.maintenance.service-schedule.update', $serviceSchedule) }}">
                @csrf
                @method('PUT')

                {{-- Vehicle & Service Type --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-car"></i> Vehicle &amp; Service Type
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Vehicle <span class="text-danger">*</span></label>
                            <select name="vehicle_id" class="form-select form-select-sm @error('vehicle_id') is-invalid @enderror" required>
                                <option value="">Select Vehicle</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $serviceSchedule->vehicle_id) == $vehicle->id ? 'selected' : '' }}>{{ $vehicle->vehicle_number }}</option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Service Type <span class="text-danger">*</span></label>
                            <select name="service_type" class="form-select form-select-sm @error('service_type') is-invalid @enderror" required>
                                <option value="">Select Type</option>
                                <option value="Oil Change" {{ old('service_type', $serviceSchedule->service_type) == 'Oil Change' ? 'selected' : '' }}>Oil Change</option>
                                <option value="General Service" {{ old('service_type', $serviceSchedule->service_type) == 'General Service' ? 'selected' : '' }}>General Service</option>
                                <option value="Tire Rotation" {{ old('service_type', $serviceSchedule->service_type) == 'Tire Rotation' ? 'selected' : '' }}>Tire Rotation</option>
                                <option value="Brake Service" {{ old('service_type', $serviceSchedule->service_type) == 'Brake Service' ? 'selected' : '' }}>Brake Service</option>
                                <option value="Transmission" {{ old('service_type', $serviceSchedule->service_type) == 'Transmission' ? 'selected' : '' }}>Transmission</option>
                                <option value="Battery" {{ old('service_type', $serviceSchedule->service_type) == 'Battery' ? 'selected' : '' }}>Battery</option>
                                <option value="AC Service" {{ old('service_type', $serviceSchedule->service_type) == 'AC Service' ? 'selected' : '' }}>AC Service</option>
                                <option value="Engine" {{ old('service_type', $serviceSchedule->service_type) == 'Engine' ? 'selected' : '' }}>Engine</option>
                                <option value="Other" {{ old('service_type', $serviceSchedule->service_type) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('service_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Status</label>
                            <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror">
                                <option value="upcoming" {{ old('status', $serviceSchedule->status) == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                                <option value="overdue" {{ old('status', $serviceSchedule->status) == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                <option value="completed" {{ old('status', $serviceSchedule->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('status', $serviceSchedule->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Schedule & Last Service --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-calendar"></i> Schedule &amp; Last Service
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Scheduled Date</label>
                            <input type="date" max="9999-12-31" name="scheduled_date" class="form-control form-control-sm @error('scheduled_date') is-invalid @enderror" value="{{ old('scheduled_date', $serviceSchedule->scheduled_date?->format('Y-m-d')) }}">
                            @error('scheduled_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Scheduled KM</label>
                            <input type="number" step="0.01" min="0" name="scheduled_km" class="form-control form-control-sm @error('scheduled_km') is-invalid @enderror" value="{{ old('scheduled_km', $serviceSchedule->scheduled_km) }}">
                            @error('scheduled_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Last Service Date</label>
                            <input type="date" max="9999-12-31" name="last_service_date" class="form-control form-control-sm @error('last_service_date') is-invalid @enderror" value="{{ old('last_service_date', $serviceSchedule->last_service_date?->format('Y-m-d')) }}">
                            @error('last_service_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Last Service KM</label>
                            <input type="number" step="0.01" min="0" name="last_service_km" class="form-control form-control-sm @error('last_service_km') is-invalid @enderror" value="{{ old('last_service_km', $serviceSchedule->last_service_km) }}">
                            @error('last_service_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Service Interval & Notes --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-time-five"></i> Service Interval &amp; Notes
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Interval (Days)</label>
                            <input type="number" min="0" name="interval_days" class="form-control form-control-sm @error('interval_days') is-invalid @enderror" value="{{ old('interval_days', $serviceSchedule->interval_days) }}">
                            @error('interval_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Interval (KM)</label>
                            <input type="number" step="0.01" min="0" name="interval_km" class="form-control form-control-sm @error('interval_km') is-invalid @enderror" value="{{ old('interval_km', $serviceSchedule->interval_km) }}">
                            @error('interval_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Notes</label>
                            <textarea name="notes" class="form-control form-control-sm @error('notes') is-invalid @enderror" rows="2">{{ old('notes', $serviceSchedule->notes) }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.maintenance.service-schedule.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
