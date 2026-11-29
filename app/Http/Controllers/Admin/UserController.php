<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDevice;
use App\Models\Company;
use App\Models\Branch;
use App\Models\ActivityLog;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private function isTrueSuperAdmin(?User $user = null): bool
    {
        $user = $user ?? auth()->user();
        return $user ? $user->hasRole('Super Admin') : false;
    }

    private function authorizeUserAccess(User $targetUser, string $permission): void
    {
        $currentUser = auth()->user();

        if (!$currentUser || (!$currentUser->can($permission) && !$currentUser->isSuperAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        if ($targetUser->hasRole('Super Admin')) {
            abort(403, 'Unauthorized action.');
        }

        if (!$this->isTrueSuperAdmin($currentUser)) {
            if ($targetUser->hasRole('Admin')) {
                abort(403, 'Unauthorized action.');
            }

            if (!$currentUser->isSuperAdmin() && $currentUser->company_id && $targetUser->company_id != $currentUser->company_id) {
                abort(403, 'Unauthorized action.');
            }
        }
    }

    public function index(Request $request)
    {
        if (!auth()->user()->can('view users') && !auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $query = User::with(['company', 'branch', 'roles']);

        if ($this->isTrueSuperAdmin()) {
            $query->whereDoesntHave('roles', function ($q) {
                $q->where('name', 'Super Admin');
            });
        } else {
            $query->whereDoesntHave('roles', function ($q) {
                $q->whereIn('name', ['Admin', 'Super Admin']);
            });
        }

        if (auth()->user()->isSuperAdmin()) {
            if ($request->filled('company_id')) {
                $query->where('company_id', $request->company_id);
            }
        } else {
            $query->where('company_id', auth()->user()->company_id);
            if ($request->filled('branch_id')) {
                $query->where('branch_id', $request->branch_id);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', function($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $companies = Company::where('status', 'active')->get();
        $excludedRoles = $this->isTrueSuperAdmin() ? ['Super Admin'] : ['Admin', 'Super Admin'];
        $roles = Role::whereNotIn('name', $excludedRoles)->get();
        $allRoles = $roles->pluck('name')->toArray();

        return view('admin.users.index', compact('users', 'companies', 'roles', 'allRoles'));
    }

    public function create()
    {
        if (!auth()->user()->can('create users') && !auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $companies = Company::where('status', 'active')->orderBy('name')->get();
        $branches = [];
        $excludedRoles = $this->isTrueSuperAdmin() ? ['Super Admin'] : ['Admin', 'Super Admin'];
        $roles = Role::whereNotIn('name', $excludedRoles)->get();
        $states = City::distinct()->where('status', 'active')->orderBy('state')->pluck('state')->mapWithKeys(fn($s) => [$s => true])->toArray();
        return view('admin.users.create', compact('companies', 'branches', 'roles', 'states'));
    }

    public function getBranchesByCompany(Request $request, $companyId = null)
    {
        $companyId = $companyId ?? $request->input('company_id');
        $query = Branch::where('status', 'active');
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        $user = auth()->user();
        if ($user && !$user->isSuperAdmin() && !$user->isCompanyAdmin() && !empty($user->assigned_branch_ids)) {
            $query->whereIn('id', $user->assigned_branch_ids);
        }
        $branches = $query->orderBy('name')->get();
        return response()->json($branches);
    }

    public function getCitiesByState(Request $request, $state = null)
    {
        $state = $state ?? $request->input('state');
        $cities = City::where('state', $state)->where('status', 'active')->orderBy('name')->pluck('name');
        return response()->json($cities);
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('create users') && !auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|unique:users,phone',
            'password' => 'required|min:6|confirmed',
            'company_id' => 'nullable|exists:companies,id',
            'branch_id' => 'nullable|exists:branches,id',
            'branch_ids' => 'nullable|array',
            'branch_ids.*' => 'exists:branches,id',
            'role' => 'required|exists:roles,name',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
        ]);

        $disallowedRoles = $this->isTrueSuperAdmin() ? ['Super Admin'] : ['Admin', 'Super Admin'];
        if (in_array($validated['role'], $disallowedRoles, true)) {
            abort(403, 'Unauthorized action.');
        }

        // Set default status for new users
        $validated['status'] = 'active';

        $user = new User();
        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'];
        $user->full_name = $validated['first_name'] . ' ' . $validated['last_name'];
        $user->slug = strtolower(str_replace(' ', '-', $validated['first_name']) . '-' . time());
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->password = Hash::make($validated['password']);
        $user->company_id = $validated['company_id'] ?? null;
        $user->branch_id = $validated['branch_id'] ?? null;
        $user->status = $validated['status'];
        $user->address = $validated['address'] ?? '';
        $user->city = $validated['city'] ?? '';
        $user->state = $validated['state'] ?? '';
        $user->role = in_array($validated['role'], ['admin', 'user']) ? $validated['role'] : 'user';
        $user->avatar = '';
        $user->bio = '';

        if ($this->isTrueSuperAdmin()) {
            $limit = $request->filled('device_limit') && (int) $request->device_limit > 0
                ? (int) $request->device_limit
                : null;
            $user->device_limit = $limit;
            $user->allow_desktop_login = (bool) $request->input('allow_desktop_login', 1);
            $user->allow_mobile_login = (bool) $request->input('allow_mobile_login', 1);
            $user->allow_tablet_login = (bool) $request->input('allow_tablet_login', 1);
            $user->allowed_latitude = $request->filled('allowed_latitude') ? (float) $request->allowed_latitude : null;
            $user->allowed_longitude = $request->filled('allowed_longitude') ? (float) $request->allowed_longitude : null;
            $user->allowed_radius_meters = $request->filled('allowed_radius_meters') && (int) $request->allowed_radius_meters > 0
                ? (int) $request->allowed_radius_meters
                : null;
            $user->device_limit_updated_by = auth()->id();
            $user->device_limit_updated_at = now();
        }

        $user->save();
        $user->assignRole($validated['role']);

        $assignedIds = $request->input('branch_ids', []);
        if (!empty($user->branch_id) && !in_array($user->branch_id, $assignedIds)) {
            $assignedIds[] = $user->branch_id;
        }
        if (Schema::hasTable('user_branches')) {
            $user->accessibleBranches()->sync($assignedIds);
        }

        ActivityLog::log('user_created', "Created user: {$user->full_name}", $user);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $this->authorizeUserAccess($user, 'view users');

        $relations = ['company', 'branch', 'roles'];
        if (Schema::hasTable('user_branches')) {
            $relations[] = 'accessibleBranches';
        }
        $user->load($relations);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->authorizeUserAccess($user, 'edit users');

        if (Schema::hasTable('user_branches')) {
            $user->load('accessibleBranches');
            $assignedBranchIds = $user->accessibleBranches->pluck('id')->toArray();
        } else {
            $assignedBranchIds = $user->branch_id ? [(int) $user->branch_id] : [];
        }
        $companies = Company::where('status', 'active')->orderBy('name')->get();
        $branches = Branch::where('company_id', $user->company_id)->get();
        $excludedRoles = $this->isTrueSuperAdmin() ? ['Super Admin'] : ['Admin', 'Super Admin'];
        $roles = Role::whereNotIn('name', $excludedRoles)->get();
        $states = City::distinct()->where('status', 'active')->orderBy('state')->pluck('state')->mapWithKeys(fn($s) => [$s => true])->toArray();
        UserDevice::pruneExpired($user->id);
        $activeDevices = $user->devices()->orderByDesc('last_active_at')->get();
        return view('admin.users.edit', compact('user', 'companies', 'branches', 'roles', 'states', 'assignedBranchIds', 'activeDevices'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeUserAccess($user, 'edit users');

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|unique:users,phone,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
            'company_id' => 'nullable|exists:companies,id',
            'branch_id' => 'nullable|exists:branches,id',
            'branch_ids' => 'nullable|array',
            'branch_ids.*' => 'exists:branches,id',
            'role' => 'required|exists:roles,name',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
        ]);

        $disallowedRoles = $this->isTrueSuperAdmin() ? ['Super Admin'] : ['Admin', 'Super Admin'];
        if (in_array($validated['role'], $disallowedRoles, true)) {
            abort(403, 'Unauthorized action.');
        }

        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'];
        $user->full_name = $validated['first_name'] . ' ' . $validated['last_name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->company_id = $validated['company_id'] ?? null;
        $user->branch_id = $validated['branch_id'] ?? null;
        $user->address = $validated['address'] ?? '';
        $user->city = $validated['city'] ?? '';
        $user->state = $validated['state'] ?? '';

        if ($this->isTrueSuperAdmin()) {
            $limit = $request->filled('device_limit') && (int) $request->device_limit > 0
                ? (int) $request->device_limit
                : null;
            $user->device_limit = $limit;
            $user->allow_desktop_login = (bool) $request->input('allow_desktop_login', 1);
            $user->allow_mobile_login = (bool) $request->input('allow_mobile_login', 1);
            $user->allow_tablet_login = (bool) $request->input('allow_tablet_login', 1);
            $user->allowed_latitude = $request->filled('allowed_latitude') ? (float) $request->allowed_latitude : null;
            $user->allowed_longitude = $request->filled('allowed_longitude') ? (float) $request->allowed_longitude : null;
            $user->allowed_radius_meters = $request->filled('allowed_radius_meters') && (int) $request->allowed_radius_meters > 0
                ? (int) $request->allowed_radius_meters
                : null;
            $user->device_limit_updated_by = auth()->id();
            $user->device_limit_updated_at = now();
        }

        $user->save();

        $user->syncRoles([$validated['role']]);

        if (Schema::hasTable('user_branches')) {
            $assignedIds = $request->input('branch_ids', []);
            if (!empty($user->branch_id) && !in_array($user->branch_id, $assignedIds)) {
                $assignedIds[] = $user->branch_id;
            }
            $user->accessibleBranches()->sync($assignedIds);
        }

        ActivityLog::log('user_updated', "Updated user: {$user->full_name}", $user);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->authorizeUserAccess($user, 'delete users');

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->syncRoles([]);
        $user->delete();

        ActivityLog::log('user_deleted', "Deleted user: {$user->full_name}");

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function toggleStatus(User $user)
    {
        $this->authorizeUserAccess($user, 'edit users');

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        ActivityLog::log('user_status_changed', "Changed status of {$user->full_name} to {$user->status}", $user);

        return back()->with('success', 'User status updated.');
    }
}
