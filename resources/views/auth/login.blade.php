<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-500 to-indigo-600 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-md p-6 rounded-2xl shadow-xl">

    <!-- TITLE -->
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Login</h1>
        <p class="text-sm text-gray-500">Abral Smart Venue</p>
    </div>

    <!-- ERROR -->
    @if ($errors->any())
        <div class="bg-red-500 text-white text-sm p-2 rounded mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- STATUS -->
    @if (session('status'))
        <div class="bg-green-500 text-white text-sm p-2 rounded mb-4">
            {{ session('status') }}
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- EMAIL -->
        <div class="mb-4">
            <label class="text-sm text-gray-600">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required autofocus>
        </div>

        <!-- PASSWORD -->
        <div class="mb-4">
            <label class="text-sm text-gray-600">Password</label>
            <input type="password" name="password"
                class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>
        </div>

        <!-- REMEMBER -->
        <div class="flex items-center justify-between mb-4">
            <label class="flex items-center text-sm text-gray-600">
                <input type="checkbox" name="remember" class="mr-2">
                Remember me
            </label>
        </div>

        <!-- BUTTON -->
        <button class="w-full bg-black text-white py-2.5 rounded-lg hover:bg-gray-800 transition">
            Login
        </button>

    </form>

    <!-- LINK -->
    <p class="text-sm text-center mt-4 text-gray-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">
            Daftar
        </a>
    </p>

</div>

</body>
</html>