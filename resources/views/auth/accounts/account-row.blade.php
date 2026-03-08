<tr class="hover:bg-gray-50 {{ $level > 0 ? 'bg-gray-50' : '' }}">
  <td class="border px-4 py-2">
    <div style="padding-left: {{ $level * 24 }}px;">
      @if($account->children && $account->children->isNotEmpty())
        <span class="inline-block text-gray-500 mr-2">▼</span>
      @else
        <span class="inline-block text-gray-300 mr-2">•</span>
      @endif
      {{ $account->account_code }}
    </div>
  </td>

  <td class="border px-4 py-2">
    <div style="padding-left: {{ $level * 24 }}px; font-weight: {{ $level === 0 ? 'bold' : 'normal' }};">
      {{ $account->account_name }}
    </div>
  </td>

  <td class="border px-4 py-2 capitalize">
    {{ $account->account_type }}
  </td>

  <td class="border px-4 py-2 text-right font-semibold">
    <span class="{{ ($account->total_balance ?? $account->balance) >= 0 ? 'text-green-600' : 'text-red-600' }}">
      {{ number_format($account->total_balance ?? $account->balance, 2) }}
    </span>
  </td>

  <td class="border px-4 py-2 text-center">
    @if ($account->is_active)
      <span class="text-green-600 font-semibold">Active</span>
    @else
      <span class="text-red-600 font-semibold">Inactive</span>
    @endif
  </td>

  <td class="border px-4 py-2 text-center">
    <div class="flex justify-center align-items-center gap-2">
      <!-- Edit -->
      <a href="{{ route('accounts.edit', $account->id) }}"
        class="text-blue-600 hover:underline text-sm">
        Edit
      </a>

      <!-- Delete -->
      <form method="POST"
          action="{{ route('accounts.destroy', $account->id) }}"
          onsubmit="return confirm('Are you sure?')"
          class="inline">
        @csrf
        @method('DELETE')

        <button type="submit"
          class="text-red-600 hover:underline text-sm">
          Delete
        </button>
      </form>
    </div>
  </td>
</tr>

@if($account->children && $account->children->isNotEmpty())
  @foreach($account->children as $child)
    @include('auth.accounts.account-row', [
      'account' => $child,
      'level' => $level + 1
    ])
  @endforeach
@endif
