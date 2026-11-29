@extends('admin.layouts.app')

@section('title', 'Letterhead Documents')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-envelope-open"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Dynamic Letterheads</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Letterheads</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="billing-panel-count">{{ $letterheads->total() }} Document{{ $letterheads->total() === 1 ? '' : 's' }}</span>
                @can('create letterheads')
                <a href="{{ route('admin.letterheads.create') }}" class="btn btn-erp-orange">
                    <i class="bx bx-plus-circle me-1"></i> Create New Letterhead
                </a>
                @endcan
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-error me-1"></i> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Card -->
    <div class="fuel-filter-card mb-3">
        <div class="card-body py-2 px-3">
            <form action="{{ route('admin.letterheads.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Search Keywords</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Ref No, Recipient, Subject, Email..." value="{{ request('search') }}">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Company</label>
                    <select name="company_id" class="form-select form-select-sm">
                        <option value="">All Companies</option>
                        @foreach($companies as $comp)
                            <option value="{{ $comp->id }}" {{ request('company_id') == $comp->id ? 'selected' : '' }}>{{ $comp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">From Date</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">To Date</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                </div>
                <div class="col-lg-2 col-md-8 col-sm-12 d-flex gap-2">
                    <button type="submit" class="btn btn-filter-apply flex-grow-1">
                        <i class="bx bx-search me-1"></i> Search
                    </button>
                    <a href="{{ route('admin.letterheads.index') }}" class="btn btn-outline-secondary btn-filter-reset px-2" title="Reset Filters">
                        <i class="bx bx-refresh"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="fuel-tabs-card">
        <div class="card-body p-0">
            <div class="fuel-table-wrap">
                <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                    <thead>
                        <tr>
                            <th class="text-center th-actions-md">Actions</th>
                            <th>Ref No.</th>
                            <th>Date</th>
                            <th>Company</th>
                            <th>Recipient Details</th>
                            <th>Subject</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($letterheads as $lh)
                            <tr>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        @can('view letterheads')
                                        <a href="{{ route('admin.letterheads.pdf', $lh->id) }}" target="_blank" class="btn btn-tbl-action btn-tbl-view" title="View / Print PDF">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        <a href="{{ route('admin.letterheads.pdf', ['letterhead' => $lh->id, 'action' => 'download']) }}" class="btn btn-tbl-action btn-tbl-print" title="Download PDF">
                                            <i class="bx bx-download"></i>
                                        </a>
                                        @endcan

                                        @can('send letterheads mail')
                                        <button type="button" class="btn btn-tbl-action btn-tbl-pay btn-send-mail"
                                                data-id="{{ $lh->id }}"
                                                data-ref="{{ $lh->letter_no }}"
                                                data-email="{{ $lh->recipient_email }}"
                                                title="Send Mail to Recipient">
                                            <i class="bx bx-paper-plane"></i>
                                        </button>
                                        @endcan

                                        @can('edit letterheads')
                                        <a href="{{ route('admin.letterheads.edit', $lh->id) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit Letterhead">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>
                                        @endcan

                                        @can('delete letterheads')
                                        <form action="{{ route('admin.letterheads.destroy', $lh->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this letterhead?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete Letterhead">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                        @endcan
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.letterheads.pdf', $lh->id) }}" target="_blank" class="billing-lr-pill text-decoration-none" title="View PDF">
                                        {{ $lh->letter_no }}
                                    </a>
                                </td>
                                <td class="text-nowrap">
                                    <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($lh->letter_date)->format('d M, Y') }}</div>
                                    <div class="inv-sub-no"><i class="bx bx-time-five me-1"></i>{{ \Carbon\Carbon::parse($lh->created_at ?? $lh->letter_date)->format('h:i A') }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-label-info fw-semibold">
                                        <i class="bx bx-buildings me-1"></i>{{ $lh->company->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $lh->recipient_name }}</div>
                                    @if($lh->recipient_company)
                                        <div class="inv-sub-no">{{ $lh->recipient_company }}</div>
                                    @endif
                                    @if($lh->recipient_email)
                                        <div class="inv-sub-no text-primary"><i class="bx bx-envelope me-1"></i>{{ $lh->recipient_email }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="billing-party-cell fw-semibold text-dark" title="{{ $lh->subject }}">
                                        {{ $lh->subject }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bx bx-folder-open inv-empty-icon"></i>
                                    No letterhead records found. <a href="{{ route('admin.letterheads.create') }}">Create one now</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($letterheads->hasPages())
            <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
                {{ $letterheads->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Send Email Modal -->
<div class="modal fade" id="sendMailModal" tabindex="-1" role="dialog" aria-labelledby="sendMailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg erp-modal-content">
            <div class="modal-header erp-modal-header">
                <h5 class="modal-title text-white fw-bold erp-modal-title mb-0" id="sendMailModalLabel">
                    <i class="bx bx-paper-plane erp-sort-icon me-2"></i>Send Letterhead via Email
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="sendMailForm">
                @csrf
                <input type="hidden" id="modal_letterhead_id">
                <div class="modal-body erp-modal-body p-4">
                    <div class="erp-ledger-note mb-3">
                        Letterhead document <strong id="modal_ref_no"></strong> will be attached as a PDF and sent to the email address below.
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Recipient Email Address (Mail ID) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text erp-rupee-prefix"><i class="bx bx-envelope"></i></span>
                            <input type="email" id="modal_recipient_email" class="form-control" placeholder="Enter recipient email..." required>
                        </div>
                    </div>
                    <div id="mail_response_msg"></div>
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnSubmitMail" class="btn btn-erp-orange">
                        <i class="bx bx-paper-plane me-1"></i> Send Email Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
$(document).ready(function() {
    // Open Send Mail Modal
    $('.btn-send-mail').on('click', function() {
        var id = $(this).data('id');
        var ref = $(this).data('ref');
        var email = $(this).data('email');

        $('#modal_letterhead_id').val(id);
        $('#modal_ref_no').text('#' + ref);
        $('#modal_recipient_email').val(email || '');
        $('#mail_response_msg').html('');
        $('#sendMailModal').modal('show');
    });

    // Handle AJAX Email Sending
    $('#sendMailForm').on('submit', function(e) {
        e.preventDefault();

        var id = $('#modal_letterhead_id').val();
        var email = $('#modal_recipient_email').val();

        if (!email) {
            $('#mail_response_msg').html('<div class="alert alert-danger py-2 mt-2">Please enter a valid email address.</div>');
            return;
        }

        var btn = $('#btnSubmitMail');
        btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Sending Email...');
        $('#mail_response_msg').html('<div class="alert alert-info py-2 mt-2"><i class="bx bx-loader-alt bx-spin me-1"></i> Sending letterhead PDF to ' + email + '...</div>');

        $.ajax({
            url: "{{ url('admin/letterheads') }}/" + id + "/send-mail",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                email: email
            },
            dataType: "json",
            success: function(response) {
                btn.prop('disabled', false).html('<i class="bx bx-paper-plane me-1"></i> Send Email Now');
                if (response.success) {
                    $('#mail_response_msg').html('<div class="alert alert-success py-2 mt-2"><i class="bx bx-check-circle me-1"></i> ' + response.message + '</div>');
                    setTimeout(function() {
                        $('#sendMailModal').modal('hide');
                        location.reload();
                    }, 1500);
                } else {
                    $('#mail_response_msg').html('<div class="alert alert-danger py-2 mt-2">' + response.message + '</div>');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="bx bx-paper-plane me-1"></i> Send Email Now');
                var errMsg = 'An error occurred while sending email.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                $('#mail_response_msg').html('<div class="alert alert-danger py-2 mt-2"><i class="bx bx-error me-1"></i> ' + errMsg + '</div>');
            }
        });
    });
});
</script>
@endsection
