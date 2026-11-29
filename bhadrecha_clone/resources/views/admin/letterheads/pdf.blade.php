<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Letter - {{ $letterhead->letter_no }}</title>
    <style>
        @page {
            size: A4;
            margin: 108px 38px 66px 38px;
        }
        header {
            position: fixed;
            top: -92px;
            left: 0px;
            right: 0px;
            height: 82px;
            border-top: 3px solid #FD5523;
            border-bottom: 2px solid #041E25;
            padding-top: 6px;
            padding-bottom: 4px;
        }
        footer {
            position: fixed;
            bottom: -52px;
            left: 0px;
            right: 0px;
            height: 42px;
            border-top: 1.5px solid #CBD5E1;
            padding-top: 5px;
            font-size: 7.5pt;
            color: #475569;
            text-align: center;
        }
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Arial, sans-serif;
            font-size: 9.5pt;
            line-height: 1.48;
            color: #1E293B;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: middle;
        }
        .company-logo {
            max-height: 54px;
            max-width: 165px;
        }
        .company-name {
            font-size: 13pt;
            font-weight: bold;
            color: #041E25 !important;
            margin: 0 0 2px 0;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .company-name-sm {
            font-size: 10.5pt;
            font-weight: bold;
            color: #041E25 !important;
            margin: 0 0 2px 0;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .company-info {
            font-size: 7.5pt;
            color: #475569;
            line-height: 1.3;
            text-align: right;
        }
        .company-tax-line {
            color: #062E39;
            font-weight: bold;
        }
        .ref-table {
            width: 100%;
            margin-top: 2px;
            margin-bottom: 12px;
            border-collapse: collapse;
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
        }
        .ref-table td {
            font-size: 8.5pt;
            padding: 6px 10px;
            color: #041E25;
        }
        .ref-label {
            font-size: 7.5pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748B;
            font-weight: bold;
        }
        .recipient-box {
            margin-bottom: 12px;
            line-height: 1.35;
            font-size: 8.8pt;
            color: #334155;
        }
        .recipient-to {
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #FD5523;
            margin-bottom: 2px;
        }
        .recipient-name {
            font-size: 10pt;
            font-weight: bold;
            color: #041E25;
        }
        .subject-box {
            font-weight: bold;
            font-size: 9pt;
            margin: 10px 0 12px 0;
            padding: 7px 10px;
            background-color: #F4F7F8;
            border-left: 3.5px solid #FD5523;
            color: #041E25;
            letter-spacing: 0.2px;
        }
        .letter-content {
            margin-top: 8px;
            margin-bottom: 16px;
            text-align: justify;
            white-space: pre-wrap;
            word-wrap: break-word;
            line-height: 1.5;
            font-size: 9.5pt;
            color: #1E293B;
        }
        .signatory-table {
            width: 100%;
            margin-top: 14px;
            page-break-inside: avoid;
        }
        .signatory-label {
            font-size: 8.5pt;
            color: #475569;
        }
        .signatory-company {
            font-weight: bold;
            margin-top: 2px;
            color: #041E25;
            font-size: 9pt;
        }
        .signature-img {
            max-height: 44px;
            max-width: 140px;
            display: block;
            margin: 0 0 2px auto;
        }
        .digital-signature-seal {
            display: inline-block;
            border: 1px solid #CBD5E1;
            border-left: 3.5px solid #FD5523;
            border-radius: 3px;
            padding: 4px 10px;
            background-color: #F8FAFC;
            text-align: center;
            min-width: 140px;
            margin-bottom: 2px;
        }
        .seal-title {
            font-size: 7.5pt;
            color: #041E25;
            font-weight: bold;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }
        .seal-name {
            font-size: 6.8pt;
            color: #64748B;
            font-style: italic;
        }
        .signatory-name {
            font-weight: bold;
            margin-top: 3px;
            color: #041E25;
            font-size: 9pt;
        }
        .signatory-desig {
            font-size: 8.2pt;
            color: #475569;
        }
        .signatory-dt {
            font-size: 7.2pt;
            color: #64748B;
            font-style: italic;
            margin-top: 3px;
        }
        .footer-disclaimer {
            font-size: 6.8pt;
            color: #64748B;
            margin-top: 2px;
            font-style: italic;
        }
    </style>
</head>
@php
    $logoBase64 = null;
    if (!empty($letterhead->company->logo)) {
        $cleanLogo = ltrim($letterhead->company->logo, '/');
        $resolvedLogo = null;
        $logoCandidates = [
            public_path($cleanLogo),
            public_path('uploads/' . $cleanLogo),
            public_path('uploads/' . preg_replace('#^uploads/#', '', $cleanLogo)),
            storage_path('app/public/' . $cleanLogo),
            storage_path('app/public/' . preg_replace('#^storage/#', '', $cleanLogo)),
        ];
        foreach ($logoCandidates as $cand) {
            if (file_exists($cand) && is_file($cand)) {
                $resolvedLogo = $cand;
                break;
            }
        }
        if ($resolvedLogo && is_file($resolvedLogo)) {
            $ext = strtolower(pathinfo($resolvedLogo, PATHINFO_EXTENSION));
            $mime = ($ext === 'png') ? 'image/png' : (($ext === 'svg') ? 'image/svg+xml' : 'image/jpeg');
            $data = @file_get_contents($resolvedLogo);
            if ($data !== false) {
                $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode($data);
            }
        } elseif (\Illuminate\Support\Str::startsWith($cleanLogo, ['http://', 'https://'])) {
            $data = @file_get_contents($cleanLogo);
            if ($data !== false) {
                $ext = strtolower(pathinfo(parse_url($cleanLogo, PHP_URL_PATH), PATHINFO_EXTENSION)) ?: 'png';
                $mime = ($ext === 'png') ? 'image/png' : (($ext === 'svg') ? 'image/svg+xml' : 'image/jpeg');
                $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode($data);
            }
        }
    }

    $sigBase64 = null;
    if (!empty($letterhead->company->digital_signature)) {
        $cleanSig = ltrim($letterhead->company->digital_signature, '/');
        $resolvedSig = null;
        $sigCandidates = [
            public_path($cleanSig),
            public_path('uploads/' . $cleanSig),
            public_path('uploads/' . preg_replace('#^uploads/#', '', $cleanSig)),
            storage_path('app/public/' . $cleanSig),
            storage_path('app/public/' . preg_replace('#^storage/#', '', $cleanSig)),
        ];
        foreach ($sigCandidates as $cand) {
            if (file_exists($cand) && is_file($cand)) {
                $resolvedSig = $cand;
                break;
            }
        }
        if ($resolvedSig && is_file($resolvedSig)) {
            $ext = strtolower(pathinfo($resolvedSig, PATHINFO_EXTENSION));
            $mime = ($ext === 'png') ? 'image/png' : (($ext === 'svg') ? 'image/svg+xml' : 'image/jpeg');
            $data = @file_get_contents($resolvedSig);
            if ($data !== false) {
                $sigBase64 = 'data:' . $mime . ';base64,' . base64_encode($data);
            }
        } elseif (\Illuminate\Support\Str::startsWith($cleanSig, ['http://', 'https://'])) {
            $data = @file_get_contents($cleanSig);
            if ($data !== false) {
                $ext = strtolower(pathinfo(parse_url($cleanSig, PHP_URL_PATH), PATHINFO_EXTENSION)) ?: 'png';
                $mime = ($ext === 'png') ? 'image/png' : (($ext === 'svg') ? 'image/svg+xml' : 'image/jpeg');
                $sigBase64 = 'data:' . $mime . ';base64,' . base64_encode($data);
            }
        }
    }
@endphp
<body>

    <header>
        <table class="header-table">
            <tr>
                <td style="width: 55%;">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" class="company-logo" alt="Logo">
                    @else
                        <h1 class="company-name">{{ $letterhead->company->name ?? 'COMPANY NAME' }}</h1>
                    @endif
                </td>
                <td style="width: 45%;" class="company-info">
                    @if($logoBase64)
                        <div class="company-name-sm">{{ $letterhead->company->name }}</div>
                    @endif
                    @if(!empty($letterhead->company->address))
                        <div>{{ $letterhead->company->address }}@if(!empty($letterhead->company->state)), {{ $letterhead->company->state }}@endif</div>
                    @endif
                    @if(!empty($letterhead->company->phone) || !empty($letterhead->company->email))
                        <div>
                            @if(!empty($letterhead->company->phone))<strong>Ph:</strong> {{ $letterhead->company->phone }}@endif
                            @if(!empty($letterhead->company->phone) && !empty($letterhead->company->email)) | @endif
                            @if(!empty($letterhead->company->email))<strong>Email:</strong> {{ $letterhead->company->email }}@endif
                        </div>
                    @endif
                    @if(!empty($letterhead->company->gst_number) || !empty($letterhead->company->pan_number))
                        <div class="company-tax-line">
                            @if(!empty($letterhead->company->gst_number))GSTIN: {{ $letterhead->company->gst_number }}@endif
                            @if(!empty($letterhead->company->gst_number) && !empty($letterhead->company->pan_number)) &nbsp;|&nbsp; @endif
                            @if(!empty($letterhead->company->pan_number))PAN: {{ $letterhead->company->pan_number }}@endif
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    </header>

    <footer>
        <div>
            <strong style="color: #041E25;">{{ $letterhead->company->name ?? 'Company' }}</strong>
            @if(!empty($letterhead->company->address)) &nbsp;|&nbsp; {{ $letterhead->company->address }} @endif
            @if(!empty($letterhead->company->phone)) &nbsp;|&nbsp; Tel: {{ $letterhead->company->phone }} @endif
        </div>
        @if(!empty($letterhead->company->disclaimer))
            <div class="footer-disclaimer">{{ $letterhead->company->disclaimer }}</div>
        @endif
    </footer>

    <!-- Main Content -->
    <table class="ref-table">
        <tr>
            <td style="width: 55%;">
                <span class="ref-label">Ref No:</span> <strong>{{ $letterhead->letter_no }}</strong>
            </td>
            <td style="width: 45%; text-align: right;">
                <span class="ref-label">Date &amp; Time:</span> <strong>{{ \Carbon\Carbon::parse($letterhead->letter_date)->format('d M, Y h:i A') }}</strong>
            </td>
        </tr>
    </table>

    <div class="recipient-box">
        <div class="recipient-to">To,</div>
        <div class="recipient-name">{{ $letterhead->recipient_name }}</div>
        @if(!empty($letterhead->recipient_designation))
            <div>{{ $letterhead->recipient_designation }}</div>
        @endif
        @if(!empty($letterhead->recipient_company))
            <div><strong>{{ $letterhead->recipient_company }}</strong></div>
        @endif
        @if(!empty($letterhead->recipient_address))
            <div>{!! nl2br(e($letterhead->recipient_address)) !!}</div>
        @endif
        @if(!empty($letterhead->recipient_email))
            <div style="color: #062E39;">Email: {{ $letterhead->recipient_email }}</div>
        @endif
    </div>

    <div class="subject-box">
        SUBJECT: {{ strtoupper($letterhead->subject) }}
    </div>

    <div class="letter-content">
{!! nl2br(e($letterhead->content)) !!}
    </div>

    <table class="signatory-table">
        <tr>
            <td style="width: 48%;"></td>
            <td style="width: 52%; text-align: right;">
                <div class="signatory-label">Yours faithfully,</div>
                <div class="signatory-company">For {{ $letterhead->company->name ?? 'Company' }}</div>

                <div style="margin-top: 6px; min-height: 44px; text-align: right;">
                    @if($sigBase64)
                        <img src="{{ $sigBase64 }}" class="signature-img" style="float: right;" alt="Signature">
                        <div style="clear: both;"></div>
                    @else
                        <div class="digital-signature-seal">
                            <div class="seal-title">DIGITALLY SIGNED</div>
                            <div class="seal-name">
                                {{ $letterhead->signatory_name ?: ($letterhead->company->name ?? 'Authorized Signatory') }}
                            </div>
                        </div>
                    @endif
                </div>

                @if(!empty($letterhead->signatory_name))
                    <div class="signatory-name">{{ $letterhead->signatory_name }}</div>
                @endif
                @if(!empty($letterhead->signatory_designation))
                    <div class="signatory-desig">{{ $letterhead->signatory_designation }}</div>
                @endif
                <div class="signatory-dt">
                    Signed Date &amp; Time: {{ \Carbon\Carbon::parse($letterhead->letter_date)->format('d M, Y h:i A') }}
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
