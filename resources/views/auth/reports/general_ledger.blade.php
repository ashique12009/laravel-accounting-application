<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between">
      <h2 class="font-semibold text-xl">General Ledger</h2>
    </div>
  </x-slot>

  <div class="container py-12">
    <div class="max-w-7xl mx-auto sm:px-2 lg:px-2">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <form method="GET" class="row g-3 mb-4">
            <div class="col-md-3">
              <label>Account</label>
              <select name="account_id" class="form-control" required>
                <option value="">Select Account</option>
                @foreach($accounts as $account)
                  <option value="{{ $account->id }}"
                    {{ $accountId == $account->id ? 'selected' : '' }}>
                    {{ $account->account_code }} - {{ $account->account_name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-3">
              <label>From Date</label>
              <input type="date" name="from_date"
                    value="{{ $fromDate }}"
                    class="form-control">
            </div>

            <div class="col-md-3">
              <label>To Date</label>
              <input type="date" name="to_date"
                    value="{{ $toDate }}"
                    class="form-control">
            </div>

            <div class="col-md-3 align-self-end">
              <button class="btn btn-primary w-100">
                Filter
              </button>
            </div>
          </form>

          @if($lines->count() > 0)
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Reference</th>
                  <th>Debit</th>
                  <th>Credit</th>
                  <th>Running Balance</th>
                </tr>
              </thead>
              <tbody>
                @if($fromDate)
                  <tr>
                    <td colspan="4"><strong>Opening Balance</strong></td>
                    <td class="text-end">
                      <strong>{{ number_format($openingBalance, 2) }}</strong>
                    </td>
                  </tr>
                @endif
                @foreach($lines as $line)
                  <tr>
                    <td>{{ $line->journalEntry->entry_date }}</td>
                    <td>{{ $line->journalEntry->reference_no }}</td>
                    <td class="text-end">
                      {{ number_format($line->debit, 2) }}
                    </td>
                    <td class="text-end">
                      {{ number_format($line->credit, 2) }}
                    </td>
                    <td class="text-end">
                      {{ number_format($line->running_balance, 2) }}
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          @elseif($accountId)
            <div class="alert alert-warning">
              No transactions found for selected filter.
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</x-app-layout>