@extends('layout.layout')

@php
    $title = 'Notifications';
    $subTitle = 'Alerts & Messages';
@endphp

@section('content')
<div class="d-flex justify-content-end mb-4">
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @forelse($notifications as $notification)
            <div class="list-group-item list-group-item-action p-3 {{ rtrim(empty($notification->read_at) ? 'bg-light' : '') }}">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center mb-1">
                            @if(empty($notification->read_at))
                                <span class="badge bg-primary me-2">New</span>
                            @endif
                            <h6 class="mb-0 fw-bold">{{ $notification->data['title'] ?? 'Alert' }}</h6>
                            <small class="text-muted ms-2">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1 text-muted">{{ $notification->data['message'] ?? '' }}</p>
                        @if(!empty($notification->data['action_url']))
                            <a href="{{ $notification->data['action_url'] }}" class="btn btn-sm btn-outline-secondary mt-2">View Details</a>
                        @endif
                    </div>
                    <div>
                        @if(empty($notification->read_at))
                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-light text-primary" title="Mark as read">
                                    <i class="bi bi-check2-circle fs-5"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="p-4 text-center text-muted">
                <p class="mb-0">You have no notifications.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $notifications->links() }}
</div>
@endsection
