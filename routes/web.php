<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\CharacterController;
use App\Http\Controllers\CaseFileController;
use App\Http\Controllers\GadgetController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FavoriteController;

Route::view('/', 'plot')->name('plot');

Route::get('/characters', [CharacterController::class, 'index'])->name('characters.index');
Route::get('/characters/{character}', [CharacterController::class, 'show'])->name('characters.show');

Route::get('/cases', [CaseFileController::class, 'index'])->name('cases.index');
Route::get('/cases/{caseFile}', [CaseFileController::class, 'show'])->name('cases.show');

Route::get('/gadgets', [GadgetController::class, 'index'])->name('gadgets.index');
Route::get('/gadgets/{gadget}', [GadgetController::class, 'show'])->name('gadgets.show');

Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

Route::middleware('auth')->group(function () {
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/comments/{comment}/like', [CommentController::class, 'like'])->name('comments.like');

    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});


Route::post('/favorite/toggle/{type}/{id}', 
    [FavoriteController::class, 'toggle']
)->middleware('auth')->name('favorite.toggle');


Route::get('/my-favorites', function () {
    $favorites = Auth::user()->favorites()->get();
    return view('favorites.index', compact('favorites'));
})->middleware('auth')->name('favorites.index');

require __DIR__.'/auth.php';
