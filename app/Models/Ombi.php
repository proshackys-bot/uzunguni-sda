<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ombi extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'prayer_request', 'is_answered'];
    protected $casts = ['is_answered' => 'boolean'];
}