@php
    $isEdit = isset($slip);
    $existingItems = $isEdit ? $slip->items : collect();
    $rows = old('items');
    if ($rows === null) {
        if ($isEdit && $existingItems->count() > 0) {
            $rows = $existingItems->map(fn($i) => [
                'particular_name' => $i->particular_name,
                'amount' => $i->amount > 0 ? (float) $i->amount : '',
                'bulty_id' => $i->bulty_id,
                'lr_no' => $i->lr_no,
            ])->toArray();
        } else {
            $rows = collect($defaultParticulars)->map(fn($name) => [
                'particular_name' => $name,
                'amount' => '',
                'bulty_id' => '',
                'lr_no' => '',
            ])->toArray();
        }
    }

    $existingDeductions = $isEdit ? $slip->deductionItems : collect();
    $deductionRows = old('deductions');
    if ($deductionRows === null) {
        if ($isEdit && $existingDeductions->count() > 0) {
            $deductionRows = $existingDeductions->map(fn($d) => [
                'particular_name' => $d->particular_name,
                'amount' => $d->amount > 0 ? (float) $d->amount : '',
            ])->toArray();
        } else {
            $deductionRows = [
                ['particular_name' => '', 'amount' => ''],
            ];
        }
    }
    $selectedCompanyId = old('company_id', $isEdit ? $slip->company_id : auth()->user()->company_id);
    $selectedBranchId = old('branch_id', $isEdit ? $slip->branch_id : (session('current_branch_id') !== 'all' ? session('current_branch_id') : auth()->user()->branch_id));
    $selectedCompanyName = $companies->firstWhere('id', $selectedCompanyId)?->name ?? ($isEdit ? ($slip->company?->name ?? '') : '');
    $selectedBranchName = $branches->firstWhere('id', $selectedBranchId)?->name ?? ($isEdit ? ($slip->branch?->name ?? '') : '');
@endphp

@if($errors->any())
    <div class="alert alert-danger shadow-sm mb-3">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Dynamic Selected Company / Branch Header Banner --}}
<div class="card border-0 shadow-sm mb-3" style="background: #fff8c5; border-left: 4px solid #f59e0b !important;">
    <div class="card-body py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <div class="fw-bold text-dark fs-5 text-uppercase" id="slip_header_company_name">
                {{ $selectedCompanyName ?: 'Select Company' }}
            </div>
            <div class="small fw-semibold text-dark" id="slip_header_branch_name">
                {{ $selectedBranchName ? 'Branch: ' . strtoupper($selectedBranchName) : 'Branch: Not Selected' }}
            </div>
        </div>
        <span class="badge bg-warning text-dark fw-semibold">Advance Slip Header Preview</span>
    </div>
</div>

<div class="row g-4">
    {{-- Left: Slip Metadata --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">
                <i class="bx bx-car me-1 text-primary"></i> Trip &amp; Vehicle Details
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Slip No</label>
                        <input type="text" name="slip_no" class="form-control form-control-sm" value="{{ old('slip_no', $isEdit ? $slip->slip_no : $nextSlipNo) }}" {{ $isEdit ? 'readonly' : '' }}>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">तारीख (Date) <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control form-control-sm" value="{{ old('date', $isEdit ? $slip->date?->format('Y-m-d') : date('Y-m-d')) }}" required>
                    </div>

                    @if($companies->count() > 0)
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Company</label>
                            <select name="company_id" id="slip_company_id" class="form-select form-select-sm">
                                <option value="">Select Company</option>
                                @foreach($companies as $c)
                                    <option value="{{ $c->id }}" {{ $selectedCompanyId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="{{ $companies->count() > 0 ? 'col-md-6' : 'col-12' }}">
                        <label class="form-label small fw-semibold">Branch</label>
                        <select name="branch_id" id="slip_branch_id" class="form-select form-select-sm">
                            <option value="">Select Branch</option>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}" data-company-id="{{ $b->company_id }}" {{ $selectedBranchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 position-relative">
                        <label class="form-label small fw-semibold">गाड़ी नंबर (Vehicle No) <span class="text-danger">*</span></label>
                        <input type="hidden" name="vehicle_id" id="slip_vehicle_id" value="{{ old('vehicle_id', $isEdit ? $slip->vehicle_id : '') }}">
                        <input type="text" name="vehicle_number" id="slip_vehicle_number" class="form-control form-control-sm text-uppercase fw-bold bg-warning bg-opacity-10" placeholder="Search or type vehicle no..." autocomplete="off" value="{{ old('vehicle_number', $isEdit ? $slip->vehicle_number : '') }}" required>
                        <div id="slip_vehicle_suggestions" class="list-group position-absolute w-100 shadow-sm" style="z-index: 1050; display:none; max-height: 220px; overflow-y: auto;"></div>
                    </div>

                    <div class="col-12 position-relative">
                        <label class="form-label small fw-semibold">ड्राइवर नाम (Driver Name)</label>
                        <input type="hidden" name="driver_id" id="slip_driver_id" value="{{ old('driver_id', $isEdit ? $slip->driver_id : '') }}">
                        <input type="text" name="driver_name" id="slip_driver_name" class="form-control form-control-sm" placeholder="Search or type driver name..." autocomplete="off" value="{{ old('driver_name', $isEdit ? $slip->driver_name : '') }}">
                        <div id="slip_driver_suggestions" class="list-group position-absolute w-100 shadow-sm" style="z-index: 1050; display:none; max-height: 220px; overflow-y: auto;"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">डीजल लिटर (Diesel Liter)</label>
                        <input type="text" name="diesel_liter" class="form-control form-control-sm" placeholder="NO or Liters" value="{{ old('diesel_liter', $isEdit ? $slip->diesel_liter : 'NO') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">पंप लोकेशन (Pump Location)</label>
                        <input type="text" name="pump_location" class="form-control form-control-sm" placeholder="NO or Pump" value="{{ old('pump_location', $isEdit ? $slip->pump_location : 'NO') }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Origin (From)</label>
                        <input type="text" name="origin" id="slip_origin" class="form-control form-control-sm text-uppercase" placeholder="BORGAON" value="{{ old('origin', $isEdit ? $slip->origin : 'BORGAON') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Destination (To)</label>
                        <input type="text" name="destination" id="slip_destination" class="form-control form-control-sm text-uppercase" placeholder="SITALPUR BIHAR" value="{{ old('destination', $isEdit ? $slip->destination : '') }}">
                    </div>

                    <div class="col-12 position-relative">
                        <label class="form-label small fw-semibold">Primary L.R. No</label>
                        <input type="hidden" name="primary_bulty_id" id="slip_primary_bulty_id" value="{{ old('primary_bulty_id', $isEdit ? $slip->primary_bulty_id : '') }}">
                        <div class="input-group input-group-sm">
                            <input type="text" name="primary_lr_no" id="slip_primary_lr_no" class="form-control text-uppercase fw-bold bg-warning bg-opacity-10" placeholder="Search LR e.g. RURP/229" autocomplete="off" value="{{ old('primary_lr_no', $isEdit ? $slip->primary_lr_no : '') }}">
                            <button type="button" class="btn btn-outline-secondary" id="btn_fill_blank_lrs" title="Fill empty row LRs with Primary LR">
                                <i class="bx bx-copy-alt"></i>
                            </button>
                        </div>
                        <div id="slip_lr_suggestions" class="list-group position-absolute w-100 shadow-sm" style="z-index: 1050; display:none; max-height: 220px; overflow-y: auto;"></div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">STAFF</label>
                        <input type="text" name="staff_name" class="form-control form-control-sm text-uppercase" value="{{ old('staff_name', $isEdit ? $slip->staff_name : auth()->user()->name) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Remarks</label>
                        <textarea name="remarks" rows="2" class="form-control form-control-sm" placeholder="Optional notes...">{{ old('remarks', $isEdit ? $slip->remarks : '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Particulars & Totals --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bx bx-list-ul me-1 text-primary"></i> Advance &amp; Expense Particulars (LR-wise)</span>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btn_add_particular_row">
                    <i class="bx bx-plus me-1"></i> Add Custom Row
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0" id="particulars_table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 48%;">Particulars (विवरण)</th>
                            <th style="width: 22%;">Amount (₹)</th>
                            <th style="width: 24%;">L.R. No.</th>
                            <th style="width: 6%;" class="text-center">#</th>
                        </tr>
                    </thead>
                    <tbody id="particulars_tbody">
                        @foreach($rows as $idx => $row)
                            <tr>
                                <td>
                                    <input type="text" name="items[{{ $idx }}][particular_name]" class="form-control form-control-sm border-0 fw-semibold" value="{{ $row['particular_name'] ?? '' }}" placeholder="Particular name">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="0" name="items[{{ $idx }}][amount]" class="form-control form-control-sm text-end item-amount-input" value="{{ $row['amount'] ?? '' }}" placeholder="0">
                                </td>
                                <td>
                                    <input type="hidden" name="items[{{ $idx }}][bulty_id]" value="{{ $row['bulty_id'] ?? '' }}">
                                    <input type="text" name="items[{{ $idx }}][lr_no]" class="form-control form-control-sm text-uppercase item-lr-input bg-warning bg-opacity-10" value="{{ $row['lr_no'] ?? '' }}" placeholder="LR No">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row" title="Remove">
                                        <i class="bx bx-x fs-5"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tbody class="table-light">
                        <tr>
                            <th class="text-end">कुल एडवांस (Gross Total)</th>
                            <th>
                                <input type="text" id="display_gross_advance" class="form-control form-control-sm text-end fw-bold bg-white" value="0.00" readonly>
                            </th>
                            <th colspan="2"></th>
                        </tr>
                        <tr>
                            <th class="text-end">HP PUMP ADVANCE (-)</th>
                            <th>
                                <input type="number" step="0.01" min="0" name="hp_pump_advance" id="hp_pump_advance" class="form-control form-control-sm text-end text-danger fw-semibold" value="{{ old('hp_pump_advance', $isEdit ? ($slip->hp_pump_advance > 0 ? (float) $slip->hp_pump_advance : '') : '') }}" placeholder="0">
                            </th>
                            <th colspan="2" class="small text-muted">Deducted from Gross</th>
                        </tr>
                        <tr>
                            <th class="text-end">3 BALTI KA PAISS (-)</th>
                            <th>
                                <input type="number" step="0.01" min="0" name="three_bulty_amount" id="three_bulty_amount" class="form-control form-control-sm text-end text-danger fw-semibold" value="{{ old('three_bulty_amount', $isEdit ? ($slip->three_bulty_amount > 0 ? (float) $slip->three_bulty_amount : '') : '') }}" placeholder="0">
                            </th>
                            <th colspan="2" class="small text-muted">Deducted from Gross</th>
                        </tr>
                        <tr class="table-warning">
                            <th colspan="2" class="text-start py-2">
                                <i class="bx bx-minus-circle text-danger me-1"></i> Additional Less / Deduction Items (-)
                            </th>
                            <th colspan="2" class="text-end py-2">
                                <button type="button" class="btn btn-xs btn-outline-danger" id="btn_add_deduction_row">
                                    <i class="bx bx-plus"></i> Add More
                                </button>
                            </th>
                        </tr>
                    </tbody>
                    <tbody id="deductions_tbody">
                            @foreach($deductionRows as $dIdx => $dRow)
                                <tr>
                                    <td>
                                        <input type="text" name="deductions[{{ $dIdx }}][particular_name]" class="form-control form-control-sm border-0 fw-semibold" value="{{ $dRow['particular_name'] ?? '' }}" placeholder="Less / Deduction description (e.g. Toll, Diesel, Penalty)">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" name="deductions[{{ $dIdx }}][amount]" class="form-control form-control-sm text-end text-danger fw-semibold deduction-amount-input" value="{{ $dRow['amount'] ?? '' }}" placeholder="0">
                                    </td>
                                    <td class="small text-muted text-center">Less (-)</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-deduction-row" title="Remove">
                                            <i class="bx bx-x fs-5"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th class="text-end">Calculated Total Less (-)</th>
                            <th>
                                <input type="text" id="display_calculated_less" class="form-control form-control-sm text-end fw-semibold text-danger bg-white" value="0.00" readonly>
                            </th>
                            <th colspan="2" class="small text-muted">Auto sum of all deductions</th>
                        </tr>
                        <tr>
                            <th class="text-end">Editable Less / Adjustment (-)</th>
                            <th>
                                <input type="number" step="0.01" min="0" name="manual_less_amount" id="manual_less_amount" class="form-control form-control-sm text-end fw-bold text-danger" value="{{ old('manual_less_amount', $isEdit && $slip->manual_less_amount !== null ? (float) $slip->manual_less_amount : '') }}" placeholder="Auto (leave blank)">
                            </th>
                            <th colspan="2">
                                <button type="button" class="btn btn-xs btn-outline-secondary" id="btn_reset_manual_less" title="Use calculated less">
                                    <i class="bx bx-reset"></i> Auto
                                </button>
                                <span class="small text-muted ms-1">Override total less</span>
                            </th>
                        </tr>
                        <tr class="table-success">
                            <th class="text-end fs-6">कुल एडवांस (Net Advance)</th>
                            <th>
                                <input type="text" id="display_net_advance" class="form-control form-control-sm text-end fw-bold text-success bg-white" value="0.00" readonly>
                            </th>
                            <th colspan="2"></th>
                        </tr>
                        </tfoot>
                </table>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                <a href="{{ route('admin.transport.lr-advance-slips.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bx bx-save me-1"></i> {{ $isEdit ? 'Update Slip' : 'Save Slip' }}
                </button>
            </div>
        </div>
    </div>
</div>

@section('script')
<script>
$(function() {
    let rowIdx = {{ count($rows) }};
    let deductionIdx = {{ count($deductionRows) }};

    function updateCompanyBranchPreview() {
        const $comp = $('#slip_company_id');
        const $br = $('#slip_branch_id');
        const compText = $comp.length && $comp.val() ? $comp.find('option:selected').text().trim() : '{{ $selectedCompanyName }}';
        const brText = $br.length && $br.val() ? $br.find('option:selected').text().trim() : '';

        $('#slip_header_company_name').text(compText ? compText.toUpperCase() : 'SELECT COMPANY');
        $('#slip_header_branch_name').text(brText ? ('Branch: ' + brText.toUpperCase()) : 'Branch: Not Selected');
    }

    function filterBranchesByCompany() {
        const compId = $('#slip_company_id').val();
        const $branch = $('#slip_branch_id');
        if (!$branch.length) return;
        let currentVisible = false;
        $branch.find('option').each(function() {
            const val = $(this).val();
            if (!val) return;
            const optCompId = String($(this).data('company-id') || '');
            const show = !compId || optCompId === String(compId);
            $(this).toggle(show).prop('disabled', !show);
            if (show && String(val) === String($branch.val())) {
                currentVisible = true;
            }
        });
        if ($branch.val() && !currentVisible) {
            $branch.val('');
        }
        updateCompanyBranchPreview();
    }

    $('#slip_company_id').on('change', filterBranchesByCompany);
    $('#slip_branch_id').on('change', updateCompanyBranchPreview);
    filterBranchesByCompany();

    function recalcSlipTotals() {
        let gross = 0;
        $('.item-amount-input').each(function() {
            const v = parseFloat($(this).val());
            if (!isNaN(v) && v > 0) gross += v;
        });
        const hpPump = parseFloat($('#hp_pump_advance').val()) || 0;
        const threeBulty = parseFloat($('#three_bulty_amount').val()) || 0;
        let customDeductions = 0;
        $('.deduction-amount-input').each(function() {
            const v = parseFloat($(this).val());
            if (!isNaN(v) && v > 0) customDeductions += v;
        });
        const calculatedLess = hpPump + threeBulty + customDeductions;
        const manualRaw = $('#manual_less_amount').val();
        const effectiveLess = (manualRaw !== '' && !isNaN(parseFloat(manualRaw)))
            ? parseFloat(manualRaw)
            : calculatedLess;
        const net = gross - effectiveLess;

        $('#display_gross_advance').val(gross.toFixed(2));
        $('#display_calculated_less').val(calculatedLess.toFixed(2));
        $('#display_net_advance').val(net.toFixed(2));
    }

    $(document).on('input', '.item-amount-input, #hp_pump_advance, #three_bulty_amount, .deduction-amount-input, #manual_less_amount', recalcSlipTotals);
    $('#btn_reset_manual_less').on('click', function() {
        $('#manual_less_amount').val('');
        recalcSlipTotals();
    });
    recalcSlipTotals();

    $('#btn_add_deduction_row').on('click', function() {
        const idx = deductionIdx++;
        const tr = `<tr>
            <td><input type="text" name="deductions[${idx}][particular_name]" class="form-control form-control-sm border-0 fw-semibold" placeholder="Less / Deduction description (e.g. Toll, Diesel, Penalty)"></td>
            <td><input type="number" step="0.01" min="0" name="deductions[${idx}][amount]" class="form-control form-control-sm text-end text-danger fw-semibold deduction-amount-input" placeholder="0"></td>
            <td class="small text-muted text-center">Less (-)</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-deduction-row" title="Remove"><i class="bx bx-x fs-5"></i></button>
            </td>
        </tr>`;
        $('#deductions_tbody').append(tr);
    });

    $(document).on('click', '.btn-remove-deduction-row', function() {
        $(this).closest('tr').remove();
        recalcSlipTotals();
    });

    $('#btn_add_particular_row').on('click', function() {
        const idx = rowIdx++;
        const tr = `<tr>
            <td><input type="text" name="items[${idx}][particular_name]" class="form-control form-control-sm border-0 fw-semibold" placeholder="Particular name"></td>
            <td><input type="number" step="0.01" min="0" name="items[${idx}][amount]" class="form-control form-control-sm text-end item-amount-input" placeholder="0"></td>
            <td>
                <input type="hidden" name="items[${idx}][bulty_id]" value="">
                <input type="text" name="items[${idx}][lr_no]" class="form-control form-control-sm text-uppercase item-lr-input bg-warning bg-opacity-10" placeholder="LR No">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-link text-danger p-0 btn-remove-row" title="Remove"><i class="bx bx-x fs-5"></i></button>
            </td>
        </tr>`;
        $('#particulars_tbody').append(tr);
    });

    $(document).on('click', '.btn-remove-row', function() {
        $(this).closest('tr').remove();
        recalcSlipTotals();
    });

    // Vehicle Search
    let vTimer = null;
    $('#slip_vehicle_number').on('input', function() {
        $('#slip_vehicle_id').val('');
        const term = $(this).val().trim();
        clearTimeout(vTimer);
        if (term.length < 2) { $('#slip_vehicle_suggestions').hide().empty(); return; }
        vTimer = setTimeout(function() {
            $.get("{{ route('admin.masters.vehicles.search') }}", { term: term }, function(vehicles) {
                if (!Array.isArray(vehicles) || vehicles.length === 0) {
                    $('#slip_vehicle_suggestions').hide().empty();
                    return;
                }
                let html = '';
                vehicles.forEach(v => {
                    html += `<a href="javascript:void(0)" class="list-group-item list-group-item-action py-1 px-2 small slip-v-item" data-id="${v.id}" data-num="${v.vehicle_number}">${v.vehicle_number} <span class="text-muted">(${v.vehicle_type || ''})</span></a>`;
                });
                $('#slip_vehicle_suggestions').html(html).show();
            });
        }, 200);
    });

    $(document).on('click', '.slip-v-item', function() {
        $('#slip_vehicle_id').val($(this).data('id'));
        $('#slip_vehicle_number').val($(this).data('num'));
        $('#slip_vehicle_suggestions').hide().empty();
    });

    // Driver Search
    let dTimer = null;
    $('#slip_driver_name').on('input', function() {
        $('#slip_driver_id').val('');
        const term = $(this).val().trim();
        clearTimeout(dTimer);
        if (term.length < 2) { $('#slip_driver_suggestions').hide().empty(); return; }
        dTimer = setTimeout(function() {
            $.get("{{ route('admin.masters.drivers.search') }}", { term: term }, function(drivers) {
                if (!Array.isArray(drivers) || drivers.length === 0) {
                    $('#slip_driver_suggestions').hide().empty();
                    return;
                }
                let html = '';
                drivers.forEach(d => {
                    html += `<a href="javascript:void(0)" class="list-group-item list-group-item-action py-1 px-2 small slip-d-item" data-id="${d.id}" data-name="${d.name}">${d.name} <span class="text-muted">${d.phone || ''}</span></a>`;
                });
                $('#slip_driver_suggestions').html(html).show();
            });
        }, 200);
    });

    $(document).on('click', '.slip-d-item', function() {
        $('#slip_driver_id').val($(this).data('id'));
        $('#slip_driver_name').val($(this).data('name'));
        $('#slip_driver_suggestions').hide().empty();
    });

    // Primary LR Search
    let lrTimer = null;
    let lrResults = [];
    $('#slip_primary_lr_no').on('input', function() {
        $('#slip_primary_bulty_id').val('');
        const term = $(this).val().trim();
        clearTimeout(lrTimer);
        if (term.length < 2) { $('#slip_lr_suggestions').hide().empty(); return; }
        lrTimer = setTimeout(function() {
            $.get("{{ route('admin.transport.lr-advance-slips.search-lrs') }}", { term: term }, function(items) {
                lrResults = Array.isArray(items) ? items : [];
                if (lrResults.length === 0) { $('#slip_lr_suggestions').hide().empty(); return; }
                let html = '';
                lrResults.forEach((b, idx) => {
                    html += `<a href="javascript:void(0)" class="list-group-item list-group-item-action py-1 px-2 small slip-lr-item" data-index="${idx}">
                        <strong>${b.lr_no}</strong> — ${b.vehicle_number || ''} (${b.origin || ''} → ${b.destination || ''})
                    </a>`;
                });
                $('#slip_lr_suggestions').html(html).show();
            });
        }, 200);
    });

    $(document).on('click', '.slip-lr-item', function() {
        const b = lrResults[$(this).data('index')];
        if (b) {
            $('#slip_primary_bulty_id').val(b.id);
            $('#slip_primary_lr_no').val(b.lr_no);
            if (b.vehicle_number && !$('#slip_vehicle_number').val()) {
                $('#slip_vehicle_id').val(b.vehicle_id || '');
                $('#slip_vehicle_number').val(b.vehicle_number);
            }
            if (b.driver_name && !$('#slip_driver_name').val()) {
                $('#slip_driver_id').val(b.driver_id || '');
                $('#slip_driver_name').val(b.driver_name);
            }
            if (b.origin) $('#slip_origin').val(b.origin);
            if (b.destination) $('#slip_destination').val(b.destination);
        }
        $('#slip_lr_suggestions').hide().empty();
    });

    $('#btn_fill_blank_lrs').on('click', function() {
        const primaryLr = $('#slip_primary_lr_no').val().trim();
        if (!primaryLr) return;
        $('#particulars_tbody tr').each(function() {
            const amt = parseFloat($(this).find('.item-amount-input').val()) || 0;
            const $lr = $(this).find('.item-lr-input');
            if (amt > 0 && !$lr.val().trim()) {
                $lr.val(primaryLr);
            }
        });
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.position-relative').length) {
            $('#slip_vehicle_suggestions, #slip_driver_suggestions, #slip_lr_suggestions').hide();
        }
    });
});
</script>
@endsection
