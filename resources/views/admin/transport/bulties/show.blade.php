@extends('admin.layouts.app')

@section('style')
<style>
    :root {
        --premium-bg: #f8fafc;
        --card-shadow: 0 2px 10px rgba(6, 46, 57, 0.05);
        --accent-primary: #062E39;
        --accent-secondary: #FD5523;
        --text-main: #0F172A;
        --text-muted: #64748B;
        --glass-bg: #ffffff;
    }

    /* Hero Header Card */
    .bilty-show-hero {
        background:
            radial-gradient(circle at 90% 18%, rgba(253, 85, 35, 0.24) 0%, transparent 42%),
            linear-gradient(135deg, #041E25 0%, #062E39 58%, #0A4150 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 13px;
        padding: 1.25rem 1.4rem;
        color: #ffffff;
        box-shadow: 0 6px 22px rgba(4, 30, 37, 0.14);
        margin-bottom: 1.25rem;
    }
    .bilty-show-hero .breadcrumb-item,
    .bilty-show-hero .breadcrumb-item a {
        color: #CBD5E1 !important;
        text-decoration: none;
    }
    .bilty-show-hero .breadcrumb-item a:hover {
        color: #FF8A65 !important;
    }
    .bilty-show-hero .breadcrumb-item.active {
        color: #FF8A65 !important;
        font-weight: 600;
    }

    /* Clean ERP Card Style */
    .glass-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-top: 3px solid #062E39;
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        transition: box-shadow 0.2s ease;
        overflow: hidden;
    }

    .glass-card:hover {
        box-shadow: 0 8px 24px rgba(6, 46, 57, 0.08);
    }

    .lr-badge {
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
        color: white;
        padding: 0.42rem 1rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.88rem;
        letter-spacing: 0.4px;
        box-shadow: 0 4px 12px rgba(253, 85, 35, 0.32);
    }

    /* Route Visualizer */
    .route-visualizer {
        position: relative;
        padding: 1.25rem 0;
    }

    .route-line {
        position: absolute;
        top: 17px;
        left: 9%;
        right: 9%;
        height: 3px;
        background: #e2e8f0;
        z-index: 1;
    }

    .route-progress {
        position: absolute;
        top: 17px;
        left: 9%;
        width: 0%;
        height: 3px;
        background: linear-gradient(90deg, #062E39 0%, #FD5523 100%);
        z-index: 2;
        transition: width 0.8s ease-in-out;
        border-radius: 2px;
    }

    .route-point {
        position: relative;
        z-index: 3;
        background: white;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2.5px solid #e2e8f0;
        transition: all 0.25s ease;
        cursor: default;
    }

    .route-point.active {
        border-color: #FD5523 !important;
        background: #FFF5F2;
        box-shadow: 0 0 12px rgba(253, 85, 35, 0.28);
    }

    .route-point.active i {
        color: #FD5523 !important;
    }

    .route-point i {
        font-size: 1.05rem;
    }

    /* Info Grouping */
    .info-label {
        font-size: 0.69rem;
        text-transform: uppercase;
        font-weight: 700;
        color: var(--text-muted);
        letter-spacing: 0.8px;
        margin-bottom: 0.2rem;
    }

    .info-value {
        font-size: 0.94rem;
        font-weight: 600;
        color: var(--text-main);
    }

    /* Sidebar Components */
    .status-card {
        text-align: center;
        padding: 1.5rem;
        background: white;
    }

    .status-pulse {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(253, 85, 35, 0.65); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(253, 85, 35, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(253, 85, 35, 0); }
    }

    .billing-receipt {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 1.25rem;
        position: relative;
    }

    .billing-receipt::after {
        display: none;
    }

    .action-btn {
        padding: 0.48rem 0.95rem !important;
        border-radius: 8px !important;
        font-size: 0.79rem !important;
        font-weight: 600 !important;
        transition: all 0.16s ease !important;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .action-btn:hover {
        transform: translateY(-1px);
    }

    .hero-glass-btn {
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        color: #FFFFFF !important;
    }
    .hero-glass-btn:hover {
        background: rgba(255, 255, 255, 0.18) !important;
        color: #FFFFFF !important;
    }

    .party-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        margin-bottom: 0.85rem;
    }

    .consignor-theme { background: rgba(6, 46, 57, 0.09); color: #062E39; }
    .consignee-theme { background: rgba(253, 85, 35, 0.11); color: #FD5523; }

    /* Enhanced Card Headers, Party Borders & Info Tiles */
    .glass-card > .p-4.border-bottom {
        padding: 0.85rem 1.25rem !important;
        background: linear-gradient(90deg, #F8FAFC 0%, #FFFFFF 100%);
        border-bottom: 1px solid #E2E8F0 !important;
    }
    .glass-card > .p-4.border-bottom h5,
    .glass-card > .p-4.border-bottom h6 {
        font-size: 0.96rem;
        color: #062E39;
    }
    .glass-card h5 i.text-primary,
    .glass-card h6 i.text-primary {
        color: #FD5523 !important;
    }
    .glass-card:has(.consignor-theme) {
        border-top: 1px solid #E2E8F0 !important;
        border-left: 4px solid #062E39 !important;
        background: linear-gradient(135deg, #FFFFFF 0%, rgba(6, 46, 57, 0.025) 100%);
    }
    .glass-card:has(.consignee-theme) {
        border-top: 1px solid #E2E8F0 !important;
        border-left: 4px solid #FD5523 !important;
        background: linear-gradient(135deg, #FFFFFF 0%, rgba(253, 85, 35, 0.025) 100%);
    }
    .glass-card .p-4 .row.g-4 > .col-md-4 {
        padding-top: 0.55rem;
        padding-bottom: 0.55rem;
    }
    .glass-card .p-4 .row.g-4 > .col-md-4 .info-value {
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        border-radius: 7px;
        padding: 0.42rem 0.65rem;
        font-size: 0.86rem;
    }
    .glass-card .p-4 .row.g-4 > .col-md-4 .info-value a {
        color: #062E39 !important;
        font-weight: 700;
        text-decoration: none;
    }
    .glass-card .p-4 .row.g-4 > .col-md-4 .info-value a:hover {
        color: #FD5523 !important;
    }
    .billing-receipt {
        background: linear-gradient(135deg, #F8FAFC 0%, rgba(6, 46, 57, 0.03) 100%) !important;
        border: 1px solid #E2E8F0 !important;
        border-left: 3.5px solid #062E39 !important;
    }

    @media (max-width: 767.98px) {
        .bilty-show-hero {
            padding: 1rem;
        }
        .glass-card.p-4 {
            padding: 1rem !important;
        }
    }
</style>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Dark-Teal Hero Header -->
    <div class="bilty-show-hero">
        <div class="row align-items-center g-3">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-3 flex-wrap mb-2">
                    <span class="lr-badge">{{ $bulty->lr_no }}</span>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="small">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.transport.bulties.index') }}" class="small">Bilties</a></li>
                            <li class="breadcrumb-item active small" aria-current="page">{{ $bulty->lr_no }}</li>
                        </ol>
                    </nav>
                </div>
                <h3 class="fw-bold text-white mb-0" style="font-size: 1.35rem;">Bilty Details</h3>
            </div>
            <div class="col-md-7 text-md-end">
                <div class="d-flex gap-2 justify-content-md-end flex-wrap">
                    @php
                        $shareUrl = route('bilty.share', $bulty->share_token);
                        $driverPhone = $bulty->driver->phone ?? '';
                        $whatsappMsg = urlencode("Bilty Details / बिल्टी विवरण: {$bulty->lr_no}\nFrom: " . ($bulty->originCity->name ?? 'N/A') . " To: " . ($bulty->destinationCity->name ?? 'N/A') . "\nView / देखें: {$shareUrl}");
                        $whatsappUrl = $driverPhone ? "https://wa.me/{$driverPhone}?text={$whatsappMsg}" : '#';
                    @endphp
                    
                    <button class="btn action-btn hero-glass-btn" onclick="copyShareLink()">
                        <i class="bx bx-copy-alt"></i> Copy Link
                    </button>

                    <button type="button" class="btn action-btn hero-glass-btn" data-bs-toggle="modal" data-bs-target="#sendMailModal">
                        <i class="bx bx-envelope"></i> Send Mail
                    </button>
                    
                    @if($driverPhone)
                    <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-success action-btn">
                        <i class="bx bxl-whatsapp"></i> WhatsApp
                    </a>
                    @endif

                    @can('edit bulties')
                    <a href="{{ route('admin.transport.bulties.edit', $bulty->id) }}" class="btn btn-primary action-btn" style="background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%) !important;">
                        <i class="bx bx-edit-alt"></i> Edit
                    </a>
                    @endcan
                    @can('cancel bulties')
                    @if(in_array($bulty->status, ['pending', 'planned']))
                    <button type="button" class="btn btn-outline-danger action-btn" style="background: rgba(239,68,68,0.14); border-color: rgba(239,68,68,0.4); color: #FCA5A5 !important;" onclick="handleReject({{ $bulty->id }}, '{{ $bulty->lr_no }}')">
                        <i class="bx bx-x-circle"></i> Reject
                    </button>
                    @endif
                    @endcan
                    @if(auth()->user()?->isSuperAdmin() || auth()->user()?->isCompanyAdmin() || auth()->user()?->canAny(['print bulties', 'print bilties', 'view bulties', 'view bilties', 'print invoices']))
                    <a href="{{ route('admin.transport.bulties.print-bill', $bulty->id) }}" target="_blank" class="btn action-btn hero-glass-btn">
                        <i class="bx bx-printer"></i> Print Bill
                    </a>
                    <a href="{{ route('admin.transport.bulties.pdf', $bulty->id) }}" class="btn btn-danger action-btn">
                        <i class="bx bxs-file-pdf"></i> PDF
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
            <!-- Left Column: Main Info -->
            <div class="col-lg-8">
                
                <!-- 1. Route Timeline Card -->
                <div class="glass-card mb-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0"><i class="bx bx-map-pin text-primary me-2"></i>Route Timeline</h5>
                        <span class="text-muted small fw-bold">{{ $bulty->lr_date ? (date('H:i:s', strtotime($bulty->lr_date)) !== '00:00:00' ? date('D, d M Y, h:i A', strtotime($bulty->lr_date)) : date('D, d M Y', strtotime($bulty->lr_date))) : '-' }}</span>
                    </div>
                    
                    @php
                        $statusOrder = ['pending' => 0, 'planned' => 1, 'dispatched' => 2, 'partially_delivered' => 3, 'delivered' => 4];
                        $currentLevel = $statusOrder[$bulty->status] ?? 0;
                        $progressPercent = $currentLevel * 25;
                        $statusSteps = [
                            ['key' => 'pending', 'label' => 'Pending', 'icon' => 'bx bx-time'],
                            ['key' => 'planned', 'label' => 'Planned', 'icon' => 'bx bx-calendar-check'],
                            ['key' => 'dispatched', 'label' => 'Dispatched', 'icon' => 'bx bxs-truck'],
                            ['key' => 'partially_delivered', 'label' => 'Partial Delivered', 'icon' => 'bx bx-package'],
                            ['key' => 'delivered', 'label' => 'Delivered', 'icon' => 'bx bx-check-double'],
                        ];
                    @endphp
                    <div class="route-visualizer px-2">
                        @if($bulty->distance_km !== null || $bulty->travel_time)
                            <div class="text-center mb-2">
                                <span class="badge bg-label-primary rounded-pill px-3 py-1">
                                    <i class="bx bx-map-alt me-1"></i>
                                    {{ $bulty->distance_km !== null ? number_format((float)$bulty->distance_km, 2) . ' km' : '' }}
                                    {{ ($bulty->distance_km !== null && $bulty->travel_time) ? ' • ' : '' }}
                                    {{ $bulty->travel_time ?? '' }}
                                </span>
                            </div>
                        @endif
                        <div class="position-relative">
                            <div class="route-line"></div>
                            <div class="route-progress" style="width: {{ min(82, $progressPercent * 0.82) }}%"></div>
                            
                            <div class="d-flex justify-content-between align-items-start" style="position: relative;">
                            @foreach($statusSteps as $index => $step)
                            <div class="text-center" style="width: 18%;">
                                @php
                                    $isActive = $currentLevel >= $index;
                                    $isCurrent = $bulty->status === $step['key'];
                                @endphp
                                <div class="route-point {{ $isActive ? 'active' : '' }} mx-auto" style="{{ $isCurrent ? 'border-color: var(--accent-primary); transform: scale(1.15);' : '' }}">
                                    <i class="bx {{ $step['icon'] }} text-{{ $isActive ? 'primary' : 'muted' }}"></i>
                                </div>
                                <div class="mt-2">
                                    <div class="info-value small" style="font-size: 0.7rem; {{ $isActive ? 'color: var(--accent-primary);' : '' }}">
                                        {{ $step['label'] }}
                                    </div>
                                </div>
                                @if($index == 0 || $index == count($statusSteps) - 1)
                                <div class="mt-1">
                                    <div class="info-label" style="font-size: 0.6rem;">
                                        {{ $index == 0 ? $bulty->originCity->name ?? 'N/A' : $bulty->destinationCity->name ?? 'N/A' }}
                                    </div>
                                    @if($index == count($statusSteps) - 1)
                                        @php
                                            $delAt = $bulty->delivered_at 
                                                ?? $bulty->bultyDetail?->delivered_at 
                                                ?? ($bulty->delivery_date ? ($bulty->delivery_date->format('Y-m-d') . ' ' . ($bulty->delivery_time ?? '')) : null)
                                                ?? ($bulty->bultyDetail?->delivery_date ? ($bulty->bultyDetail->delivery_date->format('Y-m-d') . ' ' . ($bulty->bultyDetail->delivery_time ?? '')) : null)
                                                ?? ($bulty->status === 'delivered' ? $bulty->updated_at : null);
                                        @endphp
                                        @if($delAt)
                                        <div class="text-success fw-semibold mt-1" style="font-size: 0.62rem; line-height: 1.2;">
                                            <div><i class="bx bx-check-circle me-1"></i>{{ date('d M Y', strtotime($delAt)) }}</div>
                                            <div class="text-muted" style="font-size: 0.58rem;">{{ date('h:i A', strtotime($delAt)) }}</div>
                                        </div>
                                        @endif
                                    @endif
                                </div>
                                @endif
                            </div>
                            @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Party Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="glass-card p-4">
                            <div class="party-icon consignor-theme">
                                <i class="bx bx-user-voice"></i>
                            </div>
                            <h6 class="fw-bold mb-3">Consignor Details</h6>
                            <div class="mb-3">
                                <div class="info-value" style="font-size: 1.1rem;">{{ $bulty->consignor->name ?? '-' }}</div>
                                <div class="text-muted small"><i class="bx bx-phone me-1"></i> {{ $bulty->consignor->phone ?? '-' }}</div>
                            </div>
                            @if($bulty->consignor?->address)
                            <p class="text-muted small mb-0"><i class="bx bx-buildings me-1"></i> {{ $bulty->consignor->address }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="glass-card p-4">
                            <div class="party-icon consignee-theme">
                                <i class="bx bx-user-check"></i>
                            </div>
                            <h6 class="fw-bold mb-3">Consignee Details</h6>
                            <div class="mb-3">
                                <div class="info-value" style="font-size: 1.1rem;">{{ $bulty->consignee->name ?? '-' }}</div>
                                <div class="text-muted small"><i class="bx bx-phone me-1"></i> {{ $bulty->consignee->phone ?? '-' }}</div>
                            </div>
                            @if($bulty->consignee?->address)
                            <p class="text-muted small mb-0"><i class="bx bx-buildings me-1"></i> {{ $bulty->consignee->address }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 3. Consignment & Driver Details -->
                <div class="glass-card mb-4">
                    <div class="p-4 border-bottom">
                        <h5 class="fw-bold m-0"><i class="bx bx-package text-primary me-2"></i>Consignment Information</h5>
                    </div>
                    <div class="p-4">
                        <div class="row g-4 mb-4">
                            <div class="col-md-4">
                                <div class="info-label">Items Description</div>
                                <div class="info-value">{{ $bulty->bultyItems->pluck('item_name')->filter()->implode(', ') ?: 'N/A' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Total Quantity</div>
                                <div class="info-value">{{ $bulty->bultyItems->sum('articles') }} Articles</div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Total Weight</div>
                                <div class="info-value">{{ number_format($bulty->bultyItems->sum('weight'), 2) }} {{ $bulty->bultyItems->first()?->unit ?: 'Ton' }}</div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <h6 class="fw-bold mb-3"><i class="bx bx-bus-school text-primary me-2"></i>Vehicle & Driver</h6>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="info-label">Vehicle Number</div>
                                <div class="info-value">{{ $bulty->vehicle->vehicle_number ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Driver Name</div>
                                <div class="info-value">
                                    @if($bulty->driver)
                                        <a href="{{ route('admin.masters.drivers.edit', $bulty->driver_id) }}">{{ $bulty->driver->name }}</a>
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Contact Number</div>
                                <div class="info-value">{{ $bulty->driver->phone ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3a. Reference & Invoice -->
                <div class="glass-card mb-4">
                    <div class="p-4 border-bottom">
                        <h5 class="fw-bold m-0"><i class="bx bx-receipt text-primary me-2"></i>Reference & Invoice</h5>
                    </div>
                    <div class="p-4">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="info-label">Order Number</div>
                                <div class="info-value">{{ $bulty->order_number ?? '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Delivery Number</div>
                                <div class="info-value">{{ $bulty->delivery_number ?? '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label d-flex align-items-center">
                                    <span>Delivered Date & Time</span>
                                    <a href="javascript:void(0)" class="ms-2 text-primary" data-bs-toggle="modal" data-bs-target="#editDeliveryDateTimeModal" title="Edit Delivery Date & Time">
                                        <i class="bx bx-pencil" style="font-size: 13px;"></i>
                                    </a>
                                </div>
                                <div class="info-value">
                                    @php
                                        $displayDelAt = $bulty->delivered_at 
                                            ?? ($bulty->delivery_date ? ($bulty->delivery_date->format('Y-m-d') . ' ' . ($bulty->delivery_time ?? '')) : null)
                                            ?? $bulty->bultyDetail?->delivered_at 
                                            ?? ($bulty->status === 'delivered' ? $bulty->updated_at : null);
                                    @endphp
                                    {{ $displayDelAt ? date('d M Y, h:i A', strtotime($displayDelAt)) : '-' }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">From No.</div>
                                <div class="info-value">{{ $bulty->from_no ?? '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Invoice Number</div>
                                <div class="info-value">{{ $bulty->invoice_number ?? '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Invoice Date</div>
                                <div class="info-value">{{ $bulty->invoice_date ? date('d M Y', strtotime($bulty->invoice_date)) : '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3b. E-Way Bill -->
                <div class="glass-card mb-4">
                    <div class="p-4 border-bottom">
                        <h5 class="fw-bold m-0"><i class="bx bx-qr text-primary me-2"></i>E-Way Bill</h5>
                    </div>
                    <div class="p-4">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="info-label">E-Way Bill No.</div>
                                <div class="info-value">{{ $bulty->eway_bill_no ?? '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Generation Date</div>
                                <div class="info-value">{{ $bulty->generation_date ? date('d M Y', strtotime($bulty->generation_date)) : '-' }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-label">Expiry Date</div>
                                <div class="info-value">{{ $bulty->expiry_date ? date('d M Y', strtotime($bulty->expiry_date)) : '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3c. Remark -->
                @if($bulty->remark)
                <div class="glass-card mb-4 p-4">
                    <h5 class="fw-bold mb-3"><i class="bx bx-notepad text-primary me-2"></i>Remark</h5>
                    <p class="text-muted mb-0" style="white-space: pre-wrap;">{{ $bulty->remark }}</p>
                </div>
                @endif
            </div>

            <!-- Right Column: Sidebar -->
            <div class="col-lg-4">
                
                <!-- 4. Status Card -->
                <div class="glass-card mb-4 status-card">
                    <div class="info-label mb-3">Live Status</div>
                    @php
                        $statusColors = [
                            'pending' => ['bg' => '#f1f5f9', 'text' => '#64748b'],
                            'planned' => ['bg' => '#eff6ff', 'text' => '#3b82f6'],
                            'dispatched' => ['bg' => '#fffbeb', 'text' => '#d97706'],
                            'in_transit' => ['bg' => '#f0f9ff', 'text' => '#0ea5e9'],
                            'partially_delivered' => ['bg' => '#fefce8', 'text' => '#a16207'],
                            'delivered' => ['bg' => '#f0fdf4', 'text' => '#16a34a'],
                            'rejected' => ['bg' => '#fef2f2', 'text' => '#dc2626']
                        ];
                        $s = $statusColors[$bulty->status] ?? $statusColors['pending'];
                    @endphp
                    <div class="d-inline-flex align-items-center px-4 py-2 rounded-pill mb-3" style="background: {{ $s['bg'] }}; color: {{ $s['text'] }}; border: 1px solid {{ $s['text'] }}33;">
                        <span class="status-pulse" style="background: {{ $s['text'] }};"></span>
                        <span class="fw-bold text-uppercase small">{{ str_replace('_', ' ', $bulty->status) }}</span>
                    </div>
                    <div class="text-muted small">Updated on {{ date('d M, H:i') }}</div>
                </div>

                <!-- 5. Documents Card -->
                <div class="glass-card mb-4 p-4">
                    <h6 class="fw-bold mb-4"><i class="bx bx-file-blank text-primary me-2"></i>Documents</h6>
                    
                    @php
                        $matList = $bulty->material_documents_list;
                        $podList = $bulty->pod_documents_list;
                    @endphp

                    <!-- Material Document -->
                    <div class="mb-3 p-3 rounded-3 bg-light border">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bx bx-receipt fs-4 text-muted"></i>
                                <div>
                                    <div class="fw-bold small">Material Doc</div>
                                    <div class="text-muted" style="font-size: 10px;">
                                        @if(!empty($matList))
                                            {{ count($matList) }} Photo{{ count($matList) > 1 ? 's' : '' }} Available
                                        @else
                                            Pending
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if(!empty($matList))
                                @if(count($matList) === 1)
                                    <a href="{{ $matList[0] }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                @else
                                    <span class="badge bg-primary">{{ count($matList) }} Photos</span>
                                @endif
                            @else
                                <span class="badge bg-label-secondary small">N/A</span>
                            @endif
                        </div>
                        @if(!empty($matList) && count($matList) > 1)
                            <div class="d-flex flex-wrap gap-2 mt-2 pt-2 border-top">
                                @foreach($matList as $idx => $mUrl)
                                    <a href="{{ $mUrl }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 11px;">
                                        <i class="bx bx-image me-1"></i>Photo {{ $idx + 1 }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- POD Document -->
                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bx bx-check-shield fs-4 text-muted"></i>
                                <div>
                                    <div class="fw-bold small">POD Proof</div>
                                    <div>
                                        @if($bulty->pod_document_status)
                                            <span class="badge bg-success bg-opacity-10 text-success small">Approved</span>
                                            @php
                                                $podDelAt = $bulty->delivered_at 
                                                    ?? $bulty->bultyDetail?->delivered_at 
                                                    ?? ($bulty->delivery_date ? ($bulty->delivery_date->format('Y-m-d') . ' ' . ($bulty->delivery_time ?? '')) : null)
                                                    ?? ($bulty->status === 'delivered' ? $bulty->updated_at : null);
                                            @endphp
                                            <div class="mt-1" style="font-size: 11px;">
                                                <span class="text-muted"><i class="bx bx-time me-1"></i>Delivered:</span>
                                                <strong class="text-dark">{{ $podDelAt ? date('d M Y, h:i A', strtotime($podDelAt)) : 'Not set' }}</strong>
                                                <a href="javascript:void(0)" class="ms-1 text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#editDeliveryDateTimeModal" title="Edit Delivery Date & Time">
                                                    <i class="bx bx-pencil"></i>
                                                </a>
                                            </div>
                                        @elseif(!empty($podList))
                                            <span class="badge bg-warning bg-opacity-10 text-warning small">Pending ({{ count($podList) }} Photo{{ count($podList) > 1 ? 's' : '' }})</span>
                                        @else
                                            <span class="text-muted" style="font-size: 10px;">Not Uploaded</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if(!empty($podList))
                                @if(count($podList) === 1)
                                    <a href="{{ $podList[0] }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                @else
                                    <span class="badge bg-primary">{{ count($podList) }} Photos</span>
                                @endif
                            @else
                                <span class="badge bg-label-secondary small">N/A</span>
                            @endif
                        </div>
                        @if(!empty($podList) && count($podList) > 1)
                            <div class="d-flex flex-wrap gap-2 mt-2 pt-2 border-top">
                                @foreach($podList as $idx => $pUrl)
                                    <a href="{{ $pUrl }}" target="_blank" class="btn btn-sm btn-outline-primary py-1 px-2" style="font-size: 11px;">
                                        <i class="bx bx-image me-1"></i>Photo {{ $idx + 1 }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if($bulty->pod_document_status)
                        @if(auth()->user()?->isSuperAdmin() || auth()->user()?->isCompanyAdmin() || auth()->user()?->canAny([
                            'approve bulty pod', 'approve bilty pod', 'approve pod', 'approve pod document',
                            'approve bulty documents', 'approve bilty documents', 'approve documents',
                            'edit bulties', 'edit bilties'
                        ]) || (auth()->user()?->isBranchManager() && auth()->user()?->canAccessBranch($bulty->branch_id)))
                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#editDeliveryDateTimeModal">
                                <i class="bx bx-calendar-edit me-1"></i> Set / Edit Delivery Date & Time
                            </button>
                        </div>
                        @endif
                    @elseif(!empty($podList))
                        @if(auth()->user()?->isSuperAdmin() || auth()->user()?->isCompanyAdmin() || auth()->user()?->canAny([
                            'approve bulty pod', 'approve bilty pod', 'approve pod', 'approve pod document',
                            'approve bulty documents', 'approve bilty documents', 'approve documents',
                            'edit bulties', 'edit bilties'
                        ]) || (auth()->user()?->isBranchManager() && auth()->user()?->canAccessBranch($bulty->branch_id)))
                        <div class="mb-3 d-flex gap-2">
                            <button type="button" class="btn btn-success btn-sm flex-grow-1" data-bs-toggle="modal" data-bs-target="#approvePodModal">
                                <i class="bx bx-check-circle me-1"></i> Approve
                            </button>
                            <form action="{{ route('admin.transport.bulties.reject-pod', $bulty->id) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Reject POD? Driver will need to re-upload.')">Reject</button>
                            </form>
                        </div>
                        @endif
                    @endif

                    @if(!empty($matList) && !$bulty->material_document_status)
                        @if(auth()->user()?->isSuperAdmin() || auth()->user()?->isCompanyAdmin() || auth()->user()?->canAny([
                            'approve bulty material document', 'approve bilty material document',
                            'approve material document', 'approve material documents',
                            'approve bulty documents', 'approve bilty documents', 'approve documents',
                            'edit bulties', 'edit bilties'
                        ]) || (auth()->user()?->isBranchManager() && auth()->user()?->canAccessBranch($bulty->branch_id)))
                        <div class="mt-3 d-flex gap-2">
                            <form action="{{ route('admin.transport.bulties.approve-document', $bulty->id) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm w-100">Approve</button>
                            </form>
                            <form action="{{ route('admin.transport.bulties.reject-document', $bulty->id) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Reject?')">Reject</button>
                            </form>
                        </div>
                        @endif
                    @endif
                </div>

                <!-- 6. Billing Receipt -->
                <div class="glass-card p-4" style="overflow: visible;">
                    <h6 class="fw-bold mb-4"><i class="bx bx-wallet text-primary me-2"></i>Financial Summary</h6>
                    
                    <div class="billing-receipt mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Freight</span>
                            <span class="fw-bold">₹{{ number_format($bulty->freight_charges, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Bilty Commission</span>
                            <span class="fw-bold">₹{{ number_format($bulty->bilty_commission, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Tax (GST)</span>
                            <span class="fw-bold">₹{{ number_format($bulty->gst_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Other Charges</span>
                            <span class="fw-bold">₹{{ number_format($bulty->other_charges, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small">Advance Amount</span>
                            <span class="fw-bold" style="color:#dc2626;">-₹{{ number_format($bulty->advance_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted small fw-bold">Remaining Amount</span>
                            <span class="fw-bold" style="color:#059669;">₹{{ number_format($bulty->remaining_amount, 2) }}</span>
                        </div>
                        <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-main">Total Amount</span>
                            <h4 class="fw-bold text-primary mb-0">₹{{ number_format($bulty->total_amount, 2) }}</h4>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <span class="badge w-100 py-2 fs-6 {{ $bulty->payment_type == 'paid' ? 'bg-label-success' : 'bg-label-warning' }}">
                            {{ strtoupper($bulty->payment_type) }} PAYMENT
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<form id="reject-form" method="POST" style="display: none;">@csrf</form>
<input type="hidden" id="shareUrl" value="{{ $shareUrl }}">

<!-- Send Mail Modal -->
<div class="modal fade" id="sendMailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bx bx-envelope me-2"></i>Send Bilty PDF</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="sendMailForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="recipientEmail" class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control" id="recipientEmail" name="email"
                               placeholder="Enter email address" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="sendMailBtn">
                        <span id="sendMailBtnText">Send</span>
                        <span id="sendMailBtnSpinner" class="spinner-border spinner-border-sm ms-1 d-none" role="status"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Approve POD Modal with Manual Delivery Date & Time -->
<div class="modal fade" id="approvePodModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title text-white"><i class="bx bx-check-shield me-2"></i>Approve POD & Set Delivery Time</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.transport.bulties.approve-pod', $bulty->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">LR Number:</span>
                            <strong class="text-dark">{{ $bulty->lr_no }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">Consignee:</span>
                            <span class="fw-semibold">{{ $bulty->consignee->name ?? '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Destination:</span>
                            <span class="fw-semibold">{{ $bulty->destinationCity->name ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Manual Delivery Date & Time <span class="text-danger">*</span></label>
                        @php
                            $defaultDelAt = $bulty->delivered_at 
                                ? $bulty->delivered_at->format('Y-m-d\TH:i') 
                                : ($bulty->delivery_date ? $bulty->delivery_date->format('Y-m-d') . 'T' . ($bulty->delivery_time ? date('H:i', strtotime($bulty->delivery_time)) : '12:00') : now()->format('Y-m-d\TH:i'));
                        @endphp
                        <input type="datetime-local" name="delivered_at" class="form-control" value="{{ $defaultDelAt }}" required>
                        <small class="text-muted mt-1 d-block">Specify the exact date and time when the shipment was delivered.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bx bx-check-double me-1"></i> Approve & Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Delivery Date & Time Modal -->
<div class="modal fade" id="editDeliveryDateTimeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white"><i class="bx bx-time me-2"></i>Update Delivery Date & Time</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.transport.bulties.delivery-datetime', $bulty->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small">LR Number:</span>
                            <strong class="text-dark">{{ $bulty->lr_no }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Status:</span>
                            <span class="badge bg-success">{{ strtoupper($bulty->status) }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Delivery Date & Time <span class="text-danger">*</span></label>
                        @php
                            $currDelAt = $bulty->delivered_at 
                                ? $bulty->delivered_at->format('Y-m-d\TH:i') 
                                : ($bulty->delivery_date ? $bulty->delivery_date->format('Y-m-d') . 'T' . ($bulty->delivery_time ? date('H:i', strtotime($bulty->delivery_time)) : '12:00') : ($bulty->status === 'delivered' ? $bulty->updated_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')));
                        @endphp
                        <input type="datetime-local" name="delivered_at" class="form-control" value="{{ $currDelAt }}" required>
                        <small class="text-muted mt-1 d-block">Change the manual delivery date and time for this shipment.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
function copyShareLink() {
    const shareUrl = document.getElementById('shareUrl').value;
    navigator.clipboard.writeText(shareUrl).then(() => {
        if (typeof setFlesh === 'function') {
            setFlesh('success', 'Link copied to clipboard!');
        } else {
            Swal.fire({ icon: 'success', title: 'Copied!', text: 'Share link copied to clipboard!', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
        }
    });
}

$(function () {
    $('#sendMailForm').on('submit', function (e) {
        e.preventDefault();
        var email = $('#recipientEmail').val().trim();
        if (!email) return;

        $('#sendMailBtn').prop('disabled', true);
        $('#sendMailBtnText').text('Sending...');
        $('#sendMailBtnSpinner').removeClass('d-none');

        $.ajax({
            url: '{{ route("admin.transport.bulties.send-mail", $bulty->id) }}',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ email: email }),
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function (data) {
                $('#sendMailModal').modal('hide');
                $('#recipientEmail').val('');
                setFlesh('success', data.message);
            },
            error: function (xhr) {
                var msg = xhr.responseJSON?.message || 'Failed to send email.';
                setFlesh('error', msg);
            },
            complete: function () {
                $('#sendMailBtn').prop('disabled', false);
                $('#sendMailBtnText').text('Send');
                $('#sendMailBtnSpinner').addClass('d-none');
            }
        });
    });
});

function handleReject(id, lrNo) {
    Swal.fire({
        title: 'Reject Bilty?',
        text: "Are you sure you want to reject Bilty '" + lrNo + "'? This will move it to Recycle Bin.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Reject it',
        cancelButtonText: 'Cancel',
        customClass: { confirmButton: 'btn btn-danger me-3', cancelButton: 'btn btn-secondary' },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('reject-form');
            form.action = "{{ url('admin/transport/bulties') }}/" + id + "/reject";
            form.submit();
        }
    })
}
</script>
@endsection

