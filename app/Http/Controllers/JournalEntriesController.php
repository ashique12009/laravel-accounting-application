<?php 
namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JournalEntriesController extends Controller {

  public function index() {
    // load the lines so we can calculate totals in the view or via accessor
    $journalEntries = JournalEntry::with('lines')->latest()->get();

    return view('auth.journal_entries.index', compact('journalEntries'));
  }

  public function create() {
    $accounts = Account::where('is_active', true)
        ->orderBy('account_code')
        ->get();

    return view('auth.journal_entries.create', compact('accounts'));
  }

  public function store(Request $request) {
    $request->validate([
      'entry_date'         => ['required', 'date'],
      'lines.*.account_id' => ['required', 'exists:accounts,id'],
      'lines.*.debit'      => ['nullable', 'numeric', 'min:0'],
      'lines.*.credit'     => ['nullable', 'numeric', 'min:0'],
    ]);

    $totalDebit = collect($request->lines)->sum('debit');
    $totalCredit = collect($request->lines)->sum('credit');

    if ($totalDebit != $totalCredit) {
      return back()->withErrors(['balance' => 'Debit and Credit must be equal']);
    }

    DB::transaction(function () use ($request) {
      $journalEntry = JournalEntry::create([
        'entry_date'   => $request->entry_date,
        'reference_no' => $request->reference_no,
        'description'  => $request->description,
      ]);

      foreach ($request->lines as $line) {
        JournalEntryLine::create([
          'journal_entry_id' => $journalEntry->id,
          'account_id'       => $line['account_id'],
          'debit'            => $line['debit'] ?? 0,
          'credit'           => $line['credit'] ?? 0,
        ]);
      }
    });

    return redirect()
        ->route('journal-entries.index')
        ->with('success', 'Journal entry created successfully');
  }

  public function edit(JournalEntry $journalEntry) {
    $accounts = Account::where('is_active', true)->get();
    $journalEntry->load('lines');

    return view('auth.journal_entries.edit', compact('journalEntry', 'accounts'));
  }

  public function update(Request $request, JournalEntry $journalEntry) {
    $totalDebit = collect($request->lines)->sum('debit');
    $totalCredit = collect($request->lines)->sum('credit');

    if ($totalDebit != $totalCredit) {
      return back()->withErrors(['balance' => 'Debit and Credit must be equal']);
    }

    DB::transaction(function () use ($request, $journalEntry) {
      $journalEntry->update([
        'entry_date'   => $request->entry_date,
        'reference_no' => $request->reference_no,
        'description'  => $request->description,
      ]);

      $journalEntry->lines()->delete();

      foreach ($request->lines as $line) {
        JournalEntryLine::create([
          'journal_entry_id' => $journalEntry->id,
          'account_id'       => $line['account_id'],
          'debit'            => $line['debit'] ?? 0,
          'credit'           => $line['credit'] ?? 0,
        ]);
      }
    });

    return redirect()
      ->route('journal-entries.index')
      ->with('success', 'Journal entry updated successfully');
  }

  public function destroy(JournalEntry $journalEntry) {
    $journalEntry->delete();
    return back()->with('success', 'Journal entry deleted');
  }
}