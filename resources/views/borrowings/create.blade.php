<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-base text-purple-300">
            {{ __('Pinjam Buku') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-slate-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-indigo-950 border border-purple-700/30 rounded-lg shadow">
                <div class="p-6 text-gray-200">

                    <form method="POST" action="{{ route('borrowings.store') }}">
                        @csrf

                        <div class="mb-5">
                            <label class="block text-sm text-purple-300 mb-1">
                                Pilih Buku
                            </label>

                            <select name="book_id"
                                required
                                class="w-full bg-slate-900 border border-purple-700/30
                                       rounded-md px-3 py-2 text-sm text-gray-200
                                       focus:ring-purple-500 focus:border-purple-500">

                                <option value="" class="text-gray-400">
                                    -- Pilih Buku --
                                </option>

                                @foreach ($books as $book)
                                    <option value="{{ $book->id }}">
                                        {{ $book->title }} (Stok: {{ $book->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button class="!px-4 !py-2 !text-xs">
                                Pinjam Buku
                            </x-primary-button>

                            <a href="{{ route('borrowings.index') }}"
                               class="text-xs text-gray-400 hover:text-purple-300 underline">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
