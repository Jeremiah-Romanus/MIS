@extends('layouts.highguyDashboardLayout')

@section('page_header_actions')
    <a href="{{ route('dashboard.notifications.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left me-1"></i> Back to Inbox
    </a>
@endsection

@section('content')
@php($data = $notification->data ?? [])
@php($statusLabel = ($data['status'] ?? '') === 'approved' ? 'Accepted' : ucfirst($data['status'] ?? 'update'))
<div class="container-fluid px-3 px-lg-4 py-4 dashboard-page">
    <section class="dashboard-panel">
        <div class="dashboard-panel__header">
            <div>
                <span class="dashboard-panel__eyebrow">Notification Details</span>
                <h3 class="dashboard-panel__title">{{ $data['title'] ?? 'Notification' }}</h3>
            </div>
            <span class="badge inventory-badge text-bg-{{ ($data['status'] ?? '') === 'approved' ? 'success' : ((($data['status'] ?? '') === 'rejected') ? 'danger' : 'primary') }}">
                {{ $statusLabel }}
            </span>
        </div>

        <p class="text-muted mb-4">{{ $data['message'] ?? 'No message available.' }}</p>

        <div class="inventory-notification-detail-grid">
            <div>
                <span>Medicine</span>
                <strong>{{ $data['medicine'] ?? 'Not specified' }}</strong>
            </div>
            <div>
                <span>Requested Quantity</span>
                <strong>{{ isset($data['quantity_requested']) ? number_format((int) $data['quantity_requested']) : 'N/A' }}</strong>
            </div>
            <div>
                <span>Approved Quantity</span>
                <strong>{{ isset($data['quantity_approved']) ? number_format((int) $data['quantity_approved']) : 'N/A' }}</strong>
            </div>
            <div>
                <span>Reviewed By</span>
                <strong>{{ $data['reviewed_by'] ?? 'Pending review' }}</strong>
            </div>
        </div>

        @if(!empty($data['review_note']))
            <div class="alert alert-warning mt-4 mb-0">
                <strong>Rejection reason:</strong> {{ $data['review_note'] }}
            </div>
        @endif

        @if(!empty($data['action_url']))
            <div class="mt-4">
                <a href="{{ $data['action_url'] }}" class="btn btn-primary" data-inline-spinner-link>
                    <i class="bi bi-inboxes me-1"></i> Open Request
                </a>
            </div>
        @endif
    </section>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
<link href="{{ asset('css/medical-inventory.css') }}" rel="stylesheet">
@endpush
