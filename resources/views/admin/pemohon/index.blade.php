<x-admin-layout>
  <x-slot name="header"><div class="text-lg font-semibold">Daftar Pemohon</div></x-slot>

  <div class="rounded-xl border bg-white p-4">
    <form method="GET" class="flex flex-col md:flex-row gap-3 items-end">
      <div class="flex-1">
        <label class="text-xs text-gray-600">Cari (email / nama)</label>
        <input name="q" value="{{ $q }}" class="w-full rounded-lg border-gray-300 focus:ring-brand-600 focus:border-brand-600" placeholder="contoh: user@kampus.ac.id">
      </div>
      <div><button class="rounded-lg bg-brand-600 text-white px-4 py-2 hover:bg-brand-700">Filter</button></div>
    </form>
  </div>

  <div class="mt-4 overflow-x-auto rounded-xl border bg-white">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50 text-left">
        <tr>
          <th class="px-4 py-3">Email</th>
          <th class="px-4 py-3">Nama</th>
          <th class="px-4 py-3">Jumlah Pengajuan</th>
          <th class="px-4 py-3">Terakhir</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody>
      @forelse($rows as $row)
        <tr class="border-t">
          <td class="px-4 py-3 font-medium">{{ $row->email }}</td>
          <td class="px-4 py-3">{{ trim($row->name) ?: '-' }}</td>
          <td class="px-4 py-3">{{ $row->jumlah }}</td>
          <td class="px-4 py-3 text-gray-500">{{ \Carbon\Carbon::parse($row->terakhir)->format('d M Y H:i') }}</td>
          <td class="px-4 py-3 text-right">
            <a href="{{ route('admin.surat.index', ['q' => $row->email]) }}" class="rounded-lg border px-3 py-1.5 hover:bg-gray-50">Lihat Surat</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500">Belum ada data.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $rows->links() }}</div>
</x-admin-layout>
