<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('is_admin', false)
            ->where(function ($q) {
                $q->whereNotNull('driving_licence_front')
                  ->orWhereNotNull('driving_licence_back')
                  ->orWhereNotNull('insurance_document');
            });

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
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $drivers = $query->orderBy('first_name')->paginate(20);

        return view('admin.documents.index', compact('drivers'));
    }

    public function exportZip(Request $request)
    {
        $query = User::where('is_admin', false)
            ->where(function ($q) {
                $q->whereNotNull('driving_licence_front')
                  ->orWhereNotNull('driving_licence_back')
                  ->orWhereNotNull('insurance_document');
            });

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
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $drivers = $query->orderBy('first_name')->get();

        if ($drivers->isEmpty()) {
            return back()->with('error', 'No documents found to export.');
        }

        $zipFileName = 'driver-documents-' . now()->format('Y-m-d-His') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);

        // Ensure temp directory exists
        if (!is_dir(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'Could not create ZIP file.');
        }

        $documentFields = [
            'driving_licence_front' => 'Driving-Licence-Front',
            'driving_licence_back' => 'Driving-Licence-Back',
            'insurance_document' => 'Insurance-Document',
        ];

        $addedFiles = false;

        foreach ($drivers as $driver) {
            $folderName = "{$driver->first_name}_{$driver->last_name}_{$driver->id}";

            foreach ($documentFields as $field => $label) {
                if ($driver->$field && Storage::disk('local')->exists($driver->$field)) {
                    $extension = pathinfo($driver->$field, PATHINFO_EXTENSION);
                    $zip->addFile(
                        Storage::disk('local')->path($driver->$field),
                        "{$folderName}/{$label}.{$extension}"
                    );
                    $addedFiles = true;
                }
            }
        }

        $zip->close();

        if (!$addedFiles) {
            @unlink($zipPath);
            return back()->with('error', 'No document files found on disk.');
        }

        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }
}
