<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'total_returned' => Borrowing::where('status', 'returned')->count(),
        ];

        $recent_borrowings = Borrowing::with(['book', 'member'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_borrowings'));
    }

    public function member(Request $request)
    {
        $search = $request->input('search');
        
        $booksQuery = Book::latest();
        
        if ($search) {
            $booksQuery->where(function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $books = $booksQuery->take(8)->get();
        $my_borrowings = Borrowing::with('book')
            ->where('member_id', function($query) {
                $query->select('id')
                    ->from('members')
                    ->where('email', auth()->user()->email)
                    ->limit(1);
            })
            ->where('status', 'borrowed')
            ->get();

        $stats = [
            'available_books' => Book::where('stock', '>', 0)->count(),
            'my_active_loans' => $my_borrowings->count(),
        ];

        return view('member.dashboard', compact('books', 'stats', 'my_borrowings'));
    }
}
