@extends('admin.layouts.app')

@section('content')
@php
    $currentPos = old('tyre_position', $selectedPosition ?? request('tyre_position', request('position', '')));
    $currentVehicleId = old('vehicle_id', $selectedVehicleId ?? request('vehicle_id', ''));
    $isLayoutReturn = ($returnTo ?? request('return_to')) === 'layout';
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-disc"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Add Tyre Record</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.tyre-management.index') }}">Tyre Management</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if($isLayoutReturn)
                    <a href="{{ route('admin.maintenance.tyre-management.layout', ['vehicle_id' => $currentVehicleId]) }}" class="btn btn-erp-glass-back btn-sm">
                        <i class="bx bx-arrow-back me-1"></i> Back to Graphic Layout
                    </a>
                @else
                    <a href="{{ route('admin.maintenance.tyre-management.index') }}" class="btn btn-erp-glass-back btn-sm">
                        <i class="bx bx-arrow-back me-1"></i> Back to List
                    </a>
                @endif
            </div>
        </div>
    </div>

    @if($isLayoutReturn && $preselectedVehicle)
        <div class="alert alert-primary d-flex align-items-center mb-3 shadow-sm" role="alert">
            <i class="bx bx-info-circle fs-4 me-2"></i>
            <div>
                <strong>Graphic Layout Integration:</strong> Adding tyre for Vehicle <span class="billing-lr-pill">{{ $preselectedVehicle->vehicle_number }}</span>
                @if(!empty($currentPos))
                    at Slot <span class="badge bg-primary">{{ $currentPos }}</span>
                @endif
                . Upon saving, this tyre will automatically be mounted to the layout.
            </div>
        </div>
    @endif

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-plus-circle me-2"></i>New Tyre Record</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.maintenance.tyre-management.store') }}">
                @csrf
                <input type="hidden" name="return_to" value="{{ $returnTo ?? request('return_to', '') }}">

                {{-- Tyre Identification & Fitment --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-car"></i> Tyre Identification &amp; Fitment
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Vehicle <span class="text-danger">*</span></label>
                            <select name="vehicle_id" class="form-select form-select-sm @error('vehicle_id') is-invalid @enderror" required>
                                <option value="">Select Vehicle</option>
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ $currentVehicleId == $vehicle->id ? 'selected' : '' }}>{{ $vehicle->vehicle_number }}</option>
                                @endforeach
                            </select>
                            @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Tyre Position <span class="text-danger">*</span></label>
                            <select name="tyre_position" class="form-select form-select-sm @error('tyre_position') is-invalid @enderror" required>
                                <option value="">Select Position</option>
                                <optgroup label="Left Side (9 Slots)">
                                    <option value="L1" {{ $currentPos == 'L1' ? 'selected' : '' }}>L1 - Front Left (Steering)</option>
                                    <option value="L2" {{ $currentPos == 'L2' ? 'selected' : '' }}>L2 - Drive 1 Left Outer</option>
                                    <option value="L3" {{ $currentPos == 'L3' ? 'selected' : '' }}>L3 - Drive 1 Left Inner</option>
                                    <option value="L4" {{ $currentPos == 'L4' ? 'selected' : '' }}>L4 - Drive 2 Left Outer</option>
                                    <option value="L5" {{ $currentPos == 'L5' ? 'selected' : '' }}>L5 - Drive 2 Left Inner</option>
                                    <option value="L6" {{ $currentPos == 'L6' ? 'selected' : '' }}>L6 - Axle 4 Left Outer</option>
                                    <option value="L7" {{ $currentPos == 'L7' ? 'selected' : '' }}>L7 - Axle 4 Left Inner</option>
                                    <option value="L8" {{ $currentPos == 'L8' ? 'selected' : '' }}>L8 - Axle 5 Left Outer 4</option>
                                    <option value="L9" {{ $currentPos == 'L9' ? 'selected' : '' }}>L9 - Axle 5 Left Inner 4</option>
                                </optgroup>
                                <optgroup label="Right Side (9 Slots)">
                                    <option value="R1" {{ $currentPos == 'R1' ? 'selected' : '' }}>R1 - Front Right (Steering)</option>
                                    <option value="R2" {{ $currentPos == 'R2' ? 'selected' : '' }}>R2 - Drive 1 Right Outer</option>
                                    <option value="R3" {{ $currentPos == 'R3' ? 'selected' : '' }}>R3 - Drive 1 Right Inner</option>
                                    <option value="R4" {{ $currentPos == 'R4' ? 'selected' : '' }}>R4 - Drive 2 Right Outer</option>
                                    <option value="R5" {{ $currentPos == 'R5' ? 'selected' : '' }}>R5 - Drive 2 Right Inner</option>
                                    <option value="R6" {{ $currentPos == 'R6' ? 'selected' : '' }}>R6 - Axle 4 Right Outer</option>
                                    <option value="R7" {{ $currentPos == 'R7' ? 'selected' : '' }}>R7 - Axle 4 Right Inner</option>
                                    <option value="R8" {{ $currentPos == 'R8' ? 'selected' : '' }}>R8 - Axle 5 Right Outer 4</option>
                                    <option value="R9" {{ $currentPos == 'R9' ? 'selected' : '' }}>R9 - Axle 5 Right Inner 4</option>
                                </optgroup>
                                <optgroup label="Spare Carriers (2 Slots)">
                                    <option value="SP1" {{ $currentPos == 'SP1' ? 'selected' : '' }}>SP1 - Spare 1 (Stepney)</option>
                                    <option value="SP2" {{ $currentPos == 'SP2' ? 'selected' : '' }}>SP2 - Spare 2 (Stepney)</option>
                                </optgroup>
                                <optgroup label="General / Legacy">
                                    <option value="Unassigned" {{ $currentPos == 'Unassigned' ? 'selected' : '' }}>Unassigned Pool</option>
                                    <option value="Front Left" {{ $currentPos == 'Front Left' ? 'selected' : '' }}>Front Left</option>
                                    <option value="Front Right" {{ $currentPos == 'Front Right' ? 'selected' : '' }}>Front Right</option>
                                    <option value="Rear Left Outer" {{ $currentPos == 'Rear Left Outer' ? 'selected' : '' }}>Rear Left Outer</option>
                                    <option value="Rear Left Inner" {{ $currentPos == 'Rear Left Inner' ? 'selected' : '' }}>Rear Left Inner</option>
                                    <option value="Rear Right Outer" {{ $currentPos == 'Rear Right Outer' ? 'selected' : '' }}>Rear Right Outer</option>
                                    <option value="Rear Right Inner" {{ $currentPos == 'Rear Right Inner' ? 'selected' : '' }}>Rear Right Inner</option>
                                    <option value="Other" {{ $currentPos == 'Other' ? 'selected' : '' }}>Other</option>
                                </optgroup>
                            </select>
                            @error('tyre_position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Tyre Brand <span class="text-danger">*</span></label>
                            <select name="tyre_brand" id="tyre_brand_select" class="form-select form-select-sm @error('tyre_brand') is-invalid @enderror" required>
                                <option value="">Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->name }}" data-id="{{ $brand->id }}" {{ old('tyre_brand') == $brand->name ? 'selected' : '' }}>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            @error('tyre_brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Tyre Model</label>
                            <select name="tyre_model" id="tyre_model_select" class="form-select form-select-sm @error('tyre_model') is-invalid @enderror">
                                <option value="">Select Model</option>
                                @foreach($models as $model)
                                    <option value="{{ $model->name }}" data-id="{{ $model->id }}" {{ old('tyre_model') == $model->name ? 'selected' : '' }}>{{ $model->name }}</option>
                                @endforeach
                            </select>
                            @error('tyre_model') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Tyre Size <span class="text-danger">*</span></label>
                            <select name="tyre_size" id="tyre_size_select" class="form-select form-select-sm @error('tyre_size') is-invalid @enderror" required>
                                <option value="">Select Size</option>
                                @foreach($sizes as $size)
                                    <option value="{{ $size->name }}" {{ old('tyre_size') == $size->name ? 'selected' : '' }}>{{ $size->name }}</option>
                                @endforeach
                            </select>
                            @error('tyre_size') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Serial Number</label>
                            <input type="text" name="serial_number" class="form-control form-control-sm @error('serial_number') is-invalid @enderror" value="{{ old('serial_number') }}" placeholder="Unique tyre serial no.">
                            @error('serial_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Purchase & Installation --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-receipt"></i> Purchase &amp; Installation
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Purchase Date</label>
                            <input type="date" max="9999-12-31" name="purchase_date" class="form-control form-control-sm @error('purchase_date') is-invalid @enderror" value="{{ old('purchase_date') }}">
                            @error('purchase_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Purchase Cost (₹)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text erp-rupee-prefix">₹</span>
                                <input type="number" step="0.01" min="0" name="purchase_cost" class="form-control @error('purchase_cost') is-invalid @enderror" value="{{ old('purchase_cost') }}" placeholder="0.00">
                            </div>
                            @error('purchase_cost') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Installation Date</label>
                            <input type="date" max="9999-12-31" name="installation_date" class="form-control form-control-sm @error('installation_date') is-invalid @enderror" value="{{ old('installation_date', now()->format('Y-m-d')) }}">
                            @error('installation_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Installation KM</label>
                            <input type="number" step="0.01" min="0" name="installation_km" class="form-control form-control-sm @error('installation_km') is-invalid @enderror" value="{{ old('installation_km') }}" placeholder="Odometer reading">
                            @error('installation_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Tread & Pressure --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-tachometer"></i> Tread &amp; Pressure
                    </div>
                    <div class="row g-2">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Tread Depth New (mm)</label>
                            <input type="number" step="0.01" min="0" name="tread_depth_new" class="form-control form-control-sm @error('tread_depth_new') is-invalid @enderror" value="{{ old('tread_depth_new') }}" placeholder="e.g. 16.0">
                            @error('tread_depth_new') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Tread Depth Current (mm)</label>
                            <input type="number" step="0.01" min="0" name="tread_depth_current" class="form-control form-control-sm @error('tread_depth_current') is-invalid @enderror" value="{{ old('tread_depth_current') }}" placeholder="e.g. 12.5">
                            @error('tread_depth_current') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Pressure (PSI)</label>
                            <input type="number" step="0.1" min="0" name="pressure_psi" class="form-control form-control-sm @error('pressure_psi') is-invalid @enderror" value="{{ old('pressure_psi') }}" placeholder="e.g. 110">
                            @error('pressure_psi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Status</label>
                            <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="removed" {{ old('status') == 'removed' ? 'selected' : '' }}>Removed</option>
                                <option value="scrap" {{ old('status') == 'scrap' ? 'selected' : '' }}>Scrap</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                {{-- Removal Details & Notes --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-note"></i> Removal Details &amp; Notes (Optional)
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Removal Date</label>
                            <input type="date" max="9999-12-31" name="removal_date" class="form-control form-control-sm @error('removal_date') is-invalid @enderror" value="{{ old('removal_date') }}">
                            @error('removal_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Removal KM</label>
                            <input type="number" step="0.01" min="0" name="removal_km" class="form-control form-control-sm @error('removal_km') is-invalid @enderror" value="{{ old('removal_km') }}" placeholder="Odometer at removal">
                            @error('removal_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Removal Reason</label>
                            <select name="removal_reason" class="form-select form-select-sm @error('removal_reason') is-invalid @enderror">
                                <option value="">Select Reason</option>
                                <option value="Worn Out" {{ old('removal_reason') == 'Worn Out' ? 'selected' : '' }}>Worn Out</option>
                                <option value="Puncture / Damage" {{ old('removal_reason') == 'Puncture / Damage' ? 'selected' : '' }}>Puncture / Damage</option>
                                <option value="Burst" {{ old('removal_reason') == 'Burst' ? 'selected' : '' }}>Burst</option>
                                <option value="Retread" {{ old('removal_reason') == 'Retread' ? 'selected' : '' }}>Retread</option>
                                <option value="Upgraded" {{ old('removal_reason') == 'Upgraded' ? 'selected' : '' }}>Upgraded</option>
                                <option value="Other" {{ old('removal_reason') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('removal_reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label small fw-bold text-dark mb-1">Notes</label>
                        <textarea name="notes" class="form-control form-control-sm @error('notes') is-invalid @enderror" rows="2" placeholder="Additional notes...">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    @if($isLayoutReturn)
                        <a href="{{ route('admin.maintenance.tyre-management.layout', ['vehicle_id' => $currentVehicleId]) }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    @else
                        <a href="{{ route('admin.maintenance.tyre-management.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    @endif
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Save &amp; Assign Tyre</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    $('#tyre_brand_select').on('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const brandId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

        if (!brandId) return;

        // Load models for selected brand
        fetch("{{ url('admin/masters/tyre-models/get-by-brand') }}/" + brandId)
            .then(res => res.json())
            .then(models => {
                let html = '<option value="">Select Model</option>';
                models.forEach(m => {
                    html += `<option value="${m.name}" data-id="${m.id}">${m.name}</option>`;
                });
                $('#tyre_model_select').html(html).trigger('change');
            });

        // Load sizes for selected brand
        fetch("{{ url('admin/masters/tyre-sizes/get-by-brand') }}/" + brandId)
            .then(res => res.json())
            .then(sizes => {
                let html = '<option value="">Select Size</option>';
                sizes.forEach(s => {
                    html += `<option value="${s.name}">${s.name}</option>`;
                });
                $('#tyre_size_select').html(html).trigger('change');
            });
    });

    $('#tyre_model_select').on('change', function() {
        const selectedOpt = this.options[this.selectedIndex];
        const modelId = selectedOpt ? selectedOpt.getAttribute('data-id') : null;

        if (!modelId) return;

        // Load sizes for selected model
        fetch("{{ url('admin/masters/tyre-sizes/get-by-model') }}/" + modelId)
            .then(res => res.json())
            .then(sizes => {
                if (sizes.length > 0) {
                    let html = '<option value="">Select Size</option>';
                    sizes.forEach(s => {
                        html += `<option value="${s.name}">${s.name}</option>`;
                    });
                    $('#tyre_size_select').html(html).trigger('change');
                }
            });
    });
});
</script>
@endsection
