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
                <span class="fuel-hero-icon"><i class="bx bx-money"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Request Salary Advance</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.advances.index') }}">Advances</a></li>
                            <li class="breadcrumb-item active">Request</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.advances.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to Advances
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-lg-8">
            <div class="billing-panel-card mb-3">
                <div class="billing-panel-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="bx bx-edit-alt me-2"></i>Advance Request Details</h5>
                    <span class="billing-panel-count">New Request</span>
                </div>
                <div class="card-body p-3">
                    <form method="POST" action="{{ route('admin.advances.store') }}">
                        @csrf
                        <div class="billing-panel-box-white mb-3">
                            <div class="billing-sec-title">
                                <i class="bx bx-wallet"></i> Amount &amp; Recovery Plan
                            </div>

                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin())
                            <div class="mb-2">
                                <label class="form-label small fw-bold text-dark mb-1">Employee <span class="text-danger">*</span></label>
                                <select name="user_id" class="form-select form-select-sm" required>
                                    <option value="">-- Select Employee --</option>
                                    @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ old('user_id') == $emp->id ? 'selected' : '' }}>{{ $emp->first_name }} {{ $emp->last_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">Amount (₹) <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text erp-rupee-prefix">₹</span>
                                        <input type="number" name="amount" class="form-control" placeholder="Enter amount" min="1" value="{{ old('amount') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1">Deduction Type <span class="text-danger">*</span></label>
                                    <div class="d-flex flex-wrap gap-3 pt-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="deduction_type" id="deduction_full" value="full" {{ old('deduction_type', 'full') === 'full' ? 'checked' : '' }} onchange="toggleMonthlyDeduction()">
                                            <label class="form-check-label small fw-semibold" for="deduction_full">Full One-Time</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="deduction_type" id="deduction_monthly" value="monthly" {{ old('deduction_type') === 'monthly' ? 'checked' : '' }} onchange="toggleMonthlyDeduction()">
                                            <label class="form-check-label small fw-semibold" for="deduction_monthly">Monthly Installment</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-2 {{ old('deduction_type') === 'monthly' ? '' : 'd-none' }}" id="monthly_deduction_wrapper">
                                <label class="form-label small fw-bold text-dark mb-1">Monthly Installment Amount (₹) <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text erp-rupee-prefix">₹</span>
                                    <input type="number" name="monthly_deduction" id="monthly_deduction" class="form-control" placeholder="Enter monthly deduction" min="1" value="{{ old('monthly_deduction') }}">
                                </div>
                            </div>

                            <div>
                                <label class="form-label small fw-bold text-dark mb-1">Reason <span class="text-danger">*</span></label>
                                <textarea name="reason" class="form-control form-control-sm" rows="4" placeholder="Why do you need an advance?" required>{{ old('reason') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-erp-orange btn-sm">
                                <i class="bx bx-send me-1"></i> Submit Request
                            </button>
                            <a href="{{ route('admin.advances.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="billing-panel-card billing-panel-sticky mb-3">
                <div class="billing-panel-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="bx bx-info-circle me-2"></i>Advance Policy</h5>
                    <span class="billing-panel-count">Guidelines</span>
                </div>
                <div class="card-body p-3">
                    <ul class="list-unstyled small text-muted mb-0">
                        <li class="mb-2 d-flex align-items-start gap-2"><i class="bx bx-check-circle text-success fs-6"></i><span>Advance will be deducted from next salary.</span></li>
                        <li class="mb-2 d-flex align-items-start gap-2"><i class="bx bx-check-circle text-success fs-6"></i><span>Maximum advance: 50% of monthly base salary.</span></li>
                        <li class="mb-0 d-flex align-items-start gap-2"><i class="bx bx-check-circle text-success fs-6"></i><span>Approval required from supervisor.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function toggleMonthlyDeduction() {
        const isMonthly = document.getElementById('deduction_monthly').checked;
        const wrapper = document.getElementById('monthly_deduction_wrapper');
        const input = document.getElementById('monthly_deduction');

        wrapper.classList.toggle('d-none', !isMonthly);
        input.required = isMonthly;
    }

    document.addEventListener('DOMContentLoaded', toggleMonthlyDeduction);
</script>
@endsection
