<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\TicketBooking;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking')
                    ->latest()
                    ->get();

        return view('payments.index',
                    compact('payments'));
    }

    public function create()
    {
        $bookings = TicketBooking::all();

        return view('payments.create',
                    compact('bookings'));
    }

    public function store(Request $request)
    {
        Payment::create($request->all());

        return redirect()->route('payments.index')
            ->with('success','Payment added successfully');
    }

    public function edit(Payment $payment)
    {
        $bookings = TicketBooking::all();

        return view('payments.edit',
            compact('payment','bookings'));
    }

    public function update(Request $request,
        Payment $payment)
    {
        $payment->update($request->all());

        return redirect()->route('payments.index')
            ->with('success','Payment updated successfully');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success','Payment deleted successfully');
    }
}
