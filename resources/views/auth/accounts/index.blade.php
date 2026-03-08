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

          <div class="space-y-8">
            @php
              $sections = [
                ['variable' => 'assets', 'title' => '📊 ASSETS', 'color' => 'bg-blue-50 border-blue-200'],
                ['variable' => 'liabilities', 'title' => '💰 LIABILITIES', 'color' => 'bg-red-50 border-red-200'],
                ['variable' => 'capitals', 'title' => '💼 CAPITAL', 'color' => 'bg-green-50 border-green-200'],
                ['variable' => 'revenues', 'title' => '💵 REVENUE', 'color' => 'bg-purple-50 border-purple-200'],
                ['variable' => 'expenses', 'title' => '📉 EXPENSE', 'color' => 'bg-orange-50 border-orange-200'],
              ];
            @endphp

            @foreach($sections as $section)
              @php $accounts = ${$section['variable']}; @endphp
              @if($accounts && $accounts->isNotEmpty())
                <div class="bg-white rounded-lg shadow-sm border {{ $section['color'] }}">
                  <div class="px-6 py-4 border-b {{ $section['color'] }}">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $section['title'] }}</h3>
                  </div>

                  <div class="p-6">
                    <table class="min-w-full border border-gray-200">
                      <thead class="bg-gray-100">
                        <tr>
                          <th class="border px-4 py-2 text-left">Code</th>
                          <th class="border px-4 py-2 text-left">Name</th>
                          <th class="border px-4 py-2 text-left">Type</th>
                          <th class="border px-4 py-2 text-right">Balance</th>
                          <th class="border px-4 py-2 text-center">Status</th>
                          <th class="border px-4 py-2 text-center">Action</th>
                        </tr>
                      </thead>

                      <tbody>
                        @foreach($accounts as $account)
                          @include('auth.accounts.account-row', [
                            'account' => $account,
                            'level' => 0
                          ])
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              @endif
            @endforeach
          </div>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>