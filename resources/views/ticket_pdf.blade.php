<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tiket</title>
    <style>
        body { font-family: sans-serif; }
        .card {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
        }
        .small {
            font-size: 12px;
            color: gray;
        }
    </style>
</head>

<body>

<div class="card">

    <div class="title">🎫 Abral Smart Venue</div>
    <div class="small">E-Ticket Reservasi</div>

    <hr>

    <p><b>Nomor:</b> RES-{{ $booking->id }}</p>
    <p><b>Nama:</b> {{ auth()->user()->name }}</p>
    <p><b>Jenis:</b> {{ $booking->type }}</p>
    <p><b>Tanggal:</b> {{ $booking->tanggal }}</p>

    @if($booking->type == 'olahraga')
        <p><b>Jam:</b> {{ $booking->jam_mulai }}:00 ({{ $booking->durasi }} jam)</p>
    @else
        <p><b>Durasi:</b> {{ $booking->durasi }} hari</p>
    @endif

    <p><b>Total:</b> Rp {{ number_format($booking->total_harga) }}</p>
    <p><b>Pembayaran:</b> {{ $booking->metode_pembayaran }}</p>

    <hr>

    <p class="small">
        Harap datang 15 menit sebelum jadwal dan tunjukkan tiket ini.
    </p>

</div>

</body>
</html>