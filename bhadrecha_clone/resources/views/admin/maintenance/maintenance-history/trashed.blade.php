@extends('admin.layouts.app')

@section('content')
@php
    $totalTrashed = method_exists($histories, 'total') ? $histories->total() : $histories->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-trash"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Recycle Bin — Maintenance History</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.maintenance-history.index') }}">Maintenance History</a></li>
                            <li class="breadcrumb-item active">Recycle Bin</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.maintenance-history.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Deleted Maintenance Records Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-trash-alt me-1 text-danger"></i>Deleted Maintenance Records</h6>
            <span class="badge bg-label-danger fw-semibold">{{ $totalTrashed }} Deleted</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Vehicle</th>
                        <th>Service Type</th>
                        <th>Service Date</th>
                        <th>Deleted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $history)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <form method="POST" action="{{ route('admin.maintenance.maintenance-history.restore', $history->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-pay" title="Restore"><i class="bx bx-refresh"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.maintenance.maintenance-history.force-delete', $history->id) }}" class="d-inline" onsubmit="return confirm('Permanently delete this record? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete Permanently"><i class="bx bx-trash"></i></button>
                                </form>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $history->vehicle?->vehicle_number ?? 'N/A' }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $history->service_type }}</td>
                        <td class="text-nowrap">{{ $history->service_date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-nowrap text-muted">{{ $history->deleted_at->format('d-m-Y h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bx bx-trash inv-empty-icon"></i>
                            No deleted records
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($histories, 'links') && $histories->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $histories->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
