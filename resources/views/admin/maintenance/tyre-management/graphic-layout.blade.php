@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-grid-alt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Graphical Tyre Layout</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Maintenance</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.maintenance.tyre-management.index') }}">Tyre Management</a></li>
                            <li class="breadcrumb-item active">Graphic Layout</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.maintenance.tyre-management.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-list-ul me-1"></i> List View
                </a>
                <a href="{{ route('admin.maintenance.tyre-management.create', ['vehicle_id' => $selectedVehicleId, 'return_to' => 'layout']) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> New Tyre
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
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Toast Notification Container -->
    <div id="toast-container" class="position-fixed top-0 end-0 p-3 tyre-toast-container"></div>

    {{-- Vehicle Selector & 3-Card KPI Strip --}}
    <div class="row g-3 mb-3 align-items-stretch">
        <div class="col-lg-5">
            <div class="fuel-filter-card p-3 h-100 d-flex flex-column justify-content-center">
                <form method="GET" action="{{ route('admin.maintenance.tyre-management.layout') }}" id="vehicle-select-form">
                    <label class="form-label fw-semibold"><i class="bx bx-truck me-1"></i> Select Vehicle (Truck)</label>
                    <select name="vehicle_id" id="vehicle_id" class="form-select form-select-sm fw-bold">
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}" {{ $selectedVehicleId == $v->id ? 'selected' : '' }}>
                                {{ $v->vehicle_number }} {{ $v->vehicle_name ? '('.$v->vehicle_name.')' : '' }} {{ $v->brand ? '['.$v->brand.']' : '' }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="row g-3 h-100">
                <div class="col-sm-4">
                    <div class="erp-kpi-card kpi-emerald h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="kpi-label">Mounted Tyres</div>
                                <div class="kpi-value" id="mounted-count">{{ $vehicleTyres->count() }} / 20</div>
                                <div class="kpi-sub">Active slots</div>
                            </div>
                            <div class="kpi-icon"><i class="bx bx-disc"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="erp-kpi-card kpi-featured h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="kpi-label">Avg Tread Depth</div>
                                <div class="kpi-value" id="avg-tread">{{ $vehicleTyres->avg('tread_depth_current') ? number_format($vehicleTyres->avg('tread_depth_current'), 1).' mm' : 'N/A' }}</div>
                                <div class="kpi-sub">Mounted average</div>
                            </div>
                            <div class="kpi-icon"><i class="bx bx-ruler"></i></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="erp-kpi-card kpi-amber h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="kpi-label">Unassigned Pool</div>
                                <div class="kpi-value" id="unassigned-count">{{ $unassignedTyres->count() }}</div>
                                <div class="kpi-sub">Available in rack</div>
                            </div>
                            <div class="kpi-icon"><i class="bx bx-archive"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!$selectedVehicle)
        <div class="alert alert-info">Please select a vehicle to view its graphical tyre layout.</div>
    @else
        @php
            $findTyre = function($codes) use ($vehicleTyres) {
                $codes = (array)$codes;
                return $vehicleTyres->first(function($t) use ($codes) {
                    $pos = strtoupper(trim($t->tyre_position));
                    foreach ($codes as $c) {
                        if ($pos === strtoupper(trim($c))) return true;
                    }
                    return false;
                });
            };
        @endphp

        <div class="row g-3">
            <!-- Left Side: Interactive Graphic Chassis Diagram (9 Left + 9 Right + 2 Spares = 20 Total) -->
            <div class="col-lg-8">
                <div class="billing-panel-card">
                    <div class="billing-panel-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="d-flex gap-2 me-1" id="layout-view-mode">
                                <button type="button" class="btn btn-sm btn-erp-orange active rounded-pill px-3" onclick="setLayoutView('top-down')" id="btn-view-top-down">
                                    <i class="bx bx-layer me-1"></i> Top-Down Axle View
                                </button>
                                <button type="button" class="btn btn-sm btn-erp-glass-back rounded-pill px-3" onclick="setLayoutView('side-view')" id="btn-view-side">
                                    <i class="bx bx-truck me-1"></i> Side Elevation View
                                </button>
                            </div>
                            <span class="tyre-header-vehicle-pill d-none d-md-inline-flex">{{ $selectedVehicle->vehicle_number }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="btn-group btn-group-sm" role="group" id="chassis-theme-selector">
                                <button type="button" class="btn tyre-theme-btn active" onclick="setChassisTheme('theme-dark-grid')" data-theme="theme-dark-grid" title="Dark Technical Grid"><i class="bx bx-grid-alt me-1"></i> Dark</button>
                                <button type="button" class="btn tyre-theme-btn" onclick="setChassisTheme('theme-blueprint-blue')" data-theme="theme-blueprint-blue" title="Technical Blueprint Blue"><i class="bx bx-layer me-1"></i> Blueprint</button>
                                <button type="button" class="btn tyre-theme-btn" onclick="setChassisTheme('theme-light-studio')" data-theme="theme-light-studio" title="Light Workshop Grid"><i class="bx bx-sun me-1"></i> Light</button>
                            </div>
                        </div>
                    </div>
                    <div id="chassis-canvas-body" class="card-body p-4 overflow-auto position-relative theme-dark-grid tyre-canvas-body">

                        <!-- VIEW 1: Side Elevation Container Truck Graphic View -->
                        <div id="side-elevation-view-container" class="w-100 py-3 d-none">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <span class="badge bg-primary text-uppercase px-3 py-2 shadow-sm"><i class="bx bx-truck me-1"></i> Side Elevation View</span>

                                <div class="d-flex gap-2" id="side-sub-tabs">
                                    <button type="button" class="btn btn-sm btn-outline-info active rounded-pill px-3" onclick="setSideProfile('left')" id="btn-side-left">
                                        <i class="bx bx-left-arrow-alt me-1"></i> Left Side (L1 - L9)
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-3" onclick="setSideProfile('right')" id="btn-side-right">
                                        <i class="bx bx-right-arrow-alt me-1"></i> Right Side (R1 - R9)
                                    </button>
                                </div>
                            </div>

                            <!-- Vector Graphic Side Profile Trailer & Cab Banner -->
                            <div class="position-relative mx-auto my-4 p-3 rounded border border-secondary shadow-lg text-center tyre-side-banner">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 900 240" class="w-100 h-auto tyre-side-svg" id="side-truck-svg">
                                    <defs>
                                        <linearGradient id="cabGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="#f8fafc"/>
                                            <stop offset="100%" stop-color="#cbd5e1"/>
                                        </linearGradient>
                                        <linearGradient id="containerGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%" stop-color="#ffffff"/>
                                            <stop offset="100%" stop-color="#e2e8f0"/>
                                        </linearGradient>
                                    </defs>
                                    <g id="svg-cab-group">
                                        <path d="M 20,180 L 20,80 Q 20,40 50,30 L 130,30 L 160,80 L 175,80 L 175,180 Z" fill="url(#cabGrad)" stroke="#475569" stroke-width="3"/>
                                        <path d="M 45,42 L 120,42 L 145,80 L 45,80 Z" fill="#1e293b" stroke="#38bdf8" stroke-width="2"/>
                                        <rect x="15" y="150" width="160" height="25" fill="#334155" rx="3"/>
                                    </g>
                                    <rect x="195" y="40" width="330" height="120" fill="url(#containerGrad)" stroke="#94a3b8" stroke-width="3" rx="2"/>
                                    <g stroke="#cbd5e1" stroke-width="2">
                                        <line x1="220" y1="40" x2="220" y2="160"/><line x1="250" y1="40" x2="250" y2="160"/>
                                        <line x1="280" y1="40" x2="280" y2="160"/><line x1="310" y1="40" x2="310" y2="160"/>
                                        <line x1="340" y1="40" x2="340" y2="160"/><line x1="370" y1="40" x2="370" y2="160"/>
                                        <line x1="400" y1="40" x2="400" y2="160"/><line x1="430" y1="40" x2="430" y2="160"/>
                                        <line x1="460" y1="40" x2="460" y2="160"/><line x1="490" y1="40" x2="490" y2="160"/>
                                    </g>
                                    <rect x="535" y="40" width="345" height="120" fill="url(#containerGrad)" stroke="#94a3b8" stroke-width="3" rx="2"/>
                                    <g stroke="#cbd5e1" stroke-width="2">
                                        <line x1="560" y1="40" x2="560" y2="160"/><line x1="590" y1="40" x2="590" y2="160"/>
                                        <line x1="620" y1="40" x2="620" y2="160"/><line x1="650" y1="40" x2="650" y2="160"/>
                                        <line x1="680" y1="40" x2="680" y2="160"/><line x1="710" y1="40" x2="710" y2="160"/>
                                        <line x1="740" y1="40" x2="740" y2="160"/><line x1="770" y1="40" x2="770" y2="160"/>
                                        <line x1="800" y1="40" x2="800" y2="160"/><line x1="830" y1="40" x2="830" y2="160"/>
                                    </g>
                                    <rect x="170" y="160" width="710" height="20" fill="#334155"/>
                                    <path d="M 370,180 L 375,210 L 385,210 L 390,180 Z" fill="#64748b"/>
                                    <rect x="865" y="170" width="15" height="35" fill="#dc2626"/>
                                </svg>
                            </div>

                            <!-- LEFT SIDE PROFILE SLOTS (L1 TO L9 + SP1) -->
                            <div id="side-left-slots" class="row g-3 justify-content-center">
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-primary">Axle 1: Front Steer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'L1', 'slotName' => 'Front Left (L1)', 'tyre' => $findTyre(['L1'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-dark border border-secondary">Axle 2: Left Outer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'L2', 'slotName' => 'Left Outer 1 (L2)', 'tyre' => $findTyre(['L2'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-dark border border-secondary">Axle 2: Left Inner</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'L3', 'slotName' => 'Left Inner 1 (L3)', 'tyre' => $findTyre(['L3'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-dark border border-secondary">Axle 3: Left Outer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'L4', 'slotName' => 'Left Outer 2 (L4)', 'tyre' => $findTyre(['L4'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-dark border border-secondary">Axle 3: Left Inner</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'L5', 'slotName' => 'Left Inner 2 (L5)', 'tyre' => $findTyre(['L5'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-secondary">Axle 4: Left Outer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'L6', 'slotName' => 'Left Outer 3 (L6)', 'tyre' => $findTyre(['L6'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-secondary">Axle 4: Left Inner</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'L7', 'slotName' => 'Left Inner 3 (L7)', 'tyre' => $findTyre(['L7'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-secondary">Axle 5: Left Outer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'L8', 'slotName' => 'Left Outer 4 (L8)', 'tyre' => $findTyre(['L8'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-secondary">Axle 5: Left Inner</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'L9', 'slotName' => 'Left Inner 4 (L9)', 'tyre' => $findTyre(['L9'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-warning text-dark">Spare Stepney</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'SP1', 'slotName' => 'Spare 1 (SP1)', 'tyre' => $findTyre(['SP1'])])
                                </div>
                            </div>

                            <!-- RIGHT SIDE PROFILE SLOTS (R1 TO R9 + SP2) -->
                            <div id="side-right-slots" class="row g-3 justify-content-center d-none">
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-primary">Axle 1: Front Steer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'R1', 'slotName' => 'Front Right (R1)', 'tyre' => $findTyre(['R1'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-dark border border-secondary">Axle 2: Right Inner</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'R3', 'slotName' => 'Right Inner 1 (R3)', 'tyre' => $findTyre(['R3'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-dark border border-secondary">Axle 2: Right Outer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'R2', 'slotName' => 'Right Outer 1 (R2)', 'tyre' => $findTyre(['R2'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-dark border border-secondary">Axle 3: Right Inner</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'R5', 'slotName' => 'Right Inner 2 (R5)', 'tyre' => $findTyre(['R5'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-dark border border-secondary">Axle 3: Right Outer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'R4', 'slotName' => 'Right Outer 2 (R4)', 'tyre' => $findTyre(['R4'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-secondary">Axle 4: Right Inner</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'R7', 'slotName' => 'Right Inner 3 (R7)', 'tyre' => $findTyre(['R7'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-secondary">Axle 4: Right Outer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'R6', 'slotName' => 'Right Outer 3 (R6)', 'tyre' => $findTyre(['R6'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-secondary">Axle 5: Right Inner</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'R9', 'slotName' => 'Right Inner 4 (R9)', 'tyre' => $findTyre(['R9'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-secondary">Axle 5: Right Outer</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'R8', 'slotName' => 'Right Outer 4 (R8)', 'tyre' => $findTyre(['R8'])])
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="text-center mb-1"><span class="badge bg-warning text-dark">Spare Stepney</span></div>
                                    @include('admin.maintenance.tyre-management.partials.slot', ['slotCode' => 'SP2', 'slotName' => 'Spare 2 (SP2)', 'tyre' => $findTyre(['SP2'])])
                                </div>
                            </div>
                        </div>

                        <!-- VIEW 2: Top-Down Chassis Detailed View -->
                        <div id="top-down-view-container" class="truck-chassis-container mx-auto position-relative py-3 tyre-topdown-container">

                            <!-- Front Cabin Graphic -->
                            <div class="truck-cab text-center mb-4 p-3 rounded-top position-relative shadow-lg tyre-cab-banner">
                                <div class="position-relative mx-auto tyre-cab-svg-wrap">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 120" class="w-100 h-auto">
                                        <defs>
                                            <linearGradient id="topCabHood" x1="0%" y1="0%" x2="0%" y2="100%">
                                                <stop offset="0%" stop-color="#3b82f6"/>
                                                <stop offset="100%" stop-color="#1d4ed8"/>
                                            </linearGradient>
                                            <linearGradient id="topGlass" x1="0%" y1="0%" x2="0%" y2="100%">
                                                <stop offset="0%" stop-color="#38bdf8"/>
                                                <stop offset="100%" stop-color="#0284c7"/>
                                            </linearGradient>
                                        </defs>
                                        <rect x="50" y="5" width="220" height="14" rx="4" fill="#64748b" stroke="#cbd5e1" stroke-width="2"/>
                                        <path d="M 60,19 L 260,19 L 250,60 L 70,60 Z" fill="url(#topCabHood)" stroke="#60a5fa" stroke-width="2"/>
                                        <path d="M 80,63 L 240,63 L 230,85 L 90,85 Z" fill="url(#topGlass)" opacity="0.9"/>
                                        <rect x="70" y="88" width="180" height="28" rx="6" fill="#1e3a8a" stroke="#3b82f6" stroke-width="2"/>
                                        <rect x="25" y="45" width="22" height="10" rx="2" fill="#475569" stroke="#94a3b8"/>
                                        <line x1="47" y1="50" x2="65" y2="50" stroke="#cbd5e1" stroke-width="3"/>
                                        <rect x="273" y="45" width="22" height="10" rx="2" fill="#475569" stroke="#94a3b8"/>
                                        <line x1="273" y1="50" x2="255" y2="50" stroke="#cbd5e1" stroke-width="3"/>
                                    </svg>
                                </div>
                                <div class="fs-6 fw-bold text-uppercase tracking-wider text-white mt-1"><i class="bx bx-navigation me-1"></i> HEAVY TRUCK FRONT CABIN</div>
                                <div class="small text-light opacity-75">Driver Cockpit &amp; Engine Compartment</div>
                            </div>

                            <!-- Chassis Frame Centerline Rails -->
                            <div class="chassis-frame position-absolute start-50 translate-middle-x opacity-40 d-flex justify-content-between tyre-chassis-rails">
                                <div class="chassis-frame-rail"></div>
                                <div class="chassis-frame-rail"></div>
                            </div>

                            <!-- AXLE 1: FRONT STEERING AXLE (L1 / R1) -->
                            <div class="axle-section mb-4 position-relative tyre-axle-section">
                                <div class="text-center mb-2">
                                    <span class="badge bg-primary text-uppercase px-3 py-1 shadow-sm">Axle 1: Front Steering (L1 / R1)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center position-relative px-2">
                                    <div class="position-absolute start-0 end-0 bg-secondary opacity-75 tyre-axle-beam"></div>

                                    @include('admin.maintenance.tyre-management.partials.slot', [
                                        'slotCode' => 'L1',
                                        'slotName' => 'Front Left (L1)',
                                        'tyre' => $findTyre(['L1', 'FL', 'Front Left'])
                                    ])

                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow tyre-axle-hub">
                                        A1
                                    </div>

                                    @include('admin.maintenance.tyre-management.partials.slot', [
                                        'slotCode' => 'R1',
                                        'slotName' => 'Front Right (R1)',
                                        'tyre' => $findTyre(['R1', 'FR', 'Front Right'])
                                    ])
                                </div>
                            </div>

                            <!-- AXLE 2: DRIVE AXLE 1 DUAL TYRES (L2, L3 / R3, R2) -->
                            <div class="axle-section mb-4 position-relative tyre-axle-section">
                                <div class="text-center mb-2">
                                    <span class="badge bg-dark border border-secondary text-uppercase px-3 py-1 shadow-sm">Axle 2: Drive Axle 1 (L2, L3 / R3, R2)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center position-relative px-2">
                                    <div class="position-absolute start-0 end-0 bg-dark tyre-axle-beam-heavy"></div>

                                    <div class="d-flex gap-2 z-1">
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'L2',
                                            'slotName' => 'Left Outer 1 (L2)',
                                            'tyre' => $findTyre(['L2', 'ROL1', 'Rear Left Outer'])
                                        ])
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'L3',
                                            'slotName' => 'Left Inner 1 (L3)',
                                            'tyre' => $findTyre(['L3', 'RIL1', 'Rear Left Inner'])
                                        ])
                                    </div>

                                    <div class="bg-dark border border-2 border-warning text-warning rounded-circle d-flex align-items-center justify-content-center fw-bold shadow tyre-diff-hub">
                                        DIFF1
                                    </div>

                                    <div class="d-flex gap-2 z-1">
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'R3',
                                            'slotName' => 'Right Inner 1 (R3)',
                                            'tyre' => $findTyre(['R3', 'RIR1', 'Rear Right Inner'])
                                        ])
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'R2',
                                            'slotName' => 'Right Outer 1 (R2)',
                                            'tyre' => $findTyre(['R2', 'ROR1', 'Rear Right Outer'])
                                        ])
                                    </div>
                                </div>
                            </div>

                            <!-- DISTANCE GAP AFTER AXLE 2 -->
                            <div class="wheelbase-gap my-5 position-relative d-flex justify-content-center align-items-center tyre-axle-section">
                                <div class="px-3 py-2 rounded-pill bg-dark text-warning border border-warning shadow-sm small fw-semibold text-uppercase opacity-90">
                                    <i class="bx bx-ruler me-1"></i> Chassis Wheelbase Gap (After Axle 2)
                                </div>
                            </div>

                            <!-- AXLE 3: DRIVE AXLE 2 DUAL TYRES (L4, L5 / R5, R4) -->
                            <div class="axle-section mb-4 position-relative tyre-axle-section">
                                <div class="text-center mb-2">
                                    <span class="badge bg-dark border border-secondary text-uppercase px-3 py-1 shadow-sm">Axle 3: Drive Axle 2 (L4, L5 / R5, R4)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center position-relative px-2">
                                    <div class="position-absolute start-0 end-0 bg-dark tyre-axle-beam-heavy"></div>

                                    <div class="d-flex gap-2 z-1">
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'L4',
                                            'slotName' => 'Left Outer 2 (L4)',
                                            'tyre' => $findTyre(['L4', 'ROL2'])
                                        ])
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'L5',
                                            'slotName' => 'Left Inner 2 (L5)',
                                            'tyre' => $findTyre(['L5', 'RIL2'])
                                        ])
                                    </div>

                                    <div class="bg-dark border border-2 border-warning text-warning rounded-circle d-flex align-items-center justify-content-center fw-bold shadow tyre-diff-hub">
                                        DIFF2
                                    </div>

                                    <div class="d-flex gap-2 z-1">
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'R5',
                                            'slotName' => 'Right Inner 2 (R5)',
                                            'tyre' => $findTyre(['R5', 'RIR2'])
                                        ])
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'R4',
                                            'slotName' => 'Right Outer 2 (R4)',
                                            'tyre' => $findTyre(['R4', 'ROR2'])
                                        ])
                                    </div>
                                </div>
                            </div>

                            <!-- AXLE 4: TRAILER AXLE 1 DUAL TYRES (L6, L7 / R7, R6) -->
                            <div class="axle-section mb-4 position-relative tyre-axle-section">
                                <div class="text-center mb-2">
                                    <span class="badge bg-secondary text-uppercase px-3 py-1 shadow-sm">Axle 4: Rear / Trailer Axle (L6, L7 / R7, R6)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center position-relative px-2">
                                    <div class="position-absolute start-0 end-0 bg-dark tyre-axle-beam"></div>

                                    <div class="d-flex gap-2 z-1">
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'L6',
                                            'slotName' => 'Left Outer 3 (L6)',
                                            'tyre' => $findTyre(['L6', 'TLO1', 'ROL3'])
                                        ])
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'L7',
                                            'slotName' => 'Left Inner 3 (L7)',
                                            'tyre' => $findTyre(['L7', 'TLI1', 'RIL3'])
                                        ])
                                    </div>

                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm tyre-axle-hub">
                                        A4
                                    </div>

                                    <div class="d-flex gap-2 z-1">
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'R7',
                                            'slotName' => 'Right Inner 3 (R7)',
                                            'tyre' => $findTyre(['R7', 'TRI1', 'RIR3'])
                                        ])
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'R6',
                                            'slotName' => 'Right Outer 3 (R6)',
                                            'tyre' => $findTyre(['R6', 'TRO1', 'ROR3'])
                                        ])
                                    </div>
                                </div>
                            </div>

                            <!-- AXLE 5: AUXILIARY REAR AXLE 1 DUAL TYRES (L8, L9 / R9, R8) -->
                            <div class="axle-section mb-4 position-relative tyre-axle-section">
                                <div class="text-center mb-2">
                                    <span class="badge bg-secondary text-uppercase px-3 py-1 shadow-sm">Axle 5: Auxiliary Rear Axle 1 (L8, L9 / R9, R8)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center position-relative px-2">
                                    <div class="position-absolute start-0 end-0 bg-dark tyre-axle-beam"></div>

                                    <div class="d-flex gap-2 z-1">
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'L8',
                                            'slotName' => 'Left Outer 4 (L8)',
                                            'tyre' => $findTyre(['L8', 'RL8'])
                                        ])
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'L9',
                                            'slotName' => 'Left Inner 4 (L9)',
                                            'tyre' => $findTyre(['L9', 'RL9'])
                                        ])
                                    </div>

                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm tyre-axle-hub">
                                        A5
                                    </div>

                                    <div class="d-flex gap-2 z-1">
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'R9',
                                            'slotName' => 'Right Inner 4 (R9)',
                                            'tyre' => $findTyre(['R9', 'RR9'])
                                        ])
                                        @include('admin.maintenance.tyre-management.partials.slot', [
                                            'slotCode' => 'R8',
                                            'slotName' => 'Right Outer 4 (R8)',
                                            'tyre' => $findTyre(['R8', 'RR8'])
                                        ])
                                    </div>
                                </div>
                            </div>

                            <!-- SPARE STEPNEY CARRIER (2 SPARES: SP1, SP2) -->
                            <div class="axle-section mb-4 position-relative tyre-axle-section">
                                <div class="text-center mb-2">
                                    <span class="badge bg-warning text-dark text-uppercase px-3 py-1 shadow-sm"><i class="bx bx-shield me-1"></i> Spare Wheel Carrier (2 Spares)</span>
                                </div>
                                <div class="d-flex justify-content-center gap-4 align-items-center position-relative px-2">
                                    @include('admin.maintenance.tyre-management.partials.slot', [
                                        'slotCode' => 'SP1',
                                        'slotName' => 'Spare 1 (Stepney)',
                                        'tyre' => $findTyre(['SP1', 'Spare 1', 'Spare'])
                                    ])
                                    @include('admin.maintenance.tyre-management.partials.slot', [
                                        'slotCode' => 'SP2',
                                        'slotName' => 'Spare 2 (Stepney)',
                                        'tyre' => $findTyre(['SP2', 'Spare 2'])
                                    ])
                                </div>
                            </div>

                            <!-- Rear Bumper Graphic -->
                            <div class="truck-bumper text-center p-3 rounded-bottom bg-dark text-white fw-bold shadow-lg position-relative tyre-rear-bumper">
                                <div class="d-flex justify-content-between align-items-center px-3">
                                    <span class="badge bg-danger rounded-circle p-2"></span>
                                    <small class="text-uppercase tracking-wider text-warning"><i class="bx bx-pause me-1"></i> TRUCK REAR BUMPER / REFLECTOR STRIP</small>
                                    <span class="badge bg-danger rounded-circle p-2"></span>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            <!-- Right Side: Unassigned Tyre Inventory & Pool Rack -->
            <div class="col-lg-4">
                <div class="billing-panel-card h-100">
                    <div class="billing-panel-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><i class="bx bx-archive me-2"></i>Tyre Pool &amp; Inventory Rack</h5>
                        <span class="billing-panel-count" id="unassigned-badge-count">{{ $unassignedTyres->count() }}</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="erp-ledger-note mb-3">
                            <i class="bx bx-info-circle me-1"></i> Drag tyres from this rack into wheel slots on the truck layout to fit them, or drag mounted tyres back here to unmount.
                        </div>

                        <!-- Drop zone for unassigning tyres -->
                        <div class="unassigned-drop-zone p-3 rounded border border-2 border-dashed border-primary bg-white text-center mb-3 shadow-xs"
                             data-slot-code="Unassigned"
                             ondragover="handleDragOver(event)"
                             ondragleave="handleDragLeave(event)"
                             ondrop="handleDrop(event, 'Unassigned')">
                            <i class="bx bx-cloud-upload fs-3 text-primary d-block mb-1"></i>
                            <span class="fw-bold text-primary">Unmount Tyre Zone</span>
                            <small class="d-block text-muted">Drop any mounted tyre here to unmount from vehicle</small>
                        </div>

                        <!-- Unassigned Tyre Pool Container -->
                        <div id="unassigned-tyres-list" class="d-flex flex-column gap-2 overflow-auto tyre-pool-scroll">
                            @forelse($unassignedTyres as $unTyre)
                                @include('admin.maintenance.tyre-management.partials.tyre-card', ['tyre' => $unTyre])
                            @empty
                                <div class="text-center text-muted py-4 id-no-unassigned">
                                    <i class="bx bx-check-circle fs-2 text-success d-block mb-1"></i>
                                    No unassigned tyres in inventory pool
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
<script>
let currentVehicleId = {{ $selectedVehicleId ?? 'null' }};
let draggedTyreId = null;
let draggedFromSlot = null;

function handleEmptySlotClick(slotCode) {
    if (!currentVehicleId) {
        showToast('warning', 'Please select a vehicle first.');
        return;
    }
    const createUrl = "{{ route('admin.maintenance.tyre-management.create') }}?vehicle_id=" + currentVehicleId + "&tyre_position=" + encodeURIComponent(slotCode) + "&return_to=layout";
    window.location.href = createUrl;
}
window.handleEmptySlotClick = handleEmptySlotClick;

function setLayoutView(mode) {
    const topDownContainer = document.getElementById('top-down-view-container');
    const sideViewContainer = document.getElementById('side-elevation-view-container');
    const btnTopDown = document.getElementById('btn-view-top-down');
    const btnSide = document.getElementById('btn-view-side');

    if (mode === 'side-view') {
        topDownContainer.classList.add('d-none');
        sideViewContainer.classList.remove('d-none');
        btnTopDown.classList.remove('btn-erp-orange', 'active');
        btnTopDown.classList.add('btn-erp-glass-back');
        btnSide.classList.remove('btn-erp-glass-back');
        btnSide.classList.add('btn-erp-orange', 'active');
    } else {
        sideViewContainer.classList.add('d-none');
        topDownContainer.classList.remove('d-none');
        btnSide.classList.remove('btn-erp-orange', 'active');
        btnSide.classList.add('btn-erp-glass-back');
        btnTopDown.classList.remove('btn-erp-glass-back');
        btnTopDown.classList.add('btn-erp-orange', 'active');
    }
}

function setSideProfile(side) {
    const leftSlots = document.getElementById('side-left-slots');
    const rightSlots = document.getElementById('side-right-slots');
    const btnLeft = document.getElementById('btn-side-left');
    const btnRight = document.getElementById('btn-side-right');
    const truckSvg = document.getElementById('side-truck-svg');

    if (side === 'right') {
        leftSlots.classList.add('d-none');
        rightSlots.classList.remove('d-none');
        btnLeft.classList.remove('active');
        btnRight.classList.add('active');
        if (truckSvg) truckSvg.classList.add('mirrored');
    } else {
        rightSlots.classList.add('d-none');
        leftSlots.classList.remove('d-none');
        btnRight.classList.remove('active');
        btnLeft.classList.add('active');
        if (truckSvg) truckSvg.classList.remove('mirrored');
    }
}

function handleDragStart(event, tyreId, slotCode) {
    draggedTyreId = tyreId;
    draggedFromSlot = slotCode;
    event.dataTransfer.setData('text/plain', tyreId);
    event.dataTransfer.effectAllowed = 'move';
    event.target.classList.add('dragging');
}

function handleDragEnd(event) {
    event.target.classList.remove('dragging');
}

function handleDragOver(event) {
    event.preventDefault();
    event.dataTransfer.dropEffect = 'move';
    event.currentTarget.classList.add('drag-over');
}

function handleDragLeave(event) {
    event.currentTarget.classList.remove('drag-over');
}

function handleDrop(event, targetSlotCode) {
    event.preventDefault();
    const targetElement = event.currentTarget;
    targetElement.classList.remove('drag-over');

    if (!draggedTyreId || !currentVehicleId) return;

    let targetTyreId = null;
    const existingTyreCard = targetElement.querySelector('.tyre-card');
    if (existingTyreCard && targetSlotCode !== 'Unassigned') {
        targetTyreId = existingTyreCard.getAttribute('data-tyre-id');
    }

    updateTyrePosition(draggedTyreId, targetSlotCode, targetTyreId);
}

function updateTyrePosition(tyreId, newPosition, targetTyreId = null) {
    showToast('info', 'Updating tyre position...');

    fetch('{{ route("admin.maintenance.tyre-management.update-position") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            tyre_id: tyreId,
            vehicle_id: currentVehicleId,
            new_position: newPosition,
            target_tyre_id: targetTyreId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message);

            if (data.slots_html) {
                Object.keys(data.slots_html).forEach(slotCode => {
                    const slotEl = document.querySelector(`.tyre-slot[data-slot-code="${slotCode}"]`);
                    if (slotEl) {
                        slotEl.outerHTML = data.slots_html[slotCode];
                    }
                });
            }

            if (data.unassigned_html !== undefined) {
                const unassignedList = document.getElementById('unassigned-tyres-list');
                if (unassignedList) {
                    unassignedList.innerHTML = data.unassigned_html;
                }
            }

            if (data.stats) {
                const mountedEl = document.getElementById('mounted-count');
                const avgTreadEl = document.getElementById('avg-tread');
                const unassignedCountEl = document.getElementById('unassigned-count');
                const unassignedBadgeEl = document.getElementById('unassigned-badge-count');

                if (mountedEl) mountedEl.textContent = data.stats.mounted_count;
                if (avgTreadEl) avgTreadEl.textContent = data.stats.avg_tread;
                if (unassignedCountEl) unassignedCountEl.textContent = data.stats.unassigned_count;
                if (unassignedBadgeEl) unassignedBadgeEl.textContent = data.stats.unassigned_count;
            }
        } else {
            showToast('danger', data.message || 'Failed to update tyre position');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('danger', 'Error updating tyre position');
    });
}

function showToast(type, message) {
    const toastContainer = document.getElementById('toast-container');
    const toastId = 'toast-' + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type} border-0 show shadow" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-bold">
                    <i class="bx bx-info-circle me-2"></i>${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    setTimeout(() => {
        const el = document.getElementById(toastId);
        if (el) el.remove();
    }, 4000);
}
function setChassisTheme(themeName) {
    const canvas = document.getElementById('chassis-canvas-body');
    if (canvas) {
        canvas.classList.remove('theme-dark-grid', 'theme-blueprint-blue', 'theme-light-studio');
        canvas.classList.add(themeName);
    }
    const buttons = document.querySelectorAll('#chassis-theme-selector .btn');
    buttons.forEach(btn => {
        if (btn.getAttribute('data-theme') === themeName) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });
    try {
        localStorage.setItem('chassis_layout_theme', themeName);
    } catch(e) {
        console.error('LocalStorage error:', e);
    }
}
window.setChassisTheme = setChassisTheme;

document.addEventListener('DOMContentLoaded', function() {
    const vehicleSelect = document.getElementById('vehicle_id');
    if (vehicleSelect) {
        vehicleSelect.addEventListener('change', function() {
            document.getElementById('vehicle-select-form')?.submit();
        });
    }

    if (typeof jQuery !== 'undefined') {
        jQuery('#vehicle_id').on('change', function() {
            document.getElementById('vehicle-select-form')?.submit();
        });
    }

    const savedTheme = localStorage.getItem('chassis_layout_theme') || 'theme-dark-grid';
    setChassisTheme(savedTheme);
});
</script>
@endsection
