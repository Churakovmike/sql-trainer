<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Task;
use Faker\Factory;
use Illuminate\Console\Command;

class GenerateFakeCategories extends Command
{
    protected $signature = 'tasks:generate';

    public function handle()
    {
        $categories = Category::all()->toArray();

        $faker = Factory::create();
        for ($i = 0; $i <= 100; $i++) {
            $task = new Task();
            $task->name = $faker->name;
            $task->complexity = random_int(0, 3);
            $task->category_id = $categories[random_int(0, count($categories) - 1)]['id'];
            $task->description = $faker->text;
            $task->type = random_int(0, 3);
            $task->vip = random_int(0, 1);
            $task->save();

            $this->info($i);
        }
    }
}
