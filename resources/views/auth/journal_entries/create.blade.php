<x-app-layout>
<x-slot name="header"><h2>Create Journal Entry</h2></x-slot>

<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-2 lg:px-2">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 text-gray-900">
        <form method="POST" action="{{ route('journal-entries.store') }}">
          @csrf
          <div class="flex items-center gap-2">
            <label class="block mb-1">Entry Date</label>
            <input type="date" name="entry_date" class="border p-2 mb-2" required>
            <label class="block mb-1">Reference No</label>
            <input type="text" name="reference_no" class="border p-2 mb-2" placeholder="Reference">
            <label class="block mb-1">Description</label>
            <input type="text" name="description" class="border p-2 mb-2" placeholder="Description">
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
            <tr>
              <td class="border p-2">
                <select name="lines[0][account_id]" class="border p-1">
                  @foreach($accounts as $account)
                    <option value="{{ $account->id }}">
                      {{ $account->account_code }} - {{ $account->account_name }}
                    </option>
                  @endforeach
                </select>
              </td>
              <td class="border p-2"><input name="lines[0][debit]" class="border p-1"></td>
              <td class="border p-2"><input name="lines[0][credit]" class="border p-1"></td>
              <td class="border p-2"></td>
            </tr>
          </table>

          <div class="flex items-center justify-between mt-4 w-full">
            <button type="button" class="bg-gray-200 px-4 py-2 rounded" onclick="addRow()">+ Add Line</button>
            <button class="bg-blue-600 text-white px-4 py-2 ml-auto">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  
</div>

<script>
let index = 1;
function addRow() {
  document.getElementById('lines').insertAdjacentHTML('beforeend', `
  <tr>
    <td class="border p-2"><select name="lines[${index}][account_id]" class="border p-1">@foreach($accounts as $a)<option value="{{ $a->id }}">{{ $a->account_name }}</option>@endforeach</select></td>
    <td class="border p-2"><input name="lines[${index}][debit]" class="border p-1"></td>
    <td class="border p-2"><input name="lines[${index}][credit]" class="border p-1"></td>
    <td class="border p-2"><button type="button" onclick="this.closest('tr').remove()">x</button></td>
  </tr>`);
  index++;
}
</script>
</x-app-layout>