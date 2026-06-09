@extends('layout.layout')

@section('title', 'New Vehicle Assignment')

@section('content')
<div class="mb-4">
    <a href="{{ route('assignments.index') }}" class="text-decoration-none">← Back to Assignments</a>
    <h1 class="h3 mt-2">New Vehicle Assignment</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('assignments.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="booking_id" class="form-label">Select Eligible Booking</label>
                        <select class="form-select @error('booking_id') is-invalid @enderror" id="booking_id" name="booking_id" required>
                            <option value="">Choose a booking...</option>
                            @foreach($bookings as $booking)
                                <option value="{{ $booking->id }}" {{ old('booking_id') == $booking->id ? 'selected' : '' }}>
                                    #{{ $booking->id }} - {{ $booking->customer->first_name }} {{ $booking->customer->last_name }} 
                                    ({{ $booking->start_time->format('M d') }} to {{ $booking->end_time->format('M d') }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text text-success">
                            <i class="bi bi-info-circle"></i> Only bookings with verified documents and approved agreements are shown.
                        </div>
                        @error('booking_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="vehicle_id" class="form-label">Select Vehicle</label>
                        <select class="form-select @error('vehicle_id') is-invalid @enderror" id="vehicle_id" name="vehicle_id" required>
                            <option value="">Choose a vehicle...</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->registration_number }} - {{ $vehicle->make }} {{ $vehicle->model }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_id')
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
                        <button type="submit" class="btn btn-primary">Assign Vehicle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
