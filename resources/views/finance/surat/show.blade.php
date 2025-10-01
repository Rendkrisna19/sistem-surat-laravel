<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Detail Surat — Finance</h2>
  </x-slot>

  <div class="p-6 space-y-6">
    @if (session('ok'))
      <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-green-800">
        {{ session('ok') }}
      </div>
    @endif

    {{-- Ringkasan --}}
    <div class="rounded-xl border bg-white p-6">
      <div class="grid md:grid-cols-2 gap-4">
        <div>
          <h3 class="text-sm font-medium text-gray-600">Kode Tracking</h3>
          <p class="font-semibold">{{ $surat->tracking_code }}</p>
        </div>
        <div>
          <h3 class="text-sm font-medium text-gray-600">Status</h3>
          <p>
            <span class="inline-flex rounded-full bg-indigo-100 px-2 py-0.5 text-xs text-indigo-700">
              {{ $surat->status }}
            </span>
          </p>
        </div>

        <div>
          <h3 class="text-sm font-medium text-gray-600">Perihal</h3>
          <p>{{ $surat->perihal ?? '-' }}</p>
        </div>
        <div>
          <h3 class="text-sm font-medium text-gray-600">Tanggal Surat</h3>
          <p>{{ $surat->tanggal_surat?->format('d M Y') ?? '-' }}</p>
        </div>
      </div>

      <div class="mt-4">
        <h3 class="text-sm font-medium text-gray-600">Ringkasan/Isi</h3>
        <p class="whitespace-pre-wrap">{{ $surat->isi ?? '-' }}</p>
      </div>
    </div>

    {{-- Pengaju --}}
    <div class="rounded-xl border bg-white p-6">
      <h3 class="mb-2 font-semibold">Data Pengaju</h3>
      <div class="grid md:grid-cols-3 gap-4 text-sm">
        <div><span class="text-gray-600">Nama</span><div class="font-medium">{{ $surat->applicant_name }}</div></div>
        <div><span class="text-gray-600">Email</span><div class="font-medium">{{ $surat->email }}</div></div>
        <div><span class="text-gray-600">Instansi</span><div class="font-medium">{{ $surat->instansi ?? '-' }}</div></div>
      </div>
    </div>

    {{-- Lampiran --}}
    <div class="rounded-xl border bg-white p-6">
      <h3 class="mb-3 font-semibold">Lampiran</h3>
      @if($surat->files->isEmpty())
        <p class="text-gray-500 text-sm">Tidak ada lampiran.</p>
      @else
        <ul class="list-disc pl-5 space-y-1">
          @foreach($surat->files as $f)
            <li>
              <a href="{{ Storage::url($f->path) }}" target="_blank" class="text-indigo-600 hover:underline">
                {{ $f->original_name }} ({{ number_format($f->size/1024,0) }} KB)
              </a>
            </li>
          @endforeach
        </ul>
      @endif
    </div>

    {{-- Aksi --}}
    <div class="rounded-xl border bg-white p-6">
      <h3 class="mb-3 font-semibold">Aksi Finance</h3>

      <form action="{{ route('finance.surat.approve',$surat->id) }}" method="POST" class="flex flex-col md:flex-row gap-3">
        @csrf
        <input type="text" name="note" placeholder="Catatan (opsional)" class="w-full md:w-1/2 rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        <button class="rounded-lg bg-green-600 px-5 py-2 text-white hover:bg-green-700">Approve & Forward ke Akademik</button>
      </form>

      <form action="{{ route('finance.surat.reject',$surat->id) }}" method="POST" class="mt-3 flex flex-col md:flex-row gap-3">
        @csrf
        <input type="text" name="note" placeholder="Alasan penolakan (opsional)" class="w-full md:w-1/2 rounded-lg border-gray-300 focus:ring-red-500 focus:border-red-500">
        <button class="rounded-lg bg-red-600 px-5 py-2 text-white hover:bg-red-700">Reject</button>
      </form>
    </div>

    {{-- Log Status --}}
    <div class="rounded-xl border bg-white p-6">
      <h3 class="mb-3 font-semibold">Riwayat Status</h3>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-left">
            <tr>
              <th class="px-3 py-2">Waktu</th>
              <th class="px-3 py-2">From</th>
              <th class="px-3 py-2">To</th>
              <th class="px-3 py-2">By</th>
              <th class="px-3 py-2">Note</th>
            </tr>
          </thead>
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
</x-app-layout>
