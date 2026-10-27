<x-layouts.app title="Periksa Pasien">
    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('periksa-pasien.index') }}"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-200 hover:text-slate-800"
            aria-label="Kembali ke daftar pasien">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Periksa Pasien</h2>
    </div>

    <div class="card rounded-2xl border border-slate-200 bg-base-100 shadow-md">
        <div class="card-body p-6 md:p-7">
            <form action="{{ route('periksa-pasien.store') }}" method="POST" id="periksa-form">
                @csrf
                <input type="hidden" name="id_daftar_poli" value="{{ $id }}">
                <input type="hidden" name="obat_json" id="obat-json" value="{{ old('obat_json', '[]') }}">
                <input type="hidden" name="biaya_periksa" id="biaya-periksa" value="{{ old('biaya_periksa', 0) }}">

                <div class="mb-5">
                    <label for="pilih-obat" class="mb-2 block text-sm font-semibold text-slate-700">
                        Pilih Obat
                    </label>
                    <select id="pilih-obat"
                        class="select select-bordered w-full rounded-lg text-sm focus:outline-none">
                        <option value="">-- Pilih Obat --</option>
                        @foreach($obats as $obat)
                            <option value="{{ $obat->id }}" data-nama="{{ $obat->nama_obat }}"
                                data-kemasan="{{ $obat->kemasan }}" data-harga="{{ $obat->harga }}">
                                {{ $obat->nama_obat }}{{ $obat->kemasan ? ' - '.$obat->kemasan : '' }}
                                (Rp {{ number_format($obat->harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <h3 class="mb-2 text-sm font-semibold text-slate-700">Obat Terpilih</h3>
                    <div id="obat-terpilih" class="min-h-12 space-y-2" aria-live="polite">
                        <p id="obat-kosong" class="py-2 text-sm text-slate-400">Belum ada obat yang dipilih.</p>
                    </div>
                    @error('obat_json')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Total Harga</label>
                    <div id="total-harga" class="rounded-lg bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800">
                        Rp 0
                    </div>
                </div>

                <div class="mb-6">
                    <label for="catatan" class="mb-2 block text-sm font-semibold text-slate-700">
                        Catatan <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <textarea id="catatan" name="catatan" rows="4"
                        placeholder="Masukkan catatan hasil pemeriksaan..."
                        class="textarea textarea-bordered w-full rounded-lg text-sm focus:outline-none @error('catatan') textarea-error @enderror">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#2d4499] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1e2d6b]">
                        <i class="fas fa-save"></i>
                        Simpan
                    </button>
                    <a href="{{ route('periksa-pasien.index') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-slate-100 px-6 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

@push('scripts')
<script>
    (() => {
        const select = document.getElementById('pilih-obat');
        const selectedList = document.getElementById('obat-terpilih');
        const emptyMessage = document.getElementById('obat-kosong');
        const totalDisplay = document.getElementById('total-harga');
        const obatJson = document.getElementById('obat-json');
        const biayaPeriksa = document.getElementById('biaya-periksa');
        const selectedMedicines = new Map();
        const rupiah = new Intl.NumberFormat('id-ID');

        const renderSelectedMedicines = () => {
            selectedList.querySelectorAll('[data-selected-obat]').forEach((item) => item.remove());

            let total = 0;
            selectedMedicines.forEach((medicine, id) => {
                total += medicine.harga;

                const row = document.createElement('div');
                row.dataset.selectedObat = id;
                row.className = 'flex items-center justify-between gap-3 rounded-lg border border-slate-200 px-4 py-3';

                const details = document.createElement('div');
                details.className = 'min-w-0';

                const name = document.createElement('p');
                name.className = 'truncate text-sm font-semibold text-slate-700';
                name.textContent = medicine.nama;

                const price = document.createElement('p');
                price.className = 'text-xs text-slate-500';
                price.textContent = `Rp ${rupiah.format(medicine.harga)}`;
                details.append(name, price);

                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'shrink-0 rounded-lg px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50';
                removeButton.setAttribute('aria-label', `Hapus ${medicine.nama}`);
                removeButton.innerHTML = '<i class="fas fa-trash" aria-hidden="true"></i> Hapus';
                removeButton.addEventListener('click', () => {
                    selectedMedicines.delete(id);
                    renderSelectedMedicines();
                });

                row.append(details, removeButton);
                selectedList.append(row);
            });

            emptyMessage.classList.toggle('hidden', selectedMedicines.size > 0);
            totalDisplay.textContent = `Rp ${rupiah.format(total)}`;
            obatJson.value = JSON.stringify([...selectedMedicines.keys()]);
            biayaPeriksa.value = total;
        };

        select.addEventListener('change', () => {
            const option = select.selectedOptions[0];
            const id = option.value;

            if (id && !selectedMedicines.has(id)) {
                selectedMedicines.set(id, {
                    nama: option.dataset.nama,
                    harga: Number(option.dataset.harga),
                });
                renderSelectedMedicines();
            }

            select.value = '';
        });

        renderSelectedMedicines();
    })();
</script>
@endpush