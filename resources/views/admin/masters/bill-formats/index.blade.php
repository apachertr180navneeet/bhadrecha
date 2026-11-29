@extends('admin.layouts.app')

@section('content')
@php
    $totalFormats = method_exists($formats, 'total') ? $formats->total() : $formats->count();
    $grnNewPageCount = $formats->filter(fn($f) => (bool) $f->grn_new_page)->count();
    $withGstCount = $formats->filter(fn($f) => !empty($f->gst_master_id))->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-file"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Bill Formats</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item active">Bill Formats</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.bill-formats.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Bill Format
                </a>
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Formats</div>
                    <div class="kpi-value">{{ $totalFormats }}</div>
                    <div class="kpi-sub">Configured invoice templates</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-file"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">With GST (Page)</div>
                    <div class="kpi-value">{{ $withGstCount }}</div>
                    <div class="kpi-sub">Linked to a GST rate</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-receipt"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">GRN New Page (Page)</div>
                    <div class="kpi-value">{{ $grnNewPageCount }}</div>
                    <div class="kpi-sub">Print GRN on separate page</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-copy-alt"></i></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by format name..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-search me-1"></i> Search</button>
                @if(request()->hasAny(['company_id', 'search']))
                <a href="{{ route('admin.masters.bill-formats.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Bill Formats Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Bill Format Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalFormats }} Format{{ $totalFormats === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Company</th>
                        <th>Format Name</th>
                        <th>Depot</th>
                        <th>Party</th>
                        <th>Fields</th>
                        <th class="text-nowrap">GRN New Page</th>
                        <th>GST Rate</th>
                        <th>Created By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($formats as $index => $format)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ $formats->firstItem() + $index }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.masters.bill-formats.edit', $format->id) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="deleteFormat({{ $format->id }}, '{{ $format->format_name }}')" title="Delete"><i class="bx bx-trash"></i></button>
                            </div>
                        </td>
                        <td class="text-muted text-nowrap">{{ $format->company?->name ?? '-' }}</td>
                        <td class="text-nowrap fw-bold text-dark">{{ $format->format_name }}</td>
                        <td class="text-nowrap">{{ $format->depot?->name ?? '—' }}</td>
                        <td class="text-nowrap">{{ $format->party?->name ?? '—' }}</td>
                        <td class="text-nowrap"><span class="billing-lr-pill">{{ is_array($format->visible_fields) ? count($format->visible_fields) : 0 }} fields</span></td>
                        <td class="text-nowrap">{!! $format->grn_new_page ? '<span class="badge bg-label-success">Yes</span>' : '<span class="badge bg-label-secondary">No</span>' !!}</td>
                        <td class="text-nowrap">{{ $format->gstMaster?->gst_rate ?? '—' }}</td>
                        <td class="text-muted text-nowrap">{{ $format->user?->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="bx bx-file inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No bill formats found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($formats->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $formats->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<form id="deleteFormatForm" method="POST" class="d-none">@csrf @method('DELETE')</form>
@endsection

@section('script')
<script>
function deleteFormat(id, name) {
    if (confirm('Delete bill format "' + name + '"? This cannot be undone.')) {
        var form = document.getElementById('deleteFormatForm');
        form.action = '{{ route("admin.masters.bill-formats.index") }}/' + id;
        form.submit();
    }
}
</script>
@endsection
