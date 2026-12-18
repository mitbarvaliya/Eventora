<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeVideoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_the_demo_video(): void
    {
        $this->seed(SiteSettingSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('/storage/uploads/videos/indian-wedding-demo.mp4', false);
        $response->assertSee('hero-video', false);
        $response->assertDontSee('hero-slide', false);
        $response->assertSeeText('Weddings, captured beautifully');
    }

    public function test_home_page_hides_the_video_when_disabled(): void
    {
        $this->seed(SiteSettingSeeder::class);
        SiteSetting::where('key', 'home_video_enabled')->update(['value' => '0']);
        SiteSetting::forgetCache();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('/storage/uploads/videos/indian-wedding-demo.mp4', false);
        $response->assertDontSee('hero-video', false);
    }
}
