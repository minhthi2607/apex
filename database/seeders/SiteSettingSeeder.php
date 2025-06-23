<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        SiteSetting::updateOrCreate(
            ['key' => 'login_welcome_text'],
            ['value' => 'Welcome to APEX GROUP']
        );
    }
}
