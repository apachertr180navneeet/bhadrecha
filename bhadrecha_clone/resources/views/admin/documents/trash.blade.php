@extends('admin.layouts.app')

@section('content')
@php
    $totalTrashed = method_exists($trashedDocuments, 'total') ? $trashedDocuments->total() : $trashedDocuments->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-trash"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Document Trash Bin</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.documents.index') }}">Documents</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Trash Bin</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.documents.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back to Active Documents
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Trashed Documents</div>
                    <div class="kpi-value">{{ $totalTrashed }}</div>
                    <div class="kpi-sub">Awaiting restore or removal</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-trash"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Shown on Page</div>
                    <div class="kpi-value">{{ $trashedDocuments->count() }}</div>
                    <div class="kpi-sub">Current page records</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-file"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Retention Control</div>
                    <div class="kpi-value">{{ auth()->user()->isSuperAdmin() ? 'Full' : 'Restore' }}</div>
                    <div class="kpi-sub">{{ auth()->user()->isSuperAdmin() ? 'Can restore or purge permanently' : 'Can restore trashed documents' }}</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-shield-quarter"></i></span>
            </div>
        </div>
    </div>

    {{-- Trashed Documents Table Card --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-archive text-primary"></i>
                <h6 class="mb-0 fw-semibold">Trashed Documents</h6>
                <span class="badge bg-label-danger">{{ $totalTrashed }}</span>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table mb-0">
                <thead>
                    <tr>
                        <th class="text-center" width="120">Actions</th>
                        <th>Doc Number</th>
                        <th>Document Name</th>
                        <th>Category</th>
                        <th>File Size</th>
                        <th>Deleted Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trashedDocuments as $doc)
                        <tr>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <form action="{{ route('admin.documents.restore', $doc->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                                class="btn-tbl-action btn-tbl-view"
                                                title="Restore Document">
                                            <i class="bx bx-undo"></i>
                                        </button>
                                    </form>

                                    @if(auth()->user()->isSuperAdmin())
                                        <form action="{{ route('admin.documents.force-delete', $doc->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('PERMANENT DELETE: This file will be destroyed forever. Proceed?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn-tbl-action btn-tbl-del"
                                                    title="Delete Permanently">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-danger">{{ $doc->document_number }}</span>
                            </td>
                            <td>
                                <span class="fw-medium text-dark">{{ $doc->name }}</span>
                            </td>
                            <td>
                                @if($doc->category?->name)
                                    <span class="badge bg-label-info">{{ $doc->category->name }}</span>
                                @else
                                    <span class="text-muted">&mdash;</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $doc->formatted_file_size }}</td>
                            <td class="text-muted">{{ $doc->deleted_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-trash"></i></span>
                                <div class="fw-semibold text-dark">Trash Bin Is Empty</div>
                                <div class="text-muted small mb-3">No deleted documents are currently in the trash.</div>
                                <a href="{{ route('admin.documents.index') }}" class="btn btn-erp-orange btn-sm">
                                    <i class="bx bx-arrow-back me-1"></i>Back to Active Documents
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($trashedDocuments, 'hasPages') && $trashedDocuments->hasPages())
            <div class="card-footer bg-transparent border-top d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3">
                <div class="small text-muted">
                    Showing {{ $trashedDocuments->firstItem() }} to {{ $trashedDocuments->lastItem() }} of {{ $trashedDocuments->total() }} trashed documents
                </div>
                <div>
                    {{ $trashedDocuments->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
