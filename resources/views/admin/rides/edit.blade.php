@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-3">Edit Ride #{{ $ride->id }}</h2>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.rides.update', $ride->id) }}" method="POST" enctype="multipart/form-data" id="editRideForm">
                @csrf
                @method('PUT')

                <input type="hidden" name="from" value="{{ request('from', 'all') }}">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Driver</label>
                        <select name="driver_id" class="form-select" required>
                            @foreach($drivers as $d)
                                <option value="{{ $d->id }}" {{ $ride->driver_id == $d->id ? 'selected' : '' }}>
                                    {{ $d->name }} — {{ $d->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="{{ $ride->date }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Day</label>
                        <input type="text" name="day" class="form-control" value="{{ $ride->day }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Normal Orders</label>
                        <input type="number" min="0" name="normal_orders" id="normal_orders" class="form-control" value="{{ $ride->normal_orders }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Normal Rate</label>
                        <input type="number" step="0.01" min="0" name="normal_rate" id="normal_rate" class="form-control" value="{{ number_format($ride->normal_rate, 2, '.', '') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Normal Total</label>
                        <input type="text" name="normal_total" id="normal_total" class="form-control" value="{{ number_format($ride->normal_total, 2) }}" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Special Orders</label>
                        <input type="number" min="0" name="special_orders" id="special_orders" class="form-control" value="{{ $ride->special_orders }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Special Rate</label>
                        <input type="number" step="0.01" min="0" name="special_rate" id="special_rate" class="form-control" value="{{ number_format($ride->special_rate, 2, '.', '') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Special Total</label>
                        <input type="text" name="special_total" id="special_total" class="form-control" value="{{ number_format($ride->special_total, 2) }}" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Gross Total</label>
                        <input type="text" name="gross_total" id="gross_total" class="form-control" value="{{ number_format($ride->gross_total, 2) }}" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Current Image</label><br>
                        @if($ride->image_path)
                            <img src="{{ asset('storage/' . $ride->image_path) }}" style="max-width:240px; display:block;" class="img-thumbnail mb-2">
                        @else
                            <div class="text-muted mb-2">No image uploaded</div>
                        @endif
                        <label class="form-label">Change Image (optional)</label>
                        <input type="file" name="image_path" class="form-control">
                    </div>

                </div> <!-- row -->

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">Update Ride</button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Inline JS for auto-calculation -->
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const normalOrders = document.getElementById('normal_orders');
    const normalRate = document.getElementById('normal_rate');
    const normalTotal = document.getElementById('normal_total');

    const specialOrders = document.getElementById('special_orders');
    const specialRate = document.getElementById('special_rate');
    const specialTotal = document.getElementById('special_total');

    const grossTotal = document.getElementById('gross_total');

    function calc() {
        const nOrders = parseInt(normalOrders.value || 0, 10);
        const nRate = parseFloat(normalRate.value || 0);
        const sOrders = parseInt(specialOrders.value || 0, 10);
        const sRate = parseFloat(specialRate.value || 0);

        const nTot = +(nOrders * nRate).toFixed(2);
        const sTot = +(sOrders * sRate).toFixed(2);
        const gTot = +(nTot + sTot).toFixed(2);

        normalTotal.value = nTot.toFixed(2);
        specialTotal.value = sTot.toFixed(2);
        grossTotal.value = gTot.toFixed(2);
    }

    [normalOrders, normalRate, specialOrders, specialRate].forEach(el => {
        el.addEventListener('input', calc);
    });

    // initial calc on load
    calc();
});
</script>
@endpush

@endsection
