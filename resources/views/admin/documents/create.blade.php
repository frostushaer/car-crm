@extends('layout.layout')

@php
    $title = 'Upload Document';
    $subTitle = 'Add Customer Document';
@endphp

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Upload Customer Document</h5>
    </div>
    <div class="card-body">
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <!-- Customer Selection -->
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="customer_id">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                        <option value="">Select a Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->full_name }} ({{ $customer->mobile_number }})
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Booking Selection (Optional) -->
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="booking_id">Booking (Optional)</label>
                    <select name="booking_id" id="booking_id" class="form-select @error('booking_id') is-invalid @enderror">
                        <option value="">None</option>
                        @foreach($bookings as $booking)
                            <option value="{{ $booking->id }}" {{ old('booking_id') == $booking->id ? 'selected' : '' }}>
                                Booking #{{ $booking->id }} - {{ $booking->customer->full_name }} ({{ $booking->pickup_date->format('M d') }} to {{ $booking->return_date->format('M d') }})
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Select only if this document is specifically for a single rental.</div>
                    @error('booking_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Document Type -->
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="document_type">Document Type <span class="text-danger">*</span></label>
                    <select name="document_type" id="document_type" class="form-select @error('document_type') is-invalid @enderror" required>
                        <option value="">Select Type</option>
                        @foreach(\App\Models\CustomerDocument::getDocumentTypes() as $type)
                            <option value="{{ $type }}" {{ old('document_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('document_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- File Upload -->
                <div class="col-md-6 mb-4">
                    <label class="form-label" for="file">File <span class="text-danger">*</span></label>
                    <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" required accept=".jpeg,.png,.jpg,.pdf">
                    <div class="form-text">Allowed types: JPEG, PNG, PDF. Max size: 5MB.</div>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Upload Document</button>
            </div>
        </form>
    </div>
</div>
@endsection
