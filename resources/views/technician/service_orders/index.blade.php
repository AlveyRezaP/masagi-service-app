<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Layanan Saya
            </h2>
            <p class="text-sm text-gray-500">
                Daftar layanan perbaikan yang ditugaskan kepada teknisi yang sedang login.
            </p>
        </div>
    </x-slot>

    @php
        $statusColors = [
            'pemeriksaan' => '#4f46e5',
            'menunggu_persetujuan' => '#d97706',
            'disetujui' => '#2563eb',
            'perbaikan_servis' => '#7c3aed',
            'siap_diambil' => '#0891b2',
            'selesai' => '#16a34a',
            'batal' => '#dc2626',
            'tidak_dapat_diperbaiki' => '#991b1b',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200">
                    <h3 class="font-bold text-gray-900">
                        Daftar Layanan Ditugaskan
                    </h3>
                    <p class="text-sm text-gray-500">
                        Teknisi hanya dapat melihat layanan yang ditugaskan kepada akun teknisi tersebut.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                    Resi
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                    Pelanggan
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                    Perangkat
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                    Keluhan
                                </th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">
                                    Status
                                </th>
                                <th class="px-5 py-3 text-right text-xs font-bold text-gray-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($serviceOrders as $serviceOrder)
                                <tr>
                                    <td class="px-5 py-4 text-sm">
                                        <div class="font-semibold text-gray-900">
                                            {{ $serviceOrder->receipt_code }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $serviceOrder->received_at ? $serviceOrder->received_at->format('d/m/Y H:i') : '-' }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $serviceOrder->customer?->name ?? '-' }}
                                        <div class="text-xs text-gray-500">
                                            {{ $serviceOrder->customer?->phone ?? '-' }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ ucfirst($serviceOrder->device?->device_type ?? '-') }}
                                        <div class="text-xs text-gray-500">
                                            {{ $serviceOrder->device?->brand ?? '-' }}
                                            {{ $serviceOrder->device?->model ? ' / ' . $serviceOrder->device?->model : '' }}
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-sm text-gray-700 max-w-xs">
                                        {{ \Illuminate\Support\Str::limit($serviceOrder->complaint, 60) }}
                                    </td>

                                    <td class="px-5 py-4 text-sm">
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold"
                                              style="background-color: {{ $statusColors[$serviceOrder->status] ?? '#6b7280' }}; color: white;">
                                            {{ $statusOptions[$serviceOrder->status] ?? $serviceOrder->status }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-sm text-right">
                                        <a href="{{ route('technician.service-orders.show', $serviceOrder) }}"
                                           style="background-color: #4f46e5; color: white;"
                                           class="px-3 py-2 rounded-md text-xs font-semibold">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-sm text-gray-500">
                                        Belum ada layanan yang ditugaskan kepada teknisi ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-4 border-t border-gray-200">
                    {{ $serviceOrders->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>