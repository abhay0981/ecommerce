<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Laravel Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --sidebar-active: #0ea5e9;
            --text-color: #e2e8f0;
            --accent-color: #0ea5e9;
        }

        body {
            display: flex;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8fafc;
        }


        /* Sidebar */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .sidebar h4 {
            color: #fff;
            background: var(--accent-color);
            margin: 0;
            padding: 15px 0;
            text-align: center;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .sidebar a,
        .dropdown-btn {
            color: var(--text-color);
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar a:hover,
        .dropdown-btn:hover {
            background: var(--sidebar-hover);
            border-left: 3px solid var(--accent-color);
            color: #fff;
        }

        .sidebar a.active {
            background: var(--sidebar-hover);
            border-left: 3px solid var(--accent-color);
            color: #fff;
            font-weight: 600;
        }

        .dropdown-btn {
            cursor: pointer;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            outline: none;
        }

        .dropdown-container {
            display: none;
            background-color: #2d3748;
        }

        .dropdown-container a {
            padding-left: 40px;
            font-size: 0.95rem;
        }

        /* Main Content */
        .main-content {
            flex-grow: 1;
            padding: 30px;
            background: #f8fafc;
            overflow-y: auto;
        }

        .logout {
            margin-top: auto;
            background-color: #dc2626;
            text-align: center;
            color: #fff !important;
            font-weight: 500;
        }

        .logout:hover {
            background-color: #b91c1c;
            border-left: 3px solid transparent;
        }

        .main-content.no-padding {
            padding: 0 !important;
        }
    </style>
</head>

<body>
    @if (!request()->routeIs(['landing', 'product.details']))
    <div class="sidebar">
        <h4>📊 Dashboard</h4>

        <a href="#" class="active">Home</a>
        @if (session('role')== '1')
        <button class="dropdown-btn">Vendor ▾</button>
        <div class="dropdown-container">
            <a href="{{ route('master.vendor') }}">Add</a>
            <a href="{{ route('master.vendorlist') }}">List</a>
        </div>


        <button class="dropdown-btn">Delivery ▾</button>
        <div class="dropdown-container">
            <a href="{{ route('delivery.addpartner') }}">Add</a>
            <a href="{{ route('delivery.partnerlist') }}">List</a>
        </div>

        <button class="dropdown-btn">Category ▾</button>
        <div class="dropdown-container">
            <a href="{{ route('category.add') }}">Add</a>
        </div>
        <button class="dropdown-btn">Sub Category ▾</button>
        <div class="dropdown-container">
            <a href="{{ route('subcategory.addsubcategory') }}">Add</a>
        </div>

        <a href="{{route('user')}}">User List</a>
        @endif
        @if (session('role') == '2')
        <button class="dropdown-btn">Product ▾</button>
        <div class="dropdown-container">
            <a href="{{ route('product.addproduct') }}">Add</a>
            <a href="{{ route('product.show') }}">List</a>
        </div>

        <a href="#">History</a>
        @endif
        @if (session('role') == '3')
        <a href="{{route('product.cartlist')}}">Cart</a>
        @endif
        @if (session('role') == '4')
            <a href="{{route('delivery.order')}}">Orders</a>
        @endif
        <a href="{{ route('landing') }}">Landing Page</a>
        <a href="#">Settings</a>

        <a href="{{ route('logout') }}" class="logout">Logout</a>
    </div>
    @endif
    @php
    $isLanding = request()->routeIs('landing');
    @endphp
    <div class="main-content {{ $isLanding ? 'no-padding' : '' }}">
        @yield('content')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll(".dropdown-btn");
            dropdowns.forEach(btn => {
                btn.addEventListener("click", function() {
                    const dropdown = this.nextElementSibling;
                    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
                    this.textContent = dropdown.style.display === "block" ?
                        this.textContent.replace("▾", "▴") :
                        this.textContent.replace("▴", "▾");
                });
            });
        });
    </script>

</body>

</html>