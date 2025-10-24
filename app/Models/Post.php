<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Match your actual database columns
    protected $fillable = [
        'title',
        'content',
        'author', // optional, but you have it in your table
    ];
}
