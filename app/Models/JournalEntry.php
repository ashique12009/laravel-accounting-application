<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model {

  protected $fillable = ['entry_date','reference_no','description'];

  public function lines() {
    return $this->hasMany(JournalEntryLine::class);
  }

  /**
   * Sum of debits for the entry.
   */
  public function getTotalDebitAttribute()
  {
    $lines = $this->relationLoaded('lines')
      ? $this->lines
      : $this->lines()->get();

    return $lines->sum(fn($line) => $line->debit ?? 0);
  }

  /**
   * Sum of credits for the entry.
   */
  public function getTotalCreditAttribute()
  {
    $lines = $this->relationLoaded('lines')
      ? $this->lines
      : $this->lines()->get();

    return $lines->sum(fn($line) => $line->credit ?? 0);
  }

  /**
   * Amount of the transaction. For a balanced entry debit == credit,
   * so we display whichever side has a value.
   */
  public function getTotalAmountAttribute()
  {
    // prefer debit when present, otherwise credit
    return $this->total_debit ?: $this->total_credit;
  }
}