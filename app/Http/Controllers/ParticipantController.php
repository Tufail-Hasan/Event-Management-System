<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Event;
use App\Models\TicketBooking;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index()
    {
        $participants = Participant::with('event')
                            ->latest()
                            ->get();

        return view('participants.index',
                    compact('participants'));
    }

    public function create()
    {
        $events = Event::all();
        $bookings = TicketBooking::all();

        return view('participants.create',
            compact('events','bookings'));
    }

    public function store(Request $request)
    {
        Participant::create($request->all());

        return redirect()->route('participants.index')
            ->with('success','Participant added successfully');
    }

    public function edit(Participant $participant)
    {
        $events = Event::all();
        $bookings = TicketBooking::all();

        return view('participants.edit',
            compact('participant','events','bookings'));
    }

    public function update(Request $request,
        Participant $participant)
    {
        $participant->update($request->all());

        return redirect()->route('participants.index')
            ->with('success','Participant updated successfully');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success','Participant deleted successfully');
    }
}
