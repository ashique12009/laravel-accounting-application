<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccountRequest extends FormRequest {
  
  public function authorize() {
    return true; // Set to true or implement your auth logic
  }

  public function rules() {
    $accountId = $this->route('account')->id;

    return [
      'account_code' => [
        'required',
        'string',
        Rule::unique('accounts', 'account_code')->ignore($accountId),
      ],
      'account_name' => ['required', 'string'],
      'account_type' => ['required', 'in:asset,liability,capital,revenue,expense'],
      'parent_id'    => ['nullable', 'exists:accounts,id'],
      'is_active'    => ['nullable', 'boolean'],
    ];
  }

  public function messages() {
    return [
      'parent_id.exists' => 'The selected parent account does not exist.',
    ];
  }
}