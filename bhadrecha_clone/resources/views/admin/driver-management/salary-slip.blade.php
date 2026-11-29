@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-receipt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Driver Monthly Salary Slip</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.driver-management.salary') }}">Driver Salary</a></li>
                            <li class="breadcrumb-item active">Salary Slip</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.driver-management.salary') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-money me-1"></i> Salary Management
                </a>
                <a href="{{ route('admin.driver-management.advance') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-coin me-1"></i> Advance Management
                </a>
                <a href="{{ route('admin.driver-management.salary-slip.list') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-list-ul me-1"></i> All Salary Slips
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 align-items-start">
        <div class="col-lg-8">

            {{-- Filter / Generate Panel --}}
            <div class="billing-panel-card mb-3">
                <div class="billing-panel-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="bx bx-filter-alt me-2"></i>Select Driver &amp; Period</h5>
                    <span class="billing-panel-count">Pay Period</span>
                </div>
                <div class="card-body p-3">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-dark mb-1">Driver <span class="text-danger">*</span></label>
                            <select name="driver_id" class="form-select form-select-sm" required>
                                <option value="">Select Driver</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}" {{ request('driver_id') == $driver->id ? 'selected' : '' }}>{{ $driver->name }} ({{ $driver->phone ?? 'N/A' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1">Month</label>
                            <select name="month" class="form-select form-select-sm">
                                @foreach($months as $m => $mName)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ $mName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-dark mb-1">Year</label>
                            <select name="year" class="form-select form-select-sm">
                                @for($y = now()->year - 5; $y <= now()->year + 1; $y++)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-erp-orange btn-sm w-100">
                                <i class="bx bx-check-circle me-1"></i>@can('generate driver salary slips') Generate @else View @endcan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if($slip)
            <div class="billing-panel-card mb-3" id="salary-slip-wrapper">
                <div class="billing-panel-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="card-title mb-0"><i class="bx bx-file me-2"></i>Salary Slip — {{ $slip->monthName }} {{ $slip->year }}</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @can('generate driver salary slips')
                        <form method="POST" action="{{ route('admin.driver-management.salary-slip.destroy', $slip->id) }}" class="d-inline" onsubmit="return confirm('Regenerate this slip? It will be deleted and re-created.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-erp-glass-back btn-sm"><i class="bx bx-refresh me-1"></i> Regenerate</button>
                        </form>
                        @endcan
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="salary-slip" class="salary-slip">
                        <div class="slip-header">
                            <div class="slip-title-row">
                                <div class="slip-company">
                                    <h2>{{ $slip->driver->company?->name ?? 'TRANSPORT ERP' }}</h2>
                                    <p>Driver Salary Slip</p>
                                </div>
                                <div class="slip-badge">
                                    <span class="slip-month-year">{{ $slip->monthName }} {{ $slip->year }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="slip-body">
                            <div class="slip-section">
                                <div class="table-responsive">
                                    <table class="slip-info-table">
                                        <tr>
                                            <td class="label">Driver Name</td>
                                            <td class="colon">:</td>
                                            <td class="value">{{ $slip->driver->name }} @if($slip->driver->driver_id) [{{ $slip->driver->driver_id }}] @endif</td>
                                            <td class="label">Month</td>
                                            <td class="colon">:</td>
                                            <td class="value">{{ $slip->monthName }} {{ $slip->year }}</td>
                                        </tr>
                                        <tr>
                                            <td class="label">Phone</td>
                                            <td class="colon">:</td>
                                            <td class="value">{{ $slip->driver->phone ?? 'N/A' }}</td>
                                            <td class="label">Generated</td>
                                            <td class="colon">:</td>
                                            <td class="value">{{ $slip->generated_at ? $slip->generated_at->format('d-m-Y h:i A') : now()->format('d-m-Y h:i A') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="slip-section">
                                <table class="slip-amount-table">
                                    <tr>
                                        <td class="amt-label">Basic Salary</td>
                                        <td class="amt-sep">:</td>
                                        <td class="amt-value">₹ {{ number_format($slip->salary_amount, 2) }}</td>
                                    </tr>
                                </table>
                            </div>

                            @php $advances = $slip->advances ?? collect([]); @endphp
                            @if($advances->count() > 0)
                            <div class="slip-section">
                                <h5>Advance Deductions</h5>
                                <div class="table-responsive">
                                    <table class="slip-ded-table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Date</th>
                                                <th class="text-end">Advance Amount</th>
                                                <th>Type</th>
                                                <th class="text-end">Deduction This Month</th>
                                                <th class="text-end">Balance</th>
                                                <th>Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($advances as $advance)
                                            @php
                                                $isModel = $advance instanceof \App\Models\DriverAdvance;
                                                $dedType = $isModel ? $advance->deduction_type : ($advance['deduction_type'] ?? 'full');
                                                $advAmount = $isModel ? $advance->amount : ($advance['amount'] ?? 0);
                                                $dedAmt = $isModel ? ($dedType === 'monthly' ? $advance->monthly_deduction : $advance->amount) : ($advance['deduction_amount'] ?? 0);
                                                $bal = $isModel ? null : ($advance['balance'] ?? null);
                                                $advDate = $isModel ? $advance->date->format('d-m-Y') : ($advance['date'] ?? '-');
                                                $advRemark = $isModel ? ($advance->remark ?? '-') : ($advance['remark'] ?? '-');
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="text-nowrap">{{ $advDate }}</td>
                                                <td class="text-end text-nowrap">₹ {{ number_format($advAmount, 2) }}</td>
                                                <td>{{ $dedType === 'monthly' ? 'Monthly' : 'Full' }}</td>
                                                <td class="text-end text-nowrap">₹ {{ number_format($dedAmt, 2) }}</td>
                                                <td class="text-end text-nowrap">{{ $bal !== null ? '₹ ' . number_format($bal, 2) : '-' }}</td>
                                                <td>{{ $advRemark }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @else
                            <div class="slip-section">
                                <div class="slip-no-data">No advances recorded for this month.</div>
                            </div>
                            @endif

                            <div class="slip-section slip-summary">
                                <table class="slip-summary-table">
                                    <tr>
                                        <td class="sum-label">Basic Salary</td>
                                        <td class="sum-sep">:</td>
                                        <td class="sum-value">₹ {{ number_format($slip->salary_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="sum-label">Total Deductions</td>
                                        <td class="sum-sep">:</td>
                                        <td class="sum-value sum-ded">₹ {{ number_format($slip->total_deductions, 2) }}</td>
                                    </tr>
                                    <tr class="sum-total-row">
                                        <td class="sum-label">Net Payable</td>
                                        <td class="sum-sep">:</td>
                                        <td class="sum-value sum-net">₹ {{ number_format($slip->net_payable, 2) }}</td>
                                    </tr>
                                </table>
                                <div class="slip-amount-box">
                                    <span class="amount-in-words">Rupees {{ number_format($slip->net_payable, 2) }} Only</span>
                                </div>
                            </div>

                            <div class="slip-section slip-footer">
                                <div class="slip-signatures">
                                    <div class="sig-box">
                                        <span class="sig-line"></span>
                                        <span class="sig-label">Prepared By</span>
                                    </div>
                                    <div class="sig-box">
                                        <span class="sig-line"></span>
                                        <span class="sig-label">Checked By</span>
                                    </div>
                                    <div class="sig-box">
                                        <span class="sig-line"></span>
                                        <span class="sig-label">Driver Signature</span>
                                    </div>
                                </div>
                                <div class="slip-note">
                                    This is a computer-generated salary slip.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- History Column --}}
        <div class="col-lg-4">
            <div class="billing-panel-card billing-panel-sticky mb-3">
                <div class="billing-panel-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="bx bx-history me-2"></i>Salary Slip History</h5>
                    <span class="billing-panel-count">{{ $history->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @if($history->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($history as $h)
                        <a href="{{ route('admin.driver-management.salary-slip', ['driver_id' => $h->driver_id, 'month' => $h->month, 'year' => $h->year]) }}" class="list-group-item list-group-item-action slip-history-item d-flex justify-content-between align-items-center {{ $slip && $slip->id === $h->id ? 'active' : '' }}">
                            <div>
                                <strong class="text-dark">{{ $h->driver?->name ?? 'N/A' }}</strong><br>
                                <small class="text-muted">{{ Carbon\Carbon::create()->month($h->month)->format('F') }} {{ $h->year }}</small>
                            </div>
                            <span class="fw-bold text-dark">₹ {{ number_format($h->net_payable, 0) }}</span>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center text-muted py-5">
                        <i class="bx bx-receipt inv-empty-icon"></i>
                        No salary slips generated yet
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
