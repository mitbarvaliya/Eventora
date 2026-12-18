<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            ['Essential', 'A beautifully simple start', 'Perfect for intimate celebrations where the essentials matter most.', ['Venue selection support', 'Basic décor & flower arrangements', 'Vendor coordination', 'Event day coordinator'], 75000, false],
            ['Signature', 'Our most loved package', 'A complete planning experience with creative touches and a dedicated team.', ['Everything in Essential', 'Custom theme & mood board', 'Photo booth & entertainment', 'Guest welcome desk', 'Dedicated planning manager'], 185000, true],
            ['Grand Celebration', 'For bigger, bolder moments', 'Full-scale design and production for weddings and large gatherings.', ['Everything in Signature', 'Stage, sound & lighting production', 'Menu curation & tastings', 'Live music or DJ', 'On-site crew of 8'], 425000, false],
            ['Destination Elite', ' celebrations beyond the city', 'End-to-end destination planning with travel, stay and guest hospitality.', ['Everything in Grand', 'Travel & accommodation desk', 'Local permit coordination', 'Welcome kits for guests', 'Multi-day run-of-show'], 850000, false],
        ];

        foreach ($packages as $index => [$name, $tagline, $description, $features, $price, $popular]) {
            Package::firstOrCreate(
                ['name' => $name],
                [
                    'tagline' => $tagline,
                    'description' => $description,
                    'features' => $features,
                    'price' => $price,
                    'image' => 'images/event-'.($index + 1).'.jpg',
                    'is_popular' => $popular,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
