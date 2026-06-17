<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Evaluasi</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto py-10 px-5">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-gray-800">
                Riwayat Evaluasi
            </h1>

            <p class="text-gray-500 mt-2">
                Daftar hasil evaluasi modul ajar yang telah dilakukan.
            </p>

        </div>

        <a href="/dashboard"
           class="mt-4 md:mt-0 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-2xl shadow transition">

            ← Kembali Dashboard

        </a>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))

    <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-2xl mb-6">

        ✅ {{ session('success') }}

    </div>

    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-indigo-600 text-white">

                    <tr>

                        <th class="p-4 text-left">
                            Nama Guru
                        </th>

                        <th class="p-4 text-left">
                            Mata Pelajaran
                        </th>

                        <th class="p-4 text-left">
                            Kelas
                        </th>

                        <th class="p-4 text-center">
                            Skor
                        </th>

                        <th class="p-4 text-center">
                            Status
                        </th>

                        <th class="p-4 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

                    <tr class="border-b hover:bg-gray-50 transition">

                        <td class="p-4">
                            {{ $item->nama_guru }}
                        </td>

                        <td class="p-4">
                            {{ $item->mata_pelajaran }}
                        </td>

                        <td class="p-4">
                            {{ $item->kelas }}
                        </td>

                        <td class="p-4 text-center">

                            <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full font-bold">

                                {{ $item->skor }}

                            </span>

                        </td>

                        <td class="p-4 text-center">

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                {{ $item->status }}

                            </span>

                        </td>

                        <td class="p-4 text-center">

                            <div class="flex justify-center gap-2">

                                <!-- PDF -->
                                <a href="/export-pdf/{{ $item->id }}"
                                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm">

                                    PDF

                                </a>

                                <!-- DELETE -->
                                <form action="/hapus/{{ $item->id }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Yakin hapus data?')"
                                        class="bg-gray-800 hover:bg-black text-white px-4 py-2 rounded-xl text-sm">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="p-10 text-center text-gray-500">

                            Belum ada data evaluasi.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>