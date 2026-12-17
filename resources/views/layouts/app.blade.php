<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', config('masagi.name', 'Masagi Service App')) }}</title>
        <meta name="description" content="{{ config('masagi.description') }}">

        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset(config('masagi.logo_icon')) }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Fallback warna tombol kalau class Tailwind belum ke-build */
            .bg-gray-900 { background-color: #111827 !important; }
            .hover\:bg-gray-700:hover { background-color: #374151 !important; }

            .bg-indigo-600 { background-color: #4f46e5 !important; }
            .hover\:bg-indigo-700:hover { background-color: #4338ca !important; }

            .bg-yellow-500 { background-color: #f59e0b !important; }
            .hover\:bg-yellow-600:hover { background-color: #d97706 !important; }

            .bg-red-600 { background-color: #dc2626 !important; }
            .hover\:bg-red-700:hover { background-color: #b91c1c !important; }

            .bg-green-600 { background-color: #16a34a !important; }
            .hover\:bg-green-700:hover { background-color: #15803d !important; }

            .text-white { color: #ffffff !important; }

            .masagi-footer-logo {
                width: 34px !important;
                height: 34px !important;
                max-width: 34px !important;
                max-height: 34px !important;
                object-fit: contain !important;
                display: block !important;
                border-radius: 9999px !important;
            }

            @media print {
                .no-print-global-footer {
                    display: none !important;
                }
            }
        </style>
    </head>

    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <!-- Global Footer -->
            <footer class="no-print-global-footer bg-white border-t border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 text-sm">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset(config('masagi.logo_icon')) }}"
                                 alt="{{ config('masagi.name') }}"
                                 class="masagi-footer-logo"
                                 style="width:34px; height:34px; max-width:34px; max-height:34px; object-fit:contain;">

                            <div>
                                <p class="font-bold text-gray-900">
                                    {{ config('masagi.name') }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ config('masagi.address') }}
                                </p>
                            </div>
                        </div>

                        <div class="text-xs text-gray-500 md:text-right">
                            <p>
                                Telp. {{ config('masagi.phone') }} · HP. {{ config('masagi.mobile') }}
                            </p>
                            <p>
                                {{ config('masagi.operational_hours') }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-t border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-2 text-xs text-gray-500">
                        <p>
                            © {{ date('Y') }} {{ config('masagi.name') }}. Masagi Service App.
                        </p>

                        <a href="{{ config('masagi.maps_url') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="font-semibold underline"
                           style="color: #2563eb;">
                            Lihat Google Maps
                        </a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>