<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Layanan Perbaikan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Memperbarui data layanan perbaikan perangkat digital Masagi Computer.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="mb-6 p-4 rounded-lg bg-gray-50 border border-gray-100">
                        <p class="text-sm text-gray-500">Kode Resi</p>
                        <p class="font-semibold text-gray-900">
                            {{ $serviceOrder->receipt_code }}
                        </p>
                    </div>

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

                    <form method="POST" action="{{ route('service-orders.update', $serviceOrder) }}" class="space-y-6">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="expected_updated_at" value="{{ $serviceOrder->updated_at->timestamp }}">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="customer_id" class="block text-sm font-medium text-gray-700">
                                    Pelanggan <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                       id="customer_search"
                                       placeholder="Ketik nama atau nomor HP pelanggan..."
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                <select id="customer_id"
                                        name="customer_id"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                    <option value="">Pilih Pelanggan</option>

                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}"
                                            @selected((string) old('customer_id', $serviceOrder->customer_id) === (string) $customer->id)>
                                            {{ $customer->name }} - {{ $customer->phone }}
                                        </option>
                                    @endforeach
                                </select>

                                <p class="text-xs text-gray-500 mt-1">
                                    Ketik untuk mencari, pilihan yang tampil maksimal lima.
                                </p>
                            </div>

                            <div>
                                <label for="device_id" class="block text-sm font-medium text-gray-700">
                                    Perangkat <span class="text-red-500">*</span>
                                </label>

                                <select id="device_id"
                                        name="device_id"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                    <option value="">Pilih Perangkat</option>

                                    @foreach ($devices as $device)
                                        <option value="{{ $device->id }}"
                                                data-customer-id="{{ $device->customer_id }}"
                                                @selected((string) old('device_id', $serviceOrder->device_id) === (string) $device->id)>
                                            {{ $device->customer?->name }} - {{ $device->displayName() ?: 'Perangkat' }}
                                        </option>
                                    @endforeach
                                </select>

                                <p class="text-xs text-gray-500 mt-1">
                                    Perangkat akan menyesuaikan pelanggan yang dipilih, maksimal lima pilihan.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="service_type" class="block text-sm font-medium text-gray-700">
                                    Jenis Layanan <span class="text-red-500">*</span>
                                </label>

                                <select id="service_type"
                                        name="service_type"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                    <option value="">Pilih Jenis Layanan</option>

                                    @foreach ($serviceTypes as $value => $label)
                                        <option value="{{ $value }}" @selected(old('service_type', $serviceOrder->service_type) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="service_location" class="block text-sm font-medium text-gray-700">
                                    Lokasi Layanan <span class="text-red-500">*</span>
                                </label>

                                <select id="service_location"
                                        name="service_location"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                    <option value="">Pilih Lokasi Layanan</option>

                                    @foreach ($serviceLocations as $value => $label)
                                        <option value="{{ $value }}" @selected(old('service_location', $serviceOrder->service_location) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="technician_id" class="block text-sm font-medium text-gray-700">
                                    Teknisi
                                </label>

                                <select id="technician_id"
                                        name="technician_id"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Belum Ditugaskan</option>

                                    @foreach ($technicians as $technician)
                                        <option value="{{ $technician->id }}" @selected((string) old('technician_id', $serviceOrder->technician_id) === (string) $technician->id)>
                                            {{ $technician->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="complaint" class="block text-sm font-medium text-gray-700">
                                Keluhan Pelanggan <span class="text-red-500">*</span>
                            </label>

                            <textarea id="complaint"
                                      name="complaint"
                                      rows="4"
                                      placeholder="Contoh: laptop lemot, layar blank, printer tidak menarik kertas"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      required>{{ old('complaint', $serviceOrder->complaint) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                                       placeholder="Contoh: 150000"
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
                                       placeholder="Contoh: 50000"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="sparepart_cost" class="block text-sm font-medium text-gray-700">
                                    Biaya Suku Cadang
                                </label>

                                <input type="number"
                                       id="sparepart_cost"
                                       name="sparepart_cost"
                                       value="{{ old('sparepart_cost', $serviceOrder->sparepart_cost) }}"
                                       min="0"
                                       step="1000"
                                       placeholder="Contoh: 100000"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h3 class="text-sm font-semibold text-gray-900">
                                Catatan Layanan
                            </h3>

                            <p class="text-xs text-gray-500 mt-1 mb-4">
                                Catatan dapat diperbarui sesuai hasil pemeriksaan dan proses pengerjaan.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="diagnosis_notes" class="block text-sm font-medium text-gray-700">
                                        Catatan Diagnosis
                                    </label>

                                    <textarea id="diagnosis_notes"
                                              name="diagnosis_notes"
                                              rows="3"
                                              placeholder="Hasil pengecekan awal"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('diagnosis_notes', $serviceOrder->diagnosis_notes) }}</textarea>
                                </div>

                                <div>
                                    <label for="work_notes" class="block text-sm font-medium text-gray-700">
                                        Catatan Pengerjaan
                                    </label>

                                    <textarea id="work_notes"
                                              name="work_notes"
                                              rows="3"
                                              placeholder="Catatan proses pengerjaan"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('work_notes', $serviceOrder->work_notes) }}</textarea>
                                </div>

                                <div>
                                    <label for="customer_confirmation_notes" class="block text-sm font-medium text-gray-700">
                                        Catatan Konfirmasi Pelanggan
                                    </label>

                                    <textarea id="customer_confirmation_notes"
                                              name="customer_confirmation_notes"
                                              rows="3"
                                              placeholder="Catatan persetujuan atau konfirmasi pelanggan"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('customer_confirmation_notes', $serviceOrder->customer_confirmation_notes) }}</textarea>
                                </div>

                                <div>
                                    <label for="internal_notes" class="block text-sm font-medium text-gray-700">
                                        Catatan Internal
                                    </label>

                                    <textarea id="internal_notes"
                                              name="internal_notes"
                                              rows="3"
                                              placeholder="Catatan internal toko"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('internal_notes', $serviceOrder->internal_notes) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('service-orders.show', $serviceOrder) }}"
                               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold hover:bg-gray-200">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-gray-700">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const search = document.getElementById('customer_search');
            const pelanggan = document.getElementById('customer_id');
            const device = document.getElementById('device_id');
            const customerUrl = @json(route('service-orders.options.customers'));
            const deviceUrl = @json(route('service-orders.options.devices'));
            let timer, customerSeq = 0, deviceSeq = 0;

            function fill(select, items, placeholder, selected) {
                select.innerHTML = '';
                select.add(new Option(placeholder, ''));
                items.slice(0, 5).forEach(item => select.add(new Option(item.label, item.id)));
                select.value = [...select.options].some(o => o.value === String(selected)) ? String(selected) : '';
            }
            async function loadCustomers() {
                const seq = ++customerSeq, selected = pelanggan.value;
                const url = customerUrl + '?q=' + encodeURIComponent(search.value.trim()) + '&selected_id=' + encodeURIComponent(selected);
                const items = await fetch(url, {headers:{Accept:'application/json'}}).then(r => r.json()).catch(() => []);
                if (seq === customerSeq) fill(pelanggan, items, 'Pilih Pelanggan', selected);
            }
            async function loadDevices(selected = device.value) {
                const seq = ++deviceSeq;
                if (!pelanggan.value) return fill(device, [], 'Pilih Perangkat', '');
                const url = deviceUrl + '?customer_id=' + encodeURIComponent(pelanggan.value) + '&selected_id=' + encodeURIComponent(selected);
                const items = await fetch(url, {headers:{Accept:'application/json'}}).then(r => r.json()).catch(() => []);
                if (seq === deviceSeq) fill(device, items, 'Pilih Perangkat', selected);
            }
            search.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(loadCustomers, 250); });
            pelanggan.addEventListener('change', () => loadDevices(''));
            loadCustomers().then(() => loadDevices());
        });
    </script>
</x-app-layout>