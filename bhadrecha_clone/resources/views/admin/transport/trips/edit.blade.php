@extends('admin.layouts.app')

@section('style')
<style>
.table-sm-compact > :not(caption) > * > * { padding: .2rem .3rem; font-size: .75rem; white-space: nowrap; }

.trip-create-hero {
    background:
        radial-gradient(circle at 90% 18%, rgba(253, 85, 35, 0.24) 0%, transparent 42%),
        linear-gradient(135deg, #041E25 0%, #062E39 58%, #0A4150 100%);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 13px;
    padding: 1.15rem 1.4rem;
    color: #ffffff;
    box-shadow: 0 6px 22px rgba(4, 30, 37, 0.14);
    margin-bottom: 1.25rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}
.trip-lr-pill {
    background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
    color: #ffffff;
    padding: 0.32rem 0.85rem;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 700;
    box-shadow: 0 3px 10px rgba(253, 85, 35, 0.3);
}
.trip-create-hero .breadcrumb-item,
.trip-create-hero .breadcrumb-item a {
    color: #CBD5E1 !important;
    text-decoration: none;
    font-size: 0.78rem;
}
.trip-create-hero .breadcrumb-item a:hover { color: #FF8A65 !important; }
.trip-create-hero .breadcrumb-item.active { color: #FF8A65 !important; font-weight: 600; }
.btn-hero-back {
    height: 36px;
    padding: 0 0.9rem;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.18);
    color: #FFFFFF !important;
    font-size: 0.79rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    text-decoration: none !important;
    transition: all 0.15s ease;
}
.btn-hero-back:hover {
    background: #FD5523;
    border-color: #FD5523;
    color: #FFFFFF !important;
}

.trip-form-wrap .card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0 !important;
    border-top: 3px solid #062E39 !important;
    border-radius: 12px !important;
    box-shadow: 0 2px 10px rgba(6, 46, 57, 0.04) !important;
}
.trip-form-wrap .card-body > h6.fw-bold,
.trip-form-wrap .card-body > .d-flex h6.fw-bold {
    color: #062E39;
    font-size: 0.96rem;
    border-left: 3.5px solid #FD5523;
    padding-left: 0.65rem;
}
.trip-form-wrap .bilty-info-tile {
    background: #F8FAFC;
    border: 1px solid #F1F5F9;
    border-radius: 8px;
    padding: 0.45rem 0.7rem;
    margin-bottom: 0;
    color: #0F172A;
    font-size: 0.85rem;
}
.trip-form-wrap .form-label {
    font-size: 0.76rem;
    font-weight: 600;
    color: #475569;
    margin-bottom: 0.3rem;
}
.trip-form-wrap .form-control,
.trip-form-wrap .form-select {
    min-height: 38px;
    height: auto !important;
    padding: 0.42rem 0.75rem !important;
    line-height: 1.45 !important;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    font-size: 0.83rem;
    color: #0F172A;
    background-color: #F8FAFC;
    transition: all 0.15s ease;
}
.trip-form-wrap .form-select {
    padding-right: 2.15rem !important;
}
.trip-form-wrap .form-control:focus,
.trip-form-wrap .form-select:focus {
    background-color: #FFFFFF;
    border-color: #062E39;
    box-shadow: 0 0 0 3px rgba(6, 46, 57, 0.09);
}
.trip-form-wrap .form-control[readonly] {
    background-color: #F1F5F9;
    font-weight: 700;
    color: #062E39;
}
.trip-form-wrap .detail-entry {
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-left: 3.5px solid #062E39 !important;
    border-radius: 10px !important;
}
.trip-summary-tile {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-bottom: 3px solid #062E39;
    border-radius: 10px;
    padding: 0.65rem 0.85rem;
    transition: all 0.15s ease;
}
.trip-summary-tile:hover {
    border-color: #CBD5E1;
    box-shadow: 0 4px 12px rgba(6, 46, 57, 0.06);
}
.trip-summary-tile .summary-lbl {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748B;
    display: flex;
    align-items: center;
    gap: 0.35rem;
    margin-bottom: 0.3rem;
}
.trip-summary-tile .summary-input-wrap {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}
.trip-summary-tile .summary-currency {
    font-size: 0.95rem;
    font-weight: 800;
    color: #062E39;
}
.trip-summary-tile input.form-control[readonly] {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    padding: 0 !important;
    min-height: 26px !important;
    font-size: 1.05rem !important;
    font-weight: 800 !important;
    color: #062E39 !important;
}
.trip-submit-bar {
    background:
        radial-gradient(circle at 90% 20%, rgba(253, 85, 35, 0.24) 0%, transparent 45%),
        linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
    border-radius: 12px;
    padding: 1rem 1.35rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.85rem;
    box-shadow: 0 6px 22px rgba(4, 30, 37, 0.16);
    margin-bottom: 1.5rem;
}
.btn-trip-save {
    height: 40px;
    padding: 0 1.4rem;
    border-radius: 9px;
    background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
    border: none;
    color: #FFFFFF !important;
    font-size: 0.86rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    box-shadow: 0 4px 14px rgba(253, 85, 35, 0.35);
    cursor: pointer;
    transition: all 0.16s ease;
}
.btn-trip-save:hover {
    box-shadow: 0 6px 18px rgba(253, 85, 35, 0.45);
    transform: translateY(-1px);
}
/* Sleek Soft-Tinted Action & Remove Buttons */
.trip-form-wrap .btn-sm.btn-outline-success {
    background: rgba(16, 185, 129, 0.1) !important;
    border: 1px solid rgba(16, 185, 129, 0.3) !important;
    color: #059669 !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    padding: 0.38rem 0.85rem !important;
    box-shadow: none !important;
}
.trip-form-wrap .btn-sm.btn-outline-success:hover {
    background: #10B981 !important;
    border-color: #10B981 !important;
    color: #FFFFFF !important;
}
.trip-form-wrap .btn-sm.btn-outline-secondary {
    background: #F8FAFC !important;
    border: 1px solid #CBD5E1 !important;
    color: #334155 !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    padding: 0.38rem 0.85rem !important;
    box-shadow: none !important;
}
.trip-form-wrap .btn-sm.btn-outline-secondary:hover {
    background: #062E39 !important;
    border-color: #062E39 !important;
    color: #FFFFFF !important;
}
.trip-form-wrap .btn-sm.btn-outline-info {
    background: rgba(14, 165, 233, 0.1) !important;
    border: 1px solid rgba(14, 165, 233, 0.3) !important;
    color: #0284C7 !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    padding: 0.38rem 0.85rem !important;
    box-shadow: none !important;
}
.trip-form-wrap .btn-sm.btn-outline-info:hover {
    background: #0284C7 !important;
    border-color: #0284C7 !important;
    color: #FFFFFF !important;
}
.trip-form-wrap .btn-sm.btn-outline-primary {
    background: linear-gradient(135deg, #062E39 0%, #0A4150 100%) !important;
    border: 1px solid #062E39 !important;
    color: #FFFFFF !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    padding: 0.38rem 0.9rem !important;
    box-shadow: 0 2px 8px rgba(6, 46, 57, 0.18) !important;
}
.trip-form-wrap .btn-sm.btn-outline-primary:hover {
    background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%) !important;
    border-color: #FD5523 !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 12px rgba(253, 85, 35, 0.3) !important;
}
.trip-form-wrap .btn-sm.btn-outline-danger {
    background: rgba(239, 68, 68, 0.09) !important;
    border: 1px solid rgba(239, 68, 68, 0.25) !important;
    color: #DC2626 !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    padding: 0.36rem 0.85rem !important;
    box-shadow: none !important;
}
.trip-form-wrap .btn-sm.btn-outline-danger:hover {
    background: #EF4444 !important;
    border-color: #EF4444 !important;
    color: #FFFFFF !important;
}
@media (max-width: 767.98px) {
    .trip-create-hero { padding: 1rem; }
    .trip-form-wrap .card-body { padding: 1rem !important; }
}
</style>
@endsection

@section('content')
<div class="container-fluid flex-grow-1 container-p-y trip-form-wrap" style="overflow-x:hidden;">
    <div class="trip-create-hero">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                <span class="trip-lr-pill">{{ $trip->builty->lr_no ?? ('Trip #' . $trip->id) }}</span>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.transport.trips.index') }}">Trips</a></li>
                        <li class="breadcrumb-item active">Edit Trip</li>
                    </ol>
                </nav>
            </div>
            <h4 class="fw-bold text-white mb-0" style="font-size: 1.3rem;">Edit Trip</h4>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.transport.trips.show', $trip->id) }}" class="btn-hero-back">
                <i class="bx bx-show"></i>
                <span>View Trip</span>
            </a>
            <a href="{{ route('admin.transport.trips.index') }}" class="btn-hero-back">
                <i class="bx bx-arrow-back"></i>
                <span>Back to Trips</span>
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.transport.trips.update', $trip->id) }}">
        @csrf @method('PUT')

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Bilty Information</h6>
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <label class="form-label small text-muted">LR No</label>
                        <p class="fw-semibold bilty-info-tile">{{ $trip->builty->lr_no }}</p>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small text-muted">Date</label>
                        <p class="fw-semibold bilty-info-tile">{{ $trip->builty->lr_date ? date('d M Y', strtotime($trip->builty->lr_date)) : '-' }}</p>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small text-muted">Consignor</label>
                        <p class="fw-semibold bilty-info-tile">{{ $trip->builty->consignor->name ?? '-' }}</p>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small text-muted">Consignee</label>
                        <p class="fw-semibold bilty-info-tile">{{ $trip->builty->consignee->name ?? '-' }}</p>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small text-muted">From</label>
                        <p class="fw-semibold bilty-info-tile">{{ $trip->builty->originCity->name ?? '-' }}</p>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small text-muted">To</label>
                        <p class="fw-semibold bilty-info-tile">{{ $trip->builty->destinationCity->name ?? '-' }}</p>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small text-muted">Total Amount</label>
                        <p class="fw-semibold bilty-info-tile" style="color: #062E39;">₹{{ number_format($trip->builty->total_amount, 2) }}</p>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small text-muted">Advance Amount</label>
                        <p class="fw-semibold bilty-info-tile" style="color: #059669;">₹{{ number_format($trip->builty->advance_amount, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Trip Summary</h6>
                <div class="row g-2 g-md-3">
                    <div class="col-6 col-sm-4 col-lg">
                        <div class="trip-summary-tile" style="border-bottom-color: #062E39;">
                            <div class="summary-lbl"><i class="bx bx-credit-card" style="color: #062E39;"></i> Fast Tag</div>
                            <div class="summary-input-wrap">
                                <span class="summary-currency">₹</span>
                                <input type="number" step="0.01" name="fasttag_total_amount" id="fasttag_total_amount" class="form-control" value="{{ old('fasttag_total_amount', $trip->fasttag_total_amount) }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-4 col-lg">
                        <div class="trip-summary-tile" style="border-bottom-color: #FD5523;">
                            <div class="summary-lbl"><i class="bx bx-gas-pump" style="color: #FD5523;"></i> Fuel</div>
                            <div class="summary-input-wrap">
                                <span class="summary-currency" style="color: #FD5523;">₹</span>
                                <input type="number" step="0.01" name="fuel_amount" id="fuel_amount" class="form-control" value="{{ old('fuel_amount', $trip->fuel_amount) }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-4 col-lg">
                        <div class="trip-summary-tile" style="border-bottom-color: #64748B;">
                            <div class="summary-lbl"><i class="bx bx-wallet" style="color: #64748B;"></i> Other</div>
                            <div class="summary-input-wrap">
                                <span class="summary-currency">₹</span>
                                <input type="number" step="0.01" name="other_amount" id="other_amount" class="form-control" value="{{ old('other_amount', $trip->other_amount) }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-lg">
                        <div class="trip-summary-tile" style="border-bottom-color: #0284C7;">
                            <div class="summary-lbl"><i class="bx bx-water" style="color: #0284C7;"></i> AdBlue</div>
                            <div class="summary-input-wrap">
                                <span class="summary-currency" style="color: #0284C7;">₹</span>
                                <input type="number" step="0.01" name="adblue_total_amount" id="adblue_total_amount" class="form-control" value="{{ old('adblue_total_amount', $trip->adblue_total_amount) }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg">
                        <div class="trip-summary-tile" style="border-bottom-color: #10B981;">
                            <div class="summary-lbl"><i class="bx bx-money" style="color: #10B981;"></i> Advance</div>
                            <div class="summary-input-wrap">
                                <span class="summary-currency" style="color: #059669;">₹</span>
                                <input type="number" step="0.01" name="advance_total_amount" id="advance_total_amount" class="form-control" value="{{ old('advance_total_amount', $trip->advance_total_amount) }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Fast Tag Details</h6>
                    <div class="d-flex gap-2">
                        @if($trip->builty_id)
                        <button type="button" class="btn btn-sm btn-outline-success" id="syncBultyFastagBtn" title="Sync live toll from BlackBuck API">
                            <i class="bx bx-refresh me-1"></i> Sync FASTag
                        </button>
                        @endif
                        <a href="{{ route('admin.transport.trips.fast-tag.download-template') }}" class="btn btn-sm btn-outline-secondary"><i class="bx bx-download me-1"></i> Template</a>
                        <button type="button" class="btn btn-sm btn-outline-info" id="importFastTagBtn"><i class="bx bx-import me-1"></i> Import</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addFastTagRow"><i class="bx bx-plus me-1"></i> Add Row</button>
                    </div>
                </div>
                <input type="file" id="fastTagFileInput" accept=".xlsx,.xls,.csv" style="display:none">
                <div id="fastTagContainer">
                    @forelse($trip->fastTagDetails as $i => $ft)
                    <div class="detail-entry border rounded p-3 mb-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small">Transaction Time</label>
                                <input type="text" name="fast_tag_details[{{ $i }}][transaction_time]" class="form-control form-control-sm datetime-picker" placeholder="DD-Mon-YY hh:mm AM/PM" value="{{ $ft->transaction_time ? $ft->transaction_time->format('Y-m-d H:i') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Amount (₹)</label>
                                <input type="number" step="0.01" name="fast_tag_details[{{ $i }}][amount]" class="form-control form-control-sm fast-tag-amount" value="{{ $ft->amount }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Location</label>
                                <input type="text" name="fast_tag_details[{{ $i }}][location]" class="form-control form-control-sm" placeholder="Location" value="{{ $ft->location }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">One Way (₹)</label>
                                <input type="number" step="0.01" name="fast_tag_details[{{ $i }}][one_way]" class="form-control form-control-sm fast-tag-oneway" value="{{ $ft->one_way }}">
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-3">
                                <label class="form-label small">Description</label>
                                <input type="text" name="fast_tag_details[{{ $i }}][description]" class="form-control form-control-sm" placeholder="Description" value="{{ $ft->description }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Transaction ID</label>
                                <input type="text" name="fast_tag_details[{{ $i }}][transaction_id]" class="form-control form-control-sm" placeholder="Txn ID" value="{{ $ft->transaction_id }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Return (₹)</label>
                                <input type="number" step="0.01" name="fast_tag_details[{{ $i }}][return]" class="form-control form-control-sm fast-tag-return" value="{{ $ft->return }}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end justify-content-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="detail-entry border rounded p-3 mb-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small">Transaction Time</label>
                                <input type="text" name="fast_tag_details[0][transaction_time]" class="form-control form-control-sm datetime-picker" placeholder="DD-Mon-YY hh:mm AM/PM">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Amount (₹)</label>
                                <input type="number" step="0.01" name="fast_tag_details[0][amount]" class="form-control form-control-sm fast-tag-amount" value="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Location</label>
                                <input type="text" name="fast_tag_details[0][location]" class="form-control form-control-sm" placeholder="Location">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">One Way (₹)</label>
                                <input type="number" step="0.01" name="fast_tag_details[0][one_way]" class="form-control form-control-sm fast-tag-oneway" value="0">
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-3">
                                <label class="form-label small">Description</label>
                                <input type="text" name="fast_tag_details[0][description]" class="form-control form-control-sm" placeholder="Description">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Transaction ID</label>
                                <input type="text" name="fast_tag_details[0][transaction_id]" class="form-control form-control-sm" placeholder="Txn ID">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Return (₹)</label>
                                <input type="number" step="0.01" name="fast_tag_details[0][return]" class="form-control form-control-sm fast-tag-return" value="0">
                            </div>
                            <div class="col-md-3 d-flex align-items-end justify-content-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Fuel Details</h6>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.transport.trips.fuel-detail.download-template') }}" class="btn btn-sm btn-outline-secondary"><i class="bx bx-download me-1"></i> Template</a>
                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#importFuelModal"><i class="bx bx-import me-1"></i> Import</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addFuelRow"><i class="bx bx-plus me-1"></i> Add Row</button>
                    </div>
                </div>
                <div id="fuelContainer">
                    @forelse($trip->fuelDetails as $i => $fd)
                    <div class="fuel-entry border rounded p-3 mb-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small">Date</label>
                                <input type="date" max="9999-12-31" name="fuel_details[{{ $i }}][date]" class="form-control form-control-sm" value="{{ $fd->date ? $fd->date->format('Y-m-d') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Fuel Company</label>
                                <select name="fuel_details[{{ $i }}][fuel_company_id]" class="form-select form-select-sm fuel-company-select">
                                    <option value="">Select Company</option>
                                    @foreach($fuelCompanies as $company)
                                    <option value="{{ $company->id }}" {{ $fd->fuel_company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Fuel Pump</label>
                                <select name="fuel_details[{{ $i }}][fuel_pump_id]" class="form-select form-select-sm fuel-pump-select">
                                    <option value="">Select Pump</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Qty (L)</label>
                                <input type="number" step="0.01" name="fuel_details[{{ $i }}][quantity]" class="form-control form-control-sm fuel-quantity" value="{{ $fd->quantity }}">
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-3">
                                <label class="form-label small">Rate (₹)</label>
                                <input type="number" step="0.01" name="fuel_details[{{ $i }}][rate]" class="form-control form-control-sm fuel-rate" value="{{ $fd->rate }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Amount (₹)</label>
                                <input type="number" step="0.01" name="fuel_details[{{ $i }}][amount]" class="form-control form-control-sm fuel-amount" value="{{ $fd->amount }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Odometer (KM)</label>
                                <input type="number" step="0.01" name="fuel_details[{{ $i }}][km]" class="form-control form-control-sm fuel-km" value="{{ $fd->km }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Payment Type</label>
                                <select name="fuel_details[{{ $i }}][payment_type]" class="form-select form-select-sm">
                                    <option value="">Select</option>
                                    <option value="credit" {{ $fd->payment_type == 'credit' ? 'selected' : '' }}>Credit</option>
                                    <option value="debit" {{ $fd->payment_type == 'debit' ? 'selected' : '' }}>Debit</option>
                                    <option value="cash" {{ $fd->payment_type == 'cash' ? 'selected' : '' }}>Cash</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-9">
                                <label class="form-label small">Remark</label>
                                <input type="text" name="fuel_details[{{ $i }}][remark]" class="form-control form-control-sm" placeholder="Remark" maxlength="500" value="{{ $fd->remark }}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end justify-content-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="fuel-entry border rounded p-3 mb-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small">Date</label>
                                <input type="date" max="9999-12-31" name="fuel_details[0][date]" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Fuel Company</label>
                                <select name="fuel_details[0][fuel_company_id]" class="form-select form-select-sm fuel-company-select">
                                    <option value="">Select Company</option>
                                    @foreach($fuelCompanies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Fuel Pump</label>
                                <select name="fuel_details[0][fuel_pump_id]" class="form-select form-select-sm fuel-pump-select">
                                    <option value="">Select Pump</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Qty (L)</label>
                                <input type="number" step="0.01" name="fuel_details[0][quantity]" class="form-control form-control-sm fuel-quantity" value="0">
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-3">
                                <label class="form-label small">Rate (₹)</label>
                                <input type="number" step="0.01" name="fuel_details[0][rate]" class="form-control form-control-sm fuel-rate" value="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Amount (₹)</label>
                                <input type="number" step="0.01" name="fuel_details[0][amount]" class="form-control form-control-sm fuel-amount" value="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Odometer (KM)</label>
                                <input type="number" step="0.01" name="fuel_details[0][km]" class="form-control form-control-sm fuel-km" value="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Payment Type</label>
                                <select name="fuel_details[0][payment_type]" class="form-select form-select-sm">
                                    <option value="">Select</option>
                                    <option value="credit">Credit</option>
                                    <option value="debit">Debit</option>
                                    <option value="cash">Cash</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-9">
                                <label class="form-label small">Remark</label>
                                <input type="text" name="fuel_details[0][remark]" class="form-control form-control-sm" placeholder="Remark" maxlength="500">
                            </div>
                            <div class="col-md-3 d-flex align-items-end justify-content-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">AdBlue Details</h6>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.transport.trips.adblue-detail.download-template') }}" class="btn btn-sm btn-outline-secondary"><i class="bx bx-download me-1"></i> Template</a>
                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#importAdBlueModal"><i class="bx bx-import me-1"></i> Import</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addAdBlueRow"><i class="bx bx-plus me-1"></i> Add Row</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-sm-compact" id="adblueTable">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>AdBlue Company</th>
                                <th>Qty (L)</th>
                                <th>Rate (₹)</th>
                                <th>Amount (₹)</th>
                                <th>KM</th>
                                <th>Payment Type</th>
                                <th style="width:50px"></th>
                            </tr>
                        </thead>
                        <tbody id="adblueContainer">
                            @forelse($trip->adblueDetails as $i => $ad)
                            <tr class="adblue-row">
                                <td><input type="date" max="9999-12-31" name="adblue_details[{{ $i }}][date]" class="form-control form-control-sm" value="{{ $ad->date ? $ad->date->format('Y-m-d') : '' }}"></td>
                                <td>
                                    <select name="adblue_details[{{ $i }}][adblue_company_id]" class="form-select form-select-sm adblue-company-select">
                                        <option value="">Select Company</option>
                                        @foreach($adblueCompanies as $company)
                                        <option value="{{ $company->id }}" {{ $ad->adblue_company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" step="0.01" name="adblue_details[{{ $i }}][quantity]" class="form-control form-control-sm adblue-quantity" value="{{ $ad->quantity }}"></td>
                                <td><input type="number" step="0.01" name="adblue_details[{{ $i }}][rate]" class="form-control form-control-sm adblue-rate" value="{{ $ad->rate }}"></td>
                                <td><input type="number" step="0.01" name="adblue_details[{{ $i }}][amount]" class="form-control form-control-sm adblue-amount" value="{{ $ad->amount }}"></td>
                                <td><input type="number" step="0.01" name="adblue_details[{{ $i }}][km]" class="form-control form-control-sm adblue-km" value="{{ $ad->km }}"></td>
                                <td>
                                    <select name="adblue_details[{{ $i }}][payment_type]" class="form-select form-select-sm">
                                        <option value="">Select</option>
                                        <option value="credit" {{ strtolower($ad->payment_type) == 'credit' ? 'selected' : '' }}>Credit</option>
                                        <option value="debit" {{ strtolower($ad->payment_type) == 'debit' ? 'selected' : '' }}>Debit</option>
                                        <option value="cash" {{ strtolower($ad->payment_type) == 'cash' ? 'selected' : '' }}>Cash</option>
                                    </select>
                                </td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash"></i></button></td>
                            </tr>
                            @empty
                            <tr class="adblue-row">
                                <td><input type="date" max="9999-12-31" name="adblue_details[0][date]" class="form-control form-control-sm"></td>
                                <td>
                                    <select name="adblue_details[0][adblue_company_id]" class="form-select form-select-sm adblue-company-select">
                                        <option value="">Select Company</option>
                                        @foreach($adblueCompanies as $company)
                                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" step="0.01" name="adblue_details[0][quantity]" class="form-control form-control-sm adblue-quantity" value="0"></td>
                                <td><input type="number" step="0.01" name="adblue_details[0][rate]" class="form-control form-control-sm adblue-rate" value="0"></td>
                                <td><input type="number" step="0.01" name="adblue_details[0][amount]" class="form-control form-control-sm adblue-amount" value="0"></td>
                                <td><input type="number" step="0.01" name="adblue_details[0][km]" class="form-control form-control-sm adblue-km" value="0"></td>
                                <td>
                                    <select name="adblue_details[0][payment_type]" class="form-select form-select-sm">
                                        <option value="">Select</option>
                                        <option value="credit">Credit</option>
                                        <option value="debit">Debit</option>
                                        <option value="cash">Cash</option>
                                    </select>
                                </td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash"></i></button></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Other Amount Details</h6>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.transport.trips.other-amount-detail.download-template') }}" class="btn btn-sm btn-outline-secondary"><i class="bx bx-download me-1"></i> Template</a>
                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#importOtherModal"><i class="bx bx-import me-1"></i> Import</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addOtherRow"><i class="bx bx-plus me-1"></i> Add Row</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-sm-compact" id="otherTable">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Amount (₹)</th>
                                <th>Date</th>
                                <th>Remark</th>
                                <th style="width:50px"></th>
                            </tr>
                        </thead>
                        <tbody id="otherContainer">
                            @forelse($trip->otherAmountDetails as $i => $oa)
                            <tr class="other-row">
                                <td><input type="text" name="other_details[{{ $i }}][title]" class="form-control form-control-sm" placeholder="Title" value="{{ $oa->title }}"></td>
                                <td><input type="number" step="0.01" name="other_details[{{ $i }}][amount]" class="form-control form-control-sm other-amount" value="{{ $oa->amount }}"></td>
                                <td><input type="date" max="9999-12-31" name="other_details[{{ $i }}][date]" class="form-control form-control-sm" value="{{ $oa->date ? $oa->date->format('Y-m-d') : '' }}"></td>
                                <td><input type="text" name="other_details[{{ $i }}][remark]" class="form-control form-control-sm" placeholder="Remark" value="{{ $oa->remark }}"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash"></i></button></td>
                            </tr>
                            @empty
                            <tr class="other-row">
                                <td><input type="text" name="other_details[0][title]" class="form-control form-control-sm" placeholder="Title"></td>
                                <td><input type="number" step="0.01" name="other_details[0][amount]" class="form-control form-control-sm other-amount" value="0"></td>
                                <td><input type="date" max="9999-12-31" name="other_details[0][date]" class="form-control form-control-sm"></td>
                                <td><input type="text" name="other_details[0][remark]" class="form-control form-control-sm" placeholder="Remark"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash"></i></button></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Advance Details</h6>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.transport.trips.advance-detail.download-template') }}" class="btn btn-sm btn-outline-secondary"><i class="bx bx-download me-1"></i> Template</a>
                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#importAdvanceModal"><i class="bx bx-import me-1"></i> Import</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addAdvanceRow"><i class="bx bx-plus me-1"></i> Add Row</button>
                    </div>
                </div>
                <div id="advanceContainer">
                    @forelse($trip->advanceDetails as $i => $ad)
                    <div class="advance-entry border rounded p-3 mb-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small">Date</label>
                                <input type="date" max="9999-12-31" name="advance_details[{{ $i }}][date]" class="form-control form-control-sm" value="{{ $ad->date ? $ad->date->format('Y-m-d') : '' }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Fuel Company</label>
                                <select name="advance_details[{{ $i }}][fuel_company_id]" class="form-select form-select-sm advance-company-select">
                                    <option value="">Select Company</option>
                                    @foreach($fuelCompanies as $company)
                                    <option value="{{ $company->id }}" {{ $ad->fuel_company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Fuel Pump</label>
                                <select name="advance_details[{{ $i }}][fuel_pump_id]" class="form-select form-select-sm advance-pump-select">
                                    <option value="">Select Pump</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Advance Amount (₹)</label>
                                <input type="number" step="0.01" name="advance_details[{{ $i }}][advance_amount]" class="form-control form-control-sm advance-amount" value="{{ $ad->advance_amount }}">
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-3">
                                <label class="form-label small">Payment Type</label>
                                <select name="advance_details[{{ $i }}][payment_type]" class="form-select form-select-sm">
                                    <option value="">Select</option>
                                    <option value="credit" {{ (isset($ad->payment_type) && strtolower($ad->payment_type) == 'credit') ? 'selected' : '' }}>Credit</option>
                                    <option value="debit" {{ (isset($ad->payment_type) && strtolower($ad->payment_type) == 'debit') ? 'selected' : '' }}>Debit</option>
                                    <option value="cash" {{ (isset($ad->payment_type) && strtolower($ad->payment_type) == 'cash') ? 'selected' : '' }}>Cash</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Remark</label>
                                <input type="text" name="advance_details[{{ $i }}][remark]" class="form-control form-control-sm" placeholder="Remark" maxlength="500" value="{{ $ad->remark }}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end justify-content-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="advance-entry border rounded p-3 mb-3">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small">Date</label>
                                <input type="date" max="9999-12-31" name="advance_details[0][date]" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Fuel Company</label>
                                <select name="advance_details[0][fuel_company_id]" class="form-select form-select-sm advance-company-select">
                                    <option value="">Select Company</option>
                                    @foreach($fuelCompanies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Fuel Pump</label>
                                <select name="advance_details[0][fuel_pump_id]" class="form-select form-select-sm advance-pump-select">
                                    <option value="">Select Pump</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Advance Amount (₹)</label>
                                <input type="number" step="0.01" name="advance_details[0][advance_amount]" class="form-control form-control-sm advance-amount" value="0">
                            </div>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-3">
                                <label class="form-label small">Payment Type</label>
                                <select name="advance_details[0][payment_type]" class="form-select form-select-sm">
                                    <option value="">Select</option>
                                    <option value="credit">Credit</option>
                                    <option value="debit">Debit</option>
                                    <option value="cash">Cash</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Remark</label>
                                <input type="text" name="advance_details[0][remark]" class="form-control form-control-sm" placeholder="Remark" maxlength="500">
                            </div>
                            <div class="col-md-3 d-flex align-items-end justify-content-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Trip Status</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="pending" {{ old('status', $trip->status ?? 'pending') == 'pending' ? 'selected' : '' }}>Pending (Trip in progress)</option>
                            <option value="complete" {{ old('status', $trip->status ?? 'pending') == 'complete' ? 'selected' : '' }}>Complete (Trip finished)</option>
                            <option value="reject" {{ old('status', $trip->status ?? 'pending') == 'reject' ? 'selected' : '' }}>Reject</option>
                        </select>
                        <div class="form-text">Setting status to Complete marks the trip finished and frees the vehicle for new bilties.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="trip-submit-bar">
            <div class="text-white">
                <div class="fw-bold" style="font-size: 0.92rem;">Ready to update trip for {{ $trip->builty->lr_no ?? ('#' . $trip->id) }}?</div>
                <div class="small" style="color: #CBD5E1; font-size: 0.77rem;">Verify FastTag, Fuel, AdBlue &amp; Advance totals before saving.</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.transport.trips.index') }}" class="btn-hero-back">Cancel</a>
                <button type="submit" class="btn-trip-save"><i class="bx bx-save fs-6"></i> Update Trip</button>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="importFuelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Import Fuel Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="text-muted small">Download the template, fill it in, set defaults, then upload.</p>
                <div class="mb-3">
                    <label class="form-label">Fuel Company <span class="text-muted">(default for all rows)</span></label>
                    <select id="modalFuelCompany" class="form-select">
                        <option value="">Select Company</option>
                        @foreach($fuelCompanies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fuel Pump <span class="text-muted">(default for all rows)</span></label>
                    <select id="modalFuelPump" class="form-select">
                        <option value="">Select Pump</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Choose Excel File (xlsx, xls, csv) *</label>
                    <input type="file" id="modalFuelFile" name="modalFuelFile" class="form-control" accept=".xlsx,.xls,.csv">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="submitFuelImport"><i class="bx bx-upload me-1"></i> Import</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="importAdBlueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Import AdBlue Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="text-muted small">Download the template, fill it in, select a default company, then upload.</p>
                <div class="mb-3">
                    <label class="form-label">AdBlue Company <span class="text-muted">(default for all rows)</span></label>
                    <select id="modalAdBlueCompany" class="form-select">
                        <option value="">Select Company</option>
                        @foreach($adblueCompanies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Choose Excel File (xlsx, xls, csv) *</label>
                    <input type="file" id="modalAdBlueFile" name="modalAdBlueFile" class="form-control" accept=".xlsx,.xls,.csv">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="submitAdBlueImport"><i class="bx bx-upload me-1"></i> Import</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="importOtherModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Import Other Amount Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="text-muted small">Download the template, fill it in, then upload.</p>
                <div class="mb-3">
                    <label class="form-label">Choose Excel File (xlsx, xls, csv) *</label>
                    <input type="file" id="modalOtherFile" name="modalOtherFile" class="form-control" accept=".xlsx,.xls,.csv">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="submitOtherImport"><i class="bx bx-upload me-1"></i> Import</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="importAdvanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Import Advance Details</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="text-muted small">Download the template, fill it in, set defaults, then upload.</p>
                <div class="mb-3">
                    <label class="form-label">Fuel Company <span class="text-muted">(default for all rows)</span></label>
                    <select id="modalAdvanceCompany" class="form-select">
                        <option value="">Select Company</option>
                        @foreach($fuelCompanies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fuel Pump <span class="text-muted">(default for all rows)</span></label>
                    <select id="modalAdvancePump" class="form-select">
                        <option value="">Select Pump</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Choose Excel File (xlsx, xls, csv) *</label>
                    <input type="file" id="modalAdvanceFile" name="modalAdvanceFile" class="form-control" accept=".xlsx,.xls,.csv">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="submitAdvanceImport"><i class="bx bx-upload me-1"></i> Import</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    $(document).ready(function() {
        var pumpsUrl = '{{ route("admin.transport.trips.pumps-by-company", ":companyId") }}';

        function loadPumps(companySelect, selectedPumpId) {
            const companyId = companySelect.val();
            const context = companySelect.closest('.fuel-entry, .advance-entry');
            const pumpSelect = context.find('.fuel-pump-select, .advance-pump-select');
            pumpSelect.empty().append('<option value="">Select Pump</option>');
            if (companyId) {
                $.get(pumpsUrl.replace(':companyId', companyId), function(data) {
                    $.each(data, function(i, pump) {
                        pumpSelect.append('<option value="' + pump.id + '" ' + (selectedPumpId && pump.id == selectedPumpId ? 'selected' : '') + '>' + pump.name + '</option>');
                    });
                    pumpSelect.trigger('change');
                });
            } else {
                pumpSelect.trigger('change');
            }
        }

        $(document).on('change', '.fuel-company-select, .advance-company-select', function() {
            loadPumps($(this));
        });

        @if($trip->fuelDetails->count())
        @foreach($trip->fuelDetails as $i => $fd)
        @if($fd->fuel_company_id)
        loadPumps($('.fuel-company-select').eq({{ $i }}), {{ $fd->fuel_pump_id }});
        @endif
        @endforeach
        @endif

        @if($trip->advanceDetails->count())
        @foreach($trip->advanceDetails as $i => $ad)
        @if($ad->fuel_company_id)
        loadPumps($('.advance-company-select').eq({{ $i }}), {{ $ad->fuel_pump_id }});
        @endif
        @endforeach
        @endif

        $('#modalFuelCompany').on('change', function() {
            const companyId = $(this).val();
            const pumpSelect = $('#modalFuelPump');
            pumpSelect.empty().append('<option value="">Select Pump</option>');
            if (companyId) {
                $.get(pumpsUrl.replace(':companyId', companyId), function(data) {
                    $.each(data, function(i, pump) {
                        pumpSelect.append('<option value="' + pump.id + '">' + pump.name + '</option>');
                    });
                    pumpSelect.trigger('change');
                });
            } else {
                pumpSelect.trigger('change');
            }
        });

        $('#modalAdvanceCompany').on('change', function() {
            const companyId = $(this).val();
            const pumpSelect = $('#modalAdvancePump');
            pumpSelect.empty().append('<option value="">Select Pump</option>');
            if (companyId) {
                $.get(pumpsUrl.replace(':companyId', companyId), function(data) {
                    $.each(data, function(i, pump) {
                        pumpSelect.append('<option value="' + pump.id + '">' + pump.name + '</option>');
                    });
                    pumpSelect.trigger('change');
                });
            } else {
                pumpSelect.trigger('change');
            }
        });

        $(document).on('input change', '.fuel-quantity, .fuel-rate', function() {
            const row = $(this).closest('.fuel-entry');
            const qty = parseFloat(row.find('.fuel-quantity').val()) || 0;
            const rate = parseFloat(row.find('.fuel-rate').val()) || 0;
            row.find('.fuel-amount').val((qty * rate).toFixed(2));
            recalcTotals();
        });

        $(document).on('input change', '.adblue-quantity, .adblue-rate', function() {
            const row = $(this).closest('.detail-entry, tr');
            const qty = parseFloat(row.find('.adblue-quantity').val()) || 0;
            const rate = parseFloat(row.find('.adblue-rate').val()) || 0;
            row.find('.adblue-amount').val((qty * rate).toFixed(2));
            recalcTotals();
        });

        $('#submitFuelImport').click(function() {
            const file = $('#modalFuelFile')[0].files[0];
            if (!file) { Swal.fire({ icon: 'warning', title: 'No File', text: 'Please select a file.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 }); return; }
            const formData = new FormData();
            formData.append('file', file);
            formData.append('fuel_company_id', $('#modalFuelCompany').val() || '');
            formData.append('fuel_pump_id', $('#modalFuelPump').val() || '');
            formData.append('_token', '{{ csrf_token() }}');
            $('#submitFuelImport').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Importing...');
            $.ajax({
                url: '{{ route("admin.transport.trips.fuel-detail.import") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success && res.data.length) {
                        const baseIdx = getIndex('#fuelContainer');
                        $.each(res.data, function(i, row) {
                            const idx = baseIdx + i;
                            const html = `<div class="fuel-entry border rounded p-3 mb-3">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label small">Date</label>
                                        <input type="date" max="9999-12-31" name="fuel_details[${idx}][date]" class="form-control form-control-sm" value="${row.date || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Fuel Company</label>
                                        <select name="fuel_details[${idx}][fuel_company_id]" class="form-select form-select-sm fuel-company-select">
                                            <option value="">Select Company</option>
                                            @foreach($fuelCompanies as $company)
                                            <option value="{{ $company->id }}" ${row.fuel_company_id == {{ $company->id }} ? 'selected' : ''}>{{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Fuel Pump</label>
                                        <select name="fuel_details[${idx}][fuel_pump_id]" class="form-select form-select-sm fuel-pump-select">
                                            <option value="">Select Pump</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Qty (L)</label>
                                        <input type="number" step="0.01" name="fuel_details[${idx}][quantity]" class="form-control form-control-sm fuel-quantity" value="${row.quantity || 0}">
                                    </div>
                                </div>
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-3">
                                            <label class="form-label small">Rate (₹)</label>
                                            <input type="number" step="0.01" name="fuel_details[${idx}][rate]" class="form-control form-control-sm fuel-rate" value="${row.rate || 0}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">Amount (₹)</label>
                                            <input type="number" step="0.01" name="fuel_details[${idx}][amount]" class="form-control form-control-sm fuel-amount" value="${row.amount || 0}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">Odometer (KM)</label>
                                            <input type="number" step="0.01" name="fuel_details[${idx}][km]" class="form-control form-control-sm fuel-km" value="${row.km || 0}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small">Payment Type</label>
                                            <select name="fuel_details[${idx}][payment_type]" class="form-select form-select-sm">
                                                <option value="">Select</option>
                                                <option value="credit" ${row.payment_type == 'credit' ? 'selected' : ''}>Credit</option>
                                                <option value="debit" ${row.payment_type == 'debit' ? 'selected' : ''}>Debit</option>
                                                <option value="cash" ${row.payment_type == 'cash' ? 'selected' : ''}>Cash</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-9">
                                            <label class="form-label small">Remark</label>
                                            <input type="text" name="fuel_details[${idx}][remark]" class="form-control form-control-sm" placeholder="Remark" maxlength="500" value="${row.remark || ''}">
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end justify-content-end">
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                                        </div>
                                    </div>
                                </div>`;
                            $('#fuelContainer').append(html);
                        });
                        const newCnt = res.data.length;
                        $('#fuelContainer').find('.fuel-company-select').slice(-newCnt).each(function(i) {
                            if ($(this).val()) {
                                loadPumps($(this), res.data[i]?.fuel_pump_id);
                            }
                        });
                        recalcTotals();
                        $('#importFuelModal').modal('hide');
                    }
                    $('#modalFuelFile').val('');
                    $('#submitFuelImport').prop('disabled', false).html('<i class="bx bx-upload me-1"></i> Import');
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Import Failed', text: xhr.responseJSON?.message || 'Unknown error', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    $('#modalFuelFile').val('');
                    $('#submitFuelImport').prop('disabled', false).html('<i class="bx bx-upload me-1"></i> Import');
                }
            });
        });

        $('#submitAdBlueImport').click(function() {
            const file = $('#modalAdBlueFile')[0].files[0];
            if (!file) { Swal.fire({ icon: 'warning', title: 'No File', text: 'Please select a file.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 }); return; }
            const formData = new FormData();
            formData.append('file', file);
            formData.append('adblue_company_id', $('#modalAdBlueCompany').val() || '');
            formData.append('_token', '{{ csrf_token() }}');
            $('#submitAdBlueImport').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Importing...');
            $.ajax({
                url: '{{ route("admin.transport.trips.adblue-detail.import") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success && res.data.length) {
                        const baseIdx = getIndex('#adblueContainer');
                        $.each(res.data, function(i, row) {
                            const idx = baseIdx + i;
                            const html = `<tr class="adblue-row">
                                <td><input type="date" max="9999-12-31" name="adblue_details[${idx}][date]" class="form-control form-control-sm" value="${row.date || ''}"></td>
                                <td>
                                    <select name="adblue_details[${idx}][adblue_company_id]" class="form-select form-select-sm adblue-company-select">
                                        <option value="">Select Company</option>
                                        @foreach($adblueCompanies as $company)
                                        <option value="{{ $company->id }}" ${row.adblue_company_id == {{ $company->id }} ? 'selected' : ''}>{{ $company->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" step="0.01" name="adblue_details[${idx}][quantity]" class="form-control form-control-sm adblue-quantity" value="${row.quantity || 0}"></td>
                                <td><input type="number" step="0.01" name="adblue_details[${idx}][rate]" class="form-control form-control-sm adblue-rate" value="${row.rate || 0}"></td>
                                <td><input type="number" step="0.01" name="adblue_details[${idx}][amount]" class="form-control form-control-sm adblue-amount" value="${row.amount || 0}"></td>
                                <td><input type="number" step="0.01" name="adblue_details[${idx}][km]" class="form-control form-control-sm adblue-km" value="${row.km || 0}"></td>
                                <td>
                                    <select name="adblue_details[${idx}][payment_type]" class="form-select form-select-sm">
                                        <option value="">Select</option>
                                        <option value="credit" ${row.payment_type && row.payment_type.toLowerCase() === 'credit' ? 'selected' : ''}>Credit</option>
                                        <option value="debit" ${row.payment_type && row.payment_type.toLowerCase() === 'debit' ? 'selected' : ''}>Debit</option>
                                        <option value="cash" ${row.payment_type && row.payment_type.toLowerCase() === 'cash' ? 'selected' : ''}>Cash</option>
                                    </select>
                                </td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash"></i></button></td>
                            </tr>`;
                            $('#adblueContainer').append(html);
                        });
                        recalcTotals();
                        $('#importAdBlueModal').modal('hide');
                    }
                    $('#modalAdBlueFile').val('');
                    $('#submitAdBlueImport').prop('disabled', false).html('<i class="bx bx-upload me-1"></i> Import');
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Import Failed', text: xhr.responseJSON?.message || 'Unknown error', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    $('#modalAdBlueFile').val('');
                    $('#submitAdBlueImport').prop('disabled', false).html('<i class="bx bx-upload me-1"></i> Import');
                }
            });
        });

        function initDateTimePickers() {
            $('.datetime-picker').flatpickr({
                enableTime: true,
                dateFormat: 'Y-m-d H:i',
                altFormat: 'd-M-y h:i K',
                altInput: true,
                time_24hr: false,
            });
        }
        initDateTimePickers();

        function recalcTotals() {
            let fastTagTotal = 0;
            $('.fast-tag-amount').each(function() { fastTagTotal += parseFloat($(this).val()) || 0; });
            $('#fasttag_total_amount').val(fastTagTotal.toFixed(2));

            let fuelTotal = 0;
            $('.fuel-amount').each(function() { fuelTotal += parseFloat($(this).val()) || 0; });
            $('#fuel_amount').val(fuelTotal.toFixed(2));

            let adblueTotal = 0;
            $('.adblue-amount').each(function() { adblueTotal += parseFloat($(this).val()) || 0; });
            $('#adblue_total_amount').val(adblueTotal.toFixed(2));

            let otherTotal = 0;
            $('.other-amount').each(function() { otherTotal += parseFloat($(this).val()) || 0; });
            $('#other_amount').val(otherTotal.toFixed(2));

            let advanceTotal = 0;
            $('.advance-amount').each(function() { advanceTotal += parseFloat($(this).val()) || 0; });
            $('#advance_total_amount').val(advanceTotal.toFixed(2));
        }

        function getIndex(container) {
            if ($(container).is('#fuelContainer')) {
                return $(container).children('.fuel-entry').length;
            }
            if ($(container).is('#advanceContainer')) {
                return $(container).children('.advance-entry').length;
            }
            const entries = $(container).children('.detail-entry');
            if (entries.length) {
                return entries.length;
            }
            return $(container).children('tr').length;
        }

        $('#addFastTagRow').click(function() {
            const idx = getIndex('#fastTagContainer');
            const html = `<div class="detail-entry border rounded p-3 mb-3">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small">Transaction Time</label>
                        <input type="text" name="fast_tag_details[${idx}][transaction_time]" class="form-control form-control-sm datetime-picker" placeholder="DD-Mon-YY hh:mm AM/PM">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Amount (₹)</label>
                        <input type="number" step="0.01" name="fast_tag_details[${idx}][amount]" class="form-control form-control-sm fast-tag-amount" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Location</label>
                        <input type="text" name="fast_tag_details[${idx}][location]" class="form-control form-control-sm" placeholder="Location">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">One Way (₹)</label>
                        <input type="number" step="0.01" name="fast_tag_details[${idx}][one_way]" class="form-control form-control-sm fast-tag-oneway" value="0">
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-3">
                        <label class="form-label small">Description</label>
                        <input type="text" name="fast_tag_details[${idx}][description]" class="form-control form-control-sm" placeholder="Description">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Transaction ID</label>
                        <input type="text" name="fast_tag_details[${idx}][transaction_id]" class="form-control form-control-sm" placeholder="Txn ID">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Return (₹)</label>
                        <input type="number" step="0.01" name="fast_tag_details[${idx}][return]" class="form-control form-control-sm fast-tag-return" value="0">
                    </div>
                    <div class="col-md-3 d-flex align-items-end justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                    </div>
                </div>
            </div>`;
            $('#fastTagContainer').append(html);
            initDateTimePickers();
        });

        $('#importFastTagBtn').click(function() {
            $('#fastTagFileInput').click();
        });

        $('#fastTagFileInput').change(function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: '{{ route("admin.transport.trips.fast-tag.import") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success && res.data.length) {
                        const baseIdx = getIndex('#fastTagContainer');
                        $.each(res.data, function(i, row) {
                            const idx = baseIdx + i;
                            const html = `<div class="detail-entry border rounded p-3 mb-3">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label small">Transaction Time</label>
                                        <input type="text" name="fast_tag_details[${idx}][transaction_time]" class="form-control form-control-sm datetime-picker" placeholder="DD-Mon-YY hh:mm AM/PM" value="${row.transaction_time || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Amount (₹)</label>
                                        <input type="number" step="0.01" name="fast_tag_details[${idx}][amount]" class="form-control form-control-sm fast-tag-amount" value="${row.amount || 0}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Location</label>
                                        <input type="text" name="fast_tag_details[${idx}][location]" class="form-control form-control-sm" placeholder="Location" value="${row.location || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">One Way (₹)</label>
                                        <input type="number" step="0.01" name="fast_tag_details[${idx}][one_way]" class="form-control form-control-sm fast-tag-oneway" value="${row.one_way || 0}">
                                    </div>
                                </div>
                                <div class="row g-3 mt-1">
                                    <div class="col-md-3">
                                        <label class="form-label small">Description</label>
                                        <input type="text" name="fast_tag_details[${idx}][description]" class="form-control form-control-sm" placeholder="Description" value="${row.description || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Transaction ID</label>
                                        <input type="text" name="fast_tag_details[${idx}][transaction_id]" class="form-control form-control-sm" placeholder="Txn ID" value="${row.transaction_id || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Return (₹)</label>
                                        <input type="number" step="0.01" name="fast_tag_details[${idx}][return]" class="form-control form-control-sm fast-tag-return" value="${row['return'] || 0}">
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end justify-content-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                                    </div>
                                </div>
                            </div>`;
                            $('#fastTagContainer').append(html);
                        });
                        initDateTimePickers();
                        recalcTotals();
                    }
                    $(this).val('');
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Import Failed', text: xhr.responseJSON?.message || 'Unknown error', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    $('#fastTagFileInput').val('');
                }
            });
        });


        $('#syncBultyFastagBtn').click(function() {
            const btn = $(this);
            const originalHtml = btn.html();
            btn.prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin me-1"></i> Syncing...');

            $.ajax({
                url: '{{ route("admin.transport.trips.builty-fastag", $trip->builty_id) }}',
                method: 'GET',
                data: { sync: 1 },
                success: function(res) {
                    btn.prop('disabled', false).html(originalHtml);
                    if (res.success && res.transactions && res.transactions.length > 0) {
                        $('#fastTagContainer').empty();
                        $.each(res.transactions, function(i, row) {
                            const badgeOneWay = (parseFloat(row.one_way) || 0) > 0 ? '<span class="badge bg-primary text-white ms-1" style="font-size: 10px;">One Way</span>' : '';
                            const badgeReturn = (parseFloat(row['return']) || 0) > 0 ? '<span class="badge bg-info text-dark ms-1" style="font-size: 10px;">Return</span>' : '';
                            const html = `<div class="detail-entry border rounded p-3 mb-3 bg-light bg-opacity-25">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label small">Transaction Time</label>
                                        <input type="text" name="fast_tag_details[${i}][transaction_time]" class="form-control form-control-sm datetime-picker" placeholder="DD-Mon-YY hh:mm AM/PM" value="${row.transaction_time || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Amount (₹)</label>
                                        <input type="number" step="0.01" name="fast_tag_details[${i}][amount]" class="form-control form-control-sm fast-tag-amount" value="${row.amount || 0}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Location</label>
                                        <input type="text" name="fast_tag_details[${i}][location]" class="form-control form-control-sm" placeholder="Location" value="${row.location || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">One Way (₹) ${badgeOneWay}</label>
                                        <input type="number" step="0.01" name="fast_tag_details[${i}][one_way]" class="form-control form-control-sm fast-tag-oneway" value="${row.one_way || 0}">
                                    </div>
                                </div>
                                <div class="row g-3 mt-1">
                                    <div class="col-md-3">
                                        <label class="form-label small">Description</label>
                                        <input type="text" name="fast_tag_details[${i}][description]" class="form-control form-control-sm" placeholder="Description" value="${row.description || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Transaction ID</label>
                                        <input type="text" name="fast_tag_details[${i}][transaction_id]" class="form-control form-control-sm" placeholder="Txn ID" value="${row.transaction_id || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Return (₹) ${badgeReturn}</label>
                                        <input type="number" step="0.01" name="fast_tag_details[${i}][return]" class="form-control form-control-sm fast-tag-return" value="${row['return'] || 0}">
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end justify-content-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                                    </div>
                                </div>
                            </div>`;
                            $('#fastTagContainer').append(html);
                        });
                        initDateTimePickers();
                        recalcTotals();
                        if (typeof Swal !== 'undefined') {
                            let msg = `Loaded ${res.count} transactions totaling ₹${parseFloat(res.total_amount).toFixed(2)} between ${res.from_time} and ${res.to_time}.`;
                            if (res.notice) {
                                msg += `\n(${res.notice})`;
                            }
                            Swal.fire({
                                icon: 'success',
                                title: 'FASTag Synced',
                                text: msg,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 4500
                            });
                        }
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'info',
                                title: 'No Toll Deductions',
                                text: res.notice || res.message || 'No FASTag transactions found for this vehicle in this date/time range.',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 4000
                            });
                        }
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html(originalHtml);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Sync Failed',
                            text: xhr.responseJSON?.message || 'Error syncing FASTag transactions.',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3500
                        });
                    }
                }
            });
        });

        $('#addFuelRow').click(function() {
            const idx = getIndex('#fuelContainer');
            const html = `<div class="fuel-entry border rounded p-3 mb-3">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small">Date</label>
                        <input type="date" max="9999-12-31" name="fuel_details[${idx}][date]" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Fuel Company</label>
                        <select name="fuel_details[${idx}][fuel_company_id]" class="form-select form-select-sm fuel-company-select">
                            <option value="">Select Company</option>
                            @foreach($fuelCompanies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Fuel Pump</label>
                        <select name="fuel_details[${idx}][fuel_pump_id]" class="form-select form-select-sm fuel-pump-select">
                            <option value="">Select Pump</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Qty (L)</label>
                        <input type="number" step="0.01" name="fuel_details[${idx}][quantity]" class="form-control form-control-sm fuel-quantity" value="0">
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-3">
                        <label class="form-label small">Rate (₹)</label>
                        <input type="number" step="0.01" name="fuel_details[${idx}][rate]" class="form-control form-control-sm fuel-rate" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Amount (₹)</label>
                        <input type="number" step="0.01" name="fuel_details[${idx}][amount]" class="form-control form-control-sm fuel-amount" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Odometer (KM)</label>
                        <input type="number" step="0.01" name="fuel_details[${idx}][km]" class="form-control form-control-sm fuel-km" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Payment Type</label>
                        <select name="fuel_details[${idx}][payment_type]" class="form-select form-select-sm">
                            <option value="">Select</option>
                            <option value="credit">Credit</option>
                            <option value="debit">Debit</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-9">
                        <label class="form-label small">Remark</label>
                        <input type="text" name="fuel_details[${idx}][remark]" class="form-control form-control-sm" placeholder="Remark" maxlength="500">
                    </div>
                    <div class="col-md-3 d-flex align-items-end justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                    </div>
                </div>
            </div>`;
            $('#fuelContainer').append(html);
        });

        $('#addAdBlueRow').click(function() {
            const idx = getIndex('#adblueContainer');
            const html = `<tr class="adblue-row">
                <td><input type="date" max="9999-12-31" name="adblue_details[${idx}][date]" class="form-control form-control-sm"></td>
                <td>
                    <select name="adblue_details[${idx}][adblue_company_id]" class="form-select form-select-sm adblue-company-select">
                        <option value="">Select Company</option>
                        @foreach($adblueCompanies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" step="0.01" name="adblue_details[${idx}][quantity]" class="form-control form-control-sm adblue-quantity" value="0"></td>
                <td><input type="number" step="0.01" name="adblue_details[${idx}][rate]" class="form-control form-control-sm adblue-rate" value="0"></td>
                <td><input type="number" step="0.01" name="adblue_details[${idx}][amount]" class="form-control form-control-sm adblue-amount" value="0"></td>
                <td><input type="number" step="0.01" name="adblue_details[${idx}][km]" class="form-control form-control-sm adblue-km" value="0"></td>
                <td>
                    <select name="adblue_details[${idx}][payment_type]" class="form-select form-select-sm">
                        <option value="">Select</option>
                        <option value="credit">Credit</option>
                        <option value="debit">Debit</option>
                        <option value="cash">Cash</option>
                    </select>
                </td>
                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash"></i></button></td>
            </tr>`;
            $('#adblueContainer').append(html);
        });

        $('#submitOtherImport').click(function() {
            const file = $('#modalOtherFile')[0].files[0];
            if (!file) { Swal.fire({ icon: 'warning', title: 'No File', text: 'Please select a file.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 }); return; }
            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');
            $('#submitOtherImport').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Importing...');
            $.ajax({
                url: '{{ route("admin.transport.trips.other-amount-detail.import") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success && res.data.length) {
                        const baseIdx = getIndex('#otherContainer');
                        $.each(res.data, function(i, row) {
                            const idx = baseIdx + i;
                            const html = `<tr class="other-row">
                                <td><input type="text" name="other_details[${idx}][title]" class="form-control form-control-sm" placeholder="Title" value="${row.title || ''}"></td>
                                <td><input type="number" step="0.01" name="other_details[${idx}][amount]" class="form-control form-control-sm other-amount" value="${row.amount || 0}"></td>
                                <td><input type="date" max="9999-12-31" name="other_details[${idx}][date]" class="form-control form-control-sm" value="${row.date || ''}"></td>
                                <td><input type="text" name="other_details[${idx}][remark]" class="form-control form-control-sm" placeholder="Remark" value="${row.remark || ''}"></td>
                                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash"></i></button></td>
                            </tr>`;
                            $('#otherContainer').append(html);
                        });
                        recalcTotals();
                        $('#importOtherModal').modal('hide');
                    }
                    $('#modalOtherFile').val('');
                    $('#submitOtherImport').prop('disabled', false).html('<i class="bx bx-upload me-1"></i> Import');
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Import Failed', text: xhr.responseJSON?.message || 'Unknown error', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    $('#modalOtherFile').val('');
                    $('#submitOtherImport').prop('disabled', false).html('<i class="bx bx-upload me-1"></i> Import');
                }
            });
        });

        $('#submitAdvanceImport').click(function() {
            const file = $('#modalAdvanceFile')[0].files[0];
            if (!file) { Swal.fire({ icon: 'warning', title: 'No File', text: 'Please select a file.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 }); return; }
            const formData = new FormData();
            formData.append('file', file);
            formData.append('fuel_company_id', $('#modalAdvanceCompany').val() || '');
            formData.append('fuel_pump_id', $('#modalAdvancePump').val() || '');
            formData.append('_token', '{{ csrf_token() }}');
            $('#submitAdvanceImport').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Importing...');
            $.ajax({
                url: '{{ route("admin.transport.trips.advance-detail.import") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success && res.data.length) {
                        const baseIdx = getIndex('#advanceContainer');
                        $.each(res.data, function(i, row) {
                            const idx = baseIdx + i;
                            const html = `<div class="advance-entry border rounded p-3 mb-3">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label small">Date</label>
                                        <input type="date" max="9999-12-31" name="advance_details[${idx}][date]" class="form-control form-control-sm" value="${row.date || ''}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Fuel Company</label>
                                        <select name="advance_details[${idx}][fuel_company_id]" class="form-select form-select-sm advance-company-select">
                                            <option value="">Select Company</option>
                                            @foreach($fuelCompanies as $company)
                                            <option value="{{ $company->id }}" ${row.fuel_company_id == {{ $company->id }} ? 'selected' : ''}>{{ $company->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Fuel Pump</label>
                                        <select name="advance_details[${idx}][fuel_pump_id]" class="form-select form-select-sm advance-pump-select">
                                            <option value="">Select Pump</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Advance Amount (₹)</label>
                                        <input type="number" step="0.01" name="advance_details[${idx}][advance_amount]" class="form-control form-control-sm advance-amount" value="${row.advance_amount || 0}">
                                    </div>
                                </div>
                                <div class="row g-3 mt-1">
                                     <div class="col-md-3">
                                         <label class="form-label small">Payment Type</label>
                                         <select name="advance_details[${idx}][payment_type]" class="form-select form-select-sm">
                                             <option value="">Select</option>
                                             <option value="credit" ${row.payment_type && row.payment_type.toLowerCase() === 'credit' ? 'selected' : ''}>Credit</option>
                                             <option value="debit" ${row.payment_type && row.payment_type.toLowerCase() === 'debit' ? 'selected' : ''}>Debit</option>
                                             <option value="cash" ${row.payment_type && row.payment_type.toLowerCase() === 'cash' ? 'selected' : ''}>Cash</option>
                                         </select>
                                     </div>
                                     <div class="col-md-6">
                                         <label class="form-label small">Remark</label>
                                         <input type="text" name="advance_details[${idx}][remark]" class="form-control form-control-sm" placeholder="Remark" maxlength="500" value="${row.remark || ''}">
                                     </div>
                                     <div class="col-md-3 d-flex align-items-end justify-content-end">
                                         <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                                     </div>
                                 </div>
                            </div>`;
                            $('#advanceContainer').append(html);
                        });
                        const newCnt = res.data.length;
                        $('#advanceContainer').find('.advance-company-select').slice(-newCnt).each(function(i) {
                            if ($(this).val()) {
                                loadPumps($(this), res.data[i]?.fuel_pump_id);
                            }
                        });
                        recalcTotals();
                        $('#importAdvanceModal').modal('hide');
                    }
                    $('#modalAdvanceFile').val('');
                    $('#submitAdvanceImport').prop('disabled', false).html('<i class="bx bx-upload me-1"></i> Import');
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Import Failed', text: xhr.responseJSON?.message || 'Unknown error', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    $('#modalAdvanceFile').val('');
                    $('#submitAdvanceImport').prop('disabled', false).html('<i class="bx bx-upload me-1"></i> Import');
                }
            });
        });

        $('#addOtherRow').click(function() {
            const idx = getIndex('#otherContainer');
            const html = `<tr class="other-row">
                <td><input type="text" name="other_details[${idx}][title]" class="form-control form-control-sm" placeholder="Title"></td>
                <td><input type="number" step="0.01" name="other_details[${idx}][amount]" class="form-control form-control-sm other-amount" value="0"></td>
                <td><input type="date" max="9999-12-31" name="other_details[${idx}][date]" class="form-control form-control-sm"></td>
                <td><input type="text" name="other_details[${idx}][remark]" class="form-control form-control-sm" placeholder="Remark"></td>
                <td><button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash"></i></button></td>
            </tr>`;
            $('#otherContainer').append(html);
        });

        $('#addAdvanceRow').click(function() {
            const idx = getIndex('#advanceContainer');
            const html = `<div class="advance-entry border rounded p-3 mb-3">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small">Date</label>
                        <input type="date" max="9999-12-31" name="advance_details[${idx}][date]" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Fuel Company</label>
                        <select name="advance_details[${idx}][fuel_company_id]" class="form-select form-select-sm advance-company-select">
                            <option value="">Select Company</option>
                            @foreach($fuelCompanies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Fuel Pump</label>
                        <select name="advance_details[${idx}][fuel_pump_id]" class="form-select form-select-sm advance-pump-select">
                            <option value="">Select Pump</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Advance Amount (₹)</label>
                        <input type="number" step="0.01" name="advance_details[${idx}][advance_amount]" class="form-control form-control-sm advance-amount" value="0">
                    </div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-3">
                        <label class="form-label small">Payment Type</label>
                        <select name="advance_details[${idx}][payment_type]" class="form-select form-select-sm">
                            <option value="">Select</option>
                            <option value="credit">Credit</option>
                            <option value="debit">Debit</option>
                            <option value="cash">Cash</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Remark</label>
                        <input type="text" name="advance_details[${idx}][remark]" class="form-control form-control-sm" placeholder="Remark" maxlength="500">
                    </div>
                    <div class="col-md-3 d-flex align-items-end justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bx bx-trash me-1"></i> Remove</button>
                    </div>
                </div>
            </div>`;
            $('#advanceContainer').append(html);
        });

        $(document).on('click', '.remove-row', function() {
            const entry = $(this).closest('.fuel-entry');
            if (entry.length) {
                if ($('#fuelContainer').children('.fuel-entry').length > 1) {
                    entry.remove();
                    recalcTotals();
                }
                return;
            }
            const advanceEntry = $(this).closest('.advance-entry');
            if (advanceEntry.length) {
                if ($('#advanceContainer').children('.advance-entry').length > 1) {
                    advanceEntry.remove();
                    recalcTotals();
                }
                return;
            }
            const detailEntry = $(this).closest('.detail-entry');
            if (detailEntry.length) {
                const container = detailEntry.parent();
                if (container.children('.detail-entry').length > 1) {
                    detailEntry.remove();
                    recalcTotals();
                }
                return;
            }
            const row = $(this).closest('tr');
            const container = row.closest('tbody');
            if (container.children('tr').length > 1) {
                row.remove();
                recalcTotals();
            }
        });

        $(document).on('input change', '.fast-tag-amount, .fuel-amount, .adblue-amount, .other-amount, .advance-amount', recalcTotals);

        $(document).on('input', '.fast-tag-amount', function() {
            const entry = $(this).closest('.detail-entry');
            const amount = parseFloat($(this).val()) || 0;
            const onewayField = entry.find('.fast-tag-oneway');
            const returnField = entry.find('.fast-tag-return');
            const curOneway = parseFloat(onewayField.val()) || 0;
            const curReturn = parseFloat(returnField.val()) || 0;

            if (curReturn > 0 && curOneway === 0) {
                returnField.val(amount.toFixed(2));
            } else if (curOneway > 0 && curReturn === 0) {
                onewayField.val(amount.toFixed(2));
            } else if (curOneway > 0 && curReturn > 0) {
                const total = curOneway + curReturn;
                onewayField.val(((curOneway / total) * amount).toFixed(2));
                returnField.val(((curReturn / total) * amount).toFixed(2));
            } else {
                onewayField.val(amount.toFixed(2));
                returnField.val('0.00');
            }
        });

        $(document).on('input', '.fast-tag-oneway, .fast-tag-return', function() {
            const entry = $(this).closest('.detail-entry');
            const oneway = parseFloat(entry.find('.fast-tag-oneway').val()) || 0;
            const ret = parseFloat(entry.find('.fast-tag-return').val()) || 0;
            const amountField = entry.find('.fast-tag-amount');
            amountField.val((oneway + ret).toFixed(2)).trigger('change');
        });

        recalcTotals();
    });
</script>
@endsection
