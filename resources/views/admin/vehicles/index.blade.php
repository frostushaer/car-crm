@extends('layout.layout')

@php
    $title = 'Vehicles';
    $subTitle = 'Manage Vehicles';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">Vehicle List</h5>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <iconify-icon icon="mingcute:add-line"></iconify-icon> Add Vehicle
        </a>
    </div>
    <div class="card-body">
        
        <!-- Search & Filter -->
        <form method="GET" action="{{ route('vehicles.index') }}" class="mb-4 d-flex gap-3 align-items-end flex-wrap">
            <div class="form-group">
                <label for="search" class="form-label text-secondary-light">Search</label>
                <input type="text" name="search" id="search" class="form-control radius-8" placeholder="Reg No, Make, Model..." value="{{ request('search') }}">
            </div>
            
            <div class="form-group">
                <label for="category" class="form-label text-secondary-light">Category</label>
                <select name="category" id="category" class="form-select radius-8">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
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
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table bordered-table mb-0">
                <thead>
                    <tr>
                        <th scope="col">Registration No</th>
                        <th scope="col">Vehicle</th>
                        <th scope="col">Category</th>
                        <th scope="col">Branch</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        <tr>
                            <td>
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="text-primary-600 fw-semibold">
                                    {{ $vehicle->registration_number }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-medium">{{ collect([$vehicle->make, $vehicle->model])->filter()->join(' ') ?: 'Unknown' }}</div>
                                @if($vehicle->year)
                                    <div class="text-sm text-secondary-light">{{ $vehicle->year }}</div>
                                @endif
                            </td>
                            <td>{{ $vehicle->category }}</td>
                            <td>{{ $vehicle->branch->name }}</td>
                            <td>
                                @php
                                    $badgeClass = match($vehicle->status) {
                                        'Available' => 'bg-success-focus text-success-main border border-success-main',
                                        'Reserved' => 'bg-warning-focus text-warning-main border border-warning-main',
                                        'Rented' => 'bg-info-focus text-info-main border border-info-main',
                                        'Maintenance' => 'bg-danger-focus text-danger-main border border-danger-main',
                                        default => 'bg-secondary-focus text-secondary-main border border-secondary-main',
                                    };
                                @endphp
                                <span class="badge radius-4 px-12 py-4 {{ $badgeClass }}">{{ $vehicle->status }}</span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-info">View</a>
                                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state">
                                    <iconify-icon icon="solar:car-outline" class="text-secondary-light mb-2" style="font-size: 48px;"></iconify-icon>
                                    <h6 class="mb-2">No vehicles found</h6>
                                    <p class="text-secondary-light mb-3">You don't have any vehicles yet, or none match your search.</p>
                                    <a href="{{ route('vehicles.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                        <iconify-icon icon="mingcute:add-line"></iconify-icon> Add Your First Vehicle
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $vehicles->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
