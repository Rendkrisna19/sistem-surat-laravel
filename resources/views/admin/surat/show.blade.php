<x-admin-layout>
  <x-slot name="header"><div class="text-lg font-semibold">Detail Surat</div></x-slot>

  @if (session('ok'))
    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-green-800">{{ session('ok') }}</div>
  @endif

  <div class="grid lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 space-y-4">
      <div class="rounded-xl border bg-white p-6">
        <div class="grid md:grid-cols-2 gap-4">
          <div><span class="text-xs text-gray-600">Kode</span><div class="font-semibold">{{ $surat->tracking_code }}</div></div>
          <div><span class="text-xs text-gray-600">Status</span><div><span class="inline-flex rounded-full bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5">{{ $surat->status }}</span></div></div>
          <div><span class="text-xs text-gray-600">Perihal</span><div>{{ $surat->perihal ?? '-' }}</div></div>
          <div><span class="text-xs text-gray-600">Tanggal</span><div>{{ $surat->tanggal_surat?->format('d M Y') ?? '-' }}</div></div>
        </div>
        <div class="mt-4"><span class="text-xs text-gray-600">Isi</span><p class="whitespace-pre-wrap">{{ $surat->isi ?? '-' }}</p></div>
      </div>

      <div class="rounded-xl border bg-white p-6">
        <h3 class="mb-3 font-semibold">Lampiran</h3>
        @if($surat->files->isEmpty())
          <p class="text-gray-500 text-sm">Tidak ada lampiran.</p>
        @else
          <ul class="list-disc pl-5 space-y-1">
            @foreach($surat->files as $f)
              <li>
                <a href="{{ Storage::url($f->path) }}" target="_blank" class="text-brand-600 hover:underline">
                  {{ $f->original_name }}
                </a>
              </li>
            @endforeach
          </ul>
        @endif
      </div>

      <div class="rounded-xl border bg-white p-6">
        <h3 class="mb-3 font-semibold">Riwayat Status</h3>
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left"><tr><th class="px-3 py-2">Waktu</th><th class="px-3 py-2">From</th><th class="px-3 py-2">To</th><th class="px-3 py-2">By</th><th class="px-3 py-2">Note</th></tr></thead>
            <tbody>
              @forelse($surat->logs as $log)
                <tr class="border-t">
                  <td class="px-3 py-2 text-gray-500">{{ $log->created_at->format('d M Y H:i') }}</td>
                  <td class="px-3 py-2">{{ $log->from_status ?? '-' }}</td>
                  <td class="px-3 py-2 font-medium">{{ $log->to_status }}</td>
                  <td class="px-3 py-2">{{ optional($log->user)->name ?? '-' }}</td>
                  <td class="px-3 py-2">{{ $log->note ?? '-' }}</td>
                </tr>
              @empty
                <tr><td colspan="5" class="px-3 py-6 text-center text-gray-500">Belum ada log.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="space-y-4">
      <div class="rounded-xl border bg-white p-6">
        <h3 class="mb-3 font-semibold">Pengaju</h3>
        <div class="text-sm space-y-2">
          <div><span class="text-gray-600">Nama</span><div class="font-medium">{{ $surat->applicant_name }}</div></div>
          <div><span class="text-gray-600">Email</span><div class="font-medium">{{ $surat->email }}</div></div>
          <div><span class="text-gray-600">Instansi</span><div class="font-medium">{{ $surat->instansi ?? '-' }}</div></div>
        </div>
      </div>
  <div class="rounded-xl border bg-white p-6">
    <h3 class="mb-3 font-semibold">Unduhan</h3>
    <div class="space-y-2">
      <a href="{{ route('admin.surat.download.zip', $surat->id) }}"
         class="w-full inline-flex items-center justify-center gap-2 rounded-lg border px-4 py-2 hover:bg-gray-50">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/></svg>
        Download Lampiran (ZIP)
      </a>

      <a href="{{ route('admin.surat.download.pdf', $surat->id) }}"
         class="w-full inline-flex items-center justify-center gap-2 rounded-lg border px-4 py-2 hover:bg-gray-50">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v4.5a1.5 1.5 0 01-1.5 1.5h-12a1.5 1.5 0 01-1.5-1.5v-12A1.5 1.5 0 016 5.25h4.5M19.5 14.25L12 6.75M19.5 14.25H15a1.5 1.5 0 01-1.5-1.5V8.25"/></svg>
        Download Ringkasan (PDF)
      </a>
    </div>
  </div>
      <form action="{{ route('admin.surat.destroy',$surat->id) }}" method="POST" onsubmit="return confirm('Hapus surat ini?');" class="rounded-xl border bg-white p-6">
        @csrf @method('DELETE')
        <h3 class="mb-3 font-semibold">Aksi Admin</h3>
        <button class="w-full rounded-lg bg-red-600 text-white py-2 hover:bg-red-700">Hapus Surat</button>
      </form>
    </div>
  </div>
</x-admin-layout>
