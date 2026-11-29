@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-folder-plus"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Nested Folders</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.documents.index') }}">Documents</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Folders</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if(auth()->user()->isSuperAdmin() && $companies->count() > 0)
                    <form action="{{ route('admin.documents.folders.index') }}" method="GET" id="companySelectForm" class="d-flex align-items-center">
                        <select name="company_id"
                                class="form-select form-select-sm"
                                onchange="document.getElementById('companySelectForm').submit();"
                                aria-label="Filter by Company">
                            <option value="">All Companies</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}" {{ $companyId == $comp->id ? 'selected' : '' }}>
                                    {{ $comp->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
                <a href="{{ route('admin.documents.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back to Documents
                </a>
                <button type="button" class="btn btn-erp-orange btn-sm" data-bs-toggle="modal" data-bs-target="#createFolderModal">
                    <i class="bx bx-folder-plus me-1"></i>Create Folder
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Folders</div>
                    <div class="kpi-value">{{ $folders->count() }}</div>
                    <div class="kpi-sub">Configured folder hierarchy</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-folder"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Active Folders</div>
                    <div class="kpi-value">{{ $folders->where('status', 'active')->count() }}</div>
                    <div class="kpi-sub">Available for document uploads</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-check-circle"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Linked Documents</div>
                    <div class="kpi-value">{{ $folders->sum('documents_count') }}</div>
                    <div class="kpi-sub">Total files across folders</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-file"></i></span>
            </div>
        </div>
    </div>

    {{-- Folders Table Card --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-list-ul text-primary"></i>
                <h6 class="mb-0 fw-semibold">All Folders</h6>
                <span class="badge bg-label-primary">{{ $folders->count() }}</span>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table mb-0">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th class="text-center" width="110">Actions</th>
                        <th>Folder Name &amp; Path</th>
                        <th>Associated Category</th>
                        <th>Parent Folder</th>
                        <th>Branch</th>
                        <th>Total Documents</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($folders as $index => $folder)
                        <tr>
                            <td class="text-muted fw-medium">{{ $index + 1 }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button type="button"
                                            class="btn-tbl-action btn-tbl-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editFolderModal{{ $folder->id }}"
                                            title="Edit Folder">
                                        <i class="bx bx-edit-alt"></i>
                                    </button>
                                    <form action="{{ route('admin.documents.folders.destroy', $folder->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Deleting folder will unassign documents in it. Continue?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn-tbl-action btn-tbl-del"
                                                title="Delete Folder">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-primary">
                                    <i class="bx bx-folder-open me-1"></i>{{ $folder->name }}
                                </div>
                                <div class="small text-muted">{{ $folder->full_path }}</div>
                            </td>
                            <td class="text-muted">{{ $folder->category ? $folder->category->name : 'General' }}</td>
                            <td class="text-muted">{{ $folder->parent ? $folder->parent->name : 'Root Level' }}</td>
                            <td class="text-muted">{{ $folder->branch ? $folder->branch->name : 'All Branches' }}</td>
                            <td>
                                <span class="badge bg-label-info">{{ $folder->documents_count }} Documents</span>
                            </td>
                            <td>
                                @if($folder->status === 'active')
                                    <span class="badge bg-label-success">Active</span>
                                @else
                                    <span class="badge bg-label-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-folder-open"></i></span>
                                <div class="fw-semibold text-dark">No Folders Created Yet</div>
                                <div class="text-muted small mb-3">Create a folder to organize documents into nested hierarchies.</div>
                                <button type="button" class="btn btn-erp-orange btn-sm" data-bs-toggle="modal" data-bs-target="#createFolderModal">
                                    <i class="bx bx-folder-plus me-1"></i>Create Folder
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Edit Folder Modals --}}
@foreach($folders as $folder)
    <div class="modal fade" id="editFolderModal{{ $folder->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('admin.documents.folders.update', $folder->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header modal-header-premium">
                        <h5 class="modal-title fw-bold mb-0">Edit Folder: {{ $folder->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body erp-modal-body p-3 p-md-4">
                        @if(auth()->user()->isSuperAdmin())
                            <div class="mb-3">
                                <label class="form-label small fw-semibold mb-1">
                                    Company <span class="text-danger">*</span>
                                </label>
                                <select name="company_id"
                                        class="form-select form-select-sm company-select"
                                        data-branch-target="#edit_folder_branch_{{ $folder->id }}"
                                        required>
                                    <option value="">Select Company</option>
                                    @foreach($companies as $comp)
                                        <option value="{{ $comp->id }}" {{ $folder->company_id == $comp->id ? 'selected' : '' }}>
                                            {{ $comp->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="company_id" value="{{ $folder->company_id ?? auth()->user()->company_id }}">
                        @endif

                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">
                                Folder Name <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   class="form-control form-control-sm"
                                   value="{{ $folder->name }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Parent Folder</label>
                            <select name="parent_id" class="form-select form-select-sm">
                                <option value="">Root Level</option>
                                @foreach($allFolders as $f)
                                    @if($f->id != $folder->id)
                                        <option value="{{ $f->id }}" {{ $folder->parent_id == $f->id ? 'selected' : '' }}>
                                            {{ $f->full_path }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold mb-1">Category</label>
                                <select name="category_id" class="form-select form-select-sm">
                                    <option value="">Select Category (Optional)</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ $folder->category_id == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold mb-1">Branch</label>
                                <select name="branch_id" id="edit_folder_branch_{{ $folder->id }}" class="form-select form-select-sm">
                                    <option value="">All Branches</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ $folder->branch_id == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">Description</label>
                            <textarea name="description" class="form-control form-control-sm" rows="2">{{ $folder->description }}</textarea>
                        </div>

                        <div>
                            <label class="form-label small fw-semibold mb-1">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="active" {{ $folder->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $folder->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-erp-orange btn-sm">
                            <i class="bx bx-save me-1"></i>Update Folder
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

{{-- Create Folder Modal --}}
<div class="modal fade" id="createFolderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.documents.folders.store') }}" method="POST">
                @csrf
                <div class="modal-header modal-header-premium">
                    <h5 class="modal-title fw-bold mb-0">Create New Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body erp-modal-body p-3 p-md-4">
                    @if(auth()->user()->isSuperAdmin())
                        <div class="mb-3">
                            <label class="form-label small fw-semibold mb-1">
                                Company <span class="text-danger">*</span>
                            </label>
                            <select name="company_id"
                                    id="create_folder_company_id"
                                    class="form-select form-select-sm company-select"
                                    data-branch-target="#create_folder_branch_id"
                                    required>
                                <option value="">Select Company</option>
                                @foreach($companies as $comp)
                                    <option value="{{ $comp->id }}" {{ $companyId == $comp->id ? 'selected' : '' }}>
                                        {{ $comp->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <input type="hidden" name="company_id" value="{{ $companyId ?? auth()->user()->company_id }}">
                    @endif

                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">
                            Folder Name <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control form-control-sm"
                               placeholder="e.g. Accounts, HR, Employees, RC, Insurance"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">Parent Folder (Nested)</label>
                        <select name="parent_id" class="form-select form-select-sm">
                            <option value="">Root Level (Top Level Folder)</option>
                            @foreach($allFolders as $f)
                                <option value="{{ $f->id }}">{{ $f->full_path }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Associated Category</label>
                            <select name="category_id" class="form-select form-select-sm">
                                <option value="">Select Category (Optional)</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Branch</label>
                            <select name="branch_id" id="create_folder_branch_id" class="form-select form-select-sm">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1">Description</label>
                        <textarea name="description"
                                  class="form-control form-control-sm"
                                  rows="2"
                                  placeholder="Folder description..."></textarea>
                    </div>

                    <div>
                        <label class="form-label small fw-semibold mb-1">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm">
                        <i class="bx bx-save me-1"></i>Save Folder
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    $(document).on('change', '.company-select', function() {
        var companyId = $(this).val();
        var branchTarget = $(this).data('branch-target');
        var $branchSelect = $(branchTarget);

        if (!$branchSelect.length) return;

        $branchSelect.html('<option value="">Loading branches...</option>');

        if (companyId) {
            $.ajax({
                url: '{{ url("admin/users/get-branches") }}/' + companyId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    var options = '<option value="">All Branches</option>';
                    $.each(data, function(index, branch) {
                        options += '<option value="' + branch.id + '">' + branch.name + '</option>';
                    });
                    $branchSelect.html(options).trigger('change');
                },
                error: function() {
                    $branchSelect.html('<option value="">All Branches</option>').trigger('change');
                }
            });
        } else {
            $branchSelect.html('<option value="">All Branches</option>').trigger('change');
        }
    });
});
</script>
@endsection
