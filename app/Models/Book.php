<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Borrowing;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'year',
        'category_id',
        'stock',
    ];

    // Buku milik satu category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Buku bisa dipinjam berkali-kali
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
