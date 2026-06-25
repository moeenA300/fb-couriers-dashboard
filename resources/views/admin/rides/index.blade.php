@extends('layouts.app')

@section('content')
<style>
    /* Sidebar styling */
    #sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 250px;
        height: 100vh;
        background: #0b1d3a; /* Dark blue */
        color: #fff;
        padding: 20px;
        z-index: 1000;
    }

    #sidebar h4 a {
        color: #fff;
        text-decoration: none;
    }

    #sidebar .nav-link {
        color: #fff;
        margin-bottom: 10px;
    }

    #sidebar .nav-link:hover {
        background: #133c7a;
        border-radius: 5px;
    }

    /* Main content pushes right */
    #content {
    margin-left: 0px;
    padding: 20px;
    background: #f8f9fa;
    min-height: 100vh;
    width: 100%; /* allow full width */
}


    .table {
    width: 100% !important;
    table-layout: auto;
}


    /* Mobile adjustments */
    @media (max-width: 768px) {
        #sidebar {
            display: none;
        }
        #content {
            margin-left: 0;
            width: 100%;
        }
    }
</style>

<!-- Sidebar -->
<nav id="sidebar">
    <h4 class="mb-4">
        <a href="{{ route('admin.dashboard') }}"><img src="{{ asset('img/logofbwhite.png') }}" alt="Company Logo" width="140"></a>
    </h4>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.rides.index') }}" class="nav-link">All Parcels</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.rides.today') }}" class="nav-link">Today’s Parcels</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.drivers.pending') }}" class="nav-link">Pending Drivers</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.invoices.index') }}" class="nav-link">Make Invoice</a>
        </li>
    </ul>
    <hr class="bg-light">
    <form id="logout-form" action="{{ route('site.logout') }}" method="POST" class="d-none">
    @csrf
</form>

<a href="#" class="btn btn-danger w-100"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   Logout
</a>
</nav>

<!-- Mobile Sidebar Toggle -->
<div class="d-md-none bg-dark text-white p-2 w-100">
    <button class="btn btn-outline-light" id="sidebarToggle">☰ Menu</button>
</div>

<!-- Page Content -->
<div id="content" class="w-100">
    <h2 class="mb-3">All Parcels</h2>

    <div class="row mb-3">
        <div class="col-md-8">
            <form method="GET" action="{{ route('admin.rides.index') }}">
                <div class="input-group">
                    <input class="form-control" type="text" name="search" placeholder="Search by driver, email, id, date, day..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Search</button>
                </div>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.rides.today') }}" class="btn btn-info">Today’s Parcels</a>
        </div>
    </div>

    <div class="card w-100">
        <div class="card-body table-responsive w-100">
            <table class="table table-striped table-bordered align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Driver</th>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Successful Deliveries</th>
                        <th>Deliveries Rate</th>
                        <th>Deliveries Total</th>
                        <th>Successful Collections</th>
                        <th>Collections Rate</th>
                        <th>Collections Total</th>
                        <th>Gross Total</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rides as $ride)
                        <tr>
                            <td>{{ $ride->id }}</td>
                            <td>
                                {{ optional($ride->driver)->name ?? 'N/A' }}<br>
                                <small class="text-muted">{{ optional($ride->driver)->email ?? '' }}</small>
                            </td>
                            <td>{{ $ride->date }}</td>
                            <td>{{ $ride->day }}</td>
                            <td>{{ $ride->normal_orders }}</td>
                            <td>{{ number_format($ride->normal_rate, 2) }}</td>
                            <td>{{ number_format($ride->normal_total, 2) }}</td>
                            <td>{{ $ride->special_orders }}</td>
                            <td>{{ number_format($ride->special_rate, 2) }}</td>
                            <td>{{ number_format($ride->special_total, 2) }}</td>
                            <td>{{ number_format($ride->gross_total, 2) }}</td>
                            <td style="width:110px;">
                                @if($ride->image_path)
                                    <a href="{{ asset('storage/' . $ride->image_path) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $ride->image_path) }}" style="max-width:90px; max-height:60px;" class="img-thumbnail" />
                                    </a>
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.rides.edit', $ride->id) . '?from=all' }}" class="btn btn-sm btn-warning mb-1">Edit</a>

                                <form action="{{ route('admin.rides.destroy', $ride->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this ride?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="text-center">No rides found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $rides->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Sidebar Toggle Script -->
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.style.display = (sidebar.style.display === 'block') ? 'none' : 'block';
        });
    }
});
</script>
@endpush
@endsection
