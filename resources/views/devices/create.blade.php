<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Perangkat
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Menambahkan data perangkat milik pelanggan Masagi Computer.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="mb-6 p-4 rounded-lg bg-gray-50 border border-gray-100">
                        <p class="text-sm text-gray-500">Customer</p>
                        <p class="font-semibold text-gray-900">
                            {{ $customer->name }}
                        </p>
                        <p class="text-sm text-gray-600">
                            {{ $customer->phone }}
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

                    <form method="POST" action="{{ route('devices.store') }}" class="space-y-6">
                        @csrf

                        <input type="hidden" name="customer_id" value="{{ $customer->id }}">

                        <div>
                            <label for="device_type" class="block text-sm font-medium text-gray-700">
                                Jenis Perangkat <span class="text-red-500">*</span>
                            </label>

                            <select id="device_type"
                                    name="device_type"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                <option value="laptop" @selected(old('device_type') === 'laptop')>
                                    Laptop
                                </option>
                                <option value="pc" @selected(old('device_type') === 'pc')>
                                    PC
                                </option>
                                <option value="printer" @selected(old('device_type') === 'printer')>
                                    Printer
                                </option>
                                <option value="lainnya" @selected(old('device_type') === 'lainnya')>
                                    Lainnya
                                </option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="brand" class="block text-sm font-medium text-gray-700">
                                    Brand
                                </label>

                                <input type="text"
                                       id="brand"
                                       name="brand"
                                       value="{{ old('brand') }}"
                                       placeholder="Contoh: ASUS, Acer, HP, Epson"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label for="model" class="block text-sm font-medium text-gray-700">
                                    Model
                                </label>

                                <input type="text"
                                       id="model"
                                       name="model"
                                       value="{{ old('model') }}"
                                       placeholder="Contoh: ROG GL552VW"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>

                        <div>
                            <label for="serial_number" class="block text-sm font-medium text-gray-700">
                                Serial Number
                            </label>

                            <input type="text"
                                   id="serial_number"
                                   name="serial_number"
                                   value="{{ old('serial_number') }}"
                                   placeholder="Opsional"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="accessories" class="block text-sm font-medium text-gray-700">
                                Kelengkapan Perangkat
                            </label>

                            <textarea id="accessories"
                                      name="accessories"
                                      rows="3"
                                      placeholder="Contoh: charger, tas laptop, kabel power, mouse"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('accessories') }}</textarea>
                        </div>

                        <div>
                            <label for="initial_condition" class="block text-sm font-medium text-gray-700">
                                Kondisi Awal Perangkat
                            </label>

                            <textarea id="initial_condition"
                                      name="initial_condition"
                                      rows="3"
                                      placeholder="Contoh: layar blank, mati total, keyboard error, printer tidak menarik kertas"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('initial_condition') }}</textarea>
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">
                                Catatan
                            </label>

                            <textarea id="notes"
                                      name="notes"
                                      rows="3"
                                      placeholder="Catatan tambahan jika ada"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('customers.show', $customer) }}"
                               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold hover:bg-gray-200">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-gray-700">
                                Simpan Perangkat
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>