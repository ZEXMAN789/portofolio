<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome');
});




Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/project', function () {
    return view('project');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('index');
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::get('/activity', [ActivitiesController::class, 'index'])->name('activity');
Route::get('/activity/create', [ActivitiesController::class, 'create'])->name('activity.create');
Route::post('/activity', [ActivitiesController::class, 'store'])->name('activity.store');
Route::get('/activity/{id}/edit', [ActivitiesController::class, 'edit'])->name('activity.edit');
Route::put('/activity/{id}', [ActivitiesController::class, 'update'])->name('activity.update');
Route::delete('/activity/{id}', [ActivitiesController::class, 'destroy'])->name('activity.destroy');



