<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['Meera & Aditya', 'Bride & Groom', 'Jaipur', 'They planned our three-day wedding better than we could have imagined. Every ritual, every guest and every little detail was taken care of. Our families could just enjoy the celebration.', 5],
            ['Rahul Bansal', 'Birthday Host', 'Mumbai', 'The rooftop birthday party looked stunning. The fairy lights, the cake table and the live band were exactly what we asked for. Guests are still talking about it.', 5],
            ['Ananya Iyer', 'Corporate Event Lead', 'Bengaluru', 'Our leadership summit ran flawlessly. From registration to live streaming, the team was professional and always one step ahead of any issue.', 5],
            ['Sneha Parekh', 'Baby Shower Host', 'Pune', 'The baby shower was so warm and personal. Every small detail had our family name on it. It felt truly special.', 5],
            ['Vikram & Nisha', 'Anniversary Clients', 'Chennai', 'A quiet, beautiful anniversary dinner by the water. The violinist and the memory film brought tears to everyone\'s eyes.', 5],
            ['Kabir Sethi', 'Concert Organiser', 'Hyderabad', 'Sound, lighting and crowd flow were excellent. We sold out and had zero operational headaches. That says everything.', 5],
        ];

        foreach ($testimonials as $index => [$name, $designation, $city, $message, $rating]) {
            Testimonial::firstOrCreate(
                ['name' => $name, 'city' => $city],
                [
                    'designation' => $designation,
                    'message' => $message,
                    'rating' => $rating,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
