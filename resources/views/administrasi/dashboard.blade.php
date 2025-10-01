<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl">Dashboard Administrasi</h2></x-slot>
  <div class="p-6">
    <div class="rounded-xl border bg-white p-6">
      <p class="text-gray-700">Halo, {{ auth()->user()->name }}.</p>
      <a href="{{ route('administrasi.surat.inbox') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Buka Inbox</a>
    </div>
  </div>
</x-app-layout>
