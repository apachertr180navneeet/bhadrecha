@extends('admin.layouts.app')

@section('content')
@php
    $selectedPermissions = old('permissions', $rolePermissions);
    $actionLabels = ['view' => 'View', 'create' => 'Add', 'edit' => 'Edit', 'delete' => 'Delete'];
    $permissionRows = [];
    $otherPermissions = [];
    $totalAvailablePermissions = 0;
    foreach ($permissions as $entity => $perms) {
        foreach ($perms as $perm) {
            $totalAvailablePermissions++;
            $parts = explode(' ', $perm->name);
            $action = array_shift($parts);
            if (array_key_exists($action, $actionLabels)) {
                $permissionRows[$entity][$action] = $perm;
            } else {
                $otherPermissions[$entity][] = $perm;
            }
        }
    }
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-edit"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Role</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $role->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Permission Modules</div>
                    <div class="kpi-value">{{ count($permissionRows) }}</div>
                    <div class="kpi-sub">Standard CRUD module groups</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-grid-alt"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Available Permissions</div>
                    <div class="kpi-value">{{ $totalAvailablePermissions }}</div>
                    <div class="kpi-sub">Matrix &amp; custom permissions</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-key"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Selected Permissions</div>
                    <div class="kpi-value" id="selected_perm_count">{{ count($selectedPermissions) }}</div>
                    <div class="kpi-sub">Assigned to {{ $role->name }}</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-check-shield"></i></span>
            </div>
        </div>
    </div>

    <form id="role-form" action="{{ route('admin.roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">

            {{-- Left Sticky Column: Role Config & Quick Presets --}}
            <div class="col-12 col-xl-4">
                <div class="billing-panel-sticky">
                    <div class="card billing-panel-card border-0 mb-3">
                        <div class="card-body p-3">

                            {{-- Role Name --}}
                            <div class="billing-panel-box-white mb-3">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bx bx-id-card text-primary"></i>
                                        <h6 class="mb-0 fw-semibold">Role Details</h6>
                                    </div>
                                    <span class="badge bg-label-primary">{{ $role->users->count() }} Users</span>
                                </div>
                                <label class="form-label small fw-semibold mb-1" for="role_name">
                                    Role Name <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       id="role_name"
                                       name="name"
                                       class="form-control form-control-sm @error('name') is-invalid @enderror"
                                       value="{{ old('name', $role->name) }}"
                                       placeholder="e.g. Branch Manager, Accountant"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Quick Presets --}}
                            <div class="billing-panel-box mb-3">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bx bx-slider-alt text-primary"></i>
                                    <h6 class="mb-0 fw-semibold">Quick Presets</h6>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" id="btn_select_all" class="btn btn-outline-primary btn-sm">
                                        <i class="bx bx-check-double me-1"></i>Select All
                                    </button>
                                    <button type="button" id="btn_view_only" class="btn btn-outline-info btn-sm">
                                        <i class="bx bx-show me-1"></i>View Only
                                    </button>
                                    <button type="button" id="btn_clear_all" class="btn btn-outline-secondary btn-sm">
                                        <i class="bx bx-reset me-1"></i>Clear
                                    </button>
                                </div>
                            </div>

                            {{-- Live Breakdown --}}
                            <div class="billing-panel-box-white">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bx bx-bar-chart-alt-2 text-primary"></i>
                                    <h6 class="mb-0 fw-semibold">Selection Breakdown</h6>
                                </div>
                                <div class="row g-2 text-center">
                                    <div class="col-4">
                                        <div class="billing-panel-box py-2 px-1">
                                            <div class="fw-bold text-dark" id="count_view">0</div>
                                            <div class="small text-muted">View</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="billing-panel-box py-2 px-1">
                                            <div class="fw-bold text-dark" id="count_create">0</div>
                                            <div class="small text-muted">Add</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="billing-panel-box py-2 px-1">
                                            <div class="fw-bold text-dark" id="count_edit">0</div>
                                            <div class="small text-muted">Edit</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="billing-panel-box py-2 px-1">
                                            <div class="fw-bold text-dark" id="count_delete">0</div>
                                            <div class="small text-muted">Delete</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="billing-panel-box py-2 px-1">
                                            <div class="fw-bold text-dark" id="count_other">0</div>
                                            <div class="small text-muted">Other</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="card-footer d-flex justify-content-end gap-2 bg-transparent border-top px-3 py-3">
                            <a href="{{ route('admin.roles.index') }}" class="btn erp-btn-cancel btn-sm">
                                <i class="bx bx-x me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-erp-orange btn-sm">
                                <i class="bx bx-save me-1"></i>Update Role
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Permissions Matrix & Other Permissions --}}
            <div class="col-12 col-xl-8">
                <div class="card billing-panel-card border-0 mb-3">
                    <div class="card-body p-3">

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <i class="bx bx-lock-alt text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Permissions Matrix</h6>
                                <span class="badge bg-label-primary">{{ count($permissionRows) }} Modules</span>
                                <div class="btn-group btn-group-sm ms-md-2" role="group" aria-label="Matrix filter">
                                    <button type="button" class="btn btn-outline-primary active matrix-filter-btn" data-filter="all">All</button>
                                    <button type="button" class="btn btn-outline-primary matrix-filter-btn" data-filter="selected">Selected</button>
                                    <button type="button" class="btn btn-outline-primary matrix-filter-btn" data-filter="unselected">Unselected</button>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="input-group input-group-sm">
                                    <input type="text"
                                           id="permission_search"
                                           class="form-control form-control-sm"
                                           placeholder="Search module or permission...">
                                    <button type="button"
                                            class="btn btn-outline-secondary btn-sm d-none"
                                            id="clear_permission_search"
                                            title="Clear search">
                                        <i class="bx bx-x"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card fuel-table-card border mb-0">
                            <div class="table-responsive erp-matrix-scroll">
                                <table class="table table-sm fuel-table erp-role-matrix mb-0">
                                    <thead>
                                        <tr>
                                            <th>Module</th>
                                            <th class="text-center" width="80">
                                                <div class="form-check">
                                                    <input class="form-check-input all-select-all" type="checkbox" id="select_all_permissions">
                                                    <label class="form-check-label" for="select_all_permissions">All</label>
                                                </div>
                                            </th>
                                            @foreach($actionLabels as $actionKey => $label)
                                                <th class="text-center" width="90">
                                                    <div class="form-check">
                                                        <input class="form-check-input col-select-all" type="checkbox" data-col="{{ $actionKey }}" id="col_all_{{ $actionKey }}">
                                                        <label class="form-check-label" for="col_all_{{ $actionKey }}">{{ $label }}</label>
                                                    </div>
                                                </th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($permissionRows as $entity => $rowPermissions)
                                            @php
                                                $rowSlug = Illuminate\Support\Str::slug($entity, '_');
                                                $rowTotal = count($rowPermissions);
                                            @endphp
                                            <tr data-entity="{{ $rowSlug }}" data-total="{{ $rowTotal }}">
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <i class="bx bx-cube text-primary"></i>
                                                            <span class="fw-semibold text-dark">{{ ucwords($entity) }}</span>
                                                        </div>
                                                        <span class="erp-row-count-badge row-count-badge">0/{{ $rowTotal }}</span>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="form-check d-inline-block mb-0">
                                                        <input class="form-check-input row-select-all"
                                                               type="checkbox"
                                                               data-row="{{ $rowSlug }}"
                                                               id="row_all_{{ $rowSlug }}">
                                                    </div>
                                                </td>
                                                @foreach(array_keys($actionLabels) as $actionKey)
                                                    <td class="text-center">
                                                        @if(isset($rowPermissions[$actionKey]))
                                                            <div class="form-check d-inline-block mb-0">
                                                                <input class="form-check-input permissions-checkbox entity-checkbox entity-{{ $rowSlug }}"
                                                                       type="checkbox"
                                                                       data-action="{{ $actionKey }}"
                                                                       name="permissions[]"
                                                                       value="{{ $rowPermissions[$actionKey]->id }}"
                                                                       id="perm_{{ $rowPermissions[$actionKey]->id }}"
                                                                       {{ in_array($rowPermissions[$actionKey]->id, $selectedPermissions) ? 'checked' : '' }}>
                                                            </div>
                                                        @else
                                                            <span class="text-muted">&mdash;</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if(count($otherPermissions))
                            <div class="billing-panel-box mt-3" id="other_permissions_container">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bx bx-customize text-primary"></i>
                                        <h6 class="mb-0 fw-semibold">Other Permissions</h6>
                                    </div>
                                    <span class="badge bg-label-info">{{ count($otherPermissions) }} Groups</span>
                                </div>
                                <div class="row g-3">
                                    @foreach($otherPermissions as $entity => $perms)
                                        <div class="col-12 other-permission-group" data-entity="{{ strtolower($entity) }}">
                                            <div class="billing-panel-box-white">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="small fw-semibold text-primary text-uppercase">{{ ucwords($entity) }}</span>
                                                    <span class="badge bg-label-secondary">{{ count($perms) }}</span>
                                                </div>
                                                <div class="row g-2">
                                                    @foreach($perms as $perm)
                                                        <div class="col-md-4 col-sm-6 other-permission-item">
                                                            <div class="form-check">
                                                                <input class="form-check-input permissions-checkbox"
                                                                       type="checkbox"
                                                                       data-action="other"
                                                                       name="permissions[]"
                                                                       value="{{ $perm->id }}"
                                                                       id="perm_{{ $perm->id }}"
                                                                       {{ in_array($perm->id, $selectedPermissions) ? 'checked' : '' }}>
                                                                <label class="form-check-label small text-wrap" for="perm_{{ $perm->id }}">
                                                                    {{ ucfirst($perm->name) }}
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @error('permissions')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection

@section('script')
<script>
function updatePermissionState() {
    var allCheckboxes = document.querySelectorAll('.permissions-checkbox');
    var allCheckedCount = document.querySelectorAll('.permissions-checkbox:checked').length;
    var allSelect = document.querySelector('.all-select-all');
    if (allSelect) {
        allSelect.checked = allCheckboxes.length > 0 && allCheckedCount === allCheckboxes.length;
    }

    var countBadge = document.getElementById('selected_perm_count');
    if (countBadge) {
        countBadge.textContent = allCheckedCount;
    }

    ['view', 'create', 'edit', 'delete', 'other'].forEach(function(action) {
        var actionBoxes = document.querySelectorAll('.permissions-checkbox[data-action="' + action + '"]');
        var actionChecked = document.querySelectorAll('.permissions-checkbox[data-action="' + action + '"]:checked');
        var counterEl = document.getElementById('count_' + action);
        if (counterEl) {
            counterEl.textContent = actionChecked.length;
        }
        var colSelect = document.querySelector('.col-select-all[data-col="' + action + '"]');
        if (colSelect) {
            colSelect.checked = actionBoxes.length > 0 && actionChecked.length === actionBoxes.length;
        }
    });

    document.querySelectorAll('.erp-role-matrix tbody tr:not(#no_permission_match_row)').forEach(function(row) {
        var rowCheckboxes = row.querySelectorAll('.entity-checkbox');
        var rowChecked = row.querySelectorAll('.entity-checkbox:checked');
        var rowSelect = row.querySelector('.row-select-all');
        if (rowSelect) {
            rowSelect.checked = rowCheckboxes.length > 0 && rowChecked.length === rowCheckboxes.length;
        }
        row.classList.toggle('has-selected', rowChecked.length > 0);
        var rowBadge = row.querySelector('.row-count-badge');
        if (rowBadge) {
            var total = row.getAttribute('data-total') || rowCheckboxes.length;
            rowBadge.textContent = rowChecked.length + '/' + total;
        }
    });

    if (typeof window.applyMatrixFilters === 'function') {
        window.applyMatrixFilters();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.permissions-checkbox').forEach(function(cb) {
        cb.addEventListener('change', updatePermissionState);
    });

    document.querySelectorAll('.row-select-all').forEach(function(cb) {
        cb.addEventListener('change', function() {
            var row = this.closest('tr');
            var checked = this.checked;
            row.querySelectorAll('.entity-checkbox').forEach(function(c) {
                c.checked = checked;
            });
            updatePermissionState();
        });
    });

    document.querySelectorAll('.col-select-all').forEach(function(cb) {
        cb.addEventListener('change', function() {
            var col = this.getAttribute('data-col');
            var checked = this.checked;
            document.querySelectorAll('.permissions-checkbox[data-action="' + col + '"]').forEach(function(c) {
                c.checked = checked;
            });
            updatePermissionState();
        });
    });

    var allSelect = document.querySelector('.all-select-all');
    if (allSelect) {
        allSelect.addEventListener('change', function() {
            var checked = this.checked;
            document.querySelectorAll('.permissions-checkbox').forEach(function(cb) {
                cb.checked = checked;
            });
            updatePermissionState();
        });
    }

    var btnSelectAll = document.getElementById('btn_select_all');
    if (btnSelectAll) {
        btnSelectAll.addEventListener('click', function() {
            document.querySelectorAll('.permissions-checkbox').forEach(function(cb) { cb.checked = true; });
            updatePermissionState();
        });
    }

    var btnClearAll = document.getElementById('btn_clear_all');
    if (btnClearAll) {
        btnClearAll.addEventListener('click', function() {
            document.querySelectorAll('.permissions-checkbox').forEach(function(cb) { cb.checked = false; });
            updatePermissionState();
        });
    }

    var btnViewOnly = document.getElementById('btn_view_only');
    if (btnViewOnly) {
        btnViewOnly.addEventListener('click', function() {
            document.querySelectorAll('.permissions-checkbox').forEach(function(cb) {
                cb.checked = cb.getAttribute('data-action') === 'view';
            });
            updatePermissionState();
        });
    }

    updatePermissionState();

    // Permission Search + Status Filter (Module Matrix + Other Permissions)
    var searchInput = document.getElementById('permission_search');
    var clearBtn = document.getElementById('clear_permission_search');
    var activeMatrixFilter = 'all';

    window.applyMatrixFilters = function() {
        var query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        if (clearBtn) {
            clearBtn.classList.toggle('d-none', query === '');
        }

        // 1. Filter Module Matrix Table Rows
        var rows = document.querySelectorAll('.erp-role-matrix tbody tr:not(#no_permission_match_row)');
        var hasMatrixMatch = false;

        rows.forEach(function(row) {
            var text = row.textContent.toLowerCase();
            var textMatch = text.indexOf(query) !== -1;
            var isSelectedRow = row.classList.contains('has-selected');
            var statusMatch = activeMatrixFilter === 'all'
                || (activeMatrixFilter === 'selected' && isSelectedRow)
                || (activeMatrixFilter === 'unselected' && !isSelectedRow);
            var match = textMatch && statusMatch;
            row.classList.toggle('d-none', !match);
            if (match) hasMatrixMatch = true;
        });

        var noMatchRow = document.getElementById('no_permission_match_row');
        if (!hasMatrixMatch) {
            var msg = query ? 'No modules matching "' + query + '"' : 'No modules in this filter';
            if (!noMatchRow) {
                var tbody = document.querySelector('.erp-role-matrix tbody');
                noMatchRow = document.createElement('tr');
                noMatchRow.id = 'no_permission_match_row';
                noMatchRow.innerHTML = '<td colspan="6" class="text-center py-4 text-muted"><i class="bx bx-search-alt-2 fs-3 d-block mb-1"></i>' + msg + '</td>';
                tbody.appendChild(noMatchRow);
            } else {
                noMatchRow.querySelector('td').innerHTML = '<i class="bx bx-search-alt-2 fs-3 d-block mb-1"></i>' + msg;
                noMatchRow.classList.remove('d-none');
            }
        } else if (noMatchRow) {
            noMatchRow.classList.add('d-none');
        }

        // 2. Filter Other Permissions
        var otherGroups = document.querySelectorAll('.other-permission-group');
        var hasAnyOtherMatch = false;

        otherGroups.forEach(function(group) {
            var groupText = group.getAttribute('data-entity') || '';
            var items = group.querySelectorAll('.other-permission-item');
            var groupHasMatch = false;

            items.forEach(function(item) {
                var itemText = item.textContent.toLowerCase();
                var textMatch = groupText.indexOf(query) !== -1 || itemText.indexOf(query) !== -1;
                var cb = item.querySelector('.permissions-checkbox');
                var isChecked = cb ? cb.checked : false;
                var statusMatch = activeMatrixFilter === 'all'
                    || (activeMatrixFilter === 'selected' && isChecked)
                    || (activeMatrixFilter === 'unselected' && !isChecked);
                var itemMatch = textMatch && statusMatch;
                item.classList.toggle('d-none', !itemMatch);
                if (itemMatch) {
                    groupHasMatch = true;
                    hasAnyOtherMatch = true;
                }
            });

            group.classList.toggle('d-none', !groupHasMatch);
        });

        var otherContainer = document.getElementById('other_permissions_container');
        if (otherContainer) {
            otherContainer.classList.toggle('d-none', (query !== '' || activeMatrixFilter !== 'all') && !hasAnyOtherMatch);
        }
    };

    document.querySelectorAll('.matrix-filter-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.matrix-filter-btn').forEach(function(b) { b.classList.remove('active'); });
            this.classList.add('active');
            activeMatrixFilter = this.getAttribute('data-filter') || 'all';
            window.applyMatrixFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', window.applyMatrixFilters);
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            if (searchInput) {
                searchInput.value = '';
                window.applyMatrixFilters();
                searchInput.focus();
            }
        });
    }

    window.applyMatrixFilters();
});
</script>
@endsection
