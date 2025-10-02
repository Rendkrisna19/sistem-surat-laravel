<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Surat - Public' }}</title>

  {{-- Google Fonts: Poppins --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  {{-- Tailwind CDN --}}
  <script src="https://cdn.tailwindcss.com"></script>

  {{-- Tailwind config --}}
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { brand: { 600: '#4f46e5', 700: '#4338ca' } },
          fontFamily: { poppins: ['Poppins', 'ui-sans-serif', 'system-ui'] }
        }
      }
    }
  </script>

  @stack('head')
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 font-poppins">

  {{-- NAVBAR --}}
  <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b">
    <nav class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
      <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold">
        {{-- LOGO --}}
        <img src="{{ asset('images/logo-email.png') }}" alt="Logo" class="h-8 w-auto">
        <span class="text-lg">Surat System</span>
      </a>

      <ul class="flex items-center gap-5 text-sm">
        <li><a class="hover:text-brand-600" href="{{ route('public.panduan') }}">Panduan</a></li>
        <li><a class="hover:text-brand-600" href="{{ route('public.surat.step1') }}">Ajukan</a></li>
        <li><a class="hover:text-brand-600" href="{{ route('public.pengajuan.my.form') }}">Pengajuan Saya</a></li>

        <li>
          <form class="flex items-center gap-2"
                onsubmit="event.preventDefault();const k=this.querySelector('input[name=k]').value.trim();if(k){location.href=`/tracking/${encodeURIComponent(k)}`}">
            <input name="k" type="text" placeholder="Kode Tracking"
                   class="w-40 rounded-lg border-gray-300 focus:ring-brand-600 focus:border-brand-600"/>
            <button class="rounded-lg border px-3 py-1.5 hover:bg-gray-50">Lacak</button>
          </form>
        </li>

        @auth
          <li>
            <a href="{{ route('dashboard') }}" class="rounded-lg bg-brand-600 px-3 py-1.5 text-white hover:bg-brand-700">
              Dashboard
            </a>
          </li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="text-sm text-gray-700 hover:text-red-600">Logout</button>
            </form>
          </li>
        @else
          <li>
            <a href="{{ route('login') }}" class="rounded-lg bg-brand-600 px-3 py-1.5 text-white hover:bg-brand-700">
              Login
            </a>
          </li>
        @endauth
      </ul>
    </nav>
  </header>

  {{-- CONTENT --}}
  <main class="max-w-6xl mx-auto px-4 py-8">
    {{ $slot }}
  </main>

  {{-- FOOTER --}}
  <footer class="mt-10 border-t">
    <div class="max-w-6xl mx-auto px-4 py-6 text-sm text-gray-500 flex items-center justify-between">
      <div class="flex items-center gap-2">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-6 w-auto">
        <span>© {{ date('Y') }} Surat System — Public Portal</span>
      </div>
      <div>
        <a href="#" class="hover:text-brand-600">Kebijakan</a> · 
        <a href="#" class="hover:text-brand-600">Kontak</a>
      </div>
    </div>
  </footer>
</body>
</html>
