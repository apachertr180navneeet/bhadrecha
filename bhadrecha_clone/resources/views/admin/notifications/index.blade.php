@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="notif-page-header">
        <div>
            <h4 class="notif-page-title">
                <i class="bx bx-bell"></i>
                <span>Expiring Documents &amp; E-Way Bill Alerts</span>
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb notif-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Expiry Alerts &amp; Notifications</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <form method="POST" action="{{ route('admin.notifications.sync-check') }}" class="mb-0">
                @csrf
                <button type="submit" class="btn-erp-scan">
                    <i class="bx bx-sync fs-6"></i>
                    <span>Scan For Expiring Records</span>
                </button>
            </form>
            @if(($counts['unread'] ?? 0) > 0)
            <form method="POST" action="{{ route('admin.notifications.mark-all-read') }}" class="mb-0">
                @csrf
                <button type="submit" class="btn-erp-markall">
                    <i class="bx bx-check-double fs-6"></i>
                    <span>Mark All as Read</span>
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Alert / Feedback -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Metric Summary Cards -->
    <div class="row g-2 g-md-3 mb-3">
        <div class="col-6 col-sm-4 col-xl-2">
            <a href="{{ route('admin.notifications.index', ['type' => 'all', 'status' => $status]) }}" class="text-decoration-none">
                <div class="erp-stat-card stat-teal {{ $type === 'all' && $status !== 'unread' ? 'is-active' : '' }}">
                    <div>
                        <div class="erp-stat-label">Total Alerts</div>
                        <div class="erp-stat-num" style="color: #062E39;">{{ number_format($counts['all'] ?? 0) }}</div>
                    </div>
                    <span class="erp-stat-icon" style="background: rgba(6, 46, 57, 0.09); color: #062E39;">
                        <i class="bx bx-bell"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-xl-2">
            <a href="{{ route('admin.notifications.index', ['type' => 'eway', 'status' => $status]) }}" class="text-decoration-none">
                <div class="erp-stat-card stat-danger {{ $type === 'eway' ? 'is-active' : '' }}">
                    <div>
                        <div class="erp-stat-label">E-Way Bills</div>
                        <div class="erp-stat-num text-danger">{{ number_format($counts['eway'] ?? 0) }}</div>
                    </div>
                    <span class="erp-stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #EF4444;">
                        <i class="bx bx-receipt"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-xl-2">
            <a href="{{ route('admin.notifications.index', ['type' => 'vehicle', 'status' => $status]) }}" class="text-decoration-none">
                <div class="erp-stat-card stat-info {{ $type === 'vehicle' ? 'is-active' : '' }}">
                    <div>
                        <div class="erp-stat-label">Vehicle Docs</div>
                        <div class="erp-stat-num" style="color: #0284C7;">{{ number_format($counts['vehicle'] ?? 0) }}</div>
                    </div>
                    <span class="erp-stat-icon" style="background: rgba(14, 165, 233, 0.1); color: #0284C7;">
                        <i class="bx bx-car"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-xl-2">
            <a href="{{ route('admin.notifications.index', ['type' => 'driver', 'status' => $status]) }}" class="text-decoration-none">
                <div class="erp-stat-card stat-success {{ $type === 'driver' ? 'is-active' : '' }}">
                    <div>
                        <div class="erp-stat-label">Driver Licenses</div>
                        <div class="erp-stat-num text-success">{{ number_format($counts['driver'] ?? 0) }}</div>
                    </div>
                    <span class="erp-stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #059669;">
                        <i class="bx bx-id-card"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-xl-2">
            <a href="{{ route('admin.notifications.index', ['type' => 'dms', 'status' => $status]) }}" class="text-decoration-none">
                <div class="erp-stat-card stat-warning {{ $type === 'dms' ? 'is-active' : '' }}">
                    <div>
                        <div class="erp-stat-label">DMS Docs</div>
                        <div class="erp-stat-num text-warning">{{ number_format($counts['dms'] ?? 0) }}</div>
                    </div>
                    <span class="erp-stat-icon" style="background: rgba(245, 158, 11, 0.12); color: #D97706;">
                        <i class="bx bx-file"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-6 col-sm-4 col-xl-2">
            <a href="{{ route('admin.notifications.index', ['type' => $type, 'status' => 'unread']) }}" class="text-decoration-none">
                <div class="erp-stat-card stat-orange {{ $status === 'unread' ? 'is-active' : '' }}">
                    <div>
                        <div class="erp-stat-label">Unread Alerts</div>
                        <div class="erp-stat-num" style="color: #FD5523;">{{ number_format($counts['unread'] ?? 0) }}</div>
                    </div>
                    <span class="erp-stat-icon" style="background: rgba(253, 85, 35, 0.12); color: #FD5523;">
                        <i class="bx bx-envelope"></i>
                    </span>
                </div>
            </a>
        </div>
    </div>

    <!-- Main Card with Filters and List -->
    <div class="erp-notif-main">
        <!-- Filter Header -->
        <div class="erp-notif-toolbar">
            <form method="GET" action="{{ route('admin.notifications.index') }}" class="row g-2 align-items-center">
                <input type="hidden" name="type" value="{{ $type }}">

                <div class="col-12 col-lg-4">
                    <div class="erp-search-wrap">
                        <i class="bx bx-search"></i>
                        <input type="text" name="search" placeholder="Search by LR No, Vehicle, Driver, or Document..." value="{{ $search }}">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2 dropdown">
                    <input type="hidden" name="date_sort" id="notif-date-sort-input" value="{{ request('date_sort', 'latest') }}">
                    <button type="button" class="erp-sort-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="text-truncate">{{ request('date_sort') == 'oldest' ? 'Oldest to Latest' : 'Latest to Oldest' }}</span>
                        <i class="bx bx-chevron-down text-light opacity-75"></i>
                    </button>
                    <ul class="dropdown-menu erp-sort-menu">
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-sort-option {{ request('date_sort', 'latest') == 'latest' ? 'active' : '' }}"
                                onclick="document.getElementById('notif-date-sort-input').value='latest'; this.closest('form').submit();">
                                <span>Latest to Oldest</span>
                                @if(request('date_sort', 'latest') == 'latest')<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-sort-option {{ request('date_sort') == 'oldest' ? 'active' : '' }}"
                                onclick="document.getElementById('notif-date-sort-input').value='oldest'; this.closest('form').submit();">
                                <span>Oldest to Latest</span>
                                @if(request('date_sort') == 'oldest')<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-md-5 col-lg-3">
                    <div class="erp-seg-tabs">
                        <a href="{{ route('admin.notifications.index', ['type' => $type, 'status' => 'all', 'search' => $search, 'date_sort' => request('date_sort')]) }}" class="erp-seg-tab {{ $status === 'all' ? 'is-active' : '' }}">
                            All
                        </a>
                        <a href="{{ route('admin.notifications.index', ['type' => $type, 'status' => 'unread', 'search' => $search, 'date_sort' => request('date_sort')]) }}" class="erp-seg-tab {{ $status === 'unread' ? 'is-active' : '' }}">
                            Unread ({{ $counts['unread'] ?? 0 }})
                        </a>
                        <a href="{{ route('admin.notifications.index', ['type' => $type, 'status' => 'read', 'search' => $search, 'date_sort' => request('date_sort')]) }}" class="erp-seg-tab {{ $status === 'read' ? 'is-active' : '' }}">
                            Read
                        </a>
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-3 d-flex justify-content-lg-end gap-2">
                    <button type="submit" class="btn-toolbar-apply">
                        <i class="bx bx-filter-alt"></i>
                        <span>Apply</span>
                    </button>
                    @if($search || $type !== 'all' || $status !== 'all' || request('date_sort') === 'oldest')
                    <a href="{{ route('admin.notifications.index') }}" class="btn-toolbar-reset">
                        Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Alert Items List -->
        <div class="card-body p-0">
            @if($notifications->isEmpty())
            <div class="text-center py-5 px-3">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 56px; height: 56px; background: rgba(16, 185, 129, 0.12); color: #059669;">
                    <i class="bx bx-check-double fs-2"></i>
                </div>
                <h5 class="fw-bold mb-1" style="color: #062E39;">No Notifications Found</h5>
                <p class="text-muted small mb-0">All document expiry dates and E-Way bills are currently compliant.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table erp-alert-table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Alert</th>
                            <th>Record Details</th>
                            <th>Expiry &amp; Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notifications as $notif)
                        @php
                            $isUnread = is_null($notif->read_at);
                            $data = json_decode($notif->data, true) ?: [];

                            $iconClass = 'bx bx-file';
                            $badgeClass = 'bg-label-warning text-warning';
                            $typeLabel = 'Document';

                            if ($notif->notification_type === 'eway_bill_expiry') {
                                $iconClass = 'bx bx-receipt';
                                $badgeClass = 'bg-label-danger text-danger';
                                $typeLabel = 'E-Way Bill';
                            } elseif ($notif->notification_type === 'vehicle_document_expiry') {
                                $iconClass = 'bx bx-car';
                                $badgeClass = 'bg-label-info text-info';
                                $typeLabel = 'Vehicle Doc';
                            } elseif ($notif->notification_type === 'driver_document_expiry') {
                                $iconClass = 'bx bx-id-card';
                                $badgeClass = 'bg-label-success text-success';
                                $typeLabel = 'Driver License';
                            }

                            $daysLeft = isset($data['days_left']) ? (int)$data['days_left'] : null;
                            $urgencyBadge = 'bg-warning text-dark';
                            $urgencyText = 'Expiring Soon';

                            if ($daysLeft !== null) {
                                if ($daysLeft < 0) {
                                    $urgencyBadge = 'bg-danger text-white';
                                    $urgencyText = 'Expired (' . abs($daysLeft) . 'd ago)';
                                } elseif ($daysLeft === 0) {
                                    $urgencyBadge = 'bg-danger text-white';
                                    $urgencyText = 'Expiring Today';
                                } elseif ($daysLeft === 1) {
                                    $urgencyBadge = 'bg-warning text-dark';
                                    $urgencyText = 'Expiring Tomorrow';
                                } else {
                                    $urgencyBadge = 'bg-info text-white';
                                    $urgencyText = "In {$daysLeft} days";
                                }
                            }
                        @endphp
                        <tr class="{{ $isUnread ? 'is-unread' : '' }}">
                            <td style="white-space: nowrap;">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="erp-alert-icon {{ $badgeClass }}">
                                        <i class="{{ $iconClass }}"></i>
                                    </span>
                                    <div>
                                        <span class="badge {{ $badgeClass }} fw-bold d-block" style="font-size: 0.7rem;">{{ $typeLabel }}</span>
                                        @if($isUnread)
                                            <span class="badge rounded-pill mt-1" style="background: #FD5523; color: #fff; font-size: 0.64rem;">Unread</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td style="min-width: 220px;">
                                <div class="erp-alert-title">{{ $notif->title }}</div>
                                <small class="text-muted" style="font-size: 0.73rem;">
                                    <i class="bx bx-time-five me-1"></i>{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}
                                </small>
                            </td>
                            <td style="min-width: 250px;">
                                <div class="d-flex flex-wrap gap-1">
                                    @if($notif->notification_type === 'eway_bill_expiry')
                                        <span class="erp-meta-chip">Bilty: <strong>{{ $data['lr_no'] ?? '-' }}</strong></span>
                                        <span class="erp-meta-chip">E-Way: <strong>{{ $data['eway_bill_no'] ?? '-' }}</strong></span>
                                        @if(!empty($data['vehicle_number']))
                                            <span class="erp-meta-chip">Vehicle: <strong>{{ $data['vehicle_number'] }}</strong></span>
                                        @endif
                                    @elseif($notif->notification_type === 'vehicle_document_expiry')
                                        <span class="erp-meta-chip">Vehicle: <strong>{{ $data['vehicle_number'] ?? '-' }}</strong></span>
                                        <span class="erp-meta-chip">Doc: <strong>{{ $data['document_type'] ?? '-' }}</strong></span>
                                    @elseif($notif->notification_type === 'driver_document_expiry')
                                        <span class="erp-meta-chip">Driver: <strong>{{ $data['driver_name'] ?? '-' }}</strong></span>
                                        <span class="erp-meta-chip">License: <strong>{{ $data['license_number'] ?? '-' }}</strong></span>
                                    @else
                                        <span class="erp-meta-chip">Doc No: <strong>{{ $data['document_number'] ?? '-' }}</strong></span>
                                        <span class="erp-meta-chip">Name: <strong>{{ $data['document_name'] ?? '-' }}</strong></span>
                                    @endif
                                </div>
                            </td>
                            <td style="white-space: nowrap;">
                                <span class="erp-expiry-date">{{ $data['expiry_date'] ?? '-' }}</span>
                                <span class="badge {{ $urgencyBadge }} fw-bold" style="font-size: 0.68rem;">{{ $urgencyText }}</span>
                            </td>
                            <td class="text-end" style="white-space: nowrap;">
                                <div class="d-inline-flex gap-1">
                                    @if(!empty($notif->url))
                                    <a href="{{ $notif->url }}" class="btn-view-rec" target="_blank">
                                        <i class="bx bx-link-external"></i>
                                        <span>View</span>
                                    </a>
                                    @endif

                                    @if($isUnread)
                                    <form method="POST" action="{{ route('admin.notifications.read', $notif->id) }}" class="mb-0">
                                        @csrf
                                        <button type="submit" class="btn-mark-one" title="Mark as read">
                                            <i class="bx bx-check"></i>
                                            <span>Read</span>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="erp-pagination-bar">
                <span class="erp-page-info">
                    <i class="bx bx-list-ul" style="color: #FD5523;"></i>
                    <span>Showing <strong>{{ $notifications->firstItem() ?? 0 }}</strong>–<strong>{{ $notifications->lastItem() ?? 0 }}</strong> of <strong>{{ $notifications->total() }}</strong> alerts</span>
                </span>
                <div>
                    {{ $notifications->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
