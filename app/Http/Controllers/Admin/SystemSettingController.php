<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SystemSettingController extends Controller
{
    /**
     * Display the System Settings edit page.
     */
    public function index(): View
    {
        $setting = Setting::first() ?? new Setting([
            'hospital_name' => 'Bharda Hospital',
            'tagline' => 'Medical System',
            'hospital_email' => 'contact@bhardahospital.com',
            'hospital_phone' => '+91 98250 11111',
            'hospital_address' => 'Pipaliya Nagar, State Highway 31, Keshod, Junagadh - 362220, Gujarat',
            'primary_color' => '#10b981',
            'secondary_color' => '#0f172a',
            'accent_color' => '#0d9488',
            'theme_preset' => 'emerald',
            'tax_percentage' => 18.00,
            'currency_symbol' => '₹',
            'currency_code' => 'INR',
            'timezone' => 'Asia/Kolkata',
        ]);

        return view('admin.settings.index', compact('setting'));
    }

    /**
     * Update system settings in the database.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'hospital_email' => 'nullable|email|max:255',
            'hospital_phone' => 'nullable|string|max:50',
            'hospital_address' => 'nullable|string',
            'logo' => 'nullable|file|max:10240',
            'remove_logo' => 'nullable|boolean',
            'primary_color' => 'required|string|max:20',
            'secondary_color' => 'required|string|max:20',
            'accent_color' => 'required|string|max:20',
            'theme_preset' => 'nullable|string|max:50',
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'currency_symbol' => 'required|string|max:10',
            'currency_code' => 'required|string|max:10',
            'timezone' => 'required|string|max:50',
        ], [
            'logo.uploaded' => 'The logo failed to upload. Please ensure the file size is under 10MB.',
            'logo.max' => 'The logo size must not exceed 10MB.',
        ]);

        $setting = Setting::first() ?? new Setting(['id' => 1]);

        if ($request->boolean('remove_logo')) {
            if ($setting->logo_path && Storage::disk('public')->exists($setting->logo_path)) {
                Storage::disk('public')->delete($setting->logo_path);
            }
            $setting->logo_path = null;
        }

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            if ($file->isValid()) {
                $ext = strtolower($file->getClientOriginalExtension());
                $allowedExts = ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp', 'jfif'];
                if (!in_array($ext, $allowedExts)) {
                    return back()->withInput()->withErrors(['logo' => 'The logo must be an image file of type: png, jpg, jpeg, gif, svg, webp.']);
                }

                try {
                    if ($setting->logo_path && Storage::disk('public')->exists($setting->logo_path)) {
                        Storage::disk('public')->delete($setting->logo_path);
                    }
                    Storage::disk('public')->makeDirectory('logos');
                    $path = $file->store('logos', 'public');
                    $setting->logo_path = $path;
                } catch (\Throwable $e) {
                    return back()->withInput()->withErrors(['logo' => 'Failed to save uploaded logo file: ' . $e->getMessage()]);
                }
            } else {
                return back()->withInput()->withErrors(['logo' => 'The logo failed to upload. The uploaded file is invalid or exceeded upload limits.']);
            }
        }

        $setting->fill([
            'hospital_name' => $validated['hospital_name'],
            'tagline' => $validated['tagline'] ?? 'Medical System',
            'hospital_email' => $validated['hospital_email'] ?? 'contact@bhardahospital.com',
            'hospital_phone' => $validated['hospital_phone'] ?? '+91 98250 11111',
            'hospital_address' => $validated['hospital_address'] ?? '',
            'primary_color' => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
            'accent_color' => $validated['accent_color'],
            'theme_preset' => $validated['theme_preset'] ?? 'emerald',
            'tax_percentage' => $validated['tax_percentage'],
            'currency_symbol' => $validated['currency_symbol'],
            'currency_code' => $validated['currency_code'],
            'timezone' => $validated['timezone'],
        ]);

        $setting->save();

        return redirect()->route('admin.settings.index')->with('success', 'System branding and hospital settings updated successfully!');
    }

    /**
     * Download a local backup copy of the SQLite database.
     */
    public function downloadDatabaseBackup()
    {
        $dbPath = config('database.connections.sqlite.database');
        if (!file_exists($dbPath)) {
            return back()->with('error', 'Local SQLite database file not found.');
        }

        $filename = 'HMS_Database_Backup_' . now()->format('Y-m-d_H-i') . '.sqlite';
        return response()->download($dbPath, $filename);
    }
}
