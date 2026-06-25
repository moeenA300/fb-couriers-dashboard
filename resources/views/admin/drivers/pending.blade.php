@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f5f6fa !important; /* light grey */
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
        margin-left: 260px; /* beside sidebar */
        padding: 20px;
        transition: margin-left 0.3s ease;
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

<!-- Main Content -->
<div class="container-fluid bg-light min-vh-100 p-4">
    <h2 class="mb-4">Pending Drivers</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($drivers->isEmpty())
        <div class="alert alert-info">No pending drivers.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($drivers as $driver)
                        <tr>
                            <td>{{ $driver->name }}</td>
                            <td>{{ $driver->email }}</td>
                            <td>{{ $driver->phone }}</td>
                            <td>{{ $driver->created_at->format('d M Y') }}</td>
                            <td>
                                <form action="{{ route('admin.drivers.accept', $driver->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Accept</button>
                                </form>
                                <form action="{{ route('admin.drivers.reject', $driver->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("open");
    }
</script>
@endsection
