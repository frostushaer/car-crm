@extends('layout.layout')

@php
    $title = 'Customer Profile';
    $subTitle = 'View customer details';
@endphp

@section('content')
<div class="row gy-4">
    <!-- Left Column: Customer Profile Card -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="w-64-px h-64-px rounded-circle bg-primary-50 text-primary-600 d-flex align-items-center justify-content-center text-xl fw-bold">
                        {{ substr($customer->first_name, 0, 1) }}{{ substr($customer->last_name, 0, 1) }}
                    </div>
                    <div>
                        <h5 class="mb-1">{{ $customer->full_name }}</h5>
                        <p class="text-secondary-light mb-0">{{ $customer->branch ? $customer->branch->name : 'No Branch' }}</p>
                    </div>
                </div>

                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li class="d-flex align-items-start gap-2">
                        <iconify-icon icon="heroicons:phone" class="text-xl text-primary-light mt-1"></iconify-icon>
                        <div>
                            <span class="d-block text-sm text-secondary-light">Mobile</span>
                            <span class="fw-medium">{{ $customer->mobile_number }}</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <iconify-icon icon="heroicons:envelope" class="text-xl text-primary-light mt-1"></iconify-icon>
                        <div>
                            <span class="d-block text-sm text-secondary-light">Email</span>
                            <span class="fw-medium text-break">{{ $customer->email ?? 'N/A' }}</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <iconify-icon icon="heroicons:identification" class="text-xl text-primary-light mt-1"></iconify-icon>
                        <div>
                            <span class="d-block text-sm text-secondary-light">Licence Number</span>
                            <span class="fw-medium">{{ $customer->driving_licence_number }}</span>
                            @if($customer->driving_licence_country)
                                <span class="text-sm text-secondary-light">({{ $customer->driving_licence_country }})</span>
                            @endif
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <iconify-icon icon="heroicons:map-pin" class="text-xl text-primary-light mt-1"></iconify-icon>
                        <div>
                            <span class="d-block text-sm text-secondary-light">Address</span>
                            <span class="fw-medium">
                                {{ $customer->address_line_1 ?: 'N/A' }}<br>
                                @if($customer->address_line_2) {{ $customer->address_line_2 }}<br> @endif
                                @if($customer->city || $customer->state || $customer->postcode)
                                    {{ collect([$customer->city, $customer->state, $customer->postcode])->filter()->join(', ') }}
                                @endif
                            </span>
                        </div>
                    </li>
                </ul>

                <div class="mt-4 pt-4 border-top">
                    <div class="d-flex justify-content-between text-sm text-secondary-light mb-2">
                        <span>Created:</span>
                        <span>{{ $customer->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-sm text-secondary-light">
                        <span>Updated:</span>
                        <span>{{ $customer->updated_at->format('M d, Y h:i A') }}</span>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                        <iconify-icon icon="mingcute:edit-line"></iconify-icon> Edit Customer
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Notes & Future Modules -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title mb-0">Internal Notes</h6>
            </div>
            <div class="card-body">
                @if($customer->notes)
                    <p class="text-secondary-light mb-0">{{ $customer->notes }}</p>
                @else
                    <p class="text-secondary-light mb-0 fst-italic">No internal notes added for this customer.</p>
                @endif
            </div>
        </div>

        <!-- Placeholder: Documents (To be implemented later) -->
        <div class="card mb-4 border border-primary-200 bg-primary-50">
            <div class="card-body text-center py-5">
                <iconify-icon icon="heroicons:document-text" class="text-primary-400 mb-2" style="font-size: 32px;"></iconify-icon>
                <h6>Documents</h6>
                <p class="text-secondary-light mb-0 text-sm">Customer document uploads and verification will appear here.</p>
            </div>
        </div>

        <!-- Placeholder: Bookings (To be implemented later) -->
        <div class="card border border-primary-200 bg-primary-50">
            <div class="card-body text-center py-5">
                <iconify-icon icon="solar:calendar-outline" class="text-primary-400 mb-2" style="font-size: 32px;"></iconify-icon>
                <h6>Booking History</h6>
                <p class="text-secondary-light mb-0 text-sm">Customer booking and rental history will appear here.</p>
            </div>
        </div>
    </div>
</div>
@endsection
