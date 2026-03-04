<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Carbon\Carbon;

class ReportController extends Controller {

  public function generalLedger(Request $request) {
    $accounts = Account::orderBy('account_code')->get();

    $accountId = $request->account_id;
    $fromDate = $request->from_date;
    $toDate = $request->to_date;

    $lines = collect();
    $runningBalance = 0;

    if ($accountId) {
      $query = JournalEntryLine::with('journalEntry')
        ->where('account_id', $accountId)
        ->orderBy(
          JournalEntry::select('entry_date')
        ->whereColumn('journal_entries.id', 'journal_entry_lines.journal_entry_id')
        );

      $openingBalance = 0;

      if ($accountId && $fromDate) {
        $openingLines = JournalEntryLine::where('account_id', $accountId)
          ->whereHas('journalEntry', function ($q) use ($fromDate) {
            $q->whereDate('entry_date', '<', $fromDate);
          })
        ->get();

        foreach ($openingLines as $line) {
          $openingBalance += ($line->debit - $line->credit);
        }
      }

      $runningBalance = $openingBalance;

      if ($fromDate) {
        $query->whereHas('journalEntry', function ($q) use ($fromDate) {
          $q->whereDate('entry_date', '>=', $fromDate);
        });
      }

      if ($toDate) {
        $query->whereHas('journalEntry', function ($q) use ($toDate) {
          $q->whereDate('entry_date', '<=', $toDate);
        });
      }

      $lines = $query->get();

      // Running balance calculation
      foreach ($lines as $line) {
        $runningBalance += ($line->debit - $line->credit);
        $line->running_balance = $runningBalance;
      }
    }

    return view('auth.reports.general_ledger', compact(
      'accounts',
      'lines',
      'accountId',
      'fromDate',
      'toDate',
      'openingBalance',
      'runningBalance'
    ));
  }

  public function trialBalance(Request $request) {
    $fromDate = $request->from_date;
    $toDate = $request->to_date;

    $accounts = Account::with(['journalEntryLines.journalEntry'])->get();

    $report = [];
    $totalDebit = 0;
    $totalCredit = 0;

    foreach ($accounts as $account) {
      $query = $account->journalEntryLines();

      if ($fromDate) {
        $query->whereHas('journalEntry', function ($q) use ($fromDate) {
          $q->whereDate('entry_date', '>=', $fromDate);
        });
      }

      if ($toDate) {
        $query->whereHas('journalEntry', function ($q) use ($toDate) {
          $q->whereDate('entry_date', '<=', $toDate);
        });
      }

      $debit = $query->sum('debit');
      $credit = $query->sum('credit');

      if ($debit != 0 || $credit != 0) {
        $report[] = [
          'code'   => $account->account_code,
          'name'   => $account->account_name,
          'debit'  => $debit,
          'credit' => $credit,
        ];

        $totalDebit += $debit;
        $totalCredit += $credit;
      }
    }

    return view('auth.reports.trial_balance', compact(
      'report',
      'totalDebit',
      'totalCredit',
      'fromDate',
      'toDate'
    ));
  }
}