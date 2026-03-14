@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Ticket Booking</h1>

    <form action="{{ route('ticketbookings.update', $ticket_booking->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="event_id" class="form-label">Event</label>
            <select name="event_id" id="event_id" class="form-control" required>
                <option value="">-- Select Event --</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}" {{ $ticket_booking->event_id == $event->id ? 'selected' : '' }}>
                        {{ $event->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="customer_name" class="form-label">Customer Name</label>
            <input type="text" name="customer_name" id="customer_name" class="form-control" value="{{ $ticket_booking->customer_name }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ $ticket_booking->email }}" required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ $ticket_booking->phone }}" required>
        </div>

        <div class="mb-3">
            <label for="tickets" class="form-label">Tickets</label>
            <input type="number" name="tickets" id="tickets" class="form-control" value="{{ $ticket_booking->tickets }}" required>
        </div>

        <div class="mb-3">
            <label for="total_price" class="form-label">Total Price</label>
            <input type="number" name="total_price" id="total_price" class="form-control" value="{{ $ticket_booking->total_price }}" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control" required>
                <option value="Confirmed" {{ $ticket_booking->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="Pending" {{ $ticket_booking->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Cancelled" {{ $ticket_booking->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update Booking</button>
        <a href="{{ route('ticketbookings.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
