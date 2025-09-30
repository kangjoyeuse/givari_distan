<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = ['title','image_path','url','order','is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
