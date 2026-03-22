@extends('layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">Vendor List</h2>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($vendor->count() > 0)
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Shop Name</th>
                <th>GST</th>
                <th>PAN</th>
                <th>Pincode</th>
                <th>State</th>
                <th>City</th>
                <th>Address</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vendor as $key => $vendors)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $vendors->username }}</td>
                <td>{{ $vendors->shop_name }}</td>
                <td>{{ $vendors->gst }}</td>
                <td>{{ $vendors->pan }}</td>
                <td>{{ $vendors->pincode }}</td>
                <td>{{ $vendors->state }}</td>
                <td>{{ $vendors->city }}</td>
                <td>{{ $vendors->address }}</td>
                <td>{{ $vendors->created_at ? $vendors->created_at->format('d-m-Y h:i A') : '-' }}</td>
                <td>
                    {{-- Approve Button (only show if not verified yet) --}}
                    @if($vendors->is_verified == 0)
                    <form action="{{ route('master.approve', $vendors->id) }}" method="post" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this vendor?')">
                            Approve
                        </button>
                    </form>
                    @else
                    <span class="badge bg-success">Approved</span>
                    @endif
                    <a href="{{ route('master.editvendor') }}" title="Edit Vendor">
                        <i class="btn btn-sm btn-primary">Update</i>
                    </a>
                    <form action="{{ route('master.deletevendor', $vendors->id) }}" method="get" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-center text-muted">No vendors found.</p>
    @endif
</div>
@endsection