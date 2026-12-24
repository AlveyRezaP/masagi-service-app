<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Layanan Perbaikan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Mencatat data layanan perbaikan perangkat digital Masagi Computer.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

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

                    @if ($customers->isEmpty())
                        <div class="mb-4 rounded-lg bg-yellow-50 border border-yellow-200 px-4 py-3 text-sm text-yellow-700">
                            Belum ada data customer. Silakan tambahkan customer terlebih dahulu.
                        </div>
                    @endif

                    @if ($devices->isEmpty())
                        <div class="mb-4 rounded-lg bg-yellow-50 border border-yellow-200 px-4 py-3 text-sm text-yellow-700">
                            Belum ada data perangkat. Silakan tambahkan perangkat pada detail customer terlebih dahulu.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('service-orders.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="customer_id" class="block text-sm font-medium text-gray-700">
                                    Customer <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                       id="customer_search"
                                       placeholder="Ketik nama atau nomor HP customer..."
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                                <select id="customer_id"
                                        name="customer_id"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        required>
                                    <option value="">Pilih Customer</option>

                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}"
                                            @selected((string) old('customer_id', $selectedCustomerId) === (string) $customer->id)>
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
                                                @selected((string) old('device_id', $selectedDeviceId) === (string) $device->id)>
                                            {{ $device->customer?->name }} - {{ $device->displayName() ?: 'Perangkat' }}
                                        </option>
                                    @endforeach
                                </select>

                                <p class="text-xs text-gray-500 mt-1">
                                    Perangkat akan menyesuaikan customer yang dipilih, maksimal lima pilihan.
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
                                        <option value="{{ $value }}" @selected(old('service_type') === $value)>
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
                                        <option value="{{ $value }}" @selected(old('service_location', 'toko') === $value)>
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
                                        <option value="{{ $technician->id }}" @selected(old('technician_id') == $technician->id)>
                                            {{ $technician->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <p class="text-xs text-gray-500 mt-1">
                                    Bisa dikosongkan dulu jika teknisi belum ditentukan.
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="complaint" class="block text-sm font-medium text-gray-700">
                                Keluhan Customer <span class="text-red-500">*</span>
                            </label>

                            <textarea id="complaint"
                                      name="complaint"
                                      rows="4"
                                      placeholder="Contoh: laptop lemot, layar blank, printer tidak menarik kertas"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      required>{{ old('complaint') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="estimated_cost" class="block text-sm font-medium text-gray-700">
                                    Estimasi Biaya
                                </label>

                                <input type="number"
                                       id="estimated_cost"
                                       name="estimated_cost"
                                       value="{{ old('estimated_cost') }}"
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
                                       value="{{ old('service_fee') }}"
                                       min="0"
                                       step="1000"
                                       placeholder="Contoh: 50000"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="sparepart_cost" class="block text-sm font-medium text-gray-700">
                                    Biaya Sparepart
                                </label>

                                <input type="number"
                                       id="sparepart_cost"
                                       name="sparepart_cost"
                                       value="{{ old('sparepart_cost') }}"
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
                                Bagian ini boleh dikosongkan saat penerimaan awal.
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
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('diagnosis_notes') }}</textarea>
                                </div>

                                <div>
                                    <label for="work_notes" class="block text-sm font-medium text-gray-700">
                                        Catatan Pengerjaan
                                    </label>

                                    <textarea id="work_notes"
                                              name="work_notes"
                                              rows="3"
                                              placeholder="Catatan proses pengerjaan"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('work_notes') }}</textarea>
                                </div>

                                <div>
                                    <label for="customer_confirmation_notes" class="block text-sm font-medium text-gray-700">
                                        Catatan Konfirmasi Customer
                                    </label>

                                    <textarea id="customer_confirmation_notes"
                                              name="customer_confirmation_notes"
                                              rows="3"
                                              placeholder="Catatan persetujuan atau konfirmasi customer"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('customer_confirmation_notes') }}</textarea>
                                </div>

                                <div>
                                    <label for="internal_notes" class="block text-sm font-medium text-gray-700">
                                        Catatan Internal
                                    </label>

                                    <textarea id="internal_notes"
                                              name="internal_notes"
                                              rows="3"
                                              placeholder="Catatan internal toko"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('internal_notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('service-orders.index') }}"
                               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold hover:bg-gray-200">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-gray-700">
                                Simpan Layanan
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const customerSearch = document.getElementById('customer_search');
            const customerSelect = document.getElementById('customer_id');
            const deviceSelect = document.getElementById('device_id');
            const customerOptions = Array.from(customerSelect.options);
            const deviceOptions = Array.from(deviceSelect.options);
            const maxOptions = 5;

            function filterCustomers() {
                const keyword = customerSearch.value.trim().toLowerCase();
                let shown = 0;

                customerOptions.forEach(function (option) {
                    if (!option.value) {
                        option.hidden = false;
                        option.disabled = false;
                        return;
                    }

                    const isMatch = option.textContent.toLowerCase().includes(keyword);
                    const isSelected = option.value === customerSelect.value;
                    const shouldShow = isSelected || (isMatch && shown < maxOptions);

                    if (isMatch) {
                        shown++;
                    }

                    option.hidden = !shouldShow;
                    option.disabled = !shouldShow;
                });
            }

            function filterDevices() {
                const selectedCustomerId = customerSelect.value;
                const selectedDeviceValue = deviceSelect.value;
                let shown = 0;

                deviceOptions.forEach(function (option) {
                    if (!option.value) {
                        option.hidden = false;
                        option.disabled = false;
                        return;
                    }

                    const optionCustomerId = option.getAttribute('data-customer-id');
                    const isMatch = selectedCustomerId && optionCustomerId === selectedCustomerId;
                    const isSelected = option.value === selectedDeviceValue;
                    const shouldShow = isMatch && (isSelected || shown < maxOptions);

                    if (isMatch) {
                        shown++;
                    }

                    option.hidden = !shouldShow;
                    option.disabled = !shouldShow;
                });

                const selectedOption = deviceSelect.options[deviceSelect.selectedIndex];

                if (selectedOption && selectedOption.disabled) {
                    deviceSelect.value = '';
                }

                if (!selectedCustomerId) {
                    deviceSelect.value = '';
                } else if (selectedDeviceValue) {
                    const stillAvailable = deviceOptions.some(function (option) {
                        return option.value === selectedDeviceValue && !option.disabled;
                    });

                    if (stillAvailable) {
                        deviceSelect.value = selectedDeviceValue;
                    }
                }
            }

            customerSearch.addEventListener('input', filterCustomers);
            customerSelect.addEventListener('change', function () {
                filterCustomers();
                filterDevices();
            });
            filterCustomers();
            filterDevices();
        });
    </script>
</x-app-layout>