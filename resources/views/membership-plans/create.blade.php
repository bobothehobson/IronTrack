@extends('layouts.app')

@section('title', 'Create Membership Plan')

@section('content')

    <a href="{{ route('membership-plans.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i>
        Back to plans
    </a>

    <div class="section-label mb-2">Membership Management</div>

    <h1 class="page-heading">Build a membership.</h1>

    <p class="page-description">
        Create a new membership package for your gym.
    </p>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="content-panel">

                <h2 class="panel-title">
                    <i class="bi bi-credit-card me-2"></i>
                    Plan information
                </h2>

                <form action="{{ route('membership-plans.store') }}"
                      method="POST">

                    @csrf

                    @include('membership-plans._form', [
                        'buttonText' => 'Create Plan'
                    ])

                </form>

            </div>
        </div>

        <div class="col-lg-4">
            <div class="content-panel">

                <div class="section-label mb-3">
                    IRONTRACK / MEMBERSHIPS
                </div>

                <i class="bi bi-lightning-charge-fill fs-1"
                   style="color: var(--accent);"></i>

                <h3 class="mt-3">Built for progress.</h3>

                <p class="member-reference">
                    Create flexible membership packages
                    to suit different training goals.
                </p>

                <hr>

                <p class="member-reference mb-0">
                    The duration determines the expiry date
                    when a member subscribes to this plan.
                </p>

            </div>
        </div>

    </div>

@endsection