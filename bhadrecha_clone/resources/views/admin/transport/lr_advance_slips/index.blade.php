@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">

    {{-- Header --}}
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #0f2942 0%, #1d4e78 100%);">
        <div class="card-body py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-white bg-opacity-10 p-2 text-white">
                    <i class="bx bx-spreadsheet fs-3"></i>
                </div>
                <div>
                    <h4 class="fw-bold text-white mb-0">LR Advance Detail Slip</h4>
                    <small class="text-white-50">Trip &amp; LR-wise Advance, Border, Unloading &amp; Expense Slip Management</small>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.transport.lr-advance-slips.create') }}" class="btn btn-warning fw-semibold shadow-sm">
                    <i class="bx bx-plus-circle me-1"></i> New Advance Slip
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-semibold">Total Slips</small>
                    <h4 class="fw-bold mb-0 mt-1 text-primary">{{ number_format($summary->total_slips ?? 0) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-semibold">Gross Advance (कुल एडवांस)</small>
                    <h4 class="fw-bold mb-0 mt-1 text-dark">₹ {{ number_format((float) ($summary->total_gross ?? 0), 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-semibold">HP Pump + 3 Balti</small>
                    <h4 class="fw-bold mb-0 mt-1 text-danger">₹ {{ number_format((float) (($summary->total_hp_pump ?? 0) + ($summary->total_three_bulty ?? 0)), 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted text-uppercase fw-semibold">Net Advance</small>
                    <h4 class="fw-bold mb-0 mt-1 text-success">₹ {{ number_format((float) ($summary->total_net ?? 0), 2) }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.transport.lr-advance-slips.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Search</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Slip No, Vehicle, Driver, LR No, Staff..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Branch</label>
                    <select name="branch_id" class="form-select form-select-sm">
                        <option value="">All Branches</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}" {{ request('branch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bx bx-search me-1"></i> Filter</button>
                    <a href="{{ route('admin.transport.lr-advance-slips.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Slip No / Date</th>
                        <th>Vehicle &amp; Driver</th>
                        <th>Route</th>
                        <th>Primary LR &amp; Row LRs</th>
                        <th class="text-end">Gross</th>
                        <th class="text-end">HP Pump</th>
                        <th class="text-end">Net Advance</th>
                        <th>Staff</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($slips as $slip)
                        @php
                            $rowLrs = $slip->items->pluck('lr_no')->filter()->unique()->values();
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('admin.transport.lr-advance-slips.show', $slip) }}" class="fw-bold text-primary text-decoration-none">
                                    {{ $slip->slip_no }}
                                </a>
                                <div class="small text-muted">{{ $slip->date?->format('d-m-Y') }}</div>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark fw-bold">{{ $slip->vehicle_number ?: 'N/A' }}</span>
                                <div class="small text-muted mt-1">{{ $slip->driver_name ?: '-' }}</div>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $slip->origin ?: '-' }} <i class="bx bx-right-arrow-alt text-muted"></i> {{ $slip->destination ?: '-' }}</div>
                                @if($slip->diesel_liter && strtoupper($slip->diesel_liter) !== 'NO')
                                    <small class="text-muted">Diesel: {{ $slip->diesel_liter }} ({{ $slip->pump_location }})</small>
                                @endif
                            </td>
                            <td>
                                @if($slip->primary_lr_no)
                                    <span class="badge bg-label-primary">{{ $slip->primary_lr_no }}</span>
                                @endif
                                @if($rowLrs->count() > 0)
                                    <div class="small text-muted mt-1">{{ $rowLrs->implode(', ') }}</div>
                                @endif
                            </td>
                            <td class="text-end fw-semibold">₹ {{ number_format((float) $slip->gross_advance, 2) }}</td>
                            <td class="text-end text-danger">₹ {{ number_format((float) $slip->hp_pump_advance, 2) }}</td>
                            <td class="text-end fw-bold text-success">₹ {{ number_format((float) $slip->net_advance, 2) }}</td>
                            <td><span class="small">{{ $slip->staff_name ?: '-' }}</span></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.transport.lr-advance-slips.show', $slip) }}" class="btn btn-outline-info" title="View / Print Slip">
                                        <i class="bx bx-printer"></i>
                                    </a>
                                    <a href="{{ route('admin.transport.lr-advance-slips.edit', $slip) }}" class="btn btn-outline-primary" title="Edit">
                                        <i class="bx bx-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.transport.lr-advance-slips.destroy', $slip) }}" class="d-inline" onsubmit="return confirm('Delete slip {{ $slip->slip_no }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bx bx-spreadsheet fs-1 d-block mb-2 opacity-50"></i>
                                No LR Advance Detail Slips found. Click <strong>New Advance Slip</strong> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($slips->hasPages())
            <div class="card-footer bg-white">
                {{ $slips->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
