@extends('admin.layouts.app')

@section('content')
@php
    $totalAmount = $sparePart->amount ?? ($sparePart->quantity * $sparePart->unit_price);
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-cog"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Spare Part Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.spare-part.index') }}">Spare Parts</a></li>
                            <li class="breadcrumb-item active">{{ $sparePart->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.spare-part.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
                <a href="{{ route('admin.maintenance.spare-part.edit', $sparePart) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-edit me-1"></i> Edit
                </a>
                <form method="POST" action="{{ route('admin.maintenance.spare-part.destroy', $sparePart) }}" class="d-inline" onsubmit="return confirm('Move this part to trash?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bx bx-trash me-1"></i> Delete</button>
                </form>
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Quantity</div>
                        <div class="kpi-value">{{ $sparePart->quantity }}</div>
                        <div class="kpi-sub">Units recorded</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-package"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Unit Price</div>
                        <div class="kpi-value">₹{{ number_format($sparePart->unit_price, 2) }}</div>
                        <div class="kpi-sub">Per unit cost</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Amount</div>
                        <div class="kpi-value">₹{{ number_format($totalAmount, 2) }}</div>
                        <div class="kpi-sub">Qty × Unit price</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-calculator"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Part Details Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-info-circle me-2"></i>{{ $sparePart->name }}</h5>
            <span class="billing-panel-count">{{ $sparePart->part_number ? 'Part #' . $sparePart->part_number : 'No Part #' }}</span>
        </div>
        <div class="card-body p-3">
            <div class="billing-panel-box-white mb-0">
                <div class="billing-sec-title">
                    <i class="bx bx-tag"></i> Part &amp; Fitment Information
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Part Name</div>
                        <div class="fw-bold text-dark">{{ $sparePart->name }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Part Number</div>
                        <div class="fw-semibold text-dark">{{ $sparePart->part_number ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Vehicle</div>
                        <div>
                            @if($sparePart->vehicle?->vehicle_number)
                                <span class="billing-lr-pill">{{ $sparePart->vehicle->vehicle_number }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Supplier</div>
                        <div class="fw-semibold text-dark">{{ $sparePart->supplier?->name ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Part Change Date</div>
                        <div class="fw-semibold text-dark">{{ $sparePart->part_change_date?->format('d-m-Y') ?? '-' }}</div>
                    </div>
                    @if($sparePart->description)
                    <div class="col-12 border-top pt-2">
                        <div class="small text-muted fw-semibold mb-1">Description</div>
                        <div class="text-dark">{{ $sparePart->description }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
