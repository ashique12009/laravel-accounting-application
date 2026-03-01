<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountsController extends Controller
{
  public function index()
  {
    $accounts = Account::with('parent')
        ->orderBy('account_code')
        ->get();

    return view('auth.accounts.index', compact('accounts'));
  }

}
