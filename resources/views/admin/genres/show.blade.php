<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Genre
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-1">Nama Genre</p>
                    <h3 class="text-2xl font-semibold text-gray-900">
                        {{ $genre->name }}
                    </h3>
                </div>

                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-1">Slug</p>
                    <p class="text-gray-900">{{ $genre->slug }}</p>
                </div>

                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-1">Deskripsi</p>
                    <p class="text-gray-900 whitespace-pre-line">
                        {{ $genre->description ?: 'Belum ada deskripsi.' }}
                    </p>
                </div>

                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-2">Daftar Case</p>

                    @forelse ($genre->cases as $case)
                        <div class="border rounded-lg p-4 mb-2">
                            <p class="font-medium text-gray-900">
                                {{ $case->title }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $case->case_code }} · {{ ucfirst($case->status) }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Belum ada Case dalam genre ini.
                        </p>
                    @endforelse
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.genres.index') }}"
                       class="px-4 py-2 text-gray-600 hover:text-gray-900">
                        Kembali
                    </a>

                    <a href="{{ route('admin.genres.edit', $genre) }}"
                       class="px-5 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                        Edit Genre
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
