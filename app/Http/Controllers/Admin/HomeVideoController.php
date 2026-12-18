<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeVideoController extends Controller
{
    public function index()
    {
        return view('admin.home-video.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'home_video_enabled' => 'nullable|boolean',
            'home_video_title' => 'nullable|string|max:150',
            'home_video_description' => 'nullable|string|max:500',
            'home_video_url' => 'nullable|url|max:500',
            'home_video_credit' => 'nullable|string|max:150',
            'home_video_file' => 'nullable|file|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200',
            'home_video_poster_file' => 'nullable|image|max:5120',
            'remove_home_video_upload' => 'nullable|boolean',
        ]);

        $uploader = app(ImageUploader::class);

        $values = [
            'home_video_enabled' => $request->boolean('home_video_enabled') ? '1' : '0',
            'home_video_title' => (string) $request->input('home_video_title', ''),
            'home_video_description' => (string) $request->input('home_video_description', ''),
            'home_video_url' => (string) $request->input('home_video_url', ''),
            'home_video_credit' => (string) $request->input('home_video_credit', ''),
            'home_video_poster' => (string) setting('home_video_poster'),
        ];

        if ($request->boolean('remove_home_video_upload')) {
            $oldUpload = setting('home_video_upload');

            if ($oldUpload && str_starts_with($oldUpload, 'uploads/')) {
                Storage::disk('public')->delete($oldUpload);
            }

            $values['home_video_upload'] = '';
        }

        if ($request->hasFile('home_video_file')) {
            $values['home_video_upload'] = $uploader->upload(
                $request->file('home_video_file'),
                'videos',
                setting('home_video_upload')
            );
        }

        if ($request->hasFile('home_video_poster_file')) {
            $values['home_video_poster'] = $uploader->upload(
                $request->file('home_video_poster_file'),
                'settings',
                setting('home_video_poster')
            );
        }

        $meta = [
            'home_video_enabled' => ['Show video on homepage', 'text'],
            'home_video_title' => ['Video title', 'text'],
            'home_video_description' => ['Video description', 'textarea'],
            'home_video_url' => ['Video URL', 'text'],
            'home_video_upload' => ['Uploaded video', 'text'],
            'home_video_poster' => ['Video poster image', 'image'],
            'home_video_credit' => ['Video credit', 'text'],
        ];

        foreach ($values as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'group' => 'home_video',
                    'label' => $meta[$key][0],
                    'type' => $meta[$key][1],
                ]
            );
        }

        SiteSetting::forgetCache();

        return back()->with('success', 'Homepage video updated successfully.');
    }
}
