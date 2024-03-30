<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// web часть
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tasks', [TaskController::class, 'tasks'])->name('tasks.index');
Route::get('/tasks/{id}', [TaskController::class, 'showTask'])->name('tasks.view');
\Illuminate\Support\Facades\Auth::routes();

Route::get('/articles', [\App\Http\Controllers\v2\ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{chpu}', [\App\Http\Controllers\v2\ArticleController::class, 'view'])->name('articles.show');

Route::get('/tests', [\App\Http\Controllers\v2\TestController::class, 'index'])->name('tests');
Route::get('/handbook', [\App\Http\Controllers\v2\HandbookController::class, 'index'])->name('handbook');

Route::get('/feedback', [\App\Http\Controllers\v2\FeedbackController::class, 'index'])->name('feedback.index');
Route::post('/feedback', [\App\Http\Controllers\v2\FeedbackController::class, 'store'])->name('feedback.store');

//работа с профилем пользователя
Route::group(['middleware' => ['throttle:60,1']], function () {
    Route::get('/profile', [\App\Http\Controllers\v2\ProfileController::class, 'index']);
    Route::any('/profile/subscriptions', [\App\Http\Controllers\v2\ProfileController::class, 'subscriptions']);
    Route::any('/profile/achievements', [\App\Http\Controllers\v2\ProfileController::class, 'achievements']);

    Route::get('pages/terms', [\App\Http\Controllers\v2\PageController::class, 'terms'])->name('terms');
    Route::get('pages/about', [\App\Http\Controllers\v2\PageController::class, 'about'])->name('about');
    Route::get('pages/policy', [\App\Http\Controllers\v2\PageController::class, 'policy'])->name('policy');
});

// api для клиентской части
Route::group(['prefix' => '/webapi', 'middleware' => ['auth', 'throttle:10,1']], function () {
//нужна реализация
    Route::get('/categories', []);
    Route::get('/categories/{}', []);

//список заданий для прохождения
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::get('/tasks/{id}', [TaskController::class, 'show']);

//действия пользователя с заданиями
    Route::post('/tasks/{id}/check-solution', [TaskController::class, 'checkSolution']);
});

//роуты админки
Route::group(['prefix' => '/panelofsuperpower/v73', 'middleware' => ['auth', 'admin']], function () {
    Route::get('/', [DashboardController::class, 'index']);

    //категории
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::any('/categories/create', [CategoryController::class, 'store']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
    Route::post('/categories/{id}', [CategoryController::class, 'update']);

    //пользователи
    Route::get('/users', [UserController::class, 'index']);
    Route::any('/users/create', [UserController::class, 'store']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::post('/users/{id}', [UserController::class, 'update']);

    //задания
    Route::get('/tasks', [\App\Http\Controllers\Admin\TaskController::class, 'index']);
    Route::any('/tasks/create', [\App\Http\Controllers\Admin\TaskController::class, 'store']);
    Route::get('/tasks/{id}', [\App\Http\Controllers\Admin\TaskController::class, 'show']);
    Route::post('/tasks/{id}', [\App\Http\Controllers\Admin\TaskController::class, 'update']);

    //Статьи
    Route::get('/articles', [\App\Http\Controllers\Admin\ArticleController::class, 'index']);
    Route::any('/articles/create', [\App\Http\Controllers\Admin\ArticleController::class, 'store']);
    Route::get('/articles/{id}', [\App\Http\Controllers\Admin\ArticleController::class, 'show']);
    Route::post('/articles/{id}', [\App\Http\Controllers\Admin\ArticleController::class, 'update']);
    Route::get('/articles/{id}/publish', [\App\Http\Controllers\Admin\ArticleController::class, 'publish']);

    Route::get('/feedback', [\App\Http\Controllers\Admin\FeedbackController::class, 'index']);
    Route::get('/feedback/{id}', [\App\Http\Controllers\Admin\FeedbackController::class, 'show']);
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
