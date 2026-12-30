@extends('layouts.app')

@section('title', 'Membership Plan Details')

@section('content')

    <a href="{{ route('membership-plans.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i>
        Back to plans
    </a>

    <div class="section-label mb-2">Membership Details</div>

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div>

            <h1 class="page-heading">{{ $plan->name }}</h1>

            <p class="page-description mb-0">
                Membership package overview.
            </p>

        </div>

        <a href="{{ route('membership-plans.edit', $plan) }}"
           class="btn btn-primary">

            <i class="bi bi-pencil me-2"></i>
            Edit Plan

        </a>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-label">Membership Price</div>

                <div class="stat-value">
                    €{{ number_format($plan->price, 2) }}
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-label">Duration</div>

                <div class="stat-value">
                    {{ $plan->duration_days }} Days
                </div>

            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">

                <div class="stat-label">Total Subscriptions</div>

                <div class="stat-value">
                    {{ $plan->subscriptions->count() }}
                </div>

            </div>
        </div>

    </div>

    <div class="content-panel mb-4">

        <h2 class="panel-title">Plan description</h2>

        <p class="page-description mb-0">
            {{ $plan->description ?: 'No description provided.' }}
        </p>

    </div>

    <div class="content-panel">

        <div class="section-label mb-2">Membership Activity</div>

        <h2 class="panel-title">Plan subscriptions</h2>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($plan->subscriptions as $subscription)

                        <tr>

                            <td>
                                <a href="{{ route('members.show', $subscription->member) }}"
                                   style="color: var(--accent);">

                                    {{ $subscription->member->name }}

                                </a>
                            </td>

                            <td>
                                {{ $subscription->start_date->format('d M Y') }}
                            </td>

                            <td>
                                {{ $subscription->end_date->format('d M Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center py-4">
                                No subscriptions assigned to this plan yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection