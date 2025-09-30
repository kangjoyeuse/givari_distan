<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MediaItem extends Model
{
    use HasFactory;

    protected $fillable = ['title','type','url','file_path','caption','published_at','meta'];

    protected $casts = [
        'published_at' => 'datetime',
        'meta' => 'array',
    ];
}
