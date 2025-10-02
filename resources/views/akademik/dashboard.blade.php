<x-app-layout>
  {{-- HEADER / HERO --}}
  <x-slot name="header">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
      <div>
        <h2 class="font-semibold text-xl">Dashboard Akademik</h2>
        <p class="text-sm text-gray-500">Kelola validasi dokumen dari Finance sebelum finalisasi Administrasi.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('akademik.surat.inbox') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
          {{-- inbox icon --}}
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0h-4l-2 3h-4l-2-3H4m16 0v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4" />
          </svg>
          Buka Inbox
        </a>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); this.nextElementSibling.submit();"
           class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 hover:bg-gray-50">
          Logout
        </a>
        <form method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
      </div>
    </div>
  </x-slot>

  <div class="p-6 space-y-6">
    {{-- STRIP INFO USER --}}
    <div class="rounded-2xl border bg-gradient-to-r from-indigo-50 to-white p-5">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-sm text-gray-500">Selamat datang,</p>
          <p class="text-lg font-semibold">{{ auth()->user()->name }}</p>
          <p class="text-sm text-gray-500">Role: <b>ACADEMIC</b></p>
        </div>
        <div class="text-right">
          <p class="text-xs text-gray-500">Terakhir login</p>
          <p class="text-sm font-medium">{{ now()->format('d M Y H:i') }}</p>
        </div>
      </div>
    </div>

    {{-- CARDS STATISTIK --}}
    @php
      // controller sebaiknya mengirim variabel ini. fallback 0 agar aman.
      $waiting = $waiting ?? 0;
      $approvedToday = $approvedToday ?? 0;
      $rejectedToday = $rejectedToday ?? 0;
    @endphp
    <section class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <div class="rounded-2xl border bg-white p-5">
        <div class="flex items-center justify-between">
          <p class="text-xs text-gray-500">Menunggu Validasi</p>
          <span class="inline-flex items-center justify-center h-7 w-7 rounded-lg bg-indigo-100 text-indigo-700">⏳</span>
        </div>
        <p class="mt-2 text-3xl font-semibold">{{ $waiting }}</p>
        <p class="mt-1 text-xs text-gray-500">Status: ACADEMIC_REVIEW</p>
      </div>

      <div class="rounded-2xl border bg-white p-5">
        <div class="flex items-center justify-between">
          <p class="text-xs text-gray-500">Disetujui Hari Ini</p>
          <span class="inline-flex items-center justify-center h-7 w-7 rounded-lg bg-green-100 text-green-700">✔</span>
        </div>
        <p class="mt-2 text-3xl font-semibold">{{ $approvedToday }}</p>
        <p class="mt-1 text-xs text-gray-500">Diteruskan ke Administrasi</p>
      </div>

      <div class="rounded-2xl border bg-white p-5">
        <div class="flex items-center justify-between">
          <p class="text-xs text-gray-500">Ditolak Hari Ini</p>
          <span class="inline-flex items-center justify-center h-7 w-7 rounded-lg bg-red-100 text-red-700">✖</span>
        </div>
        <p class="mt-2 text-3xl font-semibold">{{ $rejectedToday }}</p>
        <p class="mt-1 text-xs text-gray-500">Dikirim notifikasi ke pengaju</p>
      </div>
    </section>

    {{-- QUICK ACTIONS --}}
    <section class="grid md:grid-cols-3 gap-4">
      <a href="{{ route('akademik.surat.inbox') }}"
         class="rounded-2xl border bg-white p-5 hover:border-indigo-300 hover:shadow-sm transition">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">📬</span>
          <div>
            <p class="font-medium">Inbox Surat</p>
            <p class="text-xs text-gray-500">Lihat & proses surat menunggu</p>
          </div>
        </div>
      </a>

      <a href="{{ route('public.pengajuan.my.form') }}"
         class="rounded-2xl border bg-white p-5 hover:border-indigo-300 hover:shadow-sm transition">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">🧭</span>
          <div>
            <p class="font-medium">Cek Pengajuan (Publik)</p>
            <p class="text-xs text-gray-500">Bantu verifikasi berdasarkan email/track</p>
          </div>
        </div>
      </a>

      <a href="{{ route('public.panduan') }}"
         class="rounded-2xl border bg-white p-5 hover:border-indigo-300 hover:shadow-sm transition">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">📘</span>
          <div>
            <p class="font-medium">Panduan Alur</p>
            <p class="text-xs text-gray-500">Dokumentasi alur dan kriteria</p>
          </div>
        </div>
      </a>
    </section>

    {{-- BUTUH PERHATIAN / DAFTAR RINGKAS --}}
    @isset($needs)
      <section class="rounded-2xl border bg-white">
        <div class="px-5 py-4 border-b flex items-center justify-between">
          <h3 class="font-semibold">Butuh Perhatian</h3>
          <a class="text-sm text-indigo-600 hover:underline" href="{{ route('akademik.surat.inbox') }}">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left">
              <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Perihal</th>
                <th class="px-4 py-3">Pengaju</th>
                <th class="px-4 py-3">Masuk</th>
                <th class="px-4 py-3"></th>
              </tr>
            </thead>
            <tbody>
              @forelse($needs as $row)
                <tr class="border-t">
                  <td class="px-4 py-3 font-medium">{{ $row->tracking_code }}</td>
                  <td class="px-4 py-3">{{ $row->perihal ?? '-' }}</td>
                  <td class="px-4 py-3">{{ $row->applicant_name }} <span class="text-gray-500">({{ $row->email }})</span></td>
                  <td class="px-4 py-3 text-gray-500">{{ $row->created_at->format('d M Y H:i') }}</td>
                  <td class="px-4 py-3 text-right">
                    <a href="{{ route('akademik.surat.show',$row->id) }}"
                       class="rounded-lg border px-3 py-1.5 hover:bg-gray-50">Detail</a>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500">Tidak ada yang menunggu.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    @endisset

    {{-- TIPS / INFO --}}
    <section class="rounded-2xl border bg-white p-5">
      <h3 class="font-semibold mb-2">Tips Validasi</h3>
      <ul class="list-disc pl-5 text-sm text-gray-700 space-y-1">
        <li>Pastikan kelengkapan lampiran sesuai tipe dokumen (LPJ/Nota Dinas/Proposal).</li>
        <li>Gunakan kolom <b>Catatan</b> saat Approve/Reject untuk transparansi ke pengaju.</li>
        <li>Jika ragu, konsultasikan dengan Finance sebelum meneruskan ke Administrasi.</li>
      </ul>
    </section>
  </div>
</x-app-layout>
