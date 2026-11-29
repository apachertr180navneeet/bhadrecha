@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-category"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Document Categories</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.documents.index') }}">Documents</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Categories</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.documents.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back to Documents
                </a>
                <button type="button" class="btn btn-erp-orange btn-sm" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                    <i class="bx bx-plus-circle me-1"></i>Add Category
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Categories</div>
                    <div class="kpi-value">{{ $categories->count() }}</div>
                    <div class="kpi-sub">Configured document categories</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-category"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Active Categories</div>
                    <div class="kpi-value" id="active_categories_count">{{ $categories->where('status', 'active')->count() }}</div>
                    <div class="kpi-sub">Available for document uploads</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-check-circle"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Linked Documents</div>
                    <div class="kpi-value">{{ $categories->sum('documents_count') }}</div>
                    <div class="kpi-sub">Total files across categories</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-file"></i></span>
            </div>
        </div>
    </div>

    {{-- Categories Table Card --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-list-ul text-primary"></i>
                <h6 class="mb-0 fw-semibold">All Document Categories</h6>
                <span class="badge bg-label-primary">{{ $categories->count() }}</span>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table mb-0">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th class="text-center" width="110">Actions</th>
                        <th>Category Name</th>
                        <th>Parent Category</th>
                        <th>Description</th>
                        <th>Total Documents</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $cat)
                        <tr>
                            <td class="text-muted fw-medium">{{ $index + 1 }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button type="button"
                                            class="btn-tbl-action btn-tbl-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategoryModal{{ $cat->id }}"
                                            title="Edit Category">
                                        <i class="bx bx-edit-alt"></i>
                                    </button>
                                    <form action="{{ route('admin.documents.categories.destroy', $cat->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn-tbl-action btn-tbl-del"
                                                title="Delete Category">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-primary">
                                    <i class="bx bx-folder me-1"></i>{{ $cat->name }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $cat->parent ? $cat->parent->name : '-' }}</td>
                            <td class="text-muted small">{{ Str::limit($cat->description, 40) }}</td>
                            <td>
                                <span class="badge bg-label-info">{{ $cat->documents_count }} Documents</span>
                            </td>
                            <td class="text-muted">{{ $cat->sort_order }}</td>
                            <td>
                                <div class="d-inline-flex align-items-center gap-2">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input category-status-toggle"
                                               type="checkbox"
                                               role="switch"
                                               data-id="{{ $cat->id }}"
                                               data-url="{{ route('admin.documents.categories.toggle-status', $cat->id) }}"
                                               {{ $cat->status === 'active' ? 'checked' : '' }}
                                               aria-label="Toggle status for {{ $cat->name }}">
                                    </div>
                                    <span class="badge bg-label-{{ $cat->status === 'active' ? 'success' : 'secondary' }}"
                                          id="status-badge-{{ $cat->id }}">
                                        {{ ucfirst($cat->status) }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-category"></i></span>
                                <div class="fw-semibold text-dark">No Categories Found</div>
                                <div class="text-muted small mb-3">Create a category to organize uploaded documents.</div>
                                <button type="button" class="btn btn-erp-orange btn-sm" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                                    <i class="bx bx-plus-circle me-1"></i>Add Category
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Edit Category Modals --}}
@foreach($categories as $cat)
    <div class="modal fade" id="editCategoryModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('admin.documents.categories.update', $cat->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header modal-header-premium">
                        <h5 class="modal-title fw-bold mb-0">Edit Category: {{ $cat->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body erp-modal-body p-3 p-md-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">
                                Category Name <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   class="form-control form-control-sm"
                                   value="{{ $cat->name }}"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Parent Category</label>
                            <select name="parent_id" class="form-select form-select-sm">
                                <option value="">None (Top Level Category)</option>
                                @foreach($parentCategories as $parent)
                                    @if($parent->id != $cat->id)
                                        <option value="{{ $parent->id }}" {{ $cat->parent_id == $parent->id ? 'selected' : '' }}>
                                            {{ $parent->name }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Description</label>
                            <textarea name="description" class="form-control form-control-sm" rows="2">{{ $cat->description }}</textarea>
                        </div>
                        <input type="hidden" name="status" value="{{ $cat->status }}">
                        <div>
                            <label class="form-label small fw-semibold mb-1">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control form-control-sm" value="{{ $cat->sort_order }}">
                        </div>
                    </div>
                    <div class="modal-footer border-top d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-erp-orange btn-sm">
                            <i class="bx bx-save me-1"></i>Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

{{-- Create Category Modal --}}
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.documents.categories.store') }}" method="POST">
                @csrf
                <div class="modal-header modal-header-premium">
                    <h5 class="modal-title fw-bold mb-0">Create Document Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control form-control-sm"
                               placeholder="e.g. HR Documents, Legal, GST, Insurance"
                               required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">Parent Category</label>
                        <select name="parent_id" class="form-select form-select-sm">
                            <option value="">None (Top Level Category)</option>
                            @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">Description</label>
                        <textarea name="description"
                                  class="form-control form-control-sm"
                                  rows="2"
                                  placeholder="Brief details about files under this category..."></textarea>
                    </div>
                    <input type="hidden" name="status" value="active">
                    <div>
                        <label class="form-label small fw-semibold mb-1">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control form-control-sm" value="0">
                    </div>
                </div>
                <div class="modal-footer border-top d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm">
                        <i class="bx bx-save me-1"></i>Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.category-status-toggle').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            var checkbox = this;
            var id = checkbox.getAttribute('data-id');
            var url = checkbox.getAttribute('data-url');
            var badge = document.getElementById('status-badge-' + id);

            checkbox.disabled = true;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({})
            })
            .then(function(response) {
                if (!response.ok) throw new Error('Request failed');
                return response.json();
            })
            .then(function(data) {
                if (!data.success) throw new Error(data.message || 'Unable to update status');
                var isActive = data.status === 'active';
                checkbox.checked = isActive;

                if (badge) {
                    badge.textContent = isActive ? 'Active' : 'Inactive';
                    badge.classList.toggle('bg-label-success', isActive);
                    badge.classList.toggle('bg-label-secondary', !isActive);
                }

                var activeCounter = document.getElementById('active_categories_count');
                if (activeCounter) {
                    activeCounter.textContent = document.querySelectorAll('.category-status-toggle:checked').length;
                }

                if (typeof setFlesh === 'function') {
                    setFlesh('success', data.message || 'Status updated');
                } else if (typeof Toast !== 'undefined') {
                    Toast.fire({ icon: 'success', title: data.message || 'Status updated' });
                }
            })
            .catch(function() {
                checkbox.checked = !checkbox.checked;
                if (typeof setFlesh === 'function') {
                    setFlesh('error', 'Failed to update status');
                } else if (typeof Toast !== 'undefined') {
                    Toast.fire({ icon: 'error', title: 'Failed to update status' });
                }
            })
            .finally(function() {
                checkbox.disabled = false;
            });
        });
    });
});
</script>
@endsection
