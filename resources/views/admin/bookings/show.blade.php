@extends('layout.layout')

@php
    $title = 'Booking Detail';
    $subTitle = 'Booking #' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);
@endphp

@section('content')
<div class="row gy-4">
    <!-- Left Column: Booking Core -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0">Booking Information</h6>
                @php
                    $badgeClass = match($booking->status) {
                        'Active' => 'bg-success-focus text-success-main border border-success-main',
                        'Pending' => 'bg-warning-focus text-warning-main border border-warning-main',
                        'Confirmed' => 'bg-primary-focus text-primary-main border border-primary-main',
                        'Cancelled' => 'bg-danger-focus text-danger-main border border-danger-main',
                        default => 'bg-secondary-focus text-secondary-main border border-secondary-main',
                    };
                @endphp
                <span class="badge radius-4 px-12 py-4 {{ $badgeClass }}">{{ $booking->status }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-secondary-light text-sm mb-1">Pickup Date & Time</p>
                        <h6 class="fw-medium">{{ $booking->pickup_date->format('l, M d, Y h:i A') }}</h6>
                        <p class="text-sm">{{ $booking->pickup_location ?: $booking->branch->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-secondary-light text-sm mb-1">Return Date & Time</p>
                        <h6 class="fw-medium">{{ $booking->return_date->format('l, M d, Y h:i A') }}</h6>
                        <p class="text-sm">{{ $booking->return_location ?: $booking->branch->name }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-secondary-light text-sm mb-1">Customer</p>
                        <div class="d-flex align-items-center gap-2">
                            <iconify-icon icon="solar:user-outline" class="text-primary-light text-xl"></iconify-icon>
                            <a href="{{ route('customers.show', $booking->customer) }}" class="fw-medium text-primary-600">
                                {{ $booking->customer->first_name }} {{ $booking->customer->last_name }}
                            </a>
                        </div>
                        <p class="text-sm text-secondary-light ms-4">{{ $booking->customer->email }}<br>{{ $booking->customer->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-secondary-light text-sm mb-1">Vehicle</p>
                        <div class="d-flex align-items-center gap-2">
                            <iconify-icon icon="solar:car-outline" class="text-primary-light text-xl"></iconify-icon>
                            <a href="{{ route('vehicles.show', $booking->vehicle) }}" class="fw-medium text-primary-600">
                                {{ $booking->vehicle->registration_number }}
                            </a>
                        </div>
                        <p class="text-sm text-secondary-light ms-4">
                            {{ collect([$booking->vehicle->make, $booking->vehicle->model])->filter()->join(' ') ?: 'Unknown' }} 
                            ({{ $booking->vehicle->category }})
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-secondary-light text-sm mb-1">Notes</p>
                    @if($booking->notes)
                        <p class="mb-0 bg-secondary-50 p-3 radius-8 border">{{ $booking->notes }}</p>
                    @else
                        <p class="mb-0 text-secondary-light fst-italic">No notes attached to this booking.</p>
                    @endif
                </div>
            </div>
            <div class="card-footer bg-transparent border-top d-flex justify-content-between text-sm text-secondary-light">
                <span>Created: {{ $booking->created_at->format('M d, Y h:i A') }} by {{ $booking->creator ? $booking->creator->name : 'System' }}</span>
                <span>Last Updated: {{ $booking->updated_at->format('M d, Y h:i A') }}</span>
            </div>
        </div>
        
        <div class="mt-4 text-center">
            <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <iconify-icon icon="mingcute:edit-line"></iconify-icon> Edit Booking
            </a>
        </div>
    </div>

    <!-- Right Column: Future Modules -->
    <div class="col-lg-4">
        
        <div class="card mb-4 border border-primary-200 bg-primary-50">
            <div class="card-body text-center py-4">
                <iconify-icon icon="solar:document-text-outline" class="text-primary-400 mb-2" style="font-size: 32px;"></iconify-icon>
                <h6>Agreements & Documents</h6>
                <p class="text-secondary-light mb-0 text-sm">Rental agreements, ID verification, and signed terms will appear here.</p>
            </div>
        </div>

        <div class="card mb-4 border border-primary-200 bg-primary-50">
            <div class="card-body text-center py-4">
                <iconify-icon icon="solar:wallet-outline" class="text-primary-400 mb-2" style="font-size: 32px;"></iconify-icon>
                <h6>Payments</h6>
                <p class="text-secondary-light mb-0 text-sm">Invoices, deposits, and payment status will be managed here.</p>
            </div>
        </div>
        
        <div class="card border border-primary-200 bg-primary-50">
            <div class="card-body text-center py-4">
                <iconify-icon icon="solar:steering-wheel-outline" class="text-primary-400 mb-2" style="font-size: 32px;"></iconify-icon>
                <h6>Vehicle Handover</h6>
                <p class="text-secondary-light mb-0 text-sm">Check-in / Check-out damage logs and odometer readings will appear here.</p>
            </div>
        </div>

    </div>
</div>
@endsection
