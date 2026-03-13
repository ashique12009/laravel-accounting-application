<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Dashboard') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
          <h3 class="text-sm font-medium text-gray-500">{{ __('Accounts') }}</h3>
          <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $accountsCount }}</p>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
          <h3 class="text-sm font-medium text-gray-500">{{ __('This month revenue') }}</h3>
          <p class="mt-4 text-3xl font-semibold text-gray-900">{{ number_format($revenueAmount, 2) }}</p>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
          <h3 class="text-sm font-medium text-gray-500">{{ __('This month expense') }}</h3>
          <p class="mt-4 text-3xl font-semibold text-gray-900">{{ number_format($expenseAmount, 2) }}</p>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
          <h3 class="text-sm font-medium text-gray-500">{{ __('Total assets') }}</h3>
          <p class="mt-4 text-3xl font-semibold text-gray-900">{{ number_format($assetAmount, 2) }}</p>
        </div>
      </div>

      <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
          {{ __("You're logged in!") }}
        </div>
      </div>
    </div>
  </div>
</x-app-layout>