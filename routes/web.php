<?php

use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Website\BlogController;
use App\Http\Controllers\Website\PenawaranController;
use App\Http\Controllers\Website\CarRentalController;
use App\Http\Controllers\Website\ForgotPasswordController;
use App\Http\Controllers\Website\LandingController;
use App\Http\Controllers\Website\LoginController;
use App\Http\Controllers\Website\TestimonialController;
use App\Http\Controllers\Website\OrderController;
use App\Http\Controllers\SuggestionsController;
use App\Http\Controllers\Website\PageController;
use App\Http\Controllers\Website\ProfileController as CustomerProfileController;
use App\Http\Controllers\Website\SignUpController;
use App\Http\Controllers\Website\TourPackageController;
use App\Http\Controllers\TourBookingController;
use App\Http\Middleware\GuardCustomer;
use Illuminate\Support\Facades\Artisan;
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

Route::get('/optimize', function () {
    Artisan::call('optimize:clear', []);

    return response()->json([
        'message' => 'optimize',
        'output' => Artisan::output(),
    ]);
});



// Route::get('/order_detail/{order_code}', [OrderController::class, 'showDetailBarcode'])->name('order_detail');


Route::middleware([GuardCustomer::class])->group(function () {
    // Package Tours
    Route::get('/tour-packages', [TourPackageController::class, 'index'])->name('tour-packages.index');
    Route::get('/tour-packages/filtering', [TourPackageController::class, 'filtering'])->name('tour-packages.filtering');
    Route::get('/tour-booking', function () {return view('tour-booking');})->name('tour-booking');
    Route::post('/tour-booking', [TourBookingController::class, 'submit'])->name('tour-booking.submit');

    Route::get('/tour-packages/{package:slug}', [TourPackageController::class, 'show'])->name('tour-packages.show');
    Route::get('/suggestions', [SuggestionsController::class, 'index']);

    // Car Rentals
    Route::get('/car-rental', [CarRentalController::class, 'index'])->name('car.index');

    // Order
    Route::get('/carts', [OrderController::class, 'index'])->name('customer.cart');
    Route::get('/carts/process-payment/{order}', [OrderController::class, 'payment'])->name('customer.process-payment');
    Route::get('/orders', [OrderController::class, 'orders'])->name('customer.orders');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('customer.order');

    
    // forgot password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('customer.forgot-password.index');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('customer.forgot-password.store');
    Route::get('/forgot-password/{customer:reset_token}', [ForgotPasswordController::class, 'show'])->name('customer.forgot-password.show');
    Route::post('/forgot-password/{customer:reset_token}', [ForgotPasswordController::class, 'update'])->name('customer.forgot-password.update');

    // Login / Register
    Route::middleware('guest:customer')->group(function () {
        Route::get('/login', [LoginController::class, 'index'])->name('customer.login');
        Route::post('/login', [LoginController::class, 'store']);
        Route::get('/signup', [SignUpController::class, 'index'])->name('customer.signup');
        Route::post('/signup', [SignUpController::class, 'store']);
        Route::get('/customer/{customer:id}/active', [SignUpController::class, 'active'])->name('customer.active');


    });

    Route::middleware('auth:customer')->group(function () {
        // Profile
        Route::get('/profile', [CustomerProfileController::class, 'index'])->name('customer.profile');
        Route::get('/apitoken', [CustomerProfileController::class, 'apitoken'])->name('customer.apitoken');
        Route::post('/apitoken/regenerate', [CustomerProfileController::class, 'regenerate'])->name('customer.apitoken.regenerate');
        Route::post('/profile', [CustomerProfileController::class, 'update']);
        Route::get('/profile/password', [CustomerProfileController::class, 'passwordView'])->name('customer.password.view');
        Route::post('/profile/password', [CustomerProfileController::class, 'password'])->name('customer.password');
        Route::post('/profile/logout', [CustomerProfileController::class, 'destroy'])->name('customer.logout');
    });

    // Static Page
    Route::get('/about', [PageController::class, 'about'])->name('page.about');
    Route::get('/reward', [PageController::class, 'reward'])->name('page.reward');
    Route::get('/page/gallery', [PageController::class, 'gallery'])->name('page.gallery');
    Route::get('/page/faq', [PageController::class, 'faq'])->name('page.faq');
    Route::get('/page/faq', [PageController::class, 'faq_search'])->name('page.faq_search');
    

    Route::get('/', [LandingController::class, 'index'])->name('home.index');
    Route::get('/page/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('page/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.post');
    Route::get('/page/{page:key}', [PageController::class, 'show'])->name('page.show');

    
    Route::post('/testimonial/store', [TestimonialController::class, 'store'])->name('testimonial.store');
    // Accept Cookie
    Route::get('/accept-cookie', [LandingController::class, 'acceptCookie'])->name('accept.cookie');

    // Sitemap
    Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
});



require __DIR__.'/admin.php';
require __DIR__.'/auth.php';
