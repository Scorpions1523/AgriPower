@extends('layouts.app')

@section('content')
<h5><i class="bi bi-pencil"></i> Edit Connection</h5>
<div class="card p-4 mt-3" style="max-width:500px">
    <form action="{{ route('connections.update', $connection) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Farmer</label>
            <select name="farmer_id" class="form-select">
                @foreach($farmers as $farmer)
                <option value="{{ $farmer->id }}" {{ $connection->farmer_id == $farmer->id ? 'selected' : '' }}>{{ $farmer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Power Zone</label>
            <select name="power_zone_id" class="form-select">
                @foreach($zones as $zone)
                <option value="{{ $zone->id }}" {{ $connection->power_zone_id == $zone->id ? 'selected' : '' }}>{{ $zone->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Allocated Power (kW)</label>
            <input type="number" step="0.01" name="allocated_kw" class="form-control" value="{{ old('allocated_kw', $connection->allocated_kw) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['pending','active','disconnected'] as $s)
                <option value="{{ $s }}" {{ $connection->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Connection Date</label>
            <input type="date" name="connected_date" class="form-control" value="{{ old('connected_date', $connection->connected_date) }}">
        </div>
        <button class="btn btn-warning">Update</button>
        <a href="{{ route('connections.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
