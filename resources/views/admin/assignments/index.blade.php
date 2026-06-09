@extends('layout.layout')

@php
    $title = 'Vehicle Assignments';
    $subTitle = 'Manage Assignments';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">Assignment List</h5>
        <a href="{{ route('assignments.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <iconify-icon icon="mingcute:add-line"></iconify-icon> New Assignment
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('assignments.index') }}" class="mb-4 d-flex gap-3 align-items-end flex-wrap">
            <div class="form-group">
                <label for="search" class="form-label text-secondary-light">Search Customer</label>
                <input type="text" class="form-control radius-8" id="search" name="search" value="{{ request('search') }}" placeholder="Name...">
            </div>
            <div class="form-group">
                <label for="booking_id" class="form-label text-secondary-light">Booking ID</label>
                <input type="text" class="form-control radius-8" id="booking_id" name="booking_id" value="{{ request('booking_id') }}" placeholder="Booking ID">
            </div>
            <div class="form-group">
                <label for="registration_number" class="form-label text-secondary-light">Vehicle Reg</label>
                <input type="text" class="form-control radius-8" id="registration_number" name="registration_number" value="{{ request('registration_number') }}" placeholder="Reg #">
            </div>
            @if(auth()->user()->isAdmin())
            <div class="form-group">
                <label for="branch_id" class="form-label text-secondary-light">Branch</label>
                <select class="form-select radius-8" id="branch_id" name="branch_id">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="form-group">
                <button type="submit" class="btn btn-outline-primary">Filter</button>
                <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table bordered-table mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Booking</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Vehicle</th>
                        @if(auth()->user()->isAdmin())
                        <th scope="col">Branch</th>
                        @endif
                        <th scope="col">Assigned At</th>
                        <th scope="col">State</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $assignment)
                    <tr>
                        <td>
                            <a href="{{ route('assignments.show', $assignment) }}" class="text-primary-600 fw-semibold">
                                #{{ str_pad($assignment->id, 5, '0', STR_PAD_LEFT) }}
                            </a>
                        </td>
                        <td><a href="{{ route('bookings.show', $assignment->booking_id) }}" class="text-primary-600 fw-semibold">#{{ str_pad($assignment->booking_id, 5, '0', STR_PAD_LEFT) }}</a></td>
                        <td>
                            <div class="fw-medium">{{ $assignment->booking->customer->first_name }} {{ $assignment->booking->customer->last_name }}</div>
                            <div class="text-sm text-secondary-light">{{ $assignment->booking->customer->email }}</div>
                        </td>
                        <td>
                            <div class="fw-medium">{{ collect([$assignment->vehicle->make, $assignment->vehicle->model])->filter()->join(' ') ?: 'Unknown' }}</div>
                            <div class="text-sm text-secondary-light">{{ $assignment->vehicle->registration_number }}</div>
                        </td>
                        @if(auth()->user()->isAdmin())
                        <td>{{ $assignment->branch->name }}</td>
                        @endif
                        <td>{{ $assignment->assigned_at ? $assignment->assigned_at->format('M d, Y H:i') : 'N/A' }}</td>
                        <td>
                            @if(is_null($assignment->unassigned_at))
                                <span class="badge radius-4 px-12 py-4 bg-success-focus text-success-main border border-success-main">Active</span>
                            @else
                                <span class="badge radius-4 px-12 py-4 bg-secondary-focus text-secondary-main border border-secondary-main">Historical</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('assignments.show', $assignment) }}" class="btn btn-sm btn-outline-info">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="empty-state">
                                <iconify-icon icon="solar:key-outline" class="text-secondary-light mb-2" style="font-size: 48px;"></iconify-icon>
                                <h6 class="mb-2">No assignments found</h6>
                                <p class="text-secondary-light mb-3">You don't have any vehicle assignments yet, or none match your search.</p>
                                <a href="{{ route('assignments.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                    <iconify-icon icon="mingcute:add-line"></iconify-icon> New Assignment
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $assignments->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
