@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-calendar-plus"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Apply for Leave</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.leaves.index') }}">Leaves</a></li>
                            <li class="breadcrumb-item active">Apply</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.leaves.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to Leaves
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-lg-8">
            <div class="billing-panel-card mb-3">
                <div class="billing-panel-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="bx bx-edit-alt me-2"></i>Leave Application Details</h5>
                    <span class="billing-panel-count">New Request</span>
                </div>
                <div class="card-body p-3">
                    <form method="POST" action="{{ route('admin.leaves.store') }}">
                        @csrf
                        <div class="billing-panel-box-white mb-3">
                            <div class="billing-sec-title">
                                <i class="bx bx-calendar"></i> Leave Schedule &amp; Reason
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold text-dark mb-1">Leave Type <span class="text-danger">*</span></label>
                                <select name="leave_type" class="form-select form-select-sm" required>
                                    <option value="">Select type</option>
                                    <option value="sick" {{ old('leave_type') === 'sick' ? 'selected' : '' }}>Sick Leave</option>
                                    <option value="casual" {{ old('leave_type') === 'casual' ? 'selected' : '' }}>Casual Leave</option>
                                    <option value="annual" {{ old('leave_type') === 'annual' ? 'selected' : '' }}>Annual Leave</option>
                                    <option value="other" {{ old('leave_type') === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">Start Date <span class="text-danger">*</span></label>
                                    <input type="date" max="9999-12-31" name="start_date" class="form-control form-control-sm" min="{{ date('Y-m-d') }}" value="{{ old('start_date') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">End Date <span class="text-danger">*</span></label>
                                    <input type="date" max="9999-12-31" name="end_date" class="form-control form-control-sm" min="{{ date('Y-m-d') }}" value="{{ old('end_date') }}" required>
                                </div>
                            </div>
                            <div>
                                <label class="form-label small fw-bold text-dark mb-1">Reason <span class="text-danger">*</span></label>
                                <textarea name="reason" class="form-control form-control-sm" rows="4" placeholder="Describe the reason for your leave..." required>{{ old('reason') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-erp-orange btn-sm">
                                <i class="bx bx-send me-1"></i> Submit Application
                            </button>
                            <a href="{{ route('admin.leaves.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="billing-panel-card billing-panel-sticky mb-3">
                <div class="billing-panel-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="bx bx-info-circle me-2"></i>Leave Policy</h5>
                    <span class="billing-panel-count">Guidelines</span>
                </div>
                <div class="card-body p-3">
                    <ul class="list-unstyled small text-muted mb-0">
                        <li class="mb-2 d-flex align-items-start gap-2"><i class="bx bx-check-circle text-success fs-6"></i><span>Submit at least 1 day in advance for planned leaves.</span></li>
                        <li class="mb-2 d-flex align-items-start gap-2"><i class="bx bx-check-circle text-success fs-6"></i><span>Sick leave can be applied on the same day.</span></li>
                        <li class="mb-2 d-flex align-items-start gap-2"><i class="bx bx-check-circle text-success fs-6"></i><span>Your supervisor will review and approve/reject.</span></li>
                        <li class="mb-0 d-flex align-items-start gap-2"><i class="bx bx-check-circle text-success fs-6"></i><span>You'll be notified when the status changes.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
