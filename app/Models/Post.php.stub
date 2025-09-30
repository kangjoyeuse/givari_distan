<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title','slug','excerpt','content','type','status','published_at','author_id','cover_id','meta','views'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'meta' => 'array',
    ];
}
