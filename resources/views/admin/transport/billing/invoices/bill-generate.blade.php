@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-receipt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Bill Generate: {{ $invoice->invoice_no }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.transport.invoices.index') }}">Invoice History</a></li>
                            <li class="breadcrumb-item active">Bill Generate</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.transport.invoices.index') }}" class="btn btn-erp-glass-back">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
                <a href="{{ route('admin.reports.sales-ledger', ['bill_number' => $invoice->bill_number ?: $invoice->invoice_no]) }}#sales-ledger" class="btn btn-erp-glass-back">
                    <i class="bx bx-book-open me-1"></i> Sales Ledger
                </a>
                <a href="{{ route('admin.transport.invoices.toll-print', $invoice->id) }}" class="btn btn-erp-orange" target="_blank">
                    <i class="bx bx-printer me-1"></i> Toll Print View
                </a>
            </div>
        </div>
    </div>

    <!-- Summary KPI Strip -->
    <div class="row g-2 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Invoice Total</div>
                        <div class="kpi-val">₹{{ number_format($invoice->total_amount, 2) }}</div>
                        <p class="kpi-sub">{{ $invoice->no_of_lrs ?? $invoice->bulties->count() }} LR(s) · {{ $invoice->invoice_date->format('d M Y') }}</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-orange"><i class="bx bx-rupee"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Freight</div>
                        <div class="kpi-val kpi-val-emerald">₹{{ number_format($invoice->total_freight, 2) }}</div>
                        <p class="kpi-sub">Invoice {{ $invoice->invoice_no }}</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-package"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total GST</div>
                        <div class="kpi-val kpi-val-amber">₹{{ number_format($invoice->total_gst, 2) }}</div>
                        <p class="kpi-sub">{{ $invoice->gst_type ?? 'Tax billed' }}</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-amber"><i class="bx bx-calculator"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Other Charges</div>
                        <div class="kpi-val kpi-val-danger">₹{{ number_format($invoice->total_other, 2) }}</div>
                        <p class="kpi-sub">Additional charges</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-danger"><i class="bx bx-plus-circle"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- LRs Breakdown Table -->
    <div class="fuel-tabs-card mb-3">
        <div class="billing-card-subheader d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold erp-pump-name"><i class="bx bx-list-check me-1"></i> LR Breakdown ({{ $invoice->no_of_lrs ?? $invoice->bulties->count() }})</h6>
            <span class="badge bg-label-info">{{ $invoice->invoice_no }} · {{ $invoice->invoice_date->format('d M Y') }}</span>
        </div>
        <div class="card-body p-0">
            <div class="fuel-table-wrap">
                <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>LR No.</th>
                            <th>LR Date</th>
                            <th>Route</th>
                            <th>Consignor / Consignee</th>
                            <th class="text-end">Freight (₹)</th>
                            <th class="text-end">Damage (₹)</th>
                            <th class="text-end">Shortage (₹)</th>
                            <th class="text-end">GST (₹)</th>
                            <th class="text-end">Other (₹)</th>
                            <th class="text-end">Total (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoice->bulties as $index => $bulty)
                        @php
                            $isMaiharUnloading = ($invoice->template_type === 'maihar_unloading');
                            $isGypsum = ($invoice->template_type === 'gypsum');
                            
                            if ($isMaiharUnloading) {
                                $weight = $bulty->bultyItems ? floatval($bulty->bultyItems->sum('weight')) : 0;
                                $ulRate = $bulty->bultyDetail ? floatval($bulty->bultyDetail->ul_rate) : 0;
                                $lineFreight = $weight * $ulRate;
                                $lineOther = floatval($bulty->other_charges);
                            } elseif ($isGypsum) {
                                $finalWgt = $bulty->bultyDetail ? floatval($bulty->bultyDetail->final_wgt) : 0;
                                $rateMt = $bulty->bultyDetail ? floatval($bulty->bultyDetail->rate_mt) : 0;
                                $lineFreight = $finalWgt * $rateMt;
                                $lineOther = floatval($bulty->other_charges);
                            } else {
                                $lineFreight = floatval($bulty->freight_charges) - floatval($bulty->advance_amount);
                                $lineOther = floatval($bulty->other_charges);
                            }

                            $damage = floatval($bulty->damage_amount ?? 0);
                            $shortage = floatval($bulty->shortage_amount ?? 0);
                            $netFreight = max(0, $lineFreight - $damage - $shortage);
                            
                            $gstPercentage = $invoice->gstMaster ? floatval($invoice->gstMaster->percentage) : null;
                            if ($invoice->invoice_type === 'toll' && $gstPercentage === null) {
                                $gstPercentage = 18.00;
                            }
                            
                            if ($gstPercentage !== null) {
                                $lineGst = $netFreight * ($gstPercentage / 100);
                            } else {
                                $lineGst = floatval($bulty->gst_amount);
                            }
                            
                            $lineTotal = $netFreight + $lineOther + $lineGst;
                        @endphp
                        <tr>
                            <td class="text-muted">{{ $index + 1 }}</td>
                            <td class="text-nowrap"><span class="billing-lr-pill">{{ $bulty->lr_no }}</span></td>
                            <td class="text-nowrap">{{ $bulty->lr_date ? $bulty->lr_date->format('d M Y') : '-' }}</td>
                            <td class="text-nowrap">
                                {{ $bulty->originCity->name ?? '-' }}
                                <span class="billing-route-arrow"><i class="bx bx-chevron-right bx-xs"></i></span>
                                {{ $bulty->destinationCity->name ?? '-' }}
                            </td>
                            <td>
                                <div class="billing-parties-stack">
                                    <div class="party-top" title="{{ $bulty->consignor->name ?? '-' }}">{{ $bulty->consignor->name ?? '-' }}</div>
                                    <div class="party-sub" title="{{ $bulty->consignee->name ?? '-' }}">To: {{ $bulty->consignee->name ?? '-' }}</div>
                                </div>
                            </td>
                            <td class="text-end">{{ number_format($lineFreight, 2) }}</td>
                            <td class="text-end text-danger">{{ number_format($damage, 2) }}</td>
                            <td class="text-end text-danger">{{ number_format($shortage, 2) }}</td>
                            <td class="text-end">{{ number_format($lineGst, 2) }}</td>
                            <td class="text-end">{{ number_format($lineOther, 2) }}</td>
                            <td class="text-end fw-bold erp-pump-name">{{ number_format($lineTotal, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">No LRs found for this invoice.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="billing-tfoot">
                        <tr>
                            <th colspan="5" class="text-end">Totals:</th>
                            <th class="text-end">{{ number_format($invoice->bulties->sum(function($b) { return floatval($b->freight_charges) - floatval($b->advance_amount); }), 2) }}</th>
                            <th class="text-end text-danger">{{ number_format($invoice->bulties->sum('damage_amount'), 2) }}</th>
                            <th class="text-end text-danger">{{ number_format($invoice->bulties->sum('shortage_amount'), 2) }}</th>
                            <th class="text-end">{{ number_format($invoice->total_gst, 2) }}</th>
                            <th class="text-end">{{ number_format($invoice->total_other, 2) }}</th>
                            <th class="text-end">{{ number_format($invoice->total_amount, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    @foreach($invoice->bulties as $bulty)
        @if($bulty->trip && $bulty->trip->fastTagDetails->isNotEmpty())
        <div class="fuel-tabs-card mb-3">
            <div class="billing-card-subheader d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="fw-bold mb-0 erp-pump-name">
                    <i class="bx bx-credit-card me-1"></i> Fast Tag Details — <span class="billing-lr-pill ms-1">{{ $bulty->lr_no }}</span>
                </h6>
                <span class="badge bg-label-success fw-bold">Total: ₹{{ number_format($bulty->trip->fasttag_total_amount, 2) }}</span>
            </div>
            <div class="card-body p-0">
                <div class="fuel-table-wrap">
                    <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date Time</th>
                                <th class="text-end">Amount (₹)</th>
                                <th>Location</th>
                                <th>Description</th>
                                <th>Transaction ID</th>
                                <th class="text-end">One Way (₹)</th>
                                <th class="text-end">Return (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bulty->trip->fastTagDetails as $ftIdx => $ft)
                            <tr>
                                <td class="text-muted">{{ $ftIdx + 1 }}</td>
                                <td class="text-nowrap">{{ $ft->transaction_time ? $ft->transaction_time->format('d M Y h:i A') : '-' }}</td>
                                <td class="text-end fw-semibold">{{ number_format($ft->amount, 2) }}</td>
                                <td>{{ $ft->location ?? '-' }}</td>
                                <td>{{ $ft->description ?? '-' }}</td>
                                <td class="text-nowrap">{{ $ft->transaction_id ?? '-' }}</td>
                                <td class="text-end">{{ $ft->one_way ? number_format($ft->one_way, 2) : '-' }}</td>
                                <td class="text-end">{{ $ft->return ? number_format($ft->return, 2) : '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="billing-tfoot">
                            <tr>
                                <th colspan="2" class="text-end">Total:</th>
                                <th class="text-end">{{ number_format($bulty->trip->fastTagDetails->sum('amount'), 2) }}</th>
                                <th colspan="3"></th>
                                <th class="text-end">{{ number_format($bulty->trip->fastTagDetails->sum('one_way'), 2) }}</th>
                                <th class="text-end">{{ number_format($bulty->trip->fastTagDetails->sum('return'), 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        @endif
    @endforeach
</div>
@endsection
