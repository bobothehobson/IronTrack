@extends('layouts.app')

@section('title', 'Edit Membership Plan')

@section('content')

    <a href="{{ route('membership-plans.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i>
        Back to plans
    </a>

    <div class="section-label mb-2">Membership Management</div>

    <h1 class="page-heading">Refine your plan.</h1>

    <p class="page-description">
        Update the details of {{ $plan->name }}.
    </p>

    <div class="row">

        <div class="col-lg-8">

            <div class="content-panel">

                <h2 class="panel-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit plan information
                </h2>

                <form action="{{ route('membership-plans.update', $plan) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    @include('membership-plans._form', [
                        'buttonText' => 'Save Changes'
                    ])

                </form>

            </div>

        </div>

    </div>

@endsection