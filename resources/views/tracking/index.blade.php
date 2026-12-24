<x-guest-layout wide="true">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        {{-- Kolom Kiri --}}
        <div class="space-y-6">
            <div class="rounded-2xl p-6 text-white"
                 style="background: linear-gradient(135deg, #111827, #2563eb);">
                <div class="flex items-center gap-4">
                    <img src="{{ asset(config('masagi.logo_icon')) }}"
                         alt="{{ config('masagi.name') }}"
                         class="h-16 w-16 rounded-full bg-white object-contain p-1">

                    <div>
                        <p class="text-sm opacity-80">Tracking Layanan</p>
                        <h1 class="text-2xl md:text-3xl font-bold">
                            Cek Status Perbaikan Perangkat
                        </h1>
                    </div>
                </div>

                <p class="mt-5 text-sm md:text-base text-blue-50 leading-relaxed">
                    Masukkan kode resi dan nomor HP pelanggan untuk mengetahui perkembangan layanan
                    perbaikan laptop, komputer, printer, dan perangkat IT lainnya di {{ config('masagi.name') }}.
                </p>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                    <div class="rounded-lg bg-white/10 border border-white/20 p-3">
                        <p class="font-bold">1. Input Resi</p>
                        <p class="text-blue-50 text-xs mt-1">Gunakan kode resi dari tanda terima.</p>
                    </div>

                    <div class="rounded-lg bg-white/10 border border-white/20 p-3">
                        <p class="font-bold">2. Cek Status</p>
                        <p class="text-blue-50 text-xs mt-1">Lihat status dan progress layanan.</p>
                    </div>

                    <div class="rounded-lg bg-white/10 border border-white/20 p-3">
                        <p class="font-bold">3. Ambil Barang</p>
                        <p class="text-blue-50 text-xs mt-1">Datang saat status siap diambil.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                    <h2 class="font-bold text-gray-900">
                        Layanan Masagi
                    </h2>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                        {{ config('masagi.description') }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                    <h2 class="font-bold text-gray-900">
                        Jam Operasional
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        {{ config('masagi.operational_hours') }}
                    </p>

                    <div class="mt-4 rounded-md bg-white border border-gray-200 p-3">
                        <p class="text-sm font-semibold text-gray-900">
                            Lokasi Outlet
                        </p>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ config('masagi.address') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl overflow-hidden border border-gray-200">
                <iframe src="{{ config('masagi.maps_embed_url') }}"
                        width="100%"
                        height="260"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="space-y-4">
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-6">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-900">
                        Form Tracking
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Pastikan kode resi dan nomor HP sesuai dengan data pada tanda terima layanan.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('tracking.search') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="receipt_code" class="block text-sm font-medium text-gray-700">
                            Kode Resi
                        </label>
                        <input type="text"
                               id="receipt_code"
                               name="receipt_code"
                               value="{{ old('receipt_code') }}"
                               placeholder="Contoh: MC-LTP-06-2026-001"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">
                            Nomor HP Pelanggan
                        </label>
                        <input type="text"
                               id="phone"
                               name="phone"
                               value="{{ old('phone') }}"
                               placeholder="Contoh: 08123456789"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               required>
                    </div>

                    <div class="rounded-md bg-blue-50 border border-blue-100 p-3 text-xs text-blue-800">
                        Data tracking hanya menampilkan informasi layanan yang diperlukan pelanggan.
                        Jika data tidak ditemukan, hubungi {{ config('masagi.name') }}.
                    </div>

                    <button type="submit"
                            style="background-color: #111827; color: white;"
                            class="w-full px-4 py-3 rounded-md text-sm font-bold">
                        Cek Status Perbaikan
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
                <h2 class="font-bold text-gray-900">
                    Butuh Bantuan?
                </h2>

                <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                    Jika kode resi tidak ditemukan atau nomor HP tidak sesuai, silakan hubungi Masagi Computer.
                </p>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-700">
                    <div class="rounded-md bg-white border border-gray-200 p-3">
                        <p class="font-semibold text-gray-900">Telepon</p>
                        <p>{{ config('masagi.phone') }}</p>
                    </div>

                    <div class="rounded-md bg-white border border-gray-200 p-3">
                        <p class="font-semibold text-gray-900">HP</p>
                        <p>{{ config('masagi.mobile') }}</p>
                    </div>
                </div>

                <a href="{{ config('masagi.maps_url') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   style="background-color: #2563eb; color: white;"
                   class="mt-4 inline-block w-full text-center px-4 py-2 rounded-md text-sm font-semibold">
                    Buka Lokasi Google Maps
                </a>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <h2 class="font-bold text-gray-900">
                    Catatan Tracking
                </h2>

                <ul class="mt-3 space-y-2 text-sm text-gray-600 list-disc list-inside">
                    <li>Kode resi dapat dilihat pada tanda terima layanan.</li>
                    <li>Nomor HP harus sesuai dengan data saat pendaftaran layanan.</li>
                    <li>Status layanan diperbarui sesuai progress pemeriksaan dan perbaikan.</li>
                </ul>
            </div>
        </div>
    </div>
</x-guest-layout>