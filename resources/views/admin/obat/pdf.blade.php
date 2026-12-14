<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Obat</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #2d4499; padding-bottom: 10px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 18px; color: #2d4499; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #64748b; }
        .meta { margin-bottom: 12px; font-size: 10px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; }
        th { background-color: #2d4499; color: #ffffff; font-size: 10px; text-transform: uppercase; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Poliklinik — Laporan Data Obat</h1>
        <p>Daftar Stok dan Harga Obat Poliklinik</p>
    </div>

    <div class="meta">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} | Total Item Obat: {{ $obats->count() }} jenis
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th class="text-center">Stok</th>
                <th class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obats as $index => $obat)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $obat->nama_obat }}</strong></td>
                    <td>{{ $obat->kemasan ?? '-' }}</td>
                    <td class="text-center">{{ $obat->stok ?? 0 }}</td>
                    <td class="text-right">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem Informasi Poliklinik
    </div>
</body>
</html>