@extends('layouts.app')

@section('title', 'Edit Subscription')

@section('content')

    <a href="{{ route('subscriptions.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">

        <i class="bi bi-arrow-left me-2"></i>
        Back to subscriptions

    </a>

    <div class="section-label mb-2">Subscription Management</div>

    <h1 class="page-heading">Adjust membership.</h1>

    <p class="page-description">
        Update the subscription for {{ $subscription->member->name }}.
    </p>

    <div class="row">

        <div class="col-lg-8">

            <div class="content-panel">

                <h2 class="panel-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit subscription
                </h2>

                <form action="{{ route('subscriptions.update', $subscription) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    @include('subscriptions._form', [
                        'buttonText' => 'Save Changes'
                    ])

                </form>

            </div>

        </div>

    </div>

@endsection