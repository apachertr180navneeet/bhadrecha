<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class DeviceLimitController extends Controller
{
    private function ensureTrueSuperAdmin(): void
    {
        $user = auth()->user();
        if (!$user || !$user->isTrueSuperAdmin()) {
            abort(403, 'Only Super Admin can manage user device limits.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureTrueSuperAdmin();

        $lifetimeMinutes = (int) config('session.lifetime', 120);
        UserDevice::where('last_active_at', '<', now()->subMinutes($lifetimeMinutes))->delete();

        $query = User::with(['company', 'branch', 'roles', 'deviceLimitUpdatedByUser'])
            ->withCount('devices');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        if ($request->filled('limit_status')) {
            if ($request->limit_status === 'limited') {
                $query->whereNotNull('device_limit')->where('device_limit', '>', 0);
            } elseif ($request->limit_status === 'unlimited') {
                $query->where(function ($q) {
                    $q->whereNull('device_limit')->orWhere('device_limit', '<=', 0);
                });
            }
        }

        $users = $query->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [auth()->id()])
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(20)
            ->withQueryString();

        $totalUsers = User::count();
        $limitedUsersCount = User::whereNotNull('device_limit')->where('device_limit', '>', 0)->count();
        $activeDevicesCount = UserDevice::count();

        $companies = Company::where('status', 'active')->orderBy('name')->get();
        $roles = Role::orderBy('name')->pluck('name');

        return view('admin.device_limits.index', compact(
            'users',
            'totalUsers',
            'limitedUsersCount',
            'activeDevicesCount',
            'companies',
            'roles'
        ));
    }

    public function updateLimit(Request $request, User $user)
    {
        $this->ensureTrueSuperAdmin();

        $request->validate([
            'device_limit' => 'nullable|integer|min:0|max:100',
        ]);

        $limit = $request->filled('device_limit') && (int) $request->device_limit > 0
            ? (int) $request->device_limit
            : null;

        $user->update([
            'device_limit' => $limit,
            'device_limit_updated_by' => auth()->id(),
            'device_limit_updated_at' => now(),
        ]);

        $label = $limit ? "{$limit} device(s)" : 'Unlimited';

        return redirect()->back()->with('success', "Device limit for " . ($user->full_name ?: $user->email) . " set to {$label}.");
    }

    public function devices(User $user)
    {
        $this->ensureTrueSuperAdmin();

        UserDevice::pruneExpired($user->id);

        $currentSessionId = session()->getId();
        $devices = $user->devices()
            ->orderByDesc('last_active_at')
            ->get()
            ->map(function (UserDevice $device) use ($currentSessionId) {
                return [
                    'id' => $device->id,
                    'device_name' => $device->device_name ?: 'Unknown Device',
                    'ip_address' => $device->ip_address ?: '-',
                    'logged_in_at' => $device->logged_in_at ? $device->logged_in_at->format('d M Y, h:i A') : '-',
                    'last_active_at' => $device->last_active_at ? $device->last_active_at->diffForHumans() : '-',
                    'is_current' => $device->session_id === $currentSessionId,
                ];
            });

        return response()->json([
            'success' => true,
            'user_name' => $user->full_name ?: $user->email,
            'user_email' => $user->email,
            'device_limit' => $user->device_limit,
            'devices' => $devices,
        ]);
    }

    public function revokeDevice(UserDevice $device)
    {
        $this->ensureTrueSuperAdmin();

        if ($device->user_id === auth()->id() && $device->session_id === session()->getId()) {
            return redirect()->back()->with('error', 'You cannot revoke your own current active session from here. Use Logout instead.');
        }

        $userName = $device->user ? ($device->user->full_name ?: $device->user->email) : 'User';
        $device->delete();

        return redirect()->back()->with('success', "Logged out device for {$userName}.");
    }

    public function revokeAllDevices(User $user)
    {
        $this->ensureTrueSuperAdmin();

        $query = UserDevice::where('user_id', $user->id);
        if ($user->id === auth()->id()) {
            $query->where('session_id', '!=', session()->getId());
        }
        $count = $query->delete();

        return redirect()->back()->with('success', "Logged out {$count} device(s) for " . ($user->full_name ?: $user->email) . ".");
    }
}
