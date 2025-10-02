<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center gap-3">
      <h2 class="font-semibold text-xl">Administrasi — Detail</h2>
      @if (session('ok'))
        <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">{{ session('ok') }}</span>
      @endif
    </div>
  </x-slot>

  @php
    // Fallback sidebar list kalau controller belum mengirim data
    $list = $list ?? \App\Models\Surat::latest()->limit(30)->get();
  @endphp

  <div class="p-0 md:p-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 lg:gap-6">

      {{-- Sidebar daftar --}}
      <aside class="lg:col-span-4 border-r bg-white">
        <div class="p-4 border-b">
          <div class="flex items-center gap-2">
            <h3 class="font-semibold">Waiting For Me</h3>
            <span class="text-xs text-gray-500">Inbox</span>
          </div>
        </div>
        <div class="divide-y max-h-[calc(100vh-12rem)] overflow-y-auto">
          @foreach($list as $row)
            <a href="{{ route('administrasi.surat.show', $row->id) }}"
               class="block p-4 hover:bg-indigo-50/40 {{ $row->id===$surat->id ? 'bg-indigo-50/30' : '' }}">
              <div class="flex items-center justify-between">
                <div class="font-medium">{{ $row->tracking_code }}</div>
                <span class="text-xs rounded-full bg-indigo-100 text-indigo-700 px-2 py-0.5">{{ $row->status }}</span>
              </div>
              <div class="text-sm text-gray-700 line-clamp-1">{{ $row->perihal ?? '-' }}</div>
              <div class="text-xs text-gray-500 mt-1">
                {{ $row->applicant_name }} • {{ $row->email }}
              </div>
            </a>
          @endforeach
        </div>
      </aside>

      {{-- Panel detail --}}
      <section class="lg:col-span-8 bg-white border rounded-none lg:rounded-xl overflow-hidden">
        {{-- Toolbar atas --}}
        <div class="p-3 border-b bg-gray-50 flex items-center gap-2">
          <span class="text-xs rounded-full bg-yellow-100 text-yellow-700 px-2 py-0.5">Action Required</span>
          <div class="ml-auto flex items-center gap-2">
            <a href="{{ route('public.tracking.show', $surat->tracking_code) }}"
               class="text-sm rounded-lg border px-3 py-1.5 hover:bg-gray-50">Lihat Tracking</a>
          </div>
        </div>

        {{-- Konten utama --}}
        <div class="p-6">
          <h1 class="text-xl font-semibold mb-1">{{ $surat->applicant_name }}</h1>
          <div class="text-sm text-gray-600 mb-6">{{ $surat->email }}</div>

          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <div class="text-xs text-gray-500">Kode Tracking</div>
              <div class="font-medium">{{ $surat->tracking_code }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Status</div>
              <div>
                <span class="inline-flex rounded-full bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5">
                  {{ $surat->status }}
                </span>
              </div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Perihal</div>
              <div>{{ $surat->perihal ?? '-' }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Tanggal</div>
              <div>{{ $surat->tanggal_surat?->format('d M Y') ?? '-' }}</div>
            </div>
          </div>

          {{-- Lampiran --}}
          <div class="mt-6">
            <div class="text-sm font-semibold mb-2">File Upload</div>
            @if($surat->files->isEmpty())
              <p class="text-sm text-gray-500">Tidak ada lampiran.</p>
            @else
              <div class="space-y-2">
                @foreach($surat->files as $f)
                  <div class="flex items-center justify-between rounded-lg border px-3 py-2">
                    <div class="text-sm">
                      <div class="font-medium">{{ $f->original_name }}</div>
                      <div class="text-xs text-gray-500">{{ $f->mime ?? 'file' }} • {{ number_format(($f->size ?? 0)/1024, 0) }} KB</div>
                    </div>
                    {{-- link download aman (signed) jika kamu sudah buat routenya) --}}
                    @php
                      $dl = \Illuminate\Support\Facades\URL::signedRoute('dl.surat.file', ['file'=>$f->id], now()->addDays(3));
                    @endphp
                    <a href="{{ $dl }}" class="text-sm rounded-lg border px-3 py-1.5 hover:bg-gray-50">Download</a>
                  </div>
                @endforeach
              </div>
            @endif
          </div>

          {{-- Isi / ringkasan --}}
          <div class="mt-6">
            <div class="text-sm font-semibold mb-2">Ringkasan</div>
            <div class="rounded-lg border bg-gray-50 p-3 text-sm text-gray-700 whitespace-pre-wrap">
              {{ $surat->isi ?? '-' }}
            </div>
          </div>

          {{-- Aksi Administrasi --}}
          <div class="mt-8">
            <div class="text-sm font-semibold mb-2">Approve Finance Step</div>
            <p class="text-sm text-gray-500 mb-3">Please review this submission.</p>

            <form action="{{ route('administrasi.surat.finalize', $surat->id) }}" method="POST" class="rounded-xl border p-3">
              @csrf
              <textarea name="note" rows="3" placeholder="Catatan (opsional)"
                        class="w-full rounded-lg border-gray-300"></textarea>
              <div class="mt-3 flex flex-col sm:flex-row gap-2">
                <a href="{{ url()->previous() }}"
                   class="rounded-lg bg-gray-200 text-gray-700 px-4 py-2 text-center">Deny</a>

                <button formaction="{{ route('administrasi.surat.archive',$surat->id) }}"
                        class="rounded-lg bg-indigo-100 text-indigo-700 px-4 py-2">
                  Approve & Notify Gmail
                </button>

                <button class="rounded-lg bg-green-600 text-white px-4 py-2">Approve</button>
              </div>
            </form>
          </div>
        </div>

        {{-- Riwayat --}}
        <div class="border-t p-6">
          <div class="text-sm font-semibold mb-2">Riwayat Status</div>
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
      </section>

    </div>
  </div>
</x-app-layout>
