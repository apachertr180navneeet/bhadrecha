@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-ruler"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Add Tyre Size</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.tyre-sizes.index') }}">Tyre Sizes</a></li>
                            <li class="breadcrumb-item active">Add</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.tyre-sizes.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-plus-circle me-2"></i>New Tyre Size</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.masters.tyre-sizes.store') }}">
                @csrf

                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-ruler"></i> Size Details
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1" for="name">Tyre Size <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. 295/80 R22.5, 10.00 R20, 11 R22.5" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1" for="code">Size Code</label>
                            <input type="text" id="code" name="code" class="form-control form-control-sm @error('code') is-invalid @enderror" value="{{ old('code') }}" placeholder="e.g. 295-80-R22.5">
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1" for="status">Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select form-select-sm @error('status') is-invalid @enderror" required>
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-link"></i> Brand &amp; Model Mapping
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1" for="tyre_brand_id">Tyre Brand (Optional)</label>
                            <select id="tyre_brand_id" name="tyre_brand_id" class="form-select form-select-sm @error('tyre_brand_id') is-invalid @enderror">
                                <option value="">All / Standalone Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ old('tyre_brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            @error('tyre_brand_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1" for="tyre_model_id">Tyre Model (Optional)</label>
                            <select id="tyre_model_id" name="tyre_model_id" class="form-select form-select-sm @error('tyre_model_id') is-invalid @enderror">
                                <option value="">Select Model</option>
                                @foreach($models as $model)
                                    <option value="{{ $model->id }}" data-brand-id="{{ $model->tyre_brand_id }}" {{ old('tyre_model_id') == $model->id ? 'selected' : '' }}>
                                        {{ $model->name }} ({{ $model->brand->name ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('tyre_model_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1" for="description">Description</label>
                            <textarea id="description" name="description" rows="2" class="form-control form-control-sm @error('description') is-invalid @enderror" placeholder="Notes or specifications for this tyre size">{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.masters.tyre-sizes.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Save Size</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        $('#tyre_brand_id').on('change', function() {
            const brandId = $(this).val();

            if (!brandId) {
                return;
            }

            fetch("{{ url('admin/masters/tyre-models/get-by-brand') }}/" + brandId)
                .then(res => res.json())
                .then(data => {
                    let html = '<option value="">Select Model</option>';
                    data.forEach(m => {
                        html += `<option value="${m.id}">${m.name}</option>`;
                    });
                    $('#tyre_model_id').html(html).trigger('change');
                });
        });
    });
</script>
@endsection
