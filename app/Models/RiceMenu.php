<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiceMenu extends Model
{
    
    protected $table = 'rice_menus';
    protected $fillable = ['name', 'price', 'stock', 'description'];

    public function order() {
        return $this->hasMany(order::class);
    }
}
