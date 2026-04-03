<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['book_id', 'isbn_number'])]
class Isbn extends Model
{
    // One-to-One inverse
    public function book():BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
