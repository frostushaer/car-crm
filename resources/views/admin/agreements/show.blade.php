@extends('layout.layout')

@section('title', 'Review Agreement')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <a href="{{ route('agreements.index') }}" class="text-decoration-none">← Back to Agreements</a>
        <h1 class="h3 mt-2">Agreement #{{ $agreement->id }}</h1>
    </div>
    <div>
        @if($agreement->status === \App\Models\Agreement::STATUS_APPROVED)
            <span class="badge bg-success fs-5">Approved</span>
        @elseif($agreement->status === \App\Models\Agreement::STATUS_REJECTED)
            <span class="badge bg-danger fs-5">Rejected</span>
        @else
            <span class="badge bg-warning text-dark fs-5">Pending</span>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Booking & Customer Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Booking ID:</strong> <a href="#">#{{ $agreement->booking_id }}</a><br>
                        <strong>Branch:</strong> {{ $agreement->branch->name }}<br>
                        <strong>Dates:</strong> {{ $agreement->booking->start_time->format('M d, Y H:i') }} to {{ $agreement->booking->end_time->format('M d, Y H:i') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Customer:</strong> <a href="#">{{ $agreement->booking->customer->first_name }} {{ $agreement->booking->customer->last_name }}</a><br>
                        <strong>Email:</strong> {{ $agreement->booking->customer->email }}<br>
                        <strong>Phone:</strong> {{ $agreement->booking->customer->phone ?? 'N/A' }}
                    </div>
                </div>

                <hr>

                <h6>Document Readiness</h6>
                @if($hasVerifiedDocs)
                    <div class="alert alert-success py-2 mb-0">
                        <i class="bi bi-check-circle-fill me-2"></i> Customer has verified documents. Eligible for approval.
                    </div>
                @else
                    <div class="alert alert-danger py-2 mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Customer does not have verified documents. Cannot approve.
                    </div>
                @endif
            </div>
        </div>

        @if($agreement->status === \App\Models\Agreement::STATUS_PENDING)
            <div class="card border-warning mb-4">
                <div class="card-header bg-warning bg-opacity-10">
                    <h5 class="card-title mb-0">Review Actions</h5>
                </div>
                <div class="card-body">
                    <p>Review the manual agreement document. If everything is signed and in order, approve the agreement.</p>
                    <div class="d-flex gap-2">
                        <form action="{{ route('agreements.approve', $agreement) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success" {{ !$hasVerifiedDocs ? 'disabled' : '' }}>
                                Approve Agreement
                            </button>
                        </form>
                        
                        <form action="{{ route('agreements.reject', $agreement) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to reject this agreement?')">
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Vehicle Assignment <span class="badge bg-secondary">Upcoming</span></h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-0">Vehicle assignment logic will be implemented in the next step. Once this agreement is approved, a vehicle can be assigned to the booking.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Agreement Metadata</h5>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Created By:</strong> {{ $agreement->creator->name ?? 'System' }}</p>
                <p class="mb-1"><strong>Created At:</strong> {{ $agreement->created_at->format('M d, Y H:i') }}</p>
                <hr>
                @if($agreement->status === \App\Models\Agreement::STATUS_APPROVED)
                    <p class="mb-1"><strong>Approved By:</strong> {{ $agreement->approver->name ?? 'Unknown' }}</p>
                    <p class="mb-1"><strong>Approved At:</strong> {{ $agreement->approved_at ? $agreement->approved_at->format('M d, Y H:i') : 'N/A' }}</p>
                @elseif($agreement->status === \App\Models\Agreement::STATUS_REJECTED)
                    <p class="mb-1"><strong>Rejected By:</strong> {{ $agreement->updater->name ?? 'Unknown' }}</p>
                    <p class="mb-1"><strong>Rejected At:</strong> {{ $agreement->updated_at->format('M d, Y H:i') }}</p>
                @endif
                
                @if($agreement->notes)
                    <hr>
                    <strong>Notes:</strong>
                    <p class="mb-0 text-muted">{{ $agreement->notes }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
