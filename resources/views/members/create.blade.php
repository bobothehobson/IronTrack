@extends('layouts.app')

@section('title', 'Register Member')

@section('content')

    <a href="{{ route('members.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i>
        Back to roster
    </a>

    <div class="section-label mb-2">Member Registration</div>

    <h1 class="page-heading">Build the community.</h1>

    <p class="page-description">
        Register a new member with IronTrack.
    </p>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="content-panel">

                <h2 class="panel-title">
                    <i class="bi bi-person-plus me-2"></i>
                    Personal information
                </h2>

                <form action="{{ route('members.store') }}"
                      method="POST">

                    @csrf

                    @include('members._form', [
                        'buttonText' => 'Register Member'
                    ])

                </form>

            </div>
        </div>

        <div class="col-lg-4">
            <div class="content-panel">

                <div class="section-label mb-3">
                    IRONTRACK / ONBOARDING
                </div>

                <i class="bi bi-person-badge fs-1"
                   style="color: var(--accent);"></i>

                <h3 class="mt-3">Every member counts.</h3>

                <p class="member-reference">
                    Once registered, a member can be assigned
                    a membership plan through the subscriptions section.
                </p>

                <hr>

                <p class="member-reference mb-0">
                    All fields are required. Each member must
                    have a unique email address.
                </p>

            </div>
        </div>

    </div>

@endsection