<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = 'password';

        // Superadmin
        User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@solusiklik.id',
            'password' => $password,
            'role' => 'superadmin',
            'division_id' => null,
        ]);

        // Admins per division
        $divisions = [1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D'];
        
        foreach ($divisions as $id => $letter) {
            User::create([
                'name' => "Admin Divisi $letter",
                'email' => "admin." . strtolower($letter) . "@solusiklik.id",
                'password' => $password,
                'role' => 'admin',
                'division_id' => $id,
            ]);

            // Agents per division
            User::create([
                'name' => "Agent 1 Divisi $letter",
                'email' => "agent." . strtolower($letter) . "1@solusiklik.id",
                'password' => $password,
                'role' => 'agent',
                'division_id' => $id,
            ]);
            
            User::create([
                'name' => "Agent 2 Divisi $letter",
                'email' => "agent." . strtolower($letter) . "2@solusiklik.id",
                'password' => $password,
                'role' => 'agent',
                'division_id' => $id,
            ]);
        }
    }
}
