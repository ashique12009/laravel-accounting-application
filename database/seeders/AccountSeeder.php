<?php 
namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder {

  public function run(): void {
    // Parents
    $assets = Account::create([
      'account_code' => '1000',
      'account_name' => 'Assets',
      'account_type' => 'asset',
      'is_active'    => true,
    ]);

    $liabilities = Account::create([
      'account_code' => '2000',
      'account_name' => 'Liabilities',
      'account_type' => 'liability',
      'is_active'    => true,
    ]);

    $ownersEquity = Account::create([
      'account_code' => '3000',
      'account_name' => "Owner's Equity",
      'account_type' => 'capital',
      'is_active'    => true,
    ]);

    $revenue = Account::create([
      'account_code' => '4000',
      'account_name' => 'Revenue',
      'account_type' => 'revenue',
      'is_active'    => true,
    ]);

    $expenses = Account::create([
      'account_code' => '5000',
      'account_name' => 'Expenses',
      'account_type' => 'expense',
      'is_active'    => true,
    ]);

    // Children
    Account::insert([
      [
        'account_code' => '1001',
        'account_name' => 'Cash',
        'account_type' => 'asset',
        'parent_id'    => $assets->id,
        'is_active'    => true,
      ],
      [
        'account_code' => '1002',
        'account_name' => 'Bank',
        'account_type' => 'asset',
        'parent_id'    => $assets->id,
        'is_active'    => true,
      ],
      [
        'account_code' => '2001',
        'account_name' => 'Accounts Payable',
        'account_type' => 'liability',
        'parent_id'    => $liabilities->id,
        'is_active'    => true,
      ],
      [
        'account_code' => '4001',
        'account_name' => 'Sales Revenue',
        'account_type' => 'revenue',
        'parent_id'    => $revenue->id,
        'is_active'    => true,
      ],
      [
        'account_code' => '5001',
        'account_name' => 'Rent Expense',
        'account_type' => 'expense',
        'parent_id'    => $expenses->id,
        'is_active'    => true,
      ],
    ]);
  }
}