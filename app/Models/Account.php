<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model {
  
  protected $fillable = [
    'account_code',
    'account_name',
    'account_type',
    'parent_id',
    'is_active'
  ];

  public function parent() {
    return $this->belongsTo(Account::class, 'parent_id');
  }

  public function journalEntryLines() {
    return $this->hasMany(JournalEntryLine::class);
  }

  /**
   * Calculate the balance of the account
   * Different account types have different calculation methods
   */
  public function getBalance() {
    $balance = 0;
    
    // Get all journal entry lines for this account
    $lines = JournalEntryLine::where('account_id', $this->id)->get();
    
    // Calculate balance based on account type
    match($this->account_type) {
      'asset' => $balance = $lines->sum('debit') - $lines->sum('credit'),
      'liability' => $balance = $lines->sum('credit') - $lines->sum('debit'),
      'capital' => $balance = $lines->sum('credit') - $lines->sum('debit'),
      'revenue' => $balance = $lines->sum('credit') - $lines->sum('debit'),
      'expense' => $balance = $lines->sum('debit') - $lines->sum('credit'),
      default => $balance = 0
    };
    
    return $balance;
  }
}