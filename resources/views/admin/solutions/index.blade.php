<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Manajemen Solution</h2>
            <a href="{{ route('admin.solutions.create') }}"
               class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                Tambah Solution
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari judul atau kode Case..."
                       class="flex-1 rounded-lg border-gray-300">
                <button class="px-4 py-2 bg-gray-800 text-white rounded-lg">
                    Cari
                </button>
                <a href="{{ route('admin.solutions.index') }}"
                   class="px-4 py-2 bg-gray-200 rounded-lg">Reset</a>
            </form>

            <div class="bg-white shadow-sm rounded-xl overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Case</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Pelaku</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Motif Benar</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($solutions as $solution)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">
                                        {{ $solution->caseFile->title }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $solution->caseFile->case_code }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $solution->culprit->name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $solution->correctMotive->title }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                    <a href="{{ route('admin.solutions.show', $solution) }}"
                                       class="text-blue-600 hover:underline">Detail</a>
                                    <a href="{{ route('admin.solutions.edit', $solution) }}"
                                       class="text-indigo-600 hover:underline">Edit</a>
                                    <form action="{{ route('admin.solutions.destroy', $solution) }}"
                                          method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus Solution ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                    Belum ada Solution.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $solutions->links() }}
        </div>
    </div>
</x-app-layout>
