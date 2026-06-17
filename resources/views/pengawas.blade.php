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
                    Dashboard Pengawas
                </p>

            </div>

            <!-- PROFILE CARD -->
            <div class="bg-indigo-600 rounded-2xl p-4 mb-6">

                <div class="flex items-center gap-3">

                    <div>

                        <h2 class="font-bold text-lg">
                            {{ Auth::user()->name }}
                        </h2>

                    </div>

                </div>

            </div>
          <!-- PROFILE -->
            <a href="{{ route('profile.edit') }}"
               class="block bg-white/10 hover:bg-white/20 transition px-4 py-3 rounded-xl mb-3">

                👤 Profile

            </a>
        </div>

        <!-- BOTTOM MENU -->
        <div>

  

            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    class="w-full bg-red-500 hover:bg-red-600 py-3 rounded-xl font-semibold transition">

                    Logout

                </button>

            </form>

        </div>

    </div>

</div>

    <!-- OVERLAY -->
    <div
        x-show="open"
        @click="open = false"
        class="fixed inset-0 bg-black/50 z-40 lg:hidden">
    </div>

    <!-- CONTENT -->
    <div class="flex-1 p-8">

        <!-- HEADER -->
        <div class="flex items-center gap-4 mb-8">

            <!-- BUTTON MENU -->
            <button
                @click="open = !open"
                class="bg-white shadow px-4 py-2 rounded-xl text-2xl lg:hidden">

                ☰

            </button>

            <div>

                <h1 class="text-4xl font-bold text-gray-800">
                    Data Modul Guru
                </h1>

                <p class="text-gray-500 mt-1">
                    Monitoring file modul ajar yang dikirim oleh guru.
                </p>

            </div>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-indigo-600 text-white">

                        <tr>

                            <th class="p-5 text-left">
                                Guru
                            </th>

                            <th class="p-5 text-left">
                                Email
                            </th>

                            <th class="p-5 text-left">
                                Nama Modul
                            </th>

                            <th class="p-5 text-center">
                                Status
                            </th>

                            <th class="p-5 text-center">
                                Pengelolaan
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($data as $item)

                        <tr class="border-b hover:bg-gray-50 transition duration-200">

                            <!-- GURU -->
                            <td class="p-5">

                                <div class="font-semibold text-gray-800">
                                    {{ $item->user->name }}
                                </div>

                            </td>

                            <!-- EMAIL -->
                            <td class="p-5 text-gray-600">

                                {{ $item->user->email }}

                            </td>

                            <!-- MODUL -->
                            <td class="p-5">

                                <div class="font-semibold text-gray-700">
                                    {{ $item->nama_modul }}
                                </div>

                            </td>

                            <!-- STATUS -->
                            <td class="p-5 text-center">

                                @if($item->status == 'selesai')

                                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                        selesai

                                    </span>

                                @elseif($item->status == 'revisi')

                                    <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">

                                        revisi

                                    </span>

                                @else

                                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">

                                        menunggu

                                    </span>

                                @endif

                            </td>

                            <!-- PENGELOLAAN -->
                            <td class="p-5">

                                <form action="/pengawas/update/{{ $item->id }}"
                                      method="POST"
                                      class="space-y-3">

                                    @csrf

                                    <!-- STATUS -->
                                    <select name="status"
                                        class="border rounded-xl px-3 py-2 w-full">

                                        <option value="menunggu"
                                            {{ $item->status == 'menunggu' ? 'selected' : '' }}>
                                            Menunggu
                                        </option>

                                        <option value="revisi"
                                            {{ $item->status == 'revisi' ? 'selected' : '' }}>
                                            Revisi
                                        </option>

                                        <option value="selesai"
                                            {{ $item->status == 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>

                                    </select>

                                    <!-- KOMENTAR -->
                                    <textarea
                                        name="komentar"
                                        placeholder="Komentar pengawas..."
                                        class="border rounded-xl px-3 py-2 w-full">{{ $item->komentar }}</textarea>

                                    <!-- FILE -->
<a href="{{ asset('public/uploads/' . $item->file) }}"
   target="_blank"
   rel="noopener noreferrer"
   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl inline-block">
   Lihat PDF
</a>
                                    <!-- BUTTON -->
                                    <button
                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl w-full">

                                        Simpan

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="5"
                                class="text-center p-10 text-gray-500">

                                Belum ada file modul yang dikirim.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</x-app-layout>