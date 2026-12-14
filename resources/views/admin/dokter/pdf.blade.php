<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Dokter</title>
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
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Poliklinik — Laporan Data Dokter</h1>
        <p>Daftar Dokter Terdaftar dan Penempatan Poli</p>
    </div>

    <div class="meta">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} | Total Dokter: {{ $dokters->count() }} orang
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Dokter</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Poli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokters as $index => $dokter)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $dokter->nama }}</strong></td>
                    <td>{{ $dokter->email }}</td>
                    <td>{{ $dokter->no_ktp ?? '-' }}</td>
                    <td>{{ $dokter->no_hp ?? '-' }}</td>
                    <td>{{ $dokter->alamat ?? '-' }}</td>
                    <td>{{ $dokter->poli->nama_poli ?? 'Belum Dipilih' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data dokter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem Informasi Poliklinik
    </div>
</body>
</html>