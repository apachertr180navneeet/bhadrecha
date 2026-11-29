@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-lock-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Google Authenticator 2FA</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
                            <li class="breadcrumb-item active" aria-current="page">2FA Security</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form id="enable-all-form" action="{{ route('admin.two-factor.enable-all') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="button" class="btn btn-erp-orange btn-sm" onclick="confirmBulkAction('enable-all-form', 'Enable 2FA for All Users?', 'This will generate Google Authenticator keys and require 2FA for all users who do not have it enabled yet.')">
                        <i class="bx bx-check-shield me-1"></i> Enable All Users
                    </button>
                </form>
                <form id="disable-all-form" action="{{ route('admin.two-factor.disable-all') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="button" class="btn btn-erp-glass-back btn-sm" onclick="confirmBulkAction('disable-all-form', 'Disable 2FA for All Users?', 'This will remove Google Authenticator 2FA from all user accounts.')">
                        <i class="bx bx-shield-x me-1"></i> Disable All
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Users</div>
                    <div class="kpi-value">{{ $totalUsers }}</div>
                    <div class="kpi-sub">Super Admin controlled 2FA</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-group"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">2FA Enabled</div>
                    <div class="kpi-value">{{ $enabledCount }}</div>
                    <div class="kpi-sub">Protected with Google Authenticator</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-check-shield"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">2FA Disabled</div>
                    <div class="kpi-value">{{ $disabledCount }}</div>
                    <div class="kpi-sub">Password-only login</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-shield-minus"></i></span>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.two-factor.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">2FA Status</label>
                <select name="two_factor_status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="enabled" {{ request('two_factor_status') == 'enabled' ? 'selected' : '' }}>Enabled</option>
                    <option value="disabled" {{ request('two_factor_status') == 'disabled' ? 'selected' : '' }}>Disabled</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, email, phone..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-search me-1"></i> Filter</button>
                @if(request()->hasAny(['search', 'company_id', 'role', 'two_factor_status']))
                    <a href="{{ route('admin.two-factor.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Users 2FA Table --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-shield-quarter text-primary"></i>
                <h6 class="mb-0 fw-semibold">User 2FA Configuration</h6>
                <span class="badge bg-label-primary">{{ $users->total() }}</span>
            </div>
            <span class="text-muted small">
                <i class="bx bx-lock-alt me-1"></i>Only Super Admin can configure 2FA
            </span>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th class="text-center" width="130">Actions</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Company</th>
                        <th>2FA Status</th>
                        <th>Configured By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        @php
                            $is2faEnabled = $user->hasTwoFactorEnabled();
                        @endphp
                        <tr>
                            <td class="text-muted fw-semibold">{{ $users->firstItem() + $index }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    @if(!$is2faEnabled)
                                        <form action="{{ route('admin.two-factor.enable', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-tbl-action btn-tbl-pay" title="Enable 2FA & Generate QR">
                                                <i class="bx bx-check-shield"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-tbl-action btn-tbl-view" onclick="openQrModal({{ $user->id }})" title="View QR Code & Secret">
                                            <i class="bx bx-qr"></i>
                                        </button>
                                        <form id="reset-form-{{ $user->id }}" action="{{ route('admin.two-factor.reset', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="button" class="btn btn-tbl-action btn-tbl-edit" onclick="confirmBulkAction('reset-form-{{ $user->id }}', 'Regenerate 2FA Key?', 'The user will need to scan the new QR code in Google Authenticator.')" title="Regenerate 2FA Key">
                                                <i class="bx bx-refresh"></i>
                                            </button>
                                        </form>
                                        <form id="disable-form-{{ $user->id }}" action="{{ route('admin.two-factor.disable', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="confirmBulkAction('disable-form-{{ $user->id }}', 'Disable 2FA?', 'This user will no longer be asked for a Google Authenticator code on login.')" title="Disable 2FA">
                                                <i class="bx bx-shield-x"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <td class="fw-bold text-dark">{{ $user->full_name ?: 'N/A' }}</td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                @if($user->roles->isNotEmpty())
                                    <span class="badge bg-label-info">{{ $user->roles->pluck('name')->implode(', ') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $user->company->name ?? 'N/A' }}</td>
                            <td>
                                @if($is2faEnabled)
                                    <span class="badge bg-label-success"><i class="bx bx-check-shield me-1"></i>Enabled</span>
                                @else
                                    <span class="badge bg-label-secondary"><i class="bx bx-shield-minus me-1"></i>Disabled</span>
                                @endif
                            </td>
                            <td class="text-muted small">
                                @if($is2faEnabled)
                                    <div class="fw-medium text-dark">
                                        {{ $user->twoFactorEnabledByUser ? $user->twoFactorEnabledByUser->full_name : 'Super Admin' }}
                                    </div>
                                    @if($user->two_factor_enabled_at)
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $user->two_factor_enabled_at->format('d M Y, h:i A') }}</div>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bx bx-user-x inv-empty-icon d-block mb-2"></i>
                                <div class="fw-semibold">No users found</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-3 py-2 border-top bg-light">
                {{ $users->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

{{-- QR Code Modal --}}
<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">
                    <i class="bx bx-qr-scan me-1 text-primary"></i> Google Authenticator Setup
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="mb-1 fw-bold text-dark fs-6" id="qr-user-name"></p>
                <p class="small text-muted mb-3" id="qr-user-email"></p>

                <div id="qr-svg-container" class="d-inline-block p-3 bg-white border rounded-3 shadow-sm mb-3">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>

                <div class="bg-light rounded-3 p-3 text-start border">
                    <div class="small text-muted mb-1 fw-medium">Manual Setup Key (Secret):</div>
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <code class="fs-6 fw-bold text-dark" id="qr-secret-key"></code>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="copySecretKey()">
                            <i class="bx bx-copy me-1"></i> Copy
                        </button>
                    </div>
                </div>

                <div class="small text-muted mt-3">
                    Scan this QR code in the <strong>Google Authenticator</strong> app or enter the setup key manually.
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function confirmBulkAction(formId, title, text) {
        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#FD5523',
            cancelButtonColor: '#64748B',
            confirmButtonText: 'Yes, proceed'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }

    function openQrModal(userId) {
        const modalEl = document.getElementById('qrCodeModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

        document.getElementById('qr-user-name').textContent = 'Loading...';
        document.getElementById('qr-user-email').textContent = '';
        document.getElementById('qr-secret-key').textContent = '';
        document.getElementById('qr-svg-container').innerHTML = '<div class="spinner-border text-primary" role="status"></div>';

        modal.show();

        fetch("{{ url('admin/two-factor') }}/" + userId + "/qr", {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('qr-user-name').textContent = data.user_name;
                document.getElementById('qr-user-email').textContent = data.user_email;
                document.getElementById('qr-secret-key').textContent = data.secret;
                document.getElementById('qr-svg-container').innerHTML = data.qr_svg;
            } else {
                document.getElementById('qr-svg-container').innerHTML = '<span class="text-danger">' + (data.message || 'Unable to load QR code') + '</span>';
            }
        })
        .catch(() => {
            document.getElementById('qr-svg-container').innerHTML = '<span class="text-danger">Failed to load QR code.</span>';
        });
    }

    function copySecretKey() {
        const secret = document.getElementById('qr-secret-key').textContent;
        if (!secret) return;
        navigator.clipboard.writeText(secret).then(() => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Secret key copied!',
                showConfirmButton: false,
                timer: 1800
            });
        });
    }

    @if(session('show_qr_user_id'))
        document.addEventListener('DOMContentLoaded', function () {
            openQrModal({{ (int) session('show_qr_user_id') }});
        });
    @endif
</script>
@endsection
