<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Perjalanan;
use App\Models\Titipan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function pastikanAdmin(): void
    {
        abort_unless(auth()->user()->role === 'admin', 403);
    }

    public function users()
{
    $this->pastikanAdmin();

    $pengguna = User::latest()->paginate(15);

    $totalPengguna = User::count();
    $totalPengirim = User::where('role', 'pengirim')->count();
    $totalTraveler = User::where('role', 'traveler')->count();
    $totalAdmin = User::where('role', 'admin')->count();

    return view('admin.users', compact(
        'pengguna',
        'totalPengguna',
        'totalPengirim',
        'totalTraveler',
        'totalAdmin'
    ));
}

    public function updateUserRole(Request $request, User $user)
    {
        $this->pastikanAdmin();

        $data = $request->validate([
            'role' => 'required|in:pengirim,traveler,admin',
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('success', 'Peran pengguna berhasil diperbarui.');
    }

    public function trips()
    {
        $this->pastikanAdmin();
        $perjalanans = Perjalanan::with('traveler')->latest()->paginate(15);

        return view('admin.trips', compact('perjalanans'));
    }

    public function shipments()
    {
        $this->pastikanAdmin();
        $titipans = Titipan::with(['pengirim', 'perjalanan.traveler'])->latest()->paginate(15);

        return view('admin.shipments', compact('titipans'));
    }

    public function transactions()
    {
        $this->pastikanAdmin();
        $transaksis = Titipan::with(['pengirim', 'perjalanan.traveler'])
            ->whereIn('status', ['diterima', 'dijemput', 'dalam_perjalanan', 'selesai'])
            ->latest()
            ->paginate(15);

        $totalLunas = Titipan::where('status_pembayaran', 'dibayar')->sum('biaya_titip');
        $totalTertunda = Titipan::where('status_pembayaran', 'belum_bayar')
            ->whereIn('status', ['diterima', 'dijemput', 'dalam_perjalanan', 'selesai'])
            ->sum('biaya_titip');

        return view('admin.transactions', compact('transaksis', 'totalLunas', 'totalTertunda'));
    }

    public function exportUsersPdf()
    {
        $users = \App\Models\User::orderBy('id')->get();
        $columns = ['Nama', 'Email', 'No. HP', 'Role'];
        $rows = $users->map(fn($u) => [
            $u->name ?? '-',
            $u->email ?? '-',
            $u->phone ?? $u->no_hp ?? '-',
            $u->role ?? '-',
        ])->all();

        return view('admin.export-pdf', [
            'title' => 'Laporan Data Pengguna (Semua Data)',
            'columns' => $columns,
            'rows' => $rows,
        ]);
    }

    public function exportTripsPdf()
    {
        $trips = \Illuminate\Support\Facades\Schema::hasTable('perjalanans')
            ? \Illuminate\Support\Facades\DB::table('perjalanans')->orderByDesc('id')->get()
            : collect();
        $columns = ['ID', 'Traveler', 'Asal', 'Tujuan', 'Tanggal', 'Tarif/Status'];
        $rows = $trips->map(fn($t) => [
            $t->id ?? '-',
            $t->traveler_name ?? $t->user_id ?? '-',
            $t->asal ?? $t->kota_asal ?? '-',
            $t->tujuan ?? $t->kota_tujuan ?? '-',
            $t->tanggal_berangkat ?? $t->created_at ?? '-',
            $t->status ?? ($t->tarif ?? '-'),
        ])->all();

        return view('admin.export-pdf', [
            'title' => 'Laporan Data Perjalanan (Semua Data)',
            'columns' => $columns,
            'rows' => $rows,
        ]);
    }

    public function exportShipmentsPdf()
    {
        $items = \Illuminate\Support\Facades\Schema::hasTable('titipans')
            ? \Illuminate\Support\Facades\DB::table('titipans')->orderByDesc('id')->get()
            : collect();
        $columns = ['Kode/ID', 'Barang', 'Asal -> Tujuan', 'Berat (kg)', 'Biaya', 'Status'];
        $rows = $items->map(fn($it) => [
            $it->kode_resi ?? $it->id ?? '-',
            $it->nama_barang ?? $it->barang ?? '-',
            ($it->asal ?? $it->kota_asal ?? '-') . ' -> ' . ($it->tujuan ?? $it->kota_tujuan ?? '-'),
            $it->berat ?? $it->berat_kg ?? '-',
            $it->total_harga ?? $it->biaya ?? '-',
            $it->status ?? '-',
        ])->all();

        return view('admin.export-pdf', [
            'title' => 'Laporan Data Titipan (Semua Data)',
            'columns' => $columns,
            'rows' => $rows,
        ]);
    }

    public function exportTransactionsExcel()
    {
        $table = \Illuminate\Support\Facades\Schema::hasTable('transaksis')
            ? 'transaksis'
            : (\Illuminate\Support\Facades\Schema::hasTable('titipans') ? 'titipans' : null);

        $rows = $table
            ? \Illuminate\Support\Facades\DB::table($table)->orderByDesc('id')->get()
            : collect();

        $filename = 'laporan-transaksi-titipkirim-' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rows, $table) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 agar Excel membaca karakter Indonesia dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['No', 'ID / Kode', 'Pengguna / Barang', 'Rute', 'Nominal / Biaya', 'Status Pembayaran', 'Tanggal']);

            foreach ($rows as $i => $r) {
                $kode = $r->kode_transaksi ?? $r->kode_resi ?? $r->id ?? '-';
                $item = $r->nama_barang ?? $r->barang ?? $r->user_id ?? '-';
                $rute = trim(($r->asal ?? $r->kota_asal ?? '-') . ' -> ' . ($r->tujuan ?? $r->kota_tujuan ?? '-'));
                $nominal = $r->total_harga ?? $r->jumlah ?? $r->biaya ?? 0;
                $status = $r->status_pembayaran ?? $r->payment_status ?? $r->status ?? '-';
                $tgl = $r->created_at ?? '-';

                fputcsv($out, [$i + 1, $kode, $item, $rute, $nominal, $status, $tgl]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}