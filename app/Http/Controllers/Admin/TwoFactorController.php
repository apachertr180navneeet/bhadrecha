<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use PragmaRX\Google2FA\Google2FA;
use Spatie\Permission\Models\Role;

class TwoFactorController extends Controller
{
    private function ensureTrueSuperAdmin(): void
    {
        $user = auth()->user();
        if (!$user || !$user->isTrueSuperAdmin()) {
            abort(403, 'Only Super Admin can manage Two-Factor Authentication.');
        }
    }

    private function generateQrSvg(string $companyName, string $email, string $secret): string
    {
        $google2fa = new Google2FA();
        $otpAuthUrl = $google2fa->getQRCodeUrl($companyName, $email, $secret);

        $renderer = new ImageRenderer(
            new RendererStyle(220),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);

        return $writer->writeString($otpAuthUrl);
    }

    public static function decryptSecret(?string $encryptedSecret): ?string
    {
        if (empty($encryptedSecret)) {
            return null;
        }

        try {
            return Crypt::decryptString($encryptedSecret);
        } catch (\Throwable $e) {
            return $encryptedSecret;
        }
    }

    public function index(Request $request)
    {
        $this->ensureTrueSuperAdmin();

        $query = User::with(['company', 'branch', 'roles', 'twoFactorEnabledByUser']);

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

        if ($request->filled('two_factor_status')) {
            if ($request->two_factor_status === 'enabled') {
                $query->where('two_factor_enabled', true)->whereNotNull('google2fa_secret');
            } elseif ($request->two_factor_status === 'disabled') {
                $query->where(function ($q) {
                    $q->where('two_factor_enabled', false)->orWhereNull('google2fa_secret');
                });
            }
        }

        $users = $query->orderBy('first_name')->orderBy('last_name')->paginate(20)->withQueryString();

        $totalUsers = User::count();
        $enabledCount = User::where('two_factor_enabled', true)->whereNotNull('google2fa_secret')->count();
        $disabledCount = max(0, $totalUsers - $enabledCount);

        $companies = Company::where('status', 'active')->orderBy('name')->get();
        $roles = Role::orderBy('name')->pluck('name');

        return view('admin.two_factor.index', compact(
            'users',
            'totalUsers',
            'enabledCount',
            'disabledCount',
            'companies',
            'roles'
        ));
    }

    public function enable(Request $request, User $user)
    {
        $this->ensureTrueSuperAdmin();

        $google2fa = new Google2FA();
        $plainSecret = $google2fa->generateSecretKey();

        $user->update([
            'google2fa_secret' => Crypt::encryptString($plainSecret),
            'two_factor_enabled' => true,
            'two_factor_enabled_at' => now(),
            'two_factor_enabled_by' => auth()->id(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => '2FA enabled for ' . $user->full_name,
                'user_name' => $user->full_name ?: $user->email,
                'user_email' => $user->email,
                'secret' => $plainSecret,
                'qr_svg' => $this->generateQrSvg(config('app.name', 'Bhadrecha ERP'), $user->email, $plainSecret),
            ]);
        }

        return redirect()->back()
            ->with('success', 'Google Authenticator 2FA enabled for ' . ($user->full_name ?: $user->email) . '.')
            ->with('show_qr_user_id', $user->id);
    }

    public function reset(Request $request, User $user)
    {
        $this->ensureTrueSuperAdmin();

        $google2fa = new Google2FA();
        $plainSecret = $google2fa->generateSecretKey();

        $user->update([
            'google2fa_secret' => Crypt::encryptString($plainSecret),
            'two_factor_enabled' => true,
            'two_factor_enabled_at' => now(),
            'two_factor_enabled_by' => auth()->id(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => '2FA secret regenerated for ' . $user->full_name,
                'user_name' => $user->full_name ?: $user->email,
                'user_email' => $user->email,
                'secret' => $plainSecret,
                'qr_svg' => $this->generateQrSvg(config('app.name', 'Bhadrecha ERP'), $user->email, $plainSecret),
            ]);
        }

        return redirect()->back()
            ->with('success', 'Google Authenticator 2FA key regenerated for ' . ($user->full_name ?: $user->email) . '.')
            ->with('show_qr_user_id', $user->id);
    }

    public function disable(Request $request, User $user)
    {
        $this->ensureTrueSuperAdmin();

        $user->update([
            'google2fa_secret' => null,
            'two_factor_enabled' => false,
            'two_factor_enabled_at' => null,
            'two_factor_enabled_by' => null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => '2FA disabled for ' . ($user->full_name ?: $user->email),
            ]);
        }

        return redirect()->back()->with('success', 'Google Authenticator 2FA disabled for ' . ($user->full_name ?: $user->email) . '.');
    }

    public function qrCode(User $user)
    {
        $this->ensureTrueSuperAdmin();

        if (!$user->hasTwoFactorEnabled()) {
            return response()->json([
                'success' => false,
                'message' => '2FA is not enabled for this user.',
            ], 404);
        }

        $plainSecret = self::decryptSecret($user->google2fa_secret);

        return response()->json([
            'success' => true,
            'user_name' => $user->full_name ?: $user->email,
            'user_email' => $user->email,
            'secret' => $plainSecret,
            'qr_svg' => $this->generateQrSvg(config('app.name', 'Bhadrecha ERP'), $user->email, $plainSecret),
        ]);
    }

    public function enableAll()
    {
        $this->ensureTrueSuperAdmin();

        $google2fa = new Google2FA();
        $users = User::where(function ($q) {
            $q->where('two_factor_enabled', false)->orWhereNull('google2fa_secret');
        })->get();

        $count = 0;
        foreach ($users as $user) {
            $plainSecret = $google2fa->generateSecretKey();
            $user->update([
                'google2fa_secret' => Crypt::encryptString($plainSecret),
                'two_factor_enabled' => true,
                'two_factor_enabled_at' => now(),
                'two_factor_enabled_by' => auth()->id(),
            ]);
            $count++;
        }

        return redirect()->back()->with('success', "Google Authenticator 2FA enabled for {$count} user(s).");
    }

    public function disableAll()
    {
        $this->ensureTrueSuperAdmin();

        $count = User::where('two_factor_enabled', true)->update([
            'google2fa_secret' => null,
            'two_factor_enabled' => false,
            'two_factor_enabled_at' => null,
            'two_factor_enabled_by' => null,
        ]);

        return redirect()->back()->with('success', "Google Authenticator 2FA disabled for {$count} user(s).");
    }
}
