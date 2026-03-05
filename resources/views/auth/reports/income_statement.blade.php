<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between">
      <h2 class="font-semibold text-xl">Income Statement</h2>
    </div>
  </x-slot>

  <div class="container mx-auto p-6">
    <div class="max-w-7xl mx-auto sm:px-2 lg:px-2">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
          <form method="GET" action="{{ route('reports.income-statement') }}" class="mb-6">
            <div class="flex space-x-4">
              <div>
                <label for="from_date" class="block text-sm font-medium">From Date</label>
                <input type="date" name="from_date" id="from_date" value="{{ $fromDate }}" class="mt-1 block w-full border-gray-300 rounded-md">
              </div>
              <div>
                <label for="to_date" class="block text-sm font-medium">To Date</label>
                <input type="date" name="to_date" id="to_date" value="{{ $toDate }}" class="mt-1 block w-full border-gray-300 rounded-md">
              </div>
              <div class="flex items-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Generate</button>
              </div>
            </div>
          </form>

          <div class="bg-white shadow rounded p-6">
            <h2 class="text-xl font-semibold mb-4">Revenues</h2>
            <table class="w-full table-auto border-collapse border border-gray-300">
              <thead>
                <tr class="bg-gray-100">
                  <th class="border border-gray-300 px-4 py-2">Code</th>
                  <th class="border border-gray-300 px-4 py-2">Name</th>
                  <th class="border border-gray-300 px-4 py-2">Amount</th>
                </tr>
              </thead>
              <tbody>
                @foreach($revenueReport as $item)
                <tr>
                  <td class="border border-gray-300 px-4 py-2">{{ $item['code'] }}</td>
                  <td class="border border-gray-300 px-4 py-2">{{ $item['name'] }}</td>
                  <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item['amount'], 2) }}</td>
                </tr>
                @endforeach
                <tr class="font-bold">
                  <td colspan="2" class="border border-gray-300 px-4 py-2">Total Revenues</td>
                  <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($totalRevenue, 2) }}</td>
                </tr>
              </tbody>
            </table>

            <h2 class="text-xl font-semibold mb-4 mt-6">Expenses</h2>
            <table class="w-full table-auto border-collapse border border-gray-300">
              <thead>
                <tr class="bg-gray-100">
                  <th class="border border-gray-300 px-4 py-2">Code</th>
                  <th class="border border-gray-300 px-4 py-2">Name</th>
                  <th class="border border-gray-300 px-4 py-2">Amount</th>
                </tr>
              </thead>
              <tbody>
                @foreach($expenseReport as $item)
                <tr>
                  <td class="border border-gray-300 px-4 py-2">{{ $item['code'] }}</td>
                  <td class="border border-gray-300 px-4 py-2">{{ $item['name'] }}</td>
                  <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item['amount'], 2) }}</td>
                </tr>
                @endforeach
                <tr class="font-bold">
                  <td colspan="2" class="border border-gray-300 px-4 py-2">Total Expenses</td>
                  <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($totalExpense, 2) }}</td>
                </tr>
              </tbody>
            </table>

            <div class="mt-6">
              <p class="text-lg font-bold">Net Income: {{ number_format($netIncome, 2) }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>