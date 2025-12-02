<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'food_id',
        'quantity',
    ];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    public function food()
    {
        return $this->belongsTo(Food::class, 'food_id');
    }
}
