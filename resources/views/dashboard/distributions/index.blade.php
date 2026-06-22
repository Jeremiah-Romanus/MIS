@extends('layouts.highguyDashboardLayout')

@section('page_header_actions')
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#distributionCreateModal">
    <i class="bi bi-truck me-1"></i> Record Distribution
</button>
@endsection

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4 dashboard-page">
    <section class="dashboard-panel">
        <form method="GET" class="inventory-toolbar mb-3">
            <div class="d-flex gap-2 flex-wrap">
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <button class="btn btn-outline-primary" type="submit">
                <i class="bi bi-calendar-range me-1"></i> Filter
            </button>
        </form>

        <div class="table-responsive">
            <table class="table inventory-table align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Medicine</th>
                        <th>Quantity</th>
                        <th>Recipient Unit</th>
                        <th>Distributed By</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($distributions as $distribution)
                        <tr>
                            <td>{{ $distribution->distributed_on->format('M d, Y') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $distribution->medicine?->name }}</div>
                                <div class="text-muted small">{{ $distribution->medicine?->batch_number }}</div>
                            </td>
                            <td>{{ number_format($distribution->quantity) }} {{ $distribution->medicine?->unit }}</td>
                            <td>{{ $distribution->recipient_unit }}</td>
                            <td>{{ $distribution->distributor?->full_name ?? $distribution->distributor?->name }}</td>
                            <td class="text-muted">{{ $distribution->notes ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="inventory-empty">No distribution records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $distributions->links() }}
    </section>
</div>

<div class="modal fade" id="distributionCreateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('dashboard.distributions.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Record Distribution</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Medicine</label>
                    <select name="medicine_id" class="form-select" required>
                        <option value="">Select medicine</option>
                        @foreach($medicines as $medicine)
                            <option value="{{ $medicine->id }}">{{ $medicine->name }} ({{ number_format($medicine->quantity) }} {{ $medicine->unit }} available)</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" min="1" name="quantity" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Recipient unit</label>
                    <input name="recipient_unit" class="form-control" placeholder="e.g. Outpatient Pharmacy" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Distribution date</label>
                    <input type="date" name="distributed_on" class="form-control" value="{{ now()->toDateString() }}" required>
                </div>
                <div>
                    <label class="form-label">Notes</label>
                    <textarea name="notes" rows="3" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Cancel</button>
                <button type="submit" class="btn btn-primary" data-loading-text="Recording..."><i class="bi bi-check2-circle me-1"></i> Record</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
<link href="{{ asset('css/medical-inventory.css') }}" rel="stylesheet">
@endpush
