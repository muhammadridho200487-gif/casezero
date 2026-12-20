<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Case
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="flex items-start justify-between mb-6">
                    <div>
                        <p class="text-sm text-gray-500">{{ $case->case_code }}</p>
                        <h3 class="text-2xl font-semibold text-gray-900 mt-1">
                            {{ $case->title }}
                        </h3>
                        <p class="text-gray-500 mt-2">{{ $case->tagline }}</p>
                    </div>

                    <span class="px-3 py-1 rounded text-sm
                        {{ $case->status === 'published'
                            ? 'bg-green-100 text-green-800'
                            : 'bg-gray-100 text-gray-700' }}">
                        {{ ucfirst($case->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Genre</p>
                        <p class="font-medium text-gray-900">{{ $case->genre->name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Tingkat Kesulitan</p>
                        <p class="font-medium text-gray-900">{{ ucfirst($case->difficulty) }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Slug</p>
                        <p class="font-medium text-gray-900">{{ $case->slug }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Cover Image</p>
                        <p class="font-medium text-gray-900">
                            {{ $case->cover_image ?: 'Belum tersedia' }}
                        </p>
                    </div>
                </div>

                <div class="border-t pt-6 space-y-6">
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Sinopsis</h4>
                        <p class="text-gray-700 whitespace-pre-line">
                            {{ $case->synopsis }}
                        </p>
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Briefing</h4>
                        <p class="text-gray-700 whitespace-pre-line">
                            {{ $case->briefing ?: 'Belum tersedia.' }}
                        </p>
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-900 mb-2">Kronologi</h4>
                        <p class="text-gray-700 whitespace-pre-line">
                            {{ $case->chronology ?: 'Belum tersedia.' }}
                        </p>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 border-t pt-6">
                    <a href="{{ route('admin.cases.index') }}"
                       class="px-4 py-2 text-gray-600 hover:text-gray-900">
                        Kembali
                    </a>

                    <a href="{{ route('admin.cases.edit', $case) }}"
                       class="px-5 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                        Edit Case
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
