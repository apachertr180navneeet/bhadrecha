@extends('admin.layouts.app')

@php
if (!function_exists('inr_format')) {
    function inr_format($num) {
        $num = round($num, 0);
        $explrestunits = "";
        if (strlen($num) > 3) {
            $lastthree = substr($num, strlen($num) - 3, strlen($num));
            $restunits = substr($num, 0, strlen($num) - 3);
            $restunits = (strlen($restunits) % 2 == 1) ? "0" . $restunits : $restunits;
            $expunit = str_split($restunits, 2);
            for ($i = 0; $i < sizeof($expunit); $i++) {
                if ($i == 0) {
                    $explrestunits .= (int)$expunit[$i] . ",";
                } else {
                    $explrestunits .= $expunit[$i] . ",";
                }
            }
            $thecash = $explrestunits . $lastthree;
        } else {
            $thecash = $num;
        }
        return $thecash;
    }
}
@endphp

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-line-chart"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Profit &amp; Loss Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Profit &amp; Loss</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.profit-loss.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.reports.profit-loss.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> Export PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.profit-loss') }}" class="row g-2 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="form-label">From Date</label>
                <input type="date" max="9999-12-31" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label">To Date</label>
                <input type="date" max="9999-12-31" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Year</label>
                <select name="year" class="form-select form-select-sm">
                    <option value="">All Years</option>
                    @for($y = date('Y'); $y >= 2025; $y--)
                        <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.profit-loss') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Total Income</div>
                    <div class="kpi-value">₹{{ inr_format($summary['total_income']) }}</div>
                    <div class="kpi-sub">Freight revenue</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-trending-up"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div>
                    <div class="kpi-label">Total Expenses</div>
                    <div class="kpi-value">₹{{ inr_format($summary['total_expenses']) }}</div>
                    <div class="kpi-sub">Operating &amp; trip costs</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-trending-down"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card {{ $summary['net_profit'] >= 0 ? 'kpi-featured' : 'kpi-amber' }}">
                <div>
                    <div class="kpi-label">{{ $summary['net_profit'] >= 0 ? 'Net Profit' : 'Net Loss' }}</div>
                    <div class="kpi-value">₹{{ inr_format(abs($summary['net_profit'])) }}</div>
                    <div class="kpi-sub">Income minus expenses</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Profit Margin</div>
                    <div class="kpi-value">
                        @if($summary['total_income'] > 0)
                            {{ number_format(($summary['net_profit'] / $summary['total_income']) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </div>
                    <div class="kpi-sub">Net margin ratio</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-pie-chart-alt-2"></i></div>
            </div>
        </div>
    </div>

    {{-- Income & Expense Breakdown Panels --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="billing-panel-card h-100">
                <div class="billing-panel-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="bx bx-plus-circle me-2"></i>Income Breakdown</h5>
                    <span class="billing-panel-count">₹{{ inr_format($summary['total_income']) }}</span>
                </div>
                <div class="card-body p-3">
                    <div class="billing-panel-box-white mb-0">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="fw-semibold text-dark">Freight Charges</td>
                                <td class="text-end fw-bold text-dark">₹{{ inr_format($summary['total_income']) }}</td>
                            </tr>
                            <tr class="border-top">
                                <td class="fw-semibold text-dark">Total Advance</td>
                                <td class="text-end fw-bold text-success">₹{{ inr_format($summary['total_advance']) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="billing-panel-card h-100">
                <div class="billing-panel-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="bx bx-minus-circle me-2"></i>Expense Breakdown</h5>
                    <span class="billing-panel-count">₹{{ inr_format($summary['total_expenses']) }}</span>
                </div>
                <div class="card-body p-3">
                    <div class="billing-panel-box-white mb-0">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-dark">Fuel</td>
                                <td class="text-end fw-semibold">₹{{ inr_format($summary['fuel_expense']) }}</td>
                            </tr>
                            <tr>
                                <td class="text-dark">FastTag (Toll)</td>
                                <td class="text-end fw-semibold">₹{{ inr_format($summary['fasttag_expense']) }}</td>
                            </tr>
                            <tr>
                                <td class="text-dark">AdBlue</td>
                                <td class="text-end fw-semibold">₹{{ inr_format($summary['adblue_expense']) }}</td>
                            </tr>
                            <tr>
                                <td class="text-dark">Other Trip Expenses</td>
                                <td class="text-end fw-semibold">₹{{ inr_format($summary['other_trip_expense']) }}</td>
                            </tr>
                            <tr>
                                <td class="text-dark">Trip Advance</td>
                                <td class="text-end fw-semibold">₹{{ inr_format($summary['total_trip_advance']) }}</td>
                            </tr>
                            <tr>
                                <td class="text-dark">Bilty Commission</td>
                                <td class="text-end fw-semibold">₹{{ inr_format($summary['total_commission']) }}</td>
                            </tr>
                            <tr class="border-top">
                                <td class="fw-bold text-dark">Total Expenses</td>
                                <td class="text-end fw-bold text-danger">₹{{ inr_format($summary['total_expenses']) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly Trend Chart --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-bar-chart-alt me-2"></i>Monthly Trend</h5>
            <span class="billing-panel-count">Income vs Expenses</span>
        </div>
        <div class="card-body p-3">
            <div class="erp-chart-scroll">
                <div id="pnlReportChart" class="erp-chart-min-w"></div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartMonths = @json($months);
    const chartData = @json($monthlyData);

    const incomeArr = chartData.map(d => d.income);
    const expenseArr = chartData.map(d => d.expense);
    const profitArr = chartData.map((d, i) => d.income - d.expense);

    const isMobile = window.innerWidth < 768;
    const dispMonths = isMobile ? chartMonths.slice(-6).map(m => String(m).split(' ')[0]) : chartMonths;
    const dispIncome = isMobile ? incomeArr.slice(-6) : incomeArr;
    const dispExpense = isMobile ? expenseArr.slice(-6) : expenseArr;
    const dispProfit = isMobile ? profitArr.slice(-6) : profitArr;

    const options = {
        series: [
            { name: 'Income', type: 'bar', data: dispIncome },
            { name: 'Expenses', type: 'bar', data: dispExpense },
            { name: 'Profit', type: 'line', data: dispProfit }
        ],
        chart: { height: isMobile ? 270 : 380, type: 'line', stacked: false, toolbar: { show: false } },
        colors: ['#10b981', '#ef4444', '#062E39'],
        stroke: { width: isMobile ? [0, 0, 2.5] : [0, 0, 3], curve: 'smooth' },
        plotOptions: { bar: { columnWidth: isMobile ? '60%' : '40%', endingShape: 'rounded' } },
        fill: { opacity: [0.85, 0.85, 1], gradient: { inverseColors: false, shade: 'light', type: 'vertical', opacityFrom: 0.85, opacityTo: 0.55 } },
        labels: dispMonths,
        xaxis: { labels: { rotate: 0, style: { fontSize: isMobile ? '10px' : '11px' } } },
        markers: { size: isMobile ? [0, 0, 3] : 0 },
        yaxis: {
            tickAmount: isMobile ? 4 : 5,
            labels: {
                style: { fontSize: isMobile ? '10px' : '11px' },
                formatter: v => '₹ ' + Math.round(v).toLocaleString('en-IN')
            }
        },
        tooltip: { shared: true, intersect: false, y: { formatter: v => '₹ ' + Math.round(v).toLocaleString('en-IN') } },
        legend: { position: 'top', horizontalAlign: 'center', fontSize: isMobile ? '11px' : '12px' }
    };

    const chart = new ApexCharts(document.querySelector('#pnlReportChart'), options);
    chart.render();
});
</script>
@endsection
