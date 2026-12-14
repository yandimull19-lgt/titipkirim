<?php

namespace App\Http\Controllers;

use App\Models\Perjalanan;
use Illuminate\Http\Request;

class PerjalananController extends Controller
{
    public function index(Request $request)
    {
        $query = Perjalanan::with('traveler')
            ->where('status', 'tersedia')
            ->whereDate('tanggal_berangkat', '>=', now()->toDateString());

        if ($request->filled('kota_asal')) {
            $query->where('kota_asal', 'like', '%' . $request->kota_asal . '%');
        }

        if ($request->filled('kota_tujuan')) {
            $query->where('kota_tujuan', 'like', '%' . $request->kota_tujuan . '%');
        }

        if ($request->filled('tanggal_berangkat')) {
            $query->whereDate('tanggal_berangkat', $request->tanggal_berangkat);
        }

        $perjalanans = $query->latest('id')->paginate(10)->withQueryString();

        return view('perjalanan.index', compact('perjalanans'));
    }

    public function mine()
    {
        if (auth()->check() && auth()->user()->role === 'pengirim') {
        // abort(403, 'Hanya akun Traveler yang dapat mengelola jadwal rute perjalanan.');
        }
        $perjalanans = Perjalanan::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('perjalanan.mine', compact('perjalanans'));
    }

    public function create()
    {
        if (auth()->check() && auth()->user()->role === 'pengirim') {
        // abort(403, 'Hanya akun Traveler yang dapat mengelola jadwal rute perjalanan.');
        }
        return view('perjalanan.create');
    }

    public function store(Request $request)
    {
        // PENGIRIM_OPEN_REQUEST_FIX: Jika Pengirim membuat permintaan rute baru di /perjalanan/buat,
        // langsung simpan sebagai Titipan terbuka (traveler_id = NULL) agar Traveler 1-5 bisa mengambilnya!
        if (auth()->check() && (auth()->user()->role ?? 'pengirim') === 'pengirim') {
            $tData = [
                'pengirim_id' => auth()->id(),
            ];
            $tCols = \Illuminate\Support\Facades\Schema::getColumnListing('titipans');
            $asalVal = $request->input('kota_asal') ?? $request->input('asal') ?? '-';
            $tujuanVal = $request->input('kota_tujuan') ?? $request->input('tujuan') ?? '-';
            $beratVal = floatval($request->input('berat') ?? $request->input('berat_kg') ?? $request->input('estimasi_berat') ?? 1) ?: 1;
            $normAsal = strtolower(trim((string) $asalVal));
            $normTujuan = strtolower(trim((string) $tujuanVal));
            $pairKey = ($normAsal <= $normTujuan) ? ($normAsal . '|' . $normTujuan) : ($normTujuan . '|' . $normAsal);

            // Master jarak & tarif per rute kota (bolak-balik): [jarak_km, tarif_dasar_rute, tarif_per_km, tarif_per_kg]
            $routeMatrix = [
                'batusangkar|padang'         => [95,  10000, 150, 4000],
                'batusangkar|payakumbuh'     => [45,  8000,  150, 3500],
                'padang|payakumbuh'          => [125, 12000, 150, 4500],
                'batusangkar|bukittinggi'    => [48,  8000,  150, 3500],
                'bukittinggi|padang'         => [90,  10000, 150, 4000],
                'batusangkar|solok'          => [65,  9000,  150, 3500],
                'batusangkar|padang panjang' => [22,  7000,  150, 3000],
                'jakarta|bandung'            => [150, 15000, 150, 5000],
            ];

            if (isset($routeMatrix[$pairKey])) {
                [$jarakKm, $baseTarif, $tarifPerKm, $tarifPerKg] = $routeMatrix[$pairKey];
            } else {
                $jarakKm = ($normAsal !== '' && $normTujuan !== '' && $normAsal !== $normTujuan) ? 50 : 15;
                $baseTarif = 8000;
                $tarifPerKm = 150;
                $tarifPerKg = 4000;
            }

            $rawTarif = $baseTarif + ($jarakKm * $tarifPerKm) + ($beratVal * $tarifPerKg);
            $tarifDasar = max(15000, (int) (round($rawTarif / 500) * 500));

            if (in_array('asal', $tCols)) $tData['asal'] = $asalVal;
            if (in_array('kota_asal', $tCols)) $tData['kota_asal'] = $asalVal;
            if (in_array('tujuan', $tCols)) $tData['tujuan'] = $tujuanVal;
            if (in_array('kota_tujuan', $tCols)) $tData['kota_tujuan'] = $tujuanVal;
            if (in_array('nama_barang', $tCols)) $tData['nama_barang'] = $request->input('nama_barang') ?? $request->input('barang') ?? 'Barang Titipan';
            if (in_array('barang', $tCols)) $tData['barang'] = $request->input('nama_barang') ?? $request->input('barang') ?? 'Barang Titipan';
            if (in_array('berat', $tCols)) $tData['berat'] = $beratVal;
            if (in_array('berat_kg', $tCols)) $tData['berat_kg'] = $beratVal;
            if (in_array('tarif_dasar_pengirim', $tCols)) $tData['tarif_dasar_pengirim'] = $tarifDasar;
            if (in_array('kos_jalan', $tCols)) $tData['kos_jalan'] = 0;
            if (in_array('total_harga', $tCols)) $tData['total_harga'] = $tarifDasar;
            if (in_array('biaya', $tCols)) $tData['biaya'] = $tarifDasar;
            if (in_array('biaya_titip', $tCols)) $tData['biaya_titip'] = $tarifDasar;
            if (in_array('nama_penerima', $tCols)) $tData['nama_penerima'] = $request->input('nama_penerima') ?? $request->input('penerima') ?? '-';
            if (in_array('no_hp_penerima', $tCols)) $tData['no_hp_penerima'] = $request->input('no_hp_penerima') ?? $request->input('telepon_penerima') ?? '-';
            if (in_array('alamat_penerima', $tCols)) $tData['alamat_penerima'] = $request->input('alamat_penerima') ?? '-';
            if (in_array('catatan', $tCols)) $tData['catatan'] = $request->input('catatan') ?? '';
            if (in_array('status', $tCols)) $tData['status'] = 'Menunggu Traveler';
            if (in_array('created_at', $tCols)) $tData['created_at'] = now();
            if (in_array('updated_at', $tCols)) $tData['updated_at'] = now();

            $selectedTravelerId = (int) $request->input('traveler_id');
            $assignedTravelerId = $selectedTravelerId > 0
                ? $selectedTravelerId
                : (\App\Models\User::where('role', 'traveler')->value('id') ?? 3);

            // Buat entri baru di tabel perjalanans agar muncul di Daftar Rute Perjalanan Tersedia (/perjalanan)
            $perjalananBaru = \App\Models\Perjalanan::create([
                'user_id' => $assignedTravelerId,
                'kota_asal' => $asalVal,
                'kota_tujuan' => $tujuanVal,
                'tanggal_berangkat' => $request->input('tanggal_berangkat') ?? now()->toDateString(),
                'jam_berangkat' => $request->input('jam_berangkat') ?? '08:00',
                'jenis_transportasi' => $selectedTravelerId > 0 ? 'Rute Titipan Pengirim' : 'Menunggu Konfirmasi Traveler',
                'kapasitas_kg' => max(10, (int) $beratVal),
                'tarif_per_kg' => 15000,
                'status' => 'tersedia',
                'catatan' => $request->input('nama_barang') ?? '',
            ]);

            if ($selectedTravelerId > 0 && in_array('traveler_id', $tCols)) {
                $tData['traveler_id'] = $selectedTravelerId;
            }
            if (in_array('perjalanan_id', $tCols)) {
                $tData['perjalanan_id'] = $perjalananBaru->id;
            }

            \Illuminate\Support\Facades\DB::table('titipans')->insert($tData);
            $travelerLabel = $selectedTravelerId > 0
                ? (\App\Models\User::find($selectedTravelerId)->name ?? 'Traveler terpilih')
                : 'Traveler';
            return redirect('/riwayat-titipan')->with('success', 'Permintaan pengiriman ' . $asalVal . ' ? ' . $tujuanVal . ' berhasil dibuat untuk ' . $travelerLabel . '!');
        }
        $isPengirim = (auth()->user()->role ?? '') === 'pengirim';
        $travelerId = $isPengirim
            ? (\App\Models\User::where('role', 'traveler')->value('id') ?? 3)
            : auth()->id();

        if (auth()->check() && auth()->user()->role === 'pengirim') {
        // abort(403, 'Hanya akun Traveler yang dapat mengelola jadwal rute perjalanan.');
        }
        $data = $request->validate([
            'kota_asal' => 'required|string|max:100',
            'kota_tujuan' => 'required|string|max:100',
            'tanggal_berangkat' => 'nullable|date',
            'jam_berangkat' => 'nullable',
            'tanggal_tiba' => 'nullable|date|after_or_equal:tanggal_berangkat',
            'jam_tiba' => 'nullable',
            'jenis_transportasi' => 'nullable|string|max:100',
            'kapasitas_kg' => 'nullable|integer|min:1',
            'tarif_per_kg' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $data['user_id'] = auth()->id();

        if ((auth()->user()->role ?? '') === 'pengirim') {
            $travelerId = \App\Models\User::where('role', 'traveler')->value('id') ?? 3;
            $data['user_id'] = $travelerId;
            $data['status'] = 'tersedia';
            $data['tanggal_berangkat'] = !empty($data['tanggal_berangkat']) ? $data['tanggal_berangkat'] : now()->addDay()->toDateString();
            $data['jam_berangkat'] = !empty($data['jam_berangkat']) ? $data['jam_berangkat'] : '08:00';
            $data['tanggal_tiba'] = $data['tanggal_tiba'] ?? null;
            $data['jam_tiba'] = $data['jam_tiba'] ?? null;
            $data['jenis_transportasi'] = !empty($data['jenis_transportasi']) ? $data['jenis_transportasi'] : 'Menunggu Konfirmasi Traveler';
            $data['kapasitas_kg'] = !empty($data['kapasitas_kg']) ? $data['kapasitas_kg'] : max(10, (int) $request->input('berat_kg', 10));
            $data['tarif_per_kg'] = (isset($data['tarif_per_kg']) && $data['tarif_per_kg'] !== '') ? $data['tarif_per_kg'] : 15000;
        }
        if ((auth()->user()->role ?? '') === 'pengirim') {
            $travelerId = \App\Models\User::where('role', 'traveler')->value('id') ?? 3;
            $data['user_id'] = $travelerId;
            $data['status'] = 'tersedia';
            $data['tanggal_berangkat'] = !empty($data['tanggal_berangkat']) ? $data['tanggal_berangkat'] : now()->addDay()->toDateString();
            $data['jam_berangkat'] = !empty($data['jam_berangkat']) ? $data['jam_berangkat'] : '08:00';
            $data['tanggal_tiba'] = $data['tanggal_tiba'] ?? null;
            $data['jam_tiba'] = $data['jam_tiba'] ?? null;
            $data['jenis_transportasi'] = !empty($data['jenis_transportasi']) ? $data['jenis_transportasi'] : 'Menunggu Konfirmasi Traveler';
            $data['kapasitas_kg'] = !empty($data['kapasitas_kg']) ? $data['kapasitas_kg'] : max(10, (int) $request->input('berat_kg', 10));
            $data['tarif_per_kg'] = (isset($data['tarif_per_kg']) && $data['tarif_per_kg'] !== '') ? $data['tarif_per_kg'] : 15000;
        }
        Perjalanan::create($data);

        return redirect()->route('perjalanan.mine')
            ->with('success', 'Perjalanan berhasil ditambahkan.');
    }

    public function edit(Perjalanan $perjalanan)
    {
        if (auth()->check() && auth()->user()->role === 'pengirim') {
        // abort(403, 'Hanya akun Traveler yang dapat mengelola jadwal rute perjalanan.');
        }
        abort_unless($perjalanan->user_id === auth()->id() || auth()->user()->role === 'admin', 403);

        return view('perjalanan.edit', compact('perjalanan'));
    }

    public function update(Request $request, Perjalanan $perjalanan)
    {
        if (!in_array($request->input('status'), array (
  0 => 'tersedia',
  1 => 'ditutup',
), true)) {
            $request->merge(['status' => 'tersedia']);
        }

        if (auth()->check() && auth()->user()->role === 'pengirim') {
        // abort(403, 'Hanya akun Traveler yang dapat mengelola jadwal rute perjalanan.');
        }
        abort_unless($perjalanan->user_id === auth()->id() || auth()->user()->role === 'admin', 403);

        $data = $request->validate([
            'kota_asal' => 'required|string|max:100',
            'kota_tujuan' => 'required|string|max:100',
            'tanggal_berangkat' => 'required|date',
            'jam_berangkat' => 'nullable',
            'tanggal_tiba' => 'nullable|date|after_or_equal:tanggal_berangkat',
            'jam_tiba' => 'nullable',
            'jenis_transportasi' => 'required|string|max:50',
            'kapasitas_kg' => 'required|numeric|min:0.1',
            'tarif_per_kg' => 'required|numeric|min:0',
            'kos_jalan' => 'nullable|numeric|min:0',
            'status' => 'required|in:tersedia,ditutup',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $perjalanan->update($data);

        return redirect()->route('perjalanan.mine')
            ->with('success', 'Perjalanan berhasil diperbarui.');
    }

    public function destroy(Perjalanan $perjalanan)
    {
        if (auth()->check() && auth()->user()->role === 'pengirim') {
        // abort(403, 'Hanya akun Traveler yang dapat mengelola jadwal rute perjalanan.');
        }
        abort_unless($perjalanan->user_id === auth()->id() || auth()->user()->role === 'admin', 403);
        $perjalanan->delete();

        return redirect()->route('perjalanan.mine')
            ->with('success', 'Perjalanan berhasil dihapus.');
    }
}
