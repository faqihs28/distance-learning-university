<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/pusat-bantuan', [PublicController::class, 'helpCenter'])->name('help-center');
Route::post('/faq/{faq}/feedback', [PublicController::class, 'faqFeedback'])->name('faq.feedback');
Route::get('/program-studi', [PublicController::class, 'programs'])->name('programs');
Route::get('/program-studi/{program:slug}', [PublicController::class, 'programDetail'])->name('programs.show');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news');
Route::get('/berita/{news:slug}', [PublicController::class, 'newsDetail'])->name('news.show');
Route::get('/lms', [PublicController::class, 'lms'])->name('lms');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin (terproteksi middleware auth + admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::post('/faqs', [AdminController::class, 'storeFaq'])->name('faqs.store');
    Route::put('/faqs/{faq}', [AdminController::class, 'updateFaq'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [AdminController::class, 'destroyFaq'])->name('faqs.destroy');
    Route::patch('/faqs/{faq}/publish', [AdminController::class, 'publishFaq'])->name('faqs.publish');

    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('/berita', [AdminController::class, 'news'])->name('news');
    Route::post('/berita', [AdminController::class, 'storeNews'])->name('news.store');
    Route::put('/berita/{news}', [AdminController::class, 'updateNews'])->name('news.update');
    Route::delete('/berita/{news}', [AdminController::class, 'destroyNews'])->name('news.destroy');

    Route::get('/umpan-balik', [AdminController::class, 'feedback'])->name('feedback');
    Route::post('/umpan-balik', [AdminController::class, 'storeFeedback'])->name('feedback.store');
    Route::delete('/umpan-balik/{feedback}', [AdminController::class, 'destroyFeedback'])->name('feedback.destroy');

    Route::get('/profil', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profil', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::post('/fasilitas', [AdminController::class, 'storeFacility'])->name('facilities.store');
    Route::delete('/fasilitas/{facility}', [AdminController::class, 'destroyFacility'])->name('facilities.destroy');
    Route::post('/program-studi', [AdminController::class, 'storeProgram'])->name('programs.store');
    Route::delete('/program-studi/{program}', [AdminController::class, 'destroyProgram'])->name('programs.destroy');
});
