@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-file"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Edit Bill Format: {{ $billFormat->format_name }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.bill-formats.index') }}">Bill Formats</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.bill-formats.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Form Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-edit me-2"></i>Update Bill Format</h5>
            <span class="billing-panel-count">Required *</span>
        </div>
        <div class="card-body p-3">
            <form action="{{ route('admin.masters.bill-formats.update', $billFormat->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.masters.bill-formats._form', ['format' => $billFormat])
                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.masters.bill-formats.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Update Format</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(function () {
    var selectedCompanyId = {{ $billFormat->company_id ?? 'null' }};

    function loadDepots(companySelect, depotSelect, selectedId) {
        var companyId = companySelect.val();
        depotSelect.find('option:not([value=""])').remove();
        if (companyId) {
            $.get('{{ route("admin.masters.bill-formats.get-depots") }}', { company_id: companyId }, function (data) {
                $.each(data, function (i, d) {
                    var sel = selectedId == d.id ? 'selected' : '';
                    depotSelect.append('<option value="' + d.id + '" ' + sel + '>' + d.name + '</option>');
                });
            });
        }
    }

    function loadParties(companySelect, partySelect, selectedId) {
        var companyId = companySelect.val();
        partySelect.find('option:not([value=""])').remove();
        if (companyId) {
            $.get('{{ route("admin.masters.bill-formats.get-parties") }}', { company_id: companyId }, function (data) {
                $.each(data, function (i, p) {
                    var sel = selectedId == p.id ? 'selected' : '';
                    partySelect.append('<option value="' + p.id + '" ' + sel + '>' + p.name + '</option>');
                });
            });
        }
    }

    if (selectedCompanyId) {
        loadDepots($('select[name="company_id"]'), $('select[name="depot_id"]'), {{ $billFormat->depot_id ?? 'null' }});
        loadParties($('select[name="company_id"]'), $('select[name="party_id"]'), {{ $billFormat->party_id ?? 'null' }});
    }

    $('select[name="company_id"]').on('change', function () {
        loadDepots($(this), $('select[name="depot_id"]'), null);
        loadParties($(this), $('select[name="party_id"]'), null);
    });
});
</script>
@endsection
