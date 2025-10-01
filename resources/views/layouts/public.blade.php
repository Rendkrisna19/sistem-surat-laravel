<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'Surat Menyurat')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: { 600:'#4f46e5', 700:'#4338ca' } // indigo-ish
          }
        }
      }
    }
  </script>
</head>
<body class="bg-gray-100 min-h-screen">
  {{-- Navbar --}}
  <header class="bg-white border-b">
    <nav class="mx-auto max-w-6xl px-4 py-3 flex items-center gap-6">
      <a href="{{ route('home') }}" class="flex items-center gap-3">
        <div class="h-9 w-9 rounded-full bg-brand-600 text-white grid place-items-center font-bold">SM</div>
        <span class="font-semibold text-gray-900">Surat Menyurat</span>
      </a>
      <div class="ml-auto flex items-center gap-4">
        <a class="hover:text-brand-600" href="{{ route('public.panduan') }}">Panduan</a>
        <a class="hover:text-brand-600" href="{{ route('public.surat.create') }}">Ajukan Surat</a>
        <a class="hover:text-brand-600" href="{{ route('public.tracking.show', ['kode' => 'CEK-KODE']) }}">Tracking</a>
      </div>
    </nav>
  </header>

  {{-- Main --}}
  <main class="mx-auto max-w-6xl px-4 py-8">
    @yield('content')
  </main>

  {{-- Footer --}}
  <footer class="mt-10 border-t bg-white">
    <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-gray-500">
      &copy; {{ date('Y') }} Sistem Surat Menyurat. All rights reserved.
    </div>
  </footer>
</body>
</html>
