<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookshelf extends Model
{
    protected $table = 'bookshelves';

    protected $fillable = [
        'code',
        'name'
    ];

    public function book(){
        return $this->hasMany(Book::class, 'bookshelve_id', 'id');
    }
}