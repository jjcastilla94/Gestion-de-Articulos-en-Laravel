<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('es_ES');
        
        // Crear un usuario de prueba para login
        User::create([
            'username'   => 'admin',
            'email'      => 'admin@test.com',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
        ]);
        
        // Crear usuarios adicionales
        for ($i = 0; $i < 9; $i++) {
            User::create([
                'username'   => $faker->userName,
                'email'      => $faker->unique()->safeEmail,
                'password'   => Hash::make('password'),
                'role'       => 'user',
            ]);
        }
    }
}