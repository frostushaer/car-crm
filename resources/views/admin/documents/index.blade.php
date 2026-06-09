@extends('layout.layout')

@php
    $title = 'Documents';
    $subTitle = 'Upload and Manage Documents';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">Document Uploads</h5>
        <a href="{{ route('documents.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <iconify-icon icon="mingcute:add-line"></iconify-icon> Upload Document
        </a>
    </div>
    <div class="card-body">
        
        <!-- Search & Filter -->
        <form method="GET" action="{{ route('documents.index') }}" class="mb-4 d-flex gap-3 align-items-end flex-wrap">
            <div class="form-group">
                <label for="search" class="form-label text-secondary-light">Search Customer</label>
                <input type="text" name="search" id="search" class="form-control radius-8" placeholder="Name..." value="{{ request('search') }}">
            </div>
            
            <div class="form-group">
                <label for="document_type" class="form-label text-secondary-light">Document Type</label>
                <select name="document_type" id="document_type" class="form-select radius-8">
                    <option value="">All Types</option>
                    @foreach(\App\Models\CustomerDocument::getDocumentTypes() as $type)
                        <option value="{{ $type }}" {{ request('document_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="status" class="form-label text-secondary-light">Status</label>
                <select name="status" id="status" class="form-select radius-8">
                    <option value="">All Statuses</option>
                    @foreach(\App\Models\CustomerDocument::getStatuses() as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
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
                <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table bordered-table mb-0">
                <thead>
                    <tr>
                        <th scope="col">Customer</th>
                        <th scope="col">Type</th>
                        <th scope="col">Original Name</th>
                        <th scope="col">Status</th>
                        <th scope="col">Uploaded By</th>
                        <th scope="col">Upload Date</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $doc)
                        <tr>
                            <td>
                                @if($doc->customer)
                                    <div class="fw-semibold">{{ $doc->customer->full_name }}</div>
                                    @if($doc->booking)
                                        <div class="text-sm text-secondary-light">Booking #{{ $doc->booking->id }}</div>
                                    @endif
                                @else
                                    <span class="text-muted">Unknown</span>
                                @endif
                            </td>
                            <td>{{ $doc->document_type }}</td>
                            <td>{{ $doc->original_name }}</td>
                            <td>
                                @php
                                    $badgeClass = 'bg-secondary';
                                    if ($doc->status === 'Verified') $badgeClass = 'bg-success';
                                    if ($doc->status === 'Rejected') $badgeClass = 'bg-danger';
                                    if ($doc->status === 'Pending') $badgeClass = 'bg-warning text-dark';
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $doc->status }}</span>
                            </td>
                            <td>{{ $doc->uploader ? $doc->uploader->name : 'System' }}</td>
                            <td>{{ $doc->created_at->format('M d, Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('documents.show', $doc) }}" class="btn btn-sm btn-outline-info">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <iconify-icon icon="solar:document-add-linear" class="text-secondary-light mb-2" style="font-size: 48px;"></iconify-icon>
                                    <h6 class="mb-2">No documents found</h6>
                                    <p class="text-secondary-light mb-3">There are no uploaded documents matching your criteria.</p>
                                    <a href="{{ route('documents.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                        <iconify-icon icon="mingcute:add-line"></iconify-icon> Upload a Document
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $documents->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
