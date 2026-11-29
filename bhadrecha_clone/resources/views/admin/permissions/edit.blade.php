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
                            <li class="breadcrumb-item active" aria-current="page">Edit Permission</li>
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

        <div class="card billing-panel-card border-0 mb-3">
            <div class="card-body p-3 p-md-4">
                <div class="billing-panel-box-white">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bx bx-lock-open-alt text-primary"></i>
                        <h6 class="mb-0 fw-semibold">Permission Details</h6>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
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
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1" for="permission_group">
                                Group
                            </label>
                            <input type="text"
                                   id="permission_group"
                                   name="group"
                                   class="form-control form-control-sm @error('group') is-invalid @enderror"
                                   value="{{ old('group', $permission->group) }}"
                                   placeholder="e.g. users, roles, trips">
                            <div class="form-text small">Use a group name to organize related permissions.</div>
                            @error('group')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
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
    </form>

</div>
@endsection
