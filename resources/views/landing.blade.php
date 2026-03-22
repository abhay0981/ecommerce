@extends('layouts.app')

@section('content')
<style>
/* =========================
   GLOBAL STYLES
========================= */
body {
    background: linear-gradient(135deg, #e3f2fd, #ffffff);
    margin: 0;
    font-family: 'Poppins', sans-serif;
    overflow-x: hidden;
}

/* =========================
   HERO SECTION
========================= */
.hero {
    background: radial-gradient(circle at top left, #0f2027, #203a43, #2c5364);
    color: #fff;
    height: 90vh;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: "";
    position: absolute;
    top: -20%;
    left: -20%;
    width: 150%;
    height: 150%;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
    animation: rotateGlow 15s linear infinite;
}

@keyframes rotateGlow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.hero h1 {
    font-size: 3.8rem;
    font-weight: 800;
    text-shadow: 0px 4px 15px rgba(0,0,0,0.5);
}

.hero span {
    color: #00e0ff;
    text-shadow: 0px 0px 20px rgba(0,255,255,0.6);
}

.hero p {
    font-size: 1.3rem;
    color: #d6e4ff;
}

.hero .btn-primary {
    background: linear-gradient(45deg, #00bcd4, #009688);
    border: none;
    padding: 12px 40px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    box-shadow: 0 10px 20px rgba(0,0,0,0.25);
    transition: all 0.3s ease;
}

.hero .btn-primary:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.35);
}

/* Login Button (Top Right) */
.top-bar {
    position: absolute;
    top: 25px;
    right: 40px;
}
.top-bar a {
    background: rgba(255,255,255,0.2);
    padding: 10px 25px;
    color: #fff;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
    backdrop-filter: blur(5px);
}
.top-bar a:hover {
    background: #fff;
    color: #203a43;
}

/* =========================
   CATEGORY SECTION
========================= */
.category-card {
    background: linear-gradient(145deg, #ffffff, #e6ecf3);
    border-radius: 18px;
    padding: 30px 20px;
    transition: all 0.3s ease-in-out;
    box-shadow: 8px 8px 15px rgba(0,0,0,0.1), -8px -8px 15px rgba(255,255,255,0.6);
}

.category-card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.category-card i {
    font-size: 3rem;
    color: #007bff;
    margin-bottom: 10px;
}

/* =========================
   PRODUCT SECTION
========================= */
.product-card {
    background: #fff;
    border-radius: 16px;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    border: none;
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

.product-card img {
    height: 240px;
    object-fit: cover;
    border-bottom: 1px solid #eee;
}

.product-card .card-body {
    padding: 15px 18px;
}

.product-card .btn-outline-primary {
    border-radius: 50px;
    border-width: 2px;
    transition: all 0.3s ease;
}
.product-card .btn-outline-primary:hover {
    background: linear-gradient(45deg, #00bcd4, #009688);
    border: none;
    color: #fff;
}

/* =========================
   OFFER SECTION
========================= */
.offer-banner {
    background: linear-gradient(135deg, #00bcd4, #007bff);
    color: #fff;
    padding: 70px 0;
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.offer-banner h3 {
    font-weight: 700;
    font-size: 2rem;
}

.offer-banner .btn-danger {
    background: #ff3b3b;
    border: none;
    border-radius: 50px;
    padding: 12px 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.offer-banner .btn-danger:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.25);
}

/* =========================
   FOOTER
========================= */
footer {
    background: #111827;
    color: #ccc;
    padding: 60px 0 20px;
}
footer h6, footer h5 {
    color: #fff;
    font-weight: 600;
}
footer a {
    color: #bbb;
    text-decoration: none;
    transition: 0.3s;
}
footer a:hover {
    color: #00e0ff;
}

/* Responsive Fix */
@media (max-width: 768px) {
    .hero h1 { font-size: 2.5rem; }
    .hero p { font-size: 1rem; }
}
</style>

{{-- HERO SECTION --}}
<section class="hero">
    <div class="top-bar">
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}" class="register-btn">Register</a>
    </div>
    <h1>Welcome to <span>Ecommerce</span></h1>
    <p>Shop amazing products with unbeatable deals — just like Amazon!</p>
    <a href="#products" class="btn btn-primary mt-3">Shop Now</a>
</section>

{{-- CATEGORIES --}}
<section class="py-5 px-5">
    <h2 class="mb-4 fw-bold text-center">Top Categories</h2>
    <div class="row text-center justify-content-center">
        @foreach($cat as $category)
            <div class="col-md-3 mb-4">
                <div class="category-card">
                    <i class="bi bi-bag-check"></i>
                    <h6 class="fw-semibold mt-2">{{ $category->cat_name }}</h6>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- PRODUCTS --}}
<section id="products" class="py-5 px-5 bg-white">
    <h2 class="mb-4 fw-bold text-center">Featured Products</h2>
    <div class="row justify-content-center">
        @foreach($pro as $product)
            <div class="col-md-3 mb-4">
                <div class="card product-card h-100">
                    <img src="{{ asset('uploads/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->product_name }}">
                    <div class="card-body">
                        <h6 class="card-title fw-semibold">{{ $product->product_name }}</h6>
                        <p class="text-muted mb-1">{{ Str::limit($product->description, 50) }}</p>
                        <div class="fw-bold mb-2">₹{{ json_decode($product->price, true)[0] ?? $product->price }}</div>
                        <a href="{{ route('product.details', $product->id) }}" class="btn btn-sm btn-outline-primary w-100">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- OFFER BANNER --}}
<section class="offer-banner text-center">
    <h3>🔥 Big Deals Every Day 🔥</h3>
    <p class="mb-4">Don’t miss out on exclusive offers — save up to 50% on select items!</p>
    <a href="#products" class="btn btn-danger">Shop Deals Now</a>
</section>

{{-- FOOTER --}}
<footer class="mt-5">
    <div class="container-fluid px-5">
        <div class="row">
            <div class="col-md-3 mb-4">
                <h5>Ecommerce</h5>
                <p>Bringing you the best products at the best prices — just like Amazon!</p>
            </div>
            <div class="col-md-3 mb-4">
                <h6>Customer Service</h6>
                <ul class="list-unstyled">
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Returns</a></li>
                    <li><a href="#">Order Tracking</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6>About</h6>
                <ul class="list-unstyled">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h6>Follow Us</h6>
                <a href="#" class="me-2"><i class="bi bi-facebook fs-4"></i></a>
                <a href="#" class="me-2"><i class="bi bi-instagram fs-4"></i></a>
                <a href="#" class="me-2"><i class="bi bi-twitter fs-4"></i></a>
            </div>
        </div>
        <hr style="border-color:#333;">
        <p class="text-center mb-0">&copy; {{ date('Y') }} Ecommerce. All rights reserved.</p>
    </div>
</footer>
@endsection
