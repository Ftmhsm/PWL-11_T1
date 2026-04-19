<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan_detail extends Model
{
    protected $table = 'loan_detail';

    protected $fillable = [
        'loan_id',
        'book_id',
        'is_return'
    ];

    //relasi
    public function loan(){
        return $this->belongsTo(Loan::class, 'loan_id' , 'id');
    }

    public function book(){
        return $this->belongsTo(Book::class, 'book_id', 'id');
    }

    public function return(){
        return $this->hasMany(ReturnBook::class, 'loan_detail_id', 'id');
    }
}