<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\ClientRegistrationController;
use App\Http\Controllers\AccountRequestController;
use App\Http\Controllers\ClientProfileController;

Route::get('/', HomeController::class)->name('home');
Route::get('/a-propos', [PublicPageController::class, 'show'])->defaults('slug', 'a-propos')->name('public.about');
Route::get('/services', [PublicPageController::class, 'show'])->defaults('slug', 'services')->name('public.services');
Route::get('/nos-comptes', [PublicPageController::class, 'show'])->defaults('slug', 'comptes')->name('public.accounts');
Route::get('/ouvrir-un-compte', [PublicPageController::class, 'show'])->defaults('slug', 'ouvrir-un-compte')->name('public.open-account');
Route::get('/faq', [PublicPageController::class, 'show'])->defaults('slug', 'faq')->name('public.faq');
Route::get('/mentions-legales', [PublicPageController::class, 'show'])->defaults('slug', 'mentions-legales')->name('public.legal');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/connexion', [UserAuthController::class, 'create'])->name('login');
Route::post('/connexion', [UserAuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::get('/inscription', [ClientRegistrationController::class, 'create'])->name('register');
Route::post('/inscription', [ClientRegistrationController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
Route::get('/verification-email', [ClientRegistrationController::class, 'notice'])->middleware('auth')->name('verification.notice');
Route::post('/verification-email', [ClientRegistrationController::class, 'verify'])->middleware(['auth', 'throttle:10,1'])->name('verification.verify');
Route::post('/verification-email/renvoyer', [ClientRegistrationController::class, 'resend'])->middleware(['auth', 'throttle:3,1'])->name('verification.resend');
Route::get('/administration/connexion', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/administration/connexion', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
Route::post('/deconnexion', [AdminAuthController::class, 'destroy'])->middleware('auth')->name('logout');
Route::middleware(['auth', 'administrator'])->prefix('administration')->name('admin.')->group(function (): void {
    Route::view('/', 'admin.dashboard')->name('dashboard');
});
Route::middleware(['auth', 'client'])->prefix('espace-client')->name('client.')->group(function (): void {
    Route::view('/', 'client.dashboard')->name('dashboard');
    Route::get('/profil', [ClientProfileController::class, 'edit'])->name('profile');
    Route::put('/profil', [ClientProfileController::class, 'update'])->name('profile.update');
    Route::get('/demandes', [AccountRequestController::class, 'index'])->name('requests.index');
    Route::get('/demandes/nouvelle', [AccountRequestController::class, 'create'])->name('requests.create');
    Route::post('/demandes', [AccountRequestController::class, 'store'])->name('requests.store');
    Route::get('/demandes/{accountRequest}', [AccountRequestController::class, 'show'])->whereNumber('accountRequest')->name('requests.show');
    Route::post('/demandes/{accountRequest}/pieces', [AccountRequestController::class, 'upload'])->whereNumber('accountRequest')->name('requests.documents');
    Route::post('/demandes/{accountRequest}/transmettre', [AccountRequestController::class, 'submit'])->whereNumber('accountRequest')->name('requests.submit');
});
