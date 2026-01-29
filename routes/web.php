<?php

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

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\POSController;

Route::get('/', function () {
    return redirect()->route('pos.dashboard');
});

Route::get('/pos', [POSController::class, 'index'])->name('pos.dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
