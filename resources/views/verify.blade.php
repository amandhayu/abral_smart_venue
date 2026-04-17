<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Validasi Tiket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100">

<div class="bg-white p-6 rounded-2xl shadow w-full max-w-md text-center">

    @if($booking)

        <!-- VALID -->
        <div class="text-green-600 text-4xl mb-2">✔️</div>
        <h1 class="text-xl font-bold mb-2">Tiket Valid</h1>

        <p class="text-sm text-gray-500 mb-4">
            Reservasi ditemukan dan siap digunakan
        </p>

        <div class="text-left text-sm space-y-1">
            <p><b>ID:</b> RES-{{ $booking->id }}</p>
            <p><b>Tanggal:</b> {{ $booking->tanggal }}</p>
            <p><b>Jenis:</b> {{ $booking->type }}</p>
            <p><b>Status:</b> {{ $booking->status }}</p>
        </div>

    @else

        <!-- INVALID -->
        <div class="text-red-600 text-4xl mb-2">❌</div>
        <h1 class="text-xl font-bold mb-2">Tiket Tidak Valid</h1>

        <p class="text-sm text-gray-500">
            Data tidak ditemukan atau tiket tidak sah
        </p>

    @endif

</div>

</body>
</html>