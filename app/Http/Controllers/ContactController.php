<?php

namespace App\Http\Controllers;

use App\Mail\ContactAdminNotification;
use App\Mail\ContactConfirmation;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'nullable|string|max:5000',
        ]);

        $submission = ContactSubmission::create($validated);

        try {
            Mail::to($submission->email)->send(new ContactConfirmation($submission));
        } catch (\Exception $e) {
            // Don't block submission if email fails
        }

        try {
            $adminEmail = setting('company.email', 'info@clickcourier.co.uk');
            Mail::to($adminEmail)->send(new ContactAdminNotification($submission));
        } catch (\Exception $e) {
            // Don't block submission if email fails
        }

        return back()->with('success', 'Thank you for your message! We will get back to you within 24 hours.');
    }
}
