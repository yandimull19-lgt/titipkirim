<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Laporan PDF TitipKirim' }}</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, Helvetica, sans-serif; }
        body { margin: 24px; color: #0f172a; font-size: 12px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #1d4ed8; padding-bottom: 12px; margin-bottom: 16px; }
        .header h1 { margin: 0 0 4px; font-size: 18px; color: #0f172a; }
        .meta { font-size: 11px; color: #475569; line-height: 1.5; }
        .actions { margin-bottom: 14px; display: flex; gap: 8px; }
        .btn { padding: 8px 14px; border-radius: 8px; border: 0; font-weight: 700; font-size: 12px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #1d4ed8; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; vertical-align: top; }
        th { background: #eff6ff; color: #1e3a8a; font-weight: 700; font-size: 11px; }
        tr:nth-child(even) td { background: #f8fafc; }
        .footer { margin-top: 16px; font-size: 10px; color: #64748b; display: flex; justify-content: space-between; }
        @media print {
            .no-print { display: none !important; }
            body { margin: 10px; }
        }
    </style>
</head>
<body>
    <div class="actions no-print">
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="header">
        <div>
            <h1>{{ $title }}</h1>
            <div class="meta">
                Aplikasi: <strong>TitipKirim</strong> — Kelompok 6 (Ridos Arpailla: 2430407046, Mull Yandi: 2430407029)<br>
                Total Data: <strong>{{ count($rows) }}</strong> baris
            </div>
        </div>
        <div class="meta" style="text-align:right;">
            Dicetak: {{ now()->format('d/m/Y H:i') }} WIB<br>
            Oleh: {{ auth()->user()->name ?? 'Admin' }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:42px;">No</th>
                @foreach($columns as $col)
                    <th>{{ $col }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) + 1 }}" style="text-align:center; color:#64748b;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <span>Sistem Informasi Penitipan &amp; Logistik Perjalanan TitipKirim</span>
        <span>Export Semua Data (PDF)</span>
    </div>
</body>
</html>