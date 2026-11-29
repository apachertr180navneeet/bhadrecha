<nav class="layout-navbar container-fluid navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme admin-header"
	id="layout-navbar">
	<style>
		.admin-header {
			min-height: 58px !important;
			height: 58px !important;
			padding: 0 1rem !important;
			background:
				radial-gradient(circle at 92% 20%, rgba(253, 85, 35, 0.18) 0%, transparent 32%),
				linear-gradient(90deg, #041E25 0%, #062E39 52%, #0A4150 100%) !important;
			border: 1px solid rgba(255, 255, 255, 0.09) !important;
			border-radius: 11px !important;
			box-shadow: 0 4px 18px rgba(4, 30, 37, 0.18) !important;
			position: relative;
			overflow: visible;
		}
		.admin-header::before {
			content: "";
			position: absolute;
			bottom: 0;
			left: 16px;
			right: 16px;
			height: 2px;
			border-radius: 2px;
			background: linear-gradient(90deg, transparent 0%, rgba(253, 85, 35, 0.7) 50%, transparent 100%);
			pointer-events: none;
		}
		.erp-hdr-toggle {
			width: 36px;
			height: 36px;
			border-radius: 9px;
			background: rgba(255, 255, 255, 0.1);
			border: 1px solid rgba(255, 255, 255, 0.16);
			color: #ffffff !important;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			transition: all 0.16s ease;
			padding: 0 !important;
		}
		.erp-hdr-toggle .bx-menu {
			color: #ffffff !important;
			font-size: 1.25rem !important;
		}
		.erp-hdr-toggle:hover {
			background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
			border-color: #FD5523;
			box-shadow: 0 4px 12px rgba(253, 85, 35, 0.35);
			transform: translateY(-1px);
		}
		.erp-hdr-toggle:hover .bx-menu {
			color: #ffffff !important;
		}
		.erp-hdr-date {
			display: inline-flex;
			align-items: center;
			gap: 0.45rem;
			height: 35px;
			padding: 0 0.8rem;
			background: rgba(255, 255, 255, 0.08);
			border: 1px solid rgba(255, 255, 255, 0.14);
			border-radius: 8px;
			font-size: 0.8rem;
			font-weight: 600;
			color: #F1F5F9;
		}
		.erp-hdr-date i {
			color: #FF784E;
			font-size: 1rem;
		}
		.erp-branch-btn {
			display: inline-flex;
			align-items: center;
			height: 35px;
			background: rgba(255, 255, 255, 0.09);
			border: 1px solid rgba(255, 255, 255, 0.16);
			border-radius: 8px;
			padding: 0 0.7rem;
			gap: 0.45rem;
			color: #FFFFFF !important;
			font-size: 0.8rem;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.erp-branch-btn:hover,
		.erp-branch-btn[aria-expanded="true"] {
			background: rgba(255, 255, 255, 0.15);
			border-color: #FD5523;
			color: #FFFFFF !important;
		}
		.erp-branch-btn i.bx-git-branch {
			color: #FF784E;
			font-size: 1rem;
		}
		.erp-branch-btn span.erp-branch-label {
			max-width: 170px;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
		.erp-branch-menu {
			min-width: 260px !important;
			max-width: 340px !important;
			max-height: 290px;
			overflow-y: auto;
			padding: 0.4rem !important;
			border: 1px solid #E2E8F0 !important;
			border-radius: 11px !important;
			box-shadow: 0 14px 34px rgba(6, 46, 57, 0.18) !important;
			margin-top: 8px !important;
			background: #FFFFFF !important;
		}
		.erp-branch-menu-title {
			font-size: 0.68rem;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.07em;
			color: #64748B;
			padding: 0.35rem 0.6rem 0.25rem;
		}
		.erp-branch-option {
			display: flex !important;
			align-items: center;
			justify-content: space-between;
			gap: 0.5rem;
			padding: 0.48rem 0.65rem !important;
			border-radius: 7px !important;
			font-size: 0.8rem !important;
			font-weight: 500 !important;
			color: #334155 !important;
			cursor: pointer;
			white-space: normal !important;
			line-height: 1.3;
			transition: all 0.14s ease !important;
		}
		a.erp-branch-option,
		a.erp-branch-option span {
			color: #334155 !important;
		}
		a.erp-branch-option:hover,
		a.erp-branch-option:hover span {
			background: rgba(6, 46, 57, 0.06) !important;
			color: #062E39 !important;
		}
		a.erp-branch-option.active {
			background: linear-gradient(135deg, #062E39 0%, #0A4150 100%) !important;
			color: #FFFFFF !important;
			font-weight: 600 !important;
		}
		a.erp-branch-option.active span {
			color: #FFFFFF !important;
		}
		a.erp-branch-option.active i {
			color: #FD5523 !important;
		}
		.erp-quick-btn {
			height: 34px;
			padding: 0 0.85rem;
			border-radius: 8px;
			font-size: 0.78rem;
			font-weight: 600;
			display: inline-flex;
			align-items: center;
			gap: 0.35rem;
			text-decoration: none !important;
			transition: all 0.16s ease;
			white-space: nowrap;
		}
		.erp-quick-btn-orange {
			background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
			color: #ffffff !important;
			box-shadow: 0 3px 10px rgba(253, 85, 35, 0.35);
		}
		.erp-quick-btn-orange:hover {
			box-shadow: 0 5px 14px rgba(253, 85, 35, 0.45);
			transform: translateY(-1px);
			color: #ffffff !important;
		}
		.erp-quick-btn-teal {
			background: rgba(255, 255, 255, 0.1);
			border: 1px solid rgba(255, 255, 255, 0.18);
			color: #FFFFFF !important;
		}
		.erp-quick-btn-teal:hover {
			background: rgba(255, 255, 255, 0.18);
			color: #FFFFFF !important;
			border-color: rgba(255, 255, 255, 0.3);
		}
		.erp-hdr-icon-btn {
			width: 36px;
			height: 36px;
			border-radius: 9px;
			background: rgba(255, 255, 255, 0.09);
			border: 1px solid rgba(255, 255, 255, 0.16);
			color: #FFFFFF !important;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			transition: all 0.15s ease;
			padding: 0 !important;
		}
		.erp-hdr-icon-btn i,
		.erp-hdr-icon-btn .bx-bell {
			color: #FFFFFF !important;
		}
		.erp-hdr-icon-btn:hover {
			background: rgba(253, 85, 35, 0.22);
			border-color: rgba(253, 85, 35, 0.5);
			color: #FFFFFF !important;
		}
		.erp-user-pill {
			display: inline-flex;
			align-items: center;
			gap: 0.55rem;
			height: 38px;
			padding: 3px 12px 3px 4px !important;
			background: rgba(255, 255, 255, 0.11);
			border: 1px solid rgba(255, 255, 255, 0.18);
			border-radius: 999px;
			transition: all 0.16s ease;
		}
		.erp-user-pill:hover {
			background: rgba(255, 255, 255, 0.18);
			border-color: rgba(255, 255, 255, 0.28);
		}
		.erp-user-pill .avatar {
			width: 30px;
			height: 30px;
		}
		.erp-user-pill .avatar img {
			width: 30px !important;
			height: 30px !important;
			object-fit: cover;
			border: 1.5px solid #FD5523;
		}
		.erp-user-meta {
			display: flex;
			flex-direction: column;
			line-height: 1.15;
			text-align: left;
		}
		.erp-user-name {
			font-size: 0.78rem;
			font-weight: 700;
			color: #FFFFFF;
			max-width: 120px;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
		.erp-user-role {
			font-size: 0.66rem;
			font-weight: 600;
			color: #FF8A65;
			text-transform: capitalize;
		}
		.erp-user-pill .bx-chevron-down {
			color: #CBD5E1 !important;
		}
		/* User Dropdown Menu */
		.erp-user-dropdown {
			min-width: 248px !important;
			padding: 0 !important;
			border: 1px solid #E2E8F0 !important;
			border-radius: 12px !important;
			overflow: hidden !important;
			box-shadow: 0 14px 36px rgba(6, 46, 57, 0.18) !important;
			margin-top: 8px !important;
		}
		.erp-dd-header {
			background:
				radial-gradient(circle at 90% 15%, rgba(253, 85, 35, 0.24) 0%, transparent 45%),
				linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
			padding: 0.9rem 1rem;
			display: flex;
			align-items: center;
			gap: 0.75rem;
			border-bottom: 1px solid rgba(255, 255, 255, 0.08);
		}
		.erp-dd-header img {
			width: 40px !important;
			height: 40px !important;
			border-radius: 50%;
			object-fit: cover;
			border: 2px solid #FD5523;
			flex-shrink: 0;
		}
		.erp-dd-name {
			font-size: 0.86rem;
			font-weight: 700;
			color: #FFFFFF;
			line-height: 1.2;
		}
		.erp-dd-email {
			font-size: 0.72rem;
			color: #94A3B8;
			max-width: 155px;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
		.erp-dd-role {
			display: inline-block;
			margin-top: 3px;
			padding: 1px 7px;
			border-radius: 999px;
			background: rgba(253, 85, 35, 0.22);
			color: #FF8A65;
			font-size: 0.65rem;
			font-weight: 700;
			letter-spacing: 0.03em;
		}
		.erp-dd-body {
			padding: 0.45rem;
			background: #FFFFFF;
		}
		.erp-dd-item {
			display: flex !important;
			align-items: center;
			gap: 0.65rem;
			padding: 0.5rem 0.65rem !important;
			border-radius: 8px !important;
			font-size: 0.82rem !important;
			font-weight: 600 !important;
			color: #334155 !important;
			transition: all 0.15s ease !important;
		}
		.erp-dd-item:hover {
			background: rgba(6, 46, 57, 0.06) !important;
			color: #062E39 !important;
		}
		.erp-dd-icon {
			width: 28px;
			height: 28px;
			border-radius: 7px;
			background: rgba(6, 46, 57, 0.07);
			color: #062E39;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 0.98rem;
			transition: all 0.15s ease;
		}
		.erp-dd-item:hover .erp-dd-icon {
			background: #FD5523;
			color: #FFFFFF;
		}
		.erp-dd-footer {
			padding: 0.45rem;
			border-top: 1px solid #F1F5F9;
			background: #F8FAFC;
		}
		.erp-dd-logout {
			display: flex !important;
			align-items: center;
			gap: 0.65rem;
			padding: 0.5rem 0.65rem !important;
			border-radius: 8px !important;
			font-size: 0.82rem !important;
			font-weight: 600 !important;
			color: #DC2626 !important;
			transition: all 0.15s ease !important;
		}
		.erp-dd-logout:hover {
			background: rgba(239, 68, 68, 0.1) !important;
			color: #B91C1C !important;
		}
		.erp-dd-logout .erp-dd-icon {
			background: rgba(239, 68, 68, 0.1);
			color: #DC2626;
		}
		.erp-dd-logout:hover .erp-dd-icon {
			background: #DC2626;
			color: #FFFFFF;
		}
		/* Notification Dropdown Menu */
		.erp-notif-dropdown {
			width: 375px !important;
			max-width: 92vw !important;
			padding: 0 !important;
			border: 1px solid #E2E8F0 !important;
			border-radius: 12px !important;
			overflow: hidden !important;
			box-shadow: 0 14px 36px rgba(6, 46, 57, 0.18) !important;
			margin-top: 8px !important;
			z-index: 1080 !important;
		}
		.erp-notif-header {
			background:
				radial-gradient(circle at 90% 20%, rgba(253, 85, 35, 0.22) 0%, transparent 45%),
				linear-gradient(135deg, #041E25 0%, #062E39 60%, #0A4150 100%);
			padding: 0.75rem 1rem;
			display: flex;
			align-items: center;
			justify-content: space-between;
			border-bottom: 1px solid rgba(255, 255, 255, 0.08);
		}
		.erp-notif-title {
			font-size: 0.85rem;
			font-weight: 700;
			color: #FFFFFF;
			display: inline-flex;
			align-items: center;
			gap: 0.45rem;
			margin: 0;
		}
		.erp-notif-title i {
			color: #FF784E;
			font-size: 1.05rem;
		}
		.erp-notif-mark-btn {
			background: rgba(255, 255, 255, 0.1) !important;
			border: 1px solid rgba(255, 255, 255, 0.16) !important;
			color: #E2E8F0 !important;
			font-size: 0.72rem !important;
			font-weight: 600 !important;
			padding: 0.25rem 0.6rem !important;
			border-radius: 6px !important;
			display: inline-flex;
			align-items: center;
			gap: 0.25rem;
			box-shadow: none !important;
			transition: all 0.15s ease !important;
		}
		.erp-notif-mark-btn:hover {
			background: #FD5523 !important;
			border-color: #FD5523 !important;
			color: #FFFFFF !important;
			transform: none !important;
		}
		.erp-notif-list {
			max-height: 330px;
			overflow-y: auto;
			background: #FFFFFF;
		}
		.erp-notif-list::-webkit-scrollbar {
			width: 5px;
		}
		.erp-notif-list::-webkit-scrollbar-thumb {
			background: #CBD5E1;
			border-radius: 4px;
		}
		.erp-notif-list .list-group-item {
			padding: 0.65rem 0.9rem !important;
			border-color: #F1F5F9 !important;
			transition: background-color 0.14s ease;
		}
		.erp-notif-list .list-group-item:hover {
			background-color: #F8FAFC !important;
		}
		.erp-notif-footer {
			padding: 0.55rem 0.75rem;
			background: #F8FAFC;
			border-top: 1px solid #E2E8F0;
		}
		.erp-notif-view-btn {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 0.4rem;
			width: 100%;
			height: 36px;
			border-radius: 8px;
			background: linear-gradient(135deg, #062E39 0%, #0A4150 100%);
			color: #FFFFFF !important;
			font-size: 0.8rem;
			font-weight: 600;
			text-decoration: none !important;
			transition: all 0.15s ease;
		}
		.erp-notif-view-btn:hover {
			background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
			color: #FFFFFF !important;
		}
	</style>

	<div class="layout-menu-toggle navbar-nav align-items-xl-center me-2 me-xl-2" style="background: transparent !important; border: none !important; padding: 0 !important;">
		<a class="nav-item nav-link erp-hdr-toggle" href="javascript:void(0)" title="Toggle Sidebar">
			<i class="bx bx-menu fs-5"></i>
		</a>
	</div>

	<div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
		<div class="navbar-nav align-items-center gap-2">
			<div class="nav-item erp-hdr-date d-none d-sm-inline-flex">
				<i class="bx bx-calendar"></i>
				<span>{{ date('D, d M Y') }}</span>
			</div>
			@php
				$headerUser = auth()->user();
				$headerBranches = collect();
				if ($headerUser) {
					if ($headerUser->isSuperAdmin()) {
						$headerBranches = \App\Models\Branch::where('status', 'active')->orderBy('name')->get();
					} elseif ($headerUser->isCompanyAdmin()) {
						$headerBranches = \App\Models\Branch::where('company_id', $headerUser->company_id)->where('status', 'active')->orderBy('name')->get();
					} elseif (!empty($headerUser->assigned_branch_ids) && count($headerUser->assigned_branch_ids) > 1) {
						$headerBranches = \App\Models\Branch::whereIn('id', $headerUser->assigned_branch_ids)->where('status', 'active')->orderBy('name')->get();
					}
				}
				$headerCurrentBranchId = session('current_branch_id');
			@endphp
			@if($headerBranches->count() > 1 || ($headerUser && ($headerUser->isSuperAdmin() || $headerUser->isCompanyAdmin())))
			@php
				$activeBranchObj = ($headerCurrentBranchId && $headerCurrentBranchId !== 'all')
					? $headerBranches->firstWhere('id', $headerCurrentBranchId)
					: null;
				$activeBranchLabel = $activeBranchObj ? $activeBranchObj->name : 'All Branches';
			@endphp
			<div class="nav-item dropdown d-none d-md-block">
				<form method="POST" action="{{ route('admin.switch-branch') }}" id="header-branch-form" class="mb-0">
					@csrf
					<input type="hidden" name="branch_id" id="header-branch-input" value="{{ $headerCurrentBranchId ?? 'all' }}">
					<button type="button" class="erp-branch-btn dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false" title="Switch Branch">
						<i class="bx bx-git-branch"></i>
						<span class="erp-branch-label">{{ $activeBranchLabel }}</span>
						<i class="bx bx-chevron-down text-light opacity-75" style="font-size: 0.95rem;"></i>
					</button>
					<ul class="dropdown-menu erp-branch-menu">
						<li class="erp-branch-menu-title">Select Branch</li>
						<li>
							<a href="javascript:void(0)" class="dropdown-item erp-branch-option {{ ($headerCurrentBranchId === 'all' || empty($headerCurrentBranchId)) ? 'active' : '' }}"
								onclick="document.getElementById('header-branch-input').value='all'; document.getElementById('header-branch-form').submit();">
								<span>All Branches</span>
								@if($headerCurrentBranchId === 'all' || empty($headerCurrentBranchId))
									<i class="bx bx-check fs-6"></i>
								@endif
							</a>
						</li>
						@foreach($headerBranches as $hb)
						<li>
							<a href="javascript:void(0)" class="dropdown-item erp-branch-option {{ $headerCurrentBranchId == $hb->id ? 'active' : '' }}"
								onclick="document.getElementById('header-branch-input').value='{{ $hb->id }}'; document.getElementById('header-branch-form').submit();">
								<span>{{ $hb->name }}</span>
								@if($headerCurrentBranchId == $hb->id)
									<i class="bx bx-check fs-6"></i>
								@endif
							</a>
						</li>
						@endforeach
					</ul>
				</form>
			</div>
			@elseif($headerUser && $headerUser->branch)
			<div class="nav-item d-none d-md-block">
				<span class="erp-branch-btn" style="cursor: default;">
					<i class="bx bx-git-branch"></i>
					<span class="erp-branch-label">{{ $headerUser->branch->name }}</span>
				</span>
			</div>
			@endif
		</div>

		<ul class="navbar-nav flex-row align-items-center ms-auto gap-2">
			@can('create bulties')
			<li class="nav-item d-none d-lg-block">
				<a href="{{ route('admin.transport.bulties.create') }}" class="erp-quick-btn erp-quick-btn-orange">
					<i class="bx bx-plus-circle fs-6"></i>
					<span>New Bilty</span>
				</a>
			</li>
			@endcan
			@can('view billing')
			<li class="nav-item d-none d-xl-block">
				<a href="{{ route('admin.transport.billing') }}" class="erp-quick-btn erp-quick-btn-teal">
					<i class="bx bx-receipt fs-6"></i>
					<span>Billing</span>
				</a>
			</li>
			@endcan
			<!-- Notification Bell Dropdown -->
			<li class="nav-item navbar-dropdown dropdown-notifications dropdown">
				<a class="nav-link dropdown-toggle hide-arrow position-relative erp-hdr-icon-btn" href="javascript:void(0);"
					data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" id="header-notification-toggle" title="Expiring Alerts">
					<i class="bx bx-bell fs-5"></i>
					<span class="badge bg-danger rounded-pill badge-notifications position-absolute d-none" id="header-unread-count" style="top: -4px; right: -4px; font-size: 10px; padding: 2px 5px;">0</span>
				</a>
				<ul class="dropdown-menu dropdown-menu-end erp-notif-dropdown">
					<li>
						<div class="erp-notif-header">
							<h6 class="erp-notif-title">
								<i class="bx bx-bell"></i>
								<span>Expiring Alerts</span>
							</h6>
							<button type="button" class="erp-notif-mark-btn" id="header-mark-all-read-btn" title="Mark all as read">
								<i class="bx bx-check-double"></i>
								<span>Mark All Read</span>
							</button>
						</div>
					</li>
					<li class="dropdown-notifications-list erp-notif-list">
						<ul class="list-group list-group-flush" id="header-notification-list">
							<li class="list-group-item text-center py-4 text-muted border-0">
								<div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
								<div class="small">Checking alerts...</div>
							</li>
						</ul>
					</li>
					<li class="erp-notif-footer">
						<a href="{{ route('admin.notifications.index') }}" class="erp-notif-view-btn">
							<i class="bx bx-list-ul fs-6"></i>
							<span>View All Alerts</span>
						</a>
					</li>
				</ul>
			</li>

			@php
				$authUser = Auth::user();
				$headerUserRole = $authUser
					? ucwords(strtolower($authUser->getRoleNames()->first() ?: ($authUser->role ?? 'User')))
					: 'User';
				$headerAvatar = ($authUser && !empty($authUser->avatar) && file_exists(public_path($authUser->avatar)))
					? asset($authUser->avatar)
					: asset('assets/admin/img/avatars/1.png');
			@endphp
			<li class="nav-item navbar-dropdown dropdown-user dropdown">
				<a class="nav-link dropdown-toggle hide-arrow erp-user-pill" href="javascript:void(0);"
					data-bs-toggle="dropdown">
					<div class="avatar avatar-online">
						<img src="{{ $headerAvatar }}" alt="{{ $authUser->full_name ?? 'Admin' }}" class="rounded-circle" />
					</div>
					<div class="erp-user-meta d-none d-sm-flex">
						<span class="erp-user-name">{{ $authUser->full_name ?? 'Admin' }}</span>
						<span class="erp-user-role">{{ $headerUserRole }}</span>
					</div>
					<i class="bx bx-chevron-down text-muted d-none d-sm-inline" style="font-size: 1rem;"></i>
				</a>
				<ul class="dropdown-menu dropdown-menu-end erp-user-dropdown">
					<li>
						<a href="{{ route('admin.profile') }}" class="text-decoration-none">
							<div class="erp-dd-header">
								<img src="{{ $headerAvatar }}" alt="{{ $authUser->full_name ?? 'Admin' }}">
								<div style="min-width: 0;">
									<div class="erp-dd-name">{{ $authUser->full_name ?? 'Admin' }}</div>
									<div class="erp-dd-email">{{ $authUser->email ?? '' }}</div>
									<span class="erp-dd-role">{{ $headerUserRole }}</span>
								</div>
							</div>
						</a>
					</li>
					<li class="erp-dd-body">
						<a class="dropdown-item erp-dd-item" href="{{route('admin.profile')}}">
							<span class="erp-dd-icon"><i class="bx bx-user"></i></span>
							<span>My Profile</span>
						</a>
						@can('manage mail configuration')
						<a class="dropdown-item erp-dd-item" href="{{route('admin.mail-configuration.index')}}">
							<span class="erp-dd-icon"><i class="bx bx-envelope"></i></span>
							<span>Email Configuration</span>
						</a>
						@endcan
						<a class="dropdown-item erp-dd-item" href="{{route('admin.change.password')}}">
							<span class="erp-dd-icon"><i class="bx bx-key"></i></span>
							<span>Change Password</span>
						</a>
					</li>
					<li class="erp-dd-footer">
						<a class="dropdown-item erp-dd-logout" href="{{route('admin.logout')}}">
							<span class="erp-dd-icon"><i class="bx bx-power-off"></i></span>
							<span>Log Out</span>
						</a>
					</li>
				</ul>
			</li>
		</ul>
	</div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
	function loadHeaderNotifications() {
		fetch('{{ route("admin.notifications.unread") }}?_=' + Date.now(), {
			cache: 'no-store',
			headers: {
				'X-Requested-With': 'XMLHttpRequest',
				'Accept': 'application/json',
			}
		})
		.then(res => res.json())
		.then(data => {
			const badge = document.getElementById('header-unread-count');
			const list = document.getElementById('header-notification-list');
			
			if (data.unread_count > 0) {
				badge.textContent = data.unread_count > 99 ? '99+' : data.unread_count;
				badge.classList.remove('d-none');
			} else {
				badge.classList.add('d-none');
			}

			if (!data.notifications || data.notifications.length === 0) {
				list.innerHTML = `
					<li class="list-group-item text-center py-4 text-muted border-0">
						<i class="bx bx-check-circle fs-3 text-success mb-1"></i>
						<div class="small fw-semibold">All clear! No pending expiry alerts.</div>
					</li>
				`;
				return;
			}

			let html = '';
			data.notifications.forEach(item => {
				const isUnread = !item.read_at;
				let iconBg = 'bg-label-warning text-warning';
				let iconClass = 'bx bx-file';
				if (item.notification_type === 'eway_bill_expiry') {
					iconBg = 'bg-label-danger text-danger';
					iconClass = 'bx bx-receipt';
				} else if (item.notification_type === 'vehicle_document_expiry') {
					iconBg = 'bg-label-info text-info';
					iconClass = 'bx bx-car';
				} else if (item.notification_type === 'driver_document_expiry') {
					iconBg = 'bg-label-primary text-primary';
					iconClass = 'bx bx-id-card';
				}

				html += `
					<li class="list-group-item list-group-item-action dropdown-notifications-item p-2 border-bottom ${isUnread ? 'bg-light' : ''}" style="cursor: pointer;" onclick="handleHeaderNotifClick('${item.id}', '${item.url || ''}')">
						<div class="d-flex align-items-start gap-2">
							<div class="flex-shrink-0">
								<div class="avatar avatar-sm">
									<span class="avatar-initial rounded-circle ${iconBg}"><i class="${iconClass}"></i></span>
								</div>
							</div>
							<div class="flex-grow-1 overflow-hidden">
								<h6 class="mb-1 small fw-bold text-dark text-truncate">${item.title}</h6>
								<p class="mb-1 text-muted" style="font-size: 11px; line-height: 1.3;">${item.description}</p>
								<small class="text-muted" style="font-size: 10px;"><i class="bx bx-time-five me-1"></i>${item.time_ago}</small>
							</div>
							${isUnread ? '<span class="badge badge-dot bg-danger mt-1"></span>' : ''}
						</div>
					</li>
				`;
			});
			list.innerHTML = html;
		})
		.catch(err => {
			console.error('Failed to fetch notifications:', err);
		});
	}

	window.handleHeaderNotifClick = function(id, url) {
		fetch('{{ url("admin/notifications") }}/' + id + '/read', {
			method: 'POST',
			headers: {
				'X-CSRF-TOKEN': '{{ csrf_token() }}',
				'X-Requested-With': 'XMLHttpRequest',
				'Accept': 'application/json',
			}
		}).finally(() => {
			if (url && url !== '' && url !== 'null') {
				window.location.href = url;
			} else {
				loadHeaderNotifications();
			}
		});
	};

	const markAllBtn = document.getElementById('header-mark-all-read-btn');
	if (markAllBtn) {
		markAllBtn.addEventListener('click', function(e) {
			e.preventDefault();
			e.stopPropagation();
			const badge = document.getElementById('header-unread-count');
			fetch('{{ route("admin.notifications.mark-all-read") }}', {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': '{{ csrf_token() }}',
					'X-Requested-With': 'XMLHttpRequest',
					'Accept': 'application/json',
				}
			})
			.then(res => {
				if (res.ok) {
					if (badge) {
						badge.textContent = '0';
						badge.classList.add('d-none');
					}
					document.querySelectorAll('#header-notification-list .badge-dot').forEach(dot => dot.remove());
					document.querySelectorAll('#header-notification-list .dropdown-notifications-item').forEach(item => item.classList.remove('bg-light'));
				}
				return loadHeaderNotifications();
			})
			.catch(err => console.error('Failed to mark all read:', err));
		});
	}

	// Initial load
	loadHeaderNotifications();

	// Poll every 60 seconds
	setInterval(loadHeaderNotifications, 60000);
});
</script>
