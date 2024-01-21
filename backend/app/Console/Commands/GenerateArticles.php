<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\ArticleStatuses;
use App\Models\User;
use Faker\Factory;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateArticles extends Command
{
    protected $signature = 'articles:generate';

    public function handle()
    {
        /** @var User $user */
        $user = User::where('name', 'churakovmike')->firstOrFail();
        $faker = Factory::create('ru_RU');

        for ($i = 0; $i < 100; $i++) {
            $article = new Article();
            $article->user_id = $user->id;
            $article->title = $title = $faker->realText();
            $article->chpu = Str::slug($title);
            $article->description = $faker->realText(512);
            $article->content = $faker->realText(5000);
            $article->status = ArticleStatuses::PUBLISHED->value;
            $article->save();
        }
    }
}
