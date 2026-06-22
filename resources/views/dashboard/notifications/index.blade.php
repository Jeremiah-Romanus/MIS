@extends('layouts.highguyDashboardLayout')

@section('page_header_actions')
    <form method="POST" action="{{ route('dashboard.notifications.mark-all-read') }}">
        @csrf
        <button class="btn btn-outline-primary" type="submit">
            <i class="bi bi-check2-all me-1"></i> Mark all read
        </button>
    </form>
@endsection

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4 dashboard-page">
    <section class="dashboard-panel">
        <div class="dashboard-panel__header">
            <div>
                <span class="dashboard-panel__eyebrow">Request Updates</span>
                <h3 class="dashboard-panel__title">Notification Inbox</h3>
            </div>
        </div>

        <div class="inventory-report-list">
            @forelse($notifications as $notification)
                @php($data = $notification->data ?? [])
                <a href="{{ route('dashboard.notifications.show', $notification->id) }}" class="inventory-notification-item text-decoration-none">
                    <div class="inventory-notification-item__icon {{ $notification->read_at ? '' : 'is-unread' }}">
                        <i class="bi {{ ($data['status'] ?? '') === 'approved' ? 'bi-check2-circle' : ((($data['status'] ?? '') === 'rejected') ? 'bi-x-circle' : 'bi-inbox') }}"></i>
                    </div>
                    <div class="inventory-notification-item__body">
                        <div class="d-flex justify-content-between gap-3 flex-wrap">
                            <strong>{{ $data['title'] ?? 'Notification' }}</strong>
                            <span class="text-muted small">{{ $notification->created_at?->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted small mt-1">{{ $data['message'] ?? 'No message available.' }}</div>
                        @if(!empty($data['review_note']))
                            <div class="inventory-notification-item__note mt-2">
                                <strong>Reason:</strong> {{ $data['review_note'] }}
                            </div>
                        @endif
                    </div>
                    <span class="badge inventory-badge text-bg-{{ $notification->read_at ? 'light' : 'primary' }}">
                        {{ $notification->read_at ? 'Read' : 'Unread' }}
                    </span>
                </a>
            @empty
                <div class="inventory-empty">No notifications yet.</div>
            @endforelse
        </div>

        <div class="mt-3">
            {{ $notifications->links() }}
        </div>
    </section>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
<link href="{{ asset('css/medical-inventory.css') }}" rel="stylesheet">
@endpush
