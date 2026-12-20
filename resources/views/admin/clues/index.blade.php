<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Clue
            </h2>

            <a href="{{ route('admin.clues.create') }}"
               class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                + Tambah Clue
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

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

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Pencarian dan Filter --}}
            <form method="GET"
                  action="{{ route('admin.clues.index') }}"
                  class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 mb-5">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Cari Clue
                        </label>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Masukkan kode atau nama..."
                            class="w-full border-gray-300 rounded-md shadow-sm"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Filter Case
                        </label>

                        <select name="case_id"
                                class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Semua Case</option>

                            @foreach ($cases as $case)
                                <option value="{{ $case->id }}"
                                    @selected(request('case_id') == $case->id)>
                                    {{ $case->code }} - {{ $case->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="flex gap-2 mt-4">
                    <button type="submit"
                            class="px-4 py-2 bg-gray-900 text-white rounded-md hover:bg-gray-700">
                        Cari / Filter
                    </button>

                    <a href="{{ route('admin.clues.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                        Reset
                    </a>
                </div>
            </form>

            {{-- Tabel Clue --}}
            <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kode</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Judul Clue</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Case</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Prasyarat</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($clues as $clue)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $clues->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ $clue->code }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ $clue->title }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $clue->caseFile->title ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        @if ($clue->prerequisite)
                                            {{ $clue->prerequisite->code }} - {{ $clue->prerequisite->title }}
                                        @else
                                            <span class="text-gray-400">Tidak ada</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm whitespace-nowrap">
                                        <a href="{{ route('admin.clues.show', $clue) }}"
                                           class="text-blue-600 hover:text-blue-800 mr-3">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.clues.edit', $clue) }}"
                                           class="text-indigo-600 hover:text-indigo-800 mr-3">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.clues.destroy', $clue) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus Clue ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                        Tidak ada data Clue yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="px-6 py-4">
                    {{ $clues->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
