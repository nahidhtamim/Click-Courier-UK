<?php

namespace App\Http\Controllers\Concerns;

use App\Mail\TwoFactorDisabled;
use App\Mail\TwoFactorEnabled;
use App\Support\QrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use PragmaRX\Google2FA\Google2FA;

/**
 * Two-factor setup shared by the driver and admin areas. The using controller
 * provides the route prefix, view prefix and the name shown in the app.
 */
trait ManagesTwoFactor
{
    abstract protected function twoFactorRoute(string $name): string;

    abstract protected function twoFactorView(string $name): string;

    abstract protected function twoFactorIssuer(): string;

    public function show(Request $request)
    {
        return view($this->twoFactorView('two-factor'), [
            'enabled' => $request->user()->hasTwoFactorEnabled(),
        ]);
    }

    public function enable(Request $request)
    {
        // Never replace a working secret: that would lock the user out.
        if ($request->user()->hasTwoFactorEnabled()) {
            return redirect()->route($this->twoFactorRoute('show'));
        }

        $request->user()->update(['two_factor_secret' => (new Google2FA())->generateSecretKey()]);

        return redirect()->route($this->twoFactorRoute('setup'));
    }

    public function setup(Request $request)
    {
        $user = $request->user();

        if (!$user->two_factor_secret || $user->hasTwoFactorEnabled()) {
            return redirect()->route($this->twoFactorRoute('show'));
        }

        $url = (new Google2FA())->getQRCodeUrl($this->twoFactorIssuer(), $user->email, $user->two_factor_secret);

        return view($this->twoFactorView('two-factor-setup'), [
            'secret' => $user->two_factor_secret,
            'qrCode' => QrCode::dataUri($url),
        ]);
    }

    public function confirm(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $user = $request->user();

        if (!$user->two_factor_secret || $user->hasTwoFactorEnabled()) {
            return redirect()->route($this->twoFactorRoute('show'));
        }

        if (!(new Google2FA())->verifyKey($user->two_factor_secret, $request->code)) {
            return redirect()->route($this->twoFactorRoute('setup'))
                ->withErrors(['code' => 'The code is invalid. Please try again.']);
        }

        $user->update(['two_factor_confirmed_at' => now()]);

        try {
            Mail::to($user->email)->send(new TwoFactorEnabled($user));
        } catch (\Exception $e) {
            // Don't block 2FA enable if email fails
        }

        return redirect()->route($this->twoFactorRoute('show'))
            ->with('success', 'Two-factor authentication enabled successfully.');
    }

    public function disable(Request $request)
    {
        $request->validate(['current_password' => 'required']);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The password is incorrect.']);
        }

        $user->update([
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
        ]);

        try {
            Mail::to($user->email)->send(new TwoFactorDisabled($user));
        } catch (\Exception $e) {
            // Don't block 2FA disable if email fails
        }

        return redirect()->route($this->twoFactorRoute('show'))
            ->with('success', 'Two-factor authentication has been disabled.');
    }
}
