<?php

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/users', function () {
    return response()->json([
        'users' => ['Ahmed', 'Sara', 'Khalid']
    ]);
});


// this test rout 
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

Route::get('/categoriestest', [CategoryController::class, 'indtestrex'])->name('categories.index');

// this test rout 
Route::get('/sazra', [PostController::class, 'asa'])->name('posts.index');
Route::get('/sara', [CategoryController::class, 'indesax'])->name('posts.index');

Route::get('/posts-off', [PostController::class, 'store'])->name('posts.index');
Route::get('/categories-test', [CategoryController::class, 'uupdate'])->name('posts.index');

Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('posts.show');







// this test rout 
Route::get('/sazra', [PostController::class, 'asa'])->name('posts.index');
Route::get('/sara', [CategoryController::class, 'indesax'])->name('posts.index');

Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('posts.show');

