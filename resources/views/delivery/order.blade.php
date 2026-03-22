@extends('layouts.app')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">Pending Orders</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Check if orders exist and contain pending --}}
    @if($order->isNotEmpty() && $order->where('status', 'Pending')->count() > 0)

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Order ID</th>
                    <th>Price</th>
                    <th>Address</th>
                    <th>Order Time</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($order as $del)
                    @if($del->status == "Pending")
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $del->order_id }}</td>
                            <td>{{ $del->price }}</td>
                            <td>{{ $del->address }}</td>
                            <td>
                                {{ $del->updated_at ? $del->updated_at->format('d-m-Y h:i A') : '-' }}
                            </td>

                            <td>
                                <form action="{{ route('delivery.acceptorder', $del->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fa-solid fa-check"></i> Accept Order
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

    @else
        <p class="text-center text-muted">No pending orders found.</p>
    @endif

    <h2 class="mb-4 text-center">Accepted Orders</h2>


    @if($order->isNotEmpty() && $order->where('status', 'Accepted')->count() > 0)

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Order ID</th>
                    <th>Price</th>
                    <th>Address</th>
                    <th>Order Accepted Time</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($order as $del)
                    @if($del->status == "Accepted")
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $del->order_id }}</td>
                            <td>{{ $del->price }}</td>
                            <td>{{ $del->address }}</td>
                            <td>
                                {{ $del->updated_at ? $del->updated_at->format('d-m-Y h:i A') : '-' }}
                            </td>

                            <td>
                                <form action="{{ route('delivery.acceptorder', $del->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fa-solid fa-check"></i> Accept Order
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

    @else
        <p class="text-center text-muted">No pending orders found.</p>
    @endif

</div>
@endsection
