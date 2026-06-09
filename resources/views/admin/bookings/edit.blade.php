@extends('layout.layout')

@php
    $title = 'Edit Booking';
    $subTitle = 'Update booking details';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header">
        <h5 class="card-title mb-0">Booking Details</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('bookings.update', $booking) }}">
            @csrf
            @method('PUT')
            
            <h6 class="mb-3 text-primary-light">Core Selection</h6>
            <div class="row">
                <div class="col-sm-6 mb-20">
                    <label for="customer_id" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer <span class="text-danger-600">*</span></label>
                    <select name="customer_id" id="customer_id" class="form-select radius-8 @error('customer_id') is-invalid @enderror" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $booking->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->first_name }} {{ $customer->last_name }} ({{ $customer->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-sm-6 mb-20">
                    <label for="vehicle_id" class="form-label fw-semibold text-primary-light text-sm mb-8">Vehicle <span class="text-danger-600">*</span></label>
                    <select name="vehicle_id" id="vehicle_id" class="form-select radius-8 @error('vehicle_id') is-invalid @enderror" required>
                        <option value="">Select Vehicle</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $booking->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->registration_number }} - {{ collect([$vehicle->make, $vehicle->model])->filter()->join(' ') }} ({{ $vehicle->category }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-4">
            <h6 class="mb-3 text-primary-light">Schedule & Locations</h6>
            <div class="row">
                <div class="col-sm-6 mb-20">
                    <label for="pickup_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Pickup Date & Time <span class="text-danger-600">*</span></label>
                    <input type="datetime-local" name="pickup_date" id="pickup_date" class="form-control radius-8 @error('pickup_date') is-invalid @enderror" value="{{ old('pickup_date', $booking->pickup_date->format('Y-m-d\TH:i')) }}" required>
                    @error('pickup_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-sm-6 mb-20">
                    <label for="return_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Return Date & Time <span class="text-danger-600">*</span></label>
                    <input type="datetime-local" name="return_date" id="return_date" class="form-control radius-8 @error('return_date') is-invalid @enderror" value="{{ old('return_date', $booking->return_date->format('Y-m-d\TH:i')) }}" required>
                    @error('return_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-6 mb-20">
                    <label for="pickup_location" class="form-label fw-semibold text-primary-light text-sm mb-8">Pickup Location</label>
                    <input type="text" name="pickup_location" id="pickup_location" class="form-control radius-8 @error('pickup_location') is-invalid @enderror" value="{{ old('pickup_location', $booking->pickup_location) }}" placeholder="Branch office or specific address">
                    @error('pickup_location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-6 mb-20">
                    <label for="return_location" class="form-label fw-semibold text-primary-light text-sm mb-8">Return Location</label>
                    <input type="text" name="return_location" id="return_location" class="form-control radius-8 @error('return_location') is-invalid @enderror" value="{{ old('return_location', $booking->return_location) }}" placeholder="Branch office or specific address">
                    @error('return_location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-4">
            <h6 class="mb-3 text-primary-light">System & Management</h6>
            <div class="row">
                <div class="col-sm-6 mb-20">
                    <label for="status" class="form-label fw-semibold text-primary-light text-sm mb-8">Status <span class="text-danger-600">*</span></label>
                    <select name="status" id="status" class="form-select radius-8 @error('status') is-invalid @enderror" required>
                        <option value="">Select Status</option>
                        @foreach($statuses as $stat)
                            <option value="{{ $stat }}" {{ old('status', $booking->status) == $stat ? 'selected' : '' }}>{{ $stat }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                @if(auth()->user()->role === 'Admin')
                <div class="col-sm-6 mb-20">
                    <label for="branch_id" class="form-label fw-semibold text-primary-light text-sm mb-8">Assigned Branch <span class="text-danger-600">*</span></label>
                    <select name="branch_id" id="branch_id" class="form-select radius-8 @error('branch_id') is-invalid @enderror" required>
                        <option value="">Select Branch</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id', $booking->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                @endif
                
                <div class="col-sm-12 mb-20">
                    <label for="notes" class="form-label fw-semibold text-primary-light text-sm mb-8">Internal Notes</label>
                    <textarea name="notes" id="notes" class="form-control radius-8 @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $booking->notes) }}</textarea>
                    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-4">
                <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary px-4 py-2 radius-8">Cancel</a>
                <button type="submit" class="btn btn-primary border border-primary-600 px-4 py-2 radius-8">Update Booking</button>
            </div>
        </form>
    </div>
</div>
@endsection
