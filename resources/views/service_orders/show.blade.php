<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Layanan Perbaikan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi lengkap layanan perbaikan perangkat digital Masagi Computer.
            </p>
        </div>
    </x-slot>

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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">

                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-500">Kode Resi</p>
                            <h3 class="text-2xl font-bold text-gray-900">
                                {{ $serviceOrder->receipt_code }}
                            </h3>

                            <div class="mt-3">
                                <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                    {{ $statusOptions[$serviceOrder->status] ?? str_replace('_', ' ', $serviceOrder->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                                <a href="{{ route('service-orders.index') }}"
                                class="px-4 py-2 bg-gray-100 text-gray-700 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                                Kembali
                            </a>

                            <a href="{{ route('service-orders.receipt', $serviceOrder) }}"
                                style="background-color: #4f46e5; color: white;"
                                class="px-4 py-2 rounded-md text-sm font-semibold">
                                Cetak Resi
                            </a>

                            <a href="{{ route('service-orders.edit', $serviceOrder) }}"
                                style="background-color: #f59e0b; color: white;"
                                class="px-4 py-2 rounded-md text-sm font-semibold">
                                Edit Layanan
                            </a>

                            @if ($serviceOrder->whatsappUrl())
                                <a href="{{ $serviceOrder->whatsappUrl() }}"
                                    target="_blank" rel="noopener"
                                    style="background-color: #25D366; color: white;"
                                    class="px-4 py-2 rounded-md text-sm font-semibold">
                                    Kirim WhatsApp
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="border border-gray-100 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Customer</p>
                            <p class="font-semibold text-gray-900 mt-1">
                                {{ $serviceOrder->customer?->name ?? '-' }}
                            </p>
                            <p class="text-sm text-gray-600">
                                {{ $serviceOrder->customer?->phone ?? '-' }}
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Perangkat</p>
                            <p class="font-semibold text-gray-900 mt-1">
                                {{ $serviceOrder->device?->displayName() ?: '-' }}
                            </p>
                            <p class="text-sm text-gray-600">
                                SN: {{ $serviceOrder->device?->serial_number ?: '-' }}
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Teknisi</p>
                            <p class="font-semibold text-gray-900 mt-1">
                                {{ $serviceOrder->technician?->name ?? 'Belum ditugaskan' }}
                            </p>
                            <p class="text-sm text-gray-600">
                                Service Advisor: {{ $serviceOrder->serviceAdvisor?->name ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-3">
                                Informasi Layanan
                            </h4>

                            <dl class="space-y-3 text-sm">
                                <div>
                                    <dt class="text-gray-500">Jenis Layanan</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ ucfirst($serviceOrder->service_type) }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Lokasi Layanan</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $serviceOrder->service_location === 'onsite' ? 'Kunjungan / On-site' : 'Layanan di Toko' }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Tanggal Diterima</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $serviceOrder->received_at ? \Carbon\Carbon::parse($serviceOrder->received_at)->format('d M Y H:i') : '-' }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Status Persetujuan</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $approvalOptions[$serviceOrder->approval_status] ?? '-' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-3">
                                Biaya
                            </h4>

                            <dl class="space-y-3 text-sm">
                                <div>
                                    <dt class="text-gray-500">Estimasi Biaya</dt>
                                    <dd class="font-medium text-gray-900">
                                        Rp {{ number_format($serviceOrder->estimated_cost ?? 0, 0, ',', '.') }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Biaya Jasa</dt>
                                    <dd class="font-medium text-gray-900">
                                        Rp {{ number_format($serviceOrder->service_fee ?? 0, 0, ',', '.') }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Biaya Sparepart</dt>
                                    <dd class="font-medium text-gray-900">
                                        Rp {{ number_format($serviceOrder->sparepart_cost ?? 0, 0, ',', '.') }}
                                    </dd>
                                </div>

                                <div class="pt-3 border-t">
                                    <dt class="text-gray-500">Total Biaya</dt>
                                    <dd class="font-bold text-gray-900 text-lg">
                                        Rp {{ number_format($serviceOrder->total_cost ?? 0, 0, ',', '.') }}
                                    </dd>
                                </div>

                                <div class="pt-3 border-t">
                                    <dt class="text-gray-500">Status Pembayaran</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $serviceOrder->paymentStatusLabel() }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Metode Pembayaran</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $serviceOrder->paymentMethodLabel() }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Jumlah Dibayar</dt>
                                    <dd class="font-medium text-gray-900">
                                        Rp {{ number_format($serviceOrder->amount_paid ?? 0, 0, ',', '.') }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-gray-500">Waktu Bayar</dt>
                                    <dd class="font-medium text-gray-900">
                                        {{ $serviceOrder->paid_at ? $serviceOrder->paid_at->format('d M Y H:i') : '-' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="mt-6 border border-gray-100 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-2">
                            Keluhan Customer
                        </h4>

                        <p class="text-sm text-gray-700 whitespace-pre-line">
                            {{ $serviceOrder->complaint }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">
                                Kelengkapan Saat Diterima
                            </h4>

                            <p class="text-sm text-gray-700 whitespace-pre-line">
                                {{ $serviceOrder->accessories_snapshot ?: '-' }}
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">
                                Kondisi Awal
                            </h4>

                            <p class="text-sm text-gray-700 whitespace-pre-line">
                                {{ $serviceOrder->initial_condition_snapshot ?: '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">
                                Catatan Diagnosis
                            </h4>

                            <p class="text-sm text-gray-700 whitespace-pre-line">
                                {{ $serviceOrder->diagnosis_notes ?: '-' }}
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">
                                Catatan Pengerjaan
                            </h4>

                            <p class="text-sm text-gray-700 whitespace-pre-line">
                                {{ $serviceOrder->work_notes ?: '-' }}
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">
                                Catatan Konfirmasi Customer
                            </h4>

                            <p class="text-sm text-gray-700 whitespace-pre-line">
                                {{ $serviceOrder->customer_confirmation_notes ?: '-' }}
                            </p>
                        </div>

                        <div class="border border-gray-100 rounded-lg p-4">
                            <h4 class="font-semibold text-gray-900 mb-2">
                                Catatan Internal
                            </h4>

                            <p class="text-sm text-gray-700 whitespace-pre-line">
                                {{ $serviceOrder->internal_notes ?: '-' }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                        Pencatatan Pembayaran
                    </h3>
                    <p class="text-sm text-gray-500 mb-4">
                        Catat pembayaran customer di sini. Metode dan jumlah wajib diisi kalau statusnya Lunas.
                        Waktu bayar boleh kosong, nanti otomatis memakai waktu sekarang.
                    </p>

                    <form method="POST" action="{{ route('service-orders.update-payment', $serviceOrder) }}">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label for="payment_status" class="block text-sm font-medium text-gray-700">
                                    Status Pembayaran <span class="text-red-500">*</span>
                                </label>

                                <select id="payment_status"
                                        name="payment_status"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                    @foreach ($paymentStatusOptions as $value => $label)
                                        <option value="{{ $value }}" @selected(old('payment_status', $serviceOrder->payment_status) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('payment_status')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="payment_method" class="block text-sm font-medium text-gray-700">
                                    Metode Pembayaran
                                </label>

                                <select id="payment_method"
                                        name="payment_method"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Pilih Metode</option>
                                    @foreach ($paymentMethodOptions as $value => $label)
                                        <option value="{{ $value }}" @selected(old('payment_method', $serviceOrder->payment_method) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('payment_method')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="amount_paid" class="block text-sm font-medium text-gray-700">
                                    Jumlah Dibayar
                                </label>

                                <input type="number"
                                       id="amount_paid"
                                       name="amount_paid"
                                       value="{{ old('amount_paid', $serviceOrder->amount_paid > 0 ? (int) $serviceOrder->amount_paid : (int) $serviceOrder->total_cost) }}"
                                       min="0"
                                       step="any"
                                       placeholder="Contoh: 150000"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('amount_paid')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="paid_at" class="block text-sm font-medium text-gray-700">
                                    Waktu Bayar
                                </label>

                                <input type="datetime-local"
                                       id="paid_at"
                                       name="paid_at"
                                       value="{{ old('paid_at', $serviceOrder->paid_at?->format('Y-m-d\TH:i')) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                @error('paid_at')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <button type="submit"
                                style="background-color: #16a34a; color: white; border: 1px solid #16a34a;"
                                class="mt-4 px-4 py-2 rounded-md text-sm font-semibold">
                            Simpan Pembayaran
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Update Status Layanan
                        </h3>

                        @if ($errors->any())
                            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                                <p class="font-semibold mb-2">Periksa kembali data yang diisi:</p>
                                <ul class="list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('service-orders.update-status', $serviceOrder) }}" class="space-y-4">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">
                                    Status Layanan <span class="text-red-500">*</span>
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
                                    Status Persetujuan Customer
                                </label>

                                <select id="approval_status"
                                        name="approval_status"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach ($approvalOptions as $value => $label)
                                        <option value="{{ $value }}" @selected(old('approval_status', $serviceOrder->approval_status) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="log_title" class="block text-sm font-medium text-gray-700">
                                    Judul Riwayat Status <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                       id="log_title"
                                       name="log_title"
                                       value="{{ old('log_title') }}"
                                       placeholder="Contoh: Pemeriksaan selesai"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       required>
                            </div>

                            <div>
                                <label for="log_description" class="block text-sm font-medium text-gray-700">
                                    Keterangan Riwayat Status
                                </label>

                                <textarea id="log_description"
                                          name="log_description"
                                          rows="3"
                                          placeholder="Contoh: Perangkat sudah diperiksa, menunggu konfirmasi customer."
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('log_description') }}</textarea>
                            </div>

                            <div class="flex items-center gap-2">
                                <input type="checkbox"
                                       id="is_customer_visible"
                                       name="is_customer_visible"
                                       value="1"
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                       checked>

                                <label for="is_customer_visible" class="text-sm text-gray-700">
                                    Tampilkan riwayat ini pada tracking customer
                                </label>
                            </div>

                            <button type="submit"
                            style="background-color: #111827; color: white; border: 1px solid #111827;"
                            class="w-full px-4 py-2 rounded-md text-sm font-semibold">
                            Simpan Status
                        </button>
                        </form>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Riwayat Status
                        </h3>

                        @if ($serviceOrder->logs->count())
                            <div class="space-y-4">
                                @foreach ($serviceOrder->logs as $log)
                                    <div class="border-l-4 border-indigo-200 pl-4 py-2">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="font-semibold text-gray-900">
                                                    {{ $log->title }}
                                                </p>

                                                <p class="text-sm text-gray-500">
                                                    {{ $log->created_at->format('d M Y H:i') }}
                                                    @if ($log->user)
                                                        oleh {{ $log->user->name }}
                                                    @endif
                                                </p>
                                            </div>

                                            @if ($log->is_customer_visible)
                                                <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-700">
                                                    Customer
                                                </span>
                                            @else
                                                <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-700">
                                                    Internal
                                                </span>
                                            @endif
                                        </div>

                                        @if ($log->description)
                                            <p class="text-sm text-gray-700 mt-2 whitespace-pre-line">
                                                {{ $log->description }}
                                            </p>
                                        @endif

                                        <p class="text-xs text-gray-500 mt-2">
                                            {{ $statusOptions[$log->old_status] ?? '-' }}
                                            →
                                            {{ $statusOptions[$log->new_status] ?? '-' }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-gray-500">
                                Belum ada riwayat status.
                            </p>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>