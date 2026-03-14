<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketBooking extends Model
{
    protected $fillable = [
        'event_id',
        'customer_name',
        'email',
        'phone',
        'tickets',
        'total_price',
        'status'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
