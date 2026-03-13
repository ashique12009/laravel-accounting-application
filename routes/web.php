<?php

use App\Http\Controllers\AccountsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JournalEntriesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
  ->middleware(['auth', 'verified'])
  ->name('dashboard');

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
  // Accounts
  Route::resource('accounts', AccountsController::class);

  // Journal Entries
  Route::resource('journal-entries', JournalEntriesController::class);

  // Reports
  Route::get('/reports/general-ledger', [ReportController::class, 'generalLedger'])
    ->name('reports.general-ledger');

  Route::get('/reports/trial-balance', [ReportController::class, 'trialBalance'])
    ->name('reports.trial-balance');

  Route::get('/reports/income-statement', [ReportController::class, 'incomeStatement'])
    ->name('reports.income-statement');

  Route::get('/reports/balance-sheet', [ReportController::class, 'balanceSheet'])
    ->name('reports.balance-sheet');

  // Settings
  Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
  Route::post('/settings/fiscal-year', [SettingsController::class, 'updateFiscalYear'])->name('settings.fiscal-year.update');
});