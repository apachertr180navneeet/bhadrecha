@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-history"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">FASTag Synchronization History</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.fastag.index') }}">FASTag</a></li>
                            <li class="breadcrumb-item active">Sync Logs</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div>
                <a href="{{ route('admin.fastag.index') }}" class="btn btn-erp-orange">
                    <i class="bx bx-receipt me-1"></i> View Transactions
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="fuel-filter-card mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('admin.fastag.sync-logs') }}" class="row g-2 align-items-end">
                <div class="col-lg-4 col-md-5 col-sm-6">
                    <label class="form-label">Vehicle Number</label>
                    <input type="text" name="vehicle_number" value="{{ request('vehicle_number') }}" class="form-control form-control-sm text-uppercase" placeholder="Filter by vehicle number...">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="SUCCESS" {{ request('status') === 'SUCCESS' ? 'selected' : '' }}>SUCCESS</option>
                        <option value="FAILED" {{ request('status') === 'FAILED' ? 'selected' : '' }}>FAILED</option>
                        <option value="PARTIAL" {{ request('status') === 'PARTIAL' ? 'selected' : '' }}>PARTIAL</option>
                        <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6 d-flex gap-2">
                    <button type="submit" class="btn btn-filter-apply flex-grow-1">
                        <i class="bx bx-filter-alt me-1"></i> Filter
                    </button>
                    @if(request()->anyFilled(['vehicle_number', 'status']))
                        <a href="{{ route('admin.fastag.sync-logs') }}" class="btn btn-outline-secondary btn-filter-reset px-3">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="fuel-tabs-card">
        <div class="billing-card-subheader d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold erp-pump-name"><i class="bx bx-list-ul me-1"></i> API Synchronization Runs</h6>
            <small class="text-muted fw-semibold">Showing {{ $logs->firstItem() ?? 0 }} to {{ $logs->lastItem() ?? 0 }} of {{ $logs->total() }} logs</small>
        </div>
        <div class="card-body p-0">
            <div class="fuel-table-wrap text-nowrap">
                <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Target Vehicle</th>
                            <th>Sync Date Range</th>
                            <th>Status</th>
                            <th class="text-center">Received</th>
                            <th class="text-center">Saved</th>
                            <th>Execution Time</th>
                            <th>Error Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>
                                    <span class="font-monospace text-muted small">#{{ $log->id }}</span>
                                </td>
                                <td>
                                    @if($log->vehicle_number === 'ALL_VEHICLES')
                                        <span class="badge bg-label-primary"><i class="bx bx-globe me-1"></i>All Trucks</span>
                                    @else
                                        <span class="billing-lr-pill font-monospace">{{ $log->vehicle_number }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="font-monospace">
                                        {{ $log->sync_from ? $log->sync_from->format('M d, Y') : '-' }}
                                        <span class="billing-route-arrow">&rarr;</span>
                                        {{ $log->sync_to ? $log->sync_to->format('M d, Y') : '-' }}
                                    </span>
                                </td>
                                <td>
                                    @if($log->sync_status === 'SUCCESS')
                                        <span class="badge bg-label-success"><i class="bx bx-check-circle me-1"></i>SUCCESS</span>
                                    @elseif($log->sync_status === 'FAILED')
                                        <span class="badge bg-label-danger"><i class="bx bx-x-circle me-1"></i>FAILED</span>
                                    @elseif($log->sync_status === 'PARTIAL')
                                        <span class="badge bg-label-warning"><i class="bx bx-error me-1"></i>PARTIAL</span>
                                    @else
                                        <span class="badge bg-label-secondary">{{ $log->sync_status }}</span>
                                    @endif
                                </td>
                                <td class="text-center font-monospace">
                                    <span class="fw-semibold">{{ number_format($log->total_records_received) }}</span>
                                </td>
                                <td class="text-center font-monospace">
                                    <span class="fw-bold text-success">{{ number_format($log->total_records_saved) }}</span>
                                </td>
                                <td>
                                    <span>{{ $log->started_at ? $log->started_at->format('M d, Y h:i A') : '-' }}</span>
                                    @if($log->started_at && $log->completed_at)
                                        <br><small class="font-monospace inv-sub-no">Duration: {{ $log->started_at->diffInSeconds($log->completed_at) }}s</small>
                                    @endif
                                </td>
                                <td>
                                    @if($log->error_message)
                                        <span class="text-danger billing-party-cell d-inline-block" title="{{ $log->error_message }}">
                                            {{ Str::limit($log->error_message, 45) }}
                                        </span>
                                    @else
                                        <span class="text-muted small">None</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bx bx-sync inv-empty-icon"></i>
                                    No synchronization logs recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($logs->hasPages())
            <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
