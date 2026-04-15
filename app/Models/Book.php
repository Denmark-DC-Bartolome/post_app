<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Book extends Model
{
    protected $fillable = ['title', 'author_id', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function author() : BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function categories() : BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function isbn() : HasOne
    {
        return $this->hasOne(Isbn::class);
    }
}