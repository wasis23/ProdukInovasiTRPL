<?php

use App\Http\Controllers\DevToolsController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::post('/language', [LanguageController::class, 'update'])->name('language.update');
Route::get('/', [ProductController::class, 'index'])->name('public.home');
Route::get('/tentang', [ProductController::class, 'tentang'])->name('public.tentang');
Route::get('/dosen', [ProductController::class, 'dosen'])->name('public.dosen');
Route::get('/dosen/{slug}', [ProductController::class, 'dosenDetail'])->name('public.dosen.show');
Route::get('/project-mahasiswa', [ProductController::class, 'studentProjects'])->name('public.projects');
Route::get('/project-mahasiswa/{studentProject}', [ProductController::class, 'studentProjectDetail'])->name('public.projects.show');
Route::get('/tefa', [ProductController::class, 'tefa'])->name('public.tefa');
Route::get('/tefa/{product:slug}', [ProductController::class, 'tefaDetail'])->name('public.tefa.show');
Route::get('/berita', [NewsController::class, 'index'])->name('public.news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('public.news.show');

Route::middleware('auth')->prefix('dev-tools')->name('dev-tools.')->group(function () {
    Route::get('/', [DevToolsController::class, 'index'])->name('index');
    Route::post('/action', [DevToolsController::class, 'runAction'])->name('action');
    Route::post('/dosen', [DevToolsController::class, 'storeDosen'])->name('dosen.store');
    Route::post('/tefa', [DevToolsController::class, 'storeTefa'])->name('tefa.store');
    Route::post('/news', [DevToolsController::class, 'storeNews'])->name('news.store');
    Route::post('/impersonate/{user}', [DevToolsController::class, 'impersonate'])->name('impersonate');
    Route::post('/stop-impersonate', [DevToolsController::class, 'stopImpersonate'])->name('stop-impersonate');
});
