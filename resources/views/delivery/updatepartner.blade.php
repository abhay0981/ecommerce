@extends('layouts.app')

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
                <form action="{{ route('delivery.update', $del->id) }}" method="POST">
                    @csrf
                    <td>{{ $key + 1 }}</td>
                    <td><input type="text" name="username" value="{{ $del->username }}" class="form-control"></td>
                    <td><input type="text" name="company_name" value="{{ $del->company_name }}" class="form-control"></td>
                    <td><input type="text" name="vehicle_no" value="{{ $del->vehicle_no }}" class="form-control"></td>
                    <td><input type="text" name="licence_no" value="{{ $del->licence_no }}" class="form-control"></td>
                    <td><input type="text" name="address" value="{{ $del->address }}" class="form-control"></td>
                    <td>{{ $del->created_at ? $del->created_at->format('d-m-Y h:i A') : '-' }}</td>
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