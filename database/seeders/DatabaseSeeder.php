<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin user
        User::updateOrCreate(
            ['email' => 'admin@corporatesynergies.in'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@corporatesynergies.in',
                'password' => Hash::make('Admin@1234'),
            ]
        );

        $this->call([
            SiteSettingsSeeder::class,
            ServicesSeeder::class,
            TeamMembersSeeder::class,
        ]);
    }
}
