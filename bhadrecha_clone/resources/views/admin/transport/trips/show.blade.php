@extends('admin.layouts.app')

@section('style')
<style>
    .trip-show-hero {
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
    .trip-show-hero .breadcrumb-item,
    .trip-show-hero .breadcrumb-item a {
        color: #CBD5E1 !important;
        text-decoration: none;
        font-size: 0.78rem;
    }
    .trip-show-hero .breadcrumb-item a:hover { color: #FF8A65 !important; }
    .trip-show-hero .breadcrumb-item.active { color: #FF8A65 !important; font-weight: 600; }
    .btn-hero-glass {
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
    .btn-hero-glass:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #FFFFFF !important;
    }
    .btn-hero-accent {
        height: 36px;
        padding: 0 0.95rem;
        border-radius: 8px;
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
        border: none;
        color: #FFFFFF !important;
        font-size: 0.79rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        text-decoration: none !important;
        box-shadow: 0 3px 10px rgba(253, 85, 35, 0.32);
        transition: all 0.15s ease;
    }
    .btn-hero-accent:hover {
        box-shadow: 0 5px 14px rgba(253, 85, 35, 0.45);
        transform: translateY(-1px);
    }

    .trip-show-wrap .card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0 !important;
        border-top: 3px solid #062E39 !important;
        border-radius: 12px !important;
        box-shadow: 0 2px 10px rgba(6, 46, 57, 0.04) !important;
        overflow: hidden;
    }
    .trip-show-wrap .card-header {
        background: linear-gradient(90deg, #F8FAFC 0%, #FFFFFF 100%) !important;
        border-bottom: 1px solid #E2E8F0 !important;
        padding: 0.8rem 1.2rem !important;
    }
    .trip-show-wrap .card-header h6 {
        color: #062E39 !important;
        font-size: 0.93rem;
    }
    .trip-show-wrap .card-header h6 i {
        color: #FD5523 !important;
    }
    .trip-info-tile {
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        border-radius: 8px;
        padding: 0.45rem 0.7rem;
    }
    .trip-kpi-card {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-bottom-width: 3px !important;
        border-top: none !important;
        border-radius: 11px !important;
        padding: 0.75rem 0.9rem;
        height: 100%;
        box-shadow: 0 2px 8px rgba(6, 46, 57, 0.04) !important;
    }
    .trip-kpi-total {
        background:
            radial-gradient(circle at 90% 15%, rgba(253, 85, 35, 0.25) 0%, transparent 50%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%) !important;
        border-color: #062E39 !important;
        border-bottom-color: #FD5523 !important;
        color: #FFFFFF !important;
    }
    .trip-show-wrap .table thead th {
        background: #F8FAFC !important;
        color: #475569 !important;
        font-size: 0.7rem !important;
        font-weight: 800 !important;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #E2E8F0 !important;
    }
    .trip-show-wrap .table tbody td {
        font-size: 0.8rem;
        border-bottom: 1px solid #F1F5F9 !important;
    }
    @media (max-width: 767.98px) {
        .trip-show-hero { padding: 1rem; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid flex-grow-1 container-p-y trip-show-wrap">
    <div class="trip-show-hero">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                <span class="trip-lr-pill">LR #{{ $trip->builty->lr_no ?? $trip->id }}</span>
                @php
                    $tripStatus = $trip->status ?? 'pending';
                    $statusBadges = [
                        'pending' => 'bg-label-warning',
                        'complete' => 'bg-label-success',
                        'reject' => 'bg-label-danger'
                    ];
                @endphp
                <span class="badge {{ $statusBadges[$tripStatus] ?? 'bg-label-warning' }} fw-bold">{{ ucfirst($tripStatus) }}</span>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.transport.trips.index') }}">Trips</a></li>
                        <li class="breadcrumb-item active">LR #{{ $trip->builty->lr_no ?? $trip->id }}</li>
                    </ol>
                </nav>
            </div>
            <h4 class="fw-bold text-white mb-0" style="font-size: 1.3rem;">Trip Details</h4>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.transport.trips.index') }}" class="btn-hero-glass">
                <i class="bx bx-arrow-back"></i> Back to Trips
            </a>
            @canany(['view bulties', 'view trips', 'view trip details'])
            @if($trip->builty)
            <a href="{{ route('admin.transport.bulties.show', $trip->builty->id) }}" class="btn-hero-glass">
                <i class="bx bx-receipt"></i> View Bilty
            </a>
            @endif
            @endcanany
            @canany(['edit trips', 'edit trip details'])
            <a href="{{ route('admin.transport.trips.edit', $trip->id) }}" class="btn-hero-accent">
                <i class="bx bx-edit"></i> Edit Trip
            </a>
            @endcanany
        </div>
    </div>

    <!-- Bilty Information Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header">
            <h6 class="fw-bold mb-0"><i class="bx bx-info-circle me-1"></i> Bilty &amp; Vehicle Information</h6>
        </div>
        <div class="card-body pt-3">
            <div class="row g-3">
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">LR Number</label>
                    <p class="fw-bold mb-0 text-dark trip-info-tile">{{ $trip->builty->lr_no ?? '-' }}</p>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">LR Date</label>
                    <p class="fw-semibold mb-0 trip-info-tile">{{ $trip->builty && $trip->builty->lr_date ? date('d M Y', strtotime($trip->builty->lr_date)) : '-' }}</p>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">Vehicle Number</label>
                    <p class="fw-bold mb-0 trip-info-tile" style="color: #062E39;">{{ $trip->builty->vehicle->vehicle_number ?? ($trip->vehicle->vehicle_number ?? '-') }}</p>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">Driver</label>
                    <p class="fw-semibold mb-0 trip-info-tile">{{ $trip->builty->driver->name ?? '-' }} {{ $trip->builty && $trip->builty->driver && $trip->builty->driver->phone ? '('.$trip->builty->driver->phone.')' : '' }}</p>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">Consignor</label>
                    <p class="fw-semibold mb-0 trip-info-tile">{{ $trip->builty->consignor->name ?? '-' }}</p>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">Consignee</label>
                    <p class="fw-semibold mb-0 trip-info-tile">{{ $trip->builty->consignee->name ?? '-' }}</p>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">Route (From &rarr; To)</label>
                    <p class="fw-semibold mb-0 trip-info-tile">{{ $trip->builty->originCity->name ?? '-' }} <i class="bx bx-right-arrow-alt" style="color: #FD5523;"></i> {{ $trip->builty->destinationCity->name ?? '-' }}</p>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">Branch / Company</label>
                    <p class="fw-semibold mb-0 trip-info-tile">{{ $trip->builty->branch->name ?? ($trip->builty->company->name ?? '-') }}</p>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">Total Freight Amount</label>
                    <p class="fw-bold text-success mb-0 trip-info-tile">₹ {{ number_format($trip->builty->total_amount ?? 0, 2) }}</p>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label small text-muted text-uppercase mb-1">Advance Amount</label>
                    <p class="fw-bold mb-0 trip-info-tile" style="color: #0284C7;">₹ {{ number_format($trip->builty->advance_amount ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial KPI Summary Cards -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-lg-2 col-sm-4 col-6">
            <div class="trip-kpi-card" style="border-bottom-color: #0284C7 !important;">
                <div class="small fw-bold text-uppercase text-muted" style="font-size: 0.68rem;">FastTag</div>
                <h5 class="fw-bold mb-0 mt-1" style="color: #0284C7;">₹ {{ number_format($trip->fasttag_total_amount ?? 0, 2) }}</h5>
            </div>
        </div>
        <div class="col-lg-2 col-sm-4 col-6">
            <div class="trip-kpi-card" style="border-bottom-color: #FD5523 !important;">
                <div class="small fw-bold text-uppercase text-muted" style="font-size: 0.68rem;">Fuel Amount</div>
                <h5 class="fw-bold mb-0 mt-1" style="color: #FD5523;">₹ {{ number_format($trip->fuel_amount ?? 0, 2) }}</h5>
            </div>
        </div>
        <div class="col-lg-2 col-sm-4 col-6">
            <div class="trip-kpi-card" style="border-bottom-color: #F59E0B !important;">
                <div class="small fw-bold text-uppercase text-muted" style="font-size: 0.68rem;">AdBlue Amount</div>
                <h5 class="fw-bold text-warning mb-0 mt-1">₹ {{ number_format($trip->adblue_total_amount ?? 0, 2) }}</h5>
            </div>
        </div>
        <div class="col-lg-2 col-sm-4 col-6">
            <div class="trip-kpi-card" style="border-bottom-color: #64748B !important;">
                <div class="small fw-bold text-uppercase text-muted" style="font-size: 0.68rem;">Other Expenses</div>
                <h5 class="fw-bold text-secondary mb-0 mt-1">₹ {{ number_format($trip->other_amount ?? 0, 2) }}</h5>
            </div>
        </div>
        <div class="col-lg-2 col-sm-4 col-6">
            <div class="trip-kpi-card" style="border-bottom-color: #10B981 !important;">
                <div class="small fw-bold text-uppercase text-muted" style="font-size: 0.68rem;">Trip Advance</div>
                <h5 class="fw-bold text-success mb-0 mt-1">₹ {{ number_format($trip->advance_total_amount ?? 0, 2) }}</h5>
            </div>
        </div>
        <div class="col-lg-2 col-sm-4 col-6">
            @php
                $totalTripExpense = floatval($trip->fasttag_total_amount ?? 0)
                    + floatval($trip->fuel_amount ?? 0)
                    + floatval($trip->adblue_total_amount ?? 0)
                    + floatval($trip->other_amount ?? 0)
                    + floatval($trip->advance_total_amount ?? 0);
            @endphp
            <div class="trip-kpi-card trip-kpi-total">
                <div class="small fw-bold text-uppercase" style="font-size: 0.68rem; color: #CBD5E1;">Total Expenses</div>
                <h5 class="fw-bold text-white mb-0 mt-1">₹ {{ number_format($totalTripExpense, 2) }}</h5>
            </div>
        </div>
    </div>

    <!-- FastTag Details -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0"><i class="bx bx-credit-card-front me-1"></i> FastTag Details</h6>
            <span class="badge bg-label-info">{{ $trip->fastTagDetails->count() }} Record(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th class="text-end">One Way (₹)</th>
                            <th class="text-end">Return (₹)</th>
                            <th class="text-end">Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trip->fastTagDetails as $idx => $ft)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td><strong>{{ $ft->location ?? '-' }}</strong></td>
                            <td>{{ $ft->date ? date('d M Y', strtotime($ft->date)) : '-' }}</td>
                            <td>{{ $ft->time ?? '-' }}</td>
                            <td class="text-end">{{ number_format($ft->one_way ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($ft->return ?? 0, 2) }}</td>
                            <td class="text-end fw-bold">{{ number_format($ft->amount ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-3 text-muted">No FastTag details recorded.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($trip->fastTagDetails->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="6" class="text-end">Total FastTag:</td>
                            <td class="text-end">₹ {{ number_format($trip->fastTagDetails->sum('amount'), 2) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Fuel Details -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0"><i class="bx bx-gas-pump me-1"></i> Fuel Details</h6>
            <span class="badge bg-label-primary">{{ $trip->fuelDetails->count() }} Record(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Fuel Pump</th>
                            <th>Fuel Company</th>
                            <th>Slip No</th>
                            <th class="text-end">Litres</th>
                            <th class="text-end">Rate (₹)</th>
                            <th class="text-end">Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trip->fuelDetails as $idx => $fd)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $fd->date ? date('d M Y', strtotime($fd->date)) : '-' }}</td>
                            <td>{{ $fd->fuelPump->name ?? '-' }}</td>
                            <td>{{ $fd->fuelPump->fuelCompany->name ?? '-' }}</td>
                            <td>{{ $fd->slip_no ?? '-' }}</td>
                            <td class="text-end">{{ number_format($fd->litre ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($fd->rate ?? 0, 2) }}</td>
                            <td class="text-end fw-bold">₹ {{ number_format($fd->amount ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-3 text-muted">No fuel details recorded.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($trip->fuelDetails->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="text-end">Total:</td>
                            <td class="text-end">{{ number_format($trip->fuelDetails->sum('litre'), 2) }} L</td>
                            <td></td>
                            <td class="text-end">₹ {{ number_format($trip->fuelDetails->sum('amount'), 2) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- AdBlue Details -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0"><i class="bx bx-water me-1"></i> AdBlue Details</h6>
            <span class="badge bg-label-warning">{{ $trip->adblueDetails->count() }} Record(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>AdBlue Company</th>
                            <th class="text-end">Quantity (L)</th>
                            <th class="text-end">Rate (₹)</th>
                            <th class="text-end">Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trip->adblueDetails as $idx => $ad)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $ad->date ? date('d M Y', strtotime($ad->date)) : '-' }}</td>
                            <td>{{ $ad->adBlueCompany->name ?? '-' }}</td>
                            <td class="text-end">{{ number_format($ad->qty ?? 0, 2) }}</td>
                            <td class="text-end">{{ number_format($ad->rate ?? 0, 2) }}</td>
                            <td class="text-end fw-bold">₹ {{ number_format($ad->amount ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-3 text-muted">No AdBlue details recorded.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($trip->adblueDetails->isNotEmpty())
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="3" class="text-end">Total:</td>
                            <td class="text-end">{{ number_format($trip->adblueDetails->sum('qty'), 2) }} L</td>
                            <td></td>
                            <td class="text-end">₹ {{ number_format($trip->adblueDetails->sum('amount'), 2) }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Other Amount & Advance Details (Two Columns) -->
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bx bx-receipt me-1"></i> Other Expenses</h6>
                    <span class="badge bg-label-secondary">{{ $trip->otherAmountDetails->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th class="text-end">Amount (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($trip->otherAmountDetails as $idx => $od)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>{{ $od->date ? date('d M Y', strtotime($od->date)) : '-' }}</td>
                                    <td>{{ $od->description ?? '-' }}</td>
                                    <td class="text-end fw-bold">₹ {{ number_format($od->amount ?? 0, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">No other expenses.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($trip->otherAmountDetails->isNotEmpty())
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="3" class="text-end">Total:</td>
                                    <td class="text-end">₹ {{ number_format($trip->otherAmountDetails->sum('amount'), 2) }}</td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bx bx-wallet me-1"></i> Advance Details</h6>
                    <span class="badge bg-label-dark">{{ $trip->advanceDetails->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Payment Mode</th>
                                    <th>Description</th>
                                    <th class="text-end">Amount (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($trip->advanceDetails as $idx => $adv)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>{{ $adv->date ? date('d M Y', strtotime($adv->date)) : '-' }}</td>
                                    <td><span class="badge bg-label-info">{{ ucfirst($adv->payment_mode ?? '-') }}</span></td>
                                    <td>{{ $adv->description ?? '-' }}</td>
                                    <td class="text-end fw-bold">₹ {{ number_format($adv->amount ?? 0, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-muted">No advance records.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($trip->advanceDetails->isNotEmpty())
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="4" class="text-end">Total:</td>
                                    <td class="text-end">₹ {{ number_format($trip->advanceDetails->sum('amount'), 2) }}</td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
