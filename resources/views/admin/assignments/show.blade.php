@extends('layout.layout')

@section('title', 'Vehicle Assignment')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <a href="{{ route('assignments.index') }}" class="text-decoration-none">← Back to Assignments</a>
        <h1 class="h3 mt-2">Assignment #{{ $assignment->id }}</h1>
    </div>
    <div>
        @if(is_null($assignment->unassigned_at))
            <span class="badge bg-success fs-5">Active</span>
        @else
            <span class="badge bg-secondary fs-5">Historical</span>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Booking & Vehicle Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Booking ID:</strong> <a href="#">#{{ $assignment->booking_id }}</a><br>
                        <strong>Customer:</strong> <a href="#">{{ $assignment->booking->customer->first_name }} {{ $assignment->booking->customer->last_name }}</a><br>
                        <strong>Branch:</strong> {{ $assignment->branch->name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Vehicle:</strong> <a href="#">{{ $assignment->vehicle->make }} {{ $assignment->vehicle->model }}</a><br>
                        <strong>Registration:</strong> {{ $assignment->vehicle->registration_number }}<br>
                        <strong>Dates:</strong> {{ $assignment->booking->start_time->format('M d, Y H:i') }} to {{ $assignment->booking->end_time->format('M d, Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        @if(is_null($assignment->unassigned_at))
        <div class="card border-info mb-4">
            <div class="card-header bg-info bg-opacity-10">
                <h5 class="card-title mb-0">Reassignment / Handover <span class="badge bg-secondary">Upcoming</span></h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-0">Reassignment and physical vehicle handover actions will be implemented in future operational steps. For now, this assignment is active and binds the vehicle to the booking.</p>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Assignment Metadata</h5>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Assigned By:</strong> {{ $assignment->assigner->name ?? 'System' }}</p>
                <p class="mb-1"><strong>Assigned At:</strong> {{ $assignment->assigned_at ? $assignment->assigned_at->format('M d, Y H:i') : 'N/A' }}</p>
                <hr>
                @if($assignment->unassigned_at)
                    <p class="mb-1"><strong>Unassigned At:</strong> {{ $assignment->unassigned_at->format('M d, Y H:i') }}</p>
                @else
                    <p class="mb-1 text-success"><strong>Status:</strong> Currently Active</p>
                @endif
                
                @if($assignment->notes)
                    <hr>
                    <strong>Notes:</strong>
                    <p class="mb-0 text-muted">{{ $assignment->notes }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
