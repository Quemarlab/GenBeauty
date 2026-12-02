<?php

use App\Http\Controllers\{AccountController, AdminAlertController, AuthController, BookingController, FormController, PasswordController, SearchController, SeoController, SiteController, SocialController};
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/services/{slug}', [SiteController::class, 'service'])->name('services.show');
Route::get('/gallery', [SiteController::class, 'gallery'])->name('gallery');
Route::get('/gallery/{album}', [SiteController::class, 'gallery'])->name('gallery.album');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/blog/category/{category}', [SiteController::class, 'blog'])->name('blog.category');
Route::get('/blog/{slug}', [SiteController::class, 'post'])->name('blog.show');

Route::get('/locations', [BookingController::class, 'locations'])->name('locations');
Route::get('/book', [BookingController::class, 'create'])->name('book');
Route::post('/book', [BookingController::class, 'store'])->middleware('throttle:6,1')->name('book.store');
Route::post('/book/quote', [BookingController::class, 'quote'])->middleware('throttle:60,1')->name('book.quote');
Route::post('/book/location', [BookingController::class, 'location'])->middleware('throttle:60,1')->name('book.location');
Route::get('/book/thanks/{reference}', [BookingController::class, 'thanks'])->middleware('signed')->name('book.thanks');

// ---- Customer accounts (staff sign in at /admin/login) ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/forgot-password', [PasswordController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'update'])->middleware('throttle:10,1')->name('password.update');
    Route::get('/auth/google', [SocialController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [SocialController::class, 'callback'])->name('auth.google.callback');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::post('/account/profile', [AccountController::class, 'update'])->name('account.update');
    Route::post('/account/password', [AccountController::class, 'password'])->middleware('throttle:10,1')->name('account.password');
    Route::get('/account/export', [AccountController::class, 'export'])->name('account.export');
    Route::post('/account/delete', [AccountController::class, 'destroy'])->name('account.destroy');
    Route::get('/email/verify', [AccountController::class, 'verifyNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AccountController::class, 'verify'])->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [AccountController::class, 'resend'])->middleware('throttle:3,1')->name('verification.send');
});

Route::get('/search', [SearchController::class, 'index'])->middleware('throttle:90,1')->name('search');
Route::get('/contact', [FormController::class, 'contact'])->name('contact');
Route::post('/contact', [FormController::class, 'sendEnquiry'])->middleware('throttle:5,1')->name('contact.send');
Route::post('/subscribe', [FormController::class, 'subscribe'])->middleware('throttle:5,1')->name('subscribe');

Route::get('/admin/alerts/count', [AdminAlertController::class, 'count'])->middleware('auth')->name('admin.alerts');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
Route::get('/robots.txt', [SeoController::class, 'robots']);

// Custom pages built in the admin (keep LAST so it never shadows the routes above)
Route::get('/{slug}', [SiteController::class, 'page'])->where('slug', '[a-z0-9\-]+')->name('page');
