<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            SampleUsersSeeder::class,
            KcComponentsSeeder::class,
            MaterialsSeeder::class,
            QuestionsSeeder::class,
            KcRulesSeeder::class,
        ]);
    }
}
