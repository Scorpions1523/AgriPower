@extends('layouts.app')

@section('content')
<h5><i class="bi bi-plus-circle"></i> Add Power Zone</h5>
<div class="card p-4 mt-3" style="max-width:500px">
    <form action="{{ route('power.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Zone Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}">
            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Capacity (kW)</label>
            <input type="number" step="0.01" name="capacity_kw" class="form-control @error('capacity_kw') is-invalid @enderror" value="{{ old('capacity_kw') }}">
            @error('capacity_kw')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('power.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
