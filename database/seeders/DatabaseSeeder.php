<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin
        User::firstOrCreate(
            ['email' => 'admin@xyz.com'],
            [
                'name'        => 'System Administrator',
                'employee_id' => 'ADM-001',
                'department'  => 'IT / Admin',
                'password'    => Hash::make('Admin@1234'),
                'role'        => 'admin',
                'is_active'   => true,
            ]
        );

        // Sample HR
        User::firstOrCreate(
            ['email' => 'hr@xyz.com'],
            [
                'name'        => 'Priya Sharma',
                'employee_id' => 'HR-001',
                'department'  => 'Human Resources',
                'password'    => Hash::make('Hr@1234'),
                'role'        => 'hr',
                'is_active'   => true,
            ]
        );

        // Sample Accounts
        User::firstOrCreate(
            ['email' => 'accounts@xyz.com'],
            [
                'name'        => 'Rahul Mehta',
                'employee_id' => 'ACC-001',
                'department'  => 'Finance & Accounts',
                'password'    => Hash::make('Accounts@1234'),
                'role'        => 'accounts',
                'is_active'   => true,
            ]
        );

        // Sample Employee
        User::firstOrCreate(
            ['email' => 'employee@xyz.com'],
            [
                'name'        => 'Ananya Verma',
                'employee_id' => 'EMP-001',
                'department'  => 'Marketing',
                'password'    => Hash::make('Employee@1234'),
                'role'        => 'employee',
                'is_active'   => true,
            ]
        );
    }
}
