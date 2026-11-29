@extends('admin.layouts.app')

@section('content')
@php
    $totalTrashed = method_exists($consignees, 'total') ? $consignees->total() : $consignees->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-trash"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Recycle Bin — Consignees</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.consignees.index') }}">Consignees</a></li>
                            <li class="breadcrumb-item active">Recycle Bin</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.consignees.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
                <a href="{{ route('admin.masters.consignees.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Consignee
                </a>
            </div>
        </div>
    </div>

    {{-- Deleted Consignees Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-trash-alt me-1 text-danger"></i>Deleted Consignees</h6>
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
                        <th>Email</th>
                        <th>GSTIN</th>
                        <th>City</th>
                        @if(auth()->user()->isSuperAdmin())
                        <th>Company</th>
                        <th>Branch</th>
                        @endif
                        <th class="text-nowrap">Deleted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($consignees as $index => $consignee)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ $consignees->firstItem() + $index }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="btn btn-tbl-action btn-tbl-pay" onclick="handleRestore({{ $consignee->id }}, '{{ $consignee->name }}')" title="Restore"><i class="bx bx-revision"></i></button>
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleForceDelete({{ $consignee->id }}, '{{ $consignee->name }}')" title="Permanently Delete"><i class="bx bx-trash"></i></button>
                            </div>
                        </td>
                        <td class="text-nowrap fw-bold text-dark">{{ $consignee->name }}</td>
                        <td class="text-nowrap">{{ $consignee->phone }}</td>
                        <td class="text-muted text-nowrap">{{ $consignee->email ?? '-' }}</td>
                        <td class="text-muted text-nowrap font-monospace small">{{ $consignee->gstin ?? '-' }}</td>
                        <td class="text-nowrap">{{ $consignee->city ?? '-' }}</td>
                        @if(auth()->user()->isSuperAdmin())
                        <td class="text-muted text-nowrap">{{ $consignee->company->name ?? '-' }}</td>
                        <td class="text-muted text-nowrap">{{ $consignee->branch->name ?? '-' }}</td>
                        @endif
                        <td class="text-nowrap text-muted">{{ $consignee->deleted_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperAdmin() ? 10 : 8 }}" class="text-center py-5 text-muted">
                            <i class="bx bx-trash inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No consignees in recycle bin</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($consignees->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $consignees->links() }}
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
        Swal.fire({
            title: 'Restore Consignee?',
            text: "Are you sure you want to restore '" + name + "'?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#696cff',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, restore it!'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('restore-form');
                form.action = "{{ url('admin/masters/consignees') }}/" + id + "/restore";
                form.submit();
            }
        })
    }

    function handleForceDelete(id, name) {
        Swal.fire({
            title: 'Permanently Delete?',
            text: "This will permanently delete '" + name + "'!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, permanently delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('force-delete-form');
                form.action = "{{ url('admin/masters/consignees') }}/" + id + "/force-delete";
                form.submit();
            }
        })
    }
</script>
@endsection
