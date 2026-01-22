<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GYM extends Model
{
    /** @use HasFactory<\Database\Factories\GYMFactory> */
    use HasFactory;
    protected $fillable = ['title', 'description','price','fontawesome'];
}

