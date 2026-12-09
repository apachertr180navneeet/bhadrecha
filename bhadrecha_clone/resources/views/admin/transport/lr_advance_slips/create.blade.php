@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">Create LR Advance Detail Slip</h4>
            <small class="text-muted">BHADRECHA LOGISTICS SELPER — Trip &amp; LR Expense Entry</small>
        </div>
        <a href="{{ route('admin.transport.lr-advance-slips.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i> Back to List
        </a>
    </div>

    <form method="POST" action="{{ route('admin.transport.lr-advance-slips.store') }}">
        @csrf
        @include('admin.transport.lr_advance_slips._form')
    </form>
</div>
@endsection
