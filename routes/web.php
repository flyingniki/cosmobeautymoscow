<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/procedures/{category}', [ProcedureController::class, 'show'])->where('category', '[a-z0-9\-]+')->name('procedures.show');
Route::get('/price', [PageController::class, 'price'])->name('price');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::post('/booking', [BookingController::class, 'store'])->middleware('throttle:5,1')->name('booking.store');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// 301 redirects from the legacy *.php URLs to keep SEO value.
Route::permanentRedirect('/index.php', '/');
Route::permanentRedirect('/price.php', '/price');
Route::permanentRedirect('/contacts.php', '/contacts');
Route::get('/procedures/{slug}.php', fn (string $slug) => redirect()->route('procedures.show', $slug, 301))
    ->where('slug', '[a-z]+');
