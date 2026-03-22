@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Product List</h4>
        <a href="{{ route('product.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Subcategory</th>
                    <th>Price</th>
                    <th>Discount Price</th>
                    <th>Vendor</th>
                    <th>Free Delivery</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($product as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        
                        <td class="text-center">
                            @if($item->image)
                                <img src="{{ asset('uploads/products/' . $item->image) }}" 
                                     alt="Product Image" width="70" height="70" class="rounded">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        
                        <td>{{ $item->product_name }}</td>

                        {{-- Category --}}
                        <td>
                            @php
                                $subcategory = $sub->firstWhere('id', $item->sub_cat_id);
                            @endphp
                            {{ $subcategory->category->cat_name ?? 'N/A' }}
                        </td>

                        {{-- Subcategory --}}
                        <td>{{ $subcategory->sub_cat_name ?? 'N/A' }}</td>

                        {{-- Price / Discount --}}
                        <td>
                            @php $price = json_decode($item->price, true); @endphp
                            {{ is_array($price) ? implode(', ', $price) : $item->price }}
                        </td>
                        <td>
                            @php $dis_price = json_decode($item->dis_price, true); @endphp
                            {{ is_array($dis_price) ? implode(', ', $dis_price) : $item->dis_price }}
                        </td>

                        {{-- Vendor --}}
                        <td>
                            {{ optional($vendor->firstWhere('id', $item->vendor_id))->username ?? 'N/A' }}
                        </td>

                        <td>{{ $item->free_delivery ? 'Yes' : 'No' }}</td>

                        {{-- Actions --}}
                        <td class="text-center">
                            <a href="{{ route('product.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('product.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this product?')" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
