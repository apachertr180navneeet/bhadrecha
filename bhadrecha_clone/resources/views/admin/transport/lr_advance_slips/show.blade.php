@extends('admin.layouts.app')

@section('content')
<style>
    .lr-slip-sheet {
        max-width: 760px;
        margin: 0 auto;
        background: #fff;
        color: #000;
        font-family: Arial, Helvetica, sans-serif;
    }
    .lr-slip-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .lr-slip-table th,
    .lr-slip-table td {
        border: 1px solid #000;
        padding: 4px 8px;
        text-align: center;
        font-weight: 600;
    }
    .lr-slip-title {
        background: #ffff00;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.4px;
    }
    .lr-cell-yellow {
        background: #ffff00 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    @media print {
        .no-print,
        .layout-navbar,
        .layout-menu,
        .content-footer {
            display: none !important;
        }
        .layout-page {
            padding: 0 !important;
            margin: 0 !important;
        }
        .container-p-y {
            padding: 0 !important;
        }
        .lr-slip-sheet {
            box-shadow: none !important;
            max-width: 100% !important;
        }
    }
</style>

<div class="container-fluid flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <div>
            <h4 class="fw-bold mb-0">LR Advance Detail Slip — {{ $slip->slip_no }}</h4>
            <small class="text-muted">Printable 3-Column Slip Format</small>
        </div>
        <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-warning btn-sm fw-semibold">
                <i class="bx bx-printer me-1"></i> Print Slip
            </button>
            <a href="{{ route('admin.transport.lr-advance-slips.edit', $slip) }}" class="btn btn-primary btn-sm">
                <i class="bx bx-edit me-1"></i> Edit
            </a>
            <a href="{{ route('admin.transport.lr-advance-slips.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-arrow-back me-1"></i> Back
            </a>
        </div>
    </div>

    @php
        $headerCompany = strtoupper(trim((string) ($slip->company?->name ?? '')));
        $headerBranch = strtoupper(trim((string) ($slip->branch?->name ?? '')));
        $displayPrimaryLr = trim((string) ($slip->primary_lr_no ?? ''));
        if ($displayPrimaryLr === '') {
            $displayPrimaryLr = trim((string) ($slip->primaryBulty?->lr_no ?? ''));
        }
        $calculatedLess = (float) $slip->hp_pump_advance + (float) $slip->three_bulty_amount + (float) $slip->deductionItems->sum('amount');
        $effectiveLess = $slip->manual_less_amount !== null ? (float) $slip->manual_less_amount : $calculatedLess;
    @endphp
    <div class="card border-0 shadow-sm p-3 lr-slip-sheet">
        <table class="lr-slip-table">
            <tr>
                <td colspan="3" class="lr-slip-title">
                    <div style="font-size: 16px; font-weight: 700;">{{ $headerCompany ?: 'ADVANCE SLIP' }}</div>
                    @if($headerBranch !== '')
                        <div style="font-size: 12px; font-weight: 600; margin-top: 2px;">Branch: {{ $headerBranch }}</div>
                    @endif
                </td>
            </tr>
            <tr>
                <td style="width: 44%;">तारीख</td>
                <td style="width: 32%;">{{ $slip->date?->format('d-m-Y') }}</td>
                <td style="width: 24%;">L.R.</td>
            </tr>
            <tr>
                <td>गाड़ी नंबर</td>
                <td class="lr-cell-yellow">{{ $slip->vehicle_number }}</td>
                <td></td>
            </tr>
            <tr>
                <td>ड्राइवर नाम</td>
                <td>{{ $slip->driver_name ?: '-' }}</td>
                <td></td>
            </tr>
            <tr>
                <td>डीजल लिटर</td>
                <td>{{ $slip->diesel_liter ?: 'NO' }}</td>
                <td></td>
            </tr>
            <tr>
                <td>पंप लोकेशन</td>
                <td>{{ $slip->pump_location ?: 'NO' }}</td>
                <td></td>
            </tr>
            <tr>
                <td>{{ $slip->origin ?: '-' }}</td>
                <td>{{ $slip->destination ?: '-' }}</td>
                <td></td>
            </tr>
            <tr>
                <td>L.R</td>
                <td class="lr-cell-yellow">{{ $displayPrimaryLr !== '' ? $displayPrimaryLr : '-' }}</td>
                <td></td>
            </tr>

            @foreach($slip->items as $item)
                @php
                    $rowLr = trim((string) ($item->lr_no ?? ''));
                    if ($rowLr === '') {
                        $rowLr = trim((string) ($item->bulty?->lr_no ?? ''));
                    }
                @endphp
                <tr>
                    <td>{{ $item->particular_name }}</td>
                    <td>{{ $item->amount > 0 ? number_format((float) $item->amount, 0, '.', '') : '' }}</td>
                    <td class="lr-cell-yellow">{{ $rowLr }}</td>
                </tr>
            @endforeach

            <tr>
                <td>कुल एडवांस</td>
                <td>{{ number_format((float) $slip->gross_advance, 0, '.', '') }}</td>
                <td></td>
            </tr>
            <tr>
                <td>HP PUMP ADVANCE</td>
                <td>{{ $slip->hp_pump_advance > 0 ? number_format((float) $slip->hp_pump_advance, 0, '.', '') : '' }}</td>
                <td></td>
            </tr>
            <tr>
                <td>3 BALTI KA PAISS</td>
                <td>{{ $slip->three_bulty_amount > 0 ? number_format((float) $slip->three_bulty_amount, 0, '.', '') : '' }}</td>
                <td></td>
            </tr>
            @foreach($slip->deductionItems as $ded)
                <tr>
                    <td>{{ $ded->particular_name }} (-)</td>
                    <td>{{ $ded->amount > 0 ? number_format((float) $ded->amount, 0, '.', '') : '' }}</td>
                    <td></td>
                </tr>
            @endforeach
            @if($slip->manual_less_amount !== null)
                <tr>
                    <td>कुल कटौती / Less (Adjusted)</td>
                    <td>{{ number_format($effectiveLess, 0, '.', '') }}</td>
                    <td></td>
                </tr>
            @elseif($slip->deductionItems->count() > 0 && $calculatedLess > 0)
                <tr>
                    <td>कुल कटौती / Total Less (-)</td>
                    <td>{{ number_format($calculatedLess, 0, '.', '') }}</td>
                    <td></td>
                </tr>
            @endif
            <tr>
                <td>कुल एडवांस</td>
                <td>{{ number_format((float) $slip->net_advance, 0, '.', '') }}</td>
                <td></td>
            </tr>
            <tr>
                <td>STAFF</td>
                <td>{{ $slip->staff_name ?: '-' }}</td>
                <td></td>
            </tr>
        </table>
    </div>
</div>
@endsection
