<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-900">
            Submit Conclusion
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">

            <section class="rounded-xl border bg-white p-6 shadow-sm">
                <p class="font-mono text-xs text-gray-500">
                    {{ $investigation->caseFile->case_code }}
                </p>

                <h1 class="mt-2 text-2xl font-semibold text-gray-900">
                    Final Investigation Conclusion
                </h1>

                <p class="mt-2 text-sm text-gray-600">
                    {{ $investigation->caseFile->title }}
                </p>

                <p class="mt-4 rounded-lg bg-amber-50 p-4 text-sm text-amber-800">
                    Periksa jawaban sebelum mengirim. Kesimpulan yang
                    sudah dikirim tidak dapat diubah.
                </p>
            </section>

            @if ($errors->any())
                <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('detective.investigations.conclusion.store', $investigation) }}"
                class="space-y-6"
            >
                @csrf

                <section class="rounded-xl border bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900">
                        01. Select Culprit
                    </h2>

                    <select
                        name="selected_culprit_id"
                        required
                        class="mt-4 w-full rounded-lg border-gray-300"
                    >
                        <option value="">Pilih tersangka</option>

                        @foreach ($characters as $character)
                            <option
                                value="{{ $character->id }}"
                                @selected(old('selected_culprit_id') == $character->id)
                            >
                                {{ $character->name }}
                            </option>
                        @endforeach
                    </select>
                </section>

                <section class="rounded-xl border bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900">
                        02. Select Motive
                    </h2>

                    <select
                        name="selected_motive_option_id"
                        required
                        class="mt-4 w-full rounded-lg border-gray-300"
                    >
                        <option value="">Pilih motif</option>

                        @foreach ($motives as $motive)
                            <option
                                value="{{ $motive->id }}"
                                @selected(old('selected_motive_option_id') == $motive->id)
                            >
                                {{ $motive->title }}
                            </option>
                        @endforeach
                    </select>
                </section>

                <section class="rounded-xl border bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900">
                        03. Supporting Evidence
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Pilih 1–5 evidence yang sudah ditemukan.
                    </p>

                    <div class="mt-4 space-y-3">
                        @forelse ($evidences as $evidence)
                            <label class="flex items-start gap-3 rounded-lg border p-4">
                                <input
                                    type="checkbox"
                                    name="evidence_ids[]"
                                    value="{{ $evidence->id }}"
                                    class="mt-1 rounded border-gray-300"
                                    @checked(in_array($evidence->id, old('evidence_ids', [])))
                                >

                                <span>
                                    <span class="block font-mono text-xs text-gray-500">
                                        {{ $evidence->code }}
                                    </span>

                                    <span class="block font-medium text-gray-900">
                                        {{ $evidence->title }}
                                    </span>
                                </span>
                            </label>
                        @empty
                            <p class="text-sm text-gray-500">
                                Belum ada evidence yang ditemukan.
                            </p>
                        @endforelse
                    </div>
                </section>

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <a
                        href="{{ route('detective.investigations.show', $investigation) }}"
                        class="text-sm text-gray-600 hover:underline"
                    >
                        Kembali ke investigasi
                    </a>

                    @if ($evidences->isNotEmpty())
                        <button
                            type="submit"
                            class="rounded-lg bg-gray-900 px-6 py-3 text-sm font-medium text-white hover:bg-gray-700"
                        >
                            Submit Conclusion
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</x-app-layout>