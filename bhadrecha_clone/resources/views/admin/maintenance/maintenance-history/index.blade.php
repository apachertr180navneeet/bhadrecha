@extends('admin.layouts.app')

@section('content')
@php
    $totalHistories = method_exists($histories, 'total') ? $histories->total() : $histories->count();
    $completedCount = $histories->where('status', 'completed')->count();
    $pendingCount = $histories->where('status', 'pending')->count();
    $pageCostSum = $histories->sum('cost');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-history"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Maintenance History</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item active">Maintenance History</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @can('delete maintenance history')
                <a href="{{ route('admin.maintenance.maintenance-history.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                @endcan
                @can('create maintenance history')
                <a href="{{ route('admin.maintenance.maintenance-history.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> New Record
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
                        <div class="kpi-label">Total Records</div>
                        <div class="kpi-value">{{ $totalHistories }}</div>
                        <div class="kpi-sub">Logged service entries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-list-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Completed (Page)</div>
                        <div class="kpi-value">{{ $completedCount }}</div>
                        <div class="kpi-sub">Finished services</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-check-double"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Pending (Page)</div>
                        <div class="kpi-value">{{ $pendingCount }}</div>
                        <div class="kpi-sub">In progress / open</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-time-five"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Cost (Page)</div>
                        <div class="kpi-value">₹{{ number_format($pageCostSum, 2) }}</div>
                        <div class="kpi-sub">Maintenance spend</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select form-select-sm">
                    <option value="">All Vehicles</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>{{ $vehicle->vehicle_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Service type, vendor..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.maintenance.maintenance-history.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Maintenance History Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Maintenance History Log</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalHistories }} Record{{ $totalHistories === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Vehicle</th>
                        <th>Service Type</th>
                        <th>Service Date</th>
                        <th class="text-end">Current KM</th>
                        <th>Vendor/Workshop</th>
                        <th class="text-end">Cost</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $history)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.maintenance.maintenance-history.show', $history) }}" class="btn btn-tbl-action btn-tbl-view" title="View"><i class="bx bx-show"></i></a>
                                @can('edit maintenance history')
                                <a href="{{ route('admin.maintenance.maintenance-history.edit', $history) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                @endcan
                                @can('delete maintenance history')
                                <form method="POST" action="{{ route('admin.maintenance.maintenance-history.destroy', $history) }}" class="d-inline" onsubmit="return confirm('Delete this record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete"><i class="bx bx-trash"></i></button>
                                </form>
                                @endcan
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $history->vehicle?->vehicle_number ?? 'N/A' }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $history->service_type }}</td>
                        <td class="text-nowrap">{{ $history->service_date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-end text-nowrap">{{ $history->current_km ? number_format($history->current_km, 0) . ' km' : '-' }}</td>
                        <td class="text-muted">{{ $history->vendor?->name ?? $history->vendor_name ?? '-' }}</td>
                        <td class="text-end fw-bold text-dark text-nowrap">{{ $history->cost ? '₹' . number_format($history->cost, 2) : '-' }}</td>
                        <td class="text-nowrap">
                            @php
                                $badge = ['completed' => 'success', 'pending' => 'warning', 'cancelled' => 'secondary'];
                            @endphp
                            <span class="badge bg-label-{{ $badge[$history->status] ?? 'secondary' }}">{{ ucfirst($history->status) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bx bx-history inv-empty-icon"></i>
                            No maintenance history records found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($histories, 'links') && $histories->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $histories->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
