<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\Subscription;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_drivers' => User::where('is_admin', false)->count(),
            'pending_approvals' => User::where('status', 'pending')->where('is_admin', false)->count(),
            'active_subscriptions' => Subscription::where('status', 'active')->count(),
            'total_revenue' => Subscription::where('status', 'active')->sum('amount_paid'),
        ];

        $recentDrivers = User::where('is_admin', false)->latest()->take(5)->get();
        $recentContacts = ContactSubmission::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentDrivers', 'recentContacts'));
    }
}
