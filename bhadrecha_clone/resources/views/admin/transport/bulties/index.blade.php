@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Page Header -->
    <div class="bulty-page-header">
        <div>
            <h4 class="bulty-page-title">
                <i class="bx bx-receipt"></i>
                <span>Bilties (Lorry Receipts)</span>
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bulty-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Bilties</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <div class="d-flex align-items-center gap-2 px-3 py-1 rounded-3 border shadow-xs" style="border-color: rgba(239, 68, 68, 0.25) !important; background: rgba(239, 68, 68, 0.05) !important;">
                <i class="bx bx-wallet text-danger fs-5"></i>
                <div class="lh-sm">
                    <div class="text-muted fw-semibold" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.4px;">Total Remaining</div>
                    <div class="fw-bold text-danger" style="font-size: 0.95rem;">₹{{ number_format($totalRemainingAmount ?? 0, 2) }}</div>
                </div>
            </div>
            <a href="{{ route('admin.transport.bulties.export-excel', request()->all()) }}" class="erp-act-btn erp-act-excel">
                <i class="bx bx-file"></i>
                <span>Export Excel</span>
            </a>
            @canany(['create trips', 'create bulties', 'import trip data'])
            <button type="button" class="erp-act-btn erp-act-teal" data-bs-toggle="modal" data-bs-target="#importTripModal">
                <i class="bx bx-import"></i>
                <span>Import</span>
            </button>
            <a href="{{ route('admin.transport.trips.download-template') }}" class="erp-act-btn erp-act-teal">
                <i class="bx bx-download"></i>
                <span>Template</span>
            </a>
            @endcanany
            @canany(['restore bulties', 'force delete bulties'])
            <a href="{{ route('admin.transport.bulties.trashed') }}" class="erp-act-btn erp-act-danger">
                <i class="bx bx-trash"></i>
                <span>Recycle Bin</span>
            </a>
            @endcanany
            @can('create bulties')
            <a href="{{ route('admin.transport.bulties.create') }}" class="erp-act-btn erp-act-primary">
                <i class="bx bx-plus-circle fs-6"></i>
                <span>New Bilty</span>
            </a>
            @endcan
        </div>
    </div>

    <!-- Status Cards -->
    @php
        $activeStatus = request('status');
        $statusCards = [
            'pending' => ['label' => 'Pending', 'icon' => 'bx bx-time', 'color' => '#64748B', 'bg' => 'rgba(100,116,139,0.12)'],
            'planned' => ['label' => 'Planned', 'icon' => 'bx bx-calendar-check', 'color' => '#0284C7', 'bg' => 'rgba(14,165,233,0.12)'],
            'dispatched' => ['label' => 'Dispatched', 'icon' => 'bx bx-log-out', 'color' => '#D97706', 'bg' => 'rgba(245,158,11,0.14)'],
            'in_transit' => ['label' => 'In Transit', 'icon' => 'bx bx-transfer', 'color' => '#062E39', 'bg' => 'rgba(6,46,57,0.1)'],
            'partially_delivered' => ['label' => 'Partial', 'icon' => 'bx bx-package', 'color' => '#EA580C', 'bg' => 'rgba(253,85,35,0.12)'],
            'delivered' => ['label' => 'Delivered', 'icon' => 'bx bx-check-circle', 'color' => '#059669', 'bg' => 'rgba(16,185,129,0.12)'],
            'rejected' => ['label' => 'Rejected', 'icon' => 'bx bx-x-circle', 'color' => '#DC2626', 'bg' => 'rgba(239,68,68,0.12)'],
        ];
    @endphp
    <div class="row g-2 mb-3">
        <div class="col-6 col-sm-3 col-lg">
            <a href="{{ route('admin.transport.bulties.index') }}" class="text-decoration-none">
                <div class="erp-status-card {{ !$activeStatus ? 'is-active' : '' }}" style="border-bottom-color: {{ !$activeStatus ? '#FD5523' : '#062E39' }};">
                    <div>
                        <div class="erp-status-num">{{ array_sum($statusCounts) }}</div>
                        <div class="erp-status-lbl">All</div>
                    </div>
                    <span class="erp-status-icon" style="background: rgba(6,46,57,0.1); color: #062E39;">
                        <i class="bx bx-list-ul"></i>
                    </span>
                </div>
            </a>
        </div>
        @foreach($statusCards as $status => $card)
            @php $count = $statusCounts[$status] ?? 0; $isActive = $activeStatus === $status; @endphp
            <div class="col-6 col-sm-3 col-lg">
                <a href="{{ route('admin.transport.bulties.index', array_merge(request()->except('status'), ['status' => $status])) }}" class="text-decoration-none">
                    <div class="erp-status-card {{ $isActive ? 'is-active' : '' }}" style="border-bottom-color: {{ $isActive ? '#FD5523' : $card['color'] }};">
                        <div>
                            <div class="erp-status-num" style="color: {{ $card['color'] }};">{{ $count }}</div>
                            <div class="erp-status-lbl">{{ $card['label'] }}</div>
                        </div>
                        <span class="erp-status-icon" style="background: {{ $card['bg'] }}; color: {{ $card['color'] }};">
                            <i class="{{ $card['icon'] }}"></i>
                        </span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Main Table Card with Dark-Teal Filter Toolbar -->
    <div class="erp-bulty-card">
        <div class="erp-bulty-toolbar">
            <form method="GET" action="{{ route('admin.transport.bulties.index') }}" class="row g-2 align-items-center">
                @if(request()->filled('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="erp-tb-input-wrap">
                        <i class="bx bx-search"></i>
                        <input type="text" name="search" placeholder="Search LR No, Truck, Consignor..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <div class="erp-tb-input-wrap" title="From Date">
                        <i class="bx bx-calendar"></i>
                        <input type="date" name="from_date" value="{{ request('from_date') }}">
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <div class="erp-tb-input-wrap" title="To Date">
                        <i class="bx bx-calendar"></i>
                        <input type="date" name="to_date" value="{{ request('to_date') }}">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2 dropdown">
                    @php
                        $curCompanyId = request('company_id', '');
                        $curCompanyObj = $companies->firstWhere('id', $curCompanyId);
                    @endphp
                    <input type="hidden" name="company_id" id="bulty-company-input" value="{{ $curCompanyId }}">
                    <button type="button" class="erp-tb-dd-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="text-truncate">{{ $curCompanyObj ? $curCompanyObj->name : 'All Companies' }}</span>
                        <i class="bx bx-chevron-down text-light opacity-75"></i>
                    </button>
                    <ul class="dropdown-menu erp-tb-dd-menu" style="max-height: 260px; overflow-y: auto;">
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ $curCompanyId === '' ? 'active' : '' }}"
                                onclick="document.getElementById('bulty-company-input').value=''; document.getElementById('bulty-branch-input').value=''; this.closest('form').submit();">
                                <span>All Companies</span>
                                @if($curCompanyId === '')<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                        @foreach($companies as $company)
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ (string)$curCompanyId === (string)$company->id ? 'active' : '' }}"
                                onclick="document.getElementById('bulty-company-input').value='{{ $company->id }}'; document.getElementById('bulty-branch-input').value=''; this.closest('form').submit();">
                                <span>{{ $company->name }}</span>
                                @if((string)$curCompanyId === (string)$company->id)<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-2 dropdown">
                    @php
                        $curBranchId = request('branch_id', '');
                        $curBranchObj = $branches->firstWhere('id', $curBranchId);
                    @endphp
                    <input type="hidden" name="branch_id" id="bulty-branch-input" value="{{ $curBranchId }}">
                    <button type="button" class="erp-tb-dd-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="text-truncate">{{ $curBranchObj ? $curBranchObj->name : 'All Branches' }}</span>
                        <i class="bx bx-chevron-down text-light opacity-75"></i>
                    </button>
                    <ul class="dropdown-menu erp-tb-dd-menu" style="max-height: 260px; overflow-y: auto;">
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ $curBranchId === '' ? 'active' : '' }}"
                                onclick="document.getElementById('bulty-branch-input').value=''; this.closest('form').submit();">
                                <span>All Branches</span>
                                @if($curBranchId === '')<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                        @foreach($branches as $branch)
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ (string)$curBranchId === (string)$branch->id ? 'active' : '' }}"
                                onclick="document.getElementById('bulty-branch-input').value='{{ $branch->id }}'; this.closest('form').submit();">
                                <span>{{ $branch->name }}</span>
                                @if((string)$curBranchId === (string)$branch->id)<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-2 dropdown">
                    @php
                        $billStatusLabels = ['' => 'All Bill Status', 'pending' => 'Bill Pending', 'billed' => 'Bill Generated', 'paid' => 'Bill Paid'];
                        $curBillStatus = request('bill_status', '');
                    @endphp
                    <input type="hidden" name="bill_status" id="bulty-bill-status-input" value="{{ $curBillStatus }}">
                    <button type="button" class="erp-tb-dd-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="text-truncate">{{ $billStatusLabels[$curBillStatus] ?? 'All Bill Status' }}</span>
                        <i class="bx bx-chevron-down text-light opacity-75"></i>
                    </button>
                    <ul class="dropdown-menu erp-tb-dd-menu">
                        @foreach($billStatusLabels as $val => $lbl)
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ $curBillStatus === $val ? 'active' : '' }}"
                                onclick="document.getElementById('bulty-bill-status-input').value='{{ $val }}'; this.closest('form').submit();">
                                <span>{{ $lbl }}</span>
                                @if($curBillStatus === $val)<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-2 dropdown">
                    <input type="hidden" name="date_sort" id="bulty-date-sort-input" value="{{ request('date_sort', 'latest') }}">
                    <button type="button" class="erp-tb-dd-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="text-truncate">{{ request('date_sort') == 'oldest' ? 'Oldest to Latest' : 'Latest to Oldest' }}</span>
                        <i class="bx bx-chevron-down text-light opacity-75"></i>
                    </button>
                    <ul class="dropdown-menu erp-tb-dd-menu">
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ request('date_sort', 'latest') == 'latest' ? 'active' : '' }}"
                                onclick="document.getElementById('bulty-date-sort-input').value='latest'; this.closest('form').submit();">
                                <span>Latest to Oldest</span>
                                @if(request('date_sort', 'latest') == 'latest')<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ request('date_sort') == 'oldest' ? 'active' : '' }}"
                                onclick="document.getElementById('bulty-date-sort-input').value='oldest'; this.closest('form').submit();">
                                <span>Oldest to Latest</span>
                                @if(request('date_sort') == 'oldest')<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-md-4 col-lg-auto d-flex gap-1 justify-content-lg-end">
                    <button type="submit" class="btn-tb-filter flex-grow-1 flex-lg-grow-0">Filter</button>
                    @if(request()->filled('search') || request()->filled('from_date') || request()->filled('to_date') || request()->filled('company_id') || request()->filled('branch_id') || request()->filled('bill_status') || request('date_sort') === 'oldest')
                        <a href="{{ route('admin.transport.bulties.index') }}" class="btn-tb-clear" title="Clear Filters"><i class="bx bx-x"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive text-nowrap" style="overflow-x: auto; position: relative;">
            <table class="table table-hover erp-bulty-table">
                <thead>
                    <tr>
                        <th style="width: 55px;">Actions</th>
                        <th>LR No</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['date_sort' => request('date_sort') === 'oldest' ? 'latest' : 'oldest']) }}" class="text-dark d-flex align-items-center gap-1 text-decoration-none">
                                Date <i class="bx {{ request('date_sort') === 'oldest' ? 'bx-sort-up' : 'bx-sort-down' }}" style="color: #FD5523;"></i>
                            </a>
                        </th>
                        <th>Truck No</th>
                        <th>Company</th>
                        <th>Branch</th>
                        <th>Consignor</th>
                        <th>Consignee</th>
                        <th>From → To</th>
                        <th>Weight</th>
                        <th class="text-end">Bill Amount</th>
                        <th class="text-end">Received</th>
                        <th class="text-end">Remaining</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bulties as $bulty)
                    <tr>
                        <td>
                            @canany(['view bulties', 'edit bulties', 'cancel bulties', 'delete bulties'])
                            <div class="dropdown">
                                <button type="button" class="btn erp-row-action-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-display="static"><i class="bx bx-dots-vertical-rounded"></i></button>
                                <div class="dropdown-menu">
                                    @can('view bulties')
                                    <a class="dropdown-item" href="{{ route('admin.transport.bulties.show', $bulty->id) }}"><i class="bx bx-show me-1"></i> View</a>
                                    @endcan
                                    @if(auth()->user()?->isSuperAdmin() || auth()->user()?->isCompanyAdmin() || auth()->user()?->canAny(['print bulties', 'print bilties', 'view bulties', 'view bilties']))
                                    <a class="dropdown-item" href="{{ route('admin.transport.bulties.print-bill', $bulty->id) }}" target="_blank"><i class="bx bx-printer me-1"></i> Print Bill</a>
                                    <a class="dropdown-item" href="{{ route('admin.transport.bulties.pdf', $bulty->id) }}"><i class="bx bxs-file-pdf me-1"></i> Download PDF</a>
                                    @endif
                                    @can('edit bulties')
                                    <a class="dropdown-item" href="{{ route('admin.transport.bulties.edit', $bulty->id) }}"><i class="bx bx-edit me-1"></i> Edit</a>
                                    @endcan
                                    @can('cancel bulties')
                                    @if(in_array($bulty->status, ['pending', 'planned']))
                                    <button type="button" class="dropdown-item text-danger" onclick="handleReject({{ $bulty->id }}, '{{ $bulty->lr_no }}')"><i class="bx bx-x-circle me-1"></i> Reject</button>
                                    @endif
                                    @endcan
                                    @can('delete bulties')
                                    @if(in_array($bulty->status, ['pending', 'planned']))
                                    <button type="button" class="dropdown-item text-danger" onclick="handleDelete({{ $bulty->id }}, '{{ $bulty->lr_no }}')"><i class="bx bx-trash me-1"></i> Delete</button>
                                    @endif
                                    @endcan
                                </div>
                            </div>
                            @endcanany
                        </td>
                        @php
                            $isPaid = ($bulty->invoice?->status === 'paid')
                                || ($bulty->tollInvoice?->status === 'paid')
                                || ($bulty->bill_status === 'billed' && (float) ($bulty->total_amount ?? 0) > 0 && (float) ($bulty->remaining_amount ?? 0) <= 0);
                            $isBilled = $bulty->bill_status === 'billed' || !empty($bulty->invoice_id) || !empty($bulty->toll_invoice_id);
                            if ($isPaid) {
                                $billColor = 'success';
                                $billTitle = 'Bill Paid';
                            } elseif ($isBilled) {
                                $billColor = 'warning';
                                $billTitle = 'Bill Generated (Unpaid)';
                            } else {
                                $billColor = 'danger';
                                $billTitle = 'Bill Pending';
                            }
                        @endphp
                        <td class="fw-semibold">
                            <span class="badge bg-label-{{ $billColor }} fw-semibold" title="{{ $billTitle }}">{{ $bulty->lr_no }}</span>
                        </td>
                        <td>{{ $bulty->lr_date ? (date('H:i:s', strtotime($bulty->lr_date)) !== '00:00:00' ? date('d M Y, h:i A', strtotime($bulty->lr_date)) : date('d M Y', strtotime($bulty->lr_date))) : '-' }}</td>
                        <td><strong style="color: #062E39;">{{ $bulty->vehicle->vehicle_number ?? '-' }}</strong></td>
                        <td>{{ $bulty->company->name ?? '-' }}</td>
                        <td>{{ $bulty->branch->name ?? '-' }}</td>
                        <td>{{ $bulty->consignor->name ?? '-' }}</td>
                        <td>{{ $bulty->consignee->name ?? '-' }}</td>
                        <td>{{ $bulty->originCity->name ?? '-' }} <i class="bx bx-right-arrow-alt mx-1" style="color: #FD5523;"></i> {{ $bulty->destinationCity->name ?? '-' }}</td>
                        <td>{{ number_format($bulty->bultyItems->sum('weight'), 2) }} {{ $bulty->bultyItems->first()?->unit ?: 'Ton' }}</td>
                        <td class="text-end fw-semibold">₹{{ number_format($bulty->total_amount, 2) }}</td>
                        <td class="text-end text-success fw-semibold">₹{{ number_format($bulty->advance_amount ?? 0, 2) }}</td>
                        <td class="text-end fw-bold {{ ($bulty->remaining_amount ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                            ₹{{ number_format($bulty->remaining_amount ?? 0, 2) }}
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending' => 'secondary', 'planned' => 'info',
                                    'dispatched' => 'warning', 'in_transit' => 'primary',
                                    'partially_delivered' => 'warning',
                                    'delivered' => 'success', 'rejected' => 'danger'
                                ];
                                $color = $statusColors[$bulty->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-label-{{ $color }}">{{ ucfirst(str_replace('_', ' ', $bulty->status)) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="14" class="text-center py-5">
                            <p class="text-muted mb-0">No Bilties Found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bulties->hasPages())
        <div class="erp-pagination-bar">
            <span class="erp-page-info">
                <i class="bx bx-list-ul" style="color: #FD5523;"></i>
                <span>Showing <strong>{{ $bulties->firstItem() ?? 0 }}</strong>–<strong>{{ $bulties->lastItem() ?? 0 }}</strong> of <strong>{{ $bulties->total() }}</strong> bilties</span>
            </span>
            <div>
                {{ $bulties->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" style="display: none;">@csrf @method('DELETE')</form>
<form id="reject-form" method="POST" style="display: none;">@csrf</form>

<div class="modal fade" id="importTripModal" tabindex="-1" aria-labelledby="importTripModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <form method="POST" action="{{ route('admin.transport.trips.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="erp-card-head-dark">
                    <h5 id="importTripModalLabel"><i class="bx bx-import"></i> Import Builty &amp; Trips</h5>
                    <button type="button" class="erp-modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="bx bx-x"></i></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">Upload an Excel/CSV file to create or update <strong>Builty (LR)</strong> and <strong>Trip</strong> records together in the same sheet.</p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small" style="color: #334155;">Choose Excel File (.xlsx, .xls, .csv) <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required style="padding-top: 0.45rem;">
                    </div>
                    <div class="p-2.5 px-3 rounded-3 mb-3" style="background: rgba(6, 46, 57, 0.05); border: 1px solid rgba(6, 46, 57, 0.12); padding: 0.6rem 0.85rem;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <span class="small" style="color: #062E39;"><i class="bx bx-info-circle me-1" style="color: #FD5523;"></i> Need sample format?</span>
                            <a href="{{ route('admin.transport.trips.download-template') }}" class="small fw-bold text-decoration-none" style="color: #FD5523 !important;">Download Template</a>
                        </div>
                    </div>
                    <div class="p-2.5 px-3 rounded-3 bg-light border" style="padding: 0.65rem 0.85rem;">
                        <div class="small fw-bold mb-1" style="color: #062E39;"><i class="bx bx-check-double text-success me-1"></i> Supported Details Include:</div>
                        <div class="text-muted" style="font-size: 0.76rem; line-height: 1.45;">
                            LR Details &bull; Consignor/Consignee &bull; Vehicle &amp; Driver &bull; Items/Freight &bull; GRN Details (Posting Date, Mat Doc, Gate Entry No, Supplier, Supplier No, Challan No, Gate Out Date, PO Item, Transporter Code/Name, Material Name, Challan Qty, Final Wgt) &bull; FastTag &bull; Fuel &bull; AdBlue &bull; Advance
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2 px-4">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="height: 38px; border-radius: 8px; font-weight: 600;">Cancel</button>
                    <button type="submit" class="btn btn-sm text-white px-3" style="height: 38px; border-radius: 8px; font-weight: 600; background: linear-gradient(135deg, #062E39 0%, #0A4150 100%); border: none;">
                        <i class="bx bx-upload me-1"></i> Import Bilties &amp; Trips
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.erp-bulty-table .dropdown').forEach(function (dropdownEl) {
            var toggleBtn = dropdownEl.querySelector('[data-bs-toggle="dropdown"]');
            var menuEl = dropdownEl.querySelector('.dropdown-menu');
            if (!toggleBtn || !menuEl) return;

            dropdownEl.addEventListener('show.bs.dropdown', function () {
                document.body.appendChild(menuEl);
                var rect = toggleBtn.getBoundingClientRect();
                menuEl.style.position = 'fixed';
                menuEl.style.zIndex = '99999';
                menuEl.style.minWidth = '180px';
                menuEl.style.margin = '0';
                menuEl.style.visibility = 'hidden';
                menuEl.classList.add('show');

                var menuHeight = menuEl.offsetHeight;
                var menuWidth = menuEl.offsetWidth;
                var spaceBelow = window.innerHeight - rect.bottom;
                var top = spaceBelow >= menuHeight + 8 ? rect.bottom + 4 : Math.max(8, rect.top - menuHeight - 4);
                var left = Math.min(rect.left, window.innerWidth - menuWidth - 8);
                left = Math.max(8, left);

                menuEl.style.top = top + 'px';
                menuEl.style.left = left + 'px';
                menuEl.style.right = 'auto';
                menuEl.style.bottom = 'auto';
                menuEl.style.transform = 'none';
                menuEl.style.visibility = '';
            });

            dropdownEl.addEventListener('hide.bs.dropdown', function () {
                dropdownEl.appendChild(menuEl);
                menuEl.style.position = '';
                menuEl.style.zIndex = '';
                menuEl.style.top = '';
                menuEl.style.left = '';
                menuEl.style.right = '';
                menuEl.style.bottom = '';
                menuEl.style.transform = '';
                menuEl.style.margin = '';
            });
        });
    });

    function handleDelete(id, lrNo) {
        Swal.fire({
            title: 'Delete Bilty?',
            text: "Are you sure you want to delete Bilty '" + lrNo + "'?",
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
                form.action = "{{ url('admin/transport/bulties') }}/" + id;
                form.submit();
            }
        })
    }

    function handleReject(id, lrNo) {
        Swal.fire({
            title: 'Reject Bilty?',
            text: "Are you sure you want to reject Bilty '" + lrNo + "'? This will move it to Recycle Bin.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Reject it',
            cancelButtonText: 'Cancel',
            customClass: { confirmButton: 'btn btn-danger me-3', cancelButton: 'btn btn-secondary' },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('reject-form');
                form.action = "{{ url('admin/transport/bulties') }}/" + id + "/reject";
                form.submit();
            }
        })
    }
</script>
@endsection
