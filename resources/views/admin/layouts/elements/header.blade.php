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
		.erp-branch-pill {
			display: inline-flex;
			align-items: center;
			height: 35px;
			background: rgba(255, 255, 255, 0.09);
			border: 1px solid rgba(255, 255, 255, 0.16);
			border-radius: 8px;
			padding: 0 0.5rem 0 0.7rem;
			gap: 0.35rem;
			transition: all 0.15s ease;
		}
		.erp-branch-pill:focus-within {
			background: rgba(255, 255, 255, 0.14);
			border-color: #FD5523;
			box-shadow: 0 0 0 3px rgba(253, 85, 35, 0.2);
		}
		.erp-branch-pill i {
			color: #FF784E;
			font-size: 1rem;
			flex-shrink: 0;
		}
		.erp-branch-pill select {
			border: none !important;
			background-color: transparent !important;
			box-shadow: none !important;
			font-size: 0.8rem;
			font-weight: 600;
			color: #FFFFFF !important;
			padding: 0 1.65rem 0 0.2rem !important;
			height: 33px;
			cursor: pointer;
			width: auto !important;
			min-width: 115px;
			max-width: 200px;
			background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23CBD5E1' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
		}
		.erp-branch-pill select option {
			color: #0F172A;
			background: #FFFFFF;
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
			<div class="nav-item d-none d-md-block">
				<form method="POST" action="{{ route('admin.switch-branch') }}" class="d-flex align-items-center mb-0">
					@csrf
					<div class="erp-branch-pill">
						<i class="bx bx-git-branch"></i>
						<select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()" title="Switch Branch">
							<option value="all" {{ ($headerCurrentBranchId === 'all' || empty($headerCurrentBranchId)) ? 'selected' : '' }}>All Branches</option>
							@foreach($headerBranches as $hb)
								<option value="{{ $hb->id }}" {{ $headerCurrentBranchId == $hb->id ? 'selected' : '' }}>{{ $hb->name }}</option>
							@endforeach
						</select>
					</div>
				</form>
			</div>
			@elseif($headerUser && $headerUser->branch)
			<div class="nav-item d-none d-md-block">
				<span class="erp-branch-pill" style="padding-right: 0.75rem; font-size: 0.8rem; font-weight: 600; color: #062E39;">
					<i class="bx bx-git-branch"></i>{{ $headerUser->branch->name }}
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
				<ul class="dropdown-menu dropdown-menu-end py-0 shadow-lg border-0" style="width: 380px; max-width: 92vw; z-index: 1080;">
					<li class="dropdown-menu-header border-bottom bg-light">
						<div class="dropdown-header d-flex align-items-center py-2 px-3">
							<h6 class="mb-0 me-auto fw-bold text-dark fs-7">
								<i class="bx bx-bell me-1 text-primary"></i> Expiring Alerts
							</h6>
							<button type="button" class="btn btn-xs btn-link text-muted p-0 text-decoration-none" id="header-mark-all-read-btn" title="Mark all as read">
								<i class="bx bx-check-double fs-6 me-1"></i> Mark All Read
							</button>
						</div>
					</li>
					<li class="dropdown-notifications-list" style="max-height: 350px; overflow-y: auto;">
						<ul class="list-group list-group-flush" id="header-notification-list">
							<li class="list-group-item text-center py-4 text-muted border-0">
								<div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
								<div class="small">Checking alerts...</div>
							</li>
						</ul>
					</li>
					<li class="dropdown-menu-footer border-top p-2 bg-light">
						<a href="{{ route('admin.notifications.index') }}" class="btn btn-sm btn-primary w-100 py-1 fw-bold">
							<i class="bx bx-list-ul me-1"></i> View All Alerts
						</a>
					</li>
				</ul>
			</li>

			@php
				$headerUserRole = Auth::user() ? (Auth::user()->getRoleNames()->first() ?: ucfirst(Auth::user()->role ?? 'User')) : 'User';
				if (Auth::user() && Auth::user()->isSuperAdmin() && (strtolower(Auth::user()->slug ?? '') === 'super-admin' || strtolower($headerUserRole) === 'admin')) {
					$headerUserRole = 'Super Admin';
				}
			@endphp
			<li class="nav-item navbar-dropdown dropdown-user dropdown">
				<a class="nav-link dropdown-toggle hide-arrow erp-user-pill" href="javascript:void(0);"
					data-bs-toggle="dropdown">
					<div class="avatar avatar-online">
						<img src="{{asset('assets/admin/img/avatars/1.png')}}" alt="admin" class="rounded-circle" />
					</div>
					<div class="erp-user-meta d-none d-sm-flex">
						<span class="erp-user-name">{{ Auth::user()->full_name ?? 'Admin' }}</span>
						<span class="erp-user-role">{{ $headerUserRole }}</span>
					</div>
					<i class="bx bx-chevron-down text-muted d-none d-sm-inline" style="font-size: 1rem;"></i>
				</a>
				<ul class="dropdown-menu dropdown-menu-end">
					<li>
						<a class="dropdown-item" href="{{route('admin.profile')}}">
							<div class="d-flex">
								<div class="flex-shrink-0 me-3">
									<div class="avatar avatar-online">
										@if(!empty($user->avatar) && file_exists(public_path('/').$user->avatar))
		                                    <img src="{{asset($user->avatar)}}" alt="User Image" class="w-px-40 h-auto rounded-circle">
		                                @else
		                                    <img src="{{asset('assets/admin/img/avatars/1.png')}}"  alt="User Image" class="w-px-40 h-auto rounded-circle">
		                                @endif
									</div>
								</div>
								<div class="flex-grow-1">
									<span class="fw-medium d-block">{{Auth::user()->full_name}}</span>
									<small class="text-muted">{{ $headerUserRole }}</small>
								</div>
							</div>
						</a>
					</li>
					<li>
						<div class="dropdown-divider"></div>
					</li>
					<li>
						<a class="dropdown-item" href="{{route('admin.profile')}}">
							<i class="bx bx-user me-2"></i>
							<span class="align-middle">My Profile</span>
						</a>
					</li>
					<li>
						<a class="dropdown-item" href="{{route('admin.mail-configuration.index')}}">
							<i class="bx bx-envelope me-2"></i>
							<span class="align-middle">Email Configuration</span>
						</a>
					</li>
					<li>
						<a class="dropdown-item" href="{{route('admin.change.password')}}">
							<i class="bx bx-key me-2"></i>
							<span class="align-middle">Change Password</span>
						</a>
					</li>
					<li>
						<div class="dropdown-divider"></div>
					</li>
					<li>
						<a class="dropdown-item" href="{{route('admin.logout')}}">
							<i class="bx bx-power-off me-2"></i>
							<span class="align-middle">Log Out</span>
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
		fetch('{{ route("admin.notifications.unread") }}', {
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
			fetch('{{ route("admin.notifications.mark-all-read") }}', {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': '{{ csrf_token() }}',
					'X-Requested-With': 'XMLHttpRequest',
					'Accept': 'application/json',
				}
			}).then(() => {
				loadHeaderNotifications();
			});
		});
	}

	// Initial load
	loadHeaderNotifications();

	// Poll every 60 seconds
	setInterval(loadHeaderNotifications, 60000);
});
</script>
