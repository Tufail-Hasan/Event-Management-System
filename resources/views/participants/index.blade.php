@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>Participants</h3>

        <a href="{{ route('participants.create') }}"
           class="btn btn-primary">
           Add Participant
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Event</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th width="170">Action</th>
            </tr>
        </thead>

        <tbody>
        @foreach($participants as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->event->title }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->phone }}</td>
                <td>{{ $p->status }}</td>

                <td>
                    <a href="{{ route('participants.edit',$p->id) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('participants.destroy',$p->id) }}"
                          method="POST"
                          style="display:inline">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>

    </table>

</div>

@endsection
