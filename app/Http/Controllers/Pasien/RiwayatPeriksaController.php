<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPeriksaController extends Controller
{
    public function index()
    {
        $riwayats = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksa',
        ])
            ->where('id_pasien', Auth::id())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('pasien.riwayat', compact('riwayats'));
    }

    public function show(string|int $id)
    {
        $daftarPoli = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksa.detailPeriksas.obat',
        ])
            ->where('id_pasien', Auth::id())
            ->findOrFail($id);

        if (!$daftarPoli->periksa) {
            return redirect()
                ->route('pasien.riwayat')
                ->with('error', 'Pendaftaran ini belum diperiksa oleh dokter.');
        }

        return view('pasien.riwayat-detail', compact('daftarPoli'));
    }
}