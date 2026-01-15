<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Book;
use App\Models\User;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'book_id',
    'borrow_date',
    'return_deadline',
    'returned_at',
];

protected $casts = [
    'borrow_date'     => 'datetime',
    'return_deadline' => 'datetime',
    'returned_at'     => 'datetime',
];


    // Peminjaman milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Peminjaman milik satu buku
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
