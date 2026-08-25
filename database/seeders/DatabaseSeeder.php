<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Group;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Essential Groups
        $cgGroup = Group::create(['name' => 'CG']);
        $dcgGroup = Group::create(['name' => 'DCG']);
        $psoGroup = Group::create(['name' => 'PSO']);
        $nsaGroup = Group::create(['name' => 'NSA']); // <--- NEW NSA GROUP
        $foreignGroup = Group::create(['name' => 'Foreign Attache']);
        Group::create(['name' => 'Intelligence Unit']);

        // 2. Create SUPER ADMIN
        User::create([
            'name' => 'Super Admin',
            'service_number' => 'NIS-SUPER',
            'email' => 'super@nis.gov.ng',
            'phone' => '08000000000',
            'role' => 'super_admin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 3. Create COMPTROLLER GENERAL (CG)
        User::create([
            'name' => 'The Comptroller General',
            'service_number' => 'NIS-CG-001',
            'email' => 'cg@nis.gov.ng',
            'phone' => '08000000001',
            'role' => 'cg',
            'group_id' => $cgGroup->id,
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 4. Create DCG
        User::create([
            'name' => 'DCG Operations',
            'service_number' => 'NIS-DCG-002',
            'email' => 'dcg@nis.gov.ng',
            'phone' => '08000000002',
            'role' => 'dcg',
            'group_id' => $dcgGroup->id,
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 5. Create PSO (Principal Staff Officer)
        User::create([
            'name' => 'Principal Staff Officer',
            'service_number' => 'NIS-PSO-001',
            'email' => 'pso@nis.gov.ng',
            'phone' => '08000000004',
            'role' => 'pso',
            'group_id' => $psoGroup->id,
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 6. Create NSA (National Security Adviser)
        User::create([
            'name' => 'National Security Adviser',
            'service_number' => 'NIS-NSA-001',
            'email' => 'nsa@nis.gov.ng',
            'phone' => '08000000006',
            'role' => 'nsa', // <--- NEW NSA ROLE
            'group_id' => $nsaGroup->id,
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 7. Create Admin
        User::create([
            'name' => 'Admin Officer',
            'service_number' => 'NIS-ADMIN-01',
            'email' => 'admin@nis.gov.ng',
            'phone' => '08000000003',
            'role' => 'admin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 8. Create FOREIGN ATTACHE (Member)
        User::create([
            'name' => 'Foreign Attache (London)',
            'service_number' => 'NIS-FA-005',
            'email' => 'fa@nis.gov.ng',
            'phone' => '08000000005',
            'role' => 'member',
            'group_id' => $foreignGroup->id,
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
    }
}