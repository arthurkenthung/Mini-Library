<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua category
        $categories = Category::all();

        // Kalau category kosong, stop
        if ($categories->count() === 0) {
            return;
        }

        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'year' => 2005,
                'category' => 'Novel',
            ],
            [
                'title' => 'Pemrograman Laravel',
                'author' => 'Budi Raharjo',
                'year' => 2022,
                'category' => 'Teknologi',
            ],
            [
                'title' => 'Sejarah Indonesia',
                'author' => 'Sartono Kartodirdjo',
                'year' => 2010,
                'category' => 'Sejarah',
            ],
            [
                'title' => 'Fiqih Islam',
                'author' => 'Wahbah Az-Zuhaili',
                'year' => 2015,
                'category' => 'Agama',
            ],
        ];

        foreach ($books as $book) {
            $category = Category::where('name', $book['category'])->first();

            if ($category) {
                Book::create([
                    'title'       => $book['title'],
                    'author'      => $book['author'],
                    'year'        => $book['year'],
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
