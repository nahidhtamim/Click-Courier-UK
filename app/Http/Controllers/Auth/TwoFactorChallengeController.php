<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorChallengeController extends Controller
{
    public function show()
    {
        if (!session('2fa:user_id')) {
            return redirect()->route('login');
        }

        $isAdmin = session('2fa:is_admin', false);
        return view('auth.two-factor-challenge', compact('isAdmin'));
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $userId = session('2fa:user_id');
        $isAdmin = session('2fa:is_admin', false);

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::findOrFail($userId);
        $google2fa = new Google2FA();

        if (!$google2fa->verifyKey($user->two_factor_secret, $request->code)) {
            return back()->withErrors(['code' => 'Invalid authentication code. Please try again.']);
        }

        // Clear 2FA session data and log user in
        session()->forget(['2fa:user_id', '2fa:is_admin']);
        \Illuminate\Support\Facades\Auth::login($user, session('2fa:remember', false));
        session()->forget('2fa:remember');

        if ($isAdmin) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('dashboard');
    }
}
