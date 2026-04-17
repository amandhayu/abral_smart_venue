<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gradient-to-r from-blue-500 to-indigo-600 min-h-screen">

<!-- HEADER -->
<div class="bg-white shadow-sm p-4 flex justify-between items-center">

    <h1 class="font-bold text-lg text-gray-800">
        Abral Smart Venue
    </h1>

    <div class="flex items-center gap-4">
        <span class="text-sm text-gray-700">
            {{ auth()->user()->name }} 
            <span class="text-gray-400">({{ auth()->user()->role }})</span>
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 text-sm">
                Logout
            </button>
        </form>
    </div>

</div>

<!-- CONTENT -->
<div class="p-8 max-w-6xl mx-auto">

    <!-- TITLE -->
    <div class="mb-6 text-white">
        <h2 class="text-2xl font-bold">
            Halo, {{ auth()->user()->name }} 👋
        </h2>
        <p class="text-sm opacity-80">
            Kelola reservasi kamu di sini
        </p>
    </div>

    <!-- MENU -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

        <!-- EVENT -->
        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="font-semibold mb-2">Reservasi Event</h3>
            <p class="text-sm text-gray-500 mb-4">Gedung untuk acara</p>

            <a href="{{ route('booking', ['type' => 'event']) }}">
                <button class="w-full bg-black text-white py-2.5 rounded-lg">
                    Booking
                </button>
            </a>
        </div>

        <!-- OLAHRAGA -->
        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="font-semibold mb-2">Lapangan Olahraga</h3>
            <p class="text-sm text-gray-500 mb-4">Lapangan badminton</p>

            <a href="{{ route('booking', ['type' => 'olahraga']) }}">
                <button class="w-full bg-black text-white py-2.5 rounded-lg">
                    Booking
                </button>
            </a>
        </div>

    </div>

    <!-- 🔥 RIWAYAT -->
    <div class="bg-white p-6 rounded-2xl shadow">

        <h3 class="font-semibold mb-4 flex items-center gap-2">
            <i data-lucide="history"></i>
            Riwayat Reservasi
        </h3>

        @forelse($bookings as $b)

            <div class="border rounded-lg p-4 mb-3 flex justify-between items-center">

                <!-- INFO -->
                <div>
                    <p class="font-semibold">RES-{{ $b->id }}</p>

                    <p class="text-sm text-gray-500">
                        {{ $b->type }} | {{ $b->tanggal }}
                    </p>

                    <!-- STATUS -->
                    @if($b->status == 'pending')
                        <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded">
                            Pending
                        </span>

                    @elseif($b->status == 'menunggu_verifikasi')
                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">
                            Menunggu Verifikasi
                        </span>

                    @elseif($b->status == 'selesai')
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">
                            Selesai
                        </span>
                    @endif
                </div>

                <!-- BUTTON -->
                <div class="flex gap-2">

                    @if($b->status == 'menunggu_verifikasi' || $b->status == 'selesai')
                        <a href="/ticket/{{ $b->id }}"
                           class="bg-black text-white px-3 py-2 rounded text-sm hover:bg-gray-800">
                            Lihat Tiket
                        </a>
                    @endif

                    @if($b->status == 'pending')
                        <a href="/payment/{{ $b->id }}"
                           class="bg-blue-600 text-white px-3 py-2 rounded text-sm hover:bg-blue-700">
                            Bayar
                        </a>
                    @endif

                </div>

            </div>

        @empty

            <p class="text-sm text-gray-500">
                Belum ada reservasi.
            </p>

        @endforelse

    </div>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>