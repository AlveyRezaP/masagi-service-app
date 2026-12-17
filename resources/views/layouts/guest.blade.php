<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', config('masagi.name', 'Masagi Service App')) }}</title>
        <meta name="description" content="{{ config('masagi.description') }}">

        <link rel="icon" type="image/png" href="{{ asset(config('masagi.logo_icon')) }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    @php
        $isWide = $attributes->has('wide') || $attributes->get('wide') === 'true';
    @endphp

    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen bg-gray-100 flex flex-col">
            <main class="flex-1 flex flex-col sm:justify-center items-center px-4 py-8">
                <div class="mb-6 text-center">
                    <a href="{{ route('tracking.index') }}" class="inline-flex justify-center">
                        <img src="{{ asset(config('masagi.logo')) }}"
                             alt="{{ config('masagi.name') }}"
                             class="h-20 w-auto object-contain">
                    </a>

                    <p class="mt-3 text-sm text-gray-600 max-w-md">
                        {{ config('masagi.tagline') }}
                    </p>
                </div>

                <div class="w-full {{ $isWide ? 'max-w-6xl' : 'sm:max-w-md' }} px-6 py-6 bg-white shadow-md overflow-hidden sm:rounded-xl border border-gray-100">
                    {{ $slot }}
                </div>

                @unless ($isWide)
                    <div class="mt-6 text-center text-sm text-gray-600 max-w-xl">
                        <p class="font-semibold text-gray-800">
                            {{ config('masagi.name') }}
                        </p>
                        <p class="mt-1">
                            {{ config('masagi.address') }}
                        </p>
                        <p class="mt-1">
                            Telp. {{ config('masagi.phone') }} · HP. {{ config('masagi.mobile') }}
                        </p>
                        <a href="{{ config('masagi.maps_url') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-block mt-2 font-semibold underline"
                           style="color: #2563eb;">
                            Lihat Lokasi di Google Maps
                        </a>
                    </div>
                @endunless
            </main>

            <footer class="bg-white border-t border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center text-xs text-gray-500">
                    © {{ date('Y') }} {{ config('masagi.name') }}. Penjualan dan service perangkat IT.
                </div>
            </footer>
        </div>
    </body>
</html>