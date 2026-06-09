@extends('layout.layout')

@php
    $title = 'Revenue Report';
    $subTitle = 'Reports Center';
@endphp

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
    </div>
    <div>
        <a href="{{ route('reports.revenue.export', request()->all()) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i>Export CSV
        </a>
    </div>
</div>

<!-- KPI Row -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white h-100 border-0">
            <div class="card-body">
                <h6 class="card-subtitle text-white-50 mb-2">Total Revenue</h6>
                <h2 class="card-title mb-0">${{ number_format($totalRevenue, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white h-100 border-0">
            <div class="card-body">
                <h6 class="card-subtitle text-white-50 mb-2">Revenue Bookings</h6>
                <h2 class="card-title mb-0">{{ number_format($revenueBookingsCount) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white h-100 border-0">
            <div class="card-body">
                <h6 class="card-subtitle text-white-50 mb-2">Avg Booking Value</h6>
                <h2 class="card-title mb-0">${{ number_format($averageBookingValue, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white h-100 border-0">
            <div class="card-body">
                <h6 class="card-subtitle text-white-50 mb-2">Cancelled (Excluded)</h6>
                <h2 class="card-title mb-0">{{ number_format($cancelledCount) }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.revenue') }}" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Search (ID/Name)</label>
                <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Booking ID or Name...">
            </div>
            <div class="col-md-2">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
            </div>
            <div class="col-md-2">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Statuses</option>
                    @foreach(\App\Models\Booking::getStatuses() as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            @if(auth()->user()->role === 'Admin')
            <div class="col-md-2">
                <label for="branch_id" class="form-label">Branch</label>
                <select class="form-select" id="branch_id" name="branch_id">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-secondary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Report Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        @if(auth()->user()->role === 'Admin')
                        <th>Branch</th>
                        @endif
                        <th>Dates</th>
                        <th>Status</th>
                        <th>Assigned Vehicle</th>
                        <th class="text-end">Total Price</th>
                        <th class="text-center">Included?</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    @php $isIncluded = $booking->status !== \App\Models\Booking::STATUS_CANCELLED; @endphp
                    <tr class="{{ !$isIncluded ? 'text-muted' : '' }}">
                        <td><a href="{{ route('bookings.show', $booking) }}">#{{ $booking->id }}</a></td>
                        <td>{{ $booking->customer->first_name }} {{ $booking->customer->last_name }}</td>
                        @if(auth()->user()->role === 'Admin')
                        <td>{{ $booking->branch->name }}</td>
                        @endif
                        <td>
                            {{ $booking->start_time->format('M d') }} - {{ $booking->end_time->format('M d, Y') }}
                        </td>
                        <td>
                            @if($booking->status === \App\Models\Booking::STATUS_CONFIRMED)
                                <span class="badge bg-success">Confirmed</span>
                            @elseif($booking->status === \App\Models\Booking::STATUS_CANCELLED)
                                <span class="badge bg-danger">Cancelled</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $booking->status }}</span>
                            @endif
                        </td>
                        <td>
                            @if($booking->vehicle)
                                {{ $booking->vehicle->registration_number }}
                            @else
                                <span class="text-muted">Unassigned</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold {{ $isIncluded ? 'text-success' : 'text-decoration-line-through' }}">
                            ${{ number_format($booking->total_price, 2) }}
                        </td>
                        <td class="text-center">
                            @if($isIncluded)
                                <i class="bi bi-check-circle-fill text-success" title="Included in Revenue"></i>
                            @else
                                <i class="bi bi-x-circle-fill text-danger" title="Excluded from Revenue"></i>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">No data found for the selected period.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $bookings->appends(request()->query())->links() }}
</div>
@endsection
