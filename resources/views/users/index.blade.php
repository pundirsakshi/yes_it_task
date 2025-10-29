@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>User List</h2>
        <a href="{{ route('users.create') }}" class="btn btn-primary">+ Add New User</a>
    </div>

    {{-- Search & Export --}}
    <div class="card p-3 mb-3 shadow-sm">
        <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email" value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-8 text-end">
                <button type="submit" class="btn btn-success me-2">Search</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary me-2">Reset</a>
                <a href="{{ route('users.export.csv') }}" class="btn btn-outline-primary me-2">Export CSV</a>
                <a href="{{ route('users.export.pdf') }}" class="btn btn-outline-danger">Export PDF</a>
            </div>
        </form>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- User Table --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>
                                <a href="{{ route('users.index', ['sort_by' => 'id', 'sort_direction' => $sortBy == 'id' && $sortDirection == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-white text-decoration-none">
                                    #
                                    {!! $sortBy == 'id' ? ($sortDirection == 'asc' ? '▲' : '▼') : '' !!}
                                </a>
                            </th>
                            <th>Profile</th>
                           <th>
                                <a href="{{ route('users.index', ['sort_by' => 'name', 'sort_direction' => $sortBy == 'name' && $sortDirection == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-white text-decoration-none">
                                    Name
                                    {!! $sortBy == 'name' ? ($sortDirection == 'asc' ? '▲' : '▼') : '' !!}
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('users.index', ['sort_by' => 'email', 'sort_direction' => $sortBy == 'email' && $sortDirection == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-white text-decoration-none">
                                    Email
                                    {!! $sortBy == 'email' ? ($sortDirection == 'asc' ? '▲' : '▼') : '' !!}
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('users.index', ['sort_by' => 'phone', 'sort_direction' => $sortBy == 'phone' && $sortDirection == 'asc' ? 'desc' : 'asc', 'search' => $search]) }}" class="text-white text-decoration-none">
                                    Phone
                                    {!! $sortBy == 'phone' ? ($sortDirection == 'asc' ? '▲' : '▼') : '' !!}
                                </a>
                            </th>
                            <th>Resume</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $key => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $key }}</td>
                                <td>
                                    @if($user->profile_pic)
                                        <img src="{{ asset('storage/' . $user->profile_pic) }}" alt="Profile" class="rounded-circle" width="50" height="50">
                                    @else
                                        <img src="https://via.placeholder.com/50" class="rounded-circle" alt="No Image">
                                    @endif
                                </td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone }}</td>
                                <td>
                                    @if($user->resume)
                                        <a href="{{ asset('storage/' . $user->resume) }}" target="_blank" class="btn btn-sm btn-outline-info">View</a>
                                    @else
                                        <span class="text-muted">No File</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Are you sure to delete this user?')" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center">
                {!! $users->links('pagination::bootstrap-5') !!}
            </div>
        </div>
    </div>
</div>
@endsection
