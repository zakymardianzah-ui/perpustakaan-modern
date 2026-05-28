<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@perpustakaan.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Member User
        \App\Models\User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('user123'),
            'role' => 'member',
        ]);

        // Sample Books
        \App\Models\Book::create([
            'title' => 'Belajar Laravel 12',
            'author' => 'John Doe',
            'isbn' => '123456789',
            'published_year' => 2026,
            'stock' => 10,
        ]);

        \App\Models\Book::create([
            'title' => 'Pemrograman PHP Modern',
            'author' => 'Jane Smith',
            'isbn' => '987654321',
            'published_year' => 2025,
            'stock' => 5,
        ]);
    }
}
