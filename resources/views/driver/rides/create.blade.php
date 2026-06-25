@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Add Ride — <small class="text-muted">{{ $date }} / {{ $day }}</small></h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('driver.rides.store') }}" enctype="multipart/form-data" id="rideForm">
        @csrf

        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Date</label>
                <input type="date" class="form-control" name="date" value="{{ $date }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Day</label>
                <input type="text" class="form-control" name="day" value="{{ $day }}" readonly>
            </div>

            <div class="col-md-3">
                <label class="form-label">Sucessful Deliveries</label>
                <input type="number" min="0" step="1" class="form-control" name="normal_orders" id="normal_orders" value="0" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Deliveries Rate</label>
                <input type="text" class="form-control" id="normal_rate_display" value="{{ number_format($normal_rate, 2) }}" readonly>
                <input type="hidden" name="normal_rate" id="normal_rate" value="{{ $normal_rate }}">
            </div>

            <div class="col-md-4 mt-2">
                <label class="form-label">Deliveries Total</label>
                <input type="text" class="form-control" id="normal_total_display" value="0.00" readonly>
                <input type="hidden" name="normal_total" id="normal_total" value="0.00">
            </div>

            <div class="col-md-3 mt-2">
                <label class="form-label">Sucessful Collections</label>
                <input type="number" min="0" step="1" class="form-control" name="special_orders" id="special_orders" value="0" required>
            </div>

            <div class="col-md-3 mt-2">
                <label class="form-label">Collections Rate</label>
                {{-- <input type="text" class="form-control" id="special_rate_display" value="{{ number_format($special_rate, 2) }}" readonly>
                <input type="hidden" name="special_rate" id="special_rate" value="{{ $special_rate }}"> --}}
                <input type="text" class="form-control" id="special_rate_display" value="{{ number_format($normal_rate, 2) }}" readonly>
<input type="hidden" name="special_rate" id="special_rate" value="{{ $normal_rate }}">

            </div>

            <div class="col-md-4 mt-2">
                <label class="form-label">Collections Total</label>
                <input type="text" class="form-control" id="special_total_display" value="0.00" readonly>
                <input type="hidden" name="special_total" id="special_total" value="0.00">
            </div>

            <div class="col-md-4 mt-2">
                <label class="form-label">Gross Total</label>
                <input type="text" class="form-control fw-bold" id="gross_total_display" value="0.00" readonly>
                <input type="hidden" name="gross_total" id="gross_total" value="0.00">
            </div>

            <div class="col-12 mt-2">
                <label class="form-label">Upload Picture (optional, JPEG/PNG)</label>
                <input type="file" name="image" accept="image/jpeg,image/png" class="form-control">
            </div>

            <div class="col-12 mt-3">
                <button class="btn btn-success" type="submit">Save Ride</button>
                <a href="{{ route('driver.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>

{{-- @push('scripts')
<script>
(function(){
    const normalOrdersEl = document.getElementById('normal_orders');
    const specialOrdersEl = document.getElementById('special_orders');
    const normalRate = parseFloat(document.getElementById('normal_rate').value) || 0;
    const specialRate = parseFloat(document.getElementById('special_rate').value) || 0;

    const normalTotalDisplay = document.getElementById('normal_total_display');
    const specialTotalDisplay = document.getElementById('special_total_display');
    const grossTotalDisplay  = document.getElementById('gross_total_display');

    const normalTotalHidden = document.getElementById('normal_total');
    const specialTotalHidden = document.getElementById('special_total');
    const grossTotalHidden = document.getElementById('gross_total');

    function calc() {
        const n = parseInt(normalOrdersEl.value) || 0;
        const s = parseInt(specialOrdersEl.value) || 0;

        const nTotal = parseFloat((n * normalRate).toFixed(2));
        const sTotal = parseFloat((s * specialRate).toFixed(2));
        const gross = parseFloat((nTotal + sTotal).toFixed(2));

        normalTotalDisplay.value = nTotal.toFixed(2);
        specialTotalDisplay.value = sTotal.toFixed(2);
        grossTotalDisplay.value = gross.toFixed(2);

        normalTotalHidden.value = nTotal.toFixed(2);
        specialTotalHidden.value = sTotal.toFixed(2);
        grossTotalHidden.value = gross.toFixed(2);
    }

    normalOrdersEl.addEventListener('input', calc);
    specialOrdersEl.addEventListener('input', calc);

    // initialize
    calc();
})();
</script>
@endpush --}}
@push('scripts')
<script>
(function(){
    const normalOrdersEl = document.getElementById('normal_orders');
    const specialOrdersEl = document.getElementById('special_orders');
    const normalRate = parseFloat(document.getElementById('normal_rate').value) || 0;

    // ❌ We no longer use the real special rate.
    // const specialRate = parseFloat(document.getElementById('special_rate').value) || 0;

    const normalTotalDisplay = document.getElementById('normal_total_display');
    const specialTotalDisplay = document.getElementById('special_total_display');
    const grossTotalDisplay  = document.getElementById('gross_total_display');

    const normalTotalHidden = document.getElementById('normal_total');
    const specialTotalHidden = document.getElementById('special_total');
    const grossTotalHidden = document.getElementById('gross_total');

    function calc() {
        const n = parseInt(normalOrdersEl.value) || 0;
        const s = parseInt(specialOrdersEl.value) || 0;

        // ✅ Now using normalRate for both totals
        const nTotal = parseFloat((n * normalRate).toFixed(2));
        const sTotal = parseFloat((s * normalRate).toFixed(2));
        const gross = parseFloat((nTotal + sTotal).toFixed(2));

        normalTotalDisplay.value = nTotal.toFixed(2);
        specialTotalDisplay.value = sTotal.toFixed(2);
        grossTotalDisplay.value = gross.toFixed(2);

        normalTotalHidden.value = nTotal.toFixed(2);
        specialTotalHidden.value = sTotal.toFixed(2);
        grossTotalHidden.value = gross.toFixed(2);
    }

    normalOrdersEl.addEventListener('input', calc);
    specialOrdersEl.addEventListener('input', calc);

    calc(); // initialize
})();
</script>
@endpush


@endsection
