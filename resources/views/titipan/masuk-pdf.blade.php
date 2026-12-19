<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Titipan Masuk - TitipKirim</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; margin: 24px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #1d4ed8; padding-bottom: 12px; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: 700; color: #0f172a; margin: 0; }
        .meta { font-size: 11px; color: #475569; margin-top: 4px; }
        .btn-print { background: #1d4ed8; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; font-size: 12px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #eff6ff; color: #1e3a8a; font-size: 11px; text-transform: uppercase; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10px; background: #e2e8f0; color: #0f172a; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1 class="title">Laporan Titipan Masuk (Traveler)</h1>
            <div class="meta">
                Traveler: {{ auth()->user()->name ?? '-' }} ({{ auth()->user()->email ?? '-' }})<br>
                Dicetak: {{ now()->format('d/m/Y H:i') }} | Total Paket: {{ $titipanMasuk->count() }}
            </div>
        </div>
        <div class="no-print">
            <a href="{{ route('titipan.incoming') }}" style="display:inline-block;background:#e2e8f0;color:#0f172a;text-decoration:none;padding:8px 14px;border-radius:6px;font-size:12px;margin-right:6px;">Kembali</a><button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Resi &amp; Barang</th>
                <th>Pengirim &amp; Penerima</th>
                <th>Rute</th>
                <th>Berat &amp; Biaya</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($titipanMasuk as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>#TK-{{ str_pad($t->id, 5, '0', STR_PAD_LEFT) }}</strong><br>{{ $t->nama_barang ?? '-' }}</td>
                    <td>Pengirim: {{ $t->pengirim->name ?? '-' }}<br>Penerima: {{ $t->nama_penerima ?? '-' }}</td>
                    <td>{{ $t->perjalanan->kota_asal ?? '-' }} &rarr; {{ $t->perjalanan->kota_tujuan ?? '-' }}</td>
                    <td>{{ number_format((float) ($t->berat_kg ?? 0), 2, ',', '.') }} kg<br>Rp {{ number_format((float) ($t->biaya_titip ?? 0), 0, ',', '.') }}</td>
                    <td><span class="badge">{{ $t->status ?? '-' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;">Belum ada data titipan masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>