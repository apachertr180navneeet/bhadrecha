@extends('admin.layouts.app')

@section('content')
@php
    $totalAdvances = $advances->count();
    $totalDisbursed = $advances->sum('amount');
    $totalPendingBalance = $advances->where('is_cleared', false)->sum('balance');
    $clearedCount = $advances->where('is_cleared', true)->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-coin"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Driver Advance Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.driver-management.salary') }}">Driver Salary</a></li>
                            <li class="breadcrumb-item active">Advance Management</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @can('view driver salary')
                <a href="{{ route('admin.driver-management.salary') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-money me-1"></i> Salary Management
                </a>
                @endcan
                @can('generate driver salary slips')
                <a href="{{ route('admin.driver-management.salary-slip') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-receipt me-1"></i> Generate Slip
                </a>
                @elsecan('view driver salary slips')
                <a href="{{ route('admin.driver-management.salary-slip.list') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-receipt me-1"></i> Salary Slips
                </a>
                @endcan
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Advance Entries</div>
                        <div class="kpi-value">{{ $totalAdvances }}</div>
                        <div class="kpi-sub">Total recorded advances</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-list-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Disbursed</div>
                        <div class="kpi-value">₹{{ number_format($totalDisbursed, 2) }}</div>
                        <div class="kpi-sub">Cumulative advance given</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Pending Balance</div>
                        <div class="kpi-value">₹{{ number_format($totalPendingBalance, 2) }}</div>
                        <div class="kpi-sub">Remaining to recover</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-time-five"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Cleared Advances</div>
                        <div class="kpi-value">{{ $clearedCount }}</div>
                        <div class="kpi-sub">Fully recovered entries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-check-double"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Give / Edit Advance Form --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bx {{ $editAdvance ? 'bx-edit-alt' : 'bx-plus-circle' }} me-2"></i>{{ $editAdvance ? 'Edit Advance' : 'Give Advance to Driver' }}
            </h5>
            <span class="billing-panel-count">{{ $editAdvance ? 'Editing Mode' : 'New Entry' }}</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ $editAdvance ? route('admin.driver-management.advance.update', $editAdvance) : route('admin.driver-management.advance.store') }}">
                @csrf
                @if($editAdvance) @method('PUT') @endif
                <div class="row g-2">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">Driver <span class="text-danger">*</span></label>
                        <select name="driver_id" class="form-select form-select-sm @error('driver_id') is-invalid @enderror" required>
                            <option value="">Select Driver</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id', $editAdvance?->driver_id) == $driver->id ? 'selected' : '' }}>{{ $driver->name }} ({{ $driver->phone ?? 'N/A' }}) @if($driver->driver_id)[{{ $driver->driver_id }}]@endif</option>
                            @endforeach
                        </select>
                        @error('driver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">Amount (₹) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text erp-rupee-prefix">₹</span>
                            <input type="number" step="0.01" min="0" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $editAdvance?->amount) }}" required>
                        </div>
                        @error('amount') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">Deduction Type <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3 pt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="deduction_type" id="deduction_full" value="full" {{ old('deduction_type', $editAdvance?->deduction_type ?? 'full') == 'full' ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="deduction_full">Full (One Time)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="deduction_type" id="deduction_monthly" value="monthly" {{ old('deduction_type', $editAdvance?->deduction_type) == 'monthly' ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="deduction_monthly">Monthly</label>
                            </div>
                        </div>
                        @error('deduction_type') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-lg-2 col-md-6 {{ old('deduction_type', $editAdvance?->deduction_type) == 'monthly' ? '' : 'd-none' }}" id="monthly_deduction_field">
                        <label class="form-label small fw-bold text-dark mb-1">Monthly Amount (₹)</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text erp-rupee-prefix">₹</span>
                            <input type="number" step="0.01" min="0" name="monthly_deduction" class="form-control @error('monthly_deduction') is-invalid @enderror" value="{{ old('monthly_deduction', $editAdvance?->monthly_deduction) }}">
                        </div>
                        @error('monthly_deduction') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">Date <span class="text-danger">*</span></label>
                        <input type="date" max="9999-12-31" name="date" class="form-control form-control-sm @error('date') is-invalid @enderror" value="{{ old('date', $editAdvance?->date?->format('Y-m-d')) }}" required>
                        @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-dark mb-1">Remark</label>
                        <textarea name="remark" class="form-control form-control-sm @error('remark') is-invalid @enderror" rows="1" placeholder="Optional note...">{{ old('remark', $editAdvance?->remark) }}</textarea>
                        @error('remark') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3 pt-2 border-top">
                    <button type="submit" class="btn btn-erp-orange btn-sm">
                        <i class="bx {{ $editAdvance ? 'bx-save' : 'bx-check-circle' }} me-1"></i>{{ $editAdvance ? 'Update Advance' : 'Record Advance' }}
                    </button>
                    @if($editAdvance)
                        <a href="{{ route('admin.driver-management.advance') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">
                            <i class="bx bx-x me-1"></i> Cancel
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Advance History Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-history me-1 text-primary"></i>Advance History</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalAdvances }} Record{{ $totalAdvances === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Driver</th>
                        <th>Driver ID</th>
                        <th>Phone</th>
                        <th class="text-end">Amount (₹)</th>
                        <th>Deduction Type</th>
                        <th class="text-end">Deduction Amt (₹)</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Remark</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($advances as $advance)
                    <tr>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.driver-management.advance.edit', $advance) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit">
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.driver-management.advance.destroy', $advance) }}" class="d-inline" onsubmit="return confirm('Delete this advance record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td class="fw-semibold text-dark">{{ $advance->driver?->name ?? '-' }}</td>
                        <td>
                            @if($advance->driver?->driver_id)
                                <span class="billing-lr-pill">{{ $advance->driver->driver_id }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-nowrap text-muted">{{ $advance->driver?->phone ?? '-' }}</td>
                        <td class="text-end fw-bold text-dark text-nowrap">₹{{ number_format($advance->amount, 2) }}</td>
                        <td class="text-nowrap">
                            @if($advance->deduction_type === 'monthly')
                                <span class="badge bg-label-info">Monthly</span>
                            @else
                                <span class="badge bg-label-secondary">Full (One Time)</span>
                            @endif
                        </td>
                        <td class="text-end fw-semibold text-nowrap">₹{{ $advance->deduction_type === 'monthly' ? number_format($advance->monthly_deduction, 2) : number_format($advance->amount, 2) }}</td>
                        <td class="text-nowrap">
                            @if($advance->is_cleared)
                                <span class="badge bg-label-success">Cleared</span>
                            @else
                                <span class="badge bg-label-warning" title="Balance: ₹{{ number_format($advance->balance, 2) }}">Pending (Bal: ₹{{ number_format($advance->balance, 2) }})</span>
                            @endif
                        </td>
                        <td class="text-nowrap">{{ $advance->date->format('d-m-Y') }}</td>
                        <td class="text-muted">{{ $advance->remark ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="bx bx-coin inv-empty-icon"></i>
                            No advances recorded yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
document.querySelectorAll('input[name="deduction_type"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.getElementById('monthly_deduction_field').classList.toggle('d-none', this.value !== 'monthly');
    });
});
</script>
@endsection
