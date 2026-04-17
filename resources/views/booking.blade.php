<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-500 to-indigo-600 min-h-screen">

<!-- HEADER -->
<div class="p-4 text-white flex justify-between items-center">
    <h1 class="font-semibold text-lg capitalize">
        Booking {{ $type }}
    </h1>
    <a href="/dashboard" class="text-sm hover:underline">← Kembali</a>
</div>

<div class="flex justify-center p-6">

    <div class="w-full max-w-lg">

        <!-- FORM CARD -->
        <div class="bg-white rounded-2xl p-6 shadow-lg">

            @if(session('error'))
                <div class="bg-red-500 text-white text-sm p-2 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <h2 class="font-semibold text-lg mb-5">
                Reservasi {{ $type == 'event' ? 'Gedung Event' : 'Lapangan Badminton' }}
            </h2>

            <form method="POST" action="{{ route('booking.store') }}">
                @csrf

                <input type="hidden" name="type" value="{{ $type }}">

                <!-- TANGGAL -->
                <div class="mb-4">
                    <label class="text-sm text-gray-600">Tanggal Reservasi</label>
                    <input id="tanggal" name="tanggal" type="date"
                        class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <!-- JAM -->
                <div class="mb-4" id="jamBox">
                    <label class="text-sm text-gray-600">Waktu Mulai</label>
                    <select id="jam" name="jam"
                        class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"></select>
                </div>

                <!-- DURASI -->
                <div class="mb-4">
                    <label id="durasiLabel" class="text-sm text-gray-600">Durasi</label>
                    <select id="durasi" name="durasi"
                        class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="1">1 jam</option>
                        <option value="2">2 jam</option>
                        <option value="3">3 jam</option>
                    </select>
                </div>

                <!-- HARGA -->
                <div class="flex justify-between items-center mt-4 border-t pt-3">
                    <span class="text-gray-600">Estimasi Harga</span>
                    <span id="harga" class="text-blue-600 font-semibold text-lg">
                        Rp 0
                    </span>
                </div>

                <!-- BUTTON -->
                <button class="w-full mt-5 bg-black text-white py-2.5 rounded-lg hover:bg-gray-800 transition">
                    Pesan Sekarang
                </button>

            </form>

        </div>

    </div>

</div>

<!-- SCRIPT -->
<script>
    const type = "{{ $type }}";
    const role = "{{ auth()->user()->role }}";

    const bookings = @json($bookings);

    const tanggal = document.getElementById("tanggal");
    const harga = document.getElementById("harga");
    const jam = document.getElementById("jam");
    const durasi = document.getElementById("durasi");
    const jamBox = document.getElementById("jamBox");
    const durasiLabel = document.getElementById("durasiLabel");

    // MODE EVENT
    if (type === 'event') {
        jamBox.style.display = "none";

        durasiLabel.innerText = "Durasi (Hari)";
        durasi.innerHTML = `
            <option value="1">1 hari</option>
            <option value="2">2 hari</option>
            <option value="3">3 hari</option>
        `;
    }

    function loadJam() {
        if (type === 'event') return;

        jam.innerHTML = "";
        let selectedDate = tanggal.value;

        for (let i = 8; i <= 23; i++) {

            let isBooked = bookings.some(b => {
                return b.tanggal === selectedDate && b.jam_mulai == i;
            });

            if (isBooked) continue;

            let j = i.toString().padStart(2, '0') + ":00 WIB";
            jam.innerHTML += `<option value="${i}">${j}</option>`;
        }
    }

    loadJam();

    function hitungHarga() {

        if (type === 'olahraga') {
            let hargaPerJam = (role === 'mahasiswa') ? 25000 : 30000;
            let total = hargaPerJam * durasi.value;

            harga.innerText = "Rp " + total.toLocaleString();
        }

        if (type === 'event') {
            let hargaPerHari = (role === 'mahasiswa') ? 300000 : 1000000;
            let total = hargaPerHari * durasi.value;

            harga.innerText = "Rp " + total.toLocaleString();
        }
    }

    tanggal.addEventListener("change", function () {

        let tgl = new Date(this.value);
        let hari = tgl.getDay();

        if (type === 'event') {
            if (hari !== 0 && hari !== 6) {
                alert("Event hanya bisa Sabtu & Minggu!");
                this.value = "";
                harga.innerText = "Rp 0";
                return;
            }
        }

        loadJam();
        hitungHarga();
    });

    durasi.addEventListener("change", hitungHarga);

</script>

</body>
</html>