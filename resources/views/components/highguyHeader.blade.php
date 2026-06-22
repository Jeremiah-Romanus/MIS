@php
    $currentUser = Auth::user();
    $displayName = $currentUser->full_name ?? $currentUser->name ?? 'User';
@endphp

<header id="main-header" class="d-flex align-items-center justify-content-between bg-white border-bottom shadow-sm px-3">
    <div class="d-flex align-items-center header-page-wrap">
        <button id="sidebarToggle" class="btn btn-outline-secondary me-3" type="button" aria-label="Toggle sidebar" aria-expanded="true">
            <i id="sidebarToggleIcon" class="bi bi-layout-sidebar-inset fs-5"></i>
        </button>

        <div id="activePageTitle" class="header-page-pill" data-default-title="Medical Inventory">
            <span class="header-page-dot" aria-hidden="true"></span>
            <span class="header-page-label">Medical Inventory</span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                @if(!empty($currentUser?->passport))
                    <img src="{{ asset('storage/' . $currentUser->passport) }}" alt="Profile Picture" class="profile-avatar" />
                @else
                    <span class="profile-avatar dynamic-avatar" aria-label="{{ $displayName }}">
                        {{ str($displayName)->substr(0, 2)->upper() }}
                    </span>
                @endif
                <span class="ms-2 d-none d-md-inline fw-normal header-user-name">{{ $displayName }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('dashboard.profile.show') }}">
                        <i class="bi bi-person-fill header-theme-icon me-2"></i> My Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center">
                            <i class="bi bi-box-arrow-right text-danger me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
