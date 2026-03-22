@extends('layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">Partner List</h2>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($delivery->count() > 0)
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Company Name</th>
                <th>Vehicle No</th>
                <th>Licence No</th>
                <th>Address</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($delivery as $key => $del)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $del->username }}</td>
                <td>{{ $del->company_name }}</td>
                <td>{{ $del->vehicle_no }}</td>
                <td>{{ $del->licence_no }}</td>
                <td>{{ $del->address }}</td>
                <td>{{ $del->created_at ? $del->created_at->format('d-m-Y h:i A') : '-' }}</td>
                <td>
                    <a href="{{ route('delivery.updatepartner') }}" title="Delivery Partner">
                        <i class="btn btn-sm btn-primary">Update</i>
                    </a>
                      <form action="{{ route('delivery.delete', $del->id) }}" method="get" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>

                </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-center text-muted">No partner found.</p>
    @endif
</div>
@endsection