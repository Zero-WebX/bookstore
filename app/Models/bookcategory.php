<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class bookcategory extends Model
{
    use HasFactory;
   protected $table = 'bookcategory'; // 👈Запомню навсегда что только во множественном числе
     protected $fillable = [
        'id',
        'categoryname'


    ];
}
