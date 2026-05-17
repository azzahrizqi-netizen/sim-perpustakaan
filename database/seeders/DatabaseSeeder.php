<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@perpus.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@perpus.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas'
        ]);

        // 2. Kategori
        $categories = ['Fiksi', 'Non-Fiksi', 'Sains', 'Teknologi', 'Sejarah', 'Biografi'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat, 'description' => "Buku kategori $cat"]);
        }

        // 3. Buku (15 data tersebar)
        $books = [
            ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'isbn' => '9789793062792', 'category_id' => 1, 'stock' => 5],
            ['title' => 'Bumi Manusia', 'author' => 'Pramoedya A. Toer', 'isbn' => '9789799731234', 'category_id' => 1, 'stock' => 3],
            ['title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'isbn' => '9786024242255', 'category_id' => 2, 'stock' => 7],
            ['title' => 'Atomic Habits', 'author' => 'James Clear', 'isbn' => '9786020633176', 'category_id' => 2, 'stock' => 10],
            ['title' => 'Kosmos', 'author' => 'Carl Sagan', 'isbn' => '9786025345678', 'category_id' => 3, 'stock' => 4],
            ['title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'isbn' => '9780553380163', 'category_id' => 3, 'stock' => 2],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'isbn' => '9780132350884', 'category_id' => 4, 'stock' => 5],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'isbn' => '9780201616224', 'category_id' => 4, 'stock' => 3],
            ['title' => 'Sejarah Dunia yang Disembunyikan', 'author' => 'Jonathan Black', 'isbn' => '9786023002345', 'category_id' => 5, 'stock' => 6],
            ['title' => 'Guns, Germs, and Steel', 'author' => 'Jared Diamond', 'isbn' => '9780393317558', 'category_id' => 5, 'stock' => 4],
            ['title' => 'Steve Jobs', 'author' => 'Walter Isaacson', 'isbn' => '9781451648539', 'category_id' => 6, 'stock' => 5],
            ['title' => 'Elon Musk', 'author' => 'Ashlee Vance', 'isbn' => '9780062301239', 'category_id' => 6, 'stock' => 4],
            ['title' => 'Harry Potter', 'author' => 'J.K. Rowling', 'isbn' => '9780747532699', 'category_id' => 1, 'stock' => 8],
            ['title' => 'Thinking, Fast and Slow', 'author' => 'Daniel Kahneman', 'isbn' => '9780374275631', 'category_id' => 2, 'stock' => 6],
            ['title' => 'Design Patterns', 'author' => 'Erich Gamma', 'isbn' => '9780201633610', 'category_id' => 4, 'stock' => 2],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // 4. Anggota (10 data)
        for ($i = 1; $i <= 10; $i++) {
            $isActive = $i <= 8; // 2 anggota dibuat kadaluarsa
            Member::create([
                'name' => "Anggota Ke-$i",
                'nik' => "320101000000000$i",
                'phone' => "08123456789$i",
                'address' => "Jl. Merdeka No. $i, Jakarta",
                'active_until' => $isActive ? Carbon::now()->addMonths(6) : Carbon::now()->subMonths(1),
            ]);
        }

        // 5. Peminjaman (5 data mix)
        // Karena kita punya LoanObserver, fungsi create() ini akan otomatis memotong stok buku (decrement) 
        // dan jika kita isi return_date, akan otomatis (increment) stok.
        // Untuk kemudahan seeder, kita nonaktifkan dulu sementara event observer-nya agar stok buku tetap sesuai dengan daftar di atas.
        
        Loan::withoutEvents(function () {
            // Peminjaman 1: Aktif aman
            Loan::create([
                'member_id' => 1,
                'book_id' => 1,
                'loan_date' => Carbon::now()->subDays(2),
                'due_date' => Carbon::now()->addDays(5),
            ]);

            // Peminjaman 2: Aktif aman
            Loan::create([
                'member_id' => 2,
                'book_id' => 3,
                'loan_date' => Carbon::now()->subDays(1),
                'due_date' => Carbon::now()->addDays(6),
            ]);

            // Peminjaman 3: Terlambat belum kembali
            Loan::create([ 
                'member_id' => 3,
                'book_id' => 7,
                'loan_date' => Carbon::now()->subDays(10),
                'due_date' => Carbon::now()->subDays(3),
            ]);

            // Peminjaman 4: Dikembalikan lancar
            Loan::create([ 
                'member_id' => 4,
                'book_id' => 11,
                'loan_date' => Carbon::now()->subDays(15),
                'due_date' => Carbon::now()->subDays(8),
                'return_date' => Carbon::now()->subDays(10),
                'fine' => 0
            ]);

            // Peminjaman 5: Dikembalikan terlambat kena denda
            Loan::create([ 
                'member_id' => 5,
                'book_id' => 15,
                'loan_date' => Carbon::now()->subDays(20),
                'due_date' => Carbon::now()->subDays(13),
                'return_date' => Carbon::now()->subDays(10), // Terlambat 3 hari
                'fine' => 3000
            ]);
            
            // Lakukan pemotongan stok manual khusus untuk buku yang masih aktif dipinjam (buku id 1, 3, 7) agar konsisten dengan hitungan Observer.
            Book::whereIn('id', [1, 3, 7])->decrement('stock');
        });
    }
}
