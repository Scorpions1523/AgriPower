@extends('layouts.app')

@section('content')
<h5><i class="bi bi-pencil"></i> Edit Power Zone</h5>
<div class="card p-4 mt-3" style="max-width:500px">
    <form action="{{ route('power.update', $power) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Zone Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $power->name) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location', $power->location) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Capacity (kW)</label>
            <input type="number" step="0.01" name="capacity_kw" class="form-control" value="{{ old('capacity_kw', $power->capacity_kw) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['active','inactive','maintenance'] as $s)
                <option value="{{ $s }}" {{ $power->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-warning">Update</button>
        <a href="{{ route('power.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
