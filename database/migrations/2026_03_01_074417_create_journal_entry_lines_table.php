<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void {
    Schema::create('journal_entry_lines', function (Blueprint $table) {
      $table->id();
      $table->foreignId('journal_entry_id')
            ->constrained()
            ->cascadeOnDelete();

      $table->foreignId('account_id')
            ->constrained()
            ->restrictOnDelete();

      $table->decimal('debit', 15, 2)->default(0);
      $table->decimal('credit', 15, 2)->default(0);

      $table->timestamps();

      // Business Rule: Either debit OR credit
      // $table->check('(debit > 0 AND credit = 0) OR (credit > 0 AND debit = 0)');
    });

    // CHECK constraint add করা হচ্ছে raw SQL দিয়ে
    // DB::statement("
    //     ALTER TABLE journal_entry_lines
    //     ADD CONSTRAINT chk_debit_credit
    //     CHECK (
    //         (debit > 0 AND credit = 0)
    //         OR
    //         (credit > 0 AND debit = 0)
    //     )
    // ");
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void {
    Schema::dropIfExists('journal_entry_lines');
  }
};
