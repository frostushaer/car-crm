@extends('layout.layout')

@php
    $title = 'Customers';
    $subTitle = 'Manage Customers';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">Customer List</h5>
        <a href="{{ route('customers.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <iconify-icon icon="mingcute:add-line"></iconify-icon> Add Customer
        </a>
    </div>
    <div class="card-body">
        
        <!-- Search & Filter -->
        <form method="GET" action="{{ route('customers.index') }}" class="mb-4 d-flex gap-3 align-items-end flex-wrap">
            <div class="form-group">
                <label for="search" class="form-label text-secondary-light">Search</label>
                <input type="text" name="search" id="search" class="form-control radius-8" placeholder="Name, Email, Mobile..." value="{{ request('search') }}">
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
                <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table bordered-table mb-0">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Branch</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Licence</th>
                        <th scope="col">Created Date</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <a href="{{ route('customers.show', $customer) }}" class="text-primary-600 fw-semibold">
                                    {{ $customer->full_name }}
                                </a>
                            </td>
                            <td>{{ $customer->branch ? $customer->branch->name : 'Unassigned' }}</td>
                            <td>
                                <div><iconify-icon icon="heroicons:phone" class="me-1"></iconify-icon>{{ $customer->mobile_number }}</div>
                                @if($customer->email)
                                    <div class="text-sm text-secondary-light"><iconify-icon icon="heroicons:envelope" class="me-1"></iconify-icon>{{ $customer->email }}</div>
                                @endif
                            </td>
                            <td>{{ $customer->driving_licence_number }}</td>
                            <td>{{ $customer->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-info">View</a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state">
                                    <iconify-icon icon="flowbite:users-group-outline" class="text-secondary-light mb-2" style="font-size: 48px;"></iconify-icon>
                                    <h6 class="mb-2">No customers found</h6>
                                    <p class="text-secondary-light mb-3">You don't have any customers yet, or none match your search.</p>
                                    <a href="{{ route('customers.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                        <iconify-icon icon="mingcute:add-line"></iconify-icon> Add Your First Customer
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $customers->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
