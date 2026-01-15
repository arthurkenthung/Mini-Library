<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-300">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="p-6 grid grid-cols-2 gap-6 bg-slate-900">
        <div class="bg-indigo-950 p-4 shadow-lg rounded-xl text-gray-200 border border-purple-700/40">
            📚 Total Buku: {{ $totalBooks }}
        </div>

        <div class="bg-indigo-950 p-4 shadow-lg rounded-xl text-gray-200 border border-purple-700/40">
            👤 Total User: {{ $totalUsers }}
        </div>

        <div class="bg-indigo-950 p-4 shadow-lg rounded-xl text-gray-200 border border-purple-700/40">
            📖 Total Peminjaman: {{ $totalBorrowings }}
        </div>

        <div class="bg-indigo-950 p-4 shadow-lg rounded-xl text-gray-200 border border-purple-700/40">
            ⏳ Sedang Dipinjam: {{ $activeBorrowings }}
        </div>
    </div>
</x-app-layout>
