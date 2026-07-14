<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/services', function () {
    return view('services');
});

Route::get('/pricelist', function () {
    return view('pricelist');
});

Route::get('/contact', function () {
    return view('contact');
});



Route::post('/appointment', [AppointmentController::class, 'store'])
    ->name('appointment.store');

Route::get('/admin/appointments', [AppointmentController::class, 'admin']);

Route::put('/admin/appointments/{id}/status', 
    [AppointmentController::class, 'updateStatus'])
    ->name('appointments.status');


