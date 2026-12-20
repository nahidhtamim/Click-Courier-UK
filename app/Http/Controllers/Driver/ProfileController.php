<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        return view('driver.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:50',
        ]);

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function document(Request $request, string $document)
    {
        $path = in_array($document, ['driving_licence_front', 'driving_licence_back', 'insurance_document'], true)
            ? $request->user()->$document
            : null;

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    public function updateDocuments(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'driving_licence_front' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'driving_licence_back' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'insurance_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $fields = ['driving_licence_front', 'driving_licence_back', 'insurance_document'];
        $uploaded = 0;
        $userDir = "drivers/{$user->id}";

        foreach ($fields as $field) {
            if ($request->hasFile($field)) {
                // Delete old file if exists
                if ($user->$field && Storage::disk('local')->exists($user->$field)) {
                    Storage::disk('local')->delete($user->$field);
                }

                $extension = $request->file($field)->extension();
                $newPath = "{$userDir}/{$field}.{$extension}";
                $request->file($field)->storeAs($userDir, "{$field}.{$extension}", 'local');
                $user->$field = $newPath;
                $uploaded++;
            }
        }

        if ($uploaded > 0) {
            // Reset verification since documents changed
            $user->documents_verified = false;
            $user->documents_verified_at = null;
            $user->save();

            return back()->with('success', "{$uploaded} document(s) re-uploaded successfully. Your documents will be reviewed by our team.");
        }

        return back()->with('error', 'Please select at least one document to upload.');
    }
}
