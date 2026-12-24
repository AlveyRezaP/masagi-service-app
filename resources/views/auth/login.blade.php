<x-guest-layout>
    <div class="mb-6 text-center">
        <p class="text-sm font-semibold" style="color: #2563eb;">
            Masagi Service App
        </p>

        <h1 class="mt-1 text-2xl font-bold text-gray-900">
            Login User Internal
        </h1>

        <p class="mt-2 text-sm text-gray-600">
            Masuk untuk mengelola layanan perbaikan, data pelanggan, teknisi, dan laporan.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email"
                          class="block mt-1 w-full"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required
                          autofocus
                          autocomplete="username"
                          placeholder="contoh: admin@masagi.test" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Password" />

            <x-text-input id="password"
                          class="block mt-1 w-full"
                          type="password"
                          name="password"
                          required
                          autocomplete="current-password"
                          placeholder="Masukkan password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me"
                       type="checkbox"
                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                       name="remember">
                <span class="ms-2 text-sm text-gray-600">
                    Ingat saya
                </span>
            </label>
        </div>

        <div class="rounded-md bg-blue-50 border border-blue-100 p-3 text-xs text-blue-800">
            Halaman login hanya digunakan oleh user internal Masagi Computer.
            Pelanggan dapat mengecek status perbaikan melalui halaman tracking.
        </div>

        <div class="flex items-center justify-between gap-3 pt-2">
            <a href="{{ route('tracking.index') }}"
               style="background-color: #e5e7eb; color: #111827;"
               class="px-4 py-2 rounded-md text-sm font-semibold">
                Halaman Tracking
            </a>

            <button type="submit"
                    style="background-color: #111827; color: white;"
                    class="px-5 py-2 rounded-md text-sm font-semibold">
                Login
            </button>
        </div>
    </form>
</x-guest-layout>