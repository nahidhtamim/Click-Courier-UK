<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\DriverApproved;
use App\Mail\DriverRejected;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('is_admin', false);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('verified')) {
            $query->where('documents_verified', $request->verified === 'yes');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $sortField = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');
        $allowedSorts = ['first_name', 'email', 'status', 'created_at', 'documents_verified'];
        if (!in_array($sortField, $allowedSorts)) {
            $sortField = 'created_at';
        }
        $query->orderBy($sortField, $sortDir === 'asc' ? 'asc' : 'desc');

        $drivers = $query->paginate(15);

        return view('admin.drivers.index', compact('drivers'));
    }

    public function show(User $user)
    {
        $user->load(['subscriptions.plan']);
        return view('admin.drivers.show', compact('user'));
    }

    public function approve(User $user)
    {
        $user->update([
            'status' => 'approved',
            'rejected_at' => null,
            'rejection_reason' => null,
        ]);

        try {
            Mail::to($user->email)->send(new DriverApproved($user));
        } catch (\Exception $e) {
            // Don't block approval if email fails
        }

        return back()->with('success', "Driver {$user->first_name} {$user->last_name} has been approved.");
    }

    public function reject(Request $request, User $user)
    {
        $validated = $request->validate(['reason' => 'nullable|string|max:1000']);
        $reason = $validated['reason'] ?? 'Your application did not meet our current requirements.';

        // Cancel active subscription and initiate Stripe refund
        $refundMessage = '';
        $driverRefundMessage = '';
        $activeSubscription = $user->activeSubscription;

        if ($activeSubscription) {
            $activeSubscription->update(['status' => 'cancelled']);

            // Attempt Stripe refund if there's a checkout session
            if ($activeSubscription->stripe_checkout_session_id && config('stripe.secret')) {
                try {
                    \Stripe\Stripe::setApiKey(config('stripe.secret'));
                    $session = \Stripe\Checkout\Session::retrieve($activeSubscription->stripe_checkout_session_id);

                    if ($session->payment_intent) {
                        \Stripe\Refund::create([
                            'payment_intent' => $session->payment_intent,
                        ]);
                        $activeSubscription->update(['stripe_payment_intent_id' => $session->payment_intent]);
                        $refundMessage = ' Stripe refund initiated.';
                        $driverRefundMessage = 'A refund to your original payment method has been initiated.';
                    }
                } catch (\Exception $e) {
                    $refundMessage = " Stripe refund failed: {$e->getMessage()}";
                }
            }
        }

        $user->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejection_reason' => $reason,
        ]);

        try {
            Mail::to($user->email)->send(new DriverRejected($user, $reason, $driverRefundMessage));
        } catch (\Exception $e) {
            // Don't block rejection if email fails
        }

        return back()->with('success', "Driver {$user->first_name} {$user->last_name} has been rejected. Subscription cancelled.{$refundMessage}");
    }

    public function verifyDocuments(User $user)
    {
        $user->update([
            'documents_verified' => true,
            'documents_verified_at' => now(),
        ]);
        return back()->with('success', 'Documents verified successfully.');
    }

    public function unverifyDocuments(User $user)
    {
        $user->update([
            'documents_verified' => false,
            'documents_verified_at' => null,
        ]);
        return back()->with('success', 'Document verification removed.');
    }

    public function viewDocument(User $user, string $document)
    {
        $allowedFields = ['driving_licence_front', 'driving_licence_back', 'insurance_document'];

        if (!in_array($document, $allowedFields) || !$user->$document) {
            abort(404);
        }

        $path = $user->$document;

        if (!Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return Storage::disk('local')->response($path);
    }

    public function export(Request $request): StreamedResponse
    {
        $query = User::where('is_admin', false);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('verified')) {
            $query->where('documents_verified', $request->verified === 'yes');
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $drivers = $query->latest()->get();

        return response()->streamDownload(function () use ($drivers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Status', 'Documents Verified', 'Licence Front', 'Licence Back', 'Insurance', 'Registered']);

            foreach ($drivers as $driver) {
                fputcsv($handle, [
                    $driver->id,
                    $driver->first_name,
                    $driver->last_name,
                    $driver->email,
                    $driver->phone ?? '',
                    $driver->status,
                    $driver->documents_verified ? 'Yes' : 'No',
                    $driver->driving_licence_front ? 'Uploaded' : 'Missing',
                    $driver->driving_licence_back ? 'Uploaded' : 'Missing',
                    $driver->insurance_document ? 'Uploaded' : 'Missing',
                    $driver->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, 'drivers-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
