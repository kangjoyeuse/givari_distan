<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = ['menu_id','parent_id','title','url','target','order'];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
