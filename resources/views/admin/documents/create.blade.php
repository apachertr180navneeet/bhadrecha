@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-cloud-upload"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Upload Document</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.documents.index') }}">Documents</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Upload Document</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.documents.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back to Documents
                </a>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if(!auth()->user()->isSuperAdmin())
            <input type="hidden" name="company_id" id="company_id" value="{{ auth()->user()->company_id }}">
        @endif

        <div class="row g-3">

            {{-- Left Column: Document Metadata --}}
            <div class="col-12 col-xl-8">
                <div class="card billing-panel-card border-0 mb-3">
                    <div class="card-body p-3 p-md-4">

                        {{-- Organization & Classification --}}
                        <div class="billing-panel-box-white mb-3">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bx bx-folder text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Organization &amp; Classification</h6>
                            </div>
                            <div class="row g-3">
                                @if(auth()->user()->isSuperAdmin())
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1" for="company_id">
                                            Company <span class="text-danger">*</span>
                                        </label>
                                        <select name="company_id" id="company_id" class="form-select form-select-sm" required>
                                            <option value="">Select Company</option>
                                            @foreach($companies as $comp)
                                                <option value="{{ $comp->id }}" {{ old('company_id', $companyId) == $comp->id ? 'selected' : '' }}>
                                                    {{ $comp->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <div class="{{ auth()->user()->isSuperAdmin() ? 'col-md-6' : 'col-md-12' }}">
                                    <label class="form-label small fw-semibold mb-1" for="branch_id">Branch</label>
                                    <select name="branch_id" id="branch_id" class="form-select form-select-sm">
                                        <option value="">All Branches / Main Office</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1" for="docNameInput">
                                        Document Title / Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"
                                           name="name"
                                           id="docNameInput"
                                           class="form-control form-control-sm"
                                           value="{{ old('name') }}"
                                           placeholder="e.g. Vehicle Insurance Policy 2026-2027"
                                           required>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1" for="category_id">
                                        Category <span class="text-danger">*</span>
                                    </label>
                                    <select name="category_id" id="category_id" class="form-select form-select-sm" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1" for="folder_id">Folder</label>
                                    <select name="folder_id" id="folder_id" class="form-select form-select-sm">
                                        <option value="">Root Directory</option>
                                        @foreach($folders as $f)
                                            <option value="{{ $f->id }}" {{ old('folder_id') == $f->id ? 'selected' : '' }}>
                                                {{ $f->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Validity & Dates --}}
                        <div class="billing-panel-box mb-3">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bx bx-calendar text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Validity &amp; Expiry Schedule</h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1" for="issue_date">Issue Date</label>
                                    <input type="date"
                                           id="issue_date"
                                           name="issue_date"
                                           class="form-control form-control-sm"
                                           value="{{ old('issue_date') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold mb-1" for="effective_date">Effective Date</label>
                                    <input type="date"
                                           id="effective_date"
                                           name="effective_date"
                                           class="form-control form-control-sm"
                                           value="{{ old('effective_date') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold text-danger mb-1" for="expiry_date">
                                        Expiry Date (Reminders)
                                    </label>
                                    <input type="date"
                                           id="expiry_date"
                                           name="expiry_date"
                                           class="form-control form-control-sm border-danger"
                                           value="{{ old('expiry_date') }}">
                                </div>
                            </div>
                        </div>

                        {{-- Tagging, Status & Notes --}}
                        <div class="billing-panel-box-white">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bx bx-detail text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Tagging &amp; Additional Notes</h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1" for="tags">Tags (Comma Separated)</label>
                                    <input type="text"
                                           id="tags"
                                           name="tags"
                                           class="form-control form-control-sm"
                                           value="{{ old('tags') }}"
                                           placeholder="e.g. RC, Insurance, Truck, Permit, 2026">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1" for="department">Department</label>
                                    <input type="text"
                                           id="department"
                                           name="department"
                                           class="form-control form-control-sm"
                                           value="{{ old('department') }}"
                                           placeholder="e.g. Transport, HR">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold mb-1" for="status">
                                        Initial Status <span class="text-danger">*</span>
                                    </label>
                                    <select name="status" id="status" class="form-select form-select-sm" required>
                                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1" for="description">Description</label>
                                    <textarea id="description"
                                              name="description"
                                              class="form-control form-control-sm"
                                              rows="3"
                                              placeholder="Provide additional details or context about this document...">{{ old('description') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1" for="remarks">Internal Remarks</label>
                                    <textarea id="remarks"
                                              name="remarks"
                                              class="form-control form-control-sm"
                                              rows="3"
                                              placeholder="Private internal notes...">{{ old('remarks') }}</textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Right Sticky Column: File Upload & Submit --}}
            <div class="col-12 col-xl-4">
                <div class="billing-panel-sticky">
                    <div class="card billing-panel-card border-0 mb-3">
                        <div class="card-body p-3">

                            <div class="billing-panel-box text-center mb-3">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-cloud-upload"></i></span>
                                <h6 class="fw-bold text-dark mb-1">
                                    Document File <span class="text-danger">*</span>
                                </h6>
                                <p class="text-muted small mb-3">
                                    PDF, DOC, DOCX, XLS, XLSX, CSV, ZIP, RAR, JPG, PNG, WEBP, MP4, CAD (Max 50MB)
                                </p>
                                <input type="file"
                                       name="document_file"
                                       id="documentFileInput"
                                       class="form-control form-control-sm"
                                       required
                                       onchange="detectFileName(this)">
                                <div id="selected_file_badge" class="mt-2 d-none">
                                    <span class="badge bg-label-primary text-wrap" id="selected_file_label"></span>
                                </div>
                            </div>

                            <div class="billing-panel-box-white">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bx bx-info-circle text-primary"></i>
                                    <h6 class="mb-0 fw-semibold">Upload Tips</h6>
                                </div>
                                <ul class="list-unstyled small text-muted mb-0">
                                    <li class="mb-1">
                                        <i class="bx bx-check text-success me-1"></i>
                                        Document title auto-fills from the selected filename if left blank.
                                    </li>
                                    <li class="mb-0">
                                        <i class="bx bx-check text-success me-1"></i>
                                        Setting an <strong>Expiry Date</strong> enables automatic renewal alerts on the dashboard.
                                    </li>
                                </ul>
                            </div>

                        </div>

                        <div class="card-footer d-flex justify-content-end gap-2 bg-transparent border-top px-3 py-3">
                            <a href="{{ route('admin.documents.index') }}" class="btn erp-btn-cancel btn-sm">
                                <i class="bx bx-x me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-erp-orange btn-sm">
                                <i class="bx bx-upload me-1"></i>Save &amp; Upload
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>

@push('scripts')
<script>
function detectFileName(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        var nameInput = document.getElementById('docNameInput');
        if (nameInput && !nameInput.value) {
            var rawName = file.name.substring(0, file.name.lastIndexOf('.')) || file.name;
            nameInput.value = rawName.replace(/[-_]/g, ' ');
        }
        var badgeWrap = document.getElementById('selected_file_badge');
        var badgeLabel = document.getElementById('selected_file_label');
        if (badgeWrap && badgeLabel) {
            var sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            badgeLabel.textContent = file.name + ' (' + sizeMb + ' MB)';
            badgeWrap.classList.remove('d-none');
        }
    }
}

$(document).ready(function() {
    function loadBranches(companyId, selectedBranchId) {
        var $branchSelect = $('#branch_id');
        if (!$branchSelect.length) return;

        if (!companyId) {
            $branchSelect.html('<option value="">All Branches / Main Office</option>').trigger('change');
            return;
        }

        $.ajax({
            url: '{{ url("admin/users/get-branches") }}/' + companyId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                var options = '<option value="">All Branches / Main Office</option>';
                if (data && data.length > 0) {
                    $.each(data, function(index, branch) {
                        var selected = (selectedBranchId && selectedBranchId == branch.id) ? 'selected' : '';
                        options += '<option value="' + branch.id + '" ' + selected + '>' + branch.name + '</option>';
                    });
                }
                $branchSelect.html(options).trigger('change');
            },
            error: function() {
                $branchSelect.html('<option value="">All Branches / Main Office</option>').trigger('change');
            }
        });
    }

    var initialCompanyId = $('#company_id').val();
    var initialBranchId = "{{ old('branch_id') }}";
    if (initialCompanyId) {
        loadBranches(initialCompanyId, initialBranchId);
    }

    $(document).on('change', '#company_id', function() {
        var companyId = $(this).val();
        loadBranches(companyId, null);
    });
});
</script>
@endpush
@endsection
