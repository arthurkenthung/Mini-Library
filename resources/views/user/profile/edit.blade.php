<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            👤 Profil Saya
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('status') === 'profile-updated')
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    Profil berhasil diperbarui
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Nama
                        </label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="mt-1 w-full border rounded px-3 py-2"
                            required
                        >
                        @error('name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Email
                        </label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            class="mt-1 w-full border rounded px-3 py-2"
                            required
                        >
                        @error('email')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded">
                        💾 Simpan Perubahan
                    </button>
                </form>

                <hr class="my-6">

                {{-- HAPUS AKUN --}}
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">
                            Konfirmasi Password
                        </label>
                        <input
                            type="password"
                            name="password"
                            class="mt-1 w-full border rounded px-3 py-2"
                            required
                        >
                        @error('password')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        onclick="return confirm('Yakin hapus akun?')"
                        class="px-4 py-2 bg-red-600 text-white rounded">
                        🗑 Hapus Akun
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
