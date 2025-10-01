<x-public-layout :title="'Panduan Pengajuan'">
  @if (session('status'))
    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 text-green-800 px-4 py-3">
      {{ session('status') }}
    </div>
  @endif

  {{-- HERO --}}
  <section class="relative overflow-hidden rounded-3xl border bg-gradient-to-br from-brand-600 via-brand-600/90 to-indigo-600 text-white">
    <div class="absolute inset-0 opacity-25 pointer-events-none">
      <div class="absolute -top-24 -right-24 h-72 w-72 rounded-full bg-white/20 blur-3xl"></div>
      <div class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-white/20 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-5xl px-6 py-12 text-center">
      <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-sm">
        Panduan Pengajuan Surat (Online)
      </span>
      <h1 class="mt-3 text-3xl md:text-4xl font-bold leading-tight">Panduan Pengajuan Surat</h1>
      <p class="mt-2 text-white/90">
        Alur: <b>Pengaju → Finance → Akademik → Administrasi</b>. Notifikasi otomatis via Gmail.
      </p>
      <div class="mt-5 flex items-center justify-center gap-3">
        <a href="{{ route('public.surat.step1') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-brand-700 hover:bg-white/90 transition shadow">
          Mulai Ajukan
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 4.5a.75.75 0 0 1 .75-.75h5a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0V6.31l-7.22 7.22a.75.75 0 1 1-1.06-1.06L17.44 5.25H14.25a.75.75 0 0 1-.75-.75Z"/><path d="M5.25 6A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V12a.75.75 0 0 0-1.5 0v6.75c0 .414-.336.75-.75.75H5.25a.75.75 0 0 1-.75-.75V8.25c0-.414.336-.75.75-.75H12a.75.75 0 0 0 0-1.5H5.25Z"/></svg>
        </a>
        <a href="#alur" class="inline-flex items-center gap-2 rounded-xl border border-white/50 px-5 py-3 text-white hover:bg-white/10 transition">
          Lihat Alur
        </a>
      </div>
    </div>
  </section>

  {{-- KONTEN UTAMA --}}
  <section class="mx-auto mt-8 max-w-5xl">
    <div class="grid lg:grid-cols-3 gap-6">
      {{-- Alur (kiri, lebar) --}}
      <div class="lg:col-span-2">
        <div id="alur" class="rounded-2xl border bg-white shadow-sm">
          <div class="flex items-center justify-between border-b px-6 py-4">
            <div>
              <h2 class="text-lg font-semibold">Alur & Persyaratan</h2>
              <p class="text-sm text-gray-600">Ikuti langkah di bawah hingga status <span class="font-semibold text-brand-700">Selesai</span>.</p>
            </div>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-emerald-700 text-xs border border-emerald-200">
              Estimasi cepat • Notifikasi realtime
            </span>
          </div>

          @php
            $steps = [
              ['Ajukan','Isi form dengan data valid & email aktif.'],
              ['Finance','Verifikasi keuangan & persyaratan biaya.'],
              ['Akademik','Validasi substansi dan kelayakan akademik.'],
              ['Administrasi','Finalisasi nomor surat & pengarsipan.'],
            ];
          @endphp

          <div class="px-6 py-6">
            <ol class="relative ms-4">
              @foreach($steps as $i => $s)
                <li class="mb-8 ms-6">
                  <span class="absolute -left-4 inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-white ring-4 ring-brand-600/10 shadow">{{ $i+1 }}</span>
                  <div class="rounded-xl border px-4 py-4 hover:shadow-sm transition">
                    <div class="flex items-start gap-3">
                      <div class="mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.5 6.75h15M4.5 12h15m-15 5.25h15"/>
                        </svg>
                      </div>
                      <div class="flex-1">
                        <h3 class="font-semibold text-gray-900">{{ $s[0] }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ $s[1] }}</p>

                        @if($i === 0)
                          <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                            <span class="inline-flex items-center gap-1 rounded-lg bg-gray-50 px-2 py-1 text-gray-700 border">
                              Data identitas lengkap
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-lg bg-gray-50 px-2 py-1 text-gray-700 border">
                              Format lampiran sesuai ketentuan (PDF/JPG)
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-lg bg-gray-50 px-2 py-1 text-gray-700 border">
                              Email aktif (notifikasi)
                            </span>
                          </div>
                        @endif
                      </div>

                      @if($i === (count($steps)-1))
                        <span class="ms-auto rounded-full bg-emerald-50 px-3 py-1 text-emerald-700 text-xs border border-emerald-200">
                          Arsip Otomatis
                        </span>
                      @endif
                    </div>
                  </div>
                </li>
              @endforeach
            </ol>

            <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
              <a href="{{ route('public.surat.step1') }}"
                 class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-white hover:bg-brand-700 transition shadow">
                Mulai Ajukan Sekarang
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 12a1 1 0 0 1 1-1h12.586l-4.293-4.293a1 1 0 1 1 1.414-1.414l6 6a1 1 0 0 1 0 1.414l-6 6a1 1 0 1 1-1.414-1.414L16.586 13H4a1 1 0 0 1-1-1Z"/></svg>
              </a>
              <span class="text-sm text-gray-500">Butuh info? Lihat FAQ di samping →</span>
            </div>
          </div>
        </div>
      </div>

      {{-- FAQ (kanan) --}}
      <aside class="space-y-6">
        <div class="rounded-2xl border bg-white shadow-sm">
          <div class="border-b px-6 py-4">
            <h3 class="text-lg font-semibold">Pertanyaan Umum</h3>
            <p class="text-sm text-gray-600">Info singkat seputar pengajuan surat.</p>
          </div>
          <div class="px-6 py-5">
            <details class="group">
              <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 hover:bg-gray-50">
                <span class="text-sm font-medium">Berapa lama proses persetujuan?</span>
                <svg class="h-4 w-4 text-gray-500 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 10.586l3.71-3.356a.75.75 0 1 1 1.02 1.1l-4.22 3.818a1 1 0 0 1-1.34 0L5.25 8.29a.75.75 0 0 1-.02-1.08Z" clip-rule="evenodd"/></svg>
              </summary>
              <div class="mt-2 ms-1 rounded-lg border bg-gray-50 px-3 py-2 text-sm text-gray-700">
                Tergantung kelengkapan berkas. Notifikasi dikirim setiap status berubah.
              </div>
            </details>

            <details class="group mt-3">
              <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 hover:bg-gray-50">
                <span class="text-sm font-medium">Apakah bisa revisi berkas?</span>
                <svg class="h-4 w-4 text-gray-500 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 10.586l3.71-3.356a.75.75 0 1 1 1.02 1.1l-4.22 3.818a1 1 0 0 1-1.34 0L5.25 8.29a.75.75 0 0 1-.02-1.08Z" clip-rule="evenodd"/></svg>
              </summary>
              <div class="mt-2 ms-1 rounded-lg border bg-gray-50 px-3 py-2 text-sm text-gray-700">
                Bisa. Jika ditolak/need-revision, sistem akan meminta upload ulang sesuai catatan reviewer.
              </div>
            </details>

            <details class="group mt-3">
              <summary class="flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 hover:bg-gray-50">
                <span class="text-sm font-medium">Bagaimana cara cek status?</span>
                <svg class="h-4 w-4 text-gray-500 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 10.586l3.71-3.356a.75.75 0 1 1 1.02 1.1l-4.22 3.818a1 1 0 0 1-1.34 0L5.25 8.29a.75.75 0 0 1-.02-1.08Z" clip-rule="evenodd"/></svg>
              </summary>
              <div class="mt-2 ms-1 rounded-lg border bg-gray-50 px-3 py-2 text-sm text-gray-700">
                Gunakan kode tracking yang dikirim ke email saat pengajuan.
              </div>
            </details>
          </div>
        </div>

        <div class="rounded-2xl border bg-white shadow-sm">
          <div class="border-b px-6 py-4">
            <h3 class="text-lg font-semibold">Tips Pengajuan</h3>
          </div>
          <ul class="px-6 py-5 space-y-3 text-sm text-gray-700">
            <li class="flex items-start gap-2">
              <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
              Gunakan email institusi agar notifikasi tidak masuk spam.
            </li>
            <li class="flex items-start gap-2">
              <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-amber-500"></span>
              Pastikan format file sesuai (PDF/JPG) dan ukuran wajar.
            </li>
            <li class="flex items-start gap-2">
              <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-sky-500"></span>
              Tulis perihal surat secara ringkas dan spesifik.
            </li>
          </ul>
        </div>
      </aside>
    </div>

    {{-- Callout bawah --}}
    <div class="mt-8 overflow-hidden rounded-2xl border bg-gradient-to-r from-gray-50 to-white">
      <div class="flex flex-col md:flex-row items-center justify-between gap-4 px-6 py-6">
        <div>
          <h4 class="text-base font-semibold">Siap memulai?</h4>
          <p class="text-sm text-gray-600">Proses mudah, status transparan, dan notifikasi real-time.</p>
        </div>
        <a href="{{ route('public.surat.step1') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-white hover:bg-brand-700 transition shadow">
          Ajukan Sekarang
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 12a1 1 0 0 1 1-1h12.586l-4.293-4.293a1 1 0 1 1 1.414-1.414l6 6a1 1 0 0 1 0 1.414l-6 6a1 1 0 1 1-1.414-1.414L16.586 13H4a1 1 0 0 1-1-1Z"/></svg>
        </a>
      </div>
    </div>
  </section>
</x-public-layout>
