<x-public-layout :title="'Tracking Surat'">
  <section class="max-w-3xl mx-auto bg-white rounded-2xl border shadow-sm p-6">
    <div class="flex items-start justify-between gap-4">
      <div>
        <h1 class="text-xl font-semibold">Tracking Surat</h1>
        <p class="text-sm text-gray-600">
          Kode: <b>{{ $surat->tracking_code }}</b>
          <span class="mx-2">•</span>
          Status saat ini: 
          <span class="inline-flex rounded-full bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5">{{ $surat->status }}</span>
        </p>
      </div>
      <div class="text-right">
        <p class="text-xs text-gray-500">Progress</p>
        <div class="w-40 h-2 bg-gray-100 rounded-full overflow-hidden">
          <div class="h-full bg-brand-600" style="width: {{ $progressPct }}%"></div>
        </div>
        <div class="mt-1 text-xs text-gray-600">{{ $progressPct }}%</div>
      </div>
    </div>

    {{-- Timeline --}}
    <ol class="mt-6 relative border-s">
      @foreach($steps as $i => $it)
        @php
          $dotClass = match($it['state']) {
            'done'    => 'bg-green-600 text-white',
            'current' => 'bg-brand-600 text-white animate-pulse',
            default   => 'bg-gray-300',
          };
        @endphp
        <li class="mb-8 ms-6">
          <span class="absolute -start-3 flex h-6 w-6 items-center justify-center rounded-full ring-8 ring-white {{ $dotClass }}">
            {{ $i+1 }}
          </span>
          <div class="flex items-center gap-2">
            <h3 class="font-medium">{{ $it['label'] }}</h3>
            @if($it['state']==='done')
              <span class="text-xs text-green-700 bg-green-50 border border-green-200 rounded px-1.5">Selesai</span>
            @elseif($it['state']==='current')
              <span class="text-xs text-indigo-700 bg-indigo-50 border border-indigo-200 rounded px-1.5">Berjalan</span>
            @endif
          </div>
          <time class="text-xs text-gray-500">
            {{ $it['time'] ? $it['time']->format('d M Y H:i') : '—' }}
          </time>
          <p class="text-sm text-gray-600 mt-1">
            {{ $it['desc'] }}
          </p>
        </li>
      @endforeach

      {{-- Jika REJECTED, tampilkan node penolakan --}}
      @if($hasRejected)
        <li class="mb-2 ms-6">
          <span class="absolute -start-3 flex h-6 w-6 items-center justify-center rounded-full ring-8 ring-white bg-red-600 text-white">
            !
          </span>
          <div class="flex items-center gap-2">
            <h3 class="font-medium text-red-700">Ditolak</h3>
            <span class="text-xs text-red-700 bg-red-50 border border-red-200 rounded px-1.5">Selesai</span>
          </div>
          <time class="text-xs text-gray-500">
            {{ $rejectedLog->created_at->format('d M Y H:i') }}
          </time>
          <p class="text-sm text-gray-600 mt-1">{{ $rejectedLog->note ?? 'Pengajuan ditolak.' }}</p>
        </li>
      @endif
    </ol>

    {{-- Info pengaju ringkas --}}
    <div class="mt-6 rounded-lg border bg-gray-50 p-4 text-sm text-gray-700">
      <div class="grid md:grid-cols-3 gap-4">
        <div><span class="text-gray-500">Pengaju</span><div class="font-medium">{{ $surat->applicant_name }}</div></div>
        <div><span class="text-gray-500">Email</span><div class="font-medium">{{ $surat->email }}</div></div>
        <div><span class="text-gray-500">Dibuat</span><div class="font-medium">{{ $surat->created_at->format('d M Y H:i') }}</div></div>
      </div>
    </div>
  </section>
</x-public-layout>
