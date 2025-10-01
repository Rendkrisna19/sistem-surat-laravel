<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Inbox Surat — Finance</h2>
  </x-slot>

  <div class="p-6">
    @if (session('ok'))
      <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-green-800">
        {{ session('ok') }}
      </div>
    @endif

    <div class="overflow-x-auto rounded-xl border bg-white">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-left">
          <tr>
            <th class="px-4 py-3">Kode</th>
            <th class="px-4 py-3">Perihal</th>
            <th class="px-4 py-3">Pengaju</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Masuk</th>
            <th class="px-4 py-3"></th>
          </tr>
        </thead>
        <tbody>
          @forelse($data as $row)
            <tr class="border-t">
              <td class="px-4 py-3 font-medium">{{ $row->tracking_code }}</td>
              <td class="px-4 py-3">{{ $row->perihal ?? '-' }}</td>
              <td class="px-4 py-3">{{ $row->applicant_name }} <span class="text-gray-500">({{ $row->email }})</span></td>
              <td class="px-4 py-3">
                <span class="inline-flex rounded-full bg-indigo-100 px-2 py-0.5 text-xs text-indigo-700">
                  {{ $row->status }}
                </span>
              </td>
              <td class="px-4 py-3 text-gray-500">{{ $row->created_at->format('d M Y H:i') }}</td>
              <td class="px-4 py-3 text-right">
                <a href="{{ route('finance.surat.show',$row->id) }}" class="rounded-lg border px-3 py-1.5 hover:bg-gray-50">Detail</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-4 py-10 text-center text-gray-500">Belum ada surat menunggu.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $data->links() }}
    </div>
  </div>
</x-app-layout>
