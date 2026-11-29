@extends('admin.layouts.app')

@section('style')
<style>
    .trip-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        margin-bottom: 1.15rem;
    }
    .trip-page-title {
        font-size: 1.22rem;
        font-weight: 700;
        color: #062E39;
        margin: 0 0 0.2rem;
        letter-spacing: -0.02em;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .trip-page-title i {
        color: #FD5523;
        font-size: 1.35rem;
    }
    .trip-breadcrumb {
        font-size: 0.78rem;
        color: #64748B;
        margin: 0;
        padding: 0;
        background: transparent;
    }
    .trip-breadcrumb a {
        color: #062E39 !important;
        font-weight: 600;
        text-decoration: none;
    }
    .trip-breadcrumb a:hover {
        color: #FD5523 !important;
    }

    /* Header Action Buttons */
    .erp-act-btn {
        height: 36px;
        padding: 0 0.85rem;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        text-decoration: none !important;
        transition: all 0.16s ease;
        cursor: pointer;
        white-space: nowrap;
    }
    .erp-act-excel {
        background: rgba(16, 185, 129, 0.09);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #059669 !important;
    }
    .erp-act-excel:hover {
        background: #10B981;
        border-color: #10B981;
        color: #FFFFFF !important;
    }
    .erp-act-teal {
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: #062E39 !important;
    }
    .erp-act-teal:hover {
        background: #062E39;
        border-color: #062E39;
        color: #FFFFFF !important;
    }

    /* Status Cards */
    .erp-status-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 0.9rem 1.05rem;
        height: 100%;
        box-shadow: 0 2px 8px rgba(6, 46, 57, 0.04);
        transition: all 0.18s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.65rem;
    }
    .erp-status-card:hover {
        transform: translateY(-2px);
        border-color: #CBD5E1;
        box-shadow: 0 8px 20px rgba(6, 46, 57, 0.09);
    }
    .erp-status-card.is-active {
        background:
            radial-gradient(circle at 90% 15%, rgba(253, 85, 35, 0.25) 0%, transparent 50%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        border-color: #062E39;
        box-shadow: 0 8px 22px rgba(4, 30, 37, 0.22);
    }
    .erp-status-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
    }
    .erp-status-left {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .erp-status-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }
    .erp-status-card.is-active .erp-status-icon {
        background: rgba(253, 85, 35, 0.2) !important;
        color: #FF784E !important;
        border: 1px solid rgba(253, 85, 35, 0.35);
    }
    .erp-status-num {
        font-size: 1.4rem;
        font-weight: 800;
        line-height: 1.1;
        color: #0F172A;
    }
    .erp-status-lbl {
        font-size: 0.71rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748B;
        margin-bottom: 2px;
        white-space: nowrap;
    }
    .erp-status-pct {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background: #F1F5F9;
        color: #475569;
        white-space: nowrap;
    }
    .erp-status-card.is-active .erp-status-pct {
        background: rgba(255, 255, 255, 0.12);
        color: #FF8A65;
    }
    .erp-status-bar-track {
        height: 4px;
        border-radius: 4px;
        background: #F1F5F9;
        overflow: hidden;
    }
    .erp-status-card.is-active .erp-status-bar-track {
        background: rgba(255, 255, 255, 0.12);
    }
    .erp-status-bar-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 0.4s ease;
    }
    .erp-status-card.is-active .erp-status-num {
        color: #FFFFFF !important;
    }
    .erp-status-card.is-active .erp-status-lbl {
        color: #CBD5E1 !important;
    }

    /* Main Table Card & Dark-Teal Toolbar */
    .erp-trip-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: visible;
        box-shadow: 0 2px 10px rgba(6, 46, 57, 0.04);
    }
    .erp-trip-toolbar {
        background:
            radial-gradient(circle at 92% 20%, rgba(253, 85, 35, 0.2) 0%, transparent 40%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        padding: 0.9rem 1.1rem;
        border-radius: 11px 11px 0 0;
        border-bottom: 2px solid rgba(253, 85, 35, 0.45);
    }
    .erp-tb-input-wrap {
        display: flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 8px;
        padding: 0 0.75rem;
        height: 36px;
        gap: 0.45rem;
        transition: all 0.15s ease;
    }
    .erp-tb-input-wrap:focus-within {
        background: rgba(255, 255, 255, 0.16);
        border-color: #FD5523;
        box-shadow: 0 0 0 3px rgba(253, 85, 35, 0.18);
    }
    .erp-tb-input-wrap i {
        color: #FF784E;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .erp-tb-input-wrap input {
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent !important;
        color: #FFFFFF !important;
        font-size: 0.8rem;
        width: 100%;
        padding: 0;
    }
    .erp-tb-input-wrap input::placeholder {
        color: #CBD5E1;
    }

    /* Custom Toolbar Dropdowns */
    .erp-tb-dd-btn {
        width: 100%;
        height: 36px;
        padding: 0 0.75rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #FFFFFF !important;
        font-size: 0.79rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.35rem;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .erp-tb-dd-btn:hover,
    .erp-tb-dd-btn[aria-expanded="true"] {
        background: rgba(255, 255, 255, 0.16);
        border-color: #FD5523;
    }
    .erp-tb-dd-menu {
        min-width: 185px !important;
        padding: 0.35rem !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 30px rgba(6, 46, 57, 0.18) !important;
        margin-top: 6px !important;
        background: #FFFFFF !important;
    }
    a.erp-tb-dd-opt,
    a.erp-tb-dd-opt span {
        color: #334155 !important;
    }
    a.erp-tb-dd-opt {
        display: flex !important;
        align-items: center;
        justify-content: space-between;
        padding: 0.42rem 0.65rem !important;
        border-radius: 7px !important;
        font-size: 0.79rem !important;
        font-weight: 500 !important;
        transition: all 0.14s ease !important;
    }
    a.erp-tb-dd-opt:hover,
    a.erp-tb-dd-opt:hover span {
        background: rgba(6, 46, 57, 0.06) !important;
        color: #062E39 !important;
    }
    a.erp-tb-dd-opt.active {
        background: linear-gradient(135deg, #062E39 0%, #0A4150 100%) !important;
        color: #FFFFFF !important;
        font-weight: 600 !important;
    }
    a.erp-tb-dd-opt.active span {
        color: #FFFFFF !important;
    }
    a.erp-tb-dd-opt.active i {
        color: #FD5523 !important;
    }

    .btn-tb-filter {
        height: 36px;
        padding: 0 1rem;
        border-radius: 8px;
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
        border: none;
        color: #FFFFFF !important;
        font-size: 0.79rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.3rem;
        box-shadow: 0 3px 10px rgba(253, 85, 35, 0.28);
        cursor: pointer;
    }
    .btn-tb-clear {
        height: 36px;
        padding: 0 0.8rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #E2E8F0 !important;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
    }
    .btn-tb-clear:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #FFFFFF !important;
    }

    /* Data-Dense ERP Table */
    .erp-trip-table {
        margin: 0 !important;
        font-size: 0.8rem;
    }
    .erp-trip-table thead th {
        background: #F8FAFC !important;
        color: #475569 !important;
        font-size: 0.69rem !important;
        font-weight: 800 !important;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 0.7rem 0.75rem !important;
        border-bottom: 1px solid #E2E8F0 !important;
        white-space: nowrap;
    }
    .erp-trip-table tbody td {
        padding: 0.62rem 0.75rem !important;
        border-bottom: 1px solid #F1F5F9 !important;
        vertical-align: middle;
        color: #334155;
    }
    .erp-trip-table tbody tr:hover {
        background-color: #F8FAFC !important;
    }
    .erp-trip-table .status-select {
        min-height: 30px;
        height: auto !important;
        padding: 0.2rem 1.85rem 0.2rem 0.55rem !important;
        line-height: 1.35 !important;
        font-size: 0.77rem;
        font-weight: 600;
        border-radius: 7px;
        border: 1px solid #CBD5E1;
        color: #062E39;
        background-color: #F8FAFC;
    }
    .erp-trip-table .btn-icon {
        width: 28px;
        height: 28px;
        padding: 0 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px !important;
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
        gap: 0.4rem;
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

    .erp-card-head-dark {
        background:
            radial-gradient(circle at 90% 20%, rgba(253, 85, 35, 0.22) 0%, transparent 45%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .erp-card-head-dark h5 {
        color: #FFFFFF;
        margin: 0;
        font-size: 0.95rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }
    .erp-card-head-dark h5 i {
        color: #FF784E;
    }
    .erp-modal-close {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }
    .erp-modal-close:hover {
        background: #FD5523;
        border-color: #FD5523;
        color: #FFFFFF;
    }
</style>
@endsection

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="trip-page-header">
        <div>
            <h4 class="trip-page-title">
                <i class="bx bx-carousel"></i>
                <span>Trips</span>
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb trip-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Trips</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.transport.trips.export-excel', request()->all()) }}" class="erp-act-btn erp-act-excel">
                <i class="bx bx-file"></i>
                <span>Export Excel</span>
            </a>
            @canany(['create trips', 'create trip details', 'import trip data'])
            <button type="button" class="erp-act-btn erp-act-teal" data-bs-toggle="modal" data-bs-target="#importTripModal">
                <i class="bx bx-import"></i>
                <span>Import</span>
            </button>
            <a href="{{ route('admin.transport.trips.download-template') }}" class="erp-act-btn erp-act-teal">
                <i class="bx bx-download"></i>
                <span>Template</span>
            </a>
            @endcanany
        </div>
    </div>

    <!-- Status Cards -->
    @php
        $activeStatus = request('status');
        $tripDenominator = max(1, (int) ($totalTrips ?? 0));
        $statusCards = [
            'pending' => ['label' => 'Pending', 'icon' => 'bx bx-time', 'color' => '#D97706', 'bg' => 'rgba(245,158,11,0.14)'],
            'complete' => ['label' => 'Complete', 'icon' => 'bx bx-check-circle', 'color' => '#059669', 'bg' => 'rgba(16,185,129,0.12)'],
            'reject' => ['label' => 'Reject', 'icon' => 'bx bx-x-circle', 'color' => '#DC2626', 'bg' => 'rgba(239,68,68,0.12)'],
        ];
    @endphp
    <div class="row g-2 g-md-3 mb-3">
        <div class="col-md-3 col-6">
            <a href="{{ route('admin.transport.trips.index', request()->except('status', 'page')) }}" class="text-decoration-none">
                <div class="erp-status-card {{ !$activeStatus ? 'is-active' : '' }}">
                    <div class="erp-status-top">
                        <div class="erp-status-left">
                            <span class="erp-status-icon" style="background: rgba(6,46,57,0.1); color: #062E39;">
                                <i class="bx bx-list-ul"></i>
                            </span>
                            <div>
                                <div class="erp-status-lbl">All Trips</div>
                                <div class="erp-status-num">{{ number_format($totalTrips ?? 0) }}</div>
                            </div>
                        </div>
                        <span class="erp-status-pct d-none d-sm-inline-block">100%</span>
                    </div>
                    <div class="erp-status-bar-track">
                        <div class="erp-status-bar-fill" style="width: 100%; background: {{ !$activeStatus ? '#FD5523' : '#062E39' }};"></div>
                    </div>
                </div>
            </a>
        </div>
        @foreach($statusCards as $status => $card)
            @php
                $count = $statusCounts[$status] ?? 0;
                $isActive = $activeStatus === $status;
                $pct = round(($count / $tripDenominator) * 100, 1);
            @endphp
            <div class="col-md-3 col-6">
                <a href="{{ route('admin.transport.trips.index', array_merge(request()->except('status', 'page'), ['status' => $status])) }}" class="text-decoration-none">
                    <div class="erp-status-card {{ $isActive ? 'is-active' : '' }}">
                        <div class="erp-status-top">
                            <div class="erp-status-left">
                                <span class="erp-status-icon" style="background: {{ $card['bg'] }}; color: {{ $card['color'] }};">
                                    <i class="{{ $card['icon'] }}"></i>
                                </span>
                                <div>
                                    <div class="erp-status-lbl">{{ $card['label'] }}</div>
                                    <div class="erp-status-num" style="color: {{ $card['color'] }};">{{ number_format($count) }}</div>
                                </div>
                            </div>
                            <span class="erp-status-pct d-none d-sm-inline-block">{{ $pct }}%</span>
                        </div>
                        <div class="erp-status-bar-track">
                            <div class="erp-status-bar-fill" style="width: {{ min(100, $pct) }}%; background: {{ $isActive ? '#FD5523' : $card['color'] }};"></div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Main Table Card with Dark-Teal Filter Toolbar -->
    <div class="erp-trip-card">
        <div class="erp-trip-toolbar">
            <form method="GET" action="{{ route('admin.transport.trips.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-lg-4">
                    <div class="erp-tb-input-wrap">
                        <i class="bx bx-search"></i>
                        <input type="text" name="search" placeholder="Search LR No, Truck No, Consignor or Consignee..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2 dropdown">
                    @php
                        $tripStatusLabels = ['' => 'All Statuses', 'pending' => 'Pending', 'complete' => 'Complete', 'reject' => 'Reject'];
                        $curTripStatus = request('status', '');
                    @endphp
                    <input type="hidden" name="status" id="trip-status-input" value="{{ $curTripStatus }}">
                    <button type="button" class="erp-tb-dd-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="text-truncate">{{ $tripStatusLabels[$curTripStatus] ?? 'All Statuses' }}</span>
                        <i class="bx bx-chevron-down text-light opacity-75"></i>
                    </button>
                    <ul class="dropdown-menu erp-tb-dd-menu">
                        @foreach($tripStatusLabels as $val => $lbl)
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ $curTripStatus === $val ? 'active' : '' }}"
                                onclick="document.getElementById('trip-status-input').value='{{ $val }}'; this.closest('form').submit();">
                                <span>{{ $lbl }}</span>
                                @if($curTripStatus === $val)<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-6 col-md-4 col-lg-3 dropdown">
                    <input type="hidden" name="date_sort" id="trip-date-sort-input" value="{{ request('date_sort', 'latest') }}">
                    <button type="button" class="erp-tb-dd-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="text-truncate">{{ request('date_sort') == 'oldest' ? 'Oldest to Latest' : 'Latest to Oldest' }}</span>
                        <i class="bx bx-chevron-down text-light opacity-75"></i>
                    </button>
                    <ul class="dropdown-menu erp-tb-dd-menu">
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ request('date_sort', 'latest') == 'latest' ? 'active' : '' }}"
                                onclick="document.getElementById('trip-date-sort-input').value='latest'; this.closest('form').submit();">
                                <span>Latest to Oldest</span>
                                @if(request('date_sort', 'latest') == 'latest')<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" class="dropdown-item erp-tb-dd-opt {{ request('date_sort') == 'oldest' ? 'active' : '' }}"
                                onclick="document.getElementById('trip-date-sort-input').value='oldest'; this.closest('form').submit();">
                                <span>Oldest to Latest</span>
                                @if(request('date_sort') == 'oldest')<i class="bx bx-check fs-6"></i>@endif
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-md-4 col-lg-3 d-flex gap-2 justify-content-lg-end">
                    <button type="submit" class="btn-tb-filter flex-grow-1 flex-lg-grow-0">
                        <i class="bx bx-filter-alt"></i>
                        <span>Filter</span>
                    </button>
                    @if(request()->filled('search') || request()->filled('status') || request('date_sort') === 'oldest')
                    <a href="{{ route('admin.transport.trips.index') }}" class="btn-tb-clear">Clear</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table table-hover erp-trip-table">
                <thead>
                    <tr>
                        <th style="width: 70px;">Actions</th>
                        <th>LR No</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['date_sort' => request('date_sort') === 'oldest' ? 'latest' : 'oldest']) }}" class="text-dark d-flex align-items-center gap-1 text-decoration-none">
                                Date <i class="bx {{ request('date_sort') === 'oldest' ? 'bx-sort-up' : 'bx-sort-down' }}" style="color: #FD5523;"></i>
                            </a>
                        </th>
                        <th>Truck No</th>
                        <th>Consignor</th>
                        <th>Consignee</th>
                        <th>From → To</th>
                        <th>Weight</th>
                        <th class="text-end">Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trips as $trip)
                    <tr>
                        <td>
                            <div class="d-inline-flex gap-1 align-items-center">
                                @if($trip->trip)
                                    @canany(['view trips', 'view trip details'])
                                    <a href="{{ route('admin.transport.trips.show', $trip->trip->id) }}" class="btn btn-sm btn-icon btn-outline-info" title="View Trip Details">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    @endcanany
                                    @canany(['edit trips', 'edit trip details'])
                                    <a href="{{ route('admin.transport.trips.edit', $trip->trip->id) }}" class="btn btn-sm btn-icon btn-outline-warning" title="Edit Trip">
                                        <i class="bx bx-edit"></i>
                                    </a>
                                    @endcanany
                                    @canany(['delete trips', 'delete trip details'])
                                    <form action="{{ route('admin.transport.trips.destroy', $trip->trip->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Are you sure you want to delete this trip record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="Delete Trip">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                    @endcanany
                                @else
                                    @canany(['create trips', 'create trip details'])
                                    <a href="{{ route('admin.transport.trips.create', $trip->id) }}" class="btn btn-sm btn-icon btn-outline-success" title="Add Trip">
                                        <i class="bx bx-plus-circle"></i>
                                    </a>
                                    @endcanany
                                @endif
                                @canany(['view bulties', 'view trips', 'view trip details'])
                                <a href="{{ route('admin.transport.bulties.show', $trip->id) }}" class="btn btn-sm btn-icon btn-outline-primary" title="View Bilty">
                                    <i class="bx bx-receipt"></i>
                                </a>
                                @endcanany
                                @php
                                    $firstMatDoc = $trip->material_documents_list[0] ?? null;
                                @endphp
                                @if($firstMatDoc)
                                <a href="{{ $firstMatDoc }}" target="_blank" class="btn btn-sm btn-icon btn-outline-secondary" title="View Document">
                                    <i class="bx bx-file"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                        <td><span class="badge bg-label-primary fw-bold">{{ $trip->lr_no }}</span></td>
                        <td>{{ $trip->lr_date ? date('d M Y', strtotime($trip->lr_date)) : '-' }}</td>
                        <td><strong style="color: #062E39;">{{ $trip->vehicle->vehicle_number ?? '-' }}</strong></td>
                        <td>{{ $trip->consignor->name ?? '-' }}</td>
                        <td>{{ $trip->consignee->name ?? '-' }}</td>
                        <td>{{ $trip->originCity->name ?? '-' }} <i class="bx bx-right-arrow-alt mx-1" style="color: #FD5523;"></i> {{ $trip->destinationCity->name ?? '-' }}</td>
                        <td>{{ number_format($trip->bultyItems->sum('weight'), 2) }} {{ $trip->bultyItems->pluck('unit')->filter()->unique()->values()->first() ?: 'Ton' }}</td>
                        <td class="text-end fw-bold" style="color: #062E39;">₹{{ number_format($trip->total_amount, 2) }}</td>
                        <td>
                            @php
                                $tripStatus = $trip->trip?->status ?? 'pending';
                            @endphp
                            @if($trip->trip)
                                @canany(['edit trips', 'edit trip details'])
                                <select class="form-select form-select-sm status-select" data-id="{{ $trip->trip->id }}" style="min-width:95px" {{ $tripStatus == 'complete' ? 'disabled' : '' }}>
                                    <option value="pending" {{ $tripStatus == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="complete" {{ $tripStatus == 'complete' ? 'selected' : '' }}>Complete</option>
                                    <option value="reject" {{ $tripStatus == 'reject' ? 'selected' : '' }}>Reject</option>
                                </select>
                                @else
                                @php
                                    $statusBadges = [
                                        'pending' => 'bg-label-warning',
                                        'complete' => 'bg-label-success',
                                        'reject' => 'bg-label-danger'
                                    ];
                                @endphp
                                <span class="badge {{ $statusBadges[$tripStatus] ?? 'bg-label-warning' }}">{{ ucfirst($tripStatus) }}</span>
                                @endcanany
                            @else
                            <span class="badge bg-label-warning">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <p class="text-muted mb-0">No Trips with Material Documents Found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($trips->hasPages())
        <div class="erp-pagination-bar">
            <span class="erp-page-info">
                <i class="bx bx-list-ul" style="color: #FD5523;"></i>
                <span>Showing <strong>{{ $trips->firstItem() ?? 0 }}</strong>–<strong>{{ $trips->lastItem() ?? 0 }}</strong> of <strong>{{ $trips->total() }}</strong> trips</span>
            </span>
            <div>
                {{ $trips->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<div class="modal fade" id="importTripModal" tabindex="-1" aria-labelledby="importTripModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <form method="POST" action="{{ route('admin.transport.trips.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="erp-card-head-dark">
                    <h5 id="importTripModalLabel"><i class="bx bx-import"></i> Import Builty &amp; Trips</h5>
                    <button type="button" class="erp-modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="bx bx-x"></i></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">Upload an Excel/CSV file to create or update <strong>Builty (LR)</strong> and <strong>Trip</strong> records together in the same sheet.</p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small" style="color: #334155;">Choose Excel File (.xlsx, .xls, .csv) <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required style="padding-top: 0.45rem;">
                    </div>
                    <div class="p-2.5 px-3 rounded-3 mb-3" style="background: rgba(6, 46, 57, 0.05); border: 1px solid rgba(6, 46, 57, 0.12); padding: 0.6rem 0.85rem;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <span class="small" style="color: #062E39;"><i class="bx bx-info-circle me-1" style="color: #FD5523;"></i> Need sample format?</span>
                            <a href="{{ route('admin.transport.trips.download-template') }}" class="small fw-bold text-decoration-none" style="color: #FD5523 !important;">Download Template</a>
                        </div>
                    </div>
                    <div class="p-2.5 px-3 rounded-3 bg-light border" style="padding: 0.65rem 0.85rem;">
                        <div class="small fw-bold mb-1" style="color: #062E39;"><i class="bx bx-check-double text-success me-1"></i> Supported Details Include:</div>
                        <div class="text-muted" style="font-size: 0.76rem; line-height: 1.45;">
                            LR Details &bull; Consignor/Consignee &bull; Vehicle &amp; Driver &bull; Items/Freight &bull; GRN Details (Posting Date, Mat Doc, Gate Entry No, Supplier, Supplier No, Challan No, Gate Out Date, PO Item, Transporter Code/Name, Material Name, Challan Qty, Final Wgt) &bull; FastTag &bull; Fuel &bull; AdBlue &bull; Advance
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2 px-4">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="height: 38px; border-radius: 8px; font-weight: 600;">Cancel</button>
                    <button type="submit" class="btn btn-sm text-white px-3" style="height: 38px; border-radius: 8px; font-weight: 600; background: linear-gradient(135deg, #062E39 0%, #0A4150 100%); border: none;">
                        <i class="bx bx-upload me-1"></i> Import Trips
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).on('change', '.status-select', function() {
    const id = $(this).data('id');
    const status = $(this).val();
    $.ajax({
        url: '{{ url("admin/transport/trips") }}/' + id + '/toggle-status',
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', status: status },
        success: function(res) {
            location.reload();
        }
    });
});
</script>
@endsection
