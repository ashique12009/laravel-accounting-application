<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Models\Account;
use Illuminate\Http\Request;

class AccountsController extends Controller {

  public function index() {
    $accounts = Account::with('parent')
        ->orderBy('account_code')
        ->paginate(30);

    // Add balance to each account
    $accounts->getCollection()->transform(function ($account) {
      $account->balance = $account->getBalance();
      return $account;
    });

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

  public function edit(Account $account) {
    // Parent list → নিজের record বাদ
    $accounts = Account::where('id', '!=', $account->id)
      ->orderBy('account_code')
      ->get();

    return view('auth.accounts.edit', compact('account', 'accounts'));
  }

  public function update(UpdateAccountRequest $request, Account $account) {
    $data = $request->validated();

    // Prevent self as parent
    if (($data['parent_id'] ?? null) == $account->id) {
      return back()->withErrors(['parent_id' => 'Account cannot be its own parent']);
    }

    // Ensure boolean value for is_active
    $data['is_active'] = $request->boolean('is_active');

    $account->update($data);

    return redirect()
        ->route('accounts.index')
        ->with('success', 'Account updated successfully');
  }

  public function destroy(Account $account) {
    $account->delete();

    return redirect()
      ->route('accounts.index')
      ->with('success', 'Account deleted successfully');
  }
}