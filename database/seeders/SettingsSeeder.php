<?php

namespace Database\Seeders;

use App\Models\Settings;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'phone' => null,
            'since_year' => '1994',
            'background_image' => null,
            'home_welcome_background_image' => null,
            'home_sliders_background_image' => null,
            'home_about_background_image' => null,
            'home_takara_background_image' => null,
            'about_page_background_image' => null,
            'takara_project_file' => null,
            'company_profile_file' => null,
        ];

        foreach ($defaults as $key => $value) {
            Settings::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
