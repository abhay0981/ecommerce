@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">User Details List</h3>

    {{-- Success / Error Alerts --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Address</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Pincode</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($user as $key => $del)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $del->username }}</td>
                            <td>{{ $del->address }}</td>
                            <td>{{ $del->state }}</td>
                            <td>{{ $del->city }}</td>
                            <td>{{ $del->pincode }}</td>
                            <td>
                                {{ $del->created_at ? $del->created_at->format('d-m-Y h:i A') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-muted">No Users Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
