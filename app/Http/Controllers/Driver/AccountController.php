<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Mail\AccountDeleted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        $user = $request->user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The password is incorrect.']);
        }

        // Cancel active subscriptions
        $user->subscriptions()->where('status', 'active')->update(['status' => 'cancelled']);

        // Delete uploaded documents
        if ($user->driving_licence_front) {
            Storage::disk('local')->delete($user->driving_licence_front);
        }
        if ($user->driving_licence_back) {
            Storage::disk('local')->delete($user->driving_licence_back);
        }
        if ($user->insurance_document) {
            Storage::disk('local')->delete($user->insurance_document);
        }

        // Clean up driver directory
        Storage::disk('local')->deleteDirectory("drivers/{$user->id}");

        // Capture details before deletion for email
        $userName = $user->first_name;
        $userEmail = $user->email;

        Auth::logout();
        $user->delete();

        try {
            Mail::to($userEmail)->send(new AccountDeleted($userName, $userEmail));
        } catch (\Exception $e) {
            // Don't block deletion if email fails
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Your account has been permanently deleted.');
    }
}
