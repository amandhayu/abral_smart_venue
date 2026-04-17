<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

// 🔥 SIMPAN BOOKING
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');


// 🔥 HALAMAN BOOKING
Route::get('/booking/{type}', function ($type) {

    $bookings = Booking::select('tanggal', 'jam_mulai')->get();

    return view('booking', compact('type', 'bookings'));

})->middleware('auth')->name('booking');


// 🔥 HALAMAN PAYMENT
Route::get('/payment/{id}', function ($id) {

    $booking = Booking::findOrFail($id);

    return view('payment', compact('booking'));

})->middleware('auth');


// 🔥 SIMPAN METODE PEMBAYARAN
Route::post('/payment/{id}', function ($id) {

    $booking = Booking::findOrFail($id);

    $booking->metode_pembayaran = request('metode');
    $booking->status = 'pending';
    $booking->save();

    // 🔥 TRANSFER → UPLOAD BUKTI
    if (request('metode') == 'transfer') {
        return redirect('/payment/confirm/' . $booking->id);
    }

    // 🔥 CASH → LANGSUNG TIKET
    return redirect('/ticket/' . $booking->id);

})->middleware('auth');


// 🔥 HALAMAN UPLOAD BUKTI
Route::get('/payment/confirm/{id}', function ($id) {

    $booking = Booking::findOrFail($id);

    return view('confirm', compact('booking'));

})->middleware('auth');


// 🔥 SIMPAN BUKTI TRANSFER
Route::post('/payment/confirm/{id}', function ($id) {

    $booking = Booking::findOrFail($id);

    request()->validate([
        'bukti' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240'
    ]);

    $file = request()->file('bukti');
    $path = $file->store('bukti_pembayaran', 'public');

    $booking->bukti_transfer = $path;
    $booking->status = 'menunggu_verifikasi';
    $booking->save();

    return redirect('/ticket/' . $booking->id);

})->middleware('auth');


// 🔥 HALAMAN E-TICKET
Route::get('/ticket/{id}', function ($id) {

    $booking = Booking::findOrFail($id);

    return view('ticket', compact('booking'));

})->middleware('auth');


// 🔥 CETAK PDF
Route::get('/ticket/{id}/pdf', function ($id) {

    $booking = Booking::findOrFail($id);

    $pdf = Pdf::loadView('ticket_pdf', compact('booking'));

    return $pdf->download('tiket-'.$booking->id.'.pdf');

})->middleware('auth');


// 🔥 VERIFY (OPTIONAL QR)
Route::get('/verify/{id}', function ($id) {

    $booking = Booking::find($id);

    return view('verify', compact('booking'));

});


// 🔥 DASHBOARD (FIXED - ADA RIWAYAT)
Route::get('/dashboard', function () {

    $bookings = Booking::where('user_id', auth()->id())
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact('bookings'));

})->middleware(['auth'])->name('dashboard');


// 🔥 HOME
Route::get('/', function () {
    return redirect('/login');
});


// 🔥 PROFILE
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


require __DIR__.'/auth.php';