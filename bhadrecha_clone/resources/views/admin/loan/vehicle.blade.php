@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-car"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Vehicle Loan</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.loan.company-loan.index') }}">Loan</a></li>
                            <li class="breadcrumb-item active">Vehicle Loan</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if(auth()->user()->can('view company loans') || auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.loan.company-loan.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-buildings me-1"></i> Company Loans
                </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Vehicle Loan Overview Card --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-car me-2"></i>Vehicle Loan Management</h5>
            <span class="billing-panel-count">Overview</span>
        </div>
        <div class="card-body py-5 text-center">
            <i class="bx bx-car inv-empty-icon"></i>
            <h5 class="fw-bold text-dark mb-1">Vehicle Loan Module</h5>
            <p class="text-muted small mb-3">Dedicated vehicle financing, EMI schedules, and repayment tracking will appear here.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">
                    <i class="bx bx-home-circle me-1"></i> Back to Dashboard
                </a>
                @if(auth()->user()->can('view company loans') || auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.loan.company-loan.index') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-buildings me-1"></i> View Company Loans
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
