<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class MakKantinSeedeer extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create an admin user
        $admin = User::create([
            'name' => 'Mak Kantin',
            'email' => 'mak.kantin@gmail.com',
            'password' => bcrypt('kantin123'), // Change this to a secure password
        ]);
        
    }
}
