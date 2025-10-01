<x-admin-layout>
  <x-slot name="header">
    <div class="text-lg font-semibold">Dashboard</div>
  </x-slot>

  {{-- Kartu Statistik --}}
  <section class="grid md:grid-cols-3 lg:grid-cols-6 gap-4">
    @php
      $cards = [
        ['label'=>'Total','val'=>$total],
        ['label'=>'Submitted','val'=>$submitted],
        ['label'=>'Finance','val'=>$finance],
        ['label'=>'Akademik','val'=>$academic],
        ['label'=>'Administrasi','val'=>$adminis],
        ['label'=>'Completed','val'=>$completed],
      ];
    @endphp
    @foreach($cards as $c)
      <div class="rounded-xl border bg-white p-4">
        <p class="text-xs text-gray-500">{{ $c['label'] }}</p>
        <p class="mt-1 text-2xl font-semibold">{{ $c['val'] }}</p>
      </div>
    @endforeach
  </section>

  {{-- Chart Pengajuan 14 hari --}}
  <section class="mt-6 rounded-xl border bg-white p-4">
    <div class="flex items-center justify-between">
      <h3 class="font-semibold">Trend Pengajuan (14 hari)</h3>
    </div>
    <canvas id="chartSubmit" class="mt-4"></canvas>
    <script>
      const ctx = document.getElementById('chartSubmit').getContext('2d');
      new Chart(ctx, {
        type: 'line',
        data: {
          labels: @json($labels),
          datasets: [{
            label: 'Pengajuan',
            data: @json($values),
            fill: false,
            tension: .35,
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } },
          scales: { y: { beginAtZero: true } }
        }
      });
    </script>
  </section>

  {{-- Tabel terbaru --}}
  <section class="mt-6 rounded-xl border bg-white">
    <div class="px-4 py-3 border-b flex items-center justify-between">
      <h3 class="font-semibold">Pengajuan Terbaru</h3>
      <a href="{{ route('admin.surat.index') }}" class="text-sm text-brand-600 hover:underline">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-left">
          <tr>
            <th class="px-4 py-3">Kode</th>
            <th class="px-4 py-3">Perihal</th>
            <th class="px-4 py-3">Email</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3">Tanggal</th>
            <th class="px-4 py-3"></th>
          </tr>
        </thead>
        <tbody>
          @foreach($recent as $row)
            <tr class="border-t">
              <td class="px-4 py-3 font-medium">{{ $row->tracking_code }}</td>
              <td class="px-4 py-3">{{ $row->perihal ?? '-' }}</td>
              <td class="px-4 py-3">{{ $row->email }}</td>
              <td class="px-4 py-3"><span class="inline-flex rounded-full bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5">{{ $row->status }}</span></td>
              <td class="px-4 py-3 text-gray-500">{{ $row->created_at->format('d M Y H:i') }}</td>
              <td class="px-4 py-3 text-right">
                <a href="{{ route('admin.surat.show',$row->id) }}" class="rounded-lg border px-3 py-1.5 hover:bg-gray-50">Detail</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
</x-admin-layout>
