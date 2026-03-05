<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TwoFactorDisabled;
use App\Mail\TwoFactorEnabled;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        return view('admin.two-factor', [
            'enabled' => $user->hasTwoFactorEnabled(),
        ]);
    }

    public function enable(Request $request)
    {
        $user = $request->user();
        $google2fa = new Google2FA();

        $secret = $google2fa->generateSecretKey();
        $user->update(['two_factor_secret' => $secret]);

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            'Click Courier UK Admin',
            $user->email,
            $secret
        );

        return view('admin.two-factor-setup', [
            'secret' => $secret,
            'qrCodeUrl' => $qrCodeUrl,
        ]);
    }

    public function confirm(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $user = $request->user();
        $google2fa = new Google2FA();

        if (!$google2fa->verifyKey($user->two_factor_secret, $request->code)) {
            return back()->withErrors(['code' => 'The code is invalid. Please try again.']);
        }

        $user->update(['two_factor_confirmed_at' => now()]);

        try {
            Mail::to($user->email)->send(new TwoFactorEnabled($user));
        } catch (\Exception $e) {
            // Don't block 2FA enable if email fails
        }

        return redirect()->route('admin.two-factor.show')->with('success', 'Two-factor authentication enabled successfully.');
    }

    public function disable(Request $request)
    {
        $request->validate(['current_password' => 'required']);

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $request->user()->password)) {
            return back()->withErrors(['current_password' => 'The password is incorrect.']);
        }

        $request->user()->update([
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
        ]);

        try {
            Mail::to($request->user()->email)->send(new TwoFactorDisabled($request->user()));
        } catch (\Exception $e) {
            // Don't block 2FA disable if email fails
        }

        return redirect()->route('admin.two-factor.show')->with('success', 'Two-factor authentication has been disabled.');
    }
}
