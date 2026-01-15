<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-300 leading-tight">
            📚 Manajemen Buku (Admin)
        </h2>
    </x-slot>

    <div class="py-6 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-emerald-900/40 text-emerald-300 rounded-lg border border-emerald-500/40">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ADMIN ONLY --}}
            <div class="mb-4">
                <a href="{{ route('admin.books.create') }}"
                   class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg shadow transition">
                    + Tambah Buku
                </a>
            </div>

            <div class="bg-indigo-950 shadow-xl rounded-xl overflow-hidden border border-purple-700/40">
                <table class="w-full border-collapse text-gray-200">
                    <thead class="bg-indigo-900/60 text-purple-300">
                        <tr>
                            <th class="border border-purple-700/40 px-4 py-3">No</th>
                            <th class="border border-purple-700/40 px-4 py-3">Judul</th>
                            <th class="border border-purple-700/40 px-4 py-3">Penulis</th>
                            <th class="border border-purple-700/40 px-4 py-3">Tahun</th>
                            <th class="border border-purple-700/40 px-4 py-3">Kategori</th>
                            <th class="border border-purple-700/40 px-4 py-3">Stok</th>
                            <th class="border border-purple-700/40 px-4 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($books as $book)
                            <tr class="hover:bg-indigo-900/40 transition">
                                <td class="border border-purple-700/40 px-4 py-2 text-center">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="border border-purple-700/40 px-4 py-2">
                                    {{ $book->title }}
                                </td>
                                <td class="border border-purple-700/40 px-4 py-2">
                                    {{ $book->author }}
                                </td>
                                <td class="border border-purple-700/40 px-4 py-2 text-center">
                                    {{ $book->year }}
                                </td>
                                <td class="border border-purple-700/40 px-4 py-2">
                                    {{ $book->category->name }}
                                </td>
                                <td class="border border-purple-700/40 px-4 py-2 text-center">
                                    {{ $book->stock }}
                                </td>
                                <td class="border border-purple-700/40 px-4 py-2 text-center space-x-3">
                                    <a href="{{ route('admin.books.edit', $book) }}"
                                       class="text-sky-400 hover:text-sky-300">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.books.destroy', $book) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin hapus buku ini?')"
                                                class="text-rose-400 hover:text-rose-300">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="border border-purple-700/40 px-4 py-6 text-center text-gray-400">
                                    Belum ada data buku
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
