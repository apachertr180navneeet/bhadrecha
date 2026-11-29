@extends('admin.layouts.app')

@section('style')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endsection

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-devices"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Login Device Limiter &amp; Geo Monitor</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Device Limits</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.two-factor.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-lock-alt me-1"></i> 2FA Security
                </a>
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Users</div>
                    <div class="kpi-value">{{ $totalUsers }}</div>
                    <div class="kpi-sub">Including Super Admin</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-group"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Users With Limit</div>
                    <div class="kpi-value">{{ $limitedUsersCount }}</div>
                    <div class="kpi-sub">Max concurrent devices set</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-shield-quarter"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Active Sessions</div>
                    <div class="kpi-value">{{ $activeDevicesCount }}</div>
                    <div class="kpi-sub">Currently logged-in devices</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-laptop"></i></span>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.device-limits.index') }}" class="row g-2 align-items-end">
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
                <label class="form-label">Limit Status</label>
                <select name="limit_status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="limited" {{ request('limit_status') == 'limited' ? 'selected' : '' }}>Limited</option>
                    <option value="unlimited" {{ request('limit_status') == 'unlimited' ? 'selected' : '' }}>Unlimited</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, email, phone..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-search me-1"></i> Filter</button>
                @if(request()->hasAny(['search', 'company_id', 'role', 'limit_status']))
                    <a href="{{ route('admin.device-limits.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Device Limits Table --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-devices text-primary"></i>
                <h6 class="mb-0 fw-semibold">User Device Restrictions</h6>
                <span class="badge bg-label-primary">{{ $users->total() }}</span>
            </div>
            <span class="text-muted small">
                <i class="bx bx-info-circle me-1"></i>Leave blank or 0 for Unlimited devices. Applies to all users including Super Admin.
            </span>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th class="text-center" width="110">Monitor</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Active / Limit</th>
                        <th>Allowed Devices &amp; Limit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td class="text-muted fw-semibold">{{ $users->firstItem() + $index }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button type="button" class="btn btn-tbl-action btn-tbl-view" onclick="openDevicesModal({{ $user->id }})" title="View Devices, History & Map">
                                        <i class="bx bx-map-pin"></i>
                                    </button>
                                    @if($user->devices_count > 0)
                                        <form id="revoke-all-form-{{ $user->id }}" action="{{ route('admin.device-limits.revoke-all', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="confirmAction('revoke-all-form-{{ $user->id }}', 'Logout All Devices?', 'This will force-logout active sessions for {{ addslashes($user->full_name ?: $user->email) }}.')" title="Logout All Devices">
                                                <i class="bx bx-log-out"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $user->full_name ?: 'N/A' }}
                                    @if($user->id === auth()->id())
                                        <span class="badge bg-label-primary ms-1">You</span>
                                    @endif
                                </div>
                                <div class="text-muted small">{{ $user->email }}</div>
                            </td>
                            <td>
                                @if($user->roles->isNotEmpty())
                                    <span class="badge bg-label-info">{{ $user->roles->pluck('name')->implode(', ') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($user->device_limit)
                                    <span class="badge bg-label-{{ $user->devices_count >= $user->device_limit ? 'danger' : 'success' }}">
                                        {{ $user->devices_count }} / {{ $user->device_limit }} Device{{ $user->device_limit > 1 ? 's' : '' }}
                                    </span>
                                @else
                                    <span class="badge bg-label-secondary">{{ $user->devices_count }} / Unlimited</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.device-limits.update', $user->id) }}" method="POST" class="d-flex flex-wrap align-items-center gap-3">
                                    @csrf
                                    <div class="d-flex align-items-center gap-2 device-perm-checks">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="checkbox" name="allow_desktop_login" value="1" id="desk-{{ $user->id }}" {{ ($user->allow_desktop_login ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="desk-{{ $user->id }}">Desktop</label>
                                        </div>
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="checkbox" name="allow_mobile_login" value="1" id="mob-{{ $user->id }}" {{ ($user->allow_mobile_login ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="mob-{{ $user->id }}">Mobile</label>
                                        </div>
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input" type="checkbox" name="allow_tablet_login" value="1" id="tab-{{ $user->id }}" {{ ($user->allow_tablet_login ?? true) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="tab-{{ $user->id }}">Tablet</label>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 device-limit-group">
                                        <input
                                            type="number"
                                            name="device_limit"
                                            class="form-control form-control-sm"
                                            min="0"
                                            max="100"
                                            value="{{ $user->device_limit }}"
                                            placeholder="Unlimited"
                                        >
                                        <button type="submit" class="btn btn-sm btn-primary" title="Save Settings">
                                            <i class="bx bx-check"></i>
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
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

{{-- Devices, History & Geo Map Modal --}}
<div class="modal fade" id="devicesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">
                    <i class="bx bx-devices me-1 text-primary"></i> Device &amp; Geo-Location Monitor
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="erp-modal-user-bar d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <div class="fw-bold text-dark fs-6" id="dev-user-name"></div>
                        <div class="small text-muted" id="dev-user-email"></div>
                    </div>
                    <span class="badge bg-label-primary px-3 py-2" id="dev-limit-badge"></span>
                </div>

                <ul class="nav nav-pills erp-modal-tabs gap-2 mb-3" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-active-devices" type="button" role="tab">
                            <i class="bx bx-laptop me-1"></i> Active Devices
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-login-history" type="button" role="tab">
                            <i class="bx bx-history me-1"></i> Login History
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="tab-map-btn" data-bs-toggle="tab" data-bs-target="#tab-geo-map" type="button" role="tab">
                            <i class="bx bx-map me-1"></i> Location Map
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-0">
                    <div class="tab-pane fade show active" id="tab-active-devices" role="tabpanel">
                        <div id="dev-list-container" class="erp-modal-table-wrap"></div>
                    </div>
                    <div class="tab-pane fade" id="tab-login-history" role="tabpanel">
                        <div id="dev-history-container" class="erp-modal-table-wrap"></div>
                    </div>
                    <div class="tab-pane fade" id="tab-geo-map" role="tabpanel">
                        <div id="geo-map-status" class="small text-muted mb-2"></div>
                        <div id="device-geo-map" class="device-map-container"></div>
                    </div>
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
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let geoMap = null;
    let currentGeoPoints = [];

    function confirmAction(formId, title, text) {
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

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }

    function openDevicesModal(userId) {
        const modalEl = document.getElementById('devicesModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

        document.getElementById('dev-user-name').textContent = 'Loading...';
        document.getElementById('dev-user-email').textContent = '';
        document.getElementById('dev-limit-badge').textContent = '';
        document.getElementById('dev-list-container').innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';
        document.getElementById('dev-history-container').innerHTML = '';
        currentGeoPoints = [];

        modal.show();

        fetch("{{ url('admin/device-limits') }}/" + userId + "/devices", {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                document.getElementById('dev-list-container').innerHTML = '<div class="text-danger text-center py-3">Unable to load devices.</div>';
                return;
            }

            document.getElementById('dev-user-name').textContent = data.user_name;
            document.getElementById('dev-user-email').textContent = data.user_email;
            document.getElementById('dev-limit-badge').textContent = data.device_limit
                ? 'Limit: ' + data.device_limit + ' Device(s)'
                : 'Limit: Unlimited';

            renderActiveDevices(data.devices || []);
            renderLoginHistory(data.histories || []);

            const points = [];
            (data.devices || []).forEach(d => {
                if (d.latitude !== null && d.longitude !== null) {
                    points.push({ ...d, kind: 'Active Device' });
                }
            });
            (data.histories || []).forEach(h => {
                if (h.latitude !== null && h.longitude !== null) {
                    points.push({ ...h, kind: 'Login (' + h.login_status + ')' });
                }
            });
            currentGeoPoints = points;
            renderGeoMap();
        })
        .catch(() => {
            document.getElementById('dev-list-container').innerHTML = '<div class="text-danger text-center py-3">Failed to load devices.</div>';
        });
    }

    function renderActiveDevices(devices) {
        if (!devices.length) {
            document.getElementById('dev-list-container').innerHTML = '<div class="text-center text-muted py-4">No active logged-in devices found.</div>';
            return;
        }

        let html = '<div class="table-responsive"><table class="table table-hover table-sm align-middle mb-0"><thead class="table-light"><tr><th>Device</th><th>Type</th><th>Device ID</th><th>IP &amp; Location</th><th>Last Active</th><th class="text-end">Action</th></tr></thead><tbody>';
        devices.forEach(dev => {
            const currentBadge = dev.is_current ? ' <span class="badge bg-label-success ms-1">Current</span>' : '';
            const subLine = (dev.os && dev.os !== '-') || (dev.browser && dev.browser !== '-')
                ? `<div class="text-muted small">${escapeHtml(dev.os)} &middot; ${escapeHtml(dev.browser)}</div>`
                : '';
            const actionBtn = dev.is_current
                ? '<span class="text-muted small">Active</span>'
                : `<form action="{{ url('admin/device-limits/device') }}/${dev.id}/revoke" method="POST" class="d-inline">@csrf<button type="submit" class="btn btn-xs btn-danger">Logout</button></form>`;

            html += `<tr>
                <td>
                    <div class="fw-semibold text-dark">${escapeHtml(dev.device_name)}${currentBadge}</div>
                    ${subLine}
                </td>
                <td><span class="badge bg-label-info text-uppercase">${escapeHtml(dev.device_type)}</span></td>
                <td><code class="small">${escapeHtml(dev.device_id).slice(0, 16)}</code></td>
                <td>
                    <div>${escapeHtml(dev.ip_address)}</div>
                    <div class="text-muted small">${escapeHtml(dev.location_label)} <span class="badge bg-label-secondary text-uppercase">${escapeHtml(dev.location_source)}</span></div>
                </td>
                <td>
                    <div class="small">${escapeHtml(dev.last_active_at)}</div>
                    <div class="text-muted small">${escapeHtml(dev.logged_in_at)}</div>
                </td>
                <td class="text-end">${actionBtn}</td>
            </tr>`;
        });
        html += '</tbody></table></div>';
        document.getElementById('dev-list-container').innerHTML = html;
    }

    function renderLoginHistory(histories) {
        if (!histories.length) {
            document.getElementById('dev-history-container').innerHTML = '<div class="text-center text-muted py-4">No login history recorded yet.</div>';
            return;
        }

        let html = '<div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Status</th><th>Device</th><th>Type</th><th>IP &amp; Location</th><th>Logged In / Out</th></tr></thead><tbody>';
        histories.forEach(h => {
            const badgeClass = h.login_status === 'success' ? 'success' : 'danger';
            html += `<tr>
                <td>
                    <span class="badge bg-label-${badgeClass} text-uppercase">${escapeHtml(h.login_status)}</span>
                    ${h.blocked_reason ? `<div class="text-danger small mt-1">${escapeHtml(h.blocked_reason)}</div>` : ''}
                </td>
                <td>
                    <div class="fw-semibold text-dark">${escapeHtml(h.device_name)}</div>
                    <div class="text-muted small">ID: <code>${escapeHtml(h.device_id).slice(0, 14)}</code></div>
                </td>
                <td><span class="badge bg-label-info text-uppercase">${escapeHtml(h.device_type)}</span></td>
                <td>
                    <div>${escapeHtml(h.ip_address)}</div>
                    <div class="text-muted small">${escapeHtml(h.location_label)} <span class="badge bg-label-secondary text-uppercase">${escapeHtml(h.location_source)}</span></div>
                </td>
                <td class="small">
                    <div>In: ${escapeHtml(h.logged_in_at)}</div>
                    ${h.logged_out_at ? `<div class="text-muted">Out: ${escapeHtml(h.logged_out_at)}</div>` : ''}
                </td>
            </tr>`;
        });
        html += '</tbody></table></div>';
        document.getElementById('dev-history-container').innerHTML = html;
    }

    function renderGeoMap() {
        const statusEl = document.getElementById('geo-map-status');
        const mapEl = document.getElementById('device-geo-map');
        if (!mapEl || typeof L === 'undefined') return;

        if (geoMap) {
            geoMap.remove();
            geoMap = null;
        }

        if (!currentGeoPoints.length) {
            statusEl.textContent = 'No GPS or public IP coordinates recorded for this user yet.';
            geoMap = L.map('device-geo-map').setView([20.5937, 78.9629], 4);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(geoMap);
            return;
        }

        statusEl.textContent = `Showing ${currentGeoPoints.length} recorded location point(s).`;
        const first = currentGeoPoints[0];
        geoMap = L.map('device-geo-map').setView([first.latitude, first.longitude], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(geoMap);

        const bounds = [];
        currentGeoPoints.forEach(p => {
            const marker = L.marker([p.latitude, p.longitude]).addTo(geoMap);
            marker.bindPopup(`<strong>${escapeHtml(p.kind)}</strong><br>${escapeHtml(p.device_name)}<br>${escapeHtml(p.location_label)} (${escapeHtml(p.location_source)})<br>IP: ${escapeHtml(p.ip_address)}<br>${escapeHtml(p.logged_in_at)}`);
            bounds.push([p.latitude, p.longitude]);
        });
        if (bounds.length > 1) {
            geoMap.fitBounds(bounds, { padding: [30, 30] });
        }
    }

    document.getElementById('tab-map-btn')?.addEventListener('shown.bs.tab', function () {
        if (geoMap) {
            setTimeout(() => geoMap.invalidateSize(), 150);
        }
    });
</script>
@endsection
