@extends('admin.layouts.app')

@section('content')
@php
    $totalRecords = method_exists($records, 'total') ? $records->total() : $records->count();
    $pageAdvance = $records->sum('advance_amount');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-money"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Bilty Advance Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Bilty Advance Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.bilty-advance-details.export', request()->except('page')) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Excel Export
                </a>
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

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Records</div>
                    <div class="kpi-value">{{ $totalRecords }}</div>
                    <div class="kpi-sub">Matching bilty advances</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-list-ul"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Advance (Page)</div>
                    <div class="kpi-value">₹{{ number_format($pageAdvance, 2) }}</div>
                    <div class="kpi-sub">Current page total</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-wallet"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div>
                    <div class="kpi-label">Total Filtered Advance</div>
                    <div class="kpi-value">₹{{ number_format($totalAdvance, 2) }}</div>
                    <div class="kpi-sub">Across all matching LRs</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
            </div>
        </div>
    </div>

    {{-- Record Entry / Edit Form Panel --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bx {{ isset($editRecord) ? 'bx-edit' : 'bx-plus-circle' }} me-2"></i>
                {{ isset($editRecord) ? 'Edit Bilty Advance' : 'Add Bilty Advance Record' }}
            </h5>
            @if(isset($editRecord))
                <a href="{{ route('admin.reports.bilty-advance-details.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-x me-1"></i> Cancel Edit
                </a>
            @else
                <span class="billing-panel-count">Required *</span>
            @endif
        </div>
        <div class="card-body p-3">
            <form method="POST" action="{{ isset($editRecord) ? route('admin.reports.bilty-advance-details.update', $editRecord->id) : route('admin.reports.bilty-advance-details.store') }}">
                @csrf
                @if(isset($editRecord))
                    @method('PUT')
                @endif

                <div class="billing-panel-box-white mb-0">
                    <div class="row g-2">
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-dark mb-1" for="lr_search_branch_filter">LR Branch Filter</label>
                            <select id="lr_search_branch_filter" class="form-select form-select-sm no-select2">
                                <option value="all">All Branches</option>
                                @foreach($branches as $br)
                                    <option value="{{ $br->id }}">{{ $br->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1" for="bulty_id">Global LR Search (Lorry Receipt) <span class="text-danger">*</span></label>
                            @php
                                $selectedBultyId = old('bulty_id', $editRecord->bulty_id ?? '');
                                $selectedBultyObj = $selectedBultyId
                                    ? (($editRecord && $editRecord->builty && (int)$editRecord->builty->id === (int)$selectedBultyId)
                                        ? $editRecord->builty
                                        : \App\Models\Bulty::withoutGlobalScope('company')->with(['company:id,name', 'branch:id,name'])->find($selectedBultyId))
                                    : null;
                            @endphp
                            <select name="bulty_id" id="bulty_id" class="form-select form-select-sm no-select2 @error('bulty_id') is-invalid @enderror" required>
                                <option value="">-- Search LR No, Party, Mobile, Vehicle --</option>
                                @if($selectedBultyObj)
                                    <option value="{{ $selectedBultyObj->id }}"
                                        data-company="{{ $selectedBultyObj->company?->name ?? 'N/A' }}"
                                        data-branch="{{ $selectedBultyObj->branch?->name ?? 'N/A' }}"
                                        selected>
                                        {{ $selectedBultyObj->lr_no }} ({{ $selectedBultyObj->company?->name ?? 'No Co.' }} - {{ $selectedBultyObj->branch?->name ?? 'No Br.' }})
                                    </option>
                                @endif
                            </select>
                            @error('bulty_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-dark mb-1" for="date">Date <span class="text-danger">*</span></label>
                            <input type="date" max="9999-12-31" name="date" id="date" class="form-control form-control-sm @error('date') is-invalid @enderror"
                                value="{{ old('date', isset($editRecord->date) ? $editRecord->date->format('Y-m-d') : date('Y-m-d')) }}" required>
                            @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-dark mb-1">Company (Auto-fetched)</label>
                            <input type="text" id="company_display" class="form-control form-control-sm bg-light" readonly
                                placeholder="Select LR"
                                value="{{ isset($editRecord) ? ($editRecord->company?->name ?? '-') : ($selectedBultyObj?->company?->name ?? '') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-dark mb-1">Branch (Auto-fetched)</label>
                            <input type="text" id="branch_display" class="form-control form-control-sm bg-light" readonly
                                placeholder="Select LR"
                                value="{{ isset($editRecord) ? ($editRecord->branch?->name ?? '-') : ($selectedBultyObj?->branch?->name ?? '') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1" for="advance_amount">Advance Amount (₹) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text erp-rupee-prefix">₹</span>
                                <input type="number" step="0.01" min="0" name="advance_amount" id="advance_amount"
                                    class="form-control @error('advance_amount') is-invalid @enderror"
                                    placeholder="0.00"
                                    value="{{ old('advance_amount', isset($editRecord) ? $editRecord->advance_amount : '') }}" required>
                            </div>
                            @error('advance_amount') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1" for="bank_name">Bank Name</label>
                            <input type="text" name="bank_name" id="bank_name"
                                class="form-control form-control-sm @error('bank_name') is-invalid @enderror"
                                placeholder="Enter Bank Name..."
                                value="{{ old('bank_name', $editRecord->bank_name ?? '') }}">
                            @error('bank_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1" for="bank_account_no">Account No.</label>
                            <input type="text" name="bank_account_no" id="bank_account_no"
                                class="form-control form-control-sm @error('bank_account_no') is-invalid @enderror"
                                placeholder="Enter Account Number..."
                                value="{{ old('bank_account_no', $editRecord->bank_account_no ?? '') }}">
                            @error('bank_account_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-dark mb-1" for="bank_ifsc">IFSC Code</label>
                            <input type="text" name="bank_ifsc" id="bank_ifsc"
                                class="form-control form-control-sm text-uppercase @error('bank_ifsc') is-invalid @enderror"
                                placeholder="Enter IFSC Code..."
                                value="{{ old('bank_ifsc', $editRecord->bank_ifsc ?? '') }}">
                            @error('bank_ifsc') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            @php
                                $utrValues = old('utr_numbers');
                                if (!is_array($utrValues)) {
                                    $utrValues = isset($editRecord) ? $editRecord->all_utr_numbers : [];
                                }
                                $utrValues = array_values(array_slice($utrValues, 0, 4));
                                if (empty($utrValues)) {
                                    $utrValues = [''];
                                }
                            @endphp
                            <div class="p-2 rounded-2 border bg-light bg-opacity-50">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <label class="form-label small fw-bold text-dark mb-0">
                                        <i class="bx bx-transfer-alt text-primary me-1"></i>UTR Number(s)
                                        <span class="text-muted fw-normal">(UPI / Bank Ref — Max 4)</span>
                                    </label>
                                    <button type="button" id="btn_add_utr" class="btn btn-sm btn-outline-primary {{ count($utrValues) >= 4 ? 'd-none' : '' }}" style="padding: 2px 10px; font-size: 0.75rem; line-height: 1.4;">
                                        <i class="bx bx-plus me-1"></i>Add Another UTR
                                    </button>
                                </div>
                                <div id="utr_fields_container" class="row g-2">
                                    @foreach($utrValues as $utrIdx => $utrVal)
                                        <div class="col-md-6 col-lg-3 utr-input-row">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-white text-muted fw-semibold utr-index-label" style="min-width: 38px;">#{{ $utrIdx + 1 }}</span>
                                                <input type="text" name="utr_numbers[]" maxlength="100"
                                                    class="form-control @error('utr_numbers.' . $utrIdx) is-invalid @enderror"
                                                    placeholder="UTR / UPI Ref..."
                                                    value="{{ $utrVal }}">
                                                <button type="button" class="btn btn-outline-danger btn-remove-utr {{ count($utrValues) <= 1 ? 'd-none' : '' }}" title="Remove UTR">
                                                    <i class="bx bx-x"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @error('utr_numbers') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                @error('utr_numbers.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-10">
                            <label class="form-label small fw-bold text-dark mb-1" for="remarks">Remarks / Notes</label>
                            <input type="text" name="remarks" id="remarks"
                                class="form-control form-control-sm @error('remarks') is-invalid @enderror"
                                placeholder="Enter any free text comments or notes..."
                                value="{{ old('remarks', $editRecord->remarks ?? '') }}">
                            @error('remarks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-erp-orange btn-sm w-100 d-inline-flex align-items-center justify-content-center" style="min-height: 31px; padding-top: 0.35rem; padding-bottom: 0.35rem;">
                                <i class="bx {{ isset($editRecord) ? 'bx-check-circle' : 'bx-save' }} me-1"></i>
                                <span>{{ isset($editRecord) ? 'Update' : 'Save Advance' }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.bilty-advance-details.index') }}" class="row g-2 align-items-end">
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Date From</label>
                <input type="date" max="9999-12-31" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Date To</label>
                <input type="date" max="9999-12-31" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label" for="filter_bulty_id">LR Number</label>
                @php
                    $filterBultyId = request('bulty_id');
                    $filterBultyObj = $filterBultyId
                        ? \App\Models\Bulty::withoutGlobalScope('company')->with(['company:id,name', 'branch:id,name'])->find($filterBultyId)
                        : null;
                @endphp
                <select name="bulty_id" id="filter_bulty_id" class="form-select form-select-sm no-select2">
                    <option value="">All LRs</option>
                    @if($filterBultyObj)
                        <option value="{{ $filterBultyObj->id }}" selected>
                            {{ $filterBultyObj->lr_no }} ({{ $filterBultyObj->company?->name ?? 'No Co.' }} - {{ $filterBultyObj->branch?->name ?? 'No Br.' }})
                        </option>
                    @endif
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ request('company_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Branch</label>
                <select name="branch_id" class="form-select form-select-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ request('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Date Sort</label>
                <select name="date_sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="latest" {{ request('date_sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest to Oldest</option>
                    <option value="oldest" {{ request('date_sort') == 'oldest' ? 'selected' : '' }}>Oldest to Latest</option>
                </select>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 pt-1">
                <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.bilty-advance-details.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Records Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Bilty Advance Records</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalRecords }} Record{{ $totalRecords === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center">Actions</th>
                        <th>LR Number</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['date_sort' => request('date_sort') === 'oldest' ? 'latest' : 'oldest']) }}" class="text-white text-decoration-none d-inline-flex align-items-center gap-1">
                                Date
                                <i class="bx {{ request('date_sort') === 'oldest' ? 'bx-sort-up' : 'bx-sort-down' }}"></i>
                            </a>
                        </th>
                        <th>Company</th>
                        <th>Branch</th>
                        <th class="text-end">Advance Amount</th>
                        <th>UTR Number</th>
                        <th>Bank Details</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $key => $row)
                        <tr>
                            <td class="text-muted fw-semibold">{{ $records->firstItem() + $key }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('admin.reports.bilty-advance-details.index', array_merge(request()->query(), ['edit' => $row->id])) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit">
                                        <i class="bx bx-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.reports.bilty-advance-details.destroy', $row->id) }}" onsubmit="return confirm('Are you sure you want to delete this bilty advance record?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="text-nowrap">
                                <span class="billing-lr-pill">{{ $row->builty?->lr_no ?? '-' }}</span>
                            </td>
                            <td class="text-nowrap">{{ $row->date?->format('d-m-Y') ?? '-' }}</td>
                            <td>{{ $row->company?->name ?? '-' }}</td>
                            <td class="text-muted">{{ $row->branch?->name ?? '-' }}</td>
                            <td class="text-end fw-bold text-success text-nowrap">₹{{ number_format($row->advance_amount, 2) }}</td>
                            <td>
                                @php $utrList = $row->all_utr_numbers; @endphp
                                @if(!empty($utrList))
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($utrList as $utrItem)
                                            <span class="badge bg-label-info text-dark fw-semibold">{{ $utrItem }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-muted">
                                @if($row->bank_name || $row->bank_account_no || $row->bank_ifsc)
                                    <div class="fw-semibold text-dark">{{ $row->bank_name ?: '-' }}</div>
                                    <small class="text-muted">
                                        @if($row->bank_account_no)A/C: {{ $row->bank_account_no }}@endif
                                        @if($row->bank_account_no && $row->bank_ifsc) · @endif
                                        @if($row->bank_ifsc)IFSC: {{ $row->bank_ifsc }}@endif
                                    </small>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-wrap text-muted">{{ $row->remarks ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="bx bx-money inv-empty-icon d-block mb-2"></i>
                                <div class="fw-semibold">No Bilty Advance records found.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($records->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="6" class="text-end">Total Filtered Advance Amount:</td>
                        <td class="text-end text-success text-nowrap">₹{{ number_format($totalAdvance, 2) }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        @if(method_exists($records, 'links') && $records->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $records->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@section('script')
<style>
    .select2-container--default .select2-results__option--highlighted .lr-res-meta,
    .select2-container--default .select2-results__option--highlighted .lr-res-sub {
        color: rgba(255, 255, 255, 0.9) !important;
    }
    .select2-container--default .select2-results__option--highlighted .lr-res-branch {
        background: rgba(255, 255, 255, 0.22) !important;
        color: #fff !important;
    }
</style>
<script>
$(document).ready(function() {
    var searchLrUrl = "{{ route('admin.reports.bilty-advance-details.search-lrs') }}";

    function escapeHtml(text) {
        return $('<div>').text(text || '').html();
    }

    function formatLrResult(item) {
        if (item.loading) return item.text;
        if (!item.id) return item.text;

        var lrNo = escapeHtml(item.lr_no || item.text);
        var status = escapeHtml(item.status || '-');
        var lrDate = escapeHtml(item.lr_date || '-');
        var company = escapeHtml(item.company_name || 'N/A');
        var branch = escapeHtml(item.branch_name || 'N/A');
        var consignor = escapeHtml(item.consignor || '-');
        var consignee = escapeHtml(item.consignee || '-');
        var vehicle = escapeHtml(item.vehicle_number || '-');

        return $(
            '<div class="py-1">' +
                '<div class="d-flex justify-content-between align-items-center gap-2">' +
                    '<span class="fw-bold">' + lrNo + '</span>' +
                    '<span class="badge bg-label-info lr-res-branch" style="font-size: 0.68rem;">' + status + '</span>' +
                '</div>' +
                '<div class="small fw-semibold lr-res-meta" style="color:#062E39;">' +
                    company + ' &bull; ' + branch +
                '</div>' +
                '<div class="text-muted lr-res-sub" style="font-size: 0.72rem;">' +
                    lrDate + ' | ' + vehicle + ' | ' + consignor + ' &rarr; ' + consignee +
                '</div>' +
            '</div>'
        );
    }

    function formatLrSelection(item) {
        if (!item.id) return item.text;
        if (item.lr_no) {
            return item.lr_no + ' (' + (item.company_name || 'No Co.') + ' - ' + (item.branch_name || 'No Br.') + ')';
        }
        return item.text;
    }

    if ($.fn.select2) {
        if ($('#bulty_id').data('select2')) {
            $('#bulty_id').select2('destroy');
        }
        $('#bulty_id').select2({
            width: '100%',
            allowClear: true,
            placeholder: '-- Search LR No, Party, Mobile, Vehicle --',
            ajax: {
                url: searchLrUrl,
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term || '',
                        branch_id: $('#lr_search_branch_filter').val() || 'all',
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.results || [],
                        pagination: {
                            more: !!(data.pagination && data.pagination.more)
                        }
                    };
                },
                cache: true
            },
            minimumInputLength: 0,
            templateResult: formatLrResult,
            templateSelection: formatLrSelection
        });

        if ($('#filter_bulty_id').data('select2')) {
            $('#filter_bulty_id').select2('destroy');
        }
        $('#filter_bulty_id').select2({
            width: '100%',
            allowClear: true,
            placeholder: 'All LRs (Search LR...)',
            ajax: {
                url: searchLrUrl,
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term || '',
                        branch_id: $('select[name="branch_id"]').val() || 'all',
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.results || [],
                        pagination: {
                            more: !!(data.pagination && data.pagination.more)
                        }
                    };
                },
                cache: true
            },
            minimumInputLength: 0,
            templateResult: formatLrResult,
            templateSelection: formatLrSelection
        });
    }

    $('#bulty_id').on('select2:select', function(e) {
        var data = e.params.data || {};
        $('#company_display').val(data.company_name || '');
        $('#branch_display').val(data.branch_name || '');
    });

    $('#bulty_id').on('select2:clear', function() {
        $('#company_display').val('');
        $('#branch_display').val('');
    });

    $('#bulty_id').on('change', function() {
        var selectedOption = $(this).find(':selected');
        var companyName = selectedOption.data('company');
        var branchName = selectedOption.data('branch');
        if (companyName) $('#company_display').val(companyName);
        if (branchName) $('#branch_display').val(branchName);
        if (!$(this).val()) {
            $('#company_display').val('');
            $('#branch_display').val('');
        }
    });

    $('#lr_search_branch_filter').on('change', function() {
        if ($.fn.select2 && $('#bulty_id').data('select2')) {
            $('#bulty_id').val(null).trigger('change');
        }
    });

    // Dynamic Multiple UTR Fields (Max 4)
    function refreshUtrRows() {
        var $rows = $('#utr_fields_container .utr-input-row');
        $rows.each(function(index) {
            $(this).find('.utr-index-label').text('#' + (index + 1));
            $(this).find('.btn-remove-utr').toggleClass('d-none', $rows.length <= 1);
        });
        $('#btn_add_utr').toggleClass('d-none', $rows.length >= 4);
    }

    $('#btn_add_utr').on('click', function() {
        var $container = $('#utr_fields_container');
        var count = $container.find('.utr-input-row').length;
        if (count >= 4) return;
        var rowHtml =
            '<div class="col-md-6 col-lg-3 utr-input-row">' +
                '<div class="input-group input-group-sm">' +
                    '<span class="input-group-text bg-white text-muted fw-semibold utr-index-label" style="min-width: 38px;">#' + (count + 1) + '</span>' +
                    '<input type="text" name="utr_numbers[]" maxlength="100" class="form-control" placeholder="UTR / UPI Ref...">' +
                    '<button type="button" class="btn btn-outline-danger btn-remove-utr" title="Remove UTR"><i class="bx bx-x"></i></button>' +
                '</div>' +
            '</div>';
        $container.append(rowHtml);
        refreshUtrRows();
    });

    $(document).on('click', '.btn-remove-utr', function() {
        if ($('#utr_fields_container .utr-input-row').length <= 1) return;
        $(this).closest('.utr-input-row').remove();
        refreshUtrRows();
    });

    refreshUtrRows();
});
</script>
@endsection
