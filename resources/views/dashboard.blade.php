<x-app-layout>

<div x-data="{ open: false }" class="flex min-h-screen bg-gray-100">

    <!-- SIDEBAR -->
    <div
        :class="open ? 'translate-x-0' : '-translate-x-full'"
        class="fixed z-50 inset-y-0 left-0 w-72 bg-indigo-700 text-white p-6 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">

        <div class="flex flex-col justify-between h-full">

            <div>

                <!-- LOGO -->
                <div class="mb-10">

                    <h1 class="text-3xl font-bold">
                        SmartModulAjar
                    </h1>

                    <p class="text-indigo-200 text-sm mt-2">
                        Sistem Monitoring Modul Ajar
                    </p>

                </div>
                <div>

                <div class="bg-indigo-600 rounded-2xl p-4 mb-4">

                    <div class="flex items-center gap-3">

                        <div>

                            <h2 class="font-bold text-lg">
                                {{ Auth::user()->name }}
                            </h2>

                        </div>

                    </div>

                </div>

            </div>

            <!-- PROFILE -->
            

                <!-- PROFILE -->
                <a href="{{ route('profile.edit') }}"
                   class="block bg-white/10 hover:bg-white/20 transition px-4 py-3 rounded-xl mb-3">

                    👤 Profile

                </a>


            </div>
<form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        class="w-full bg-red-500 hover:bg-red-600 py-3 rounded-xl font-semibold transition">

                        Logout

                    </button>

                </form>
        </div>

    </div>

    <!-- OVERLAY MOBILE -->
    <div
        x-show="open"
        @click="open = false"
        class="fixed inset-0 bg-black/50 z-40 lg:hidden">
    </div>

    <!-- CONTENT -->
    <div class="flex-1 p-8">

        <!-- TOPBAR -->
        <div class="flex items-center justify-between mb-8">

            <div class="flex items-center gap-4">

                <!-- BUTTON MENU -->
                <button
                    @click="open = !open"
                    class="bg-white shadow px-4 py-2 rounded-xl text-2xl lg:hidden">

                    ☰

                </button>

                <div>

                    <h1 class="text-4xl font-bold text-gray-800">
                        Dashboard Guru
                    </h1>

                    <p class="text-gray-500 mt-1">
                        Kelola modul ajar dan monitoring pengawas
                    </p>

                </div>

            </div>

        </div>

        <!-- MENU FITUR -->
        <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

            <!-- KIRIM -->
            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">

                <div class="text-4xl mb-4">
                    📤
                </div>

                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    Kirim ke Pengawas
                </h2>

                <p class="text-sm text-gray-500 mb-5">
                    Upload dan kirim modul ajar.
                </p>

                <a href="/upload-modul"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">

                    Upload

                </a>

            </div>

            <!-- MODUL -->
            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">

                <div class="text-4xl mb-4">
                    📁
                </div>

                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    Modul Saya
                </h2>

                <p class="text-sm text-gray-500 mb-5">
                    Lihat status modul.
                </p>

                <a href="/modul-saya"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">

                    Lihat

                </a>

            </div>

            <!-- EVALUASI -->
            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">

                <div class="text-4xl mb-4">
                    🤖
                </div>

                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    Evaluasi
                </h2>

                <p class="text-sm text-gray-500 mb-5">
                    Evaluasi modul otomatis.
                </p>

                <a href="/evaluasi"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">

                    Evaluasi

                </a>

            </div>

            <!-- RIWAYAT -->
            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">

                <div class="text-4xl mb-4">
                    📊
                </div>

                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    Riwayat
                </h2>

                <p class="text-sm text-gray-500 mb-5">
                    Lihat riwayat evaluasi.
                </p>

                <a href="/riwayat"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                    Lihat

                </a>

            </div>

        </div>

    </div>

</div>

</x-app-layout>