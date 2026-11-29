@extends('admin.layouts.app')

@section('content')
@php
    $totalSlips = $slips->count();
    $totalGross = $slips->sum('salary_amount');
    $totalDeductions = $slips->sum('total_deductions');
    $totalNet = $slips->sum('net_payable');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-list-ul"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">All Driver Salary Slips</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.driver-management.salary') }}">Driver Salary</a></li>
                            <li class="breadcrumb-item active">All Salary Slips</li>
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
                @endcan
            </div>
        </div>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Generated Slips</div>
                        <div class="kpi-value">{{ $totalSlips }}</div>
                        <div class="kpi-sub">Total salary slip records</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-receipt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Gross Salary</div>
                        <div class="kpi-value">₹{{ number_format($totalGross, 2) }}</div>
                        <div class="kpi-sub">Base salary across slips</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Deductions</div>
                        <div class="kpi-value">₹{{ number_format($totalDeductions, 2) }}</div>
                        <div class="kpi-sub">Advance recoveries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-minus-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Net Payable</div>
                        <div class="kpi-value">₹{{ number_format($totalNet, 2) }}</div>
                        <div class="kpi-sub">Final payout amount</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-check-double"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Salary Slips Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>All Generated Salary Slips</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalSlips }} Slip{{ $totalSlips === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Driver</th>
                        <th>Driver ID</th>
                        <th>Phone</th>
                        <th>Month</th>
                        <th class="text-end">Salary</th>
                        <th class="text-end">Deductions</th>
                        <th class="text-end">Net Payable</th>
                        <th>Generated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($slips as $slip)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @canany(['view driver salary slips', 'generate driver salary slips'])
                                <a href="{{ route('admin.driver-management.salary-slip', ['driver_id' => $slip->driver_id, 'month' => $slip->month, 'year' => $slip->year]) }}" class="btn btn-tbl-action btn-tbl-view" title="View">
                                    <i class="bx bx-show"></i>
                                </a>
                                @endcanany
                                @can('delete driver salary slips')
                                <form method="POST" action="{{ route('admin.driver-management.salary-slip.destroy', $slip) }}" class="d-inline" onsubmit="return confirm('Delete this salary slip?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                        <td class="fw-semibold text-dark">{{ $slip->driver?->name ?? 'N/A' }}</td>
                        <td>
                            @if($slip->driver?->driver_id)
                                <span class="billing-lr-pill">{{ $slip->driver->driver_id }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-nowrap text-muted">{{ $slip->driver?->phone ?? '-' }}</td>
                        <td class="text-nowrap">
                            <span class="badge bg-label-info">{{ Carbon\Carbon::create()->month($slip->month)->format('F') }} {{ $slip->year }}</span>
                        </td>
                        <td class="text-end text-nowrap">₹ {{ number_format($slip->salary_amount, 2) }}</td>
                        <td class="text-end text-danger text-nowrap">₹ {{ number_format($slip->total_deductions, 2) }}</td>
                        <td class="text-end fw-bold text-dark text-nowrap">₹ {{ number_format($slip->net_payable, 2) }}</td>
                        <td class="text-nowrap text-muted">{{ $slip->generated_at ? $slip->generated_at->format('d-m-Y') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-5">
                            <i class="bx bx-receipt inv-empty-icon"></i>
                            No salary slips generated yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
