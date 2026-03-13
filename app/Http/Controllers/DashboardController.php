<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntryLine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {

  public function index() {
    $accountsCount = Account::count();

    $startOfMonth = Carbon::now()->startOfMonth();
    $endOfMonth = Carbon::now()->endOfMonth();

    $linesThisMonth = JournalEntryLine::with('account')
      ->whereHas('journalEntry', fn($q) => $q->whereBetween('entry_date', [$startOfMonth, $endOfMonth]))
      ->get();

    $revenueAmount = $linesThisMonth
      ->where('account.account_type', 'revenue')
      ->sum(fn($line) => ($line->credit ?? 0) - ($line->debit ?? 0));

    $expenseAmount = $linesThisMonth
      ->where('account.account_type', 'expense')
      ->sum(fn($line) => ($line->debit ?? 0) - ($line->credit ?? 0));

    $assetAmount = JournalEntryLine::whereHas('account', fn($q) => $q->where('account_type', 'asset'))
      ->sum(DB::raw('COALESCE(debit, 0) - COALESCE(credit, 0)'));

    return view('dashboard', compact('accountsCount', 'revenueAmount', 'expenseAmount', 'assetAmount'));
  }
}
