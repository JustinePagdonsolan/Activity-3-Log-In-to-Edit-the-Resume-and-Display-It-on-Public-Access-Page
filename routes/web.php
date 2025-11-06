<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController; // Make sure this is here
use App\Models\User; // Make sure this is here

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. PUBLIC WELCOME PAGE
Route::get('/', function () {
    return view('welcome');
});

// 2. SECURE DASHBOARD (needs login)
Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    return view('dashboard', [
        'user' => $user
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. SECURE PROFILE EDITING (needs login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/resume/{user}', function (User $user) {
    // Use the new public-resume view
    return view('public-resume', [
        'user' => $user
    ]);
})->name('resume.public');


require __DIR__.'/auth.php';