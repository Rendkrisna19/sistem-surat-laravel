<x-public-layout :title="'Detail Pengajuan'">
  <section class="max-w-5xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h1 class="text-2xl md:text-3xl font-bold">Detail Pengajuan</h1>
        <p class="text-sm text-gray-600">Lacak status & riwayat perubahan pengajuan Anda.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('public.pengajuan.my.form') }}" class="rounded-lg border px-3 py-2 hover:bg-gray-50">Pengajuan Saya</a>
        <a href="{{ route('public.panduan') }}" class="rounded-lg bg-brand-600 text-white px-3 py-2 hover:bg-brand-700">Panduan</a>
      </div>
    </div>

    {{-- Ringkasan Utama --}}
    <div class="rounded-2xl border bg-white p-6 shadow-sm">
      <div class="grid md:grid-cols-4 gap-4">
        <div class="col-span-2">
          <span class="text-xs uppercase tracking-wide text-gray-500">Kode Tracking</span>
          <div class="mt-1 text-lg font-semibold">{{ $item->tracking_code }}</div>
        </div>
        <div>
          <span class="text-xs uppercase tracking-wide text-gray-500">Status</span>
          <div class="mt-2">
            <span class="inline-flex items-center gap-1 rounded-full bg-indigo-100 text-indigo-700 px-2 py-0.5 text-xs">
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
              {{ $item->status }}
            </span>
          </div>
        </div>
        <div>
          <span class="text-xs uppercase tracking-wide text-gray-500">Tanggal Surat</span>
          <div class="mt-1 font-medium">{{ $item->tanggal_surat?->format('d M Y') ?? '-' }}</div>
        </div>
        <div class="md:col-span-4">
          <span class="text-xs uppercase tracking-wide text-gray-500">Perihal</span>
          <div class="mt-1 font-medium text-gray-900">{{ $item->perihal ?? '-' }}</div>
        </div>
      </div>
    </div>

    {{-- Timeline dari logs --}}
    <div class="rounded-2xl border bg-white p-6 shadow-sm">
      <div class="mb-4 flex items-center justify-between">
        <h3 class="font-semibold">Riwayat Status</h3>
        @if(!$item->logs->isEmpty())
          <span class="text-xs text-gray-500">Total {{ $item->logs->count() }} perubahan</span>
        @endif
      </div>

      @if($item->logs->isEmpty())
        <p class="text-gray-500 text-sm">Belum ada riwayat.</p>
      @else
        <ol class="relative ms-4">
          @foreach($item->logs as $log)
            <li class="mb-6 ms-6">
              <span class="absolute -left-4 flex h-8 w-8 items-center justify-center rounded-full ring-8 ring-white bg-brand-600 text-white text-xs font-semibold">✓</span>
              <div class="rounded-xl border px-4 py-3 hover:shadow-sm transition">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <h4 class="font-medium">{{ $log->to_status }}</h4>
                    @if($log->note)
                      <p class="text-sm text-gray-600 mt-0.5">{{ $log->note }}</p>
                    @endif
                  </div>
                  <time class="shrink-0 text-xs text-gray-500">{{ $log->created_at->format('d M Y · H:i') }}</time>
                </div>
              </div>
            </li>
          @endforeach
        </ol>
      @endif
    </div>

    {{-- Detail Pemilik --}}
    @if($owns)
      <div class="rounded-2xl border bg-white p-6 shadow-sm">
        <h3 class="mb-4 font-semibold">Data Pengaju (Hanya Anda)</h3>
        <div class="grid md:grid-cols-3 gap-4 text-sm">
          <div>
            <span class="text-gray-500">Nama</span>
            <div class="font-medium">{{ $item->applicant_name }}</div>
          </div>
          <div>
            <span class="text-gray-500">Email</span>
            <div class="font-medium">{{ $item->email }}</div>
          </div>
          <div>
            <span class="text-gray-500">Instansi</span>
            <div class="font-medium">{{ $item->instansi ?? '-' }}</div>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border bg-white p-6 shadow-sm">
        <h3 class="mb-4 font-semibold">Lampiran</h3>
        @if($item->files->isEmpty())
          <p class="text-gray-500 text-sm">Tidak ada lampiran.</p>
        @else
          <ul class="space-y-2 text-sm">
            @foreach($item->files as $f)
              <li class="flex items-center justify-between gap-3 rounded-lg border px-3 py-2 hover:bg-gray-50">
                <a href="{{ Storage::url($f->path) }}" target="_blank" class="text-brand-700 hover:underline truncate">
                  {{ $f->original_name }}
                </a>
                <a href="{{ Storage::url($f->path) }}" target="_blank" class="rounded-lg border px-2 py-1 text-xs hover:bg-gray-50">Lihat</a>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    @else
      <div class="rounded-2xl border bg-amber-50 px-4 py-4 text-amber-800">
        Untuk melihat data lengkap & lampiran, silakan masuk melalui halaman
        <a href="{{ route('public.pengajuan.my.form') }}" class="underline font-medium">Pengajuan Saya</a>
        dengan email yang digunakan saat mengajukan.
      </div>
    @endif
  </section>
</x-public-layout>
