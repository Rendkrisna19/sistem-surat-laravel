<x-admin-layout>
  <x-slot name="header"><div class="text-lg font-semibold">Kelola Surat</div></x-slot>

  <div class="rounded-xl border bg-white p-4">
    <form method="GET" class="grid md:grid-cols-5 gap-3 items-end">
      <div class="md:col-span-3">
        <label class="text-xs text-gray-600">Pencarian</label>
        <input name="q" value="{{ $q }}" placeholder="Kode / email / nama / perihal"
               class="w-full rounded-lg border-gray-300 focus:ring-brand-600 focus:border-brand-600">
      </div>
      <div>
        <label class="text-xs text-gray-600">Status</label>
        <select name="status" class="w-full rounded-lg border-gray-300 focus:ring-brand-600 focus:border-brand-600">
          <option value="">Semua</option>
          @foreach(['SUBMITTED','FINANCE_REVIEW','ACADEMIC_REVIEW','ADMINISTRASI_FINAL','REJECTED','COMPLETED'] as $s)
            <option value="{{ $s }}" {{ $status===$s?'selected':'' }}>{{ $s }}</option>
          @endforeach
        </select>
      </div>
      <div><button class="w-full rounded-lg bg-brand-600 text-white py-2 hover:bg-brand-700">Filter</button></div>
    </form>
  </div>

  <div class="mt-4 overflow-x-auto rounded-xl border bg-white">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50 text-left">
        <tr>
          <th class="px-4 py-3">Kode</th>
          <th class="px-4 py-3">Perihal</th>
          <th class="px-4 py-3">Pengaju</th>
          <th class="px-4 py-3">Status</th>
          <th class="px-4 py-3">Masuk</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody>
      @forelse($data as $row)
        <tr class="border-t">
          <td class="px-4 py-3 font-medium">{{ $row->tracking_code }}</td>
          <td class="px-4 py-3">{{ $row->perihal ?? '-' }}</td>
          <td class="px-4 py-3">{{ $row->applicant_name }} <span class="text-gray-500">({{ $row->email }})</span></td>
          <td class="px-4 py-3"><span class="inline-flex rounded-full bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5">{{ $row->status }}</span></td>
          <td class="px-4 py-3 text-gray-500">{{ $row->created_at->format('d M Y H:i') }}</td>
          <td class="px-4 py-3 text-right">
            <a href="{{ route('admin.surat.show',$row->id) }}" class="rounded-lg border px-3 py-1.5 hover:bg-gray-50">Detail</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="px-4 py-10 text-center text-gray-500">Belum ada data.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $data->links() }}</div>
</x-admin-layout>
