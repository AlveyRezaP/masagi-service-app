<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Pelanggan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui data pelanggan Masagi Computer.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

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

                    <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="customer_type" class="block text-sm font-medium text-gray-700">
                                Jenis Pelanggan <span class="text-red-500">*</span>
                            </label>

                            <select id="customer_type"
                                    name="customer_type"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="biasa" @selected(old('customer_type', $customer->customer_type) === 'biasa')>
                                    Pelanggan Biasa
                                </option>
                                <option value="instansi" @selected(old('customer_type', $customer->customer_type) === 'instansi')>
                                    Instansi
                                </option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    Nama Pelanggan <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                       id="name"
                                       name="name"
                                       value="{{ old('name', $customer->name) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       required>
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">
                                    Nomor HP <span class="text-red-500">*</span>
                                </label>

                                <input type="text"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone', $customer->phone) }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       required>
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">
                                Email
                            </label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $customer->email) }}"
                                   placeholder="Opsional"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700">
                                Alamat
                            </label>

                            <textarea id="address"
                                      name="address"
                                      rows="3"
                                      placeholder="Alamat pelanggan"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $customer->address) }}</textarea>
                        </div>

                        <div class="border-t pt-6">
                            <h3 class="text-sm font-semibold text-gray-900">
                                Data Instansi
                            </h3>

                            <p class="text-xs text-gray-500 mt-1 mb-4">
                                Bagian ini diisi jika pelanggan berasal dari instansi.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="institution_name" class="block text-sm font-medium text-gray-700">
                                        Nama Instansi
                                    </label>

                                    <input type="text"
                                           id="institution_name"
                                           name="institution_name"
                                           value="{{ old('institution_name', $customer->institution_name) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label for="institution_contact_person" class="block text-sm font-medium text-gray-700">
                                        Penanggung Jawab Instansi
                                    </label>

                                    <input type="text"
                                           id="institution_contact_person"
                                           name="institution_contact_person"
                                           value="{{ old('institution_contact_person', $customer->institution_contact_person) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label for="institution_phone" class="block text-sm font-medium text-gray-700">
                                        Nomor Kontak Instansi
                                    </label>

                                    <input type="text"
                                           id="institution_phone"
                                           name="institution_phone"
                                           value="{{ old('institution_phone', $customer->institution_phone) }}"
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">
                                Catatan
                            </label>

                            <textarea id="notes"
                                      name="notes"
                                      rows="3"
                                      placeholder="Catatan tambahan jika ada"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $customer->notes) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('customers.show', $customer) }}"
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
</x-app-layout>