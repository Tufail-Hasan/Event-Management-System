@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Edit Event</h3>

    <form action="{{ route('events.update',$event->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text"
                   name="title"
                   value="{{ $event->title }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                class="form-control">
                {{ $event->description }}
            </textarea>
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text"
                name="location"
                value="{{ $event->location }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Event Date</label>
            <input type="datetime-local"
                name="event_date"
                value="{{ date('Y-m-d\TH:i', strtotime($event->event_date)) }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number"
                name="price"
                value="{{ $event->price }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Capacity</label>
            <input type="number"
                name="capacity"
                value="{{ $event->capacity }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option {{ $event->status=='Upcoming'?'selected':'' }}>Upcoming</option>
                <option {{ $event->status=='Ongoing'?'selected':'' }}>Ongoing</option>
                <option {{ $event->status=='Completed'?'selected':'' }}>Completed</option>
            </select>
        </div>

        <button class="btn btn-primary">
            Update Event
        </button>

    </form>
</div>

@endsection
