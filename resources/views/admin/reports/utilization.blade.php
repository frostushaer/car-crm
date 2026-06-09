@extends('layout.layout')

@php
    $title = 'Vehicle Utilization';
    $subTitle = 'Reports Center';
@endphp

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
    </div>
    <div>
        <a href="{{ route('reports.utilization.export', request()->all()) }}" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i>Export CSV
        </a>
    </div>
</div>

<!-- KPI Row -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white h-100 border-0">
            <div class="card-body">
                <h6 class="card-subtitle text-white-50 mb-2">Fleet Size (Filtered)</h6>
                <h2 class="card-title mb-0">{{ number_format($fleetSize) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white h-100 border-0">
            <div class="card-body">
                <h6 class="card-subtitle text-white-50 mb-2">Utilized Vehicles</h6>
                <h2 class="card-title mb-0">{{ number_format($utilizedVehiclesCount) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white h-100 border-0">
            <div class="card-body">
                <h6 class="card-subtitle text-white-50 mb-2">Avg Fleet Utilization</h6>
                <h2 class="card-title mb-0">{{ number_format($averageUtilization, 1) }}%</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark h-100 border-0">
            <div class="card-body">
                <h6 class="card-subtitle text-dark-50 mb-2">Idle Vehicles (0 Days)</h6>
                <h2 class="card-title mb-0">{{ number_format($idleVehiclesCount) }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.utilization') }}" class="row g-3">
            <div class="col-md-2">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate }}">
            </div>
            <div class="col-md-2">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate }}">
            </div>
            <div class="col-md-2">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Vehicle Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            @if(auth()->user()->role === 'Admin')
            <div class="col-md-3">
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
                        <th>Registration</th>
                        <th>Category</th>
                        @if(auth()->user()->role === 'Admin')
                        <th>Branch</th>
                        @endif
                        <th>Vehicle Status</th>
                        <th class="text-end">Booked Days</th>
                        <th class="text-end">Period Days</th>
                        <th class="text-end">Utilization %</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                    <tr>
                        <td><a href="{{ route('vehicles.show', $vehicle) }}">{{ $vehicle->registration_number }}</a></td>
                        <td>{{ $vehicle->category }}</td>
                        @if(auth()->user()->role === 'Admin')
                        <td>{{ $vehicle->branch->name }}</td>
                        @endif
                        <td>
                            @if($vehicle->status === 'Available')
                                <span class="badge bg-success">Available</span>
                            @elseif($vehicle->status === 'Maintenance')
                                <span class="badge bg-danger">Maintenance</span>
                            @else
                                <span class="badge bg-secondary">{{ $vehicle->status }}</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold">{{ number_format($vehicle->period_booked_days, 1) }}</td>
                        <td class="text-end text-muted">{{ $periodDays }}</td>
                        <td class="text-end">
                            @php $utilClass = $vehicle->utilization_percent > 75 ? 'text-success' : ($vehicle->utilization_percent < 25 ? 'text-danger' : 'text-warning text-dark'); @endphp
                            <span class="fw-bold {{ $utilClass }}">{{ number_format($vehicle->utilization_percent, 1) }}%</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No vehicles found for the selected period/filters.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $vehicles->appends(request()->query())->links() }}
</div>
@endsection
