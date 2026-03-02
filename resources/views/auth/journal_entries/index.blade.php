<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between">
      <h2 class="font-semibold text-xl">Journal Entries</h2>
      <a href="{{ route('journal-entries.create') }}"
          class="bg-blue-600 text-white px-4 py-2 rounded">
          + Create Journal Entry
      </a>
    </div>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
          <table class="w-full border border-gray-200">
            <thead class="bg-gray-100">
              <tr>
                <th class="border p-2">Date</th>
                <th class="border p-2">Reference</th>
                <th class="border p-2">Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($journalEntries as $entry)
                <tr>
                  <td class="border p-2">{{ $entry->entry_date }}</td>
                  <td class="border p-2">{{ $entry->reference_no }}</td>
                  <td class="border p-2">
                    <a href="{{ route('journal-entries.edit',$entry) }}" class="text-blue-600">Edit</a>
                    <form method="POST" action="{{ route('journal-entries.destroy',$entry) }}" class="inline">
                      @csrf @method('DELETE')
                      <button class="text-red-600 ml-2">Delete</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>