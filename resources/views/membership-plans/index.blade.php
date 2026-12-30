@extends('layouts.app')

@section('title', 'Membership Plans')

@section('content')

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <div class="section-label mb-2">Membership Management</div>

            <h1 class="page-heading">Choose your strength.</h1>

            <p class="page-description mb-0">
                Manage your gym's membership packages.
            </p>
        </div>

        <a href="{{ route('membership-plans.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>
            Create Plan
        </a>

    </div>

    <div class="content-panel mb-4">

        <form action="{{ route('membership-plans.index') }}"
              method="GET"
              class="row g-3">

            <div class="col-md-6">
                <input type="search"
                       name="search"
                       class="form-control"
                       placeholder="Search membership plans..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="sort" class="form-select">

                    <option value="asc"
                        {{ request('sort') !== 'desc' ? 'selected' : '' }}>
                        Price: Low to High
                    </option>

                    <option value="desc"
                        {{ request('sort') === 'desc' ? 'selected' : '' }}>
                        Price: High to Low
                    </option>

                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">

                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-search"></i> Search
                </button>

                <a href="{{ route('membership-plans.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </form>

    </div>

    <div class="row g-4">

        @forelse($plans as $plan)

            <div class="col-md-6 col-xl-4">

                <div class="plan-card">

                    <div class="plan-card-body">

                        <div class="plan-icon mb-4">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>

                        <div class="section-label mb-2">
                            IronTrack Membership
                        </div>

                        <h2 class="plan-name">{{ $plan->name }}</h2>

                        <div class="plan-price">
                            €{{ number_format($plan->price, 2) }}
                        </div>

                        <div class="plan-duration">
                            <i class="bi bi-calendar3 me-2"></i>
                            {{ $plan->duration_days }} days access
                        </div>

                        <hr>

                        <p class="plan-description">
                            {{ $plan->description ?: 'No description provided.' }}
                        </p>

                        <a href="{{ route('membership-plans.show', $plan) }}"
                           class="btn btn-primary w-100 mb-3">
                            View Plan
                        </a>

                        <div class="d-flex gap-2">

                            <a href="{{ route('membership-plans.edit', $plan) }}"
                               class="btn btn-outline-warning flex-fill">
                                <i class="bi bi-pencil me-2"></i>
                                Edit
                            </a>

                            <form action="{{ route('membership-plans.destroy', $plan) }}"
                                  method="POST"
                                  class="flex-fill"
                                  onsubmit="return confirm('Delete this membership plan?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-outline-danger w-100">
                                    <i class="bi bi-trash me-2"></i>
                                    Delete
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="content-panel text-center py-5">

                    <i class="bi bi-credit-card fs-1"></i>

                    <h4 class="mt-3">No membership plans found</h4>

                    <p class="member-reference">
                        Create your first membership package or change your search.
                    </p>

                    <a href="{{ route('membership-plans.create') }}"
                       class="btn btn-primary">
                        Create Membership Plan
                    </a>

                </div>
            </div>

        @endforelse

    </div>

@endsection