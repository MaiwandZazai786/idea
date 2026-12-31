<?php

use App\Http\Controllers\ContactUsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('/');


Route::get('/contact-us', [ContactUsController::class, 'create']);

Route::post('/contact-us', [ContactUsController::class, 'store'])->name('contact-us');


Route::get('/about-us', function () {
    return view('about');
});


Route::get('/contact-us-data', [ContactUsController::class, 'index'])->name('contact-us-data');
