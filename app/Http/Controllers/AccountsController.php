<?php

namespace App\Http\Controllers;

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

  public function store(Request $request) {
    $data = $request->validate([
      'account_code' => ['required', 'string', 'unique:accounts,account_code'],
      'account_name' => ['required', 'string'],
      'account_type' => ['required', 'in:asset,liability,capital,revenue,expense'],
      'parent_id'    => ['nullable', 'exists:accounts,id'],
    ]);

    $data['is_active'] = $request->boolean('is_active');

    Account::create($data);

    return redirect()
        ->route('accounts.index')
        ->with('success', 'Account created successfully');
  }
}