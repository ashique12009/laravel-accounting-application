<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Create Account') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
              <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('accounts.store') }}">
            @csrf

            <!-- Account Code -->
            <div class="mb-4">
              <label class="block font-medium mb-1">Account Code</label>
              <input type="text"
                      name="account_code"
                      value="{{ old('account_code') }}"
                      class="w-full border rounded px-3 py-2"
                      placeholder="1001"
                      required>
            </div>

            <!-- Account Name -->
            <div class="mb-4">
              <label class="block font-medium mb-1">Account Name</label>
              <input type="text"
                      name="account_name"
                      value="{{ old('account_name') }}"
                      class="w-full border rounded px-3 py-2"
                      placeholder="Cash"
                      required>
            </div>

            <!-- Account Type -->
            <div class="mb-4">
              <label class="block font-medium mb-1">Account Type</label>
              <select name="account_type"
                      class="w-full border rounded px-3 py-2"
                      required>
                <option value="">Select Type</option>
                <option value="asset">Asset</option>
                <option value="liability">Liability</option>
                <option value="capital">Capital</option>
                <option value="revenue">Revenue</option>
                <option value="expense">Expense</option>
              </select>
            </div>

            <!-- Parent Account -->
            <div class="mb-4">
              <label class="block font-medium mb-1">Parent Account (Optional)</label>
              <select name="parent_id"
                      class="w-full border rounded px-3 py-2">
                <option value="">None</option>
                @foreach ($accounts as $account)
                    <option value="{{ $account->id }}">
                        {{ $account->account_code }} - {{ $account->account_name }}
                    </option>
                @endforeach
              </select>
            </div>

            <!-- Status -->
            <div class="mb-6 flex items-center gap-2">
              <input type="checkbox"
                      name="is_active"
                      value="1"
                      checked>
              <label class="font-medium">Active</label>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-2">
              <a href="{{ route('accounts.index') }}"
                class="px-4 py-2 border rounded">
                Cancel
              </a>

              <button type="submit"
                      class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Save Account
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>