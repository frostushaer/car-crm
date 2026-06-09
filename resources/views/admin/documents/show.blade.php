@extends('layout.layout')

@php
    $title = 'Document Preview';
    $subTitle = 'View Uploaded Document';
@endphp

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Document Details</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-secondary-light fw-medium">Customer:</span>
                        <span class="fw-semibold">{{ $document->customer->full_name ?? 'Unknown' }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-secondary-light fw-medium">Document Type:</span>
                        <span>{{ $document->document_type }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-secondary-light fw-medium">Original Name:</span>
                        <span class="text-truncate" style="max-width: 150px;" title="{{ $document->original_name }}">{{ $document->original_name }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-secondary-light fw-medium">Size:</span>
                        <span>{{ number_format($document->file_size / 1024, 2) }} KB</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-secondary-light fw-medium">Uploaded By:</span>
                        <span>{{ $document->uploader->name ?? 'System' }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-secondary-light fw-medium">Upload Date:</span>
                        <span>{{ $document->created_at->format('M d, Y H:i') }}</span>
                    </li>
                    <li class="list-group-item px-0 d-flex justify-content-between">
                        <span class="text-secondary-light fw-medium">Status:</span>
                        @php
                            $badgeClass = 'bg-secondary';
                            if ($document->status === 'Verified') $badgeClass = 'bg-success';
                            if ($document->status === 'Rejected') $badgeClass = 'bg-danger';
                            if ($document->status === 'Pending') $badgeClass = 'bg-warning text-dark';
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $document->status }}</span>
                    </li>
                    @if($document->status === 'Rejected' && $document->rejection_reason)
                        <li class="list-group-item px-0">
                            <span class="text-secondary-light fw-medium d-block mb-1">Rejection Reason:</span>
                            <div class="text-danger bg-danger-subtle p-2 rounded small">{{ $document->rejection_reason }}</div>
                        </li>
                    @endif
                    @if($document->verified_by)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span class="text-secondary-light fw-medium">Reviewed By:</span>
                            <span>{{ $document->verifier->name ?? 'System' }}</span>
                        </li>
                    @endif
                </ul>
                
                @if($document->status === 'Pending')
                    <hr class="my-4">
                    <h6 class="mb-3 fw-semibold">Verification Actions</h6>
                    
                    @if(session('error'))
                        <div class="alert alert-danger py-2">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success py-2">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('documents.verify', $document) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success w-100 fw-bold" onclick="return confirm('Are you sure you want to verify this document?');">
                            <iconify-icon icon="mingcute:check-line" class="me-1"></iconify-icon> Verify Document
                        </button>
                    </form>

                    <form action="{{ route('documents.reject', $document) }}" method="POST" class="bg-light p-3 rounded border">
                        @csrf
                        @method('PATCH')
                        <div class="mb-2">
                            <label for="rejection_reason" class="form-label fw-medium">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="rejection_reason" id="rejection_reason" class="form-control form-control-sm @error('rejection_reason') is-invalid @enderror" rows="2" required placeholder="Why is this document invalid?"></textarea>
                            @error('rejection_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-bold" onclick="return confirm('Are you sure you want to reject this document?');">
                            <iconify-icon icon="mingcute:close-line" class="me-1"></iconify-icon> Reject Document
                        </button>
                    </form>
                @endif
                
                <div class="mt-4">
                    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary w-100">Back to Queue</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">File Preview</h5>
            </div>
            <div class="card-body d-flex justify-content-center align-items-center bg-light rounded" style="min-height: 400px;">
                @if(in_array($document->mime_type, ['image/jpeg', 'image/png', 'image/jpg']))
                    <img src="{{ Storage::url($document->file_path) }}" alt="{{ $document->original_name }}" class="img-fluid rounded" style="max-height: 80vh;">
                @elseif($document->mime_type === 'application/pdf')
                    <iframe src="{{ Storage::url($document->file_path) }}" style="width: 100%; height: 80vh;" frameborder="0"></iframe>
                @else
                    <div class="text-center">
                        <iconify-icon icon="mingcute:file-unknown-line" class="text-secondary" style="font-size: 64px;"></iconify-icon>
                        <p class="mt-3 text-secondary">Preview not available for this file type.</p>
                        <a href="{{ Storage::url($document->file_path) }}" target="_blank" class="btn btn-outline-primary mt-2">Download File</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
