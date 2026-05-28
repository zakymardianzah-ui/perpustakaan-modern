<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = ['book_id', 'member_id', 'borrow_date', 'due_date', 'return_date', 'status', 'fine_amount'];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    public function calculateFine()
    {
        $finePerDay = 1000; // Denda per hari (Rp 1.000)
        $endDate = $this->return_date ?: now();
        
        // Ensure both are carbon objects
        $due = \Carbon\Carbon::parse($this->due_date);
        $end = \Carbon\Carbon::parse($endDate);

        if ($end->gt($due)) {
            $daysLate = (int) $end->diffInDays($due);
            return $daysLate * $finePerDay;
        }

        return 0;
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
