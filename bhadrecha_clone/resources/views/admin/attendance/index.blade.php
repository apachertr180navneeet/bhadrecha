@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3 d-flex align-items-center" role="alert">
        <i class="bx bx-check-circle fs-5 me-2"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3 d-flex align-items-center" role="alert">
        <i class="bx bx-x-circle fs-5 me-2"></i>
        <span>{{ session('error') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('info'))
    <div class="alert alert-info alert-dismissible fade show shadow-sm mb-3 d-flex align-items-center" role="alert">
        <i class="bx bx-info-circle fs-5 me-2"></i>
        <span>{{ session('info') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-calendar-check"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Attendance Overview</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Attendance</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-erp-orange btn-sm" onclick="openMarkModal({{ auth()->id() }}, '{{ auth()->user()->full_name }}')">
                    <i class="bx bx-edit me-1"></i> Mark Attendance
                </button>
                <form method="POST" action="{{ route('admin.attendance.check-in') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                    <button type="submit" class="btn btn-erp-glass-back btn-sm"><i class="bx bx-log-in me-1"></i> Check In</button>
                </form>
                <form method="POST" action="{{ route('admin.attendance.check-out') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                    <button type="submit" class="btn btn-erp-glass-back btn-sm"><i class="bx bx-log-out me-1"></i> Check Out</button>
                </form>
            </div>
        </div>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Present Today</div>
                        <div class="kpi-value">{{ $todayStats['present'] ?? 0 }}</div>
                        <div class="kpi-sub">Checked in / marked</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Absent Today</div>
                        <div class="kpi-value">{{ $todayStats['absent'] ?? 0 }}</div>
                        <div class="kpi-sub">Marked absent</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-x-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Half Day / Leave</div>
                        <div class="kpi-value">{{ ($todayStats['half-day'] ?? 0) + ($todayStats['leave'] ?? 0) }}</div>
                        <div class="kpi-sub">Today's partial / leave</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-time"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Selected Period</div>
                        <div class="kpi-value">{{ Carbon\Carbon::create()->month($month)->format('M') }} {{ $year }}</div>
                        <div class="kpi-sub">{{ $daysInMonth }} calendar days</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-calendar"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Month</label>
                <select name="month" class="form-select form-select-sm">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ Carbon\Carbon::create()->month($m)->format('F') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Year</label>
                <select name="year" class="form-select form-select-sm">
                    @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            @if(auth()->user()->isSuperAdmin())
            <div class="col-md-4">
                <label class="form-label">Employee</label>
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">All Employees</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ $employeeId == $u->id ? 'selected' : '' }}>{{ $u->full_name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Apply</button>
                <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm flex-fill">Reset</a>
            </div>
        </form>
    </div>

    {{-- Legend --}}
    <div class="d-flex gap-3 mb-3 flex-wrap align-items-center px-1">
        <span class="legend-item d-flex align-items-center small fw-semibold text-dark"><span class="legend-dot att-present"></span> Present</span>
        <span class="legend-item d-flex align-items-center small fw-semibold text-dark"><span class="legend-dot att-absent"></span> Absent</span>
        <span class="legend-item d-flex align-items-center small fw-semibold text-dark"><span class="legend-dot att-half-day"></span> Half Day</span>
        <span class="legend-item d-flex align-items-center small fw-semibold text-dark"><span class="legend-dot att-leave"></span> Leave</span>
        <span class="legend-item d-flex align-items-center small fw-semibold text-dark"><span class="legend-dot att-sunday"></span> Sunday</span>
    </div>

    {{-- Attendance Matrix Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-grid-alt me-1 text-primary"></i>Monthly Attendance Sheet — {{ Carbon\Carbon::create()->month($month)->format('F') }} {{ $year }}</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $users->count() }} Employee{{ $users->count() === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered attendance-grid mb-0">
                <thead>
                    <tr>
                        <th class="emp-head att-col-emp">Employee</th>
                        <th class="att-col-co">Company</th>
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $dateObj = Carbon\Carbon::create(intval($year), intval($month), $d);
                                $isSunday = $dateObj->isSunday();
                            @endphp
                            <th class="att-col-day {{ $isSunday ? 'att-sun-head' : '' }}">
                                <div class="att-day-num">{{ $d }}</div>
                                <div class="day-header {{ $isSunday ? 'sun' : '' }}">{{ $dateObj->format('D') }}</div>
                            </th>
                        @endfor
                        <th class="status-column att-col-stat" title="Present"><i class="bx bx-check text-success fs-5"></i></th>
                        <th class="status-column att-col-stat" title="Absent"><i class="bx bx-x text-danger fs-5"></i></th>
                        <th class="status-column att-col-stat" title="Leave"><i class="bx bx-bookmark text-info fs-5"></i></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        @php
                            $userAtt = $attendances->get($user->id, collect())->keyBy(function($a) { return (int) substr($a->date, 8, 2); });
                            $presentCount = 0;
                            $absentCount = 0;
                            $leaveCount = 0;
                        @endphp
                        <tr>
                            <td class="emp-cell">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <span class="fw-bold d-block text-dark">{{ $user->full_name }}</span>
                                        <small class="text-muted att-role-sub">{{ $user->roles->first()?->name ?? 'N/A' }}</small>
                                    </div>
                                    <button type="button" class="btn btn-tbl-action btn-tbl-edit" title="Mark Attendance"
                                        onclick="openMarkModal({{ $user->id }}, '{{ $user->full_name }}')">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                </div>
                            </td>
                            <td><span class="att-co-text">{{ $user->company?->name ?? '-' }}</span></td>
                            @for($d = 1; $d <= $daysInMonth; $d++)
                                @php
                                    $dateObj = Carbon\Carbon::create(intval($year), intval($month), $d);
                                    $isSunday = $dateObj->isSunday();
                                    $att = $userAtt->get($d);
                                    $status = $att?->status ?? ($isSunday ? 'sunday' : 'unmarked');
                                    $cssClass = match($status) {
                                        'present' => 'att-present',
                                        'absent' => 'att-absent',
                                        'half-day' => 'att-half-day',
                                        'leave' => 'att-leave',
                                        'unmarked' => '',
                                        default => 'att-sunday',
                                    };
                                    $label = match($status) {
                                        'present' => 'P',
                                        'absent' => 'A',
                                        'half-day' => 'HD',
                                        'leave' => 'L',
                                        'unmarked' => '',
                                        default => '-',
                                    };

                                    if ($att && $att->status === 'present') {
                                        $presentCount++;
                                    } elseif ($att && $att->status === 'half-day') {
                                        $presentCount += 0.5;
                                        $absentCount += 0.5;
                                    } elseif (!$isSunday && (!$att || $att->status === 'absent')) {
                                        $absentCount++;
                                    } elseif ($att && $att->status === 'leave') {
                                        $leaveCount++;
                                    }
                                @endphp
                                <td>
                                    <span class="att-badge {{ $cssClass }}" title="{{ $dateObj->format('d M Y') }}">{{ $label }}</span>
                                </td>
                            @endfor
                            <td class="status-column"><span class="summary-num text-success">{{ $presentCount }}</span></td>
                            <td class="status-column"><span class="summary-num text-danger">{{ $absentCount }}</span></td>
                            <td class="status-column"><span class="summary-num text-primary">{{ $leaveCount }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $daysInMonth + 5 }}" class="text-center py-5 text-muted">No employees found for the selected period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Mark Attendance Modal --}}
<div class="modal fade" id="markAttendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content shadow-lg border-0 erp-modal-content">
            <div class="modal-header erp-modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-white erp-modal-title mb-0">Mark Attendance</h5>
                    <p class="text-white-50 small mb-0" id="markModalEmployee">-</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body erp-modal-body p-3">
                <form method="POST" action="{{ route('admin.attendance.mark') }}">
                    @csrf
                    <input type="hidden" name="user_id" id="mark_user_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small mb-1">Date</label>
                        <input type="date" max="9999-12-31" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small mb-1">Status</label>
                        <div class="row g-2" id="statusOptions">
                            <div class="col-6">
                                <label class="btn btn-outline-success btn-sm w-100 rounded-3 py-2" data-value="present">
                                    <input type="radio" name="status" value="present" class="d-none">
                                    <i class="bx bx-check-circle me-1"></i> Present
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="btn btn-outline-danger btn-sm w-100 rounded-3 py-2" data-value="absent">
                                    <input type="radio" name="status" value="absent" class="d-none">
                                    <i class="bx bx-x-circle me-1"></i> Absent
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="btn btn-outline-warning btn-sm w-100 rounded-3 py-2" data-value="half-day">
                                    <input type="radio" name="status" value="half-day" class="d-none">
                                    <i class="bx bx-time me-1"></i> Half Day
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="btn btn-outline-primary btn-sm w-100 rounded-3 py-2" data-value="leave">
                                    <input type="radio" name="status" value="leave" class="d-none">
                                    <i class="bx bx-calendar-minus me-1"></i> Leave
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small mb-1">Remarks</label>
                        <input type="text" name="remarks" class="form-control form-control-sm" placeholder="Optional">
                    </div>
                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-save me-1"></i> Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
function openMarkModal(userId, userName) {
    document.getElementById('mark_user_id').value = userId;
    document.getElementById('markModalEmployee').innerText = userName;
    new bootstrap.Modal(document.getElementById('markAttendanceModal')).show();
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('#statusOptions .btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('#statusOptions .btn').forEach(function(b) {
                b.classList.remove('active');
            });
            this.classList.add('active');
            var radio = this.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });
});
</script>
@endsection