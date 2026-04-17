<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-500 to-indigo-600 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-md p-6 rounded-2xl shadow-xl">

    <!-- TITLE -->
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar</h1>
        <p class="text-sm text-gray-500">Buat akun baru</p>
    </div>

    <!-- ERROR -->
    @if ($errors->any())
        <div class="bg-red-500 text-white text-sm p-2 rounded mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        <!-- NAMA -->
        <div class="mb-4">
            <label class="text-sm text-gray-600">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>
        </div>

        <!-- EMAIL -->
        <div class="mb-4">
            <label class="text-sm text-gray-600">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>
        </div>

        <!-- ROLE -->
        <div class="mb-4">
            <label class="text-sm text-gray-600">Daftar Sebagai</label>
            <select id="role" name="role"
                class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required onchange="toggleKTM()">
                <option value="">-- Pilih --</option>
                <option value="mahasiswa">Mahasiswa</option>
                <option value="umum">Umum</option>
            </select>
        </div>

        <!-- KTM -->
        <div id="ktmBox" class="mb-4 hidden">
            <label class="text-sm text-gray-600">Upload KTM</label>
            <input type="file" name="ktm"
                class="w-full mt-1 p-2 border rounded-lg">
        </div>

        <!-- PASSWORD -->
        <div class="mb-4">
            <label class="text-sm text-gray-600">Password</label>
            <input type="password" name="password"
                class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>
        </div>

        <!-- CONFIRM -->
        <div class="mb-4">
            <label class="text-sm text-gray-600">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>
        </div>

        <!-- BUTTON -->
        <button class="w-full bg-black text-white py-2.5 rounded-lg hover:bg-gray-800 transition">
            Daftar
        </button>

    </form>

    <!-- LOGIN LINK -->
    <p class="text-sm text-center mt-4 text-gray-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">
            Login
        </a>
    </p>

</div>

<!-- SCRIPT -->
<script>
function toggleKTM() {
    const role = document.getElementById('role').value;
    const ktmBox = document.getElementById('ktmBox');

    if (role === 'mahasiswa') {
        ktmBox.classList.remove('hidden');
    } else {
        ktmBox.classList.add('hidden');
    }
}
</script>

</body>
</html>