<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>NIT Medical Management System | NIT Health Centre</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/rootcolor.css') }}" rel="stylesheet">
    <link href="{{ asset('css/highguyHeader.css') }}" rel="stylesheet">
    <link href="{{ asset('css/highguySidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/highguyLayout.css') }}" rel="stylesheet">
    @include('partials.branding-theme')
    @stack('styles')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body data-disable-navigation-overlay="1">
    @php
        $dashboardUserRole = Auth::user()?->role;
        $pageHeader = match (true) {
            request()->is('dashboard') || request()->routeIs('dashboard.index') => [
                'title' => 'Inventory Dashboard',
                'subtitle' => $dashboardUserRole === 'pharmacist'
                    ? 'Review medicine stock, low stock, near-expiry, units in stock, and expired items.'
                    : 'Track approvals, distribution, medicine usage, expiry risks, and internal requests.',
            ],
            request()->is('dashboard/medicines*') => [
                'title' => 'Medicine Records',
                'subtitle' => 'Manage batches, stock quantities, reorder levels, suppliers, and expiry dates.',
            ],
            request()->is('dashboard/requests*') => [
                'title' => $dashboardUserRole === 'procurement' ? 'Approve Requests' : 'Inventory Requests',
                'subtitle' => $dashboardUserRole === 'procurement'
                    ? 'Review Pharmacist requests, approve valid quantities, and fulfill approved medicine movement.'
                    : 'Coordinate pharmacy requests with Procurement Officer review and distribution.',
            ],
            request()->is('dashboard/distributions*') => [
                'title' => 'Medicine Distribution',
                'subtitle' => 'Record internal medicine movement and keep stock balances accurate.',
            ],
            request()->is('dashboard/reports*') => [
                'title' => 'Inventory Reports',
                'subtitle' => 'Review usage patterns, low stock, expired items, and high-demand medicines.',
            ],
            request()->is('dashboard/notifications*') => [
                'title' => 'Notifications',
                'subtitle' => 'Review alerts and system updates for your account.',
            ],
            request()->is('dashboard/profile*') => [
                'title' => 'User Profile',
                'subtitle' => 'Manage your account information and preferences.',
            ],
            request()->is('dashboard/settings*') => [
                'title' => 'System Settings',
                'subtitle' => 'Adjust your application behavior and personal settings.',
            ],
            default => [
                'title' => 'User Panel',
                'subtitle' => 'Manage your activities from this workspace.',
            ],
        };
    @endphp

    @include('components.highguyHeader')
    @include('components.highguySidebar')

    <main class="dashboard-page-content" @if($pageHeader) data-dashboard-page-header="true" @endif>
        @if ($pageHeader)
            <div class="px-3 px-lg-4 pt-4">
                <section class="dashboard-shared-page-header">
                    <div class="dashboard-shared-page-header__content">
                        <x-highguy-page-header :title="$pageHeader['title']" :subtitle="$pageHeader['subtitle']" />
                    </div>

                    @hasSection('page_header_actions')
                        <div class="dashboard-shared-page-header__actions">
                            @yield('page_header_actions')
                        </div>
                    @endif
                </section>
            </div>
        @endif

        <div class="dashboard-page-body">
            @yield('content')
        </div>
    </main>

    <style>
        .dashboard-shared-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.4rem 0 1.1rem;
            margin-bottom: 1.2rem;
            border-bottom: 1px solid rgba(var(--color-primary-500-rgb), 0.18);
        }
        .dashboard-shared-page-header__content {
            min-width: 0;
            flex: 1 1 auto;
        }
        .dashboard-shared-page-header__actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.75rem;
            flex-shrink: 0;
        }
        .highguy-shared-page-header__title {
            margin: 0;
            font-size: clamp(1.2rem, 1.5vw, 1.5rem);
            line-height: 1.25;
            font-weight: 700;
            color: var(--color-primary-600);
            letter-spacing: 0.01em;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
        }

        .highguy-shared-page-header__subtitle {
            max-width: 760px;
            margin: 0.45rem 0 0;
            color: var(--color-slate-500);
            font-size: 0.85rem;
            line-height: 1.55;
        }
        .dashboard-page-content[data-dashboard-page-header="true"] .dashboard-page-body > .container:first-child > :is(h1, h2, h3, h4):first-child {
            display: none !important;
        }
        @media (max-width: 768px) {
            .dashboard-shared-page-header {
                flex-direction: column;
                align-items: stretch;
                padding-bottom: 1rem;
            }
            .dashboard-shared-page-header__actions {
                justify-content: flex-start;
                flex-wrap: wrap;
            }
            .highguy-shared-page-header__subtitle {
                font-size: 0.8rem;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/highguySidebar.js') }}"></script>
    <script src="{{ asset('js/highguyButtonSpinner.js') }}"></script>
    <script src="{{ asset('js/highguyAlerts.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-confirm-action]').forEach((button) => {
                button.addEventListener('click', () => {
                    const form = document.querySelector(button.dataset.confirmAction);
                    if (form && confirm(button.dataset.confirmMessage || 'Are you sure?')) {
                        form.requestSubmit();
                    }
                });
            });
        });
    </script>
    @yield('scripts')

    @if (session('success') && ! View::hasSection('disable_success_swal'))
        <script>
            if (typeof showSystemAlert === 'function') {
                showSystemAlert({
                    theme: 'success',
                    title: 'Action completed',
                    text: @js(session('success')),
                    timer: 2600,
                    showConfirmButton: false
                });
            }
        </script>
    @endif

    @if (session('error'))
        <script>
            if (typeof showSystemAlert === 'function') {
                showSystemAlert({
                    theme: 'danger',
                    title: 'Something went wrong',
                    text: @js(session('error')),
                    showConfirmButton: true,
                    confirmButtonText: '<i class="bi bi-arrow-repeat me-1"></i> OK'
                });
            }
        </script>
    @endif

    @if ($errors->any())
        <script>
            if (typeof showSystemAlert === 'function') {
                showSystemAlert({
                    theme: 'danger',
                    title: 'Please check the form',
                    text: @js($errors->first()),
                    showConfirmButton: true,
                    confirmButtonText: '<i class="bi bi-check2-circle me-1"></i> OK'
                });
            }
        </script>
    @endif

    @stack('scripts')
</body>
</html>
