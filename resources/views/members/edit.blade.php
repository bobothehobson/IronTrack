@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')

    <a href="{{ route('members.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i>
        Back to roster
    </a>

    <div class="section-label mb-2">Member Management</div>

    <h1 class="page-heading">Update member.</h1>

    <p class="page-description">
        Edit the personal information of {{ $member->name }}.
    </p>

    <div class="row">
        <div class="col-lg-8">

            <div class="content-panel">

                <h2 class="panel-title">
                    <i class="bi bi-pencil-square me-2"></i>
                    Member details
                </h2>

                <form action="{{ route('members.update', $member) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    @include('members._form', [
                        'buttonText' => 'Save Changes'
                    ])

                </form>

            </div>

        </div>
    </div>

@endsection