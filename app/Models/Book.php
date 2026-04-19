<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'title',
        'author',
        'year',
        'publisher',
        'city',
        'cover',
        'bookshelve_id',
        'category_id'
    ];

    //relasi
    public function bookshelf(){
        return $this->belongsTo(Bookshelf::class, 'bookshelve_id', 'id');
    }

    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function detail(){
        return $this->hasMany(Loan_detail::class, 'book_id', 'id');
    }
}