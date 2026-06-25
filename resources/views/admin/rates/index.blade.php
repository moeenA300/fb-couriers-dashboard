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
<div class="container">
    <h2>Manage Rates</h2><h6>Press Update Button to update new rates</h6>
    <div class="mb-5 mt-5"></div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.rates.update', $rate->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Monday Rate</label>
                <input type="number" step="0.01" name="monday_rate" class="form-control" value="{{ $rate->monday_rate }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Tuesday Rate</label>
                <input type="number" step="0.01" name="tuesday_rate" class="form-control" value="{{ $rate->tuesday_rate }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Wednesday Rate</label>
                <input type="number" step="0.01" name="wednesday_rate" class="form-control" value="{{ $rate->wednesday_rate }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Thursday Rate</label>
                <input type="number" step="0.01" name="thursday_rate" class="form-control" value="{{ $rate->thursday_rate }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Friday Rate</label>
                <input type="number" step="0.01" name="friday_rate" class="form-control" value="{{ $rate->friday_rate }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Saturday Rate</label>
                <input type="number" step="0.01" name="saturday_rate" class="form-control" value="{{ $rate->saturday_rate }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Sunday Rate</label>
                <input type="number" step="0.01" name="sunday_rate" class="form-control" value="{{ $rate->sunday_rate }}">
            </div>
            {{-- <div class="col-md-4 mb-3">
                <label>Special Rate</label>
                <input type="number" step="0.01" name="special_rate" class="form-control" value="{{ $rate->special_rate }}">
            </div> --}}
            <input type="hidden" name="special_rate" value="{{ $rate->sunday_rate }}">
        </div>

        <button type="submit" class="btn btn-success">Update Rates</button>
    </form>
</div>
@endsection
