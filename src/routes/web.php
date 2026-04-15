<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\Admin\TopController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\HairStyleController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\ItemController;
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
    Route::get('/admin/news/show/{id}', [App\Http\Controllers\Admin\NewsController::class, 'show'])->name('admin.news.show');
    Route::get('/admin/news/edit/{id}', [App\Http\Controllers\Admin\NewsController::class, 'edit'])->name('admin.news.edit');
    Route::put('/admin/news/update/{id}', [App\Http\Controllers\Admin\NewsController::class, 'update'])->name('admin.news.update');
    Route::delete('/admin/news/destroy/{id}', [App\Http\Controllers\Admin\NewsController::class, 'destroy'])->name('admin.news.destroy');

    Route::get('/admin/blog', [App\Http\Controllers\Admin\BlogController::class, 'index'])->name('admin.blog.index');
    Route::get('/admin/blog/create', [App\Http\Controllers\Admin\BlogController::class, 'create'])->name('admin.blog.create');
    Route::post('/admin/blog/store', [App\Http\Controllers\Admin\BlogController::class, 'store'])->name('admin.blog.store');
    Route::get('/admin/blog/show/{id}', [App\Http\Controllers\Admin\BlogController::class, 'show'])->name('admin.blog.show');
    Route::get('/admin/blog/edit/{id}', [App\Http\Controllers\Admin\BlogController::class, 'edit'])->name('admin.blog.edit');
    Route::put('/admin/blog/update/{id}', [App\Http\Controllers\Admin\BlogController::class, 'update'])->name('admin.blog.update');
    Route::delete('/admin/blog/destroy/{id}', [App\Http\Controllers\Admin\BlogController::class, 'destroy'])->name('admin.blog.destroy');

    Route::get('/admin/hair-style/', [App\Http\Controllers\Admin\HairStyleController::class, 'index'])->name('admin.hair-style.index');
    Route::get('/admin/hair-style/create', [App\Http\Controllers\Admin\HairStyleController::class, 'create'])->name('admin.hair-style.create');
    Route::post('/admin/hair-style/store', [App\Http\Controllers\Admin\HairStyleController::class, 'store'])->name('admin.hair-style.store');
    Route::get('/admin/hair-style/show/{id}', [App\Http\Controllers\Admin\HairStyleController::class, 'show'])->name('admin.hair-style.show');
    Route::get('/admin/hair-style/edit/{id}', [App\Http\Controllers\Admin\HairStyleController::class, 'edit'])->name('admin.hair-style.edit');
    Route::put('/admin/hair-style/update/{id}', [App\Http\Controllers\Admin\HairStyleController::class, 'update'])->name('admin.hair-style.update');
    Route::delete('/admin/hair-style/destroy/{id}', [App\Http\Controllers\Admin\HairStyleController::class, 'destroy'])->name('admin.hair-style.destroy');

    Route::get('/admin/menu/', [App\Http\Controllers\Admin\MenuController::class, 'index'])->name('admin.menu.index');
    Route::get('/admin/menu/create', [App\Http\Controllers\Admin\MenuController::class, 'create'])->name('admin.menu.create');
    Route::post('/admin/menu/store', [App\Http\Controllers\Admin\MenuController::class, 'store'])->name('admin.menu.store');
    Route::get('/admin/menu/edit/{id}', [App\Http\Controllers\Admin\MenuController::class, 'edit'])->name('admin.menu.edit');
    Route::put('/admin/menu/update/{id}', [App\Http\Controllers\Admin\MenuController::class, 'update'])->name('admin.menu.update');
    Route::delete('/admin/menu/destroy/{id}', [App\Http\Controllers\Admin\MenuController::class, 'destroy'])->name('admin.menu.destroy');

    Route::get('/admin/coupon/', [App\Http\Controllers\Admin\CouponController::class, 'index'])->name('admin.coupon.index');
    Route::get('/admin/coupon/create', [App\Http\Controllers\Admin\CouponController::class, 'create'])->name('admin.coupon.create');
    Route::post('/admin/coupon/store', [App\Http\Controllers\Admin\CouponController::class, 'store'])->name('admin.coupon.store');
    Route::get('/admin/coupon/edit/{id}', [App\Http\Controllers\Admin\CouponController::class, 'edit'])->name('admin.coupon.edit');
    Route::put('/admin/coupon/update/{id}', [App\Http\Controllers\Admin\CouponController::class, 'update'])->name('admin.coupon.update');
    Route::delete('/admin/coupon/destroy/{id}', [App\Http\Controllers\Admin\CouponController::class, 'destroy'])->name('admin.coupon.destroy');

    Route::get('/admin/staff/', [App\Http\Controllers\Admin\StaffController::class, 'index'])->name('admin.staff.index');
    Route::get('/admin/staff/create', [App\Http\Controllers\Admin\StaffController::class, 'create'])->name('admin.staff.create');
    Route::post('/admin/staff/store', [App\Http\Controllers\Admin\StaffController::class, 'store'])->name('admin.staff.store');
    Route::get('/admin/staff/edit/{id}', [App\Http\Controllers\Admin\StaffController::class, 'edit'])->name('admin.staff.edit');
    Route::put('/admin/staff/update/{id}', [App\Http\Controllers\Admin\StaffController::class, 'update'])->name('admin.staff.update');
    Route::delete('/admin/staff/destroy/{id}', [App\Http\Controllers\Admin\StaffController::class, 'destroy'])->name('admin.staff.destroy');

    Route::get('/admin/item/', [App\Http\Controllers\Admin\ItemController::class, 'index'])->name('admin.item.index');
    Route::get('/admin/item/create', [App\Http\Controllers\Admin\ItemController::class, 'create'])->name('admin.item.create');
    Route::post('/admin/item/store', [App\Http\Controllers\Admin\ItemController::class, 'store'])->name('admin.item.store');
    Route::get('/admin/item/edit/{id}', [App\Http\Controllers\Admin\ItemController::class, 'edit'])->name('admin.item.edit');
    Route::put('/admin/item/update/{id}', [App\Http\Controllers\Admin\ItemController::class, 'update'])->name('admin.item.update');
    Route::delete('/admin/item/destroy/{id}', [App\Http\Controllers\Admin\ItemController::class, 'destroy'])->name('admin.item.destroy');

    Route::get('/admin/shop-detail/', [App\Http\Controllers\Admin\ShopDetailController::class, 'index'])->name('admin.shop-detail.index');
    Route::get('/admin/shop-detail/edit/', [App\Http\Controllers\Admin\ShopDetailController::class, 'edit'])->name('admin.shop-detail.edit');
    Route::put('/admin/shop-detail/update/', [App\Http\Controllers\Admin\ShopDetailController::class, 'update'])->name('admin.shop-detail.update');
});

// 顧客ログイン
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// 顧客用ルート
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('customer.home');
});