<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * DASHBOARD USER
     */
    public function user()
    {
        if (Auth::user()->role !== 'user') {
            abort(403);
        }

        $user = Auth::user();

        $totalBooks = Book::count();
        $activeBorrowings = Borrowing::where('user_id', $user->id)
            ->whereNull('returned_at')
            ->count();
        $totalBorrowings = Borrowing::where('user_id', $user->id)->count();

        return view('dashboard.user', compact(
            'totalBooks',
            'activeBorrowings',
            'totalBorrowings'
        ));
    }

    /**
     * DASHBOARD ADMIN
     */
    public function admin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('dashboard.admin', [
            'totalBooks'       => Book::count(),
            'totalUsers'       => User::count(),
            'totalBorrowings'  => Borrowing::count(),
            'activeBorrowings' => Borrowing::whereNull('returned_at')->count(),
        ]);
    }
}
