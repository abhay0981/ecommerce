@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .cart-container {
        background: linear-gradient(145deg, #ffffff, #e6ecf3);
        border-radius: 20px;
        box-shadow: 8px 8px 15px rgba(0, 0, 0, 0.1), -8px -8px 15px rgba(255, 255, 255, 0.6);
        padding: 40px;
        margin-top: 60px;
        transition: all 0.3s ease-in-out;
    }

    .cart-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .cart-table th {
        background: linear-gradient(45deg, #00bcd4, #009688);
        color: white;
        text-align: center;
        border: none;
        padding: 15px;
    }

    .cart-table td {
        vertical-align: middle;
        text-align: center;
        padding: 15px;
    }

    .cart-img {
        width: 90px;
        height: 90px;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }

    .btn-outline-danger {
        border-radius: 30px;
        padding: 6px 18px;
        transition: 0.3s;
    }

    .btn-outline-danger:hover {
        background: #e57373;
        color: white;
    }

    .checkout-btn {
        background: linear-gradient(45deg, #00bcd4, #009688);
        color: white;
        border: none;
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .checkout-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
    }

    .empty-cart {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-cart img {
        width: 200px;
        opacity: 0.8;
        margin-bottom: 20px;
    }

    .empty-cart h3 {
        color: #555;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .cart-container {
            padding: 20px;
        }

        .cart-img {
            width: 70px;
            height: 70px;
        }
    }
</style>

<div class="container py-5">
    <div class="cart-container">
        <h2 class="fw-bold mb-4 text-center text-dark">🛒 Your Shopping Cart</h2>

        @if($cart->count() > 0)
        <div class="table-responsive">
            <table class="table cart-table align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Added On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $item)
                    @php
                    $productData = $product->firstWhere('id', $item->product_id);

                    $variant = $item->product_variant_id ?? '—';
                    $variantList = json_decode($productData->variant, true);
                    $variantIds = json_decode($productData->variant_id, true);
                    $priceList = json_decode($productData->price, true);

                    // Default price
                    $price = $productData->price;
                    if (is_array($variantIds) && ($key = array_search($variant, $variantIds)) !== false) {
                    $price = $priceList[$key] ?? $price;
                    $variant = $variantList[$key] ?? $variant;
                    }
                    @endphp

                    <tr>
                        <td>
                            <div class="d-flex align-items-center justify-content-center gap-3">
                                <img src="{{ asset('uploads/products/' . $productData->image) }}" class="cart-img" alt="">
                                <div>
                                    <strong>{{ $productData->product_name }}</strong><br>
                                    <small class="text-muted">{{ Str::limit($productData->description, 40) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $variant }}</td>
                        <td><strong>₹{{ number_format($price, 2) }}</strong></td>
                        <td>{{ $item->qty }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->added_date)->format('d M Y') }}</td>
                        <td>
                            <form action="{{ route('cart.removeCart', $item->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="text-end mt-4">
            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                @foreach($cart as $item)
                <input type="hidden" name="cart_ids[]" value="{{ $item->id }}">
                @endforeach
                <button type="submit" class="checkout-btn">Proceed to Checkout →</button>
            </form>
        </div>


        @else
        <div class="empty-cart">
            <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" alt="Empty Cart">
            <h3>Your cart is empty!</h3>
            <p class="text-muted">Looks like you haven’t added anything yet.</p>
            <a href="{{ route('landing') }}" class="btn btn-outline-secondary mt-3">← Continue Shopping</a>
        </div>
        @endif
    </div>
</div>
@endsection