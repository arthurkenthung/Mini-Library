<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    /**
     * Redirect dashboard sesuai role
     */
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard.admin');
        }

        return redirect()->route('admin.dashboard.user');
    }

    /**
     * DASHBOARD USER
     */
    public function user()
    {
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
        return view('dashboard.admin', [
            'totalBooks'       => Book::count(),
            'totalUsers'       => User::count(),
            'totalBorrowings'  => Borrowing::count(),
            'activeBorrowings' => Borrowing::whereNull('returned_at')->count(),
        ]);
    }
}
