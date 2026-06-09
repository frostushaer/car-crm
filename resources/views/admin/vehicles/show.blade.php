@extends('layout.layout')

@php
    $title = 'Vehicle Profile';
    $subTitle = 'View vehicle details';
@endphp

@section('content')
<div class="row gy-4">
    <!-- Left Column: Vehicle Card -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="w-64-px h-64-px rounded-circle bg-primary-50 text-primary-600 d-flex align-items-center justify-content-center text-xl fw-bold">
                        <iconify-icon icon="solar:car-bold"></iconify-icon>
                    </div>
                    <div>
                        <h5 class="mb-1">{{ $vehicle->registration_number }}</h5>
                        <p class="text-secondary-light mb-0">{{ $vehicle->category }} | {{ collect([$vehicle->make, $vehicle->model])->filter()->join(' ') ?: 'Unknown Make' }}</p>
                    </div>
                </div>

                @php
                    $badgeClass = match($vehicle->status) {
                        'Available' => 'bg-success-focus text-success-main border border-success-main',
                        'Reserved' => 'bg-warning-focus text-warning-main border border-warning-main',
                        'Rented' => 'bg-info-focus text-info-main border border-info-main',
                        'Maintenance' => 'bg-danger-focus text-danger-main border border-danger-main',
                        default => 'bg-secondary-focus text-secondary-main border border-secondary-main',
                    };
                @endphp
                <div class="mb-4">
                    <span class="badge radius-4 px-12 py-4 {{ $badgeClass }}">{{ $vehicle->status }}</span>
                </div>

                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li class="d-flex align-items-start gap-2">
                        <iconify-icon icon="heroicons:map-pin" class="text-xl text-primary-light mt-1"></iconify-icon>
                        <div>
                            <span class="d-block text-sm text-secondary-light">Assigned Branch</span>
                            <span class="fw-medium">{{ $vehicle->branch->name }}</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <iconify-icon icon="solar:calendar-outline" class="text-xl text-primary-light mt-1"></iconify-icon>
                        <div>
                            <span class="d-block text-sm text-secondary-light">Year</span>
                            <span class="fw-medium">{{ $vehicle->year ?: 'N/A' }}</span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <iconify-icon icon="solar:settings-outline" class="text-xl text-primary-light mt-1"></iconify-icon>
                        <div>
                            <span class="d-block text-sm text-secondary-light">Transmission & Fuel</span>
                            <span class="fw-medium">
                                {{ collect([$vehicle->transmission, $vehicle->fuel_type])->filter()->join(' / ') ?: 'N/A' }}
                            </span>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <iconify-icon icon="solar:users-group-rounded-outline" class="text-xl text-primary-light mt-1"></iconify-icon>
                        <div>
                            <span class="d-block text-sm text-secondary-light">Seats & Color</span>
                            <span class="fw-medium">
                                {{ $vehicle->seats ? $vehicle->seats . ' Seats' : '' }}{{ $vehicle->seats && $vehicle->color ? ' / ' : '' }}{{ $vehicle->color ?: 'N/A' }}
                            </span>
                        </div>
                    </li>
                </ul>

                <div class="mt-4 pt-4 border-top">
                    <div class="d-flex justify-content-between text-sm text-secondary-light mb-2">
                        <span>Created:</span>
                        <span>{{ $vehicle->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-sm text-secondary-light">
                        <span>Updated:</span>
                        <span>{{ $vehicle->updated_at->format('M d, Y h:i A') }}</span>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                        <iconify-icon icon="mingcute:edit-line"></iconify-icon> Edit Vehicle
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
                @if($vehicle->notes)
                    <p class="text-secondary-light mb-0">{{ $vehicle->notes }}</p>
                @else
                    <p class="text-secondary-light mb-0 fst-italic">No internal notes added for this vehicle.</p>
                @endif
            </div>
        </div>

        <!-- Placeholder: Bookings (To be implemented later) -->
        <div class="card mb-4 border border-primary-200 bg-primary-50">
            <div class="card-body text-center py-5">
                <iconify-icon icon="solar:calendar-outline" class="text-primary-400 mb-2" style="font-size: 32px;"></iconify-icon>
                <h6>Booking History</h6>
                <p class="text-secondary-light mb-0 text-sm">Past and upcoming bookings for this vehicle will appear here.</p>
            </div>
        </div>

        <!-- Placeholder: Assignments (To be implemented later) -->
        <div class="card border border-primary-200 bg-primary-50">
            <div class="card-body text-center py-5">
                <iconify-icon icon="heroicons:arrows-right-left" class="text-primary-400 mb-2" style="font-size: 32px;"></iconify-icon>
                <h6>Assignment & Transfer History</h6>
                <p class="text-secondary-light mb-0 text-sm">Branch transfers and maintenance logs will appear here.</p>
            </div>
        </div>
    </div>
</div>
@endsection
