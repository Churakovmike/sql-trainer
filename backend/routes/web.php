<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/', [HomeController::class, 'index']);
Route::get('/tasks', [HomeController::class, 'tasks']);
Route::get('/tasks/{id}', [HomeController::class, 'showTask']);
\Illuminate\Support\Facades\Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/terms/user', [HomeController::class, 'termsOfUser']);
Route::get('/terms/cookie', [HomeController::class, 'termsOfCookie']);

Route::middleware(['auth', 'throttle:100,1'])->group(function () {
});

// api для клиентской части
Route::group(['prefix' => '/webapi', 'middleware' => []], function () {
//нужна реализация
    Route::get('/categories', []);
    Route::get('/categories/{}', []);

//список заданий для прохождения
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::get('/tasks/{id}', [TaskController::class, 'show']);

//действия пользователя с заданиями
    Route::post('/tasks/{id}/check-solution', [TaskController::class, 'checkSolution']);

//работа с профилем пользователя
    Route::post('/profile/settings');
    Route::get('/profile'); //должен быть доступен только самому пользователю
});

//роуты админки
//Route::group(['prefix' => '/panelofsuperpower/v73', 'middleware' => ['auth', 'admin']], function () {
Route::group(['prefix' => '/panelofsuperpower/v73', 'middleware' => []], function () {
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
});
