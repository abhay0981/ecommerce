@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Product</h3>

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

    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                <input type="text" name="product_name" class="form-control"
                       value="{{ old('product_name', $product->product_name) }}" required>
            </div>

           
        </div>

        {{-- Category & Subcategory --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="cat_id" class="form-control">
                    <option value="">-- Select Category --</option>
                    @foreach($sub as $subcat)
                        <option value="{{ $subcat->cat_id }}"
                            {{ $product->cat_id == $subcat->cat_id ? 'selected' : '' }}>
                            {{ $subcat->category->cat_name ?? 'Unknown Category' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Subcategory</label>
                <select name="sub_cat_id" class="form-control">
                    <option value="">-- Select Subcategory --</option>
                    @foreach($sub as $item)
                        <option value="{{ $item->id }}"
                            {{ $product->sub_cat_id == $item->id ? 'selected' : '' }}>
                            {{ $item->sub_cat_name ?? 'N/A' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Variant / Price / Discount --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Variant</label>
                <input type="text" name="variant" class="form-control"
                       value="{{ old('variant', json_decode($product->variant, true)[0] ?? '') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Price</label>
                <input type="number" name="price" class="form-control"
                       value="{{ old('price', json_decode($product->price, true)[0] ?? '') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Discount Price</label>
                <input type="number" name="dis_price" class="form-control"
                       value="{{ old('dis_price', json_decode($product->dis_price, true)[0] ?? '') }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required>
                {{ old('description', $product->description) }}
            </textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Add-ons</label>
            <input type="text" name="add_ons" class="form-control"
                   value="{{ old('add_ons', $product->add_ons) }}">
        </div>

        {{-- Image --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Current Image</label><br>
                @if($product->image)
                    <img src="{{ asset('uploads/products/' . $product->image) }}" alt="Product Image" width="100">
                @else
                    <span class="text-muted">No image uploaded</span>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label">Change Image</label>
                <input type="file" name="image" class="form-control">
            </div>
        </div>

        {{-- Free Delivery --}}
        <div class="mb-3">
            <label class="form-label">Free Delivery</label>
            <select name="free_delivery" class="form-control">
                <option value="0" {{ $product->free_delivery == 0 ? 'selected' : '' }}>No</option>
                <option value="1" {{ $product->free_delivery == 1 ? 'selected' : '' }}>Yes</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success mt-3">Update Product</button>
        <a href="{{ route('product.show') }}" class="btn btn-secondary mt-3">Back to List</a>
    </form>
</div>
@endsection
