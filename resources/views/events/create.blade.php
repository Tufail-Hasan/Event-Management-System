@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Add New Event</h3>

    <form action="{{ route('events.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location"
                class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Event Date</label>
            <input type="datetime-local"
                name="event_date"
                class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Capacity</label>
            <input type="number" name="capacity"
                class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status"
                class="form-control">
                <option>Upcoming</option>
                <option>Ongoing</option>
                <option>Completed</option>
            </select>
        </div>

        <button class="btn btn-success">
            Save Event
        </button>

    </form>
</div>

@endsection
