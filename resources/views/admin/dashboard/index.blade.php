@extends('admin.layouts.app')

@section('style')
<style>
    /* Hero Welcome Banner */
    .erp-dash-hero {
        background:
            radial-gradient(circle at 90% 18%, rgba(253, 85, 35, 0.22) 0%, transparent 40%),
            radial-gradient(circle at 12% 85%, rgba(20, 184, 166, 0.14) 0%, transparent 42%),
            linear-gradient(135deg, #041E25 0%, #062E39 58%, #0A4150 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 13px;
        padding: 1.35rem 1.5rem;
        color: #ffffff;
        box-shadow: 0 6px 24px rgba(4, 30, 37, 0.14);
        position: relative;
        overflow: hidden;
    }
    .erp-dash-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
        background-size: 28px 28px;
        pointer-events: none;
    }
    .erp-dash-hero-inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .erp-dash-greeting {
        font-size: 1.25rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 0.25rem;
        letter-spacing: -0.02em;
    }
    .erp-dash-sub {
        font-size: 0.84rem;
        color: #CBD5E1;
        margin: 0;
    }
    .erp-dash-sub strong {
        color: #FF8A65;
        font-weight: 600;
    }
    .erp-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }
    .erp-hero-btn {
        height: 35px;
        padding: 0 0.85rem;
        border-radius: 8px;
        font-size: 0.79rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        text-decoration: none !important;
        transition: all 0.16s ease;
        border: 1px solid transparent;
        cursor: pointer;
    }
    .erp-hero-btn-glass {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.18);
        color: #FFFFFF !important;
    }
    .erp-hero-btn-glass:hover {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(255, 255, 255, 0.3);
        color: #FFFFFF !important;
    }
    .erp-hero-btn-warn {
        background: rgba(245, 158, 11, 0.2);
        border-color: rgba(245, 158, 11, 0.4);
        color: #FDE68A !important;
    }
    .erp-hero-btn-warn:hover {
        background: #F59E0B;
        color: #FFFFFF !important;
    }
    .erp-hero-btn-accent {
        background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
        color: #FFFFFF !important;
        box-shadow: 0 3px 10px rgba(253, 85, 35, 0.35);
    }
    .erp-hero-btn-accent:hover {
        box-shadow: 0 5px 14px rgba(253, 85, 35, 0.45);
        transform: translateY(-1px);
        color: #FFFFFF !important;
    }

    /* Switcher Cards */
    .erp-filter-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        padding: 0.75rem 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        height: 100%;
        box-shadow: 0 1px 4px rgba(6, 46, 57, 0.04);
        transition: border-color 0.15s ease;
    }
    .erp-filter-card:hover {
        border-color: #CBD5E1;
    }
    .erp-filter-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .erp-filter-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748B;
        margin-bottom: 0.25rem;
        display: block;
    }
    .erp-filter-card .form-select {
        min-height: 34px;
        height: auto !important;
        padding: 0.3rem 2rem 0.3rem 0.65rem !important;
        line-height: 1.4 !important;
        font-size: 0.82rem;
        font-weight: 600;
        color: #062E39;
        border: 1px solid #E2E8F0;
        border-radius: 7px;
        background-color: #F8FAFC;
    }
    .erp-filter-card .form-select:focus {
        background-color: #ffffff;
        border-color: #062E39;
        box-shadow: 0 0 0 3px rgba(6, 46, 57, 0.08);
    }

    /* Section Title */
    .erp-section-head {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.92rem;
        font-weight: 700;
        color: #062E39;
        margin-bottom: 0.75rem;
    }
    .erp-section-head i {
        color: #FD5523;
        font-size: 1.1rem;
    }

    /* KPI Alert Cards */
    .erp-kpi-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-left-width: 4px;
        border-radius: 11px;
        padding: 1rem 1.15rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        height: 100%;
        box-shadow: 0 2px 8px rgba(6, 46, 57, 0.04);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .erp-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(6, 46, 57, 0.08);
    }
    .erp-kpi-danger { border-left-color: #EF4444; }
    .erp-kpi-warning { border-left-color: #F59E0B; }
    .erp-kpi-info { border-left-color: #0EA5E9; }
    .erp-kpi-value {
        font-size: 1.65rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 0.2rem;
    }
    .erp-kpi-label {
        font-size: 0.79rem;
        font-weight: 600;
        color: #64748B;
    }
    .erp-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    /* Chart Card */
    .erp-dash-card {
        background: #ffffff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(6, 46, 57, 0.04);
    }
    .erp-card-head-dark {
        background:
            radial-gradient(circle at 90% 20%, rgba(253, 85, 35, 0.22) 0%, transparent 45%),
            linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
        padding: 0.85rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .erp-card-head-dark h6 {
        color: #FFFFFF;
        margin: 0;
        font-size: 0.9rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }
    .erp-card-head-dark h6 i {
        color: #FF784E;
        font-size: 1.1rem;
    }
    .erp-head-link-btn {
        height: 32px;
        padding: 0 0.8rem;
        border-radius: 7px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #FFFFFF !important;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .erp-head-link-btn:hover {
        background: #FD5523;
        border-color: #FD5523;
        color: #FFFFFF !important;
    }
    .erp-modal-close {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }
    .erp-modal-close:hover {
        background: #FD5523;
        border-color: #FD5523;
        color: #FFFFFF;
    }

    /* P&L Summary Strip */
    .erp-pnl-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .erp-pnl-stat {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 9px;
        padding: 0.65rem 0.9rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .erp-pnl-stat-label {
        font-size: 0.73rem;
        font-weight: 600;
        color: #64748B;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }
    .erp-pnl-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    .erp-pnl-stat-val {
        font-size: 0.95rem;
        font-weight: 800;
        color: #0F172A;
    }

    @media (max-width: 767.98px) {
        .erp-pnl-summary {
            grid-template-columns: 1fr;
        }
        .erp-dash-hero {
            padding: 1.1rem;
        }
        .erp-dash-greeting {
            font-size: 1.1rem;
        }
        .erp-hero-actions {
            width: 100%;
        }
        .erp-hero-btn {
            flex: 1 1 auto;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
@php
    $user = auth()->user();
    $isSuperAdmin = $user->isSuperAdmin();
    $isCompanyAdmin = $user->isCompanyAdmin();

    $currentCompanyId = session('current_company_id');
    $companies = $isSuperAdmin
        ? \App\Models\Company::where('status','active')->orderBy('name')->get()
        : $user->accessibleCompanies()->where('status','active')->orderBy('name')->get();
    if ($user->company_id) {
        $ownCompany = \App\Models\Company::find($user->company_id);
        if ($ownCompany && $ownCompany->status === 'active' && !$companies->contains('id',$ownCompany->id)) {
            $companies->prepend($ownCompany);
        }
    }

    $currentBranchId = session('current_branch_id');
    if ($isSuperAdmin) {
        $branches = \App\Models\Branch::where('status', 'active')->orderBy('name')->get();
    } elseif ($isCompanyAdmin) {
        $branches = \App\Models\Branch::where('company_id', $user->company_id)->where('status', 'active')->orderBy('name')->get();
    } else {
        $branches = \App\Models\Branch::whereIn('id', $user->assigned_branch_ids)->where('status', 'active')->orderBy('name')->get();
    }
@endphp

<div class="container-fluid flex-grow-1 container-p-y">

    {{-- Welcome Hero Banner --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="erp-dash-hero">
                <div class="erp-dash-hero-inner">
                    <div>
                        <h4 class="erp-dash-greeting">Welcome back, {{ $user->first_name }}!</h4>
                        <p class="erp-dash-sub">
                            @if($isSuperAdmin)
                                Full system access. Manage companies, branches, and transport operations from one place.
                            @elseif($isCompanyAdmin)
                                Managing <strong>{{ $user->company->name ?? 'N/A' }}</strong>
                            @else
                                Branch: <strong>{{ $user->branch->name ?? 'N/A' }}</strong>
                            @endif
                        </p>
                    </div>
                    <div class="erp-hero-actions">
                        <a href="{{ route('admin.profile') }}" class="erp-hero-btn erp-hero-btn-glass">
                            <i class="bx bx-user"></i>
                            <span>Profile</span>
                        </a>
                        @if(!$isSuperAdmin && !$isCompanyAdmin)
                        <a href="{{ route('admin.leaves.create') }}" class="erp-hero-btn erp-hero-btn-warn">
                            <i class="bx bx-exit"></i>
                            <span>Apply Leave</span>
                        </a>
                        @endif
                        @canany(['create trips', 'create bulties', 'import trip data'])
                        <button type="button" class="erp-hero-btn erp-hero-btn-glass" data-bs-toggle="modal" data-bs-target="#importTripModal">
                            <i class="bx bx-import"></i>
                            <span>Import</span>
                        </button>
                        <a href="{{ route('admin.transport.trips.download-template') }}" class="erp-hero-btn erp-hero-btn-glass">
                            <i class="bx bx-download"></i>
                            <span>Template</span>
                        </a>
                        @endcanany
                        @can('view bulties')
                        <a href="{{ route('admin.transport.bulties.index') }}" class="erp-hero-btn erp-hero-btn-accent">
                            <i class="bx bx-receipt"></i>
                            <span>Bilties</span>
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Company, Year & Branch Switcher --}}
    <div class="row mb-3 g-3">
        <div class="col-12 col-md-4">
            <div class="erp-filter-card">
                <span class="erp-filter-icon" style="background: rgba(6, 46, 57, 0.08); color: #062E39;">
                    <i class="bx bx-building"></i>
                </span>
                <div class="flex-grow-1" style="min-width: 0;">
                    <span class="erp-filter-label">Company</span>
                    <form method="POST" action="{{ route('admin.switch-company') }}" class="mb-0">
                        @csrf
                        <select name="company_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            @if($isSuperAdmin)
                                <option value="all" {{ $currentCompanyId === 'all' ? 'selected' : '' }}>All Companies</option>
                            @endif
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" {{ $currentCompanyId == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="erp-filter-card">
                <span class="erp-filter-icon" style="background: rgba(253, 85, 35, 0.1); color: #FD5523;">
                    <i class="bx bx-calendar"></i>
                </span>
                <div class="flex-grow-1" style="min-width: 0;">
                    <span class="erp-filter-label">Financial Year</span>
                    <form method="POST" action="{{ route('admin.switch-year') }}" class="mb-0">
                        @csrf
                        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ session('current_year') === 'all' ? 'selected' : '' }}>All Years</option>
                            @for($y = 2025; $y <= date('Y'); $y++)
                                <option value="{{ $y }}" {{ (session('current_year') ?: date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="erp-filter-card">
                <span class="erp-filter-icon" style="background: rgba(14, 165, 233, 0.1); color: #0284C7;">
                    <i class="bx bx-git-branch"></i>
                </span>
                <div class="flex-grow-1" style="min-width: 0;">
                    <span class="erp-filter-label">Branch</span>
                    <form method="POST" action="{{ route('admin.switch-branch') }}" class="mb-0">
                        @csrf
                        <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            @if($isSuperAdmin || $isCompanyAdmin || count($user->assigned_branch_ids) > 1)
                                <option value="all" {{ ($currentBranchId === 'all' || empty($currentBranchId)) ? 'selected' : '' }}>All Authorized Branches</option>
                            @endif
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}" {{ $currentBranchId == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Vehicle Expiring Document Count --}}
    @if(isset($kpi['expiring_documents']) && $kpi['expiring_documents']->count() > 0)
    @php
        $expiredCount = $kpi['expiring_documents']->filter(fn($d) => $d['days_left'] <= 0)->count();
        $expiring1Day = $kpi['expiring_documents']->filter(fn($d) => $d['days_left'] == 1)->count();
        $expiring5Days = $kpi['expiring_documents']->filter(fn($d) => $d['days_left'] >= 1 && $d['days_left'] <= 5)->count();
    @endphp
    <div class="erp-section-head">
        <i class="bx bx-file"></i>
        <span>Vehicle Expiring Document Count</span>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-4">
            <div class="erp-kpi-card erp-kpi-danger">
                <div>
                    <div class="erp-kpi-value text-danger">{{ $expiredCount }}</div>
                    <div class="erp-kpi-label">Expired Documents</div>
                </div>
                <span class="erp-kpi-icon" style="background: rgba(239, 68, 68, 0.1); color: #EF4444;">
                    <i class="bx bx-error-circle"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="erp-kpi-card erp-kpi-warning">
                <div>
                    <div class="erp-kpi-value text-warning">{{ $expiring1Day }}</div>
                    <div class="erp-kpi-label">Expiring in 1 Day</div>
                </div>
                <span class="erp-kpi-icon" style="background: rgba(245, 158, 11, 0.12); color: #D97706;">
                    <i class="bx bx-time-five"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="erp-kpi-card erp-kpi-info">
                <div>
                    <div class="erp-kpi-value" style="color: #0284C7;">{{ $expiring5Days }}</div>
                    <div class="erp-kpi-label">Expiring in 5 Days</div>
                </div>
                <span class="erp-kpi-icon" style="background: rgba(14, 165, 233, 0.1); color: #0284C7;">
                    <i class="bx bx-calendar-exclamation"></i>
                </span>
            </div>
        </div>
    </div>
    @endif

    {{-- Profit & Loss Trend --}}
    @if(isset($kpi['monthly_pnl']))
    <div class="row mb-3">
        <div class="col-12">
            <div class="erp-dash-card">
                <div class="erp-card-head-dark">
                    <h6><i class="bx bx-trending-up"></i> Profit &amp; Loss Trend</h6>
                    <a href="{{ route('admin.reports.profit-loss') }}" class="erp-head-link-btn">
                        <span>View Full Report</span>
                        <i class="bx bx-right-arrow-alt"></i>
                    </a>
                </div>
                <div class="card-body p-3">
                    <div class="erp-pnl-summary">
                        <div class="erp-pnl-stat">
                            <span class="erp-pnl-stat-label"><span class="erp-pnl-dot" style="background: #10B981;"></span>Total Income</span>
                            <span class="erp-pnl-stat-val text-success" id="pnlTotalIncome">₹ 0</span>
                        </div>
                        <div class="erp-pnl-stat">
                            <span class="erp-pnl-stat-label"><span class="erp-pnl-dot" style="background: #FD5523;"></span>Total Expenses</span>
                            <span class="erp-pnl-stat-val" style="color: #FD5523;" id="pnlTotalExpense">₹ 0</span>
                        </div>
                        <div class="erp-pnl-stat">
                            <span class="erp-pnl-stat-label"><span class="erp-pnl-dot" style="background: #062E39;"></span>Net Profit</span>
                            <span class="erp-pnl-stat-val" style="color: #062E39;" id="pnlNetProfit">₹ 0</span>
                        </div>
                    </div>
                    <div id="profitLossChart"></div>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

<!-- Import Builty & Trips Modal -->
<div class="modal fade" id="importTripModal" tabindex="-1" aria-labelledby="importTripModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <form method="POST" action="{{ route('admin.transport.trips.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="erp-card-head-dark" style="padding: 1rem 1.25rem;">
                    <h6 id="importTripModalLabel" style="font-size: 0.95rem;"><i class="bx bx-import"></i> Import Builty &amp; Trips</h6>
                    <button type="button" class="erp-modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="bx bx-x"></i></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">Upload an Excel/CSV file to create or update <strong>Builty (LR)</strong> and <strong>Trip</strong> records together in the same sheet.</p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small" style="color: #334155;">Choose Excel File (.xlsx, .xls, .csv) <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required style="padding-top: 0.45rem;">
                    </div>
                    <div class="p-2.5 px-3 rounded-3 mb-3" style="background: rgba(6, 46, 57, 0.05); border: 1px solid rgba(6, 46, 57, 0.12); padding: 0.6rem 0.85rem;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <span class="small" style="color: #062E39;"><i class="bx bx-info-circle me-1" style="color: #FD5523;"></i> Need sample format?</span>
                            <a href="{{ route('admin.transport.trips.download-template') }}" class="small fw-bold text-decoration-none" style="color: #FD5523 !important;">Download Template</a>
                        </div>
                    </div>
                    <div class="p-2.5 px-3 rounded-3 bg-light border" style="padding: 0.65rem 0.85rem;">
                        <div class="small fw-bold mb-1" style="color: #062E39;"><i class="bx bx-check-double text-success me-1"></i> Supported Details Include:</div>
                        <div class="text-muted" style="font-size: 0.76rem; line-height: 1.45;">
                            LR Details &bull; Consignor/Consignee &bull; Vehicle &amp; Driver &bull; Items/Freight &bull; GRN Details (Posting Date, Mat Doc, Gate Entry No, Supplier, Supplier No, Challan No, Gate Out Date, PO Item, Transporter Code/Name, Material Name, Challan Qty, Final Wgt) &bull; FastTag &bull; Fuel &bull; AdBlue &bull; Advance
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2 px-4">
                    <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="height: 38px; border-radius: 8px; font-weight: 600;">Cancel</button>
                    <button type="submit" class="btn btn-sm text-white px-3" style="height: 38px; border-radius: 8px; font-weight: 600; background: linear-gradient(135deg, #062E39 0%, #0A4150 100%); border: none;">
                        <i class="bx bx-upload me-1"></i> Import Bilties &amp; Trips
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
@if(isset($kpi['monthly_pnl']))
document.addEventListener('DOMContentLoaded', function() {
    const pnlData = @json($kpi['monthly_pnl']);
    const profitSeries = pnlData.income.map((inc, i) => inc - pnlData.expense[i]);
    const totalIncome = pnlData.income.reduce((a, b) => a + Number(b || 0), 0);
    const totalExpense = pnlData.expense.reduce((a, b) => a + Number(b || 0), 0);
    const netProfit = totalIncome - totalExpense;

    function formatInrCompact(val) {
        const abs = Math.abs(val);
        const sign = val < 0 ? '-' : '';
        if (abs >= 10000000) return sign + '₹ ' + (abs / 10000000).toFixed(2).replace(/\.00$/, '') + ' Cr';
        if (abs >= 100000) return sign + '₹ ' + (abs / 100000).toFixed(2).replace(/\.00$/, '') + ' L';
        if (abs >= 1000) return sign + '₹ ' + (abs / 1000).toFixed(1).replace(/\.0$/, '') + ' K';
        return sign + '₹ ' + Math.round(abs).toLocaleString('en-IN');
    }

    const incEl = document.getElementById('pnlTotalIncome');
    const expEl = document.getElementById('pnlTotalExpense');
    const netEl = document.getElementById('pnlNetProfit');
    if (incEl) incEl.textContent = formatInrCompact(totalIncome);
    if (expEl) expEl.textContent = formatInrCompact(totalExpense);
    if (netEl) {
        netEl.textContent = formatInrCompact(netProfit);
        netEl.style.color = netProfit >= 0 ? '#062E39' : '#EF4444';
    }

    const pnlOptions = {
        series: [
            { name: 'Income', type: 'bar', data: pnlData.income },
            { name: 'Expenses', type: 'bar', data: pnlData.expense },
            { name: 'Profit', type: 'line', data: profitSeries }
        ],
        chart: {
            height: 330,
            type: 'line',
            stacked: false,
            fontFamily: "'Plus Jakarta Sans', 'Public Sans', sans-serif",
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        colors: ['#10B981', '#FD5523', '#062E39'],
        stroke: { width: [0, 0, 3], curve: 'smooth' },
        plotOptions: {
            bar: {
                columnWidth: '52%',
                borderRadius: 5,
                borderRadiusApplication: 'end'
            }
        },
        grid: {
            borderColor: '#E2E8F0',
            strokeDashArray: 4,
            padding: { left: 8, right: 8 }
        },
        annotations: {
            yaxis: [{
                y: 0,
                borderColor: '#CBD5E1',
                strokeDashArray: 0
            }]
        },
        fill: { opacity: [0.92, 0.92, 1] },
        labels: pnlData.months,
        xaxis: {
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: { colors: '#64748B', fontSize: '11px', fontWeight: 600 }
            }
        },
        markers: {
            size: [0, 0, 4],
            strokeColors: '#ffffff',
            strokeWidth: 2,
            hover: { size: 6 }
        },
        yaxis: {
            labels: {
                style: { colors: '#64748B', fontSize: '11px', fontWeight: 600 },
                formatter: v => formatInrCompact(v)
            }
        },
        tooltip: {
            shared: true,
            intersect: false,
            theme: 'light',
            y: { formatter: v => '₹ ' + Math.round(v).toLocaleString('en-IN') }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right',
            fontSize: '12px',
            fontWeight: 600,
            markers: { radius: 12 }
        },
        responsive: [{
            breakpoint: 576,
            options: {
                chart: { height: 260 },
                legend: { horizontalAlign: 'center' },
                plotOptions: { bar: { columnWidth: '65%' } }
            }
        }]
    };

    const pnlChart = new ApexCharts(document.querySelector('#profitLossChart'), pnlOptions);
    pnlChart.render();
});
@endif
</script>
@endsection
