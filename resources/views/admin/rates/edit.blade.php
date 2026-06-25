{{-- @extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Rate</h2>

    <form action="{{ route('admin.rates.update', $rate->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="normal_rate" class="form-label">Normal Rate</label>
            <input type="number" name="normal_rate" id="normal_rate" class="form-control" value="{{ $rate->normal_rate }}" required>
        </div>

        <div class="mb-3">
            <label for="special_rate" class="form-label">Special Rate</label>
            <input type="number" name="special_rate" id="special_rate" class="form-control" value="{{ $rate->special_rate }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.rates.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Rate</h2>

    <form action="{{ route('admin.rates.update', $rate->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            @foreach(['monday','tuesday','wednesday','thursday','friday','saturday','sunday'] as $day)
                <div class="col-md-3 mb-3">
                    <label>{{ ucfirst($day) }} Rate</label>
                    <input type="number" step="0.01" name="{{ $day }}_rate" value="{{ $rate->{$day.'_rate'} }}" class="form-control" required>
                </div>
            @endforeach
            <div class="col-md-3 mb-3">
                <label>Special Rate</label>
                <input type="number" step="0.01" name="special_rate" value="{{ $rate->special_rate }}" class="form-control" required>
            </div>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection

