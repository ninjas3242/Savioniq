<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/aboutus', [HomeController::class, 'index'])->name('about');
Route::get('/contact', [HomeController::class, 'showContactForm'])->name('contact.form');
Route::post('/contact', [HomeController::class, 'submitContactForm'])->name('contact.submit');