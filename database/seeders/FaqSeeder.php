<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['How early should I book my event?', 'For weddings and large celebrations we recommend booking 6-12 months in advance. Smaller parties can often be arranged in 3-4 weeks, depending on venue availability.'],
            ['Do you work outside Mumbai?', 'Yes. Our team plans events across India, including destination weddings in Jaipur, Udaipur, Goa and other popular locations. We also handle travel and stay coordination for guests.'],
            ['Can you work with my existing venue or vendors?', 'Absolutely. We can either coordinate with your chosen vendors or recommend trusted partners from our network. You stay in control either way.'],
            ['How is the price decided?', 'Pricing depends on guest count, venue, décor, entertainment and the number of days. After your enquiry we share a transparent, itemised proposal with no hidden charges.'],
            ['Do you provide decoration and catering?', 'Yes. We offer complete décor, theme design, menu curation and catering coordination as part of our packages, or as separate services if you prefer.'],
            ['Will someone be present on the event day?', 'A dedicated event manager and an on-site crew stay with you throughout the event to handle setup, timelines and any last-minute requests.'],
            ['Can I customise a package?', 'Every package is a starting point. We happily add, remove or upgrade services to match your vision and budget.'],
            ['What happens after I send an enquiry?', 'Our team calls you within 24 hours to understand your plans, then shares ideas, a rough budget and available dates. There is no obligation to book.'],
        ];

        foreach ($faqs as $index => [$question, $answer]) {
            Faq::firstOrCreate(
                ['question' => $question],
                ['answer' => $answer, 'is_active' => true, 'sort_order' => $index + 1]
            );
        }
    }
}
