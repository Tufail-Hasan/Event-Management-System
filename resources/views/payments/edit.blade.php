@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Edit Payment</h3>

    <form action="{{ route('payments.update',$payment->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Booking</label>
            <select name="booking_id" class="form-control">
                @foreach($bookings as $b)
                    <option value="{{ $b->id }}"
                    {{ $payment->booking_id == $b->id ? 'selected' : '' }}>
                        Booking #{{ $b->id }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Amount</label>
            <input type="number"
                name="amount"
                value="{{ $payment->amount }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Payment Method</label>
            <select name="payment_method"
                class="form-control">
                <option {{ $payment->payment_method=='Cash'?'selected':'' }}>Cash</option>
                <option {{ $payment->payment_method=='Card'?'selected':'' }}>Card</option>
                <option {{ $payment->payment_method=='bKash'?'selected':'' }}>bKash</option>
                <option {{ $payment->payment_method=='Nagad'?'selected':'' }}>Nagad</option>
                <option {{ $payment->payment_method=='Rocket'?'selected':'' }}>Rocket</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Transaction ID</label>
            <input type="text"
                name="transaction_id"
                value="{{ $payment->transaction_id }}"
                class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option {{ $payment->status=='Pending'?'selected':'' }}>Pending</option>
                <option {{ $payment->status=='Paid'?'selected':'' }}>Paid</option>
                <option {{ $payment->status=='Failed'?'selected':'' }}>Failed</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Payment Date</label>
            <input type="datetime-local"
                name="payment_date"
                value="{{ date('Y-m-d\TH:i',
                strtotime($payment->payment_date)) }}"
                class="form-control">
        </div>

        <button class="btn btn-primary">
            Update Payment
        </button>

    </form>
</div>

@endsection
