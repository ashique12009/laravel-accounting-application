<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between">
      <h2 class="font-semibold text-xl">Balance Sheet</h2>
    </div>
  </x-slot>

  <div class="container mx-auto p-6">
    <div class="max-w-7xl mx-auto sm:px-2 lg:px-2">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <form method="GET" action="{{ route('reports.balance-sheet') }}" class="mb-6">
            <div class="flex space-x-4">
              <div>
                <label for="as_of_date" class="block text-sm font-medium">As of Date</label>
                <input type="date" name="as_of_date" id="as_of_date" value="{{ $asOfDate }}" class="mt-1 block w-full border-gray-300 rounded-md">
              </div>
              <div class="flex items-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Generate</button>
              </div>
            </div>
          </form>

          <div class="bg-white shadow rounded p-6">
            <div class="grid grid-cols-2 gap-6">
              <!-- Assets Section -->
              <div>
                <h2 class="text-xl font-semibold mb-4">Assets</h2>
                <table class="w-full table-auto border-collapse border border-gray-300">
                  <thead>
                    <tr class="bg-gray-100">
                      <th class="border border-gray-300 px-4 py-2">Code</th>
                      <th class="border border-gray-300 px-4 py-2">Name</th>
                      <th class="border border-gray-300 px-4 py-2">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($assetReport as $item)
                    <tr>
                      <td class="border border-gray-300 px-4 py-2">{{ $item['code'] }}</td>
                      <td class="border border-gray-300 px-4 py-2">{{ $item['name'] }}</td>
                      <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item['amount'], 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="font-bold bg-gray-50">
                      <td colspan="2" class="border border-gray-300 px-4 py-2">Total Assets</td>
                      <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($totalAssets, 2) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Liabilities & Equity Section -->
              <div>
                <h2 class="text-xl font-semibold mb-4">Liabilities</h2>
                <table class="w-full table-auto border-collapse border border-gray-300 mb-6">
                  <thead>
                    <tr class="bg-gray-100">
                      <th class="border border-gray-300 px-4 py-2">Code</th>
                      <th class="border border-gray-300 px-4 py-2">Name</th>
                      <th class="border border-gray-300 px-4 py-2">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($liabilityReport as $item)
                    <tr>
                      <td class="border border-gray-300 px-4 py-2">{{ $item['code'] }}</td>
                      <td class="border border-gray-300 px-4 py-2">{{ $item['name'] }}</td>
                      <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item['amount'], 2) }}</td>
                    </tr>
                    @endforeach
                    <tr class="font-bold bg-gray-50">
                      <td colspan="2" class="border border-gray-300 px-4 py-2">Total Liabilities</td>
                      <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($totalLiabilities, 2) }}</td>
                    </tr>
                  </tbody>
                </table>

                <h2 class="text-xl font-semibold mb-4">Equity</h2>
                <table class="w-full table-auto border-collapse border border-gray-300">
                  <thead>
                    <tr class="bg-gray-100">
                      <th class="border border-gray-300 px-4 py-2">Code</th>
                      <th class="border border-gray-300 px-4 py-2">Name</th>
                      <th class="border border-gray-300 px-4 py-2">Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($equityReport as $item)
                    <tr>
                      <td class="border border-gray-300 px-4 py-2">{{ $item['code'] }}</td>
                      <td class="border border-gray-300 px-4 py-2">{{ $item['name'] }}</td>
                      <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($item['amount'], 2) }}</td>
                    </tr>
                    @endforeach
                    @if($retainedEarnings != 0)
                    <tr>
                      <td class="border border-gray-300 px-4 py-2">-</td>
                      <td class="border border-gray-300 px-4 py-2">Retained Earnings</td>
                      <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($retainedEarnings, 2) }}</td>
                    </tr>
                    @endif
                    <tr class="font-bold bg-gray-50">
                      <td colspan="2" class="border border-gray-300 px-4 py-2">Total Equity</td>
                      <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($totalEquity, 2) }}</td>
                    </tr>
                  </tbody>
                </table>

                <div class="mt-4 p-4 bg-blue-50 border border-blue-300 rounded">
                  <p class="font-bold">Total Liabilities + Equity: {{ number_format($totalLiabilities + $totalEquity, 2) }}</p>
                </div>
              </div>
            </div>

            <!-- Balance Check -->
            <div class="mt-6 p-4 @if(abs($totalAssets - ($totalLiabilities + $totalEquity)) < 0.01) bg-green-50 border border-green-300 @else bg-red-50 border border-red-300 @endif rounded">
              <p class="font-bold">
                @if(abs($totalAssets - ($totalLiabilities + $totalEquity)) < 0.01)
                  ✓ Balance Sheet is balanced
                @else
                  ✗ Balance Sheet is NOT balanced (Difference: {{ number_format($totalAssets - ($totalLiabilities + $totalEquity), 2) }})
                @endif
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>