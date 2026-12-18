<?php

namespace Tests\Feature;

use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_recommends_a_package_for_a_budget_query_with_typos(): void
    {
        Package::create([
            'name' => 'Essential',
            'tagline' => 'A beautifully simple start.',
            'price' => 75000,
            'is_active' => true,
        ]);
        Package::create([
            'name' => 'Signature',
            'price' => 185000,
            'is_active' => true,
        ]);

        $response = $this->postJson(route('chat.ask'), [
            'message' => 'i orgenise the birthday party and budget is 100000 so which packege is best',
        ]);

        $response->assertOk();
        $this->assertStringContainsString('Essential package at ₹75,000', $response->json('answer'));
        $this->assertStringContainsString('birthday party', $response->json('answer'));
    }

    public function test_it_responds_friendly_to_thanks_and_declines(): void
    {
        $thanks = $this->postJson(route('chat.ask'), ['message' => 'thank you']);
        $decline = $this->postJson(route('chat.ask'), ['message' => 'no thanks']);

        $thanks->assertOk();
        $decline->assertOk();
        $this->assertStringContainsString("You're welcome", $thanks->json('answer'));
        $this->assertStringContainsString('No problem at all', $decline->json('answer'));
    }

    public function test_it_welcomes_greetings(): void
    {
        $response = $this->postJson(route('chat.ask'), ['message' => 'hello']);

        $response->assertOk();
        $this->assertStringContainsString('Welcome to Eventora', $response->json('answer'));
    }

    public function test_unknown_messages_get_a_friendly_answer(): void
    {
        $response = $this->postJson(route('chat.ask'), ['message' => 'whatever']);

        $response->assertOk();
        $this->assertStringContainsString('Happy to help', $response->json('answer'));
    }
}
