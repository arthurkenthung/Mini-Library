<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-300 leading-tight">
            ✏️ Edit Buku
        </h2>
    </x-slot>

    <div class="py-6 bg-slate-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-indigo-950 p-6 rounded-xl shadow-xl border border-purple-700/40">

                <form action="{{ route('admin.books.update', $book) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-300 mb-1">Judul</label>
                        <input type="text" name="title"
                               value="{{ old('title', $book->title) }}"
                               class="w-full bg-slate-900 border border-purple-700/40 rounded-lg px-3 py-2 text-gray-200
                                      focus:outline-none focus:ring-2 focus:ring-purple-500"
                               required>
                    </div>

                    {{-- Penulis --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-300 mb-1">Penulis</label>
                        <input type="text" name="author"
                               value="{{ old('author', $book->author) }}"
                               class="w-full bg-slate-900 border border-purple-700/40 rounded-lg px-3 py-2 text-gray-200
                                      focus:outline-none focus:ring-2 focus:ring-purple-500"
                               required>
                    </div>

                    {{-- Tahun --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-300 mb-1">Tahun</label>
                        <input type="number" name="year"
                               value="{{ old('year', $book->year) }}"
                               class="w-full bg-slate-900 border border-purple-700/40 rounded-lg px-3 py-2 text-gray-200
                                      focus:outline-none focus:ring-2 focus:ring-purple-500"
                               required>
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-4">
                        <label class="block font-medium text-gray-300 mb-1">Kategori</label>
                        <select name="category_id"
                                class="w-full bg-slate-900 border border-purple-700/40 rounded-lg px-3 py-2 text-gray-200
                                       focus:outline-none focus:ring-2 focus:ring-purple-500"
                                required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected($book->category_id == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Stok --}}
                    <div class="mb-6">
                        <label class="block font-medium text-gray-300 mb-1">Stok</label>
                        <input type="number" name="stock"
                               value="{{ old('stock', $book->stock) }}"
                               class="w-full bg-slate-900 border border-purple-700/40 rounded-lg px-3 py-2 text-gray-200
                                      focus:outline-none focus:ring-2 focus:ring-purple-500"
                               required>
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('admin.books.index') }}"
                           class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-gray-200 rounded-lg transition">
                            Kembali
                        </a>

                        <button class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg shadow transition">
                            Update
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
