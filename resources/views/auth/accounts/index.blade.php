<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between items-center">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Accounts') }}
      </h2>

      <!-- Create Button -->
      <a href="{{ route('accounts.create') }}"
        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Create Account
      </a>
    </div>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-2 lg:px-2">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
              {{ session('success') }}
            </div>
          @endif

          @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
              <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
              <tr>
                <th class="border px-4 py-2 text-left">Code</th>
                <th class="border px-4 py-2 text-left">Name</th>
                <th class="border px-4 py-2 text-left">Type</th>
                <th class="border px-4 py-2 text-left">Parent</th>
                <th class="border px-4 py-2 text-right">Balance</th>
                <th class="border px-4 py-2 text-center">Status</th>
                <th class="border px-4 py-2 text-center">Action</th>
              </tr>
            </thead>

            <tbody>
              @forelse ($accounts as $account)
                <tr class="hover:bg-gray-50">
                  <td class="border px-4 py-2">
                    {{ $account->account_code }}
                  </td>

                  <td class="border px-4 py-2">
                    {{ $account->account_name }}
                  </td>

                  <td class="border px-4 py-2 capitalize">
                    {{ $account->account_type }}
                  </td>

                  <td class="border px-4 py-2">
                    {{ $account->parent?->account_name ?? '-' }}
                  </td>

                  <td class="border px-4 py-2 text-right font-semibold">
                    <span class="{{ $account->balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                      {{ number_format($account->balance, 2) }}
                    </span>
                  </td>

                  <td class="border px-4 py-2 text-center">
                    @if ($account->is_active)
                      <span class="text-green-600 font-semibold">Active</span>
                    @else
                      <span class="text-red-600 font-semibold">Inactive</span>
                    @endif
                  </td>

                  <td class="border px-4 py-2 text-center">
                    <div class="flex justify-center gap-2">

                      <!-- Edit -->
                      <a href="{{ route('accounts.edit', $account->id) }}"
                        class="text-blue-600 hover:underline">
                        Edit
                      </a>

                      <!-- Delete -->
                      <form method="POST"
                          action="{{ route('accounts.destroy', $account->id) }}"
                          onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                          class="text-red-600 hover:underline">
                          Delete
                        </button>
                      </form>

                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6"
                    class="border px-4 py-6 text-center text-gray-500">
                    No accounts found.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>

          <div class="mt-4">
            {{ $accounts->links() }}
          </div>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>