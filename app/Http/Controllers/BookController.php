<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Book::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        $books = $query->latest()->get();
        return view('books.index', compact('books'));
    }

    public function read(Book $book)
    {
        $member = \App\Models\Member::where('email', auth()->user()->email)->first();

        if (!$member && auth()->user()->role !== 'admin') {
            return back()->with('error', 'Profil anggota tidak ditemukan.');
        }

        $isBorrowed = false;
        if ($member) {
            $isBorrowed = \App\Models\Borrowing::where('member_id', $member->id)
                ->where('book_id', $book->id)
                ->where('status', 'borrowed')
                ->exists();
        }

        if (!$isBorrowed && auth()->user()->role !== 'admin') {
            return redirect()->route('member.dashboard')->with('error', 'Anda harus meminjam buku ini terlebih dahulu untuk membacanya.');
        }

        return view('books.read', compact('book'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'image_url' => 'nullable|url|max:255',
            'published_year' => 'required|integer',
            'stock' => 'required|integer|min:0',
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'image_url' => 'nullable|url|max:255',
            'published_year' => 'required|integer',
            'stock' => 'required|integer|min:0',
        ]);

        $book->update($request->all());

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->borrowings()->where('status', 'borrowed')->exists()) {
            return redirect()->route('books.index')->with('error', 'Buku tidak dapat dihapus karena sedang dipinjam.');
        }

        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
