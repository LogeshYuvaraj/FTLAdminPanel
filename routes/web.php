<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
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
    return redirect()->route('register');
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::get('/home', [DashboardController::class, 'index'])->middleware('auth')->name('home');

Route::get('/vendor', [DashboardController::class, 'list'])->middleware('auth')->name('vendor');
Route::get('/vendor/create', [DashboardController::class, 'create'])->middleware('auth')->name('create');
Route::post('/vendor/store', [DashboardController::class, 'store'])->middleware('auth')->name('vendor.store');

Route::get('/vehicle', [DashboardController::class, 'vlist'])->middleware('auth')->name('vehicle');
Route::get('/vehicle/vcreate', [DashboardController::class, 'vcreate'])->middleware('auth')->name('vcreate');
