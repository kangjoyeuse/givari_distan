<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $fillable = ['title','file_path','description','published_at','meta'];

    protected $casts = [
        'published_at' => 'datetime',
        'meta' => 'array',
    ];
}
