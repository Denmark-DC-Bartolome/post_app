<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['author_id', 'title'])]
class Book extends Model
{
    // One-to-One
    public function isbn(): HasOne
    {
        return $this->hasOne(Isbn::class);
    }
    // One-to-Many (inverse)
    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }
    // Many-to-Many
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }
}
