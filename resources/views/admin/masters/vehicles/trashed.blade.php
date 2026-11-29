@extends('admin.layouts.app')

@section('content')
@php
    $totalTrashed = method_exists($vehicles, 'total') ? $vehicles->total() : $vehicles->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-trash"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Recycle Bin — Vehicles</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.vehicles.index') }}">Vehicles</a></li>
                            <li class="breadcrumb-item active">Recycle Bin</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.vehicles.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
                <a href="{{ route('admin.masters.vehicles.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Vehicle
                </a>
            </div>
        </div>
    </div>

    {{-- Deleted Vehicles Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-trash-alt me-1 text-danger"></i>Deleted Vehicles</h6>
            <span class="badge bg-label-danger fw-semibold">{{ $totalTrashed }} Deleted</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Vehicle No</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Owner</th>
                        <th>Insurance</th>
                        <th class="text-nowrap">Deleted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $index => $vehicle)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ $vehicles->firstItem() + $index }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="btn btn-tbl-action btn-tbl-pay" onclick="handleRestore({{ $vehicle->id }}, '{{ $vehicle->vehicle_number }}')" title="Restore"><i class="bx bx-revision"></i></button>
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleForceDelete({{ $vehicle->id }}, '{{ $vehicle->vehicle_number }}')" title="Permanently Delete"><i class="bx bx-trash"></i></button>
                            </div>
                        </td>
                        <td class="text-nowrap"><span class="billing-lr-pill">{{ $vehicle->vehicle_number }}</span></td>
                        <td class="text-nowrap">{{ $vehicle->vehicle_type ?? '-' }}</td>
                        <td class="text-nowrap fw-semibold text-dark">{{ $vehicle->capacity_tons }} Tons</td>
                        <td class="text-nowrap">{{ $vehicle->owner_name ?? '-' }}</td>
                        <td class="text-nowrap text-muted">{{ $vehicle->insurance_expiry ? date('d M Y', strtotime($vehicle->insurance_expiry)) : '-' }}</td>
                        <td class="text-nowrap text-muted">{{ $vehicle->deleted_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bx bx-trash inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No vehicles in recycle bin</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($vehicles->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $vehicles->links() }}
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
        Swal.fire({ title: 'Restore Vehicle?', text: "Restore '" + name + "'?", icon: 'question', showCancelButton: true, confirmButtonColor: '#28a745', cancelButtonColor: '#3085d6', confirmButtonText: 'Yes, restore it!' }).then((result) => {
            if (result.isConfirmed) { const form = document.getElementById('restore-form'); form.action = "{{ url('admin/masters/vehicles') }}/" + id + "/restore"; form.submit(); }
        })
    }

    function handleForceDelete(id, name) {
        Swal.fire({ title: 'Permanently Delete?', text: "This will permanently delete '" + name + "'!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Yes, delete it!' }).then((result) => {
            if (result.isConfirmed) { const form = document.getElementById('force-delete-form'); form.action = "{{ url('admin/masters/vehicles') }}/" + id + "/force-delete"; form.submit(); }
        })
    }
</script>
@endsection
