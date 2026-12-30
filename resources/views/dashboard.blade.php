@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="section-label mb-2">Gym Overview</div>

    <h1 class="page-heading">Control centre.</h1>

    <p class="page-description">
        Your gym. Your members. Your performance.
    </p>

    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <i class="bi bi-people stat-icon"></i>

                <div class="stat-label">Total Members</div>

                <div class="stat-value">
                    {{ $totalMembers }}
                </div>

                <a href="{{ route('members.index') }}"
                   class="member-reference text-decoration-none">
                    View members →
                </a>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <i class="bi bi-activity stat-icon"
                   style="color: var(--success);"></i>

                <div class="stat-label">Active Subscriptions</div>

                <div class="stat-value">
                    {{ $activeSubscriptions }}
                </div>

                <div class="member-reference">
                    More than 7 days remaining
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <i class="bi bi-clock-history stat-icon"></i>

                <div class="stat-label">Expiring Soon</div>

                <div class="stat-value">
                    {{ $expiringSoon }}
                </div>

                <a href="{{ route('subscriptions.expiring') }}"
                   class="member-reference text-decoration-none">
                    View renewal alerts →
                </a>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <i class="bi bi-calendar-x stat-icon"
                   style="color: var(--danger);"></i>

                <div class="stat-label">Expired Subscriptions</div>

                <div class="stat-value">
                    {{ $expiredSubscriptions }}
                </div>

                <div class="member-reference">
                    Past their expiry date
                </div>
            </div>
        </div>

    </div>

    <div class="content-panel">

        <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-4">

            <h2 class="panel-title mb-0">
                Recent subscriptions
            </h2>

            <a href="{{ route('subscriptions.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-lg me-1"></i>
                New Subscription

            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Membership Plan</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentSubscriptions as $subscription)

                        <tr>

                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    <div class="member-avatar">
                                        {{ strtoupper(substr($subscription->member->name, 0, 1)) }}
                                    </div>

                                    <div class="fw-semibold">
                                        {{ $subscription->member->name }}
                                    </div>

                                </div>
                            </td>

                            <td>
                                {{ $subscription->membershipPlan->name }}
                            </td>

                            <td>
                                {{ $subscription->start_date->format('d M Y') }}
                            </td>

                            <td>
                                {{ $subscription->end_date->format('d M Y') }}
                            </td>

                            <td>
                                <span class="status-badge {{ $subscription->status_class }}">
                                    {{ $subscription->status }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('subscriptions.show', $subscription) }}"
                                   class="btn btn-sm btn-outline-light">

                                    <i class="bi bi-eye me-1"></i>
                                    View

                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-5">

                                <i class="bi bi-clipboard-data fs-1"></i>

                                <h5 class="mt-3">
                                    No subscriptions yet
                                </h5>

                                <p class="member-reference">
                                    Create a subscription to get started.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            <a href="{{ route('subscriptions.index') }}"
               class="btn btn-outline-light">

                View all subscriptions
                <i class="bi bi-arrow-right ms-1"></i>

            </a>
        </div>

    </div>

@endsection