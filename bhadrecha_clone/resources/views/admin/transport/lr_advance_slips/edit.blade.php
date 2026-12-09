@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">Edit LR Advance Detail Slip ({{ $slip->slip_no }})</h4>
            <small class="text-muted">BHADRECHA LOGISTICS SELPER — Update Trip &amp; LR Expense Entry</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.transport.lr-advance-slips.show', $slip) }}" class="btn btn-outline-info btn-sm">
                <i class="bx bx-printer me-1"></i> Print Slip
            </a>
            <a href="{{ route('admin.transport.lr-advance-slips.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-arrow-back me-1"></i> Back to List
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.transport.lr-advance-slips.update', $slip) }}">
        @csrf
        @method('PUT')
        @include('admin.transport.lr_advance_slips._form')
    </form>
</div>
@endsection
