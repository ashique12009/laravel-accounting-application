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
}