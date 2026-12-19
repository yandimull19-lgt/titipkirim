<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerjalananController;
use App\Http\Controllers\TitipanController;
use App\Http\Controllers\AdminController;

// 1. Halaman Beranda (Umum)
Route::get('/', fn () => view('home'))->name('home');

// 2 & 3. Autentikasi (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    // 4, 10, 15. Dashboard (Otomatis sesuai role: Pengirim / Traveler / Admin)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 5-9. Fitur Pengirim
    Route::get('/perjalanan', [PerjalananController::class, 'index'])->name('perjalanan.index');
    Route::get('/perjalanan/{perjalanan}/titip', [TitipanController::class, 'create'])->name('titipan.create');
    Route::post('/perjalanan/{perjalanan}/titip', [TitipanController::class, 'store'])->name('titipan.store');
    Route::get('/pelacakan-barang', [TitipanController::class, 'tracking'])->name('titipan.tracking');
    Route::get('/pembayaran', [TitipanController::class, 'payments'])->name('titipan.payments');
    Route::patch('/titipan/{titipan}/bayar', [TitipanController::class, 'pay'])->name('titipan.pay');
    Route::get('/riwayat-titipan', [TitipanController::class, 'index'])->name('titipan.index');
    Route::patch('/titipan/{titipan}/nilai', [TitipanController::class, 'rate'])->name('titipan.rate');

    // 11-14. Fitur Traveler
    Route::get('/perjalanan/buat', [PerjalananController::class, 'create'])->name('perjalanan.create');
    Route::post('/perjalanan', [PerjalananController::class, 'store'])->name('perjalanan.store');
    Route::get('/perjalanan-saya', [PerjalananController::class, 'mine'])->name('perjalanan.mine');
    Route::get('/perjalanan/{perjalanan}/edit', [PerjalananController::class, 'edit'])->name('perjalanan.edit');
    Route::put('/perjalanan/{perjalanan}', [PerjalananController::class, 'update'])->name('perjalanan.update');
    Route::delete('/perjalanan/{perjalanan}', [PerjalananController::class, 'destroy'])->name('perjalanan.destroy');
    Route::get('/titipan-masuk', [TitipanController::class, 'incoming'])->name('titipan.incoming');
    Route::get('/titipan-masuk/export-pdf', [TitipanController::class, 'exportMasukPdf'])->name('titipan.masuk.export.pdf');
    Route::get('/update-pengiriman', [TitipanController::class, 'deliveryUpdates'])->name('titipan.updates');
    Route::patch('/titipan/{titipan}/status', [TitipanController::class, 'updateStatus'])->name('titipan.status');

    // 16-19. Fitur Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
        Route::patch('/pengguna/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
        Route::get('/perjalanan', [AdminController::class, 'trips'])->name('trips');
        Route::get('/titipan', [AdminController::class, 'shipments'])->name('shipments');
        Route::get('/pengguna/export-pdf', [AdminController::class, 'exportUsersPdf'])->name('users.export.pdf');
        Route::get('/perjalanan/export-pdf', [AdminController::class, 'exportTripsPdf'])->name('trips.export.pdf');
        Route::get('/titipan/export-pdf', [AdminController::class, 'exportShipmentsPdf'])->name('shipments.export.pdf');
        Route::get('/transaksi/export-excel', [AdminController::class, 'exportTransactionsExcel'])->name('transactions.export.excel');
        Route::get('/transaksi', [AdminController::class, 'transactions'])->name('transactions');
    });

    // 20. Fitur Tambahan Ekosistem (Asuransi, Kurir Lokal & Customer Service)
    Route::get('/asuransi-kurir', function () {
        return back()->with('success', 'Layanan Proteksi Asuransi & Kurir Lokal aktif untuk setiap pengiriman antarkota.');
    })->name('ekosistem.asuransi');

    Route::get('/customer-service', function () {
        return back()->with('success', 'Customer Service TitipKirim (Kelompok 6) siap membantu 24/7 via WhatsApp & Live Chat.');
    })->name('ekosistem.cs');
});

// In-App Live Chat (Ala Shopee)
Route::middleware('auth')->group(function () {
    Route::get('/chat/rooms', [\App\Http\Controllers\ChatController::class, 'rooms'])->name('chat.rooms');
    Route::get('/chat/{titipan}/messages', [\App\Http\Controllers\ChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/{titipan}/send', [\App\Http\Controllers\ChatController::class, 'send'])->name('chat.send');
    Route::put('/chat/message/{pesan}', [\App\Http\Controllers\ChatController::class, 'update'])->name('chat.update');
    Route::delete('/chat/message/{pesan}', [\App\Http\Controllers\ChatController::class, 'destroy'])->name('chat.destroy');
});

// Portal Penerima (Tanpa Login: Lacak & Chat Langsung ke Admin, Kurir & Pengirim)
Route::get('/portal-penerima', [\App\Http\Controllers\ChatController::class, 'portalPenerima'])->name('portal.penerima');
Route::get('/chat/{titipan}/messages', [\App\Http\Controllers\ChatController::class, 'messages'])->name('chat.messages.public');
Route::post('/chat/{titipan}/send', [\App\Http\Controllers\ChatController::class, 'send'])->name('chat.send.public');
Route::put('/chat/message/{pesan}', [\App\Http\Controllers\ChatController::class, 'update'])->name('chat.update.public');
Route::delete('/chat/message/{pesan}', [\App\Http\Controllers\ChatController::class, 'destroy'])->name('chat.destroy.public');
Route::delete('/titipan/{titipan}', [\App\Http\Controllers\TitipanController::class, 'destroy'])->middleware('auth')->name('titipan.destroy');


Route::post('/pembayaran/{id}/edit-metode', function (\Illuminate\Http\Request $request, $id) {
    $titipan = \App\Models\Titipan::findOrFail($id);
    $cols = \Illuminate\Support\Facades\Schema::getColumnListing('titipans');

    $updateData = ['updated_at' => now()];
    if ($request->filled('metode_pembayaran')) {
        if (in_array('metode_pembayaran', $cols)) $updateData['metode_pembayaran'] = $request->metode_pembayaran;
        if (in_array('payment_method', $cols)) $updateData['payment_method'] = $request->metode_pembayaran;
    }
    if ($request->filled('nominal')) {
        $nom = (int) preg_replace('/[^0-9]/', '', $request->nominal);
        if (in_array('total_harga', $cols)) $updateData['total_harga'] = $nom;
        if (in_array('harga', $cols)) $updateData['harga'] = $nom;
        if (in_array('biaya', $cols)) $updateData['biaya'] = $nom;
        if (in_array('ongkir', $cols)) $updateData['ongkir'] = $nom;
    }
    if ($request->filled('status_pembayaran')) {
        if (in_array('status_pembayaran', $cols)) $updateData['status_pembayaran'] = $request->status_pembayaran;
        if (in_array('payment_status', $cols)) $updateData['payment_status'] = $request->status_pembayaran;
    }

    \Illuminate\Support\Facades\DB::table('titipans')->where('id', $id)->update($updateData);
    return back()->with('success', 'Data pembayaran berhasil diperbarui!');
})->name('pembayaran.update.custom');

Route::post('/titipan/{id}/kos-jalan', function (\Illuminate\Http\Request $request, $id) {
    $request->validate(['kos_jalan' => 'required|numeric|min:0']);
    $titipan = \Illuminate\Support\Facades\DB::table('titipans')->where('id', $id)->first();
    if ($titipan) {
        $kosJalan = (int) $request->kos_jalan;
        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('titipans');
        $priceCols = array_values(array_intersect(['total_harga', 'total_ongkos', 'ongkos_titip', 'biaya', 'ongkir', 'harga', 'tarif', 'nominal'], $cols));
        $dasar = 0;
        foreach ($priceCols as $c) {
            $v = floatval($titipan->$c ?? 0);
            if ($v > $dasar) $dasar = $v;
        }
        if ($dasar <= 0) {
            $dasar = (int) round((floatval($titipan->berat ?? 1) ?: 1) * 15000);
        }
        // Kurangi kos_jalan lama jika sebelumnya sudah pernah diisi agar tidak dobel
        $kosLama = (int) ($titipan->kos_jalan ?? 0);
        $ongkosMurni = (int) round(((floatval($titipan->berat ?? 1) ?: 1)) * 15000);
        $totalBaru = $ongkosMurni + $kosJalan;

        $upd = ['kos_jalan' => $kosJalan];
        foreach ($priceCols as $c) {
            $upd[$c] = $totalBaru;
        }
        \Illuminate\Support\Facades\DB::table('titipans')->where('id', $id)->update($upd);
    }
    return back()->with('success', 'Kos jalan berhasil ditetapkan oleh Traveler!');
})->middleware('auth')->name('titipan.kos_jalan');


// Kurir memilih jadwal rute aktif & menentukan Estimasi Kos Jalan Kurir
Route::post('/kurir/jadwal-rute/simpan', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'kota_asal' => 'required|string|max:100',
        'kota_tujuan' => 'required|string|max:100',
        'tanggal_berangkat' => 'required|date',
        'kos_jalan' => 'required|numeric|min:0',
    ]);

    foreach (['perjalanans', 'rutes', 'rute_travelers', 'trips', 'routes'] as $tbl) {
        if (\Illuminate\Support\Facades\Schema::hasTable($tbl)) {
            $cols = \Illuminate\Support\Facades\Schema::getColumnListing($tbl);
            $ownerCol = in_array('traveler_id', $cols) ? 'traveler_id' : (in_array('user_id', $cols) ? 'user_id' : null);
            $data = [];
            if ($ownerCol) $data[$ownerCol] = auth()->id();
            if (in_array('kota_asal', $cols)) $data['kota_asal'] = $request->kota_asal;
            if (in_array('asal', $cols)) $data['asal'] = $request->kota_asal;
            if (in_array('kota_tujuan', $cols)) $data['kota_tujuan'] = $request->kota_tujuan;
            if (in_array('tujuan', $cols)) $data['tujuan'] = $request->kota_tujuan;
            if (in_array('tanggal_berangkat', $cols)) $data['tanggal_berangkat'] = $request->tanggal_berangkat;
            if (in_array('tanggal', $cols)) $data['tanggal'] = $request->tanggal_berangkat;
            if (in_array('kapasitas_kg', $cols)) $data['kapasitas_kg'] = (int) $request->input('kapasitas_kg', 20);
            if (in_array('kapasitas', $cols)) $data['kapasitas'] = (int) $request->input('kapasitas_kg', 20);
            if (in_array('kos_jalan', $cols)) $data['kos_jalan'] = (int) $request->kos_jalan;
            if (in_array('status', $cols)) $data['status'] = 'aktif';
            if (in_array('created_at', $cols)) $data['created_at'] = now();
            if (in_array('updated_at', $cols)) $data['updated_at'] = now();

            \Illuminate\Support\Facades\DB::table($tbl)->insert($data);
            break;
        }
    }

    return back()->with('success', 'Jadwal rute aktif kurir & estimasi kos jalan berhasil disimpan.');
})->middleware('auth')->name('kurir.rute.simpan');

// Pengirim menentukan sendiri Tarif Dasar Pengirim pada titipan
Route::post('/titipan/{id}/tarif-pengirim', function (\Illuminate\Http\Request $request, $id) {
    $titipan = \App\Models\Titipan::findOrFail($id);
    $tarifPengirim = (int) $request->input('tarif_dasar_pengirim', 0);
    $kosJalan = (int) ($titipan->kos_jalan ?? 0);

    $titipan->tarif_dasar_pengirim = $tarifPengirim;
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'total_harga')) {
        $titipan->total_harga = $tarifPengirim + $kosJalan;
    }
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'biaya')) {
        $titipan->biaya = $tarifPengirim + $kosJalan;
    }
    $titipan->save();

    return back()->with('success', 'Tarif Dasar Pengirim diperbarui menjadi Rp ' . number_format($tarifPengirim, 0, ',', '.'));
})->middleware('auth')->name('titipan.tarif.pengirim');


// Traveler mengambil rute pengiriman terbuka (misal Padang -> Batam)
Route::post('/titipan/{id}/ambil-rute', function (\Illuminate\Http\Request $request, $id) {
    $titipan = \App\Models\Titipan::findOrFail($id);

    // Cek apakah sudah lebih dulu diambil Traveler lain
    if (!empty($titipan->traveler_id) && (int) $titipan->traveler_id !== (int) auth()->id()) {
        return back()->with('error', 'Maaf, rute pengiriman ini sudah diambil oleh Traveler lain.');
    }

    $kosJalan = (int) $request->input('kos_jalan', $titipan->kos_jalan ?? 0);
    $berat = floatval($titipan->berat ?? $titipan->berat_kg ?? 1) ?: 1;
    $tarifPengirim = (int) ($titipan->tarif_dasar_pengirim ?? 0) ?: (int) round($berat * 15000);

    $titipan->traveler_id = auth()->id();
    $titipan->kos_jalan = $kosJalan;
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'total_harga')) {
        $titipan->total_harga = $tarifPengirim + $kosJalan;
    }
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'biaya')) {
        $titipan->biaya = $tarifPengirim + $kosJalan;
    }
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'status')) {
        $titipan->status = 'Diambil Traveler (' . auth()->user()->name . ')';
    }
    $titipan->save();

    return back()->with('success', 'Rute berhasil Anda ambil! Pengirim sekarang dapat berkomunikasi dengan Anda.');
})->middleware('auth')->name('titipan.ambil.rute');

// Traveler memilih tidak mengambil / melewati rute pengiriman tersebut
Route::post('/titipan/{id}/lewati-rute', function ($id) {
    $titipan = \App\Models\Titipan::findOrFail($id);
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'ditolak_oleh')) {
        $list = array_filter(explode(',', (string) $titipan->ditolak_oleh));
        $list[] = (string) auth()->id();
        $titipan->ditolak_oleh = implode(',', array_unique($list));
        $titipan->save();
    }
    return back()->with('info', 'Rute pengiriman dilewati.');
})->middleware('auth')->name('titipan.lewati.rute');


// Traveler (traveler_1 s.d. traveler_6) mengambil order terbuka dari pengirim & menetapkan Kos Jalan Kurir
Route::post('/traveler/ambil-order/{id}', function (\Illuminate\Http\Request $request, $id) {
    $titipan = \App\Models\Titipan::findOrFail($id);

    if (!empty($titipan->traveler_id) && (int) $titipan->traveler_id !== (int) auth()->id()) {
        return back()->with('error', 'Order ini sudah diambil oleh Traveler lain.');
    }

    $kosJalan = (int) $request->input('kos_jalan', 0);
    $berat = floatval($titipan->berat ?? $titipan->berat_kg ?? 1) ?: 1;
    $tarifPengirim = (int) ($titipan->tarif_dasar_pengirim ?? 0) ?: (int) round($berat * 15000);

    $titipan->traveler_id = auth()->id();
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'kos_jalan')) {
        $titipan->kos_jalan = $kosJalan;
    }
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'total_harga')) {
        $titipan->total_harga = $tarifPengirim + $kosJalan;
    }
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'biaya')) {
        $titipan->biaya = $tarifPengirim + $kosJalan;
    }
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'status')) {
        $titipan->status = 'Diambil Traveler';
    }
    $titipan->save();

    return back()->with('success', 'Rute berhasil diambil! Kos Jalan Rp ' . number_format($kosJalan, 0, ',', '.') . ' ditambahkan. Silakan hubungi pengirim lewat Chat.');
})->middleware('auth')->name('traveler.ambil.order');


Route::post('/pembayaran/{id}/bayar', function ($id) {
    $titipan = \App\Models\Titipan::findOrFail($id);
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'status_pembayaran')) {
        $titipan->status_pembayaran = 'Lunas';
    }
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'payment_status')) {
        $titipan->payment_status = 'Lunas';
    }
    if (\Illuminate\Support\Facades\Schema::hasColumn('titipans', 'status') && in_array($titipan->status, ['Menunggu Pembayaran', 'Diambil Traveler', null, ''])) {
        $titipan->status = 'Dibayar & Siap Dikirim';
    }
    $titipan->save();
    return back()->with('success', 'Pembayaran berhasil dikonfirmasi lunas!');
})->middleware('auth');

Route::middleware('auth')->get('/switch-traveler/{user}', function (\App\Models\User $user) {
    abort_unless($user->role === 'traveler', 403);
    \Illuminate\Support\Facades\Auth::login($user);
    return back()->with('success', 'Berhasil pindah ke akun: ' . $user->name);
})->name('traveler.switch');
Route::get('/lacak-barang', [\App\Http\Controllers\TitipanController::class, 'tracking'])->middleware('auth');


Route::delete('/perjalanan/{id}/hapus-cepat', function ($id) {
    \Illuminate\Support\Facades\DB::table('titipans')->where('perjalanan_id', $id)->delete();
    \Illuminate\Support\Facades\DB::table('perjalanans')->where('id', $id)->delete();
    return back()->with('success', 'Data rute perjalanan berhasil dihapus.');
})->middleware('auth')->name('perjalanan.destroy.custom');
