@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f5f6fa !important;
    }
    /* Sidebar */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 240px;
        background-color: #001f3f;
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
        margin-left: 260px;
        padding: 20px;
        transition: margin-left 0.3s ease;
    }
    /* Card Styling */
    .card {
        border-radius: 12px;
        margin-bottom: 20px;
        background-color: #001f3f;
        color: white;
        min-height: 180px;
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
    /* Toggle button for mobile */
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
    <h3><a href="{{ route('driver.dashboard') }}"><img src="{{ asset('img/logofbwhite.png') }}" alt="Company Logo" width="140"></a></h3>
    <a href="{{ route('driver.rides.create') }}">Add Parcels</a>
    <div class="logout">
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
<div class="content-area">
    <h2 class="mb-4 text-center">Driver Dashboard</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Welcome Card -->
    <div class="card shadow-sm text-center">
        <div class="card-body">
            <h4>Welcome, {{ auth('driver')->user()->name }}</h4>
            <p>Status: <strong>{{ ucfirst(auth('driver')->user()->status) }}</strong></p>
        </div>
    </div>

    <!-- Add Ride Card -->
    <div class="card shadow-sm text-center">
        <div class="card-body">
            <h5 class="card-title">Add Parcels</h5>
            <p class="card-text">Create a new parcel.</p>
            <a href="{{ route('driver.rides.create') }}" class="btn w-100">➕ Add Parcels</a>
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
