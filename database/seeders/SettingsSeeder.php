<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'site_name' => 'Wanderlust',
            'site_tagline' => 'Inspiring journeys and honest travel guides',
            'contact_email' => 'hello@wanderlust.com',
            'contact_phone' => '+880 1700 000000',
            'contact_address' => 'House 12, Road 5, Dhanmondi, Dhaka 1205, Bangladesh',
            'posts_per_page' => '8',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
