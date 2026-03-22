@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 mx-auto">

            {{-- Page Title --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0"><i class="bi bi-folder-plus me-2 text-primary"></i> Add New Category</h4>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Error Messages --}}
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Please fix the following:
                    <ul class="mb-0 mt-2 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Add Category Form --}}
            <form action="{{ route('category.add') }}" method="POST" class="needs-validation mb-4" novalidate>
                @csrf

                <div class="mb-3">
                    <label class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        name="cat_name" 
                        class="form-control" 
                        placeholder="Enter category name" 
                        value="{{ old('cat_name') }}" 
                        required>
                    <div class="invalid-feedback">Please enter a category name.</div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Add
                    </button>
                </div>
            </form>

            {{-- Category List --}}
            @if($cat->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center small">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cat as $key => $cats)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $cats->cat_name }}</td>
                                <td>{{ $cats->created_at ? $cats->created_at->format('d M Y, h:i A') : '-' }}</td>
                                <td>
                                    <a href="{{ route('category.update', $cats->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('category.delete', $cats->id) }}" method="GET" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-muted mt-3">No categories found.</p>
            @endif
        </div>
    </div>
</div>

{{-- Simple JS Validation --}}
<script>
    (function () {
        'use strict';
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>
@endsection
