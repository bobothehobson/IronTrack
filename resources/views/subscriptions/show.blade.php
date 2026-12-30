@extends('layouts.app')

@section('title', 'Subscription Details')

@section('content')

    <a href="{{ route('subscriptions.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i>
        Back to subscriptions
    </a>

    <div class="section-label mb-2">Subscription Details</div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h1 class="page-heading">
                {{ $subscription->member->name }}
            </h1>

            <p class="page-description mb-2">
                {{ $subscription->membershipPlan->name }} membership
            </p>

            <span class="status-badge {{ $subscription->status_class }}">
                {{ $subscription->status }}
            </span>
        </div>

        <a href="{{ route('subscriptions.edit', $subscription) }}"
           class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>
            Edit Subscription
        </a>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-label">Start Date</div>

                <h3 class="mt-3 fw-bold">
                    {{ $subscription->start_date->format('d M Y') }}
                </h3>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-label">Expiry Date</div>

                <h3 class="mt-3 fw-bold" style="color: var(--accent);">
                    {{ $subscription->end_date->format('d M Y') }}
                </h3>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-label">Current Plan Price</div>

                <div class="stat-value">
                    €{{ number_format($subscription->membershipPlan->price, 2) }}
                </div>

            </div>
        </div>

    </div>

    <div class="row g-4">

        <div class="col-lg-6">
            <div class="content-panel">

                <h2 class="panel-title">
                    <i class="bi bi-person me-2"></i>
                    Member information
                </h2>

                <div class="stat-label mb-2">Full Name</div>
                <p>{{ $subscription->member->name }}</p>

                <div class="stat-label mb-2">Email Address</div>
                <p>{{ $subscription->member->email }}</p>

                <div class="stat-label mb-2">Phone Number</div>
                <p>{{ $subscription->member->phone }}</p>

                <a href="{{ route('members.show', $subscription->member) }}"
                   class="btn btn-outline-warning">
                    View Member Profile
                </a>

            </div>
        </div>

        <div class="col-lg-6">
            <div class="content-panel">

                <h2 class="panel-title">
                    <i class="bi bi-lightning-charge me-2"></i>
                    Membership information
                </h2>

                <div class="stat-label mb-2">Plan Name</div>
                <p>{{ $subscription->membershipPlan->name }}</p>

                <div class="stat-label mb-2">Subscription Duration</div>
                <p>
                    {{ $subscription->start_date->diffInDays($subscription->end_date) + 1 }}
                    days
                </p>

                <div class="stat-label mb-2">Description</div>
                <p>
                    {{ $subscription->membershipPlan->description ?: 'No description provided.' }}
                </p>

                <a href="{{ route('membership-plans.show', $subscription->membershipPlan) }}"
                   class="btn btn-outline-warning">
                    View Membership Plan
                </a>

            </div>
        </div>

    </div>

@endsection