<section>

    <form id="send-verification"
          method="POST"
          action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST"
          action="{{ route('profile.update') }}"
          class="space-y-6">

        @csrf
        @method('PATCH')

        <!-- NAMA -->
        <div>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Nama Lengkap
            </label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                required
                autofocus>

            <x-input-error
                class="mt-2"
                :messages="$errors->get('name')" />

        </div>

        <!-- EMAIL -->
        <div>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                required>

            <x-input-error
                class="mt-2"
                :messages="$errors->get('email')" />

        </div>

        <!-- VERIFIKASI EMAIL -->
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

            <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4">

                <p class="text-yellow-700 text-sm">

                    Email Anda belum terverifikasi.

                    <button
                        form="send-verification"
                        class="font-semibold underline ml-1">

                        Kirim Ulang Verifikasi

                    </button>

                </p>

                @if (session('status') === 'verification-link-sent')

                    <p class="mt-2 text-green-600 text-sm font-semibold">

                        Link verifikasi berhasil dikirim.

                    </p>

                @endif

            </div>

        @endif

        <!-- BUTTON -->
        <div class="flex items-center gap-4">

            <button
                type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl font-semibold shadow-lg transition">

                Simpan Perubahan

            </button>

            @if (session('status') === 'profile-updated')

                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-green-600 font-semibold">

                    ✓ Profil berhasil diperbarui

                </span>

            @endif

        </div>

    </form>

</section>
