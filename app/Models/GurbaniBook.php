<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GurbaniBook extends Model
{
    protected $table = 'gurbani_books';

    protected $fillable = ['book_title', 'language_name', 'borrowed_on', 'borrower', 'returned', 'shelf_code', 'note'];

    protected $casts = ['borrowed_on' => 'date', 'returned' => 'boolean'];
}
