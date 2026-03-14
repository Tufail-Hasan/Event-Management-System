@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Add Participant</h3>

    <form action="{{ route('participants.store') }}"
          method="POST">
        @csrf

        <div class="mb-3">
            <label>Select Event</label>
            <select name="event_id" class="form-control">
                @foreach($events as $event)
                    <option value="{{ $event->id }}">
                        {{ $event->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option>Registered</option>
                <option>Checked In</option>
                <option>Cancelled</option>
            </select>
        </div>

        <button class="btn btn-success">
            Save Participant
        </button>

    </form>
</div>

@endsection
