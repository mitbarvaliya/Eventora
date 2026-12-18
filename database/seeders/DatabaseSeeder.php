<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            SiteSettingSeeder::class,
            CategorySeeder::class,
            SliderSeeder::class,
            EventSeeder::class,
            PackageSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
            InquirySeeder::class,
        ]);
    }
}
