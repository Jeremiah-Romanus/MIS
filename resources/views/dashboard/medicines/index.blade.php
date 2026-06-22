@extends('layouts.highguyDashboardLayout')

@section('page_header_actions')
@if(in_array(auth()->user()?->role, ['admin', 'hgadmin', 'procurement'], true))
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#medicineCreateModal">
        <i class="bi bi-plus-circle me-1"></i> Add Medicine
    </button>
@endif
@endsection

@section('content')
@php
    $canManageMedicines = in_array(auth()->user()?->role, ['admin', 'hgadmin', 'procurement'], true);
    $roleLabel = match (auth()->user()?->role ?? 'pharmacist') {
        'procurement' => 'Procurement Officer',
        'pharmacist' => 'Pharmacist',
        default => str(auth()->user()?->role ?? 'pharmacist')->replace('_', ' ')->title(),
    };
@endphp

<div class="container-fluid px-3 px-lg-4 py-4 dashboard-page">
    <section class="dashboard-panel">
        <div class="inventory-role-context mb-3">
            <div>
                <span class="dashboard-panel__eyebrow">Current Workspace</span>
                <strong>{{ auth()->user()?->full_name ?? auth()->user()?->name }}</strong>
            </div>
            <span class="badge inventory-badge text-bg-primary">
                <i class="bi bi-person-badge me-1"></i> {{ $roleLabel }}
            </span>
        </div>

        <form method="GET" class="inventory-toolbar mb-3">
            <div class="d-flex gap-2 flex-wrap">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" style="max-width: 280px;" placeholder="Search medicines">
                <select name="status" class="form-select" style="max-width: 180px;">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    <option value="low" @selected(request('status') === 'low')>Low stock</option>
                    <option value="near-expiry" @selected(request('status') === 'near-expiry')>Near expiry</option>
                    <option value="expired" @selected(request('status') === 'expired')>Expired</option>
                </select>
            </div>
            <button class="btn btn-outline-primary" type="submit">
                <i class="bi bi-search me-1"></i> Filter
            </button>
        </form>

        <div class="table-responsive">
            <table class="table inventory-table align-middle">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Batch</th>
                        <th>Stock</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        @if($canManageMedicines)
                            <th class="text-end">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medicines as $medicine)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $medicine->name }}</div>
                                <div class="text-muted small">{{ $medicine->category }} . {{ $medicine->dosage_form }} {{ $medicine->strength }}</div>
                            </td>
                            <td>{{ $medicine->batch_number ?? 'N/A' }}</td>
                            <td>
                                <div class="fw-semibold">{{ number_format($medicine->quantity) }} {{ $medicine->unit }}</div>
                                <div class="text-muted small">Reorder at {{ number_format($medicine->reorder_level) }}</div>
                            </td>
                            <td>{{ $medicine->expiry_date?->format('M d, Y') ?? 'Not set' }}</td>
                            <td>
                                @php
                                    $availability = $medicine->availabilityStatus();
                                    $availabilityBadge = match ($availability) {
                                        'Available' => 'success',
                                        'Low stock', 'Near expiry' => 'warning',
                                        'Expired', 'Out of stock' => 'danger',
                                        default => 'secondary',
                                    };
                                @endphp
                                <span class="badge inventory-badge text-bg-{{ $availabilityBadge }}">{{ $availability }}</span>
                            </td>
                            @if($canManageMedicines)
                                <td class="text-end">
                                    <button class="btn btn-outline-secondary inventory-action-btn" title="Edit medicine" data-bs-toggle="modal" data-bs-target="#medicineEditModal{{ $medicine->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-outline-danger inventory-action-btn" title="Archive medicine" data-confirm-action="#archiveMedicine{{ $medicine->id }}" data-confirm-message="Archive {{ $medicine->name }}?">
                                        <i class="bi bi-archive"></i>
                                    </button>
                                    <form id="archiveMedicine{{ $medicine->id }}" method="POST" action="{{ route('dashboard.medicines.destroy', $medicine) }}" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ $canManageMedicines ? 6 : 5 }}" class="inventory-empty">No medicine records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $medicines->links() }}
    </section>
</div>

@if($canManageMedicines)
    @include('dashboard.medicines.partials.form-modal', ['modalId' => 'medicineCreateModal', 'title' => 'Add Medicine', 'action' => route('dashboard.medicines.store'), 'method' => 'POST', 'medicine' => null])

    @foreach ($medicines as $medicine)
        @include('dashboard.medicines.partials.form-modal', ['modalId' => 'medicineEditModal'.$medicine->id, 'title' => 'Edit Medicine', 'action' => route('dashboard.medicines.update', $medicine), 'method' => 'PUT', 'medicine' => $medicine])
    @endforeach
@endif
@endsection

@push('styles')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
<link href="{{ asset('css/medical-inventory.css') }}" rel="stylesheet">
@endpush
