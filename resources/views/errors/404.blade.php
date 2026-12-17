<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan - Masagi Service App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-white border border-gray-200 rounded-lg shadow-sm p-8 text-center">
        <div class="text-6xl font-bold text-gray-900 mb-4">
            404
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Halaman Tidak Ditemukan
        </h1>

        <p class="text-sm text-gray-600 mb-6">
            Halaman yang Anda cari tidak tersedia atau alamat URL yang dimasukkan tidak sesuai.
        </p>

        <div class="flex flex-col gap-3">
            @auth
                @if (auth()->user()->hasRole('teknisi'))
                    <a href="{{ route('technician.service-orders.index') }}"
                       style="background-color: #111827; color: white;"
                       class="px-4 py-2 rounded-md text-sm font-semibold">
                        Kembali ke Layanan Saya
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                       style="background-color: #111827; color: white;"
                       class="px-4 py-2 rounded-md text-sm font-semibold">
                        Kembali ke Dashboard
                    </a>
                @endif
            @else
                <a href="{{ route('tracking.index') }}"
                   style="background-color: #111827; color: white;"
                   class="px-4 py-2 rounded-md text-sm font-semibold">
                    Kembali ke Tracking
                </a>
            @endauth

            <button onclick="history.back()"
                    style="background-color: #e5e7eb; color: #111827;"
                    class="px-4 py-2 rounded-md text-sm font-semibold">
                Kembali ke Halaman Sebelumnya
            </button>
        </div>
    </div>
</body>
</html>