<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;

class ContactSubmissionController extends Controller
{
    public function index()
    {
        $submissions = ContactSubmission::latest()->paginate(15);
        return view('admin.contacts.index', compact('submissions'));
    }

    public function show(ContactSubmission $submission)
    {
        $submission->update(['is_read' => true]);
        return view('admin.contacts.show', compact('submission'));
    }

    public function destroy(ContactSubmission $submission)
    {
        $submission->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Contact submission deleted.');
    }
}
