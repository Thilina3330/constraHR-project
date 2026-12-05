@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    <h3 class="fw-bold mb-4" style="color: #0B1F3A;">Notifications</h3>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <ul class="list-group list-group-flush">
                @forelse($notifications as $notification)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold" style="color: #0B1F3A;">{{ $notification->title ?? $notification->action ?? 'System Update' }}</div>
                            <div class="text-muted small">{{ $notification->description ?? '' }}</div>
                        </div>
                        <span class="text-muted small">{{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">No notifications yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
