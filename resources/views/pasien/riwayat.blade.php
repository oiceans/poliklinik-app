<x-layouts.app title="Riwayat Periksa">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran & Pemeriksaan</h2>
            <p class="mt-1 text-sm text-slate-500">Daftar seluruh riwayat pendaftaran poli Anda diurutkan dari yang terbaru.</p>
        </div>
        <a href="{{ route('pasien.daftar') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-[#2d4499] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1e2d6b]">
            <i class="fas fa-plus"></i>
            Daftar Baru
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-error mb-5 rounded-xl text-sm text-white">
            <i class="fas fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="card overflow-hidden rounded-2xl border border-slate-200 bg-base-100 shadow-md">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="py-4 pl-6" style="padding-left: 1.5rem;">No</th>
                            <th class="py-4">Poli</th>
                            <th class="py-4">Dokter</th>
                            <th class="py-4">Tanggal & Jadwal</th>
                            <th class="py-4 text-center" style="text-align: center;">No. Antrian</th>
                            <th class="py-4 text-center" style="text-align: center;">Status Pemeriksaan</th>
                            <th class="py-4 pr-6 text-center" style="padding-right: 1.5rem; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($riwayats as $index => $item)
                            @php
                                $jadwal = $item->jadwalPeriksa;
                                $dokter = $jadwal?->dokter;
                                $poli = $dokter?->poli;
                                $sudahDiperiksa = !is_null($item->periksa);
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-4 pl-6 font-medium text-slate-600" style="padding-left: 1.5rem;">
                                    {{ $riwayats->firstItem() + $index }}
                                </td>
                                <td class="py-4 font-semibold text-slate-800">
                                    {{ $poli->nama_poli ?? '-' }}
                                </td>
                                <td class="py-4 text-slate-700">
                                    {{ $dokter->nama ?? '-' }}
                                </td>
                                <td class="py-4 text-slate-700">
                                    <div class="font-medium text-slate-800">
                                        {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                    </div>
                                    @if($jadwal)
                                        <div class="text-xs text-slate-500">
                                            {{ $jadwal->hari }}, {{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 text-center" style="text-align: center;">
                                    <span style="display: inline-flex; align-items: center; justify-content: center; padding: 0.35rem 0.75rem; background-color: #eef2ff; color: #2d4499; border-radius: 0.5rem; line-height: 1;"
                                        class="font-bold">
                                        {{ $item->no_antrian }}
                                    </span>
                                </td>
                                <td class="py-4 text-center" style="text-align: center;">
                                    @if($sudahDiperiksa)
                                        <span style="display: inline-flex; align-items: center; justify-content: center; padding: 0.4rem 0.95rem; background-color: #d1fae5; color: #047857; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; line-height: 1;">
                                            Sudah Diperiksa
                                        </span>
                                    @else
                                        <span style="display: inline-flex; align-items: center; justify-content: center; padding: 0.4rem 0.95rem; background-color: #fef3c7; color: #b45309; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; line-height: 1;">
                                            Belum Diperiksa
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 pr-6 text-center" style="padding-right: 1.5rem; text-align: center; white-space: nowrap;">
                                    @if($sudahDiperiksa)
                                        <a href="{{ route('pasien.riwayat.detail', $item->id) }}"
                                            style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; background-color: #2d4499; color: #ffffff;"
                                            class="rounded-lg bg-[#2d4499] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#1e2d6b]">
                                            <i class="fas fa-eye"></i>
                                            <span>Detail</span>
                                        </a>
                                    @else
                                        <span class="text-xs italic text-slate-400">Menunggu periksa</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-500" style="text-align: center;">
                                    <i class="fas fa-folder-open mb-2 text-2xl text-slate-300"></i>
                                    <p>Belum ada riwayat pendaftaran periksa.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($riwayats->total() > 0)
                <div class="border-t border-slate-100 px-6 py-4">
                    @if($riwayats->hasPages())
                        {{ $riwayats->links() }}
                    @else
                        <div class="flex items-center justify-between text-sm text-slate-600">
                            <p>
                                Showing <span class="font-medium">{{ $riwayats->firstItem() }}</span>
                                to <span class="font-medium">{{ $riwayats->lastItem() }}</span>
                                of <span class="font-medium">{{ $riwayats->total() }}</span> results
                            </p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>