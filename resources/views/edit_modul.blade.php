<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Modul</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-2xl mx-auto py-10">

    <div class="bg-white p-8 rounded-3xl shadow-2xl">

        <h1 class="text-3xl font-bold mb-6">
            Edit Modul
        </h1>

        <form action="/modul/update/{{ $modul->id }}"
              method="POST">

            @csrf

            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Nama Modul
                </label>

                <input
                    type="text"
                    name="nama_modul"
                    value="{{ $modul->nama_modul }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <button
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                Simpan Perubahan

            </button>

        </form>

    </div>

</div>

</body>
</html>