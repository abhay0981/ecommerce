@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Add Product</h3>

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

    {{-- Add Product Form --}}
    <form action="{{ route('product.create') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                <input type="text" name="product_name" class="form-control" value="{{ old('product_name') }}" required>
            </div>

        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Category <span class="text-danger">*</span></label>
                <select name="cat_id" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    @foreach($sub as $subcat)
                        <option value="{{ $subcat->cat_id }}">{{ $subcat->category->cat_name ?? 'Unknown Category' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Subcategory</label>
                <select name="sub_cat_id" class="form-control">
                    <option value="">-- Select Subcategory --</option>
                    @foreach($sub as $item)
                        <option value="{{ $item->id }}">{{ $item->sub_cat_name ?? 'N/A' }}</option>
                    @endforeach
                </select>
            </div>
        </div>

      <div id="variant-container">
            <div class="row mb-3 variant-row">
                <div class="col-md-4">
                    <input type="hidden" name="variant_id[]" id="variant_id" value="1">
                    <label class="form-label">Variant <span class="text-danger">*</span></label>
                    <input type="text" name="variant[]" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="number" name="price[]" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Discount Price</label>
                    <input type="number" name="dis_price[]" class="form-control">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-success add-variant">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Add-ons</label>
            <input type="text" name="add_ons" class="form-control" value="{{ old('add_ons') }}">
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Free Delivery</label>
                <select name="free_delivery" class="form-control">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Add Product</button>
    </form>
</div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('variant-container');

    container.addEventListener('click', function(e) {
        if (e.target.closest('.add-variant')) {
            e.preventDefault();
            const row = e.target.closest('.variant-row');
            const clone = row.cloneNode(true);

            // Find all current rows
            const totalRows = container.querySelectorAll('.variant-row').length;

            // Clear input values in the cloned row
            clone.querySelectorAll('input[type="text"], input[type="number"]').forEach(input => input.value = '');

            // ✅ Auto-increment hidden variant_id
            const hiddenInput = clone.querySelector('#variant_id');
            hiddenInput.value = totalRows + 1;

            // Change + button to - button in cloned row
            const btn = clone.querySelector('.add-variant');
            btn.classList.remove('btn-success', 'add-variant');
            btn.classList.add('btn-danger', 'remove-variant');
            btn.innerHTML = '<i class="bi bi-dash"></i>';

            container.appendChild(clone);
        }

        // Handle removing variant rows
        if (e.target.closest('.remove-variant')) {
            e.preventDefault();
            e.target.closest('.variant-row').remove();

            // ✅ Reorder variant_id values after removal
            const rows = container.querySelectorAll('.variant-row');
            rows.forEach((row, index) => {
                row.querySelector('.variant_id').value = index + 1;
            });
        }
    });
});
</script>
@endsection

