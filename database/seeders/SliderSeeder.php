<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $sliders = [
            ['Royal Weddings, Perfectly Planned', 'Weddings', 'From the first mehendi to the final farewell, we craft weddings that feel like your story.', 'images/hero-wedding.jpg', 'View Weddings', '/events?category=weddings', 1],
            ['Parties Full of Joy', 'Birthdays & Celebrations', 'Cake, décor, music and every little surprise - handled by people who love what they do.', 'images/hero-party.jpg', 'Explore Parties', '/events?category=birthday-parties', 2],
            ['Events That Mean Business', 'Corporate', 'Conferences, product launches and offsites delivered with precision and style.', 'images/hero-corporate.jpg', 'See Corporate Events', '/events?category=corporate-events', 3],
        ];

        foreach ($sliders as [$title, $subtitle, $description, $image, $button, $link, $order]) {
            Slider::firstOrCreate(
                ['title' => $title],
                [
                    'subtitle' => $subtitle,
                    'description' => $description,
                    'image' => $image,
                    'button_text' => $button,
                    'button_link' => $link,
                    'is_active' => true,
                    'sort_order' => $order,
                ]
            );
        }
    }
}
