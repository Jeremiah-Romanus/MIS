@php
    $branding = $brandingSettings ?? null;
    $primaryColor = $branding?->primary_color ?? '#2563eb';
    $secondaryColor = $branding?->secondary_color ?? '#10b981';
    $textColor = $branding?->text_color ?? '#232c3a';
    $mutedTextColor = $branding?->muted_text_color ?? '#64748b';
    $primaryRgb = $branding ? \App\Models\BrandingSetting::hexToRgb($primaryColor) : '37, 99, 235';
    $secondaryRgb = $branding ? \App\Models\BrandingSetting::hexToRgb($secondaryColor) : '16, 185, 129';
    $textRgb = \App\Models\BrandingSetting::hexToRgb($textColor);
    $mutedTextRgb = \App\Models\BrandingSetting::hexToRgb($mutedTextColor);
@endphp

<style>
    :root {
        --primary-color: {{ $primaryColor }};
        --secondary-color: {{ $secondaryColor }};
        --system-text-color: {{ $textColor }};
        --system-muted-text-color: {{ $mutedTextColor }};
        --primary-color-rgb: {{ $primaryRgb }};
        --secondary-color-rgb: {{ $secondaryRgb }};
        --system-text-color-rgb: {{ $textRgb }};
        --system-muted-text-color-rgb: {{ $mutedTextRgb }};

        --primary-hover: color-mix(in srgb, var(--primary-color) 82%, black);
        --primary-soft: color-mix(in srgb, var(--primary-color) 12%, white);
        --primary-subtle: color-mix(in srgb, var(--primary-color) 6%, white);
        --secondary-hover: color-mix(in srgb, var(--secondary-color) 82%, black);
        --secondary-soft: color-mix(in srgb, var(--secondary-color) 12%, white);

        --color-primary-500: var(--primary-color);
        --color-primary-600: var(--primary-color);
        --color-primary-700: var(--primary-hover);
        --color-primary-400: color-mix(in srgb, var(--primary-color) 72%, white);
        --color-primary-300: color-mix(in srgb, var(--primary-color) 55%, white);
        --color-primary-200: color-mix(in srgb, var(--primary-color) 32%, white);
        --color-primary-50: var(--primary-soft);
        --color-primary-500-rgb: var(--primary-color-rgb);
        --color-primary-600-rgb: var(--primary-color-rgb);

        --color-secondary-500: var(--secondary-color);
        --color-secondary-700: var(--secondary-hover);
        --color-secondary-50: var(--secondary-soft);
        --color-secondary-500-rgb: var(--secondary-color-rgb);
        --color-slate-600: var(--system-muted-text-color);
        --color-slate-500: var(--system-muted-text-color);
        --color-dark-800: var(--system-text-color);
        --color-dark-900: color-mix(in srgb, var(--system-text-color) 82%, black);
        --color-dark-800-rgb: var(--system-text-color-rgb);
        --color-dark-900-rgb: var(--system-text-color-rgb);

        --bs-primary: var(--primary-color);
        --bs-primary-rgb: var(--primary-color-rgb);
        --bs-link-color: var(--primary-color);
        --bs-link-color-rgb: var(--primary-color-rgb);
        --bs-link-hover-color: var(--primary-hover);
        --bs-link-hover-color-rgb: var(--primary-color-rgb);
        --bs-body-color: var(--system-text-color);
        --bs-secondary-color: var(--system-muted-text-color);
    }

    body {
        color: var(--system-text-color);
    }

    .text-muted,
    small,
    .small {
        color: var(--system-muted-text-color) !important;
    }

    .btn-primary,
    .btn-brand {
        --bs-btn-bg: var(--primary-color);
        --bs-btn-border-color: var(--primary-color);
        --bs-btn-hover-bg: var(--primary-hover);
        --bs-btn-hover-border-color: var(--primary-hover);
        --bs-btn-active-bg: var(--primary-hover);
        --bs-btn-active-border-color: var(--primary-hover);
    }

    .btn-outline-primary {
        --bs-btn-color: var(--primary-color);
        --bs-btn-border-color: var(--primary-color);
        --bs-btn-hover-bg: var(--primary-color);
        --bs-btn-hover-border-color: var(--primary-color);
        --bs-btn-active-bg: var(--primary-hover);
        --bs-btn-active-border-color: var(--primary-hover);
    }

    .text-primary {
        color: var(--primary-color) !important;
    }

    .bg-primary {
        background-color: var(--primary-color) !important;
    }

    .text-bg-primary {
        background-color: var(--primary-color) !important;
        color: #ffffff !important;
    }

    .text-bg-success {
        background-color: #198754 !important;
        color: #ffffff !important;
    }

    .text-bg-warning {
        background-color: #ffc107 !important;
        color: #1f2937 !important;
    }

    .text-bg-danger {
        background-color: #dc3545 !important;
        color: #ffffff !important;
    }

    .bg-success {
        background-color: #198754 !important;
    }

    .bg-warning {
        background-color: #ffc107 !important;
        color: #1f2937 !important;
    }

    .bg-danger {
        background-color: #dc3545 !important;
    }

    .border-primary {
        border-color: var(--primary-color) !important;
    }

    .link-primary,
    .page-link {
        color: var(--primary-color) !important;
    }

    .page-link:hover,
    .page-link:focus {
        color: var(--primary-hover) !important;
    }

    .page-item.active .page-link {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
        color: #ffffff !important;
    }

    .form-control:focus,
    .form-select:focus,
    .form-check-input:focus {
        border-color: var(--color-primary-300) !important;
        box-shadow: 0 0 0 0.2rem rgba(var(--primary-color-rgb), 0.16) !important;
    }

    .form-check-input:checked {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }

    .dynamic-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 16px;
        background: var(--primary-color);
        color: #ffffff;
        font-weight: 700;
        letter-spacing: 0;
    }
</style>
