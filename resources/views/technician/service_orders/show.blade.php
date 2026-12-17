<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Layanan Saya
            </h2>
            <p class="text-sm text-gray-500">
                Detail layanan perbaikan yang ditugaskan kepada teknisi.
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

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md text-sm">
                    <div class="font-semibold mb-1">Terjadi kesalahan:</div>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('technician.service-orders.index') }}"
                   style="background-color: #e5e7eb; color: #111827;"
                   class="px-4 py-2 rounded-md text-sm font-semibold">
                    Kembali
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-200 flex flex-wrap justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-gray-900">
                                    Informasi Layanan
                                </h3>
                                <p class="text-sm text-gray-500">
                                    Kode resi: {{ $serviceOrder->receipt_code }}
                                </p>
                            </div>

                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold"
                                  style="background-color: {{ $statusColors[$serviceOrder->status] ?? '#6b7280' }}; color: white;">
                                {{ $statusOptions[$serviceOrder->status] ?? $serviceOrder->status }}
                            </span>
                        </div>

                        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                            <div>
                                <p class="text-gray-500">Tanggal Terima</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->received_at ? $serviceOrder->received_at->format('d/m/Y H:i') : '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Service Advisor</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->serviceAdvisor?->name ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Jenis Layanan</p>
                                <p class="font-semibold text-gray-900">
                                    {{ ucfirst($serviceOrder->service_type) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Lokasi Layanan</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->service_location === 'onsite' ? 'Kunjungan / On-site' : 'Layanan di Toko' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Status Persetujuan</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $approvalStatusOptions[$serviceOrder->approval_status] ?? $serviceOrder->approval_status ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Total Biaya</p>
                                <p class="font-semibold text-gray-900">
                                    Rp {{ number_format($serviceOrder->total_cost ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-200">
                            <h3 class="font-bold text-gray-900">
                                Data Customer
                            </h3>
                        </div>

                        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                            <div>
                                <p class="text-gray-500">Nama Customer</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->customer?->name ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">No. HP</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->customer?->phone ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Jenis Customer</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->customer?->customer_type === 'instansi' ? 'Instansi' : 'Customer Biasa' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Instansi</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->customer?->institution_name ?? '-' }}
                                </p>
                            </div>

                            <div class="md:col-span-2">
                                <p class="text-gray-500">Alamat</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->customer?->address ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-200">
                            <h3 class="font-bold text-gray-900">
                                Data Perangkat
                            </h3>
                        </div>

                        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                            <div>
                                <p class="text-gray-500">Jenis Perangkat</p>
                                <p class="font-semibold text-gray-900">
                                    {{ ucfirst($serviceOrder->device?->device_type ?? '-') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Brand / Model</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->device?->brand ?? '-' }}
                                    {{ $serviceOrder->device?->model ? ' / ' . $serviceOrder->device?->model : '' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Serial Number</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->device?->serial_number ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Teknisi</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->technician?->name ?? '-' }}
                                </p>
                            </div>

                            <div class="md:col-span-2">
                                <p class="text-gray-500">Kelengkapan</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->accessories_snapshot ?: '-' }}
                                </p>
                            </div>

                            <div class="md:col-span-2">
                                <p class="text-gray-500">Kondisi Awal</p>
                                <p class="font-semibold text-gray-900">
                                    {{ $serviceOrder->initial_condition_snapshot ?: '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-200">
                            <h3 class="font-bold text-gray-900">
                                Keluhan Customer
                            </h3>
                        </div>

                        <div class="p-5 text-sm text-gray-800 whitespace-pre-line">
                            {{ $serviceOrder->complaint ?: '-' }}
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-200">
                            <h3 class="font-bold text-gray-900">
                                Riwayat Progress
                            </h3>
                            <p class="text-sm text-gray-500">
                                Catatan perubahan status dan aktivitas layanan.
                            </p>
                        </div>

                        <div class="p-5 space-y-4">
                            @forelse ($serviceOrder->logs as $log)
                                <div class="border-l-4 pl-4"
                                     style="border-color: {{ $statusColors[$log->new_status] ?? '#6b7280' }};">
                                    <div class="flex flex-wrap justify-between gap-2">
                                        <div>
                                            <p class="font-semibold text-gray-900">
                                                {{ $log->title }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $log->created_at->format('d/m/Y H:i') }}
                                                —
                                                {{ $log->user?->name ?? '-' }}
                                            </p>
                                        </div>

                                        @if ($log->is_customer_visible)
                                            <span class="text-xs font-semibold text-green-700">
                                                Terlihat Customer
                                            </span>
                                        @else
                                            <span class="text-xs font-semibold text-gray-500">
                                                Internal
                                            </span>
                                        @endif
                                    </div>

                                    @if ($log->description)
                                        <p class="mt-2 text-sm text-gray-700 whitespace-pre-line">
                                            {{ $log->description }}
                                        </p>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">
                                    Belum ada riwayat progress.
                                </p>
                            @endforelse
                        </div>
                    </div>

                </div>

                <div class="space-y-6">
                    <div class="bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-200">
                            <h3 class="font-bold text-gray-900">
                                Update Status Teknisi
                            </h3>
                            <p class="text-sm text-gray-500">
                                Catat perkembangan pekerjaan layanan.
                            </p>
                        </div>

                        <form method="POST"
                              action="{{ route('technician.service-orders.update-status', $serviceOrder) }}"
                              class="p-5 space-y-4">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">
                                    Status Layanan
                                </label>
                                <select id="status"
                                        name="status"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                    @foreach ($statusOptions as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $serviceOrder->status) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="approval_status" class="block text-sm font-medium text-gray-700">
                                    Status Persetujuan
                                </label>
                                <select id="approval_status"
                                        name="approval_status"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach ($approvalStatusOptions as $value => $label)
                                        <option value="{{ $value }}" @selected(old('approval_status', $serviceOrder->approval_status) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="estimated_cost" class="block text-sm font-medium text-gray-700">
                                    Estimasi Biaya
                                </label>
                                <input type="number"
                                       id="estimated_cost"
                                       name="estimated_cost"
                                       value="{{ old('estimated_cost', $serviceOrder->estimated_cost) }}"
                                       min="0"
                                       step="1000"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="service_fee" class="block text-sm font-medium text-gray-700">
                                    Biaya Jasa
                                </label>
                                <input type="number"
                                       id="service_fee"
                                       name="service_fee"
                                       value="{{ old('service_fee', $serviceOrder->service_fee) }}"
                                       min="0"
                                       step="1000"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="sparepart_cost" class="block text-sm font-medium text-gray-700">
                                    Biaya Sparepart
                                </label>
                                <input type="number"
                                       id="sparepart_cost"
                                       name="sparepart_cost"
                                       value="{{ old('sparepart_cost', $serviceOrder->sparepart_cost) }}"
                                       min="0"
                                       step="1000"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="diagnosis_notes" class="block text-sm font-medium text-gray-700">
                                    Catatan Diagnosis
                                </label>
                                <textarea id="diagnosis_notes"
                                          name="diagnosis_notes"
                                          rows="3"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('diagnosis_notes', $serviceOrder->diagnosis_notes) }}</textarea>
                            </div>

                            <div>
                                <label for="work_notes" class="block text-sm font-medium text-gray-700">
                                    Catatan Pekerjaan
                                </label>
                                <textarea id="work_notes"
                                          name="work_notes"
                                          rows="3"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('work_notes', $serviceOrder->work_notes) }}</textarea>
                            </div>

                            <div>
                                <label for="log_title" class="block text-sm font-medium text-gray-700">
                                    Judul Progress
                                </label>
                                <input type="text"
                                       id="log_title"
                                       name="log_title"
                                       value="{{ old('log_title') }}"
                                       placeholder="Contoh: Perangkat sedang diperiksa"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       required>
                            </div>

                            <div>
                                <label for="log_description" class="block text-sm font-medium text-gray-700">
                                    Keterangan Progress
                                </label>
                                <textarea id="log_description"
                                          name="log_description"
                                          rows="3"
                                          placeholder="Tulis keterangan pekerjaan yang dilakukan."
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('log_description') }}</textarea>
                            </div>

                            <div class="flex items-center gap-2">
                                <input type="checkbox"
                                       id="is_customer_visible"
                                       name="is_customer_visible"
                                       value="1"
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                       @checked(old('is_customer_visible', true))>

                                <label for="is_customer_visible" class="text-sm text-gray-700">
                                    Tampilkan progress ini ke customer
                                </label>
                            </div>

                            <button type="submit"
                                    style="background-color: #111827; color: white;"
                                    class="w-full px-4 py-2 rounded-md text-sm font-semibold">
                                Simpan Progress
                            </button>
                        </form>
                    </div>

                    <div class="bg-white border border-gray-200 shadow-sm rounded-lg p-5">
                        <h3 class="font-bold text-gray-900">
                            Catatan
                        </h3>
                        <p class="mt-2 text-sm text-gray-600">
                            Teknisi hanya dapat membuka layanan yang ditugaskan kepada dirinya. Jika layanan tidak ditugaskan, sistem akan menolak akses.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>