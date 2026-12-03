<nav class="layout-navbar container-fluid navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme admin-header"
	id="layout-navbar">
<div class="layout-menu-toggle navbar-nav align-items-xl-center me-2 me-xl-2" style="background: transparent !important; border: none !important; padding: 0 !important;">
		<a class="nav-item nav-link erp-hdr-toggle" href="javascript:void(0)" title="Toggle Sidebar">
			<i class="bx bx-menu fs-5"></i>
		</a>
	</div>

	<div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
		<div class="navbar-nav flex-row align-items-center gap-2 flex-nowrap">
			<div class="nav-item erp-hdr-date d-none d-sm-inline-flex">
				<i class="bx bx-calendar"></i>
				<span>{{ date('D, d M Y') }}</span>
			</div>
			@php
				$headerUser = auth()->user();
				$headerBranches = collect();
				if ($headerUser) {
					if ($headerUser->hasAllCompanyAccess()) {
						$headerBranches = \App\Models\Branch::where('status', 'active')->orderBy('name')->get();
					} elseif ($headerUser->isCompanyAdmin()) {
						$headerBranches = \App\Models\Branch::where('company_id', $headerUser->company_id)->where('status', 'active')->orderBy('name')->get();
					} elseif (!empty($headerUser->assigned_branch_ids) && count($headerUser->assigned_branch_ids) > 1) {
						$headerBranches = \App\Models\Branch::whereIn('id', $headerUser->assigned_branch_ids)->where('status', 'active')->orderBy('name')->get();
					}
				}
				$headerCurrentBranchId = session('current_branch_id');
			@endphp
			@if((!$headerUser || !$headerUser->isBranchManager()) && ($headerBranches->count() > 1 || ($headerUser && ($headerUser->hasAllCompanyAccess() || $headerUser->isCompanyAdmin()))))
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
