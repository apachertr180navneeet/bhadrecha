@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-edit-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Maintenance Record</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.maintenance-history.index') }}">Maintenance History</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.maintenance-history.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit-alt me-2"></i>Edit Maintenance Record</h5>
            <span class="billing-panel-count">{{ $maintenanceHistory->vehicle?->vehicle_number ?? 'Record' }}</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.maintenance.maintenance-history.update', $maintenanceHistory) }}">
                @csrf
                @method('PUT')

                {{-- Service & Vendor Details --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-wrench"></i> Service &amp; Vendor Details
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Vehicle <span class="text-danger">*</span></label>
                            <select name="vehicle_id" class="form-select form-select-sm @error('vehicle_id') is-invalid @enderror" required>
                                <option value="">Select Vehicle</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $maintenanceHistory->vehicle_id) == $vehicle->id ? 'selected' : '' }}>{{ $vehicle->vehicle_number }}</option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Service Type <span class="text-danger">*</span></label>
                            <select name="service_type" class="form-select form-select-sm @error('service_type') is-invalid @enderror" required>
                                <option value="">Select Type</option>
                                <option value="Oil Change" {{ old('service_type', $maintenanceHistory->service_type) == 'Oil Change' ? 'selected' : '' }}>Oil Change</option>
                                <option value="General Service" {{ old('service_type', $maintenanceHistory->service_type) == 'General Service' ? 'selected' : '' }}>General Service</option>
                                <option value="Tire Replacement" {{ old('service_type', $maintenanceHistory->service_type) == 'Tire Replacement' ? 'selected' : '' }}>Tire Replacement</option>
                                <option value="Brake Service" {{ old('service_type', $maintenanceHistory->service_type) == 'Brake Service' ? 'selected' : '' }}>Brake Service</option>
                                <option value="Transmission" {{ old('service_type', $maintenanceHistory->service_type) == 'Transmission' ? 'selected' : '' }}>Transmission</option>
                                <option value="Battery Replacement" {{ old('service_type', $maintenanceHistory->service_type) == 'Battery Replacement' ? 'selected' : '' }}>Battery Replacement</option>
                                <option value="AC Service" {{ old('service_type', $maintenanceHistory->service_type) == 'AC Service' ? 'selected' : '' }}>AC Service</option>
                                <option value="Engine Repair" {{ old('service_type', $maintenanceHistory->service_type) == 'Engine Repair' ? 'selected' : '' }}>Engine Repair</option>
                                <option value="Clutch Replacement" {{ old('service_type', $maintenanceHistory->service_type) == 'Clutch Replacement' ? 'selected' : '' }}>Clutch Replacement</option>
                                <option value="Electrical Repair" {{ old('service_type', $maintenanceHistory->service_type) == 'Electrical Repair' ? 'selected' : '' }}>Electrical Repair</option>
                                <option value="Body Repair" {{ old('service_type', $maintenanceHistory->service_type) == 'Body Repair' ? 'selected' : '' }}>Body Repair</option>
                                <option value="Other" {{ old('service_type', $maintenanceHistory->service_type) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('service_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Service Date <span class="text-danger">*</span></label>
                            <input type="date" max="9999-12-31" name="service_date" class="form-control form-control-sm @error('service_date') is-invalid @enderror" value="{{ old('service_date', $maintenanceHistory->service_date?->format('Y-m-d')) }}" required>
                            @error('service_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Current KM</label>
                            <input type="number" step="0.01" min="0" max="9999999999.99" name="current_km" class="form-control form-control-sm @error('current_km') is-invalid @enderror" value="{{ old('current_km', $maintenanceHistory->current_km) }}">
                            @error('current_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Vendor</label>
                            <select name="vendor_id" class="form-select form-select-sm @error('vendor_id') is-invalid @enderror">
                                <option value="">Select Vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}" {{ old('vendor_id', $maintenanceHistory->vendor_id) == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }} {{ $vendor->vendor_code ? '(' . $vendor->vendor_code . ')' : '' }}</option>
                                @endforeach
                            </select>
                            @error('vendor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Cost (₹)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text erp-rupee-prefix">₹</span>
                                <input type="number" step="0.01" min="0" max="9999999999.99" name="cost" class="form-control @error('cost') is-invalid @enderror" value="{{ old('cost', $maintenanceHistory->cost) }}">
                            </div>
                            @error('cost') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label small fw-bold text-dark mb-1">Description</label>
                        <textarea name="description" class="form-control form-control-sm @error('description') is-invalid @enderror" rows="2">{{ old('description', $maintenanceHistory->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Linked Records --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-link"></i> Linked Records (Optional)
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Service Schedule</label>
                            <select name="service_schedule_id" class="form-select form-select-sm @error('service_schedule_id') is-invalid @enderror">
                                <option value="">None</option>
                                @foreach($serviceSchedules as $schedule)
                                    <option value="{{ $schedule->id }}" {{ old('service_schedule_id', $maintenanceHistory->service_schedule_id) == $schedule->id ? 'selected' : '' }}>{{ $schedule->service_type }} - {{ $schedule->vehicle?->vehicle_number }} ({{ $schedule->scheduled_date?->format('d-m-Y') }})</option>
                                @endforeach
                            </select>
                            @error('service_schedule_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Spare Part Used</label>
                            <select name="spare_part_id" class="form-select form-select-sm @error('spare_part_id') is-invalid @enderror">
                                <option value="">None</option>
                                @foreach($spareParts as $part)
                                    <option value="{{ $part->id }}" {{ old('spare_part_id', $maintenanceHistory->spare_part_id) == $part->id ? 'selected' : '' }}>{{ $part->name }} ({{ $part->part_number ?: 'No part #' }})</option>
                                @endforeach
                            </select>
                            @error('spare_part_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Status</label>
                            <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror">
                                <option value="completed" {{ old('status', $maintenanceHistory->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="pending" {{ old('status', $maintenanceHistory->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="cancelled" {{ old('status', $maintenanceHistory->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Next Service & Notes --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-calendar-plus"></i> Next Service &amp; Notes (Optional)
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Next Service Date</label>
                            <input type="date" max="9999-12-31" name="next_service_date" class="form-control form-control-sm @error('next_service_date') is-invalid @enderror" value="{{ old('next_service_date', $maintenanceHistory->next_service_date?->format('Y-m-d')) }}">
                            @error('next_service_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Next Service KM</label>
                            <input type="number" step="0.01" min="0" max="9999999999.99" name="next_service_km" class="form-control form-control-sm @error('next_service_km') is-invalid @enderror" value="{{ old('next_service_km', $maintenanceHistory->next_service_km) }}">
                            @error('next_service_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Notes</label>
                            <textarea name="notes" class="form-control form-control-sm @error('notes') is-invalid @enderror" rows="2">{{ old('notes', $maintenanceHistory->notes) }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.maintenance.maintenance-history.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Record</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
