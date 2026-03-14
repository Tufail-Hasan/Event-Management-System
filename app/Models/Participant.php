<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $fillable = [
        'event_id',
        'ticket_booking_id',
        'name',
        'email',
        'phone',
        'status'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function booking()
    {
        return $this->belongsTo(TicketBooking::class,
                                'ticket_booking_id');
    }
}
