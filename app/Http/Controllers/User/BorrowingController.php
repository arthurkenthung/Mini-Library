<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    public function __construct()
    {
        // Semua method harus login
        $this->middleware('auth');
    }

    /**
     * USER: daftar peminjaman milik sendiri
     */
    public function index()
    {
        if (Auth::user()->role !== 'user') {
            abort(403); // akses ditolak kalau bukan user
        }

        $borrowings = Borrowing::with('book')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * USER: form pinjam buku
     */
    public function create()
    {
        if (Auth::user()->role !== 'user') abort(403);

        // Ambil buku yang stoknya masih ada
        $books = Book::where('stock', '>', 0)->get();

        return view('borrowings.create', compact('books'));
    }

    /**
     * USER: pinjam buku
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'user') abort(403);

        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stock < 1) {
            return back()->with('error', 'Stok buku habis');
        }

        // cek apakah user sudah pinjam buku ini dan belum dikembalikan
        $exists = Borrowing::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereNull('returned_at')
            ->exists();

        if ($exists) {
            return back()->with('error', 'Buku ini sudah kamu pinjam');
        }

        // buat record peminjaman
        Borrowing::create([
            'user_id'         => Auth::id(),
            'book_id'         => $book->id,
            'borrow_date'     => now(),
            'return_deadline' => now()->addDays(7),
        ]);

        // kurangi stok buku
        $book->decrement('stock');

        return redirect()->route('borrowings.index')
            ->with('success', 'Buku berhasil dipinjam');
    }

    /**
     * USER: kembalikan buku
     */
    public function returnBook(Borrowing $borrowing)
    {
        if (Auth::user()->role !== 'user' || $borrowing->user_id !== Auth::id()) {
            abort(403); // akses ditolak kalau bukan peminjam
        }

        if ($borrowing->returned_at) {
            return back()->with('error', 'Buku sudah dikembalikan');
        }

        // update tanggal pengembalian
        $borrowing->update([
            'returned_at' => Carbon::now(),
        ]);

        // tambahkan kembali stok buku
        $borrowing->book->increment('stock');

        return back()->with('success', 'Buku berhasil dikembalikan');
    }
}
