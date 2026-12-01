<?php

use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PhotoController as AdminPhotoController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitySearchController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PasswordRecoveryController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WeatherController::class, 'today'])->name('home');
Route::get('/tomorrow', [WeatherController::class, 'tomorrow'])->name('tomorrow');
Route::get('/3days', [WeatherController::class, 'threeDays'])->name('three-days');
Route::get('/week', [WeatherController::class, 'week'])->name('week');
Route::get('/month', [WeatherController::class, 'month'])->name('month');
Route::get('/map', [MapController::class, 'index'])->name('map');
Route::get('/map/data', [MapController::class, 'data'])
    ->middleware('throttle:30,1')
    ->name('map.data');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/suggest', [NewsController::class, 'create'])->name('news.suggest');
Route::post('/news/suggest', [NewsController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('news.store');
Route::get('/news/{news}', [NewsController::class, 'show'])->whereNumber('news')->name('news.show');

Route::view('/agreement', 'agreement')->name('agreement');
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/sources', 'sources')->name('sources');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:10,1')
    ->name('register');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/forgot-password', [PasswordRecoveryController::class, 'sendCode'])
    ->middleware('throttle:5,1')
    ->name('recovery.send');
Route::post('/forgot-password/verify', [PasswordRecoveryController::class, 'verifyCode'])
    ->middleware('throttle:10,1')
    ->name('recovery.verify');
Route::post('/reset-password', [PasswordRecoveryController::class, 'reset'])
    ->name('recovery.reset');

Route::get('/cities/search', [CitySearchController::class, 'search'])
    ->middleware('throttle:12,1')
    ->name('cities.search');

Route::post('/feedback', [FeedbackController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('feedback.store');

Route::post('/gallery', [GalleryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('gallery.store');

Route::middleware('auth')->group(function () {
    Route::post('/favorites', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::post('/favorites/current', [FavoriteController::class, 'storeCurrent'])->name('favorites.current');
    Route::delete('/favorites/{city}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/news')->name('home');
    Route::get('/news', [AdminNewsController::class, 'index'])->name('news.index');
    Route::post('/news', [AdminNewsController::class, 'store'])->name('news.store');
    Route::put('/news/{news}', [AdminNewsController::class, 'update'])->name('news.update');
    Route::delete('/news/{news}', [AdminNewsController::class, 'destroy'])->name('news.destroy');
    Route::patch('/news/{news}/approve', [AdminNewsController::class, 'approve'])->name('news.approve');
    Route::patch('/news/{news}/reject', [AdminNewsController::class, 'reject'])->name('news.reject');

    Route::get('/photos', [AdminPhotoController::class, 'index'])->name('photos.index');
    Route::post('/photos', [AdminPhotoController::class, 'store'])->name('photos.store');
    Route::patch('/photos/{photo}/approve', [AdminPhotoController::class, 'approve'])->name('photos.approve');
    Route::patch('/photos/{photo}/reject', [AdminPhotoController::class, 'reject'])->name('photos.reject');
    Route::delete('/photos/{photo}', [AdminPhotoController::class, 'destroy'])->name('photos.destroy');

    Route::get('/feedback', [AdminFeedbackController::class, 'index'])->name('feedback.index');
    Route::patch('/feedback/{feedback}/process', [AdminFeedbackController::class, 'process'])->name('feedback.process');
    Route::delete('/feedback/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('feedback.destroy');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});
