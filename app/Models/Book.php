<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title', 'author', 'isbn', 'image_url', 'published_year', 'stock', 'content', 'file_path'];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
