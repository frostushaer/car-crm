@extends('layout.layout')

@php
    $title = 'Agreements';
    $subTitle = 'Manage Agreements';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">Agreement List</h5>
        <a href="{{ route('agreements.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <iconify-icon icon="mingcute:add-line"></iconify-icon> Create Agreement
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('agreements.index') }}" class="mb-4 d-flex gap-3 align-items-end flex-wrap">
            <div class="form-group">
                <label for="search" class="form-label text-secondary-light">Search Customer</label>
                <input type="text" class="form-control radius-8" id="search" name="search" value="{{ request('search') }}" placeholder="Name...">
            </div>
            <div class="form-group">
                <label for="booking_id" class="form-label text-secondary-light">Booking ID</label>
                <input type="text" class="form-control radius-8" id="booking_id" name="booking_id" value="{{ request('booking_id') }}" placeholder="Booking ID">
            </div>
            <div class="form-group">
                <label for="status" class="form-label text-secondary-light">Status</label>
                <select class="form-select radius-8" id="status" name="status">
                    <option value="">All Statuses</option>
                    @foreach(\App\Models\Agreement::getStatuses() as $status)
                        <option value="{{ $status }}" {{ request('status', \App\Models\Agreement::STATUS_PENDING) === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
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
                <a href="{{ route('agreements.index') }}" class="btn btn-outline-secondary">Clear</a>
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
                        @if(auth()->user()->isAdmin())
                        <th scope="col">Branch</th>
                        @endif
                        <th scope="col">Created</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agreements as $agreement)
                    <tr>
                        <td>
                            <a href="{{ route('agreements.show', $agreement) }}" class="text-primary-600 fw-semibold">
                                #{{ str_pad($agreement->id, 5, '0', STR_PAD_LEFT) }}
                            </a>
                        </td>
                        <td><a href="{{ route('bookings.show', $agreement->booking_id) }}" class="text-primary-600 fw-semibold">#{{ str_pad($agreement->booking_id, 5, '0', STR_PAD_LEFT) }}</a></td>
                        <td>
                            <div class="fw-medium">{{ $agreement->booking->customer->first_name }} {{ $agreement->booking->customer->last_name }}</div>
                            <div class="text-sm text-secondary-light">{{ $agreement->booking->customer->email }}</div>
                        </td>
                        @if(auth()->user()->isAdmin())
                        <td>{{ $agreement->branch->name }}</td>
                        @endif
                        <td>{{ $agreement->created_at->format('M d, Y') }}</td>
                        <td>
                            @php
                                $badgeClass = match($agreement->status) {
                                    \App\Models\Agreement::STATUS_APPROVED => 'bg-success-focus text-success-main border border-success-main',
                                    \App\Models\Agreement::STATUS_PENDING => 'bg-warning-focus text-warning-main border border-warning-main',
                                    \App\Models\Agreement::STATUS_REJECTED => 'bg-danger-focus text-danger-main border border-danger-main',
                                    default => 'bg-secondary-focus text-secondary-main border border-secondary-main',
                                };
                            @endphp
                            <span class="badge radius-4 px-12 py-4 {{ $badgeClass }}">{{ $agreement->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('agreements.show', $agreement) }}" class="btn btn-sm btn-outline-info">Review</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <iconify-icon icon="solar:document-text-outline" class="text-secondary-light mb-2" style="font-size: 48px;"></iconify-icon>
                                <h6 class="mb-2">No agreements found</h6>
                                <p class="text-secondary-light mb-3">You don't have any agreements yet, or none match your search.</p>
                                <a href="{{ route('agreements.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                    <iconify-icon icon="mingcute:add-line"></iconify-icon> Create Agreement
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $agreements->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
