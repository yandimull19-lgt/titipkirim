<?php

namespace App\Http\Controllers;

use App\Models\Perjalanan;
use App\Models\Titipan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TitipanController extends Controller
{
            private function sinkronStatusOtomatis($titipans): void
    {
        foreach ($titipans as $t) {
            if (in_array($t->status, ['ditolak', 'dibatalkan', 'selesai'])) {
                continue;
            }
            $perjalanan = $t->perjalanan;
            $tgl = $perjalanan->tanggal_berangkat ?? null;
            if (!$tgl) continue;

            $jam = $perjalanan->jam_berangkat ?? '08:00:00';
            $berangkat = \Carbon\Carbon::parse(\Carbon\Carbon::parse($tgl)->format('Y-m-d') . ' ' . $jam);

            // Tentukan waktu tiba dari kolom tanggal_tiba/estimasi_tiba, atau default berdasarkan jarak kota
            $tglTibaRaw = $perjalanan->tanggal_tiba ?? $perjalanan->estimasi_tiba ?? null;
            if ($tglTibaRaw) {
                $jamTiba = $perjalanan->jam_tiba ?? '15:00:00'; $tiba = \Carbon\Carbon::parse(\Carbon\Carbon::parse($tglTibaRaw)->format('Y-m-d') . ' ' . $jamTiba);
                if ($tiba->lessThanOrEqualTo($berangkat)) {
                    $tiba = $berangkat->copy()->addHours(6);
                }
            } else {
                $tujuanLower = strtolower($perjalanan->kota_tujuan ?? '');
                $jamTempuh = str_contains($tujuanLower, 'jakarta') || str_contains($tujuanLower, 'medan') ? 48 : 5;
                $tiba = $berangkat->copy()->addHours($jamTempuh);
            }

            $statusBaru = match(true) {
                now()->greaterThanOrEqualTo($tiba) => 'selesai',
                now()->greaterThanOrEqualTo($berangkat) => 'dalam_perjalanan',
                now()->greaterThanOrEqualTo($berangkat->copy()->subMinutes(45)) => 'dijemput',
                now()->greaterThanOrEqualTo($berangkat->copy()->subHours(2)) => 'diterima',
                default => 'menunggu',
            };

            $urutan = ['menunggu' => 1, 'diterima' => 2, 'dijemput' => 3, 'dalam_perjalanan' => 4, 'selesai' => 5];
            if (($urutan[$statusBaru] ?? 1) > ($urutan[$t->status] ?? 1)) {
                $t->update(['status' => $statusBaru]);
            }
        }
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $titipans = Titipan::with(['perjalanan.traveler', 'pengirim'])
                ->latest()
                ->paginate(10);
        } else {
            $titipans = Titipan::with(['perjalanan.traveler'])
                ->where('pengirim_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        $this->sinkronStatusOtomatis($titipans);
        return view('titipan.index', compact('titipans'));
    }

    public function create(Perjalanan $perjalanan)
    {
        return view('titipan.create', compact('perjalanan'));
    }

    public function store(Request $request, Perjalanan $perjalanan)
    {
        $validated = $request->validate([
            'nama_barang'     => 'required|string|max:255',
            'berat_kg'        => 'required|numeric|min:0.1',
            'nama_penerima'   => 'required|string|max:255',
            'no_hp_penerima'  => 'nullable|string|max:30',
            'alamat_penerima' => 'nullable|string|max:500',
            'catatan'         => 'nullable|string|max:500',
            'foto_barang'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_barang')) {
            $fotoPath = $request->file('foto_barang')->store('barang-titipan', 'public');
        }

        $tarifPerKg = $perjalanan->tarif_per_kg ?? $perjalanan->harga_per_kg ?? 10000;
        $biayaTitip = $validated['berat_kg'] * $tarifPerKg;

        Titipan::create([
            'perjalanan_id'     => $perjalanan->id,
            'pengirim_id'       => Auth::id(),
            'nama_barang'       => $validated['nama_barang'],
            'berat_kg'          => $validated['berat_kg'],
            'nama_penerima'     => $validated['nama_penerima'],
            'no_hp_penerima'    => $validated['no_hp_penerima'] ?? null,
            'alamat_penerima'   => $validated['alamat_penerima'] ?? null,
            'catatan'           => $validated['catatan'] ?? $request->input('deskripsi_barang'),
            'foto_barang'       => $fotoPath,
            'biaya_titip'       => $biayaTitip,
            'status'            => 'menunggu',
            'status_pembayaran' => 'belum_bayar',
        ]);

        return redirect()->route('titipan.index')->with('success', 'Pengajuan titipan barang berhasil dikirim.');
    }

    public function tracking()
    {
        $user = Auth::user();

        $query = Titipan::with(['perjalanan.traveler', 'pengirim'])->latest();

        if ($user->role !== 'admin') {
            $query->where('pengirim_id', $user->id);
        }

        $titipans = $query->get();

        $this->sinkronStatusOtomatis($titipans);
        return view('titipan.tracking', compact('titipans'));
    }

    public function payments()
    {
        $user = Auth::user();

        $query = Titipan::with(['perjalanan.traveler', 'pengirim'])->latest();

        if ($user->role !== 'admin') {
            $query->where('pengirim_id', $user->id);
        }

        $titipans = $query->get();

        return view('titipan.payments', compact('titipans'));
    }

    public function pay(Request $request, Titipan $titipan)
    {
        $titipan->update([
            'status_pembayaran' => 'dibayar',
            'metode_pembayaran' => $request->input('metode_pembayaran', 'DANA'),
        ]);

        return back()->with('success', 'Pembayaran via ' . ($request->input('metode_pembayaran', 'DANA')) . ' berhasil dikonfirmasi.');
    }

    public function rate(Request $request, Titipan $titipan)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:500',
        ]);

        $titipan->update([
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih! Penilaian bintang ' . $validated['rating'] . ' untuk traveler berhasil disimpan.');
    }

    public function incoming()
    {
        $user = Auth::user();

        $titipans = Titipan::with(['perjalanan', 'pengirim'])
            ->where(function ($query) use ($user) {
                $query->whereHas('perjalanan', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->orWhereNull('perjalanan_id')
                ->orWhere('status', 'Menunggu Traveler');
            })
            ->latest()
            ->paginate(10);

        return view('titipan.incoming', compact('titipans'));
    }

    public function deliveryUpdates()
    {
        $user = Auth::user();

        $titipans = Titipan::with(['perjalanan', 'pengirim'])
            ->where(function ($query) use ($user) {
                $query->whereHas('perjalanan', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->orWhereNull('perjalanan_id')
                ->orWhere('status', 'Menunggu Traveler');
            })
            ->latest()
            ->paginate(10);

        return view('titipan.updates', compact('titipans'));
    }

    public function updateStatus(Request $request, Titipan $titipan)
    {
        $user = auth()->user();
        $pemilikRuteId = $titipan->perjalanan->user_id ?? $titipan->traveler_id ?? null;
        $isOpenOrder = empty($pemilikRuteId) || ($titipan->status === 'Menunggu Traveler');

        if ($user->role !== 'admin' && !$isOpenOrder && (int) $pemilikRuteId !== (int) $user->id) {
            abort(403, 'Anda tidak berhak mengonfirmasi titipan pada rute traveler lain.');
        }

        $request->validate([
            'status' => 'required|string|max:50',
        ]);

        $updateData = ['status' => $request->status];

        if ($isOpenOrder && $user->role === 'traveler') {
            if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'traveler_id')) {
                $updateData['traveler_id'] = $user->id;
            }
            if (empty($titipan->perjalanan_id)) {
                $perjalanan = \App\Models\Perjalanan::where('user_id', $user->id)->latest()->first();
                if (!$perjalanan) {
                    $perjalanan = \App\Models\Perjalanan::create([
                        'user_id' => $user->id,
                        'kota_asal' => $titipan->kota_asal ?? $titipan->asal ?? 'Kota Asal',
                        'kota_tujuan' => $titipan->kota_tujuan ?? $titipan->tujuan ?? 'Kota Tujuan',
                        'tanggal_berangkat' => now()->toDateString(),
                        'jam_berangkat' => '08:00',
                        'jenis_transportasi' => 'Dikonfirmasi Traveler',
                        'kapasitas_kg' => max(10, (int) ($titipan->berat ?? $titipan->berat_kg ?? 10)),
                        'tarif_per_kg' => 15000,
                        'status' => 'tersedia',
                    ]);
                }
                $updateData['perjalanan_id'] = $perjalanan->id;
            }
        }

        $titipan->update($updateData);

        $pesan = match($request->status) {
            'diproses', 'diterima' => 'Titipan berhasil diterima! Silakan koordinasi penjemputan melalui Chat TitipKirim.',
            'ditolak' => 'Permintaan titipan telah ditolak.',
            default => 'Status pengiriman berhasil diperbarui.',
        };

        return back()->with('success', $pesan);
    }

    public function destroy(\App\Models\Titipan $titipan)
    {
        $user = auth()->user();
        $isTravelerOwner = $titipan->perjalanan && $titipan->perjalanan->user_id === $user->id;
        $isPengirimOwner = $titipan->pengirim_id === $user->id;

        if (!$isTravelerOwner && !$isPengirimOwner && ($user->role ?? '') !== 'admin') {
            abort(403, 'Anda tidak memiliki izin menghapus titipan ini.');
        }

        $perjalananId = $titipan->perjalanan_id;
        $titipan->delete();

        // Hapus otomatis rute perjalanan jika tidak ada lagi titipan di dalamnya
        if ($perjalananId && \App\Models\Titipan::where('perjalanan_id', $perjalananId)->count() === 0) {
            $perjalanan = \App\Models\Perjalanan::find($perjalananId);
            if ($perjalanan && str_contains($perjalanan->jenis_transportasi ?? '', 'Menunggu Konfirmasi')) {
                $perjalanan->delete();
            }
        }

        return back()->with('success', 'Data titipan berhasil dihapus.');
    }
}
