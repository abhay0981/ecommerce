@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    .checkout-container {
        background: linear-gradient(145deg, #ffffff, #e6ecf3);
        border-radius: 20px;
        box-shadow: 8px 8px 15px rgba(0, 0, 0, 0.1), -8px -8px 15px rgba(255, 255, 255, 0.6);
        padding: 40px;
        margin-top: 60px;
        transition: all 0.3s ease-in-out;
    }

    .checkout-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .summary-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        padding: 20px;
        transition: all 0.3s ease;
    }

    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .summary-card table th, .summary-card table td {
        padding: 10px;
        vertical-align: middle;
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

    .form-control {
        border-radius: 12px;
        border: 1px solid #ccc;
        padding: 10px 15px;
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: #009688;
        box-shadow: 0 0 8px rgba(0, 150, 136, 0.2);
    }

    .checkout-heading {
        text-align: center;
        color: #203a43;
        font-weight: 700;
        margin-bottom: 30px;
    }

    @media (max-width: 768px) {
        .checkout-container {
            padding: 25px;
        }

        .checkout-heading {
            font-size: 1.6rem;
        }
    }
</style>

<div class="container py-5">
    <div class="checkout-container">
        <h2 class="checkout-heading">🧾 Checkout</h2>

        <form action="{{ route('place.order') }}" method="POST">
            @csrf
            <div class="row g-4">
                <!-- Address Section -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Delivery Address</label>
                    <textarea name="address" class="form-control" rows="4" placeholder="Enter your delivery address..." required></textarea>
                </div>

                <!-- Order Summary Section -->
                <div class="col-md-6">
                    <div class="summary-card">
                        <h5 class="mb-3 text-center fw-bold text-dark">Order Summary</h5>
                        <table class="table mb-0">
                            <tbody>
                                @foreach($productData as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item['product']->product_name }}</strong><br>
                                            <small class="text-muted">Variant: {{ $item['variant'] }}</small><br>
                                            <small class="text-muted">Qty: {{ $item['qty'] }}</small>
                                        </td>
                                        <td class="text-end">
                                            ₹{{ number_format($item['subtotal'], 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="table-light">
                                    <th>Total</th>
                                    <th class="text-end text-success">₹{{ number_format($total, 2) }}</th>
                                </tr>
                            </tbody>
                        </table>
                        <input type="hidden" name="total" value="{{ $total }}">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="text-end mt-4">
                <button type="submit" class="checkout-btn">Place Order →</button>
            </div>
        </form>
    </div>
</div>
@endsection
