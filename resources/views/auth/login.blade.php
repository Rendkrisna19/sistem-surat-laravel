<x-guest-layout>
  <!-- Session Status -->
  <x-auth-session-status class="mb-4" :status="session('status')" />

  <form method="POST" action="{{ route('login') }}" class="space-y-6">
    @csrf

    <!-- Email Address -->
    <div>
      <x-input-label for="email" :value="__('Email')" />
      <x-text-input id="email"
        class="stroke-input block mt-1 w-full"
        type="email"
        name="email"
        :value="old('email')"
        required autofocus autocomplete="username" />
      <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <!-- Password -->
    <div>
      <x-input-label for="password" :value="__('Password')" />
      <x-text-input id="password"
        class="stroke-input block mt-1 w-full"
        type="password"
        name="password"
        required autocomplete="current-password" />
      <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <!-- Remember Me -->
    <div class="block">
      <label for="remember_me" class="inline-flex items-center">
        <input id="remember_me" type="checkbox"
               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
               name="remember">
        <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
      </label>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-between">
      @if (Route::has('password.request'))
        <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
           href="{{ route('password.request') }}">
          {{ __('Forgot your password?') }}
        </a>
      @endif

      <x-primary-button class="ms-3">
        {{ __('Log in') }}
      </x-primary-button>
    </div>
  </form>

  @push('head')
    <style>
      .stroke-input {
        border-radius: 0.75rem;
        border: 1.5px solid #e5e7eb; /* gray-300 */
        background: linear-gradient(#fff,#fff) padding-box,
                    linear-gradient(135deg,#e5e7eb,#f3f4f6) border-box;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.9),
                    0 1px 2px rgba(0,0,0,.04);
        transition: box-shadow .2s, border-color .2s;
        padding: .6rem .75rem;
      }
      .stroke-input:hover {
        border-color: #d1d5db;
      }
      .stroke-input:focus {
        outline: none;
        border-color: #4f46e5; /* brand */
        box-shadow: 0 0 0 4px rgba(79,70,229,.12),
                    inset 0 1px 0 rgba(255,255,255,.9),
                    0 2px 6px rgba(79,70,229,.15);
      }
    </style>
  @endpush
</x-guest-layout>
