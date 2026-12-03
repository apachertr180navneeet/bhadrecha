@extends('admin.layouts.app')

@section('content')
@php
    $user = auth()->user();
    $isSuperAdmin = $user->isSuperAdmin();
    $hasAllCompanyAccess = $user->hasAllCompanyAccess();
    $isCompanyAdmin = $user->isCompanyAdmin();

    $currentCompanyId = session('current_company_id');
    $companies = $hasAllCompanyAccess
        ? \App\Models\Company::where('status','active')->orderBy('name')->get()
        : $user->accessibleCompanies()->where('status','active')->orderBy('name')->get();
    if ($user->company_id) {
        $ownCompany = \App\Models\Company::find($user->company_id);
        if ($ownCompany && $ownCompany->status === 'active' && !$companies->contains('id',$ownCompany->id)) {
            $companies->prepend($ownCompany);
        }
    }

    $currentBranchId = session('current_branch_id');
    $branchQuery = \App\Models\Branch::where('status', 'active')->orderBy('name');
    if ($hasAllCompanyAccess) {
        // All active branches
    } elseif ($isCompanyAdmin) {
        $branchQuery->where('company_id', $user->company_id);
    } else {
        $branchQuery->whereIn('id', $user->assigned_branch_ids);
    }
    if (!empty($currentCompanyId) && $currentCompanyId !== 'all') {
        $branchQuery->where('company_id', $currentCompanyId);
    }
    $branches = $branchQuery->get();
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
                            @if($hasAllCompanyAccess)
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
                    <div class="erp-chart-scroll">
                        <div id="profitLossChart" class="erp-chart-min-w"></div>
                    </div>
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

    const isMobile = window.innerWidth < 768;
    const rawMonths = pnlData.months || [];
    const chartMonths = isMobile ? rawMonths.slice(-6).map(m => String(m).split(' ')[0]) : rawMonths;
    const chartIncome = isMobile ? (pnlData.income || []).slice(-6) : (pnlData.income || []);
    const chartExpense = isMobile ? (pnlData.expense || []).slice(-6) : (pnlData.expense || []);
    const chartProfit = isMobile ? (profitSeries || []).slice(-6) : (profitSeries || []);

    const pnlOptions = {
        series: [
            { name: 'Income', type: 'bar', data: chartIncome },
            { name: 'Expenses', type: 'bar', data: chartExpense },
            { name: 'Profit', type: 'line', data: chartProfit }
        ],
        chart: {
            height: isMobile ? 250 : 330,
            type: 'line',
            stacked: false,
            fontFamily: "'Plus Jakarta Sans', 'Public Sans', sans-serif",
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        colors: ['#10B981', '#FD5523', '#062E39'],
        stroke: { width: isMobile ? [0, 0, 2.5] : [0, 0, 3], curve: 'smooth' },
        plotOptions: {
            bar: {
                columnWidth: isMobile ? '62%' : '52%',
                borderRadius: isMobile ? 4 : 5,
                borderRadiusApplication: 'end'
            }
        },
        grid: {
            borderColor: '#E2E8F0',
            strokeDashArray: 4,
            padding: isMobile ? { left: 2, right: 4 } : { left: 8, right: 8 }
        },
        annotations: {
            yaxis: [{
                y: 0,
                borderColor: '#CBD5E1',
                strokeDashArray: 0
            }]
        },
        fill: { opacity: [0.92, 0.92, 1] },
        labels: chartMonths,
        xaxis: {
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                rotate: 0,
                style: { colors: '#64748B', fontSize: isMobile ? '10px' : '11px', fontWeight: 600 }
            }
        },
        markers: {
            size: isMobile ? [0, 0, 3.5] : [0, 0, 4],
            strokeColors: '#ffffff',
            strokeWidth: 2,
            hover: { size: 6 }
        },
        yaxis: {
            tickAmount: isMobile ? 4 : 5,
            labels: {
                style: { colors: '#64748B', fontSize: isMobile ? '10px' : '11px', fontWeight: 600 },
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
            horizontalAlign: isMobile ? 'center' : 'right',
            fontSize: isMobile ? '11px' : '12px',
            fontWeight: 600,
            markers: { radius: 12 }
        }
    };

    const pnlChart = new ApexCharts(document.querySelector('#profitLossChart'), pnlOptions);
    pnlChart.render();
});
@endif
</script>
@endsection
