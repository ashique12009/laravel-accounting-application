<?php

namespace App\Http\Controllers;

use App\Models\FiscalYear;
use Illuminate\Http\Request;

class SettingsController extends Controller {

  public function index() {
    // First record (system has only one fiscal year)
    $fiscalYear = FiscalYear::first();

    return view('auth.settings.index', compact('fiscalYear'));
  }

  public function updateFiscalYear(Request $request) {
    $data = $request->validate([
      'year'       => ['required', 'digits:4'],
      'start_date' => ['required', 'date'],
      'end_date'   => ['required', 'date', 'after:start_date'],
    ]);

    $data['is_active'] = $request->boolean('is_active');

    // Only ONE record → update or create
    FiscalYear::updateOrCreate(
      ['id' => FiscalYear::value('id')],
      $data
    );

    return redirect()
      ->back()
      ->with('success', 'Fiscal year updated successfully');
  }
}
