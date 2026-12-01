<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'biography',
        'description',
        'lifespan',
        'image_url',
    ];

    /**
     * Get the songs written by this author.
     */
    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }
}
