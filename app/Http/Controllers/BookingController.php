<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required',
            'type' => 'required',
            'durasi' => 'required'
        ]);

        // 🔥 CEK BENTROK (KHUSUS OLAHRAGA)
        if ($request->type == 'olahraga') {
            $cek = Booking::where('tanggal', $request->tanggal)
                ->where('jam_mulai', $request->jam)
                ->exists();

            if ($cek) {
                return back()->with('error', 'Jadwal sudah dibooking!');
            }
        }

        // 💰 HITUNG HARGA
        if ($request->type == 'olahraga') {

            $hargaPerJam = Auth::user()->role == 'mahasiswa' ? 25000 : 30000;
            $total = $hargaPerJam * $request->durasi;

        } else {

            // 🔥 EVENT = PER HARI
            $hargaPerHari = Auth::user()->role == 'mahasiswa' ? 300000 : 1000000;
            $total = $hargaPerHari * $request->durasi;

        }

        // 💾 SIMPAN
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->type == 'olahraga' ? $request->jam : null,
            'durasi' => $request->durasi,
            'total_harga' => $total
        ]);

        return redirect('/payment/' . $booking->id);
    }
}