<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tangazo extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'image', 'expiry_date'];
    protected $casts = ['expiry_date' => 'date'];
}