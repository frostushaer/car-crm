@extends('layout.layout')

@php
    $title = 'Bookings';
    $subTitle = 'Manage Bookings';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">Booking List</h5>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <iconify-icon icon="mingcute:add-line"></iconify-icon> Add Booking
        </a>
    </div>
    <div class="card-body">
        
        <!-- Search & Filter -->
        <form method="GET" action="{{ route('bookings.index') }}" class="mb-4 d-flex gap-3 align-items-end flex-wrap">
            <div class="form-group">
                <label for="search" class="form-label text-secondary-light">Search</label>
                <input type="text" name="search" id="search" class="form-control radius-8" placeholder="Customer, Vehicle, ID..." value="{{ request('search') }}">
            </div>

            <div class="form-group">
                <label for="status" class="form-label text-secondary-light">Status</label>
                <select name="status" id="status" class="form-select radius-8">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $stat)
                        <option value="{{ $stat }}" {{ request('status') == $stat ? 'selected' : '' }}>{{ $stat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="date_from" class="form-label text-secondary-light">Pickup From</label>
                <input type="date" name="date_from" id="date_from" class="form-control radius-8" value="{{ request('date_from') }}">
            </div>

            <div class="form-group">
                <label for="date_to" class="form-label text-secondary-light">Pickup To</label>
                <input type="date" name="date_to" id="date_to" class="form-control radius-8" value="{{ request('date_to') }}">
            </div>

            @if(auth()->user()->role === 'Admin')
                <div class="form-group">
                    <label for="branch_id" class="form-label text-secondary-light">Branch</label>
                    <select name="branch_id" id="branch_id" class="form-select radius-8">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            
            <div class="form-group">
                <button type="submit" class="btn btn-outline-primary">Filter</button>
                <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table bordered-table mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Vehicle</th>
                        <th scope="col">Branch</th>
                        <th scope="col">Dates</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>
                                <a href="{{ route('bookings.show', $booking) }}" class="text-primary-600 fw-semibold">
                                    #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $booking->customer->first_name }} {{ $booking->customer->last_name }}</div>
                                <div class="text-sm text-secondary-light">{{ $booking->customer->email }}</div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ collect([$booking->vehicle->make, $booking->vehicle->model])->filter()->join(' ') ?: 'Unknown' }}</div>
                                <div class="text-sm text-secondary-light">{{ $booking->vehicle->registration_number }}</div>
                            </td>
                            <td>{{ $booking->branch->name }}</td>
                            <td>
                                <div class="d-flex flex-column gap-1 text-sm">
                                    <span><strong>Out:</strong> {{ $booking->pickup_date->format('M d, Y h:i A') }}</span>
                                    <span><strong>In:</strong> {{ $booking->return_date->format('M d, Y h:i A') }}</span>
                                </div>
                            </td>
                            <td>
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
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-info">View</a>
                                    <a href="{{ route('bookings.edit', $booking) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <iconify-icon icon="solar:calendar-outline" class="text-secondary-light mb-2" style="font-size: 48px;"></iconify-icon>
                                    <h6 class="mb-2">No bookings found</h6>
                                    <p class="text-secondary-light mb-3">You don't have any bookings yet, or none match your search.</p>
                                    <a href="{{ route('bookings.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                        <iconify-icon icon="mingcute:add-line"></iconify-icon> Add Your First Booking
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $bookings->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
