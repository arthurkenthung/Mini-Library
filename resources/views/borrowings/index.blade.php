<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-base text-purple-300">
            {{ __('Peminjaman Saya') }}
        </h2>
    </x-slot>

    <div class="py-4 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-2 text-xs text-gray-400">
                Untuk meminjam buku, buka
                <span class="text-purple-300 font-medium">Daftar Buku</span>.
            </div>

            <div class="bg-indigo-950 rounded-lg border border-purple-700/30">
                <div class="p-3 text-gray-200">

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs border-collapse">
                            <thead>
                                <tr class="border-b border-purple-700/40 text-purple-300">
                                    <th class="py-1 px-2 w-8 text-center">No</th>
                                    <th class="py-1 px-2 text-center">Judul</th>
                                    <th class="py-1 px-2 w-28 text-center">Tanggal</th>
                                    <th class="py-1 px-2 w-20 text-center">Status</th>
                                    <th class="py-1 px-2 w-20 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($borrowings as $borrowing)
                                    <tr class="border-b border-purple-700/20 hover:bg-indigo-900/30">

                                        <td class="py-1 px-2 text-center text-gray-400">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="py-1 px-2 text-center truncate max-w-[260px]">
                                            {{ $borrowing->book->title }}
                                        </td>

                                        <td class="py-1 px-2 text-center text-gray-400">
                                            {{ \Carbon\Carbon::parse($borrowing->borrowed_at)->format('d M Y') }}
                                        </td>

                                        <td class="py-1 px-2 text-center">
                                            @if ($borrowing->returned_at)
                                                <span class="inline-block px-2 py-0.5 rounded text-[10px]
                                                             text-emerald-300 bg-emerald-900/40">
                                                    OK
                                                </span>
                                            @else
                                                <span class="inline-block px-2 py-0.5 rounded text-[10px]
                                                             text-amber-300 bg-amber-900/40">
                                                    Aktif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-1 px-2 text-center">
                                            @if (!$borrowing->returned_at)
                                                <form method="POST"
                                                      action="{{ route('borrowings.return', $borrowing) }}"
                                                      onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')"
                                                      class="inline-block">
                                                    @csrf
                                                    <x-primary-button class="!px-2 !py-0.5 !text-[10px]">
                                                        Kembali
                                                    </x-primary-button>
                                                </form>
                                            @else
                                                <span class="text-gray-600">-</span>
                                            @endif
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5"
                                            class="py-4 text-center text-gray-500">
                                            Belum ada peminjaman
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
