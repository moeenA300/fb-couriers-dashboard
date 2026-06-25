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
        
<form id="logout-form" action="{{ route('site.logout') }}" method="POST" class="d-none">
    @csrf
</form>

<a href="#" class="btn btn-danger w-100"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   Logout
</a>

    </div>
</div>


<button class="toggle-btn" onclick="toggleSidebar()">☰</button>

<div class="container">
    <h2>Generate Driver Invoices</h2>

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Driver Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Generate Invoice</th>
            </tr>
        </thead>
        <tbody>
            @foreach($drivers as $driver)
            <tr>
                <td>{{ $driver->id }}</td>
                <td>{{ $driver->name }}</td>
                <td>{{ $driver->email }}</td>
                <td>{{ $driver->phone }}</td>
                <td>
                 
                    <button class="btn btn-primary" 
                            onclick="openInvoiceModal({{ $driver->id }}, '{{ $driver->name }}')">
                        Generate Invoice
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="invoiceForm" method="POST">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Invoice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="driverName"></p>
                <div class="mb-3">
                    <label>From Date</label>
                    <input type="date" name="from" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>To Date</label>
                    <input type="date" name="to" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Generate</button>
            </div>
        </div>
    </form>
  </div>
</div>

<script>
function openInvoiceModal(driverId, driverName) {
    const form = document.getElementById('invoiceForm');
    form.action = `/admin/invoices/generate/${driverId}`;
    document.getElementById('driverName').innerText = 'Driver: ' + driverName;
    const modal = new bootstrap.Modal(document.getElementById('invoiceModal'));
    modal.show();
}
</script>
@endsection
