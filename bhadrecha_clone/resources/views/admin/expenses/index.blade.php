@extends('admin.layouts.app')

@section('content')
@php
    $totalExpenses = method_exists($expenses, 'total') ? $expenses->total() : $expenses->count();
    $pageAmountSum = $expenses->sum('amount');
    $uniqueCategories = $expenses->pluck('category_id')->filter()->unique()->count();
    $attachmentCount = $expenses->filter(fn($e) => !empty($e->attachment))->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-wallet"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Expenses</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Expenses</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @can('view expense categories')
                <a href="{{ route('admin.expense-categories.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-category me-1"></i> Manage Categories
                </a>
                @endcan
                @can('create expenses')
                <button type="button" class="btn btn-erp-orange btn-sm" data-bs-toggle="modal" data-bs-target="#expenseModal">
                    <i class="bx bx-plus me-1"></i> Add Expense
                </button>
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
                        <div class="kpi-label">Total Expenses</div>
                        <div class="kpi-value">{{ $totalExpenses }}</div>
                        <div class="kpi-sub">Logged expense entries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-receipt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Spend (Page)</div>
                        <div class="kpi-value">₹{{ number_format($pageAmountSum, 2) }}</div>
                        <div class="kpi-sub">Current view total</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Categories (Page)</div>
                        <div class="kpi-value">{{ $uniqueCategories }}</div>
                        <div class="kpi-sub">Active expense heads</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-category-alt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Attachments (Page)</div>
                        <div class="kpi-value">{{ $attachmentCount }}</div>
                        <div class="kpi-sub">Receipts uploaded</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-paperclip"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.expenses.index') }}" id="expenseFilterForm" class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                <label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                <label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                <label class="form-label">Store</label>
                <select name="store_id" id="expenseFilterStore" class="form-select form-select-sm" {{ (auth()->user()->store_id && !($canViewAllStores ?? (auth()->user()->hasRole('Admin') || auth()->user()->can('view stores')))) ? 'disabled' : '' }}>
                    <option value="">All Stores</option>
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}" {{ (string)($selectedStoreId ?? request('store_id')) === (string)$store->id ? 'selected' : '' }}>{{ $store->store_name ?? $store->name }}</option>
                    @endforeach
                </select>
                @if(auth()->user()->store_id && !($canViewAllStores ?? (auth()->user()->hasRole('Admin') || auth()->user()->can('view stores'))))
                    <input type="hidden" name="store_id" value="{{ auth()->user()->store_id }}">
                @endif
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                <label class="form-label">Branch</label>
                <select name="branch_id" id="expenseFilterBranch" class="form-select form-select-sm" {{ (auth()->user()->branch_id && !($canViewAllBranches ?? (auth()->user()->hasRole('Admin') || auth()->user()->can('view branches')))) ? 'disabled' : '' }}>
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" data-store-id="{{ $branch->company_id ?? $branch->store_id }}" {{ (string)($selectedBranchId ?? request('branch_id')) === (string)$branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                    @endforeach
                </select>
                @if(auth()->user()->branch_id && !($canViewAllBranches ?? (auth()->user()->hasRole('Admin') || auth()->user()->can('view branches'))))
                    <input type="hidden" name="branch_id" value="{{ auth()->user()->branch_id }}">
                @endif
            </div>
            <div class="col-12 col-sm-6 col-md-4 col-xl-2 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.expenses.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Expenses Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Expenses Log</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalExpenses }} Record{{ $totalExpenses === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0" id="expensesTable">
                <thead>
                    <tr>
                        @if(auth()->user()->can('edit expenses') || auth()->user()->can('delete expenses'))
                        <th class="text-center text-nowrap">Actions</th>
                        @endif
                        <th>Date</th>
                        <th>Category</th>
                        <th class="text-end">Amount</th>
                        <th>Remarks</th>
                        <th class="text-center">Attachment</th>
                        <th>Store</th>
                        <th>Branch</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                    <tr>
                        @if(auth()->user()->can('edit expenses') || auth()->user()->can('delete expenses'))
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @can('edit expenses')
                                <a
                                    class="btn btn-tbl-action btn-tbl-edit"
                                    href="javascript:void(0);"
                                    title="Edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#expenseModal"
                                    data-id="{{ $expense->id }}"
                                    data-date="{{ \Carbon\Carbon::parse($expense->date)->format('Y-m-d') }}"
                                    data-category_id="{{ $expense->category_id }}"
                                    data-amount="{{ $expense->amount }}"
                                    data-remarks="{{ $expense->remarks }}"
                                    data-store_id="{{ $expense->store_id }}"
                                    data-branch_id="{{ $expense->branch_id }}"
                                >
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                @endcan
                                @can('delete expenses')
                                <button
                                    type="button"
                                    class="btn btn-tbl-action btn-tbl-del delete-expense"
                                    title="Delete"
                                    data-id="{{ $expense->id }}"
                                >
                                    <i class="bx bx-trash"></i>
                                </button>
                                @endcan
                            </div>
                        </td>
                        @endif
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($expense->date)->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-label-info">{{ $expense->category->name ?? 'N/A' }}</span>
                        </td>
                        <td class="text-end fw-bold text-dark">₹{{ number_format($expense->amount, 2) }}</td>
                        <td class="text-muted">{{ Str::limit($expense->remarks, 40) }}</td>
                        <td class="text-center">
                            @if($expense->attachment)
                            <a href="{{ asset($expense->attachment) }}" target="_blank" class="btn btn-tbl-action btn-tbl-view" title="Download Attachment">
                                <i class="bx bx-download"></i>
                            </a>
                            @else
                            <span class="text-muted">--</span>
                            @endif
                        </td>
                        <td>{{ $expense->store->store_name ?? $expense->store->name ?? 'N/A' }}</td>
                        <td>{{ $expense->branch->name ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if(method_exists($expenses, 'links') && $expenses->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $expenses->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="expenseModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content erp-modal-content">
            <div class="modal-header erp-modal-header">
                <h5 class="modal-title erp-modal-title" id="expenseModalTitle">Add Expense</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="expenseForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="expenseId" />
                <div class="modal-body erp-modal-body">
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1" for="expenseDate">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control form-control-sm" name="date" id="expenseDate" required />
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1" for="expenseCategory">Category <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" name="category_id" id="expenseCategory" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark mb-1" for="expenseAmount">Amount <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text erp-rupee-prefix">₹</span>
                            <input type="number" step="0.01" class="form-control" name="amount" id="expenseAmount" placeholder="0.00" required />
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1" for="expenseModalStore">Store <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" name="store_id" id="expenseModalStore" required {{ (auth()->user()->store_id && !($canViewAllStores ?? (auth()->user()->hasRole('Admin') || auth()->user()->can('view stores')))) ? 'disabled' : '' }}>
                                <option value="">Select Store</option>
                                @foreach($stores as $store)
                                    <option value="{{ $store->id }}">{{ $store->store_name ?? $store->name }}</option>
                                @endforeach
                            </select>
                            @if(auth()->user()->store_id && !($canViewAllStores ?? (auth()->user()->hasRole('Admin') || auth()->user()->can('view stores'))))
                                <input type="hidden" name="store_id" value="{{ auth()->user()->store_id }}">
                            @endif
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1" for="expenseModalBranch">Branch <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" name="branch_id" id="expenseModalBranch" required {{ (auth()->user()->branch_id && !($canViewAllBranches ?? (auth()->user()->hasRole('Admin') || auth()->user()->can('view branches')))) ? 'disabled' : '' }}>
                                <option value="">Select Branch</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" data-store-id="{{ $branch->company_id ?? $branch->store_id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                            @if(auth()->user()->branch_id && !($canViewAllBranches ?? (auth()->user()->hasRole('Admin') || auth()->user()->can('view branches'))))
                                <input type="hidden" name="branch_id" value="{{ auth()->user()->branch_id }}">
                            @endif
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark mb-1" for="expenseRemarks">Remarks</label>
                        <textarea class="form-control form-control-sm" name="remarks" id="expenseRemarks" rows="2" placeholder="Enter remarks"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div>
                        <label class="form-label small fw-bold text-dark mb-1" for="expenseAttachment">Attachment</label>
                        <input type="file" class="form-control form-control-sm" name="attachment" id="expenseAttachment" />
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm" id="expenseSaveBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function () {
        let table = $("#expensesTable").DataTable({
            paging: false,
            info: false,
            "order": []
        });

        if (window.setupDependentBranchSelect) {
            window.setupDependentBranchSelect('#expenseFilterStore', '#expenseFilterBranch');
            window.setupDependentBranchSelect('#expenseModalStore', '#expenseModalBranch');
        }

        $("#expenseModal").on("show.bs.modal", function (e) {
            let btn = $(e.relatedTarget);
            let id = btn.data("id");
            let modal = $(this);

            $("#expenseForm")[0].reset();
            $("#expenseForm").removeClass("was-validated");
            $(".invalid-feedback").text("");

            if (id) {
                modal.find(".modal-title").text("Edit Expense");
                modal.find("#expenseId").val(id);
                modal.find("#expenseDate").val(btn.data("date"));
                modal.find("#expenseCategory").val(btn.data("category_id"));
                modal.find("#expenseAmount").val(btn.data("amount"));
                modal.find("#expenseRemarks").val(btn.data("remarks"));
                modal.find("#expenseModalStore").val(btn.data("store_id"));
                if (window.setupDependentBranchSelect) {
                    window.setupDependentBranchSelect('#expenseModalStore', '#expenseModalBranch');
                }
                modal.find("#expenseModalBranch").val(btn.data("branch_id"));
                modal.find("#expenseSaveBtn").text("Update");
            } else {
                modal.find(".modal-title").text("Add Expense");
                modal.find("#expenseId").val("");
                if (window.setupDependentBranchSelect) {
                    window.setupDependentBranchSelect('#expenseModalStore', '#expenseModalBranch');
                }
                modal.find("#expenseSaveBtn").text("Save");
            }
        });

        $("#expenseModal").on("hidden.bs.modal", function () {
            $("#expenseForm")[0].reset();
            $("#expenseForm").removeClass("was-validated");
            $(".invalid-feedback").text("");
        });

        $("#expenseForm").on("submit", function (e) {
            e.preventDefault();
            let form = $(this);
            let id = $("#expenseId").val();
            let url = id
                ? '{{ route("admin.expenses.update", ":id") }}'.replace(":id", id)
                : '{{ route("admin.expenses.store") }}';
            let method = id ? "PUT" : "POST";
            let formData = new FormData(this);
            if (id) formData.append("_method", "PUT");

            $.ajax({
                url: url,
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res.success) {
                        $("#expenseModal").modal("hide");
                        if (typeof Swal !== "undefined") {
                            Swal.fire({
                                icon: "success",
                                title: res.message || "Saved successfully",
                                toast: true,
                                position: "top-end",
                                showConfirmButton: false,
                                timer: 1200
                            });
                        }
                        setTimeout(() => location.reload(), 600);
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, msg) {
                            let input = form.find('[name="' + key + '"]');
                            input.addClass("is-invalid");
                            input.siblings(".invalid-feedback").text(msg[0]);
                        });
                    } else if (typeof Swal !== "undefined") {
                        Swal.fire("Error", xhr.responseJSON?.error || xhr.responseJSON?.message || "Something went wrong", "error");
                    }
                },
            });
        });

        $(document).on("click", ".delete-expense", function () {
            let id = $(this).data("id");
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#8592a3',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.expenses.destroy", ":id") }}'.replace(":id", id),
                        method: "DELETE",
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (res) {
                            if (res.success) {
                                if (typeof Swal !== "undefined") {
                                    Swal.fire({
                                        icon: "success",
                                        title: res.message || "Deleted successfully",
                                        toast: true,
                                        position: "top-end",
                                        showConfirmButton: false,
                                        timer: 1200
                                    });
                                }
                                setTimeout(() => location.reload(), 600);
                            }
                        },
                    });
                }
            });
        });
    });
</script>
@endsection
