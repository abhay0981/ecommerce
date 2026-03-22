@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 mx-auto">

            {{-- Page Title --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0"><i class="bi bi-diagram-3 me-2 text-primary"></i> Add New Subcategory</h4>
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

            {{-- Add Subcategory Form --}}
            <form action="{{ route('subcategory.makesubcategory') }}" method="POST" class="needs-validation mb-4" novalidate>
                @csrf

                {{-- Category Dropdown --}}
                <div class="mb-3">
                    <label class="form-label">Select Category <span class="text-danger">*</span></label>
                    <select name="cat_id" class="form-select" required>
                        <option value="">-- Choose Category --</option>
                        @foreach($cat as $category)
                        <option value="{{ $category->id }}" {{ old('cat_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->cat_name }}
                        </option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please select a category.</div>
                </div>

                {{-- Subcategory Name --}}
                <div class="mb-3">
                    <label class="form-label">Subcategory Name <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="sub_cat_name"
                        class="form-control"
                        placeholder="Enter subcategory name"
                        value="{{ old('sub_cat_name') }}"
                        required>
                    <div class="invalid-feedback">Please enter a subcategory name.</div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Add
                    </button>
                </div>
            </form>

            {{-- Subcategory List --}}
            @if($subcat->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center small">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Subcategory Name</th>
                            <th>Category</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subcat as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->sub_cat_name }}</td>
                            <td>{{ $item->category->cat_name ?? '-' }}</td>
                            <td>{{ $item->created_at ? $item->created_at->format('d M Y, h:i A') : '-' }}</td>
                            <td>
                                <a href="{{ route('subcategory.updatesub', $item->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('subcategory.deletesubcat', $item->id) }}" method="GET" class="d-inline" onsubmit="return confirm('Delete this subcategory?');">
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
            <p class="text-center text-muted mt-3">No subcategories found.</p>
            @endif
        </div>
    </div>
</div>

{{-- Simple JS Validation --}}
<script>
    (function() {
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