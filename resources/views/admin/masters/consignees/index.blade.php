@extends('admin.layouts.app')

@section('content')
@php
    $totalConsignees = method_exists($consignees, 'total') ? $consignees->total() : $consignees->count();
    $activeCount = $consignees->where('status', 'active')->count();
    $inactiveCount = $consignees->where('status', '!=', 'active')->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-user-check"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Consignees</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item active">Consignees</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @canany(['create consignees', 'import consignees'])
                <button type="button" class="btn btn-erp-glass-back btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="bx bx-import me-1"></i> Import
                </button>
                <a href="{{ route('admin.masters.consignees.download-template') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-download me-1"></i> Template
                </a>
                @endcanany
                @can('delete consignees')
                <a href="{{ route('admin.masters.consignees.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                @endcan
                @can('create consignees')
                <a href="{{ route('admin.masters.consignees.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Consignee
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
                    <div class="kpi-label">Total Consignees</div>
                    <div class="kpi-value">{{ $totalConsignees }}</div>
                    <div class="kpi-sub">Registered receiver accounts</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-group"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Active (Page)</div>
                    <div class="kpi-value">{{ $activeCount }}</div>
                    <div class="kpi-sub">Enabled for bulties</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Inactive (Page)</div>
                    <div class="kpi-value">{{ $inactiveCount }}</div>
                    <div class="kpi-sub">Paused consignee records</div>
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
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, phone, GSTIN..." value="{{ request('search') }}">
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
                <a href="{{ route('admin.masters.consignees.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Consignees Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Consignee Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalConsignees }} Consignee{{ $totalConsignees === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>GSTIN</th>
                        <th>City</th>
                        @if(auth()->user()->isSuperAdmin())
                        <th>Company</th>
                        <th>Branch</th>
                        @endif
                        <th class="text-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($consignees as $index => $consignee)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ $consignees->firstItem() + $index }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @can('edit consignees')
                                <a href="{{ route('admin.masters.consignees.edit', $consignee->id) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                <a href="{{ route('admin.masters.consignees.transfer', $consignee->id) }}" class="btn btn-tbl-action btn-tbl-view" title="Transfer"><i class="bx bx-transfer-alt"></i></a>
                                <form action="{{ route('admin.masters.consignees.toggle-status', $consignee->id) }}" method="POST" class="d-inline">@csrf
                                    <button type="submit" class="btn btn-tbl-action {{ $consignee->status == 'active' ? 'btn-tbl-del' : 'btn-tbl-pay' }}" title="{{ $consignee->status == 'active' ? 'Deactivate' : 'Activate' }}"><i class="bx bx-{{ $consignee->status == 'active' ? 'pause' : 'play' }}"></i></button>
                                </form>
                                @endcan
                                @can('delete consignees')
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleDelete({{ $consignee->id }}, '{{ $consignee->name }}')" title="Delete"><i class="bx bx-trash"></i></button>
                                @endcan
                            </div>
                        </td>
                        <td class="text-nowrap fw-bold text-dark">{{ $consignee->name }}</td>
                        <td class="text-nowrap">{{ $consignee->phone }}</td>
                        <td class="text-muted text-nowrap">{{ $consignee->email ?? '-' }}</td>
                        <td class="text-muted text-nowrap font-monospace small">{{ $consignee->gstin ?? '-' }}</td>
                        <td class="text-nowrap">{{ $consignee->city ?? '-' }}</td>
                        @if(auth()->user()->isSuperAdmin())
                        <td class="text-muted text-nowrap">{{ $consignee->company->name ?? '-' }}</td>
                        <td class="text-muted text-nowrap">{{ $consignee->branch->name ?? '-' }}</td>
                        @endif
                        <td class="text-nowrap"><span class="badge bg-label-{{ $consignee->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($consignee->status) }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperAdmin() ? 10 : 8 }}" class="text-center py-5 text-muted">
                            <i class="bx bx-user-x inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No consignees found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($consignees->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $consignees->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>

<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content erp-modal-content">
            <form method="POST" action="{{ route('admin.masters.consignees.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title erp-modal-title"><i class="bx bx-import me-2"></i>Import Consignees</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body erp-modal-body">
                    <p class="small text-muted mb-3">Download the template first, fill it in, then upload here.</p>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark mb-1">Choose Excel File (xlsx, xls, csv) <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required>
                    </div>
                    @if(auth()->user()->isSuperAdmin())
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark mb-1">Company <span class="text-danger">*</span></label>
                        <select name="company_id" id="import_company_id" class="form-select form-select-sm" required>
                            <option value="">Select Company</option>
                            @foreach(\App\Models\Company::where('status','active')->get() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-bold text-dark mb-1">Branch</label>
                        <select name="branch_id" id="import_branch_id" class="form-select form-select-sm">
                            <option value="">Select Branch</option>
                        </select>
                    </div>
                    @endif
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
        Swal.fire({ title: 'Delete Consignee?', text: "This will delete '" + name + "'!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Yes, delete it!' }).then((result) => {
            if (result.isConfirmed) { const form = document.getElementById('delete-form'); form.action = "{{ url('admin/masters/consignees') }}/" + id; form.submit(); }
        })
    }
    @if(auth()->user()->isSuperAdmin())
    $(document).ready(function() {
        function loadBranches(companyId) {
            if (companyId) {
                $.ajax({ url: '{{ url("admin/users/get-branches") }}/' + companyId, type: 'GET', success: function(data) {
                    $('#import_branch_id').empty().append('<option value="">Select Branch</option>');
                    $.each(data, function(k, b) { $('#import_branch_id').append('<option value="' + b.id + '">' + b.name + '</option>'); });
                    $('#import_branch_id').trigger('change');
                }});
            } else { $('#import_branch_id').empty().append('<option value="">Select Branch</option>').trigger('change'); }
        }
        $('#import_company_id').change(function() { loadBranches($(this).val()); });
    });
    @endif
</script>
@endsection
