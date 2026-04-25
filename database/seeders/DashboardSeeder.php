<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Module;
use App\Models\AcademicSession;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DashboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Disable Foreign Key Constraints to allow Truncate (clearing the tables)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        User::truncate();
        Module::truncate();
        AcademicSession::truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Create an Admin (Kabelo)
        User::create([
            'staff_id'  => '202104575',
            'name'      => 'Kabelo Mokgware',
            'email'     => '202104575@ub.ac.bw',
            'password'  => Hash::make('202104575'),
            'role'      => 'admin', // Full access
            'max_hours' => 10,
        ]);

        // 3. Create a TA (Neo)
        User::create([
            'staff_id'  => '202201122',
            'name'      => 'Neo Sekgoma',
            'email'     => '202201122@ub.ac.bw',
            'password'  => Hash::make('202201122'),
            'role'      => 'ta', // Limited access
            'max_hours' => 10,
        ]);

        // 4. Create a Demo/Guest account (optional but helpful for testing)
        User::create([
            'staff_id'  => '202000000',
            'name'      => 'Demo User',
            'email'     => '202000000@ub.ac.bw',
            'password'  => Hash::make('demo123'),
            'role'      => 'demo',
            'max_hours' => 13,
        ]);

        // 5. Create the Module
        // We capture the created module in $m to use its attributes for the session
        $m = Module::create([
            'module_code' => 'ICT121',
            'module_name' => 'Computing Skills',
        ]);

        // 6. Create the Academic Session
        // Linked to the module above
        AcademicSession::create([
            'module_id' => $m->module_code,
            'day'       => 'Monday',
            'time_slot' => '08:00 - 10:00'
        ]);
    }
}