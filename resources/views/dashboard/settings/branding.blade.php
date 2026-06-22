@extends('layouts.highguyDashboardLayout')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4 dashboard-page">
    <section class="dashboard-panel">
        <div class="dashboard-panel__header">
            <div>
                <span class="dashboard-panel__eyebrow">System Branding</span>
                <h3 class="dashboard-panel__title">App Colors</h3>
            </div>
        </div>

        <form method="POST" action="{{ route('dashboard.settings.branding.update') }}" class="branding-settings-form">
            @csrf
            @method('PUT')

            <div class="branding-settings-grid">
                <label class="branding-color-field">
                    <span>Primary Color</span>
                    <input type="color" name="primary_color" value="{{ old('primary_color', $branding->primary_color) }}" required>
                    <strong>{{ old('primary_color', $branding->primary_color) }}</strong>
                    <small>Used for buttons, active navigation, links, and brand accents.</small>
                </label>

                <label class="branding-color-field">
                    <span>Secondary Color</span>
                    <input type="color" name="secondary_color" value="{{ old('secondary_color', $branding->secondary_color) }}" required>
                    <strong>{{ old('secondary_color', $branding->secondary_color) }}</strong>
                    <small>Used only for selected brand accents, not medicine status badges.</small>
                </label>

                <label class="branding-color-field">
                    <span>Text Color</span>
                    <input type="color" name="text_color" value="{{ old('text_color', $branding->text_color ?? '#232c3a') }}" required>
                    <strong>{{ old('text_color', $branding->text_color ?? '#232c3a') }}</strong>
                    <small>Used for normal titles and readable page text.</small>
                </label>

                <label class="branding-color-field">
                    <span>Muted Text Color</span>
                    <input type="color" name="muted_text_color" value="{{ old('muted_text_color', $branding->muted_text_color ?? '#64748b') }}" required>
                    <strong>{{ old('muted_text_color', $branding->muted_text_color ?? '#64748b') }}</strong>
                    <small>Used for descriptions, helper text, and table details.</small>
                </label>
            </div>

            <div class="branding-preview">
                <button type="button" class="btn btn-primary">
                    Primary Button
                </button>
                <button type="button" class="btn btn-outline-primary">
                    Secondary Accent
                </button>
                <span class="branding-preview-pill">Status colors stay fixed: green, yellow, and red.</span>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary" data-loading-text="Saving...">
                    <i class="bi bi-palette me-1"></i> Save Appearance
                </button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('styles')
<link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
<style>
    .branding-settings-form {
        max-width: 760px;
    }

    .branding-settings-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .branding-color-field {
        display: grid;
        gap: 0.65rem;
        padding: 1rem;
        border: 1px solid rgba(var(--color-primary-500-rgb), 0.16);
        border-radius: 8px;
        background: rgba(var(--color-primary-500-rgb), 0.04);
    }

    .branding-color-field span {
        color: var(--color-slate-600);
        font-weight: 700;
    }

    .branding-color-field input {
        width: 100%;
        height: 54px;
        padding: 0.25rem;
        border: 1px solid rgba(var(--color-primary-500-rgb), 0.22);
        border-radius: 8px;
        background: #ffffff;
    }

    .branding-color-field strong {
        color: var(--color-dark-800);
        text-transform: uppercase;
    }

    .branding-color-field small {
        color: var(--color-slate-500);
        line-height: 1.45;
    }

    .branding-preview {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1rem;
        padding: 1rem;
        border: 1px solid rgba(var(--color-secondary-500-rgb), 0.2);
        border-radius: 8px;
        background: rgba(var(--color-secondary-500-rgb), 0.08);
    }

    .branding-preview-pill {
        color: var(--color-secondary-700);
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .branding-settings-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
