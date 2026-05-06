@extends('layouts.app')

@section('content')
<h5><i class="bi bi-pencil"></i> Edit Farmer</h5>
<div class="card p-4 mt-3" style="max-width:500px">
    <form action="{{ route('farmers.update', $farmer) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $farmer->name) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $farmer->phone) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control">{{ old('address', $farmer->address) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Power Zone</label>
            <select name="power_zone_id" class="form-select">
                @foreach($zones as $zone)
                <option value="{{ $zone->id }}" {{ $farmer->power_zone_id == $zone->id ? 'selected' : '' }}>{{ $zone->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-warning">Update</button>
        <a href="{{ route('farmers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
