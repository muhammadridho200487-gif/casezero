<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Genre
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <form action="{{ route('admin.genres.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label for="name" class="block font-medium text-sm text-gray-700 mb-2">
                            Nama Genre
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">

                        @error('name')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="slug" class="block font-medium text-sm text-gray-700 mb-2">
                            Slug <span class="text-gray-400">(Opsional)</span>
                        </label>

                        <input type="text"
                               id="slug"
                               name="slug"
                               value="{{ old('slug') }}"
                               placeholder="Contoh: crime-mystery"
                               class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">

                        @error('slug')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="description" class="block font-medium text-sm text-gray-700 mb-2">
                            Deskripsi <span class="text-gray-400">(Opsional)</span>
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.genres.index') }}"
                           class="px-4 py-2 text-gray-600 hover:text-gray-900">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-5 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                            Simpan Genre
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
