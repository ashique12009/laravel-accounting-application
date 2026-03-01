<?php

use App\Http\Controllers\AccountsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('welcome');
});

Route::get('/dashboard', function () {
  return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
  Route::get('/accounts', [AccountsController::class, 'index'])->name('accounts.index');
  // Route::get('/accounts/create', [AccountsController::class, 'create'])->name('accounts.create');
  // Route::post('/accounts', [AccountsController::class, 'store'])->name('accounts.store');
  // Route::get('/accounts/{account}', [AccountsController::class, 'show'])->name('accounts.show');
  // Route::get('/accounts/{account}/edit', [AccountsController::class, 'edit'])->name('accounts.edit');
  // Route::patch('/accounts/{account}', [AccountsController::class, 'update'])->name('accounts.update');
  // Route::delete('/accounts/{account}', [AccountsController::class, 'destroy'])->name('accounts.destroy');

  // Settings
  Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
  Route::post('/settings/fiscal-year', [SettingsController::class, 'updateFiscalYear'])->name('settings.fiscal-year.update');
});