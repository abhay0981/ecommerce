@extends('layouts.app')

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
                <form action="{{ route('master.updatevendor', $vendors->id) }}" method="POST">
                    @csrf
                    <td>{{ $key + 1 }}</td>
                    <td><input type="text" name="username" value="{{ $vendors->username }}" class="form-control"></td>
                    <td><input type="text" name="shop_name" value="{{ $vendors->shop_name }}" class="form-control"></td>
                    <td><input type="text" name="gst" value="{{ $vendors->gst }}" class="form-control"></td>
                    <td><input type="text" name="pan" value="{{ $vendors->pan }}" class="form-control"></td>
                    <td><input type="text" name="pincode" value="{{ $vendors->pincode }}" class="form-control"></td>
                    <td><input type="text" name="state" value="{{ $vendors->state }}" class="form-control"></td>
                    <td><input type="text" name="city" value="{{ $vendors->city }}" class="form-control"></td>
                    <td><input type="text" name="address" value="{{ $vendors->address }}" class="form-control"></td>
                    <td>{{ $vendors->created_at ? $vendors->created_at->format('d-m-Y h:i A') : '-' }}</td>
                    <td>
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="fa fa-save"></i> Update
                        </button>
                    </td>
                </form>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-center text-muted">No vendors found.</p>
    @endif
</div>
@endsection