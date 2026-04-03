<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\HasMany;


#[Fillable(['first_name', 'last_name'])]
class Author extends Model
{
    // One-to-Many
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
