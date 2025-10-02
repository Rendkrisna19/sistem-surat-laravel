<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name', 'Sistem Surat') }}</title>

    {{-- Opsi A: pakai Tailwind CDN (paling cepat) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: { brand: { 600:'#4f46e5', 700:'#4338ca' } },
            fontFamily: { sans: ['Inter','ui-sans-serif','system-ui'] }
          }
        }
      }
    </script>

    {{-- Penting agar @push('head') dari halaman login kebaca --}}
    @stack('head')

    {{-- Jika kamu pakai Vite, boleh aktifkan dan buang CDN di atas --}}
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50 min-h-screen">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto h-14 w-auto mb-3">
       
        

        <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-md overflow-hidden rounded-xl border">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
