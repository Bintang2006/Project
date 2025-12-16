<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default admin account if it doesn't exist
        $adminNis = 'ADMIN001';
        
        if (!User::find($adminNis)) {
            User::create([
                'nis' => $adminNis,
                'full_name' => 'Administrator',
                'email' => 'admin@sistem-pkl.local',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]);
            
            $this->command->info('Default admin account created:');
            $this->command->info('NIS: ' . $adminNis);
            $this->command->info('Password: admin123');
        } else {
            $this->command->info('Admin account already exists.');
        }
    }
}
