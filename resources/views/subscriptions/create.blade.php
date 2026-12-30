@extends('layouts.app')

@section('title', 'New Subscription')

@section('content')

    <a href="{{ route('subscriptions.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">

        <i class="bi bi-arrow-left me-2"></i>
        Back to subscriptions

    </a>

    <div class="section-label mb-2">Subscription Management</div>

    <h1 class="page-heading">Start the journey.</h1>

    <p class="page-description">
        Assign a membership plan to a gym member.
    </p>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="content-panel">

                <h2 class="panel-title">
                    <i class="bi bi-calendar-plus me-2"></i>
                    Subscription information
                </h2>

                <form action="{{ route('subscriptions.store') }}"
                      method="POST">

                    @csrf

                    @include('subscriptions._form', [
                        'buttonText' => 'Create Subscription'
                    ])

                </form>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="content-panel">

                <div class="section-label mb-3">
                    IRONTRACK / SUBSCRIPTIONS
                </div>

                <i class="bi bi-calendar-check fs-1"
                   style="color: var(--accent);"></i>

                <h3 class="mt-3">Train without limits.</h3>

                <p class="member-reference">
                    Select an existing member and membership
                    plan to activate a new subscription.
                </p>

                <hr>

                <p class="member-reference mb-0">
                    IronTrack automatically calculates expiry
                    dates and monitors membership status.
                </p>

            </div>

        </div>

    </div>

@endsection