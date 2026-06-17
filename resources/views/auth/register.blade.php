<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register SmartRPP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-r from-green-400 to-blue-500">

<div class="flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">

        <h2 class="text-2xl font-bold text-center mb-6">Daftar SmartRPP</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <input name="name" placeholder="Nama"
                class="w-full mb-3 p-2 border rounded">

            <input type="email" name="email" placeholder="Email"
                class="w-full mb-3 p-2 border rounded">

            <input type="password" name="password" placeholder="Password"
                class="w-full mb-3 p-2 border rounded">

            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password"
                class="w-full mb-4 p-2 border rounded">

            <button class="w-full bg-green-600 text-white p-2 rounded hover:bg-green-700">
                Daftar
            </button>
        </form>

        <p class="text-center mt-4 text-sm">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600">Login</a>
        </p>
@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    </div>

</div>

</body>
</html>