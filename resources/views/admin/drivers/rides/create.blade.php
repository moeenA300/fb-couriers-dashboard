@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Ride</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('driver.rides.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Successful Deliveries</label>
            <input type="number" name="normal_orders" class="form-control" min="0" required>
        </div>

        <div class="mb-3">
            <label>Successful Collections</label>
            <input type="number" name="special_orders" class="form-control" min="0" required>
        </div>

        <div class="mb-3">
            <label>Upload Picture</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png">
        </div>

        <button type="submit" class="btn btn-primary">Save Ride</button>
    </form>
</div>
@endsection
