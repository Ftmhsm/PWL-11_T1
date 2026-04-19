<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $table = 'loans';

    protected $fillable = [
        'user_npm',
        'loan_at',
        'return_at'
    ];

    //relasi
    public function user(){
        return $this->belongsTo(User::class, 'user_npm', 'npm');
    }

    public function detail(){
        return $this->hasMany(Loan_detail::class, ' loan_id', 'id');
    }
}