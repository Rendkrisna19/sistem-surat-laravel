<x-app-layout>
  {{-- HEADER --}}
  <x-slot name="header">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
      <div>
        <h2 class="font-semibold text-xl">Dashboard Akademik</h2>
        <p class="text-sm text-gray-500">Validasi dokumen dari Finance dan teruskan ke Administrasi.</p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('akademik.surat.inbox') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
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

  {{-- BODY RINGKAS --}}
  <div class="p-6 space-y-6">
    <div class="rounded-2xl border bg-gradient-to-r from-indigo-50 to-white p-6">
      <div class="flex items-center gap-4">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-600 text-white text-xl">📬</span>
        <div>
          <p class="text-sm text-gray-500">Selamat datang,</p>
          <p class="text-lg font-semibold">{{ auth()->user()->name }}</p>
          <p class="text-xs text-gray-500">Role: <b>ACADEMIC</b></p>
        </div>
      </div>
    </div>

    {{-- QUICK ACTIONS SEDERHANA --}}
    <section class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <a href="{{ route('akademik.surat.inbox') }}"
         class="rounded-2xl border bg-white p-5 hover:border-indigo-300 hover:shadow-sm transition">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">📥</span>
          <div>
            <p class="font-medium">Inbox Surat</p>
            <p class="text-xs text-gray-500">Lihat & proses surat menunggu</p>
          </div>
        </div>
      </a>

      <a href="{{ route('public.panduan') }}"
         class="rounded-2xl border bg-white p-5 hover:border-indigo-300 hover:shadow-sm transition">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white">📘</span>
          <div>
            <p class="font-medium">Panduan Alur</p>
            <p class="text-xs text-gray-500">Dokumentasi singkat untuk tim</p>
          </div>
        </div>
      </a>
    </section>

    {{-- CTA PUSAT --}}
    <div class="rounded-2xl border bg-white p-8 text-center">
      <h3 class="text-lg font-semibold">Mulai memeriksa pengajuan</h3>
      <p class="mt-1 text-sm text-gray-500">Buka inbox untuk melihat surat yang menunggu validasi Akademik.</p>
      <a href="{{ route('akademik.surat.inbox') }}"
         class="mt-4 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-white hover:bg-indigo-700">
        Ke Inbox
      </a>
    </div>
  </div>
</x-app-layout>
