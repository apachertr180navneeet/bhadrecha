@extends('admin.layouts.app')

@section('content')
@php
    $totalTrashed = method_exists($fuelCompanies, 'total') ? $fuelCompanies->total() : $fuelCompanies->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-trash"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Recycle Bin — Fuel Companies</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.fuel-companies.index') }}">Fuel Companies</a></li>
                            <li class="breadcrumb-item active">Recycle Bin</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.fuel-companies.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
                <a href="{{ route('admin.masters.fuel-companies.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Fuel Company
                </a>
            </div>
        </div>
    </div>

    {{-- Deleted Fuel Companies Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-trash-alt me-1 text-danger"></i>Deleted Fuel Companies</h6>
            <span class="badge bg-label-danger fw-semibold">{{ $totalTrashed }} Deleted</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Fuel Company</th>
                        <th class="text-nowrap">Status</th>
                        <th class="text-nowrap">Deleted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fuelCompanies as $index => $fuelCompany)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ $fuelCompanies->firstItem() + $index }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="btn btn-tbl-action btn-tbl-pay" onclick="handleRestore({{ $fuelCompany->id }}, '{{ $fuelCompany->name }}')" title="Restore"><i class="bx bx-revision"></i></button>
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleForceDelete({{ $fuelCompany->id }}, '{{ $fuelCompany->name }}')" title="Permanently Delete"><i class="bx bx-trash"></i></button>
                            </div>
                        </td>
                        <td class="text-nowrap fw-bold text-dark">{{ $fuelCompany->name }}</td>
                        <td class="text-nowrap">
                            @if($fuelCompany->status)
                                <span class="badge bg-label-{{ $fuelCompany->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($fuelCompany->status) }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-nowrap text-muted">{{ $fuelCompany->deleted_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bx bx-trash inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No fuel companies in recycle bin</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($fuelCompanies->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $fuelCompanies->links() }}
        </div>
        @endif
    </div>
</div>

<form id="force-delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>
<form id="restore-form" method="POST" class="d-none">@csrf @method('PUT')</form>
@endsection

@section('script')
<script>
    function handleRestore(id, name) {
        Swal.fire({ title: 'Restore Fuel Company?', text: "Are you sure you want to restore '" + name + "'?", icon: 'question', showCancelButton: true, confirmButtonColor: '#696cff', cancelButtonColor: '#3085d6', confirmButtonText: 'Yes, restore it!' }).then((result) => {
            if (result.isConfirmed) { const form = document.getElementById('restore-form'); form.action = "{{ url('admin/masters/fuel-companies') }}/" + id + "/restore"; form.submit(); }
        })
    }

    function handleForceDelete(id, name) {
        Swal.fire({ title: 'Permanently Delete?', text: "This will permanently delete '" + name + "'!", icon: 'error', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Yes, permanently delete!' }).then((result) => {
            if (result.isConfirmed) { const form = document.getElementById('force-delete-form'); form.action = "{{ url('admin/masters/fuel-companies') }}/" + id + "/force-delete"; form.submit(); }
        })
    }
</script>
@endsection
