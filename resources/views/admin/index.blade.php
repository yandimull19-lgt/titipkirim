@extends('layouts.app')

@section('title', 'Admin')
@section('heading', 'Panel Admin')

@section('content')
    <div class="card">
        <h3>Data Pengguna</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Peran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengguna as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->no_hp ?? '-' }}</td>
                        <td>{{ ucfirst($u->role) }}</td>
                    </tr>
                
{{-- Form Penentuan Kos Jalan oleh Traveler --}}
<div style="margin-top:8px;">
    <form action="{{ url('/titipan/' . $u->id . '/kos-jalan') }}" method="POST" style="display:inline-flex; flex-wrap:wrap; align-items:center; gap:6px; background:#fffbeb; border:1px solid #f59e0b; padding:6px 10px; border-radius:8px;">
        @csrf
        <span style="font-size:0.75rem; font-weight:700; color:#92400e;">🛣️ Kos Jalan (Rp):</span>
        <input type="number" name="kos_jalan" value="{{ $u->kos_jalan ?? 0 }}" min="0" step="1000" placeholder="Contoh: 15000" style="width:110px; padding:4px 8px; font-size:0.78rem; border:1px solid #d97706; border-radius:6px; background:#fff; color:#0f172a; font-weight:600;" required>
        <button type="submit" style="background:#d97706; color:#fff; border:none; padding:5px 12px; border-radius:6px; font-size:0.75rem; font-weight:700; cursor:pointer;">Simpan Kos Jalan</button>
    </form>
</div>
@endforeach
            </tbody>
        </table>
        <div style="margin-top: 14px;">{{ $pengguna->links() }}</div>
    </div>

    <div class="card">
        <h3>Perjalanan Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Traveler</th>
                    <th>Rute</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($perjalanans as $p)
                    <tr>
                        <td>{{ $p->traveler->name }}</td>
                        <td>{{ $p->kota_asal }} → {{ $p->kota_tujuan }}</td>
                        <td>{{ $p->tanggal_berangkat->format('d-m-Y') }}</td>
                        <td>{{ ucfirst($p->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data perjalanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3>Titipan Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Pengirim</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($titipans as $t)
                    <tr>
                        <td>{{ $t->nama_barang }}</td>
                        <td>{{ $t->pengirim->name }}</td>
                        <td>Rp {{ number_format($t->biaya_titip, 0, ',', '.') }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $t->status)) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data titipan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection