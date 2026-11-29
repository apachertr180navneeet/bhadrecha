<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\City;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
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
                    if ($user->hasTwoFactorEnabled()) {
                        Auth::logout();
                        session(['2fa_user_id' => $user->id]);
                        return redirect()->route('admin.2fa.verify');
                    }

                    $user->last_login_at = now();
                    $user->save();

                    session(['current_company_id' => $user->company_id]);
                    session(['current_branch_id' => $user->branch_id]);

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

        session()->forget('2fa_user_id');
        Auth::login($user);

        $user->last_login_at = now();
        $user->save();

        session([
            'current_company_id' => $user->company_id,
            'current_branch_id' => $user->branch_id,
            '2fa_verified' => true,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Welcome to your dashboard.');
    }

    public function cancelTwoFactor()
    {
        session()->forget('2fa_user_id');
        return redirect()->route('admin.login');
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
            $states = City::distinct()->where('status', 'active')->orderBy('state')->pluck('state')->mapWithKeys(fn($s) => [$s => true])->toArray();
            return view("admin.auth.profile", compact("user", "states"));

        }
        catch(Exception $e){
            return back()->with("error",$e->getMessage());
        }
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
