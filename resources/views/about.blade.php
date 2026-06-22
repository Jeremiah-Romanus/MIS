@extends('layouts.app')

@section('title', 'System Overview')

@push('critical-head')
    <style>
        .overview-page {
            padding: 5rem 0;
            background: #f8fafc;
        }

        .overview-hero {
            padding: 2rem;
            border: 1px solid var(--color-primary-200);
            border-radius: 8px;
            background: #ffffff;
        }

        .overview-logo {
            width: 96px;
            height: 96px;
            object-fit: contain;
            margin-bottom: 1rem;
        }

        .overview-title {
            max-width: 760px;
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.4rem);
            line-height: 1.05;
            color: #0f172a;
        }

        .overview-copy {
            max-width: 720px;
            margin-top: 1rem;
            color: #475569;
            line-height: 1.7;
        }

        .overview-card {
            height: 100%;
            padding: 1.25rem;
            border: 1px solid var(--color-primary-200);
            border-radius: 8px;
            background: #ffffff;
        }

        .overview-card i {
            color: var(--color-primary-600);
            font-size: 1.5rem;
        }

        .overview-card h3 {
            margin: 0.8rem 0 0.35rem;
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
        }

        .overview-card p {
            margin: 0;
            color: #64748b;
            line-height: 1.65;
        }
    </style>
@endpush

@section('content')
    <section class="overview-page">
        <div class="container">
            <div class="overview-hero mb-4">
                <img src="{{ asset('images/NIT_logoBg.png') }}" alt="NIT Medical Management System logo" class="overview-logo">
                <h1 class="overview-title">Built for NIT Health Centre medicine operations.</h1>
                <p class="overview-copy">
                    The system helps the Pharmacist and Procurement Officer monitor medicine stock, process requests,
                    manage distribution, and review inventory reports.
                </p>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <article class="overview-card">
                        <i class="bi bi-capsule-pill"></i>
                        <h3>Medicine Stock</h3>
                        <p>Track active, low-stock, expired, and near-expiry medicines.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="overview-card">
                        <i class="bi bi-send-check"></i>
                        <h3>Requests</h3>
                        <p>The Pharmacist submits medicine requests for Procurement Officer review.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="overview-card">
                        <i class="bi bi-truck"></i>
                        <h3>Distribution</h3>
                        <p>Approved requests are fulfilled and reflected in stock balances.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
