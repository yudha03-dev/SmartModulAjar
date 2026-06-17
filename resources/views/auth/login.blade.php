<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login SmartRPP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-r from-blue-500 to-indigo-600">

<div class="flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">

        <h2 class="text-2xl font-bold text-center mb-6">SmartRPP</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <input type="email" name="email" placeholder="Email"
                class="w-full mb-3 p-2 border rounded">

            <input type="password" name="password" placeholder="Password"
                class="w-full mb-4 p-2 border rounded">

            <button class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">
                Login
            </button>
        </form>

        <p class="text-center mt-4 text-sm">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-600">Daftar</a>
        </p>

    </div>

</div>

</body>
</html>