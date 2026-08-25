<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Check if admin exists to prevent duplicates
        if (!User::where('service_number', 'NIS-HQ-001')->exists()) {
            User::create([
                'name' => 'Comptroller General',
                'service_number' => 'NIS-HQ-001', // This will now be auto-encrypted
                'phone' => '08000000000',          // This will now be auto-encrypted
                'email' => 'cg@immigration.gov.ng',
                'role' => 'admin',
                'group_id' => null, // Admins don't strictly need a rank group
                'password' => Hash::make('Admin@12345'),
                'is_active' => true,
            ]);
        }
    }
}
