@extends('admin.layouts.app')

@section('content')
@php
    $totalLogs = method_exists($logs, 'total') ? $logs->total() : $logs->count();
    $activeFilterCount = collect(['action', 'user_id', 'date_from', 'date_to'])
        ->filter(fn($k) => filled(request($k)))
        ->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-history"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Activity Logs</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Activity Logs</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Dashboard
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Log Entries</div>
                    <div class="kpi-value">{{ $totalLogs }}</div>
                    <div class="kpi-sub">Recorded system &amp; user actions</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-history"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Shown on Page</div>
                    <div class="kpi-value">{{ $logs->count() }}</div>
                    <div class="kpi-sub">Current page entries</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-list-ul"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Active Filters</div>
                    <div class="kpi-value">{{ $activeFilterCount }}</div>
                    <div class="kpi-sub">{{ $activeFilterCount > 0 ? 'Filtered activity view' : 'Showing all records' }}</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-filter-alt"></i></span>
            </div>
        </div>
    </div>

    {{-- Filter Toolbar --}}
    <div class="card fuel-filter-card border-0 mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.activity-logs') }}" class="row g-2 align-items-end">
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label small fw-semibold mb-1" for="filter_action">Action</label>
                    <select name="action" id="filter_action" class="form-select form-select-sm">
                        <option value="">All Actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                {{ $action }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label small fw-semibold mb-1" for="filter_user">User</label>
                    <select name="user_id" id="filter_user" class="form-select form-select-sm">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold mb-1" for="date_from">From Date</label>
                    <input type="date"
                           id="date_from"
                           max="9999-12-31"
                           name="date_from"
                           class="form-control form-control-sm"
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label small fw-semibold mb-1" for="date_to">To Date</label>
                    <input type="date"
                           id="date_to"
                           max="9999-12-31"
                           name="date_to"
                           class="form-control form-control-sm"
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-12 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-erp-orange btn-sm flex-fill">
                        <i class="bx bx-search me-1"></i>Filter
                    </button>
                    @if(request()->hasAny(['action', 'user_id', 'date_from', 'date_to']))
                        <a href="{{ route('admin.activity-logs') }}" class="btn btn-outline-secondary btn-sm flex-fill">
                            <i class="bx bx-x me-1"></i>Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Activity Logs Table Card --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-list-check text-primary"></i>
                <h6 class="mb-0 fw-semibold">System Activity Logs</h6>
                <span class="badge bg-label-primary">{{ $totalLogs }}</span>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table mb-0">
                <thead>
                    <tr>
                        <th width="70">#</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Company</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-muted fw-medium">{{ $log->id }}</td>
                            <td class="fw-semibold text-dark">{{ $log->user->full_name ?? 'System' }}</td>
                            <td>
                                <span class="badge bg-label-primary">{{ $log->action }}</span>
                            </td>
                            <td class="text-muted small">{{ Str::limit($log->description, 80) }}</td>
                            <td><code>{{ $log->ip_address ?? '-' }}</code></td>
                            <td class="text-muted">{{ $log->company->name ?? '-' }}</td>
                            <td class="text-muted small">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-history"></i></span>
                                <div class="fw-semibold text-dark">No Activity Logs Found</div>
                                <div class="text-muted small">Try clearing filters or check back after system activity occurs.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($logs, 'hasPages') && $logs->hasPages())
            <div class="card-footer bg-transparent border-top d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3">
                <div class="small text-muted">
                    Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} logs
                </div>
                <div>
                    {{ $logs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
