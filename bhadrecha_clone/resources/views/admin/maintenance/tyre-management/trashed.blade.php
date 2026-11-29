@extends('admin.layouts.app')

@section('content')
@php
    $totalTrashed = method_exists($tyres, 'total') ? $tyres->total() : $tyres->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-trash"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Recycle Bin — Tyre Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.tyre-management.index') }}">Tyre Management</a></li>
                            <li class="breadcrumb-item active">Recycle Bin</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.tyre-management.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Deleted Tyre Records Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-trash-alt me-1 text-danger"></i>Deleted Tyre Records</h6>
            <span class="badge bg-label-danger fw-semibold">{{ $totalTrashed }} Deleted</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Vehicle</th>
                        <th>Position</th>
                        <th>Brand</th>
                        <th>Serial #</th>
                        <th>Deleted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tyres as $tyre)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <form method="POST" action="{{ route('admin.maintenance.tyre-management.restore', $tyre->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-pay" title="Restore"><i class="bx bx-refresh"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.maintenance.tyre-management.force-delete', $tyre->id) }}" class="d-inline" onsubmit="return confirm('Permanently delete this record? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete Permanently"><i class="bx bx-trash"></i></button>
                                </form>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $tyre->vehicle?->vehicle_number ?? 'N/A' }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $tyre->tyre_position }}</td>
                        <td>{{ $tyre->tyre_brand }}</td>
                        <td class="text-muted">{{ $tyre->serial_number ?? '-' }}</td>
                        <td class="text-nowrap text-muted">{{ $tyre->deleted_at->format('d-m-Y h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bx bx-trash inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No deleted records</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($tyres, 'links') && $tyres->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $tyres->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
