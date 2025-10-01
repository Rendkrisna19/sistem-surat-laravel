<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Admin' }} – Surat System</title>

  <!-- Google Fonts: Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Tailwind + Alpine + Chart.js (CDN) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Poppins', 'ui-sans-serif', 'system-ui'] },
          colors: { brand: { 600: '#4f46e5', 700: '#4338ca' } }
        }
      }
    }
  </script>
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
  <div class="flex">
    <!-- Sidebar -->
    <aside class="w-64 min-h-screen bg-white border-r hidden md:block">
      <div class="h-16 flex items-center px-4 border-b">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-semibold">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white">S</span>
          <span>Surat Admin</span>
        </a>
      </div>
      <nav class="p-3 space-y-1 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.dashboard')?'bg-gray-100 font-medium':'' }}">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
          Dashboard
        </a>
        <a href="{{ route('admin.surat.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.surat.*')?'bg-gray-100 font-medium':'' }}">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 4h8a2 2 0 012 2v12l-6-3-6 3V6a2 2 0 012-2z"/></svg>
          Kelola Surat
        </a>
         <a href="{{ route('admin.pemohon.index') }}"
     class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 {{ request()->routeIs('admin.pemohon.*')?'bg-gray-100 font-medium':'' }}">
    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14c-4.418 0-8 1.79-8 4v2h16v-2c0-2.21-3.582-4-8-4z"/></svg>
    Daftar Pemohon
  </a>
      </nav>
    </aside>

    <!-- Main -->
    <div class="flex-1 min-h-screen">
      <!-- Topbar -->
      <header class="h-16 bg-white border-b flex items-center justify-between px-4">
        <div class="md:hidden">
          <!-- (Opsional) tombol open sidebar mobile -->
        </div>
        <div class="font-medium">{{ $header ?? '' }}</div>
        <div class="flex items-center gap-3">
          <span class="text-sm text-gray-600 hidden sm:block">{{ auth()->user()->name ?? '-' }}</span>
          <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="text-sm px-3 py-1.5 rounded-lg border hover:bg-gray-50">Logout</button>
          </form>
        </div>
      </header>

      <main class="p-6">
        {{ $slot }}
      </main>
    </div>
  </div>
</body>
</html>
