@extends('admin.layouts.app')

@section('content')
@php
    $empCollection = collect($employees);
    $totalEmployees = $empCollection->count();
    $totalCompanies = $empCollection->pluck('company_name')->filter()->unique()->count();
    $totalBasePayroll = $empCollection->sum('base_salary');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-group"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Employee Salary Dashboard</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Employee Salary</a></li>
                            <li class="breadcrumb-item active">Employee List</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="billing-panel-count">{{ $totalEmployees }} Employee{{ $totalEmployees === 1 ? '' : 's' }}</span>
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Employees</div>
                        <div class="kpi-value">{{ $totalEmployees }}</div>
                        <div class="kpi-sub">Active payroll directory</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-user-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Companies</div>
                        <div class="kpi-value">{{ $totalCompanies }}</div>
                        <div class="kpi-sub">Organizations in view</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-buildings"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Monthly Base Payroll</div>
                        <div class="kpi-value">₹{{ number_format($totalBasePayroll, 2) }}</div>
                        <div class="kpi-sub">Combined base salary</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters Panel --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.employee-salary.employees-list') }}" id="filterForm">
            <div class="row g-2 align-items-end">
                <div class="col-lg-5 col-md-5">
                    <label class="form-label" for="search">Search Employee</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                        <input type="text" id="search" name="search" class="form-control" placeholder="Search by name, ID, title..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <label class="form-label" for="company_id">Company</label>
                    <select id="company_id" name="company_id" class="form-select form-select-sm">
                        <option value="">All Companies</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ $selected_company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-erp-orange btn-sm flex-fill">
                        <i class="bx bx-filter-alt me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.employee-salary.employees-list') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm flex-fill">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Data Table Container --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-list-ol me-1 text-primary"></i>Employee Payroll Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalEmployees }} Records Found</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        @if(auth()->user()->can('view employee salary') || auth()->user()->can('edit employee salary') || auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin())
                        <th class="text-center text-nowrap">Actions</th>
                        @endif
                        <th>Employee ID</th>
                        <th>Employee Details</th>
                        <th>Role</th>
                        <th>Company</th>
                        <th>Branch</th>
                        <th class="text-end">Base Salary</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                    <tr>
                        @if(auth()->user()->can('view employee salary') || auth()->user()->can('edit employee salary') || auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin() || auth()->id() == $emp['id'])
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.employee-salary.details', $emp['id']) }}" class="btn btn-tbl-action btn-tbl-view" title="View Details">
                                    <i class="bx bx-show"></i>
                                </a>
                                @can('edit employee salary')
                                <button onclick="openSalaryModal({{ json_encode($emp) }})" class="btn btn-tbl-action btn-tbl-pay" type="button" title="Process Salary">
                                    <i class="bx bx-receipt"></i>
                                </button>
                                @endcan
                            </div>
                        </td>
                        @endif
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $emp['employee_id'] }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-initial-custom {{ $emp['avatar_color'] }}">
                                    {{ substr($emp['name'], 0, 1) }}{{ substr(strstr($emp['name'], ' '), 1, 1) }}
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold text-dark">{{ $emp['name'] }}</span>
                                    <small class="text-muted">{{ $emp['email'] }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-medium text-dark text-nowrap">{{ $emp['designation'] }}</td>
                        <td class="text-nowrap"><span class="badge bg-label-info">{{ $emp['company_name'] }}</span></td>
                        <td class="text-nowrap"><span class="badge bg-label-secondary">{{ $emp['branch_name'] }}</span></td>
                        <td class="text-end fw-bold text-dark text-nowrap">₹{{ number_format($emp['base_salary'], 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin() ? 7 : 6 }}" class="text-center py-5">
                            <i class="bx bx-user-x inv-empty-icon"></i>
                            <h6 class="text-muted mb-1">No employees match the filter criteria.</h6>
                            <p class="text-muted mb-0 small">Try removing search keywords or altering filters.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Sliding interactive Modal "Process Salary" --}}
<div class="modal fade" id="salaryProcessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0 erp-modal-content">
            <div class="modal-header erp-modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-white erp-modal-title mb-0" id="modalTitle">Process Salary</h5>
                    <p class="text-white-50 small mb-0" id="modalSubTitle">Compute payouts and adjustments</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body erp-modal-body p-3">
                <form id="salaryProcessForm" onsubmit="submitProcessSalary(event)">
                    <input type="hidden" id="emp_id">

                    <div class="row g-2 mb-3 pb-2 border-bottom">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted mb-0">Employee ID</label>
                            <p class="form-control-plaintext text-dark fw-bold py-0 mb-0" id="emp_code">-</p>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted mb-0">Designation</label>
                            <p class="form-control-plaintext text-dark fw-bold py-0 mb-0" id="emp_designation">-</p>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small text-dark fw-bold mb-1" for="modal_base_salary">Base Salary (₹)</label>
                        <input type="number" id="modal_base_salary" class="form-control form-control-sm fw-bold text-dark" readonly>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small text-success fw-bold mb-1" for="modal_allowances">Allowances (₹)</label>
                            <input type="number" id="modal_allowances" class="form-control form-control-sm border-success text-success" oninput="calculateNet()" value="0" min="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-danger fw-bold mb-1" for="modal_deductions">Deductions (₹)</label>
                            <input type="number" id="modal_deductions" class="form-control form-control-sm border-danger text-danger" oninput="calculateNet()" value="0" min="0">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small text-warning fw-bold mb-1" for="modal_incentives">Pending Incentives (₹)</label>
                            <input type="number" id="modal_incentives" class="form-control form-control-sm border-warning text-warning fw-bold" readonly>
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-info fw-bold mb-1" for="modal_advance_deduction">Advance Deduction (₹)</label>
                            <input type="number" id="modal_advance_deduction" class="form-control form-control-sm border-info text-info fw-bold" readonly>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark small text-uppercase mb-2"><i class="bx bx-calendar-check text-primary me-1"></i> Attendance Summary</h6>
                    <input type="hidden" id="modal_working_days">
                    <input type="hidden" id="modal_attended_days">
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <div class="border rounded p-2 text-center bg-light">
                                <small class="text-muted d-block">Working Days</small>
                                <span class="fw-bold text-dark fs-5" id="modal_working_days_label">0</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-2 text-center bg-light">
                                <small class="text-muted d-block">Attended</small>
                                <span class="fw-bold text-success fs-5" id="modal_attended_days_label">0</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-2 text-center bg-light">
                                <small class="text-muted d-block">Absent</small>
                                <span class="fw-bold text-danger fs-5" id="modal_absent_days_label">0</span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold mb-1" for="modal_month">Month</label>
                            <select id="modal_month" class="form-select form-select-sm">
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ $m == date('m') ? 'selected' : '' }}>{{ Carbon\Carbon::create()->month($m)->format('F') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold mb-1" for="modal_year">Year</label>
                            <select id="modal_year" class="form-select form-select-sm">
                                <option value="{{ date('Y') }}">{{ date('Y') }}</option>
                                <option value="{{ date('Y')+1 }}">{{ date('Y')+1 }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="live-calc-box">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">Per Day Rate (Base ÷ Working Days):</span>
                                <span class="fw-semibold text-dark" id="modal_per_day_label">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">Attendance Salary (Per Day × Attended):</span>
                                <span class="fw-semibold text-primary" id="modal_att_salary_label">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">+ Allowances:</span>
                                <span class="fw-semibold text-success" id="modal_allowances_label">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">+ Incentives:</span>
                                <span class="fw-semibold text-warning" id="modal_incentives_label">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">- Deductions:</span>
                                <span class="fw-semibold text-danger" id="modal_deductions_label">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">- Advance Deduction:</span>
                                <span class="fw-semibold text-info" id="modal_advance_label">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                <span class="text-dark fw-bold fs-6">Net Payout Amount:</span>
                                <span class="text-primary fw-bold fs-5" id="modal_net_payable">₹ 0.00</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-check-double me-1"></i> Disburse Salary</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Toast Container for Notifications --}}
<div class="toast-container">
    <div id="actionToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2">
                <i class="bx bxs-check-circle fs-5"></i>
                <span id="toastMessage">Action performed successfully!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    let currentEmployee = null;
    let toastBootstrap = null;

    document.addEventListener('DOMContentLoaded', function() {
        const toastEl = document.getElementById('actionToast');
        if (toastEl) {
            toastBootstrap = new bootstrap.Toast(toastEl, { delay: 4000 });
        }
    });

    function showToast(message, type = 'success') {
        const toastEl = document.getElementById('actionToast');
        const toastMsg = document.getElementById('toastMessage');
        
        if (toastEl && toastMsg && toastBootstrap) {
            toastMsg.innerText = message;
            toastEl.className = 'toast align-items-center text-white border-0';
            if (type === 'success') toastEl.classList.add('bg-success');
            else if (type === 'info') toastEl.classList.add('bg-info');
            else if (type === 'danger') toastEl.classList.add('bg-danger');
            else toastEl.classList.add('bg-warning');
            toastBootstrap.show();
        } else {
            Swal.fire({ icon: type === 'danger' ? 'error' : type, title: type.charAt(0).toUpperCase() + type.slice(1), text: message, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
        }
    }

    function openSalaryModal(employee) {
        currentEmployee = employee;
        
        document.getElementById('emp_id').value = employee.id;
        document.getElementById('modalTitle').innerText = 'Process Salary - ' + employee.name;
        document.getElementById('emp_code').innerText = employee.employee_id;
        document.getElementById('emp_designation').innerText = employee.designation;
        document.getElementById('modal_base_salary').value = employee.base_salary;
        document.getElementById('modal_allowances').value = employee.allowances;
        document.getElementById('modal_deductions').value = employee.deductions;
        document.getElementById('modal_incentives').value = employee.pending_incentives || 0;
        var workDays = employee.working_days || 1;
        var attDays = employee.attended_days || 0;
        document.getElementById('modal_advance_deduction').value = employee.pending_advances || 0;
        document.getElementById('modal_working_days').value = workDays;
        document.getElementById('modal_attended_days').value = attDays;
        document.getElementById('modal_working_days_label').innerText = workDays;
        document.getElementById('modal_attended_days_label').innerText = attDays;
        document.getElementById('modal_absent_days_label').innerText = employee.absent_days !== undefined ? employee.absent_days : (workDays - attDays);
        document.getElementById('modal_base_salary').value = employee.base_salary;
        
        calculateNet();
        
        const modal = new bootstrap.Modal(document.getElementById('salaryProcessModal'));
        modal.show();
    }

    function calculateNet() {
        const base = parseFloat(document.getElementById('modal_base_salary').value) || 0;
        const workDays = parseFloat(document.getElementById('modal_working_days').value) || 1;
        const attDays = parseFloat(document.getElementById('modal_attended_days').value) || 0;
        const allowances = parseFloat(document.getElementById('modal_allowances').value) || 0;
        const deductions = parseFloat(document.getElementById('modal_deductions').value) || 0;
        const incentives = parseFloat(document.getElementById('modal_incentives').value) || 0;
        const advance = parseFloat(document.getElementById('modal_advance_deduction').value) || 0;
        
        const perDay = base / workDays;
        const attSalary = Math.round(perDay * attDays);
        const net = attSalary + allowances + incentives - deductions - advance;
        
        document.getElementById('modal_per_day_label').innerText = '₹' + perDay.toLocaleString('en-IN', {minimumFractionDigits: 2});
        document.getElementById('modal_att_salary_label').innerText = '₹' + attSalary.toLocaleString('en-IN', {minimumFractionDigits: 2});
        document.getElementById('modal_allowances_label').innerText = '+ ₹' + allowances.toLocaleString('en-IN', {minimumFractionDigits: 2});
        document.getElementById('modal_incentives_label').innerText = '+ ₹' + incentives.toLocaleString('en-IN', {minimumFractionDigits: 2});
        document.getElementById('modal_deductions_label').innerText = '- ₹' + deductions.toLocaleString('en-IN', {minimumFractionDigits: 2});
        document.getElementById('modal_advance_label').innerText = '- ₹' + advance.toLocaleString('en-IN', {minimumFractionDigits: 2});
        document.getElementById('modal_net_payable').innerText = '₹' + net.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function submitProcessSalary(e) {
        e.preventDefault();
        if (!currentEmployee) return;
        
        const base = parseFloat(document.getElementById('modal_base_salary').value) || 0;
        const allowances = parseFloat(document.getElementById('modal_allowances').value) || 0;
        const deductions = parseFloat(document.getElementById('modal_deductions').value) || 0;
        const incentivesTotal = parseFloat(document.getElementById('modal_incentives').value) || 0;
        const advanceDeduction = parseFloat(document.getElementById('modal_advance_deduction').value) || 0;
        const workingDays = parseInt(document.getElementById('modal_working_days').value) || 0;
        const attendedDays = parseFloat(document.getElementById('modal_attended_days').value) || 0;
        const month = document.getElementById('modal_month').value;
        const year = document.getElementById('modal_year').value;
        
        const submitBtn = e.target.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Processing...';
        
        fetch('{{ route('admin.employee-salary.process-salary', '__ID__') }}'.replace('__ID__', currentEmployee.id), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                month: month,
                year: year,
                base_salary: base,
                allowances: allowances,
                deductions: deductions,
                incentives_total: incentivesTotal,
                advance_deduction: advanceDeduction,
                working_days: workingDays,
                attended_days: attendedDays
            })
        })
        .then(res => res.json())
        .then(data => {
            const modalEl = document.getElementById('salaryProcessModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
            
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.error || 'Failed to process salary.', 'danger');
            }
        })
        .catch(err => {
            showToast('An error occurred. Please try again.', 'danger');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bx bx-check-double me-1"></i> Disburse Salary';
        });
    }
</script>
@endsection
