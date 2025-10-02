<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center gap-3">
      <h2 class="font-semibold text-xl">Inbox — Akademik</h2>
      @if (session('ok'))
        <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">{{ session('ok') }}</span>
      @endif
    </div>
  </x-slot>

  <div class="p-0 md:p-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 lg:gap-6">

      <aside class="lg:col-span-4 border-r bg-white">
        <div class="p-4 border-b">
          <div class="flex items-center gap-2">
            <h3 class="font-semibold">Waiting For Me</h3>
            <span class="text-xs text-gray-500">Inbox</span>
          </div>
        </div>

        <div class="divide-y max-h-[calc(100vh-12rem)] overflow-y-auto">
          @forelse($data as $row)
            <a href="{{ route('akademik.surat.show', $row->id) }}" class="block p-4 hover:bg-indigo-50/40">
              <div class="flex items-center justify-between">
                <div class="font-medium">{{ $row->tracking_code }}</div>
                <span class="text-xs rounded-full bg-indigo-100 text-indigo-700 px-2 py-0.5">{{ $row->status }}</span>
              </div>
              <div class="text-sm text-gray-700 line-clamp-1">{{ $row->perihal ?? '-' }}</div>
              <div class="text-xs text-gray-500 mt-1">{{ $row->applicant_name }} • {{ $row->email }}</div>
            </a>
          @empty
            <div class="p-6 text-center text-gray-500">Tidak ada surat.</div>
          @endforelse
        </div>

        <div class="p-3 border-t">
          {{ $data->withQueryString()->links() }}
        </div>
      </aside>

      <section class="lg:col-span-8 bg-gray-50 min-h-[60vh] grid place-items-center">
        <div class="text-center text-gray-500">
          <div class="text-2xl mb-1">📬</div>
          <p>Pilih salah satu surat di kiri untuk melihat detail.</p>
        </div>
      </section>

    </div>
  </div>
</x-app-layout>
