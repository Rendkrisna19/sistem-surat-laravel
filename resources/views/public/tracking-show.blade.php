<x-public-layout :title="'Tracking Surat'">
  <section class="max-w-3xl mx-auto bg-white rounded-2xl border shadow-sm p-6">
    <h1 class="text-xl font-semibold">Tracking Surat</h1>
    <p class="text-sm text-gray-600">Kode: <b>{{ $kode }}</b></p>

    <ol class="mt-6 relative border-s">
      @php
        $items = [
          ['label'=>'Diajukan','time'=>'—','desc'=>'Form berhasil dikirim'],
          ['label'=>'Finance','time'=>'—','desc'=>'Menunggu verifikasi'],
          ['label'=>'Akademik','time'=>'—','desc'=>'Menunggu validasi'],
          ['label'=>'Administrasi','time'=>'—','desc'=>'Finalisasi & Arsip'],
        ];
      @endphp
      @foreach($items as $i=>$it)
        <li class="mb-8 ms-6">
          <span class="absolute -start-3 flex h-6 w-6 items-center justify-center rounded-full ring-8 ring-white
                        {{ $i===0 ? 'bg-brand-600 text-white' : 'bg-gray-300' }}">
            {{ $i+1 }}
          </span>
          <h3 class="font-medium">{{ $it['label'] }}</h3>
          <time class="text-xs text-gray-500">{{ $it['time'] }}</time>
          <p class="text-sm text-gray-600">{{ $it['desc'] }}</p>
        </li>
      @endforeach
    </ol>
  </section>
</x-public-layout>
