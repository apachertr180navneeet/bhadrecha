@extends('admin.layouts.app')

@section('content')
@php
    $totalBreakdowns = method_exists($breakdowns, 'total') ? $breakdowns->total() : $breakdowns->count();
    $openCount = $breakdowns->whereIn('status', ['reported', 'in_progress', 'towed'])->count();
    $criticalCount = $breakdowns->where('severity', 'critical')->count();
    $pageCostSum = $breakdowns->sum('repair_cost');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-error-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Breakdown Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item active">Breakdowns</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @can('delete breakdowns')
                <a href="{{ route('admin.maintenance.breakdowns.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                @endcan
                @can('create breakdowns')
                <a href="{{ route('admin.maintenance.breakdowns.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Report Breakdown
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
                        <div class="kpi-label">Total Breakdowns</div>
                        <div class="kpi-value">{{ $totalBreakdowns }}</div>
                        <div class="kpi-sub">Logged incident reports</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-list-ul"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Active / Open (Page)</div>
                        <div class="kpi-value">{{ $openCount }}</div>
                        <div class="kpi-sub">Reported, in progress, towed</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-time-five"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Critical (Page)</div>
                        <div class="kpi-value">{{ $criticalCount }}</div>
                        <div class="kpi-sub">High-severity incidents</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-error"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Repair Cost (Page)</div>
                        <div class="kpi-value">₹{{ number_format($pageCostSum, 2) }}</div>
                        <div class="kpi-sub">Breakdown repair spend</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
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
                    <option value="reported" {{ request('status') == 'reported' ? 'selected' : '' }}>Reported</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="towed" {{ request('status') == 'towed' ? 'selected' : '' }}>Towed</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Severity</label>
                <select name="severity" class="form-select form-select-sm">
                    <option value="">All Severity</option>
                    <option value="minor" {{ request('severity') == 'minor' ? 'selected' : '' }}>Minor</option>
                    <option value="major" {{ request('severity') == 'major' ? 'selected' : '' }}>Major</option>
                    <option value="critical" {{ request('severity') == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Location, issue..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.maintenance.breakdowns.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Breakdown Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Breakdown Log</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalBreakdowns }} Record{{ $totalBreakdowns === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Vehicle</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Issue Type</th>
                        <th>Severity</th>
                        <th class="text-end">Repair Cost</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($breakdowns as $breakdown)
                    @php
                        $sevBadge = ['minor' => 'success', 'major' => 'warning', 'critical' => 'danger'];
                        $badge = ['reported' => 'danger', 'in_progress' => 'warning', 'resolved' => 'success', 'towed' => 'secondary'];
                    @endphp
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.maintenance.breakdowns.show', $breakdown) }}" class="btn btn-tbl-action btn-tbl-view" title="View"><i class="bx bx-show"></i></a>
                                @can('edit breakdowns')
                                <a href="{{ route('admin.maintenance.breakdowns.edit', $breakdown) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                @endcan
                                @if($breakdown->status !== 'resolved')
                                @canany(['mark breakdowns resolved', 'edit breakdowns'])
                                <form method="POST" action="{{ route('admin.maintenance.breakdowns.mark-resolved', $breakdown) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-pay" title="Mark Resolved"><i class="bx bx-check"></i></button>
                                </form>
                                @endcanany
                                @endif
                                @can('delete breakdowns')
                                <form method="POST" action="{{ route('admin.maintenance.breakdowns.destroy', $breakdown) }}" class="d-inline" onsubmit="return confirm('Delete this breakdown record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete"><i class="bx bx-trash"></i></button>
                                </form>
                                @endcan
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $breakdown->vehicle?->vehicle_number ?? 'N/A' }}</span>
                        </td>
                        <td class="text-nowrap">{{ $breakdown->breakdown_date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-muted">{{ $breakdown->location ?: '-' }}</td>
                        <td class="fw-semibold text-dark">{{ $breakdown->issue_type }}</td>
                        <td>
                            <span class="badge bg-label-{{ $sevBadge[$breakdown->severity] ?? 'secondary' }}">{{ ucfirst($breakdown->severity) }}</span>
                        </td>
                        <td class="text-end text-nowrap fw-semibold text-dark">{{ $breakdown->repair_cost ? '₹' . number_format($breakdown->repair_cost, 2) : '-' }}</td>
                        <td>
                            <span class="badge bg-label-{{ $badge[$breakdown->status] ?? 'secondary' }}">{{ str_replace('_', ' ', ucfirst($breakdown->status)) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bx bx-error-alt inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No breakdown records found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($breakdowns, 'links') && $breakdowns->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $breakdowns->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
