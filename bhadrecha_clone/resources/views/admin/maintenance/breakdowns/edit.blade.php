@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-error-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Breakdown Record</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.breakdowns.index') }}">Breakdowns</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.breakdowns.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit me-2"></i>Update Breakdown Record</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.maintenance.breakdowns.update', $breakdown) }}">
                @csrf
                @method('PUT')

                {{-- Incident Details --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-car"></i> Incident Details
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Vehicle <span class="text-danger">*</span></label>
                            <select name="vehicle_id" class="form-select form-select-sm @error('vehicle_id') is-invalid @enderror" required>
                                <option value="">Select Vehicle</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $breakdown->vehicle_id) == $vehicle->id ? 'selected' : '' }}>{{ $vehicle->vehicle_number }}</option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Driver</label>
                            <select name="driver_id" class="form-select form-select-sm @error('driver_id') is-invalid @enderror">
                                <option value="">Select Driver (optional)</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}" {{ old('driver_id', $breakdown->driver_id) == $driver->id ? 'selected' : '' }}>{{ $driver->name }} ({{ $driver->phone }})</option>
                                @endforeach
                            </select>
                            @error('driver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Issue Type <span class="text-danger">*</span></label>
                            <select name="issue_type" class="form-select form-select-sm @error('issue_type') is-invalid @enderror" required>
                                <option value="">Select Issue</option>
                                <option value="Engine" {{ old('issue_type', $breakdown->issue_type) == 'Engine' ? 'selected' : '' }}>Engine</option>
                                <option value="Transmission" {{ old('issue_type', $breakdown->issue_type) == 'Transmission' ? 'selected' : '' }}>Transmission</option>
                                <option value="Electrical" {{ old('issue_type', $breakdown->issue_type) == 'Electrical' ? 'selected' : '' }}>Electrical</option>
                                <option value="Tire" {{ old('issue_type', $breakdown->issue_type) == 'Tire' ? 'selected' : '' }}>Tire</option>
                                <option value="Brake" {{ old('issue_type', $breakdown->issue_type) == 'Brake' ? 'selected' : '' }}>Brake</option>
                                <option value="Clutch" {{ old('issue_type', $breakdown->issue_type) == 'Clutch' ? 'selected' : '' }}>Clutch</option>
                                <option value="Cooling System" {{ old('issue_type', $breakdown->issue_type) == 'Cooling System' ? 'selected' : '' }}>Cooling System</option>
                                <option value="Suspension" {{ old('issue_type', $breakdown->issue_type) == 'Suspension' ? 'selected' : '' }}>Suspension</option>
                                <option value="Battery" {{ old('issue_type', $breakdown->issue_type) == 'Battery' ? 'selected' : '' }}>Battery</option>
                                <option value="Fuel System" {{ old('issue_type', $breakdown->issue_type) == 'Fuel System' ? 'selected' : '' }}>Fuel System</option>
                                <option value="Body" {{ old('issue_type', $breakdown->issue_type) == 'Body' ? 'selected' : '' }}>Body</option>
                                <option value="Other" {{ old('issue_type', $breakdown->issue_type) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('issue_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Breakdown Date <span class="text-danger">*</span></label>
                            <input type="date" max="9999-12-31" name="breakdown_date" class="form-control form-control-sm @error('breakdown_date') is-invalid @enderror" value="{{ old('breakdown_date', $breakdown->breakdown_date?->format('Y-m-d')) }}" required>
                            @error('breakdown_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Breakdown Time</label>
                            <input type="time" name="breakdown_time" class="form-control form-control-sm @error('breakdown_time') is-invalid @enderror" value="{{ old('breakdown_time', $breakdown->breakdown_time) }}">
                            @error('breakdown_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Severity <span class="text-danger">*</span></label>
                            <select name="severity" class="form-select form-select-sm @error('severity') is-invalid @enderror" required>
                                <option value="minor" {{ old('severity', $breakdown->severity) == 'minor' ? 'selected' : '' }}>Minor</option>
                                <option value="major" {{ old('severity', $breakdown->severity) == 'major' ? 'selected' : '' }}>Major</option>
                                <option value="critical" {{ old('severity', $breakdown->severity) == 'critical' ? 'selected' : '' }}>Critical</option>
                            </select>
                            @error('severity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label small fw-bold text-dark mb-1">Description</label>
                        <textarea name="description" class="form-control form-control-sm @error('description') is-invalid @enderror" rows="2">{{ old('description', $breakdown->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- Location & Coordinates --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-map-pin"></i> Location &amp; Coordinates
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Location <span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control form-control-sm @error('location') is-invalid @enderror" value="{{ old('location', $breakdown->location) }}" required>
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Latitude</label>
                            <input type="text" name="latitude" class="form-control form-control-sm @error('latitude') is-invalid @enderror" value="{{ old('latitude', $breakdown->latitude) }}">
                            @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Longitude</label>
                            <input type="text" name="longitude" class="form-control form-control-sm @error('longitude') is-invalid @enderror" value="{{ old('longitude', $breakdown->longitude) }}">
                            @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Repair & Resolution Info --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-wrench"></i> Repair &amp; Resolution Info
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Workshop / Vendor</label>
                            <select name="vendor_id" class="form-select form-select-sm @error('vendor_id') is-invalid @enderror">
                                <option value="">Select Vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}" {{ old('vendor_id', $breakdown->vendor_id) == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                @endforeach
                            </select>
                            @error('vendor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Repair Cost (₹)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text erp-rupee-prefix">₹</span>
                                <input type="number" step="0.01" min="0" name="repair_cost" class="form-control @error('repair_cost') is-invalid @enderror" value="{{ old('repair_cost', $breakdown->repair_cost) }}">
                            </div>
                            @error('repair_cost') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Downtime (Hours)</label>
                            <input type="number" step="0.5" min="0" name="downtime_hours" class="form-control form-control-sm @error('downtime_hours') is-invalid @enderror" value="{{ old('downtime_hours', $breakdown->downtime_hours) }}">
                            @error('downtime_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Status</label>
                            <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror">
                                <option value="reported" {{ old('status', $breakdown->status) == 'reported' ? 'selected' : '' }}>Reported</option>
                                <option value="in_progress" {{ old('status', $breakdown->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="resolved" {{ old('status', $breakdown->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="towed" {{ old('status', $breakdown->status) == 'towed' ? 'selected' : '' }}>Towed</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-dark mb-1">Resolution Notes</label>
                            <textarea name="resolution_notes" class="form-control form-control-sm @error('resolution_notes') is-invalid @enderror" rows="2">{{ old('resolution_notes', $breakdown->resolution_notes) }}</textarea>
                            @error('resolution_notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.maintenance.breakdowns.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Record</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
