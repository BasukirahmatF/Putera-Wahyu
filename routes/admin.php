<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CarRentalController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PenawaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TourPackageController;
use App\Http\Controllers\TourBookingController;
use App\Http\Controllers\UnavailableDateController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Support\Facades\Route;

Route::prefix('backend')->middleware([HandleInertiaRequests::class])->group(function () {
    Route::get('/', fn () => redirect()->route('login'));

    Route::get('in-dev', [GeneralController::class, 'indev'])->name('in.dev');

    Route::middleware('guest:web')->group(function () {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AuthenticatedSessionController::class, 'store']);
    });

    Route::middleware('auth:web')->group(function () {
        // Dashboard
        Route::get('/dashboard', [GeneralController::class, 'index'])->name('dashboard');

        // Customer
        Route::get('/customers', [CustomerController::class, 'index'])->name('customer.index');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customer.store');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customer.update');
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customer.destroy');

        // Faq
        Route::get('/faqs', [FaqController::class, 'index'])->name('faq.index');
        Route::get('/faqs/create', [FaqController::class, 'create'])->name('faq.create');
        Route::post('/faqs', [FaqController::class, 'store'])->name('faq.store');
        Route::get('/faqs/{faq}', [FaqController::class, 'edit'])->name('faq.edit');
        Route::post('/faqs/{faq}', [FaqController::class, 'update'])->name('faq.update');
        Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faq.destroy');

        // Gallery
        Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::post('/gallery/{file}', [GalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{file}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

        // Post
        Route::post('/posts/upload', [GeneralController::class, 'upload'])->name('post.upload');
        Route::get('/posts', [PostController::class, 'index'])->name('post.index');
        Route::get('/posts/create', [PostController::class, 'create'])->name('post.create');
        Route::post('/posts', [PostController::class, 'store'])->name('post.store');
        Route::get('/posts/{post}', [PostController::class, 'edit'])->name('post.edit');
        Route::post('/posts/{post}', [PostController::class, 'update'])->name('post.update');
        Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('post.destroy');

        // Page
        Route::get('/pages/{page:key}', [PageController::class, 'edit'])->name('page.edit');
        Route::post('/pages/{page}', [PageController::class, 'update'])->name('page.update');

        // Package Tours
        Route::get('/packages', [TourPackageController::class, 'index'])->name('packages.index');
        Route::get('/packages/create', [TourPackageController::class, 'create'])->name('packages.create');
        Route::post('/packages', [TourPackageController::class, 'store'])->name('packages.store');
        Route::get('/packages/{package}', [TourPackageController::class, 'edit'])->name('packages.edit');
        Route::post('/packages/{package}', [TourPackageController::class, 'update'])->name('packages.update');
        Route::delete('/packages/{package}', [TourPackageController::class, 'destroy'])->name('packages.destroy');

        // Car Rentals
        Route::get('/car-rentals', [CarRentalController::class, 'index'])->name('car-rental.index');
        Route::post('/car-rentals', [CarRentalController::class, 'store'])->name('car-rental.store');
        Route::put('/car-rentals/{car}', [CarRentalController::class, 'update'])->name('car-rental.update');
        Route::delete('/car-rentals/{car}', [CarRentalController::class, 'destroy'])->name('car-rental.destroy');

       
        // User Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Setting
        Route::get('/setting/general', [SettingController::class, 'general'])->name('setting.general');
        Route::post('/setting/update-general', [SettingController::class, 'updateGeneral'])->name('setting.update-general');
        Route::get('/setting/payment', [SettingController::class, 'payment'])->name('setting.payment');
        Route::post('/setting/update-payment', [SettingController::class, 'updatePayment'])->name('setting.update-payment');

        // User
        Route::get('/users', [UserController::class, 'index'])->name('user.index');
        Route::post('/users', [UserController::class, 'store'])->name('user.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('user.destroy');

        // Role
        Route::resource('/roles', RoleController::class);

        // Order
        Route::get('/orders', [OrderController::class, 'index'])->name('order.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('order.create');
        Route::post('/orders/create', [OrderController::class, 'store'])->name('order.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('order.show');
        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('order.edit');
        Route::put('/orders/{order}', [OrderController::class, 'update'])->name('order.update');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('order.destroy');
        Route::get('/order_detail/{order_code}', [OrderController::class, 'showDetailBarcode'])->name('order_detail_barcode');


     
        // Unavailable Date
        Route::get('/unavailable-date', [UnavailableDateController::class, 'index'])->name('unavailable-date.index');
        Route::post('/unavailable-date', [UnavailableDateController::class, 'store'])->name('unavailable-date.store');
        Route::put('/unavailable-date/{date}', [UnavailableDateController::class, 'update'])->name('unavailable-date.update');
        Route::delete('/unavailable-date/{date}', [UnavailableDateController::class, 'destroy'])->name('unavailable-date.destroy');


        Route::get('/booking', [TourBookingController::class, 'index'])->name('booking.index');
        Route::delete('/booking/{booking}', [TourBookingController::class, 'destroy'])->name('booking.destroy');


    });
});
