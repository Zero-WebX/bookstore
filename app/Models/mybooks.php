<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mybooks extends Model
{
    use HasFactory;
    protected $fillable = [
        'userid',
        'bookid'


    ];
}
