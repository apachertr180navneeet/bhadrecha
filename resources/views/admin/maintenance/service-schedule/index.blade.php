@extends('admin.layouts.app')

@section('content')
@php
    $totalSchedules = method_exists($schedules, 'total') ? $schedules->total() : $schedules->count();
    $upcomingCount = $schedules->where('status', 'upcoming')->count();
    $overdueCount = $schedules->where('status', 'overdue')->count();
    $completedCount = $schedules->where('status', 'completed')->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-wrench"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Service Schedule</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item active">Service Schedule</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if(auth()->user()->can('delete service schedules') || auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.maintenance.service-schedule.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                @endif
                @if(auth()->user()->can('create service schedules') || auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.maintenance.service-schedule.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> New Schedule
                </a>
                @endif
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
                        <div class="kpi-label">Total Schedules</div>
                        <div class="kpi-value">{{ $totalSchedules }}</div>
                        <div class="kpi-sub">Configured maintenance plans</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-list-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Upcoming (Page)</div>
                        <div class="kpi-value">{{ $upcomingCount }}</div>
                        <div class="kpi-sub">Scheduled ahead</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-calendar"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Overdue (Page)</div>
                        <div class="kpi-value">{{ $overdueCount }}</div>
                        <div class="kpi-sub">Needs attention</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-error-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Completed (Page)</div>
                        <div class="kpi-value">{{ $completedCount }}</div>
                        <div class="kpi-sub">Serviced entries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-check-double"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select form-select-sm">
                    <option value="">All Vehicles</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>{{ $vehicle->vehicle_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Service type..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.maintenance.service-schedule.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Service Schedule Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Scheduled Maintenance List</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalSchedules }} Record{{ $totalSchedules === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Vehicle</th>
                        <th>Service Type</th>
                        <th>Scheduled Date</th>
                        <th class="text-end">Scheduled KM</th>
                        <th>Last Service</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $schedule)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @if(auth()->user()->can('view service schedules') || auth()->user()->isSuperAdmin())
                                <a href="{{ route('admin.maintenance.service-schedule.show', $schedule) }}" class="btn btn-tbl-action btn-tbl-view" title="View"><i class="bx bx-show"></i></a>
                                @endif
                                @if(auth()->user()->can('edit service schedules') || auth()->user()->isSuperAdmin())
                                <a href="{{ route('admin.maintenance.service-schedule.edit', $schedule) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                @endif
                                @if($schedule->status !== 'completed' && (auth()->user()->can('mark service schedules completed') || auth()->user()->can('edit service schedules') || auth()->user()->isSuperAdmin()))
                                <form method="POST" action="{{ route('admin.maintenance.service-schedule.mark-completed', $schedule) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-pay" title="Mark Completed"><i class="bx bx-check"></i></button>
                                </form>
                                @endif
                                @if(auth()->user()->can('delete service schedules') || auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.maintenance.service-schedule.destroy', $schedule) }}" class="d-inline" onsubmit="return confirm('Delete this schedule?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete"><i class="bx bx-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $schedule->vehicle?->vehicle_number ?? 'N/A' }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $schedule->service_type }}</td>
                        <td class="text-nowrap">{{ $schedule->scheduled_date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-end fw-semibold text-nowrap">{{ $schedule->scheduled_km ? number_format($schedule->scheduled_km, 0) . ' km' : '-' }}</td>
                        <td class="text-nowrap text-muted">{{ $schedule->last_service_date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-nowrap">
                            @php
                                $badge = ['upcoming' => 'primary', 'overdue' => 'danger', 'completed' => 'success', 'cancelled' => 'secondary'];
                            @endphp
                            <span class="badge bg-label-{{ $badge[$schedule->status] ?? 'secondary' }}">{{ ucfirst($schedule->status) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bx bx-wrench inv-empty-icon"></i>
                            No service schedules found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($schedules, 'links') && $schedules->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $schedules->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
