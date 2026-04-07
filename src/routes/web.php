<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\Admin\TopController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Customer\HomeController;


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

// 管理者ログイン
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', [AuthenticatedSessionController::class, 'store']);

// 管理者用ルート（スタッフログイン後のみ）
Route::middleware('auth')->group(function () {
    Route::get('/admin/top', [TopController::class, 'index'])->name('admin.top');
    Route::patch('/admin/reservations/{id}/status/{status_id}', [App\Http\Controllers\Admin\ReservationController::class, 'updateStatus'])
    ->name('admin.reservations.updateStatus');
    Route::get('/admin/customers', [App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('admin.customers.customer');
    Route::get('/admin/news', [App\Http\Controllers\Admin\NewsController::class, 'index'])->name('admin.news.index');
    Route::get('/admin/news/create', [App\Http\Controllers\Admin\NewsController::class, 'create'])->name('admin.news.create');
    Route::post('/admin/news', [App\Http\Controllers\Admin\NewsController::class, 'store'])->name('admin.news.store');
    Route::resource('admin/news', NewsController::class)->names('admin.news');
});

// 顧客ログイン
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// 顧客用ルート
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('customer.home');
});