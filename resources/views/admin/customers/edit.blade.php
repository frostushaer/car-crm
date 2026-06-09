@extends('layout.layout')

@php
    $title = 'Edit Customer';
    $subTitle = 'Update customer details';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header">
        <h5 class="card-title mb-0">Customer Details</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('customers.update', $customer) }}">
            @csrf
            @method('PUT')
            
            <h6 class="mb-3 text-primary-light">Personal Details</h6>
            <div class="row">
                <div class="col-sm-6 mb-20">
                    <label for="first_name" class="form-label fw-semibold text-primary-light text-sm mb-8">First Name <span class="text-danger-600">*</span></label>
                    <input type="text" name="first_name" id="first_name" class="form-control radius-8 @error('first_name') is-invalid @enderror" value="{{ old('first_name', $customer->first_name) }}" required>
                    @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-sm-6 mb-20">
                    <label for="last_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Last Name <span class="text-danger-600">*</span></label>
                    <input type="text" name="last_name" id="last_name" class="form-control radius-8 @error('last_name') is-invalid @enderror" value="{{ old('last_name', $customer->last_name) }}" required>
                    @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-4">
            <h6 class="mb-3 text-primary-light">Contact Details</h6>
            <div class="row">
                <div class="col-sm-6 mb-20">
                    <label for="mobile_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Mobile Number <span class="text-danger-600">*</span></label>
                    <input type="text" name="mobile_number" id="mobile_number" class="form-control radius-8 @error('mobile_number') is-invalid @enderror" value="{{ old('mobile_number', $customer->mobile_number) }}" required>
                    @error('mobile_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-sm-6 mb-20">
                    <label for="email" class="form-label fw-semibold text-primary-light text-sm mb-8">Email</label>
                    <input type="email" name="email" id="email" class="form-control radius-8 @error('email') is-invalid @enderror" value="{{ old('email', $customer->email) }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-4">
            <h6 class="mb-3 text-primary-light">Licence Details</h6>
            <div class="row">
                <div class="col-sm-6 mb-20">
                    <label for="driving_licence_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Licence Number <span class="text-danger-600">*</span></label>
                    <input type="text" name="driving_licence_number" id="driving_licence_number" class="form-control radius-8 @error('driving_licence_number') is-invalid @enderror" value="{{ old('driving_licence_number', $customer->driving_licence_number) }}" required>
                    @error('driving_licence_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-sm-6 mb-20">
                    <label for="driving_licence_country" class="form-label fw-semibold text-primary-light text-sm mb-8">Licence Country</label>
                    <input type="text" name="driving_licence_country" id="driving_licence_country" class="form-control radius-8 @error('driving_licence_country') is-invalid @enderror" value="{{ old('driving_licence_country', $customer->driving_licence_country) }}">
                    @error('driving_licence_country') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-4">
            <h6 class="mb-3 text-primary-light">Address Details</h6>
            <div class="row">
                <div class="col-sm-12 mb-20">
                    <label for="address_line_1" class="form-label fw-semibold text-primary-light text-sm mb-8">Address Line 1</label>
                    <input type="text" name="address_line_1" id="address_line_1" class="form-control radius-8 @error('address_line_1') is-invalid @enderror" value="{{ old('address_line_1', $customer->address_line_1) }}">
                    @error('address_line_1') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-sm-12 mb-20">
                    <label for="address_line_2" class="form-label fw-semibold text-primary-light text-sm mb-8">Address Line 2</label>
                    <input type="text" name="address_line_2" id="address_line_2" class="form-control radius-8 @error('address_line_2') is-invalid @enderror" value="{{ old('address_line_2', $customer->address_line_2) }}">
                    @error('address_line_2') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-4 mb-20">
                    <label for="city" class="form-label fw-semibold text-primary-light text-sm mb-8">City</label>
                    <input type="text" name="city" id="city" class="form-control radius-8 @error('city') is-invalid @enderror" value="{{ old('city', $customer->city) }}">
                    @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-4 mb-20">
                    <label for="state" class="form-label fw-semibold text-primary-light text-sm mb-8">State</label>
                    <input type="text" name="state" id="state" class="form-control radius-8 @error('state') is-invalid @enderror" value="{{ old('state', $customer->state) }}">
                    @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-sm-4 mb-20">
                    <label for="postcode" class="form-label fw-semibold text-primary-light text-sm mb-8">Postcode</label>
                    <input type="text" name="postcode" id="postcode" class="form-control radius-8 @error('postcode') is-invalid @enderror" value="{{ old('postcode', $customer->postcode) }}">
                    @error('postcode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <hr class="my-4">
            <h6 class="mb-3 text-primary-light">System & Notes</h6>
            <div class="row">
                @if(auth()->user()->role === 'Admin')
                <div class="col-sm-6 mb-20">
                    <label for="branch_id" class="form-label fw-semibold text-primary-light text-sm mb-8">Assigned Branch</label>
                    <select name="branch_id" id="branch_id" class="form-select radius-8 @error('branch_id') is-invalid @enderror">
                        <option value="">No Branch (Global)</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id', $customer->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                @endif
                
                <div class="col-sm-12 mb-20">
                    <label for="notes" class="form-label fw-semibold text-primary-light text-sm mb-8">Internal Notes</label>
                    <textarea name="notes" id="notes" class="form-control radius-8 @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $customer->notes) }}</textarea>
                    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-4">
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary px-4 py-2 radius-8">Cancel</a>
                <button type="submit" class="btn btn-primary border border-primary-600 px-4 py-2 radius-8">Update Customer</button>
            </div>
        </form>
    </div>
</div>
@endsection
