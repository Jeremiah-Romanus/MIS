@extends('layouts.app')

@section('title', 'NIT Medical Management System')

@push('critical-head')
    <style>
        .startup-hero {
            min-height: calc(100vh - 132px);
            display: flex;
            align-items: center;
            background: var(--primary-subtle);
            border-bottom: 1px solid var(--color-primary-200);
        }

        .startup-title {
            max-width: 760px;
            font-size: clamp(2.45rem, 6vw, 5.6rem);
            line-height: 0.98;
            letter-spacing: 0;
            color: #0f172a;
        }

        .startup-copy {
            max-width: 520px;
            font-size: clamp(1rem, 1.4vw, 1.2rem);
            line-height: 1.65;
            color: #475569;
        }

        .startup-actions {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .startup-actions .btn {
            border-radius: 8px;
            padding: 0.82rem 1.2rem;
            font-weight: 700;
        }

        .startup-image {
            width: min(340px, 72vw);
            aspect-ratio: 1;
            display: grid;
            place-items: center;
            margin-inline: auto;
            border: 1px solid rgba(var(--color-primary-500-rgb), 0.14);
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 26px 70px rgba(15, 23, 42, 0.12);
        }

        .startup-image img {
            width: 78%;
            height: 78%;
            object-fit: contain;
        }

        .startup-strip {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-top: 2.4rem;
            max-width: 720px;
        }

        .startup-strip span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 0.85rem;
            border: 1px solid var(--color-primary-200);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.76);
            color: var(--color-primary-700);
            font-weight: 700;
            font-size: 0.9rem;
        }

        .startup-strip i {
            color: var(--color-primary-600);
        }

        @media (max-width: 991.98px) {
            .startup-hero {
                min-height: auto;
                padding: 4rem 0;
                text-align: center;
            }

            .startup-copy,
            .startup-strip {
                margin-inline: auto;
            }

            .startup-actions {
                justify-content: center;
            }

            .startup-image {
                margin-top: 2rem;
            }
        }

        @media (max-width: 575.98px) {
            .startup-strip {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <section class="startup-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <h1 class="startup-title fw-bold mb-4">NIT Medical Management System</h1>
                    <p class="startup-copy mb-4">
                        Medicine stock, pharmacy requests, distribution, and reports in one secure workspace.
                    </p>
                    <div class="startup-actions">
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            Login <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('about') }}" class="btn btn-outline-primary">
                            System Overview
                        </a>
                    </div>
                    <div class="startup-strip">
                        <span><i class="bi bi-capsule-pill"></i> Stock Control</span>
                        <span><i class="bi bi-send-check"></i> Requests</span>
                        <span><i class="bi bi-bar-chart"></i> Reports</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="startup-image">
                        <img src="{{ asset('images/NIT_logoBg.png') }}" alt="NIT Medical Management System logo" loading="eager">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
