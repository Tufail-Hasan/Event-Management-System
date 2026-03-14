<?php

namespace App\Http\Controllers;

use App\Models\TicketBooking;
use App\Models\Event;
use Illuminate\Http\Request;

class TicketBookingController extends Controller
{
    public function index()
    {
        $bookings = TicketBooking::with('event')->latest()->get();
        return view('ticket_bookings.index', compact('bookings'));
    }

    public function create()
    {
        $events = Event::all();
        return view('ticket_bookings.create', compact('events'));
    }

    public function store(Request $request)
    {
        TicketBooking::create($request->all());

        return redirect()->route('ticketbookings.index')
            ->with('success', 'Booking created successfully');
    }

    public function edit(TicketBooking $ticketbooking)
    {
        $events = Event::all();
        return view('ticket_bookings.edit', [
        'ticket_booking' => $ticketbooking, // 🔥 rename here
        'events' => $events
    ]);
    }

    public function update(Request $request,
        TicketBooking $ticketbooking)
    {
        $ticketbooking->update($request->all());

        return redirect()->route('ticketbookings.index')
            ->with('success', 'Booking updated successfully');
    }

    public function destroy(TicketBooking $ticketbooking)
    {
        $ticketbooking->delete();

        return redirect()->route('ticketbookings.index')
            ->with('success', 'Booking deleted successfully');
    }
}
