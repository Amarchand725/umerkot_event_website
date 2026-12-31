<?php

use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::controller(WebsiteController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/services', 'services')->name('services');
    Route::get('/services/{id}', 'serviceShow')->name('services.show');
    Route::get('/packages', 'packages')->name('packages');
    Route::get('/gallery', 'gallery')->name('gallery');
    Route::get('/blog', 'blogs')->name('blogs.index');
    Route::get('/blog/{slug}', 'blogShow')->name('blogs.show');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactStore')->middleware('throttle:5,1')->name('contact.store');
    Route::get('/booking', 'booking')->name('booking');
    Route::post('/booking', 'bookingStore')->middleware('throttle:5,1')->name('booking.store');
});
