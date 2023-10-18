<?php

namespace App\Console\Commands;

use App\Models\Category;
use Carbon\Carbon;
use Faker\Factory;
use Illuminate\Console\Command;

class GenerateFakeTasks extends Command
{
    protected $signature = 'categories:generate';

    public function handle()
    {
        $faker = Factory::create();
        for ($i = 0; $i <= 100; $i++) {
            $category = new Category();
            $category->name = $faker->name;
            $category->save();

            $this->info($i);
        }
    }
}
