@extends('admin.layouts.app')

@section('content')
@php
    $totalTrashed = method_exists($parts, 'total') ? $parts->total() : $parts->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-trash"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Recycle Bin — Spare Parts</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.spare-part.index') }}">Spare Parts</a></li>
                            <li class="breadcrumb-item active">Recycle Bin</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.spare-part.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Deleted Spare Parts Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-trash-alt me-1 text-danger"></i>Deleted Spare Parts</h6>
            <span class="badge bg-label-danger fw-semibold">{{ $totalTrashed }} Deleted</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Action</th>
                        <th>Part Name</th>
                        <th>Part No.</th>
                        <th>Vehicle</th>
                        <th class="text-end">Stock</th>
                        <th>Supplier</th>
                        <th>Deleted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parts as $part)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <form method="POST" action="{{ route('admin.maintenance.spare-part.restore', $part->id) }}" class="d-inline" onsubmit="return confirm('Restore this part?')">
                                    @csrf
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-pay" title="Restore"><i class="bx bx-revision"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.maintenance.spare-part.force-delete', $part->id) }}" class="d-inline" onsubmit="return confirm('Permanently delete this part? This cannot be undone.')">
                                    @csrf
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Permanently Delete"><i class="bx bx-trash"></i></button>
                                </form>
                            </div>
                        </td>
                        <td class="fw-semibold text-dark">{{ $part->name }}</td>
                        <td class="text-muted text-nowrap">{{ $part->part_number ?? '-' }}</td>
                        <td class="text-nowrap">
                            @if($part->vehicle?->vehicle_number)
                                <span class="billing-lr-pill">{{ $part->vehicle->vehicle_number }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end fw-semibold text-nowrap">{{ $part->quantity }}</td>
                        <td class="text-muted">{{ $part->supplier?->name ?? '-' }}</td>
                        <td class="text-nowrap text-muted">{{ $part->deleted_at->format('d-m-Y h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bx bx-trash inv-empty-icon"></i>
                            Recycle bin is empty
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($parts, 'links') && $parts->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $parts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
