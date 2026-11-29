@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-wallet-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Cash Ledger</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Cash Ledger</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.cash-ledger.export-excel', request()->all()) }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-download me-1"></i> Export Excel
                </a>
                @if(auth()->user()->can('add cash entry') || auth()->user()->can('create cash entry') || auth()->user()->isSuperAdmin())
                <button type="button" class="btn btn-erp-orange btn-sm" data-bs-toggle="modal" data-bs-target="#addEntryModal">
                    <i class="bx bx-plus-circle me-1"></i> Add Cash Entry
                </button>
                @endif
            </div>
        </div>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card {{ $currentBalance >= 0 ? 'kpi-featured' : 'kpi-danger' }}">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Current Account Balance</div>
                        <div class="kpi-value">₹{{ number_format($currentBalance, 2) }}</div>
                        <div class="kpi-sub">Total Credit - Total Debit</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-wallet"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Credit (Deposits)</div>
                        <div class="kpi-value">₹{{ number_format($totalCredit, 2) }}</div>
                        <div class="kpi-sub">Incoming cash received</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-down-arrow-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Debit (Expenses)</div>
                        <div class="kpi-value">₹{{ number_format($totalDebit, 2) }}</div>
                        <div class="kpi-sub">Outgoing expenses incurred</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-up-arrow-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Transactions</div>
                        <div class="kpi-value">{{ number_format($totalCount) }}</div>
                        <div class="kpi-sub">Matching entries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-receipt"></i></div>
                </div>
            </div>
        </div>
    </div>

    @if($accountSummaries->isNotEmpty())
    {{-- Account-Wise Outstanding Balances --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-list-ul me-2"></i>Ledger-wise Account Balances</h5>
            <span class="billing-panel-count">Overview by account</span>
        </div>
        <div class="card-body p-3">
            <div class="row g-2">
                @foreach($accountSummaries as $acc)
                <div class="col-md-4 col-sm-6">
                    <div class="billing-panel-box-white p-2 mb-0 d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="d-block text-dark small">{{ $acc->account_name ?: 'Cash in Hand' }}</strong>
                            <small class="text-muted">
                                Cr: <span class="text-info fw-semibold">₹{{ number_format($acc->total_credit, 2) }}</span> &bull;
                                Dr: <span class="text-danger fw-semibold">₹{{ number_format($acc->total_debit, 2) }}</span>
                            </small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-label-{{ $acc->balance >= 0 ? 'success' : 'danger' }} fw-bold">
                                ₹{{ number_format($acc->balance, 2) }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.cash-ledger.index') }}" class="row g-2 align-items-end">
            <div class="col-md-2 col-sm-6">
                <label class="form-label">From Date</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">To Date</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Transaction Type</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Transactions</option>
                    <option value="credit" {{ request('type') === 'credit' ? 'selected' : '' }}>Credit (Deposits)</option>
                    <option value="debit" {{ request('type') === 'debit' ? 'selected' : '' }}>Debit (Expenses)</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Account</label>
                <select name="account_name" class="form-select form-select-sm">
                    <option value="">All Accounts</option>
                    @foreach($existingAccounts as $accName)
                    <option value="{{ $accName }}" {{ request('account_name') === $accName ? 'selected' : '' }}>{{ $accName }}</option>
                    @endforeach
                </select>
            </div>
            @if(isset($branches) && $branches->count() > 1)
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Branch</label>
                <select name="branch_id" class="form-select form-select-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $b)
                    <option value="{{ $b->id }}" {{ (request('branch_id') == $b->id || (empty(request('branch_id')) && $branchId == $b->id)) ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Voucher, description..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.cash-ledger.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm" title="Reset Filters">Reset</a>
            </div>
        </form>
    </div>

    {{-- Transactions Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Cash Transaction History</h6>
            <span class="badge bg-label-primary fw-semibold">
                Showing {{ $entries->firstItem() ?? 0 }} - {{ $entries->lastItem() ?? 0 }} of {{ $entries->total() }} entries
            </span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Date</th>
                        <th>Voucher / Ref No</th>
                        <th>Account</th>
                        <th>Branch</th>
                        <th>Category</th>
                        <th>Particulars / Description</th>
                        <th class="text-end">Debit (₹)</th>
                        <th class="text-end">Credit (₹)</th>
                        <th class="text-end">Balance (₹)</th>
                        <th>Mode</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($entries as $index => $item)
                    @php
                        $isCredit = strtolower($item->transaction_type) === 'credit';
                        $amt = (float)$item->amount;
                    @endphp
                    <tr>
                        <td class="text-muted fw-semibold">{{ $entries->firstItem() + $index }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @if(auth()->user()->can('edit cash entry') || auth()->user()->isSuperAdmin())
                                <button type="button" class="btn btn-tbl-action btn-tbl-edit btn-edit-entry"
                                    data-id="{{ $item->id }}"
                                    data-account="{{ $item->account_name }}"
                                    data-type="{{ $item->transaction_type }}"
                                    data-amount="{{ $item->amount }}"
                                    data-date="{{ $item->date ? $item->date->format('Y-m-d') : '' }}"
                                    data-voucher="{{ $item->voucher_no }}"
                                    data-category="{{ $item->category }}"
                                    data-mode="{{ $item->payment_mode }}"
                                    data-branch="{{ $item->branch_id }}"
                                    data-description="{{ $item->description }}"
                                    title="Edit Entry">
                                    <i class="bx bx-edit"></i>
                                </button>
                                @endif
                                @if(auth()->user()->can('delete cash entry') || auth()->user()->isSuperAdmin())
                                <form action="{{ route('admin.cash-ledger.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this cash ledger entry?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete Entry">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                        <td class="text-nowrap">{{ $item->date ? $item->date->format('d M Y') : '-' }}</td>
                        <td>
                            @if($item->voucher_no)
                                <span class="billing-lr-pill font-monospace">{{ $item->voucher_no }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-bold text-dark">{{ $item->account_name ?: 'Cash in Hand' }}</td>
                        <td class="text-muted">{{ $item->branch?->name ?: 'N/A' }}</td>
                        <td>
                            @if($item->category)
                                <span class="badge bg-label-info">{{ $item->category }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-wrap" title="{{ $item->description }}">{{ $item->description }}</td>
                        <td class="text-end text-nowrap">
                            @if(!$isCredit)
                                <strong class="text-danger">₹{{ number_format($amt, 2) }}</strong>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if($isCredit)
                                <strong class="text-success">₹{{ number_format($amt, 2) }}</strong>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap fw-bold text-{{ ($item->running_balance ?? 0) >= 0 ? 'dark' : 'danger' }}">
                            ₹{{ number_format($item->running_balance ?? 0, 2) }}
                        </td>
                        <td><span class="badge bg-label-dark">{{ $item->payment_mode ?: 'Cash' }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-5 text-muted">
                            <i class="bx bx-wallet inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No cash ledger transactions found</div>
                            <small>Click <strong>"Add Cash Entry"</strong> to record incoming or expense cash.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($entries->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="8" class="text-end">Current Page Total:</td>
                        <td class="text-end text-danger text-nowrap">
                            ₹{{ number_format($entries->where('transaction_type', 'debit')->sum('amount'), 2) }}
                        </td>
                        <td class="text-end text-success text-nowrap">
                            ₹{{ number_format($entries->where('transaction_type', 'credit')->sum('amount'), 2) }}
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
        @if($entries->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $entries->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add Cash Entry Modal -->
<div class="modal fade" id="addEntryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <form action="{{ route('admin.cash-ledger.store') }}" method="POST">
            @csrf
            <div class="modal-content erp-modal-content">
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title erp-modal-title"><i class="bx bx-plus-circle me-1"></i> Add Cash Transaction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body erp-modal-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Transaction Type <span class="text-danger">*</span></label>
                            <select name="transaction_type" class="form-select form-select-sm fw-bold" required>
                                <option value="debit" class="text-danger fw-bold">&#x25BC; Debit (Expense / Cash Out)</option>
                                <option value="credit" class="text-success fw-bold">&#x25B2; Credit (Deposit / Cash In)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Amount (₹) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text erp-rupee-prefix">₹</span>
                                <input type="number" step="0.01" min="0.01" name="amount" class="form-control fw-bold" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Account Name <span class="text-danger">*</span></label>
                            <input type="text" name="account_name" class="form-control form-control-sm" list="account_suggestions" value="Cash in Hand" placeholder="e.g. Cash in Hand, Petty Cash" required>
                            <datalist id="account_suggestions">
                                <option value="Cash in Hand">
                                <option value="Main Branch Cash">
                                <option value="Petty Cash">
                                <option value="Driver Cash Advance">
                                <option value="Head Office Cash">
                            </datalist>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Voucher / Receipt No</label>
                            <input type="text" name="voucher_no" class="form-control form-control-sm" placeholder="Optional ref/voucher #">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Category</label>
                            <input type="text" name="category" class="form-control form-control-sm" list="category_suggestions" placeholder="e.g. Office Expense, Fuel, Client Payment">
                            <datalist id="category_suggestions">
                                <option value="Office Expense">
                                <option value="Client Payment">
                                <option value="Freight Advance">
                                <option value="Driver Advance">
                                <option value="Fuel / FastTag">
                                <option value="Bank Withdrawal">
                                <option value="Capital / Deposit">
                                <option value="Miscellaneous">
                            </datalist>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Payment Mode</label>
                            <select name="payment_mode" class="form-select form-select-sm">
                                <option value="Cash">Cash</option>
                                <option value="Cheque">Cheque</option>
                                <option value="UPI">UPI</option>
                                <option value="NEFT/RTGS">NEFT / RTGS</option>
                            </select>
                        </div>

                        @if(isset($branches) && $branches->count() > 1)
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Branch</label>
                            <select name="branch_id" class="form-select form-select-sm">
                                @foreach($branches as $b)
                                <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">Description / Particulars <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Enter reason, party name, or particulars..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Save Cash Entry</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Cash Entry Modal -->
<div class="modal fade" id="editEntryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <form id="editEntryForm" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content erp-modal-content">
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title erp-modal-title"><i class="bx bx-edit me-1"></i> Edit Cash Transaction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body erp-modal-body">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="ee_date" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Transaction Type <span class="text-danger">*</span></label>
                            <select name="transaction_type" id="ee_type" class="form-select form-select-sm fw-bold" required>
                                <option value="debit" class="text-danger fw-bold">&#x25BC; Debit (Expense / Cash Out)</option>
                                <option value="credit" class="text-success fw-bold">&#x25B2; Credit (Deposit / Cash In)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Amount (₹) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text erp-rupee-prefix">₹</span>
                                <input type="number" step="0.01" min="0.01" name="amount" id="ee_amount" class="form-control fw-bold" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Account Name <span class="text-danger">*</span></label>
                            <input type="text" name="account_name" id="ee_account" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Voucher / Receipt No</label>
                            <input type="text" name="voucher_no" id="ee_voucher" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Category</label>
                            <input type="text" name="category" id="ee_category" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark mb-1">Payment Mode</label>
                            <select name="payment_mode" id="ee_mode" class="form-select form-select-sm">
                                <option value="Cash">Cash</option>
                                <option value="Cheque">Cheque</option>
                                <option value="UPI">UPI</option>
                                <option value="NEFT/RTGS">NEFT / RTGS</option>
                            </select>
                        </div>

                        @if(isset($branches) && $branches->count() > 1)
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Branch</label>
                            <select name="branch_id" id="ee_branch" class="form-select form-select-sm">
                                @foreach($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">Description / Particulars <span class="text-danger">*</span></label>
                            <textarea name="description" id="ee_description" class="form-control form-control-sm" rows="2" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Entry</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    $('.btn-edit-entry').click(function() {
        const id = $(this).data('id');
        const url = "{{ url('admin/cash-ledger') }}/" + id;
        $('#editEntryForm').attr('action', url);

        $('#ee_date').val($(this).data('date'));
        $('#ee_type').val($(this).data('type'));
        $('#ee_amount').val($(this).data('amount'));
        $('#ee_account').val($(this).data('account'));
        $('#ee_voucher').val($(this).data('voucher'));
        $('#ee_category').val($(this).data('category'));
        $('#ee_mode').val($(this).data('mode'));
        $('#ee_branch').val($(this).data('branch'));
        $('#ee_description').val($(this).data('description'));

        $('#editEntryModal').modal('show');
    });
});
</script>
@endsection
