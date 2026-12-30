@extends('layouts.app')

@section('title', 'Expiring Soon')

@section('content')

    <div class="section-label mb-2">Membership Monitoring</div>

    <h1 class="page-heading">Stay one step ahead.</h1>

    <p class="page-description">
        Monitor memberships that expire within the next seven days.
    </p>

    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="stat-card">

                <i class="bi bi-exclamation-triangle stat-icon"></i>

                <div class="stat-label">Expiring Soon</div>

                <div class="stat-value">
                    {{ $subscriptions->count() }}
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <i class="bi bi-clock stat-icon"></i>

                <div class="stat-label">Expiring Today</div>

                <div class="stat-value">
                    {{ $subscriptions->filter(fn($s) => $s->end_date->isToday())->count() }}
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <i class="bi bi-calendar-range stat-icon"></i>

                <div class="stat-label">Monitoring Window</div>

                <div class="stat-value">7 Days</div>

            </div>
        </div>

    </div>

    <div class="content-panel">

        <h2 class="panel-title">
            <i class="bi bi-bell me-2"></i>
            Membership renewal alerts
        </h2>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Membership Plan</th>
                        <th>Expiry Date</th>
                        <th>Days Remaining</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($subscriptions as $subscription)

                        @php
                            $days = today()->diffInDays($subscription->end_date);
                        @endphp

                        <tr>

                            <td>
                                <div class="fw-semibold">
                                    {{ $subscription->member->name }}
                                </div>

                                <div class="member-reference">
                                    {{ $subscription->member->email }}
                                </div>
                            </td>

                            <td>
                                {{ $subscription->membershipPlan->name }}
                            </td>

                            <td>
                                {{ $subscription->end_date->format('d M Y') }}
                            </td>

                            <td>

                                <span class="status-badge {{ $days <= 2 ? 'status-expired' : 'status-expiring' }}">

                                    {{ $days == 0 ? 'Expires Today' : $days . ' days left' }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('subscriptions.show', $subscription) }}"
                                   class="btn btn-sm btn-outline-warning">

                                    <i class="bi bi-eye me-1"></i>
                                    View

                                </a>

                                <a href="{{ route('subscriptions.edit', $subscription) }}"
                                   class="btn btn-sm btn-outline-light">

                                    <i class="bi bi-pencil me-1"></i>
                                    Edit

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-5">

                                <i class="bi bi-check-circle fs-1"
                                   style="color: var(--success);"></i>

                                <h5 class="mt-3">You're all caught up!</h5>

                                <p class="member-reference">
                                    No memberships are due to expire
                                    within the next seven days.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection