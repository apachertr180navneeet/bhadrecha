@extends('admin.layouts.app')

@section('title', 'Create Dynamic Letterhead')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-envelope-open"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Create Dynamic Letterhead</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.letterheads.index') }}">Letterheads</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.letterheads.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.letterheads.store') }}" method="POST" id="letterheadForm">
        @csrf
        <div class="row g-3 align-items-start">

            {{-- Form Column --}}
            <div class="col-lg-6">
                <div class="billing-panel-card mb-3">
                    <div class="billing-panel-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="bx bx-edit-alt me-2"></i>Letter Details</h5>
                        <span class="billing-panel-count">Compose</span>
                    </div>
                    <div class="card-body p-3">

                        {{-- Company & Reference --}}
                        <div class="billing-panel-box-white mb-3">
                            <div class="billing-sec-title">
                                <i class="bx bx-buildings"></i> Company &amp; Reference
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-bold text-dark mb-1" for="company_id">Select Company <span class="text-danger">*</span></label>
                                <select name="company_id" id="company_id" class="form-select form-select-sm @error('company_id') is-invalid @enderror" required>
                                    <option value="">-- Choose Company --</option>
                                    @foreach($companies as $comp)
                                        <option value="{{ $comp->id }}" {{ old('company_id') == $comp->id ? 'selected' : '' }}>
                                            {{ $comp->name }} {{ $comp->gst_number ? "({$comp->gst_number})" : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('company_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" for="letter_no">Ref / Letter No. <span class="text-danger">*</span></label>
                                    <input type="text" name="letter_no" id="letter_no" class="form-control form-control-sm @error('letter_no') is-invalid @enderror" value="{{ old('letter_no', $defaultLetterNo) }}" required>
                                    @error('letter_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" for="letter_date">Letter Date &amp; Time <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="letter_date" id="letter_date" class="form-control form-control-sm @error('letter_date') is-invalid @enderror" value="{{ old('letter_date', date('Y-m-d\TH:i')) }}" required>
                                    @error('letter_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Recipient Details --}}
                        <div class="billing-panel-box mb-3">
                            <div class="billing-sec-title">
                                <i class="bx bx-user-pin"></i> Recipient Details
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" for="recipient_name">Recipient / To Name <span class="text-danger">*</span></label>
                                    <input type="text" name="recipient_name" id="recipient_name" class="form-control form-control-sm @error('recipient_name') is-invalid @enderror" value="{{ old('recipient_name') }}" placeholder="e.g. Mr. Rajesh Sharma" required>
                                    @error('recipient_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" for="recipient_designation">Recipient Designation</label>
                                    <input type="text" name="recipient_designation" id="recipient_designation" class="form-control form-control-sm @error('recipient_designation') is-invalid @enderror" value="{{ old('recipient_designation') }}" placeholder="e.g. Managing Director">
                                    @error('recipient_designation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" for="recipient_company">Recipient Company / Org</label>
                                    <input type="text" name="recipient_company" id="recipient_company" class="form-control form-control-sm @error('recipient_company') is-invalid @enderror" value="{{ old('recipient_company') }}" placeholder="e.g. Logistics Corp India">
                                    @error('recipient_company')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" for="recipient_email">Recipient Mail ID (Email)</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                        <input type="email" name="recipient_email" id="recipient_email" class="form-control @error('recipient_email') is-invalid @enderror" value="{{ old('recipient_email') }}" placeholder="client@example.com">
                                    </div>
                                    @error('recipient_email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label class="form-label small fw-bold text-dark mb-1" for="recipient_address">Recipient Address</label>
                                <textarea name="recipient_address" id="recipient_address" class="form-control form-control-sm @error('recipient_address') is-invalid @enderror" rows="2" placeholder="Street, City, State, Pincode">{{ old('recipient_address') }}</textarea>
                                @error('recipient_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Letter Content & Signatory --}}
                        <div class="billing-panel-box-white mb-3">
                            <div class="billing-sec-title">
                                <i class="bx bx-detail"></i> Letter Content &amp; Signatory
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-bold text-dark mb-1" for="subject">Subject <span class="text-danger">*</span></label>
                                <input type="text" name="subject" id="subject" class="form-control form-control-sm @error('subject') is-invalid @enderror" value="{{ old('subject') }}" placeholder="e.g. Quotation for Transportation Services" required>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-bold text-dark mb-1" for="content">Letter Content / Body <span class="text-danger">*</span></label>
                                <textarea name="content" id="content" class="form-control form-control-sm @error('content') is-invalid @enderror" rows="8" placeholder="Type letter body text here..." required>{{ old('content') }}</textarea>
                                @error('content')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" for="signatory_name">Signatory Name</label>
                                    <input type="text" name="signatory_name" id="signatory_name" class="form-control form-control-sm @error('signatory_name') is-invalid @enderror" value="{{ old('signatory_name') }}" placeholder="e.g. Authorized Signatory">
                                    @error('signatory_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark mb-1" for="signatory_designation">Signatory Designation</label>
                                    <input type="text" name="signatory_designation" id="signatory_designation" class="form-control form-control-sm @error('signatory_designation') is-invalid @enderror" value="{{ old('signatory_designation') }}" placeholder="e.g. General Manager">
                                    @error('signatory_designation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @can('send letterheads mail')
                            <div class="border-top pt-2 mt-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="send_mail_now" name="send_mail_now" value="1">
                                    <label class="form-check-label small fw-bold text-dark" for="send_mail_now">
                                        <i class="bx bx-paper-plane text-primary me-1"></i> Send email immediately upon saving to Recipient Mail ID
                                    </label>
                                </div>
                            </div>
                            @endcan
                        </div>

                        <button type="submit" class="btn btn-erp-orange w-100 py-2">
                            <i class="bx bx-save me-1"></i> Save Letterhead Document
                        </button>

                    </div>
                </div>
            </div>

            {{-- Real-time Live Preview Column --}}
            <div class="col-lg-6">
                <div class="billing-panel-card billing-panel-sticky mb-3">
                    <div class="billing-panel-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="bx bx-show me-2"></i>Live Dynamic Preview</h5>
                        <span class="billing-panel-count">A4 Paper Simulation</span>
                    </div>
                    <div class="lh-paper-wrap">
                        {{-- Paper Sheet --}}
                        <div id="paper-preview" class="lh-paper-preview">

                            {{-- Dynamic Header --}}
                            <div id="preview-header" class="border-bottom pb-3 mb-3">
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-2">
                                    <div id="preview-logo-container">
                                        <h3 id="preview-company-name" class="lh-preview-co-name">COMPANY NAME</h3>
                                    </div>
                                    <div id="preview-company-details" class="lh-preview-co-details">
                                        <div id="preview-company-address">Company Address will appear here</div>
                                        <div id="preview-company-phone">Phone: -</div>
                                        <div id="preview-company-email">Email: -</div>
                                        <div id="preview-company-gst" class="fw-bold text-dark">GSTIN: -</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Ref No & Date --}}
                            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3 fw-bold small text-secondary">
                                <div>Ref No: <span id="preview-ref-no" class="text-dark">{{ $defaultLetterNo }}</span></div>
                                <div>Date &amp; Time: <span id="preview-date" class="text-dark">{{ date('d M, Y h:i A') }}</span></div>
                            </div>

                            {{-- Recipient Box --}}
                            <div class="mb-3 small">
                                <div class="fw-bold text-secondary">To,</div>
                                <div id="preview-recipient-name" class="lh-preview-recip-name">[Recipient Name]</div>
                                <div id="preview-recipient-designation" class="text-muted"></div>
                                <div id="preview-recipient-company" class="fw-bold text-dark"></div>
                                <div id="preview-recipient-address" class="text-dark"></div>
                                <div id="preview-recipient-email" class="text-info"></div>
                            </div>

                            {{-- Subject Box --}}
                            <div id="preview-subject-container" class="lh-preview-subject">
                                SUBJECT: <span id="preview-subject">[LETTER SUBJECT]</span>
                            </div>

                            {{-- Content Body --}}
                            <div id="preview-body-content" class="lh-preview-body my-3">[Letter Body Content will dynamically render here as you type...]</div>

                            {{-- Signatory Area --}}
                            <div id="preview-signatory-area" class="lh-preview-signatory mt-4 pt-3">
                                <div class="small">Yours faithfully,</div>
                                <div id="preview-signatory-company" class="fw-bold small text-dark">For Company</div>

                                <div id="preview-signature-container" class="lh-preview-sig-box my-2">
                                    {{-- Signature Image placed here --}}
                                </div>

                                <div id="preview-signatory-name" class="fw-bold text-dark small">[Signatory Name]</div>
                                <div id="preview-signatory-designation" class="small text-muted">[Designation]</div>
                                <div id="preview-signature-datetime" class="lh-preview-sig-dt mt-1">
                                    Date &amp; Time: <span id="preview-sig-datetime-val">{{ date('d M, Y h:i A') }}</span>
                                </div>
                            </div>

                            {{-- Dynamic Footer --}}
                            <div id="preview-footer" class="lh-preview-footer">
                                <div id="preview-footer-contact" class="fw-bold text-dark"></div>
                                <div id="preview-footer-disclaimer" class="lh-preview-disclaimer"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {

    // Function to update company details in Live Preview
    function updateCompanyPreview(companyId) {
        if (!companyId) {
            $('#preview-company-name').text('COMPANY NAME');
            $('#preview-logo-container').html('<h3 id="preview-company-name" style="color: #062E39 !important; font-weight: bold;" class="mb-0">COMPANY NAME</h3>');
            $('#preview-company-address').text('Company Address will appear here');
            $('#preview-company-phone').text('Phone: -');
            $('#preview-company-email').text('Email: -');
            $('#preview-company-gst').text('GSTIN: -');
            $('#preview-signatory-company').text('For Company');
            $('#preview-signature-container').html('');
            $('#preview-footer-contact').text('');
            $('#preview-footer-disclaimer').text('');
            return;
        }

        var url = "{{ route('admin.companies.details', ['company' => ':id']) }}".replace(':id', companyId);

        $.ajax({
            url: url,
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    var comp = response.company;
                    
                    // Logo or Name
                    if (comp.logo_url) {
                        $('#preview-logo-container').html('<img src="' + comp.logo_url + '" style="max-height: 55px; max-width: 170px;" alt="Logo">');
                    } else {
                        $('#preview-logo-container').html('<h3 class="mb-0" style="color: #062E39 !important; font-weight: bold;">' + comp.name + '</h3>');
                    }

                    // Company Details
                    var addr = comp.address ? comp.address : '';
                    if (comp.state) addr += (addr ? ', ' : '') + comp.state;
                    $('#preview-company-address').text(addr);
                    $('#preview-company-phone').text(comp.phone ? 'Phone: ' + comp.phone : '');
                    $('#preview-company-email').text(comp.email ? 'Email: ' + comp.email : '');
                    
                    var gstPan = '';
                    if (comp.gst_number) gstPan += 'GSTIN: ' + comp.gst_number + ' ';
                    if (comp.pan_number) gstPan += '| PAN: ' + comp.pan_number;
                    $('#preview-company-gst').text(gstPan);

                    $('#preview-signatory-company').text('For ' + comp.name);

                    // Digital Signature
                    if (comp.digital_signature_url) {
                        $('#preview-signature-container').html('<img src="' + comp.digital_signature_url + '" style="max-height: 40px; max-width: 140px; object-fit: contain;" alt="Signature">');
                    } else {
                        $('#preview-signature-container').html('<div class="d-inline-block text-center border p-1 rounded" style="border: 1.5px solid #062E39 !important; background-color: #f8fafc; min-width: 130px;"><div style="font-size: 7.5pt; color: #062E39; font-weight: bold; letter-spacing: 0.5px;"><i class="bx bx-check-shield text-success me-1"></i> DIGITALLY SIGNED</div><div style="font-size: 7pt; color: #555; font-style: italic;">' + (comp.name || 'Authorized Signatory') + '</div></div>');
                    }

                    // Footer
                    var footerContact = comp.name;
                    if (comp.address) footerContact += ' | ' + comp.address;
                    if (comp.phone) footerContact += ' | Tel: ' + comp.phone;
                    $('#preview-footer-contact').text(footerContact);
                    $('#preview-footer-disclaimer').text(comp.disclaimer ? comp.disclaimer : '');
                }
            }
        });
    }

    // Trigger on Company Change
    $(document).on('change', '#company_id', function() {
        updateCompanyPreview($(this).val());
    });

    if ($('#company_id').val()) {
        updateCompanyPreview($('#company_id').val());
    }

    // Live Text Inputs Binding
    $('#letter_no').on('input change', function() {
        $('#preview-ref-no').text($(this).val() || '{{ $defaultLetterNo }}');
    });

    $('#letter_date').on('change input', function() {
        var d = $(this).val();
        if (d) {
            var dateObj = new Date(d);
            if (!isNaN(dateObj.getTime())) {
                var dateStr = dateObj.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                var timeStr = dateObj.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
                var fullFormatted = dateStr + ' ' + timeStr;
                $('#preview-date').text(fullFormatted);
                $('#preview-sig-datetime-val').text(fullFormatted);
            }
        }
    });

    $('#recipient_name').on('input change', function() {
        $('#preview-recipient-name').text($(this).val() || '[Recipient Name]');
    });

    $('#recipient_designation').on('input change', function() {
        $('#preview-recipient-designation').text($(this).val());
    });

    $('#recipient_company').on('input change', function() {
        $('#preview-recipient-company').text($(this).val());
    });

    $('#recipient_address').on('input change', function() {
        $('#preview-recipient-address').text($(this).val());
    });

    $('#recipient_email').on('input change', function() {
        var email = $(this).val();
        $('#preview-recipient-email').text(email ? 'Email: ' + email : '');
    });

    $('#subject').on('input change', function() {
        $('#preview-subject').text($(this).val() || '[LETTER SUBJECT]');
    });

    $('#content').on('input change', function() {
        $('#preview-body-content').text($(this).val() || '[Letter Body Content will dynamically render here as you type...]');
    });

    $('#signatory_name').on('input change', function() {
        $('#preview-signatory-name').text($(this).val() || '[Signatory Name]');
    });

    $('#signatory_designation').on('input change', function() {
        $('#preview-signatory-designation').text($(this).val() || '[Designation]');
    });
});
</script>
@endsection
