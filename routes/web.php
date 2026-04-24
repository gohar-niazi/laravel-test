<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;
use App\Helpers\Algorithms;



Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::resource('products', ProductController::class);


    Route::resource('posts', PostController::class);
});
Route::get('/test-algo', function () {
    return \App\Helpers\Algorithms::lengthOfLongestSubstring("abcabcbb");
});

require __DIR__ . '/auth.php';

Route::get('/test-algo', function () {
    return Algorithms::lengthOfLongestSubstring("abcabcbb");
});

Route::get('/test-anagrams', function () {
    return Algorithms::groupAnagrams([
        "eat",
        "tea",
        "tan",
        "ate",
        "nat",
        "bat"
    ]);
});

