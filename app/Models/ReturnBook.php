<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnBook extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'loan_detail_id',
        'charge',
        'amount'
    ];

    public function return(){
        return $this->belongsTo(Loan_detail::class, 'loan_detail_id','id');
    }
}