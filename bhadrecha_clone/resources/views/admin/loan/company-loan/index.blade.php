@extends('admin.layouts.app')

@section('content')
@php
    $totalLoansCount = method_exists($loans, 'total') ? $loans->total() : $loans->count();
    $pageLoanAmount = $loans->sum('loan_amount');
    $pageTotalPaid = $loans->sum('total_paid');
    $pageRemaining = $loans->sum('remaining_amount');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-buildings"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Company Loans</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Company Loans</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @can('create company loans')
                <a href="{{ route('admin.loan.company-loan.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Company Loan
                </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Loans</div>
                        <div class="kpi-value">{{ $totalLoansCount }}</div>
                        <div class="kpi-sub">Matching loan accounts</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-list-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Sanctioned (Page)</div>
                        <div class="kpi-value">₹{{ number_format($pageLoanAmount, 2) }}</div>
                        <div class="kpi-sub">Principal loan value</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Paid (Page)</div>
                        <div class="kpi-value">₹{{ number_format($pageTotalPaid, 2) }}</div>
                        <div class="kpi-sub">Repayments recorded</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-check-double"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Remaining (Page)</div>
                        <div class="kpi-value">₹{{ number_format($pageRemaining, 2) }}</div>
                        <div class="kpi-sub">Outstanding balance</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-time-five"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.loan.company-loan.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by loan ID or bank..." value="{{ request('search') }}">
            </div>
            @if(auth()->user()->isSuperAdmin())
            <div class="col-md-3">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($companies as $c)
                    <option value="{{ $c->id }}" {{ request('company_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-search me-1"></i> Search</button>
                @if(request()->hasAny(['search','status','company_id']))
                <a href="{{ route('admin.loan.company-loan.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm flex-fill">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Loans Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Company Loan Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalLoansCount }} Record{{ $totalLoansCount === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Loan ID</th>
                        @if(auth()->user()->isSuperAdmin())<th>Company</th>@endif
                        <th>Bank</th>
                        <th>Branch</th>
                        <th class="text-end">Loan Amount</th>
                        <th>Tenure</th>
                        <th class="text-end">EMI</th>
                        <th class="text-end">Given Amount</th>
                        <th class="text-end">Paid</th>
                        <th class="text-end">Remaining</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $key => $loan)
                    <tr>
                        <td class="text-muted fw-semibold">{{ ($loans->currentPage() - 1) * $loans->perPage() + $key + 1 }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @canany(['record company loan payments', 'edit company loans'])
                                <button type="button" class="btn btn-tbl-action btn-tbl-pay" onclick="showPayModal({{ $loan->id }}, '{{ $loan->loan_id }}', {{ $loan->emi_amount }})" title="Record Payment"><i class="bx bx-money"></i></button>
                                @endcanany
                                <button type="button" class="btn btn-tbl-action btn-tbl-view" onclick="showPayments({{ $loan->id }}, '{{ $loan->loan_id }}')" title="View Payments"><i class="bx bx-list-ul"></i></button>
                                @can('edit company loans')
                                <a href="{{ route('admin.loan.company-loan.edit', $loan->id) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                <form action="{{ route('admin.loan.company-loan.toggle-status', $loan->id) }}" method="POST" class="d-inline">@csrf
                                    <button type="submit" class="btn btn-tbl-action {{ $loan->status == 'active' ? 'btn-tbl-print' : 'btn-tbl-pay' }}" title="Change Status"><i class="bx bx-{{ $loan->status == 'active' ? 'pause' : 'play' }}"></i></button>
                                </form>
                                @endcan
                                @can('delete company loans')
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleDelete({{ $loan->id }}, '{{ $loan->loan_id }}')" title="Delete"><i class="bx bx-trash"></i></button>
                                @endcan
                            </div>
                        </td>
                        <td class="text-nowrap"><span class="billing-lr-pill">{{ $loan->loan_id }}</span></td>
                        @if(auth()->user()->isSuperAdmin())<td class="text-nowrap"><span class="badge bg-label-info">{{ $loan->company->name ?? '-' }}</span></td>@endif
                        <td class="fw-semibold text-dark text-nowrap">{{ $loan->bank->name ?? '-' }}</td>
                        <td class="text-muted text-nowrap">{{ $loan->branch->branch_name ?? '-' }}</td>
                        <td class="text-end fw-semibold text-dark text-nowrap">₹{{ number_format($loan->loan_amount, 2) }}</td>
                        <td class="text-nowrap">{{ $loan->tenure_months }} mo</td>
                        <td class="text-end text-nowrap">₹{{ number_format($loan->emi_amount, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($loan->given_amount, 2) }}</td>
                        <td class="text-end fw-semibold text-success text-nowrap">₹{{ number_format($loan->total_paid, 2) }}</td>
                        <td class="text-end fw-bold text-nowrap {{ $loan->remaining_amount > 0 ? 'text-danger' : 'text-success' }}">₹{{ number_format($loan->remaining_amount, 2) }}</td>
                        <td class="text-nowrap">
                            @php
                                $statusClass = $loan->status == 'active' ? 'success' : ($loan->status == 'closed' ? 'secondary' : 'danger');
                            @endphp
                            <span class="badge bg-label-{{ $statusClass }}">{{ ucfirst($loan->status) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperAdmin() ? 13 : 12 }}" class="text-center py-5 text-muted">
                            <i class="bx bx-buildings inv-empty-icon"></i>
                            No company loans found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($loans->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $loans->links() }}
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>

{{-- Record Payment Modal --}}
<div class="modal fade" id="payModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 erp-modal-content">
            <form method="POST" action="" id="payForm">
                @csrf
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title fw-bold text-white erp-modal-title mb-0"><i class="bx bx-money erp-sort-icon me-2"></i>Record Payment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body erp-modal-body p-4">
                    <div class="erp-ledger-note mb-3">
                        Loan: <strong id="payLoanId"></strong> &nbsp;|&nbsp; EMI Amount: <strong>₹<span id="payEmiAmount"></span></strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark mb-1">Amount (₹) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text erp-rupee-prefix">₹</span>
                            <input type="number" step="0.01" name="amount" id="payAmount" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark mb-1">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" max="9999-12-31" name="payment_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div>
                        <label class="form-label small fw-bold text-dark mb-1">Notes</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Optional notes"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-money me-1"></i> Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Payment History Modal --}}
<div class="modal fade" id="paymentsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 erp-modal-content">
            <div class="modal-header erp-modal-header">
                <h5 class="modal-title fw-bold text-white erp-modal-title mb-0"><i class="bx bx-list-ul erp-sort-icon me-2"></i>Payment History — <span id="paymentsLoanId"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body erp-modal-body p-3">
                <div class="table-responsive">
                    <table class="table fuel-table align-middle mb-0">
                        <thead>
                            <tr><th>#</th><th>Amount</th><th>Date</th><th>Notes</th></tr>
                        </thead>
                        <tbody id="paymentsBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top bg-light px-4 py-2 d-flex justify-content-end">
                <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function handleDelete(id, loanId) {
        Swal.fire({
            title: 'Delete Loan?',
            text: "Are you sure you want to delete '" + loanId + "'?",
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
                form.action = "{{ url('admin/loan/company-loan') }}/" + id;
                form.submit();
            }
        })
    }

    function showPayModal(id, loanId, emiAmount) {
        document.getElementById('payLoanId').textContent = loanId;
        document.getElementById('payEmiAmount').textContent = emiAmount.toFixed(2);
        document.getElementById('payAmount').value = emiAmount;
        document.getElementById('payForm').action = "{{ url('admin/loan/company-loan') }}/" + id + "/pay";
        new bootstrap.Modal(document.getElementById('payModal')).show();
    }

    function showPayments(id, loanId) {
        document.getElementById('paymentsLoanId').textContent = loanId;
        const tbody = document.getElementById('paymentsBody');
        tbody.innerHTML = '<tr><td colspan="4" class="text-center py-3">Loading...</td></tr>';
        new bootstrap.Modal(document.getElementById('paymentsModal')).show();

        fetch('{{ url("admin/loan/company-loan") }}/' + id + '/payments')
            .then(res => res.json())
            .then(data => {
                tbody.innerHTML = '';
                if (data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center py-3 text-muted">No payments recorded</td></tr>';
                    return;
                }
                data.forEach((p, i) => {
                    tbody.innerHTML += '<tr><td>' + (i + 1) + '</td><td class="fw-semibold text-success">' + parseFloat(p.amount).toFixed(2) + '</td><td>' + p.payment_date + '</td><td>' + (p.notes || '-') + '</td></tr>';
                });
            });
    }
</script>
@endsection
