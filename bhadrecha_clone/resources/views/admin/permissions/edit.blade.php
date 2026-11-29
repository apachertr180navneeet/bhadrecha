@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-edit"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Permission</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.permissions.index') }}">Permissions</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $permission->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.permissions.update', $permission->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">

            {{-- Left Column: Form Fields --}}
            <div class="col-12 col-lg-7">
                <div class="card billing-panel-card border-0 h-100">
                    <div class="card-body p-3 p-md-4">

                        <div class="billing-panel-box-white mb-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bx bx-lock-open-alt text-primary"></i>
                                    <h6 class="mb-0 fw-semibold">Permission Details</h6>
                                </div>
                                <span class="badge bg-label-info">{{ $permission->roles->count() }} Assigned Roles</span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold mb-1" for="permission_name">
                                    Permission Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       id="permission_name"
                                       name="name"
                                       class="form-control form-control-sm @error('name') is-invalid @enderror"
                                       value="{{ old('name', $permission->name) }}"
                                       placeholder="e.g. view users"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="d-flex align-items-center flex-wrap gap-1 mt-2">
                                    <span class="small text-muted me-1">Quick prefix:</span>
                                    <button type="button" class="btn btn-outline-primary btn-sm perm-prefix-btn" data-prefix="view">view</button>
                                    <button type="button" class="btn btn-outline-primary btn-sm perm-prefix-btn" data-prefix="create">create</button>
                                    <button type="button" class="btn btn-outline-primary btn-sm perm-prefix-btn" data-prefix="edit">edit</button>
                                    <button type="button" class="btn btn-outline-primary btn-sm perm-prefix-btn" data-prefix="delete">delete</button>
                                </div>
                            </div>
                        </div>

                        <div class="billing-panel-box">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bx bx-collection text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Module Grouping</h6>
                            </div>
                            <label class="form-label small fw-semibold mb-1" for="permission_group">
                                Group
                            </label>
                            <input type="text"
                                   id="permission_group"
                                   name="group"
                                   class="form-control form-control-sm @error('group') is-invalid @enderror"
                                   value="{{ old('group', $permission->group) }}"
                                   placeholder="e.g. users, roles, trips">
                            <div class="form-text small">Use a group name to organize related permissions in the Roles matrix.</div>
                            @error('group')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="card-footer d-flex justify-content-end gap-2 bg-transparent border-top px-3 px-md-4 py-3">
                        <a href="{{ route('admin.permissions.index') }}" class="btn erp-btn-cancel btn-sm">
                            <i class="bx bx-x me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-erp-orange btn-sm">
                            <i class="bx bx-save me-1"></i>Update Permission
                        </button>
                    </div>
                </div>
            </div>

            {{-- Right Column: Live Preview & Naming Guide --}}
            <div class="col-12 col-lg-5">
                <div class="card billing-panel-card border-0 h-100">
                    <div class="card-body p-3 p-md-4">

                        <div class="billing-panel-box-white mb-3">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bx bx-show text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Live Matrix Preview</h6>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <span class="small text-muted">Permission Code</span>
                                <code class="fw-semibold text-primary" id="preview_perm_name">{{ old('name', $permission->name) }}</code>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <span class="small text-muted">Group</span>
                                <span class="badge bg-label-secondary" id="preview_perm_group">{{ old('group', $permission->group) ?: 'Unassigned' }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-2">
                                <span class="small text-muted">Matrix Placement</span>
                                <span class="badge bg-label-info" id="preview_perm_placement">Standard CRUD Matrix</span>
                            </div>
                        </div>

                        <div class="billing-panel-box">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bx bx-info-circle text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Naming Convention</h6>
                            </div>
                            <ul class="list-unstyled small text-muted mb-0">
                                <li class="mb-2">
                                    <i class="bx bx-check text-success me-1"></i>
                                    Use <code>view</code>, <code>create</code>, <code>edit</code>, or <code>delete</code> prefixes to automatically place the permission in the <strong>Roles Matrix</strong> columns.
                                </li>
                                <li class="mb-0">
                                    <i class="bx bx-check text-success me-1"></i>
                                    Other prefixes (e.g. <code>export trips</code>, <code>approve bills</code>) appear under <strong>Other Permissions</strong> grouped by module.
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var nameInput = document.getElementById('permission_name');
    var groupInput = document.getElementById('permission_group');
    var previewName = document.getElementById('preview_perm_name');
    var previewGroup = document.getElementById('preview_perm_group');
    var previewPlacement = document.getElementById('preview_perm_placement');
    var standardActions = ['view', 'create', 'edit', 'delete'];

    function updatePreview() {
        var nameVal = (nameInput ? nameInput.value.trim() : '') || 'view users';
        var groupVal = groupInput ? groupInput.value.trim() : '';

        if (previewName) previewName.textContent = nameVal;
        if (previewGroup) previewGroup.textContent = groupVal || 'Unassigned';

        if (previewPlacement) {
            var firstWord = nameVal.toLowerCase().split(/\s+/)[0];
            var isMatrix = standardActions.indexOf(firstWord) !== -1;
            previewPlacement.textContent = isMatrix ? 'Standard CRUD Matrix (' + firstWord.toUpperCase() + ')' : 'Other Permissions';
        }
    }

    if (nameInput) nameInput.addEventListener('input', updatePreview);
    if (groupInput) groupInput.addEventListener('input', updatePreview);

    document.querySelectorAll('.perm-prefix-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (!nameInput) return;
            var prefix = this.getAttribute('data-prefix');
            var current = nameInput.value.trim();
            var parts = current ? current.split(/\s+/) : [];
            if (parts.length > 0 && standardActions.indexOf(parts[0].toLowerCase()) !== -1) {
                parts[0] = prefix;
                nameInput.value = parts.join(' ');
            } else if (current) {
                nameInput.value = prefix + ' ' + current;
            } else {
                nameInput.value = prefix + ' ';
            }
            nameInput.focus();
            updatePreview();
        });
    });

    updatePreview();
});
</script>
@endsection
