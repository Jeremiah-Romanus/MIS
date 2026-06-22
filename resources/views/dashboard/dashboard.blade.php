@extends('layouts.highguyDashboardLayout')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4 dashboard-page">
    <section class="dashboard-panel inventory-user-panel mb-4">
        <div class="inventory-user-panel__identity">
            @php
                $displayName = $currentUser?->full_name ?? $currentUser?->name ?? 'User';
                $hideSensitive = in_array($currentUser?->role ?? null, ['pharmacist', 'procurement']);
            @endphp
            <div class="inventory-user-panel__avatar dynamic-avatar" aria-label="{{ $displayName }}">
                {{ str($displayName)->substr(0, 2)->upper() }}
            </div>
            <div>
                <span class="dashboard-panel__eyebrow">Signed in as</span>
                <h3 class="inventory-user-panel__name">{{ $displayName }}</h3>
                <div class="inventory-user-panel__meta">
                    <span class="badge inventory-badge text-bg-primary">
                        <i class="bi bi-person-badge me-1"></i> {{ $roleLabel }}
                    </span>
                    @if (!($hideSensitive ?? false))
                        <span class="text-muted">{{ $currentUser?->email }}</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="inventory-user-panel__status">
            <span class="badge inventory-badge text-bg-success">
                <i class="bi bi-shield-check me-1"></i> {{ ucfirst($currentUser?->status ?? 'active') }}
            </span>
            @if (!($hideSensitive ?? false))
                <span class="text-muted small">
                    Last login: {{ $currentUser?->last_login_at?->format('M d, Y h:i A') ?? 'First session' }}
                </span>
            @endif
        </div>
    </section>

    @if(($currentUser?->role ?? null) === 'pharmacist')
        <section class="inventory-role-context mb-4">
            <div>
                <span class="dashboard-panel__eyebrow">Pharmacist Access</span>
                <h3 class="dashboard-panel__title mb-1">{{ $pharmacistWelcome['title'] }}</h3>
                <p class="mb-0 text-muted">{{ $pharmacistWelcome['message'] }}</p>
            </div>
            <span class="badge inventory-badge text-bg-primary">
                <i class="bi bi-capsule-pill me-1"></i> {{ $pharmacistWelcome['unit'] }}
            </span>
        </section>
    @endif

    <div class="row g-3 g-xl-4 mb-4">
        @foreach ($stats as $stat)
            <div class="col-6 col-xxl-3">
                <article class="dashboard-stat-card dashboard-stat-card--{{ $stat['tone'] }}">
                    <div class="dashboard-stat-card__icon">
                        <i class="bi {{ $stat['icon'] }}"></i>
                    </div>
                    <div>
                        <span class="dashboard-stat-card__label">{{ $stat['label'] }}</span>
                        <h2 class="dashboard-stat-card__value">{{ is_numeric($stat['value']) ? number_format($stat['value']) : $stat['value'] }}</h2>
                    </div>
                </article>
            </div>
        @endforeach
    </div>

    @if($summaryTiles !== [])
    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-12">
            <section class="dashboard-panel h-100">
                <div class="row g-3">
                    @foreach ($summaryTiles as $tile)
                        <div class="col-6 col-xl-3">
                            <article class="dashboard-summary-tile">
                                <div class="dashboard-summary-tile__icon">
                                    <i class="bi {{ $tile['icon'] }}"></i>
                                </div>
                                <div>
                                    <span class="dashboard-summary-tile__label">{{ $tile['label'] }}</span>
                                    <div class="dashboard-summary-tile__value">{{ is_numeric($tile['value']) ? number_format($tile['value']) : $tile['value'] }}</div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
    @endif

    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-12">
            <section class="dashboard-panel">
                <div class="dashboard-panel__header">
                    <div>
                        <span class="dashboard-panel__eyebrow">Notifications</span>
                        <h3 class="dashboard-panel__title">Medicine Notifications</h3>
                    </div>
                    <a href="{{ route('dashboard.medicines.index') }}" class="btn btn-sm btn-outline-primary" data-inline-spinner-link>
                        <i class="bi bi-capsule me-1"></i> Medicines
                    </a>
                </div>

                <div class="row g-3">
                    @foreach($medicineNotifications as $notification)
                        <div class="col-lg-4">
                            <article class="dashboard-summary-tile h-100 align-items-start">
                                <div class="dashboard-summary-tile__icon text-{{ $notification['tone'] }}">
                                    <i class="bi {{ $notification['icon'] }}"></i>
                                </div>
                                <div class="w-100">
                                    <span class="dashboard-summary-tile__label">{{ $notification['label'] }}</span>
                                    <div class="dashboard-summary-tile__value">{{ number_format($notification['count']) }}</div>
                                    <div class="mt-3">
                                        @forelse($notification['items'] as $medicine)
                                            <a href="{{ route('dashboard.medicines.index', ['search' => $medicine->name]) }}" class="d-flex justify-content-between gap-2 text-decoration-none text-dark small py-1 border-top">
                                                <span>{{ $medicine->name }}</span>
                                                <span class="text-muted">{{ $medicine->expiry_date?->format('M d, Y') ?? ucfirst($medicine->status) }}</span>
                                            </a>
                                        @empty
                                            <div class="text-muted small border-top pt-2">No items.</div>
                                        @endforelse
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>

    @if (($currentUser?->role ?? null) === 'pharmacist')
        @php
            $requestStatusLabels = [
                'pending' => 'Pending',
                'approved' => 'Accepted',
                'rejected' => 'Rejected',
                'fulfilled' => 'Fulfilled',
            ];
            $requestStatusBadge = fn (string $status) => match ($status) {
                'approved' => 'success',
                'rejected' => 'danger',
                'fulfilled' => 'secondary',
                default => 'warning',
            };
        @endphp
        <section class="dashboard-panel mb-4">
            <div class="dashboard-panel__header">
                <div>
                    <span class="dashboard-panel__eyebrow">Pharmacist Workspace</span>
                    <h3 class="dashboard-panel__title">Medicine Management</h3>
                </div>
            </div>

            <ul class="nav nav-tabs inventory-dashboard-tabs" id="pharmacistDashboardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pharmacist-medicines-tab" data-bs-toggle="tab" data-bs-target="#pharmacist-medicines" type="button" role="tab" aria-controls="pharmacist-medicines" aria-selected="true">
                        <i class="bi bi-capsule me-1"></i> Medicines
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pharmacist-requests-tab" data-bs-toggle="tab" data-bs-target="#pharmacist-requests" type="button" role="tab" aria-controls="pharmacist-requests" aria-selected="false">
                        <i class="bi bi-send-plus me-1"></i> Request Medicine
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pharmacist-reports-tab" data-bs-toggle="tab" data-bs-target="#pharmacist-reports" type="button" role="tab" aria-controls="pharmacist-reports" aria-selected="false">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i> Reports
                    </button>
                </li>
            </ul>

            <div class="tab-content inventory-dashboard-tab-content" id="pharmacistDashboardTabContent">
                <div class="tab-pane fade show active" id="pharmacist-medicines" role="tabpanel" aria-labelledby="pharmacist-medicines-tab" tabindex="0">
                    <div class="inventory-toolbar mb-3">
                        <div>
                            <h4 class="dashboard-activity-title mb-1">All Medicines</h4>
                            <div class="text-muted small">Complete medicine stock managed by the pharmacy unit.</div>
                        </div>
                        <a href="{{ route('dashboard.medicines.index') }}" class="btn btn-sm btn-outline-primary" data-inline-spinner-link>
                            <i class="bi bi-list-ul me-1"></i> View All
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table inventory-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Stock</th>
                                    <th>Expiry</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dashboardMedicines as $medicine)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $medicine->name }}</div>
                                            <div class="text-muted small">{{ $medicine->category }} . {{ $medicine->dosage_form }} {{ $medicine->strength }}</div>
                                        </td>
                                        <td>{{ number_format($medicine->quantity) }} {{ $medicine->unit }}</td>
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
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="inventory-empty">No medicines recorded yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="pharmacist-requests" role="tabpanel" aria-labelledby="pharmacist-requests-tab" tabindex="0">
                    <div class="inventory-toolbar mb-3">
                        <div>
                            <h4 class="dashboard-activity-title mb-1">Medicine Requests</h4>
                            <div class="text-muted small">Request medicines from store through the Procurement Officer.</div>
                        </div>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#dashboardRequestModal">
                            <i class="bi bi-send-plus me-1"></i> New Request
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table inventory-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Quantity</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Decision Note</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pharmacistRequests as $requestItem)
                                    <tr @class(['inventory-request-row--accepted' => $requestItem->status === 'approved'])>
                                        <td>{{ $requestItem->medicine?->name }}</td>
                                        <td>{{ number_format($requestItem->quantity_requested) }}</td>
                                        <td><span class="badge inventory-badge text-bg-light">{{ ucfirst($requestItem->priority) }}</span></td>
                                        <td><span class="badge inventory-badge text-bg-{{ $requestStatusBadge($requestItem->status) }}">{{ $requestStatusLabels[$requestItem->status] ?? ucfirst($requestItem->status) }}</span></td>
                                        <td>
                                            @if($requestItem->status === 'rejected')
                                                <span class="text-danger small">{{ $requestItem->review_note ?? 'No reason provided.' }}</span>
                                            @elseif($requestItem->status === 'approved')
                                                <span class="text-success small">Approved quantity: {{ number_format((int) $requestItem->quantity_approved) }}</span>
                                            @else
                                                <span class="text-muted small">Awaiting Procurement Officer review</span>
                                            @endif
                                        </td>
                                        <td>{{ $requestItem->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="inventory-empty">No requests submitted yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="pharmacist-reports" role="tabpanel" aria-labelledby="pharmacist-reports-tab" tabindex="0">
                    <div class="hospital-report-document">
                        <div class="hospital-report-document__heading mb-4">
                            <img src="{{ asset('images/NIT_logoBg.png') }}" alt="NIT Health Centre logo" class="hospital-report-document__logo">
                            <div>
                                <div class="hospital-report-document__hospital">NIT Health Centre</div>
                                <div class="hospital-report-document__system">Medical Inventory Management System</div>
                                <h4 class="hospital-report-document__title">Medicine Usage Report Generation Form</h4>
                            </div>
                        </div>
                        <div class="hospital-report-document__meta mb-4">
                            <span>Document Type: Pharmacy Usage Report</span>
                            <span>Date: {{ now()->format('d/m/Y') }}</span>
                            <span>Prepared By: {{ auth()->user()?->full_name ?? auth()->user()?->name }}</span>
                        </div>
                        <div class="inventory-toolbar mb-3">
                            <div>
                                <h4 class="dashboard-activity-title mb-1">Usage Reports</h4>
                                <div class="text-muted small">Generate medicine usage report by month or custom date range.</div>
                            </div>
                        </div>
                        <form method="GET" action="{{ route('dashboard.reports.index') }}" class="inventory-report-generator mb-3">
                            <div>
                                <label class="form-label">Month</label>
                                <input type="month" name="month" value="{{ $reportMonth }}" class="form-control" required>
                            </div>
                            <div class="inventory-report-generator__actions">
                                <button type="submit" class="btn btn-primary" data-loading-text="Generating...">
                                    <i class="bi bi-calendar3 me-1"></i> Monthly Report
                                </button>
                            </div>
                        </form>
                        <form method="GET" action="{{ route('dashboard.reports.index') }}" class="inventory-report-generator">
                            <div>
                                <label class="form-label">From</label>
                                <input type="date" name="from" value="{{ $reportFrom }}" class="form-control" required>
                            </div>
                            <div>
                                <label class="form-label">To</label>
                                <input type="date" name="to" value="{{ $reportTo }}" class="form-control" required>
                            </div>
                            <div class="inventory-report-generator__actions">
                                <button type="submit" class="btn btn-primary" data-loading-text="Generating...">
                                    <i class="bi bi-file-earmark-bar-graph me-1"></i> Date Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <div class="modal fade" id="dashboardRequestModal" tabindex="-1" aria-hidden="true">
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
                                @foreach($requestableMedicines as $medicine)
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
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" data-loading-text="Submitting...">
                            <i class="bi bi-send me-1"></i> Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($showOperationalPanels)
    <div class="row g-3 g-xl-4">

        <div class="col-12">
            <section class="dashboard-panel h-100">
                <div class="dashboard-panel__header">
                    <div>
                        <span class="dashboard-panel__eyebrow">Usage Pattern</span>
                        <h3 class="dashboard-panel__title">Monthly Medicine Distribution</h3>
                    </div>
                    <a href="{{ route('dashboard.reports.index') }}" class="btn btn-sm btn-outline-primary" data-inline-spinner-link>
                        <i class="bi bi-bar-chart me-1"></i> Reports
                    </a>
                </div>
                <div style="position: relative; height: 280px;">
                    <canvas id="usageChart"></canvas>
                </div>
            </section>
        </div>
    </div>

    <div class="row g-3 g-xl-4 mt-1">
        <div class="col-12">
            <section class="dashboard-panel">
                <div class="dashboard-panel__header">
                    <div>
                        <span class="dashboard-panel__eyebrow">Request Flow</span>
                        <h3 class="dashboard-panel__title">{{ auth()->user()?->role === 'procurement' ? 'Requests Awaiting Approval' : 'Recent Inventory Requests' }}</h3>
                    </div>
                    <a href="{{ route('dashboard.requests.index') }}" class="btn btn-sm btn-outline-primary" data-inline-spinner-link>
                        <i class="bi bi-inboxes me-1"></i> {{ $requestsLabel }}
                    </a>
                </div>
                <div class="table-responsive">
                    @php
                        $showRecentRequester = ($currentUser?->role ?? null) !== 'procurement';
                    @endphp
                    <table class="table inventory-table mb-0">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                @if($showRecentRequester)
                                    <th>Requester</th>
                                @endif
                                <th>Qty</th>
                                <th>Priority</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentRequests as $requestItem)
                                <tr @class(['inventory-request-row--accepted' => $requestItem->status === 'approved'])>
                                    <td>{{ $requestItem->medicine?->name }}</td>
                                    @if($showRecentRequester)
                                        <td>{{ $requestItem->requester?->full_name ?? $requestItem->requester?->name }}</td>
                                    @endif
                                    <td>{{ number_format($requestItem->quantity_requested) }}</td>
                                    <td><span class="badge inventory-badge text-bg-light">{{ ucfirst($requestItem->priority) }}</span></td>
                                    <td>
                                        <span class="badge inventory-badge text-bg-{{ $requestItem->status === 'pending' ? 'warning' : ($requestItem->status === 'approved' ? 'success' : ($requestItem->status === 'rejected' ? 'danger' : 'secondary')) }}">
                                            {{ $requestItem->status === 'approved' ? 'Accepted' : ucfirst($requestItem->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="{{ $showRecentRequester ? 5 : 4 }}" class="inventory-empty">No requests submitted yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
<link href="{{ asset('css/medical-inventory.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('usageChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Distributed units',
                data: @json($usageSeries),
                borderRadius: 8,
                backgroundColor: getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim() || '#2563eb'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true }
            }
        }
    });
});
</script>
@endpush