@extends('admin.layouts.app')

@section('style')
<style>
    .notif-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        margin-bottom: 1.25rem;
    }
    .notif-page-title {
        font-size: 1.22rem;
        font-weight: 700;
        color: #062E39;
        margin: 0 0 0.2rem;
        letter-spacing: -0.02em;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .notif-page-title i {
        color: #FD5523;
        font-size: 1.35rem;
    }
    .notif-breadcrumb {
        font-size: 0.78rem;
        color: #64748B;
        margin: 0;
        padding: 0;
        background: transparent;
    }
    .notif-breadcrumb a {
        color: #062E39 !important;
        font-weight: 600;
        text-decoration: none;
    }
    .notif-breadcrumb a:hover {
        color: #FD5523 !important;
    }

    .btn-erp-scan {
        height: 37px;
        padding: 0 0.95rem;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #CBD5E1;
        color: #062E39 !important;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        box-shadow: 0 1px 3px rgba(6, 46, 57, 0.05);
        transition: all 0.16s ease;
        cursor: pointer;
    }
    .btn-erp-scan:hover {
        background: #062E39;
        border-color: #062E39;
        color: #FFFFFF !important;
    }
    .btn-erp-markall {
        height: 37px;
        padding: 0 1rem;
        border-radius: 8px;
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
        border: none;
        color: #FFFFFF !important;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        box-shadow: 0 3px 10px rgba(253, 85, 35, 0.28);
        transition: all 0.16s ease;
        cursor: pointer;
    }
    .btn-erp-markall:hover {
        box-shadow: 0 5px 14px rgba(253, 85, 35, 0.4);
        transform: translateY(-1px);
    }

    /* Metric Filter Cards */
    .erp-stat-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-bottom: 3px solid #E2E8F0;
        border-radius: 11px;
        padding: 0.85rem 0.95rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        height: 100%;
        box-shadow: 0 2px 6px rgba(6, 46, 57, 0.04);
        transition: all 0.18s ease;
        position: relative;
        overflow: hidden;
    }
    .erp-stat-card:hover {
        transform: translateY(-2px);
        border-color: #CBD5E1;
        box-shadow: 0 8px 18px rgba(6, 46, 57, 0.08);
    }
    .erp-stat-card.stat-teal { border-bottom-color: #062E39; }
    .erp-stat-card.stat-danger { border-bottom-color: #EF4444; }
    .erp-stat-card.stat-info { border-bottom-color: #0284C7; }
    .erp-stat-card.stat-success { border-bottom-color: #10B981; }
    .erp-stat-card.stat-warning { border-bottom-color: #F59E0B; }
    .erp-stat-card.stat-orange { border-bottom-color: #FD5523; }

    .erp-stat-card.is-active {
        background:
            radial-gradient(circle at 90% 15%, rgba(253, 85, 35, 0.24) 0%, transparent 50%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        border-color: #062E39;
        border-bottom-color: #FD5523;
        box-shadow: 0 8px 20px rgba(4, 30, 37, 0.22);
    }
    .erp-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }
    .erp-stat-card.is-active .erp-stat-icon {
        background: rgba(253, 85, 35, 0.2) !important;
        color: #FF784E !important;
        border: 1px solid rgba(253, 85, 35, 0.35);
    }
    .erp-stat-label {
        font-size: 0.72rem;
        font-weight: 600;
        color: #64748B;
        margin-bottom: 0.15rem;
        white-space: nowrap;
    }
    .erp-stat-card.is-active .erp-stat-label {
        color: #CBD5E1;
    }
    .erp-stat-num {
        font-size: 1.35rem;
        font-weight: 800;
        line-height: 1.1;
    }
    .erp-stat-card.is-active .erp-stat-num {
        color: #FFFFFF !important;
    }

    /* Main List Card */
    .erp-notif-main {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: visible;
        box-shadow: 0 2px 10px rgba(6, 46, 57, 0.04);
    }
    .erp-notif-toolbar {
        background:
            radial-gradient(circle at 92% 20%, rgba(253, 85, 35, 0.2) 0%, transparent 40%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        padding: 0.95rem 1.15rem;
        border-radius: 11px 11px 0 0;
        border-bottom: 2px solid rgba(253, 85, 35, 0.45);
    }
    .erp-search-wrap {
        display: flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 9px;
        padding: 0 0.75rem;
        height: 38px;
        gap: 0.5rem;
        transition: all 0.15s ease;
    }
    .erp-search-wrap:focus-within {
        background: rgba(255, 255, 255, 0.16);
        border-color: #FD5523;
        box-shadow: 0 0 0 3px rgba(253, 85, 35, 0.2);
    }
    .erp-search-wrap i {
        color: #FF784E;
        font-size: 1.05rem;
    }
    .erp-search-wrap input {
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent !important;
        color: #FFFFFF !important;
        font-size: 0.82rem;
        width: 100%;
        padding: 0;
    }
    .erp-search-wrap input::placeholder {
        color: #CBD5E1;
    }
    .erp-sort-btn {
        width: 100%;
        height: 38px;
        padding: 0 0.8rem;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #FFFFFF !important;
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .erp-sort-btn:hover,
    .erp-sort-btn[aria-expanded="true"] {
        background: rgba(255, 255, 255, 0.16);
        border-color: #FD5523;
        color: #FFFFFF !important;
    }
    .erp-sort-menu {
        min-width: 190px !important;
        padding: 0.35rem !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 30px rgba(6, 46, 57, 0.18) !important;
        margin-top: 6px !important;
        background: #FFFFFF !important;
    }
    a.erp-sort-option,
    a.erp-sort-option span {
        color: #334155 !important;
    }
    a.erp-sort-option {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        padding: 0.45rem 0.65rem !important;
        border-radius: 7px !important;
        font-size: 0.8rem !important;
        font-weight: 500 !important;
        transition: all 0.14s ease !important;
    }
    a.erp-sort-option:hover,
    a.erp-sort-option:hover span {
        background: rgba(6, 46, 57, 0.06) !important;
        color: #062E39 !important;
    }
    a.erp-sort-option.active {
        background: linear-gradient(135deg, #062E39 0%, #0A4150 100%) !important;
        color: #FFFFFF !important;
        font-weight: 600 !important;
    }
    a.erp-sort-option.active span {
        color: #FFFFFF !important;
    }
    a.erp-sort-option.active i {
        color: #FD5523 !important;
    }
    .erp-seg-tabs {
        display: inline-flex;
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 9px;
        padding: 3px;
        gap: 3px;
        height: 38px;
        align-items: center;
    }
    .erp-seg-tab {
        padding: 0.32rem 0.75rem;
        border-radius: 6px;
        font-size: 0.77rem;
        font-weight: 600;
        color: #CBD5E1 !important;
        text-decoration: none !important;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .erp-seg-tab:hover {
        color: #FFFFFF !important;
        background: rgba(255, 255, 255, 0.08);
    }
    .erp-seg-tab.is-active {
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
        color: #FFFFFF !important;
        box-shadow: 0 2px 8px rgba(253, 85, 35, 0.35);
    }
    .btn-toolbar-apply {
        height: 38px;
        padding: 0 1rem;
        border-radius: 9px;
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
        border: none;
        color: #FFFFFF !important;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        box-shadow: 0 3px 10px rgba(253, 85, 35, 0.3);
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-toolbar-apply:hover {
        box-shadow: 0 4px 14px rgba(253, 85, 35, 0.42);
        transform: translateY(-1px);
    }
    .btn-toolbar-reset {
        height: 38px;
        padding: 0 0.8rem;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #E2E8F0 !important;
        font-size: 0.79rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        text-decoration: none !important;
    }
    .btn-toolbar-reset:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #FFFFFF !important;
    }

    /* Alert Table */
    .erp-alert-table {
        margin: 0 !important;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .erp-alert-table thead th {
        background: #F8FAFC;
        color: #475569;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        padding: 0.72rem 1rem;
        border-bottom: 1px solid #E2E8F0;
        white-space: nowrap;
    }
    .erp-alert-table tbody tr {
        transition: background-color 0.14s ease;
    }
    .erp-alert-table tbody tr:hover {
        background-color: #F8FAFC;
    }
    .erp-alert-table tbody tr.is-unread {
        background-color: rgba(253, 85, 35, 0.025);
    }
    .erp-alert-table tbody tr.is-unread td:first-child {
        box-shadow: inset 3.5px 0 0 #FD5523;
    }
    .erp-alert-table tbody tr.is-unread:hover {
        background-color: rgba(253, 85, 35, 0.045);
    }
    .erp-alert-table tbody td {
        padding: 0.78rem 1rem;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
        font-size: 0.81rem;
        color: #334155;
    }
    .erp-alert-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .erp-alert-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 0.15rem;
    }
    .erp-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        padding: 0.18rem 0.5rem;
        border-radius: 6px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        font-size: 0.73rem;
        color: #334155;
        font-weight: 500;
        white-space: nowrap;
    }
    .erp-meta-chip strong {
        color: #062E39;
        font-weight: 700;
    }
    .erp-expiry-date {
        font-size: 0.8rem;
        font-weight: 700;
        color: #DC2626;
        display: block;
        margin-bottom: 0.2rem;
        white-space: nowrap;
    }
    .btn-view-rec {
        height: 33px;
        padding: 0 0.75rem;
        border-radius: 7px;
        background: rgba(6, 46, 57, 0.07);
        border: 1px solid rgba(6, 46, 57, 0.16);
        color: #062E39 !important;
        font-size: 0.77rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .btn-view-rec:hover {
        background: #062E39;
        border-color: #062E39;
        color: #FFFFFF !important;
    }
    .btn-mark-one {
        height: 33px;
        padding: 0 0.75rem;
        border-radius: 7px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: #475569 !important;
        font-size: 0.77rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-mark-one:hover {
        border-color: #FD5523;
        color: #FD5523 !important;
        background: rgba(253, 85, 35, 0.05);
    }

    /* Pagination Footer */
    .erp-pagination-bar {
        background: #F8FAFC;
        border-top: 1px solid #E2E8F0;
        border-radius: 0 0 11px 11px;
        padding: 0.75rem 1.15rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .erp-page-info {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.79rem;
        color: #64748B;
        font-weight: 500;
    }
    .erp-page-info strong {
        color: #062E39;
        font-weight: 700;
    }
    .erp-pagination-bar nav p.small.text-muted,
    .erp-pagination-bar nav > div:first-child {
        display: none !important;
    }
    .erp-pagination-bar nav > div:last-child {
        justify-content: flex-end !important;
    }
    .erp-pagination-bar .pagination {
        margin: 0 !important;
        gap: 5px;
    }
    .erp-pagination-bar .page-item .page-link {
        min-width: 34px;
        height: 34px;
        padding: 0 0.65rem;
        border-radius: 8px !important;
        border: 1px solid #E2E8F0 !important;
        background: #FFFFFF !important;
        color: #334155 !important;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 1px 2px rgba(6, 46, 57, 0.04);
        transition: all 0.15s ease;
    }
    .erp-pagination-bar .page-item:not(.active):not(.disabled) .page-link:hover {
        background: #062E39 !important;
        border-color: #062E39 !important;
        color: #FFFFFF !important;
    }
    .erp-pagination-bar .page-item.active .page-link {
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%) !important;
        border-color: #FD5523 !important;
        color: #FFFFFF !important;
        box-shadow: 0 3px 10px rgba(253, 85, 35, 0.3) !important;
    }
    .erp-pagination-bar .page-item.disabled .page-link {
        background: #F1F5F9 !important;
        color: #94A3B8 !important;
        opacity: 0.7;
    }
</style>
@endsection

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
