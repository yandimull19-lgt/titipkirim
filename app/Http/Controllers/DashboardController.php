<?php

namespace App\Http\Controllers;

use App\Models\Perjalanan;
use App\Models\Titipan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOngkos = Titipan::sum('total_biaya');
        $totalPaket = Titipan::count();
        $travelerAktif = Perjalanan::count();

        // Variabel kompatibilitas penuh
        $jumlahPerjalanan = $travelerAktif;
        $jumlahTitipan = $totalPaket;
        $totalTitipan = $totalPaket;
        $totalPerjalanan = $travelerAktif;
        $totalUser = User::count();
        $totalPendapatan = $totalOngkos;

        $statistikAdmin = [
            'pengguna' => $totalUser,
            'perjalanan' => $totalPerjalanan,
            'titipan' => $totalTitipan,
            'pendapatan' => $totalPendapatan,
            'total_user' => $totalUser,
            'total_perjalanan' => $totalPerjalanan,
            'total_titipan' => $totalTitipan,
            'total_pendapatan' => $totalPendapatan,
        ];

        $titipanMasuk = Titipan::with(['pengirim', 'perjalanan.traveler'])->latest()->get();
        $titipanSaya = Titipan::with(['pengirim', 'perjalanan.traveler'])
            ->where('pengirim_id', auth()->id())
            ->latest()
            ->get();
        $perjalananSaya = Perjalanan::with('traveler')
            ->where('traveler_id', auth()->id())
            ->latest()
            ->get();

        $ruteUtama = Perjalanan::latest()->first();
        $titipans = Titipan::with(['pengirim', 'perjalanan.traveler'])->latest()->take(10)->get();
        $perjalanans = Perjalanan::with('traveler')->latest()->take(10)->get();

        return view('dashboard', compact(
            'totalOngkos',
            'totalPaket',
            'travelerAktif',
            'jumlahPerjalanan',
            'jumlahTitipan',
            'totalTitipan',
            'totalPerjalanan',
            'totalUser',
            'totalPendapatan',
            'statistikAdmin',
            'titipanMasuk',
            'titipanSaya',
            'perjalananSaya',
            'ruteUtama',
            'titipans',
            'perjalanans'
        ));
    }
}