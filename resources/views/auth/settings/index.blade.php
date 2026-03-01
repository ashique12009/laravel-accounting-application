<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Settings') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          @if (session('success'))
            <div class="mb-4 font-medium text-sm text-green-600">
              {{ session('success') }}
            </div>
          @endif

          <form method="POST" action="{{ route('settings.fiscal-year.update') }}">
              @csrf

              <!-- Fiscal Year -->
              <div class="mb-4">
                  <label class="block font-medium mb-1">Fiscal Year</label>
                  <input type="number"
                          name="year"
                          value="{{ old('year', $fiscalYear?->year) }}"
                          class="w-full border rounded px-3 py-2"
                          placeholder="2026"
                          required>
              </div>

              <!-- Start Date -->
              <div class="mb-4">
                  <label class="block font-medium mb-1">Start Date</label>
                  <input type="date"
                          name="start_date"
                          value="{{ old('start_date', $fiscalYear?->start_date) }}"
                          class="w-full border rounded px-3 py-2"
                          required>
              </div>

              <!-- End Date -->
              <div class="mb-4">
                  <label class="block font-medium mb-1">End Date</label>
                  <input type="date"
                          name="end_date"
                          value="{{ old('end_date', $fiscalYear?->end_date) }}"
                          class="w-full border rounded px-3 py-2"
                          required>
              </div>

              <!-- Is Active -->
              <div class="mb-6 flex items-center gap-2">
                  <input type="checkbox"
                          name="is_active"
                          value="1"
                          {{ old('is_active', $fiscalYear?->is_active) ? 'checked' : '' }}>
                  <label class="font-medium">Active Fiscal Year</label>
              </div>

              <button type="submit"
                      class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                  Save Settings
              </button>
          </form>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>