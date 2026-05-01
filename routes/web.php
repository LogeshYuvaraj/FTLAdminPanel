<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;


/*
|--------------------------------------------------------------------------
| Public routes (NO LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/

Route::get('/login', [DashboardController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [DashboardController::class, 'login'])
    ->name('login.post');


/*
|--------------------------------------------------------------------------
| Protected routes (API session login required)
|--------------------------------------------------------------------------
*/

Route::middleware(['api.auth'])->group(function () {

    // ---------- Dashboard (all roles) ----------
    Route::middleware('role:Admin,Sub Admin,Vendor,Employee')->group(function () {
        Route::get('/home', [DashboardController::class, 'aindex'])->name('home');
        Route::get('/dashboard', [DashboardController::class, 'hindex'])->name('dashboard');
        Route::get('/dashboard/fetch', [DashboardController::class, 'fetchDashboardData'])->name('dashboard.fetch');
    });


    // ---------- Vendor + Vehicle (Admin, Sub Admin, Vendor only) ----------
    Route::middleware('role:Admin,Sub Admin,Vendor')->group(function () {

        // Vendor
        Route::get('/vendor', [DashboardController::class, 'list'])->name('vendor');
        Route::get('/vendor/create', [DashboardController::class, 'create'])->name('create');
        Route::post('/vendor/store', [DashboardController::class, 'store'])->name('vendor.store');
        Route::get('/vendor/edit/{id}', [DashboardController::class, 'edit'])->name('vendor.edit');
        Route::put('/vendor/update/{id}', [DashboardController::class, 'update'])->name('vendor.update');
        Route::delete('/vendor/{id}', [DashboardController::class, 'delete'])->name('vendor.delete');

        // Vehicle
        Route::get('/vehicle', [DashboardController::class, 'vlist'])->name('vehicle');
        Route::get('/vehicle/vcreate', [DashboardController::class, 'vcreate'])->name('vcreate');
        Route::post('/vehicle/vstore', [DashboardController::class, 'vstore'])->name('vehicle.vstore');
        Route::get('/vehicle/vedit/{id}', [DashboardController::class, 'vedit'])->name('vehicle.vedit');
        Route::put('/vehicle/vupdate/{id}', [DashboardController::class, 'vupdate'])->name('vehicle.vupdate');
        Route::delete('/vehicle/{code}', [DashboardController::class, 'deleteVehicle'])->name('vehicle.vdelete');

        //Booking
        Route::get('/pricing-list', [DashboardController::class, 'plist'])->name('plist');
        Route::get('/bcreate', [DashboardController::class, 'bcreate'])->name('bcreate');
        Route::post('/bstore', [DashboardController::class, 'bstore'])->name('bstore');
        Route::get('/pricing/edit/{id}', [DashboardController::class, 'pedit'])
            ->name('pricing.edit');
        Route::put('/pricing/update/{id}', [DashboardController::class, 'pupdate'])
            ->name('pricing.pupdate');
        Route::delete('/pricing/delete', [DashboardController::class, 'pdelete'])
            ->name('pricing.delete');


        //ORDERS
        Route::get('/orders', [DashboardController::class, 'olist'])->name('olist');

        Route::get('/orders/{id}', [DashboardController::class, 'viewOrder'])
            ->name('orders.view');
        Route::get('/ocreate', [DashboardController::class, 'ocreate'])->name('ocreate');
        Route::post('/ostore', [DashboardController::class, 'ostore'])->name('ostore');

        //PAYMENT
        Route::post('/payment/create', [DashboardController::class, 'createPayment'])
            ->name('payment.create');
        Route::post('/payment/verify', [DashboardController::class, 'verify'])
            ->name('payment.verify');
        Route::get('/payment-success', [DashboardController::class, 'paymentSuccess']);
        Route::post('/get-price', [DashboardController::class, 'getPrice']);

        Route::get('/orders/edit/{id}', [DashboardController::class, 'oedit'])
            ->name('orders.oedit');

        Route::put('/orders/update/{id}', [DashboardController::class, 'oupdate'])
            ->name('orders.oupdate');

        // Route::get('/orders', [DashboardController::class, 'olist']);
        // Route::post('/booking/store', [OrderController::class,'store'])->name('bstore');
    });


    // ---------- Users (Admin only) ----------
    Route::middleware('role:Admin')->group(function () {

        Route::get('/user', [DashboardController::class, 'ulist'])->name('user');
        Route::get('/user/ucreate', [DashboardController::class, 'ucreate'])->name('ucreate');
        Route::post('/user/ustore', [DashboardController::class, 'ustore'])->name('user.ustore');
        Route::get('/user/uedit/{id}', [DashboardController::class, 'uedit'])->name('user.uedit');
        Route::put('/user/uupdate', [DashboardController::class, 'uupdate'])->name('user.uupdate');
    });


    Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');
});
