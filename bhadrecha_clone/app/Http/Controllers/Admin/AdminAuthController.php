<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\UserDevice;
use App\Models\UserLoginHistory;
use App\Models\City;
use App\Services\GeoLocationService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Mail, DB, Hash, Validator, Session, File,Exception;
use PragmaRX\Google2FA\Google2FA;

class AdminAuthController extends Controller
{
    
    public function index()
    {
        try{
            if(Auth::user()) {
                $user = Auth::user();
                if(in_array($user->role, ['admin', 'user']) || $user->roles->count() > 0) {
                    return redirect()->route('admin.dashboard');
                }else{
                    return back()->with("error","Opps! You do not have access this");
                }
            }else{
                return redirect()->route('admin.login');
            }

        }
        catch(Exception $e){
            return back()->with("error",$e->getMessage());
        }
    }

    

    public function login()
    {
        return view("admin.auth.login");
    }

    public function postLogin(Request $request)
    {
        try{
            $request->validate([
                "email" => "required|email",
                "password" => "required",
            ]);

            $credentials = $request->only("email", "password");

            if (Auth::attempt($credentials)) {
                $user = Auth::user();

                if (in_array($user->role, ['admin', 'user']) || $user->roles->count() > 0) {
                    $loginMeta = $request->only([
                        'device_id',
                        'geo_latitude',
                        'geo_longitude',
                        'geo_permission_status',
                    ]);

                    if ($user->hasTwoFactorEnabled()) {
                        Auth::logout();
                        session([
                            '2fa_user_id' => $user->id,
                            '2fa_login_meta' => $loginMeta,
                        ]);
                        return redirect()->route('admin.2fa.verify');
                    }

                    if ($limitError = $this->checkAndRegisterDevice($request, $user, $loginMeta)) {
                        Auth::logout();
                        return back()->with("error", $limitError);
                    }

                    $user->last_login_at = now();
                    $user->save();

                    $hasAllCompanies = $user->hasAllCompanyAccess() && !$user->isSuperAdmin();
                    session(['current_company_id' => $hasAllCompanies ? 'all' : $user->company_id]);
                    session(['current_branch_id' => $hasAllCompanies ? 'all' : $user->branch_id]);
                    session(['login_at' => now()->toDateTimeString()]);

                    return redirect()->route("admin.dashboard")->with("success", "Welcome to your dashboard.");
                }

                Auth::logout();
                return back()->with("error", "You do not have admin access.");
            }

            return back()->with("error", "Invalid credentials");

        }
        catch(Exception $e){
            return back()->with("error", $e->getMessage());
        }
    }

    public function showTwoFactorForm()
    {
        $userId = session('2fa_user_id');
        if (!$userId) {
            return redirect()->route('admin.login')->with('error', 'Please login first.');
        }

        $user = User::find($userId);
        if (!$user || !$user->hasTwoFactorEnabled()) {
            session()->forget('2fa_user_id');
            return redirect()->route('admin.login')->with('error', 'Two-factor authentication is not configured.');
        }

        return view('admin.auth.two-factor-verify', compact('user'));
    }

    public function verifyTwoFactor(Request $request)
    {
        $userId = session('2fa_user_id');
        if (!$userId) {
            return redirect()->route('admin.login')->with('error', 'Your login session expired. Please sign in again.');
        }

        $request->validate([
            'one_time_password' => 'required|digits:6',
        ]);

        $user = User::find($userId);
        if (!$user || !$user->hasTwoFactorEnabled()) {
            session()->forget('2fa_user_id');
            return redirect()->route('admin.login')->with('error', 'Account not found or 2FA disabled.');
        }

        $otp = $request->one_time_password;
        $cacheKey = '2fa_used_otp_' . $user->id . '_' . $otp;
        if (Cache::has($cacheKey)) {
            return back()->with('error', 'This Google Authenticator code has already been used. Please wait for the next code.');
        }

        $secret = TwoFactorController::decryptSecret($user->google2fa_secret);
        $google2fa = new Google2FA();

        // window = 0 ensures only the current 30-second token is valid (previous expired tokens are rejected)
        if (!$secret || !$google2fa->verifyKey($secret, $otp, 0)) {
            return back()->with('error', 'Invalid 6-digit Google Authenticator code. Please try again.');
        }

        Cache::put($cacheKey, true, 60);

        $loginMeta = session('2fa_login_meta', []);
        session()->forget(['2fa_user_id', '2fa_login_meta']);
        Auth::login($user);

        if ($limitError = $this->checkAndRegisterDevice($request, $user, $loginMeta)) {
            Auth::logout();
            return redirect()->route('admin.login')->with('error', $limitError);
        }

        $user->last_login_at = now();
        $user->save();

        $hasAllCompanies = $user->hasAllCompanyAccess() && !$user->isSuperAdmin();
        session([
            'current_company_id' => $hasAllCompanies ? 'all' : $user->company_id,
            'current_branch_id' => $hasAllCompanies ? 'all' : $user->branch_id,
            '2fa_verified' => true,
            'login_at' => now()->toDateTimeString(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Welcome to your dashboard.');
    }

    public function cancelTwoFactor()
    {
        session()->forget(['2fa_user_id', '2fa_login_meta']);
        return redirect()->route('admin.login');
    }

    private function checkAndRegisterDevice(Request $request, User $user, array $meta = []): ?string
    {
        UserDevice::pruneExpired($user->id);

        $deviceToken = $request->cookie('bhadrecha_device_token');
        if (empty($deviceToken)) {
            $deviceToken = Str::random(40);
            Cookie::queue('bhadrecha_device_token', $deviceToken, 60 * 24 * 365);
        }

        $rawDeviceId = $meta['device_id'] ?? $request->input('device_id');
        $deviceId = $rawDeviceId ? substr(preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $rawDeviceId), 0, 100) : null;
        if (empty($deviceId)) {
            $deviceId = substr(hash('sha256', $deviceToken), 0, 36);
        }

        $sessionId = session()->getId();
        $userAgent = (string) $request->userAgent();
        $ua = UserDevice::parseUserAgentDetails($userAgent);
        $ipAddress = $request->ip();

        $geo = GeoLocationService::resolveLocation(
            $ipAddress,
            $meta['geo_latitude'] ?? $request->input('geo_latitude'),
            $meta['geo_longitude'] ?? $request->input('geo_longitude'),
            $meta['geo_permission_status'] ?? $request->input('geo_permission_status')
        );

        // Enforce Desktop/Laptop, Mobile, and Tablet permissions for ALL users including Super Admin
        if (!$user->isDeviceTypeAllowed($ua['device_type'])) {
            $typeLabel = $ua['device_type'] === 'desktop' ? 'Desktop / Laptop' : ucfirst($ua['device_type']);
            $reason = "Login from {$typeLabel} devices is restricted for your account. Please contact Super Admin.";

            UserLoginHistory::create([
                'user_id' => $user->id,
                'session_id' => $sessionId,
                'device_id' => $deviceId,
                'device_name' => $ua['device_name'],
                'device_type' => $ua['device_type'],
                'os' => $ua['os'],
                'browser' => $ua['browser'],
                'browser_version' => $ua['browser_version'],
                'ip_address' => $ipAddress,
                'latitude' => $geo['latitude'],
                'longitude' => $geo['longitude'],
                'city' => $geo['city'],
                'state' => $geo['state'],
                'country' => $geo['country'],
                'location_source' => $geo['location_source'],
                'login_status' => 'blocked_device_type',
                'blocked_reason' => $reason,
                'logged_in_at' => now(),
            ]);

            return $reason;
        }

        // Enforce Geo-Fence (Allowed Latitude, Longitude & Radius) when configured by Super Admin
        if ($user->hasGeofenceConfigured()) {
            if (is_null($geo['latitude']) || is_null($geo['longitude'])) {
                $reason = 'Location access is required for your account. Please allow GPS location in your browser and try again.';

                UserLoginHistory::create([
                    'user_id' => $user->id,
                    'session_id' => $sessionId,
                    'device_id' => $deviceId,
                    'device_name' => $ua['device_name'],
                    'device_type' => $ua['device_type'],
                    'os' => $ua['os'],
                    'browser' => $ua['browser'],
                    'browser_version' => $ua['browser_version'],
                    'ip_address' => $ipAddress,
                    'latitude' => $geo['latitude'],
                    'longitude' => $geo['longitude'],
                    'city' => $geo['city'],
                    'state' => $geo['state'],
                    'country' => $geo['country'],
                    'location_source' => $geo['location_source'],
                    'login_status' => 'blocked_geofence',
                    'blocked_reason' => $reason,
                    'logged_in_at' => now(),
                ]);

                return $reason;
            }

            $distance = GeoLocationService::distanceInMeters(
                (float) $user->allowed_latitude,
                (float) $user->allowed_longitude,
                (float) $geo['latitude'],
                (float) $geo['longitude']
            );

            if ($distance > (int) $user->allowed_radius_meters) {
                $distLabel = GeoLocationService::formatDistance($distance);
                $radiusLabel = GeoLocationService::formatDistance((float) $user->allowed_radius_meters);
                $reason = "Login restricted outside your allowed location radius ({$distLabel} away, max allowed {$radiusLabel}).";

                UserLoginHistory::create([
                    'user_id' => $user->id,
                    'session_id' => $sessionId,
                    'device_id' => $deviceId,
                    'device_name' => $ua['device_name'],
                    'device_type' => $ua['device_type'],
                    'os' => $ua['os'],
                    'browser' => $ua['browser'],
                    'browser_version' => $ua['browser_version'],
                    'ip_address' => $ipAddress,
                    'latitude' => $geo['latitude'],
                    'longitude' => $geo['longitude'],
                    'city' => $geo['city'],
                    'state' => $geo['state'],
                    'country' => $geo['country'],
                    'location_source' => $geo['location_source'],
                    'login_status' => 'blocked_geofence',
                    'blocked_reason' => $reason,
                    'logged_in_at' => now(),
                ]);

                return $reason;
            }
        }

        $existing = UserDevice::where('user_id', $user->id)
            ->where(function ($q) use ($deviceToken, $sessionId, $deviceId) {
                $q->where('device_token', $deviceToken)
                    ->orWhere('session_id', $sessionId)
                    ->orWhere('device_id', $deviceId);
            })
            ->first();

        if (!$existing && !empty($user->device_limit) && $user->device_limit > 0) {
            $activeCount = UserDevice::where('user_id', $user->id)->count();
            if ($activeCount >= (int) $user->device_limit) {
                $reason = "Device limit reached ({$activeCount}/{$user->device_limit}). Please logout from another device or contact Super Admin.";

                UserLoginHistory::create([
                    'user_id' => $user->id,
                    'session_id' => $sessionId,
                    'device_id' => $deviceId,
                    'device_name' => $ua['device_name'],
                    'device_type' => $ua['device_type'],
                    'os' => $ua['os'],
                    'browser' => $ua['browser'],
                    'browser_version' => $ua['browser_version'],
                    'ip_address' => $ipAddress,
                    'latitude' => $geo['latitude'],
                    'longitude' => $geo['longitude'],
                    'city' => $geo['city'],
                    'state' => $geo['state'],
                    'country' => $geo['country'],
                    'location_source' => $geo['location_source'],
                    'login_status' => 'blocked_limit',
                    'blocked_reason' => $reason,
                    'logged_in_at' => now(),
                ]);

                return $reason;
            }
        }

        $devicePayload = [
            'user_id' => $user->id,
            'session_id' => $sessionId,
            'device_token' => $deviceToken,
            'device_id' => $deviceId,
            'device_name' => $ua['device_name'],
            'device_type' => $ua['device_type'],
            'os' => $ua['os'],
            'browser' => $ua['browser'],
            'browser_version' => $ua['browser_version'],
            'ip_address' => $ipAddress,
            'latitude' => $geo['latitude'],
            'longitude' => $geo['longitude'],
            'city' => $geo['city'],
            'state' => $geo['state'],
            'country' => $geo['country'],
            'location_source' => $geo['location_source'],
            'user_agent' => $userAgent,
            'logged_in_at' => now(),
            'last_active_at' => now(),
        ];

        if ($existing) {
            $existing->update($devicePayload);
        } else {
            UserDevice::create($devicePayload);
        }

        UserLoginHistory::create([
            'user_id' => $user->id,
            'session_id' => $sessionId,
            'device_id' => $deviceId,
            'device_name' => $ua['device_name'],
            'device_type' => $ua['device_type'],
            'os' => $ua['os'],
            'browser' => $ua['browser'],
            'browser_version' => $ua['browser_version'],
            'ip_address' => $ipAddress,
            'latitude' => $geo['latitude'],
            'longitude' => $geo['longitude'],
            'city' => $geo['city'],
            'state' => $geo['state'],
            'country' => $geo['country'],
            'location_source' => $geo['location_source'],
            'login_status' => 'success',
            'logged_in_at' => now(),
        ]);

        return null;
    }

    public function showForgetPasswordForm()
    {
        return view("admin.auth.forgot-password");
    }

    public function submitForgetPasswordForm(Request $request)
    {
        try{
            $request->validate([
                "email" => "required|email|exists:users",
            ]);

            $token = Str::random(64);

            DB::table("password_resets")->insert([
                "email" => $request->email,
                "token" => $token,
                "created_at" => Carbon::now(),
            ]);

            $new_link_token = url("admin/reset-password/" . $token);
            Mail::send("admin.email.forgot-password",["token" => $new_link_token, "email" => $request->email],
                function ($message) use ($request) {
                    $message->to($request->email);
                    $message->subject("Reset Password");
                }
            );
            return redirect()->route("admin.login")->with("success","We have e-mailed your password reset link!");
        }
        catch(Exception $e){
            return back()->with("error",$e->getMessage());
        }
    
    }

    public function showResetPasswordForm($token)
    {
        try{    
            $user = DB::table("password_resets")->where("token", $token)->first();
            $email = $user->email;
            return view("admin.auth.reset-password", ["token" => $token,"email" => $email,]);
        }
        catch(Exception $e){
            return back()->with("error",$e->getMessage());
        }
    }

    public function submitResetPasswordForm(Request $request)
    {
        try{
            $request->validate([
                "email" => "required|email|exists:users",
                "password" => "required|string|min:6|confirmed",
                "password_confirmation" => "required",
            ]);

            $updatePassword = DB::table("password_resets")->where(["email" => $request->email,"token" => $request->token])->first();

            if (!$updatePassword) {
                return back()->withInput()->with("error", "Invalid token!");
            }

            $user = User::where("email", $request->email)->update(["password" => Hash::make($request->password)]);

            DB::table("password_resets")->where(["email" => $request->email])->delete();

            return redirect()->route("admin.login")->with("success","Your password has been changed successfully!");
        }
        catch(Exception $e){
            return back()->with("error",$e->getMessage());
        }
    }

    public function changePassword()
    {
        return view("admin.auth.change-password");
    }

    public function updatePassword(Request $request)
    {
        try{
            $request->validate([
                "old_password" => "required",
                "new_password" => "required|confirmed",
            ]);
            #Match The Old Password
            if (!Hash::check($request->old_password, auth()->user()->password)) {
                return back()->with("error", "Old Password Doesn't match!");
            }
            #Update the new Password
            User::whereId(auth()->user()->id)->update([
                "password" => Hash::make($request->new_password),
            ]);
            return back()->with("success", "Password changed successfully!");
        }
        catch(Exception $e){
            return back()->with("error",$e->getMessage());
        }
    }

    

    public function logout()
    {
        try{
            if (Auth::check()) {
                $sid = session()->getId();
                UserLoginHistory::where('user_id', Auth::id())
                    ->where('session_id', $sid)
                    ->whereNull('logged_out_at')
                    ->update(['logged_out_at' => now()]);

                UserDevice::where('user_id', Auth::id())
                    ->where('session_id', $sid)
                    ->delete();
            }
            Session::flush();
            Auth::logout();
            return redirect()->route("admin.login")->withSuccess('Logout Successful!');
        }
        catch(Exception $e){
            return back()->with("error",$e->getMessage());
        }
    }

    public function adminProfile()
    {
        try{
            $user = Auth::user();
            UserDevice::pruneExpired($user->id);
            $activeDevices = $user->devices()->orderByDesc('last_active_at')->get();
            $states = City::distinct()->where('status', 'active')->orderBy('state')->pluck('state')->mapWithKeys(fn($s) => [$s => true])->toArray();
            return view("admin.auth.profile", compact("user", "states", "activeDevices"));

        }
        catch(Exception $e){
            return back()->with("error",$e->getMessage());
        }
    }

    public function revokeOwnDevice(UserDevice $device)
    {
        $user = Auth::user();
        if (!$user || $device->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($device->session_id === session()->getId()) {
            return redirect()->back()->with('error', 'Cannot revoke your current session here. Use Logout instead.');
        }

        $device->delete();
        return redirect()->back()->with('success', 'Device session logged out successfully.');
    }

    public function updateAdminProfile(Request $request)
    {
        try
        {
            $user = Auth::user();
            $data = $request->all();
            $validator = Validator::make($data,[
                "first_name" => "required",
                "last_name" => "required",
                "phone" => "required|min:9|unique:users,phone," .$user->id,
                "email" => "required|email|unique:users,email," . $user->id,
                "avatar" => "sometimes|image|mimes:jpeg,jpg,png|max:5000"
            ]);
            
            if($validator->fails()) {
                return redirect()->back()->withInput($request->all())->withErrors($validator->errors());
            }
            
            if($request->file("avatar")) {
                $file = $request->file("avatar");
                $filename = time() . $file->getClientOriginalName();
                $folder = "uploads/user/";
                $path = public_path($folder);
                if (!File::exists($path)) {
                    File::makeDirectory($path, $mode = 0777, true, true);
                }
                $file->move($path, $filename);
                $user->avatar = $folder . $filename;
            }
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->full_name = $request->first_name . " " . $request->last_name;
            $user->phone = $request->phone;
            $user->email = $request->email;
            $user->state = $request->state ?? '';
            $user->city = $request->city ?? '';
            $user->save();
            return redirect()->back()->with("success", "Profile update successfully!");
        }
        catch (Exception $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }


}
