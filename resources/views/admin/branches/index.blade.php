@extends('layout.layout')

@php
    $title = 'Branches';
    $subTitle = 'Manage Branches';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">Branch List</h5>
        <a href="{{ route('branches.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <iconify-icon icon="mingcute:add-line"></iconify-icon> Add Branch
        </a>
    </div>
    <div class="card-body">
        
        <!-- Search & Filter -->
        <form method="GET" action="{{ route('branches.index') }}" class="mb-4 d-flex gap-3 align-items-end">
            <div class="form-group">
                <label for="search" class="form-label text-secondary-light">Search</label>
                <input type="text" name="search" id="search" class="form-control radius-8" placeholder="Name or city..." value="{{ request('search') }}">
            </div>
            <div class="form-group">
                <label for="status" class="form-label text-secondary-light">Status</label>
                <select name="status" id="status" class="form-select radius-8">
                    <option value="">All</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-outline-primary">Filter</button>
                <a href="{{ route('branches.index') }}" class="btn btn-outline-secondary">Clear</a>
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
                        <th scope="col">Name</th>
                        <th scope="col">City</th>
                        <th scope="col">State</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $branch)
                        <tr>
                            <td>{{ $branch->id }}</td>
                            <td>{{ $branch->name }}</td>
                            <td>{{ $branch->city ?? '-' }}</td>
                            <td>{{ $branch->state ?? '-' }}</td>
                            <td>
                                @if($branch->is_active)
                                    <span class="badge bg-success-focus text-success-main px-24 py-4 rounded-pill">Active</span>
                                @else
                                    <span class="badge bg-neutral-200 text-neutral-600 px-24 py-4 rounded-pill">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('branches.edit', $branch) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="empty-state">
                                    <iconify-icon icon="mingcute:folder-open-line" class="text-secondary-light" style="font-size: 48px;"></iconify-icon>
                                    <p class="mt-2 text-secondary-light">No branches found.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $branches->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
