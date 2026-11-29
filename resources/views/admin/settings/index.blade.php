@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-cog"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">System Settings</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Settings</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Dashboard
                </a>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">

            {{-- Left Column: General & Contact Settings --}}
            <div class="col-12 col-xl-8">
                <div class="card billing-panel-card border-0 mb-3">
                    <div class="card-body p-3 p-md-4">

                        {{-- Application Identity --}}
                        <div class="billing-panel-box-white mb-3">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bx bx-desktop text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Application Identity</h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1" for="app_name">
                                        Application Name
                                    </label>
                                    <input type="text"
                                           id="app_name"
                                           name="app_name"
                                           class="form-control form-control-sm @error('app_name') is-invalid @enderror"
                                           value="{{ old('app_name', $settings['app_name'] ?? '') }}"
                                           placeholder="e.g. Bhadrecha ERP">
                                    @error('app_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1" for="app_timezone">
                                        Timezone
                                    </label>
                                    <select id="app_timezone"
                                            name="app_timezone"
                                            class="form-select form-select-sm select2 @error('app_timezone') is-invalid @enderror">
                                        <option value="">Select Timezone</option>
                                        @foreach(timezone_identifiers_list() as $timezone)
                                            <option value="{{ $timezone }}" {{ (old('app_timezone', $settings['app_timezone'] ?? '') == $timezone) ? 'selected' : '' }}>
                                                {{ $timezone }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('app_timezone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Contact & Office Address --}}
                        <div class="billing-panel-box">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bx bx-map-pin text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Contact &amp; Office Address</h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1" for="app_email">Email</label>
                                    <input type="email"
                                           id="app_email"
                                           name="app_email"
                                           class="form-control form-control-sm @error('app_email') is-invalid @enderror"
                                           value="{{ old('app_email', $settings['app_email'] ?? '') }}"
                                           placeholder="admin@company.com">
                                    @error('app_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold mb-1" for="app_phone">Phone</label>
                                    <input type="text"
                                           id="app_phone"
                                           name="app_phone"
                                           class="form-control form-control-sm @error('app_phone') is-invalid @enderror"
                                           value="{{ old('app_phone', $settings['app_phone'] ?? '') }}"
                                           placeholder="Enter contact number">
                                    @error('app_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold mb-1" for="app_address">Address</label>
                                    <textarea id="app_address"
                                              name="app_address"
                                              class="form-control form-control-sm @error('app_address') is-invalid @enderror"
                                              rows="3"
                                              placeholder="Enter registered office address">{{ old('app_address', $settings['app_address'] ?? '') }}</textarea>
                                    @error('app_address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Right Sticky Column: Branding & Save --}}
            <div class="col-12 col-xl-4">
                <div class="billing-panel-sticky">
                    <div class="card billing-panel-card border-0 mb-3">
                        <div class="card-body p-3">
                            <div class="billing-panel-box text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                                    <i class="bx bx-image text-primary"></i>
                                    <h6 class="mb-0 fw-semibold">Application Logo</h6>
                                </div>

                                @if(isset($settings['app_logo']) && $settings['app_logo'])
                                    <div class="col-6 mx-auto mb-3">
                                        <img src="{{ asset('uploads/' . $settings['app_logo']) }}"
                                             alt="Logo"
                                             class="img-fluid rounded border p-2 bg-white">
                                    </div>
                                @else
                                    <span class="inv-empty-icon mb-2"><i class="bx bx-image-add"></i></span>
                                    <div class="small text-muted mb-3">No logo uploaded yet</div>
                                @endif

                                <input type="file"
                                       name="app_logo"
                                       class="form-control form-control-sm @error('app_logo') is-invalid @enderror">
                                @error('app_logo')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text small mt-2">Recommended: PNG or SVG with transparent background.</div>
                            </div>
                        </div>

                        <div class="card-footer d-flex justify-content-end gap-2 bg-transparent border-top px-3 py-3">
                            <button type="submit" class="btn btn-erp-orange btn-sm w-100">
                                <i class="bx bx-save me-1"></i>Update Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

    @if(auth()->check() && auth()->user()->isTrueSuperAdmin())
    @php
        $devtoolsEnabled = ($settings['devtools_restriction_enabled'] ?? '0') === '1';
    @endphp
    <div class="card billing-panel-card border-0 mt-3">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bx bx-shield-quarter text-primary fs-5"></i>
                        <h6 class="mb-0 fw-bold text-dark">Developer Tools Access Control</h6>
                        <span class="badge bg-label-{{ $devtoolsEnabled ? 'success' : 'secondary' }}">
                            {{ $devtoolsEnabled ? 'ON (Restricted)' : 'OFF (Allowed)' }}
                        </span>
                    </div>
                    <p class="text-muted small mb-0">
                        When <strong>ON</strong>, right-click context menu and Developer Tools shortcuts
                        (<code>F12</code>, <code>Ctrl+Shift+I/J/C/K</code>, <code>Ctrl+U</code>) are disabled across the project.
                        Only Super Admin can change this setting.
                    </p>
                </div>
                <form action="{{ route('admin.settings.devtools') }}" method="POST" class="d-flex align-items-center gap-3 flex-shrink-0">
                    @csrf
                    <div class="form-check form-switch mb-0">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            id="devtools_restriction_enabled"
                            name="devtools_restriction_enabled"
                            value="1"
                            {{ $devtoolsEnabled ? 'checked' : '' }}
                        >
                        <label class="form-check-label fw-semibold small" for="devtools_restriction_enabled">
                            Enable Restriction
                        </label>
                    </div>
                    <button type="submit" class="btn btn-erp-orange btn-sm">
                        <i class="bx bx-save me-1"></i> Save Control
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection
