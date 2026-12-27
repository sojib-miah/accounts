<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'currency' => 'BDT',
            ]
        );

        return view('BackEnd.Setting.setting', compact('setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|max:2048',
            'favaicon' => 'nullable|image|max:1024',
            'currency' => 'required|in:BDT,USD',
            'footer_text' => 'nullable|string',
        ]);

        $setting = Setting::firstOrCreate(
            ['user_id' => Auth::id()],
            ['currency' => 'BDT']
        );

        $uploadPath = public_path('uploads/settings');

        // Create directory if not exists
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $logo = $setting->logo;
        $favicon = $setting->favaicon;

        // Logo Upload
        if ($request->hasFile('logo')) {

            $newLogo = time() . '_logo.' .
                $request->file('logo')->extension();

            $request->file('logo')->move($uploadPath, $newLogo);

            // Delete previous logo
            if ($setting->logo && file_exists($uploadPath . '/' . $setting->logo)) {
                unlink($uploadPath . '/' . $setting->logo);
            }

            $logo = $newLogo;
        }

        // Favicon Upload
        if ($request->hasFile('favaicon')) {

            $newFavicon = time() . '_favicon.' .
                $request->file('favaicon')->extension();

            $request->file('favaicon')->move($uploadPath, $newFavicon);

            // Delete previous favicon
            if ($setting->favaicon && file_exists($uploadPath . '/' . $setting->favaicon)) {
                unlink($uploadPath . '/' . $setting->favaicon);
            }

            $favicon = $newFavicon;
        }

        $setting->update([
            'logo' => $logo,
            'favaicon' => $favicon,
            'currency' => $request->currency,
            'footer_text' => $request->footer_text,
        ]);

        return back()->with(
            'success',
            'Settings Saved Successfully'
        );
    }
}
