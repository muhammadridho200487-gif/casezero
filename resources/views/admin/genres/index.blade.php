<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Genre
            </h2>

            <a href="{{ route('admin.genres.create') }}"
               class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                + Tambah Genre
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="text-xs uppercase bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-6 py-4">No.</th>
                                    <th class="px-6 py-4">Nama Genre</th>
                                    <th class="px-6 py-4">Slug</th>
                                    <th class="px-6 py-4">Jumlah Case</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($genres as $genre)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            {{ $genres->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $genre->name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $genre->slug }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $genre->cases_count }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.genres.show', $genre) }}"
                                                   class="text-blue-600 hover:underline">
                                                    Detail
                                                </a>

                                                <a href="{{ route('admin.genres.edit', $genre) }}"
                                                   class="text-amber-600 hover:underline">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.genres.destroy', $genre) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus genre ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-red-600 hover:underline">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                            Belum ada genre. Silakan tambahkan genre pertama.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $genres->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
