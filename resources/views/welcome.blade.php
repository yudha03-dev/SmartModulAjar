<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SmartModulAjar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-r from-indigo-700 via-blue-600 to-cyan-500 text-white min-h-screen">

<!-- NAVBAR -->
<nav class="flex justify-between items-center px-8 py-6">

    <div>
        <h1 class="text-2xl font-bold tracking-wide">
            SmartModulAjar
        </h1>
        <p class="text-sm text-blue-100">
            Sistem Evaluasi Modul Ajar
        </p>
    </div>

    <div class="flex items-center gap-4">

        <a href="/login"
           class="hover:text-gray-200 transition duration-300">
            Login
        </a>

        <a href="/register"
           class="bg-white text-blue-700 px-5 py-2 rounded-xl font-semibold shadow-lg hover:bg-gray-100 transition duration-300">
            Daftar
        </a>

    </div>
</nav>

<!-- HERO SECTION -->
<section class="flex flex-col items-center justify-center text-center px-6 mt-16">

    <span class="bg-white/20 px-4 py-2 rounded-full text-sm mb-6 backdrop-blur">
        Platform Digital Guru Modern
    </span>

    <h2 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6 max-w-4xl">
        Kelola dan Evaluasi
        <span class="text-yellow-300">
            Modul Ajar
        </span>
        Secara Otomatis & Efisien
    </h2>

    <p class="text-lg md:text-xl text-blue-100 max-w-2xl mb-8 leading-relaxed">
        SmartModulAjar membantu guru dalam mengelola modul ajar,
        melakukan evaluasi otomatis, menyimpan riwayat penilaian,
        serta mendukung monitoring pembelajaran secara digital.
    </p>

</section>

<!-- FITUR -->
<section class="mt-24 px-8 pb-20">

    <div class="text-center mb-12">
        <h3 class="text-3xl font-bold mb-3">
            Fitur Unggulan
        </h3>

        <p class="text-blue-100">
            Membantu proses pembelajaran menjadi lebih modern dan terstruktur
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">

        <!-- FITUR 1 -->
        <div class="bg-white text-gray-800 p-8 rounded-2xl shadow-xl hover:-translate-y-2 transition duration-300">

            <div class="text-4xl mb-4">
                📘
            </div>

            <h4 class="font-bold text-xl mb-3">
                Input Modul Ajar
            </h4>

            <p class="text-gray-600 leading-relaxed">
                Guru dapat menginput modul ajar dengan mudah melalui sistem berbasis web yang sederhana dan responsif.
            </p>

        </div>

        <!-- FITUR 2 -->
        <div class="bg-white text-gray-800 p-8 rounded-2xl shadow-xl hover:-translate-y-2 transition duration-300">

            <div class="text-4xl mb-4">
                🤖
            </div>

            <h4 class="font-bold text-xl mb-3">
                Evaluasi Otomatis
            </h4>

            <p class="text-gray-600 leading-relaxed">
                Sistem akan melakukan analisis otomatis terhadap kualitas dan kelengkapan modul ajar secara digital.
            </p>

        </div>

        <!-- FITUR 3 -->
        <div class="bg-white text-gray-800 p-8 rounded-2xl shadow-xl hover:-translate-y-2 transition duration-300">

            <div class="text-4xl mb-4">
                📊
            </div>

            <h4 class="font-bold text-xl mb-3">
                Riwayat & Laporan
            </h4>

            <p class="text-gray-600 leading-relaxed">
                Menyimpan riwayat evaluasi lengkap serta mendukung export laporan PDF secara otomatis.
            </p>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer class="border-t border-white/20 py-6 text-center text-sm text-blue-100">

    © 2026 SmartModulAjar —
    Sistem Evaluasi Modul Ajar Berbasis Web

</footer>

</body>
</html>