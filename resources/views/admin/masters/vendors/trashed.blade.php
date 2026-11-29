@extends('admin.layouts.app')

@section('content')
@php
    $totalTrashed = method_exists($vendors, 'total') ? $vendors->total() : $vendors->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-trash"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Recycle Bin — Vendors</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.vendors.index') }}">Vendors</a></li>
                            <li class="breadcrumb-item active">Recycle Bin</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.vendors.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible mb-3" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    {{-- Deleted Vendors Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-trash-alt me-1 text-danger"></i>Deleted Vendors</h6>
            <span class="badge bg-label-danger fw-semibold">{{ $totalTrashed }} Deleted</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>GSTIN</th>
                        <th class="text-nowrap">Deleted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vendors as $index => $vendor)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ $vendors->firstItem() + $index }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <form method="POST" action="{{ route('admin.masters.vendors.restore', $vendor->id) }}" class="d-inline" onsubmit="return confirm('Restore this vendor?')">
                                    @csrf
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-pay" title="Restore"><i class="bx bx-revision"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.masters.vendors.force-delete', $vendor->id) }}" class="d-inline" onsubmit="return confirm('Permanently delete this vendor? This cannot be undone.')">
                                    @csrf
                                    <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Permanently Delete"><i class="bx bx-trash"></i></button>
                                </form>
                            </div>
                        </td>
                        <td class="text-nowrap fw-bold text-dark">{{ $vendor->name }}</td>
                        <td class="text-nowrap">{{ $vendor->phone ?? '-' }}</td>
                        <td class="text-muted text-nowrap font-monospace small">{{ $vendor->gstin ?? '-' }}</td>
                        <td class="text-nowrap text-muted">{{ $vendor->deleted_at->format('d-m-Y h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bx bx-trash inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">Recycle bin is empty</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($vendors, 'hasPages') && $vendors->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $vendors->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
