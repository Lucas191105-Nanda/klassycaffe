<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;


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

Route::get('/', [HomeController::class, "index"]);

Route::get('/redirects', [HomeController::class, "redirects"]);

Route::get('/home', [HomeController::class, "index"]);

// Gruping the routes
Route::middleware('auth')->group(function () {
    Route::get('/users', [AdminController::class, "user"]);
    Route::get('/foodmenu', [AdminController::class, "foodmenu"]);
    Route::get('/deleteuser/{id}', [AdminController::class, "deleteuser"]);
    Route::post('/uploadfood', [AdminController::class, "upload"]);
    Route::get('/deletemenu/{id}', [AdminController::class, "deletemenu"]);
    Route::get('/updatemenu/{id}', [AdminController::class, "updatemenu"]);
    Route::post('/update/{id}', [AdminController::class, "update"]);
    Route::get('/viewreservation', [AdminController::class, "viewreservation"]);
    Route::get('/deletereservation/{id}', [AdminController::class, "deletereservation"]);
    Route::get('/viewchef', [AdminController::class, "viewchef"]);
    Route::post('/uploadchef', [AdminController::class, "uploadchef"]);
    Route::get('/deletechef/{id}', [AdminController::class, "deletechef"]);
    Route::get('/updatechef/{id}', [AdminController::class, "updatechef"]);
    Route::post('/updatechefs/{id}', [AdminController::class, "updatechefs"]);
    Route::get('/orders', [AdminController::class, "orders"]);
    Route::get('/deleteorder/{id}', [AdminController::class, "deleteorder"]);
    Route::get('/weeklyoffer', [AdminController::class, "weeklyoffer"]);
    Route::post('/uploadweekly', [AdminController::class, "uploadweekly"]);
    Route::get('/search', [AdminController::class, "search"]);
    Route::get('/search_user', [AdminController::class, "search_user"]);
    Route::get('/search_reservation', [AdminController::class, "search_reservation"]);
    Route::get('/viewtable', [AdminController::class, "viewtable"]);
    Route::post('/uploadtable', [AdminController::class, "uploadtable"]);
    Route::get('/deletetable/{id}', [AdminController::class, "deletetable"]);


    Route::post('/addcart/{id}', [HomeController::class, "addcart"]);
    Route::get('/showcart/{id}', [HomeController::class, "showcart"]);
    Route::get('/deletecart/{id}', [HomeController::class, "deletecart"]);
    Route::post('/orderconfirm', [HomeController::class, "orderconfirm"]);
    Route::get('/showreservation/{id}', [HomeController::class, "showreservation"]);
    Route::post('/reservation/{id}', [HomeController::class, "reservation"]);
    Route::get('/payment', [HomeController::class, 'paymentPage'])->name('payment.page');
    Route::post('/payment/checkout', [HomeController::class, 'paymentCheckout'])->name('payment.checkout');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
