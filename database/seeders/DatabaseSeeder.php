<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Member;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Bikin user admin buat login pertama
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpus.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Data member awal
        $members = [
            ['Budi Santoso', '1990-05-15'],
            ['Siti Aminah', '1985-11-22'],
            ['Ahmad Hidayat', '1992-02-10'],
            ['Dewi Sartika', '1988-07-30'],
            ['Rizky Ramadhan', '1995-09-18'],
            ['Larasati Putri', '1991-04-25'],
        ];

        foreach ($members as $index => [$name, $birthDate]) {
            Member::create([
                'member_number' => 'MEM-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'name' => $name,
                'birth_date' => $birthDate,
            ]);
        }

        // List buku-buku populer di Indo
        $books = [
            ['BK-0001', 'Laskar Pelangi', 'Bentang Pustaka', '13 x 20.5 cm', 10],
            ['BK-0002', 'Bumi Manusia', 'Lentera Dipantara', '14.5 x 21 cm', 5],
            ['BK-0003', 'Filosofi Kopi', 'Trudee Books', '11 x 18 cm', 7],
            ['BK-0004', 'Negeri 5 Menara', 'Gramedia Pustaka Utama', '13.5 x 20 cm', 8],
            ['BK-0005', 'Pulang', 'Kepustakaan Populer Gramedia', '14 x 21 cm', 4],
            ['BK-0006', 'Hujan', 'Gramedia Pustaka Utama', '13.5 x 20 cm', 12],
            ['BK-0007', 'Cantik Itu Luka', 'Gramedia Pustaka Utama', '14 x 21 cm', 3],
            ['BK-0008', 'Perahu Kertas', 'Bentang Pustaka', '13 x 20.5 cm', 6],
            ['BK-0009', 'Sang Pemimpi', 'Bentang Pustaka', '13 x 20.5 cm', 9],
        ];

        foreach ($books as [$sku, $title, $publisher, $dimensions, $stock]) {
            Book::create([
                'sku' => $sku,
                'title' => $title,
                'publisher' => $publisher,
                'dimensions' => $dimensions,
                'stock' => $stock,
            ]);
        }

        // Generate data peminjaman acak buat testing
        $memberIds = Member::pluck('id')->toArray();
        $bookIds = Book::pluck('id')->toArray();

        for ($i = 0; $i < 20; $i++) {
            $borrowDate = Carbon::now()->subDays(rand(1, 60));
            $isReturned = rand(0, 1);

            $borrowing = Borrowing::create([
                'borrow_number' => 'BRW-' . str_pad($i + 1, 6, '0', STR_PAD_LEFT),
                'member_id' => $memberIds[array_rand($memberIds)],
                'book_id' => $bookIds[array_rand($bookIds)],
                'borrow_date' => $borrowDate,
                'return_date' => $isReturned ? $borrowDate->copy()->addDays(rand(3, 14)) : null,
                'status' => $isReturned ? 'returned' : 'borrowed',
            ]);

            if ($isReturned) {
                $borrowing->updateQuietly([
                    'return_number' => 'RTN-' . str_pad((string) $borrowing->id, 6, '0', STR_PAD_LEFT),
                ]);
            }
        }
    }
}
