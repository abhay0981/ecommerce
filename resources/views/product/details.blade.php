@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
    }

    .product-details {
        background: linear-gradient(145deg, #ffffff, #e6ecf3);
        border-radius: 20px;
        box-shadow: 8px 8px 15px rgba(0, 0, 0, 0.1), -8px -8px 15px rgba(255, 255, 255, 0.6);
        padding: 40px;
        margin-top: 60px;
        transition: all 0.3s ease-in-out;
    }

    .product-details:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .product-details img {
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        height: 400px;
        width: 100%;
        object-fit: cover;
    }

    .product-info h2 {
        font-weight: 700;
        color: #203a43;
    }

    .product-info h4 {
        font-weight: 700;
        color: #009688;
    }

    .product-info p {
        color: #555;
        line-height: 1.7;
    }

    .variant-btn {
        display: inline-block;
        background: #f1f1f1;
        border-radius: 30px;
        padding: 8px 18px;
        margin: 5px;
        cursor: pointer;
        font-weight: 500;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .variant-btn:hover {
        background: #e0f2f1;
        border-color: #009688;
    }

    .variant-btn.active {
        background: #009688;
        color: #fff;
        border-color: #00796b;
        box-shadow: 0 5px 15px rgba(0, 150, 136, 0.3);
    }

    .btn-outline-secondary {
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 600;
        border-width: 2px;
        transition: all 0.3s ease;
    }

    .btn-outline-secondary:hover {
        background: linear-gradient(45deg, #00bcd4, #009688);
        border: none;
        color: #fff;
        transform: translateY(-3px);
    }

    .add-to-cart-btn {
        background: linear-gradient(45deg, #00bcd4, #009688);
        border: none;
        border-radius: 50px;
        padding: 12px 30px;
        color: #fff;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .add-to-cart-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
    }

    @media (max-width: 768px) {
        .product-details {
            padding: 20px;
        }

        .product-info h2 {
            font-size: 1.8rem;
        }

        .product-details img {
            height: 300px;
        }
    }
</style>

<div class="container py-5">
    <div class="product-details">
        <div class="row align-items-center">
            <div class="col-md-5 mb-4 mb-md-0">
                <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->product_name }}">
            </div>

            <div class="col-md-7 product-info">
                <h2 class="fw-bold mb-3">{{ $product->product_name }}</h2>

                <h4 class="text-success mb-3">
                    <span id="product-price">{{ json_decode($product->price, true)[0] ?? $product->price }}</span>
                </h4>

                <p class="mb-4">{{ $product->description }}</p>

                @php
                    $variants     = json_decode($product->variant, true);
                    $prices       = json_decode($product->price, true);
                    $dis_prices   = json_decode($product->dis_price, true);
                    $variant_ids  = json_decode($product->variant_id, true);
                @endphp

                @if(!empty($variants) && is_array($variants))
                <div class="mb-4">
                    <h5 class="fw-semibold">Available Variants:</h5>
                    <div id="variant-list">
                        @foreach($variants as $index => $variant)
                            <span class="variant-btn"
                                  data-price="{{ $prices[$index] ?? 0 }}"
                                  data-dis="{{ $dis_prices[$index] ?? 0 }}"
                                  data-variant-id="{{ $variant_ids[$index] ?? '' }}">
                                {{ $variant }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="d-flex gap-3">
                    <form action="{{ route('product.addtocart', $product->id) }}" method="POST" id="cart-form">
                        @csrf
                        {{-- Hidden input for selected variant --}}
                        <input type="hidden" name="variant_id" id="selected-variant-id" value="{{ $variant_ids[0] ?? '' }}">
                        <button type="submit" class="btn btn-primary add-to-cart-btn">
                            🛒 Add to Cart
                        </button>
                    </form>

                    <a href="{{ route('landing') }}" class="btn btn-outline-secondary">
                        ← Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ JavaScript for variant click functionality --}}
<script>
    const variantButtons = document.querySelectorAll('.variant-btn');
    const priceDisplay = document.getElementById('product-price');
    const selectedVariantInput = document.getElementById('selected-variant-id');

    function selectVariant(btn) {
        // Remove active state from all
        variantButtons.forEach(b => b.classList.remove('active'));

        // Add active state to clicked
        btn.classList.add('active');

        // Get data attributes
        const price = parseFloat(btn.dataset.price) || 0;
        const discount = parseFloat(btn.dataset.dis) || 0;

        // Calculate discounted price if applicable
        let finalPrice = price;
        let priceHTML = '';

        if (discount > 0) {
            const discountAmount = (price * discount) / 100;
            finalPrice = price - discountAmount;
            priceHTML = `<span style="text-decoration:line-through;color:gray;font-size:0.9em;">₹${price.toFixed(2)}</span> 
                         <span class="text-success fw-bold ms-2">₹${finalPrice.toFixed(2)}</span> 
                         <small class="text-danger">(${discount}% OFF)</small>`;
        } else {
            priceHTML = `₹${price.toFixed(2)}`;
        }

        // Update displayed price
        priceDisplay.innerHTML = priceHTML;

        // Update hidden variant ID
        selectedVariantInput.value = btn.dataset.variantId;
    }

    // Add click listeners
    variantButtons.forEach(btn => {
        btn.addEventListener('click', () => selectVariant(btn));
    });

    // Default: select first variant if exists
    if (variantButtons.length > 0) {
        selectVariant(variantButtons[0]);
    }
</script>
@endsection
