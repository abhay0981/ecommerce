@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Add New Vendor</h3>

    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Vendor Add Form --}}
    <form action="{{ route('master.addvendor') }}" method="POST">
        @csrf

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>

        <hr>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Shop Name</label>
                <input type="text" name="shop_name" class="form-control" value="{{ old('shop_name') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">GST <span class="text-danger">*</span></label>
                <input type="text" name="gst" class="form-control" value="{{ old('gst') }}" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">PAN <span class="text-danger">*</span></label>
                <input type="text" name="pan" class="form-control" value="{{ old('pan') }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">Pincode <span class="text-danger">*</span></label>
                <input type="text" name="pincode" class="form-control" value="{{ old('pincode') }}" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">State</label>
                <input type="text" name="state" class="form-control" value="{{ old('state') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="{{ old('city') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Add Vendor</button>
    </form>
</div>
@endsection
