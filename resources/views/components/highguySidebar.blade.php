@php
    $currentUser = Auth::user();
    $role = $currentUser?->role ?? 'pharmacist';
    $requestsLabel = $role === 'procurement' ? 'Approve Requests' : 'Requests';
    $workspaceLabel = match ($role) {
        'admin', 'hgadmin' => 'Administrator',
        'procurement' => 'Procurement Officer',
        default => 'Pharmacist',
    };
@endphp

<aside id="sidebar" class="nit-medical-sidebar">
    <div class="p-3 highguy-sidebar-inner">
        <div class="highguy-sidebar-brand mb-4">
            <div class="highguy-sidebar-logo" aria-hidden="true">
                <img src="{{ asset('images/NIT_logoBg.png') }}" alt="NIT Medical Management System logo"
                    style="width: 32px; height: 32px; border-radius: 6px;">
            </div>
            <div class="highguy-sidebar-brand-text">
                <div class="highguy-sidebar-brand-title">NIT Health</div>
                <div class="highguy-sidebar-brand-subtitle">Medical Inventory</div>
            </div>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard.index') }}"
                    class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('dashboard.medicines.index') }}"
                    class="nav-link {{ request()->routeIs('dashboard.medicines.*') ? 'active' : '' }}">
                    <i class="bi bi-capsule"></i> Medicines
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('dashboard.requests.index') }}"
                    class="nav-link {{ request()->routeIs('dashboard.requests.*') ? 'active' : '' }}">
                    <i class="bi bi-inboxes-fill"></i> {{ $requestsLabel }}
                </a>
            </li>
            @if(in_array($role, ['admin', 'hgadmin', 'procurement'], true))
                <li class="nav-item">
                    <a href="{{ route('dashboard.distributions.index') }}"
                        class="nav-link {{ request()->routeIs('dashboard.distributions.*') ? 'active' : '' }}">
                        <i class="bi bi-truck"></i> Distribution
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard.reports.index') }}"
                        class="nav-link {{ request()->routeIs('dashboard.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-fill"></i> Reports
                    </a>
                </li>
            @elseif($role === 'pharmacist')
                <li class="nav-item">
                    <a href="{{ route('dashboard.reports.index') }}"
                        class="nav-link {{ request()->routeIs('dashboard.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-fill"></i> Reports
                    </a>
                </li>
            @endif

            @if(in_array($role, ['admin', 'hgadmin'], true))
                <li class="nav-item">
                    <a href="{{ route('dashboard.settings.branding.edit') }}"
                        class="nav-link {{ request()->routeIs('dashboard.settings.branding.*') ? 'active' : '' }}">
                        <i class="bi bi-palette-fill"></i> Branding
                    </a>
                </li>
            @endif


            <div class="highguy-sidebar-footer">
                <div class="highguy-sidebar-footer__copy">{{ $workspaceLabel }} workspace</div>
            </div>
    </div>
</aside>

<style>
    .nit-medical-sidebar .nav-link {
        border-radius: 12px;
        margin-bottom: 4px;
        padding: 10px 16px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .nit-medical-sidebar .nav-link:hover {
        background: rgba(var(--color-primary-500-rgb), 0.08);
        color: var(--color-primary-500);
    }

    .nit-medical-sidebar .nav-link.active {
        background: var(--color-primary-500);
        color: var(--color-white);
        box-shadow: 0 8px 16px rgba(var(--color-primary-500-rgb), 0.2);
    }
</style>
