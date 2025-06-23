<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SiteSettingController extends Controller
{
    //
    public function index()
    {
        $settings = SiteSetting::all()->pluck('value', 'key');

        return Inertia::render('site-settings/Index', [
            'settings' => $settings,
        ]);
  
    }
    public function edit()
    {
        $text = SiteSetting::get('login_welcome_text', 'Welcome to APEX GROUP');

        return Inertia::render('admin/SiteSettings', [
            'loginWelcomeText' => $text,
        ]);
    }

   public function update(Request $request)
{
    foreach ($request->all() as $key => $value) {
        if (!in_array($key, ['_token'])) {
            SiteSetting::set($key, $value);
        }
    }

    return back()->with('success', 'Settings updated.');
}
}
