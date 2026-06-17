<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Modul</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto py-10 px-5">

    <div class="bg-white rounded-3xl shadow-2xl p-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            Upload Modul Ajar
        </h1>

        <p class="text-gray-500 mb-8">
            Kirim file modul ajar ke pengawas sekolah.
        </p>

        <form method="POST"
              action="/upload-modul"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            <div>

                <label class="block mb-2 font-semibold">
                    Nama Modul
                </label>

                <input
                    type="text"
                    name="nama_modul"
                    class="w-full border border-gray-300 p-4 rounded-2xl"
                    placeholder="Masukkan nama modul"
                >

            </div>

            <div>

                <label class="block mb-2 font-semibold">
                    Upload File
                </label>

                <input
                    type="file"
                    name="file"
                    class="w-full border border-gray-300 p-4 rounded-2xl"
                >

            </div>

            <button
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-2xl font-semibold">

                Kirim ke Pengawas

            </button>

        </form>

    </div>

</div>

</body>
</html>