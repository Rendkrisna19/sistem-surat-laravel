<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Dashboard Finance</h2>
  </x-slot>

  <div class="p-6">
    <div class="rounded-xl border bg-white p-6">
      <p class="text-gray-700">Selamat datang, {{ auth()->user()->name }}.</p>
      <p class="mt-1 text-sm text-gray-500">Gunakan menu Inbox untuk memproses surat masuk.</p>
      <a href="{{ route('finance.surat.inbox') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Buka Inbox</a>
    </div>
  </div>
</x-app-layout>
