@extends('admin.layouts.app')

@section('content')

<div class="container-fluid flex-grow-1 container-p-y pb-0 hide-on-print fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-receipt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Invoice Details: {{ $invoice->invoice_no }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.transport.invoices.index') }}">Invoice History</a></li>
                            <li class="breadcrumb-item active">{{ $invoice->invoice_no }}</li>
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
                <a href="{{ route('admin.transport.invoices.toll-print', $invoice->id) }}" class="btn btn-erp-glass-back" target="_blank">
                    <i class="bx bx-printer me-1"></i> Toll Print
                </a>
                <a href="{{ route('admin.transport.invoices.export-excel', $invoice->id) }}" class="btn btn-erp-export">
                    <i class="bx bx-spreadsheet me-1"></i> Excel Export
                </a>
                <button type="button" class="btn btn-erp-orange" onclick="window.print()">
                    <i class="bx bx-printer me-1"></i> Print Invoice
                </button>
            </div>
        </div>
    </div>

    <!-- Summary KPI Strip -->
    <div class="row g-2 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Grand Total</div>
                        <div class="kpi-val">₹{{ number_format($invoice->total_amount, 2) }}</div>
                        <p class="kpi-sub">{{ $invoice->bulties->count() }} LR(s) · {{ $invoice->invoice_date ? $invoice->invoice_date->format('d M Y') : '-' }}</p>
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
                        <p class="kpi-sub">Base freight charges</p>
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
                        <p class="kpi-sub">{{ $invoice->gst_type ?? 'GST' }}</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-amber"><i class="bx bx-calculator"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            @php $invStatus = $invoice->status ?? 'pending'; @endphp
            <div class="erp-kpi-card {{ $invStatus === 'paid' ? 'kpi-emerald' : ($invStatus === 'cancelled' ? 'kpi-danger' : 'kpi-amber') }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Invoice Status</div>
                        <div class="kpi-val {{ $invStatus === 'paid' ? 'kpi-val-emerald' : ($invStatus === 'cancelled' ? 'kpi-val-danger' : 'kpi-val-amber') }}">{{ ucfirst($invStatus) }}</div>
                        <p class="kpi-sub text-truncate">{{ $invoice->consignor_name ?? ($invoice->consignor->name ?? '-') }}</p>
                    </div>
                    <span class="kpi-icon-box {{ $invStatus === 'paid' ? 'kpi-icon-emerald' : ($invStatus === 'cancelled' ? 'kpi-icon-danger' : 'kpi-icon-amber') }}">
                        <i class="bx {{ $invStatus === 'paid' ? 'bx-check-circle' : ($invStatus === 'cancelled' ? 'bx-x-circle' : 'bx-time-five') }}"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-9 col-12">
        <div class="card border-0 shadow-none p-0 m-0" style="background: transparent;">
            <div class="card-body p-4" style="background: #fff; color: #000; font-family: Arial, Helvetica, sans-serif; font-size: 11px; line-height: 1.4;">
                @php
                    $existingInvoice = $invoice;
                    $freightTotal = $invoice->total_freight;
                    $gstTotal = $invoice->total_gst;
                    $otherTotal = $invoice->total_other;
                    $grandTotal = $invoice->total_amount;
                    $amountInWords = $invoice->amount_in_words;
                    $billNumber = $invoice->bill_number ?? $invoice->invoice_no;
                    $vendorCode = $invoice->vendor_code;
                    $invoiceCompany = $invoice->company;
                    $invoiceConsignor = (object) [
                        'name' => $invoice->consignor_name ?? ($invoice->consignor->name ?? '-'),
                        'address' => $invoice->billing_address ?? ($invoice->consignor->address ?? '-'),
                        'city' => $invoice->consignor->city ?? '',
                        'state' => $invoice->consignor->state ?? '',
                        'pincode' => $invoice->consignor->pincode ?? '',
                        'vendor_code' => $invoice->consignor->vendor_code ?? ''
                    ];
                    $bulties = $invoice->bulties;
                    $gstPercentage = $invoice->gstMaster ? floatval($invoice->gstMaster->percentage) : 0;
                    
                    $bankAccountNo = $invoiceCompany && $invoiceCompany->bank_account_no ? $invoiceCompany->bank_account_no : '';
                    $bankIfsc = $invoiceCompany && $invoiceCompany->bank_ifsc ? $invoiceCompany->bank_ifsc : '';
                    $bankHolder = $invoiceCompany && $invoiceCompany->bank_holder_name ? strtoupper($invoiceCompany->bank_holder_name) : '';
                    $grnNewPage = $invoice->grn_new_page ?? false;
                @endphp
                @if(($invoice->template_type ?? 'standard') === 'nathdwara')
                    @include('admin.transport.billing._nathdwara_invoice_preview', [
                        'invoiceCompany' => $invoiceCompany,
                        'existingInvoice' => $invoice,
                        'invoiceConsignor' => $invoiceConsignor,
                        'billNumber' => $billNumber,
                        'vendorCode' => $vendorCode,
                        'bulties' => $bulties,
                        'gstPercentage' => $gstPercentage,
                        'freightTotal' => $freightTotal,
                        'gstTotal' => $gstTotal,
                        'otherTotal' => $otherTotal,
                        'grandTotal' => $grandTotal,
                        'amountInWords' => $amountInWords,
                        'bankAccountNo' => $bankAccountNo,
                        'bankIfsc' => $bankIfsc,
                        'bankHolder' => $bankHolder,
                        'grnNewPage' => $grnNewPage,
                    ])
                @elseif(($invoice->template_type ?? 'standard') === 'gypsum')
                    @include('admin.transport.billing._gypsum_invoice_preview', [
                        'invoiceCompany' => $invoiceCompany,
                        'existingInvoice' => $invoice,
                        'invoiceConsignor' => $invoiceConsignor,
                        'billNumber' => $billNumber,
                        'vendorCode' => $vendorCode,
                        'bulties' => $bulties,
                        'gstPercentage' => $gstPercentage,
                        'freightTotal' => $freightTotal,
                        'gstTotal' => $gstTotal,
                        'otherTotal' => $otherTotal,
                        'grandTotal' => $grandTotal,
                        'amountInWords' => $amountInWords,
                        'bankAccountNo' => $bankAccountNo,
                        'bankIfsc' => $bankIfsc,
                        'bankHolder' => $bankHolder,
                        'grnNewPage' => $grnNewPage,
                    ])
                @else
                    @include('admin.transport.billing._invoice_preview', [
                        'invoiceCompany' => $invoiceCompany,
                        'existingInvoice' => $invoice,
                        'invoiceConsignor' => $invoiceConsignor,
                        'billNumber' => $billNumber,
                        'vendorCode' => $vendorCode,
                        'bulties' => $bulties,
                        'gstPercentage' => $gstPercentage,
                        'freightTotal' => $freightTotal,
                        'gstTotal' => $gstTotal,
                        'otherTotal' => $otherTotal,
                        'grandTotal' => $grandTotal,
                        'amountInWords' => $amountInWords,
                        'bankAccountNo' => $bankAccountNo,
                        'bankIfsc' => $bankIfsc,
                        'bankHolder' => $bankHolder,
                        'grnNewPage' => $grnNewPage,
                    ])
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('style')
<style>
    #preview-table th, #preview-table td, #preview-grn-table th, #preview-grn-table td {
        border: 1px solid #000 !important;
        padding: 2px 2px !important;
        text-align: center !important;
        vertical-align: middle !important;
        font-size: 8px !important;
        font-weight: normal;
        color: #000 !important;
        word-break: break-word;
    }
    #preview-table th, #preview-grn-table th {
        font-weight: bold !important;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 8mm 6mm;
        }
        .hide-on-print, .main-header, .layout-navbar, .content-backdrop, .layout-menu-toggle, .layout-menu {
            display: none !important;
        }
        body, .layout-page, .content-wrapper, .container-xxl, .container-fluid, .card, .card-body, .col-md-9, .col-12 {
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
            border: none !important;
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }
        .row {
            width: 100% !important;
            margin: 0 !important;
        }
        #freight-preview-sheet, #grn-preview-sheet, #nathdwara-sheet-1, #nathdwara-sheet-2, #summary-preview-sheet {
            width: 100% !important;
            box-sizing: border-box;
            page-break-inside: auto !important;
            break-inside: auto !important;
        }
        table {
            page-break-inside: auto !important;
        }
        tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        thead {
            display: table-header-group !important;
        }
        tfoot {
            display: table-footer-group !important;
        }
        #preview-page-break {
            display: block !important;
            page-break-before: always !important;
            break-before: page !important;
            height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            visibility: hidden !important;
        }
    }
</style>
@endsection
