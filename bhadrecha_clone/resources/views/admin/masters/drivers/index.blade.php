@extends('admin.layouts.app')

@section('content')
@php
    $totalDrivers = method_exists($drivers, 'total') ? $drivers->total() : $drivers->count();
    $activeCount = $drivers->where('status', 'active')->count();
    $inactiveCount = $drivers->where('status', '!=', 'active')->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-id-card"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Drivers</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item active">Drivers</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @canany(['create drivers', 'import drivers'])
                <button type="button" class="btn btn-erp-glass-back btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="bx bx-import me-1"></i> Import
                </button>
                <a href="{{ route('admin.masters.drivers.download-template') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-download me-1"></i> Template
                </a>
                @endcanany
                @canany(['view drivers', 'export drivers'])
                <a href="{{ route('admin.masters.drivers.export') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-export me-1"></i> Export
                </a>
                @endcanany
                @can('delete drivers')
                <a href="{{ route('admin.masters.drivers.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                @endcan
                @can('create drivers')
                <a href="{{ route('admin.masters.drivers.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Driver
                </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Drivers</div>
                    <div class="kpi-value">{{ $totalDrivers }}</div>
                    <div class="kpi-sub">Registered fleet drivers</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-group"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Active (Page)</div>
                    <div class="kpi-value">{{ $activeCount }}</div>
                    <div class="kpi-sub">Available for trip assignment</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Inactive (Page)</div>
                    <div class="kpi-value">{{ $inactiveCount }}</div>
                    <div class="kpi-sub">Paused driver records</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-pause-circle"></i></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, phone, license..." value="{{ request('search') }}">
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
                <a href="{{ route('admin.masters.drivers.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Drivers Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Driver Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalDrivers }} Driver{{ $totalDrivers === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Driver ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>License Number</th>
                        <th>License Expiry</th>
                        <th>City</th>
                        <th class="text-nowrap">Status</th>
                        <th class="text-nowrap">Docs</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $index => $driver)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ $drivers->firstItem() + $index }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @can('edit drivers')
                                <a href="{{ route('admin.masters.drivers.edit', $driver->id) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                <form action="{{ route('admin.masters.drivers.toggle-status', $driver->id) }}" method="POST" class="d-inline">@csrf
                                    <button type="submit" class="btn btn-tbl-action {{ $driver->status == 'active' ? 'btn-tbl-del' : 'btn-tbl-pay' }}" title="{{ $driver->status == 'active' ? 'Deactivate' : 'Activate' }}"><i class="bx bx-{{ $driver->status == 'active' ? 'pause' : 'play' }}"></i></button>
                                </form>
                                @endcan
                                @can('delete drivers')
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleDelete({{ $driver->id }}, '{{ $driver->name }}')" title="Delete"><i class="bx bx-trash"></i></button>
                                @endcan
                            </div>
                        </td>
                        <td class="text-nowrap">
                            @if($driver->driver_id)
                                <span class="billing-lr-pill">{{ $driver->driver_id }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-nowrap fw-bold text-dark">{{ $driver->name }}</td>
                        <td class="text-nowrap">{{ $driver->phone }}</td>
                        <td class="text-muted text-nowrap font-monospace small">{{ $driver->license_number }}</td>
                        <td class="text-nowrap">{{ $driver->license_expiry ? \Carbon\Carbon::parse($driver->license_expiry)->format('d-m-Y') : '-' }}</td>
                        <td class="text-nowrap">{{ $driver->city ?? '-' }}</td>
                        <td class="text-nowrap">
                            <span class="badge bg-label-{{ $driver->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($driver->status) }}</span>
                        </td>
                        <td class="text-nowrap">
                            @php $docs = [$driver->license_front, $driver->license_back, $driver->aadhar_front, $driver->aadhar_back, $driver->pan_front, $driver->pan_back]; $uploaded = count(array_filter($docs)); @endphp
                            <span class="badge bg-label-{{ $uploaded > 0 ? 'success' : 'secondary' }}" title="{{ $uploaded }}/6 documents uploaded">
                                <i class="bx bx-file me-1"></i>{{ $uploaded }}/6
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="bx bx-user-x inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No drivers found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($drivers->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $drivers->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>

<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content erp-modal-content">
            <form method="POST" action="{{ route('admin.masters.drivers.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title erp-modal-title"><i class="bx bx-import me-2"></i>Import Drivers</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body erp-modal-body">
                    <p class="small text-muted mb-3">Download the template first, fill it in, then upload here.</p>
                    <div class="mb-2">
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
        Swal.fire({ title: 'Delete Driver?', text: "This will delete '" + name + "'!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Yes, delete it!' }).then((result) => {
            if (result.isConfirmed) { const form = document.getElementById('delete-form'); form.action = "{{ url('admin/masters/drivers') }}/" + id; form.submit(); }
        })
    }
</script>
@endsection
