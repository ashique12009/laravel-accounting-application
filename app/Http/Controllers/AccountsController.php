<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Models\Account;
use Illuminate\Http\Request;

class AccountsController extends Controller {

  public function index() {
    // Get all accounts with their relationships
    $allAccounts = Account::with(['parent', 'journalEntryLines'])
      ->orderBy('account_code')
      ->get();

    // Separate queries for each account type
    $assets = $this->buildAccountTree($allAccounts->where('account_type', 'asset'));
    $liabilities = $this->buildAccountTree($allAccounts->where('account_type', 'liability'));
    $capitals = $this->buildAccountTree($allAccounts->where('account_type', 'capital'));
    $revenues = $this->buildAccountTree($allAccounts->where('account_type', 'revenue'));
    $expenses = $this->buildAccountTree($allAccounts->where('account_type', 'expense'));

    return view('auth.accounts.index', compact(
      'assets',
      'liabilities', 
      'capitals',
      'revenues',
      'expenses'
    ));
  }

  private function buildAccountTree($accountsOfType) {
    // Get all accounts of this type
    $allAccountsOfType = $accountsOfType->values();
    
    // Find root accounts (accounts whose parent is not in this type collection)
    $rootAccounts = $allAccountsOfType->filter(function($account) use ($allAccountsOfType) {
      if ($account->parent_id === null) {
        return true; // This is a root account
      }
      // Check if parent exists in this type's accounts
      return !$allAccountsOfType->contains('id', $account->parent_id);
    });
    
    return $rootAccounts->map(function($account) use ($allAccountsOfType) {
      // For root accounts, balance is 0, total_balance is sum of subtree
      $account->balance = 0;
      $account->level = 0;
      
      // Find direct children of this account
      $children = $allAccountsOfType->where('parent_id', $account->id)->values();
      if ($children->isNotEmpty()) {
        $account->children = $children->map(function($child) use ($allAccountsOfType) {
          return $this->buildAccountTreeForAccount($child, $allAccountsOfType);
        });
        // Add indentation level to children
        foreach ($account->children as $child) {
          $this->addLevel($child, 1);
        }
        
        // Calculate total balance for this account (own balance + sum of all children balances)
        $account->total_balance = $account->getBalance(); // Start with own balance
        foreach ($account->children as $child) {
          $account->total_balance += $child->total_balance ?? $child->balance;
        }
      } else {
        $account->children = collect();
        $account->total_balance = $account->getBalance();
      }

      dd($account);
      
      return $account;
    });
  }

  private function buildAccountTreeForAccount($account, $allAccountsOfType) {
    // Find direct children of this account
    $children = $allAccountsOfType->where('parent_id', $account->id)->values();
    if ($children->isNotEmpty()) {
      $account->children = $children->map(function($child) use ($allAccountsOfType) {
        return $this->buildAccountTreeForAccount($child, $allAccountsOfType);
      });
      
      // Calculate total balance for this account (own balance + sum of all children balances)
      $account->total_balance = $account->getBalance(); // Start with own balance
      foreach ($account->children as $child) {
        $account->total_balance += $child->total_balance ?? $child->balance;
      }
    } else {
      $account->children = collect();
      $account->total_balance = $account->getBalance();
    }
    
    return $account;
  }

  private function addLevel(&$account, $level) {
    $account->level = $level;
    if (isset($account->children) && $account->children->isNotEmpty()) {
      foreach ($account->children as $child) {
        $this->addLevel($child, $level + 1);
      }
    }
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