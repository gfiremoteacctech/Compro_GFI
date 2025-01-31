<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactUsController;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('Tentang-kami', function () {
    return view('Desktop.page.about');
})->name('aboute');

Route::get('Artikel', [ArticleController::class, 'index'])->name('articel');

Route::get('Artikel-detail/{article}',[ArticleController::class, 'details'])->name('articel-detail');

Route::get('Karir', [CareerController::class, 'career'])->name('career');

Route::post('apply-cv', [CareerController::class, 'applayCv'])->name('apply');

Route::get('Hubungi-kami', function () {
    return view('Desktop.page.contact_us');
})->name('ContactUs');

Route::post('send', [ContactUsController::class, 'Contact'])->name('send');