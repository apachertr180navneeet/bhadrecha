@extends('admin.layouts.app')

@section('content')
@php
    $totalCategories = method_exists($categories, 'total') ? $categories->total() : $categories->count();
    $activeCount = $categories->where('status', 1)->count();
    $inactiveCount = $categories->where('status', '!=', 1)->count();
    $linkedExpensesCount = $categories->sum('expenses_count');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-category"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Expense Categories</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.expenses.index') }}">Expenses</a></li>
                            <li class="breadcrumb-item active">Expense Categories</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.expenses.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to Expenses
                </a>
                @can('create expense categories')
                <button type="button" class="btn btn-erp-orange btn-sm" data-bs-toggle="modal" data-bs-target="#categoryModal">
                    <i class="bx bx-plus me-1"></i> Add Category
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
                        <div class="kpi-label">Total Categories</div>
                        <div class="kpi-value">{{ $totalCategories }}</div>
                        <div class="kpi-sub">Configured expense heads</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-category-alt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Active (Page)</div>
                        <div class="kpi-value">{{ $activeCount }}</div>
                        <div class="kpi-sub">Available for selection</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Inactive (Page)</div>
                        <div class="kpi-value">{{ $inactiveCount }}</div>
                        <div class="kpi-sub">Disabled categories</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-pause-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Linked Expenses (Page)</div>
                        <div class="kpi-value">{{ $linkedExpensesCount }}</div>
                        <div class="kpi-sub">Total mapped entries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-receipt"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Categories Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Category Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalCategories }} Categor{{ $totalCategories === 1 ? 'y' : 'ies' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0" id="categoriesTable">
                <thead>
                    <tr>
                        @if(auth()->user()->can('edit expense categories') || auth()->user()->can('delete expense categories'))
                        <th class="text-center text-nowrap">Actions</th>
                        @endif
                        <th>Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th class="text-end">Expenses Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        @if(auth()->user()->can('edit expense categories') || auth()->user()->can('delete expense categories'))
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                @can('edit expense categories')
                                <a
                                    class="btn btn-tbl-action btn-tbl-edit"
                                    href="javascript:void(0);"
                                    title="Edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#categoryModal"
                                    data-id="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    data-description="{{ $category->description }}"
                                    data-status="{{ $category->status ? 1 : 0 }}"
                                >
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                @endcan
                                @can('delete expense categories')
                                <button
                                    type="button"
                                    class="btn btn-tbl-action btn-tbl-del delete-category"
                                    title="Delete"
                                    data-id="{{ $category->id }}"
                                >
                                    <i class="bx bx-trash"></i>
                                </button>
                                @endcan
                            </div>
                        </td>
                        @endif
                        <td class="fw-bold text-dark">{{ $category->name }}</td>
                        <td class="text-muted">{{ Str::limit($category->description, 50) ?: '-' }}</td>
                        <td>
                            @if($category->status == 1)
                            <span class="badge bg-label-success">Active</span>
                            @else
                            <span class="badge bg-label-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end"><span class="badge bg-label-info">{{ $category->expenses_count }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if(method_exists($categories, 'links') && $categories->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $categories->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content erp-modal-content">
            <div class="modal-header erp-modal-header">
                <h5 class="modal-title erp-modal-title" id="categoryModalTitle">Add Expense Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="categoryForm">
                @csrf
                <input type="hidden" name="id" id="categoryId" />
                <div class="modal-body erp-modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark mb-1" for="categoryName">Name <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control form-control-sm"
                            name="name"
                            id="categoryName"
                            placeholder="Enter category name"
                            required
                        />
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark mb-1" for="categoryDescription">Description</label>
                        <textarea
                            class="form-control form-control-sm"
                            name="description"
                            id="categoryDescription"
                            rows="3"
                            placeholder="Enter description"
                        ></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div>
                        <label class="form-label small fw-bold text-dark mb-1" for="categoryStatus">Status <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm" name="status" id="categoryStatus" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm" id="categorySaveBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function () {
        let table = $("#categoriesTable").DataTable({
            paging: false,
            info: false,
            "order": []
        });

        $("#categoryModal").on("show.bs.modal", function (e) {
            let btn = $(e.relatedTarget);
            let id = btn.data("id");
            let modal = $(this);

            $("#categoryForm")[0].reset();
            $("#categoryForm").removeClass("was-validated");
            $(".invalid-feedback").text("");

            if (id) {
                modal.find(".modal-title").text("Edit Expense Category");
                modal.find("#categoryId").val(id);
                modal.find("#categoryName").val(btn.data("name"));
                modal.find("#categoryDescription").val(btn.data("description"));
                modal.find("#categoryStatus").val(btn.data("status"));
                modal.find("#categorySaveBtn").text("Update");
            } else {
                modal.find(".modal-title").text("Add Expense Category");
                modal.find("#categoryId").val("");
                modal.find("#categorySaveBtn").text("Save");
            }
        });

        $("#categoryModal").on("hidden.bs.modal", function () {
            $("#categoryForm")[0].reset();
            $("#categoryForm").removeClass("was-validated");
            $(".invalid-feedback").text("");
        });

        $("#categoryForm").on("submit", function (e) {
            e.preventDefault();
            let form = $(this);
            let id = $("#categoryId").val();
            let url = id
                ? '{{ route("admin.expense-categories.update", ":id") }}'.replace(":id", id)
                : '{{ route("admin.expense-categories.store") }}';
            let method = id ? "PUT" : "POST";

            $.ajax({
                url: url,
                method: method,
                data: form.serialize(),
                success: function (res) {
                    if (res.success) {
                        $("#categoryModal").modal("hide");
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

        $(document).on("click", ".delete-category", function () {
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
                        url: '{{ route("admin.expense-categories.destroy", ":id") }}'.replace(":id", id),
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
