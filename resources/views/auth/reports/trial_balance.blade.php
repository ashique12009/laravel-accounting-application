<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between">
      <h2 class="font-semibold text-xl">Trial Balance</h2>
    </div>
  </x-slot>

  <div class="container py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <form method="GET" class="row g-3 mb-4">

            <div class="col-md-4">
              <label>From Date</label>
              <input type="date" name="from_date"
                    value="{{ $fromDate }}"
                    class="form-control">
            </div>

            <div class="col-md-4">
              <label>To Date</label>
              <input type="date" name="to_date"
                    value="{{ $toDate }}"
                    class="form-control">
            </div>

            <div class="col-md-4 align-self-end">
              <button class="btn btn-primary w-100">
                Filter
              </button>
            </div>

          </form>

          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Account Code</th>
                <th>Account Name</th>
                <th class="text-end">Debit</th>
                <th class="text-end">Credit</th>
              </tr>
            </thead>
            <tbody>
              @foreach($report as $row)
              <tr>
                <td>{{ $row['code'] }}</td>
                <td>{{ $row['name'] }}</td>
                <td class="text-end">
                  {{ number_format($row['debit'], 2) }}
                </td>
                <td class="text-end">
                  {{ number_format($row['credit'], 2) }}
                </td>
              </tr>
              @endforeach
            </tbody>
            <tfoot>
              <tr>
                <th colspan="2" class="text-end">Total</th>
                <th class="text-end">
                  {{ number_format($totalDebit, 2) }}
                </th>
                <th class="text-end">
                  {{ number_format($totalCredit, 2) }}
                </th>
              </tr>
            </tfoot>
          </table>

          @if($totalDebit == $totalCredit)
            <div class="alert alert-success">
              Trial Balance Matched ✔
            </div>
          @else
            <div class="alert alert-danger">
              Trial Balance Not Matched ❌
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</x-app-layout>