@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Edit Participant</h3>

    <form action="{{ route('participants.update',
            $participant->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Event</label>
            <select name="event_id" class="form-control">
                @foreach($events as $event)
                    <option value="{{ $event->id }}"
                    {{ $participant->event_id == $event->id ? 'selected' : '' }}>
                        {{ $event->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Name</label>
            <input type="text"
                name="name"
                value="{{ $participant->name }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email"
                name="email"
                value="{{ $participant->email }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text"
                name="phone"
                value="{{ $participant->phone }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option {{ $participant->status=='Registered'?'selected':'' }}>Registered</option>
                <option {{ $participant->status=='Checked In'?'selected':'' }}>Checked In</option>
                <option {{ $participant->status=='Cancelled'?'selected':'' }}>Cancelled</option>
            </select>
        </div>

        <button class="btn btn-primary">
            Update Participant
        </button>

    </form>
</div>

@endsection
