<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // $fillable berfungsi untuk menentukan kolom mana saja yang boleh diisi ketika melakukan create atau update data
    protected $fillable = [
        'title',
        'author',
        'year',
        'publisher',
        'description'
    ];
}
