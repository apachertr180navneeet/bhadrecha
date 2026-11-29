@extends('admin.layouts.app')

@section('content')
@php
    $badge = ['completed' => 'success', 'pending' => 'warning', 'cancelled' => 'secondary'];
    $statusColor = $badge[$maintenanceHistory->status] ?? 'secondary';
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-wrench"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Maintenance Record Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.maintenance-history.index') }}">Maintenance History</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.maintenance-history.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
                <a href="{{ route('admin.maintenance.maintenance-history.edit', $maintenanceHistory) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-edit me-1"></i> Edit
                </a>
                <form method="POST" action="{{ route('admin.maintenance.maintenance-history.destroy', $maintenanceHistory) }}" class="d-inline" onsubmit="return confirm('Delete this record?')">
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
                        <div class="kpi-label">Service Date</div>
                        <div class="kpi-value">{{ $maintenanceHistory->service_date?->format('d-m-Y') ?? 'N/A' }}</div>
                        <div class="kpi-sub">{{ $maintenanceHistory->service_type }}</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-calendar"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Current KM</div>
                        <div class="kpi-value">{{ $maintenanceHistory->current_km ? number_format($maintenanceHistory->current_km, 0) . ' km' : 'N/A' }}</div>
                        <div class="kpi-sub">Odometer reading</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-tachometer"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Service Cost</div>
                        <div class="kpi-value">{{ $maintenanceHistory->cost ? '₹' . number_format($maintenanceHistory->cost, 2) : 'N/A' }}</div>
                        <div class="kpi-sub">Status: {{ ucfirst($maintenanceHistory->status) }}</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Service Information Panel --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-info-circle me-2"></i>Service Information</h5>
            <span class="badge bg-label-{{ $statusColor }}">{{ ucfirst($maintenanceHistory->status) }}</span>
        </div>
        <div class="card-body p-3">
            <div class="billing-panel-box-white mb-3">
                <div class="billing-sec-title">
                    <i class="bx bx-car"></i> Vehicle &amp; Service Details
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Vehicle</div>
                        <div>
                            @if($maintenanceHistory->vehicle?->vehicle_number)
                                <span class="billing-lr-pill">{{ $maintenanceHistory->vehicle->vehicle_number }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Service Type</div>
                        <div class="fw-bold text-dark">{{ $maintenanceHistory->service_type }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Service Date</div>
                        <div class="fw-semibold text-dark">{{ $maintenanceHistory->service_date?->format('d-m-Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Vendor</div>
                        <div class="fw-semibold text-dark">{{ $maintenanceHistory->vendor?->name ?? $maintenanceHistory->vendor_name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Branch</div>
                        <div class="fw-semibold text-dark">{{ $maintenanceHistory->branch?->name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Status</div>
                        <div><span class="badge bg-label-{{ $statusColor }}">{{ ucfirst($maintenanceHistory->status) }}</span></div>
                    </div>
                    @if($maintenanceHistory->description)
                    <div class="col-12 border-top pt-2">
                        <div class="small text-muted fw-semibold mb-1">Description</div>
                        <div class="text-dark">{{ $maintenanceHistory->description }}</div>
                    </div>
                    @endif
                </div>
            </div>

            @if($maintenanceHistory->next_service_date || $maintenanceHistory->next_service_km || $maintenanceHistory->serviceSchedule || $maintenanceHistory->sparePart || $maintenanceHistory->notes)
            <div class="billing-panel-box mb-0">
                <div class="billing-sec-title">
                    <i class="bx bx-link"></i> Next Service, Linked Records &amp; Notes
                </div>
                <div class="row g-3">
                    @if($maintenanceHistory->next_service_date)
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Next Service Date</div>
                        <div class="fw-semibold text-dark">{{ $maintenanceHistory->next_service_date->format('d-m-Y') }}</div>
                    </div>
                    @endif
                    @if($maintenanceHistory->next_service_km)
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Next Service KM</div>
                        <div class="fw-semibold text-dark">{{ number_format($maintenanceHistory->next_service_km, 0) . ' km' }}</div>
                    </div>
                    @endif
                    @if($maintenanceHistory->serviceSchedule)
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Linked Schedule</div>
                        <div class="fw-semibold text-dark">{{ $maintenanceHistory->serviceSchedule->service_type }}</div>
                        <div class="small text-muted">{{ $maintenanceHistory->serviceSchedule->scheduled_date?->format('d-m-Y') ?? 'N/A' }}</div>
                    </div>
                    @endif
                    @if($maintenanceHistory->sparePart)
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Spare Part Used</div>
                        <div class="fw-semibold text-dark">{{ $maintenanceHistory->sparePart->name }}</div>
                        <div class="small text-muted">Part #: {{ $maintenanceHistory->sparePart->part_number ?? 'N/A' }}</div>
                    </div>
                    @endif
                    @if($maintenanceHistory->notes)
                    <div class="col-12 border-top pt-2">
                        <div class="small text-muted fw-semibold mb-1">Notes</div>
                        <div class="text-dark">{{ $maintenanceHistory->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
