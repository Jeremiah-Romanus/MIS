<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BrandingSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandingSettingController extends Controller
{
    public function edit(): View
    {
        return view('dashboard.settings.branding', [
            'branding' => BrandingSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'muted_text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ], [
            'primary_color.regex' => 'Choose a valid primary HEX color.',
            'secondary_color.regex' => 'Choose a valid secondary HEX color.',
            'text_color.regex' => 'Choose a valid text HEX color.',
            'muted_text_color.regex' => 'Choose a valid muted text HEX color.',
        ]);

        BrandingSetting::current()->update([
            'primary_color' => strtolower($data['primary_color']),
            'secondary_color' => strtolower($data['secondary_color']),
            'text_color' => strtolower($data['text_color']),
            'muted_text_color' => strtolower($data['muted_text_color']),
        ]);

        return back()->with('success', 'System appearance updated successfully.');
    }
}
