<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'author_id',
        'title',
        'isbn',
        'publisher',
        'edition',
        'language',
        'price',
        'quantity',
        'available_quantity',
        'rack_no',
        'cover_image',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
    public function borrows()
{
    return $this->hasMany(Borrow::class);
}
}