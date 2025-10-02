@php
  $role = strtoupper(auth()->user()->role ?? '');
@endphp

<nav x-data="{ open:false }" class="border-b bg-white">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex h-16 justify-between">
      {{-- LEFT: Brand --}}
      <div class="flex">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
          {{-- Ganti ke logo kamu --}}
          <img src="{{ asset('images/logo.png') }}" alt="Surat System" class="h-8 w-8 rounded-full object-contain">
          <span class="font-semibold tracking-tight">Surat System</span>
        </a>

        {{-- Primary links (opsional) --}}
        <div class="hidden sm:-my-px sm:ms-8 sm:flex">
          <a href="{{ route('dashboard') }}"
             class="inline-flex items-center px-1 pt-1 text-sm {{ request()->routeIs('dashboard') ? 'border-b-2 border-indigo-600 text-gray-900' : 'text-gray-600 hover:text-gray-900' }}">
            Dashboard
          </a>

          @if ($role === 'FINANCE')
            <a href="{{ route('finance.surat.inbox') }}" class="ms-6 inline-flex items-center px-1 pt-1 text-sm text-gray-600 hover:text-gray-900">Inbox</a>
          @elseif ($role === 'ACADEMIC')
            <a href="{{ route('akademik.surat.inbox') }}" class="ms-6 inline-flex items-center px-1 pt-1 text-sm text-gray-600 hover:text-gray-900">Inbox</a>
          @elseif ($role === 'ADMINISTRASI')
            <a href="{{ route('administrasi.surat.inbox') }}" class="ms-6 inline-flex items-center px-1 pt-1 text-sm text-gray-600 hover:text-gray-900">Inbox</a>
          @elseif ($role === 'ADMIN')
            <a href="{{ route('admin.surat.index') }}" class="ms-6 inline-flex items-center px-1 pt-1 text-sm text-gray-600 hover:text-gray-900">Data Surat</a>
          @endif
        </div>
      </div>

      {{-- RIGHT: user --}}
      <div class="hidden sm:ms-6 sm:flex sm:items-center">
        {{-- Role badge --}}
        @if ($role)
          <span class="me-3 inline-flex items-center rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-700">
            {{ str_replace('_',' ', $role) }}
          </span>
        @endif

        {{-- Settings Dropdown --}}
        <x-dropdown align="right" width="48">
          <x-slot name="trigger">
            <button class="flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none">
              <div>{{ auth()->user()->name }}</div>
              <div class="ms-1">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </button>
          </x-slot>

          <x-slot name="content">
            <x-dropdown-link href="{{ route('dashboard') }}">Dashboard</x-dropdown-link>
            {{-- <x-dropdown-link href="{{ route('profile.edit') }}">Profile</x-dropdown-link> --}}
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <x-dropdown-link href="{{ route('logout') }}"
                               onclick="event.preventDefault(); this.closest('form').submit();">
                Log out
              </x-dropdown-link>
            </form>
          </x-slot>
        </x-dropdown>
      </div>

      {{-- Mobile hamburger --}}
      <div class="-me-2 flex items-center sm:hidden">
        <button @click="open = !open"
          class="inline-flex items-center justify-center rounded-md p-2 text-gray-600 hover:bg-gray-100 hover:text-gray-900 focus:outline-none">
          <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
            <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex"
                  stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 6h16M4 12h16M4 18h16" />
            <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden"
                  stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  {{-- Mobile menu --}}
  <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden border-t">
    <div class="space-y-1 px-4 py-3">
      <a href="{{ route('dashboard') }}" class="block text-gray-700">Dashboard</a>

      @if ($role === 'FINANCE')
        <a href="{{ route('finance.surat.inbox') }}" class="block text-gray-700">Inbox</a>
      @elseif ($role === 'ACADEMIC')
        <a href="{{ route('akademik.surat.inbox') }}" class="block text-gray-700">Inbox</a>
      @elseif ($role === 'ADMINISTRASI')
        <a href="{{ route('administrasi.surat.inbox') }}" class="block text-gray-700">Inbox</a>
      @elseif ($role === 'ADMIN')
        <a href="{{ route('admin.surat.index') }}" class="block text-gray-700">Data Surat</a>
      @endif
    </div>
    <div class="border-t px-4 py-3">
      <div class="font-medium text-gray-800">{{ auth()->user()->name }}</div>
      <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>
      {{-- <div class="mt-3">
        <a href="{{ route('profile.edit') }}" class="block text-gray-700">Profile</a>
        <form method="POST" action="{{ route('logout') }}" class="mt-1">
          @csrf
          <button class="text-left text-gray-700">Log out</button>
        </form>
      </div> --}}
    </div>
  </div>
</nav>
