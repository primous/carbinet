<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DiagnosticController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/', HomeController::class)->name('home');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::view('/diagnostic', 'pages.diagnostic')->name('diagnostic');
Route::post('/diagnostic', [DiagnosticController::class, 'store'])->name('diagnostic.store');

Route::view('/a-propos', 'pages.about')->name('about');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::view('/rendez-vous', 'pages.rendez-vous')->name('rendez-vous');
Route::post('/rendez-vous', [AppointmentController::class, 'store'])->name('rendez-vous.store');

Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::view('/mentions-legales', 'pages.legal.mentions')->name('legal.mentions');
Route::view('/confidentialite', 'pages.legal.privacy')->name('legal.privacy');
Route::view('/styleguide', 'pages.styleguide')->name('styleguide');
