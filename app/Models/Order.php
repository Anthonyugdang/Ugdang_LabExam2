<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['rice_menu_id', 'quantity', 'total_amount'];

    public function RiceMenu(){
        return $this->belongsTo(RiceMenu::class, 'rice_menu_id');
    }
    public function payment(){
        return $this->hasOne(Payment::class);
    }
}
