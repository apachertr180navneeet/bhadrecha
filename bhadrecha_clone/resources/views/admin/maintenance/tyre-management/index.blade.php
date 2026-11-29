@extends('admin.layouts.app')

@section('content')
@php
    $totalTyres = method_exists($tyres, 'total') ? $tyres->total() : $tyres->count();
    $activeCount = $tyres->where('status', 'active')->count();
    $removedCount = $tyres->where('status', 'removed')->count();
    $scrapCount = $tyres->where('status', 'scrap')->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-disc"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Tyre Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item active">Tyre Management</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @can('view tyre management')
                <a href="{{ route('admin.maintenance.tyre-management.layout') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-grid-alt me-1"></i> Graphic Layout
                </a>
                @endcan
                @can('delete tyre management')
                <a href="{{ route('admin.maintenance.tyre-management.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                @endcan
                @can('create tyre management')
                <a href="{{ route('admin.maintenance.tyre-management.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> New Tyre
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
                        <div class="kpi-label">Total Tyres</div>
                        <div class="kpi-value">{{ $totalTyres }}</div>
                        <div class="kpi-sub">Tracked tyre records</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-disc"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Active (Page)</div>
                        <div class="kpi-value">{{ $activeCount }}</div>
                        <div class="kpi-sub">Mounted on vehicles</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Removed (Page)</div>
                        <div class="kpi-value">{{ $removedCount }}</div>
                        <div class="kpi-sub">Off-vehicle / spare</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-transfer"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Scrap (Page)</div>
                        <div class="kpi-value">{{ $scrapCount }}</div>
                        <div class="kpi-sub">Condemned / retired</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-x-circle"></i></div>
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
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="removed" {{ request('status') == 'removed' ? 'selected' : '' }}>Removed</option>
                    <option value="scrap" {{ request('status') == 'scrap' ? 'selected' : '' }}>Scrap</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Brand, serial number, position..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.maintenance.tyre-management.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Tyre Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Tyre Inventory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalTyres }} Record{{ $totalTyres === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Vehicle</th>
                        <th>Position</th>
                        <th>Brand</th>
                        <th>Size</th>
                        <th>Serial #</th>
                        <th class="text-end">Tread Depth</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tyres as $tyre)
                    @php
                        $badge = ['active' => 'success', 'removed' => 'warning', 'scrap' => 'danger'];
                    @endphp
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.maintenance.tyre-management.show', $tyre) }}" class="btn btn-tbl-action btn-tbl-view" title="View"><i class="bx bx-show"></i></a>
                                @can('edit tyre management')
                                <a href="{{ route('admin.maintenance.tyre-management.edit', $tyre) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                @endcan
                                @can('delete tyre management')
                                <form method="POST" action="{{ route('admin.maintenance.tyre-management.destroy', $tyre) }}" class="d-inline" onsubmit="return confirm('Delete this tyre record?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete"><i class="bx bx-trash"></i></button>
                                </form>
                                @endcan
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $tyre->vehicle?->vehicle_number ?? 'N/A' }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $tyre->tyre_position }}</td>
                        <td>{{ $tyre->tyre_brand }}</td>
                        <td class="text-muted">{{ $tyre->tyre_size }}</td>
                        <td class="text-muted">{{ $tyre->serial_number ?? '-' }}</td>
                        <td class="text-end text-nowrap fw-semibold text-dark">{{ $tyre->tread_depth_current ? $tyre->tread_depth_current . ' mm' : '-' }}</td>
                        <td>
                            <span class="badge bg-label-{{ $badge[$tyre->status] ?? 'secondary' }}">{{ ucfirst($tyre->status) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bx bx-disc inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No tyre records found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($tyres, 'links') && $tyres->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $tyres->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
