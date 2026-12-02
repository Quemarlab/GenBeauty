<?php

use App\Http\Controllers\{AdminAlertController, BookingController, FormController, SeoController, SiteController};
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

Route::get('/contact', [FormController::class, 'contact'])->name('contact');
Route::post('/contact', [FormController::class, 'sendEnquiry'])->middleware('throttle:5,1')->name('contact.send');
Route::post('/subscribe', [FormController::class, 'subscribe'])->middleware('throttle:5,1')->name('subscribe');

Route::get('/admin/alerts/count', [AdminAlertController::class, 'count'])->middleware('auth')->name('admin.alerts');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
Route::get('/robots.txt', [SeoController::class, 'robots']);

// Custom pages built in the admin (keep LAST so it never shadows the routes above)
Route::get('/{slug}', [SiteController::class, 'page'])->where('slug', '[a-z0-9\-]+')->name('page');
