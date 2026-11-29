<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UserDevice;
use Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $user = Auth::user();

        if ($user->roles->count() > 0 || $user->role === 'admin') {
            $sessionId = session()->getId();
            $device = UserDevice::where('user_id', $user->id)
                ->where('session_id', $sessionId)
                ->first();

            if (!empty($user->device_limit) && $user->device_limit > 0 && !$device) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('admin.login')->with('error', 'Your session was logged out due to device limit or Super Admin action.');
            }

            if ($device && (!$device->last_active_at || $device->last_active_at->lt(now()->subMinute()))) {
                $device->update(['last_active_at' => now()]);
            }

            return $next($request);
        }

        return redirect()->back()->with('error', 'Unauthorized access.');
    }
}
