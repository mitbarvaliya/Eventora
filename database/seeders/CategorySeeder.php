<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Royal Indian Wedding', 'Weddings', 'Grand mandaps, mehendi and receptions planned with royal detail.', 'images/cat-wedding.jpg', '#9b2c4f'],
            ['Birthday & Party', 'Birthday Parties', 'Cake, décor, music and entertainment for every age.', 'images/cat-birthday.jpg', '#d97706'],
            ['Corporate Gathering', 'Corporate Events', 'Conferences, launches and team offsites that mean business.', 'images/cat-corporate.jpg', '#1e3a5f'],
            ['Festival Celebration', 'Festivals', 'Diwali, Holi, Eid and Navratri celebrations at scale.', 'images/cat-festival.jpg', '#b45309'],
            ['Baby Shower', 'Baby Showers', 'Sweet, stylish and intimate welcome-for-baby celebrations.', 'images/cat-baby-shower.jpg', '#be6b8b'],
            ['Anniversary', 'Anniversaries', 'Romantic setups for the milestone moments you cherish.', 'images/cat-anniversary.jpg', '#7c3aed'],
            ['Concert & Stage', 'Concerts & Stage', 'Stage design, sound, lighting and crowd management.', 'images/cat-concert.jpg', '#0f766e'],
            ['Graduation Party', 'Graduations', 'Celebrate the next chapter with family and friends.', 'images/cat-graduation.jpg', '#2563eb'],
        ];

        foreach ($categories as $index => [$name, $display, $description, $image, $color]) {
            Category::firstOrCreate(
                ['slug' => Str::slug($display)],
                [
                    'name' => $display,
                    'short_description' => $description,
                    'description' => $description.' Our team takes care of venue selection, décor, vendors, guest experience and on-the-day coordination.',
                    'image' => $image,
                    'color' => $color,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
