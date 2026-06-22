@extends('layouts.highguyDashboardLayout')

@section('page_header_actions')
<button class="btn btn-outline-primary" onclick="window.print()" data-no-spinner>
    <i class="bi bi-printer me-1"></i> Print
</button>
@endsection

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4 dashboard-page">
    <section class="dashboard-panel hospital-report-document mb-4">
        <div class="hospital-report-document__heading mb-4">
            <img src="{{ asset('images/NIT_logoBg.png') }}" alt="NIT Health Centre logo" class="hospital-report-document__logo">
            <div>
                <div class="hospital-report-document__hospital">NIT Health Centre</div>
                <div class="hospital-report-document__system">Medical Inventory Management System</div>
                <h3 class="hospital-report-document__title">Medicine Usage Report Generation Form</h3>
            </div>
        </div>

        <div class="hospital-report-document__meta mb-4">
            <span>Document Type: Pharmacy Usage Report</span>
            <span>Date: {{ now()->format('d/m/Y') }}</span>
            <span>Prepared By: {{ auth()->user()?->full_name ?? auth()->user()?->name }}</span>
        </div>

        <div class="inventory-toolbar">
            <form method="GET" class="d-flex gap-2 flex-wrap align-items-end">
                <div>
                    <label class="form-label">Month</label>
                    <input type="month" name="month" value="{{ $month ?: now()->format('Y-m') }}" class="form-control">
                </div>
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-calendar3 me-1"></i> Monthly Report
                </button>
            </form>
            <form method="GET" class="d-flex gap-2 flex-wrap align-items-end">
                <div>
                    <label class="form-label">From</label>
                    <input type="date" name="from" value="{{ $from }}" class="form-control">
                </div>
                <div>
                    <label class="form-label">To</label>
                    <input type="date" name="to" value="{{ $to }}" class="form-control">
                </div>
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-funnel me-1"></i> Date Report
                </button>
            </form>
        </div>
        <div class="text-muted small mt-3">
            Showing medicine usage from {{ \Illuminate\Support\Carbon::parse($from)->format('M d, Y') }} to {{ \Illuminate\Support\Carbon::parse($to)->format('M d, Y') }}.
        </div>
    </section>

    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-md-6">
            <article class="dashboard-stat-card dashboard-stat-card--blue">
                <div class="dashboard-stat-card__icon"><i class="bi bi-box-seam"></i></div>
                <div>
                    <span class="dashboard-stat-card__label">Current Stock Units</span>
                    <h2 class="dashboard-stat-card__value">{{ number_format($totalStockValue) }}</h2>
                </div>
            </article>
        </div>
        <div class="col-md-6">
            <article class="dashboard-stat-card dashboard-stat-card--teal">
                <div class="dashboard-stat-card__icon"><i class="bi bi-truck"></i></div>
                <div>
                    <span class="dashboard-stat-card__label">Distributed In Period</span>
                    <h2 class="dashboard-stat-card__value">{{ number_format($distributedCount) }}</h2>
                </div>
            </article>
        </div>
    </div>

    <div class="row g-3 g-xl-4">
        <div class="col-lg-6">
            <section class="dashboard-panel h-100">
                <div class="dashboard-panel__header">
                    <div>
                        <span class="dashboard-panel__eyebrow">Demand</span>
                        <h3 class="dashboard-panel__title">High Usage Medicines</h3>
                    </div>
                </div>
                <div class="inventory-report-list">
                    @forelse($usage as $item)
                        <div class="inventory-report-item">
                            <div>
                                <div class="fw-semibold">{{ $item->medicine?->name }}</div>
                                <div class="text-muted small">{{ $item->medicine?->category }}</div>
                            </div>
                            <strong>{{ number_format($item->total_quantity) }}</strong>
                        </div>
                    @empty
                        <div class="inventory-empty">No usage data for this period.</div>
                    @endforelse
                </div>
            </section>
        </div>
        <div class="col-lg-6">
            <section class="dashboard-panel h-100">
                <div class="dashboard-panel__header">
                    <div>
                        <span class="dashboard-panel__eyebrow">Control</span>
                        <h3 class="dashboard-panel__title">Low Stock Medicines</h3>
                    </div>
                </div>
                <div class="inventory-report-list">
                    @forelse($lowStock as $medicine)
                        <div class="inventory-report-item">
                            <div>
                                <div class="fw-semibold">{{ $medicine->name }}</div>
                                <div class="text-muted small">Reorder level: {{ number_format($medicine->reorder_level) }}</div>
                            </div>
                            <strong>{{ number_format($medicine->quantity) }}</strong>
                        </div>
                    @empty
                        <div class="inventory-empty">No low stock medicines.</div>
                    @endforelse
                </div>
            </section>
        </div>
        <div class="col-lg-6">
            <section class="dashboard-panel h-100">
                <div class="dashboard-panel__header">
                    <div>
                        <span class="dashboard-panel__eyebrow">Expiry</span>
                        <h3 class="dashboard-panel__title">Near Expiry</h3>
                    </div>
                </div>
                <div class="inventory-report-list">
                    @forelse($nearExpiry as $medicine)
                        <div class="inventory-report-item">
                            <div>
                                <div class="fw-semibold">{{ $medicine->name }}</div>
                                <div class="text-muted small">{{ $medicine->batch_number ?? 'No batch' }}</div>
                            </div>
                            <strong>{{ $medicine->expiry_date?->format('M d, Y') }}</strong>
                        </div>
                    @empty
                        <div class="inventory-empty">No near-expiry medicines.</div>
                    @endforelse
                </div>
            </section>
        </div>
        <div class="col-lg-6">
            <section class="dashboard-panel h-100">
                <div class="dashboard-panel__header">
                    <div>
                        <span class="dashboard-panel__eyebrow">Wastage Risk</span>
                        <h3 class="dashboard-panel__title">Expired Medicines</h3>
                    </div>
                </div>
                <div class="inventory-report-list">
                    @forelse($expired as $medicine)
                        <div class="inventory-report-item">
                            <div>
                                <div class="fw-semibold">{{ $medicine->name }}</div>
                                <div class="text-muted small">{{ $medicine->batch_number ?? 'No batch' }}</div>
                            </div>
                            <strong>{{ $medicine->expiry_date?->format('M d, Y') }}</strong>
                        </div>
                    @empty
                        <div class="inventory-empty">No expired medicines.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
<link href="{{ asset('css/medical-inventory.css') }}" rel="stylesheet">
<style>
@media print {
    #main-header, #sidebar, .dashboard-shared-page-header__actions {
        display: none !important;
    }
    .dashboard-page-content {
        margin: 0 !important;
    }
    .dashboard-panel, .dashboard-stat-card {
        box-shadow: none !important;
        break-inside: avoid;
    }
}
</style>
@endpush
