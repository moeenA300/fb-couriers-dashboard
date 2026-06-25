@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Rate</h2>

    <form action="{{ route('admin.rates.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="normal_rate" class="form-label">Normal Rate</label>
            <input type="number" name="normal_rate" id="normal_rate" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="special_rate" class="form-label">Special Rate</label>
            <input type="number" name="special_rate" id="special_rate" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('admin.rates.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
