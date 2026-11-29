@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-receipt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">All Invoices</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.transport.billing') }}">Transport</a></li>
                            <li class="breadcrumb-item active">All Invoices</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="billing-panel-count">{{ $invoices->total() }} Invoice{{ $invoices->total() === 1 ? '' : 's' }}</span>
                <a href="{{ route('admin.transport.billing') }}" class="btn btn-erp-orange">
                    <i class="bx bx-plus me-1"></i> New Invoice
                </a>
            </div>
        </div>
    </div>

    <!-- Invoices Table Card -->
    <div class="fuel-tabs-card">
        <div class="card-body p-0">
            <div class="fuel-table-wrap">
                <table class="table table-hover align-middle fuel-table billing-create-table mb-0" id="invoiceTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th class="text-center th-actions-sm">Actions</th>
                            <th>Invoice No</th>
                            <th>Date</th>
                            <th>Consignor</th>
                            <th>Route</th>
                            <th class="text-end">Freight</th>
                            <th class="text-end">GST</th>
                            <th class="text-end">Other</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">LRs</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $index => $inv)
                            <tr id="invoice-row-{{ $inv->id }}">
                                <td class="text-muted small">{{ $invoices->firstItem() + $index }}</td>
                                {{-- ── Action Buttons ── --}}
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('admin.transport.billing.create', ['ids' => $inv->bulties->pluck('id')->join(',')]) }}"
                                           class="btn btn-tbl-action btn-tbl-view"
                                           title="View / Edit Invoice">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        <a href="{{ route('admin.transport.billing.invoices.print', $inv->id) }}"
                                           target="_blank"
                                           class="btn btn-tbl-action btn-tbl-print"
                                           title="Print Invoice">
                                            <i class="bx bx-printer"></i>
                                        </a>
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <span class="billing-lr-pill">{{ $inv->bill_number ?? $inv->invoice_no }}</span>
                                    <small class="d-block inv-sub-no mt-1">{{ $inv->invoice_no }}</small>
                                </td>
                                <td class="text-muted text-nowrap">
                                    {{ $inv->invoice_date?->format('d M Y') ?? $inv->created_at->format('d M Y') }}
                                </td>
                                <td class="billing-party-cell" title="{{ $inv->consignor_name ?? '-' }}">{{ $inv->consignor_name ?? '-' }}</td>
                                <td class="text-nowrap">
                                    {{ $inv->from_city_name ?? '-' }}
                                    <span class="billing-route-arrow"><i class="bx bx-chevron-right bx-xs"></i></span>
                                    {{ $inv->to_city_name ?? '-' }}
                                </td>
                                <td class="text-end">₹{{ number_format($inv->total_freight, 2) }}</td>
                                <td class="text-end">₹{{ number_format($inv->total_gst, 2) }}</td>
                                <td class="text-end">₹{{ number_format($inv->total_other, 2) }}</td>
                                <td class="text-end fw-bold erp-pump-name">₹{{ number_format($inv->total_amount, 2) }}</td>
                                <td class="text-center">
                                    <span class="badge bg-label-secondary">{{ $inv->bulties->count() }} LR</span>
                                </td>

                                {{-- ── Status Change Dropdown ── --}}
                                <td class="text-center" id="status-cell-{{ $inv->id }}">
                                    @php
                                        $status = $inv->status ?? 'pending';
                                        $statusCfg = [
                                            'pending'   => ['label' => 'Pending',   'btnCls' => 'sdr-btn-warning',  'icon' => 'bx-time-five'],
                                            'paid'      => ['label' => 'Paid',      'btnCls' => 'sdr-btn-success',  'icon' => 'bx-check-circle'],
                                            'cancelled' => ['label' => 'Cancelled', 'btnCls' => 'sdr-btn-danger',   'icon' => 'bx-x-circle'],
                                        ];
                                        $sc = $statusCfg[$status] ?? $statusCfg['pending'];
                                    @endphp
                                    <button type="button"
                                            class="sdr-trigger {{ $sc['btnCls'] }}"
                                            data-invoice-id="{{ $inv->id }}"
                                            data-current="{{ $status }}">
                                        <i class="bx {{ $sc['icon'] }}"></i>
                                        <span class="sdr-label">{{ $sc['label'] }}</span>
                                        <i class="bx bx-chevron-down sdr-arrow"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted py-5">
                                    <i class="bx bx-receipt inv-empty-icon"></i>
                                    No invoices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="px-3 py-2 border-top bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted fw-semibold">{{ $invoices->total() }} invoice(s) total</small>
            {{ $invoices->links() }}
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(function () {

    /* ── Config ─────────────────────────────────────────────── */
    var statusCfg = {
        pending:   { label: 'Pending',   btnCls: 'sdr-btn-warning', icon: 'bx-time-five',    dot: '#fd7e14' },
        paid:      { label: 'Paid',      btnCls: 'sdr-btn-success', icon: 'bx-check-circle', dot: '#28a745' },
        cancelled: { label: 'Cancelled', btnCls: 'sdr-btn-danger',  icon: 'bx-x-circle',     dot: '#dc3545' },
    };
    var allBtnCls = 'sdr-btn-warning sdr-btn-success sdr-btn-danger';

    /* ── Build the shared floating menu (once) ───────────────── */
    var $menu = $([
        '<div id="sdrMenu">',
          '<a class="sdr-item" data-status="pending">',
            '<span class="sdr-dot" style="background:#fd7e14"></span>Pending',
            '<i class="bx bx-check sdr-check" style="color:#fd7e14;display:none"></i>',
          '</a>',
          '<a class="sdr-item" data-status="paid">',
            '<span class="sdr-dot" style="background:#28a745"></span>Paid',
            '<i class="bx bx-check sdr-check" style="color:#28a745;display:none"></i>',
          '</a>',
          '<hr class="sdr-divider">',
          '<a class="sdr-item" data-status="cancelled">',
            '<span class="sdr-dot" style="background:#dc3545"></span>Cancelled',
            '<i class="bx bx-check sdr-check" style="color:#dc3545;display:none"></i>',
          '</a>',
        '</div>'
    ].join('')).appendTo('body');

    var $activeTrigger = null;

    /* ── Open menu on trigger click ──────────────────────────── */
    $(document).on('click', '.sdr-trigger', function (e) {
        e.stopPropagation();
        var $btn = $(this);

        /* Toggle: close if same button clicked again */
        if ($activeTrigger && $activeTrigger[0] === $btn[0] && $menu.is(':visible')) {
            closeMenu();
            return;
        }

        $activeTrigger = $btn;
        var current    = $btn.data('current');

        /* Mark current active item */
        $menu.find('.sdr-item').each(function () {
            var s = $(this).data('status');
            $(this).toggleClass('sdr-active', s === current);
            $(this).find('.sdr-check').toggle(s === current);
        });

        /* Position using getBoundingClientRect (viewport coords) */
        var rect  = $btn[0].getBoundingClientRect();
        var mW    = 155;
        var left  = rect.right - mW;            /* right-align to button */
        if (left < 4) left = 4;

        $menu.css({
            top:  rect.bottom + 4 + 'px',
            left: left + 'px',
        }).show();
    });

    /* ── Close menu on outside click ────────────────────────── */
    $(document).on('click', function () { closeMenu(); });
    $menu.on('click', function (e) { e.stopPropagation(); });

    function closeMenu() {
        $menu.hide();
        $activeTrigger = null;
    }

    /* ── Status option selected ──────────────────────────────── */
    $menu.on('click', '.sdr-item', function (e) {
        e.preventDefault();
        var newStatus  = $(this).data('status');
        var $btn       = $activeTrigger;
        if (!$btn) return;

        var invoiceId  = $btn.data('invoice-id');
        var current    = $btn.data('current');

        closeMenu();

        /* Skip if same */
        if (current === newStatus) return;

        /* Loading state */
        $btn.addClass('sdr-loading');

        var $cell = $('#status-cell-' + invoiceId);
        var $row  = $('#invoice-row-'  + invoiceId);

        $.ajax({
            url:         '{{ route("admin.transport.billing.invoices.status", "__ID__") }}'.replace('__ID__', invoiceId),
            method:      'PATCH',
            contentType: 'application/json',
            data:        JSON.stringify({ status: newStatus }),
            headers:     { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            success: function (data) {
                $btn.removeClass('sdr-loading');
                if (data.success) {
                    var cfg = statusCfg[data.status] || statusCfg['pending'];

                    /* Update button appearance */
                    $btn.removeClass(allBtnCls).addClass(cfg.btnCls);
                    $btn.find('.bx').first().attr('class', 'bx ' + cfg.icon);
                    $btn.find('.sdr-label').text(cfg.label);
                    $btn.data('current', data.status);

                    /* Flash row */
                    $row.addClass('row-status-flash');
                    setTimeout(function () { $row.removeClass('row-status-flash'); }, 700);

                    /* Toast */
                    Swal.fire({
                        toast: true, position: 'top-end',
                        icon: 'success', title: data.message,
                        showConfirmButton: false,
                        timer: 2000, timerProgressBar: true,
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Could not update status.', confirmButtonColor: '#fd5523' });
                }
            },
            error: function (xhr) {
                $btn.removeClass('sdr-loading');
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Server error.';
                Swal.fire({ icon: 'error', title: 'Error', text: msg, confirmButtonColor: '#fd5523' });
            }
        });
    });

    /* ── Reposition menu on scroll / resize ─────────────────── */
    $(window).on('scroll resize', function () {
        if ($activeTrigger && $menu.is(':visible')) {
            var rect = $activeTrigger[0].getBoundingClientRect();
            var mW   = 155;
            var left = rect.right - mW;
            if (left < 4) left = 4;
            $menu.css({ top: rect.bottom + 4 + 'px', left: left + 'px' });
        }
    });

});
</script>
@endsection