@extends('admin.layouts.app')

@section('content')
@php
    $badge = ['active' => 'success', 'removed' => 'warning', 'scrap' => 'danger'];
    $statusColor = $badge[$tyreManagement->status] ?? 'secondary';
    $wearPercent = ($tyreManagement->tread_depth_new && $tyreManagement->tread_depth_current && $tyreManagement->tread_depth_new > 0)
        ? round((1 - $tyreManagement->tread_depth_current / $tyreManagement->tread_depth_new) * 100, 1)
        : null;
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-disc"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Tyre Record Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.tyre-management.index') }}">Tyre Management</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.tyre-management.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
                <a href="{{ route('admin.maintenance.tyre-management.edit', $tyreManagement) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-edit me-1"></i> Edit
                </a>
                <form method="POST" action="{{ route('admin.maintenance.tyre-management.destroy', $tyreManagement) }}" class="d-inline" onsubmit="return confirm('Delete this tyre record?')">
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
                        <div class="kpi-label">Tread Depth</div>
                        <div class="kpi-value">{{ $tyreManagement->tread_depth_current ? $tyreManagement->tread_depth_current . ' mm' : 'N/A' }}</div>
                        <div class="kpi-sub">
                            @if($wearPercent !== null)
                                Wear: {{ $wearPercent }}% (New: {{ $tyreManagement->tread_depth_new }} mm)
                            @else
                                New: {{ $tyreManagement->tread_depth_new ? $tyreManagement->tread_depth_new . ' mm' : 'Not recorded' }}
                            @endif
                        </div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-ruler"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Pressure</div>
                        <div class="kpi-value">{{ $tyreManagement->pressure_psi ? $tyreManagement->pressure_psi . ' PSI' : 'N/A' }}</div>
                        <div class="kpi-sub">Position: {{ $tyreManagement->tyre_position }}</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-tachometer"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Purchase Cost</div>
                        <div class="kpi-value">{{ $tyreManagement->purchase_cost ? '₹' . number_format($tyreManagement->purchase_cost, 2) : 'N/A' }}</div>
                        <div class="kpi-sub">Status: {{ ucfirst($tyreManagement->status) }}</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tyre Details Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-info-circle me-2"></i>Tyre Information</h5>
            <span class="badge bg-label-{{ $statusColor }}">{{ ucfirst($tyreManagement->status) }}</span>
        </div>
        <div class="card-body p-3">
            <div class="billing-panel-box-white mb-3">
                <div class="billing-sec-title">
                    <i class="bx bx-car"></i> Tyre Identification &amp; Fitment
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Vehicle</div>
                        <div>
                            @if($tyreManagement->vehicle?->vehicle_number)
                                <span class="billing-lr-pill">{{ $tyreManagement->vehicle->vehicle_number }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Position</div>
                        <div class="fw-bold text-dark">{{ $tyreManagement->tyre_position }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Brand</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->tyre_brand }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Model</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->tyre_model ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Size</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->tyre_size }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Serial Number</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->serial_number ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Branch</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->branch?->name ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <div class="billing-panel-box {{ ($tyreManagement->removal_date || $tyreManagement->removal_km || $tyreManagement->removal_reason || $tyreManagement->notes) ? 'mb-3' : 'mb-0' }}">
                <div class="billing-sec-title">
                    <i class="bx bx-receipt"></i> Purchase, Installation &amp; Tread
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Purchase Date</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->purchase_date?->format('d-m-Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Purchase Cost</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->purchase_cost ? '₹' . number_format($tyreManagement->purchase_cost, 2) : 'Not recorded' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Installation Date</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->installation_date?->format('d-m-Y') ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Installation KM</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->installation_km ? number_format($tyreManagement->installation_km, 0) . ' km' : 'Not recorded' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Tread Depth (New)</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->tread_depth_new ? $tyreManagement->tread_depth_new . ' mm' : 'Not recorded' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Tread Depth (Current)</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->tread_depth_current ? $tyreManagement->tread_depth_current . ' mm' : 'Not recorded' }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Pressure</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->pressure_psi ? $tyreManagement->pressure_psi . ' PSI' : 'Not recorded' }}</div>
                    </div>
                    @if($wearPercent !== null)
                    <div class="col-md-3">
                        <div class="small text-muted fw-semibold">Tread Wear</div>
                        <div class="fw-bold {{ $wearPercent > 75 ? 'text-danger' : ($wearPercent > 50 ? 'text-warning' : 'text-success') }}">{{ $wearPercent }}%</div>
                    </div>
                    @endif
                </div>
            </div>

            @if($tyreManagement->removal_date || $tyreManagement->removal_km || $tyreManagement->removal_reason || $tyreManagement->notes)
            <div class="billing-panel-box-white mb-0">
                <div class="billing-sec-title">
                    <i class="bx bx-note"></i> Removal Details &amp; Notes
                </div>
                <div class="row g-3">
                    @if($tyreManagement->removal_date)
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Removal Date</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->removal_date->format('d-m-Y') }}</div>
                    </div>
                    @endif
                    @if($tyreManagement->removal_km)
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Removal KM</div>
                        <div class="fw-semibold text-dark">{{ number_format($tyreManagement->removal_km, 0) . ' km' }}</div>
                    </div>
                    @endif
                    @if($tyreManagement->removal_reason)
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Removal Reason</div>
                        <div class="fw-semibold text-dark">{{ $tyreManagement->removal_reason }}</div>
                    </div>
                    @endif
                    @if($tyreManagement->notes)
                    <div class="col-12 border-top pt-2">
                        <div class="small text-muted fw-semibold mb-1">Notes</div>
                        <div class="text-dark">{{ $tyreManagement->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
