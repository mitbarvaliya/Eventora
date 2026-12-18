<?php

namespace Database\Seeders;

use App\Models\Inquiry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InquirySeeder extends Seeder
{
    public function run(): void
    {
        $inquiries = [
            ['Anjali Desai', 'anjali.desai@example.com', '98200 11111', 'Wedding', '2027-03-12', 350, 'Mumbai', 'Looking for a full wedding planning package for a Mumbai venue.', 'contacted'],
            ['Manish Gupta', 'manish.gupta@example.com', '98111 22222', 'Corporate Event', '2027-04-02', 200, 'Delhi NCR', 'We need an annual dealer meet with stage and AV production.', 'new'],
            ['Farah Khan', 'farah.khan@example.com', '98000 33333', 'Birthday Party', '2027-02-08', 80, 'Bengaluru', 'Surprise birthday dinner for my husband, with live music.', 'confirmed'],
            ['Suresh Nair', 'suresh.nair@example.com', '97900 44444', 'Festival', '2027-11-05', 500, 'Kochi', 'Community Diwali celebration with cultural programmes.', 'new'],
            ['Deepa Rao', 'deepa.rao@example.com', '97880 55555', 'Baby Shower', '2027-05-19', 60, 'Hyderabad', 'A soft pastel theme shower with a dessert table.', 'cancelled'],
        ];

        foreach ($inquiries as [$name, $email, $phone, $type, $date, $guests, $city, $message, $status]) {
            Inquiry::firstOrCreate(
                ['email' => $email, 'event_type' => $type],
                [
                    'reference' => 'UTS-'.strtoupper(Str::random(7)),
                    'name' => $name,
                    'phone' => $phone,
                    'event_type' => $type,
                    'event_date' => $date,
                    'guests' => $guests,
                    'city' => $city,
                    'message' => $message,
                    'status' => $status,
                ]
            );
        }
    }
}
