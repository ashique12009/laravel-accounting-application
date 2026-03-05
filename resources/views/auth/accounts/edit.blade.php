<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Edit Account') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-2 lg:px-2">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          {{-- Validation Errors --}}
          @if ($errors->any())
              <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                  <ul class="list-disc list-inside">
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
          @endif

          <form method="POST" action="{{ route('accounts.update', $account->id) }}">
            @csrf
            @method('PUT')

            <!-- Account Code -->
            <div class="mb-4">
              <label class="block font-medium mb-1">Account Code</label>
              <input type="text"
                      name="account_code"
                      value="{{ old('account_code', $account->account_code) }}"
                      class="w-full border rounded px-3 py-2"
                      required>
            </div>

            <!-- Account Name -->
            <div class="mb-4">
              <label class="block font-medium mb-1">Account Name</label>
              <input type="text"
                      name="account_name"
                      value="{{ old('account_name', $account->account_name) }}"
                      class="w-full border rounded px-3 py-2"
                      required>
            </div>

            <!-- Account Type -->
            <div class="mb-4">
              <label class="block font-medium mb-1">Account Type</label>
              <select name="account_type"
                      class="w-full border rounded px-3 py-2"
                      required>
                @foreach (['asset','liability','capital','revenue','expense'] as $type)
                  <option value="{{ $type }}"
                    {{ old('account_type', $account->account_type) === $type ? 'selected' : '' }}>
                    {{ ucfirst($type) }}
                  </option>
                @endforeach
              </select>
            </div>

            <!-- Parent Account -->
            <div class="mb-4">
              <label class="block font-medium mb-1">Parent Account</label>
              <select name="parent_id"
                      class="w-full border rounded px-3 py-2">
                <option value="">None</option>
                @foreach ($accounts as $parent)
                  <option value="{{ $parent->id }}"
                    {{ old('parent_id', $account->parent_id) == $parent->id ? 'selected' : '' }}>
                    {{ $parent->account_code }} - {{ $parent->account_name }}
                  </option>
                @endforeach
              </select>
            </div>

            <!-- Status -->
            <div class="mb-6 flex items-center gap-2">
              <input type="checkbox"
                      name="is_active"
                      value="1"
                      {{ old('is_active', $account->is_active) ? 'checked' : '' }}>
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
                Update Account
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>