<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Edit Journal Entry</h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-2 lg:px-2">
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

          <form method="POST" action="{{ route('journal-entries.update', $journalEntry) }}">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-2 mb-4">
              <div>
                <label class="block mb-1">Entry Date</label>
                <input type="date" name="entry_date"
                      value="{{ $journalEntry->entry_date }}"
                      class="border p-2" required>
              </div>

              <div>
                <label class="block mb-1">Reference No</label>
                <input type="text" name="reference_no"
                      value="{{ $journalEntry->reference_no }}"
                      class="border p-2">
              </div>

              <div>
                <label class="block mb-1">Description</label>
                <input type="text" name="description"
                      value="{{ $journalEntry->description }}"
                      class="border p-2 w-full">
              </div>
            </div>

            <table class="w-full mb-4 border" id="lines">
              <thead class="bg-gray-100">
                <tr>
                  <th class="border p-2">Account</th>
                  <th class="border p-2">Debit</th>
                  <th class="border p-2">Credit</th>
                  <th class="border p-2"></th>
                </tr>
              </thead>
              <tbody>

                @foreach($journalEntry->lines as $i => $line)
                  <tr>
                    <td class="border p-2">
                      <select name="lines[{{ $i }}][account_id]" class="border p-1 w-full">
                        @foreach($accounts as $account)
                          <option value="{{ $account->id }}"
                            {{ $account->id == $line->account_id ? 'selected' : '' }}>
                            {{ $account->account_code }} - {{ $account->account_name }}
                          </option>
                        @endforeach
                      </select>
                    </td>

                    <td class="border p-2">
                      <input type="number" step="0.01"
                        name="lines[{{ $i }}][debit]"
                        value="{{ $line->debit }}"
                        class="border p-1 w-full">
                    </td>

                    <td class="border p-2">
                      <input type="number" step="0.01"
                        name="lines[{{ $i }}][credit]"
                        value="{{ $line->credit }}"
                        class="border p-1 w-full">
                    </td>

                    <td class="border p-2 text-center">
                      <button type="button"
                        onclick="this.closest('tr').remove()"
                        class="text-red-600">x</button>
                    </td>
                  </tr>
                @endforeach

              </tbody>
            </table>

            <div class="flex justify-between mt-4">
              <button type="button"
                      class="bg-gray-200 px-4 py-2 rounded"
                      onclick="addRow()">
                + Add Line
              </button>

              <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Update
              </button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>

<script>
let index = {{ $journalEntry->lines->count() }};

function addRow() {
  document.querySelector('#lines tbody').insertAdjacentHTML('beforeend', `
    <tr>
      <td class="border p-2">
        <select name="lines[${index}][account_id]" class="border p-1 w-full">
          @foreach($accounts as $a)
            <option value="{{ $a->id }}">
              {{ $a->account_code }} - {{ $a->account_name }}
            </option>
          @endforeach
        </select>
      </td>

      <td class="border p-2">
        <input type="number" step="0.01"
               name="lines[${index}][debit]"
               class="border p-1 w-full">
      </td>

      <td class="border p-2">
        <input type="number" step="0.01"
               name="lines[${index}][credit]"
               class="border p-1 w-full">
      </td>

      <td class="border p-2 text-center">
        <button type="button"
                onclick="this.closest('tr').remove()"
                class="text-red-600">x</button>
      </td>
    </tr>
  `);

  index++;
}
</script>

</x-app-layout>