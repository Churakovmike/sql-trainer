<?php

namespace App\Console\Commands;

use App\Models\User;
use Carbon\Carbon;
use Faker\Factory;
use Illuminate\Console\Command;

class GenerateFakeUsers extends Command
{
    protected $signature = 'users:generate';

    public function handle()
    {
        $faker = Factory::create();
        for ($i = 0; $i <= 100; $i++) {
            $user = new User();
            $user->name = $faker->name;
            $user->email = $faker->email;
            $user->email_verified_at = Carbon::now();
            $user->password = $faker->password;
            $user->remember_token = $faker->word;
            $user->save();

            $this->info($i);
        }
    }
}
