<x-app-layout>
  @push('head')
    <style>
      .stroke-input{
        border-radius: .75rem;border:1.5px solid #e5e7eb;
        background:linear-gradient(#fff,#fff) padding-box,linear-gradient(135deg,#e5e7eb,#f3f4f6) border-box;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 1px 2px rgba(0,0,0,.04);
        transition:border-color .2s,box-shadow .2s;
        padding:.6rem .75rem;
      }
      .stroke-input:hover{border-color:#d1d5db}
      .stroke-input:focus{outline:none;border-color:#4f46e5;box-shadow:0 0 0 4px rgba(79,70,229,.12), inset 0 1px 0 rgba(255,255,255,.9), 0 2px 6px rgba(79,70,229,.15)}
      .btn{border-radius:.75rem;padding:.55rem 1rem;display:inline-flex;align-items:center;gap:.5rem}
      .btn-indigo{background:#4f46e5;color:#fff}.btn-indigo:hover{background:#4338ca}
    </style>
  @endpush>

  <x-slot name="header">
    <h2 class="font-semibold text-xl">Dashboard Finance</h2>
  </x-slot>

  <div class="p-6 space-y-6">
    {{-- hero --}}
    <div class="overflow-hidden rounded-2xl border bg-gradient-to-r from-indigo-600 to-violet-600 text-white">
      <div class="p-6">
        <h3 class="text-xl font-semibold">Selamat datang, {{ auth()->user()->name }} 👋</h3>
        <p class="text-white/90 mt-1 text-sm">Gunakan menu Inbox untuk memproses surat masuk.</p>
        <a href="{{ route('finance.surat.inbox') }}" class="btn btn-indigo mt-4">
          {{-- icon --}}
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 7.5A2.25 2.25 0 0 1 5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v9a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 16.5v-9Zm8.47 4.53a.75.75 0 0 0-1.06 0l-2.25 2.25a.75.75 0 1 0 1.06 1.06l1.22-1.22v3.03a.75.75 0 1 0 1.5 0v-3.03l1.22 1.22a.75.75 0 0 0 1.06-1.06l-2.25-2.25Z"/></svg>
          Buka Inbox
        </a>
      </div>
    </div>

    {{-- quick hints / shortcuts (opsional, purely UI) --}}
    <div class="grid sm:grid-cols-3 gap-4">
      <div class="rounded-xl border bg-white p-4 shadow-sm">
        <div class="text-sm text-gray-600">Tahapan</div>
        <div class="mt-1 font-semibold">Finance → Akademik → Administrasi</div>
      </div>
      <div class="rounded-xl border bg-white p-4 shadow-sm">
        <div class="text-sm text-gray-600">Notifikasi</div>
        <div class="mt-1 font-semibold">Dikirim otomatis via Gmail</div>
      </div>
      <div class="rounded-xl border bg-white p-4 shadow-sm">
        <div class="text-sm text-gray-600">Aksi cepat</div>
        <div class="mt-2">
          <a href="{{ route('finance.surat.inbox') }}" class="rounded-lg border px-3 py-1.5 hover:bg-gray-50 text-sm">Lihat Inbox</a>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
