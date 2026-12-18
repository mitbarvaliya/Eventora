<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['site_name', 'Eventora', 'general', 'Website name', 'text'],
            ['site_logo', 'images/Eventora_Calendar_Star_Logo.png', 'general', 'Website logo', 'image'],
            ['tagline', 'Celebrate Every Moment', 'general', 'Tagline', 'text'],
            ['site_description', 'India\'s trusted partner for weddings, birthdays, corporate gatherings and every celebration in between.', 'general', 'Meta description', 'textarea'],
            ['phone', '+91 98765 43210', 'contact', 'Phone number', 'text'],
            ['alt_phone', '+91 22 4567 8900', 'contact', 'Alternate phone', 'text'],
            ['email', 'hello@utsavevents.in', 'contact', 'Email address', 'text'],
            ['address', '306, Celebration House, Linking Road, Bandra West, Mumbai 400050, Maharashtra, India', 'contact', 'Office address', 'textarea'],
            ['office_hours', 'Monday - Saturday: 10:00 AM - 7:00 PM', 'contact', 'Office hours', 'text'],
            ['whatsapp', '919876543210', 'social', 'WhatsApp number', 'text'],
            ['facebook', 'https://facebook.com', 'social', 'Facebook URL', 'text'],
            ['instagram', 'https://instagram.com', 'social', 'Instagram URL', 'text'],
            ['youtube', 'https://youtube.com', 'social', 'YouTube URL', 'text'],
            ['linkedin', 'https://linkedin.com', 'social', 'LinkedIn URL', 'text'],
            ['hero_title', 'Your Celebration,', 'hero', 'Hero title line 1', 'text'],
            ['hero_highlight', 'Beautifully Planned', 'hero', 'Hero highlighted text', 'text'],
            ['hero_subtitle', 'From intimate gatherings to grand Indian weddings, we design celebrations your guests will talk about for years.', 'hero', 'Hero description', 'textarea'],
            ['hero_image', 'images/hero-wedding.jpg', 'hero', 'Hero background image', 'image'],
            ['primary_button', 'Explore Events', 'hero', 'Primary button text', 'text'],
            ['primary_link', '/events', 'hero', 'Primary button link', 'text'],
            ['secondary_button', 'Plan My Event', 'hero', 'Secondary button text', 'text'],
            ['secondary_link', '/contact', 'hero', 'Secondary button link', 'text'],
            ['about_title', 'We turn moments into memories', 'about', 'About title', 'text'],
            ['about_text', 'With over 12 years of experience and 1,200+ celebrations across India, Eventora brings together creative design, trusted vendors and flawless execution. From the first sketch to the final farewell, our team handles every detail so you can enjoy your day.', 'about', 'About description', 'textarea'],
            ['about_image', 'images/gallery-4.jpg', 'about', 'About image', 'image'],
            ['stat_experience', '12+', 'about', 'Years of experience', 'text'],
            ['stat_events', '1200+', 'about', 'Events completed', 'text'],
            ['stat_clients', '980+', 'about', 'Happy clients', 'text'],
            ['stat_cities', '24', 'about', 'Cities covered', 'text'],
            ['cta_title', 'Let us plan something unforgettable', 'general', 'Call to action title', 'text'],
            ['cta_text', 'Tell us your idea and our team will get back to you within 24 hours with a custom plan.', 'general', 'Call to action text', 'textarea'],
            ['home_video_enabled', '1', 'home_video', 'Show video on homepage', 'text'],
            ['home_video_title', 'Weddings, captured beautifully', 'home_video', 'Video title', 'text'],
            ['home_video_description', 'A short glimpse of the colours, rituals and joy we love to create. Tell us your story and we will plan a celebration that feels completely yours.', 'home_video', 'Video description', 'textarea'],
            ['home_video_url', 'https://videos.pexels.com/video-files/29766213/12791763_1280_720_25fps.mp4', 'home_video', 'Video URL', 'text'],
            ['home_video_upload', 'uploads/videos/indian-wedding-demo.mp4', 'home_video', 'Uploaded video', 'text'],
            ['home_video_poster', 'images/hero-wedding.jpg', 'home_video', 'Video poster image', 'image'],
            ['home_video_credit', 'Demo footage: Pexels / viresh studio', 'home_video', 'Video credit', 'text'],
            ['copyright', '© 2026 Eventora. All rights reserved.', 'general', 'Copyright text', 'text'],
        ];

        foreach ($settings as [$key, $value, $group, $label, $type]) {
            SiteSetting::firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group, 'label' => $label, 'type' => $type]
            );
        }

        SiteSetting::forgetCache();
    }
}
