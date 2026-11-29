@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-list-check"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Vehicle-wise FASTag Transactions</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.fastag.index') }}">FASTag</a></li>
                            <li class="breadcrumb-item active">Vehicle-wise</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.fastag.index') }}" class="btn btn-erp-glass-back">
                    <i class="bx bx-list-ul me-1"></i> All Transactions
                </a>
                <form method="POST" action="{{ route('admin.fastag.sync-all') }}" class="d-inline" onsubmit="this.querySelector('button').disabled = true; this.querySelector('button i').className='bx bx-loader-alt bx-spin';">
                    @csrf
                    <button type="submit" class="btn btn-erp-orange d-inline-flex align-items-center gap-1">
                        <i class="bx bx-sync"></i> Sync All Vehicles
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Search filter -->
    <div class="fuel-filter-card mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('admin.fastag.vehicle-wise') }}" class="row g-2 align-items-end">
                <div class="col-lg-5 col-md-7 col-sm-8">
                    <label class="form-label">Search Vehicle / Owner</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search vehicle number, owner name...">
                </div>
                <div class="col-lg-3 col-md-5 col-sm-4 d-flex gap-2">
                    <button type="submit" class="btn btn-filter-apply flex-grow-1">
                        <i class="bx bx-search me-1"></i> Search
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.fastag.vehicle-wise') }}" class="btn btn-outline-secondary btn-filter-reset px-3">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Vehicles Table -->
    <div class="fuel-tabs-card">
        <div class="billing-card-subheader d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold erp-pump-name"><i class="bx bx-list-ul me-1"></i> Registered Trucks Toll Overview</h6>
            <small class="text-muted fw-semibold">Showing {{ $vehicles->firstItem() ?? 0 }} to {{ $vehicles->lastItem() ?? 0 }} of {{ $vehicles->total() }} vehicles</small>
        </div>
        <div class="card-body p-0">
            <div class="fuel-table-wrap text-nowrap">
                <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                    <thead>
                        <tr>
                            <th>Vehicle Number</th>
                            <th>Type / Make Model</th>
                            <th>Owner</th>
                            <th class="text-center">Total Txns</th>
                            <th class="text-end">Total Toll Paid</th>
                            <th>Last Transaction</th>
                            <th>Last Sync Status</th>
                            <th class="text-center th-actions-xs">Quick Sync</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $veh)
                            @php
                                $st = $stats->get($veh->vehicle_number);
                                $sync = $recentSyncs->get($veh->vehicle_number);
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.fastag.index', ['vehicle_number' => $veh->vehicle_number]) }}" class="billing-lr-pill font-monospace text-decoration-none">
                                        {{ $veh->vehicle_number }}
                                    </a>
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $veh->make_model ?: 'N/A' }}</span>
                                    <br><small class="inv-sub-no">{{ $veh->vehicle_type ?: 'Truck' }}</small>
                                </td>
                                <td>
                                    <span>{{ $veh->owner_name ?: '-' }}</span>
                                    @if($veh->owner_phone)
                                        <br><small class="inv-sub-no font-monospace">{{ $veh->owner_phone }}</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($st && $st->total_count > 0)
                                        <a href="{{ route('admin.fastag.index', ['vehicle_number' => $veh->vehicle_number]) }}" class="badge bg-label-primary font-monospace">
                                            {{ number_format($st->total_count) }}
                                        </a>
                                    @else
                                        <span class="text-muted">0</span>
                                    @endif
                                </td>
                                <td class="text-end font-monospace fw-bold">
                                    @if($st && $st->total_debit > 0)
                                        <span class="text-danger">₹{{ number_format($st->total_debit, 2) }}</span>
                                    @else
                                        <span class="text-muted">₹0.00</span>
                                    @endif
                                </td>
                                <td>
                                    @if($st && $st->last_txn_date)
                                        <span>{{ \Carbon\Carbon::parse($st->last_txn_date)->format('M d, Y') }}</span>
                                        <br><small class="inv-sub-no font-monospace">{{ \Carbon\Carbon::parse($st->last_txn_date)->format('h:i A') }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sync)
                                        @if($sync->sync_status === 'SUCCESS')
                                            <span class="badge bg-label-success">Synced</span>
                                        @elseif($sync->sync_status === 'FAILED')
                                            <span class="badge bg-label-danger" title="{{ $sync->error_message }}">Failed</span>
                                        @else
                                            <span class="badge bg-label-warning">{{ $sync->sync_status }}</span>
                                        @endif
                                        <br><small class="inv-sub-no">{{ $sync->completed_at ? $sync->completed_at->diffForHumans() : $sync->created_at->diffForHumans() }}</small>
                                    @else
                                        <span class="badge bg-label-secondary">Never</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form method="POST" action="{{ route('admin.fastag.sync') }}" class="d-inline" onsubmit="this.querySelector('button').disabled = true;">
                                        @csrf
                                        <input type="hidden" name="vehicle_number" value="{{ $veh->vehicle_number }}">
                                        <button type="submit" class="btn btn-tbl-action btn-tbl-view" title="Sync this vehicle">
                                            <i class="bx bx-sync"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bx bx-car inv-empty-icon"></i>
                                    No registered vehicles found matching the criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($vehicles->hasPages())
            <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
                {{ $vehicles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
