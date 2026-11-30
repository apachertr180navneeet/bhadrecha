<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UserDevice;
use Carbon\Carbon;
use Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return response()->json(['error' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('admin.login');
        }

        $user = Auth::user();

        if ($user->roles->count() > 0 || $user->role === 'admin') {
            $sessionId = session()->getId();
            $midnight = now()->startOfDay();

            $device = UserDevice::where('user_id', $user->id)
                ->where('session_id', $sessionId)
                ->first();

            $loginAt = session('login_at') ? Carbon::parse(session('login_at')) : null;
            $expiredAtMidnight = ($device && (!$device->logged_in_at || $device->logged_in_at->lt($midnight)))
                || ($loginAt && $loginAt->lt($midnight));

            if ($expiredAtMidnight) {
                if ($device) {
                    $device->delete();
                }
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                    return response()->json(['error' => 'Your session expired at midnight (12:00 AM). Please sign in again.'], 401);
                }
                return redirect()->route('admin.login')->with('error', 'Your session expired at midnight (12:00 AM). Please sign in again.');
            }

            if (!empty($user->device_limit) && $user->device_limit > 0 && !$device) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                    return response()->json(['error' => 'Your session was logged out due to device limit or Super Admin action.'], 401);
                }
                return redirect()->route('admin.login')->with('error', 'Your session was logged out due to device limit or Super Admin action.');
            }

            if ($device && !$user->isDeviceTypeAllowed($device->device_type ?? 'desktop')) {
                $device->delete();
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                    return response()->json(['error' => 'Login from this device type has been restricted by Super Admin.'], 401);
                }
                return redirect()->route('admin.login')->with('error', 'Login from this device type has been restricted by Super Admin.');
            }

            if ($device && (!$device->last_active_at || $device->last_active_at->lt(now()->subMinute()))) {
                $device->update(['last_active_at' => now()]);
            }

            return $next($request);
        }

        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            return response()->json(['error' => 'Unauthorized access.'], 403);
        }

        return redirect()->back()->with('error', 'Unauthorized access.');
    }
}
