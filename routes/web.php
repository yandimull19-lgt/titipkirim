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
    Route::get('/update-pengiriman', [TitipanController::class, 'deliveryUpdates'])->name('titipan.updates');
    Route::patch('/titipan/{titipan}/status', [TitipanController::class, 'updateStatus'])->name('titipan.status');

    // 16-19. Fitur Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
        Route::patch('/pengguna/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
        Route::get('/perjalanan', [AdminController::class, 'trips'])->name('trips');
        Route::get('/titipan', [AdminController::class, 'shipments'])->name('shipments');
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
