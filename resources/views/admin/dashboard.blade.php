@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #efefef !important; /* light grey */
    }
    
    /* Sidebar */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 240px;
        background-color: #001f3f; /* dark blue */
        color: white;
        padding-top: 20px;
        transition: transform 0.3s ease;
        z-index: 1000;
    }
    .sidebar h3 a {
        color: white;
        text-decoration: none;
        display: block;
        text-align: center;
        margin-bottom: 30px;
        font-weight: bold;
    }
    .sidebar a {
        display: block;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        transition: background 0.3s;
    }
    .sidebar a:hover {
        background-color: #00509e;
    }
    .sidebar .logout {
        position: absolute;
        bottom: 20px;
        width: 100%;
    }
    /* Content beside sidebar */
    .content-area {
        margin-left: 260px; /* push beside sidebar */
        padding: 20px;
        transition: margin-left 0.3s ease;
    }
    /* Card Styling */
    .card {
        border-radius: 12px;
        margin-bottom: 20px;
        background-color: #001f3f; /* match sidebar */
        color: white;
        min-height: 200px; /* bigger uniform boxes */
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .card .btn {
        border-radius: 8px;
        background-color: white;
        color: #001f3f;
        font-weight: bold;
    }
    /* Toggle button hidden by default */
    .toggle-btn {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        background-color: #001f3f;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        z-index: 1100;
    }
    /* Mobile-specific */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }
        .sidebar.open {
            transform: translateX(0);
        }
        .toggle-btn {
            display: block;
        }
        .content-area {
            margin-left: 0 !important;
        }
    }
</style>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <h3><a href="{{ route('admin.dashboard') }}"><img src="{{ asset('img/logofbwhite.png') }}" alt="Company Logo" width="140"></a></h3>
    <a href="{{ route('admin.drivers.pending') }}">Drivers</a>
    <a href="{{ route('admin.rates.index') }}">Rates</a>
    <a href="{{ route('admin.rides.today') }}">Today's Parcels</a>
    <a href="{{ route('admin.rides.index') }}">All Parcels</a>
    <a href="{{ route('admin.invoices.index') }}">Make Invoice</a>
    <div class="logout">
        {{-- <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form> --}}
        <!-- put inside sidebar where logout button belongs -->
<form id="logout-form" action="{{ route('site.logout') }}" method="POST" class="d-none">
    @csrf
</form>

<a href="#" class="btn btn-danger w-100"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   Logout
</a>

    </div>
</div>

<!-- Toggle button for mobile -->
<button class="toggle-btn" onclick="toggleSidebar()">☰</button>

<!-- Main content -->
<div class="content-area" id="content">
    <h2 class="mb-4 text-center">Admin Dashboard</h2>

    <div class="row">
        <!-- Drivers -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Drivers</h5>
                    <p class="card-text">Approve or reject new driver registrations.</p>
                    <a href="{{ route('admin.drivers.pending') }}" class="btn w-100">Accept Drivers</a>
                </div>
            </div>
        </div>

        <!-- Rates -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Rates</h5>
                    <p class="card-text">Add, update or remove ride rates.</p>
                    <a href="{{ route('admin.rates.index') }}" class="btn w-100">Manage Rates</a>
                </div>
            </div>
        </div>

        <!-- Today Rides -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Today's Parcels</h5>
                    <p class="card-text">View Parcels for today.</p>
                    <a href="{{ route('admin.rides.today') }}" class="btn w-100">Today's Parcels</a>
                </div>
            </div>
        </div>

        <!-- All Rides -->
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">All Parcels</h5>
                    <p class="card-text">View, edit or delete all parcels.</p>
                    <a href="{{ route('admin.rides.index') }}" class="btn w-100">All Parcels</a>
                </div>
            </div>
        </div>
        <!-- Make Invoice -->
<div class="col-md-6 col-lg-4">
    <div class="card shadow-sm text-center">
        <div class="card-body">
            <h5 class="card-title">Make Invoice</h5>
            <p class="card-text">Generate and print driver invoices for any date range.</p>
            <a href="{{ route('admin.invoices.index') }}" class="btn w-100">Make Invoice</a>
        </div>
    </div>
</div>

    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("open");
    }
</script>

@endsection
