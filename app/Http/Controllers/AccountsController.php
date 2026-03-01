<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Models\Account;
use Illuminate\Http\Request;

class AccountsController extends Controller {

  public function index() {
    $accounts = Account::with('parent')
        ->orderBy('account_code')
        ->get();

    return view('auth.accounts.index', compact('accounts'));
  }

  public function create() {
    $accounts = Account::orderBy('account_code')->get();

    return view('auth.accounts.create', compact('accounts'));
  }

  public function store(StoreAccountRequest $request) {
    Account::create([
      'account_code' => $request->account_code,
      'account_name' => $request->account_name,
      'account_type' => $request->account_type,
      'parent_id'    => $request->parent_id,
      'is_active'    => $request->boolean('is_active'),
    ]);

    return redirect()
      ->route('accounts.index')
      ->with('success', 'Account created successfully');
  }

  public function destroy(Account $account) {
    $account->delete();

    return redirect()
      ->route('accounts.index')
      ->with('success', 'Account deleted successfully');
  }
}