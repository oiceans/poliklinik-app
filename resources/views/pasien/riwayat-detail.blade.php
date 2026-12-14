<x-layouts.app title="Detail Pemeriksaan">
    @php
        $jadwal = $daftarPoli->jadwalPeriksa;
        $dokter = $jadwal?->dokter;
        $poli = $dokter?->poli;
        $periksa = $daftarPoli->periksa;
        $details = $periksa->detailPeriksas;
        $totalObat = $details->sum(fn($d) => $d->obat->harga ?? 0);
        $jasaDokter = max(0, $periksa->biaya_periksa - $totalObat);
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Detail Hasil Pemeriksaan</h2>
            <p class="mt-1 text-sm text-slate-500">Rincian catatan dokter, resep obat, dan total biaya pemeriksaan.</p>
        </div>
        <a href="{{ route('pasien.riwayat') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Riwayat
        </a>
    </div>

    {{-- Informasi Pendaftaran & Pemeriksaan --}}
    <div class="card mb-6 rounded-2xl border border-slate-200 bg-base-100 shadow-md">
        <div class="card-body p-6">
            <h3 class="mb-4 border-b border-slate-100 pb-3 text-base font-bold text-slate-800">
                Informasi Kunjungan
            </h3>
            <div class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <span class="block text-xs text-slate-500">Poli</span>
                    <span class="font-semibold text-slate-800">{{ $poli->nama_poli ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Dokter Pemeriksa</span>
                    <span class="font-semibold text-slate-800">{{ $dokter->nama ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Nomor Antrian</span>
                    <span class="inline-block rounded-md bg-indigo-50 px-2.5 py-0.5 font-bold text-[#2d4499]">
                        #{{ $daftarPoli->no_antrian }}
                    </span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Jadwal Dokter</span>
                    <span class="font-medium text-slate-800">
                        {{ $jadwal ? $jadwal->hari . ', ' . substr($jadwal->jam_mulai, 0, 5) . '–' . substr($jadwal->jam_selesai, 0, 5) : '-' }}
                    </span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Tanggal Pemeriksaan</span>
                    <span class="font-medium text-slate-800">
                        {{ $periksa->tgl_periksa ? \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d M Y, H:i') : '-' }}
                    </span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Keluhan Awal</span>
                    <span class="font-medium text-slate-800">{{ $daftarPoli->keluhan }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Catatan Dokter --}}
    <div class="card mb-6 rounded-2xl border border-slate-200 bg-base-100 shadow-md">
        <div class="card-body p-6">
            <h3 class="mb-3 flex items-center gap-2 text-base font-bold text-slate-800">
                <i class="fas fa-notes-medical text-[#2d4499]"></i>
                Catatan Dokter
            </h3>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm leading-relaxed text-slate-700">
                {{ $periksa->catatan ?: 'Tidak ada catatan tambahan.' }}
            </div>
        </div>
    </div>

    {{-- Daftar Obat & Total Biaya --}}
    <div class="card rounded-2xl border border-slate-200 bg-base-100 shadow-md">
        <div class="card-body p-6">
            <h3 class="mb-4 flex items-center gap-2 text-base font-bold text-slate-800">
                <i class="fas fa-pills text-[#2d4499]"></i>
                Daftar Obat & Rincian Biaya
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="table w-full">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="py-3 pl-4">No</th>
                            <th class="py-3">Nama Obat</th>
                            <th class="py-3">Kemasan</th>
                            <th class="py-3 pr-4 text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($details as $index => $detail)
                            <tr>
                                <td class="py-3 pl-4 text-slate-600">{{ $index + 1 }}</td>
                                <td class="py-3 font-medium text-slate-800">{{ $detail->obat->nama_obat ?? '-' }}</td>
                                <td class="py-3 text-slate-600">{{ $detail->obat->kemasan ?? '-' }}</td>
                                <td class="py-3 pr-4 text-right font-medium text-slate-800">
                                    Rp {{ number_format($detail->obat->harga ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-500">
                                    Tidak ada resep obat untuk pemeriksaan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex flex-col items-end space-y-2 border-t border-slate-100 pt-4 text-sm">
                <div class="flex w-full max-w-xs justify-between text-slate-600">
                    <span>Biaya Jasa Pemeriksaan</span>
                    <span>Rp {{ number_format($jasaDokter, 0, ',', '.') }}</span>
                </div>
                <div class="flex w-full max-w-xs justify-between text-slate-600">
                    <span>Subtotal Obat</span>
                    <span>Rp {{ number_format($totalObat, 0, ',', '.') }}</span>
                </div>
                <div class="flex w-full max-w-xs justify-between border-t border-slate-200 pt-2 text-base font-bold text-slate-800">
                    <span>Total Biaya</span>
                    <span class="text-[#2d4499]">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>