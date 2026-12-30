@extends('layouts.app')

@section('title', 'Members')

@section('content')

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <div class="section-label mb-2">Member Management</div>

            <h1 class="page-heading">The roster.</h1>

            <p class="page-description mb-0">
                Manage your gym community.
            </p>
        </div>

        <a href="{{ route('members.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-2"></i>
            Register Member
        </a>

    </div>

    <div class="content-panel">

        <form action="{{ route('members.index') }}"
              method="GET"
              class="row g-3 mb-4">

            <div class="col-md-6">
                <input type="search"
                       name="search"
                       class="form-control"
                       placeholder="Search by name or email..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="asc"
                        {{ request('sort') !== 'desc' ? 'selected' : '' }}>
                        Name: A-Z
                    </option>

                    <option value="desc"
                        {{ request('sort') === 'desc' ? 'selected' : '' }}>
                        Name: Z-A
                    </option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>

                <a href="{{ route('members.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="panel-title mb-0">Member directory</h2>

            <span class="member-count">
                {{ $members->count() }} MEMBERS
            </span>
        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($members as $member)

                        <tr>

                            <td>
                                <div class="d-flex align-items-center gap-3">

                                    <div class="member-avatar">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="fw-semibold">
                                            {{ $member->name }}
                                        </div>

                                        <small class="member-reference">
                                            IT-{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}
                                        </small>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $member->email }}</td>

                            <td>{{ $member->phone }}</td>

                            <td>{{ $member->created_at->format('d M Y') }}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('members.show', $member) }}"
                                       class="btn btn-sm btn-outline-light"
                                       title="View member">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('members.edit', $member) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Edit member">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('members.destroy', $member) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this member?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete member">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-5">

                                <i class="bi bi-people fs-1"></i>

                                <h5 class="mt-3">No members found</h5>

                                <p class="member-reference">
                                    Register a member or change your search.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection