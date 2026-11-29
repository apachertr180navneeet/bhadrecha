@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-data"></i></span>
                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h4 class="fw-bold text-white mb-0 fuel-hero-title">Database Backup</h4>
                        @if($isConnected)
                            <span class="badge bg-label-success">Connected</span>
                        @else
                            <span class="badge bg-label-danger">Disconnected</span>
                        @endif
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Database Backup</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.database-backup.download') }}"
                   id="btnQuickBackup"
                   class="btn btn-erp-orange btn-sm d-inline-flex align-items-center gap-2">
                    <i class="bx bx-download"></i>
                    <span id="quickBackupText">Download SQL Backup</span>
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bx bx-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bx bx-error-circle me-1"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(!$isConnected)
        <div class="alert alert-warning d-flex align-items-center gap-3 mb-3" role="alert">
            <i class="bx bx-alarm-exclamation fs-3"></i>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Database Connection Warning</h6>
                <p class="mb-0 small">
                    Unable to connect to MySQL database <code>{{ $databaseName }}</code> on <code>{{ $dbHost }}:{{ $dbPort }}</code>.
                    @if($connectionError)
                        <br><span class="text-muted">Details: {{ $connectionError }}</span>
                    @endif
                </p>
            </div>
        </div>
    @endif

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Database Status</div>
                    <div class="kpi-value">{{ $isConnected ? 'Online' : 'Offline' }}</div>
                    <div class="kpi-sub">{{ $databaseName }}</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-data"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Tables</div>
                    <div class="kpi-value">{{ count($tables) }}</div>
                    <div class="kpi-sub">Host: {{ $dbHost }}:{{ $dbPort }}</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-table"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Est. Total Rows</div>
                    <div class="kpi-value">{{ number_format($totalRows) }}</div>
                    <div class="kpi-sub">Across all schema tables</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-layer"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Estimated DB Size</div>
                    <div class="kpi-value">{{ $totalSizeMb }} MB</div>
                    <div class="kpi-sub">Data &amp; index length</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-hdd"></i></span>
            </div>
        </div>
    </div>

    {{-- Download Card & Restore Instructions --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-7">
            <div class="card billing-panel-card border-0 h-100">
                <div class="card-body p-3">
                    <div class="billing-panel-box-white h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bx bx-cloud-download text-primary"></i>
                                    <h6 class="mb-0 fw-semibold">Generate &amp; Download SQL Dump</h6>
                                </div>
                                <span class="badge bg-label-primary">Live Dump</span>
                            </div>

                            <p class="text-muted small mb-3">
                                Export the full database structure and records into a single standard <code>.sql</code> file.
                                The export automatically includes:
                            </p>

                            <ul class="list-unstyled small mb-3">
                                <li class="d-flex align-items-center mb-2">
                                    <i class="bx bx-check text-success me-2"></i>
                                    <span><code>DROP TABLE IF EXISTS</code> &amp; full <code>CREATE TABLE</code> schemas</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <i class="bx bx-check text-success me-2"></i>
                                    <span>Batched <code>INSERT</code> statements with sanitized column values</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <i class="bx bx-check text-success me-2"></i>
                                    <span>Disabled foreign key checks during import to prevent constraint failures</span>
                                </li>
                                <li class="d-flex align-items-center mb-0">
                                    <i class="bx bx-check text-success me-2"></i>
                                    <span>Single transactional wrapper (<code>START TRANSACTION / COMMIT</code>)</span>
                                </li>
                            </ul>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-3 pt-2 border-top">
                            <a href="{{ route('admin.database-backup.download') }}"
                               id="btnMainDownload"
                               class="btn btn-erp-orange btn-sm d-inline-flex align-items-center gap-2">
                                <i class="bx bx-download"></i>
                                <span id="mainDownloadText">Download .SQL Backup Now</span>
                            </a>
                            <span class="text-muted small">
                                Format: <code>{{ $databaseName }}_backup_YYYY-MM-DD_HH-mm-ss.sql</code>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card billing-panel-card border-0 h-100">
                <div class="card-body p-3">
                    <div class="billing-panel-box h-100">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bx bx-info-circle text-primary"></i>
                            <h6 class="mb-0 fw-semibold">Restore Instructions</h6>
                        </div>

                        <div class="billing-panel-box-white mb-2">
                            <div class="small fw-semibold text-uppercase text-muted mb-1">Option A: Via phpMyAdmin / GUI</div>
                            <ol class="ps-3 mb-0 small text-muted">
                                <li>Open phpMyAdmin or your MySQL GUI tool.</li>
                                <li>Select database <code>{{ $databaseName }}</code>.</li>
                                <li>Navigate to the <strong>Import</strong> tab.</li>
                                <li>Choose the downloaded <code>.sql</code> file and click <strong>Go</strong>.</li>
                            </ol>
                        </div>

                        <div class="billing-panel-box-white">
                            <div class="small fw-semibold text-uppercase text-muted mb-1">Option B: Via MySQL CLI</div>
                            <pre class="bg-light p-2 rounded small text-dark mb-0"><code>mysql -u {{ $dbUsername }} -p {{ $databaseName }} &lt; backup.sql</code></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stored Project & Server Backups --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-archive text-primary"></i>
                <div>
                    <h6 class="mb-0 fw-semibold">Stored Project &amp; Database Archives</h6>
                    <small class="text-muted">Files present in <code>/backups</code> directory on the server</small>
                </div>
            </div>
            <span class="badge bg-label-primary">{{ count($storedBackups) }} Available</span>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>File Name</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Created Date</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($storedBackups as $backup)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bx {{ $backup['extension'] === 'zip' ? 'bxs-file-archive text-warning' : 'bxs-data text-primary' }} fs-4"></i>
                                    <span class="fw-semibold font-monospace small">{{ $backup['name'] }}</span>
                                </div>
                            </td>
                            <td>
                                @if($backup['extension'] === 'zip')
                                    <span class="badge bg-label-warning text-uppercase">Zip Archive</span>
                                @elseif($backup['extension'] === 'sql')
                                    <span class="badge bg-label-primary text-uppercase">SQL Dump</span>
                                @else
                                    <span class="badge bg-label-secondary text-uppercase">{{ $backup['extension'] }}</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $backup['size'] }} MB</td>
                            <td class="text-muted small">{{ date('M d, Y h:i A', $backup['created_at']) }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.database-backup.download-file', $backup['name']) }}"
                                   class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                                    <i class="bx bx-download"></i>Download
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-folder-open"></i></span>
                                <div class="fw-semibold text-dark">No Stored Archives Found</div>
                                <div class="text-muted small">No archive files found in <code>/backups</code>.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($isConnected && count($tables) > 0)
        {{-- Database Tables Detail --}}
        <div class="card fuel-table-card border-0">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bx bx-list-ul text-primary"></i>
                    <div>
                        <h6 class="mb-0 fw-semibold">Database Tables Detail</h6>
                        <small class="text-muted">Total of {{ count($tables) }} tables in <code>{{ $databaseName }}</code></small>
                    </div>
                </div>
                <div class="col-12 col-sm-5 col-md-3">
                    <input type="text"
                           id="tableFilterInput"
                           class="form-control form-control-sm"
                           placeholder="Filter tables...">
                </div>
            </div>

            <div class="table-responsive erp-matrix-scroll text-nowrap">
                <table class="table table-sm fuel-table mb-0" id="tablesListTable">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Table Name</th>
                            <th>Engine</th>
                            <th>Collation</th>
                            <th class="text-end">Rows</th>
                            <th class="text-end">Size (MB)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tables as $index => $table)
                            <tr>
                                <td class="text-muted small">{{ $index + 1 }}</td>
                                <td>
                                    <code class="text-primary fw-semibold">{{ $table['name'] }}</code>
                                </td>
                                <td><span class="badge bg-label-secondary small">{{ $table['engine'] }}</span></td>
                                <td class="text-muted small">{{ $table['collation'] }}</td>
                                <td class="text-end font-monospace">{{ number_format($table['rows']) }}</td>
                                <td class="text-end font-monospace">{{ $table['size_mb'] }} MB</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function setupDownloadSpinner(btnId, textId, originalText) {
        var btn = document.getElementById(btnId);
        var txt = document.getElementById(textId);
        if (!btn || !txt) return;

        btn.addEventListener('click', function () {
            var icon = btn.querySelector('i');
            if (icon) {
                icon.className = 'bx bx-loader-alt bx-spin';
            }
            txt.textContent = 'Generating & Downloading...';

            setTimeout(function () {
                if (icon) {
                    icon.className = 'bx bx-download';
                }
                txt.textContent = originalText;
            }, 6000);
        });
    }

    setupDownloadSpinner('btnQuickBackup', 'quickBackupText', 'Download SQL Backup');
    setupDownloadSpinner('btnMainDownload', 'mainDownloadText', 'Download .SQL Backup Now');

    var filterInput = document.getElementById('tableFilterInput');
    var tablesTable = document.getElementById('tablesListTable');
    if (filterInput && tablesTable) {
        filterInput.addEventListener('input', function () {
            var val = this.value.trim().toLowerCase();
            var rows = tablesTable.querySelectorAll('tbody tr');
            rows.forEach(function (row) {
                var tableName = row.querySelector('code') ? row.querySelector('code').textContent.toLowerCase() : '';
                row.classList.toggle('d-none', val !== '' && !tableName.includes(val));
            });
        });
    }
});
</script>
@endsection
