@extends('layout.layout')

@php
    $title = 'Reports Center';
    $subTitle = 'Analytics & Export';
@endphp

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm radius-8">
            <div class="card-body p-24">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary-focus text-primary-main rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 48px; height: 48px;">
                        <iconify-icon icon="solar:calendar-bold-duotone" style="font-size: 24px;"></iconify-icon>
                    </div>
                    <h5 class="card-title mb-0 fw-semibold">Booking Report</h5>
                </div>
                <p class="card-text text-secondary-light mb-4">View operational volume, booking statuses, and assignment rates over time.</p>
                <a href="{{ route('reports.bookings') }}" class="btn btn-outline-primary w-100 radius-8">View Report</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm radius-8">
            <div class="card-body p-24">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success-focus text-success-main rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 48px; height: 48px;">
                        <iconify-icon icon="solar:wallet-money-bold-duotone" style="font-size: 24px;"></iconify-icon>
                    </div>
                    <h5 class="card-title mb-0 fw-semibold">Revenue Report</h5>
                </div>
                <p class="card-text text-secondary-light mb-4">Track financial performance based on booked value.</p>
                <a href="{{ route('reports.revenue') }}" class="btn btn-outline-success w-100 radius-8">View Report</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm radius-8">
            <div class="card-body p-24">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-info-focus text-info-main rounded-circle d-flex justify-content-center align-items-center me-3" style="width: 48px; height: 48px;">
                        <iconify-icon icon="solar:car-bold-duotone" style="font-size: 24px;"></iconify-icon>
                    </div>
                    <h5 class="card-title mb-0 fw-semibold">Vehicle Utilization</h5>
                </div>
                <p class="card-text text-secondary-light mb-4">Identify which vehicles are generating value vs sitting idle.</p>
                <a href="{{ route('reports.utilization') }}" class="btn btn-outline-info w-100 radius-8">View Report</a>
            </div>
        </div>
    </div>
</div>
@endsection
