@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<div class="container mt-4">
    <h2 class="mb-4 text-center">Subcategory List</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show small" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show small" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Subcategory Table --}}
    @if($subcat->count() > 0)
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center small">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Parent Category</th>
                        <th>Subcategory Name</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subcat as $key => $subcategory)
                    <tr>
                        <form action="{{ route('subcategory.updatesubcat', $subcategory->id) }}" method="POST">
                            @csrf
                            <td>{{ $key + 1 }}</td>

                            {{-- Parent Category Dropdown --}}
                            <td>
                                <select name="cat_id" class="form-select form-select-sm text-center" required>
                                    @foreach($cat as $category)
                                        <option value="{{ $category->id }}" 
                                            {{ $subcategory->cat_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->cat_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            {{-- Subcategory Name --}}
                            <td>
                                <input type="text" 
                                       name="sub_cat_name" 
                                       value="{{ $subcategory->sub_cat_name }}" 
                                       class="form-control text-center" 
                                       required>
                            </td>

                            {{-- Created At --}}
                            <td>
                                {{ $subcategory->created_at ? $subcategory->created_at->format('d-m-Y h:i A') : '-' }}
                            </td>

                            {{-- Action Buttons --}}
                            <td class="d-flex justify-content-center">
                                <button type="submit" class="btn btn-sm btn-success me-1">
                                    <i class="bi bi-save"></i> Update
                                </button>
                            </td>
                        </form>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-center text-muted mt-3">No subcategories found.</p>
    @endif
</div>
@endsection
