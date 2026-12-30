@extends('layouts.app')

@section('title', 'Subscriptions')

@section('content')

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <div class="section-label mb-2">
                Subscription Management
            </div>

            <h1 class="page-heading">Stay in control.</h1>

            <p class="page-description mb-0">
                Track and manage member subscriptions.
            </p>
        </div>

        <a href="{{ route('subscriptions.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-lg me-2"></i>
            New Subscription

        </a>

    </div>

    <div class="content-panel">

        <form action="{{ route('subscriptions.index') }}"
              method="GET"
              class="row g-3 mb-4">

            <div class="col-md-4">

                <input type="search"
                       name="search"
                       class="form-control"
                       placeholder="Search member name..."
                       value="{{ request('search') }}">

            </div>

            <div class="col-md-3">

                <select name="plan" class="form-select">

                    <option value="">All membership plans</option>

                    @foreach($plans as $plan)

                        <option value="{{ $plan->id }}"
                            {{ request('plan') == $plan->id ? 'selected' : '' }}>

                            {{ $plan->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3">

                <select name="sort" class="form-select">

                    <option value="desc"
                        {{ request('sort') !== 'asc' ? 'selected' : '' }}>
                        Newest start date
                    </option>

                    <option value="asc"
                        {{ request('sort') === 'asc' ? 'selected' : '' }}>
                        Oldest start date
                    </option>

                </select>

            </div>

            <div class="col-md-2 d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>

                <a href="{{ route('subscriptions.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h2 class="panel-title mb-0">
                Subscription directory
            </h2>

            <span class="member-count">
                {{ $subscriptions->count() }} SUBSCRIPTIONS
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Plan</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($subscriptions as $subscription)

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <div class="member-avatar">
                                        {{ strtoupper(substr($subscription->member->name, 0, 1)) }}
                                    </div>

                                    <a href="{{ route('members.show', $subscription->member) }}"
                                       class="text-decoration-none fw-semibold"
                                       style="color: var(--text);">

                                        {{ $subscription->member->name }}

                                    </a>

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

                                <div class="d-flex gap-2">

                                    <a href="{{ route('subscriptions.show', $subscription) }}"
                                       class="btn btn-sm btn-outline-light"
                                       title="View subscription">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <a href="{{ route('subscriptions.edit', $subscription) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit subscription">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    <form action="{{ route('subscriptions.destroy', $subscription) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this subscription?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete subscription">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center py-5">

                                <i class="bi bi-calendar-check fs-1"></i>

                                <h5 class="mt-3">
                                    No subscriptions found
                                </h5>

                                <p class="member-reference">
                                    Create a subscription or change your filters.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection