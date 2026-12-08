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

        $perjalanans = $query->orderBy('tanggal_berangkat')->paginate(10)->withQueryString();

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