<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-500 to-indigo-600 min-h-screen">

<!-- HEADER -->
<div class="p-4 text-white flex justify-between items-center">
    <a href="/dashboard" class="text-sm hover:underline">← Kembali</a>
</div>

<div class="flex justify-center p-6">

    <div class="w-full max-w-4xl grid md:grid-cols-2 gap-6">

        <!-- KIRI -->
        <div class="bg-white rounded-2xl p-6 shadow-lg space-y-4">

            <h2 class="font-semibold text-lg">Ringkasan Reservasi</h2>

            <div class="text-sm text-gray-600 space-y-3">

                <div>
                    <p class="text-xs text-gray-400">Jenis</p>
                    <p class="font-semibold capitalize">
                        {{ $booking->type == 'event' ? 'Event' : 'Bulu Tangkis' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400">Tanggal</p>
                    <p>{{ \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('l, d F Y') }}</p>
                </div>

                @if($booking->type == 'olahraga')
                <div>
                    <p class="text-xs text-gray-400">Waktu</p>
                    <p>{{ $booking->jam_mulai }}:00 WIB</p>
                </div>
                @endif

                <div>
                    <p class="text-xs text-gray-400">Durasi</p>
                    <p>
                        {{ $booking->durasi }} 
                        {{ $booking->type == 'event' ? 'hari' : 'jam' }}
                    </p>
                </div>

            </div>

            <hr>

            <div>
                <p class="text-xs text-gray-400">Total Pembayaran</p>
                <p class="text-blue-600 font-bold text-xl">
                    Rp {{ number_format($booking->total_harga) }}
                </p>
            </div>

        </div>

        <!-- KANAN -->
        <div class="bg-white rounded-2xl p-6 shadow-lg">

            <form method="POST" action="/payment/{{ $booking->id }}">
                @csrf

                <h2 class="font-semibold text-lg mb-2">Metode Pembayaran</h2>
                <p class="text-sm text-gray-500 mb-4">
                    Pilih metode pembayaran yang Anda inginkan
                </p>

                <!-- TRANSFER -->
                <label class="flex items-start gap-3 border rounded-lg p-3 mb-3 cursor-pointer hover:border-blue-500">
                    <input type="radio" name="metode" value="transfer" onchange="showTransfer()" required>
                    <div>
                        <p class="font-semibold">Transfer Bank</p>
                        <p class="text-xs text-gray-500">Transfer melalui rekening bank</p>
                    </div>
                </label>

                <!-- CASH -->
                <label class="flex items-start gap-3 border rounded-lg p-3 mb-3 cursor-pointer hover:border-blue-500">
                    <input type="radio" name="metode" value="cash" onchange="hideTransfer()">
                    <div>
                        <p class="font-semibold">Bayar di Tempat (Cash)</p>
                        <p class="text-xs text-gray-500">Bayar langsung saat datang ke venue</p>
                    </div>
                </label>

                <!-- INFO TRANSFER -->
                <div id="transferBox" class="hidden bg-gray-50 border rounded-lg p-4 mb-3">

                    <p class="text-sm font-semibold mb-2">Informasi Transfer</p>

                    <div class="text-sm space-y-1">
                        <p>Bank: <b>BCA</b></p>
                        <p>No. Rek: <b>1234567890</b></p>
                        <p>Atas Nama: <b>Abral Smart Venue</b></p>
                        <p>
                            Jumlah:
                            <b class="text-blue-600">
                                Rp {{ number_format($booking->total_harga) }}
                            </b>
                        </p>
                    </div>

                    <p class="text-xs text-gray-500 mt-3">
                        Setelah transfer, lanjutkan ke upload bukti pembayaran.
                    </p>

                </div>

                <!-- BUTTON -->
                <button class="w-full mt-4 bg-black text-white py-2.5 rounded-lg hover:bg-gray-800 transition">
                    Konfirmasi Pembayaran
                </button>

            </form>

        </div>

    </div>

</div>

<!-- SCRIPT -->
<script>
function showTransfer() {
    document.getElementById('transferBox').classList.remove('hidden');
}

function hideTransfer() {
    document.getElementById('transferBox').classList.add('hidden');
}
</script>

</body>
</html>