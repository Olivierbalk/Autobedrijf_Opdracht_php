<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssembleController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Auth;

//welcome
Route::get('/', function () {
    return view('welcome');
});

//home
Route::get('/dashboard', function () {
    if (Auth::user()->job_function === 'customer') {
        return redirect('/customer/dashboard');
    }
    else {
        return view('dashboard');
    }
})->middleware(['auth'])->name('dashboard');

// Route voor het weergeven van de voertuigen van de ingelogde klant
Route::get('/customer/dashboard', [CustomerController::class, 'index'])->middleware(['auth', 'can:customer'])->name('customer.home');

// Route voor het weergeven van een specifiek voertuig voor de klant
Route::get('/customer/vehicle/{vehicle}', [AssembleController::class, 'show'])
    ->middleware(['auth', 'can:customer'])
    ->name('customer.show');

//assemble - prefix zegt dat de url altijd begint met /assemble - voor name begint altijd met assemble.
Route::middleware(['auth', 'verified'])->prefix('assemble')->name('assemble.')->group(function () {
    
    // Routes voor zowel 'mechanic' als 'buyer'
    Route::middleware('can:mechanic-buyer')->group(function () {
        Route::get('/', [AssembleController::class, 'index'])->name('index');
    });

    // Routes voor alleen 'buyer'
    Route::middleware('can:buyer')->group(function () {
        Route::get('/create', [AssembleController::class, 'create'])->name('create');
        Route::post('/create', [AssembleController::class, 'store_new'])->name('store_new');
        Route::get('/edit/{type}/{id}', [AssembleController::class, 'edit'])->name('edit');
        Route::patch('/update/{type}/{id}', [AssembleController::class, 'update'])->name('update');
        Route::delete('/update/{type}/{id}', [AssembleController::class, 'destroy'])->name('destroy');
    });

    // Routes voor alleen 'mechanic'
    Route::middleware('can:mechanic')->group(function () {
        Route::post('/', [AssembleController::class, 'store'])->name('store');
        Route::get('/{vehicle}', [AssembleController::class, 'show'])->name('show');
    });

});

//planning
Route::get('/planning', [PlanningController::class, 'index'])
    ->middleware(['auth', 'verified', 'can:planner'])
    ->name('planning.index');
Route::get('/planning/show/{id}', [PlanningController::class, 'show'])
    ->middleware(['auth', 'verified', 'can:planner'])
    ->name('planning.show');
Route::post('/planning/show/{vehicle}/update', [PlanningController::class, 'update'])
    ->middleware(['auth', 'verified', 'can:planner'])
    ->name('planning.updateStatus');


//auth
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
