<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group')->map(function ($group) {
            return $group->pluck('value', 'key');
        });

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Handle logo upload
        if ($request->hasFile('logo')) {
            $request->validate(['logo' => 'image|mimes:png,jpg,jpeg,svg,webp|max:2048']);

            // Delete old logo if exists
            $oldLogo = Setting::where('group', 'company')->where('key', 'logo')->first();
            if ($oldLogo && $oldLogo->value && Storage::disk('public')->exists($oldLogo->value)) {
                Storage::disk('public')->delete($oldLogo->value);
            }

            $path = $request->file('logo')->store('branding', 'public');
            Setting::updateOrCreate(
                ['group' => 'company', 'key' => 'logo'],
                ['value' => $path, 'type' => 'file']
            );
        }

        // Handle logo removal
        if ($request->input('remove_logo')) {
            $oldLogo = Setting::where('group', 'company')->where('key', 'logo')->first();
            if ($oldLogo && $oldLogo->value && Storage::disk('public')->exists($oldLogo->value)) {
                Storage::disk('public')->delete($oldLogo->value);
            }
            Setting::updateOrCreate(
                ['group' => 'company', 'key' => 'logo'],
                ['value' => '', 'type' => 'file']
            );
        }

        foreach ($request->input('settings', []) as $group => $keys) {
            foreach ($keys as $key => $value) {
                Setting::updateOrCreate(
                    ['group' => $group, 'key' => $key],
                    ['value' => $value]
                );
            }
        }

        Cache::forget('settings.all');

        return back()->with('success', 'Settings updated successfully.');
    }
}
