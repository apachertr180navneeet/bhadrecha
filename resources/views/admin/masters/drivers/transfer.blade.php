@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-transfer-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Transfer Driver</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.masters.drivers.index') }}">Drivers</a></li>
                            <li class="breadcrumb-item active">Transfer</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.drivers.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    {{-- Transfer Panel --}}
    <div class="billing-panel-card">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-buildings me-2"></i>Transfer Driver Ownership</h5>
            <span class="billing-panel-count">{{ $driver->name }}</span>
        </div>
        <div class="card-body p-3">
            <div class="erp-ledger-note mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <span class="small text-muted fw-semibold d-block">Transferring Driver</span>
                        <strong class="text-dark">{{ $driver->name }}</strong>
                        @if($driver->phone)
                            <span class="small text-muted">({{ $driver->phone }})</span>
                        @endif
                    </div>
                    <div class="col-md-3">
                        <span class="small text-muted fw-semibold d-block">Driver ID</span>
                        <strong class="text-dark">{{ $driver->driver_id ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <span class="small text-muted fw-semibold d-block">Current Company</span>
                        <strong class="text-dark">{{ $driver->company->name ?? 'N/A' }}</strong>
                    </div>
                    <div class="col-md-3">
                        <span class="small text-muted fw-semibold d-block">Current Branch</span>
                        <strong class="text-dark">{{ $driver->branch->name ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.masters.drivers.transfer.update', $driver->id) }}">
                @csrf
                @method('PUT')

                <div class="billing-panel-box-white mb-3">
                    <div class="billing-sec-title">
                        <i class="bx bx-right-arrow-circle"></i> Destination Assignment
                    </div>
                    @if(auth()->user()->isSuperAdmin())
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Transfer to Company <span class="text-danger">*</span></label>
                            <select name="company_id" id="company_id" class="form-select form-select-sm" required>
                                <option value="">Select Company</option>
                                @foreach($companies as $c)
                                <option value="{{ $c->id }}" {{ $driver->company_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Transfer to Branch</label>
                            <select name="branch_id" id="branch_id" class="form-select form-select-sm">
                                <option value="">Select Branch</option>
                            </select>
                        </div>
                    </div>
                    @else
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">Transfer to Branch</label>
                            <select name="branch_id" id="branch_id" class="form-select form-select-sm">
                                <option value="">Select Branch</option>
                                @foreach($branches as $b)
                                <option value="{{ $b->id }}" {{ $driver->branch_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 pt-2 border-top">
                    <a href="{{ route('admin.masters.drivers.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Cancel</a>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-transfer-alt me-1"></i> Transfer Driver</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
@if(auth()->user()->isSuperAdmin())
<script>
    $(document).ready(function() {
        function loadBranches(companyId, selectedBranchId) {
            if (companyId) {
                $.ajax({
                    url: '{{ url("admin/users/get-branches") }}/' + companyId,
                    type: 'GET',
                    success: function(data) {
                        $('#branch_id').empty();
                        $('#branch_id').append('<option value="">Select Branch</option>');
                        $.each(data, function(key, branch) {
                            var selected = branch.id == selectedBranchId ? 'selected' : '';
                            $('#branch_id').append('<option value="' + branch.id + '" ' + selected + '>' + branch.name + '</option>');
                        });
                        $('#branch_id').trigger('change');
                    }
                });
            } else {
                $('#branch_id').empty();
                $('#branch_id').append('<option value="">Select Branch</option>').trigger('change');
            }
        }

        var initialCompanyId = $('#company_id').val();
        var initialBranchId = "{{ $driver->branch_id }}";
        if (initialCompanyId) {
            loadBranches(initialCompanyId, initialBranchId);
        }

        $('#company_id').change(function() {
            loadBranches($(this).val(), null);
        });
    });
</script>
@endif
@endsection
