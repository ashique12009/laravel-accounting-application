<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccountRequest extends FormRequest {
  
  public function authorize(): bool {
    // চাইলে এখানে policy check দিতে পারো
    return true;
  }

  public function rules(): array {
    return [
      'account_code' => ['required', 'string', 'unique:accounts,account_code'],
      'account_name' => ['required', 'string'],
      'account_type' => ['required', 'in:asset,liability,capital,revenue,expense'],
      'parent_id'    => ['nullable', 'exists:accounts,id'],
      'is_active'    => ['nullable', 'boolean'],
    ];
  }

  public function messages(): array {
    return [
      'account_code.required' => 'Account code is required.',
      'account_code.unique'   => 'This account code already exists.',
      'account_name.required' => 'Account name is required.',
      'account_type.required' => 'Account type is required.',
      'account_type.in'       => 'Invalid account type selected.',
    ];
  }
}