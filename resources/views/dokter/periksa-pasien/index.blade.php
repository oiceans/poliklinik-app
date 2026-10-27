<x-layouts.app title="Periksa Pasien">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Periksa Pasien</h2>
    </div>

    <div class="card rounded-2xl border border-slate-200 bg-base-100 shadow-md">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead class="bg-slate-100 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Pasien</th>
                            <th class="px-6 py-4">Keluhan</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-700">
                        @forelse($daftarPasien as $daftar)
                            <tr class="border-t border-slate-100 transition hover:bg-slate-50">
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $daftar->id }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $daftar->pasien->nama }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $daftar->keluhan }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $daftar->no_antrian }}</td>
                                <td class="px-6 py-4 text-right">
                                    @if($daftar->periksas->isNotEmpty())
                                        <span class="inline-flex items-center gap-2 rounded-lg bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700">
                                            <i class="fas fa-circle-check"></i>
                                            Sudah Diperiksa
                                        </span>
                                    @else
                                        <a href="{{ route('periksa-pasien.create', $daftar->id) }}"
                                            class="inline-flex items-center gap-2 rounded-lg bg-amber-500 px-4 py-2 text-xs font-semibold text-white transition hover:bg-amber-600">
                                            <i class="fas fa-stethoscope"></i>
                                            Periksa
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-14 text-center text-slate-400">
                                    <i class="fas fa-inbox mb-3 block text-3xl"></i>
                                    Belum ada pasien dalam antrean.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>