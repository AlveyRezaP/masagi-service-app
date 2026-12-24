<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Layanan Perbaikan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Mengelola data layanan perbaikan perangkat digital Masagi Computer.
            </p>
        </div>
    </x-slot>

    @php
        $serviceTypeLabels = [
            'pemeriksaan' => 'Pemeriksaan',
            'service' => 'Service',
            'perbaikan' => 'Perbaikan',
            'instalasi' => 'Instalasi',
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Daftar Layanan Perbaikan
                            </h3>
                            <p class="text-sm text-gray-500">
                                Data layanan digunakan untuk mencatat resi, pelanggan, perangkat, keluhan, teknisi, dan status perbaikan.
                            </p>
                        </div>

                        @if (auth()->user()->hasRole('super_admin'))<a href="{{ route('service-orders.index', ['trashed' => $trashed ? 0 : 1]) }}" class="text-sm font-semibold text-gray-600">{{ $trashed ? 'Daftar Aktif' : 'Data Terhapus' }}</a>@endif
                        <a href="{{ route('service-orders.create') }}"
                           class="inline-flex items-center justify-center px-4 py-2 bg-gray-900 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Tambah Layanan
                        </a>
                    </div>

                    <form method="GET" action="{{ route('service-orders.index') }}" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div class="md:col-span-2">
                                <input type="text"
                                       name="search"
                                       value="{{ $search }}"
                                       placeholder="Cari kode resi, pelanggan, nomor HP, brand, model..."
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <select name="status"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Semua Status</option>

                                    @foreach ($statusOptions as $value => $label)
                                        <option value="{{ $value }}" @selected($status === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex gap-2">
                                <button type="submit"
                                        class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                    Filter
                                </button>

                                @if ($search || $status)
                                    <a href="{{ route('service-orders.index') }}"
                                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold hover:bg-gray-200">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Kode Resi
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Pelanggan
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Perangkat
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Teknisi
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Status
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse ($serviceOrders as $serviceOrder)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-gray-900">
                                                {{ $serviceOrder->receipt_code }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ $serviceOrder->created_at->format('d M Y H:i') }}
                                            </div>
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-gray-900">
                                                {{ $serviceOrder->customer?->name ?? '-' }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ $serviceOrder->customer?->phone ?? '-' }}
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <div class="font-medium text-gray-900">
                                                {{ $serviceOrder->device?->displayName() ?: '-' }}
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500">
                                                Jenis layanan:
                                                {{ $serviceTypeLabels[$serviceOrder->service_type] ?? ucfirst(str_replace('_', ' ', $serviceOrder->service_type)) }}
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $serviceOrder->technician?->name ?? 'Belum ditugaskan' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                                {{ $statusOptions[$serviceOrder->status] ?? str_replace('_', ' ', $serviceOrder->status) }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="flex justify-end items-center gap-3">
                                                @if ($trashed)<form method="POST" action="{{ route('service-orders.restore', $serviceOrder->id) }}">@csrf<button type="submit" class="text-sm font-semibold text-green-600">Pulihkan</button></form>@else<a href="{{ route('service-orders.show', $serviceOrder) }}"
                                                   class="text-sm font-semibold text-indigo-600 hover:text-indigo-900">
                                                    Detail
                                                </a>

                                                <a href="{{ route('service-orders.edit', $serviceOrder) }}"
                                                   class="text-sm font-semibold text-yellow-600 hover:text-yellow-900">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('service-orders.destroy', $serviceOrder) }}"
                                                      onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-sm font-semibold text-red-600 hover:text-red-900">
                                                        `Hapus
                                                    </button>
                                                </form> @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">
                                            Belum ada layanan perbaikan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $serviceOrders->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>