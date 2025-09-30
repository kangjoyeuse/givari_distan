<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','name','email','phone','subject','message','status','responded_at','response','meta'
    ];

    protected $casts = [
        'responded_at' => 'datetime',
        'meta' => 'array',
    ];
}
