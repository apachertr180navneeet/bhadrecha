@extends('admin.layouts.app')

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
