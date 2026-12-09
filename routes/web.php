
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DestinationController;

Route::get('/', [PageController::class, 'accueil'])
    ->name('accueil');

Route::get('/destinations', [PageController::class, 'destinations'])
    ->name('destinations');

Route::get('/services', [PageController::class, 'services'])
    ->name('services');

Route::get('/a-propos', [PageController::class, 'apropos'])
    ->name('apropos');

Route::get('/contact', [PageController::class, 'contact'])
    ->name('contact');

Route::get('/destinations/{slug}', [DestinationController::class, 'show'])
    ->name('destination.show');


Route::get('/destinations/{slug}', [PageController::class, 'destination'])
    ->name('destination.show');
