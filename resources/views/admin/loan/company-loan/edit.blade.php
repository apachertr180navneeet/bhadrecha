@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-edit-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Company Loan</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.loan.company-loan.index') }}">Company Loans</a></li>
                            <li class="breadcrumb-item active">Edit (#{{ $companyLoan->loan_id }})</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.loan.company-loan.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit-alt me-2"></i>Edit Loan Details</h5>
            <span class="billing-panel-count">#{{ $companyLoan->loan_id }}</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ route('admin.loan.company-loan.update', $companyLoan->id) }}">
                @csrf @method('PUT')

                {{-- Bank & Identification --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-landmark"></i> Bank &amp; Loan Identification
                    </div>
                    <div class="row g-2">
                        @if(auth()->user()->isSuperAdmin())
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Company <span class="text-danger">*</span></label>
                            <select name="company_id" class="form-select form-select-sm @error('company_id') is-invalid @enderror" required>
                                <option value="">Select Company</option>
                                @foreach($companies as $company)
                                <option value="{{ $company->id }}" {{ old('company_id', $companyLoan->company_id) == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                @endforeach
                            </select>
                            @error('company_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        @else
                        <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
                        @endif
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Bank <span class="text-danger">*</span></label>
                            <select name="bank_id" id="bank_id" class="form-select form-select-sm @error('bank_id') is-invalid @enderror" required>
                                <option value="">Select Bank</option>
                                @foreach($banks as $bank)
                                    <option value="{{ $bank->id }}" {{ old('bank_id', $companyLoan->bank_id) == $bank->id ? 'selected' : '' }}>{{ $bank->name }}</option>
                                @endforeach
                            </select>
                            @error('bank_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Branch <span class="text-danger">*</span></label>
                            <select name="branch_id" id="branch_id" class="form-select form-select-sm @error('branch_id') is-invalid @enderror" required>
                                <option value="">Select Bank First</option>
                            </select>
                            @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Loan ID <span class="text-danger">*</span></label>
                            <input type="text" name="loan_id" class="form-control form-control-sm @error('loan_id') is-invalid @enderror" value="{{ old('loan_id', $companyLoan->loan_id) }}" placeholder="Enter loan ID" required>
                            @error('loan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Financials & EMI --}}
                <div class="billing-panel-box mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-calculator"></i> Financials &amp; EMI Calculation
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Loan Amount <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text erp-rupee-prefix">₹</span>
                                <input type="number" step="0.01" name="loan_amount" class="form-control @error('loan_amount') is-invalid @enderror" value="{{ old('loan_amount', $companyLoan->loan_amount) }}" placeholder="Enter loan amount" required>
                            </div>
                            @error('loan_amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Given Amount <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text erp-rupee-prefix">₹</span>
                                <input type="number" step="0.01" name="given_amount" class="form-control @error('given_amount') is-invalid @enderror" value="{{ old('given_amount', $companyLoan->given_amount) }}" placeholder="Enter given amount" required>
                            </div>
                            @error('given_amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-dark mb-1">Interest Rate (%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="interest_rate" class="form-control form-control-sm @error('interest_rate') is-invalid @enderror" value="{{ old('interest_rate', $companyLoan->interest_rate) }}" placeholder="%" required>
                            @error('interest_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-dark mb-1">Tenure (Months) <span class="text-danger">*</span></label>
                            <input type="number" name="tenure_months" class="form-control form-control-sm @error('tenure_months') is-invalid @enderror" value="{{ old('tenure_months', $companyLoan->tenure_months) }}" placeholder="Months" required>
                            @error('tenure_months')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">EMI Amount <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text erp-rupee-prefix">₹</span>
                                <input type="number" step="0.01" name="emi_amount" id="emi_amount" class="form-control @error('emi_amount') is-invalid @enderror" value="{{ old('emi_amount', $companyLoan->emi_amount) }}" placeholder="Auto-calculated" required>
                            </div>
                            @error('emi_amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Total Interest</label>
                            <input type="text" id="total_interest_display" class="form-control form-control-sm bg-light fw-semibold" placeholder="Auto-calculated" readonly>
                            <input type="hidden" name="total_interest" id="total_interest" value="{{ old('total_interest', $companyLoan->total_interest) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Remaining Amount</label>
                            <input type="text" id="remaining_amount_display" class="form-control form-control-sm bg-light fw-semibold" placeholder="Auto-calculated" readonly>
                            <input type="hidden" name="remaining_amount" id="remaining_amount" value="{{ old('remaining_amount', $companyLoan->remaining_amount) }}">
                        </div>
                    </div>
                </div>

                {{-- Repayment Schedule & Notes --}}
                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-calendar"></i> Repayment Schedule &amp; Notes
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Given EMI Count <span class="text-danger">*</span></label>
                            <input type="number" name="given_emi_count" class="form-control form-control-sm @error('given_emi_count') is-invalid @enderror" value="{{ old('given_emi_count', $companyLoan->given_emi_count) }}" placeholder="Enter EMIs given" required>
                            @error('given_emi_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Pending EMI Date</label>
                            <input type="date" max="9999-12-31" name="pending_emi_date" class="form-control form-control-sm @error('pending_emi_date') is-invalid @enderror" value="{{ old('pending_emi_date', $companyLoan->pending_emi_date?->format('Y-m-d')) }}">
                            @error('pending_emi_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">Tenure Calculation / Notes</label>
                            <textarea name="tenure_calculation" class="form-control form-control-sm @error('tenure_calculation') is-invalid @enderror" rows="3" placeholder="Enter tenure calculation details or notes">{{ old('tenure_calculation', $companyLoan->tenure_calculation) }}</textarea>
                            @error('tenure_calculation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.loan.company-loan.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Loan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.getElementById('bank_id').addEventListener('change', function() {
        const bankId = this.value;
        const branchSelect = document.getElementById('branch_id');
        branchSelect.innerHTML = '<option value="">Loading...</option>';

        if (bankId) {
            fetch('{{ url("admin/loan/company-loan/get-branches") }}/' + bankId)
                .then(res => res.json())
                .then(data => {
                    branchSelect.innerHTML = '<option value="">Select Branch</option>';
                    data.forEach(branch => {
                        const selected = '{{ old("branch_id", $companyLoan->branch_id) }}' == branch.id ? 'selected' : '';
                        branchSelect.innerHTML += `<option value="${branch.id}" ${selected}>${branch.branch_name} (${branch.ifsc})</option>`;
                    });
                });
        } else {
            branchSelect.innerHTML = '<option value="">Select Bank First</option>';
        }
    });

    document.getElementById('bank_id').dispatchEvent(new Event('change'));

    function calculateEMI() {
        const P = parseFloat(document.querySelector('[name="loan_amount"]').value) || 0;
        const annualRate = parseFloat(document.querySelector('[name="interest_rate"]').value) || 0;
        const n = parseFloat(document.querySelector('[name="tenure_months"]').value) || 0;

        if (P > 0 && annualRate > 0 && n > 0) {
            const r = annualRate / 12 / 100;
            const emi = P * r * Math.pow(1 + r, n) / (Math.pow(1 + r, n) - 1);
            document.querySelector('[name="emi_amount"]').value = emi.toFixed(2);
        }
        calculateTotalInterest();
    }

    function calculateTotalInterest() {
        const emi = parseFloat(document.querySelector('[name="emi_amount"]').value) || 0;
        const n = parseFloat(document.querySelector('[name="tenure_months"]').value) || 0;
        const P = parseFloat(document.querySelector('[name="loan_amount"]').value) || 0;

        if (emi > 0 && n > 0 && P > 0) {
            const totalInterest = (emi * n) - P;
            document.getElementById('total_interest_display').value = totalInterest.toFixed(2);
            document.getElementById('total_interest').value = totalInterest.toFixed(2);
        } else {
            document.getElementById('total_interest_display').value = '';
            document.getElementById('total_interest').value = '0';
        }
        calculateRemaining();
    }

    function calculateRemaining() {
        const P = parseFloat(document.querySelector('[name="loan_amount"]').value) || 0;
        const totalInterest = parseFloat(document.getElementById('total_interest').value) || 0;
        const givenEmi = parseFloat(document.querySelector('[name="given_emi_count"]').value) || 0;
        const emi = parseFloat(document.querySelector('[name="emi_amount"]').value) || 0;
        const totalPayable = P + totalInterest;
        const paid = givenEmi * emi;
        const remaining = Math.max(0, totalPayable - paid);
        document.getElementById('remaining_amount_display').value = remaining.toFixed(2);
        document.getElementById('remaining_amount').value = remaining.toFixed(2);
    }

    function calculateTenure() {
        const P = parseFloat(document.querySelector('[name="loan_amount"]').value) || 0;
        const annualRate = parseFloat(document.querySelector('[name="interest_rate"]').value) || 0;
        const emi = parseFloat(document.querySelector('[name="emi_amount"]').value) || 0;

        if (P > 0 && annualRate > 0 && emi > 0 && emi > P * annualRate / 12 / 100) {
            const r = annualRate / 12 / 100;
            const n = Math.log(emi / (emi - P * r)) / Math.log(1 + r);
            document.querySelector('[name="tenure_months"]').value = Math.round(n);
        }
        calculateTotalInterest();
    }

    document.querySelector('[name="loan_amount"]').addEventListener('input', calculateEMI);
    document.querySelector('[name="interest_rate"]').addEventListener('input', calculateEMI);
    document.querySelector('[name="tenure_months"]').addEventListener('input', calculateEMI);
    document.querySelector('[name="emi_amount"]').addEventListener('input', function() {
        const P = parseFloat(document.querySelector('[name="loan_amount"]').value) || 0;
        const annualRate = parseFloat(document.querySelector('[name="interest_rate"]').value) || 0;
        if (P > 0 && annualRate > 0) {
            calculateTenure();
        } else {
            calculateTotalInterest();
        }
    });
    document.querySelector('[name="given_emi_count"]').addEventListener('input', calculateRemaining);

    calculateEMI();
</script>
@endsection
