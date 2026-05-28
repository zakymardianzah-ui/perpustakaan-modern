<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function directBorrow(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'duration' => 'required|integer|min:1|max:30', // Member bisa tentukan durasi (1-30 hari)
        ]);

        $member = Member::where('email', auth()->user()->email)->first();

        if (!$member) {
            return back()->with('error', 'Profil anggota Anda tidak ditemukan. Silakan hubungi admin.');
        }

        $book = Book::findOrFail($request->book_id);
        if ($book->stock <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        // Check if already borrowed
        $existing = Borrowing::where('member_id', $member->id)
            ->where('book_id', $book->id)
            ->where('status', 'borrowed')
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah meminjam buku ini dan belum dikembalikan.');
        }

        $book->decrement('stock');

        Borrowing::create([
            'book_id' => $request->book_id,
            'member_id' => $member->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays((int) $request->duration),
            'status' => 'borrowed',
        ]);

        return back()->with('success', 'Buku berhasil dipinjam! Batas pengembalian: ' . now()->addDays((int) $request->duration)->format('d M Y'));
    }

    public function index()
    {
        $borrowings = Borrowing::with(['book', 'member'])->get();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books = Book::where('stock', '>', 0)->get();
        $members = Member::all();
        return view('borrowings.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'duration' => 'required|integer|min:1',
        ]);

        $book = Book::findOrFail($request->book_id);
        if ($book->stock <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        $book->decrement('stock');

        Borrowing::create([
            'book_id' => $request->book_id,
            'member_id' => $request->member_id,
            'borrow_date' => $request->borrow_date,
            'due_date' => \Carbon\Carbon::parse($request->borrow_date)->addDays((int) $request->duration),
            'status' => 'borrowed',
        ]);

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function returnBook(Request $request, Borrowing $borrowing)
    {
        // Authorization: Admin can return any, Member can only return theirs
        if (auth()->user()->role !== 'admin') {
            $member = Member::where('email', auth()->user()->email)->first();
            if (!$member || $borrowing->member_id !== $member->id) {
                return back()->with('error', 'Anda tidak memiliki akses untuk mengembalikan buku ini.');
            }
        }

        if ($borrowing->status === 'returned') {
            return back()->with('error', 'Buku sudah dikembalikan sebelumnya.');
        }

        $borrowing->return_date = now();
        $borrowing->status = 'returned';
        $borrowing->fine_amount = $borrowing->calculateFine();
        $borrowing->save();

        $borrowing->book->increment('stock');

        $message = 'Buku berhasil dikembalikan.';
        if ($borrowing->fine_amount > 0) {
            $message .= ' Anda dikenakan denda sebesar Rp ' . number_format($borrowing->fine_amount, 0, ',', '.');
        }

        return redirect()->route('borrowings.index')->with('success', $message);
    }

    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status === 'borrowed') {
             $borrowing->book->increment('stock');
        }
        $borrowing->delete();
        return redirect()->route('borrowings.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
