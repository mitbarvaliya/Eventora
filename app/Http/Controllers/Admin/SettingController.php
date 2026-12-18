<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageUploader;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::where('group', '!=', 'home_video')
            ->orderBy('group')->orderBy('id')->get()->groupBy('group');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $uploader = app(ImageUploader::class);

        foreach (SiteSetting::where('group', '!=', 'home_video')->get() as $setting) {
            if ($setting->type === 'image' && $request->hasFile('settings.'.$setting->key)) {
                $setting->value = $uploader->upload(
                    $request->file('settings.'.$setting->key),
                    'settings',
                    $setting->value
                );
                $setting->save();
                continue;
            }

            if ($request->has('settings.'.$setting->key)) {
                $setting->value = (string) $request->input('settings.'.$setting->key);
                $setting->save();
            }
        }

        SiteSetting::forgetCache();

        return back()->with('success', 'Website settings saved successfully.');
    }
}
