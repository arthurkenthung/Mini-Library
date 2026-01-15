<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-purple-300">
            🌙 Dashboard Saya
        </h2>
    </x-slot>

    <div class="p-4 grid grid-cols-1 md:grid-cols-3 gap-4 bg-slate-900">

        <div class="bg-indigo-950 px-4 py-3 rounded-lg border border-purple-700/30 text-gray-200">
            <p class="text-xs text-purple-400 uppercase tracking-wide">
                Total Buku
            </p>
            <p class="text-lg font-semibold mt-1">
                📚 {{ $totalBooks }}
            </p>
        </div>

        <div class="bg-indigo-950 px-4 py-3 rounded-lg border border-purple-700/30 text-gray-200">
            <p class="text-xs text-purple-400 uppercase tracking-wide">
                Sedang Dipinjam
            </p>
            <p class="text-lg font-semibold mt-1">
                📕 {{ $activeBorrowings }}
            </p>
        </div>

        <div class="bg-indigo-950 px-4 py-3 rounded-lg border border-purple-700/30 text-gray-200">
            <p class="text-xs text-purple-400 uppercase tracking-wide">
                Riwayat
            </p>
            <p class="text-lg font-semibold mt-1">
                📖 {{ $totalBorrowings }}
            </p>
        </div>

    </div>
</x-app-layout>
