<x-public-layout :title="'Pengajuan Saya'">
  <section class="max-w-xl mx-auto">
    <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
      <div class="p-6 border-b bg-gradient-to-r from-gray-50 to-white">
        <h1 class="text-2xl font-bold text-center">Pengajuan Saya</h1>
        <p class="text-center text-gray-600 mt-1">Masukkan email yang digunakan saat mengajukan surat.</p>
      </div>

      <form action="{{ route('public.pengajuan.my.index') }}" method="POST" class="p-6 space-y-5">
        @csrf
        @if ($errors->any())
          <div class="rounded-lg border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-1">
              @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
          </div>
        @endif

        <div>
          <label class="block text-sm font-medium">Email <span class="text-red-500">*</span></label>
          <input type="email" name="email" required placeholder="nama@contoh.com"
                 value="{{ old('email', session('public.email')) }}"
                 class="mt-1 w-full rounded-lg border-gray-300 focus:ring-brand-600 focus:border-brand-600">
          <p class="text-xs text-gray-500 mt-1">Kami hanya menampilkan pengajuan yang terkait alamat email ini.</p>
        </div>

        <div class="flex items-center justify-between">
          <a href="{{ route('public.surat.step1') }}" class="rounded-lg border px-4 py-2 hover:bg-gray-50">Buat Pengajuan Baru</a>
          <button class="rounded-lg bg-brand-600 hover:bg-brand-700 text-white px-5 py-2">Lihat Daftar</button>
        </div>
      </form>
    </div>
  </section>
</x-public-layout>
