<?php

namespace Database\Seeders;

use App\Models\Article;
use Faker\Factory;
use Illuminate\Database\Seeder;

class ArticlesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * NOTE: there is no Article model or articles migration in this app (this
     * was already the case before the Laravel upgrade), so this seeder fails
     * until one is added.
     */
    public function run(): void
    {
        // Truncate the existing record
        Article::truncate();

        $faker = Factory::create();

        // Seeding a few articles
        for ($i = 0; $i < 50; $i++) {
            Article::create([
                'title' => $faker->sentence,
                'body' => $faker->paragraph,
            ]);
        }
    }
}
