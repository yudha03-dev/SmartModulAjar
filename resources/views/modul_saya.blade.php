<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modul Saya</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-indigo-100 via-white to-blue-100 min-h-screen">

<div class="max-w-7xl mx-auto py-10 px-5">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-4xl font-bold text-gray-800">
                Modul Saya
            </h1>

            <p class="text-gray-500 mt-2">
                Data modul yang sudah dikirim ke pengawas
            </p>
        </div>

        <a href="/dashboard"
           class="bg-gray-800 hover:bg-black text-white px-5 py-3 rounded-2xl shadow-lg">

            Kembali Dashboard

        </a>

    </div>

    <!-- ALERT -->
    @if(session('success'))

    <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6">

        {{ session('success') }}

    </div>

    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-indigo-600 text-white">

                    <tr>

                        <th class="p-5 text-left">
                            Nama Modul
                        </th>

                        <th class="p-5 text-center">
                            Status
                        </th>

                        <th class="p-5 text-left">
                            Komentar Pengawas
                        </th>

                        <th class="p-5 text-center">
                            File
                        </th>

                        <th class="p-5 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

                    <tr class="border-b hover:bg-gray-50">

                        <!-- MODUL -->
                        <td class="p-5 font-semibold text-gray-700">

                            {{ $item->nama_modul }}

                        </td>

                        <!-- STATUS -->
                        <td class="p-5 text-center">

                            @if($item->status == 'menunggu')

                            <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm">

                                Menunggu

                            </span>

                            @elseif($item->status == 'revisi')

                            <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm">

                                Revisi

                            </span>

                            @else

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">

                                Selesai

                            </span>

                            @endif

                        </td>

                        <!-- KOMENTAR -->
                        <td class="p-5 text-gray-600">

                            {{ $item->komentar ?? '-' }}

                        </td>

                        <!-- FILE -->
                        <td class="p-5 text-center">

                            <a href="{{ asset('uploads/'.$item->file) }}"
                               target="_blank"
                               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl">

                                Lihat

                            </a>

                        </td>

                        <!-- AKSI -->
                        <td class="p-5 text-center">

                            <div class="flex gap-3 justify-center">

                                <!-- EDIT -->
                                <a href="/modul/edit/{{ $item->id }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl">

                                    Edit

                                </a>

                                <!-- HAPUS -->
                                <form action="/modul/delete/{{ $item->id }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Hapus modul ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5"
                            class="text-center p-10 text-gray-500">

                            Belum ada modul dikirim.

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