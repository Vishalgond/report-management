<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\RequestController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
})->name('index');

Route::get('/home', function () {
    return Inertia::render('Home');
})->name('home');

Route::get('/about-us', function () {
    return Inertia::render('About');
})->name('about');

Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

Route::get('/privacy', function () {
    return Inertia::render('Privacy');
})->name('privacy');

Route::get('/terms', function () {
    return Inertia::render('Terms');
})->name('terms');


Route::post('/contact', [ContactController::class, 'contactUs'])->name('contact.post');
Route::get('/requests', [RequestController::class, 'getSiteRequests'])->name('requests');
Route::get('/request-details/{id}', [RequestController::class, 'getSiteRequestDetails'])->name('requests.details');
