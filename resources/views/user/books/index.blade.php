<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            📚 Daftar Buku
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto">
        <table class="w-full border">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($books as $book)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category->name }}</td>
                        <td>{{ $book->stock }}</td>
                        <td>
                            @if($book->stock > 0)
                                <form method="POST" action="{{ route('borrowings.store') }}">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <button class="bg-green-600 text-white px-2 rounded">
                                        Pinjam
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400">Habis</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
