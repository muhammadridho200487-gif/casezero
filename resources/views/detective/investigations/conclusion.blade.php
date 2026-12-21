<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-[#c6aa70]">
                CaseZero / Final Submission
            </p>

            <h2 class="mt-2 text-2xl font-semibold text-[#f1ede4]">
                Submit Conclusion
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- CASE HEADER --}}
            <section class="rounded-2xl border border-[#304052] bg-[#172330] p-6 shadow-lg sm:p-8">

                <p class="font-mono text-xs uppercase tracking-widest text-[#c6aa70]">
                    {{ $investigation->caseFile->case_code }}
                </p>

                <h1 class="mt-3 font-serif text-3xl font-semibold text-[#f1ede4]">
                    Final Investigation Conclusion
                </h1>

                <p class="mt-2 text-sm text-[#9bafc2]">
                    {{ $investigation->caseFile->title }}
                </p>

                <div class="mt-6 rounded-xl border border-[#c6aa70]/30 bg-[#c6aa70]/10 p-4">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#c6aa70]">
                        Submission Notice
                    </p>

                    <p class="mt-2 text-sm leading-relaxed text-[#f1ede4]">
                        Periksa jawaban sebelum mengirim. Kesimpulan yang
                        sudah dikirim tidak dapat diubah.
                    </p>
                </div>

            </section>

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())
                <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">
                    <p class="mb-2 font-semibold">
                        Submission Error
                    </p>

                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- CONCLUSION FORM --}}
            <form
                method="POST"
                action="{{ route('detective.investigations.conclusion.store', $investigation) }}"
                class="space-y-6"
            >
                @csrf

                {{-- SELECT CULPRIT --}}
                <section class="rounded-2xl border border-[#304052] bg-[#172330] p-6 shadow-lg">

                    <p class="text-xs font-semibold uppercase tracking-widest text-[#c6aa70]">
                        Section 01
                    </p>

                    <h2 class="mt-2 font-serif text-xl font-semibold text-[#f1ede4]">
                        Select Culprit
                    </h2>

                    <p class="mt-2 text-sm text-[#9bafc2]">
                        Tentukan tersangka berdasarkan hasil investigasi.
                    </p>

                    <label for="selected_culprit_id" class="sr-only">
                        Select Culprit
                    </label>

                    <select
                        id="selected_culprit_id"
                        name="selected_culprit_id"
                        required
                        class="mt-4 w-full rounded-xl border-[#304052] bg-[#1c2937] text-[#f1ede4] focus:border-[#c6aa70] focus:ring-[#c6aa70]"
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

                {{-- SELECT MOTIVE --}}
                <section class="rounded-2xl border border-[#304052] bg-[#172330] p-6 shadow-lg">

                    <p class="text-xs font-semibold uppercase tracking-widest text-[#c6aa70]">
                        Section 02
                    </p>

                    <h2 class="mt-2 font-serif text-xl font-semibold text-[#f1ede4]">
                        Select Motive
                    </h2>

                    <p class="mt-2 text-sm text-[#9bafc2]">
                        Pilih motif yang paling sesuai dengan temuanmu.
                    </p>

                    <label for="selected_motive_option_id" class="sr-only">
                        Select Motive
                    </label>

                    <select
                        id="selected_motive_option_id"
                        name="selected_motive_option_id"
                        required
                        class="mt-4 w-full rounded-xl border-[#304052] bg-[#1c2937] text-[#f1ede4] focus:border-[#c6aa70] focus:ring-[#c6aa70]"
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

                {{-- SUPPORTING EVIDENCE --}}
                <section class="rounded-2xl border border-[#304052] bg-[#172330] p-6 shadow-lg">

                    <p class="text-xs font-semibold uppercase tracking-widest text-[#c6aa70]">
                        Section 03
                    </p>

                    <h2 class="mt-2 font-serif text-xl font-semibold text-[#f1ede4]">
                        Supporting Evidence
                    </h2>

                    <p class="mt-2 text-sm text-[#9bafc2]">
                        Pilih 1–5 evidence yang sudah ditemukan.
                    </p>

                    <div class="mt-5 space-y-3">

                        @forelse ($evidences as $evidence)

                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-[#304052] bg-[#1c2937] p-4 transition hover:border-[#c6aa70]">

                                <input
                                    type="checkbox"
                                    name="evidence_ids[]"
                                    value="{{ $evidence->id }}"
                                    class="mt-1 rounded border-[#304052] bg-[#111923] text-[#c6aa70] focus:ring-[#c6aa70]"
                                    @checked(in_array($evidence->id, old('evidence_ids', [])))
                                >

                                <span>
                                    <span class="block font-mono text-xs text-[#c6aa70]">
                                        {{ $evidence->code }}
                                    </span>

                                    <span class="mt-1 block font-medium text-[#f1ede4]">
                                        {{ $evidence->title }}
                                    </span>
                                </span>

                            </label>

                        @empty

                            <p class="rounded-xl border border-[#304052] bg-[#1c2937] p-4 text-sm text-[#9bafc2]">
                                Belum ada evidence yang ditemukan.
                            </p>

                        @endforelse

                    </div>

                </section>

                {{-- FORM ACTIONS --}}
                <div class="flex flex-wrap items-center justify-between gap-4">

                    <a
                        href="{{ route('detective.investigations.show', $investigation) }}"
                        class="rounded-xl border border-[#304052] bg-[#172330] px-5 py-3 text-sm font-medium text-[#f1ede4] transition hover:border-[#c6aa70]"
                    >
                        Kembali ke Investigasi
                    </a>

                    @if ($evidences->isNotEmpty())

                        <button
                            type="submit"
                            class="rounded-xl bg-[#c6aa70] px-6 py-3 text-sm font-semibold text-[#111923] transition hover:bg-[#d8bc82]"
                        >
                            Submit Conclusion
                        </button>

                    @endif

                </div>

            </form>

        </div>
    </div>
</x-app-layout>