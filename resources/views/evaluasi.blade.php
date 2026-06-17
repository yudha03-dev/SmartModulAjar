<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Evaluasi Modul Ajar</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-indigo-100 via-white to-blue-100 min-h-screen">

<div class="max-w-5xl mx-auto py-10 px-5">

    <!-- TOPBAR -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">

        <!-- KEMBALI -->
        <a href="/dashboard"
           class="inline-flex items-center gap-2 bg-white hover:bg-gray-100 text-gray-700 px-5 py-3 rounded-2xl shadow-md transition duration-300 border border-gray-200 w-fit">

            <span class="text-lg">←</span>
            <span class="font-semibold">Kembali ke Dashboard</span>

        </a>

        <!-- STATUS -->
        <div class="mt-4 md:mt-0 bg-white px-5 py-3 rounded-2xl shadow-md border border-gray-200">

            <p class="text-sm text-gray-500">
                SmartModulAjar
            </p>

            <h3 class="font-bold text-indigo-700">
                Sistem Evaluasi Otomatis
            </h3>

        </div>

    </div>

    <!-- HEADER -->
    <div class="text-center mb-10">

        <div class="inline-flex items-center justify-center w-20 h-20 bg-indigo-600 rounded-full shadow-lg mb-5">

            <span class="text-4xl text-white">
                📘
            </span>

        </div>

        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
            Evaluasi Modul Ajar
        </h1>

        <p class="text-gray-600 text-lg max-w-2xl mx-auto leading-relaxed">
            Sistem akan menganalisis kualitas, kelengkapan, dan struktur modul ajar secara otomatis
            berdasarkan komponen pembelajaran yang diinput oleh guru.
        </p>

    </div>

    <!-- ERROR -->
    @if ($errors->any())

    <div class="bg-red-100 border border-red-300 text-red-700 px-6 py-5 rounded-2xl mb-8 shadow">

        <div class="flex items-center gap-3 mb-3">

            <span class="text-2xl">
                ⚠
            </span>

            <h3 class="font-bold text-lg">
                Data belum lengkap
            </h3>

        </div>

        <ul class="list-disc ml-8 space-y-1 text-sm">

            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

    @endif

    <!-- FORM -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- HEADER CARD -->
        <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-8 py-6">

            <h2 class="text-2xl font-bold text-white">
                Form Evaluasi Modul Ajar
            </h2>

            <p class="text-indigo-100 mt-1">
                Isi seluruh komponen modul ajar dengan lengkap.
            </p>

        </div>

        <!-- ISI -->
        <div class="p-8">

            <form method="POST" action="/evaluasi" class="space-y-6">

                @csrf

                <!-- GRID -->
                <div class="grid md:grid-cols-2 gap-6">

                    <!-- NAMA -->
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">
                            Nama Guru
                        </label>

                        <input
                            type="text"
                            name="nama_guru"
                            value="{{ old('nama_guru') }}"
                            placeholder="Masukkan nama guru"
                            class="w-full border border-gray-300 p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        >
                    </div>

                    <!-- MAPEL -->
                    <div>
                        <label class="block mb-2 font-semibold text-gray-700">
                            Mata Pelajaran
                        </label>

                        <input
                            type="text"
                            name="mata_pelajaran"
                            value="{{ old('mata_pelajaran') }}"
                            placeholder="Contoh: Informatika"
                            class="w-full border border-gray-300 p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        >
                    </div>

                </div>

                <!-- KELAS -->
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">
                        Kelas
                    </label>

                    <input
                        type="text"
                        name="kelas"
                        value="{{ old('kelas') }}"
                        placeholder="Contoh: XI RPL 1"
                        class="w-full border border-gray-300 p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    >
                </div>

                <!-- TUJUAN -->
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">
                        Tujuan Pembelajaran
                    </label>

                    <textarea
                        name="tujuan_pembelajaran"
                        rows="4"
                        placeholder="Tuliskan tujuan pembelajaran secara lengkap..."
                        class="w-full border border-gray-300 p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    >{{ old('tujuan_pembelajaran') }}</textarea>
                </div>

                <!-- KEGIATAN -->
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">
                        Kegiatan Pembelajaran
                    </label>

                    <textarea
                        name="kegiatan_pembelajaran"
                        rows="5"
                        placeholder="Tuliskan kegiatan pembelajaran..."
                        class="w-full border border-gray-300 p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    >{{ old('kegiatan_pembelajaran') }}</textarea>
                </div>

                <!-- PENILAIAN -->
                <div>
                    <label class="block mb-2 font-semibold text-gray-700">
                        Penilaian
                    </label>

                    <textarea
                        name="penilaian"
                        rows="4"
                        placeholder="Tuliskan metode penilaian..."
                        class="w-full border border-gray-300 p-4 rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    >{{ old('penilaian') }}</textarea>
                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 hover:scale-[1.01] hover:shadow-xl transition duration-300 text-white font-bold py-4 rounded-2xl text-lg"
                >
                    🚀 Evaluasi Modul Ajar
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>