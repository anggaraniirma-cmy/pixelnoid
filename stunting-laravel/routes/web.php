<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\StuntingPredictionController;

Route::prefix('stunting')->name('stunting.')->group(function () {
    Route::get('/',           [StuntingPredictionController::class, 'index'])->name('index');
    Route::get('/create',     [StuntingPredictionController::class, 'create'])->name('create');
    Route::post('/',          [StuntingPredictionController::class, 'store'])->name('store');
    Route::get('/{stunting}', [StuntingPredictionController::class, 'show'])->name('show');
});