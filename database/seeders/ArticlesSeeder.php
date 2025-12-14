<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Article;

class ArticlesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('es_ES');
        
        // Crear artículos para cada usuario
        $users = \App\Models\User::all();
        
        foreach ($users as $user) {
            // Cada usuario tiene entre 1 y 3 artículos
            $articleCount = $faker->numberBetween(1, 3);
            
            for ($i = 0; $i < $articleCount; $i++) {
                Article::create([
                    'title'    => $faker->sentence(4),
                    'body'     => $faker->paragraph(3),
                    'date'     => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
                    'user_id'  => $user->id,
                ]);
            }
        }
    }
}