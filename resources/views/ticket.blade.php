<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-500 to-indigo-600 min-h-screen flex flex-col items-center justify-center p-6">

<!-- SUCCESS -->
<div class="text-center text-white mb-6">
    <div class="text-3xl">✅</div>
    <h1 class="text-xl font-semibold">Reservasi Berhasil!</h1>
    <p class="text-sm opacity-80">Tiket sudah dibuat. Simpan untuk check-in.</p>
</div>

<!-- CARD -->
<div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-4 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <span class="text-lg">🎫</span>
            <div>
                <p class="font-semibold">Abral Smart Venue</p>
                <p class="text-xs opacity-80">E-Ticket Reservasi</p>
            </div>
        </div>

        <span class="bg-white text-blue-600 text-xs px-3 py-1 rounded-full capitalize font-medium">
            {{ $booking->type }}
        </span>
    </div>

    <!-- BODY -->
    <div class="p-6 space-y-5">

        <!-- NOMOR -->
        <div class="border rounded-lg p-4 text-center">
            <p class="text-gray-500 text-sm">Nomor Tiket</p>
            <p class="font-semibold text-lg">RES-{{ $booking->id }}</p>
        </div>

        <!-- INFO -->
        <div class="grid grid-cols-2 gap-4 text-sm">

            <div>
                <p class="text-gray-500 mb-1">Pemesan</p>
                <p class="font-medium">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400 capitalize">{{ auth()->user()->role }}</p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Jadwal</p>
                <p>{{ $booking->tanggal }}</p>

                @if($booking->type == 'olahraga')
                    <p class="text-xs text-gray-400">
                        {{ $booking->jam_mulai }}:00 WIB ({{ $booking->durasi }} jam)
                    </p>
                @else
                    <p class="text-xs text-gray-400">
                        {{ $booking->durasi }} hari
                    </p>
                @endif
            </div>

        </div>

        <!-- DETAIL -->
        <div class="grid grid-cols-2 gap-4 text-sm">

            <div>
                <p class="text-gray-500 mb-1">Venue</p>
                <p class="font-medium">
                    {{ $booking->type == 'event' ? 'Gedung Event' : 'Lapangan Bulu Tangkis' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Pembayaran</p>
                <p class="capitalize">{{ $booking->metode_pembayaran }}</p>
                <p class="text-blue-600 font-semibold">
                    Rp {{ number_format($booking->total_harga) }}
                </p>
            </div>

        </div>

        <!-- CATATAN -->
        <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4 text-xs text-yellow-800">
            <p class="font-semibold mb-1">Catatan:</p>
            <ul class="list-disc ml-4 space-y-1">
                <li>Datang 15 menit sebelum jadwal</li>
                <li>Tunjukkan tiket saat check-in</li>
                <li>Simpan bukti pembayaran</li>
                <li>Pembatalan maksimal 24 jam sebelum jadwal</li>
            </ul>
        </div>

    </div>

</div>

<!-- BUTTON -->
<div class="flex gap-3 mt-5 w-full max-w-2xl">

    <a href="/dashboard"
       class="w-1/2 text-center bg-white py-2.5 rounded-lg shadow hover:bg-gray-100 transition">
        ← Dashboard
    </a>

    <a href="/ticket/{{ $booking->id }}/pdf"
       class="w-1/2 text-center bg-black text-white py-2.5 rounded-lg hover:bg-gray-800 transition">
        Cetak Tiket
    </a>

</div>

</body>
</html>