@extends('layout.layout')

@section('title', 'Create Agreement')

@section('content')
<div class="mb-4">
    <a href="{{ route('agreements.index') }}" class="text-decoration-none">← Back to Agreements</a>
    <h1 class="h3 mt-2">Create Agreement</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('agreements.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="booking_id" class="form-label">Select Booking</label>
                        <select class="form-select @error('booking_id') is-invalid @enderror" id="booking_id" name="booking_id" required>
                            <option value="">Choose a booking...</option>
                            @foreach($bookings as $booking)
                                <option value="{{ $booking->id }}" {{ old('booking_id') == $booking->id ? 'selected' : '' }}>
                                    Booking #{{ $booking->id }} - {{ $booking->customer->first_name }} {{ $booking->customer->last_name }} 
                                    ({{ $booking->start_time->format('M d') }} to {{ $booking->end_time->format('M d') }})
                                </option>
                            @endforeach
                        </select>
                        @error('booking_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (Optional)</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Create Pending Agreement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
