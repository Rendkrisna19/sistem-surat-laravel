<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Surat - Public' }}</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Tailwind config opsional -->
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { brand: { 600: '#4f46e5', 700: '#4338ca' } }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
  <!-- NAVBAR -->
  <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b">
    <nav class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
      <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold">
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-white">S</span>
        <span>Surat System</span>
      </a>
      <ul class="flex items-center gap-5 text-sm">
        <li><a class="hover:text-brand-600" href="{{ route('public.panduan') }}">Panduan</a></li>
        <li><a class="hover:text-brand-600" href="{{ route('public.surat.step1') }}">Ajukan</a></li>
        <li>
          <form class="flex items-center gap-2"
                onsubmit="event.preventDefault();const k=this.querySelector('input[name=k]').value.trim();if(k){location.href=`/tracking/${encodeURIComponent(k)}`}}">
            <input name="k" type="text" placeholder="Kode Tracking"
                   class="w-40 rounded-lg border-gray-300 focus:ring-brand-600 focus:border-brand-600"/>
            <button class="rounded-lg border px-3 py-1.5 hover:bg-gray-50">Lacak</button>
          </form>
        </li>
      </ul>
    </nav>
  </header>

  <!-- CONTENT -->
  <main class="max-w-6xl mx-auto px-4 py-8">
    {{ $slot }}
  </main>

  <!-- FOOTER -->
  <footer class="mt-10 border-t">
    <div class="max-w-6xl mx-auto px-4 py-6 text-sm text-gray-500">
      © {{ date('Y') }} Surat System — Public Portal
    </div>
  </footer>
</body>
</html>
