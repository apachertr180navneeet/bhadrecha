@extends('admin.layouts.app')

@section('content')
@php
    $totalFuelPumps = method_exists($fuelPumps, 'total') ? $fuelPumps->total() : $fuelPumps->count();
    $activeCount = $fuelPumps->where('status', 'active')->count();
    $inactiveCount = $fuelPumps->where('status', '!=', 'active')->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-map-pin"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Fuel Pumps</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item active">Fuel Pumps</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-erp-glass-back btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="bx bx-import me-1"></i> Import
                </button>
                <a href="{{ route('admin.masters.fuel-pumps.download-template') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-download me-1"></i> Template
                </a>
                <a href="{{ route('admin.masters.fuel-pumps.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                <a href="{{ route('admin.masters.fuel-pumps.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Fuel Pump
                </a>
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Fuel Pumps</div>
                    <div class="kpi-value">{{ $totalFuelPumps }}</div>
                    <div class="kpi-sub">Registered fuel stations</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-gas-pump"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Active (Page)</div>
                    <div class="kpi-value">{{ $activeCount }}</div>
                    <div class="kpi-sub">Enabled for fuel slips</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Inactive (Page)</div>
                    <div class="kpi-value">{{ $inactiveCount }}</div>
                    <div class="kpi-sub">Paused pump records</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-pause-circle"></i></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.masters.fuel-pumps.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, number, owner..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-search me-1"></i> Search</button>
                @if(request()->hasAny(['search','status']))
                <a href="{{ route('admin.masters.fuel-pumps.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Fuel Pumps Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Fuel Pump Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalFuelPumps }} {{ $totalFuelPumps === 1 ? 'Pump' : 'Pumps' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Fuel Company</th>
                        <th>Fuel Pump Name</th>
                        <th class="text-nowrap">Status</th>
                        <th>Number</th>
                        <th>Owner Name</th>
                        <th>Owner Mobile</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fuelPumps as $key => $fuelPump)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ ($fuelPumps->currentPage() - 1) * $fuelPumps->perPage() + $key + 1 }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.masters.fuel-pumps.edit', $fuelPump->id) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                <form action="{{ route('admin.masters.fuel-pumps.toggle-status', $fuelPump->id) }}" method="POST" class="d-inline">@csrf
                                    <button type="submit" class="btn btn-tbl-action {{ $fuelPump->status == 'active' ? 'btn-tbl-del' : 'btn-tbl-pay' }}" title="{{ $fuelPump->status == 'active' ? 'Deactivate' : 'Activate' }}"><i class="bx bx-{{ $fuelPump->status == 'active' ? 'pause' : 'play' }}"></i></button>
                                </form>
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleDelete({{ $fuelPump->id }}, '{{ $fuelPump->name }}')" title="Delete"><i class="bx bx-trash"></i></button>
                            </div>
                        </td>
                        <td class="text-nowrap text-muted">{{ $fuelPump->fuelCompany->name ?? '-' }}</td>
                        <td class="text-nowrap fw-bold text-dark">{{ $fuelPump->name }}</td>
                        <td class="text-nowrap"><span class="badge bg-label-{{ $fuelPump->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($fuelPump->status) }}</span></td>
                        <td class="text-nowrap">
                            @if($fuelPump->number)
                                <span class="billing-lr-pill">{{ $fuelPump->number }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-nowrap">{{ $fuelPump->owner_name ?? '-' }}</td>
                        <td class="text-nowrap">{{ $fuelPump->owner_mobile ?? '-' }}</td>
                        <td class="text-muted text-nowrap">{{ \Str::limit($fuelPump->address, 40) ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bx bx-gas-pump inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No fuel pumps found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($fuelPumps->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $fuelPumps->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>

<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content erp-modal-content">
            <form method="POST" action="{{ route('admin.masters.fuel-pumps.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title erp-modal-title"><i class="bx bx-import me-2"></i>Import Fuel Pumps</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body erp-modal-body">
                    <p class="small text-muted mb-3">Download the template first, fill it in, then upload here.</p>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark mb-1">Fuel Company</label>
                        <select name="fuel_company_id" class="form-select form-select-sm">
                            <option value="">Select Fuel Company</option>
                            @foreach($fuelCompanies as $fuelCompany)
                            <option value="{{ $fuelCompany->id }}">{{ $fuelCompany->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-bold text-dark mb-1">Choose Excel File (xlsx, xls, csv) <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-upload me-1"></i> Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function handleDelete(id, name) {
        Swal.fire({
            title: 'Delete Fuel Pump?',
            text: "Are you sure you want to delete '" + name + "'?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete it',
            cancelButtonText: 'Cancel',
            customClass: { confirmButton: 'btn btn-danger me-3', cancelButton: 'btn btn-secondary' },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-form');
                form.action = "{{ url('admin/masters/fuel-pumps') }}/" + id;
                form.submit();
            }
        })
    }
</script>
@endsection
