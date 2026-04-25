<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Module;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Populate Users (Staff ID as Username & Default Password)
        $users = [
            [
                'staff_id' => '202600001',
                'name'     => 'Admin User',
                'email'    => 'admin@ub.ac.bw',
                'password' => Hash::make('202600001'), // Default is Staff ID
                'role'     => 'Admin',
            ],
            [
                'staff_id' => '202600002',
                'name'     => 'John Doe',
                'email'    => 'j.doe@ub.ac.bw',
                'password' => Hash::make('202600002'),
                'role'     => 'TA',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // 2. Populate Modules
        $modules = [
            ['module_code' => 'CSI141', 'module_name' => 'Introduction to Programming'],
            ['module_code' => 'CSI242', 'module_name' => 'Data Structures & Algorithms'],
            ['module_code' => 'CSI332', 'module_name' => 'Database Management'],
        ];

        foreach ($modules as $module) {
            Module::create($module);
        }
    }
}