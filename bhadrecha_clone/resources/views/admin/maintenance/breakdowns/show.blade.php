@extends('admin.layouts.app')

@section('content')
@php
    $sevBadge = ['minor' => 'success', 'major' => 'warning', 'critical' => 'danger'];
    $badge = ['reported' => 'danger', 'in_progress' => 'warning', 'resolved' => 'success', 'towed' => 'secondary'];
    $sevColor = $sevBadge[$breakdown->severity] ?? 'secondary';
    $statusColor = $badge[$breakdown->status] ?? 'secondary';
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-error-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Breakdown Details</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.breakdowns.index') }}">Breakdowns</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.breakdowns.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
                @if($breakdown->status !== 'resolved')
                <form method="POST" action="{{ route('admin.maintenance.breakdowns.mark-resolved', $breakdown) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm"><i class="bx bx-check me-1"></i> Mark Resolved</button>
                </form>
                @endif
                <a href="{{ route('admin.maintenance.breakdowns.edit', $breakdown) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-edit me-1"></i> Edit
                </a>
                <form method="POST" action="{{ route('admin.maintenance.breakdowns.destroy', $breakdown) }}" class="d-inline" onsubmit="return confirm('Delete this breakdown record?')">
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
                        <div class="kpi-label">Breakdown Date</div>
                        <div class="kpi-value">{{ $breakdown->breakdown_date?->format('d-m-Y') ?? 'N/A' }}</div>
                        <div class="kpi-sub">{{ $breakdown->issue_type }}{{ $breakdown->breakdown_time ? ' · ' . $breakdown->breakdown_time : '' }}</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-calendar-exclamation"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Downtime</div>
                        <div class="kpi-value">{{ $breakdown->downtime_hours ? $breakdown->downtime_hours . ' hrs' : 'N/A' }}</div>
                        <div class="kpi-sub">Severity: {{ ucfirst($breakdown->severity) }}</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-time-five"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Repair Cost</div>
                        <div class="kpi-value">{{ $breakdown->repair_cost ? '₹' . number_format($breakdown->repair_cost, 2) : 'N/A' }}</div>
                        <div class="kpi-sub">Status: {{ str_replace('_', ' ', ucfirst($breakdown->status)) }}</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Breakdown Details Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-info-circle me-2"></i>Breakdown Information</h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-label-{{ $sevColor }}">{{ ucfirst($breakdown->severity) }}</span>
                <span class="badge bg-label-{{ $statusColor }}">{{ str_replace('_', ' ', ucfirst($breakdown->status)) }}</span>
            </div>
        </div>
        <div class="card-body p-3">
            <div class="billing-panel-box-white mb-3">
                <div class="billing-sec-title">
                    <i class="bx bx-car"></i> Incident &amp; Vehicle Details
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Vehicle</div>
                        <div>
                            @if($breakdown->vehicle?->vehicle_number)
                                <span class="billing-lr-pill">{{ $breakdown->vehicle->vehicle_number }}</span>
                                @if($breakdown->vehicle->vehicle_type)
                                    <span class="small text-muted ms-1">({{ $breakdown->vehicle->vehicle_type }})</span>
                                @endif
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Driver</div>
                        <div class="fw-semibold text-dark">{{ $breakdown->driver?->name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Issue Type</div>
                        <div class="fw-bold text-dark">{{ $breakdown->issue_type }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Location</div>
                        <div class="fw-semibold text-dark">{{ $breakdown->location ?: 'N/A' }}</div>
                    </div>
                    @if($breakdown->latitude && $breakdown->longitude)
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Coordinates</div>
                        <div class="fw-semibold text-dark">{{ $breakdown->latitude }}, {{ $breakdown->longitude }}</div>
                    </div>
                    @endif
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Branch</div>
                        <div class="fw-semibold text-dark">{{ $breakdown->branch?->name ?? 'N/A' }}</div>
                    </div>
                    @if($breakdown->resolved_at)
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Resolved At</div>
                        <div class="fw-semibold text-dark">{{ $breakdown->resolved_at->format('d-m-Y h:i A') }}</div>
                    </div>
                    @endif
                    @if($breakdown->description)
                    <div class="col-12 border-top pt-2">
                        <div class="small text-muted fw-semibold mb-1">Description</div>
                        <div class="text-dark">{{ $breakdown->description }}</div>
                    </div>
                    @endif
                </div>
            </div>

            @if($breakdown->vendor || $breakdown->repair_cost || $breakdown->resolution_notes || $breakdown->downtime_hours)
            <div class="billing-panel-box mb-0">
                <div class="billing-sec-title">
                    <i class="bx bx-wrench"></i> Workshop &amp; Resolution Info
                </div>
                <div class="row g-3">
                    @if($breakdown->vendor)
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Workshop / Vendor</div>
                        <div class="fw-semibold text-dark">{{ $breakdown->vendor->name }}</div>
                        @if($breakdown->vendor->phone)
                            <div class="small text-muted">{{ $breakdown->vendor->phone }}</div>
                        @endif
                    </div>
                    @endif
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Repair Cost</div>
                        <div class="fw-bold text-dark">{{ $breakdown->repair_cost ? '₹' . number_format($breakdown->repair_cost, 2) : 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Downtime</div>
                        <div class="fw-semibold text-dark">{{ $breakdown->downtime_hours ? $breakdown->downtime_hours . ' hrs' : 'N/A' }}</div>
                    </div>
                    @if($breakdown->resolution_notes)
                    <div class="col-12 border-top pt-2">
                        <div class="small text-muted fw-semibold mb-1">Resolution Notes</div>
                        <div class="text-dark">{{ $breakdown->resolution_notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
