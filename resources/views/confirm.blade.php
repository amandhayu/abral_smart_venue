<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-500 to-indigo-600 min-h-screen">

<!-- BACK -->
<div class="p-4 text-white">
    <a href="/dashboard" class="text-sm hover:underline">← Kembali</a>
</div>

<div class="flex justify-center p-6">

    <div class="w-full max-w-5xl grid md:grid-cols-2 gap-6">

        <!-- KIRI -->
        <div class="space-y-4">

            <!-- CARD 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h2 class="font-semibold text-lg mb-4">Ringkasan Pembayaran</h2>

                <p class="text-xs text-gray-400">Nomor Reservasi</p>
                <p class="font-semibold mb-3 text-base">RES-{{ $booking->id }}</p>

                <p class="text-xs text-gray-400">Metode Pembayaran</p>
                <p class="mb-3 capitalize">{{ $booking->metode_pembayaran }}</p>

                <hr class="my-3">

                <p class="text-xs text-gray-400">Total Transfer</p>
                <p class="text-blue-600 font-bold text-xl">
                    Rp {{ number_format($booking->total_harga) }}
                </p>
            </div>

            <!-- CARD 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h3 class="font-semibold mb-2">Informasi Transfer</h3>

                <div class="text-sm text-gray-600 space-y-1">
                    <p>Bank: <b>BCA</b></p>
                    <p>No. Rek: <b>1234567890</b></p>
                    <p>Atas Nama: <b>Abral Smart Venue</b></p>
                </div>
            </div>

        </div>

        <!-- KANAN -->
        <div class="bg-white p-6 rounded-2xl shadow-lg">

            <h2 class="font-semibold text-lg mb-1">Upload Bukti Pembayaran</h2>
            <p class="text-sm text-gray-500 mb-4">
                Upload bukti transfer untuk verifikasi pembayaran
            </p>

            <form method="POST" action="/payment/confirm/{{ $booking->id }}" enctype="multipart/form-data">
                @csrf

                <!-- UPLOAD BOX -->
                <label id="uploadBox"
                    class="border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center h-40 cursor-pointer hover:border-blue-500 hover:bg-gray-50 transition">

                    <span id="icon" class="text-3xl mb-2">⬆️</span>

                    <span id="text1" class="text-sm text-gray-500">
                        Klik untuk upload bukti transfer
                    </span>

                    <span id="text2" class="text-xs text-gray-400">
                        PNG, JPG, atau PDF (max 10MB)
                    </span>

                    <input type="file" name="bukti" id="fileInput" class="hidden" required>
                </label>

                <!-- PREVIEW -->
                <img id="preview" class="mt-3 rounded-lg hidden max-h-40 border">

                <!-- CATATAN -->
                <p class="text-xs text-gray-500 mt-4">
                    Setelah upload, reservasi akan diproses dan tiket dapat diunduh.
                </p>

                <!-- BUTTON -->
                <button id="submitBtn"
                    class="w-full bg-black text-white py-2.5 rounded-lg mt-4 hover:bg-gray-800 transition">
                    Konfirmasi dan Lanjutkan
                </button>

            </form>

        </div>

    </div>

</div>

<!-- SCRIPT -->
<script>
    const fileInput = document.getElementById('fileInput');
    const text1 = document.getElementById('text1');
    const text2 = document.getElementById('text2');
    const icon = document.getElementById('icon');
    const preview = document.getElementById('preview');

    fileInput.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            text1.innerText = file.name;
            text2.innerText = "File berhasil dipilih";
            icon.innerText = "✅";

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }

                reader.readAsDataURL(file);
            }
        }
    });
</script>

</body>
</html>