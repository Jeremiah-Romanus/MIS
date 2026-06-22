@extends('layouts.highguyDashboardLayout')

@php
    $currentRole = auth()->user()?->role;
    $isProcurementUser = in_array($currentRole, ['admin', 'hgadmin', 'procurement'], true);
    $isPharmacistUser = $currentRole === 'pharmacist';
    $statusLabels = [
        'pending' => 'Pending',
        'approved' => 'Accepted',
        'rejected' => 'Rejected',
        'fulfilled' => 'Fulfilled',
    ];
    $statusBadge = fn (string $status) => match ($status) {
        'approved' => 'success',
        'rejected' => 'danger',
        'fulfilled' => 'secondary',
        default => 'warning',
    };
@endphp

@section('page_header_actions')
@if(auth()->user()?->role !== 'procurement')
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#requestCreateModal">
        <i class="bi bi-send-plus me-1"></i> New Request
    </button>
@endif
@endsection

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4 dashboard-page">
    <section class="dashboard-panel">
        <form method="GET" class="inventory-toolbar mb-3">
            <select name="status" class="form-select" style="max-width: 220px;">
                <option value="">All requests</option>
                @foreach (['pending', 'approved', 'rejected', 'fulfilled'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary" type="submit">
                <i class="bi bi-funnel me-1"></i> Apply
            </button>
        </form>

        <div class="table-responsive">
            <table class="table inventory-table align-middle">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        @unless($isPharmacistUser || $isProcurementUser)
                            <th>Requester</th>
                        @endunless
                        <th>Quantity</th>
                        <th>Priority</th>
                        <th>Status</th>
                        @if($isPharmacistUser)
                            <th>Decision Note</th>
                        @endif
                        @if($isProcurementUser)
                            <th class="text-end">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $requestItem)
                        <tr @class(['inventory-request-row--accepted' => $requestItem->status === 'approved'])>
                            <td>
                                <div class="fw-semibold">{{ $requestItem->medicine?->name }}</div>
                                <div class="text-muted small">Available: {{ number_format($requestItem->medicine?->quantity ?? 0) }}</div>
                            </td>
                            @unless($isPharmacistUser || $isProcurementUser)
                                <td>{{ $requestItem->requester?->full_name ?? $requestItem->requester?->name }}</td>
                            @endunless
                            <td>
                                {{ number_format($requestItem->quantity_requested) }}
                                @if($requestItem->quantity_approved)
                                    <div class="text-muted small">Approved: {{ number_format($requestItem->quantity_approved) }}</div>
                                @endif
                            </td>
                            <td><span class="badge inventory-badge text-bg-light">{{ ucfirst($requestItem->priority) }}</span></td>
                            <td><span class="badge inventory-badge text-bg-{{ $statusBadge($requestItem->status) }}">{{ $statusLabels[$requestItem->status] ?? ucfirst($requestItem->status) }}</span></td>
                            @if($isPharmacistUser)
                                <td>
                                    @if($requestItem->status === 'rejected')
                                        <span class="text-danger small">{{ $requestItem->review_note ?? 'No reason provided.' }}</span>
                                    @elseif($requestItem->status === 'approved')
                                        <span class="text-success small">Accepted. Approved quantity: {{ number_format((int) $requestItem->quantity_approved) }}</span>
                                    @else
                                        <span class="text-muted small">Awaiting Procurement Officer review</span>
                                    @endif
                                </td>
                            @endif
                            @if($isProcurementUser)
                                <td class="text-end">
                                    @if($requestItem->status !== 'fulfilled')
                                        <button class="btn btn-outline-primary inventory-action-btn" title="{{ $requestItem->status === 'pending' ? 'Review request' : 'Edit decision' }}" aria-label="{{ $requestItem->status === 'pending' ? 'Review request' : 'Edit decision' }}" data-bs-toggle="modal" data-bs-target="#reviewRequest{{ $requestItem->id }}">
                                            <i class="bi {{ $requestItem->status === 'pending' ? 'bi-clipboard-check' : 'bi-pencil-square' }}"></i>
                                        </button>
                                    @endif
                                    @if($requestItem->status === 'approved')
                                        <button class="btn btn-outline-success inventory-action-btn" title="Fulfill request" aria-label="Fulfill request" data-bs-toggle="modal" data-bs-target="#fulfillRequest{{ $requestItem->id }}">
                                            <i class="bi bi-truck"></i>
                                        </button>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        @php($emptyColumns = 4 + ((! $isPharmacistUser && ! $isProcurementUser) ? 1 : 0) + ($isPharmacistUser ? 1 : 0) + ($isProcurementUser ? 1 : 0))
                        <tr><td colspan="{{ $emptyColumns }}" class="inventory-empty">No inventory requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $requests->links() }}
    </section>
</div>

@if(auth()->user()?->role !== 'procurement')
    <div class="modal fade" id="requestCreateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="{{ route('dashboard.requests.store') }}" class="modal-content hospital-request-document">
                @csrf
                <div class="modal-header hospital-request-document__modal-header">
                    <div class="hospital-request-document__heading">
                        <img src="{{ asset('images/NIT_logoBg.png') }}" alt="NIT Health Centre logo" class="hospital-request-document__logo">
                        <div>
                            <div class="hospital-request-document__hospital">NIT Health Centre</div>
                            <div class="hospital-request-document__system">Medical Inventory Management System</div>
                            <h5 class="hospital-request-document__title">Medicine Requisition Form</h5>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="hospital-request-document__meta mb-4">
                        <span>Document Type: Pharmacy Store Request</span>
                        <span>Date: {{ now()->format('d/m/Y') }}</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Medicine</label>
                        <select name="medicine_id" class="form-select" required>
                            <option value="">Select medicine</option>
                            @foreach($medicines as $medicine)
                                <option value="{{ $medicine->id }}">{{ $medicine->name }} ({{ number_format($medicine->quantity) }} {{ $medicine->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity requested</label>
                        <input type="number" min="1" name="quantity_requested" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="normal">Normal</option>
                            <option value="urgent">Urgent</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Reason</label>
                        <textarea name="reason" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Cancel</button>
                    <button type="submit" class="btn btn-primary" data-loading-text="Submitting..."><i class="bi bi-send me-1"></i> Submit Request</button>
                </div>
            </form>
        </div>
    </div>
@endif

@foreach ($requests as $requestItem)
    @if($isProcurementUser && $requestItem->status !== 'fulfilled')
        <div class="modal fade" id="reviewRequest{{ $requestItem->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('dashboard.requests.review', $requestItem) }}" class="modal-content">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $requestItem->status === 'pending' ? 'Review Request' : 'Edit Request Decision' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-light border">
                            <div class="fw-semibold">{{ $requestItem->medicine?->name }}</div>
                            <div class="small text-muted">Requested quantity: {{ number_format($requestItem->quantity_requested) }} . Current status: {{ $statusLabels[$requestItem->status] ?? ucfirst($requestItem->status) }}</div>
                        </div>
                        @if($requestItem->status !== 'pending')
                            <div class="alert alert-info border-0 small">
                                <i class="bi bi-arrow-repeat me-1"></i>
                                Update this decision to change an accepted request to rejected, or a rejected request to accepted.
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Decision</label>
                            <select name="status" class="form-select" required>
                                <option value="approved" @selected($requestItem->status === 'approved')>Accept request</option>
                                <option value="rejected" @selected($requestItem->status === 'rejected')>Reject request</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity approved</label>
                            <input type="number" min="1" max="{{ $requestItem->quantity_requested }}" name="quantity_approved" class="form-control" value="{{ $requestItem->quantity_approved ?? $requestItem->quantity_requested }}">
                        </div>
                        <div>
                            <label class="form-label">Review note / rejection reason</label>
                            <textarea name="review_note" class="form-control" rows="3" placeholder="Required when rejecting. Explain clearly so the pharmacist understands the decision.">{{ $requestItem->review_note }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Cancel</button>
                        <button type="submit" class="btn btn-primary" data-loading-text="Saving..."><i class="bi bi-check2-circle me-1"></i> Save Review</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($requestItem->status === 'approved')
        <div class="modal fade" id="fulfillRequest{{ $requestItem->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('dashboard.requests.fulfill', $requestItem) }}" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Fulfill Approved Request</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-light border">
                            {{ $requestItem->medicine?->name }} . Approved quantity: {{ number_format($requestItem->quantity_approved) }}
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Recipient unit</label>
                            <input name="recipient_unit" class="form-control" value="Pharmacy Unit" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Distribution date</label>
                            <input type="date" name="distributed_on" class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>
                        <div>
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Cancel</button>
                        <button type="submit" class="btn btn-success" data-loading-text="Distributing..."><i class="bi bi-truck me-1"></i> Fulfill</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endforeach
@endsection

@push('styles')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
<link href="{{ asset('css/medical-inventory.css') }}" rel="stylesheet">
@endpush
