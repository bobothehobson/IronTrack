@extends('layouts.app')

@section('title', 'Member Profile')

@section('content')

    <a href="{{ route('members.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i>
        Back to roster
    </a>

    <div class="section-label mb-2">Member Profile</div>

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <div class="d-flex align-items-center gap-3">

            <div class="member-avatar"
                 style="width: 65px; height: 65px; font-size: 28px;">
                {{ strtoupper(substr($member->name, 0, 1)) }}
            </div>

            <div>
                <h1 class="page-heading mb-1">
                    {{ $member->name }}
                </h1>

                <div class="member-reference">
                    IT-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}
                </div>
            </div>

        </div>

        <a href="{{ route('members.edit', $member) }}"
           class="btn btn-primary">
            <i class="bi bi-pencil me-2"></i>
            Edit Profile
        </a>

    </div>

    <div class="content-panel">

        <h2 class="panel-title">Personal information</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="stat-label mb-2">Email Address</div>
                <div>{{ $member->email }}</div>
            </div>

            <div class="col-md-4">
                <div class="stat-label mb-2">Phone Number</div>
                <div>{{ $member->phone }}</div>
            </div>

            <div class="col-md-4">
                <div class="stat-label mb-2">Member Since</div>
                <div>{{ $member->created_at->format('d M Y') }}</div>
            </div>

        </div>

    </div>

    <div class="content-panel">

        <div class="section-label mb-2">Membership Activity</div>

        <h2 class="panel-title">Subscription history</h2>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Membership Plan</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($member->subscriptions as $subscription)

                        <tr>
                            <td>
                                {{ $subscription->membershipPlan->name }}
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
                                No subscriptions assigned yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection