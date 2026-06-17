<section>

    <form method="POST"
          action="{{ route('password.update') }}"
          class="space-y-6">

        @csrf
        @method('PUT')

        <!-- PASSWORD LAMA -->
        <div>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Password Saat Ini
            </label>

            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2" />

        </div>

        <!-- PASSWORD BARU -->
        <div>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Password Baru
            </label>

            <input
                id="update_password_password"
                name="password"
                type="password"
                class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2" />

        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div>

            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Konfirmasi Password Baru
            </label>

            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="w-full border border-gray-300 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2" />

        </div>

        <!-- BUTTON -->
        <div class="flex items-center gap-4">

            <button
                type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl font-semibold shadow-lg transition">

                Simpan Password

            </button>

            @if (session('status') === 'password-updated')

                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-green-600 font-semibold">

                    ✓ Password berhasil diperbarui

                </span>

            @endif

        </div>

    </form>

</section>