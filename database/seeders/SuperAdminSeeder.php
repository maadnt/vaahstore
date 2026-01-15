<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Http\Request;
use WebReinvent\VaahCms\Http\Controllers\SetupController;
use WebReinvent\VaahCms\Models\LanguageString;

class SuperAdminSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = [
            'first_name' => 'WebReinvent',
            'last_name' => 'Team',
            'email' => 'we@webreinvent.com',
            'username' => 'we',
            'password' => 'WebReinvent@2025',
            'country_calling_code' => '+91',
            'phone' => 911111111,
        ];

        $setup  = new SetupController();

        $setup->storeAdmin(new Request($user));

        LanguageString::generateLangFiles();
    }
}
