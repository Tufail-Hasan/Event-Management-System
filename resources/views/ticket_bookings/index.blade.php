@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Ticket Bookings</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('ticketbookings.create') }}" class="btn btn-primary mb-3">Add Booking</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Event</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Tickets</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->event->title ?? 'N/A' }}</td>
                <td>{{ $booking->customer_name }}</td>
                <td>{{ $booking->email }}</td>
                <td>{{ $booking->phone }}</td>
                <td>{{ $booking->tickets }}</td>
                <td>${{ $booking->total_price }}</td>
                <td>{{ $booking->status }}</td>
                <td>
                    <a href="{{ route('ticketbookings.edit', $booking->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('ticketbookings.destroy', $booking->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
