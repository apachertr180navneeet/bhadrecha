@extends('admin.layouts.app')

@section('content')
@php
    $totalRecords = $salaries->count();
    $assignedDriversCount = $salaries->pluck('driver_id')->filter()->unique()->count();
    $totalPoolAmount = $salaries->sum('salary_amount');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-wallet"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Driver Salary Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.driver-management.salary') }}">Driver Salary</a></li>
                            <li class="breadcrumb-item active">Salary Management</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @can('view driver advances')
                <a href="{{ route('admin.driver-management.advance') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-coin me-1"></i> Advance Management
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

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Salary Records</div>
                        <div class="kpi-value">{{ $totalRecords }}</div>
                        <div class="kpi-sub">Total configured entries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-list-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Assigned Drivers</div>
                        <div class="kpi-value">{{ $assignedDriversCount }} <span class="fs-6 fw-normal text-muted">/ {{ $drivers->count() }}</span></div>
                        <div class="kpi-sub">Drivers with salary setup</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-user-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Assigned Pool</div>
                        <div class="kpi-value">₹{{ number_format($totalPoolAmount, 2) }}</div>
                        <div class="kpi-sub">Sum of listed salary records</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Assign / Edit Salary Panel --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bx {{ $editSalary ? 'bx-edit-alt' : 'bx-plus-circle' }} me-2"></i>{{ $editSalary ? 'Edit Salary' : 'Assign Salary to Driver' }}
            </h5>
            <span class="billing-panel-count">{{ $editSalary ? 'Editing Mode' : 'New Assignment' }}</span>
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ $editSalary ? route('admin.driver-management.salary.update', $editSalary) : route('admin.driver-management.salary.store') }}">
                @csrf
                @if($editSalary) @method('PUT') @endif
                <div class="row g-2">
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">Driver <span class="text-danger">*</span></label>
                        <select name="driver_id" class="form-select form-select-sm @error('driver_id') is-invalid @enderror" required>
                            <option value="">Select Driver</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id', $editSalary?->driver_id) == $driver->id ? 'selected' : '' }}>{{ $driver->name }} ({{ $driver->phone ?? 'N/A' }}) @if($driver->driver_id)[{{ $driver->driver_id }}]@endif</option>
                            @endforeach
                        </select>
                        @error('driver_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">Salary Amount (₹) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text erp-rupee-prefix">₹</span>
                            <input type="number" step="0.01" min="0" name="salary_amount" class="form-control @error('salary_amount') is-invalid @enderror" value="{{ old('salary_amount', $editSalary?->salary_amount) }}" required>
                        </div>
                        @error('salary_amount') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">Effective From <span class="text-danger">*</span></label>
                        <input type="date" max="9999-12-31" name="effective_from" class="form-control form-control-sm @error('effective_from') is-invalid @enderror" value="{{ old('effective_from', $editSalary?->effective_from?->format('Y-m-d')) }}" required>
                        @error('effective_from') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">Effective To</label>
                        <input type="date" max="9999-12-31" name="effective_to" class="form-control form-control-sm @error('effective_to') is-invalid @enderror" value="{{ old('effective_to', $editSalary?->effective_to?->format('Y-m-d')) }}">
                        @error('effective_to') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3 pt-2 border-top">
                    <button type="submit" class="btn btn-erp-orange btn-sm">
                        <i class="bx {{ $editSalary ? 'bx-save' : 'bx-check-circle' }} me-1"></i>{{ $editSalary ? 'Update Salary' : 'Assign Salary' }}
                    </button>
                    @if($editSalary)
                        <a href="{{ route('admin.driver-management.salary') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">
                            <i class="bx bx-x me-1"></i> Cancel
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Driver Salary List Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Driver Salary List</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalRecords }} Record{{ $totalRecords === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Driver</th>
                        <th>Driver ID</th>
                        <th>Phone</th>
                        <th class="text-end">Salary (₹)</th>
                        <th>Effective From</th>
                        <th>Effective To</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salaries as $salary)
                    <tr>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.driver-management.salary.edit', $salary) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit">
                                <i class="bx bx-edit-alt"></i>
                            </a>
                        </td>
                        <td class="fw-semibold text-dark">{{ $salary->driver?->name ?? '-' }}</td>
                        <td>
                            @if($salary->driver?->driver_id)
                                <span class="billing-lr-pill">{{ $salary->driver->driver_id }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-nowrap text-muted">{{ $salary->driver?->phone ?? '-' }}</td>
                        <td class="text-end fw-bold text-dark text-nowrap">₹{{ number_format($salary->salary_amount, 2) }}</td>
                        <td class="text-nowrap">{{ $salary->effective_from->format('d-m-Y') }}</td>
                        <td class="text-nowrap">
                            @if($salary->effective_to)
                                {{ $salary->effective_to->format('d-m-Y') }}
                            @else
                                <span class="badge bg-label-success">Active</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bx bx-wallet inv-empty-icon"></i>
                            No salaries assigned yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
