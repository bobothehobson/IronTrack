<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | IronTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/irontrack.css') }}">
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-lightning-charge-fill"></i>
            </div>

            <div>
                <h2>IRON<span>TRACK</span></h2>
                <small>GYM MANAGEMENT</small>
            </div>
        </div>

        <div class="nav-label">WORKSPACE</div>

        <nav class="sidebar-nav">

            <a href="{{ url('/') }}"
               class="{{ request()->is('/') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>

            <a href="{{ url('/members') }}"
               class="{{ request()->is('members*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                Members
            </a>

            <a href="{{ url('/membership-plans') }}"
               class="{{ request()->is('membership-plans*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                Membership Plans
            </a>

            <a href="{{ url('/subscriptions') }}"
               class="{{ request()->is('subscriptions*') && !request()->is('subscriptions/expiring') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i>
                Subscriptions
            </a>

            <div class="nav-label">MONITORING</div>

            <a href="{{ url('/subscriptions/expiring') }}"
               class="{{ request()->is('subscriptions/expiring') ? 'active' : '' }}">
                <i class="bi bi-hourglass-split"></i>
                Expiring Soon
            </a>

        </nav>

        <div class="sidebar-footer">
            <div class="system-status">
                <span class="status-dot"></span>
                Management System
            </div>

            <small>IRONTRACK &copy; {{ date('Y') }}</small>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div class="breadcrumb-label">
                IRONTRACK / @yield('title', 'Dashboard')
            </div>

            <div class="current-date">
                <i class="bi bi-calendar3"></i>
                {{ now()->format('d M Y') }}
            </div>
        </header>

        <div class="page-content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @yield('content')

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>