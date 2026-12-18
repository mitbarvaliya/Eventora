<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function ask(Request $request): JsonResponse
    {
        $message = strtolower($request->string('message')->toString());

        if ($message === '') {
            return response()->json(['answer' => 'Please type a question so I can help.' ]);
        }

        if (preg_match('/\b(no thanks|no thank you|no need|not now|nope)\b/i', $message)) {
            return response()->json(['answer' => "No problem at all. I'm here whenever you need help with packages, dates or bookings. Have a lovely day!"]);
        }

        if (preg_match('/\b(thank you|thanks|thank|thanx|thnk you|dhanyavaad)\b/i', $message)) {
            return response()->json(['answer' => "You're welcome! Glad I could help. If you'd like, I can also check availability, suggest a package or help you start a booking."]);
        }

        if (preg_match('/^(hi|hello|hey|namaste|good morning|good afternoon|good evening)\b/i', $message)) {
            return response()->json(['answer' => 'Welcome to Eventora! I can help with packages, availability, bookings and more. What are you planning?']);
        }

        if (preg_match('/\b(budget|budet|packeges?|packages?|birthday|bday|celebration)\b/i', $message)) {
            return response()->json(['answer' => $this->packageAdvice($message)]);
        }

        $rules = [
            ['price', 'Our packages start from ₹50,000. Use the event customizer for a live estimate based on guests, theme, menu and decor.'],
            ['cost', 'Our packages start from ₹50,000. Use the event customizer for a live estimate based on guests, theme, menu and decor.'],
            ['avail', 'Check the Availability Calendar for open dates, or tell me your preferred date and I will guide you.'],
            ['date', 'Check the Availability Calendar for open dates, or tell me your preferred date and I will guide you.'],
            ['book', 'You can start a booking from the Plan My Event button and track everything later in your client portal.'],
            ['portal', 'Your client portal link is shown after booking and also stored on your booking confirmation page.'],
            ['gallery', 'Browse recent work in the Gallery page, or submit a review if you have celebrated with us.'],
            ['contact', 'Call us at '.setting('phone').' or email '.setting('email').'. You can also use the Contact page.'],
            ['phone', 'Call us at '.setting('phone').' or email '.setting('email').'. You can also use the Contact page.'],
            ['vendor', 'We coordinate venues, caterers, decorators and photographers through our vendor management workflow.'],
            ['cancel', 'Cancellation and refund requests are handled by the Eventora team through your client portal messages.'],
            ['review', 'You can submit a verified review from the Reviews page. Approved reviews appear publicly.'],
            ['blog', 'Read planning ideas and checklists on our Blog page.'],
        ];

        foreach ($rules as [$keyword, $answer]) {
            if (str_contains($message, $keyword)) {
                return response()->json(['answer' => $answer]);
            }
        }

        return response()->json([
            'answer' => 'Happy to help! I can guide you through packages and pricing, check availability, start a booking, explain the client portal, coordinate vendors, share reviews or blog ideas, and give you our contact details. What would you like to explore?',
        ]);
    }

    private function packageAdvice(string $message): string
    {
        $packages = Package::active()->orderBy('price')->get(['id', 'name', 'price', 'tagline']);

        if ($packages->isEmpty()) {
            return 'Our packages are being updated right now. Call us at '.setting('phone').' and we will recommend the best fit for your event.';
        }

        $eventType = str_contains($message, 'birthday') || str_contains($message, 'bday') ? 'birthday party' : 'event';
        $budget = $this->extractBudget($message);

        if ($budget > 0) {
            $affordable = $packages->filter(fn ($package) => (float) $package->price <= $budget);
            $best = $affordable->isNotEmpty() ? $affordable->sortByDesc('price')->first() : $packages->first();
            $fit = $affordable->isNotEmpty() ? 'fits your budget' : 'is our closest starting option';

            $answer = "For a {$eventType} around ".money((string) $budget).", I recommend the {$best->name} package at ".money($best->price).", which {$fit}.";

            if ($best->tagline) {
                $answer .= ' '.$best->tagline.'.';
            }

            $alternatives = $packages
                ->reject(fn ($package) => $package->id === $best->id)
                ->filter(fn ($package) => (float) $package->price <= $budget)
                ->take(2)
                ->pluck('name')
                ->implode(', ');

            if ($alternatives) {
                $answer .= ' Other options under your budget: '.$alternatives.'.';
            }

            return $answer.' Use Plan My Event for an exact quote based on guests, theme, menu and decor.';
        }

        $summary = $packages->take(3)
            ->map(fn ($package) => $package->name.' ('.money($package->price).')')
            ->implode(', ');

        return "Our {$eventType} packages include {$summary}. Tell me your budget, guest count and preferred date, or use Plan My Event, and I will shortlist the best option.";
    }

    private function extractBudget(string $message): float
    {
        if (! preg_match('/(?:₹|rs\.?|inr)?\s*([0-9][0-9,\.]*)\s*(k|thousand|lakh|lakhs)?/i', $message, $matches)) {
            return 0.0;
        }

        $amount = (float) str_replace(',', '', $matches[1]);
        $unit = strtolower($matches[2] ?? '');

        if ($unit === 'k' || $unit === 'thousand') {
            $amount *= 1000;
        }

        if (str_starts_with($unit, 'lakh')) {
            $amount *= 100000;
        }

        return $amount;
    }
}
