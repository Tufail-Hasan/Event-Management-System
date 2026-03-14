@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>Payments</h3>

        <a href="{{ route('payments.create') }}"
           class="btn btn-primary">
           Add Payment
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
                <th>Booking</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Transaction ID</th>
                <th>Status</th>
                <th>Date</th>
                <th width="170">Action</th>
            </tr>
        </thead>

        <tbody>
        @foreach($payments as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>#{{ $p->booking_id }}</td>
                <td>${{ $p->amount }}</td>
                <td>{{ $p->payment_method }}</td>
                <td>{{ $p->transaction_id }}</td>
                <td>{{ $p->status }}</td>
                <td>{{ $p->payment_date }}</td>

                <td>
                    <a href="{{ route('payments.edit',$p->id) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('payments.destroy',$p->id) }}"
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
