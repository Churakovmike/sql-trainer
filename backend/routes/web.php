<?php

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

Route::get('/', function () {
    return view('welcome');
});

\Illuminate\Support\Facades\Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::middleware(['auth', 'throttle:100,1'])->group(function () {
});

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
