@extends('admin.layouts.app')

@section('content')
@php
    $totalParts = method_exists($parts, 'total') ? $parts->total() : $parts->count();
    $pageQty = $parts->sum('quantity');
    $pageValue = $parts->sum(fn($p) => $p->amount ?? ($p->quantity * $p->unit_price));
    $lowStockCount = $parts->where('quantity', '<=', 5)->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-cog"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Spare Parts</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item active">Spare Parts</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if(auth()->user()->can('delete spare parts') || auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.maintenance.spare-part.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                @endif
                @if(auth()->user()->can('create spare parts') || auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.maintenance.spare-part.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> New Part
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
                        <div class="kpi-label">Total Parts</div>
                        <div class="kpi-value">{{ $totalParts }}</div>
                        <div class="kpi-sub">Inventory records</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-list-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Qty (Page)</div>
                        <div class="kpi-value">{{ $pageQty }}</div>
                        <div class="kpi-sub">Units in current view</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-package"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Page Value</div>
                        <div class="kpi-value">₹{{ number_format($pageValue, 2) }}</div>
                        <div class="kpi-sub">Total spare parts cost</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Low Stock (Page)</div>
                        <div class="kpi-value">{{ $lowStockCount }}</div>
                        <div class="kpi-sub">Qty ≤ 5 units</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-error"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Part name or number..." value="{{ request('search') }}">
            </div>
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
                <label class="form-label">Stock Status</label>
                <select name="stock" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="low" {{ request('stock') == 'low' ? 'selected' : '' }}>Low Stock</option>
                    <option value="in" {{ request('stock') == 'in' ? 'selected' : '' }}>In Stock</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.maintenance.spare-part.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Spare Parts Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Spare Parts Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalParts }} Part{{ $totalParts === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Part Name</th>
                        <th>Part No.</th>
                        <th>Vehicle</th>
                        <th class="text-end">Quantity</th>
                        <th class="text-end">Price (₹)</th>
                        <th class="text-end">Amount (₹)</th>
                        <th>Part Change Date</th>
                        <th>Supplier</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parts as $part)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @if(auth()->user()->can('view spare parts') || auth()->user()->isSuperAdmin())
                                <a href="{{ route('admin.maintenance.spare-part.show', $part) }}" class="btn btn-tbl-action btn-tbl-view" title="View"><i class="bx bx-show"></i></a>
                                @endif
                                @if(auth()->user()->can('edit spare parts') || auth()->user()->isSuperAdmin())
                                <a href="{{ route('admin.maintenance.spare-part.edit', $part) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                @endif
                                @if(auth()->user()->can('delete spare parts') || auth()->user()->isSuperAdmin())
                                <form method="POST" action="{{ route('admin.maintenance.spare-part.destroy', $part) }}" class="d-inline" onsubmit="return confirm('Delete this part?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete"><i class="bx bx-trash"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                        <td class="fw-semibold text-dark">{{ $part->name }}</td>
                        <td class="text-muted text-nowrap">{{ $part->part_number ?? '-' }}</td>
                        <td class="text-nowrap">
                            @if($part->vehicle?->vehicle_number)
                                <span class="billing-lr-pill">{{ $part->vehicle->vehicle_number }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <span class="badge bg-label-{{ $part->quantity <= 5 ? 'warning' : 'success' }}">{{ $part->quantity }}</span>
                        </td>
                        <td class="text-end text-nowrap">₹{{ number_format($part->unit_price, 2) }}</td>
                        <td class="text-end fw-bold text-dark text-nowrap">₹{{ number_format($part->amount ?? ($part->quantity * $part->unit_price), 2) }}</td>
                        <td class="text-nowrap text-muted">{{ $part->part_change_date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-muted">{{ $part->supplier?->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="bx bx-cog inv-empty-icon"></i>
                            No spare parts found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($parts, 'links') && $parts->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $parts->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
