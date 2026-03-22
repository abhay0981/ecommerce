@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    {{-- Welcome Section --}}
    <div class="bg-white shadow-sm rounded-4 p-4 mb-4">
        <h2 class="fw-bold text-dark mb-2">Welcome, {{ session('user_name') }}</h2>
        <p class="text-muted mb-0">
            <strong>Your Role:</strong> 
            <span class="text-primary">{{ $roles[session('role')] ?? 'Unknown' }}</span>
        </p>
    </div>

    {{-- Quick Stats Section --}}
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Users</h6>
                    <h2 class="fw-bold text-primary mb-0">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Orders</h6>
                    <h2 class="fw-bold text-success mb-0">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Revenue</h6>
                    <h2 class="fw-bold text-info mb-0">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Pending Tasks</h6>
                    <h2 class="fw-bold text-danger mb-0">0</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Activity Section --}}
    <div class="card border-0 shadow-sm rounded-4 mt-4">
        <div class="card-header bg-white fw-bold fs-5">Recent Activities</div>
        <div class="card-body">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Activity</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Abhay</td>
                        <td>Created a new order</td>
                        <td>2025-10-27</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Chanakya</td>
                        <td>Updated product list</td>
                        <td>2025-10-26</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Ravi</td>
                        <td>Added new customer</td>
                        <td>2025-10-25</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
