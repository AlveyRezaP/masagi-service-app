<x-guest-layout>
    <div class="mb-6 text-center">
        <p class="text-sm font-semibold" style="color: #2563eb;">
            Konfirmasi Password
        </p>
        <h1 class="mt-1 text-2xl font-bold text-gray-900">
            Area Aman Aplikasi
        </h1>
        <p class="mt-2 text-sm text-gray-600">
            Silakan masukkan password akun Anda untuk melanjutkan proses ini.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Password" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end pt-2">
            <x-primary-button>
                Konfirmasi
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>