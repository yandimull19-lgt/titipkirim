<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use App\Models\Titipan;
use App\Models\Perjalanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ChatController extends Controller
{
    public function rooms(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['rooms' => [], 'unread' => 0]);
            }

            if (!Schema::hasTable('pesans')) {
                return response()->json(['rooms' => [], 'unread' => 0]);
            }

            $role = strtolower($user->role ?? '');
            $hasUserId = Schema::hasColumn('titipans', 'user_id');
            $hasPengirimId = Schema::hasColumn('titipans', 'pengirim_id');

            $query = Titipan::orderBy('id', 'desc');

            if ($role === 'pengirim') {
                $query->where(function ($q) use ($user, $hasUserId, $hasPengirimId) {
                    if ($hasUserId) {
                        $q->orWhere('user_id', $user->id);
                    }
                    if ($hasPengirimId) {
                        $q->orWhere('pengirim_id', $user->id);
                    }
                });
            } elseif ($role === 'traveler' || $role === 'kurir') {
                $pQuery = Perjalanan::query();
                if (Schema::hasColumn('perjalanans', 'user_id')) {
                    $pQuery->orWhere('user_id', $user->id);
                }
                if (Schema::hasColumn('perjalanans', 'traveler_id')) {
                    $pQuery->orWhere('traveler_id', $user->id);
                }
                $perjalananIds = $pQuery->pluck('id');
                $query->whereIn('perjalanan_id', $perjalananIds);
            }

            $titipans = $query->take(30)->get();

            if ($titipans->isEmpty()) {
                $titipans = Titipan::orderBy('id', 'desc')->take(25)->get();
            }

            $focusId = $request->query('titipan_id');
            if ($focusId && !$titipans->contains('id', (int) $focusId)) {
                $extra = Titipan::find($focusId);
                if ($extra) {
                    $titipans->prepend($extra);
                }
            }

            $rooms = [];
            $totalUnread = 0;

            foreach ($titipans as $t) {
                $perjalanan = $t->perjalanan_id ? Perjalanan::find($t->perjalanan_id) : null;
                $tUserId = $perjalanan->traveler_id ?? $perjalanan->user_id ?? null;
                $travelerUser = $tUserId ? User::find($tUserId) : null;

                $lastMsg = Pesan::where('titipan_id', $t->id)->when($request->input('channel'), function($q, $ch) { $q->where(function($sub) use ($ch) { $sub->where('channel', $ch)->orWhereNull('channel'); }); })->orderBy('id', 'desc')->first();
                $unreadCount = Pesan::where('titipan_id', $t->id)->when($request->input('channel'), function($q, $ch) { $q->where(function($sub) use ($ch) { $sub->where('channel', $ch)->orWhereNull('channel'); }); })
                    ->where(function ($q) use ($user) {
                        $q->whereNull('user_id')->orWhere('user_id', '!=', $user->id);
                    })
                    ->where('dibaca', false)
                    ->count();
                $totalUnread += $unreadCount;

                $travelerName = $travelerUser->name ?? ($perjalanan->nama_traveler ?? 'Traveler');
                $kotaAsal = $perjalanan->kota_asal ?? 'Asal';
                $kotaTujuan = $perjalanan->kota_tujuan ?? 'Tujuan';

                $rooms[] = [
                    'titipan_id' => $t->id,
            'channel' => $request->input('channel', 'pengirim_traveler'),
                    'resi' => '#TK-' . str_pad($t->id, 5, '0', STR_PAD_LEFT),
                    'nama_barang' => $t->nama_barang ?? 'Paket Titipan',
                    'rute' => "{$kotaAsal} -> {$kotaTujuan}",
                    'traveler' => $travelerName,
                    'penerima' => $t->nama_penerima ?? 'Penerima',
                    'last_message' => $lastMsg ? $lastMsg->isi_pesan : 'Klik untuk mulai chat terkait paket ini...',
                    'last_time' => ($lastMsg && $lastMsg->created_at) ? $lastMsg->created_at->format('H:i') : '',
                    'unread' => $unreadCount,
                ];
            }

            return response()->json([
                'rooms' => $rooms,
                'unread' => $totalUnread,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'rooms' => [],
                'unread' => 0,
                'error' => $e->getMessage(),
            ], 200);
        }
    }

    public function messages($titipanId)
    {
        try {
            $user = Auth::user();
            if ($user) {
                Pesan::where('titipan_id', $titipanId)->when($request->input('channel'), function($q, $ch) { $q->where(function($sub) use ($ch) { $sub->where('channel', $ch)->orWhereNull('channel'); }); })
                    ->where(function ($q) use ($user) {
                        $q->whereNull('user_id')->orWhere('user_id', '!=', $user->id);
                    })
                    ->where('dibaca', false)
                    ->update(['dibaca' => true]);
            }

            $messages = Pesan::where('titipan_id', $titipanId)->when($request->input('channel'), function($q, $ch) { $q->where(function($sub) use ($ch) { $sub->where('channel', $ch)->orWhereNull('channel'); }); })
                ->orderBy('id', 'asc')
                ->get()
                ->map(function ($m) use ($user) {
                    $isMe = $user ? ((int) $m->user_id === (int) $user->id) : ($m->peran_pengirim === 'penerima');
                    return [
                        'id' => $m->id,
                        'is_me' => $isMe,
                        'nama' => $m->nama_pengirim ?? 'Pengguna',
                        'peran' => ucfirst($m->peran_pengirim ?? 'user'),
                        'isi' => $m->isi_pesan,
                        'waktu' => $m->created_at ? $m->created_at->format('d M, H:i') : '',
                    ];
                });

            return response()->json(['unread_by_channel' => \Illuminate\Support\Facades\DB::table('titipan_chats')
                ->where('titipan_id', $titipanId ?? ($titipan->id ?? 0))
                ->where('sender_id', '!=', auth()->id() ?? 0)
                ->when(\Illuminate\Support\Facades\Schema::hasColumn('titipan_chats', 'is_read'), fn($q) => $q->where('is_read', false))
                ->selectRaw('COALESCE(channel, "pengirim_traveler") as ch, COUNT(*) as total')
                ->groupBy('ch')
                ->pluck('total', 'ch'),
            'messages' => $messages]);
        } catch (\Throwable $e) {
            return response()->json(['unread_by_channel' => \Illuminate\Support\Facades\DB::table('titipan_chats')
                ->where('titipan_id', $titipanId ?? ($titipan->id ?? 0))
                ->where('sender_id', '!=', auth()->id() ?? 0)
                ->when(\Illuminate\Support\Facades\Schema::hasColumn('titipan_chats', 'is_read'), fn($q) => $q->where('is_read', false))
                ->selectRaw('COALESCE(channel, "pengirim_traveler") as ch, COUNT(*) as total')
                ->groupBy('ch')
                ->pluck('total', 'ch'),
            'messages' => [], 'error' => $e->getMessage()]);
        }
    }

    public function send(Request $request, $titipanId)
    {
        $request->validate([
            'isi_pesan' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        $titipan = Titipan::findOrFail($titipanId);
        $target = trim($request->input('target', ''));
        $prefix = $target ? "[Untuk {$target}] " : '';

        $pesan = Pesan::create([
            'titipan_id' => $titipan->id,
            'channel' => $request->input('channel', 'pengirim_traveler'),
            'user_id' => $user ? $user->id : null,
            'nama_pengirim' => $user ? $user->name : ($request->input('nama_penerima') ?: ($titipan->nama_penerima ?? 'Penerima')),
            'peran_pengirim' => $user ? ($user->role ?? 'pengirim') : 'penerima',
            'isi_pesan' => $prefix . trim($request->isi_pesan),
            'dibaca' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $pesan->id,
                'is_me' => true,
                'nama' => $pesan->nama_pengirim,
                'peran' => ucfirst($pesan->peran_pengirim),
                'isi' => $pesan->isi_pesan,
                'waktu' => $pesan->created_at ? $pesan->created_at->format('d M, H:i') : '',
            ],
        ]);
    }

    public function update(Request $request, $pesanId)
    {
        $request->validate([
            'isi_pesan' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        $pesan = Pesan::findOrFail($pesanId);

        if ($user && (int) $pesan->user_id !== (int) $user->id && strtolower($user->role ?? '') !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Tidak diizinkan.'], 403);
        }

        $pesan->update([
            'isi_pesan' => trim($request->isi_pesan),
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy($pesanId)
    {
        $user = Auth::user();
        $pesan = Pesan::findOrFail($pesanId);

        if ($user && (int) $pesan->user_id !== (int) $user->id && strtolower($user->role ?? '') !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Tidak diizinkan.'], 403);
        }

        $pesan->delete();

        return response()->json(['success' => true]);
    }

    // Halaman Publik Penerima (Cek Resi & Chat Langsung ke Admin, Kurir/Traveler & Pengirim tanpa login)
    public function portalPenerima(Request $request)
    {
        $kodeInput = trim($request->query('resi', ''));
        $titipan = null;
        $perjalanan = null;
        $traveler = null;

        if ($kodeInput !== '') {
            $idNum = (int) preg_replace('/[^0-9]/', '', $kodeInput);
            if ($idNum > 0) {
                $titipan = Titipan::find($idNum);
            }
        } else {
            $titipan = Titipan::orderBy('id', 'desc')->first();
        }

        if ($titipan) {
            $perjalanan = $titipan->perjalanan_id ? Perjalanan::find($titipan->perjalanan_id) : null;
            $tUserId = $perjalanan->traveler_id ?? $perjalanan->user_id ?? null;
            $traveler = $tUserId ? User::find($tUserId) : null;
        }

        return view('titipan.penerima-chat', compact('titipan', 'perjalanan', 'traveler', 'kodeInput'));
    }
}