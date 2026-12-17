<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terlalu Banyak Percobaan - Masagi Service App</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-white border border-gray-200 rounded-lg shadow-sm p-8 text-center">
        <div class="text-6xl font-bold text-yellow-600 mb-4">
            429
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Terlalu Banyak Percobaan
        </h1>

        <p class="text-sm text-gray-600 mb-6">
            Sistem membatasi percobaan sementara untuk menjaga keamanan. Silakan tunggu beberapa saat sebelum mencoba lagi.
        </p>

        <a href="{{ route('tracking.index') }}"
           style="background-color: #111827; color: white;"
           class="inline-block px-4 py-2 rounded-md text-sm font-semibold">
            Kembali ke Tracking
        </a>
    </div>
</body>
</html>