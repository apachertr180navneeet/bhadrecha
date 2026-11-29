@extends('admin.layouts.app')

@section('content')
@php
    $totalActivities = method_exists($activities, 'total') ? $activities->total() : $activities->count();
    $pageActors = $activities->pluck('user_id')->filter()->unique()->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-list-check"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Audit Log &amp; Activity Trail</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.documents.dashboard') }}">Documents</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Activity Logs</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.documents.dashboard') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Vault Dashboard
                </a>
                <a href="{{ route('admin.documents.index') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-folder-open me-1"></i>Document Explorer
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Audit Events</div>
                    <div class="kpi-value">{{ $totalActivities }}</div>
                    <div class="kpi-sub">Recorded security &amp; file events</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-list-check"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Events on Page</div>
                    <div class="kpi-value">{{ $activities->count() }}</div>
                    <div class="kpi-sub">Current page entries</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-history"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Active Users (Page)</div>
                    <div class="kpi-value">{{ $pageActors }}</div>
                    <div class="kpi-sub">Distinct users in current view</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-user-check"></i></span>
            </div>
        </div>
    </div>

    {{-- Activity Logs Table Card --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-history text-primary"></i>
                <h6 class="mb-0 fw-semibold">Document Activity Trail</h6>
                <span class="badge bg-label-primary">{{ $totalActivities }}</span>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table mb-0">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th>Document</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $index => $act)
                        <tr>
                            <td class="text-muted fw-medium">
                                {{ (method_exists($activities, 'firstItem') && $activities->firstItem()) ? $activities->firstItem() + $index : $loop->iteration }}
                            </td>
                            <td>
                                @if($act->document)
                                    <a href="{{ route('admin.documents.show', $act->document->id) }}" class="fw-semibold text-primary">
                                        {{ Str::limit($act->document->name, 25) }}
                                    </a>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td class="fw-semibold text-dark small">{{ $act->user?->full_name ?? 'System' }}</td>
                            <td>
                                <span class="badge bg-label-info">{{ ucfirst($act->action) }}</span>
                            </td>
                            <td class="text-muted small">{{ $act->description }}</td>
                            <td><code>{{ $act->ip_address }}</code></td>
                            <td class="text-muted small">{{ $act->created_at->format('d M Y, h:i:s A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-list-check"></i></span>
                                <div class="fw-semibold text-dark">No Activity Log Entries</div>
                                <div class="text-muted small">Document uploads, edits, and downloads will be logged here.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($activities, 'hasPages') && $activities->hasPages())
            <div class="card-footer bg-transparent border-top d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3">
                <div class="small text-muted">
                    Showing {{ $activities->firstItem() }} to {{ $activities->lastItem() }} of {{ $activities->total() }} entries
                </div>
                <div>
                    {{ $activities->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
