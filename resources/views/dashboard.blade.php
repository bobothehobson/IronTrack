@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="section-label mb-2">Gym Operations</div>

    <h1 class="page-heading">Control centre.</h1>

    <p class="page-description">
        Your gym. Your members. Your performance.
    </p>

    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <i class="bi bi-people stat-icon"></i>
                <div class="stat-label">Total Members</div>
                <div class="stat-value">0</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <i class="bi bi-activity stat-icon"></i>
                <div class="stat-label">Active Subscriptions</div>
                <div class="stat-value" style="color: #22c55e;">0</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <i class="bi bi-hourglass-split stat-icon"></i>
                <div class="stat-label">Expiring Soon</div>
                <div class="stat-value" style="color: #f97316;">0</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <i class="bi bi-calendar-x stat-icon"></i>
                <div class="stat-label">Expired</div>
                <div class="stat-value" style="color: #ef4444;">0</div>
            </div>
        </div>

    </div>

    <div class="content-panel">

        <div class="section-label mb-2">Membership Activity</div>

        <h2 class="panel-title">Recent subscriptions</h2>

        <div class="table-responsive">
            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Membership Plan</th>
                        <th>Start Date</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-inbox fs-2"></i>

                            <p class="mt-3 mb-0">
                                No subscriptions to display.
                            </p>
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>

    </div>

@endsection