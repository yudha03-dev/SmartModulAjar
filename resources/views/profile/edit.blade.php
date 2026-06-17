<x-app-layout>

<div class="min-h-screen bg-gray-100 p-8">

    <!-- HEADER -->
    <div class="mb-8">

        <h1 class="text-4xl font-bold text-gray-800">
            Profile Saya
        </h1>

        <p class="text-gray-500 mt-2">
            Kelola informasi akun dan keamanan akun Anda.
        </p>

    </div>

    <div class="grid lg:grid-cols-3 gap-8">

        <!-- KARTU PROFIL -->
        <div class="bg-white rounded-3xl shadow-xl p-8 h-fit">

            <div class="flex flex-col items-center">

                <!-- AVATAR -->
                <div class="w-28 h-28 rounded-full bg-indigo-600 text-white flex items-center justify-center text-5xl font-bold mb-5">

                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                </div>

                <h2 class="text-2xl font-bold text-gray-800">
                    {{ Auth::user()->name }}
                </h2>

                <p class="text-gray-500 mt-2">
                    {{ Auth::user()->email }}
                </p>

                <span class="mt-4 bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full text-sm font-semibold">

                    {{ ucfirst(Auth::user()->role ?? 'Guru') }}

                </span>

            </div>

        </div>

        <!-- FORM -->
        <div class="lg:col-span-2 space-y-6">

            <!-- UPDATE PROFILE -->
            <div class="bg-white rounded-3xl shadow-xl p-8">

                <h2 class="text-2xl font-bold text-gray-800 mb-2">
                    Informasi Profil
                </h2>

                <p class="text-gray-500 mb-6">
                    Perbarui nama dan email akun Anda.
                </p>

                @include('profile.partials.update-profile-information-form')

            </div>

            <!-- PASSWORD -->
            <div class="bg-white rounded-3xl shadow-xl p-8">

                <h2 class="text-2xl font-bold text-gray-800 mb-2">
                    Ubah Password
                </h2>

                <p class="text-gray-500 mb-6">
                    Gunakan password yang kuat untuk menjaga keamanan akun.
                </p>

                @include('profile.partials.update-password-form')

            </div>

            <!-- DELETE ACCOUNT -->
            <div class="bg-white rounded-3xl shadow-xl p-8 border border-red-200">

                <h2 class="text-2xl font-bold text-red-600 mb-2">
                    Hapus Akun
                </h2>

                <p class="text-gray-500 mb-6">
                    Setelah akun dihapus, seluruh data akan ikut terhapus dan tidak dapat dikembalikan.
                </p>

                @include('profile.partials.delete-user-form')

            </div>

        </div>

    </div>

</div>

</x-app-layout>