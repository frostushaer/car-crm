@extends('layout.layout')

@php
    $title = 'Edit Vehicle';
    $subTitle = 'Update vehicle details';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header">
        <h5 class="card-title mb-0">Vehicle Details</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('vehicles.update', $vehicle) }}">
            @csrf
            @method('PUT')
            
            <h6 class="mb-3 text-primary-light">Core Information</h6>
            <div class="row">
                <div class="col-sm-6 mb-20">
                    <label for="registration_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Registration Number <span class="text-danger-600">*</span></label>
                    <input type="text" name="registration_number" id="registration_number" class="form-control radius-8 @error('registration_number') is-invalid @enderror" value="{{ old('registration_number', $vehicle->registration_number) }}" required>
                    @error('registration_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-sm-6 mb-20">
                    <label for="category" class="form-label fw-semibold text-primary-light text-sm mb-8">Category <span class="text-danger-600">*</span></label>
                    <select name="category" id="category" class="form-select radius-8 @error('category') is-invalid @enderror" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $vehicle->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-4 mb-20">
                    <label for="make" class="form-label fw-semibold text-primary-light text-sm mb-8">Make</label>
                    <input type="text" name="make" id="make" class="form-control radius-8 @error('make') is-invalid @enderror" value="{{ old('make', $vehicle->make) }}">
                    @error('make') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-4 mb-20">
                    <label for="model" class="form-label fw-semibold text-primary-light text-sm mb-8">Model</label>
                    <input type="text" name="model" id="model" class="form-control radius-8 @error('model') is-invalid @enderror" value="{{ old('model', $vehicle->model) }}">
                    @error('model') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-4 mb-20">
                    <label for="year" class="form-label fw-semibold text-primary-light text-sm mb-8">Year</label>
                    <input type="number" name="year" id="year" class="form-control radius-8 @error('year') is-invalid @enderror" value="{{ old('year', $vehicle->year) }}">
                    @error('year') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-4">
            <h6 class="mb-3 text-primary-light">Specifications</h6>
            <div class="row">
                <div class="col-sm-3 mb-20">
                    <label for="transmission" class="form-label fw-semibold text-primary-light text-sm mb-8">Transmission</label>
                    <input type="text" name="transmission" id="transmission" class="form-control radius-8 @error('transmission') is-invalid @enderror" value="{{ old('transmission', $vehicle->transmission) }}" placeholder="e.g. Automatic">
                    @error('transmission') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-sm-3 mb-20">
                    <label for="fuel_type" class="form-label fw-semibold text-primary-light text-sm mb-8">Fuel Type</label>
                    <input type="text" name="fuel_type" id="fuel_type" class="form-control radius-8 @error('fuel_type') is-invalid @enderror" value="{{ old('fuel_type', $vehicle->fuel_type) }}" placeholder="e.g. Petrol">
                    @error('fuel_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-3 mb-20">
                    <label for="seats" class="form-label fw-semibold text-primary-light text-sm mb-8">Seats</label>
                    <input type="number" name="seats" id="seats" class="form-control radius-8 @error('seats') is-invalid @enderror" value="{{ old('seats', $vehicle->seats) }}" placeholder="e.g. 5">
                    @error('seats') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-3 mb-20">
                    <label for="color" class="form-label fw-semibold text-primary-light text-sm mb-8">Color</label>
                    <input type="text" name="color" id="color" class="form-control radius-8 @error('color') is-invalid @enderror" value="{{ old('color', $vehicle->color) }}">
                    @error('color') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                            <option value="{{ $stat }}" {{ old('status', $vehicle->status) == $stat ? 'selected' : '' }}>{{ $stat }}</option>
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
                            <option value="{{ $branch->id }}" {{ old('branch_id', $vehicle->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                @endif
                
                <div class="col-sm-12 mb-20">
                    <label for="notes" class="form-label fw-semibold text-primary-light text-sm mb-8">Internal Notes</label>
                    <textarea name="notes" id="notes" class="form-control radius-8 @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $vehicle->notes) }}</textarea>
                    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-4">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary px-4 py-2 radius-8">Cancel</a>
                <button type="submit" class="btn btn-primary border border-primary-600 px-4 py-2 radius-8">Update Vehicle</button>
            </div>
        </form>
    </div>
</div>
@endsection
