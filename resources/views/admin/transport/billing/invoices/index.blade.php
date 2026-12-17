@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-receipt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Invoice History</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.transport.billing') }}">Billing</a></li>
                            <li class="breadcrumb-item active">Invoice History</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="billing-panel-count">{{ $invoices->total() }} Invoice{{ $invoices->total() === 1 ? '' : 's' }}</span>
                <a href="{{ route('admin.transport.billing') }}" class="btn btn-erp-orange">
                    <i class="bx bx-plus me-1"></i> Generate Bill
                </a>
            </div>
        </div>
    </div>

    <!-- Summary KPI Strip -->
    <div class="row g-2 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Grand Total</div>
                        <div class="kpi-val">₹{{ number_format($totalAmount ?? $invoices->sum('total_amount'), 2) }}</div>
                        <p class="kpi-sub">Total billed amount</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-orange"><i class="bx bx-rupee"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Freight</div>
                        <div class="kpi-val kpi-val-emerald">₹{{ number_format($totalFreight ?? $invoices->sum('total_freight'), 2) }}</div>
                        <p class="kpi-sub">Freight charges billed</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-package"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total GST</div>
                        <div class="kpi-val kpi-val-amber">₹{{ number_format($totalGst ?? $invoices->sum('total_gst'), 2) }}</div>
                        <p class="kpi-sub">Tax billed</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-amber"><i class="bx bx-calculator"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Other Charges</div>
                        <div class="kpi-val kpi-val-danger">₹{{ number_format($totalOther ?? $invoices->sum('total_other'), 2) }}</div>
                        <p class="kpi-sub">Miscellaneous charges</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-danger"><i class="bx bx-plus-circle"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="fuel-filter-card mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('admin.transport.invoices.index') }}" class="row g-2 align-items-end">
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Invoice No, LR No, Consignor, Consignee..." value="{{ request('search') }}">
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">Type</label>
                    <select name="invoice_type" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        <option value="freight" {{ request('invoice_type') === 'freight' ? 'selected' : '' }}>Freight Bills</option>
                        <option value="toll" {{ request('invoice_type') === 'toll' ? 'selected' : '' }}>Toll Bills</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">Consignor</label>
                    <select name="consignor_id" class="form-select form-select-sm">
                        <option value="">All Consignors</option>
                        @foreach($consignors as $consignor)
                            <option value="{{ $consignor->id }}" {{ request('consignor_id') == $consignor->id ? 'selected' : '' }}>
                                {{ $consignor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Consignee</label>
                    <select name="consignee_id" class="form-select form-select-sm">
                        <option value="">All Consignees</option>
                        @foreach($consignees as $consignee)
                            <option value="{{ $consignee->id }}" {{ request('consignee_id') == $consignee->id ? 'selected' : '' }}>
                                {{ $consignee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">Date Sort</label>
                    <select name="date_sort" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="latest" {{ request('date_sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest to Oldest</option>
                        <option value="oldest" {{ request('date_sort') == 'oldest' ? 'selected' : '' }}>Oldest to Latest</option>
                    </select>
                </div>
                <div class="col-lg-6 col-md-12 d-flex justify-content-end gap-2">
                    @if(request()->filled('search') || request()->filled('invoice_type') || request()->filled('status') || request()->filled('consignor_id') || request()->filled('consignee_id') || request()->filled('from_date') || request()->filled('to_date') || request('date_sort') === 'oldest')
                    <a href="{{ route('admin.transport.invoices.index') }}" class="btn btn-outline-secondary btn-filter-reset px-3">
                        <i class="bx bx-refresh me-1"></i> Clear Filters
                    </a>
                    @endif
                    <button type="submit" class="btn btn-filter-apply px-4">
                        <i class="bx bx-filter-alt me-1"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="fuel-tabs-card">
        <div class="card-body p-0">
            <div class="fuel-table-wrap">
                <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                    <thead>
                        <tr>
                            <th class="text-center th-actions-md">Action</th>
                            <th>Invoice No</th>
                            <th>Type</th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['date_sort' => request('date_sort') === 'oldest' ? 'latest' : 'oldest']) }}" class="text-white d-inline-flex align-items-center gap-1 text-decoration-none">
                                    Date <i class="bx {{ request('date_sort') === 'oldest' ? 'bx-sort-up' : 'bx-sort-down' }} erp-sort-icon"></i>
                                </a>
                            </th>
                            <th>Consignor / Party</th>
                            <th>Consignee</th>
                            <th class="text-end">Freight (₹)</th>
                            <th class="text-end">GST (₹)</th>
                            <th class="text-end">Other (₹)</th>
                            <th class="text-end">Grand Total (₹)</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $inv)
                        <tr>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    @if(($inv->invoice_type ?? 'freight') === 'toll')
                                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin() || auth()->user()->canAny(['view invoices', 'print invoices', 'view billing', 'view toll bills']))
                                        <a href="{{ route('admin.transport.invoices.toll-print', $inv->id) }}" class="btn btn-tbl-action btn-tbl-print" title="View / Print Toll Bill">
                                            <i class="bx bx-printer"></i>
                                        </a>
                                        @endif
                                    @else
                                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin() || auth()->user()->canAny(['view invoices', 'print invoices', 'view billing']))
                                        <a href="{{ route('admin.transport.invoices.show', $inv->id) }}" class="btn btn-tbl-action btn-tbl-view" title="View / Print">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        @endif
                                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin() || auth()->user()->canAny(['create billing', 'edit billing', 'view invoices', 'print invoices']))
                                        <a href="{{ route('admin.transport.invoices.bill-generate', $inv->id) }}" class="btn btn-tbl-action btn-tbl-pay" title="Bill Generate">
                                            <i class="bx bx-receipt"></i>
                                        </a>
                                        @endif
                                    @endif
                                    @if(auth()->user()->isSuperAdmin() || auth()->user()->can('delete invoices') || auth()->user()->can('delete billing'))
                                    <form action="{{ route('admin.transport.invoices.destroy', $inv->id) }}" method="POST" class="d-inline" onsubmit="confirmDelete(event, this);">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete Invoice">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                            <td class="text-nowrap"><span class="billing-lr-pill">{{ $inv->invoice_no }}</span></td>
                            <td>
                                @if(($inv->invoice_type ?? 'freight') === 'toll')
                                    <span class="badge bg-label-info">Toll Bill</span>
                                @else
                                    <span class="badge bg-label-primary">Freight Bill</span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $inv->invoice_date->format('d M Y') }}</td>
                            <td class="billing-party-cell" title="{{ $inv->consignor_name ?? ($inv->consignor->name ?? '-') }}">{{ $inv->consignor_name ?? ($inv->consignor->name ?? '-') }}</td>
                            <td class="billing-party-cell" title="{{ $inv->consignee_names }}">{{ $inv->consignee_names }}</td>
                            <td class="text-end">₹{{ number_format($inv->total_freight, 2) }}</td>
                            <td class="text-end">
                                <div>₹{{ number_format($inv->total_gst, 2) }}</div>
                                @if($inv->gst_type === 'IGST')
                                    <span class="badge bg-label-info inv-sub-no">IGST</span>
                                @elseif($inv->gst_type === 'CGST_SGST')
                                    <span class="badge bg-label-secondary inv-sub-no">CGST+SGST</span>
                                @endif
                            </td>
                            <td class="text-end">₹{{ number_format($inv->total_other, 2) }}</td>
                            <td class="text-end fw-bold erp-pump-name">₹{{ number_format($inv->total_amount, 2) }}</td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-link dropdown-toggle text-decoration-none p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        @if($inv->status === 'paid')
                                            <span class="badge bg-label-success">Paid</span>
                                        @elseif($inv->status === 'cancelled')
                                            <span class="badge bg-label-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-label-warning">Pending</span>
                                        @endif
                                    </button>
                                    <ul class="dropdown-menu shadow-sm">
                                        <li>
                                            <form action="{{ route('admin.transport.invoices.update-status', $inv->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="pending">
                                                <button type="submit" class="dropdown-item"><i class="bx bx-time me-2"></i> Pending</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.transport.invoices.update-status', $inv->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="paid">
                                                <button type="submit" class="dropdown-item text-success"><i class="bx bx-check-circle me-2"></i> Paid</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.transport.invoices.update-status', $inv->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" class="dropdown-item text-danger"><i class="bx bx-x-circle me-2"></i> Cancelled</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">No invoices generated yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($invoices->isNotEmpty())
                    <tfoot class="billing-tfoot">
                        <tr>
                            <th colspan="6" class="text-end">Total:</th>
                            <th class="text-end">₹{{ number_format($totalFreight ?? $invoices->sum('total_freight'), 2) }}</th>
                            <th class="text-end">₹{{ number_format($totalGst ?? $invoices->sum('total_gst'), 2) }}</th>
                            <th class="text-end">₹{{ number_format($totalOther ?? $invoices->sum('total_other'), 2) }}</th>
                            <th class="text-end">₹{{ number_format($totalAmount ?? $invoices->sum('total_amount'), 2) }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
        @if($invoices->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $invoices->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@section('script')
<script>
    function confirmDelete(event, form) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete this invoice! The associated LRs will be unbilled.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endsection
