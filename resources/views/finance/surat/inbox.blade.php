<x-app-layout>
  @push('head')
    <style>
      .badge{
        display:inline-flex;align-items:center;gap:.4rem;
        border-radius:9999px;padding:.15rem .5rem;font-size:.7rem;
      }
      .badge-indigo{background:#e0e7ff;color:#4338ca}
      .table-wrap{overflow:hidden;border-radius:1rem;border:1px solid #e5e7eb;background:#fff;box-shadow:0 1px 2px rgba(0,0,0,.04)}
      thead th{font-weight:600;color:#374151}
      tbody tr:hover{background:#f9fafb}
    </style>
  @endpush>

  <x-slot name="header">
    <h2 class="font-semibold text-xl">Inbox Surat — Finance</h2>
  </x-slot>

  <div class="p-6 space-y-4">
    @if (session('ok'))
      <div class="mb-2 rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-green-800">
        {{ session('ok') }}
      </div>
    @endif

    <div class="table-wrap">
      <div class="overflow-x-auto">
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
                <td class="px-4 py-3">
                  {{ $row->applicant_name }}
                  <span class="text-gray-500">({{ $row->email }})</span>
                </td>
                <td class="px-4 py-3">
                  <span class="badge badge-indigo">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                    {{ $row->status }}
                  </span>
                </td>
                <td class="px-4 py-3 text-gray-500">{{ $row->created_at->format('d M Y H:i') }}</td>
                <td class="px-4 py-3 text-right">
                  <a href="{{ route('finance.surat.show',$row->id) }}" class="rounded-lg border px-3 py-1.5 hover:bg-gray-50">Detail</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-10 text-center text-gray-500">Belum ada surat menunggu.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-2">
      {{ $data->links() }}
    </div>
  </div>
</x-app-layout>
