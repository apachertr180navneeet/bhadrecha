@extends('admin.layouts.app')

@section('style')
<style>
    .trash-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        margin-bottom: 1.15rem;
    }
    .trash-page-title {
        font-size: 1.22rem;
        font-weight: 700;
        color: #062E39;
        margin: 0 0 0.2rem;
        letter-spacing: -0.02em;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .trash-page-title i {
        color: #FD5523;
        font-size: 1.35rem;
    }
    .trash-breadcrumb {
        font-size: 0.78rem;
        color: #64748B;
        margin: 0;
        padding: 0;
        background: transparent;
    }
    .trash-breadcrumb a {
        color: #062E39 !important;
        font-weight: 600;
        text-decoration: none;
    }
    .trash-breadcrumb a:hover {
        color: #FD5523 !important;
    }
    .btn-erp-back {
        height: 36px;
        padding: 0 0.95rem;
        border-radius: 8px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: #062E39 !important;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        text-decoration: none !important;
        box-shadow: 0 1px 3px rgba(6, 46, 57, 0.05);
        transition: all 0.16s ease;
    }
    .btn-erp-back:hover {
        background: #062E39;
        border-color: #062E39;
        color: #FFFFFF !important;
    }

    .erp-trash-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: visible;
        box-shadow: 0 2px 10px rgba(6, 46, 57, 0.04);
    }
    .erp-card-head-dark {
        background:
            radial-gradient(circle at 90% 20%, rgba(253, 85, 35, 0.22) 0%, transparent 45%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        padding: 0.9rem 1.2rem;
        border-radius: 11px 11px 0 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        border-bottom: 2px solid rgba(253, 85, 35, 0.45);
    }
    .erp-card-head-dark h6 {
        color: #FFFFFF;
        margin: 0;
        font-size: 0.9rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }
    .erp-card-head-dark h6 i {
        color: #FF784E;
        font-size: 1.1rem;
    }
    .erp-count-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.22rem 0.7rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #FFFFFF;
        font-size: 0.73rem;
        font-weight: 600;
    }

    .erp-trash-table {
        margin: 0 !important;
        font-size: 0.8rem;
    }
    .erp-trash-table thead th {
        background: #F8FAFC !important;
        color: #475569 !important;
        font-size: 0.69rem !important;
        font-weight: 800 !important;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 0.72rem 0.85rem !important;
        border-bottom: 1px solid #E2E8F0 !important;
        white-space: nowrap;
    }
    .erp-trash-table tbody td {
        padding: 0.68rem 0.85rem !important;
        border-bottom: 1px solid #F1F5F9 !important;
        vertical-align: middle;
        color: #334155;
    }
    .erp-trash-table tbody tr:hover {
        background-color: #F8FAFC !important;
    }
    .erp-row-action-btn {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #062E39;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 !important;
        transition: all 0.14s ease;
    }
    .erp-row-action-btn:hover {
        background: #062E39;
        border-color: #062E39;
        color: #FFFFFF;
    }

    /* Pagination Footer */
    .erp-pagination-bar {
        background: #F8FAFC;
        border-top: 1px solid #E2E8F0;
        border-radius: 0 0 11px 11px;
        padding: 0.75rem 1.15rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .erp-page-info {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.79rem;
        color: #64748B;
        font-weight: 500;
    }
    .erp-page-info strong {
        color: #062E39;
        font-weight: 700;
    }
    .erp-pagination-bar nav p.small.text-muted,
    .erp-pagination-bar nav > div:first-child {
        display: none !important;
    }
    .erp-pagination-bar .pagination {
        margin: 0 !important;
        gap: 5px;
    }
    .erp-pagination-bar .page-item .page-link {
        min-width: 34px;
        height: 34px;
        padding: 0 0.65rem;
        border-radius: 8px !important;
        border: 1px solid #E2E8F0 !important;
        background: #FFFFFF !important;
        color: #334155 !important;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s ease;
    }
    .erp-pagination-bar .page-item:not(.active):not(.disabled) .page-link:hover {
        background: #062E39 !important;
        border-color: #062E39 !important;
        color: #FFFFFF !important;
    }
    .erp-pagination-bar .page-item.active .page-link {
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%) !important;
        border-color: #FD5523 !important;
        color: #FFFFFF !important;
        box-shadow: 0 3px 10px rgba(253, 85, 35, 0.3) !important;
    }
    .erp-pagination-bar .page-item.disabled .page-link {
        background: #F1F5F9 !important;
        color: #94A3B8 !important;
        opacity: 0.7;
    }
</style>
@endsection

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="trash-page-header">
        <div>
            <h4 class="trash-page-title">
                <i class="bx bx-trash"></i>
                <span>Bilties Recycle Bin</span>
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb trash-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Transport</li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.transport.bulties.index') }}">Bilties</a></li>
                    <li class="breadcrumb-item active">Recycle Bin</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.transport.bulties.index') }}" class="btn-erp-back">
                <i class="bx bx-arrow-back"></i>
                <span>Back to List</span>
            </a>
        </div>
    </div>

    <div class="erp-trash-card">
        <div class="erp-card-head-dark">
            <h6><i class="bx bx-archive"></i> Deleted &amp; Rejected Bilties</h6>
            <span class="erp-count-pill">{{ $bulties->total() }} {{ \Illuminate\Support\Str::plural('Record', $bulties->total()) }}</span>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table table-hover erp-trash-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th class="text-nowrap" style="width: 60px;">Actions</th>
                        <th>LR No</th>
                        <th>Consignor</th>
                        <th>Consignee</th>
                        <th>From → To</th>
                        <th class="text-end">Amount</th>
                        <th class="text-nowrap">Deleted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bulties as $index => $bulty)
                    <tr>
                        <td class="text-nowrap text-muted fw-semibold">{{ $bulties->firstItem() + $index }}</td>
                        <td class="text-nowrap">
                            @canany(['restore bulties', 'force delete bulties'])
                            <div class="dropdown">
                                <button type="button" class="btn erp-row-action-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport"><i class="bx bx-dots-vertical-rounded"></i></button>
                                <div class="dropdown-menu">
                                    @can('restore bulties')
                                    <button type="button" class="dropdown-item" onclick="handleRestore({{ $bulty->id }}, '{{ $bulty->lr_no }}')"><i class="bx bx-reset me-1 text-success"></i> Restore</button>
                                    @endcan
                                    @can('force delete bulties')
                                    <button type="button" class="dropdown-item text-danger" onclick="handleForceDelete({{ $bulty->id }}, '{{ $bulty->lr_no }}')"><i class="bx bx-trash me-1"></i> Permanently Delete</button>
                                    @endcan
                                </div>
                            </div>
                            @endcanany
                        </td>
                        <td>
                            <span class="badge bg-label-danger fw-bold">{{ $bulty->lr_no }}</span>
                        </td>
                        <td>{{ $bulty->consignor->name ?? '-' }}</td>
                        <td>{{ $bulty->consignee->name ?? '-' }}</td>
                        <td>{{ $bulty->originCity->name ?? '-' }} <i class="bx bx-right-arrow-alt mx-1" style="color: #FD5523;"></i> {{ $bulty->destinationCity->name ?? '-' }}</td>
                        <td class="text-end fw-bold" style="color: #062E39;">₹{{ number_format($bulty->total_amount, 2) }}</td>
                        <td class="text-nowrap text-muted">{{ $bulty->deleted_at->format('d M Y, h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: rgba(6, 46, 57, 0.07); color: #062E39;">
                                <i class="bx bx-check-circle fs-3"></i>
                            </div>
                            <div class="fw-bold" style="color: #062E39;">Recycle Bin is Empty</div>
                            <p class="text-muted small mb-0">No deleted or rejected bilties found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bulties->hasPages())
        <div class="erp-pagination-bar">
            <span class="erp-page-info">
                <i class="bx bx-list-ul" style="color: #FD5523;"></i>
                <span>Showing <strong>{{ $bulties->firstItem() ?? 0 }}</strong>–<strong>{{ $bulties->lastItem() ?? 0 }}</strong> of <strong>{{ $bulties->total() }}</strong> records</span>
            </span>
            <div>
                {{ $bulties->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<form id="restore-form" method="POST" style="display: none;">@csrf @method('PUT')</form>
<form id="force-delete-form" method="POST" style="display: none;">@csrf @method('DELETE')</form>
@endsection

@section('script')
<script>
    function handleRestore(id, lrNo) {
        Swal.fire({
            title: 'Restore Bilty?',
            text: "Are you sure you want to restore Bilty '" + lrNo + "'?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#062E39',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, restore it!',
            cancelButtonText: 'Cancel',
            customClass: { confirmButton: 'btn btn-primary me-3', cancelButton: 'btn btn-secondary' },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('restore-form');
                form.action = "{{ url('admin/transport/bulties') }}/" + id + "/restore";
                form.submit();
            }
        })
    }

    function handleForceDelete(id, lrNo) {
        Swal.fire({
            title: 'Permanently Delete?',
            text: "This will permanently delete Bilty '" + lrNo + "'!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, permanently delete!',
            cancelButtonText: 'Cancel',
            customClass: { confirmButton: 'btn btn-danger me-3', cancelButton: 'btn btn-secondary' },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('force-delete-form');
                form.action = "{{ url('admin/transport/bulties') }}/" + id + "/force-delete";
                form.submit();
            }
        })
    }
</script>
@endsection
