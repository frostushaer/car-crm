@extends('layout.layout')

@php
    $title = 'Edit Branch';
    $subTitle = 'Update branch details';
@endphp

@section('content')
<div class="card basic-data-table">
    <div class="card-header">
        <h5 class="card-title mb-0">Branch Details</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('branches.update', $branch) }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-sm-6 mb-20">
                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Branch Name <span class="text-danger-600">*</span></label>
                    <input type="text" name="name" id="name" class="form-control radius-8 @error('name') is-invalid @enderror" value="{{ old('name', $branch->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-sm-6 mb-20">
                    <label for="city" class="form-label fw-semibold text-primary-light text-sm mb-8">City <span class="text-danger-600">*</span></label>
                    <input type="text" name="city" id="city" class="form-control radius-8 @error('city') is-invalid @enderror" value="{{ old('city', $branch->city) }}" required>
                    @error('city')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-sm-6 mb-20">
                    <label for="state" class="form-label fw-semibold text-primary-light text-sm mb-8">State <span class="text-danger-600">*</span></label>
                    <input type="text" name="state" id="state" class="form-control radius-8 @error('state') is-invalid @enderror" value="{{ old('state', $branch->state) }}" required>
                    @error('state')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-sm-6 mb-20 d-flex align-items-center">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $branch->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label text-primary-light fw-semibold" for="is_active">
                            Active (Operational)
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-3 mt-4">
                <a href="{{ route('branches.index') }}" class="btn btn-outline-secondary px-4 py-2 radius-8">Cancel</a>
                <button type="submit" class="btn btn-primary border border-primary-600 px-4 py-2 radius-8">Update Branch</button>
            </div>
        </form>
    </div>
</div>
@endsection
