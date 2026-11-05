<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'room_title',
        'name',
        'email',
        'phone',
        'start_date',
        'end_date',
        'price_per_night',
        'total_price',
    ];

    public function room(){
    return $this->hasOne('App\Models\Room', 'id', 'room_id');
}
}

