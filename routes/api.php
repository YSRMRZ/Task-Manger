<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
//Tests
Route::get('/welcome', [WelcomeController::class, 'welcome']);
Route::get('/user/{id}', [UserController::class, 'checkUser']);
//Auth
Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);
Route::get('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {

//Tasks
Route::prefix('tasks')->group(function () {

Route::post('/create', [TaskController::class, 'store']);
Route::put('/update/{id}', [TaskController::class, 'update']);
Route::delete('/delete/{id}', [TaskController::class, 'destroy']);
Route::get('/favorites', [TaskController::class, 'getFavoriteTasks']);
Route::get('/ordered/{pattern}', [TaskController::class, 'geTasksByPriority']);
Route::get('/{id}', [TaskController::class, 'show']);
Route::get('', [TaskController::class, 'index']);
Route::post('/{task_id}/categories', [TaskController::class, 'addCategoriesToTask']);
Route::get('/{task_id}/categories', [TaskController::class, 'getTaskCategories']);
Route::post('/{task_id}/favorite', [TaskController::class, 'addToFavorite']);
Route::delete('/{task_id}/favorite', [TaskController::class, 'removeFromFavorite']);

});
//category
Route::get('categories/{category_id}/tasks', [TaskController::class, 'getCategoryTasks']);
//Profile
Route::prefix('profile')->group(function () {

Route::post('', [ProfileController::class, 'store']);
Route::Put('', [ProfileController::class, 'update']);
Route::get('', [ProfileController::class, 'show']);
});

//API Resource
Route::get('/info', [UserController::class, 'info']);

//Admin
Route::get('/user/{user_id}/profile', [UserController::class, 'getProfile'])->middleware('CheckUser');
Route::get('/user/{user_id}/tasks', [UserController::class, 'getTasks'])->middleware('CheckUser');
});

