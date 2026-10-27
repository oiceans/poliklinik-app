<x-layouts.app title="Pendaftaran Periksa">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Pendaftaran Periksa</h2>
        <p class="mt-1 text-sm text-slate-500">Pilih poli dan jadwal dokter untuk mendaftar pemeriksaan.</p>
    </div>

    <div class="card rounded-2xl border border-slate-200 bg-base-100 shadow-md">
        <div class="card-body p-6 md:p-7">
            <form action="{{ route('pasien.daftar.submit') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label for="id_poli" class="mb-2 block text-sm font-semibold text-slate-700">
                        Poli <span class="text-red-500">*</span>
                    </label>
                    <select id="id_poli" name="id_poli"
                        class="select select-bordered w-full rounded-lg text-sm @error('id_poli') select-error @enderror"
                        required>
                        <option value="">-- Pilih Poli --</option>
                        @foreach($polis as $poli)
                            <option value="{{ $poli->id }}" @selected((string) old('id_poli') === (string) $poli->id)>
                                {{ $poli->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_poli')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="id_jadwal" class="mb-2 block text-sm font-semibold text-slate-700">
                        Jadwal Dokter <span class="text-red-500">*</span>
                    </label>
                    <select id="id_jadwal" name="id_jadwal"
                        class="select select-bordered w-full rounded-lg text-sm @error('id_jadwal') select-error @enderror"
                        required disabled>
                        <option value="">-- Pilih Poli terlebih dahulu --</option>
                        @foreach($jadwals as $jadwal)
                            @if($jadwal->dokter && $jadwal->dokter->poli)
                                <option value="{{ $jadwal->id }}" data-poli-id="{{ $jadwal->dokter->id_poli }}"
                                    @selected((string) old('id_jadwal') === (string) $jadwal->id)>
                                    {{ $jadwal->dokter->nama }} — {{ $jadwal->hari }},
                                    {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    @error('id_jadwal')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="keluhan" class="mb-2 block text-sm font-semibold text-slate-700">
                        Keluhan <span class="text-red-500">*</span>
                    </label>
                    <textarea id="keluhan" name="keluhan" rows="4"
                        placeholder="Tuliskan keluhan yang dirasakan..."
                        class="textarea textarea-bordered w-full rounded-lg text-sm @error('keluhan') textarea-error @enderror"
                        required>{{ old('keluhan') }}</textarea>
                    @error('keluhan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#2d4499] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1e2d6b]">
                        <i class="fas fa-calendar-check"></i>
                        Daftar
                    </button>
                </div>
            </form>
        </div>
    </div>
@push('scripts')
<script>
    (() => {
        const poliSelect = document.getElementById('id_poli');
        const jadwalSelect = document.getElementById('id_jadwal');
        const jadwalOptions = [...jadwalSelect.options].slice(1);
        const oldJadwalId = @json(old('id_jadwal'));

        const updateJadwalOptions = () => {
            const selectedPoli = poliSelect.value;
            let hasAvailableSchedule = false;

            jadwalOptions.forEach((option) => {
                const matchesPoli = selectedPoli && option.dataset.poliId === selectedPoli;
                option.hidden = !matchesPoli;
                hasAvailableSchedule ||= Boolean(matchesPoli);
            });

            jadwalSelect.disabled = !hasAvailableSchedule;
            jadwalSelect.options[0].textContent = selectedPoli
                ? (hasAvailableSchedule ? '-- Pilih Jadwal Dokter --' : 'Belum ada jadwal untuk poli ini')
                : '-- Pilih Poli terlebih dahulu --';

            const currentOption = jadwalSelect.selectedOptions[0];
            if (currentOption && currentOption.dataset.poliId !== selectedPoli) {
                jadwalSelect.value = '';
            }
        };

        poliSelect.addEventListener('change', updateJadwalOptions);
        updateJadwalOptions();

        if (oldJadwalId) {
            jadwalSelect.value = oldJadwalId;
        }
    })();
</script>
@endpush
</x-layouts.app>
