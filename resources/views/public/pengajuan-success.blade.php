<x-public-layout :title="'Pengajuan Berhasil'">
  <section class="max-w-xl mx-auto">
    <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
      <div class="p-10 text-center">
        <div class="mx-auto h-16 w-16 rounded-full bg-green-100 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m4.5 12.75 6 6 9-13.5"/>
          </svg>
        </div>
        <h1 class="mt-4 text-2xl md:text-3xl font-bold">Terima Kasih atas Pengajuan Anda!</h1>
        <p class="mt-2 text-gray-600">
          Kiriman Anda telah diterima. Mohon tunggu pembaruan melalui Gmail
          @if(session('success_email')) (<b>{{ session('success_email') }}</b>) @endif.
        </p>

        <div class="mt-6 flex items-center justify-center gap-3">
          <a href="{{ route('public.surat.step1') }}" class="rounded-lg border px-5 py-2.5 hover:bg-gray-50">Isi Lagi</a>
          <a href="{{ route('public.panduan') }}" class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white px-6 py-2.5">Kembali ke Panduan</a>
        </div>
      </div>
    </div>
  </section>
</x-public-layout>
