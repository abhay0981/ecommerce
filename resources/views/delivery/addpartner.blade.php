@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Add New Delivery Partner</h3>

    {{-- ✅ Success / Error Messages --}}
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

    {{-- ✅ Add Partner Form --}}
    <form action="{{ route('delivery.addpartner') }}" method="POST">
        @csrf

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Vehicle No <span class="text-danger">*</span></label>
                <input type="text" name="vehicle_no" class="form-control" value="{{ old('vehicle_no') }}" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Licence No <span class="text-danger">*</span></label>
                <input type="text" name="licence_no" class="form-control" value="{{ old('licence_no') }}" required>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12">
                <label class="form-label">Address <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary px-4">Add Partner</button>
    </form>
</div>
@endsection
