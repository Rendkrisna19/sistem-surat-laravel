<x-public-layout :title="'Daftar Pengajuan'">
  <section class="max-w-6xl mx-auto">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h1 class="text-2xl md:text-3xl font-bold">Daftar Pengajuan</h1>
        <p class="text-gray-600 text-sm">Email: <b>{{ $email }}</b></p>
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('public.pengajuan.my.form') }}" class="rounded-lg border px-3 py-2 hover:bg-gray-50">Ganti Email</a>
        <a href="{{ route('public.surat.step1') }}" class="rounded-lg bg-brand-600 text-white px-4 py-2 hover:bg-brand-700">Ajukan Baru</a>
      </div>
    </div>

    <div class="overflow-hidden rounded-2xl border bg-white shadow-sm">
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-left text-gray-700">
            <tr>
              <th class="px-4 py-3">Kode</th>
              <th class="px-4 py-3">Perihal</th>
              <th class="px-4 py-3">Jenis</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3">Diajukan</th>
              <th class="px-4 py-3"></th>
            </tr>
          </thead>
          <tbody>
            @forelse($surat as $row)
              <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $row->tracking_code }}</td>
                <td class="px-4 py-3">{{ $row->perihal ?? '-' }}</td>
                <td class="px-4 py-3">{{ $row->jenis ?? '-' }}</td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center gap-1 rounded-full bg-indigo-100 px-2 py-0.5 text-xs text-indigo-700">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                    {{ $row->status }}
                  </span>
                </td>
                <td class="px-4 py-3 text-gray-500">{{ $row->created_at->format('d M Y H:i') }}</td>
                <td class="px-4 py-3 text-right">
                  <a href="{{ route('public.pengajuan.detail', $row->tracking_code) }}" class="rounded-lg border px-3 py-1.5 hover:bg-gray-50">Detail</a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-10 text-center text-gray-500">Belum ada pengajuan dengan email ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-4">
      {{ $surat->links() }}
    </div>
  </section>
</x-public-layout>
